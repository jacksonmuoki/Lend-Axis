@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <div>
        <a href="{{ route('loan-products.index') }}"
           class="text-sm font-bold text-blue-600">
            ← Back to loan products
        </a>

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mt-4">
            <div>
                <h1 class="text-2xl font-extrabold">{{ $loanProduct->name }}</h1>
                <p class="text-sm app-muted mt-1">
                    Product code: {{ $loanProduct->code }}
                </p>
            </div>

            <div class="flex gap-2">
                @can('edit loan products')
                    <a href="{{ route('loan-products.edit', $loanProduct) }}"
                       class="rounded-xl bg-navy-700 px-5 py-3 text-sm font-bold text-white">
                        Edit product
                    </a>
                @endcan

                @if($loanProduct->is_active)
                    <span class="rounded-xl bg-green-100 px-4 py-3 text-sm font-bold text-green-700">
                        Active
                    </span>
                @else
                    <span class="rounded-xl bg-slate-100 px-4 py-3 text-sm font-bold text-slate-600">
                        Inactive
                    </span>
                @endif
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-xl bg-green-50 border border-green-200 p-4 text-sm text-green-800">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

        <section class="app-card p-6 space-y-4">
            <h2 class="font-extrabold text-lg">Loan limits</h2>

            <div class="flex justify-between gap-4">
                <span class="app-muted text-sm">Minimum amount</span>
                <strong>KES {{ number_format((float)$loanProduct->minimum_amount, 2) }}</strong>
            </div>

            <div class="flex justify-between gap-4">
                <span class="app-muted text-sm">Maximum amount</span>
                <strong>KES {{ number_format((float)$loanProduct->maximum_amount, 2) }}</strong>
            </div>
        </section>

        <section class="app-card p-6 space-y-4">
            <h2 class="font-extrabold text-lg">Interest configuration</h2>

            <div class="flex justify-between gap-4">
                <span class="app-muted text-sm">Interest rate</span>
                <strong>{{ number_format((float)$loanProduct->interest_rate, 2) }}%</strong>
            </div>

            <div class="flex justify-between gap-4">
                <span class="app-muted text-sm">Calculation method</span>
                <strong>{{ ucfirst(str_replace('_', ' ', $loanProduct->interest_method)) }}</strong>
            </div>

            <div class="flex justify-between gap-4">
                <span class="app-muted text-sm">Rate basis</span>
                <strong>{{ ucfirst($loanProduct->interest_rate_basis) }}</strong>
            </div>
        </section>

        <section class="app-card p-6 space-y-4">
            <h2 class="font-extrabold text-lg">Repayment terms</h2>

            <div class="flex justify-between gap-4">
                <span class="app-muted text-sm">Minimum term</span>
                <strong>{{ $loanProduct->minimum_term }} periods</strong>
            </div>

            <div class="flex justify-between gap-4">
                <span class="app-muted text-sm">Maximum term</span>
                <strong>{{ $loanProduct->maximum_term }} periods</strong>
            </div>

            <div class="flex justify-between gap-4">
                <span class="app-muted text-sm">Frequency</span>
                <strong>{{ ucfirst($loanProduct->repayment_frequency) }}</strong>
            </div>
        </section>

        <section class="app-card p-6 space-y-4">
            <h2 class="font-extrabold text-lg">Processing fee</h2>

            <div class="flex justify-between gap-4">
                <span class="app-muted text-sm">Fee type</span>
                <strong>{{ ucfirst($loanProduct->processing_fee_type) }}</strong>
            </div>

            <div class="flex justify-between gap-4">
                <span class="app-muted text-sm">Fee value</span>
                <strong>
                    @if($loanProduct->processing_fee_type === 'percentage')
                        {{ number_format((float)$loanProduct->processing_fee_value, 2) }}%
                    @else
                        KES {{ number_format((float)$loanProduct->processing_fee_value, 2) }}
                    @endif
                </strong>
            </div>

            <div class="flex justify-between gap-4">
                <span class="app-muted text-sm">Minimum fee</span>
                <strong>
                    {{ $loanProduct->minimum_processing_fee !== null
                        ? 'KES '.number_format((float)$loanProduct->minimum_processing_fee, 2)
                        : 'Not set' }}
                </strong>
            </div>

            <div class="flex justify-between gap-4">
                <span class="app-muted text-sm">Maximum fee</span>
                <strong>
                    {{ $loanProduct->maximum_processing_fee !== null
                        ? 'KES '.number_format((float)$loanProduct->maximum_processing_fee, 2)
                        : 'Not set' }}
                </strong>
            </div>
        </section>

        <section class="app-card p-6 space-y-4 md:col-span-2">
            <h2 class="font-extrabold text-lg">Guarantor requirements</h2>

            <div class="flex justify-between gap-4">
                <span class="app-muted text-sm">Requires guarantor</span>
                <strong>{{ $loanProduct->requires_guarantor ? 'Yes' : 'No' }}</strong>
            </div>

            <div class="flex justify-between gap-4">
                <span class="app-muted text-sm">Minimum guarantors</span>
                <strong>{{ $loanProduct->minimum_guarantors }}</strong>
            </div>

            @if($loanProduct->description)
                <div class="border-t pt-4" style="border-color:var(--line)">
                    <p class="text-sm app-muted mb-2">Description</p>
                    <p class="text-sm">{{ $loanProduct->description }}</p>
                </div>
            @endif
        </section>

        <section class="app-card p-6 md:col-span-2">
            <h2 class="font-extrabold text-lg mb-4">Record information</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="app-muted">Created by</p>
                    <p class="font-bold mt-1">{{ $loanProduct->createdBy?->name ?? 'System' }}</p>
                </div>

                <div>
                    <p class="app-muted">Created on</p>
                    <p class="font-bold mt-1">{{ $loanProduct->created_at?->format('d M Y, H:i') }}</p>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection