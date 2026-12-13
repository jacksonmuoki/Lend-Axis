@extends('layouts.app')

@section('title', $config['title'])

@section('content')

@php
    $user = auth()->user();

    $canCreate = $user->hasAnyRole(['super_admin', 'operations_manager'])
        && $user->can('create '.$config['permission']);

    $canEdit = $user->hasAnyRole(['super_admin', 'operations_manager'])
        && $user->can('edit '.$config['permission']);

    $currentStatus = (string) request('status', '');
@endphp

<style>
    /* =====================================================
       ORGANISATION DIRECTORY
       NAVY TABLE + CUSTOM DROPDOWNS
    ===================================================== */

    .organisation-page {
        --org-navy: #1e3a8a;
        --org-navy-hover: #172f70;
        --org-radius: 8px;
    }

    .organisation-page,
    .organisation-page * {
        box-sizing: border-box;
    }

    .organisation-page .org-card {
        min-width: 0;
        overflow: visible;
        background: var(--card, var(--surface, #fff));
        border: 1px solid var(--line, #e2e8f0);
        border-radius: var(--org-radius);
    }

    /* PAGE HEADER */

    .organisation-page .org-page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 15px;
    }

    .organisation-page .org-page-title {
        margin: 0;
        color: var(--text, #0f172a);
        font-size: 21px;
        font-weight: 800;
        letter-spacing: -.025em;
        line-height: 1.3;
    }

    .organisation-page .org-page-description {
        margin-top: 4px;
        color: var(--muted, #64748b);
        font-size: 11px;
    }

    /* TOOLBAR */

    .organisation-page .org-toolbar {
        position: relative;
        z-index: 5;
        padding: 15px 18px;
        border-bottom: 1px solid var(--line, #e2e8f0);
        border-radius: 8px 8px 0 0;
    }

    .organisation-page .org-toolbar-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 14px;
    }

    .organisation-page .org-toolbar-title {
        color: var(--text, #0f172a);
        font-size: 14px;
        font-weight: 800;
    }

    .organisation-page .org-toolbar-subtitle {
        margin-top: 3px;
        color: var(--muted, #64748b);
        font-size: 11px;
    }

    .organisation-page .org-toolbar-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* BUTTONS */

    .organisation-page .org-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        height: 36px;
        padding: 0 13px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 800;
        line-height: 1;
        white-space: nowrap;
        cursor: pointer;
        text-decoration: none;
        transition: background .15s ease, border-color .15s ease;
    }

    .organisation-page .org-button-primary {
        color: #fff;
        background: var(--org-navy);
        border-color: var(--org-navy);
    }

    .organisation-page .org-button-primary:hover {
        color: #fff;
        background: var(--org-navy-hover);
        border-color: var(--org-navy-hover);
    }

    .organisation-page .org-button-secondary {
        color: var(--text, #334155);
        background: var(--card, #fff);
        border-color: var(--line, #cbd5e1);
    }

    .organisation-page .org-button-secondary:hover {
        background: var(--bg, #f1f5f9);
    }

    /* FILTERS */

    .organisation-page .org-filter-form {
        display: flex;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 12px;
    }

    .organisation-page .org-filter-group {
        flex: 1 1 190px;
        min-width: 0;
    }

    .organisation-page .org-search-group {
        flex: 2 1 340px;
    }

    .organisation-page .org-filter-label {
        display: block;
        margin-bottom: 6px;
        color: var(--muted, #64748b);
        font-size: 11px;
        font-weight: 800;
    }

    .organisation-page .org-field {
        display: block;
        width: 100%;
        min-width: 0;
        height: 38px;
        padding: 0 12px;
        border: 1px solid var(--line, #cbd5e1);
        border-radius: 8px;
        outline: none;
        background: var(--card, var(--surface, #fff));
        color: var(--text, #0f172a);
        font-size: 12px;
        font-weight: 500;
        box-shadow: none;
        transition: border-color .15s ease;
    }

    .organisation-page .org-field::placeholder {
        color: var(--muted, #94a3b8);
        opacity: .8;
    }

    .organisation-page .org-field:focus,
    .organisation-page .org-field:focus-visible {
        border: 1.5px solid var(--org-navy) !important;
        outline: none !important;
        box-shadow: none !important;
    }

    /* =====================================================
       STATUS CUSTOM DROPDOWN
    ===================================================== */

    .organisation-page .loan-select {
        position: relative;
        width: 100%;
    }

    .organisation-page .loan-select-trigger {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        width: 100%;
        height: 38px;
        padding: 0 12px;
        border: 1px solid var(--line, #cbd5e1);
        border-radius: 8px;
        background: var(--card, var(--surface, #fff));
        color: var(--text, #0f172a);
        font-size: 12px;
        font-weight: 600;
        text-align: left;
        cursor: pointer;
        outline: none;
        box-shadow: none;
        transition: border-color .15s ease;
    }

    .organisation-page .loan-select-trigger:hover {
        border-color: #94a3b8;
    }

    .organisation-page .loan-select-trigger:focus,
    .organisation-page .loan-select.is-open .loan-select-trigger {
        border: 1.5px solid #1e3a8a;
        outline: none;
        box-shadow: none;
    }

    .organisation-page .loan-select-value {
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .organisation-page .loan-select-chevron {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
        width: 16px;
        height: 16px;
        color: var(--muted, #64748b);
        transition: transform .15s ease;
    }

    .organisation-page .loan-select.is-open .loan-select-chevron {
        transform: rotate(180deg);
    }

    .organisation-page .loan-select-menu {
        position: absolute;
        top: calc(100% + 5px);
        left: 0;
        z-index: 100;
        display: none;
        width: 100%;
        max-height: 235px;
        padding: 5px;
        overflow-y: auto;
        border: 1px solid var(--line, #cbd5e1);
        border-radius: 8px;
        background: var(--card, #fff);
        box-shadow: none;
    }

    .organisation-page .loan-select.is-open .loan-select-menu {
        display: block;
    }

    .organisation-page .loan-select-option {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        width: 100%;
        min-height: 35px;
        padding: 8px 10px;
        border: 0;
        border-radius: 6px;
        background: transparent;
        color: var(--text, #334155);
        font-size: 12px;
        font-weight: 500;
        text-align: left;
        cursor: pointer;
        transition: background .12s ease, color .12s ease;
    }

    .organisation-page .loan-select-option:hover,
    .organisation-page .loan-select-option:focus-visible {
        background: #eff6ff;
        color: #1e3a8a;
        outline: none;
    }

    .organisation-page .loan-select-option.is-selected {
        background: #dbeafe;
        color: #1e3a8a;
        font-weight: 700;
    }

    .organisation-page .loan-select-option-check {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
        width: 16px;
        height: 16px;
        opacity: 0;
        color: #1e3a8a;
    }

    .organisation-page .loan-select-option.is-selected .loan-select-option-check {
        opacity: 1;
    }

    .organisation-page .org-filter-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex: 0 0 auto;
    }

    /* DIRECTORY HEADING */

    .organisation-page .org-directory-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 13px 18px;
        border-bottom: 1px solid var(--line, #e2e8f0);
    }

    .organisation-page .org-directory-title {
        color: var(--text, #0f172a);
        font-size: 13px;
        font-weight: 800;
    }

    .organisation-page .org-directory-count {
        margin-top: 3px;
        color: var(--muted, #64748b);
        font-size: 11px;
    }

    .organisation-page .org-total-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 25px;
        padding: 0 9px;
        border: 1px solid var(--line, #e2e8f0);
        border-radius: 7px;
        background: var(--bg, #f8fafc);
        color: var(--text, #334155);
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* =====================================================
       TABLE
    ===================================================== */

    .organisation-page .org-table-wrap {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .organisation-page .org-table {
        width: 100%;
        min-width: 900px;
        border-collapse: separate;
        border-spacing: 0;
        table-layout: auto;
        text-align: left;
        font-size: 12px;
    }

    .organisation-page .org-table thead th {
        padding: 10px 15px;
        border-top: 1px solid #cbd5e8;
        border-bottom: 1px solid #c3cee3;
        background: #e4eaf6;
        color: #1e3a8a;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .045em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .organisation-page .org-table tbody tr {
        background: #f3f6fc;
        transition: background .15s ease;
    }

    .organisation-page .org-table tbody tr:nth-child(even) {
        background: #eaf0fa;
    }

    .organisation-page .org-table tbody tr:hover {
        background: #dce7f8;
    }

    .organisation-page .org-table tbody td {
        height: 52px;
        padding: 8px 15px;
        border-bottom: 1px solid #d6dfed;
        color: #243653;
        vertical-align: middle;
    }

    .organisation-page .org-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .organisation-page .org-name {
        color: #1e3a8a;
        font-size: 12px;
        font-weight: 800;
    }

    .organisation-page .org-code {
        color: #334b70;
        font-size: 10px;
        font-weight: 600;
    }

    .organisation-page .org-secondary-text {
        color: #64748b;
        font-size: 10px;
    }

    .organisation-page .org-record-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 25px;
        height: 23px;
        padding: 0 7px;
        border: 1px solid #d6dfed;
        border-radius: 6px;
        background: #fff;
        color: #1e3a8a;
        font-size: 11px;
        font-weight: 800;
    }

    .organisation-page .org-contact-value {
        color: #243653;
        font-size: 11px;
        overflow-wrap: anywhere;
    }

    /* STATUS */

    .organisation-page .org-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 9px;
        border-radius: 8px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .organisation-page .org-status-active {
        background: #dcfce7;
        color: #166534;
    }

    .organisation-page .org-status-inactive {
        background: #fee2e2;
        color: #991b1b;
    }

    /* =====================================================
       THREE-DOT ACTIONS DROPDOWN
       NAVY LENDAXIS STYLE
    ===================================================== */

    .organisation-page .org-row-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        white-space: nowrap;
    }

    .organisation-page .org-action-dropdown {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .organisation-page .org-action-trigger {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 32px;
        padding: 0;
        border: 1px solid transparent;
        border-radius: 8px;
        background: transparent;
        color: #334b70;
        cursor: pointer;
        outline: none;
        transition: background .15s ease, border-color .15s ease, color .15s ease;
    }

    .organisation-page .org-action-trigger:hover,
    .organisation-page .org-action-trigger:focus-visible,
    .organisation-page .org-action-dropdown.is-open .org-action-trigger {
        border-color: #cbd5e8;
        background: #e4eaf6;
        color: #1e3a8a;
        outline: none;
    }

    .organisation-page .org-action-trigger svg {
        width: 19px;
        height: 19px;
    }

    .organisation-page .org-action-menu {
        position: fixed;
        z-index: 9999;
        display: none;
        width: 155px;
        padding: 5px;
        border: 1px solid #cbd5e8;
        border-radius: 8px;
        background: #fff;
        box-shadow: none;
    }

    .organisation-page .org-action-dropdown.is-open .org-action-menu {
        display: block;
    }

    .organisation-page .org-action-menu a {
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
        min-height: 36px;
        padding: 8px 10px;
        border: 0;
        border-radius: 6px;
        background: transparent;
        color: #334b70;
        font-size: 11px;
        font-weight: 600;
        text-decoration: none;
        text-align: left;
        transition: background .12s ease, color .12s ease;
    }

    .organisation-page .org-action-menu a:hover,
    .organisation-page .org-action-menu a:focus-visible {
        background: #eff6ff;
        color: #1e3a8a;
        outline: none;
    }

    .organisation-page .org-action-menu a:active {
        background: #dbeafe;
        color: #172f70;
    }

    .organisation-page .org-action-menu-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
        width: 17px;
        height: 17px;
        color: #1e3a8a;
    }

    .organisation-page .org-action-menu-icon svg {
        width: 16px;
        height: 16px;
    }

    /* PAGINATION */

    .organisation-page .org-pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 13px 18px;
        border-top: 1px solid var(--line, #e2e8f0);
    }

    .organisation-page .org-pagination-info {
        color: var(--muted, #64748b);
        font-size: 11px;
    }

    .organisation-page .org-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    .organisation-page .org-pagination nav > div:first-child {
        display: none;
    }

    .organisation-page .org-pagination nav > div:last-child {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .organisation-page .org-pagination nav a,
    .organisation-page .org-pagination nav span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 30px;
        height: 30px;
        padding: 0 8px;
        border: 1px solid var(--line, #cbd5e1);
        border-radius: 7px;
        color: var(--text, #334155);
        font-size: 11px;
        text-decoration: none;
    }

    .organisation-page .org-pagination nav span[aria-current="page"] {
        border-color: var(--org-navy);
        background: var(--org-navy);
        color: #fff;
    }

    .organisation-page .org-pagination nav a:hover {
        background: var(--bg, #f1f5f9);
    }

    /* EMPTY STATE */

    .organisation-page .org-empty {
        padding: 55px 20px;
        text-align: center;
    }

    .organisation-page .org-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 54px;
        height: 54px;
        margin: 0 auto;
        border-radius: 10px;
        background: var(--bg, #f1f5f9);
        color: var(--org-navy);
        font-size: 23px;
    }

    .organisation-page .org-empty-title {
        margin-top: 14px;
        color: var(--text, #0f172a);
        font-size: 13px;
        font-weight: 800;
    }

    .organisation-page .org-empty-description {
        max-width: 380px;
        margin: 5px auto 0;
        color: var(--muted, #64748b);
        font-size: 11px;
        line-height: 1.6;
    }

    /* =====================================================
       DARK MODE
    ===================================================== */

    .dark .organisation-page .org-field,
    [data-theme="dark"] .organisation-page .org-field {
        background: #18181b;
        color: #f4f4f5;
        border-color: #3f3f46;
    }

    .dark .organisation-page .loan-select-trigger,
    [data-theme="dark"] .organisation-page .loan-select-trigger {
        background: #18181b;
        color: #f4f4f5;
        border-color: #3f3f46;
    }

    .dark .organisation-page .loan-select-menu,
    [data-theme="dark"] .organisation-page .loan-select-menu {
        background: #18181b;
        border-color: #3f3f46;
    }

    .dark .organisation-page .loan-select-option,
    [data-theme="dark"] .organisation-page .loan-select-option {
        color: #e4e4e7;
    }

    .dark .organisation-page .loan-select-option:hover,
    .dark .organisation-page .loan-select-option:focus-visible,
    [data-theme="dark"] .organisation-page .loan-select-option:hover,
    [data-theme="dark"] .organisation-page .loan-select-option:focus-visible {
        background: #263b59;
        color: #bfdbfe;
    }

    .dark .organisation-page .loan-select-option.is-selected,
    [data-theme="dark"] .organisation-page .loan-select-option.is-selected {
        background: #1e3a8a;
        color: #dbeafe;
    }

    .dark .organisation-page .loan-select-option-check,
    [data-theme="dark"] .organisation-page .loan-select-option-check {
        color: #bfdbfe;
    }

    .dark .organisation-page .org-field:focus,
    [data-theme="dark"] .organisation-page .org-field:focus {
        border-color: #93c5fd !important;
    }

    .dark .organisation-page .loan-select-trigger:focus,
    .dark .organisation-page .loan-select.is-open .loan-select-trigger,
    [data-theme="dark"] .organisation-page .loan-select-trigger:focus,
    [data-theme="dark"] .organisation-page .loan-select.is-open .loan-select-trigger {
        border-color: #93c5fd;
    }

    /* DARK TABLE */

    .dark .organisation-page .org-table thead th,
    [data-theme="dark"] .organisation-page .org-table thead th {
        background: #172b50;
        color: #dbeafe;
        border-color: #30496f;
    }

    .dark .organisation-page .org-table tbody tr,
    [data-theme="dark"] .organisation-page .org-table tbody tr {
        background: #1b2940;
    }

    .dark .organisation-page .org-table tbody tr:nth-child(even),
    [data-theme="dark"] .organisation-page .org-table tbody tr:nth-child(even) {
        background: #202f49;
    }

    .dark .organisation-page .org-table tbody tr:hover,
    [data-theme="dark"] .organisation-page .org-table tbody tr:hover {
        background: #2a4063;
    }

    .dark .organisation-page .org-table tbody td,
    [data-theme="dark"] .organisation-page .org-table tbody td {
        color: #dbe5f4;
        border-color: #354761;
    }

    .dark .organisation-page .org-name,
    [data-theme="dark"] .organisation-page .org-name {
        color: #bfdbfe;
    }

    .dark .organisation-page .org-code,
    .dark .organisation-page .org-secondary-text,
    .dark .organisation-page .org-contact-value,
    [data-theme="dark"] .organisation-page .org-code,
    [data-theme="dark"] .organisation-page .org-secondary-text,
    [data-theme="dark"] .organisation-page .org-contact-value {
        color: #d0dced;
    }

    .dark .organisation-page .org-record-count,
    [data-theme="dark"] .organisation-page .org-record-count {
        background: #202f49;
        border-color: #405572;
        color: #bfdbfe;
    }

    .dark .organisation-page .org-action-trigger,
    [data-theme="dark"] .organisation-page .org-action-trigger {
        color: #bfdbfe;
    }

    .dark .organisation-page .org-action-trigger:hover,
    .dark .organisation-page .org-action-trigger:focus-visible,
    .dark .organisation-page .org-action-dropdown.is-open .org-action-trigger,
    [data-theme="dark"] .organisation-page .org-action-trigger:hover,
    [data-theme="dark"] .organisation-page .org-action-trigger:focus-visible,
    [data-theme="dark"] .organisation-page .org-action-dropdown.is-open .org-action-trigger {
        background: #263852;
        border-color: #405572;
        color: #dbeafe;
    }

    .dark .organisation-page .org-action-menu,
    [data-theme="dark"] .organisation-page .org-action-menu {
        background: #172b50;
        border-color: #405572;
    }

    .dark .organisation-page .org-action-menu a,
    [data-theme="dark"] .organisation-page .org-action-menu a {
        color: #dbeafe;
    }

    .dark .organisation-page .org-action-menu a:hover,
    .dark .organisation-page .org-action-menu a:focus-visible,
    [data-theme="dark"] .organisation-page .org-action-menu a:hover,
    [data-theme="dark"] .organisation-page .org-action-menu a:focus-visible {
        background: #263f68;
        color: #fff;
    }

    .dark .organisation-page .org-action-menu a:active,
    [data-theme="dark"] .organisation-page .org-action-menu a:active {
        background: #1e3a8a;
        color: #fff;
    }

    .dark .organisation-page .org-action-menu-icon,
    [data-theme="dark"] .organisation-page .org-action-menu-icon {
        color: #bfdbfe;
    }

    .dark .organisation-page .org-status-active,
    [data-theme="dark"] .organisation-page .org-status-active {
        background: #14532d;
        color: #bbf7d0;
    }

    .dark .organisation-page .org-status-inactive,
    [data-theme="dark"] .organisation-page .org-status-inactive {
        background: #7f1d1d;
        color: #fecaca;
    }

    .dark .organisation-page .org-total-badge,
    [data-theme="dark"] .organisation-page .org-total-badge {
        background: #263852;
        border-color: #405572;
        color: #dbeafe;
    }

    .dark .organisation-page .org-pagination nav a,
    .dark .organisation-page .org-pagination nav span,
    [data-theme="dark"] .organisation-page .org-pagination nav a,
    [data-theme="dark"] .organisation-page .org-pagination nav span {
        border-color: #405573;
        color: #dbe5f4;
    }

    .dark .organisation-page .org-pagination nav span[aria-current="page"],
    [data-theme="dark"] .organisation-page .org-pagination nav span[aria-current="page"] {
        background: var(--org-navy);
        border-color: var(--org-navy);
        color: #fff;
    }

    /* RESPONSIVE */

    @media (max-width: 767px) {
        .organisation-page .org-page-header {
            align-items: flex-start;
        }

        .organisation-page .org-page-title {
            font-size: 19px;
        }

        .organisation-page .org-toolbar {
            padding: 13px;
        }

        .organisation-page .org-toolbar-top {
            align-items: flex-start;
        }

        .organisation-page .org-filter-form {
            display: grid;
            grid-template-columns: 1fr;
            gap: 11px;
        }

        .organisation-page .org-filter-group,
        .organisation-page .org-search-group {
            min-width: 0;
            width: 100%;
        }

        .organisation-page .org-filter-actions {
            display: flex;
            width: 100%;
        }

        .organisation-page .org-filter-actions .org-button {
            flex: 1;
        }

        .organisation-page .org-directory-heading {
            padding: 12px 13px;
        }

        .organisation-page .org-table {
            min-width: 900px;
        }

        .organisation-page .org-table tbody td {
            padding: 8px 13px;
        }

        .organisation-page .org-pagination {
            align-items: flex-start;
            flex-direction: column;
            padding: 13px;
        }

        .organisation-page .org-pagination nav {
            width: 100%;
            justify-content: flex-start;
        }
    }

    @media (max-width: 420px) {
        .organisation-page .org-page-header {
            flex-wrap: wrap;
        }

        .organisation-page .org-page-header > div {
            width: 100%;
        }

        .organisation-page .org-page-header > a {
            align-self: flex-start;
        }

        .organisation-page .org-toolbar-top {
            flex-wrap: wrap;
        }

        .organisation-page .org-directory-heading {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<div class="organisation-page space-y-4">

    {{-- PAGE HEADER --}}
    <div class="org-page-header">
        <div>
            <h1 class="org-page-title">{{ $config['title'] }}</h1>
        </div>

        @if($canCreate)
            <a href="{{ route($type.'.create') }}"
               class="org-button org-button-primary">
                Add {{ $config['singular'] }}
            </a>
        @endif
    </div>

    {{-- DIRECTORY CARD --}}
    <div class="org-card">

        {{-- TOOLBAR --}}
        <div class="org-toolbar">

            <div class="org-toolbar-top">
                <div>
                    <h2 class="org-toolbar-title">
                        {{ $config['title'] }} directory
                    </h2>

                    <p class="org-toolbar-subtitle">
                        Showing {{ $records->firstItem() ?? 0 }}–{{ $records->lastItem() ?? 0 }}
                        of {{ $records->total() }} records
                    </p>
                </div>

                <div class="org-toolbar-actions">
                    <span class="org-total-badge">
                        {{ $records->total() }} total
                    </span>
                </div>
            </div>

            {{-- SEARCH AND FILTERS --}}
            <form method="GET"
                  action="{{ route($type.'.index') }}"
                  class="org-filter-form">

                <div class="org-filter-group org-search-group">
                    <label for="organisation-search" class="org-filter-label">
                        Search {{ strtolower($config['title']) }}
                    </label>

                    <input
                        id="organisation-search"
                        type="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search by name or code..."
                        class="org-field"
                    >
                </div>

                <div class="org-filter-group">
                    <label class="org-filter-label">
                        Status
                    </label>

                    <div class="loan-select" data-custom-select>
                        <input
                            type="hidden"
                            name="status"
                            value="{{ $currentStatus }}"
                            data-select-input
                        >

                        <button
                            type="button"
                            class="loan-select-trigger"
                            data-select-trigger
                            aria-haspopup="listbox"
                            aria-expanded="false"
                        >
                            <span class="loan-select-value" data-select-label>
                                {{ $currentStatus === 'active'
                                    ? 'Active'
                                    : ($currentStatus === 'inactive' ? 'Inactive' : 'All statuses') }}
                            </span>

                            <span class="loan-select-chevron">
                                <svg viewBox="0 0 20 20" width="16" height="16" fill="none" aria-hidden="true">
                                    <path d="m5 7.5 5 5 5-5"
                                          stroke="currentColor"
                                          stroke-width="1.7"
                                          stroke-linecap="round"
                                          stroke-linejoin="round"/>
                                </svg>
                            </span>
                        </button>

                        <div class="loan-select-menu"
                             data-select-menu
                             role="listbox"
                             tabindex="-1"
                             aria-label="Filter by status">

                            @foreach([
                                '' => 'All statuses',
                                'active' => 'Active',
                                'inactive' => 'Inactive',
                            ] as $value => $label)

                                <button
                                    type="button"
                                    class="loan-select-option {{ $currentStatus === $value ? 'is-selected' : '' }}"
                                    data-select-option
                                    data-value="{{ $value }}"
                                    role="option"
                                    aria-selected="{{ $currentStatus === $value ? 'true' : 'false' }}"
                                >
                                    <span>{{ $label }}</span>

                                    <span class="loan-select-option-check" aria-hidden="true">
                                        <svg viewBox="0 0 20 20" width="15" height="15" fill="none">
                                            <path d="m4 10 4 4 8-8"
                                                  stroke="currentColor"
                                                  stroke-width="2"
                                                  stroke-linecap="round"
                                                  stroke-linejoin="round"/>
                                        </svg>
                                    </span>
                                </button>

                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="org-filter-actions">
                    <button type="submit" class="org-button org-button-primary">
                        Search
                    </button>

                    <a href="{{ route($type.'.index') }}"
                       class="org-button org-button-secondary">
                        Clear
                    </a>
                </div>

            </form>
        </div>

        {{-- TABLE HEADING --}}
        <div class="org-directory-heading">
            <div>
                <h3 class="org-directory-title">Records</h3>

                <p class="org-directory-count">
                    {{ $records->total() }}
                    {{ strtolower($config['singular']) }} records found
                </p>
            </div>
        </div>

        {{-- RECORDS TABLE --}}
        @if($records->count())

            <div class="org-table-wrap">
                <table class="org-table">

                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Code</th>

                            @if($type === 'regions')
                                <th>Areas</th>
                            @elseif($type === 'areas')
                                <th>Region</th>
                            @elseif($type === 'branches')
                                <th>Area</th>
                                <th>Region</th>
                                <th>Phone</th>
                                <th>Email</th>
                            @endif

                            <th>Staff</th>
                            <th>Status</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($records as $item)
                            <tr>

                                {{-- NAME --}}
                                <td>
                                    <span class="org-name">
                                        {{ $item->name }}
                                    </span>
                                </td>

                                {{-- CODE --}}
                                <td>
                                    <span class="org-code">
                                        {{ $item->code ?: 'No code assigned' }}
                                    </span>
                                </td>

                                {{-- REGION DETAILS --}}
                                @if($type === 'regions')

                                    <td>
                                        <span class="org-record-count">
                                            {{ $item->areas_count ?? 0 }}
                                        </span>
                                    </td>

                                {{-- AREA DETAILS --}}
                                @elseif($type === 'areas')

                                    <td>
                                        <span class="org-contact-value">
                                            {{ $item->region?->name ?? '—' }}
                                        </span>
                                    </td>

                                {{-- BRANCH DETAILS --}}
                                @elseif($type === 'branches')

                                    <td>
                                        <span class="org-contact-value">
                                            {{ $item->area?->name ?? '—' }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="org-contact-value">
                                            {{ $item->area?->region?->name ?? '—' }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="org-contact-value">
                                            {{ $item->phone ?: '—' }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="org-contact-value">
                                            {{ $item->email ?: '—' }}
                                        </span>
                                    </td>

                                @endif

                                {{-- STAFF --}}
                                <td>
                                    <span class="org-record-count">
                                        {{ $item->users_count ?? 0 }}
                                    </span>
                                </td>

                                {{-- STATUS --}}
                                <td>
                                    @if($item->is_active)
                                        <span class="org-status org-status-active">
                                            <span>●</span>
                                            Active
                                        </span>
                                    @else
                                        <span class="org-status org-status-inactive">
                                            <span>●</span>
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                {{-- THREE-DOT ACTIONS --}}
                                <td>
                                    <div class="org-row-actions">

                                        <div class="org-action-dropdown"
                                             data-action-dropdown>

                                            <button
                                                type="button"
                                                class="org-action-trigger"
                                                data-action-trigger
                                                aria-label="Actions for {{ $item->name }}"
                                                aria-haspopup="true"
                                                aria-expanded="false"
                                                title="Actions"
                                            >
                                                <svg viewBox="0 0 24 24"
                                                     fill="currentColor"
                                                     aria-hidden="true">
                                                    <circle cx="5" cy="12" r="1.8"/>
                                                    <circle cx="12" cy="12" r="1.8"/>
                                                    <circle cx="19" cy="12" r="1.8"/>
                                                </svg>
                                            </button>

                                            <div class="org-action-menu"
                                                 data-action-menu
                                                 role="menu">

                                                {{-- VIEW --}}
                                                <a href="{{ route($type.'.show', $item->id) }}"
                                                   role="menuitem">
                                                    <span class="org-action-menu-icon">
                                                        <svg viewBox="0 0 20 20"
                                                             fill="none"
                                                             aria-hidden="true">
                                                            <path d="M2.5 10s2.7-5 7.5-5 7.5 5 7.5 5-2.7 5-7.5 5-7.5-5-7.5-5Z"
                                                                  stroke="currentColor"
                                                                  stroke-width="1.5"/>
                                                            <circle cx="10" cy="10" r="2.2"
                                                                    stroke="currentColor"
                                                                    stroke-width="1.5"/>
                                                        </svg>
                                                    </span>
                                                    View
                                                </a>

                                                {{-- EDIT --}}
                                                @if($canEdit)
                                                    <a href="{{ route($type.'.edit', $item->id) }}"
                                                       role="menuitem">
                                                        <span class="org-action-menu-icon">
                                                            <svg viewBox="0 0 20 20"
                                                                 fill="none"
                                                                 aria-hidden="true">
                                                                <path d="m12.8 3.7 3.5 3.5M3.5 16.5l3.7-.8 9-9a1.8 1.8 0 0 0-2.6-2.6l-9 9-.8 3.4Z"
                                                                      stroke="currentColor"
                                                                      stroke-width="1.5"
                                                                      stroke-linecap="round"
                                                                      stroke-linejoin="round"/>
                                                            </svg>
                                                        </span>
                                                        Edit
                                                    </a>
                                                @endif

                                            </div>
                                        </div>

                                    </div>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="org-pagination">
                <p class="org-pagination-info">
                    Page {{ $records->currentPage() }} of {{ $records->lastPage() }}
                </p>

                <div>
                    {{ $records->links() }}
                </div>
            </div>

        @else

            {{-- EMPTY STATE --}}
            <div class="org-empty">
                <div class="org-empty-icon">🏢</div>

                <h3 class="org-empty-title">
                    No {{ strtolower($config['title']) }} found
                </h3>

                <p class="org-empty-description">
                    No records match your current search or status filter.
                    Try changing your search criteria.
                </p>

                <div class="mt-5 flex flex-wrap items-center justify-center gap-2">
                    <a href="{{ route($type.'.index') }}"
                       class="org-button org-button-secondary">
                        Clear filters
                    </a>

                    @if($canCreate)
                        <a href="{{ route($type.'.create') }}"
                           class="org-button org-button-primary">
                            + Add {{ $config['singular'] }}
                        </a>
                    @endif
                </div>
            </div>

        @endif

    </div>
</div>

{{-- CUSTOM DROPDOWN INTERACTIONS --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const page = document.querySelector('.organisation-page');

    if (!page) return;

    /* =====================================================
       STATUS FILTER DROPDOWN
    ===================================================== */

    const statusDropdowns = Array.from(
        page.querySelectorAll('[data-custom-select]')
    );

    function closeStatusDropdown(dropdown, restoreFocus = false) {
        const trigger = dropdown.querySelector('[data-select-trigger]');

        dropdown.classList.remove('is-open');

        if (trigger) {
            trigger.setAttribute('aria-expanded', 'false');

            if (restoreFocus) {
                trigger.focus();
            }
        }
    }

    function closeOtherStatusDropdowns(current) {
        statusDropdowns.forEach(function (dropdown) {
            if (dropdown !== current) {
                closeStatusDropdown(dropdown);
            }
        });
    }

    statusDropdowns.forEach(function (dropdown) {

        const trigger = dropdown.querySelector('[data-select-trigger]');
        const label = dropdown.querySelector('[data-select-label]');
        const input = dropdown.querySelector('[data-select-input]');
        const options = Array.from(
            dropdown.querySelectorAll('[data-select-option]')
        );

        if (!trigger || !label || !input || !options.length) return;

        function selectOption(option) {
            const value = option.dataset.value ?? '';
            const optionLabel =
                option.querySelector('span:first-child')?.textContent.trim() ?? '';

            input.value = value;
            label.textContent = optionLabel;

            options.forEach(function (item) {
                const selected = item === option;

                item.classList.toggle('is-selected', selected);
                item.setAttribute(
                    'aria-selected',
                    selected ? 'true' : 'false'
                );
            });

            closeStatusDropdown(dropdown, true);
        }

        trigger.addEventListener('click', function () {

            const willOpen = !dropdown.classList.contains('is-open');

            closeOtherStatusDropdowns(dropdown);

            dropdown.classList.toggle('is-open', willOpen);

            trigger.setAttribute(
                'aria-expanded',
                willOpen ? 'true' : 'false'
            );

            if (willOpen) {
                const selected = options.find(option =>
                    option.classList.contains('is-selected')
                );

                (selected || options[0]).focus();
            }
        });

        options.forEach(function (option, index) {

            option.addEventListener('click', function () {
                selectOption(option);
            });

            option.addEventListener('keydown', function (event) {

                if (event.key === 'ArrowDown') {
                    event.preventDefault();
                    options[(index + 1) % options.length].focus();
                }

                if (event.key === 'ArrowUp') {
                    event.preventDefault();
                    options[
                        (index - 1 + options.length) % options.length
                    ].focus();
                }

                if (event.key === 'Escape') {
                    event.preventDefault();
                    closeStatusDropdown(dropdown, true);
                }

                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    selectOption(option);
                }
            });
        });

        trigger.addEventListener('keydown', function (event) {

            if (
                event.key === 'ArrowDown' &&
                !dropdown.classList.contains('is-open')
            ) {
                event.preventDefault();
                trigger.click();
            }
        });
    });

    /* =====================================================
       THREE-DOT ACTIONS DROPDOWNS
    ===================================================== */

    const actionDropdowns = Array.from(
        page.querySelectorAll('[data-action-dropdown]')
    );

    function closeActionDropdown(dropdown, restoreFocus = false) {

        const trigger = dropdown.querySelector('[data-action-trigger]');
        const menu = dropdown.querySelector('[data-action-menu]');

        dropdown.classList.remove('is-open');

        if (trigger) {
            trigger.setAttribute('aria-expanded', 'false');

            if (restoreFocus) {
                trigger.focus();
            }
        }

        if (menu) {
            menu.style.top = '';
            menu.style.left = '';
        }
    }

    function closeAllActionDropdowns(except = null) {
        actionDropdowns.forEach(function (dropdown) {
            if (dropdown !== except) {
                closeActionDropdown(dropdown);
            }
        });
    }

    function positionActionMenu(dropdown) {

        const trigger = dropdown.querySelector('[data-action-trigger]');
        const menu = dropdown.querySelector('[data-action-menu]');

        if (!trigger || !menu) return;

        const triggerRect = trigger.getBoundingClientRect();

        const menuWidth = menu.offsetWidth || 155;
        const menuHeight = menu.offsetHeight || 80;

        const viewportWidth = document.documentElement.clientWidth;
        const viewportHeight = document.documentElement.clientHeight;

        const spacing = 5;

        let left = triggerRect.right - menuWidth;
        let top = triggerRect.bottom + spacing;

        // Keep the menu inside the horizontal viewport.
        left = Math.max(
            8,
            Math.min(left, viewportWidth - menuWidth - 8)
        );

        // Open upwards when there is insufficient space below.
        if (top + menuHeight > viewportHeight - 8) {
            top = triggerRect.top - menuHeight - spacing;
        }

        // Keep the menu inside the vertical viewport.
        top = Math.max(
            8,
            Math.min(top, viewportHeight - menuHeight - 8)
        );

        menu.style.left = left + 'px';
        menu.style.top = top + 'px';
    }

    actionDropdowns.forEach(function (dropdown) {

        const trigger = dropdown.querySelector('[data-action-trigger]');
        const menu = dropdown.querySelector('[data-action-menu]');

        if (!trigger || !menu) return;

        trigger.addEventListener('click', function (event) {

            event.stopPropagation();

            const willOpen = !dropdown.classList.contains('is-open');

            closeAllActionDropdowns(dropdown);

            dropdown.classList.toggle('is-open', willOpen);

            trigger.setAttribute(
                'aria-expanded',
                willOpen ? 'true' : 'false'
            );

            if (willOpen) {
                positionActionMenu(dropdown);
            }
        });

        // Allow keyboard navigation inside the menu.
        trigger.addEventListener('keydown', function (event) {

            if (
                event.key === 'ArrowDown' ||
                event.key === 'Enter' ||
                event.key === ' '
            ) {
                event.preventDefault();

                if (!dropdown.classList.contains('is-open')) {
                    trigger.click();
                }

                const firstLink = menu.querySelector('a');

                if (firstLink) {
                    firstLink.focus();
                }
            }
        });

        menu.addEventListener('keydown', function (event) {

            const links = Array.from(menu.querySelectorAll('a'));

            if (!links.length) return;

            const currentIndex = links.indexOf(document.activeElement);

            if (event.key === 'ArrowDown') {
                event.preventDefault();

                links[
                    (currentIndex + 1 + links.length) % links.length
                ].focus();
            }

            if (event.key === 'ArrowUp') {
                event.preventDefault();

                links[
                    (currentIndex - 1 + links.length) % links.length
                ].focus();
            }

            if (event.key === 'Escape') {
                event.preventDefault();
                closeActionDropdown(dropdown, true);
            }
        });
    });

    /* =====================================================
       OUTSIDE CLICK
    ===================================================== */

    document.addEventListener('click', function (event) {

        statusDropdowns.forEach(function (dropdown) {
            if (!dropdown.contains(event.target)) {
                closeStatusDropdown(dropdown);
            }
        });

        actionDropdowns.forEach(function (dropdown) {
            if (
                !dropdown.contains(event.target) &&
                !dropdown.querySelector('[data-action-menu]')?.contains(event.target)
            ) {
                closeActionDropdown(dropdown);
            }
        });
    });

    /* =====================================================
       ESCAPE KEY
    ===================================================== */

    document.addEventListener('keydown', function (event) {

        if (event.key !== 'Escape') return;

        statusDropdowns.forEach(function (dropdown) {
            if (dropdown.classList.contains('is-open')) {
                closeStatusDropdown(dropdown, true);
            }
        });

        actionDropdowns.forEach(function (dropdown) {
            if (dropdown.classList.contains('is-open')) {
                closeActionDropdown(dropdown, true);
            }
        });
    });

    /* =====================================================
       CLOSE ACTION MENUS WHEN TABLE/VIEWPORT MOVES
    ===================================================== */

    window.addEventListener('resize', function () {
        closeAllActionDropdowns();
    });

    page.querySelectorAll('.org-table-wrap').forEach(function (wrapper) {
        wrapper.addEventListener('scroll', function () {
            closeAllActionDropdowns();
        });
    });

});
</script>

@endsection