<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $scope = $this->getBranchScope($user);

        $branchIds = $scope['branch_ids'];
        $allBranches = $scope['all'];

        /*
        |--------------------------------------------------------------------------
        | Main portfolio statistics
        |--------------------------------------------------------------------------
        */

        $stats = [
            'customers' => $this->countRecords(
                'customers',
                $branchIds,
                $allBranches
            ),

            'inactive_customers' => $this->countInactiveCustomers(
                $branchIds,
                $allBranches
            ),

            'loans' => $this->countRecords(
                'loans',
                $branchIds,
                $allBranches
            ),

            'active_loans' => $this->countByStatus(
                'loans',
                'active',
                $branchIds,
                $allBranches
            ),

            'applications' => $this->countRecords(
                'loan_applications',
                $branchIds,
                $allBranches
            ),

            'pending_applications' => $this->countPendingApplications(
                $branchIds,
                $allBranches
            ),

            'branches' => $this->countBranches(
                $branchIds,
                $allBranches
            ),

            'areas' => $this->countAreas(
                $user,
                $allBranches
            ),

            'regions' => $this->countRegions(
                $user,
                $allBranches
            ),

            'outstanding' => $this->sumColumn(
                'loans',
                'outstanding_balance',
                $branchIds,
                $allBranches
            ),

            'disbursed' => $this->sumDisbursements(
                $branchIds,
                $allBranches
            ),
        ];

        /*
        |--------------------------------------------------------------------------
        | Collection, risk and PAR metrics
        |--------------------------------------------------------------------------
        */

        $portfolioMetrics = $this->getPortfolioMetrics(
            $branchIds,
            $allBranches,
            (float) $stats['outstanding']
        );

        /*
        |--------------------------------------------------------------------------
        | Monthly disbursement and repayment trend
        |--------------------------------------------------------------------------
        */

        $trend = $this->getMonthlyTrend(
            $branchIds,
            $allBranches
        );

        /*
        |--------------------------------------------------------------------------
        | Organisation overview
        |--------------------------------------------------------------------------
        */

        $scopeLabel = $this->getScopeLabel($user);

        $orgUnits = $this->getOrgUnits(
            $user,
            $scope
        );

        $hasOrganisationalScope = $allBranches || !empty($branchIds);

        return view('dashboard', compact(
            'user',
            'stats',
            'trend',
            'scopeLabel',
            'orgUnits',
            'hasOrganisationalScope',
            'portfolioMetrics'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | ORGANISATIONAL SCOPE
    |--------------------------------------------------------------------------
    */

    private function getBranchScope($user): array
    {
        if ($user->hasAnyRole([
            'super_admin',
            'operations_manager',
        ])) {
            return [
                'all' => true,
                'branch_ids' => $this->getAllBranchIds(),
            ];
        }

        if ($user->branch_id) {
            return [
                'all' => false,
                'branch_ids' => $this->getAllBranchIds([
                    $user->branch_id,
                ]),
            ];
        }

        if ($user->area_id) {
            if (
                !Schema::hasTable('branches') ||
                !Schema::hasColumn('branches', 'area_id')
            ) {
                return [
                    'all' => false,
                    'branch_ids' => [],
                ];
            }

            $query = DB::table('branches')
                ->where('area_id', $user->area_id);

            $this->excludeDeleted($query, 'branches');

            return [
                'all' => false,
                'branch_ids' => $query->pluck('id')->all(),
            ];
        }

        if ($user->region_id) {
            if (
                !Schema::hasTable('areas') ||
                !Schema::hasColumn('areas', 'region_id') ||
                !Schema::hasTable('branches') ||
                !Schema::hasColumn('branches', 'area_id')
            ) {
                return [
                    'all' => false,
                    'branch_ids' => [],
                ];
            }

            $areaQuery = DB::table('areas')
                ->where('region_id', $user->region_id);

            $this->excludeDeleted($areaQuery, 'areas');

            $areaIds = $areaQuery->pluck('id')->all();

            if (empty($areaIds)) {
                return [
                    'all' => false,
                    'branch_ids' => [],
                ];
            }

            $branchQuery = DB::table('branches')
                ->whereIn('area_id', $areaIds);

            $this->excludeDeleted($branchQuery, 'branches');

            return [
                'all' => false,
                'branch_ids' => $branchQuery->pluck('id')->all(),
            ];
        }

        return [
            'all' => false,
            'branch_ids' => [],
        ];
    }

    private function getAllBranchIds(array $ids = []): array
    {
        if (!Schema::hasTable('branches')) {
            return [];
        }

        $query = DB::table('branches');

        $this->excludeDeleted($query, 'branches');

        if (!empty($ids)) {
            $query->whereIn('id', $ids);
        }

        return $query->pluck('id')->all();
    }

    /*
    |--------------------------------------------------------------------------
    | GENERAL COUNTS
    |--------------------------------------------------------------------------
    */

    private function countRecords(
        string $table,
        array $branchIds,
        bool $allBranches
    ): int {
        if (!Schema::hasTable($table)) {
            return 0;
        }

        $query = DB::table($table);

        $this->excludeDeleted($query, $table);

        if (!$allBranches) {
            if (!Schema::hasColumn($table, 'branch_id')) {
                return 0;
            }

            if (empty($branchIds)) {
                return 0;
            }

            $query->whereIn('branch_id', $branchIds);
        }

        return (int) $query->count();
    }

    private function countInactiveCustomers(
        array $branchIds,
        bool $allBranches
    ): int {
        if (
            !Schema::hasTable('customers') ||
            !Schema::hasColumn('customers', 'is_active')
        ) {
            return 0;
        }

        $query = DB::table('customers')
            ->where('is_active', false);

        $this->excludeDeleted($query, 'customers');

        if (!$allBranches) {
            if (empty($branchIds)) {
                return 0;
            }

            $query->whereIn('branch_id', $branchIds);
        }

        return (int) $query->count();
    }

    private function countByStatus(
        string $table,
        string $status,
        array $branchIds,
        bool $allBranches
    ): int {
        if (
            !Schema::hasTable($table) ||
            !Schema::hasColumn($table, 'status')
        ) {
            return 0;
        }

        $query = DB::table($table)
            ->where('status', $status);

        $this->excludeDeleted($query, $table);

        if (!$allBranches) {
            if (empty($branchIds)) {
                return 0;
            }

            $query->whereIn('branch_id', $branchIds);
        }

        return (int) $query->count();
    }

    private function countPendingApplications(
        array $branchIds,
        bool $allBranches
    ): int {
        if (
            !Schema::hasTable('loan_applications') ||
            !Schema::hasColumn('loan_applications', 'status')
        ) {
            return 0;
        }

        $statuses = [
            'submitted',
            'pending',
            'pending_branch_approval',
            'pending_regional_approval',
            'pending_super_admin_approval',
        ];

        $query = DB::table('loan_applications')
            ->whereIn('status', $statuses);

        $this->excludeDeleted($query, 'loan_applications');

        if (!$allBranches) {
            if (empty($branchIds)) {
                return 0;
            }

            $query->whereIn('branch_id', $branchIds);
        }

        return (int) $query->count();
    }

    private function countBranches(
        array $branchIds,
        bool $allBranches
    ): int {
        if (!Schema::hasTable('branches')) {
            return 0;
        }

        $query = DB::table('branches');

        $this->excludeDeleted($query, 'branches');

        if (!$allBranches) {
            if (empty($branchIds)) {
                return 0;
            }

            $query->whereIn('id', $branchIds);
        }

        return (int) $query->count();
    }

    private function countAreas($user, bool $allBranches): int
    {
        if (!Schema::hasTable('areas')) {
            return 0;
        }

        $query = DB::table('areas');

        $this->excludeDeleted($query, 'areas');

        if ($allBranches) {
            return (int) $query->count();
        }

        if ($user->area_id) {
            return (int) $query
                ->where('id', $user->area_id)
                ->count();
        }

        if ($user->region_id) {
            return (int) $query
                ->where('region_id', $user->region_id)
                ->count();
        }

        return 0;
    }

    private function countRegions($user, bool $allBranches): int
    {
        if (!Schema::hasTable('regions')) {
            return 0;
        }

        $query = DB::table('regions');

        $this->excludeDeleted($query, 'regions');

        if ($allBranches) {
            return (int) $query->count();
        }

        if ($user->region_id) {
            return (int) $query
                ->where('id', $user->region_id)
                ->count();
        }

        return 0;
    }

    /*
    |--------------------------------------------------------------------------
    | FINANCIAL TOTALS
    |--------------------------------------------------------------------------
    */

    private function sumColumn(
        string $table,
        string $column,
        array $branchIds,
        bool $allBranches
    ): float {
        if (
            !Schema::hasTable($table) ||
            !Schema::hasColumn($table, $column)
        ) {
            return 0;
        }

        $query = DB::table($table);

        $this->excludeDeleted($query, $table);

        if (!$allBranches) {
            if (empty($branchIds)) {
                return 0;
            }

            $query->whereIn('branch_id', $branchIds);
        }

        return (float) $query->sum($column);
    }

    private function sumDisbursements(
        array $branchIds,
        bool $allBranches
    ): float {
        if (
            !Schema::hasTable('loan_disbursements') ||
            !Schema::hasColumn('loan_disbursements', 'amount')
        ) {
            return 0;
        }

        $query = DB::table('loan_disbursements')
            ->join(
                'loans',
                'loans.id',
                '=',
                'loan_disbursements.loan_id'
            );

        if (Schema::hasColumn('loan_disbursements', 'status')) {
            $query->where('loan_disbursements.status', 'posted');
        }

        if (Schema::hasColumn('loans', 'deleted_at')) {
            $query->whereNull('loans.deleted_at');
        }

        if (!$allBranches) {
            if (empty($branchIds)) {
                return 0;
            }

            $query->whereIn('loans.branch_id', $branchIds);
        }

        return (float) $query->sum('loan_disbursements.amount');
    }

    /*
    |--------------------------------------------------------------------------
    | REPAYMENT TOTALS
    |--------------------------------------------------------------------------
    */

    private function repaymentAmount(
        Carbon $start,
        Carbon $end,
        array $branchIds,
        bool $allBranches
    ): float {
        if (
            !Schema::hasTable('loan_repayments') ||
            !Schema::hasTable('loans')
        ) {
            return 0;
        }

        $query = DB::table('loan_repayments')
            ->join(
                'loans',
                'loans.id',
                '=',
                'loan_repayments.loan_id'
            )
            ->where('loan_repayments.status', 'posted')
            ->whereBetween('loan_repayments.paid_at', [
                $start,
                $end,
            ]);

        if (Schema::hasColumn('loans', 'deleted_at')) {
            $query->whereNull('loans.deleted_at');
        }

        if (!$allBranches) {
            if (empty($branchIds)) {
                return 0;
            }

            $query->whereIn('loans.branch_id', $branchIds);
        }

        return (float) $query->sum('loan_repayments.amount');
    }

    /*
    |--------------------------------------------------------------------------
    | COLLECTION METRICS
    |--------------------------------------------------------------------------
    */

    private function getPortfolioMetrics(
        array $branchIds,
        bool $allBranches,
        float $outstanding
    ): array {
        $todayStart = Carbon::today()->startOfDay();
        $todayEnd = Carbon::today()->endOfDay();

        $monthStart = Carbon::now()->startOfMonth();
        $monthEnd = Carbon::now()->endOfMonth();

        $todayDue = $this->scheduledAmount(
            $todayStart,
            $todayEnd,
            $branchIds,
            $allBranches
        );

        $mtdDue = $this->scheduledAmount(
            $monthStart,
            $monthEnd,
            $branchIds,
            $allBranches
        );

        $todayCollected = $this->repaymentAmount(
            $todayStart,
            $todayEnd,
            $branchIds,
            $allBranches
        );

        $mtdCollected = $this->repaymentAmount(
            $monthStart,
            $monthEnd,
            $branchIds,
            $allBranches
        );

        $prepaymentAmount = $this->prepaymentAmount(
            $monthStart,
            $monthEnd,
            $branchIds,
            $allBranches
        );

        $todayPaidAgainstDue = $this->allocatedToDueSchedules(
            $todayStart,
            $todayEnd,
            $todayStart,
            $todayEnd,
            $branchIds,
            $allBranches
        );

        $todayCollectionRate = $todayDue > 0
            ? ($todayPaidAgainstDue / $todayDue) * 100
            : 0;

        $mtdPaidAgainstDue = $this->allocatedToDueSchedules(
            $monthStart,
            $monthEnd,
            $monthStart,
            $monthEnd,
            $branchIds,
            $allBranches
        );

        $mtdCollectionRate = $mtdDue > 0
            ? ($mtdPaidAgainstDue / $mtdDue) * 100
            : 0;

        $dueTodayStats = $this->dueTodayStats(
            $branchIds,
            $allBranches
        );

        $par = $this->getParMetrics(
            $branchIds,
            $allBranches,
            $outstanding
        );

        $nplAmount = $par['days_90_plus']['amount'];

        return [
            'collection' => [
                'today_collected' => $todayCollected,
                'today_due' => $todayDue,
                'today_percent' => $todayCollectionRate,

                'mtd_collected' => $mtdCollected,
                'mtd_due' => $mtdDue,
                'mtd_percent' => $mtdCollectionRate,

                'prepayment_amount' => $prepaymentAmount,
                'prepayment_percent' => $mtdCollected > 0
                    ? ($prepaymentAmount / $mtdCollected) * 100
                    : 0,
            ],

            'risk' => [
                'performing_balance' => max(
                    0,
                    $outstanding - $nplAmount
                ),

                'mtd_arrears' => $par['total_amount'],
                'arrears_loans' => $par['arrears_loans'],
                'par_30_percent' => $par['par_30_percent'],

                'dues_today' => $dueTodayStats['amount'],
                'installments_due' => $dueTodayStats['count'],
                'installments_paid_percent' => $dueTodayStats['paid_percent'],

                'npl_amount' => $nplAmount,
                'npl_loans' => $par['npl_loans'],
                'npl_percent' => $outstanding > 0
                    ? ($nplAmount / $outstanding) * 100
                    : 0,
            ],

            'par' => [
                'days_1_30' => $this->parBucket(
                    $par['days_1_30']['amount'],
                    $outstanding
                ),

                'days_31_60' => $this->parBucket(
                    $par['days_31_60']['amount'],
                    $outstanding
                ),

                'days_61_90' => $this->parBucket(
                    $par['days_61_90']['amount'],
                    $outstanding
                ),

                'days_90_plus' => $this->parBucket(
                    $par['days_90_plus']['amount'],
                    $outstanding
                ),

                'total_percent' => $outstanding > 0
                    ? ($par['total_amount'] / $outstanding) * 100
                    : 0,
            ],
        ];
    }

    private function scheduledAmount(
        Carbon $start,
        Carbon $end,
        array $branchIds,
        bool $allBranches
    ): float {
        if (
            !Schema::hasTable('loan_repayment_schedules') ||
            !Schema::hasTable('loans')
        ) {
            return 0;
        }

        $query = DB::table('loan_repayment_schedules')
            ->join(
                'loans',
                'loans.id',
                '=',
                'loan_repayment_schedules.loan_id'
            )
            ->whereBetween('loan_repayment_schedules.due_date', [
                $start->toDateString(),
                $end->toDateString(),
            ]);

        if (Schema::hasColumn('loans', 'deleted_at')) {
            $query->whereNull('loans.deleted_at');
        }

        if (!$allBranches) {
            if (empty($branchIds)) {
                return 0;
            }

            $query->whereIn('loans.branch_id', $branchIds);
        }

        return (float) $query->sum('loan_repayment_schedules.total_due');
    }

    /**
     * Amount allocated to instalments due within a period,
     * using payments received within the same period.
     */
    private function allocatedToDueSchedules(
        Carbon $paymentStart,
        Carbon $paymentEnd,
        Carbon $dueStart,
        Carbon $dueEnd,
        array $branchIds,
        bool $allBranches
    ): float {
        if (
            !Schema::hasTable('loan_repayment_allocations') ||
            !Schema::hasTable('loan_repayments') ||
            !Schema::hasTable('loan_repayment_schedules') ||
            !Schema::hasTable('loans')
        ) {
            return 0;
        }

        $query = DB::table('loan_repayment_allocations')
            ->join(
                'loan_repayments',
                'loan_repayments.id',
                '=',
                'loan_repayment_allocations.loan_repayment_id'
            )
            ->join(
                'loan_repayment_schedules',
                'loan_repayment_schedules.id',
                '=',
                'loan_repayment_allocations.loan_repayment_schedule_id'
            )
            ->join(
                'loans',
                'loans.id',
                '=',
                'loan_repayment_schedules.loan_id'
            )
            ->where('loan_repayments.status', 'posted')
            ->whereBetween('loan_repayments.paid_at', [
                $paymentStart,
                $paymentEnd,
            ])
            ->whereBetween('loan_repayment_schedules.due_date', [
                $dueStart->toDateString(),
                $dueEnd->toDateString(),
            ]);

        if (Schema::hasColumn('loans', 'deleted_at')) {
            $query->whereNull('loans.deleted_at');
        }

        if (!$allBranches) {
            if (empty($branchIds)) {
                return 0;
            }

            $query->whereIn('loans.branch_id', $branchIds);
        }

        return (float) $query->sum('loan_repayment_allocations.amount');
    }

    private function prepaymentAmount(
        Carbon $start,
        Carbon $end,
        array $branchIds,
        bool $allBranches
    ): float {
        if (
            !Schema::hasTable('loan_repayment_allocations') ||
            !Schema::hasTable('loan_repayments') ||
            !Schema::hasTable('loan_repayment_schedules') ||
            !Schema::hasTable('loans')
        ) {
            return 0;
        }

        $query = DB::table('loan_repayment_allocations')
            ->join(
                'loan_repayments',
                'loan_repayments.id',
                '=',
                'loan_repayment_allocations.loan_repayment_id'
            )
            ->join(
                'loan_repayment_schedules',
                'loan_repayment_schedules.id',
                '=',
                'loan_repayment_allocations.loan_repayment_schedule_id'
            )
            ->join(
                'loans',
                'loans.id',
                '=',
                'loan_repayment_schedules.loan_id'
            )
            ->where('loan_repayments.status', 'posted')
            ->whereBetween('loan_repayments.paid_at', [
                $start,
                $end,
            ])
            ->whereColumn(
                'loan_repayments.paid_at',
                '<',
                'loan_repayment_schedules.due_date'
            );

        if (Schema::hasColumn('loans', 'deleted_at')) {
            $query->whereNull('loans.deleted_at');
        }

        if (!$allBranches) {
            if (empty($branchIds)) {
                return 0;
            }

            $query->whereIn('loans.branch_id', $branchIds);
        }

        return (float) $query->sum('loan_repayment_allocations.amount');
    }

    /*
    |--------------------------------------------------------------------------
    | DUES TODAY
    |--------------------------------------------------------------------------
    */

    private function dueTodayStats(
        array $branchIds,
        bool $allBranches
    ): array {
        if (
            !Schema::hasTable('loan_repayment_schedules') ||
            !Schema::hasTable('loans')
        ) {
            return [
                'amount' => 0,
                'count' => 0,
                'paid_percent' => 0,
            ];
        }

        $query = DB::table('loan_repayment_schedules')
            ->join(
                'loans',
                'loans.id',
                '=',
                'loan_repayment_schedules.loan_id'
            )
            ->whereDate(
                'loan_repayment_schedules.due_date',
                Carbon::today()
            );

        if (Schema::hasColumn('loans', 'deleted_at')) {
            $query->whereNull('loans.deleted_at');
        }

        if (!$allBranches) {
            if (empty($branchIds)) {
                return [
                    'amount' => 0,
                    'count' => 0,
                    'paid_percent' => 0,
                ];
            }

            $query->whereIn('loans.branch_id', $branchIds);
        }

        $schedules = $query->get([
            'loan_repayment_schedules.total_due',
            'loan_repayment_schedules.total_paid',
        ]);

        $due = (float) $schedules->sum('total_due');

        $paid = (float) $schedules->sum('total_paid');

        return [
            'amount' => max(0, $due - $paid),
            'count' => $schedules->count(),
            'paid_percent' => $due > 0
                ? min(100, ($paid / $due) * 100)
                : 0,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | PORTFOLIO AT RISK
    |--------------------------------------------------------------------------
    */

    private function getParMetrics(
        array $branchIds,
        bool $allBranches,
        float $outstanding
    ): array {
        $result = [
            'days_1_30' => ['amount' => 0],
            'days_31_60' => ['amount' => 0],
            'days_61_90' => ['amount' => 0],
            'days_90_plus' => ['amount' => 0],
            'total_amount' => 0,
            'arrears_loans' => 0,
            'npl_loans' => 0,
            'par_30_percent' => 0,
        ];

        if (
            !Schema::hasTable('loan_repayment_schedules') ||
            !Schema::hasTable('loans')
        ) {
            return $result;
        }

        $query = DB::table('loan_repayment_schedules')
            ->join(
                'loans',
                'loans.id',
                '=',
                'loan_repayment_schedules.loan_id'
            )
            ->whereDate(
                'loan_repayment_schedules.due_date',
                '<',
                Carbon::today()
            )
            ->whereRaw(
                '(loan_repayment_schedules.total_due - loan_repayment_schedules.total_paid) > 0'
            );

        if (Schema::hasColumn('loans', 'deleted_at')) {
            $query->whereNull('loans.deleted_at');
        }

        if (!$allBranches) {
            if (empty($branchIds)) {
                return $result;
            }

            $query->whereIn('loans.branch_id', $branchIds);
        }

        $rows = $query->get([
            'loans.id as loan_id',
            'loan_repayment_schedules.due_date',
            'loan_repayment_schedules.total_due',
            'loan_repayment_schedules.total_paid',
        ]);

        $loanIds = [];
        $nplLoanIds = [];

        foreach ($rows as $row) {
            $daysLate = Carbon::parse($row->due_date)
                ->startOfDay()
                ->diffInDays(Carbon::today()->startOfDay());

            $unpaid = max(
                0,
                (float) $row->total_due - (float) $row->total_paid
            );

            if ($unpaid <= 0) {
                continue;
            }

            $loanIds[] = $row->loan_id;

            if ($daysLate <= 30) {
                $result['days_1_30']['amount'] += $unpaid;
            } elseif ($daysLate <= 60) {
                $result['days_31_60']['amount'] += $unpaid;
            } elseif ($daysLate <= 90) {
                $result['days_61_90']['amount'] += $unpaid;
            } else {
                $result['days_90_plus']['amount'] += $unpaid;
                $nplLoanIds[] = $row->loan_id;
            }
        }

        $result['total_amount'] =
            $result['days_1_30']['amount'] +
            $result['days_31_60']['amount'] +
            $result['days_61_90']['amount'] +
            $result['days_90_plus']['amount'];

        $result['arrears_loans'] = count(array_unique($loanIds));

        $result['npl_loans'] = count(array_unique($nplLoanIds));

        $par30Amount =
            $result['days_31_60']['amount'] +
            $result['days_61_90']['amount'] +
            $result['days_90_plus']['amount'] +
            $result['days_1_30']['amount'];

        $result['par_30_percent'] = $outstanding > 0
            ? ($par30Amount / $outstanding) * 100
            : 0;

        return $result;
    }

    private function parBucket(
        float $amount,
        float $outstanding
    ): array {
        return [
            'amount' => $amount,
            'percent' => $outstanding > 0
                ? ($amount / $outstanding) * 100
                : 0,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | MONTHLY TREND
    |--------------------------------------------------------------------------
    */

    private function getMonthlyTrend(
        array $branchIds,
        bool $allBranches
    ): array {
        $months = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()
                ->startOfMonth()
                ->subMonths($i);

            $start = $date->copy()->startOfMonth();
            $end = $date->copy()->endOfMonth();

            $months[] = [
                'label' => $date->format('M'),

                'disbursed' => $this->monthlyDisbursements(
                    $start,
                    $end,
                    $branchIds,
                    $allBranches
                ),

                'collected' => $this->repaymentAmount(
                    $start,
                    $end,
                    $branchIds,
                    $allBranches
                ),
            ];
        }

        return $months;
    }

    private function monthlyDisbursements(
        Carbon $start,
        Carbon $end,
        array $branchIds,
        bool $allBranches
    ): float {
        if (
            !Schema::hasTable('loan_disbursements') ||
            !Schema::hasTable('loans')
        ) {
            return 0;
        }

        $dateColumn = Schema::hasColumn(
            'loan_disbursements',
            'disbursed_at'
        ) ? 'disbursed_at' : 'created_at';

        if (!Schema::hasColumn('loan_disbursements', $dateColumn)) {
            return 0;
        }

        $query = DB::table('loan_disbursements')
            ->join(
                'loans',
                'loans.id',
                '=',
                'loan_disbursements.loan_id'
            )
            ->whereBetween(
                'loan_disbursements.'.$dateColumn,
                [$start, $end]
            );

        if (Schema::hasColumn('loans', 'deleted_at')) {
            $query->whereNull('loans.deleted_at');
        }

        if (!$allBranches) {
            if (empty($branchIds)) {
                return 0;
            }

            $query->whereIn('loans.branch_id', $branchIds);
        }

        return (float) $query->sum('loan_disbursements.amount');
    }

    /*
    |--------------------------------------------------------------------------
    | ORGANISATION OVERVIEW
    |--------------------------------------------------------------------------
    */

    private function getOrgUnits($user, array $scope): array
    {
        $type = 'Organisation units';
        $items = collect();

        if ($scope['all']) {
            $type = 'Regions';

            if (Schema::hasTable('regions')) {
                $query = DB::table('regions');

                $this->excludeDeleted($query, 'regions');

                $items = $query
                    ->orderBy('name')
                    ->limit(10)
                    ->get();
            }
        } elseif ($user->region_id && !$user->area_id) {
            $type = 'Areas';

            if (Schema::hasTable('areas')) {
                $query = DB::table('areas')
                    ->where('region_id', $user->region_id);

                $this->excludeDeleted($query, 'areas');

                $items = $query
                    ->orderBy('name')
                    ->limit(10)
                    ->get();
            }
        } elseif ($user->area_id && !$user->branch_id) {
            $type = 'Branches';

            if (Schema::hasTable('branches')) {
                $query = DB::table('branches')
                    ->where('area_id', $user->area_id);

                $this->excludeDeleted($query, 'branches');

                $items = $query
                    ->orderBy('name')
                    ->limit(10)
                    ->get();
            }
        } elseif ($user->branch_id) {
            $type = 'Assigned branch';

            if (Schema::hasTable('branches')) {
                $query = DB::table('branches')
                    ->where('id', $user->branch_id);

                $this->excludeDeleted($query, 'branches');

                $items = $query->limit(10)->get();
            }
        }

        return [
            'type' => $type,
            'items' => $items,
        ];
    }

    private function getScopeLabel($user): string
    {
        if ($user->hasAnyRole([
            'super_admin',
            'operations_manager',
        ])) {
            return 'Head Office · All regions';
        }

        if ($user->branch_id && Schema::hasTable('branches')) {
            $name = DB::table('branches')
                ->where('id', $user->branch_id)
                ->value('name');

            return 'Branch · '.($name ?: 'Assigned branch');
        }

        if ($user->area_id && Schema::hasTable('areas')) {
            $name = DB::table('areas')
                ->where('id', $user->area_id)
                ->value('name');

            return 'Area · '.($name ?: 'Assigned area');
        }

        if ($user->region_id && Schema::hasTable('regions')) {
            $name = DB::table('regions')
                ->where('id', $user->region_id)
                ->value('name');

            return 'Region · '.($name ?: 'Assigned region');
        }

        return 'No organisational scope assigned';
    }

    /*
    |--------------------------------------------------------------------------
    | SOFT DELETE HELPER
    |--------------------------------------------------------------------------
    */

    private function excludeDeleted($query, string $table): void
    {
        if (
            Schema::hasTable($table) &&
            Schema::hasColumn($table, 'deleted_at')
        ) {
            $query->whereNull($table.'.deleted_at');
        }
    }
}
