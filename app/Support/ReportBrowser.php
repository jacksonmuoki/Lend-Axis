<?php

namespace App\Support;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ReportBrowser
{
    private static function table(string $logical): ?string
    {
        return ReportSchema::table($logical);
    }

    private static function col(string $logical, string $field, string $alias): string
    {
        return ReportSchema::ex($logical, $field, $alias);
    }

    private static function has(string $logical, string $field): bool
    {
        return ReportSchema::col($logical, $field) !== null;
    }

    private static function name(string $logical, string $alias): string
    {
        return ReportSchema::personName($logical, $alias);
    }

    private static function catalog(): array
{
    return [
        // Portfolio
        'active_loans' => [
            'Portfolio',
            'Active Loans',
            'Loans currently being serviced',
        ],
        'loan_register' => [
            'Portfolio',
            'Loan Register',
            'Complete loan register',
        ],
        'closed_loans' => [
            'Portfolio',
            'Closed Loans',
            'Fully settled loans',
        ],

        // Arrears and risk
        'loans_in_arrears' => [
            'Arrears and risk',
            'Loans in Arrears',
            'Loans with overdue instalments',
        ],
        'npl' => [
            'Arrears and risk',
            'Non-Performing Loans',
            'Loans with overdue instalments or arrears',
        ],
        'written_off' => [
            'Arrears and risk',
            'Written-Off Loans',
            'Loans marked as written off',
        ],
        'maturing' => [
            'Arrears and risk',
            'Maturing Loans',
            'Loans approaching maturity',
        ],

        // Disbursements
        'disbursements' => [
            'Disbursements',
            'Disbursements',
            'Loan disbursement transactions',
        ],

        // Dues and collections
        'loans_due_today' => [
            'Dues and collections',
            'Loans Due Today',
            'Instalments due today',
        ],
        'installment_dues' => [
            'Dues and collections',
            'Instalment Dues',
            'Repayment schedule and due amounts',
        ],
        'loans_collected' => [
            'Dues and collections',
            'Loan Collections',
            'Posted loan repayments',
        ],
        'income_report' => [
            'Income',
            'Interest Income',
            'Interest allocated to repayments',
        ],

        // Clients
        'all_customers' => [
            'Clients',
            'All Customers',
            'Customer register',
        ],
        'new_customers' => [
            'Clients',
            'New Customers',
            'Customers registered in the selected period',
        ],
        'dormant_customers' => [
            'Clients',
            'Dormant Customers',
            'Customers without active loans',
        ],

        // Applications
        'pending_approval' => [
            'Clients',
            'Pending Approval',
            'Applications awaiting a decision',
        ],
        'all_applications' => [
            'Clients',
            'All Applications',
            'Complete loan application register',
        ],

        // Savings
        'savings_accounts' => [
            'Savings',
            'Savings Accounts',
            'Customer savings account register',
        ],

        // Administration
        'all_users' => [
            'Administration',
            'All Users',
            'Staff and system users',
        ],
    ];
}

    public static function reports(): array
    {
        $out = [];
        foreach (self::catalog() as $key => $item) {
            $out[$key] = [
                'key' => $key, 'major' => $item[0], 'title' => $item[1],
                'description' => $item[2],
            ];
        }
        return $out;
    }

    public static function tree(): array
    {
        $tree = [];
        foreach (self::reports() as $report) {
            $tree[$report['major']][] = [
                'key' => $report['key'], 'title' => $report['title'],
                'description' => $report['description'],
            ];
        }
        return $tree;
    }

    public static function clientMeta(): array
    {
        return array_values(self::reports());
    }

    public static function statusOptions(string $report = ''): array
    {
        if (in_array($report, ['active_loans', 'loan_register', 'closed_loans', 'loans_in_arrears', 'npl', 'written_off', 'maturing'], true)) {
            return ReportSchema::allStatuses();
        }
        if ($report === 'all_applications' || $report === 'pending_approval') {
            return ['draft', 'submitted', 'pending', 'approved', 'rejected', 'returned', 'disbursed', 'cancelled'];
        }
        if ($report === 'savings_accounts') {
            return ['active', 'frozen', 'closed'];
        }
        return [];
    }

