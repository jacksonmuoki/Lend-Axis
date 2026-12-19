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
        1 => [
            'first_name', 'middle_name', 'last_name', 'gender',
            'date_of_birth', 'marital_status', 'national_id',
            'national_id_type', 'passport_number', 'kra_pin',
        ],
        2 => [
            'phone', 'alternative_phone', 'email', 'county',
            'sub_county', 'ward', 'village', 'estate',
            'postal_address', 'physical_address',
        ],
        3 => [
            'employment_status', 'occupation', 'employer_name',
            'monthly_income', 'monthly_expenses', 'work_address',
        ],
        4 => ['has_business'],
        5 => [
            'next_of_kin_name', 'next_of_kin_relationship',
            'next_of_kin_phone', 'next_of_kin_id_number',
            'next_of_kin_address',
        ],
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

    $hasBusinessData = collect($businessRows)
        ->contains(fn ($row) => filled($row['business_name'] ?? null));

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
        'showMoreAddress' => filled($field('village'))
            || filled($field('estate'))
            || filled($field('postal_address')),
        'showKinMore' => filled($field('next_of_kin_id_number'))
            || filled($field('next_of_kin_address')),
        'businesses' => $businessRows,
    ];

    $bizGroups = [
        [
            'title' => 'Business profile',
            'fields' => [
                'business_name' => [
                    'label' => 'Business name',
                    'placeholder' => 'Business name',
                ],
                'business_type' => [
                    'label' => 'Business type',
                    'type' => 'select',
                    'placeholder' => 'Select type',
                    'options' => [
                        'retail' => 'Retail',
                        'wholesale' => 'Wholesale',
                        'service' => 'Service',
                        'manufacturing' => 'Manufacturing',
                        'agriculture' => 'Agriculture',
                        'other' => 'Other',
                    ],
                ],
                'business_category' => [
                    'label' => 'Business category',
                    'placeholder' => 'e.g. Retail shop',
                ],
                'established_date' => [
                    'label' => 'Date established',
                    'type' => 'date',
                ],
                'ownership_type' => [
                    'label' => 'Ownership type',
                    'type' => 'select',
                    'placeholder' => 'Select ownership',
                    'options' => [
                        'sole_proprietorship' => 'Sole proprietorship',
                        'partnership' => 'Partnership',
                        'limited_company' => 'Limited company',
                        'family_business' => 'Family business',
                        'other' => 'Other',
                    ],
                ],
                'owner_position' => [
                    'label' => "Owner's position",
                    'placeholder' => 'e.g. Owner, Director',
                    'show' => 'hasOwners(business)',
                ],
                'number_of_owners' => [
                    'label' => 'Number of owners',
                    'type' => 'number',
                    'attrs' => 'min="1"',
                    'show' => 'hasOwners(business)',
                ],
            ],
        ],
        [
            'title' => 'Trading and staff',
            'fields' => [
                'business_phone' => ['label' => 'Business phone'],
                'monthly_sales' => [
                    'label' => 'Monthly sales (KES)',
                    'type' => 'number',
                    'attrs' => 'min="0" step="0.01"',
                ],
                'monthly_expenses' => [
                    'label' => 'Monthly expenses (KES)',
                    'type' => 'number',
                    'attrs' => 'min="0" step="0.01"',
                ],
                'number_of_employees' => [
                    'label' => 'Number of employees',
                    'type' => 'number',
                    'attrs' => 'min="0"',
                ],
                'permanent_employees' => [
                    'label' => 'Permanent employees',
                    'type' => 'number',
                    'attrs' => 'min="0"',
                    'show' => 'Number(business.number_of_employees) > 0',
                ],
                'casual_employees' => [
                    'label' => 'Casual employees',
                    'type' => 'number',
                    'attrs' => 'min="0"',
                    'show' => 'Number(business.number_of_employees) > 0',
                ],
            ],
        ],
        [
            'title' => 'Premises',
            'fields' => [
                'premises_type' => [
                    'label' => 'Premises type',
                    'type' => 'select',
                    'placeholder' => 'Select premises',
                    'options' => [
                        'owned' => 'Owned',
                        'rented' => 'Rented',
                        'family' => 'Family premises',
                        'market_stall' => 'Market stall',
                        'mobile' => 'Mobile',
                        'other' => 'Other',
                    ],
                ],
                'monthly_rent' => [
                    'label' => 'Monthly rent (KES)',
                    'type' => 'number',
                    'attrs' => 'min="0" step="0.01"',
                    'show' => "business.premises_type === 'rented'",
                ],
                'landlord_name' => [
                    'label' => 'Landlord name',
                    'show' => "business.premises_type === 'rented'",
                ],
                'landlord_phone' => [
                    'label' => 'Landlord phone',
                    'show' => "business.premises_type === 'rented'",
                ],
            ],
        ],
        [
            'title' => 'Location',
            'fields' => [
                'county' => ['label' => 'County'],
                'sub_county' => ['label' => 'Sub-county'],
                'ward' => ['label' => 'Ward'],
                'village' => ['label' => 'Village / estate'],
                'physical_address' => [
                    'label' => 'Physical business address',
                    'span' => 'md:col-span-2',
                ],
            ],
        ],
        [
            'title' => 'Additional details',
            'collapsible' => true,
            'fields' => [
                'business_email' => [
                    'label' => 'Business email',
                    'type' => 'email',
                ],
                'registration_number' => [
                    'label' => 'Registration number',
                ],
                'business_permit_number' => [
                    'label' => 'Business permit number',
                ],
                'permit_expiry_date' => [
                    'label' => 'Permit expiry date',
                    'type' => 'date',
                ],
                'nature_of_business' => [
                    'label' => 'Nature of business',
                    'type' => 'textarea',
                    'span' => 'md:col-span-3',
                ],
                'products_services' => [
                    'label' => 'Products and services',
                    'type' => 'textarea',
                    'span' => 'md:col-span-3',
                ],
                'business_description' => [
                    'label' => 'Business description',
                    'type' => 'textarea',
                    'span' => 'md:col-span-3',
                ],
            ],
        ],
    ];
@endphp

