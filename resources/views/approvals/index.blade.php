
@extends('layouts.app')

@section('title', 'Loan Approvals')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | Flash Modal Configuration
    |--------------------------------------------------------------------------
    | Validation errors take priority over session messages.
    | Error > Warning > Info > Success.
    */

    $laModalErrors = $errors->all();

    $laModalType = 'success';
    $laModalMessages = [];
    $laModalTitle = 'Action completed successfully';
    $laModalSubtitle = 'Your request has been processed successfully.';

    if (count($laModalErrors)) {
        $laModalType = 'error';
        $laModalMessages = $laModalErrors;
        $laModalTitle = 'Please review the errors';
        $laModalSubtitle = 'We could not complete the request. Review the details below and try again.';
    } elseif (session('error')) {
        $laModalType = 'error';
        $laModalMessages = [session('error')];
        $laModalTitle = 'Action could not be completed';
        $laModalSubtitle = 'Something prevented the request from being processed.';
    } elseif (session('warning')) {
        $laModalType = 'warning';
        $laModalMessages = [session('warning')];
        $laModalTitle = 'Please take note';
        $laModalSubtitle = 'Review the information below.';
    } elseif (session('info')) {
        $laModalType = 'info';
        $laModalMessages = [session('info')];
        $laModalTitle = 'Information';
        $laModalSubtitle = 'Please review the information below.';
    } elseif (session('success')) {
        $laModalType = 'success';
        $laModalMessages = [session('success')];
        $laModalTitle = 'Action completed successfully';
        $laModalSubtitle = 'Your request has been processed successfully.';
    }

    $laModalOpen = count($laModalMessages) > 0;
@endphp

