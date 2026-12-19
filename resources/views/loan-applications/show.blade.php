
@extends('layouts.app')

@section('title', 'Loan Application Details')

@section('content')
@php
    $canSubmit = in_array($application->status, ['draft', 'returned'], true);

    $statusLabels = [
        'draft' => 'Draft',
        'returned' => 'Returned for Correction',
        'pending_branch_approval' => 'Pending Branch Manager',
        'pending_regional_approval' => 'Pending Regional Manager',
        'pending_super_admin_approval' => 'Pending Super Admin',
        'approved' => 'Fully Approved',
        'rejected' => 'Rejected',
        'disbursed' => 'Disbursed',
    ];

    $status = $statusLabels[$application->status]
        ?? ucfirst(str_replace('_', ' ', $application->status));

    $statusClasses = [
        'draft' => 'las-status-draft',
        'returned' => 'las-status-returned',
        'pending_branch_approval' => 'las-status-pending',
        'pending_regional_approval' => 'las-status-pending',
        'pending_super_admin_approval' => 'las-status-pending',
        'approved' => 'las-status-approved',
        'rejected' => 'las-status-rejected',
        'disbursed' => 'las-status-disbursed',
    ];

    $statusClass = $statusClasses[$application->status] ?? 'las-status-default';

    $money = fn ($value) => 'KES ' . number_format((float) ($value ?? 0), 2);

    /*
    |--------------------------------------------------------------------------
    | Notification modal data
    |--------------------------------------------------------------------------
    | Priority:
    | 1. Validation errors
    | 2. Error / danger message
    | 3. Success message
    | 4. Warning message
    | 5. Information message
    | 6. Status message
    |--------------------------------------------------------------------------
    */

    $lasModalMessages = [];
    $lasModalType = 'info';
    $lasModalTitle = 'Notification';
    $lasModalIcon = 'info';
    $lasModalSubtitle = 'Loan Application Details';

    if ($errors->any()) {
        foreach ($errors->all() as $error) {
            $lasModalMessages[] = [
                'type' => 'error',
                'message' => (string) $error,
            ];
        }

        $lasModalType = 'error';
        $lasModalTitle = 'Please review the following errors';
        $lasModalIcon = 'alert-circle';
        $lasModalSubtitle = 'Some information needs your attention.';
    } elseif (session('error') || session('danger')) {
        $lasModalMessages[] = [
            'type' => 'error',
            'message' => (string) (session('error') ?: session('danger')),
        ];

        $lasModalType = 'error';
        $lasModalTitle = 'Action could not be completed';
        $lasModalIcon = 'alert-circle';
        $lasModalSubtitle = 'Please review the message below.';
    } elseif (session('success')) {
        $lasModalMessages[] = [
            'type' => 'success',
            'message' => (string) session('success'),
        ];

        $lasModalType = 'success';
        $lasModalTitle = 'Action completed successfully';
        $lasModalIcon = 'check-circle';
        $lasModalSubtitle = 'Your request has been completed.';
    } elseif (session('warning')) {
        $lasModalMessages[] = [
            'type' => 'warning',
            'message' => (string) session('warning'),
        ];

        $lasModalType = 'warning';
        $lasModalTitle = 'Please review this message';
        $lasModalIcon = 'alert-triangle';
        $lasModalSubtitle = 'There is something you should be aware of.';
    } elseif (session('info')) {
        $lasModalMessages[] = [
            'type' => 'info',
            'message' => (string) session('info'),
        ];

        $lasModalType = 'info';
        $lasModalTitle = 'Information';
        $lasModalIcon = 'info';
        $lasModalSubtitle = 'Please review the information below.';
    } elseif (session('status')) {
        $lasModalMessages[] = [
            'type' => 'info',
            'message' => (string) session('status'),
        ];

        $lasModalType = 'info';
        $lasModalTitle = 'Request status';
        $lasModalIcon = 'info';
        $lasModalSubtitle = 'Loan Application Details';
    }

    $lasModalOpen = count($lasModalMessages) > 0;
@endphp

