@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold">Loan Products</h1>
            <p class="text-sm app-muted mt-1">
                Configure lending products, interest rates and processing fees.
            </p>
        </div>

        @can('create loan products')
            <a href="{{ route('loan-products.create') }}"
               class="inline-flex items-center justify-center rounded-xl bg-navy-700 px-5 py-3 text-sm font-bold text-white hover:bg-navy-800">
                + Create loan product
            </a>
        @endcan
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="app-card p-5">
            <p class="text-sm app-muted">Total products</p>
            <p class="text-3xl font-extrabold mt-2">{{ number_format($stats['total']) }}</p>
        </div>

        <div class="app-card p-5">
            <p class="text-sm app-muted">Active products</p>
            <p class="text-3xl font-extrabold text-green-600 mt-2">{{ number_format($stats['active']) }}</p>
        </div>

        <div class="app-card p-5">
            <p class="text-sm app-muted">Inactive products</p>
            <p class="text-3xl font-extrabold text-amber-600 mt-2">{{ number_format($stats['inactive']) }}</p>
        </div>
    </div>

    <div class="app-card p-5">
        <form method="GET" action="{{ route('loan-products.index') }}"
              class="grid grid-cols-1 md:grid-cols-3 gap-3">

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Search product name or code..."
                   class="app-input">

            <select name="status" class="app-input">
                <option value="">All statuses</option>
                <option value="active" @selected(request('status') === 'active')>Active</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
            </select>

            <div class="flex gap-2">
                <button class="rounded-xl bg-navy-700 px-5 py-3 text-sm font-bold text-white">
                    Filter
                </button>
                <a href="{{ route('loan-products.index') }}"
                   class="rounded-xl border px-5 py-3 text-sm font-bold">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="app-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 dark:bg-slate-800/60">
                    <tr class="text-left">
                        <th class="px-5 py-4 font-bold">Product</th>
                        <th class="px-5 py-4 font-bold">Loan range</th>
                        <th class="px-5 py-4 font-bold">Interest</th>
                        <th class="px-5 py-4 font-bold">Processing fee</th>
                        <th class="px-5 py-4 font-bold">Term</th>
                        <th class="px-5 py-4 font-bold">Status</th>
                        <th class="px-5 py-4 font-bold text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y" style="border-color:var(--line)">
                    @forelse($products as $product)
                        <tr>
                            <td class="px-5 py-4">
                                <p class="font-bold">{{ $product->name }}</p>
                                <p class="text-xs app-muted mt-1">{{ $product->code }}</p>
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap">
                                KES {{ number_format((float)$product->minimum_amount, 2) }}
                                <span class="app-muted">to</span><br>
                                KES {{ number_format((float)$product->maximum_amount, 2) }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap">
                                {{ number_format((float)$product->interest_rate, 2) }}%
                                <p class="text-xs app-muted">
                                    {{ ucfirst(str_replace('_', ' ', $product->interest_method)) }}
                                    / {{ ucfirst($product->interest_rate_basis) }}
                                </p>
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap">
                                @if($product->processing_fee_type === 'percentage')
                                    {{ number_format((float)$product->processing_fee_value, 2) }}%
                                @else
                                    KES {{ number_format((float)$product->processing_fee_value, 2) }}
                                @endif
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap">
                                {{ $product->minimum_term }}–{{ $product->maximum_term }}
                                <p class="text-xs app-muted">
                                    {{ ucfirst($product->repayment_frequency) }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                @if($product->is_active)
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-bold text-green-700">
                                        Active
                                    </span>
                                @else
                                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex justify-end items-center gap-2">
                                    <a href="{{ route('loan-products.show', $product) }}"
                                       class="rounded-lg border px-3 py-2 text-xs font-bold">
                                        View
                                    </a>

                                    @can('edit loan products')
                                        <a href="{{ route('loan-products.edit', $product) }}"
                                           class="rounded-lg border px-3 py-2 text-xs font-bold">
                                            Edit
                                        </a>

                                        <form method="POST"
                                              action="{{ route('loan-products.toggle', $product) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="rounded-lg border px-3 py-2 text-xs font-bold">
                                                {{ $product->is_active ? 'Deactivate' : 'Activate' }}
                                            </button>
                                        </form>
                                    @endcan

                                    @can('delete loan products')
                                        <form method="POST"
                                              action="{{ route('loan-products.destroy', $product) }}"
                                              onsubmit="return confirm('Delete this loan product?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="rounded-lg border border-red-200 px-3 py-2 text-xs font-bold text-red-600">
                                                Delete
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">
                                <p class="font-bold">No loan products found</p>
                                <p class="text-sm app-muted mt-1">
                                    Create your first loan product to begin configuring lending.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-5 border-t" style="border-color:var(--line)">
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection