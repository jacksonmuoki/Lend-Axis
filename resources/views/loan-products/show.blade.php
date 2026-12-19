
@extends('layouts.app')

@section('title', 'Loan Product Details')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | FLASH NOTIFICATIONS
    |--------------------------------------------------------------------------
    */

    $lpFlashMessages = [
        'info' => session('info'),
        'success' => session('success') ?: session('status'),
        'warning' => session('warning'),
        'error' => session('error') ?: session('danger'),
    ];

    $lpFlashPriority = [
        'info' => 1,
        'success' => 2,
        'warning' => 3,
        'error' => 4,
    ];

    $lpFlashType = 'info';
    $lpFlashMessage = null;

    foreach ($lpFlashMessages as $type => $message) {
        if (filled($message)) {
            if (
                $lpFlashMessage === null ||
                $lpFlashPriority[$type] > $lpFlashPriority[$lpFlashType]
            ) {
                $lpFlashType = $type;
                $lpFlashMessage = $message;
            }
        }
    }

    $lpValidationErrors = $errors->all();

    if (count($lpValidationErrors)) {
        $lpFlashType = 'error';

        if (!filled($lpFlashMessage)) {
            $lpFlashMessage = 'Please correct the validation errors below and try again.';
        }
    }

    $lpShowNotification = filled($lpFlashMessage)
        || count($lpValidationErrors) > 0;

    $lpNotificationTitles = [
        'success' => 'Action completed successfully',
        'error' => 'Something went wrong',
        'warning' => 'Please review this message',
        'info' => 'Information',
    ];

    $lpNotificationTitle = $lpNotificationTitles[$lpFlashType]
        ?? 'Notification';

    $lpNotificationMessage = $lpFlashMessage
        ?: 'Please review the information below.';
@endphp

