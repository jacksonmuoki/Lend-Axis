
@extends('layouts.app')

@section('title', 'Record Savings Deposit')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">

    <div>
        <a href="{{ route('savings.show', $savings) }}"
           class="mb-3 inline-flex items-center gap-2 text-sm font-semibold text-navy-600">
            <i data-lucide="arrow-left" class="h-4 w-4"></i>
            Back to Account
        </a>

        <h1 class="text-2xl font-extrabold text-slate-800 dark:text-white">
            Record Savings Deposit
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Record money received into the customer's savings account.
        </p>
    </div>

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="font-bold">Please correct the following errors:</p>
            <ul class="mt-2 list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="rounded-2xl bg-gradient-to-br from-navy-800 to-navy-600 p-6 text-white">
        <p class="text-sm text-blue-100">Current Available Balance</p>

        <h2 class="mt-2 text-3xl font-extrabold tabular-nums">
            KES {{ number_format((float) $savings->balance, 2) }}
        </h2>

        <div class="mt-5 border-t border-white/20 pt-4">
            <p class="text-xs text-blue-100">Customer</p>
            <p class="mt-1 font-bold">
                {{ $savings->customer?->first_name }}
                {{ $savings->customer?->last_name }}
            </p>
            <p class="mt-1 text-xs text-blue-100">
                {{ $savings->account_number }}
            </p>
        </div>
    </div>

    <form method="POST"
          action="{{ route('savings.deposit.store', $savings) }}"
          class="app-card space-y-5 p-6">
        @csrf

        <div>
            <label class="mb-2 block text-sm font-bold text-slate-700 dark:text-slate-200">
                Deposit Amount (KES) *
            </label>

            <input
                type="number"
                name="amount"
                min="0.01"
                step="0.01"
                value="{{ old('amount') }}"
                required
                placeholder="Enter amount"
                class="app-input"
            >
        </div>

        <div>
            <label class="mb-2 block text-sm font-bold text-slate-700 dark:text-slate-200">
                Payment Method *
            </label>

            <select name="payment_method" required class="app-input">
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

        <div>
            <label class="mb-2 block text-sm font-bold text-slate-700 dark:text-slate-200">
                Transaction Reference
            </label>

            <input
                type="text"
                name="reference"
                value="{{ old('reference') }}"
                maxlength="100"
                placeholder="M-Pesa code or bank reference"
                class="app-input"
            >

            <p class="mt-1 text-xs text-slate-400">
                Required for M-Pesa deposits.
            </p>
        </div>

        <div>
            <label class="mb-2 block text-sm font-bold text-slate-700 dark:text-slate-200">
                Notes
            </label>

            <textarea
                name="notes"
                rows="3"
                maxlength="1000"
                placeholder="Optional deposit description..."
                class="app-input"
            >{{ old('notes') }}</textarea>
        </div>

        <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-5 sm:flex-row sm:justify-end dark:border-slate-700">
            <a href="{{ route('savings.show', $savings) }}"
               class="rounded-xl border border-slate-200 px-6 py-3 text-center text-sm font-bold text-slate-600">
                Cancel
            </a>

            <button type="submit"
                onclick="return confirm('Confirm that you have received this deposit and want to record it?')"
                class="rounded-xl bg-navy-700 px-7 py-3 text-sm font-bold text-white hover:bg-navy-800">
                Confirm Deposit
            </button>
        </div>
    </form>

    <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
        <strong>Important:</strong> Only record a deposit after the money has actually been received. An M-Pesa reference entered manually is not proof of settlement.
    </div>
</div>
@endsection
