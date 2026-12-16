@extends('layouts.app')

@section('title', 'Repayment Details')

@section('content')
@php
    $loan = $repayment->loan;
    $customer = $repayment->customer ?? $loan?->customer;
    $receiver = $repayment->receiver ?? $repayment->receivedBy;

    $statusStyles = [
        'posted' => 'posted',
        'pending' => 'pending',
        'reversed' => 'reversed',
    ];

    $statusClass = $statusStyles[$repayment->status] ?? 'default';
@endphp

<style>
    .repayment-details {
        --rd-primary: #1e3a8a;
        --rd-primary-hover: #172f70;
        --rd-text: #243653;
        --rd-muted: #526987;
        --rd-border: #d6dfed;
        --rd-surface: #ffffff;
        --rd-header: #e4eaf6;
        --rd-row: #f3f6fc;

        color: var(--rd-text);
    }

    .dark .repayment-details {
        --rd-primary: #93b4ff;
        --rd-primary-hover: #b2c9ff;
        --rd-text: #e2eaf7;
        --rd-muted: #9aacc5;
        --rd-border: #35445c;
        --rd-surface: #172235;
        --rd-header: #202f46;
        --rd-row: #1c2a40;
    }

    .repayment-details .rd-card {
        background: var(--rd-surface);
        border: 1px solid var(--rd-border);
        border-radius: 8px;
    }

    .repayment-details .rd-heading {
        color: var(--rd-text);
    }

    .repayment-details .rd-muted {
        color: var(--rd-muted);
    }

    .repayment-details .rd-back {
        color: var(--rd-muted);
        transition: color .15s ease;
    }

    .repayment-details .rd-back:hover {
        color: var(--rd-primary);
    }

    /* Payment amount section */
    .repayment-details .rd-amount-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        background: var(--rd-header);
        border: 1px solid var(--rd-border);
        border-radius: 8px;
    }

    .repayment-details .rd-amount-content {
        min-width: 0;
    }

    /* Status badge */
    .repayment-details .rd-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        padding: 7px 13px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
    }

    .repayment-details .rd-status.posted {
        background: #dcfce7;
        color: #166534;
    }

    .repayment-details .rd-status.pending {
        background: #fef3c7;
        color: #92400e;
    }

    .repayment-details .rd-status.reversed {
        background: #fee2e2;
        color: #991b1b;
    }

    .repayment-details .rd-status.default {
        background: #e5e7eb;
        color: #374151;
    }

    .dark .repayment-details .rd-status.posted {
        background: #143c2b;
        color: #86efac;
    }

    .dark .repayment-details .rd-status.pending {
        background: #493714;
        color: #fcd34d;
    }

    .dark .repayment-details .rd-status.reversed {
        background: #491f29;
        color: #fca5a5;
    }

    .dark .repayment-details .rd-status.default {
        background: #344155;
        color: #d1d5db;
    }

    /* Information rows */
    .repayment-details .rd-info-list {
        display: flex;
        flex-direction: column;
        gap: 0;
    }

    .repayment-details .rd-info-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        padding: 11px 0;
        border-bottom: 1px solid var(--rd-border);
    }

    .repayment-details .rd-info-row:first-child {
        padding-top: 0;
    }

    .repayment-details .rd-info-row:last-child {
        padding-bottom: 0;
        border-bottom: 0;
    }

    .repayment-details .rd-info-label {
        flex: 0 0 42%;
        color: var(--rd-muted);
    }

    .repayment-details .rd-info-value {
        flex: 1;
        min-width: 0;
        color: var(--rd-text);
        font-weight: 600;
        text-align: right;
        overflow-wrap: anywhere;
    }

    /* Allocation table */
    .repayment-details .rd-table-wrap {
        width: 100%;
        overflow-x: auto;
        border: 1px solid var(--rd-border);
        border-radius: 7px;
    }

    .repayment-details .rd-table {
        width: 100%;
        min-width: 620px;
        table-layout: fixed;
        border-collapse: collapse;
        font-size: 13px;
    }

    .repayment-details .rd-table thead {
        background: var(--rd-header);
    }

    .repayment-details .rd-table th {
        padding: 12px 15px;
        color: var(--rd-muted);
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .035em;
        white-space: nowrap;
        vertical-align: middle;
    }

    .repayment-details .rd-table td {
        padding: 13px 15px;
        color: var(--rd-text);
        border-top: 1px solid var(--rd-border);
        white-space: nowrap;
        vertical-align: middle;
    }

    /* Keep each heading aligned with its corresponding values */
    .repayment-details .rd-table .rd-col-date {
        width: 25%;
        text-align: left;
    }

    .repayment-details .rd-table .rd-col-principal {
        width: 25%;
        text-align: right;
    }

    .repayment-details .rd-table .rd-col-interest {
        width: 25%;
        text-align: right;
    }

    .repayment-details .rd-table .rd-col-total {
        width: 25%;
        text-align: right;
    }

    .repayment-details .rd-table tbody tr:nth-child(even) {
        background: var(--rd-row);
    }

    .repayment-details .rd-table tbody tr:hover {
        background: var(--rd-header);
    }

    .repayment-details .rd-table .rd-date {
        font-weight: 600;
    }

    .repayment-details .rd-table .rd-money {
        font-variant-numeric: tabular-nums;
    }

    .repayment-details .rd-table .rd-total {
        font-weight: 800;
    }

    .repayment-details .rd-empty {
        padding: 20px;
        color: var(--rd-muted);
        background: var(--rd-row);
        border: 1px dashed var(--rd-border);
        border-radius: 7px;
    }

    @media (max-width: 640px) {
        .repayment-details .rd-amount-card {
            align-items: flex-start;
            gap: 12px;
        }

        .repayment-details .rd-status {
            padding: 6px 10px;
            font-size: 11px;
        }

        .repayment-details .rd-info-row {
            gap: 10px;
        }

        .repayment-details .rd-info-label {
            flex-basis: 40%;
        }

        .repayment-details .rd-info-value {
            font-size: 12px;
        }
    }

    @media (max-width: 380px) {
        .repayment-details .rd-amount-card {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>

<div class="repayment-details mx-auto max-w-5xl space-y-5">
    {{-- Payment Amount and Status --}}
    <div class="rd-amount-card p-5 sm:p-6">

        <div class="rd-amount-content">
            <p class="rd-muted text-xs font-bold uppercase tracking-wide">
                Payment Amount
            </p>

            <h2 class="rd-heading mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl">
                {{ $repayment->currency ?? 'KES' }}
                {{ number_format((float) $repayment->amount, 2) }}
            </h2>

            <p class="rd-muted mt-2 flex flex-wrap items-center gap-2 text-xs sm:text-sm">
                <i data-lucide="calendar-clock" class="h-4 w-4"></i>
                <span>Received on</span>
                <span class="font-semibold">
                    {{ $repayment->paid_at?->format('d M Y, h:i A') ?? $repayment->created_at?->format('d M Y, h:i A') }}
                </span>
            </p>
        </div>

        <span class="rd-status {{ $statusClass }}">
            {{ ucfirst($repayment->status) }}
        </span>

    </div>

    {{-- Payment and Customer Information --}}
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

        {{-- Payment Information --}}
        <div class="rd-card p-4 sm:p-5">
            <div class="mb-5 flex items-center gap-2">
                <div class="flex h-8 w-8 items-center justify-center rounded-md"
                     style="background:var(--rd-header);color:var(--rd-primary);">
                    <i data-lucide="wallet" class="h-4 w-4"></i>
                </div>

                <h3 class="rd-heading text-sm font-bold">
                    Payment Information
                </h3>
            </div>

            <dl class="rd-info-list text-xs sm:text-sm">
                <div class="rd-info-row">
                    <dt class="rd-info-label">Receipt Number</dt>
                    <dd class="rd-info-value">
                        {{ $repayment->receipt_number }}
                    </dd>
                </div>

                <div class="rd-info-row">
                    <dt class="rd-info-label">Payment Method</dt>
                    <dd class="rd-info-value">
                        {{ strtoupper($repayment->payment_method ?? 'N/A') }}
                    </dd>
                </div>

                <div class="rd-info-row">
                    <dt class="rd-info-label">Reference</dt>
                    <dd class="rd-info-value">
                        {{ $repayment->reference ?: 'N/A' }}
                    </dd>
                </div>

                <div class="rd-info-row">
                    <dt class="rd-info-label">Received By</dt>
                    <dd class="rd-info-value">
                        {{ $receiver?->name ?? 'System' }}
                    </dd>
                </div>

                <div class="rd-info-row">
                    <dt class="rd-info-label">Recorded At</dt>
                    <dd class="rd-info-value">
                        {{ $repayment->created_at?->format('d M Y, h:i A') ?? 'N/A' }}
                    </dd>
                </div>
            </dl>
        </div>

        {{-- Customer Information --}}
        <div class="rd-card p-4 sm:p-5">
            <div class="mb-5 flex items-center gap-2">
                <div class="flex h-8 w-8 items-center justify-center rounded-md"
                     style="background:var(--rd-header);color:var(--rd-primary);">
                    <i data-lucide="user-round" class="h-4 w-4"></i>
                </div>

                <h3 class="rd-heading text-sm font-bold">
                    Customer Information
                </h3>
            </div>

            <dl class="rd-info-list text-xs sm:text-sm">
                <div class="rd-info-row">
                    <dt class="rd-info-label">Customer</dt>
                    <dd class="rd-info-value">
                        {{ trim(($customer?->first_name ?? '') . ' ' . ($customer?->middle_name ?? '') . ' ' . ($customer?->last_name ?? '')) ?: 'N/A' }}
                    </dd>
                </div>

                <div class="rd-info-row">
                    <dt class="rd-info-label">Customer Number</dt>
                    <dd class="rd-info-value">
                        {{ $customer?->customer_number ?? 'N/A' }}
                    </dd>
                </div>

                <div class="rd-info-row">
                    <dt class="rd-info-label">Phone</dt>
                    <dd class="rd-info-value">
                        {{ $customer?->phone_number ?? 'N/A' }}
                    </dd>
                </div>

                <div class="rd-info-row">
                    <dt class="rd-info-label">Loan Number</dt>
                    <dd class="rd-info-value">
                        {{ $loan?->loan_number ?? 'N/A' }}
                    </dd>
                </div>
            </dl>
        </div>
    </div>

    {{-- Repayment Allocation --}}
    <div class="rd-card overflow-hidden p-4 sm:p-5">

        <div class="mb-4 flex items-center gap-2">
            <div class="flex h-8 w-8 items-center justify-center rounded-md"
                 style="background:var(--rd-header);color:var(--rd-primary);">
                <i data-lucide="list-checks" class="h-4 w-4"></i>
            </div>

            <div>
                <h3 class="rd-heading text-sm font-bold">
                    Repayment Allocation
                </h3>
            </div>
        </div>

        @if($repayment->allocations && $repayment->allocations->isNotEmpty())
            <div class="rd-table-wrap">
                <table class="rd-table">
                    <colgroup>
                        <col style="width:25%;">
                        <col style="width:25%;">
                        <col style="width:25%;">
                        <col style="width:25%;">
                    </colgroup>

                    <thead>
                        <tr>
                            <th class="rd-col-date">Schedule Date</th>
                            <th class="rd-col-principal">Principal</th>
                            <th class="rd-col-interest">Interest</th>
                            <th class="rd-col-total">Total Allocated</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($repayment->allocations as $allocation)
                            <tr>
                                <td class="rd-col-date rd-date">
                                    {{ $allocation->schedule?->due_date?->format('d M Y')
                                        ?? $allocation->loanRepaymentSchedule?->due_date?->format('d M Y')
                                        ?? 'N/A' }}
                                </td>

                                <td class="rd-col-principal rd-money">
                                    KES {{ number_format((float) ($allocation->principal_amount ?? 0), 2) }}
                                </td>

                                <td class="rd-col-interest rd-money">
                                    KES {{ number_format((float) ($allocation->interest_amount ?? 0), 2) }}
                                </td>

                                <td class="rd-col-total rd-money rd-total">
                                    KES {{ number_format((float) ($allocation->amount ?? $allocation->allocated_amount ?? 0), 2) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="rd-empty flex items-center gap-3 text-sm">
                <i data-lucide="info" class="h-5 w-5 shrink-0"></i>
                <p>No repayment allocation records found.</p>
            </div>
        @endif
    </div>

    {{-- Notes --}}
    @if($repayment->notes)
        <div class="rd-card p-4 sm:p-5">
            <div class="mb-3 flex items-center gap-2">
                <div class="flex h-8 w-8 items-center justify-center rounded-md"
                     style="background:var(--rd-header);color:var(--rd-primary);">
                    <i data-lucide="notebook-text" class="h-4 w-4"></i>
                </div>

                <h3 class="rd-heading text-sm font-bold">
                    Notes
                </h3>
            </div>

            <p class="rd-muted whitespace-pre-line text-sm leading-6">
                {{ $repayment->notes }}
            </p>
        </div>
    @endif

</div>
@endsection