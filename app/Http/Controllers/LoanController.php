<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

class LoanController extends Controller
{
    /**
     * Authorise access to the loans module.
     */
    private function authorizeLoans(): void
    {
        $user = auth()->user();

        abort_unless(
            $user && (
                $user->hasAnyRole(['super_admin', 'operations_manager'])
                || $user->can('view loans')
            ),
            403,
            'You are not authorised to view loans.'
        );
    }

    /**
     * Apply the user's organisational visibility.
     *
     * Super Admin and Operations Manager have global access.
     * Regional Managers are restricted to their region.
     * Area Managers are restricted to their area.
     * Other users are restricted to their assigned branch.
     */
    private function scopedLoans(): Builder
    {
        $user = auth()->user();

        $query = Loan::query();

        if ($user->hasAnyRole(['super_admin', 'operations_manager'])) {
            return $query;
        }

        if ($user->hasRole('regional_manager')) {
            return $query->whereHas('branch.area', function ($q) use ($user) {
                $q->where('region_id', $user->region_id);
            });
        }

        if ($user->hasRole('area_manager')) {
            return $query->whereHas('branch', function ($q) use ($user) {
                $q->where('area_id', $user->area_id);
            });
        }

        if ($user->branch_id) {
            return $query->where('branch_id', $user->branch_id);
        }

        // Users without a recognised organisational scope
        // must not be allowed to view all company loans.
        return $query->whereRaw('1 = 0');
    }

