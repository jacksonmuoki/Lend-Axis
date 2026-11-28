<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ReportDatasets
{
    protected static array $columnCache = [];

    public static function definitions(): array
    {
        return [

            'loans' => [
                'label' => 'Loans',
                'description' => 'Every loan with customer, branch, balances and arrears',
                'from' => ['loans', 'l'],
                'joins' => [
                    ['customers', 'c', 'c.id', '=', 'l.customer_id'],
                    ['branches', 'b', 'b.id', '=', 'l.branch_id'],
                ],
                'columns' => [
                    'loan_number'   => ['Loan number', 'text', 'l.loan_number'],
                    'customer'      => ['Customer', 'text', 'c.name'],
                    'phone'         => ['Phone', 'text', 'c.phone'],
                    'national_id'   => ['ID number', 'text', 'c.national_id'],
                    'branch'        => ['Branch', 'text', 'b.name'],
                    'principal'     => ['Principal', 'money', 'l.principal_amount'],
                    'interest_rate' => ['Interest rate', 'percent', 'l.interest_rate'],
                    'term_months'   => ['Term (months)', 'number', 'l.term_months'],
                    'outstanding'   => ['Outstanding balance', 'money', 'l.outstanding_balance'],
                    'arrears'       => ['Arrears', 'money', 'l.arrears_amount'],
                    'days_past_due' => ['Days past due', 'number', 'l.days_past_due'],
                    'status'        => ['Status', 'text', 'l.status'],
                    'disbursed_at'  => ['Disbursed on', 'date', 'l.disbursed_at'],
                    'maturity_date' => ['Maturity date', 'date', 'l.maturity_date'],
                    'created_at'    => ['Created', 'datetime', 'l.created_at'],
                ],
                'date' => 'l.disbursed_at',
                'date_label' => 'disbursement date',
                'branch' => 'l.branch_id',
                'status' => 'l.status',
                'min_dpd' => 'l.days_past_due',
                'search' => ['l.loan_number', 'c.name', 'c.phone', 'c.national_id'],
                'default_sort' => ['l.disbursed_at', 'desc'],
            ],

            'customers' => [
                'label' => 'Customers',
                'description' => 'Every customer with contact details and branch',
                'from' => ['customers', 'c'],
                'joins' => [
                    ['branches', 'b', 'b.id', '=', 'c.branch_id'],
                ],
                'columns' => [
                    'name'          => ['Name', 'text', 'c.name'],
                    'phone'         => ['Phone', 'text', 'c.phone'],
                    'email'         => ['Email', 'text', 'c.email'],
                    'national_id'   => ['ID number', 'text', 'c.national_id'],
                    'gender'        => ['Gender', 'text', 'c.gender'],
                    'date_of_birth' => ['Date of birth', 'date', 'c.date_of_birth'],
                    'address'       => ['Address', 'text', 'c.address'],
                    'branch'        => ['Branch', 'text', 'b.name'],
                    'status'        => ['Status', 'text', 'c.status'],
                    'created_at'    => ['Registered', 'datetime', 'c.created_at'],
                ],
                'date' => 'c.created_at',
                'date_label' => 'registration date',
                'branch' => 'c.branch_id',
                'status' => 'c.status',
                'search' => ['c.name', 'c.phone', 'c.email', 'c.national_id'],
                'default_sort' => ['c.created_at', 'desc'],
            ],

            'repayments' => [
                'label' => 'Repayments',
                'description' => 'Every payment received, with loan, customer and branch',
                'from' => ['repayments', 'r'],
                'joins' => [
                    ['loans', 'l', 'l.id', '=', 'r.loan_id'],
                    ['customers', 'c', 'c.id', '=', 'l.customer_id'],
                    ['branches', 'b', 'b.id', '=', 'l.branch_id'],
                ],
                'columns' => [
                    'paid_at'     => ['Paid on', 'datetime', 'r.paid_at'],
                    'loan_number' => ['Loan number', 'text', 'l.loan_number'],
                    'customer'    => ['Customer', 'text', 'c.name'],
                    'phone'       => ['Phone', 'text', 'c.phone'],
                    'branch'      => ['Branch', 'text', 'b.name'],
                    'amount'      => ['Amount', 'money', 'r.amount'],
                    'method'      => ['Payment method', 'text', 'r.payment_method'],
                    'reference'   => ['Reference', 'text', 'r.reference'],
                    'status'      => ['Status', 'text', 'r.status'],
                ],
                'date' => 'r.paid_at',
                'date_label' => 'payment date',
                'branch' => 'l.branch_id',
                'status' => 'r.status',
                'search' => ['r.reference', 'l.loan_number', 'c.name', 'c.phone'],
                'default_sort' => ['r.paid_at', 'desc'],
            ],

            'applications' => [
                'label' => 'Loan applications',
                'description' => 'Every application with customer, amount and status',
                'from' => ['loan_applications', 'a'],
                'joins' => [
                    ['customers', 'c', 'c.id', '=', 'a.customer_id'],
                    ['branches', 'b', 'b.id', '=', 'c.branch_id'],
                ],
                'columns' => [
                    'application_id' => ['Application no.', 'number', 'a.id'],
                    'customer'       => ['Customer', 'text', 'c.name'],
                    'phone'          => ['Phone', 'text', 'c.phone'],
                    'branch'         => ['Branch', 'text', 'b.name'],
                    'amount'         => ['Amount requested', 'money', 'a.amount'],
                    'term_months'    => ['Term (months)', 'number', 'a.term_months'],
                    'purpose'        => ['Purpose', 'text', 'a.purpose'],
                    'status'         => ['Status', 'text', 'a.status'],
                    'created_at'     => ['Applied on', 'datetime', 'a.created_at'],
                ],
                'date' => 'a.created_at',
                'date_label' => 'application date',
                'branch' => 'c.branch_id',
                'status' => 'a.status',
                'search' => ['c.name', 'c.phone'],
                'default_sort' => ['a.created_at', 'desc'],
            ],

        ];
    }

    public static function resolve(string $key): ?array
    {
        $def = static::definitions()[$key] ?? null;

        if (!$def || !Schema::hasTable($def['from'][0])) {
            return null;
        }

        $tables = [$def['from'][1] => $def['from'][0]];

        foreach ($def['joins'] as $join) {
            if (Schema::hasTable($join[0])) {
                $tables[$join[1]] = $join[0];
            }
        }

        $def['tables'] = $tables;
        $def['joins'] = array_values(array_filter($def['joins'], fn($j) => isset($tables[$j[1]])));

        $def['columns'] = collect($def['columns'])
            ->filter(fn($c) => static::exists($c[2], $tables))
            ->map(fn($c) => ['label' => $c[0], 'type' => $c[1], 'expr' => $c[2]])
            ->all();

        foreach (['date', 'branch', 'status', 'min_dpd'] as $filter) {
            if (isset($def[$filter]) && !static::exists($def[$filter], $tables)) {
                unset($def[$filter]);
            }
        }

        $def['search'] = array_values(array_filter(
            $def['search'] ?? [],
            fn($expr) => static::exists($expr, $tables)
        ));

        if (!static::exists($def['default_sort'][0], $tables)) {
            $first = reset($def['columns']);
            $def['default_sort'] = [$first ? $first['expr'] : $def['from'][1] . '.id', 'asc'];
        }

        return $def;
    }

    public static function has(array $def, string $expr): bool
    {
        return static::exists($expr, $def['tables']);
    }

    protected static function exists(string $expr, array $tables): bool
    {
        [$alias, $column] = explode('.', $expr, 2);

        if (!isset($tables[$alias])) {
            return false;
        }

        $table = $tables[$alias];

        static::$columnCache[$table] ??= Schema::getColumnListing($table);

        return in_array($column, static::$columnCache[$table], true);
    }

    public static function query(array $def, array $f)
    {
        $q = DB::table($def['from'][0] . ' as ' . $def['from'][1]);

        foreach ($def['joins'] as [$table, $alias, $a, $op, $b]) {
            $q->leftJoin($table . ' as ' . $alias, $a, $op, $b);
        }

        if (!empty($def['branch']) && !empty($f['branch_id'])) {
            $q->where($def['branch'], $f['branch_id']);
        }

        if (!empty($def['date'])) {
            if (!empty($f['from'])) {
                $q->where($def['date'], '>=', $f['from'] . ' 00:00:00');
            }
            if (!empty($f['to'])) {
                $q->where($def['date'], '<=', $f['to'] . ' 23:59:59');
            }
        }

        if (!empty($def['status']) && ($f['status'] ?? '') !== '') {
            $q->where($def['status'], $f['status']);
        }

        if (!empty($def['min_dpd']) && ($f['min_dpd'] ?? '') !== '') {
            $q->where($def['min_dpd'], '>=', (int) $f['min_dpd']);
        }

        if (!empty($f['q']) && $def['search']) {
            $term = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $f['q']) . '%';

            $q->where(function ($w) use ($def, $term) {
                foreach ($def['search'] as $expr) {
                    $w->orWhere($expr, 'like', $term);
                }
            });
        }

        return $q;
    }

    public static function statusOptions(array $def): array
    {
        if (empty($def['status'])) {
            return [];
        }

        return DB::table($def['from'][0] . ' as ' . $def['from'][1])
            ->whereNotNull($def['status'])
            ->distinct()
            ->orderBy($def['status'])
            ->limit(50)
            ->pluck($def['status'])
            ->all();
    }
}