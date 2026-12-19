@extends('layouts.app')

@section('title', 'Daraja Reconciliation')
@section('page-title', 'Daraja Reconciliation')
@section('page-description', 'Review unmatched collections, failed payments and disbursements requiring investigation.')

@section('content')

<style>
    /* =========================================================
       LENDAXIS - DARAJA RECONCILIATION
    ========================================================= */

    .daraja-reconciliation {
        --dr-primary: #1e3a8a;
        --dr-primary-hover: #172f70;
        --dr-text: #243653;
        --dr-muted: #526987;
        --dr-border: #d6dfed;
        --dr-header: #e4eaf6;
        --dr-surface: #f3f6fc;
        --dr-white: #ffffff;
        --dr-input: #ffffff;

        width: 100%;
        min-width: 0;
        color: var(--dr-text);
    }

    .dark .daraja-reconciliation {
        --dr-primary: #93b4ff;
        --dr-primary-hover: #b0c7ff;
        --dr-text: #e2eaf7;
        --dr-muted: #9aacc6;
        --dr-border: #34445e;
        --dr-header: #202e45;
        --dr-surface: #18253a;
        --dr-white: #172338;
        --dr-input: #111d30;
    }

    .daraja-reconciliation,
    .daraja-reconciliation * {
        box-sizing: border-box;
    }

    .daraja-reconciliation .dr-card {
        min-width: 0;
        background: var(--dr-white);
        border: 1px solid var(--dr-border);
        border-radius: 8px;
    }

    /* Page header */

    .daraja-reconciliation .dr-page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
    }

    .daraja-reconciliation .dr-page-title {
        margin: 0;
        color: var(--dr-text);
        font-size: 20px;
        line-height: 1.4;
        font-weight: 750;
        letter-spacing: -0.025em;
    }

    .daraja-reconciliation .dr-page-description {
        margin: 4px 0 0;
        color: var(--dr-muted);
        font-size: 12px;
        line-height: 1.5;
    }

    .daraja-reconciliation .dr-back-btn {
        display: inline-flex;
        min-height: 38px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 8px 13px;
        border: 1px solid var(--dr-border);
        border-radius: 6px;
        background: var(--dr-white);
        color: var(--dr-muted);
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        transition: .15s ease;
    }

    .daraja-reconciliation .dr-back-btn:hover {
        background: var(--dr-surface);
        color: var(--dr-primary);
        border-color: var(--dr-primary);
    }

    /* KPI cards */

    .daraja-reconciliation .dr-kpi-card {
        display: flex;
        min-width: 0;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 16px;
    }

    .daraja-reconciliation .dr-kpi-label {
        margin: 0;
        color: var(--dr-muted);
        font-size: 11px;
        font-weight: 650;
    }

    .daraja-reconciliation .dr-kpi-value {
        margin: 8px 0 0;
        color: var(--dr-text);
        font-size: 22px;
        line-height: 1.2;
        font-weight: 750;
        letter-spacing: -0.03em;
        overflow-wrap: anywhere;
    }

    .daraja-reconciliation .dr-kpi-description {
        margin: 6px 0 0;
        color: var(--dr-muted);
        font-size: 10px;
        line-height: 1.5;
    }

    .daraja-reconciliation .dr-kpi-icon {
        display: flex;
        width: 39px;
        height: 39px;
        flex: 0 0 39px;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
        font-size: 15px;
    }

    .daraja-reconciliation .dr-icon-amber {
        background: #fff4dc;
        color: #95600c;
    }

    .daraja-reconciliation .dr-icon-orange {
        background: #fff0e5;
        color: #b45309;
    }

    .daraja-reconciliation .dr-icon-blue {
        background: #e7efff;
        color: #2454a6;
    }

    .dark .daraja-reconciliation .dr-icon-amber {
        background: #493819;
        color: #f5ca72;
    }

    .dark .daraja-reconciliation .dr-icon-orange {
        background: #4a2b1a;
        color: #fdba74;
    }

    .dark .daraja-reconciliation .dr-icon-blue {
        background: #1c345b;
        color: #9bbcff;
    }

    .daraja-reconciliation .dr-kpi-amber {
        color: #a66b12;
    }

    .daraja-reconciliation .dr-kpi-orange {
        color: #c05a13;
    }

    .daraja-reconciliation .dr-kpi-blue {
        color: #2454a6;
    }

    .dark .daraja-reconciliation .dr-kpi-amber {
        color: #f5ca72;
    }

    .dark .daraja-reconciliation .dr-kpi-orange {
        color: #fdba74;
    }

    .dark .daraja-reconciliation .dr-kpi-blue {
        color: #9bbcff;
    }

    /* Failed transaction alert */

    .daraja-reconciliation .dr-alert {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 15px 17px;
        border: 1px solid #f0caca;
        border-left: 3px solid #c24141;
        border-radius: 7px;
        background: #fff7f7;
    }

    .dark .daraja-reconciliation .dr-alert {
        border-color: #63343a;
        border-left-color: #ef7777;
        background: #2a1c25;
    }

    .daraja-reconciliation .dr-alert-content {
        display: flex;
        min-width: 0;
        align-items: flex-start;
        gap: 12px;
    }

    .daraja-reconciliation .dr-alert-icon {
        display: flex;
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        background: #fee9e9;
        color: #b42318;
        font-size: 14px;
    }

    .dark .daraja-reconciliation .dr-alert-icon {
        background: #4b2227;
        color: #fca5a5;
    }

    .daraja-reconciliation .dr-alert-title {
        margin: 0;
        color: #a52b2b;
        font-size: 12px;
        font-weight: 750;
    }

    .dark .daraja-reconciliation .dr-alert-title {
        color: #fca5a5;
    }

    .daraja-reconciliation .dr-alert-description {
        margin: 4px 0 0;
        color: #a64a4a;
        font-size: 11px;
        line-height: 1.5;
    }

    .dark .daraja-reconciliation .dr-alert-description {
        color: #e7a4a4;
    }

    .daraja-reconciliation .dr-alert-count {
        display: inline-flex;
        min-width: 36px;
        height: 30px;
        flex: 0 0 auto;
        align-items: center;
        justify-content: center;
        padding: 0 9px;
        border-radius: 5px;
        background: #fee9e9;
        color: #b42318;
        font-size: 12px;
        font-weight: 750;
    }

    .dark .daraja-reconciliation .dr-alert-count {
        background: #4b2227;
        color: #fca5a5;
    }

    /* Table section */

    .daraja-reconciliation .dr-table-card {
        overflow: hidden;
    }

    .daraja-reconciliation .dr-table-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 16px 17px;
        border-bottom: 1px solid var(--dr-border);
    }

    .daraja-reconciliation .dr-section-title {
        margin: 0;
        color: var(--dr-text);
        font-size: 13px;
        font-weight: 750;
    }

    .daraja-reconciliation .dr-section-description {
        margin: 4px 0 0;
        color: var(--dr-muted);
        font-size: 11px;
        line-height: 1.5;
    }

    .daraja-reconciliation .dr-attention-label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 9px;
        border: 1px solid var(--dr-border);
        border-radius: 5px;
        color: var(--dr-muted);
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .daraja-reconciliation .dr-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .daraja-reconciliation .dr-table {
        width: 100%;
        min-width: 1120px;
        border-collapse: collapse;
        text-align: left;
        font-size: 12px;
    }

    .daraja-reconciliation .dr-table thead {
        background: var(--dr-header);
    }

    .daraja-reconciliation .dr-table th {
        padding: 11px 13px;
        border-bottom: 1px solid var(--dr-border);
        color: var(--dr-muted);
        font-size: 10px;
        font-weight: 750;
        letter-spacing: .045em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .daraja-reconciliation .dr-table td {
        padding: 13px;
        border-bottom: 1px solid var(--dr-border);
        color: var(--dr-text);
        vertical-align: middle;
    }

    .daraja-reconciliation .dr-table tbody tr {
        transition: background .12s ease;
    }

    .daraja-reconciliation .dr-table tbody tr:hover {
        background: var(--dr-surface);
    }

    .daraja-reconciliation .dr-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .daraja-reconciliation .dr-main-text {
        color: var(--dr-text);
        font-size: 11px;
        font-weight: 700;
    }

    .daraja-reconciliation .dr-secondary-text {
        margin-top: 4px;
        color: var(--dr-muted);
        font-size: 10px;
        line-height: 1.5;
    }

    .daraja-reconciliation .dr-amount {
        color: var(--dr-text);
        font-size: 11px;
        font-weight: 750;
        white-space: nowrap;
    }

    .daraja-reconciliation .dr-suspense-amount {
        color: #a66b12;
        font-size: 11px;
        font-weight: 750;
        white-space: nowrap;
    }

    .dark .daraja-reconciliation .dr-suspense-amount {
        color: #f5ca72;
    }

    .daraja-reconciliation .dr-type {
        display: inline-flex;
        padding: 4px 7px;
        border-radius: 4px;
        background: var(--dr-surface);
        color: var(--dr-muted);
        font-size: 10px;
        font-weight: 750;
        white-space: nowrap;
    }

    /* Status badges */

    .daraja-reconciliation .dr-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 10px;
        font-weight: 750;
        white-space: nowrap;
    }

    .daraja-reconciliation .dr-status-suspense {
        background: #fff4dc;
        color: #95600c;
    }

    .daraja-reconciliation .dr-status-review {
        background: #fff0e5;
        color: #b45309;
    }

    .daraja-reconciliation .dr-status-failed {
        background: #fee9e9;
        color: #b42318;
    }

    .daraja-reconciliation .dr-status-default {
        background: #e7efff;
        color: #2454a6;
    }

    .dark .daraja-reconciliation .dr-status-suspense {
        background: #493819;
        color: #f5ca72;
    }

    .dark .daraja-reconciliation .dr-status-review {
        background: #4a2b1a;
        color: #fdba74;
    }

    .dark .daraja-reconciliation .dr-status-failed {
        background: #4b2227;
        color: #fca5a5;
    }

    .dark .daraja-reconciliation .dr-status-default {
        background: #1c345b;
        color: #9bbcff;
    }

    /* Issue descriptions */

    .daraja-reconciliation .dr-issue {
        display: block;
        min-width: 190px;
        max-width: 290px;
        color: var(--dr-muted);
        font-size: 10px;
        line-height: 1.55;
        white-space: normal;
    }

    .daraja-reconciliation .dr-investigate-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        color: var(--dr-primary);
        font-size: 11px;
        font-weight: 750;
        text-decoration: none;
        white-space: nowrap;
    }

    .daraja-reconciliation .dr-investigate-link:hover {
        text-decoration: underline;
    }

    /* Empty state and pagination */

    .daraja-reconciliation .dr-empty {
        padding: 45px 16px !important;
        color: var(--dr-muted) !important;
        text-align: center;
    }

    .daraja-reconciliation .dr-empty-icon {
        display: flex;
        width: 42px;
        height: 42px;
        align-items: center;
        justify-content: center;
        margin: 0 auto 10px;
        border-radius: 50%;
        background: var(--dr-surface);
        color: var(--dr-primary);
        font-size: 17px;
    }

    .daraja-reconciliation .dr-empty-title {
        color: var(--dr-text);
        font-size: 12px;
        font-weight: 750;
    }

    .daraja-reconciliation .dr-empty-description {
        margin-top: 4px;
        color: var(--dr-muted);
        font-size: 10px;
    }

    .daraja-reconciliation .dr-pagination {
        padding: 13px 17px;
        border-top: 1px solid var(--dr-border);
    }

    .daraja-reconciliation .dr-pagination nav {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
    }

    .daraja-reconciliation .dr-pagination p {
        color: var(--dr-muted);
        font-size: 11px;
    }

    .daraja-reconciliation .dr-pagination a,
    .daraja-reconciliation .dr-pagination span[aria-current="page"] span {
        border-radius: 5px;
    }

    /* Responsive */

    @media (max-width: 640px) {
        .daraja-reconciliation .dr-page-title {
            font-size: 18px;
        }

        .daraja-reconciliation .dr-page-header {
            align-items: flex-start;
        }

        .daraja-reconciliation .dr-back-btn {
            width: 100%;
        }

        .daraja-reconciliation .dr-kpi-value {
            font-size: 20px;
        }

        .daraja-reconciliation .dr-alert {
            align-items: flex-start;
        }

        .daraja-reconciliation .dr-table-header {
            align-items: flex-start;
        }

        .daraja-reconciliation .dr-pagination {
            padding: 12px;
        }
    }
