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

    $hasBusinessData = collect($businessRows)->contains(
        fn ($row) => filled($row['business_name'] ?? null)
    );

    $hasBusiness = old('has_business') !== null
        ? old('has_business') == '1'
        : ($hasBusinessData || in_array(
            $field('employment_status'),
            ['self_employed', 'business_owner'],
            true
        ));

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

    $genderOptions = [
        ['value' => '', 'label' => 'Select gender'],
        ['value' => 'male', 'label' => 'Male'],
        ['value' => 'female', 'label' => 'Female'],
        ['value' => 'other', 'label' => 'Other'],
    ];

    $maritalOptions = [
        ['value' => '', 'label' => 'Select status'],
        ['value' => 'single', 'label' => 'Single'],
        ['value' => 'married', 'label' => 'Married'],
        ['value' => 'divorced', 'label' => 'Divorced'],
        ['value' => 'widowed', 'label' => 'Widowed'],
        ['value' => 'separated', 'label' => 'Separated'],
    ];

    $idOptions = [
        ['value' => 'national_id', 'label' => 'National ID'],
        ['value' => 'alien_id', 'label' => 'Alien ID'],
        ['value' => 'passport', 'label' => 'Passport'],
    ];

    $employmentOptions = [
        ['value' => '', 'label' => 'Select status'],
        ['value' => 'employed', 'label' => 'Employed'],
        ['value' => 'self_employed', 'label' => 'Self employed'],
        ['value' => 'business_owner', 'label' => 'Business owner'],
        ['value' => 'casual', 'label' => 'Casual worker'],
        ['value' => 'farmer', 'label' => 'Farmer'],
        ['value' => 'unemployed', 'label' => 'Unemployed'],
        ['value' => 'retired', 'label' => 'Retired'],
    ];

    $branchOptions = [['value' => '', 'label' => 'Select branch']];

    foreach ($branches as $branch) {
        $branchOptions[] = [
            'value' => (string) $branch->id,
            'label' => $branch->name . ($branch->area ? ' — ' . $branch->area->name : ''),
        ];
    }

    $officerOptions = [['value' => '', 'label' => 'Unassigned']];

    foreach ($loanOfficers as $officer) {
        $officerOptions[] = [
            'value' => (string) $officer->id,
            'label' => $officer->name,
        ];
    }
@endphp

