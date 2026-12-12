@extends('layouts.app')

@section('title', 'Reports')

@section('content')
<style>
.report-page{padding:16px;min-width:0;color:#243447}
.report-head{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:14px}
.report-head h1{font-size:20px;font-weight:700;margin:0}
.report-panel{background:#fff;border:1px solid #d9e2ec;border-radius:7px;padding:13px;margin-bottom:14px}
.report-filters{display:grid;grid-template-columns:repeat(4,minmax(150px,1fr));gap:10px}
.report-filters label{display:block;font-size:11px;font-weight:700;color:#526273;margin-bottom:4px}
.report-filters input,.report-filters select{width:100%;height:34px;border:1px solid #cbd5e1;border-radius:4px;padding:5px 8px;font-size:12px;background:#fff}
.report-actions{display:flex;gap:7px;align-items:end;flex-wrap:wrap}
.report-btn{border:1px solid #cbd5e1;border-radius:4px;padding:8px 12px;font-size:12px;font-weight:700;text-decoration:none;background:#f8fafc;color:#243447;cursor:pointer}
.report-btn.primary{background:#155e9a;color:#fff;border-color:#155e9a}
.report-title{font-size:16px;font-weight:700;margin:0 0 3px}
.report-sub{font-size:11px;color:#64748b;margin-bottom:10px}
.report-table-wrap{width:100%;overflow:auto;border:1px solid #cbd5e1}
.report-table{border-collapse:collapse;width:100%;min-width:1100px;font-size:11px;white-space:nowrap}
.report-table th{background:#dcecf8;color:#173b59;font-weight:700;text-align:left;border:1px solid #b9ccdc;padding:7px 8px;position:sticky;top:0}
.report-table td{border:1px solid #d6dee6;padding:6px 8px;vertical-align:top}
.report-table tbody tr:nth-child(even){background:#f7fafc}
.report-empty{padding:25px;text-align:center;color:#64748b;font-size:13px}
.report-notice{padding:8px 10px;background:#fff8e6;border:1px solid #f0d58a;color:#765500;font-size:12px;margin-bottom:10px}
.report-quick{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:9px}
.report-quick a{display:block;border:1px solid #d9e2ec;border-radius:6px;padding:11px;text-decoration:none;color:#243447;background:#fff}
.report-quick strong{display:block;font-size:12px}.report-quick small{font-size:11px;color:#64748b}
@media(max-width:850px){.report-filters{grid-template-columns:repeat(2,minmax(130px,1fr))}}
@media print{
 @page{size:landscape;margin:8mm}
 body{background:#fff!important}
 .report-page{padding:0}
 .no-print,.report-filters,.report-head .report-btn{display:none!important}
 .report-panel{border:0;padding:0}
 .report-table-wrap{overflow:visible;border:0}
 .report-table{min-width:0;width:100%;font-size:8px;white-space:normal}
 .report-table th,.report-table td{padding:3px;border:1px solid #999}
}
</style>

<div class="report-page">
    <div class="report-head">
        <div>
            <h1>Reports & Analytics</h1>
            <div class="report-sub">Operational, portfolio, collections, customer and administration reports</div>
        </div>
        <a class="report-btn no-print" href="{{ route('reports.index') }}">Reports Home</a>
    </div>

    <form method="GET" action="{{ route('reports.browser') }}" class="report-panel no-print">
        <div class="report-filters">
            <div>
                <label for="major">Report Category</label>
                <select id="major" name="major">
                    <option value="">All categories</option>
                    @foreach(array_keys($tree) as $category)
                        <option value="{{ $category }}" @selected(($filters['major'] ?? '') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="report">Report</label>
                <select id="report" name="report">
                    <option value="">Select report</option>
                    @foreach($reportsMeta as $key => $meta)
                        <option value="{{ $key }}" data-major="{{ $meta['major'] }}" @selected($selectedReport === $key)>{{ $meta['title'] }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="period">Period</label>
                <select id="period" name="period">
                    @foreach($periods as $period)
                        <option value="{{ $period }}" @selected(($filters['period'] ?? 'month') === $period)>{{ ucwords(str_replace('_',' ',$period)) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="q">Search</label>
                <input id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Loan, customer, receipt, phone...">
            </div>
            <div>
                <label for="from">From</label>
                <input type="date" id="from" name="from" value="{{ $filters['from'] ?? '' }}">
            </div>
            <div>
                <label for="to">To</label>
                <input type="date" id="to" name="to" value="{{ $filters['to'] ?? '' }}">
            </div>
            <div>
                <label for="region_id">Region</label>
                <select id="region_id" name="region_id">
                    <option value="">All regions</option>
                    @foreach($regions as $region)
                        <option value="{{ $region->id }}" @selected((string)($filters['region_id'] ?? '') === (string)$region->id)>{{ $region->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="area_id">Area</label>
                <select id="area_id" name="area_id">
                    <option value="">All areas</option>
                    @foreach($areas as $area)
                        <option value="{{ $area->id }}" data-region="{{ $area->region_id }}" @selected((string)($filters['area_id'] ?? '') === (string)$area->id)>{{ $area->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="branch_id">Branch</label>
                <select id="branch_id" name="branch_id">
                    <option value="">All branches</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}" data-area="{{ $branch->area_id }}" @selected((string)($filters['branch_id'] ?? '') === (string)$branch->id)>{{ $branch->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="">All statuses</option>
                    @foreach($statusMap as $status)
                        <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucwords(str_replace('_',' ',$status)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="report-actions">
                <button class="report-btn primary" type="submit">Run Report</button>
                <a class="report-btn" href="{{ route('reports.browser') }}">Reset</a>
            </div>
        </div>
    </form>

    @if($selectedReport && $rows)
        <div class="report-panel">
            <div class="report-head">
                <div>
                    <h2 class="report-title">{{ $reportTitle }}</h2>
                    <div class="report-sub">
                        Period: {{ $filters['from'] ?? 'Any' }} to {{ $filters['to'] ?? 'Any' }}
                        &nbsp; | &nbsp; Records: {{ number_format($rows->total()) }}
                    </div>
                </div>
                <div class="report-actions no-print">
                    <a class="report-btn primary" href="{{ request()->fullUrlWithQuery(['export'=>1]) }}">Export CSV</a>
                    <button class="report-btn" type="button" onclick="window.print()">Print</button>
                </div>
            </div>

            @foreach($notices as $notice)
                <div class="report-notice">{{ $notice }}</div>
            @endforeach

            <div class="report-table-wrap">
                <table class="report-table">
                    <thead><tr>
                        <th>#</th>
                        @foreach($columns as $field => $label)
                            <th>{{ $label }}</th>
                        @endforeach
                    </tr></thead>
                    <tbody>
                    @forelse($rows as $index => $row)
                        <tr>
                            <td>{{ $rows->firstItem() + $index }}</td>
                            @foreach($columns as $field => $label)
                                @php($value = data_get($row, $field))
                                <td>
                                    @if(is_numeric($value) && preg_match('/amount|balance|principal|income|due|paid/i', $field))
                                        {{ number_format((float)$value, 2) }}
                                    @elseif(is_bool($value) || in_array($field, ['is_active'], true))
                                        {{ $value ? 'Yes' : 'No' }}
                                    @else
                                        {{ $value ?? '—' }}
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @empty
                        <tr><td colspan="{{ count($columns) + 1 }}" class="report-empty">No records found for the selected filters.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="no-print" style="margin-top:12px">{{ $rows->links() }}</div>
        </div>
    @elseif(!$selectedReport)
        <div class="report-panel">
            <h2 class="report-title">Choose a report</h2>
            <div class="report-sub">Select a report above or open one of the available reports below.</div>
            @foreach($tree as $category => $items)
                <h3 style="font-size:13px;margin:14px 0 8px">{{ $category }}</h3>
                <div class="report-quick">
                    @foreach($items as $item)
                        <a href="{{ route('reports.browser', ['report'=>$item['key']]) }}">
                            <strong>{{ $item['title'] }}</strong>
                            <small>{{ $item['description'] }}</small>
                        </a>
                    @endforeach
                </div>
            @endforeach
        </div>
    @endif
</div>

<script>
(() => {
    const major = document.getElementById('major');
    const report = document.getElementById('report');
    const region = document.getElementById('region_id');
    const area = document.getElementById('area_id');
    const branch = document.getElementById('branch_id');

    major?.addEventListener('change', () => {
        [...report.options].forEach((o, i) => {
            if (!i) return;
            o.hidden = !!major.value && o.dataset.major !== major.value;
        });
        report.value = '';
    });

    region?.addEventListener('change', () => {
        [...area.options].forEach((o, i) => {
            if (!i) return;
            o.hidden = !!region.value && o.dataset.region !== region.value;
        });
        area.value = '';
        area.dispatchEvent(new Event('change'));
    });

    area?.addEventListener('change', () => {
        [...branch.options].forEach((o, i) => {
            if (!i) return;
            o.hidden = !!area.value && o.dataset.area !== area.value;
        });
        branch.value = '';
    });

    // Typed dates switch the period to Custom; picking another period clears them
    const period = document.getElementById('period');
    const dates = [document.getElementById('from'), document.getElementById('to')];
    dates.forEach(d => d?.addEventListener('change', () => period.value = 'custom'));
    period?.addEventListener('change', () => {
        if (period.value !== 'custom') dates.forEach(d => d.value = '');
    });
})();
</script>
@endsection