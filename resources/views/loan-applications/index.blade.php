
@extends('layouts.app')

@section('title', 'My Loan Applications')

@section('content')

@php
    $currentStatus = (string) request('status', '');

    $statusOptions = [
        '' => 'All statuses',
        'draft' => 'Draft',
        'returned' => 'Returned',
        'submitted' => 'Submitted',
        'pending_branch_approval' => 'Branch Approval',
        'pending_regional_approval' => 'Regional Approval',
        'pending_super_admin_approval' => 'Final Approval',
        'approved' => 'Approved',
        'rejected' => 'Rejected',
        'disbursed' => 'Disbursed',
    ];

    $statusStyles = [
        'draft' => 'draft',
        'returned' => 'returned',
        'submitted' => 'submitted',
        'pending_branch_approval' => 'branch',
        'pending_regional_approval' => 'regional',
        'pending_super_admin_approval' => 'final',
        'approved' => 'approved',
        'rejected' => 'rejected',
        'disbursed' => 'disbursed',
    ];

    $statusLabels = [
        'pending_branch_approval' => 'Branch Approval',
        'pending_regional_approval' => 'Regional Approval',
        'pending_super_admin_approval' => 'Final Approval',
    ];

    $money = fn ($value) => 'KES ' . number_format((float) ($value ?? 0), 2);
@endphp

