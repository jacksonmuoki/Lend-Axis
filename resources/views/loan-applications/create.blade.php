@extends('layouts.app')

@section('title', 'Book Loan')

@section('content')
<div class="mx-auto max-w-7xl space-y-6">

    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-800 dark:text-white">
                Book a Loan
            </h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                Find an approved customer and create a loan application.
            </p>
        </div>

        <span class="inline-flex items-center gap-2 rounded-full bg-blue-50 px-4 py-2 text-xs font-bold text-blue-700 dark:bg-blue-900/30 dark:text-blue-300">
            <i data-lucide="clipboard-list" class="h-4 w-4"></i>
            Loan Officer
        </span>
    </div>

    @if(session('success'))
        <div class="rounded-2xl border border-green-200 bg-green-50 p-4 text-sm text-green-800 dark:border-green-900 dark:bg-green-900/20 dark:text-green-300">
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
        <div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 dark:border-red-900 dark:bg-red-900/20 dark:text-red-300">
            <div class="mb-2 font-bold">Please correct the following:</div>
            <ul class="list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- STEP 1: CUSTOMER LOOKUP --}}
    <section class="app-card p-5 sm:p-6">
        <div class="mb-5 flex items-start gap-3">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300">
                <i data-lucide="search" class="h-5 w-5"></i>
            </div>

            <div>
                <h2 class="font-extrabold text-slate-800 dark:text-white">
                    1. Find Customer
                </h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    Enter the customer's National ID, passport number or phone number.
                </p>
            </div>
        </div>

        <div class="grid gap-3 md:grid-cols-[1fr_auto]">
            <div>
                <label for="customer_search" class="mb-2 block text-sm font-bold text-slate-700 dark:text-slate-300">
                    Customer ID Number / Phone Number
                </label>

                <input
                    id="customer_search"
                    type="text"
                    class="app-input"
                    placeholder="e.g. 12345678 or 07XXXXXXXX"
                    autocomplete="off"
                >
            </div>

            <div class="flex items-end">
                <button
                    type="button"
                    id="lookup_button"
                    class="flex min-h-12 w-full items-center justify-center gap-2 rounded-xl bg-navy-700 px-6 font-bold text-white hover:bg-navy-800 md:w-auto"
                >
                    <i data-lucide="search" class="h-4 w-4"></i>
                    Find Customer
                </button>
            </div>
        </div>

        <div id="lookup_message" class="mt-4 hidden rounded-xl p-4 text-sm"></div>
    </section>

    {{-- STEP 2: CUSTOMER DETAILS AND LOAN BOOKING --}}
    <div id="booking_section" class="hidden space-y-6">

        {{-- CUSTOMER DETAILS --}}
        <section class="app-card overflow-hidden">
            <div class="flex flex-col gap-3 border-b border-slate-200 p-5 dark:border-slate-700 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="font-extrabold text-slate-800 dark:text-white">
                        2. Verify Customer Details
                    </h2>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Confirm that the displayed customer is the correct applicant.
                    </p>
                </div>

                <span class="inline-flex w-fit items-center gap-2 rounded-full bg-green-50 px-3 py-2 text-xs font-bold text-green-700 dark:bg-green-900/30 dark:text-green-300">
                    <i data-lucide="badge-check" class="h-4 w-4"></i>
                    Approved Customer
                </span>
            </div>

            <div class="grid gap-6 p-5 md:grid-cols-2 xl:grid-cols-3">

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Customer Name</p>
                    <p id="customer_name" class="mt-1 font-extrabold text-slate-800 dark:text-white">—</p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Customer Number</p>
                    <p id="customer_number" class="mt-1 font-bold text-slate-800 dark:text-white">—</p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">National ID</p>
                    <p id="customer_national_id" class="mt-1 font-bold text-slate-800 dark:text-white">—</p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Phone Number</p>
                    <p id="customer_phone" class="mt-1 font-bold text-slate-800 dark:text-white">—</p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Email</p>
                    <p id="customer_email" class="mt-1 font-bold text-slate-800 dark:text-white">—</p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Gender / Date of Birth</p>
                    <p id="customer_gender_dob" class="mt-1 font-bold text-slate-800 dark:text-white">—</p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">County / Sub-county</p>
                    <p id="customer_location" class="mt-1 font-bold text-slate-800 dark:text-white">—</p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Employment</p>
                    <p id="customer_employment" class="mt-1 font-bold text-slate-800 dark:text-white">—</p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Employer / Business</p>
                    <p id="customer_employer" class="mt-1 font-bold text-slate-800 dark:text-white">—</p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Monthly Income</p>
                    <p id="customer_income" class="mt-1 font-bold text-slate-800 dark:text-white">KES 0.00</p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Monthly Expenses</p>
                    <p id="customer_expenses" class="mt-1 font-bold text-slate-800 dark:text-white">KES 0.00</p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Approved Loan Limit</p>
                    <p id="customer_loan_limit" class="mt-1 text-lg font-extrabold text-green-700 dark:text-green-400">KES 0.00</p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Branch</p>
                    <p id="customer_branch" class="mt-1 font-bold text-slate-800 dark:text-white">—</p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Assigned Loan Officer</p>
                    <p id="customer_officer" class="mt-1 font-bold text-slate-800 dark:text-white">—</p>
                </div>
            </div>

            <div class="border-t border-slate-200 bg-slate-50 px-5 py-3 text-xs text-slate-500 dark:border-slate-700 dark:bg-slate-800/40 dark:text-slate-400">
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

            <section class="app-card p-5 sm:p-6">
                <div class="mb-6">
                    <h2 class="font-extrabold text-slate-800 dark:text-white">
                        3. Loan Details
                    </h2>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Select the loan product and enter the requested loan details.
                    </p>
                </div>

                <div class="grid gap-5 md:grid-cols-2">

                    <div class="md:col-span-2">
                        <label for="loan_product_id" class="mb-2 block text-sm font-bold text-slate-700 dark:text-slate-300">
                            Loan Product <span class="text-red-500">*</span>
                        </label>

                        <select
                            name="loan_product_id"
                            id="loan_product_id"
                            class="app-input"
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
                        <label for="requested_amount" class="mb-2 block text-sm font-bold text-slate-700 dark:text-slate-300">
                            Requested Amount (KES) <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="number"
                            name="requested_amount"
                            id="requested_amount"
                            class="app-input"
                            min="0.01"
                            step="0.01"
                            placeholder="Enter amount"
                            required
                        >

                        <p id="amount_limits" class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                            Select a product to see its amount limits.
                        </p>
                    </div>

                    <div>
                        <label for="repayment_term" class="mb-2 block text-sm font-bold text-slate-700 dark:text-slate-300">
                            Repayment Term <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="number"
                            name="repayment_term"
                            id="repayment_term"
                            class="app-input"
                            min="1"
                            step="1"
                            placeholder="Enter number of periods"
                            required
                        >

                        <p id="term_limits" class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                            Select a product to see its repayment term limits.
                        </p>
                    </div>

                    <div class="md:col-span-2">
                        <label for="loan_officer_notes" class="mb-2 block text-sm font-bold text-slate-700 dark:text-slate-300">
                            Loan Officer Notes
                        </label>

                        <textarea
                            name="loan_officer_notes"
                            id="loan_officer_notes"
                            rows="3"
                            class="app-input"
                            placeholder="Enter purpose of the loan and any relevant observations..."
                        ></textarea>
                    </div>
                </div>
            </section>

            {{-- PROCESSING FEE PREVIEW --}}
            <section class="app-card p-5 sm:p-6">
                <h2 class="font-extrabold text-slate-800 dark:text-white">
                    4. Processing Fee
                </h2>

                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    The fee is calculated automatically using the selected product's rules.
                </p>

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-800/60">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                            Fee Calculation
                        </p>
                        <p id="fee_description" class="mt-2 font-bold text-slate-800 dark:text-white">
                            Select a product
                        </p>
                    </div>

                    <div class="rounded-2xl bg-blue-50 p-4 dark:bg-blue-900/20">
                        <p class="text-xs font-semibold uppercase tracking-wide text-blue-600 dark:text-blue-300">
                            Estimated Processing Fee
                        </p>
                        <p id="fee_amount" class="mt-2 text-2xl font-extrabold text-blue-800 dark:text-blue-200">
                            KES 0.00
                        </p>
                    </div>
                </div>

                <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800 dark:border-amber-900 dark:bg-amber-900/20 dark:text-amber-300">
                    The application will first be saved as a draft. The processing fee must be recorded and confirmed as paid before the application can be submitted for approval.
                </div>
            </section>

            {{-- GUARANTORS --}}
            <section class="app-card p-5 sm:p-6">
                <div class="mb-4">
                    <h2 class="font-extrabold text-slate-800 dark:text-white">
                        5. Select Guarantors
                    </h2>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Select from this customer's active, approved guarantors.
                    </p>
                </div>

                <div id="guarantor_list" class="space-y-3">
                    <p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-500 dark:bg-slate-800/60 dark:text-slate-400">
                        Search for a customer to load their active guarantors.
                    </p>
                </div>
            </section>

            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <button
                    type="button"
                    id="change_customer"
                    class="min-h-12 rounded-xl border border-slate-300 px-6 font-bold text-slate-700 hover:bg-slate-50 dark:border-slate-600 dark:text-slate-200 dark:hover:bg-slate-800"
                >
                    Change Customer
                </button>

                <button
                    type="submit"
                    class="flex min-h-12 items-center justify-center gap-2 rounded-xl bg-navy-700 px-7 font-bold text-white hover:bg-navy-800"
                >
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
        lookupMessage.classList.remove('hidden');

        lookupMessage.className = 'mt-4 rounded-xl p-4 text-sm ' + (
            type === 'success'
                ? 'bg-green-50 text-green-800 dark:bg-green-900/20 dark:text-green-300'
                : 'bg-red-50 text-red-700 dark:bg-red-900/20 dark:text-red-300'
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
        setText(
            'customer_employer',
            customer.employer_name || customer.business_name
        );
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
                <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800 dark:border-amber-900 dark:bg-amber-900/20 dark:text-amber-300">
                    This customer has no active guarantors.
                    A product requiring guarantors cannot be booked until active guarantors are available.
                </div>
            `;
            return;
        }

        guarantors.forEach(function (guarantor) {
            const label = document.createElement('label');

            label.className = 'flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 p-4 hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800';

            const checkbox = document.createElement('input');
            checkbox.type = 'checkbox';
            checkbox.name = 'guarantor_ids[]';
            checkbox.value = guarantor.id;
            checkbox.className = 'mt-1 h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500';

            const content = document.createElement('div');
            content.className = 'min-w-0 flex-1';

            const name = document.createElement('div');
            name.className = 'font-bold text-slate-800 dark:text-white';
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

            showMessage('Customer found and verified. You can now complete the loan details.', 'success');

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