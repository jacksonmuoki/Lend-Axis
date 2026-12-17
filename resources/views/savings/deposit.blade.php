
@extends('layouts.app')

@section('title', 'Record Savings Deposit')

@section('content')

<style>
    .savings-deposit-page {
        --sd-primary: #1e3a8a;
        --sd-primary-hover: #172f70;
        --sd-text: #243653;
        --sd-muted: #526987;
        --sd-border: #d6dfed;
        --sd-header: #e4eaf6;
        --sd-surface: #f3f6fc;
        --sd-card: #ffffff;
        --sd-input-bg: #ffffff;
        --sd-input-text: #243653;
        --sd-menu-hover: #eef3fc;
        --sd-selected: #e8efff;
        --sd-check: #1e3a8a;
        color: var(--sd-text);
        width: 100%;
    }

    .dark .savings-deposit-page {
        --sd-primary: #93b4ff;
        --sd-primary-hover: #b2c9ff;
        --sd-text: #e2eaf6;
        --sd-muted: #a8b8d0;
        --sd-border: #34445e;
        --sd-header: #172b50;
        --sd-surface: #1b2940;
        --sd-card: #17243a;
        --sd-input-bg: #111d31;
        --sd-input-text: #e2eaf6;
        --sd-menu-hover: #26344b;
        --sd-selected: #293c5b;
        --sd-check: #a9c5ff;
    }

    .savings-deposit-page,
    .savings-deposit-page *,
    .savings-deposit-page *::before,
    .savings-deposit-page *::after {
        box-sizing: border-box;
    }

    /* CARDS */

    .savings-deposit-page .sd-card {
        min-width: 0;
        background: var(--sd-card);
        border: 1px solid var(--sd-border);
        border-radius: 8px;
    }

    .savings-deposit-page .sd-heading {
        color: var(--sd-text);
    }

    .savings-deposit-page .sd-muted {
        color: var(--sd-muted);
    }

    /* ACCOUNT SUMMARY */

    .savings-deposit-page .sd-balance-card {
        padding: 21px;
        color: #ffffff;
        background: linear-gradient(120deg, #172b50 0%, #1e3a8a 100%);
        border: 1px solid #294b86;
        border-radius: 8px;
    }

    .savings-deposit-page .sd-summary-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        align-items: center;
        column-gap: 25px;
        width: 100%;
        min-width: 0;
    }

    .savings-deposit-page .sd-balance-information {
        min-width: 0;
    }

    .savings-deposit-page .sd-balance-amount {
        margin-top: 10px;
        font-size: 35px;
        line-height: 1.2;
        font-weight: 850;
        letter-spacing: -.035em;
        overflow-wrap: anywhere;
    }

    .savings-deposit-page .sd-summary-detail {
        min-width: 0;
        text-align: right;
    }

    .savings-deposit-page .sd-summary-label {
        color: #dbeafe;
        font-size: 10px;
        font-weight: 750;
        line-height: 1.4;
        letter-spacing: .055em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .savings-deposit-page .sd-summary-value {
        margin-top: 7px;
        color: #ffffff;
        font-size: 13px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .savings-deposit-page .sd-status {
        display: inline-flex;
        min-height: 27px;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 5px 9px;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 6px;
        background: rgba(255,255,255,.1);
        color: #ffffff;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .savings-deposit-page .sd-status-dot {
        width: 7px;
        height: 7px;
        flex: 0 0 7px;
        border-radius: 50%;
        background: #86efac;
    }

    .savings-deposit-page .sd-status-dot-inactive {
        background: #fcd34d;
    }

    /* CUSTOMER DETAILS */

    .savings-deposit-page .sd-summary-details {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
        margin-top: 23px;
        padding-top: 15px;
        border-top: 1px solid rgba(255,255,255,.2);
    }

    .savings-deposit-page .sd-customer-detail {
        min-width: 0;
    }

    .savings-deposit-page .sd-customer-label {
        color: #dbeafe;
        font-size: 10px;
        font-weight: 750;
        line-height: 1.4;
        letter-spacing: .055em;
        text-transform: uppercase;
    }

    .savings-deposit-page .sd-customer-value {
        margin-top: 5px;
        color: #ffffff;
        font-size: 13px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    /* FORM HEADING */

    .savings-deposit-page .sd-deposit-heading {
        color: var(--sd-text);
        font-size: 15px;
        font-weight: 800;
    }

    /* LABELS */

    .savings-deposit-page .sd-label {
        display: block;
        margin-bottom: 7px;
        color: var(--sd-text);
        font-size: 12px;
        font-weight: 700;
    }

    /* INPUTS */

    .savings-deposit-page .sd-input {
        display: block;
        width: 100%;
        min-height: 42px;
        padding: 10px 12px;
        border: 1px solid var(--sd-border);
        border-radius: 8px;
        background: var(--sd-input-bg);
        color: var(--sd-input-text);
        font-family: inherit;
        font-size: 13px;
        line-height: 1.5;
        outline: none;
        box-shadow: none;
        transition: border-color .15s ease;
    }

    .savings-deposit-page .sd-input::placeholder {
        color: var(--sd-muted);
        opacity: .75;
    }

    .savings-deposit-page .sd-input:focus {
        border-color: var(--sd-primary) !important;
        border-bottom: 2px solid var(--sd-primary) !important;
        outline: none !important;
        box-shadow: none !important;
    }

    .savings-deposit-page textarea.sd-input {
        min-height: 100px;
        resize: vertical;
    }

    .savings-deposit-page .sd-input:disabled {
        cursor: not-allowed;
        opacity: .65;
    }

    /* CUSTOM LENDAXIS DROPDOWN */

    .savings-deposit-page .sd-select-wrap {
        position: relative;
        display: block;
        width: 100%;
        min-width: 0;
    }

    .savings-deposit-page .sd-native-select {
        position: absolute !important;
        width: 1px !important;
        height: 1px !important;
        min-height: 1px !important;
        padding: 0 !important;
        margin: -1px !important;
        overflow: hidden !important;
        clip: rect(0, 0, 0, 0) !important;
        white-space: nowrap !important;
        border: 0 !important;
        opacity: 0 !important;
        pointer-events: none !important;
    }

    .savings-deposit-page .sd-select-trigger {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        width: 100%;
        min-height: 42px;
        padding: 10px 12px;
        border: 1px solid var(--sd-border);
        border-bottom: 1px solid var(--sd-border);
        border-radius: 8px;
        background: var(--sd-input-bg);
        color: var(--sd-input-text);
        font-family: inherit;
        font-size: 13px;
        font-weight: 500;
        line-height: 1.5;
        text-align: left;
        cursor: pointer;
        outline: none;
        box-shadow: none;
        transition: border-color .15s ease;
    }

    .savings-deposit-page .sd-select-trigger:hover {
        border-color: var(--sd-primary);
    }

    .savings-deposit-page .sd-select-trigger:focus-visible,
    .savings-deposit-page .sd-select-trigger.is-open {
        border-color: var(--sd-primary);
        border-bottom: 2px solid var(--sd-primary);
        outline: none;
        box-shadow: none;
    }

    .savings-deposit-page .sd-select-trigger:disabled {
        opacity: .6;
        cursor: not-allowed;
    }

    .savings-deposit-page .sd-select-value {
        display: block;
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .savings-deposit-page .sd-select-placeholder {
        color: var(--sd-muted);
    }

    .savings-deposit-page .sd-select-chevron {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
        width: 16px;
        height: 16px;
        color: var(--sd-muted);
        transition: transform .15s ease;
    }

    .savings-deposit-page .sd-select-trigger.is-open .sd-select-chevron {
        transform: rotate(180deg);
    }

    .savings-deposit-page .sd-select-menu {
        position: absolute;
        top: calc(100% + 4px);
        left: 0;
        right: 0;
        z-index: 9999;
        display: none;
        width: 100%;
        max-height: 260px;
        overflow-y: auto;
        overscroll-behavior: contain;
        padding: 5px;
        border: 1px solid var(--sd-border);
        border-radius: 8px;
        background: var(--sd-card);
        color: var(--sd-text);
    }

    .savings-deposit-page .sd-select-menu.is-open {
        display: block;
    }

    .savings-deposit-page .sd-select-option {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        width: 100%;
        min-height: 36px;
        padding: 8px 10px;
        border: 0;
        border-radius: 5px;
        background: transparent;
        color: var(--sd-text);
        font-family: inherit;
        font-size: 12px;
        font-weight: 500;
        text-align: left;
        cursor: pointer;
    }

    .savings-deposit-page .sd-select-option:hover,
    .savings-deposit-page .sd-select-option:focus-visible {
        background: var(--sd-menu-hover);
        outline: none;
    }

    .savings-deposit-page .sd-select-option.is-selected {
        background: var(--sd-selected);
        color: var(--sd-primary);
    }

    .savings-deposit-page .sd-select-option:disabled {
        opacity: .45;
        cursor: not-allowed;
    }

    .savings-deposit-page .sd-select-option-label {
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .savings-deposit-page .sd-select-check {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
        width: 16px;
        height: 16px;
        color: var(--sd-check);
        opacity: 0;
    }

    .savings-deposit-page .sd-select-option.is-selected .sd-select-check {
        opacity: 1;
    }

    /* BUTTONS */

    .savings-deposit-page .sd-primary-button,
    .savings-deposit-page .sd-secondary-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
        transition: background .15s ease, border-color .15s ease, color .15s ease;
    }

    .savings-deposit-page .sd-primary-button {
        border: 1px solid #1e3a8a;
        background: #1e3a8a;
        color: #ffffff;
    }

    .savings-deposit-page .sd-primary-button:hover {
        border-color: #172f70;
        background: #172f70;
    }

    .savings-deposit-page .sd-secondary-button {
        border: 1px solid #dc2626;
        background: transparent;
        color: #dc2626;
    }

    .savings-deposit-page .sd-secondary-button:hover {
        border-color: #b91c1c;
        background: #dc2626;
        color: #ffffff;
    }

    .dark .savings-deposit-page .sd-secondary-button {
        border-color: #f87171;
        color: #fca5a5;
    }

    .dark .savings-deposit-page .sd-secondary-button:hover {
        border-color: #dc2626;
        background: #dc2626;
        color: #ffffff;
    }

    /* ALERTS */

    .savings-deposit-page .sd-error {
        border: 1px solid #fecaca;
        border-radius: 8px;
        background: #fef2f2;
        color: #991b1b;
    }

    .dark .savings-deposit-page .sd-error {
        border-color: #7f1d1d;
        background: rgba(127, 29, 29, .2);
        color: #fca5a5;
    }

    .savings-deposit-page .sd-warning {
        border: 1px solid #fcd34d;
        border-radius: 8px;
        background: #fffbeb;
        color: #92400e;
    }

    .dark .savings-deposit-page .sd-warning {
        border-color: #854d0e;
        background: rgba(120, 53, 15, .2);
        color: #fcd34d;
    }

    /* ACTIONS */

    .savings-deposit-page .sd-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .savings-deposit-page .sd-actions .sd-secondary-button {
        margin-right: auto;
    }

    .savings-deposit-page .sd-actions .sd-primary-button {
        margin-left: auto;
    }

    /* RESPONSIVE */

    @media (max-width: 768px) {
        .savings-deposit-page .sd-balance-card {
            padding: 17px;
        }

        .savings-deposit-page .sd-summary-layout {
            column-gap: 13px;
        }

        .savings-deposit-page .sd-balance-amount {
            font-size: 28px;
        }

        .savings-deposit-page .sd-summary-label {
            font-size: 9px;
        }

        .savings-deposit-page .sd-summary-value {
            font-size: 12px;
        }

        .savings-deposit-page .sd-status {
            min-height: 25px;
            padding: 4px 7px;
            font-size: 9px;
        }
    }

    @media (max-width: 480px) {
        .savings-deposit-page .sd-balance-card {
            padding: 13px 11px;
        }

        .savings-deposit-page .sd-summary-layout {
            grid-template-columns: minmax(0, 1fr) auto;
            column-gap: 8px;
        }

        .savings-deposit-page .sd-balance-amount {
            font-size: clamp(17px, 5vw, 23px);
            letter-spacing: -.045em;
        }

        .savings-deposit-page .sd-balance-information > div {
            font-size: 9px;
            line-height: 1.35;
        }

        .savings-deposit-page .sd-summary-label {
            font-size: 8px;
            letter-spacing: 0;
        }

        .savings-deposit-page .sd-summary-value {
            margin-top: 5px;
            font-size: 10px;
        }

        .savings-deposit-page .sd-status {
            min-height: 23px;
            gap: 4px;
            padding: 3px 5px;
            font-size: 8px;
        }

        .savings-deposit-page .sd-status-dot {
            width: 6px;
            height: 6px;
            flex-basis: 6px;
        }

        .savings-deposit-page .sd-summary-details {
            gap: 12px;
            margin-top: 17px;
        }

        .savings-deposit-page .sd-customer-value {
            font-size: 12px;
        }

        .savings-deposit-page .sd-actions {
            gap: 8px;
        }

        .savings-deposit-page .sd-actions .sd-primary-button,
        .savings-deposit-page .sd-actions .sd-secondary-button {
            min-height: 40px;
            padding: 9px 12px;
            font-size: 11px;
        }
    }

    @media (max-width: 350px) {
        .savings-deposit-page .sd-balance-card {
            padding: 11px 8px;
        }

        .savings-deposit-page .sd-summary-layout {
            column-gap: 5px;
        }

        .savings-deposit-page .sd-balance-amount {
            font-size: 16px;
        }

        .savings-deposit-page .sd-summary-label {
            font-size: 7px;
        }

        .savings-deposit-page .sd-summary-value {
            font-size: 9px;
        }

        .savings-deposit-page .sd-status {
            gap: 3px;
            padding: 3px 4px;
            font-size: 7px;
        }

        .savings-deposit-page .sd-actions {
            gap: 6px;
        }

        .savings-deposit-page .sd-actions .sd-primary-button,
        .savings-deposit-page .sd-actions .sd-secondary-button {
            padding: 8px 9px;
            font-size: 10px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .savings-deposit-page .sd-input,
        .savings-deposit-page .sd-select-trigger,
        .savings-deposit-page .sd-select-chevron {
            transition: none;
        }
    }
</style>

<div class="savings-deposit-page">

    <div class="mx-auto max-w-5xl space-y-3">

        {{-- VALIDATION ERRORS --}}
        @if($errors->any())
            <div class="sd-error p-4 text-sm">
                <div class="flex items-center gap-2 font-bold">
                    <i data-lucide="alert-circle" class="h-4 w-4"></i>
                    Please correct the following errors:
                </div>

                <ul class="mt-2 list-inside list-disc space-y-1 text-xs">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ACCOUNT SUMMARY --}}
        <div class="sd-balance-card">

            <div class="sd-summary-layout">

                <div class="sd-balance-information">
                    <div class="flex items-center gap-2 text-xs font-semibold text-blue-100">
                        <i data-lucide="wallet" class="h-4 w-4 shrink-0"></i>
                        <span>Current Available Balance</span>
                    </div>

                    <h2 class="sd-balance-amount tabular-nums">
                        KES {{ number_format((float) $savings->balance, 2) }}
                    </h2>
                </div>

                <div class="sd-summary-detail">
                    <p class="sd-summary-label">
                        Account Status
                    </p>

                    <div class="mt-2">
                        <span class="sd-status">
                            <span class="sd-status-dot {{ $savings->status === 'active' ? '' : 'sd-status-dot-inactive' }}"></span>
                            {{ ucfirst($savings->status) }}
                        </span>
                    </div>
                </div>

            </div>

            {{-- CUSTOMER AND ACCOUNT DETAILS --}}
            <div class="sd-summary-details">

                <div class="sd-customer-detail">
                    <p class="sd-customer-label">
                        Customer
                    </p>

                    <p class="sd-customer-value">
                        {{ $savings->customer?->first_name }}
                        {{ $savings->customer?->last_name }}
                    </p>
                </div>

                <div class="sd-customer-detail">
                    <p class="sd-customer-label">
                        Savings Account Number
                    </p>

                    <p class="sd-customer-value">
                        {{ $savings->account_number }}
                    </p>
                </div>

            </div>

        </div>

        {{-- DEPOSIT FORM --}}
        <form method="POST"
              action="{{ route('savings.deposit.store', $savings) }}"
              class="sd-card">

            @csrf

            {{-- FORM HEADING --}}
            <div class="border-b px-5 py-4 sm:px-6"
                 style="border-color: var(--sd-border); background: var(--sd-surface);">

                <div class="flex items-center gap-3">

                    <div class="rounded-md p-2"
                         style="background: var(--sd-header); color: var(--sd-primary);">
                        <i data-lucide="banknote" class="h-5 w-5"></i>
                    </div>

                    <div>
                        <h2 class="sd-deposit-heading">
                            Deposit Information
                        </h2>

                        <p class="mt-0.5 text-[11px] sd-muted">
                            Enter the details of the savings deposit.
                        </p>
                    </div>

                </div>

            </div>

            {{-- FORM FIELDS --}}
            <div class="space-y-5 p-5 sm:p-6">

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                    {{-- DEPOSIT AMOUNT --}}
                    <div>
                        <label for="amount" class="sd-label">
                            Deposit Amount (KES) <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="number"
                            id="amount"
                            name="amount"
                            min="0.01"
                            step="0.01"
                            value="{{ old('amount') }}"
                            required
                            placeholder="Enter deposit amount"
                            class="sd-input"
                        >
                    </div>

                    {{-- PAYMENT METHOD --}}
                    <div>
                        <label for="payment_method" class="sd-label">
                            Payment Method <span class="text-red-500">*</span>
                        </label>

                        <select
                            id="payment_method"
                            name="payment_method"
                            required
                            class="sd-input"
                        >
                            <option value="">Select payment method</option>

                            <option value="cash" @selected(old('payment_method') === 'cash')>
                                Cash
                            </option>

                            <option value="mpesa" @selected(old('payment_method') === 'mpesa')>
                                M-Pesa
                            </option>

                            <option value="bank" @selected(old('payment_method') === 'bank')>
                                Bank Deposit
                            </option>
                        </select>
                    </div>

                    {{-- TRANSACTION REFERENCE --}}
                    <div class="md:col-span-2">
                        <label for="reference" class="sd-label">
                            Transaction Reference
                        </label>

                        <input
                            type="text"
                            id="reference"
                            name="reference"
                            value="{{ old('reference') }}"
                            maxlength="100"
                            placeholder="Enter M-Pesa code or bank reference"
                            class="sd-input"
                        >

                        <p class="mt-1.5 text-[11px] sd-muted">
                            Required for M-Pesa deposits.
                        </p>
                    </div>

                    {{-- NOTES --}}
                    <div class="md:col-span-2">
                        <label for="notes" class="sd-label">
                            Notes
                        </label>

                        <textarea
                            id="notes"
                            name="notes"
                            rows="3"
                            maxlength="1000"
                            placeholder="Enter an optional deposit description..."
                            class="sd-input"
                        >{{ old('notes') }}</textarea>
                    </div>

                </div>

            </div>

            {{-- FORM ACTIONS --}}
            <div class="sd-actions border-t px-5 py-4 sm:px-6"
                 style="border-color: var(--sd-border); background: var(--sd-surface);">

                <a href="{{ route('savings.show', $savings) }}"
                   class="sd-secondary-button">
                    <i data-lucide="arrow-left" class="h-4 w-4"></i>
                    Cancel
                </a>

                <button type="submit"
                        onclick="return confirm('Confirm that you have received this deposit and want to record it?')"
                        class="sd-primary-button">
                    <i data-lucide="check-circle" class="h-4 w-4"></i>
                    Confirm Deposit
                </button>

            </div>

        </form>

        {{-- IMPORTANT NOTICE --}}
        <div class="sd-warning flex items-start gap-3 p-4 text-xs leading-relaxed">

            <i data-lucide="alert-triangle" class="mt-0.5 h-4 w-4 shrink-0"></i>

            <div>
                <p class="font-extrabold">
                    Important Notice
                </p>

                <p class="mt-1">
                    Only record a deposit after the money has actually been received.
                    An M-Pesa reference entered manually is not proof of settlement.
                </p>
            </div>

        </div>

    </div>

</div>

<script>
    (() => {
        const initSavingsDropdowns = () => {
            document.querySelectorAll('.savings-deposit-page select.sd-input').forEach(select => {
                if (select.dataset.customized === 'true') return;

                select.dataset.customized = 'true';

                const wrapper = document.createElement('div');
                wrapper.className = 'sd-select-wrap';

                const trigger = document.createElement('button');
                trigger.type = 'button';
                trigger.className = 'sd-select-trigger';
                trigger.setAttribute('aria-haspopup', 'listbox');
                trigger.setAttribute('aria-expanded', 'false');

                const valueDisplay = document.createElement('span');
                valueDisplay.className = 'sd-select-value';

                const chevron = document.createElement('span');
                chevron.className = 'sd-select-chevron';
                chevron.setAttribute('aria-hidden', 'true');
                chevron.innerHTML = `
                    <svg viewBox="0 0 20 20"
                         width="16"
                         height="16"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="m5 7.5 5 5 5-5"></path>
                    </svg>
                `;

                trigger.append(valueDisplay, chevron);

                const menu = document.createElement('div');
                menu.className = 'sd-select-menu';
                menu.setAttribute('role', 'listbox');

                Array.from(select.options).forEach(option => {
                    const item = document.createElement('button');
                    item.type = 'button';
                    item.className = 'sd-select-option';
                    item.setAttribute('role', 'option');
                    item.dataset.value = option.value;
                    item.disabled = option.disabled;

                    const label = document.createElement('span');
                    label.className = 'sd-select-option-label';
                    label.textContent = option.textContent.trim();

                    const check = document.createElement('span');
                    check.className = 'sd-select-check';
                    check.setAttribute('aria-hidden', 'true');
                    check.innerHTML = `
                        <svg viewBox="0 0 20 20"
                             width="16"
                             height="16"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="m4 10 4 4 8-8"></path>
                        </svg>
                    `;

                    item.append(label, check);

                    item.addEventListener('click', () => {
                        if (option.disabled) return;

                        select.value = option.value;

                        select.dispatchEvent(new Event('change', {
                            bubbles: true
                        }));

                        updateDropdown();
                        closeDropdown();
                        trigger.focus();
                    });

                    menu.appendChild(item);
                });

                select.parentNode.insertBefore(wrapper, select);
                wrapper.append(trigger, menu, select);

                select.classList.add('sd-native-select');
                select.setAttribute('tabindex', '-1');
                select.setAttribute('aria-hidden', 'true');

                const updateDropdown = () => {
                    const selectedOption = select.options[select.selectedIndex];

                    valueDisplay.textContent = selectedOption
                        ? selectedOption.textContent.trim()
                        : 'Select payment method';

                    valueDisplay.classList.toggle(
                        'sd-select-placeholder',
                        !select.value
                    );

                    menu.querySelectorAll('.sd-select-option').forEach(item => {
                        const selected = item.dataset.value === select.value;

                        item.classList.toggle('is-selected', selected);
                        item.setAttribute('aria-selected', selected ? 'true' : 'false');
                    });

                    trigger.disabled = select.disabled;
                };

                const openDropdown = () => {
                    document.querySelectorAll('.savings-deposit-page .sd-select-menu.is-open')
                        .forEach(openMenu => {
                            if (openMenu !== menu) {
                                openMenu.classList.remove('is-open');

                                const otherTrigger = openMenu.previousElementSibling;

                                if (otherTrigger) {
                                    otherTrigger.classList.remove('is-open');
                                    otherTrigger.setAttribute('aria-expanded', 'false');
                                }
                            }
                        });

                    menu.classList.add('is-open');
                    trigger.classList.add('is-open');
                    trigger.setAttribute('aria-expanded', 'true');
                };

                const closeDropdown = () => {
                    menu.classList.remove('is-open');
                    trigger.classList.remove('is-open');
                    trigger.setAttribute('aria-expanded', 'false');
                };

                trigger.addEventListener('click', () => {
                    menu.classList.contains('is-open')
                        ? closeDropdown()
                        : openDropdown();
                });

                trigger.addEventListener('keydown', event => {
                    if (event.key === 'Escape') {
                        closeDropdown();
                    }

                    if (event.key === 'ArrowDown') {
                        event.preventDefault();
                        openDropdown();

                        menu.querySelector('.sd-select-option:not(:disabled)')?.focus();
                    }
                });

                menu.addEventListener('keydown', event => {
                    const items = Array.from(
                        menu.querySelectorAll('.sd-select-option:not(:disabled)')
                    );

                    const index = items.indexOf(document.activeElement);

                    if (event.key === 'Escape') {
                        event.preventDefault();
                        closeDropdown();
                        trigger.focus();
                    }

                    if (event.key === 'ArrowDown') {
                        event.preventDefault();
                        items[Math.min(index + 1, items.length - 1)]?.focus();
                    }

                    if (event.key === 'ArrowUp') {
                        event.preventDefault();
                        items[Math.max(index - 1, 0)]?.focus();
                    }

                    if (event.key === 'Home') {
                        event.preventDefault();
                        items[0]?.focus();
                    }

                    if (event.key === 'End') {
                        event.preventDefault();
                        items[items.length - 1]?.focus();
                    }
                });

                select.addEventListener('change', updateDropdown);

                document.addEventListener('click', event => {
                    if (!wrapper.contains(event.target)) {
                        closeDropdown();
                    }
                });

                updateDropdown();
            });
        };

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initSavingsDropdowns);
        } else {
            initSavingsDropdowns();
        }
    })();
</script>

@endsection
