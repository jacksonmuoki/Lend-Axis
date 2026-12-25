<?php

namespace App\Http\Controllers\Concerns;

use App\Support\ReportAccess;
use App\Support\ReportSchema as S;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

trait BrowsesReports
{
    public function browser(Request $request)
    {
        $input = $request->validate([
            'report' => 'nullable|string|max:60',
            'major' => 'nullable|string|max:60',
            'period' => 'nullable|in:today,week,month,quarter,year,custom',
            'from' => 'nullable|date',
            'to' => 'nullable|date',
            'branch_id' => 'nullable|integer',
            'status' => 'nullable|string|max:60',
            'q' => 'nullable|string|max:100',
        ]);

        $catalog = $this->catalog();

        $allowed = collect($catalog)
            ->filter(fn ($meta, $key) => ReportAccess::allows($request->user(), $key));

        $tree = $allowed
            ->map(fn ($meta, $key) => ['key' => $key] + $meta)
            ->groupBy('group')
            ->map(fn ($items) => $items->all())
            ->all();

        $report = $input['report'] ?? null;
        $meta = null;

        if ($report) {
            abort_unless(isset($catalog[$report]), 404);

            abort_unless(
                $allowed->has($report),
                403,
                'You do not have access to this report.'
            );

            $meta = $catalog[$report];
        }

        $range = $meta['range'] ?? 'month';

        $period = $input['period']
            ?? ($range === 'year' ? 'year' : 'month');

        [$from, $to] = $this->periodRange($period, $range, $input);

        $filters = [
            'major' => $input['major'] ?? ($meta['group'] ?? ''),
            'period' => $period,
            'from' => $from,
            'to' => $to,
            'branch_id' => $input['branch_id'] ?? null,
            'status' => (string) (
                $input['status'] ?? ($meta['status_default'] ?? '')
            ),
            'q' => trim((string) ($input['q'] ?? '')),
        ];

        $data = [];
        $rows = null;

        if ($report) {
            $data = $this->{'build' . Str::studly($report)}($filters);

            $data += [
                'columns' => [],
                'rows' => [],
                'query' => null,
                'notice' => null,
                'status_options' => [],
            ];

            $data = $this->applyReportSearch($data, $filters['q']);

            if ($request->query('export')) {
                return $this->csv($report, $data);
            }

            $rows = $this->browserRows($request, $data);
        }

        $branchTable = S::table('branches');

        return view('reports.index', [
            'tree' => $tree,

            'reportsMeta' => $allowed
                ->map(fn ($m) => [
                    'major' => $m['group'],
                    'title' => $m['title'],
                ])
                ->all(),

            'selectedReport' => $report,
            'reportTitle' => $meta['title'] ?? null,
            'filters' => $filters,

            'periods' => [
                'today',
                'week',
                'month',
                'quarter',
                'year',
                'custom',
            ],

            'regions' => [],
            'areas' => [],

            'branches' => $branchTable
                ? DB::table($branchTable)
                    ->selectRaw(
                        'id, NULL as area_id, '
                        . (S::col('branches', 'name') ?? 'id')
                        . ' as name'
                    )
                    ->orderBy('name')
                    ->get()
                : [],

            'statusMap' => collect(
                array_keys($data['status_options'] ?? [])
            )
                ->map(fn ($v) => (string) $v)
                ->reject(fn ($v) => $v === '')
                ->values()
                ->all(),

            'rows' => $rows,

            'columns' => array_column(
                $data['columns'] ?? [],
                'label',
                'key'
            ),

            'notices' => array_filter([
                $data['notice'] ?? null,
            ]),
        ]);
    }

    /**
     * Search report results before pagination and CSV export.
     */
    private function applyReportSearch(array $data, string $search): array
    {
        if ($search === '') {
            return $data;
        }

        $columns = array_column($data['columns'] ?? [], 'key');

        $columns = array_values(array_filter(
            $columns,
            fn ($key) => is_string($key)
                && preg_match('/^[a-zA-Z0-9_]+$/', $key)
        ));

        // Search query-backed reports in SQL.
        if ($data['query'] && $columns) {
            $query = DB::query()
                ->fromSub(clone $data['query'], 'report_search')
                ->select('report_search.*');

            $query->where(function ($where) use ($columns, $search) {
                foreach ($columns as $column) {
                    $where->orWhereRaw(
                        "CAST(`report_search`.`{$column}` AS CHAR) LIKE ?",
                        ['%' . $search . '%']
                    );
                }
            });

            $data['query'] = $query;

            return $data;
        }

        // Search reports returned as PHP arrays or collections.
        if (!empty($data['rows'])) {
            $needle = mb_strtolower($search);

            $data['rows'] = collect($data['rows'])
                ->filter(function ($row) use ($needle) {
                    $values = array_map('strval', (array) $row);

                    return str_contains(
                        mb_strtolower(implode(' ', $values)),
                        $needle
                    );
                })
                ->values()
                ->all();
        }

        return $data;
    }

    private function periodRange(
        string $period,
        string $range,
        array $input
    ): array {
        $today = now()->toDateString();
        $monthStart = now()->startOfMonth()->toDateString();

        return match ($period) {
            'today' => [$today, $today],

            'week' => [
                now()->startOfWeek()->toDateString(),
                $today,
            ],

            'quarter' => [
                now()->startOfQuarter()->toDateString(),
                $today,
            ],

            'year' => $this->defaultRange('year'),

            'custom' => [
                $input['from'] ?? $monthStart,
                $input['to'] ?? $today,
            ],

            default => $this->defaultRange(
                $range === 'month_full' ? 'month_full' : 'month'
            ),
        };
    }

    private function browserRows(
        Request $request,
        array $data
    ): LengthAwarePaginator {
        $types = array_column(
            $data['columns'],
            'type',
            'key'
        );

        $format = function ($row) use ($types) {
            $row = (array) $row;

            foreach ($types as $key => $type) {
                if (!isset($row[$key])) {
                    continue;
                }

                $row[$key] = match ($type) {
                    'money' => number_format(
                        (float) $row[$key],
                        2
                    ),

                    'percent' => number_format(
                        (float) $row[$key],
                        1
                    ) . '%',

                    'date' => substr(
                        (string) $row[$key],
                        0,
                        10
                    ),

                    default => $row[$key],
                };
            }

            return $row;
        };

        if ($data['query']) {
            return $data['query']
                ->paginate(self::PER_PAGE)
                ->withQueryString()
                ->through($format);
        }

        $page = LengthAwarePaginator::resolveCurrentPage();
        $all = collect($data['rows']);

        return new LengthAwarePaginator(
            $all->forPage($page, self::PER_PAGE)
                ->values()
                ->map($format),

            $all->count(),
            self::PER_PAGE,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );
    }
}
