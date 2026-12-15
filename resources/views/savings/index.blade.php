
@extends('layouts.app')

@section('title', 'Customer Savings')

@section('content')

<style>
    .savings-page {
        --sv-primary: #1e3a8a;
        --sv-primary-hover: #172f70;
        --sv-text: #243653;
        --sv-muted: #526987;
        --sv-border: #d6dfed;
        --sv-surface: #ffffff;
        --sv-header: #e4eaf6;
        --sv-row: #f3f6fc;
        --sv-row-alt: #eaf0fa;
        --sv-row-hover: #dce7f8;
        --sv-radius: 8px;
    }

    .dark .savings-page {
        --sv-primary: #93b4ff;
        --sv-primary-hover: #b2c9ff;
        --sv-text: #e2eaf6;
        --sv-muted: #a8b8d0;
        --sv-border: #34445e;
        --sv-surface: #17243a;
        --sv-header: #172b50;
        --sv-row: #1b2940;
        --sv-row-alt: #202f49;
        --sv-row-hover: #2a4063;
    }

    .savings-page .sv-card {
        background: var(--sv-surface);
        border: 1px solid var(--sv-border);
        border-radius: var(--sv-radius);
    }

    .savings-page .sv-divider {
        width: 100%;
        height: 1px;
        background: var(--sv-border);
    }

    /* FULL-WIDTH SEARCH */

    .savings-page .sv-search-area {
        display: flex;
        width: 100%;
        padding: 14px 18px;
    }

    .savings-page .sv-search-form {
        display: flex;
        width: 100%;
        max-width: none;
        margin: 0;
        align-items: center;
        gap: 10px;
    }

    .savings-page .sv-input {
        flex: 1 1 auto;
        width: 100%;
        min-width: 0;
        height: 40px;
        padding: 0 13px;
        border: 1px solid var(--sv-border);
        border-radius: 8px;
        background: var(--sv-surface);
        color: var(--sv-text);
        font-size: 12px;
        font-weight: 500;
        outline: none;
        box-shadow: none;
        transition: border-color .15s ease;
    }

    .savings-page .sv-input::placeholder {
        color: var(--sv-muted);
        opacity: .8;
    }

    .savings-page .sv-input:focus,
    .savings-page .sv-input:focus-visible {
        border: 1.5px solid var(--sv-primary);
        outline: none;
        box-shadow: none;
    }

    .savings-page .sv-search-btn {
        display: inline-flex;
        flex: 0 0 120px;
        width: 120px;
        height: 40px;
        align-items: center;
        justify-content: center;
        gap: 7px;
        border: 1px solid var(--sv-primary);
        border-radius: 8px;
        background: var(--sv-primary);
        color: #fff;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
        cursor: pointer;
        transition: background .15s ease;
    }

    .savings-page .sv-search-btn:hover {
        border-color: var(--sv-primary-hover);
        background: var(--sv-primary-hover);
    }

    .savings-page .sv-clear-btn {
        display: inline-flex;
        flex: 0 0 75px;
        height: 40px;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--sv-border);
        border-radius: 8px;
        background: var(--sv-surface);
        color: var(--sv-muted);
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        transition: background .15s ease;
    }

    .savings-page .sv-clear-btn:hover {
        background: var(--sv-header);
    }

    /* SAVINGS TABLE */

    .savings-page .sv-table {
        width: 100%;
        min-width: 1100px;
        table-layout: auto;
        border-collapse: separate;
        border-spacing: 0;
        text-align: left;
        font-size: 12px;
    }

    .savings-page .sv-table thead th {
        padding: 11px 16px;
        background: var(--sv-header);
        color: var(--sv-primary);
        border-top: 1px solid var(--sv-border);
        border-bottom: 1px solid #c3cee3;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .045em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .dark .savings-page .sv-table thead th {
        background: #172b50;
        color: #dbeafe;
        border-color: #30496f;
    }

    .savings-page .sv-table tbody tr {
        background: var(--sv-row);
        transition: background .15s ease;
    }

    .savings-page .sv-table tbody tr:nth-child(even) {
        background: var(--sv-row-alt);
    }

    .savings-page .sv-table tbody tr:hover {
        background: var(--sv-row-hover);
    }

    .savings-page .sv-table tbody td {
        height: 52px;
        padding: 9px 16px;
        border-bottom: 1px solid var(--sv-border);
        color: var(--sv-text);
        vertical-align: middle;
        white-space: nowrap;
    }

    .savings-page .sv-table tbody tr:last-child td {
        border-bottom: none;
    }

    .savings-page .sv-account-number {
        color: var(--sv-primary);
        font-weight: 800;
    }

    .savings-page .sv-customer-name {
        color: var(--sv-text);
        font-weight: 800;
    }

    .savings-page .sv-secondary {
        color: var(--sv-muted);
        font-size: 11px;
        font-weight: 500;
    }

    .savings-page .sv-balance {
        color: var(--sv-text);
        font-weight: 800;
        font-variant-numeric: tabular-nums;
    }

    .dark .savings-page .sv-table tbody td {
        color: #dbe5f4;
        border-color: #354761;
    }

    .dark .savings-page .sv-table tbody tr {
        background: #1b2940;
    }

    .dark .savings-page .sv-table tbody tr:nth-child(even) {
        background: #202f49;
    }

    .dark .savings-page .sv-table tbody tr:hover {
        background: #2a4063;
    }

    .dark .savings-page .sv-account-number {
        color: #bfdbfe;
    }

    .dark .savings-page .sv-customer-name,
    .dark .savings-page .sv-balance {
        color: #e2eaf6;
    }

    .dark .savings-page .sv-secondary {
        color: #a8b8d0;
    }

    /* VIEW ACCOUNT BUTTON */

    .savings-page .sv-view-btn {
        display: inline-flex;
        min-height: 32px;
        align-items: center;
        justify-content: center;
        padding: 7px 12px;
        border: 1px solid #c5d2e7;
        border-radius: 8px;
        background: #fff;
        color: #1e3a8a;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
        text-decoration: none;
        transition: background .15s ease, color .15s ease;
    }

    .savings-page .sv-view-btn:hover {
        background: #1e3a8a;
        border-color: #1e3a8a;
        color: #fff;
    }

    .dark .savings-page .sv-view-btn {
        border-color: #405575;
        background: #202f49;
        color: #bfdbfe;
    }

    .dark .savings-page .sv-view-btn:hover {
        background: #1e3a8a;
        border-color: #3b82f6;
        color: #fff;
    }

    /* STATUS BADGES */

    .savings-page .sv-status {
        display: inline-flex;
        width: fit-content;
        align-items: center;
        gap: 6px;
        padding: 5px 9px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .savings-page .sv-status-active {
        border-color: #bbf7d0;
        background: #dcfce7;
        color: #15803d;
    }

    .savings-page .sv-status-frozen {
        border-color: #fde68a;
        background: #fef3c7;
        color: #a16207;
    }

    .savings-page .sv-status-closed {
        border-color: #d6dfed;
        background: #e5e7eb;
        color: #475569;
    }

    .savings-page .sv-status-dot {
        width: 6px;
        height: 6px;
        flex-shrink: 0;
        border-radius: 50%;
    }

    .sv-status-active .sv-status-dot {
        background: #16a34a;
    }

    .sv-status-frozen .sv-status-dot {
        background: #d97706;
    }

    .sv-status-closed .sv-status-dot {
        background: #64748b;
    }

    .dark .savings-page .sv-status-active {
        border-color: #166534;
        background: rgb(20 83 45 / 25%);
        color: #86efac;
    }

    .dark .savings-page .sv-status-frozen {
        border-color: #92400e;
        background: rgb(120 53 15 / 25%);
        color: #fcd34d;
    }

    .dark .savings-page .sv-status-closed {
        border-color: #475569;
        background: #27364d;
        color: #cbd5e1;
    }

    /* SUCCESS MESSAGE */

    .savings-page .sv-success {
        border: 1px solid #bbf7d0;
        border-radius: 8px;
        background: #f0fdf4;
        padding: 11px 14px;
        color: #166534;
        font-size: 12px;
        font-weight: 600;
    }

    .dark .savings-page .sv-success {
        border-color: #166534;
        background: rgb(20 83 45 / 25%);
        color: #86efac;
    }

    /* EMPTY STATE */

    .savings-page .sv-empty-icon {
        display: flex;
        width: 46px;
        height: 46px;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--sv-border);
        border-radius: 8px;
        background: var(--sv-header);
        color: var(--sv-muted);
    }

    /* PAGINATION */

    .savings-page .sv-pagination {
        border-top: 1px solid var(--sv-border);
        padding: 14px 18px;
    }

    .savings-page nav[role="navigation"] a,
    .savings-page nav[role="navigation"] span {
        border-radius: 8px !important;
    }

    /* RESPONSIVE */

    @media (max-width: 480px) {
        .savings-page .sv-search-area {
            padding: 12px;
        }

        .savings-page .sv-search-form {
            gap: 6px;
        }

        .savings-page .sv-search-btn {
            flex-basis: 90px;
            width: 90px;
        }

        .savings-page .sv-clear-btn {
            flex-basis: 60px;
        }

        .savings-page .sv-table thead th,
        .savings-page .sv-table tbody td {
            padding-left: 13px;
            padding-right: 13px;
        }
    }
