@extends('layouts.app')

@section('title', 'Staff Management')
@section('page-title', 'Staff Management')

@section('content')

@php
    $spSuccessMessage = session('success') ?: session('status');
    $spErrorMessage = session('error') ?: session('danger');
    $spValidationErrors = $errors->all();

    $spModalType = $spErrorMessage || count($spValidationErrors)
        ? 'error'
        : ($spSuccessMessage ? 'success' : 'info');

    $spModalMessage = $spErrorMessage ?: $spSuccessMessage;

    if (!$spModalMessage && count($spValidationErrors)) {
        $spModalMessage = 'Please check the information below and try again.';
    }

    $spModalTitle = $spErrorMessage
        ? 'Unable to complete request'
        : ($spSuccessMessage ? 'Success' : 'Please check your information');
@endphp

<style>
    /* =====================================================
       LENDAXIS - STAFF MANAGEMENT
       DIRECTORY + FEEDBACK + CONFIRMATION MODALS
    ===================================================== */

    .staff-page {
        --sp-navy: #1e3a8a;
        --sp-navy-dark: #172f70;
        --sp-border: #d6dfed;
        --sp-muted: #64748b;
        --sp-text: #243653;
        --sp-surface: #ffffff;
        --sp-field: #ffffff;
        --sp-soft: #f3f6fc;
        --sp-header: #e4eaf6;
        --sp-row-even: #eaf0fa;
        --sp-row-hover: #dce7f8;
        --sp-radius: 8px;

        width: 100%;
        max-width: none;
        color: var(--sp-text);
    }

    .staff-page,
    .staff-page * {
        box-sizing: border-box;
    }

    /* HEADER */

    .staff-page .sp-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 17px;
    }

    .staff-page .sp-title {
        color: var(--sp-text);
        font-size: 21px;
        font-weight: 800;
        letter-spacing: -.4px;
    }

    .staff-page .sp-subtitle {
        margin-top: 5px;
        color: var(--sp-muted);
        font-size: 11px;
    }

    /* BUTTONS */

    .staff-page .sp-button {
        display: inline-flex;
        min-height: 38px;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 8px 14px;
        border: 1px solid transparent;
        border-radius: 7px;
        font-family: inherit;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease;
    }

    .staff-page .sp-button-primary {
        color: #fff;
        background: var(--sp-navy);
        border-color: var(--sp-navy);
    }

    .staff-page .sp-button-primary:hover {
        color: #fff;
        background: var(--sp-navy-dark);
        border-color: var(--sp-navy-dark);
    }

    .staff-page .sp-button-secondary {
        color: var(--sp-text);
        background: var(--sp-surface);
        border-color: var(--sp-border);
    }

    .staff-page .sp-button-secondary:hover {
        background: var(--sp-soft);
        border-color: #b8c7df;
    }

    /* MAIN DIRECTORY CARD */

    .staff-page .sp-card {
        min-width: 0;
        background: var(--sp-surface);
        border: 1px solid var(--sp-border);
        border-radius: var(--sp-radius);
        box-shadow: none;
    }

    .staff-page .sp-directory-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 15px 17px;
        border-bottom: 1px solid var(--sp-border);
    }

    .staff-page .sp-section-title {
        color: var(--sp-text);
        font-size: 13px;
        font-weight: 800;
    }

    .staff-page .sp-section-description {
        margin-top: 4px;
        color: var(--sp-muted);
        font-size: 10px;
    }

    /* FILTER BAR */

    .staff-page .sp-filter-section {
        padding: 13px 17px;
        background: var(--sp-surface);
        border-bottom: 1px solid var(--sp-border);
    }

    .staff-page .sp-filter-form {
        display: flex;
        width: 100%;
        align-items: center;
        gap: 10px;
    }

    .staff-page .sp-filter-search {
        flex: 1 1 auto;
        min-width: 0;
    }

    .staff-page .sp-input {
        display: block;
        width: 100%;
        min-width: 0;
        min-height: 39px;
        padding: 9px 11px;
        color: var(--sp-text);
        background: var(--sp-field);
        border: 1px solid var(--sp-border);
        border-radius: 7px;
        outline: none;
        box-shadow: none;
        font-family: inherit;
        font-size: 11px;
        transition: border-color .15s ease;
    }

    .staff-page .sp-input::placeholder {
        color: #94a3b8;
    }

    .staff-page .sp-input:hover {
        border-color: #b8c7df;
    }

    .staff-page .sp-input:focus {
        border: 1px solid var(--sp-navy);
        outline: none;
        box-shadow: none;
    }

    .staff-page .sp-filter-actions {
        display: flex;
        flex: 0 0 auto;
        align-items: center;
        justify-content: flex-end;
        gap: 7px;
        margin-left: auto;
    }

    .staff-page .sp-filter-actions .sp-button {
        flex-shrink: 0;
    }

    /* TABLE */

    .staff-page .sp-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .staff-page .sp-table {
        width: 100%;
        min-width: 1120px;
        border-collapse: separate;
        border-spacing: 0;
        color: #243653;
        font-size: 12px;
        text-align: left;
    }

    .staff-page .sp-table thead th {
        padding: 11px 13px;
        color: #1e3a8a;
        background: #e4eaf6;
        border-bottom: 1px solid #cbd5e8;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .045em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .staff-page .sp-table tbody tr {
        background: #f3f6fc;
        transition: background .12s ease;
    }

    .staff-page .sp-table tbody tr:nth-child(even) {
        background: #eaf0fa;
    }

    .staff-page .sp-table tbody tr:hover {
        background: #dce7f8;
    }

    .staff-page .sp-table tbody td {
        height: 48px;
        padding: 8px 13px;
        color: #243653;
        border-bottom: 1px solid #d6dfed;
        font-size: 11px;
        vertical-align: middle;
    }

    .staff-page .sp-table tbody tr:last-child td {
        border-bottom: none;
    }

    .staff-page .sp-primary-cell {
        color: #1e3a8a;
        font-weight: 800;
    }

    .staff-page .sp-muted-cell {
        color: #64748b !important;
    }

    /* ROLE TAGS */

    .staff-page .sp-role-list {
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
        min-width: 100px;
    }

    .staff-page .sp-role {
        display: inline-flex;
        align-items: center;
        padding: 4px 7px;
        color: #1e3a8a;
        background: #e4eaf6;
        border: 1px solid #cbd5e8;
        border-radius: 5px;
        font-size: 9px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* STATUS */

    .staff-page .sp-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 9px;
        border-radius: 5px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .staff-page .sp-status-active {
        color: #15803d;
        background: #15803d14;
    }

    .staff-page .sp-status-inactive {
        color: #b7791f;
        background: #b7791f18;
    }

    .staff-page .sp-status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    /* THREE-DOT ACTION MENU */

    .staff-page .sp-actions-dropdown {
        position: relative;
        display: flex;
        justify-content: flex-end;
    }

    .staff-page .sp-actions-trigger {
        display: inline-flex;
        width: 33px;
        height: 33px;
        align-items: center;
        justify-content: center;
        color: #64748b;
        background: transparent;
        border: 1px solid transparent;
        border-radius: 6px;
        cursor: pointer;
        transition: color .15s ease, background .15s ease, border-color .15s ease;
    }

    .staff-page .sp-actions-trigger:hover,
    .staff-page .sp-actions-dropdown.is-open .sp-actions-trigger {
        color: #1e3a8a;
        background: #e4eaf6;
        border-color: #cbd5e8;
    }

    .staff-page .sp-actions-trigger svg {
        width: 18px;
        height: 18px;
    }

    .staff-page .sp-actions-menu {
        position: absolute;
        z-index: 90;
        top: calc(100% + 4px);
        right: 0;
        display: none;
        width: 175px;
        padding: 5px;
        background: #ffffff;
        border: 1px solid #cbd5e8;
        border-radius: 7px;
        box-shadow: 0 8px 22px rgba(30, 58, 138, .14);
    }

    .staff-page .sp-actions-dropdown.is-open .sp-actions-menu {
        display: block;
    }

    .staff-page .sp-menu-link,
    .staff-page .sp-menu-button {
        display: flex;
        width: 100%;
        align-items: center;
        gap: 9px;
        padding: 9px 10px;
        color: #243653;
        background: transparent;
        border: 0;
        border-radius: 5px;
        font-family: inherit;
        font-size: 11px;
        font-weight: 600;
        text-align: left;
        text-decoration: none;
        cursor: pointer;
    }

    .staff-page .sp-menu-link:hover,
    .staff-page .sp-menu-button:hover {
        color: #1e3a8a;
        background: #e8edf9;
    }

    .staff-page .sp-menu-link svg,
    .staff-page .sp-menu-button svg {
        width: 14px;
        height: 14px;
        flex-shrink: 0;
    }

    .staff-page .sp-menu-divider {
        height: 1px;
        margin: 4px 5px;
        background: #e2e8f0;
    }

    .staff-page .sp-menu-button.sp-menu-danger {
        color: #b91c1c;
    }

    .staff-page .sp-menu-button.sp-menu-danger:hover {
        color: #991b1b;
        background: #fef2f2;
    }

    /* EMPTY STATE */

    .staff-page .sp-empty {
        padding: 45px 18px;
        text-align: center;
        background: #f3f6fc;
    }

    .staff-page .sp-empty-icon {
        width: 37px;
        height: 37px;
        margin: 0 auto;
        color: #64748b;
    }

    .staff-page .sp-empty-title {
        margin-top: 12px;
        color: #243653;
        font-size: 12px;
        font-weight: 800;
    }

    .staff-page .sp-empty-description {
        margin-top: 5px;
        color: #64748b;
        font-size: 10px;
    }

    /* PAGINATION */

    .staff-page .sp-pagination {
        padding: 14px 17px;
        background: var(--sp-surface);
        border-top: 1px solid var(--sp-border);
    }

    /* DARK MODE */

    .dark .staff-page,
    [data-theme="dark"] .staff-page {
        --sp-navy: #bfdbfe;
        --sp-navy-dark: #dbeafe;
        --sp-border: #354761;
        --sp-muted: #9aabc2;
        --sp-text: #dbe5f4;
        --sp-surface: #1b2940;
        --sp-field: #17263c;
        --sp-soft: #202f49;
        --sp-header: #172b50;
        --sp-row-even: #202f49;
        --sp-row-hover: #2a4063;
    }

    .dark .staff-page .sp-title,
    [data-theme="dark"] .staff-page .sp-title {
        color: #e2eaf6;
    }

    .dark .staff-page .sp-table,
    [data-theme="dark"] .staff-page .sp-table {
        color: #dbe5f4;
    }

    .dark .staff-page .sp-table thead th,
    [data-theme="dark"] .staff-page .sp-table thead th {
        color: #dbeafe;
        background: #172b50;
        border-color: #354761;
    }

    .dark .staff-page .sp-table tbody tr,
    [data-theme="dark"] .staff-page .sp-table tbody tr {
        background: #1b2940;
    }

    .dark .staff-page .sp-table tbody tr:nth-child(even),
    [data-theme="dark"] .staff-page .sp-table tbody tr:nth-child(even) {
        background: #202f49;
    }

    .dark .staff-page .sp-table tbody tr:hover,
    [data-theme="dark"] .staff-page .sp-table tbody tr:hover {
        background: #2a4063;
    }

    .dark .staff-page .sp-table tbody td,
    [data-theme="dark"] .staff-page .sp-table tbody td {
        color: #dbe5f4;
        border-color: #354761;
    }

    .dark .staff-page .sp-primary-cell,
    [data-theme="dark"] .staff-page .sp-primary-cell {
        color: #bfdbfe;
    }

    .dark .staff-page .sp-role,
    [data-theme="dark"] .staff-page .sp-role {
        color: #bfdbfe;
        background: #263b5a;
        border-color: #405779;
    }

    .dark .staff-page .sp-actions-menu,
    [data-theme="dark"] .staff-page .sp-actions-menu {
        background: #18181b;
        border-color: #354761;
        box-shadow: 0 8px 22px rgba(0, 0, 0, .3);
    }

    .dark .staff-page .sp-menu-link,
    [data-theme="dark"] .staff-page .sp-menu-link,
    .dark .staff-page .sp-menu-button,
    [data-theme="dark"] .staff-page .sp-menu-button {
        color: #dbe5f4;
    }

    .dark .staff-page .sp-menu-link:hover,
    [data-theme="dark"] .staff-page .sp-menu-link:hover,
    .dark .staff-page .sp-menu-button:hover,
    [data-theme="dark"] .staff-page .sp-menu-button:hover {
        color: #bfdbfe;
        background: #263b69;
    }

    .dark .staff-page .sp-menu-divider,
    [data-theme="dark"] .staff-page .sp-menu-divider {
        background: #354761;
    }

    .dark .staff-page .sp-actions-trigger:hover,
    [data-theme="dark"] .staff-page .sp-actions-trigger:hover,
    .dark .staff-page .sp-actions-dropdown.is-open .sp-actions-trigger,
    [data-theme="dark"] .staff-page .sp-actions-dropdown.is-open .sp-actions-trigger {
        color: #bfdbfe;
        background: #263b69;
        border-color: #405779;
    }

    .dark .staff-page .sp-empty,
    [data-theme="dark"] .staff-page .sp-empty {
        background: #1b2940;
    }

    .dark .staff-page .sp-empty-title,
    [data-theme="dark"] .staff-page .sp-empty-title {
        color: #dbe5f4;
    }

    .dark .staff-page .sp-empty-description,
    [data-theme="dark"] .staff-page .sp-empty-description {
        color: #9aabc2;
    }

    .dark .staff-page .sp-button-primary,
    [data-theme="dark"] .staff-page .sp-button-primary {
        color: #10213b;
        background: #bfdbfe;
        border-color: #bfdbfe;
    }

    .dark .staff-page .sp-button-primary:hover,
    [data-theme="dark"] .staff-page .sp-button-primary:hover {
        color: #10213b;
        background: #dbeafe;
        border-color: #dbeafe;
    }

    .dark .staff-page .sp-status-active,
    [data-theme="dark"] .staff-page .sp-status-active {
        color: #86efac;
        background: #15803d25;
    }

    .dark .staff-page .sp-status-inactive,
    [data-theme="dark"] .staff-page .sp-status-inactive {
        color: #fcd34d;
        background: #b7791f25;
    }

    /* =====================================================
       LENDAXIS FEEDBACK + CONFIRMATION MODAL
    ===================================================== */

    .sp-modal-overlay {
        position: fixed;
        inset: 0;
        z-index: 99990;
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
        transition: opacity .2s ease, visibility .2s ease;
    }

    .sp-modal-overlay.is-visible {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }

    .sp-modal {
        position: relative;
        width: 100%;
        max-width: 430px;
        max-height: calc(100vh - 40px);
        overflow-y: auto;
        padding: 25px;
        color: #243653;
        background: #ffffff;
        border: 1px solid #d6dfed;
        border-radius: 12px;
        box-shadow: 0 20px 60px rgba(15, 23, 42, .25);
        transform: translateY(12px) scale(.98);
        transition: transform .2s ease;
    }

    .sp-modal-overlay.is-visible .sp-modal {
        transform: translateY(0) scale(1);
    }

    .sp-modal-close {
        position: absolute;
        top: 12px;
        right: 12px;
        display: inline-flex;
        width: 32px;
        height: 32px;
        align-items: center;
        justify-content: center;
        color: #64748b;
        background: #f3f6fc;
        border: 1px solid #d6dfed;
        border-radius: 7px;
        cursor: pointer;
    }

    .sp-modal-close:hover {
        color: #1e3a8a;
        background: #e4eaf6;
    }

    .sp-modal-close svg {
        width: 16px;
        height: 16px;
    }

    .sp-modal-icon-wrap {
        display: flex;
        width: 64px;
        height: 64px;
        align-items: center;
        justify-content: center;
        margin: 0 auto 17px;
        border-radius: 50%;
    }

    .sp-modal-icon-wrap svg {
        width: 31px;
        height: 31px;
        stroke-width: 2.2;
    }

    .sp-modal-icon-success {
        color: #15803d;
        background: #dcfce7;
        border: 1px solid #bbf7d0;
    }

    .sp-modal-icon-error {
        color: #dc2626;
        background: #fee2e2;
        border: 1px solid #fecaca;
    }

    .sp-modal-icon-warning {
        color: #b7791f;
        background: #fef3c7;
        border: 1px solid #fde68a;
    }

    .sp-modal-icon-info {
        color: #1e3a8a;
        background: #e4eaf6;
        border: 1px solid #cbd5e8;
    }

    .sp-modal-eyebrow {
        margin-bottom: 6px;
        color: #64748b;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .12em;
        text-align: center;
        text-transform: uppercase;
    }

    .sp-modal-title {
        color: #243653;
        font-size: 19px;
        font-weight: 800;
        line-height: 1.35;
        text-align: center;
    }

    .sp-modal-message {
        margin-top: 10px;
        color: #64748b;
        font-size: 12px;
        line-height: 1.7;
        text-align: center;
        overflow-wrap: anywhere;
    }

    .sp-modal-details {
        margin-top: 17px;
        padding: 12px 14px;
        color: #475569;
        background: #f3f6fc;
        border: 1px solid #d6dfed;
        border-radius: 8px;
        font-size: 11px;
        line-height: 1.65;
    }

    .sp-modal-details ul {
        margin: 0;
        padding-left: 17px;
    }

    .sp-modal-details li + li {
        margin-top: 4px;
    }

    .sp-modal-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        margin-top: 22px;
    }

    .sp-modal-button {
        display: inline-flex;
        min-width: 115px;
        min-height: 39px;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 16px;
        color: #fff;
        background: #1e3a8a;
        border: 1px solid #1e3a8a;
        border-radius: 7px;
        font-family: inherit;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease;
    }

    .sp-modal-button:hover {
        color: #fff;
        background: #172f70;
        border-color: #172f70;
    }

    .sp-modal-button svg {
        width: 15px;
        height: 15px;
    }

    .sp-modal-button-secondary {
        color: #243653;
        background: #ffffff;
        border-color: #d6dfed;
    }

    .sp-modal-button-secondary:hover {
        color: #1e3a8a;
        background: #f3f6fc;
        border-color: #b8c7df;
    }

    .sp-modal-button-danger {
        color: #fff;
        background: #b91c1c;
        border-color: #b91c1c;
    }

    .sp-modal-button-danger:hover {
        color: #fff;
        background: #991b1b;
        border-color: #991b1b;
    }

    /* SUCCESS CHECK ANIMATION */

    .sp-modal-icon-success svg {
        animation: sp-success-pop .35s ease-out both;
    }

    @keyframes sp-success-pop {
        0% {
            opacity: 0;
            transform: scale(.4) rotate(-20deg);
        }
        70% {
            opacity: 1;
            transform: scale(1.15) rotate(4deg);
        }
        100% {
            transform: scale(1) rotate(0);
        }
    }

    /* DARK MODAL */

    .dark .sp-modal,
    [data-theme="dark"] .sp-modal {
        color: #dbe5f4;
        background: #1b2940;
        border-color: #354761;
        box-shadow: 0 20px 60px rgba(0, 0, 0, .45);
    }

    .dark .sp-modal-title,
    [data-theme="dark"] .sp-modal-title {
        color: #e2eaf6;
    }

    .dark .sp-modal-message,
    [data-theme="dark"] .sp-modal-message {
        color: #9aabc2;
    }

    .dark .sp-modal-eyebrow,
    [data-theme="dark"] .sp-modal-eyebrow {
        color: #9aabc2;
    }

    .dark .sp-modal-details,
    [data-theme="dark"] .sp-modal-details {
        color: #dbe5f4;
        background: #17263c;
        border-color: #354761;
    }

    .dark .sp-modal-close,
    [data-theme="dark"] .sp-modal-close {
        color: #9aabc2;
        background: #17263c;
        border-color: #354761;
    }

    .dark .sp-modal-close:hover,
    [data-theme="dark"] .sp-modal-close:hover {
        color: #bfdbfe;
        background: #263b69;
    }

    .dark .sp-modal-icon-info,
    [data-theme="dark"] .sp-modal-icon-info {
        color: #bfdbfe;
        background: #263b5a;
        border-color: #405779;
    }

    .dark .sp-modal-button,
    [data-theme="dark"] .sp-modal-button {
        color: #10213b;
        background: #bfdbfe;
        border-color: #bfdbfe;
    }

    .dark .sp-modal-button:hover,
    [data-theme="dark"] .sp-modal-button:hover {
        color: #10213b;
        background: #dbeafe;
        border-color: #dbeafe;
    }

    .dark .sp-modal-button-secondary,
    [data-theme="dark"] .sp-modal-button-secondary {
        color: #dbe5f4;
        background: #17263c;
        border-color: #354761;
    }

    .dark .sp-modal-button-secondary:hover,
    [data-theme="dark"] .sp-modal-button-secondary:hover {
        color: #bfdbfe;
        background: #263b69;
        border-color: #405779;
    }

    .dark .sp-modal-button-danger,
    [data-theme="dark"] .sp-modal-button-danger {
        color: #fff;
        background: #b91c1c;
        border-color: #b91c1c;
    }

    .dark .sp-modal-button-danger:hover,
    [data-theme="dark"] .sp-modal-button-danger:hover {
        color: #fff;
        background: #991b1b;
        border-color: #991b1b;
    }

    /* RESPONSIVE */

    @media (max-width: 767px) {
        .staff-page .sp-filter-form {
            flex-wrap: wrap;
        }

        .staff-page .sp-filter-search {
            flex: 1 1 100%;
        }

        .staff-page .sp-filter-actions {
            width: 100%;
        }

        .staff-page .sp-filter-actions .sp-button {
            width: 100%;
        }
    }

    @media (max-width: 480px) {
        .staff-page .sp-header {
            align-items: stretch;
            flex-direction: column;
        }

        .staff-page .sp-header .sp-button {
            width: 100%;
        }

        .staff-page .sp-filter-form {
            display: flex;
            flex-wrap: nowrap;
            align-items: center;
            gap: 7px;
        }

        .staff-page .sp-filter-search {
            flex: 1 1 auto;
            min-width: 0;
        }

        .staff-page .sp-filter-actions {
            display: flex;
            flex: 0 0 auto;
            width: auto;
            margin-left: auto;
        }

        .staff-page .sp-filter-actions .sp-button {
            width: auto;
            min-height: 37px;
            padding: 7px 9px;
            font-size: 10px;
            gap: 5px;
        }

        .staff-page .sp-input {
            min-height: 37px;
            padding: 8px;
            font-size: 10px;
        }

        .sp-modal {
            padding: 23px 18px;
        }

        .sp-modal-title {
            font-size: 17px;
        }

        .sp-modal-actions {
            flex-direction: column-reverse;
        }

        .sp-modal-actions .sp-modal-button {
            width: 100%;
        }
    }

    @media (max-width: 360px) {
        .staff-page .sp-filter-section {
            padding-right: 8px;
            padding-left: 8px;
        }

        .staff-page .sp-filter-form {
            gap: 5px;
        }

        .staff-page .sp-filter-actions .sp-button {
            min-height: 36px;
            padding: 6px 7px;
            font-size: 9px;
        }

        .staff-page .sp-filter-actions .sp-button svg {
            width: 13px;
            height: 13px;
        }

        .staff-page .sp-input {
            padding-right: 6px;
            padding-left: 6px;
            font-size: 9px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .sp-modal-overlay,
        .sp-modal,
        .sp-modal-icon-success svg {
            transition: none !important;
            animation: none !important;
        }
    }
</style>

<div class="staff-page space-y-4">

    {{-- EMPLOYEE DIRECTORY --}}
    <div class="sp-card overflow-hidden">

        {{-- DIRECTORY HEADER --}}
        <div class="sp-directory-header">
            <div>
                <h3 class="sp-section-title">Employee Directory</h3>
                <p class="sp-section-description">
                    {{ number_format($staff->total()) }} staff records
                </p>
            </div>

            <i data-lucide="users" class="h-5 w-5" style="color:var(--sp-muted)"></i>
        </div>

        {{-- SEARCH AND ADD STAFF --}}
        <div class="sp-filter-section">
            <form method="GET"
                  action="{{ route('users.index') }}"
                  class="sp-filter-form">

                <div class="sp-filter-search">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search name, email, phone or staff number..."
                        class="sp-input"
                    >
                </div>

                @can('create staff')
                    <div class="sp-filter-actions">
                        <a href="{{ route('users.create') }}"
                           class="sp-button sp-button-primary">
                            <i data-lucide="user-plus" class="h-4 w-4"></i>
                            <span>Add Staff Member</span>
                        </a>
                    </div>
                @endcan

            </form>
        </div>

        {{-- EMPLOYEE TABLE --}}
        <div class="sp-table-wrap">
            <table class="sp-table">
                <thead>
                    <tr>
                        <th>Employee Name</th>
                        <th>Email Address</th>
                        <th>Phone Number</th>
                        <th>Staff Number</th>
                        <th>Role</th>
                        <th>Organisation</th>
                        <th>Unit Type</th>
                        <th>Status</th>
                        <th style="text-align:right">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($staff as $person)
                        <tr>
                            <td>
                                <div class="flex items-center gap-2">
                                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-md font-extrabold"
                                         style="color:#1e3a8a;background:#e4eaf6">
                                        {{ strtoupper(substr($person->name, 0, 1)) }}
                                    </div>

                                    <span class="sp-primary-cell">{{ $person->name }}</span>
                                </div>
                            </td>

                            <td>{{ $person->email }}</td>

                            <td>{{ $person->phone ?: '—' }}</td>

                            <td>{{ $person->employee_number ?: '—' }}</td>

                            <td>
                                <div class="sp-role-list">
                                    @forelse($person->roles as $role)
                                        <span class="sp-role">
                                            {{ ucwords(str_replace('_', ' ', $role->name)) }}
                                        </span>
                                    @empty
                                        <span class="sp-muted-cell">No role</span>
                                    @endforelse
                                </div>
                            </td>

                            <td>
                                <span class="font-semibold">
                                    {{ $person->branch?->name ?? $person->area?->name ?? $person->region?->name ?? 'Head Office' }}
                                </span>
                            </td>

                            <td>
                                @if($person->branch)
                                    Branch
                                @elseif($person->area)
                                    Area
                                @elseif($person->region)
                                    Region
                                @else
                                    Head Office
                                @endif
                            </td>

                            <td>
                                @if($person->is_active)
                                    <span class="sp-status sp-status-active">
                                        <span class="sp-status-dot"></span>
                                        Active
                                    </span>
                                @else
                                    <span class="sp-status sp-status-inactive">
                                        <span class="sp-status-dot"></span>
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            {{-- ACTIONS --}}
                            <td>
                                <div class="sp-actions-dropdown" data-dropdown>
                                    <button type="button"
                                            class="sp-actions-trigger"
                                            data-dropdown-trigger
                                            aria-label="Staff actions"
                                            aria-haspopup="true"
                                            aria-expanded="false"
                                            title="Actions">
                                        <i data-lucide="more-vertical"></i>
                                    </button>

                                    <div class="sp-actions-menu" role="menu">
                                        @can('view staff')
                                            <a href="{{ route('users.show', $person) }}"
                                               class="sp-menu-link"
                                               role="menuitem">
                                                <i data-lucide="eye"></i>
                                                View Details
                                            </a>
                                        @endcan

                                        @can('edit staff')
                                            <a href="{{ route('users.edit', $person) }}"
                                               class="sp-menu-link"
                                               role="menuitem">
                                                <i data-lucide="pencil"></i>
                                                Edit Staff
                                            </a>

                                            @if($person->id !== auth()->id())
                                                <div class="sp-menu-divider"></div>

                                                <form method="POST"
                                                      action="{{ route('users.toggle', $person) }}"
                                                      data-staff-toggle-form
                                                      data-staff-name="{{ $person->name }}"
                                                      data-staff-active="{{ $person->is_active ? '1' : '0' }}">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                            class="sp-menu-button {{ $person->is_active ? 'sp-menu-danger' : '' }}"
                                                            role="menuitem">
                                                        <i data-lucide="{{ $person->is_active ? 'user-x' : 'user-check' }}"></i>

                                                        {{ $person->is_active ? 'Deactivate Account' : 'Activate Account' }}
                                                    </button>
                                                </form>
                                            @endif
                                        @endcan

                                        @cannot('view staff')
                                            @cannot('edit staff')
                                                <span class="sp-menu-link" style="color:#94a3b8">
                                                    No available actions
                                                </span>
                                            @endcannot
                                        @endcannot
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9">
                                <div class="sp-empty">
                                    <i data-lucide="users" class="sp-empty-icon"></i>
                                    <p class="sp-empty-title">No staff members found</p>
                                    <p class="sp-empty-description">
                                        Try changing your search filters or add a staff member.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="sp-pagination">
            {{ $staff->links() }}
        </div>

    </div>
</div>

{{-- =====================================================
     FEEDBACK / CONFIRMATION MODAL
===================================================== --}}

<div id="spFeedbackModal"
     class="sp-modal-overlay"
     aria-hidden="true">

    <div class="sp-modal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="spModalTitle"
         aria-describedby="spModalMessage"
         tabindex="-1">

        <button type="button"
                class="sp-modal-close"
                id="spModalClose"
                aria-label="Close dialog">
            <i data-lucide="x"></i>
        </button>

        <div class="sp-modal-icon-wrap sp-modal-icon-info"
             id="spModalIconWrap">
            <i data-lucide="info" id="spModalIcon"></i>
        </div>

        <div class="sp-modal-eyebrow" id="spModalEyebrow">
            Lend-Axis Staff Management
        </div>

        <h3 class="sp-modal-title" id="spModalTitle">
            Notice
        </h3>

        <p class="sp-modal-message" id="spModalMessage">
            Please review this message.
        </p>

        <div class="sp-modal-details"
             id="spModalDetails"
             hidden>
        </div>

        <div class="sp-modal-actions" id="spModalActions">
            <button type="button"
                    class="sp-modal-button"
                    id="spModalOkay">
                <span>Okay</span>
            </button>
        </div>
    </div>
</div>

{{-- MODAL SCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    /* =====================================================
       THREE-DOT ACTION DROPDOWNS
    ===================================================== */

    const dropdowns = document.querySelectorAll('.staff-page [data-dropdown]');

    function closeDropdown(dropdown) {
        dropdown.classList.remove('is-open');

        const trigger = dropdown.querySelector('[data-dropdown-trigger]');

        if (trigger) {
            trigger.setAttribute('aria-expanded', 'false');
        }
    }

    function closeAllDropdowns(except = null) {
        dropdowns.forEach(function (dropdown) {
            if (dropdown !== except) {
                closeDropdown(dropdown);
            }
        });
    }

    dropdowns.forEach(function (dropdown) {
        const trigger = dropdown.querySelector('[data-dropdown-trigger]');

        if (!trigger) return;

        trigger.addEventListener('click', function (event) {
            event.stopPropagation();

            const willOpen = !dropdown.classList.contains('is-open');

            closeAllDropdowns(dropdown);

            dropdown.classList.toggle('is-open', willOpen);
            trigger.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        });
    });

    document.addEventListener('click', function (event) {
        if (!event.target.closest('.staff-page [data-dropdown]')) {
            closeAllDropdowns();
        }
    });

    /* =====================================================
       MODAL ELEMENTS
    ===================================================== */

    const modalOverlay = document.getElementById('spFeedbackModal');
    const modalBox = modalOverlay.querySelector('.sp-modal');
    const modalIconWrap = document.getElementById('spModalIconWrap');
    const modalIcon = document.getElementById('spModalIcon');
    const modalEyebrow = document.getElementById('spModalEyebrow');
    const modalTitle = document.getElementById('spModalTitle');
    const modalMessage = document.getElementById('spModalMessage');
    const modalDetails = document.getElementById('spModalDetails');
    const modalActions = document.getElementById('spModalActions');
    const modalClose = document.getElementById('spModalClose');
    const modalOkay = document.getElementById('spModalOkay');

    let previousFocus = null;
    let pendingAction = null;
    let modalIsOpen = false;

    const iconNames = {
        success: 'check',
        error: 'circle-alert',
        warning: 'triangle-alert',
        info: 'info',
        confirm: 'shield-alert'
    };

    function refreshModalIcons() {
        if (window.lucide && typeof window.lucide.createIcons === 'function') {
            window.lucide.createIcons();
        }
    }

    function lockPageScroll() {
        document.body.dataset.spPreviousOverflow = document.body.style.overflow || '';
        document.body.style.overflow = 'hidden';
    }

    function unlockPageScroll() {
        document.body.style.overflow = document.body.dataset.spPreviousOverflow || '';
        delete document.body.dataset.spPreviousOverflow;
    }

    function openModal() {
        previousFocus = document.activeElement;
        modalIsOpen = true;

        lockPageScroll();

        modalOverlay.classList.add('is-visible');
        modalOverlay.setAttribute('aria-hidden', 'false');

        window.setTimeout(function () {
            modalOkay.focus();
        }, 30);
    }

    function closeModal() {
        if (!modalIsOpen) return;

        modalIsOpen = false;
        pendingAction = null;

        modalOverlay.classList.remove('is-visible');
        modalOverlay.setAttribute('aria-hidden', 'true');

        unlockPageScroll();

        if (previousFocus && typeof previousFocus.focus === 'function') {
            previousFocus.focus();
        }
    }

    function setModalIcon(type) {
        modalIconWrap.className = 'sp-modal-icon-wrap';

        const iconClass = {
            success: 'sp-modal-icon-success',
            error: 'sp-modal-icon-error',
            warning: 'sp-modal-icon-warning',
            info: 'sp-modal-icon-info',
            confirm: 'sp-modal-icon-warning'
        };

        modalIconWrap.classList.add(iconClass[type] || iconClass.info);

        modalIcon.setAttribute(
            'data-lucide',
            iconNames[type] || iconNames.info
        );
    }

    function showFeedbackModal(config) {
        const type = config.type || 'info';

        setModalIcon(type);

        modalEyebrow.textContent = config.eyebrow || 'Lend-Axis Staff Management';
        modalTitle.textContent = config.title || 'Notice';
        modalMessage.textContent = config.message || '';

        modalDetails.innerHTML = '';
        modalDetails.hidden = true;

        if (config.details && config.details.length) {
            const list = document.createElement('ul');

            config.details.forEach(function (detail) {
                const item = document.createElement('li');
                item.textContent = detail;
                list.appendChild(item);
            });

            modalDetails.appendChild(list);
            modalDetails.hidden = false;
        }

        modalActions.innerHTML = '';

        if (config.cancelLabel) {
            const cancelButton = document.createElement('button');

            cancelButton.type = 'button';
            cancelButton.className = 'sp-modal-button sp-modal-button-secondary';
            cancelButton.textContent = config.cancelLabel;

            cancelButton.addEventListener('click', closeModal);

            modalActions.appendChild(cancelButton);
        }

        const primaryButton = document.createElement('button');

        primaryButton.type = 'button';
        primaryButton.className = 'sp-modal-button';

        if (config.danger) {
            primaryButton.classList.add('sp-modal-button-danger');
        }

        primaryButton.textContent = config.confirmLabel || 'Okay';

        primaryButton.addEventListener('click', function () {
            if (typeof config.onConfirm === 'function') {
                const action = config.onConfirm;
                closeModal();
                action();
            } else {
                closeModal();
            }
        });

        modalActions.appendChild(primaryButton);
        modalOkay = primaryButton;

        refreshModalIcons();
        openModal();
    }

    modalClose.addEventListener('click', closeModal);

    modalOverlay.addEventListener('click', function (event) {
        if (event.target === modalOverlay && !pendingAction) {
            closeModal();
        }
    });

    /* =====================================================
       ACCESSIBLE MODAL KEYBOARD SUPPORT
    ===================================================== */

    document.addEventListener('keydown', function (event) {
        if (!modalIsOpen) {
            if (event.key === 'Escape') {
                closeAllDropdowns();
            }
            return;
        }

        if (event.key === 'Escape') {
            event.preventDefault();
            closeModal();
            return;
        }

        if (event.key === 'Tab') {
            const focusable = modalBox.querySelectorAll(
                'button:not([disabled]), a[href], input:not([disabled]), textarea:not([disabled]), select:not([disabled]), [tabindex]:not([tabindex="-1"])'
            );

            const items = Array.from(focusable);

            if (!items.length) {
                event.preventDefault();
                modalBox.focus();
                return;
            }

            const first = items[0];
            const last = items[items.length - 1];

            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        }
    });

    /* =====================================================
       STAFF ACTIVATE / DEACTIVATE CONFIRMATION
    ===================================================== */

    document.querySelectorAll('[data-staff-toggle-form]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            const staffName = form.dataset.staffName || 'this staff member';
            const currentlyActive = form.dataset.staffActive === '1';

            const action = currentlyActive ? 'deactivate' : 'activate';
            const actionTitle = currentlyActive ? 'Deactivate staff account?' : 'Activate staff account?';

            const message = currentlyActive
                ? 'This will disable the staff account for ' + staffName + '. They will no longer be able to access the system while the account is inactive.'
                : 'This will enable the staff account for ' + staffName + ' and allow them to access the system according to their assigned permissions.';

            closeAllDropdowns();

            showFeedbackModal({
                type: 'confirm',
                eyebrow: 'Confirm account status change',
                title: actionTitle,
                message: message,
                cancelLabel: 'Cancel',
                confirmLabel: currentlyActive ? 'Deactivate Account' : 'Activate Account',
                danger: currentlyActive,
                onConfirm: function () {
                    form.submit();
                }
            });
        });
    });

    /* =====================================================
       SERVER FEEDBACK MODAL
    ===================================================== */

    const feedbackType = @json($spModalType);
    const feedbackTitle = @json($spModalTitle);
    const feedbackMessage = @json($spModalMessage);
    const validationErrors = @json($spValidationErrors);

    if (feedbackMessage || validationErrors.length) {
        showFeedbackModal({
            type: feedbackType,
            eyebrow: 'Lend-Axis Staff Management',
            title: feedbackTitle,
            message: feedbackMessage || 'Please correct the following information.',
            details: validationErrors,
            confirmLabel: 'Okay'
        });
    }

    refreshModalIcons();
});
</script>

@endsection