
@extends('layouts.app')

@section('title', 'My Loan Applications')

@section('content')

@php
    $statusStyles = [
        'draft' => 'draft',
        'returned' => 'returned',
        'submitted' => 'submitted',
        'pending_branch_approval' => 'branch',
        'pending_regional_approval' => 'regional',
        'pending_super_admin_approval' => 'final',
        'approved' => 'approved',
        'rejected' => 'rejected',
        'disbursed' => 'disbursed',
    ];

    $statusLabels = [
        'pending_branch_approval' => 'Branch Approval',
        'pending_regional_approval' => 'Regional Approval',
        'pending_super_admin_approval' => 'Final Approval',
    ];

    $money = fn ($value) => 'KES ' . number_format((float) ($value ?? 0), 2);

    /*
    |--------------------------------------------------------------------------
    | Notification modal data
    |--------------------------------------------------------------------------
    | Validation errors take priority over flashed messages.
    | Error messages take priority over success messages.
    */

    $maModalMessages = [];
    $maModalType = 'info';
    $maModalTitle = 'Notification';
    $maModalSubtitle = 'Here is an update regarding your loan applications.';
    $maModalEyebrow = 'INFORMATION';

    if (session('success')) {
        $maModalMessages[] = [
            'type' => 'success',
            'message' => (string) session('success'),
        ];

        $maModalType = 'success';
        $maModalTitle = 'Action completed successfully';
        $maModalSubtitle = 'Your request has been processed successfully.';
        $maModalEyebrow = 'SUCCESS';
    }

    if (session('status') && !session('success')) {
        $maModalMessages[] = [
            'type' => 'success',
            'message' => (string) session('status'),
        ];

        $maModalType = 'success';
        $maModalTitle = 'Action completed successfully';
        $maModalSubtitle = 'Your request has been processed successfully.';
        $maModalEyebrow = 'SUCCESS';
    }

    if (session('error') || session('danger')) {
        $maModalMessages = [[
            'type' => 'error',
            'message' => (string) (session('error') ?: session('danger')),
        ]];

        $maModalType = 'error';
        $maModalTitle = 'Action could not be completed';
        $maModalSubtitle = 'Something prevented your request from being processed.';
        $maModalEyebrow = 'ERROR';
    }

    if (session('warning')) {
        $maModalMessages[] = [
            'type' => 'warning',
            'message' => (string) session('warning'),
        ];

        if ($maModalType !== 'error') {
            $maModalType = 'warning';
            $maModalTitle = 'Please review this message';
            $maModalSubtitle = 'Your attention may be required before proceeding.';
            $maModalEyebrow = 'ATTENTION';
        }
    }

    if (session('info')) {
        $maModalMessages[] = [
            'type' => 'info',
            'message' => (string) session('info'),
        ];

        if (!in_array($maModalType, ['error', 'warning', 'success'], true)) {
            $maModalType = 'info';
            $maModalTitle = 'Information';
            $maModalSubtitle = 'Here is an update regarding your loan applications.';
            $maModalEyebrow = 'INFORMATION';
        }
    }

    if ($errors->any()) {
        $maModalMessages = [];

        foreach ($errors->all() as $error) {
            $maModalMessages[] = [
                'type' => 'error',
                'message' => (string) $error,
            ];
        }

        $maModalType = 'error';
        $maModalTitle = 'Please review the following errors';
        $maModalSubtitle = 'Check the details below and correct any issues.';
        $maModalEyebrow = 'VALIDATION ERROR';
    }

    $maModalOpen = count($maModalMessages) > 0;
@endphp

