@extends('layouts.app')

@section('title', 'Guarantors')

@section('content')

@php
    $currentFilter = (string) ($filter ?? request('filter', 'without'));

    $filterOptions = [
        'without' => 'Without guarantors',
        'with' => 'With guarantors',
        'all' => 'All customers',
    ];

    if (!array_key_exists($currentFilter, $filterOptions)) {
        $currentFilter = 'without';
    }

    $currentSearch = request('search', '');

    /*
    |--------------------------------------------------------------------------
    | Notification Modal
    |--------------------------------------------------------------------------
    */

    $guarantorModalMessages = [];
    $guarantorModalType = 'info';
    $guarantorModalTitle = 'Notification';

    foreach (['success', 'error', 'warning', 'info'] as $type) {
        if (session($type)) {
            $guarantorModalMessages[] = [
                'type' => $type,
                'message' => (string) session($type),
            ];
        }
    }

    if ($errors->any()) {
        foreach ($errors->all() as $error) {
            $guarantorModalMessages[] = [
                'type' => 'error',
                'message' => (string) $error,
            ];
        }
    }

    $guarantorModalTypes = collect($guarantorModalMessages)->pluck('type');

    if ($guarantorModalTypes->contains('error')) {
        $guarantorModalType = 'error';
        $guarantorModalTitle = $errors->any()
            ? 'Please correct the following'
            : 'Action could not be completed';
    } elseif ($guarantorModalTypes->contains('warning')) {
        $guarantorModalType = 'warning';
        $guarantorModalTitle = 'Please review this message';
    } elseif ($guarantorModalTypes->contains('success')) {
        $guarantorModalType = 'success';
        $guarantorModalTitle = 'Operation completed successfully';
    } elseif ($guarantorModalTypes->contains('info')) {
        $guarantorModalType = 'info';
        $guarantorModalTitle = 'Information';
    }

    $guarantorModalOpen = count($guarantorModalMessages) > 0;
@endphp