    public static function run(string $key, array $filters = []): array
    {
        abort_unless(isset(self::catalog()[$key]), 404, 'Unknown report.');

        $query = self::queryFor($key);
        if (!$query) {
            return ['query' => DB::query()->whereRaw('1 = 0'), 'columns' => [], 'summary' => [], 'notices' => ['The required database tables are not available.']];
        }

        self::applyFilters($query, $key, $filters);

        $columns = self::columnsFor($key);
        $summary = self::summaryFor($key, $filters);

        return [
            'query' => $query,
            'columns' => $columns,
            'summary' => $summary,
            'notices' => [],
        ];
    }

    private static function baseLoans(): ?Builder
    {
        $loans = self::table('loans');
        $customers = self::table('customers');
        if (!$loans || !$customers) return null;

        $q = DB::table($loans . ' as l')
            ->leftJoin($customers . ' as c', 'c.id', '=', 'l.customer_id');

        if ($branches = self::table('branches')) {
            $q->leftJoin($branches . ' as b', 'b.id', '=', 'l.branch_id');
        }
        if ($products = self::table('products')) {
            $q->leftJoin($products . ' as p', 'p.id', '=', 'l.' . (ReportSchema::col('loans', 'product_id') ?? 'loan_product_id'));
        }
        if ($users = self::table('users')) {
            $officerCol = ReportSchema::col('loans', 'officer_id');
            if ($officerCol) $q->leftJoin($users . ' as u', 'u.id', '=', 'l.' . $officerCol);
        }

        $q->select([
            'l.id',
            self::col('loans', 'number', 'l') . ' as loan_number',
            self::name('customers', 'c') . ' as customer_name',
            self::col('customers', 'number', 'c') . ' as customer_number',
            self::col('loans', 'principal', 'l') . ' as principal_amount',
            self::col('loans', 'outstanding', 'l') . ' as outstanding_balance',
            self::col('loans', 'status', 'l') . ' as status',
            self::col('loans', 'disbursed_at', 'l') . ' as disbursed_at',
            self::col('loans', 'maturity', 'l') . ' as maturity_date',
        ]);

        if (self::has('branches', 'name')) $q->addSelect('b.name as branch_name');
        if (self::has('products', 'name')) $q->addSelect('p.name as product_name');
        if (self::has('users', 'name')) $q->addSelect('u.name as loan_officer');

        return $q;
    }

