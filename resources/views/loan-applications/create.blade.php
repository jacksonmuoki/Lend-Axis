@extends('layouts.app')

@section('title', 'Book Loan')

@section('content')
<style>
    .loan-booking-page {
        --lb-navy: #1e3a8a;
        --lb-navy-dark: #172f70;
        --lb-soft: #eff4ff;
        --lb-border: #dbe3ef;
        color: #1e293b;
    }

    .loan-booking-page .lb-card {
        background: #fff;
        border: 1px solid var(--lb-border);
        border-radius: 9px;
    }

    .loan-booking-page .lb-input {
        display: block;
        width: 100%;
        min-height: 44px;
        padding: 10px 13px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        background: #fff;
        color: #1e293b;
        font-size: 13px;
        outline: none;
        transition: border-color .15s ease;
    }

    .loan-booking-page textarea.lb-input {
        min-height: 96px;
        resize: vertical;
    }

    .loan-booking-page .lb-input:focus {
        border: 2px solid var(--lb-navy);
        padding: 9px 12px;
        outline: none;
        box-shadow: none;
    }

    .loan-booking-page select.lb-input {
        cursor: pointer;
    }

    .loan-booking-page select.lb-input option {
        background: #fff;
        color: #1e293b;
    }

    .loan-booking-page .lb-label {
        display: block;
        margin-bottom: 7px;
        color: #334155;
        font-size: 12px;
        font-weight: 800;
    }

    .loan-booking-page .lb-section-title {
        color: #172554;
        font-size: 15px;
        font-weight: 800;
        letter-spacing: -.01em;
    }

    .loan-booking-page .lb-muted {
        color: #64748b;
        font-size: 12px;
    }

    .loan-booking-page .lb-primary {
        display: inline-flex;
        min-height: 44px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: 1px solid var(--lb-navy);
        border-radius: 7px;
        background: var(--lb-navy);
        padding: 0 19px;
        color: #fff;
        font-size: 12px;
        font-weight: 800;
        transition: background .15s ease;
    }

    .loan-booking-page .lb-primary:hover {
        background: var(--lb-navy-dark);
    }

    .loan-booking-page .lb-primary:disabled {
        cursor: not-allowed;
        opacity: .6;
    }

    .loan-booking-page .lb-secondary {
        display: inline-flex;
        min-height: 44px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        background: #fff;
        padding: 0 19px;
        color: #334155;
        font-size: 12px;
        font-weight: 800;
    }

    .loan-booking-page .lb-secondary:hover {
        background: #f8fafc;
    }

    .loan-booking-page .lb-info-tile {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #f8fafc;
        padding: 13px;
        min-width: 0;
    }

    .loan-booking-page .lb-info-label {
        color: #64748b;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .06em;
        text-transform: uppercase;
    }

    .loan-booking-page .lb-info-value {
        margin-top: 5px;
        overflow-wrap: anywhere;
        color: #1e293b;
        font-size: 13px;
        font-weight: 750;
    }

    .loan-booking-page .lb-step-icon {
        display: flex;
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border: 1px solid #dbeafe;
        border-radius: 8px;
        background: var(--lb-soft);
        color: var(--lb-navy);
    }

    .loan-booking-page .lb-guarantor {
        display: flex;
        cursor: pointer;
        align-items: flex-start;
        gap: 12px;
        border: 1px solid #dbe3ef;
        border-radius: 8px;
        padding: 13px;
        transition: background .15s ease, border-color .15s ease;
    }

    .loan-booking-page .lb-guarantor:hover {
        border-color: #93a9d7;
        background: #f8faff;
    }

    .loan-booking-page .lb-guarantor input {
        width: 16px;
        height: 16px;
        margin-top: 3px;
        accent-color: var(--lb-navy);
    }

    .loan-booking-page .lb-alert {
        border-radius: 8px;
        padding: 13px 15px;
        font-size: 12px;
    }

    .loan-booking-page .lb-alert-success {
        border: 1px solid #bbf7d0;
        background: #f0fdf4;
        color: #166534;
    }

    .loan-booking-page .lb-alert-error {
        border: 1px solid #fecaca;
        background: #fef2f2;
        color: #991b1b;
    }

    .loan-booking-page .lb-alert-warning {
        border: 1px solid #fde68a;
        background: #fffbeb;
        color: #92400e;
    }

    .dark .loan-booking-page {
        color: #e2e8f0;
    }

    .dark .loan-booking-page .lb-card {
        border-color: #334155;
        background: #111c31;
    }

    .dark .loan-booking-page .lb-section-title,
    .dark .loan-booking-page .lb-info-value {
        color: #f1f5f9;
    }

    .dark .loan-booking-page .lb-label {
        color: #cbd5e1;
    }

    .dark .loan-booking-page .lb-muted,
    .dark .loan-booking-page .lb-info-label {
        color: #94a3b8;
    }

    .dark .loan-booking-page .lb-input {
        border-color: #475569;
        background: #0f172a;
        color: #f1f5f9;
    }

    .dark .loan-booking-page .lb-input:focus {
        border-color: #93b4ff;
    }

    .dark .loan-booking-page select.lb-input option {
        background: #0f172a;
        color: #f1f5f9;
    }

    .dark .loan-booking-page .lb-info-tile {
        border-color: #334155;
        background: #17243a;
    }

    .dark .loan-booking-page .lb-step-icon {
        border-color: #344b78;
        background: #1e3156;
        color: #bfdbfe;
    }

    .dark .loan-booking-page .lb-guarantor {
        border-color: #334155;
        background: #142138;
    }

    .dark .loan-booking-page .lb-guarantor:hover {
        border-color: #647eae;
        background: #1a2b48;
    }

    .dark .loan-booking-page .lb-secondary {
        border-color: #475569;
        background: #17243a;
        color: #e2e8f0;
    }

    .dark .loan-booking-page .lb-secondary:hover {
        background: #24344f;
    }

    .dark .loan-booking-page .lb-alert-success {
        border-color: #166534;
        background: #052e1b;
        color: #bbf7d0;
    }

    .dark .loan-booking-page .lb-alert-error {
        border-color: #991b1b;
        background: #450a0a;
        color: #fecaca;
    }

    .dark .loan-booking-page .lb-alert-warning {
        border-color: #92400e;
        background: #451a03;
        color: #fde68a;
    }
