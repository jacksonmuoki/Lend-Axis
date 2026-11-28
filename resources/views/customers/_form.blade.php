@php
    $editing = isset($customer);
    $businessRows = old('businesses');

    if ($businessRows === null) {
        $businessRows = $editing
            ? $customer->businesses->map(fn ($business) => $business->only([
                'business_name', 'business_type', 'business_category',
                'registration_number', 'ownership_type', 'owner_position',
                'number_of_owners', 'nature_of_business', 'products_services',
                'established_date', 'county', 'sub_county', 'ward',
                'village', 'physical_address', 'business_phone',
                'business_email', 'monthly_sales', 'monthly_expenses',
                'number_of_employees', 'permanent_employees',
                'casual_employees', 'premises_type', 'monthly_rent',
                'landlord_name', 'landlord_phone', 'business_permit_number',
                'permit_expiry_date', 'business_description',
            ]))->toArray()
            : [];
    }

    if (empty($businessRows)) {
        $businessRows = [[]];
    }

    $field = fn ($name, $default = '') => old(
        $name,
        $editing ? ($customer->{$name} ?? $default) : $default
    );

    $canAssign = auth()->user()->hasAnyRole(['super_admin', 'operations_manager']);

    /*
    |--------------------------------------------------------------------------
    | Wizard steps and server-side error mapping
    |--------------------------------------------------------------------------
    */

    $stepTitles = [
        'Personal details',
        'Contact & address',
        'Employment & income',
        'Business',
        'Next of kin',
        $canAssign ? 'Eligibility & assignment' : 'Loan eligibility',
    ];

    $stepFields = [
        1 => ['first_name', 'middle_name', 'last_name', 'gender', 'date_of_birth', 'marital_status',
              'national_id', 'national_id_type', 'passport_number', 'kra_pin'],
        2 => ['phone', 'alternative_phone', 'email', 'county', 'sub_county', 'ward', 'village',
              'estate', 'postal_address', 'physical_address'],
        3 => ['employment_status', 'occupation', 'employer_name', 'monthly_income',
              'monthly_expenses', 'work_address'],
        4 => ['has_business'],
        5 => ['next_of_kin_name', 'next_of_kin_relationship', 'next_of_kin_phone',
              'next_of_kin_id_number', 'next_of_kin_address'],
        6 => ['loan_limit', 'branch_id', 'loan_officer_id'],
    ];

    $errorSteps = collect($errors->keys())
        ->map(function ($key) use ($stepFields) {
            if (str_starts_with($key, 'businesses')) {
                return 4;
            }

            foreach ($stepFields as $number => $names) {
                if (in_array($key, $names, true)) {
                    return $number;
                }
            }

            return null;
        })
        ->filter()
        ->unique()
        ->sort()
        ->values()
        ->all();

    $startStep = $errorSteps[0] ?? 1;

    /*
    |--------------------------------------------------------------------------
    | Initial state for conditional sections
    |--------------------------------------------------------------------------
    */

    $hasBusinessData = collect($businessRows)->contains(fn ($row) => filled($row['business_name'] ?? null));

    $hasBusiness = old('has_business') !== null
        ? old('has_business') == '1'
        : ($hasBusinessData || in_array($field('employment_status'), ['self_employed', 'business_owner'], true));

    $wizardConfig = [
        'editing' => $editing,
        'hasErrors' => $errors->any(),
        'startStep' => $startStep,
        'errorSteps' => $errorSteps,
        'steps' => $stepTitles,
        'idType' => $field('national_id_type', 'national_id') ?: 'national_id',
        'employment' => $field('employment_status') ?: '',
        'hasBusiness' => $hasBusiness,
        'showMoreAddress' => filled($field('village')) || filled($field('estate')) || filled($field('postal_address')),
        'showKinMore' => filled($field('next_of_kin_id_number')) || filled($field('next_of_kin_address')),
        'businesses' => $businessRows,
    ];

    /*
    |--------------------------------------------------------------------------
    | Business field definitions (rendered once per business)
    |--------------------------------------------------------------------------
    */

    $bizGroups = [
        [
            'title' => 'Business profile',
            'fields' => [
                'business_name' => ['label' => 'Business name', 'placeholder' => 'Business name'],
                'business_type' => ['label' => 'Business type', 'type' => 'select', 'placeholder' => 'Select type', 'options' => [
                    'retail' => 'Retail', 'wholesale' => 'Wholesale', 'service' => 'Service',
                    'manufacturing' => 'Manufacturing', 'agriculture' => 'Agriculture', 'other' => 'Other',
                ]],
                'business_category' => ['label' => 'Business category', 'placeholder' => 'e.g. Retail shop'],
                'established_date' => ['label' => 'Date established', 'type' => 'date'],
                'ownership_type' => ['label' => 'Ownership type', 'type' => 'select', 'placeholder' => 'Select ownership', 'options' => [
                    'sole_proprietorship' => 'Sole proprietorship', 'partnership' => 'Partnership',
                    'limited_company' => 'Limited company', 'family_business' => 'Family business', 'other' => 'Other',
                ]],
                'owner_position' => ['label' => "Owner's position", 'placeholder' => 'e.g. Owner, Director', 'show' => 'hasOwners(business)'],
                'number_of_owners' => ['label' => 'Number of owners', 'type' => 'number', 'attrs' => 'min="1"', 'show' => 'hasOwners(business)'],
            ],
        ],
        [
            'title' => 'Trading and staff',
            'fields' => [
                'business_phone' => ['label' => 'Business phone'],
                'monthly_sales' => ['label' => 'Monthly sales (KES)', 'type' => 'number', 'attrs' => 'min="0" step="0.01"'],
                'monthly_expenses' => ['label' => 'Monthly expenses (KES)', 'type' => 'number', 'attrs' => 'min="0" step="0.01"'],
                'number_of_employees' => ['label' => 'Number of employees', 'type' => 'number', 'attrs' => 'min="0"'],
                'permanent_employees' => ['label' => 'Permanent employees', 'type' => 'number', 'attrs' => 'min="0"', 'show' => 'Number(business.number_of_employees) > 0'],
                'casual_employees' => ['label' => 'Casual employees', 'type' => 'number', 'attrs' => 'min="0"', 'show' => 'Number(business.number_of_employees) > 0'],
            ],
        ],
        [
            'title' => 'Premises',
            'fields' => [
                'premises_type' => ['label' => 'Premises type', 'type' => 'select', 'placeholder' => 'Select premises', 'options' => [
                    'owned' => 'Owned', 'rented' => 'Rented', 'family' => 'Family premises',
                    'market_stall' => 'Market stall', 'mobile' => 'Mobile', 'other' => 'Other',
                ]],
                'monthly_rent' => ['label' => 'Monthly rent (KES)', 'type' => 'number', 'attrs' => 'min="0" step="0.01"', 'show' => "business.premises_type === 'rented'"],
                'landlord_name' => ['label' => 'Landlord name', 'show' => "business.premises_type === 'rented'"],
                'landlord_phone' => ['label' => 'Landlord phone', 'show' => "business.premises_type === 'rented'"],
            ],
        ],
        [
            'title' => 'Location',
            'fields' => [
                'county' => ['label' => 'County'],
                'sub_county' => ['label' => 'Sub-county'],
                'ward' => ['label' => 'Ward'],
                'village' => ['label' => 'Village / estate'],
                'physical_address' => ['label' => 'Physical business address', 'span' => 'md:col-span-2'],
            ],
        ],
        [
            'title' => 'Additional details',
            'collapsible' => true,
            'fields' => [
                'business_email' => ['label' => 'Business email', 'type' => 'email'],
                'registration_number' => ['label' => 'Registration number'],
                'business_permit_number' => ['label' => 'Business permit number'],
                'permit_expiry_date' => ['label' => 'Permit expiry date', 'type' => 'date'],
                'nature_of_business' => ['label' => 'Nature of business', 'type' => 'textarea', 'span' => 'md:col-span-3'],
                'products_services' => ['label' => 'Products and services', 'type' => 'textarea', 'span' => 'md:col-span-3'],
                'business_description' => ['label' => 'Business description', 'type' => 'textarea', 'span' => 'md:col-span-3'],
            ],
        ],
    ];
