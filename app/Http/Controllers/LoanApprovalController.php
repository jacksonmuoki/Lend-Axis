<?php

namespace App\Http\Controllers;

use App\Models\LoanApplication;
use App\Models\LoanApplicationApproval;
use App\Models\LoanApplicationApprovalLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LoanApprovalController extends Controller
{
    private const STAGES = [
        'branch' => [
            'role' => 'branch_manager',
            'status' => 'pending_branch_approval',
            'next_status' => 'pending_regional_approval',
        ],

        'regional' => [
            'role' => 'regional_manager',
            'status' => 'pending_regional_approval',
            'next_status' => 'pending_super_admin_approval',
        ],

        'super_admin' => [
            'role' => 'super_admin',
            'status' => 'pending_super_admin_approval',
            'next_status' => 'approved',
        ],
    ];

    /*
    |--------------------------------------------------------------------------
    | Role checks
    |--------------------------------------------------------------------------
    */

    private function isSuperAdmin($user): bool
    {
        return $user && $user->hasRole('super_admin');
    }

    private function isOperationsManager($user): bool
    {
        return $user && $user->hasRole('operations_manager');
    }

    private function isRegionalManager($user): bool
    {
        return $user && $user->hasAnyRole([
            'regional_manager',
            'Regional Manager',
        ]);
    }

    private function isBranchManager($user): bool
    {
        return $user && $user->hasAnyRole([
            'branch_manager',
            'Branch Manager',
        ]);
    }

    private function isGlobalAdministrator($user): bool
    {
        return $user && $user->hasAnyRole([
            'super_admin',
            'operations_manager',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | General approval access
    |--------------------------------------------------------------------------
    */

    private function authorizeApprovals(): void
    {
        $user = auth()->user();

        abort_unless($user && $user->is_active, 403);

        abort_unless(
            $this->isSuperAdmin($user)
                || $this->isOperationsManager($user)
                || $this->isRegionalManager($user)
                || $this->isBranchManager($user),
            403,
            'You are not authorized to access loan approvals.'
        );

        abort_unless(
            $user->can('view approvals'),
            403,
            'You do not have permission to view loan approvals.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Application access and organisation scope
    |--------------------------------------------------------------------------
    */

    private function accessibleApplications()
    {
        $user = auth()->user();

        $query = LoanApplication::query()->with([
            'customer',
            'product',
            'branch.area.region',
            'loanOfficer',
        ]);

        if ($this->isGlobalAdministrator($user)) {
            return $query;
        }

        if ($this->isRegionalManager($user)) {
            abort_unless($user->region_id, 403);

            return $query->whereHas(
                'branch.area',
                function ($areaQuery) use ($user) {
                    $areaQuery->where('region_id', $user->region_id);
                }
            );
        }

        if ($this->isBranchManager($user)) {
            abort_unless($user->branch_id, 403);

            return $query->where(
                'branch_id',
                $user->branch_id
            );
        }

        abort(
            403,
            'You are not authorized to access these applications.'
        );
    }

    private function ensureApplicationAccess(
        LoanApplication $application
    ): void {
        $user = auth()->user();

        if ($this->isGlobalAdministrator($user)) {
            return;
        }

        if ($this->isRegionalManager($user)) {
            abort_unless(
                $user->region_id &&
                $application->branch()
                    ->whereHas('area', function ($query) use ($user) {
                        $query->where(
                            'region_id',
                            $user->region_id
                        );
                    })
                    ->exists(),
                403,
                'This application does not belong to your region.'
            );

            return;
        }

        if ($this->isBranchManager($user)) {
            abort_unless(
                $user->branch_id &&
                (int) $application->branch_id ===
                    (int) $user->branch_id,
                403,
                'This application does not belong to your branch.'
            );

            return;
        }

        abort(403);
    }

    /*
    |--------------------------------------------------------------------------
    | Approval stage handling
    |--------------------------------------------------------------------------
    */

    private function currentStage(): ?string
    {
        $user = auth()->user();

        if ($this->isSuperAdmin($user)) {
            return 'super_admin';
        }

        // Operations Managers can observe but cannot approve.
        if ($this->isOperationsManager($user)) {
            return null;
        }

        if ($this->isRegionalManager($user)) {
            return 'regional';
        }

        if ($this->isBranchManager($user)) {
            return 'branch';
        }

        abort(
            403,
            'You are not authorized to approve loan applications.'
        );
    }

    private function stageFromStatus(string $status): ?string
    {
        if (in_array($status, [
            'submitted',
            'pending_branch_approval',
        ], true)) {
            return 'branch';
        }

        foreach (self::STAGES as $stage => $config) {
            if ($config['status'] === $status) {
                return $stage;
            }
        }

        return null;
    }

    private function statusesForStage(string $stage): array
    {
        if ($stage === 'branch') {
            return [
                'submitted',
                'pending_branch_approval',
            ];
        }

        return [
            self::STAGES[$stage]['status'],
        ];
    }

    private function resolveActionStage(
        LoanApplication $application
    ): string {
        $user = auth()->user();

        $pendingStage = $this->stageFromStatus(
            $application->status
        );

        if (! $pendingStage) {
            throw ValidationException::withMessages([
                'application' => 'This application is not awaiting approval.',
            ]);
        }

        if ($this->isSuperAdmin($user)) {
            return $pendingStage;
        }

        if ($this->isOperationsManager($user)) {
            abort(
                403,
                'Operations Managers cannot approve or override loan stages.'
            );
        }

        $assignedStage = $this->currentStage();

        if ($assignedStage !== $pendingStage) {
            throw ValidationException::withMessages([
                'application' => 'This application is not awaiting your approval stage.',
            ]);
        }

        return $pendingStage;
    }

    /*
    |--------------------------------------------------------------------------
    | Decision authorization
    |--------------------------------------------------------------------------
    |
    | Branch Managers automatically receive approve, reject and return
    | authority at the branch approval stage.
    |
    | Regional Managers automatically receive approve, reject and return
    | authority at the regional approval stage.
    |
    | Both roles remain restricted to their assigned organisation scope.
    |
    | Other authorised users require the relevant Spatie permission.
    | Super Admin retains override authority at every pending stage.
    |--------------------------------------------------------------------------
    */

    private function authorizeDecision(
        LoanApplication $application,
        string $permission
    ): void {
        $user = auth()->user();

        $pendingStage = $this->stageFromStatus(
            $application->status
        );

        abort_unless(
            $pendingStage !== null,
            422,
            'This application is not awaiting approval.'
        );

        // Super Admin can act at every pending stage.
        if ($this->isSuperAdmin($user)) {
            return;
        }

        // Branch Manager can decide only at the branch stage.
        if ($this->isBranchManager($user)) {
            abort_unless(
                $pendingStage === 'branch',
                403,
                'Branch Managers can only make decisions at the branch approval stage.'
            );

            return;
        }

        // Regional Manager can decide only at the regional stage.
        if ($this->isRegionalManager($user)) {
            abort_unless(
                $pendingStage === 'regional',
                403,
                'Regional Managers can only make decisions at the regional approval stage.'
            );

            return;
        }

        // Operations Manager is view-only.
        if ($this->isOperationsManager($user)) {
            abort(
                403,
                'Operations Managers cannot approve, reject or return loan applications.'
            );
        }

        // Other users require the relevant permission and correct stage.
        abort_unless(
            $user->can($permission),
            403,
            "You do not have permission to {$permission}."
        );

        abort_unless(
            $this->currentStage() === $pendingStage,
            403,
            'You are not authorized to make a decision at this approval stage.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Maker-checker protection
    |--------------------------------------------------------------------------
    */

    private function preventSelfApproval(
        LoanApplication $application
    ): void {
        $user = auth()->user();

        if (
            (int) $application->booked_by === (int) $user->id ||
            (int) $application->loan_officer_id === (int) $user->id
        ) {
            abort(
                403,
                'You cannot approve or reject a loan application that you booked.'
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Final approval validation
    |--------------------------------------------------------------------------
    */

    private function finalApprovalRules(
        LoanApplication $application
    ): array {
        $application->loadMissing([
            'product',
            'customer',
        ]);

        $product = $application->product;
        $customer = $application->customer;

        if (! $product || ! $customer) {
            throw ValidationException::withMessages([
                'application' => 'The loan product or customer could not be found.',
            ]);
        }

        $minimumAmount = (float) $product->minimum_amount;

        $maximumAmount = (float) $application->requested_amount;

        if ($product->maximum_amount !== null) {
            $maximumAmount = min(
                $maximumAmount,
                (float) $product->maximum_amount
            );
        }

        if ($customer->loan_limit !== null) {
            $maximumAmount = min(
                $maximumAmount,
                (float) $customer->loan_limit
            );
        }

        $minimumTerm = (int) $product->minimum_term;

        $maximumTerm = min(
            (int) $application->repayment_term,
            (int) $product->maximum_term
        );

        if ($maximumAmount < $minimumAmount) {
            throw ValidationException::withMessages([
                'approved_amount' => 'The requested amount does not meet the product or customer loan limits.',
            ]);
        }

        if ($maximumTerm < $minimumTerm) {
            throw ValidationException::withMessages([
                'approved_term' => 'The requested repayment term does not meet the product limits.',
            ]);
        }

        return [
            'approved_amount' => [
                'required',
                'numeric',
                'min:' . $minimumAmount,
                'max:' . $maximumAmount,
            ],

            'approved_term' => [
                'required',
                'integer',
                'min:' . $minimumTerm,
                'max:' . $maximumTerm,
            ],
        ];
    }

    /**
     * Recheck final approval limits inside the database transaction.
     */
    private function assertFinalApprovalValues(
        LoanApplication $application,
        array $data
    ): void {
        $application->loadMissing([
            'product',
            'customer',
        ]);

        $product = $application->product;
        $customer = $application->customer;

        if (! $product || ! $customer) {
            throw ValidationException::withMessages([
                'application' => 'The loan product or customer could not be found.',
            ]);
        }

        $amount = (float) $data['approved_amount'];
        $term = (int) $data['approved_term'];

        $minimumAmount = (float) $product->minimum_amount;

        $maximumAmount = (float) $application->requested_amount;

        if ($product->maximum_amount !== null) {
            $maximumAmount = min(
                $maximumAmount,
                (float) $product->maximum_amount
            );
        }

        if ($customer->loan_limit !== null) {
            $maximumAmount = min(
                $maximumAmount,
                (float) $customer->loan_limit
            );
        }

        $minimumTerm = (int) $product->minimum_term;

        $maximumTerm = min(
            (int) $application->repayment_term,
            (int) $product->maximum_term
        );

        if (
            $amount < $minimumAmount ||
            $amount > $maximumAmount
        ) {
            throw ValidationException::withMessages([
                'approved_amount' => 'The approved amount exceeds the permitted loan limits.',
            ]);
        }

        if (
            $term < $minimumTerm ||
            $term > $maximumTerm
        ) {
            throw ValidationException::withMessages([
                'approved_term' => 'The approved repayment term exceeds the permitted product limits.',
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Audit logging
    |--------------------------------------------------------------------------
    */

    private function writeLog(
        LoanApplication $application,
        string $stage,
        string $action,
        ?string $comments,
        string $previousStatus,
        string $newStatus
    ): void {
        LoanApplicationApprovalLog::create([
            'loan_application_id' => $application->id,
            'stage' => $stage,
            'action' => $action,
            'performed_by' => auth()->id(),
            'comments' => $comments,
            'previous_status' => $previousStatus,
            'new_status' => $newStatus,
            'performed_at' => now(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Approval queue
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $this->authorizeApprovals();

        $stage = $this->currentStage();

        $query = $this->accessibleApplications();

        if ($stage === 'super_admin' || $stage === null) {
            $pendingStatuses = array_column(
                self::STAGES,
                'status'
            );

            $pendingStatuses[] = 'submitted';

            $applications = (clone $query)
                ->whereIn('status', $pendingStatuses)
                ->latest()
                ->paginate(15);

            $pendingCount = (clone $query)
                ->whereIn('status', $pendingStatuses)
                ->count();
        } else {
            $pendingStatuses = $this->statusesForStage($stage);

            $applications = (clone $query)
                ->whereIn('status', $pendingStatuses)
                ->latest()
                ->paginate(15);

            $pendingCount = (clone $query)
                ->whereIn('status', $pendingStatuses)
                ->count();
        }

        $counts = [
            'pending' => $pendingCount,

            'approved' => (clone $query)
                ->where('status', 'approved')
                ->count(),

            'rejected' => (clone $query)
                ->where('status', 'rejected')
                ->count(),

            'returned' => (clone $query)
                ->where('status', 'returned')
                ->count(),
        ];

        return view('approvals.index', compact(
            'applications',
            'stage',
            'counts'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Application details
    |--------------------------------------------------------------------------
    */

    public function show(LoanApplication $application)
    {
        $this->authorizeApprovals();

        $this->ensureApplicationAccess($application);

        $user = auth()->user();

        $application->load([
            'customer',
            'product',
            'branch.area.region',
            'loanOfficer',
            'bookedBy',
            'guarantors',
            'processingFeePayments',
            'approvals.approver',
            'approvalLogs.performedBy',
        ]);

        $pendingStage = $this->stageFromStatus(
            $application->status
        );

        $stage = $this->currentStage();

        if ($this->isSuperAdmin($user)) {
            $stage = $pendingStage ?? 'super_admin';
            $canApprove = $pendingStage !== null;
        } elseif ($this->isOperationsManager($user)) {
            $canApprove = false;
            $stage = 'all';
        } else {
            $canApprove = $pendingStage !== null
                && $pendingStage === $stage;
        }

        if ($canApprove) {
            $this->preventSelfApproval($application);
        }

        return view('approvals.show', compact(
            'application',
            'stage',
            'canApprove'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Approve application
    |--------------------------------------------------------------------------
    */

    public function approve(
        Request $request,
        LoanApplication $application
    ) {
        $this->authorizeApprovals();

        $this->ensureApplicationAccess($application);

        $this->authorizeDecision(
            $application,
            'approve loan applications'
        );

        $isSuperAdmin = $this->isSuperAdmin(
            auth()->user()
        );

        $rules = [
            'comments' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ];

        // Only Super Admin sets the final loan terms.
        if ($isSuperAdmin) {
            $rules = array_merge(
                $rules,
                $this->finalApprovalRules($application)
            );
        }

        $data = $request->validate($rules);

        $this->preventSelfApproval($application);

        DB::transaction(function () use (
            $application,
            $data,
            $isSuperAdmin
        ) {
            $lockedApplication = LoanApplication::query()
                ->lockForUpdate()
                ->findOrFail($application->id);

            $this->ensureApplicationAccess($lockedApplication);

            $this->authorizeDecision(
                $lockedApplication,
                'approve loan applications'
            );

            $this->preventSelfApproval($lockedApplication);

            $pendingStage = $this->resolveActionStage(
                $lockedApplication
            );

            $previousStatus = $lockedApplication->status;

            $comments = $data['comments'] ?? null;

            $user = auth()->user();

            /*
             * Super Admin final approval and override.
             */
            if ($isSuperAdmin) {
                $this->assertFinalApprovalValues(
                    $lockedApplication,
                    $data
                );

                $stageOrder = [
                    'branch',
                    'regional',
                    'super_admin',
                ];

                $pendingIndex = array_search(
                    $pendingStage,
                    $stageOrder,
                    true
                );

                // Record every pending stage bypassed by Super Admin.
                for ($i = $pendingIndex; $i < 2; $i++) {
                    $stageToOverride = $stageOrder[$i];

                    LoanApplicationApproval::updateOrCreate(
                        [
                            'loan_application_id' => $lockedApplication->id,
                            'stage' => $stageToOverride,
                        ],
                        [
                            'decision' => 'overridden',
                            'approver_id' => $user->id,
                            'comments' => $comments
                                ?: 'Overridden by Super Admin.',
                            'decided_at' => now(),
                        ]
                    );

                    $this->writeLog(
                        $lockedApplication,
                        $stageToOverride,
                        'overridden_by_super_admin',
                        $comments ?: 'Overridden by Super Admin.',
                        $previousStatus,
                        'approved'
                    );
                }

                // Record final Super Admin approval.
                LoanApplicationApproval::updateOrCreate(
                    [
                        'loan_application_id' => $lockedApplication->id,
                        'stage' => 'super_admin',
                    ],
                    [
                        'decision' => 'approved',
                        'approver_id' => $user->id,
                        'comments' => $comments,
                        'decided_at' => now(),
                    ]
                );

                $lockedApplication->update([
                    'approved_amount' => $data['approved_amount'],
                    'approved_term' => $data['approved_term'],
                    'status' => 'approved',
                ]);

                $this->writeLog(
                    $lockedApplication,
                    'super_admin',
                    'approved',
                    $comments,
                    $previousStatus,
                    'approved'
                );

                return;
            }

            /*
             * Normal Branch Manager / Regional Manager approval.
             */
            $stageConfig = self::STAGES[$pendingStage];

            $newStatus = $stageConfig['next_status'];

            LoanApplicationApproval::updateOrCreate(
                [
                    'loan_application_id' => $lockedApplication->id,
                    'stage' => $pendingStage,
                ],
                [
                    'decision' => 'approved',
                    'approver_id' => $user->id,
                    'comments' => $comments,
                    'decided_at' => now(),
                ]
            );

            $lockedApplication->update([
                'status' => $newStatus,
            ]);

            $this->writeLog(
                $lockedApplication,
                $pendingStage,
                'approved',
                $comments,
                $previousStatus,
                $newStatus
            );
        });

        return redirect()
            ->route('approvals.index')
            ->with(
                'success',
                $isSuperAdmin
                    ? 'Final approval recorded. The approved amount and repayment term have been saved. The application is ready for disbursement.'
                    : 'Application approved and forwarded to the next approval stage.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Reject application
    |--------------------------------------------------------------------------
    */

    public function reject(
        Request $request,
        LoanApplication $application
    ) {
        $this->authorizeApprovals();

        $this->ensureApplicationAccess($application);

        $this->authorizeDecision(
            $application,
            'reject loan applications'
        );

        $request->merge([
            'comments' => $request->input(
                'comments',
                $request->input('reject_comments')
            ),
        ]);

        $data = $request->validate([
            'comments' => [
                'required',
                'string',
                'min:5',
                'max:5000',
            ],
        ]);

        $this->preventSelfApproval($application);

        DB::transaction(function () use ($application, $data) {
            $lockedApplication = LoanApplication::query()
                ->lockForUpdate()
                ->findOrFail($application->id);

            $this->ensureApplicationAccess($lockedApplication);

            $this->authorizeDecision(
                $lockedApplication,
                'reject loan applications'
            );

            $this->preventSelfApproval($lockedApplication);

            $stage = $this->resolveActionStage(
                $lockedApplication
            );

            $previousStatus = $lockedApplication->status;

            LoanApplicationApproval::updateOrCreate(
                [
                    'loan_application_id' => $lockedApplication->id,
                    'stage' => $stage,
                ],
                [
                    'decision' => 'rejected',
                    'approver_id' => auth()->id(),
                    'comments' => $data['comments'],
                    'decided_at' => now(),
                ]
            );

            $lockedApplication->update([
                'status' => 'rejected',
            ]);

            $action = $this->isSuperAdmin(auth()->user())
                && $stage !== 'super_admin'
                    ? 'overridden_rejected_by_super_admin'
                    : 'rejected';

            $this->writeLog(
                $lockedApplication,
                $stage,
                $action,
                $data['comments'],
                $previousStatus,
                'rejected'
            );
        });

        return redirect()
            ->route('approvals.index')
            ->with('success', 'Loan application rejected.');
    }

    /*
    |--------------------------------------------------------------------------
    | Return application for correction
    |--------------------------------------------------------------------------
    */

    public function returnApplication(
        Request $request,
        LoanApplication $application
    ) {
        $this->authorizeApprovals();

        $this->ensureApplicationAccess($application);

        $this->authorizeDecision(
            $application,
            'return loan applications'
        );

        $request->merge([
            'comments' => $request->input(
                'comments',
                $request->input('return_comments')
            ),
        ]);

        $data = $request->validate([
            'comments' => [
                'required',
                'string',
                'min:5',
                'max:5000',
            ],
        ]);

        $this->preventSelfApproval($application);

        DB::transaction(function () use ($application, $data) {
            $lockedApplication = LoanApplication::query()
                ->lockForUpdate()
                ->findOrFail($application->id);

            $this->ensureApplicationAccess($lockedApplication);

            $this->authorizeDecision(
                $lockedApplication,
                'return loan applications'
            );

            $this->preventSelfApproval($lockedApplication);

            $stage = $this->resolveActionStage(
                $lockedApplication
            );

            $previousStatus = $lockedApplication->status;

            LoanApplicationApproval::updateOrCreate(
                [
                    'loan_application_id' => $lockedApplication->id,
                    'stage' => $stage,
                ],
                [
                    'decision' => 'returned',
                    'approver_id' => auth()->id(),
                    'comments' => $data['comments'],
                    'decided_at' => now(),
                ]
            );

            $lockedApplication->update([
                'status' => 'returned',
            ]);

            $action = $this->isSuperAdmin(auth()->user())
                && $stage !== 'super_admin'
                    ? 'overridden_returned_by_super_admin'
                    : 'returned';

            $this->writeLog(
                $lockedApplication,
                $stage,
                $action,
                $data['comments'],
                $previousStatus,
                'returned'
            );
        });

        return redirect()
            ->route('approvals.index')
            ->with(
                'success',
                'Application returned to the Loan Officer for corrections.'
            );
    }
}
