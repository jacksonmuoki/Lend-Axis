
@extends('layouts.app')

@section('title', 'Record Manual Repayment')

@section('content')

<style>
    .manual-repayment {
        --mr-primary: #1e3a8a;
        --mr-primary-hover: #172f70;
        --mr-text: #243653;
        --mr-muted: #526987;
        --mr-border: #d6dfed;
        --mr-field-border: #cbd6e5;
        --mr-surface: #ffffff;
        --mr-soft: #f3f6fc;
        --mr-soft-hover: #eaf0fa;
        --mr-heading: #e4eaf6;
        --mr-input: #ffffff;
        --mr-success-bg: #edf8f0;
        --mr-success-text: #166534;
        --mr-success-border: #bbdfc5;
        --mr-warning-bg: #fff8e9;
        --mr-warning-text: #925b0b;
        --mr-warning-border: #f0d69c;
        --mr-danger-bg: #fff0f0;
        --mr-danger-text: #b42318;
        --mr-danger-border: #f2c5c5;
        --mr-info-bg: #edf4ff;
        --mr-info-text: #1e40af;
        --mr-info-border: #c6d8f5;

        width: calc(100% + 16px);
        margin: 0 0 0 -8px;
        color: var(--mr-text);
        font-family: Inter, ui-sans-serif, system-ui, sans-serif;
    }

    .dark .manual-repayment {
        --mr-text: #e2e8f0;
        --mr-muted: #94a3b8;
        --mr-border: #334155;
        --mr-field-border: #354761;
        --mr-surface: #111c31;
        --mr-soft: #17243a;
        --mr-soft-hover: #1c2d49;
        --mr-heading: #172b50;
        --mr-input: #101b2e;
        --mr-success-bg: #142d25;
        --mr-success-text: #86efac;
        --mr-success-border: #28533d;
        --mr-warning-bg: #302819;
        --mr-warning-text: #fcd34d;
        --mr-warning-border: #65502b;
        --mr-danger-bg: #321e25;
        --mr-danger-text: #fca5a5;
        --mr-danger-border: #71333d;
        --mr-info-bg: #172b4b;
        --mr-info-text: #bfdbfe;
        --mr-info-border: #304e78;
    }

    .manual-repayment *,
    .manual-repayment *::before,
    .manual-repayment *::after {
        box-sizing: border-box;
    }

    .manual-repayment .mr-card {
        min-width: 0;
        background: var(--mr-surface);
        border: 1px solid var(--mr-border);
        border-radius: 8px;
    }

    .manual-repayment .mr-card-padding {
        padding: 19px;
    }

    .manual-repayment .mr-page-title {
        color: var(--mr-text);
        font-size: 21px;
        font-weight: 800;
        letter-spacing: -.025em;
        line-height: 1.35;
    }

    .manual-repayment .mr-page-subtitle {
        margin-top: 4px;
        color: var(--mr-muted);
        font-size: 11px;
        line-height: 1.6;
    }

    .manual-repayment .mr-section-header {
        display: flex;
        align-items: center;
        gap: 11px;
        padding-bottom: 14px;
        margin-bottom: 17px;
        border-bottom: 1px solid var(--mr-border);
    }

    .manual-repayment .mr-section-icon {
        display: flex;
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--mr-border);
        border-radius: 7px;
        background: var(--mr-soft);
        color: var(--mr-primary);
    }

    .dark .manual-repayment .mr-section-icon {
        color: #93b4ff;
    }

    .manual-repayment .mr-section-title {
        color: var(--mr-text);
        font-size: 13px;
        font-weight: 800;
        line-height: 1.4;
    }

    .manual-repayment .mr-section-subtitle {
        margin-top: 3px;
        color: var(--mr-muted);
        font-size: 11px;
        line-height: 1.5;
    }

    .manual-repayment .mr-muted {
        color: var(--mr-muted);
    }

    .manual-repayment .mr-back-link {
        display: inline-flex;
        min-height: 37px;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 8px 12px;
        border: 1px solid var(--mr-border);
        border-radius: 6px;
        background: var(--mr-surface);
        color: var(--mr-text);
        font-size: 11px;
        font-weight: 700;
        transition: background .15s ease, border-color .15s ease;
    }

    .manual-repayment .mr-back-link:hover {
        border-color: var(--mr-primary);
        background: var(--mr-soft);
    }

    /* Inputs */

    .manual-repayment .mr-search-wrap {
        position: relative;
    }

    .manual-repayment .mr-search-icon {
        position: absolute;
        top: 50%;
        left: 13px;
        display: flex;
        align-items: center;
        color: var(--mr-muted);
        transform: translateY(-50%);
        pointer-events: none;
    }

    .manual-repayment .mr-input,
    .manual-repayment .mr-select,
    .manual-repayment .mr-textarea {
        display: block;
        width: 100%;
        min-width: 0;
        min-height: 40px;
        padding: 9px 11px;
        border: 1px solid var(--mr-field-border);
        border-radius: 6px;
        outline: none;
        background: var(--mr-input);
        color: var(--mr-text);
        font-family: inherit;
        font-size: 12px;
        transition: border-color .15s ease;
    }

    .manual-repayment .mr-search-input {
        min-height: 43px;
        padding-left: 40px;
        padding-right: 12px;
        font-size: 12px;
    }

    .manual-repayment .mr-input:focus,
    .manual-repayment .mr-select:focus,
    .manual-repayment .mr-textarea:focus {
        border-color: var(--mr-primary);
        box-shadow: none;
        outline: none;
    }

    .manual-repayment .mr-input::placeholder,
    .manual-repayment .mr-textarea::placeholder {
        color: var(--mr-muted);
        opacity: .8;
    }

    .manual-repayment .mr-field-label {
        display: block;
        margin-bottom: 7px;
        color: var(--mr-text);
        font-size: 11px;
        font-weight: 700;
    }

    .manual-repayment .mr-field-hint {
        margin-top: 6px;
        color: var(--mr-muted);
        font-size: 10px;
        line-height: 1.5;
    }

    /* =========================================
       CUSTOM DROPDOWN
       ORGANISATION FORM STYLE
    ========================================= */

    .manual-repayment .mr-custom-dropdown {
        position: relative;
        width: 100%;
        min-width: 0;
    }

    .manual-repayment .mr-custom-trigger {
        display: flex;
        width: 100%;
        min-height: 42px;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 10px 12px;
        border: 1px solid var(--mr-field-border);
        border-radius: 6px;
        background: var(--mr-input);
        color: var(--mr-text);
        text-align: left;
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: border-color .15s ease, background .15s ease;
    }

    .manual-repayment .mr-custom-trigger:hover {
        border-color: #94a3b8;
    }

    .manual-repayment .mr-custom-trigger:focus-visible {
        outline: none;
        border-color: var(--mr-primary);
    }

    .manual-repayment .mr-custom-trigger.is-open {
        border-color: var(--mr-primary);
    }

    .manual-repayment .mr-custom-trigger.is-placeholder {
        color: var(--mr-muted);
        font-weight: 500;
    }

    .manual-repayment .mr-custom-trigger-content {
        display: flex;
        min-width: 0;
        align-items: center;
        gap: 9px;
    }

    .manual-repayment .mr-custom-trigger-text {
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .manual-repayment .mr-custom-chevron {
        display: flex;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        color: var(--mr-muted);
        transition: transform .15s ease;
    }

    .manual-repayment .mr-custom-trigger.is-open .mr-custom-chevron {
        transform: rotate(180deg);
    }

    .manual-repayment .mr-custom-menu {
        position: absolute;
        top: calc(100% + 5px);
        left: 0;
        z-index: 1000;
        width: 100%;
        max-height: 240px;
        overflow-y: auto;
        padding: 5px;
        border: 1px solid var(--mr-border);
        border-radius: 7px;
        background: var(--mr-surface);
        box-shadow: 0 8px 20px rgba(15, 23, 42, .10);
        scrollbar-width: thin;
        scrollbar-color: var(--mr-border) transparent;
    }

    .dark .manual-repayment .mr-custom-menu {
        box-shadow: 0 8px 20px rgba(0, 0, 0, .25);
    }

    .manual-repayment .mr-custom-option {
        display: flex;
        width: 100%;
        min-height: 38px;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 9px 10px;
        border: 0;
        border-radius: 5px;
        background: transparent;
        color: var(--mr-text);
        text-align: left;
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: background .12s ease, color .12s ease;
    }

    .manual-repayment .mr-custom-option:hover {
        background: var(--mr-soft-hover);
    }

    .manual-repayment .mr-custom-option.is-selected {
        background: var(--mr-info-bg);
        color: var(--mr-info-text);
    }

    .manual-repayment .mr-custom-option:focus-visible {
        outline: 1px solid var(--mr-primary);
        outline-offset: -1px;
    }

    .manual-repayment .mr-custom-option-label {
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .manual-repayment .mr-custom-option-check {
        display: flex;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        color: var(--mr-primary);
    }

    .dark .manual-repayment .mr-custom-option-check {
        color: #93b4ff;
    }

    .manual-repayment .mr-custom-menu [x-cloak] {
        display: none !important;
    }

    .manual-repayment .mr-custom-dropdown [x-cloak] {
        display: none !important;
    }

    /* Customer search results */

    .manual-repayment .mr-customer-result {
        display: flex;
        width: 100%;
        min-width: 0;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 13px;
        border: 1px solid var(--mr-border);
        border-radius: 7px;
        background: var(--mr-surface);
        text-align: left;
        transition: background .15s ease, border-color .15s ease;
    }

    .manual-repayment .mr-customer-result:hover {
        border-color: var(--mr-primary);
        background: var(--mr-soft);
    }

    .manual-repayment .mr-customer-result.is-selected {
        border-color: var(--mr-primary);
        background: var(--mr-info-bg);
    }

    .manual-repayment .mr-customer-name {
        overflow: hidden;
        color: var(--mr-text);
        font-size: 12px;
        font-weight: 800;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .manual-repayment .mr-customer-meta {
        margin-top: 5px;
        color: var(--mr-muted);
        font-size: 10px;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .manual-repayment .mr-selected-customer {
        padding: 12px 14px;
        border: 1px solid var(--mr-info-border);
        border-radius: 7px;
        background: var(--mr-info-bg);
    }

    .manual-repayment .mr-selected-label {
        color: var(--mr-info-text);
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .06em;
        text-transform: uppercase;
    }

    .manual-repayment .mr-selected-name {
        margin-top: 5px;
        color: var(--mr-text);
        font-size: 13px;
        font-weight: 800;
    }

    /* Loan selection */

    .manual-repayment .mr-loan-card {
        width: 100%;
        min-width: 0;
        padding: 14px;
        border: 1px solid var(--mr-border);
        border-radius: 7px;
        background: var(--mr-surface);
        text-align: left;
        transition: background .15s ease, border-color .15s ease;
    }

    .manual-repayment .mr-loan-card:hover {
        border-color: var(--mr-primary);
        background: var(--mr-soft);
    }

    .manual-repayment .mr-loan-card.is-selected {
        border-color: var(--mr-primary);
        background: var(--mr-info-bg);
    }

    .manual-repayment .mr-loan-number {
        color: var(--mr-text);
        font-size: 12px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .manual-repayment .mr-active-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 8px;
        border: 1px solid var(--mr-success-border);
        border-radius: 5px;
        background: var(--mr-success-bg);
        color: var(--mr-success-text);
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
    }

    .manual-repayment .mr-loan-stat {
        min-width: 0;
        padding: 10px;
        border: 1px solid var(--mr-field-border);
        border-radius: 6px;
        background: var(--mr-soft);
    }

    .manual-repayment .mr-loan-stat-label {
        color: var(--mr-muted);
        font-size: 9px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .035em;
    }

    .manual-repayment .mr-loan-stat-value {
        margin-top: 5px;
        color: var(--mr-text);
        font-size: 12px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .manual-repayment .mr-loan-total {
        padding-top: 11px;
        margin-top: 11px;
        border-top: 1px solid var(--mr-border);
    }

    .manual-repayment .mr-loan-total-value {
        margin-top: 4px;
        color: var(--mr-primary);
        font-size: 19px;
        font-weight: 800;
        letter-spacing: -.02em;
    }

    .dark .manual-repayment .mr-loan-total-value {
        color: #93b4ff;
    }

    .manual-repayment .mr-selected-loan {
        border-color: var(--mr-primary);
        background: var(--mr-info-bg);
    }

    .manual-repayment .mr-amount-input {
        min-height: 47px;
        font-size: 19px;
        font-weight: 800;
    }

    .manual-repayment .mr-outstanding-note {
        margin-top: 8px;
        color: var(--mr-muted);
        font-size: 10px;
    }

    .manual-repayment .mr-overpayment {
        padding: 14px;
        border: 1px solid var(--mr-success-border);
        border-radius: 7px;
        background: var(--mr-success-bg);
    }

    .manual-repayment .mr-overpayment-title {
        color: var(--mr-success-text);
        font-size: 12px;
        font-weight: 800;
    }

    .manual-repayment .mr-overpayment-label {
        color: var(--mr-success-text);
        font-size: 10px;
    }

    .manual-repayment .mr-overpayment-value {
        margin-top: 4px;
        color: var(--mr-success-text);
        font-size: 17px;
        font-weight: 800;
    }

    /* Alerts */

    .manual-repayment .mr-alert {
        padding: 11px 12px;
        border: 1px solid;
        border-radius: 6px;
        font-size: 11px;
        line-height: 1.65;
    }

    .manual-repayment .mr-alert-info {
        color: var(--mr-info-text);
        background: var(--mr-info-bg);
        border-color: var(--mr-info-border);
    }

    .manual-repayment .mr-alert-warning {
        color: var(--mr-warning-text);
        background: var(--mr-warning-bg);
        border-color: var(--mr-warning-border);
    }

    .manual-repayment .mr-alert-danger {
        color: var(--mr-danger-text);
        background: var(--mr-danger-bg);
        border-color: var(--mr-danger-border);
    }

    .manual-repayment .mr-alert-success {
        color: var(--mr-success-text);
        background: var(--mr-success-bg);
        border-color: var(--mr-success-border);
    }

    /* Buttons */

    .manual-repayment .mr-button {
        display: inline-flex;
        min-height: 40px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 9px 15px;
        border: 1px solid transparent;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 800;
        transition: background .15s ease, border-color .15s ease;
        cursor: pointer;
    }

    .manual-repayment .mr-button-primary {
        background: var(--mr-primary);
        color: #ffffff;
    }

    .manual-repayment .mr-button-primary:hover {
        background: var(--mr-primary-hover);
    }

    .manual-repayment .mr-button-secondary {
        border-color: var(--mr-border);
        background: var(--mr-surface);
        color: var(--mr-text);
    }

    .manual-repayment .mr-button-secondary:hover {
        background: var(--mr-soft);
    }

    .manual-repayment .mr-button:disabled {
        cursor: not-allowed;
        opacity: .5;
    }

    /* Confirmation and validation */

    .manual-repayment .mr-confirmation {
        padding: 15px;
        border: 1px solid var(--mr-warning-border);
        border-radius: 7px;
        background: var(--mr-warning-bg);
    }

    .manual-repayment .mr-confirmation-title {
        color: var(--mr-warning-text);
        font-size: 12px;
        font-weight: 800;
    }

    .manual-repayment .mr-confirmation-text {
        margin-top: 5px;
        color: var(--mr-warning-text);
        font-size: 11px;
        line-height: 1.7;
    }

    .manual-repayment .mr-error-list {
        padding: 12px 14px;
        border: 1px solid var(--mr-danger-border);
        border-radius: 7px;
        background: var(--mr-danger-bg);
        color: var(--mr-danger-text);
        font-size: 11px;
    }

    .manual-repayment .mr-empty {
        padding: 15px;
        border: 1px dashed var(--mr-field-border);
        border-radius: 7px;
        background: var(--mr-soft);
        color: var(--mr-muted);
        font-size: 11px;
        line-height: 1.6;
    }

    .manual-repayment [x-cloak] {
        display: none !important;
    }

    @media (max-width: 640px) {
        .manual-repayment {
            width: calc(100% + 12px);
            margin-left: -6px;
        }

        .manual-repayment .mr-card-padding {
            padding: 14px;
        }

        .manual-repayment .mr-page-title {
            font-size: 19px;
        }

        .manual-repayment .mr-section-header {
            margin-bottom: 14px;
            padding-bottom: 12px;
        }

        .manual-repayment .mr-loan-card {
            padding: 11px;
        }

        .manual-repayment .mr-button {
            width: 100%;
        }

        .manual-repayment .mr-custom-menu {
            max-height: 210px;
        }
    }
</style>

<div
    x-data="manualRepaymentForm()"
    class="manual-repayment mx-auto max-w-7xl space-y-5"
>
    {{-- Validation errors --}}
    @if ($errors->any())
        <div class="mr-error-list">
            <p class="font-extrabold">Please correct the following:</p>
            <ul class="mt-2 list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Customer search --}}
    <section class="mr-card mr-card-padding">
        <div class="mr-section-header">
            <div class="mr-section-icon">
                <i data-lucide="user-round-search" class="h-4 w-4"></i>
            </div>

            <div>
                <h2 class="mr-section-title">1. Select customer</h2>
                <p class="mr-section-subtitle">
                    Search by customer number, name, national ID or phone number.
                </p>
            </div>
        </div>

        <div class="mr-search-wrap">
            <div class="mr-search-icon">
                <i data-lucide="search" class="h-4 w-4"></i>
            </div>

            <input
                type="text"
                x-model="search"
                @input.debounce.400ms="searchCustomers()"
                placeholder="Search customer..."
                class="mr-input mr-search-input"
            >
        </div>

        <div x-show="loading" x-cloak class="mt-4 mr-muted text-xs">
            <span class="inline-flex items-center gap-2">
                <i data-lucide="loader-circle" class="h-4 w-4 animate-spin"></i>
                Searching customers...
            </span>
        </div>

        <div
            x-show="search.length >= 2 && !loading && customers.length === 0"
            x-cloak
            class="mr-empty mt-4"
        >
            No customers found. Try another search term.
        </div>

        <div x-show="customers.length > 0" x-cloak class="mt-4 space-y-2">
            <template x-for="customer in customers" :key="customer.id">
                <button
                    type="button"
                    @click="selectCustomer(customer)"
                    class="mr-customer-result"
                    :class="selectedCustomer?.id === customer.id ? 'is-selected' : ''"
                >
                    <div class="min-w-0">
                        <p class="mr-customer-name" x-text="customer.name"></p>

                        <p class="mr-customer-meta">
                            <span x-text="customer.customer_number || 'No customer number'"></span>
                            <span class="mx-1">·</span>
                            <span x-text="customer.phone || 'No phone'"></span>
                        </p>

                        <p class="mr-customer-meta">
                            <span x-text="customer.loans.length + ' active loan(s)'"></span>
                        </p>
                    </div>

                    <i
                        data-lucide="check-circle-2"
                        class="h-5 w-5 shrink-0 text-blue-600"
                        x-show="selectedCustomer?.id === customer.id"
                    ></i>
                </button>
            </template>
        </div>

        <div
            x-show="selectedCustomer"
            x-cloak
            class="mr-selected-customer mt-4"
        >
            <p class="mr-selected-label">Selected customer</p>

            <p
                class="mr-selected-name"
                x-text="selectedCustomer?.name"
            ></p>

            <p class="mr-customer-meta">
                <span x-text="selectedCustomer?.customer_number"></span>
                <span class="mx-1">·</span>
                <span x-text="selectedCustomer?.phone"></span>
            </p>
        </div>
    </section>

    {{-- Loan selection --}}
    <section
        x-show="selectedCustomer"
        x-cloak
        class="mr-card mr-card-padding"
    >
        <div class="mr-section-header">
            <div class="mr-section-icon">
                <i data-lucide="landmark" class="h-4 w-4"></i>
            </div>

            <div>
                <h2 class="mr-section-title">2. Select loan</h2>
                <p class="mr-section-subtitle">
                    Choose the active loan receiving this payment.
                </p>
            </div>
        </div>

        <div
            x-show="selectedCustomer && selectedCustomer.loans.length === 0"
            class="mr-alert mr-alert-warning"
        >
            This customer has no active loan with an outstanding balance.
        </div>

        <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
            <template x-for="loan in selectedCustomer?.loans || []" :key="loan.id">
                <button
                    type="button"
                    @click="selectLoan(loan)"
                    class="mr-loan-card"
                    :class="selectedLoan?.id === loan.id ? 'is-selected' : ''"
                >
                    <div class="flex items-center justify-between gap-2">
                        <span
                            class="mr-loan-number"
                            x-text="loan.loan_number"
                        ></span>

                        <span class="mr-active-badge">
                            <span class="h-1.5 w-1.5 rounded-full bg-green-600"></span>
                            Active
                        </span>
                    </div>

                    <div class="mt-3 grid grid-cols-2 gap-2">
                        <div class="mr-loan-stat">
                            <p class="mr-loan-stat-label">Principal</p>
                            <p
                                class="mr-loan-stat-value"
                                x-text="money(loan.outstanding_principal)"
                            ></p>
                        </div>

                        <div class="mr-loan-stat">
                            <p class="mr-loan-stat-label">Interest</p>
                            <p
                                class="mr-loan-stat-value"
                                x-text="money(loan.outstanding_interest)"
                            ></p>
                        </div>
                    </div>

                    <div class="mr-loan-total">
                        <p class="mr-loan-stat-label">Outstanding balance</p>
                        <p
                            class="mr-loan-total-value"
                            x-text="money(loan.outstanding_balance)"
                        ></p>
                    </div>
                </button>
            </template>
        </div>
    </section>

    {{-- Payment form --}}
    <form
        x-show="selectedLoan"
        x-cloak
        method="POST"
        action="{{ route('manual-repayments.store') }}"
        @submit="if (!selectedLoan || !amount || Number(amount) <= 0 || !paymentMethod) $event.preventDefault()"
        class="space-y-5"
    >
        @csrf

        <input
            type="hidden"
            name="loan_id"
            :value="selectedLoan?.id || ''"
        >

        {{-- Hidden native value for server-side form submission --}}
        <input
            type="hidden"
            name="payment_method"
            :value="paymentMethod"
        >

        <section class="mr-card mr-card-padding">
            <div class="mr-section-header">
                <div class="mr-section-icon">
                    <i data-lucide="wallet" class="h-4 w-4"></i>
                </div>

                <div>
                    <h2 class="mr-section-title">3. Payment details</h2>
                    <p class="mr-section-subtitle">
                        Enter the amount and payment information.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                {{-- Amount --}}
                <div class="md:col-span-2">
                    <label class="mr-field-label">
                        Amount received (KES) <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="number"
                        name="amount"
                        step="0.01"
                        min="0.01"
                        x-model="amount"
                        required
                        placeholder="0.00"
                        class="mr-input mr-amount-input"
                    >

                    <p class="mr-outstanding-note">
                        Outstanding loan balance:
                        <strong
                            class="font-extrabold"
                            style="color:var(--mr-text)"
                            x-text="money(selectedLoan?.outstanding_balance)"
                        ></strong>
                    </p>
                </div>

                {{-- Allocation preview --}}
                <div
                    x-show="Number(amount) > Number(selectedLoan?.outstanding_balance || 0) && Number(amount) > 0"
                    x-cloak
                    class="mr-overpayment md:col-span-2"
                >
                    <div class="flex items-center gap-2">
                        <i data-lucide="wallet" class="h-5 w-5 shrink-0" style="color:var(--mr-success-text)"></i>

                        <h3 class="mr-overpayment-title">
                            Overpayment detected
                        </h3>
                    </div>

                    <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div>
                            <p class="mr-overpayment-label">
                                Allocated to loan
                            </p>

                            <p
                                class="mr-overpayment-value"
                                x-text="money(selectedLoan?.outstanding_balance)"
                            ></p>
                        </div>

                        <div>
                            <p class="mr-overpayment-label">
                                Excess to savings
                            </p>

                            <p
                                class="mr-overpayment-value"
                                x-text="money(excessAmount)"
                            ></p>
                        </div>
                    </div>

                    <p class="mt-3 text-[10px] leading-5" style="color:var(--mr-success-text)">
                        The excess amount will be deposited into the customer's active savings account when you post this payment.
                    </p>
                </div>

                {{-- Custom payment method dropdown --}}
                <div
                    class="mr-custom-dropdown"
                    @click.outside="paymentMethodOpen = false"
                    @keydown.escape.window="paymentMethodOpen = false"
                >
                    <label class="mr-field-label">
                        Payment method <span class="text-red-500">*</span>
                    </label>

                    <button
                        type="button"
                        class="mr-custom-trigger"
                        :class="{
                            'is-open': paymentMethodOpen,
                            'is-placeholder': !paymentMethod
                        }"
                        @click="paymentMethodOpen = !paymentMethodOpen"
                        :aria-expanded="paymentMethodOpen.toString()"
                        aria-haspopup="listbox"
                        aria-label="Select payment method"
                    >
                        <span class="mr-custom-trigger-content">
                            <span
                                class="mr-custom-trigger-text"
                                x-text="paymentMethodLabel || 'Select payment method'"
                            ></span>
                        </span>

                        <span class="mr-custom-chevron">
                            <i data-lucide="chevron-down" class="h-4 w-4"></i>
                        </span>
                    </button>

                    <div
                        x-show="paymentMethodOpen"
                        x-cloak
                        x-transition.opacity.duration.100ms
                        class="mr-custom-menu"
                        role="listbox"
                        aria-label="Payment methods"
                    >
                        <template x-for="option in paymentMethodOptions" :key="option.value">
                            <button
                                type="button"
                                role="option"
                                :aria-selected="paymentMethod === option.value"
                                class="mr-custom-option"
                                :class="paymentMethod === option.value ? 'is-selected' : ''"
                                @click="selectPaymentMethod(option)"
                            >
                                <span class="mr-custom-option-label" x-text="option.label"></span>

                                <span
                                    class="mr-custom-option-check"
                                    x-show="paymentMethod === option.value"
                                >
                                    <i data-lucide="check" class="h-4 w-4"></i>
                                </span>
                            </button>
                        </template>
                    </div>
                </div>

                {{-- Payment date --}}
                <div>
                    <label class="mr-field-label">
                        Payment date <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="datetime-local"
                        name="paid_at"
                        value="{{ now()->format('Y-m-d\TH:i') }}"
                        max="{{ now()->format('Y-m-d\TH:i') }}"
                        required
                        class="mr-input"
                    >
                </div>

                {{-- Reference --}}
                <div class="md:col-span-2">
                    <label class="mr-field-label">
                        Transaction reference
                    </label>

                    <input
                        type="text"
                        name="reference"
                        maxlength="150"
                        placeholder="M-Pesa receipt, bank reference or cash receipt reference"
                        class="mr-input"
                    >

                    <p class="mr-field-hint">
                        Optional for cash and bank payments. Required for M-Pesa overpayments.
                    </p>
                </div>

                {{-- Notes --}}
                <div class="md:col-span-2">
                    <label class="mr-field-label">
                        Notes
                    </label>

                    <textarea
                        name="notes"
                        rows="3"
                        maxlength="2000"
                        placeholder="Additional payment information..."
                        class="mr-textarea"
                    ></textarea>
                </div>
            </div>
        </section>

        {{-- Confirmation --}}
        <div class="mr-confirmation">
            <div class="flex gap-3">
                <i
                    data-lucide="alert-triangle"
                    class="mt-0.5 h-5 w-5 shrink-0"
                    style="color:var(--mr-warning-text)"
                ></i>

                <div>
                    <h3 class="mr-confirmation-title">
                        Immediate payment posting
                    </h3>

                    <p class="mr-confirmation-text">
                        The payment will be posted immediately. The loan portion will be allocated to outstanding instalments, while any excess will be deposited into the customer's active savings account.
                    </p>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
            <a
                href="{{ route('manual-repayments.index') }}"
                class="mr-button mr-button-secondary"
            >
                Cancel
            </a>

            <button
                type="submit"
                :disabled="!selectedLoan || !amount || Number(amount) <= 0 || !paymentMethod"
                class="mr-button mr-button-primary"
            >
                <i data-lucide="check-circle" class="h-4 w-4"></i>
                Post payment
            </button>
        </div>
    </form>
</div>

<script>
    function manualRepaymentForm() {
        return {
            search: '',
            customers: [],
            selectedCustomer: null,
            selectedLoan: null,
            amount: '',
            paymentMethod: '',
            paymentMethodOpen: false,

            paymentMethodOptions: [
                { value: 'cash', label: 'Cash' },
                { value: 'mpesa', label: 'M-Pesa' },
                { value: 'bank', label: 'Bank' }
            ],

            loading: false,

            get paymentMethodLabel() {
                const selected = this.paymentMethodOptions.find(
                    option => option.value === this.paymentMethod
                );

                return selected ? selected.label : '';
            },

            get excessAmount() {
                if (!this.selectedLoan) {
                    return 0;
                }

                return Math.max(
                    0,
                    Number(this.amount || 0) -
                    Number(this.selectedLoan.outstanding_balance || 0)
                );
            },

            selectPaymentMethod(option) {
                this.paymentMethod = option.value;
                this.paymentMethodOpen = false;
            },

            async searchCustomers() {
                this.selectedCustomer = null;
                this.selectedLoan = null;
                this.amount = '';
                this.paymentMethod = '';
                this.paymentMethodOpen = false;
                this.customers = [];

                if (this.search.trim().length < 2) {
                    return;
                }

                this.loading = true;

                try {
                    const url = new URL(
                        @js(route('manual-repayments.search-customers')),
                        window.location.origin
                    );

                    url.searchParams.set('search', this.search.trim());

                    const response = await fetch(url, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    if (!response.ok) {
                        throw new Error('Customer search failed.');
                    }

                    const data = await response.json();
                    this.customers = data.customers || [];

                } catch (error) {
                    console.error(error);
                    alert('Unable to search customers. Please try again.');
                } finally {
                    this.loading = false;
                }
            },

            selectCustomer(customer) {
                this.selectedCustomer = customer;
                this.selectedLoan = null;
                this.amount = '';
                this.paymentMethod = '';
                this.paymentMethodOpen = false;
            },

            selectLoan(loan) {
                this.selectedLoan = loan;
                this.amount = '';
                this.paymentMethodOpen = false;
            },

            money(value) {
                return 'KES ' + Number(value || 0).toLocaleString(
                    'en-KE',
                    {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    }
                );
            }
        };
    }
</script>
@endsection
