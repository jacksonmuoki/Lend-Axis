
@extends('layouts.app')

@section('title', 'Loan Products')

@section('content')

@php
    $money = fn ($value) => 'KES ' . number_format((float) ($value ?? 0), 2);

    $currentStatus = (string) request('status', '');
@endphp

<style>
    /* =========================================================
       LENDAXIS LOAN PRODUCTS - SHARP NAVY INTERFACE
    ========================================================= */

    .loan-products-page {
        --lp-navy: #1e3a8a;
        --lp-navy-dark: #172f70;
        --lp-text: #172033;
        --lp-muted: #64748b;
        --lp-border: #dbe2ea;
        --lp-surface: #fff;
        --lp-subtle: #f8fafc;
        --lp-radius: 8px;
        color: var(--lp-text);
    }

    .loan-products-page,
    .loan-products-page * {
        box-sizing: border-box;
    }

    .loan-products-page [x-cloak] {
        display: none !important;
    }

    .loan-products-page .lp-card {
        min-width: 0;
        background: var(--lp-surface);
        border: 1px solid var(--lp-border);
        border-radius: var(--lp-radius);
        box-shadow: none !important;
    }

    .loan-products-page .lp-eyebrow {
        color: var(--lp-navy);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .11em;
        text-transform: uppercase;
    }

    .loan-products-page .lp-heading {
        color: var(--lp-text);
        font-size: 24px;
        line-height: 1.3;
        font-weight: 800;
        letter-spacing: -.65px;
    }

    .loan-products-page .lp-subtitle {
        color: var(--lp-muted);
        font-size: 13px;
        line-height: 1.6;
    }

    .loan-products-page .lp-section-title {
        color: var(--lp-text);
        font-size: 15px;
        font-weight: 800;
        letter-spacing: -.2px;
    }

    .loan-products-page .lp-muted {
        color: var(--lp-muted);
    }

    /* Buttons */

    .loan-products-page .lp-btn {
        display: inline-flex;
        min-height: 38px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 0 13px;
        border: 1px solid var(--lp-border);
        border-radius: var(--lp-radius);
        background: var(--lp-surface);
        color: #334155;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
        box-shadow: none !important;
        transition: background-color .15s ease, border-color .15s ease, color .15s ease;
    }

    .loan-products-page .lp-btn:hover {
        background: var(--lp-subtle);
        border-color: #aab7c8;
        color: var(--lp-navy);
    }

    .loan-products-page .lp-btn-primary {
        background: var(--lp-navy);
        border-color: var(--lp-navy);
        color: #fff;
    }

    .loan-products-page .lp-btn-primary:hover {
        background: var(--lp-navy-dark);
        border-color: var(--lp-navy-dark);
        color: #fff;
    }

    /* Alerts */

    .loan-products-page .lp-alert {
        padding: 13px 15px;
        border: 1px solid;
        border-radius: var(--lp-radius);
        font-size: 12px;
        line-height: 1.6;
    }

    .loan-products-page .lp-alert-success {
        background: #ecfdf5;
        border-color: #bbf7d0;
        color: #047857;
    }

    .loan-products-page .lp-alert-error {
        background: #fff1f2;
        border-color: #fecdd3;
        color: #be123c;
    }

    /* Filter controls */

    .loan-products-page .lp-filter-label {
        display: block;
        margin-bottom: 6px;
        color: #475569;
        font-size: 11px;
        font-weight: 800;
    }

    .loan-products-page .lp-input {
        display: block;
        width: 100%;
        min-width: 0;
        height: 38px;
        padding: 0 11px;
        border: 1px solid #cbd5e1;
        border-radius: var(--lp-radius);
        background: #fff;
        color: #334155;
        font-size: 12px;
        font-weight: 500;
        outline: none;
        box-shadow: none !important;
        transition: border-color .15s ease, background-color .15s ease;
    }

    .loan-products-page .lp-input.pl-9 {
        padding-left: 36px !important;
    }

    .loan-products-page .lp-input::placeholder {
        color: #94a3b8;
        font-weight: 400;
    }

    .loan-products-page .lp-input:hover {
        border-color: #94a3b8;
    }

    .loan-products-page .lp-input:focus,
    .loan-products-page .lp-input:focus-visible {
        border: 1px solid var(--lp-navy) !important;
        outline: none !important;
        box-shadow: none !important;
        --tw-ring-shadow: 0 0 #0000 !important;
        --tw-ring-offset-shadow: 0 0 #0000 !important;
    }

    /* =========================================================
       CUSTOM STATUS DROPDOWN
    ========================================================= */

    .loan-products-page .lp-custom-select {
        position: relative;
        width: 100%;
    }

    .loan-products-page .lp-select-trigger {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        text-align: left;
        cursor: pointer;
    }

    .loan-products-page .lp-select-trigger:focus,
    .loan-products-page .lp-select-trigger:focus-visible,
    .loan-products-page .lp-select-trigger.is-open {
        border: 1px solid var(--lp-navy) !important;
        outline: none !important;
        box-shadow: none !important;
    }

    .loan-products-page .lp-select-chevron {
        width: 16px;
        height: 16px;
        flex: 0 0 auto;
        color: #64748b;
        transition: transform .15s ease;
    }

    .loan-products-page .lp-select-menu {
        position: absolute;
        z-index: 100;
        top: calc(100% + 6px);
        left: 0;
        right: 0;
        padding: 5px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 10px 24px rgba(15, 23, 42, .13);
    }

    .loan-products-page .lp-select-option {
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

    .loan-products-page .lp-select-option:hover,
    .loan-products-page .lp-select-option:focus-visible {
        background: #eff4ff;
        color: #1e3a8a;
        outline: none;
    }

    .loan-products-page .lp-select-option.is-selected {
        background: #e8efff;
        color: #1e3a8a;
        font-weight: 800;
    }

    .loan-products-page .lp-select-option svg {
        width: 15px;
        height: 15px;
        flex: 0 0 auto;
    }

    /* Register table */

    .loan-products-page .lp-table-wrap {
        width: 100%;
        overflow-x: auto;
        scrollbar-width: thin;
        scrollbar-color: #b8c7dc #f1f5fb;
    }

    .loan-products-page .lp-table {
        width: 100%;
        min-width: 1500px;
        border-collapse: separate;
        border-spacing: 0;
        text-align: left;
    }

    .loan-products-page .lp-table thead th {
        padding: 12px 14px;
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

    .loan-products-page .lp-table tbody tr {
        background: #f3f6fc;
        transition: background-color .12s ease;
    }

    .loan-products-page .lp-table tbody tr:nth-child(even) {
        background: #eaf0fa;
    }

    .loan-products-page .lp-table tbody tr:hover {
        background: #dce7f8;
    }

    .loan-products-page .lp-table tbody td {
        padding: 13px 14px;
        border-bottom: 1px solid #d6dfed;
        color: #243653;
        font-size: 11px;
        font-weight: 500;
        vertical-align: middle;
        white-space: nowrap;
    }

    .loan-products-page .lp-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .loan-products-page .lp-product-name {
        color: var(--lp-navy);
        font-size: 12px;
        font-weight: 800;
    }

    .loan-products-page .lp-product-code {
        color: #64748b;
        font-size: 11px;
        font-weight: 600;
    }

    .loan-products-page .lp-table-value {
        color: #243653;
        font-size: 11px;
        font-weight: 600;
    }

    .loan-products-page .lp-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 4px 9px;
        border: 1px solid transparent;
        border-radius: 5px;
        font-size: 10px;
        font-weight: 800;
        line-height: 1.4;
        white-space: nowrap;
    }

    .loan-products-page .lp-status.active {
        background: #ecfdf5;
        border-color: #bbf7d0;
        color: #047857;
    }

    .loan-products-page .lp-status.inactive {
        background: #f1f5f9;
        border-color: #e2e8f0;
        color: #475569;
    }

    /* Three-dots action menu */

    .loan-products-page .lp-action-cell {
        text-align: right;
    }

    .loan-products-page .lp-more-wrap {
        display: flex;
        justify-content: flex-end;
        align-items: center;
    }

    .loan-products-page .lp-more-trigger {
        display: inline-flex;
        width: 36px;
        height: 36px;
        align-items: center;
        justify-content: center;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        background: #fff;
        color: #475569;
        cursor: pointer;
        transition: background-color .15s ease, border-color .15s ease, color .15s ease;
    }

    .loan-products-page .lp-more-trigger:hover,
    .loan-products-page .lp-more-trigger[aria-expanded="true"] {
        background: #eff4ff;
        border-color: #a9bad8;
        color: var(--lp-navy);
    }

    .loan-products-page .lp-more-trigger:focus-visible {
        outline: 1px solid var(--lp-navy);
        outline-offset: 2px;
    }

    .lp-product-menu {
        position: fixed;
        z-index: 99999;
        width: 215px;
        padding: 5px;
        border: 1px solid #dbe2ea;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 12px 30px rgba(15, 23, 42, .16);
        color: #334155;
    }

    .lp-product-menu-item {
        display: flex;
        width: 100%;
        min-height: 41px;
        align-items: center;
        gap: 11px;
        padding: 10px 12px;
        border: 0;
        border-radius: 5px;
        background: transparent;
        color: #334155;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.3;
        text-align: left;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
        transition: background-color .12s ease, color .12s ease;
    }

    .lp-product-menu-item:hover {
        background: #eff4ff;
        color: var(--lp-navy);
    }

    .lp-product-menu-item svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
        color: #64748b;
    }

    .lp-product-menu-item:hover svg {
        color: var(--lp-navy);
    }

    .lp-product-menu-item.danger {
        color: #be123c;
    }

    .lp-product-menu-item.danger svg {
        color: #e11d48;
    }

    .lp-product-menu-item.danger:hover {
        background: #fff1f2;
        color: #9f1239;
    }

    .lp-product-menu-item.danger:hover svg {
        color: #be123c;
    }

    .lp-product-menu-item.success {
        color: #047857;
    }

    .lp-product-menu-item.success svg {
        color: #059669;
    }

    .lp-product-menu-item.success:hover {
        background: #ecfdf5;
        color: #065f46;
    }

    .lp-product-menu-divider {
        height: 1px;
        margin: 5px 4px;
        background: #e2e8f0;
    }

    /* Empty state */

    .loan-products-page .lp-empty-icon {
        display: flex;
        width: 48px;
        height: 48px;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        border: 1px solid #dbe4f0;
        border-radius: 8px;
        background: #f1f5fb;
        color: var(--lp-navy);
    }

    /* Pagination */

    .loan-products-page nav[role="navigation"] {
        font-size: 12px;
    }

    .loan-products-page nav[role="navigation"] a,
    .loan-products-page nav[role="navigation"] span {
        box-shadow: none !important;
    }

    /* =========================================================
       DARK MODE
    ========================================================= */

    .dark .loan-products-page {
        --lp-text: #e2e8f0;
        --lp-muted: #94a3b8;
        --lp-border: #334155;
        --lp-surface: #172033;
        --lp-subtle: #202c40;
        color: var(--lp-text);
    }

    .dark .loan-products-page .lp-eyebrow {
        color: #93b4f5;
    }

    .dark .loan-products-page .lp-btn {
        background: #1e293b;
        border-color: #475569;
        color: #cbd5e1;
    }

    .dark .loan-products-page .lp-btn:hover {
        background: #26354b;
        border-color: #64748b;
        color: #fff;
    }

    .dark .loan-products-page .lp-btn-primary {
        background: #1e3a8a;
        border-color: #3659a5;
        color: #fff;
    }

    .dark .loan-products-page .lp-btn-primary:hover {
        background: #25499e;
    }

    .dark .loan-products-page .lp-alert-success {
        background: #153b32;
        border-color: #245b49;
        color: #6ee7b7;
    }

    .dark .loan-products-page .lp-alert-error {
        background: #482632;
        border-color: #713448;
        color: #fda4af;
    }

    .dark .loan-products-page .lp-filter-label {
        color: #cbd5e1;
    }

    .dark .loan-products-page .lp-input {
        background: #111c2e;
        border-color: #475569;
        color: #e2e8f0;
    }

    .dark .loan-products-page .lp-input::placeholder {
        color: #64748b;
    }

    .dark .loan-products-page .lp-input:focus,
    .dark .loan-products-page .lp-input:focus-visible {
        border-color: #8eaff0 !important;
    }

    /* Dark custom dropdown */

    .dark .loan-products-page .lp-select-trigger {
        background: #111c2e;
        border-color: #475569;
        color: #e2e8f0;
    }

    .dark .loan-products-page .lp-select-trigger:focus,
    .dark .loan-products-page .lp-select-trigger:focus-visible,
    .dark .loan-products-page .lp-select-trigger.is-open {
        border-color: #8eaff0 !important;
    }

    .dark .loan-products-page .lp-select-chevron {
        color: #94a3b8;
    }

    .dark .loan-products-page .lp-select-menu {
        background: #172033;
        border-color: #475569;
        box-shadow: 0 12px 28px rgba(0, 0, 0, .38);
    }

    .dark .loan-products-page .lp-select-option {
        color: #cbd5e1;
    }

    .dark .loan-products-page .lp-select-option:hover,
    .dark .loan-products-page .lp-select-option:focus-visible {
        background: #263a5b;
        color: #fff;
    }

    .dark .loan-products-page .lp-select-option.is-selected {
        background: #263a5b;
        color: #a9c5ff;
    }

    .dark .loan-products-page .lp-table-wrap {
        scrollbar-color: #475569 #172033;
    }

    .dark .loan-products-page .lp-table thead th {
        background: #172b50;
        border-color: #334155;
        color: #dbe5f4;
    }

    .dark .loan-products-page .lp-table tbody tr {
        background: #1b2940;
    }

    .dark .loan-products-page .lp-table tbody tr:nth-child(even) {
        background: #202f49;
    }

    .dark .loan-products-page .lp-table tbody tr:hover {
        background: #2a4063;
    }

    .dark .loan-products-page .lp-table tbody td {
        border-color: #34445e;
        color: #dbe5f4;
    }

    .dark .loan-products-page .lp-product-name {
        color: #93b4f5;
    }

    .dark .loan-products-page .lp-product-code {
        color: #94a3b8;
    }

    .dark .loan-products-page .lp-table-value {
        color: #e2e8f0;
    }

    .dark .loan-products-page .lp-status.active {
        background: #153b32;
        border-color: #245b49;
        color: #6ee7b7;
    }

    .dark .loan-products-page .lp-status.inactive {
        background: #29364a;
        border-color: #475569;
        color: #cbd5e1;
    }

    .dark .loan-products-page .lp-empty-icon {
        background: #202d43;
        border-color: #334155;
        color: #93b4f5;
    }

    .dark .lp-product-menu {
        background: #172033;
        border-color: #3b4a61;
        box-shadow: 0 12px 30px rgba(0, 0, 0, .4);
        color: #e2e8f0;
    }

    .dark .lp-product-menu-item {
        color: #cbd5e1;
    }

    .dark .lp-product-menu-item svg {
        color: #94a3b8;
    }

    .dark .lp-product-menu-item:hover {
        background: #263a5b;
        color: #fff;
    }

    .dark .lp-product-menu-item:hover svg {
        color: #a9c5ff;
    }

    .dark .lp-product-menu-item.danger {
        color: #fda4af;
    }

    .dark .lp-product-menu-item.danger svg {
        color: #fb7185;
    }

    .dark .lp-product-menu-item.danger:hover {
        background: #482632;
        color: #fecdd3;
    }

    .dark .lp-product-menu-item.success {
        color: #6ee7b7;
    }

    .dark .lp-product-menu-item.success svg {
        color: #6ee7b7;
    }

    .dark .lp-product-menu-item.success:hover {
        background: #153b32;
        color: #a7f3d0;
    }

    .dark .lp-product-menu-divider {
        background: #334155;
    }

    @media (max-width: 640px) {
        .loan-products-page .lp-heading {
            font-size: 21px;
        }
    }