    private static function queryFor(string $key): ?Builder
    {
        $loans = self::table('loans');
        $customers = self::table('customers');
        $applications = self::table('applications');
        $savings = self::table('savings');

        if (in_array($key, ['active_loans','loan_register','closed_loans','loans_in_arrears','npl','written_off','maturing'], true)) {
            $q = self::baseLoans();
            if (!$q) return null;

            if ($key === 'active_loans') $q->whereIn('l.' . ReportSchema::col('loans','status'), ReportSchema::statuses('active'));
            if ($key === 'closed_loans') $q->whereIn('l.' . ReportSchema::col('loans','status'), ReportSchema::statuses('closed'));
            if ($key === 'written_off') $q->whereIn('l.' . ReportSchema::col('loans','status'), ReportSchema::statuses('written_off'));
            if ($key === 'maturing' && self::has('loans','maturity')) $q->whereBetween('l.' . ReportSchema::col('loans','maturity'), [now()->toDateString(), now()->addDays(30)->toDateString()]);
            if (in_array($key, ['loans_in_arrears','npl'], true)) {
                $schedule = self::table('schedule');
                if ($schedule) {
                    $loanId = ReportSchema::col('schedule','loan_id');
                    $dueDate = ReportSchema::col('schedule','due_date');
                    $due = ReportSchema::col('schedule','due');
                    $paid = ReportSchema::col('schedule','paid');
                    if ($loanId && $dueDate && $due && $paid) {
                        $arrears = DB::table($schedule)->select($loanId)
                            ->where($dueDate, '<', now()->toDateString())
                            ->groupBy($loanId)
                            ->havingRaw('SUM(' . $due . ' - ' . $paid . ') > 0');
                        $q->whereIn('l.id', $arrears);
                    } else {
                        $q->whereRaw('1 = 0');
                    }
                } else {
                    $q->whereRaw('1 = 0');
                }
            }
            return $q;
        }

        if ($key === 'disbursements') {
            $table = self::table('disbursements');
            if (!$table) return null;
            $q = DB::table($table . ' as d')->leftJoin($loans . ' as l', 'l.id', '=', 'd.loan_id')
                ->leftJoin($customers . ' as c', 'c.id', '=', 'l.customer_id')
                ->select('d.id', 'd.amount', 'd.payment_method', 'd.reference', 'd.disbursed_at',
                    'l.loan_number', DB::raw(self::name('customers','c') . ' as customer_name'));
            if (self::table('branches')) $q->leftJoin(self::table('branches') . ' as b', 'b.id', '=', 'l.branch_id')->addSelect('b.name as branch_name');
            return $q;
        }

        if (in_array($key, ['loans_due_today','installment_dues'], true)) {
            $table = self::table('schedule');
            if (!$table || !$loans || !$customers) return null;
            $q = DB::table($table . ' as s')->join($loans . ' as l', 'l.id', '=', 's.loan_id')
                ->join($customers . ' as c', 'c.id', '=', 'l.customer_id')
                ->select('s.id', 's.installment_number', 's.due_date', 's.principal_due', 's.interest_due',
                    's.total_due', 's.total_paid', 's.balance_after', 's.status',
                    'l.loan_number', DB::raw(self::name('customers','c') . ' as customer_name'));
            if ($key === 'loans_due_today') $q->whereDate('s.due_date', now()->toDateString());
            if (self::table('branches')) $q->leftJoin(self::table('branches') . ' as b', 'b.id', '=', 'l.branch_id')->addSelect('b.name as branch_name');
            return $q;
        }

        if (in_array($key, ['loans_collected','income_report'], true)) {
            $table = self::table('repayments');
            if (!$table || !$loans || !$customers) return null;
            $q = DB::table($table . ' as r')->join($loans . ' as l', 'l.id', '=', 'r.loan_id')
                ->join($customers . ' as c', 'c.id', '=', 'r.customer_id')
                ->select('r.id', 'r.receipt_number', 'r.amount', 'r.payment_method', 'r.reference',
                    'r.paid_at', 'r.status', 'l.loan_number',
                    DB::raw(self::name('customers','c') . ' as customer_name'));
            if ($key === 'income_report' && $alloc = self::table('allocations')) {
                $q->leftJoin($alloc . ' as a', 'a.loan_repayment_id', '=', 'r.id')
                    ->addSelect(DB::raw('COALESCE(SUM(a.interest_amount),0) as interest_income'))
                    ->groupBy('r.id','r.receipt_number','r.amount','r.payment_method','r.reference','r.paid_at','r.status','l.loan_number','c.first_name','c.middle_name','c.last_name');
            }
            if (self::table('branches')) $q->leftJoin(self::table('branches') . ' as b', 'b.id', '=', 'l.branch_id')->addSelect('b.name as branch_name');
            return $q;
        }

        if (in_array($key, ['all_customers','new_customers','dormant_customers'], true)) {
            if (!$customers) return null;
            $q = DB::table($customers . ' as c')->select('c.id',
                self::col('customers','number','c') . ' as customer_number',
                DB::raw(self::name('customers','c') . ' as customer_name'),
                'c.national_id','c.phone','c.email','c.county','c.status','c.created_at');
            if (self::table('branches')) $q->leftJoin(self::table('branches') . ' as b', 'b.id', '=', 'c.branch_id')->addSelect('b.name as branch_name');
            if ($key === 'dormant_customers' && $loans) {
                $active = DB::table($loans)->select('customer_id')->whereIn('status', ReportSchema::statuses('active'));
                $q->whereNotIn('c.id', $active);
            }
            return $q;
        }

        if (in_array($key, ['pending_approval','all_applications'], true)) {
            if (!$applications || !$customers) return null;
            $q = DB::table($applications . ' as a')->leftJoin($customers . ' as c', 'c.id', '=', 'a.customer_id')
                ->select('a.id','a.application_number','a.requested_amount','a.repayment_term',
                    'a.repayment_frequency','a.status','a.submitted_at','a.created_at',
                    DB::raw(self::name('customers','c') . ' as customer_name'));
            if (self::table('branches')) $q->leftJoin(self::table('branches') . ' as b', 'b.id', '=', 'a.branch_id')->addSelect('b.name as branch_name');
            if (self::table('products')) $q->leftJoin(self::table('products') . ' as p', 'p.id', '=', 'a.loan_product_id')->addSelect('p.name as product_name');
            if ($key === 'pending_approval') $q->whereIn('a.status', ['submitted','pending','returned']);
            return $q;
        }

        if ($key === 'savings_accounts') {
            if (!$savings || !$customers) return null;
            $q = DB::table($savings . ' as s')->join($customers . ' as c', 'c.id', '=', 's.customer_id')
                ->select('s.id','s.account_number','s.balance','s.status','s.opened_at',
                    DB::raw(self::name('customers','c') . ' as customer_name'));
            if (self::table('branches')) $q->leftJoin(self::table('branches') . ' as b', 'b.id', '=', 's.branch_id')->addSelect('b.name as branch_name');
            return $q;
        }

        if ($key === 'all_users') {
            $users = self::table('users');
            if (!$users) return null;
            $q = DB::table($users . ' as u')->select('u.id','u.name','u.email','u.employee_number','u.phone','u.job_title','u.is_active','u.created_at');
            if (self::table('branches')) $q->leftJoin(self::table('branches') . ' as b', 'b.id', '=', 'u.branch_id')->addSelect('b.name as branch_name');
            return $q;
        }

        return null;
    }