<style>
    /* =========================================
       LENDAXIS - LOAN APPROVALS
       CUSTOMER DIRECTORY NAVY THEME
    ========================================= */

    .loan-approvals-page {
        --la-navy: #1e3a8a;
        --la-navy-dark: #172f70;
        --la-border: #d6dfed;
        --la-muted: #64748b;
        --la-text: #243653;
        --la-surface: #ffffff;
        --la-soft: #f8fafc;

        width: 100%;
        color: var(--la-text);
    }

    .dark .loan-approvals-page {
        --la-border: #354761;
        --la-muted: #94a3b8;
        --la-text: #dbe5f4;
        --la-surface: #1b2940;
        --la-soft: #172b50;
    }

    .loan-approvals-page .la-card {
        background: var(--la-surface);
        border: 1px solid var(--la-border);
        border-radius: 8px;
    }

    .loan-approvals-page .la-heading {
        color: var(--la-text);
        font-size: 23px;
        line-height: 1.3;
        font-weight: 800;
        letter-spacing: -.025em;
    }

    .loan-approvals-page .la-muted {
        color: var(--la-muted);
    }

    /* APPROVAL STAGE */

    .loan-approvals-page .la-stage {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 13px;
        border: 1px solid #bfdbfe;
        border-radius: 8px;
        background: #eff6ff;
        color: #1e40af;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .dark .loan-approvals-page .la-stage {
        background: #172554;
        border-color: #1e40af;
        color: #bfdbfe;
    }

    /* SUMMARY CARDS */

    .loan-approvals-page .la-summary-card {
        min-height: 108px;
        padding: 16px 17px;
        transition: border-color .15s ease;
    }

    .loan-approvals-page .la-summary-card:hover {
        border-color: #94a3b8;
    }

    .loan-approvals-page .la-summary-label {
        color: var(--la-muted);
        font-size: 11px;
        font-weight: 700;
    }

    .loan-approvals-page .la-summary-value {
        margin-top: 12px;
        color: var(--la-text);
        font-size: 26px;
        line-height: 1;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .loan-approvals-page .la-summary-indicator {
        width: 30px;
        height: 3px;
        margin-top: 12px;
        border-radius: 2px;
        background: var(--la-navy);
    }

    /* TABLE HEADER */

    .loan-approvals-page .la-table-heading {
        padding: 13px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        border-bottom: 1px solid var(--la-border);
    }

    .loan-approvals-page .la-table-title {
        font-size: 14px;
        font-weight: 800;
        line-height: 1.4;
        color: var(--la-text);
    }

    .loan-approvals-page .la-table-subtitle {
        margin-top: 3px;
        font-size: 11px;
        color: var(--la-muted);
    }

    .loan-approvals-page .la-record-count {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 11px;
        border: 1px solid var(--la-border);
        border-radius: 8px;
        color: var(--la-muted);
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* TABLE */

    .loan-approvals-page .la-table-wrap {
        width: 100%;
        overflow-x: auto;
        scrollbar-width: thin;
        scrollbar-color: #b8c7dc #f1f5fb;
    }

    .loan-approvals-page .la-table {
        width: 100%;
        min-width: 1450px;
        table-layout: auto;
        border-collapse: separate;
        border-spacing: 0;
        text-align: left;
        font-size: 12px;
    }

    .loan-approvals-page .la-table thead th {
        padding: 10px 13px;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .045em;
        text-transform: uppercase;
        white-space: nowrap;
        background: #e4eaf6;
        color: #1e3a8a;
        border-top: 1px solid #cbd5e8;
        border-bottom: 1px solid #c3cee3;
    }

    .loan-approvals-page .la-table tbody tr {
        background: #f3f6fc;
        transition: background .15s ease;
    }

    .loan-approvals-page .la-table tbody tr:nth-child(even) {
        background: #eaf0fa;
    }

    .loan-approvals-page .la-table tbody tr:hover {
        background: #dce7f8;
    }

    .loan-approvals-page .la-table tbody td {
        padding: 8px 13px;
        height: 52px;
        vertical-align: middle;
        border-bottom: 1px solid #d6dfed;
        color: #243653;
        font-size: 11px;
        font-weight: 500;
    }

    .loan-approvals-page .la-table tbody tr:last-child td {
        border-bottom: none;
    }

    .loan-approvals-page .la-table tbody td:first-child {
        color: #1e3a8a;
        font-weight: 800;
    }

    .loan-approvals-page .la-id {
        color: #1e3a8a;
        font-weight: 800;
        white-space: nowrap;
    }

    .loan-approvals-page .la-application-number {
        color: #1e3a8a;
        font-weight: 800;
        white-space: nowrap;
    }

    .loan-approvals-page .la-customer-name {
        color: #172f70;
        font-weight: 800;
    }

    .loan-approvals-page .la-customer-other-names {
        color: #334b70;
        font-weight: 600;
    }

    .loan-approvals-page .la-amount {
        color: #172f70;
        font-weight: 800;
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }

    /* REVIEW BUTTON */

    .loan-approvals-page .la-primary-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 33px;
        padding: 7px 12px;
        border: 1px solid #1e3a8a;
        border-radius: 8px;
        background: #1e3a8a;
        color: #fff;
        font-size: 10px;
        font-weight: 800;
        text-decoration: none;
        white-space: nowrap;
        transition: background .15s ease, border-color .15s ease;
    }

    .loan-approvals-page .la-primary-btn:hover {
        background: #172f70;
        border-color: #172f70;
    }

    /* ALERTS */

    .loan-approvals-page .la-alert {
        padding: 12px 15px;
        border: 1px solid;
        border-radius: 8px;
        font-size: 12px;
    }

    .loan-approvals-page .la-alert-success {
        color: #166534;
        background: #f0fdf4;
        border-color: #bbf7d0;
    }

    .loan-approvals-page .la-alert-error {
        color: #b91c1c;
        background: #fef2f2;
        border-color: #fecaca;
    }

    .dark .loan-approvals-page .la-alert-success {
        color: #86efac;
        background: #052e16;
        border-color: #166534;
    }

    .dark .loan-approvals-page .la-alert-error {
        color: #fca5a5;
        background: #450a0a;
        border-color: #991b1b;
    }

    /* EMPTY STATE */

    .loan-approvals-page .la-empty-icon {
        display: flex;
        width: 54px;
        height: 54px;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        border: 1px solid var(--la-border);
        border-radius: 8px;
        background: var(--la-soft);
        color: var(--la-muted);
    }

    /* PAGINATION */

    .loan-approvals-page .la-pagination {
        border-top: 1px solid var(--la-border);
        padding: 14px 18px;
    }

    .loan-approvals-page .la-pagination nav {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
    }

    .loan-approvals-page .la-pagination a,
    .loan-approvals-page .la-pagination span {
        border-radius: 8px !important;
    }

    /* DARK MODE TABLE */

    .dark .loan-approvals-page .la-table thead th {
        background: #172b50;
        color: #dbeafe;
        border-color: #30496f;
    }

    .dark .loan-approvals-page .la-table tbody tr {
        background: #1b2940;
    }

    .dark .loan-approvals-page .la-table tbody tr:nth-child(even) {
        background: #202f49;
    }

    .dark .loan-approvals-page .la-table tbody tr:hover {
        background: #2a4063;
    }

    .dark .loan-approvals-page .la-table tbody td {
        color: #dbe5f4;
        border-color: #354761;
    }

    .dark .loan-approvals-page .la-table tbody td:first-child,
    .dark .loan-approvals-page .la-id,
    .dark .loan-approvals-page .la-application-number {
        color: #bfdbfe;
    }

    .dark .loan-approvals-page .la-customer-name {
        color: #bfdbfe;
    }

    .dark .loan-approvals-page .la-customer-other-names,
    .dark .loan-approvals-page .la-amount {
        color: #d0dced;
    }

    /* RESPONSIVE */

    @media (max-width: 640px) {
        .loan-approvals-page .la-heading {
            font-size: 20px;
        }

        .loan-approvals-page .la-summary-card {
            min-height: 98px;
        }

        .loan-approvals-page .la-table-heading {
            align-items: flex-start;
            flex-direction: column;
            padding: 12px 13px;
        }
    }

    /* =========================================
       PROFESSIONAL FLASH MESSAGE MODAL
    ========================================= */

    .la-message-overlay {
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

    .la-message-overlay.is-open {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }

    .la-message-modal {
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

    .la-message-overlay.is-open .la-message-modal {
        transform: translateY(0) scale(1);
    }

    .dark .la-message-modal {
        background: #111c31;
        color: #e2e8f0;
        border-color: #354761;
        box-shadow: 0 24px 70px rgba(0, 0, 0, .4);
    }

    .la-message-top {
        padding: 28px 26px 13px;
        text-align: center;
        flex-shrink: 0;
    }

    .la-message-icon {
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

    .la-message-success .la-message-icon {
        background: #f0fdf4;
        color: #15803d;
        border-color: #bbf7d0;
    }

    .dark .la-message-success .la-message-icon {
        background: #052e16;
        color: #86efac;
        border-color: #166534;
    }

    .la-success-check {
        width: 31px;
        height: 31px;
        stroke-dasharray: 40;
        stroke-dashoffset: 40;
        animation: la-check-draw .55s ease .15s forwards;
    }

    @keyframes la-check-draw {
        to {
            stroke-dashoffset: 0;
        }
    }

    /* CONFETTI */

    .la-confetti {
        position: absolute;
        inset: -10px;
        pointer-events: none;
    }

    .la-confetti span {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 6px;
        height: 10px;
        border-radius: 2px;
        opacity: 0;
        animation: la-confetti-burst .8s ease-out .1s forwards;
    }

    .la-confetti span:nth-child(1) {
        background: #22c55e;
        --la-x: -36px;
        --la-y: -35px;
        --la-r: -35deg;
    }

    .la-confetti span:nth-child(2) {
        background: #3b82f6;
        --la-x: 37px;
        --la-y: -30px;
        --la-r: 45deg;
    }

    .la-confetti span:nth-child(3) {
        background: #f59e0b;
        --la-x: -42px;
        --la-y: 5px;
        --la-r: 65deg;
    }

    .la-confetti span:nth-child(4) {
        background: #a855f7;
        --la-x: 40px;
        --la-y: 10px;
        --la-r: -50deg;
    }

    .la-confetti span:nth-child(5) {
        background: #14b8a6;
        --la-x: -22px;
        --la-y: 40px;
        --la-r: 20deg;
    }

    .la-confetti span:nth-child(6) {
        background: #ec4899;
        --la-x: 23px;
        --la-y: 38px;
        --la-r: -20deg;
    }

    @keyframes la-confetti-burst {
        0% {
            opacity: 0;
            transform: translate(-50%, -50%) scale(.2) rotate(0);
        }

        25% {
            opacity: 1;
        }

        100% {
            opacity: 0;
            transform: translate(var(--la-x), var(--la-y)) scale(1) rotate(var(--la-r));
        }
    }

    /* ERROR ICON */

    .la-message-error .la-message-icon {
        background: #fef2f2;
        color: #dc2626;
        border-color: #fecaca;
    }

    .dark .la-message-error .la-message-icon {
        background: #450a0a;
        color: #fca5a5;
        border-color: #991b1b;
    }

    .la-error-icon {
        width: 30px;
        height: 30px;
    }

    /* WARNING ICON */

    .la-message-warning .la-message-icon {
        background: #fffbeb;
        color: #b45309;
        border-color: #fde68a;
    }

    .dark .la-message-warning .la-message-icon {
        background: #451a03;
        color: #fcd34d;
        border-color: #92400e;
    }

    /* INFO ICON */

    .la-message-info .la-message-icon {
        background: #eff6ff;
        color: #1e40af;
        border-color: #bfdbfe;
    }

    .dark .la-message-info .la-message-icon {
        background: #172554;
        color: #bfdbfe;
        border-color: #1e40af;
    }

    .la-message-title {
        font-size: 19px;
        line-height: 1.35;
        font-weight: 850;
        color: inherit;
        overflow-wrap: anywhere;
    }

    .la-message-description {
        margin-top: 8px;
        font-size: 12px;
        line-height: 1.7;
        color: #64748b;
        overflow-wrap: anywhere;
    }

    .dark .la-message-description {
        color: #94a3b8;
    }

    .la-message-body {
        max-height: 260px;
        overflow-y: auto;
        overscroll-behavior: contain;
        padding: 0 26px 20px;
        text-align: center;
    }

    .la-message-list {
        margin: 0;
        padding: 0;
        list-style: none;
        text-align: left;
    }

    .la-message-list li {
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

    .la-message-list li:first-child {
        margin-top: 0;
    }

    .la-message-list li svg {
        flex-shrink: 0;
        margin-top: 1px;
    }

    .dark .la-message-list li {
        background: #2b151d;
        border-color: #7f1d1d;
        color: #fecaca;
    }

    .la-message-footer {
        padding: 15px 26px 22px;
        border-top: 1px solid #e2e8f0;
        display: flex;
        justify-content: center;
        flex-shrink: 0;
    }

    .dark .la-message-footer {
        border-color: #354761;
    }

    .la-message-okay {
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

    .la-message-okay:hover {
        background: #172f70;
        border-color: #172f70;
    }

    .la-message-okay:active {
        transform: scale(.98);
    }

    .la-message-okay:focus-visible {
        outline: 3px solid rgba(59, 130, 246, .4);
        outline-offset: 3px;
    }

    @media (max-width: 480px) {
        .la-message-overlay {
            padding: 14px;
        }

        .la-message-modal {
            border-radius: 12px;
        }

        .la-message-top {
            padding: 24px 20px 10px;
        }

        .la-message-body {
            padding: 0 20px 18px;
        }

        .la-message-footer {
            padding: 14px 20px 20px;
        }

        .la-message-title {
            font-size: 18px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .la-message-overlay,
        .la-message-modal,
        .la-message-okay {
            transition: none !important;
        }

        .la-success-check,
        .la-confetti span {
            animation: none !important;
        }

        .la-success-check {
            stroke-dashoffset: 0;
        }

        .la-confetti {
            display: none;
        }
    }
</style>

<div class="loan-approvals-page space-y-5">

    {{-- PAGE HEADER --}}
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h1 class="la-heading">Loan Approvals</h1>
        </div>

        <div class="la-stage">
            <i data-lucide="workflow" class="h-4 w-4"></i>
            <span>Approval Stage:</span>
            <span>{{ ucwords(str_replace('_', ' ', $stage)) }}</span>
        </div>
    </div>

    {{-- SUCCESS / ERROR / VALIDATION MODAL --}}
    @if($laModalOpen)
        <div
            id="la-flash-message-modal"
            class="la-message-overlay"
            role="presentation"
        >
            <section
                class="la-message-modal la-message-{{ $laModalType }}"
                role="dialog"
                aria-modal="true"
                aria-labelledby="la-message-title"
                aria-describedby="la-message-description"
                tabindex="-1"
            >
                <div class="la-message-top">

                    {{-- SUCCESS ICON WITH CONFETTI --}}
                    @if($laModalType === 'success')
                        <div class="la-message-icon" aria-hidden="true">
                            <svg
                                class="la-success-check"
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

                            <div class="la-confetti">
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                        </div>

                    {{-- ERROR ICON --}}
                    @elseif($laModalType === 'error')
                        <div class="la-message-icon" aria-hidden="true">
                            <svg
                                class="la-error-icon"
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
                    @elseif($laModalType === 'warning')
                        <div class="la-message-icon" aria-hidden="true">
                            <i data-lucide="alert-triangle" class="h-7 w-7"></i>
                        </div>

                    {{-- INFO ICON --}}
                    @else
                        <div class="la-message-icon" aria-hidden="true">
                            <i data-lucide="info" class="h-7 w-7"></i>
                        </div>
                    @endif

                    <h2 id="la-message-title" class="la-message-title">
                        {{ $laModalTitle }}
                    </h2>

                    <p id="la-message-description" class="la-message-description">
                        {{ $laModalSubtitle }}
                    </p>
                </div>

                <div class="la-message-body">
                    @if($laModalType === 'error' && count($laModalMessages) > 1)
                        <ul class="la-message-list">
                            @foreach($laModalMessages as $message)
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
                    @elseif(count($laModalMessages))
                        <p class="text-sm font-semibold leading-6">
                            {{ $laModalMessages[0] }}
                        </p>
                    @endif
                </div>

                {{-- SINGLE CENTERED BUTTON --}}
                <div class="la-message-footer">
                    <button
                        type="button"
                        class="la-message-okay"
                        id="la-message-okay"
                        data-message-close
                    >
                        Okay
                    </button>
                </div>
            </section>
        </div>
    @endif

    {{-- APPLICATIONS TABLE --}}
    <div class="la-card overflow-hidden">

        {{-- TABLE HEADER --}}
        <div class="la-table-heading">
            <div>
                <h2 class="la-table-title">Pending Applications</h2>

                <p class="la-table-subtitle">
                    Applications assigned to your approval stage.
                </p>
            </div>

            <div class="la-record-count">
                <i data-lucide="files" class="h-4 w-4"></i>
                {{ number_format($applications->total()) }} applications
            </div>
        </div>

        @if($applications->count())

            <div class="la-table-wrap">
                <table class="la-table">
                    <thead>
                        <tr>
                            <th>Loan ID</th>
                            <th>Application Number</th>
                            <th>Customer ID</th>
                            <th>First Name</th>
                            <th>Other Names</th>
                            <th>Branch</th>
                            <th>Loan Product</th>
                            <th class="text-right">Amount</th>
                            <th>Booked By</th>
                            <th>Date</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($applications as $application)

                            @php
                                $customer = $application->customer;

                                $otherNames = trim(collect([
                                    $customer?->middle_name,
                                    $customer?->last_name,
                                ])->filter(fn ($name) => filled($name))->implode(' '));
                            @endphp

                            <tr>
                                {{-- LOAN ID --}}
                                <td>
                                    <span class="la-id">
                                        #{{ $application->id }}
                                    </span>
                                </td>

                                {{-- APPLICATION NUMBER --}}
                                <td>
                                    <span class="la-application-number">
                                        {{ $application->application_number ?: '—' }}
                                    </span>
                                </td>

                                {{-- CUSTOMER ID --}}
                                <td>
                                    <span class="la-id">
                                        {{ $customer?->customer_number ?: $application->customer_id ?: '—' }}
                                    </span>
                                </td>

                                {{-- FIRST NAME --}}
                                <td>
                                    <span class="la-customer-name">
                                        {{ $customer?->first_name ?: '—' }}
                                    </span>
                                </td>

                                {{-- OTHER NAMES --}}
                                <td>
                                    <span class="la-customer-other-names">
                                        {{ $otherNames !== '' ? $otherNames : '—' }}
                                    </span>
                                </td>

                                {{-- BRANCH --}}
                                <td>
                                    {{ $application->branch?->name ?? 'N/A' }}
                                </td>

                                {{-- LOAN PRODUCT --}}
                                <td>
                                    {{ $application->product?->name ?? 'N/A' }}
                                </td>

                                {{-- AMOUNT --}}
                                <td class="text-right">
                                    <span class="la-amount">
                                        KES {{ number_format((float) $application->requested_amount, 2) }}
                                    </span>
                                </td>

                                {{-- BOOKED BY --}}
                                <td>
                                    {{ $application->loanOfficer?->name ?? 'N/A' }}
                                </td>

                                {{-- DATE --}}
                                <td>
                                    <span class="la-muted whitespace-nowrap">
                                        {{ $application->created_at?->format('d M Y') ?? '—' }}
                                    </span>
                                </td>

                                {{-- ACTION --}}
                                <td class="text-right">
                                    <a
                                        href="{{ route('approvals.show', $application) }}"
                                        class="la-primary-btn"
                                    >
                                        <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                                        Review
                                    </a>
                                </td>
                            </tr>

                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="la-pagination">
                {{ $applications->links() }}
            </div>

        @else

            {{-- EMPTY STATE --}}
            <div class="px-5 py-14 text-center">
                <div class="la-empty-icon">
                    <i data-lucide="clipboard-check" class="h-6 w-6"></i>
                </div>

                <h3
                    class="mt-4 text-sm font-extrabold"
                    style="color: var(--la-text);"
                >
                    No pending applications
                </h3>

                <p class="la-muted mt-1 text-xs">
                    There are currently no applications awaiting your approval.
                </p>
            </div>

        @endif

    </div>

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

            requestAnimationFrame(() => {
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
            setupMessageModal('la-flash-message-modal');
            setupMessageModal('lr-flash-message-modal');
        });
    } else {
        setupMessageModal('la-flash-message-modal');
        setupMessageModal('lr-flash-message-modal');
    }
})();
</script>

@endsection
