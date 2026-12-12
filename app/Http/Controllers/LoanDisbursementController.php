<?php

namespace App\Http\Controllers;

use App\Models\DarajaTransaction;
use App\Models\LoanApplication;
use App\Models\LoanDisbursement;
use App\Services\DarajaService;
use App\Services\LoanDisbursementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoanDisbursementController extends Controller
{
    public function __construct(
        protected LoanDisbursementService $disbursementService,
        protected DarajaService $darajaService
    ) {
    }

    /**
     * Display approved applications and recent disbursements.
     */
    public function index(): View
    {
        $user = Auth::user();

        $this->authorizeViewing($user);

        $approvedApplications = $this->accessibleApplications()
            ->where('status', 'approved')
            ->whereDoesntHave('loan')
            ->with([
                'customer',
                'product',
                'branch.area.region',
                'loanOfficer',
            ])
            ->latest()
            ->paginate(15, ['*'], 'approved_page');

        $disbursements = $this->accessibleDisbursements()
            ->with([
                'loan.customer',
                'loan.branch',
                'disbursedBy',
            ])
            ->latest('disbursed_at')
            ->paginate(15, ['*'], 'disbursement_page');

        $statistics = [
            'approved_count' => $this->accessibleApplications()
                ->where('status', 'approved')
                ->whereDoesntHave('loan')
                ->count(),

            'disbursed_count' => $this->accessibleDisbursements()->count(),

            'total_disbursed' => (float) $this->accessibleDisbursements()
                ->sum('amount'),
        ];

        return view('disbursements.index', compact(
            'approvedApplications',
            'disbursements',
            'statistics'
        ));
    }

    /**
     * Display one approved application before disbursement.
     */
    public function show(LoanApplication $application): View
    {
        $user = Auth::user();

        $this->authorizeViewing($user);

        $application = $this->accessibleApplications()
            ->with([
                'customer',
                'product',
                'branch.area.region',
                'loanOfficer',
                'bookedBy',
                'guarantors',
                'processingFeePayments',
                'approvals.approver',
                'approvalLogs.performedBy',
                'loan',
            ])
            ->findOrFail($application->id);

        if ($application->status !== 'approved') {
            abort(404, 'This application is not ready for disbursement.');
        }

        if ($application->loan) {
            return redirect()
                ->route('disbursements.index')
                ->with('info', 'This application has already been disbursed.');
        }

        return view('disbursements.show', compact('application'));
    }

    /**
     * Process a manual loan disbursement.
     */
    public function store(
        Request $request,
        LoanApplication $application
    ): RedirectResponse {
        $user = Auth::user();

        $this->authorizeDisbursing($user);

        $application = $this->accessibleApplications()
            ->findOrFail($application->id);

        $validated = $request->validate([
            'first_payment_date' => [
                'required',
                'date',
                'after_or_equal:today',
            ],

            'payment_method' => [
                'required',
                'in:cash,mpesa,bank',
            ],

            'reference' => [
                'nullable',
                'string',
                'max:150',
                'required_if:payment_method,mpesa,bank',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        try {
            $loan = $this->disbursementService->disburse(
                $application->id,
                $user,
                $validated
            );

            return redirect()
                ->route('loans.show', $loan)
                ->with(
                    'success',
                    'Loan ' . $loan->loan_number . ' was successfully disbursed.'
                );

        } catch (ValidationException $exception) {
            throw $exception;

        } catch (\Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'The loan could not be disbursed. Please check the application and try again.'
                );
        }
    }

    /**
     * Initiate a Daraja B2C payment.
     *
     * The loan is created only after Safaricom confirms
     * successful payment through the result callback.
     */
    public function initiateMpesa(
        Request $request,
        LoanApplication $application
    ): RedirectResponse {
        $user = Auth::user();

        $this->authorizeDisbursing($user);

        $validated = $request->validate([
            'first_payment_date' => [
                'required',
                'date',
                'after_or_equal:today',
            ],
        ]);

        try {
            $transaction = DB::transaction(function () use (
                $application,
                $user,
                $validated
            ) {
                $application = $this->accessibleApplications()
                    ->whereKey($application->id)
                    ->lockForUpdate()
                    ->with('customer')
                    ->firstOrFail();

                if ($application->status !== 'approved') {
                    throw ValidationException::withMessages([
                        'application' => 'Only finally approved applications can be disbursed.',
                    ]);
                }

                if ($application->loan()->exists()) {
                    throw ValidationException::withMessages([
                        'application' => 'This application has already been disbursed.',
                    ]);
                }

                if (LoanDisbursement::where(
                    'loan_application_id',
                    $application->id
                )->exists()) {
                    throw ValidationException::withMessages([
                        'application' => 'A disbursement record already exists for this application.',
                    ]);
                }

                if ($application->processing_fee_status !== 'paid') {
                    throw ValidationException::withMessages([
                        'application' => 'The loan processing fee must be paid before disbursement.',
                    ]);
                }

                $amount = (float) $application->approved_amount;

                if (
                    $amount <= 0 ||
                    $amount > (float) $application->requested_amount ||
                    floor($amount) !== $amount
                ) {
                    throw ValidationException::withMessages([
                        'application' => 'The approved loan amount must be a valid whole KES amount and cannot exceed the requested amount.',
                    ]);
                }

                if ((int) $application->approved_term < 1) {
                    throw ValidationException::withMessages([
                        'application' => 'The approved loan term is invalid.',
                    ]);
                }

                $customer = $application->customer;

                if (! $customer) {
                    throw ValidationException::withMessages([
                        'application' => 'The customer record could not be found.',
                    ]);
                }

                if (empty($customer->phone)) {
                    throw ValidationException::withMessages([
                        'phone' => 'The customer does not have a registered phone number.',
                    ]);
                }

                /*
                 * Block only active, successful or uncertain transactions.
                 *
                 * A confirmed failed transaction does not prevent another
                 * attempt after the application is approved again.
                 *
                 * Never retry a transaction with status "review"
                 * until its actual Safaricom outcome is verified.
                 */
                $existingTransaction = DarajaTransaction::query()
                    ->where('transaction_type', 'b2c')
                    ->where('loan_application_id', $application->id)
                    ->whereIn('status', [
                        'pending',
                        'processing',
                        'successful',
                        'review',
                    ])
                    ->lockForUpdate()
                    ->exists();

                if ($existingTransaction) {
                    throw ValidationException::withMessages([
                        'application' => 'A Daraja disbursement is pending, successful or awaiting verification. Reconcile the previous transaction before proceeding.',
                    ]);
                }

                /*
                 * Generate a unique local reference.
                 */
                do {
                    $localReference = 'LAX' . Str::upper(
                        Str::random(12)
                    );
                } while (
                    DarajaTransaction::where(
                        'local_reference',
                        $localReference
                    )->exists()
                );

                return DarajaTransaction::create([
                    'transaction_type' => 'b2c',
                    'direction' => 'outgoing',
                    'local_reference' => $localReference,

                    'customer_id' => $customer->id,
                    'loan_application_id' => $application->id,
                    'initiated_by' => $user->id,

                    'phone_number' => $customer->phone,
                    'account_reference' => $customer->customer_number,

                    'amount' => $amount,
                    'currency' => 'KES',

                    'first_payment_date' => $validated['first_payment_date'],

                    'allocated_amount' => 0,
                    'suspense_amount' => 0,

                    'status' => 'pending',
                ]);
            });

            /*
             * Submit the B2C request.
             * API acknowledgement is not proof of payment.
             */
            $this->darajaService->initiateB2C(
                $transaction,
                'Loan disbursement',
                'Loan ' . $transaction->local_reference
            );

            return redirect()
                ->route('disbursements.index')
                ->with(
                    'info',
                    'M-Pesa disbursement request submitted. The loan will only be created after Safaricom confirms successful payment.'
                );

        } catch (ValidationException $exception) {
            throw $exception;

        } catch (\Throwable $exception) {
            report($exception);

            return redirect()
                ->route('disbursements.index')
                ->with(
                    'warning',
                    'The Daraja request could not be confirmed. Check the Daraja transaction status before attempting another disbursement.'
                );
        }
    }

    /**
     * Applications visible to the logged-in user.
     */
    private function accessibleApplications()
    {
        $user = Auth::user();

        $query = LoanApplication::query();

        if ($user->hasAnyRole([
            'super_admin',
            'operations_manager',
        ])) {
            return $query;
        }

        if ($user->hasRole('accountant')) {
            if ($user->branch_id) {
                return $query->where(
                    'branch_id',
                    $user->branch_id
                );
            }

            if ($user->area_id) {
                return $query->whereHas(
                    'branch',
                    function ($branch) use ($user) {
                        $branch->where(
                            'area_id',
                            $user->area_id
                        );
                    }
                );
            }

            if ($user->region_id) {
                return $query->whereHas(
                    'branch.area',
                    function ($area) use ($user) {
                        $area->where(
                            'region_id',
                            $user->region_id
                        );
                    }
                );
            }

            return $query;
        }

        return $query->whereRaw('1 = 0');
    }

    /**
     * Disbursement records visible to the logged-in user.
     */
    private function accessibleDisbursements()
    {
        $user = Auth::user();

        $query = LoanDisbursement::query();

        if ($user->hasAnyRole([
            'super_admin',
            'operations_manager',
        ])) {
            return $query;
        }

        if ($user->hasRole('accountant')) {
            if ($user->branch_id) {
                return $query->whereHas(
                    'loan',
                    function ($loan) use ($user) {
                        $loan->where(
                            'branch_id',
                            $user->branch_id
                        );
                    }
                );
            }

            if ($user->area_id) {
                return $query->whereHas(
                    'loan.branch',
                    function ($branch) use ($user) {
                        $branch->where(
                            'area_id',
                            $user->area_id
                        );
                    }
                );
            }

            if ($user->region_id) {
                return $query->whereHas(
                    'loan.branch.area',
                    function ($area) use ($user) {
                        $area->where(
                            'region_id',
                            $user->region_id
                        );
                    }
                );
            }

            return $query;
        }

        return $query->whereRaw('1 = 0');
    }

    /**
     * Permission check for viewing disbursements.
     */
    private function authorizeViewing($user): void
    {
        abort_unless(
            $user &&
            $user->is_active &&
            $user->hasAnyRole([
                'super_admin',
                'accountant',
                'operations_manager',
            ]) &&
            $user->can('view disbursements'),
            403,
            'You are not authorized to view loan disbursements.'
        );
    }

    /**
     * Permission check for performing disbursements.
     */
    private function authorizeDisbursing($user): void
    {
        abort_unless(
            $user &&
            $user->is_active &&
            $user->hasAnyRole([
                'super_admin',
                'accountant',
            ]) &&
            $user->can('disburse loans'),
            403,
            'You are not authorized to disburse loans.'
        );
    }
}