<style>
    [x-cloak] { display: none !important; }

    .wiz-label {
        display: block;
        margin-bottom: 6px;
        color: var(--text, #172033);
        font-size: 12px;
        font-weight: 700;
    }

    .wiz-req { color: #dc2626; }

    .wiz-hint {
        margin-top: 6px;
        color: var(--muted, #64748b);
        font-size: 11px;
        line-height: 1.5;
    }

    .wiz-subtitle {
        padding-bottom: 9px;
        border-bottom: 1px solid var(--line, #dbe2ea);
        color: var(--text, #172033);
        font-size: 13px;
        font-weight: 800;
    }

    .wiz-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #1e3a8a;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: color .15s ease;
    }

    .wiz-link:hover { color: #172f70; text-decoration: underline; }

    .wiz-dot {
        display: inline-flex;
        flex: 0 0 28px;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        border: 1px solid #cbd5e1;
        border-radius: 50%;
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
        font-weight: 800;
        transition: all .15s ease;
    }

    .wiz-dot.is-done,
    .wiz-dot.is-active {
        border-color: #1e3a8a;
        background: #1e3a8a;
        color: #fff;
        box-shadow: none;
    }

    .wiz-line { height: 1px; background: #dbe2ea; }
    .wiz-line.is-done { background: #1e3a8a; }

    .wiz-step-title {
        color: #64748b;
        font-size: 11px;
        font-weight: 600;
    }

    .wiz-step-title.is-active {
        color: #1e3a8a;
        font-weight: 800;
    }

    .wiz-error-dot {
        width: 7px;
        height: 7px;
        flex: 0 0 7px;
        border-radius: 50%;
        background: #dc2626;
    }

    .app-input {
        display: block;
        width: 100%;
        min-height: 38px;
        padding: 8px 11px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        background-color: #fff;
        color: #172033;
        font-size: 12px;
        font-weight: 500;
        line-height: 1.4;
        box-shadow: none;
        transition: border-color .15s ease, background-color .15s ease;
    }

    .app-input::placeholder { color: #94a3b8; opacity: 1; }
    .app-input:hover { border-color: #94a3b8; }

    .app-input:focus,
    .app-input:focus-visible {
        border-color: #1e3a8a !important;
        outline: none !important;
        box-shadow: none !important;
    }

    .app-input:disabled {
        cursor: not-allowed;
        background: #f1f5f9;
        color: #94a3b8;
    }

    textarea.app-input { min-height: 76px; resize: vertical; }

    /* CUSTOM DROPDOWNS */

    .wiz-select {
        position: relative;
        width: 100%;
        min-width: 0;
    }

    .wiz-select-trigger {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        width: 100%;
        min-height: 40px;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        background: #fff;
        color: #172033;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.4;
        text-align: left;
        cursor: pointer;
        transition: border-color .15s ease, background .15s ease;
    }

    .wiz-select-trigger:hover {
        border-color: #1e3a8a;
        background: #f8faff;
    }

    .wiz-select-trigger:focus-visible {
        border-color: #1e3a8a;
        outline: none;
    }

    .wiz-select-trigger.is-open {
        border-color: #1e3a8a;
        background: #fff;
    }

    .wiz-select-value {
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .wiz-select-placeholder { color: #94a3b8; }

    .wiz-select-chevron {
        flex: 0 0 15px;
        width: 15px;
        height: 15px;
        color: #1e3a8a;
        transition: transform .15s ease;
    }

    .wiz-select-trigger.is-open .wiz-select-chevron { transform: rotate(180deg); }

    .wiz-select-menu {
        position: absolute;
        top: calc(100% + 5px);
        left: 0;
        right: 0;
        z-index: 80;
        max-height: 260px;
        overflow-y: auto;
        padding: 4px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        background: #fff;
        box-shadow: none;
    }

    .wiz-select-option {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        width: 100%;
        min-height: 34px;
        padding: 8px 10px;
        border: 0;
        border-radius: 5px;
        background: transparent;
        color: #334155;
        font-size: 11px;
        font-weight: 500;
        text-align: left;
        cursor: pointer;
    }

    .wiz-select-option:hover,
    .wiz-select-option.is-highlighted {
        background: #eff4ff;
        color: #1e3a8a;
    }

    .wiz-select-option.is-selected {
        background: #e8efff;
        color: #1e3a8a;
        font-weight: 700;
    }

    .wiz-select-check {
        flex: 0 0 14px;
        width: 14px;
        height: 14px;
        color: #1e3a8a;
    }

    .app-card {
        border: 1px solid #dbe2ea;
        border-radius: 9px;
        background: #fff;
        box-shadow: none;
    }

    [data-step] { min-width: 0; }
    [data-step] > div { min-width: 0; }
    [data-step="4"] .rounded-lg { border-radius: 8px; }

    [data-step="4"] button {
        transition: background-color .15s ease, color .15s ease, border-color .15s ease, transform .1s ease;
    }

    [data-step="4"] button:focus-visible {
        outline: 2px solid #1e3a8a;
        outline-offset: 2px;
    }

    .customer-wizard-navigation {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        width: 100%;
    }

    .customer-wizard-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        margin-left: auto;
    }

    .customer-wizard-navigation .app-btn {
        display: inline-flex;
        min-height: 38px;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 15px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        background: #fff;
        color: #334155;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        box-shadow: none;
        transition: background .15s ease, color .15s ease, border-color .15s ease, transform .1s ease;
    }

    .customer-wizard-navigation .app-btn:hover {
        border-color: #94a3b8;
        background: #f8fafc;
    }

    .customer-wizard-navigation .app-btn:active { transform: translateY(1px); }

    .customer-wizard-navigation .app-btn:focus-visible {
        outline: 2px solid #1e3a8a;
        outline-offset: 2px;
    }

    .customer-wizard-navigation .app-btn-primary {
        border-color: #1e3a8a;
        background: #1e3a8a;
        color: #fff;
    }

    .customer-wizard-navigation .app-btn-primary:hover {
        border-color: #172f70;
        background: #172f70;
        color: #fff;
    }

    .customer-wizard-navigation .app-btn-primary:disabled {
        cursor: not-allowed;
        opacity: .65;
    }

    .customer-wizard-navigation .customer-wizard-cancel:hover {
        border-color: #dc2626;
        background: #fef2f2;
        color: #b91c1c;
    }

    .customer-wizard-navigation .customer-wizard-cancel:active {
        border-color: #b91c1c;
        background: #fee2e2;
        color: #991b1b;
        transform: translateY(1px);
    }

    .customer-wizard-navigation .customer-wizard-cancel:focus-visible {
        outline-color: #dc2626;
    }

    .wiz-spinner {
        display: inline-block;
        width: 15px;
        height: 15px;
        flex: 0 0 15px;
        border: 2px solid currentColor;
        border-right-color: transparent;
        border-radius: 50%;
        animation: wiz-spin .65s linear infinite;
    }

    .wiz-spinner-large {
        width: 30px;
        height: 30px;
        flex: 0 0 30px;
        border-width: 3px;
        border-color: #1e3a8a;
        border-right-color: transparent;
    }

    @keyframes wiz-spin { to { transform: rotate(360deg); } }

    .customer-submit-content {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .customer-saving-overlay {
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(15, 23, 42, .48);
        backdrop-filter: blur(2px);
        -webkit-backdrop-filter: blur(2px);
    }

    .customer-saving-card {
        display: flex;
        align-items: center;
        gap: 16px;
        width: 100%;
        max-width: 340px;
        padding: 22px 24px;
        border: 1px solid #dbe2ea;
        border-radius: 10px;
        background: #fff;
        color: #172033;
        box-shadow: none;
    }

    .customer-saving-title {
        font-size: 14px;
        font-weight: 800;
        color: #172033;
    }

    .customer-saving-text {
        margin-top: 3px;
        font-size: 12px;
        color: #64748b;
    }

    /* DARK MODE */

    :root.dark .wiz-label, .dark .wiz-label { color: #e2e8f0; }

    :root.dark .wiz-subtitle, .dark .wiz-subtitle {
        border-color: #334155;
        color: #e2e8f0;
    }

    :root.dark .wiz-hint, .dark .wiz-hint { color: #94a3b8; }
    :root.dark .wiz-link, .dark .wiz-link { color: #a9c5ff; }

    :root.dark .wiz-dot, .dark .wiz-dot {
        border-color: #475569;
        background: #172033;
        color: #cbd5e1;
    }

    :root.dark .wiz-dot.is-done,
    :root.dark .wiz-dot.is-active,
    .dark .wiz-dot.is-done,
    .dark .wiz-dot.is-active {
        border-color: #8eaff0;
        background: #8eaff0;
        color: #101827;
        box-shadow: none;
    }

    :root.dark .wiz-line, .dark .wiz-line { background: #334155; }
    :root.dark .wiz-line.is-done, .dark .wiz-line.is-done { background: #8eaff0; }

    :root.dark .wiz-step-title.is-active,
    .dark .wiz-step-title.is-active { color: #e2e8f0; }

    :root.dark .app-input, .dark .app-input {
        border-color: #475569;
        background-color: #111c2e;
        color: #e2e8f0;
    }

    :root.dark .app-input::placeholder, .dark .app-input::placeholder { color: #64748b; }

    :root.dark .app-input:hover, .dark .app-input:hover { border-color: #64748b; }

    :root.dark .app-input:focus,
    :root.dark .app-input:focus-visible,
    .dark .app-input:focus,
    .dark .app-input:focus-visible {
        border-color: #8eaff0 !important;
        outline: none !important;
        box-shadow: none !important;
    }

    :root.dark .wiz-select-trigger, .dark .wiz-select-trigger {
        border-color: #475569;
        background: #111c2e;
        color: #e2e8f0;
    }

    :root.dark .wiz-select-trigger:hover,
    :root.dark .wiz-select-trigger.is-open,
    .dark .wiz-select-trigger:hover,
    .dark .wiz-select-trigger.is-open {
        border-color: #8eaff0;
        background: #172033;
    }

    :root.dark .wiz-select-chevron, .dark .wiz-select-chevron { color: #8eaff0; }
    :root.dark .wiz-select-placeholder, .dark .wiz-select-placeholder { color: #64748b; }

    :root.dark .wiz-select-menu, .dark .wiz-select-menu {
        border-color: #475569;
        background: #172033;
    }

    :root.dark .wiz-select-option, .dark .wiz-select-option { color: #cbd5e1; }

    :root.dark .wiz-select-option:hover,
    :root.dark .wiz-select-option.is-highlighted,
    .dark .wiz-select-option:hover,
    .dark .wiz-select-option.is-highlighted {
        background: #263a5b;
        color: #a9c5ff;
    }

    :root.dark .wiz-select-option.is-selected,
    .dark .wiz-select-option.is-selected {
        background: #263a5b;
        color: #a9c5ff;
        font-weight: 700;
    }

    :root.dark .wiz-select-check, .dark .wiz-select-check { color: #a9c5ff; }

    :root.dark .app-card, .dark .app-card {
        border-color: #334155;
        background: #172033;
    }

    :root.dark .customer-wizard-navigation .app-btn,
    .dark .customer-wizard-navigation .app-btn {
        border-color: #475569;
        background: #172033;
        color: #e2e8f0;
    }

    :root.dark .customer-wizard-navigation .app-btn:hover,
    .dark .customer-wizard-navigation .app-btn:hover {
        border-color: #64748b;
        background: #263449;
    }

    :root.dark .customer-wizard-navigation .app-btn-primary,
    .dark .customer-wizard-navigation .app-btn-primary {
        border-color: #8eaff0;
        background: #8eaff0;
        color: #101827;
    }

    :root.dark .customer-wizard-navigation .app-btn-primary:hover,
    .dark .customer-wizard-navigation .app-btn-primary:hover {
        border-color: #a9c5ff;
        background: #a9c5ff;
        color: #101827;
    }

    :root.dark .customer-wizard-navigation .customer-wizard-cancel:hover,
    .dark .customer-wizard-navigation .customer-wizard-cancel:hover {
        border-color: #f87171;
        background: #451a1a;
        color: #fecaca;
    }

    :root.dark .customer-wizard-navigation .customer-wizard-cancel:active,
    .dark .customer-wizard-navigation .customer-wizard-cancel:active {
        border-color: #ef4444;
        background: #7f1d1d;
        color: #fff;
    }

    :root.dark .customer-saving-card, .dark .customer-saving-card {
        border-color: #334155;
        background: #172033;
        color: #e2e8f0;
    }

    :root.dark .customer-saving-title, .dark .customer-saving-title { color: #e2e8f0; }
    :root.dark .customer-saving-text, .dark .customer-saving-text { color: #94a3b8; }

    :root.dark .wiz-spinner-large, .dark .wiz-spinner-large {
        border-color: #8eaff0;
        border-right-color: transparent;
    }

    @media (max-width: 640px) {
        .customer-wizard-navigation {
            flex-direction: row;
            flex-wrap: nowrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .customer-wizard-actions {
            flex: 1 1 auto;
            min-width: 0;
            justify-content: flex-end;
            gap: 6px;
        }

        .customer-wizard-navigation .app-btn {
            min-width: 0;
            min-height: 36px;
            padding: 8px 11px;
            font-size: 11px;
        }

        .customer-wizard-navigation > .customer-wizard-cancel { flex: 0 0 auto; }
        .customer-wizard-actions > button { flex: 0 1 auto; }
    }

    @media (max-width: 380px) {
        .customer-wizard-navigation { gap: 5px; }
        .customer-wizard-actions { gap: 5px; }

        .customer-wizard-navigation .app-btn {
            padding: 7px 8px;
            font-size: 10px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .wiz-spinner { animation-duration: 1.5s; }
        .app-input, .customer-wizard-navigation .app-btn { transition: none; }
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

    {{-- PROGRESS --}}
    <nav x-ref="stepper" class="app-card scroll-mt-20 p-4 sm:p-5" aria-label="Registration progress">
        <ol class="hidden items-start md:flex">
            <template x-for="(title, i) in steps" :key="i">
                <li class="flex flex-1 items-start last:flex-none">
                    <button type="button"
                            @click="jumpTo(i + 1)"
                            :disabled="i + 1 > maxStep"
                            :class="i + 1 > maxStep ? 'cursor-not-allowed opacity-70' : ''"
                            :aria-current="step === i + 1 ? 'step' : null"
                            class="flex items-center gap-2.5 text-left">
                        <span class="wiz-dot" :class="{ 'is-active': step === i + 1, 'is-done': isDone(i + 1) }">
                            <svg x-show="isDone(i + 1)" x-cloak class="h-3.5 w-3.5"
                                 viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 6 9 17l-5-5"/>
                            </svg>
                            <span x-show="!isDone(i + 1)" x-text="i + 1"></span>
                        </span>

                        <span class="wiz-step-title" :class="{ 'is-active': step === i + 1 }" x-text="title"></span>

                        <span x-show="errorSteps.includes(i + 1) && step !== i + 1"
                              x-cloak class="wiz-error-dot" title="This step has errors"></span>
                    </button>

                    <div x-show="i < total - 1" class="wiz-line mx-3 mt-3.5 flex-1"
                         :class="{ 'is-done': i + 1 < maxStep }"></div>
                </li>
            </template>
        </ol>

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

    {{-- STEP 1 --}}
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
                    <div x-data="wizardSelect($data, 'gender', @js($genderOptions))" class="wiz-select">
                        <input type="hidden" name="gender" :value="value">
                        <button type="button" class="wiz-select-trigger" :class="{ 'is-open': open }"
                                @click="toggle()" @keydown="keydown($event)" :aria-expanded="open" aria-haspopup="listbox">
                            <span class="wiz-select-value" :class="{ 'wiz-select-placeholder': !selectedLabel }" x-text="selectedLabel || 'Select gender'"></span>
                            <svg class="wiz-select-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                                <path d="m6 9 6 6 6-6"/>
                            </svg>
                        </button>
                        <div x-show="open" x-cloak x-transition.origin.top class="wiz-select-menu" role="listbox">
                            <template x-for="(option, i) in options" :key="option.value">
                                <button type="button" class="wiz-select-option"
                                        :class="{ 'is-selected': value === option.value, 'is-highlighted': highlight === i }"
                                        @mouseenter="highlight = i" @click="choose(option)">
                                    <span x-text="option.label"></span>
                                    <svg x-show="value === option.value" x-cloak class="wiz-select-check"
                                         viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <path d="m5 12 4 4L19 6"/>
                                    </svg>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="wiz-label">Date of birth</label>
                    <input type="date" name="date_of_birth"
                           value="{{ $field('date_of_birth') ? \Illuminate\Support\Carbon::parse($field('date_of_birth'))->format('Y-m-d') : '' }}"
                           class="app-input">
                </div>

                <div>
                    <label class="wiz-label">Marital status</label>
                    <div x-data="wizardSelect($data, 'marital_status', @js($maritalOptions))" class="wiz-select">
                        <input type="hidden" name="marital_status" :value="value">
                        <button type="button" class="wiz-select-trigger" :class="{ 'is-open': open }"
                                @click="toggle()" @keydown="keydown($event)" :aria-expanded="open" aria-haspopup="listbox">
                            <span class="wiz-select-value" :class="{ 'wiz-select-placeholder': !selectedLabel }" x-text="selectedLabel || 'Select status'"></span>
                            <svg class="wiz-select-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                                <path d="m6 9 6 6 6-6"/>
                            </svg>
                        </button>
                        <div x-show="open" x-cloak x-transition.origin.top class="wiz-select-menu" role="listbox">
                            <template x-for="(option, i) in options" :key="option.value">
                                <button type="button" class="wiz-select-option"
                                        :class="{ 'is-selected': value === option.value, 'is-highlighted': highlight === i }"
                                        @mouseenter="highlight = i" @click="choose(option)">
                                    <span x-text="option.label"></span>
                                    <svg x-show="value === option.value" x-cloak class="wiz-select-check"
                                         viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <path d="m5 12 4 4L19 6"/>
                                    </svg>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-4">
            <h3 class="wiz-subtitle">Identification</h3>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div>
                    <label class="wiz-label">Identification type</label>
                    <div x-data="wizardSelect($data, 'idType', @js($idOptions))" class="wiz-select">
                        <input type="hidden" name="national_id_type" :value="value">
                        <button type="button" class="wiz-select-trigger" :class="{ 'is-open': open }"
                                @click="toggle()" @keydown="keydown($event)" :aria-expanded="open" aria-haspopup="listbox">
                            <span class="wiz-select-value" x-text="selectedLabel"></span>
                            <svg class="wiz-select-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                                <path d="m6 9 6 6 6-6"/>
                            </svg>
                        </button>
                        <div x-show="open" x-cloak x-transition.origin.top class="wiz-select-menu" role="listbox">
                            <template x-for="(option, i) in options" :key="option.value">
                                <button type="button" class="wiz-select-option"
                                        :class="{ 'is-selected': value === option.value, 'is-highlighted': highlight === i }"
                                        @mouseenter="highlight = i" @click="choose(option)">
                                    <span x-text="option.label"></span>
                                    <svg x-show="value === option.value" x-cloak class="wiz-select-check"
                                         viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <path d="m5 12 4 4L19 6"/>
                                    </svg>
                                </button>
                            </template>
                        </div>
                    </div>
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

    {{-- STEP 2 --}}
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

    {{-- STEP 3 --}}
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
                    <div x-data="wizardSelect($data, 'employment', @js($employmentOptions))" class="wiz-select">
                        <input type="hidden" name="employment_status" :value="value">
                        <button type="button" class="wiz-select-trigger" :class="{ 'is-open': open }"
                                @click="toggle()" @keydown="keydown($event)" :aria-expanded="open" aria-haspopup="listbox">
                            <span class="wiz-select-value" :class="{ 'wiz-select-placeholder': !selectedLabel }" x-text="selectedLabel || 'Select status'"></span>
                            <svg class="wiz-select-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                                <path d="m6 9 6 6 6-6"/>
                            </svg>
                        </button>
                        <div x-show="open" x-cloak x-transition.origin.top class="wiz-select-menu" role="listbox">
                            <template x-for="(option, i) in options" :key="option.value">
                                <button type="button" class="wiz-select-option"
                                        :class="{ 'is-selected': value === option.value, 'is-highlighted': highlight === i }"
                                        @mouseenter="highlight = i" @click="choose(option)">
                                    <span x-text="option.label"></span>
                                    <svg x-show="value === option.value" x-cloak class="wiz-select-check"
                                         viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <path d="m5 12 4 4L19 6"/>
                                    </svg>
                                </button>
                            </template>
                        </div>
                    </div>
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

            <p x-show="employment === ''" class="wiz-hint">Select an employment status to see the relevant fields.</p>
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

    {{-- STEP 4 --}}
    <section data-step="4" x-show="step === 4" x-cloak class="app-card space-y-6 p-5 sm:p-6">
        <div>
            <h2 class="text-base font-semibold app-text">Business</h2>
            <p class="mt-1 text-sm app-muted">Businesses owned or operated by this customer.</p>
        </div>

        <div class="flex items-center justify-between gap-4 rounded-lg p-4" style="border: 1px solid var(--line); background: var(--table-head)">
            <div>
                <p class="text-sm font-medium app-text">This customer operates a business</p>
                <p class="mt-0.5 text-xs app-muted">Turn this on to record business details. Leave it off for salaried or non-business customers.</p>
            </div>

            <button type="button" role="switch" :aria-checked="hasBusiness" aria-label="Customer operates a business"
                    @click="hasBusiness = !hasBusiness; businessTouched = true"
                    class="relative inline-flex h-6 w-11 shrink-0 items-center rounded-full transition-colors"
                    :style="hasBusiness ? 'background: var(--blue)' : 'background: var(--track)'">
                <span class="inline-block h-5 w-5 transform rounded-full bg-white shadow transition-transform"
                      :class="hasBusiness ? 'translate-x-[22px]' : 'translate-x-0.5'"></span>
            </button>
        </div>

        <p x-show="!hasBusiness" class="text-sm app-muted">No business details will be recorded. You can continue to the next step.</p>

        <template x-if="hasBusiness">
            <div class="space-y-5">
                <template x-for="(business, index) in businesses" :key="business.key">
                    <div class="space-y-5 rounded-lg p-4 sm:p-5" style="border: 1px solid var(--line); background: var(--table-head)">
                        <div class="flex items-center justify-between">
                            <h3 class="text-sm font-semibold app-text">Business <span x-text="index + 1"></span></h3>
                            <button type="button" x-show="businesses.length > 1" @click="removeBusiness(index)"
                                    class="text-sm font-medium" style="color: var(--bad)">Remove</button>
                        </div>

                        @foreach($bizGroups as $group)
                            @if(!empty($group['collapsible']))
                                <button type="button" class="wiz-link" @click="business.show_more = !business.show_more">
                                    <span x-text="business.show_more ? 'Hide additional details' : 'Add registration, permit and description details'"></span>
                                </button>
                            @endif

                            <div class="space-y-3" @if(!empty($group['collapsible'])) x-show="business.show_more" x-cloak @endif>
                                <h4 class="text-xs font-semibold app-muted">{{ $group['title'] }}</h4>

                                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                                    @foreach($group['fields'] as $name => $f)
                                        @php($type = $f['type'] ?? 'text')

                                        <div class="{{ $f['span'] ?? '' }}" @if(!empty($f['show'])) x-show="{{ $f['show'] }}" x-cloak @endif>
                                            <label class="wiz-label">{{ $f['label'] }}</label>

                                            @if($type === 'select')
                                                <div x-data="wizardSelect(business, '{{ $name }}', @js(collect($f['options'])->map(fn($label, $value) => ['value' => $value, 'label' => $label])->values()->all()))"
                                                     class="wiz-select">
                                                    <input type="hidden" :name="`businesses[${index}][{{ $name }}]`" :value="value">
                                                    <button type="button" class="wiz-select-trigger" :class="{ 'is-open': open }"
                                                            @click="toggle()" @keydown="keydown($event)" :aria-expanded="open" aria-haspopup="listbox">
                                                        <span class="wiz-select-value" :class="{ 'wiz-select-placeholder': !selectedLabel }"
                                                              x-text="selectedLabel || '{{ $f['placeholder'] ?? 'Select' }}'"></span>
                                                        <svg class="wiz-select-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                                                            <path d="m6 9 6 6 6-6"/>
                                                        </svg>
                                                    </button>
                                                    <div x-show="open" x-cloak x-transition.origin.top class="wiz-select-menu" role="listbox">
                                                        <template x-for="(option, i) in options" :key="option.value">
                                                            <button type="button" class="wiz-select-option"
                                                                    :class="{ 'is-selected': value === option.value, 'is-highlighted': highlight === i }"
                                                                    @mouseenter="highlight = i" @click="choose(option)">
                                                                <span x-text="option.label"></span>
                                                                <svg x-show="value === option.value" x-cloak class="wiz-select-check"
                                                                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                                                    <path d="m5 12 4 4L19 6"/>
                                                                </svg>
                                                            </button>
                                                        </template>
                                                    </div>
                                                </div>
                                            @elseif($type === 'textarea')
                                                <textarea rows="2" :name="`businesses[${index}][{{ $name }}]`"
                                                          x-model="business.{{ $name }}" class="app-input"></textarea>
                                            @else
                                                <input type="{{ $type }}" {!! $f['attrs'] ?? '' !!}
                                                       :name="`businesses[${index}][{{ $name }}]`"
                                                       x-model="business.{{ $name }}" class="app-input"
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
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                    Add another business
                </button>
            </div>
        </template>
    </section>

    {{-- STEP 5 --}}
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

    {{-- STEP 6 --}}
    <section data-step="6" x-show="step === 6" x-cloak class="app-card space-y-6 p-5 sm:p-6">
        <div>
            <h2 class="text-base font-semibold app-text">{{ $canAssign ? 'Eligibility and assignment' : 'Loan eligibility' }}</h2>
            <p class="mt-1 text-sm app-muted">{{ $canAssign ? 'Set the borrowing limit and choose the branch and loan officer.' : 'Set the maximum amount this customer may qualify to borrow.' }}</p>
        </div>

        <div class="space-y-4">
            <h3 class="wiz-subtitle">Loan eligibility</h3>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label class="wiz-label">Maximum loan limit (KES) <span class="wiz-req">*</span></label>
                    <input type="number" name="loan_limit" min="0" step="0.01" required
                           value="{{ $field('loan_limit', 0) }}" class="app-input" placeholder="Enter maximum loan limit">
                    <p class="wiz-hint">This is the customer's eligibility ceiling. It is not a loan disbursement or approval.</p>
                </div>
            </div>
        </div>

        @if($canAssign)
            <div class="space-y-4">
                <h3 class="wiz-subtitle">Assignment</h3>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="wiz-label">Branch <span class="wiz-req">*</span></label>
                        <div x-data="wizardSelect($data, 'branch_id', @js($branchOptions))" class="wiz-select">
                            <input type="hidden" name="branch_id" :value="value">
                            <button type="button" class="wiz-select-trigger" :class="{ 'is-open': open }"
                                    @click="toggle()" @keydown="keydown($event)" :aria-expanded="open" aria-haspopup="listbox">
                                <span class="wiz-select-value" :class="{ 'wiz-select-placeholder': !selectedLabel }" x-text="selectedLabel || 'Select branch'"></span>
                                <svg class="wiz-select-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                                    <path d="m6 9 6 6 6-6"/>
                                </svg>
                            </button>
                            <div x-show="open" x-cloak x-transition.origin.top class="wiz-select-menu" role="listbox">
                                <template x-for="(option, i) in options" :key="option.value">
                                    <button type="button" class="wiz-select-option"
                                            :class="{ 'is-selected': value === option.value, 'is-highlighted': highlight === i }"
                                            @mouseenter="highlight = i" @click="choose(option)">
                                        <span x-text="option.label"></span>
                                        <svg x-show="value === option.value" x-cloak class="wiz-select-check"
                                             viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                            <path d="m5 12 4 4L19 6"/>
                                        </svg>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="wiz-label">Loan officer</label>
                        <div x-data="wizardSelect($data, 'loan_officer_id', @js($officerOptions))" class="wiz-select">
                            <input type="hidden" name="loan_officer_id" :value="value">
                            <button type="button" class="wiz-select-trigger" :class="{ 'is-open': open }"
                                    @click="toggle()" @keydown="keydown($event)" :aria-expanded="open" aria-haspopup="listbox">
                                <span class="wiz-select-value" :class="{ 'wiz-select-placeholder': !selectedLabel }" x-text="selectedLabel || 'Unassigned'"></span>
                                <svg class="wiz-select-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                                    <path d="m6 9 6 6 6-6"/>
                                </svg>
                            </button>
                            <div x-show="open" x-cloak x-transition.origin.top class="wiz-select-menu" role="listbox">
                                <template x-for="(option, i) in options" :key="option.value">
                                    <button type="button" class="wiz-select-option"
                                            :class="{ 'is-selected': value === option.value, 'is-highlighted': highlight === i }"
                                            @mouseenter="highlight = i" @click="choose(option)">
                                        <span x-text="option.label"></span>
                                        <svg x-show="value === option.value" x-cloak class="wiz-select-check"
                                             viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                            <path d="m5 12 4 4L19 6"/>
                                        </svg>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </section>

    {{-- NAVIGATION --}}
    <div class="space-y-3">
        <p x-show="notice" x-cloak x-text="notice" class="alert alert-error" role="alert"></p>

        <div class="customer-wizard-navigation">
            <a href="{{ route('customers.index') }}" class="app-btn customer-wizard-cancel"
               :class="submitting ? 'pointer-events-none opacity-50' : ''">Cancel</a>

            <div class="customer-wizard-actions">
                <button type="button" class="app-btn customer-wizard-back" x-show="step > 1" x-cloak
                        :disabled="submitting" @click="prev()">Back</button>

                <button type="button" class="app-btn app-btn-primary customer-wizard-continue"
                        x-show="step < total" :disabled="submitting" @click="next()">Continue</button>

                <button type="submit" class="app-btn app-btn-primary customer-wizard-submit"
                        x-show="step === total" x-cloak :disabled="submitting">
                    <span class="customer-submit-content">
                        <span x-show="!submitting">{{ $editing ? 'Save customer changes' : 'Register customer' }}</span>
                        <span x-show="submitting" x-cloak>{{ $editing ? 'Saving customer...' : 'Registering customer...' }}</span>
                        <span x-show="submitting" x-cloak class="wiz-spinner" aria-hidden="true"></span>
                        <svg x-show="!submitting" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </span>
                </button>
            </div>
        </div>
    </div>

    {{-- SAVING OVERLAY --}}
    <div x-show="submitting" x-cloak class="customer-saving-overlay" role="status" aria-live="polite" aria-atomic="true">
        <div class="customer-saving-card">
            <span class="wiz-spinner wiz-spinner-large" aria-hidden="true"></span>
            <div>
                <p class="customer-saving-title">{{ $editing ? 'Saving customer details' : 'Registering customer' }}</p>
                <p class="customer-saving-text">Please wait while the information is being saved...</p>
            </div>
        </div>
    </div>
</form>

<script>
function wizardSelect(model, field, options) {
    return {
        model,
        field,
        options,
        open: false,
        highlight: 0,

        get value() {
            return String(this.model[this.field] ?? '');
        },

        set value(newValue) {
            this.model[this.field] = newValue;
        },

        get selectedLabel() {
            const selected = this.options.find(option => String(option.value) === this.value);
            return selected ? selected.label : '';
        },

        toggle() {
            this.open = !this.open;

            if (this.open) {
                const selectedIndex = this.options.findIndex(option => String(option.value) === this.value);
                this.highlight = selectedIndex >= 0 ? selectedIndex : 0;
            }
        },

        choose(option) {
            this.value = String(option.value);
            this.open = false;
        },

        keydown(event) {
            if (event.key === 'Escape') {
                this.open = false;
                event.preventDefault();
                return;
            }

            if (event.key === 'ArrowDown') {
                event.preventDefault();

                if (!this.open) {
                    this.open = true;
                    return;
                }

                this.highlight = Math.min(this.highlight + 1, this.options.length - 1);
            }

            if (event.key === 'ArrowUp') {
                event.preventDefault();

                if (!this.open) {
                    this.open = true;
                    return;
                }

                this.highlight = Math.max(this.highlight - 1, 0);
            }

            if (event.key === 'Enter' || event.key === ' ') {
                if (this.open) {
                    event.preventDefault();
                    this.choose(this.options[this.highlight]);
                }
            }
        },

        init() {
            this.$watch('open', value => {
                if (value) {
                    this.$nextTick(() => {
                        const menu = this.$el.querySelector('.wiz-select-menu');
                        if (menu) {
                            menu.scrollTop = 0;
                        }
                    });
                }
            });
        }
    };
}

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

    const moreFields = [
        'business_email', 'registration_number', 'business_permit_number',
        'permit_expiry_date', 'nature_of_business', 'products_services', 'business_description'
    ];

    const blankBusiness = () => {
        const business = {
            key: Date.now() + '-' + Math.random().toString(36).slice(2),
            show_more: false
        };

        businessFields.forEach(name => business[name] = '');
        return business;
    };

    const normaliseBusiness = item => {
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
        steps: config.steps,
        total: config.steps.length,
        step: config.startStep,

        maxStep: (config.editing || config.hasErrors)
            ? config.steps.length + 1
            : config.startStep,

        errorSteps: config.errorSteps,
        notice: '',
        submitting: false,

        idType: config.idType,
        employment: config.employment,
        gender: @json($field('gender')),
        marital_status: @json($field('marital_status')),
        branch_id: @json((string) old('branch_id', $customer->branch_id ?? '')),
        loan_officer_id: @json((string) old('loan_officer_id', $customer->loan_officer_id ?? '')),

        hasBusiness: config.hasBusiness,
        businessTouched: false,
        showMoreAddress: config.showMoreAddress,
        showKinMore: config.showKinMore,
        businesses: config.businesses.map(normaliseBusiness),

        init() {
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

        validateStep(number) {
            const container = this.$root.querySelector(`[data-step="${number}"]`);

            if (!container) return true;

            const fields = container.querySelectorAll('input, select, textarea');

            for (const el of fields) {
                if (el.type === 'hidden' || el.disabled || el.offsetParent === null) continue;

                if (!el.checkValidity()) {
                    el.reportValidity();
                    return false;
                }
            }

            return true;
        },

        go(number) {
            if (number < 1 || number > this.total) return;

            this.notice = '';
            this.step = number;

            this.$nextTick(() => {
                if (this.$refs.stepper) {
                    this.$refs.stepper.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        },

        next() {
            if (!this.validateStep(this.step)) return;

            this.maxStep = Math.max(this.maxStep, this.step + 1);
            this.go(this.step + 1);
        },

        prev() {
            this.go(this.step - 1);
        },

        jumpTo(number) {
            if (number === this.step || number > this.maxStep) return;
            if (number > this.step && !this.validateStep(this.step)) return;
            this.go(number);
        },

        submitForm(event) {
            if (this.submitting) {
                event.preventDefault();
                return;
            }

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
            this.businesses.push(blankBusiness());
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