</style>

<div class="daraja-reconciliation space-y-5">
    {{-- Reconciliation KPIs --}}
    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">

        {{-- Suspense Transactions --}}
        <div class="dr-card dr-kpi-card">
            <div class="min-w-0">
                <p class="dr-kpi-label">
                    Suspense Transactions
                </p>

                <p class="dr-kpi-value dr-kpi-amber">
                    {{ number_format($stats['suspense_count']) }}
                </p>

                <p class="dr-kpi-description">
                    Collections requiring allocation review
                </p>
            </div>
        </div>

        {{-- Suspense Amount --}}
        <div class="dr-card dr-kpi-card">
            <div class="min-w-0">
                <p class="dr-kpi-label">
                    Suspense Amount
                </p>

                <p class="dr-kpi-value dr-kpi-amber">
                    KES {{ number_format($stats['suspense_amount'], 2) }}
                </p>

                <p class="dr-kpi-description">
                    Outstanding C2B suspense balances
                </p>
            </div>
        </div>

        {{-- Under Review --}}
        <div class="dr-card dr-kpi-card">
            <div class="min-w-0">
                <p class="dr-kpi-label">
                    Under Review
                </p>

                <p class="dr-kpi-value dr-kpi-orange">
                    {{ number_format($stats['review_count']) }}
                </p>

                <p class="dr-kpi-description">
                    Transactions requiring investigation
                </p>
            </div>
        </div>

        {{-- Unfinalised Disbursements --}}
        <div class="dr-card dr-kpi-card">
            <div class="min-w-0">
                <p class="dr-kpi-label">
                    Unfinalised Disbursements
                </p>

                <p class="dr-kpi-value dr-kpi-blue">
                    {{ number_format($stats['unfinalised_count']) }}
                </p>

                <p class="dr-kpi-description">
                    Successful B2C payouts without finalised loans
                </p>
            </div>
        </div>

    </div>

    {{-- Failed Transactions Alert --}}
    <div class="dr-alert">

        <div class="dr-alert-content">
            <div class="dr-alert-icon">
                <i class="fa-solid fa-circle-exclamation"></i>
            </div>

            <div class="min-w-0">
                <h2 class="dr-alert-title">
                    Failed Transactions
                </h2>

                <p class="dr-alert-description">
                    These transactions have been marked failed by the callback service and may require investigation.
                </p>
            </div>
        </div>

        <span class="dr-alert-count">
            {{ number_format($stats['failed_count']) }}
        </span>

    </div>

    {{-- Transactions Requiring Attention --}}
    <div class="dr-card dr-table-card">

        <div class="dr-table-header">
            <div>
                <h2 class="dr-section-title">
                    Transactions Requiring Attention
                </h2>

                <p class="dr-section-description">
                    Review transaction details and callback responses before taking accounting action.
                </p>
            </div>
               <a href="{{ route('daraja.transactions.index') }}"
           class="dr-back-btn">
           
            All Transactions
        </a>            
        </div>

        <div class="dr-table-wrap">
            <table class="dr-table">

                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Customer</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Suspense</th>
                        <th>Status</th>
                        <th>Issue</th>
                        <th class="text-right">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($transactions as $transaction)

                        @php
                            $statusClass = match ($transaction->status) {
                                'failed' => 'dr-status-failed',
                                'review' => 'dr-status-review',
                                'suspense' => 'dr-status-suspense',
                                default => 'dr-status-default',
                            };
                        @endphp

                        <tr>

                            {{-- Reference --}}
                            <td>
                                <p class="dr-main-text">
                                    {{ $transaction->provider_receipt ?: $transaction->local_reference }}
                                </p>

                                <p class="dr-secondary-text">
                                    {{ $transaction->phone_number ?: '—' }}
                                </p>
                            </td>

                            {{-- Customer --}}
                            <td>
                                <p class="dr-main-text">
                                    {{ $transaction->customer
                                        ? trim($transaction->customer->first_name.' '.$transaction->customer->last_name)
                                        : 'Unmatched customer' }}
                                </p>

                                <p class="dr-secondary-text">
                                    {{ $transaction->customer?->customer_number ?? $transaction->account_reference ?? '—' }}
                                </p>
                            </td>

                            {{-- Transaction Type --}}
                            <td>
                                <span class="dr-type">
                                    {{ strtoupper($transaction->transaction_type) }}
                                </span>
                            </td>

                            {{-- Amount --}}
                            <td>
                                <span class="dr-amount">
                                    KES {{ number_format($transaction->amount, 2) }}
                                </span>
                            </td>

                            {{-- Suspense Amount --}}
                            <td>
                                <span class="dr-suspense-amount">
                                    KES {{ number_format($transaction->suspense_amount, 2) }}
                                </span>
                            </td>

                            {{-- Status --}}
                            <td>
                                <span class="dr-status {{ $statusClass }}">
                                    {{ ucfirst($transaction->status) }}
                                </span>
                            </td>

                            {{-- Issue --}}
                            <td>
                                <span class="dr-issue">
                                    @if($transaction->status === 'suspense')
                                        {{ $transaction->result_description ?: 'Payment is not fully allocated.' }}

                                    @elseif($transaction->status === 'review')
                                        {{ $transaction->result_description ?: 'Manual investigation required.' }}

                                    @elseif($transaction->status === 'failed')
                                        {{ $transaction->result_description ?: 'Payment failed.' }}

                                    @elseif($transaction->transaction_type === 'b2c' && !$transaction->loan_finalized_at)
                                        Successful payout awaiting loan finalisation.
                                    @endif
                                </span>
                            </td>

                            {{-- Action --}}
                            <td class="text-right">
                                <a href="{{ route('daraja.transactions.show', $transaction) }}"
                                   class="dr-investigate-link">
                                    Investigate
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="dr-empty">

                                <div class="dr-empty-icon">
                                    <i class="fa-solid fa-circle-check"></i>
                                </div>

                                <p class="dr-empty-title">
                                    No transactions require reconciliation
                                </p>

                                <p class="dr-empty-description">
                                    There are currently no transactions awaiting investigation.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        <div class="dr-pagination">
            {{ $transactions->links() }}
        </div>

    </div>

