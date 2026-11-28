
@extends('layouts.app')

@section('title', 'Customer Savings')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-800 dark:text-white">
                Customer Savings
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Manage customer savings accounts and deposits.
            </p>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="app-card p-5">
        <form method="GET" action="{{ route('savings.index') }}"
              class="flex flex-col gap-3 sm:flex-row">
            <div class="flex-1">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search account number, customer, ID or phone..."
                    class="app-input"
                >
            </div>

            <button type="submit"
                class="rounded-xl bg-navy-700 px-6 py-3 text-sm font-bold text-white hover:bg-navy-800">
                Search
            </button>

            @if(request('search'))
                <a href="{{ route('savings.index') }}"
                   class="rounded-xl border border-slate-200 px-5 py-3 text-center text-sm font-semibold text-slate-600">
                    Clear
                </a>
            @endif
        </form>
    </div>

    <div class="app-card overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-200 p-5 dark:border-slate-700">
            <div>
                <h2 class="font-bold text-slate-800 dark:text-white">
                    Savings Accounts
                </h2>
                <p class="mt-1 text-xs text-slate-500">
                    {{ number_format($accounts->total()) }} accounts found
                </p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500 dark:bg-slate-800">
                    <tr>
                        <th class="px-5 py-4">Account</th>
                        <th class="px-5 py-4">Customer</th>
                        <th class="px-5 py-4">Branch</th>
                        <th class="px-5 py-4">Balance</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-right">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    @forelse($accounts as $account)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50">
                            <td class="px-5 py-4">
                                <span class="font-bold text-navy-700 dark:text-blue-400">
                                    {{ $account->account_number }}
                                </span>
                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $account->opened_at?->format('d M Y') ?? '—' }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-800 dark:text-white">
                                    {{ $account->customer?->first_name }}
                                    {{ $account->customer?->last_name }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $account->customer?->phone ?? 'No phone' }}
                                </p>
                            </td>

                            <td class="px-5 py-4 text-slate-600 dark:text-slate-300">
                                {{ $account->branch?->name ?? '—' }}
                            </td>

                            <td class="px-5 py-4 font-extrabold tabular-nums text-slate-800 dark:text-white">
                                KES {{ number_format((float) $account->balance, 2) }}
                            </td>

                            <td class="px-5 py-4">
                                @if($account->status === 'active')
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-bold text-green-700">
                                        Active
                                    </span>
                                @elseif($account->status === 'frozen')
                                    <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-700">
                                        Frozen
                                    </span>
                                @else
                                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600">
                                        Closed
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('savings.show', $account) }}"
                                   class="inline-flex items-center rounded-lg bg-navy-50 px-4 py-2 text-xs font-bold text-navy-700 hover:bg-navy-100 dark:bg-slate-700 dark:text-blue-300">
                                    View Account
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-14 text-center">
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                    <i data-lucide="wallet" class="h-6 w-6"></i>
                                </div>
                                <p class="mt-3 font-bold text-slate-700 dark:text-white">
                                    No savings accounts found
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Approved customers' savings accounts will appear here.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($accounts->hasPages())
            <div class="border-t border-slate-200 p-5 dark:border-slate-700">
                {{ $accounts->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
