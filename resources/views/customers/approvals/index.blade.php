
@extends('layouts.app')

@section('title', 'Customer Approvals')
@section('page-title', 'Customer Approvals')
@section('page-description', 'Review customer registrations and approve eligible customers.')

@section('content')

<div class="space-y-6">

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

        @foreach([
            ['label' => 'Pending Review', 'value' => $stats['pending'], 'icon' => 'clock', 'color' => 'amber'],
            ['label' => 'Approved', 'value' => $stats['approved'], 'icon' => 'check-circle', 'color' => 'green'],
            ['label' => 'Rejected', 'value' => $stats['rejected'], 'icon' => 'x-circle', 'color' => 'red'],
        ] as $stat)

            <div class="app-card p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm app-muted">{{ $stat['label'] }}</p>
                        <h3 class="mt-2 text-3xl font-extrabold">
                            {{ number_format($stat['value']) }}
                        </h3>
                    </div>

                    <div class="rounded-xl bg-{{ $stat['color'] }}-50 p-3 text-{{ $stat['color'] }}-600 dark:bg-slate-800">
                        <i data-lucide="{{ $stat['icon'] }}" class="h-6 w-6"></i>
                    </div>
                </div>
            </div>

        @endforeach

    </div>

    <div class="app-card p-5">

        <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">

            <div>
                <h2 class="text-lg font-extrabold">Customer Registration Queue</h2>
                <p class="mt-1 text-sm app-muted">
                    Verify guarantors and customer details before approval.
                </p>
            </div>

            <form method="GET" class="flex flex-col gap-2 sm:flex-row">

                <input
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search customer..."
                    class="app-input sm:w-64">

                <select name="filter" class="app-input sm:w-40">
                    <option value="pending" @selected($filter === 'pending')>Pending</option>
                    <option value="approved" @selected($filter === 'approved')>Approved</option>
                    <option value="rejected" @selected($filter === 'rejected')>Rejected</option>
                    <option value="all" @selected($filter === 'all')>All customers</option>
                </select>

                <button type="submit"
                    class="rounded-xl bg-navy-700 px-5 py-3 text-sm font-bold text-white hover:bg-navy-800">
                    Filter
                </button>

            </form>

        </div>

        <div class="mt-6 overflow-x-auto">

            <table class="w-full min-w-[950px] text-left text-sm">

                <thead>
                    <tr class="border-b text-xs uppercase tracking-wide app-muted"
                        style="border-color:var(--line)">
                        <th class="px-3 py-4">Customer</th>
                        <th class="px-3 py-4">Contact</th>
                        <th class="px-3 py-4">Branch</th>
                        <th class="px-3 py-4">Loan Officer</th>
                        <th class="px-3 py-4">Guarantors</th>
                        <th class="px-3 py-4">Submitted</th>
                        <th class="px-3 py-4 text-right">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($customers as $customer)

                        <tr class="border-b" style="border-color:var(--line)">

                            <td class="px-3 py-4">
                                <div class="font-bold">{{ $customer->full_name }}</div>
                                <div class="mt-1 text-xs app-muted">
                                    {{ $customer->customer_number }}
                                </div>
                                <div class="text-xs app-muted">
                                    ID: {{ $customer->national_id ?: 'Not provided' }}
                                </div>
                            </td>

                            <td class="px-3 py-4">
                                <div>{{ $customer->phone }}</div>
                                <div class="text-xs app-muted">{{ $customer->email }}</div>
                            </td>

                            <td class="px-3 py-4">
                                {{ $customer->branch?->name ?? '—' }}
                            </td>

                            <td class="px-3 py-4">
                                {{ $customer->loanOfficer?->name ?? '—' }}
                            </td>

                            <td class="px-3 py-4">
                                <div class="font-bold">
                                    {{ $customer->guarantors_count }}
                                </div>

                                @if($customer->active_guarantors_count > 0)
                                    <span class="text-xs font-bold text-green-600">
                                        {{ $customer->active_guarantors_count }} active
                                    </span>
                                @else
                                    <span class="text-xs font-bold text-red-600">
                                        No active guarantor
                                    </span>
                                @endif
                            </td>

                            <td class="px-3 py-4">
                                <div>{{ $customer->created_at?->format('d M Y') }}</div>
                                <div class="text-xs app-muted">
                                    {{ $customer->createdBy?->name ?? 'Unknown' }}
                                </div>
                            </td>

                            <td class="px-3 py-4 text-right">

                                @if($customer->approval_status === 'pending')

                                    <div class="flex flex-col items-end gap-2">

                                        @can('approve customers')
                                            <form
                                                method="POST"
                                                action="{{ route('customer-approvals.approve', $customer) }}"
                                                onsubmit="return confirm('Approve this customer registration?')">

                                                @csrf
                                                @method('PATCH')

                                                <button
                                                    type="submit"
                                                    @disabled($customer->active_guarantors_count < 1 || $customer->created_by === auth()->id())
                                                    class="rounded-lg bg-green-600 px-3 py-2 text-xs font-bold text-white hover:bg-green-700 disabled:cursor-not-allowed disabled:opacity-40">
                                                    Approve
                                                </button>

                                            </form>
                                        @endcan

                                        @can('reject customers')
                                            <button
                                                type="button"
                                                onclick="document.getElementById('reject-{{ $customer->id }}').classList.toggle('hidden')"
                                                class="rounded-lg bg-red-50 px-3 py-2 text-xs font-bold text-red-700 dark:bg-red-950/40 dark:text-red-300">
                                                Reject
                                            </button>
                                        @endcan

                                    </div>

                                    @can('reject customers')
                                        <form
                                            id="reject-{{ $customer->id }}"
                                            method="POST"
                                            action="{{ route('customer-approvals.reject', $customer) }}"
                                            class="mt-3 hidden min-w-56 text-left">

                                            @csrf
                                            @method('PATCH')

                                            <textarea
                                                name="rejection_reason"
                                                required
                                                minlength="5"
                                                maxlength="2000"
                                                rows="3"
                                                placeholder="Explain why this customer is rejected..."
                                                class="app-input text-xs"></textarea>

                                            <button
                                                type="submit"
                                                class="mt-2 rounded-lg bg-red-600 px-3 py-2 text-xs font-bold text-white">
                                                Confirm Rejection
                                            </button>

                                        </form>
                                    @endcan

                                @else

                                    <span class="rounded-full px-3 py-1 text-xs font-bold
                                        {{ $customer->approval_status === 'approved'
                                            ? 'bg-green-100 text-green-700'
                                            : 'bg-red-100 text-red-700' }}">
                                        {{ ucfirst($customer->approval_status) }}
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center">
                                <div class="font-bold">No customer registrations found</div>
                                <p class="mt-1 text-sm app-muted">
                                    There are no customers matching this filter.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-5">
            {{ $customers->links() }}
        </div>

    </div>

</div>

@endsection