<style>
    [x-cloak] {
        display: none !important;
    }

    .wiz-label {
        display: block;
        margin-bottom: 6px;
        color: var(--text, #172033);
        font-size: 12px;
        font-weight: 700;
    }

    .wiz-req {
        color: #dc2626;
    }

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

    .wiz-link:hover {
        color: #172f70;
        text-decoration: underline;
    }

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

    .wiz-dot.is-active {
        box-shadow: 0 0 0 3px rgba(30, 58, 138, .12);
    }

    .wiz-line {
        height: 1px;
        background: #dbe2ea;
    }

    .wiz-line.is-done {
        background: #1e3a8a;
    }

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

    .app-input::placeholder {
        color: #94a3b8;
        opacity: 1;
    }

    .app-input:hover {
        border-color: #94a3b8;
    }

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

    textarea.app-input {
        min-height: 76px;
        resize: vertical;
    }

    /* =====================================================
       CUSTOM NAVY DROPDOWNS
    ====================================================== */

    .wiz-select {
        position: relative;
        width: 100%;
        min-width: 0;
    }

    .wiz-select-native {
        position: absolute !important;
        inset: 0 !important;
        width: 100% !important;
        height: 100% !important;
        min-height: 38px !important;
        opacity: 0 !important;
        pointer-events: none !important;
        z-index: -1 !important;
    }

    .wiz-select-trigger {
        display: flex;
        width: 100%;
        min-height: 38px;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 8px 11px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        background: #fff;
        color: #172033;
        font-size: 12px;
        font-weight: 500;
        text-align: left;
        cursor: pointer;
        transition: border-color .15s ease, background .15s ease;
    }

    .wiz-select-trigger:hover {
        border-color: #94a3b8;
    }

    .wiz-select-trigger:focus,
    .wiz-select-trigger:focus-visible,
    .wiz-select.is-open .wiz-select-trigger {
        border-color: #1e3a8a;
        outline: none;
        box-shadow: none;
    }

    .wiz-select-trigger:disabled {
        cursor: not-allowed;
        background: #f1f5f9;
        color: #94a3b8;
    }

    .wiz-select-value {
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .wiz-select-placeholder {
        color: #94a3b8;
    }

    .wiz-select-chevron {
        display: inline-flex;
        flex: 0 0 auto;
        align-items: center;
        justify-content: center;
        color: #64748b;
        transition: transform .15s ease;
    }

    .wiz-select.is-open .wiz-select-chevron {
        transform: rotate(180deg);
    }

    .wiz-select-menu {
        position: absolute;
        top: calc(100% + 5px);
        left: 0;
        right: 0;
        z-index: 9999;
        max-height: 240px;
        overflow-x: hidden;
        overflow-y: auto;
        padding: 5px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 8px 24px rgba(15, 23, 42, .12);
        scrollbar-width: thin;
    }

    .wiz-select-option {
        display: flex;
        width: 100%;
        min-height: 34px;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 8px 10px;
        border-radius: 5px;
        background: transparent;
        color: #334155;
        font-size: 12px;
        font-weight: 500;
        text-align: left;
        cursor: pointer;
        transition: background .12s ease, color .12s ease;
    }

    .wiz-select-option:hover,
    .wiz-select-option.is-highlighted {
        background: #edf2ff;
        color: #1e3a8a;
    }

    .wiz-select-option.is-selected {
        background: #e8efff;
        color: #1e3a8a;
        font-weight: 700;
    }

    .wiz-select-option-check {
        display: inline-flex;
        flex: 0 0 auto;
        align-items: center;
        justify-content: center;
        color: #1e3a8a;
    }

    .wiz-select-option-empty {
        padding: 10px;
        color: #94a3b8;
        font-size: 12px;
    }

    .app-card {
        border: 1px solid #dbe2ea;
        border-radius: 9px;
        background: #fff;
        box-shadow: none;
    }

    [data-step] {
        min-width: 0;
    }

    [data-step] > div {
        min-width: 0;
    }

    [data-step="4"] .rounded-lg {
        border-radius: 8px;
    }

    [data-step="4"] button {
        transition: background-color .15s ease, color .15s ease,
                    border-color .15s ease, transform .1s ease;
    }

    [data-step="4"] button:focus-visible {
        outline: 2px solid #1e3a8a;
        outline-offset: 2px;
    }

    /* =====================================================
       NAVIGATION BUTTONS
    ====================================================== */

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
        transition: background .15s ease, color .15s ease,
                    border-color .15s ease, transform .1s ease;
    }

    .customer-wizard-navigation .app-btn:hover {
        border-color: #94a3b8;
        background: #f8fafc;
    }

    .customer-wizard-navigation .app-btn:active {
        transform: translateY(1px);
    }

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

    /* =====================================================
       NOTIFICATION MODAL
    ====================================================== */

    .wiz-modal-backdrop {
        position: fixed;
        inset: 0;
        z-index: 99990;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(15, 23, 42, .55);
        backdrop-filter: blur(2px);
    }

    .wiz-modal {
        width: 100%;
        max-width: 440px;
        overflow: hidden;
        border: 1px solid #dbe2ea;
        border-radius: 10px;
        background: #fff;
        color: #172033;
        box-shadow: 0 18px 50px rgba(15, 23, 42, .18);
        animation: wizModalEnter .16s ease-out;
    }

    .wiz-modal-header {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 20px 22px 15px;
    }

    .wiz-modal-icon {
        display: flex;
        width: 36px;
        height: 36px;
        flex: 0 0 36px;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: #fee2e2;
        color: #b91c1c;
    }

    .wiz-modal-title {
        margin: 0;
        color: #172033;
        font-size: 15px;
        font-weight: 800;
    }

    .wiz-modal-description {
        margin-top: 5px;
        color: #64748b;
        font-size: 12px;
        line-height: 1.6;
    }

    .wiz-modal-body {
        max-height: 55vh;
        overflow-y: auto;
        padding: 0 22px 18px;
    }

    .wiz-modal-errors {
        margin-top: 10px;
        padding: 12px 14px;
        border: 1px solid #fecaca;
        border-radius: 7px;
        background: #fff7f7;
        color: #991b1b;
        font-size: 12px;
        line-height: 1.6;
    }

    .wiz-modal-errors li + li {
        margin-top: 5px;
    }

    .wiz-modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        padding: 14px 22px;
        border-top: 1px solid #e2e8f0;
        background: #f8fafc;
    }

    .wiz-modal-button {
        display: inline-flex;
        min-height: 36px;
        align-items: center;
        justify-content: center;
        padding: 8px 16px;
        border: 1px solid #1e3a8a;
        border-radius: 7px;
        background: #1e3a8a;
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease;
    }

    .wiz-modal-button:hover {
        border-color: #172f70;
        background: #172f70;
    }

    @keyframes wizModalEnter {
        from {
            opacity: 0;
            transform: translateY(8px) scale(.985);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    /* =====================================================
       DARK MODE
    ====================================================== */

    :root.dark .wiz-label,
    .dark .wiz-label {
        color: #e2e8f0;
    }

    :root.dark .wiz-subtitle,
    .dark .wiz-subtitle {
        border-color: #334155;
        color: #e2e8f0;
    }

    :root.dark .wiz-hint,
    .dark .wiz-hint {
        color: #94a3b8;
    }

    :root.dark .wiz-link,
    .dark .wiz-link {
        color: #a9c5ff;
    }

    :root.dark .wiz-dot,
    .dark .wiz-dot {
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

    :root.dark .wiz-line,
    .dark .wiz-line {
        background: #334155;
    }

    :root.dark .wiz-line.is-done,
    .dark .wiz-line.is-done {
        background: #8eaff0;
    }

    :root.dark .wiz-step-title.is-active,
    .dark .wiz-step-title.is-active {
        color: #e2e8f0;
    }

    :root.dark .app-input,
    .dark .app-input {
        border-color: #475569;
        background-color: #111c2e;
        color: #e2e8f0;
    }

    :root.dark .app-input::placeholder,
    .dark .app-input::placeholder {
        color: #64748b;
    }

    :root.dark .app-input:hover,
    .dark .app-input:hover {
        border-color: #64748b;
    }

    :root.dark .app-input:focus,
    :root.dark .app-input:focus-visible,
    .dark .app-input:focus,
    .dark .app-input:focus-visible {
        border-color: #8eaff0 !important;
        outline: none !important;
        box-shadow: none !important;
    }

    :root.dark .wiz-select-trigger,
    .dark .wiz-select-trigger {
        border-color: #475569;
        background: #111c2e;
        color: #e2e8f0;
    }

    :root.dark .wiz-select-trigger:hover,
    .dark .wiz-select-trigger:hover {
        border-color: #64748b;
    }

    :root.dark .wiz-select-trigger:focus,
    :root.dark .wiz-select-trigger:focus-visible,
    :root.dark .wiz-select.is-open .wiz-select-trigger,
    .dark .wiz-select-trigger:focus,
    .dark .wiz-select-trigger:focus-visible,
    .dark .wiz-select.is-open .wiz-select-trigger {
        border-color: #8eaff0;
    }

    :root.dark .wiz-select-placeholder,
    .dark .wiz-select-placeholder {
        color: #64748b;
    }

    :root.dark .wiz-select-chevron,
    .dark .wiz-select-chevron {
        color: #94a3b8;
    }

    :root.dark .wiz-select-menu,
    .dark .wiz-select-menu {
        border-color: #334155;
        background: #172033;
        box-shadow: 0 8px 24px rgba(0, 0, 0, .25);
    }

    :root.dark .wiz-select-option,
    .dark .wiz-select-option {
        color: #cbd5e1;
    }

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

    :root.dark .wiz-select-option-check,
    .dark .wiz-select-option-check {
        color: #a9c5ff;
    }

    :root.dark .wiz-select-option-empty,
    .dark .wiz-select-option-empty {
        color: #64748b;
    }

    :root.dark .app-card,
    .dark .app-card {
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

    :root.dark .wiz-modal,
    .dark .wiz-modal {
        border-color: #334155;
        background: #172033;
        color: #e2e8f0;
    }

    :root.dark .wiz-modal-title,
    .dark .wiz-modal-title {
        color: #e2e8f0;
    }

    :root.dark .wiz-modal-description,
    .dark .wiz-modal-description {
        color: #94a3b8;
    }

    :root.dark .wiz-modal-errors,
    .dark .wiz-modal-errors {
        border-color: #7f1d1d;
        background: #2b1720;
        color: #fecaca;
    }

    :root.dark .wiz-modal-footer,
    .dark .wiz-modal-footer {
        border-color: #334155;
        background: #111c2e;
    }

    :root.dark .wiz-modal-icon,
    .dark .wiz-modal-icon {
        background: #451a1a;
        color: #fca5a5;
    }

    :root.dark .wiz-modal-button,
    .dark .wiz-modal-button {
        border-color: #8eaff0;
        background: #8eaff0;
        color: #101827;
    }

    :root.dark .wiz-modal-button:hover,
    .dark .wiz-modal-button:hover {
        border-color: #a9c5ff;
        background: #a9c5ff;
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

        .customer-wizard-navigation > .customer-wizard-cancel {
            flex: 0 0 auto;
        }

        .customer-wizard-actions > button {
            flex: 0 1 auto;
        }
    }

    @media (max-width: 380px) {
        .customer-wizard-navigation {
            gap: 5px;
        }

        .customer-wizard-actions {
            gap: 5px;
        }

        .customer-wizard-navigation .app-btn {
            padding: 7px 8px;
            font-size: 10px;
        }

        .wiz-modal-header,
        .wiz-modal-body {
            padding-left: 16px;
            padding-right: 16px;
        }

        .wiz-modal-footer {
            padding-left: 16px;
            padding-right: 16px;
        }
    }
</style>

<form method="POST"
      action="{{ $formAction }}"
      class="space-y-5"
      novalidate
      x-data="customerForm()"
      @submit="submitForm($event)"
      @keydown.escape.window="closeModal()">

    @csrf

    @if($editing)
        @method('PUT')
    @endif

    <input type="hidden" name="has_business" :value="hasBusiness ? 1 : 0">

    {{-- SERVER VALIDATION MODAL --}}

    @if($errors->any())
        <div x-data="{ open: true }"
             x-show="open"
             x-cloak
             class="wiz-modal-backdrop"
             @click.self="open = false">

            <div class="wiz-modal"
                 role="alertdialog"
                 aria-modal="true"
                 aria-labelledby="wiz-server-error-title"
                 aria-describedby="wiz-server-error-description">

                <div class="wiz-modal-header">
                    <div class="wiz-modal-icon">
                        <svg class="h-5 w-5"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M12 8v4"/>
                            <path d="M12 16h.01"/>
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <h2 id="wiz-server-error-title" class="wiz-modal-title">
                            Please correct the following errors
                        </h2>

                        <p id="wiz-server-error-description" class="wiz-modal-description">
                            Some customer information needs attention. The wizard has opened the first step containing an error.
                        </p>
                    </div>
                </div>

                <div class="wiz-modal-body">
                    <ul class="wiz-modal-errors list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                    <p class="mt-3 text-xs app-muted">
                        Steps with validation problems are marked with a red indicator.
                    </p>
                </div>

                <div class="wiz-modal-footer">
                    <button type="button"
                            class="wiz-modal-button"
                            @click="open = false">
                        Review information
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- WIZARD NOTIFICATION MODAL --}}

    <div x-show="modalOpen"
         x-cloak
         class="wiz-modal-backdrop"
         @click.self="closeModal()">

        <div class="wiz-modal"
             role="alertdialog"
             aria-modal="true"
             aria-labelledby="wiz-notification-title"
             aria-describedby="wiz-notification-description">

            <div class="wiz-modal-header">
                <div class="wiz-modal-icon">
                    <svg class="h-5 w-5"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M12 8v4"/>
                        <path d="M12 16h.01"/>
                    </svg>
                </div>

                <div class="min-w-0">
                    <h2 id="wiz-notification-title"
                        class="wiz-modal-title"
                        x-text="modalTitle">
                        Attention
                    </h2>

                    <p id="wiz-notification-description"
                       class="wiz-modal-description"
                       x-text="modalMessage">
                    </p>
                </div>
            </div>

            <div class="wiz-modal-footer">
                <button type="button"
                        class="wiz-modal-button"
                        @click="closeModal()">
                    Okay, understood
                </button>
            </div>
        </div>
    </div>

    {{-- PROGRESS STEPPER --}}

    <nav x-ref="stepper"
         class="app-card scroll-mt-20 p-4 sm:p-5"
         aria-label="Registration progress">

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
                              :class="{
                                  'is-active': step === i + 1,
                                  'is-done': isDone(i + 1)
                              }">

                            <svg x-show="isDone(i + 1)"
                                 x-cloak
                                 class="h-3.5 w-3.5"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="3"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">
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

        <div class="md:hidden">
            <div class="flex items-baseline justify-between gap-3">
                <p class="text-sm font-semibold app-text" x-text="steps[step - 1]"></p>

                <p class="text-xs app-muted">
                    Step <span x-text="step"></span> of <span x-text="total"></span>
                </p>
            </div>

            <div class="mt-3 h-1.5 overflow-hidden rounded-full" style="background: var(--track)">
                <div class="h-full rounded-full transition-all duration-300"
                     :style="`width: ${(step / total) * 100}%; background: var(--blue)`"></div>
            </div>
        </div>
    </nav>

    {{-- STEP 1 - PERSONAL DETAILS --}}

    <section data-step="1"
             x-show="step === 1"
             x-cloak
             class="app-card space-y-6 p-5 sm:p-6">

        <div>
            <h2 class="text-base font-semibold app-text">Personal details</h2>
            <p class="mt-1 text-sm app-muted">Basic details and identification of the customer.</p>
        </div>

        <div class="space-y-4">
            <h3 class="wiz-subtitle">Personal information</h3>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div>
                    <label class="wiz-label">First name <span class="wiz-req">*</span></label>
                    <input name="first_name"
                           required
                           value="{{ $field('first_name') }}"
                           class="app-input"
                           placeholder="First name">
                </div>

                <div>
                    <label class="wiz-label">Middle name</label>
                    <input name="middle_name"
                           value="{{ $field('middle_name') }}"
                           class="app-input"
                           placeholder="Middle name">
                </div>

                <div>
                    <label class="wiz-label">Last name <span class="wiz-req">*</span></label>
                    <input name="last_name"
                           required
                           value="{{ $field('last_name') }}"
                           class="app-input"
                           placeholder="Last name">
                </div>

                <div>
                    <label class="wiz-label">Gender</label>

                    <div x-data="wizardSelect()"
                         class="wiz-select"
                         @click.outside="close()">

                        <select x-ref="native"
                                name="gender"
                                class="wiz-select-native app-input"
                                tabindex="-1"
                                aria-hidden="true">
                            <option value="">Select gender</option>
                            @foreach(['male' => 'Male', 'female' => 'Female', 'other' => 'Other'] as $value => $label)
                                <option value="{{ $value }}" @selected($field('gender') === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>

                        <button type="button"
                                class="wiz-select-trigger"
                                @click="toggle()"
                                @keydown="keydown($event)"
                                :aria-expanded="open"
                                aria-haspopup="listbox">
                            <span class="wiz-select-value"
                                  :class="{ 'wiz-select-placeholder': !selectedLabel }"
                                  x-text="selectedLabel || placeholder">
                            </span>

                            <span class="wiz-select-chevron">
                                <svg class="h-4 w-4"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">
                                    <path d="m6 9 6 6 6-6"/>
                                </svg>
                            </span>
                        </button>

                        <div x-show="open"
                             x-cloak
                             class="wiz-select-menu"
                             role="listbox">

                            <template x-for="(option, index) in options" :key="option.value">
                                <button type="button"
                                        class="wiz-select-option"
                                        :class="{
                                            'is-selected': selectedValue === option.value,
                                            'is-highlighted': highlighted === index
                                        }"
                                        role="option"
                                        :aria-selected="selectedValue === option.value"
                                        @mouseenter="highlighted = index"
                                        @click="choose(option)">
                                    <span x-text="option.label"></span>

                                    <span x-show="selectedValue === option.value"
                                          class="wiz-select-option-check">
                                        <svg class="h-4 w-4"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="2.5"
                                             stroke-linecap="round"
                                             stroke-linejoin="round">
                                            <path d="M20 6 9 17l-5-5"/>
                                        </svg>
                                    </span>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="wiz-label">Date of birth</label>
                    <input type="date"
                           name="date_of_birth"
                           value="{{ $field('date_of_birth') ? \Illuminate\Support\Carbon::parse($field('date_of_birth'))->format('Y-m-d') : '' }}"
                           class="app-input">
                </div>

                <div>
                    <label class="wiz-label">Marital status</label>

                    <div x-data="wizardSelect()"
                         class="wiz-select"
                         @click.outside="close()">

                        <select x-ref="native"
                                name="marital_status"
                                class="wiz-select-native app-input"
                                tabindex="-1"
                                aria-hidden="true">
                            <option value="">Select status</option>
                            @foreach(['single' => 'Single', 'married' => 'Married', 'divorced' => 'Divorced', 'widowed' => 'Widowed', 'separated' => 'Separated'] as $value => $label)
                                <option value="{{ $value }}" @selected($field('marital_status') === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>

                        <button type="button"
                                class="wiz-select-trigger"
                                @click="toggle()"
                                @keydown="keydown($event)"
                                :aria-expanded="open"
                                aria-haspopup="listbox">
                            <span class="wiz-select-value"
                                  :class="{ 'wiz-select-placeholder': !selectedLabel }"
                                  x-text="selectedLabel || placeholder">
                            </span>

                            <span class="wiz-select-chevron">
                                <svg class="h-4 w-4"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">
                                    <path d="m6 9 6 6 6-6"/>
                                </svg>
                            </span>
                        </button>

                        <div x-show="open"
                             x-cloak
                             class="wiz-select-menu"
                             role="listbox">
                            <template x-for="(option, index) in options" :key="option.value">
                                <button type="button"
                                        class="wiz-select-option"
                                        :class="{
                                            'is-selected': selectedValue === option.value,
                                            'is-highlighted': highlighted === index
                                        }"
                                        role="option"
                                        :aria-selected="selectedValue === option.value"
                                        @mouseenter="highlighted = index"
                                        @click="choose(option)">
                                    <span x-text="option.label"></span>

                                    <span x-show="selectedValue === option.value"
                                          class="wiz-select-option-check">
                                        <svg class="h-4 w-4"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="2.5"
                                             stroke-linecap="round"
                                             stroke-linejoin="round">
                                            <path d="M20 6 9 17l-5-5"/>
                                        </svg>
                                    </span>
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

                    <div x-data="wizardSelect()"
                         class="wiz-select"
                         @click.outside="close()">

                        <select x-ref="native"
                                name="national_id_type"
                                x-model="idType"
                                class="wiz-select-native app-input"
                                tabindex="-1"
                                aria-hidden="true">
                            @foreach(['national_id' => 'National ID', 'alien_id' => 'Alien ID', 'passport' => 'Passport'] as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>

                        <button type="button"
                                class="wiz-select-trigger"
                                @click="toggle()"
                                @keydown="keydown($event)"
                                :aria-expanded="open"
                                aria-haspopup="listbox">
                            <span class="wiz-select-value"
                                  :class="{ 'wiz-select-placeholder': !selectedLabel }"
                                  x-text="selectedLabel || placeholder">
                            </span>

                            <span class="wiz-select-chevron">
                                <svg class="h-4 w-4"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">
                                    <path d="m6 9 6 6 6-6"/>
                                </svg>
                            </span>
                        </button>

                        <div x-show="open"
                             x-cloak
                             class="wiz-select-menu"
                             role="listbox">
                            <template x-for="(option, index) in options" :key="option.value">
                                <button type="button"
                                        class="wiz-select-option"
                                        :class="{
                                            'is-selected': selectedValue === option.value,
                                            'is-highlighted': highlighted === index
                                        }"
                                        role="option"
                                        :aria-selected="selectedValue === option.value"
                                        @mouseenter="highlighted = index"
                                        @click="choose(option)">
                                    <span x-text="option.label"></span>

                                    <span x-show="selectedValue === option.value"
                                          class="wiz-select-option-check">
                                        <svg class="h-4 w-4"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="2.5"
                                             stroke-linecap="round"
                                             stroke-linejoin="round">
                                            <path d="M20 6 9 17l-5-5"/>
                                        </svg>
                                    </span>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>

                <div x-show="idType !== 'passport'">
                    <label class="wiz-label"
                           x-text="idType === 'alien_id' ? 'Alien ID number' : 'National ID number'">
                        National ID number
                    </label>

                    <input name="national_id"
                           value="{{ $field('national_id') }}"
                           class="app-input"
                           placeholder="ID number">
                </div>

                <div x-show="idType === 'passport'" x-cloak>
                    <label class="wiz-label">Passport number</label>
                    <input name="passport_number"
                           value="{{ $field('passport_number') }}"
                           class="app-input"
                           placeholder="Passport number">
                </div>

                <div>
                    <label class="wiz-label">KRA PIN</label>
                    <input name="kra_pin"
                           value="{{ $field('kra_pin') }}"
                           class="app-input"
                           placeholder="KRA PIN">
                </div>
            </div>
        </div>
    </section>

    {{-- STEP 2 - CONTACT AND ADDRESS --}}

    <section data-step="2"
             x-show="step === 2"
             x-cloak
             class="app-card space-y-6 p-5 sm:p-6">

        <div>
            <h2 class="text-base font-semibold app-text">Contact and address</h2>
            <p class="mt-1 text-sm app-muted">How to reach the customer and where they live.</p>
        </div>

        <div class="space-y-4">
            <h3 class="wiz-subtitle">Contact details</h3>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div>
                    <label class="wiz-label">Primary phone <span class="wiz-req">*</span></label>
                    <input name="phone"
                           required
                           value="{{ $field('phone') }}"
                           class="app-input"
                           placeholder="07XX XXX XXX">
                </div>

                <div>
                    <label class="wiz-label">Alternative phone</label>
                    <input name="alternative_phone"
                           value="{{ $field('alternative_phone') }}"
                           class="app-input"
                           placeholder="Alternative phone">
                </div>

                <div>
                    <label class="wiz-label">Email address</label>
                    <input type="email"
                           name="email"
                           value="{{ $field('email') }}"
                           class="app-input"
                           placeholder="customer@example.com">
                </div>
            </div>
        </div>

        <div class="space-y-4">
            <h3 class="wiz-subtitle">Residential address</h3>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                @foreach(['county' => 'County', 'sub_county' => 'Sub-county', 'ward' => 'Ward'] as $name => $label)
                    <div>
                        <label class="wiz-label">{{ $label }}</label>
                        <input name="{{ $name }}"
                               value="{{ $field($name) }}"
                               class="app-input"
                               placeholder="{{ $label }}">
                    </div>
                @endforeach

                <div class="md:col-span-3">
                    <label class="wiz-label">Physical address</label>
                    <textarea name="physical_address"
                              rows="2"
                              class="app-input"
                              placeholder="Enter full residential address">{{ $field('physical_address') }}</textarea>
                </div>
            </div>

            <button type="button"
                    class="wiz-link"
                    @click="showMoreAddress = !showMoreAddress">
                <span x-text="showMoreAddress ? 'Hide village, estate and postal address' : 'Add village, estate or postal address'"></span>
            </button>

            <div x-show="showMoreAddress"
                 x-cloak
                 class="grid grid-cols-1 gap-4 md:grid-cols-3">
                @foreach(['village' => 'Village', 'estate' => 'Estate', 'postal_address' => 'Postal address'] as $name => $label)
                    <div>
                        <label class="wiz-label">{{ $label }}</label>
                        <input name="{{ $name }}"
                               value="{{ $field($name) }}"
                               class="app-input"
                               placeholder="{{ $label }}">
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- STEP 3 - EMPLOYMENT AND INCOME --}}

    <section data-step="3"
             x-show="step === 3"
             x-cloak
             class="app-card space-y-6 p-5 sm:p-6">

        <div>
            <h2 class="text-base font-semibold app-text">Employment and income</h2>
            <p class="mt-1 text-sm app-muted">Work situation and the customer's monthly finances.</p>
        </div>

        <div class="space-y-4">
            <h3 class="wiz-subtitle">Employment</h3>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div>
                    <label class="wiz-label">Employment status</label>

                    <div x-data="wizardSelect()"
                         class="wiz-select"
                         @click.outside="close()">

                        <select x-ref="native"
                                name="employment_status"
                                x-model="employment"
                                class="wiz-select-native app-input"
                                tabindex="-1"
                                aria-hidden="true">
                            <option value="">Select status</option>
                            @foreach([
                                'employed' => 'Employed',
                                'self_employed' => 'Self employed',
                                'business_owner' => 'Business owner',
                                'casual' => 'Casual worker',
                                'farmer' => 'Farmer',
                                'unemployed' => 'Unemployed',
                                'retired' => 'Retired',
                            ] as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>

                        <button type="button"
                                class="wiz-select-trigger"
                                @click="toggle()"
                                @keydown="keydown($event)"
                                :aria-expanded="open"
                                aria-haspopup="listbox">
                            <span class="wiz-select-value"
                                  :class="{ 'wiz-select-placeholder': !selectedLabel }"
                                  x-text="selectedLabel || placeholder">
                            </span>

                            <span class="wiz-select-chevron">
                                <svg class="h-4 w-4"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">
                                    <path d="m6 9 6 6 6-6"/>
                                </svg>
                            </span>
                        </button>

                        <div x-show="open"
                             x-cloak
                             class="wiz-select-menu"
                             role="listbox">
                            <template x-for="(option, index) in options" :key="option.value">
                                <button type="button"
                                        class="wiz-select-option"
                                        :class="{
                                            'is-selected': selectedValue === option.value,
                                            'is-highlighted': highlighted === index
                                        }"
                                        role="option"
                                        :aria-selected="selectedValue === option.value"
                                        @mouseenter="highlighted = index"
                                        @click="choose(option)">
                                    <span x-text="option.label"></span>

                                    <span x-show="selectedValue === option.value"
                                          class="wiz-select-option-check">
                                        <svg class="h-4 w-4"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="2.5"
                                             stroke-linecap="round"
                                             stroke-linejoin="round">
                                            <path d="M20 6 9 17l-5-5"/>
                                        </svg>
                                    </span>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>

                <div x-show="hasWork" x-cloak>
                    <label class="wiz-label">Occupation</label>
                    <input name="occupation"
                           value="{{ $field('occupation') }}"
                           class="app-input"
                           placeholder="Occupation">
                </div>

                <div x-show="employment === 'employed'" x-cloak>
                    <label class="wiz-label">Employer name</label>
                    <input name="employer_name"
                           value="{{ $field('employer_name') }}"
                           class="app-input"
                           placeholder="Employer">
                </div>

                <div x-show="hasWork" x-cloak class="md:col-span-3">
                    <label class="wiz-label">Work / business address</label>
                    <input name="work_address"
                           value="{{ $field('work_address') }}"
                           class="app-input"
                           placeholder="Work address">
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
                    <input type="number"
                           min="0"
                           step="0.01"
                           name="monthly_income"
                           value="{{ $field('monthly_income', 0) }}"
                           class="app-input">
                </div>

                <div>
                    <label class="wiz-label">Monthly expenses (KES)</label>
                    <input type="number"
                           min="0"
                           step="0.01"
                           name="monthly_expenses"
                           value="{{ $field('monthly_expenses', 0) }}"
                           class="app-input">
                </div>
            </div>
        </div>
    </section>

    {{-- STEP 4 - BUSINESS --}}

    <section data-step="4"
             x-show="step === 4"
             x-cloak
             class="app-card space-y-6 p-5 sm:p-6">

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
                            <h3 class="text-sm font-semibold app-text">
                                Business <span x-text="index + 1"></span>
                            </h3>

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
                                <button type="button"
                                        class="wiz-link"
                                        @click="business.show_more = !business.show_more">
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

                                                <div x-data="wizardSelect()"
                                                     class="wiz-select"
                                                     @click.outside="close()">

                                                    <select x-ref="native"
                                                            :name="`businesses[${index}][{{ $name }}]`"
                                                            x-model="business.{{ $name }}"
                                                            class="wiz-select-native app-input"
                                                            tabindex="-1"
                                                            aria-hidden="true">

                                                        <option value="">{{ $f['placeholder'] ?? 'Select' }}</option>

                                                        @foreach($f['options'] as $value => $label)
                                                            <option value="{{ $value }}">{{ $label }}</option>
                                                        @endforeach
                                                    </select>

                                                    <button type="button"
                                                            class="wiz-select-trigger"
                                                            @click="toggle()"
                                                            @keydown="keydown($event)"
                                                            :aria-expanded="open"
                                                            aria-haspopup="listbox">
                                                        <span class="wiz-select-value"
                                                              :class="{ 'wiz-select-placeholder': !selectedLabel }"
                                                              x-text="selectedLabel || placeholder">
                                                        </span>

                                                        <span class="wiz-select-chevron">
                                                            <svg class="h-4 w-4"
                                                                 viewBox="0 0 24 24"
                                                                 fill="none"
                                                                 stroke="currentColor"
                                                                 stroke-width="2"
                                                                 stroke-linecap="round"
                                                                 stroke-linejoin="round">
                                                                <path d="m6 9 6 6 6-6"/>
                                                            </svg>
                                                        </span>
                                                    </button>

                                                    <div x-show="open"
                                                         x-cloak
                                                         class="wiz-select-menu"
                                                         role="listbox">

                                                        <template x-for="(option, optionIndex) in options" :key="option.value">
                                                            <button type="button"
                                                                    class="wiz-select-option"
                                                                    :class="{
                                                                        'is-selected': selectedValue === option.value,
                                                                        'is-highlighted': highlighted === optionIndex
                                                                    }"
                                                                    role="option"
                                                                    :aria-selected="selectedValue === option.value"
                                                                    @mouseenter="highlighted = optionIndex"
                                                                    @click="choose(option)">
                                                                <span x-text="option.label"></span>

                                                                <span x-show="selectedValue === option.value"
                                                                      class="wiz-select-option-check">
                                                                    <svg class="h-4 w-4"
                                                                         viewBox="0 0 24 24"
                                                                         fill="none"
                                                                         stroke="currentColor"
                                                                         stroke-width="2.5"
                                                                         stroke-linecap="round"
                                                                         stroke-linejoin="round">
                                                                        <path d="M20 6 9 17l-5-5"/>
                                                                    </svg>
                                                                </span>
                                                            </button>
                                                        </template>
                                                    </div>
                                                </div>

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

                <button type="button"
                        class="app-btn"
                        @click="addBusiness()">
                    <svg class="h-4 w-4"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                    Add another business
                </button>

            </div>
        </template>
    </section>

    {{-- STEP 5 - NEXT OF KIN --}}

    <section data-step="5"
             x-show="step === 5"
             x-cloak
             class="app-card space-y-6 p-5 sm:p-6">

        <div>
            <h2 class="text-base font-semibold app-text">Next of kin</h2>
            <p class="mt-1 text-sm app-muted">Primary emergency contact for the customer.</p>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <div>
                <label class="wiz-label">Full name</label>
                <input name="next_of_kin_name"
                       value="{{ $field('next_of_kin_name') }}"
                       class="app-input"
                       placeholder="Full name">
            </div>

            <div>
                <label class="wiz-label">Relationship</label>
                <input name="next_of_kin_relationship"
                       value="{{ $field('next_of_kin_relationship') }}"
                       class="app-input"
                       placeholder="e.g. Spouse, sibling">
            </div>

            <div>
                <label class="wiz-label">Phone number</label>
                <input name="next_of_kin_phone"
                       value="{{ $field('next_of_kin_phone') }}"
                       class="app-input"
                       placeholder="Phone number">
            </div>
        </div>

        <button type="button"
                class="wiz-link"
                @click="showKinMore = !showKinMore">
            <span x-text="showKinMore ? 'Hide ID number and address' : 'Add ID number and address'"></span>
        </button>

        <div x-show="showKinMore"
             x-cloak
             class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <div>
                <label class="wiz-label">National ID number</label>
                <input name="next_of_kin_id_number"
                       value="{{ $field('next_of_kin_id_number') }}"
                       class="app-input"
                       placeholder="ID number">
            </div>

            <div class="md:col-span-2">
                <label class="wiz-label">Address</label>
                <textarea name="next_of_kin_address"
                          rows="2"
                          class="app-input"
                          placeholder="Next of kin address">{{ $field('next_of_kin_address') }}</textarea>
            </div>
        </div>
    </section>

    {{-- STEP 6 - ELIGIBILITY AND ASSIGNMENT --}}

    <section data-step="6"
             x-show="step === 6"
             x-cloak
             class="app-card space-y-6 p-5 sm:p-6">

        <div>
            <h2 class="text-base font-semibold app-text">
                {{ $canAssign ? 'Eligibility and assignment' : 'Loan eligibility' }}
            </h2>

            <p class="mt-1 text-sm app-muted">
                {{ $canAssign ? 'Set the borrowing limit and choose the branch and loan officer.' : 'Set the maximum amount this customer may qualify to borrow.' }}
            </p>
        </div>

        <div class="space-y-4">
            <h3 class="wiz-subtitle">Loan eligibility</h3>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label class="wiz-label">
                        Maximum loan limit (KES) <span class="wiz-req">*</span>
                    </label>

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

                        <div x-data="wizardSelect()"
                             class="wiz-select"
                             @click.outside="close()">

                            <select x-ref="native"
                                    name="branch_id"
                                    required
                                    class="wiz-select-native app-input"
                                    tabindex="-1"
                                    aria-hidden="true">
                                <option value="">Select branch</option>

                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}"
                                        @selected(old('branch_id', $customer->branch_id ?? '') == $branch->id)>
                                        {{ $branch->name }}{{ $branch->area ? ' — ' . $branch->area->name : '' }}
                                    </option>
                                @endforeach
                            </select>

                            <button type="button"
                                    class="wiz-select-trigger"
                                    @click="toggle()"
                                    @keydown="keydown($event)"
                                    :aria-expanded="open"
                                    aria-haspopup="listbox">
                                <span class="wiz-select-value"
                                      :class="{ 'wiz-select-placeholder': !selectedLabel }"
                                      x-text="selectedLabel || placeholder">
                                </span>

                                <span class="wiz-select-chevron">
                                    <svg class="h-4 w-4"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2"
                                         stroke-linecap="round"
                                         stroke-linejoin="round">
                                        <path d="m6 9 6 6 6-6"/>
                                    </svg>
                                </span>
                            </button>

                            <div x-show="open"
                                 x-cloak
                                 class="wiz-select-menu"
                                 role="listbox">
                                <template x-for="(option, index) in options" :key="option.value">
                                    <button type="button"
                                            class="wiz-select-option"
                                            :class="{
                                                'is-selected': selectedValue === option.value,
                                                'is-highlighted': highlighted === index
                                            }"
                                            role="option"
                                            :aria-selected="selectedValue === option.value"
                                            @mouseenter="highlighted = index"
                                            @click="choose(option)">
                                        <span x-text="option.label"></span>

                                        <span x-show="selectedValue === option.value"
                                              class="wiz-select-option-check">
                                            <svg class="h-4 w-4"
                                                 viewBox="0 0 24 24"
                                                 fill="none"
                                                 stroke="currentColor"
                                                 stroke-width="2.5"
                                                 stroke-linecap="round"
                                                 stroke-linejoin="round">
                                                <path d="M20 6 9 17l-5-5"/>
                                            </svg>
                                        </span>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="wiz-label">Loan officer</label>

                        <div x-data="wizardSelect()"
                             class="wiz-select"
                             @click.outside="close()">

                            <select x-ref="native"
                                    name="loan_officer_id"
                                    class="wiz-select-native app-input"
                                    tabindex="-1"
                                    aria-hidden="true">
                                <option value="">Unassigned</option>

                                @foreach($loanOfficers as $officer)
                                    <option value="{{ $officer->id }}"
                                        @selected(old('loan_officer_id', $customer->loan_officer_id ?? '') == $officer->id)>
                                        {{ $officer->name }}
                                    </option>
                                @endforeach
                            </select>

                            <button type="button"
                                    class="wiz-select-trigger"
                                    @click="toggle()"
                                    @keydown="keydown($event)"
                                    :aria-expanded="open"
                                    aria-haspopup="listbox">
                                <span class="wiz-select-value"
                                      :class="{ 'wiz-select-placeholder': !selectedLabel }"
                                      x-text="selectedLabel || placeholder">
                                </span>

                                <span class="wiz-select-chevron">
                                    <svg class="h-4 w-4"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2"
                                         stroke-linecap="round"
                                         stroke-linejoin="round">
                                        <path d="m6 9 6 6 6-6"/>
                                    </svg>
                                </span>
                            </button>

                            <div x-show="open"
                                 x-cloak
                                 class="wiz-select-menu"
                                 role="listbox">
                                <template x-for="(option, index) in options" :key="option.value">
                                    <button type="button"
                                            class="wiz-select-option"
                                            :class="{
                                                'is-selected': selectedValue === option.value,
                                                'is-highlighted': highlighted === index
                                            }"
                                            role="option"
                                            :aria-selected="selectedValue === option.value"
                                            @mouseenter="highlighted = index"
                                            @click="choose(option)">
                                        <span x-text="option.label"></span>

                                        <span x-show="selectedValue === option.value"
                                              class="wiz-select-option-check">
                                            <svg class="h-4 w-4"
                                                 viewBox="0 0 24 24"
                                                 fill="none"
                                                 stroke="currentColor"
                                                 stroke-width="2.5"
                                                 stroke-linecap="round"
                                                 stroke-linejoin="round">
                                                <path d="M20 6 9 17l-5-5"/>
                                            </svg>
                                        </span>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </section>

    {{-- WIZARD NAVIGATION --}}

    <div class="customer-wizard-navigation">

        <a href="{{ route('customers.index') }}"
           class="app-btn customer-wizard-cancel">
            Cancel
        </a>

        <div class="customer-wizard-actions">

            <button type="button"
                    class="app-btn customer-wizard-back"
                    x-show="step > 1"
                    x-cloak
                    @click="prev()">
                Back
            </button>

            <button type="button"
                    class="app-btn app-btn-primary customer-wizard-continue"
                    x-show="step < total"
                    @click="next()">
                Continue
            </button>

            <button type="submit"
                    class="app-btn app-btn-primary customer-wizard-submit"
                    x-show="step === total"
                    x-cloak
                    :disabled="submitting">
                {{ $editing ? 'Save customer changes' : 'Register customer' }}
            </button>

        </div>
    </div>