</style>

<div class="loan-products-page space-y-5">

    {{-- PAGE HEADER --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

        <div class="min-w-0">
            <p class="lp-eyebrow">Lending configuration</p>

            <h1 class="lp-heading mt-1">
                Loan Products
            </h1>
        </div>

        @can('create loan products')
            <div>
                <a href="{{ route('loan-products.create') }}"
                   class="lp-btn lp-btn-primary">
                    <i data-lucide="plus" class="h-4 w-4"></i>
                    Create loan product
                </a>
            </div>
        @endcan

    </div>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="lp-alert lp-alert-success flex items-start gap-2">
            <i data-lucide="check-circle" class="mt-0.5 h-4 w-4 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="lp-alert lp-alert-error">
            <div class="mb-2 flex items-center gap-2 font-extrabold">
                <i data-lucide="alert-circle" class="h-4 w-4"></i>
                Please review the following errors.
            </div>

            <div class="space-y-1">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        </div>
    @endif

    {{-- LOAN PRODUCTS REGISTER WITH INTEGRATED FILTERS --}}
    <div class="lp-card overflow-hidden">

        {{-- REGISTER HEADER AND FILTERS --}}
        <div class="border-b border-slate-200 p-4 sm:p-5 dark:border-slate-700">

            <div class="flex flex-col gap-4">

                <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                    <div>
                        <h2 class="lp-section-title">Loan product register</h2>

                        <p class="lp-subtitle mt-1">
                            Individual lending products and their configuration.
                        </p>
                    </div>

                    <span class="lp-muted text-xs font-bold">
                        {{ $products->total() }} records
                    </span>
                </div>

                {{-- INTEGRATED PRODUCT FILTERS --}}
                <form method="GET"
                      action="{{ route('loan-products.index') }}"
                      class="grid grid-cols-1 gap-3 md:grid-cols-3">

                    {{-- SEARCH --}}
                    <div>
                        <label class="lp-filter-label">
                            Search products
                        </label>

                        <div class="relative">
                            <i data-lucide="search"
                               class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>

                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Product name or code..."
                                class="lp-input pl-9"
                            >
                        </div>
                    </div>

                    {{-- CUSTOM PRODUCT STATUS DROPDOWN --}}
                    <div>
                        <label class="lp-filter-label">
                            Product status
                        </label>

                        <div
                            class="lp-custom-select"
                            x-data="{
                                open: false,
                                value: @js($currentStatus),
                                options: [
                                    { value: '', label: 'All statuses' },
                                    { value: 'active', label: 'Active' },
                                    { value: 'inactive', label: 'Inactive' }
                                ],

                                get selectedLabel() {
                                    return this.options.find(option => option.value === this.value)?.label ?? 'All statuses';
                                },

                                choose(option) {
                                    this.value = option.value;
                                    this.open = false;
                                }
                            }"
                            @keydown.escape.window="open = false"
                            @click.outside="open = false"
                        >
                            {{-- This hidden field submits the selected value to Laravel --}}
                            <input type="hidden" name="status" :value="value">

                            {{-- DROPDOWN TRIGGER --}}
                            <button
                                type="button"
                                class="lp-input lp-select-trigger"
                                :class="{ 'is-open': open }"
                                aria-haspopup="listbox"
                                :aria-expanded="open.toString()"
                                @click="open = !open"
                            >
                                <span x-text="selectedLabel"></span>

                                <svg
                                    class="lp-select-chevron"
                                    :class="{ 'rotate-180': open }"
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 20 20"
                                    fill="currentColor"
                                    aria-hidden="true"
                                >
                                    <path fill-rule="evenodd"
                                          d="M5.22 7.47a.75.75 0 0 1 1.06 0L10 11.19l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.53a.75.75 0 0 1 0-1.06Z"
                                          clip-rule="evenodd"/>
                                </svg>
                            </button>

                            {{-- CUSTOM OPTIONS MENU --}}
                            <div
                                x-cloak
                                x-show="open"
                                x-transition:enter="transition ease-out duration-100"
                                x-transition:enter-start="opacity-0 translate-y-1"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                x-transition:leave="transition ease-in duration-75"
                                x-transition:leave-start="opacity-100"
                                x-transition:leave-end="opacity-0"
                                class="lp-select-menu"
                                role="listbox"
                                aria-label="Product status"
                            >
                                <template x-for="option in options" :key="option.value">
                                    <button
                                        type="button"
                                        class="lp-select-option"
                                        :class="{ 'is-selected': value === option.value }"
                                        role="option"
                                        :aria-selected="(value === option.value).toString()"
                                        @click="choose(option)"
                                    >
                                        <span x-text="option.label"></span>

                                        {{-- SELECTED OPTION CHECKMARK --}}
                                        <svg
                                            x-cloak
                                            x-show="value === option.value"
                                            xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 20 20"
                                            fill="currentColor"
                                            aria-hidden="true"
                                        >
                                            <path fill-rule="evenodd"
                                                  d="M16.704 5.29a1 1 0 0 1 .006 1.414l-7.2 7.26a1 1 0 0 1-1.42.004L3.3 9.218a1 1 0 1 1 1.4-1.428l4.08 4 6.51-6.494a1 1 0 0 1 1.414-.006Z"
                                                  clip-rule="evenodd"/>
                                        </svg>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>

                    {{-- FILTER BUTTONS --}}
                    <div class="flex items-end gap-2">
                        <button type="submit" class="lp-btn lp-btn-primary">
                            <i data-lucide="filter" class="h-3.5 w-3.5"></i>
                            Filter
                        </button>

                        <a href="{{ route('loan-products.index') }}" class="lp-btn">
                            <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
                            Reset
                        </a>
                    </div>

                </form>

            </div>
        </div>

        {{-- TABLE --}}
        <div class="lp-table-wrap">
            <table class="lp-table">

                <thead>
                    <tr>
                        <th>Product name</th>
                        <th>Product code</th>
                        <th>Minimum amount</th>
                        <th>Maximum amount</th>
                        <th>Interest rate</th>
                        <th>Interest method</th>
                        <th>Rate basis</th>
                        <th>Processing fee type</th>
                        <th>Processing fee value</th>
                        <th>Minimum term</th>
                        <th>Maximum term</th>
                        <th>Repayment frequency</th>
                        <th>Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($products as $product)
                        <tr>

                            <td>
                                <span class="lp-product-name">
                                    {{ $product->name }}
                                </span>
                            </td>

                            <td>
                                <span class="lp-product-code">
                                    {{ $product->code ?: '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="lp-table-value">
                                    {{ $money($product->minimum_amount) }}
                                </span>
                            </td>

                            <td>
                                <span class="lp-table-value">
                                    {{ $money($product->maximum_amount) }}
                                </span>
                            </td>

                            <td>
                                <span class="lp-table-value">
                                    {{ number_format((float) $product->interest_rate, 2) }}%
                                </span>
                            </td>

                            <td>
                                <span class="lp-table-value">
                                    {{ $product->interest_method
                                        ? ucfirst(str_replace('_', ' ', $product->interest_method))
                                        : '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="lp-table-value">
                                    {{ $product->interest_rate_basis
                                        ? ucfirst(str_replace('_', ' ', $product->interest_rate_basis))
                                        : '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="lp-table-value">
                                    {{ $product->processing_fee_type
                                        ? ucfirst(str_replace('_', ' ', $product->processing_fee_type))
                                        : '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="lp-table-value">
                                    @if($product->processing_fee_type === 'percentage')
                                        {{ number_format((float) $product->processing_fee_value, 2) }}%
                                    @else
                                        {{ $money($product->processing_fee_value) }}
                                    @endif
                                </span>
                            </td>

                            <td>
                                <span class="lp-table-value">
                                    {{ $product->minimum_term ?? '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="lp-table-value">
                                    {{ $product->maximum_term ?? '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="lp-table-value">
                                    {{ $product->repayment_frequency
                                        ? ucfirst(str_replace('_', ' ', $product->repayment_frequency))
                                        : '—' }}
                                </span>
                            </td>

                            <td>
                                @if($product->is_active)
                                    <span class="lp-status active">Active</span>
                                @else
                                    <span class="lp-status inactive">Inactive</span>
                                @endif
                            </td>

                            {{-- THREE-DOTS ACTIONS --}}
                            <td class="lp-action-cell">
                                <div
                                    class="lp-more-wrap"
                                    x-data="{
                                        open: false,
                                        menuStyle: 'top: 0px; left: 0px; visibility: hidden;',

                                        toggleMenu(trigger) {
                                            if (this.open) {
                                                this.open = false;
                                                return;
                                            }

                                            this.open = true;

                                            this.$nextTick(() => {
                                                const rect = trigger.getBoundingClientRect();
                                                const menuWidth = 215;
                                                const menuHeight = this.$refs.menu.offsetHeight || 180;
                                                const gap = 6;
                                                const padding = 10;

                                                let left = rect.right - menuWidth;

                                                left = Math.max(
                                                    padding,
                                                    Math.min(left, window.innerWidth - menuWidth - padding)
                                                );

                                                let top = rect.bottom + gap;

                                                if (top + menuHeight > window.innerHeight - padding) {
                                                    top = rect.top - menuHeight - gap;
                                                }

                                                top = Math.max(
                                                    padding,
                                                    Math.min(top, window.innerHeight - menuHeight - padding)
                                                );

                                                this.menuStyle = `top: ${top}px; left: ${left}px; visibility: visible;`;
                                            });
                                        }
                                    }"
                                    @keydown.escape.window="open = false"
                                    @scroll.window="open = false"
                                >

                                    {{-- TRIGGER --}}
                                    <button
                                        type="button"
                                        class="lp-more-trigger"
                                        aria-label="Open product actions"
                                        :aria-expanded="open.toString()"
                                        @click="toggleMenu($refs.trigger)"
                                        x-ref="trigger"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             width="19"
                                             height="19"
                                             viewBox="0 0 24 24"
                                             fill="currentColor"
                                             aria-hidden="true">
                                            <circle cx="12" cy="5" r="1.8"></circle>
                                            <circle cx="12" cy="12" r="1.8"></circle>
                                            <circle cx="12" cy="19" r="1.8"></circle>
                                        </svg>
                                    </button>

                                    {{-- TELEPORTED DROPDOWN --}}
                                    <template x-teleport="body">
                                        <div
                                            x-cloak
                                            x-show="open"
                                            x-ref="menu"
                                            class="lp-product-menu"
                                            :style="menuStyle"
                                            x-transition:enter="transition ease-out duration-100"
                                            x-transition:enter-start="opacity-0 scale-95"
                                            x-transition:enter-end="opacity-100 scale-100"
                                            x-transition:leave="transition ease-in duration-75"
                                            x-transition:leave-start="opacity-100 scale-100"
                                            x-transition:leave-end="opacity-0 scale-95"
                                            @click.outside="open = false"
                                            @click.stop
                                        >

                                            {{-- VIEW --}}
                                            <a
                                                href="{{ route('loan-products.show', $product) }}"
                                                class="lp-product-menu-item"
                                                @click="open = false"
                                            >
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                     viewBox="0 0 24 24"
                                                     fill="none"
                                                     stroke="currentColor"
                                                     stroke-width="1.8"
                                                     stroke-linecap="round"
                                                     stroke-linejoin="round">
                                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"></path>
                                                    <circle cx="12" cy="12" r="3"></circle>
                                                </svg>
                                                View product
                                            </a>

                                            @can('edit loan products')
                                                {{-- EDIT --}}
                                                <a
                                                    href="{{ route('loan-products.edit', $product) }}"
                                                    class="lp-product-menu-item"
                                                    @click="open = false"
                                                >
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                         viewBox="0 0 24 24"
                                                         fill="none"
                                                         stroke="currentColor"
                                                         stroke-width="1.8"
                                                         stroke-linecap="round"
                                                         stroke-linejoin="round">
                                                        <path d="M12 20h9"></path>
                                                        <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"></path>
                                                    </svg>
                                                    Edit product
                                                </a>

                                                <div class="lp-product-menu-divider"></div>

                                                {{-- ACTIVATE / DEACTIVATE --}}
                                                <form
                                                    method="POST"
                                                    action="{{ route('loan-products.toggle', $product) }}"
                                                    onsubmit="return confirm('{{ $product->is_active ? 'Deactivate' : 'Activate' }} this loan product?')"
                                                >
                                                    @csrf
                                                    @method('PATCH')

                                                    <button
                                                        type="submit"
                                                        class="lp-product-menu-item {{ $product->is_active ? 'danger' : 'success' }}"
                                                    >
                                                        @if($product->is_active)
                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                 viewBox="0 0 24 24"
                                                                 fill="none"
                                                                 stroke="currentColor"
                                                                 stroke-width="1.8"
                                                                 stroke-linecap="round"
                                                                 stroke-linejoin="round">
                                                                <circle cx="12" cy="12" r="9"></circle>
                                                                <path d="M9 9l6 6M15 9l-6 6"></path>
                                                            </svg>
                                                            Deactivate product
                                                        @else
                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                 viewBox="0 0 24 24"
                                                                 fill="none"
                                                                 stroke="currentColor"
                                                                 stroke-width="1.8"
                                                                 stroke-linecap="round"
                                                                 stroke-linejoin="round">
                                                                <circle cx="12" cy="12" r="9"></circle>
                                                                <path d="m8 12 2.5 2.5L16 9"></path>
                                                            </svg>
                                                            Activate product
                                                        @endif
                                                    </button>
                                                </form>
                                            @endcan

                                            @can('delete loan products')
                                                <div class="lp-product-menu-divider"></div>

                                                {{-- DELETE --}}
                                                <form
                                                    method="POST"
                                                    action="{{ route('loan-products.destroy', $product) }}"
                                                    onsubmit="return confirm('Delete this loan product?')"
                                                >
                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="lp-product-menu-item danger"
                                                    >
                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                             viewBox="0 0 24 24"
                                                             fill="none"
                                                             stroke="currentColor"
                                                             stroke-width="1.8"
                                                             stroke-linecap="round"
                                                             stroke-linejoin="round">
                                                            <path d="M3 6h18"></path>
                                                            <path d="M8 6V4h8v2"></path>
                                                            <path d="m19 6-1 14H6L5 6"></path>
                                                            <path d="M10 11v5M14 11v5"></path>
                                                        </svg>
                                                        Delete product
                                                    </button>
                                                </form>
                                            @endcan

                                        </div>
                                    </template>

                                </div>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="14" class="px-5 py-14 text-center">

                                <div class="lp-empty-icon">
                                    <i data-lucide="layers" class="h-6 w-6"></i>
                                </div>

                                <h3 class="mt-4 text-sm font-extrabold text-slate-800 dark:text-slate-100">
                                    No loan products found
                                </h3>

                                <p class="lp-muted mt-1 text-xs">
                                    Create your first loan product to begin configuring lending.
                                </p>

                                @if(request()->hasAny(['search', 'status']))
                                    <a href="{{ route('loan-products.index') }}"
                                       class="lp-btn mt-4">
                                        Clear filters
                                    </a>
                                @endif

                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="border-t border-slate-200 px-4 py-4 dark:border-slate-700 sm:px-5">
            {{ $products->links() }}
        </div>

    </div>

</div>

@endsection
