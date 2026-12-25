@extends('layouts.app')

@section('title', 'Customers')

@section('content')

@php
    $statusOptions = [
        'registered' => 'Registered',
        'active' => 'Active',
        'inactive' => 'Inactive',
        'pending' => 'Pending',
    ];

    /*
    |--------------------------------------------------------------------------
    | Feedback Modal
    |--------------------------------------------------------------------------
    */

    $customerSuccessMessage = session('success');
    $customerErrorMessage = session('error');

    $customerValidationMessages = $errors->all();

    $customerHasSuccess = filled($customerSuccessMessage);
    $customerHasErrors = filled($customerErrorMessage)
        || count($customerValidationMessages) > 0;

    $customerShowFeedback = $customerHasSuccess || $customerHasErrors;

    if ($customerHasErrors) {
        $customerFeedbackType = 'error';
        $customerFeedbackTitle = 'Something went wrong';

        $customerFeedbackMessages = [];

        if (filled($customerErrorMessage)) {
            $customerFeedbackMessages[] = $customerErrorMessage;
        }

        foreach ($customerValidationMessages as $validationMessage) {
            $customerFeedbackMessages[] = $validationMessage;
        }
    } else {
        $customerFeedbackType = 'success';
        $customerFeedbackTitle = 'Success';
        $customerFeedbackMessages = [$customerSuccessMessage];
    }

    $customerFeedbackMessages = array_values(
        array_filter($customerFeedbackMessages, fn ($message) => filled($message))
    );
@endphp