<style>
    /* =====================================================
       LENDAXIS - MY LOAN APPLICATIONS
       SHARP NAVY INTERFACE
    ===================================================== */

    .my-applications-page {
        --ma-navy: #1e3a8a;
        --ma-navy-dark: #172f70;
        --ma-text: #172033;
        --ma-muted: #64748b;
        --ma-border: #dbe2ea;
        --ma-surface: #ffffff;
        --ma-subtle: #f8fafc;
        --ma-radius: 8px;
        color: var(--ma-text);
    }

    .my-applications-page,
    .my-applications-page * {
        box-sizing: border-box;
    }

    .my-applications-page [x-cloak] {
        display: none !important;
    }

    .my-applications-page .ma-card {
        min-width: 0;
        background: var(--ma-surface);
        border: 1px solid var(--ma-border);
        border-radius: var(--ma-radius);
        box-shadow: none !important;
    }

    .my-applications-page .ma-eyebrow {
        color: var(--ma-navy);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .11em;
        text-transform: uppercase;
    }

    .my-applications-page .ma-heading {
        color: var(--ma-text);
        font-size: 24px;
        line-height: 1.3;
        font-weight: 800;
        letter-spacing: -.65px;
    }

    .my-applications-page .ma-subtitle {
        color: var(--ma-muted);
        font-size: 13px;
        line-height: 1.6;
    }

    .my-applications-page .ma-section-title {
        color: var(--ma-text);
        font-size: 15px;
        font-weight: 800;
        letter-spacing: -.2px;
    }

    .my-applications-page .ma-muted {
        color: var(--ma-muted);
    }

    /* Buttons */

    .my-applications-page .ma-btn {
        display: inline-flex;
        min-height: 38px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 0 13px;
        border: 1px solid var(--ma-border);
        border-radius: var(--ma-radius);
        background: var(--ma-surface);
        color: #334155;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
        box-shadow: none !important;
        transition: background-color .15s ease, border-color .15s ease, color .15s ease;
    }

    .my-applications-page .ma-btn:hover {
        background: var(--ma-subtle);
        border-color: #aab7c8;
        color: var(--ma-navy);
    }

    .my-applications-page .ma-btn-primary {
        background: var(--ma-navy);
        border-color: var(--ma-navy);
        color: #fff;
    }

    .my-applications-page .ma-btn-primary:hover {
        background: var(--ma-navy-dark);
        border-color: var(--ma-navy-dark);
        color: #fff;
    }

    /* Alerts */

    .my-applications-page .ma-alert {
        padding: 13px 15px;
        border: 1px solid;
        border-radius: var(--ma-radius);
        font-size: 12px;
        line-height: 1.6;
    }

    .my-applications-page .ma-alert-success {
        background: #ecfdf5;
        border-color: #bbf7d0;
        color: #047857;
    }

    .my-applications-page .ma-alert-error {
        background: #fff1f2;
        border-color: #fecdd3;
        color: #be123c;
    }

    /* Statistics */

    .my-applications-page .ma-stat {
        padding: 17px;
        transition: border-color .15s ease;
    }

    .my-applications-page .ma-stat:hover {
        border-color: #aebdd4;
    }

    .my-applications-page .ma-stat-label {
        color: var(--ma-muted);
        font-size: 12px;
        font-weight: 700;
    }

    .my-applications-page .ma-stat-value {
        margin-top: 13px;
        color: var(--ma-text);
        font-size: 27px;
        line-height: 1.2;
        font-weight: 800;
        letter-spacing: -.7px;
    }

    .my-applications-page .ma-stat-icon {
        display: flex;
        width: 36px;
        height: 36px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border: 1px solid #dce6f7;
        border-radius: 7px;
        background: #eff4ff;
        color: var(--ma-navy);
    }

    .my-applications-page .ma-stat-icon.amber {
        background: #fffbeb;
        border-color: #f8e7b5;
        color: #b45309;
    }

    .my-applications-page .ma-stat-icon.blue {
        background: #eff6ff;
        border-color: #bfdbfe;
        color: #2563eb;
    }

    /* Filters */

    .my-applications-page .ma-filter-label {
        display: block;
        margin-bottom: 6px;
        color: #475569;
        font-size: 11px;
        font-weight: 800;
    }

    .my-applications-page .ma-input {
        display: block;
        width: 100%;
        min-width: 0;
        height: 38px;
        padding: 0 11px;
        border: 1px solid #cbd5e1;
        border-radius: var(--ma-radius);
        background: #fff;
        color: #334155;
        font-size: 12px;
        font-weight: 500;
        outline: none;
        box-shadow: none !important;
        transition: border-color .15s ease, background-color .15s ease;
    }

    .my-applications-page .ma-input::placeholder {
        color: #94a3b8;
        font-weight: 400;
    }

    .my-applications-page .ma-input:hover {
        border-color: #94a3b8;
    }

    .my-applications-page .ma-input:focus,
    .my-applications-page .ma-input:focus-visible {
        border: 1px solid var(--ma-navy) !important;
        outline: none !important;
        box-shadow: none !important;
    }

    /* Search */

    .my-applications-page .ma-search-wrap {
        position: relative;
        width: 100%;
        min-width: 0;
    }

    .my-applications-page .ma-search-icon {
        position: absolute;
        z-index: 2;
        top: 50%;
        left: 13px;
        width: 15px;
        height: 15px;
        transform: translateY(-50%);
        color: #94a3b8;
        pointer-events: none;
    }

    .my-applications-page .ma-search-input {
        width: 100%;
        min-width: 0;
        padding-left: 42px !important;
        padding-right: 12px !important;
    }

    .my-applications-page .ma-search-input:focus,
    .my-applications-page .ma-search-input:focus-visible {
        border: 2px solid var(--ma-navy) !important;
        padding-left: 41px !important;
    }

    /* Custom dropdown */

    .my-applications-page .ma-custom-select {
        position: relative;
        width: 100%;
    }

    .my-applications-page .ma-select-trigger {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        text-align: left;
        cursor: pointer;
    }

    .my-applications-page .ma-select-trigger:focus,
    .my-applications-page .ma-select-trigger:focus-visible,
    .my-applications-page .ma-select-trigger.is-open {
        border: 1px solid var(--ma-navy) !important;
        outline: none !important;
        box-shadow: none !important;
    }

    .my-applications-page .ma-select-chevron {
        width: 16px;
        height: 16px;
        flex: 0 0 auto;
        color: #64748b;
        transition: transform .15s ease;
    }

    .my-applications-page .ma-select-menu {
        position: absolute;
        z-index: 100;
        top: calc(100% + 6px);
        left: 0;
        right: 0;
        max-height: 260px;
        overflow-y: auto;
        padding: 5px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 10px 24px rgba(15, 23, 42, .13);
    }

    .my-applications-page .ma-select-option {
        display: flex;
        width: 100%;
        min-height: 36px;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 8px 10px;
        border: 0;
        border-radius: 5px;
        background: transparent;
        color: #334155;
        font-size: 12px;
        font-weight: 600;
        text-align: left;
        cursor: pointer;
        transition: background-color .12s ease, color .12s ease;
    }

    .my-applications-page .ma-select-option:hover,
    .my-applications-page .ma-select-option:focus-visible {
        background: #eff4ff;
        color: #1e3a8a;
        outline: none;
    }

    .my-applications-page .ma-select-option.is-selected {
        background: #e8efff;
        color: #1e3a8a;
        font-weight: 800;
    }

    .my-applications-page .ma-select-option svg {
        width: 15px;
        height: 15px;
        flex: 0 0 auto;
    }

    /* Table */

    .my-applications-page .ma-table-wrap {
        width: 100%;
        overflow-x: auto;
        scrollbar-width: thin;
        scrollbar-color: #b8c7dc #f1f5fb;
    }

    .my-applications-page .ma-table {
        width: 100%;
        min-width: 1250px;
        border-collapse: separate;
        border-spacing: 0;
        text-align: left;
    }

    .my-applications-page .ma-table thead th {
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

    .my-applications-page .ma-table tbody tr {
        background: #f3f6fc;
        transition: background-color .12s ease;
    }

    .my-applications-page .ma-table tbody tr:nth-child(even) {
        background: #eaf0fa;
    }

    .my-applications-page .ma-table tbody tr:hover {
        background: #dce7f8;
    }

    .my-applications-page .ma-table tbody td {
        padding: 13px;
        border-bottom: 1px solid #d6dfed;
        color: #243653;
        font-size: 11px;
        font-weight: 500;
        vertical-align: middle;
        white-space: nowrap;
    }

    .my-applications-page .ma-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .my-applications-page .ma-primary-text {
        color: var(--ma-navy);
        font-size: 12px;
        font-weight: 800;
    }

    .my-applications-page .ma-secondary-text {
        margin-top: 4px;
        color: #64748b;
        font-size: 11px;
        font-weight: 500;
    }

    .my-applications-page .ma-table-value {
        color: #243653;
        font-size: 11px;
        font-weight: 600;
    }

    .my-applications-page .ma-id-value {
        color: #1e3a8a;
        font-size: 11px;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
    }

    .my-applications-page .ma-app-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 62px;
        padding: 6px 8px;
        border: 1px solid #cbd8ef;
        border-radius: 5px;
        background: #eff4ff;
        color: #1e3a8a;
        font-size: 11px;
        font-weight: 900;
        letter-spacing: .08em;
    }

    /* Status */

    .my-applications-page .ma-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 9px;
        border: 1px solid transparent;
        border-radius: 5px;
        font-size: 10px;
        font-weight: 800;
        line-height: 1.4;
        white-space: nowrap;
    }

    .my-applications-page .ma-status.draft {
        background: #f1f5f9;
        border-color: #e2e8f0;
        color: #475569;
    }

    .my-applications-page .ma-status.returned {
        background: #fffbeb;
        border-color: #fde68a;
        color: #92400e;
    }

    .my-applications-page .ma-status.submitted,
    .my-applications-page .ma-status.branch {
        background: #eff6ff;
        border-color: #bfdbfe;
        color: #1d4ed8;
    }

    .my-applications-page .ma-status.regional {
        background: #eef2ff;
        border-color: #c7d2fe;
        color: #4338ca;
    }

    .my-applications-page .ma-status.final {
        background: #faf5ff;
        border-color: #e9d5ff;
        color: #7e22ce;
    }

    .my-applications-page .ma-status.approved {
        background: #ecfdf5;
        border-color: #bbf7d0;
        color: #047857;
    }

    .my-applications-page .ma-status.rejected {
        background: #fff1f2;
        border-color: #fecdd3;
        color: #be123c;
    }

    .my-applications-page .ma-status.disbursed {
        background: #f0fdfa;
        border-color: #99f6e4;
        color: #0f766e;
    }

    /* View action */

    .my-applications-page .ma-view-btn {
        display: inline-flex;
        min-height: 33px;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 0 11px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        background: #fff;
        color: #1e3a8a;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
        transition: background-color .15s ease, border-color .15s ease;
    }

    .my-applications-page .ma-view-btn:hover {
        background: #eff4ff;
        border-color: #9fb2d5;
    }

    /* Empty state */

    .my-applications-page .ma-empty-icon {
        display: flex;
        width: 48px;
        height: 48px;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        border: 1px solid #dbe4f0;
        border-radius: 8px;
        background: #f1f5fb;
        color: var(--ma-navy);
    }

    .my-applications-page nav[role="navigation"] {
        font-size: 12px;
    }

    .my-applications-page nav[role="navigation"] a,
    .my-applications-page nav[role="navigation"] span {
        box-shadow: none !important;
    }

    /* Dark mode */

    .dark .my-applications-page {
        --ma-text: #e2e8f0;
        --ma-muted: #94a3b8;
        --ma-border: #334155;
        --ma-surface: #172033;
        --ma-subtle: #202c40;
        color: var(--ma-text);
    }

    .dark .my-applications-page .ma-eyebrow {
        color: #93b4f5;
    }

    .dark .my-applications-page .ma-btn {
        background: #1e293b;
        border-color: #475569;
        color: #cbd5e1;
    }

    .dark .my-applications-page .ma-btn:hover {
        background: #26354b;
        border-color: #64748b;
        color: #fff;
    }

    .dark .my-applications-page .ma-btn-primary {
        background: #1e3a8a;
        border-color: #3659a5;
        color: #fff;
    }

    .dark .my-applications-page .ma-btn-primary:hover {
        background: #25499e;
    }

    .dark .my-applications-page .ma-alert-success {
        background: #153b32;
        border-color: #245b49;
        color: #6ee7b7;
    }

    .dark .my-applications-page .ma-alert-error {
        background: #482632;
        border-color: #713448;
        color: #fda4af;
    }

    .dark .my-applications-page .ma-stat-icon {
        background: #243552;
        border-color: #344b70;
        color: #a9c5ff;
    }

    .dark .my-applications-page .ma-stat-icon.amber {
        background: #45351e;
        border-color: #6b4b24;
        color: #fcd34d;
    }

    .dark .my-applications-page .ma-stat-icon.blue {
        background: #1d3557;
        border-color: #31527d;
        color: #93c5fd;
    }

    .dark .my-applications-page .ma-filter-label {
        color: #cbd5e1;
    }

    .dark .my-applications-page .ma-input {
        background: #111c2e;
        border-color: #475569;
        color: #e2e8f0;
    }

    .dark .my-applications-page .ma-input::placeholder {
        color: #64748b;
    }

    .dark .my-applications-page .ma-input:focus,
    .dark .my-applications-page .ma-input:focus-visible,
    .dark .my-applications-page .ma-search-input:focus,
    .dark .my-applications-page .ma-search-input:focus-visible {
        border-color: #8eaff0 !important;
    }

    .dark .my-applications-page .ma-search-icon {
        color: #94a3b8;
    }

    .dark .my-applications-page .ma-select-trigger {
        background: #111c2e;
        border-color: #475569;
        color: #e2e8f0;
    }

    .dark .my-applications-page .ma-select-trigger:focus,
    .dark .my-applications-page .ma-select-trigger:focus-visible,
    .dark .my-applications-page .ma-select-trigger.is-open {
        border-color: #8eaff0 !important;
    }

    .dark .my-applications-page .ma-select-chevron {
        color: #94a3b8;
    }

    .dark .my-applications-page .ma-select-menu {
        background: #172033;
        border-color: #475569;
        box-shadow: 0 12px 28px rgba(0, 0, 0, .38);
    }

    .dark .my-applications-page .ma-select-option {
        color: #cbd5e1;
    }

    .dark .my-applications-page .ma-select-option:hover,
    .dark .my-applications-page .ma-select-option:focus-visible {
        background: #263a5b;
        color: #fff;
    }

    .dark .my-applications-page .ma-select-option.is-selected {
        background: #263a5b;
        color: #a9c5ff;
    }

    .dark .my-applications-page .ma-table-wrap {
        scrollbar-color: #475569 #172033;
    }

    .dark .my-applications-page .ma-table thead th {
        background: #172b50;
        border-color: #334155;
        color: #dbe5f4;
    }

    .dark .my-applications-page .ma-table tbody tr {
        background: #1b2940;
    }

    .dark .my-applications-page .ma-table tbody tr:nth-child(even) {
        background: #202f49;
    }

    .dark .my-applications-page .ma-table tbody tr:hover {
        background: #2a4063;
    }

    .dark .my-applications-page .ma-table tbody td {
        border-color: #34445e;
        color: #dbe5f4;
    }

    .dark .my-applications-page .ma-primary-text,
    .dark .my-applications-page .ma-id-value {
        color: #93b4f5;
    }

    .dark .my-applications-page .ma-secondary-text {
        color: #94a3b8;
    }

    .dark .my-applications-page .ma-table-value {
        color: #e2e8f0;
    }

    .dark .my-applications-page .ma-app-number {
        background: #243552;
        border-color: #3c5275;
        color: #a9c5ff;
    }

    .dark .my-applications-page .ma-status.draft {
        background: #29364a;
        border-color: #475569;
        color: #cbd5e1;
    }

    .dark .my-applications-page .ma-status.returned {
        background: #45351e;
        border-color: #6b4b24;
        color: #fcd34d;
    }

    .dark .my-applications-page .ma-status.submitted,
    .dark .my-applications-page .ma-status.branch {
        background: #1d3557;
        border-color: #31527d;
        color: #93c5fd;
    }

    .dark .my-applications-page .ma-status.regional {
        background: #302b5b;
        border-color: #4b4380;
        color: #c4b5fd;
    }

    .dark .my-applications-page .ma-status.final {
        background: #42245b;
        border-color: #633b82;
        color: #e9d5ff;
    }

    .dark .my-applications-page .ma-status.approved {
        background: #153b32;
        border-color: #245b49;
        color: #6ee7b7;
    }

    .dark .my-applications-page .ma-status.rejected {
        background: #482632;
        border-color: #713448;
        color: #fda4af;
    }

    .dark .my-applications-page .ma-status.disbursed {
        background: #123b3a;
        border-color: #1e6260;
        color: #5eead4;
    }

    .dark .my-applications-page .ma-view-btn {
        background: #1e293b;
        border-color: #475569;
        color: #a9c5ff;
    }

    .dark .my-applications-page .ma-view-btn:hover {
        background: #263a5b;
        border-color: #647da5;
    }

    .dark .my-applications-page .ma-empty-icon {
        background: #202d43;
        border-color: #334155;
        color: #93b4f5;
    }

    @media (max-width: 640px) {
        .my-applications-page .ma-heading {
            font-size: 21px;
        }

        .my-applications-page .ma-stat {
            padding: 14px;
        }

        .my-applications-page .ma-stat-value {
            font-size: 23px;
        }
    }