<style>
    .loan-application-show {
        --las-primary: #1e3a8a;
        --las-primary-hover: #172f70;
        --las-text: #243653;
        --las-muted: #526987;
        --las-border: #d6dfed;
        --las-header: #e4eaf6;
        --las-surface: #f3f6fc;
        --las-card: #ffffff;
        --las-input-bg: #ffffff;
        --las-input-text: #243653;
        --las-focus: #1e3a8a;

        color: var(--las-text);
    }

    .loan-application-show,
    .loan-application-show * {
        box-sizing: border-box;
    }

    .loan-application-show .las-card {
        min-width: 0;
        border: 1px solid var(--las-border);
        border-radius: 8px;
        background: var(--las-card);
        box-shadow: none !important;
    }

    .loan-application-show .las-section-heading {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 17px;
        color: var(--las-text);
        font-size: 14px;
        font-weight: 800;
    }

    .loan-application-show .las-heading-icon {
        display: inline-flex;
        width: 32px;
        height: 32px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--las-border);
        border-radius: 7px;
        background: var(--las-header);
        color: var(--las-primary);
    }

    .loan-application-show .las-label {
        color: var(--las-muted);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .045em;
        text-transform: uppercase;
    }

    .loan-application-show .las-value {
        margin-top: 5px;
        overflow-wrap: anywhere;
        color: var(--las-text);
        font-size: 13px;
        font-weight: 750;
    }

    .loan-application-show .las-detail {
        min-width: 0;
        border: 1px solid var(--las-border);
        border-radius: 8px;
        background: var(--las-surface);
        padding: 12px;
    }

    .loan-application-show .las-stat {
        min-width: 0;
        border: 1px solid var(--las-border);
        border-radius: 8px;
        background: var(--las-card);
        padding: 16px;
    }

    .loan-application-show .las-stat-label {
        color: var(--las-muted);
        font-size: 11px;
        font-weight: 750;
    }

    .loan-application-show .las-stat-value {
        margin-top: 8px;
        overflow-wrap: anywhere;
        color: var(--las-primary);
        font-size: clamp(19px, 2vw, 23px);
        font-weight: 850;
        letter-spacing: -.025em;
    }

    .loan-application-show .las-status {
        display: inline-flex;
        max-width: 100%;
        align-items: center;
        gap: 6px;
        border: 1px solid transparent;
        border-radius: 6px;
        padding: 6px 10px;
        font-size: 10px;
        font-weight: 800;
        line-height: 1.4;
    }

    .loan-application-show .las-status-draft {
        border-color: #cbd5e1;
        background: #f1f5f9;
        color: #475569;
    }

    .loan-application-show .las-status-returned {
        border-color: #fed7aa;
        background: #fff7ed;
        color: #9a3412;
    }

    .loan-application-show .las-status-pending {
        border-color: #bfdbfe;
        background: #eff6ff;
        color: #1d4ed8;
    }

    .loan-application-show .las-status-approved {
        border-color: #bbf7d0;
        background: #f0fdf4;
        color: #166534;
    }

    .loan-application-show .las-status-rejected {
        border-color: #fecaca;
        background: #fef2f2;
        color: #b91c1c;
    }

    .loan-application-show .las-status-disbursed {
        border-color: #c4b5fd;
        background: #f5f3ff;
        color: #6d28d9;
    }

    .loan-application-show .las-status-default {
        border-color: #cbd5e1;
        background: #f8fafc;
        color: #475569;
    }

    .loan-application-show .las-primary {
        display: inline-flex;
        min-height: 40px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: 1px solid var(--las-primary);
        border-radius: 7px;
        background: var(--las-primary);
        padding: 0 16px;
        color: #fff;
        font-size: 12px;
        font-weight: 800;
        transition: background .15s ease, border-color .15s ease;
        cursor: pointer;
        box-shadow: none !important;
    }

    .loan-application-show .las-primary:hover {
        border-color: var(--las-primary-hover);
        background: var(--las-primary-hover);
    }

    .loan-application-show .las-primary:focus-visible {
        outline: 2px solid var(--las-focus);
        outline-offset: 2px;
    }

    .loan-application-show .las-input {
        display: block;
        width: 100%;
        min-height: 42px;
        border: 1px solid var(--las-border);
        border-radius: 7px;
        background: var(--las-input-bg);
        padding: 10px 12px;
        color: var(--las-input-text);
        font-family: inherit;
        font-size: 13px;
        outline: none;
        box-shadow: none !important;
        transition: border-color .15s ease;
    }

    .loan-application-show textarea.las-input {
        min-height: 90px;
        resize: vertical;
    }

    .loan-application-show .las-input::placeholder {
        color: #94a3b8;
    }

    .loan-application-show .las-input:focus {
        border: 2px solid var(--las-focus);
        padding: 9px 11px;
        outline: none;
        box-shadow: none;
    }

    .loan-application-show .las-timeline {
        position: relative;
        border-left: 2px solid var(--las-border);
        padding-left: 17px;
    }

    .loan-application-show .las-timeline-dot {
        position: absolute;
        top: 3px;
        left: -6px;
        width: 10px;
        height: 10px;
        border: 2px solid var(--las-card);
        border-radius: 50%;
        background: var(--las-primary);
        box-shadow: 0 0 0 1px var(--las-primary);
    }

    .loan-application-show .las-submit-header {
        border-bottom: 1px solid var(--las-border);
        background: var(--las-surface);
    }

    .loan-application-show .las-submit-heading {
        color: var(--las-primary);
    }

    .loan-application-show .las-muted {
        color: var(--las-muted);
    }

    .loan-application-show .las-divider {
        border-color: var(--las-border);
    }

    /* =========================================================
       DARK MODE
       ========================================================= */

    .dark .loan-application-show {
        --las-primary: #93b4ff;
        --las-primary-hover: #b2c9ff;
        --las-text: #e2eaf6;
        --las-muted: #a8b8d0;
        --las-border: #34445e;
        --las-header: #172b50;
        --las-surface: #1b2940;
        --las-card: #17243a;
        --las-input-bg: #101d32;
        --las-input-text: #e2eaf6;
        --las-focus: #93b4ff;

        color: var(--las-text);
    }

    .dark .loan-application-show .las-section-heading,
    .dark .loan-application-show .las-value {
        color: var(--las-text);
    }

    .dark .loan-application-show .las-stat-value {
        color: var(--las-primary);
    }

    .dark .loan-application-show .las-input {
        border-color: var(--las-border);
        background: var(--las-input-bg);
        color: var(--las-input-text);
    }

    .dark .loan-application-show .las-input:focus {
        border-color: var(--las-focus);
    }

    .dark .loan-application-show .las-input::placeholder {
        color: #8294ad;
    }

    .dark .loan-application-show .las-timeline {
        border-color: #475a76;
    }

    .dark .loan-application-show .las-timeline-dot {
        border-color: var(--las-card);
    }

    .dark .loan-application-show .las-status-draft {
        border-color: #475569;
        background: #1e293b;
        color: #cbd5e1;
    }

    .dark .loan-application-show .las-status-returned {
        border-color: #9a3412;
        background: #431407;
        color: #fed7aa;
    }

    .dark .loan-application-show .las-status-pending {
        border-color: #1e40af;
        background: #172554;
        color: #bfdbfe;
    }

    .dark .loan-application-show .las-status-approved {
        border-color: #166534;
        background: #052e1b;
        color: #bbf7d0;
    }

    .dark .loan-application-show .las-status-rejected {
        border-color: #991b1b;
        background: #450a0a;
        color: #fecaca;
    }

    .dark .loan-application-show .las-status-disbursed {
        border-color: #5b21b6;
        background: #2e1065;
        color: #ddd6fe;
    }

    .dark .loan-application-show .las-status-default {
        border-color: #475569;
        background: #1e293b;
        color: #cbd5e1;
    }

    .dark .loan-application-show .las-submit-heading {
        color: #bfdbfe;
    }

    @media (max-width: 640px) {
        .loan-application-show .las-stat {
            padding: 14px;
        }

        .loan-application-show .las-card {
            padding: 16px;
        }

        .loan-application-show .las-primary {
            width: 100%;
        }
    }

    /* =========================================================
       ENHANCED NOTIFICATION MODAL
       ========================================================= */

    .las-notice-overlay {
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 18px;
        background: rgba(10, 18, 35, .66);
        backdrop-filter: blur(5px);
        -webkit-backdrop-filter: blur(5px);
        animation: las-notice-overlay-in .18s ease-out;
    }

    .las-notice-dialog {
        position: relative;
        width: 100%;
        max-width: 440px;
        max-height: min(86vh, 680px);
        overflow-y: auto;
        background: #fff;
        color: #243653;
        border: 1px solid #d6dfed;
        border-radius: 10px;
        box-shadow: 0 20px 65px rgba(15, 23, 42, .22);
        outline: none;
        animation: las-notice-dialog-in .22s cubic-bezier(.2, .8, .2, 1);
    }

    .las-notice-header {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 22px 22px 17px;
        border-bottom: 1px solid #e2e8f0;
    }

    .las-notice-icon {
        position: relative;
        display: flex;
        width: 43px;
        height: 43px;
        flex: 0 0 43px;
        align-items: center;
        justify-content: center;
        border: 1px solid #bfdbfe;
        border-radius: 50%;
        background: #eff6ff;
        color: #1e3a8a;
    }

    .las-notice-icon i,
    .las-notice-icon svg {
        width: 21px;
        height: 21px;
    }

    .las-notice-heading-wrap {
        flex: 1;
        min-width: 0;
        padding-top: 2px;
    }

    .las-notice-title {
        margin: 0;
        color: #243653;
        font-size: 16px;
        font-weight: 850;
        line-height: 1.4;
        letter-spacing: -.25px;
    }

    .las-notice-subtitle {
        margin-top: 5px;
        color: #64748b;
        font-size: 11px;
        line-height: 1.5;
    }

    .las-notice-close {
        display: inline-flex;
        width: 30px;
        height: 30px;
        flex: 0 0 30px;
        align-items: center;
        justify-content: center;
        border: 1px solid #d6dfed;
        border-radius: 6px;
        background: #fff;
        color: #64748b;
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease, color .15s ease;
    }

    .las-notice-close:hover {
        background: #f1f5f9;
        border-color: #94a3b8;
        color: #1e3a8a;
    }

    .las-notice-close:focus-visible,
    .las-notice-button:focus-visible {
        outline: 2px solid #1e3a8a;
        outline-offset: 3px;
    }

    .las-notice-body {
        padding: 20px 22px 23px;
    }

    .las-notice-message-list {
        display: flex;
        flex-direction: column;
        gap: 11px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .las-notice-message {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        color: #334155;
        font-size: 12px;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .las-notice-message-icon {
        width: 16px;
        height: 16px;
        flex: 0 0 16px;
        margin-top: 2px;
        color: #64748b;
    }

    .las-notice-footer {
        display: flex;
        justify-content: center;
        padding: 15px 22px 20px;
        border-top: 1px solid #e2e8f0;
        background: #f8fafc;
    }

    .las-notice-button {
        display: inline-flex;
        width: 100%;
        min-width: 100px;
        min-height: 39px;
        align-items: center;
        justify-content: center;
        padding: 0 17px;
        border: 1px solid #1e3a8a;
        border-radius: 7px;
        background: #1e3a8a;
        color: #fff;
        font-size: 12px;
        font-weight: 850;
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease, transform .15s ease;
    }

    .las-notice-button:hover {
        background: #172f70;
        border-color: #172f70;
    }

    .las-notice-button:active {
        transform: translateY(1px);
    }

    /* Success */

    .las-notice-dialog.las-notice-success .las-notice-icon {
        border-color: #bbf7d0;
        background: #ecfdf5;
        color: #047857;
        animation: las-notice-success-pop .4s cubic-bezier(.2, .8, .2, 1);
    }

    .las-notice-dialog.las-notice-success .las-notice-icon::before {
        position: absolute;
        inset: -5px;
        content: "";
        border: 1px solid rgba(16, 185, 129, .2);
        border-radius: 50%;
        animation: las-notice-success-ring .9s ease-out both;
    }

    .las-notice-dialog.las-notice-success .las-notice-icon::after {
        position: absolute;
        inset: -9px;
        content: "";
        border-radius: 50%;
        background: radial-gradient(circle, rgba(16, 185, 129, .13), transparent 70%);
        z-index: -1;
    }

    .las-notice-dialog.las-notice-success .las-notice-message-icon {
        color: #059669;
    }

    /* Error */

    .las-notice-dialog.las-notice-error .las-notice-icon {
        border-color: #fecdd3;
        background: #fff1f2;
        color: #be123c;
        animation: las-notice-error-pop .28s ease-out;
    }

    .las-notice-dialog.las-notice-error .las-notice-message-icon {
        color: #e11d48;
    }

    /* Warning */

    .las-notice-dialog.las-notice-warning .las-notice-icon {
        border-color: #fde68a;
        background: #fffbeb;
        color: #b45309;
    }

    .las-notice-dialog.las-notice-warning .las-notice-message-icon {
        color: #d97706;
    }

    /* Information */

    .las-notice-dialog.las-notice-info .las-notice-icon {
        border-color: #bfdbfe;
        background: #eff6ff;
        color: #1e3a8a;
    }

    .las-notice-dialog.las-notice-info .las-notice-message-icon {
        color: #2563eb;
    }

    /* Small success celebration particles */

    .las-notice-confetti {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 5px;
        height: 8px;
        border-radius: 2px;
        pointer-events: none;
        opacity: 0;
    }

    .las-notice-success .las-notice-confetti {
        animation: las-notice-confetti-burst .75s ease-out .08s both;
    }

    .las-notice-confetti:nth-child(1) {
        background: #10b981;
        --las-confetti-x: -29px;
        --las-confetti-y: -24px;
        --las-confetti-rotate: -40deg;
    }

    .las-notice-confetti:nth-child(2) {
        background: #60a5fa;
        --las-confetti-x: 29px;
        --las-confetti-y: -23px;
        --las-confetti-rotate: 35deg;
    }

    .las-notice-confetti:nth-child(3) {
        background: #fbbf24;
        --las-confetti-x: -31px;
        --las-confetti-y: 23px;
        --las-confetti-rotate: 55deg;
    }

    .las-notice-confetti:nth-child(4) {
        background: #34d399;
        --las-confetti-x: 30px;
        --las-confetti-y: 25px;
        --las-confetti-rotate: -50deg;
    }

    .las-notice-confetti:nth-child(5) {
        background: #818cf8;
        --las-confetti-x: 0px;
        --las-confetti-y: -34px;
        --las-confetti-rotate: 20deg;
    }

    .las-notice-confetti:nth-child(6) {
        background: #fb7185;
        --las-confetti-x: 0px;
        --las-confetti-y: 34px;
        --las-confetti-rotate: -25deg;
    }

    /* Modal dark mode */

    .dark .las-notice-dialog {
        background: #17243a;
        color: #e2eaf6;
        border-color: #34445e;
        box-shadow: 0 20px 65px rgba(0, 0, 0, .4);
    }

    .dark .las-notice-header {
        border-color: #34445e;
    }

    .dark .las-notice-title {
        color: #e2eaf6;
    }

    .dark .las-notice-subtitle {
        color: #a8b8d0;
    }

    .dark .las-notice-close {
        background: #1e293b;
        border-color: #475569;
        color: #cbd5e1;
    }

    .dark .las-notice-close:hover {
        background: #26354b;
        border-color: #64748b;
        color: #fff;
    }

    .dark .las-notice-message {
        color: #dbe5f4;
    }

    .dark .las-notice-message-icon {
        color: #94a3b8;
    }

    .dark .las-notice-footer {
        background: #111c2e;
        border-color: #34445e;
    }

    .dark .las-notice-button {
        background: #1e3a8a;
        border-color: #3659a5;
        color: #fff;
    }

    .dark .las-notice-button:hover {
        background: #25499e;
        border-color: #25499e;
    }

    .dark .las-notice-dialog.las-notice-success .las-notice-icon {
        background: #153b32;
        border-color: #245b49;
        color: #6ee7b7;
    }

    .dark .las-notice-dialog.las-notice-success .las-notice-icon::before {
        border-color: rgba(110, 231, 183, .2);
    }

    .dark .las-notice-dialog.las-notice-success .las-notice-icon::after {
        background: radial-gradient(circle, rgba(110, 231, 183, .12), transparent 70%);
    }

    .dark .las-notice-dialog.las-notice-success .las-notice-message-icon {
        color: #6ee7b7;
    }

    .dark .las-notice-dialog.las-notice-error .las-notice-icon {
        background: #482632;
        border-color: #713448;
        color: #fda4af;
    }

    .dark .las-notice-dialog.las-notice-error .las-notice-message-icon {
        color: #fda4af;
    }

    .dark .las-notice-dialog.las-notice-warning .las-notice-icon {
        background: #45351e;
        border-color: #6b4b24;
        color: #fcd34d;
    }

    .dark .las-notice-dialog.las-notice-warning .las-notice-message-icon {
        color: #fcd34d;
    }

    .dark .las-notice-dialog.las-notice-info .las-notice-icon {
        background: #1d3557;
        border-color: #31527d;
        color: #93c5fd;
    }

    .dark .las-notice-dialog.las-notice-info .las-notice-message-icon {
        color: #93c5fd;
    }

    /* Animations */

    @keyframes las-notice-overlay-in {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes las-notice-dialog-in {
        from {
            opacity: 0;
            transform: translateY(12px) scale(.985);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @keyframes las-notice-success-pop {
        0% {
            opacity: 0;
            transform: scale(.65);
        }

        65% {
            opacity: 1;
            transform: scale(1.12);
        }

        100% {
            transform: scale(1);
        }
    }

    @keyframes las-notice-success-ring {
        0% {
            opacity: .8;
            transform: scale(.7);
        }

        100% {
            opacity: 0;
            transform: scale(1.35);
        }
    }

    @keyframes las-notice-error-pop {
        0% {
            opacity: 0;
            transform: scale(.8);
        }

        100% {
            opacity: 1;
            transform: scale(1);
        }
    }

    @keyframes las-notice-confetti-burst {
        0% {
            opacity: 0;
            transform: translate(-50%, -50%) scale(.5) rotate(0);
        }

        20% {
            opacity: 1;
        }

        100% {
            opacity: 0;
            transform:
                translate(
                    calc(-50% + var(--las-confetti-x)),
                    calc(-50% + var(--las-confetti-y))
                )
                scale(1)
                rotate(var(--las-confetti-rotate));
        }
    }

    @media (max-width: 480px) {
        .las-notice-overlay {
            padding: 12px;
        }

        .las-notice-header {
            padding: 18px 17px 15px;
            gap: 10px;
        }

        .las-notice-body {
            padding: 18px 17px 20px;
        }

        .las-notice-footer {
            padding: 13px 17px 17px;
        }

        .las-notice-title {
            font-size: 15px;
        }

        .las-notice-dialog {
            max-height: 90vh;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .las-notice-overlay,
        .las-notice-dialog,
        .las-notice-icon,
        .las-notice-icon::before,
        .las-notice-confetti {
            animation: none !important;
            transition: none !important;
        }
    }
</style>

<div class="loan-application-show mx-auto max-w-7xl space-y-5">

    {{-- PAGE HEADER --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    </div>

    {{-- CUSTOMER AND LOAN INFORMATION --}}
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">

        {{-- CUSTOMER INFORMATION --}}
        <section class="las-card p-5">
            <h2 class="las-section-heading">
                <span class="las-heading-icon">
                    <i data-lucide="user-round" class="h-4 w-4"></i>
                </span>
                Customer Information
            </h2>

            <dl class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <div class="las-detail sm:col-span-2">
                    <dt class="las-label">Customer Name</dt>
                    <dd class="las-value">
                        {{ $application->customer?->full_name ?? '—' }}
                    </dd>
                </div>

                <div class="las-detail">
                    <dt class="las-label">Customer Number</dt>
                    <dd class="las-value">
                        {{ $application->customer?->customer_number ?? '—' }}
                    </dd>
                </div>

                <div class="las-detail">
                    <dt class="las-label">National ID</dt>
                    <dd class="las-value">
                        {{ $application->customer?->national_id ?? '—' }}
                    </dd>
                </div>

                <div class="las-detail">
                    <dt class="las-label">Phone</dt>
                    <dd class="las-value">
                        {{ $application->customer?->phone ?? '—' }}
                    </dd>
                </div>

                <div class="las-detail">
                    <dt class="las-label">Branch</dt>
                    <dd class="las-value">
                        {{ $application->branch?->name ?? '—' }}
                    </dd>
                </div>
            </dl>
        </section>

        {{-- LOAN INFORMATION --}}
        <section class="las-card p-5">
            <h2 class="las-section-heading">
                <span class="las-heading-icon">
                    <i data-lucide="landmark" class="h-4 w-4"></i>
                </span>
                Loan Information
            </h2>

            <dl class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <div class="las-detail sm:col-span-2">
                    <dt class="las-label">Loan Product</dt>
                    <dd class="las-value">
                        {{ $application->product?->name ?? '—' }}
                    </dd>
                </div>

                <div class="las-detail">
                    <dt class="las-label">Interest Rate</dt>
                    <dd class="las-value">
                        {{ number_format((float) $application->interest_rate, 2) }}%
                    </dd>
                </div>

                <div class="las-detail">
                    <dt class="las-label">Interest Method</dt>
                    <dd class="las-value">
                        {{ ucfirst(str_replace('_', ' ', $application->interest_method)) }}
                    </dd>
                </div>

                <div class="las-detail">
                    <dt class="las-label">Loan Officer</dt>
                    <dd class="las-value">
                        {{ $application->loanOfficer?->name ?? '—' }}
                    </dd>
                </div>

                <div class="las-detail">
                    <dt class="las-label">Booked On</dt>
                    <dd class="las-value">
                        {{ $application->created_at?->format('d M Y, h:i A') ?? '—' }}
                    </dd>
                </div>
            </dl>
        </section>
    </div>

    {{-- GUARANTORS --}}
    <section class="las-card p-5">
        <h2 class="las-section-heading">
            <span class="las-heading-icon">
                <i data-lucide="users" class="h-4 w-4"></i>
            </span>
            Guarantors
        </h2>

        @forelse($application->guarantors as $guarantor)
            <div class="flex flex-col gap-3 border-b border-slate-200 py-3 last:border-0 dark:border-slate-700 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex min-w-0 items-start gap-3">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-slate-50 text-blue-800 dark:border-slate-700 dark:bg-slate-800 dark:text-blue-300">
                        <i data-lucide="user-round" class="h-4 w-4"></i>
                    </div>

                    <div class="min-w-0">
                        <p class="text-sm font-extrabold text-slate-800 dark:text-slate-100">
                            {{ $guarantor->full_name }}
                        </p>
                        <p class="mt-1 break-words text-xs text-slate-500 dark:text-slate-400">
                            {{ $guarantor->national_id }} · {{ $guarantor->phone }}
                        </p>
                    </div>
                </div>

                @php
                    $guarantorIsActive = strtolower((string) $guarantor->status) === 'active';
                @endphp

                <span class="inline-flex w-fit rounded-md border px-2.5 py-1 text-[10px] font-extrabold uppercase
                    {{ $guarantorIsActive
                        ? 'border-green-200 bg-green-50 text-green-800 dark:border-green-900 dark:bg-green-950/40 dark:text-green-300'
                        : 'border-slate-200 bg-slate-50 text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300' }}">
                    {{ ucfirst($guarantor->status) }}
                </span>
            </div>
        @empty
            <div class="rounded-lg border border-dashed border-slate-300 bg-slate-50 px-4 py-6 text-center text-sm text-slate-500 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-400">
                <i data-lucide="users" class="mx-auto mb-2 h-6 w-6 opacity-50"></i>
                No guarantors attached to this application.
            </div>
        @endforelse
    </section>

    {{-- APPROVAL HISTORY --}}
    <section class="las-card p-5">
        <h2 class="las-section-heading">
            <span class="las-heading-icon">
                <i data-lucide="history" class="h-4 w-4"></i>
            </span>
            Approval History
        </h2>

        <div class="space-y-5">
            @forelse($application->approvalLogs as $log)
                <div class="las-timeline relative pb-1">
                    <span class="las-timeline-dot"></span>

                    <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <p class="text-sm font-extrabold text-slate-800 dark:text-slate-100">
                                {{ ucfirst(str_replace('_', ' ', $log->action)) }}
                                <span class="font-medium text-slate-400">—</span>
                                {{ ucfirst($log->stage) }}
                            </p>

                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                {{ $log->performedBy?->name ?? 'Unknown user' }}
                                · {{ $log->performed_at?->format('d M Y, h:i A') ?? '—' }}
                            </p>
                        </div>
                    </div>

                    @if($log->comments)
                        <div class="mt-3 rounded-lg border border-slate-200 bg-slate-50 p-3 text-sm leading-relaxed text-slate-600 dark:border-slate-700 dark:bg-slate-900/50 dark:text-slate-300">
                            {{ $log->comments }}
                        </div>
                    @endif
                </div>
            @empty
                <div class="rounded-lg border border-dashed border-slate-300 bg-slate-50 px-4 py-6 text-center text-sm text-slate-500 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-400">
                    <i data-lucide="clock" class="mx-auto mb-2 h-6 w-6 opacity-50"></i>
                    No submission or approval actions recorded yet.
                </div>
            @endforelse
        </div>
    </section>

    {{-- SUBMIT APPLICATION --}}
    @if($canSubmit)
        <section class="las-card overflow-hidden">
            <div class="las-submit-header px-5 py-4">
                <h2 class="las-submit-heading flex items-center gap-2 text-sm font-extrabold">
                    <i data-lucide="send" class="h-4 w-4"></i>
                    Submit Application
                </h2>

                <p class="mt-1 text-xs leading-relaxed text-slate-600 dark:text-slate-400">
                    Confirm that the application details are correct before sending it to your Branch Manager.
                </p>
            </div>

            <div class="p-5">
                <form
                    method="POST"
                    action="{{ route('loan-applications.submit', $application) }}"
                    class="space-y-4"
                    onsubmit="return confirm('Submit this application to the Branch Manager for approval?')"
                >
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="submission_comments" class="mb-2 block text-xs font-extrabold text-slate-700 dark:text-slate-300">
                            Submission comments
                            <span class="font-medium text-slate-400">(optional)</span>
                        </label>

                        <textarea
                            id="submission_comments"
                            name="comments"
                            rows="3"
                            maxlength="2000"
                            class="las-input"
                            placeholder="Add any relevant information for the reviewer..."
                        ></textarea>
                    </div>

                    <div class="flex flex-col gap-3 border-t las-divider pt-4 sm:flex-row sm:items-center sm:justify-between">
                        <p class="max-w-xl text-xs leading-relaxed text-slate-500 dark:text-slate-400">
                            Submitting this application will send it into the approval workflow.
                        </p>

                        <button type="submit" class="las-primary">
                            <i data-lucide="send" class="h-4 w-4"></i>
                            Submit for Approval
                        </button>
                    </div>
                </form>
            </div>
        </section>
    @endif

</div>

{{-- =========================================================
     ENHANCED NOTIFICATION MODAL
     ========================================================= --}}

@if($lasModalOpen)
    <div
        class="las-notice-overlay"
        id="las_notice_overlay"
        role="presentation"
    >
        <section
            class="las-notice-dialog las-notice-{{ $lasModalType }}"
            id="las_notice_dialog"
            role="alertdialog"
            aria-modal="true"
            aria-labelledby="las_notice_title"
            aria-describedby="las_notice_description"
            tabindex="-1"
        >
            <div class="las-notice-header">

                <div class="las-notice-icon" aria-hidden="true">
                    @if($lasModalType === 'success')
                        <i data-lucide="check" class="h-5 w-5"></i>

                        <span class="las-notice-confetti"></span>
                        <span class="las-notice-confetti"></span>
                        <span class="las-notice-confetti"></span>
                        <span class="las-notice-confetti"></span>
                        <span class="las-notice-confetti"></span>
                        <span class="las-notice-confetti"></span>
                    @elseif($lasModalType === 'error')
                        <i data-lucide="alert-circle" class="h-5 w-5"></i>
                    @elseif($lasModalType === 'warning')
                        <i data-lucide="alert-triangle" class="h-5 w-5"></i>
                    @else
                        <i data-lucide="info" class="h-5 w-5"></i>
                    @endif
                </div>

                <div class="las-notice-heading-wrap">
                    <h2 class="las-notice-title" id="las_notice_title">
                        {{ $lasModalTitle }}
                    </h2>

                    <p class="las-notice-subtitle">
                        {{ $lasModalSubtitle }}
                    </p>
                </div>

                <button
                    type="button"
                    class="las-notice-close"
                    id="las_notice_close"
                    aria-label="Close notification"
                >
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>

            <div class="las-notice-body" id="las_notice_description">
                <ul class="las-notice-message-list">
                    @foreach($lasModalMessages as $message)
                        <li class="las-notice-message">
                            @if($message['type'] === 'success')
                                <i data-lucide="check-circle" class="las-notice-message-icon"></i>
                            @elseif($message['type'] === 'error')
                                <i data-lucide="alert-circle" class="las-notice-message-icon"></i>
                            @elseif($message['type'] === 'warning')
                                <i data-lucide="alert-triangle" class="las-notice-message-icon"></i>
                            @else
                                <i data-lucide="info" class="las-notice-message-icon"></i>
                            @endif

                            <span>{{ $message['message'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="las-notice-footer">
                <button
                    type="button"
                    class="las-notice-button"
                    id="las_notice_ok"
                >
                    Okay
                </button>
            </div>
        </section>
    </div>
@endif

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const overlay = document.getElementById('las_notice_overlay');

        if (!overlay) {
            return;
        }

        const dialog = document.getElementById('las_notice_dialog');
        const closeButton = document.getElementById('las_notice_close');
        const okayButton = document.getElementById('las_notice_ok');

        const previouslyFocusedElement = document.activeElement;
        const previousBodyOverflow = document.body.style.overflow;

        let modalClosed = false;

        /*
         * Prevent the background page from scrolling while the modal is open.
         */
        document.body.style.overflow = 'hidden';

        /*
         * Focus the main dialog immediately so keyboard and screen-reader
         * users are aware of the notification.
         */
        if (dialog) {
            dialog.focus();
        }

        const closeModal = function () {
            if (modalClosed || !overlay.isConnected) {
                return;
            }

            modalClosed = true;
            overlay.remove();

            document.body.style.overflow = previousBodyOverflow;

            if (
                previouslyFocusedElement &&
                typeof previouslyFocusedElement.focus === 'function' &&
                previouslyFocusedElement.isConnected
            ) {
                previouslyFocusedElement.focus();
            }
        };

        closeButton?.addEventListener('click', closeModal);
        okayButton?.addEventListener('click', closeModal);

        /*
         * Clicking outside the dialog closes the notification.
         */
        overlay.addEventListener('click', function (event) {
            if (event.target === overlay) {
                closeModal();
            }
        });

        /*
         * Keyboard handling:
         * Escape closes the dialog.
         * Tab and Shift+Tab keep focus inside the modal.
         */
        document.addEventListener('keydown', function (event) {
            if (modalClosed || !overlay.isConnected) {
                return;
            }

            if (event.key === 'Escape') {
                event.preventDefault();
                closeModal();
                return;
            }

            if (event.key !== 'Tab' || !dialog) {
                return;
            }

            const focusableElements = dialog.querySelectorAll(
                'button:not([disabled]), a[href], input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
            );

            const focusable = Array.from(focusableElements).filter(function (element) {
                return !element.hasAttribute('hidden') &&
                    element.getAttribute('aria-hidden') !== 'true';
            });

            if (!focusable.length) {
                event.preventDefault();
                dialog.focus();
                return;
            }

            const firstElement = focusable[0];
            const lastElement = focusable[focusable.length - 1];

            if (event.shiftKey && document.activeElement === firstElement) {
                event.preventDefault();
                lastElement.focus();
            } else if (!event.shiftKey && document.activeElement === lastElement) {
                event.preventDefault();
                firstElement.focus();
            }
        });

        /*
         * Render Lucide icons inside the notification if available.
         */
        if (
            typeof window.lucide !== 'undefined' &&
            typeof window.lucide.createIcons === 'function'
        ) {
            window.lucide.createIcons();
        }
    });
</script>
@endpush
