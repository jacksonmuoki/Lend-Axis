
@extends('layouts.app')

@section('title', 'Reports')

@section('content')

<style>
    .report-page {
        --rp-primary: #1e3a8a;
        --rp-primary-hover: #172f70;
        --rp-text: #243653;
        --rp-muted: #526987;
        --rp-border: #d6dfed;
        --rp-header: #e4eaf6;
        --rp-surface: #ffffff;
        --rp-soft: #f5f7fb;
        --rp-danger: #b91c1c;
        color: var(--rp-text);
        padding: 16px;
        min-width: 0;
    }

    .report-page * {
        box-sizing: border-box;
    }

    .report-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        margin-bottom: 15px;
        min-width: 0;
    }

    .report-head h1 {
        font-size: 20px;
        line-height: 1.3;
        font-weight: 800;
        color: var(--rp-text);
        margin: 0;
    }

    .report-sub {
        font-size: 11px;
        color: var(--rp-muted);
        margin-top: 4px;
        line-height: 1.5;
    }

    .report-panel {
        background: var(--rp-surface);
        border: 1px solid var(--rp-border);
        border-radius: 9px;
        padding: 15px;
        margin-bottom: 15px;
        min-width: 0;
        box-shadow: 0 2px 7px rgba(30, 58, 138, .035);
    }

    .report-filters {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 13px;
        align-items: end;
    }

    .report-field {
        min-width: 0;
    }

    .report-filters label {
        display: block;
        font-size: 11px;
        font-weight: 750;
        color: var(--rp-text);
        margin-bottom: 5px;
    }

    .report-filters input,
    .report-filters select {
        display: block;
        width: 100%;
        height: 37px;
        min-width: 0;
        border: 1px solid var(--rp-border);
        border-radius: 6px;
        padding: 7px 10px;
        font-size: 12px;
        font-weight: 500;
        color: var(--rp-text);
        background: var(--rp-surface);
        outline: none;
        transition: border-color .15s ease, background .15s ease;
    }

    .report-filters input:focus,
    .report-filters select:focus {
        border: 1px solid #2563eb;
        outline: none;
        box-shadow: none;
    }

    .report-filters input::placeholder {
        color: #94a3b8;
    }

    .report-actions {
        display: flex;
        gap: 8px;
        align-items: center;
        flex-wrap: wrap;
        min-width: 0;
    }

    .report-filter-actions {
        grid-column: 1 / -1;
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 100%;
        margin-top: 3px;
    }

    .report-filter-actions .report-btn {
        min-width: 100px;
    }

    .report-field.custom-date-hidden {
        display: none;
    }

    .report-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 6px;
        min-height: 35px;
        border: 1px solid var(--rp-border);
        border-radius: 6px;
        padding: 7px 12px;
        font-size: 11px;
        font-weight: 750;
        text-decoration: none;
        background: var(--rp-soft);
        color: var(--rp-text);
        cursor: pointer;
        white-space: nowrap;
        transition: background .15s ease, border-color .15s ease, color .15s ease;
    }

    .report-btn:hover {
        background: var(--rp-header);
        border-color: #a9bad4;
        color: var(--rp-primary);
    }

    .report-btn.primary {
        background: var(--rp-primary);
        color: #fff;
        border-color: var(--rp-primary);
    }

    .report-btn.primary:hover {
        background: var(--rp-primary-hover);
        border-color: var(--rp-primary-hover);
        color: #fff;
    }

    .report-title {
        font-size: 15px;
        line-height: 1.4;
        font-weight: 800;
        color: var(--rp-text);
        margin: 0;
    }

    .report-table-wrap {
        width: 100%;
        overflow: auto;
        border: 1px solid var(--rp-border);
        border-radius: 7px;
        background: var(--rp-surface);
    }

    .report-table {
        border-collapse: collapse;
        width: 100%;
        min-width: 1100px;
        font-size: 11px;
        white-space: nowrap;
    }

    .report-table th {
        background: var(--rp-header);
        color: #243f68;
        font-weight: 800;
        text-align: left;
        border: 1px solid #cbd7e8;
        padding: 10px 9px;
        position: sticky;
        top: 0;
        z-index: 1;
    }

    .report-table td {
        border: 1px solid #e1e7f0;
        padding: 8px 9px;
        vertical-align: middle;
        color: var(--rp-text);
    }

    .report-table tbody tr:nth-child(even) {
        background: #f7f9fd;
    }

    .report-table tbody tr:hover {
        background: #edf3fc;
    }

    .report-empty {
        padding: 28px !important;
        text-align: center;
        color: var(--rp-muted) !important;
        font-size: 12px;
    }

    .report-notice {
        padding: 10px 12px;
        background: #fff8e6;
        border: 1px solid #f0d58a;
        border-left: 3px solid #d69e19;
        border-radius: 5px;
        color: #765500;
        font-size: 11px;
        margin-bottom: 10px;
        line-height: 1.5;
    }

    /* Choose a report links */
    .report-quick {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        width: 100%;
    }

    .report-quick a {
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-width: 0;
        min-height: 70px;
        border: 1px solid var(--rp-border);
        border-radius: 7px;
        padding: 12px;
        text-decoration: none;
        color: var(--rp-text);
        background: var(--rp-surface);
        transition: border-color .15s ease, background .15s ease;
        overflow-wrap: anywhere;
    }

    .report-quick a:hover {
        border-color: #7895c5;
        background: #f5f8fe;
    }

    .report-quick strong {
        display: block;
        font-size: 12px;
        font-weight: 800;
        color: var(--rp-primary);
        margin-bottom: 5px;
        line-height: 1.4;
    }

    .report-quick small {
        display: block;
        font-size: 11px;
        color: var(--rp-muted);
        line-height: 1.5;
    }

    .report-category-title {
        font-size: 12px;
        font-weight: 800;
        color: var(--rp-text);
        margin: 17px 0 9px;
        padding-bottom: 7px;
        border-bottom: 1px solid var(--rp-border);
    }

    .report-pagination {
        margin-top: 13px;
    }

    /* Dark mode */
    .dark .report-page {
        --rp-text: #e2e8f0;
        --rp-muted: #9aabc2;
        --rp-border: #334155;
        --rp-header: #26364e;
        --rp-surface: #172337;
        --rp-soft: #1e2d43;
        color: var(--rp-text);
    }

    .dark .report-head h1,
    .dark .report-title,
    .dark .report-filters label,
    .dark .report-category-title {
        color: var(--rp-text);
    }

    .dark .report-filters input,
    .dark .report-filters select {
        background: #1e2d43;
        color: #e2e8f0;
        border-color: #42536b;
    }

    .dark .report-filters input:focus,
    .dark .report-filters select:focus {
        border-color: #60a5fa;
    }

    .dark .report-btn {
        background: #24344b;
        color: #e2e8f0;
        border-color: #42536b;
    }

    .dark .report-btn:hover {
        background: #334763;
        color: #fff;
        border-color: #647b9a;
    }

    .dark .report-btn.primary {
        background: #1e40af;
        border-color: #1e40af;
        color: #fff;
    }

    .dark .report-btn.primary:hover {
        background: #1d4ed8;
    }

    .dark .report-table-wrap {
        background: #172337;
        border-color: #334155;
    }

    .dark .report-table th {
        background: #26364e;
        color: #dbeafe;
        border-color: #42536b;
    }

    .dark .report-table td {
        border-color: #334155;
        color: #dbe3ef;
    }

    .dark .report-table tbody tr:nth-child(even) {
        background: #1b2a40;
    }

    .dark .report-table tbody tr:hover {
        background: #293c57;
    }

    .dark .report-quick a {
        background: #172337;
        border-color: #334155;
        color: #e2e8f0;
    }

    .dark .report-quick a:hover {
        background: #22344e;
        border-color: #647b9a;
    }

    .dark .report-quick strong {
        color: #93c5fd;
    }

    .dark .report-notice {
        background: #3b3019;
        border-color: #806323;
        color: #f6d98a;
    }

    @media (max-width: 1000px) {
        .report-filters {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 700px) {
        .report-page {
            padding: 10px;
        }

        .report-panel {
            padding: 11px;
        }

        .report-filters {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 11px;
        }

        .report-head {
            align-items: flex-start;
        }

        .report-head h1 {
            font-size: 18px;
        }

        .report-quick {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
        }

        .report-quick a {
            min-height: 68px;
            padding: 10px;
        }

        .report-quick strong {
            font-size: 11px;
        }

        .report-quick small {
            font-size: 10px;
        }
    }

    @media (max-width: 420px) {
        .report-filters {
            grid-template-columns: minmax(0, 1fr);
        }

        .report-head {
            gap: 8px;
        }

        .report-head .report-btn {
            padding: 7px 9px;
            font-size: 10px;
        }

        /* Keep report links in two columns on narrow phones */
        .report-quick {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 7px;
        }

        .report-quick a {
            min-height: 65px;
            padding: 9px;
        }

        .report-quick strong {
            font-size: 10px;
        }

        .report-quick small {
            font-size: 9px;
            line-height: 1.4;
        }

        .report-actions {
            gap: 6px;
        }

        .report-btn {
            padding: 7px 10px;
        }
    }

    @media print {
        @page {
            size: landscape;
            margin: 8mm;
        }

        body {
            background: #fff !important;
        }

        .report-page {
            padding: 0;
            color: #111827 !important;
        }

        .no-print,
        .report-filters,
        .report-head .report-btn {
            display: none !important;
        }

        .report-panel {
            border: 0;
            padding: 0;
            box-shadow: none;
            background: #fff !important;
        }

        .report-head h1,
        .report-title,
        .report-sub {
            color: #111827 !important;
        }

        .report-table-wrap {
            overflow: visible;
            border: 0;
        }

        .report-table {
            min-width: 0;
            width: 100%;
            font-size: 8px;
            white-space: normal;
        }

        .report-table th,
        .report-table td {
            padding: 3px;
            border: 1px solid #999;
            color: #111827 !important;
        }

        .report-table th {
            background: #e5e7eb !important;
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }

        .report-table tbody tr:nth-child(even) {
            background: #f8fafc !important;
        }
    }
</style>

<div class="report-page">

    {{-- Report filters --}}
    <form method="GET"
          action="{{ route('reports.browser') }}"
          class="report-panel no-print">

        <div class="report-filters">

            <div class="report-field">
                <label for="major">Report Category</label>
                <select id="major" name="major">
                    <option value="">All categories</option>
                    @foreach(array_keys($tree) as $category)
                        <option value="{{ $category }}"
                            @selected(($filters['major'] ?? '') === $category)>
                            {{ $category }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="report-field">
                <label for="report">Report</label>
                <select id="report" name="report">
                    <option value="">Select report</option>
                    @foreach($reportsMeta as $key => $meta)
                        <option value="{{ $key }}"
                                data-major="{{ $meta['major'] }}"
                                @selected($selectedReport === $key)>
                            {{ $meta['title'] }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="report-field">
                <label for="period">Period</label>
                <select id="period" name="period">
                    @foreach($periods as $period)
                        <option value="{{ $period }}"
                            @selected(($filters['period'] ?? 'month') === $period)>
                            {{ ucwords(str_replace('_', ' ', $period)) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="report-field">
                <label for="q">Search</label>
                <input id="q"
                       name="q"
                       value="{{ $filters['q'] ?? '' }}"
                       placeholder="Loan, customer, receipt, phone...">
            </div>

            {{-- Custom date fields --}}
            <div class="report-field {{ ($filters['period'] ?? 'month') !== 'custom' ? 'custom-date-hidden' : '' }}"
                 id="from-filter">
                <label for="from">From</label>
                <input type="date"
                       id="from"
                       name="from"
                       value="{{ $filters['from'] ?? '' }}">
            </div>

            <div class="report-field {{ ($filters['period'] ?? 'month') !== 'custom' ? 'custom-date-hidden' : '' }}"
                 id="to-filter">
                <label for="to">To</label>
                <input type="date"
                       id="to"
                       name="to"
                       value="{{ $filters['to'] ?? '' }}">
            </div>

            <div class="report-field">
                <label for="region_id">Region</label>
                <select id="region_id" name="region_id">
                    <option value="">All regions</option>
                    @foreach($regions as $region)
                        <option value="{{ $region->id }}"
                            @selected((string)($filters['region_id'] ?? '') === (string)$region->id)>
                            {{ $region->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="report-field">
                <label for="area_id">Area</label>
                <select id="area_id" name="area_id">
                    <option value="">All areas</option>
                    @foreach($areas as $area)
                        <option value="{{ $area->id }}"
                                data-region="{{ $area->region_id }}"
                                @selected((string)($filters['area_id'] ?? '') === (string)$area->id)>
                            {{ $area->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="report-field">
                <label for="branch_id">Branch</label>
                <select id="branch_id" name="branch_id">
                    <option value="">All branches</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}"
                                data-area="{{ $branch->area_id }}"
                                @selected((string)($filters['branch_id'] ?? '') === (string)$branch->id)>
                            {{ $branch->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="report-field">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="">All statuses</option>
                    @foreach($statusMap as $status)
                        <option value="{{ $status }}"
                            @selected(($filters['status'] ?? '') === $status)>
                            {{ ucwords(str_replace('_', ' ', $status)) }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Actions occupy their own full-width row --}}
            <div class="report-actions report-filter-actions">
                <a class="report-btn"
                   href="{{ route('reports.browser') }}">
                    Reset
                </a>

                <button class="report-btn primary" type="submit">
                    Run Report
                </button>
            </div>

        </div>
    </form>

    {{-- Selected report --}}
    @if($selectedReport && $rows)

        <div class="report-panel">

            <div class="report-head">
                <div>
                    <h2 class="report-title">{{ $reportTitle }}</h2>

                    <div class="report-sub">
                        Period: {{ $filters['from'] ?? 'Any' }}
                        to {{ $filters['to'] ?? 'Any' }}

                        &nbsp; | &nbsp;

                        Records: {{ number_format($rows->total()) }}
                    </div>
                </div>

                <div class="report-actions no-print">
                    <a class="report-btn primary"
                       href="{{ request()->fullUrlWithQuery(['export' => 1]) }}">
                        Export CSV
                    </a>

                    <button class="report-btn"
                            type="button"
                            onclick="window.print()">
                        Print
                    </button>
                </div>
            </div>

            {{-- Notices --}}
            @foreach($notices as $notice)
                <div class="report-notice">
                    {{ $notice }}
                </div>
            @endforeach

            {{-- Report table --}}
            <div class="report-table-wrap">
                <table class="report-table">

                    <thead>
                        <tr>
                            <th>#</th>

                            @foreach($columns as $field => $label)
                                <th>{{ $label }}</th>
                            @endforeach
                        </tr>
                    </thead>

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

                            <tr>
                                <td colspan="{{ count($columns) + 1 }}"
                                    class="report-empty">
                                    No records found for the selected filters.
                                </td>
                            </tr>

                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            <div class="report-pagination no-print">
                {{ $rows->links() }}
            </div>

        </div>

    @elseif(!$selectedReport)

        {{-- Report selection --}}
        <div class="report-panel">

            <h2 class="report-title">Choose a report</h2>

            <div class="report-sub">
                Select a report above or open one of the available reports below.
            </div>

            @foreach($tree as $category => $items)

                <h3 class="report-category-title">
                    {{ $category }}
                </h3>

                <div class="report-quick">

                    @foreach($items as $item)

                        <a href="{{ route('reports.browser', ['report' => $item['key']]) }}">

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

    /*
     * Report category filtering
     */
    major?.addEventListener('change', () => {
        [...report.options].forEach((option, index) => {
            if (!index) return;

            option.hidden = !!major.value &&
                option.dataset.major !== major.value;
        });

        report.value = '';
    });

    /*
     * Region -> Area filtering
     */
    region?.addEventListener('change', () => {
        [...area.options].forEach((option, index) => {
            if (!index) return;

            option.hidden = !!region.value &&
                option.dataset.region !== region.value;
        });

        area.value = '';
        area.dispatchEvent(new Event('change'));
    });

    /*
     * Area -> Branch filtering
     */
    area?.addEventListener('change', () => {
        [...branch.options].forEach((option, index) => {
            if (!index) return;

            option.hidden = !!area.value &&
                option.dataset.area !== area.value;
        });

        branch.value = '';
    });

    /*
     * Preserve selected hierarchy when the page loads.
     */
    const selectedRegion = region?.value;
    const selectedArea = area?.value;

    if (selectedRegion) {
        [...area.options].forEach((option, index) => {
            if (!index) return;

            option.hidden = option.dataset.region !== selectedRegion;
        });
    }

    if (selectedArea) {
        [...branch.options].forEach((option, index) => {
            if (!index) return;

            option.hidden = option.dataset.area !== selectedArea;
        });
    }

    /*
     * Custom date visibility and period handling.
     */
    const period = document.getElementById('period');

    const fromDate = document.getElementById('from');
    const toDate = document.getElementById('to');

    const fromFilter = document.getElementById('from-filter');
    const toFilter = document.getElementById('to-filter');

    const updateCustomDateVisibility = () => {
        const isCustom = period?.value === 'custom';

        fromFilter?.classList.toggle(
            'custom-date-hidden',
            !isCustom
        );

        toFilter?.classList.toggle(
            'custom-date-hidden',
            !isCustom
        );
    };

    period?.addEventListener('change', () => {
        if (period.value !== 'custom') {
            if (fromDate) fromDate.value = '';
            if (toDate) toDate.value = '';
        }

        updateCustomDateVisibility();
    });

    [fromDate, toDate].forEach(date => {
        date?.addEventListener('change', () => {
            if (period) {
                period.value = 'custom';
            }

            updateCustomDateVisibility();
        });
    });

    updateCustomDateVisibility();

})();
</script>

@endsection