<style>
    .customers-page {
        --customer-navy: #1e3a8a;
        --customer-navy-hover: #172f70;
        --customer-navy-light: #eaf0fa;
        --customer-border: #d6dfed;
        --customer-radius: 8px;
    }

    .customers-page .app-card {
        border-radius: var(--customer-radius) !important;
    }

    .customers-page button,
    .customers-page a,
    .customers-page input,
    .customers-page select {
        border-radius: 8px;
    }

    /* =========================================================
       DIRECTORY TOOLBAR
    ========================================================= */

    .customers-page .customer-toolbar {
        padding: 15px 18px;
    }

    .customers-page .customer-filter-form {
        display: flex;
        align-items: flex-end;
        flex-wrap: nowrap;
        gap: 12px;
        width: 100%;
    }

    .customers-page .customer-search-group {
        flex: 1 1 auto;
        min-width: 0;
    }

    .customers-page .customer-filter-label {
        display: block;
        margin-bottom: 5px;
        font-size: 11px;
        font-weight: 700;
        color: var(--muted);
    }

    .customers-page .customer-field {
        width: 100%;
        min-width: 0;
        height: 38px;
        padding: 0 12px;
        border: 1px solid var(--line);
        border-radius: 8px;
        background-color: var(--card, var(--surface, #fff));
        color: var(--text, inherit);
        font-size: 12px;
        font-weight: 500;
        outline: none;
        box-shadow: none;
        transition: border-color .15s ease;
    }

    .customers-page .customer-field::placeholder {
        color: var(--muted);
        opacity: .8;
        font-weight: 400;
    }

    .customers-page .customer-field:focus,
    .customers-page .customer-field:focus-visible {
        border: 1.5px solid var(--customer-navy) !important;
        outline: none !important;
        box-shadow: none !important;
    }

    .customers-page .search-field {
        padding-left: 36px;
    }

    .customers-page .customer-toolbar-actions {
        display: flex;
        align-items: flex-end;
        justify-content: flex-end;
        flex: 0 0 auto;
        margin-left: auto;
    }

    .customers-page .customer-action-button {
        height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 0 16px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
        text-decoration: none;
        border: 1px solid transparent;
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease;
    }

    .customers-page .customer-register {
        background: var(--customer-navy);
        color: #fff;
        border-color: var(--customer-navy);
        flex: 0 0 auto;
    }

    .customers-page .customer-register:hover {
        background: var(--customer-navy-hover);
        border-color: var(--customer-navy-hover);
    }

    /* =========================================================
       DIRECTORY HEADING
    ========================================================= */

    .customers-page .customer-directory-heading {
        padding: 13px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        border-top: 1px solid var(--line);
    }

    .customers-page .customer-directory-title {
        font-size: 14px;
        font-weight: 800;
        line-height: 1.4;
    }

    .customers-page .customer-directory-count {
        margin-top: 2px;
        font-size: 11px;
        color: var(--muted);
    }

    .customers-page .customer-showing {
        font-size: 11px;
        color: var(--muted);
        white-space: nowrap;
    }

    /* =========================================================
       CUSTOMER TABLE
    ========================================================= */

    .customers-page .customer-table-wrapper {
        width: 100%;
        overflow-x: auto;
        overflow-y: visible;
        scrollbar-width: thin;
        scrollbar-color: #c1cde0 transparent;
    }

    .customers-page .customer-table {
        width: 100%;
        min-width: 1450px;
        table-layout: fixed;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 12px;
    }

    .customers-page .customer-table thead th {
        height: 39px;
        padding: 10px 15px;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .045em;
        text-transform: uppercase;
        white-space: nowrap;
        text-align: left;
        background: #e4eaf6;
        color: #1e3a8a;
        border-top: 1px solid #cbd5e8;
        border-bottom: 1px solid #c3cee3;
    }

    .customers-page .customer-table tbody tr {
        background: #f3f6fc;
        transition: background .15s ease;
    }

    .customers-page .customer-table tbody tr:nth-child(even) {
        background: #eaf0fa;
    }

    .customers-page .customer-table tbody tr:hover {
        background: #dce7f8;
    }

    .customers-page .customer-table tbody td {
        padding: 8px 15px;
        height: 54px;
        vertical-align: middle;
        border-bottom: 1px solid #d6dfed;
        color: #243653;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .customers-page .customer-table tbody tr:last-child td {
        border-bottom: none;
    }

    .customers-page .customer-table tbody td:first-child {
        color: #1e3a8a;
        font-weight: 800;
    }

    .customers-page .customer-table .customer-name {
        color: #172f70;
        font-weight: 800;
    }

    .customers-page .customer-table .customer-other-names {
        color: #334b70;
        font-weight: 600;
    }

    /* =========================================================
       STATUS BADGES
    ========================================================= */

    .customers-page .customer-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 7px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
        line-height: 1.2;
    }

    .customers-page .customer-status-dot {
        width: 6px;
        height: 6px;
        display: inline-block;
        flex: 0 0 6px;
        border-radius: 50%;
    }

    /* =========================================================
       ACTIONS COLUMN
       Dedicated width, centered button, matching header
    ========================================================= */

    .customers-page .customer-table th.customer-actions-header {
        text-align: center !important;
        padding-left: 10px;
        padding-right: 10px;
        background: #dce5f4;
        border-left: 1px solid #d0daea;
    }

    .customers-page .customer-table td.customer-actions-cell {
        padding: 7px 10px;
        text-align: center !important;
        vertical-align: middle;
        border-left: 1px solid #dce4f0;
        overflow: visible;
    }

    .customers-page .customer-actions-wrapper {
        width: 100%;
        min-width: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .customers-page .customer-actions-trigger-wrap {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
    }

    .customers-page .customer-more {
        width: 34px;
        height: 34px;
        min-width: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        border: 1px solid #c5d2e7;
        border-radius: 8px;
        background: #fff;
        color: #1e3a8a;
        cursor: pointer;
        outline: none;
        box-shadow: none;
        transition:
            background .15s ease,
            color .15s ease,
            border-color .15s ease,
            transform .15s ease;
    }

    .customers-page .customer-more:hover {
        background: #eaf0fa;
        color: #172f70;
        border-color: #8fa8d0;
    }

    .customers-page .customer-more:active {
        transform: scale(.96);
    }

    .customers-page .customer-more:focus-visible {
        border-color: #1e3a8a;
        outline: 2px solid rgba(30, 58, 138, .16);
        outline-offset: 2px;
    }

    .customers-page .customer-more[aria-expanded="true"] {
        background: #1e3a8a;
        color: #fff;
        border-color: #1e3a8a;
    }

    .customers-page .customer-more svg {
        width: 17px;
        height: 17px;
        display: block;
    }

    /* =========================================================
       ACTION DROPDOWN
    ========================================================= */

    .customer-menu {
        position: fixed !important;
        z-index: 99999 !important;
        width: 225px;
        max-width: calc(100vw - 24px);
        padding: 5px;
        background: var(--card, #fff);
        border: 1px solid var(--line);
        border-radius: 9px;
        box-shadow: 0 12px 30px rgba(15, 23, 42, .20);
        transform-origin: top right;
    }

    .customer-menu-item {
        width: 100%;
        min-height: 38px;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px 11px;
        border: 0;
        border-radius: 6px;
        background: transparent;
        color: var(--text, #172033);
        font-size: 12px;
        font-weight: 600;
        text-align: left;
        text-decoration: none;
        cursor: pointer;
        transition: background .15s ease, color .15s ease;
    }

    .customer-menu-item:hover {
        background: #eaf0fa;
        color: #1e3a8a;
    }

    .customer-menu-item i {
        width: 16px;
        text-align: center;
        flex-shrink: 0;
    }

    .customer-menu-divider {
        height: 1px;
        margin: 5px 3px;
        background: var(--line);
    }

    .customer-menu-danger:hover {
        color: #dc2626;
        background: #fef2f2;
    }

    .customer-menu-success:hover {
        color: #15803d;
        background: #f0fdf4;
    }

    [x-cloak] {
        display: none !important;
    }

    .customers-page nav[role="navigation"] a,
    .customers-page nav[role="navigation"] span {
        border-radius: 8px !important;
    }

    /* =========================================================
       FEEDBACK MODAL
    ========================================================= */

    .customer-feedback-overlay {
        position: fixed;
        inset: 0;
        z-index: 100000;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(15, 23, 42, .58);
        backdrop-filter: blur(2px);
    }

    .customer-feedback-modal {
        width: 100%;
        max-width: 430px;
        overflow: hidden;
        border: 1px solid #d6dfed;
        border-radius: 10px;
        background: #fff;
        color: #243653;
        box-shadow: 0 20px 60px rgba(15, 23, 42, .22);
    }

    .customer-feedback-header {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 20px 21px 16px;
        border-bottom: 1px solid #e5eaf2;
    }

    .customer-feedback-icon {
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
    }

    .customer-feedback-icon.success {
        background: #dcfce7;
        color: #15803d;
    }

    .customer-feedback-icon.error {
        background: #fee2e2;
        color: #b91c1c;
    }

    .customer-feedback-heading {
        flex: 1;
        min-width: 0;
    }

    .customer-feedback-title {
        font-size: 15px;
        font-weight: 800;
        line-height: 1.5;
        color: #1e3a8a;
    }

    .customer-feedback-subtitle {
        margin-top: 3px;
        font-size: 11px;
        color: #64748b;
    }

    .customer-feedback-close {
        width: 30px;
        height: 30px;
        flex: 0 0 30px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #d6dfed;
        border-radius: 8px;
        background: #fff;
        color: #64748b;
        cursor: pointer;
        transition: background .15s ease, color .15s ease;
    }

    .customer-feedback-close:hover {
        background: #eaf0fa;
        color: #1e3a8a;
    }

    .customer-feedback-body {
        padding: 17px 21px 20px;
        font-size: 12px;
        line-height: 1.65;
    }

    .customer-feedback-list {
        display: flex;
        flex-direction: column;
        gap: 9px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .customer-feedback-message {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        color: #334b70;
    }

    .customer-feedback-message i {
        flex: 0 0 15px;
        margin-top: 3px;
        color: #64748b;
    }

    .customer-feedback-footer {
        display: flex;
        justify-content: flex-end;
        padding: 13px 21px;
        border-top: 1px solid #e5eaf2;
        background: #f3f6fc;
    }

    .customer-feedback-button {
        min-width: 85px;
        height: 35px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0 15px;
        border: 1px solid #1e3a8a;
        border-radius: 8px;
        background: #1e3a8a;
        color: #fff;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease;
    }

    .customer-feedback-button:hover {
        background: #172f70;
        border-color: #172f70;
    }

    /* =========================================================
       DARK MODE
    ========================================================= */

    .dark .customers-page .customer-field {
        background-color: var(--card, #18181b);
        color: var(--text, #f4f4f5);
    }

    .dark .customers-page .customer-table thead th {
        background: #172b50;
        color: #dbeafe;
        border-color: #30496f;
    }

    .dark .customers-page .customer-table th.customer-actions-header {
        background: #1c3155;
        border-left-color: #30496f;
    }

    .dark .customers-page .customer-table tbody tr {
        background: #1b2940;
    }

    .dark .customers-page .customer-table tbody tr:nth-child(even) {
        background: #202f49;
    }

    .dark .customers-page .customer-table tbody tr:hover {
        background: #2a4063;
    }

    .dark .customers-page .customer-table tbody td {
        color: #dbe5f4;
        border-color: #354761;
    }

    .dark .customers-page .customer-table td.customer-actions-cell {
        border-left-color: #354761;
    }

    .dark .customers-page .customer-table .customer-name {
        color: #bfdbfe;
    }

    .dark .customers-page .customer-table .customer-other-names {
        color: #d0dced;
    }

    .dark .customers-page .customer-more {
        background: #202f49;
        color: #bfdbfe;
        border-color: #405572;
    }

    .dark .customers-page .customer-more:hover {
        background: #2a4063;
        color: #fff;
        border-color: #6482a8;
    }

    .dark .customers-page .customer-more[aria-expanded="true"] {
        background: #1e3a8a;
        color: #fff;
        border-color: #3b82f6;
    }

    .dark .customer-menu {
        background: var(--card, #18181b);
        border-color: var(--line);
    }

    .dark .customer-menu-item {
        color: var(--text, #f4f4f5);
    }

    .dark .customer-menu-item:hover {
        background: #27272a;
        color: #93c5fd;
    }

    .dark .customer-feedback-modal {
        background: #1b2940;
        color: #dbe5f4;
        border-color: #354761;
    }

    .dark .customer-feedback-header,
    .dark .customer-feedback-footer {
        border-color: #354761;
    }

    .dark .customer-feedback-footer {
        background: #17263c;
    }

    .dark .customer-feedback-title {
        color: #bfdbfe;
    }

    .dark .customer-feedback-subtitle {
        color: #94a3b8;
    }

    .dark .customer-feedback-close {
        background: #202f49;
        color: #bfdbfe;
        border-color: #405572;
    }

    .dark .customer-feedback-close:hover {
        background: #2a4063;
        color: #fff;
    }

    .dark .customer-feedback-message {
        color: #d0dced;
    }

    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media (max-width: 767px) {
        .customers-page .customer-toolbar {
            padding: 13px;
        }

        .customers-page .customer-filter-form {
            align-items: flex-end;
            flex-wrap: nowrap;
            gap: 8px;
        }

        .customers-page .customer-search-group {
            flex: 1 1 auto;
            min-width: 0;
        }

        .customers-page .customer-toolbar-actions {
            flex: 0 0 auto;
            margin-left: auto;
        }

        .customers-page .customer-action-button {
            padding: 0 12px;
            font-size: 10px;
        }

        .customers-page .customer-directory-heading {
            padding: 12px 13px;
        }

        .customers-page .customer-table tbody td {
            padding: 8px 13px;
        }

        .customers-page .customer-table td.customer-actions-cell {
            padding-left: 8px;
            padding-right: 8px;
        }
    }

    @media (max-width: 420px) {
        .customers-page .customer-toolbar {
            padding: 11px;
        }

        .customers-page .customer-filter-form {
            gap: 7px;
        }

        .customers-page .customer-action-button {
            padding: 0 9px;
            gap: 5px;
            font-size: 9px;
        }

        .customers-page .customer-action-button i {
            width: 14px;
            height: 14px;
        }

        .customers-page .customer-field {
            font-size: 11px;
            padding-right: 7px;
        }

        .customers-page .search-field {
            padding-left: 30px;
        }

        .customers-page .customer-directory-heading {
            align-items: flex-start;
            flex-direction: column;
            gap: 4px;
        }

        .customer-feedback-overlay {
            padding: 14px;
        }

        .customer-feedback-header {
            padding: 16px;
        }

        .customer-feedback-body {
            padding: 15px 16px 17px;
        }

        .customer-feedback-footer {
            padding: 12px 16px;
        }
    }

    @media (max-width: 350px) {
        .customers-page .customer-action-button {
            padding: 0 7px;
            font-size: 8px;
            gap: 4px;
        }
    }
</style>

<div class="customers-page">

    <div class="app-card overflow-hidden">

        {{-- FILTERS AND DIRECTORY ACTIONS --}}
        <div class="customer-toolbar">
            <form method="GET"
                  action="{{ route('customers.index') }}"
                  class="customer-filter-form">

                <div class="customer-search-group">
                    <label class="customer-filter-label">Search customers</label>

                    <div class="relative">
                        <i data-lucide="search"
                           class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 app-muted pointer-events-none"></i>

                        <input name="search"
                               value="{{ request('search') }}"
                               class="customer-field search-field"
                               placeholder="Name, customer number, ID or phone">
                    </div>
                </div>

                @can('create customers')
                    <div class="customer-toolbar-actions">
                        <a href="{{ route('customers.create') }}"
                           class="customer-action-button customer-register">
                            <i data-lucide="user-plus" class="w-4 h-4"></i>
                            <span>Register Customer</span>
                        </a>
                    </div>
                @endcan

            </form>
        </div>

        {{-- DIRECTORY RECORD COUNT --}}
        <div class="customer-directory-heading">
            <div>
                <h2 class="customer-directory-title">Customer records</h2>
            </div>

            <div class="customer-showing">
                Showing
                <span class="font-bold">{{ $customers->firstItem() ?? 0 }}</span>
                –
                <span class="font-bold">{{ $customers->lastItem() ?? 0 }}</span>
                of
                <span class="font-bold">{{ $customers->total() }}</span>
            </div>
        </div>

        {{-- CUSTOMER TABLE --}}
        <div class="overflow-x-auto customer-table-wrapper">

            <table class="customer-table">

                {{-- All nine columns now have explicit widths --}}
                <colgroup>
                    <col style="width:11%">
                    <col style="width:13%">
                    <col style="width:15%">
                    <col style="width:11%">
                    <col style="width:11%">
                    <col style="width:12%">
                    <col style="width:12%">
                    <col style="width:7%">
                    <col style="width:8%">
                </colgroup>

                <thead>
                    <tr>
                        <th>Customer No.</th>
                        <th>First Name</th>
                        <th>Other Names</th>
                        <th>Contact</th>
                        <th>National ID</th>
                        <th>Branch</th>
                        <th>Loan Officer</th>
                        <th>Status</th>
                        <th class="customer-actions-header">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($customers as $customer)

                        <tr class="align-middle">

                            <td>
                                <span class="whitespace-nowrap">
                                    {{ $customer->customer_number ?: '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="customer-name">
                                    {{ $customer->first_name ?: '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="customer-other-names">
                                    {{ trim(implode(' ', array_filter([
                                        $customer->middle_name,
                                        $customer->last_name,
                                    ]))) ?: '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="font-medium whitespace-nowrap">
                                    {{ $customer->phone ?: '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="whitespace-nowrap">
                                    {{ $customer->national_id ?: '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="font-medium">
                                    {{ $customer->branch?->name ?? '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="font-medium">
                                    {{ $customer->loanOfficer?->name ?? 'Unassigned' }}
                                </span>
                            </td>

                            <td>
                                @if($customer->blacklisted)
                                    <span class="customer-status bg-red-100 text-red-700">
                                        <span class="customer-status-dot bg-red-600"></span>
                                        Blacklisted
                                    </span>
                                @elseif(!$customer->is_active)
                                    <span class="customer-status bg-gray-100 text-gray-700">
                                        <span class="customer-status-dot bg-gray-500"></span>
                                        Inactive
                                    </span>
                                @else
                                    <span class="customer-status bg-green-100 text-green-700">
                                        <span class="customer-status-dot bg-green-600"></span>
                                        Active
                                    </span>
                                @endif
                            </td>

                            {{-- ACTIONS --}}
                            <td class="customer-actions-cell">

                                <div class="customer-actions-wrapper">

                                    <div class="customer-actions-trigger-wrap"
                                         x-data="{
                                            open: false,

                                            showMenu() {
                                                this.open = true;

                                                this.$nextTick(() => {
                                                    const trigger = this.$refs.trigger;
                                                    const menu = this.$refs.menu;

                                                    if (!trigger || !menu) return;

                                                    const rect = trigger.getBoundingClientRect();
                                                    const menuWidth = 225;
                                                    const menuHeight = menu.offsetHeight;
                                                    const gap = 8;
                                                    const margin = 12;

                                                    const left = Math.max(
                                                        margin,
                                                        Math.min(
                                                            rect.right - menuWidth,
                                                            window.innerWidth - menuWidth - margin
                                                        )
                                                    );

                                                    const spaceBelow = window.innerHeight - rect.bottom;

                                                    const top = spaceBelow >= menuHeight + gap
                                                        ? rect.bottom + gap
                                                        : Math.max(
                                                            margin,
                                                            rect.top - menuHeight - gap
                                                        );

                                                    menu.style.left = left + 'px';
                                                    menu.style.top = top + 'px';
                                                });
                                            }
                                         }"
                                         @keydown.escape.window="open = false"
                                         @scroll.window="open = false">

                                        <button type="button"
                                                x-ref="trigger"
                                                class="customer-more"
                                                @click="open ? open = false : showMenu()"
                                                :aria-expanded="open.toString()"
                                                aria-haspopup="true"
                                                aria-label="Customer actions"
                                                title="Customer actions">

                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 viewBox="0 0 24 24"
                                                 fill="currentColor"
                                                 aria-hidden="true">
                                                <circle cx="12" cy="5" r="1.8"></circle>
                                                <circle cx="12" cy="12" r="1.8"></circle>
                                                <circle cx="12" cy="19" r="1.8"></circle>
                                            </svg>
                                        </button>

                                        <template x-teleport="body">

                                            <div x-cloak
                                                 x-show="open"
                                                 x-ref="menu"
                                                 x-transition:enter="transition ease-out duration-100"
                                                 x-transition:enter-start="opacity-0 scale-95"
                                                 x-transition:enter-end="opacity-100 scale-100"
                                                 x-transition:leave="transition ease-in duration-75"
                                                 x-transition:leave-start="opacity-100 scale-100"
                                                 x-transition:leave-end="opacity-0 scale-95"
                                                 class="customer-menu"
                                                 @click.outside="open = false">

                                                <a href="{{ route('customers.show', $customer) }}"
                                                   class="customer-menu-item">
                                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                                    <span>View Customer</span>
                                                </a>

                                                @can('edit customers')

                                                    <a href="{{ route('customers.edit', $customer) }}"
                                                       class="customer-menu-item">
                                                        <i data-lucide="pencil" class="w-4 h-4"></i>
                                                        <span>Edit Customer</span>
                                                    </a>

                                                    <div class="customer-menu-divider"></div>

                                                    <form method="POST"
                                                          action="{{ route('customers.toggle', $customer) }}"
                                                          onsubmit="return confirm('Change this customer account status?')">

                                                        @csrf
                                                        @method('PATCH')

                                                        <button type="submit"
                                                                class="customer-menu-item {{ $customer->is_active ? 'customer-menu-danger' : 'customer-menu-success' }}">

                                                            @if($customer->is_active)
                                                                <i data-lucide="user-minus" class="w-4 h-4"></i>
                                                                <span>Deactivate Customer</span>
                                                            @else
                                                                <i data-lucide="user-check" class="w-4 h-4"></i>
                                                                <span>Activate Customer</span>
                                                            @endif

                                                        </button>
                                                    </form>

                                                @endcan

                                            </div>

                                        </template>

                                    </div>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="px-5 py-12 text-center">

                                <div class="mx-auto mb-3 h-12 w-12 rounded-lg flex items-center justify-center"
                                     style="background:var(--bg)">
                                    <i data-lucide="users" class="w-6 h-6 app-muted"></i>
                                </div>

                                <p class="font-bold text-sm">No customers found</p>

                                <p class="app-muted text-xs mt-1">
                                    Try changing your filters.
                                </p>

                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if($customers->hasPages())
            <div class="px-5 py-3 border-t"
                 style="border-color:var(--line)">
                {{ $customers->links() }}
            </div>
        @endif

    </div>

</div>

{{-- DISMISSIBLE FEEDBACK MODAL --}}
@if($customerShowFeedback)

    <div x-data="{ open: true }"
         x-cloak
         x-show="open"
         x-transition.opacity.duration.200ms
         class="customer-feedback-overlay"
         role="presentation"
         @keydown.escape.window="open = false"
         @click.self="open = false">

        <section class="customer-feedback-modal"
                 role="alertdialog"
                 aria-modal="true"
                 aria-labelledby="customer-feedback-title"
                 aria-describedby="customer-feedback-description"
                 tabindex="-1"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0">

            <div class="customer-feedback-header">

                <div class="customer-feedback-icon {{ $customerFeedbackType }}">
                    @if($customerFeedbackType === 'success')
                        <i data-lucide="check-circle" class="w-5 h-5"></i>
                    @else
                        <i data-lucide="alert-circle" class="w-5 h-5"></i>
                    @endif
                </div>

                <div class="customer-feedback-heading">
                    <h2 id="customer-feedback-title"
                        class="customer-feedback-title">
                        {{ $customerFeedbackTitle }}
                    </h2>

                    <p class="customer-feedback-subtitle">
                        @if($customerFeedbackType === 'success')
                            Your request has been completed.
                        @else
                            Please review the message{{ count($customerFeedbackMessages) === 1 ? '' : 's' }} below.
                        @endif
                    </p>
                </div>

                <button type="button"
                        class="customer-feedback-close"
                        @click="open = false"
                        aria-label="Close message"
                        title="Close">

                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>

            </div>

            <div class="customer-feedback-body"
                 id="customer-feedback-description">

                <ul class="customer-feedback-list">

                    @foreach($customerFeedbackMessages as $feedbackMessage)

                        <li class="customer-feedback-message">
                            @if($customerFeedbackType === 'success')
                                <i data-lucide="check" class="w-4 h-4"></i>
                            @else
                                <i data-lucide="alert-circle" class="w-4 h-4"></i>
                            @endif

                            <span>{{ $feedbackMessage }}</span>
                        </li>

                    @endforeach

                </ul>

            </div>

            <div class="customer-feedback-footer">

                <button type="button"
                        class="customer-feedback-button"
                        @click="open = false">

                    {{ $customerFeedbackType === 'success' ? 'Done' : 'Close' }}

                </button>

            </div>

        </section>

    </div>

@endif

@endsection