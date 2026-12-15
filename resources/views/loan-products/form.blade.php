
@extends('layouts.app')

@section('title', isset($mode) && $mode === 'edit' ? 'Edit Loan Product' : 'Create Loan Product')

@section('content')

@php
    $editing = $mode === 'edit';

    $action = $editing
        ? route('loan-products.update', $product)
        : route('loan-products.store');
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
        transition: border-color .15s ease, background .15s ease;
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

    /* LendAxis navy/blue focus styling */
    .lp-form-page .lp-input:focus {
        border-color: var(--lp-focus) !important;
        outline: none !important;
        box-shadow: none !important;
    }

    .lp-form-page textarea.lp-input:focus,
    .lp-form-page select.lp-input:focus {
        border-color: var(--lp-focus) !important;
        outline: none !important;
        box-shadow: none !important;
    }

    .lp-form-page .lp-input:disabled {
        cursor: not-allowed;
        opacity: .65;
    }

    /* Dropdown options */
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
    }
</style>

<div class="lp-form-page mx-auto max-w-5xl space-y-5">

    {{-- VALIDATION ERRORS --}}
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
    <form method="POST" action="{{ $action }}" class="space-y-4">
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

@endsection
