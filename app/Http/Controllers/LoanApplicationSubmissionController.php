<?php

namespace App\Http\Controllers;

use App\Models\LoanApplication;
use App\Models\LoanApplicationApproval;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LoanApplicationSubmissionController extends Controller
{
    private const APPROVAL_STAGES = [
        'branch',
        'regional',
        'super_admin',
    ];

    private const APPLICATION_STATUSES = [
        'draft',
        'returned',
        'submitted',
        'pending_branch_approval',
        'pending_regional_approval',
        'pending_super_admin_approval',
        'approved',
        'rejected',
        'disbursed',
    ];

    /**
     * Authorize Loan Officer access.
     */
    private function authorizeOfficer(): void
    {
        $user = auth()->user();

        abort_unless(
            $user &&
            $user->is_active &&
            $user->hasRole('loan_officer') &&
            $user->can('create loan applications'),
            403,
            'You are not authorized to submit loan applications.'
        );

        abort_unless(
            $user->branch_id,
            403,
            'Your account is not assigned to a branch.'
        );
    }

    /**
     * Loan Officer application list.
     *
     * Supports:
     * - Application status filtering.
     * - Searching by loan ID.
     * - Searching by application number.
     * - Searching by customer ID.
     * - Searching by customer first, middle and last names.
     * - Searching by loan product name.
     * - Preserving filters during pagination.
     */
    public function index(Request $request)
    {
        $this->authorizeOfficer();

        $user = auth()->user();

        $search = trim((string) $request->input('search', ''));
        $status = trim((string) $request->input('status', ''));

        /*
         * Start with applications belonging to the
         * authenticated Loan Officer and their branch.
         */
        $query = LoanApplication::query()
            ->with([
                'customer',
                'product',
                'branch',
            ])
            ->where('loan_officer_id', $user->id)
            ->where('branch_id', $user->branch_id);

        /*
         * Apply status filter.
         *
         * Invalid status values are ignored.
         */
        if (
            $status !== '' &&
            in_array($status, self::APPLICATION_STATUSES, true)
        ) {
            $query->where('status', $status);
        }

        /*
         * Apply search filter.
         */
        if ($search !== '') {
            $query->where(function ($searchQuery) use ($search) {

                $searchTerm = '%' . $search . '%';

                // Application number.
                $searchQuery->where(
                    'application_number',
                    'LIKE',
                    $searchTerm
                );

                // Loan ID.
                if (ctype_digit($search)) {
                    $searchQuery->orWhere('id', (int) $search);

                    // Customer ID.
                    $searchQuery->orWhere(
                        'customer_id',
                        (int) $search
                    );
                }

                // Customer names.
                $searchQuery->orWhereHas(
                    'customer',
                    function ($customerQuery) use ($searchTerm) {
                        $customerQuery
                            ->where('first_name', 'LIKE', $searchTerm)
                            ->orWhere('middle_name', 'LIKE', $searchTerm)
                            ->orWhere('last_name', 'LIKE', $searchTerm);
                    }
                );

                // Loan product name.
                $searchQuery->orWhereHas(
                    'product',
                    function ($productQuery) use ($searchTerm) {
                        $productQuery->where(
                            'name',
                            'LIKE',
                            $searchTerm
                        );
                    }
                );
            });
        }

        /*
         * Retrieve filtered applications.
         *
         * withQueryString() preserves search and status
         * when navigating between pagination pages.
         */
        $applications = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view(
            'loan-applications.index',
            compact('applications')
        );
    }

    /**
     * View a loan application.
     */
    public function show(LoanApplication $application)
    {
        $this->authorizeOfficer();

        abort_unless(
            (int) $application->loan_officer_id === (int) auth()->id()
            && (int) $application->branch_id === (int) auth()->user()->branch_id,
            403,
            'You cannot access this application.'
        );

        $application->load([
            'customer',
            'product',
            'branch',
            'guarantors',
            'processingFeePayments',
            'approvals.approver',
            'approvalLogs.performedBy',
        ]);

        return view('loan-applications.show', compact('application'));
    }

    /**
     * Submit a new or returned application.
     */
    public function submit(Request $request, LoanApplication $application)
    {
        $this->authorizeOfficer();

        $data = $request->validate([
            'comments' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        DB::transaction(function () use ($application, $data) {

            $lockedApplication = LoanApplication::query()
                ->whereKey($application->id)
                ->lockForUpdate()
                ->firstOrFail();

            $user = auth()->user();

            /*
             * Verify application ownership and branch.
             */
            abort_unless(
                (int) $lockedApplication->loan_officer_id === (int) $user->id
                && (int) $lockedApplication->branch_id === (int) $user->branch_id,
                403,
                'You cannot submit this application.'
            );

            /*
             * Only drafts and returned applications
             * can be submitted.
             */
            if (! in_array(
                $lockedApplication->status,
                ['draft', 'returned'],
                true
            )) {
                throw ValidationException::withMessages([
                    'application' => 'Only draft or returned applications can be submitted.',
                ]);
            }

            /*
             * Processing fee must be fully paid.
             */
            if (
                $lockedApplication->processing_fee_status !== 'paid'
                || ! $lockedApplication->processing_fee_paid_at
            ) {
                throw ValidationException::withMessages([
                    'application' => 'The full processing fee must be paid before submission.',
                ]);
            }

            /*
             * Customer must be approved.
             *
             * is_active is deliberately not checked here.
             */
            $customer = $lockedApplication->customer()
                ->lockForUpdate()
                ->first();

            if (
                ! $customer ||
                $customer->approval_status !== 'approved'
            ) {
                throw ValidationException::withMessages([
                    'application' => 'The customer must be approved before the loan application can be submitted.',
                ]);
            }

            /*
             * Verify the customer belongs to the
             * same branch as the application.
             */
            if (
                (int) $customer->branch_id !==
                (int) $lockedApplication->branch_id
            ) {
                throw ValidationException::withMessages([
                    'application' => 'The customer does not belong to the application branch.',
                ]);
            }

            /*
             * Loan product must still be active.
             */
            $product = $lockedApplication->product;

            if (! $product || ! $product->is_active) {
                throw ValidationException::withMessages([
                    'application' => 'The selected loan product is no longer active.',
                ]);
            }

            /*
             * Verify customer loan limit.
             */
            if (
                (float) $lockedApplication->requested_amount >
                (float) $customer->loan_limit
            ) {
                throw ValidationException::withMessages([
                    'application' => 'The requested amount exceeds the customer loan limit.',
                ]);
            }

            /*
             * Verify active guarantors.
             */
            $requiredGuarantors = $product->requires_guarantor
                ? (int) $product->minimum_guarantors
                : 0;

            $activeGuarantors = $lockedApplication->guarantors()
                ->where('guarantors.status', 'active')
                ->count();

            if ($activeGuarantors < $requiredGuarantors) {
                throw ValidationException::withMessages([
                    'application' => 'The application does not have the required active guarantors.',
                ]);
            }

            /*
             * Move application to Branch Manager approval.
             */
            $previousStatus = $lockedApplication->status;

            $lockedApplication->update([
                'status' => 'pending_branch_approval',
                'submitted_at' => now(),
            ]);

            /*
             * Record submission or resubmission.
             */
            $lockedApplication->approvalLogs()->create([
                'stage' => 'branch',
                'action' => $previousStatus === 'returned'
                    ? 'resubmitted'
                    : 'submitted',
                'performed_by' => $user->id,
                'comments' => $data['comments'] ?? null,
                'previous_status' => $previousStatus,
                'new_status' => 'pending_branch_approval',
                'performed_at' => now(),
            ]);

            /*
             * Reset approval records.
             *
             * Historical decisions remain preserved
             * in loan_application_approval_logs.
             */
            foreach (self::APPROVAL_STAGES as $stage) {
                LoanApplicationApproval::updateOrCreate(
                    [
                        'loan_application_id' => $lockedApplication->id,
                        'stage' => $stage,
                    ],
                    [
                        'decision' => 'pending',
                        'approver_id' => null,
                        'comments' => null,
                        'decided_at' => null,
                    ]
                );
            }
        });

        return redirect()
            ->route('loan-applications.index')
            ->with(
                'success',
                'Loan application submitted successfully to the Branch Manager.'
            );
    }
}