</style>

<div class="my-applications-page space-y-5">

    {{-- PAGE HEADER --}}

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div class="min-w-0">
            <p class="ma-eyebrow">Customer lending portal</p>

            <h1 class="ma-heading mt-1">
                My Loan Applications
            </h1>
        </div>

        <div>
            <a href="{{ route('loan-applications.create') }}"
               class="ma-btn ma-btn-primary">
                <i data-lucide="plus" class="h-4 w-4"></i>
                Book New Loan
            </a>
        </div>
    </div>

    {{-- SUCCESS MESSAGE --}}

    @if(session('success'))
        <div class="ma-alert ma-alert-success flex items-start gap-2">
            <i data-lucide="check-circle" class="mt-0.5 h-4 w-4 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- VALIDATION ERRORS --}}

    @if($errors->any())
        <div class="ma-alert ma-alert-error">
            <div class="mb-2 flex items-center gap-2 font-extrabold">
                <i data-lucide="alert-circle" class="h-4 w-4"></i>
                Please review the following errors.
            </div>

            <div class="space-y-1">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        </div>
    @endif

    {{-- APPLICATION REGISTER --}}

    <div class="ma-card overflow-hidden">

        {{-- REGISTER HEADER AND FILTERS --}}

        <div class="border-b border-slate-200 p-4 sm:p-5 dark:border-slate-700">

            <div class="flex flex-col gap-4">

                <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                    <div>
                        <h2 class="ma-section-title">
                            Application Register
                        </h2>
                    </div>

                    <span class="ma-muted text-xs font-bold">
                        {{ $applications->total() }} records
                    </span>
                </div>

                {{-- FILTER FORM --}}

                <form method="GET"
                      action="{{ route('loan-applications.index') }}"
                      class="grid grid-cols-1 gap-3 md:grid-cols-3">

                    {{-- SEARCH --}}

                    <div class="min-w-0">
                        <label class="ma-filter-label" for="ma-application-search">
                            Search applications
                        </label>

                        <div class="ma-search-wrap">
                            <i data-lucide="search" class="ma-search-icon"></i>

                            <input
                                id="ma-application-search"
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Application number or customer..."
                                class="ma-input ma-search-input"
                                autocomplete="off"
                            >
                        </div>
                    </div>

                    {{-- STATUS DROPDOWN --}}

                    <div class="min-w-0">
                        <label class="ma-filter-label">
                            Application status
                        </label>

                        <div
                            class="ma-custom-select"
                            x-data="{
                                open: false,
                                value: @js($currentStatus),

                                options: @js(
                                    collect($statusOptions)->map(fn ($label, $value) => [
                                        'value' => (string) $value,
                                        'label' => $label
                                    ])->values()
                                ),

                                get selectedLabel() {
                                    return this.options.find(option => option.value === this.value)?.label ?? 'All statuses';
                                },

                                choose(option) {
                                    this.value = option.value;
                                    this.open = false;
                                }
                            }"
                            @keydown.escape.window="open = false"
                            @click.outside="open = false"
                        >

                            <input type="hidden" name="status" :value="value">

                            <button
                                type="button"
                                class="ma-input ma-select-trigger"
                                :class="{ 'is-open': open }"
                                aria-haspopup="listbox"
                                :aria-expanded="open.toString()"
                                @click="open = !open"
                            >
                                <span x-text="selectedLabel"></span>

                                <svg
                                    class="ma-select-chevron"
                                    :class="{ 'rotate-180': open }"
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 20 20"
                                    fill="currentColor"
                                    aria-hidden="true"
                                >
                                    <path fill-rule="evenodd"
                                          d="M5.22 7.47a.75.75 0 0 1 1.06 0L10 11.19l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.53a.75.75 0 0 1 0-1.06Z"
                                          clip-rule="evenodd"/>
                                </svg>
                            </button>

                            <div
                                x-cloak
                                x-show="open"
                                x-transition:enter="transition ease-out duration-100"
                                x-transition:enter-start="opacity-0 translate-y-1"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                x-transition:leave="transition ease-in duration-75"
                                x-transition:leave-start="opacity-100"
                                x-transition:leave-end="opacity-0"
                                class="ma-select-menu"
                                role="listbox"
                                aria-label="Application status"
                            >
                                <template x-for="option in options" :key="option.value">
                                    <button
                                        type="button"
                                        class="ma-select-option"
                                        :class="{ 'is-selected': value === option.value }"
                                        role="option"
                                        :aria-selected="(value === option.value).toString()"
                                        @click="choose(option)"
                                    >
                                        <span x-text="option.label"></span>

                                        <svg
                                            x-cloak
                                            x-show="value === option.value"
                                            xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 20 20"
                                            fill="currentColor"
                                            aria-hidden="true"
                                        >
                                            <path fill-rule="evenodd"
                                                  d="M16.704 5.29a1 1 0 0 1 .006 1.414l-7.2 7.26a1 1 0 0 1-1.42.004L3.3 9.218a1 1 0 1 1 1.4-1.428l4.08 4 6.51-6.494a1 1 0 0 1 1.414-.006Z"
                                                  clip-rule="evenodd"/>
                                        </svg>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>

                    {{-- FILTER ACTIONS --}}

                    <div class="flex items-end gap-2">
                        <button type="submit" class="ma-btn ma-btn-primary">
                            <i data-lucide="filter" class="h-3.5 w-3.5"></i>
                            Filter
                        </button>

                        <a href="{{ route('loan-applications.index') }}" class="ma-btn">
                            <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
                            Reset
                        </a>
                    </div>

                </form>
            </div>
        </div>

        {{-- APPLICATION TABLE --}}

        <div class="ma-table-wrap">

            <table class="ma-table">

                <thead>
                    <tr>
                        <th>Loan ID</th>
                        <th>Application Number</th>
                        <th>Customer ID</th>
                        <th>First Name</th>
                        <th>Other Names</th>
                        <th>Loan Product</th>
                        <th class="text-right">Requested Amount</th>
                        <th>Status</th>
                        <th>Date Booked</th>
                        <th class="text-right">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($applications as $application)

                        @php
                            $style = $statusStyles[$application->status] ?? 'draft';

                            $label = $statusLabels[$application->status]
                                ?? ucfirst(str_replace('_', ' ', $application->status));

                            $customer = $application->customer;

                            $firstName = $customer?->first_name ?? '—';
                            $otherNames = $customer?->other_names ?? '—';
                        @endphp

                        <tr>

                            {{-- LOAN ID: APPLICATION DATABASE ID --}}

                            <td>
                                <span class="ma-id-value">
                                    {{ $application->id }}
                                </span>
                            </td>

                            {{-- APPLICATION NUMBER --}}

                            <td>
                                <span class="ma-app-number">
                                    {{ $application->application_number ?? '—' }}
                                </span>
                            </td>

                            {{-- CUSTOMER ID --}}

                            <td>
                                <span class="ma-id-value">
                                    {{ $application->customer_id ?? '—' }}
                                </span>
                            </td>

                            {{-- CUSTOMER FIRST NAME --}}

                            <td>
                                <span class="ma-primary-text">
                                    {{ $firstName }}
                                </span>
                            </td>

                            {{-- CUSTOMER OTHER NAMES --}}

                            <td>
                                <span class="ma-primary-text">
                                     {{ trim(collect([
        $application->customer?->middle_name,
        $application->customer?->last_name,
    ])->filter()->implode(' ')) ?: '—' }}
                                </span>
                            </td>

                            {{-- LOAN PRODUCT --}}

                            <td>
                                <span class="ma-table-value">
                                    {{ $application->product?->name ?? '—' }}
                                </span>
                            </td>

                            {{-- REQUESTED AMOUNT --}}

                            <td class="text-right">
                                <span class="ma-table-value">
                                    {{ $money($application->requested_amount) }}
                                </span>
                            </td>

                            {{-- STATUS --}}

                            <td>
                                <span class="ma-status {{ $style }}">
                                    {{ $label }}
                                </span>
                            </td>

                            {{-- DATE BOOKED --}}

                            <td>
                                <span class="ma-table-value">
                                    {{ $application->created_at?->format('d M Y') ?? '—' }}
                                </span>
                            </td>

                            {{-- ACTION --}}

                            <td class="text-right">
                                <a href="{{ route('loan-applications.show', $application) }}"
                                   class="ma-view-btn">
                                    View</a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="10" class="px-5 py-16 text-center">

                                <div class="ma-empty-icon">
                                    <i data-lucide="file-text" class="h-6 w-6"></i>
                                </div>

                                <h3 class="mt-4 text-sm font-extrabold text-slate-800 dark:text-slate-100">
                                    No loan applications found
                                </h3>

                                <p class="ma-muted mt-1 text-xs">
                                    Your booked applications will appear here.
                                </p>

                                @if(request()->hasAny(['search', 'status']))
                                    <a href="{{ route('loan-applications.index') }}"
                                       class="ma-btn mt-4">
                                        Clear filters
                                    </a>
                                @else
                                    <a href="{{ route('loan-applications.create') }}"
                                       class="ma-btn ma-btn-primary mt-4">
                                        <i data-lucide="plus" class="h-3.5 w-3.5"></i>
                                        Book New Loan
                                    </a>
                                @endif

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        {{-- PAGINATION --}}

        @if($applications->hasPages())
            <div class="border-t border-slate-200 px-4 py-4 dark:border-slate-700 sm:px-5">
                {{ $applications->withQueryString()->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
