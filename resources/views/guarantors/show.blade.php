@extends('layouts.app')

@section('title', 'Guarantor Details')

@section('content')

@php
    $customer = $guarantor->customer;

    $customerName = collect([
        $customer?->first_name,
        $customer?->middle_name,
        $customer?->last_name,
    ])->filter(fn ($value) => filled($value))->implode(' ');

    $registeredCustomer = $guarantor->registeredGuarantor;

    $registeredCustomerName = collect([
        $registeredCustomer?->first_name,
        $registeredCustomer?->middle_name,
        $registeredCustomer?->last_name,
    ])->filter(fn ($value) => filled($value))->implode(' ');

    $statusStyles = [
        'pending' => 'pending',
        'active' => 'approved',
        'rejected' => 'rejected',
        'released' => 'neutral',
    ];

    $statusClass = $statusStyles[$guarantor->status] ?? 'neutral';

    $money = fn ($value) => 'KES ' . number_format((float) ($value ?? 0), 2);

    $guarantorRecords = $guarantors instanceof \Illuminate\Support\Collection
        ? $guarantors
        : collect($guarantors);

    $guarantorCount = $guarantorRecords->count();

    /*
    |--------------------------------------------------------------------------
    | Notification Modal Messages
    |--------------------------------------------------------------------------
    */

    $lasModalMessages = [];
    $lasModalType = 'info';
    $lasModalTitle = 'Notification';

    foreach (['success', 'error', 'warning', 'info'] as $type) {
        if (session($type)) {
            $lasModalMessages[] = [
                'type' => $type,
                'message' => (string) session($type),
            ];
        }
    }

    if (session('created_guarantor_number')) {
        $lasModalMessages[] = [
            'type' => 'success',
            'message' => 'Guarantor number: ' . (string) session('created_guarantor_number'),
        ];
    }

    if ($errors->any()) {
        foreach ($errors->all() as $error) {
            $lasModalMessages[] = [
                'type' => 'error',
                'message' => (string) $error,
            ];
        }
    }

    $modalTypes = collect($lasModalMessages)->pluck('type');

    /*
     * Error messages take priority over other messages.
     * Warning messages take priority over success messages.
     */

    if ($modalTypes->contains('error')) {
        $lasModalType = 'error';
        $lasModalTitle = $errors->any()
            ? 'Please correct the following'
            : 'Action could not be completed';
    } elseif ($modalTypes->contains('warning')) {
        $lasModalType = 'warning';
        $lasModalTitle = 'Please review this message';
    } elseif ($modalTypes->contains('success')) {
        $lasModalType = 'success';
        $lasModalTitle = 'Action completed successfully';
    } elseif ($modalTypes->contains('info')) {
        $lasModalType = 'info';
        $lasModalTitle = 'Information';
    }

    $lasModalOpen = count($lasModalMessages) > 0;
@endphp

