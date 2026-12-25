<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $reportTitle ?? 'Report' }} | Lend-Axis</title>

    <style>
        :root {
            --primary: #1e3a8a;
            --primary-hover: #172f70;
            --text: #243653;
            --muted: #64748b;
            --border: #d6dfed;
            --header: #e4eaf6;
            --surface: #ffffff;
            --soft: #f3f6fc;
            --hover: #dce7f8;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f3f6fc;
            color: var(--text);
            font-family: Inter, Arial, sans-serif;
            font-size: 12px;
        }

        .clean-report {
            width: 100%;
            max-width: 1800px;
            margin: 0 auto;
            padding: 24px;
        }

        /* HEADER */

        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            flex-wrap: wrap;
            padding-bottom: 18px;
            margin-bottom: 18px;
            border-bottom: 2px solid var(--primary);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }

        .brand-mark {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 38px;
            height: 38px;
            border-radius: 8px;
            background: var(--primary);
            color: #fff;
            font-weight: 900;
            font-size: 17px;
        }

        .brand-name {
            font-size: 15px;
            font-weight: 900;
            color: var(--primary);
            letter-spacing: .3px;
        }

        .brand-sub {
            margin-top: 3px;
            font-size: 10px;
            color: var(--muted);
        }

        .report-title {
            font-size: 23px;
            line-height: 1.35;
            font-weight: 850;
            margin: 0;
            color: var(--text);
        }

        .report-meta {
            display: flex;
            gap: 18px;
            flex-wrap: wrap;
            margin-top: 9px;
            font-size: 11px;
            color: var(--muted);
        }

        .report-meta strong {
            color: var(--text);
        }

        /* ACTIONS */

        .report-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .report-btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 7px;
            min-height: 37px;
            padding: 8px 13px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: var(--surface);
            color: var(--text);
            font-size: 11px;
            font-weight: 750;
            text-decoration: none;
            cursor: pointer;
            transition: .15s ease;
        }

        .report-btn:hover {
            background: var(--soft);
            border-color: #9aacc9;
            color: var(--primary);
        }

        .report-btn.primary {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
        }

        .report-btn.primary:hover {
            background: var(--primary-hover);
        }

        /* SUMMARY */

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 18px;
        }

        .summary-card {
            min-width: 0;
            padding: 15px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: var(--surface);
        }

        .summary-label {
            font-size: 10px;
            font-weight: 750;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        .summary-value {
            margin-top: 8px;
            font-size: 21px;
            font-weight: 850;
            color: var(--primary);
            overflow-wrap: anywhere;
        }

        /* NOTICES */

        .report-notice {
            padding: 11px 14px;
            background: #fff8e6;
            border: 1px solid #f0d58a;
            border-left: 3px solid #d69e19;
            border-radius: 8px;
            color: #765500;
            font-size: 11px;
            margin-bottom: 12px;
            line-height: 1.6;
        }

        /* TABLE PANEL */

        .report-panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            overflow: hidden;
        }

        .table-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            padding: 14px 16px;
            border-bottom: 1px solid var(--border);
        }

        .table-heading h2 {
            margin: 0;
            font-size: 13px;
            font-weight: 850;
            color: var(--text);
        }

        .table-heading span {
            font-size: 10px;
            color: var(--muted);
        }

        .table-wrap {
            width: 100%;
            overflow: auto;
        }

        .report-table {
            width: 100%;
            min-width: 900px;
            border-collapse: collapse;
            font-size: 11px;
            white-space: nowrap;
        }

        .report-table th {
            padding: 11px 12px;
            background: var(--header);
            border: 1px solid #cbd7e8;
            color: #243f68;
            font-weight: 850;
            text-align: left;
        }

        .report-table td {
            padding: 9px 12px;
            border: 1px solid var(--border);
            color: var(--text);
            vertical-align: middle;
        }

        .report-table tbody tr:nth-child(even) {
            background: #eaf0fa;
        }

        .report-table tbody tr:hover {
            background: var(--hover);
        }

        .report-empty {
            padding: 35px !important;
            text-align: center;
            color: var(--muted) !important;
        }

        /* FOOTER */

        .report-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            padding: 14px 16px;
            border-top: 1px solid var(--border);
            color: var(--muted);
            font-size: 10px;
        }

        .pagination {
            padding: 16px;
        }

        .pagination nav {
            display: flex;
            justify-content: center;
        }

        /* DARK MODE */

        .dark {
            --text: #e2e8f0;
            --muted: #9aabc2;
            --border: #334155;
            --header: #26364e;
            --surface: #172337;
            --soft: #1e2d43;
            --hover: #293c57;

            background: #111c31;
            color: var(--text);
        }

        .dark body {
            background: #111c31;
            color: var(--text);
        }

        .dark .report-title,
        .dark .table-heading h2 {
            color: var(--text);
        }

        .dark .brand-name {
            color: #93c5fd;
        }

        .dark .report-btn {
            background: #24344b;
            color: #e2e8f0;
            border-color: #42536b;
        }

        .dark .report-btn:hover {
            background: #334763;
        }

        .dark .report-btn.primary {
            background: #1e40af;
            color: #fff;
            border-color: #1e40af;
        }

        .dark .report-table th {
            background: #26364e;
            color: #dbeafe;
            border-color: #42536b;
        }

        .dark .report-table td {
            color: #dbe3ef;
            border-color: #334155;
        }

        .dark .report-table tbody tr:nth-child(even) {
            background: #202f49;
        }

        .dark .report-table tbody tr:hover {
            background: #2a4063;
        }

        .dark .report-notice {
            background: #3b3019;
            border-color: #806323;
            color: #f6d98a;
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {
            .summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .clean-report {
                padding: 15px;
            }
        }

        @media (max-width: 550px) {
            .report-title {
                font-size: 19px;
            }

            .summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 8px;
            }

            .summary-card {
                padding: 11px;
            }

            .summary-value {
                font-size: 17px;
            }

            .report-header {
                gap: 12px;
            }

            .report-actions {
                width: 100%;
            }

            .report-btn {
                flex: 1;
            }
        }

        /* PRINT */

        @media print {
            @page {
                size: landscape;
                margin: 8mm;
            }

            body {
                background: #fff !important;
                color: #111827 !important;
            }

            .clean-report {
                padding: 0;
                max-width: none;
            }

            .no-print {
                display: none !important;
            }

            .report-panel,
            .summary-card {
                border: 0;
                background: #fff !important;
            }

            .report-table {
                width: 100%;
                min-width: 0;
                font-size: 8px;
                white-space: normal;
            }

            .report-table th,
            .report-table td {
                padding: 4px;
                color: #111827 !important;
                border: 1px solid #999;
            }

            .report-table th {
                background: #e5e7eb !important;
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            .report-table tbody tr:nth-child(even) {
                background: #f8fafc !important;
            }

            .report-title,
            .brand-name,
            .summary-value {
                color: #111827 !important;
            }
        }
    </style>
</head>

<body>

<div class="clean-report">

    {{-- Report header --}}
    <header class="report-header">

        <div>

            <div class="brand">
                <div class="brand-mark">L</div>

                <div>
                    <div class="brand-name">LEND-AXIS</div>
                    <div class="brand-sub">Management Information System</div>
                </div>
            </div>

            <h1 class="report-title">
                {{ $reportTitle ?? 'Report' }}
            </h1>

            <div class="report-meta">

                <div>
                    Reporting Period:
                    <strong>
                        {{ $filters['from'] ?? 'Any' }}
                        to
                        {{ $filters['to'] ?? 'Any' }}
                    </strong>
                </div>

                <div>
                    Generated:
                    <strong>{{ now()->format('d M Y, H:i') }}</strong>
                </div>

                <div>
                    Records:
                    <strong>{{ number_format($rows?->total() ?? 0) }}</strong>
                </div>

            </div>

        </div>

        <div class="report-actions no-print">

            <a href="{{ route('reports.browser') }}"
               class="report-btn">
                ← Back to Reports
            </a>

            <a href="{{ request()->fullUrlWithQuery(['export' => 1]) }}"
               class="report-btn primary">
                Export CSV
            </a>

            <button type="button"
                    class="report-btn"
                    onclick="window.print()">
                Print Report
            </button>

        </div>

    </header>

    {{-- Summary cards --}}
    @if(!empty($summary))

        <div class="summary-grid">

            @foreach($summary as $label => $value)

                <div class="summary-card">

                    <div class="summary-label">
                        {{ is_string($label) ? ucwords(str_replace('_', ' ', $label)) : 'Summary' }}
                    </div>

                    <div class="summary-value">

                        @if(is_numeric($value))

                            {{ number_format((float) $value, 2) }}

                        @elseif(is_array($value) || is_object($value))

                            {{ json_encode($value) }}

                        @else

                            {{ $value ?? '—' }}

                        @endif

                    </div>

                </div>

            @endforeach

        </div>

    @endif

    {{-- Notices --}}
    @foreach($notices ?? [] as $notice)

        <div class="report-notice">
            {{ $notice }}
        </div>

    @endforeach

    {{-- Results table --}}
    <div class="report-panel">

        <div class="table-heading">

            <h2>Report Results</h2>

            <span>
                Showing {{ number_format($rows?->count() ?? 0) }}
                records on this page
            </span>

        </div>

        <div class="table-wrap">

            <table class="report-table">

                <thead>
                    <tr>
                        <th>#</th>

                        @foreach($columns ?? [] as $field => $label)

                            <th>{{ $label }}</th>

                        @endforeach

                    </tr>
                </thead>

                <tbody>

                    @forelse($rows ?? [] as $index => $row)

                        <tr>

                            <td>
                                {{ $rows->firstItem() + $index }}
                            </td>

                            @foreach($columns ?? [] as $field => $label)

                                @php($value = data_get($row, $field))

                                <td>

                                    @if(is_numeric($value) && preg_match('/amount|balance|principal|income|due|paid/i', $field))

                                        {{ number_format((float) $value, 2) }}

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

                            <td colspan="{{ count($columns ?? []) + 1 }}"
                                class="report-empty">

                                No records found for the selected filters.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        <div class="pagination no-print">

            {{ $rows?->links() }}

        </div>

        <div class="report-footer">

            <div>
                Lend-Axis | Confidential Management Report
            </div>

            <div>
                Generated {{ now()->format('d M Y H:i:s') }}
            </div>

        </div>

    </div>

</div>

<script>
(function () {
    'use strict';

    /*
     * Reuse the existing application dark mode preference.
     * The report is standalone but can match the saved theme.
     */
    try {
        const theme = localStorage.getItem('lendaxis-theme');

        if (theme === 'dark') {
            document.documentElement.classList.add('dark');
        }
    } catch (error) {
        // Continue in light mode if local storage is unavailable.
    }
})();
</script>

</body>
</html>
