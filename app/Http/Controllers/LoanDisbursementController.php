<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\LoanApplication;
use App\Models\LoanDisbursement;
use App\Services\LoanDisbursementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoanDisbursementController extends Controller
{
    public function __construct(
        protected LoanDisbursementService $disbursementService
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
     * Process an approved loan disbursement.
     */
    public function store(
        Request $request,
        LoanApplication $application
    ): RedirectResponse {
        $user = Auth::user();

        $this->authorizeDisbursing($user);

        // Confirm the application is within the user's permitted scope.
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
     * Applications visible to the logged-in user.
     */
    private function accessibleApplications()
    {
        $user = Auth::user();

        $query = LoanApplication::query();

        if ($user->hasAnyRole(['super_admin', 'operations_manager'])) {
            return $query;
        }

        if ($user->hasRole('accountant')) {
            if ($user->branch_id) {
                return $query->where('branch_id', $user->branch_id);
            }

            if ($user->area_id) {
                return $query->whereHas('branch', function ($branch) use ($user) {
                    $branch->where('area_id', $user->area_id);
                });
            }

            if ($user->region_id) {
                return $query->whereHas('branch.area', function ($area) use ($user) {
                    $area->where('region_id', $user->region_id);
                });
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

        if ($user->hasAnyRole(['super_admin', 'operations_manager'])) {
            return $query;
        }

        if ($user->hasRole('accountant')) {
            if ($user->branch_id) {
                return $query->whereHas('loan', function ($loan) use ($user) {
                    $loan->where('branch_id', $user->branch_id);
                });
            }

            if ($user->area_id) {
                return $query->whereHas('loan.branch', function ($branch) use ($user) {
                    $branch->where('area_id', $user->area_id);
                });
            }

            if ($user->region_id) {
                return $query->whereHas('loan.branch.area', function ($area) use ($user) {
                    $area->where('region_id', $user->region_id);
                });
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
            $user->hasAnyRole(['super_admin', 'accountant']) &&
            $user->can('disburse loans'),
            403,
            'You are not authorized to disburse loans.'
        );
    }
}
