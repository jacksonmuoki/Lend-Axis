
@extends('layouts.app')

@section('title', 'Customer Profile')

@section('content')

@php
    $customerName = collect([
        $customer->first_name,
        $customer->middle_name,
        $customer->last_name,
    ])->filter(fn ($name) => filled($name))->implode(' ');

    $businesses = $customer->businesses ?? collect();
    $nextOfKinRecords = $customer->nextOfKin ?? collect();
    $guarantors = $customer->guarantors ?? collect();
    $documents = $customer->documents ?? collect();

    $isBlacklisted = (bool) $customer->blacklisted;
    $isActive = (bool) $customer->is_active;

    $customerStatusClass = $isBlacklisted
        ? 'lr-status-rejected'
        : ($isActive ? 'lr-status-approved' : 'lr-status-neutral');

    /*
    |--------------------------------------------------------------------------
    | Feedback Modal
    |--------------------------------------------------------------------------
    */

    $customerSuccessMessage = session('success');
    $customerErrorMessage = session('error');
    $customerWarningMessage = session('warning');
    $customerInfoMessage = session('info');

    $customerValidationMessages = $errors->all();

    $customerHasValidationErrors = count($customerValidationMessages) > 0;
    $customerHasError = filled($customerErrorMessage);
    $customerHasWarning = filled($customerWarningMessage);
    $customerHasInfo = filled($customerInfoMessage);
    $customerHasSuccess = filled($customerSuccessMessage);

    $customerShowFeedback =
        $customerHasValidationErrors
        || $customerHasError
        || $customerHasWarning
        || $customerHasInfo
        || $customerHasSuccess;

    $customerFeedbackMessages = [];

    /*
     * Priority:
     * Validation errors / errors > warning > info > success
     */

    if ($customerHasValidationErrors || $customerHasError) {
        $customerFeedbackType = 'error';
        $customerFeedbackTitle = 'Something went wrong';
        $customerFeedbackSubtitle = 'Please review the following message(s).';

        if (filled($customerErrorMessage)) {
            $customerFeedbackMessages[] = $customerErrorMessage;
        }

        foreach ($customerValidationMessages as $validationMessage) {
            $customerFeedbackMessages[] = $validationMessage;
        }
    } elseif ($customerHasWarning) {
        $customerFeedbackType = 'warning';
        $customerFeedbackTitle = 'Attention required';
        $customerFeedbackSubtitle = 'Please review the information below.';
        $customerFeedbackMessages[] = $customerWarningMessage;
    } elseif ($customerHasInfo) {
        $customerFeedbackType = 'info';
        $customerFeedbackTitle = 'Information';
        $customerFeedbackSubtitle = 'Please review the message below.';
        $customerFeedbackMessages[] = $customerInfoMessage;
    } else {
        $customerFeedbackType = 'success';
        $customerFeedbackTitle = 'Success!';
        $customerFeedbackSubtitle = 'Your request has been completed successfully.';
        $customerFeedbackMessages[] = $customerSuccessMessage;
    }

    $customerFeedbackMessages = array_values(
        array_filter(
            $customerFeedbackMessages,
            fn ($message) => filled($message)
        )
    );
@endphp

