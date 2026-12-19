
@extends('layouts.app')

@section('title', 'Daraja Transaction Details')
@section('page-title', 'Daraja Transaction Details')
@section('page-description', 'View transaction information, payment allocation, processing results and reconciliation history.')

@section('content')

@php
    $statusClass = match ($transaction->status) {
        'successful' => 'dd-status-success',
        'failed' => 'dd-status-failed',
        'pending' => 'dd-status-pending',
        'review' => 'dd-status-review',
        'suspense' => 'dd-status-suspense',
        default => 'dd-status-default',
    };

    $money = fn ($amount) => 'KES ' . number_format((float) ($amount ?? 0), 2);

    /*
    |--------------------------------------------------------------------------
    | Flash and Validation Popup Messages
    |--------------------------------------------------------------------------
    */

    $ddModalMessages = [];
    $ddModalType = 'error';

    if (session('success')) {
        $ddModalType = 'success';
        $ddModalMessages[] = session('success');
    }

    if (session('error')) {
        $ddModalType = 'error';
        $ddModalMessages[] = session('error');
    }

    if ($errors->any()) {
        $ddModalType = 'error';

        foreach ($errors->all() as $error) {
            $ddModalMessages[] = $error;
        }
    }

    $ddModalOpen = count($ddModalMessages) > 0;
@endphp

