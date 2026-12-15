@extends('layouts.app')

@section('title', 'Customer Profile')

@section('content')

@php
    $customerName = collect([
        $customer->first_name,
        $customer->middle_name,
        $customer->last_name,
    ])->filter(fn ($name) => filled($name))->implode(' ');

    $businesses = $customer->businesses ?? collect();
    $nextOfKinRecords = $customer->nextOfKin ?? collect();
    $guarantors = $customer->guarantors ?? collect();
    $documents = $customer->documents ?? collect();

    $isBlacklisted = (bool) $customer->blacklisted;
    $isActive = (bool) $customer->is_active;

    $customerStatusClass = $isBlacklisted
        ? 'lr-status-rejected'
        : ($isActive ? 'lr-status-approved' : 'lr-status-neutral');
@endphp

<style>
    /* =========================================
       LENDAXIS - CUSTOMER PROFILE
       MATCHED TO LOAN APPLICATION DETAILS
    ========================================= */

    .customer-profile {
        --lr-navy: #1e3a8a;
        --lr-navy-dark: #172f70;
        --lr-border: #dbe3ef;
        --lr-muted: #64748b;
        --lr-text: #1e293b;
        --lr-surface: #ffffff;
        --lr-soft: #f8fafc;
        --lr-icon-bg: #eff4ff;

        width: 100%;
        color: var(--lr-text);
    }

    .dark .customer-profile {
        --lr-border: #334155;
        --lr-muted: #94a3b8;
        --lr-text: #e2e8f0;
        --lr-surface: #111c31;
        --lr-soft: #17243a;
        --lr-icon-bg: #1e3152;
    }

    .customer-profile *,
    .customer-profile *::before,
    .customer-profile *::after {
        box-sizing: border-box;
    }

    /* Cards */

    .customer-profile .lr-card {
        min-width: 0;
        background: var(--lr-surface);
        border: 1px solid var(--lr-border);
        border-radius: 9px;
        box-shadow: none;
    }

    .customer-profile .lr-section {
        padding: 19px;
    }

    /* Page heading */

    .customer-profile .lr-heading {
        color: var(--lr-text);
        font-size: 22px;
        line-height: 1.3;
        font-weight: 800;
        letter-spacing: -.025em;
    }

    .customer-profile .lr-section-title {
        color: var(--lr-text);
        font-size: 14px;
        font-weight: 850;
        line-height: 1.4;
    }

    .customer-profile .lr-muted {
        color: var(--lr-muted);
    }

    /* Section headings */

    .customer-profile .lr-section-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 18px;
        padding-bottom: 13px;
        border-bottom: 1px solid var(--lr-border);
    }

    .customer-profile .lr-section-icon {
        display: flex;
        width: 31px;
        height: 31px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--lr-border);
        border-radius: 7px;
        background: var(--lr-icon-bg);
        color: var(--lr-navy);
    }

    .dark .customer-profile .lr-section-icon {
        color: #bfdbfe;
    }

    /* Detail fields - matched to las-detail */

    .customer-profile .lr-field {
        min-width: 0;
        padding: 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #f8fafc;
    }

    .dark .customer-profile .lr-field {
        border-color: #334155;
        background: #17243a;
    }

    .customer-profile .lr-field-label {
        color: var(--lr-muted);
        font-size: 10px;
        font-weight: 800;
        line-height: 1.4;
        letter-spacing: .055em;
        text-transform: uppercase;
    }

    .customer-profile .lr-field-value {
        margin-top: 5px;
        color: var(--lr-text);
        font-size: 13px;
        font-weight: 750;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .customer-profile .lr-field-normal {
        margin-top: 5px;
        color: var(--lr-text);
        font-size: 12px;
        font-weight: 500;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    /* Status badges */

    .customer-profile .lr-status {
        display: inline-flex;
        width: fit-content;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 6px 10px;
        border: 1px solid transparent;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 800;
        line-height: 1.3;
        white-space: nowrap;
    }

    .customer-profile .lr-status-approved {
        color: #166534;
        background: #f0fdf4;
        border-color: #bbf7d0;
    }

    .customer-profile .lr-status-rejected {
        color: #b91c1c;
        background: #fef2f2;
        border-color: #fecaca;
    }

    .customer-profile .lr-status-neutral {
        color: #475569;
        background: #f1f5f9;
        border-color: #cbd5e1;
    }

    .customer-profile .lr-status-pending {
        color: #92400e;
        background: #fffbeb;
        border-color: #fde68a;
    }

    .dark .customer-profile .lr-status-approved {
        background: #052e16;
        color: #86efac;
        border-color: #166534;
    }

    .dark .customer-profile .lr-status-rejected {
        background: #450a0a;
        color: #fca5a5;
        border-color: #991b1b;
    }

    .dark .customer-profile .lr-status-neutral {
        background: #334155;
        color: #cbd5e1;
        border-color: #475569;
    }

    .dark .customer-profile .lr-status-pending {
        background: #451a03;
        color: #fcd34d;
        border-color: #92400e;
    }

    /* Subpanels */

    .customer-profile .lr-subpanel {
        min-width: 0;
        padding: 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: var(--lr-soft);
    }

    .dark .customer-profile .lr-subpanel {
        border-color: #334155;
    }

    /* Buttons */

    .customer-profile .lr-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: var(--lr-muted);
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: color .15s ease;
    }

    .customer-profile .lr-back:hover {
        color: var(--lr-navy);
    }

    .dark .customer-profile .lr-back:hover {
        color: #93c5fd;
    }

    .customer-profile .lr-btn {
        display: inline-flex;
        min-height: 38px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 9px 13px;
        border: 1px solid var(--lr-border);
        border-radius: 6px;
        background: var(--lr-surface);
        color: var(--lr-text);
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
        white-space: nowrap;
        transition: background .15s ease, border-color .15s ease;
    }

    .customer-profile .lr-btn:hover {
        background: var(--lr-soft);
        border-color: #94a3b8;
    }

    .customer-profile .lr-btn-primary {
        background: var(--lr-navy);
        border-color: var(--lr-navy);
        color: #ffffff;
    }

    .customer-profile .lr-btn-primary:hover {
        background: var(--lr-navy-dark);
        border-color: var(--lr-navy-dark);
        color: #ffffff;
    }

    /* Alerts */

    .customer-profile .lr-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 13px 15px;
        border: 1px solid #bbf7d0;
        border-radius: 7px;
        background: #f0fdf4;
        color: #166534;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.6;
    }

    .dark .customer-profile .lr-alert {
        background: #052e16;
        border-color: #166534;
        color: #86efac;
    }

    /* Assignment rows */

    .customer-profile .lr-list-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 14px;
        padding: 11px 0;
        border-bottom: 1px solid var(--lr-border);
    }

    .customer-profile .lr-list-row:first-child {
        padding-top: 0;
    }

    .customer-profile .lr-list-row:last-child {
        padding-bottom: 0;
        border-bottom: 0;
    }

    /* Empty states */

    .customer-profile .lr-empty {
        padding: 27px 15px;
        border: 1px dashed var(--lr-border);
        border-radius: 7px;
        background: var(--lr-soft);
        text-align: center;
    }

    .customer-profile .lr-empty-icon {
        display: flex;
        width: 42px;
        height: 42px;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        border: 1px solid var(--lr-border);
        border-radius: 7px;
        background: var(--lr-surface);
        color: var(--lr-muted);
    }

    /* Business cards */

    .customer-profile .lr-business {
        padding: 16px;
        border: 1px solid var(--lr-border);
        border-radius: 8px;
        background: var(--lr-surface);
    }

    .customer-profile .lr-business-title {
        color: var(--lr-text);
        font-size: 13px;
        font-weight: 800;
    }

    .customer-profile .lr-business-meta {
        margin-top: 4px;
        color: var(--lr-muted);
        font-size: 11px;
    }

    /* Documents */

    .customer-profile .lr-document {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid var(--lr-border);
    }

    .customer-profile .lr-document:last-child {
        border-bottom: 0;
    }

    .customer-profile .lr-document-icon {
        display: flex;
        width: 35px;
        height: 35px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--lr-border);
        border-radius: 7px;
        background: var(--lr-soft);
        color: var(--lr-navy);
    }

    .dark .customer-profile .lr-document-icon {
        color: #bfdbfe;
    }

    .customer-profile .lr-highlight {
        color: var(--lr-navy);
    }

    .dark .customer-profile .lr-highlight {
        color: #93c5fd;
    }

    /* =========================================
       CUSTOMER SUMMARY LAYOUT
    ========================================= */

    .customer-profile .lr-summary-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(230px, 290px);
        align-items: start;
        gap: 22px;
    }

    .customer-profile .lr-summary-identity {
        display: flex;
        min-width: 0;
        align-items: center;
        gap: 16px;
    }

    .customer-profile .lr-summary-identity-content {
        display: flex;
        min-width: 0;
        flex: 1 1 auto;
        align-items: center;
        gap: 16px;
    }

    .customer-profile .lr-summary-mobile-edit {
        display: none;
    }

    .customer-profile .lr-summary-desktop-edit {
        display: flex;
    }

    .customer-profile .lr-summary-avatar {
        display: flex;
        width: 56px;
        height: 56px;
        flex: 0 0 56px;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--lr-border);
        border-radius: 8px;
        background: var(--lr-icon-bg);
        color: var(--lr-navy);
    }

    .dark .customer-profile .lr-summary-avatar {
        color: #bfdbfe;
    }

    .customer-profile .lr-summary-side {
        display: flex;
        min-width: 0;
        flex-direction: column;
        align-items: stretch;
        gap: 13px;
    }

    .customer-profile .lr-summary-edit-row {
        display: flex;
        justify-content: flex-end;
        width: 100%;
    }

    .customer-profile .lr-summary-meta {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
        width: 100%;
        padding-top: 12px;
        border-top: 1px solid var(--lr-border);
    }

    .customer-profile .lr-summary-meta-item {
        min-width: 0;
    }

    .customer-profile .lr-summary-meta-item .lr-field-value {
        overflow-wrap: anywhere;
    }

    /* Responsive */

    @media (max-width: 768px) {
        .customer-profile .lr-section {
            padding: 15px;
        }

        .customer-profile .lr-summary-layout {
            grid-template-columns: minmax(0, 1fr) minmax(215px, 250px);
            gap: 16px;
        }
    }

    @media (max-width: 640px) {
        .customer-profile .lr-summary-layout {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .customer-profile .lr-summary-identity {
            display: flex;
            width: 100%;
            min-width: 0;
            align-items: center;
            gap: 10px;
        }

        .customer-profile .lr-summary-identity-content {
            flex: 1 1 auto;
            min-width: 0;
            align-items: center;
            gap: 10px;
        }

        .customer-profile .lr-summary-avatar {
            width: 43px;
            height: 43px;
            flex-basis: 43px;
        }

        .customer-profile .lr-summary-mobile-edit {
            display: flex;
            flex: 0 0 auto;
            margin-left: auto;
            align-items: center;
            justify-content: flex-end;
        }

        .customer-profile .lr-summary-mobile-edit .lr-btn {
            min-height: 35px;
            padding: 8px 10px;
            font-size: 10px;
        }

        .customer-profile .lr-summary-desktop-edit {
            display: none;
        }

        .customer-profile .lr-summary-side {
            width: 100%;
            gap: 10px;
        }

        .customer-profile .lr-summary-meta {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            padding-top: 11px;
        }

        .customer-profile .lr-heading {
            font-size: 20px;
        }

        .customer-profile .lr-section-heading {
            margin-bottom: 15px;
        }

        .customer-profile .lr-list-row {
            gap: 10px;
        }
    }

    @media (max-width: 380px) {
        .customer-profile .lr-summary-identity {
            gap: 8px;
        }

        .customer-profile .lr-summary-identity-content {
            gap: 8px;
        }

        .customer-profile .lr-summary-avatar {
            width: 38px;
            height: 38px;
            flex-basis: 38px;
        }

        .customer-profile .lr-summary-mobile-edit .lr-btn {
            min-height: 33px;
            padding: 7px 8px;
            font-size: 9px;
        }

        .customer-profile .lr-summary-meta {
            gap: 8px;
        }

        .customer-profile .lr-summary-meta-item .lr-field-value {
            font-size: 12px;
        }
    }
</style>

<div class="customer-profile mx-auto max-w-7xl space-y-5">

    {{-- FLASH MESSAGE --}}
    @if(session('success'))
        <div class="lr-alert">
            <i data-lucide="check-circle" class="mt-0.5 h-4 w-4 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- CUSTOMER SUMMARY --}}
    <section class="lr-card lr-section">
        <div class="lr-summary-layout">

            {{-- Customer identity and status --}}
            <div class="lr-summary-identity">
                <div class="lr-summary-identity-content">
                    <div class="lr-summary-avatar">
                        <i data-lucide="user-round" class="h-7 w-7"></i>
                    </div>

                    <div class="min-w-0">
                        <h2 class="text-lg font-extrabold leading-tight" style="color:var(--lr-text)">
                            {{ $customerName ?: 'Unnamed customer' }}
                        </h2>

                        <p class="lr-muted mt-1 text-xs font-semibold">
                            {{ $customer->customer_number ?? 'No customer number' }}
                        </p>

                        <div class="mt-3 flex flex-wrap items-center gap-2">
                            @if($isBlacklisted)
                                <span class="lr-status lr-status-rejected">
                                    <i data-lucide="shield-alert" class="h-3.5 w-3.5"></i>
                                    Blacklisted
                                </span>
                            @elseif($isActive)
                                <span class="lr-status lr-status-approved">
                                    <i data-lucide="check-circle" class="h-3.5 w-3.5"></i>
                                    Active
                                </span>
                            @else
                                <span class="lr-status lr-status-neutral">
                                    <i data-lucide="minus-circle" class="h-3.5 w-3.5"></i>
                                    Inactive
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                @can('edit customers')
                    <div class="lr-summary-mobile-edit">
                        <a href="{{ route('customers.edit', $customer) }}"
                           class="lr-btn lr-btn-primary">
                            <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                            Edit
                        </a>
                    </div>
                @endcan
            </div>

            {{-- Desktop edit button; registration details remain below it --}}
            <div class="lr-summary-side">
                @can('edit customers')
                    <div class="lr-summary-edit-row lr-summary-desktop-edit">
                        <a href="{{ route('customers.edit', $customer) }}"
                           class="lr-btn lr-btn-primary">
                            <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                            Edit customer
                        </a>
                    </div>
                @endcan

                <div class="lr-summary-meta">
                    <div class="lr-summary-meta-item">
                        <p class="lr-field-label">Registered on</p>
                        <p class="lr-field-value">
                            {{ $customer->created_at?->format('d M Y') ?? '—' }}
                        </p>
                    </div>

                    <div class="lr-summary-meta-item">
                        <p class="lr-field-label">Branch</p>
                        <p class="lr-field-value">
                            {{ $customer->branch?->name ?? 'Not assigned' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- PERSONAL AND CONTACT INFORMATION --}}
    <div class="grid grid-cols-1 items-start gap-5 lg:grid-cols-3">

        {{-- PERSONAL INFORMATION --}}
        <section class="lr-card lr-section lg:col-span-2">
            <div class="lr-section-heading">
                <div class="lr-section-icon">
                    <i data-lucide="user-round" class="h-4 w-4"></i>
                </div>

                <div>
                    <h2 class="lr-section-title">Personal information</h2>
                    <p class="lr-muted mt-1 text-[11px]">
                        Personal identification details
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                @foreach([
                    'First name' => $customer->first_name,
                    'Middle name' => $customer->middle_name,
                    'Last name' => $customer->last_name,
                    'Gender' => $customer->gender ? ucfirst($customer->gender) : null,
                    'Date of birth' => $customer->date_of_birth?->format('d M Y'),
                    'Marital status' => $customer->marital_status ? ucfirst($customer->marital_status) : null,
                    'National ID' => $customer->national_id,
                    'Identification type' => $customer->national_id_type,
                    'Passport number' => $customer->passport_number,
                    'KRA PIN' => $customer->kra_pin,
                ] as $label => $value)
                    <div class="lr-field">
                        <p class="lr-field-label">{{ $label }}</p>
                        <p class="lr-field-value">
                            {{ filled($value) ? $value : '—' }}
                        </p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- CONTACT INFORMATION --}}
        <section class="lr-card lr-section">
            <div class="lr-section-heading">
                <div class="lr-section-icon">
                    <i data-lucide="contact" class="h-4 w-4"></i>
                </div>

                <div>
                    <h2 class="lr-section-title">Contact information</h2>
                    <p class="lr-muted mt-1 text-[11px]">
                        Contact and residential details
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-3">
                @foreach([
                    'Primary phone' => $customer->phone,
                    'Alternative phone' => $customer->alternative_phone,
                    'Email' => $customer->email,
                    'County' => $customer->county,
                    'Sub-county' => $customer->sub_county,
                    'Ward' => $customer->ward,
                    'Village' => $customer->village,
                    'Estate' => $customer->estate,
                    'Postal address' => $customer->postal_address,
                    'Physical address' => $customer->physical_address,
                ] as $label => $value)
                    <div class="lr-field">
                        <p class="lr-field-label">{{ $label }}</p>
                        <p class="lr-field-value">
                            {{ filled($value) ? $value : '—' }}
                        </p>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    {{-- EMPLOYMENT INFORMATION --}}
    <section class="lr-card lr-section">
        <div class="lr-section-heading">
            <div class="lr-section-icon">
                <i data-lucide="briefcase-business" class="h-4 w-4"></i>
            </div>

            <div>
                <h2 class="lr-section-title">Employment information</h2>
                <p class="lr-muted mt-1 text-[11px]">
                    Current employment and income profile
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @foreach([
                'Employment status' => $customer->employment_status,
                'Occupation' => $customer->occupation,
                'Employer' => $customer->employer_name,
                'Monthly income' => $customer->monthly_income !== null ? 'KES ' . number_format((float) $customer->monthly_income, 2) : null,
                'Monthly expenses' => $customer->monthly_expenses !== null ? 'KES ' . number_format((float) $customer->monthly_expenses, 2) : null,
                'Work address' => $customer->work_address,
            ] as $label => $value)
                <div class="lr-field">
                    <p class="lr-field-label">{{ $label }}</p>
                    <p class="lr-field-value">
                        {{ filled($value) ? $value : '—' }}
                    </p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- BUSINESS PORTFOLIO --}}
    <section class="lr-card lr-section">
        <div class="lr-section-heading">
            <div class="lr-section-icon">
                <i data-lucide="store" class="h-4 w-4"></i>
            </div>

            <div class="min-w-0">
                <h2 class="lr-section-title">Business portfolio</h2>
                <p class="lr-muted mt-1 text-[11px]">
                    {{ $businesses->count() }} registered business(es)
                </p>
            </div>

            <span class="lr-status lr-status-neutral ml-auto">
                {{ $businesses->count() }} businesses
            </span>
        </div>

        @forelse($businesses as $business)
            <div class="lr-business mb-4 last:mb-0 space-y-5">

                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                    <div class="min-w-0">
                        <h3 class="lr-business-title">
                            {{ $business->business_name }}
                        </h3>

                        <p class="lr-business-meta">
                            {{ $business->business_category ?: 'Business' }}

                            @if($business->business_type)
                                · {{ ucfirst($business->business_type) }}
                            @endif
                        </p>
                    </div>

                    @if($business->is_active)
                        <span class="lr-status lr-status-approved">Active business</span>
                    @else
                        <span class="lr-status lr-status-neutral">Inactive business</span>
                    @endif
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach([
                        'Registration number' => $business->registration_number,
                        'Ownership' => $business->ownership_type,
                        'Owner position' => $business->owner_position,
                        'Number of owners' => $business->number_of_owners,
                        'Established' => $business->established_date?->format('d M Y'),
                        'Business phone' => $business->business_phone,
                        'Business email' => $business->business_email,
                        'Premises' => $business->premises_type,
                        'Monthly sales' => $business->monthly_sales !== null ? 'KES ' . number_format((float) $business->monthly_sales, 2) : null,
                        'Monthly expenses' => $business->monthly_expenses !== null ? 'KES ' . number_format((float) $business->monthly_expenses, 2) : null,
                        'Monthly profit' => $business->monthly_profit !== null ? 'KES ' . number_format((float) $business->monthly_profit, 2) : null,
                        'Monthly rent' => $business->monthly_rent !== null ? 'KES ' . number_format((float) $business->monthly_rent, 2) : null,
                        'Employees' => $business->number_of_employees,
                        'Permanent employees' => $business->permanent_employees,
                        'Casual employees' => $business->casual_employees,
                        'Business permit' => $business->business_permit_number,
                        'Permit expiry' => $business->permit_expiry_date?->format('d M Y'),
                        'County' => $business->county,
                        'Sub-county' => $business->sub_county,
                        'Ward' => $business->ward,
                        'Village' => $business->village,
                        'Estate' => $business->estate,
                    ] as $label => $value)
                        <div class="lr-field">
                            <p class="lr-field-label">{{ $label }}</p>
                            <p class="lr-field-value">
                                {{ filled($value) ? $value : '—' }}
                            </p>
                        </div>
                    @endforeach
                </div>

                @if($business->physical_address)
                    <div class="lr-field">
                        <p class="lr-field-label">Business address</p>
                        <p class="lr-field-value">
                            {{ $business->physical_address }}
                        </p>
                    </div>
                @endif

                @if($business->nature_of_business)
                    <div class="lr-field">
                        <p class="lr-field-label">Nature of business</p>
                        <p class="lr-field-value">
                            {{ $business->nature_of_business }}
                        </p>
                    </div>
                @endif

                @if($business->products_services)
                    <div class="lr-field">
                        <p class="lr-field-label">Products and services</p>
                        <p class="lr-field-value">
                            {{ $business->products_services }}
                        </p>
                    </div>
                @endif

                @if($business->business_description)
                    <div class="lr-field">
                        <p class="lr-field-label">Business description</p>
                        <p class="lr-field-value">
                            {{ $business->business_description }}
                        </p>
                    </div>
                @endif
            </div>
        @empty
            <div class="lr-empty">
                <div class="lr-empty-icon">
                    <i data-lucide="store" class="h-5 w-5"></i>
                </div>

                <p class="mt-3 text-xs font-extrabold" style="color:var(--lr-text)">
                    No business information
                </p>

                <p class="lr-muted mt-1 text-[11px]">
                    No businesses have been registered for this customer.
                </p>
            </div>
        @endforelse
    </section>

    {{-- NEXT OF KIN AND CUSTOMER ASSIGNMENT --}}
    <div class="grid grid-cols-1 items-start gap-5 lg:grid-cols-2">

        {{-- NEXT OF KIN --}}
        <section class="lr-card lr-section">
            <div class="lr-section-heading">
                <div class="lr-section-icon">
                    <i data-lucide="users" class="h-4 w-4"></i>
                </div>

                <div>
                    <h2 class="lr-section-title">Next of kin</h2>
                    <p class="lr-muted mt-1 text-[11px]">
                        Emergency contact information
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                @foreach([
                    'Full name' => $customer->next_of_kin_name,
                    'Relationship' => $customer->next_of_kin_relationship,
                    'Phone' => $customer->next_of_kin_phone,
                    'National ID' => $customer->next_of_kin_id_number,
                    'Address' => $customer->next_of_kin_address,
                ] as $label => $value)
                    <div class="lr-field">
                        <p class="lr-field-label">{{ $label }}</p>
                        <p class="lr-field-value">
                            {{ filled($value) ? $value : '—' }}
                        </p>
                    </div>
                @endforeach
            </div>

            @if($nextOfKinRecords->isNotEmpty())
                <div class="mt-5 border-t pt-4" style="border-color:var(--lr-border)">
                    <h3 class="mb-3 text-xs font-extrabold" style="color:var(--lr-text)">
                        Additional next of kin
                    </h3>

                    <div class="space-y-3">
                        @foreach($nextOfKinRecords as $kin)
                            <div class="lr-subpanel">
                                <p class="text-xs font-extrabold" style="color:var(--lr-text)">
                                    {{ $kin->full_name }}
                                </p>

                                <p class="lr-muted mt-1 text-[11px]">
                                    {{ $kin->relationship ?: 'Relationship not specified' }}
                                    · {{ $kin->phone ?: 'No phone recorded' }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>

        {{-- CUSTOMER ASSIGNMENT --}}
        <section class="lr-card lr-section">
            <div class="lr-section-heading">
                <div class="lr-section-icon">
                    <i data-lucide="building-2" class="h-4 w-4"></i>
                </div>

                <div>
                    <h2 class="lr-section-title">Customer assignment</h2>
                    <p class="lr-muted mt-1 text-[11px]">
                        Registration and ownership details
                    </p>
                </div>
            </div>

            <div>
                @foreach([
                    'Customer number' => $customer->customer_number,
                    'Branch' => $customer->branch?->name,
                    'Loan officer' => $customer->loanOfficer?->name,
                    'Registered by' => $customer->createdBy?->name,
                    'Registration date' => $customer->created_at?->format('d M Y H:i'),
                ] as $label => $value)
                    <div class="lr-list-row">
                        <span class="lr-muted text-[11px]">{{ $label }}</span>

                        <span class="text-right text-xs font-bold"
                              style="color:var(--lr-text)">
                            {{ filled($value) ? $value : '—' }}
                        </span>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    {{-- GUARANTORS --}}
    <section class="lr-card lr-section">
        <div class="lr-section-heading">
            <div class="lr-section-icon">
                <i data-lucide="handshake" class="h-4 w-4"></i>
            </div>

            <div>
                <h2 class="lr-section-title">Guarantors</h2>
                <p class="lr-muted mt-1 text-[11px]">
                    Customer guarantee relationships
                </p>
            </div>

            <span class="lr-status lr-status-neutral ml-auto">
                {{ $guarantors->count() }} records
            </span>
        </div>

        @forelse($guarantors as $guarantor)
            <div class="flex flex-col justify-between gap-3 border-b py-3 last:border-0 sm:flex-row sm:items-center"
                 style="border-color:var(--lr-border)">

                <div class="min-w-0">
                    <p class="text-xs font-extrabold" style="color:var(--lr-text)">
                        {{ $guarantor->full_name }}
                    </p>

                    <p class="lr-muted mt-1 text-[11px]">
                        {{ $guarantor->relationship ?: 'Relationship not specified' }}
                        · {{ $guarantor->phone ?: 'No phone recorded' }}
                    </p>

                    @if($guarantor->registeredGuarantor)
                        <p class="lr-highlight mt-1 text-[10px] font-semibold">
                            Registered customer:
                            {{ $guarantor->registeredGuarantor->customer_number }}
                        </p>
                    @endif
                </div>

                <span class="lr-status lr-status-neutral">
                    {{ ucfirst($guarantor->status ?? 'Unknown') }}
                </span>
            </div>
        @empty
            <div class="lr-empty">
                <div class="lr-empty-icon">
                    <i data-lucide="handshake" class="h-5 w-5"></i>
                </div>

                <p class="mt-3 text-xs font-extrabold" style="color:var(--lr-text)">
                    No guarantors recorded
                </p>

                <p class="lr-muted mt-1 text-[11px]">
                    No guarantor information is available for this customer.
                </p>
            </div>
        @endforelse
    </section>

    {{-- CUSTOMER DOCUMENTS --}}
    <section class="lr-card lr-section">
        <div class="lr-section-heading">
            <div class="lr-section-icon">
                <i data-lucide="folder-open" class="h-4 w-4"></i>
            </div>

            <div>
                <h2 class="lr-section-title">Customer documents</h2>
                <p class="lr-muted mt-1 text-[11px]">
                    Uploaded customer records
                </p>
            </div>

            <span class="lr-status lr-status-neutral ml-auto">
                {{ $documents->count() }} documents
            </span>
        </div>

        @forelse($documents as $document)
            <div class="lr-document">
                <div class="flex min-w-0 items-center gap-3">
                    <div class="lr-document-icon">
                        <i data-lucide="file-text" class="h-4 w-4"></i>
                    </div>

                    <div class="min-w-0">
                        <p class="truncate text-xs font-extrabold" style="color:var(--lr-text)">
                            {{ $document->document_name }}
                        </p>

                        <p class="lr-muted mt-1 text-[10px]">
                            {{ ucfirst(str_replace('_', ' ', $document->document_type ?? 'Document')) }}
                        </p>
                    </div>
                </div>

                <span class="lr-muted shrink-0 text-[10px]">
                    {{ $document->created_at?->format('d M Y') ?? '—' }}
                </span>
            </div>
        @empty
            <div class="lr-empty">
                <div class="lr-empty-icon">
                    <i data-lucide="file-x" class="h-5 w-5"></i>
                </div>

                <p class="mt-3 text-xs font-extrabold" style="color:var(--lr-text)">
                    No customer documents
                </p>

                <p class="lr-muted mt-1 text-[11px]">
                    No documents have been uploaded.
                </p>
            </div>
        @endforelse
    </section>

</div>
@endsection