<?php

namespace App\Http\Controllers;

use App\Support\ReportDatasets;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class CustomReportController extends Controller
{
    private const PARAMS = [
        'dataset', 'name', 'from', 'to', 'branch_id', 'status', 'q',
        'min_dpd', 'sort', 'dir', 'per_page', 'columns',
    ];

    public function index(Request $request)
    {
        $ctx = $this->context($request);
        $ds = $ctx['ds'];

        $base = ReportDatasets::query($ds, $ctx['filters']);

        $rows = $this->orderedSelect(clone $base, $ctx)
            ->paginate($ctx['per_page'])
            ->withQueryString();

        // Totals for money columns across ALL matching rows, not just this page
        $totals = [];
        $moneyColumns = array_filter(
            $ctx['selected'],
            fn($key) => $ds['columns'][$key]['type'] === 'money'
        );

        if ($moneyColumns) {
            $sql = collect($moneyColumns)
                ->map(fn($key) => 'COALESCE(SUM(' . $ds['columns'][$key]['expr'] . '), 0) as ' . $key)
                ->implode(', ');

            $totals = (array) (clone $base)->selectRaw($sql)->first();
        }

        $savedAvailable = Schema::hasTable('saved_reports');

        return view('reports.custom', [
            'datasetOptions' => array_map(fn($d) => $d['label'], ReportDatasets::definitions()),
            'datasetKey' => $ctx['key'],
            'ds' => $ds,
            'selected' => $ctx['selected'],
            'filters' => $ctx['filters'],
            'sort' => $ctx['sort'],
            'dir' => $ctx['dir'],
            'perPage' => $ctx['per_page'],
            'reportName' => $ctx['name'],
            'rows' => $rows,
            'totals' => $totals,
            'branches' => Schema::hasTable('branches')
                ? DB::table('branches')->orderBy('name')->get(['id', 'name'])
                : collect(),
            'statusOptions' => ReportDatasets::statusOptions($ds),
            'saved' => $savedAvailable ? DB::table('saved_reports')->orderBy('name')->get() : collect(),
            'savedAvailable' => $savedAvailable,
        ]);
    }

    public function export(Request $request)
    {
        $ctx = $this->context($request);
        $ds = $ctx['ds'];

        $query = $this->orderedSelect(ReportDatasets::query($ds, $ctx['filters']), $ctx);

        $title = $ctx['name'] !== '' ? $ctx['name'] : $ds['label'] . ' report';
        $filename = Str::slug($title) . '-' . now()->format('Ymd-His') . '.csv';
        $selected = $ctx['selected'];
        $labels = array_map(fn($key) => $ds['columns'][$key]['label'], $selected);

        return response()->streamDownload(function () use ($query, $selected, $labels) {
            $out = fopen('php://output', 'w');

            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel reads it correctly
            fputcsv($out, $labels);

            foreach ($query->cursor() as $row) {
                fputcsv($out, array_map(fn($key) => $row->{$key}, $selected));
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function save(Request $request)
    {
        abort_unless(Schema::hasTable('saved_reports'), 404, 'Run the saved_reports migration first.');

        $data = $request->validate([
            'name' => 'required|string|max:120',
            'query' => 'nullable|string|max:5000',
            'dataset' => 'nullable|string',
        ]);

        parse_str($data['query'] ?? '', $params);

        $params = Arr::only($params, self::PARAMS);
        $params['name'] = $data['name'];
        $params['dataset'] = $params['dataset'] ?? ($data['dataset'] ?? 'loans');

        abort_unless(ReportDatasets::resolve($params['dataset']), 404);

        DB::table('saved_reports')->insert([
            'name' => $data['name'],
            'dataset' => $params['dataset'],
            'query' => http_build_query($params),
            'created_by' => $request->user()?->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->to(route('reports.custom') . '?' . http_build_query($params))
            ->with('status', 'Report "' . $data['name'] . '" saved.');
    }

    public function destroy(Request $request, int $id)
    {
        abort_unless(Schema::hasTable('saved_reports'), 404);

        DB::table('saved_reports')
            ->where('id', $id)
            ->where(function ($q) use ($request) {
                $q->whereNull('created_by')->orWhere('created_by', $request->user()?->id);
            })
            ->delete();

        return redirect()->route('reports.custom')->with('status', 'Saved report deleted.');
    }

    private function context(Request $request): array
    {
        $request->validate([
            'dataset' => 'nullable|string|max:50',
            'name' => 'nullable|string|max:120',
            'from' => 'nullable|date',
            'to' => 'nullable|date',
            'branch_id' => 'nullable|integer',
            'status' => 'nullable|string|max:50',
            'q' => 'nullable|string|max:100',
            'min_dpd' => 'nullable|integer|min:0',
            'sort' => 'nullable|string|max:50',
            'dir' => 'nullable|in:asc,desc',
            'per_page' => 'nullable|in:25,50,100,200',
            'columns' => 'nullable|array',
            'columns.*' => 'string|max:50',
        ]);

        $key = $request->input('dataset', 'loans');
        $ds = ReportDatasets::resolve($key);

        abort_if(!$ds, 404, 'Unknown or unavailable dataset.');

        $allKeys = array_keys($ds['columns']);
        $requested = (array) $request->input('columns', $allKeys);
        $selected = array_values(array_intersect($allKeys, $requested));

        if (!$selected) {
            $selected = $allKeys; // nothing ticked = show everything
        }

        $sort = $request->input('sort');
        $sort = in_array($sort, $selected, true) ? $sort : null;

        return [
            'key' => $key,
            'ds' => $ds,
            'selected' => $selected,
            'name' => trim((string) $request->input('name', '')),
            'sort' => $sort,
            'dir' => $request->input('dir', $ds['default_sort'][1] ?? 'asc'),
            'per_page' => (int) $request->input('per_page', 50),
            'filters' => [
                'from' => $request->input('from'),
                'to' => $request->input('to'),
                'branch_id' => $request->input('branch_id'),
                'status' => $request->input('status'),
                'q' => $request->input('q'),
                'min_dpd' => $request->input('min_dpd'),
            ],
        ];
    }

    private function orderedSelect($query, array $ctx)
    {
        $ds = $ctx['ds'];

        $select = collect($ctx['selected'])
            ->map(fn($key) => DB::raw($ds['columns'][$key]['expr'] . ' as ' . $key))
            ->all();

        $query->select($select);

        if ($ctx['sort']) {
            $query->orderBy($ds['columns'][$ctx['sort']]['expr'], $ctx['dir']);
        } else {
            $query->orderBy($ds['default_sort'][0], $ds['default_sort'][1]);
        }

        $idColumn = $ds['from'][1] . '.id';

        if (ReportDatasets::has($ds, $idColumn)) {
            $query->orderBy($idColumn); // stable pagination
        }

        return $query;
    }
}