</div>


{{-- LEND-AXIS SUCCESS / ERROR MESSAGE MODAL --}}
@php
    $modalSuccess = session('success') ?? session('status');
    $modalError = session('error') ?? session('danger');
    $modalValidationErrors = $errors->all();
    $modalType = $modalError || count($modalValidationErrors) ? 'error' : 'success';
    $modalMessage = $modalError ?: $modalSuccess;
@endphp

<style>
    .la-message-overlay {
        position: fixed; inset: 0; z-index: 99999;
        display: flex; align-items: center; justify-content: center;
        padding: 18px; background: rgba(15, 23, 42, .58);
        backdrop-filter: blur(3px);
    }
    .la-message-dialog {
        width: 100%; max-width: 430px; overflow: hidden;
        border: 1px solid #dbe3ef; border-radius: 12px;
        background: #fff; color: #1e293b;
        box-shadow: 0 22px 65px rgba(15, 23, 42, .24);
        animation: laMessageIn .18s ease-out;
    }
    .dark .la-message-dialog {
        border-color: #334155; background: #172338; color: #e2eaf7;
        box-shadow: 0 22px 65px rgba(0, 0, 0, .42);
    }
    .la-message-top { padding: 25px 25px 18px; text-align: center; }
    .la-message-icon {
        display: flex; width: 54px; height: 54px; margin: 0 auto 14px;
        align-items: center; justify-content: center; border-radius: 50%;
        font-size: 23px;
    }
    .la-message-dialog.is-success .la-message-icon { background: #e5f5ec; color: #187342; }
    .la-message-dialog.is-error .la-message-icon { background: #fee9e9; color: #b42318; }
    .dark .la-message-dialog.is-success .la-message-icon { background: #153c2b; color: #75d6a0; }
    .dark .la-message-dialog.is-error .la-message-icon { background: #4b2227; color: #fca5a5; }
    .la-message-title { margin: 0; font-size: 17px; font-weight: 800; color: #1e3a8a; }
    .dark .la-message-title { color: #b0c7ff; }
    .la-message-text { margin: 8px 0 0; color: #526987; font-size: 12px; line-height: 1.65; overflow-wrap: anywhere; }
    .dark .la-message-text { color: #aabbd3; }
    .la-message-errors {
        max-height: 180px; overflow: auto; margin: 16px 20px 0; padding: 12px 14px;
        border: 1px solid #f1cccc; border-radius: 7px; background: #fff7f7;
        color: #a52b2b; font-size: 11px; line-height: 1.6; text-align: left;
    }
    .dark .la-message-errors { border-color: #63343a; background: #2a1c25; color: #fca5a5; }
    .la-message-errors ul { margin: 0; padding-left: 18px; list-style: disc; }
    .la-message-footer { padding: 0 25px 23px; }
    .la-message-close {
        display: inline-flex; width: 100%; min-height: 39px; align-items: center; justify-content: center;
        border: 1px solid #1e3a8a; border-radius: 7px; background: #1e3a8a;
        color: #fff; font-size: 12px; font-weight: 750; cursor: pointer; transition: background .15s ease;
    }
    .la-message-close:hover { background: #172f70; }
    .la-message-dialog.is-error .la-message-close { border-color: #b42318; background: #b42318; }
    .la-message-dialog.is-error .la-message-close:hover { background: #921d15; }
    @keyframes laMessageIn { from { opacity: 0; transform: translateY(8px) scale(.985); } to { opacity: 1; transform: translateY(0) scale(1); } }
    @media (prefers-reduced-motion: reduce) { .la-message-dialog { animation: none; } }
</style>

<div id="laMessageModal" class="la-message-overlay" style="display:none"
     role="presentation" aria-hidden="true">
    <section class="la-message-dialog {{ $modalType === 'error' ? 'is-error' : 'is-success' }}"
             role="alertdialog" aria-modal="true" aria-labelledby="laMessageTitle"
             aria-describedby="laMessageText">
        <div class="la-message-top">
            <div class="la-message-icon" aria-hidden="true">
                <i class="fa-solid {{ $modalType === 'error' ? 'fa-circle-exclamation' : 'fa-circle-check' }}"></i>
            </div>
            <h2 id="laMessageTitle" class="la-message-title">
                {{ $modalType === 'error' ? 'Action could not be completed' : 'Success' }}
            </h2>
            <p id="laMessageText" class="la-message-text">
                {{ $modalMessage ?: ($modalType === 'error' ? 'Please review the errors below and try again.' : 'Your request was completed successfully.') }}
            </p>
        </div>

        @if(count($modalValidationErrors))
            <div class="la-message-errors">
                <ul>
                    @foreach($modalValidationErrors as $modalValidationError)
                        <li>{{ $modalValidationError }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="la-message-footer">
            <button type="button" class="la-message-close" onclick="window.closeLaMessageModal()">
                {{ $modalType === 'error' ? 'Review and continue' : 'Continue' }}
            </button>
        </div>
    </section>
</div>

<script>
    (function () {
        const modal = document.getElementById('laMessageModal');
        if (!modal) return;

        window.closeLaMessageModal = function () {
            modal.style.display = 'none';
            modal.setAttribute('aria-hidden', 'true');
        };

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && modal.style.display !== 'none') {
                window.closeLaMessageModal();
            }
        });

        const shouldShow = @json((bool) $modalMessage || count($modalValidationErrors));
        if (shouldShow) {
            modal.style.display = 'flex';
            modal.setAttribute('aria-hidden', 'false');
            setTimeout(function () {
                const closeButton = modal.querySelector('.la-message-close');
                if (closeButton) closeButton.focus();
            }, 40);
        }
    })();
</script>
@endsection