    private static function applyFilters(Builder $q, string $key, array $f): void
    {
        $from = $f['from'] ?? null;
        $to = $f['to'] ?? null;
        $dateColumn = match (true) {
            str_contains($key, 'customer') => 'c.created_at',
            str_contains($key, 'application'), $key === 'pending_approval' => 'a.created_at',
            $key === 'savings_accounts' => 's.opened_at',
            $key === 'disbursements' => 'd.disbursed_at',
            in_array($key, ['loans_due_today','installment_dues'], true) => 's.due_date',
            in_array($key, ['loans_collected','income_report'], true) => 'r.paid_at',
            default => 'l.disbursed_at',
        };
        if ($from && Schema::hasColumn(self::tableForKey($key) ?? '', explode('.', $dateColumn)[1] ?? '')) $q->whereDate($dateColumn, '>=', $from);
        if ($to && Schema::hasColumn(self::tableForKey($key) ?? '', explode('.', $dateColumn)[1] ?? '')) $q->whereDate($dateColumn, '<=', $to);

        if (!empty($f['status'])) {
            $statusAlias = match (true) {
                str_contains($key, 'customer') => 'c.status',
                str_contains($key, 'application'), $key === 'pending_approval' => 'a.status',
                $key === 'savings_accounts' => 's.status',
                in_array($key, ['loans_due_today','installment_dues'], true) => 's.status',
                in_array($key, ['loans_collected','income_report']) => 'r.status',
                default => 'l.status',
            };
            $q->where($statusAlias, $f['status']);
        }

        if (!empty($f['branch_id'])) {
            $branchColumn = match (true) {
                str_contains($key, 'customer') => 'c.branch_id',
                str_contains($key, 'application'), $key === 'pending_approval' => 'a.branch_id',
                $key === 'savings_accounts' => 's.branch_id',
                $key === 'all_users' => 'u.branch_id',
                default => 'l.branch_id',
            };
            $q->where($branchColumn, $f['branch_id']);
        }

        if (!empty($f['region_id']) || !empty($f['area_id'])) {
            $branchAlias = match (true) {
                str_contains($key, 'customer') => 'c',
                str_contains($key, 'application'), $key === 'pending_approval' => 'a',
                $key === 'savings_accounts' => 's',
                $key === 'all_users' => 'u',
                default => 'l',
            };
            $branchTable = self::table('branches');
            $areas = self::table('areas');
            $regions = self::table('regions');
            if ($branchTable && $areas && $regions && !str_contains($key, 'disbursement') && !in_array($key, ['loans_due_today','installment_dues','loans_collected','income_report'], true)) {
                $q->leftJoin($branchTable . ' as fb', 'fb.id', '=', $branchAlias . '.branch_id')
                    ->leftJoin($areas . ' as fa', 'fa.id', '=', 'fb.area_id')
                    ->leftJoin($regions . ' as fr', 'fr.id', '=', 'fa.region_id');
                if (!empty($f['area_id'])) $q->where('fa.id', $f['area_id']);
                if (!empty($f['region_id'])) $q->where('fr.id', $f['region_id']);
            }
        }

        if (!empty($f['q'])) {
            $term = '%' . trim($f['q']) . '%';
            $q->where(function ($w) use ($term, $key) {
                foreach (['loan_number','application_number','customer_number','receipt_number','reference','phone','national_id','name','email'] as $field) {
                    foreach (['l','a','c','r','u','s','d'] as $alias) {
                        try { $w->orWhere($alias . '.' . $field, 'like', $term); } catch (\Throwable $e) {}
                    }
                }
            });
        }
    }

