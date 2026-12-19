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

    $paid = (float) ($scheduleSummary['total_paid'] ?? 0);
    $totalRepayable = (float) ($loan->total_repayable ?? 0);
    $outstandingBalance = (float) ($loan->outstanding_balance ?? 0);

    $progress = $totalRepayable > 0
        ? min(100, max(0, ($paid / $totalRepayable) * 100))
        : 0;

    $remaining = max(0, (float) ($scheduleSummary['remaining'] ?? $outstandingBalance));

    $loanStatus = $loan->status ?? 'unknown';

    $statusStyles = [
        'active' => 'success',
        'completed' => 'info',
        'written_off' => 'danger',
        'closed' => 'neutral',
        'pending' => 'warning',
        'defaulted' => 'danger',
    ];

    $loanStatusStyle = $statusStyles[$loanStatus] ?? 'neutral';

    $scheduleStatusStyles = [
        'paid' => 'success',
        'partial' => 'warning',
        'pending' => 'neutral',
    ];

    $overdueCount = $overdueSchedules->count();

    $info = fn ($value) => filled($value) ? $value : '—';

    /*
    |--------------------------------------------------------------------------
    | Flash notification modal
    |--------------------------------------------------------------------------
    | The disbursement controller should redirect back to this page with:
    | ->with('success', 'Loan successfully disbursed.')
    |
    | The flash message will trigger the modal automatically.
    */

    $modalMessage = session('success')
        ?: session('status')
        ?: session('error')
        ?: session('danger');

    $modalType = (session()->has('error') || session()->has('danger'))
        ? 'error'
        : 'success';

    $modalTitle = $modalType === 'error'
        ? 'Something went wrong'
        : 'Loan disbursed successfully';

    $modalAmount = $disbursement?->amount;
@endphp

