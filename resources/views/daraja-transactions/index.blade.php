
@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl space-y-6">

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">
                Daraja Transactions
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Monitor Safaricom C2B collections and B2C disbursements.
            </p>
        </div>

        <a href="{{ route('daraja.reconciliation') }}"
           class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
            Reconciliation
        </a>
    </div>

    {{-- Statistics --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

        @php
            $cards = [
                ['label' => 'Total Transactions', 'value' => number_format($stats['total']), 'icon' => 'layers'],
                ['label' => 'Successful', 'value' => number_format($stats['successful']), 'icon' => 'check-circle'],
                ['label' => 'Suspense', 'value' => number_format($stats['suspense']), 'icon' => 'alert-circle'],
                ['label' => 'Under Review', 'value' => number_format($stats['review']), 'icon' => 'clock'],
            ];
        @endphp

        @foreach($cards as $card)
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700 dark:bg-slate-900">
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
                    {{ $card['label'] }}
                </p>
                <p class="mt-2 text-2xl font-bold text-slate-900 dark:text-white">
                    {{ $card['value'] }}
                </p>
            </div>
        @endforeach
    </div>

    {{-- Financial summary --}}
    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-700 dark:bg-slate-900">
            <p class="text-sm text-slate-500">Successful Collections</p>
            <p class="mt-2 text-xl font-bold text-slate-900 dark:text-white">
                KES {{ number_format($stats['incoming'], 2) }}
            </p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-700 dark:bg-slate-900">
            <p class="text-sm text-slate-500">Successful Disbursements</p>
            <p class="mt-2 text-xl font-bold text-slate-900 dark:text-white">
                KES {{ number_format($stats['outgoing'], 2) }}
            </p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-700 dark:bg-slate-900">
            <p class="text-sm text-slate-500">C2B Amount in Suspense</p>
            <p class="mt-2 text-xl font-bold text-amber-600">
                KES {{ number_format($stats['suspense_amount'], 2) }}
            </p>
        </div>
    </div>

    {{-- Filters --}}
    <form method="GET" action="{{ route('daraja.transactions.index') }}"
          class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700 dark:bg-slate-900">

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-6">

            <div class="lg:col-span-2">
                <label class="mb-1 block text-sm font-medium text-slate-600 dark:text-slate-300">
                    Search
                </label>
                <input type="text" name="search"
                       value="{{ $filters['search'] ?? '' }}"
                       placeholder="Receipt, phone, customer, loan..."
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-600 dark:bg-slate-800 dark:text-white">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-slate-600 dark:text-slate-300">
                    Status
                </label>
                <select name="status"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-600 dark:bg-slate-800 dark:text-white">
                    @foreach(['all', 'successful', 'suspense', 'review', 'failed', 'pending'] as $status)
                        <option value="{{ $status }}" @selected(($filters['status'] ?? 'all') === $status)>
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-slate-600 dark:text-slate-300">
                    Type
                </label>
                <select name="transaction_type"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-600 dark:bg-slate-800 dark:text-white">
                    <option value="all">All Types</option>
                    <option value="c2b" @selected(($filters['transaction_type'] ?? 'all') === 'c2b')>C2B Collection</option>
                    <option value="b2c" @selected(($filters['transaction_type'] ?? 'all') === 'b2c')>B2C Disbursement</option>
                </select>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-slate-600 dark:text-slate-300">
                    From
                </label>
                <input type="date" name="from"
                       value="{{ $filters['from'] ?? '' }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-600 dark:bg-slate-800 dark:text-white">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-slate-600 dark:text-slate-300">
                    To
                </label>
                <input type="date" name="to"
                       value="{{ $filters['to'] ?? '' }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-600 dark:bg-slate-800 dark:text-white">
            </div>
        </div>

        <div class="mt-4 flex flex-wrap gap-2">
            <button type="submit"
                    class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                Apply Filters
            </button>

            <a href="{{ route('daraja.transactions.index') }}"
               class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50 dark:border-slate-600 dark:text-slate-300 dark:hover:bg-slate-800">
                Reset
            </a>
        </div>
    </form>

    {{-- Transactions table --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-900">

        <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4 dark:border-slate-700">
            <h2 class="font-semibold text-slate-900 dark:text-white">
                Transaction Records
            </h2>
            <span class="text-sm text-slate-500">
                {{ $transactions->total() }} records
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-700">

                <thead class="bg-slate-50 dark:bg-slate-800">
                    <tr class="text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <th class="px-5 py-3">Reference</th>
                        <th class="px-5 py-3">Customer</th>
                        <th class="px-5 py-3">Type</th>
                        <th class="px-5 py-3">Amount</th>
                        <th class="px-5 py-3">Allocated</th>
                        <th class="px-5 py-3">Suspense</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Date</th>
                        <th class="px-5 py-3 text-right">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($transactions as $transaction)
                        @php
                            $statusClasses = [
                                'successful' => 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400',
                                'suspense' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400',
                                'review' => 'bg-orange-100 text-orange-700 dark:bg-orange-900/30 dark:text-orange-400',
                                'failed' => 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400',
                                'pending' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400',
                            ];

                            $statusClass = $statusClasses[$transaction->status] ?? 'bg-slate-100 text-slate-600';
                        @endphp

                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50">
                            <td class="whitespace-nowrap px-5 py-4">
                                <p class="font-semibold text-slate-800 dark:text-white">
                                    {{ $transaction->provider_receipt ?: $transaction->local_reference }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $transaction->phone_number ?: 'No phone' }}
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

                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="font-medium text-slate-700 dark:text-slate-300">
                                    {{ strtoupper($transaction->transaction_type) }}
                                </span>
                                <p class="text-xs text-slate-500">
                                    {{ ucfirst($transaction->direction) }}
                                </p>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 font-semibold text-slate-800 dark:text-white">
                                KES {{ number_format($transaction->amount, 2) }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-slate-600 dark:text-slate-300">
                                KES {{ number_format($transaction->allocated_amount, 2) }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-amber-600">
                                KES {{ number_format($transaction->suspense_amount, 2) }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusClass }}">
                                    {{ ucfirst($transaction->status) }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-slate-600 dark:text-slate-300">
                                {{ $transaction->transacted_at?->format('d M Y H:i') ?? $transaction->created_at?->format('d M Y H:i') }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                <a href="{{ route('daraja.transactions.show', $transaction) }}"
                                   class="font-semibold text-blue-600 hover:text-blue-800 dark:text-blue-400">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-5 py-12 text-center text-slate-500">
                                No Daraja transactions found.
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