    private static function tableForKey(string $key): ?string
    {
        if (str_contains($key, 'customer')) return self::table('customers');
        if (str_contains($key, 'application') || $key === 'pending_approval') return self::table('applications');
        if ($key === 'savings_accounts') return self::table('savings');
        if ($key === 'disbursements') return self::table('disbursements');
        if (in_array($key, ['loans_due_today','installment_dues'], true)) return self::table('schedule');
        if (in_array($key, ['loans_collected','income_report'], true)) return self::table('repayments');
        return self::table('loans');
    }

    private static function columnsFor(string $key): array
    {
        return match (true) {
            str_contains($key, 'customer') => ['customer_number'=>'Customer No.','customer_name'=>'Customer Name','national_id'=>'National ID','phone'=>'Phone','email'=>'Email','county'=>'County','status'=>'Status','branch_name'=>'Branch','created_at'=>'Registered'],
            str_contains($key, 'application') || $key === 'pending_approval' => ['application_number'=>'Application No.','customer_name'=>'Customer','product_name'=>'Product','requested_amount'=>'Requested Amount','repayment_term'=>'Term','repayment_frequency'=>'Frequency','status'=>'Status','branch_name'=>'Branch','submitted_at'=>'Submitted'],
            $key === 'savings_accounts' => ['account_number'=>'Account No.','customer_name'=>'Customer','balance'=>'Balance','status'=>'Status','branch_name'=>'Branch','opened_at'=>'Opened'],
            $key === 'all_users' => ['name'=>'Staff Name','email'=>'Email','employee_number'=>'Employee No.','phone'=>'Phone','job_title'=>'Job Title','branch_name'=>'Branch','is_active'=>'Active','created_at'=>'Created'],
            $key === 'disbursements' => ['loan_number'=>'Loan No.','customer_name'=>'Customer','amount'=>'Amount','payment_method'=>'Method','reference'=>'Reference','branch_name'=>'Branch','disbursed_at'=>'Disbursed'],
            in_array($key, ['loans_due_today','installment_dues'], true) => ['loan_number'=>'Loan No.','customer_name'=>'Customer','installment_number'=>'Instalment','due_date'=>'Due Date','principal_due'=>'Principal Due','interest_due'=>'Interest Due','total_due'=>'Total Due','total_paid'=>'Paid','balance_after'=>'Balance','status'=>'Status','branch_name'=>'Branch'],
            in_array($key, ['loans_collected','income_report'], true) => ['receipt_number'=>'Receipt No.','loan_number'=>'Loan No.','customer_name'=>'Customer','amount'=>'Amount','interest_income'=>'Interest Income','payment_method'=>'Method','reference'=>'Reference','paid_at'=>'Paid At','status'=>'Status','branch_name'=>'Branch'],
            default => ['loan_number'=>'Loan No.','customer_number'=>'Customer No.','customer_name'=>'Customer Name','product_name'=>'Loan Product','principal_amount'=>'Principal','outstanding_balance'=>'Outstanding','status'=>'Status','branch_name'=>'Branch','loan_officer'=>'Loan Officer','disbursed_at'=>'Disbursed','maturity_date'=>'Maturity'],
        };
    }

    private static function summaryFor(string $key, array $filters): array
    {
        return [];
    }
}
