
@php
    $editing = isset($guarantor);
    $selectedCustomerId = old(
        'customer_id',
        $editing
            ? $guarantor->customer_id
            : ($selectedCustomer?->id ?? request('customer_id'))
    );
@endphp

<div class="space-y-6">

    {{-- Customer assignment --}}
    <section class="app-card p-5 sm:p-6">
        <div class="mb-5">
            <h2 class="font-extrabold">Customer assignment</h2>
            <p class="mt-1 text-sm app-muted">
                Select the customer whose loan will be supported by this guarantor.
            </p>
        </div>

        <label class="mb-2 block text-sm font-bold">Customer <span class="text-red-500">*</span></label>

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

        <div class="mt-5 rounded-xl border p-4" style="border-color:var(--line);background:var(--bg)">
            <label class="flex items-center gap-3 text-sm font-semibold">
                <input
                    type="checkbox"
                    id="registered_guarantor"
                    class="h-4 w-4 rounded"
                    @checked(old('registered_guarantor_id', $guarantor->registered_guarantor_id ?? false))>
                Guarantor is already a registered customer
            </label>

            <div id="registered-customer-field" class="mt-4 hidden">
                <label class="mb-2 block text-sm font-bold">
                    Select registered guarantor
                </label>

                <select name="registered_guarantor_id" id="registered_guarantor_id" class="app-input">
                    <option value="">Select existing customer</option>

                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}"
                            @selected((string)old('registered_guarantor_id', $guarantor->registered_guarantor_id ?? '') === (string)$customer->id)>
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

    {{-- Personal details --}}
    <section class="app-card p-5 sm:p-6">
        <div class="mb-5">
            <h2 class="font-extrabold">Guarantor personal details</h2>
            <p class="mt-1 text-sm app-muted">
                Enter the guarantor's identification and contact information.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-bold">Full name *</label>
                <input
                    type="text"
                    name="full_name"
                    value="{{ old('full_name', $guarantor->full_name ?? '') }}"
                    required
                    class="app-input"
                    placeholder="Enter full legal name">
                @error('full_name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold">National ID</label>
                <input
                    type="text"
                    name="national_id"
                    value="{{ old('national_id', $guarantor->national_id ?? '') }}"
                    class="app-input"
                    placeholder="National ID number">
                @error('national_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold">Relationship to customer</label>
                <select name="relationship" class="app-input">
                    <option value="">Select relationship</option>
                    @foreach(['Spouse','Parent','Sibling','Child','Relative','Friend','Business partner','Employer','Other'] as $relationship)
                        <option value="{{ $relationship }}"
                            @selected(old('relationship', $guarantor->relationship ?? '') === $relationship)>
                            {{ $relationship }}
                        </option>
                    @endforeach
                </select>
                @error('relationship') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold">Primary phone *</label>
                <input
                    type="tel"
                    name="phone"
                    value="{{ old('phone', $guarantor->phone ?? '') }}"
                    required
                    class="app-input"
                    placeholder="07XXXXXXXX">
                @error('phone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold">Alternative phone</label>
                <input
                    type="tel"
                    name="alternative_phone"
                    value="{{ old('alternative_phone', $guarantor->alternative_phone ?? '') }}"
                    class="app-input"
                    placeholder="Alternative contact">
                @error('alternative_phone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-bold">Email address</label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email', $guarantor->email ?? '') }}"
                    class="app-input"
                    placeholder="example@email.com">
                @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

        </div>
    </section>

    {{-- Residence --}}
    <section class="app-card p-5 sm:p-6">
        <div class="mb-5">
            <h2 class="font-extrabold">Residential information</h2>
            <p class="mt-1 text-sm app-muted">Where the guarantor currently resides.</p>
        </div>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            @foreach([
                'county' => 'County',
                'sub_county' => 'Sub-county',
                'ward' => 'Ward',
                'village' => 'Village / Estate',
            ] as $field => $label)
                <div>
                    <label class="mb-2 block text-sm font-bold">{{ $label }}</label>
                    <input
                        type="text"
                        name="{{ $field }}"
                        value="{{ old($field, $guarantor->$field ?? '') }}"
                        class="app-input"
                        placeholder="{{ $label }}">
                    @error($field) <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            @endforeach

            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-bold">Physical address</label>
                <textarea
                    name="physical_address"
                    rows="3"
                    class="app-input"
                    placeholder="Building, street, landmark or directions">{{ old('physical_address', $guarantor->physical_address ?? '') }}</textarea>
                @error('physical_address') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>
    </section>

    {{-- Employment and income --}}
    <section class="app-card p-5 sm:p-6">
        <div class="mb-5">
            <h2 class="font-extrabold">Employment and financial information</h2>
            <p class="mt-1 text-sm app-muted">
                Capture the guarantor's source of income and financial capacity.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

            <div>
                <label class="mb-2 block text-sm font-bold">Occupation</label>
                <input
                    type="text"
                    name="occupation"
                    value="{{ old('occupation', $guarantor->occupation ?? '') }}"
                    class="app-input"
                    placeholder="Occupation">
                @error('occupation') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold">Employer / Business</label>
                <input
                    type="text"
                    name="employer_name"
                    value="{{ old('employer_name', $guarantor->employer_name ?? '') }}"
                    class="app-input"
                    placeholder="Employer or business name">
                @error('employer_name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold">Monthly income (KES)</label>
                <input
                    type="number"
                    name="monthly_income"
                    min="0"
                    step="0.01"
                    value="{{ old('monthly_income', $guarantor->monthly_income ?? 0) }}"
                    class="app-input"
                    placeholder="0.00">
                @error('monthly_income') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold">Proposed guarantee amount (KES)</label>
                <input
                    type="number"
                    name="guarantee_amount"
                    min="0"
                    step="0.01"
                    value="{{ old('guarantee_amount', $guarantor->guarantee_amount ?? 0) }}"
                    class="app-input"
                    placeholder="0.00">
                @error('guarantee_amount') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

        </div>
    </section>

    {{-- Notes --}}
    <section class="app-card p-5 sm:p-6">
        <h2 class="font-extrabold">Additional notes</h2>
        <p class="mt-1 text-sm app-muted">
            Any relevant information about the guarantor.
        </p>

        <textarea
            name="notes"
            rows="4"
            class="app-input mt-4"
            placeholder="Enter additional notes...">{{ old('notes', $guarantor->notes ?? '') }}</textarea>

        @error('notes') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </section>

    {{-- Actions --}}
    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
        <a href="{{ route('guarantors.index') }}"
           class="rounded-xl border px-6 py-3 text-center text-sm font-bold"
           style="border-color:var(--line)">
            Cancel
        </a>

        <button type="submit"
                class="rounded-xl bg-navy-700 px-7 py-3 text-sm font-bold text-white hover:bg-navy-800">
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