<style>
    .my-applications-page {
        --ma-navy: #1e3a8a;
        --ma-navy-dark: #172f70;
        --ma-text: #243653;
        --ma-muted: #526987;
        --ma-border: #d6dfed;
        --ma-surface: #ffffff;
        --ma-subtle: #f3f6fc;
        --ma-focus: #1e3a8a;
        --ma-radius: 8px;
        color: var(--ma-text);
    }

    .my-applications-page,
    .my-applications-page * {
        box-sizing: border-box;
    }

    .my-applications-page [x-cloak] {
        display: none !important;
    }

    .my-applications-page .ma-card {
        min-width: 0;
        background: var(--ma-surface);
        border: 1px solid var(--ma-border);
        border-radius: var(--ma-radius);
        box-shadow: none !important;
    }

    .my-applications-page .ma-eyebrow {
        color: var(--ma-navy);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .11em;
        text-transform: uppercase;
    }

    .my-applications-page .ma-heading {
        color: var(--ma-text);
        font-size: 24px;
        line-height: 1.3;
        font-weight: 800;
        letter-spacing: -.65px;
    }

    .my-applications-page .ma-subtitle {
        color: var(--ma-muted);
        font-size: 13px;
        line-height: 1.6;
    }

    .my-applications-page .ma-section-title {
        color: var(--ma-text);
        font-size: 15px;
        font-weight: 800;
        letter-spacing: -.2px;
    }

    .my-applications-page .ma-muted {
        color: var(--ma-muted);
    }

    /* Buttons */

    .my-applications-page .ma-btn {
        display: inline-flex;
        min-height: 38px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 0 13px;
        border: 1px solid var(--ma-border);
        border-radius: var(--ma-radius);
        background: var(--ma-surface);
        color: var(--ma-text);
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
        box-shadow: none !important;
        transition: background-color .15s ease, border-color .15s ease, color .15s ease;
    }

    .my-applications-page .ma-btn:hover {
        background: var(--ma-subtle);
        border-color: #aab7c8;
        color: var(--ma-navy);
    }

    .my-applications-page .ma-btn-primary {
        background: var(--ma-navy);
        border-color: var(--ma-navy);
        color: #fff;
    }

    .my-applications-page .ma-btn-primary:hover {
        background: var(--ma-navy-dark);
        border-color: var(--ma-navy-dark);
        color: #fff;
    }

    .my-applications-page .ma-btn:focus-visible,
    .my-applications-page .ma-view-btn:focus-visible {
        outline: 2px solid var(--ma-focus);
        outline-offset: 2px;
    }

    /* Statistics */

    .my-applications-page .ma-stat {
        padding: 17px;
        transition: border-color .15s ease;
    }

    .my-applications-page .ma-stat:hover {
        border-color: #aebdd4;
    }

    .my-applications-page .ma-stat-label {
        color: var(--ma-muted);
        font-size: 12px;
        font-weight: 700;
    }

    .my-applications-page .ma-stat-value {
        margin-top: 13px;
        color: var(--ma-text);
        font-size: 27px;
        line-height: 1.2;
        font-weight: 800;
        letter-spacing: -.7px;
    }

    .my-applications-page .ma-stat-icon {
        display: flex;
        width: 36px;
        height: 36px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border: 1px solid #dce6f7;
        border-radius: 7px;
        background: #eff4ff;
        color: var(--ma-navy);
    }

    .my-applications-page .ma-stat-icon.amber {
        background: #fffbeb;
        border-color: #f8e7b5;
        color: #b45309;
    }

    .my-applications-page .ma-stat-icon.blue {
        background: #eff6ff;
        border-color: #bfdbfe;
        color: #2563eb;
    }

    /* Filters and search */

    .my-applications-page .ma-filter-label {
        display: block;
        margin-bottom: 6px;
        color: var(--ma-muted);
        font-size: 11px;
        font-weight: 800;
    }

    .my-applications-page .ma-input {
        display: block;
        width: 100%;
        min-width: 0;
        height: 40px;
        padding: 0 11px;
        border: 1px solid var(--ma-border);
        border-radius: var(--ma-radius);
        background: var(--ma-surface);
        color: var(--ma-text);
        font-size: 12px;
        font-weight: 500;
        outline: none;
        box-shadow: none !important;
        transition: border-color .15s ease, background-color .15s ease;
    }

    .my-applications-page .ma-input::placeholder {
        color: #94a3b8;
        font-weight: 400;
    }

    .my-applications-page .ma-input:hover {
        border-color: #94a3b8;
    }

    .my-applications-page .ma-input:focus,
    .my-applications-page .ma-input:focus-visible {
        border: 2px solid var(--ma-focus) !important;
        padding-left: 10px;
        outline: none !important;
        box-shadow: none !important;
    }

    .my-applications-page .ma-search-wrap {
        position: relative;
        width: 100%;
        min-width: 0;
    }

    .my-applications-page .ma-search-icon {
        position: absolute;
        z-index: 2;
        top: 50%;
        left: 13px;
        width: 15px;
        height: 15px;
        transform: translateY(-50%);
        color: #94a3b8;
        pointer-events: none;
    }

    .my-applications-page .ma-search-input {
        padding-left: 42px !important;
        padding-right: 12px !important;
    }

    .my-applications-page .ma-search-input:focus,
    .my-applications-page .ma-search-input:focus-visible {
        padding-left: 41px !important;
    }

    /* Search and action layout */

    .my-applications-page .ma-filter-row {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        align-items: end;
        gap: 14px;
        width: 100%;
    }

    .my-applications-page .ma-search-field {
        min-width: 0;
        width: 100%;
    }

    .my-applications-page .ma-book-action {
        display: flex;
        align-items: flex-end;
        justify-content: flex-end;
    }

    .my-applications-page .ma-book-action .ma-btn {
        min-height: 40px;
        padding-right: 17px;
        padding-left: 17px;
    }

    /* Table */

    .my-applications-page .ma-table-wrap {
        width: 100%;
        overflow-x: auto;
        scrollbar-width: thin;
        scrollbar-color: #b8c7dc #f1f5fb;
    }

    .my-applications-page .ma-table {
        width: 100%;
        min-width: 1250px;
        border-collapse: separate;
        border-spacing: 0;
        text-align: left;
    }

    .my-applications-page .ma-table thead th {
        padding: 12px 13px;
        background: #e4eaf6;
        border-top: 1px solid #cbd5e8;
        border-bottom: 1px solid #c3cee3;
        color: #1e3a8a;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .055em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .my-applications-page .ma-table tbody tr {
        background: #f3f6fc;
        transition: background-color .12s ease;
    }

    .my-applications-page .ma-table tbody tr:nth-child(even) {
        background: #eaf0fa;
    }

    .my-applications-page .ma-table tbody tr:hover {
        background: #dce7f8;
    }

    .my-applications-page .ma-table tbody td {
        padding: 13px;
        border-bottom: 1px solid #d6dfed;
        color: #243653;
        font-size: 11px;
        font-weight: 500;
        vertical-align: middle;
        white-space: nowrap;
    }

    .my-applications-page .ma-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .my-applications-page .ma-primary-text {
        color: var(--ma-navy);
        font-size: 12px;
        font-weight: 800;
    }

    .my-applications-page .ma-secondary-text {
        margin-top: 4px;
        color: #64748b;
        font-size: 11px;
        font-weight: 500;
    }

    .my-applications-page .ma-table-value {
        color: #243653;
        font-size: 11px;
        font-weight: 600;
    }

    .my-applications-page .ma-id-value {
        color: #1e3a8a;
        font-size: 11px;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
    }

    .my-applications-page .ma-app-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 62px;
        padding: 6px 8px;
        border: 1px solid #cbd8ef;
        border-radius: 5px;
        background: #eff4ff;
        color: #1e3a8a;
        font-size: 11px;
        font-weight: 900;
        letter-spacing: .08em;
    }

    /* Status */

    .my-applications-page .ma-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 9px;
        border: 1px solid transparent;
        border-radius: 5px;
        font-size: 10px;
        font-weight: 800;
        line-height: 1.4;
        white-space: nowrap;
    }

    .my-applications-page .ma-status.draft {
        background: #f1f5f9;
        border-color: #e2e8f0;
        color: #475569;
    }

    .my-applications-page .ma-status.returned {
        background: #fffbeb;
        border-color: #fde68a;
        color: #92400e;
    }

    .my-applications-page .ma-status.submitted,
    .my-applications-page .ma-status.branch {
        background: #eff6ff;
        border-color: #bfdbfe;
        color: #1d4ed8;
    }

    .my-applications-page .ma-status.regional {
        background: #eef2ff;
        border-color: #c7d2fe;
        color: #4338ca;
    }

    .my-applications-page .ma-status.final {
        background: #faf5ff;
        border-color: #e9d5ff;
        color: #7e22ce;
    }

    .my-applications-page .ma-status.approved {
        background: #ecfdf5;
        border-color: #bbf7d0;
        color: #047857;
    }

    .my-applications-page .ma-status.rejected {
        background: #fff1f2;
        border-color: #fecdd3;
        color: #be123c;
    }

    .my-applications-page .ma-status.disbursed {
        background: #f0fdfa;
        border-color: #99f6e4;
        color: #0f766e;
    }

    /* View action */

    .my-applications-page .ma-view-btn {
        display: inline-flex;
        min-height: 33px;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 0 11px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        background: #fff;
        color: #1e3a8a;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
        transition: background-color .15s ease, border-color .15s ease;
    }

    .my-applications-page .ma-view-btn:hover {
        background: #eff4ff;
        border-color: #9fb2d5;
    }

    /* Empty state */

    .my-applications-page .ma-empty-icon {
        display: flex;
        width: 48px;
        height: 48px;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        border: 1px solid #dbe4f0;
        border-radius: 8px;
        background: #f1f5fb;
        color: var(--ma-navy);
    }

    .my-applications-page nav[role="navigation"] {
        font-size: 12px;
    }

    .my-applications-page nav[role="navigation"] a,
    .my-applications-page nav[role="navigation"] span {
        box-shadow: none !important;
    }

    /* Dark mode */

    .dark .my-applications-page {
        --ma-text: #e2eaf6;
        --ma-muted: #a8b8d0;
        --ma-border: #34445e;
        --ma-surface: #17243a;
        --ma-subtle: #1b2940;
        --ma-focus: #93b4ff;
        color: var(--ma-text);
    }

    .dark .my-applications-page .ma-eyebrow {
        color: #93b4f5;
    }

    .dark .my-applications-page .ma-btn {
        background: #1e293b;
        border-color: #475569;
        color: #cbd5e1;
    }

    .dark .my-applications-page .ma-btn:hover {
        background: #26354b;
        border-color: #64748b;
        color: #fff;
    }

    .dark .my-applications-page .ma-btn-primary {
        background: #1e3a8a;
        border-color: #3659a5;
        color: #fff;
    }

    .dark .my-applications-page .ma-btn-primary:hover {
        background: #25499e;
    }

    .dark .my-applications-page .ma-stat-icon {
        background: #243552;
        border-color: #344b70;
        color: #a9c5ff;
    }

    .dark .my-applications-page .ma-stat-icon.amber {
        background: #45351e;
        border-color: #6b4b24;
        color: #fcd34d;
    }

    .dark .my-applications-page .ma-stat-icon.blue {
        background: #1d3557;
        border-color: #31527d;
        color: #93c5fd;
    }

    .dark .my-applications-page .ma-filter-label {
        color: #cbd5e1;
    }

    .dark .my-applications-page .ma-input {
        background: #111c2e;
        border-color: #475569;
        color: #e2e8f0;
    }

    .dark .my-applications-page .ma-input::placeholder {
        color: #64748b;
    }

    .dark .my-applications-page .ma-input:focus,
    .dark .my-applications-page .ma-input:focus-visible {
        border-color: #93b4ff !important;
    }

    .dark .my-applications-page .ma-search-icon {
        color: #94a3b8;
    }

    .dark .my-applications-page .ma-table-wrap {
        scrollbar-color: #475569 #172033;
    }

    .dark .my-applications-page .ma-table thead th {
        background: #172b50;
        border-color: #334155;
        color: #dbe5f4;
    }

    .dark .my-applications-page .ma-table tbody tr {
        background: #1b2940;
    }

    .dark .my-applications-page .ma-table tbody tr:nth-child(even) {
        background: #202f49;
    }

    .dark .my-applications-page .ma-table tbody tr:hover {
        background: #2a4063;
    }

    .dark .my-applications-page .ma-table tbody td {
        border-color: #34445e;
        color: #dbe5f4;
    }

    .dark .my-applications-page .ma-primary-text,
    .dark .my-applications-page .ma-id-value {
        color: #93b4f5;
    }

    .dark .my-applications-page .ma-secondary-text {
        color: #94a3b8;
    }

    .dark .my-applications-page .ma-table-value {
        color: #e2e8f0;
    }

    .dark .my-applications-page .ma-app-number {
        background: #243552;
        border-color: #3c5275;
        color: #a9c5ff;
    }

    .dark .my-applications-page .ma-status.draft {
        background: #29364a;
        border-color: #475569;
        color: #cbd5e1;
    }

    .dark .my-applications-page .ma-status.returned {
        background: #45351e;
        border-color: #6b4b24;
        color: #fcd34d;
    }

    .dark .my-applications-page .ma-status.submitted,
    .dark .my-applications-page .ma-status.branch {
        background: #1d3557;
        border-color: #31527d;
        color: #93c5fd;
    }

    .dark .my-applications-page .ma-status.regional {
        background: #302b5b;
        border-color: #4b4380;
        color: #c4b5fd;
    }

    .dark .my-applications-page .ma-status.final {
        background: #42245b;
        border-color: #633b82;
        color: #e9d5ff;
    }

    .dark .my-applications-page .ma-status.approved {
        background: #153b32;
        border-color: #245b49;
        color: #6ee7b7;
    }

    .dark .my-applications-page .ma-status.rejected {
        background: #482632;
        border-color: #713448;
        color: #fda4af;
    }

    .dark .my-applications-page .ma-status.disbursed {
        background: #123b3a;
        border-color: #1e6260;
        color: #5eead4;
    }

    .dark .my-applications-page .ma-view-btn {
        background: #1e293b;
        border-color: #475569;
        color: #a9c5ff;
    }

    .dark .my-applications-page .ma-view-btn:hover {
        background: #263a5b;
        border-color: #647da5;
    }

    .dark .my-applications-page .ma-empty-icon {
        background: #202d43;
        border-color: #334155;
        color: #93b4f5;
    }

    @media (max-width: 640px) {
        .my-applications-page .ma-filter-row {
            grid-template-columns: minmax(0, 1fr);
            gap: 12px;
        }

        .my-applications-page .ma-book-action {
            justify-content: stretch;
        }

        .my-applications-page .ma-book-action .ma-btn {
            width: 100%;
        }
    }

    /* =========================================================
       SAVINGS ACCOUNT STYLE FEEDBACK MODAL
       ========================================================= */

    .ma-notice-overlay {
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(8, 17, 35, .68);
        backdrop-filter: blur(5px);
        -webkit-backdrop-filter: blur(5px);
        animation: ma-notice-overlay-in .2s ease-out;
    }

    .ma-notice-dialog {
        position: relative;
        width: 100%;
        max-width: 460px;
        max-height: min(88vh, 700px);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        background: #fff;
        color: #243653;
        border: 1px solid #d6dfed;
        border-radius: 13px;
        box-shadow: 0 24px 70px rgba(15, 23, 42, .24) !important;
        outline: none;
        animation: ma-notice-dialog-in .28s cubic-bezier(.2, .7, .2, 1);
    }

    .ma-notice-topline {
        height: 4px;
        width: 100%;
        flex-shrink: 0;
        background: #1e3a8a;
    }

    .ma-notice-dialog.ma-notice-success .ma-notice-topline {
        background: #059669;
    }

    .ma-notice-dialog.ma-notice-error .ma-notice-topline {
        background: #e11d48;
    }

    .ma-notice-dialog.ma-notice-warning .ma-notice-topline {
        background: #d97706;
    }

    .ma-notice-dialog.ma-notice-info .ma-notice-topline {
        background: #2563eb;
    }

    .ma-notice-header {
        display: flex;
        align-items: flex-start;
        justify-content: center;
        gap: 14px;
        padding: 24px 23px 20px;
        border-bottom: 1px solid #e2e8f0;
    }

    .ma-notice-heading-wrap {
        flex: 1;
        min-width: 0;
        padding-top: 1px;
    }

    .ma-notice-eyebrow {
        margin-bottom: 5px;
        color: #1e3a8a;
        font-size: 9px;
        font-weight: 900;
        letter-spacing: .13em;
        text-transform: uppercase;
    }

    .ma-notice-title {
        margin: 0;
        color: #243653;
        font-size: 17px;
        font-weight: 850;
        line-height: 1.4;
        letter-spacing: -.35px;
        overflow-wrap: anywhere;
    }

    .ma-notice-subtitle {
        margin-top: 5px;
        color: #64748b;
        font-size: 11px;
        line-height: 1.55;
    }

    .ma-notice-body {
        padding: 20px 23px 23px;
        overflow-y: auto;
        overscroll-behavior: contain;
    }

    .ma-notice-message-list {
        display: flex;
        flex-direction: column;
        gap: 11px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .ma-notice-message {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 11px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #f8fafc;
        color: #334155;
        font-size: 12px;
        line-height: 1.65;
        overflow-wrap: anywhere;
    }

    .ma-notice-message-icon {
        width: 16px;
        height: 16px;
        flex: 0 0 16px;
        margin-top: 2px;
        color: #64748b;
    }

    .ma-notice-message-icon svg {
        width: 16px;
        height: 16px;
    }

    .ma-notice-dialog.ma-notice-success .ma-notice-message {
        background: #f0fdf4;
        border-color: #dcfce7;
    }

    .ma-notice-dialog.ma-notice-success .ma-notice-message-icon {
        color: #059669;
    }

    .ma-notice-dialog.ma-notice-error .ma-notice-message {
        background: #fff1f2;
        border-color: #ffe4e6;
    }

    .ma-notice-dialog.ma-notice-error .ma-notice-message-icon {
        color: #e11d48;
    }

    .ma-notice-dialog.ma-notice-warning .ma-notice-message {
        background: #fffbeb;
        border-color: #fef3c7;
    }

    .ma-notice-dialog.ma-notice-warning .ma-notice-message-icon {
        color: #d97706;
    }

    .ma-notice-dialog.ma-notice-info .ma-notice-message {
        background: #eff6ff;
        border-color: #dbeafe;
    }

    .ma-notice-dialog.ma-notice-info .ma-notice-message-icon {
        color: #2563eb;
    }

    .ma-notice-footer {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        padding: 16px 23px;
        border-top: 1px solid #e2e8f0;
        background: #f8fafc;
        flex-shrink: 0;
    }

    .ma-notice-button {
        display: inline-flex;
        min-width: 125px;
        min-height: 39px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 0 19px;
        border: 1px solid #1e3a8a;
        border-radius: 7px;
        background: #1e3a8a;
        color: #fff;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease, transform .15s ease;
    }

    .ma-notice-button:hover {
        background: #172f70;
        border-color: #172f70;
    }

    .ma-notice-button:active {
        transform: translateY(1px);
    }

    .ma-notice-button:focus-visible {
        outline: 2px solid #1e3a8a;
        outline-offset: 3px;
    }

    /* Success icon */

    .ma-notice-success-icon {
        position: relative;
        display: flex;
        width: 76px;
        height: 76px;
        flex: 0 0 76px;
        align-items: center;
        justify-content: center;
        margin: 0 auto 14px;
        border: 1px solid #bbf7d0;
        border-radius: 50%;
        background: #ecfdf5;
        color: #059669;
        animation: ma-success-pop .45s cubic-bezier(.2, .7, .2, 1);
    }

    .ma-notice-success-icon svg {
        width: 38px;
        height: 38px;
        stroke-width: 2.5;
        animation: ma-success-check .5s ease-out .1s both;
    }

    .ma-notice-success-header {
        display: block;
        text-align: center;
    }

    .ma-notice-success-header .ma-notice-heading-wrap {
        width: 100%;
    }

    .ma-notice-success-header .ma-notice-eyebrow {
        color: #059669;
    }

    /* Success confetti */

    .ma-notice-confetti {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        overflow: visible;
        pointer-events: none;
    }

    .ma-notice-confetti span {
        position: absolute;
        top: 12%;
        left: 50%;
        width: 7px;
        height: 11px;
        border-radius: 2px;
        opacity: 0;
        animation: ma-confetti-burst .85s ease-out forwards;
    }

    .ma-notice-confetti span:nth-child(1) {
        background: #10b981;
        --ma-confetti-x: -46px;
        --ma-confetti-y: -30px;
        transform: rotate(20deg);
    }

    .ma-notice-confetti span:nth-child(2) {
        background: #60a5fa;
        --ma-confetti-x: 42px;
        --ma-confetti-y: -35px;
        animation-delay: .03s;
        transform: rotate(55deg);
    }

    .ma-notice-confetti span:nth-child(3) {
        background: #fbbf24;
        --ma-confetti-x: -58px;
        --ma-confetti-y: 18px;
        animation-delay: .07s;
        transform: rotate(75deg);
    }

    .ma-notice-confetti span:nth-child(4) {
        background: #34d399;
        --ma-confetti-x: 55px;
        --ma-confetti-y: 16px;
        animation-delay: .02s;
        transform: rotate(35deg);
    }

    .ma-notice-confetti span:nth-child(5) {
        background: #818cf8;
        --ma-confetti-x: -22px;
        --ma-confetti-y: -50px;
        animation-delay: .05s;
        transform: rotate(90deg);
    }

    .ma-notice-confetti span:nth-child(6) {
        background: #fb7185;
        --ma-confetti-x: 24px;
        --ma-confetti-y: -48px;
        animation-delay: .08s;
        transform: rotate(10deg);
    }

    .ma-notice-confetti span:nth-child(7) {
        background: #f59e0b;
        --ma-confetti-x: -65px;
        --ma-confetti-y: -5px;
        animation-delay: .04s;
        transform: rotate(50deg);
    }

    .ma-notice-confetti span:nth-child(8) {
        background: #38bdf8;
        --ma-confetti-x: 65px;
        --ma-confetti-y: -7px;
        animation-delay: .06s;
        transform: rotate(80deg);
    }

    /* Error icon */

    .ma-notice-error-icon {
        display: flex;
        width: 76px;
        height: 76px;
        flex: 0 0 76px;
        align-items: center;
        justify-content: center;
        margin: 0 auto 14px;
        border: 1px solid #fecdd3;
        border-radius: 50%;
        background: #fff1f2;
        color: #e11d48;
        animation: ma-error-pop .35s ease-out;
    }

    .ma-notice-error-icon svg {
        width: 36px;
        height: 36px;
        stroke-width: 2.3;
    }

    .ma-notice-error-header {
        display: block;
        text-align: center;
    }

    .ma-notice-error-header .ma-notice-heading-wrap {
        width: 100%;
    }

    .ma-notice-error-header .ma-notice-eyebrow {
        color: #e11d48;
    }

    /* Warning and info icons */

    .ma-notice-general-icon {
        display: flex;
        width: 60px;
        height: 60px;
        flex: 0 0 60px;
        align-items: center;
        justify-content: center;
        margin: 0 auto 13px;
        border: 1px solid #bfdbfe;
        border-radius: 50%;
        background: #eff6ff;
        color: #1e3a8a;
    }

    .ma-notice-general-icon svg {
        width: 29px;
        height: 29px;
    }

    .ma-notice-warning .ma-notice-general-icon {
        background: #fffbeb;
        border-color: #fde68a;
        color: #b45309;
    }

    /* Dark mode modal */

    .dark .ma-notice-dialog {
        background: #17243a;
        color: #e2eaf6;
        border-color: #34445e;
        box-shadow: 0 22px 65px rgba(0, 0, 0, .4) !important;
    }

    .dark .ma-notice-header {
        border-color: #34445e;
    }

    .dark .ma-notice-eyebrow {
        color: #93b4f5;
    }

    .dark .ma-notice-title {
        color: #e2eaf6;
    }

    .dark .ma-notice-subtitle {
        color: #a8b8d0;
    }

    .dark .ma-notice-message {
        background: #1e293b;
        border-color: #34445e;
        color: #dbe5f4;
    }

    .dark .ma-notice-message-icon {
        color: #94a3b8;
    }

    .dark .ma-notice-footer {
        background: #111c2e;
        border-color: #34445e;
    }

    .dark .ma-notice-button {
        background: #1e3a8a;
        border-color: #3659a5;
        color: #fff;
    }

    .dark .ma-notice-button:hover {
        background: #25499e;
        border-color: #25499e;
    }

    .dark .ma-notice-success-icon {
        background: #153b32;
        border-color: #245b49;
        color: #6ee7b7;
    }

    .dark .ma-notice-success-header .ma-notice-eyebrow {
        color: #6ee7b7;
    }

    .dark .ma-notice-error-icon {
        background: #482632;
        border-color: #713448;
        color: #fda4af;
    }

    .dark .ma-notice-error-header .ma-notice-eyebrow {
        color: #fda4af;
    }

    .dark .ma-notice-general-icon {
        background: #1d3557;
        border-color: #31527d;
        color: #93c5fd;
    }

    .dark .ma-notice-warning .ma-notice-general-icon {
        background: #45351e;
        border-color: #6b4b24;
        color: #fcd34d;
    }

    .dark .ma-notice-dialog.ma-notice-success .ma-notice-message {
        background: #153b32;
        border-color: #245b49;
    }

    .dark .ma-notice-dialog.ma-notice-success .ma-notice-message-icon {
        color: #6ee7b7;
    }

    .dark .ma-notice-dialog.ma-notice-error .ma-notice-message {
        background: #482632;
        border-color: #713448;
    }

    .dark .ma-notice-dialog.ma-notice-error .ma-notice-message-icon {
        color: #fda4af;
    }

    .dark .ma-notice-dialog.ma-notice-warning .ma-notice-message {
        background: #45351e;
        border-color: #6b4b24;
    }

    .dark .ma-notice-dialog.ma-notice-warning .ma-notice-message-icon {
        color: #fcd34d;
    }

    .dark .ma-notice-dialog.ma-notice-info .ma-notice-message {
        background: #1d3557;
        border-color: #31527d;
    }

    .dark .ma-notice-dialog.ma-notice-info .ma-notice-message-icon {
        color: #93c5fd;
    }

    /* Animations */

    @keyframes ma-notice-overlay-in {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes ma-notice-dialog-in {
        from {
            opacity: 0;
            transform: translateY(14px) scale(.98);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @keyframes ma-success-pop {
        0% {
            opacity: 0;
            transform: scale(.55);
        }
        70% {
            opacity: 1;
            transform: scale(1.08);
        }
        100% {
            transform: scale(1);
        }
    }

    @keyframes ma-success-check {
        from {
            opacity: 0;
            transform: scale(.5) rotate(-25deg);
        }
        to {
            opacity: 1;
            transform: scale(1) rotate(0);
        }
    }

    @keyframes ma-error-pop {
        0% {
            opacity: 0;
            transform: scale(.7);
        }
        70% {
            opacity: 1;
            transform: scale(1.06);
        }
        100% {
            transform: scale(1);
        }
    }

    @keyframes ma-confetti-burst {
        0% {
            opacity: 0;
            transform: translate(0, 0) rotate(0) scale(.4);
        }
        20% {
            opacity: 1;
        }
        100% {
            opacity: 0;
            transform: translate(var(--ma-confetti-x), var(--ma-confetti-y)) rotate(180deg) scale(1);
        }
    }

    @media (max-width: 480px) {
        .ma-notice-overlay {
            padding: 12px;
        }

        .ma-notice-dialog {
            max-height: 90vh;
            border-radius: 10px;
        }

        .ma-notice-header {
            padding: 19px 17px 16px;
        }

        .ma-notice-body {
            padding: 16px 17px 18px;
        }

        .ma-notice-footer {
            padding: 13px 17px;
        }

        .ma-notice-title {
            font-size: 15px;
        }

        .ma-notice-button {
            width: 100%;
        }

        .ma-notice-success-icon,
        .ma-notice-error-icon {
            width: 68px;
            height: 68px;
            flex-basis: 68px;
        }

        .ma-notice-success-icon svg,
        .ma-notice-error-icon svg {
            width: 32px;
            height: 32px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .ma-notice-overlay,
        .ma-notice-dialog,
        .ma-notice-success-icon,
        .ma-notice-success-icon svg,
        .ma-notice-error-icon,
        .ma-notice-confetti span {
            animation: none !important;
        }

        .ma-notice-button {
            transition: none !important;
        }
    }
</style>

<div class="my-applications-page space-y-5">

    {{-- APPLICATION REGISTER --}}

    <div class="ma-card overflow-hidden">

        {{-- REGISTER HEADER AND SEARCH --}}

        <div class="border-b border-slate-200 p-4 sm:p-5 dark:border-slate-700">

            <div class="flex flex-col gap-4">

                <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                    <div>
                        <h2 class="ma-section-title">
                            Application Register
                        </h2>
                    </div>

                    <span class="ma-muted text-xs font-bold">
                        {{ $applications->total() }} records
                    </span>
                </div>

                {{-- SEARCH AND BOOK NEW LOAN --}}

                <form
                    method="GET"
                    action="{{ route('loan-applications.index') }}"
                    class="ma-filter-row"
                >
                    <div class="ma-search-field">
                        <label class="ma-filter-label" for="ma-application-search">
                            Search applications
                        </label>

                        <div class="ma-search-wrap">
                            <i data-lucide="search" class="ma-search-icon"></i>

                            <input
                                id="ma-application-search"
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Application number or customer..."
                                class="ma-input ma-search-input"
                                autocomplete="off"
                            >
                        </div>
                    </div>

                    <div class="ma-book-action">
                        <a
                            href="{{ route('loan-applications.create') }}"
                            class="ma-btn ma-btn-primary"
                        >
                            <i data-lucide="plus" class="h-4 w-4"></i>
                            Book New Loan
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- APPLICATION TABLE --}}

        <div class="ma-table-wrap">

            <table class="ma-table">

                <thead>
                    <tr>
                        <th>Loan ID</th>
                        <th>Application Number</th>
                        <th>Customer ID</th>
                        <th>First Name</th>
                        <th>Other Names</th>
                        <th>Loan Product</th>
                        <th class="text-right">Requested Amount</th>
                        <th>Status</th>
                        <th>Date Booked</th>
                        <th class="text-right">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($applications as $application)

                        @php
                            $style = $statusStyles[$application->status] ?? 'draft';

                            $label = $statusLabels[$application->status]
                                ?? ucfirst(str_replace('_', ' ', $application->status));

                            $firstName = $application->customer?->first_name ?? '—';
                        @endphp

                        <tr>

                            {{-- LOAN ID --}}

                            <td>
                                <span class="ma-id-value">
                                    {{ $application->id }}
                                </span>
                            </td>

                            {{-- APPLICATION NUMBER --}}

                            <td>
                                <span class="ma-app-number">
                                    {{ $application->application_number ?? '—' }}
                                </span>
                            </td>

                            {{-- CUSTOMER ID --}}

                            <td>
                                <span class="ma-id-value">
                                    {{ $application->customer_id ?? '—' }}
                                </span>
                            </td>

                            {{-- CUSTOMER FIRST NAME --}}

                            <td>
                                <span class="ma-primary-text">
                                    {{ $firstName }}
                                </span>
                            </td>

                            {{-- CUSTOMER OTHER NAMES --}}

                            <td>
                                <span class="ma-primary-text">
                                    {{ trim(collect([
                                        $application->customer?->middle_name,
                                        $application->customer?->last_name,
                                    ])->filter()->implode(' ')) ?: '—' }}
                                </span>
                            </td>

                            {{-- LOAN PRODUCT --}}

                            <td>
                                <span class="ma-table-value">
                                    {{ $application->product?->name ?? '—' }}
                                </span>
                            </td>

                            {{-- REQUESTED AMOUNT --}}

                            <td class="text-right">
                                <span class="ma-table-value">
                                    {{ $money($application->requested_amount) }}
                                </span>
                            </td>

                            {{-- STATUS --}}

                            <td>
                                <span class="ma-status {{ $style }}">
                                    {{ $label }}
                                </span>
                            </td>

                            {{-- DATE BOOKED --}}

                            <td>
                                <span class="ma-table-value">
                                    {{ $application->created_at?->format('d M Y') ?? '—' }}
                                </span>
                            </td>

                            {{-- ACTION --}}

                            <td class="text-right">
                                <a
                                    href="{{ route('loan-applications.show', $application) }}"
                                    class="ma-view-btn"
                                >
                                    View
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="10" class="px-5 py-16 text-center">

                                <div class="ma-empty-icon">
                                    <i data-lucide="file-text" class="h-6 w-6"></i>
                                </div>

                                <h3 class="mt-4 text-sm font-extrabold text-slate-800 dark:text-slate-100">
                                    No loan applications found
                                </h3>

                                <p class="ma-muted mt-1 text-xs">
                                    Your booked applications will appear here.
                                </p>

                                @if(request()->hasAny(['search', 'status']))
                                    <a
                                        href="{{ route('loan-applications.index') }}"
                                        class="ma-btn mt-4"
                                    >
                                        Clear filters
                                    </a>
                                @else
                                    <a
                                        href="{{ route('loan-applications.create') }}"
                                        class="ma-btn ma-btn-primary mt-4"
                                    >
                                        <i data-lucide="plus" class="h-3.5 w-3.5"></i>
                                        Book New Loan
                                    </a>
                                @endif

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        {{-- PAGINATION --}}

        @if($applications->hasPages())
            <div class="border-t border-slate-200 px-4 py-4 dark:border-slate-700 sm:px-5">
                {{ $applications->withQueryString()->links() }}
            </div>
        @endif

    </div>

</div>

{{-- =========================================================
     ENHANCED FEEDBACK MODAL
     ========================================================= --}}

@if($maModalOpen)
    <div
        class="ma-notice-overlay"
        id="ma_notice_overlay"
        role="presentation"
    >
        <section
            class="ma-notice-dialog ma-notice-{{ $maModalType }}"
            id="ma_notice_dialog"
            role="dialog"
            aria-modal="true"
            aria-labelledby="ma_notice_title"
            aria-describedby="ma_notice_description"
            tabindex="-1"
        >

            <div class="ma-notice-topline"></div>

            <div class="ma-notice-header
                @if($maModalType === 'success') ma-notice-success-header
                @elseif($maModalType === 'error') ma-notice-error-header
                @endif
            ">

                @if($maModalType === 'success')

                    <div class="ma-notice-success-icon" aria-hidden="true">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="M20 6 9 17l-5-5"></path>
                        </svg>

                        <div class="ma-notice-confetti" aria-hidden="true">
                            <span></span>
                            <span></span>
                            <span></span>
                            <span></span>
                            <span></span>
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </div>

                @elseif($maModalType === 'error')

                    <div class="ma-notice-error-icon" aria-hidden="true">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <circle cx="12" cy="12" r="10"></circle>
                            <path d="M12 8v4"></path>
                            <path d="M12 16h.01"></path>
                        </svg>
                    </div>

                @else

                    <div class="ma-notice-general-icon" aria-hidden="true">
                        @if($maModalType === 'warning')
                            <i data-lucide="alert-triangle"></i>
                        @else
                            <i data-lucide="info"></i>
                        @endif
                    </div>

                @endif

                <div class="ma-notice-heading-wrap">

                    <div class="ma-notice-eyebrow">
                        {{ $maModalEyebrow }}
                    </div>

                    <h2 class="ma-notice-title" id="ma_notice_title">
                        {{ $maModalTitle }}
                    </h2>

                    <p class="ma-notice-subtitle">
                        {{ $maModalSubtitle }}
                    </p>

                </div>

            </div>

            <div class="ma-notice-body" id="ma_notice_description">

                <ul class="ma-notice-message-list">

                    @foreach($maModalMessages as $message)

                        <li class="ma-notice-message">

                            @if($message['type'] === 'success')
                                <i data-lucide="check-circle" class="ma-notice-message-icon"></i>
                            @elseif($message['type'] === 'error')
                                <i data-lucide="alert-circle" class="ma-notice-message-icon"></i>
                            @elseif($message['type'] === 'warning')
                                <i data-lucide="alert-triangle" class="ma-notice-message-icon"></i>
                            @else
                                <i data-lucide="info" class="ma-notice-message-icon"></i>
                            @endif

                            <span>{{ $message['message'] }}</span>

                        </li>

                    @endforeach

                </ul>

            </div>

            <div class="ma-notice-footer">

                <button
                    type="button"
                    class="ma-notice-button"
                    id="ma_notice_ok"
                >
                    Okay
                    <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                </button>

            </div>

        </section>
    </div>
@endif

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        /*
         * Initialize Lucide icons on the page.
         */
        if (
            typeof window.lucide !== 'undefined' &&
            typeof window.lucide.createIcons === 'function'
        ) {
            window.lucide.createIcons();
        }

        const overlay = document.getElementById('ma_notice_overlay');

        if (!overlay) {
            return;
        }

        const dialog = document.getElementById('ma_notice_dialog');
        const okayButton = document.getElementById('ma_notice_ok');

        const previouslyFocusedElement = document.activeElement;
        const previousBodyOverflow = document.body.style.overflow;

        let modalClosed = false;

        /*
         * Lock background scrolling while the modal is displayed.
         */
        document.body.style.overflow = 'hidden';

        /*
         * Find all visible focusable elements inside the dialog.
         */
        const getFocusableElements = function () {
            if (!dialog) {
                return [];
            }

            return Array.from(
                dialog.querySelectorAll(
                    'button:not([disabled]), a[href], input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
                )
            ).filter(function (element) {
                return element.offsetWidth > 0 || element.offsetHeight > 0;
            });
        };

        /*
         * Close modal and restore previous focus and page scrolling.
         */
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

        /*
         * Focus Okay immediately so the notification can be dismissed
         * quickly with Enter or Space.
         */
        if (okayButton) {
            okayButton.focus();
        } else if (dialog) {
            dialog.focus();
        }

        okayButton?.addEventListener('click', closeModal);

        /*
         * Clicking the shaded background closes the modal.
         * Clicking the dialog itself does not.
         */
        overlay.addEventListener('click', function (event) {
            if (event.target === overlay) {
                closeModal();
            }
        });

        /*
         * Keyboard accessibility:
         * Escape closes the modal.
         * Tab and Shift+Tab stay within the dialog.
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

            const focusableElements = getFocusableElements();

            if (!focusableElements.length) {
                event.preventDefault();
                dialog.focus();
                return;
            }

            const firstElement = focusableElements[0];
            const lastElement = focusableElements[focusableElements.length - 1];

            if (
                event.shiftKey &&
                (
                    document.activeElement === firstElement ||
                    document.activeElement === dialog
                )
            ) {
                event.preventDefault();
                lastElement.focus();
            } else if (
                !event.shiftKey &&
                document.activeElement === lastElement
            ) {
                event.preventDefault();
                firstElement.focus();
            }
        });

        /*
         * Render Lucide icons after the modal has been added to the DOM.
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
