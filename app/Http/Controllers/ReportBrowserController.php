<?php

namespace App\Http\Controllers;

use App\Support\ReportBrowser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ReportBrowserController extends Controller
{
    private const PER_PAGE = 100;

    public function index(Request $request)
    {
        $periods = ['today','yesterday','week','month','last_month','quarter','year','custom'];
        $validated = $request->validate([
            'major' => ['nullable','string','max:120'],
            'minor' => ['nullable','string','max:120'],
            'report' => ['nullable','string','max:80'],
            'period' => ['nullable', 'in:today,yesterday,week,month,last_month,quarter,year,custom'],
            'from' => ['nullable','date'],
            'to' => ['nullable','date','after_or_equal:from'],
            'region_id' => ['nullable','integer'],
            'area_id' => ['nullable','integer'],
            'branch_id' => ['nullable','integer'],
            'status' => ['nullable','string','max:80'],
            'q' => ['nullable','string','max:150'],
        ]);

        [$from, $to] = $this->resolvePeriod($validated);
        $filters = array_merge($validated, ['from' => $from, 'to' => $to]);
        $meta = ReportBrowser::reports();
        $selected = $validated['report'] ?? '';
        $result = null;
        $rows = null;
        $columns = [];
        $summary = [];
        $notices = [];

        if ($selected && isset($meta[$selected])) {
            $result = ReportBrowser::run($selected, $filters);
            $columns = $result['columns'] ?? [];
            $summary = $result['summary'] ?? [];
            $notices = $result['notices'] ?? [];
            $query = $result['query'];
            if ($request->boolean('export')) {
                return $this->exportCsv($query, $columns, $meta[$selected]['title']);
            }
            $rows = $query->paginate(self::PER_PAGE)->withQueryString();
        }

        $branches = Schema::hasTable('branches')
            ? DB::table('branches')->orderBy('name')->get(['id','name','area_id'])
            : collect();
        $areas = Schema::hasTable('areas')
            ? DB::table('areas')->orderBy('name')->get(['id','name','region_id'])
            : collect();
        $regions = Schema::hasTable('regions')
            ? DB::table('regions')->orderBy('name')->get(['id','name'])
            : collect();

        return view('reports.browser', [
            'tree' => ReportBrowser::tree(),
            'reportsMeta' => $meta,
            'statusMap' => $selected ? ReportBrowser::statusOptions($selected) : [],
            'selectedReport' => $selected,
            'rows' => $rows,
            'columns' => $columns,
            'summary' => $summary,
            'notices' => $notices,
            'branches' => $branches,
            'areas' => $areas,
            'regions' => $regions,
            'filters' => $filters,
            'periods' => $periods,
            'reportTitle' => $selected && isset($meta[$selected]) ? $meta[$selected]['title'] : null,
        ]);
    }

    private function resolvePeriod(array $f): array
    {
        $today = now()->startOfDay();
        return match ($f['period'] ?? 'month') {
            'today' => [$today->toDateString(), $today->toDateString()],
            'yesterday' => [$today->copy()->subDay()->toDateString(), $today->copy()->subDay()->toDateString()],
            'week' => [$today->copy()->startOfWeek()->toDateString(), $today->copy()->endOfWeek()->toDateString()],
            'month' => [$today->copy()->startOfMonth()->toDateString(), $today->copy()->endOfMonth()->toDateString()],
            'last_month' => [$today->copy()->subMonth()->startOfMonth()->toDateString(), $today->copy()->subMonth()->endOfMonth()->toDateString()],
            'quarter' => [$today->copy()->startOfQuarter()->toDateString(), $today->copy()->endOfQuarter()->toDateString()],
            'year' => [$today->copy()->startOfYear()->toDateString(), $today->copy()->endOfYear()->toDateString()],
            'custom' => [$f['from'] ?? null, $f['to'] ?? null],
            default => [$today->copy()->startOfMonth()->toDateString(), $today->copy()->endOfMonth()->toDateString()],
        };
    }

    private function exportCsv($query, array $columns, string $title)
    {
        $filename = str($title)->slug('_') . '_' . now()->format('Ymd_His') . '.csv';
        return response()->streamDownload(function () use ($query, $columns) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, array_values($columns));
            $query->orderBy('id')->chunk(500, function ($chunk) use ($out, $columns) {
                foreach ($chunk as $row) {
                    $line = [];
                    foreach ($columns as $field => $label) $line[] = data_get($row, $field, '');
                    fputcsv($out, $line);
                }
            });
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
