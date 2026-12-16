@extends('layouts.app')

@section('title', 'M-Pesa Transaction Details')
@section('page-title', 'Transaction Details')
@section('page-description', 'M-Pesa payment information and reconciliation history')

@section('content')

@php
    $money = fn ($amount) => 'KES ' . number_format((float) $amount, 2);

    $isSuspense = $transaction->posting_status === 'unmatched';

    $status = strtolower((string) $transaction->status);
    $postingStatus = strtolower((string) $transaction->posting_status);

    $statusType = match ($status) {
        'successful' => 'success',
        'failed' => 'danger',
        'pending', 'received' => 'info',
        default => 'muted',
    };

    $postingType = match ($postingStatus) {
        'posted' => 'success',
        'unmatched' => 'warning',
        'pending' => 'info',
        'failed' => 'danger',
        'reversed' => 'muted',
        default => 'muted',
    };

    $customerName = $transaction->customer
        ? ($transaction->customer->fullName ?? trim(
            ($transaction->customer->first_name ?? '') . ' ' .
            ($transaction->customer->middle_name ?? '') . ' ' .
            ($transaction->customer->last_name ?? '')
        ))
        : null;
@endphp

<style>
    /* =========================================================
       LENDAXIS M-PESA TRANSACTION DETAILS
    ========================================================= */

    .mpesa-show {
        --ms-primary: #1e3a8a;
        --ms-primary-hover: #172f70;
        --ms-text: #243653;
        --ms-heading: #172b4d;
        --ms-muted: #718096;
        --ms-border: #d6dfed;
        --ms-surface: #ffffff;
        --ms-background: #f3f6fc;
        --ms-header: #e4eaf6;
        --ms-row: #f8faff;
        --ms-code-bg: #101b2e;

        width: 100%;
        color: var(--ms-text);
        font-size: 13px;
    }

    .mpesa-show,
    .mpesa-show * {
        box-sizing: border-box;
    }

    .mpesa-show .ms-card {
        background: var(--ms-surface);
        border: 1px solid var(--ms-border);
        border-radius: 8px;
    }

    /* TOP BAR */

    .mpesa-show .ms-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }

    .mpesa-show .ms-back-link {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: var(--ms-primary);
        font-size: 12px;
        font-weight: 800;
        text-decoration: none;
    }

    .mpesa-show .ms-back-link:hover {
        color: var(--ms-primary-hover);
        text-decoration: underline;
    }

    .mpesa-show .ms-status-group {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px;
    }

    /* BADGES */

    .mpesa-show .ms-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 9px;
        border-radius: 5px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .mpesa-show .ms-badge-success {
        color: #166534;
        background: #dcfce7;
    }

    .mpesa-show .ms-badge-info {
        color: #1e40af;
        background: #dbeafe;
    }

    .mpesa-show .ms-badge-warning {
        color: #92400e;
        background: #fef3c7;
    }

    .mpesa-show .ms-badge-danger {
        color: #991b1b;
        background: #fee2e2;
    }

    .mpesa-show .ms-badge-muted {
        color: #475569;
        background: #e2e8f0;
    }

    /* AMOUNT CARD */

    .mpesa-show .ms-amount-card {
        padding: 19px 20px;
    }

    .mpesa-show .ms-section-label {
        color: var(--ms-muted);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .07em;
        text-transform: uppercase;
    }

    .mpesa-show .ms-amount {
        margin-top: 7px;
        color: var(--ms-heading);
        font-size: 29px;
        font-weight: 800;
        line-height: 1.25;
        font-variant-numeric: tabular-nums;
    }

    .mpesa-show .ms-amount-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 9px;
        color: var(--ms-muted);
        font-size: 11px;
        font-weight: 600;
    }

    .mpesa-show .ms-meta-separator {
        color: var(--ms-border);
    }

    /* INFORMATION GRID */

    .mpesa-show .ms-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
        align-items: start;
    }

    .mpesa-show .ms-info-card {
        overflow: hidden;
    }

    .mpesa-show .ms-card-heading {
        padding: 12px 15px;
        color: var(--ms-heading);
        background: var(--ms-header);
        border-bottom: 1px solid var(--ms-border);
        font-size: 12px;
        font-weight: 800;
    }

    .mpesa-show .ms-card-body {
        padding: 15px;
    }

    /* DETAIL ROWS */

    .mpesa-show .ms-detail-list {
        display: flex;
        flex-direction: column;
    }

    .mpesa-show .ms-detail-row {
        display: grid;
        grid-template-columns: minmax(0, .9fr) minmax(0, 1.1fr);
        gap: 12px;
        padding: 10px 0;
        border-bottom: 1px solid var(--ms-border);
    }

    .mpesa-show .ms-detail-row:first-child {
        padding-top: 0;
    }

    .mpesa-show .ms-detail-row:last-child {
        padding-bottom: 0;
        border-bottom: 0;
    }

    .mpesa-show .ms-detail-label {
        color: var(--ms-muted);
        font-size: 11px;
        font-weight: 600;
    }

    .mpesa-show .ms-detail-value {
        min-width: 0;
        color: var(--ms-heading);
        font-size: 11px;
        font-weight: 700;
        text-align: right;
        overflow-wrap: anywhere;
    }

    /* CUSTOMER AND ACCOUNTING */

    .mpesa-show .ms-account-block {
        padding: 12px 0;
        border-bottom: 1px solid var(--ms-border);
    }

    .mpesa-show .ms-account-block:first-child {
        padding-top: 0;
    }

    .mpesa-show .ms-account-block:last-child {
        padding-bottom: 0;
        border-bottom: 0;
    }

    .mpesa-show .ms-account-label {
        color: var(--ms-muted);
        font-size: 10px;
        font-weight: 700;
    }

    .mpesa-show .ms-account-value {
        margin-top: 5px;
        color: var(--ms-heading);
        font-size: 12px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .mpesa-show .ms-account-subtext {
        margin-top: 4px;
        color: var(--ms-muted);
        font-size: 10px;
    }

    .mpesa-show .ms-account-warning {
        color: #b45309;
    }

    .mpesa-show .ms-failure-reason {
        margin-top: 9px;
        padding: 9px 10px;
        color: #991b1b;
        background: #fee2e2;
        border: 1px solid #fecaca;
        border-radius: 6px;
        font-size: 11px;
        line-height: 1.5;
    }

    /* RAW PAYLOAD */

    .mpesa-show .ms-payload-card {
        overflow: hidden;
    }

    .mpesa-show .ms-payload {
        margin: 0;
        padding: 16px;
        color: #86efac;
        background: var(--ms-code-bg);
        border-radius: 6px;
        font-family: Consolas, Monaco, 'Courier New', monospace;
        font-size: 11px;
        line-height: 1.65;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
        overflow-x: auto;
        max-height: 520px;
        overflow-y: auto;
    }

    /* SUSPENSE NOTICE */

    .mpesa-show .ms-suspense-notice {
        padding: 14px 15px;
        color: #92400e;
        background: #fffbeb;
        border: 1px solid #fcd34d;
        border-radius: 8px;
    }

    .mpesa-show .ms-suspense-title {
        font-size: 12px;
        font-weight: 800;
    }

    .mpesa-show .ms-suspense-text {
        margin-top: 5px;
        font-size: 11px;
        line-height: 1.6;
    }

    /* DARK MODE */

    html.dark .mpesa-show,
    .dark .mpesa-show {
        --ms-primary: #93c5fd;
        --ms-primary-hover: #bfdbfe;
        --ms-text: #d4deed;
        --ms-heading: #edf3fc;
        --ms-muted: #94a3b8;
        --ms-border: #334155;
        --ms-surface: #172338;
        --ms-background: #111c30;
        --ms-header: #202f49;
        --ms-row: #1d2c44;
        --ms-code-bg: #0b1424;
    }

    html.dark .mpesa-show .ms-badge-success,
    .dark .mpesa-show .ms-badge-success {
        color: #86efac;
        background: #14532d;
    }

    html.dark .mpesa-show .ms-badge-info,
    .dark .mpesa-show .ms-badge-info {
        color: #93c5fd;
        background: #1e3a5f;
    }

    html.dark .mpesa-show .ms-badge-warning,
    .dark .mpesa-show .ms-badge-warning {
        color: #fcd34d;
        background: #713f12;
    }

    html.dark .mpesa-show .ms-badge-danger,
    .dark .mpesa-show .ms-badge-danger {
        color: #fca5a5;
        background: #7f1d1d;
    }

    html.dark .mpesa-show .ms-badge-muted,
    .dark .mpesa-show .ms-badge-muted {
        color: #cbd5e1;
        background: #334155;
    }

    html.dark .mpesa-show .ms-account-warning,
    .dark .mpesa-show .ms-account-warning {
        color: #fbbf24;
    }

    html.dark .mpesa-show .ms-failure-reason,
    .dark .mpesa-show .ms-failure-reason {
        color: #fca5a5;
        background: #451a1a;
        border-color: #7f1d1d;
    }

    html.dark .mpesa-show .ms-suspense-notice,
    .dark .mpesa-show .ms-suspense-notice {
        color: #fcd34d;
        background: #422006;
        border-color: #92400e;
    }

    /* RESPONSIVE */

    @media (max-width: 900px) {
        .mpesa-show .ms-info-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .mpesa-show .ms-topbar {
            align-items: flex-start;
            flex-direction: column;
        }

        .mpesa-show .ms-amount-card {
            padding: 16px;
        }

        .mpesa-show .ms-amount {
            font-size: 25px;
        }

        .mpesa-show .ms-card-body {
            padding: 13px;
        }

        .mpesa-show .ms-detail-row {
            grid-template-columns: minmax(0, .85fr) minmax(0, 1.15fr);
            gap: 8px;
        }

        .mpesa-show .ms-status-group {
            width: 100%;
        }
    }
</style>

<div class="mpesa-show space-y-4">

    {{-- TOP BAR --}}
    <div class="ms-topbar">

        <a href="{{ route('mpesa-transactions.index') }}"
           class="ms-back-link">
            <span aria-hidden="true">←</span>
            Back to M-Pesa Transactions
        </a>

        <div class="ms-status-group">
            <span class="ms-badge ms-badge-{{ $statusType }}">
                {{ ucfirst($transaction->status) }}
            </span>

            <span class="ms-badge ms-badge-{{ $postingType }}">
                {{ $isSuspense ? 'Suspense / Unmatched' : ucfirst($transaction->posting_status) }}
            </span>
        </div>

    </div>

    {{-- TRANSACTION AMOUNT --}}
    <div class="ms-card ms-amount-card">
        <div class="ms-section-label">Transaction Amount</div>

        <div class="ms-amount">
            {{ $money($transaction->amount) }}
        </div>

        <div class="ms-amount-meta">
            <span>{{ strtoupper($transaction->currency) }}</span>
            <span class="ms-meta-separator">|</span>
            <span>{{ ucfirst($transaction->direction) }}</span>
            <span class="ms-meta-separator">|</span>
            <span>{{ strtoupper($transaction->provider) }}</span>
        </div>
    </div>

    {{-- TRANSACTION INFORMATION --}}
    <div class="ms-info-grid">

        {{-- PROVIDER INFORMATION --}}
        <div class="ms-card ms-info-card">

            <div class="ms-card-heading">
                Provider Transaction Information
            </div>

            <div class="ms-card-body">
                <div class="ms-detail-list">

                    @foreach([
                        'M-Pesa Receipt Number' => $transaction->mpesa_receipt_number,
                        'Provider Reference' => $transaction->provider_reference,
                        'Merchant Reference' => $transaction->merchant_reference,
                        'External Reference' => $transaction->external_reference,
                        'Account Reference' => $transaction->account_reference,
                        'Phone Number' => $transaction->phone_number,
                        'Transaction Type' => $transaction->transaction_type,
                        'Result Code' => $transaction->result_code,
                        'Result Description' => $transaction->result_description,
                        'Received At' => $transaction->received_at?->format('d M Y H:i:s'),
                        'Processed At' => $transaction->processed_at?->format('d M Y H:i:s'),
                        'Recorded At' => $transaction->created_at?->format('d M Y H:i:s'),
                    ] as $label => $value)

                        <div class="ms-detail-row">
                            <div class="ms-detail-label">
                                {{ $label }}
                            </div>

                            <div class="ms-detail-value">
                                {{ filled($value) ? $value : '—' }}
                            </div>
                        </div>

                    @endforeach

                </div>
            </div>

        </div>

        {{-- CUSTOMER AND ACCOUNTING INFORMATION --}}
        <div class="ms-card ms-info-card">

            <div class="ms-card-heading">
                Customer & Accounting Information
            </div>

            <div class="ms-card-body">

                {{-- CUSTOMER --}}
                <div class="ms-account-block">
                    <div class="ms-account-label">Customer</div>

                    <div class="ms-account-value">
                        @if ($transaction->customer)
                            {{ $customerName ?: '—' }}
                        @else
                            <span class="ms-account-warning">
                                Customer not matched
                            </span>
                        @endif
                    </div>

                    <div class="ms-account-subtext">
                        {{ $transaction->customer?->customer_number ?? 'No customer number linked' }}
                    </div>
                </div>

                {{-- LOAN --}}
                <div class="ms-account-block">
                    <div class="ms-account-label">Loan</div>

                    <div class="ms-account-value">
                        {{ $transaction->loan?->loan_number ?? 'No loan linked' }}
                    </div>
                </div>

                {{-- LOAN APPLICATION --}}
                <div class="ms-account-block">
                    <div class="ms-account-label">Loan Application</div>

                    <div class="ms-account-value">
                        {{ $transaction->loanApplication?->application_number ?? ($transaction->loan_application_id ?? 'No application linked') }}
                    </div>
                </div>

                {{-- SAVINGS ACCOUNT --}}
                <div class="ms-account-block">
                    <div class="ms-account-label">Savings Account</div>

                    <div class="ms-account-value">
                        {{ $transaction->savingsAccount?->account_number ?? 'No savings account linked' }}
                    </div>
                </div>

                {{-- POSTING STATUS --}}
                <div class="ms-account-block">
                    <div class="ms-account-label">Posting Status</div>

                    <div class="ms-account-value">
                        <span class="ms-badge ms-badge-{{ $postingType }}">
                            {{ ucfirst($transaction->posting_status) }}
                        </span>
                    </div>

                    @if ($transaction->failure_reason)
                        <div class="ms-failure-reason">
                            {{ $transaction->failure_reason }}
                        </div>
                    @endif
                </div>

            </div>

        </div>

    </div>

    {{-- ORIGINAL PROVIDER CALLBACK PAYLOAD --}}
    <div class="ms-card ms-payload-card">

        <div class="ms-card-heading">
            Original Provider Callback Payload
        </div>

        <div class="p-3">
            <pre class="ms-payload">{{ json_encode($transaction->raw_payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) ?: 'No callback payload stored.' }}</pre>
        </div>

    </div>

    {{-- SUSPENSE NOTICE --}}
    @if ($isSuspense)
        <div class="ms-suspense-notice">

            <div class="ms-suspense-title">
                This transaction is in suspense
            </div>

            <p class="ms-suspense-text">
                The payment has not yet been allocated to a customer account, loan repayment or savings transaction.
                Do not manually change balances until the transaction has been verified and reconciled.
            </p>

        </div>
    @endif

</div>
@endsection