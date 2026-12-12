
@extends('layouts.app')

@section('title', 'Record Manual Repayment')

@section('content')
<div
    x-data="manualRepaymentForm()"
    class="mx-auto max-w-7xl space-y-6"
>
    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white">
                Record Manual Repayment
            </h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                Record and immediately post a customer loan payment.
            </p>
        </div>

        <a
            href="{{ route('manual-repayments.index') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
        >
            <i data-lucide="arrow-left" class="h-4 w-4"></i>
            Payment history
        </a>
    </div>

    {{-- Validation errors --}}
    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 dark:border-red-900/50 dark:bg-red-950/30 dark:text-red-300">
            <p class="font-semibold">Please correct the following:</p>
            <ul class="mt-2 list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Customer search --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-6">
        <div class="mb-5">
            <h2 class="font-semibold text-slate-900 dark:text-white">
                1. Select customer
            </h2>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                Search by customer number, name, national ID or phone number.
            </p>
        </div>

        <div class="relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                <i data-lucide="search" class="h-5 w-5 text-slate-400"></i>
            </div>

            <input
                type="text"
                x-model="search"
                @input.debounce.400ms="searchCustomers()"
                placeholder="Search customer..."
                class="w-full rounded-xl border border-slate-200 bg-white py-3 pl-11 pr-4 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
            >
        </div>

        <div x-show="loading" x-cloak class="mt-4 text-sm text-slate-500">
            Searching customers...
        </div>

        <div
            x-show="search.length >= 2 && !loading && customers.length === 0"
            x-cloak
            class="mt-4 rounded-xl bg-slate-50 p-4 text-sm text-slate-500 dark:bg-slate-800"
        >
            No customers found.
        </div>

        <div x-show="customers.length > 0" x-cloak class="mt-4 space-y-3">
            <template x-for="customer in customers" :key="customer.id">
                <button
                    type="button"
                    @click="selectCustomer(customer)"
                    class="flex w-full items-center justify-between gap-4 rounded-xl border p-4 text-left transition"
                    :class="selectedCustomer?.id === customer.id
                        ? 'border-blue-500 bg-blue-50 dark:border-blue-500 dark:bg-blue-950/30'
                        : 'border-slate-200 hover:border-blue-300 dark:border-slate-700 dark:hover:border-blue-700'"
                >
                    <div class="min-w-0">
                        <p class="truncate font-semibold text-slate-900 dark:text-white" x-text="customer.name"></p>

                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                            <span x-text="customer.customer_number || 'No customer number'"></span>
                            <span class="mx-1">·</span>
                            <span x-text="customer.phone || 'No phone'"></span>
                        </p>

                        <p class="mt-1 text-xs text-slate-500"
                           x-text="customer.loans.length + ' active loan(s)'"></p>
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
            class="mt-4 rounded-xl border border-blue-200 bg-blue-50 p-4 dark:border-blue-900 dark:bg-blue-950/20"
        >
            <p class="text-xs font-semibold uppercase tracking-wide text-blue-700 dark:text-blue-300">
                Selected customer
            </p>

            <p class="mt-1 font-semibold text-slate-900 dark:text-white"
               x-text="selectedCustomer?.name"></p>

            <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
                <span x-text="selectedCustomer?.customer_number"></span>
                <span class="mx-1">·</span>
                <span x-text="selectedCustomer?.phone"></span>
            </p>
        </div>
    </div>

    {{-- Loan selection --}}
    <div
        x-show="selectedCustomer"
        x-cloak
        class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-6"
    >
        <div class="mb-5">
            <h2 class="font-semibold text-slate-900 dark:text-white">
                2. Select loan
            </h2>

            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                Choose the active loan receiving this payment.
            </p>
        </div>

        <div
            x-show="selectedCustomer && selectedCustomer.loans.length === 0"
            class="rounded-xl bg-amber-50 p-4 text-sm text-amber-800 dark:bg-amber-950/30 dark:text-amber-300"
        >
            This customer has no active loan with an outstanding balance.
        </div>

        <div class="grid gap-3 md:grid-cols-2">
            <template x-for="loan in selectedCustomer?.loans || []" :key="loan.id">
                <button
                    type="button"
                    @click="selectLoan(loan)"
                    class="rounded-xl border p-4 text-left transition"
                    :class="selectedLoan?.id === loan.id
                        ? 'border-blue-500 bg-blue-50 dark:border-blue-500 dark:bg-blue-950/30'
                        : 'border-slate-200 hover:border-blue-300 dark:border-slate-700 dark:hover:border-blue-700'"
                >
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-slate-900 dark:text-white"
                              x-text="loan.loan_number"></span>

                        <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300">
                            Active
                        </span>
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-3">
                        <div>
                            <p class="text-xs text-slate-500">Principal</p>
                            <p class="mt-1 text-sm font-semibold text-slate-800 dark:text-slate-200"
                               x-text="money(loan.outstanding_principal)"></p>
                        </div>

                        <div>
                            <p class="text-xs text-slate-500">Interest</p>
                            <p class="mt-1 text-sm font-semibold text-slate-800 dark:text-slate-200"
                               x-text="money(loan.outstanding_interest)"></p>
                        </div>
                    </div>

                    <div class="mt-3 border-t border-slate-200 pt-3 dark:border-slate-700">
                        <p class="text-xs text-slate-500">Outstanding balance</p>
                        <p class="mt-1 text-lg font-bold text-blue-700 dark:text-blue-300"
                           x-text="money(loan.outstanding_balance)"></p>
                    </div>
                </button>
            </template>
        </div>
    </div>

    {{-- Payment form --}}
    <form
        x-show="selectedLoan"
        x-cloak
        method="POST"
        action="{{ route('manual-repayments.store') }}"
        @submit="if (!selectedLoan || !amount || Number(amount) <= 0 || !paymentMethod) $event.preventDefault()"
        class="space-y-6"
    >
        @csrf

        <input
            type="hidden"
            name="loan_id"
            :value="selectedLoan?.id || ''"
        >

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-6">
            <div class="mb-5">
                <h2 class="font-semibold text-slate-900 dark:text-white">
                    3. Payment details
                </h2>

                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    Enter the amount and payment information.
                </p>
            </div>

            <div class="grid gap-5 md:grid-cols-2">

                {{-- Amount --}}
                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                        Amount received (KES) *
                    </label>

                    <input
                        type="number"
                        name="amount"
                        step="0.01"
                        min="0.01"
                        x-model="amount"
                        required
                        placeholder="0.00"
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-lg font-semibold text-slate-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
                    >

                    <p class="mt-2 text-xs text-slate-500">
                        Outstanding loan balance:
                        <strong x-text="money(selectedLoan?.outstanding_balance)"></strong>
                    </p>
                </div>

                {{-- Allocation preview --}}
                <div
                    x-show="Number(amount) > Number(selectedLoan?.outstanding_balance || 0) && Number(amount) > 0"
                    x-cloak
                    class="md:col-span-2 rounded-xl border border-emerald-200 bg-emerald-50 p-4 dark:border-emerald-900 dark:bg-emerald-950/30"
                >
                    <div class="flex items-center gap-2">
                        <i data-lucide="wallet" class="h-5 w-5 text-emerald-600"></i>
                        <h3 class="font-semibold text-emerald-800 dark:text-emerald-300">
                            Overpayment detected
                        </h3>
                    </div>

                    <div class="mt-3 grid gap-3 sm:grid-cols-2">
                        <div>
                            <p class="text-xs text-emerald-700 dark:text-emerald-400">
                                Allocated to loan
                            </p>
                            <p class="mt-1 text-lg font-bold text-emerald-800 dark:text-emerald-300"
                               x-text="money(selectedLoan?.outstanding_balance)"></p>
                        </div>

                        <div>
                            <p class="text-xs text-emerald-700 dark:text-emerald-400">
                                Excess to savings
                            </p>
                            <p class="mt-1 text-lg font-bold text-emerald-800 dark:text-emerald-300"
                               x-text="money(excessAmount)"></p>
                        </div>
                    </div>

                    <p class="mt-3 text-xs text-emerald-700 dark:text-emerald-400">
                        The excess amount will be deposited into the customer's active savings account when you post this payment.
                    </p>
                </div>

                {{-- Payment method --}}
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                        Payment method *
                    </label>

                    <select
                        name="payment_method"
                        x-model="paymentMethod"
                        required
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none focus:border-blue-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
                    >
                        <option value="">Select payment method</option>
                        <option value="cash">Cash</option>
                        <option value="mpesa">M-Pesa</option>
                        <option value="bank">Bank</option>
                    </select>
                </div>

                {{-- Payment date --}}
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                        Payment date *
                    </label>

                    <input
                        type="datetime-local"
                        name="paid_at"
                        value="{{ now()->format('Y-m-d\TH:i') }}"
                        max="{{ now()->format('Y-m-d\TH:i') }}"
                        required
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none focus:border-blue-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
                    >
                </div>

                {{-- Reference --}}
                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                        Transaction reference
                    </label>

                    <input
                        type="text"
                        name="reference"
                        maxlength="150"
                        placeholder="M-Pesa receipt, bank reference or cash receipt reference"
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none focus:border-blue-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
                    >

                    <p class="mt-1 text-xs text-slate-500">
                        Optional for cash and bank payments. Required for M-Pesa overpayments.
                    </p>
                </div>

                {{-- Notes --}}
                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                        Notes
                    </label>

                    <textarea
                        name="notes"
                        rows="3"
                        maxlength="2000"
                        placeholder="Additional payment information..."
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none focus:border-blue-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
                    ></textarea>
                </div>
            </div>
        </div>

        {{-- Confirmation --}}
        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5 dark:border-amber-900/50 dark:bg-amber-950/20">
            <div class="flex gap-3">
                <i data-lucide="alert-triangle" class="mt-0.5 h-5 w-5 shrink-0 text-amber-600"></i>

                <div>
                    <h3 class="text-sm font-semibold text-amber-900 dark:text-amber-200">
                        Immediate payment posting
                    </h3>

                    <p class="mt-1 text-sm text-amber-800 dark:text-amber-300">
                        The payment will be posted immediately. The loan portion will be allocated to outstanding instalments, while any excess will be deposited into the customer's active savings account.
                    </p>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
            <a
                href="{{ route('manual-repayments.index') }}"
                class="rounded-xl border border-slate-200 px-5 py-3 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
            >
                Cancel
            </a>

            <button
                type="submit"
                :disabled="!selectedLoan || !amount || Number(amount) <= 0 || !paymentMethod"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-700 px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-800 disabled:cursor-not-allowed disabled:opacity-50"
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
            loading: false,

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

            async searchCustomers() {
                this.selectedCustomer = null;
                this.selectedLoan = null;
                this.amount = '';
                this.paymentMethod = '';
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
            },

            selectLoan(loan) {
                this.selectedLoan = loan;
                this.amount = '';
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