</style>

<div class="loan-booking-page mx-auto max-w-7xl space-y-6">

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="mb-1 flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-blue-700 dark:text-blue-300">
                <i data-lucide="clipboard-list" class="h-4 w-4"></i>
                Loan Management
            </div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                Book a Loan
            </h1>
        </div>

        <span class="inline-flex w-fit items-center gap-2 rounded-lg border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-extrabold text-blue-800 dark:border-blue-900 dark:bg-blue-950/50 dark:text-blue-200">
            <i data-lucide="user-round-check" class="h-4 w-4"></i>
            Loan Officer
        </span>
    </div>

    @if(session('success'))
        <div class="lb-alert lb-alert-success">
            <div class="font-bold">{{ session('success') }}</div>
            @if(session('created_application_number'))
                <div class="mt-1">
                    Application number:
                    <strong>{{ session('created_application_number') }}</strong>
                </div>
            @endif
        </div>
    @endif

    @if($errors->any())
        <div class="lb-alert lb-alert-error">
            <div class="mb-2 font-extrabold">Please correct the following:</div>
            <ul class="list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- STEP 1: CUSTOMER LOOKUP --}}
    <section class="lb-card p-5 sm:p-6">
        <div class="mb-5 flex items-start gap-3">
            <div class="lb-step-icon">
                <i data-lucide="search" class="h-5 w-5"></i>
            </div>
            <div>
                <h2 class="lb-section-title">1. Find Customer</h2>
                <p class="lb-muted mt-1">
                    Enter the customer's National ID, passport number or phone number.
                </p>
            </div>
        </div>

        <div class="grid gap-3 md:grid-cols-[1fr_auto]">
            <div>
                <label for="customer_search" class="lb-label">
                    Customer ID Number / Phone Number
                </label>
                <input
                    id="customer_search"
                    type="text"
                    class="lb-input"
                    placeholder="e.g. 12345678 or 07XXXXXXXX"
                    autocomplete="off"
                >
            </div>

            <div class="flex items-end">
                <button
                    type="button"
                    id="lookup_button"
                    class="lb-primary w-full md:w-auto"
                >
                    <i data-lucide="search" class="h-4 w-4"></i>
                    Find Customer
                </button>
            </div>
        </div>

        <div id="lookup_message" class="lb-alert mt-4 hidden"></div>
    </section>

    {{-- STEP 2: CUSTOMER DETAILS AND LOAN BOOKING --}}
    <div id="booking_section" class="hidden space-y-6">

        {{-- CUSTOMER DETAILS --}}
        <section class="lb-card overflow-hidden">
            <div class="flex flex-col gap-3 border-b border-slate-200 p-5 dark:border-slate-700 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="lb-section-title">2. Verify Customer Details</h2>
                    <p class="lb-muted mt-1">
                        Confirm that the displayed customer is the correct applicant.
                    </p>
                </div>

                <span class="inline-flex w-fit items-center gap-2 rounded-lg border border-green-200 bg-green-50 px-3 py-2 text-xs font-extrabold text-green-800 dark:border-green-900 dark:bg-green-950/40 dark:text-green-300">
                    <i data-lucide="badge-check" class="h-4 w-4"></i>
                    Approved Customer
                </span>
            </div>

            <div class="grid gap-3 p-5 sm:grid-cols-2 xl:grid-cols-3">
                <div class="lb-info-tile">
                    <p class="lb-info-label">Customer Name</p>
                    <p id="customer_name" class="lb-info-value">—</p>
                </div>

                <div class="lb-info-tile">
                    <p class="lb-info-label">Customer Number</p>
                    <p id="customer_number" class="lb-info-value">—</p>
                </div>

                <div class="lb-info-tile">
                    <p class="lb-info-label">National ID</p>
                    <p id="customer_national_id" class="lb-info-value">—</p>
                </div>

                <div class="lb-info-tile">
                    <p class="lb-info-label">Phone Number</p>
                    <p id="customer_phone" class="lb-info-value">—</p>
                </div>

                <div class="lb-info-tile">
                    <p class="lb-info-label">Email</p>
                    <p id="customer_email" class="lb-info-value">—</p>
                </div>

                <div class="lb-info-tile">
                    <p class="lb-info-label">Gender / Date of Birth</p>
                    <p id="customer_gender_dob" class="lb-info-value">—</p>
                </div>

                <div class="lb-info-tile">
                    <p class="lb-info-label">County / Sub-county</p>
                    <p id="customer_location" class="lb-info-value">—</p>
                </div>

                <div class="lb-info-tile">
                    <p class="lb-info-label">Employment</p>
                    <p id="customer_employment" class="lb-info-value">—</p>
                </div>

                <div class="lb-info-tile">
                    <p class="lb-info-label">Employer / Business</p>
                    <p id="customer_employer" class="lb-info-value">—</p>
                </div>

                <div class="lb-info-tile">
                    <p class="lb-info-label">Monthly Income</p>
                    <p id="customer_income" class="lb-info-value">KES 0.00</p>
                </div>

                <div class="lb-info-tile">
                    <p class="lb-info-label">Monthly Expenses</p>
                    <p id="customer_expenses" class="lb-info-value">KES 0.00</p>
                </div>

                <div class="lb-info-tile border-green-200 bg-green-50 dark:border-green-900 dark:bg-green-950/30">
                    <p class="lb-info-label">Approved Loan Limit</p>
                    <p id="customer_loan_limit" class="mt-1 text-base font-extrabold text-green-700 dark:text-green-300">KES 0.00</p>
                </div>

                <div class="lb-info-tile">
                    <p class="lb-info-label">Branch</p>
                    <p id="customer_branch" class="lb-info-value">—</p>
                </div>

                <div class="lb-info-tile">
                    <p class="lb-info-label">Assigned Loan Officer</p>
                    <p id="customer_officer" class="lb-info-value">—</p>
                </div>
            </div>

            <div class="border-t border-slate-200 bg-slate-50 px-5 py-3 text-xs text-slate-500 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-400">
                Customer details are retrieved from the existing customer record. They cannot be changed from the loan booking screen.
            </div>
        </section>

        {{-- LOAN BOOKING FORM --}}
        <form
            method="POST"
            action="{{ route('loan-applications.store') }}"
            id="loan_booking_form"
            class="space-y-6"
        >
            @csrf

            <input type="hidden" name="customer_id" id="customer_id">

            <section class="lb-card p-5 sm:p-6">
                <div class="mb-6">
                    <h2 class="lb-section-title">3. Loan Details</h2>
                    <p class="lb-muted mt-1">
                        Select the loan product and enter the requested loan details.
                    </p>
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    <div class="md:col-span-2">
                        <label for="loan_product_id" class="lb-label">
                            Loan Product <span class="text-red-500">*</span>
                        </label>

                        <select
                            name="loan_product_id"
                            id="loan_product_id"
                            class="lb-input"
                            required
                        >
                            <option value="">Select loan product</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">
                                    {{ $product->name }} ({{ $product->code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="requested_amount" class="lb-label">
                            Requested Amount (KES) <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="number"
                            name="requested_amount"
                            id="requested_amount"
                            class="lb-input"
                            min="0.01"
                            step="0.01"
                            placeholder="Enter amount"
                            required
                        >

                        <p id="amount_limits" class="lb-muted mt-2">
                            Select a product to see its amount limits.
                        </p>
                    </div>

                    <div>
                        <label for="repayment_term" class="lb-label">
                            Repayment Term <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="number"
                            name="repayment_term"
                            id="repayment_term"
                            class="lb-input"
                            min="1"
                            step="1"
                            placeholder="Enter number of periods"
                            required
                        >

                        <p id="term_limits" class="lb-muted mt-2">
                            Select a product to see its repayment term limits.
                        </p>
                    </div>

                    <div class="md:col-span-2">
                        <label for="loan_officer_notes" class="lb-label">
                            Loan Officer Notes
                        </label>

                        <textarea
                            name="loan_officer_notes"
                            id="loan_officer_notes"
                            rows="3"
                            class="lb-input"
                            placeholder="Enter purpose of the loan and any relevant observations..."
                        ></textarea>
                    </div>
                </div>
            </section>

            {{-- PROCESSING FEE PREVIEW --}}
            <section class="lb-card p-5 sm:p-6">
                <h2 class="lb-section-title">4. Processing Fee</h2>
                <p class="lb-muted mt-1">
                    The fee is calculated automatically using the selected product's rules.
                </p>

                <div class="mt-5 grid gap-3 sm:grid-cols-2">
                    <div class="lb-info-tile">
                        <p class="lb-info-label">Fee Calculation</p>
                        <p id="fee_description" class="mt-2 text-sm font-extrabold text-slate-800 dark:text-white">
                            Select a product
                        </p>
                    </div>

                    <div class="rounded-lg border border-blue-200 bg-blue-50 p-4 dark:border-blue-900 dark:bg-blue-950/30">
                        <p class="text-[10px] font-extrabold uppercase tracking-wider text-blue-700 dark:text-blue-300">
                            Estimated Processing Fee
                        </p>
                        <p id="fee_amount" class="mt-2 text-2xl font-extrabold text-blue-900 dark:text-blue-200">
                            KES 0.00
                        </p>
                    </div>
                </div>

                <div class="lb-alert lb-alert-warning mt-4">
                    The application will first be saved as a draft. The processing fee must be recorded and confirmed as paid before the application can be submitted for approval.
                </div>
            </section>

            {{-- GUARANTORS --}}
            <section class="lb-card p-5 sm:p-6">
                <div class="mb-4">
                    <h2 class="lb-section-title">5. Select Guarantors</h2>
                    <p class="lb-muted mt-1">
                        Select from this customer's active, approved guarantors.
                    </p>
                </div>

                <div id="guarantor_list" class="space-y-3">
                    <p class="rounded-lg border border-slate-200 bg-slate-50 p-4 text-sm text-slate-500 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-400">
                        Search for a customer to load their active guarantors.
                    </p>
                </div>
            </section>

            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <button
                    type="button"
                    id="change_customer"
                    class="lb-secondary"
                >
                    <i data-lucide="user-round-search" class="h-4 w-4"></i>
                    Change Customer
                </button>

                <button type="submit" class="lb-primary">
                    <i data-lucide="save" class="h-4 w-4"></i>
                    Save Loan Draft
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const products = @json($products->values());

    const searchInput = document.getElementById('customer_search');
    const lookupButton = document.getElementById('lookup_button');
    const lookupMessage = document.getElementById('lookup_message');
    const bookingSection = document.getElementById('booking_section');
    const bookingForm = document.getElementById('loan_booking_form');
    const changeCustomerButton = document.getElementById('change_customer');

    const productSelect = document.getElementById('loan_product_id');
    const amountInput = document.getElementById('requested_amount');
    const termInput = document.getElementById('repayment_term');

    let currentCustomer = null;

    function money(value) {
        return new Intl.NumberFormat('en-KE', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }).format(Number(value || 0));
    }

    function showMessage(message, type = 'error') {
        lookupMessage.classList.remove('hidden', 'lb-alert-success', 'lb-alert-error');
        lookupMessage.classList.add(
            type === 'success' ? 'lb-alert-success' : 'lb-alert-error'
        );
        lookupMessage.textContent = message;
    }

    function setText(id, value) {
        document.getElementById(id).textContent = value || '—';
    }

    function renderCustomer(customer) {
        currentCustomer = customer;

        document.getElementById('customer_id').value = customer.id;

        setText('customer_name', customer.name);
        setText('customer_number', customer.customer_number);
        setText('customer_national_id', customer.national_id || customer.passport_number);
        setText('customer_phone', customer.phone);
        setText('customer_email', customer.email);

        setText(
            'customer_gender_dob',
            [customer.gender, customer.date_of_birth].filter(Boolean).join(' / ')
        );

        setText(
            'customer_location',
            [customer.county, customer.sub_county].filter(Boolean).join(' / ')
        );

        setText(
            'customer_employment',
            [customer.employment_status, customer.occupation].filter(Boolean).join(' / ')
        );

        setText('customer_employer', customer.employer_name || customer.business_name);
        setText('customer_income', 'KES ' + money(customer.monthly_income));
        setText('customer_expenses', 'KES ' + money(customer.monthly_expenses));
        setText('customer_loan_limit', 'KES ' + money(customer.loan_limit));
        setText('customer_branch', customer.branch);
        setText('customer_officer', customer.loan_officer || 'Not assigned');

        bookingSection.classList.remove('hidden');
    }

    function renderGuarantors(guarantors) {
        const container = document.getElementById('guarantor_list');
        container.innerHTML = '';

        if (!guarantors || guarantors.length === 0) {
            container.innerHTML = `
                <div class="lb-alert lb-alert-warning">
                    This customer has no active guarantors.
                    A product requiring guarantors cannot be booked until active guarantors are available.
                </div>
            `;
            return;
        }

        guarantors.forEach(function (guarantor) {
            const label = document.createElement('label');
            label.className = 'lb-guarantor';

            const checkbox = document.createElement('input');
            checkbox.type = 'checkbox';
            checkbox.name = 'guarantor_ids[]';
            checkbox.value = guarantor.id;

            const content = document.createElement('div');
            content.className = 'min-w-0 flex-1';

            const name = document.createElement('div');
            name.className = 'text-sm font-extrabold text-slate-800 dark:text-white';
            name.textContent = guarantor.full_name;

            const details = document.createElement('div');
            details.className = 'mt-1 text-xs text-slate-500 dark:text-slate-400';
            details.textContent = [
                guarantor.relationship,
                guarantor.phone,
                guarantor.national_id
            ].filter(Boolean).join(' • ');

            content.appendChild(name);
            content.appendChild(details);
            label.appendChild(checkbox);
            label.appendChild(content);
            container.appendChild(label);
        });
    }

    async function lookupCustomer() {
        const search = searchInput.value.trim();

        if (search.length < 3) {
            showMessage('Enter a valid ID number or phone number.');
            return;
        }

        lookupButton.disabled = true;
        lookupButton.textContent = 'Searching...';
        lookupMessage.classList.add('hidden');
        bookingSection.classList.add('hidden');

        try {
            const url = new URL(
                @json(route('loan-applications.customer-lookup')),
                window.location.origin
            );

            url.searchParams.set('search', search);

            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || 'Customer lookup failed.');
            }

            renderCustomer(result.customer);
            renderGuarantors(result.guarantors);

            showMessage(
                'Customer found and verified. You can now complete the loan details.',
                'success'
            );

            bookingSection.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });

        } catch (error) {
            currentCustomer = null;
            showMessage(error.message);
        } finally {
            lookupButton.disabled = false;
            lookupButton.innerHTML = '<i data-lucide="search" class="h-4 w-4"></i> Find Customer';

            if (window.createIcons) {
                window.createIcons();
            }
        }
    }

    function updateProductDetails() {
        const product = products.find(
            item => String(item.id) === String(productSelect.value)
        );

        if (!product) {
            document.getElementById('amount_limits').textContent =
                'Select a product to see its amount limits.';
            document.getElementById('term_limits').textContent =
                'Select a product to see its repayment term limits.';
            document.getElementById('fee_description').textContent = 'Select a product';
            document.getElementById('fee_amount').textContent = 'KES 0.00';

            amountInput.removeAttribute('max');
            amountInput.removeAttribute('min');
            termInput.removeAttribute('max');
            termInput.min = '1';
            return;
        }

        amountInput.min = product.minimum_amount;
        amountInput.max = product.maximum_amount;
        termInput.min = product.minimum_term;
        termInput.max = product.maximum_term;

        document.getElementById('amount_limits').textContent =
            'Minimum: KES ' + money(product.minimum_amount) +
            ' | Maximum: KES ' + money(product.maximum_amount);

        document.getElementById('term_limits').textContent =
            'Minimum: ' + product.minimum_term +
            ' | Maximum: ' + product.maximum_term +
            ' ' + product.repayment_frequency + ' periods';

        updateFeePreview();
    }

    function updateFeePreview() {
        const product = products.find(
            item => String(item.id) === String(productSelect.value)
        );

        const amount = Number(amountInput.value || 0);

        if (!product || amount <= 0) {
            document.getElementById('fee_amount').textContent = 'KES 0.00';
            return;
        }

        let fee = product.processing_fee_type === 'percentage'
            ? amount * Number(product.processing_fee_value) / 100
            : Number(product.processing_fee_value);

        if (product.minimum_processing_fee !== null) {
            fee = Math.max(fee, Number(product.minimum_processing_fee));
        }

        if (product.maximum_processing_fee !== null) {
            fee = Math.min(fee, Number(product.maximum_processing_fee));
        }

        document.getElementById('fee_description').textContent =
            product.processing_fee_type === 'percentage'
                ? product.processing_fee_value + '% of requested amount'
                : 'Fixed processing fee';

        document.getElementById('fee_amount').textContent =
            'KES ' + money(fee);
    }

    lookupButton.addEventListener('click', lookupCustomer);

    searchInput.addEventListener('keydown', function (event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            lookupCustomer();
        }
    });

    productSelect.addEventListener('change', updateProductDetails);
    amountInput.addEventListener('input', updateFeePreview);

    changeCustomerButton.addEventListener('click', function () {
        bookingSection.classList.add('hidden');
        document.getElementById('customer_id').value = '';
        searchInput.value = '';
        currentCustomer = null;
        searchInput.focus();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    bookingForm.addEventListener('submit', function (event) {
        if (!currentCustomer || !document.getElementById('customer_id').value) {
            event.preventDefault();
            showMessage('Search and verify a customer before saving the loan draft.');
        }
    });
});
</script>
@endpush