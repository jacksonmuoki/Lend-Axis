
@extends('layouts.app')

@section('content')
@php
    $money = fn ($value) => 'KES ' . number_format((float) ($value ?? 0), 2);

    $statusStyles = [
        'active' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
        'completed' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
        'overdue' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
        'written_off' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
        'closed' => 'bg-slate-100 text-slate-600 ring-slate-500/20',
    ];
@endphp

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wider text-[#1f5fa8]">
                Lending management
            </p>
            <h1 class="mt-1 text-2xl font-extrabold text-[#14233a]">
                Loans Portfolio
            </h1>
            <p class="mt-1 text-sm text-[#66758a]">
                Monitor disbursed loans, repayments, arrears and outstanding balances.
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('disbursements.index') }}"
               class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 text-sm font-bold text-slate-700 shadow-sm hover:bg-slate-50">
                <i data-lucide="wallet" class="h-4 w-4"></i>
                Disbursements
            </a>

            <a href="{{ route('approvals.index') }}"
               class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-[#12305a] px-4 text-sm font-bold text-white shadow-sm hover:bg-[#1f5fa8]">
                <i data-lucide="clipboard-check" class="h-4 w-4"></i>
                Loan Approvals
            </a>
        </div>
    </div>

    {{-- Portfolio KPIs --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-[22px] border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-semibold text-[#66758a]">Total loans</p>
                <span class="rounded-xl bg-blue-50 p-2 text-blue-700">
                    <i data-lucide="files" class="h-5 w-5"></i>
                </span>
            </div>
            <p class="mt-4 text-3xl font-extrabold text-[#14233a]">
                {{ number_format($statistics['total_loans']) }}
            </p>
            <p class="mt-1 text-xs text-[#66758a]">All loans in your permitted scope</p>
        </div>

        <div class="rounded-[22px] border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-semibold text-[#66758a]">Active loans</p>
                <span class="rounded-xl bg-emerald-50 p-2 text-emerald-700">
                    <i data-lucide="activity" class="h-5 w-5"></i>
                </span>
            </div>
            <p class="mt-4 text-3xl font-extrabold text-[#1f8a5b]">
                {{ number_format($statistics['active_loans']) }}
            </p>
            <p class="mt-1 text-xs text-[#66758a]">Currently running loan accounts</p>
        </div>

        <div class="rounded-[22px] border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-semibold text-[#66758a]">Principal disbursed</p>
                <span class="rounded-xl bg-indigo-50 p-2 text-indigo-700">
                    <i data-lucide="hand-coins" class="h-5 w-5"></i>
                </span>
            </div>
            <p class="mt-4 break-words text-2xl font-extrabold text-[#14233a]">
                {{ $money($statistics['principal_disbursed']) }}
            </p>
            <p class="mt-1 text-xs text-[#66758a]">Total principal released</p>
        </div>

        <div class="rounded-[22px] border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-semibold text-[#66758a]">Outstanding balance</p>
                <span class="rounded-xl bg-amber-50 p-2 text-amber-700">
                    <i data-lucide="scale" class="h-5 w-5"></i>
                </span>
            </div>
            <p class="mt-4 break-words text-2xl font-extrabold text-[#b7791f]">
                {{ $money($statistics['outstanding_balance']) }}
            </p>
            <p class="mt-1 text-xs text-[#66758a]">Principal plus outstanding interest</p>
        </div>
    </div>

    {{-- Secondary statistics --}}
    <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-4">
            <p class="text-xs font-semibold text-[#66758a]">Outstanding principal</p>
            <p class="mt-2 text-lg font-extrabold text-[#14233a]">
                {{ $money($statistics['outstanding_principal']) }}
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-4">
            <p class="text-xs font-semibold text-[#66758a]">Outstanding interest</p>
            <p class="mt-2 text-lg font-extrabold text-[#14233a]">
                {{ $money($statistics['outstanding_interest']) }}
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-4">
            <p class="text-xs font-semibold text-[#66758a]">Overdue loans</p>
            <p class="mt-2 text-lg font-extrabold text-rose-700">
                {{ number_format($statistics['overdue_loans']) }}
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-4">
            <p class="text-xs font-semibold text-[#66758a]">Completed loans</p>
            <p class="mt-2 text-lg font-extrabold text-blue-700">
                {{ number_format($statistics['completed_loans']) }}
            </p>
        </div>
    </div>

    {{-- Loans register --}}
    <div class="overflow-hidden rounded-[22px] border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 p-5">
            <div class="flex flex-col justify-between gap-3 lg:flex-row lg:items-center">
                <div>
                    <h2 class="text-lg font-extrabold text-[#14233a]">Loan accounts</h2>
                    <p class="mt-1 text-sm text-[#66758a]">
                        Search and review individual loan accounts.
                    </p>
                </div>
                <span class="text-sm font-semibold text-[#66758a]">
                    {{ $loans->total() }} records
                </span>
            </div>

            <form method="GET" action="{{ route('loans.index') }}"
                  class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-6">

                <div class="sm:col-span-2 xl:col-span-2">
                    <label class="mb-1.5 block text-xs font-bold text-slate-600">Search loans</label>
                    <div class="relative">
                        <i data-lucide="search"
                           class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                        <input type="text" name="search"
                               value="{{ request('search') }}"
                               placeholder="Loan number, customer, phone, ID..."
                               class="min-h-11 w-full rounded-xl border border-slate-200 pl-10 pr-3 text-sm focus:border-[#1f5fa8] focus:ring-[#1f5fa8]">
                    </div>
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold text-slate-600">Status</label>
                    <select name="status"
                            class="min-h-11 w-full rounded-xl border border-slate-200 text-sm focus:border-[#1f5fa8] focus:ring-[#1f5fa8]">
                        <option value="">All statuses</option>
                        <option value="active" @selected(request('status') === 'active')>Active</option>
                        <option value="completed" @selected(request('status') === 'completed')>Completed</option>
                        <option value="written_off" @selected(request('status') === 'written_off')>Written off</option>
                        <option value="closed" @selected(request('status') === 'closed')>Closed</option>
                    </select>
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold text-slate-600">Branch</label>
                    <select name="branch_id"
                            class="min-h-11 w-full rounded-xl border border-slate-200 text-sm focus:border-[#1f5fa8] focus:ring-[#1f5fa8]">
                        <option value="">All branches</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}"
                                @selected((string) request('branch_id') === (string) $branch->id)>
                                {{ $branch->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold text-slate-600">Disbursed from</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}"
                           class="min-h-11 w-full rounded-xl border border-slate-200 text-sm focus:border-[#1f5fa8] focus:ring-[#1f5fa8]">
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold text-slate-600">Disbursed to</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}"
                           class="min-h-11 w-full rounded-xl border border-slate-200 text-sm focus:border-[#1f5fa8] focus:ring-[#1f5fa8]">
                </div>

                <div class="flex flex-wrap items-end gap-2 sm:col-span-2 xl:col-span-6">
                    <button type="submit"
                            class="inline-flex min-h-10 items-center gap-2 rounded-xl bg-[#12305a] px-4 text-sm font-bold text-white hover:bg-[#1f5fa8]">
                        <i data-lucide="filter" class="h-4 w-4"></i>
                        Apply filters
                    </button>

                    <a href="{{ route('loans.index') }}"
                       class="inline-flex min-h-10 items-center rounded-xl border border-slate-200 px-4 text-sm font-bold text-slate-600 hover:bg-slate-50">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        {{-- Responsive table --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1100px] text-left">
                <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-4 font-extrabold">Loan / Customer</th>
                        <th class="px-5 py-4 font-extrabold">Product</th>
                        <th class="px-5 py-4 font-extrabold">Branch</th>
                        <th class="px-5 py-4 text-right font-extrabold">Principal</th>
                        <th class="px-5 py-4 text-right font-extrabold">Total repayable</th>
                        <th class="px-5 py-4 text-right font-extrabold">Collected</th>
                        <th class="px-5 py-4 text-right font-extrabold">Outstanding</th>
                        <th class="px-5 py-4 font-extrabold">Disbursed</th>
                        <th class="px-5 py-4 font-extrabold">Status</th>
                        <th class="px-5 py-4 text-right font-extrabold">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($loans as $loan)
                        @php
                            $isOverdue = $loan->repaymentSchedules()
                                ->whereDate('due_date', '<', today())
                                ->whereIn('status', ['pending', 'partial'])
                                ->exists();

                            $status = $isOverdue && $loan->status === 'active'
                                ? 'overdue'
                                : $loan->status;

                            $style = $statusStyles[$status]
                                ?? 'bg-slate-100 text-slate-600 ring-slate-500/20';
                        @endphp

                        <tr class="hover:bg-slate-50/80">
                            <td class="px-5 py-4">
                                <a href="{{ route('loans.show', $loan) }}"
                                   class="font-extrabold text-[#1f5fa8] hover:underline">
                                    {{ $loan->loan_number }}
                                </a>
                                <p class="mt-1 text-sm font-bold text-[#14233a]">
                                    {{ $loan->customer?->full_name
                                        ?? trim(($loan->customer?->first_name ?? '') . ' ' . ($loan->customer?->last_name ?? ''))
                                        ?: 'Customer unavailable' }}
                                </p>
                                <p class="mt-0.5 text-xs text-[#66758a]">
                                    {{ $loan->customer?->phone ?? 'No phone recorded' }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                <p class="text-sm font-bold text-slate-700">
                                    {{ $loan->product?->name ?? '—' }}
                                </p>
                                <p class="mt-1 text-xs text-slate-400">
                                    {{ ucfirst(str_replace('_', ' ', $loan->interest_method)) }}
                                    · {{ ucfirst($loan->repayment_frequency) }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                <p class="text-sm font-semibold text-slate-700">
                                    {{ $loan->branch?->name ?? '—' }}
                                </p>
                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $loan->branch?->area?->name ?? '—' }}
                                </p>
                            </td>

                            <td class="px-5 py-4 text-right text-sm font-bold text-slate-700">
                                {{ $money($loan->principal_amount) }}
                            </td>

                            <td class="px-5 py-4 text-right text-sm font-semibold text-slate-700">
                                {{ $money($loan->total_repayable) }}
                            </td>

                            <td class="px-5 py-4 text-right text-sm font-semibold text-emerald-700">
                                {{ $money($loan->collected_amount) }}
                            </td>

                            <td class="px-5 py-4 text-right text-sm font-extrabold text-[#14233a]">
                                {{ $money($loan->outstanding_balance) }}
                            </td>

                            <td class="px-5 py-4 text-sm text-slate-600">
                                {{ $loan->disbursed_at?->format('d M Y') ?? '—' }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-[11px] font-extrabold capitalize ring-1 ring-inset {{ $style }}">
                                    {{ str_replace('_', ' ', $status) }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('loans.show', $loan) }}"
                                   class="inline-flex min-h-9 items-center gap-1.5 rounded-lg border border-slate-200 px-3 text-xs font-bold text-[#1f5fa8] hover:bg-blue-50">
                                    View
                                    <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="px-5 py-16 text-center">
                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                    <i data-lucide="files" class="h-7 w-7"></i>
                                </div>
                                <h3 class="mt-4 font-extrabold text-[#14233a]">No loan accounts found</h3>
                                <p class="mt-1 text-sm text-[#66758a]">
                                    Disbursed loans will appear here once they have been created.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-slate-100 px-5 py-4">
            {{ $loans->links() }}
        </div>
    </div>
</div>
@endsection
