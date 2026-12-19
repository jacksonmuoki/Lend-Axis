
@php
    $editing = isset($guarantor);

    $selectedCustomerId = old(
        'customer_id',
        $editing
            ? $guarantor->customer_id
            : ($selectedCustomer?->id ?? request('customer_id'))
    );

    $gfSuccessMessage = session('success') ?: session('status');
    $gfErrorMessage = session('error') ?: session('danger');
    $gfValidationErrors = $errors->all();

    $gfHasSuccess = filled($gfSuccessMessage);
    $gfHasErrors = filled($gfErrorMessage) || count($gfValidationErrors) > 0;
    $gfShowNotification = $gfHasSuccess || $gfHasErrors;

    $gfNotificationType = $gfHasErrors ? 'error' : 'success';

    $gfNotificationTitle = $gfHasErrors
        ? 'Something went wrong'
        : 'Action completed successfully';

    $gfNotificationMessage = $gfHasErrors
        ? ($gfErrorMessage ?: 'Please review the errors below and try again.')
        : $gfSuccessMessage;
@endphp

<style>
    /* =========================================================
       LEND-AXIS GUARANTOR FORM
       Navy custom dropdowns, compact inputs, light/dark mode
    ========================================================= */

    .guarantor-form-page {
        --gf-navy: #1e3a8a;
        --gf-navy-hover: #172f70;
        --gf-red: #dc2626;
        --gf-red-hover: #b91c1c;
        --gf-text: #243653;
        --gf-muted: #526987;
        --gf-border: #d6dfed;
        --gf-surface: #ffffff;
        --gf-soft: #f5f7fb;
        --gf-hover: #edf3fc;
    }

    .guarantor-form-page,
    .guarantor-form-page *,
    .guarantor-form-page *::before,
    .guarantor-form-page *::after {
        box-sizing: border-box;
    }

    .guarantor-form-page .app-card {
        border-radius: 8px;
        box-shadow: none;
    }

    .guarantor-form-page .app-input {
        border-radius: 7px;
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

    /* CUSTOM DROPDOWNS */

    .guarantor-form-page .gf-select {
        position: relative;
        width: 100%;
        min-width: 0;
    }

    .guarantor-form-page .gf-select-native {
        display: none !important;
    }

    .guarantor-form-page .gf-select-trigger {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        width: 100%;
        min-width: 0;
        height: 42px;
        padding: 0 12px;
        border: 1px solid var(--line, #d6dfed);
        border-radius: 7px;
        background: var(--card, #fff);
        color: var(--text, #243653);
        font-size: 12px;
        font-weight: 550;
        text-align: left;
        cursor: pointer;
        outline: none;
        box-shadow: none;
        transition: border-color .15s ease, background .15s ease;
    }

    .guarantor-form-page .gf-select-trigger:hover {
        border-color: #9aacc9;
    }

    .guarantor-form-page .gf-select-trigger:focus,
    .guarantor-form-page .gf-select.open .gf-select-trigger {
        border-color: var(--gf-navy);
        outline: none;
        box-shadow: none;
    }

    .guarantor-form-page .gf-select-value {
        display: block;
        flex: 1;
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .guarantor-form-page .gf-select-arrow {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 15px;
        height: 15px;
        color: var(--gf-muted);
        transition: transform .15s ease;
    }

    .guarantor-form-page .gf-select.open .gf-select-arrow {
        transform: rotate(180deg);
    }

    .guarantor-form-page .gf-select-menu {
        display: none;
        position: absolute;
        top: calc(100% + 4px);
        left: 0;
        right: 0;
        z-index: 10050;
        max-height: 260px;
        overflow-y: auto;
        overflow-x: hidden;
        padding: 4px;
        border: 1px solid var(--line, #d6dfed);
        border-radius: 7px;
        background: var(--card, #fff);
        box-shadow: none;
    }

    .guarantor-form-page .gf-select.open .gf-select-menu {
        display: block;
    }

    .guarantor-form-page .gf-select-option {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        width: 100%;
        min-height: 34px;
        padding: 7px 9px;
        border: 0;
        border-radius: 5px;
        background: transparent;
        color: var(--text, #243653);
        font-size: 11px;
        font-weight: 550;
        text-align: left;
        cursor: pointer;
        outline: none;
        box-shadow: none;
    }

    .guarantor-form-page .gf-select-option:hover,
    .guarantor-form-page .gf-select-option:focus {
        background: var(--gf-soft);
        color: var(--gf-navy);
    }

    .guarantor-form-page .gf-select-option.selected {
        background: #eef2ff;
        color: var(--gf-navy);
        font-weight: 750;
    }

    .guarantor-form-page .gf-select-option[hidden] {
        display: none !important;
    }

    .guarantor-form-page .gf-select-option-label {
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .guarantor-form-page .gf-select-check {
        display: none;
        flex-shrink: 0;
        color: var(--gf-navy);
        font-size: 12px;
        font-weight: 850;
    }

    .guarantor-form-page .gf-select-option.selected .gf-select-check {
        display: inline-flex;
    }

    .guarantor-form-page .gf-select.gf-select-disabled .gf-select-trigger {
        opacity: .55;
        cursor: not-allowed;
    }

    /* CHECKBOX PANEL */

    .guarantor-form-page #registered_guarantor {
        accent-color: var(--gf-navy);
        cursor: pointer;
    }

    .guarantor-form-page #registered_guarantor:focus {
        outline: 1px solid var(--gf-navy);
        outline-offset: 2px;
        box-shadow: none;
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
        box-shadow: none;
        outline: none;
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

    /* =========================================================
       SUCCESS / ERROR NOTIFICATION MODAL
    ========================================================= */

    .gf-notification-overlay {
        position: fixed;
        inset: 0;
        z-index: 2147483646;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(15, 23, 42, .55);
        backdrop-filter: blur(3px);
        -webkit-backdrop-filter: blur(3px);
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: opacity .2s ease, visibility .2s ease;
    }

    .gf-notification-overlay.gf-notification-open {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }

    .gf-notification-modal {
        position: relative;
        width: 100%;
        max-width: 420px;
        padding: 27px 25px 23px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #ffffff;
        color: #243653;
        text-align: center;
        box-shadow: 0 24px 70px rgba(15, 23, 42, .22);
        transform: translateY(12px) scale(.98);
        transition: transform .2s ease;
    }

    .gf-notification-open .gf-notification-modal {
        transform: translateY(0) scale(1);
    }

    .gf-notification-close {
        position: absolute;
        top: 11px;
        right: 11px;
        display: inline-flex;
        width: 30px;
        height: 30px;
        align-items: center;
        justify-content: center;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
        background: #ffffff;
        color: #64748b;
        cursor: pointer;
    }

    .gf-notification-close:hover {
        background: #f1f5f9;
        color: #1e3a8a;
    }

    .gf-notification-close svg {
        width: 16px;
        height: 16px;
    }

    .gf-notification-icon {
        display: flex;
        width: 58px;
        height: 58px;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        border: 1px solid;
        border-radius: 50%;
    }

    .gf-notification-icon svg {
        width: 29px;
        height: 29px;
    }

    .gf-notification-success .gf-notification-icon {
        color: #15803d;
        background: #f0fdf4;
        border-color: #bbf7d0;
    }

    .gf-notification-error .gf-notification-icon {
        color: #b91c1c;
        background: #fef2f2;
        border-color: #fecaca;
    }

    .gf-notification-title {
        margin: 0;
        color: #172f70;
        font-size: 17px;
        font-weight: 800;
        letter-spacing: -.025em;
    }

    .gf-notification-message {
        margin-top: 9px;
        color: #526987;
        font-size: 12px;
        font-weight: 500;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .gf-notification-errors {
        margin-top: 13px;
        padding: 11px 13px;
        border: 1px solid #fecaca;
        border-radius: 8px;
        background: #fef2f2;
        color: #991b1b;
        font-size: 11px;
        line-height: 1.6;
        text-align: left;
    }

    .gf-notification-errors ul {
        margin: 0;
        padding-left: 17px;
        list-style: disc;
    }

    .gf-notification-errors li + li {
        margin-top: 4px;
    }

    .gf-notification-button {
        display: inline-flex;
        width: 100%;
        min-height: 39px;
        align-items: center;
        justify-content: center;
        gap: 7px;
        margin-top: 21px;
        padding: 9px 15px;
        border: 1px solid #1e3a8a;
        border-radius: 8px;
        background: #1e3a8a;
        color: #ffffff;
        font-family: inherit;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease;
    }

    .gf-notification-button:hover {
        background: #172f70;
        border-color: #172f70;
    }

    .gf-notification-button svg {
        width: 15px;
        height: 15px;
    }

    /* DARK MODE */

    .dark .guarantor-form-page .gf-select-trigger {
        background: #1e293b;
        color: #e2e8f0;
        border-color: #475569;
    }

    .dark .guarantor-form-page .gf-select-trigger:hover {
        border-color: #647b9a;
    }

    .dark .guarantor-form-page .gf-select-trigger:focus,
    .dark .guarantor-form-page .gf-select.open .gf-select-trigger {
        border-color: #8eaff0;
    }

    .dark .guarantor-form-page .gf-select-menu {
        background: #172337;
        border-color: #475569;
    }

    .dark .guarantor-form-page .gf-select-option {
        background: transparent;
        color: #e2e8f0;
    }

    .dark .guarantor-form-page .gf-select-option:hover,
    .dark .guarantor-form-page .gf-select-option:focus {
        background: #24364e;
        color: #bfdbfe;
    }

    .dark .guarantor-form-page .gf-select-option.selected {
        background: #263b61;
        color: #bfdbfe;
    }

    .dark .guarantor-form-page .gf-select-check {
        color: #93c5fd;
    }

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

    /* DARK MODE NOTIFICATION */

    .dark .gf-notification-modal {
        background: #17243b;
        color: #dbe5f4;
        border-color: #354761;
        box-shadow: 0 24px 70px rgba(0, 0, 0, .5);
    }

    .dark .gf-notification-close {
        background: #1b2940;
        color: #a9bad2;
        border-color: #354761;
    }

    .dark .gf-notification-close:hover {
        background: #263852;
        color: #dbeafe;
    }

    .dark .gf-notification-success .gf-notification-icon {
        color: #bbf7d0;
        background: #052e16;
        border-color: #166534;
    }

    .dark .gf-notification-error .gf-notification-icon {
        color: #fecaca;
        background: #450a0a;
        border-color: #991b1b;
    }

    .dark .gf-notification-title {
        color: #dbeafe;
    }

    .dark .gf-notification-message {
        color: #a9bad2;
    }

    .dark .gf-notification-errors {
        color: #fecaca;
        background: #450a0a;
        border-color: #991b1b;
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

        .guarantor-form-page .gf-select-menu {
            max-height: 220px;
        }

        .gf-notification-overlay {
            padding: 15px;
        }

        .gf-notification-modal {
            padding: 25px 19px 20px;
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

    @media (prefers-reduced-motion: reduce) {
        .gf-notification-overlay,
        .gf-notification-modal {
            transition: none;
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

{{-- SUCCESS / ERROR NOTIFICATION MODAL --}}

<div
    id="gfNotificationOverlay"
    class="gf-notification-overlay {{ $gfShowNotification ? 'gf-notification-open' : '' }}"
    role="presentation"
    aria-hidden="{{ $gfShowNotification ? 'false' : 'true' }}">

    <div
        class="gf-notification-modal gf-notification-{{ $gfNotificationType }}"
        role="alertdialog"
        aria-modal="true"
        aria-labelledby="gfNotificationTitle"
        aria-describedby="gfNotificationMessage">

        <button
            type="button"
            class="gf-notification-close"
            id="gfNotificationClose"
            aria-label="Close notification">

            <i data-lucide="x"></i>

        </button>

        <div class="gf-notification-icon">

            @if($gfNotificationType === 'success')
                <i data-lucide="check-check"></i>
            @else
                <i data-lucide="alert-circle"></i>
            @endif

        </div>

        <h3 id="gfNotificationTitle" class="gf-notification-title">
            {{ $gfNotificationTitle }}
        </h3>

        <div id="gfNotificationMessage" class="gf-notification-message">
            {{ $gfNotificationMessage }}
        </div>

        @if(count($gfValidationErrors))
            <div class="gf-notification-errors">
                <ul>
                    @foreach($gfValidationErrors as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <button
            type="button"
            class="gf-notification-button"
            id="gfNotificationOkay">

            <i data-lucide="check"></i>
            <span>Okay, got it</span>

        </button>

    </div>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const page = document.querySelector('.guarantor-form-page');

    if (!page) return;

    /*
    |--------------------------------------------------------------------------
    | CUSTOM DROPDOWN INITIALIZATION
    |--------------------------------------------------------------------------
    */

    const selectWrappers = new Map();

    function closeAllDropdowns(except = null) {
        page.querySelectorAll('.gf-select.open').forEach(wrapper => {
            if (wrapper !== except) {
                wrapper.classList.remove('open');

                const trigger = wrapper.querySelector('.gf-select-trigger');

                if (trigger) {
                    trigger.setAttribute('aria-expanded', 'false');
                }
            }
        });
    }

    function refreshDropdown(select) {
        const wrapper = selectWrappers.get(select);

        if (!wrapper) return;

        const trigger = wrapper.querySelector('.gf-select-trigger');
        const valueLabel = wrapper.querySelector('.gf-select-value');
        const menu = wrapper.querySelector('.gf-select-menu');

        const selectedOption = select.options[select.selectedIndex];

        valueLabel.textContent = selectedOption
            ? selectedOption.textContent.trim()
            : '';

        trigger.title = valueLabel.textContent;

        [...menu.children].forEach(button => {
            const option = select.options[Number(button.dataset.index)];

            if (!option) return;

            button.hidden = option.hidden || option.disabled;

            button.classList.toggle(
                'selected',
                option.value === select.value
            );

            button.setAttribute(
                'aria-selected',
                option.value === select.value ? 'true' : 'false'
            );
        });
    }

    function initializeDropdown(select) {
        if (selectWrappers.has(select)) return;

        select.classList.add('gf-select-native');

        const wrapper = document.createElement('div');
        wrapper.className = 'gf-select';

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'gf-select-trigger';
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');

        const valueLabel = document.createElement('span');
        valueLabel.className = 'gf-select-value';

        const arrow = document.createElement('span');
        arrow.className = 'gf-select-arrow';

        arrow.innerHTML = `
            <svg width="14" height="14" viewBox="0 0 20 20"
                 fill="none" aria-hidden="true">
                <path d="M5 7.5L10 12.5L15 7.5"
                      stroke="currentColor"
                      stroke-width="1.7"
                      stroke-linecap="round"
                      stroke-linejoin="round"/>
            </svg>
        `;

        trigger.append(valueLabel, arrow);

        const menu = document.createElement('div');
        menu.className = 'gf-select-menu';
        menu.setAttribute('role', 'listbox');

        [...select.options].forEach((option, index) => {

            const button = document.createElement('button');

            button.type = 'button';
            button.className = 'gf-select-option';
            button.dataset.index = String(index);
            button.setAttribute('role', 'option');

            const label = document.createElement('span');
            label.className = 'gf-select-option-label';
            label.textContent = option.textContent.trim();

            const check = document.createElement('span');
            check.className = 'gf-select-check';
            check.textContent = '✓';
            check.setAttribute('aria-hidden', 'true');

            button.append(label, check);

            button.addEventListener('click', function () {

                if (option.disabled || option.hidden) return;

                select.selectedIndex = index;

                select.dispatchEvent(
                    new Event('change', { bubbles: true })
                );

                refreshDropdown(select);

                wrapper.classList.remove('open');
                trigger.setAttribute('aria-expanded', 'false');

                trigger.focus();

            });

            menu.appendChild(button);

        });

        trigger.addEventListener('click', function () {

            if (trigger.disabled) return;

            const isOpen = wrapper.classList.contains('open');

            closeAllDropdowns(wrapper);

            wrapper.classList.toggle('open', !isOpen);

            trigger.setAttribute(
                'aria-expanded',
                isOpen ? 'false' : 'true'
            );

        });

        trigger.addEventListener('keydown', function (event) {

            if (event.key === 'Escape') {
                wrapper.classList.remove('open');
                trigger.setAttribute('aria-expanded', 'false');
            }

            if (event.key === 'ArrowDown') {
                event.preventDefault();

                wrapper.classList.add('open');
                trigger.setAttribute('aria-expanded', 'true');

                const firstVisible = [...menu.children].find(
                    button => !button.hidden
                );

                firstVisible?.focus();
            }

        });

        menu.addEventListener('keydown', function (event) {

            const visibleOptions = [...menu.children].filter(
                button => !button.hidden
            );

            const currentIndex = visibleOptions.indexOf(
                document.activeElement
            );

            if (event.key === 'Escape') {
                wrapper.classList.remove('open');
                trigger.setAttribute('aria-expanded', 'false');
                trigger.focus();
                return;
            }

            if (event.key === 'ArrowDown') {
                event.preventDefault();

                visibleOptions[
                    Math.min(currentIndex + 1, visibleOptions.length - 1)
                ]?.focus();
            }

            if (event.key === 'ArrowUp') {
                event.preventDefault();

                visibleOptions[
                    Math.max(currentIndex - 1, 0)
                ]?.focus();
            }

        });

        wrapper.append(trigger, menu);

        select.insertAdjacentElement('afterend', wrapper);

        selectWrappers.set(select, wrapper);

        select.addEventListener('change', function () {
            refreshDropdown(select);
        });

        refreshDropdown(select);
    }

    page.querySelectorAll('select').forEach(initializeDropdown);

    /*
    |--------------------------------------------------------------------------
    | CLOSE DROPDOWNS ON OUTSIDE CLICK
    |--------------------------------------------------------------------------
    */

    document.addEventListener('click', function (event) {

        if (!page.contains(event.target)) {
            closeAllDropdowns();
            return;
        }

        if (!event.target.closest('.gf-select')) {
            closeAllDropdowns();
        }

    });

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {
            closeAllDropdowns();
        }

    });

    /*
    |--------------------------------------------------------------------------
    | REGISTERED GUARANTOR CHECKBOX
    |--------------------------------------------------------------------------
    */

    const checkbox = document.getElementById('registered_guarantor');
    const field = document.getElementById('registered-customer-field');
    const select = document.getElementById('registered_guarantor_id');

    if (checkbox && field && select) {

        function toggleRegisteredCustomer() {

            field.classList.toggle('hidden', !checkbox.checked);

            select.disabled = !checkbox.checked;

            const wrapper = selectWrappers.get(select);

            if (wrapper) {
                wrapper.classList.toggle(
                    'gf-select-disabled',
                    !checkbox.checked
                );

                const trigger = wrapper.querySelector('.gf-select-trigger');

                if (trigger) {
                    trigger.disabled = !checkbox.checked;
                }
            }

            if (!checkbox.checked) {
                select.value = '';

                refreshDropdown(select);
            }

        }

        checkbox.addEventListener('change', toggleRegisteredCustomer);

        toggleRegisteredCustomer();
    }

    /*
    |--------------------------------------------------------------------------
    | SUCCESS / ERROR NOTIFICATION MODAL
    |--------------------------------------------------------------------------
    */

    const overlay = document.getElementById('gfNotificationOverlay');

    if (overlay) {

        const closeButton = document.getElementById('gfNotificationClose');
        const okayButton = document.getElementById('gfNotificationOkay');

        let previousFocus = null;

        function openNotification() {
            previousFocus = document.activeElement;

            overlay.classList.add('gf-notification-open');
            overlay.setAttribute('aria-hidden', 'false');

            document.body.style.overflow = 'hidden';

            okayButton?.focus();
        }

        function closeNotification() {
            overlay.classList.remove('gf-notification-open');
            overlay.setAttribute('aria-hidden', 'true');

            document.body.style.overflow = '';

            if (previousFocus && typeof previousFocus.focus === 'function') {
                previousFocus.focus();
            }
        }

        closeButton?.addEventListener('click', closeNotification);
        okayButton?.addEventListener('click', closeNotification);

        overlay.addEventListener('click', function (event) {
            if (event.target === overlay) {
                closeNotification();
            }
        });

        document.addEventListener('keydown', function (event) {

            if (
                event.key === 'Escape' &&
                overlay.classList.contains('gf-notification-open')
            ) {
                closeNotification();
            }

        });

        @if($gfShowNotification)
            openNotification();
        @endif
    }

    /*
    |--------------------------------------------------------------------------
    | LUCIDE ICON REFRESH
    |--------------------------------------------------------------------------
    */

    if (window.lucide && typeof window.lucide.createIcons === 'function') {
        window.lucide.createIcons();
    }

});
</script>
@endpush