
@extends('layouts.app')

@section('title', 'M-Pesa Transaction Details')
@section('page-title', 'Transaction Details')
@section('page-description', 'M-Pesa payment information and reconciliation history')

@section('content')

@php
    $money = fn ($amount) => 'KES ' . number_format((float) $amount, 2);

    $isSuspense = $transaction->posting_status === 'unmatched';
@endphp

<div class="space-y-5 text-sm">

    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('mpesa-transactions.index') }}"
           class="text-blue-600 hover:underline font-semibold">
            ← Back to M-Pesa Transactions
        </a>

        <div class="flex gap-2">
            <span class="px-3 py-1 rounded-full text-xs font-bold
                {{ $transaction->status === 'successful' ? 'bg-green-100 text-green-700' : ($transaction->status === 'failed' ? 'bg-red-100 text-red-700' : 'bg-blue-100 text-blue-700') }}">
                {{ ucfirst($transaction->status) }}
            </span>

            <span class="px-3 py-1 rounded-full text-xs font-bold
                {{ $isSuspense ? 'bg-amber-100 text-amber-800' : ($transaction->posting_status === 'posted' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700') }}">
                {{ $isSuspense ? 'Suspense / Unmatched' : ucfirst($transaction->posting_status) }}
            </span>
        </div>
    </div>

    {{-- AMOUNT --}}
    <div class="bg-white border border-gray-200 rounded-lg p-5">
        <div class="text-xs text-gray-500 uppercase tracking-wide">Transaction Amount</div>
        <div class="text-3xl font-bold text-gray-900 mt-2">
            {{ $money($transaction->amount) }}
        </div>
        <div class="text-xs text-gray-500 mt-2">
            {{ strtoupper($transaction->currency) }} ·
            {{ ucfirst($transaction->direction) }} ·
            {{ strtoupper($transaction->provider) }}
        </div>
    </div>

    {{-- TRANSACTION INFORMATION --}}
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">

        <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
            <div class="px-4 py-3 bg-blue-50 border-b font-bold text-gray-800">
                Provider Transaction Information
            </div>

            <div class="p-4 space-y-3">
                @foreach([
                    'M-Pesa Receipt Number' => $transaction->mpesa_receipt_number,
                    'Provider Reference' => $transaction->provider_reference,
                    'Merchant Reference' => $transaction->merchant_reference,
                    'External Reference' => $transaction->external_reference,
                    'Account Reference' => $transaction->account_reference,
                    'Phone Number' => $transaction->phone_number,
                    'Transaction Type' => $transaction->transaction_type,
                    'Result Code' => $transaction->result_code,
                    'Result Description' => $transaction->result_description,
                    'Received At' => $transaction->received_at?->format('d M Y H:i:s'),
                    'Processed At' => $transaction->processed_at?->format('d M Y H:i:s'),
                    'Recorded At' => $transaction->created_at?->format('d M Y H:i:s'),
                ] as $label => $value)
                    <div class="grid grid-cols-2 gap-3 border-b border-gray-100 pb-2">
                        <div class="text-gray-500">{{ $label }}</div>
                        <div class="font-semibold text-gray-800 break-words">
                            {{ filled($value) ? $value : '—' }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
            <div class="px-4 py-3 bg-blue-50 border-b font-bold text-gray-800">
                Customer & Accounting Information
            </div>

            <div class="p-4 space-y-3">

                <div class="border-b border-gray-100 pb-3">
                    <div class="text-gray-500 text-xs">Customer</div>
                    <div class="font-semibold mt-1">
                        @if($transaction->customer)
                            {{ $transaction->customer->fullName ?? trim(($transaction->customer->first_name ?? '') . ' ' . ($transaction->customer->middle_name ?? '') . ' ' . ($transaction->customer->last_name ?? '')) }}
                        @else
                            <span class="text-amber-700">Customer not matched</span>
                        @endif
                    </div>
                    <div class="text-gray-500 text-xs mt-1">
                        {{ $transaction->customer?->customer_number ?? 'No customer number linked' }}
                    </div>
                </div>

                <div class="border-b border-gray-100 pb-3">
                    <div class="text-gray-500 text-xs">Loan</div>
                    <div class="font-semibold mt-1">
                        {{ $transaction->loan?->loan_number ?? 'No loan linked' }}
                    </div>
                </div>

                <div class="border-b border-gray-100 pb-3">
                    <div class="text-gray-500 text-xs">Loan Application</div>
                    <div class="font-semibold mt-1">
                        {{ $transaction->loanApplication?->application_number ?? ($transaction->loan_application_id ?? 'No application linked') }}
                    </div>
                </div>

                <div class="border-b border-gray-100 pb-3">
                    <div class="text-gray-500 text-xs">Savings Account</div>
                    <div class="font-semibold mt-1">
                        {{ $transaction->savingsAccount?->account_number ?? 'No savings account linked' }}
                    </div>
                </div>

                <div>
                    <div class="text-gray-500 text-xs">Posting Status</div>
                    <div class="font-semibold mt-1">
                        {{ ucfirst($transaction->posting_status) }}
                    </div>
                    @if($transaction->failure_reason)
                        <div class="text-red-600 mt-2">
                            {{ $transaction->failure_reason }}
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>

    {{-- RAW CALLBACK --}}
    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
        <div class="px-4 py-3 bg-gray-50 border-b font-bold text-gray-800">
            Original Provider Callback Payload
        </div>

        <div class="p-4">
            <pre class="text-xs whitespace-pre-wrap break-words overflow-x-auto bg-gray-950 text-green-300 rounded-lg p-4">{{ json_encode($transaction->raw_payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) ?: 'No callback payload stored.' }}</pre>
        </div>
    </div>

    @if($isSuspense)
        <div class="border border-amber-300 bg-amber-50 rounded-lg p-4">
            <div class="font-bold text-amber-900">This transaction is in suspense</div>
            <p class="text-amber-800 text-xs mt-1">
                The payment has not yet been allocated to a customer account, loan repayment or savings transaction.
                Do not manually change balances until the transaction has been verified and reconciled.
            </p>
        </div>
    @endif

</div>
@endsection