@endphp

<style>
    /* Wizard styling (uses the shared theme variables) */
    .wiz-label {
        display: block;
        margin-bottom: 6px;
        font-size: 13px;
        font-weight: 500;
        color: var(--text);
    }

    .wiz-req {
        color: var(--bad);
    }

    .wiz-hint {
        margin-top: 6px;
        font-size: 12px;
        color: var(--muted);
    }

    .wiz-subtitle {
        padding-bottom: 8px;
        font-size: 14px;
        font-weight: 600;
        color: var(--text);
        border-bottom: 1px solid var(--line);
    }

    .wiz-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 500;
        color: var(--blue);
    }

    .wiz-link:hover {
        text-decoration: underline;
    }

    .wiz-dot {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: none;
        height: 28px;
        width: 28px;
        font-size: 12px;
        font-weight: 600;
        color: var(--muted);
        background: var(--btn);
        border: 1px solid var(--line);
        border-radius: 9999px;
    }

    .wiz-dot.is-done {
        color: #ffffff;
        background: var(--navy);
        border-color: var(--navy);
    }

    .wiz-dot.is-active {
        color: #ffffff;
        background: var(--blue);
        border-color: var(--blue);
        box-shadow: 0 0 0 3px color-mix(in srgb, var(--blue) 20%, transparent);
    }

    :root.dark .wiz-dot.is-done,
    :root.dark .wiz-dot.is-active {
        color: #0f1419;
    }

    .wiz-line {
        height: 1px;
        background: var(--line);
    }

    .wiz-line.is-done {
        background: var(--navy);
    }

    .wiz-step-title {
        font-size: 13px;
        font-weight: 500;
        color: var(--muted);
    }

    .wiz-step-title.is-active {
        font-weight: 600;
        color: var(--text);
    }

    .wiz-error-dot {
        height: 8px;
        width: 8px;
        background: var(--bad);
        border-radius: 9999px;
    }

    /* Dropdowns: custom chevron and theme-matched option list */
    select.app-input {
        appearance: none;
        -webkit-appearance: none;
        padding-right: 2.25rem;
        cursor: pointer;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236b7a8c' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 0.75rem center;
        background-size: 16px;
    }

    select.app-input option {
        color: var(--text);
        background: var(--card);
    }

    textarea.app-input {
        resize: vertical;
    }
