@extends('layouts.app')

@section('title', 'Daraja Transactions')
@section('page-title', 'Daraja Transactions')
@section('page-description', 'Monitor Safaricom C2B collections and B2C disbursements.')

@section('content')

@php
    $statusClasses = [
        'successful' => 'dt-status-success',
        'suspense' => 'dt-status-suspense',
        'review' => 'dt-status-review',
        'failed' => 'dt-status-failed',
        'pending' => 'dt-status-pending',
    ];
@endphp

<style>
    /* =========================================================
       LENDAXIS - DARAJA TRANSACTIONS
    ========================================================= */

    .daraja-transactions {
        --dt-primary: #1e3a8a;
        --dt-primary-hover: #172f70;
        --dt-text: #243653;
        --dt-muted: #526987;
        --dt-border: #d6dfed;
        --dt-header: #e4eaf6;
        --dt-surface: #f3f6fc;
        --dt-white: #ffffff;
        --dt-input: #ffffff;

        width: 100%;
        min-width: 0;
        color: var(--dt-text);
    }

    .dark .daraja-transactions {
        --dt-primary: #93b4ff;
        --dt-primary-hover: #b0c7ff;
        --dt-text: #e2eaf7;
        --dt-muted: #9aacc6;
        --dt-border: #34445e;
        --dt-header: #202e45;
        --dt-surface: #18253a;
        --dt-white: #172338;
        --dt-input: #111d30;
    }

    .daraja-transactions,
    .daraja-transactions * {
        box-sizing: border-box;
    }

    .daraja-transactions .dt-card {
        background: var(--dt-white);
        border: 1px solid var(--dt-border);
        border-radius: 8px;
    }

    /* Section headings */

    .daraja-transactions .dt-section-heading {
        margin: 0;
        color: var(--dt-text);
        font-size: 13px;
        font-weight: 750;
    }

    .daraja-transactions .dt-section-subtitle {
        margin: 4px 0 0;
        color: var(--dt-muted);
        font-size: 11px;
        line-height: 1.5;
    }

    /* Filter section */

    .daraja-transactions .dt-filter-section {
        padding: 17px;
        border-bottom: 1px solid var(--dt-border);
    }

    .daraja-transactions .dt-filter-label {
        display: block;
        margin-bottom: 6px;
        color: var(--dt-muted);
        font-size: 11px;
        font-weight: 700;
    }

    .daraja-transactions .dt-input {
        display: block;
        width: 100%;
        height: 40px;
        padding: 0 11px;
        border: 1px solid var(--dt-border);
        border-radius: 6px;
        outline: none;
        background: var(--dt-input);
        color: var(--dt-text);
        font-family: inherit;
        font-size: 12px;
        transition: border-color .15s ease;
    }

    .daraja-transactions .dt-input:focus {
        border-color: var(--dt-primary);
        outline: none;
        box-shadow: none;
    }

    .daraja-transactions .dt-input::placeholder {
        color: #91a0b5;
    }

    .daraja-transactions .dt-filter-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 16px;
        padding-top: 14px;
        border-top: 1px solid var(--dt-border);
    }

    .daraja-transactions .dt-filter-action-group {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .daraja-transactions .dt-filter-btn {
        display: inline-flex;
        min-height: 36px;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 7px 14px;
        border: 1px solid var(--dt-primary);
        border-radius: 6px;
        background: var(--dt-primary);
        color: #ffffff;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .15s ease;
    }

    .daraja-transactions .dt-filter-btn:hover {
        background: var(--dt-primary-hover);
        border-color: var(--dt-primary-hover);
    }

    .dark .daraja-transactions .dt-filter-btn {
        color: #14213a;
    }

    .daraja-transactions .dt-reset-btn {
        display: inline-flex;
        min-height: 36px;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 7px 13px;
        border: 1px solid var(--dt-border);
        border-radius: 6px;
        background: transparent;
        color: var(--dt-muted);
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        transition: .15s ease;
    }

    .daraja-transactions .dt-reset-btn:hover {
        background: var(--dt-surface);
        color: var(--dt-text);
    }

    /* Transaction table heading */

    .daraja-transactions .dt-table-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 15px 17px;
        border-bottom: 1px solid var(--dt-border);
    }

    .daraja-transactions .dt-table-heading-content {
        min-width: 0;
    }

    .daraja-transactions .dt-reconciliation-btn {
        display: inline-flex;
        min-height: 36px;
        flex: 0 0 auto;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 8px 14px;
        border: 1px solid var(--dt-primary);
        border-radius: 6px;
        background: var(--dt-primary);
        color: #ffffff;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        transition: background .15s ease, border-color .15s ease;
    }

    .daraja-transactions .dt-reconciliation-btn:hover {
        background: var(--dt-primary-hover);
        border-color: var(--dt-primary-hover);
    }

    .dark .daraja-transactions .dt-reconciliation-btn {
        color: #14213a;
    }

    /* Table */

    .daraja-transactions .dt-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .daraja-transactions .dt-table {
        width: 100%;
        min-width: 1050px;
        border-collapse: collapse;
        text-align: left;
        font-size: 12px;
    }

    .daraja-transactions .dt-table thead {
        background: var(--dt-header);
    }

    .daraja-transactions .dt-table th {
        padding: 11px 13px;
        color: var(--dt-muted);
        font-size: 10px;
        font-weight: 750;
        letter-spacing: .045em;
        text-transform: uppercase;
        white-space: nowrap;
        border-bottom: 1px solid var(--dt-border);
    }

    .daraja-transactions .dt-table td {
        padding: 13px;
        color: var(--dt-text);
        border-bottom: 1px solid var(--dt-border);
        vertical-align: middle;
    }

    .daraja-transactions .dt-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .daraja-transactions .dt-table tbody tr {
        transition: background .12s ease;
    }

    .daraja-transactions .dt-table tbody tr:hover {
        background: var(--dt-surface);
    }

    .daraja-transactions .dt-main-text {
        color: var(--dt-text);
        font-size: 11px;
        font-weight: 700;
    }

    .daraja-transactions .dt-secondary-text {
        margin-top: 4px;
        color: var(--dt-muted);
        font-size: 10px;
    }

    .daraja-transactions .dt-amount {
        color: var(--dt-text);
        font-size: 11px;
        font-weight: 750;
        white-space: nowrap;
    }

    .daraja-transactions .dt-suspense-amount {
        color: #b7791f;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .dark .daraja-transactions .dt-suspense-amount {
        color: #fbbf24;
    }

    /* Status badges */

    .daraja-transactions .dt-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 10px;
        font-weight: 750;
        white-space: nowrap;
    }

    .daraja-transactions .dt-status-success {
        background: #e5f5ec;
        color: #187342;
    }

    .daraja-transactions .dt-status-suspense {
        background: #fff4dc;
        color: #95600c;
    }

    .daraja-transactions .dt-status-review {
        background: #fff0e5;
        color: #b45309;
    }

    .daraja-transactions .dt-status-failed {
        background: #fee9e9;
        color: #b42318;
    }

    .daraja-transactions .dt-status-pending {
        background: #e7efff;
        color: #2454a6;
    }

    .dark .daraja-transactions .dt-status-success {
        background: #153c2b;
        color: #75d6a0;
    }

    .dark .daraja-transactions .dt-status-suspense {
        background: #493819;
        color: #f5ca72;
    }

    .dark .daraja-transactions .dt-status-review {
        background: #4a2b1a;
        color: #fdba74;
    }

    .dark .daraja-transactions .dt-status-failed {
        background: #4b2227;
        color: #fca5a5;
    }

    .dark .daraja-transactions .dt-status-pending {
        background: #1c345b;
        color: #9bbcff;
    }

    /* View action */

    .daraja-transactions .dt-view-link {
        color: var(--dt-primary);
        font-size: 11px;
        font-weight: 750;
        text-decoration: none;
        white-space: nowrap;
    }

    .daraja-transactions .dt-view-link:hover {
        text-decoration: underline;
    }

    /* Empty state */

    .daraja-transactions .dt-empty {
        padding: 42px 16px !important;
        color: var(--dt-muted) !important;
        text-align: center;
        font-size: 12px;
    }

    /* Pagination */

    .daraja-transactions .dt-pagination {
        padding: 13px 17px;
        border-top: 1px solid var(--dt-border);
    }

    .daraja-transactions .dt-pagination nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .daraja-transactions .dt-pagination p {
        color: var(--dt-muted);
        font-size: 11px;
    }

    .daraja-transactions .dt-pagination a,
    .daraja-transactions .dt-pagination span[aria-current="page"] span {
        border-radius: 5px;
    }

    /* Responsive */

    @media (max-width: 640px) {
        .daraja-transactions .dt-filter-section {
            padding: 13px;
        }

        .daraja-transactions .dt-filter-actions {
            align-items: stretch;
        }

        .daraja-transactions .dt-filter-action-group {
            width: 100%;
        }

        .daraja-transactions .dt-filter-btn,
        .daraja-transactions .dt-reset-btn {
            flex: 1;
        }

        .daraja-transactions .dt-table-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .daraja-transactions .dt-reconciliation-btn {
            width: 100%;
        }
    }