<style>
    .guarantor-profile {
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

    .dark .guarantor-profile {
        --lr-border: #334155;
        --lr-muted: #94a3b8;
        --lr-text: #e2e8f0;
        --lr-surface: #111c31;
        --lr-soft: #17243a;
        --lr-icon-bg: #1e3152;
    }

    .guarantor-profile *,
    .guarantor-profile *::before,
    .guarantor-profile *::after {
        box-sizing: border-box;
    }

    .guarantor-profile .lr-card {
        min-width: 0;
        background: var(--lr-surface);
        border: 1px solid var(--lr-border);
        border-radius: 9px;
        box-shadow: none;
    }

    .guarantor-profile .lr-section {
        padding: 19px;
    }

    .guarantor-profile .lr-heading {
        color: var(--lr-text);
        font-size: 22px;
        line-height: 1.3;
        font-weight: 800;
        letter-spacing: -.025em;
    }

    .guarantor-profile .lr-section-title {
        color: var(--lr-text);
        font-size: 14px;
        font-weight: 850;
        line-height: 1.4;
    }

    .guarantor-profile .lr-muted {
        color: var(--lr-muted);
    }

    .guarantor-profile .lr-section-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 18px;
        padding-bottom: 13px;
        border-bottom: 1px solid var(--lr-border);
    }

    .guarantor-profile .lr-section-icon {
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

    .dark .guarantor-profile .lr-section-icon {
        color: #bfdbfe;
    }

    .guarantor-profile .lr-field {
        min-width: 0;
        padding: 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #f8fafc;
    }

    .dark .guarantor-profile .lr-field {
        border-color: #334155;
        background: #17243a;
    }

    .guarantor-profile .lr-field-label {
        color: var(--lr-muted);
        font-size: 10px;
        font-weight: 800;
        line-height: 1.4;
        letter-spacing: .055em;
        text-transform: uppercase;
    }

    .guarantor-profile .lr-field-value {
        margin-top: 5px;
        color: var(--lr-text);
        font-size: 13px;
        font-weight: 750;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .guarantor-profile .lr-field-normal {
        margin-top: 5px;
        color: var(--lr-text);
        font-size: 12px;
        font-weight: 500;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .guarantor-profile .lr-status {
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

    .guarantor-profile .lr-status-approved {
        color: #166534;
        background: #f0fdf4;
        border-color: #bbf7d0;
    }

    .guarantor-profile .lr-status-rejected {
        color: #b91c1c;
        background: #fef2f2;
        border-color: #fecaca;
    }

    .guarantor-profile .lr-status-neutral {
        color: #475569;
        background: #f1f5f9;
        border-color: #cbd5e1;
    }

    .guarantor-profile .lr-status-pending {
        color: #92400e;
        background: #fffbeb;
        border-color: #fde68a;
    }

    .dark .guarantor-profile .lr-status-approved {
        background: #052e16;
        color: #86efac;
        border-color: #166534;
    }

    .dark .guarantor-profile .lr-status-rejected {
        background: #450a0a;
        color: #fca5a5;
        border-color: #991b1b;
    }

    .dark .guarantor-profile .lr-status-neutral {
        background: #334155;
        color: #cbd5e1;
        border-color: #475569;
    }

    .dark .guarantor-profile .lr-status-pending {
        background: #451a03;
        color: #fcd34d;
        border-color: #92400e;
    }

    .guarantor-profile .lr-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: var(--lr-muted);
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: color .15s ease;
    }

    .guarantor-profile .lr-back:hover {
        color: var(--lr-navy);
    }

    .dark .guarantor-profile .lr-back:hover {
        color: #93c5fd;
    }

    .guarantor-profile .lr-btn {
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
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease;
    }

    .guarantor-profile .lr-btn:hover {
        background: var(--lr-soft);
        border-color: #94a3b8;
    }

    .guarantor-profile .lr-btn-primary {
        background: var(--lr-navy);
        border-color: var(--lr-navy);
        color: #ffffff;
    }

    .guarantor-profile .lr-btn-primary:hover {
        background: var(--lr-navy-dark);
        border-color: var(--lr-navy-dark);
        color: #ffffff;
    }

    .guarantor-profile .lr-btn-danger {
        background: #fff;
        border-color: #fecaca;
        color: #b91c1c;
    }

    .guarantor-profile .lr-btn-danger:hover {
        background: #fef2f2;
        border-color: #fca5a5;
    }

    .guarantor-profile .lr-subpanel {
        min-width: 0;
        padding: 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: var(--lr-soft);
    }

    .dark .guarantor-profile .lr-subpanel {
        border-color: #334155;
    }

    .guarantor-profile .lr-directory-item {
        display: flex;
        min-width: 0;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 11px;
        border: 1px solid var(--lr-border);
        border-radius: 8px;
        background: var(--lr-surface);
        text-decoration: none;
        transition: background .15s ease, border-color .15s ease;
    }

    .guarantor-profile .lr-directory-item:hover {
        background: var(--lr-soft);
        border-color: #94a3b8;
    }

    .guarantor-profile .lr-directory-item.selected {
        background: #eff4ff;
        border-color: var(--lr-navy);
        box-shadow: inset 3px 0 0 var(--lr-navy);
    }

    .guarantor-profile .lr-directory-number {
        display: flex;
        width: 30px;
        height: 30px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--lr-border);
        border-radius: 7px;
        background: var(--lr-soft);
        color: var(--lr-text);
        font-size: 11px;
        font-weight: 850;
    }

    .guarantor-profile .lr-directory-name {
        color: var(--lr-text);
        font-size: 12px;
        font-weight: 800;
        line-height: 1.5;
    }

    .guarantor-profile .lr-directory-meta {
        color: var(--lr-muted);
        font-size: 10px;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .dark .guarantor-profile .lr-directory-item {
        background: #17243a;
        border-color: #334155;
    }

    .dark .guarantor-profile .lr-directory-item:hover {
        background: #202f49;
        border-color: #64748b;
    }

    .dark .guarantor-profile .lr-directory-item.selected {
        background: #263a5b;
        border-color: #6b8fc5;
        box-shadow: inset 3px 0 0 #93b4f4;
    }

    .dark .guarantor-profile .lr-directory-number {
        background: #26354b;
        border-color: #405572;
        color: #dbeafe;
    }

    .guarantor-profile .lr-empty {
        padding: 27px 15px;
        border: 1px dashed var(--lr-border);
        border-radius: 7px;
        background: var(--lr-soft);
        text-align: center;
    }

    .guarantor-profile .lr-empty-icon {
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

    .guarantor-profile .lr-status-form {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }

    /* Custom status dropdown */

    .guarantor-profile .lr-dropdown {
        position: relative;
        display: inline-block;
        min-width: 155px;
    }

    .guarantor-profile .lr-dropdown-trigger {
        display: flex;
        width: 100%;
        min-height: 38px;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 8px 11px;
        border: 1px solid var(--lr-border);
        border-radius: 6px;
        background: var(--lr-surface);
        color: var(--lr-text);
        font-size: 11px;
        font-weight: 700;
        text-align: left;
        cursor: pointer;
        outline: none;
        transition: border-color .15s ease, background .15s ease;
    }

    .guarantor-profile .lr-dropdown-trigger:hover {
        border-color: #94a3b8;
        background: var(--lr-soft);
    }

    .guarantor-profile .lr-dropdown-trigger:focus-visible,
    .guarantor-profile .lr-dropdown-trigger[aria-expanded="true"] {
        border-color: var(--lr-navy);
    }

    .guarantor-profile .lr-dropdown-chevron {
        width: 14px;
        height: 14px;
        flex-shrink: 0;
        color: var(--lr-muted);
        transition: transform .15s ease;
    }

    .guarantor-profile .lr-dropdown-trigger[aria-expanded="true"] .lr-dropdown-chevron {
        transform: rotate(180deg);
    }

    .guarantor-profile .lr-dropdown-menu {
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        z-index: 10050;
        display: none;
        width: 100%;
        min-width: 185px;
        max-height: 230px;
        overflow-x: hidden;
        overflow-y: auto;
        padding: 5px;
        border: 1px solid var(--lr-border);
        border-radius: 7px;
        background: var(--lr-surface);
        box-shadow: none;
    }

    .guarantor-profile .lr-dropdown.is-open .lr-dropdown-menu {
        display: block;
    }

    .guarantor-profile .lr-dropdown-option {
        display: flex;
        width: 100%;
        min-height: 34px;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 8px 10px;
        border: 1px solid transparent;
        border-radius: 5px;
        background: transparent;
        color: var(--lr-text);
        font-size: 11px;
        font-weight: 650;
        text-align: left;
        cursor: pointer;
        outline: none;
    }

    .guarantor-profile .lr-dropdown-option:hover,
    .guarantor-profile .lr-dropdown-option:focus-visible {
        background: #eff4ff;
        color: var(--lr-navy);
    }

    .guarantor-profile .lr-dropdown-option.is-selected {
        background: #e8efff;
        color: var(--lr-navy);
        font-weight: 800;
    }

    .guarantor-profile .lr-dropdown-check {
        display: none;
        width: 14px;
        height: 14px;
        flex-shrink: 0;
    }

    .guarantor-profile .lr-dropdown-option.is-selected .lr-dropdown-check {
        display: block;
    }

    .dark .guarantor-profile .lr-dropdown-trigger {
        background: #111c2e;
        border-color: #475569;
        color: #e2e8f0;
    }

    .dark .guarantor-profile .lr-dropdown-trigger:hover {
        background: #17243a;
        border-color: #64748b;
    }

    .dark .guarantor-profile .lr-dropdown-menu {
        background: #111c31;
        border-color: #475569;
    }

    .dark .guarantor-profile .lr-dropdown-option {
        color: #cbd5e1;
    }

    .dark .guarantor-profile .lr-dropdown-option:hover,
    .dark .guarantor-profile .lr-dropdown-option:focus-visible {
        background: #263a5b;
        color: #bfdbfe;
    }

    .dark .guarantor-profile .lr-dropdown-option.is-selected {
        background: #1e3a5f;
        color: #bfdbfe;
    }

    .guarantor-profile .lr-native-select {
        position: absolute;
        width: 1px;
        height: 1px;
        margin: -1px;
        padding: 0;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        clip-path: inset(50%);
        white-space: nowrap;
        border: 0;
    }

    .guarantor-profile .lr-notes {
        color: var(--lr-text);
        font-size: 12px;
        line-height: 1.8;
        overflow-wrap: anywhere;
    }

    .guarantor-profile .lr-divider {
        height: 1px;
        margin: 15px 0;
        background: var(--lr-border);
    }

    .guarantor-profile .lr-highlight {
        color: var(--lr-navy);
    }

    .dark .guarantor-profile .lr-highlight {
        color: #93c5fd;
    }

    .dark .guarantor-profile .lr-btn-danger {
        background: #321c25;
        border-color: #7f303b;
        color: #fca5a5;
    }

    .dark .guarantor-profile .lr-btn-danger:hover {
        background: #47232e;
        border-color: #a34a57;
    }

    /*
    |--------------------------------------------------------------------------
    | Notification Modal
    |--------------------------------------------------------------------------
    */

    body.las-notice-open {
        overflow: hidden !important;
    }

    .las-notice-overlay {
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(15, 23, 42, .62);
        backdrop-filter: blur(3px);
        -webkit-backdrop-filter: blur(3px);
        animation: lasNoticeFadeIn .18s ease-out;
        overflow: hidden;
    }

    .las-notice-dialog {
        position: relative;
        width: 100%;
        max-width: 500px;
        max-height: min(85vh, 650px);
        overflow-y: auto;
        background: #ffffff;
        color: #1e293b;
        border: 1px solid #dbe3ef;
        border-radius: 10px;
        box-shadow: none;
        outline: none;
        animation: lasNoticeSlideIn .2s ease-out;
        z-index: 2;
    }

    .dark .las-notice-dialog {
        background: #111c31;
        color: #e2e8f0;
        border-color: #334155;
    }

    .las-notice-header {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 20px;
        border-bottom: 1px solid #e2e8f0;
    }

    .dark .las-notice-header {
        border-color: #334155;
    }

    .las-notice-icon {
        display: flex;
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border: 1px solid #bfdbfe;
        border-radius: 8px;
        background: #eff6ff;
        color: #1e3a8a;
        font-size: 20px;
        font-weight: 800;
    }

    .las-notice-icon svg,
    .las-notice-icon i {
        width: 20px;
        height: 20px;
    }

    .las-notice-success .las-notice-icon {
        background: #f0fdf4;
        color: #166534;
        border-color: #bbf7d0;
    }

    .las-notice-error .las-notice-icon {
        background: #fef2f2;
        color: #b91c1c;
        border-color: #fecaca;
    }

    .las-notice-warning .las-notice-icon {
        background: #fffbeb;
        color: #92400e;
        border-color: #fde68a;
    }

    .dark .las-notice-icon {
        background: #1e3152;
        color: #bfdbfe;
        border-color: #334155;
    }

    .dark .las-notice-success .las-notice-icon {
        background: #052e16;
        color: #86efac;
        border-color: #166534;
    }

    .dark .las-notice-error .las-notice-icon {
        background: #450a0a;
        color: #fca5a5;
        border-color: #991b1b;
    }

    .dark .las-notice-warning .las-notice-icon {
        background: #451a03;
        color: #fcd34d;
        border-color: #92400e;
    }

    .las-notice-heading-wrap {
        min-width: 0;
        flex: 1;
        padding-top: 2px;
    }

    .las-notice-heading-wrap h2 {
        margin: 0;
        color: inherit;
        font-size: 16px;
        font-weight: 850;
        line-height: 1.45;
    }

    .las-notice-heading-wrap p {
        margin: 4px 0 0;
        color: #64748b;
        font-size: 11px;
        line-height: 1.6;
    }

    .dark .las-notice-heading-wrap p {
        color: #94a3b8;
    }

    .las-notice-x {
        display: flex;
        width: 30px;
        height: 30px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border: 1px solid #dbe3ef;
        border-radius: 6px;
        background: #ffffff;
        color: #64748b;
        font-size: 21px;
        line-height: 1;
        cursor: pointer;
        transition: background .15s ease, color .15s ease;
    }

    .las-notice-x:hover {
        background: #f1f5f9;
        color: #1e293b;
    }

    .dark .las-notice-x {
        background: #17243a;
        border-color: #334155;
        color: #94a3b8;
    }

    .dark .las-notice-x:hover {
        background: #26354b;
        color: #e2e8f0;
    }

    .las-notice-body {
        padding: 20px;
    }

    .las-notice-messages {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .las-notice-messages li {
        position: relative;
        padding: 11px 12px 11px 30px;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
        background: #f8fafc;
        color: #334155;
        font-size: 12px;
        font-weight: 550;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .las-notice-messages li::before {
        content: "•";
        position: absolute;
        left: 13px;
        top: 10px;
        color: #1e3a8a;
        font-size: 16px;
        font-weight: 900;
    }

    .dark .las-notice-messages li {
        background: #17243a;
        border-color: #334155;
        color: #cbd5e1;
    }

    .dark .las-notice-messages li::before {
        color: #93b4f4;
    }

    .las-notice-footer {
        display: flex;
        justify-content: flex-end;
        padding: 14px 20px 20px;
        border-top: 1px solid #e2e8f0;
    }

    .dark .las-notice-footer {
        border-color: #334155;
    }

    .las-notice-button {
        display: inline-flex;
        min-width: 95px;
        min-height: 38px;
        align-items: center;
        justify-content: center;
        padding: 9px 16px;
        border: 1px solid #1e3a8a;
        border-radius: 6px;
        background: #1e3a8a;
        color: #ffffff;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease;
    }

    .las-notice-button:hover {
        background: #172f70;
        border-color: #172f70;
    }

    .las-notice-button:focus-visible,
    .las-notice-x:focus-visible {
        outline: 2px solid #60a5fa;
        outline-offset: 3px;
    }

    /*
    |--------------------------------------------------------------------------
    | Celebration animation for successful actions only
    |--------------------------------------------------------------------------
    */

    .las-notice-success .las-notice-icon {
        position: relative;
        animation: lasCelebrationIconPop .65s cubic-bezier(.2, 1.6, .4, 1) both;
    }

    .las-notice-success .las-notice-icon i,
    .las-notice-success .las-notice-icon svg {
        animation: lasCelebrationCheck .55s ease-out .18s both;
    }

    .las-notice-success .las-notice-icon::after {
        content: "";
        position: absolute;
        inset: -7px;
        border: 2px solid rgba(34, 197, 94, .45);
        border-radius: 12px;
        animation: lasCelebrationRing .8s ease-out .12s both;
        pointer-events: none;
    }

    .las-notice-success .las-notice-heading-wrap h2 {
        animation: lasCelebrationText .45s ease-out .12s both;
    }

    .las-notice-success .las-notice-messages li {
        animation: lasCelebrationMessage .4s ease-out both;
    }

    .las-notice-success .las-notice-messages li:nth-child(2) {
        animation-delay: .08s;
    }

    .las-notice-success .las-notice-messages li:nth-child(3) {
        animation-delay: .14s;
    }

    .las-notice-success .las-notice-messages li:nth-child(4) {
        animation-delay: .2s;
    }

    .las-notice-celebration {
        position: absolute;
        inset: 0;
        overflow: hidden;
        pointer-events: none;
        z-index: 1;
    }

    .las-notice-celebration span {
        position: absolute;
        top: 42%;
        left: 50%;
        width: 8px;
        height: 13px;
        border-radius: 2px;
        opacity: 0;
        animation: lasConfettiBurst 1.1s ease-out both;
    }

    .las-notice-celebration span:nth-child(1) {
        background: #22c55e;
        --confetti-x: -180px;
        --confetti-y: -130px;
        --confetti-rotate: 220deg;
        animation-delay: .05s;
    }

    .las-notice-celebration span:nth-child(2) {
        background: #60a5fa;
        --confetti-x: 150px;
        --confetti-y: -145px;
        --confetti-rotate: -250deg;
        animation-delay: .08s;
    }

    .las-notice-celebration span:nth-child(3) {
        background: #facc15;
        --confetti-x: -220px;
        --confetti-y: 15px;
        --confetti-rotate: 320deg;
        animation-delay: .12s;
    }

    .las-notice-celebration span:nth-child(4) {
        background: #a78bfa;
        --confetti-x: 210px;
        --confetti-y: 25px;
        --confetti-rotate: -300deg;
        animation-delay: .15s;
    }

    .las-notice-celebration span:nth-child(5) {
        background: #fb7185;
        --confetti-x: -120px;
        --confetti-y: -190px;
        --confetti-rotate: 270deg;
        animation-delay: .18s;
    }

    .las-notice-celebration span:nth-child(6) {
        background: #34d399;
        --confetti-x: 120px;
        --confetti-y: -200px;
        --confetti-rotate: -240deg;
        animation-delay: .2s;
    }

    .las-notice-celebration span:nth-child(7) {
        background: #fbbf24;
        --confetti-x: -260px;
        --confetti-y: -70px;
        --confetti-rotate: 360deg;
        animation-delay: .22s;
    }

    .las-notice-celebration span:nth-child(8) {
        background: #38bdf8;
        --confetti-x: 260px;
        --confetti-y: -85px;
        --confetti-rotate: -360deg;
        animation-delay: .25s;
    }

    .las-notice-celebration span:nth-child(9) {
        background: #86efac;
        --confetti-x: -80px;
        --confetti-y: 100px;
        --confetti-rotate: 240deg;
        animation-delay: .28s;
    }

    .las-notice-celebration span:nth-child(10) {
        background: #c4b5fd;
        --confetti-x: 80px;
        --confetti-y: 110px;
        --confetti-rotate: -280deg;
        animation-delay: .3s;
    }

    @keyframes lasCelebrationIconPop {
        0% {
            opacity: 0;
            transform: scale(.45) rotate(-18deg);
        }
        65% {
            opacity: 1;
            transform: scale(1.16) rotate(5deg);
        }
        100% {
            opacity: 1;
            transform: scale(1) rotate(0);
        }
    }

    @keyframes lasCelebrationCheck {
        0% {
            opacity: 0;
            transform: scale(.5);
        }
        65% {
            opacity: 1;
            transform: scale(1.2);
        }
        100% {
            opacity: 1;
            transform: scale(1);
        }
    }

    @keyframes lasCelebrationRing {
        0% {
            opacity: .8;
            transform: scale(.7);
        }
        100% {
            opacity: 0;
            transform: scale(1.5);
        }
    }

    @keyframes lasCelebrationText {
        0% {
            opacity: 0;
            transform: translateY(8px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes lasCelebrationMessage {
        0% {
            opacity: 0;
            transform: translateY(7px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes lasConfettiBurst {
        0% {
            opacity: 0;
            transform: translate(-50%, -50%) scale(.3) rotate(0);
        }
        12% {
            opacity: 1;
        }
        75% {
            opacity: 1;
        }
        100% {
            opacity: 0;
            transform:
                translate(
                    calc(-50% + var(--confetti-x)),
                    calc(-50% + var(--confetti-y))
                )
                scale(1)
                rotate(var(--confetti-rotate));
        }
    }

    @keyframes lasNoticeFadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes lasNoticeSlideIn {
        from {
            opacity: 0;
            transform: translateY(8px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .las-notice-overlay,
        .las-notice-dialog,
        .las-notice-success .las-notice-icon,
        .las-notice-success .las-notice-icon i,
        .las-notice-success .las-notice-icon svg,
        .las-notice-success .las-notice-icon::after,
        .las-notice-success .las-notice-heading-wrap h2,
        .las-notice-success .las-notice-messages li,
        .las-notice-celebration span {
            animation: none !important;
            transition: none !important;
        }

        .las-notice-celebration {
            display: none;
        }
    }

    @media (max-width: 768px) {
        .guarantor-profile .lr-section {
            padding: 15px;
        }
    }

    @media (max-width: 640px) {
        .guarantor-profile .lr-heading {
            font-size: 20px;
        }

        .guarantor-profile .lr-section-heading {
            margin-bottom: 15px;
        }

        .guarantor-profile .lr-directory-item {
            align-items: flex-start;
        }

        .guarantor-profile .lr-status-form {
            width: 100%;
        }

        .guarantor-profile .lr-dropdown {
            flex: 1;
            min-width: 0;
        }

        .guarantor-profile .lr-dropdown-menu {
            min-width: 100%;
        }

        .las-notice-overlay {
            padding: 12px;
        }

        .las-notice-header,
        .las-notice-body {
            padding: 16px;
        }

        .las-notice-footer {
            padding: 12px 16px 16px;
        }
    }
</style>

<div class="guarantor-profile mx-auto max-w-7xl space-y-5">

    {{-- CUSTOMER SUMMARY --}}

    <section class="lr-card lr-section">
        <div class="flex flex-col justify-between gap-5 md:flex-row md:items-center">
            <div class="flex min-w-0 items-center gap-4">
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-lg border"
                     style="background:#eff4ff;border-color:#dbe3ef;color:#1e3a8a;">
                    <i data-lucide="user-round" class="h-7 w-7"></i>
                </div>

                <div class="min-w-0">
                    <h2 class="text-lg font-extrabold leading-tight"
                        style="color:var(--lr-text)">
                        {{ $customerName ?: 'Unnamed customer' }}
                    </h2>

                    <p class="lr-muted mt-1 text-xs font-semibold">
                        {{ $customer?->customer_number ?? 'No customer number' }}
                    </p>

                    <div class="mt-3 flex flex-wrap items-center gap-2">
                        <span class="lr-status lr-status-neutral">
                            Customer being guaranteed
                        </span>

                        <span class="lr-status lr-status-approved">
                            {{ $guarantorCount }}
                            {{ $guarantorCount === 1 ? 'Guarantor' : 'Guarantors' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-5 border-t pt-4 md:min-w-[250px] md:border-l md:border-t-0 md:pl-5 md:pt-0"
                 style="border-color:var(--lr-border)">
                <div>
                    <p class="lr-field-label">Phone number</p>
                    <p class="lr-field-value">{{ $customer?->phone ?? '—' }}</p>
                </div>

                <div>
                    <p class="lr-field-label">Branch</p>
                    <p class="lr-field-value">{{ $customer?->branch?->name ?? '—' }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- CUSTOMER INFORMATION --}}

    <section class="lr-card lr-section">
        <div class="lr-section-heading">
            <div class="lr-section-icon">
                <i data-lucide="user-round" class="h-4 w-4"></i>
            </div>

            <div>
                <h2 class="lr-section-title">Customer information</h2>
                <p class="lr-muted mt-1 text-[11px]">
                    Main customer associated with this guarantor record.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @foreach([
                'Customer name' => $customerName,
                'Customer number' => $customer?->customer_number,
                'Phone number' => $customer?->phone,
                'National ID' => $customer?->national_id,
                'Branch' => $customer?->branch?->name,
                'Loan officer' => $customer?->loanOfficer?->name,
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

    {{-- ALL GUARANTORS FOR THIS CUSTOMER --}}

    <section class="lr-card lr-section">
        <div class="lr-section-heading">
            <div class="lr-section-icon">
                <i data-lucide="users" class="h-4 w-4"></i>
            </div>

            <div class="min-w-0">
                <h2 class="lr-section-title">Registered guarantors</h2>
                <p class="lr-muted mt-1 text-[11px]">
                    Select a guarantor to view their complete information.
                </p>
            </div>
        </div>

        @if($guarantorRecords->isNotEmpty())
            <div class="space-y-3">
                @foreach($guarantorRecords as $index => $item)
                    <a href="{{ route('guarantors.show', $item) }}"
                       class="lr-directory-item {{ (int) $item->id === (int) $guarantor->id ? 'selected' : '' }}">

                        <div class="flex min-w-0 items-center gap-3">
                            <div class="lr-directory-number">
                                {{ $index + 1 }}
                            </div>

                            <div class="min-w-0">
                                <p class="lr-directory-name">
                                    {{ $item->full_name }}
                                </p>

                                <p class="lr-directory-meta">
                                    {{ $item->phone ?: 'No phone number' }}
                                    <span class="mx-1">•</span>
                                    ID: {{ $item->national_id ?: 'Not provided' }}
                                </p>

                                <p class="lr-directory-meta">
                                    Relationship:
                                    {{ $item->relationship ?: 'Not specified' }}
                                </p>
                            </div>
                        </div>

                        <div class="flex flex-shrink-0 flex-col items-end gap-2">
                            @php
                                $itemStatusClass = $statusStyles[$item->status] ?? 'neutral';
                            @endphp

                            <span class="lr-status lr-status-{{ $itemStatusClass }}">
                                {{ ucfirst($item->status ?? 'Unknown') }}
                            </span>

                            <span class="text-[10px] font-bold lr-highlight">
                                {{ (int) $item->id === (int) $guarantor->id
                                    ? 'Selected'
                                    : 'View details' }}
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="lr-empty">
                <div class="lr-empty-icon">
                    <i data-lucide="users" class="h-5 w-5"></i>
                </div>

                <p class="mt-3 text-xs font-extrabold"
                   style="color:var(--lr-text)">
                    No guarantors found
                </p>

                <p class="lr-muted mt-1 text-[11px]">
                    There are currently no guarantor records for this customer.
                </p>
            </div>
        @endif

        @can('create guarantors')
            <div class="mt-4 flex justify-end">
                <a href="{{ route('guarantors.create', ['customer_id' => $customer?->id]) }}"
                   class="lr-btn lr-btn-primary">
                    <i data-lucide="user-plus" class="h-3.5 w-3.5"></i>
                    Add another guarantor
                </a>
            </div>
        @endcan
    </section>

    {{-- FINANCIAL SUMMARY --}}

    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
        <div class="lr-card lr-section">
            <p class="lr-field-label">Guarantee amount</p>
            <p class="mt-2 text-lg font-extrabold tabular-nums"
               style="color:var(--lr-text)">
                {{ $money($guarantor->guarantee_amount) }}
            </p>
        </div>

        <div class="lr-card lr-section">
            <p class="lr-field-label">Monthly income</p>
            <p class="mt-2 text-lg font-extrabold tabular-nums"
               style="color:var(--lr-text)">
                {{ $money($guarantor->monthly_income) }}
            </p>
        </div>

        <div class="lr-card lr-section">
            <p class="lr-field-label">Guarantor status</p>
            <div class="mt-3">
                <span class="lr-status lr-status-{{ $statusClass }}">
                    {{ ucfirst($guarantor->status ?? 'Unknown') }}
                </span>
            </div>
        </div>
    </div>

    {{-- STATUS UPDATE --}}

    @can('edit guarantors')
        <section class="lr-card lr-section">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <h2 class="lr-section-title">Update guarantor status</h2>
                    <p class="lr-muted mt-1 text-[11px]">
                        Change the current status of this guarantee record.
                    </p>
                </div>

                <form action="{{ route('guarantors.status', $guarantor) }}"
                      method="POST"
                      class="lr-status-form">

                    @csrf
                    @method('PATCH')

                    <div class="lr-dropdown" data-lr-dropdown>
                        <select name="status"
                                class="lr-native-select"
                                data-lr-native-select
                                required
                                aria-label="Guarantor status">

                            @foreach(['pending', 'active', 'rejected', 'released'] as $status)
                                <option value="{{ $status }}"
                                    @selected($guarantor->status === $status)>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>

                        <button type="button"
                                class="lr-dropdown-trigger"
                                data-lr-dropdown-trigger
                                aria-haspopup="listbox"
                                aria-expanded="false">

                            <span data-lr-dropdown-label>
                                {{ ucfirst($guarantor->status ?? 'Pending') }}
                            </span>

                            <svg class="lr-dropdown-chevron"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="2"
                                 stroke-linecap="round"
                                 stroke-linejoin="round"
                                 aria-hidden="true">
                                <path d="m6 9 6 6 6-6"></path>
                            </svg>
                        </button>

                        <div class="lr-dropdown-menu"
                             data-lr-dropdown-menu
                             role="listbox"
                             aria-label="Choose guarantor status">

                            @foreach(['pending', 'active', 'rejected', 'released'] as $status)
                                <button type="button"
                                        class="lr-dropdown-option"
                                        data-lr-dropdown-option
                                        data-option-value="{{ $status }}"
                                        role="option"
                                        aria-selected="{{ $guarantor->status === $status ? 'true' : 'false' }}">

                                    <span>{{ ucfirst($status) }}</span>

                                    <svg class="lr-dropdown-check"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2.5"
                                         stroke-linecap="round"
                                         stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="m5 12 4 4L19 6"></path>
                                    </svg>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <button type="submit" class="lr-btn lr-btn-primary">
                        <i data-lucide="refresh-cw" class="h-3.5 w-3.5"></i>
                        Update status
                    </button>
                </form>
            </div>
        </section>
    @endcan

    {{-- PERSONAL INFORMATION --}}

    <section class="lr-card lr-section">
        <div class="lr-section-heading">
            <div class="lr-section-icon">
                <i data-lucide="user-round" class="h-4 w-4"></i>
            </div>

            <div>
                <h2 class="lr-section-title">Personal information</h2>
                <p class="lr-muted mt-1 text-[11px]">
                    Guarantor identification and contact details.
                </p>
            </div>

            @can('edit guarantors')
                <div class="flex w-full justify-end sm:w-auto sm:ml-auto">
                    <a href="{{ route('guarantors.edit', $guarantor) }}"
                       class="lr-btn lr-btn-primary">
                        <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                        Edit guarantor
                    </a>
                </div>
            @endcan
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @foreach([
                'Full name' => $guarantor->full_name,
                'National ID' => $guarantor->national_id,
                'Phone' => $guarantor->phone,
                'Alternative phone' => $guarantor->alternative_phone,
                'Email' => $guarantor->email,
                'Relationship to customer' => $guarantor->relationship,
                'Occupation' => $guarantor->occupation,
                'Employer' => $guarantor->employer_name,
                'County' => $guarantor->county,
                'Sub-county' => $guarantor->sub_county,
                'Ward' => $guarantor->ward,
                'Village / Estate' => $guarantor->village,
            ] as $label => $value)
                <div class="lr-field">
                    <p class="lr-field-label">{{ $label }}</p>
                    <p class="lr-field-value">
                        {{ filled($value) ? $value : '—' }}
                    </p>
                </div>
            @endforeach

            <div class="lr-field">
                <p class="lr-field-label">Registered customer</p>
                <p class="lr-field-value">
                    {{ $registeredCustomerName ?: 'Not linked to a registered customer' }}
                </p>
            </div>

            <div class="lr-field">
                <p class="lr-field-label">Registered customer number</p>
                <p class="lr-field-value">
                    {{ $registeredCustomer?->customer_number ?? '—' }}
                </p>
            </div>

            <div class="lr-field sm:col-span-2 lg:col-span-3">
                <p class="lr-field-label">Physical address</p>
                <p class="lr-field-value">
                    {{ $guarantor->physical_address ?: '—' }}
                </p>
            </div>
        </div>
    </section>

    {{-- ADDITIONAL NOTES --}}

    <section class="lr-card lr-section">
        <div class="lr-section-heading">
            <div class="lr-section-icon">
                <i data-lucide="notebook-text" class="h-4 w-4"></i>
            </div>

            <div>
                <h2 class="lr-section-title">Additional notes</h2>
                <p class="lr-muted mt-1 text-[11px]">
                    Other information recorded about this guarantor.
                </p>
            </div>
        </div>

        <p class="lr-field-normal whitespace-pre-line">
            {{ $guarantor->notes ?: 'No additional notes recorded.' }}
        </p>
    </section>

    {{-- RECORD INFORMATION --}}

    <section class="lr-card lr-section">
        <div class="lr-section-heading">
            <div class="lr-section-icon">
                <i data-lucide="clipboard-list" class="h-4 w-4"></i>
            </div>

            <div>
                <h2 class="lr-section-title">Record information</h2>
                <p class="lr-muted mt-1 text-[11px]">
                    Registration and record tracking details.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @foreach([
                'Guarantor record number' => '#' . $guarantor->id,
                'Registered by' => $guarantor->createdBy?->name ?? 'System',
                'Registration date' => $guarantor->created_at?->format('d M Y, h:i A'),
                'Last updated' => $guarantor->updated_at?->format('d M Y, h:i A'),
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

    {{-- DELETE ACTION --}}

    @can('delete guarantors')
        @if($guarantor->status !== 'active')
            <div class="flex justify-end">
                <form action="{{ route('guarantors.destroy', $guarantor) }}"
                      method="POST"
                      onsubmit="return confirm('Are you sure you want to delete this guarantor record?')">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="lr-btn lr-btn-danger">
                        <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                        Delete this guarantor
                    </button>
                </form>
            </div>
        @endif
    @endcan

</div>

{{-- NOTIFICATION MODAL --}}

@if($lasModalOpen)
    <div class="las-notice-overlay"
         id="las_notice_overlay"
         data-las-notice-overlay>

        @if($lasModalType === 'success')
            <div class="las-notice-celebration" aria-hidden="true">
                <span></span>
                <span></span>
                <span></span>
                <span></span>
                <span></span>
                <span></span>
                <span></span>
                <span></span>
                <span></span>
                <span></span>
            </div>
        @endif

        <section class="las-notice-dialog las-notice-{{ $lasModalType }}"
                 role="dialog"
                 aria-modal="true"
                 aria-labelledby="las_notice_title"
                 aria-describedby="las_notice_description"
                 tabindex="-1"
                 data-las-notice-dialog>

            <div class="las-notice-header">
                <span class="las-notice-icon" aria-hidden="true">
                    @if($lasModalType === 'success')
                        <i data-lucide="check-circle"></i>
                    @elseif($lasModalType === 'error')
                        <i data-lucide="alert-circle"></i>
                    @elseif($lasModalType === 'warning')
                        <i data-lucide="alert-triangle"></i>
                    @else
                        <i data-lucide="info"></i>
                    @endif
                </span>

                <div class="las-notice-heading-wrap">
                    <h2 id="las_notice_title">{{ $lasModalTitle }}</h2>

                    <p id="las_notice_description">
                        @if($lasModalType === 'success')
                            Great news! Your action has been completed.
                        @elseif($lasModalType === 'error')
                            Please review the details and try again.
                        @elseif($lasModalType === 'warning')
                            Please review the message below.
                        @else
                            Review the information below.
                        @endif
                    </p>
                </div>

                <button type="button"
                        id="las_notice_close"
                        class="las-notice-x"
                        aria-label="Close notification"
                        data-las-notice-close>
                    &times;
                </button>
            </div>

            <div class="las-notice-body">
                <ul class="las-notice-messages">
                    @foreach($lasModalMessages as $message)
                        <li>{{ $message['message'] }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="las-notice-footer">
                <button type="button"
                        id="las_notice_ok"
                        class="las-notice-button"
                        data-las-notice-close>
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

    /*
    |--------------------------------------------------------------------------
    | Custom Status Dropdown
    |--------------------------------------------------------------------------
    */

    const dropdowns = document.querySelectorAll('[data-lr-dropdown]');

    function closeDropdown(dropdown, returnFocus = false) {
        const trigger = dropdown.querySelector('[data-lr-dropdown-trigger]');
        const menu = dropdown.querySelector('[data-lr-dropdown-menu]');

        dropdown.classList.remove('is-open');

        if (trigger) {
            trigger.setAttribute('aria-expanded', 'false');
        }

        if (menu) {
            menu.querySelectorAll('[data-lr-dropdown-option]').forEach(option => {
                option.setAttribute('tabindex', '-1');
            });
        }

        if (returnFocus && trigger) {
            trigger.focus();
        }
    }

    function closeAllDropdowns(except = null) {
        dropdowns.forEach(dropdown => {
            if (dropdown !== except) {
                closeDropdown(dropdown);
            }
        });
    }

    dropdowns.forEach(dropdown => {
        const nativeSelect = dropdown.querySelector('[data-lr-native-select]');
        const trigger = dropdown.querySelector('[data-lr-dropdown-trigger]');
        const label = dropdown.querySelector('[data-lr-dropdown-label]');
        const menu = dropdown.querySelector('[data-lr-dropdown-menu]');
        const options = Array.from(dropdown.querySelectorAll('[data-lr-dropdown-option]'));

        if (!nativeSelect || !trigger || !label || !menu || !options.length) {
            return;
        }

        function syncDropdown() {
            const selectedOption = nativeSelect.options[nativeSelect.selectedIndex];

            label.textContent = selectedOption
                ? selectedOption.textContent.trim()
                : 'Select status';

            options.forEach(option => {
                const selected = option.dataset.optionValue === nativeSelect.value;

                option.classList.toggle('is-selected', selected);
                option.setAttribute('aria-selected', selected ? 'true' : 'false');
            });
        }

        function openDropdown(focusSelected = false) {
            closeAllDropdowns(dropdown);

            dropdown.classList.add('is-open');
            trigger.setAttribute('aria-expanded', 'true');

            options.forEach(option => {
                option.setAttribute('tabindex', '0');
            });

            if (focusSelected) {
                const selected = options.find(option =>
                    option.dataset.optionValue === nativeSelect.value
                );

                (selected || options[0])?.focus();
            }
        }

        function chooseOption(option) {
            const value = option.dataset.optionValue;

            if (value === undefined) {
                return;
            }

            nativeSelect.value = value;

            nativeSelect.dispatchEvent(new Event('input', {
                bubbles: true
            }));

            nativeSelect.dispatchEvent(new Event('change', {
                bubbles: true
            }));

            syncDropdown();
            closeDropdown(dropdown);
            trigger.focus();
        }

        trigger.addEventListener('click', function () {
            const isOpen = dropdown.classList.contains('is-open');

            if (isOpen) {
                closeDropdown(dropdown);
            } else {
                openDropdown();
            }
        });

        trigger.addEventListener('keydown', function (event) {
            if (['ArrowDown', 'ArrowUp', 'Enter', ' '].includes(event.key)) {
                event.preventDefault();
                openDropdown(true);
            }
        });

        options.forEach((option, index) => {
            option.addEventListener('click', function () {
                chooseOption(option);
            });

            option.addEventListener('keydown', function (event) {
                if (event.key === 'ArrowDown') {
                    event.preventDefault();
                    options[(index + 1) % options.length].focus();
                }

                if (event.key === 'ArrowUp') {
                    event.preventDefault();
                    options[(index - 1 + options.length) % options.length].focus();
                }

                if (event.key === 'Home') {
                    event.preventDefault();
                    options[0].focus();
                }

                if (event.key === 'End') {
                    event.preventDefault();
                    options[options.length - 1].focus();
                }

                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    chooseOption(option);
                }

                if (event.key === 'Escape') {
                    event.preventDefault();
                    closeDropdown(dropdown, true);
                }

                if (event.key === 'Tab') {
                    closeDropdown(dropdown);
                }
            });
        });

        nativeSelect.addEventListener('change', syncDropdown);

        syncDropdown();
    });

    document.addEventListener('click', function (event) {
        dropdowns.forEach(dropdown => {
            if (!dropdown.contains(event.target)) {
                closeDropdown(dropdown);
            }
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeAllDropdowns();
        }
    });

    /*
    |--------------------------------------------------------------------------
    | Notification Modal
    |--------------------------------------------------------------------------
    */

    const overlay = document.querySelector('[data-las-notice-overlay]');

    if (!overlay) {
        return;
    }

    const dialog = overlay.querySelector('[data-las-notice-dialog]');
    const closeButtons = overlay.querySelectorAll('[data-las-notice-close]');

    if (!dialog) {
        return;
    }

    let noticeClosed = false;
    let previouslyFocusedElement = document.activeElement;
    let previousBodyOverflow = document.body.style.overflow;

    /*
     * Prevent the page behind the notification from scrolling.
     */

    document.body.classList.add('las-notice-open');
    document.body.style.overflow = 'hidden';

    /*
     * Find all controls that can receive keyboard focus inside the modal.
     */

    function getFocusableElements() {
        return Array.from(dialog.querySelectorAll(
            'a[href], button:not([disabled]), input:not([disabled]), ' +
            'select:not([disabled]), textarea:not([disabled]), ' +
            '[tabindex]:not([tabindex="-1"])'
        )).filter(element => {
            return element.offsetWidth > 0 ||
                element.offsetHeight > 0 ||
                element === document.activeElement;
        });
    }

    /*
     * Close modal safely and restore page state and keyboard focus.
     */

    function closeNotice() {
        if (noticeClosed) {
            return;
        }

        noticeClosed = true;

        overlay.remove();

        document.body.classList.remove('las-notice-open');
        document.body.style.overflow = previousBodyOverflow;

        if (
            previouslyFocusedElement &&
            previouslyFocusedElement.isConnected &&
            typeof previouslyFocusedElement.focus === 'function'
        ) {
            previouslyFocusedElement.focus();
        }
    }

    /*
     * Attach close events to both the X and Okay buttons.
     */

    closeButtons.forEach(button => {
        button.addEventListener('click', closeNotice);
    });

    /*
     * Clicking the dark backdrop closes the modal.
     * Clicking inside the dialog does not.
     */

    overlay.addEventListener('click', function (event) {
        if (event.target === overlay) {
            closeNotice();
        }
    });

    /*
     * Keyboard accessibility:
     * - Escape closes the modal.
     * - Tab stays inside the modal.
     * - Shift + Tab cycles backwards.
     */

    document.addEventListener('keydown', function (event) {
        if (noticeClosed || !overlay.isConnected) {
            return;
        }

        if (event.key === 'Escape') {
            event.preventDefault();
            closeNotice();
            return;
        }

        if (event.key !== 'Tab') {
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

        if (event.shiftKey) {
            if (
                document.activeElement === firstElement ||
                document.activeElement === dialog
            ) {
                event.preventDefault();
                lastElement.focus();
            }
        } else {
            if (document.activeElement === lastElement) {
                event.preventDefault();
                firstElement.focus();
            }
        }
    });

    /*
     * Keep keyboard focus inside the modal while it is open.
     */

    document.addEventListener('focusin', function (event) {
        if (
            noticeClosed ||
            !overlay.isConnected ||
            dialog.contains(event.target)
        ) {
            return;
        }

        dialog.focus();
    });

    /*
     * Initial focus:
     * Focus the Okay button first, falling back to the dialog.
     */

    const initialFocus = overlay.querySelector('#las_notice_ok');

    if (initialFocus) {
        initialFocus.focus();
    } else {
        dialog.focus();
    }
});
</script>
@endpush