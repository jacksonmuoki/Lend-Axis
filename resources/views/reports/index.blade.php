
@extends(request()->boolean('standalone') ? 'layouts.report-standalone' : 'layouts.app')

@section('title', 'Reports')

@section('content')

@php
    $standalone = request()->boolean('standalone');

    /*
    |--------------------------------------------------------------------------
    | Organisation details
    |--------------------------------------------------------------------------
    */

    $organisationRecord = $organisation
        ?? $organization
        ?? $company
        ?? null;

    $printOrganisationName = $companyName
        ?? data_get($organisationRecord, 'name')
        ?? config('app.name', 'Lend-Axis');

    $printOrganisationAddress = $companyAddress
        ?? data_get($organisationRecord, 'address');

    $printOrganisationPhone = $companyPhone
        ?? data_get($organisationRecord, 'phone');

    $printOrganisationEmail = $companyEmail
        ?? data_get($organisationRecord, 'email');

    $printOrganisationWebsite = $companyWebsite
        ?? data_get($organisationRecord, 'website');

    $printOrganisationLogo = $companyLogo
        ?? data_get($organisationRecord, 'logo');

    /*
    |--------------------------------------------------------------------------
    | Report details
    |--------------------------------------------------------------------------
    */

    $currentReportTitle = $reportTitle
        ?? (is_string($selectedReport ?? null)
            ? data_get($reportsMeta ?? [], $selectedReport . '.title')
            : data_get($selectedReport ?? null, 'title'))
        ?? 'Report';

    $printGeneratedAt = now()->format('d M Y, h:i:s A');

    $reportFrom = $filters['from'] ?? null;
    $reportTo = $filters['to'] ?? null;

    if ($reportFrom && $reportTo) {
        $printReportPeriod = $reportFrom . ' to ' . $reportTo;
    } elseif ($reportFrom) {
        $printReportPeriod = 'From ' . $reportFrom;
    } elseif ($reportTo) {
        $printReportPeriod = 'Up to ' . $reportTo;
    } else {
        $printReportPeriod = $periodLabel
            ?? ucwords(str_replace('_', ' ', $filters['period'] ?? 'All time'));
    }

    $recordCount = isset($rows) && method_exists($rows, 'total')
        ? $rows->total()
        : (isset($rows) ? count($rows) : 0);
@endphp

<style>
    /* =========================================================
       LEND-AXIS REPORTS
       Sharp navy theme, compact controls, light/dark mode
    ========================================================= */

    .report-page {
        --rp-primary: #1e3a8a;
        --rp-primary-hover: #172f70;
        --rp-text: #243653;
        --rp-muted: #64748b;
        --rp-border: #d6dfed;
        --rp-header: #e4eaf6;
        --rp-surface: #ffffff;
        --rp-soft: #f3f6fc;
        --rp-hover: #dce7f8;
        --rp-danger: #b91c1c;

        color: var(--rp-text);
        padding: 12px;
        min-width: 0;
        width: 100%;
    }

    .report-page *,
    .report-page *::before,
    .report-page *::after {
        box-sizing: border-box;
    }

    /* =========================================================
       PANELS AND FILTERS
    ========================================================= */

    .report-panel {
        background: var(--rp-surface);
        border: 1px solid var(--rp-border);
        border-radius: 8px;
        padding: 15px 18px;
        margin-bottom: 15px;
        min-width: 0;
        box-shadow: none;
    }

    .report-filters {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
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

    .report-filters input {
        display: block;
        width: 100%;
        height: 38px;
        min-width: 0;
        border: 1px solid var(--rp-border);
        border-radius: 8px;
        padding: 0 12px;
        font-size: 12px;
        font-weight: 500;
        color: var(--rp-text);
        background: var(--rp-surface);
        outline: none;
        box-shadow: none;
    }

    .report-filters input:focus {
        border-color: var(--rp-primary);
        outline: none;
        box-shadow: none;
    }

    .report-filters input::placeholder {
        color: #94a3b8;
    }

    /* =========================================================
       CUSTOM DROPDOWNS
    ========================================================= */

    .report-page .rp-select {
        position: relative;
        width: 100%;
        min-width: 0;
    }

    .report-page .rp-select-native {
        display: none !important;
    }

    .report-page .rp-select-trigger {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 9px;
        width: 100%;
        min-width: 0;
        height: 40px;
        padding: 0 11px;
        border: 1px solid var(--rp-border);
        border-radius: 8px;
        background: var(--rp-surface);
        color: var(--rp-text);
        font-size: 12px;
        font-weight: 550;
        text-align: left;
        cursor: pointer;
        outline: none;
        box-shadow: none;
    }

    .report-page .rp-select-trigger:hover {
        border-color: #9aacc9;
    }

    .report-page .rp-select-trigger:focus,
    .report-page .rp-select.open .rp-select-trigger {
        border-color: var(--rp-primary);
    }

    .report-page .rp-select-value {
        display: block;
        flex: 1;
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .report-page .rp-select-arrow {
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 15px;
        height: 15px;
        color: var(--rp-muted);
        transition: transform .15s ease;
    }

    .report-page .rp-select.open .rp-select-arrow {
        transform: rotate(180deg);
    }

    .report-page .rp-select-menu {
        display: none;
        position: absolute;
        top: calc(100% + 4px);
        left: 0;
        right: 0;
        z-index: 10050;
        max-height: 250px;
        overflow-y: auto;
        overflow-x: hidden;
        padding: 4px;
        border: 1px solid var(--rp-border);
        border-radius: 8px;
        background: var(--rp-surface);
        box-shadow: none;
    }

    .report-page .rp-select.open .rp-select-menu {
        display: block;
    }

    .report-page .rp-select-option {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        width: 100%;
        min-height: 33px;
        padding: 7px 9px;
        border: 0;
        border-radius: 5px;
        background: transparent;
        color: var(--rp-text);
        font-size: 11px;
        font-weight: 550;
        text-align: left;
        cursor: pointer;
    }

    .report-page .rp-select-option:hover,
    .report-page .rp-select-option:focus {
        background: var(--rp-soft);
        color: var(--rp-primary);
    }

    .report-page .rp-select-option.selected {
        background: #eef2ff;
        color: var(--rp-primary);
        font-weight: 750;
    }

    .report-page .rp-select-option[hidden] {
        display: none !important;
    }

    .report-page .rp-select-check {
        display: none;
        flex-shrink: 0;
        color: var(--rp-primary);
        font-size: 12px;
        font-weight: 800;
    }

    .report-page .rp-select-option.selected .rp-select-check {
        display: inline-flex;
    }

    .report-page .rp-select-option-label {
        min-width: 0;
        overflow-wrap: anywhere;
    }

    /* =========================================================
       BUTTONS
    ========================================================= */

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
        min-height: 36px;
        border: 1px solid var(--rp-border);
        border-radius: 8px;
        padding: 7px 12px;
        font-size: 11px;
        font-weight: 750;
        text-decoration: none;
        background: var(--rp-soft);
        color: var(--rp-text);
        cursor: pointer;
        white-space: nowrap;
        box-shadow: none;
        outline: none;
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

    /* =========================================================
       COMBINED REPORT HEADER
       Organisation + report details + actions in one row
    ========================================================= */

    .report-combined-panel {
        padding: 0;
        overflow: visible;
        margin-bottom: 15px;
    }

    .report-combined-header {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(260px, 1.4fr) minmax(0, 1fr);
        align-items: center;
        gap: 12px;
        width: 100%;
        min-height: 112px;
        padding: 14px 16px;
        border-bottom: 1px solid var(--rp-border);
        background: var(--rp-surface);
        border-radius: 8px 8px 0 0;
    }

    .report-organisation {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 10px;
        min-width: 0;
    }

    .organisation-logo {
        display: block;
        flex-shrink: 0;
        max-width: 70px;
        max-height: 58px;
        object-fit: contain;
    }

    .organisation-information {
        min-width: 0;
    }

    .organisation-name {
        margin: 0 0 3px;
        color: var(--rp-text);
        font-size: 12px;
        font-weight: 800;
        line-height: 1.35;
        overflow-wrap: anywhere;
    }

    .organisation-contact {
        color: var(--rp-muted);
        font-size: 9px;
        font-weight: 500;
        line-height: 1.45;
        overflow-wrap: anywhere;
    }

    .organisation-contact div {
        margin: 0;
    }

    .report-centre {
        min-width: 0;
        text-align: center;
        align-self: center;
    }

    .report-centre-title {
        margin: 0;
        color: var(--rp-text);
        font-size: 13px;
        font-weight: 600;
        line-height: 1.4;
    }
    .organisation-name {
    margin: 0;
        color: var(--rp-text);
        font-size: 15px;
        font-weight: 800;
        line-height: 1.4;

    }

    .report-centre-organisation {
        margin-top: 2px;
        color: var(--rp-muted);
        font-size: 10px;
        font-weight: 500;
    }

    .report-centre-meta {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 3px;
        margin-top: 5px;
        color: var(--rp-muted);
        font-size: 9px;
        line-height: 1.4;
    }

    .report-centre-meta strong {
        color: var(--rp-text);
        font-weight: 700;
    }

    .report-header-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        min-width: 0;
    }

    .report-action-dropdown {
        position: relative;
    }

    .report-action-toggle {
        min-width: 112px;
    }

    .report-action-toggle .action-chevron {
        display: inline-flex;
        transition: transform .15s ease;
    }

    .report-action-dropdown.open .action-chevron {
        transform: rotate(180deg);
    }

    .report-action-menu {
        display: none;
        position: absolute;
        top: calc(100% + 6px);
        right: 0;
        z-index: 10060;
        min-width: 155px;
        padding: 5px;
        border: 1px solid var(--rp-border);
        border-radius: 8px;
        background: var(--rp-surface);
    }

    .report-action-dropdown.open .report-action-menu {
        display: block;
    }

    .report-action-menu a,
    .report-action-menu button {
        display: flex;
        align-items: center;
        width: 100%;
        min-height: 34px;
        padding: 8px 10px;
        border: 0;
        border-radius: 5px;
        background: transparent;
        color: var(--rp-text);
        font-size: 11px;
        font-weight: 650;
        text-align: left;
        text-decoration: none;
        cursor: pointer;
    }

    .report-action-menu a:hover,
    .report-action-menu button:hover {
        background: var(--rp-soft);
        color: var(--rp-primary);
    }

    .report-action-menu .action-divider {
        height: 1px;
        margin: 4px 2px;
        background: var(--rp-border);
    }

    /* =========================================================
       REPORT TABLE
    ========================================================= */

    .report-results-content {
        padding: 0 15px 14px;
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
        padding: 10px 12px;
        position: sticky;
        top: 0;
        z-index: 1;
    }

    .report-table td {
        border: 1px solid #d6dfed;
        padding: 8px 12px;
        vertical-align: middle;
        color: var(--rp-text);
    }

    .report-table tbody tr:nth-child(even) {
        background: #eaf0fa;
    }

    .report-table tbody tr:hover {
        background: #dce7f8;
    }

    .report-empty {
        padding: 28px !important;
        text-align: center;
        color: var(--rp-muted) !important;
        font-size: 12px;
    }

    /* =========================================================
       NOTICES AND PAGINATION
    ========================================================= */

    .report-notice {
        padding: 10px 12px;
        background: #fff8e6;
        border: 1px solid #f0d58a;
        border-left: 3px solid #d69e19;
        border-radius: 8px;
        color: #765500;
        font-size: 11px;
        margin: 12px 0;
        line-height: 1.5;
    }

    .report-pagination {
        margin-top: 13px;
    }

    /* =========================================================
       REPORT SHORTCUTS
    ========================================================= */

    .report-title {
        font-size: 15px;
        line-height: 1.4;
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
        border-radius: 8px;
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

    .report-quick a:focus-visible,
    .report-btn:focus-visible,
    .report-page .rp-select-trigger:focus-visible,
    .report-page .rp-select-option:focus-visible {
        outline: 2px solid #1e3a8a;
        outline-offset: 2px;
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

    /* =========================================================
       DARK MODE
    ========================================================= */

    .dark .report-page {
        --rp-text: #e2e8f0;
        --rp-muted: #9aabc2;
        --rp-border: #334155;
        --rp-header: #26364e;
        --rp-surface: #172337;
        --rp-soft: #1e2d43;
        --rp-hover: #293c57;
        color: var(--rp-text);
    }

    .dark .report-filters label,
    .dark .report-title,
    .dark .report-category-title,
    .dark .report-centre-title,
    .organisation-name,
    .dark .report-centre-meta strong,
    .dark .organisation-name {
        color: var(--rp-text);
    }

    .dark .report-filters input {
        background: #1e2d43;
        color: #e2e8f0;
        border-color: #42536b;
    }

    .dark .report-filters input:focus {
        border-color: #60a5fa;
    }

    .dark .report-page .rp-select-trigger {
        background: #1e2d43;
        color: #e2e8f0;
        border-color: #42536b;
    }

    .dark .report-page .rp-select-menu {
        background: #172337;
        border-color: #42536b;
    }

    .dark .report-page .rp-select-option {
        color: #e2e8f0;
    }

    .dark .report-page .rp-select-option:hover,
    .dark .report-page .rp-select-option:focus {
        background: #24364e;
        color: #bfdbfe;
    }

    .dark .report-page .rp-select-option.selected {
        background: #263b61;
        color: #bfdbfe;
    }

    .dark .report-page .rp-select-check {
        color: #93c5fd;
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

    .dark .report-action-menu {
        background: #172337;
        border-color: #42536b;
    }

    .dark .report-action-menu a,
    .dark .report-action-menu button {
        color: #e2e8f0;
    }

    .dark .report-action-menu a:hover,
    .dark .report-action-menu button:hover {
        background: #24364e;
        color: #bfdbfe;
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
        background: #202f49;
    }

    .dark .report-table tbody tr:hover {
        background: #2a4063;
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

    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media (max-width: 1000px) {
        .report-filters {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .report-combined-header {
            grid-template-columns: minmax(0, 1fr) minmax(220px, 1.2fr) minmax(0, 1fr);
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

        .report-combined-panel {
            padding: 0;
        }

        .report-combined-header {
            grid-template-columns: 1fr;
            gap: 12px;
            padding: 13px;
        }

        .report-organisation {
            justify-content: center;
            text-align: left;
        }

        .report-centre {
            grid-row: 1;
        }

        .report-header-actions {
            justify-content: center;
        }

        .report-results-content {
            padding: 0 10px 12px;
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

        .report-page .rp-select-menu {
            max-height: 220px;
        }
    }

    @media (max-width: 420px) {
        .report-filters {
            grid-template-columns: minmax(0, 1fr);
        }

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
    }

    /* =========================================================
       STANDALONE AND PRINT
    ========================================================= */

    .report-page.standalone {
        padding: 0;
        width: 100%;
    }

    .report-page.standalone .report-combined-panel {
        margin-bottom: 0;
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
            padding: 0 !important;
            color: #111827 !important;
        }

        .no-print,
        .report-filters,
        .report-action-dropdown {
            display: none !important;
        }

        .report-combined-panel {
            border: 0 !important;
            border-radius: 0 !important;
            background: #fff !important;
        }

        .report-combined-header {
            min-height: 85px;
            padding: 5px 0 10px;
            border: 0 !important;
            border-bottom: 1px solid #aaa !important;
            border-radius: 0 !important;
            background: #fff !important;
        }

        .report-centre-title,
        .organisation-name,
        .organisation-name,
        .report-centre-meta strong {
            color: #111827 !important;
        }

        .organisation-contact,
        .report-centre-organisation,
        .report-centre-meta {
            color: #444 !important;
        }

        .report-results-content {
            padding: 10px 0 0;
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

        table {
            page-break-inside: auto;
        }

        tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }

        thead {
            display: table-header-group;
        }

        tfoot {
            display: table-footer-group;
        }
    }
</style>

<div class="report-page {{ $standalone ? 'standalone' : '' }}">

    {{-- =====================================================
         REPORT BUILDER
    ====================================================== --}}

    @unless($standalone)

        <form method="GET"
              action="{{ route('reports.browser') }}"
              target="_blank"
              rel="noopener"
              class="report-panel no-print">

            <input type="hidden" name="standalone" value="1">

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

        {{-- REPORT SHORTCUTS --}}

        @if(!$selectedReport)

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

                            <a target="_blank"
                               rel="noopener"
                               href="{{ route('reports.browser', array_merge(
                                   request()->only([
                                       'period',
                                       'from',
                                       'to',
                                       'region_id',
                                       'area_id',
                                       'branch_id',
                                       'q',
                                       'status'
                                   ]),
                                   [
                                       'report' => $item['key'],
                                       'major' => $category,
                                       'standalone' => 1
                                   ]
                               )) }}">

                                <strong>{{ $item['title'] }}</strong>
                                <small>{{ $item['description'] }}</small>

                            </a>

                        @endforeach

                    </div>

                @endforeach

            </div>

        @endif

    @endunless

    {{-- =====================================================
         COMBINED REPORT HEADER AND TABLE
         All report output is inside this single panel.
    ====================================================== --}}

    @if($selectedReport && $rows)

        <section class="report-panel report-combined-panel">

            {{-- Single combined header --}}
            <header class="report-combined-header">

                {{-- Organisation information --}}
                <div class="report-organisation">

                    @if($printOrganisationLogo)
                        <img
                            src="{{ preg_match('/^(https?:\/\/|data:)/i', $printOrganisationLogo) ? $printOrganisationLogo : asset($printOrganisationLogo) }}"
                            alt="{{ $printOrganisationName }} Logo"
                            class="organisation-logo"
                        >
                    @endif

                    <div class="organisation-information">
                        <div class="organisation-contact">

                            @if($printOrganisationAddress)
                                <div>{{ $printOrganisationAddress }}</div>
                            @endif

                            @if($printOrganisationPhone)
                                <div>Tel: {{ $printOrganisationPhone }}</div>
                            @endif

                            @if($printOrganisationEmail)
                                <div>{{ $printOrganisationEmail }}</div>
                            @endif

                            @if($printOrganisationWebsite)
                                <div>{{ $printOrganisationWebsite }}</div>
                            @endif

                        </div>
                    </div>
                </div>

                {{-- Centred report information --}}
                <div class="report-centre">
                    <h2 class="organisation-name"> {{ $printOrganisationName }}
</h2>

                    <h2 class="report-centre-title">
                        {{ $currentReportTitle }}
                    </h2>

                    

                    <div class="report-centre-meta">

                        <div>
                            <strong>Period:</strong>
                            {{ $printReportPeriod }}
                        </div>


                        <div>
                            Generated on: {{ $printGeneratedAt }}
                        </div>

                    </div>
                </div>

                {{-- One toggle button for report actions --}}
                <div class="report-header-actions no-print">

                    <div class="report-action-dropdown">

                        <button type="button"
                                class="report-btn primary report-action-toggle"
                                aria-haspopup="true"
                                aria-expanded="false">

                            Report Actions

                            <svg class="action-chevron"
                                 width="13"
                                 height="13"
                                 viewBox="0 0 20 20"
                                 fill="none"
                                 aria-hidden="true">
                                <path d="M5 7.5L10 12.5L15 7.5"
                                      stroke="currentColor"
                                      stroke-width="1.8"
                                      stroke-linecap="round"
                                      stroke-linejoin="round"/>
                            </svg>

                        </button>

                        <div class="report-action-menu">

                            <a href="{{ request()->fullUrlWithQuery(['export' => 1]) }}">
                                Export CSV
                            </a>

                            <div class="action-divider"></div>

                            <button type="button"
                                    class="report-print-action">
                                Print Report
                            </button>

                        </div>

                    </div>

                </div>

            </header>

            {{-- Notices and table remain joined to the header --}}
            <div class="report-results-content">

                @foreach($notices as $notice)
                    <div class="report-notice">
                        {{ $notice }}
                    </div>
                @endforeach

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

                <div class="report-pagination no-print">
                    {{ $rows->appends(request()->query())->links() }}
                </div>

            </div>

        </section>

    @elseif($standalone)

        <div class="report-panel">
            <h2 class="report-title">Report unavailable</h2>

            <div class="report-sub">
                No report was selected or the requested report could not be loaded.
                Close this tab and select a report from the Reports page.
            </div>
        </div>

    @endif

</div>

<script>
(() => {
    'use strict';

    const page = document.querySelector('.report-page');

    if (!page) return;

    const selectWrappers = new Map();

    function closeAllDropdowns(except = null) {
        page.querySelectorAll('.rp-select.open').forEach(wrapper => {
            if (wrapper !== except) {
                wrapper.classList.remove('open');

                const trigger = wrapper.querySelector('.rp-select-trigger');

                if (trigger) {
                    trigger.setAttribute('aria-expanded', 'false');
                }
            }
        });
    }

    function refreshDropdown(select) {
        const wrapper = selectWrappers.get(select);

        if (!wrapper) return;

        const trigger = wrapper.querySelector('.rp-select-trigger');
        const valueLabel = wrapper.querySelector('.rp-select-value');
        const menu = wrapper.querySelector('.rp-select-menu');

        const selectedOption = select.options[select.selectedIndex];

        valueLabel.textContent = selectedOption
            ? selectedOption.textContent.trim()
            : '';

        trigger.title = valueLabel.textContent;

        [...menu.children].forEach(button => {
            const option = select.options[button.dataset.index];

            if (!option) return;

            button.hidden = option.hidden || option.disabled;

            button.classList.toggle(
                'selected',
                option.value === select.value
            );

            button.setAttribute(
                'aria-selected',
                option.value === select.value ? 'true' : 'false'
            );
        });
    }

    function initializeDropdown(select) {
        if (selectWrappers.has(select)) return;

        select.classList.add('rp-select-native');

        const wrapper = document.createElement('div');
        wrapper.className = 'rp-select';

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'rp-select-trigger';
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');

        const valueLabel = document.createElement('span');
        valueLabel.className = 'rp-select-value';

        const arrow = document.createElement('span');
        arrow.className = 'rp-select-arrow';

        arrow.innerHTML = `
            <svg width="14" height="14" viewBox="0 0 20 20"
                 fill="none" aria-hidden="true">
                <path d="M5 7.5L10 12.5L15 7.5"
                      stroke="currentColor"
                      stroke-width="1.7"
                      stroke-linecap="round"
                      stroke-linejoin="round"/>
            </svg>
        `;

        trigger.append(valueLabel, arrow);

        const menu = document.createElement('div');
        menu.className = 'rp-select-menu';
        menu.setAttribute('role', 'listbox');

        [...select.options].forEach((option, index) => {
            const button = document.createElement('button');

            button.type = 'button';
            button.className = 'rp-select-option';
            button.dataset.index = String(index);
            button.setAttribute('role', 'option');

            const label = document.createElement('span');
            label.className = 'rp-select-option-label';
            label.textContent = option.textContent.trim();

            const check = document.createElement('span');
            check.className = 'rp-select-check';
            check.textContent = '✓';
            check.setAttribute('aria-hidden', 'true');

            button.append(label, check);

            button.addEventListener('click', () => {
                if (option.disabled || option.hidden) return;

                select.selectedIndex = index;

                select.dispatchEvent(
                    new Event('change', { bubbles: true })
                );

                refreshDropdown(select);

                wrapper.classList.remove('open');
                trigger.setAttribute('aria-expanded', 'false');
                trigger.focus();
            });

            menu.appendChild(button);
        });

        trigger.addEventListener('click', () => {
            const isOpen = wrapper.classList.contains('open');

            closeAllDropdowns(wrapper);

            wrapper.classList.toggle('open', !isOpen);

            trigger.setAttribute(
                'aria-expanded',
                isOpen ? 'false' : 'true'
            );
        });

        trigger.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                wrapper.classList.remove('open');
                trigger.setAttribute('aria-expanded', 'false');
            }

            if (event.key === 'ArrowDown') {
                event.preventDefault();

                wrapper.classList.add('open');
                trigger.setAttribute('aria-expanded', 'true');

                const firstVisible = [...menu.children].find(
                    button => !button.hidden
                );

                firstVisible?.focus();
            }
        });

        menu.addEventListener('keydown', event => {
            const visibleOptions = [...menu.children].filter(
                button => !button.hidden
            );

            const currentIndex = visibleOptions.indexOf(
                document.activeElement
            );

            if (event.key === 'Escape') {
                wrapper.classList.remove('open');
                trigger.setAttribute('aria-expanded', 'false');
                trigger.focus();
                return;
            }

            if (event.key === 'ArrowDown') {
                event.preventDefault();

                visibleOptions[
                    Math.min(currentIndex + 1, visibleOptions.length - 1)
                ]?.focus();
            }

            if (event.key === 'ArrowUp') {
                event.preventDefault();

                visibleOptions[
                    Math.max(currentIndex - 1, 0)
                ]?.focus();
            }
        });

        wrapper.append(trigger, menu);

        select.insertAdjacentElement('afterend', wrapper);

        selectWrappers.set(select, wrapper);

        select.addEventListener('change', () => {
            refreshDropdown(select);
        });

        refreshDropdown(select);
    }

    page.querySelectorAll('select').forEach(initializeDropdown);

    document.addEventListener('click', event => {
        if (!page.contains(event.target)) {
            closeAllDropdowns();
            closeReportActions();
            return;
        }

        if (!event.target.closest('.rp-select')) {
            closeAllDropdowns();
        }

        if (!event.target.closest('.report-action-dropdown')) {
            closeReportActions();
        }
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            closeAllDropdowns();
            closeReportActions();
        }
    });

    function filterOptions(select, predicate) {
        if (!select) return;

        [...select.options].forEach((option, index) => {
            if (index === 0) return;

            option.hidden = !predicate(option);
        });

        refreshDropdown(select);
    }

    /* REPORT CATEGORY -> REPORT */

    const major = document.getElementById('major');
    const report = document.getElementById('report');

    major?.addEventListener('change', () => {
        filterOptions(report, option => {
            return !major.value ||
                option.dataset.major === major.value;
        });

        report.value = '';

        refreshDropdown(report);
    });

    /* REGION -> AREA */

    const region = document.getElementById('region_id');
    const area = document.getElementById('area_id');
    const branch = document.getElementById('branch_id');

    region?.addEventListener('change', () => {
        filterOptions(area, option => {
            return !region.value ||
                option.dataset.region === region.value;
        });

        area.value = '';

        area.dispatchEvent(
            new Event('change', { bubbles: true })
        );

        refreshDropdown(area);
    });

    /* AREA -> BRANCH */

    area?.addEventListener('change', () => {
        filterOptions(branch, option => {
            return !area.value ||
                option.dataset.area === area.value;
        });

        branch.value = '';

        refreshDropdown(branch);
    });

    /* PRESERVE SELECTED HIERARCHY ON PAGE LOAD */

    const selectedRegion = region?.value;
    const selectedArea = area?.value;

    if (selectedRegion) {
        filterOptions(area, option => {
            return option.dataset.region === selectedRegion;
        });
    }

    if (selectedArea) {
        filterOptions(branch, option => {
            return option.dataset.area === selectedArea;
        });
    }

    /* CUSTOM DATE VISIBILITY */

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

                period.dispatchEvent(
                    new Event('change', { bubbles: true })
                );
            }

            updateCustomDateVisibility();
        });
    });

    updateCustomDateVisibility();

    /* REPORT ACTIONS TOGGLE */

    const actionDropdown = page.querySelector('.report-action-dropdown');
    const actionToggle = page.querySelector('.report-action-toggle');
    const printAction = page.querySelector('.report-print-action');

    function closeReportActions() {
        if (!actionDropdown || !actionToggle) return;

        actionDropdown.classList.remove('open');
        actionToggle.setAttribute('aria-expanded', 'false');
    }

    actionToggle?.addEventListener('click', event => {
        event.stopPropagation();

        const isOpen = actionDropdown.classList.contains('open');

        closeReportActions();

        if (!isOpen) {
            actionDropdown.classList.add('open');
            actionToggle.setAttribute('aria-expanded', 'true');
        }
    });

    printAction?.addEventListener('click', () => {
        closeReportActions();
        window.print();
    });

})();
</script>

@endsection
