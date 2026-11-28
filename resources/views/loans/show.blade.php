
@extends('layouts.app')

@section('content')
@php
    $money = fn ($value) => 'KES ' . number_format((float) ($value ?? 0), 2);

    $customer = $loan->customer;
    $product = $loan->product;
    $branch = $loan->branch;
    $application = $loan->application;
    $disbursement = $loan->disbursement;

    $customerName = $customer?->full_name
        ?? trim(($customer?->first_name ?? '') . ' ' . ($customer?->last_name ?? ''));

    $paid = (float) $scheduleSummary['total_paid'];
    $totalRepayable = (float) $loan->total_repayable;
    $progress = $totalRepayable > 0
        ? min(100, ($paid / $totalRepayable) * 100)
        : 0;

    $statusStyles = [
        'active' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
        'completed' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
        'written_off' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
        'closed' => 'bg-slate-100 text-slate-600 ring-slate-500/20',
    ];

    $loanStatus = $loan->status ?? 'unknown';
    $loanStatusStyle = $statusStyles[$loanStatus]
        ?? 'bg-slate-100 text-slate-600 ring-slate-500/20';
@endphp

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
        <div>
            <a href="{{ route('loans.index') }}"
               class="mb-3 inline-flex items-center gap-2 text-sm font-bold text-[#66758a] hover:text-[#1f5fa8]">
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
                Back to loans
            </a>

            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-2xl font-extrabold text-[#14233a]">
                    {{ $loan->loan_number }}
                </h1>

                <span class="inline-flex rounded-full px-3 py-1 text-xs font-extrabold capitalize ring-1 ring-inset {{ $loanStatusStyle }}">
                    {{ str_replace('_', ' ', $loanStatus) }}
                </span>

                @if($overdueSchedules->isNotEmpty() && $loan->status === 'active')
                    <span class="inline-flex rounded-full bg-rose-50 px-3 py-1 text-xs font-extrabold text-rose-700 ring-1 ring-inset ring-rose-600/20">
                        Has overdue instalments
                    </span>
                @endif
            </div>

            <p class="mt-1 text-sm text-[#66758a]">
                Loan account details and repayment history.
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('disbursements.index') }}"
               class="inline-flex min-h-10 items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 text-sm font-bold text-slate-700 hover:bg-slate-50">
                <i data-lucide="wallet" class="h-4 w-4"></i>
                Disbursements
            </a>
        </div>
    </div>

    {{-- Main balance cards --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-[22px] border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-semibold text-[#66758a]">Principal disbursed</p>
            <p class="mt-3 text-2xl font-extrabold text-[#14233a]">
                {{ $money($loan->principal_amount) }}
            </p>
            <p class="mt-1 text-xs text-[#66758a]">Original loan principal</p>
        </div>

        <div class="rounded-[22px] border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-semibold text-[#66758a]">Total repayable</p>
            <p class="mt-3 text-2xl font-extrabold text-[#14233a]">
                {{ $money($loan->total_repayable) }}
            </p>
            <p class="mt-1 text-xs text-[#66758a]">Principal plus interest</p>
        </div>

        <div class="rounded-[22px] border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-semibold text-[#66758a]">Total collected</p>
            <p class="mt-3 text-2xl font-extrabold text-emerald-700">
                {{ $money($scheduleSummary['total_paid']) }}
            </p>
            <p class="mt-1 text-xs text-[#66758a]">Payments allocated to instalments</p>
        </div>

        <div class="rounded-[22px] border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-semibold text-[#66758a]">Outstanding balance</p>
            <p class="mt-3 text-2xl font-extrabold text-amber-700">
                {{ $money($loan->outstanding_balance) }}
            </p>
            <p class="mt-1 text-xs text-[#66758a]">Current loan balance</p>
        </div>
    </div>

    {{-- Repayment progress --}}
    <div class="rounded-[22px] border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <h2 class="font-extrabold text-[#14233a]">Repayment progress</h2>
                <p class="mt-1 text-sm text-[#66758a]">
                    Collected amount compared with the total scheduled repayment.
                </p>
            </div>
            <p class="text-2xl font-extrabold text-[#1f5fa8]">
                {{ number_format($progress, 1) }}%
            </p>
        </div>

        <div class="mt-5 h-3 overflow-hidden rounded-full bg-slate-100">
            <div class="h-full rounded-full bg-[#1f8a5b]"
                 style="width: {{ $progress }}%"></div>
        </div>

        <div class="mt-3 flex flex-wrap justify-between gap-2 text-xs text-[#66758a]">
            <span>Collected: {{ $money($scheduleSummary['total_paid']) }}</span>
            <span>Remaining scheduled: {{ $money($scheduleSummary['remaining']) }}</span>
        </div>
    </div>

    {{-- Customer and loan details --}}
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">

        <section class="rounded-[22px] border border-slate-200 bg-white p-5 shadow-sm">
            <div class="mb-5 flex items-center gap-3">
                <span class="rounded-xl bg-blue-50 p-2.5 text-[#1f5fa8]">
                    <i data-lucide="user-round" class="h-5 w-5"></i>
                </span>
                <div>
                    <h2 class="font-extrabold text-[#14233a]">Customer information</h2>
                    <p class="text-xs text-[#66758a]">Borrower account details</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <p class="text-xs font-semibold text-[#66758a]">Customer name</p>
                    <p class="mt-1 text-sm font-bold text-[#14233a]">
                        {{ $customerName ?: '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold text-[#66758a]">Phone number</p>
                    <p class="mt-1 text-sm font-bold text-[#14233a]">
                        {{ $customer?->phone ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold text-[#66758a]">National ID</p>
                    <p class="mt-1 text-sm font-bold text-[#14233a]">
                        {{ $customer?->national_id ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold text-[#66758a]">Customer number</p>
                    <p class="mt-1 text-sm font-bold text-[#14233a]">
                        {{ $customer?->customer_number ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold text-[#66758a]">Customer status</p>
                    <p class="mt-1 text-sm font-bold capitalize text-[#14233a]">
                        {{ $customer?->status ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold text-[#66758a]">Loan officer</p>
                    <p class="mt-1 text-sm font-bold text-[#14233a]">
                        {{ $loan->loanOfficer?->name ?? '—' }}
                    </p>
                </div>
            </div>
        </section>

        <section class="rounded-[22px] border border-slate-200 bg-white p-5 shadow-sm">
            <div class="mb-5 flex items-center gap-3">
                <span class="rounded-xl bg-indigo-50 p-2.5 text-indigo-700">
                    <i data-lucide="landmark" class="h-5 w-5"></i>
                </span>
                <div>
                    <h2 class="font-extrabold text-[#14233a]">Organisational details</h2>
                    <p class="text-xs text-[#66758a]">Loan ownership and responsible office</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <p class="text-xs font-semibold text-[#66758a]">Region</p>
                    <p class="mt-1 text-sm font-bold text-[#14233a]">
                        {{ $branch?->area?->region?->name ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold text-[#66758a]">Area</p>
                    <p class="mt-1 text-sm font-bold text-[#14233a]">
                        {{ $branch?->area?->name ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold text-[#66758a]">Branch</p>
                    <p class="mt-1 text-sm font-bold text-[#14233a]">
                        {{ $branch?->name ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold text-[#66758a]">Branch code</p>
                    <p class="mt-1 text-sm font-bold text-[#14233a]">
                        {{ $branch?->code ?? '—' }}
                    </p>
                </div>
            </div>
        </section>
    </div>

    {{-- Loan terms --}}
    <section class="rounded-[22px] border border-slate-200 bg-white p-5 shadow-sm">
        <div class="mb-5 flex items-center gap-3">
            <span class="rounded-xl bg-teal-50 p-2.5 text-teal-700">
                <i data-lucide="file-text" class="h-5 w-5"></i>
            </span>
            <div>
                <h2 class="font-extrabold text-[#14233a]">Loan terms and calculation</h2>
                <p class="text-xs text-[#66758a]">Approved loan structure and repayment terms</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <p class="text-xs font-semibold text-[#66758a]">Loan product</p>
                <p class="mt-1 text-sm font-bold text-[#14233a]">{{ $product?->name ?? '—' }}</p>
            </div>

            <div>
                <p class="text-xs font-semibold text-[#66758a]">Interest rate</p>
                <p class="mt-1 text-sm font-bold text-[#14233a]">
                    {{ number_format((float) $loan->interest_rate, 2) }}%
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold text-[#66758a]">Interest method</p>
                <p class="mt-1 text-sm font-bold capitalize text-[#14233a]">
                    {{ str_replace('_', ' ', $loan->interest_method) }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold text-[#66758a]">Interest rate basis</p>
                <p class="mt-1 text-sm font-bold capitalize text-[#14233a]">
                    {{ $loan->interest_rate_basis }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold text-[#66758a]">Repayment frequency</p>
                <p class="mt-1 text-sm font-bold capitalize text-[#14233a]">
                    {{ $loan->repayment_frequency }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold text-[#66758a]">Repayment term</p>
                <p class="mt-1 text-sm font-bold text-[#14233a]">
                    {{ $loan->repayment_term }}
                    {{ ucfirst($loan->repayment_frequency) }} instalments
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold text-[#66758a]">Total interest</p>
                <p class="mt-1 text-sm font-bold text-[#14233a]">
                    {{ $money($loan->total_interest) }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold text-[#66758a]">Instalment amount</p>
                <p class="mt-1 text-sm font-bold text-[#14233a]">
                    {{ $money($loan->installment_amount) }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold text-[#66758a]">First payment date</p>
                <p class="mt-1 text-sm font-bold text-[#14233a]">
                    {{ $loan->first_payment_date?->format('d M Y') ?? '—' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold text-[#66758a]">Maturity date</p>
                <p class="mt-1 text-sm font-bold text-[#14233a]">
                    {{ $loan->maturity_date?->format('d M Y') ?? '—' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold text-[#66758a]">Disbursement date</p>
                <p class="mt-1 text-sm font-bold text-[#14233a]">
                    {{ $loan->disbursed_at?->format('d M Y, H:i') ?? '—' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold text-[#66758a]">Loan created</p>
                <p class="mt-1 text-sm font-bold text-[#14233a]">
                    {{ $loan->created_at?->format('d M Y') ?? '—' }}
                </p>
            </div>
        </div>

        <div class="mt-6 grid grid-cols-1 gap-3 border-t border-slate-100 pt-5 sm:grid-cols-3">
            <div class="rounded-xl bg-slate-50 p-4">
                <p class="text-xs font-semibold text-[#66758a]">Outstanding principal</p>
                <p class="mt-1 text-lg font-extrabold text-[#14233a]">
                    {{ $money($loan->outstanding_principal) }}
                </p>
            </div>

            <div class="rounded-xl bg-slate-50 p-4">
                <p class="text-xs font-semibold text-[#66758a]">Outstanding interest</p>
                <p class="mt-1 text-lg font-extrabold text-[#14233a]">
                    {{ $money($loan->outstanding_interest) }}
                </p>
            </div>

            <div class="rounded-xl bg-slate-50 p-4">
                <p class="text-xs font-semibold text-[#66758a]">Outstanding total</p>
                <p class="mt-1 text-lg font-extrabold text-amber-700">
                    {{ $money($loan->outstanding_balance) }}
                </p>
            </div>
        </div>
    </section>

    {{-- Disbursement --}}
    <section class="rounded-[22px] border border-slate-200 bg-white p-5 shadow-sm">
        <div class="mb-5 flex items-center gap-3">
            <span class="rounded-xl bg-emerald-50 p-2.5 text-emerald-700">
                <i data-lucide="banknote" class="h-5 w-5"></i>
            </span>
            <div>
                <h2 class="font-extrabold text-[#14233a]">Disbursement record</h2>
                <p class="text-xs text-[#66758a]">Actual release of loan funds</p>
            </div>
        </div>

        @if($disbursement)
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <p class="text-xs font-semibold text-[#66758a]">Disbursed amount</p>
                    <p class="mt-1 text-lg font-extrabold text-emerald-700">
                        {{ $money($disbursement->amount) }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold text-[#66758a]">Payment method</p>
                    <p class="mt-1 text-sm font-bold capitalize text-[#14233a]">
                        {{ $disbursement->payment_method }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold text-[#66758a]">Reference</p>
                    <p class="mt-1 break-all text-sm font-bold text-[#14233a]">
                        {{ $disbursement->reference ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold text-[#66758a]">Released by</p>
                    <p class="mt-1 text-sm font-bold text-[#14233a]">
                        {{ $disbursement->disbursedBy?->name ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold text-[#66758a]">Release date</p>
                    <p class="mt-1 text-sm font-bold text-[#14233a]">
                        {{ $disbursement->disbursed_at?->format('d M Y, H:i') ?? '—' }}
                    </p>
                </div>

                <div class="sm:col-span-2 lg:col-span-3">
                    <p class="text-xs font-semibold text-[#66758a]">Notes</p>
                    <p class="mt-1 text-sm text-slate-700">
                        {{ $disbursement->notes ?: 'No disbursement notes recorded.' }}
                    </p>
                </div>
            </div>
        @else
            <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-6 text-center">
                <p class="text-sm font-bold text-slate-600">No disbursement record found.</p>
                <p class="mt-1 text-xs text-slate-500">
                    This loan does not currently have a linked disbursement record.
                </p>
            </div>
        @endif
    </section>

    {{-- Repayment summary --}}
    <section class="rounded-[22px] border border-slate-200 bg-white p-5 shadow-sm">
        <div class="mb-5">
            <h2 class="font-extrabold text-[#14233a]">Repayment summary</h2>
            <p class="mt-1 text-sm text-[#66758a]">
                Performance based on the loan repayment schedule.
            </p>
        </div>

        <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
            <div class="rounded-xl bg-slate-50 p-4">
                <p class="text-xs font-semibold text-[#66758a]">Total instalments</p>
                <p class="mt-2 text-2xl font-extrabold text-[#14233a]">
                    {{ $scheduleSummary['installments'] }}
                </p>
            </div>

            <div class="rounded-xl bg-emerald-50 p-4">
                <p class="text-xs font-semibold text-emerald-700">Paid instalments</p>
                <p class="mt-2 text-2xl font-extrabold text-emerald-800">
                    {{ $scheduleSummary['paid_installments'] }}
                </p>
            </div>

            <div class="rounded-xl bg-amber-50 p-4">
                <p class="text-xs font-semibold text-amber-700">Pending instalments</p>
                <p class="mt-2 text-2xl font-extrabold text-amber-800">
                    {{ $scheduleSummary['pending_installments'] }}
                </p>
            </div>

            <div class="rounded-xl bg-rose-50 p-4">
                <p class="text-xs font-semibold text-rose-700">Overdue instalments</p>
                <p class="mt-2 text-2xl font-extrabold text-rose-800">
                    {{ $overdueSchedules->count() }}
                </p>
            </div>
        </div>
    </section>

    {{-- Repayment schedule --}}
    <section class="overflow-hidden rounded-[22px] border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 p-5">
            <h2 class="font-extrabold text-[#14233a]">Repayment schedule</h2>
            <p class="mt-1 text-sm text-[#66758a]">
                Instalment due dates, principal, interest and payment allocation.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[950px] text-left">
                <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-4 font-extrabold">No.</th>
                        <th class="px-5 py-4 font-extrabold">Due date</th>
                        <th class="px-5 py-4 text-right font-extrabold">Principal due</th>
                        <th class="px-5 py-4 text-right font-extrabold">Interest due</th>
                        <th class="px-5 py-4 text-right font-extrabold">Total due</th>
                        <th class="px-5 py-4 text-right font-extrabold">Total paid</th>
                        <th class="px-5 py-4 text-right font-extrabold">Balance</th>
                        <th class="px-5 py-4 font-extrabold">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($loan->repaymentSchedules as $schedule)
                        @php
                            $scheduleBalance = max(
                                0,
                                (float) $schedule->total_due - (float) $schedule->total_paid
                            );

                            $scheduleStatus = $schedule->status;

                            $isScheduleOverdue =
                                $schedule->due_date
                                && $schedule->due_date->lt(today())
                                && in_array($scheduleStatus, ['pending', 'partial']);

                            $scheduleStyle = $isScheduleOverdue
                                ? 'bg-rose-50 text-rose-700'
                                : match ($scheduleStatus) {
                                    'paid' => 'bg-emerald-50 text-emerald-700',
                                    'partial' => 'bg-amber-50 text-amber-700',
                                    default => 'bg-slate-100 text-slate-600',
                                };
                        @endphp

                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-4 text-sm font-extrabold text-[#14233a]">
                                {{ $schedule->installment_number }}
                            </td>

                            <td class="px-5 py-4 text-sm {{ $isScheduleOverdue ? 'font-extrabold text-rose-700' : 'text-slate-600' }}">
                                {{ $schedule->due_date?->format('d M Y') ?? '—' }}
                                @if($isScheduleOverdue)
                                    <span class="mt-1 block text-[10px] font-extrabold uppercase">Overdue</span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-right text-sm text-slate-600">
                                {{ $money($schedule->principal_due) }}
                            </td>

                            <td class="px-5 py-4 text-right text-sm text-slate-600">
                                {{ $money($schedule->interest_due) }}
                            </td>

                            <td class="px-5 py-4 text-right text-sm font-bold text-[#14233a]">
                                {{ $money($schedule->total_due) }}
                            </td>

                            <td class="px-5 py-4 text-right text-sm font-bold text-emerald-700">
                                {{ $money($schedule->total_paid) }}
                            </td>

                            <td class="px-5 py-4 text-right text-sm font-bold text-[#14233a]">
                                {{ $money($scheduleBalance) }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-[11px] font-extrabold capitalize {{ $scheduleStyle }}">
                                    {{ $isScheduleOverdue ? 'overdue' : $scheduleStatus }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center text-sm text-slate-500">
                                No repayment schedule has been generated for this loan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Approval history --}}
    <section class="rounded-[22px] border border-slate-200 bg-white p-5 shadow-sm">
        <div class="mb-5 flex items-center gap-3">
            <span class="rounded-xl bg-indigo-50 p-2.5 text-indigo-700">
                <i data-lucide="shield-check" class="h-5 w-5"></i>
            </span>
            <div>
                <h2 class="font-extrabold text-[#14233a]">Approval history</h2>
                <p class="text-xs text-[#66758a]">Recorded decisions for the originating application</p>
            </div>
        </div>

        @if($application && $application->approvals->isNotEmpty())
            <div class="space-y-4">
                @foreach($application->approvals->sortBy('created_at') as $approval)
                    <div class="flex gap-3">
                        <div class="mt-1 flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-50 text-[#1f5fa8]">
                            <i data-lucide="check-check" class="h-4 w-4"></i>
                        </div>

                        <div class="min-w-0 flex-1 rounded-xl bg-slate-50 p-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <p class="text-sm font-extrabold capitalize text-[#14233a]">
                                    {{ str_replace('_', ' ', $approval->stage) }}
                                </p>
                                <span class="text-xs font-bold capitalize text-slate-500">
                                    {{ $approval->decision }}
                                </span>
                            </div>

                            <p class="mt-1 text-xs text-[#66758a]">
                                {{ $approval->approver?->name ?? 'Approver unavailable' }}
                                · {{ $approval->decided_at?->format('d M Y, H:i') ?? 'Not recorded' }}
                            </p>

                            @if($approval->comments)
                                <p class="mt-2 text-sm text-slate-600">
                                    {{ $approval->comments }}
                                </p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-sm text-slate-500">No approval records are linked to this loan.</p>
        @endif

        @if($application && $application->approvalLogs->isNotEmpty())
            <div class="mt-6 border-t border-slate-100 pt-5">
                <h3 class="mb-3 text-sm font-extrabold text-[#14233a]">Audit activity</h3>

                <div class="space-y-3">
                    @foreach($application->approvalLogs->sortBy('performed_at') as $log)
                        <div class="rounded-xl border border-slate-100 p-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <p class="text-sm font-bold capitalize text-[#14233a]">
                                    {{ str_replace('_', ' ', $log->action) }}
                                    <span class="font-medium text-slate-500">
                                        · {{ str_replace('_', ' ', $log->stage) }}
                                    </span>
                                </p>

                                <span class="text-xs text-slate-500">
                                    {{ $log->performed_at?->format('d M Y, H:i') ?? '—' }}
                                </span>
                            </div>

                            <p class="mt-1 text-xs text-slate-500">
                                By {{ $log->performedBy?->name ?? 'User unavailable' }}
                            </p>

                            @if($log->comments)
                                <p class="mt-2 text-sm text-slate-600">{{ $log->comments }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </section>

</div>
@endsection