</style>

<div class="savings-page">

    <div class="sv-card overflow-hidden">

        {{-- PAGE TITLE --}}
        <div class="px-5 pt-5 pb-3">
            <h1 class="text-xl font-extrabold tracking-tight"
                style="color: var(--sv-text);">
                Customer Savings
            </h1>
        </div>

        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))
            <div class="px-5 pb-3">
                <div class="sv-success flex items-start gap-2">
                    <i data-lucide="check-circle" class="mt-0.5 h-4 w-4 shrink-0"></i>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        {{-- FULL-WIDTH SEARCH AREA --}}
        <div class="sv-search-area">
            <form method="GET"
                  action="{{ route('savings.index') }}"
                  class="sv-search-form">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search account, customer, ID or phone..."
                    class="sv-input"
                >

                <button type="submit" class="sv-search-btn">
                    <span class="inline-flex items-center gap-1.5">
                        <i data-lucide="search" class="h-4 w-4"></i>
                        Search
                    </span>
                </button>

                @if(request('search'))
                    <a href="{{ route('savings.index') }}"
                       class="sv-clear-btn">
                        Clear
                    </a>
                @endif

            </form>
        </div>

        <div class="sv-divider"></div>

        {{-- SAVINGS TABLE --}}
        <div class="overflow-x-auto">
            <table class="sv-table">

                <thead>
                    <tr>
                        <th>Account Number</th>
                        <th>Date Opened</th>
                        <th>Customer Name</th>
                        <th>Customer Phone</th>
                        <th>Branch</th>
                        <th>Balance</th>
                        <th>Status</th>
                        <th class="text-right">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($accounts as $account)
                        <tr>

                            {{-- ACCOUNT NUMBER --}}
                            <td>
                                <span class="sv-account-number">
                                    {{ $account->account_number }}
                                </span>
                            </td>

                            {{-- DATE OPENED --}}
                            <td>
                                <span>
                                    {{ $account->opened_at?->format('d M Y') ?? '—' }}
                                </span>
                            </td>

                            {{-- CUSTOMER NAME --}}
                            <td>
                                <span class="sv-customer-name">
                                    {{ trim(($account->customer?->first_name ?? '') . ' ' . ($account->customer?->last_name ?? '')) ?: '—' }}
                                </span>
                            </td>

                            {{-- CUSTOMER PHONE --}}
                            <td>
                                <span class="sv-secondary">
                                    {{ $account->customer?->phone ?? 'No phone' }}
                                </span>
                            </td>

                            {{-- BRANCH --}}
                            <td>
                                <span class="font-semibold">
                                    {{ $account->branch?->name ?? '—' }}
                                </span>
                            </td>

                            {{-- BALANCE --}}
                            <td>
                                <span class="sv-balance">
                                    KES {{ number_format((float) $account->balance, 2) }}
                                </span>
                            </td>

                            {{-- STATUS --}}
                            <td>
                                @if($account->status === 'active')
                                    <span class="sv-status sv-status-active">
                                        <span class="sv-status-dot"></span>
                                        Active
                                    </span>
                                @elseif($account->status === 'frozen')
                                    <span class="sv-status sv-status-frozen">
                                        <span class="sv-status-dot"></span>
                                        Frozen
                                    </span>
                                @else
                                    <span class="sv-status sv-status-closed">
                                        <span class="sv-status-dot"></span>
                                        Closed
                                    </span>
                                @endif
                            </td>

                            {{-- ACTION --}}
                            <td class="text-right">
                                <a href="{{ route('savings.show', $account) }}"
                                   class="sv-view-btn">
                                    <span class="inline-flex items-center gap-1.5">
                                        View Account
                                        <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
                                    </span>
                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center">

                                <div class="sv-empty-icon mx-auto">
                                    <i data-lucide="wallet" class="h-5 w-5"></i>
                                </div>

                                <p class="mt-3 text-sm font-extrabold"
                                   style="color: var(--sv-text);">
                                    No savings accounts found
                                </p>

                                <p class="mt-1 text-xs"
                                   style="color: var(--sv-muted);">
                                    Approved customers' savings accounts will appear here.
                                </p>

                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- PAGINATION --}}
        @if($accounts->hasPages())
            <div class="sv-pagination">
                {{ $accounts->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
