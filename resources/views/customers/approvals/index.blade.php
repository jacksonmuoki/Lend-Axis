
@extends('layouts.app')

@section('title', 'Customer Approvals')
@section('page-title', 'Customer Approvals')
@section('page-description', 'Review customer registrations and approve eligible customers.')

@section('content')

@php
    $filter = $filter ?? request('filter', 'pending');

    $approvalStatus = [
        'pending' => 'Pending',
        'approved' => 'Approved',
        'rejected' => 'Rejected',
        'all' => 'All customers',
    ];
@endphp

<style>
    /* =========================================================
       LENDAXIS CUSTOMER APPROVALS
    ========================================================= */

    .approvals-page {
        --approval-navy: #1e3a8a;
        --approval-navy-dark: #172f70;
        --approval-text: #172033;
        --approval-muted: #64748b;
        --approval-border: #dbe2ea;
        --approval-surface: #ffffff;
        --approval-subtle: #f8fafc;
        --approval-radius: 8px;
        color: var(--approval-text);
    }

    .approvals-page,
    .approvals-page * {
        box-sizing: border-box;
    }

    .approvals-page .approval-card {
        min-width: 0;
        background: var(--approval-surface);
        border: 1px solid var(--approval-border);
        border-radius: var(--approval-radius);
        box-shadow: none !important;
    }

    .approvals-page .approval-heading {
        color: var(--approval-text);
        font-size: 17px;
        font-weight: 800;
        letter-spacing: -.02em;
    }

    .approvals-page .approval-subheading {
        margin-top: 4px;
        color: var(--approval-muted);
        font-size: 12px;
        line-height: 1.5;
    }

    /* Filters */

    .approvals-page .approval-toolbar {
        display: flex;
        flex-direction: row;
        align-items: center;
        flex-wrap: nowrap;
        gap: 8px;
        width: 100%;
        max-width: 510px;
        min-width: 0;
    }

    .approvals-page .approval-search-wrap {
        position: relative;
        flex: 1 1 220px;
        min-width: 110px;
    }

    .approvals-page .approval-search-icon {
        position: absolute;
        top: 50%;
        left: 11px;
        width: 14px;
        height: 14px;
        transform: translateY(-50%);
        color: #94a3b8;
        pointer-events: none;
    }

    .approvals-page .approval-field {
        display: block;
        width: 100%;
        min-width: 0;
        height: 38px;
        min-height: 38px;
        padding: 0 11px;
        border: 1px solid #cbd5e1;
        border-radius: var(--approval-radius);
        background: #ffffff;
        color: #334155;
        font-size: 12px;
        font-weight: 500;
        outline: none;
        box-shadow: none !important;
        transition: border-color .15s ease, background-color .15s ease;
    }

    .approvals-page .approval-search {
        padding-left: 36px;
    }

    .approvals-page .approval-field::placeholder {
        color: #94a3b8;
        font-weight: 400;
    }

    .approvals-page .approval-field:hover {
        border-color: #94a3b8;
    }

    .approvals-page .approval-field:focus,
    .approvals-page .approval-field:focus-visible {
        border: 1px solid var(--approval-navy) !important;
        outline: none !important;
        box-shadow: none !important;
    }

    .approvals-page .approval-filter {
        flex: 0 0 145px;
        width: 145px;
    }

    /* Custom status dropdown */

    .approvals-page .approval-select {
        position: relative;
        width: 100%;
    }

    .approvals-page .approval-select-trigger {
        display: flex;
        width: 100%;
        height: 38px;
        min-height: 38px;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 0 11px;
        border: 1px solid #cbd5e1;
        border-radius: var(--approval-radius);
        background: #ffffff;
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

    .approvals-page .approval-select-trigger:hover {
        border-color: #94a3b8;
    }

    .approvals-page .approval-select-trigger:focus,
    .approvals-page .approval-select-trigger:focus-visible,
    .approvals-page .approval-select.open .approval-select-trigger {
        border: 1px solid var(--approval-navy) !important;
        outline: none !important;
        box-shadow: none !important;
    }

    .approvals-page .approval-select-label {
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .approvals-page .approval-select-arrow {
        flex-shrink: 0;
        color: #64748b;
        transition: transform .15s ease;
    }

    .approvals-page .approval-select.open .approval-select-arrow {
        transform: rotate(180deg);
        color: var(--approval-navy);
    }

    .approvals-page .approval-select-menu {
        position: absolute;
        z-index: 100;
        top: calc(100% + 5px);
        left: 0;
        width: 100%;
        max-height: 235px;
        overflow-y: auto;
        padding: 5px;
        border: 1px solid var(--approval-navy);
        border-radius: 7px;
        background: #ffffff;
        box-shadow: none !important;
    }

    .approvals-page .approval-select-menu[hidden] {
        display: none !important;
    }

    .approvals-page .approval-select-option {
        display: flex;
        width: 100%;
        min-height: 35px;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 7px 9px;
        border: 1px solid transparent;
        border-radius: 5px;
        background: #ffffff;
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

    .approvals-page .approval-select-option:hover,
    .approvals-page .approval-select-option:focus-visible,
    .approvals-page .approval-select-option.selected {
        background: #eff4ff;
        color: var(--approval-navy);
        outline: none;
    }

    .approvals-page .approval-select-option.selected {
        font-weight: 800;
    }

    .approvals-page .approval-option-check {
        display: none;
        flex-shrink: 0;
        color: var(--approval-navy);
    }

    .approvals-page .approval-select-option.selected .approval-option-check {
        display: block;
    }

    /* Buttons */

    .approvals-page .approval-button {
        display: inline-flex;
        min-height: 38px;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 0 13px;
        border: 1px solid transparent;
        border-radius: var(--approval-radius);
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
        cursor: pointer;
        text-decoration: none;
        box-shadow: none !important;
        transition: background-color .15s ease, border-color .15s ease, color .15s ease;
    }

    .approvals-page .approval-button:focus-visible {
        outline: 2px solid var(--approval-navy);
        outline-offset: 2px;
    }

    .approvals-page .btn-navy {
        color: #ffffff;
        background: var(--approval-navy);
        border-color: var(--approval-navy);
    }

    .approvals-page .btn-navy:hover {
        background: var(--approval-navy-dark);
        border-color: var(--approval-navy-dark);
    }

    .approvals-page .btn-approve {
        color: #166534;
        background: #f0fdf4;
        border-color: #bbf7d0;
    }

    .approvals-page .btn-approve:hover {
        color: #ffffff;
        background: #15803d;
        border-color: #15803d;
    }

    .approvals-page .btn-reject {
        color: #b91c1c;
        background: #fef2f2;
        border-color: #fecaca;
    }

    .approvals-page .btn-reject:hover {
        color: #ffffff;
        background: #b91c1c;
        border-color: #b91c1c;
    }

    .approvals-page .approval-button:disabled {
        opacity: .4;
        cursor: not-allowed;
    }

    /* Table */

    .approvals-page .approval-table-wrap {
        position: relative;
        width: 100%;
        overflow-x: auto;
        scrollbar-width: thin;
        scrollbar-color: #b8c7dc #f1f5fb;
    }

    .approvals-page .approval-table {
        width: 100%;
        min-width: 1850px;
        border-collapse: separate;
        border-spacing: 0;
        table-layout: fixed;
        text-align: left;
    }

    .approvals-page .approval-table thead th {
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

    .approvals-page .approval-table tbody tr {
        background: #f3f6fc;
        transition: background-color .12s ease;
    }

    .approvals-page .approval-table tbody tr:nth-child(even) {
        background: #eaf0fa;
    }

    .approvals-page .approval-table tbody tr:hover {
        background: #dce7f8;
    }

    .approvals-page .approval-table tbody td {
        padding: 12px 13px;
        border-bottom: 1px solid #d6dfed;
        color: #243653;
        font-size: 11px;
        font-weight: 500;
        vertical-align: middle;
        overflow-wrap: anywhere;
    }

    .approvals-page .approval-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .approvals-page .customer-number {
        color: var(--approval-navy);
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .approvals-page .customer-primary {
        color: #243653;
        font-size: 11px;
        font-weight: 800;
    }

    .approvals-page .customer-table-value {
        color: #243653;
        font-size: 11px;
        font-weight: 600;
    }

    .approvals-page .customer-table-muted {
        color: #64748b;
        font-size: 11px;
    }

    /* Guarantor count */

    .approvals-page .guarantor-active,
    .approvals-page .guarantor-missing {
        display: inline-flex;
        min-height: 23px;
        align-items: center;
        gap: 5px;
        padding: 3px 8px;
        border: 1px solid #bbf7d0;
        border-radius: 5px;
        background: #f0fdf4;
        color: #15803d;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .approvals-page .guarantor-missing {
        border-color: #fecaca;
        background: #fef2f2;
        color: #b91c1c;
    }

    /* Status labels */

    .approvals-page .approval-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 5px 9px;
        border: 1px solid transparent;
        border-radius: 5px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .approvals-page .status-pending {
        color: #92400e;
        background: #fffbeb;
        border-color: #fde68a;
    }

    .approvals-page .status-approved {
        color: #166534;
        background: #f0fdf4;
        border-color: #bbf7d0;
    }

    .approvals-page .status-rejected {
        color: #991b1b;
        background: #fef2f2;
        border-color: #fecaca;
    }

    /* =========================================================
       THREE-DOT ACTION MENU
       Fixed positioning prevents clipping by table overflow.
    ========================================================= */

    .approvals-page .approval-action-cell {
        position: relative;
        text-align: right;
        overflow: visible !important;
    }

    .approvals-page .approval-menu {
        position: relative;
        display: inline-block;
        text-align: left;
    }

    .approvals-page .approval-menu-trigger {
        display: inline-flex;
        width: 34px;
        height: 34px;
        align-items: center;
        justify-content: center;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        background: #ffffff;
        color: #475569;
        cursor: pointer;
        list-style: none;
        outline: none;
        transition: background-color .15s ease, border-color .15s ease, color .15s ease;
    }

    .approvals-page .approval-menu-trigger::-webkit-details-marker {
        display: none;
    }

    .approvals-page .approval-menu-trigger::marker {
        content: '';
    }

    .approvals-page .approval-menu-trigger:hover,
    .approvals-page .approval-menu[open] .approval-menu-trigger {
        border-color: var(--approval-navy);
        background: #eff4ff;
        color: var(--approval-navy);
    }

    .approvals-page .approval-menu-trigger:focus-visible {
        border-color: var(--approval-navy);
        outline: 2px solid var(--approval-navy);
        outline-offset: 2px;
    }

    .approvals-page .approval-menu-trigger svg {
        width: 18px;
        height: 18px;
    }

    .approvals-page .approval-menu-content {
        position: fixed;
        z-index: 99999;
        display: none;
        width: 190px;
        max-width: calc(100vw - 16px);
        max-height: calc(100vh - 16px);
        overflow-y: auto;
        padding: 5px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #ffffff;
        box-shadow: 0 8px 20px rgba(15, 23, 42, .16);
    }

    .approvals-page .approval-menu[open] .approval-menu-content {
        display: block;
    }

    .approvals-page .approval-menu-item {
        display: flex;
        width: 100%;
        min-height: 36px;
        align-items: center;
        gap: 9px;
        padding: 8px 10px;
        border: 0;
        border-radius: 5px;
        background: transparent;
        color: #334155;
        font-size: 12px;
        font-weight: 600;
        text-align: left;
        text-decoration: none;
        cursor: pointer;
        transition: background-color .12s ease, color .12s ease;
    }

    .approvals-page .approval-menu-item:hover,
    .approvals-page .approval-menu-item:focus-visible {
        background: #eff4ff;
        color: var(--approval-navy);
        outline: none;
    }

    .approvals-page .approval-menu-item.approve-item {
        color: #15803d;
    }

    .approvals-page .approval-menu-item.approve-item:hover,
    .approvals-page .approval-menu-item.approve-item:focus-visible {
        background: #f0fdf4;
        color: #166534;
    }

    .approvals-page .approval-menu-item.reject-item {
        color: #b91c1c;
    }

    .approvals-page .approval-menu-item.reject-item:hover,
    .approvals-page .approval-menu-item.reject-item:focus-visible {
        background: #fef2f2;
        color: #991b1b;
    }

    .approvals-page .approval-menu-item:disabled {
        opacity: .4;
        cursor: not-allowed;
        background: transparent;
    }

    .approvals-page .approval-menu-item svg {
        width: 15px;
        height: 15px;
        flex-shrink: 0;
    }

    .approvals-page .approval-menu-divider {
        height: 1px;
        margin: 4px 2px;
        background: #e2e8f0;
    }

    .approvals-page .reject-form {
        width: 230px;
        max-width: 100%;
        margin-top: 9px;
        margin-left: auto;
        text-align: left;
    }

    .approvals-page .reject-form textarea {
        height: auto;
        min-height: 76px;
        padding: 9px 11px;
        resize: vertical;
    }

    .approvals-page .reject-form .approval-button {
        width: 100%;
        margin-top: 7px;
    }

    .approvals-page .reject-form[hidden] {
        display: none !important;
    }

    /* Empty state */

    .approvals-page .approval-empty {
        padding: 48px 20px !important;
        text-align: center;
    }

    .approvals-page .approval-empty-title {
        color: var(--approval-text);
        font-size: 13px;
        font-weight: 800;
    }

    .approvals-page .approval-empty-description {
        margin-top: 5px;
        color: var(--approval-muted);
        font-size: 12px;
    }

    /* Pagination */

    .approvals-page nav[role="navigation"] {
        font-size: 12px;
    }

    .approvals-page nav[role="navigation"] a,
    .approvals-page nav[role="navigation"] span {
        box-shadow: none !important;
    }

    /* Dark mode */

    .dark .approvals-page {
        --approval-text: #e2e8f0;
        --approval-muted: #94a3b8;
        --approval-border: #334155;
        --approval-surface: #172033;
        --approval-subtle: #202c40;
        color: var(--approval-text);
    }

    .dark .approvals-page .approval-card {
        background: var(--approval-surface);
        border-color: var(--approval-border);
    }

    .dark .approvals-page .approval-field,
    .dark .approvals-page .approval-select-trigger {
        background: #111c2e;
        border-color: #475569;
        color: #e2e8f0;
    }

    .dark .approvals-page .approval-field::placeholder {
        color: #64748b;
    }

    .dark .approvals-page .approval-field:focus,
    .dark .approvals-page .approval-field:focus-visible,
    .dark .approvals-page .approval-select-trigger:focus,
    .dark .approvals-page .approval-select-trigger:focus-visible,
    .dark .approvals-page .approval-select.open .approval-select-trigger {
        border-color: #8eaff0 !important;
    }

    .dark .approvals-page .approval-select-menu {
        background: #172033;
        border-color: #8eaff0;
    }

    .dark .approvals-page .approval-select-option {
        background: #172033;
        color: #cbd5e1;
    }

    .dark .approvals-page .approval-select-option:hover,
    .dark .approvals-page .approval-select-option:focus-visible,
    .dark .approvals-page .approval-select-option.selected {
        background: #263a5b;
        color: #bfdbfe;
    }

    .dark .approvals-page .approval-option-check {
        color: #bfdbfe;
    }

    .dark .approvals-page .approval-table-wrap {
        scrollbar-color: #475569 #172033;
    }

    .dark .approvals-page .approval-table thead th {
        background: #172b50;
        border-color: #334155;
        color: #dbe5f4;
    }

    .dark .approvals-page .approval-table tbody tr {
        background: #1b2940;
    }

    .dark .approvals-page .approval-table tbody tr:nth-child(even) {
        background: #202f49;
    }

    .dark .approvals-page .approval-table tbody tr:hover {
        background: #2a4063;
    }

    .dark .approvals-page .approval-table tbody td {
        border-color: #34445e;
        color: #dbe5f4;
    }

    .dark .approvals-page .customer-primary,
    .dark .approvals-page .customer-table-value {
        color: #e2e8f0;
    }

    .dark .approvals-page .customer-table-muted {
        color: #94a3b8;
    }

    .dark .approvals-page .customer-number {
        color: #93b4f5;
    }

    .dark .approvals-page .guarantor-active {
        color: #6ee7b7;
        background: #052e16;
        border-color: #166534;
    }

    .dark .approvals-page .guarantor-missing {
        color: #fca5a5;
        background: #450a0a;
        border-color: #991b1b;
    }

    .dark .approvals-page .status-pending {
        color: #fcd34d;
        background: #422006;
        border-color: #78350f;
    }

    .dark .approvals-page .status-approved {
        color: #86efac;
        background: #052e16;
        border-color: #166534;
    }

    .dark .approvals-page .status-rejected {
        color: #fca5a5;
        background: #450a0a;
        border-color: #991b1b;
    }

    .dark .approvals-page .approval-menu-trigger {
        color: #cbd5e1;
        background: #111c2e;
        border-color: #475569;
    }

    .dark .approvals-page .approval-menu-trigger:hover,
    .dark .approvals-page .approval-menu[open] .approval-menu-trigger {
        color: #bfdbfe;
        background: #263a5b;
        border-color: #8eaff0;
    }

    .dark .approvals-page .approval-menu-content {
        background: #172033;
        border-color: #475569;
        box-shadow: 0 8px 20px rgba(0, 0, 0, .3);
    }

    .dark .approvals-page .approval-menu-item {
        color: #cbd5e1;
    }

    .dark .approvals-page .approval-menu-item:hover,
    .dark .approvals-page .approval-menu-item:focus-visible {
        background: #263a5b;
        color: #bfdbfe;
    }

    .dark .approvals-page .approval-menu-item.approve-item {
        color: #86efac;
    }

    .dark .approvals-page .approval-menu-item.approve-item:hover,
    .dark .approvals-page .approval-menu-item.approve-item:focus-visible {
        background: #052e16;
        color: #bbf7d0;
    }

    .dark .approvals-page .approval-menu-item.reject-item {
        color: #fca5a5;
    }

    .dark .approvals-page .approval-menu-item.reject-item:hover,
    .dark .approvals-page .approval-menu-item.reject-item:focus-visible {
        background: #450a0a;
        color: #fecaca;
    }

    .dark .approvals-page .approval-menu-divider {
        background: #334155;
    }

    /* Responsive */

    @media (max-width: 1023px) {
        .approvals-page .approval-toolbar {
            max-width: 100%;
        }
    }

    @media (max-width: 640px) {
        .approvals-page .approval-toolbar {
            flex-wrap: wrap;
            max-width: 100%;
        }

        .approvals-page .approval-search-wrap {
            flex: 1 1 100%;
        }

        .approvals-page .approval-filter {
            flex: 1 1 145px;
            width: auto;
        }

        .approvals-page .approval-table {
            min-width: 1850px;
        }

        .approvals-page .approval-select-menu {
            max-height: 200px;
        }
    }
</style>

<div class="approvals-page space-y-5">

    <div class="approval-card p-4 sm:p-5">

        {{-- Heading and filters --}}
        <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">

            <div class="min-w-0">
                <h2 class="approval-heading">Customer Pending Approval</h2>
            </div>

            <form method="GET"
                  class="approval-toolbar"
                  action="{{ url()->current() }}">

                <div class="approval-search-wrap">
                    <i data-lucide="search" class="approval-search-icon"></i>

                    <input
                        type="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search customer..."
                        class="approval-field approval-search"
                        aria-label="Search customers"
                    >
                </div>

            </form>

        </div>

        {{-- Customer table --}}
        <div class="approval-table-wrap mt-5">

            <table class="approval-table">

                <colgroup>
                    <col style="width:130px">
                    <col style="width:145px">
                    <col style="width:180px">
                    <col style="width:135px">
                    <col style="width:145px">
                    <col style="width:190px">
                    <col style="width:145px">
                    <col style="width:150px">
                    <col style="width:155px">
                    <col style="width:130px">
                    <col style="width:150px">
                    <col style="width:240px">
                </colgroup>

                <thead>
                    <tr>
                        <th>Customer No.</th>
                        <th>First Name</th>
                        <th>Other Names</th>
                        <th>Phone</th>
                        <th>National ID</th>
                        <th>Email Address</th>
                        <th>Branch</th>
                        <th>Loan Officer</th>
                        <th>Guarantors</th>
                        <th>Submitted Date</th>
                        <th>Submitted By</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($customers as $customer)

                        @php
                            $otherNames = collect([
                                $customer->middle_name,
                                $customer->last_name,
                            ])->filter(fn ($name) => filled($name))->implode(' ');

                            $activeGuarantorsCount = (int) ($customer->active_guarantors_count ?? 0);
                        @endphp

                        <tr>

                            <td>
                                <span class="customer-number">
                                    {{ $customer->customer_number ?: '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="customer-primary">
                                    {{ $customer->first_name ?: '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="customer-table-value">
                                    {{ $otherNames ?: '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="customer-table-value">
                                    {{ $customer->phone ?: '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="customer-table-value">
                                    {{ $customer->national_id ?: '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="customer-table-value">
                                    {{ $customer->email ?: '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="customer-table-value">
                                    {{ $customer->branch?->name ?? '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="customer-table-value">
                                    {{ $customer->loanOfficer?->name ?? '—' }}
                                </span>
                            </td>

                            <td>
                                @if ($activeGuarantorsCount > 0)
                                    <span class="guarantor-active">
                                        {{ $activeGuarantorsCount }} Active
                                    </span>
                                @else
                                    <span class="guarantor-missing">
                                        0 Active
                                    </span>
                                @endif
                            </td>

                            <td>
                                <span class="customer-table-value">
                                    {{ $customer->created_at?->format('d M Y') ?? '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="customer-table-value">
                                    {{ $customer->createdBy?->name ?? 'Unknown' }}
                                </span>
                            </td>

                            {{-- Actions --}}
                            <td class="approval-action-cell">

                                @if($customer->approval_status === 'pending')

                                    @if(auth()->user()->can('approve customers') || auth()->user()->can('reject customers'))

                                        <details class="approval-menu">

                                            <summary
                                                class="approval-menu-trigger"
                                                aria-label="Customer actions"
                                                title="Customer actions"
                                            >
                                                <i data-lucide="ellipsis-vertical"></i>
                                            </summary>

                                            <div class="approval-menu-content">

                                                @can('approve customers')

                                                    @php
                                                        $cannotApproveOwnCustomer = (int) $customer->created_by === (int) auth()->id();
                                                        $missingActiveGuarantor = $activeGuarantorsCount < 1;
                                                        $approvalDisabled = $cannotApproveOwnCustomer || $missingActiveGuarantor;
                                                    @endphp

                                                    <form
                                                        method="POST"
                                                        action="{{ route('customer-approvals.approve', $customer) }}"
                                                        onsubmit="return confirm('Approve this customer registration?')"
                                                    >
                                                        @csrf
                                                        @method('PATCH')

                                                        <button
                                                            type="submit"
                                                            class="approval-menu-item approve-item"
                                                            @disabled($approvalDisabled)
                                                            title="{{ $cannotApproveOwnCustomer
                                                                ? 'You cannot approve a customer you registered.'
                                                                : ($missingActiveGuarantor
                                                                    ? 'At least one active guarantor is required.'
                                                                    : 'Approve customer') }}"
                                                        >
                                                            <i data-lucide="check-circle"></i>
                                                            <span>Approve Customer</span>
                                                        </button>
                                                    </form>

                                                @endcan

                                                @can('approve customers')
                                                    @can('reject customers')
                                                        <div class="approval-menu-divider"></div>
                                                    @endcan
                                                @endcan

                                                @can('reject customers')

                                                    <button
                                                        type="button"
                                                        class="approval-menu-item reject-item"
                                                        data-reject-toggle="reject-{{ $customer->id }}"
                                                    >
                                                        <i data-lucide="x-circle"></i>
                                                        <span>Reject Customer</span>
                                                    </button>

                                                @endcan

                                            </div>

                                        </details>

                                        @can('reject customers')
                                            <form
                                                id="reject-{{ $customer->id }}"
                                                method="POST"
                                                action="{{ route('customer-approvals.reject', $customer) }}"
                                                class="reject-form"
                                                hidden
                                                onsubmit="return confirm('Reject this customer registration? Please confirm that the rejection reason is correct.')"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <label
                                                    for="rejection-reason-{{ $customer->id }}"
                                                    class="mb-1 block text-xs font-bold"
                                                >
                                                    Rejection Reason
                                                </label>

                                                <textarea
                                                    id="rejection-reason-{{ $customer->id }}"
                                                    name="rejection_reason"
                                                    required
                                                    minlength="5"
                                                    maxlength="2000"
                                                    rows="3"
                                                    placeholder="Explain why this customer is rejected..."
                                                    class="approval-field"
                                                ></textarea>

                                                <button type="submit" class="approval-button btn-reject">
                                                    <i data-lucide="check" class="h-3.5 w-3.5"></i>
                                                    Confirm Rejection
                                                </button>
                                            </form>
                                        @endcan

                                    @else

                                        <span class="customer-table-muted">No actions available</span>

                                    @endif

                                @else

                                    <span class="approval-status
                                        {{ $customer->approval_status === 'approved'
                                            ? 'status-approved'
                                            : 'status-rejected' }}"
                                    >
                                        @if($customer->approval_status === 'approved')
                                            <i data-lucide="check-circle" class="h-3.5 w-3.5"></i>
                                        @else
                                            <i data-lucide="x-circle" class="h-3.5 w-3.5"></i>
                                        @endif

                                        {{ ucfirst($customer->approval_status) }}
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="12" class="approval-empty">

                                <div class="mx-auto mb-3 flex h-11 w-11 items-center justify-center rounded-lg bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-300">
                                    <i data-lucide="users" class="h-5 w-5"></i>
                                </div>

                                <div class="approval-empty-title">
                                    No customer registrations found
                                </div>

                                <p class="approval-empty-description">
                                    There are no customers matching the selected filter.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if($customers->hasPages())
            <div class="mt-5 border-t pt-4" style="border-color:var(--approval-border)">
                {{ $customers->withQueryString()->links() }}
            </div>
        @endif

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const page = document.querySelector('.approvals-page');

    if (!page) {
        return;
    }

    /* =========================================================
       EXISTING CUSTOM STATUS DROPDOWNS
    ========================================================= */

    const dropdowns = Array.from(
        page.querySelectorAll('[data-approval-select]')
    );

    dropdowns.forEach(function (dropdown) {

        const trigger = dropdown.querySelector('.approval-select-trigger');
        const menu = dropdown.querySelector('.approval-select-menu');
        const hiddenInput = dropdown.querySelector('input[type="hidden"]');
        const label = dropdown.querySelector('.approval-select-label');
        const options = Array.from(
            dropdown.querySelectorAll('.approval-select-option')
        );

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
            dropdowns.forEach(function (other) {
                if (other === dropdown) {
                    return;
                }

                const otherMenu = other.querySelector('.approval-select-menu');
                const otherTrigger = other.querySelector('.approval-select-trigger');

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

    /* =========================================================
       THREE-DOT CUSTOMER ACTION MENUS
       Calculate viewport position to prevent table clipping.
    ========================================================= */

    const actionMenus = Array.from(
        page.querySelectorAll('.approval-menu')
    );

    function getMenuContent(menu) {
        return menu.querySelector('.approval-menu-content');
    }

    function getMenuTrigger(menu) {
        return menu.querySelector('.approval-menu-trigger');
    }

    function positionActionMenu(menu) {

        if (!menu || !menu.open) {
            return;
        }

        const trigger = getMenuTrigger(menu);
        const content = getMenuContent(menu);

        if (!trigger || !content) {
            return;
        }

        const triggerRect = trigger.getBoundingClientRect();

        /*
         * Reset vertical position before measuring the menu.
         */
        content.style.left = '0px';
        content.style.top = '0px';

        const menuRect = content.getBoundingClientRect();

        const viewportWidth = document.documentElement.clientWidth;
        const viewportHeight = document.documentElement.clientHeight;
        const edgeGap = 8;
        const triggerGap = 6;

        /*
         * Align the right edge of the menu with the right edge
         * of the three-dot trigger.
         */
        let left = triggerRect.right - menuRect.width;

        /*
         * Keep the menu inside the horizontal viewport.
         */
        left = Math.max(
            edgeGap,
            Math.min(left, viewportWidth - menuRect.width - edgeGap)
        );

        /*
         * Prefer opening below the trigger.
         */
        let top = triggerRect.bottom + triggerGap;

        /*
         * If there is insufficient space below, open above.
         */
        if (top + menuRect.height > viewportHeight - edgeGap) {
            top = triggerRect.top - menuRect.height - triggerGap;
        }

        /*
         * Final vertical boundary protection.
         */
        top = Math.max(
            edgeGap,
            Math.min(top, viewportHeight - menuRect.height - edgeGap)
        );

        content.style.left = `${left}px`;
        content.style.top = `${top}px`;
    }

    function closeActionMenus(except = null) {

        actionMenus.forEach(function (menu) {

            if (menu === except) {
                return;
            }

            menu.open = false;

            const content = getMenuContent(menu);

            if (content) {
                content.style.left = '';
                content.style.top = '';
            }
        });
    }

    actionMenus.forEach(function (menu) {

        menu.addEventListener('toggle', function () {

            if (menu.open) {

                closeActionMenus(menu);

                /*
                 * Wait until the browser has displayed the menu,
                 * then calculate its actual dimensions and position.
                 */
                requestAnimationFrame(function () {
                    positionActionMenu(menu);
                });

            } else {

                const content = getMenuContent(menu);

                if (content) {
                    content.style.left = '';
                    content.style.top = '';
                }
            }
        });

        menu.addEventListener('click', function (event) {

            const rejectButton = event.target.closest('[data-reject-toggle]');

            if (!rejectButton) {
                return;
            }

            const formId = rejectButton.dataset.rejectToggle;
            const rejectForm = document.getElementById(formId);

            if (!rejectForm) {
                return;
            }

            event.preventDefault();

            const willOpen = rejectForm.hidden;

            /*
             * Close the action menu after selecting Reject.
             */
            menu.open = false;

            /*
             * Open or close the corresponding rejection form.
             */
            rejectForm.hidden = !willOpen;

            if (willOpen) {

                const textarea = rejectForm.querySelector('textarea');

                requestAnimationFrame(function () {
                    textarea?.focus();
                });
            }
        });

    });

    /*
     * Close action menus when clicking outside.
     */
    document.addEventListener('click', function (event) {

        if (!event.target.closest('.approval-menu')) {
            closeActionMenus();
        }

    });

    /*
     * Close menus with Escape.
     */
    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {
            closeActionMenus();
        }

    });

    /*
     * Close the open menu when the page or table scrolls.
     * This prevents a menu from remaining detached from its button.
     */
    window.addEventListener('scroll', function () {
        closeActionMenus();
    }, true);

    /*
     * Close menus on viewport resize.
     */
    window.addEventListener('resize', function () {
        closeActionMenus();
    });

    /* =========================================================
       EXISTING CUSTOM DROPDOWN ESCAPE HANDLING
    ========================================================= */

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {

            dropdowns.forEach(function (dropdown) {

                const menu = dropdown.querySelector('.approval-select-menu');
                const trigger = dropdown.querySelector('.approval-select-trigger');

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