<style>
    /* =========================================
       LEND-AXIS - LOAN DETAILS
       MATCHED TO CUSTOMER PROFILE
    ========================================= */

    .la-loan-page {
        --lr-navy: #1e3a8a;
        --lr-navy-dark: #172f70;
        --lr-border: #dbe3ef;
        --lr-muted: #64748b;
        --lr-text: #1e293b;
        --lr-surface: #ffffff;
        --lr-soft: #f8fafc;
        --lr-icon-bg: #eff4ff;

        width: 100%;
        min-width: 0;
        color: var(--lr-text);
    }

    .dark .la-loan-page {
        --lr-border: #334155;
        --lr-muted: #94a3b8;
        --lr-text: #e2e8f0;
        --lr-surface: #111c31;
        --lr-soft: #17243a;
        --lr-icon-bg: #1e3152;
    }

    .la-loan-page *,
    .la-loan-page *::before,
    .la-loan-page *::after {
        box-sizing: border-box;
    }

    /* Cards */

    .la-loan-page .la-card {
        min-width: 0;
        background: var(--lr-surface);
        border: 1px solid var(--lr-border);
        border-radius: 9px;
        box-shadow: none;
    }

    .la-loan-page .la-section {
        padding: 19px;
    }

    /* Page heading */

    .la-loan-page .la-page-heading {
        color: var(--lr-text);
        font-size: 22px;
        line-height: 1.3;
        font-weight: 800;
        letter-spacing: -.025em;
        overflow-wrap: anywhere;
    }

    .la-loan-page .la-section-title {
        color: var(--lr-text);
        font-size: 14px;
        font-weight: 850;
        line-height: 1.4;
    }

    .la-loan-page .la-section-subtitle {
        margin-top: 4px;
        color: var(--lr-muted);
        font-size: 11px;
        line-height: 1.6;
    }

    .la-loan-page .la-muted {
        color: var(--lr-muted);
    }

    /* Section headings */

    .la-loan-page .la-section-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 18px;
        padding-bottom: 13px;
        border-bottom: 1px solid var(--lr-border);
    }

    .la-loan-page .la-section-icon {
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

    .dark .la-loan-page .la-section-icon {
        color: #bfdbfe;
    }

    /* Detail fields */

    .la-loan-page .la-field {
        min-width: 0;
        padding: 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #f8fafc;
    }

    .dark .la-loan-page .la-field {
        border-color: #334155;
        background: #17243a;
    }

    .la-loan-page .la-field-label {
        color: var(--lr-muted);
        font-size: 10px;
        font-weight: 800;
        line-height: 1.4;
        letter-spacing: .055em;
        text-transform: uppercase;
    }

    .la-loan-page .la-field-value {
        margin-top: 5px;
        color: var(--lr-text);
        font-size: 13px;
        font-weight: 750;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .la-loan-page .la-field-normal {
        margin-top: 5px;
        color: var(--lr-text);
        font-size: 12px;
        font-weight: 500;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    /* Status badges */

    .la-loan-page .la-badge {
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
        text-transform: capitalize;
        white-space: nowrap;
    }

    .la-loan-page .la-badge-success {
        color: #166534;
        background: #f0fdf4;
        border-color: #bbf7d0;
    }

    .la-loan-page .la-badge-danger {
        color: #b91c1c;
        background: #fef2f2;
        border-color: #fecaca;
    }

    .la-loan-page .la-badge-warning {
        color: #92400e;
        background: #fffbeb;
        border-color: #fde68a;
    }

    .la-loan-page .la-badge-info {
        color: #1e40af;
        background: #eff6ff;
        border-color: #bfdbfe;
    }

    .la-loan-page .la-badge-neutral {
        color: #475569;
        background: #f1f5f9;
        border-color: #cbd5e1;
    }

    .dark .la-loan-page .la-badge-success {
        background: #052e16;
        color: #86efac;
        border-color: #166534;
    }

    .dark .la-loan-page .la-badge-danger {
        background: #450a0a;
        color: #fca5a5;
        border-color: #991b1b;
    }

    .dark .la-loan-page .la-badge-warning {
        background: #451a03;
        color: #fcd34d;
        border-color: #92400e;
    }

    .dark .la-loan-page .la-badge-info {
        background: #172554;
        color: #93c5fd;
        border-color: #1e40af;
    }

    .dark .la-loan-page .la-badge-neutral {
        background: #334155;
        color: #cbd5e1;
        border-color: #475569;
    }

    /* Buttons */

    .la-loan-page .la-button {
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

    .la-loan-page .la-button:hover {
        background: var(--lr-soft);
        border-color: #94a3b8;
    }

    .la-loan-page .la-button-primary {
        background: var(--lr-navy);
        border-color: var(--lr-navy);
        color: #ffffff;
    }

    .la-loan-page .la-button-primary:hover {
        background: var(--lr-navy-dark);
        border-color: var(--lr-navy-dark);
        color: #ffffff;
    }

    .la-loan-page .la-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: var(--lr-muted);
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: color .15s ease;
    }

    .la-loan-page .la-back:hover {
        color: var(--lr-navy);
    }

    .dark .la-loan-page .la-back:hover {
        color: #93c5fd;
    }

    /* Soft panels */

    .la-loan-page .la-soft-panel {
        min-width: 0;
        background: var(--lr-soft);
        border: 1px solid var(--lr-border);
        border-radius: 8px;
    }

    /* Text colors */

    .la-loan-page .la-primary-text {
        color: var(--lr-navy);
    }

    .dark .la-loan-page .la-primary-text {
        color: #93c5fd;
    }

    .la-loan-page .la-success-text {
        color: #15803d;
    }

    .dark .la-loan-page .la-success-text {
        color: #86efac;
    }

    .la-loan-page .la-warning-text {
        color: #b7791f;
    }

    .dark .la-loan-page .la-warning-text {
        color: #fbbf24;
    }

    .la-loan-page .la-danger-text {
        color: #b91c1c;
    }

    .dark .la-loan-page .la-danger-text {
        color: #fca5a5;
    }

    /* =========================================
       FINANCIAL SUMMARY
       ONE COMBINED PROFESSIONAL PANEL
    ========================================= */

    .la-loan-page .la-financial-summary {
        overflow: hidden;
    }

    .la-loan-page .la-financial-summary-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 19px 21px;
        border-bottom: 1px solid var(--lr-border);
    }

    .la-loan-page .la-financial-summary-body {
        display: grid;
        grid-template-columns: minmax(240px, .95fr) minmax(0, 1.65fr);
        gap: 25px;
        padding: 22px;
    }

    .la-loan-page .la-financial-primary {
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-width: 0;
        padding: 20px;
        border: 1px solid var(--lr-border);
        border-radius: 8px;
        background: var(--lr-soft);
    }

    .la-loan-page .la-financial-primary-label {
        color: var(--lr-muted);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .055em;
        text-transform: uppercase;
    }

    .la-loan-page .la-financial-primary-value {
        margin-top: 12px;
        color: #b7791f;
        font-size: clamp(22px, 2.5vw, 30px);
        font-weight: 900;
        line-height: 1.3;
        letter-spacing: -.035em;
        overflow-wrap: anywhere;
    }

    .dark .la-loan-page .la-financial-primary-value {
        color: #fbbf24;
    }

    .la-loan-page .la-financial-primary-caption {
        margin-top: 8px;
        color: var(--lr-muted);
        font-size: 11px;
        line-height: 1.6;
    }

    .la-loan-page .la-financial-metrics {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        align-content: center;
    }

    .la-loan-page .la-financial-metric {
        min-width: 0;
        padding: 13px 16px;
        border-left: 1px solid var(--lr-border);
    }

    .la-loan-page .la-financial-metric:first-child {
        border-left: 0;
    }

    .la-loan-page .la-financial-metric-label {
        color: var(--lr-muted);
        font-size: 10px;
        font-weight: 800;
        line-height: 1.5;
        text-transform: uppercase;
        letter-spacing: .045em;
    }

    .la-loan-page .la-financial-metric-value {
        margin-top: 9px;
        color: var(--lr-text);
        font-size: 16px;
        font-weight: 850;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .la-loan-page .la-financial-metric-caption {
        margin-top: 4px;
        color: var(--lr-muted);
        font-size: 10px;
        line-height: 1.5;
    }

    .la-loan-page .la-financial-progress {
        padding: 17px 22px 20px;
        border-top: 1px solid var(--lr-border);
        background: var(--lr-soft);
    }

    .la-loan-page .la-progress-track {
        height: 9px;
        overflow: hidden;
        border: 1px solid var(--lr-border);
        border-radius: 20px;
        background: var(--lr-surface);
    }

    .la-loan-page .la-progress-fill {
        height: 100%;
        border-radius: 20px;
        background: var(--lr-navy);
        transition: width .25s ease;
    }

    .dark .la-loan-page .la-progress-fill {
        background: #60a5fa;
    }

    .la-loan-page .la-financial-progress-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 10px;
    }

    .la-loan-page .la-financial-progress-title {
        color: var(--lr-text);
        font-size: 12px;
        font-weight: 800;
    }

    .la-loan-page .la-financial-progress-percent {
        color: var(--lr-navy);
        font-size: 14px;
        font-weight: 900;
    }

    .dark .la-loan-page .la-financial-progress-percent {
        color: #93c5fd;
    }

    .la-loan-page .la-financial-progress-footer {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 12px;
        margin-top: 11px;
        font-size: 11px;
        color: var(--lr-muted);
    }

    /* Summary lists */

    .la-loan-page .la-list-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 14px;
        padding: 11px 0;
        border-bottom: 1px solid var(--lr-border);
    }

    .la-loan-page .la-list-row:first-child {
        padding-top: 0;
    }

    .la-loan-page .la-list-row:last-child {
        padding-bottom: 0;
        border-bottom: 0;
    }

    /* Table */

    .la-loan-page .la-table-wrap {
        width: 100%;
        overflow-x: auto;
        scrollbar-width: thin;
        scrollbar-color: var(--lr-border) transparent;
    }

    .la-loan-page .la-table {
        width: 100%;
        min-width: 900px;
        border-collapse: separate;
        border-spacing: 0;
        text-align: left;
    }

    .la-loan-page .la-table thead th {
        padding: 12px 15px;
        background: var(--lr-soft);
        color: var(--lr-muted);
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .045em;
        white-space: nowrap;
        border-bottom: 1px solid var(--lr-border);
    }

    .la-loan-page .la-table tbody td {
        padding: 13px 15px;
        color: var(--lr-text);
        font-size: 12px;
        border-bottom: 1px solid var(--lr-border);
        vertical-align: middle;
    }

    .la-loan-page .la-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .la-loan-page .la-table tbody tr:hover td {
        background: var(--lr-soft);
    }

    .la-loan-page .la-empty {
        padding: 30px 20px !important;
        color: var(--lr-muted) !important;
        text-align: center;
    }

    /* Divider */

    .la-loan-page .la-divider {
        border-top: 1px solid var(--lr-border);
    }

    /* History */

    .la-loan-page .la-history-item {
        display: flex;
        gap: 12px;
        min-width: 0;
    }

    .la-loan-page .la-history-icon {
        display: flex;
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--lr-border);
        border-radius: 7px;
        background: var(--lr-icon-bg);
        color: var(--lr-navy);
    }

    .dark .la-loan-page .la-history-icon {
        color: #bfdbfe;
    }

    .la-loan-page .la-history-content {
        min-width: 0;
        flex: 1;
        padding: 13px;
        border: 1px solid var(--lr-border);
        border-radius: 8px;
        background: var(--lr-soft);
    }

    /* Responsive */

    @media (max-width: 900px) {
        .la-loan-page .la-financial-summary-body {
            grid-template-columns: minmax(0, 1fr);
            gap: 18px;
        }

        .la-loan-page .la-financial-primary {
            padding: 18px;
        }

        .la-loan-page .la-financial-metric:first-child {
            border-left: 0;
        }
    }

    @media (max-width: 640px) {
        .la-loan-page .la-section {
            padding: 15px;
        }

        .la-loan-page .la-section-heading {
            margin-bottom: 15px;
        }

        .la-loan-page .la-field-value {
            font-size: 12px;
        }

        .la-loan-page .la-page-heading {
            font-size: 20px;
        }

        .la-loan-page .la-financial-summary-header {
            padding: 15px;
        }

        .la-loan-page .la-financial-summary-body {
            padding: 15px;
            gap: 15px;
        }

        .la-loan-page .la-financial-metrics {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            border: 1px solid var(--lr-border);
            border-radius: 8px;
            overflow: hidden;
        }

        .la-loan-page .la-financial-metric {
            padding: 13px;
            border-left: 0;
            border-bottom: 1px solid var(--lr-border);
        }

        .la-loan-page .la-financial-metric:nth-child(odd) {
            border-right: 1px solid var(--lr-border);
        }

        .la-loan-page .la-financial-metric:nth-last-child(-n+1) {
            border-bottom: 0;
        }

        .la-loan-page .la-financial-metric-value {
            font-size: 14px;
        }

        .la-loan-page .la-financial-progress {
            padding: 15px;
        }

        .la-loan-page .la-financial-progress-footer {
            gap: 8px;
        }

        .la-loan-page .la-table thead th,
        .la-loan-page .la-table tbody td {
            padding: 11px 12px;
        }
    }

    @media (max-width: 380px) {
        .la-loan-page .la-financial-metric {
            padding: 11px;
        }

        .la-loan-page .la-financial-metric-label {
            font-size: 9px;
        }

        .la-loan-page .la-financial-metric-value {
            font-size: 12px;
        }

        .la-loan-page .la-financial-primary-value {
            font-size: 22px;
        }
    }

    /* =========================================
       FLASH NOTIFICATION MODAL
    ========================================= */

    .la-notification-overlay {
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(15, 23, 42, .58);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        opacity: 0;
        visibility: hidden;
        transition: opacity .22s ease, visibility .22s ease;
    }

    .la-notification-overlay.la-modal-visible {
        opacity: 1;
        visibility: visible;
    }

    .la-notification-modal {
        position: relative;
        width: 100%;
        max-width: 430px;
        overflow: hidden;
        padding: 30px 28px 25px;
        border: 1px solid #dbe3ef;
        border-radius: 12px;
        background: #ffffff;
        color: #1e293b;
        text-align: center;
        box-shadow: 0 24px 70px rgba(15, 23, 42, .22);
        transform: translateY(18px) scale(.97);
        transition: transform .25s ease;
    }

    .la-notification-overlay.la-modal-visible .la-notification-modal {
        transform: translateY(0) scale(1);
    }

    .dark .la-notification-modal {
        background: #111c31;
        border-color: #334155;
        color: #e2e8f0;
        box-shadow: 0 24px 70px rgba(0, 0, 0, .45);
    }

    .la-notification-close {
        position: absolute;
        top: 12px;
        right: 12px;
        display: flex;
        width: 32px;
        height: 32px;
        align-items: center;
        justify-content: center;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
        background: #f8fafc;
        color: #64748b;
        cursor: pointer;
        transition: background .15s ease, color .15s ease;
    }

    .la-notification-close:hover {
        background: #eaf0fa;
        color: #1e3a8a;
    }

    .dark .la-notification-close {
        border-color: #334155;
        background: #17243a;
        color: #94a3b8;
    }

    .dark .la-notification-close:hover {
        background: #243552;
        color: #bfdbfe;
    }

    .la-notification-icon-wrap {
        display: flex;
        width: 76px;
        height: 76px;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        border: 1px solid #bbf7d0;
        border-radius: 50%;
        background: #f0fdf4;
        color: #15803d;
        animation: la-modal-icon-pop .45s ease both;
    }

    .la-notification-icon-wrap.la-modal-error {
        border-color: #fecaca;
        background: #fef2f2;
        color: #b91c1c;
    }

    .dark .la-notification-icon-wrap {
        border-color: #166534;
        background: #052e16;
        color: #86efac;
    }

    .dark .la-notification-icon-wrap.la-modal-error {
        border-color: #991b1b;
        background: #450a0a;
        color: #fca5a5;
    }

    .la-notification-icon {
        width: 37px;
        height: 37px;
    }

    .la-notification-title {
        margin: 0;
        color: #1e293b;
        font-size: 20px;
        font-weight: 900;
        line-height: 1.4;
        letter-spacing: -.025em;
    }

    .dark .la-notification-title {
        color: #f1f5f9;
    }

    .la-notification-message {
        margin: 11px auto 0;
        max-width: 340px;
        color: #64748b;
        font-size: 13px;
        line-height: 1.8;
        overflow-wrap: anywhere;
    }

    .dark .la-notification-message {
        color: #94a3b8;
    }

    .la-notification-amount {
        margin: 20px 0 0;
        padding: 15px;
        border: 1px solid #bbf7d0;
        border-radius: 8px;
        background: #f0fdf4;
    }

    .dark .la-notification-amount {
        border-color: #166534;
        background: #052e16;
    }

    .la-notification-amount-label {
        color: #166534;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .06em;
        text-transform: uppercase;
    }

    .dark .la-notification-amount-label {
        color: #86efac;
    }

    .la-notification-amount-value {
        margin-top: 6px;
        color: #15803d;
        font-size: 23px;
        font-weight: 900;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    .dark .la-notification-amount-value {
        color: #bbf7d0;
    }

    .la-notification-action {
        display: inline-flex;
        width: 100%;
        min-height: 43px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin-top: 24px;
        padding: 11px 18px;
        border: 1px solid #1e3a8a;
        border-radius: 7px;
        background: #1e3a8a;
        color: #ffffff;
        font-size: 12px;
        font-weight: 850;
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease;
    }

    .la-notification-action:hover {
        border-color: #172f70;
        background: #172f70;
    }

    @keyframes la-modal-icon-pop {
        0% {
            opacity: 0;
            transform: scale(.65);
        }

        70% {
            opacity: 1;
            transform: scale(1.08);
        }

        100% {
            transform: scale(1);
        }
    }

    @media (max-width: 480px) {
        .la-notification-overlay {
            padding: 15px;
        }

        .la-notification-modal {
            padding: 28px 20px 22px;
            border-radius: 10px;
        }

        .la-notification-title {
            font-size: 18px;
        }

        .la-notification-icon-wrap {
            width: 66px;
            height: 66px;
            margin-bottom: 17px;
        }

        .la-notification-icon {
            width: 32px;
            height: 32px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .la-notification-overlay,
        .la-notification-modal,
        .la-notification-icon-wrap {
            transition: none;
            animation: none;
        }
    }
</style>

<div class="la-loan-page mx-auto max-w-7xl space-y-5">

    {{-- =========================================
         FINANCIAL OVERVIEW
         SINGLE COMBINED SUMMARY PANEL
    ========================================= --}}

    <section class="la-card la-financial-summary">

        {{-- Summary header --}}
        <div class="la-financial-summary-header">

            <div class="flex min-w-0 items-center gap-3">

                <div class="la-section-icon">
                    <i data-lucide="chart-no-axes-combined" class="h-4 w-4"></i>
                </div>

                <div class="min-w-0">

                    <h2 class="la-section-title">
                        Loan financial overview
                    </h2>

                    <p class="la-section-subtitle">
                        Principal, repayment position and outstanding amount
                    </p>

                </div>

            </div>

            <span class="la-badge la-badge-{{ $loanStatusStyle }}">
                {{ str_replace('_', ' ', $loanStatus) }}
            </span>

        </div>

        {{-- Main financial values --}}
        <div class="la-financial-summary-body">

            {{-- Highlighted outstanding balance --}}
            <div class="la-financial-primary">

                <p class="la-financial-primary-label">
                    Outstanding balance
                </p>

                <p class="la-financial-primary-value">
                    {{ $money($outstandingBalance) }}
                </p>

                <p class="la-financial-primary-caption">
                    Remaining amount on this loan account.
                </p>

                <div class="mt-4 flex flex-wrap items-center gap-2">

                    @if($overdueCount > 0)
                        <span class="la-badge la-badge-danger">
                            <i data-lucide="alert-circle" class="h-3 w-3"></i>
                            {{ $overdueCount }} overdue instalments
                        </span>
                    @else
                        <span class="la-badge la-badge-success">
                            <i data-lucide="check-circle" class="h-3 w-3"></i>
                            No overdue instalments
                        </span>
                    @endif

                </div>

            </div>

            {{-- Supporting financial metrics --}}
            <div class="la-financial-metrics">

                <div class="la-financial-metric">

                    <p class="la-financial-metric-label">
                        Principal disbursed
                    </p>

                    <p class="la-financial-metric-value">
                        {{ $money($loan->principal_amount) }}
                    </p>

                    <p class="la-financial-metric-caption">
                        Original loan amount
                    </p>

                </div>

                <div class="la-financial-metric">

                    <p class="la-financial-metric-label">
                        Total repayable
                    </p>

                    <p class="la-financial-metric-value">
                        {{ $money($loan->total_repayable) }}
                    </p>

                    <p class="la-financial-metric-caption">
                        Principal plus interest
                    </p>

                </div>

                <div class="la-financial-metric">

                    <p class="la-financial-metric-label">
                        Total collected
                    </p>

                    <p class="la-financial-metric-value la-success-text">
                        {{ $money($paid) }}
                    </p>

                    <p class="la-financial-metric-caption">
                        Payments allocated
                    </p>

                </div>

            </div>

        </div>

        {{-- Repayment progress inside the same summary panel --}}
        <div class="la-financial-progress">

            <div class="la-financial-progress-meta">

                <div>
                    <h3 class="la-financial-progress-title">
                        Repayment progress
                    </h3>

                    <p class="la-section-subtitle">
                        Collected amount compared with total scheduled repayment
                    </p>
                </div>

                <p class="la-financial-progress-percent">
                    {{ number_format($progress, 1) }}%
                </p>

            </div>

            <div class="la-progress-track">
                <div class="la-progress-fill"
                     style="width:{{ $progress }}%">
                </div>
            </div>

            <div class="la-financial-progress-footer">

                <span>
                    Collected:
                    <strong class="la-success-text">
                        {{ $money($paid) }}
                    </strong>
                </span>

                <span>
                    Remaining scheduled:
                    <strong style="color:var(--lr-text)">
                        {{ $money($remaining) }}
                    </strong>
                </span>

            </div>

        </div>

    </section>

    {{-- =========================================
         CUSTOMER AND ORGANISATION DETAILS
    ========================================= --}}

    <div class="grid grid-cols-1 items-start gap-5 xl:grid-cols-2">

        {{-- CUSTOMER INFORMATION --}}
        <section class="la-card la-section">

            <div class="la-section-heading">

                <div class="la-section-icon">
                    <i data-lucide="user-round" class="h-4 w-4"></i>
                </div>

                <div>
                    <h2 class="la-section-title">
                        Customer information
                    </h2>

                    <p class="la-section-subtitle">
                        Borrower account details
                    </p>
                </div>

            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">

                <div class="la-field">
                    <p class="la-field-label">Customer name</p>
                    <p class="la-field-value">
                        {{ $customerName ?: '—' }}
                    </p>
                </div>

                <div class="la-field">
                    <p class="la-field-label">Phone number</p>
                    <p class="la-field-value">
                        {{ $info($customer?->phone) }}
                    </p>
                </div>

                <div class="la-field">
                    <p class="la-field-label">National ID</p>
                    <p class="la-field-value">
                        {{ $info($customer?->national_id) }}
                    </p>
                </div>

                <div class="la-field">
                    <p class="la-field-label">Customer number</p>
                    <p class="la-field-value">
                        {{ $info($customer?->customer_number) }}
                    </p>
                </div>

                <div class="la-field">
                    <p class="la-field-label">Customer status</p>
                    <p class="la-field-value">
                        {{ filled($customer?->status) ? ucfirst($customer->status) : '—' }}
                    </p>
                </div>

                <div class="la-field">
                    <p class="la-field-label">Loan officer</p>
                    <p class="la-field-value">
                        {{ $info($loan->loanOfficer?->name) }}
                    </p>
                </div>

            </div>

        </section>

        {{-- ORGANISATIONAL DETAILS --}}
        <section class="la-card la-section">

            <div class="la-section-heading">

                <div class="la-section-icon">
                    <i data-lucide="building-2" class="h-4 w-4"></i>
                </div>

                <div>
                    <h2 class="la-section-title">
                        Organisational details
                    </h2>

                    <p class="la-section-subtitle">
                        Loan ownership and responsible office
                    </p>
                </div>

            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">

                <div class="la-field">
                    <p class="la-field-label">Region</p>
                    <p class="la-field-value">
                        {{ $info($branch?->area?->region?->name) }}
                    </p>
                </div>

                <div class="la-field">
                    <p class="la-field-label">Area</p>
                    <p class="la-field-value">
                        {{ $info($branch?->area?->name) }}
                    </p>
                </div>

                <div class="la-field">
                    <p class="la-field-label">Branch</p>
                    <p class="la-field-value">
                        {{ $info($branch?->name) }}
                    </p>
                </div>

                <div class="la-field">
                    <p class="la-field-label">Branch code</p>
                    <p class="la-field-value">
                        {{ $info($branch?->code) }}
                    </p>
                </div>

            </div>

        </section>

    </div>

    {{-- =========================================
         LOAN TERMS AND CALCULATION
    ========================================= --}}

    <section class="la-card la-section">

        <div class="la-section-heading">

            <div class="la-section-icon">
                <i data-lucide="file-text" class="h-4 w-4"></i>
            </div>

            <div>
                <h2 class="la-section-title">
                    Loan terms and calculation
                </h2>

                <p class="la-section-subtitle">
                    Approved loan structure and repayment terms
                </p>
            </div>

        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">

            <div class="la-field">
                <p class="la-field-label">Loan product</p>
                <p class="la-field-value">
                    {{ $info($product?->name) }}
                </p>
            </div>

            <div class="la-field">
                <p class="la-field-label">Interest rate</p>
                <p class="la-field-value">
                    {{ number_format((float) $loan->interest_rate, 2) }}%
                </p>
            </div>

            <div class="la-field">
                <p class="la-field-label">Interest method</p>
                <p class="la-field-value">
                    {{ filled($loan->interest_method) ? ucfirst(str_replace('_', ' ', $loan->interest_method)) : '—' }}
                </p>
            </div>

            <div class="la-field">
                <p class="la-field-label">Interest rate basis</p>
                <p class="la-field-value">
                    {{ filled($loan->interest_rate_basis) ? ucfirst(str_replace('_', ' ', $loan->interest_rate_basis)) : '—' }}
                </p>
            </div>

            <div class="la-field">
                <p class="la-field-label">Repayment frequency</p>
                <p class="la-field-value">
                    {{ filled($loan->repayment_frequency) ? ucfirst($loan->repayment_frequency) : '—' }}
                </p>
            </div>

            <div class="la-field">
                <p class="la-field-label">Repayment term</p>
                <p class="la-field-value">
                    {{ $loan->repayment_term ?? '—' }}
                    {{ filled($loan->repayment_frequency) ? ucfirst($loan->repayment_frequency) . ' instalments' : '' }}
                </p>
            </div>

            <div class="la-field">
                <p class="la-field-label">Total interest</p>
                <p class="la-field-value">
                    {{ $money($loan->total_interest) }}
                </p>
            </div>

            <div class="la-field">
                <p class="la-field-label">Instalment amount</p>
                <p class="la-field-value">
                    {{ $money($loan->installment_amount) }}
                </p>
            </div>

            <div class="la-field">
                <p class="la-field-label">First payment date</p>
                <p class="la-field-value">
                    {{ $loan->first_payment_date?->format('d M Y') ?? '—' }}
                </p>
            </div>

            <div class="la-field">
                <p class="la-field-label">Maturity date</p>
                <p class="la-field-value">
                    {{ $loan->maturity_date?->format('d M Y') ?? '—' }}
                </p>
            </div>

            <div class="la-field">
                <p class="la-field-label">Disbursement date</p>
                <p class="la-field-value">
                    {{ $loan->disbursed_at?->format('d M Y, H:i') ?? '—' }}
                </p>
            </div>

            <div class="la-field">
                <p class="la-field-label">Loan created</p>
                <p class="la-field-value">
                    {{ $loan->created_at?->format('d M Y') ?? '—' }}
                </p>
            </div>

        </div>

        {{-- Outstanding breakdown --}}
        <div class="la-divider mt-5 grid grid-cols-1 gap-3 pt-5 sm:grid-cols-3">

            <div class="la-soft-panel p-4">

                <p class="la-field-label">
                    Outstanding principal
                </p>

                <p class="mt-2 text-lg font-extrabold" style="color:var(--lr-text)">
                    {{ $money($loan->outstanding_principal) }}
                </p>

            </div>

            <div class="la-soft-panel p-4">

                <p class="la-field-label">
                    Outstanding interest
                </p>

                <p class="mt-2 text-lg font-extrabold" style="color:var(--lr-text)">
                    {{ $money($loan->outstanding_interest) }}
                </p>

            </div>

            <div class="la-soft-panel p-4">

                <p class="la-field-label">
                    Outstanding total
                </p>

                <p class="mt-2 text-lg font-extrabold la-warning-text">
                    {{ $money($loan->outstanding_balance) }}
                </p>

            </div>

        </div>

    </section>

    {{-- =========================================
         DISBURSEMENT RECORD
    ========================================= --}}

    <section class="la-card la-section">

        <div class="la-section-heading">

            <div class="la-section-icon">
                <i data-lucide="banknote" class="h-4 w-4"></i>
            </div>

            <div>
                <h2 class="la-section-title">
                    Disbursement record
                </h2>

                <p class="la-section-subtitle">
                    Actual release of loan funds
                </p>
            </div>

        </div>

        @if($disbursement)

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">

                <div class="la-field">
                    <p class="la-field-label">Disbursed amount</p>
                    <p class="la-field-value la-success-text">
                        {{ $money($disbursement->amount) }}
                    </p>
                </div>

                <div class="la-field">
                    <p class="la-field-label">Payment method</p>
                    <p class="la-field-value">
                        {{ filled($disbursement->payment_method) ? ucfirst(str_replace('_', ' ', $disbursement->payment_method)) : '—' }}
                    </p>
                </div>

                <div class="la-field">
                    <p class="la-field-label">Reference</p>
                    <p class="la-field-value break-all">
                        {{ $info($disbursement->reference) }}
                    </p>
                </div>

                <div class="la-field">
                    <p class="la-field-label">Released by</p>
                    <p class="la-field-value">
                        {{ $info($disbursement->disbursedBy?->name) }}
                    </p>
                </div>

                <div class="la-field">
                    <p class="la-field-label">Release date</p>
                    <p class="la-field-value">
                        {{ $disbursement->disbursed_at?->format('d M Y, H:i') ?? '—' }}
                    </p>
                </div>

                <div class="sm:col-span-2 lg:col-span-3 la-field">

                    <p class="la-field-label">
                        Notes
                    </p>

                    <p class="la-field-normal">
                        {{ $disbursement->notes ?: 'No disbursement notes recorded.' }}
                    </p>

                </div>

            </div>

        @else

            <div class="la-soft-panel px-5 py-8 text-center">

                <div class="mx-auto mb-3 flex h-10 w-10 items-center justify-center rounded-lg"
                     style="background:var(--lr-icon-bg);color:var(--lr-navy)">

                    <i data-lucide="wallet" class="h-5 w-5"></i>

                </div>

                <p class="text-xs font-extrabold" style="color:var(--lr-text)">
                    No disbursement record found
                </p>

                <p class="la-muted mt-1 text-[11px]">
                    This loan does not currently have a linked disbursement record.
                </p>

            </div>

        @endif

    </section>

    {{-- =========================================
         REPAYMENT SUMMARY
    ========================================= --}}

    <section class="la-card la-section">

        <div class="la-section-heading">

            <div class="la-section-icon">
                <i data-lucide="calendar-check" class="h-4 w-4"></i>
            </div>

            <div>
                <h2 class="la-section-title">
                    Repayment summary
                </h2>

                <p class="la-section-subtitle">
                    Performance based on the loan repayment schedule
                </p>
            </div>

        </div>

        <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">

            <div class="la-field">

                <p class="la-field-label">
                    Total instalments
                </p>

                <p class="mt-2 text-2xl font-extrabold" style="color:var(--lr-text)">
                    {{ $scheduleSummary['installments'] ?? 0 }}
                </p>

            </div>

            <div class="la-field">

                <p class="la-field-label">
                    Paid instalments
                </p>

                <p class="mt-2 text-2xl font-extrabold la-success-text">
                    {{ $scheduleSummary['paid_installments'] ?? 0 }}
                </p>

            </div>

            <div class="la-field">

                <p class="la-field-label">
                    Pending instalments
                </p>

                <p class="mt-2 text-2xl font-extrabold la-warning-text">
                    {{ $scheduleSummary['pending_installments'] ?? 0 }}
                </p>

            </div>

            <div class="la-field">

                <p class="la-field-label">
                    Overdue instalments
                </p>

                <p class="mt-2 text-2xl font-extrabold la-danger-text">
                    {{ $overdueCount }}
                </p>

            </div>

        </div>

    </section>

    {{-- =========================================
         REPAYMENT SCHEDULE
    ========================================= --}}

    <section class="la-card overflow-hidden">

        <div class="border-b p-5" style="border-color:var(--lr-border)">

            <div class="flex items-center gap-3">

                <div class="la-section-icon">
                    <i data-lucide="calendar-days" class="h-4 w-4"></i>
                </div>

                <div>
                    <h2 class="la-section-title">
                        Repayment schedule
                    </h2>

                    <p class="la-section-subtitle">
                        Instalment due dates, principal, interest and payment allocation
                    </p>
                </div>

            </div>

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

                            $scheduleStatus = $schedule->status ?? 'pending';

                            $isScheduleOverdue =
                                $schedule->due_date
                                && $schedule->due_date->lt(today())
                                && in_array($scheduleStatus, ['pending', 'partial']);

                            $scheduleStyle = $isScheduleOverdue
                                ? 'danger'
                                : ($scheduleStatusStyles[$scheduleStatus] ?? 'neutral');
                        @endphp

                        <tr>

                            <td class="font-extrabold">
                                {{ $schedule->installment_number }}
                            </td>

                            <td>

                                <span class="{{ $isScheduleOverdue ? 'la-danger-text font-extrabold' : '' }}">
                                    {{ $schedule->due_date?->format('d M Y') ?? '—' }}
                                </span>

                                @if($isScheduleOverdue)
                                    <span class="la-danger-text mt-1 block text-[9px] font-extrabold uppercase">
                                        Overdue
                                    </span>
                                @endif

                            </td>

                            <td class="text-right">
                                {{ $money($schedule->principal_due) }}
                            </td>

                            <td class="text-right">
                                {{ $money($schedule->interest_due) }}
                            </td>

                            <td class="text-right font-bold">
                                {{ $money($schedule->total_due) }}
                            </td>

                            <td class="text-right font-bold la-success-text">
                                {{ $money($schedule->total_paid) }}
                            </td>

                            <td class="text-right font-bold">
                                {{ $money($scheduleBalance) }}
                            </td>

                            <td>

                                <span class="la-badge la-badge-{{ $scheduleStyle }}">
                                    {{ $isScheduleOverdue ? 'overdue' : str_replace('_', ' ', $scheduleStatus) }}
                                </span>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="la-empty">

                                <i data-lucide="calendar-days"
                                   class="mx-auto mb-2 h-6 w-6 opacity-50"></i>

                                <p class="text-xs font-bold">
                                    No repayment schedule available
                                </p>

                                <p class="mt-1 text-[11px]">
                                    No repayment schedule has been generated for this loan.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

    {{-- =========================================
         APPROVAL HISTORY
    ========================================= --}}

    <section class="la-card la-section">

        <div class="la-section-heading">

            <div class="la-section-icon">
                <i data-lucide="shield-check" class="h-4 w-4"></i>
            </div>

            <div>
                <h2 class="la-section-title">
                    Approval history
                </h2>

                <p class="la-section-subtitle">
                    Recorded decisions for the originating application
                </p>
            </div>

        </div>

        @if($application && $application->approvals->isNotEmpty())

            <div class="space-y-3">

                @foreach($application->approvals->sortBy('created_at') as $approval)

                    <div class="la-history-item">

                        <div class="la-history-icon">
                            <i data-lucide="check-check" class="h-4 w-4"></i>
                        </div>

                        <div class="la-history-content">

                            <div class="flex flex-wrap items-center justify-between gap-2">

                                <p class="text-xs font-extrabold capitalize"
                                   style="color:var(--lr-text)">

                                    {{ str_replace('_', ' ', $approval->stage) }}

                                </p>

                                <span class="la-badge la-badge-{{ ($approval->decision ?? '') === 'approved' ? 'success' : (($approval->decision ?? '') === 'rejected' ? 'danger' : 'neutral') }}">

                                    {{ $approval->decision ?? '—' }}

                                </span>

                            </div>

                            <p class="la-muted mt-2 text-[11px]">

                                {{ $approval->approver?->name ?? 'Approver unavailable' }}

                                <span class="mx-1">·</span>

                                {{ $approval->decided_at?->format('d M Y, H:i') ?? 'Not recorded' }}

                            </p>

                            @if($approval->comments)

                                <p class="mt-2 text-xs leading-5"
                                   style="color:var(--lr-text)">

                                    {{ $approval->comments }}

                                </p>

                            @endif

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="la-soft-panel p-5 text-center">

                <div class="mx-auto mb-3 flex h-10 w-10 items-center justify-center rounded-lg"
                     style="background:var(--lr-icon-bg);color:var(--lr-navy)">

                    <i data-lucide="shield-check" class="h-5 w-5"></i>

                </div>

                <p class="text-xs font-extrabold" style="color:var(--lr-text)">
                    No approval records
                </p>

                <p class="la-muted mt-1 text-[11px]">
                    No approval records are linked to this loan.
                </p>

            </div>

        @endif

        {{-- Audit activity --}}
        @if($application && $application->approvalLogs->isNotEmpty())

            <div class="la-divider mt-6 pt-5">

                <div class="mb-4 flex items-center gap-2">

                    <div class="la-section-icon">
                        <i data-lucide="history" class="h-4 w-4"></i>
                    </div>

                    <div>
                        <h3 class="text-xs font-extrabold" style="color:var(--lr-text)">
                            Audit activity
                        </h3>

                        <p class="la-section-subtitle">
                            Application approval audit trail
                        </p>
                    </div>

                </div>

                <div class="space-y-3">

                    @foreach($application->approvalLogs->sortBy('performed_at') as $log)

                        <div class="la-history-content">

                            <div class="flex flex-wrap items-center justify-between gap-2">

                                <p class="text-xs font-bold capitalize"
                                   style="color:var(--lr-text)">

                                    {{ str_replace('_', ' ', $log->action) }}

                                    <span class="font-medium" style="color:var(--lr-muted)">
                                        · {{ str_replace('_', ' ', $log->stage) }}
                                    </span>

                                </p>

                                <span class="la-muted text-[10px]">
                                    {{ $log->performed_at?->format('d M Y, H:i') ?? '—' }}
                                </span>

                            </div>

                            <p class="la-muted mt-2 text-[11px]">
                                By {{ $log->performedBy?->name ?? 'User unavailable' }}
                            </p>

                            @if($log->comments)

                                <p class="mt-2 text-xs leading-5"
                                   style="color:var(--lr-text)">

                                    {{ $log->comments }}

                                </p>

                            @endif

                        </div>

                    @endforeach

                </div>

            </div>

        @endif

    </section>

</div>

{{-- =========================================
     FLASH NOTIFICATION MODAL
========================================= --}}

@if($modalMessage)

    <div
        id="laNotificationOverlay"
        class="la-notification-overlay"
        role="presentation"
        aria-hidden="true"
    >

        <div
            id="laNotificationModal"
            class="la-notification-modal"
            role="dialog"
            aria-modal="true"
            aria-labelledby="laNotificationTitle"
            aria-describedby="laNotificationMessage"
            tabindex="-1"
        >

            <button
                type="button"
                id="laNotificationClose"
                class="la-notification-close"
                aria-label="Close notification"
            >
                <i data-lucide="x" class="h-4 w-4"></i>
            </button>

            <div class="la-notification-icon-wrap {{ $modalType === 'error' ? 'la-modal-error' : '' }}">

                @if($modalType === 'error')
                    <i data-lucide="x-circle" class="la-notification-icon"></i>
                @else
                    <i data-lucide="check-check" class="la-notification-icon"></i>
                @endif

            </div>

            <h2 id="laNotificationTitle" class="la-notification-title">
                {{ $modalTitle }}
            </h2>

            <p id="laNotificationMessage" class="la-notification-message">
                {{ $modalMessage }}
            </p>

            @if($modalType === 'success' && $modalAmount !== null)
                <div class="la-notification-amount">

                    <p class="la-notification-amount-label">
                        Disbursed amount
                    </p>

                    <p class="la-notification-amount-value">
                        {{ $money($modalAmount) }}
                    </p>

                </div>
            @endif

            <button
                type="button"
                id="laNotificationAction"
                class="la-notification-action"
            >
                <i data-lucide="check" class="h-4 w-4"></i>
                Continue to loan details
            </button>

        </div>

    </div>

@endif

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const overlay = document.getElementById('laNotificationOverlay');
        const modal = document.getElementById('laNotificationModal');
        const closeButton = document.getElementById('laNotificationClose');
        const actionButton = document.getElementById('laNotificationAction');

        if (!overlay || !modal) {
            return;
        }

        let previousFocus = document.activeElement;

        function closeNotification() {
            overlay.classList.remove('la-modal-visible');
            overlay.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';

            if (previousFocus && typeof previousFocus.focus === 'function') {
                previousFocus.focus();
            }
        }

        function openNotification() {
            overlay.classList.add('la-modal-visible');
            overlay.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';

            modal.focus();
        }

        if (closeButton) {
            closeButton.addEventListener('click', closeNotification);
        }

        if (actionButton) {
            actionButton.addEventListener('click', closeNotification);
        }

        overlay.addEventListener('click', function (event) {
            if (event.target === overlay) {
                closeNotification();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && overlay.classList.contains('la-modal-visible')) {
                closeNotification();
            }
        });

        openNotification();
    });
</script>

@endsection