</form>

<script>
function wizardSelect() {
    return {
        open: false,
        options: [],
        selectedValue: '',
        selectedLabel: '',
        placeholder: 'Select option',
        highlighted: 0,

        init() {
            const native = this.$refs.native;

            if (!native) {
                return;
            }

            this.placeholder = native.options[0]?.text?.trim() || 'Select option';

            this.options = Array.from(native.options).map(option => ({
                value: option.value,
                label: option.text.trim(),
                disabled: option.disabled
            }));

            this.syncFromNative();

            native.addEventListener('change', () => {
                this.syncFromNative();
            });

            this.$watch('selectedValue', value => {
                if (native.value !== value) {
                    native.value = value;
                    native.dispatchEvent(new Event('input', { bubbles: true }));
                    native.dispatchEvent(new Event('change', { bubbles: true }));
                }

                this.syncFromNative();
            });
        },

        syncFromNative() {
            const native = this.$refs.native;

            if (!native) {
                return;
            }

            this.selectedValue = native.value;

            const selected = native.options[native.selectedIndex];

            this.selectedLabel = selected
                ? selected.text.trim()
                : '';

            const index = this.options.findIndex(option => option.value === this.selectedValue);

            this.highlighted = index >= 0 ? index : 0;
        },

        toggle() {
            this.open = !this.open;

            if (this.open) {
                this.syncFromNative();
            }
        },

        close() {
            this.open = false;
        },

        choose(option) {
            if (!option || option.disabled) {
                return;
            }

            this.selectedValue = option.value;
            this.$refs.native.value = option.value;

            this.$refs.native.dispatchEvent(new Event('input', {
                bubbles: true
            }));

            this.$refs.native.dispatchEvent(new Event('change', {
                bubbles: true
            }));

            this.syncFromNative();
            this.close();
        },

        keydown(event) {
            if (event.key === 'Escape') {
                this.close();
                return;
            }

            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();

                if (!this.open) {
                    this.open = true;
                    this.syncFromNative();
                } else {
                    const option = this.options[this.highlighted];

                    if (option) {
                        this.choose(option);
                    }
                }

                return;
            }

            if (event.key === 'ArrowDown') {
                event.preventDefault();

                if (!this.open) {
                    this.open = true;
                    this.syncFromNative();
                    return;
                }

                this.highlighted = Math.min(
                    this.highlighted + 1,
                    this.options.length - 1
                );

                return;
            }

            if (event.key === 'ArrowUp') {
                event.preventDefault();

                if (!this.open) {
                    this.open = true;
                    this.syncFromNative();
                    return;
                }

                this.highlighted = Math.max(
                    this.highlighted - 1,
                    0
                );

                return;
            }

            if (event.key === 'Home' && this.open) {
                event.preventDefault();
                this.highlighted = 0;
            }

            if (event.key === 'End' && this.open) {
                event.preventDefault();
                this.highlighted = this.options.length - 1;
            }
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
        'permit_expiry_date', 'nature_of_business', 'products_services',
        'business_description'
    ];

    const blankBusiness = () => {
        const business = {
            key: Date.now() + '-' + Math.random().toString(36).slice(2),
            show_more: false
        };

        businessFields.forEach(name => {
            business[name] = '';
        });

        return business;
    };

    const normaliseBusiness = item => {
        const business = blankBusiness();

        businessFields.forEach(name => {
            let value = item && item[name] !== null && item[name] !== undefined
                ? item[name]
                : '';

            if (name.endsWith('_date') && value) {
                value = String(value).slice(0, 10);
            }

            business[name] = value;
        });

        business.show_more = moreFields.some(
            name => String(business[name]).trim() !== ''
        );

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
        submitting: false,

        modalOpen: false,
        modalTitle: 'Attention',
        modalMessage: '',

        idType: config.idType,
        employment: config.employment,
        hasBusiness: config.hasBusiness,
        businessTouched: false,
        showMoreAddress: config.showMoreAddress,
        showKinMore: config.showKinMore,

        businesses: config.businesses.map(normaliseBusiness),

        init() {
            this.$watch('employment', value => {
                if (!this.businessTouched) {
                    this.hasBusiness = [
                        'self_employed',
                        'business_owner'
                    ].includes(value);
                }
            });
        },

        get hasWork() {
            return this.employment !== ''
                && !['unemployed', 'retired'].includes(this.employment);
        },

        hasOwners(business) {
            return [
                'partnership',
                'limited_company',
                'family_business',
                'other'
            ].includes(business.ownership_type);
        },

        isDone(number) {
            return number < this.maxStep && number !== this.step;
        },

        openModal(
            message,
            title = 'Please check your information'
        ) {
            this.modalTitle = title;
            this.modalMessage = message;
            this.modalOpen = true;
        },

        closeModal() {
            this.modalOpen = false;
        },

        validateStep(number) {
            const container = this.$root.querySelector(
                `[data-step="${number}"]`
            );

            if (!container) {
                return true;
            }

            const fields = container.querySelectorAll(
                'input, select, textarea'
            );

            for (const el of fields) {
                if (
                    el.type === 'hidden'
                    || el.disabled
                    || el.offsetParent === null
                ) {
                    continue;
                }

                if (!el.checkValidity()) {
                    if (el.matches('select.wiz-select-native')) {
                        const wrapper = el.closest('.wiz-select');
                        const trigger = wrapper?.querySelector('.wiz-select-trigger');

                        trigger?.focus();

                        this.openModal(
                            'Please select a value from the dropdown before continuing.'
                        );

                        return false;
                    }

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

            this.step = number;

            this.$nextTick(() => {
                if (this.$refs.stepper) {
                    this.$refs.stepper.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        },

        next() {
            if (!this.validateStep(this.step)) {
                return;
            }

            this.maxStep = Math.max(
                this.maxStep,
                this.step + 1
            );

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
            if (this.step < this.total) {
                event.preventDefault();
                this.next();
                return;
            }

            const invalid = Array.from(
                this.$root.querySelectorAll('input, select, textarea')
            ).find(el =>
                el.type !== 'hidden'
                && !el.disabled
                && !el.checkValidity()
            );

            if (invalid) {
                event.preventDefault();

                const holder = invalid.closest('[data-step]');

                if (holder) {
                    this.go(Number(holder.dataset.step));
                }

                this.$nextTick(() => {
                    if (invalid.matches('select.wiz-select-native')) {
                        const trigger = invalid
                            .closest('.wiz-select')
                            ?.querySelector('.wiz-select-trigger');

                        trigger?.focus();

                        this.openModal(
                            'Please select a value from the dropdown before submitting the form.'
                        );

                        return;
                    }

                    if (invalid.offsetParent !== null) {
                        invalid.reportValidity();
                    } else {
                        this.openModal(
                            'Please check the highlighted step. A field has an invalid value.'
                        );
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