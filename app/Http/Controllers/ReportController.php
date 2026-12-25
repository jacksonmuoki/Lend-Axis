<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\BrowsesReports;   // ← new
use App\Support\ReportSchema as S;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;


class ReportController extends Controller
{
    use BrowsesReports {
        browser as private browseReportsWithoutOrganisationOptions;
    }

    private const PER_PAGE = 100;

    /** [name, min days, max days (null = no limit), provision rate]. Edit to match your policy or regulator. */
    private const PROVISION_CLASSES = [
        ['Performing', 0, 0, 0.01],
        ['Watch', 1, 30, 0.05],
        ['Substandard', 31, 90, 0.25],
        ['Doubtful', 91, 180, 0.50],
        ['Loss', 181, null, 1.00],
    ];

    /*
    |--------------------------------------------------------------------------
    | Catalog
    |--------------------------------------------------------------------------
    */

    private function catalog(): array
    {
        return [
            // Portfolio
            'loan_register' => ['title' => 'Loan register', 'description' => 'Every loan on its own row, with balances, arrears and status', 'group' => 'Portfolio', 'dated' => false, 'status_default' => 'active'],
            'portfolio_branch' => ['title' => 'Portfolio by branch', 'description' => 'Loans, balance and PAR per branch', 'group' => 'Portfolio', 'dated' => false],
            'portfolio_product' => ['title' => 'Portfolio by loan product', 'description' => 'Loans, balance and PAR per product', 'group' => 'Portfolio', 'dated' => false],
            'portfolio_officer' => ['title' => 'Portfolio by loan officer', 'description' => 'Loans, balance and PAR per officer', 'group' => 'Portfolio', 'dated' => false],
            'par' => ['title' => 'Portfolio at risk (PAR) ageing', 'description' => 'Outstanding balance by days past due', 'group' => 'Portfolio', 'dated' => false],
            'provisioning' => ['title' => 'Classification and provisioning', 'description' => 'Loans by risk class with required provision', 'group' => 'Portfolio', 'dated' => false],

            // Arrears and risk
            'arrears' => ['title' => 'Arrears register', 'description' => 'Every loan in arrears, one per row', 'group' => 'Arrears and risk', 'dated' => false, 'status_default' => 'all'],
            'npl' => ['title' => 'Non-performing loans (NPL)', 'description' => 'Every loan more than 90 days past due', 'group' => 'Arrears and risk', 'dated' => false],
            'writeoffs' => ['title' => 'Written-off loans', 'description' => 'Every loan written off', 'group' => 'Arrears and risk', 'dated' => false],
            'maturing' => ['title' => 'Loans maturing in 30 days', 'description' => 'Active loans reaching maturity soon', 'group' => 'Arrears and risk', 'dated' => false],
            'top_borrowers' => ['title' => 'Top 20 borrowers', 'description' => 'Largest exposures and concentration', 'group' => 'Arrears and risk', 'dated' => false],

            // Dues and collections
            'dues' => ['title' => 'Installment dues', 'description' => 'Every installment due in the period, with amount paid and balance', 'group' => 'Dues and collections', 'dated' => true, 'range' => 'month_full', 'status_default' => 'all'],
            'repayments' => ['title' => 'Repayments register', 'description' => 'Every payment received, one per row', 'group' => 'Dues and collections', 'dated' => true],
            'collections_daily' => ['title' => 'Daily collections', 'description' => 'Total collected per day', 'group' => 'Dues and collections', 'dated' => true],

            // Income
            'income' => ['title' => 'Income register', 'description' => 'Interest, fees and penalties on every payment', 'group' => 'Income', 'dated' => true],
            'income_summary' => ['title' => 'Income by month', 'description' => 'Interest, fee and penalty income per month', 'group' => 'Income', 'dated' => true, 'range' => 'year'],

            // Disbursements
            'disbursements' => ['title' => 'Disbursements register', 'description' => 'Every loan disbursed in the period', 'group' => 'Disbursements', 'dated' => true],

            // Clients
            'customer_register' => ['title' => 'Customer register', 'description' => 'Every customer with active loans and balance', 'group' => 'Clients', 'dated' => false],
            'new_customers' => ['title' => 'New customers', 'description' => 'Customers registered in the period', 'group' => 'Clients', 'dated' => true],
            'dormant' => ['title' => 'Dormant clients', 'description' => 'Customers with no active loan', 'group' => 'Clients', 'dated' => false],
            'applications' => ['title' => 'Loan applications register', 'description' => 'Every application in the period', 'group' => 'Clients', 'dated' => true],

            // Savings
            'savings_register' => ['title' => 'Savings accounts register', 'description' => 'Every savings account with balance', 'group' => 'Savings', 'dated' => false],
        ];
    }

    private function defaultRange(string $range): array
    {
        return match ($range) {
            'year' => [now()->subMonths(11)->startOfMonth()->toDateString(), now()->toDateString()],
            'month_full' => [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()],
            default => [now()->startOfMonth()->toDateString(), now()->toDateString()],
        };
    }

    /*
    |--------------------------------------------------------------------------
    | Pages
    |--------------------------------------------------------------------------
    */

    /**
     * Reports overview.
     *
     * The shared BrowsesReports trait prepares every variable required by
     * resources/views/reports/index.blade.php. Keep the Blade view unchanged
     * and use the trait as the single browser entry point.
     */
    public function index(Request $request)
    {
        return $this->browser($request);
    }

    /**
     * The report browser trait supplies the report data and filtering flow.
     * This wrapper replaces its organisation dropdown datasets with values
     * read directly from the configured Region, Area and Branch tables.
     * It deliberately uses the real database columns rather than requiring
     * optional ReportSchema column aliases for region and area names.
     */
    public function browser(Request $request)
    {
        $view = $this->browseReportsWithoutOrganisationOptions($request);

        if (!$view instanceof \Illuminate\View\View) {
            return $view;
        }

        $tableFor = function (string $logical, string $fallback): ?string {
            $table = S::table($logical);

            if ($table && Schema::hasTable($table)) {
                return $table;
            }

            return Schema::hasTable($fallback) ? $fallback : null;
        };

        $columnFor = function (?string $table, string $logical, string $field, array $fallbacks): ?string {
            if (!$table) {
                return null;
            }

            $mapped = S::col($logical, $field);
            if ($mapped && Schema::hasColumn($table, $mapped)) {
                return $mapped;
            }

            foreach ($fallbacks as $column) {
                if (Schema::hasColumn($table, $column)) {
                    return $column;
                }
            }

            return null;
        };

        $regionTable = $tableFor('regions', 'regions');
        $areaTable = $tableFor('areas', 'areas');
        $branchTable = $tableFor('branches', 'branches');

        $regionName = $columnFor($regionTable, 'regions', 'name', ['name', 'region_name', 'title']);
        $areaName = $columnFor($areaTable, 'areas', 'name', ['name', 'area_name', 'title']);
        $branchName = $columnFor($branchTable, 'branches', 'name', ['name', 'branch_name', 'title']);
        $areaRegion = $columnFor($areaTable, 'areas', 'region_id', ['region_id']);
        $branchArea = $columnFor($branchTable, 'branches', 'area_id', ['area_id']);
        $branchRegion = $columnFor($branchTable, 'branches', 'region_id', ['region_id']);

        $regions = $regionTable && $regionName
            ? DB::table($regionTable)
                ->select('id', DB::raw("`{$regionName}` as name"))
                ->orderBy('name')
                ->get()
            : collect();

        $areas = $areaTable && $areaName
            ? DB::table($areaTable)
                ->select('id', DB::raw("`{$areaName}` as name"))
                ->when($areaRegion, fn ($query) => $query->addSelect($areaRegion . ' as region_id'))
                ->orderBy('name')
                ->get()
            : collect();

        $branches = collect();

        if ($branchTable && $branchName) {
            $query = DB::table($branchTable . ' as report_branches')
                ->select('report_branches.id')
                ->addSelect(DB::raw("report_branches.`{$branchName}` as name"));

            if ($branchArea) {
                $query->addSelect(DB::raw("report_branches.`{$branchArea}` as area_id"));
            }

            if ($branchRegion) {
                $query->addSelect(DB::raw("report_branches.`{$branchRegion}` as region_id"));
            } elseif ($branchArea && $areaTable && $areaRegion) {
                $query->leftJoin($areaTable . ' as report_areas', 'report_areas.id', '=', 'report_branches.' . $branchArea)
                    ->addSelect(DB::raw("report_areas.`{$areaRegion}` as region_id"));
            }

            $branches = $query->orderBy('name')->get();
        }

        // Build the Status dropdown from the selected report's own filter
        // options. A single global status list mixes loan, customer, savings,
        // ageing and installment values, which can produce invalid filters.
        $viewData = $view->getData();
        $selectedReport = trim((string) ($viewData['selectedReport'] ?? $request->input('report', '')));
        $statusMap = [];

        if ($selectedReport !== '') {
            $builder = 'build' . Str::studly($selectedReport);

            if (method_exists($this, $builder)) {
                $reportFilters = (array) ($viewData['filters'] ?? []);
                $reportFilters['status'] = '';

                $reportData = $this->{$builder}($reportFilters);
                $statusOptions = is_array($reportData['status_options'] ?? null)
                    ? $reportData['status_options']
                    : [];

                // The Blade view already supplies the blank "All statuses"
                // option, so do not duplicate empty option keys.
                $statusMap = array_values(array_filter(
                    array_map('strval', array_keys($statusOptions)),
                    fn ($status) => $status !== ''
                ));
            }
        }

        $view->with([
            'regions' => $regions,
            'areas' => $areas,
            'branches' => $branches,
            'statusMap' => $statusMap,
        ]);

        return $view;
    }