<style>
    /* =========================================
       LENDAXIS - CUSTOMER PROFILE
       MATCHED TO LOAN APPLICATION DETAILS
    ========================================= */

    .customer-profile {
        --lr-navy: #1e3a8a;
        --lr-navy-dark: #172f70;
        --lr-border: #dbe3ef;
        --lr-muted: #64748b;
        --lr-text: #1e293b;
        --lr-surface: #ffffff;
        --lr-soft: #f8fafc;
        --lr-icon-bg: #eff4ff;

        width: 100%;
        color: var(--lr-text);
    }

    .dark .customer-profile {
        --lr-border: #334155;
        --lr-muted: #94a3b8;
        --lr-text: #e2e8f0;
        --lr-surface: #111c31;
        --lr-soft: #17243a;
        --lr-icon-bg: #1e3152;
    }

    .customer-profile *,
    .customer-profile *::before,
    .customer-profile *::after {
        box-sizing: border-box;
    }

    /* Cards */

    .customer-profile .lr-card {
        min-width: 0;
        background: var(--lr-surface);
        border: 1px solid var(--lr-border);
        border-radius: 9px;
        box-shadow: none;
    }

    .customer-profile .lr-section {
        padding: 19px;
    }

    /* Page heading */

    .customer-profile .lr-heading {
        color: var(--lr-text);
        font-size: 22px;
        line-height: 1.3;
        font-weight: 800;
        letter-spacing: -.025em;
    }

    .customer-profile .lr-section-title {
        color: var(--lr-text);
        font-size: 14px;
        font-weight: 850;
        line-height: 1.4;
    }

    .customer-profile .lr-muted {
        color: var(--lr-muted);
    }

    /* Section headings */

    .customer-profile .lr-section-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 18px;
        padding-bottom: 13px;
        border-bottom: 1px solid var(--lr-border);
    }

    .customer-profile .lr-section-icon {
        display: flex;
        width: 31px;
        height: 31px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--lr-border);
        border-radius: 7px;
        background: var(--lr-icon-bg);
        color: var(--lr-navy);
    }

    .dark .customer-profile .lr-section-icon {
        color: #bfdbfe;
    }

    /* Detail fields */

    .customer-profile .lr-field {
        min-width: 0;
        padding: 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #f8fafc;
    }

    .dark .customer-profile .lr-field {
        border-color: #334155;
        background: #17243a;
    }

    .customer-profile .lr-field-label {
        color: var(--lr-muted);
        font-size: 10px;
        font-weight: 800;
        line-height: 1.4;
        letter-spacing: .055em;
        text-transform: uppercase;
    }

    .customer-profile .lr-field-value {
        margin-top: 5px;
        color: var(--lr-text);
        font-size: 13px;
        font-weight: 750;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .customer-profile .lr-field-normal {
        margin-top: 5px;
        color: var(--lr-text);
        font-size: 12px;
        font-weight: 500;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    /* Status badges */

    .customer-profile .lr-status {
        display: inline-flex;
        width: fit-content;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 6px 10px;
        border: 1px solid transparent;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 800;
        line-height: 1.3;
        white-space: nowrap;
    }

    .customer-profile .lr-status-approved {
        color: #166534;
        background: #f0fdf4;
        border-color: #bbf7d0;
    }

    .customer-profile .lr-status-rejected {
        color: #b91c1c;
        background: #fef2f2;
        border-color: #fecaca;
    }

    .customer-profile .lr-status-neutral {
        color: #475569;
        background: #f1f5f9;
        border-color: #cbd5e1;
    }

    .customer-profile .lr-status-pending {
        color: #92400e;
        background: #fffbeb;
        border-color: #fde68a;
    }

    .dark .customer-profile .lr-status-approved {
        background: #052e16;
        color: #86efac;
        border-color: #166534;
    }

    .dark .customer-profile .lr-status-rejected {
        background: #450a0a;
        color: #fca5a5;
        border-color: #991b1b;
    }

    .dark .customer-profile .lr-status-neutral {
        background: #334155;
        color: #cbd5e1;
        border-color: #475569;
    }

    .dark .customer-profile .lr-status-pending {
        background: #451a03;
        color: #fcd34d;
        border-color: #92400e;
    }

    /* Subpanels */

    .customer-profile .lr-subpanel {
        min-width: 0;
        padding: 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: var(--lr-soft);
    }

    .dark .customer-profile .lr-subpanel {
        border-color: #334155;
    }

    /* Buttons */

    .customer-profile .lr-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: var(--lr-muted);
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: color .15s ease;
    }

    .customer-profile .lr-back:hover {
        color: var(--lr-navy);
    }

    .dark .customer-profile .lr-back:hover {
        color: #93c5fd;
    }

    .customer-profile .lr-btn {
        display: inline-flex;
        min-height: 38px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 9px 13px;
        border: 1px solid var(--lr-border);
        border-radius: 6px;
        background: var(--lr-surface);
        color: var(--lr-text);
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
        white-space: nowrap;
        transition: background .15s ease, border-color .15s ease;
    }

    .customer-profile .lr-btn:hover {
        background: var(--lr-soft);
        border-color: #94a3b8;
    }

    .customer-profile .lr-btn-primary {
        background: var(--lr-navy);
        border-color: var(--lr-navy);
        color: #ffffff;
    }

    .customer-profile .lr-btn-primary:hover {
        background: var(--lr-navy-dark);
        border-color: var(--lr-navy-dark);
        color: #ffffff;
    }

    /* Alerts */

    .customer-profile .lr-alert {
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

    .dark .customer-profile .lr-alert {
        background: #052e16;
        border-color: #166534;
        color: #86efac;
    }

    /* Assignment rows */

    .customer-profile .lr-list-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 14px;
        padding: 11px 0;
        border-bottom: 1px solid var(--lr-border);
    }

    .customer-profile .lr-list-row:first-child {
        padding-top: 0;
    }

    .customer-profile .lr-list-row:last-child {
        padding-bottom: 0;
        border-bottom: 0;
    }

    /* Empty states */

    .customer-profile .lr-empty {
        padding: 27px 15px;
        border: 1px dashed var(--lr-border);
        border-radius: 7px;
        background: var(--lr-soft);
        text-align: center;
    }

    .customer-profile .lr-empty-icon {
        display: flex;
        width: 42px;
        height: 42px;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        border: 1px solid var(--lr-border);
        border-radius: 7px;
        background: var(--lr-surface);
        color: var(--lr-muted);
    }

    /* Business cards */

    .customer-profile .lr-business {
        padding: 16px;
        border: 1px solid var(--lr-border);
        border-radius: 8px;
        background: var(--lr-surface);
    }

    .customer-profile .lr-business-title {
        color: var(--lr-text);
        font-size: 13px;
        font-weight: 800;
    }

    .customer-profile .lr-business-meta {
        margin-top: 4px;
        color: var(--lr-muted);
        font-size: 11px;
    }

    /* Documents */

    .customer-profile .lr-document {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid var(--lr-border);
    }

    .customer-profile .lr-document:last-child {
        border-bottom: 0;
    }

    .customer-profile .lr-document-icon {
        display: flex;
        width: 35px;
        height: 35px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--lr-border);
        border-radius: 7px;
        background: var(--lr-soft);
        color: var(--lr-navy);
    }

    .dark .customer-profile .lr-document-icon {
        color: #bfdbfe;
    }

    .customer-profile .lr-highlight {
        color: var(--lr-navy);
    }

    .dark .customer-profile .lr-highlight {
        color: #93c5fd;
    }

    /* =========================================
       CUSTOMER SUMMARY LAYOUT
    ========================================= */

    .customer-profile .lr-summary-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(230px, 290px);
        align-items: start;
        gap: 22px;
    }

    .customer-profile .lr-summary-identity {
        display: flex;
        min-width: 0;
        align-items: center;
        gap: 16px;
    }

    .customer-profile .lr-summary-identity-content {
        display: flex;
        min-width: 0;
        flex: 1 1 auto;
        align-items: center;
        gap: 16px;
    }

    .customer-profile .lr-summary-mobile-edit {
        display: none;
    }

    .customer-profile .lr-summary-desktop-edit {
        display: flex;
    }

    .customer-profile .lr-summary-avatar {
        display: flex;
        width: 56px;
        height: 56px;
        flex: 0 0 56px;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--lr-border);
        border-radius: 8px;
        background: var(--lr-icon-bg);
        color: var(--lr-navy);
    }

    .dark .customer-profile .lr-summary-avatar {
        color: #bfdbfe;
    }

    .customer-profile .lr-summary-side {
        display: flex;
        min-width: 0;
        flex-direction: column;
        align-items: stretch;
        gap: 13px;
    }

    .customer-profile .lr-summary-edit-row {
        display: flex;
        justify-content: flex-end;
        width: 100%;
    }

    .customer-profile .lr-summary-meta {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
        width: 100%;
        padding-top: 12px;
        border-top: 1px solid var(--lr-border);
    }

    .customer-profile .lr-summary-meta-item {
        min-width: 0;
    }

    .customer-profile .lr-summary-meta-item .lr-field-value {
        overflow-wrap: anywhere;
    }

    /* =========================================
       FEEDBACK MODAL
    ========================================= */

    .customer-feedback-overlay[hidden] {
        display: none !important;
    }

    .customer-feedback-overlay {
        position: fixed;
        inset: 0;
        z-index: 100000;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(15, 23, 42, .66);
        backdrop-filter: blur(5px);
        -webkit-backdrop-filter: blur(5px);
        opacity: 0;
        visibility: hidden;
        transition: opacity .22s ease, visibility .22s ease;
    }

    .customer-feedback-overlay.is-open {
        opacity: 1;
        visibility: visible;
    }

    .customer-feedback-modal {
        position: relative;
        isolation: isolate;
        width: 100%;
        max-width: 430px;
        max-height: calc(100vh - 40px);
        overflow-y: auto;
        overscroll-behavior: contain;
        border: 1px solid #d6dfed;
        border-radius: 12px;
        background: #ffffff;
        color: #243653;
        box-shadow: 0 24px 70px rgba(15, 23, 42, .30);
        opacity: 0;
        transform: translateY(15px) scale(.96);
        transition: opacity .25s ease, transform .25s ease;
    }

    .customer-feedback-overlay.is-open .customer-feedback-modal {
        opacity: 1;
        transform: translateY(0) scale(1);
    }

    .customer-feedback-modal.success {
        border-color: #bbf7d0;
    }

    .customer-feedback-modal.error {
        border-color: #fecaca;
    }

    .customer-feedback-modal.warning {
        border-color: #fde68a;
    }

    .customer-feedback-modal.info {
        border-color: #bfdbfe;
    }

    .customer-feedback-header {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 20px 21px 16px;
        border-bottom: 1px solid #e5eaf2;
    }

    .customer-feedback-icon {
        position: relative;
        width: 44px;
        height: 44px;
        flex: 0 0 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
    }

    .customer-feedback-icon.success {
        background: #dcfce7;
        color: #15803d;
    }

    .customer-feedback-icon.error {
        background: #fee2e2;
        color: #b91c1c;
    }

    .customer-feedback-icon.warning {
        background: #fef3c7;
        color: #b45309;
    }

    .customer-feedback-icon.info {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .customer-feedback-heading {
        flex: 1;
        min-width: 0;
    }

    .customer-feedback-title {
        font-size: 15px;
        font-weight: 800;
        line-height: 1.5;
        color: #1e3a8a;
    }

    .customer-feedback-subtitle {
        margin-top: 3px;
        font-size: 11px;
        line-height: 1.6;
        color: #64748b;
    }

    .customer-feedback-body {
        position: relative;
        z-index: 2;
        padding: 17px 21px 20px;
        font-size: 12px;
        line-height: 1.65;
    }

    .customer-feedback-list {
        display: flex;
        flex-direction: column;
        gap: 9px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .customer-feedback-message {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        color: #334b70;
        overflow-wrap: anywhere;
    }

    .customer-feedback-message-icon {
        display: flex;
        width: 16px;
        height: 16px;
        flex: 0 0 16px;
        align-items: center;
        justify-content: center;
        margin-top: 3px;
    }

    .customer-feedback-message-icon.error {
        color: #dc2626;
    }

    .customer-feedback-message-icon.success {
        color: #15803d;
    }

    .customer-feedback-message-icon.warning {
        color: #b45309;
    }

    .customer-feedback-message-icon.info {
        color: #1d4ed8;
    }

    .customer-feedback-footer {
        position: relative;
        z-index: 2;
        display: flex;
        justify-content: center;
        padding: 14px 21px;
        border-top: 1px solid #e5eaf2;
        background: #f3f6fc;
    }

    .customer-feedback-button {
        min-width: 110px;
        height: 37px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0 18px;
        border: 1px solid #1e3a8a;
        border-radius: 8px;
        background: #1e3a8a;
        color: #ffffff;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
        transition: transform .15s ease, background .15s ease, border-color .15s ease;
    }

    .customer-feedback-button:hover {
        background: #172f70;
        border-color: #172f70;
        transform: translateY(-1px);
    }

    .customer-feedback-button:active {
        transform: translateY(0);
    }

    .customer-feedback-button:focus-visible {
        outline: 3px solid rgba(59, 130, 246, .45);
        outline-offset: 3px;
    }

    /* =========================================
       SUCCESS CELEBRATION
    ========================================= */

    .customer-feedback-celebration {
        position: absolute;
        inset: 0;
        z-index: 0;
        overflow: hidden;
        pointer-events: none;
    }

    .customer-feedback-success-glow {
        position: absolute;
        top: -90px;
        left: 50%;
        width: 260px;
        height: 230px;
        border-radius: 50%;
        background: radial-gradient(
            circle,
            rgba(134, 239, 172, .30) 0%,
            rgba(187, 247, 208, .16) 38%,
            transparent 72%
        );
        transform: translateX(-50%);
        animation: customerSuccessGlow 1.1s ease-out both;
    }

    .customer-feedback-success-ring {
        position: absolute;
        top: 21px;
        left: 21px;
        width: 44px;
        height: 44px;
        border: 2px solid rgba(34, 197, 94, .35);
        border-radius: 12px;
        animation: customerSuccessRing .9s ease-out both;
    }

    .customer-feedback-success-ring.ring-two {
        animation-delay: .16s;
    }

    .customer-feedback-confetti {
        position: absolute;
        top: 29px;
        left: 45px;
        width: 7px;
        height: 12px;
        border-radius: 2px;
        background: #22c55e;
        animation: customerConfettiBurst 1.15s cubic-bezier(.15, .7, .25, 1) both;
    }

    .customer-feedback-confetti:nth-child(3) {
        left: 80px;
        top: 18px;
        background: #60a5fa;
        animation-delay: .04s;
    }

    .customer-feedback-confetti:nth-child(4) {
        left: 125px;
        top: 33px;
        background: #facc15;
        animation-delay: .08s;
    }

    .customer-feedback-confetti:nth-child(5) {
        left: 170px;
        top: 17px;
        background: #34d399;
        animation-delay: .12s;
    }

    .customer-feedback-confetti:nth-child(6) {
        left: 215px;
        top: 30px;
        background: #93c5fd;
        animation-delay: .16s;
    }

    .customer-feedback-confetti:nth-child(7) {
        left: 260px;
        top: 18px;
        background: #fbbf24;
        animation-delay: .20s;
    }

    .customer-feedback-confetti:nth-child(8) {
        left: 305px;
        top: 34px;
        background: #4ade80;
        animation-delay: .24s;
    }

    .customer-feedback-confetti:nth-child(9) {
        left: 350px;
        top: 19px;
        background: #60a5fa;
        animation-delay: .28s;
    }

    /* Animated success icon */

    .customer-feedback-icon.success {
        animation: customerSuccessIcon .55s ease-out both;
    }

    .customer-feedback-icon.success svg {
        animation: customerSuccessCheck .65s cubic-bezier(.18, .89, .32, 1.28) .15s both;
    }

    @keyframes customerSuccessGlow {
        0% {
            opacity: 0;
            transform: translateX(-50%) scale(.5);
        }

        45% {
            opacity: 1;
        }

        100% {
            opacity: .65;
            transform: translateX(-50%) scale(1.25);
        }
    }

    @keyframes customerSuccessRing {
        0% {
            opacity: .8;
            transform: scale(.7);
        }

        100% {
            opacity: 0;
            transform: scale(2.2);
        }
    }

    @keyframes customerConfettiBurst {
        0% {
            opacity: 0;
            transform: translateY(0) rotate(0deg) scale(.5);
        }

        15% {
            opacity: 1;
        }

        75% {
            opacity: .9;
        }

        100% {
            opacity: 0;
            transform: translateY(75px) rotate(230deg) scale(.85);
        }
    }

    @keyframes customerSuccessCheck {
        0% {
            opacity: 0;
            transform: scale(.3) rotate(-25deg);
        }

        65% {
            opacity: 1;
            transform: scale(1.25) rotate(5deg);
        }

        100% {
            opacity: 1;
            transform: scale(1) rotate(0);
        }
    }

    @keyframes customerSuccessIcon {
        0% {
            opacity: 0;
            transform: scale(.6);
        }

        65% {
            opacity: 1;
            transform: scale(1.12);
        }

        100% {
            opacity: 1;
            transform: scale(1);
        }
    }

    /* =========================================
       DARK MODE
    ========================================= */

    .dark .customer-feedback-modal {
        background: #1b2940;
        color: #dbe5f4;
        border-color: #354761;
    }

    .dark .customer-feedback-modal.success {
        border-color: #166534;
    }

    .dark .customer-feedback-modal.error {
        border-color: #991b1b;
    }

    .dark .customer-feedback-modal.warning {
        border-color: #92400e;
    }

    .dark .customer-feedback-modal.info {
        border-color: #1e40af;
    }

    .dark .customer-feedback-header,
    .dark .customer-feedback-footer {
        border-color: #354761;
    }

    .dark .customer-feedback-footer {
        background: #17263c;
    }

    .dark .customer-feedback-title {
        color: #bfdbfe;
    }

    .dark .customer-feedback-subtitle {
        color: #94a3b8;
    }

    .dark .customer-feedback-message {
        color: #d0dced;
    }

    .dark .customer-feedback-icon.success {
        background: #052e16;
        color: #86efac;
    }

    .dark .customer-feedback-icon.error {
        background: #450a0a;
        color: #fca5a5;
    }

    .dark .customer-feedback-icon.warning {
        background: #451a03;
        color: #fcd34d;
    }

    .dark .customer-feedback-icon.info {
        background: #172554;
        color: #93c5fd;
    }

    .dark .customer-feedback-message-icon.error {
        color: #fca5a5;
    }

    .dark .customer-feedback-message-icon.success {
        color: #86efac;
    }

    .dark .customer-feedback-message-icon.warning {
        color: #fcd34d;
    }

    .dark .customer-feedback-message-icon.info {
        color: #93c5fd;
    }

    .dark .customer-feedback-success-glow {
        background: radial-gradient(
            circle,
            rgba(34, 197, 94, .20) 0%,
            rgba(22, 101, 52, .12) 38%,
            transparent 72%
        );
    }

    /* =========================================
       RESPONSIVE
    ========================================= */

    @media (max-width: 768px) {
        .customer-profile .lr-section {
            padding: 15px;
        }

        .customer-profile .lr-summary-layout {
            grid-template-columns: minmax(0, 1fr) minmax(215px, 250px);
            gap: 16px;
        }
    }

    @media (max-width: 640px) {
        .customer-profile .lr-summary-layout {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .customer-profile .lr-summary-identity {
            display: flex;
            width: 100%;
            min-width: 0;
            align-items: center;
            gap: 10px;
        }

        .customer-profile .lr-summary-identity-content {
            flex: 1 1 auto;
            min-width: 0;
            align-items: center;
            gap: 10px;
        }

        .customer-profile .lr-summary-avatar {
            width: 43px;
            height: 43px;
            flex-basis: 43px;
        }

        .customer-profile .lr-summary-mobile-edit {
            display: flex;
            flex: 0 0 auto;
            margin-left: auto;
            align-items: center;
            justify-content: flex-end;
        }

        .customer-profile .lr-summary-mobile-edit .lr-btn {
            min-height: 35px;
            padding: 8px 10px;
            font-size: 10px;
        }

        .customer-profile .lr-summary-desktop-edit {
            display: none;
        }

        .customer-profile .lr-summary-side {
            width: 100%;
            gap: 10px;
        }

        .customer-profile .lr-summary-meta {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            padding-top: 11px;
        }

        .customer-profile .lr-heading {
            font-size: 20px;
        }

        .customer-profile .lr-section-heading {
            margin-bottom: 15px;
        }

        .customer-profile .lr-list-row {
            gap: 10px;
        }

        .customer-feedback-overlay {
            padding: 14px;
        }

        .customer-feedback-modal {
            max-height: calc(100vh - 28px);
        }

        .customer-feedback-header {
            padding: 16px;
        }

        .customer-feedback-body {
            padding: 15px 16px 17px;
        }

        .customer-feedback-footer {
            padding: 12px 16px;
        }
    }

    @media (max-width: 380px) {
        .customer-profile .lr-summary-identity {
            gap: 8px;
        }

        .customer-profile .lr-summary-identity-content {
            gap: 8px;
        }

        .customer-profile .lr-summary-avatar {
            width: 38px;
            height: 38px;
            flex-basis: 38px;
        }

        .customer-profile .lr-summary-mobile-edit .lr-btn {
            min-height: 33px;
            padding: 7px 8px;
            font-size: 9px;
        }

        .customer-profile .lr-summary-meta {
            gap: 8px;
        }

        .customer-profile .lr-summary-meta-item .lr-field-value {
            font-size: 12px;
        }

        .customer-feedback-icon {
            width: 39px;
            height: 39px;
            flex-basis: 39px;
        }
    }

    /* =========================================
       ACCESSIBILITY: REDUCED MOTION
    ========================================= */

    @media (prefers-reduced-motion: reduce) {
        .customer-feedback-overlay,
        .customer-feedback-modal,
        .customer-feedback-success-glow,
        .customer-feedback-success-ring,
        .customer-feedback-confetti,
        .customer-feedback-icon.success,
        .customer-feedback-icon.success svg,
        .customer-feedback-button {
            animation: none !important;
            transition: none !important;
        }

        .customer-feedback-overlay {
            opacity: 1;
        }

        .customer-feedback-modal {
            opacity: 1;
            transform: none;
        }

        .customer-feedback-icon.success,
        .customer-feedback-icon.success svg {
            opacity: 1;
            transform: none;
        }
    }
</style>

<div class="customer-profile mx-auto max-w-7xl space-y-5">

    {{-- CUSTOMER SUMMARY --}}
    <section class="lr-card lr-section">
        <div class="lr-summary-layout">

            {{-- Customer identity and status --}}
            <div class="lr-summary-identity">
                <div class="lr-summary-identity-content">
                    <div class="lr-summary-avatar">
                        <i data-lucide="user-round" class="h-7 w-7"></i>
                    </div>

                    <div class="min-w-0">
                        <h2 class="text-lg font-extrabold leading-tight" style="color:var(--lr-text)">
                            {{ $customerName ?: 'Unnamed customer' }}
                        </h2>

                        <p class="lr-muted mt-1 text-xs font-semibold">
                            {{ $customer->customer_number ?? 'No customer number' }}
                        </p>

                        <div class="mt-3 flex flex-wrap items-center gap-2">
                            @if($isBlacklisted)
                                <span class="lr-status lr-status-rejected">
                                    <i data-lucide="shield-alert" class="h-3.5 w-3.5"></i>
                                    Blacklisted
                                </span>
                            @elseif($isActive)
                                <span class="lr-status lr-status-approved">
                                    <i data-lucide="check-circle" class="h-3.5 w-3.5"></i>
                                    Active
                                </span>
                            @else
                                <span class="lr-status lr-status-neutral">
                                    <i data-lucide="minus-circle" class="h-3.5 w-3.5"></i>
                                    Inactive
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                @can('edit customers')
                    <div class="lr-summary-mobile-edit">
                        <a href="{{ route('customers.edit', $customer) }}"
                           class="lr-btn lr-btn-primary">
                            <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                            Edit
                        </a>
                    </div>
                @endcan
            </div>

            {{-- Desktop edit button and registration details --}}
            <div class="lr-summary-side">
                @can('edit customers')
                    <div class="lr-summary-edit-row lr-summary-desktop-edit">
                        <a href="{{ route('customers.edit', $customer) }}"
                           class="lr-btn lr-btn-primary">
                            <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                            Edit customer
                        </a>
                    </div>
                @endcan

                <div class="lr-summary-meta">
                    <div class="lr-summary-meta-item">
                        <p class="lr-field-label">Registered on</p>
                        <p class="lr-field-value">
                            {{ $customer->created_at?->format('d M Y') ?? '—' }}
                        </p>
                    </div>

                    <div class="lr-summary-meta-item">
                        <p class="lr-field-label">Branch</p>
                        <p class="lr-field-value">
                            {{ $customer->branch?->name ?? 'Not assigned' }}
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- PERSONAL AND CONTACT INFORMATION --}}
    <div class="grid grid-cols-1 items-start gap-5 lg:grid-cols-3">

        {{-- PERSONAL INFORMATION --}}
        <section class="lr-card lr-section lg:col-span-2">
            <div class="lr-section-heading">
                <div class="lr-section-icon">
                    <i data-lucide="user-round" class="h-4 w-4"></i>
                </div>

                <div>
                    <h2 class="lr-section-title">Personal information</h2>
                    <p class="lr-muted mt-1 text-[11px]">
                        Personal identification details
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                @foreach([
                    'First name' => $customer->first_name,
                    'Middle name' => $customer->middle_name,
                    'Last name' => $customer->last_name,
                    'Gender' => $customer->gender ? ucfirst($customer->gender) : null,
                    'Date of birth' => $customer->date_of_birth?->format('d M Y'),
                    'Marital status' => $customer->marital_status ? ucfirst($customer->marital_status) : null,
                    'National ID' => $customer->national_id,
                    'Identification type' => $customer->national_id_type,
                    'Passport number' => $customer->passport_number,
                    'KRA PIN' => $customer->kra_pin,
                ] as $label => $value)
                    <div class="lr-field">
                        <p class="lr-field-label">{{ $label }}</p>
                        <p class="lr-field-value">
                            {{ filled($value) ? $value : '—' }}
                        </p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- CONTACT INFORMATION --}}
        <section class="lr-card lr-section">
            <div class="lr-section-heading">
                <div class="lr-section-icon">
                    <i data-lucide="contact" class="h-4 w-4"></i>
                </div>

                <div>
                    <h2 class="lr-section-title">Contact information</h2>
                    <p class="lr-muted mt-1 text-[11px]">
                        Contact and residential details
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-3">
                @foreach([
                    'Primary phone' => $customer->phone,
                    'Alternative phone' => $customer->alternative_phone,
                    'Email' => $customer->email,
                    'County' => $customer->county,
                    'Sub-county' => $customer->sub_county,
                    'Ward' => $customer->ward,
                    'Village' => $customer->village,
                    'Estate' => $customer->estate,
                    'Postal address' => $customer->postal_address,
                    'Physical address' => $customer->physical_address,
                ] as $label => $value)
                    <div class="lr-field">
                        <p class="lr-field-label">{{ $label }}</p>
                        <p class="lr-field-value">
                            {{ filled($value) ? $value : '—' }}
                        </p>
                    </div>
                @endforeach
            </div>
        </section>

    </div>

    {{-- EMPLOYMENT INFORMATION --}}
    <section class="lr-card lr-section">
        <div class="lr-section-heading">
            <div class="lr-section-icon">
                <i data-lucide="briefcase-business" class="h-4 w-4"></i>
            </div>

            <div>
                <h2 class="lr-section-title">Employment information</h2>
                <p class="lr-muted mt-1 text-[11px]">
                    Current employment and income profile
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @foreach([
                'Employment status' => $customer->employment_status,
                'Occupation' => $customer->occupation,
                'Employer' => $customer->employer_name,
                'Monthly income' => $customer->monthly_income !== null ? 'KES ' . number_format((float) $customer->monthly_income, 2) : null,
                'Monthly expenses' => $customer->monthly_expenses !== null ? 'KES ' . number_format((float) $customer->monthly_expenses, 2) : null,
                'Work address' => $customer->work_address,
            ] as $label => $value)
                <div class="lr-field">
                    <p class="lr-field-label">{{ $label }}</p>
                    <p class="lr-field-value">
                        {{ filled($value) ? $value : '—' }}
                    </p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- BUSINESS PORTFOLIO --}}
    <section class="lr-card lr-section">
        <div class="lr-section-heading">
            <div class="lr-section-icon">
                <i data-lucide="store" class="h-4 w-4"></i>
            </div>

            <div class="min-w-0">
                <h2 class="lr-section-title">Business portfolio</h2>
                <p class="lr-muted mt-1 text-[11px]">
                    {{ $businesses->count() }} registered business(es)
                </p>
            </div>

            <span class="lr-status lr-status-neutral ml-auto">
                {{ $businesses->count() }} businesses
            </span>
        </div>

        @forelse($businesses as $business)
            <div class="lr-business mb-4 last:mb-0 space-y-5">

                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                    <div class="min-w-0">
                        <h3 class="lr-business-title">
                            {{ $business->business_name }}
                        </h3>

                        <p class="lr-business-meta">
                            {{ $business->business_category ?: 'Business' }}

                            @if($business->business_type)
                                · {{ ucfirst($business->business_type) }}
                            @endif
                        </p>
                    </div>

                    @if($business->is_active)
                        <span class="lr-status lr-status-approved">Active business</span>
                    @else
                        <span class="lr-status lr-status-neutral">Inactive business</span>
                    @endif
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach([
                        'Registration number' => $business->registration_number,
                        'Ownership' => $business->ownership_type,
                        'Owner position' => $business->owner_position,
                        'Number of owners' => $business->number_of_owners,
                        'Established' => $business->established_date?->format('d M Y'),
                        'Business phone' => $business->business_phone,
                        'Business email' => $business->business_email,
                        'Premises' => $business->premises_type,
                        'Monthly sales' => $business->monthly_sales !== null ? 'KES ' . number_format((float) $business->monthly_sales, 2) : null,
                        'Monthly expenses' => $business->monthly_expenses !== null ? 'KES ' . number_format((float) $business->monthly_expenses, 2) : null,
                        'Monthly profit' => $business->monthly_profit !== null ? 'KES ' . number_format((float) $business->monthly_profit, 2) : null,
                        'Monthly rent' => $business->monthly_rent !== null ? 'KES ' . number_format((float) $business->monthly_rent, 2) : null,
                        'Employees' => $business->number_of_employees,
                        'Permanent employees' => $business->permanent_employees,
                        'Casual employees' => $business->casual_employees,
                        'Business permit' => $business->business_permit_number,
                        'Permit expiry' => $business->permit_expiry_date?->format('d M Y'),
                        'County' => $business->county,
                        'Sub-county' => $business->sub_county,
                        'Ward' => $business->ward,
                        'Village' => $business->village,
                        'Estate' => $business->estate,
                    ] as $label => $value)
                        <div class="lr-field">
                            <p class="lr-field-label">{{ $label }}</p>
                            <p class="lr-field-value">
                                {{ filled($value) ? $value : '—' }}
                            </p>
                        </div>
                    @endforeach
                </div>

                @if($business->physical_address)
                    <div class="lr-field">
                        <p class="lr-field-label">Business address</p>
                        <p class="lr-field-value">
                            {{ $business->physical_address }}
                        </p>
                    </div>
                @endif

                @if($business->nature_of_business)
                    <div class="lr-field">
                        <p class="lr-field-label">Nature of business</p>
                        <p class="lr-field-value">
                            {{ $business->nature_of_business }}
                        </p>
                    </div>
                @endif

                @if($business->products_services)
                    <div class="lr-field">
                        <p class="lr-field-label">Products and services</p>
                        <p class="lr-field-value">
                            {{ $business->products_services }}
                        </p>
                    </div>
                @endif

                @if($business->business_description)
                    <div class="lr-field">
                        <p class="lr-field-label">Business description</p>
                        <p class="lr-field-value">
                            {{ $business->business_description }}
                        </p>
                    </div>
                @endif

            </div>
        @empty
            <div class="lr-empty">
                <div class="lr-empty-icon">
                    <i data-lucide="store" class="h-5 w-5"></i>
                </div>

                <p class="mt-3 text-xs font-extrabold" style="color:var(--lr-text)">
                    No business information
                </p>

                <p class="lr-muted mt-1 text-[11px]">
                    No businesses have been registered for this customer.
                </p>
            </div>
        @endforelse
    </section>

    {{-- NEXT OF KIN AND CUSTOMER ASSIGNMENT --}}
    <div class="grid grid-cols-1 items-start gap-5 lg:grid-cols-2">

        {{-- NEXT OF KIN --}}
        <section class="lr-card lr-section">
            <div class="lr-section-heading">
                <div class="lr-section-icon">
                    <i data-lucide="users" class="h-4 w-4"></i>
                </div>

                <div>
                    <h2 class="lr-section-title">Next of kin</h2>
                    <p class="lr-muted mt-1 text-[11px]">
                        Emergency contact information
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                @foreach([
                    'Full name' => $customer->next_of_kin_name,
                    'Relationship' => $customer->next_of_kin_relationship,
                    'Phone' => $customer->next_of_kin_phone,
                    'National ID' => $customer->next_of_kin_id_number,
                    'Address' => $customer->next_of_kin_address,
                ] as $label => $value)
                    <div class="lr-field">
                        <p class="lr-field-label">{{ $label }}</p>
                        <p class="lr-field-value">
                            {{ filled($value) ? $value : '—' }}
                        </p>
                    </div>
                @endforeach
            </div>

            @if($nextOfKinRecords->isNotEmpty())
                <div class="mt-5 border-t pt-4" style="border-color:var(--lr-border)">
                    <h3 class="mb-3 text-xs font-extrabold" style="color:var(--lr-text)">
                        Additional next of kin
                    </h3>

                    <div class="space-y-3">
                        @foreach($nextOfKinRecords as $kin)
                            <div class="lr-subpanel">
                                <p class="text-xs font-extrabold" style="color:var(--lr-text)">
                                    {{ $kin->full_name }}
                                </p>

                                <p class="lr-muted mt-1 text-[11px]">
                                    {{ $kin->relationship ?: 'Relationship not specified' }}
                                    · {{ $kin->phone ?: 'No phone recorded' }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>

        {{-- CUSTOMER ASSIGNMENT --}}
        <section class="lr-card lr-section">
            <div class="lr-section-heading">
                <div class="lr-section-icon">
                    <i data-lucide="building-2" class="h-4 w-4"></i>
                </div>

                <div>
                    <h2 class="lr-section-title">Customer assignment</h2>
                    <p class="lr-muted mt-1 text-[11px]">
                        Registration and ownership details
                    </p>
                </div>
            </div>

            <div>
                @foreach([
                    'Customer number' => $customer->customer_number,
                    'Branch' => $customer->branch?->name,
                    'Loan officer' => $customer->loanOfficer?->name,
                    'Registered by' => $customer->createdBy?->name,
                    'Registration date' => $customer->created_at?->format('d M Y H:i'),
                ] as $label => $value)
                    <div class="lr-list-row">
                        <span class="lr-muted text-[11px]">{{ $label }}</span>

                        <span class="text-right text-xs font-bold"
                              style="color:var(--lr-text)">
                            {{ filled($value) ? $value : '—' }}
                        </span>
                    </div>
                @endforeach
            </div>
        </section>

    </div>

    {{-- GUARANTORS --}}
    <section class="lr-card lr-section">
        <div class="lr-section-heading">
            <div class="lr-section-icon">
                <i data-lucide="handshake" class="h-4 w-4"></i>
            </div>

            <div>
                <h2 class="lr-section-title">Guarantors</h2>
                <p class="lr-muted mt-1 text-[11px]">
                    Customer guarantee relationships
                </p>
            </div>

            <span class="lr-status lr-status-neutral ml-auto">
                {{ $guarantors->count() }} records
            </span>
        </div>

        @forelse($guarantors as $guarantor)
            <div class="flex flex-col justify-between gap-3 border-b py-3 last:border-0 sm:flex-row sm:items-center"
                 style="border-color:var(--lr-border)">

                <div class="min-w-0">
                    <p class="text-xs font-extrabold" style="color:var(--lr-text)">
                        {{ $guarantor->full_name }}
                    </p>

                    <p class="lr-muted mt-1 text-[11px]">
                        {{ $guarantor->relationship ?: 'Relationship not specified' }}
                        · {{ $guarantor->phone ?: 'No phone recorded' }}
                    </p>

                    @if($guarantor->registeredGuarantor)
                        <p class="lr-highlight mt-1 text-[10px] font-semibold">
                            Registered customer:
                            {{ $guarantor->registeredGuarantor->customer_number }}
                        </p>
                    @endif
                </div>

                <span class="lr-status lr-status-neutral">
                    {{ ucfirst($guarantor->status ?? 'Unknown') }}
                </span>
            </div>
        @empty
            <div class="lr-empty">
                <div class="lr-empty-icon">
                    <i data-lucide="handshake" class="h-5 w-5"></i>
                </div>

                <p class="mt-3 text-xs font-extrabold" style="color:var(--lr-text)">
                    No guarantors recorded
                </p>

                <p class="lr-muted mt-1 text-[11px]">
                    No guarantor information is available for this customer.
                </p>
            </div>
        @endforelse
    </section>

    {{-- CUSTOMER DOCUMENTS --}}
    <section class="lr-card lr-section">
        <div class="lr-section-heading">
            <div class="lr-section-icon">
                <i data-lucide="folder-open" class="h-4 w-4"></i>
            </div>

            <div>
                <h2 class="lr-section-title">Customer documents</h2>
                <p class="lr-muted mt-1 text-[11px]">
                    Uploaded customer records
                </p>
            </div>

            <span class="lr-status lr-status-neutral ml-auto">
                {{ $documents->count() }} documents
            </span>
        </div>

        @forelse($documents as $document)
            <div class="lr-document">
                <div class="flex min-w-0 items-center gap-3">
                    <div class="lr-document-icon">
                        <i data-lucide="file-text" class="h-4 w-4"></i>
                    </div>

                    <div class="min-w-0">
                        <p class="truncate text-xs font-extrabold" style="color:var(--lr-text)">
                            {{ $document->document_name }}
                        </p>

                        <p class="lr-muted mt-1 text-[10px]">
                            {{ ucfirst(str_replace('_', ' ', $document->document_type ?? 'Document')) }}
                        </p>
                    </div>
                </div>

                <span class="lr-muted shrink-0 text-[10px]">
                    {{ $document->created_at?->format('d M Y') ?? '—' }}
                </span>
            </div>
        @empty
            <div class="lr-empty">
                <div class="lr-empty-icon">
                    <i data-lucide="file-x" class="h-5 w-5"></i>
                </div>

                <p class="mt-3 text-xs font-extrabold" style="color:var(--lr-text)">
                    No customer documents
                </p>

                <p class="lr-muted mt-1 text-[11px]">
                    No documents have been uploaded.
                </p>
            </div>
        @endforelse
    </section>

</div>

{{-- =========================================
     FEEDBACK MODAL
     SUCCESS / ERROR / WARNING / INFO
========================================= --}}

@if($customerShowFeedback)

    <div id="customer-feedback-overlay"
         class="customer-feedback-overlay"
         hidden
         role="presentation">

        <section id="customer-feedback-modal"
                 class="customer-feedback-modal {{ $customerFeedbackType }}"
                 role="dialog"
                 aria-modal="true"
                 aria-labelledby="customer-feedback-title"
                 aria-describedby="customer-feedback-description"
                 tabindex="-1">

            {{-- SUCCESS CELEBRATION --}}
            @if($customerFeedbackType === 'success')
                <div class="customer-feedback-celebration" aria-hidden="true">

                    <div class="customer-feedback-success-glow"></div>

                    <div class="customer-feedback-success-ring"></div>
                    <div class="customer-feedback-success-ring ring-two"></div>

                    <span class="customer-feedback-confetti"></span>
                    <span class="customer-feedback-confetti"></span>
                    <span class="customer-feedback-confetti"></span>
                    <span class="customer-feedback-confetti"></span>
                    <span class="customer-feedback-confetti"></span>
                    <span class="customer-feedback-confetti"></span>
                    <span class="customer-feedback-confetti"></span>
                    <span class="customer-feedback-confetti"></span>

                </div>
            @endif

            <div class="customer-feedback-header">

                <div class="customer-feedback-icon {{ $customerFeedbackType }}"
                     aria-hidden="true">

                    @if($customerFeedbackType === 'success')

                        {{-- Animated green check --}}
                        <svg viewBox="0 0 24 24"
                             width="23"
                             height="23"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2.7"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="M5 12.5 9.5 17 19 7"></path>
                        </svg>

                    @elseif($customerFeedbackType === 'error')

                        {{-- Red alert circle --}}
                        <svg viewBox="0 0 24 24"
                             width="23"
                             height="23"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="M12 8v4"></path>
                            <path d="M12 16h.01"></path>
                        </svg>

                    @elseif($customerFeedbackType === 'warning')

                        <svg viewBox="0 0 24 24"
                             width="23"
                             height="23"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="M10.3 3.9 2.7 17a2 2 0 0 0 1.7 3h15.2a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"></path>
                            <path d="M12 9v4"></path>
                            <path d="M12 17h.01"></path>
                        </svg>

                    @else

                        <svg viewBox="0 0 24 24"
                             width="23"
                             height="23"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="M12 11v5"></path>
                            <path d="M12 8h.01"></path>
                        </svg>

                    @endif

                </div>

                <div class="customer-feedback-heading">
                    <h2 id="customer-feedback-title"
                        class="customer-feedback-title">
                        {{ $customerFeedbackTitle }}
                    </h2>

                    <p class="customer-feedback-subtitle">
                        {{ $customerFeedbackSubtitle }}
                    </p>
                </div>

            </div>

            <div class="customer-feedback-body"
                 id="customer-feedback-description">

                <ul class="customer-feedback-list">

                    @foreach($customerFeedbackMessages as $feedbackMessage)

                        <li class="customer-feedback-message">

                            <span class="customer-feedback-message-icon {{ $customerFeedbackType }}"
                                  aria-hidden="true">

                                @if($customerFeedbackType === 'success')

                                    <svg viewBox="0 0 24 24"
                                         width="15"
                                         height="15"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2.5"
                                         stroke-linecap="round"
                                         stroke-linejoin="round">
                                        <path d="m5 12 4 4L19 6"></path>
                                    </svg>

                                @elseif($customerFeedbackType === 'error')

                                    <svg viewBox="0 0 24 24"
                                         width="15"
                                         height="15"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2.5"
                                         stroke-linecap="round"
                                         stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="9"></circle>
                                        <path d="M12 8v4"></path>
                                        <path d="M12 16h.01"></path>
                                    </svg>

                                @elseif($customerFeedbackType === 'warning')

                                    <svg viewBox="0 0 24 24"
                                         width="15"
                                         height="15"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2.5"
                                         stroke-linecap="round"
                                         stroke-linejoin="round">
                                        <path d="M10.3 3.9 2.7 17a2 2 0 0 0 1.7 3h15.2a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"></path>
                                        <path d="M12 9v4"></path>
                                        <path d="M12 17h.01"></path>
                                    </svg>

                                @else

                                    <svg viewBox="0 0 24 24"
                                         width="15"
                                         height="15"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2.5"
                                         stroke-linecap="round"
                                         stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="9"></circle>
                                        <path d="M12 11v5"></path>
                                        <path d="M12 8h.01"></path>
                                    </svg>

                                @endif

                            </span>

                            <span>{{ $feedbackMessage }}</span>

                        </li>

                    @endforeach

                </ul>

            </div>

            {{-- Single centered button --}}
            <div class="customer-feedback-footer">

                <button type="button"
                        id="customer-feedback-okay"
                        class="customer-feedback-button">

                    Okay

                </button>

            </div>

        </section>

    </div>

@endif

<script>
(function () {
    'use strict';

    function initializeCustomerFeedbackModal() {
        const overlay = document.getElementById('customer-feedback-overlay');

        if (!overlay || overlay.dataset.initialized === 'true') {
            return;
        }

        overlay.dataset.initialized = 'true';

        const modal = document.getElementById('customer-feedback-modal');
        const okayButton = document.getElementById('customer-feedback-okay');

        if (!modal || !okayButton) {
            return;
        }

        let previouslyFocusedElement = null;
        let previousBodyOverflow = '';
        let isOpen = false;
        let closeTimer = null;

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
                .filter(element => {
                    return !element.hasAttribute('hidden')
                        && element.getAttribute('aria-hidden') !== 'true'
                        && (
                            element.offsetWidth > 0
                            || element.offsetHeight > 0
                            || element === document.activeElement
                        );
                });
        }

        function openModal() {
            if (isOpen) {
                return;
            }

            isOpen = true;

            previouslyFocusedElement = document.activeElement;
            previousBodyOverflow = document.body.style.overflow;

            document.body.style.overflow = 'hidden';

            overlay.hidden = false;

            /*
             * Force initial layout so the open animation is applied.
             */
            overlay.getBoundingClientRect();

            requestAnimationFrame(() => {
                if (!isOpen) {
                    return;
                }

                overlay.classList.add('is-open');

                okayButton.focus({
                    preventScroll: true
                });
            });
        }

        function closeModal() {
            if (!isOpen) {
                return;
            }

            isOpen = false;

            overlay.classList.remove('is-open');

            document.body.style.overflow = previousBodyOverflow;

            /*
             * Allow the fade-out transition to complete before hiding.
             */
            const reducedMotion = window.matchMedia(
                '(prefers-reduced-motion: reduce)'
            ).matches;

            if (closeTimer) {
                clearTimeout(closeTimer);
            }

            if (reducedMotion) {
                overlay.hidden = true;
            } else {
                closeTimer = setTimeout(() => {
                    if (!isOpen) {
                        overlay.hidden = true;
                    }
                }, 260);
            }

            /*
             * Restore keyboard focus to the element that opened
             * the modal, if that element is still on the page.
             */
            if (
                previouslyFocusedElement
                && typeof previouslyFocusedElement.focus === 'function'
                && document.contains(previouslyFocusedElement)
            ) {
                previouslyFocusedElement.focus({
                    preventScroll: true
                });
            }

            previouslyFocusedElement = null;
        }

        okayButton.addEventListener('click', closeModal);

        /*
         * Escape closes the modal.
         */
        document.addEventListener('keydown', function (event) {
            if (!isOpen) {
                return;
            }

            if (event.key === 'Escape') {
                event.preventDefault();
                closeModal();
                return;
            }

            /*
             * Keep keyboard focus inside the dialog.
             */
            if (event.key === 'Tab') {
                const focusableElements = getFocusableElements();

                if (focusableElements.length === 0) {
                    event.preventDefault();
                    modal.focus();
                    return;
                }

                const firstElement = focusableElements[0];
                const lastElement = focusableElements[focusableElements.length - 1];

                if (event.shiftKey) {
                    if (
                        document.activeElement === firstElement
                        || document.activeElement === modal
                    ) {
                        event.preventDefault();
                        lastElement.focus();
                    }
                } else {
                    if (
                        document.activeElement === lastElement
                        || document.activeElement === modal
                    ) {
                        event.preventDefault();
                        firstElement.focus();
                    }
                }
            }
        });

        /*
         * Prevent focus from moving outside the open modal.
         */
        document.addEventListener('focusin', function (event) {
            if (!isOpen || modal.contains(event.target)) {
                return;
            }

            okayButton.focus({
                preventScroll: true
            });
        });

        /*
         * Open automatically when the page has a flash message.
         */
        openModal();
    }

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            initializeCustomerFeedbackModal,
            { once: true }
        );
    } else {
        initializeCustomerFeedbackModal();
    }
})();
</script>

@endsection
