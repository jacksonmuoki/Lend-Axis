<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * CORE SCHEMA ASSUMED:
 *   loans             id, loan_number, customer_id, branch_id, principal_amount,
 *                     outstanding_balance, arrears_amount, days_past_due,
 *                     status (active|closed|written_off), disbursed_at
 *   customers         id, name, branch_id, status, created_at
 *   branches          id, name
 *   repayments        id, loan_id, amount, paid_at
 *   loan_applications id, customer_id, amount, status, created_at
 *
 * OPTIONAL (a report that needs one of these shows a notice if it is missing):
 *   loans.loan_product_id + loan_products(id, name)
 *   loans.loan_officer_id (or officer_id / relationship_officer_id) + users(id, name)
 *   loans.maturity_date, customers.gender, customers.phone, repayments.payment_method
 *   loan_installments(loan_id, due_date, amount_due, amount_paid)
 *   savings(customer_id, balance)
 */
class ReportController extends Controller
{
    private const ROW_LIMIT = 500;
    private const EXPORT_LIMIT = 50000;

    /**
     * Loan classification and provisioning. Edit these to match your own
     * policy or regulator: [name, min days, max days (null = no limit), rate]
     */
    private const PROVISION_CLASSES = [
        ['Performing', 0, 0, 0.01],
        ['Watch', 1, 30, 0.05],
        ['Substandard', 31, 90, 0.25],
        ['Doubtful', 91, 180, 0.50],
        ['Loss', 181, null, 1.00],
    ];

    private const SIZE_BANDS = "CASE
        WHEN l.principal_amount IS NULL THEN 'Unknown'
        WHEN l.principal_amount < 10000 THEN 'Below 10,000'
        WHEN l.principal_amount < 50000 THEN '10,000 – 49,999'
        WHEN l.principal_amount < 100000 THEN '50,000 – 99,999'
        WHEN l.principal_amount < 500000 THEN '100,000 – 499,999'
        ELSE '500,000 and above' END";

    /*
    |--------------------------------------------------------------------------
    | Catalog. 'dated' = uses from/to. 'range' => 'year' = defaults to 12 months.
    |--------------------------------------------------------------------------
    */

