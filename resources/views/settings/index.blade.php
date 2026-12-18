
@extends('layouts.app')

@section('title', 'System Settings')

@section('content')

@php
    $canManageSettings = $canManageSettings ?? auth()->user()?->can('manage settings') ?? false;
    $company = $companyProfile ?? null;

    $sections = [
        'general' => [
            'title' => 'General Settings',
            'description' => 'Configure the basic application preferences.',
            'icon' => 'settings',
            'fields' => [
                'system_name' => [
                    'label' => 'System Name',
                    'type' => 'text',
                    'default' => 'LendAxis',
                    'description' => 'The application name displayed throughout the system.',
                ],
            ],
        ],
        'loans' => [
            'title' => 'Loan Settings',
            'description' => 'Configure loan application and lending preferences.',
            'icon' => 'hand-coins',
            'fields' => [
                'minimum_loan_amount' => [
                    'label' => 'Minimum Loan Amount',
                    'type' => 'number',
                    'default' => '500',
                ],
                'maximum_loan_amount' => [
                    'label' => 'Maximum Loan Amount',
                    'type' => 'number',
                    'default' => '100000',
                ],
                'default_loan_duration' => [
                    'label' => 'Default Loan Duration (Months)',
                    'type' => 'number',
                    'default' => '3',
                ],
                'allow_multiple_loans' => [
                    'label' => 'Allow Multiple Loans',
                    'type' => 'boolean',
                    'default' => false,
                    'description' => 'Allow eligible customers to apply for another loan.',
                ],
            ],
        ],
        'repayments' => [
            'title' => 'Repayment Settings',
            'description' => 'Configure repayment processing preferences.',
            'icon' => 'wallet',
            'fields' => [
                'allow_partial_repayments' => [
                    'label' => 'Allow Partial Repayments',
                    'type' => 'boolean',
                    'default' => true,
                ],
                'allow_overpayments' => [
                    'label' => 'Allow Overpayments',
                    'type' => 'boolean',
                    'default' => true,
                ],
                'auto_allocate_repayments' => [
                    'label' => 'Automatic Repayment Allocation',
                    'type' => 'boolean',
                    'default' => true,
                    'description' => 'Automatically allocate received payments to outstanding balances.',
                ],
            ],
        ],
        'organisation' => [
            'title' => 'Organisation Settings',
            'description' => 'Configure organisation-wide operational preferences.',
            'icon' => 'building-2',
            'fields' => [
                'require_customer_approval' => [
                    'label' => 'Require Customer Approval',
                    'type' => 'boolean',
                    'default' => true,
                ],
                'require_guarantor' => [
                    'label' => 'Require Guarantor',
                    'type' => 'boolean',
                    'default' => true,
                ],
            ],
        ],
        'mpesa' => [
            'title' => 'M-Pesa Integration',
            'description' => 'Manage Safaricom Daraja integration credentials.',
            'icon' => 'smartphone',
            'fields' => [
                'daraja_environment' => [
                    'label' => 'Daraja Environment',
                    'type' => 'select',
                    'default' => 'sandbox',
                    'options' => [
                        'sandbox' => 'Sandbox',
                        'production' => 'Production',
                    ],
                ],
                'daraja_consumer_key' => [
                    'label' => 'Consumer Key',
                    'type' => 'password',
                    'sensitive' => true,
                ],
                'daraja_consumer_secret' => [
                    'label' => 'Consumer Secret',
                    'type' => 'password',
                    'sensitive' => true,
                ],
                'daraja_shortcode' => [
                    'label' => 'Shortcode / PayBill Number',
                    'type' => 'text',
                ],
                'daraja_passkey' => [
                    'label' => 'Passkey',
                    'type' => 'password',
                    'sensitive' => true,
                ],
                'daraja_initiator_name' => [
                    'label' => 'Initiator Name',
                    'type' => 'text',
                ],
                'daraja_security_credential' => [
                    'label' => 'Security Credential',
                    'type' => 'password',
                    'sensitive' => true,
                ],
            ],
        ],
        'notifications' => [
            'title' => 'Notification Settings',
            'description' => 'Manage system notification preferences.',
            'icon' => 'bell',
            'fields' => [
                'enable_email_notifications' => [
                    'label' => 'Email Notifications',
                    'type' => 'boolean',
                    'default' => true,
                ],
                'enable_sms_notifications' => [
                    'label' => 'SMS Notifications',
                    'type' => 'boolean',
                    'default' => false,
                ],
                'notify_loan_approval' => [
                    'label' => 'Loan Approval Notifications',
                    'type' => 'boolean',
                    'default' => true,
                ],
                'notify_repayments' => [
                    'label' => 'Repayment Notifications',
                    'type' => 'boolean',
                    'default' => true,
                ],
            ],
        ],
        'security' => [
            'title' => 'Security Settings',
            'description' => 'Configure application security preferences.',
            'icon' => 'shield-check',
            'fields' => [
                'session_timeout' => [
                    'label' => 'Session Timeout (Minutes)',
                    'type' => 'number',
                    'default' => '30',
                ],
                'enable_login_notifications' => [
                    'label' => 'Login Notifications',
                    'type' => 'boolean',
                    'default' => false,
                ],
            ],
        ],
    ];

    $companyFields = [
        'company_name' => ['label' => 'Company Name', 'type' => 'text', 'required' => true],
        'trading_name' => ['label' => 'Trading Name', 'type' => 'text'],
        'registration_number' => ['label' => 'Registration Number', 'type' => 'text'],
        'tax_pin' => ['label' => 'KRA PIN', 'type' => 'text'],
        'business_type' => ['label' => 'Business Type', 'type' => 'text'],
        'contact_person' => ['label' => 'Contact Person', 'type' => 'text'],
        'email' => ['label' => 'Email Address', 'type' => 'email'],
        'phone' => ['label' => 'Primary Phone', 'type' => 'text'],
        'alternative_phone' => ['label' => 'Alternative Phone', 'type' => 'text'],
        'website' => ['label' => 'Website', 'type' => 'url'],
        'country' => ['label' => 'Country', 'type' => 'text'],
        'county' => ['label' => 'County', 'type' => 'text'],
        'town' => ['label' => 'Town', 'type' => 'text'],
        'physical_address' => ['label' => 'Physical Address', 'type' => 'text'],
        'postal_address' => ['label' => 'Postal Address', 'type' => 'text'],
    ];

    $companyValue = fn ($key) => old($key, $company?->{$key} ?? '');

    $inputClass = 'customer-field';
    $labelClass = 'customer-filter-label';