</style>

<form method="POST"
      action="{{ $formAction }}"
      class="space-y-5"
      novalidate
      x-data="customerForm()"
      @submit="submitForm($event)">

    @csrf

    @if($editing)
        @method('PUT')
    @endif

    <input type="hidden" name="has_business" :value="hasBusiness ? 1 : 0">

    @if($errors->any())
        <div class="alert alert-error" role="alert">
            <div>
                <p class="mb-1 font-semibold">Please correct the following errors:</p>
                <ul class="list-disc space-y-1 pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <p class="mt-2 text-xs">Steps with problems are marked with a red dot.</p>
            </div>
        </div>
    @endif

    {{-- =====================================================
         PROGRESS
    ====================================================== --}}
    <nav x-ref="stepper" class="app-card scroll-mt-20 p-4 sm:p-5" aria-label="Registration progress">

        {{-- Desktop stepper --}}
        <ol class="hidden items-start md:flex">
            <template x-for="(title, i) in steps" :key="i">
                <li class="flex flex-1 items-start last:flex-none">

                    <button type="button"
                            @click="jumpTo(i + 1)"
                            :disabled="i + 1 > maxStep"
                            :class="i + 1 > maxStep ? 'cursor-not-allowed opacity-70' : ''"
                            :aria-current="step === i + 1 ? 'step' : null"
                            class="flex items-center gap-2.5 text-left">

                        <span class="wiz-dot"
                              :class="{ 'is-active': step === i + 1, 'is-done': isDone(i + 1) }">
                            <svg x-show="isDone(i + 1)" x-cloak class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 6 9 17l-5-5"/>
                            </svg>
                            <span x-show="!isDone(i + 1)" x-text="i + 1"></span>
                        </span>

                        <span class="wiz-step-title"
                              :class="{ 'is-active': step === i + 1 }"
                              x-text="title"></span>

                        <span x-show="errorSteps.includes(i + 1) && step !== i + 1"
                              x-cloak
                              class="wiz-error-dot"
                              title="This step has errors"></span>
                    </button>

                    <div x-show="i < total - 1"
                         class="wiz-line mx-3 mt-3.5 flex-1"
                         :class="{ 'is-done': i + 1 < maxStep }"></div>

                </li>
            </template>
        </ol>

        {{-- Mobile progress --}}
        <div class="md:hidden">
            <div class="flex items-baseline justify-between gap-3">
                <p class="text-sm font-semibold app-text" x-text="steps[step - 1]"></p>
                <p class="text-xs app-muted">Step <span x-text="step"></span> of <span x-text="total"></span></p>
            </div>

            <div class="mt-3 h-1.5 overflow-hidden rounded-full" style="background: var(--track)">
                <div class="h-full rounded-full transition-all duration-300"
                     style="background: var(--blue)"
                     :style="`width: ${(step / total) * 100}%; background: var(--blue)`"></div>
            </div>
        </div>

    </nav>


    {{-- =====================================================
         STEP 1 - PERSONAL DETAILS
    ====================================================== --}}
    <section data-step="1" x-show="step === 1" x-cloak class="app-card space-y-6 p-5 sm:p-6">

        <div>
            <h2 class="text-base font-semibold app-text">Personal details</h2>
            <p class="mt-1 text-sm app-muted">Basic details and identification of the customer.</p>
        </div>

        <div class="space-y-4">
            <h3 class="wiz-subtitle">Personal information</h3>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div>
                    <label class="wiz-label">First name <span class="wiz-req">*</span></label>
                    <input name="first_name" required value="{{ $field('first_name') }}" class="app-input" placeholder="First name">
                </div>

                <div>
                    <label class="wiz-label">Middle name</label>
                    <input name="middle_name" value="{{ $field('middle_name') }}" class="app-input" placeholder="Middle name">
                </div>

                <div>
                    <label class="wiz-label">Last name <span class="wiz-req">*</span></label>
                    <input name="last_name" required value="{{ $field('last_name') }}" class="app-input" placeholder="Last name">
                </div>

                <div>
                    <label class="wiz-label">Gender</label>
                    <select name="gender" class="app-input">
                        <option value="">Select gender</option>
                        @foreach(['male' => 'Male', 'female' => 'Female', 'other' => 'Other'] as $value => $label)
                            <option value="{{ $value }}" @selected($field('gender') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="wiz-label">Date of birth</label>
                    <input type="date" name="date_of_birth"
                           value="{{ $field('date_of_birth') ? \Illuminate\Support\Carbon::parse($field('date_of_birth'))->format('Y-m-d') : '' }}"
                           class="app-input">
                </div>

                <div>
                    <label class="wiz-label">Marital status</label>
                    <select name="marital_status" class="app-input">
                        <option value="">Select status</option>
                        @foreach(['single' => 'Single', 'married' => 'Married', 'divorced' => 'Divorced', 'widowed' => 'Widowed', 'separated' => 'Separated'] as $value => $label)
                            <option value="{{ $value }}" @selected($field('marital_status') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="space-y-4">
            <h3 class="wiz-subtitle">Identification</h3>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div>
                    <label class="wiz-label">Identification type</label>
                    <select name="national_id_type" x-model="idType" class="app-input">
                        @foreach(['national_id' => 'National ID', 'alien_id' => 'Alien ID', 'passport' => 'Passport'] as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div x-show="idType !== 'passport'">
                    <label class="wiz-label" x-text="idType === 'alien_id' ? 'Alien ID number' : 'National ID number'">National ID number</label>
                    <input name="national_id" value="{{ $field('national_id') }}" class="app-input" placeholder="ID number">
                </div>

                <div x-show="idType === 'passport'" x-cloak>
                    <label class="wiz-label">Passport number</label>
                    <input name="passport_number" value="{{ $field('passport_number') }}" class="app-input" placeholder="Passport number">
                </div>

                <div>
                    <label class="wiz-label">KRA PIN</label>
                    <input name="kra_pin" value="{{ $field('kra_pin') }}" class="app-input" placeholder="KRA PIN">
                </div>
            </div>
        </div>

    </section>


    {{-- =====================================================
         STEP 2 - CONTACT AND ADDRESS
    ====================================================== --}}
    <section data-step="2" x-show="step === 2" x-cloak class="app-card space-y-6 p-5 sm:p-6">

        <div>
            <h2 class="text-base font-semibold app-text">Contact and address</h2>
            <p class="mt-1 text-sm app-muted">How to reach the customer and where they live.</p>
        </div>

        <div class="space-y-4">
            <h3 class="wiz-subtitle">Contact details</h3>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div>
                    <label class="wiz-label">Primary phone <span class="wiz-req">*</span></label>
                    <input name="phone" required value="{{ $field('phone') }}" class="app-input" placeholder="07XX XXX XXX">
                </div>

                <div>
                    <label class="wiz-label">Alternative phone</label>
                    <input name="alternative_phone" value="{{ $field('alternative_phone') }}" class="app-input" placeholder="Alternative phone">
                </div>

                <div>
                    <label class="wiz-label">Email address</label>
                    <input type="email" name="email" value="{{ $field('email') }}" class="app-input" placeholder="customer@example.com">
                </div>
            </div>
        </div>

        <div class="space-y-4">
            <h3 class="wiz-subtitle">Residential address</h3>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                @foreach(['county' => 'County', 'sub_county' => 'Sub-county', 'ward' => 'Ward'] as $name => $label)
                    <div>
                        <label class="wiz-label">{{ $label }}</label>
                        <input name="{{ $name }}" value="{{ $field($name) }}" class="app-input" placeholder="{{ $label }}">
                    </div>
                @endforeach

                <div class="md:col-span-3">
                    <label class="wiz-label">Physical address</label>
                    <textarea name="physical_address" rows="2" class="app-input" placeholder="Enter full residential address">{{ $field('physical_address') }}</textarea>
                </div>
            </div>

            <button type="button" class="wiz-link" @click="showMoreAddress = !showMoreAddress">
                <span x-text="showMoreAddress ? 'Hide village, estate and postal address' : 'Add village, estate or postal address'"></span>
            </button>

            <div x-show="showMoreAddress" x-cloak class="grid grid-cols-1 gap-4 md:grid-cols-3">
                @foreach(['village' => 'Village', 'estate' => 'Estate', 'postal_address' => 'Postal address'] as $name => $label)
                    <div>
                        <label class="wiz-label">{{ $label }}</label>
                        <input name="{{ $name }}" value="{{ $field($name) }}" class="app-input" placeholder="{{ $label }}">
                    </div>
                @endforeach
            </div>
        </div>

    </section>


    {{-- =====================================================
         STEP 3 - EMPLOYMENT AND INCOME
    ====================================================== --}}
    <section data-step="3" x-show="step === 3" x-cloak class="app-card space-y-6 p-5 sm:p-6">

        <div>
            <h2 class="text-base font-semibold app-text">Employment and income</h2>
            <p class="mt-1 text-sm app-muted">Work situation and the customer's monthly finances.</p>
        </div>

        <div class="space-y-4">
            <h3 class="wiz-subtitle">Employment</h3>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div>
                    <label class="wiz-label">Employment status</label>
                    <select name="employment_status" x-model="employment" class="app-input">
                        <option value="">Select status</option>
                        @foreach(['employed' => 'Employed', 'self_employed' => 'Self employed', 'business_owner' => 'Business owner', 'casual' => 'Casual worker', 'farmer' => 'Farmer', 'unemployed' => 'Unemployed', 'retired' => 'Retired'] as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div x-show="hasWork" x-cloak>
                    <label class="wiz-label">Occupation</label>
                    <input name="occupation" value="{{ $field('occupation') }}" class="app-input" placeholder="Occupation">
                </div>

                <div x-show="employment === 'employed'" x-cloak>
                    <label class="wiz-label">Employer name</label>
                    <input name="employer_name" value="{{ $field('employer_name') }}" class="app-input" placeholder="Employer">
                </div>

                <div x-show="hasWork" x-cloak class="md:col-span-3">
                    <label class="wiz-label">Work / business address</label>
                    <input name="work_address" value="{{ $field('work_address') }}" class="app-input" placeholder="Work address">
                </div>
            </div>

            <p x-show="employment === ''" class="wiz-hint">
                Select an employment status to see the relevant fields.
            </p>
        </div>

        <div class="space-y-4">
            <h3 class="wiz-subtitle">Monthly income and expenses</h3>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div>
                    <label class="wiz-label">Monthly income (KES)</label>
                    <input type="number" min="0" step="0.01" name="monthly_income" value="{{ $field('monthly_income', 0) }}" class="app-input">
                </div>

                <div>
                    <label class="wiz-label">Monthly expenses (KES)</label>
                    <input type="number" min="0" step="0.01" name="monthly_expenses" value="{{ $field('monthly_expenses', 0) }}" class="app-input">
                </div>
            </div>
        </div>

    </section>


    {{-- =====================================================
         STEP 4 - BUSINESS
    ====================================================== --}}
    <section data-step="4" x-show="step === 4" x-cloak class="app-card space-y-6 p-5 sm:p-6">

        <div>
            <h2 class="text-base font-semibold app-text">Business</h2>
            <p class="mt-1 text-sm app-muted">Businesses owned or operated by this customer.</p>
        </div>

        <div class="flex items-center justify-between gap-4 rounded-lg p-4"
             style="border: 1px solid var(--line); background: var(--table-head)">

            <div>
                <p class="text-sm font-medium app-text">This customer operates a business</p>
                <p class="mt-0.5 text-xs app-muted">
                    Turn this on to record business details. Leave it off for salaried or non-business customers.
                </p>
            </div>

            <button type="button"
                    role="switch"
                    :aria-checked="hasBusiness"
                    aria-label="Customer operates a business"
                    @click="hasBusiness = !hasBusiness; businessTouched = true"
                    class="relative inline-flex h-6 w-11 shrink-0 items-center rounded-full transition-colors"
                    :style="hasBusiness ? 'background: var(--blue)' : 'background: var(--track)'">
                <span class="inline-block h-5 w-5 transform rounded-full bg-white shadow transition-transform"
                      :class="hasBusiness ? 'translate-x-[22px]' : 'translate-x-0.5'"></span>
            </button>
        </div>

        <p x-show="!hasBusiness" class="text-sm app-muted">
            No business details will be recorded. You can continue to the next step.
        </p>

        <template x-if="hasBusiness">
            <div class="space-y-5">

                <template x-for="(business, index) in businesses" :key="business.key">
                    <div class="space-y-5 rounded-lg p-4 sm:p-5"
                         style="border: 1px solid var(--line); background: var(--table-head)">

                        <div class="flex items-center justify-between">
                            <h3 class="text-sm font-semibold app-text">Business <span x-text="index + 1"></span></h3>

                            <button type="button"
                                    x-show="businesses.length > 1"
                                    @click="removeBusiness(index)"
                                    class="text-sm font-medium"
                                    style="color: var(--bad)">
                                Remove
                            </button>
                        </div>

                        @foreach($bizGroups as $group)

                            @if(!empty($group['collapsible']))
                                <button type="button" class="wiz-link" @click="business.show_more = !business.show_more">
                                    <span x-text="business.show_more ? 'Hide additional details' : 'Add registration, permit and description details'"></span>
                                </button>
                            @endif

                            <div class="space-y-3"
                                 @if(!empty($group['collapsible'])) x-show="business.show_more" x-cloak @endif>

                                <h4 class="text-xs font-semibold app-muted">{{ $group['title'] }}</h4>

                                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

                                    @foreach($group['fields'] as $name => $f)

                                        @php($type = $f['type'] ?? 'text')

                                        <div class="{{ $f['span'] ?? '' }}"
                                             @if(!empty($f['show'])) x-show="{{ $f['show'] }}" x-cloak @endif>

                                            <label class="wiz-label">{{ $f['label'] }}</label>

                                            @if($type === 'select')

                                                <select :name="`businesses[${index}][{{ $name }}]`"
                                                        x-model="business.{{ $name }}"
                                                        class="app-input">
                                                    <option value="">{{ $f['placeholder'] ?? 'Select' }}</option>
                                                    @foreach($f['options'] as $value => $label)
                                                        <option value="{{ $value }}">{{ $label }}</option>
                                                    @endforeach
                                                </select>

                                            @elseif($type === 'textarea')

                                                <textarea rows="2"
                                                          :name="`businesses[${index}][{{ $name }}]`"
                                                          x-model="business.{{ $name }}"
                                                          class="app-input"></textarea>

                                            @else

                                                <input type="{{ $type }}"
                                                       {!! $f['attrs'] ?? '' !!}
                                                       :name="`businesses[${index}][{{ $name }}]`"
                                                       x-model="business.{{ $name }}"
                                                       class="app-input"
                                                       @if(!empty($f['placeholder'])) placeholder="{{ $f['placeholder'] }}" @endif>

                                            @endif

                                        </div>

                                    @endforeach

                                </div>
                            </div>

                        @endforeach

                    </div>
                </template>

                <button type="button" class="app-btn" @click="addBusiness()">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                    Add another business
                </button>

            </div>
        </template>

    </section>


    {{-- =====================================================
         STEP 5 - NEXT OF KIN
    ====================================================== --}}
    <section data-step="5" x-show="step === 5" x-cloak class="app-card space-y-6 p-5 sm:p-6">

        <div>
            <h2 class="text-base font-semibold app-text">Next of kin</h2>
            <p class="mt-1 text-sm app-muted">Primary emergency contact for the customer.</p>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <div>
                <label class="wiz-label">Full name</label>
                <input name="next_of_kin_name" value="{{ $field('next_of_kin_name') }}" class="app-input" placeholder="Full name">
            </div>

            <div>
                <label class="wiz-label">Relationship</label>
                <input name="next_of_kin_relationship" value="{{ $field('next_of_kin_relationship') }}" class="app-input" placeholder="e.g. Spouse, sibling">
            </div>

            <div>
                <label class="wiz-label">Phone number</label>
                <input name="next_of_kin_phone" value="{{ $field('next_of_kin_phone') }}" class="app-input" placeholder="Phone number">
            </div>
        </div>

        <button type="button" class="wiz-link" @click="showKinMore = !showKinMore">
            <span x-text="showKinMore ? 'Hide ID number and address' : 'Add ID number and address'"></span>
        </button>

        <div x-show="showKinMore" x-cloak class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <div>
                <label class="wiz-label">National ID number</label>
                <input name="next_of_kin_id_number" value="{{ $field('next_of_kin_id_number') }}" class="app-input" placeholder="ID number">
            </div>

            <div class="md:col-span-2">
                <label class="wiz-label">Address</label>
                <textarea name="next_of_kin_address" rows="2" class="app-input" placeholder="Next of kin address">{{ $field('next_of_kin_address') }}</textarea>
            </div>
        </div>

    </section>


    {{-- =====================================================
         STEP 6 - ELIGIBILITY AND ASSIGNMENT
    ====================================================== --}}
    <section data-step="6" x-show="step === 6" x-cloak class="app-card space-y-6 p-5 sm:p-6">

        <div>
            <h2 class="text-base font-semibold app-text">{{ $canAssign ? 'Eligibility and assignment' : 'Loan eligibility' }}</h2>
            <p class="mt-1 text-sm app-muted">
                {{ $canAssign ? 'Set the borrowing limit and choose the branch and loan officer.' : 'Set the maximum amount this customer may qualify to borrow.' }}
            </p>
        </div>

        <div class="space-y-4">
            <h3 class="wiz-subtitle">Loan eligibility</h3>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label class="wiz-label">Maximum loan limit (KES) <span class="wiz-req">*</span></label>

                    <input type="number"
                           name="loan_limit"
                           min="0"
                           step="0.01"
                           required
                           value="{{ $field('loan_limit', 0) }}"
                           class="app-input"
                           placeholder="Enter maximum loan limit">

                    <p class="wiz-hint">
                        This is the customer's eligibility ceiling. It is not a loan disbursement or approval.
                    </p>
                </div>
            </div>
        </div>

        @if($canAssign)
            <div class="space-y-4">
                <h3 class="wiz-subtitle">Assignment</h3>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="wiz-label">Branch <span class="wiz-req">*</span></label>

                        <select name="branch_id" required class="app-input">
                            <option value="">Select branch</option>

                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}"
                                    @selected(old('branch_id', $customer->branch_id ?? '') == $branch->id)>
                                    {{ $branch->name }}{{ $branch->area ? ' — ' . $branch->area->name : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="wiz-label">Loan officer</label>

                        <select name="loan_officer_id" class="app-input">
                            <option value="">Unassigned</option>

                            @foreach($loanOfficers as $officer)
                                <option value="{{ $officer->id }}"
                                    @selected(old('loan_officer_id', $customer->loan_officer_id ?? '') == $officer->id)>
                                    {{ $officer->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        @endif

    </section>


    {{-- =====================================================
         NAVIGATION
    ====================================================== --}}
    <div class="space-y-3">

        <p x-show="notice" x-cloak x-text="notice" class="alert alert-error" role="alert"></p>

        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">

            <a href="{{ route('customers.index') }}" class="app-btn">
                Cancel
            </a>

            <div class="flex flex-col-reverse gap-3 sm:flex-row">

                <button type="button" class="app-btn" x-show="step > 1" x-cloak @click="prev()">
                    Back
                </button>

                <button type="button" class="app-btn app-btn-primary" x-show="step < total" @click="next()">
                    Continue
                </button>

                <button type="submit" class="app-btn app-btn-primary" x-show="step === total" x-cloak :disabled="submitting">
                    {{ $editing ? 'Save customer changes' : 'Register customer' }}
                </button>

            </div>

        </div>

    </div>

</form>

<script>
function customerForm() {
    const config = @json($wizardConfig);

    const businessFields = [
        'business_name', 'business_type', 'business_category', 'registration_number',
        'ownership_type', 'owner_position', 'number_of_owners', 'nature_of_business',
        'products_services', 'established_date', 'county', 'sub_county', 'ward', 'village',
        'physical_address', 'business_phone', 'business_email', 'monthly_sales',
        'monthly_expenses', 'number_of_employees', 'permanent_employees', 'casual_employees',
        'premises_type', 'monthly_rent', 'landlord_name', 'landlord_phone',
        'business_permit_number', 'permit_expiry_date', 'business_description'
    ];

    // Fields kept behind the "Additional details" toggle.
    const moreFields = [
        'business_email', 'registration_number', 'business_permit_number',
        'permit_expiry_date', 'nature_of_business', 'products_services', 'business_description'
    ];

    const blankBusiness = () => {
        const business = {
            key: Date.now() + '-' + Math.random().toString(36).slice(2),
            show_more: false
        };

        businessFields.forEach(name => { business[name] = ''; });

        return business;
    };

    const normaliseBusiness = (item) => {
        const business = blankBusiness();

        businessFields.forEach(name => {
            let value = item && item[name] !== null && item[name] !== undefined ? item[name] : '';

            if (name.endsWith('_date') && value) {
                value = String(value).slice(0, 10);
            }

            business[name] = value;
        });

        business.show_more = moreFields.some(name => String(business[name]).trim() !== '');

        return business;
    };

    return {
        // Wizard state
        steps: config.steps,
        total: config.steps.length,
        step: config.startStep,
        maxStep: (config.editing || config.hasErrors) ? config.steps.length + 1 : config.startStep,
        errorSteps: config.errorSteps,
        notice: '',
        submitting: false,

        // Conditional field state
        idType: config.idType,
        employment: config.employment,
        hasBusiness: config.hasBusiness,
        businessTouched: false,
        showMoreAddress: config.showMoreAddress,
        showKinMore: config.showKinMore,
        businesses: config.businesses.map(normaliseBusiness),

        init() {
            // Suggest the business section when the employment status implies one.
            this.$watch('employment', value => {
                if (!this.businessTouched) {
                    this.hasBusiness = ['self_employed', 'business_owner'].includes(value);
                }
            });
        },

        get hasWork() {
            return this.employment !== '' && !['unemployed', 'retired'].includes(this.employment);
        },

        hasOwners(business) {
            return ['partnership', 'limited_company', 'family_business', 'other'].includes(business.ownership_type);
        },

        isDone(number) {
            return number < this.maxStep && number !== this.step;
        },

        // Validate only the visible fields of a step.
        validateStep(number) {
            const container = this.$root.querySelector(`[data-step="${number}"]`);

            if (!container) {
                return true;
            }

            const fields = container.querySelectorAll('input, select, textarea');

            for (const el of fields) {
                if (el.type === 'hidden' || el.disabled || el.offsetParent === null) {
                    continue;
                }

                if (!el.checkValidity()) {
                    el.reportValidity();
                    return false;
                }
            }

            return true;
        },

        go(number) {
            if (number < 1 || number > this.total) {
                return;
            }

            this.notice = '';
            this.step = number;

            this.$nextTick(() => {
                if (this.$refs.stepper) {
                    this.$refs.stepper.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        },

        next() {
            if (!this.validateStep(this.step)) {
                return;
            }

            this.maxStep = Math.max(this.maxStep, this.step + 1);
            this.go(this.step + 1);
        },

        prev() {
            this.go(this.step - 1);
        },

        jumpTo(number) {
            if (number === this.step || number > this.maxStep) {
                return;
            }

            if (number > this.step && !this.validateStep(this.step)) {
                return;
            }

            this.go(number);
        },

        submitForm(event) {
            // Enter inside a field should move on, not submit early.
            if (this.step < this.total) {
                event.preventDefault();
                this.next();
                return;
            }

            const invalid = Array.from(this.$root.querySelectorAll('input, select, textarea'))
                .find(el => el.type !== 'hidden' && !el.disabled && !el.checkValidity());

            if (invalid) {
                event.preventDefault();

                const holder = invalid.closest('[data-step]');

                if (holder) {
                    this.go(Number(holder.dataset.step));
                }

                this.$nextTick(() => {
                    if (invalid.offsetParent !== null) {
                        invalid.reportValidity();
                    } else {
                        this.notice = 'Please check the highlighted step. A field has an invalid value.';
                    }
                });

                return;
            }

            this.submitting = true;
        },

        addBusiness() {
            const business = blankBusiness();
            business.show_more = false;
            this.businesses.push(business);
        },

        removeBusiness(index) {
            this.businesses.splice(index, 1);

            if (!this.businesses.length) {
                this.addBusiness();
            }
        }
    };
}
</script>