
@extends('layouts.app')

@section('title', 'Loan Details')

@section('content')
@php
    $money = fn ($value) => 'KES ' . number_format((float) ($value ?? 0), 2);

    $customer = $loan->customer;
    $product = $loan->product;
    $branch = $loan->branch;
    $application = $loan->application;
    $disbursement = $loan->disbursement;

    $customerName = $customer?->full_name
        ?? trim(($customer?->first_name ?? '') . ' ' . ($customer?->last_name ?? ''));

    $paid = (float) $scheduleSummary['total_paid'];
    $totalRepayable = (float) $loan->total_repayable;
    $progress = $totalRepayable > 0
        ? min(100, ($paid / $totalRepayable) * 100)
        : 0;

    $statusStyles = [
        'active' => 'la-badge-active',
        'completed' => 'la-badge-completed',
        'written_off' => 'la-badge-overdue',
        'closed' => '',
    ];

    $loanStatus = $loan->status ?? 'unknown';
    $loanStatusStyle = $statusStyles[$loanStatus] ?? '';

    $detailField = 'la-customer-field';
    $detailLabel = 'la-customer-field-label';
    $detailValue = 'la-customer-field-value';
@endphp

<style>
    .lend-axis-loan-view {
        --la-primary: #1e3a8a;
        --la-primary-hover: #172f70;
        --la-text: #243653;
        --la-heading: #14233a;
        --la-muted: #66758a;
        --la-border: #d6dfed;
        --la-surface: #f3f6fc;
        --la-card: #ffffff;
        --la-table-head: #f3f6fc;
        --la-blue-soft: #edf2fc;
        --la-green: #15803d;
        --la-green-soft: #eff8f2;
        --la-amber: #a16207;
        --la-amber-soft: #fbf7e9;
        --la-red: #be123c;
        --la-red-soft: #fcf1f1;

        width: 100%;
        color: var(--la-text);
        font-size: 13px;
    }

    .lend-axis-loan-view *,
    .lend-axis-loan-view *::before,
    .lend-axis-loan-view *::after {
        box-sizing: border-box;
    }

    .lend-axis-loan-view .la-card {
        min-width: 0;
        border: 1px solid var(--la-border);
        border-radius: 8px;
        background: var(--la-card);
        box-shadow: none;
    }

    .lend-axis-loan-view .la-card-header {
        border-bottom: 1px solid var(--la-border);
        padding: 17px 20px;
    }

    .lend-axis-loan-view .la-card-body {
        padding: 20px;
    }

    .lend-axis-loan-view .la-heading {
        color: var(--la-heading);
        font-size: 14px;
        font-weight: 800;
        letter-spacing: -.01em;
    }

    .lend-axis-loan-view .la-subheading {
        margin-top: 4px;
        color: var(--la-muted);
        font-size: 11px;
        line-height: 1.5;
    }

    .lend-axis-loan-view .la-muted {
        color: var(--la-muted);
    }

    /* Shared detail tile styling - Customer Show pattern */
    .lend-axis-loan-view .la-customer-field {
        min-width: 0;
        padding: 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #f8fafc;
    }

    .lend-axis-loan-view .la-customer-field-label {
        color: var(--la-muted);
        font-size: 10px;
        font-weight: 800;
        line-height: 1.4;
        letter-spacing: .055em;
        text-transform: uppercase;
    }

    .lend-axis-loan-view .la-customer-field-value {
        margin-top: 5px;
        color: var(--la-text);
        font-size: 13px;
        font-weight: 750;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    /* Organisation, loan terms and disbursement use the same tiles */
    .lend-axis-loan-view .la-detail-field {
        min-width: 0;
        padding: 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #f8fafc;
    }

    .lend-axis-loan-view .la-detail-field-label {
        color: var(--la-muted);
        font-size: 10px;
        font-weight: 800;
        line-height: 1.4;
        letter-spacing: .055em;
        text-transform: uppercase;
    }

    .lend-axis-loan-view .la-detail-field-value {
        margin-top: 5px;
        color: var(--la-text);
        font-size: 13px;
        font-weight: 750;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .dark .lend-axis-loan-view .la-customer-field,
    .dark .lend-axis-loan-view .la-detail-field {
        border-color: #334155;
        background: #17243a;
    }

    .dark .lend-axis-loan-view .la-customer-field-label,
    .dark .lend-axis-loan-view .la-detail-field-label {
        color: #94a3b8;
    }

    .dark .lend-axis-loan-view .la-customer-field-value,
    .dark .lend-axis-loan-view .la-detail-field-value {
        color: #e2e8f0;
    }

    .lend-axis-loan-view .la-summary-card {
        min-width: 0;
        border: 1px solid var(--la-border);
        border-radius: 8px;
        background: var(--la-card);
        padding: 17px;
        box-shadow: none;
    }

    .lend-axis-loan-view .la-summary-label {
        color: var(--la-muted);
        font-size: 11px;
        font-weight: 700;
    }

    .lend-axis-loan-view .la-summary-value {
        margin-top: 12px;
        overflow-wrap: anywhere;
        color: var(--la-heading);
        font-size: clamp(17px, 2vw, 23px);
        font-weight: 850;
        letter-spacing: -.025em;
        line-height: 1.35;
    }

    .lend-axis-loan-view .la-summary-note {
        margin-top: 6px;
        color: var(--la-muted);
        font-size: 10px;
        line-height: 1.5;
    }

    .lend-axis-loan-view .la-icon-box {
        display: flex;
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border: 1px solid #c6d3ed;
        border-radius: 8px;
        background: var(--la-blue-soft);
        color: var(--la-primary);
    }

    .lend-axis-loan-view .la-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: 1px solid transparent;
        border-radius: 6px;
        padding: 5px 9px;
        font-size: 10px;
        font-weight: 800;
        line-height: 1.4;
    }

    .lend-axis-loan-view .la-badge-active {
        border-color: #bbd9c6;
        background: var(--la-green-soft);
        color: #245c38;
    }

    .lend-axis-loan-view .la-badge-completed {
        border-color: #c6d3ed;
        background: var(--la-blue-soft);
        color: var(--la-primary);
    }

    .lend-axis-loan-view .la-badge-overdue {
        border-color: #e8c4c4;
        background: var(--la-red-soft);
        color: #8c3030;
    }

    .lend-axis-loan-view .la-progress-track {
        height: 10px;
        overflow: hidden;
        border: 1px solid var(--la-border);
        border-radius: 3px;
        background: var(--la-surface);
    }

    .lend-axis-loan-view .la-progress-bar {
        height: 100%;
        border-radius: 3px;
        background: var(--la-primary);
        transition: width .2s ease;
    }

    /* Finance tiles */
    .lend-axis-loan-view .la-finance-tile {
        min-width: 0;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #f8fafc;
        padding: 12px;
    }

    .lend-axis-loan-view .la-finance-tile .la-detail-value {
        margin-top: 5px;
        overflow-wrap: anywhere;
        color: var(--la-text);
        font-size: 16px;
        font-weight: 850;
        line-height: 1.5;
    }

    .lend-axis-loan-view .la-finance-highlight {
        border-color: #c6d3ed;
        background: #edf2fc;
    }

    .lend-axis-loan-view .la-finance-highlight .la-detail-value {
        color: var(--la-primary);
    }

    .dark .lend-axis-loan-view .la-finance-tile {
        border-color: #334155;
        background: #17243a;
    }

    .dark .lend-axis-loan-view .la-finance-tile .la-detail-value {
        color: #e2e8f0;
    }

    .dark .lend-axis-loan-view .la-finance-highlight {
        border-color: #344b78;
        background: #1b3157;
    }

    .dark .lend-axis-loan-view .la-finance-highlight .la-detail-value {
        color: #b2c9ff;
    }

    .lend-axis-loan-view .la-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .lend-axis-loan-view .la-table {
        width: 100%;
        min-width: 950px;
        border-collapse: collapse;
        text-align: left;
    }

    .lend-axis-loan-view .la-table thead {
        background: var(--la-table-head);
    }

    .lend-axis-loan-view .la-table th {
        padding: 13px 16px;
        border-bottom: 1px solid var(--la-border);
        color: var(--la-muted);
        font-size: 10px;
        font-weight: 850;
        letter-spacing: .045em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .lend-axis-loan-view .la-table td {
        padding: 13px 16px;
        border-bottom: 1px solid var(--la-border);
        color: var(--la-text);
        font-size: 12px;
        white-space: nowrap;
    }

    .lend-axis-loan-view .la-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .lend-axis-loan-view .la-table tbody tr:hover {
        background: var(--la-surface);
    }

    .lend-axis-loan-view .la-table .la-table-strong {
        color: var(--la-heading);
        font-weight: 800;
    }

    .lend-axis-loan-view .la-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--la-border);
        border-radius: 6px;
        background: var(--la-surface);
        padding: 5px 8px;
        color: var(--la-text);
        font-size: 10px;
        font-weight: 800;
        text-transform: capitalize;
    }

    .lend-axis-loan-view .la-status-paid {
        border-color: #bbd9c6;
        background: var(--la-green-soft);
        color: #245c38;
    }

    .lend-axis-loan-view .la-status-partial {
        border-color: #e8d9ad;
        background: var(--la-amber-soft);
        color: #795c1d;
    }

    .lend-axis-loan-view .la-status-overdue {
        border-color: #e8c4c4;
        background: var(--la-red-soft);
        color: #8c3030;
    }

    .lend-axis-loan-view .la-status-completed {
        border-color: #c6d3ed;
        background: var(--la-blue-soft);
        color: var(--la-primary);
    }

    .lend-axis-loan-view .la-empty {
        border: 1px dashed var(--la-border);
        border-radius: 8px;
        background: var(--la-surface);
        padding: 25px 18px;
        text-align: center;
        color: var(--la-muted);
        font-size: 12px;
    }

    .lend-axis-loan-view .la-history-item {
        min-width: 0;
        border: 1px solid var(--la-border);
        border-radius: 8px;
        background: var(--la-surface);
        padding: 14px;
    }

    .lend-axis-loan-view .la-history-title {
        color: var(--la-heading);
        font-size: 12px;
        font-weight: 800;
    }

    .lend-axis-loan-view .la-history-meta {
        margin-top: 5px;
        color: var(--la-muted);
        font-size: 10px;
        line-height: 1.6;
    }

    .lend-axis-loan-view .la-history-comment {
        margin-top: 9px;
        color: var(--la-text);
        font-size: 12px;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .lend-axis-loan-view .la-back-link {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: var(--la-muted);
        font-size: 12px;
        font-weight: 750;
        transition: color .15s ease;
    }

    .lend-axis-loan-view .la-back-link:hover {
        color: var(--la-primary);
    }

    .lend-axis-loan-view .la-action {
        display: inline-flex;
        min-height: 38px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: 1px solid var(--la-border);
        border-radius: 7px;
        background: var(--la-card);
        padding: 0 14px;
        color: var(--la-text);
        font-size: 11px;
        font-weight: 800;
        transition: background .15s ease, border-color .15s ease;
    }

    .lend-axis-loan-view .la-action:hover {
        border-color: #aabbd7;
        background: var(--la-surface);
    }

    .lend-axis-loan-view .la-divider {
        border-color: var(--la-border);
    }

    .lend-axis-loan-view .la-text-green {
        color: var(--la-green);
    }

    .lend-axis-loan-view .la-text-amber {
        color: var(--la-amber);
    }

    .lend-axis-loan-view .la-text-red {
        color: var(--la-red);
    }

    .lend-axis-loan-view .la-text-blue {
        color: var(--la-primary);
    }

    .dark .lend-axis-loan-view {
        --la-primary: #93b4ff;
        --la-primary-hover: #b2c9ff;
        --la-text: #c9d5e7;
        --la-heading: #e2eaf6;
        --la-muted: #a8b8d0;
        --la-border: #34445e;
        --la-surface: #1b2940;
        --la-card: #17243a;
        --la-table-head: #1b2940;
        --la-blue-soft: #1b3157;
        --la-green: #86d6a5;
        --la-green-soft: #123323;
        --la-amber: #f0d69b;
        --la-amber-soft: #392d19;
        --la-red: #f3b9c0;
        --la-red-soft: #3b1d27;
    }

    .dark .lend-axis-loan-view .la-badge-active,
    .dark .lend-axis-loan-view .la-status-paid {
        border-color: #285b43;
        background: #123323;
        color: #a7e0bd;
    }

    .dark .lend-axis-loan-view .la-badge-completed,
    .dark .lend-axis-loan-view .la-status-completed {
        border-color: #344b78;
        background: #1b3157;
        color: #b2c9ff;
    }

    .dark .lend-axis-loan-view .la-badge-overdue,
    .dark .lend-axis-loan-view .la-status-overdue {
        border-color: #713b43;
        background: #3b1d27;
        color: #f3b9c0;
    }

    .dark .lend-axis-loan-view .la-status-partial {
        border-color: #70572e;
        background: #392d19;
        color: #f0d69b;
    }

    .dark .lend-axis-loan-view .la-icon-box {
        border-color: #344b78;
        background: #1b3157;
        color: #b2c9ff;
    }

    .dark .lend-axis-loan-view .la-action {
        border-color: var(--la-border);
        background: var(--la-card);
        color: var(--la-text);
    }

    .dark .lend-axis-loan-view .la-action:hover {
        background: #24344f;
    }

    .dark .lend-axis-loan-view .la-table tbody tr:hover {
        background: #1d2c45;
    }

    @media (max-width: 640px) {
        .lend-axis-loan-view .la-card-body {
            padding: 15px;
        }

        .lend-axis-loan-view .la-card-header {
            padding: 15px;
        }

        .lend-axis-loan-view .la-summary-card {
            padding: 14px;
        }

        .lend-axis-loan-view .la-summary-value {
            font-size: 18px;
        }

        .lend-axis-loan-view .la-action {
            width: 100%;
        }
    }
</style>

<div class="lend-axis-loan-view space-y-5">

    {{-- Main balance cards --}}
    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
        <div class="la-summary-card">
            <p class="la-summary-label">Principal disbursed</p>
            <p class="la-summary-value">{{ $money($loan->principal_amount) }}</p>
            <p class="la-summary-note">Original loan principal</p>
        </div>

        <div class="la-summary-card">
            <p class="la-summary-label">Total repayable</p>
            <p class="la-summary-value">{{ $money($loan->total_repayable) }}</p>
            <p class="la-summary-note">Principal plus interest</p>
        </div>

        <div class="la-summary-card">
            <p class="la-summary-label">Total collected</p>
            <p class="la-summary-value la-text-green">
                {{ $money($scheduleSummary['total_paid']) }}
            </p>
            <p class="la-summary-note">Payments allocated to instalments</p>
        </div>

        <div class="la-summary-card">
            <p class="la-summary-label">Outstanding balance</p>
            <p class="la-summary-value la-text-amber">
                {{ $money($loan->outstanding_balance) }}
            </p>
            <p class="la-summary-note">Current loan balance</p>
        </div>
    </div>

    {{-- Repayment progress --}}
    <section class="la-card la-card-body">
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <h2 class="la-heading">Repayment progress</h2>
                <p class="la-subheading">
                    Collected amount compared with the total scheduled repayment.
                </p>
            </div>

            <p class="text-xl font-extrabold text-[#1e3a8a] dark:text-[#93b4ff]">
                {{ number_format($progress, 1) }}%
            </p>
        </div>

        <div class="la-progress-track mt-5">
            <div class="la-progress-bar" style="width: {{ $progress }}%"></div>
        </div>

        <div class="mt-3 flex flex-wrap justify-between gap-2 text-[11px] text-[#66758a] dark:text-slate-400">
            <span>Collected: {{ $money($scheduleSummary['total_paid']) }}</span>
            <span>Remaining scheduled: {{ $money($scheduleSummary['remaining']) }}</span>
        </div>
    </section>

    {{-- Customer and organisation details --}}
    <div class="grid grid-cols-1 gap-4 xl:grid-cols-2">

        {{-- Customer information --}}
        <section class="la-card">
            <div class="la-card-header flex items-center gap-3">
                <span class="la-icon-box">
                    <i data-lucide="user-round" class="h-5 w-5"></i>
                </span>

                <div>
                    <h2 class="la-heading">Customer information</h2>
                    <p class="la-subheading">Borrower account details</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-3 p-5 sm:grid-cols-2">
                <div class="la-customer-field">
                    <p class="la-customer-field-label">Customer name</p>
                    <p class="la-customer-field-value">{{ $customerName ?: '—' }}</p>
                </div>

                <div class="la-customer-field">
                    <p class="la-customer-field-label">Phone number</p>
                    <p class="la-customer-field-value">{{ $customer?->phone ?? '—' }}</p>
                </div>

                <div class="la-customer-field">
                    <p class="la-customer-field-label">National ID</p>
                    <p class="la-customer-field-value">{{ $customer?->national_id ?? '—' }}</p>
                </div>

                <div class="la-customer-field">
                    <p class="la-customer-field-label">Customer number</p>
                    <p class="la-customer-field-value">{{ $customer?->customer_number ?? '—' }}</p>
                </div>

                <div class="la-customer-field">
                    <p class="la-customer-field-label">Customer status</p>
                    <p class="la-customer-field-value capitalize">{{ $customer?->status ?? '—' }}</p>
                </div>

                <div class="la-customer-field">
                    <p class="la-customer-field-label">Loan officer</p>
                    <p class="la-customer-field-value">{{ $loan->loanOfficer?->name ?? '—' }}</p>
                </div>
            </div>
        </section>

        {{-- Organisation details - Customer Show tile styling --}}
        <section class="la-card">
            <div class="la-card-header flex items-center gap-3">
                <span class="la-icon-box">
                    <i data-lucide="landmark" class="h-5 w-5"></i>
                </span>

                <div>
                    <h2 class="la-heading">Organisational details</h2>
                    <p class="la-subheading">Loan ownership and responsible office</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-3 p-5 sm:grid-cols-2">
                <div class="la-detail-field">
                    <p class="la-detail-field-label">Region</p>
                    <p class="la-detail-field-value">{{ $branch?->area?->region?->name ?? '—' }}</p>
                </div>

                <div class="la-detail-field">
                    <p class="la-detail-field-label">Area</p>
                    <p class="la-detail-field-value">{{ $branch?->area?->name ?? '—' }}</p>
                </div>

                <div class="la-detail-field">
                    <p class="la-detail-field-label">Branch</p>
                    <p class="la-detail-field-value">{{ $branch?->name ?? '—' }}</p>
                </div>

                <div class="la-detail-field">
                    <p class="la-detail-field-label">Branch code</p>
                    <p class="la-detail-field-value">{{ $branch?->code ?? '—' }}</p>
                </div>
            </div>
        </section>
    </div>

    {{-- Loan terms and calculation --}}
    <section class="la-card">
        <div class="la-card-header flex items-center gap-3">
            <span class="la-icon-box">
                <i data-lucide="file-text" class="h-5 w-5"></i>
            </span>

            <div>
                <h2 class="la-heading">Loan terms and calculation</h2>
                <p class="la-subheading">Approved loan structure and repayment terms</p>
            </div>
        </div>

        {{-- All loan term details use Customer Show tile styling --}}
        <div class="grid grid-cols-1 gap-3 p-5 sm:grid-cols-2 lg:grid-cols-4">
            <div class="la-detail-field">
                <p class="la-detail-field-label">Loan product</p>
                <p class="la-detail-field-value">{{ $product?->name ?? '—' }}</p>
            </div>

            <div class="la-detail-field">
                <p class="la-detail-field-label">Interest rate</p>
                <p class="la-detail-field-value">{{ number_format((float) $loan->interest_rate, 2) }}%</p>
            </div>

            <div class="la-detail-field">
                <p class="la-detail-field-label">Interest method</p>
                <p class="la-detail-field-value capitalize">{{ str_replace('_', ' ', $loan->interest_method) }}</p>
            </div>

            <div class="la-detail-field">
                <p class="la-detail-field-label">Interest rate basis</p>
                <p class="la-detail-field-value capitalize">{{ $loan->interest_rate_basis }}</p>
            </div>

            <div class="la-detail-field">
                <p class="la-detail-field-label">Repayment frequency</p>
                <p class="la-detail-field-value capitalize">{{ $loan->repayment_frequency }}</p>
            </div>

            <div class="la-detail-field">
                <p class="la-detail-field-label">Repayment term</p>
                <p class="la-detail-field-value">
                    {{ $loan->repayment_term }}
                    {{ ucfirst($loan->repayment_frequency) }} instalments
                </p>
            </div>

            <div class="la-detail-field">
                <p class="la-detail-field-label">Total interest</p>
                <p class="la-detail-field-value">{{ $money($loan->total_interest) }}</p>
            </div>

            <div class="la-detail-field">
                <p class="la-detail-field-label">Instalment amount</p>
                <p class="la-detail-field-value">{{ $money($loan->installment_amount) }}</p>
            </div>

            <div class="la-detail-field">
                <p class="la-detail-field-label">First payment date</p>
                <p class="la-detail-field-value">{{ $loan->first_payment_date?->format('d M Y') ?? '—' }}</p>
            </div>

            <div class="la-detail-field">
                <p class="la-detail-field-label">Maturity date</p>
                <p class="la-detail-field-value">{{ $loan->maturity_date?->format('d M Y') ?? '—' }}</p>
            </div>

            <div class="la-detail-field">
                <p class="la-detail-field-label">Disbursement date</p>
                <p class="la-detail-field-value">{{ $loan->disbursed_at?->format('d M Y, H:i') ?? '—' }}</p>
            </div>

            <div class="la-detail-field">
                <p class="la-detail-field-label">Loan created</p>
                <p class="la-detail-field-value">{{ $loan->created_at?->format('d M Y') ?? '—' }}</p>
            </div>
        </div>

        {{-- Outstanding finance figures --}}
        <div class="grid grid-cols-1 gap-3 border-t border-slate-100 p-5 dark:border-slate-700 sm:grid-cols-3">
            <div class="la-finance-tile">
                <p class="la-detail-field-label">Outstanding principal</p>
                <p class="la-detail-field-value">{{ $money($loan->outstanding_principal) }}</p>
            </div>

            <div class="la-finance-tile">
                <p class="la-detail-field-label">Outstanding interest</p>
                <p class="la-detail-field-value">{{ $money($loan->outstanding_interest) }}</p>
            </div>

            <div class="la-finance-tile la-finance-highlight">
                <p class="la-detail-field-label">Outstanding total</p>
                <p class="la-detail-field-value la-text-amber">{{ $money($loan->outstanding_balance) }}</p>
            </div>
        </div>
    </section>

    {{-- Disbursement record --}}
    <section class="la-card">
        <div class="la-card-header flex items-center gap-3">
            <span class="la-icon-box">
                <i data-lucide="banknote" class="h-5 w-5"></i>
            </span>

            <div>
                <h2 class="la-heading">Disbursement record</h2>
                <p class="la-subheading">Actual release of loan funds</p>
            </div>
        </div>

        <div class="p-5">
            @if($disbursement)
                {{-- Disbursement details use Customer Show tile styling --}}
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="la-detail-field">
                        <p class="la-detail-field-label">Disbursed amount</p>
                        <p class="la-detail-field-value la-text-green">{{ $money($disbursement->amount) }}</p>
                    </div>

                    <div class="la-detail-field">
                        <p class="la-detail-field-label">Payment method</p>
                        <p class="la-detail-field-value capitalize">{{ $disbursement->payment_method }}</p>
                    </div>

                    <div class="la-detail-field">
                        <p class="la-detail-field-label">Reference</p>
                        <p class="la-detail-field-value">{{ $disbursement->reference ?? '—' }}</p>
                    </div>

                    <div class="la-detail-field">
                        <p class="la-detail-field-label">Released by</p>
                        <p class="la-detail-field-value">{{ $disbursement->disbursedBy?->name ?? '—' }}</p>
                    </div>

                    <div class="la-detail-field">
                        <p class="la-detail-field-label">Release date</p>
                        <p class="la-detail-field-value">{{ $disbursement->disbursed_at?->format('d M Y, H:i') ?? '—' }}</p>
                    </div>

                    <div class="la-detail-field sm:col-span-2 lg:col-span-3">
                        <p class="la-detail-field-label">Notes</p>
                        <p class="la-detail-field-value font-medium">
                            {{ $disbursement->notes ?: 'No disbursement notes recorded.' }}
                        </p>
                    </div>
                </div>
            @else
                <div class="la-empty">
                    <div class="mb-2 flex justify-center">
                        <i data-lucide="banknote" class="h-6 w-6"></i>
                    </div>
                    <p class="font-extrabold">No disbursement record found.</p>
                    <p class="mt-1 text-[11px]">
                        This loan does not currently have a linked disbursement record.
                    </p>
                </div>
            @endif
        </div>
    </section>

    {{-- Repayment summary --}}
    <section class="la-card la-card-body">
        <div class="mb-5">
            <h2 class="la-heading">Repayment summary</h2>
            <p class="la-subheading">
                Performance based on the loan repayment schedule.
            </p>
        </div>

        <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
            <div class="la-finance-tile">
                <p class="la-detail-field-label">Total instalments</p>
                <p class="la-detail-value text-2xl">{{ $scheduleSummary['installments'] }}</p>
            </div>

            <div class="la-finance-tile">
                <p class="la-detail-field-label">Paid instalments</p>
                <p class="la-detail-value text-2xl la-text-green">{{ $scheduleSummary['paid_installments'] }}</p>
            </div>

            <div class="la-finance-tile">
                <p class="la-detail-field-label">Pending instalments</p>
                <p class="la-detail-value text-2xl la-text-amber">{{ $scheduleSummary['pending_installments'] }}</p>
            </div>

            <div class="la-finance-tile">
                <p class="la-detail-field-label">Overdue instalments</p>
                <p class="la-detail-value text-2xl la-text-red">{{ $overdueSchedules->count() }}</p>
            </div>
        </div>
    </section>

    {{-- Repayment schedule --}}
    <section class="la-card overflow-hidden">
        <div class="la-card-header">
            <h2 class="la-heading">Repayment schedule</h2>
            <p class="la-subheading">
                Instalment due dates, principal, interest and payment allocation.
            </p>
        </div>

        <div class="la-table-wrap">
            <table class="la-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Due date</th>
                        <th class="text-right">Principal due</th>
                        <th class="text-right">Interest due</th>
                        <th class="text-right">Total due</th>
                        <th class="text-right">Total paid</th>
                        <th class="text-right">Balance</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($loan->repaymentSchedules as $schedule)
                        @php
                            $scheduleBalance = max(
                                0,
                                (float) $schedule->total_due - (float) $schedule->total_paid
                            );

                            $scheduleStatus = $schedule->status;

                            $isScheduleOverdue =
                                $schedule->due_date
                                && $schedule->due_date->lt(today())
                                && in_array($scheduleStatus, ['pending', 'partial']);

                            $scheduleStyle = $isScheduleOverdue
                                ? 'la-status-overdue'
                                : match ($scheduleStatus) {
                                    'paid' => 'la-status-paid',
                                    'partial' => 'la-status-partial',
                                    default => '',
                                };
                        @endphp

                        <tr>
                            <td class="la-table-strong">{{ $schedule->installment_number }}</td>

                            <td>
                                <span class="{{ $isScheduleOverdue ? 'font-extrabold text-rose-700 dark:text-rose-300' : '' }}">
                                    {{ $schedule->due_date?->format('d M Y') ?? '—' }}
                                </span>

                                @if($isScheduleOverdue)
                                    <span class="mt-1 block text-[9px] font-extrabold uppercase text-rose-700 dark:text-rose-300">
                                        Overdue
                                    </span>
                                @endif
                            </td>

                            <td class="text-right">{{ $money($schedule->principal_due) }}</td>
                            <td class="text-right">{{ $money($schedule->interest_due) }}</td>
                            <td class="text-right la-table-strong">{{ $money($schedule->total_due) }}</td>
                            <td class="text-right font-extrabold text-emerald-700 dark:text-emerald-300">
                                {{ $money($schedule->total_paid) }}
                            </td>
                            <td class="text-right la-table-strong">{{ $money($scheduleBalance) }}</td>

                            <td>
                                <span class="la-status {{ $scheduleStyle }}">
                                    {{ $isScheduleOverdue ? 'overdue' : $scheduleStatus }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center">
                                No repayment schedule has been generated for this loan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Approval history --}}
    <section class="la-card la-card-body">
        <div class="mb-5 flex items-center gap-3">
            <span class="la-icon-box">
                <i data-lucide="shield-check" class="h-5 w-5"></i>
            </span>

            <div>
                <h2 class="la-heading">Approval history</h2>
                <p class="la-subheading">
                    Recorded decisions for the originating application
                </p>
            </div>
        </div>

        @if($application && $application->approvals->isNotEmpty())
            <div class="space-y-3">
                @foreach($application->approvals->sortBy('created_at') as $approval)
                    <div class="flex gap-3">
                        <div class="la-icon-box mt-1">
                            <i data-lucide="check-check" class="h-4 w-4"></i>
                        </div>

                        <div class="la-history-item min-w-0 flex-1">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <p class="la-history-title capitalize">
                                    {{ str_replace('_', ' ', $approval->stage) }}
                                </p>

                                <span class="la-status">
                                    {{ $approval->decision }}
                                </span>
                            </div>

                            <p class="la-history-meta">
                                {{ $approval->approver?->name ?? 'Approver unavailable' }}
                                · {{ $approval->decided_at?->format('d M Y, H:i') ?? 'Not recorded' }}
                            </p>

                            @if($approval->comments)
                                <p class="la-history-comment">{{ $approval->comments }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="la-empty">
                No approval records are linked to this loan.
            </div>
        @endif

        @if($application && $application->approvalLogs->isNotEmpty())
            <div class="mt-6 border-t border-slate-100 pt-5 dark:border-slate-700">
                <h3 class="la-heading mb-4">Audit activity</h3>

                <div class="space-y-3">
                    @foreach($application->approvalLogs->sortBy('performed_at') as $log)
                        <div class="la-history-item">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <p class="la-history-title capitalize">
                                    {{ str_replace('_', ' ', $log->action) }}
                                    <span class="font-medium text-slate-500 dark:text-slate-400">
                                        · {{ str_replace('_', ' ', $log->stage) }}
                                    </span>
                                </p>

                                <span class="la-history-meta mt-0">
                                    {{ $log->performed_at?->format('d M Y, H:i') ?? '—' }}
                                </span>
                            </div>

                            <p class="la-history-meta">
                                By {{ $log->performedBy?->name ?? 'User unavailable' }}
                            </p>

                            @if($log->comments)
                                <p class="la-history-comment">{{ $log->comments }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </section>

</div>
@endsection
