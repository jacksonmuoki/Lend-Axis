
@extends('layouts.app')

@section('title', 'Savings Account')

@section('content')

@php
    $isActive = $savings->status === 'active';

    $customerName = trim(
        ($savings->customer?->first_name ?? '') . ' ' .
        ($savings->customer?->last_name ?? '')
    );

    /*
    |--------------------------------------------------------------------------
    | Modal Feedback
    |--------------------------------------------------------------------------
    | Error and validation messages take priority over success messages.
    */

    $feedbackType = null;
    $feedbackTitle = null;
    $feedbackMessage = null;
    $feedbackErrors = [];

    if ($errors->any()) {
        $feedbackType = 'error';
        $feedbackTitle = 'Please Check Your Input';
        $feedbackMessage = 'Some information needs your attention before continuing.';
        $feedbackErrors = $errors->all();
    } elseif (session('error') || session('danger')) {
        $feedbackType = 'error';
        $feedbackTitle = 'Unable to Complete Request';
        $feedbackMessage = session('error') ?? session('danger');
    } elseif (session('success')) {
        $feedbackType = 'success';
        $feedbackTitle = 'Success';
        $feedbackMessage = session('success');
    } elseif (session('status')) {
        $feedbackType = 'success';
        $feedbackTitle = 'Completed Successfully';
        $feedbackMessage = session('status');
    }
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
        min-width: 0;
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
       CUSTOMER DETAILS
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
       FEEDBACK MODAL - CENTERED CONTENT
    ========================================= */

    [x-cloak] {
        display: none !important;
    }

    .ss-feedback-overlay {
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
    }

    .ss-feedback-modal {
        position: relative;
        display: flex;
        flex-direction: column;
        width: 100%;
        max-width: 440px;
        max-height: calc(100vh - 40px);
        overflow-y: auto;
        background: #ffffff;
        border: 1px solid #dbe3ef;
        border-radius: 12px;
        color: #1e293b;
        text-align: center;
        animation: ss-modal-enter .25s cubic-bezier(.2,.8,.25,1) both;
    }

    .dark .ss-feedback-modal {
        background: #111c31;
        border-color: #334155;
        color: #e2e8f0;
    }

    @keyframes ss-modal-enter {
        from {
            opacity: 0;
            transform: translateY(16px) scale(.94);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .ss-feedback-modal-header {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 13px;
        padding: 25px 25px 15px;
        text-align: center;
    }

    .ss-feedback-heading {
        display: flex;
        flex-direction: column;
        align-items: center;
        width: 100%;
        min-width: 0;
    }

    .ss-feedback-title {
        margin: 0;
        color: #172f70;
        font-size: 19px;
        font-weight: 850;
        line-height: 1.45;
        text-align: center;
        overflow-wrap: anywhere;
    }

    .dark .ss-feedback-title {
        color: #bfdbfe;
    }

    .ss-feedback-description {
        max-width: 350px;
        margin: 8px auto 0;
        color: #64748b;
        font-size: 12px;
        font-weight: 550;
        line-height: 1.75;
        text-align: center;
        overflow-wrap: anywhere;
    }

    .dark .ss-feedback-description {
        color: #94a3b8;
    }

    .ss-feedback-body {
        padding: 0 23px 20px;
        text-align: left;
    }

    .ss-feedback-error-list {
        display: flex;
        flex-direction: column;
        gap: 9px;
        margin-top: 8px;
        padding: 13px 15px;
        border: 1px solid #fecaca;
        border-radius: 8px;
        background: #fff7f7;
        color: #991b1b;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.6;
    }

    .dark .ss-feedback-error-list {
        background: #2b1118;
        border-color: #7f1d1d;
        color: #fca5a5;
    }

    .ss-feedback-error-item {
        display: flex;
        align-items: flex-start;
        gap: 8px;
    }

    .ss-feedback-error-item i {
        margin-top: 3px;
        flex: 0 0 auto;
    }

    .ss-feedback-footer {
        display: flex;
        justify-content: center;
        padding: 17px 23px 22px;
        margin-top: auto;
        border-top: 1px solid #e2e8f0;
        background: #f8fafc;
    }

    .dark .ss-feedback-footer {
        border-color: #334155;
        background: #17243a;
    }

    .ss-feedback-ok {
        display: inline-flex;
        width: 100%;
        max-width: 190px;
        min-height: 41px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 18px;
        border: 1px solid #1e3a8a;
        border-radius: 7px;
        background: #1e3a8a;
        color: #ffffff;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease, transform .15s ease;
    }

    .ss-feedback-ok:hover {
        background: #172f70;
        border-color: #172f70;
        transform: translateY(-1px);
    }

    .ss-feedback-ok:active {
        transform: translateY(0);
    }

    .ss-feedback-ok:focus-visible {
        outline: 2px solid #60a5fa;
        outline-offset: 3px;
    }

    /* =========================================
       CENTERED ERROR ICON
    ========================================= */

    .ss-error-feedback-icon {
        display: flex;
        width: 58px;
        height: 58px;
        align-items: center;
        justify-content: center;
        margin: 0 auto 2px;
        border-radius: 50%;
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
        animation: ss-error-icon-pop .3s ease-out both;
    }

    .dark .ss-error-feedback-icon {
        background: #450a0a;
        color: #fca5a5;
        border-color: #7f1d1d;
    }

    @keyframes ss-error-icon-pop {
        0% {
            opacity: 0;
            transform: scale(.7);
        }

        75% {
            opacity: 1;
            transform: scale(1.08);
        }

        100% {
            opacity: 1;
            transform: scale(1);
        }
    }

    /* =========================================
       CELEBRATION SUCCESS ANIMATION
       GREEN TICK + BURSTING CONFETTI
    ========================================= */

    .ss-success-celebration {
        position: relative;
        display: flex;
        width: 92px;
        height: 92px;
        align-items: center;
        justify-content: center;
        margin: 0 auto 5px;
        isolation: isolate;
    }

    .ss-success-celebration::before {
        content: "";
        position: absolute;
        inset: 5px;
        z-index: -1;
        border-radius: 50%;
        background: rgba(34, 197, 94, .16);
        filter: blur(12px);
        animation: ss-success-glow 1.6s ease-out both;
    }

    .ss-success-circle {
        display: flex;
        width: 68px;
        height: 68px;
        align-items: center;
        justify-content: center;
        border: 2px solid #86efac;
        border-radius: 50%;
        background: linear-gradient(145deg, #f0fdf4, #dcfce7);
        box-shadow:
            0 0 0 5px rgba(34, 197, 94, .08),
            0 8px 22px rgba(22, 163, 74, .12);
        animation: ss-success-circle-pop .55s cubic-bezier(.2,.8,.25,1.25) both;
    }

    .dark .ss-success-circle {
        background: linear-gradient(145deg, #064e3b, #052e16);
        border-color: #22c55e;
        box-shadow:
            0 0 0 5px rgba(34, 197, 94, .1),
            0 8px 22px rgba(22, 163, 74, .15);
    }

    .ss-success-tick {
        width: 36px;
        height: 36px;
        overflow: visible;
    }

    .ss-success-tick-path {
        fill: none;
        stroke: #16a34a;
        stroke-width: 4.5;
        stroke-linecap: round;
        stroke-linejoin: round;
        stroke-dasharray: 40;
        stroke-dashoffset: 40;
        animation: ss-success-tick-draw .42s .35s ease-out forwards;
    }

    .dark .ss-success-tick-path {
        stroke: #4ade80;
    }

    .ss-success-particles {
        position: absolute;
        inset: 0;
        pointer-events: none;
    }

    .ss-success-particle {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 7px;
        height: 7px;
        border-radius: 2px;
        opacity: 0;
        animation: ss-success-particle-burst .8s .22s cubic-bezier(.15,.75,.25,1) forwards;
    }

    .ss-success-particle:nth-child(1) {
        background: #22c55e;
        --ss-particle-x: -38px;
        --ss-particle-y: -27px;
    }

    .ss-success-particle:nth-child(2) {
        background: #86efac;
        width: 6px;
        height: 9px;
        --ss-particle-x: 0px;
        --ss-particle-y: -43px;
    }

    .ss-success-particle:nth-child(3) {
        background: #16a34a;
        --ss-particle-x: 39px;
        --ss-particle-y: -25px;
    }

    .ss-success-particle:nth-child(4) {
        background: #4ade80;
        width: 6px;
        height: 8px;
        --ss-particle-x: 45px;
        --ss-particle-y: 7px;
    }

    .ss-success-particle:nth-child(5) {
        background: #15803d;
        --ss-particle-x: 30px;
        --ss-particle-y: 37px;
    }

    .ss-success-particle:nth-child(6) {
        background: #86efac;
        width: 6px;
        height: 9px;
        --ss-particle-x: -8px;
        --ss-particle-y: 43px;
    }

    .ss-success-particle:nth-child(7) {
        background: #22c55e;
        --ss-particle-x: -39px;
        --ss-particle-y: 24px;
    }

    .ss-success-particle:nth-child(8) {
        background: #4ade80;
        width: 6px;
        height: 8px;
        --ss-particle-x: -45px;
        --ss-particle-y: -7px;
    }

    @keyframes ss-success-circle-pop {
        0% {
            opacity: 0;
            transform: scale(.35) rotate(-18deg);
        }

        65% {
            opacity: 1;
            transform: scale(1.12) rotate(5deg);
        }

        82% {
            transform: scale(.96) rotate(-2deg);
        }

        100% {
            opacity: 1;
            transform: scale(1) rotate(0);
        }
    }

    @keyframes ss-success-tick-draw {
        to {
            stroke-dashoffset: 0;
        }
    }

    @keyframes ss-success-particle-burst {
        0% {
            opacity: 0;
            transform: translate(-50%, -50%) scale(.2) rotate(0);
        }

        20% {
            opacity: 1;
        }

        75% {
            opacity: 1;
        }

        100% {
            opacity: 0;
            transform:
                translate(
                    calc(-50% + var(--ss-particle-x)),
                    calc(-50% + var(--ss-particle-y))
                )
                scale(.65)
                rotate(150deg);
        }
    }

    @keyframes ss-success-glow {
        0% {
            opacity: 0;
            transform: scale(.5);
        }

        45% {
            opacity: 1;
            transform: scale(1.2);
        }

        100% {
            opacity: .65;
            transform: scale(1);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .ss-feedback-modal,
        .ss-error-feedback-icon,
        .ss-success-celebration::before,
        .ss-success-circle,
        .ss-success-tick-path,
        .ss-success-particle {
            animation: none !important;
        }

        .ss-success-circle {
            opacity: 1;
            transform: none;
        }

        .ss-success-tick-path {
            stroke-dashoffset: 0;
        }

        .ss-success-particle {
            display: none;
        }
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

        .ss-feedback-overlay {
            padding: 15px;
        }

        .ss-feedback-modal {
            max-height: calc(100vh - 30px);
        }

        .ss-feedback-modal-header {
            padding: 22px 18px 14px;
        }

        .ss-feedback-body {
            padding: 0 18px 18px;
        }

        .ss-feedback-footer {
            padding: 15px 18px 19px;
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

        .ss-feedback-title {
            font-size: 17px;
        }
    }
</style>

<div class="savings-show mx-auto max-w-7xl space-y-5">

    {{-- ACCOUNT AND CUSTOMER SUMMARY --}}
    <div class="grid grid-cols-1 items-start gap-4 lg:grid-cols-3">

        {{-- BALANCE CARD --}}
        <section class="ss-balance-card lg:col-span-2">

            <div class="ss-balance-top">

                <div class="ss-balance-information">
                    <p class="text-xs font-semibold text-blue-100">
                        Available Savings Balance
                    </p>

                    <h2 class="ss-balance-amount mt-3 tabular-nums">
                        KES {{ number_format((float) $savings->balance, 2) }}
                    </h2>
                </div>

                <div class="ss-balance-actions">
                    @if($isActive && auth()->user()->can('manage savings'))
                        <a href="{{ route('savings.deposit.create', $savings) }}"
                           class="ss-deposit-btn">
                            Record Deposit
                        </a>
                    @endif
                </div>

            </div>

            <div class="ss-account-meta">

                <div class="ss-account-meta-item">
                    <p class="ss-account-meta-label">
                        Account Number
                    </p>

                    <p class="ss-account-meta-value">
                        {{ $savings->account_number }}
                    </p>
                </div>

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
                    <p class="ss-detail-label">National ID</p>
                    <p class="ss-detail-value">
                        {{ $savings->customer?->national_id ?? '—' }}
                    </p>
                </div>

                <div class="ss-detail-field">
                    <p class="ss-detail-label">Phone Number</p>
                    <p class="ss-detail-value">
                        {{ $savings->customer?->phone ?? '—' }}
                    </p>
                </div>

                <div class="ss-detail-field">
                    <p class="ss-detail-label">Branch</p>
                    <p class="ss-detail-value">
                        {{ $savings->branch?->name ?? '—' }}
                    </p>
                </div>

                <div class="ss-detail-field">
                    <p class="ss-detail-label">Opened On</p>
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

                            <td>
                                <span class="font-extrabold ss-primary">
                                    {{ $transaction->transaction_number }}
                                </span>
                            </td>

                            <td>
                                <span class="font-semibold">
                                    {{ $transaction->created_at?->format('d M Y') ?? '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="font-semibold tabular-nums">
                                    {{ $transaction->created_at?->format('h:i A') ?? '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="ss-badge {{ $isDeposit ? 'ss-badge-deposit' : 'ss-badge-other' }}">
                                    {{ $typeLabels[$transaction->type] ?? ucfirst($transaction->type) }}
                                </span>
                            </td>

                            <td>
                                <span class="font-semibold capitalize">
                                    {{ $transaction->payment_method ?? '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="font-extrabold tabular-nums {{ $isDeposit ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                                    {{ $isDeposit ? '+' : '-' }}KES {{ number_format((float) $transaction->amount, 2) }}
                                </span>
                            </td>

                            <td>
                                <span class="font-extrabold tabular-nums ss-heading">
                                    KES {{ number_format((float) $transaction->balance_after, 2) }}
                                </span>
                            </td>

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

{{-- =========================================
     SUCCESS / ERROR FEEDBACK MODAL
     CENTERED CONTENT - OK BUTTON ONLY
========================================= --}}

@if($feedbackType)
    <div
        id="ssFeedbackOverlay"
        class="ss-feedback-overlay"
        role="presentation"
    >

        <section
            id="ssFeedbackModal"
            class="ss-feedback-modal"
            role="alertdialog"
            aria-modal="true"
            aria-labelledby="ssFeedbackTitle"
            aria-describedby="ssFeedbackDescription"
            tabindex="-1"
        >

            <div class="ss-feedback-modal-header">

                {{-- SUCCESS CELEBRATION --}}
                @if($feedbackType === 'success')

                    <div class="ss-feedback-heading">

                        <div class="ss-success-celebration"
                             aria-hidden="true">

                            <div class="ss-success-circle">

                                <svg class="ss-success-tick"
                                     viewBox="0 0 36 36"
                                     xmlns="http://www.w3.org/2000/svg">

                                    <path
                                        class="ss-success-tick-path"
                                        d="M7 18.5 L14.5 26 L29 10"
                                    />

                                </svg>

                            </div>

                            <div class="ss-success-particles">
                                <span class="ss-success-particle"></span>
                                <span class="ss-success-particle"></span>
                                <span class="ss-success-particle"></span>
                                <span class="ss-success-particle"></span>
                                <span class="ss-success-particle"></span>
                                <span class="ss-success-particle"></span>
                                <span class="ss-success-particle"></span>
                                <span class="ss-success-particle"></span>
                            </div>

                        </div>

                        <h2 id="ssFeedbackTitle" class="ss-feedback-title">
                            {{ $feedbackTitle }}
                        </h2>

                        <p id="ssFeedbackDescription" class="ss-feedback-description">
                            {{ $feedbackMessage }}
                        </p>

                    </div>

                @else

                    {{-- CENTERED ERROR / VALIDATION ICON --}}
                    <div class="ss-feedback-heading">

                        <div class="ss-error-feedback-icon"
                             aria-hidden="true">
                            <i data-lucide="alert-circle" class="h-7 w-7"></i>
                        </div>

                        <h2 id="ssFeedbackTitle" class="ss-feedback-title">
                            {{ $feedbackTitle }}
                        </h2>

                        <p id="ssFeedbackDescription" class="ss-feedback-description">
                            {{ $feedbackMessage }}
                        </p>

                    </div>

                @endif

            </div>

            {{-- VALIDATION ERRORS --}}
            @if(count($feedbackErrors))
                <div class="ss-feedback-body">

                    <div class="ss-feedback-error-list">

                        @foreach($feedbackErrors as $feedbackError)

                            <div class="ss-feedback-error-item">
                                <i data-lucide="alert-triangle" class="h-3.5 w-3.5"></i>
                                <span>{{ $feedbackError }}</span>
                            </div>

                        @endforeach

                    </div>

                </div>
            @endif

            {{-- ONLY CLOSE BUTTON --}}
            <div class="ss-feedback-footer">

                <button
                    type="button"
                    id="ssFeedbackOk"
                    class="ss-feedback-ok"
                    onclick="closeSavingsFeedbackModal()"
                    autofocus
                >
                    <span>Okay</span>
                    <i data-lucide="check" class="h-4 w-4"></i>
                </button>

            </div>

        </section>

    </div>
@endif

<script>
    (() => {
        const overlay = document.getElementById('ssFeedbackOverlay');

        if (!overlay) {
            return;
        }

        const modal = document.getElementById('ssFeedbackModal');
        const okButton = document.getElementById('ssFeedbackOk');

        let previousFocusedElement = document.activeElement;
        let isClosed = false;
        let previousBodyOverflow = document.body.style.overflow;

        function closeModal() {
            if (isClosed || !overlay) {
                return;
            }

            isClosed = true;

            overlay.style.display = 'none';
            document.body.style.overflow = previousBodyOverflow;

            if (previousFocusedElement &&
                typeof previousFocusedElement.focus === 'function') {
                previousFocusedElement.focus();
            }
        }

        window.closeSavingsFeedbackModal = closeModal;

        document.body.style.overflow = 'hidden';

        if (okButton) {
            okButton.focus();
        } else if (modal) {
            modal.focus();
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && !isClosed) {
                closeModal();
                return;
            }

            /*
             * Keep keyboard focus inside the modal while it is open.
             * Since OK is the only button, it remains the main focus target.
             */

            if (event.key === 'Tab' && !isClosed && modal) {
                const focusableElements = modal.querySelectorAll(
                    'button:not([disabled]), a[href], input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
                );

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
            }
        });
    })();
</script>

@endsection
