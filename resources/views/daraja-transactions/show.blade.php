
@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-6xl space-y-6">

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <a href="{{ route('daraja.transactions.index') }}"
               class="text-sm font-medium text-blue-600 hover:underline">
                ← Back to transactions
            </a>

            <h1 class="mt-2 text-2xl font-bold text-slate-900 dark:text-white">
                Transaction Details
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                {{ $transaction->local_reference }}
            </p>
        </div>

        <span class="inline-flex w-fit rounded-full px-4 py-2 text-sm font-semibold
            {{ $transaction->status === 'successful' ? 'bg-green-100 text-green-700' : ($transaction->status === 'failed' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">
            {{ ucfirst($transaction->status) }}
        </span>
    </div>

    {{-- Amount --}}
    <div class="rounded-xl bg-slate-900 p-6 text-white shadow-sm">
        <p class="text-sm text-slate-300">Transaction Amount</p>

        <h2 class="mt-2 text-3xl font-bold">
            {{ $transaction->currency }} {{ number_format($transaction->amount, 2) }}
        </h2>

        <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div>
                <p class="text-xs text-slate-400">Transaction Type</p>
                <p class="mt-1 font-semibold">
                    {{ strtoupper($transaction->transaction_type) }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-400">Direction</p>
                <p class="mt-1 font-semibold">
                    {{ ucfirst($transaction->direction) }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-400">Transaction Date</p>
                <p class="mt-1 font-semibold">
                    {{ $transaction->transacted_at?->format('d M Y H:i:s') ?? 'Not available' }}
                </p>
            </div>
        </div>
    </div>

    {{-- Allocation --}}
    @if($transaction->transaction_type === 'c2b')
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-700 dark:bg-slate-900">
                <p class="text-sm text-slate-500">Received</p>
                <p class="mt-2 text-xl font-bold text-slate-900 dark:text-white">
                    KES {{ number_format($transaction->amount, 2) }}
                </p>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-700 dark:bg-slate-900">
                <p class="text-sm text-slate-500">Allocated</p>
                <p class="mt-2 text-xl font-bold text-green-600">
                    KES {{ number_format($transaction->allocated_amount, 2) }}
                </p>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-700 dark:bg-slate-900">
                <p class="text-sm text-slate-500">Suspense</p>
                <p class="mt-2 text-xl font-bold text-amber-600">
                    KES {{ number_format($transaction->suspense_amount, 2) }}
                </p>
            </div>
        </div>
    @endif

    {{-- Transaction information --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

        <div class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-700 dark:bg-slate-900">
            <h2 class="mb-4 font-semibold text-slate-900 dark:text-white">
                Transaction Information
            </h2>

            <dl class="space-y-4 text-sm">
                @foreach([
                    'Local Reference' => $transaction->local_reference,
                    'Safaricom Receipt' => $transaction->provider_receipt,
                    'Conversation ID' => $transaction->conversation_id,
                    'Originator Conversation ID' => $transaction->originator_conversation_id,
                    'Account Reference' => $transaction->account_reference,
                    'Phone Number' => $transaction->phone_number,
                    'Result Code' => $transaction->result_code,
                    'Processed At' => $transaction->processed_at?->format('d M Y H:i:s'),
                ] as $label => $value)
                    <div class="flex flex-col justify-between gap-1 border-b border-slate-100 pb-3 dark:border-slate-800 sm:flex-row">
                        <dt class="text-slate-500">{{ $label }}</dt>
                        <dd class="break-all font-medium text-slate-800 dark:text-slate-200">
                            {{ $value ?: '—' }}
                        </dd>
                    </div>
                @endforeach
            </dl>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-700 dark:bg-slate-900">
            <h2 class="mb-4 font-semibold text-slate-900 dark:text-white">
                Customer and Loan Information
            </h2>

            <dl class="space-y-4 text-sm">
                <div>
                    <dt class="text-slate-500">Customer</dt>
                    <dd class="mt-1 font-medium text-slate-800 dark:text-white">
                        {{ $transaction->customer
                            ? trim($transaction->customer->first_name.' '.$transaction->customer->last_name)
                            : 'Unmatched customer' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-slate-500">Customer Number</dt>
                    <dd class="mt-1 font-medium text-slate-800 dark:text-white">
                        {{ $transaction->customer?->customer_number ?? '—' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-slate-500">Loan Number</dt>
                    <dd class="mt-1 font-medium text-slate-800 dark:text-white">
                        {{ $transaction->loan?->loan_number ?? 'Not linked' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-slate-500">Loan Application</dt>
                    <dd class="mt-1 font-medium text-slate-800 dark:text-white">
                        {{ $transaction->loan_application_id ?? '—' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-slate-500">Repayment ID</dt>
                    <dd class="mt-1 font-medium text-slate-800 dark:text-white">
                        {{ $transaction->loan_repayment_id ?? '—' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-slate-500">Initiated By</dt>
                    <dd class="mt-1 font-medium text-slate-800 dark:text-white">
                        {{ $transaction->initiatedBy?->name ?? 'System / Callback' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-slate-500">Loan Finalised At</dt>
                    <dd class="mt-1 font-medium text-slate-800 dark:text-white">
                        {{ $transaction->loan_finalized_at?->format('d M Y H:i:s') ?? 'Not finalised' }}
                    </dd>
                </div>
            </dl>
        </div>
    </div>

    {{-- Result description --}}
    <div class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-700 dark:bg-slate-900">
        <h2 class="font-semibold text-slate-900 dark:text-white">
            Processing Result
        </h2>

        <p class="mt-3 text-sm leading-6 text-slate-600 dark:text-slate-300">
            {{ $transaction->result_description ?: 'No processing description available.' }}
        </p>
    </div>

    {{-- Reconciliation history --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white dark:border-slate-700 dark:bg-slate-900">
        <div class="border-b border-slate-200 px-5 py-4 dark:border-slate-700">
            <h2 class="font-semibold text-slate-900 dark:text-white">
                Reconciliation History
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 dark:bg-slate-800">
                    <tr class="text-left text-xs uppercase text-slate-500">
                        <th class="px-5 py-3">Action</th>
                        <th class="px-5 py-3">Previous Status</th>
                        <th class="px-5 py-3">New Status</th>
                        <th class="px-5 py-3">Amount</th>
                        <th class="px-5 py-3">Performed By</th>
                        <th class="px-5 py-3">Date</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($transaction->reconciliationLogs as $log)
                        <tr>
                            <td class="px-5 py-4 font-medium text-slate-800 dark:text-white">
                                {{ ucfirst(str_replace('_', ' ', $log->action)) }}
                                @if($log->notes)
                                    <p class="mt-1 text-xs font-normal text-slate-500">
                                        {{ $log->notes }}
                                    </p>
                                @endif
                            </td>
                            <td class="px-5 py-4">{{ $log->previous_status ?? '—' }}</td>
                            <td class="px-5 py-4">{{ $log->new_status ?? '—' }}</td>
                            <td class="px-5 py-4">
                                {{ $log->amount !== null ? 'KES '.number_format((float)$log->amount, 2) : '—' }}
                            </td>
                            <td class="px-5 py-4">
                                {{ $log->performedBy?->name ?? 'System' }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-4">
                                {{ $log->created_at?->format('d M Y H:i') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-slate-500">
                                No reconciliation activity recorded.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Raw callback --}}
    <div class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-700 dark:bg-slate-900">
        <h2 class="font-semibold text-slate-900 dark:text-white">
            Safaricom Callback Payload
        </h2>

        <pre class="mt-4 max-h-96 overflow-auto rounded-lg bg-slate-950 p-4 text-xs text-green-300">{{ json_encode($transaction->callback_payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
    </div>

</div>
@endsection