<style>
    .guarantors-page {
        --guarantor-navy: #1e3a8a;
        --guarantor-navy-hover: #172f70;
        --guarantor-radius: 8px;
    }

    .guarantors-page,
    .guarantors-page * {
        box-sizing: border-box;
    }

    .guarantors-page [x-cloak] {
        display: none !important;
    }

    .guarantors-page .app-card {
        border-radius: var(--guarantor-radius) !important;
    }

    .guarantors-page button,
    .guarantors-page a,
    .guarantors-page input,
    .guarantors-page select {
        border-radius: 8px;
    }

    /* PAGE HEADER */

    .guarantors-page .guarantor-page-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }

    .guarantors-page .guarantor-page-title {
        font-size: 20px;
        line-height: 1.4;
        font-weight: 850;
        letter-spacing: -.025em;
    }

    .guarantors-page .guarantor-page-description {
        margin-top: 4px;
        font-size: 12px;
        color: var(--muted);
    }

    .guarantors-page .guarantor-action-button {
        min-height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 0 14px;
        font-size: 11px;
        font-weight: 750;
        white-space: nowrap;
        text-decoration: none;
        border: 1px solid transparent;
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease;
    }

    .guarantors-page .guarantor-primary {
        background: var(--guarantor-navy);
        color: #fff;
        border-color: var(--guarantor-navy);
    }

    .guarantors-page .guarantor-primary:hover {
        background: var(--guarantor-navy-hover);
        border-color: var(--guarantor-navy-hover);
    }

    /* DIRECTORY HEADING */

    .guarantors-page .guarantor-directory-heading {
        padding: 13px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        border-bottom: 1px solid var(--line);
    }

    .guarantors-page .guarantor-directory-title {
        font-size: 14px;
        font-weight: 800;
        line-height: 1.4;
    }

    .guarantors-page .guarantor-directory-description {
        margin-top: 3px;
        font-size: 11px;
        color: var(--muted);
    }

    .guarantors-page .guarantor-directory-count {
        font-size: 11px;
        color: var(--muted);
        white-space: nowrap;
    }

    /* FILTER TOOLBAR */

    .guarantors-page .guarantor-filter-toolbar {
        padding: 15px 18px;
        border-bottom: 1px solid var(--line);
    }

    .guarantors-page .guarantor-filter-form {
        display: flex;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 12px;
        width: 100%;
    }

    .guarantors-page .guarantor-filter-group {
        min-width: 0;
        flex: 1 1 190px;
    }

    .guarantors-page .guarantor-search-group {
        flex: 1 1 auto;
        min-width: 220px;
    }

    .guarantors-page .guarantor-filter-label {
        display: block;
        margin-bottom: 6px;
        font-size: 11px;
        font-weight: 800;
        color: #475569;
    }

    /* INPUT */

    .guarantors-page .guarantor-field {
        display: block;
        width: 100%;
        min-width: 0;
        height: 38px;
        padding: 0 11px;
        border: 1px solid #cbd5e1;
        border-radius: var(--guarantor-radius);
        background: #fff;
        color: #334155;
        font-size: 12px;
        font-weight: 500;
        outline: none;
        box-shadow: none !important;
        transition: border-color .15s ease, background-color .15s ease;
    }

    .guarantors-page .guarantor-field::placeholder {
        color: #94a3b8;
        font-weight: 400;
    }

    .guarantors-page .guarantor-field:hover {
        border-color: #94a3b8;
    }

    .guarantors-page .guarantor-field:focus,
    .guarantors-page .guarantor-field:focus-visible {
        border: 1px solid var(--guarantor-navy) !important;
        outline: none !important;
        box-shadow: none !important;
    }

    /* SEARCH */

    .guarantors-page .guarantor-search-wrap {
        position: relative;
        width: 100%;
        min-width: 0;
    }

    .guarantors-page .guarantor-search-icon {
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

    .guarantors-page .guarantor-search-field {
        padding-left: 42px !important;
        padding-right: 12px !important;
    }

    .guarantors-page .guarantor-search-field:focus,
    .guarantors-page .guarantor-search-field:focus-visible {
        border: 1px solid var(--guarantor-navy) !important;
    }

    /* CUSTOM FILTER DROPDOWN */

    .guarantors-page .guarantor-custom-select {
        position: relative;
        width: 100%;
    }

    .guarantors-page .guarantor-select-trigger {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        text-align: left;
        cursor: pointer;
    }

    .guarantors-page .guarantor-select-trigger:focus,
    .guarantors-page .guarantor-select-trigger:focus-visible,
    .guarantors-page .guarantor-select-trigger.is-open {
        border: 1px solid var(--guarantor-navy) !important;
        outline: none !important;
        box-shadow: none !important;
    }

    .guarantors-page .guarantor-select-chevron {
        width: 16px;
        height: 16px;
        flex: 0 0 auto;
        color: #64748b;
        transition: transform .15s ease;
    }

    .guarantors-page .guarantor-select-menu {
        position: absolute;
        z-index: 100;
        top: calc(100% + 6px);
        left: 0;
        right: 0;
        max-height: 260px;
        overflow-y: auto;
        padding: 5px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 10px 24px rgba(15, 23, 42, .13);
    }

    .guarantors-page .guarantor-select-option {
        display: flex;
        width: 100%;
        min-height: 36px;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 8px 10px;
        border: 0;
        border-radius: 5px;
        background: transparent;
        color: #334155;
        font-size: 12px;
        font-weight: 600;
        text-align: left;
        cursor: pointer;
        transition: background-color .12s ease, color .12s ease;
    }

    .guarantors-page .guarantor-select-option:hover,
    .guarantors-page .guarantor-select-option:focus-visible {
        background: #eff4ff;
        color: #1e3a8a;
        outline: none;
    }

    .guarantors-page .guarantor-select-option.is-selected {
        background: #e8efff;
        color: #1e3a8a;
        font-weight: 800;
    }

    .guarantors-page .guarantor-select-option svg {
        width: 15px;
        height: 15px;
        flex: 0 0 auto;
    }

    /* FILTER ACTIONS */

    .guarantors-page .guarantor-filter-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex: 0 0 auto;
    }

    .guarantors-page .guarantor-filter-button {
        height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 0 15px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
        cursor: pointer;
        text-decoration: none;
        transition: background .15s ease, border-color .15s ease;
    }

    .guarantors-page .guarantor-secondary {
        background: var(--card, #fff);
        color: var(--text, inherit);
        border: 1px solid var(--line);
    }

    .guarantors-page .guarantor-secondary:hover {
        background: var(--bg);
    }

    /* REGISTER GUARANTOR ACTION */

    .guarantors-page .guarantor-register-action {
        display: flex;
        align-items: flex-end;
        justify-content: flex-end;
        flex: 0 0 auto;
        margin-left: auto;
    }

    .guarantors-page .guarantor-register-action .guarantor-action-button {
        height: 38px;
    }

    /* QUICK FILTERS */

    .guarantors-page .guarantor-quick-filters {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 13px;
    }

    .guarantors-page .guarantor-quick-filter {
        min-height: 30px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0 12px;
        border: 1px solid var(--line);
        border-radius: 8px;
        background: var(--card, #fff);
        color: var(--muted);
        font-size: 10px;
        font-weight: 750;
        text-decoration: none;
        transition: background .15s ease, border-color .15s ease;
    }

    .guarantors-page .guarantor-quick-filter:hover {
        background: #eaf0fa;
        border-color: #b8c8e1;
        color: var(--guarantor-navy);
    }

    .guarantors-page .guarantor-quick-filter.active {
        background: var(--guarantor-navy);
        color: #fff;
        border-color: var(--guarantor-navy);
    }

    /* Hide With Guarantors on smaller screens */

    @media (max-width: 767px) {
        .guarantors-page .guarantor-quick-filter-with {
            display: none !important;
        }
    }

    /* CUSTOMER TABLE */

    .guarantors-page .guarantor-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .guarantors-page .guarantor-table {
        width: 100%;
        min-width: 1500px;
        table-layout: fixed;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 12px;
    }

    .guarantors-page .guarantor-table thead th {
        padding: 10px 17px;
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

    .guarantors-page .guarantor-table tbody tr {
        background: #f3f6fc;
        transition: background .15s ease;
    }

    .guarantors-page .guarantor-table tbody tr:nth-child(even) {
        background: #eaf0fa;
    }

    .guarantors-page .guarantor-table tbody tr:hover {
        background: #dce7f8;
    }

    .guarantors-page .guarantor-table tbody td {
        padding: 8px 17px;
        height: 52px;
        vertical-align: middle;
        border-bottom: 1px solid #d6dfed;
        color: #243653;
    }

    .guarantors-page .guarantor-table tbody tr:last-child td {
        border-bottom: none;
    }

    .guarantors-page .guarantor-customer-name {
        color: #172f70;
        font-size: 12px;
        font-weight: 800;
    }

    .guarantors-page .guarantor-contact-main {
        font-size: 11px;
        font-weight: 700;
        color: #243653;
    }

    .guarantors-page .guarantor-contact-secondary {
        margin-top: 3px;
        font-size: 10px;
        color: #64748b;
        overflow-wrap: anywhere;
    }

    .guarantors-page .guarantor-table .guarantor-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 5px 9px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .guarantors-page .guarantor-status-registered {
        background: #dcfce7;
        color: #166534;
        border-color: #bbf7d0;
    }

    .guarantors-page .guarantor-status-missing {
        background: #fff7ed;
        color: #9a3412;
        border-color: #fed7aa;
    }

    /* THREE-DOT BUTTON */

    .guarantors-page .guarantor-actions-menu {
        position: relative;
        display: flex;
        justify-content: flex-end;
    }

    .guarantors-page .guarantor-actions-trigger {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        border: 1px solid #c5d2e7;
        border-radius: 8px;
        background: #fff;
        color: #334155;
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease, color .15s ease;
    }

    .guarantors-page .guarantor-actions-trigger:hover,
    .guarantors-page .guarantor-actions-trigger.is-open {
        background: #eaf0fa;
        border-color: #1e3a8a;
        color: #1e3a8a;
    }

    .guarantors-page .guarantor-actions-trigger svg {
        width: 18px;
        height: 18px;
    }

    /* TELEPORTED ACTION MENU */

    .guarantor-actions-dropdown-teleported[x-cloak] {
        display: none !important;
    }

    .guarantor-actions-dropdown-teleported {
        position: fixed !important;
        z-index: 999999 !important;
        width: 210px;
        max-width: calc(100vw - 16px);
        max-height: min(320px, calc(100vh - 16px));
        overflow-y: auto;
        padding: 5px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 12px 28px rgba(15, 23, 42, .18);
        transform-origin: top right;
    }

    .guarantor-actions-dropdown-teleported .guarantor-actions-item {
        width: 100%;
        min-height: 37px;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 10px;
        border: 0;
        border-radius: 5px;
        background: transparent;
        color: #334155;
        font-size: 11px;
        font-weight: 700;
        text-align: left;
        text-decoration: none;
        cursor: pointer;
        transition: background .12s ease, color .12s ease;
    }

    .guarantor-actions-dropdown-teleported .guarantor-actions-item:hover,
    .guarantor-actions-dropdown-teleported .guarantor-actions-item:focus-visible {
        background: #eff4ff;
        color: #1e3a8a;
        outline: none;
    }

    .guarantor-actions-dropdown-teleported .guarantor-actions-item svg {
        width: 15px;
        height: 15px;
        flex: 0 0 auto;
    }

    .guarantor-actions-dropdown-teleported .guarantor-actions-divider {
        height: 1px;
        margin: 4px 5px;
        background: #e2e8f0;
    }

    /* EMPTY STATE */

    .guarantors-page .guarantor-empty {
        padding: 48px 20px;
        text-align: center;
    }

    .guarantors-page .guarantor-empty-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 12px;
        border: 1px solid #dbe3ef;
        border-radius: 8px;
        background: #e4eaf6;
        color: #1e3a8a;
    }

    .guarantors-page .guarantor-empty-title {
        font-size: 13px;
        font-weight: 800;
        color: var(--text, #243653);
    }

    .guarantors-page .guarantor-empty-description {
        margin-top: 5px;
        font-size: 11px;
        color: var(--muted);
    }

    .guarantors-page .guarantor-clear-search {
        display: inline-block;
        margin-top: 12px;
        color: #1e3a8a;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
    }

    .guarantors-page .guarantor-clear-search:hover {
        color: #172f70;
        text-decoration: underline;
    }

    /* PAGINATION */

    .guarantors-page nav[role="navigation"] a,
    .guarantors-page nav[role="navigation"] span {
        border-radius: 8px !important;
        box-shadow: none !important;
    }

    /* DARK MODE */

    .dark .guarantors-page .guarantor-filter-label {
        color: #cbd5e1;
    }

    .dark .guarantors-page .guarantor-field {
        background: #111c2e;
        border-color: #475569;
        color: #e2e8f0;
    }

    .dark .guarantors-page .guarantor-field::placeholder {
        color: #64748b;
    }

    .dark .guarantors-page .guarantor-field:focus,
    .dark .guarantors-page .guarantor-field:focus-visible,
    .dark .guarantors-page .guarantor-search-field:focus,
    .dark .guarantors-page .guarantor-search-field:focus-visible {
        border-color: #8eaff0 !important;
    }

    .dark .guarantors-page .guarantor-search-icon {
        color: #94a3b8;
    }

    .dark .guarantors-page .guarantor-select-trigger {
        background: #111c2e;
        border-color: #475569;
        color: #e2e8f0;
    }

    .dark .guarantors-page .guarantor-select-trigger:focus,
    .dark .guarantors-page .guarantor-select-trigger:focus-visible,
    .dark .guarantors-page .guarantor-select-trigger.is-open {
        border-color: #8eaff0 !important;
    }

    .dark .guarantors-page .guarantor-select-chevron {
        color: #94a3b8;
    }

    .dark .guarantors-page .guarantor-select-menu {
        background: #172033;
        border-color: #475569;
        box-shadow: 0 12px 28px rgba(0, 0, 0, .38);
    }

    .dark .guarantors-page .guarantor-select-option {
        color: #cbd5e1;
    }

    .dark .guarantors-page .guarantor-select-option:hover,
    .dark .guarantors-page .guarantor-select-option:focus-visible {
        background: #263a5b;
        color: #fff;
    }

    .dark .guarantors-page .guarantor-select-option.is-selected {
        background: #263a5b;
        color: #a9c5ff;
    }

    .dark .guarantors-page .guarantor-secondary {
        background: #1e293b;
        border-color: #475569;
        color: #cbd5e1;
    }

    .dark .guarantors-page .guarantor-secondary:hover {
        background: #26354b;
        border-color: #64748b;
        color: #fff;
    }

    .dark .guarantors-page .guarantor-quick-filter {
        background: #202f49;
        color: #cbd5e1;
        border-color: #405572;
    }

    .dark .guarantors-page .guarantor-quick-filter:hover {
        background: #2a4063;
        color: #bfdbfe;
        border-color: #6b8fc5;
    }

    .dark .guarantors-page .guarantor-quick-filter.active {
        background: #1e3a8a;
        color: #fff;
        border-color: #3b82f6;
    }

    .dark .guarantors-page .guarantor-table thead th {
        background: #172b50;
        color: #dbeafe;
        border-color: #30496f;
    }

    .dark .guarantors-page .guarantor-table tbody tr {
        background: #1b2940;
    }

    .dark .guarantors-page .guarantor-table tbody tr:nth-child(even) {
        background: #202f49;
    }

    .dark .guarantors-page .guarantor-table tbody tr:hover {
        background: #2a4063;
    }

    .dark .guarantors-page .guarantor-table tbody td {
        color: #dbe5f4;
        border-color: #354761;
    }

    .dark .guarantors-page .guarantor-customer-name {
        color: #bfdbfe;
    }

    .dark .guarantors-page .guarantor-contact-secondary {
        color: #a9bad0;
    }

    .dark .guarantors-page .guarantor-contact-main {
        color: #dbe5f4;
    }

    .dark .guarantors-page .guarantor-status-registered {
        background: #173c32;
        color: #86efac;
        border-color: #28634c;
    }

    .dark .guarantors-page .guarantor-status-missing {
        background: #422f1d;
        color: #fcd34d;
        border-color: #78552a;
    }

    .dark .guarantors-page .guarantor-actions-trigger {
        background: #202f49;
        color: #dbe5f4;
        border-color: #405572;
    }

    .dark .guarantors-page .guarantor-actions-trigger:hover,
    .dark .guarantors-page .guarantor-actions-trigger.is-open {
        background: #2a4063;
        border-color: #6b8fc5;
        color: #bfdbfe;
    }

    .dark .guarantor-actions-dropdown-teleported {
        background: #172033;
        border-color: #475569;
        box-shadow: 0 12px 28px rgba(0, 0, 0, .4);
    }

    .dark .guarantor-actions-dropdown-teleported .guarantor-actions-item {
        color: #dbe5f4;
    }

    .dark .guarantor-actions-dropdown-teleported .guarantor-actions-item:hover,
    .dark .guarantor-actions-dropdown-teleported .guarantor-actions-item:focus-visible {
        background: #263a5b;
        color: #bfdbfe;
    }

    .dark .guarantor-actions-dropdown-teleported .guarantor-actions-divider {
        background: #354761;
    }

    .dark .guarantors-page .guarantor-empty-icon {
        background: #263b5c;
        color: #bfdbfe;
        border-color: #405572;
    }

    .dark .guarantors-page .guarantor-empty-title {
        color: #f1f5f9;
    }

    .dark .guarantors-page .guarantor-clear-search {
        color: #93c5fd;
    }

    /* NOTIFICATION MODAL */

    .guarantor-notice-overlay {
        position: fixed;
        inset: 0;
        z-index: 9999999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(15, 23, 42, .62);
        backdrop-filter: blur(3px);
        -webkit-backdrop-filter: blur(3px);
        animation: guarantor-notice-fade-in .16s ease-out;
    }

    .guarantor-notice-dialog {
        width: 100%;
        max-width: 490px;
        max-height: min(85vh, 620px);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        border: 1px solid #d7e0ed;
        border-radius: 10px;
        background: #fff;
        color: #243653;
        box-shadow: 0 24px 70px rgba(15, 23, 42, .28);
        outline: none;
        animation: guarantor-notice-dialog-in .18s ease-out;
    }

    .guarantor-notice-header {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 20px 21px;
        border-bottom: 1px solid #e2e8f0;
    }

    .guarantor-notice-icon {
        width: 43px;
        height: 43px;
        flex: 0 0 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #c7d7f3;
        border-radius: 9px;
        background: #e8efff;
        color: #1e3a8a;
    }

    .guarantor-notice-icon svg {
        width: 21px;
        height: 21px;
    }

    .guarantor-notice-heading {
        flex: 1;
        min-width: 0;
    }

    .guarantor-notice-title {
        margin: 0;
        font-size: 15px;
        line-height: 1.4;
        font-weight: 850;
        color: #172f70;
    }

    .guarantor-notice-subtitle {
        margin: 4px 0 0;
        font-size: 11px;
        line-height: 1.5;
        color: #64748b;
    }

    .guarantor-notice-close {
        width: 31px;
        height: 31px;
        flex: 0 0 31px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #dbe3ef;
        border-radius: 7px;
        background: #fff;
        color: #64748b;
        font-size: 21px;
        line-height: 1;
        cursor: pointer;
        transition: background .15s ease, color .15s ease, border-color .15s ease;
    }

    .guarantor-notice-close:hover {
        background: #eaf0fa;
        border-color: #b8c8e1;
        color: #1e3a8a;
    }

    .guarantor-notice-body {
        padding: 20px 22px;
        overflow-y: auto;
    }

    .guarantor-notice-messages {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .guarantor-notice-message {
        position: relative;
        padding: 11px 13px 11px 16px;
        border: 1px solid #dbe3ef;
        border-radius: 7px;
        background: #f8fafc;
        color: #334155;
        font-size: 12px;
        line-height: 1.65;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .guarantor-notice-message::before {
        content: "";
        position: absolute;
        top: 10px;
        bottom: 10px;
        left: 0;
        width: 3px;
        border-radius: 0 3px 3px 0;
        background: #64748b;
    }

    .guarantor-notice-success .guarantor-notice-icon {
        background: #f0fdf4;
        border-color: #bbf7d0;
        color: #15803d;
    }

    .guarantor-notice-success .guarantor-notice-title {
        color: #166534;
    }

    .guarantor-notice-success .guarantor-notice-message::before {
        background: #16a34a;
    }

    .guarantor-notice-success .guarantor-notice-message {
        background: #f0fdf4;
        border-color: #bbf7d0;
    }

    .guarantor-notice-error .guarantor-notice-icon {
        background: #fef2f2;
        border-color: #fecaca;
        color: #b91c1c;
    }

    .guarantor-notice-error .guarantor-notice-title {
        color: #991b1b;
    }

    .guarantor-notice-error .guarantor-notice-message::before {
        background: #dc2626;
    }

    .guarantor-notice-error .guarantor-notice-message {
        background: #fef2f2;
        border-color: #fecaca;
    }

    .guarantor-notice-warning .guarantor-notice-icon {
        background: #fff7ed;
        border-color: #fed7aa;
        color: #c2410c;
    }

    .guarantor-notice-warning .guarantor-notice-title {
        color: #9a3412;
    }

    .guarantor-notice-warning .guarantor-notice-message::before {
        background: #ea580c;
    }

    .guarantor-notice-warning .guarantor-notice-message {
        background: #fff7ed;
        border-color: #fed7aa;
    }

    .guarantor-notice-info .guarantor-notice-icon {
        background: #eff6ff;
        border-color: #bfdbfe;
        color: #1d4ed8;
    }

    .guarantor-notice-info .guarantor-notice-title {
        color: #1e3a8a;
    }

    .guarantor-notice-info .guarantor-notice-message::before {
        background: #2563eb;
    }

    .guarantor-notice-info .guarantor-notice-message {
        background: #eff6ff;
        border-color: #bfdbfe;
    }

    .guarantor-notice-footer {
        display: flex;
        justify-content: flex-end;
        padding: 14px 21px;
        border-top: 1px solid #e2e8f0;
        background: #f8fafc;
    }

    .guarantor-notice-confirm {
        min-width: 90px;
        min-height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0 17px;
        border: 1px solid #1e3a8a;
        border-radius: 7px;
        background: #1e3a8a;
        color: #fff;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease;
    }

    .guarantor-notice-confirm:hover {
        background: #172f70;
        border-color: #172f70;
    }

    /* MODAL DARK MODE */

    .dark .guarantor-notice-dialog {
        background: #172033;
        color: #dbe5f4;
        border-color: #405572;
        box-shadow: 0 24px 70px rgba(0, 0, 0, .5);
    }

    .dark .guarantor-notice-header {
        border-color: #354761;
    }

    .dark .guarantor-notice-icon {
        background: #263b5c;
        border-color: #405572;
        color: #bfdbfe;
    }

    .dark .guarantor-notice-title {
        color: #dbeafe;
    }

    .dark .guarantor-notice-subtitle {
        color: #a9bad0;
    }

    .dark .guarantor-notice-close {
        background: #202f49;
        border-color: #405572;
        color: #cbd5e1;
    }

    .dark .guarantor-notice-close:hover {
        background: #2a4063;
        border-color: #6b8fc5;
        color: #fff;
    }

    .dark .guarantor-notice-message {
        background: #202f49;
        border-color: #405572;
        color: #dbe5f4;
    }

    .dark .guarantor-notice-success .guarantor-notice-icon {
        background: #173c32;
        border-color: #28634c;
        color: #86efac;
    }

    .dark .guarantor-notice-success .guarantor-notice-title {
        color: #86efac;
    }

    .dark .guarantor-notice-success .guarantor-notice-message {
        background: #142f25;
        border-color: #28634c;
    }

    .dark .guarantor-notice-error .guarantor-notice-icon {
        background: #3b1c24;
        border-color: #7f303b;
        color: #fca5a5;
    }

    .dark .guarantor-notice-error .guarantor-notice-title {
        color: #fca5a5;
    }

    .dark .guarantor-notice-error .guarantor-notice-message {
        background: #3b1c24;
        border-color: #7f303b;
    }

    .dark .guarantor-notice-warning .guarantor-notice-icon {
        background: #422f1d;
        border-color: #78552a;
        color: #fcd34d;
    }

    .dark .guarantor-notice-warning .guarantor-notice-title {
        color: #fcd34d;
    }

    .dark .guarantor-notice-warning .guarantor-notice-message {
        background: #422f1d;
        border-color: #78552a;
    }

    .dark .guarantor-notice-info .guarantor-notice-icon {
        background: #1e3356;
        border-color: #405572;
        color: #93c5fd;
    }

    .dark .guarantor-notice-info .guarantor-notice-title {
        color: #bfdbfe;
    }

    .dark .guarantor-notice-info .guarantor-notice-message {
        background: #1e3356;
        border-color: #405572;
    }

    .dark .guarantor-notice-footer {
        background: #111c2e;
        border-color: #354761;
    }

    .dark .guarantor-notice-confirm {
        background: #1e3a8a;
        border-color: #3b82f6;
    }

    .dark .guarantor-notice-confirm:hover {
        background: #172f70;
        border-color: #60a5fa;
    }

    /* RESPONSIVE */

    @media (max-width: 767px) {
        .guarantors-page .guarantor-page-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .guarantors-page .guarantor-page-heading > a {
            width: 100%;
        }

        .guarantors-page .guarantor-filter-toolbar {
            padding: 13px;
        }

        .guarantors-page .guarantor-directory-heading {
            padding: 12px 13px;
        }

        .guarantors-page .guarantor-filter-form {
            display: flex;
            flex-direction: row;
            align-items: flex-end;
            flex-wrap: nowrap;
            gap: 10px;
        }

        .guarantors-page .guarantor-search-group {
            flex: 1 1 auto;
            min-width: 0;
            width: auto;
        }

        .guarantors-page .guarantor-register-action {
            width: auto;
            flex: 0 0 auto;
            margin-left: auto;
        }

        .guarantors-page .guarantor-register-action .guarantor-action-button {
            width: auto;
            height: 38px;
            padding: 0 11px;
            font-size: 10px;
        }

        .guarantors-page .guarantor-filter-group {
            flex: 1 1 100%;
        }

        .guarantors-page .guarantor-filter-actions {
            width: 100%;
        }

        .guarantors-page .guarantor-filter-button {
            flex: 1;
        }

        .guarantors-page .guarantor-table tbody td {
            padding: 8px 13px;
        }

        .guarantor-notice-overlay {
            padding: 13px;
        }

        .guarantor-notice-header {
            padding: 16px;
            gap: 10px;
        }

        .guarantor-notice-icon {
            width: 38px;
            height: 38px;
            flex-basis: 38px;
        }

        .guarantor-notice-title {
            font-size: 14px;
        }

        .guarantor-notice-body {
            padding: 16px;
        }

        .guarantor-notice-footer {
            padding: 12px 16px;
        }
    }

    @media (max-width: 420px) {
        .guarantors-page .guarantor-directory-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .guarantors-page .guarantor-filter-form {
            gap: 7px;
        }

        .guarantors-page .guarantor-register-action .guarantor-action-button {
            padding: 0 9px;
            gap: 5px;
            font-size: 10px;
        }

        .guarantors-page .guarantor-register-action .guarantor-action-button svg {
            width: 14px;
            height: 14px;
        }
    }

    @media (max-width: 350px) {
        .guarantors-page .guarantor-register-action .guarantor-action-button {
            padding: 0 7px;
            font-size: 9px;
        }

        .guarantors-page .guarantor-search-field {
            padding-left: 34px !important;
        }

        .guarantors-page .guarantor-search-icon {
            left: 10px;
        }
    }

    @keyframes guarantor-notice-fade-in {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes guarantor-notice-dialog-in {
        from {
            opacity: 0;
            transform: translateY(8px) scale(.99);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .guarantor-notice-overlay,
        .guarantor-notice-dialog {
            animation: none !important;
        }
    }
</style>

<div class="guarantors-page space-y-5">

    {{-- DIRECTORY --}}

    <div class="app-card overflow-hidden">

        {{-- DIRECTORY HEADING --}}

        <div class="guarantor-directory-heading">
            <div>
                <h2 class="guarantor-directory-title">Customer directory</h2>
            </div>

            <div class="guarantor-directory-count">
                <span class="font-bold">{{ $customers->total() }}</span>
                records
            </div>
        </div>

        {{-- FILTER TOOLBAR --}}

        <div class="guarantor-filter-toolbar">

            <form action="{{ route('guarantors.index') }}"
                  method="GET"
                  class="guarantor-filter-form"
                  x-data="{
                      filter: @js($currentFilter),
                      options: @js($filterOptions),
                      open: false,

                      selectFilter(value) {
                          this.filter = value;
                          this.open = false;
                          this.$refs.filterInput.value = value;
                          this.$refs.filterForm.submit();
                      }
                  }"
                  x-ref="filterForm">

                <input
                    type="hidden"
                    name="filter"
                    x-ref="filterInput"
                    value="{{ $currentFilter }}"
                >

                {{-- SEARCH --}}

                <div class="guarantor-filter-group guarantor-search-group">

                    <label class="guarantor-filter-label" for="guarantor-search">
                        Search customers
                    </label>

                    <div class="guarantor-search-wrap">

                        <i data-lucide="search"
                           class="guarantor-search-icon"></i>

                        <input
                            type="search"
                            id="guarantor-search"
                            name="search"
                            value="{{ $currentSearch }}"
                            class="guarantor-field guarantor-search-field"
                            placeholder="Name, customer number, ID or phone"
                            autocomplete="off"
                        >

                    </div>

                </div>

                {{-- REGISTER GUARANTOR --}}

                <div class="guarantor-register-action">

                    <a href="{{ route('guarantors.create') }}"
                       class="guarantor-action-button guarantor-primary">

                        <i data-lucide="user-plus" class="w-4 h-4"></i>

                        Register guarantor

                    </a>

                </div>

            </form>

            {{-- QUICK FILTERS --}}

            <div class="guarantor-quick-filters">

                @foreach($filterOptions as $value => $label)

                    <a
                        href="{{ route('guarantors.index', array_filter([
                            'filter' => $value,
                            'search' => $currentSearch ?: null,
                        ])) }}"
                        class="guarantor-quick-filter
                            {{ $currentFilter === $value ? 'active' : '' }}
                            {{ $value === 'with' ? 'guarantor-quick-filter-with' : '' }}"
                    >
                        {{ $label }}

                        @if($value === 'without')
                            <span class="ml-1">
                                ({{ number_format($stats['without'] ?? 0) }})
                            </span>
                        @elseif($value === 'with')
                            <span class="ml-1">
                                ({{ number_format($stats['with'] ?? 0) }})
                            </span>
                        @elseif($value === 'all')
                            <span class="ml-1">
                                ({{ number_format($stats['total'] ?? 0) }})
                            </span>
                        @endif

                    </a>

                @endforeach

            </div>

        </div>

        {{-- CUSTOMER TABLE --}}

        <div class="guarantor-table-wrapper">

            <table class="guarantor-table">

                <colgroup>
                    <col style="width:145px">
                    <col style="width:140px">
                    <col style="width:190px">
                    <col style="width:130px">
                    <col style="width:190px">
                    <col style="width:130px">
                    <col style="width:140px">
                    <col style="width:150px">
                    <col style="width:145px">
                    <col style="width:100px">
                </colgroup>

                <thead>
                    <tr class="text-left">
                        <th>Customer No.</th>
                        <th>First Name</th>
                        <th>Other Names</th>
                        <th>Phone</th>
                        <th>Email Address</th>
                        <th>National ID</th>
                        <th>Branch</th>
                        <th>Loan Officer</th>
                        <th class="text-center">Guarantors</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($customers as $customer)

                        @php
                            $guarantorCount = (int) ($customer->guarantors_count ?? 0);

                            $otherNames = collect([
                                $customer->middle_name,
                                $customer->last_name,
                            ])->filter(fn ($name) => filled($name))->implode(' ');

                            $firstGuarantor = $customer->guarantorRecords->first();
                        @endphp

                        <tr>

                            {{-- CUSTOMER NUMBER --}}

                            <td>
                                <span class="guarantor-customer-name whitespace-nowrap">
                                    {{ $customer->customer_number ?? '—' }}
                                </span>
                            </td>

                            {{-- FIRST NAME --}}

                            <td>
                                <span class="guarantor-contact-main whitespace-nowrap">
                                    {{ $customer->first_name ?? '—' }}
                                </span>
                            </td>

                            {{-- OTHER NAMES --}}

                            <td>
                                <span class="guarantor-contact-main">
                                    {{ $otherNames ?: '—' }}
                                </span>
                            </td>

                            {{-- PHONE --}}

                            <td>
                                <span class="guarantor-contact-main whitespace-nowrap">
                                    {{ $customer->phone ?? '—' }}
                                </span>
                            </td>

                            {{-- EMAIL --}}

                            <td>
                                <span class="guarantor-contact-secondary">
                                    {{ $customer->email ?? '—' }}
                                </span>
                            </td>

                            {{-- NATIONAL ID --}}

                            <td>
                                <span class="guarantor-contact-main whitespace-nowrap">
                                    {{ $customer->national_id ?? '—' }}
                                </span>
                            </td>

                            {{-- BRANCH --}}

                            <td>
                                <span class="guarantor-contact-main">
                                    {{ $customer->branch?->name ?? '—' }}
                                </span>
                            </td>

                            {{-- LOAN OFFICER --}}

                            <td>
                                <span class="guarantor-contact-main">
                                    {{ $customer->loanOfficer?->name ?? '—' }}
                                </span>
                            </td>

                            {{-- GUARANTOR STATUS --}}

                            <td class="text-center">

                                @if($guarantorCount > 0)

                                    <span class="guarantor-status guarantor-status-registered">
                                        <i data-lucide="check-circle" class="w-3.5 h-3.5"></i>

                                        {{ $guarantorCount }}
                                        {{ $guarantorCount === 1 ? 'Guarantor' : 'Guarantors' }}
                                    </span>

                                @else

                                    <span class="guarantor-status guarantor-status-missing">
                                        <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                                        Not registered
                                    </span>

                                @endif

                            </td>

                            {{-- THREE-DOT ACTIONS MENU --}}

                            <td>
                                <div
                                    class="guarantor-actions-menu"
                                    x-data="{
                                        open: false,
                                        menuTop: 0,
                                        menuLeft: 0,

                                        toggleMenu() {
                                            if (this.open) {
                                                this.open = false;
                                                return;
                                            }

                                            const rect = this.$refs.trigger.getBoundingClientRect();
                                            const menuWidth = 210;
                                            const menuHeight = 150;
                                            const spacing = 6;
                                            const edge = 8;

                                            this.menuLeft = Math.max(
                                                edge,
                                                Math.min(
                                                    rect.right - menuWidth,
                                                    window.innerWidth - menuWidth - edge
                                                )
                                            );

                                            if (
                                                window.innerHeight - rect.bottom
                                                >= menuHeight + spacing + edge
                                            ) {
                                                this.menuTop = rect.bottom + spacing;
                                            } else {
                                                this.menuTop = Math.max(
                                                    edge,
                                                    rect.top - menuHeight - spacing
                                                );
                                            }

                                            this.open = true;
                                        }
                                    }"
                                    @click.outside="open = false"
                                    @keydown.escape.window="open = false"
                                    @scroll.window="open = false"
                                    @resize.window="open = false"
                                >

                                    <button
                                        x-ref="trigger"
                                        type="button"
                                        class="guarantor-actions-trigger"
                                        :class="{ 'is-open': open }"
                                        @click="toggleMenu()"
                                        aria-label="Customer actions"
                                        aria-haspopup="true"
                                        :aria-expanded="open.toString()"
                                        title="Actions"
                                    >
                                        <i data-lucide="more-vertical"></i>
                                    </button>

                                    {{-- TELEPORT MENU OUTSIDE THE TABLE --}}

                                    <template x-teleport="body">

                                        <div
                                            x-cloak
                                            x-show="open"
                                            x-transition:enter="transition ease-out duration-100"
                                            x-transition:enter-start="opacity-0 translate-y-1"
                                            x-transition:enter-end="opacity-100 translate-y-0"
                                            x-transition:leave="transition ease-in duration-75"
                                            x-transition:leave-start="opacity-100"
                                            x-transition:leave-end="opacity-0"
                                            class="guarantor-actions-dropdown-teleported"
                                            :style="{
                                                top: menuTop + 'px',
                                                left: menuLeft + 'px'
                                            }"
                                            @click.stop
                                        >

                                            @if($guarantorCount > 0 && $firstGuarantor)

                                                <a
                                                    href="{{ route('guarantors.show', $firstGuarantor->id) }}"
                                                    class="guarantor-actions-item"
                                                >
                                                    <i data-lucide="eye"></i>

                                                    <span>
                                                        {{ $guarantorCount > 1
                                                            ? 'View guarantors (' . $guarantorCount . ')'
                                                            : 'View guarantor details' }}
                                                    </span>
                                                </a>

                                                <div class="guarantor-actions-divider"></div>

                                            @endif

                                            <a
                                                href="{{ route('guarantors.create', ['customer_id' => $customer->id]) }}"
                                                class="guarantor-actions-item"
                                            >
                                                <i data-lucide="user-plus"></i>

                                                <span>
                                                    {{ $guarantorCount > 0
                                                        ? 'Add another guarantor'
                                                        : 'Add guarantor' }}
                                                </span>
                                            </a>

                                        </div>

                                    </template>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="10">

                                <div class="guarantor-empty">

                                    <div class="guarantor-empty-icon">
                                        <i data-lucide="users" class="w-6 h-6"></i>
                                    </div>

                                    <h3 class="guarantor-empty-title">
                                        No customers found
                                    </h3>

                                    <p class="guarantor-empty-description">

                                        @if($currentFilter === 'without')
                                            No customers without guarantors match your search.
                                        @elseif($currentFilter === 'with')
                                            No customers with guarantors match your search.
                                        @else
                                            No customers match your search or access scope.
                                        @endif

                                    </p>

                                    @if(request()->filled('search'))

                                        <a
                                            href="{{ route('guarantors.index', ['filter' => $currentFilter]) }}"
                                            class="guarantor-clear-search"
                                        >
                                            Clear search
                                        </a>

                                    @endif

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}

        @if($customers->hasPages())

            <div class="px-5 py-3 border-t"
                 style="border-color:var(--line)">
                {{ $customers->withQueryString()->links() }}
            </div>

        @endif

    </div>

