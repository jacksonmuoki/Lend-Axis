
@extends('layouts.app')

@section('title', 'M-Pesa Transactions')
@section('page-title', 'M-Pesa Transactions')
@section('page-description', 'Collections, disbursements and payment reconciliation')

@section('content')

@php
    $money = fn ($amount) => 'KES ' . number_format((float) $amount, 2);

    $statusStyles = [
        'successful' => 'bg-green-100 text-green-700',
        'pending' => 'bg-blue-100 text-blue-700',
        'received' => 'bg-blue-100 text-blue-700',
        'failed' => 'bg-red-100 text-red-700',
    ];

    $postingStyles = [
        'posted' => 'bg-green-100 text-green-700',
        'unmatched' => 'bg-amber-100 text-amber-800',
        'pending' => 'bg-blue-100 text-blue-700',
        'failed' => 'bg-red-100 text-red-700',
        'reversed' => 'bg-gray-200 text-gray-700',
    ];
@endphp

<div class="space-y-5 text-sm">

    {{-- SUMMARY --}}
    <div class="grid grid-cols-2 md:grid-cols-4 xl:grid-cols-7 gap-3">

        @foreach ([
            ['Total Transactions', $stats['total'], 'all'],
            ['Successful', $stats['successful'], 'successful'],
            ['Suspense', $stats['suspense'], 'suspense'],
            ['Pending', $stats['pending'], 'pending'],
            ['Posted', $stats['posted'], 'posted'],
            ['Failed', $stats['failed'], 'failed'],
            ['Reversed', $stats['reversed'], 'reversed'],
        ] as [$label, $value, $filter])
            <a href="{{ route('mpesa-transactions.index', ['status' => $filter]) }}"
               class="bg-white border border-gray-200 rounded-lg p-3 hover:border-blue-400 transition">
                <div class="text-xs text-gray-500">{{ $label }}</div>
                <div class="text-xl font-bold text-gray-900 mt-1">
                    {{ number_format($value) }}
                </div>
            </a>
        @endforeach

    </div>

    {{-- COLLECTION TOTAL --}}
    <div class="bg-white border border-gray-200 rounded-lg p-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <div class="text-xs text-gray-500 uppercase tracking-wide">
                Successful M-Pesa Collections
            </div>
            <div class="text-2xl font-bold text-gray-900 mt-1">
                {{ $money($stats['collections']) }}
            </div>
        </div>

        <div class="text-xs text-gray-500">
            All recorded successful collection transactions
        </div>
    </div>

    {{-- FILTERS --}}
    <div class="bg-white border border-gray-200 rounded-lg p-4">
        <form method="GET" action="{{ route('mpesa-transactions.index') }}"
              class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-6 gap-3">

            <div class="xl:col-span-2">
                <label class="block text-xs font-semibold text-gray-600 mb-1">
                    Search transactions
                </label>
                <input type="text" name="search"
                       value="{{ $filters['search'] ?? '' }}"
                       placeholder="Receipt, customer, phone, loan..."
                       class="w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Status</label>
                <select name="status" class="w-full rounded-md border-gray-300 text-sm">
                    @foreach ([
                        'all' => 'All statuses',
                        'successful' => 'Successful',
                        'suspense' => 'Suspense / Unmatched',
                        'pending' => 'Pending',
                        'posted' => 'Posted',
                        'failed' => 'Failed',
                        'reversed' => 'Reversed',
                    ] as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['status'] ?? 'all') === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Direction</label>
                <select name="direction" class="w-full rounded-md border-gray-300 text-sm">
                    <option value="all">All directions</option>
                    <option value="collection" @selected(($filters['direction'] ?? '') === 'collection')>Collections</option>
                    <option value="disbursement" @selected(($filters['direction'] ?? '') === 'disbursement')>Disbursements</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">From</label>
                <input type="date" name="from" value="{{ $filters['from'] ?? '' }}"
                       class="w-full rounded-md border-gray-300 text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">To</label>
                <input type="date" name="to" value="{{ $filters['to'] ?? '' }}"
                       class="w-full rounded-md border-gray-300 text-sm">
            </div>

            <div class="md:col-span-2 xl:col-span-6 flex gap-2">
                <button class="px-4 py-2 rounded-md bg-blue-600 text-white font-semibold hover:bg-blue-700">
                    Apply Filters
                </button>

                <a href="{{ route('mpesa-transactions.index') }}"
                   class="px-4 py-2 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- TRANSACTIONS TABLE --}}
    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">

        <div class="p-4 border-b border-gray-200 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-gray-800">Transaction Register</h3>
                <p class="text-xs text-gray-500 mt-1">
                    {{ $transactions->total() }} records found
                </p>
            </div>
            <span class="text-xs text-gray-500">Latest transactions first</span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-[1500px] w-full text-xs border-collapse">

                <thead class="bg-blue-50 text-gray-700 uppercase">
                    <tr>
                        @foreach ([
                            'Date & Time',
                            'Direction',
                            'M-Pesa Receipt',
                            'Customer',
                            'Phone Number',
                            'Account Reference',
                            'Loan Number',
                            'Amount',
                            'Provider Status',
                            'Reconciliation',
                            'Provider',
                            'Action',
                        ] as $heading)
                            <th class="px-3 py-3 text-left font-bold border border-gray-200 whitespace-nowrap">
                                {{ $heading }}
                            </th>
                        @endforeach
                    </tr>
                </thead>

                <tbody class="text-gray-700">
                    @forelse($transactions as $transaction)
                        <tr class="hover:bg-blue-50/40">
                            <td class="px-3 py-2 border border-gray-200 whitespace-nowrap">
                                {{ $transaction->created_at?->format('d M Y H:i') }}
                            </td>

                            <td class="px-3 py-2 border border-gray-200">
                                {{ ucfirst($transaction->direction) }}
                            </td>

                            <td class="px-3 py-2 border border-gray-200 font-semibold whitespace-nowrap">
                                {{ $transaction->mpesa_receipt_number ?: $transaction->provider_reference ?: '—' }}
                            </td>

                            <td class="px-3 py-2 border border-gray-200">
                                @if($transaction->customer)
                                    {{ $transaction->customer->full_name ?? trim(($transaction->customer->first_name ?? '') . ' ' . ($transaction->customer->last_name ?? '')) }}
                                    <div class="text-gray-400">
                                        {{ $transaction->customer->customer_number ?? '' }}
                                    </div>
                                @else
                                    <span class="text-amber-700">Unmatched</span>
                                @endif
                            </td>

                            <td class="px-3 py-2 border border-gray-200 whitespace-nowrap">
                                {{ $transaction->phone_number ?: '—' }}
                            </td>

                            <td class="px-3 py-2 border border-gray-200">
                                {{ $transaction->account_reference ?: $transaction->external_reference ?: '—' }}
                            </td>

                            <td class="px-3 py-2 border border-gray-200">
                                {{ $transaction->loan?->loan_number ?? '—' }}
                            </td>

                            <td class="px-3 py-2 border border-gray-200 text-right font-semibold whitespace-nowrap">
                                {{ $money($transaction->amount) }}
                            </td>

                            <td class="px-3 py-2 border border-gray-200">
                                <span class="inline-flex px-2 py-1 rounded-full font-semibold {{ $statusStyles[$transaction->status] ?? 'bg-gray-100 text-gray-700' }}">
                                    {{ ucfirst($transaction->status) }}
                                </span>
                            </td>

                            <td class="px-3 py-2 border border-gray-200">
                                @if($transaction->posting_status === 'unmatched')
                                    <span class="inline-flex px-2 py-1 rounded-full bg-amber-100 text-amber-800 font-semibold">
                                        Suspense
                                    </span>
                                @else
                                    <span class="inline-flex px-2 py-1 rounded-full font-semibold {{ $postingStyles[$transaction->posting_status] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ ucfirst($transaction->posting_status) }}
                                    </span>
                                @endif
                            </td>

                            <td class="px-3 py-2 border border-gray-200">
                                {{ strtoupper($transaction->provider) }}
                            </td>

                            <td class="px-3 py-2 border border-gray-200">
                                <a href="{{ route('mpesa-transactions.show', $transaction) }}"
                                   class="text-blue-600 font-semibold hover:underline">
                                    View details
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="px-4 py-12 text-center text-gray-500">
                                No M-Pesa transactions found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="p-4 border-t border-gray-200">
            {{ $transactions->links() }}
        </div>
    </div>

</div>
@endsection