    private function catalog(): array
    {
        return [
            // Portfolio
            'portfolio' => ['title' => 'Portfolio by branch', 'description' => 'Loans, outstanding balance and PAR per branch', 'group' => 'Portfolio', 'dated' => false],
            'portfolio_product' => ['title' => 'Portfolio by loan product', 'description' => 'Outstanding balance and quality per product', 'group' => 'Portfolio', 'dated' => false],
            'portfolio_officer' => ['title' => 'Portfolio by loan officer', 'description' => 'Officer portfolio size and PAR', 'group' => 'Portfolio', 'dated' => false],
            'portfolio_size' => ['title' => 'Portfolio by loan size', 'description' => 'Distribution of loans across size bands', 'group' => 'Portfolio', 'dated' => false],
            'portfolio_gender' => ['title' => 'Portfolio by gender', 'description' => 'Borrowers and balances by gender', 'group' => 'Portfolio', 'dated' => false],
            'par' => ['title' => 'Portfolio at risk (PAR) ageing', 'description' => 'Outstanding balance by days past due', 'group' => 'Portfolio', 'dated' => false],
            'provisioning' => ['title' => 'Loan classification and provisioning', 'description' => 'Loans by risk class with required provisions', 'group' => 'Portfolio', 'dated' => false],

            // Risk
            'arrears' => ['title' => 'Arrears', 'description' => 'All loans with overdue installments', 'group' => 'Risk', 'dated' => false],
            'npl' => ['title' => 'Non-performing loans (NPL)', 'description' => 'Loans more than 90 days past due', 'group' => 'Risk', 'dated' => false],
            'top_borrowers' => ['title' => 'Top 20 borrowers', 'description' => 'Largest exposures and portfolio concentration', 'group' => 'Risk', 'dated' => false],
            'writeoffs' => ['title' => 'Written-off loans', 'description' => 'Loans written off, with amounts', 'group' => 'Risk', 'dated' => false],
            'maturing' => ['title' => 'Loans maturing in 30 days', 'description' => 'Active loans reaching maturity soon', 'group' => 'Risk', 'dated' => false],

            // Collections
            'collections' => ['title' => 'Daily collections', 'description' => 'Repayments received per day', 'group' => 'Collections', 'dated' => true],
            'collections_branch' => ['title' => 'Collections by branch', 'description' => 'Repayments received per branch', 'group' => 'Collections', 'dated' => true],
            'collections_method' => ['title' => 'Collections by payment method', 'description' => 'Repayments by channel (cash, M-Pesa, bank...)', 'group' => 'Collections', 'dated' => true],
            'collection_rate' => ['title' => 'Collection rate by branch', 'description' => 'Installments due vs collected', 'group' => 'Collections', 'dated' => true],
            'upcoming_dues' => ['title' => 'Upcoming dues (7 days)', 'description' => 'Unpaid installments falling due this week', 'group' => 'Collections', 'dated' => false],
            'monthly_trend' => ['title' => 'Disbursed vs collected by month', 'description' => 'Monthly loan activity', 'group' => 'Collections', 'dated' => true, 'range' => 'year'],

            // Activity
            'disbursements' => ['title' => 'Disbursements', 'description' => 'Every loan disbursed in the period', 'group' => 'Activity', 'dated' => true],
            'disbursement_product' => ['title' => 'Disbursements by product', 'description' => 'Amount disbursed per loan product', 'group' => 'Activity', 'dated' => true],
            'applications' => ['title' => 'Loan applications', 'description' => 'Applications by status', 'group' => 'Activity', 'dated' => true],

            // Clients
            'customers' => ['title' => 'Customers by branch', 'description' => 'Active and inactive customers per branch', 'group' => 'Clients', 'dated' => false],
            'new_customers' => ['title' => 'New customers', 'description' => 'Customers registered in the period', 'group' => 'Clients', 'dated' => true],
            'outreach' => ['title' => 'Client outreach by gender', 'description' => 'Clients and active borrowers by gender', 'group' => 'Clients', 'dated' => false],
            'dormant' => ['title' => 'Dormant clients', 'description' => 'Customers with no active loan', 'group' => 'Clients', 'dated' => false],

            // Savings
            'savings' => ['title' => 'Savings by branch', 'description' => 'Savings accounts and balances per branch', 'group' => 'Savings', 'dated' => false],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Pages
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $groups = collect($this->catalog())
            ->map(fn($meta, $slug) => $meta + ['slug' => $slug])
            ->groupBy('group');

        $saved = Schema::hasTable('saved_reports')
            ? DB::table('saved_reports')->orderBy('name')->get()
            : collect();

        return view('reports.index', ['groups' => $groups, 'saved' => $saved]);
    }

    public function show(Request $request, string $report)
    {
        $catalog = $this->catalog();

        abort_unless(isset($catalog[$report]), 404);

        $request->validate([
            'from' => 'nullable|date',
            'to' => 'nullable|date|after_or_equal:from',
            'branch_id' => 'nullable|integer',
        ]);

        $defaultFrom = ($catalog[$report]['range'] ?? 'month') === 'year'
            ? now()->subMonths(11)->startOfMonth()->toDateString()
            : now()->startOfMonth()->toDateString();

        $filters = [
            'from' => $request->input('from', $defaultFrom),
            'to' => $request->input('to', now()->toDateString()),
            'branch_id' => $request->input('branch_id'),
        ];

        $export = $request->query('export') === 'csv';
        $limit = $export ? self::EXPORT_LIMIT : self::ROW_LIMIT;

        // Safe: $report is validated against the catalog above.
        $data = $this->{'build' . Str::studly($report)}($filters, $limit);

        if ($export) {
            return $this->csv($report, $data);
        }

        return view('reports.show', $data + [
            'slug' => $report,
            'title' => $catalog[$report]['title'],
            'description' => $catalog[$report]['description'],
            'dated' => $catalog[$report]['dated'],
            'filters' => $filters,
            'branches' => DB::table('branches')->orderBy('name')->get(['id', 'name']),
            'truncated' => count($data['rows']) >= $limit,
            'limit' => $limit,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    private function csv(string $report, array $data)
    {
        $columns = $data['columns'];
        $rows = $data['rows'];

        return response()->streamDownload(function () use ($columns, $rows) {
            $out = fopen('php://output', 'w');

            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, array_column($columns, 'label'));

            foreach ($rows as $row) {
                fputcsv($out, array_map(fn($c) => $row[$c['key']] ?? '', $columns));
            }

            fclose($out);
        }, $report . '-' . now()->format('Ymd') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function columnsOf(string $table): array
    {
        static $cache = [];

        return $cache[$table] ??= (Schema::hasTable($table) ? Schema::getColumnListing($table) : []);
    }

    private function has(string $table, string $column): bool
    {
        return in_array($column, $this->columnsOf($table), true);
    }

    private function result(array $summary, array $columns, array $rows, ?string $notice = null): array
    {
        return compact('summary', 'columns', 'rows', 'notice');
    }

    private function unavailable(string $why): array
    {
        return $this->result([], [], [], $why);
    }

    private function activeLoans(array $f)
    {
        return DB::table('loans as l')
            ->leftJoin('customers as c', 'c.id', '=', 'l.customer_id')
            ->leftJoin('branches as b', 'b.id', '=', 'l.branch_id')
            ->where('l.status', 'active')
            ->when($f['branch_id'], fn($q, $id) => $q->where('l.branch_id', $id));
    }

    private function period(array $f): array
    {
        return [$f['from'] . ' 00:00:00', $f['to'] . ' 23:59:59'];
    }

    private function toRows($collection): array
    {
        return collect($collection)->map(fn($r) => (array) $r)->values()->all();
    }

    private function pct($part, $whole): float
    {
        return $whole > 0 ? ((float) $part / (float) $whole) * 100 : 0;
    }

    private function monthLabel(string $ym): string
    {
        return \Carbon\Carbon::createFromFormat('!Y-m', $ym)->format('M Y');
    }

    private function installmentsAvailable(): bool
    {
        foreach (['loan_id', 'due_date', 'amount_due', 'amount_paid'] as $col) {
            if (!$this->has('loan_installments', $col)) {
                return false;
            }
        }

        return true;
    }

    private const NO_INSTALLMENTS = 'This report needs a loan_installments table with loan_id, due_date, amount_due and amount_paid columns.';

    /*
    |--------------------------------------------------------------------------
    | PORTFOLIO
    |--------------------------------------------------------------------------
    */

    /** Shared builder: active portfolio grouped by any dimension. */
    private function portfolioBy(
        array $f,
        int $limit,
        string $labelExpr,
        string $heading,
        array $joins = [],
        string $orderRaw = 'SUM(l.outstanding_balance) DESC'
    ): array {
        $q = $this->activeLoans($f);

        foreach ($joins as [$table, $alias, $a, $b]) {
            $q->leftJoin($table . ' as ' . $alias, $a, '=', $b);
        }

        $rows = $this->toRows(
            $q->groupByRaw($labelExpr)
                ->orderByRaw($orderRaw)
                ->limit($limit)
                ->selectRaw("
                    $labelExpr as label,
                    COUNT(*) as loans,
                    COUNT(DISTINCT l.customer_id) as borrowers,
                    COALESCE(SUM(l.outstanding_balance), 0) as outstanding,
                    COALESCE(SUM(CASE WHEN l.days_past_due > 0 THEN l.outstanding_balance ELSE 0 END), 0) as at_risk,
                    COALESCE(SUM(CASE WHEN l.days_past_due > 30 THEN l.outstanding_balance ELSE 0 END), 0) as par30_amt,
                    COALESCE(SUM(CASE WHEN l.days_past_due > 90 THEN l.outstanding_balance ELSE 0 END), 0) as npl_amt
                ")
                ->get()
        );

        $t = $this->activeLoans($f)->selectRaw("
            COUNT(*) as loans,
            COUNT(DISTINCT l.customer_id) as borrowers,
            COALESCE(SUM(l.outstanding_balance), 0) as outstanding,
            COALESCE(SUM(CASE WHEN l.days_past_due > 0 THEN l.outstanding_balance ELSE 0 END), 0) as at_risk,
            COALESCE(SUM(CASE WHEN l.days_past_due > 30 THEN l.outstanding_balance ELSE 0 END), 0) as par30_amt,
            COALESCE(SUM(CASE WHEN l.days_past_due > 90 THEN l.outstanding_balance ELSE 0 END), 0) as npl_amt
        ")->first();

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
            $rows
        );
    }

    private function buildPortfolio(array $f, int $limit): array
    {
        return $this->portfolioBy($f, $limit, "COALESCE(b.name, 'Unassigned')", 'Branch');
    }

    private function buildPortfolioProduct(array $f, int $limit): array
    {
        if (!$this->has('loans', 'loan_product_id') || !$this->has('loan_products', 'name')) {
            return $this->unavailable('This report needs loans.loan_product_id and a loan_products table with a name column.');
        }

        return $this->portfolioBy(
            $f, $limit, "COALESCE(p.name, 'Unassigned')", 'Loan product',
            [['loan_products', 'p', 'p.id', 'l.loan_product_id']]
        );
    }

    private function buildPortfolioOfficer(array $f, int $limit): array
    {
        $col = collect(['loan_officer_id', 'officer_id', 'relationship_officer_id'])
            ->first(fn($c) => $this->has('loans', $c));

        if (!$col || !$this->has('users', 'name')) {
            return $this->unavailable('This report needs a loan officer column on loans (loan_officer_id or officer_id) and the users table.');
        }

        return $this->portfolioBy(
            $f, $limit, "COALESCE(u.name, 'Unassigned')", 'Loan officer',
            [['users', 'u', 'u.id', 'l.' . $col]]
        );
    }

    private function buildPortfolioSize(array $f, int $limit): array
    {
        return $this->portfolioBy(
            $f, $limit, self::SIZE_BANDS, 'Loan size (principal)', [],
            'MIN(l.principal_amount) ASC'
        );
    }

    private function buildPortfolioGender(array $f, int $limit): array
    {
        if (!$this->has('customers', 'gender')) {
            return $this->unavailable('This report needs a gender column on the customers table.');
        }

        return $this->portfolioBy($f, $limit, "COALESCE(NULLIF(c.gender, ''), 'Not recorded')", 'Gender');
    }

    private function buildPar(array $f, int $limit): array
    {
        $t = $this->activeLoans($f)->selectRaw("
            COALESCE(SUM(l.outstanding_balance), 0) as total,
            COALESCE(SUM(CASE WHEN l.days_past_due BETWEEN 1 AND 30 THEN l.outstanding_balance ELSE 0 END), 0) as a1,
            COUNT(CASE WHEN l.days_past_due BETWEEN 1 AND 30 THEN 1 END) as n1,
            COALESCE(SUM(CASE WHEN l.days_past_due BETWEEN 31 AND 60 THEN l.outstanding_balance ELSE 0 END), 0) as a2,
            COUNT(CASE WHEN l.days_past_due BETWEEN 31 AND 60 THEN 1 END) as n2,
            COALESCE(SUM(CASE WHEN l.days_past_due BETWEEN 61 AND 90 THEN l.outstanding_balance ELSE 0 END), 0) as a3,
            COUNT(CASE WHEN l.days_past_due BETWEEN 61 AND 90 THEN 1 END) as n3,
            COALESCE(SUM(CASE WHEN l.days_past_due > 90 THEN l.outstanding_balance ELSE 0 END), 0) as a4,
            COUNT(CASE WHEN l.days_past_due > 90 THEN 1 END) as n4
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

        $parAmount = array_sum(array_column($rows, 'amount'));

        return $this->result(
            [
                ['label' => 'Outstanding balance', 'value' => $total, 'type' => 'money'],
                ['label' => 'Total PAR amount', 'value' => $parAmount, 'type' => 'money'],
                ['label' => 'Total PAR', 'value' => $this->pct($parAmount, $total), 'type' => 'percent'],
                ['label' => 'Loans in arrears', 'value' => array_sum(array_column($rows, 'loans')), 'type' => 'number'],
            ],
            [
                ['key' => 'bucket', 'label' => 'Days past due', 'type' => 'text'],
                ['key' => 'loans', 'label' => 'Loans', 'type' => 'number', 'total' => true],
                ['key' => 'amount', 'label' => 'Amount', 'type' => 'money', 'total' => true],
                ['key' => 'percent', 'label' => '% of portfolio', 'type' => 'percent'],
            ],
            $rows
        );
    }

    private function buildProvisioning(array $f, int $limit): array
    {
        $d = 'COALESCE(l.days_past_due, 0)';
        $selects = [];

        foreach (self::PROVISION_CLASSES as $i => [, $min, $max]) {
            $cond = $max === null ? "$d >= $min" : "$d BETWEEN $min AND $max";
            $selects[] = "COUNT(CASE WHEN $cond THEN 1 END) as n$i";
            $selects[] = "COALESCE(SUM(CASE WHEN $cond THEN l.outstanding_balance ELSE 0 END), 0) as a$i";
        }

        $t = $this->activeLoans($f)->selectRaw(implode(', ', $selects))->first();

        $rows = [];

        foreach (self::PROVISION_CLASSES as $i => [$name, $min, $max, $rate]) {
            $balance = (float) $t->{'a' . $i};

            $rows[] = [
                'class' => $name,
                'days' => $max === null ? "$min+ days" : ($min === $max ? "$min days (current)" : "$min–$max days"),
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
            $rows
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RISK
    |--------------------------------------------------------------------------
    */

    private function overdueLoans(array $f, int $limit, int $minDays): array
    {
        $base = $this->activeLoans($f)->where('l.days_past_due', '>=', $minDays);

        $rows = $this->toRows(
            (clone $base)
                ->orderByDesc('l.days_past_due')
                ->limit($limit)
                ->selectRaw("
                    l.loan_number,
                    COALESCE(c.name, '—') as customer,
                    COALESCE(b.name, 'Unassigned') as branch,
                    l.days_past_due,
                    COALESCE(l.arrears_amount, 0) as arrears,
                    COALESCE(l.outstanding_balance, 0) as balance
                ")
                ->get()
        );

        $t = (clone $base)->selectRaw("
            COUNT(*) as loans,
            COALESCE(SUM(l.arrears_amount), 0) as arrears,
            COALESCE(SUM(l.outstanding_balance), 0) as balance
        ")->first();

        return $this->result(
            [
                ['label' => 'Loans', 'value' => $t->loans, 'type' => 'number'],
                ['label' => 'Arrears amount', 'value' => $t->arrears, 'type' => 'money'],
                ['label' => 'Outstanding balance', 'value' => $t->balance, 'type' => 'money'],
            ],
            [
                ['key' => 'loan_number', 'label' => 'Loan', 'type' => 'text'],
                ['key' => 'customer', 'label' => 'Customer', 'type' => 'text'],
                ['key' => 'branch', 'label' => 'Branch', 'type' => 'text'],
                ['key' => 'days_past_due', 'label' => 'Days past due', 'type' => 'number'],
                ['key' => 'arrears', 'label' => 'Arrears', 'type' => 'money', 'total' => true],
                ['key' => 'balance', 'label' => 'Outstanding', 'type' => 'money', 'total' => true],
            ],
            $rows
        );
    }

    private function buildArrears(array $f, int $limit): array
    {
        return $this->overdueLoans($f, $limit, 1);
    }

    private function buildNpl(array $f, int $limit): array
    {
        return $this->overdueLoans($f, $limit, 91);
    }

    private function buildTopBorrowers(array $f, int $limit): array
    {
        $totalOutstanding = (float) $this->activeLoans($f)->sum('l.outstanding_balance');

        $rows = $this->toRows(
            $this->activeLoans($f)
                ->groupBy('c.id', 'c.name', 'b.name')
                ->orderByRaw('SUM(l.outstanding_balance) DESC')
                ->limit(min($limit, 20))
                ->selectRaw("
                    COALESCE(c.name, '—') as customer,
                    COALESCE(b.name, 'Unassigned') as branch,
                    COUNT(*) as loans,
                    COALESCE(SUM(l.outstanding_balance), 0) as outstanding,
                    COALESCE(SUM(l.arrears_amount), 0) as arrears,
                    COALESCE(MAX(l.days_past_due), 0) as max_dpd
                ")
                ->get()
        );

        foreach ($rows as &$r) {
            $r['share'] = $this->pct($r['outstanding'], $totalOutstanding);
        }
        unset($r);

        $top = array_sum(array_column($rows, 'outstanding'));

        return $this->result(
            [
                ['label' => 'Top 20 exposure', 'value' => $top, 'type' => 'money'],
                ['label' => 'Share of portfolio', 'value' => $this->pct($top, $totalOutstanding), 'type' => 'percent'],
                ['label' => 'Largest single exposure', 'value' => $rows[0]['outstanding'] ?? 0, 'type' => 'money'],
            ],
            [
                ['key' => 'customer', 'label' => 'Customer', 'type' => 'text'],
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

    private function buildWriteoffs(array $f, int $limit): array
    {
        $base = DB::table('loans as l')
            ->leftJoin('customers as c', 'c.id', '=', 'l.customer_id')
            ->leftJoin('branches as b', 'b.id', '=', 'l.branch_id')
            ->where('l.status', 'written_off')
            ->when($f['branch_id'], fn($q, $id) => $q->where('l.branch_id', $id));

        $rows = $this->toRows(
            (clone $base)
                ->orderByDesc('l.outstanding_balance')
                ->limit($limit)
                ->selectRaw("
                    l.loan_number,
                    COALESCE(c.name, '—') as customer,
                    COALESCE(b.name, 'Unassigned') as branch,
                    l.disbursed_at,
                    COALESCE(l.principal_amount, 0) as principal,
                    COALESCE(l.outstanding_balance, 0) as written_off
                ")
                ->get()
        );

        $t = (clone $base)->selectRaw('COUNT(*) as loans, COALESCE(SUM(l.outstanding_balance), 0) as amount')->first();

        return $this->result(
            [
                ['label' => 'Loans written off', 'value' => $t->loans, 'type' => 'number'],
                ['label' => 'Amount written off', 'value' => $t->amount, 'type' => 'money'],
            ],
            [
                ['key' => 'loan_number', 'label' => 'Loan', 'type' => 'text'],
                ['key' => 'customer', 'label' => 'Customer', 'type' => 'text'],
                ['key' => 'branch', 'label' => 'Branch', 'type' => 'text'],
                ['key' => 'disbursed_at', 'label' => 'Disbursed', 'type' => 'date'],
                ['key' => 'principal', 'label' => 'Principal', 'type' => 'money', 'total' => true],
                ['key' => 'written_off', 'label' => 'Amount written off', 'type' => 'money', 'total' => true],
            ],
            $rows
        );
    }

    private function buildMaturing(array $f, int $limit): array
    {
        if (!$this->has('loans', 'maturity_date')) {
            return $this->unavailable('This report needs a maturity_date column on the loans table.');
        }

        $base = $this->activeLoans($f)->whereBetween('l.maturity_date', [
            now()->toDateString() . ' 00:00:00',
            now()->addDays(30)->toDateString() . ' 23:59:59',
        ]);

        $rows = $this->toRows(
            (clone $base)
                ->orderBy('l.maturity_date')
                ->limit($limit)
                ->selectRaw("
                    l.loan_number,
                    COALESCE(c.name, '—') as customer,
                    COALESCE(b.name, 'Unassigned') as branch,
                    l.maturity_date,
                    DATEDIFF(l.maturity_date, CURDATE()) as days_left,
                    COALESCE(l.outstanding_balance, 0) as balance
                ")
                ->get()
        );

        $t = (clone $base)->selectRaw('COUNT(*) as loans, COALESCE(SUM(l.outstanding_balance), 0) as balance')->first();

        return $this->result(
            [
                ['label' => 'Loans maturing', 'value' => $t->loans, 'type' => 'number'],
                ['label' => 'Balance at maturity', 'value' => $t->balance, 'type' => 'money'],
            ],
            [
                ['key' => 'loan_number', 'label' => 'Loan', 'type' => 'text'],
                ['key' => 'customer', 'label' => 'Customer', 'type' => 'text'],
                ['key' => 'branch', 'label' => 'Branch', 'type' => 'text'],
                ['key' => 'maturity_date', 'label' => 'Maturity date', 'type' => 'date'],
                ['key' => 'days_left', 'label' => 'Days left', 'type' => 'number'],
                ['key' => 'balance', 'label' => 'Outstanding', 'type' => 'money', 'total' => true],
            ],
            $rows
        );
    }

    /*
    |--------------------------------------------------------------------------
    | COLLECTIONS
    |--------------------------------------------------------------------------
    */

    private function repaymentsBase(array $f)
    {
        return DB::table('repayments as r')
            ->join('loans as l', 'l.id', '=', 'r.loan_id')
            ->leftJoin('branches as b', 'b.id', '=', 'l.branch_id')
            ->whereBetween('r.paid_at', $this->period($f))
            ->when($f['branch_id'], fn($q, $id) => $q->where('l.branch_id', $id));
    }

    private function buildCollections(array $f, int $limit): array
    {
        $rows = $this->toRows(
            $this->repaymentsBase($f)
                ->groupByRaw('DATE(r.paid_at)')
                ->orderByRaw('DATE(r.paid_at) DESC')
                ->limit($limit)
                ->selectRaw('DATE(r.paid_at) as day, COUNT(*) as payments, COALESCE(SUM(r.amount), 0) as collected')
                ->get()
        );

        $collected = array_sum(array_column($rows, 'collected'));
        $days = max(1, count($rows));

        return $this->result(
            [
                ['label' => 'Total collected', 'value' => $collected, 'type' => 'money'],
                ['label' => 'Payments received', 'value' => array_sum(array_column($rows, 'payments')), 'type' => 'number'],
                ['label' => 'Average per day', 'value' => $collected / $days, 'type' => 'money'],
            ],
            [
                ['key' => 'day', 'label' => 'Date', 'type' => 'date'],
                ['key' => 'payments', 'label' => 'Payments', 'type' => 'number', 'total' => true],
                ['key' => 'collected', 'label' => 'Collected', 'type' => 'money', 'total' => true],
            ],
            $rows
        );
    }

    private function buildCollectionsBranch(array $f, int $limit): array
    {
        $rows = $this->toRows(
            $this->repaymentsBase($f)
                ->groupBy('b.id', 'b.name')
                ->orderByRaw('SUM(r.amount) DESC')
                ->limit($limit)
                ->selectRaw("
                    COALESCE(b.name, 'Unassigned') as branch,
                    COUNT(*) as payments,
                    COALESCE(SUM(r.amount), 0) as collected,
                    COALESCE(AVG(r.amount), 0) as average
                ")
                ->get()
        );

        $collected = array_sum(array_column($rows, 'collected'));

        foreach ($rows as &$r) {
            $r['share'] = $this->pct($r['collected'], $collected);
        }
        unset($r);

        return $this->result(
            [
                ['label' => 'Total collected', 'value' => $collected, 'type' => 'money'],
                ['label' => 'Payments received', 'value' => array_sum(array_column($rows, 'payments')), 'type' => 'number'],
            ],
            [
                ['key' => 'branch', 'label' => 'Branch', 'type' => 'text'],
                ['key' => 'payments', 'label' => 'Payments', 'type' => 'number', 'total' => true],
                ['key' => 'collected', 'label' => 'Collected', 'type' => 'money', 'total' => true],
                ['key' => 'average', 'label' => 'Average payment', 'type' => 'money'],
                ['key' => 'share', 'label' => '% of collections', 'type' => 'percent'],
            ],
            $rows
        );
    }

    private function buildCollectionsMethod(array $f, int $limit): array
    {
        if (!$this->has('repayments', 'payment_method')) {
            return $this->unavailable('This report needs a payment_method column on the repayments table.');
        }

        $rows = $this->toRows(
            $this->repaymentsBase($f)
                ->groupByRaw("COALESCE(NULLIF(r.payment_method, ''), 'Not recorded')")
                ->orderByRaw('SUM(r.amount) DESC')
                ->limit($limit)
                ->selectRaw("
                    COALESCE(NULLIF(r.payment_method, ''), 'Not recorded') as method,
                    COUNT(*) as payments,
                    COALESCE(SUM(r.amount), 0) as collected
                ")
                ->get()
        );

        $collected = array_sum(array_column($rows, 'collected'));

        foreach ($rows as &$r) {
            $r['share'] = $this->pct($r['collected'], $collected);
        }
        unset($r);

        return $this->result(
            [
                ['label' => 'Total collected', 'value' => $collected, 'type' => 'money'],
                ['label' => 'Payment methods', 'value' => count($rows), 'type' => 'number'],
            ],
            [
                ['key' => 'method', 'label' => 'Payment method', 'type' => 'text'],
                ['key' => 'payments', 'label' => 'Payments', 'type' => 'number', 'total' => true],
                ['key' => 'collected', 'label' => 'Collected', 'type' => 'money', 'total' => true],
                ['key' => 'share', 'label' => '% of collections', 'type' => 'percent'],
            ],
            $rows
        );
    }

    private function buildCollectionRate(array $f, int $limit): array
    {
        if (!$this->installmentsAvailable()) {
            return $this->unavailable(self::NO_INSTALLMENTS);
        }

        $rows = $this->toRows(
            DB::table('loan_installments as i')
                ->join('loans as l', 'l.id', '=', 'i.loan_id')
                ->leftJoin('branches as b', 'b.id', '=', 'l.branch_id')
                ->whereBetween('i.due_date', $this->period($f))
                ->when($f['branch_id'], fn($q, $id) => $q->where('l.branch_id', $id))
                ->groupBy('b.id', 'b.name')
                ->orderBy('b.name')
                ->limit($limit)
                ->selectRaw("
                    COALESCE(b.name, 'Unassigned') as branch,
                    COUNT(*) as installments,
                    COALESCE(SUM(i.amount_due), 0) as due,
                    COALESCE(SUM(i.amount_paid), 0) as collected
                ")
                ->get()
        );

        foreach ($rows as &$r) {
            $r['rate'] = $this->pct($r['collected'], $r['due']);
            $r['unpaid'] = max(0, $r['due'] - $r['collected']);
        }
        unset($r);

        $due = array_sum(array_column($rows, 'due'));
        $collected = array_sum(array_column($rows, 'collected'));

        return $this->result(
            [
                ['label' => 'Due in period', 'value' => $due, 'type' => 'money'],
                ['label' => 'Collected', 'value' => $collected, 'type' => 'money'],
                ['label' => 'Collection rate', 'value' => $this->pct($collected, $due), 'type' => 'percent'],
            ],
            [
                ['key' => 'branch', 'label' => 'Branch', 'type' => 'text'],
                ['key' => 'installments', 'label' => 'Installments', 'type' => 'number', 'total' => true],
                ['key' => 'due', 'label' => 'Due', 'type' => 'money', 'total' => true],
                ['key' => 'collected', 'label' => 'Collected', 'type' => 'money', 'total' => true],
                ['key' => 'unpaid', 'label' => 'Unpaid', 'type' => 'money', 'total' => true],
                ['key' => 'rate', 'label' => 'Collection rate', 'type' => 'percent'],
            ],
            $rows
        );
    }

    private function buildUpcomingDues(array $f, int $limit): array
    {
        if (!$this->installmentsAvailable()) {
            return $this->unavailable(self::NO_INSTALLMENTS);
        }

        $rows = $this->toRows(
            DB::table('loan_installments as i')
                ->join('loans as l', 'l.id', '=', 'i.loan_id')
                ->where('l.status', 'active')
                ->whereRaw('i.amount_due > COALESCE(i.amount_paid, 0)')
                ->whereBetween('i.due_date', [
                    now()->toDateString() . ' 00:00:00',
                    now()->addDays(7)->toDateString() . ' 23:59:59',
                ])
                ->when($f['branch_id'], fn($q, $id) => $q->where('l.branch_id', $id))
                ->groupByRaw('DATE(i.due_date)')
                ->orderByRaw('DATE(i.due_date)')
                ->limit($limit)
                ->selectRaw('
                    DATE(i.due_date) as day,
                    COUNT(*) as installments,
                    COUNT(DISTINCT i.loan_id) as loans,
                    COALESCE(SUM(i.amount_due - COALESCE(i.amount_paid, 0)), 0) as due
                ')
                ->get()
        );

        return $this->result(
            [
                ['label' => 'Installments due', 'value' => array_sum(array_column($rows, 'installments')), 'type' => 'number'],
                ['label' => 'Amount due', 'value' => array_sum(array_column($rows, 'due')), 'type' => 'money'],
            ],
            [
                ['key' => 'day', 'label' => 'Due date', 'type' => 'date'],
                ['key' => 'loans', 'label' => 'Loans', 'type' => 'number'],
                ['key' => 'installments', 'label' => 'Installments', 'type' => 'number', 'total' => true],
                ['key' => 'due', 'label' => 'Unpaid amount due', 'type' => 'money', 'total' => true],
            ],
            $rows
        );
    }

    private function buildMonthlyTrend(array $f, int $limit): array
    {
        $branch = $f['branch_id'];

        $disbursed = DB::table('loans as l')
            ->whereBetween('l.disbursed_at', $this->period($f))
            ->when($branch, fn($q, $id) => $q->where('l.branch_id', $id))
            ->groupByRaw("DATE_FORMAT(l.disbursed_at, '%Y-%m')")
            ->selectRaw("DATE_FORMAT(l.disbursed_at, '%Y-%m') as ym, COUNT(*) as loans, COALESCE(SUM(l.principal_amount), 0) as amount")
            ->get()
            ->keyBy('ym');

        $collected = $this->repaymentsBase($f)
            ->groupByRaw("DATE_FORMAT(r.paid_at, '%Y-%m')")
            ->selectRaw("DATE_FORMAT(r.paid_at, '%Y-%m') as ym, COALESCE(SUM(r.amount), 0) as amount")
            ->get()
            ->keyBy('ym');

        $rows = $disbursed->keys()->merge($collected->keys())->unique()->sort()->values()
            ->map(fn($ym) => [
                'month' => $this->monthLabel($ym),
                'loans' => $disbursed[$ym]->loans ?? 0,
                'disbursed' => $disbursed[$ym]->amount ?? 0,
                'collected' => $collected[$ym]->amount ?? 0,
            ])
            ->all();

        return $this->result(
            [
                ['label' => 'Loans disbursed', 'value' => array_sum(array_column($rows, 'loans')), 'type' => 'number'],
                ['label' => 'Total disbursed', 'value' => array_sum(array_column($rows, 'disbursed')), 'type' => 'money'],
                ['label' => 'Total collected', 'value' => array_sum(array_column($rows, 'collected')), 'type' => 'money'],
            ],
            [
                ['key' => 'month', 'label' => 'Month', 'type' => 'text'],
                ['key' => 'loans', 'label' => 'Loans disbursed', 'type' => 'number', 'total' => true],
                ['key' => 'disbursed', 'label' => 'Disbursed', 'type' => 'money', 'total' => true],
                ['key' => 'collected', 'label' => 'Collected', 'type' => 'money', 'total' => true],
            ],
            $rows
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ACTIVITY
    |--------------------------------------------------------------------------
    */

    private function disbursedBase(array $f)
    {
        return DB::table('loans as l')
            ->leftJoin('customers as c', 'c.id', '=', 'l.customer_id')
            ->leftJoin('branches as b', 'b.id', '=', 'l.branch_id')
            ->whereBetween('l.disbursed_at', $this->period($f))
            ->when($f['branch_id'], fn($q, $id) => $q->where('l.branch_id', $id));
    }

    private function buildDisbursements(array $f, int $limit): array
    {
        $base = $this->disbursedBase($f);

        $rows = $this->toRows(
            (clone $base)
                ->orderByDesc('l.disbursed_at')
                ->limit($limit)
                ->selectRaw("
                    l.disbursed_at as disbursed_on,
                    l.loan_number,
                    COALESCE(c.name, '—') as customer,
                    COALESCE(b.name, 'Unassigned') as branch,
                    COALESCE(l.principal_amount, 0) as amount,
                    l.status
                ")
                ->get()
        );

        $t = (clone $base)->selectRaw('COUNT(*) as loans, COALESCE(SUM(l.principal_amount), 0) as amount')->first();

        return $this->result(
            [
                ['label' => 'Loans disbursed', 'value' => $t->loans, 'type' => 'number'],
                ['label' => 'Total disbursed', 'value' => $t->amount, 'type' => 'money'],
                ['label' => 'Average loan size', 'value' => $t->loans > 0 ? $t->amount / $t->loans : 0, 'type' => 'money'],
            ],
            [
                ['key' => 'disbursed_on', 'label' => 'Date', 'type' => 'date'],
                ['key' => 'loan_number', 'label' => 'Loan', 'type' => 'text'],
                ['key' => 'customer', 'label' => 'Customer', 'type' => 'text'],
                ['key' => 'branch', 'label' => 'Branch', 'type' => 'text'],
                ['key' => 'amount', 'label' => 'Amount', 'type' => 'money', 'total' => true],
                ['key' => 'status', 'label' => 'Status', 'type' => 'text'],
            ],
            $rows
        );
    }

    private function buildDisbursementProduct(array $f, int $limit): array
    {
        if (!$this->has('loans', 'loan_product_id') || !$this->has('loan_products', 'name')) {
            return $this->unavailable('This report needs loans.loan_product_id and a loan_products table with a name column.');
        }

        $rows = $this->toRows(
            $this->disbursedBase($f)
                ->leftJoin('loan_products as p', 'p.id', '=', 'l.loan_product_id')
                ->groupByRaw("COALESCE(p.name, 'Unassigned')")
                ->orderByRaw('SUM(l.principal_amount) DESC')
                ->limit($limit)
                ->selectRaw("
                    COALESCE(p.name, 'Unassigned') as product,
                    COUNT(*) as loans,
                    COALESCE(SUM(l.principal_amount), 0) as amount,
                    COALESCE(AVG(l.principal_amount), 0) as average
                ")
                ->get()
        );

        $amount = array_sum(array_column($rows, 'amount'));

        foreach ($rows as &$r) {
            $r['share'] = $this->pct($r['amount'], $amount);
        }
        unset($r);

        return $this->result(
            [
                ['label' => 'Total disbursed', 'value' => $amount, 'type' => 'money'],
                ['label' => 'Loans disbursed', 'value' => array_sum(array_column($rows, 'loans')), 'type' => 'number'],
            ],
            [
                ['key' => 'product', 'label' => 'Loan product', 'type' => 'text'],
                ['key' => 'loans', 'label' => 'Loans', 'type' => 'number', 'total' => true],
                ['key' => 'amount', 'label' => 'Disbursed', 'type' => 'money', 'total' => true],
                ['key' => 'average', 'label' => 'Average loan', 'type' => 'money'],
                ['key' => 'share', 'label' => '% of disbursements', 'type' => 'percent'],
            ],
            $rows
        );
    }

    private function buildApplications(array $f, int $limit): array
    {
        $rows = $this->toRows(
            DB::table('loan_applications as a')
                ->leftJoin('customers as c', 'c.id', '=', 'a.customer_id')
                ->whereBetween('a.created_at', $this->period($f))
                ->when($f['branch_id'], fn($q, $id) => $q->where('c.branch_id', $id))
                ->groupBy('a.status')
                ->orderByRaw('COUNT(*) DESC')
                ->limit($limit)
                ->selectRaw('a.status, COUNT(*) as applications, COALESCE(SUM(a.amount), 0) as amount')
                ->get()
        );

        $pending = collect($rows)->firstWhere('status', 'pending');

        return $this->result(
            [
                ['label' => 'Total applications', 'value' => array_sum(array_column($rows, 'applications')), 'type' => 'number'],
                ['label' => 'Pending', 'value' => $pending['applications'] ?? 0, 'type' => 'number'],
                ['label' => 'Total requested', 'value' => array_sum(array_column($rows, 'amount')), 'type' => 'money'],
            ],
            [
                ['key' => 'status', 'label' => 'Status', 'type' => 'text'],
                ['key' => 'applications', 'label' => 'Applications', 'type' => 'number', 'total' => true],
                ['key' => 'amount', 'label' => 'Amount requested', 'type' => 'money', 'total' => true],
            ],
            $rows
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CLIENTS
    |--------------------------------------------------------------------------
    */

    private function buildCustomers(array $f, int $limit): array
    {
        $rows = $this->toRows(
            DB::table('customers as c')
                ->leftJoin('branches as b', 'b.id', '=', 'c.branch_id')
                ->when($f['branch_id'], fn($q, $id) => $q->where('c.branch_id', $id))
                ->groupBy('b.id', 'b.name')
                ->orderBy('b.name')
                ->limit($limit)
                ->selectRaw("
                    COALESCE(b.name, 'Unassigned') as branch,
                    COUNT(*) as total,
                    SUM(CASE WHEN c.status = 'active' THEN 1 ELSE 0 END) as active,
                    SUM(CASE WHEN c.status = 'active' THEN 0 ELSE 1 END) as inactive
                ")
                ->get()
        );

        $total = array_sum(array_column($rows, 'total'));
        $inactive = array_sum(array_column($rows, 'inactive'));

        return $this->result(
            [
                ['label' => 'Total customers', 'value' => $total, 'type' => 'number'],
                ['label' => 'Active', 'value' => array_sum(array_column($rows, 'active')), 'type' => 'number'],
                ['label' => 'Inactive', 'value' => $inactive, 'type' => 'number'],
                ['label' => 'Inactive share', 'value' => $this->pct($inactive, $total), 'type' => 'percent'],
            ],
            [
                ['key' => 'branch', 'label' => 'Branch', 'type' => 'text'],
                ['key' => 'total', 'label' => 'Total', 'type' => 'number', 'total' => true],
                ['key' => 'active', 'label' => 'Active', 'type' => 'number', 'total' => true],
                ['key' => 'inactive', 'label' => 'Inactive', 'type' => 'number', 'total' => true],
            ],
            $rows
        );
    }

    private function buildNewCustomers(array $f, int $limit): array
    {
        $rows = $this->toRows(
            DB::table('customers as c')
                ->leftJoin('branches as b', 'b.id', '=', 'c.branch_id')
                ->whereBetween('c.created_at', $this->period($f))
                ->when($f['branch_id'], fn($q, $id) => $q->where('c.branch_id', $id))
                ->groupBy('b.id', 'b.name')
                ->orderByRaw('COUNT(*) DESC')
                ->limit($limit)
                ->selectRaw("COALESCE(b.name, 'Unassigned') as branch, COUNT(*) as new_customers")
                ->get()
        );

        $total = array_sum(array_column($rows, 'new_customers'));

        foreach ($rows as &$r) {
            $r['share'] = $this->pct($r['new_customers'], $total);
        }
        unset($r);

        return $this->result(
            [
                ['label' => 'New customers', 'value' => $total, 'type' => 'number'],
                ['label' => 'Branches with registrations', 'value' => count($rows), 'type' => 'number'],
            ],
            [
                ['key' => 'branch', 'label' => 'Branch', 'type' => 'text'],
                ['key' => 'new_customers', 'label' => 'New customers', 'type' => 'number', 'total' => true],
                ['key' => 'share', 'label' => '% of new customers', 'type' => 'percent'],
            ],
            $rows
        );
    }

    private function buildOutreach(array $f, int $limit): array
    {
        if (!$this->has('customers', 'gender')) {
            return $this->unavailable('This report needs a gender column on the customers table.');
        }

        $label = "COALESCE(NULLIF(c.gender, ''), 'Not recorded')";

        $rows = $this->toRows(
            DB::table('customers as c')
                ->leftJoin('loans as l', function ($join) {
                    $join->on('l.customer_id', '=', 'c.id')->where('l.status', '=', 'active');
                })
                ->when($f['branch_id'], fn($q, $id) => $q->where('c.branch_id', $id))
                ->groupByRaw($label)
                ->orderByRaw('COUNT(DISTINCT c.id) DESC')
                ->limit($limit)
                ->selectRaw("
                    $label as gender,
                    COUNT(DISTINCT c.id) as clients,
                    COUNT(DISTINCT l.customer_id) as borrowers
                ")
                ->get()
        );

        $clients = array_sum(array_column($rows, 'clients'));
        $borrowers = array_sum(array_column($rows, 'borrowers'));

        foreach ($rows as &$r) {
            $r['share'] = $this->pct($r['clients'], $clients);
        }
        unset($r);

        return $this->result(
            [
                ['label' => 'Total clients', 'value' => $clients, 'type' => 'number'],
                ['label' => 'Active borrowers', 'value' => $borrowers, 'type' => 'number'],
            ],
            [
                ['key' => 'gender', 'label' => 'Gender', 'type' => 'text'],
                ['key' => 'clients', 'label' => 'Clients', 'type' => 'number', 'total' => true],
                ['key' => 'share', 'label' => '% of clients', 'type' => 'percent'],
                ['key' => 'borrowers', 'label' => 'Active borrowers', 'type' => 'number', 'total' => true],
            ],
            $rows
        );
    }

    private function buildDormant(array $f, int $limit): array
    {
        $phone = $this->has('customers', 'phone') ? 'c.phone' : 'NULL';

        $rows = $this->toRows(
            DB::table('customers as c')
                ->leftJoin('branches as b', 'b.id', '=', 'c.branch_id')
                ->leftJoin('loans as l', 'l.customer_id', '=', 'c.id')
                ->when($f['branch_id'], fn($q, $id) => $q->where('c.branch_id', $id))
                ->groupBy('c.id', 'c.name', 'b.name')
                ->havingRaw("SUM(CASE WHEN l.status = 'active' THEN 1 ELSE 0 END) = 0")
                ->orderByRaw('MAX(l.disbursed_at) DESC')
                ->limit($limit)
                ->selectRaw("
                    COALESCE(c.name, '—') as customer,
                    $phone as phone,
                    COALESCE(b.name, 'Unassigned') as branch,
                    COUNT(l.id) as loans_taken,
                    MAX(l.disbursed_at) as last_disbursed
                ")
                ->get()
        );

        return $this->result(
            [
                ['label' => 'Dormant clients', 'value' => count($rows), 'type' => 'number'],
                ['label' => 'Never borrowed', 'value' => count(array_filter($rows, fn($r) => (int) $r['loans_taken'] === 0)), 'type' => 'number'],
            ],
            [
                ['key' => 'customer', 'label' => 'Customer', 'type' => 'text'],
                ['key' => 'phone', 'label' => 'Phone', 'type' => 'text'],
                ['key' => 'branch', 'label' => 'Branch', 'type' => 'text'],
                ['key' => 'loans_taken', 'label' => 'Loans taken', 'type' => 'number'],
                ['key' => 'last_disbursed', 'label' => 'Last disbursed', 'type' => 'date'],
            ],
            $rows
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SAVINGS
    |--------------------------------------------------------------------------
    */

    private function buildSavings(array $f, int $limit): array
    {
        if (!$this->has('savings', 'balance') || !$this->has('savings', 'customer_id')) {
            return $this->unavailable('This report needs a savings table with customer_id and balance columns.');
        }

        $rows = $this->toRows(
            DB::table('savings as s')
                ->join('customers as c', 'c.id', '=', 's.customer_id')
                ->leftJoin('branches as b', 'b.id', '=', 'c.branch_id')
                ->when($f['branch_id'], fn($q, $id) => $q->where('c.branch_id', $id))
                ->groupBy('b.id', 'b.name')
                ->orderByRaw('SUM(s.balance) DESC')
                ->limit($limit)
                ->selectRaw("
                    COALESCE(b.name, 'Unassigned') as branch,
                    COUNT(*) as accounts,
                    COALESCE(SUM(s.balance), 0) as balance,
                    COALESCE(AVG(s.balance), 0) as average
                ")
                ->get()
        );

        $balance = array_sum(array_column($rows, 'balance'));
        $accounts = array_sum(array_column($rows, 'accounts'));

        return $this->result(
            [
                ['label' => 'Savings accounts', 'value' => $accounts, 'type' => 'number'],
                ['label' => 'Total savings', 'value' => $balance, 'type' => 'money'],
                ['label' => 'Average balance', 'value' => $accounts > 0 ? $balance / $accounts : 0, 'type' => 'money'],
            ],
            [
                ['key' => 'branch', 'label' => 'Branch', 'type' => 'text'],
                ['key' => 'accounts', 'label' => 'Accounts', 'type' => 'number', 'total' => true],
                ['key' => 'balance', 'label' => 'Balance', 'type' => 'money', 'total' => true],
                ['key' => 'average', 'label' => 'Average balance', 'type' => 'money'],
            ],
            $rows
        );
    }
}