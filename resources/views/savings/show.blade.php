
@extends('layouts.app')

@section('title', 'Savings Account')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <a href="{{ route('savings.index') }}"
               class="mb-3 inline-flex items-center gap-2 text-sm font-semibold text-navy-600">
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
                Back to Savings
            </a>

            <h1 class="text-2xl font-extrabold text-slate-800 dark:text-white">
                Savings Account
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                {{ $savings->account_number }}
            </p>
        </div>

        @if($savings->status === 'active' && auth()->user()->can('manage savings'))
            <a href="{{ route('savings.deposit.create', $savings) }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl bg-navy-700 px-5 py-3 text-sm font-bold text-white hover:bg-navy-800">
                <i data-lucide="plus" class="h-4 w-4"></i>
                Record Deposit
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 gap-5 lg:grid-cols-3">

        <div class="rounded-2xl bg-gradient-to-br from-navy-800 to-navy-600 p-6 text-white shadow-soft lg:col-span-2">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-blue-100">
                        Available Savings Balance
                    </p>

                    <h2 class="mt-3 text-3xl font-extrabold tabular-nums sm:text-4xl">
                        KES {{ number_format((float) $savings->balance, 2) }}
                    </h2>
                </div>

                <div class="rounded-xl bg-white/10 p-3">
                    <i data-lucide="wallet" class="h-7 w-7"></i>
                </div>
            </div>

            <div class="mt-8 grid grid-cols-2 gap-4 border-t border-white/20 pt-5">
                <div>
                    <p class="text-xs text-blue-100">Account Number</p>
                    <p class="mt-1 font-bold">{{ $savings->account_number }}</p>
                </div>

                <div>
                    <p class="text-xs text-blue-100">Account Status</p>
                    <p class="mt-1 font-bold capitalize">{{ $savings->status }}</p>
                </div>
            </div>
        </div>

        <div class="app-card p-5">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                Customer Details
            </p>

            <h3 class="mt-4 text-lg font-extrabold text-slate-800 dark:text-white">
                {{ $savings->customer?->first_name }}
                {{ $savings->customer?->last_name }}
            </h3>

            <div class="mt-4 space-y-3 text-sm">
                <div>
                    <p class="text-xs text-slate-400">National ID</p>
                    <p class="font-semibold text-slate-700 dark:text-slate-200">
                        {{ $savings->customer?->national_id ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400">Phone Number</p>
                    <p class="font-semibold text-slate-700 dark:text-slate-200">
                        {{ $savings->customer?->phone ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400">Branch</p>
                    <p class="font-semibold text-slate-700 dark:text-slate-200">
                        {{ $savings->branch?->name ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400">Opened On</p>
                    <p class="font-semibold text-slate-700 dark:text-slate-200">
                        {{ $savings->opened_at?->format('d M Y') ?? '—' }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="app-card overflow-hidden">
        <div class="border-b border-slate-200 p-5 dark:border-slate-700">
            <h2 class="font-extrabold text-slate-800 dark:text-white">
                Savings Transactions
            </h2>
            <p class="mt-1 text-xs text-slate-500">
                Deposits, withdrawals and loan processing fee deductions.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500 dark:bg-slate-800">
                    <tr>
                        <th class="px-5 py-4">Transaction</th>
                        <th class="px-5 py-4">Type</th>
                        <th class="px-5 py-4">Method</th>
                        <th class="px-5 py-4">Amount</th>
                        <th class="px-5 py-4">Balance After</th>
                        <th class="px-5 py-4">Received By</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    @forelse($transactions as $transaction)
                        <tr>
                            <td class="px-5 py-4">
                                <p class="font-bold text-slate-800 dark:text-white">
                                    {{ $transaction->transaction_number }}
                                </p>
                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $transaction->created_at->format('d M Y, h:i A') }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                @php
                                    $typeLabels = [
                                        'deposit' => 'Deposit',
                                        'withdrawal' => 'Withdrawal',
                                        'loan_processing_fee' => 'Loan Fee',
                                    ];
                                @endphp

                                <span class="rounded-full px-3 py-1 text-xs font-bold
                                    {{ $transaction->type === 'deposit'
                                        ? 'bg-green-100 text-green-700'
                                        : 'bg-amber-100 text-amber-700' }}">
                                    {{ $typeLabels[$transaction->type] ?? ucfirst($transaction->type) }}
                                </span>
                            </td>

                            <td class="px-5 py-4 capitalize text-slate-600 dark:text-slate-300">
                                {{ $transaction->payment_method }}
                            </td>

                            <td class="px-5 py-4 font-extrabold tabular-nums
                                {{ $transaction->type === 'deposit'
                                    ? 'text-green-600'
                                    : 'text-red-600' }}">
                                {{ $transaction->type === 'deposit' ? '+' : '-' }}
                                KES {{ number_format((float) $transaction->amount, 2) }}
                            </td>

                            <td class="px-5 py-4 font-semibold tabular-nums text-slate-700 dark:text-white">
                                KES {{ number_format((float) $transaction->balance_after, 2) }}
                            </td>

                            <td class="px-5 py-4 text-slate-600 dark:text-slate-300">
                                {{ $transaction->receivedBy?->name ?? 'System' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-slate-500">
                                No savings transactions recorded yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($transactions->hasPages())
            <div class="border-t border-slate-200 p-5 dark:border-slate-700">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
