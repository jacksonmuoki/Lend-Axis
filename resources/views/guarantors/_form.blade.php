
@php
    $editing = isset($guarantor);

    $selectedCustomerId = old(
        'customer_id',
        $editing
            ? $guarantor->customer_id
            : ($selectedCustomer?->id ?? request('customer_id'))
    );
@endphp

<style>
    .guarantor-form-page {
        --gf-navy: #1e3a8a;
        --gf-navy-hover: #172f70;
        --gf-red: #dc2626;
        --gf-red-hover: #b91c1c;
    }

    .guarantor-form-page,
    .guarantor-form-page * {
        box-sizing: border-box;
    }

    .guarantor-form-page .app-card {
        border-radius: 8px;
    }

    .guarantor-form-page .app-input {
        border-radius: 8px;
        transition: border-color .15s ease, background-color .15s ease;
    }

    .guarantor-form-page .app-input:focus,
    .guarantor-form-page .app-input:focus-visible {
        border: 1px solid var(--gf-navy) !important;
        outline: none !important;
        box-shadow: none !important;
    }

    .guarantor-form-page .gf-section-title {
        font-size: 14px;
        font-weight: 850;
        color: var(--text, inherit);
    }

    .guarantor-form-page .gf-section-description {
        margin-top: 4px;
        font-size: 12px;
        color: var(--muted);
    }

    .guarantor-form-page .gf-label {
        display: block;
        margin-bottom: 7px;
        font-size: 12px;
        font-weight: 750;
        color: var(--text, inherit);
    }

    /* FORM ACTIONS */

    .guarantor-form-page .gf-form-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
    }

    .guarantor-form-page .gf-action-button {
        min-height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 0 22px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 800;
        text-align: center;
        text-decoration: none;
        cursor: pointer;
        transition:
            background-color .15s ease,
            border-color .15s ease,
            color .15s ease,
            transform .12s ease;
    }

    .guarantor-form-page .gf-cancel-button {
        background: var(--card, #fff);
        color: var(--text, #334155);
        border-color: var(--line);
    }

    .guarantor-form-page .gf-cancel-button:hover {
        background: #fef2f2;
        color: #b91c1c;
        border-color: #dc2626;
    }

    .guarantor-form-page .gf-cancel-button:active {
        background: #fee2e2;
        color: #991b1b;
        border-color: #b91c1c;
        transform: scale(.97);
    }

    .guarantor-form-page .gf-submit-button {
        background: var(--gf-navy);
        color: #fff;
        border-color: var(--gf-navy);
    }

    .guarantor-form-page .gf-submit-button:hover {
        background: var(--gf-navy-hover);
        border-color: var(--gf-navy-hover);
    }

    .guarantor-form-page .gf-submit-button:active {
        background: #142b64;
        border-color: #142b64;
        transform: scale(.97);
    }

    .guarantor-form-page .gf-action-button:focus-visible {
        outline: 2px solid var(--gf-navy);
        outline-offset: 2px;
    }

    /* DARK MODE */

    .dark .guarantor-form-page .gf-cancel-button {
        background: #1e293b;
        color: #e2e8f0;
        border-color: #475569;
    }

    .dark .guarantor-form-page .gf-cancel-button:hover {
        background: #451f27;
        color: #fca5a5;
        border-color: #dc2626;
    }

    .dark .guarantor-form-page .gf-cancel-button:active {
        background: #5b1e27;
        color: #fecaca;
        border-color: #ef4444;
    }

    .dark .guarantor-form-page .app-input:focus,
    .dark .guarantor-form-page .app-input:focus-visible {
        border-color: #8eaff0 !important;
    }

    /* MOBILE ACTION LAYOUT */

    @media (max-width: 639px) {
        .guarantor-form-page .gf-form-actions {
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            width: 100%;
        }

        .guarantor-form-page .gf-action-button {
            min-width: 0;
            flex: 1 1 0;
            min-height: 42px;
            padding: 0 12px;
            font-size: 11px;
        }

        .guarantor-form-page .gf-cancel-button {
            order: 1;
        }

        .guarantor-form-page .gf-submit-button {
            order: 2;
        }
    }

    @media (max-width: 360px) {
        .guarantor-form-page .gf-form-actions {
            gap: 8px;
        }

        .guarantor-form-page .gf-action-button {
            padding: 0 8px;
            font-size: 10px;
        }
    }
</style>

<div class="guarantor-form-page space-y-6">

    {{-- CUSTOMER ASSIGNMENT --}}

    <section class="app-card p-5 sm:p-6">

        <div class="mb-5">
            <h2 class="gf-section-title">Customer assignment</h2>
        </div>

        <label class="gf-label">
            Customer <span class="text-red-500">*</span>
        </label>

        <select name="customer_id" required class="app-input">
            <option value="">Select customer</option>

            @foreach($customers as $customer)
                <option value="{{ $customer->id }}"
                    @selected((string)$selectedCustomerId === (string)$customer->id)>
                    {{ $customer->customer_number }} -
                    {{ trim($customer->first_name.' '.$customer->middle_name.' '.$customer->last_name) }}
                    ({{ $customer->branch?->name ?? 'No branch' }})
                </option>
            @endforeach
        </select>

        @error('customer_id')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror

        <div class="mt-5 rounded-xl border p-4"
             style="border-color:var(--line);background:var(--bg)">

            <label class="flex items-center gap-3 text-sm font-semibold">

                <input
                    type="checkbox"
                    id="registered_guarantor"
                    class="h-4 w-4 rounded"
                    @checked(old(
                        'registered_guarantor_id',
                        $guarantor->registered_guarantor_id ?? false
                    ))>

                Guarantor is already a registered customer

            </label>

            <div id="registered-customer-field" class="mt-4 hidden">

                <label class="gf-label">
                    Select registered guarantor
                </label>

                <select
                    name="registered_guarantor_id"
                    id="registered_guarantor_id"
                    class="app-input">

                    <option value="">Select existing customer</option>

                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}"
                            @selected((string)old(
                                'registered_guarantor_id',
                                $guarantor->registered_guarantor_id ?? ''
                            ) === (string)$customer->id)>

                            {{ $customer->customer_number }} -
                            {{ trim($customer->first_name.' '.$customer->middle_name.' '.$customer->last_name) }}

                        </option>
                    @endforeach

                </select>

                @error('registered_guarantor_id')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror

            </div>
        </div>

    </section>

    {{-- PERSONAL DETAILS --}}

    <section class="app-card p-5 sm:p-6">

        <div class="mb-5">
            <h2 class="gf-section-title">Guarantor personal details</h2>

            <p class="gf-section-description">
                Enter the guarantor's identification and contact information.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

            <div class="md:col-span-2">

                <label class="gf-label">Full name *</label>

                <input
                    type="text"
                    name="full_name"
                    value="{{ old('full_name', $guarantor->full_name ?? '') }}"
                    required
                    class="app-input"
                    placeholder="Enter full legal name">

                @error('full_name')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror

            </div>

            <div>

                <label class="gf-label">National ID</label>

                <input
                    type="text"
                    name="national_id"
                    value="{{ old('national_id', $guarantor->national_id ?? '') }}"
                    class="app-input"
                    placeholder="National ID number">

                @error('national_id')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror

            </div>

            <div>

                <label class="gf-label">Relationship to customer</label>

                <select name="relationship" class="app-input">

                    <option value="">Select relationship</option>

                    @foreach([
                        'Spouse',
                        'Parent',
                        'Sibling',
                        'Child',
                        'Relative',
                        'Friend',
                        'Business partner',
                        'Employer',
                        'Other'
                    ] as $relationship)

                        <option value="{{ $relationship }}"
                            @selected(old(
                                'relationship',
                                $guarantor->relationship ?? ''
                            ) === $relationship)>
                            {{ $relationship }}
                        </option>

                    @endforeach

                </select>

                @error('relationship')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror

            </div>

            <div>

                <label class="gf-label">Primary phone *</label>

                <input
                    type="tel"
                    name="phone"
                    value="{{ old('phone', $guarantor->phone ?? '') }}"
                    required
                    class="app-input"
                    placeholder="07XXXXXXXX">

                @error('phone')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror

            </div>

            <div>

                <label class="gf-label">Alternative phone</label>

                <input
                    type="tel"
                    name="alternative_phone"
                    value="{{ old('alternative_phone', $guarantor->alternative_phone ?? '') }}"
                    class="app-input"
                    placeholder="Alternative contact">

                @error('alternative_phone')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror

            </div>

            <div class="md:col-span-2">

                <label class="gf-label">Email address</label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email', $guarantor->email ?? '') }}"
                    class="app-input"
                    placeholder="example@email.com">

                @error('email')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror

            </div>

        </div>

    </section>

    {{-- RESIDENTIAL INFORMATION --}}

    <section class="app-card p-5 sm:p-6">

        <div class="mb-5">

            <h2 class="gf-section-title">Residential information</h2>

            <p class="gf-section-description">
                Where the guarantor currently resides.
            </p>

        </div>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

            @foreach([
                'county' => 'County',
                'sub_county' => 'Sub-county',
                'ward' => 'Ward',
                'village' => 'Village / Estate',
            ] as $field => $label)

                <div>

                    <label class="gf-label">{{ $label }}</label>

                    <input
                        type="text"
                        name="{{ $field }}"
                        value="{{ old($field, $guarantor->$field ?? '') }}"
                        class="app-input"
                        placeholder="{{ $label }}">

                    @error($field)
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror

                </div>

            @endforeach

            <div class="md:col-span-2">

                <label class="gf-label">Physical address</label>

                <textarea
                    name="physical_address"
                    rows="3"
                    class="app-input"
                    placeholder="Building, street, landmark or directions">{{ old('physical_address', $guarantor->physical_address ?? '') }}</textarea>

                @error('physical_address')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror

            </div>

        </div>

    </section>

    {{-- EMPLOYMENT AND INCOME --}}

    <section class="app-card p-5 sm:p-6">

        <div class="mb-5">

            <h2 class="gf-section-title">Employment and financial information</h2>

            <p class="gf-section-description">
                Capture the guarantor's source of income and financial capacity.
            </p>

        </div>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

            <div>

                <label class="gf-label">Occupation</label>

                <input
                    type="text"
                    name="occupation"
                    value="{{ old('occupation', $guarantor->occupation ?? '') }}"
                    class="app-input"
                    placeholder="Occupation">

                @error('occupation')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror

            </div>

            <div>

                <label class="gf-label">Employer / Business</label>

                <input
                    type="text"
                    name="employer_name"
                    value="{{ old('employer_name', $guarantor->employer_name ?? '') }}"
                    class="app-input"
                    placeholder="Employer or business name">

                @error('employer_name')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror

            </div>

            <div>

                <label class="gf-label">Monthly income (KES)</label>

                <input
                    type="number"
                    name="monthly_income"
                    min="0"
                    step="0.01"
                    value="{{ old('monthly_income', $guarantor->monthly_income ?? 0) }}"
                    class="app-input"
                    placeholder="0.00">

                @error('monthly_income')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror

            </div>

            <div>

                <label class="gf-label">Proposed guarantee amount (KES)</label>

                <input
                    type="number"
                    name="guarantee_amount"
                    min="0"
                    step="0.01"
                    value="{{ old('guarantee_amount', $guarantor->guarantee_amount ?? 0) }}"
                    class="app-input"
                    placeholder="0.00">

                @error('guarantee_amount')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror

            </div>

        </div>

    </section>

    {{-- ADDITIONAL NOTES --}}

    <section class="app-card p-5 sm:p-6">

        <h2 class="gf-section-title">Additional notes</h2>

        <p class="gf-section-description">
            Any relevant information about the guarantor.
        </p>

        <textarea
            name="notes"
            rows="4"
            class="app-input mt-4"
            placeholder="Enter additional notes...">{{ old('notes', $guarantor->notes ?? '') }}</textarea>

        @error('notes')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror

    </section>

    {{-- FORM ACTIONS --}}

    <div class="gf-form-actions">

        <a
            href="{{ route('guarantors.index') }}"
            class="gf-action-button gf-cancel-button">

            <i data-lucide="x" class="w-4 h-4"></i>

            Cancel

        </a>

        <button
            type="submit"
            class="gf-action-button gf-submit-button">

            <i
                data-lucide="{{ $editing ? 'save' : 'user-plus' }}"
                class="w-4 h-4">
            </i>

            {{ $editing ? 'Update guarantor' : 'Register guarantor' }}

        </button>

    </div>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const checkbox = document.getElementById('registered_guarantor');
    const field = document.getElementById('registered-customer-field');
    const select = document.getElementById('registered_guarantor_id');

    if (!checkbox || !field || !select) return;

    function toggleRegisteredCustomer() {

        field.classList.toggle('hidden', !checkbox.checked);

        select.disabled = !checkbox.checked;

        if (!checkbox.checked) {
            select.value = '';
        }

    }

    checkbox.addEventListener('change', toggleRegisteredCustomer);

    toggleRegisteredCustomer();

});
</script>
@endpush
