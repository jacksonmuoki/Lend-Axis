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
    /**
     * B2C statuses that block another payout attempt.
     */
    private const ACTIVE_B2C_STATUSES = [
        'pending',
        'processing',
        'successful',
        'review',
    ];

    /**
     * Credential errors requiring correction before retry.
     */
    private const NON_RETRYABLE_RESULT_CODES = [
        '2001',
        '8006',
    ];

    /**
     * Maximum loans per bulk request.
     */
    private const BULK_LIMIT = 25;

    public function __construct(
        protected LoanDisbursementService $disbursementService,
        protected DarajaService $darajaService
    ) {
    }

    /**
     * Display pending loans, M-Pesa payouts and history.
     */
    public function index(): View
    {
        $user = Auth::user();

        $this->authorizeViewing($user);

        /*
         * Approved applications that have no loan.
         */
        $pendingQuery = fn () => $this->accessibleApplications()
            ->where('status', 'approved')
            ->whereDoesntHave('loan');

        $approvedApplications = $pendingQuery()
            ->with([
                'customer',
                'product',
                'branch.area.region',
                'loanOfficer',
            ])
            ->latest()
            ->paginate(15, ['*'], 'pending_page')
            ->withQueryString();

        /*
         * Completed disbursement history.
         */
        $disbursements = $this->accessibleDisbursements()
            ->with([
                'loan.customer',
                'loan.branch',
                'disbursedBy',
            ])
            ->latest('disbursed_at')
            ->paginate(15, ['*'], 'history_page')
            ->withQueryString();

        /*
         * M-Pesa payout attempts.
         */
        $payoutStatus = request('status');

        $payouts = $this->accessiblePayouts()
            ->with([
                'loanApplication.customer',
                'loanApplication.product',
                'loanApplication.loan',
            ])
            ->when(
                $payoutStatus === 'processing',
                fn ($query) => $query->whereIn(
                    'status',
                    ['pending', 'processing']
                )
            )
            ->when(
                in_array(
                    $payoutStatus,
                    ['failed', 'successful', 'review'],
                    true
                ),
                fn ($query) => $query->where(
                    'status',
                    $payoutStatus
                )
            )
            ->latest()
            ->paginate(15, ['*'], 'payouts_page')
            ->withQueryString();

        /*
         * Applications currently awaiting a final Safaricom result.
         *
         * Only pending and processing belong here.
         */
        $processingApplicationIds = $this->accessiblePayouts()
            ->whereIn('status', ['pending', 'processing'])
            ->pluck('loan_application_id')
            ->unique()
            ->values()
            ->all();

        /*
         * Applications awaiting reconciliation.
         *
         * These must not be treated as ordinary processing or failed.
         */
        $reviewApplicationIds = $this->accessiblePayouts()
            ->where('status', 'review')
            ->pluck('loan_application_id')
            ->unique()
            ->values()
            ->all();

        /*
         * All applications that must not receive another B2C request.
         *
         * Includes:
         * pending, processing, successful and review.
         */
        $blockedApplicationIds = $this->accessiblePayouts()
            ->whereIn('status', self::ACTIVE_B2C_STATUSES)
            ->pluck('loan_application_id')
            ->unique()
            ->values()
            ->all();

        /*
         * Applications with a confirmed failed payout and no other
         * active, successful or uncertain payout.
         *
         * These are eligible to be retried after validation.
         */
        $failedApplicationIds = $this->accessiblePayouts()
            ->where('status', 'failed')
            ->whereNotIn(
                'loan_application_id',
                $blockedApplicationIds
            )
            ->whereIn(
                'loan_application_id',
                $pendingQuery()->select('id')
            )
            ->pluck('loan_application_id')
            ->unique()
            ->values()
            ->all();

        /*
         * Dashboard statistics.
         *
         * Review transactions are deliberately excluded from
         * processing totals.
         */
        $inFlight = $this->accessiblePayouts()
            ->whereIn('status', ['pending', 'processing']);

        $stats = [
            'pending_count' => $pendingQuery()->count(),

            'pending_amount' => (float) $pendingQuery()
                ->sum('approved_amount'),

            'processing_count' => (clone $inFlight)->count(),

            'processing_amount' => (float) (clone $inFlight)
                ->sum('amount'),

            'failed_count' => count($failedApplicationIds),

            'failed_amount' => (float) LoanApplication::query()
                ->whereIn('id', $failedApplicationIds)
                ->sum('approved_amount'),

            'disbursed_count' => $this->accessibleDisbursements()
                ->count(),

            'disbursed_amount' => (float) $this->accessibleDisbursements()
                ->sum('amount'),
        ];

        return view('disbursements.index', compact(
            'approvedApplications',
            'disbursements',
            'payouts',
            'processingApplicationIds',
            'reviewApplicationIds',
            'blockedApplicationIds',
            'failedApplicationIds',
            'stats'
        ));
    }

    /**
     * Display one approved application before disbursement.
     */
    public function show(
        LoanApplication $application
    ): View|RedirectResponse {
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
                ->with(
                    'info',
                    'This application has already been disbursed.'
                );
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
                    'Loan ' . $loan->loan_number .
                    ' was successfully disbursed.'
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
     * Initiate a Daraja B2C payment for one application.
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

        try {
            $transaction = $this->prepareMpesaDisbursement(
                $application,
                $user
            );

            $this->submitMpesaDisbursement($transaction);

            return redirect()
                ->route('disbursements.index', ['tab' => 'payouts'])
                ->with(
                    'info',
                    'M-Pesa disbursement request submitted. The loan will only be created after Safaricom confirms successful payment.'
                );

        } catch (ValidationException $exception) {
            throw $exception;

        } catch (\Throwable $exception) {
            report($exception);

            return redirect()
                ->route('disbursements.index', ['tab' => 'payouts'])
                ->with(
                    'warning',
                    'The Daraja request could not be confirmed. Check the Daraja transaction status before attempting another disbursement.'
                );
        }
    }

    /**
     * Send several approved loans through M-Pesa.
     */
    public function bulkMpesa(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $this->authorizeDisbursing($user);

        $validated = $request->validate([
            'application_ids' => [
                'required',
                'array',
                'min:1',
                'max:' . self::BULK_LIMIT,
            ],

            'application_ids.*' => [
                'integer',
                'distinct',
            ],
        ], [
            'application_ids.required' => 'Select at least one loan to disburse.',

            'application_ids.max' => 'You can disburse up to ' .
                self::BULK_LIMIT . ' loans at a time.',
        ]);

        $ids = array_map(
            'intval',
            $validated['application_ids']
        );

        $applications = $this->accessibleApplications()
            ->whereIn('id', $ids)
            ->get()
            ->keyBy('id');

        $submitted = 0;
        $failed = 0;
        $skipped = 0;
        $messages = [];

        foreach ($ids as $id) {
            $application = $applications->get($id);

            if (! $application) {
                $skipped++;

                $messages[] = "Application #{$id}: not found or you do not have access.";

                continue;
            }

            $label = $application->application_number ?? "#{$id}";

            try {
                $transaction = $this->prepareMpesaDisbursement(
                    $application,
                    $user
                );

            } catch (ValidationException $exception) {
                $skipped++;

                $messages[] = $label . ': ' .
                    collect($exception->errors())->flatten()->first();

                continue;

            } catch (\Throwable $exception) {
                report($exception);

                $failed++;

                $messages[] = $label .
                    ': could not be prepared for disbursement.';

                continue;
            }

            try {
                $this->submitMpesaDisbursement($transaction);

                $submitted++;

            } catch (\Throwable $exception) {
                report($exception);

                $failed++;

                $messages[] = $label .
                    ': the request could not be confirmed. Check the M-Pesa payouts tab before retrying.';
            }
        }

        return redirect()
            ->route('disbursements.index', ['tab' => 'payouts'])
            ->with('bulk_result', [
                'submitted' => $submitted,
                'failed' => $failed,
                'skipped' => $skipped,
                'messages' => $messages,
            ]);
    }

    /**
     * Retry a failed M-Pesa payout.
     *
     * The previous transaction is retained for history.
     * A new transaction is created for the retry.
     */
    public function retryMpesa(
        DarajaTransaction $transaction
    ): RedirectResponse {
        $user = Auth::user();

        $this->authorizeDisbursing($user);

        abort_unless(
            $transaction->transaction_type === 'b2c'
                && $transaction->direction === 'outgoing'
                && $transaction->loan_application_id,
            404
        );

        /*
         * Only confirmed failed transactions can be retried.
         */
        if ($transaction->status !== 'failed') {
            return redirect()
                ->route('disbursements.index', ['tab' => 'payouts'])
                ->with(
                    'error',
                    'Only confirmed failed payouts can be retried.'
                );
        }

        /*
         * Do not retry known credential failures until
         * the underlying credentials/account issue is corrected.
         */
        if (
            in_array(
                (string) $transaction->result_code,
                self::NON_RETRYABLE_RESULT_CODES,
                true
            )
        ) {
            return redirect()
                ->route('disbursements.index', ['tab' => 'payouts'])
                ->with(
                    'error',
                    'This payout failed because of a Daraja credential or security issue. Correct the issue before attempting another payout.'
                );
        }

        $application = $this->accessibleApplications()
            ->findOrFail($transaction->loan_application_id);

        try {
            $newTransaction = $this->prepareMpesaDisbursement(
                $application,
                $user
            );

            $this->submitMpesaDisbursement($newTransaction);

            return redirect()
                ->route('disbursements.index', ['tab' => 'payouts'])
                ->with(
                    'info',
                    'Retry submitted for ' .
                    $application->application_number .
                    '. The result will update here when Safaricom responds.'
                );

        } catch (ValidationException $exception) {
            return redirect()
                ->route('disbursements.index', ['tab' => 'payouts'])
                ->withErrors($exception->errors());

        } catch (\Throwable $exception) {
            report($exception);

            return redirect()
                ->route('disbursements.index', ['tab' => 'payouts'])
                ->with(
                    'warning',
                    'The retry could not be confirmed. Check the Daraja transaction status before trying again.'
                );
        }
    }

    /**
     * Validate an application and create a pending B2C transaction.
     *
     * Shared by single, bulk and retry flows.
     */
    private function prepareMpesaDisbursement(
        LoanApplication $application,
        $user
    ): DarajaTransaction {
        return DB::transaction(function () use ($application, $user) {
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

            if (
                LoanDisbursement::where(
                    'loan_application_id',
                    $application->id
                )->exists()
            ) {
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
             * Prevent duplicate payouts.
             *
             * A review transaction is uncertain, not failed.
             * It must be reconciled before another payout.
             */
            $existingTransaction = DarajaTransaction::query()
                ->where('transaction_type', 'b2c')
                ->where('direction', 'outgoing')
                ->where('loan_application_id', $application->id)
                ->whereIn('status', self::ACTIVE_B2C_STATUSES)
                ->lockForUpdate()
                ->exists();

            if ($existingTransaction) {
                throw ValidationException::withMessages([
                    'application' => 'A Daraja disbursement is pending, processing, successful or awaiting verification. Reconcile the previous transaction before proceeding.',
                ]);
            }

            /*
             * Generate a unique local reference.
             */
            do {
                $localReference = 'LAX' . Str::upper(Str::random(12));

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

                'allocated_amount' => 0,
                'suspense_amount' => 0,

                'status' => 'pending',
            ]);
        });
    }

    /**
     * Submit a prepared transaction to Safaricom.
     *
     * API acknowledgement does not mean the customer has received funds.
     */
    private function submitMpesaDisbursement(
        DarajaTransaction $transaction
    ): void {
        $this->darajaService->initiateB2C(
            $transaction,
            'Loan disbursement',
            'Loan ' . $transaction->local_reference
        );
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
     * B2C payout attempts for applications the user can access.
     */
    private function accessiblePayouts()
    {
        return DarajaTransaction::query()
            ->where('transaction_type', 'b2c')
            ->whereNotNull('loan_application_id')
            ->whereIn(
                'loan_application_id',
                $this->accessibleApplications()->select('id')
            );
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