@endphp

<style>
    .settings-page {
        --settings-navy: #1e3a8a;
        --settings-navy-hover: #172f70;
        --settings-radius: 8px;
    }

    .settings-page .settings-card {
        background: var(--card, #fff);
        border: 1px solid var(--line);
        border-radius: var(--settings-radius);
        overflow: hidden;
    }

    .settings-page button,
    .settings-page a,
    .settings-page input,
    .settings-page select,
    .settings-page textarea {
        border-radius: 8px;
    }

    .settings-page .settings-header {
        padding: 17px 19px;
        border-bottom: 1px solid var(--line);
    }

    .settings-page .settings-heading {
        font-size: 14px;
        font-weight: 800;
        color: var(--text);
    }

    .settings-page .settings-description {
        margin-top: 3px;
        font-size: 11px;
        color: var(--muted);
        line-height: 1.5;
    }

    .settings-page .settings-icon {
        width: 37px;
        height: 37px;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: #e4eaf6;
        color: #1e3a8a;
    }

    .settings-page .settings-body {
        padding: 19px;
    }

    .settings-page .settings-label {
        display: block;
        margin-bottom: 6px;
        font-size: 11px;
        font-weight: 700;
        color: var(--muted);
    }

    .settings-page .settings-field {
        width: 100%;
        min-width: 0;
        min-height: 38px;
        padding: 8px 11px;
        border: 1px solid var(--line);
        border-radius: 8px;
        background: var(--card, #fff);
        color: var(--text, inherit);
        font-size: 12px;
        font-weight: 500;
        outline: none;
        box-shadow: none;
        transition: border-color .15s ease;
    }

    .settings-page .settings-field::placeholder {
        color: var(--muted);
        opacity: .8;
        font-weight: 400;
    }

    .settings-page .settings-field:focus {
        border: 1.5px solid var(--settings-navy) !important;
        outline: none !important;
        box-shadow: none !important;
    }

    .settings-page .settings-field:disabled {
        opacity: .65;
        cursor: not-allowed;
    }

    .settings-page .settings-field-error {
        margin-top: 5px;
        color: #dc2626;
        font-size: 11px;
    }

    .settings-page .settings-button {
        min-height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 0 15px;
        border: 1px solid transparent;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
        text-decoration: none;
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease;
    }

    .settings-page .settings-button-primary {
        background: var(--settings-navy);
        border-color: var(--settings-navy);
        color: #fff;
    }

    .settings-page .settings-button-primary:hover {
        background: var(--settings-navy-hover);
        border-color: var(--settings-navy-hover);
    }

    .settings-page .settings-button-secondary {
        background: var(--card, #fff);
        border-color: var(--line);
        color: var(--text);
    }

    .settings-page .settings-button-secondary:hover {
        background: var(--bg);
    }

    .settings-page .settings-navigation {
        display: flex;
        flex-direction: column;
        gap: 3px;
        padding: 9px;
    }

    .settings-page .settings-nav-link {
        display: flex;
        align-items: center;
        gap: 10px;
        min-height: 39px;
        padding: 9px 11px;
        border-radius: 8px;
        color: var(--text);
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        transition: background .15s ease, color .15s ease;
    }

    .settings-page .settings-nav-link:hover,
    .settings-page .settings-nav-link.active {
        background: #e4eaf6;
        color: #1e3a8a;
    }

    .settings-page .settings-nav-link i {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    .settings-page .settings-section-divider {
        border-top: 1px solid var(--line);
        margin: 16px 0;
    }

    .settings-page .settings-toggle-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        min-height: 57px;
        padding: 11px 13px;
        border: 1px solid var(--line);
        border-radius: 8px;
        background: var(--card, #fff);
    }

    .settings-page .settings-toggle-title {
        font-size: 12px;
        font-weight: 700;
        color: var(--text);
    }

    .settings-page .settings-toggle-description {
        margin-top: 3px;
        font-size: 10px;
        line-height: 1.5;
        color: var(--muted);
    }

    .settings-page .settings-toggle {
        width: 17px;
        height: 17px;
        flex-shrink: 0;
        accent-color: #1e3a8a;
        cursor: pointer;
    }

    .settings-page .settings-logo-preview {
        width: 70px;
        height: 70px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border: 1px solid var(--line);
        border-radius: 8px;
        background: var(--bg);
    }

    .settings-page .settings-logo-preview img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .settings-page .settings-logo-upload {
        display: block;
        width: 100%;
        max-width: 380px;
        font-size: 11px;
        color: var(--muted);
    }

    .settings-page .settings-logo-upload::file-selector-button {
        margin-right: 10px;
        padding: 8px 12px;
        border: 0;
        border-radius: 8px;
        background: #e4eaf6;
        color: #1e3a8a;
        font-size: 10px;
        font-weight: 700;
        cursor: pointer;
    }

    .settings-page .settings-notice {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        padding: 11px 13px;
        border: 1px solid #cbd5e8;
        border-radius: 8px;
        background: #f3f6fc;
        color: #334b70;
        font-size: 11px;
        line-height: 1.5;
    }

    .settings-page .settings-notice i {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    .settings-page .settings-access {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 9px;
        border: 1px solid var(--line);
        border-radius: 8px;
        background: var(--bg);
        color: var(--muted);
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .settings-page .settings-access.admin {
        background: #e4eaf6;
        border-color: #cbd5e8;
        color: #1e3a8a;
    }

    .settings-page .settings-section-content {
        scroll-margin-top: 20px;
    }

    [x-cloak] {
        display: none !important;
    }

    /* DARK MODE */

    .dark .settings-page .settings-icon {
        background: #172b50;
        color: #bfdbfe;
    }

    .dark .settings-page .settings-nav-link {
        color: var(--text, #f4f4f5);
    }

    .dark .settings-page .settings-nav-link:hover,
    .dark .settings-page .settings-nav-link.active {
        background: #172b50;
        color: #bfdbfe;
    }

    .dark .settings-page .settings-field {
        background: var(--card, #18181b);
        color: var(--text, #f4f4f5);
    }

    .dark .settings-page .settings-field:disabled {
        background: #202f49;
    }

    .dark .settings-page .settings-toggle-row {
        background: #1b2940;
    }

    .dark .settings-page .settings-notice {
        background: #172b50;
        border-color: #30496f;
        color: #dbeafe;
    }

    .dark .settings-page .settings-access.admin {
        background: #172b50;
        border-color: #30496f;
        color: #bfdbfe;
    }

    .dark .settings-page .settings-logo-upload::file-selector-button {
        background: #172b50;
        color: #bfdbfe;
    }

    /* RESPONSIVE */

    @media (max-width: 1023px) {
        .settings-page .settings-layout {
            grid-template-columns: minmax(0, 1fr);
        }

        .settings-page .settings-sidebar {
            position: static;
        }

        .settings-page .settings-navigation {
            flex-direction: row;
            overflow-x: auto;
            scrollbar-width: thin;
        }

        .settings-page .settings-nav-link {
            flex: 0 0 auto;
        }
    }

    @media (max-width: 640px) {
        .settings-page .settings-body {
            padding: 14px;
        }

        .settings-page .settings-header {
            padding: 13px 14px;
        }

        .settings-page .settings-actions {
            display: grid;
            grid-template-columns: 1fr;
        }

        .settings-page .settings-button {
            width: 100%;
        }

        .settings-page .settings-navigation {
            padding: 8px;
        }

        .settings-page .settings-nav-link {
            padding: 9px 10px;
            font-size: 10px;
        }

        .settings-page .settings-access {
            align-self: flex-start;
        }
    }
</style>

<div class="settings-page space-y-5">

    {{-- PAGE HEADER --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="mb-1 flex items-center gap-2 text-[11px] font-semibold text-[var(--muted)]">
                <span>Administration</span>
                <i data-lucide="chevron-right" class="h-3 w-3"></i>
                <span style="color:#1e3a8a">Settings</span>
            </div>

            <h1 class="text-xl font-extrabold tracking-tight" style="color:var(--text)">
                System Settings
            </h1>

            <p class="mt-1 text-xs" style="color:var(--muted)">
                Manage company information and application configuration.
            </p>
        </div>

        <div class="settings-access {{ $canManageSettings ? 'admin' : '' }}">
            <i data-lucide="{{ $canManageSettings ? 'shield-check' : 'eye' }}" class="h-4 w-4"></i>
            {{ $canManageSettings ? 'Administrator Access' : 'Read Only Access' }}
        </div>
    </div>

    {{-- SUCCESS / ERROR MESSAGES --}}
    @if(session('success'))
        <div class="flex items-start gap-2 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-xs font-semibold text-green-800 dark:border-green-900 dark:bg-green-950/40 dark:text-green-300">
            <i data-lucide="check-circle" class="h-4 w-4 shrink-0"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="flex items-start gap-2 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-xs font-semibold text-red-800 dark:border-red-900 dark:bg-red-950/40 dark:text-red-300">
            <i data-lucide="alert-circle" class="h-4 w-4 shrink-0"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-800 dark:border-red-900 dark:bg-red-950/40 dark:text-red-300">
            <div class="mb-2 flex items-center gap-2 font-bold">
                <i data-lucide="alert-triangle" class="h-4 w-4"></i>
                Please correct the following errors.
            </div>
            <ul class="list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="settings-layout grid grid-cols-1 items-start gap-5 lg:grid-cols-[230px_minmax(0,1fr)]">

        {{-- SETTINGS NAVIGATION --}}
        <aside class="settings-sidebar settings-card lg:sticky lg:top-5">

            <div class="settings-header">
                <h2 class="settings-heading">Configuration</h2>
                <p class="settings-description">Select a settings category.</p>
            </div>

            <nav class="settings-navigation" aria-label="Settings navigation">

                <a href="#company-profile" class="settings-nav-link">
                    <i data-lucide="building-2"></i>
                    Company Profile
                </a>

                @foreach($sections as $group => $section)
                    <a href="#settings-{{ $group }}" class="settings-nav-link">
                        <i data-lucide="{{ $section['icon'] }}"></i>
                        {{ $section['title'] }}
                    </a>
                @endforeach

            </nav>

            <div class="hidden border-t p-3 lg:block" style="border-color:var(--line)">
                <div class="flex items-start gap-2 text-[10px] leading-5" style="color:var(--muted)">
                    <i data-lucide="info" class="mt-0.5 h-4 w-4 shrink-0"></i>
                    <span>Configuration changes may affect system operations.</span>
                </div>
            </div>

        </aside>

        {{-- MAIN CONTENT --}}
        <main class="min-w-0 space-y-5">

            {{-- COMPANY PROFILE --}}
            <section id="company-profile" class="settings-section-content settings-card">

                <div class="settings-header flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-3">
                        <div class="settings-icon">
                            <i data-lucide="building-2" class="h-5 w-5"></i>
                        </div>
                        <div>
                            <h2 class="settings-heading">Company Profile</h2>
                            <p class="settings-description">Official organisation and contact information.</p>
                        </div>
                    </div>

                    @if(!$canManageSettings)
                        <span class="settings-access">
                            <i data-lucide="lock" class="h-3.5 w-3.5"></i>
                            Read Only
                        </span>
                    @endif
                </div>

                <form method="POST"
                      action="{{ route('settings.company-profile.update') }}"
                      enctype="multipart/form-data"
                      class="settings-body space-y-5">

                    @csrf
                    @method('PUT')

                    {{-- COMPANY LOGO --}}
                    <div>
                        <h3 class="mb-3 text-xs font-extrabold" style="color:var(--text)">
                            Company Branding
                        </h3>

                        <div class="flex flex-col gap-4 rounded-lg border p-3 sm:flex-row sm:items-center"
                             style="border-color:var(--line)">

                            <div class="settings-logo-preview">
                                @if($company?->logo)
                                    <img src="{{ asset('storage/' . $company->logo) }}" alt="Company logo">
                                @else
                                    <i data-lucide="image" class="h-7 w-7" style="color:var(--muted)"></i>
                                @endif
                            </div>

                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-bold" style="color:var(--text)">Company Logo</p>
                                <p class="mt-1 text-[10px]" style="color:var(--muted)">
                                    Upload your company logo in PNG, JPG or WEBP format.
                                </p>

                                <input type="file"
                                       name="logo"
                                       accept="image/png,image/jpeg,image/webp"
                                       {{ !$canManageSettings ? 'disabled' : '' }}
                                       class="settings-logo-upload mt-3">

                                @error('logo')
                                    <p class="settings-field-error">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </div>

                    <div class="settings-section-divider"></div>

                    {{-- BUSINESS INFORMATION --}}
                    <div>
                        <h3 class="mb-3 text-xs font-extrabold" style="color:var(--text)">
                            Business Information
                        </h3>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                            @foreach($companyFields as $key => $field)
                                <div>
                                    <label for="company_{{ $key }}" class="settings-label">
                                        {{ $field['label'] }}
                                        @if($field['required'] ?? false)
                                            <span class="text-red-500">*</span>
                                        @endif
                                    </label>

                                    <input id="company_{{ $key }}"
                                           name="{{ $key }}"
                                           type="{{ $field['type'] }}"
                                           value="{{ $companyValue($key) }}"
                                           {{ ($field['required'] ?? false) ? 'required' : '' }}
                                           {{ !$canManageSettings ? 'disabled' : '' }}
                                           class="settings-field">

                                    @error($key)
                                        <p class="settings-field-error">{{ $message }}</p>
                                    @enderror
                                </div>
                            @endforeach

                        </div>

                        <div class="mt-4">
                            <label for="description" class="settings-label">Company Description</label>
                            <textarea id="description"
                                      name="description"
                                      rows="3"
                                      {{ !$canManageSettings ? 'disabled' : '' }}
                                      class="settings-field"
                                      placeholder="Briefly describe your organisation...">{{ old('description', $company?->description ?? '') }}</textarea>

                            @error('description')
                                <p class="settings-field-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="settings-section-divider"></div>

                    {{-- REGIONAL PREFERENCES --}}
                    <div>
                        <h3 class="mb-3 text-xs font-extrabold" style="color:var(--text)">
                            Regional and Financial Preferences
                        </h3>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                            <div>
                                <label for="currency" class="settings-label">Currency</label>
                                <select id="currency"
                                        name="currency"
                                        {{ !$canManageSettings ? 'disabled' : '' }}
                                        class="settings-field">
                                    <option value="KES" @selected(old('currency', $company?->currency ?? 'KES') === 'KES')>
                                        KES - Kenyan Shilling
                                    </option>
                                </select>
                                @error('currency')
                                    <p class="settings-field-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="timezone" class="settings-label">Timezone</label>
                                <select id="timezone"
                                        name="timezone"
                                        {{ !$canManageSettings ? 'disabled' : '' }}
                                        class="settings-field">
                                    @foreach(timezone_identifiers_list() as $timezone)
                                        <option value="{{ $timezone }}"
                                            @selected(old('timezone', $company?->timezone ?? 'Africa/Nairobi') === $timezone)>
                                            {{ $timezone }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('timezone')
                                    <p class="settings-field-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="date_format" class="settings-label">Date Format</label>
                                <select id="date_format"
                                        name="date_format"
                                        {{ !$canManageSettings ? 'disabled' : '' }}
                                        class="settings-field">
                                    @foreach([
                                        'd/m/Y' => 'DD/MM/YYYY',
                                        'Y-m-d' => 'YYYY-MM-DD',
                                        'm/d/Y' => 'MM/DD/YYYY',
                                        'd M Y' => 'DD Mon YYYY',
                                    ] as $value => $label)
                                        <option value="{{ $value }}"
                                            @selected(old('date_format', $company?->date_format ?? 'd/m/Y') === $value)>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('date_format')
                                    <p class="settings-field-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="financial_year_start" class="settings-label">Financial Year Start</label>
                                <input id="financial_year_start"
                                       name="financial_year_start"
                                       type="text"
                                       placeholder="01-01 (MM-DD)"
                                       value="{{ old('financial_year_start', $company?->financial_year_start ?? '01-01') }}"
                                       {{ !$canManageSettings ? 'disabled' : '' }}
                                       class="settings-field">
                                <p class="mt-1 text-[10px]" style="color:var(--muted)">Format: MM-DD</p>
                                @error('financial_year_start')
                                    <p class="settings-field-error">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </div>

                    @if($canManageSettings)
                        <div class="settings-section-divider"></div>

                        <div class="settings-actions flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                            <button type="reset" class="settings-button settings-button-secondary">
                                <i data-lucide="rotate-ccw" class="h-4 w-4"></i>
                                Reset
                            </button>

                            <button type="submit" class="settings-button settings-button-primary">
                                <i data-lucide="save" class="h-4 w-4"></i>
                                Save Company Profile
                            </button>
                        </div>
                    @endif

                </form>
            </section>

            {{-- OTHER SETTINGS --}}
            @foreach($sections as $group => $section)

                <section id="settings-{{ $group }}" class="settings-section-content settings-card">

                    <div class="settings-header flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                        <div class="flex items-center gap-3">
                            <div class="settings-icon">
                                <i data-lucide="{{ $section['icon'] }}" class="h-5 w-5"></i>
                            </div>

                            <div>
                                <h2 class="settings-heading">{{ $section['title'] }}</h2>
                                <p class="settings-description">{{ $section['description'] }}</p>
                            </div>
                        </div>

                        @if(!$canManageSettings)
                            <span class="settings-access">
                                <i data-lucide="lock" class="h-3.5 w-3.5"></i>
                                Read Only
                            </span>
                        @endif

                    </div>

                    <form method="POST"
                          action="{{ route('settings.update', $group) }}"
                          class="settings-body">

                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                            @foreach($section['fields'] as $key => $field)

                                @php
                                    $type = $field['type'] ?? 'text';
                                    $value = $settings[$group][$key] ?? ($field['default'] ?? '');
                                    $sensitive = $field['sensitive'] ?? false;
                                @endphp

                                <div class="{{ $type === 'boolean' ? 'md:col-span-2' : '' }}">

                                    @if($type === 'boolean')

                                        <label class="settings-toggle-row">

                                            <span class="min-w-0">
                                                <span class="settings-toggle-title">
                                                    {{ $field['label'] }}
                                                </span>

                                                @if(!empty($field['description']))
                                                    <span class="settings-toggle-description block">
                                                        {{ $field['description'] }}
                                                    </span>
                                                @endif
                                            </span>

                                            <span class="flex shrink-0 items-center">
                                                @if($canManageSettings)
                                                    <input type="hidden" name="{{ $key }}" value="0">
                                                @endif

                                                <input type="checkbox"
                                                       name="{{ $key }}"
                                                       value="1"
                                                       @checked((bool) old($key, $value))
                                                       {{ !$canManageSettings ? 'disabled' : '' }}
                                                       class="settings-toggle">
                                            </span>

                                        </label>

                                    @else

                                        <label for="setting_{{ $key }}" class="settings-label">
                                            {{ $field['label'] }}
                                        </label>

                                        @if($type === 'select')

                                            <select id="setting_{{ $key }}"
                                                    name="{{ $key }}"
                                                    {{ !$canManageSettings ? 'disabled' : '' }}
                                                    class="settings-field">

                                                @foreach(($field['options'] ?? []) as $optionValue => $optionLabel)
                                                    <option value="{{ $optionValue }}"
                                                        @selected(old($key, $value) == $optionValue)>
                                                        {{ $optionLabel }}
                                                    </option>
                                                @endforeach

                                            </select>

                                        @elseif($type === 'textarea')

                                            <textarea id="setting_{{ $key }}"
                                                      name="{{ $key }}"
                                                      rows="3"
                                                      {{ !$canManageSettings ? 'disabled' : '' }}
                                                      class="settings-field">{{ old($key, $value) }}</textarea>

                                        @else

                                            <input id="setting_{{ $key }}"
                                                   name="{{ $key }}"
                                                   type="{{ $type }}"
                                                   value="{{ $sensitive ? '' : old($key, $value) }}"
                                                   placeholder="{{ $sensitive ? 'Leave blank to keep existing credential' : ($field['placeholder'] ?? '') }}"
                                                   {{ !$canManageSettings ? 'disabled' : '' }}
                                                   class="settings-field">

                                        @endif

                                        @if($sensitive)
                                            <p class="mt-1 flex items-center gap-1 text-[10px]" style="color:var(--muted)">
                                                <i data-lucide="lock" class="h-3 w-3"></i>
                                                Stored securely. Leave blank to retain the existing credential.
                                            </p>
                                        @endif

                                        @error($key)
                                            <p class="settings-field-error">{{ $message }}</p>
                                        @enderror

                                    @endif

                                </div>

                            @endforeach

                        </div>

                        @if($canManageSettings)

                            <div class="settings-section-divider"></div>

                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                                <p class="text-[10px]" style="color:var(--muted)">
                                    Review your changes before saving.
                                </p>

                                <button type="submit" class="settings-button settings-button-primary">
                                    <i data-lucide="save" class="h-4 w-4"></i>
                                    Save Changes
                                </button>

                            </div>

                        @else

                            <div class="settings-section-divider"></div>

                            <div class="flex items-center gap-2 text-[10px]" style="color:var(--muted)">
                                <i data-lucide="lock" class="h-4 w-4"></i>
                                You have read-only access to these settings.
                            </div>

                        @endif

                    </form>
                </section>

            @endforeach

            {{-- INFORMATION NOTICE --}}
            <div class="settings-notice">
                <i data-lucide="info"></i>
                <span>
                    Sensitive integration credentials are stored securely and are never displayed in plain text.
                    Only authorised administrators can modify system settings.
                </span>
            </div>

        </main>
    </div>
</div>

@endsection
