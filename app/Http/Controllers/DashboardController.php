<?php

namespace App\Http\Controllers;

use App\Services\DashboardScope;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private ?DashboardScope $filter = null;
    private array $branchIds = [];
    private bool $all = false;

    public function index(): View
    {
        $user = auth()->user();
        $scope = $this->getBranchScope($user);

        // Apply the dropdown selections on top of what the user may see
        $this->filter = DashboardScope::for(request(), $scope['branch_ids'], $scope['all']);
        $this->branchIds = $this->filter->branchIds;
        $this->all = $scope['all'] && ! $this->filter->narrowed;

        $stats = [
            'customers' => $this->records('customers')?->count() ?? 0,
            'inactive_customers' => $this->records('customers', 'is_active')?->where('is_active', false)->count() ?? 0,
            'loans' => $this->records('loans')?->count() ?? 0,
            'active_loans' => $this->records('loans', 'status')?->where('status', 'active')->count() ?? 0,
            'applications' => $this->records('loan_applications')?->count() ?? 0,
            'pending_applications' => $this->records('loan_applications', 'status')?->whereIn('status', [
                'submitted', 'pending', 'pending_branch_approval',
                'pending_regional_approval', 'pending_super_admin_approval',
            ])->count() ?? 0,
            'branches' => count($this->branchIds),
            'areas' => $this->countUnits('areas', $scope['all'], $user->area_id
                ? ['id' => $user->area_id]
                : ($user->region_id ? ['region_id' => $user->region_id] : null)),
            'regions' => $this->countUnits('regions', $scope['all'], $user->region_id ? ['id' => $user->region_id] : null),
            'outstanding' => (float) ($this->records('loans', 'outstanding_balance')?->sum('outstanding_balance') ?? 0),
            'disbursed' => $this->totalDisbursed(),
        ];

        return view('dashboard', [
            'user' => $user,
            'stats' => $stats,
            'portfolioMetrics' => $this->getPortfolioMetrics($stats['outstanding']),
            'trend' => $this->getMonthlyTrend(),
            'scopeLabel' => $this->getScopeLabel($user),
            'orgUnits' => $this->getOrgUnits($user, $scope['all']),
            'hasOrganisationalScope' => $scope['all'] || ! empty($scope['branch_ids']),
            'filters' => $this->filter->filters,
        ]);
    }

    /* ---------- Scope ---------- */

    private function getBranchScope($user): array
    {
        $all = $user->hasAnyRole(['super_admin', 'operations_manager']);

        if (! Schema::hasTable('branches') || (! $all && ! $user->branch_id && ! $user->area_id && ! $user->region_id)) {
            return ['all' => $all, 'branch_ids' => []];
        }

        $query = DB::table('branches');
        $this->excludeDeleted($query, 'branches');

        if (! $all) {
            if ($user->branch_id) {
                $query->where('id', $user->branch_id);
            } elseif ($user->area_id) {
                $query->where('area_id', $user->area_id);
            } else {
                $areas = DB::table('areas')->where('region_id', $user->region_id);
                $this->excludeDeleted($areas, 'areas');
                $query->whereIn('area_id', $areas->pluck('id'));
            }
        }

        return ['all' => $all, 'branch_ids' => $query->pluck('id')->all()];
    }

    /* ---------- Query builders: every figure goes through these ---------- */

    private function has(string ...$tables): bool
    {
        return collect($tables)->every(fn ($table) => Schema::hasTable($table));
    }

    private function records(string $table, ?string $column = null)
    {
        if (! $this->has($table) || ($column && ! Schema::hasColumn($table, $column))) {
            return null;
        }

        $query = DB::table($table);
        $this->excludeDeleted($query, $table);
        $this->filter->apply($query, $table);

        if (! $this->all) {
            if (! Schema::hasColumn($table, 'branch_id')) {
                return null;
            }
            $query->whereIn("$table.branch_id", $this->branchIds);
        }

        return $query;
    }

    private function onLoans($query)
    {
        $this->excludeDeleted($query, 'loans');
        $this->filter->apply($query, 'loans');

        if (! $this->all) {
            $query->whereIn('loans.branch_id', $this->branchIds);
        }

        return $query;
    }

    private function loanChild(string $table)
    {
        return $this->has($table, 'loans')
            ? $this->onLoans(DB::table($table)->join('loans', 'loans.id', '=', "$table.loan_id"))
            : null;
    }

    private function allocations(Carbon $start, Carbon $end)
    {
        if (! $this->has('loan_repayment_allocations', 'loan_repayments', 'loan_repayment_schedules', 'loans')) {
            return null;
        }

        return $this->onLoans(DB::table('loan_repayment_allocations')
            ->join('loan_repayments', 'loan_repayments.id', '=', 'loan_repayment_allocations.loan_repayment_id')
            ->join('loan_repayment_schedules', 'loan_repayment_schedules.id', '=', 'loan_repayment_allocations.loan_repayment_schedule_id')
            ->join('loans', 'loans.id', '=', 'loan_repayment_schedules.loan_id')
            ->where('loan_repayments.status', 'posted')
            ->whereBetween('loan_repayments.paid_at', [$start, $end]));
    }

    /* ---------- Totals ---------- */

    private function totalDisbursed(): float
    {
        if (! $this->has('loan_disbursements') || ! Schema::hasColumn('loan_disbursements', 'amount')) {
            return 0;
        }

        $query = $this->loanChild('loan_disbursements');

        if (Schema::hasColumn('loan_disbursements', 'status')) {
            $query?->where('loan_disbursements.status', 'posted');
        }

        return (float) ($query?->sum('loan_disbursements.amount') ?? 0);
    }

    private function repaymentAmount(Carbon $start, Carbon $end): float
    {
        $query = $this->loanChild('loan_repayments');

        if (! $query) {
            return 0;
        }

        $this->filter->applyCashier($query);

        return (float) $query->where('loan_repayments.status', 'posted')
            ->whereBetween('loan_repayments.paid_at', [$start, $end])
            ->sum('loan_repayments.amount');
    }

    private function scheduledAmount(Carbon $start, Carbon $end): float
    {
        return (float) ($this->loanChild('loan_repayment_schedules')
            ?->whereBetween('loan_repayment_schedules.due_date', [$start->toDateString(), $end->toDateString()])
            ->sum('loan_repayment_schedules.total_due') ?? 0);
    }

    // Paid in the period against instalments due in the same period
    private function paidAgainstDue(Carbon $start, Carbon $end): float
    {
        return (float) ($this->allocations($start, $end)
            ?->whereBetween('loan_repayment_schedules.due_date', [$start->toDateString(), $end->toDateString()])
            ->sum('loan_repayment_allocations.amount') ?? 0);
    }

    private function prepaymentAmount(Carbon $start, Carbon $end): float
    {
        $query = $this->allocations($start, $end);

        if (! $query) {
            return 0;
        }

        $this->filter->applyCashier($query);

        return (float) $query->whereColumn('loan_repayments.paid_at', '<', 'loan_repayment_schedules.due_date')
            ->sum('loan_repayment_allocations.amount');
    }

    /* ---------- Metrics ---------- */

    private function getPortfolioMetrics(float $outstanding): array
    {
        [$dayStart, $dayEnd] = [Carbon::today()->startOfDay(), Carbon::today()->endOfDay()];
        [$monthStart, $monthEnd] = [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()];

        $percent = fn ($part, $whole) => $whole > 0 ? ($part / $whole) * 100 : 0;

        $todayDue = $this->scheduledAmount($dayStart, $dayEnd);
        $mtdDue = $this->scheduledAmount($monthStart, $monthEnd);
        $mtdCollected = $this->repaymentAmount($monthStart, $monthEnd);
        $prepaid = $this->prepaymentAmount($monthStart, $monthEnd);
        $dueToday = $this->dueTodayStats();
        $par = $this->getParMetrics($outstanding);
        $npl = $par['buckets']['days_90_plus'];

        return [
            'collection' => [
                'today_collected' => $this->repaymentAmount($dayStart, $dayEnd),
                'today_due' => $todayDue,
                'today_percent' => $percent($this->paidAgainstDue($dayStart, $dayEnd), $todayDue),
                'mtd_collected' => $mtdCollected,
                'mtd_due' => $mtdDue,
                'mtd_percent' => $percent($this->paidAgainstDue($monthStart, $monthEnd), $mtdDue),
                'prepayment_amount' => $prepaid,
                'prepayment_percent' => $percent($prepaid, $mtdCollected),
            ],
            'risk' => [
                'performing_balance' => max(0, $outstanding - $npl),
                'mtd_arrears' => $par['total'],
                'arrears_loans' => $par['arrears_loans'],
                'par_30_percent' => $percent($par['total'], $outstanding), // same as before: includes 1–30 days
                'dues_today' => $dueToday['amount'],
                'installments_due' => $dueToday['count'],
                'installments_paid_percent' => $dueToday['paid_percent'],
                'npl_amount' => $npl,
                'npl_loans' => $par['npl_loans'],
                'npl_percent' => $percent($npl, $outstanding),
            ],
            'par' => array_map(
                fn ($amount) => ['amount' => $amount, 'percent' => $percent($amount, $outstanding)],
                $par['buckets']
            ) + ['total_percent' => $percent($par['total'], $outstanding)],
        ];
    }

    private function dueTodayStats(): array
    {
        $rows = $this->loanChild('loan_repayment_schedules')
            ?->whereDate('loan_repayment_schedules.due_date', Carbon::today())
            ->get(['loan_repayment_schedules.total_due', 'loan_repayment_schedules.total_paid']) ?? collect();

        $due = (float) $rows->sum('total_due');
        $paid = (float) $rows->sum('total_paid');

        return [
            'amount' => max(0, $due - $paid),
            'count' => $rows->count(),
            'paid_percent' => $due > 0 ? min(100, ($paid / $due) * 100) : 0,
        ];
    }

    private function getParMetrics(float $outstanding): array
    {
        $buckets = ['days_1_30' => 0, 'days_31_60' => 0, 'days_61_90' => 0, 'days_90_plus' => 0];
        $loans = [];
        $nplLoans = [];

        $rows = $this->loanChild('loan_repayment_schedules')
            ?->whereDate('loan_repayment_schedules.due_date', '<', Carbon::today())
            ->whereRaw('(loan_repayment_schedules.total_due - loan_repayment_schedules.total_paid) > 0')
            ->get([
                'loans.id as loan_id',
                'loan_repayment_schedules.due_date',
                'loan_repayment_schedules.total_due',
                'loan_repayment_schedules.total_paid',
            ]) ?? [];

        foreach ($rows as $row) {
            $days = Carbon::parse($row->due_date)->startOfDay()->diffInDays(Carbon::today());
            $key = $days <= 30 ? 'days_1_30' : ($days <= 60 ? 'days_31_60' : ($days <= 90 ? 'days_61_90' : 'days_90_plus'));

            $buckets[$key] += (float) $row->total_due - (float) $row->total_paid;
            $loans[$row->loan_id] = true;

            if ($key === 'days_90_plus') {
                $nplLoans[$row->loan_id] = true;
            }
        }

        return [
            'buckets' => $buckets,
            'total' => array_sum($buckets),
            'arrears_loans' => count($loans),
            'npl_loans' => count($nplLoans),
        ];
    }

    private function getMonthlyTrend(): array
    {
        $dateColumn = $this->has('loan_disbursements') && Schema::hasColumn('loan_disbursements', 'disbursed_at')
            ? 'disbursed_at' : 'created_at';
        $months = [];

        for ($i = 5; $i >= 0; $i--) {
            $start = Carbon::now()->startOfMonth()->subMonths($i);
            $end = $start->copy()->endOfMonth();

            $months[] = [
                'label' => $start->format('M'),
                'disbursed' => (float) ($this->loanChild('loan_disbursements')
                    ?->whereBetween("loan_disbursements.$dateColumn", [$start, $end])
                    ->sum('loan_disbursements.amount') ?? 0),
                'collected' => $this->repaymentAmount($start, $end),
            ];
        }

        return $months;
    }

    /* ---------- Organisation ---------- */

    private function countUnits(string $table, bool $all, ?array $where): int
    {
        if (! $this->has($table) || (! $all && ! $where)) {
            return 0;
        }

        $query = DB::table($table);
        $this->excludeDeleted($query, $table);

        return (int) ($all ? $query : $query->where($where))->count();
    }

    private function getOrgUnits($user, bool $all): array
    {
        [$type, $table, $column, $value] = match (true) {
            $all => ['Regions', 'regions', null, null],
            $user->region_id && ! $user->area_id => ['Areas', 'areas', 'region_id', $user->region_id],
            $user->area_id && ! $user->branch_id => ['Branches', 'branches', 'area_id', $user->area_id],
            (bool) $user->branch_id => ['Assigned branch', 'branches', 'id', $user->branch_id],
            default => ['Organisation units', null, null, null],
        };

        if (! $table || ! $this->has($table)) {
            return ['type' => $type, 'items' => collect()];
        }

        $query = DB::table($table);
        $this->excludeDeleted($query, $table);

        if ($column) {
            $query->where($column, $value);
        }

        return ['type' => $type, 'items' => $query->orderBy('name')->limit(10)->get()];
    }

    private function getScopeLabel($user): string
    {
        if ($user->hasAnyRole(['super_admin', 'operations_manager'])) {
            return 'Head Office · All regions';
        }

        foreach (['branch' => 'branches', 'area' => 'areas', 'region' => 'regions'] as $level => $table) {
            $id = $user->{$level.'_id'};

            if ($id && $this->has($table)) {
                $name = DB::table($table)->where('id', $id)->value('name');

                return ucfirst($level).' · '.($name ?: "Assigned $level");
            }
        }

        return 'No organisational scope assigned';
    }

    private function excludeDeleted($query, string $table): void
    {
        if (Schema::hasTable($table) && Schema::hasColumn($table, 'deleted_at')) {
            $query->whereNull($table.'.deleted_at');
        }
    }
}