    public function diagnostics()
    {
        $tables = [];

        foreach (array_keys(config('reports.tables')) as $logical) {
            $table = S::table($logical);
            $fields = [];

            foreach (array_keys(config("reports.columns.$logical", [])) as $field) {
                $fields[] = [
                    'field' => $field,
                    'column' => S::col($logical, $field),
                    'looked' => implode(', ', (array) config("reports.columns.$logical.$field")),
                ];
            }

            $tables[] = [
                'logical' => $logical,
                'table' => $table,
                'rows' => $table ? DB::table($table)->count() : null,
                'candidates' => implode(', ', (array) config("reports.tables.$logical")),
                'fields' => $fields,
            ];
        }

        return view('reports.diagnostics', [
            'tables' => $tables,
            'allStatuses' => S::allStatuses(),
            'active' => S::statuses('active'),
            'closed' => S::statuses('closed'),
            'writtenOff' => S::statuses('written_off'),
            'arrearsSource' => config('reports.arrears_source', 'auto'),
        ]);
    }

    public function show(Request $request, string $report)
    {
        $catalog = $this->catalog();

        abort_unless(isset($catalog[$report]), 404);

        $meta = $catalog[$report];

        $request->validate([
            'from' => 'nullable|date',
            'to' => 'nullable|date',
            'region_id' => 'nullable|integer',
            'area_id' => 'nullable|integer',
            'branch_id' => 'nullable|integer',
            'status' => 'nullable|string|max:60',
            'q' => 'nullable|string|max:100',
        ]);

        [$from, $to] = $this->defaultRange($meta['range'] ?? 'month');

        $filters = [
            'from' => $request->input('from') ?: $from,
            'to' => $request->input('to') ?: $to,
            'region_id' => $request->input('region_id'),
            'area_id' => $request->input('area_id'),
            'branch_id' => $request->input('branch_id'),
            'status' => (string) ($request->input('status') ?? ($meta['status_default'] ?? '')),
            'q' => trim((string) $request->input('q', '')),
        ];

        // Safe: $report is validated against the catalog above.
        $data = $this->{'build' . Str::studly($report)}($filters);

        $data += [
            'summary' => [], 'columns' => [], 'rows' => [], 'query' => null, 'totals' => [],
            'notice' => null, 'status_options' => [], 'status_label' => 'Status', 'searchable' => false,
        ];

        if ($request->query('export') === 'csv') {
            return $this->csv($report, $data);
        }

        if ($data['query']) {
            $rows = $data['query']->paginate(self::PER_PAGE)->withQueryString();
            $rows->through(fn($row) => (array) $row);
            $data['rows'] = $rows;
        } elseif (!$data['totals']) {
            foreach ($data['columns'] as $col) {
                if (!empty($col['total'])) {
                    $data['totals'][$col['key']] = collect($data['rows'])->sum($col['key']);
                }
            }
        }

        $branchTable = S::table('branches');
        $areaTable = S::table('areas');
        $regionTable = S::table('regions');

        $regions = $regionTable && Schema::hasColumn($regionTable, 'name')
            ? DB::table($regionTable)->select('id', 'name')->orderBy('name')->get()
            : collect();

        $areas = $areaTable && Schema::hasColumn($areaTable, 'name')
            ? DB::table($areaTable)->select('id', 'name')
                ->when(Schema::hasColumn($areaTable, 'region_id'), fn($q) => $q->addSelect('region_id'))
                ->orderBy('name')->get()
            : collect();

        $branches = collect();
        if ($branchTable) {
            $branchesQuery = DB::table($branchTable . ' as bs')
                ->selectRaw('bs.id, ' . (Schema::hasColumn($branchTable, 'name') ? 'bs.name' : 'CAST(bs.id AS CHAR)') . ' as name');
            if (Schema::hasColumn($branchTable, 'area_id')) {
                $branchesQuery->addSelect('bs.area_id');
            }
            if (Schema::hasColumn($branchTable, 'region_id')) {
                $branchesQuery->addSelect('bs.region_id');
            } elseif ($areaTable && Schema::hasColumn($branchTable, 'area_id') && Schema::hasColumn($areaTable, 'region_id')) {
                $branchesQuery->leftJoin($areaTable . ' as ba', 'ba.id', '=', 'bs.area_id')
                    ->addSelect(DB::raw('ba.region_id as region_id'));
            }
            $branches = $branchesQuery->orderBy('name')->get();
        }

        return view('reports.show', $data + [
            'slug' => $report,
            'title' => $meta['title'],
            'description' => $meta['description'],
            'dated' => $meta['dated'],
            'filters' => $filters,
            'statusOptions' => $data['status_options'],
            'statusLabel' => $data['status_label'],
            'searchable' => $data['searchable'],
            'regions' => $regions,
            'areas' => $areas,
            'branches' => $branches,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Shared helpers
    |--------------------------------------------------------------------------
    */

    private function csv(string $report, array $data)
    {
        $columns = $data['columns'];
        $keys = array_column($columns, 'key');

        return response()->streamDownload(function () use ($data, $columns, $keys) {
            $out = fopen('php://output', 'w');

            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, array_column($columns, 'label'));

            if ($data['query']) {
                foreach ($data['query']->cursor() as $row) {
                    fputcsv($out, array_map(fn($k) => $row->{$k} ?? '', $keys));
                }
            } else {
                foreach ($data['rows'] as $row) {
                    fputcsv($out, array_map(fn($k) => $row[$k] ?? '', $keys));
                }
            }

            fclose($out);
        }, $report . '-' . now()->format('Ymd') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function c(string $key, string $label, string $type, string $expr, bool $total = false): array
    {
        return ['key' => $key, 'label' => $label, 'type' => $type, 'expr' => $expr, 'total' => $total];
    }

    private function n(string $expr): string
    {
        return $expr === 'NULL' ? '0' : "COALESCE($expr, 0)";
    }

    private function pct($part, $whole): float
    {
        return $whole > 0 ? ((float) $part / (float) $whole) * 100 : 0;
    }

    private function period(array $f): array
    {
        return [$f['from'] . ' 00:00:00', $f['to'] . ' 23:59:59'];
    }

    private function toRows($collection): array
    {
        return collect($collection)->map(fn($r) => (array) $r)->values()->all();
    }

    private function monthLabel(string $ym): string
    {
        return \Carbon\Carbon::createFromFormat('!Y-m', $ym)->format('M Y');
    }

    private function quoted(array $values): string
    {
        $pdo = DB::connection()->getPdo();

        return '(' . implode(',', array_map(fn($v) => $pdo->quote((string) $v), $values ?: ['__none__'])) . ')';
    }

    /** Returns a notice if any needed table/field is missing, otherwise null. */
    private function need(array $pairs): ?string
    {
        $missing = [];

        foreach ($pairs as [$logical, $field]) {
            if (!S::table($logical)) {
                $missing[] = "the {$logical} table";
            } elseif (!S::col($logical, $field)) {
                $missing[] = "{$logical}.{$field}";
            }
        }

        if (!$missing) {
            return null;
        }

        return 'This report cannot run yet because these were not found in your database: '
            . implode(', ', array_unique($missing))
            . '. Open Reports → Diagnostics to see what was detected, then add your real names to config/reports.php.';
    }

    private function blank(string $notice): array
    {
        return ['summary' => [], 'columns' => [], 'rows' => [], 'query' => null, 'totals' => [], 'notice' => $notice];
    }

    private function result(array $summary, array $columns, array $rows, ?string $notice = null): array
    {
        return ['summary' => $summary, 'columns' => $columns, 'rows' => $rows, 'query' => null, 'totals' => [], 'notice' => $notice];
    }

    /** One-record-per-row report: builds the row query, summary cards and grand totals. */
    private function register(array $spec): array
    {
        $base = $spec['query'];
        $cols = $spec['columns'];

        $query = (clone $base)->select(array_map(
            fn($c) => DB::raw($c['expr'] . ' as `' . $c['key'] . '`'),
            $cols
        ));

        foreach ($spec['order'] as $order) {
            $query->orderByRaw($order);
        }

        $summary = [];

        if (!empty($spec['summary'])) {
            $sql = [];

            foreach ($spec['summary'] as $i => $s) {
                $sql[] = $s['expr'] . ' as s' . $i;
            }

            $agg = (clone $base)->selectRaw(implode(', ', $sql))->first();

            foreach ($spec['summary'] as $i => $s) {
                $summary[] = ['label' => $s['label'], 'value' => $agg->{'s' . $i} ?? 0, 'type' => $s['type']];
            }
        }

        $totals = [];
        $sums = [];

        foreach ($cols as $col) {
            if (!empty($col['total']) && $col['expr'] !== 'NULL') {
                $sums[] = 'COALESCE(SUM(' . $col['expr'] . '), 0) as `' . $col['key'] . '`';
            }
        }

        if ($sums) {
            $totals = (array) (clone $base)->selectRaw(implode(', ', $sums))->first();
        }

        return [
            'summary' => $summary,
            'columns' => $cols,
            'query' => $query,
            'rows' => [],
            'totals' => $totals,
            'notice' => $spec['notice'] ?? null,
        ];
    }

    private function search($q, array $f, array $exprs): void
    {
        $exprs = array_values(array_filter($exprs, fn($e) => $e !== 'NULL'));

        if ($f['q'] === '' || !$exprs) {
            return;
        }

        $term = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $f['q']) . '%';

        $q->where(function ($w) use ($exprs, $term) {
            foreach ($exprs as $expr) {
                $w->orWhereRaw("$expr LIKE ?", [$term]);
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Loan helpers (loans alias = l, customers = c, branches = b, products = p, officers = u)
    |--------------------------------------------------------------------------
    */

    private function branchRef(): ?string
    {
        if ($col = S::col('loans', 'branch_id')) {
            return "l.$col";
        }

        if (S::table('customers') && S::col('loans', 'customer_id') && ($col = S::col('customers', 'branch_id'))) {
            return "c.$col";
        }

        return null;
    }

    private function joinsOk(string $what): bool
    {
        return match ($what) {
            'customers' => (bool) (S::table('customers') && S::col('loans', 'customer_id')),
            'branches' => (bool) (S::table('branches') && $this->branchRef()),
            'products' => (bool) (S::table('products') && S::col('loans', 'product_id')),
            'officers' => (bool) (S::table('users') && S::col('loans', 'officer_id')),
            default => false,
        };
    }

    private function withLoanJoins($q)
    {
        if ($this->joinsOk('customers')) {
            $q->leftJoin(S::table('customers') . ' as c', 'c.id', '=', 'l.' . S::col('loans', 'customer_id'));
        }

        if ($this->joinsOk('branches')) {
            $q->leftJoin(S::table('branches') . ' as b', 'b.id', '=', $this->branchRef());
        }

        if ($this->joinsOk('products')) {
            $q->leftJoin(S::table('products') . ' as p', 'p.id', '=', 'l.' . S::col('loans', 'product_id'));
        }

        if ($this->joinsOk('officers')) {
            $q->leftJoin(S::table('users') . ' as u', 'u.id', '=', 'l.' . S::col('loans', 'officer_id'));
        }

        return $q;
    }

    /**
     * Build the set of branches matching the selected Region → Area → Branch.
     * The relationship is discovered from the actual schema so this works
     * whether region_id lives directly on branches or through areas.
     */
    private function branchScopeQuery(array $f)
    {
        $table = S::table('branches');

        if (!$table) {
            return null;
        }

        $branchArea = Schema::hasColumn($table, 'area_id') ? 'area_id' : null;
        $branchRegion = Schema::hasColumn($table, 'region_id') ? 'region_id' : null;
        $areaTable = S::table('areas');
        $areaRegion = $areaTable && Schema::hasColumn($areaTable, 'region_id') ? 'region_id' : null;

        $query = DB::table($table . ' as scope_b')->select('scope_b.id');

        if (!empty($f['branch_id'])) {
            $query->where('scope_b.id', $f['branch_id']);
        }

        if (!empty($f['area_id'])) {
            if ($branchArea) {
                $query->where('scope_b.' . $branchArea, $f['area_id']);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        if (!empty($f['region_id'])) {
            if ($branchRegion) {
                $query->where('scope_b.' . $branchRegion, $f['region_id']);
            } elseif ($branchArea && $areaTable && $areaRegion) {
                $query->whereIn('scope_b.' . $branchArea, function ($areas) use ($areaTable, $areaRegion, $f) {
                    $areas->select('scope_a.id')->from($areaTable . ' as scope_a')
                        ->where('scope_a.' . $areaRegion, $f['region_id']);
                });
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        return $query;
    }

    private function hasBranchScope(array $f): bool
    {
        return !empty($f['region_id']) || !empty($f['area_id']) || !empty($f['branch_id']);
    }

    private function applyBranch($q, array $f): void
    {
        if (!$this->hasBranchScope($f)) {
            return;
        }

        $ref = $this->branchRef();
        $scope = $this->branchScopeQuery($f);

        if ($ref && $scope) {
            $q->whereIn($ref, $scope);
        } else {
            // Fail closed: never return an unfiltered report when a requested
            // organisational scope cannot be resolved.
            $q->whereRaw('1 = 0');
        }
    }

    private function loansBase(array $f, ?array $statuses = null)
    {
        $q = DB::table(S::table('loans') . ' as l');

        $this->withLoanJoins($q);

        if ($statuses !== null && ($sc = S::col('loans', 'status'))) {
            $q->whereIn("l.$sc", $statuses ?: ['__none__']);
        }

        $this->applyBranch($q, $f);

        return $q;
    }

    private function lf(string $field): string
    {
        return S::ex('loans', $field, 'l');
    }

    private function loanNo(): string
    {
        $col = S::col('loans', 'number');

        return $col ? "l.$col" : 'CAST(l.id AS CHAR)';
    }

    private function cx(string $field): string
    {
        return $this->joinsOk('customers') ? S::ex('customers', $field, 'c') : 'NULL';
    }

   private function custName(): string
{
    return $this->joinsOk('customers') ? S::personName('customers', 'c') : 'NULL';
}

    private function branchName(): string
    {
        return $this->joinsOk('branches') ? 'b.' . (S::col('branches', 'name') ?? 'id') : 'NULL';
    }

    private function productName(): string
    {
        return $this->joinsOk('products') ? S::ex('products', 'name', 'p') : 'NULL';
    }

    private function officerName(): string
    {
        return $this->joinsOk('officers') ? S::ex('users', 'name', 'u') : 'NULL';
    }

    private function feeExpr(): string
    {
        $parts = [];

        foreach (['processing_fee', 'insurance_fee', 'other_fee'] as $field) {
            if ($col = S::col('loans', $field)) {
                $parts[] = "COALESCE(l.$col, 0)";
            }
        }

        return $parts ? '(' . implode(' + ', $parts) . ')' : '0';
    }

    /* ------------------------- installment schedule ------------------------- */

    private function sched(string $a = 's'): ?array
    {
        $table = S::table('schedule');
        $loan = S::col('schedule', 'loan_id');
        $date = S::col('schedule', 'due_date');
        $due = S::col('schedule', 'due');

        if (!$table || !$loan || !$date || !$due) {
            return null;
        }

        $paidCol = S::col('schedule', 'paid');
        $balCol = S::col('schedule', 'balance');
        $dueX = "$a.$due";

        $paid = $paidCol ? "COALESCE($a.$paidCol, 0)" : ($balCol ? "($dueX - COALESCE($a.$balCol, 0))" : '0');
        $bal = $paidCol ? "($dueX - COALESCE($a.$paidCol, 0))" : ($balCol ? "COALESCE($a.$balCol, 0)" : $dueX);

        return [
            'table' => $table,
            'loan' => "$a.$loan",
            'date' => "$a.$date",
            'due' => $dueX,
            'paid' => $paid,
            'bal' => $bal,
            'tracked' => (bool) ($paidCol || $balCol),
        ];
    }

    /** Days past due per loan: loan column, or computed from the installment schedule. */
    private function dpd(): string
    {
        $col = S::col('loans', 'dpd');

        if ($col && config('reports.arrears_source', 'auto') !== 'schedule') {
            return "COALESCE(l.$col, 0)";
        }

        if ($s = $this->sched('sx')) {
            return "(SELECT COALESCE(MAX(DATEDIFF(CURDATE(), {$s['date']})), 0) FROM {$s['table']} sx WHERE {$s['loan']} = l.id AND {$s['bal']} > 0 AND {$s['date']} < CURDATE())";
        }

        return $col ? "COALESCE(l.$col, 0)" : '0';
    }

    /** Arrears amount per loan: loan column, or overdue unpaid installments. */
    private function arrears(): string
    {
        $col = S::col('loans', 'arrears');

        if ($col && config('reports.arrears_source', 'auto') !== 'schedule') {
            return "COALESCE(l.$col, 0)";
        }

        if ($s = $this->sched('sx')) {
            return "(SELECT COALESCE(SUM({$s['bal']}), 0) FROM {$s['table']} sx WHERE {$s['loan']} = l.id AND {$s['bal']} > 0 AND {$s['date']} < CURDATE())";
        }

        return $col ? "COALESCE(l.$col, 0)" : '0';
    }

    private const NO_DPD = 'Days past due could not be determined: there is no days-past-due or arrears column on loans and no installment schedule was found, so ageing figures show zero. Open Reports → Diagnostics.';

    /* ------------------------------ repayments ------------------------------ */

    private function rx(string $field): string
    {
        return S::ex('repayments', $field, 'r');
    }

    private function repaymentsNeed(): ?string
    {
        return $this->need([['loans', 'principal'], ['repayments', 'loan_id'], ['repayments', 'amount'], ['repayments', 'paid_at']]);
    }

    private function repaymentsBase(array $f)
    {
        $q = DB::table(S::table('repayments') . ' as r')
            ->join(S::table('loans') . ' as l', 'l.id', '=', 'r.' . S::col('repayments', 'loan_id'));

        $this->withLoanJoins($q);
        $this->applyBranch($q, $f);

        return $q->whereBetween('r.' . S::col('repayments', 'paid_at'), $this->period($f));
    }

    private function incomeParts(): array
    {
        return array_filter([
            'interest' => S::col('repayments', 'interest'),
            'fees' => S::col('repayments', 'fees'),
            'penalty' => S::col('repayments', 'penalty'),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | PORTFOLIO
    |--------------------------------------------------------------------------
    */

    private function buildLoanRegister(array $f): array
    {
        if ($m = $this->need([['loans', 'principal'], ['loans', 'outstanding']])) {
            return $this->blank($m);
        }

        $set = match ($f['status'] ?: 'active') {
            'all' => null,
            'closed' => S::statuses('closed'),
            'written_off' => S::statuses('written_off'),
            default => S::statuses('active'),
        };

        $q = $this->loansBase($f, $set);
        $this->search($q, $f, [$this->loanNo(), $this->custName(), $this->cx('phone')]);

        $pr = $this->n($this->lf('principal'));
        $out = $this->n($this->lf('outstanding'));
        $arr = $this->arrears();

        $data = $this->register([
            'query' => $q,
            'columns' => [
                $this->c('loan_number', 'Loan', 'text', $this->loanNo()),
                $this->c('customer', 'Customer', 'text', $this->custName()),
                $this->c('phone', 'Phone', 'text', $this->cx('phone')),
                $this->c('branch', 'Branch', 'text', $this->branchName()),
                $this->c('product', 'Product', 'text', $this->productName()),
                $this->c('officer', 'Loan officer', 'text', $this->officerName()),
                $this->c('disbursed', 'Disbursed', 'date', $this->lf('disbursed_at')),
                $this->c('maturity', 'Maturity', 'date', $this->lf('maturity')),
                $this->c('principal', 'Principal', 'money', $pr, true),
                $this->c('outstanding', 'Outstanding', 'money', $out, true),
                $this->c('arrears', 'Arrears', 'money', $arr, true),
                $this->c('dpd', 'Days past due', 'number', $this->dpd()),
                $this->c('status', 'Status', 'text', $this->lf('status')),
            ],
            'order' => [$this->lf('disbursed_at') . ' DESC', 'l.id DESC'],
            'summary' => [
                ['label' => 'Loans', 'expr' => 'COUNT(*)', 'type' => 'number'],
                ['label' => 'Principal disbursed', 'expr' => "COALESCE(SUM($pr), 0)", 'type' => 'money'],
                ['label' => 'Outstanding balance', 'expr' => "COALESCE(SUM($out), 0)", 'type' => 'money'],
                ['label' => 'Arrears', 'expr' => "COALESCE(SUM($arr), 0)", 'type' => 'money'],
            ],
        ]);

        return $data + [
            'status_options' => ['active' => 'Active loans', 'all' => 'All loans', 'closed' => 'Closed loans', 'written_off' => 'Written-off loans'],
            'status_label' => 'Show',
            'searchable' => true,
        ];
    }

    private function portfolioBy(array $f, string $label, string $heading): array
    {
        if ($m = $this->need([['loans', 'outstanding']])) {
            return $this->blank($m);
        }

        $dpd = $this->dpd();
        $out = $this->n($this->lf('outstanding'));
        $cust = S::col('loans', 'customer_id');
        $borrowers = $cust ? "COUNT(DISTINCT l.$cust)" : 'COUNT(*)';

        $agg = "COUNT(*) as loans,
                $borrowers as borrowers,
                COALESCE(SUM($out), 0) as outstanding,
                COALESCE(SUM(CASE WHEN $dpd > 0 THEN $out ELSE 0 END), 0) as at_risk,
                COALESCE(SUM(CASE WHEN $dpd > 30 THEN $out ELSE 0 END), 0) as par30_amt,
                COALESCE(SUM(CASE WHEN $dpd > 90 THEN $out ELSE 0 END), 0) as npl_amt";

        $active = S::statuses('active');

        $rows = $this->toRows(
            $this->loansBase($f, $active)
                ->groupByRaw($label)
                ->orderByRaw("SUM($out) DESC")
                ->limit(200)
                ->selectRaw("$label as label, $agg")
                ->get()
        );

        $t = $this->loansBase($f, $active)->selectRaw($agg)->first();

        foreach ($rows as &$row) {
            $row['share'] = $this->pct($row['outstanding'], $t->outstanding);
            $row['par1'] = $this->pct($row['at_risk'], $row['outstanding']);
            $row['par30'] = $this->pct($row['par30_amt'], $row['outstanding']);
            $row['npl'] = $this->pct($row['npl_amt'], $row['outstanding']);
        }
        unset($row);

        return $this->result(
            [
                ['label' => 'Active loans', 'value' => $t->loans, 'type' => 'number'],
                ['label' => 'Active borrowers', 'value' => $t->borrowers, 'type' => 'number'],
                ['label' => 'Outstanding balance', 'value' => $t->outstanding, 'type' => 'money'],
                ['label' => 'PAR 30', 'value' => $this->pct($t->par30_amt, $t->outstanding), 'type' => 'percent'],
            ],
            [
                ['key' => 'label', 'label' => $heading, 'type' => 'text'],
                ['key' => 'loans', 'label' => 'Loans', 'type' => 'number', 'total' => true],
                ['key' => 'borrowers', 'label' => 'Borrowers', 'type' => 'number'],
                ['key' => 'outstanding', 'label' => 'Outstanding', 'type' => 'money', 'total' => true],
                ['key' => 'share', 'label' => '% of portfolio', 'type' => 'percent'],
                ['key' => 'par1', 'label' => 'PAR 1+', 'type' => 'percent'],
                ['key' => 'par30', 'label' => 'PAR 30', 'type' => 'percent'],
                ['key' => 'npl', 'label' => 'NPL (90+)', 'type' => 'percent'],
            ],
            $rows,
            $dpd === '0' ? self::NO_DPD : null
        );
    }

    private function buildPortfolioBranch(array $f): array
    {
        return $this->portfolioBy($f, "COALESCE({$this->branchName()}, 'Unassigned')", 'Branch');
    }

    private function buildPortfolioProduct(array $f): array
    {
        if (!$this->joinsOk('products')) {
            return $this->blank($this->need([['products', 'name'], ['loans', 'product_id']]) ?? 'Loan products could not be linked to loans.');
        }

        return $this->portfolioBy($f, "COALESCE({$this->productName()}, 'Unassigned')", 'Loan product');
    }

    private function buildPortfolioOfficer(array $f): array
    {
        if (!$this->joinsOk('officers')) {
            return $this->blank($this->need([['users', 'name'], ['loans', 'officer_id']]) ?? 'Loan officers could not be linked to loans.');
        }

        return $this->portfolioBy($f, "COALESCE({$this->officerName()}, 'Unassigned')", 'Loan officer');
    }

    private function buildPar(array $f): array
    {
        if ($m = $this->need([['loans', 'outstanding']])) {
            return $this->blank($m);
        }

        $dpd = $this->dpd();
        $out = $this->n($this->lf('outstanding'));

        $t = $this->loansBase($f, S::statuses('active'))->selectRaw("
            COALESCE(SUM($out), 0) as total,
            COALESCE(SUM(CASE WHEN $dpd BETWEEN 1 AND 30 THEN $out ELSE 0 END), 0) as a1,
            COUNT(CASE WHEN $dpd BETWEEN 1 AND 30 THEN 1 END) as n1,
            COALESCE(SUM(CASE WHEN $dpd BETWEEN 31 AND 60 THEN $out ELSE 0 END), 0) as a2,
            COUNT(CASE WHEN $dpd BETWEEN 31 AND 60 THEN 1 END) as n2,
            COALESCE(SUM(CASE WHEN $dpd BETWEEN 61 AND 90 THEN $out ELSE 0 END), 0) as a3,
            COUNT(CASE WHEN $dpd BETWEEN 61 AND 90 THEN 1 END) as n3,
            COALESCE(SUM(CASE WHEN $dpd > 90 THEN $out ELSE 0 END), 0) as a4,
            COUNT(CASE WHEN $dpd > 90 THEN 1 END) as n4
        ")->first();

        $total = (float) $t->total;

        $rows = [
            ['bucket' => '1–30 days', 'loans' => $t->n1, 'amount' => $t->a1],
            ['bucket' => '31–60 days', 'loans' => $t->n2, 'amount' => $t->a2],
            ['bucket' => '61–90 days', 'loans' => $t->n3, 'amount' => $t->a3],
            ['bucket' => '90+ days', 'loans' => $t->n4, 'amount' => $t->a4],
        ];

        foreach ($rows as &$r) {
            $r['percent'] = $this->pct($r['amount'], $total);
        }
        unset($r);

        $par = array_sum(array_column($rows, 'amount'));

        return $this->result(
            [
                ['label' => 'Outstanding balance', 'value' => $total, 'type' => 'money'],
                ['label' => 'Amount at risk', 'value' => $par, 'type' => 'money'],
                ['label' => 'Total PAR', 'value' => $this->pct($par, $total), 'type' => 'percent'],
                ['label' => 'Loans in arrears', 'value' => array_sum(array_column($rows, 'loans')), 'type' => 'number'],
            ],
            [
                ['key' => 'bucket', 'label' => 'Days past due', 'type' => 'text'],
                ['key' => 'loans', 'label' => 'Loans', 'type' => 'number', 'total' => true],
                ['key' => 'amount', 'label' => 'Outstanding', 'type' => 'money', 'total' => true],
                ['key' => 'percent', 'label' => '% of portfolio', 'type' => 'percent'],
            ],
            $rows,
            $dpd === '0' ? self::NO_DPD : null
        );
    }

    private function buildProvisioning(array $f): array
    {
        if ($m = $this->need([['loans', 'outstanding']])) {
            return $this->blank($m);
        }

        $dpd = $this->dpd();
        $out = $this->n($this->lf('outstanding'));
        $selects = [];

        foreach (self::PROVISION_CLASSES as $i => [, $min, $max]) {
            $cond = $max === null ? "$dpd >= $min" : "$dpd BETWEEN $min AND $max";
            $selects[] = "COUNT(CASE WHEN $cond THEN 1 END) as n$i";
            $selects[] = "COALESCE(SUM(CASE WHEN $cond THEN $out ELSE 0 END), 0) as a$i";
        }

        $t = $this->loansBase($f, S::statuses('active'))->selectRaw(implode(', ', $selects))->first();

        $rows = [];

        foreach (self::PROVISION_CLASSES as $i => [$name, $min, $max, $rate]) {
            $balance = (float) $t->{'a' . $i};

            $rows[] = [
                'class' => $name,
                'days' => $max === null ? "$min+ days" : ($min === $max ? 'Current' : "$min–$max days"),
                'loans' => $t->{'n' . $i},
                'balance' => $balance,
                'rate' => $rate * 100,
                'provision' => $balance * $rate,
            ];
        }

        $balance = array_sum(array_column($rows, 'balance'));
        $provision = array_sum(array_column($rows, 'provision'));

        return $this->result(
            [
                ['label' => 'Outstanding balance', 'value' => $balance, 'type' => 'money'],
                ['label' => 'Required provision', 'value' => $provision, 'type' => 'money'],
                ['label' => 'Provision coverage', 'value' => $this->pct($provision, $balance), 'type' => 'percent'],
            ],
            [
                ['key' => 'class', 'label' => 'Classification', 'type' => 'text'],
                ['key' => 'days', 'label' => 'Days past due', 'type' => 'text'],
                ['key' => 'loans', 'label' => 'Loans', 'type' => 'number', 'total' => true],
                ['key' => 'balance', 'label' => 'Outstanding', 'type' => 'money', 'total' => true],
                ['key' => 'rate', 'label' => 'Provision rate', 'type' => 'percent'],
                ['key' => 'provision', 'label' => 'Provision required', 'type' => 'money', 'total' => true],
            ],
            $rows,
            $dpd === '0' ? self::NO_DPD : null
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ARREARS AND RISK
    |--------------------------------------------------------------------------
    */

    private function overdue(array $f, int $minDpd, bool $buckets): array
    {
        if ($m = $this->need([['loans', 'outstanding']])) {
            return $this->blank($m);
        }

        $dpd = $this->dpd();

        if ($dpd === '0') {
            return $this->blank(self::NO_DPD);
        }

        $out = $this->n($this->lf('outstanding'));
        $arr = $this->arrears();

        $q = $this->loansBase($f, S::statuses('active'))->whereRaw("$dpd >= ?", [$minDpd]);

        if ($buckets) {
            match ($f['status']) {
                '1_30' => $q->whereRaw("$dpd BETWEEN 1 AND 30"),
                '31_60' => $q->whereRaw("$dpd BETWEEN 31 AND 60"),
                '61_90' => $q->whereRaw("$dpd BETWEEN 61 AND 90"),
                '90_plus' => $q->whereRaw("$dpd > 90"),
                default => null,
            };
        }

        $this->search($q, $f, [$this->loanNo(), $this->custName(), $this->cx('phone')]);

        $data = $this->register([
            'query' => $q,
            'columns' => [
                $this->c('loan_number', 'Loan', 'text', $this->loanNo()),
                $this->c('customer', 'Customer', 'text', $this->custName()),
                $this->c('phone', 'Phone', 'text', $this->cx('phone')),
                $this->c('branch', 'Branch', 'text', $this->branchName()),
                $this->c('officer', 'Loan officer', 'text', $this->officerName()),
                $this->c('disbursed', 'Disbursed', 'date', $this->lf('disbursed_at')),
                $this->c('outstanding', 'Outstanding', 'money', $out, true),
                $this->c('arrears', 'Arrears', 'money', $arr, true),
                $this->c('dpd', 'Days past due', 'number', $dpd),
                $this->c('bucket', 'Ageing', 'text', "CASE WHEN $dpd > 90 THEN '90+ days' WHEN $dpd > 60 THEN '61–90 days' WHEN $dpd > 30 THEN '31–60 days' ELSE '1–30 days' END"),
            ],
            'order' => ["$dpd DESC", 'l.id'],
            'summary' => [
                ['label' => 'Loans', 'expr' => 'COUNT(*)', 'type' => 'number'],
                ['label' => 'Arrears amount', 'expr' => "COALESCE(SUM($arr), 0)", 'type' => 'money'],
                ['label' => 'Outstanding balance', 'expr' => "COALESCE(SUM($out), 0)", 'type' => 'money'],
            ],
        ]);

        $portfolio = (float) $this->loansBase($f, S::statuses('active'))->selectRaw("COALESCE(SUM($out), 0) as t")->value('t');
        $atRisk = (float) ($data['summary'][2]['value'] ?? 0);

        $data['summary'][] = ['label' => 'Share of portfolio', 'value' => $this->pct($atRisk, $portfolio), 'type' => 'percent'];

        return $data + ['searchable' => true];
    }

    private function buildArrears(array $f): array
    {
        $data = $this->overdue($f, 1, true);

        return $data + [
            'status_options' => ['all' => 'All ageing', '1_30' => '1–30 days', '31_60' => '31–60 days', '61_90' => '61–90 days', '90_plus' => '90+ days'],
            'status_label' => 'Ageing',
        ];
    }

    private function buildNpl(array $f): array
    {
        return $this->overdue($f, 91, false);
    }

    private function buildWriteoffs(array $f): array
    {
        if ($m = $this->need([['loans', 'outstanding']])) {
            return $this->blank($m);
        }

        $set = S::statuses('written_off');

        if (!$set) {
            return $this->blank('No loans with a written-off status were found. Statuses in your data: ' . (implode(', ', S::allStatuses()) ?: 'none') . '.');
        }

        $q = $this->loansBase($f, $set);
        $this->search($q, $f, [$this->loanNo(), $this->custName(), $this->cx('phone')]);

        $pr = $this->n($this->lf('principal'));
        $out = $this->n($this->lf('outstanding'));

        return $this->register([
            'query' => $q,
            'columns' => [
                $this->c('loan_number', 'Loan', 'text', $this->loanNo()),
                $this->c('customer', 'Customer', 'text', $this->custName()),
                $this->c('phone', 'Phone', 'text', $this->cx('phone')),
                $this->c('branch', 'Branch', 'text', $this->branchName()),
                $this->c('officer', 'Loan officer', 'text', $this->officerName()),
                $this->c('disbursed', 'Disbursed', 'date', $this->lf('disbursed_at')),
                $this->c('principal', 'Principal', 'money', $pr, true),
                $this->c('written_off', 'Balance written off', 'money', $out, true),
            ],
            'order' => ["$out DESC", 'l.id'],
            'summary' => [
                ['label' => 'Loans written off', 'expr' => 'COUNT(*)', 'type' => 'number'],
                ['label' => 'Balance written off', 'expr' => "COALESCE(SUM($out), 0)", 'type' => 'money'],
            ],
        ]) + ['searchable' => true];
    }

    private function buildMaturing(array $f): array
    {
        if ($m = $this->need([['loans', 'outstanding'], ['loans', 'maturity']])) {
            return $this->blank($m);
        }

        $mat = $this->lf('maturity');
        $out = $this->n($this->lf('outstanding'));

        $q = $this->loansBase($f, S::statuses('active'))
            ->whereRaw("$mat BETWEEN ? AND ?", [now()->toDateString() . ' 00:00:00', now()->addDays(30)->toDateString() . ' 23:59:59']);

        $this->search($q, $f, [$this->loanNo(), $this->custName(), $this->cx('phone')]);

        return $this->register([
            'query' => $q,
            'columns' => [
                $this->c('loan_number', 'Loan', 'text', $this->loanNo()),
                $this->c('customer', 'Customer', 'text', $this->custName()),
                $this->c('phone', 'Phone', 'text', $this->cx('phone')),
                $this->c('branch', 'Branch', 'text', $this->branchName()),
                $this->c('officer', 'Loan officer', 'text', $this->officerName()),
                $this->c('maturity', 'Maturity date', 'date', $mat),
                $this->c('days_left', 'Days left', 'number', "DATEDIFF($mat, CURDATE())"),
                $this->c('outstanding', 'Outstanding', 'money', $out, true),
                $this->c('arrears', 'Arrears', 'money', $this->arrears(), true),
            ],
            'order' => ["$mat ASC", 'l.id'],
            'summary' => [
                ['label' => 'Loans maturing', 'expr' => 'COUNT(*)', 'type' => 'number'],
                ['label' => 'Balance at maturity', 'expr' => "COALESCE(SUM($out), 0)", 'type' => 'money'],
            ],
        ]) + ['searchable' => true];
    }

    private function buildTopBorrowers(array $f): array
    {
        if ($m = $this->need([['loans', 'outstanding'], ['loans', 'customer_id']])) {
            return $this->blank($m);
        }

        $cust = S::col('loans', 'customer_id');
        $out = $this->n($this->lf('outstanding'));
        $active = S::statuses('active');

        $rows = $this->toRows(
            $this->loansBase($f, $active)
                ->groupBy("l.$cust")
                ->orderByRaw("SUM($out) DESC")
                ->limit(20)
                ->selectRaw("
                    MAX({$this->custName()}) as customer,
                    MAX({$this->cx('phone')}) as phone,
                    MAX({$this->branchName()}) as branch,
                    COUNT(*) as loans,
                    COALESCE(SUM($out), 0) as outstanding,
                    COALESCE(SUM({$this->arrears()}), 0) as arrears,
                    COALESCE(MAX({$this->dpd()}), 0) as max_dpd
                ")
                ->get()
        );

        $portfolio = (float) $this->loansBase($f, $active)->selectRaw("COALESCE(SUM($out), 0) as t")->value('t');

        foreach ($rows as &$r) {
            $r['share'] = $this->pct($r['outstanding'], $portfolio);
        }
        unset($r);

        $top = array_sum(array_column($rows, 'outstanding'));

        return $this->result(
            [
                ['label' => 'Top 20 exposure', 'value' => $top, 'type' => 'money'],
                ['label' => 'Share of portfolio', 'value' => $this->pct($top, $portfolio), 'type' => 'percent'],
                ['label' => 'Largest single exposure', 'value' => $rows[0]['outstanding'] ?? 0, 'type' => 'money'],
            ],
            [
                ['key' => 'customer', 'label' => 'Customer', 'type' => 'text'],
                ['key' => 'phone', 'label' => 'Phone', 'type' => 'text'],
                ['key' => 'branch', 'label' => 'Branch', 'type' => 'text'],
                ['key' => 'loans', 'label' => 'Loans', 'type' => 'number', 'total' => true],
                ['key' => 'outstanding', 'label' => 'Outstanding', 'type' => 'money', 'total' => true],
                ['key' => 'share', 'label' => '% of portfolio', 'type' => 'percent'],
                ['key' => 'arrears', 'label' => 'Arrears', 'type' => 'money', 'total' => true],
                ['key' => 'max_dpd', 'label' => 'Max days past due', 'type' => 'number'],
            ],
            $rows
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DUES AND COLLECTIONS
    |--------------------------------------------------------------------------
    */

    private function buildDues(array $f): array
    {
        $s = $this->sched('s');

        if (!$s || !S::table('loans')) {
            return $this->blank('No installment schedule was found. This report needs a table with loan_id, due_date and an installment amount. Open Reports → Diagnostics and add your real names to config/reports.php.');
        }

        $q = DB::table($s['table'] . ' as s')->join(S::table('loans') . ' as l', 'l.id', '=', $s['loan']);

        $this->withLoanJoins($q);
        $this->applyBranch($q, $f);
        $q->whereBetween($s['date'], $this->period($f));

        match ($f['status']) {
            'unpaid' => $q->whereRaw("{$s['bal']} > 0"),
            'overdue' => $q->whereRaw("{$s['bal']} > 0 AND {$s['date']} < CURDATE()"),
            'paid' => $q->whereRaw("{$s['bal']} <= 0"),
            default => null,
        };

        $this->search($q, $f, [$this->loanNo(), $this->custName(), $this->cx('phone')]);

        $due = $s['due'];

        $data = $this->register([
            'query' => $q,
            'columns' => [
                $this->c('due_date', 'Due date', 'date', $s['date']),
                $this->c('loan_number', 'Loan', 'text', $this->loanNo()),
                $this->c('customer', 'Customer', 'text', $this->custName()),
                $this->c('phone', 'Phone', 'text', $this->cx('phone')),
                $this->c('branch', 'Branch', 'text', $this->branchName()),
                $this->c('officer', 'Loan officer', 'text', $this->officerName()),
                $this->c('installment', 'Installment no.', 'number', S::ex('schedule', 'number', 's')),
                $this->c('principal_due', 'Principal', 'money', S::ex('schedule', 'principal_due', 's'), true),
                $this->c('interest_due', 'Interest', 'money', S::ex('schedule', 'interest_due', 's'), true),
                $this->c('due', 'Amount due', 'money', $due, true),
                $this->c('paid', 'Paid', 'money', $s['paid'], true),
                $this->c('balance', 'Balance', 'money', $s['bal'], true),
                $this->c('days_overdue', 'Days overdue', 'number', "CASE WHEN {$s['bal']} > 0 AND {$s['date']} < CURDATE() THEN DATEDIFF(CURDATE(), {$s['date']}) ELSE 0 END"),
                $this->c('state', 'Status', 'text', "CASE WHEN {$s['bal']} <= 0 THEN 'Paid' WHEN {$s['date']} < CURDATE() THEN 'Overdue' ELSE 'Due' END"),
            ],
            'order' => [$s['date'] . ' ASC', 'l.id'],
            'summary' => [
                ['label' => 'Installments', 'expr' => 'COUNT(*)', 'type' => 'number'],
                ['label' => 'Amount due', 'expr' => "COALESCE(SUM($due), 0)", 'type' => 'money'],
                ['label' => 'Paid', 'expr' => "COALESCE(SUM({$s['paid']}), 0)", 'type' => 'money'],
                ['label' => 'Balance', 'expr' => "COALESCE(SUM({$s['bal']}), 0)", 'type' => 'money'],
            ],
            'notice' => $s['tracked'] ? null : 'The installment table has no paid or balance column, so every installment is treated as unpaid.',
        ]);

        return $data + [
            'status_options' => ['all' => 'All installments', 'unpaid' => 'Unpaid', 'overdue' => 'Overdue', 'paid' => 'Paid'],
            'status_label' => 'Show',
            'searchable' => true,
        ];
    }

    private function buildRepayments(array $f): array
    {
        if ($m = $this->repaymentsNeed()) {
            return $this->blank($m);
        }

        $q = $this->repaymentsBase($f);

        $methodCol = S::col('repayments', 'method');

        if ($methodCol && $f['status'] !== '') {
            $q->where("r.$methodCol", $f['status']);
        }

        $this->search($q, $f, [$this->rx('reference'), $this->loanNo(), $this->custName(), $this->cx('phone')]);

        $amt = $this->n($this->rx('amount'));

        $methods = $methodCol
            ? DB::table(S::table('repayments'))->whereNotNull($methodCol)->distinct()->orderBy($methodCol)->limit(50)->pluck($methodCol)->all()
            : [];

        $data = $this->register([
            'query' => $q,
            'columns' => [
                $this->c('paid_at', 'Paid on', 'datetime', $this->rx('paid_at')),
                $this->c('reference', 'Reference', 'text', $this->rx('reference')),
                $this->c('loan_number', 'Loan', 'text', $this->loanNo()),
                $this->c('customer', 'Customer', 'text', $this->custName()),
                $this->c('phone', 'Phone', 'text', $this->cx('phone')),
                $this->c('branch', 'Branch', 'text', $this->branchName()),
                $this->c('method', 'Method', 'text', $this->rx('method')),
                $this->c('amount', 'Amount received', 'money', $amt, true),
                $this->c('principal', 'Principal', 'money', $this->rx('principal'), true),
                $this->c('interest', 'Interest', 'money', $this->rx('interest'), true),
                $this->c('fees', 'Fees', 'money', $this->rx('fees'), true),
                $this->c('penalty', 'Penalty', 'money', $this->rx('penalty'), true),
            ],
            'order' => [$this->rx('paid_at') . ' DESC', 'r.id DESC'],
            'summary' => [
                ['label' => 'Payments', 'expr' => 'COUNT(*)', 'type' => 'number'],
                ['label' => 'Total received', 'expr' => "COALESCE(SUM($amt), 0)", 'type' => 'money'],
                ['label' => 'Average payment', 'expr' => "COALESCE(AVG($amt), 0)", 'type' => 'money'],
            ],
        ]);

        return $data + [
            'status_options' => ['' => 'All methods'] + array_combine($methods, $methods),
            'status_label' => 'Payment method',
            'searchable' => true,
        ];
    }

    private function buildCollectionsDaily(array $f): array
    {
        if ($m = $this->repaymentsNeed()) {
            return $this->blank($m);
        }

        $paid = 'r.' . S::col('repayments', 'paid_at');
        $amt = $this->n($this->rx('amount'));

        $rows = $this->toRows(
            $this->repaymentsBase($f)
                ->groupByRaw("DATE($paid)")
                ->orderByRaw("DATE($paid) DESC")
                ->limit(1000)
                ->selectRaw("DATE($paid) as day, COUNT(*) as payments, COUNT(DISTINCT l.id) as loans, COALESCE(SUM($amt), 0) as collected")
                ->get()
        );

        $collected = array_sum(array_column($rows, 'collected'));

        return $this->result(
            [
                ['label' => 'Total collected', 'value' => $collected, 'type' => 'money'],
                ['label' => 'Payments', 'value' => array_sum(array_column($rows, 'payments')), 'type' => 'number'],
                ['label' => 'Average per day', 'value' => count($rows) ? $collected / count($rows) : 0, 'type' => 'money'],
            ],
            [
                ['key' => 'day', 'label' => 'Date', 'type' => 'date'],
                ['key' => 'loans', 'label' => 'Loans paid', 'type' => 'number'],
                ['key' => 'payments', 'label' => 'Payments', 'type' => 'number', 'total' => true],
                ['key' => 'collected', 'label' => 'Collected', 'type' => 'money', 'total' => true],
            ],
            $rows
        );
    }

    /*
    |--------------------------------------------------------------------------
    | INCOME
    |--------------------------------------------------------------------------
    */

    private function buildIncome(array $f): array
    {
        if ($m = $this->repaymentsNeed()) {
            return $this->blank($m);
        }

        $parts = $this->incomeParts();

        if (!$parts) {
            return $this->blank('No interest, fee or penalty columns were found on the repayments table, so income cannot be separated from principal. Open Reports → Diagnostics and add your real column names to config/reports.php.');
        }

        $income = '(' . implode(' + ', array_map(fn($c) => "COALESCE(r.$c, 0)", $parts)) . ')';

        $q = $this->repaymentsBase($f)->whereRaw("$income > 0");

        $this->search($q, $f, [$this->rx('reference'), $this->loanNo(), $this->custName(), $this->cx('phone')]);

        $interest = $this->n($this->rx('interest'));
        $fees = $this->n($this->rx('fees'));
        $penalty = $this->n($this->rx('penalty'));

        return $this->register([
            'query' => $q,
            'columns' => [
                $this->c('paid_at', 'Paid on', 'datetime', $this->rx('paid_at')),
                $this->c('reference', 'Reference', 'text', $this->rx('reference')),
                $this->c('loan_number', 'Loan', 'text', $this->loanNo()),
                $this->c('customer', 'Customer', 'text', $this->custName()),
                $this->c('branch', 'Branch', 'text', $this->branchName()),
                $this->c('interest', 'Interest', 'money', $this->rx('interest'), true),
                $this->c('fees', 'Fees', 'money', $this->rx('fees'), true),
                $this->c('penalty', 'Penalty', 'money', $this->rx('penalty'), true),
                $this->c('income', 'Total income', 'money', $income, true),
                $this->c('amount', 'Payment received', 'money', $this->rx('amount'), true),
            ],
            'order' => [$this->rx('paid_at') . ' DESC', 'r.id DESC'],
            'summary' => [
                ['label' => 'Interest income', 'expr' => "COALESCE(SUM($interest), 0)", 'type' => 'money'],
                ['label' => 'Fee income', 'expr' => "COALESCE(SUM($fees), 0)", 'type' => 'money'],
                ['label' => 'Penalty income', 'expr' => "COALESCE(SUM($penalty), 0)", 'type' => 'money'],
                ['label' => 'Total income', 'expr' => "COALESCE(SUM($income), 0)", 'type' => 'money'],
            ],
        ]) + ['searchable' => true];
    }

    private function buildIncomeSummary(array $f): array
    {
        $parts = $this->repaymentsNeed() ? [] : $this->incomeParts();
        $hasLoanFees = $this->feeExpr() !== '0' && S::col('loans', 'disbursed_at');

        if (!$parts && !$hasLoanFees) {
            return $this->blank('No income columns were found (interest, fees or penalties on repayments, or fees on loans). Open Reports → Diagnostics and add your real column names to config/reports.php.');
        }

        $repay = collect();

        if ($parts) {
            $paid = 'r.' . S::col('repayments', 'paid_at');

            $repay = $this->repaymentsBase($f)
                ->groupByRaw("DATE_FORMAT($paid, '%Y-%m')")
                ->selectRaw("DATE_FORMAT($paid, '%Y-%m') as ym,
                    COALESCE(SUM({$this->n($this->rx('interest'))}), 0) as interest,
                    COALESCE(SUM({$this->n($this->rx('fees'))}), 0) as fees,
                    COALESCE(SUM({$this->n($this->rx('penalty'))}), 0) as penalty")
                ->get()
                ->keyBy('ym');
        }

        $disb = collect();

        if ($hasLoanFees) {
            $d = $this->lf('disbursed_at');

            $disb = $this->loansBase($f)
                ->whereBetween($d, $this->period($f))
                ->groupByRaw("DATE_FORMAT($d, '%Y-%m')")
                ->selectRaw("DATE_FORMAT($d, '%Y-%m') as ym, COALESCE(SUM({$this->feeExpr()}), 0) as fees")
                ->get()
                ->keyBy('ym');
        }

        $rows = $repay->keys()->merge($disb->keys())->unique()->sort()->values()->map(function ($ym) use ($repay, $disb) {
            $interest = (float) ($repay[$ym]->interest ?? 0);
            $fees = (float) ($repay[$ym]->fees ?? 0);
            $penalty = (float) ($repay[$ym]->penalty ?? 0);
            $upfront = (float) ($disb[$ym]->fees ?? 0);

            return [
                'month' => $this->monthLabel($ym),
                'interest' => $interest,
                'fees' => $fees,
                'upfront' => $upfront,
                'penalty' => $penalty,
                'total' => $interest + $fees + $upfront + $penalty,
            ];
        })->all();

        return $this->result(
            [
                ['label' => 'Interest income', 'value' => array_sum(array_column($rows, 'interest')), 'type' => 'money'],
                ['label' => 'Fee income', 'value' => array_sum(array_column($rows, 'fees')) + array_sum(array_column($rows, 'upfront')), 'type' => 'money'],
                ['label' => 'Penalty income', 'value' => array_sum(array_column($rows, 'penalty')), 'type' => 'money'],
                ['label' => 'Total income', 'value' => array_sum(array_column($rows, 'total')), 'type' => 'money'],
            ],
            [
                ['key' => 'month', 'label' => 'Month', 'type' => 'text'],
                ['key' => 'interest', 'label' => 'Interest', 'type' => 'money', 'total' => true],
                ['key' => 'fees', 'label' => 'Fees on repayments', 'type' => 'money', 'total' => true],
                ['key' => 'upfront', 'label' => 'Fees at disbursement', 'type' => 'money', 'total' => true],
                ['key' => 'penalty', 'label' => 'Penalties', 'type' => 'money', 'total' => true],
                ['key' => 'total', 'label' => 'Total income', 'type' => 'money', 'total' => true],
            ],
            $rows
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DISBURSEMENTS
    |--------------------------------------------------------------------------
    */

    private function buildDisbursements(array $f): array
    {
        if ($m = $this->need([['loans', 'principal'], ['loans', 'disbursed_at']])) {
            return $this->blank($m);
        }

        $d = $this->lf('disbursed_at');
        $pr = $this->n($this->lf('principal'));
        $fees = $this->feeExpr();

        $q = $this->loansBase($f)->whereBetween($d, $this->period($f));
        $this->search($q, $f, [$this->loanNo(), $this->custName(), $this->cx('phone')]);

        return $this->register([
            'query' => $q,
            'columns' => [
                $this->c('disbursed', 'Disbursed on', 'date', $d),
                $this->c('loan_number', 'Loan', 'text', $this->loanNo()),
                $this->c('customer', 'Customer', 'text', $this->custName()),
                $this->c('phone', 'Phone', 'text', $this->cx('phone')),
                $this->c('branch', 'Branch', 'text', $this->branchName()),
                $this->c('product', 'Product', 'text', $this->productName()),
                $this->c('officer', 'Loan officer', 'text', $this->officerName()),
                $this->c('principal', 'Principal', 'money', $pr, true),
                $this->c('rate', 'Interest rate', 'percent', $this->lf('rate')),
                $this->c('term', 'Term', 'number', $this->lf('term')),
                $this->c('fees', 'Fees charged', 'money', $fees === '0' ? 'NULL' : $fees, true),
                $this->c('status', 'Status', 'text', $this->lf('status')),
            ],
            'order' => ["$d DESC", 'l.id DESC'],
            'summary' => [
                ['label' => 'Loans disbursed', 'expr' => 'COUNT(*)', 'type' => 'number'],
                ['label' => 'Total disbursed', 'expr' => "COALESCE(SUM($pr), 0)", 'type' => 'money'],
                ['label' => 'Average loan size', 'expr' => "COALESCE(AVG($pr), 0)", 'type' => 'money'],
            ],
        ]) + ['searchable' => true];
    }

    /*
    |--------------------------------------------------------------------------
    | CLIENTS
    |--------------------------------------------------------------------------
    */

    private function customerBase(array $f, bool $dated)
    {
        $table = S::table('customers');
        $q = DB::table("$table as c");

        $branchCol = S::col('customers', 'branch_id');

        if (S::table('branches') && $branchCol) {
            $q->leftJoin(S::table('branches') . ' as b', 'b.id', '=', "c.$branchCol");
        }

        if ($this->hasBranchScope($f)) {
            $scope = $this->branchScopeQuery($f);
            if ($branchCol && $scope) {
                $q->whereIn("c.$branchCol", $scope);
            } else {
                $q->whereRaw('1 = 0');
            }
        }

        $created = S::col('customers', 'created_at');

        if ($dated && $created) {
            $q->whereBetween("c.$created", $this->period($f));
        }

        return $q;
    }

    private function custBranchName(): string
    {
        return (S::table('branches') && S::col('customers', 'branch_id'))
            ? 'b.' . (S::col('branches', 'name') ?? 'id')
            : 'NULL';
    }

    private function loanSubs(): array
    {
        $lt = S::table('loans');
        $lc = S::col('loans', 'customer_id');
        $ls = S::col('loans', 'status');
        $lo = S::col('loans', 'outstanding');
        $ld = S::col('loans', 'disbursed_at');

        if (!$lt || !$lc) {
            return ['count' => 'NULL', 'balance' => 'NULL', 'taken' => 'NULL', 'last' => 'NULL', 'none_active' => '1 = 1'];
        }

        $statusSql = $ls ? " AND lx.$ls IN " . $this->quoted(S::statuses('active')) : '';

        return [
            'count' => "(SELECT COUNT(*) FROM $lt lx WHERE lx.$lc = c.id$statusSql)",
            'balance' => $lo ? "(SELECT COALESCE(SUM(lx.$lo), 0) FROM $lt lx WHERE lx.$lc = c.id$statusSql)" : 'NULL',
            'taken' => "(SELECT COUNT(*) FROM $lt lx WHERE lx.$lc = c.id)",
            'last' => $ld ? "(SELECT MAX(lx.$ld) FROM $lt lx WHERE lx.$lc = c.id)" : 'NULL',
            'none_active' => "NOT EXISTS (SELECT 1 FROM $lt lx WHERE lx.$lc = c.id$statusSql)",
        ];
    }

    private function customerStatusOptions(): array
    {
        $col = S::col('customers', 'status');

        if (!$col) {
            return [];
        }

        $values = DB::table(S::table('customers'))->whereNotNull($col)->distinct()->orderBy($col)->limit(50)->pluck($col)->map(fn($v) => (string) $v)->all();

        return ['' => 'All'] + array_combine($values, $values);
    }

    private function customerRegister(array $f, bool $dated): array
    {
        if (!S::table('customers')) {
            return $this->blank('The customers table was not found. Open Reports → Diagnostics.');
        }

        $q = $this->customerBase($f, $dated);

        $statusCol = S::col('customers', 'status');

        if ($statusCol && $f['status'] !== '') {
            $q->where("c.$statusCol", $f['status']);
        }

        $name = S::personName('c');
        $phone = S::ex('customers', 'phone', 'c');
        $nid = S::ex('customers', 'national_id', 'c');

        $this->search($q, $f, [$name, $phone, $nid]);

        $subs = $this->loanSubs();
        $created = S::ex('customers', 'created_at', 'c');

        $data = $this->register([
            'query' => $q,
            'columns' => [
                $this->c('customer', 'Customer', 'text', $name),
                $this->c('phone', 'Phone', 'text', $phone),
                $this->c('national_id', 'ID number', 'text', $nid),
                $this->c('gender', 'Gender', 'text', S::ex('customers', 'gender', 'c')),
                $this->c('branch', 'Branch', 'text', $this->custBranchName()),
                $this->c('status', 'Status', 'text', S::ex('customers', 'status', 'c')),
                $this->c('registered', 'Registered', 'date', $created),
                $this->c('active_loans', 'Active loans', 'number', $subs['count'], true),
                $this->c('balance', 'Outstanding balance', 'money', $subs['balance'], true),
            ],
            'order' => [$created . ' DESC', 'c.id DESC'],
            'summary' => [['label' => 'Customers', 'expr' => 'COUNT(*)', 'type' => 'number']],
        ]);

        return $data + ['status_options' => $this->customerStatusOptions(), 'status_label' => 'Customer status', 'searchable' => true];
    }

    private function buildCustomerRegister(array $f): array
    {
        return $this->customerRegister($f, false);
    }

    private function buildNewCustomers(array $f): array
    {
        return $this->customerRegister($f, true);
    }

    private function buildDormant(array $f): array
    {
        if (!S::table('customers') || !S::table('loans') || !S::col('loans', 'customer_id')) {
            return $this->blank('This report needs the customers and loans tables linked by customer_id. Open Reports → Diagnostics.');
        }

        $subs = $this->loanSubs();

        $q = $this->customerBase($f, false)->whereRaw($subs['none_active']);

        $name = S::personName('c');
        $phone = S::ex('customers', 'phone', 'c');

        $this->search($q, $f, [$name, $phone]);

        return $this->register([
            'query' => $q,
            'columns' => [
                $this->c('customer', 'Customer', 'text', $name),
                $this->c('phone', 'Phone', 'text', $phone),
                $this->c('branch', 'Branch', 'text', $this->custBranchName()),
                $this->c('registered', 'Registered', 'date', S::ex('customers', 'created_at', 'c')),
                $this->c('taken', 'Loans taken', 'number', $subs['taken']),
                $this->c('last', 'Last disbursed', 'date', $subs['last']),
            ],
            'order' => [$subs['last'] . ' DESC', 'c.id DESC'],
            'summary' => [['label' => 'Dormant clients', 'expr' => 'COUNT(*)', 'type' => 'number']],
        ]) + ['searchable' => true];
    }

    private function buildApplications(array $f): array
    {
        if ($m = $this->need([['applications', 'customer_id']])) {
            return $this->blank($m);
        }

        $at = S::table('applications');
        $q = DB::table("$at as a");

        $custTable = S::table('customers');
        $branchCol = S::col('customers', 'branch_id');
        $joinC = $custTable !== null;

        if ($joinC) {
            $q->leftJoin("$custTable as c", 'c.id', '=', 'a.' . S::col('applications', 'customer_id'));
        }

        $joinB = $joinC && S::table('branches') && $branchCol;

        if ($joinB) {
            $q->leftJoin(S::table('branches') . ' as b', 'b.id', '=', "c.$branchCol");
        }

        if ($this->hasBranchScope($f)) {
            $scope = $this->branchScopeQuery($f);
            if ($joinC && $branchCol && $scope) {
                $q->whereIn("c.$branchCol", $scope);
            } else {
                $q->whereRaw('1 = 0');
            }
        }

        $created = S::col('applications', 'created_at');

        if ($created) {
            $q->whereBetween("a.$created", $this->period($f));
        }

        $statusCol = S::col('applications', 'status');

        if ($statusCol && $f['status'] !== '') {
            $q->where("a.$statusCol", $f['status']);
        }

        $name = $joinC ? S::personName('c') : 'NULL';
        $phone = $joinC ? S::ex('customers', 'phone', 'c') : 'NULL';
        $amount = S::ex('applications', 'amount', 'a');

        $this->search($q, $f, [$name, $phone, 'CAST(a.id AS CHAR)']);

        $statuses = $statusCol
            ? DB::table($at)->whereNotNull($statusCol)->distinct()->orderBy($statusCol)->limit(50)->pluck($statusCol)->map(fn($v) => (string) $v)->all()
            : [];

        return $this->register([
            'query' => $q,
            'columns' => [
                $this->c('applied', 'Applied on', 'datetime', S::ex('applications', 'created_at', 'a')),
                $this->c('application', 'Application no.', 'number', 'a.id'),
                $this->c('customer', 'Customer', 'text', $name),
                $this->c('phone', 'Phone', 'text', $phone),
                $this->c('branch', 'Branch', 'text', $joinB ? 'b.' . (S::col('branches', 'name') ?? 'id') : 'NULL'),
                $this->c('amount', 'Amount requested', 'money', $amount, true),
                $this->c('status', 'Status', 'text', S::ex('applications', 'status', 'a')),
            ],
            'order' => [S::ex('applications', 'created_at', 'a') . ' DESC', 'a.id DESC'],
            'summary' => [
                ['label' => 'Applications', 'expr' => 'COUNT(*)', 'type' => 'number'],
                ['label' => 'Total requested', 'expr' => "COALESCE(SUM($amount), 0)", 'type' => 'money'],
            ],
        ]) + [
            'status_options' => ['' => 'All statuses'] + array_combine($statuses, $statuses),
            'status_label' => 'Status',
            'searchable' => true,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | SAVINGS
    |--------------------------------------------------------------------------
    */

    private function buildSavingsRegister(array $f): array
    {
        if ($m = $this->need([['savings', 'customer_id'], ['savings', 'balance']])) {
            return $this->blank($m);
        }

        $st = S::table('savings');
        $q = DB::table("$st as sv");

        $custTable = S::table('customers');
        $branchCol = S::col('customers', 'branch_id');
        $joinC = $custTable !== null;

        if ($joinC) {
            $q->leftJoin("$custTable as c", 'c.id', '=', 'sv.' . S::col('savings', 'customer_id'));
        }

        $joinB = $joinC && S::table('branches') && $branchCol;

        if ($joinB) {
            $q->leftJoin(S::table('branches') . ' as b', 'b.id', '=', "c.$branchCol");
        }

        if ($this->hasBranchScope($f)) {
            $scope = $this->branchScopeQuery($f);
            if ($joinC && $branchCol && $scope) {
                $q->whereIn("c.$branchCol", $scope);
            } else {
                $q->whereRaw('1 = 0');
            }
        }

        $statusCol = S::col('savings', 'status');

        if ($statusCol && $f['status'] !== '') {
            $q->where("sv.$statusCol", $f['status']);
        }

        $name = $joinC ? S::personName('c') : 'NULL';
        $phone = $joinC ? S::ex('customers', 'phone', 'c') : 'NULL';
        $number = S::col('savings', 'number') ? 'sv.' . S::col('savings', 'number') : 'CAST(sv.id AS CHAR)';
        $balance = $this->n(S::ex('savings', 'balance', 'sv'));

        $this->search($q, $f, [$name, $phone, $number]);

        $statuses = $statusCol
            ? DB::table($st)->whereNotNull($statusCol)->distinct()->orderBy($statusCol)->limit(50)->pluck($statusCol)->map(fn($v) => (string) $v)->all()
            : [];

        return $this->register([
            'query' => $q,
            'columns' => [
                $this->c('account', 'Account', 'text', $number),
                $this->c('customer', 'Customer', 'text', $name),
                $this->c('phone', 'Phone', 'text', $phone),
                $this->c('branch', 'Branch', 'text', $joinB ? 'b.' . (S::col('branches', 'name') ?? 'id') : 'NULL'),
                $this->c('balance', 'Balance', 'money', $balance, true),
                $this->c('status', 'Status', 'text', S::ex('savings', 'status', 'sv')),
                $this->c('opened', 'Opened', 'date', S::ex('savings', 'created_at', 'sv')),
            ],
            'order' => ["$balance DESC", 'sv.id'],
            'summary' => [
                ['label' => 'Accounts', 'expr' => 'COUNT(*)', 'type' => 'number'],
                ['label' => 'Total savings', 'expr' => "COALESCE(SUM($balance), 0)", 'type' => 'money'],
                ['label' => 'Average balance', 'expr' => "COALESCE(AVG($balance), 0)", 'type' => 'money'],
            ],
        ]) + [
            'status_options' => ['' => 'All statuses'] + array_combine($statuses, $statuses),
            'status_label' => 'Status',
            'searchable' => true,
        ];
    }
}