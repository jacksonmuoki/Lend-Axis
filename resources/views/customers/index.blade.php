
@extends('layouts.app')

@section('title', 'Customers')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold">Customers</h1>
            <p class="app-muted text-sm mt-1">Manage customer profiles and business information.</p>
        </div>
        @can('create customers')
            <a href="{{ route('customers.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl bg-navy-700 px-5 py-3 text-sm font-bold text-white hover:bg-navy-800">
                <i data-lucide="user-plus" class="w-4 h-4"></i>
                Register customer
            </a>
        @endcan
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 text-green-800 p-4 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        @foreach([
            ['label'=>'Total customers','value'=>$stats['total'],'icon'=>'users','tone'=>'blue'],
            ['label'=>'Active customers','value'=>$stats['active'],'icon'=>'user-check','tone'=>'green'],
            ['label'=>'Inactive customers','value'=>$stats['inactive'],'icon'=>'user-minus','tone'=>'amber'],
            ['label'=>'Blacklisted customers','value'=>$stats['blacklisted'],'icon'=>'shield-alert','tone'=>'red'],
        ] as $stat)
            <div class="app-card p-5">
                <div class="flex items-center justify-between">
                    <span class="app-muted text-sm font-semibold">{{ $stat['label'] }}</span>
                    <span class="h-10 w-10 rounded-xl flex items-center justify-center
                        {{ $stat['tone']==='green' ? 'bg-green-50 text-green-700' : '' }}
                        {{ $stat['tone']==='blue' ? 'bg-blue-50 text-blue-700' : '' }}
                        {{ $stat['tone']==='amber' ? 'bg-amber-50 text-amber-700' : '' }}
                        {{ $stat['tone']==='red' ? 'bg-red-50 text-red-700' : '' }}">
                        <i data-lucide="{{ $stat['icon'] }}" class="w-5 h-5"></i>
                    </span>
                </div>
                <p class="text-3xl font-extrabold mt-3">{{ number_format($stat['value']) }}</p>
            </div>
        @endforeach
    </div>

    <div class="app-card p-4 sm:p-5">
        <form method="GET" action="{{ route('customers.index') }}"
              class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-3">
            <div class="xl:col-span-2">
                <label class="block text-xs font-bold app-muted mb-1">Search customers</label>
                <div class="relative">
                    <i data-lucide="search" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 app-muted"></i>
                    <input name="search" value="{{ request('search') }}"
                           class="app-input pl-10"
                           placeholder="Name, customer number, ID or phone">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold app-muted mb-1">Customer status</label>
                <select name="status" class="app-input">
                    <option value="">All statuses</option>
                    @foreach(['registered'=>'Registered','active'=>'Active','inactive'=>'Inactive','pending'=>'Pending'] as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            @if(auth()->user()->hasAnyRole(['super_admin','operations_manager']))
                <div>
                    <label class="block text-xs font-bold app-muted mb-1">Branch</label>
                    <select name="branch_id" class="app-input">
                        <option value="">All branches</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" @selected(request('branch_id') == $branch->id)>
                                {{ $branch->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="flex gap-2 md:col-span-2 xl:col-span-4">
                <button class="rounded-xl bg-navy-700 px-5 py-3 text-sm font-bold text-white">Apply filters</button>
                <a href="{{ route('customers.index') }}"
                   class="rounded-xl border px-5 py-3 text-sm font-bold"
                   style="border-color:var(--line)">Reset</a>
            </div>
        </form>
    </div>

    <div class="app-card overflow-hidden">
        <div class="p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="font-extrabold">Customer directory</h2>
                <p class="app-muted text-xs mt-1">{{ $customers->total() }} customer records found</p>
            </div>
            <span class="text-xs app-muted">Showing {{ $customers->firstItem() ?? 0 }}–{{ $customers->lastItem() ?? 0 }}</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm min-w-[850px]">
                <thead style="background:var(--bg);color:var(--muted)">
                    <tr class="text-left">
                        <th class="px-5 py-4 font-bold">Customer</th>
                        <th class="px-5 py-4 font-bold">Contact</th>
                        <th class="px-5 py-4 font-bold">Branch</th>
                        <th class="px-5 py-4 font-bold">Loan officer</th>
                        <th class="px-5 py-4 font-bold">Status</th>
                        <th class="px-5 py-4 font-bold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                        <tr class="border-t" style="border-color:var(--line)">
                            <td class="px-5 py-4">
                                <div class="font-bold">{{ $customer->full_name }}</div>
                                <div class="app-muted text-xs mt-1">{{ $customer->customer_number }}</div>
                                @if($customer->national_id)
                                    <div class="app-muted text-xs">ID: {{ $customer->national_id }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <div>{{ $customer->phone }}</div>
                                <div class="app-muted text-xs">{{ $customer->email ?: 'No email' }}</div>
                            </td>
                            <td class="px-5 py-4">{{ $customer->branch?->name ?? '—' }}</td>
                            <td class="px-5 py-4">{{ $customer->loanOfficer?->name ?? 'Unassigned' }}</td>
                            <td class="px-5 py-4">
                                @if($customer->blacklisted)
                                    <span class="rounded-full bg-red-100 text-red-700 px-3 py-1 text-xs font-bold">Blacklisted</span>
                                @elseif(!$customer->is_active)
                                    <span class="rounded-full bg-gray-100 text-gray-700 px-3 py-1 text-xs font-bold">Inactive</span>
                                @else
                                    <span class="rounded-full bg-green-100 text-green-700 px-3 py-1 text-xs font-bold">Active</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('customers.show', $customer) }}"
                                       class="rounded-lg border p-2 hover:bg-gray-50" title="View">
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                    </a>
                                    @can('edit customers')
                                        <a href="{{ route('customers.edit', $customer) }}"
                                           class="rounded-lg border p-2 hover:bg-gray-50" title="Edit">
                                            <i data-lucide="pencil" class="w-4 h-4"></i>
                                        </a>
                                        <form method="POST" action="{{ route('customers.toggle', $customer) }}"
                                              onsubmit="return confirm('Change this customer account status?')">
                                            @csrf
                                            @method('PATCH')
                                            <button class="rounded-lg border p-2 hover:bg-gray-50"
                                                    title="{{ $customer->is_active ? 'Deactivate' : 'Activate' }}">
                                                <i data-lucide="{{ $customer->is_active ? 'user-minus' : 'user-check' }}" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-16 text-center">
                                <div class="mx-auto mb-3 h-12 w-12 rounded-2xl flex items-center justify-center"
                                     style="background:var(--bg)">
                                    <i data-lucide="users" class="w-6 h-6 app-muted"></i>
                                </div>
                                <p class="font-bold">No customers found</p>
                                <p class="app-muted text-sm mt-1">Try changing your filters or register a new customer.</p>
                                @can('create customers')
                                    <a href="{{ route('customers.create') }}" class="inline-block mt-4 text-sm font-bold text-blue-600">Register customer</a>
                                @endcan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($customers->hasPages())
            <div class="p-5 border-t" style="border-color:var(--line)">
                {{ $customers->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
