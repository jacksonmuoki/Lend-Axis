
@extends('layouts.app')

@section('title', 'Guarantor Details')

@section('content')

@php
    $customer = $guarantor->customer;

    $customerName = collect([
        $customer?->first_name,
        $customer?->middle_name,
        $customer?->last_name,
    ])->filter(fn ($value) => filled($value))->implode(' ');

    $registeredCustomer = $guarantor->registeredGuarantor;

    $registeredCustomerName = collect([
        $registeredCustomer?->first_name,
        $registeredCustomer?->middle_name,
        $registeredCustomer?->last_name,
    ])->filter(fn ($value) => filled($value))->implode(' ');

    $statusStyles = [
        'pending' => 'pending',
        'active' => 'approved',
        'rejected' => 'rejected',
        'released' => 'neutral',
    ];

    $statusClass = $statusStyles[$guarantor->status] ?? 'neutral';

    $money = fn ($value) => 'KES ' . number_format((float) ($value ?? 0), 2);

    $guarantorRecords = $guarantors instanceof \Illuminate\Support\Collection
        ? $guarantors
        : collect($guarantors);

    $guarantorCount = $guarantorRecords->count();
@endphp

<style>
    .guarantor-profile {
        --lr-navy: #1e3a8a;
        --lr-navy-dark: #172f70;
        --lr-border: #dbe3ef;
        --lr-muted: #64748b;
        --lr-text: #1e293b;
        --lr-surface: #ffffff;
        --lr-soft: #f8fafc;
        --lr-icon-bg: #eff4ff;

        width: 100%;
        min-width: 0;
        color: var(--lr-text);
    }

    .dark .guarantor-profile {
        --lr-border: #334155;
        --lr-muted: #94a3b8;
        --lr-text: #e2e8f0;
        --lr-surface: #111c31;
        --lr-soft: #17243a;
        --lr-icon-bg: #1e3152;
    }

    .guarantor-profile *,
    .guarantor-profile *::before,
    .guarantor-profile *::after {
        box-sizing: border-box;
    }

    .guarantor-profile .lr-card {
        min-width: 0;
        background: var(--lr-surface);
        border: 1px solid var(--lr-border);
        border-radius: 9px;
        box-shadow: none;
    }

    .guarantor-profile .lr-section {
        padding: 19px;
    }

    .guarantor-profile .lr-heading {
        color: var(--lr-text);
        font-size: 22px;
        line-height: 1.3;
        font-weight: 800;
        letter-spacing: -.025em;
    }

    .guarantor-profile .lr-section-title {
        color: var(--lr-text);
        font-size: 14px;
        font-weight: 850;
        line-height: 1.4;
    }

    .guarantor-profile .lr-muted {
        color: var(--lr-muted);
    }

    .guarantor-profile .lr-section-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 18px;
        padding-bottom: 13px;
        border-bottom: 1px solid var(--lr-border);
    }

    .guarantor-profile .lr-section-icon {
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

    .dark .guarantor-profile .lr-section-icon {
        color: #bfdbfe;
    }

    .guarantor-profile .lr-field {
        min-width: 0;
        padding: 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #f8fafc;
    }

    .dark .guarantor-profile .lr-field {
        border-color: #334155;
        background: #17243a;
    }

    .guarantor-profile .lr-field-label {
        color: var(--lr-muted);
        font-size: 10px;
        font-weight: 800;
        line-height: 1.4;
        letter-spacing: .055em;
        text-transform: uppercase;
    }

    .guarantor-profile .lr-field-value {
        margin-top: 5px;
        color: var(--lr-text);
        font-size: 13px;
        font-weight: 750;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .guarantor-profile .lr-field-normal {
        margin-top: 5px;
        color: var(--lr-text);
        font-size: 12px;
        font-weight: 500;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .guarantor-profile .lr-status {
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

    .guarantor-profile .lr-status-approved {
        color: #166534;
        background: #f0fdf4;
        border-color: #bbf7d0;
    }

    .guarantor-profile .lr-status-rejected {
        color: #b91c1c;
        background: #fef2f2;
        border-color: #fecaca;
    }

    .guarantor-profile .lr-status-neutral {
        color: #475569;
        background: #f1f5f9;
        border-color: #cbd5e1;
    }

    .guarantor-profile .lr-status-pending {
        color: #92400e;
        background: #fffbeb;
        border-color: #fde68a;
    }

    .dark .guarantor-profile .lr-status-approved {
        background: #052e16;
        color: #86efac;
        border-color: #166534;
    }

    .dark .guarantor-profile .lr-status-rejected {
        background: #450a0a;
        color: #fca5a5;
        border-color: #991b1b;
    }

    .dark .guarantor-profile .lr-status-neutral {
        background: #334155;
        color: #cbd5e1;
        border-color: #475569;
    }

    .dark .guarantor-profile .lr-status-pending {
        background: #451a03;
        color: #fcd34d;
        border-color: #92400e;
    }

    .guarantor-profile .lr-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: var(--lr-muted);
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: color .15s ease;
    }

    .guarantor-profile .lr-back:hover {
        color: var(--lr-navy);
    }

    .dark .guarantor-profile .lr-back:hover {
        color: #93c5fd;
    }

    .guarantor-profile .lr-btn {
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
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease;
    }

    .guarantor-profile .lr-btn:hover {
        background: var(--lr-soft);
        border-color: #94a3b8;
    }

    .guarantor-profile .lr-btn-primary {
        background: var(--lr-navy);
        border-color: var(--lr-navy);
        color: #ffffff;
    }

    .guarantor-profile .lr-btn-primary:hover {
        background: var(--lr-navy-dark);
        border-color: var(--lr-navy-dark);
        color: #ffffff;
    }

    .guarantor-profile .lr-btn-danger {
        background: #fff;
        border-color: #fecaca;
        color: #b91c1c;
    }

    .guarantor-profile .lr-btn-danger:hover {
        background: #fef2f2;
        border-color: #fca5a5;
    }

    .guarantor-profile .lr-alert {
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

    .guarantor-profile .lr-alert-error {
        border-color: #fecaca;
        background: #fef2f2;
        color: #b91c1c;
    }

    .dark .guarantor-profile .lr-alert {
        background: #052e16;
        border-color: #166534;
        color: #86efac;
    }

    .dark .guarantor-profile .lr-alert-error {
        background: #450a0a;
        border-color: #991b1b;
        color: #fca5a5;
    }

    .guarantor-profile .lr-subpanel {
        min-width: 0;
        padding: 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: var(--lr-soft);
    }

    .dark .guarantor-profile .lr-subpanel {
        border-color: #334155;
    }

    .guarantor-profile .lr-directory-item {
        display: flex;
        min-width: 0;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 11px;
        border: 1px solid var(--lr-border);
        border-radius: 8px;
        background: var(--lr-surface);
        text-decoration: none;
        transition: background .15s ease, border-color .15s ease;
    }

    .guarantor-profile .lr-directory-item:hover {
        background: var(--lr-soft);
        border-color: #94a3b8;
    }

    .guarantor-profile .lr-directory-item.selected {
        background: #eff4ff;
        border-color: var(--lr-navy);
        box-shadow: inset 3px 0 0 var(--lr-navy);
    }

    .guarantor-profile .lr-directory-number {
        display: flex;
        width: 30px;
        height: 30px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--lr-border);
        border-radius: 7px;
        background: var(--lr-soft);
        color: var(--lr-text);
        font-size: 11px;
        font-weight: 850;
    }

    .guarantor-profile .lr-directory-name {
        color: var(--lr-text);
        font-size: 12px;
        font-weight: 800;
        line-height: 1.5;
    }

    .guarantor-profile .lr-directory-meta {
        color: var(--lr-muted);
        font-size: 10px;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .dark .guarantor-profile .lr-directory-item {
        background: #17243a;
        border-color: #334155;
    }

    .dark .guarantor-profile .lr-directory-item:hover {
        background: #202f49;
        border-color: #64748b;
    }

    .dark .guarantor-profile .lr-directory-item.selected {
        background: #263a5b;
        border-color: #6b8fc5;
        box-shadow: inset 3px 0 0 #93b4f4;
    }

    .dark .guarantor-profile .lr-directory-number {
        background: #26354b;
        border-color: #405572;
        color: #dbeafe;
    }

    .guarantor-profile .lr-empty {
        padding: 27px 15px;
        border: 1px dashed var(--lr-border);
        border-radius: 7px;
        background: var(--lr-soft);
        text-align: center;
    }

    .guarantor-profile .lr-empty-icon {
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

    .guarantor-profile .lr-status-form {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }

    .guarantor-profile .lr-status-select {
        min-width: 155px;
        min-height: 38px;
        padding: 8px 11px;
        border: 1px solid var(--lr-border);
        border-radius: 6px;
        background: var(--lr-surface);
        color: var(--lr-text);
        font-size: 11px;
        font-weight: 650;
        outline: none;
        box-shadow: none;
        transition: border-color .15s ease;
    }

    .guarantor-profile .lr-status-select:focus {
        border: 1px solid var(--lr-navy);
        outline: none;
        box-shadow: none;
    }

    .guarantor-profile .lr-status-select option {
        background: #fff;
        color: #172033;
    }

    .guarantor-profile .lr-notes {
        color: var(--lr-text);
        font-size: 12px;
        line-height: 1.8;
        overflow-wrap: anywhere;
    }

    .guarantor-profile .lr-divider {
        height: 1px;
        margin: 15px 0;
        background: var(--lr-border);
    }

    .guarantor-profile .lr-highlight {
        color: var(--lr-navy);
    }

    .dark .guarantor-profile .lr-highlight {
        color: #93c5fd;
    }

    .dark .guarantor-profile .lr-btn-danger {
        background: #321c25;
        border-color: #7f303b;
        color: #fca5a5;
    }

    .dark .guarantor-profile .lr-btn-danger:hover {
        background: #47232e;
        border-color: #a34a57;
    }

    .dark .guarantor-profile .lr-status-select {
        background: #111c2e;
        border-color: #475569;
        color: #e2e8f0;
    }

    .dark .guarantor-profile .lr-status-select option {
        background: #111c2e;
        color: #e2e8f0;
    }

    @media (max-width: 768px) {
        .guarantor-profile .lr-section {
            padding: 15px;
        }
    }

    @media (max-width: 640px) {
        .guarantor-profile .lr-heading {
            font-size: 20px;
        }

        .guarantor-profile .lr-section-heading {
            margin-bottom: 15px;
        }

        .guarantor-profile .lr-directory-item {
            align-items: flex-start;
        }

        .guarantor-profile .lr-status-form {
            width: 100%;
        }

        .guarantor-profile .lr-status-select {
            flex: 1;
            min-width: 0;
        }
    }
</style>

<div class="guarantor-profile mx-auto max-w-7xl space-y-5">

    {{-- FLASH MESSAGES --}}

    @if(session('success'))
        <div class="lr-alert">
            <i data-lucide="check-circle" class="mt-0.5 h-4 w-4 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="lr-alert lr-alert-error">
            <i data-lucide="alert-circle" class="mt-0.5 h-4 w-4 shrink-0"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="lr-alert lr-alert-error">
            <i data-lucide="alert-circle" class="mt-0.5 h-4 w-4 shrink-0"></i>
            <div>
                <ul class="list-disc space-y-1 pl-4">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- CUSTOMER SUMMARY --}}

    <section class="lr-card lr-section">
        <div class="flex flex-col justify-between gap-5 md:flex-row md:items-center">
            <div class="flex min-w-0 items-center gap-4">
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-lg border"
                     style="background:#eff4ff;border-color:#dbe3ef;color:#1e3a8a;">
                    <i data-lucide="user-round" class="h-7 w-7"></i>
                </div>

                <div class="min-w-0">
                    <h2 class="text-lg font-extrabold leading-tight"
                        style="color:var(--lr-text)">
                        {{ $customerName ?: 'Unnamed customer' }}
                    </h2>

                    <p class="lr-muted mt-1 text-xs font-semibold">
                        {{ $customer?->customer_number ?? 'No customer number' }}
                    </p>

                    <div class="mt-3 flex flex-wrap items-center gap-2">
                        <span class="lr-status lr-status-neutral">
                            Customer being guaranteed
                        </span>

                        <span class="lr-status lr-status-approved">
                            {{ $guarantorCount }}
                            {{ $guarantorCount === 1 ? 'Guarantor' : 'Guarantors' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-5 border-t pt-4 md:min-w-[250px] md:border-l md:border-t-0 md:pl-5 md:pt-0"
                 style="border-color:var(--lr-border)">
                <div>
                    <p class="lr-field-label">Phone number</p>
                    <p class="lr-field-value">{{ $customer?->phone ?? '—' }}</p>
                </div>

                <div>
                    <p class="lr-field-label">Branch</p>
                    <p class="lr-field-value">{{ $customer?->branch?->name ?? '—' }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- CUSTOMER INFORMATION --}}

    <section class="lr-card lr-section">
        <div class="lr-section-heading">
            <div class="lr-section-icon">
                <i data-lucide="user-round" class="h-4 w-4"></i>
            </div>

            <div>
                <h2 class="lr-section-title">Customer information</h2>
                <p class="lr-muted mt-1 text-[11px]">
                    Main customer associated with this guarantor record.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @foreach([
                'Customer name' => $customerName,
                'Customer number' => $customer?->customer_number,
                'Phone number' => $customer?->phone,
                'National ID' => $customer?->national_id,
                'Branch' => $customer?->branch?->name,
                'Loan officer' => $customer?->loanOfficer?->name,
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

    {{-- ALL GUARANTORS FOR THIS CUSTOMER --}}

    <section class="lr-card lr-section">
        <div class="lr-section-heading">
            <div class="lr-section-icon">
                <i data-lucide="users" class="h-4 w-4"></i>
            </div>

            <div class="min-w-0">
                <h2 class="lr-section-title">Registered guarantors</h2>
                <p class="lr-muted mt-1 text-[11px]">
                    Select a guarantor to view their complete information.
                </p>
            </div>
        </div>

        @if($guarantorRecords->isNotEmpty())
            <div class="space-y-3">
                @foreach($guarantorRecords as $index => $item)
                    <a href="{{ route('guarantors.show', $item) }}"
                       class="lr-directory-item {{ (int) $item->id === (int) $guarantor->id ? 'selected' : '' }}">

                        <div class="flex min-w-0 items-center gap-3">
                            <div class="lr-directory-number">
                                {{ $index + 1 }}
                            </div>

                            <div class="min-w-0">
                                <p class="lr-directory-name">
                                    {{ $item->full_name }}
                                </p>

                                <p class="lr-directory-meta">
                                    {{ $item->phone ?: 'No phone number' }}
                                    <span class="mx-1">•</span>
                                    ID: {{ $item->national_id ?: 'Not provided' }}
                                </p>

                                <p class="lr-directory-meta">
                                    Relationship:
                                    {{ $item->relationship ?: 'Not specified' }}
                                </p>
                            </div>
                        </div>

                        <div class="flex flex-shrink-0 flex-col items-end gap-2">
                            @php
                                $itemStatusClass = $statusStyles[$item->status] ?? 'neutral';
                            @endphp

                            <span class="lr-status lr-status-{{ $itemStatusClass }}">
                                {{ ucfirst($item->status ?? 'Unknown') }}
                            </span>

                            <span class="text-[10px] font-bold lr-highlight">
                                {{ (int) $item->id === (int) $guarantor->id
                                    ? 'Selected'
                                    : 'View details' }}
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="lr-empty">
                <div class="lr-empty-icon">
                    <i data-lucide="users" class="h-5 w-5"></i>
                </div>

                <p class="mt-3 text-xs font-extrabold"
                   style="color:var(--lr-text)">
                    No guarantors found
                </p>

                <p class="lr-muted mt-1 text-[11px]">
                    There are currently no guarantor records for this customer.
                </p>
            </div>
        @endif

        @can('create guarantors')
            <div class="mt-4 flex justify-end">
                <a href="{{ route('guarantors.create', ['customer_id' => $customer?->id]) }}"
                   class="lr-btn lr-btn-primary">
                    <i data-lucide="user-plus" class="h-3.5 w-3.5"></i>
                    Add another guarantor
                </a>
            </div>
        @endcan
</section>

    {{-- FINANCIAL SUMMARY --}}

    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
        <div class="lr-card lr-section">
            <p class="lr-field-label">Guarantee amount</p>
            <p class="mt-2 text-lg font-extrabold tabular-nums"
               style="color:var(--lr-text)">
                {{ $money($guarantor->guarantee_amount) }}
            </p>
        </div>

        <div class="lr-card lr-section">
            <p class="lr-field-label">Monthly income</p>
            <p class="mt-2 text-lg font-extrabold tabular-nums"
               style="color:var(--lr-text)">
                {{ $money($guarantor->monthly_income) }}
            </p>
        </div>

        <div class="lr-card lr-section">
            <p class="lr-field-label">Guarantor status</p>
            <div class="mt-3">
                <span class="lr-status lr-status-{{ $statusClass }}">
                    {{ ucfirst($guarantor->status ?? 'Unknown') }}
                </span>
            </div>
        </div>
    </div>

    {{-- STATUS UPDATE --}}

    @can('edit guarantors')
        <section class="lr-card lr-section">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <h2 class="lr-section-title">Update guarantor status</h2>
                    <p class="lr-muted mt-1 text-[11px]">
                        Change the current status of this guarantee record.
                    </p>
                </div>

                <form action="{{ route('guarantors.status', $guarantor) }}"
                      method="POST"
                      class="lr-status-form">

                    @csrf
                    @method('PATCH')

                    <select name="status" class="lr-status-select" required>
                        @foreach(['pending', 'active', 'rejected', 'released'] as $status)
                            <option value="{{ $status }}"
                                @selected($guarantor->status === $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" class="lr-btn lr-btn-primary">
                        <i data-lucide="refresh-cw" class="h-3.5 w-3.5"></i>
                        Update status
                    </button>
                </form>
            </div>
        </section>
    @endcan

    {{-- PERSONAL INFORMATION --}}

    <section class="lr-card lr-section">
        <div class="lr-section-heading">
            <div class="lr-section-icon">
                <i data-lucide="user-round" class="h-4 w-4"></i>
            </div>

            <div>
                <h2 class="lr-section-title">Personal information</h2>
                <p class="lr-muted mt-1 text-[11px]">
                    Guarantor identification and contact details.
                </p>
            </div>
             @can('edit guarantors')
            <div class="flex w-full justify-end sm:w-auto sm:ml-auto">
                <a href="{{ route('guarantors.edit', $guarantor) }}"
                   class="lr-btn lr-btn-primary">
                    <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                    Edit guarantor
                </a>
            </div>
        @endcan
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @foreach([
                'Full name' => $guarantor->full_name,
                'National ID' => $guarantor->national_id,
                'Phone' => $guarantor->phone,
                'Alternative phone' => $guarantor->alternative_phone,
                'Email' => $guarantor->email,
                'Relationship to customer' => $guarantor->relationship,
                'Occupation' => $guarantor->occupation,
                'Employer' => $guarantor->employer_name,
                'County' => $guarantor->county,
                'Sub-county' => $guarantor->sub_county,
                'Ward' => $guarantor->ward,
                'Village / Estate' => $guarantor->village,
            ] as $label => $value)
                <div class="lr-field">
                    <p class="lr-field-label">{{ $label }}</p>
                    <p class="lr-field-value">
                        {{ filled($value) ? $value : '—' }}
                    </p>
                </div>
            @endforeach

            <div class="lr-field">
                <p class="lr-field-label">Registered customer</p>
                <p class="lr-field-value">
                    {{ $registeredCustomerName ?: 'Not linked to a registered customer' }}
                </p>
            </div>

            <div class="lr-field">
                <p class="lr-field-label">Registered customer number</p>
                <p class="lr-field-value">
                    {{ $registeredCustomer?->customer_number ?? '—' }}
                </p>
            </div>

            <div class="lr-field sm:col-span-2 lg:col-span-3">
                <p class="lr-field-label">Physical address</p>
                <p class="lr-field-value">
                    {{ $guarantor->physical_address ?: '—' }}
                </p>
            </div>
        </div>
    </section>

    {{-- ADDITIONAL NOTES --}}

    <section class="lr-card lr-section">
        <div class="lr-section-heading">
            <div class="lr-section-icon">
                <i data-lucide="notebook-text" class="h-4 w-4"></i>
            </div>

            <div>
                <h2 class="lr-section-title">Additional notes</h2>
                <p class="lr-muted mt-1 text-[11px]">
                    Other information recorded about this guarantor.
                </p>
            </div>
        </div>

        <p class="lr-field-normal whitespace-pre-line">
            {{ $guarantor->notes ?: 'No additional notes recorded.' }}
        </p>
    </section>

    {{-- RECORD INFORMATION --}}

    <section class="lr-card lr-section">
        <div class="lr-section-heading">
            <div class="lr-section-icon">
                <i data-lucide="clipboard-list" class="h-4 w-4"></i>
            </div>

            <div>
                <h2 class="lr-section-title">Record information</h2>
                <p class="lr-muted mt-1 text-[11px]">
                    Registration and record tracking details.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @foreach([
                'Guarantor record number' => '#' . $guarantor->id,
                'Registered by' => $guarantor->createdBy?->name ?? 'System',
                'Registration date' => $guarantor->created_at?->format('d M Y, h:i A'),
                'Last updated' => $guarantor->updated_at?->format('d M Y, h:i A'),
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

    {{-- DELETE ACTION --}}

    @can('delete guarantors')
        @if($guarantor->status !== 'active')
            <div class="flex justify-end">
                <form action="{{ route('guarantors.destroy', $guarantor) }}"
                      method="POST"
                      onsubmit="return confirm('Are you sure you want to delete this guarantor record?')">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="lr-btn lr-btn-danger">
                        <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                        Delete this guarantor
                    </button>
                </form>
            </div>
        @endif
    @endcan

</div>

@endsection
