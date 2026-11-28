@extends('layouts.app')

@section('content')
@php
    $editing = $mode === 'edit';
    $action = $editing
        ? route('loan-products.update', $product)
        : route('loan-products.store');
@endphp

<div class="max-w-5xl mx-auto space-y-6">

    <div>
        <a href="{{ route('loan-products.index') }}"
           class="text-sm font-bold text-blue-600">
            ← Back to loan products
        </a>

        <h1 class="text-2xl font-extrabold mt-3">
            {{ $editing ? 'Edit loan product' : 'Create loan product' }}
        </h1>

        <p class="text-sm app-muted mt-1">
            Configure the lending terms and processing fee for this product.
        </p>
    </div>

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ $action }}" class="space-y-6">
        @csrf
        @if($editing)
            @method('PUT')
        @endif

        <section class="app-card p-6 space-y-5">
            <div>
                <h2 class="font-extrabold text-lg">Product information</h2>
                <p class="text-sm app-muted">Basic identification and description.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-bold mb-2">Product name *</label>
                    <input name="name" required maxlength="150"
                           value="{{ old('name', $product->name) }}"
                           class="app-input" placeholder="e.g. Business Development Loan">
                </div>

                <div>
                    <label class="block text-sm font-bold mb-2">Product code *</label>
                    <input name="code" required maxlength="50"
                           value="{{ old('code', $product->code) }}"
                           class="app-input" placeholder="e.g. BDL001">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-bold mb-2">Description</label>
                    <textarea name="description" rows="3"
                              class="app-input"
                              placeholder="Describe the purpose and eligibility of this product">{{ old('description', $product->description) }}</textarea>
                </div>
            </div>
        </section>

        <section class="app-card p-6 space-y-5">
            <div>
                <h2 class="font-extrabold text-lg">Loan amount limits</h2>
                <p class="text-sm app-muted">
                    These limits apply in addition to each customer's personal loan limit.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-bold mb-2">Minimum loan amount (KES) *</label>
                    <input type="number" name="minimum_amount" min="0" step="0.01" required
                           value="{{ old('minimum_amount', $product->minimum_amount) }}"
                           class="app-input">
                </div>

                <div>
                    <label class="block text-sm font-bold mb-2">Maximum loan amount (KES) *</label>
                    <input type="number" name="maximum_amount" min="0.01" step="0.01" required
                           value="{{ old('maximum_amount', $product->maximum_amount) }}"
                           class="app-input">
                </div>
            </div>
        </section>

        <section class="app-card p-6 space-y-5">
            <div>
                <h2 class="font-extrabold text-lg">Interest configuration</h2>
                <p class="text-sm app-muted">Set the interest calculation method and rate.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div>
                    <label class="block text-sm font-bold mb-2">Interest rate (%) *</label>
                    <input type="number" name="interest_rate" min="0" max="100"
                           step="0.0001" required
                           value="{{ old('interest_rate', $product->interest_rate ?? 0) }}"
                           class="app-input">
                </div>

                <div>
                    <label class="block text-sm font-bold mb-2">Interest method *</label>
                    <select name="interest_method" required class="app-input">
                        <option value="reducing_balance" @selected(old('interest_method', $product->interest_method) === 'reducing_balance')>
                            Reducing balance
                        </option>
                        <option value="flat" @selected(old('interest_method', $product->interest_method) === 'flat')>
                            Flat rate
                        </option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold mb-2">Rate basis *</label>
                    <select name="interest_rate_basis" required class="app-input">
                        @foreach(['annual'=>'Annual','monthly'=>'Monthly','weekly'=>'Weekly','daily'=>'Daily'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('interest_rate_basis', $product->interest_rate_basis ?? 'annual') === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </section>

        <section class="app-card p-6 space-y-5">
            <div>
                <h2 class="font-extrabold text-lg">Repayment configuration</h2>
                <p class="text-sm app-muted">Set the allowed repayment terms.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div>
                    <label class="block text-sm font-bold mb-2">Minimum term *</label>
                    <input type="number" name="minimum_term" min="1" required
                           value="{{ old('minimum_term', $product->minimum_term ?? 1) }}"
                           class="app-input">
                </div>

                <div>
                    <label class="block text-sm font-bold mb-2">Maximum term *</label>
                    <input type="number" name="maximum_term" min="1" required
                           value="{{ old('maximum_term', $product->maximum_term) }}"
                           class="app-input">
                </div>

                <div>
                    <label class="block text-sm font-bold mb-2">Repayment frequency *</label>
                    <select name="repayment_frequency" required class="app-input">
                        @foreach(['daily'=>'Daily','weekly'=>'Weekly','biweekly'=>'Every two weeks','monthly'=>'Monthly'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('repayment_frequency', $product->repayment_frequency ?? 'monthly') === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </section>

        <section class="app-card p-6 space-y-5">
            <div>
                <h2 class="font-extrabold text-lg">Processing fee</h2>
                <p class="text-sm app-muted">
                    This fee must be paid before a loan application can be submitted.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div>
                    <label class="block text-sm font-bold mb-2">Fee type *</label>
                    <select name="processing_fee_type" required class="app-input">
                        <option value="fixed" @selected(old('processing_fee_type', $product->processing_fee_type ?? 'fixed') === 'fixed')>
                            Fixed amount
                        </option>
                        <option value="percentage" @selected(old('processing_fee_type', $product->processing_fee_type) === 'percentage')>
                            Percentage
                        </option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold mb-2">Fee value *</label>
                    <input type="number" name="processing_fee_value" min="0"
                           step="0.01" required
                           value="{{ old('processing_fee_value', $product->processing_fee_value ?? 0) }}"
                           class="app-input">
                </div>

                <div>
                    <label class="block text-sm font-bold mb-2">Minimum fee (KES)</label>
                    <input type="number" name="minimum_processing_fee" min="0"
                           step="0.01"
                           value="{{ old('minimum_processing_fee', $product->minimum_processing_fee) }}"
                           class="app-input">
                </div>

                <div>
                    <label class="block text-sm font-bold mb-2">Maximum fee (KES)</label>
                    <input type="number" name="maximum_processing_fee" min="0"
                           step="0.01"
                           value="{{ old('maximum_processing_fee', $product->maximum_processing_fee) }}"
                           class="app-input">
                </div>
            </div>
        </section>

        <section class="app-card p-6 space-y-5">
            <div>
                <h2 class="font-extrabold text-lg">Guarantor requirements</h2>
                <p class="text-sm app-muted">Set the number of approved guarantors required.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-bold mb-2">Minimum guarantors *</label>
                    <input type="number" name="minimum_guarantors" min="0" max="20"
                           required
                           value="{{ old('minimum_guarantors', $product->minimum_guarantors ?? 1) }}"
                           class="app-input">
                </div>

                <div class="flex items-center gap-3 pt-7">
                    <input type="checkbox" name="requires_guarantor" value="1"
                           id="requires_guarantor"
                           @checked(old('requires_guarantor', $product->exists ? $product->requires_guarantor : true))
                           class="h-5 w-5 rounded">
                    <label for="requires_guarantor" class="text-sm font-bold">
                        This product requires guarantors
                    </label>
                </div>
            </div>
        </section>

        <section class="app-card p-6">
            <label class="flex items-center gap-3">
                <input type="checkbox" name="is_active" value="1"
                       @checked(old('is_active', $product->exists ? $product->is_active : true))
                       class="h-5 w-5 rounded">
                <span>
                    <span class="block font-bold">Activate this product</span>
                    <span class="block text-xs app-muted">
                        Only active products will be available for loan booking.
                    </span>
                </span>
            </label>
        </section>

        <div class="flex flex-col sm:flex-row justify-end gap-3">
            <a href="{{ route('loan-products.index') }}"
               class="rounded-xl border px-6 py-3 text-center text-sm font-bold">
                Cancel
            </a>

            <button type="submit"
                    class="rounded-xl bg-navy-700 px-7 py-3 text-sm font-bold text-white hover:bg-navy-800">
                {{ $editing ? 'Save changes' : 'Create loan product' }}
            </button>
        </div>
    </form>
</div>
@endsection