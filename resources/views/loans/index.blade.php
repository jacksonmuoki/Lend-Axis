
@extends('layouts.app')

@section('title', 'Loans Portfolio')

@section('content')

@php
    $money = fn ($value) => 'KES ' . number_format((float) ($value ?? 0), 2);

    $statusStyles = [
        'active' => 'active',
        'completed' => 'completed',
        'overdue' => 'overdue',
        'written_off' => 'written-off',
        'closed' => 'closed',
    ];

    $selectedBranch = $branches->first(
        fn ($branch) => (string) $branch->id === (string) request('branch_id')
    );
@endphp

<style>
    /* =========================================================
       LENDAXIS LOANS PORTFOLIO
       Sharp navy interface
    ========================================================= */

    .loans-page {
        --loan-navy: #1e3a8a;
        --loan-navy-dark: #172f70;
        --loan-navy-soft: #eff4ff;
        --loan-text: #172033;
        --loan-muted: #64748b;
        --loan-border: #dbe2ea;
        --loan-surface: #ffffff;
        --loan-subtle: #f8fafc;
        --loan-radius: 8px;
        color: var(--loan-text);
    }

    .loans-page,
    .loans-page * {
        box-sizing: border-box;
    }

    .loans-page .loan-card {
        min-width: 0;
        background: var(--loan-surface);
        border: 1px solid var(--loan-border);
        border-radius: var(--loan-radius);
        box-shadow: none !important;
    }

    .loans-page .loan-heading {
        color: var(--loan-text);
        font-size: 24px;
        line-height: 1.3;
        font-weight: 800;
        letter-spacing: -.65px;
    }

    .loans-page .loan-eyebrow {
        color: var(--loan-navy);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .11em;
        text-transform: uppercase;
    }

    .loans-page .loan-subtitle {
        color: var(--loan-muted);
        font-size: 13px;
        line-height: 1.6;
    }

    .loans-page .loan-section-title {
        color: var(--loan-text);
        font-size: 15px;
        font-weight: 800;
        letter-spacing: -.2px;
    }

    .loans-page .loan-muted {
        color: var(--loan-muted);
    }

    /* Buttons */

    .loans-page .loan-btn {
        display: inline-flex;
        min-height: 38px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 0 13px;
        border: 1px solid var(--loan-border);
        border-radius: var(--loan-radius);
        background: var(--loan-surface);
        color: #334155;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        box-shadow: none !important;
        transition: background-color .15s ease, border-color .15s ease, color .15s ease;
    }

    .loans-page .loan-btn:hover {
        background: var(--loan-subtle);
        border-color: #aab7c8;
        color: var(--loan-navy);
    }

    .loans-page .loan-btn-primary {
        background: var(--loan-navy);
        border-color: var(--loan-navy);
        color: #fff;
    }

    .loans-page .loan-btn-primary:hover {
        background: var(--loan-navy-dark);
        border-color: var(--loan-navy-dark);
        color: #fff;
    }

    /* Filters */

    .loans-page .loan-filter-label {
        display: block;
        margin-bottom: 6px;
        color: #475569;
        font-size: 11px;
        font-weight: 800;
    }

    .loans-page .loan-input {
        display: block;
        width: 100%;
        min-width: 0;
        height: 38px;
        padding: 0 11px;
        border: 1px solid #cbd5e1;
        border-radius: var(--loan-radius);
        background: #fff;
        color: #334155;
        font-size: 12px;
        font-weight: 500;
        box-shadow: none !important;
        outline: none;
        transition: border-color .15s ease, background-color .15s ease;
    }

    .loans-page .loan-input::placeholder {
        color: #94a3b8;
        font-weight: 400;
    }

    .loans-page .loan-input:hover {
        border-color: #94a3b8;
    }

    .loans-page .loan-input:focus,
    .loans-page .loan-input:focus-visible {
        border: 1px solid var(--loan-navy) !important;
        outline: none !important;
        box-shadow: none !important;
        --tw-ring-shadow: 0 0 #0000 !important;
        --tw-ring-offset-shadow: 0 0 #0000 !important;
    }

    .loans-page .loan-search-wrap {
        position: relative;
    }

    .loans-page .loan-search-wrap .loan-input {
        padding-left: 36px;
    }

    .loans-page .loan-search-icon {
        position: absolute;
        top: 50%;
        left: 11px;
        width: 14px;
        height: 14px;
        transform: translateY(-50%);
        color: #94a3b8;
        pointer-events: none;
    }

    /* Custom dropdowns */

    .loans-page .loan-select {
        position: relative;
        width: 100%;
    }

    .loans-page .loan-select-trigger {
        display: flex;
        width: 100%;
        height: 38px;
        min-height: 38px;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 0 11px;
        border: 1px solid #cbd5e1;
        border-radius: var(--loan-radius);
        background: #fff;
        color: #334155;
        font-size: 12px;
        font-weight: 600;
        line-height: normal;
        text-align: left;
        cursor: pointer;
        outline: none;
        box-shadow: none !important;
        transition: border-color .15s ease, background-color .15s ease;
    }

    .loans-page .loan-select-trigger:hover {
        border-color: #94a3b8;
    }

    .loans-page .loan-select-trigger:focus,
    .loans-page .loan-select-trigger:focus-visible,
    .loans-page .loan-select.open .loan-select-trigger {
        border: 1px solid var(--loan-navy) !important;
        outline: none !important;
        box-shadow: none !important;
    }

    .loans-page .loan-select-label {
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .loans-page .loan-select-arrow {
        flex-shrink: 0;
        color: #64748b;
        transition: transform .15s ease;
    }

    .loans-page .loan-select.open .loan-select-arrow {
        transform: rotate(180deg);
        color: var(--loan-navy);
    }

    .loans-page .loan-select-menu {
        position: absolute;
        z-index: 60;
        top: calc(100% + 5px);
        left: 0;
        width: 100%;
        max-height: 235px;
        overflow-y: auto;
        padding: 5px;
        border: 1px solid var(--loan-navy);
        border-radius: 7px;
        background: #fff;
        box-shadow: none !important;
    }

    .loans-page .loan-select-menu[hidden] {
        display: none !important;
    }

    .loans-page .loan-select-option {
        display: flex;
        width: 100%;
        min-height: 34px;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 7px 9px;
        border: 1px solid transparent;
        border-radius: 5px;
        background: #fff;
        color: #475569;
        font-size: 12px;
        font-weight: 500;
        line-height: 1.4;
        text-align: left;
        cursor: pointer;
        outline: none;
        box-shadow: none !important;
        transition: background-color .12s ease, color .12s ease;
    }

    .loans-page .loan-select-option:hover,
    .loans-page .loan-select-option:focus-visible,
    .loans-page .loan-select-option.selected {
        background: #eff4ff;
        color: var(--loan-navy);
        outline: none;
    }

    .loans-page .loan-select-option.selected {
        font-weight: 800;
    }

    .loans-page .loan-option-check {
        display: none;
        flex-shrink: 0;
        color: var(--loan-navy);
    }

    .loans-page .loan-select-option.selected .loan-option-check {
        display: block;
    }

    /* KPI cards */

    .loans-page .loan-kpi {
        padding: 17px;
        transition: border-color .15s ease;
    }

    .loans-page .loan-kpi:hover {
        border-color: #aebdd4;
    }

    .loans-page .loan-kpi-label {
        color: var(--loan-muted);
        font-size: 12px;
        font-weight: 700;
    }

    .loans-page .loan-kpi-value {
        margin-top: 14px;
        color: var(--loan-text);
        font-size: 25px;
        line-height: 1.25;
        font-weight: 800;
        letter-spacing: -.7px;
        overflow-wrap: anywhere;
    }

    .loans-page .loan-kpi-description {
        margin-top: 5px;
        color: var(--loan-muted);
        font-size: 11px;
        line-height: 1.5;
    }

    .loans-page .loan-kpi-icon {
        display: flex;
        width: 35px;
        height: 35px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border: 1px solid #dce6f7;
        border-radius: 7px;
        background: #eff4ff;
        color: var(--loan-navy);
    }

    .loans-page .loan-kpi-icon.green {
        background: #ecfdf5;
        border-color: #cceedd;
        color: #047857;
    }

    .loans-page .loan-kpi-icon.indigo {
        background: #eef2ff;
        border-color: #dce2ff;
        color: #4338ca;
    }

    .loans-page .loan-kpi-icon.amber {
        background: #fffbeb;
        border-color: #f8e7b5;
        color: #b45309;
    }

    /* Secondary statistics */

    .loans-page .loan-mini-stat {
        padding: 14px 16px;
    }

    .loans-page .loan-mini-label {
        color: var(--loan-muted);
        font-size: 11px;
        font-weight: 700;
    }

    .loans-page .loan-mini-value {
        margin-top: 7px;
        color: var(--loan-text);
        font-size: 17px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    /* =========================================================
       LOANS REGISTER TABLE
       Each customer and loan field has its own column.
    ========================================================= */

    .loans-page .loan-table-wrap {
        width: 100%;
        overflow-x: auto;
        scrollbar-width: thin;
        scrollbar-color: #b8c7dc #f1f5fb;
    }

    .loans-page .loan-table {
        width: 100%;
        min-width: 2200px;
        border-collapse: separate;
        border-spacing: 0;
        table-layout: auto;
        text-align: left;
    }

    .loans-page .loan-table thead th {
        padding: 12px 13px;
        background: #e4eaf6;
        border-top: 1px solid #cbd5e8;
        border-bottom: 1px solid #c3cee3;
        color: #1e3a8a;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .055em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .loans-page .loan-table tbody tr {
        background: #f3f6fc;
        transition: background-color .12s ease;
    }

    .loans-page .loan-table tbody tr:nth-child(even) {
        background: #eaf0fa;
    }

    .loans-page .loan-table tbody tr:hover {
        background: #dce7f8;
    }

    .loans-page .loan-table tbody td {
        padding: 12px 13px;
        border-bottom: 1px solid #d6dfed;
        color: #243653;
        font-size: 11px;
        font-weight: 500;
        vertical-align: middle;
        white-space: nowrap;
    }

    .loans-page .loan-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .loans-page .loan-number {
        color: var(--loan-navy);
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
    }

    .loans-page .loan-number:hover {
        color: var(--loan-navy-dark);
        text-decoration: underline;
    }

    .loans-page .loan-customer-name {
        color: #243653;
        font-size: 11px;
        font-weight: 700;
    }

    .loans-page .loan-table-value {
        color: #243653;
        font-size: 11px;
        font-weight: 600;
    }

    .loans-page .loan-table-muted {
        color: #64748b;
        font-size: 11px;
    }

    .loans-page .loan-money {
        font-variant-numeric: tabular-nums;
        font-weight: 700;
    }

    .loans-page .loan-money.outstanding {
        color: #172f70;
        font-weight: 800;
    }

    .loans-page .loan-money.collected {
        color: #047857;
        font-weight: 800;
    }

    .loans-page .loan-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 4px 8px;
        border: 1px solid transparent;
        border-radius: 5px;
        font-size: 10px;
        font-weight: 800;
        line-height: 1.4;
        text-transform: capitalize;
        white-space: nowrap;
    }

    .loans-page .loan-status.active {
        background: #ecfdf5;
        border-color: #bbf7d0;
        color: #047857;
    }

    .loans-page .loan-status.completed {
        background: #eff6ff;
        border-color: #bfdbfe;
        color: #1d4ed8;
    }

    .loans-page .loan-status.overdue {
        background: #fffbeb;
        border-color: #fde68a;
        color: #b45309;
    }

    .loans-page .loan-status.written-off {
        background: #fff1f2;
        border-color: #fecdd3;
        color: #be123c;
    }

    .loans-page .loan-status.closed {
        background: #f1f5f9;
        border-color: #e2e8f0;
        color: #475569;
    }

    .loans-page .loan-view-btn {
        display: inline-flex;
        min-height: 30px;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 0 9px;
        border: 1px solid #cbd5e1;
        border-radius: 5px;
        background: #fff;
        color: var(--loan-navy);
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
        transition: background-color .12s ease, border-color .12s ease;
    }

    .loans-page .loan-view-btn:hover {
        background: #eff4ff;
        border-color: #a9bad8;
    }

    /* Empty state */

    .loans-page .loan-empty-icon {
        display: flex;
        width: 48px;
        height: 48px;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        border: 1px solid #dbe4f0;
        border-radius: 8px;
        background: #f1f5fb;
        color: var(--loan-navy);
    }

    /* Pagination */

    .loans-page nav[role="navigation"] {
        font-size: 12px;
    }

    .loans-page nav[role="navigation"] a,
    .loans-page nav[role="navigation"] span {
        box-shadow: none !important;
    }

    /* =========================================================
       DARK MODE
    ========================================================= */

    .dark .loans-page {
        --loan-text: #e2e8f0;
        --loan-muted: #94a3b8;
        --loan-border: #334155;
        --loan-surface: #172033;
        --loan-subtle: #202c40;
        color: var(--loan-text);
    }

    .dark .loans-page .loan-eyebrow {
        color: #93b4f5;
    }

    .dark .loans-page .loan-btn {
        background: #1e293b;
        border-color: #475569;
        color: #cbd5e1;
    }

    .dark .loans-page .loan-btn:hover {
        background: #26354b;
        border-color: #64748b;
        color: #fff;
    }

    .dark .loans-page .loan-btn-primary {
        background: #1e3a8a;
        border-color: #3659a5;
        color: #fff;
    }

    .dark .loans-page .loan-btn-primary:hover {
        background: #25499e;
    }

    .dark .loans-page .loan-kpi-icon {
        background: #243552;
        border-color: #344b70;
        color: #a9c5ff;
    }

    .dark .loans-page .loan-kpi-icon.green {
        background: #153b32;
        border-color: #245b49;
        color: #6ee7b7;
    }

    .dark .loans-page .loan-kpi-icon.indigo {
        background: #292c55;
        border-color: #41477b;
        color: #c7d2fe;
    }

    .dark .loans-page .loan-kpi-icon.amber {
        background: #45351e;
        border-color: #6b4b24;
        color: #fcd34d;
    }

    .dark .loans-page .loan-filter-label {
        color: #cbd5e1;
    }

    .dark .loans-page .loan-input,
    .dark .loans-page .loan-select-trigger {
        background: #111c2e;
        border-color: #475569;
        color: #e2e8f0;
    }

    .dark .loans-page .loan-input::placeholder {
        color: #64748b;
    }

    .dark .loans-page .loan-input:focus,
    .dark .loans-page .loan-input:focus-visible,
    .dark .loans-page .loan-select-trigger:focus,
    .dark .loans-page .loan-select-trigger:focus-visible,
    .dark .loans-page .loan-select.open .loan-select-trigger {
        border-color: #8eaff0 !important;
    }

    .dark .loans-page .loan-select-menu {
        background: #172033;
        border-color: #8eaff0;
    }

    .dark .loans-page .loan-select-option {
        background: #172033;
        color: #cbd5e1;
    }

    .dark .loans-page .loan-select-option:hover,
    .dark .loans-page .loan-select-option:focus-visible,
    .dark .loans-page .loan-select-option.selected {
        background: #263a5b;
        color: #bfdbfe;
    }

    .dark .loans-page .loan-option-check {
        color: #bfdbfe;
    }

    .dark .loans-page .loan-table-wrap {
        scrollbar-color: #475569 #172033;
    }

    .dark .loans-page .loan-table thead th {
        background: #172b50;
        border-color: #334155;
        color: #dbe5f4;
    }

    .dark .loans-page .loan-table tbody tr {
        background: #1b2940;
    }

    .dark .loans-page .loan-table tbody tr:nth-child(even) {
        background: #202f49;
    }

    .dark .loans-page .loan-table tbody tr:hover {
        background: #2a4063;
    }

    .dark .loans-page .loan-table tbody td {
        border-color: #34445e;
        color: #dbe5f4;
    }

    .dark .loans-page .loan-customer-name,
    .dark .loans-page .loan-table-value {
        color: #e2e8f0;
    }

    .dark .loans-page .loan-table-muted {
        color: #94a3b8;
    }

    .dark .loans-page .loan-number {
        color: #93b4f5;
    }

    .dark .loans-page .loan-money.outstanding {
        color: #bfdbfe;
    }

    .dark .loans-page .loan-money.collected {
        color: #6ee7b7;
    }

    .dark .loans-page .loan-status.active {
        background: #153b32;
        border-color: #245b49;
        color: #6ee7b7;
    }

    .dark .loans-page .loan-status.completed {
        background: #1e3556;
        border-color: #34547e;
        color: #93c5fd;
    }

    .dark .loans-page .loan-status.overdue {
        background: #45351e;
        border-color: #6b4b24;
        color: #fcd34d;
    }

    .dark .loans-page .loan-status.written-off {
        background: #482632;
        border-color: #713448;
        color: #fda4af;
    }

    .dark .loans-page .loan-status.closed {
        background: #29364a;
        border-color: #475569;
        color: #cbd5e1;
    }

    .dark .loans-page .loan-view-btn {
        background: #1e293b;
        border-color: #475569;
        color: #a9c5ff;
    }

    .dark .loans-page .loan-view-btn:hover {
        background: #263a5b;
        border-color: #64748b;
    }

    .dark .loans-page .loan-empty-icon {
        background: #202d43;
        border-color: #334155;
        color: #93b4f5;
    }

    @media (max-width: 640px) {
        .loans-page .loan-heading {
            font-size: 21px;
        }

        .loans-page .loan-kpi {
            padding: 14px;
        }

        .loans-page .loan-kpi-value {
            font-size: 21px;
        }

        .loans-page .loan-select-menu {
            max-height: 200px;
        }
    }
</style>

<div class="loans-page space-y-5">

    {{-- PAGE HEADER --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div class="min-w-0">
            <p class="loan-eyebrow">Lending management</p>

            <h1 class="loan-heading mt-1">
                Loans Portfolio
            </h1>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('disbursements.index') }}" class="loan-btn">
                <i data-lucide="wallet" class="h-4 w-4"></i>
                Disbursements
            </a>

            <a href="{{ route('approvals.index') }}" class="loan-btn loan-btn-primary">
                <i data-lucide="clipboard-check" class="h-4 w-4"></i>
                Loan Approvals
            </a>
        </div>
    </div>

    {{-- LOANS REGISTER --}}
    <div class="loan-card overflow-hidden">

        {{-- REGISTER HEADER AND FILTERS --}}
        <div class="border-b border-slate-200 p-4 sm:p-5 dark:border-slate-700">

            <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                <div>
                    <h2 class="loan-section-title">Loan accounts</h2>
                    <p class="loan-subtitle mt-1">
                        Search and review individual loan accounts.
                    </p>
                </div>

                <span class="loan-muted text-xs font-bold">
                    {{ $loans->total() }} records
                </span>
            </div>

            <form method="GET"
                  action="{{ route('loans.index') }}"
                  class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-6">

                {{-- SEARCH --}}
                <div class="sm:col-span-2 xl:col-span-2">
                    <label class="loan-filter-label">
                        Search loans
                    </label>

                    <div class="loan-search-wrap">
                        <i data-lucide="search" class="loan-search-icon"></i>

                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Loan number, customer, phone, ID..."
                            class="loan-input"
                        >
                    </div>
                </div>

                {{-- STATUS --}}
                <div>
                    <label class="loan-filter-label">
                        Status
                    </label>

                    <div class="loan-select" data-custom-select>
                        <input type="hidden"
                               name="status"
                               value="{{ request('status') }}">

                        <button type="button"
                                class="loan-select-trigger"
                                aria-haspopup="listbox"
                                aria-expanded="false">
                            <span class="loan-select-label">
                                @switch(request('status'))
                                    @case('active') Active @break
                                    @case('completed') Completed @break
                                    @case('written_off') Written off @break
                                    @case('closed') Closed @break
                                    @default All statuses
                                @endswitch
                            </span>

                            <i data-lucide="chevron-down" class="loan-select-arrow h-4 w-4"></i>
                        </button>

                        <div class="loan-select-menu" role="listbox" hidden>
                            @foreach([
                                '' => 'All statuses',
                                'active' => 'Active',
                                'completed' => 'Completed',
                                'written_off' => 'Written off',
                                'closed' => 'Closed',
                            ] as $value => $label)
                                <button type="button"
                                        class="loan-select-option {{ (string) request('status') === (string) $value ? 'selected' : '' }}"
                                        data-value="{{ $value }}"
                                        role="option"
                                        aria-selected="{{ (string) request('status') === (string) $value ? 'true' : 'false' }}">
                                    <span>{{ $label }}</span>
                                    <i data-lucide="check" class="loan-option-check h-4 w-4"></i>
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- BRANCH --}}
                <div>
                    <label class="loan-filter-label">
                        Branch
                    </label>

                    <div class="loan-select" data-custom-select>
                        <input type="hidden"
                               name="branch_id"
                               value="{{ request('branch_id') }}">

                        <button type="button"
                                class="loan-select-trigger"
                                aria-haspopup="listbox"
                                aria-expanded="false">
                            <span class="loan-select-label">
                                {{ $selectedBranch?->name ?? 'All branches' }}
                            </span>

                            <i data-lucide="chevron-down" class="loan-select-arrow h-4 w-4"></i>
                        </button>

                        <div class="loan-select-menu" role="listbox" hidden>
                            <button type="button"
                                    class="loan-select-option {{ !request('branch_id') ? 'selected' : '' }}"
                                    data-value=""
                                    role="option"
                                    aria-selected="{{ !request('branch_id') ? 'true' : 'false' }}">
                                <span>All branches</span>
                                <i data-lucide="check" class="loan-option-check h-4 w-4"></i>
                            </button>

                            @foreach($branches as $branch)
                                <button type="button"
                                        class="loan-select-option {{ (string) request('branch_id') === (string) $branch->id ? 'selected' : '' }}"
                                        data-value="{{ $branch->id }}"
                                        role="option"
                                        aria-selected="{{ (string) request('branch_id') === (string) $branch->id ? 'true' : 'false' }}">
                                    <span>{{ $branch->name }}</span>
                                    <i data-lucide="check" class="loan-option-check h-4 w-4"></i>
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- DATE FROM --}}
                <div>
                    <label class="loan-filter-label">
                        Disbursed from
                    </label>

                    <input
                        type="date"
                        name="date_from"
                        value="{{ request('date_from') }}"
                        class="loan-input"
                    >
                </div>

                {{-- DATE TO --}}
                <div>
                    <label class="loan-filter-label">
                        Disbursed to
                    </label>

                    <input
                        type="date"
                        name="date_to"
                        value="{{ request('date_to') }}"
                        class="loan-input"
                    >
                </div>

                {{-- FILTER ACTIONS --}}
                <div class="flex flex-wrap items-end gap-2 sm:col-span-2 xl:col-span-6">
                    <button type="submit" class="loan-btn loan-btn-primary">
                        <i data-lucide="filter" class="h-3.5 w-3.5"></i>
                        Apply filters
                    </button>

                    <a href="{{ route('loans.index') }}" class="loan-btn">
                        <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
                        Reset
                    </a>
                </div>

            </form>
        </div>

        {{-- LOANS TABLE --}}
        <div class="loan-table-wrap">
            <table class="loan-table">

                <thead>
                    <tr>
                        <th>Loan number</th>
                        <th>First name</th>
                        <th>Other names</th>
                        <th>Phone number</th>
                        <th>Product</th>
                        <th>Interest method</th>
                        <th>Repayment frequency</th>
                        <th>Branch</th>
                        <th>Area</th>
                        <th class="text-right">Principal</th>
                        <th class="text-right">Total repayable</th>
                        <th class="text-right">Collected</th>
                        <th class="text-right">Outstanding</th>
                        <th>Disbursed date</th>
                        <th>Status</th>
                        <th class="text-right">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($loans as $loan)
                        @php
                            $isOverdue = $loan->repaymentSchedules()
                                ->whereDate('due_date', '<', today())
                                ->whereIn('status', ['pending', 'partial'])
                                ->exists();

                            $status = $isOverdue && $loan->status === 'active'
                                ? 'overdue'
                                : $loan->status;

                            $statusClass = $statusStyles[$status] ?? 'closed';

                            $firstName = $loan->customer?->first_name ?? '—';

                            $otherNames = collect([
                                $loan->customer?->middle_name,
                                $loan->customer?->last_name,
                            ])->filter(fn ($name) => filled($name))->implode(' ') ?: '—';
                        @endphp

                        <tr>
                            {{-- LOAN NUMBER --}}
                            <td>
                                <a href="{{ route('loans.show', $loan) }}"
                                   class="loan-number">
                                    {{ $loan->loan_number ?? '—' }}
                                </a>
                            </td>

                            {{-- FIRST NAME --}}
                            <td>
                                <span class="loan-customer-name">
                                    {{ $firstName }}
                                </span>
                            </td>

                            {{-- OTHER NAMES --}}
                            <td>
                                <span class="loan-table-value">
                                    {{ $otherNames }}
                                </span>
                            </td>

                            {{-- PHONE NUMBER --}}
                            <td>
                                <span class="loan-table-value">
                                    {{ $loan->customer?->phone ?? '—' }}
                                </span>
                            </td>

                            {{-- PRODUCT --}}
                            <td>
                                <span class="loan-table-value">
                                    {{ $loan->product?->name ?? '—' }}
                                </span>
                            </td>

                            {{-- INTEREST METHOD --}}
                            <td>
                                <span class="loan-table-value">
                                    {{ $loan->interest_method
                                        ? ucfirst(str_replace('_', ' ', $loan->interest_method))
                                        : '—' }}
                                </span>
                            </td>

                            {{-- REPAYMENT FREQUENCY --}}
                            <td>
                                <span class="loan-table-value">
                                    {{ $loan->repayment_frequency
                                        ? ucfirst(str_replace('_', ' ', $loan->repayment_frequency))
                                        : '—' }}
                                </span>
                            </td>

                            {{-- BRANCH --}}
                            <td>
                                <span class="loan-table-value">
                                    {{ $loan->branch?->name ?? '—' }}
                                </span>
                            </td>

                            {{-- AREA --}}
                            <td>
                                <span class="loan-table-value">
                                    {{ $loan->branch?->area?->name ?? '—' }}
                                </span>
                            </td>

                            {{-- PRINCIPAL --}}
                            <td class="text-right">
                                <span class="loan-money">
                                    {{ $money($loan->principal_amount) }}
                                </span>
                            </td>

                            {{-- TOTAL REPAYABLE --}}
                            <td class="text-right">
                                <span class="loan-money">
                                    {{ $money($loan->total_repayable) }}
                                </span>
                            </td>

                            {{-- COLLECTED --}}
                            <td class="text-right">
                                <span class="loan-money collected">
                                    {{ $money($loan->collected_amount) }}
                                </span>
                            </td>

                            {{-- OUTSTANDING --}}
                            <td class="text-right">
                                <span class="loan-money outstanding">
                                    {{ $money($loan->outstanding_balance) }}
                                </span>
                            </td>

                            {{-- DISBURSED DATE --}}
                            <td>
                                <span class="loan-table-value">
                                    {{ $loan->disbursed_at?->format('d M Y') ?? '—' }}
                                </span>
                            </td>

                            {{-- STATUS --}}
                            <td>
                                <span class="loan-status {{ $statusClass }}">
                                    {{ str_replace('_', ' ', $status) }}
                                </span>
                            </td>

                            {{-- ACTION --}}
                            <td class="text-right">
                                <a href="{{ route('loans.show', $loan) }}"
                                   class="loan-view-btn">
                                    View
                                    <i data-lucide="arrow-up-right" class="h-3 w-3"></i>
                                </a>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="16" class="px-5 py-14 text-center">
                                <div class="loan-empty-icon">
                                    <i data-lucide="files" class="h-6 w-6"></i>
                                </div>

                                <h3 class="mt-4 text-sm font-extrabold text-slate-800 dark:text-slate-100">
                                    No loan accounts found
                                </h3>

                                <p class="loan-muted mt-1 text-xs">
                                    Disbursed loans will appear here once they have been created.
                                </p>

                                @if(request()->hasAny(['search', 'status', 'branch_id', 'date_from', 'date_to']))
                                    <a href="{{ route('loans.index') }}"
                                       class="loan-btn mt-4">
                                        Clear filters
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="border-t border-slate-200 px-4 py-4 dark:border-slate-700 sm:px-5">
            {{ $loans->links() }}
        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.loans-page [data-custom-select]').forEach(function (dropdown) {
        const trigger = dropdown.querySelector('.loan-select-trigger');
        const menu = dropdown.querySelector('.loan-select-menu');
        const hiddenInput = dropdown.querySelector('input[type="hidden"]');
        const label = dropdown.querySelector('.loan-select-label');
        const options = Array.from(dropdown.querySelectorAll('.loan-select-option'));

        if (!trigger || !menu || !hiddenInput || !label) {
            return;
        }

        function closeDropdown(returnFocus = false) {
            menu.hidden = true;
            dropdown.classList.remove('open');
            trigger.setAttribute('aria-expanded', 'false');

            if (returnFocus) {
                trigger.focus();
            }
        }

        function closeOtherDropdowns() {
            document.querySelectorAll('.loans-page [data-custom-select]').forEach(function (other) {
                if (other === dropdown) {
                    return;
                }

                const otherMenu = other.querySelector('.loan-select-menu');
                const otherTrigger = other.querySelector('.loan-select-trigger');

                if (otherMenu && otherTrigger) {
                    otherMenu.hidden = true;
                    other.classList.remove('open');
                    otherTrigger.setAttribute('aria-expanded', 'false');
                }
            });
        }

        function openDropdown() {
            closeOtherDropdowns();

            menu.hidden = false;
            dropdown.classList.add('open');
            trigger.setAttribute('aria-expanded', 'true');

            const selectedOption = options.find(option =>
                option.classList.contains('selected')
            );

            (selectedOption || options[0])?.focus();
        }

        trigger.addEventListener('click', function () {
            if (dropdown.classList.contains('open')) {
                closeDropdown();
            } else {
                openDropdown();
            }
        });

        options.forEach(function (option) {
            option.addEventListener('click', function () {
                const value = this.dataset.value ?? '';
                const optionLabel = this.querySelector('span')?.textContent.trim() ?? '';

                hiddenInput.value = value;
                label.textContent = optionLabel;

                options.forEach(function (item) {
                    const selected = item === option;

                    item.classList.toggle('selected', selected);
                    item.setAttribute('aria-selected', selected ? 'true' : 'false');
                });

                closeDropdown(true);
            });

            option.addEventListener('keydown', function (event) {
                const index = options.indexOf(this);

                if (event.key === 'ArrowDown') {
                    event.preventDefault();
                    options[(index + 1) % options.length]?.focus();
                }

                if (event.key === 'ArrowUp') {
                    event.preventDefault();
                    options[(index - 1 + options.length) % options.length]?.focus();
                }

                if (event.key === 'Home') {
                    event.preventDefault();
                    options[0]?.focus();
                }

                if (event.key === 'End') {
                    event.preventDefault();
                    options[options.length - 1]?.focus();
                }

                if (event.key === 'Escape') {
                    event.preventDefault();
                    closeDropdown(true);
                }

                if (event.key === 'Tab') {
                    closeDropdown();
                }
            });
        });

        trigger.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeDropdown();
            }

            if (
                event.key === 'ArrowDown' ||
                event.key === 'Enter' ||
                event.key === ' '
            ) {
                event.preventDefault();

                if (!dropdown.classList.contains('open')) {
                    openDropdown();
                } else {
                    options[0]?.focus();
                }
            }
        });

        document.addEventListener('click', function (event) {
            if (!dropdown.contains(event.target)) {
                closeDropdown();
            }
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            document.querySelectorAll('.loans-page [data-custom-select]').forEach(function (dropdown) {
                const menu = dropdown.querySelector('.loan-select-menu');
                const trigger = dropdown.querySelector('.loan-select-trigger');

                if (menu && trigger && dropdown.classList.contains('open')) {
                    menu.hidden = true;
                    dropdown.classList.remove('open');
                    trigger.setAttribute('aria-expanded', 'false');
                }
            });
        }
    });
});
</script>

@endsection