<style>
    /* =========================================================
       LEND-AXIS LOAN PRODUCT DETAILS
       Navy theme, compact cards, responsive layout
    ========================================================= */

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

    .lp-details-page,
    .lp-details-page *,
    .lp-details-page *::before,
    .lp-details-page *::after {
        box-sizing: border-box;
    }

    .lp-details-page .lp-card {
        min-width: 0;
        background: var(--lp-card);
        border: 1px solid var(--lp-line);
        border-radius: 8px;
        box-shadow: none !important;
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

    /* =========================================================
       SUMMARY HEADER AND ACTIONS
    ========================================================= */

    .lp-details-page .lp-summary-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 22px;
    }

    .lp-details-page .lp-product-identity {
        min-width: 0;
        flex: 1 1 auto;
    }

    .lp-details-page .lp-summary-actions {
        display: flex;
        flex: 0 0 auto;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: nowrap;
        margin-left: auto;
    }

    .lp-details-page .lp-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 38px;
        padding: 8px 13px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 800;
        white-space: nowrap;
        flex: 0 0 auto;
        line-height: 1;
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

    .lp-details-page .lp-edit-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 38px;
        padding: 8px 14px;
        border: 1px solid #1e3a8a;
        border-radius: 8px;
        background: #1e3a8a;
        color: #ffffff;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        flex: 0 0 auto;
        transition: background .15s ease, border-color .15s ease;
    }

    .lp-details-page .lp-edit-btn:hover {
        background: #172f70;
        border-color: #172f70;
    }

    .lp-details-page .lp-edit-btn:focus-visible {
        outline: 2px solid #93b4ff;
        outline-offset: 3px;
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
        border-left: 4px solid #1e3a8a;
        border-radius: 8px;
        box-shadow: none !important;
    }

    .dark .lp-details-page .lp-summary-card {
        border-left-color: #93b4ff;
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

    /* =========================================================
       LEND-AXIS NOTIFICATION MODAL
    ========================================================= */

    .lp-notification-overlay {
        position: fixed;
        inset: 0;
        z-index: 2147483646;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(15, 23, 42, .58);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: opacity .22s ease, visibility .22s ease;
    }

    .lp-notification-overlay.lp-notification-open {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }

    .lp-notification-modal {
        position: relative;
        isolation: isolate;
        width: 100%;
        max-width: 420px;
        max-height: calc(100vh - 40px);
        overflow-y: auto;
        padding: 29px 25px 24px;
        border: 1px solid #dbe4f0;
        border-radius: 12px;
        background: #ffffff;
        color: #243653;
        text-align: center;
        box-shadow: 0 24px 70px rgba(15, 23, 42, .24);
        transform: translateY(14px) scale(.97);
        transition: transform .22s cubic-bezier(.2,.75,.3,1);
    }

    .lp-notification-open .lp-notification-modal {
        transform: translateY(0) scale(1);
    }

    .lp-notification-close {
        position: absolute;
        top: 11px;
        right: 11px;
        z-index: 5;
        display: inline-flex;
        width: 30px;
        height: 30px;
        align-items: center;
        justify-content: center;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
        background: #ffffff;
        color: #64748b;
        cursor: pointer;
        transition: background .15s ease, color .15s ease;
    }

    .lp-notification-close:hover {
        background: #f1f5f9;
        color: #1e3a8a;
    }

    .lp-notification-close svg {
        width: 16px;
        height: 16px;
    }

    .lp-notification-icon {
        position: relative;
        z-index: 2;
        display: flex;
        width: 60px;
        height: 60px;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
        border: 1px solid;
        border-radius: 50%;
    }

    .lp-notification-icon svg {
        width: 29px;
        height: 29px;
    }

    .lp-notification-success .lp-notification-icon {
        color: #15803d;
        background: #f0fdf4;
        border-color: #bbf7d0;
    }

    .lp-notification-error .lp-notification-icon {
        color: #b91c1c;
        background: #fef2f2;
        border-color: #fecaca;
    }

    .lp-notification-warning .lp-notification-icon {
        color: #a16207;
        background: #fefce8;
        border-color: #fde68a;
    }

    .lp-notification-info .lp-notification-icon {
        color: #1e40af;
        background: #eff6ff;
        border-color: #bfdbfe;
    }

    .lp-notification-title {
        margin: 0;
        color: #172f70;
        font-size: 17px;
        font-weight: 800;
        letter-spacing: -.025em;
        line-height: 1.45;
    }

    .lp-notification-message {
        margin-top: 9px;
        color: #526987;
        font-size: 12px;
        font-weight: 500;
        line-height: 1.7;
        overflow-wrap: anywhere;
        white-space: pre-line;
    }

    .lp-notification-errors {
        margin-top: 13px;
        padding: 11px 13px;
        border: 1px solid #fecaca;
        border-radius: 8px;
        background: #fef2f2;
        color: #991b1b;
        font-size: 11px;
        line-height: 1.6;
        text-align: left;
    }

    .lp-notification-errors ul {
        margin: 0;
        padding-left: 17px;
        list-style: disc;
    }

    .lp-notification-errors li + li {
        margin-top: 4px;
    }

    .lp-notification-button {
        display: inline-flex;
        width: 100%;
        min-height: 40px;
        align-items: center;
        justify-content: center;
        gap: 7px;
        margin-top: 21px;
        padding: 9px 15px;
        border: 1px solid #1e3a8a;
        border-radius: 8px;
        background: #1e3a8a;
        color: #ffffff;
        font-family: inherit;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease;
    }

    .lp-notification-button:hover {
        background: #172f70;
        border-color: #172f70;
    }

    .lp-notification-button svg {
        width: 15px;
        height: 15px;
    }

    .lp-notification-close:focus-visible,
    .lp-notification-button:focus-visible {
        outline: 2px solid #93b4ff;
        outline-offset: 3px;
    }

    /* =========================================================
       SUCCESS CELEBRATION
       Success notifications only
    ========================================================= */

    .lp-notification-success .lp-notification-modal {
        overflow: hidden;
    }

    .lp-celebration-decoration {
        position: absolute;
        inset: 0;
        z-index: 0;
        overflow: hidden;
        border-radius: inherit;
        pointer-events: none;
    }

    .lp-celebration-decoration::before,
    .lp-celebration-decoration::after {
        content: "";
        position: absolute;
        top: 26px;
        width: 7px;
        height: 11px;
        border-radius: 2px;
        opacity: 0;
    }

    .lp-celebration-decoration::before {
        left: 25px;
        background: #22c55e;
        box-shadow:
            35px 17px 0 #60a5fa,
            65px -9px 0 #facc15,
            94px 22px 0 #fb7185,
            120px -12px 0 #a78bfa,
            150px 14px 0 #22c55e;
        animation: lp-confetti-left 1.25s ease-out .15s both;
    }

    .lp-celebration-decoration::after {
        right: 25px;
        background: #facc15;
        box-shadow:
            -35px 17px 0 #fb7185,
            -65px -9px 0 #22c55e,
            -94px 22px 0 #60a5fa,
            -120px -12px 0 #a78bfa,
            -150px 14px 0 #facc15;
        animation: lp-confetti-right 1.25s ease-out .15s both;
    }

    .lp-notification-success .lp-notification-icon {
        animation: lp-success-pop .65s cubic-bezier(.17,.67,.32,1.35) both;
        box-shadow: 0 0 0 0 rgba(34, 197, 94, .25);
    }

    .lp-notification-success .lp-notification-icon::before {
        content: "";
        position: absolute;
        inset: -8px;
        border: 2px solid rgba(34, 197, 94, .3);
        border-radius: 50%;
        animation: lp-success-ring 1s ease-out .2s both;
        pointer-events: none;
    }

    .lp-notification-success .lp-notification-icon svg {
        animation: lp-success-check .5s ease-out .2s both;
    }

    .lp-notification-success .lp-notification-title {
        animation: lp-success-title .45s ease-out .18s both;
    }

    .lp-notification-success .lp-notification-message {
        animation: lp-success-message .45s ease-out .28s both;
    }

    .lp-notification-success .lp-notification-button {
        animation: lp-success-button .45s ease-out .35s both;
    }

    @keyframes lp-success-pop {
        0% {
            opacity: 0;
            transform: scale(.35) rotate(-18deg);
        }
        60% {
            opacity: 1;
            transform: scale(1.16) rotate(5deg);
        }
        100% {
            opacity: 1;
            transform: scale(1) rotate(0);
        }
    }

    @keyframes lp-success-check {
        0% {
            opacity: 0;
            transform: scale(.4) rotate(-20deg);
        }
        70% {
            opacity: 1;
            transform: scale(1.18) rotate(5deg);
        }
        100% {
            opacity: 1;
            transform: scale(1) rotate(0);
        }
    }

    @keyframes lp-success-ring {
        0% {
            opacity: .8;
            transform: scale(.75);
        }
        100% {
            opacity: 0;
            transform: scale(1.5);
        }
    }

    @keyframes lp-success-title {
        0% {
            opacity: 0;
            transform: translateY(9px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes lp-success-message {
        0% {
            opacity: 0;
            transform: translateY(7px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes lp-success-button {
        0% {
            opacity: 0;
            transform: translateY(6px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes lp-confetti-left {
        0% {
            opacity: 0;
            transform: translate(0, 10px) rotate(0);
        }
        20% {
            opacity: 1;
        }
        100% {
            opacity: 0;
            transform: translate(-22px, -42px) rotate(140deg);
        }
    }

    @keyframes lp-confetti-right {
        0% {
            opacity: 0;
            transform: translate(0, 10px) rotate(0);
        }
        20% {
            opacity: 1;
        }
        100% {
            opacity: 0;
            transform: translate(22px, -42px) rotate(-140deg);
        }
    }

    /* =========================================================
       DARK MODE NOTIFICATION
    ========================================================= */

    .dark .lp-notification-modal {
        background: #17243b;
        color: #dbe5f4;
        border-color: #354761;
        box-shadow: 0 24px 70px rgba(0, 0, 0, .5);
    }

    .dark .lp-notification-close {
        background: #1b2940;
        color: #a9bad2;
        border-color: #354761;
    }

    .dark .lp-notification-close:hover {
        background: #263852;
        color: #dbeafe;
    }

    .dark .lp-notification-success .lp-notification-icon {
        color: #bbf7d0;
        background: #052e16;
        border-color: #166534;
    }

    .dark .lp-notification-error .lp-notification-icon {
        color: #fecaca;
        background: #450a0a;
        border-color: #991b1b;
    }

    .dark .lp-notification-warning .lp-notification-icon {
        color: #fde68a;
        background: #422006;
        border-color: #854d0e;
    }

    .dark .lp-notification-info .lp-notification-icon {
        color: #bfdbfe;
        background: #172554;
        border-color: #1e40af;
    }

    .dark .lp-notification-title {
        color: #dbeafe;
    }

    .dark .lp-notification-message {
        color: #a9bad2;
    }

    .dark .lp-notification-errors {
        color: #fecaca;
        background: #450a0a;
        border-color: #991b1b;
    }

    /* =========================================================
       RESPONSIVE SUMMARY LAYOUT
    ========================================================= */

    @media (max-width: 760px) {
        .lp-details-page .lp-summary-top {
            flex-direction: column;
            align-items: stretch;
            gap: 16px;
        }

        .lp-details-page .lp-product-identity {
            width: 100%;
        }

        .lp-details-page .lp-summary-actions {
            width: 100%;
            justify-content: space-between;
            margin-left: 0;
            padding-top: 2px;
        }
    }

    @media (max-width: 380px) {
        .lp-details-page .lp-summary-card {
            padding: 15px;
        }

        .lp-details-page .lp-summary-actions {
            gap: 8px;
        }

        .lp-details-page .lp-status {
            min-height: 36px;
            padding: 8px 10px;
            font-size: 11px;
        }

        .lp-details-page .lp-edit-btn {
            min-height: 36px;
            padding: 8px 10px;
            font-size: 11px;
        }

        .lp-notification-overlay {
            padding: 15px;
        }

        .lp-notification-modal {
            padding: 25px 19px 20px;
        }
    }

    /* =========================================================
       REDUCED MOTION ACCESSIBILITY
    ========================================================= */

    @media (prefers-reduced-motion: reduce) {
        .lp-notification-overlay,
        .lp-notification-modal,
        .lp-notification-success .lp-notification-icon,
        .lp-notification-success .lp-notification-icon::before,
        .lp-notification-success .lp-notification-icon svg,
        .lp-notification-success .lp-notification-title,
        .lp-notification-success .lp-notification-message,
        .lp-notification-success .lp-notification-button,
        .lp-celebration-decoration::before,
        .lp-celebration-decoration::after {
            animation: none !important;
            transition: none !important;
        }
    }
</style>

<div class="lp-details-page mx-auto max-w-5xl space-y-5">

    {{-- LOAN PRODUCT SUMMARY --}}
    <section class="lp-summary-card space-y-5">

        <div class="lp-summary-top">

            {{-- PRODUCT IDENTITY --}}
            <div class="lp-product-identity">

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

{{-- =========================================================
   LEND-AXIS NOTIFICATION MODAL
========================================================= --}}

<div
    id="lpNotificationOverlay"
    class="lp-notification-overlay {{ $lpShowNotification ? 'lp-notification-open' : '' }}"
    role="presentation"
    aria-hidden="{{ $lpShowNotification ? 'false' : 'true' }}">

    <div
        class="lp-notification-modal lp-notification-{{ $lpFlashType }}"
        role="alertdialog"
        aria-modal="true"
        aria-labelledby="lpNotificationTitle"
        aria-describedby="lpNotificationMessage">

        {{-- SUCCESS CELEBRATION DECORATION --}}
        @if($lpFlashType === 'success')
            <div class="lp-celebration-decoration" aria-hidden="true"></div>
        @endif

        {{-- NOTIFICATION ICON --}}
        <div class="lp-notification-icon">

            @if($lpFlashType === 'success')
                <i data-lucide="check-check"></i>
            @elseif($lpFlashType === 'error')
                <i data-lucide="alert-circle"></i>
            @elseif($lpFlashType === 'warning')
                <i data-lucide="alert-triangle"></i>
            @else
                <i data-lucide="info"></i>
            @endif

        </div>

        {{-- NOTIFICATION TITLE --}}
        <h3 id="lpNotificationTitle" class="lp-notification-title">
            {{ $lpNotificationTitle }}
        </h3>

        {{-- NOTIFICATION MESSAGE --}}
        <div id="lpNotificationMessage" class="lp-notification-message">
            {{ $lpNotificationMessage }}
        </div>

        {{-- VALIDATION ERRORS --}}
        @if(count($lpValidationErrors))
            <div class="lp-notification-errors">
                <ul>
                    @foreach($lpValidationErrors as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- MODAL ACTION --}}
        <button
            type="button"
            class="lp-notification-button"
            id="lpNotificationOkay">

            <i data-lucide="check"></i>
            <span>Okay, got it</span>

        </button>

    </div>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const overlay = document.getElementById('lpNotificationOverlay');

    if (!overlay) {
        return;
    }

    const okayButton = document.getElementById('lpNotificationOkay');

    let previousFocus = null;
    let previousBodyOverflow = '';

    function openNotification() {
        if (overlay.classList.contains('lp-notification-open')) {
            return;
        }

        previousFocus = document.activeElement;
        previousBodyOverflow = document.body.style.overflow;

        overlay.classList.add('lp-notification-open');
        overlay.setAttribute('aria-hidden', 'false');

        document.body.style.overflow = 'hidden';

        okayButton?.focus();
    }

    function closeNotification() {
        if (!overlay.classList.contains('lp-notification-open')) {
            return;
        }

        overlay.classList.remove('lp-notification-open');
        overlay.setAttribute('aria-hidden', 'true');

        document.body.style.overflow = previousBodyOverflow;

        if (previousFocus && typeof previousFocus.focus === 'function') {
            previousFocus.focus();
        }
    }

    okayButton?.addEventListener('click', closeNotification);

    overlay.addEventListener('click', function (event) {
        if (event.target === overlay) {
            closeNotification();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (
            event.key === 'Escape' &&
            overlay.classList.contains('lp-notification-open')
        ) {
            closeNotification();
        }
    });

    /*
    |--------------------------------------------------------------------------
    | AUTOMATIC MODAL DISPLAY
    |--------------------------------------------------------------------------
    */

    @if($lpShowNotification)
        openNotification();
    @endif

    /*
    |--------------------------------------------------------------------------
    | LUCIDE ICON REFRESH
    |--------------------------------------------------------------------------
    */

    if (
        window.lucide &&
        typeof window.lucide.createIcons === 'function'
    ) {
        window.lucide.createIcons();
    }

});
</script>
@endpush

@endsection
