
@extends('layouts.app')

@section('title', 'Loan Product Details')

@section('content')

<style>
    .lp-details-page {
        --lp-primary: #1e3a8a;
        --lp-primary-hover: #172f70;
        --lp-text: #243653;
        --lp-muted: #526987;
        --lp-line: #d6dfed;
        --lp-card: var(--card, #ffffff);
        --lp-surface: #f3f6fc;
        --lp-header: #e4eaf6;
        color: var(--lp-text);
    }

    .dark .lp-details-page {
        --lp-primary: #93b4ff;
        --lp-primary-hover: #b2c9ff;
        --lp-text: #e2eaf6;
        --lp-muted: #a8b8d0;
        --lp-line: #34445e;
        --lp-card: #17243a;
        --lp-surface: #1b2940;
        --lp-header: #172b50;
    }

    .lp-details-page .lp-card {
        background: var(--lp-card);
        border: 1px solid var(--lp-line);
        border-radius: 8px;
        box-shadow: none !important;
        min-width: 0;
    }

    .lp-details-page .lp-card-title {
        color: var(--lp-primary);
        font-size: 15px;
        font-weight: 800;
        letter-spacing: -0.01em;
    }

    .lp-details-page .lp-detail-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        padding: 11px 0;
        border-bottom: 1px solid var(--lp-line);
    }

    .lp-details-page .lp-detail-row:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .lp-details-page .lp-detail-label {
        color: var(--lp-muted);
        font-size: 13px;
        line-height: 1.5;
    }

    .lp-details-page .lp-detail-value {
        color: var(--lp-text);
        font-size: 13px;
        font-weight: 700;
        text-align: right;
        overflow-wrap: anywhere;
    }

    .lp-details-page .lp-back-link {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: var(--lp-primary);
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: color .15s ease;
    }

    .lp-details-page .lp-back-link:hover {
        color: var(--lp-primary-hover);
    }

    .lp-details-page .lp-edit-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 40px;
        padding: 9px 16px;
        border: 1px solid var(--lp-primary);
        border-radius: 8px;
        background: var(--lp-primary);
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        transition: background .15s ease, border-color .15s ease;
    }

    .lp-details-page .lp-edit-btn:hover {
        background: var(--lp-primary-hover);
        border-color: var(--lp-primary-hover);
    }

    .lp-details-page .lp-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 40px;
        padding: 9px 14px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 800;
        white-space: nowrap;
    }

    .lp-details-page .lp-status-active {
        color: #166534;
        background: #dcfce7;
        border-color: #bbf7d0;
    }

    .lp-details-page .lp-status-inactive {
        color: #475569;
        background: #f1f5f9;
        border-color: #e2e8f0;
    }

    .dark .lp-details-page .lp-status-active {
        color: #bbf7d0;
        background: #123b2b;
        border-color: #246044;
    }

    .dark .lp-details-page .lp-status-inactive {
        color: #cbd5e1;
        background: #29364b;
        border-color: #40516a;
    }

    .lp-details-page .lp-success {
        padding: 13px 15px;
        border: 1px solid #bbf7d0;
        border-radius: 8px;
        background: #f0fdf4;
        color: #166534;
        font-size: 13px;
        font-weight: 600;
    }

    .dark .lp-details-page .lp-success {
        background: #123b2b;
        border-color: #246044;
        color: #bbf7d0;
    }

    .lp-details-page .lp-description {
        padding-top: 15px;
        border-top: 1px solid var(--lp-line);
    }

    .lp-details-page .lp-record-item {
        padding: 13px 14px;
        border: 1px solid var(--lp-line);
        border-radius: 8px;
        background: var(--lp-surface);
    }

    .lp-details-page .lp-summary-card {
        padding: 20px;
        background: var(--lp-card);
        border: 1px solid var(--lp-line);
        border-left: 4px solid var(--lp-primary);
        border-radius: 8px;
        box-shadow: none !important;
    }

    .lp-details-page .lp-summary-stat {
        min-width: 0;
        padding: 12px 14px;
        border: 1px solid var(--lp-line);
        border-radius: 8px;
        background: var(--lp-surface);
    }

    .lp-details-page .lp-summary-stat-label {
        display: block;
        margin-bottom: 5px;
        color: var(--lp-muted);
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .045em;
    }

    .lp-details-page .lp-summary-stat-value {
        display: block;
        color: var(--lp-text);
        font-size: 13px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    /* Keep status and edit action on the same row.
       Push the action group to the far right on mobile. */
    
.lp-details-page .lp-summary-actions {
    display: flex;
    width: 100%;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}

.lp-details-page .lp-status {
    flex-shrink: 0;
}

.lp-details-page .lp-edit-btn {
    margin-left: auto;
    flex-shrink: 0;
}

@media (max-width: 640px) {
    .lp-details-page .lp-summary-top {
        gap: 12px;
    }

    .lp-details-page .lp-summary-actions {
        width: 100%;
        justify-content: space-between;
    }
}


    @media (max-width: 380px) {
        .lp-details-page .lp-status {
            min-height: 38px;
            padding: 8px 10px;
            font-size: 11px;
        }

        .lp-details-page .lp-edit-btn {
            min-height: 38px;
            padding: 8px 11px;
            font-size: 12px;
        }
    }
</style>

<div class="lp-details-page mx-auto max-w-5xl space-y-5">

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="lp-success flex items-start gap-2">
            <i data-lucide="check-circle" class="mt-0.5 h-4 w-4 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- LOAN PRODUCT SUMMARY --}}
    <section class="lp-summary-card space-y-5">

        <div class="lp-summary-top flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">

            {{-- PRODUCT IDENTITY --}}
            <div class="min-w-0 flex-1">

                <h1 class="text-2xl font-extrabold tracking-tight"
                    style="color:var(--lp-text)">
                    {{ $loanProduct->name }}
                </h1>

                <p class="mt-1 text-sm" style="color:var(--lp-muted)">
                    Product code:
                    <span class="font-bold" style="color:var(--lp-primary)">
                        {{ $loanProduct->code }}
                    </span>
                </p>
            </div>

            {{-- ACTIONS AND STATUS --}}
            <div class="lp-summary-actions">

                @if($loanProduct->is_active)
                    <span class="lp-status lp-status-active">
                        <i data-lucide="check-circle" class="h-4 w-4"></i>
                        Active
                    </span>
                @else
                    <span class="lp-status lp-status-inactive">
                        <i data-lucide="circle-minus" class="h-4 w-4"></i>
                        Inactive
                    </span>
                @endif

                @can('edit loan products')
                    <a href="{{ route('loan-products.edit', $loanProduct) }}"
                       class="lp-edit-btn">
                        <i data-lucide="pencil" class="h-4 w-4"></i>
                        Edit product
                    </a>
                @endcan

            </div>
        </div>

        {{-- SUMMARY HIGHLIGHTS --}}
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">

            <div class="lp-summary-stat">
                <span class="lp-summary-stat-label">Loan amount range</span>
                <span class="lp-summary-stat-value">
                    KES {{ number_format((float)$loanProduct->minimum_amount, 0) }}
                    – {{ number_format((float)$loanProduct->maximum_amount, 0) }}
                </span>
            </div>

            <div class="lp-summary-stat">
                <span class="lp-summary-stat-label">Interest rate</span>
                <span class="lp-summary-stat-value">
                    {{ number_format((float)$loanProduct->interest_rate, 2) }}%
                    {{ ucfirst($loanProduct->interest_rate_basis) }}
                </span>
            </div>

            <div class="lp-summary-stat">
                <span class="lp-summary-stat-label">Repayment terms</span>
                <span class="lp-summary-stat-value">
                    {{ $loanProduct->minimum_term }}–{{ $loanProduct->maximum_term }}
                    {{ ucfirst($loanProduct->repayment_frequency) }}
                </span>
            </div>

            <div class="lp-summary-stat">
                <span class="lp-summary-stat-label">Guarantor requirement</span>
                <span class="lp-summary-stat-value">
                    @if($loanProduct->requires_guarantor)
                        Required ({{ $loanProduct->minimum_guarantors }} minimum)
                    @else
                        Not required
                    @endif
                </span>
            </div>

        </div>

    </section>

    {{-- PRODUCT DETAILS --}}
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

        {{-- LOAN LIMITS --}}
        <section class="lp-card p-5 space-y-3">

            <div class="flex items-center gap-3 border-b pb-3"
                 style="border-color:var(--lp-line)">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg"
                     style="background:var(--lp-header);color:var(--lp-primary)">
                    <i data-lucide="wallet" class="h-4 w-4"></i>
                </div>

                <h2 class="lp-card-title">Loan limits</h2>
            </div>

            <div class="lp-detail-row">
                <span class="lp-detail-label">Minimum amount</span>
                <strong class="lp-detail-value">
                    KES {{ number_format((float)$loanProduct->minimum_amount, 2) }}
                </strong>
            </div>

            <div class="lp-detail-row">
                <span class="lp-detail-label">Maximum amount</span>
                <strong class="lp-detail-value">
                    KES {{ number_format((float)$loanProduct->maximum_amount, 2) }}
                </strong>
            </div>

        </section>

        {{-- INTEREST CONFIGURATION --}}
        <section class="lp-card p-5 space-y-3">

            <div class="flex items-center gap-3 border-b pb-3"
                 style="border-color:var(--lp-line)">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg"
                     style="background:var(--lp-header);color:var(--lp-primary)">
                    <i data-lucide="percent" class="h-4 w-4"></i>
                </div>

                <h2 class="lp-card-title">Interest configuration</h2>
            </div>

            <div class="lp-detail-row">
                <span class="lp-detail-label">Interest rate</span>
                <strong class="lp-detail-value">
                    {{ number_format((float)$loanProduct->interest_rate, 2) }}%
                </strong>
            </div>

            <div class="lp-detail-row">
                <span class="lp-detail-label">Calculation method</span>
                <strong class="lp-detail-value">
                    {{ ucfirst(str_replace('_', ' ', $loanProduct->interest_method)) }}
                </strong>
            </div>

            <div class="lp-detail-row">
                <span class="lp-detail-label">Rate basis</span>
                <strong class="lp-detail-value">
                    {{ ucfirst($loanProduct->interest_rate_basis) }}
                </strong>
            </div>

        </section>

        {{-- REPAYMENT TERMS --}}
        <section class="lp-card p-5 space-y-3">

            <div class="flex items-center gap-3 border-b pb-3"
                 style="border-color:var(--lp-line)">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg"
                     style="background:var(--lp-header);color:var(--lp-primary)">
                    <i data-lucide="calendar-clock" class="h-4 w-4"></i>
                </div>

                <h2 class="lp-card-title">Repayment terms</h2>
            </div>

            <div class="lp-detail-row">
                <span class="lp-detail-label">Minimum term</span>
                <strong class="lp-detail-value">
                    {{ $loanProduct->minimum_term }} periods
                </strong>
            </div>

            <div class="lp-detail-row">
                <span class="lp-detail-label">Maximum term</span>
                <strong class="lp-detail-value">
                    {{ $loanProduct->maximum_term }} periods
                </strong>
            </div>

            <div class="lp-detail-row">
                <span class="lp-detail-label">Frequency</span>
                <strong class="lp-detail-value">
                    {{ ucfirst($loanProduct->repayment_frequency) }}
                </strong>
            </div>

        </section>

        {{-- PROCESSING FEE --}}
        <section class="lp-card p-5 space-y-3">

            <div class="flex items-center gap-3 border-b pb-3"
                 style="border-color:var(--lp-line)">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg"
                     style="background:var(--lp-header);color:var(--lp-primary)">
                    <i data-lucide="receipt" class="h-4 w-4"></i>
                </div>

                <h2 class="lp-card-title">Processing fee</h2>
            </div>

            <div class="lp-detail-row">
                <span class="lp-detail-label">Fee type</span>
                <strong class="lp-detail-value">
                    {{ ucfirst($loanProduct->processing_fee_type) }}
                </strong>
            </div>

            <div class="lp-detail-row">
                <span class="lp-detail-label">Fee value</span>
                <strong class="lp-detail-value">
                    @if($loanProduct->processing_fee_type === 'percentage')
                        {{ number_format((float)$loanProduct->processing_fee_value, 2) }}%
                    @else
                        KES {{ number_format((float)$loanProduct->processing_fee_value, 2) }}
                    @endif
                </strong>
            </div>

            <div class="lp-detail-row">
                <span class="lp-detail-label">Minimum fee</span>
                <strong class="lp-detail-value">
                    {{ $loanProduct->minimum_processing_fee !== null
                        ? 'KES '.number_format((float)$loanProduct->minimum_processing_fee, 2)
                        : 'Not set' }}
                </strong>
            </div>

            <div class="lp-detail-row">
                <span class="lp-detail-label">Maximum fee</span>
                <strong class="lp-detail-value">
                    {{ $loanProduct->maximum_processing_fee !== null
                        ? 'KES '.number_format((float)$loanProduct->maximum_processing_fee, 2)
                        : 'Not set' }}
                </strong>
            </div>

        </section>

        {{-- GUARANTOR REQUIREMENTS --}}
        <section class="lp-card p-5 space-y-3 md:col-span-2">

            <div class="flex items-center gap-3 border-b pb-3"
                 style="border-color:var(--lp-line)">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg"
                     style="background:var(--lp-header);color:var(--lp-primary)">
                    <i data-lucide="users" class="h-4 w-4"></i>
                </div>

                <h2 class="lp-card-title">Guarantor requirements</h2>
            </div>

            <div class="grid grid-cols-1 gap-x-8 md:grid-cols-2">

                <div class="lp-detail-row">
                    <span class="lp-detail-label">Requires guarantor</span>
                    <strong class="lp-detail-value">
                        {{ $loanProduct->requires_guarantor ? 'Yes' : 'No' }}
                    </strong>
                </div>

                <div class="lp-detail-row">
                    <span class="lp-detail-label">Minimum guarantors</span>
                    <strong class="lp-detail-value">
                        {{ $loanProduct->minimum_guarantors }}
                    </strong>
                </div>

            </div>

            @if($loanProduct->description)
                <div class="lp-description">
                    <p class="mb-2 text-xs font-bold uppercase tracking-wider"
                       style="color:var(--lp-muted)">
                        Description
                    </p>

                    <p class="text-sm leading-6" style="color:var(--lp-text)">
                        {{ $loanProduct->description }}
                    </p>
                </div>
            @endif

        </section>

        {{-- RECORD INFORMATION --}}
        <section class="lp-card p-5 md:col-span-2">

            <div class="mb-4 flex items-center gap-3 border-b pb-3"
                 style="border-color:var(--lp-line)">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg"
                     style="background:var(--lp-header);color:var(--lp-primary)">
                    <i data-lucide="file-clock" class="h-4 w-4"></i>
                </div>

                <h2 class="lp-card-title">Record information</h2>
            </div>

            <div class="grid grid-cols-1 gap-3 md:grid-cols-2">

                <div class="lp-record-item">
                    <p class="text-xs font-semibold" style="color:var(--lp-muted)">
                        Created by
                    </p>

                    <p class="mt-2 text-sm font-bold" style="color:var(--lp-text)">
                        {{ $loanProduct->createdBy?->name ?? 'System' }}
                    </p>
                </div>

                <div class="lp-record-item">
                    <p class="text-xs font-semibold" style="color:var(--lp-muted)">
                        Created on
                    </p>

                    <p class="mt-2 text-sm font-bold" style="color:var(--lp-text)">
                        {{ $loanProduct->created_at?->format('d M Y, H:i') }}
                    </p>
                </div>

            </div>

        </section>

    </div>
</div>

@endsection