</div>

{{-- NOTIFICATION MODAL --}}

@if($guarantorModalOpen)

    <div
        class="guarantor-notice-overlay"
        id="guarantor_notice_overlay"
    >

        <section
            class="guarantor-notice-dialog guarantor-notice-{{ $guarantorModalType }}"
            role="dialog"
            aria-modal="true"
            aria-labelledby="guarantor_notice_title"
            aria-describedby="guarantor_notice_description"
            tabindex="-1"
        >

            <div class="guarantor-notice-header">

                <div class="guarantor-notice-icon">

                    @if($guarantorModalType === 'success')
                        <i data-lucide="check-circle"></i>
                    @elseif($guarantorModalType === 'error')
                        <i data-lucide="circle-alert"></i>
                    @elseif($guarantorModalType === 'warning')
                        <i data-lucide="alert-triangle"></i>
                    @else
                        <i data-lucide="info"></i>
                    @endif

                </div>

                <div class="guarantor-notice-heading">

                    <h2
                        class="guarantor-notice-title"
                        id="guarantor_notice_title"
                    >
                        {{ $guarantorModalTitle }}
                    </h2>

                    <p
                        class="guarantor-notice-subtitle"
                        id="guarantor_notice_description"
                    >
                        Review the message below.
                    </p>

                </div>

                <button
                    type="button"
                    class="guarantor-notice-close"
                    id="guarantor_notice_close"
                    aria-label="Close notification"
                    title="Close"
                >
                    &times;
                </button>

            </div>

            <div class="guarantor-notice-body">

                <ul class="guarantor-notice-messages">

                    @foreach($guarantorModalMessages as $message)

                        <li class="guarantor-notice-message">
                            {{ $message['message'] }}
                        </li>

                    @endforeach

                </ul>

            </div>

            <div class="guarantor-notice-footer">

                <button
                    type="button"
                    class="guarantor-notice-confirm"
                    id="guarantor_notice_ok"
                >
                    Close
                </button>

            </div>

        </section>

    </div>

@endif

@endsection

@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {
    const overlay = document.getElementById('guarantor_notice_overlay');

    if (!overlay) {
        return;
    }

    const dialog = overlay.querySelector('.guarantor-notice-dialog');

    const closeButton = document.getElementById('guarantor_notice_close');
    const confirmButton = document.getElementById('guarantor_notice_ok');

    let previouslyFocusedElement = document.activeElement;

    function closeModal() {
        if (!document.getElementById('guarantor_notice_overlay')) {
            return;
        }

        overlay.remove();

        if (
            previouslyFocusedElement &&
            typeof previouslyFocusedElement.focus === 'function'
        ) {
            previouslyFocusedElement.focus();
        }
    }

    if (closeButton) {
        closeButton.addEventListener('click', closeModal);
    }

    if (confirmButton) {
        confirmButton.addEventListener('click', closeModal);
    }

    overlay.addEventListener('click', function (event) {
        if (event.target === overlay) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (
            event.key === 'Escape' &&
            document.getElementById('guarantor_notice_overlay')
        ) {
            closeModal();
        }
    });

    if (dialog) {
        dialog.focus();
    }
});
</script>

@endpush