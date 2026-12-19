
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

    /*
    |--------------------------------------------------------------------------
    | Flash Modal Configuration
    |--------------------------------------------------------------------------
    | Priority:
    | Validation Errors > Session Error > Warning > Info > Success
    */

    $rdModalErrors = $errors->all();

    $rdModalType = 'success';
    $rdModalMessages = [];
    $rdModalTitle = 'Action completed successfully';
    $rdModalSubtitle = 'Your request has been processed successfully.';

    if (count($rdModalErrors)) {
        $rdModalType = 'error';
        $rdModalMessages = $rdModalErrors;
        $rdModalTitle = 'Please review the errors';
        $rdModalSubtitle = 'We could not complete the request. Review the details below and try again.';
    } elseif (session('error')) {
        $rdModalType = 'error';
        $rdModalMessages = [session('error')];
        $rdModalTitle = 'Action could not be completed';
        $rdModalSubtitle = 'Something prevented the request from being processed.';
    } elseif (session('warning')) {
        $rdModalType = 'warning';
        $rdModalMessages = [session('warning')];
        $rdModalTitle = 'Please take note';
        $rdModalSubtitle = 'Review the information below.';
    } elseif (session('info')) {
        $rdModalType = 'info';
        $rdModalMessages = [session('info')];
        $rdModalTitle = 'Information';
        $rdModalSubtitle = 'Please review the information below.';
    } elseif (session('success')) {
        $rdModalType = 'success';
        $rdModalMessages = [session('success')];
        $rdModalTitle = 'Action completed successfully';
        $rdModalSubtitle = 'Your request has been processed successfully.';
    }

    $rdModalOpen = count($rdModalMessages) > 0;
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

    /* PAYMENT AMOUNT SECTION */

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

    /* STATUS BADGE */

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

    /* INFORMATION ROWS */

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

    /* ALLOCATION TABLE */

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

    .repayment-details .rd-table .rd-col-date {
        width: 25%;
        text-align: left;
    }

    .repayment-details .rd-table .rd-col-principal,
    .repayment-details .rd-table .rd-col-interest,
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

    /* =========================================
       PROFESSIONAL FLASH MESSAGE MODAL
    ========================================= */

    .rd-message-overlay {
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(15, 23, 42, .62);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: opacity .22s ease, visibility .22s ease;
    }

    .rd-message-overlay.is-open {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }

    .rd-message-modal {
        position: relative;
        width: min(100%, 450px);
        max-height: min(90vh, 700px);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        background: #fff;
        color: #1e293b;
        border: 1px solid #dbe3ef;
        border-radius: 14px;
        box-shadow: 0 24px 70px rgba(15, 23, 42, .24);
        transform: translateY(12px) scale(.98);
        transition: transform .22s ease;
        outline: none;
    }

    .rd-message-overlay.is-open .rd-message-modal {
        transform: translateY(0) scale(1);
    }

    .dark .rd-message-modal {
        background: #111c31;
        color: #e2e8f0;
        border-color: #354761;
        box-shadow: 0 24px 70px rgba(0, 0, 0, .4);
    }

    .rd-message-top {
        padding: 28px 26px 13px;
        text-align: center;
        flex-shrink: 0;
    }

    .rd-message-icon {
        position: relative;
        width: 66px;
        height: 66px;
        margin: 0 auto 17px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        border: 1px solid;
    }

    /* SUCCESS ICON */

    .rd-message-success .rd-message-icon {
        background: #f0fdf4;
        color: #15803d;
        border-color: #bbf7d0;
    }

    .dark .rd-message-success .rd-message-icon {
        background: #052e16;
        color: #86efac;
        border-color: #166534;
    }

    .rd-success-check {
        width: 31px;
        height: 31px;
        stroke-dasharray: 40;
        stroke-dashoffset: 40;
        animation: rd-check-draw .55s ease .15s forwards;
    }

    @keyframes rd-check-draw {
        to {
            stroke-dashoffset: 0;
        }
    }

    /* CONFETTI */

    .rd-confetti {
        position: absolute;
        inset: -10px;
        pointer-events: none;
    }

    .rd-confetti span {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 6px;
        height: 10px;
        border-radius: 2px;
        opacity: 0;
        animation: rd-confetti-burst .8s ease-out .1s forwards;
    }

    .rd-confetti span:nth-child(1) {
        background: #22c55e;
        --rd-x: -36px;
        --rd-y: -35px;
        --rd-r: -35deg;
    }

    .rd-confetti span:nth-child(2) {
        background: #3b82f6;
        --rd-x: 37px;
        --rd-y: -30px;
        --rd-r: 45deg;
    }

    .rd-confetti span:nth-child(3) {
        background: #f59e0b;
        --rd-x: -42px;
        --rd-y: 5px;
        --rd-r: 65deg;
    }

    .rd-confetti span:nth-child(4) {
        background: #a855f7;
        --rd-x: 40px;
        --rd-y: 10px;
        --rd-r: -50deg;
    }

    .rd-confetti span:nth-child(5) {
        background: #14b8a6;
        --rd-x: -22px;
        --rd-y: 40px;
        --rd-r: 20deg;
    }

    .rd-confetti span:nth-child(6) {
        background: #ec4899;
        --rd-x: 23px;
        --rd-y: 38px;
        --rd-r: -20deg;
    }

    @keyframes rd-confetti-burst {
        0% {
            opacity: 0;
            transform: translate(-50%, -50%) scale(.2) rotate(0);
        }

        25% {
            opacity: 1;
        }

        100% {
            opacity: 0;
            transform: translate(var(--rd-x), var(--rd-y)) scale(1) rotate(var(--rd-r));
        }
    }

    /* ERROR ICON */

    .rd-message-error .rd-message-icon {
        background: #fef2f2;
        color: #dc2626;
        border-color: #fecaca;
    }

    .dark .rd-message-error .rd-message-icon {
        background: #450a0a;
        color: #fca5a5;
        border-color: #991b1b;
    }

    .rd-error-icon {
        width: 30px;
        height: 30px;
    }

    /* WARNING ICON */

    .rd-message-warning .rd-message-icon {
        background: #fffbeb;
        color: #b45309;
        border-color: #fde68a;
    }

    .dark .rd-message-warning .rd-message-icon {
        background: #451a03;
        color: #fcd34d;
        border-color: #92400e;
    }

    /* INFO ICON */

    .rd-message-info .rd-message-icon {
        background: #eff6ff;
        color: #1e40af;
        border-color: #bfdbfe;
    }

    .dark .rd-message-info .rd-message-icon {
        background: #172554;
        color: #bfdbfe;
        border-color: #1e40af;
    }

    .rd-message-title {
        font-size: 19px;
        line-height: 1.35;
        font-weight: 850;
        color: inherit;
        overflow-wrap: anywhere;
    }

    .rd-message-description {
        margin-top: 8px;
        font-size: 12px;
        line-height: 1.7;
        color: #64748b;
        overflow-wrap: anywhere;
    }

    .dark .rd-message-description {
        color: #94a3b8;
    }

    .rd-message-body {
        max-height: 260px;
        overflow-y: auto;
        overscroll-behavior: contain;
        padding: 0 26px 20px;
        text-align: center;
    }

    .rd-message-list {
        margin: 0;
        padding: 0;
        list-style: none;
        text-align: left;
    }

    .rd-message-list li {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        padding: 10px 12px;
        margin-top: 7px;
        border: 1px solid #fecaca;
        border-radius: 7px;
        background: #fff7f7;
        color: #991b1b;
        font-size: 12px;
        line-height: 1.55;
        overflow-wrap: anywhere;
    }

    .rd-message-list li:first-child {
        margin-top: 0;
    }

    .rd-message-list li svg {
        flex-shrink: 0;
        margin-top: 1px;
    }

    .dark .rd-message-list li {
        background: #2b151d;
        border-color: #7f1d1d;
        color: #fecaca;
    }

    .rd-message-footer {
        padding: 15px 26px 22px;
        border-top: 1px solid #e2e8f0;
        display: flex;
        justify-content: center;
        flex-shrink: 0;
    }

    .dark .rd-message-footer {
        border-color: #354761;
    }

    .rd-message-okay {
        min-width: 135px;
        min-height: 40px;
        padding: 9px 20px;
        border: 1px solid #1e3a8a;
        border-radius: 8px;
        background: #1e3a8a;
        color: #fff;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease, transform .15s ease;
    }

    .rd-message-okay:hover {
        background: #172f70;
        border-color: #172f70;
    }

    .rd-message-okay:active {
        transform: scale(.98);
    }

    .rd-message-okay:focus-visible {
        outline: 3px solid rgba(59, 130, 246, .4);
        outline-offset: 3px;
    }

    @media (max-width: 480px) {
        .rd-message-overlay {
            padding: 14px;
        }

        .rd-message-modal {
            border-radius: 12px;
        }

        .rd-message-top {
            padding: 24px 20px 10px;
        }

        .rd-message-body {
            padding: 0 20px 18px;
        }

        .rd-message-footer {
            padding: 14px 20px 20px;
        }

        .rd-message-title {
            font-size: 18px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .rd-message-overlay,
        .rd-message-modal,
        .rd-message-okay {
            transition: none !important;
        }

        .rd-success-check,
        .rd-confetti span {
            animation: none !important;
        }

        .rd-success-check {
            stroke-dashoffset: 0;
        }

        .rd-confetti {
            display: none;
        }
    }
</style>

<div class="repayment-details mx-auto max-w-5xl space-y-5">

    {{-- SUCCESS / ERROR / VALIDATION MODAL --}}
    @if($rdModalOpen)
        <div
            id="rd-flash-message-modal"
            class="rd-message-overlay"
            role="presentation"
        >
            <section
                class="rd-message-modal rd-message-{{ $rdModalType }}"
                role="dialog"
                aria-modal="true"
                aria-labelledby="rd-message-title"
                aria-describedby="rd-message-description"
                tabindex="-1"
            >
                <div class="rd-message-top">

                    {{-- SUCCESS ICON WITH CONFETTI --}}
                    @if($rdModalType === 'success')
                        <div class="rd-message-icon" aria-hidden="true">
                            <svg
                                class="rd-success-check"
                                viewBox="0 0 24 24"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg"
                            >
                                <path
                                    d="M5 12.5L10 17L19 7"
                                    stroke="currentColor"
                                    stroke-width="2.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>

                            <div class="rd-confetti">
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                        </div>

                    {{-- ERROR ICON --}}
                    @elseif($rdModalType === 'error')
                        <div class="rd-message-icon" aria-hidden="true">
                            <svg
                                class="rd-error-icon"
                                viewBox="0 0 24 24"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg"
                            >
                                <circle
                                    cx="12"
                                    cy="12"
                                    r="9"
                                    stroke="currentColor"
                                    stroke-width="2"
                                />
                                <path
                                    d="M12 7.5V12.5"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                />
                                <circle
                                    cx="12"
                                    cy="16.2"
                                    r="1"
                                    fill="currentColor"
                                />
                            </svg>
                        </div>

                    {{-- WARNING ICON --}}
                    @elseif($rdModalType === 'warning')
                        <div class="rd-message-icon" aria-hidden="true">
                            <i data-lucide="alert-triangle" class="h-7 w-7"></i>
                        </div>

                    {{-- INFO ICON --}}
                    @else
                        <div class="rd-message-icon" aria-hidden="true">
                            <i data-lucide="info" class="h-7 w-7"></i>
                        </div>
                    @endif

                    <h2 id="rd-message-title" class="rd-message-title">
                        {{ $rdModalTitle }}
                    </h2>

                    <p id="rd-message-description" class="rd-message-description">
                        {{ $rdModalSubtitle }}
                    </p>
                </div>

                <div class="rd-message-body">
                    @if($rdModalType === 'error' && count($rdModalMessages) > 1)
                        <ul class="rd-message-list">
                            @foreach($rdModalMessages as $message)
                                <li>
                                    <svg
                                        width="15"
                                        height="15"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        xmlns="http://www.w3.org/2000/svg"
                                        aria-hidden="true"
                                    >
                                        <circle
                                            cx="12"
                                            cy="12"
                                            r="9"
                                            stroke="currentColor"
                                            stroke-width="2"
                                        />
                                        <path
                                            d="M12 7.5V12.5"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                        />
                                    </svg>

                                    <span>{{ $message }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @elseif(count($rdModalMessages))
                        <p class="text-sm font-semibold leading-6">
                            {{ $rdModalMessages[0] }}
                        </p>
                    @endif
                </div>

                {{-- SINGLE CENTERED BUTTON --}}
                <div class="rd-message-footer">
                    <button
                        type="button"
                        class="rd-message-okay"
                        data-message-close
                        id="rd-message-okay"
                    >
                        Okay
                    </button>
                </div>
            </section>
        </div>
    @endif

    {{-- PAYMENT AMOUNT AND STATUS --}}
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

    {{-- PAYMENT AND CUSTOMER INFORMATION --}}
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

        {{-- PAYMENT INFORMATION --}}
        <div class="rd-card p-4 sm:p-5">
            <div class="mb-5 flex items-center gap-2">
                <div
                    class="flex h-8 w-8 items-center justify-center rounded-md"
                    style="background:var(--rd-header);color:var(--rd-primary);"
                >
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

        {{-- CUSTOMER INFORMATION --}}
        <div class="rd-card p-4 sm:p-5">
            <div class="mb-5 flex items-center gap-2">
                <div
                    class="flex h-8 w-8 items-center justify-center rounded-md"
                    style="background:var(--rd-header);color:var(--rd-primary);"
                >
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

    {{-- REPAYMENT ALLOCATION --}}
    <div class="rd-card overflow-hidden p-4 sm:p-5">

        <div class="mb-4 flex items-center gap-2">
            <div
                class="flex h-8 w-8 items-center justify-center rounded-md"
                style="background:var(--rd-header);color:var(--rd-primary);"
            >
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

    {{-- NOTES --}}
    @if($repayment->notes)
        <div class="rd-card p-4 sm:p-5">
            <div class="mb-3 flex items-center gap-2">
                <div
                    class="flex h-8 w-8 items-center justify-center rounded-md"
                    style="background:var(--rd-header);color:var(--rd-primary);"
                >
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

<script>
(function () {
    'use strict';

    function setupMessageModal(overlayId) {
        const overlay = document.getElementById(overlayId);

        if (!overlay) {
            return;
        }

        const modal = overlay.querySelector('[role="dialog"]');
        const okayButton = overlay.querySelector('[data-message-close]');

        if (!modal || !okayButton) {
            return;
        }

        let previousFocus = null;
        let previousBodyOverflow = '';
        let isOpen = false;

        const focusableSelector = [
            'button:not([disabled])',
            '[href]',
            'input:not([disabled])',
            'select:not([disabled])',
            'textarea:not([disabled])',
            '[tabindex]:not([tabindex="-1"])'
        ].join(',');

        function getFocusableElements() {
            return Array.from(modal.querySelectorAll(focusableSelector))
                .filter(element => element.offsetParent !== null);
        }

        function openModal() {
            if (isOpen) {
                return;
            }

            isOpen = true;
            previousFocus = document.activeElement;
            previousBodyOverflow = document.body.style.overflow;

            document.body.style.overflow = 'hidden';

            overlay.classList.add('is-open');

            requestAnimationFrame(function () {
                okayButton.focus();
            });
        }

        function closeModal() {
            if (!isOpen) {
                return;
            }

            isOpen = false;
            overlay.classList.remove('is-open');
            document.body.style.overflow = previousBodyOverflow;

            if (previousFocus && typeof previousFocus.focus === 'function') {
                previousFocus.focus();
            }
        }

        okayButton.addEventListener('click', closeModal);

        overlay.addEventListener('click', function (event) {
            if (event.target === overlay) {
                closeModal();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (!isOpen) {
                return;
            }

            if (event.key === 'Escape') {
                event.preventDefault();
                closeModal();
                return;
            }

            if (event.key !== 'Tab') {
                return;
            }

            const focusableElements = getFocusableElements();

            if (!focusableElements.length) {
                event.preventDefault();
                modal.focus();
                return;
            }

            const firstElement = focusableElements[0];
            const lastElement = focusableElements[focusableElements.length - 1];

            if (event.shiftKey && document.activeElement === firstElement) {
                event.preventDefault();
                lastElement.focus();
            } else if (!event.shiftKey && document.activeElement === lastElement) {
                event.preventDefault();
                firstElement.focus();
            }
        });

        openModal();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            setupMessageModal('rd-flash-message-modal');
        });
    } else {
        setupMessageModal('rd-flash-message-modal');
    }
})();
</script>

@endsection
