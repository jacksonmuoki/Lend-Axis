
@extends('layouts.app')

@section('title', 'Savings Account')

@section('content')

@php
    $isActive = $savings->status === 'active';

    $customerName = trim(
        ($savings->customer?->first_name ?? '') . ' ' .
        ($savings->customer?->last_name ?? '')
    );
@endphp

<style>
    /* =========================================
       SAVINGS ACCOUNT - CUSTOMER PROFILE STYLE
    ========================================= */

    .savings-show {
        --ss-primary: #1e3a8a;
        --ss-primary-hover: #172f70;
        --ss-text: #1e293b;
        --ss-muted: #64748b;
        --ss-border: #dbe3ef;
        --ss-surface: #ffffff;
        --ss-soft: #f8fafc;
        --ss-icon-bg: #eff4ff;
        --ss-header: #e4eaf6;
        --ss-row-alt: #eaf0fa;
        --ss-hover: #dce7f8;

        width: 100%;
        color: var(--ss-text);
    }

    .dark .savings-show {
        --ss-text: #e2e8f0;
        --ss-muted: #94a3b8;
        --ss-border: #334155;
        --ss-surface: #111c31;
        --ss-soft: #17243a;
        --ss-icon-bg: #1e3152;
        --ss-header: #172b50;
        --ss-row-alt: #202f49;
        --ss-hover: #2a4063;
    }

    .savings-show *,
    .savings-show *::before,
    .savings-show *::after {
        box-sizing: border-box;
    }

    /* Cards */

    .savings-show .ss-card {
        min-width: 0;
        background: var(--ss-surface);
        border: 1px solid var(--ss-border);
        border-radius: 9px;
        box-shadow: none;
    }

    .savings-show .ss-section {
        padding: 19px;
    }

    .savings-show .ss-muted {
        color: var(--ss-muted);
    }

    .savings-show .ss-heading {
        color: var(--ss-text);
    }

    .savings-show .ss-primary {
        color: var(--ss-primary);
    }

    /* =========================================
       BALANCE AND ACCOUNT SUMMARY
    ========================================= */

    .savings-show .ss-balance-card {
        min-width: 0;
        padding: 21px;
        color: #ffffff;
        background: linear-gradient(120deg, #172b50 0%, #1e3a8a 100%);
        border: 1px solid #294b86;
        border-radius: 9px;
    }

    .savings-show .ss-balance-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 18px;
        min-width: 0;
    }

    .savings-show .ss-balance-information {
        min-width: 0;
        flex: 1 1 auto;
    }

    .savings-show .ss-balance-actions {
        display: flex;
        flex: 0 0 auto;
        flex-direction: column;
        align-items: flex-end;
        justify-content: flex-start;
        gap: 12px;
        min-width: 0;
    }

    .savings-show .ss-balance-amount {
        font-size: 35px;
        line-height: 1.2;
        font-weight: 850;
        letter-spacing: -.035em;
        overflow-wrap: anywhere;
    }

    .savings-show .ss-wallet-icon {
        display: flex;
        width: 43px;
        height: 43px;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 8px;
        background: rgba(255,255,255,.1);
    }

    .savings-show .ss-deposit-btn {
        display: inline-flex;
        min-height: 38px;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 13px;
        border: 1px solid rgba(255,255,255,.35);
        border-radius: 6px;
        background: #ffffff;
        color: #172f70;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
        white-space: nowrap;
        transition: background .15s ease;
    }

    .savings-show .ss-deposit-btn:hover {
        background: #eff4ff;
        color: #172f70;
    }

    .savings-show .ss-account-meta {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
        margin-top: 25px;
        padding-top: 15px;
        border-top: 1px solid rgba(255,255,255,.2);
    }

    .savings-show .ss-account-meta-item {
        min-width: 0;
    }

    .savings-show .ss-account-meta-label {
        color: #dbeafe;
        font-size: 10px;
        font-weight: 750;
        line-height: 1.4;
        letter-spacing: .055em;
        text-transform: uppercase;
    }

    .savings-show .ss-account-meta-value {
        margin-top: 5px;
        color: #ffffff;
        font-size: 13px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .savings-show .ss-account-status {
        display: inline-flex;
        min-height: 27px;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 5px 9px;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 6px;
        background: rgba(255,255,255,.1);
        color: #ffffff;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .savings-show .ss-status-dot {
        width: 7px;
        height: 7px;
        flex: 0 0 7px;
        border-radius: 50%;
    }

    .savings-show .ss-status-dot-active {
        background: #86efac;
    }

    .savings-show .ss-status-dot-inactive {
        background: #fcd34d;
    }

    /* =========================================
       CUSTOMER DETAILS - MATCH CUSTOMER PROFILE
    ========================================= */

    .savings-show .ss-customer-card {
        min-width: 0;
        padding: 19px;
        background: var(--ss-surface);
        border: 1px solid var(--ss-border);
        border-radius: 9px;
    }

    .savings-show .ss-section-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 17px;
        padding-bottom: 13px;
        border-bottom: 1px solid var(--ss-border);
    }

    .savings-show .ss-section-icon {
        display: flex;
        width: 31px;
        height: 31px;
        flex: 0 0 31px;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--ss-border);
        border-radius: 7px;
        background: var(--ss-icon-bg);
        color: var(--ss-primary);
    }

    .dark .savings-show .ss-section-icon {
        color: #bfdbfe;
    }

    .savings-show .ss-section-title {
        color: var(--ss-text);
        font-size: 14px;
        font-weight: 850;
        line-height: 1.4;
    }

    .savings-show .ss-customer-name {
        margin-bottom: 15px;
        color: var(--ss-text);
        font-size: 15px;
        font-weight: 850;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    .savings-show .ss-customer-fields {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .savings-show .ss-detail-field {
        min-width: 0;
        padding: 11px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #f8fafc;
    }

    .dark .savings-show .ss-detail-field {
        border-color: #334155;
        background: #17243a;
    }

    .savings-show .ss-detail-label {
        color: var(--ss-muted);
        font-size: 10px;
        font-weight: 800;
        line-height: 1.4;
        letter-spacing: .055em;
        text-transform: uppercase;
    }

    .savings-show .ss-detail-value {
        margin-top: 5px;
        color: var(--ss-text);
        font-size: 13px;
        font-weight: 750;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    /* =========================================
       TRANSACTION TABLE
    ========================================= */

    .savings-show .ss-table {
        width: 100%;
        min-width: 1250px;
        border-collapse: separate;
        border-spacing: 0;
        table-layout: fixed;
        text-align: left;
        font-size: 12px;
    }

    .savings-show .ss-table thead th {
        padding: 13px 12px;
        background: var(--ss-header);
        color: var(--ss-primary);
        border-bottom: 1px solid var(--ss-border);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .055em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .savings-show .ss-table tbody tr {
        background: var(--ss-soft);
        transition: background .15s ease;
    }

    .savings-show .ss-table tbody tr:nth-child(even) {
        background: var(--ss-row-alt);
    }

    .savings-show .ss-table tbody tr:hover {
        background: var(--ss-hover);
    }

    .savings-show .ss-table tbody td {
        padding: 15px 12px;
        border-bottom: 1px solid var(--ss-border);
        color: var(--ss-text);
        vertical-align: middle;
        overflow-wrap: anywhere;
    }

    .savings-show .ss-table tbody tr:last-child td {
        border-bottom: none;
    }

    .savings-show .ss-table th:nth-child(1),
    .savings-show .ss-table td:nth-child(1) {
        width: 18%;
    }

    .savings-show .ss-table th:nth-child(2),
    .savings-show .ss-table td:nth-child(2) {
        width: 10%;
    }

    .savings-show .ss-table th:nth-child(3),
    .savings-show .ss-table td:nth-child(3) {
        width: 9%;
    }

    .savings-show .ss-table th:nth-child(4),
    .savings-show .ss-table td:nth-child(4) {
        width: 10%;
    }

    .savings-show .ss-table th:nth-child(5),
    .savings-show .ss-table td:nth-child(5) {
        width: 10%;
    }

    .savings-show .ss-table th:nth-child(6),
    .savings-show .ss-table td:nth-child(6) {
        width: 14%;
    }

    .savings-show .ss-table th:nth-child(7),
    .savings-show .ss-table td:nth-child(7) {
        width: 14%;
    }

    .savings-show .ss-table th:nth-child(8),
    .savings-show .ss-table td:nth-child(8) {
        width: 15%;
    }

    .savings-show .ss-table tbody td.ss-received-by {
        min-width: 0;
        white-space: normal;
        word-break: normal;
        overflow-wrap: break-word;
        line-height: 1.5;
    }

    /* Transaction badges */

    .savings-show .ss-badge {
        display: inline-flex;
        width: fit-content;
        align-items: center;
        padding: 5px 9px;
        border: 1px solid transparent;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .savings-show .ss-badge-deposit {
        background: #f0fdf4;
        color: #166534;
        border-color: #bbf7d0;
    }

    .savings-show .ss-badge-other {
        background: #fffbeb;
        color: #92400e;
        border-color: #fde68a;
    }

    .dark .savings-show .ss-badge-deposit {
        background: #052e16;
        color: #86efac;
        border-color: #166534;
    }

    .dark .savings-show .ss-badge-other {
        background: #451a03;
        color: #fcd34d;
        border-color: #92400e;
    }

    /* Empty state */

    .savings-show .ss-empty {
        padding: 27px 15px;
        border: 1px dashed var(--ss-border);
        border-radius: 7px;
        background: var(--ss-soft);
        text-align: center;
    }

    .savings-show .ss-empty-icon {
        display: flex;
        width: 42px;
        height: 42px;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        border: 1px solid var(--ss-border);
        border-radius: 7px;
        background: var(--ss-surface);
        color: var(--ss-muted);
    }

    /* Alerts */

    .savings-show .ss-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 13px 15px;
        border: 1px solid #bbf7d0;
        border-radius: 7px;
        background: #f0fdf4;
        color: #166534;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.6;
    }

    .dark .savings-show .ss-alert {
        background: #052e16;
        border-color: #166534;
        color: #86efac;
    }

    /* =========================================
       RESPONSIVE
    ========================================= */

    @media (max-width: 768px) {
        .savings-show .ss-section,
        .savings-show .ss-customer-card {
            padding: 15px;
        }

        .savings-show .ss-balance-card {
            padding: 18px;
        }

        .savings-show .ss-balance-amount {
            font-size: 30px;
        }
    }

    @media (max-width: 640px) {
        .savings-show .ss-balance-top {
            gap: 10px;
        }

        .savings-show .ss-balance-actions {
            align-items: flex-end;
            justify-content: flex-start;
            gap: 10px;
        }

        .savings-show .ss-deposit-btn {
            min-height: 35px;
            padding: 8px 10px;
            font-size: 10px;
        }

        .savings-show .ss-wallet-icon {
            width: 37px;
            height: 37px;
        }

        .savings-show .ss-balance-amount {
            font-size: 27px;
        }

        .savings-show .ss-account-meta {
            gap: 10px;
            margin-top: 20px;
        }

        .savings-show .ss-customer-fields {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 380px) {
        .savings-show .ss-balance-card {
            padding: 14px;
        }

        .savings-show .ss-balance-top {
            gap: 7px;
        }

        .savings-show .ss-balance-amount {
            font-size: 23px;
        }

        .savings-show .ss-deposit-btn {
            min-height: 33px;
            padding: 7px 8px;
            font-size: 9px;
            gap: 5px;
        }

        .savings-show .ss-account-meta-value {
            font-size: 12px;
        }

        .savings-show .ss-account-status {
            padding: 5px 7px;
            font-size: 9px;
        }

        .savings-show .ss-detail-field {
            padding: 9px;
        }

        .savings-show .ss-detail-value {
            font-size: 12px;
        }
    }
</style>

<div class="savings-show mx-auto max-w-7xl space-y-5">

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="ss-alert">
            <i data-lucide="check-circle" class="mt-0.5 h-4 w-4 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- ACCOUNT AND CUSTOMER SUMMARY --}}
    <div class="grid grid-cols-1 items-start gap-4 lg:grid-cols-3">

        {{-- BALANCE CARD --}}
        <section class="ss-balance-card lg:col-span-2">

            <div class="ss-balance-top">

                {{-- Balance information --}}
                <div class="ss-balance-information">
                    <p class="text-xs font-semibold text-blue-100">
                        Available Savings Balance
                    </p>

                    <h2 class="ss-balance-amount mt-3 tabular-nums">
                        KES {{ number_format((float) $savings->balance, 2) }}
                    </h2>
                </div>

                {{-- Actions stay at the far right --}}
                <div class="ss-balance-actions">
                    @if($isActive && auth()->user()->can('manage savings'))
                        <a href="{{ route('savings.deposit.create', $savings) }}"
                           class="ss-deposit-btn">
                            Record Deposit
                        </a>
                    @endif

                </div>
            </div>

            {{-- Account number and status --}}
            <div class="ss-account-meta">

                <div class="ss-account-meta-item">
                    <p class="ss-account-meta-label">
                        Account Number
                    </p>

                    <p class="ss-account-meta-value">
                        {{ $savings->account_number }}
                    </p>
                </div>

                {{-- Account status remains right-aligned --}}
                <div class="ss-account-meta-item text-right">
                    <p class="ss-account-meta-label">
                        Account Status
                    </p>

                    <div class="mt-2 flex justify-end">
                        <span class="ss-account-status">
                            <span class="ss-status-dot {{ $isActive ? 'ss-status-dot-active' : 'ss-status-dot-inactive' }}"></span>
                            {{ ucfirst($savings->status) }}
                        </span>
                    </div>
                </div>

            </div>

        </section>

        {{-- CUSTOMER DETAILS --}}
        <section class="ss-customer-card">

            <div class="ss-section-heading">

                <div class="ss-section-icon">
                    <i data-lucide="user-round" class="h-4 w-4"></i>
                </div>

                <div class="min-w-0">
                    <h2 class="ss-section-title">
                        Customer Details
                    </h2>

                    <p class="ss-muted mt-1 text-[11px]">
                        Registered customer information
                    </p>
                </div>

            </div>

            <h3 class="ss-customer-name">
                {{ $customerName ?: 'Unnamed customer' }}
            </h3>

            <div class="ss-customer-fields">

                <div class="ss-detail-field">
                    <p class="ss-detail-label">
                        National ID
                    </p>

                    <p class="ss-detail-value">
                        {{ $savings->customer?->national_id ?? '—' }}
                    </p>
                </div>

                <div class="ss-detail-field">
                    <p class="ss-detail-label">
                        Phone Number
                    </p>

                    <p class="ss-detail-value">
                        {{ $savings->customer?->phone ?? '—' }}
                    </p>
                </div>

                <div class="ss-detail-field">
                    <p class="ss-detail-label">
                        Branch
                    </p>

                    <p class="ss-detail-value">
                        {{ $savings->branch?->name ?? '—' }}
                    </p>
                </div>

                <div class="ss-detail-field">
                    <p class="ss-detail-label">
                        Opened On
                    </p>

                    <p class="ss-detail-value">
                        {{ $savings->opened_at?->format('d M Y') ?? '—' }}
                    </p>
                </div>

            </div>

        </section>

    </div>

    {{-- SAVINGS TRANSACTIONS --}}
    <section class="ss-card overflow-hidden">

        <div class="flex flex-col gap-2 border-b p-4 sm:flex-row sm:items-center sm:justify-between"
             style="border-color:var(--ss-border);">

            <div>
                <h2 class="ss-section-title">
                    Savings Transactions
                </h2>
            </div>

            <div class="inline-flex items-center gap-2 text-xs font-semibold ss-muted">
                <i data-lucide="receipt-text" class="h-4 w-4"></i>
                Transaction History
            </div>

        </div>

        <div class="overflow-x-auto">

            <table class="ss-table">

                <thead>
                    <tr>
                        <th>Transaction Number</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Type</th>
                        <th>Method</th>
                        <th>Amount</th>
                        <th>Balance After</th>
                        <th>Received By</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($transactions as $transaction)

                        @php
                            $typeLabels = [
                                'deposit' => 'Deposit',
                                'withdrawal' => 'Withdrawal',
                                'loan_processing_fee' => 'Loan Fee',
                            ];

                            $isDeposit = $transaction->type === 'deposit';
                        @endphp

                        <tr>

                            {{-- TRANSACTION NUMBER --}}
                            <td>
                                <span class="font-extrabold ss-primary">
                                    {{ $transaction->transaction_number }}
                                </span>
                            </td>

                            {{-- DATE --}}
                            <td>
                                <span class="font-semibold">
                                    {{ $transaction->created_at?->format('d M Y') ?? '—' }}
                                </span>
                            </td>

                            {{-- TIME --}}
                            <td>
                                <span class="font-semibold tabular-nums">
                                    {{ $transaction->created_at?->format('h:i A') ?? '—' }}
                                </span>
                            </td>

                            {{-- TYPE --}}
                            <td>
                                <span class="ss-badge {{ $isDeposit ? 'ss-badge-deposit' : 'ss-badge-other' }}">
                                    {{ $typeLabels[$transaction->type] ?? ucfirst($transaction->type) }}
                                </span>
                            </td>

                            {{-- METHOD --}}
                            <td>
                                <span class="font-semibold capitalize">
                                    {{ $transaction->payment_method ?? '—' }}
                                </span>
                            </td>

                            {{-- AMOUNT --}}
                            <td>
                                <span class="font-extrabold tabular-nums {{ $isDeposit ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                                    {{ $isDeposit ? '+' : '-' }}KES {{ number_format((float) $transaction->amount, 2) }}
                                </span>
                            </td>

                            {{-- BALANCE AFTER --}}
                            <td>
                                <span class="font-extrabold tabular-nums ss-heading">
                                    KES {{ number_format((float) $transaction->balance_after, 2) }}
                                </span>
                            </td>

                            {{-- RECEIVED BY --}}
                            <td class="ss-received-by">
                                <span class="font-semibold">
                                    {{ $transaction->receivedBy?->name ?? 'System' }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center">

                                <div class="ss-empty">

                                    <div class="ss-empty-icon">
                                        <i data-lucide="receipt" class="h-5 w-5"></i>
                                    </div>

                                    <p class="mt-3 text-xs font-extrabold ss-heading">
                                        No transactions found
                                    </p>

                                    <p class="mt-1 text-[11px] ss-muted">
                                        No savings transactions have been recorded for this account yet.
                                    </p>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if($transactions->hasPages())
            <div class="border-t p-4"
                 style="border-color:var(--ss-border);">
                {{ $transactions->links() }}
            </div>
        @endif

    </section>

</div>

@endsection
