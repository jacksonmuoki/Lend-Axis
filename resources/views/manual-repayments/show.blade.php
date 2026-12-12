
@extends('layouts.app')

@section('content')
@php
    $loan = $repayment->loan;
    $customer = $repayment->customer ?? $loan?->customer;
    $receiver = $repayment->receiver ?? $repayment->receivedBy;

    $statusStyles = [
        'posted' => 'bg-emerald-100 text-emerald-700',
        'pending' => 'bg-amber-100 text-amber-700',
        'reversed' => 'bg-red-100 text-red-700',
    ];

    $statusClass = $statusStyles[$repayment->status] ?? 'bg-gray-100 text-gray-700';
@endphp

<div class="mx-auto max-w-5xl space-y-6">

    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <a href="{{ route('manual-repayments.index') }}"
               class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-blue-600">
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
                Back to Manual Repayments
            </a>

            <h1 class="mt-3 text-2xl font-bold text-gray-900">
                Repayment Details
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Receipt: {{ $repayment->receipt_number }}
            </p>
        </div>

        <span class="rounded-full px-4 py-2 text-sm font-semibold {{ $statusClass }}">
            {{ ucfirst($repayment->status) }}
        </span>
    </div>

    {{-- Amount --}}
    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
        <p class="text-sm font-medium text-gray-500">Payment Amount</p>

        <h2 class="mt-2 text-3xl font-bold text-gray-900">
            {{ $repayment->currency ?? 'KES' }}
            {{ number_format((float) $repayment->amount, 2) }}
        </h2>

        <p class="mt-2 text-sm text-gray-500">
            Received on
            {{ $repayment->paid_at?->format('d M Y, h:i A') ?? $repayment->created_at?->format('d M Y, h:i A') }}
        </p>
    </div>

    {{-- Details --}}
    <div class="grid gap-6 md:grid-cols-2">

        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
            <h3 class="mb-5 font-semibold text-gray-900">Payment Information</h3>

            <dl class="space-y-4 text-sm">
                <div class="flex justify-between gap-4">
                    <dt class="text-gray-500">Receipt Number</dt>
                    <dd class="text-right font-medium text-gray-900">
                        {{ $repayment->receipt_number }}
                    </dd>
                </div>

                <div class="flex justify-between gap-4">
                    <dt class="text-gray-500">Payment Method</dt>
                    <dd class="font-medium text-gray-900">
                        {{ strtoupper($repayment->payment_method ?? 'N/A') }}
                    </dd>
                </div>

                <div class="flex justify-between gap-4">
                    <dt class="text-gray-500">Reference</dt>
                    <dd class="font-medium text-gray-900">
                        {{ $repayment->reference ?: 'N/A' }}
                    </dd>
                </div>

                <div class="flex justify-between gap-4">
                    <dt class="text-gray-500">Received By</dt>
                    <dd class="font-medium text-gray-900">
                        {{ $receiver?->name ?? 'System' }}
                    </dd>
                </div>

                <div class="flex justify-between gap-4">
                    <dt class="text-gray-500">Recorded At</dt>
                    <dd class="font-medium text-gray-900">
                        {{ $repayment->created_at?->format('d M Y, h:i A') }}
                    </dd>
                </div>
            </dl>
        </div>

        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
            <h3 class="mb-5 font-semibold text-gray-900">Customer Information</h3>

            <dl class="space-y-4 text-sm">
                <div class="flex justify-between gap-4">
                    <dt class="text-gray-500">Customer</dt>
                    <dd class="text-right font-medium text-gray-900">
                        {{ $customer?->first_name }}
                        {{ $customer?->middle_name }}
                        {{ $customer?->last_name }}
                    </dd>
                </div>

                <div class="flex justify-between gap-4">
                    <dt class="text-gray-500">Customer Number</dt>
                    <dd class="font-medium text-gray-900">
                        {{ $customer?->customer_number ?? 'N/A' }}
                    </dd>
                </div>

                <div class="flex justify-between gap-4">
                    <dt class="text-gray-500">Phone</dt>
                    <dd class="font-medium text-gray-900">
                        {{ $customer?->phone_number ?? 'N/A' }}
                    </dd>
                </div>

                <div class="flex justify-between gap-4">
                    <dt class="text-gray-500">Loan Number</dt>
                    <dd class="font-medium text-gray-900">
                        {{ $loan?->loan_number ?? 'N/A' }}
                    </dd>
                </div>
            </dl>
        </div>
    </div>

    {{-- Allocation --}}
    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
        <h3 class="mb-5 font-semibold text-gray-900">Repayment Allocation</h3>

        @if($repayment->allocations && $repayment->allocations->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="border-b text-left text-gray-500">
                            <th class="px-3 py-3">Schedule</th>
                            <th class="px-3 py-3">Principal</th>
                            <th class="px-3 py-3">Interest</th>
                            <th class="px-3 py-3 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($repayment->allocations as $allocation)
                            <tr class="border-b last:border-0">
                                <td class="px-3 py-3 text-gray-700">
                                    {{ $allocation->schedule?->due_date?->format('d M Y')
                                        ?? $allocation->loanRepaymentSchedule?->due_date?->format('d M Y')
                                        ?? 'N/A' }}
                                </td>
                                <td class="px-3 py-3">
                                    KES {{ number_format((float) ($allocation->principal_amount ?? 0), 2) }}
                                </td>
                                <td class="px-3 py-3">
                                    KES {{ number_format((float) ($allocation->interest_amount ?? 0), 2) }}
                                </td>
                                <td class="px-3 py-3 text-right font-semibold">
                                    KES {{ number_format((float) ($allocation->amount ?? $allocation->allocated_amount ?? 0), 2) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-sm text-gray-500">
                No repayment allocation records found.
            </p>
        @endif
    </div>

    {{-- Notes --}}
    @if($repayment->notes)
        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
            <h3 class="mb-2 font-semibold text-gray-900">Notes</h3>
            <p class="text-sm text-gray-600">{{ $repayment->notes }}</p>
        </div>
    @endif

</div>
@endsection
