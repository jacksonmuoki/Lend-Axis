
@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl space-y-6">

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">
                Daraja Reconciliation
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Identify unmatched collections, failed payments and disbursements requiring investigation.
            </p>
        </div>

        <a href="{{ route('daraja.transactions.index') }}"
           class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50 dark:border-slate-600 dark:text-slate-300">
            All Transactions
        </a>
    </div>

    {{-- Reconciliation KPIs --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

        <div class="rounded-xl border border-amber-200 bg-white p-5 dark:border-amber-900 dark:bg-slate-900">
            <p class="text-sm text-slate-500">Suspense Transactions</p>
            <p class="mt-2 text-2xl font-bold text-amber-600">
                {{ number_format($stats['suspense_count']) }}
            </p>
            <p class="mt-1 text-xs text-slate-500">Collections requiring allocation review</p>
        </div>

        <div class="rounded-xl border border-amber-200 bg-white p-5 dark:border-amber-900 dark:bg-slate-900">
            <p class="text-sm text-slate-500">Suspense Amount</p>
            <p class="mt-2 text-2xl font-bold text-amber-600">
                KES {{ number_format($stats['suspense_amount'], 2) }}
            </p>
            <p class="mt-1 text-xs text-slate-500">Outstanding C2B suspense balances</p>
        </div>

        <div class="rounded-xl border border-orange-200 bg-white p-5 dark:border-orange-900 dark:bg-slate-900">
            <p class="text-sm text-slate-500">Under Review</p>
            <p class="mt-2 text-2xl font-bold text-orange-600">
                {{ number_format($stats['review_count']) }}
            </p>
            <p class="mt-1 text-xs text-slate-500">Transactions requiring investigation</p>
        </div>

        <div class="rounded-xl border border-blue-200 bg-white p-5 dark:border-blue-900 dark:bg-slate-900">
            <p class="text-sm text-slate-500">Unfinalised Disbursements</p>
            <p class="mt-2 text-2xl font-bold text-blue-600">
                {{ number_format($stats['unfinalised_count']) }}
            </p>
            <p class="mt-1 text-xs text-slate-500">Successful B2C payouts without finalised loans</p>
        </div>
    </div>

    {{-- Failed transactions --}}
    <div class="rounded-xl border border-red-200 bg-red-50 p-4 dark:border-red-900 dark:bg-red-950/20">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-red-800 dark:text-red-400">
                    Failed Transactions
                </h2>
                <p class="mt-1 text-sm text-red-700 dark:text-red-300">
                    These transactions have been marked failed by the callback service.
                </p>
            </div>

            <span class="rounded-full bg-red-100 px-3 py-1 text-sm font-bold text-red-700 dark:bg-red-900/40 dark:text-red-300">
                {{ number_format($stats['failed_count']) }}
            </span>
        </div>
    </div>

    {{-- Transactions needing attention --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-900">

        <div class="border-b border-slate-200 px-5 py-4 dark:border-slate-700">
            <h2 class="font-semibold text-slate-900 dark:text-white">
                Transactions Requiring Attention
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Review transaction details and callback responses before taking accounting action.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-700">

                <thead class="bg-slate-50 dark:bg-slate-800">
                    <tr class="text-left text-xs font-semibold uppercase text-slate-500">
                        <th class="px-5 py-3">Reference</th>
                        <th class="px-5 py-3">Customer</th>
                        <th class="px-5 py-3">Type</th>
                        <th class="px-5 py-3">Amount</th>
                        <th class="px-5 py-3">Suspense</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Issue</th>
                        <th class="px-5 py-3 text-right">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($transactions as $transaction)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50">

                            <td class="whitespace-nowrap px-5 py-4">
                                <p class="font-semibold text-slate-800 dark:text-white">
                                    {{ $transaction->provider_receipt ?: $transaction->local_reference }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $transaction->phone_number ?: '—' }}
                                </p>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <p class="font-medium text-slate-800 dark:text-white">
                                    {{ $transaction->customer
                                        ? trim($transaction->customer->first_name.' '.$transaction->customer->last_name)
                                        : 'Unmatched customer' }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    {{ $transaction->customer?->customer_number ?? $transaction->account_reference ?? '—' }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                {{ strtoupper($transaction->transaction_type) }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 font-semibold text-slate-800 dark:text-white">
                                KES {{ number_format($transaction->amount, 2) }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-amber-600">
                                KES {{ number_format($transaction->suspense_amount, 2) }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="rounded-full px-2.5 py-1 text-xs font-semibold
                                    {{ $transaction->status === 'failed'
                                        ? 'bg-red-100 text-red-700'
                                        : ($transaction->status === 'review'
                                            ? 'bg-orange-100 text-orange-700'
                                            : 'bg-amber-100 text-amber-700') }}">
                                    {{ ucfirst($transaction->status) }}
                                </span>
                            </td>

                            <td class="min-w-56 px-5 py-4 text-xs text-slate-500">
                                @if($transaction->status === 'suspense')
                                    {{ $transaction->result_description ?: 'Payment is not fully allocated.' }}
                                @elseif($transaction->status === 'review')
                                    {{ $transaction->result_description ?: 'Manual investigation required.' }}
                                @elseif($transaction->status === 'failed')
                                    {{ $transaction->result_description ?: 'Payment failed.' }}
                                @elseif($transaction->transaction_type === 'b2c' && !$transaction->loan_finalized_at)
                                    Successful payout awaiting loan finalisation.
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                <a href="{{ route('daraja.transactions.show', $transaction) }}"
                                   class="font-semibold text-blue-600 hover:text-blue-800 dark:text-blue-400">
                                    Investigate
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center text-slate-500">
                                No transactions currently require reconciliation.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-slate-200 px-5 py-4 dark:border-slate-700">
            {{ $transactions->links() }}
        </div>
    </div>

</div>
@endsection