<style>
    /* =========================================================
       LENDAXIS - DARAJA TRANSACTION DETAILS
    ========================================================= */

    .daraja-details {
        --dd-primary: #1e3a8a;
        --dd-primary-hover: #172f70;
        --dd-text: #243653;
        --dd-muted: #526987;
        --dd-border: #d6dfed;
        --dd-header: #e4eaf6;
        --dd-surface: #f3f6fc;
        --dd-white: #ffffff;

        width: 100%;
        min-width: 0;
        color: var(--dd-text);
    }

    .dark .daraja-details {
        --dd-primary: #93b4ff;
        --dd-primary-hover: #b0c7ff;
        --dd-text: #e2eaf7;
        --dd-muted: #9aacc6;
        --dd-border: #34445e;
        --dd-header: #202e45;
        --dd-surface: #18253a;
        --dd-white: #172338;
    }

    .daraja-details,
    .daraja-details * {
        box-sizing: border-box;
    }

    .daraja-details .dd-card {
        min-width: 0;
        background: var(--dd-white);
        border: 1px solid var(--dd-border);
        border-radius: 8px;
    }

    /* Transaction amount summary */

    .daraja-details .dd-amount-card {
        overflow: hidden;
        padding: 14px 18px;
        border: 1px solid #263b56;
        border-radius: 8px;
        background: #203047;
        color: #ffffff;
    }

    .dark .daraja-details .dd-amount-card {
        border-color: #344a65;
        background: #16263e;
    }

    .daraja-details .dd-amount-top {
        display: flex;
        width: 100%;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
    }

    .daraja-details .dd-amount-main {
        min-width: 0;
        flex: 1 1 auto;
    }

    .daraja-details .dd-amount-label {
        margin: 0;
        color: #cbd8f1;
        font-size: 10px;
        line-height: 1.4;
        font-weight: 600;
    }

    .daraja-details .dd-amount-value {
        margin: 3px 0 0;
        color: #ffffff;
        font-size: 24px;
        line-height: 1.25;
        font-weight: 750;
        letter-spacing: -.035em;
        overflow-wrap: anywhere;
    }

    .daraja-details .dd-amount-actions {
        display: flex;
        flex: 0 0 auto;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        margin-left: auto;
    }

    .daraja-details .dd-back-btn {
        display: inline-flex;
        min-height: 34px;
        flex: 0 0 auto;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 7px 11px;
        border: 1px solid rgba(255,255,255,.35);
        border-radius: 6px;
        background: rgba(255,255,255,.12);
        color: #ffffff;
        font-size: 10px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        transition: .15s ease;
    }

    .daraja-details .dd-back-btn:hover {
        border-color: #ffffff;
        background: rgba(255,255,255,.22);
        color: #ffffff;
    }

    .daraja-details .dd-amount-divider {
        height: 1px;
        margin: 12px 0;
        background: rgba(255,255,255,.18);
    }

    .daraja-details .dd-summary-label {
        margin: 0;
        color: #bdcbea;
        font-size: 9px;
        line-height: 1.4;
        font-weight: 600;
    }

    .daraja-details .dd-summary-value {
        margin: 3px 0 0;
        color: #ffffff;
        font-size: 11px;
        line-height: 1.4;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    /* Status badges */

    .daraja-details .dd-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 5px;
        font-size: 10px;
        font-weight: 750;
        white-space: nowrap;
    }

    .daraja-details .dd-status-success {
        background: #e5f5eb;
        color: #187343;
    }

    .daraja-details .dd-status-failed {
        background: #fee9e9;
        color: #b42318;
    }

    .daraja-details .dd-status-pending,
    .daraja-details .dd-status-suspense {
        background: #fff4dc;
        color: #95600c;
    }

    .daraja-details .dd-status-review {
        background: #fff0e5;
        color: #b45309;
    }

    .daraja-details .dd-status-default {
        background: #e7efff;
        color: #2454a6;
    }

    .dark .daraja-details .dd-status-success {
        background: #173c2d;
        color: #86d9a9;
    }

    .dark .daraja-details .dd-status-failed {
        background: #4b2227;
        color: #fca5a5;
    }

    .dark .daraja-details .dd-status-pending,
    .dark .daraja-details .dd-status-suspense {
        background: #493819;
        color: #f5ca72;
    }

    .dark .daraja-details .dd-status-review {
        background: #4a2b1a;
        color: #fdba74;
    }

    .dark .daraja-details .dd-status-default {
        background: #1c345b;
        color: #9bbcff;
    }

    /* Section headings */

    .daraja-details .dd-section-heading {
        margin: 0;
        color: var(--dd-text);
        font-size: 13px;
        font-weight: 750;
    }

    .daraja-details .dd-section-description {
        margin-top: 4px;
        color: var(--dd-muted);
        font-size: 10px;
        line-height: 1.5;
    }

    .daraja-details .dd-card-header {
        padding: 15px 17px;
        border-bottom: 1px solid var(--dd-border);
    }

    .daraja-details .dd-card-body {
        padding: 17px;
    }

    /* Allocation cards */

    .daraja-details .dd-allocation-card {
        padding: 15px;
    }

    .daraja-details .dd-allocation-label {
        color: var(--dd-muted);
        font-size: 11px;
        font-weight: 600;
    }

    .daraja-details .dd-allocation-value {
        margin-top: 8px;
        color: var(--dd-text);
        font-size: 19px;
        line-height: 1.3;
        font-weight: 750;
        overflow-wrap: anywhere;
    }

    .daraja-details .dd-allocation-received {
        color: var(--dd-primary);
    }

    .daraja-details .dd-allocation-allocated {
        color: #16804b;
    }

    .daraja-details .dd-allocation-suspense {
        color: #a66b12;
    }

    .dark .daraja-details .dd-allocation-allocated {
        color: #72d6a0;
    }

    .dark .daraja-details .dd-allocation-suspense {
        color: #f5ca72;
    }

    /* Information rows */

    .daraja-details .dd-info-list {
        display: flex;
        flex-direction: column;
    }

    .daraja-details .dd-info-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 15px;
        padding: 11px 0;
        border-bottom: 1px solid var(--dd-border);
        font-size: 11px;
    }

    .daraja-details .dd-info-row:first-child {
        padding-top: 0;
    }

    .daraja-details .dd-info-row:last-child {
        padding-bottom: 0;
        border-bottom: 0;
    }

    .daraja-details .dd-info-label {
        flex: 0 0 42%;
        color: var(--dd-muted);
    }

    .daraja-details .dd-info-value {
        min-width: 0;
        color: var(--dd-text);
        font-weight: 650;
        text-align: right;
        overflow-wrap: anywhere;
    }

    /* Processing result */

    .daraja-details .dd-result-text {
        margin-top: 10px;
        color: var(--dd-muted);
        font-size: 11px;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    /* Reconciliation table */

    .daraja-details .dd-table-card {
        overflow: hidden;
    }

    .daraja-details .dd-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .daraja-details .dd-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
        text-align: left;
        font-size: 11px;
    }

    .daraja-details .dd-table thead {
        background: var(--dd-header);
    }

    .daraja-details .dd-table th {
        padding: 11px 14px;
        border-bottom: 1px solid var(--dd-border);
        color: var(--dd-muted);
        font-size: 10px;
        font-weight: 750;
        letter-spacing: .04em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .daraja-details .dd-table td {
        padding: 13px 14px;
        border-bottom: 1px solid var(--dd-border);
        color: var(--dd-text);
        vertical-align: top;
    }

    .daraja-details .dd-table tbody tr {
        transition: background .12s ease;
    }

    .daraja-details .dd-table tbody tr:hover {
        background: var(--dd-surface);
    }

    .daraja-details .dd-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .daraja-details .dd-table-main {
        color: var(--dd-text);
        font-weight: 700;
    }

    .daraja-details .dd-table-note {
        margin-top: 5px;
        color: var(--dd-muted);
        font-size: 10px;
        line-height: 1.5;
        white-space: normal;
    }

    .daraja-details .dd-table-empty {
        padding: 35px 15px !important;
        color: var(--dd-muted) !important;
        text-align: center;
    }

    /* Callback payload */

    .daraja-details .dd-payload {
        max-height: 390px;
        margin: 15px 0 0;
        padding: 15px;
        overflow: auto;
        border: 1px solid #263b35;
        border-radius: 6px;
        background: #101b18;
        color: #9de2bd;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 10px;
        line-height: 1.7;
        white-space: pre;
        tab-size: 4;
    }

    .daraja-details .dd-payload::-webkit-scrollbar {
        width: 7px;
        height: 7px;
    }

    .daraja-details .dd-payload::-webkit-scrollbar-thumb {
        border-radius: 5px;
        background: #40574c;
    }

    /* =========================================================
       DISMISSIBLE FLASH / VALIDATION POPUP
    ========================================================= */

    .dd-flash-overlay {
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(15, 23, 42, .58);
        backdrop-filter: blur(3px);
        -webkit-backdrop-filter: blur(3px);
    }

    .dd-flash-overlay[x-cloak] {
        display: none !important;
    }

    .dd-flash-modal {
        width: 100%;
        max-width: 430px;
        max-height: calc(100vh - 40px);
        overflow-y: auto;
        border: 1px solid #d6dfed;
        border-radius: 10px;
        background: #ffffff;
        color: #243653;
        box-shadow: 0 18px 55px rgba(15, 23, 42, .22);
    }

    .dark .dd-flash-modal {
        border-color: #34445e;
        background: #172338;
        color: #e2eaf7;
    }

    .dd-flash-header {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 20px 20px 15px;
    }

    .dd-flash-icon {
        display: flex;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        font-size: 17px;
    }

    .dd-flash-success .dd-flash-icon {
        background: #e5f5eb;
        color: #187343;
    }

    .dd-flash-error .dd-flash-icon {
        background: #fee9e9;
        color: #b42318;
    }

    .dark .dd-flash-success .dd-flash-icon {
        background: #173c2d;
        color: #86d9a9;
    }

    .dark .dd-flash-error .dd-flash-icon {
        background: #4b2227;
        color: #fca5a5;
    }

    .dd-flash-heading-wrap {
        min-width: 0;
        flex: 1;
    }

    .dd-flash-title {
        margin: 0;
        font-size: 15px;
        line-height: 1.4;
        font-weight: 750;
        color: #1e293b;
    }

    .dark .dd-flash-title {
        color: #e2eaf7;
    }

    .dd-flash-subtitle {
        margin: 5px 0 0;
        color: #64748b;
        font-size: 11px;
        line-height: 1.6;
    }

    .dark .dd-flash-subtitle {
        color: #9aacc6;
    }

    .dd-flash-dismiss {
        display: inline-flex;
        width: 30px;
        height: 30px;
        flex: 0 0 30px;
        align-items: center;
        justify-content: center;
        margin: -5px -5px 0 0;
        border: 0;
        border-radius: 6px;
        background: transparent;
        color: #64748b;
        cursor: pointer;
        transition: background .15s ease, color .15s ease;
    }

    .dd-flash-dismiss:hover {
        background: #f1f5f9;
        color: #1e293b;
    }

    .dark .dd-flash-dismiss:hover {
        background: #263650;
        color: #ffffff;
    }

    .dd-flash-content {
        padding: 0 20px 18px;
    }

    .dd-flash-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .dd-flash-message {
        padding: 10px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        background: #f8fafc;
        color: #334155;
        font-size: 12px;
        line-height: 1.65;
        overflow-wrap: anywhere;
    }

    .dd-flash-success .dd-flash-message {
        border-color: #c8e8d4;
        background: #f0faf4;
        color: #17633b;
    }

    .dd-flash-error .dd-flash-message {
        border-color: #f3cccc;
        background: #fff5f5;
        color: #9f2525;
    }

    .dark .dd-flash-message {
        border-color: #34445e;
        background: #202e45;
        color: #d5dfef;
    }

    .dark .dd-flash-success .dd-flash-message {
        border-color: #285640;
        background: #173c2d;
        color: #b3ebc9;
    }

    .dark .dd-flash-error .dd-flash-message {
        border-color: #63343a;
        background: #4b2227;
        color: #fecaca;
    }

    .dd-flash-footer {
        display: flex;
        justify-content: flex-end;
        padding: 14px 20px 18px;
        border-top: 1px solid #e2e8f0;
    }

    .dark .dd-flash-footer {
        border-color: #34445e;
    }

    .dd-flash-close {
        display: inline-flex;
        min-height: 36px;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 8px 17px;
        border: 1px solid #1e3a8a;
        border-radius: 6px;
        background: #1e3a8a;
        color: #ffffff;
        font-size: 11px;
        font-weight: 750;
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease;
    }

    .dd-flash-close:hover {
        border-color: #172f70;
        background: #172f70;
    }

    .dd-flash-success .dd-flash-close {
        border-color: #187343;
        background: #187343;
    }

    .dd-flash-success .dd-flash-close:hover {
        border-color: #125b34;
        background: #125b34;
    }

    .dd-flash-error .dd-flash-close {
        border-color: #b42318;
        background: #b42318;
    }

    .dd-flash-error .dd-flash-close:hover {
        border-color: #921d14;
        background: #921d14;
    }

    @media (max-width: 640px) {
        .daraja-details .dd-amount-card {
            padding: 12px 13px;
        }

        .daraja-details .dd-amount-top {
            gap: 8px;
        }

        .daraja-details .dd-amount-value {
            font-size: 20px;
        }

        .daraja-details .dd-back-btn {
            min-height: 32px;
            gap: 5px;
            padding: 6px 8px;
            font-size: 9px;
        }

        .daraja-details .dd-amount-actions {
            gap: 5px;
        }

        .daraja-details .dd-status {
            padding: 5px 7px;
            font-size: 9px;
        }

        .daraja-details .dd-amount-divider {
            margin: 10px 0;
        }

        .daraja-details .dd-info-row {
            flex-direction: column;
            gap: 5px;
        }

        .daraja-details .dd-info-label {
            flex-basis: auto;
        }

        .daraja-details .dd-info-value {
            text-align: left;
        }

        .daraja-details .dd-card-body {
            padding: 14px;
        }

        .dd-flash-overlay {
            padding: 14px;
        }

        .dd-flash-modal {
            max-height: calc(100vh - 28px);
        }

        .dd-flash-header {
            padding: 17px 16px 13px;
        }

        .dd-flash-content {
            padding: 0 16px 15px;
        }

        .dd-flash-footer {
            padding: 12px 16px 15px;
        }
    }

    @media (max-width: 380px) {
        .daraja-details .dd-amount-card {
            padding: 11px;
        }

        .daraja-details .dd-amount-top {
            gap: 5px;
        }

        .daraja-details .dd-amount-value {
            font-size: 17px;
        }

        .daraja-details .dd-back-btn {
            gap: 4px;
            padding: 6px;
            font-size: 8px;
        }

        .daraja-details .dd-status {
            padding: 5px 6px;
            font-size: 8px;
        }

        .daraja-details .dd-amount-actions {
            gap: 4px;
        }
    }
</style>

<div class="daraja-details space-y-5">

    {{-- Transaction Amount Summary --}}
    <div class="dd-amount-card">

        <div class="dd-amount-top">

            <div class="dd-amount-main">
                <p class="dd-amount-label">
                    Transaction Amount
                </p>

                <h2 class="dd-amount-value">
                    {{ $transaction->currency }} {{ number_format($transaction->amount, 2) }}
                </h2>
            </div>

            <div class="dd-amount-actions">

                <span class="dd-status {{ $statusClass }}">
                    {{ ucfirst($transaction->status) }}
                </span>

                <a href="{{ route('daraja.transactions.index') }}"
                   class="dd-back-btn">
                    <i class="fa-solid fa-arrow-left"></i>
                    Back
                </a>

            </div>

        </div>

        <div class="dd-amount-divider"></div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">

            <div>
                <p class="dd-summary-label">Transaction Type</p>
                <p class="dd-summary-value">
                    {{ strtoupper($transaction->transaction_type) }}
                </p>
            </div>

            <div>
                <p class="dd-summary-label">Direction</p>
                <p class="dd-summary-value">
                    {{ ucfirst($transaction->direction) }}
                </p>
            </div>

            <div>
                <p class="dd-summary-label">Transaction Date</p>
                <p class="dd-summary-value">
                    {{ $transaction->transacted_at?->format('d M Y H:i:s') ?? 'Not available' }}
                </p>
            </div>

        </div>
    </div>

    {{-- C2B Allocation --}}
    @if($transaction->transaction_type === 'c2b')

        <div>
            <div class="mb-3">
                <h2 class="dd-section-heading">Payment Allocation</h2>
                <p class="dd-section-description">
                    Breakdown of the received payment and its allocation status.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">

                <div class="dd-card dd-allocation-card">
                    <p class="dd-allocation-label">Received</p>
                    <p class="dd-allocation-value dd-allocation-received">
                        {{ $money($transaction->amount) }}
                    </p>
                </div>

                <div class="dd-card dd-allocation-card">
                    <p class="dd-allocation-label">Allocated</p>
                    <p class="dd-allocation-value dd-allocation-allocated">
                        {{ $money($transaction->allocated_amount) }}
                    </p>
                </div>

                <div class="dd-card dd-allocation-card">
                    <p class="dd-allocation-label">Suspense</p>
                    <p class="dd-allocation-value dd-allocation-suspense">
                        {{ $money($transaction->suspense_amount) }}
                    </p>
                </div>

            </div>
        </div>

    @endif

    {{-- Transaction and Customer Information --}}
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">

        {{-- Transaction Information --}}
        <div class="dd-card">

            <div class="dd-card-header">
                <h2 class="dd-section-heading">
                    <i class="fa-solid fa-receipt mr-2 text-blue-700 dark:text-blue-300"></i>
                    Transaction Information
                </h2>
                <p class="dd-section-description">
                    Provider references and transaction processing details.
                </p>
            </div>

            <div class="dd-card-body">
                <dl class="dd-info-list">

                    @foreach([
                        'Local Reference' => $transaction->local_reference,
                        'Safaricom Receipt' => $transaction->provider_receipt,
                        'Conversation ID' => $transaction->conversation_id,
                        'Originator Conversation ID' => $transaction->originator_conversation_id,
                        'Account Reference' => $transaction->account_reference,
                        'Phone Number' => $transaction->phone_number,
                        'Result Code' => $transaction->result_code,
                        'Processed At' => $transaction->processed_at?->format('d M Y H:i:s'),
                    ] as $label => $value)

                        <div class="dd-info-row">
                            <dt class="dd-info-label">{{ $label }}</dt>

                            <dd class="dd-info-value">
                                {{ $value ?: '—' }}
                            </dd>
                        </div>

                    @endforeach

                </dl>
            </div>
        </div>

        {{-- Customer and Loan Information --}}
        <div class="dd-card">

            <div class="dd-card-header">
                <h2 class="dd-section-heading">
                    <i class="fa-solid fa-user-group mr-2 text-blue-700 dark:text-blue-300"></i>
                    Customer and Loan Information
                </h2>
                <p class="dd-section-description">
                    Customer, loan and transaction ownership details.
                </p>
            </div>

            <div class="dd-card-body">
                <dl class="dd-info-list">

                    <div class="dd-info-row">
                        <dt class="dd-info-label">Customer</dt>
                        <dd class="dd-info-value">
                            {{ $transaction->customer
                                ? trim($transaction->customer->first_name.' '.$transaction->customer->last_name)
                                : 'Unmatched customer' }}
                        </dd>
                    </div>

                    <div class="dd-info-row">
                        <dt class="dd-info-label">Customer Number</dt>
                        <dd class="dd-info-value">
                            {{ $transaction->customer?->customer_number ?? '—' }}
                        </dd>
                    </div>

                    <div class="dd-info-row">
                        <dt class="dd-info-label">Loan Number</dt>
                        <dd class="dd-info-value">
                            {{ $transaction->loan?->loan_number ?? 'Not linked' }}
                        </dd>
                    </div>

                    <div class="dd-info-row">
                        <dt class="dd-info-label">Loan Application</dt>
                        <dd class="dd-info-value">
                            {{ $transaction->loan_application_id ?? '—' }}
                        </dd>
                    </div>

                    <div class="dd-info-row">
                        <dt class="dd-info-label">Repayment ID</dt>
                        <dd class="dd-info-value">
                            {{ $transaction->loan_repayment_id ?? '—' }}
                        </dd>
                    </div>

                    <div class="dd-info-row">
                        <dt class="dd-info-label">Initiated By</dt>
                        <dd class="dd-info-value">
                            {{ $transaction->initiatedBy?->name ?? 'System / Callback' }}
                        </dd>
                    </div>

                    <div class="dd-info-row">
                        <dt class="dd-info-label">Loan Finalised At</dt>
                        <dd class="dd-info-value">
                            {{ $transaction->loan_finalized_at?->format('d M Y H:i:s') ?? 'Not finalised' }}
                        </dd>
                    </div>

                </dl>
            </div>
        </div>

    </div>

    {{-- Processing Result --}}
    <div class="dd-card">

        <div class="dd-card-header">
            <h2 class="dd-section-heading">
                <i class="fa-solid fa-circle-info mr-2 text-blue-700 dark:text-blue-300"></i>
                Processing Result
            </h2>
        </div>

        <div class="dd-card-body">
            <p class="dd-result-text">
                {{ $transaction->result_description ?: 'No processing description available.' }}
            </p>
        </div>

    </div>

    {{-- Reconciliation History --}}
    <div class="dd-card dd-table-card">

        <div class="dd-card-header">
            <h2 class="dd-section-heading">
                <i class="fa-solid fa-clock-rotate-left mr-2 text-blue-700 dark:text-blue-300"></i>
                Reconciliation History
            </h2>

            <p class="dd-section-description">
                Recorded actions and changes made during transaction reconciliation.
            </p>
        </div>

        <div class="dd-table-wrap">
            <table class="dd-table">

                <thead>
                    <tr>
                        <th>Action</th>
                        <th>Previous Status</th>
                        <th>New Status</th>
                        <th>Amount</th>
                        <th>Performed By</th>
                        <th>Date</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($transaction->reconciliationLogs as $log)

                        <tr>

                            <td>
                                <p class="dd-table-main">
                                    {{ ucfirst(str_replace('_', ' ', $log->action)) }}
                                </p>

                                @if($log->notes)
                                    <p class="dd-table-note">
                                        {{ $log->notes }}
                                    </p>
                                @endif
                            </td>

                            <td>
                                {{ $log->previous_status ?? '—' }}
                            </td>

                            <td>
                                {{ $log->new_status ?? '—' }}
                            </td>

                            <td class="whitespace-nowrap font-semibold">
                                {{ $log->amount !== null ? $money($log->amount) : '—' }}
                            </td>

                            <td>
                                {{ $log->performedBy?->name ?? 'System' }}
                            </td>

                            <td class="whitespace-nowrap">
                                {{ $log->created_at?->format('d M Y H:i') }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="dd-table-empty">
                                <i class="fa-solid fa-clock-rotate-left mb-2 text-lg"></i>

                                <p class="font-semibold">
                                    No reconciliation activity recorded
                                </p>

                                <p class="mt-1 text-xs">
                                    Reconciliation actions will appear here when recorded.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

    </div>

    {{-- Safaricom Callback Payload --}}
    <div class="dd-card">

        <div class="dd-card-header">
            <h2 class="dd-section-heading">
                <i class="fa-solid fa-code mr-2 text-blue-700 dark:text-blue-300"></i>
                Safaricom Callback Payload
            </h2>

            <p class="dd-section-description">
                Raw callback data received from the Safaricom integration.
            </p>
        </div>

        <div class="dd-card-body">
            <pre class="dd-payload">{{ json_encode($transaction->callback_payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
        </div>

    </div>

</div>

{{-- =========================================================
     DISMISSIBLE FLASH / VALIDATION POPUP
========================================================= --}}

@if($ddModalOpen)

    <div
        x-data="{ open: true }"
        x-cloak
        x-show="open"
        x-transition.opacity.duration.200ms
        @keydown.escape.window="open = false"
        @click.self="open = false"
        class="dd-flash-overlay"
        role="presentation"
    >

        <div
            x-show="open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-2 scale-95"
            class="dd-flash-modal {{ $ddModalType === 'success' ? 'dd-flash-success' : 'dd-flash-error' }}"
            role="dialog"
            aria-modal="true"
            aria-labelledby="dd-flash-title"
            @click.stop
        >

            <div class="dd-flash-header">

                <div class="dd-flash-icon">
                    @if($ddModalType === 'success')
                        <i class="fa-solid fa-check"></i>
                    @else
                        <i class="fa-solid fa-exclamation"></i>
                    @endif
                </div>

                <div class="dd-flash-heading-wrap">

                    <h2 id="dd-flash-title" class="dd-flash-title">
                        {{ $ddModalType === 'success' ? 'Operation Successful' : 'Unable to Complete Request' }}
                    </h2>

                    <p class="dd-flash-subtitle">
                        {{ $ddModalType === 'success'
                            ? 'The system has completed the requested operation.'
                            : 'Please review the message below and try again if necessary.' }}
                    </p>

                </div>

                <button
                    type="button"
                    class="dd-flash-dismiss"
                    @click="open = false"
                    aria-label="Close notification"
                    title="Close"
                >
                    <i class="fa-solid fa-xmark"></i>
                </button>

            </div>

            <div class="dd-flash-content">

                <ul class="dd-flash-list">

                    @foreach($ddModalMessages as $message)

                        <li class="dd-flash-message">
                            {{ $message }}
                        </li>

                    @endforeach

                </ul>

            </div>

            <div class="dd-flash-footer">

                <button
                    type="button"
                    class="dd-flash-close"
                    @click="open = false"
                >
                    <i class="fa-solid fa-check"></i>
                    Close
                </button>

            </div>

        </div>

    </div>

@endif

@endsection