</style>

<div class="daraja-transactions space-y-5">

    {{-- Combined Filters and Transaction Records Card --}}
    <div class="dt-card overflow-hidden">

        {{-- Filters --}}
        <form method="GET"
              action="{{ route('daraja.transactions.index') }}"
              class="dt-filter-section">

            <div class="mb-4">
                <h2 class="dt-section-heading">
                    Filter Transactions
                </h2>

                <p class="dt-section-subtitle">
                    Search and narrow down Daraja transaction records.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-6">

                <div class="lg:col-span-2">
                    <label class="dt-filter-label">
                        Search
                    </label>

                    <input type="text"
                           name="search"
                           value="{{ $filters['search'] ?? '' }}"
                           placeholder="Receipt, phone, customer, loan..."
                           class="dt-input">
                </div>

                <div>
                    <label class="dt-filter-label">
                        Status
                    </label>

                    <select name="status" class="dt-input">
                        @foreach(['all', 'successful', 'suspense', 'review', 'failed', 'pending'] as $status)
                            <option value="{{ $status }}"
                                @selected(($filters['status'] ?? 'all') === $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="dt-filter-label">
                        Type
                    </label>

                    <select name="transaction_type" class="dt-input">
                        <option value="all">All Types</option>

                        <option value="c2b"
                            @selected(($filters['transaction_type'] ?? 'all') === 'c2b')>
                            C2B Collection
                        </option>

                        <option value="b2c"
                            @selected(($filters['transaction_type'] ?? 'all') === 'b2c')>
                            B2C Disbursement
                        </option>
                    </select>
                </div>

                <div>
                    <label class="dt-filter-label">
                        From
                    </label>

                    <input type="date"
                           name="from"
                           value="{{ $filters['from'] ?? '' }}"
                           class="dt-input">
                </div>

                <div>
                    <label class="dt-filter-label">
                        To
                    </label>

                    <input type="date"
                           name="to"
                           value="{{ $filters['to'] ?? '' }}"
                           class="dt-input">
                </div>

            </div>

            {{-- Filter Actions --}}
            <div class="dt-filter-actions">

                <div class="dt-filter-action-group">
                    <a href="{{ route('daraja.transactions.index') }}"
                       class="dt-reset-btn">
                        <i class="fa-solid fa-rotate-left"></i>
                        Reset
                    </a>
                </div>

                <button type="submit" class="dt-filter-btn">
                    <i class="fa-solid fa-filter"></i>
                    Apply Filters
                </button>

            </div>

        </form>

        {{-- Transaction Records Heading --}}
        <div class="dt-table-header">

            <div class="dt-table-heading-content">
                <h2 class="dt-section-heading">
                    Transaction Records
                </h2>

                <p class="dt-section-subtitle">
                    Daraja collection and disbursement history.
                </p>
            </div>

            {{-- Reconciliation Button: Far Right --}}
            <a href="{{ route('daraja.reconciliation') }}"
               class="dt-reconciliation-btn">
                <i class="fa-solid fa-scale-balanced"></i>
                Reconciliation
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>

        </div>

        {{-- Transactions Table --}}
        <div class="dt-table-wrap">

            <table class="dt-table">

                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Customer</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Allocated</th>
                        <th>Suspense</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th class="text-right">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($transactions as $transaction)

                        @php
                            $statusClass = $statusClasses[$transaction->status]
                                ?? 'dt-status-pending';
                        @endphp

                        <tr>

                            {{-- Reference --}}
                            <td>
                                <p class="dt-main-text">
                                    {{ $transaction->provider_receipt ?: $transaction->local_reference }}
                                </p>

                                <p class="dt-secondary-text">
                                    {{ $transaction->phone_number ?: 'No phone' }}
                                </p>
                            </td>

                            {{-- Customer --}}
                            <td>
                                <p class="dt-main-text">
                                    {{ $transaction->customer
                                        ? trim($transaction->customer->first_name.' '.$transaction->customer->last_name)
                                        : 'Unmatched customer' }}
                                </p>

                                <p class="dt-secondary-text">
                                    {{ $transaction->customer?->customer_number ?? $transaction->account_reference ?? '—' }}
                                </p>
                            </td>

                            {{-- Transaction Type --}}
                            <td>
                                <p class="dt-main-text">
                                    {{ strtoupper($transaction->transaction_type) }}
                                </p>

                                <p class="dt-secondary-text">
                                    {{ ucfirst($transaction->direction) }}
                                </p>
                            </td>

                            {{-- Amount --}}
                            <td>
                                <span class="dt-amount">
                                    KES {{ number_format($transaction->amount, 2) }}
                                </span>
                            </td>

                            {{-- Allocated --}}
                            <td>
                                <span class="dt-amount">
                                    KES {{ number_format($transaction->allocated_amount, 2) }}
                                </span>
                            </td>

                            {{-- Suspense --}}
                            <td>
                                <span class="dt-suspense-amount">
                                    KES {{ number_format($transaction->suspense_amount, 2) }}
                                </span>
                            </td>

                            {{-- Status --}}
                            <td>
                                <span class="dt-status {{ $statusClass }}">
                                    {{ ucfirst($transaction->status) }}
                                </span>
                            </td>

                            {{-- Date --}}
                            <td>
                                <span class="dt-secondary-text"
                                      style="margin-top:0; white-space:nowrap;">
                                    {{ $transaction->transacted_at?->format('d M Y H:i') ?? $transaction->created_at?->format('d M Y H:i') }}
                                </span>
                            </td>

                            {{-- Action --}}
                            <td class="text-right">
                                <a href="{{ route('daraja.transactions.show', $transaction) }}"
                                   class="dt-view-link">
                                    View
                                    <i class="fa-solid fa-arrow-up-right-from-square ml-1"></i>
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="dt-empty">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <i class="fa-solid fa-receipt text-2xl opacity-40"></i>
                                    <span>No Daraja transactions found.</span>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        <div class="dt-pagination">
            {{ $transactions->links() }}
        </div>

    </div>

</div>

@endsection