    /**
     * Display loans.
     */
    public function index(Request $request)
    {
        $this->authorizeLoans();

        $scoped = $this->scopedLoans();

        /*
        |--------------------------------------------------------------------------
        | Portfolio Statistics
        |--------------------------------------------------------------------------
        |
        | Statistics are calculated using the user's permitted organisational
        | scope and are not affected by the current search or list filters.
        |
        */

        $statistics = [
            'total_loans' => (clone $scoped)->count(),

            'active_loans' => (clone $scoped)
                ->where('status', 'active')
                ->count(),

            'completed_loans' => (clone $scoped)
                ->where('status', 'completed')
                ->count(),

            'written_off_loans' => (clone $scoped)
                ->where('status', 'written_off')
                ->count(),

            'principal_disbursed' => (clone $scoped)
                ->sum('principal_amount'),

            'outstanding_balance' => (clone $scoped)
                ->sum('outstanding_balance'),

            'outstanding_principal' => (clone $scoped)
                ->sum('outstanding_principal'),

            'outstanding_interest' => (clone $scoped)
                ->sum('outstanding_interest'),

            'overdue_loans' => (clone $scoped)
                ->whereHas('repaymentSchedules', function ($q) {
                    $q->whereDate('due_date', '<', today())
                        ->whereIn('status', ['pending', 'partial']);
                })
                ->count(),
        ];

        $statistics['total_collected'] = (clone $scoped)
            ->withSum(
                'repaymentSchedules as collected_amount',
                'total_paid'
            )
            ->get(['id'])
            ->sum(fn ($loan) => (float) ($loan->collected_amount ?? 0));

        /*
        |--------------------------------------------------------------------------
        | Loans Listing
        |--------------------------------------------------------------------------
        */

        $loans = (clone $scoped)
            ->with([
                'customer',
                'product',
                'branch.area.region',
                'loanOfficer',
            ])
            ->withSum(
                'repaymentSchedules as collected_amount',
                'total_paid'
            )
            ->withCount('repaymentSchedules')

            // Search by loan number, customer details or loan product.
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = trim($request->input('search'));

                if ($search !== '') {
                    $q->where(function ($query) use ($search) {
                        $query->where(
                            'loan_number',
                            'like',
                            "%{$search}%"
                        )

                        ->orWhereHas('customer', function ($customerQuery) use ($search) {
                            $customerQuery->where(
                                'first_name',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'middle_name',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'last_name',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'phone',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'national_id',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'customer_number',
                                'like',
                                "%{$search}%"
                            );
                        })

                        ->orWhereHas('product', function ($productQuery) use ($search) {
                            $productQuery->where(
                                'name',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'code',
                                'like',
                                "%{$search}%"
                            );
                        });
                    });
                }
            })

            // Loan status filter.
            ->when($request->filled('status'), function ($q) use ($request) {
                $q->where('status', $request->input('status'));
            })

            // Branch filter, always within the user's permitted scope.
            ->when($request->filled('branch_id'), function ($q) use ($request) {
                $q->where('branch_id', $request->input('branch_id'));
            })

            // Disbursement date filters.
            ->when($request->filled('date_from'), function ($q) use ($request) {
                $q->whereDate(
                    'disbursed_at',
                    '>=',
                    $request->input('date_from')
                );
            })

            ->when($request->filled('date_to'), function ($q) use ($request) {
                $q->whereDate(
                    'disbursed_at',
                    '<=',
                    $request->input('date_to')
                );
            })

            ->latest('disbursed_at')
            ->paginate(15)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | Accessible Branches
        |--------------------------------------------------------------------------
        */

        $branches = $this->accessibleBranches();

        return view('loans.index', compact(
            'loans',
            'statistics',
            'branches'
        ));
    }

    /**
     * Display an individual loan.
     */
    public function show(Loan $loan)
    {
        $this->authorizeLoans();

        $visibleLoan = $this->scopedLoans()
            ->whereKey($loan->id)
            ->with([
                'customer',
                'product',
                'branch.area.region',
                'loanOfficer',
                'disbursedBy',
                'disbursement.disbursedBy',
                'repaymentSchedules' => function ($q) {
                    $q->orderBy('installment_number');
                },
                'application.bookedBy',
                'application.loanOfficer',
                'application.approvals.approver',
                'application.approvalLogs.performedBy',
                'application.guarantors',
            ])
            ->firstOrFail();

        $schedules = $visibleLoan->repaymentSchedules;

        /*
        |--------------------------------------------------------------------------
        | Repayment Summary
        |--------------------------------------------------------------------------
        */

        $scheduleSummary = [
            'installments' => $schedules->count(),

            'paid_installments' => $schedules
                ->where('status', 'paid')
                ->count(),

            'pending_installments' => $schedules
                ->whereIn('status', ['pending', 'partial'])
                ->count(),

            'total_due' => (float) $schedules->sum('total_due'),

            'total_paid' => (float) $schedules->sum('total_paid'),

            'remaining' => (float) $schedules->sum(function ($schedule) {
                return max(
                    0,
                    (float) $schedule->total_due
                    - (float) $schedule->total_paid
                );
            }),
        ];

        /*
        |--------------------------------------------------------------------------
        | Overdue Repayment Schedules
        |--------------------------------------------------------------------------
        */

        $overdueSchedules = $schedules->filter(function ($schedule) {
            return $schedule->due_date
                && $schedule->due_date->lt(today())
                && in_array($schedule->status, ['pending', 'partial']);
        });

        return view('loans.show', [
            'loan' => $visibleLoan,
            'scheduleSummary' => $scheduleSummary,
            'overdueSchedules' => $overdueSchedules,
        ]);
    }

    /**
     * Return only active branches accessible to the current user.
     */
    private function accessibleBranches()
    {
        $user = auth()->user();

        $query = Branch::query()
            ->where('is_active', true)
            ->orderBy('name');

        if ($user->hasAnyRole(['super_admin', 'operations_manager'])) {
            return $query->get();
        }

        if ($user->hasRole('regional_manager')) {
            return $query
                ->whereHas('area', function ($q) use ($user) {
                    $q->where('region_id', $user->region_id);
                })
                ->get();
        }

        if ($user->hasRole('area_manager')) {
            return $query
                ->where('area_id', $user->area_id)
                ->get();
        }

        if ($user->branch_id) {
            return $query
                ->where('id', $user->branch_id)
                ->get();
        }

        return $query->whereRaw('1 = 0')->get();
    }
}
