
@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight">Guarantors</h1>
            <p class="mt-1 text-sm app-muted">
                Manage customer guarantor registrations and guarantee records.
            </p>
        </div>

        <a href="{{ route('guarantors.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-navy-700 px-5 py-3 text-sm font-bold text-white hover:bg-navy-800">
            <i data-lucide="user-plus" class="h-4 w-4"></i>
            Register guarantor
        </a>
    </div>

    {{-- Notifications --}}
    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm font-semibold text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-semibold text-red-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- Statistics --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

        <div class="app-card p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold app-muted">Total customers</p>
                    <h3 class="mt-3 text-3xl font-extrabold tabular-nums">
                        {{ number_format($stats['total'] ?? 0) }}
                    </h3>
                    <p class="mt-1 text-xs app-muted">Accessible customer portfolio</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                    <i data-lucide="users" class="h-6 w-6"></i>
                </div>
            </div>
        </div>

        <div class="app-card p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold app-muted">Without guarantors</p>
                    <h3 class="mt-3 text-3xl font-extrabold tabular-nums">
                        {{ number_format($stats['without'] ?? 0) }}
                    </h3>
                    <p class="mt-1 text-xs app-muted">Awaiting guarantor registration</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                    <i data-lucide="user-round-search" class="h-6 w-6"></i>
                </div>
            </div>
        </div>

        <div class="app-card p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold app-muted">With guarantors</p>
                    <h3 class="mt-3 text-3xl font-extrabold tabular-nums">
                        {{ number_format($stats['with'] ?? 0) }}
                    </h3>
                    <p class="mt-1 text-xs app-muted">Already registered</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-green-50 text-green-700">
                    <i data-lucide="user-check" class="h-6 w-6"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- Directory --}}
    <div class="app-card overflow-hidden">

        <div class="flex flex-col gap-3 border-b p-5 sm:flex-row sm:items-center sm:justify-between"
             style="border-color:var(--line)">
            <div>
                <h2 class="font-extrabold">Customer directory</h2>
                <p class="mt-1 text-sm app-muted">
                    Select a customer to manage their guarantors.
                </p>
            </div>

            <span class="rounded-full px-3 py-1.5 text-xs font-bold"
                  style="background:var(--bg);color:var(--muted)">
                {{ $customers->total() }} records
            </span>
        </div>

        {{-- Search --}}
        <div class="border-b p-5" style="border-color:var(--line)">
            <form action="{{ route('guarantors.index') }}" method="GET"
                  class="grid grid-cols-1 gap-3 lg:grid-cols-[1fr_220px_auto]">

                <div class="relative">
                    <i data-lucide="search"
                       class="absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 app-muted"></i>

                    <input type="search"
                           name="search"
                           value="{{ request('search') }}"
                           class="app-input pl-11"
                           placeholder="Search name, customer number, ID or phone">
                </div>

                <select name="filter" class="app-input">
                    <option value="without" @selected($filter === 'without')>
                        Without guarantors
                    </option>
                    <option value="with" @selected($filter === 'with')>
                        With guarantors
                    </option>
                    <option value="all" @selected($filter === 'all')>
                        All customers
                    </option>
                </select>

                <div class="flex gap-2">
                    <button type="submit"
                            class="flex-1 rounded-xl bg-navy-700 px-5 py-3 text-sm font-bold text-white">
                        Search
                    </button>

                    <a href="{{ route('guarantors.index') }}"
                       class="rounded-xl border px-4 py-3 text-sm font-bold"
                       style="border-color:var(--line)">
                        Reset
                    </a>
                </div>
            </form>

            {{-- Quick filters --}}
            <div class="mt-4 flex flex-wrap gap-2">
                @foreach([
                    'without' => 'Without guarantors',
                    'with' => 'With guarantors',
                    'all' => 'All customers'
                ] as $key => $label)
                    <a href="{{ route('guarantors.index', ['filter' => $key, 'search' => request('search')]) }}"
                       class="rounded-full px-4 py-2 text-xs font-bold"
                       style="{{ $filter === $key
                            ? 'background:var(--navy);color:white'
                            : 'background:var(--bg);color:var(--muted)' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Customer table --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1050px] text-left">

                <thead style="background:var(--bg)">
                    <tr class="text-xs font-bold uppercase tracking-wider app-muted">
                        <th class="px-5 py-4">Customer</th>
                        <th class="px-5 py-4">Contact</th>
                        <th class="px-5 py-4">National ID</th>
                        <th class="px-5 py-4">Branch / Officer</th>
                        <th class="px-5 py-4 text-center">Guarantors</th>
                        <th class="px-5 py-4 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y" style="border-color:var(--line)">

                    @forelse($customers as $customer)

                        @php
                            $customerName = trim(
                                ($customer->first_name ?? '').' '.
                                ($customer->middle_name ?? '').' '.
                                ($customer->last_name ?? '')
                            );

                            $guarantorCount = (int) ($customer->guarantors_count ?? 0);
                        @endphp

                        <tr class="transition hover:bg-slate-50/60 dark:hover:bg-slate-800/30">

                            {{-- Customer --}}
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-navy-50 text-sm font-extrabold text-navy-700">
                                        {{ strtoupper(substr($customerName ?: 'C', 0, 1)) }}
                                    </div>

                                    <div>
                                        <p class="font-bold">{{ $customerName ?: 'Unnamed customer' }}</p>
                                        <p class="mt-1 text-xs app-muted">
                                            {{ $customer->customer_number ?? 'No customer number' }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            {{-- Contact --}}
                            <td class="px-5 py-4">
                                <p class="text-sm font-semibold">
                                    {{ $customer->phone ?? '—' }}
                                </p>
                                <p class="mt-1 text-xs app-muted">
                                    {{ $customer->email ?? 'No email' }}
                                </p>
                            </td>

                            {{-- National ID --}}
                            <td class="px-5 py-4 text-sm font-semibold">
                                {{ $customer->national_id ?? '—' }}
                            </td>

                            {{-- Branch and officer --}}
                            <td class="px-5 py-4">
                                <p class="text-sm font-semibold">
                                    {{ $customer->branch?->name ?? '—' }}
                                </p>
                                <p class="mt-1 text-xs app-muted">
                                    {{ $customer->loanOfficer?->name ?? 'No loan officer' }}
                                </p>
                            </td>

                            {{-- Guarantor status --}}
                            <td class="px-5 py-4 text-center">
                                @if($guarantorCount > 0)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-green-50 px-3 py-1.5 text-xs font-bold text-green-700">
                                        <i data-lucide="check-circle" class="h-3.5 w-3.5"></i>
                                        {{ $guarantorCount }}
                                        {{ $guarantorCount === 1 ? 'Guarantor' : 'Guarantors' }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700">
                                        <i data-lucide="alert-circle" class="h-3.5 w-3.5"></i>
                                        Not registered
                                    </span>
                                @endif
                            </td>

                            {{-- Actions --}}
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">

                                    @if($guarantorCount === 0)

                                        <a href="{{ route('guarantors.create', ['customer_id' => $customer->id]) }}"
                                           class="inline-flex items-center gap-2 whitespace-nowrap rounded-lg bg-navy-700 px-4 py-2.5 text-xs font-bold text-white hover:bg-navy-800">
                                            <i data-lucide="user-plus" class="h-4 w-4"></i>
                                            Add guarantor
                                        </a>

                                    @else

                                        <a href="{{ route('guarantors.index', [
                                                'filter' => 'with',
                                                'search' => $customer->customer_number
                                            ]) }}"
                                           class="inline-flex items-center gap-2 whitespace-nowrap rounded-lg border px-4 py-2.5 text-xs font-bold"
                                           style="border-color:var(--line)">
                                            <i data-lucide="eye" class="h-4 w-4"></i>
                                            View
                                        </a>

                                        <a href="{{ route('guarantors.create', ['customer_id' => $customer->id]) }}"
                                           class="inline-flex items-center gap-2 whitespace-nowrap rounded-lg bg-navy-700 px-4 py-2.5 text-xs font-bold text-white hover:bg-navy-800">
                                            <i data-lucide="plus" class="h-4 w-4"></i>
                                            Add another
                                        </a>

                                    @endif

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-5 py-16 text-center">
                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl"
                                     style="background:var(--bg)">
                                    <i data-lucide="users" class="h-7 w-7 app-muted"></i>
                                </div>

                                <h3 class="mt-4 font-extrabold">No customers found</h3>

                                <p class="mt-2 text-sm app-muted">
                                    @if($filter === 'without')
                                        No customers without guarantors match your search.
                                    @elseif($filter === 'with')
                                        No customers with guarantors match your search.
                                    @else
                                        No customers match your search or access scope.
                                    @endif
                                </p>

                                @if(request()->filled('search'))
                                    <a href="{{ route('guarantors.index', ['filter' => $filter]) }}"
                                       class="mt-4 inline-block text-sm font-bold text-blue-600">
                                        Clear search
                                    </a>
                                @endif
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($customers->hasPages())
            <div class="border-t p-5" style="border-color:var(--line)">
                {{ $customers->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
