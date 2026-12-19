
@extends('layouts.app')

@section('title', isset($mode) && $mode === 'edit' ? 'Edit Loan Product' : 'Create Loan Product')

@section('content')

@php
    $editing = $mode === 'edit';

    $action = $editing
        ? route('loan-products.update', $product)
        : route('loan-products.store');

    $lpSuccessMessage = session('success') ?: session('status');
    $lpErrorMessage = session('error') ?: session('danger');
    $lpValidationErrors = $errors->all();

    $lpShowErrorModal = !empty($lpErrorMessage) || count($lpValidationErrors) > 0;
    $lpShowSuccessModal = !$lpShowErrorModal && !empty($lpSuccessMessage);

    $lpModalMessage = $lpErrorMessage
        ?: ($lpShowErrorModal
            ? 'Please review the validation errors below and try again.'
            : $lpSuccessMessage);
@endphp

<style>
    .lp-form-page {
        --lp-primary: #1e3a8a;
        --lp-primary-hover: #172f70;
        --lp-text: #243653;
        --lp-muted: #526987;
        --lp-line: #d6dfed;
        --lp-card: var(--card, #ffffff);
        --lp-surface: #f3f6fc;
        --lp-header: #e4eaf6;
        --lp-input-bg: #ffffff;
        --lp-input-text: #243653;
        --lp-focus: #1e3a8a;
        --lp-menu-hover: #eef3fc;
        --lp-selected: #e8efff;
        color: var(--lp-text);
    }

    .dark .lp-form-page {
        --lp-primary: #93b4ff;
        --lp-primary-hover: #b2c9ff;
        --lp-text: #e2eaf6;
        --lp-muted: #a8b8d0;
        --lp-line: #34445e;
        --lp-card: #17243a;
        --lp-surface: #1b2940;
        --lp-header: #172b50;
        --lp-input-bg: #111d31;
        --lp-input-text: #e2eaf6;
        --lp-focus: #93b4ff;
        --lp-menu-hover: #26344b;
        --lp-selected: #293c5b;
    }

    .lp-form-page .lp-card {
        background: var(--lp-card);
        border: 1px solid var(--lp-line);
        border-radius: 8px;
        box-shadow: none !important;
        min-width: 0;
    }

    .lp-form-page .lp-section-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-bottom: 15px;
        border-bottom: 1px solid var(--lp-line);
    }

    .lp-form-page .lp-section-icon {
        display: flex;
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: var(--lp-header);
        color: var(--lp-primary);
    }

    .lp-form-page .lp-section-title {
        color: var(--lp-primary);
        font-size: 15px;
        font-weight: 800;
        letter-spacing: -0.01em;
    }

    .lp-form-page .lp-section-description {
        margin-top: 3px;
        color: var(--lp-muted);
        font-size: 12px;
        line-height: 1.5;
    }

    .lp-form-page .lp-label {
        display: block;
        margin-bottom: 7px;
        color: var(--lp-text);
        font-size: 12px;
        font-weight: 700;
    }

    .lp-form-page .lp-required {
        color: #dc2626;
    }

    .lp-form-page .lp-input {
        display: block;
        width: 100%;
        min-height: 42px;
        padding: 10px 12px;
        border: 1px solid var(--lp-line);
        border-radius: 8px;
        outline: none;
        background: var(--lp-input-bg);
        color: var(--lp-input-text);
        font-family: inherit;
        font-size: 13px;
        line-height: 1.5;
        transition: border-color .15s ease;
    }

    .lp-form-page textarea.lp-input {
        min-height: 100px;
        resize: vertical;
    }

    .lp-form-page select.lp-input {
        cursor: pointer;
        padding-right: 34px;
    }

    .lp-form-page .lp-input::placeholder {
        color: #94a3b8;
        opacity: 1;
    }

    .lp-form-page .lp-input:focus {
        border-color: var(--lp-focus) !important;
        outline: none !important;
        box-shadow: none !important;
    }

    .lp-form-page textarea.lp-input:focus {
        border-color: var(--lp-focus) !important;
        outline: none !important;
        box-shadow: none !important;
    }

    .lp-form-page .lp-input:disabled {
        cursor: not-allowed;
        opacity: .65;
    }

    .lp-form-page select.lp-input option {
        background: var(--lp-input-bg);
        color: var(--lp-input-text);
    }

    .lp-form-page .lp-field-hint {
        margin-top: 5px;
        color: var(--lp-muted);
        font-size: 11px;
        line-height: 1.5;
    }

    /* CUSTOM DROPDOWNS */

    .lp-form-page .lp-select-wrap {
        position: relative;
        display: block;
        width: 100%;
        min-width: 0;
    }

    .lp-form-page .lp-native-select {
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

    .lp-form-page .lp-select-trigger {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        box-sizing: border-box;
        width: 100%;
        min-height: 42px;
        padding: 10px 12px;
        border: 1px solid var(--lp-line);
        border-bottom: 1px solid var(--lp-line);
        border-radius: 8px;
        outline: none;
        background: var(--lp-input-bg);
        color: var(--lp-input-text);
        font-family: inherit;
        font-size: 13px;
        font-weight: 500;
        line-height: 1.5;
        text-align: left;
        cursor: pointer;
        transition: border-color .15s ease;
    }

    .lp-form-page .lp-select-trigger:hover {
        border-color: var(--lp-primary);
    }

    .lp-form-page .lp-select-trigger:focus-visible,
    .lp-form-page .lp-select-trigger.is-open {
        border-color: var(--lp-focus) !important;
        border-bottom: 2px solid var(--lp-focus) !important;
        outline: none !important;
        box-shadow: none !important;
    }

    .lp-form-page .lp-select-trigger:disabled {
        cursor: not-allowed;
        opacity: .65;
    }

    .lp-form-page .lp-select-value {
        display: block;
        min-width: 0;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
    }

    .lp-form-page .lp-select-placeholder {
        color: var(--lp-muted);
    }

    .lp-form-page .lp-select-chevron {
        display: inline-flex;
        flex: 0 0 auto;
        align-items: center;
        justify-content: center;
        width: 16px;
        height: 16px;
        color: var(--lp-muted);
        transition: transform .15s ease;
    }

    .lp-form-page .lp-select-trigger.is-open .lp-select-chevron {
        transform: rotate(180deg);
    }

    .lp-form-page .lp-select-menu {
        position: absolute;
        top: calc(100% + 4px);
        left: 0;
        right: 0;
        z-index: 9999;
        display: none;
        box-sizing: border-box;
        width: 100%;
        max-height: 260px;
        overflow-y: auto;
        overscroll-behavior: contain;
        padding: 5px;
        border: 1px solid var(--lp-line);
        border-radius: 8px;
        background: var(--lp-input-bg);
        color: var(--lp-input-text);
    }

    .lp-form-page .lp-select-menu.is-open {
        display: block;
    }

    .lp-form-page .lp-select-option {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        width: 100%;
        min-height: 36px;
        box-sizing: border-box;
        padding: 8px 10px;
        border: 0;
        border-radius: 5px;
        background: transparent;
        color: var(--lp-input-text);
        font-family: inherit;
        font-size: 13px;
        font-weight: 500;
        text-align: left;
        cursor: pointer;
    }

    .lp-form-page .lp-select-option:hover,
    .lp-form-page .lp-select-option:focus-visible {
        background: var(--lp-menu-hover);
        outline: none;
    }

    .lp-form-page .lp-select-option.is-selected {
        background: var(--lp-selected);
        color: var(--lp-primary);
    }

    .lp-form-page .lp-select-option:disabled {
        opacity: .45;
        cursor: not-allowed;
    }

    .lp-form-page .lp-select-option-label {
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .lp-form-page .lp-select-check {
        display: inline-flex;
        flex: 0 0 auto;
        align-items: center;
        justify-content: center;
        width: 16px;
        height: 16px;
        color: var(--lp-primary);
        opacity: 0;
    }

    .lp-form-page .lp-select-option.is-selected .lp-select-check {
        opacity: 1;
    }

    .lp-form-page .lp-select-wrap.lp-invalid .lp-select-trigger {
        border-color: #dc2626 !important;
    }

    .lp-form-page .lp-back-link {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: var(--lp-primary);
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: color .15s ease;
    }

    .lp-form-page .lp-back-link:hover {
        color: var(--lp-primary-hover);
    }

    .lp-form-page .lp-error-box {
        padding: 14px 16px;
        border: 1px solid #fecaca;
        border-radius: 8px;
        background: #fef2f2;
        color: #b91c1c;
        font-size: 13px;
    }

    .dark .lp-form-page .lp-error-box {
        border-color: #7f3030;
        background: #3a2027;
        color: #fecaca;
    }

    .lp-form-page .lp-checkbox {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
        accent-color: #1e3a8a;
        cursor: pointer;
    }

    .dark .lp-form-page .lp-checkbox {
        accent-color: #93b4ff;
    }

    .lp-form-page .lp-checkbox:focus {
        outline: 2px solid var(--lp-primary);
        outline-offset: 2px;
        box-shadow: none;
    }

    .lp-form-page .lp-checkbox-label {
        color: var(--lp-text);
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }

    .lp-form-page .lp-checkbox-description {
        display: block;
        margin-top: 3px;
        color: var(--lp-muted);
        font-size: 11px;
        font-weight: 400;
        line-height: 1.5;
    }

    .lp-form-page .lp-checkbox-panel {
        display: flex;
        min-height: 72px;
        align-items: center;
        gap: 12px;
        padding: 13px 14px;
        border: 1px solid var(--lp-line);
        border-radius: 8px;
        background: var(--lp-surface);
    }

    .lp-form-page .lp-cancel-btn {
        display: inline-flex;
        min-height: 42px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 20px;
        border: 1px solid var(--lp-line);
        border-radius: 8px;
        background: var(--lp-card);
        color: var(--lp-text);
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: background .15s ease, border-color .15s ease;
    }

    .lp-form-page .lp-cancel-btn:hover {
        background: var(--lp-surface);
    }

    .lp-form-page .lp-submit-btn {
        display: inline-flex;
        min-height: 42px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 22px;
        border: 1px solid #1e3a8a;
        border-radius: 8px;
        background: #1e3a8a;
        color: #ffffff;
        font-size: 13px;
        font-weight: 800;
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease;
    }

    .lp-form-page .lp-submit-btn:hover {
        border-color: #172f70;
        background: #172f70;
    }

    .lp-form-page .lp-submit-btn:focus-visible,
    .lp-form-page .lp-cancel-btn:focus-visible {
        outline: 2px solid var(--lp-primary);
        outline-offset: 2px;
    }

    /* SUCCESS / ERROR MODAL */

    .lp-feedback-overlay {
        position: fixed;
        inset: 0;
        z-index: 100000;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(15, 23, 42, .58);
        backdrop-filter: blur(3px);
        -webkit-backdrop-filter: blur(3px);
    }

    .lp-feedback-modal {
        position: relative;
        width: 100%;
        max-width: 440px;
        padding: 30px;
        border: 1px solid #dbe3ef;
        border-radius: 12px;
        background: #ffffff;
        color: #243653;
        text-align: center;
        animation: lp-modal-appear .18s ease-out;
    }

    .dark .lp-feedback-modal {
        border-color: #34445e;
        background: #17243a;
        color: #e2eaf6;
    }

    .lp-feedback-icon {
        display: flex;
        width: 58px;
        height: 58px;
        align-items: center;
        justify-content: center;
        margin: 0 auto 18px;
        border-radius: 50%;
    }

    .lp-feedback-icon svg {
        width: 30px;
        height: 30px;
    }

    .lp-feedback-icon.success {
        background: #dcfce7;
        color: #15803d;
    }

    .lp-feedback-icon.error {
        background: #fee2e2;
        color: #b91c1c;
    }

    .dark .lp-feedback-icon.success {
        background: #183c2a;
        color: #4ade80;
    }

    .dark .lp-feedback-icon.error {
        background: #45242b;
        color: #f87171;
    }

    .lp-feedback-title {
        margin: 0;
        font-size: 20px;
        font-weight: 800;
        letter-spacing: -.02em;
        color: #1e3a8a;
    }

    .dark .lp-feedback-title {
        color: #93b4ff;
    }

    .lp-feedback-message {
        margin-top: 10px;
        color: #526987;
        font-size: 13px;
        line-height: 1.65;
        overflow-wrap: anywhere;
    }

    .dark .lp-feedback-message {
        color: #a8b8d0;
    }

    .lp-feedback-errors {
        max-height: 220px;
        overflow-y: auto;
        margin-top: 16px;
        padding: 12px 14px;
        border: 1px solid #fecaca;
        border-radius: 8px;
        background: #fef2f2;
        color: #b91c1c;
        text-align: left;
        font-size: 12px;
        line-height: 1.6;
    }

    .lp-feedback-errors ul {
        margin: 0;
        padding-left: 18px;
        list-style: disc;
    }

    .lp-feedback-errors li + li {
        margin-top: 5px;
    }

    .dark .lp-feedback-errors {
        border-color: #7f3030;
        background: #3a2027;
        color: #fecaca;
    }

    .lp-feedback-close {
        display: inline-flex;
        width: 100%;
        min-height: 43px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin-top: 22px;
        padding: 11px 20px;
        border: 1px solid #1e3a8a;
        border-radius: 8px;
        background: #1e3a8a;
        color: #ffffff;
        font-family: inherit;
        font-size: 13px;
        font-weight: 800;
        cursor: pointer;
        transition: background .15s ease;
    }

    .lp-feedback-close:hover {
        background: #172f70;
    }

    .lp-feedback-close:focus-visible {
        outline: 2px solid #93b4ff;
        outline-offset: 3px;
    }

    @keyframes lp-modal-appear {
        from {
            opacity: 0;
            transform: translateY(8px) scale(.98);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @media (max-width: 640px) {
        .lp-form-page .lp-card {
            padding: 16px;
        }

        .lp-form-page .lp-form-actions {
            display: grid;
            grid-template-columns: 1fr;
        }

        .lp-form-page .lp-form-actions > * {
            width: 100%;
        }

        .lp-feedback-modal {
            padding: 24px 20px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .lp-form-page .lp-select-trigger,
        .lp-form-page .lp-select-chevron,
        .lp-feedback-modal {
            transition: none;
            animation: none;
        }
    }
</style>

<div class="lp-form-page mx-auto max-w-5xl space-y-5">

    {{-- INLINE VALIDATION FALLBACK --}}
    @if($errors->any())
        <div class="lp-error-box">
            <div class="mb-2 flex items-center gap-2 font-extrabold">
                <i data-lucide="alert-circle" class="h-4 w-4"></i>
                Please correct the following errors:
            </div>

            <ul class="list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- PRODUCT FORM --}}
    <form method="POST" action="{{ $action }}" class="space-y-4" id="loan-product-form">
        @csrf

        @if($editing)
            @method('PUT')
        @endif

        {{-- PRODUCT INFORMATION --}}
        <section class="lp-card space-y-5 p-5">
            <div class="lp-section-heading">
                <div class="lp-section-icon">
                    <i data-lucide="package" class="h-5 w-5"></i>
                </div>

                <div>
                    <h2 class="lp-section-title">Product information</h2>
                    <p class="lp-section-description">
                        Basic identification and description.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <label for="name" class="lp-label">
                        Product name <span class="lp-required">*</span>
                    </label>

                    <input
                        id="name"
                        name="name"
                        type="text"
                        required
                        maxlength="150"
                        value="{{ old('name', $product->name) }}"
                        class="lp-input"
                        placeholder="e.g. Business Development Loan"
                    >
                </div>

                <div>
                    <label for="code" class="lp-label">
                        Product code <span class="lp-required">*</span>
                    </label>

                    <input
                        id="code"
                        name="code"
                        type="text"
                        required
                        maxlength="50"
                        value="{{ old('code', $product->code) }}"
                        class="lp-input"
                        placeholder="e.g. BDL001"
                    >
                </div>

                <div class="md:col-span-2">
                    <label for="description" class="lp-label">
                        Description
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="3"
                        class="lp-input"
                        placeholder="Describe the purpose and eligibility of this product"
                    >{{ old('description', $product->description) }}</textarea>
                </div>
            </div>
        </section>

        {{-- LOAN AMOUNT LIMITS --}}
        <section class="lp-card space-y-5 p-5">
            <div class="lp-section-heading">
                <div class="lp-section-icon">
                    <i data-lucide="wallet" class="h-5 w-5"></i>
                </div>

                <div>
                    <h2 class="lp-section-title">Loan amount limits</h2>
                    <p class="lp-section-description">
                        These limits apply in addition to each customer's personal loan limit.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <label for="minimum_amount" class="lp-label">
                        Minimum loan amount (KES) <span class="lp-required">*</span>
                    </label>

                    <input
                        id="minimum_amount"
                        type="number"
                        name="minimum_amount"
                        min="0"
                        step="0.01"
                        required
                        value="{{ old('minimum_amount', $product->minimum_amount) }}"
                        class="lp-input"
                        placeholder="0.00"
                    >
                </div>

                <div>
                    <label for="maximum_amount" class="lp-label">
                        Maximum loan amount (KES) <span class="lp-required">*</span>
                    </label>

                    <input
                        id="maximum_amount"
                        type="number"
                        name="maximum_amount"
                        min="0.01"
                        step="0.01"
                        required
                        value="{{ old('maximum_amount', $product->maximum_amount) }}"
                        class="lp-input"
                        placeholder="0.00"
                    >
                </div>
            </div>
        </section>

        {{-- INTEREST CONFIGURATION --}}
        <section class="lp-card space-y-5 p-5">
            <div class="lp-section-heading">
                <div class="lp-section-icon">
                    <i data-lucide="percent" class="h-5 w-5"></i>
                </div>

                <div>
                    <h2 class="lp-section-title">Interest configuration</h2>
                    <p class="lp-section-description">
                        Set the interest calculation method and rate.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                <div>
                    <label for="interest_rate" class="lp-label">
                        Interest rate (%) <span class="lp-required">*</span>
                    </label>

                    <input
                        id="interest_rate"
                        type="number"
                        name="interest_rate"
                        min="0"
                        max="100"
                        step="0.0001"
                        required
                        value="{{ old('interest_rate', $product->interest_rate ?? 0) }}"
                        class="lp-input"
                        placeholder="e.g. 12"
                    >
                </div>

                <div>
                    <label for="interest_method" class="lp-label">
                        Interest method <span class="lp-required">*</span>
                    </label>

                    <select id="interest_method" name="interest_method" required class="lp-input">
                        <option value="reducing_balance"
                            @selected(old('interest_method', $product->interest_method) === 'reducing_balance')>
                            Reducing balance
                        </option>

                        <option value="flat"
                            @selected(old('interest_method', $product->interest_method) === 'flat')>
                            Flat rate
                        </option>
                    </select>
                </div>

                <div>
                    <label for="interest_rate_basis" class="lp-label">
                        Rate basis <span class="lp-required">*</span>
                    </label>

                    <select id="interest_rate_basis" name="interest_rate_basis" required class="lp-input">
                        @foreach(['annual'=>'Annual','monthly'=>'Monthly','weekly'=>'Weekly','daily'=>'Daily'] as $value => $label)
                            <option value="{{ $value }}"
                                @selected(old('interest_rate_basis', $product->interest_rate_basis ?? 'annual') === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </section>

        {{-- REPAYMENT CONFIGURATION --}}
        <section class="lp-card space-y-5 p-5">
            <div class="lp-section-heading">
                <div class="lp-section-icon">
                    <i data-lucide="calendar-clock" class="h-5 w-5"></i>
                </div>

                <div>
                    <h2 class="lp-section-title">Repayment configuration</h2>
                    <p class="lp-section-description">
                        Set the allowed repayment terms.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                <div>
                    <label for="minimum_term" class="lp-label">
                        Minimum term <span class="lp-required">*</span>
                    </label>

                    <input
                        id="minimum_term"
                        type="number"
                        name="minimum_term"
                        min="1"
                        required
                        value="{{ old('minimum_term', $product->minimum_term ?? 1) }}"
                        class="lp-input"
                    >
                </div>

                <div>
                    <label for="maximum_term" class="lp-label">
                        Maximum term <span class="lp-required">*</span>
                    </label>

                    <input
                        id="maximum_term"
                        type="number"
                        name="maximum_term"
                        min="1"
                        required
                        value="{{ old('maximum_term', $product->maximum_term) }}"
                        class="lp-input"
                    >
                </div>

                <div>
                    <label for="repayment_frequency" class="lp-label">
                        Repayment frequency <span class="lp-required">*</span>
                    </label>

                    <select id="repayment_frequency" name="repayment_frequency" required class="lp-input">
                        @foreach(['daily'=>'Daily','weekly'=>'Weekly','biweekly'=>'Every two weeks','monthly'=>'Monthly'] as $value => $label)
                            <option value="{{ $value }}"
                                @selected(old('repayment_frequency', $product->repayment_frequency ?? 'monthly') === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </section>

        {{-- PROCESSING FEE --}}
        <section class="lp-card space-y-5 p-5">
            <div class="lp-section-heading">
                <div class="lp-section-icon">
                    <i data-lucide="receipt" class="h-5 w-5"></i>
                </div>

                <div>
                    <h2 class="lp-section-title">Processing fee</h2>
                    <p class="lp-section-description">
                        This fee must be paid before a loan application can be submitted.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                <div>
                    <label for="processing_fee_type" class="lp-label">
                        Fee type <span class="lp-required">*</span>
                    </label>

                    <select id="processing_fee_type" name="processing_fee_type" required class="lp-input">
                        <option value="fixed"
                            @selected(old('processing_fee_type', $product->processing_fee_type ?? 'fixed') === 'fixed')>
                            Fixed amount
                        </option>

                        <option value="percentage"
                            @selected(old('processing_fee_type', $product->processing_fee_type) === 'percentage')>
                            Percentage
                        </option>
                    </select>
                </div>

                <div>
                    <label for="processing_fee_value" class="lp-label">
                        Fee value <span class="lp-required">*</span>
                    </label>

                    <input
                        id="processing_fee_value"
                        type="number"
                        name="processing_fee_value"
                        min="0"
                        step="0.01"
                        required
                        value="{{ old('processing_fee_value', $product->processing_fee_value ?? 0) }}"
                        class="lp-input"
                        placeholder="0.00"
                    >
                </div>

                <div>
                    <label for="minimum_processing_fee" class="lp-label">
                        Minimum fee (KES)
                    </label>

                    <input
                        id="minimum_processing_fee"
                        type="number"
                        name="minimum_processing_fee"
                        min="0"
                        step="0.01"
                        value="{{ old('minimum_processing_fee', $product->minimum_processing_fee) }}"
                        class="lp-input"
                        placeholder="Optional"
                    >
                </div>

                <div>
                    <label for="maximum_processing_fee" class="lp-label">
                        Maximum fee (KES)
                    </label>

                    <input
                        id="maximum_processing_fee"
                        type="number"
                        name="maximum_processing_fee"
                        min="0"
                        step="0.01"
                        value="{{ old('maximum_processing_fee', $product->maximum_processing_fee) }}"
                        class="lp-input"
                        placeholder="Optional"
                    >
                </div>
            </div>
        </section>

        {{-- GUARANTOR REQUIREMENTS --}}
        <section class="lp-card space-y-5 p-5">
            <div class="lp-section-heading">
                <div class="lp-section-icon">
                    <i data-lucide="users" class="h-5 w-5"></i>
                </div>

                <div>
                    <h2 class="lp-section-title">Guarantor requirements</h2>
                    <p class="lp-section-description">
                        Set the number of approved guarantors required.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <label for="minimum_guarantors" class="lp-label">
                        Minimum guarantors <span class="lp-required">*</span>
                    </label>

                    <input
                        id="minimum_guarantors"
                        type="number"
                        name="minimum_guarantors"
                        min="0"
                        max="20"
                        required
                        value="{{ old('minimum_guarantors', $product->minimum_guarantors ?? 1) }}"
                        class="lp-input"
                    >
                </div>

                <div class="flex items-center">
                    <div class="lp-checkbox-panel w-full">
                        <input
                            type="checkbox"
                            name="requires_guarantor"
                            value="1"
                            id="requires_guarantor"
                            @checked(old('requires_guarantor', $product->exists ? $product->requires_guarantor : true))
                            class="lp-checkbox"
                        >

                        <label for="requires_guarantor" class="lp-checkbox-label">
                            This product requires guarantors
                            <span class="lp-checkbox-description">
                                Applicants must provide guarantors when applying for this product.
                            </span>
                        </label>
                    </div>
                </div>
            </div>
        </section>

        {{-- PRODUCT STATUS --}}
        <section class="lp-card p-5">
            <div class="lp-checkbox-panel">
                <input
                    type="checkbox"
                    name="is_active"
                    value="1"
                    id="is_active"
                    @checked(old('is_active', $product->exists ? $product->is_active : true))
                    class="lp-checkbox"
                >

                <label for="is_active" class="lp-checkbox-label">
                    Activate this product
                    <span class="lp-checkbox-description">
                        Only active products will be available for loan booking.
                    </span>
                </label>
            </div>
        </section>

        {{-- FORM ACTIONS --}}
        <div class="lp-form-actions flex flex-col justify-end gap-3 border-t pt-4 sm:flex-row"
             style="border-color:var(--lp-line)">

            <a href="{{ route('loan-products.index') }}" class="lp-cancel-btn">
                <i data-lucide="x" class="h-4 w-4"></i>
                Cancel
            </a>

            <button type="submit" class="lp-submit-btn">
                <i data-lucide="{{ $editing ? 'save' : 'plus' }}" class="h-4 w-4"></i>
                {{ $editing ? 'Save changes' : 'Create loan product' }}
            </button>
        </div>
    </form>
</div>

{{-- SUCCESS / ERROR MODAL --}}
@if($lpShowSuccessModal || $lpShowErrorModal)
    <div
        class="lp-feedback-overlay"
        id="lp-feedback-overlay"
        role="presentation"
    >
        <div
            class="lp-feedback-modal"
            id="lp-feedback-modal"
            role="alertdialog"
            aria-modal="true"
            aria-labelledby="lp-feedback-title"
            aria-describedby="lp-feedback-message"
            tabindex="-1"
        >
            <div class="lp-feedback-icon {{ $lpShowSuccessModal ? 'success' : 'error' }}">
                @if($lpShowSuccessModal)
                    <i data-lucide="check-circle"></i>
                @else
                    <i data-lucide="alert-circle"></i>
                @endif
            </div>

            <h2 class="lp-feedback-title" id="lp-feedback-title">
                @if($lpShowSuccessModal)
                    Success
                @elseif(count($lpValidationErrors))
                    Please check your entries
                @else
                    Operation failed
                @endif
            </h2>

            <div class="lp-feedback-message" id="lp-feedback-message">
                {{ $lpModalMessage }}
            </div>

            @if($lpShowErrorModal && count($lpValidationErrors))
                <div class="lp-feedback-errors">
                    <ul>
                        @foreach($lpValidationErrors as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <button
                type="button"
                class="lp-feedback-close"
                id="lp-feedback-close"
                autofocus
            >
                <i data-lucide="check" class="h-4 w-4"></i>
                {{ $lpShowSuccessModal ? 'Continue' : 'Close and review' }}
            </button>
        </div>
    </div>
@endif

<script>
(() => {
    const initLoanProductDropdowns = () => {
        const page = document.querySelector('.lp-form-page');

        if (!page) return;

        page.querySelectorAll('select.lp-input').forEach(select => {
            if (select.dataset.customized === 'true') return;

            select.dataset.customized = 'true';

            const wrapper = document.createElement('div');
            wrapper.className = 'lp-select-wrap';

            const trigger = document.createElement('button');
            trigger.type = 'button';
            trigger.className = 'lp-select-trigger';
            trigger.setAttribute('aria-haspopup', 'listbox');
            trigger.setAttribute('aria-expanded', 'false');

            const valueDisplay = document.createElement('span');
            valueDisplay.className = 'lp-select-value';

            const chevron = document.createElement('span');
            chevron.className = 'lp-select-chevron';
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
            menu.className = 'lp-select-menu';
            menu.setAttribute('role', 'listbox');

            Array.from(select.options).forEach(option => {
                const item = document.createElement('button');
                item.type = 'button';
                item.className = 'lp-select-option';
                item.setAttribute('role', 'option');
                item.dataset.value = option.value;
                item.disabled = option.disabled;

                const label = document.createElement('span');
                label.className = 'lp-select-option-label';
                label.textContent = option.textContent.trim();

                const check = document.createElement('span');
                check.className = 'lp-select-check';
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

            select.classList.add('lp-native-select');
            select.setAttribute('tabindex', '-1');
            select.setAttribute('aria-hidden', 'true');

            const updateDropdown = () => {
                const selectedOption = select.options[select.selectedIndex];

                valueDisplay.textContent = selectedOption
                    ? selectedOption.textContent.trim()
                    : 'Select an option';

                valueDisplay.classList.toggle(
                    'lp-select-placeholder',
                    !select.value
                );

                menu.querySelectorAll('.lp-select-option').forEach(item => {
                    const selected = item.dataset.value === select.value;

                    item.classList.toggle('is-selected', selected);
                    item.setAttribute(
                        'aria-selected',
                        selected ? 'true' : 'false'
                    );
                });

                trigger.disabled = select.disabled;
            };

            const openDropdown = () => {
                page.querySelectorAll('.lp-select-menu.is-open').forEach(openMenu => {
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
                if (menu.classList.contains('is-open')) {
                    closeDropdown();
                } else {
                    openDropdown();
                }
            });

            trigger.addEventListener('keydown', event => {
                if (event.key === 'Escape') {
                    closeDropdown();
                }

                if (event.key === 'ArrowDown') {
                    event.preventDefault();
                    openDropdown();

                    menu.querySelector('.lp-select-option:not(:disabled)')?.focus();
                }
            });

            menu.addEventListener('keydown', event => {
                const items = Array.from(
                    menu.querySelectorAll('.lp-select-option:not(:disabled)')
                );

                const currentIndex = items.indexOf(document.activeElement);

                if (event.key === 'Escape') {
                    event.preventDefault();
                    closeDropdown();
                    trigger.focus();
                }

                if (event.key === 'ArrowDown') {
                    event.preventDefault();
                    items[Math.min(currentIndex + 1, items.length - 1)]?.focus();
                }

                if (event.key === 'ArrowUp') {
                    event.preventDefault();
                    items[Math.max(currentIndex - 1, 0)]?.focus();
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

    const initFeedbackModal = () => {
        const overlay = document.getElementById('lp-feedback-overlay');
        const modal = document.getElementById('lp-feedback-modal');
        const closeButton = document.getElementById('lp-feedback-close');

        if (!overlay || !modal || !closeButton) return;

        const closeModal = () => {
            overlay.remove();
        };

        closeButton.addEventListener('click', closeModal);

        overlay.addEventListener('click', event => {
            if (event.target === overlay) {
                closeModal();
            }
        });

        document.addEventListener('keydown', event => {
            if (event.key === 'Escape' && document.getElementById('lp-feedback-overlay')) {
                closeModal();
            }
        });

        modal.focus();

        if (typeof window.lucide !== 'undefined' && window.lucide.createIcons) {
            window.lucide.createIcons();
        }
    };

    const initialize = () => {
        initLoanProductDropdowns();
        initFeedbackModal();
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initialize);
    } else {
        initialize();
    }
})();
</script>

@endsection
