@extends('layouts.app')

@section('title', 'Customer Approvals')
@section('page-title', 'Customer Approvals')
@section('page-description', 'Review customer registrations and approve eligible customers.')

@section('content')

@php
    $filter = $filter ?? request('filter', 'pending');
@endphp

<style>
    /* =========================================================
       LENDAXIS CUSTOMER APPROVALS
    ========================================================= */

    .approvals-page {
        --approval-navy: #1e3a8a;
        --approval-navy-dark: #172f70;
        --approval-text: #172033;
        --approval-muted: #64748b;
        --approval-border: #dbe2ea;
        --approval-surface: #ffffff;
        --approval-radius: 8px;
        color: var(--approval-text);
    }

    .approvals-page,
    .approvals-page * {
        box-sizing: border-box;
    }

    .approvals-page .approval-card {
        min-width: 0;
        background: var(--approval-surface);
        border: 1px solid var(--approval-border);
        border-radius: var(--approval-radius);
        box-shadow: none !important;
    }

    .approvals-page .approval-heading {
        color: var(--approval-text);
        font-size: 17px;
        font-weight: 800;
        letter-spacing: -.02em;
    }

    .approvals-page .approval-subheading {
        margin-top: 4px;
        color: var(--approval-muted);
        font-size: 12px;
        line-height: 1.5;
    }

    /* Search */

    .approvals-page .approval-toolbar {
        display: flex;
        flex-direction: row;
        align-items: center;
        flex-wrap: nowrap;
        gap: 8px;
        width: 100%;
        max-width: 510px;
        min-width: 0;
    }

    .approvals-page .approval-search-wrap {
        position: relative;
        flex: 1 1 220px;
        min-width: 110px;
    }

    .approvals-page .approval-search-icon {
        position: absolute;
        top: 50%;
        left: 11px;
        width: 14px;
        height: 14px;
        transform: translateY(-50%);
        color: #94a3b8;
        pointer-events: none;
    }

    .approvals-page .approval-field {
        display: block;
        width: 100%;
        min-width: 0;
        min-height: 38px;
        height: 38px;
        padding: 0 11px;
        border: 1px solid #cbd5e1;
        border-radius: var(--approval-radius);
        background: #ffffff;
        color: #334155;
        font-size: 12px;
        font-weight: 500;
        outline: none;
        box-shadow: none !important;
        transition: border-color .15s ease;
    }

    .approvals-page .approval-search {
        padding-left: 36px;
    }

    .approvals-page .approval-field::placeholder {
        color: #94a3b8;
        font-weight: 400;
    }

    .approvals-page .approval-field:hover {
        border-color: #94a3b8;
    }

    .approvals-page .approval-field:focus,
    .approvals-page .approval-field:focus-visible {
        border-color: var(--approval-navy) !important;
        outline: none !important;
        box-shadow: none !important;
    }

    /* Buttons */

    .approvals-page .approval-button {
        display: inline-flex;
        min-height: 38px;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 0 13px;
        border: 1px solid transparent;
        border-radius: var(--approval-radius);
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
        cursor: pointer;
        text-decoration: none;
        box-shadow: none !important;
        transition: background-color .15s ease, border-color .15s ease, color .15s ease;
    }

    .approvals-page .approval-button:focus-visible {
        outline: 2px solid var(--approval-navy);
        outline-offset: 2px;
    }

    .approvals-page .btn-navy {
        color: #ffffff;
        background: var(--approval-navy);
        border-color: var(--approval-navy);
    }

    .approvals-page .btn-navy:hover {
        background: var(--approval-navy-dark);
        border-color: var(--approval-navy-dark);
    }

    .approvals-page .btn-approve {
        color: #166534;
        background: #f0fdf4;
        border-color: #bbf7d0;
    }

    .approvals-page .btn-approve:hover {
        color: #ffffff;
        background: #15803d;
        border-color: #15803d;
    }

    .approvals-page .btn-reject {
        color: #b91c1c;
        background: #fef2f2;
        border-color: #fecaca;
    }

    .approvals-page .btn-reject:hover {
        color: #ffffff;
        background: #b91c1c;
        border-color: #b91c1c;
    }

    .approvals-page .approval-button:disabled {
        opacity: .4;
        cursor: not-allowed;
    }

    /* Table */

    .approvals-page .approval-table-wrap {
        position: relative;
        width: 100%;
        overflow-x: auto;
        scrollbar-width: thin;
        scrollbar-color: #b8c7dc #f1f5fb;
    }

    .approvals-page .approval-table {
        width: 100%;
        min-width: 1850px;
        border-collapse: separate;
        border-spacing: 0;
        table-layout: fixed;
        text-align: left;
    }

    .approvals-page .approval-table thead th {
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

    .approvals-page .approval-table tbody tr {
        background: #f3f6fc;
        transition: background-color .12s ease;
    }

    .approvals-page .approval-table tbody tr:nth-child(even) {
        background: #eaf0fa;
    }

    .approvals-page .approval-table tbody tr:hover {
        background: #dce7f8;
    }

    .approvals-page .approval-table tbody td {
        padding: 12px 13px;
        border-bottom: 1px solid #d6dfed;
        color: #243653;
        font-size: 11px;
        font-weight: 500;
        vertical-align: middle;
        overflow-wrap: anywhere;
    }

    .approvals-page .approval-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .approvals-page .customer-number {
        color: var(--approval-navy);
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .approvals-page .customer-primary {
        color: #243653;
        font-size: 11px;
        font-weight: 800;
    }

    .approvals-page .customer-table-value {
        color: #243653;
        font-size: 11px;
        font-weight: 600;
    }

    .approvals-page .customer-table-muted {
        color: #64748b;
        font-size: 11px;
    }

    /* Guarantor count */

    .approvals-page .guarantor-active,
    .approvals-page .guarantor-missing {
        display: inline-flex;
        min-height: 23px;
        align-items: center;
        gap: 5px;
        padding: 3px 8px;
        border: 1px solid #bbf7d0;
        border-radius: 5px;
        background: #f0fdf4;
        color: #15803d;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .approvals-page .guarantor-missing {
        border-color: #fecaca;
        background: #fef2f2;
        color: #b91c1c;
    }

    /* Status */

    .approvals-page .approval-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 5px 9px;
        border: 1px solid transparent;
        border-radius: 5px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .approvals-page .status-approved {
        color: #166534;
        background: #f0fdf4;
        border-color: #bbf7d0;
    }

    .approvals-page .status-rejected {
        color: #991b1b;
        background: #fef2f2;
        border-color: #fecaca;
    }

    /* =========================================================
       THREE-DOT ACTION MENU
    ========================================================= */

    .approvals-page .approval-action-cell {
        position: relative;
        text-align: right;
        overflow: visible !important;
    }

    .approvals-page .approval-menu {
        position: relative;
        display: inline-block;
        text-align: left;
    }

    .approvals-page .approval-menu-trigger {
        display: inline-flex;
        width: 34px;
        height: 34px;
        align-items: center;
        justify-content: center;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        background: #ffffff;
        color: #475569;
        cursor: pointer;
        list-style: none;
        outline: none;
        transition: background-color .15s ease, border-color .15s ease, color .15s ease;
    }

    .approvals-page .approval-menu-trigger::-webkit-details-marker {
        display: none;
    }

    .approvals-page .approval-menu-trigger::marker {
        content: '';
    }

    .approvals-page .approval-menu-trigger:hover,
    .approvals-page .approval-menu[open] .approval-menu-trigger {
        border-color: var(--approval-navy);
        background: #eff4ff;
        color: var(--approval-navy);
    }

    .approvals-page .approval-menu-trigger:focus-visible {
        border-color: var(--approval-navy);
        outline: 2px solid var(--approval-navy);
        outline-offset: 2px;
    }

    .approvals-page .approval-menu-trigger svg {
        width: 18px;
        height: 18px;
    }

    .approvals-page .approval-menu-content {
        position: fixed;
        z-index: 99999;
        display: none;
        width: 190px;
        max-width: calc(100vw - 16px);
        max-height: calc(100vh - 16px);
        overflow-y: auto;
        padding: 5px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #ffffff;
        box-shadow: 0 8px 20px rgba(15, 23, 42, .16);
    }

    .approvals-page .approval-menu[open] .approval-menu-content {
        display: block;
    }

    .approvals-page .approval-menu-item {
        display: flex;
        width: 100%;
        min-height: 36px;
        align-items: center;
        gap: 9px;
        padding: 8px 10px;
        border: 0;
        border-radius: 5px;
        background: transparent;
        color: #334155;
        font-size: 12px;
        font-weight: 600;
        text-align: left;
        text-decoration: none;
        cursor: pointer;
        transition: background-color .12s ease, color .12s ease;
    }

    .approvals-page .approval-menu-item:hover,
    .approvals-page .approval-menu-item:focus-visible {
        background: #eff4ff;
        color: var(--approval-navy);
        outline: none;
    }

    .approvals-page .approval-menu-item.approve-item {
        color: #15803d;
    }

    .approvals-page .approval-menu-item.approve-item:hover {
        background: #f0fdf4;
        color: #166534;
    }

    .approvals-page .approval-menu-item.reject-item {
        color: #b91c1c;
    }

    .approvals-page .approval-menu-item.reject-item:hover {
        background: #fef2f2;
        color: #991b1b;
    }

    .approvals-page .approval-menu-item:disabled {
        opacity: .4;
        cursor: not-allowed;
        background: transparent;
    }

    .approvals-page .approval-menu-item svg {
        width: 15px;
        height: 15px;
        flex-shrink: 0;
    }

    .approvals-page .approval-menu-divider {
        height: 1px;
        margin: 4px 2px;
        background: #e2e8f0;
    }

    /* =========================================================
       APPROVAL / REJECTION POPUP
    ========================================================= */

    .approvals-page .approval-modal {
        position: fixed;
        inset: 0;
        z-index: 100000;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 18px;
        background: rgba(15, 23, 42, .58);
        backdrop-filter: blur(2px);
    }

    .approvals-page .approval-modal[hidden] {
        display: none !important;
    }

    .approvals-page .approval-modal-dialog {
        position: relative;
        width: 100%;
        max-width: 450px;
        max-height: calc(100vh - 36px);
        overflow-y: auto;
        border: 1px solid #dbe2ea;
        border-radius: 10px;
        background: #ffffff;
        color: #172033;
        box-shadow: 0 18px 55px rgba(15, 23, 42, .25);
        animation: approvalModalIn .16s ease-out;
    }

    @keyframes approvalModalIn {
        from {
            opacity: 0;
            transform: translateY(8px) scale(.985);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .approvals-page .approval-modal-header {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 20px 20px 16px;
        border-bottom: 1px solid #e2e8f0;
    }

    .approvals-page .approval-modal-icon {
        display: flex;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
    }

    .approvals-page .approval-modal-icon svg {
        width: 21px;
        height: 21px;
    }

    .approvals-page .approval-modal-icon.approve-icon {
        color: #15803d;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
    }

    .approvals-page .approval-modal-icon.reject-icon {
        color: #b91c1c;
        background: #fef2f2;
        border: 1px solid #fecaca;
    }

    .approvals-page .approval-modal-title {
        margin: 0;
        color: #172033;
        font-size: 15px;
        font-weight: 800;
        line-height: 1.4;
    }

    .approvals-page .approval-modal-description {
        margin-top: 4px;
        color: #64748b;
        font-size: 12px;
        line-height: 1.55;
    }

    .approvals-page .approval-modal-close {
        display: inline-flex;
        width: 30px;
        height: 30px;
        flex: 0 0 30px;
        align-items: center;
        justify-content: center;
        margin-left: auto;
        border: 1px solid transparent;
        border-radius: 6px;
        background: transparent;
        color: #64748b;
        cursor: pointer;
    }

    .approvals-page .approval-modal-close:hover {
        border-color: #e2e8f0;
        background: #f8fafc;
        color: #172033;
    }

    .approvals-page .approval-modal-close svg {
        width: 17px;
        height: 17px;
    }

    .approvals-page .approval-modal-body {
        padding: 18px 20px 20px;
    }

    .approvals-page .approval-modal-customer {
        margin-bottom: 15px;
        padding: 11px 12px;
        border: 1px solid #dbe2ea;
        border-radius: 7px;
        background: #f8fafc;
    }

    .approvals-page .approval-modal-customer-label {
        color: #64748b;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .04em;
        text-transform: uppercase;
    }

    .approvals-page .approval-modal-customer-name {
        margin-top: 3px;
        color: #172033;
        font-size: 13px;
        font-weight: 800;
    }

    .approvals-page .approval-modal-customer-number {
        margin-top: 2px;
        color: #64748b;
        font-size: 11px;
    }

    .approvals-page .approval-modal-label {
        display: block;
        margin-bottom: 6px;
        color: #334155;
        font-size: 11px;
        font-weight: 800;
    }

    .approvals-page .approval-modal-textarea {
        display: block;
        width: 100%;
        min-height: 110px;
        padding: 10px 11px;
        resize: vertical;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        background: #ffffff;
        color: #334155;
        font-family: inherit;
        font-size: 12px;
        line-height: 1.5;
        outline: none;
        box-shadow: none !important;
        transition: border-color .15s ease;
    }

    .approvals-page .approval-modal-textarea::placeholder {
        color: #94a3b8;
    }

    .approvals-page .approval-modal-textarea:focus {
        border-color: var(--approval-navy);
        outline: none;
        box-shadow: none !important;
    }

    .approvals-page .approval-modal-hint {
        margin-top: 6px;
        color: #64748b;
        font-size: 10px;
        line-height: 1.5;
    }

    .approvals-page .approval-modal-warning {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        margin-top: 13px;
        padding: 10px 11px;
        border: 1px solid #fde68a;
        border-radius: 7px;
        background: #fffbeb;
        color: #92400e;
        font-size: 11px;
        line-height: 1.5;
    }

    .approvals-page .approval-modal-warning svg {
        width: 15px;
        height: 15px;
        flex: 0 0 15px;
        margin-top: 1px;
    }

    /* Modal buttons: Cancel left, Confirm right */

    .approvals-page .approval-modal-actions {
        display: flex;
        flex-direction: row;
        align-items: center;
        justify-content: space-between;
        flex-wrap: nowrap;
        gap: 10px;
        width: 100%;
        margin-top: 18px;
    }

    .approvals-page .approval-modal-actions .approval-button {
        flex: 0 1 auto;
        min-width: 120px;
    }

    .approvals-page .approval-modal-cancel {
        color: #475569;
        background: #ffffff;
        border-color: #cbd5e1;
    }

    .approvals-page .approval-modal-cancel:hover {
        background: #f8fafc;
        border-color: #94a3b8;
    }

    .approvals-page .approval-modal-confirm-approve {
        color: #ffffff;
        background: #15803d;
        border-color: #15803d;
    }

    .approvals-page .approval-modal-confirm-approve:hover {
        background: #166534;
        border-color: #166534;
    }

    .approvals-page .approval-modal-confirm-reject {
        color: #ffffff;
        background: #b91c1c;
        border-color: #b91c1c;
    }

    .approvals-page .approval-modal-confirm-reject:hover {
        background: #991b1b;
        border-color: #991b1b;
    }

    /* Empty state */

    .approvals-page .approval-empty {
        padding: 48px 20px !important;
        text-align: center;
    }

    .approvals-page .approval-empty-title {
        color: var(--approval-text);
        font-size: 13px;
        font-weight: 800;
    }

    .approvals-page .approval-empty-description {
        margin-top: 5px;
        color: var(--approval-muted);
        font-size: 12px;
    }

    /* Pagination */

    .approvals-page nav[role="navigation"] {
        font-size: 12px;
    }

    .approvals-page nav[role="navigation"] a,
    .approvals-page nav[role="navigation"] span {
        box-shadow: none !important;
    }

    /* =========================================================
       DARK MODE
    ========================================================= */

    .dark .approvals-page {
        --approval-text: #e2e8f0;
        --approval-muted: #94a3b8;
        --approval-border: #334155;
        --approval-surface: #172033;
        color: var(--approval-text);
    }

    .dark .approvals-page .approval-card {
        background: var(--approval-surface);
        border-color: var(--approval-border);
    }

    .dark .approvals-page .approval-field {
        background: #111c2e;
        border-color: #475569;
        color: #e2e8f0;
    }

    .dark .approvals-page .approval-field::placeholder {
        color: #64748b;
    }

    .dark .approvals-page .approval-field:focus {
        border-color: #8eaff0 !important;
    }

    .dark .approvals-page .approval-table-wrap {
        scrollbar-color: #475569 #172033;
    }

    .dark .approvals-page .approval-table thead th {
        background: #172b50;
        border-color: #334155;
        color: #dbe5f4;
    }

    .dark .approvals-page .approval-table tbody tr {
        background: #1b2940;
    }

    .dark .approvals-page .approval-table tbody tr:nth-child(even) {
        background: #202f49;
    }

    .dark .approvals-page .approval-table tbody tr:hover {
        background: #2a4063;
    }

    .dark .approvals-page .approval-table tbody td {
        border-color: #34445e;
        color: #dbe5f4;
    }

    .dark .approvals-page .customer-primary,
    .dark .approvals-page .customer-table-value {
        color: #e2e8f0;
    }

    .dark .approvals-page .customer-table-muted {
        color: #94a3b8;
    }

    .dark .approvals-page .customer-number {
        color: #93b4f5;
    }

    .dark .approvals-page .guarantor-active {
        color: #6ee7b7;
        background: #052e16;
        border-color: #166534;
    }

    .dark .approvals-page .guarantor-missing {
        color: #fca5a5;
        background: #450a0a;
        border-color: #991b1b;
    }

    .dark .approvals-page .status-approved {
        color: #86efac;
        background: #052e16;
        border-color: #166534;
    }

    .dark .approvals-page .status-rejected {
        color: #fca5a5;
        background: #450a0a;
        border-color: #991b1b;
    }

    .dark .approvals-page .approval-menu-trigger {
        color: #cbd5e1;
        background: #111c2e;
        border-color: #475569;
    }

    .dark .approvals-page .approval-menu-trigger:hover,
    .dark .approvals-page .approval-menu[open] .approval-menu-trigger {
        color: #bfdbfe;
        background: #263a5b;
        border-color: #8eaff0;
    }

    .dark .approvals-page .approval-menu-content {
        background: #172033;
        border-color: #475569;
        box-shadow: 0 8px 20px rgba(0, 0, 0, .3);
    }

    .dark .approvals-page .approval-menu-item {
        color: #cbd5e1;
    }

    .dark .approvals-page .approval-menu-item:hover {
        background: #263a5b;
        color: #bfdbfe;
    }

    .dark .approvals-page .approval-menu-item.approve-item {
        color: #86efac;
    }

    .dark .approvals-page .approval-menu-item.approve-item:hover {
        background: #052e16;
        color: #bbf7d0;
    }

    .dark .approvals-page .approval-menu-item.reject-item {
        color: #fca5a5;
    }

    .dark .approvals-page .approval-menu-item.reject-item:hover {
        background: #450a0a;
        color: #fecaca;
    }

    .dark .approvals-page .approval-menu-divider {
        background: #334155;
    }

    /* Modal dark mode */

    .dark .approvals-page .approval-modal-dialog {
        background: #172033;
        border-color: #334155;
        color: #e2e8f0;
    }

    .dark .approvals-page .approval-modal-header {
        border-color: #334155;
    }

    .dark .approvals-page .approval-modal-title {
        color: #e2e8f0;
    }

    .dark .approvals-page .approval-modal-description,
    .dark .approvals-page .approval-modal-hint {
        color: #94a3b8;
    }

    .dark .approvals-page .approval-modal-close {
        color: #94a3b8;
    }

    .dark .approvals-page .approval-modal-close:hover {
        background: #263449;
        border-color: #475569;
        color: #e2e8f0;
    }

    .dark .approvals-page .approval-modal-customer {
        background: #111c2e;
        border-color: #334155;
    }

    .dark .approvals-page .approval-modal-customer-label,
    .dark .approvals-page .approval-modal-customer-number {
        color: #94a3b8;
    }

    .dark .approvals-page .approval-modal-customer-name {
        color: #e2e8f0;
    }

    .dark .approvals-page .approval-modal-label {
        color: #cbd5e1;
    }

    .dark .approvals-page .approval-modal-textarea {
        background: #111c2e;
        border-color: #475569;
        color: #e2e8f0;
    }

    .dark .approvals-page .approval-modal-textarea:focus {
        border-color: #8eaff0;
    }

    .dark .approvals-page .approval-modal-warning {
        background: #422006;
        border-color: #78350f;
        color: #fcd34d;
    }

    .dark .approvals-page .approval-modal-cancel {
        background: #202f49;
        border-color: #475569;
        color: #cbd5e1;
    }

    .dark .approvals-page .approval-modal-cancel:hover {
        background: #263a5b;
        border-color: #64748b;
    }

    /* Responsive */

    @media (max-width: 1023px) {
        .approvals-page .approval-toolbar {
            max-width: 100%;
        }
    }

    @media (max-width: 640px) {
        .approvals-page .approval-toolbar {
            flex-wrap: wrap;
            max-width: 100%;
        }

        .approvals-page .approval-search-wrap {
            flex: 1 1 100%;
        }

        .approvals-page .approval-table {
            min-width: 1850px;
        }

        .approvals-page .approval-modal {
            padding: 12px;
        }

        .approvals-page .approval-modal-dialog {
            max-height: calc(100vh - 24px);
        }

        .approvals-page .approval-modal-header {
            padding: 16px 15px 13px;
        }

        .approvals-page .approval-modal-body {
            padding: 15px;
        }

        .approvals-page .approval-modal-actions {
            flex-direction: row;
            justify-content: space-between;
            flex-wrap: nowrap;
            gap: 8px;
        }

        .approvals-page .approval-modal-actions .approval-button {
            width: auto;
            min-width: 0;
            flex: 1 1 0;
        }
    }
</style>

<div class="approvals-page space-y-5">

    <div class="approval-card p-4 sm:p-5">

        {{-- Heading and search --}}
        <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">

            <div class="min-w-0">
                <h2 class="approval-heading">Customer Pending Approval</h2>
            </div>

            <form method="GET"
                  class="approval-toolbar"
                  action="{{ url()->current() }}">

                <div class="approval-search-wrap">
                    <i data-lucide="search" class="approval-search-icon"></i>

                    <input
                        type="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search customer..."
                        class="approval-field approval-search"
                        aria-label="Search customers"
                    >
                </div>

            </form>

        </div>

        {{-- Customer table --}}
        <div class="approval-table-wrap mt-5">

            <table class="approval-table">

                <colgroup>
                    <col style="width:130px">
                    <col style="width:145px">
                    <col style="width:180px">
                    <col style="width:135px">
                    <col style="width:145px">
                    <col style="width:190px">
                    <col style="width:145px">
                    <col style="width:150px">
                    <col style="width:155px">
                    <col style="width:130px">
                    <col style="width:150px">
                    <col style="width:240px">
                </colgroup>

                <thead>
                    <tr>
                        <th>Customer No.</th>
                        <th>First Name</th>
                        <th>Other Names</th>
                        <th>Phone</th>
                        <th>National ID</th>
                        <th>Email Address</th>
                        <th>Branch</th>
                        <th>Loan Officer</th>
                        <th>Guarantors</th>
                        <th>Submitted Date</th>
                        <th>Submitted By</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($customers as $customer)

                        @php
                            $otherNames = collect([
                                $customer->middle_name,
                                $customer->last_name,
                            ])->filter(fn ($name) => filled($name))->implode(' ');

                            $activeGuarantorsCount = (int) ($customer->active_guarantors_count ?? 0);
                        @endphp

                        <tr>

                            <td>
                                <span class="customer-number">
                                    {{ $customer->customer_number ?: '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="customer-primary">
                                    {{ $customer->first_name ?: '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="customer-table-value">
                                    {{ $otherNames ?: '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="customer-table-value">
                                    {{ $customer->phone ?: '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="customer-table-value">
                                    {{ $customer->national_id ?: '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="customer-table-value">
                                    {{ $customer->email ?: '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="customer-table-value">
                                    {{ $customer->branch?->name ?? '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="customer-table-value">
                                    {{ $customer->loanOfficer?->name ?? '—' }}
                                </span>
                            </td>

                            <td>
                                @if ($activeGuarantorsCount > 0)
                                    <span class="guarantor-active">
                                        {{ $activeGuarantorsCount }} Active
                                    </span>
                                @else
                                    <span class="guarantor-missing">
                                        0 Active
                                    </span>
                                @endif
                            </td>

                            <td>
                                <span class="customer-table-value">
                                    {{ $customer->created_at?->format('d M Y') ?? '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="customer-table-value">
                                    {{ $customer->createdBy?->name ?? 'Unknown' }}
                                </span>
                            </td>

                            {{-- Actions --}}
                            <td class="approval-action-cell">

                                @if($customer->approval_status === 'pending')

                                    @if(auth()->user()->can('approve customers') || auth()->user()->can('reject customers'))

                                        <details class="approval-menu">

                                            <summary
                                                class="approval-menu-trigger"
                                                aria-label="Customer actions"
                                                title="Customer actions"
                                            >
                                                <i data-lucide="ellipsis-vertical"></i>
                                            </summary>

                                            <div class="approval-menu-content">

                                                @can('approve customers')

                                                    @php
                                                        $cannotApproveOwnCustomer = (int) $customer->created_by === (int) auth()->id();
                                                        $missingActiveGuarantor = $activeGuarantorsCount < 1;
                                                        $approvalDisabled = $cannotApproveOwnCustomer || $missingActiveGuarantor;
                                                    @endphp

                                                    <button
                                                        type="button"
                                                        class="approval-menu-item approve-item"
                                                        data-approval-action="approve"
                                                        data-action-url="{{ route('customer-approvals.approve', $customer) }}"
                                                        data-customer-name="{{ trim($customer->first_name . ' ' . $otherNames) }}"
                                                        data-customer-number="{{ $customer->customer_number ?: '—' }}"
                                                        @disabled($approvalDisabled)
                                                        title="{{ $cannotApproveOwnCustomer
                                                            ? 'You cannot approve a customer you registered.'
                                                            : ($missingActiveGuarantor
                                                                ? 'At least one active guarantor is required.'
                                                                : 'Approve customer') }}"
                                                    >
                                                        <i data-lucide="check-circle"></i>
                                                        <span>Approve Customer</span>
                                                    </button>

                                                @endcan

                                                @can('approve customers')
                                                    @can('reject customers')
                                                        <div class="approval-menu-divider"></div>
                                                    @endcan
                                                @endcan

                                                @can('reject customers')

                                                    <button
                                                        type="button"
                                                        class="approval-menu-item reject-item"
                                                        data-approval-action="reject"
                                                        data-action-url="{{ route('customer-approvals.reject', $customer) }}"
                                                        data-customer-name="{{ trim($customer->first_name . ' ' . $otherNames) }}"
                                                        data-customer-number="{{ $customer->customer_number ?: '—' }}"
                                                    >
                                                        <i data-lucide="x-circle"></i>
                                                        <span>Reject Customer</span>
                                                    </button>

                                                @endcan

                                            </div>

                                        </details>

                                    @else

                                        <span class="customer-table-muted">No actions available</span>

                                    @endif

                                @else

                                    <span class="approval-status
                                        {{ $customer->approval_status === 'approved'
                                            ? 'status-approved'
                                            : 'status-rejected' }}"
                                    >
                                        @if($customer->approval_status === 'approved')
                                            <i data-lucide="check-circle" class="h-3.5 w-3.5"></i>
                                        @else
                                            <i data-lucide="x-circle" class="h-3.5 w-3.5"></i>
                                        @endif

                                        {{ ucfirst($customer->approval_status) }}
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="12" class="approval-empty">

                                <div class="mx-auto mb-3 flex h-11 w-11 items-center justify-center rounded-lg bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-300">
                                    <i data-lucide="users" class="h-5 w-5"></i>
                                </div>

                                <div class="approval-empty-title">
                                    No customer registrations found
                                </div>

                                <p class="approval-empty-description">
                                    There are no customers matching the selected filter.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if($customers->hasPages())
            <div class="mt-5 border-t pt-4" style="border-color:var(--approval-border)">
                {{ $customers->withQueryString()->links() }}
            </div>
        @endif

    </div>

    {{-- =====================================================
         SHARED CUSTOMER APPROVAL / REJECTION MODAL
         The forms are outside the table and opened by JS.
    ====================================================== --}}

    <div
        class="approval-modal"
        id="customerApprovalModal"
        hidden
        aria-hidden="true"
    >
        <div
            class="approval-modal-dialog"
            role="dialog"
            aria-modal="true"
            aria-labelledby="approvalModalTitle"
            aria-describedby="approvalModalDescription"
        >

            <div class="approval-modal-header">

                <div class="approval-modal-icon" id="approvalModalIcon">
                    <i data-lucide="check-circle"></i>
                </div>

                <div class="min-w-0 flex-1">
                    <h3 class="approval-modal-title" id="approvalModalTitle">
                        Confirm Customer Action
                    </h3>

                    <p class="approval-modal-description" id="approvalModalDescription">
                        Review this action before continuing.
                    </p>
                </div>

                <button
                    type="button"
                    class="approval-modal-close"
                    data-close-approval-modal
                    aria-label="Close popup"
                >
                    <i data-lucide="x"></i>
                </button>

            </div>

            <div class="approval-modal-body">

                <div class="approval-modal-customer">
                    <div class="approval-modal-customer-label">
                        Customer
                    </div>

                    <div class="approval-modal-customer-name" id="approvalModalCustomerName">
                        —
                    </div>

                    <div class="approval-modal-customer-number" id="approvalModalCustomerNumber">
                        —
                    </div>
                </div>

                {{-- Approve confirmation form --}}
                <form
                    id="customerApproveForm"
                    method="POST"
                    action=""
                    hidden
                >
                    @csrf
                    @method('PATCH')

                    <p class="approval-modal-description" style="margin-top:0;color:#475569;">
                        Are you sure you want to approve this customer registration?
                        Once approved, the customer will proceed through the normal
                        approval process.
                    </p>

                    <div class="approval-modal-warning">
                        <i data-lucide="alert-triangle"></i>
                        <span>
                            Please confirm that the customer's registration details
                            have been reviewed and meet the approval requirements.
                        </span>
                    </div>

                    <div class="approval-modal-actions">
                        <button
                            type="button"
                            class="approval-button approval-modal-cancel"
                            data-close-approval-modal
                        >
                            Cancel
                        </button>

                        <button
                            type="submit"
                            class="approval-button approval-modal-confirm-approve"
                        >
                            <i data-lucide="check-circle" class="h-4 w-4"></i>
                            Confirm Approval
                        </button>
                    </div>
                </form>

                {{-- Reject form --}}
                <form
                    id="customerRejectForm"
                    method="POST"
                    action=""
                    hidden
                >
                    @csrf
                    @method('PATCH')

                    <label
                        for="approvalRejectionReason"
                        class="approval-modal-label"
                    >
                        Rejection Reason <span style="color:#dc2626;">*</span>
                    </label>

                    <textarea
                        id="approvalRejectionReason"
                        name="rejection_reason"
                        class="approval-modal-textarea"
                        required
                        minlength="5"
                        maxlength="2000"
                        rows="4"
                        placeholder="Clearly explain why this customer registration is being rejected..."
                    ></textarea>

                    <div class="approval-modal-actions">
                        <button
                            type="button"
                            class="approval-button approval-modal-cancel"
                            data-close-approval-modal
                        >
                            Cancel
                        </button>

                        <button
                            type="submit"
                            class="approval-button approval-modal-confirm-reject"
                        >
                            <i data-lucide="x-circle" class="h-4 w-4"></i>
                            Confirm Rejection
                        </button>
                    </div>
                </form>

            </div>

        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const page = document.querySelector('.approvals-page');

    if (!page) {
        return;
    }

    /* =========================================================
       CUSTOMER ACTION MENU POSITIONING
       Fixed positioning prevents clipping by table overflow.
    ========================================================= */

    const actionMenus = Array.from(
        page.querySelectorAll('.approval-menu')
    );

    function getMenuContent(menu) {
        return menu.querySelector('.approval-menu-content');
    }

    function getMenuTrigger(menu) {
        return menu.querySelector('.approval-menu-trigger');
    }

    function positionActionMenu(menu) {

        if (!menu || !menu.open) {
            return;
        }

        const trigger = getMenuTrigger(menu);
        const content = getMenuContent(menu);

        if (!trigger || !content) {
            return;
        }

        const triggerRect = trigger.getBoundingClientRect();

        content.style.left = '0px';
        content.style.top = '0px';

        const menuRect = content.getBoundingClientRect();

        const viewportWidth = document.documentElement.clientWidth;
        const viewportHeight = document.documentElement.clientHeight;
        const edgeGap = 8;
        const triggerGap = 6;

        let left = triggerRect.right - menuRect.width;

        left = Math.max(
            edgeGap,
            Math.min(left, viewportWidth - menuRect.width - edgeGap)
        );

        let top = triggerRect.bottom + triggerGap;

        if (top + menuRect.height > viewportHeight - edgeGap) {
            top = triggerRect.top - menuRect.height - triggerGap;
        }

        top = Math.max(
            edgeGap,
            Math.min(top, viewportHeight - menuRect.height - edgeGap)
        );

        content.style.left = `${left}px`;
        content.style.top = `${top}px`;
    }

    function closeActionMenus(except = null) {

        actionMenus.forEach(function (menu) {

            if (menu === except) {
                return;
            }

            menu.open = false;

            const content = getMenuContent(menu);

            if (content) {
                content.style.left = '';
                content.style.top = '';
            }
        });
    }

    actionMenus.forEach(function (menu) {

        menu.addEventListener('toggle', function () {

            if (menu.open) {

                closeActionMenus(menu);

                requestAnimationFrame(function () {
                    positionActionMenu(menu);
                });

            } else {

                const content = getMenuContent(menu);

                if (content) {
                    content.style.left = '';
                    content.style.top = '';
                }
            }
        });

    });

    /* =========================================================
       APPROVAL / REJECTION MODAL
    ========================================================= */

    const modal = document.getElementById('customerApprovalModal');

    const modalTitle = document.getElementById('approvalModalTitle');
    const modalDescription = document.getElementById('approvalModalDescription');
    const modalIcon = document.getElementById('approvalModalIcon');

    const customerName = document.getElementById('approvalModalCustomerName');
    const customerNumber = document.getElementById('approvalModalCustomerNumber');

    const approveForm = document.getElementById('customerApproveForm');
    const rejectForm = document.getElementById('customerRejectForm');
    const rejectionReason = document.getElementById('approvalRejectionReason');

    let previouslyFocusedElement = null;

    function openApprovalModal(type, button) {

        if (!modal || !button) {
            return;
        }

        const actionUrl = button.dataset.actionUrl;
        const name = button.dataset.customerName || 'Unnamed Customer';
        const number = button.dataset.customerNumber || '—';

        if (!actionUrl) {
            return;
        }

        closeActionMenus();

        previouslyFocusedElement = button;

        customerName.textContent = name;
        customerNumber.textContent = `Customer No: ${number}`;

        if (type === 'approve') {

            approveForm.action = actionUrl;
            rejectForm.hidden = true;
            approveForm.hidden = false;

            modalTitle.textContent = 'Approve Customer';
            modalDescription.textContent =
                'Confirm that you want to approve this customer registration.';

            modalIcon.className = 'approval-modal-icon approve-icon';
            modalIcon.innerHTML = '<i data-lucide="check-circle"></i>';

        } else {

            rejectForm.action = actionUrl;
            approveForm.hidden = true;
            rejectForm.hidden = false;

            rejectionReason.value = '';

            modalTitle.textContent = 'Reject Customer';
        

            modalIcon.className = 'approval-modal-icon reject-icon';
            modalIcon.innerHTML = '<i data-lucide="x-circle"></i>';

        }

        modal.hidden = false;
        modal.setAttribute('aria-hidden', 'false');

        document.body.style.overflow = 'hidden';

        if (window.lucide) {
            window.lucide.createIcons();
        }

        requestAnimationFrame(function () {

            if (type === 'reject') {
                rejectionReason.focus();
            } else {
                const confirmButton = approveForm.querySelector('button[type="submit"]');
                confirmButton?.focus();
            }

        });
    }

    function closeApprovalModal() {

        if (!modal || modal.hidden) {
            return;
        }

        modal.hidden = true;
        modal.setAttribute('aria-hidden', 'true');

        document.body.style.overflow = '';

        approveForm.hidden = true;
        rejectForm.hidden = true;

        approveForm.action = '';
        rejectForm.action = '';

        rejectionReason.value = '';

        if (previouslyFocusedElement) {
            previouslyFocusedElement.focus();
            previouslyFocusedElement = null;
        }
    }

    /*
     * Open the correct popup from the three-dot action menu.
     */
    page.addEventListener('click', function (event) {

        const actionButton = event.target.closest('[data-approval-action]');

        if (!actionButton) {
            return;
        }

        event.preventDefault();

        const type = actionButton.dataset.approvalAction;

        if (type !== 'approve' && type !== 'reject') {
            return;
        }

        openApprovalModal(type, actionButton);
    });

    /*
     * Close popup buttons.
     */
    modal?.querySelectorAll('[data-close-approval-modal]').forEach(function (button) {

        button.addEventListener('click', function () {
            closeApprovalModal();
        });

    });

    /*
     * Close when clicking the dark backdrop, but not the dialog.
     */
    modal?.addEventListener('click', function (event) {

        if (event.target === modal) {
            closeApprovalModal();
        }

    });

    /*
     * Escape closes the popup and action menus.
     */
    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {

            if (modal && !modal.hidden) {
                closeApprovalModal();
                return;
            }

            closeActionMenus();
        }

    });

    /*
     * Close action menus when clicking outside.
     */
    document.addEventListener('click', function (event) {

        if (!event.target.closest('.approval-menu')) {
            closeActionMenus();
        }

    });

    /*
     * Close action menus when the page or table scrolls.
     */
    window.addEventListener('scroll', function () {
        closeActionMenus();
    }, true);

    /*
     * Close menus on viewport resize.
     */
    window.addEventListener('resize', function () {
        closeActionMenus();
    });

    /*
     * Prevent accidental empty rejection submissions.
     * HTML required/minlength validation remains enabled.
     */
    rejectForm?.addEventListener('submit', function (event) {

        const reason = rejectionReason.value.trim();

        if (reason.length < 5) {
            event.preventDefault();

            rejectionReason.setCustomValidity(
                'Please provide a rejection reason of at least 5 characters.'
            );

            rejectionReason.reportValidity();
            rejectionReason.focus();

            return;
        }

        rejectionReason.setCustomValidity('');
    });

    rejectionReason?.addEventListener('input', function () {
        rejectionReason.setCustomValidity('');
    });

});
</script>

@endsection