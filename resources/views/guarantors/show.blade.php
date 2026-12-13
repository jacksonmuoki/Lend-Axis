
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

    $statusStyles = [
        'pending' => 'pending',
        'active' => 'active',
        'rejected' => 'rejected',
        'released' => 'released',
    ];

    $money = fn ($value) => 'KES ' . number_format((float) ($value ?? 0), 2);
@endphp

<style>
    .guarantor-profile {
        --gp-navy: #1e3a8a;
        --gp-navy-dark: #172f70;
        --gp-border: #cbd5e1;
        --gp-muted: #64748b;
        --gp-radius: 8px;
    }

    .guarantor-profile,
    .guarantor-profile * {
        box-sizing: border-box;
    }

    .guarantor-profile .gp-card {
        background: var(--card, #fff);
        border: 1px solid var(--line, #e2e8f0);
        border-radius: var(--gp-radius);
        padding: 20px;
    }

    .guarantor-profile .gp-heading {
        font-size: 19px;
        line-height: 1.4;
        font-weight: 850;
        letter-spacing: -.02em;
        color: var(--text, #172033);
    }

    .guarantor-profile .gp-subheading {
        margin-top: 4px;
        font-size: 11px;
        color: var(--muted, var(--gp-muted));
    }

    .guarantor-profile .gp-section-title {
        font-size: 14px;
        font-weight: 850;
        color: var(--text, #172033);
    }

    .guarantor-profile .gp-label {
        font-size: 10px;
        font-weight: 800;
        color: var(--muted, var(--gp-muted));
        text-transform: uppercase;
        letter-spacing: .035em;
    }

    .guarantor-profile .gp-value {
        margin-top: 5px;
        font-size: 12px;
        font-weight: 700;
        color: var(--text, #243653);
        overflow-wrap: anywhere;
    }

    .guarantor-profile .gp-button {
        min-height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 0 13px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 750;
        text-decoration: none;
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease;
    }

    .guarantor-profile .gp-primary {
        background: var(--gp-navy);
        color: #fff;
        border-color: var(--gp-navy);
    }

    .guarantor-profile .gp-primary:hover {
        background: var(--gp-navy-dark);
        border-color: var(--gp-navy-dark);
    }

    .guarantor-profile .gp-secondary {
        background: var(--card, #fff);
        color: var(--text, #334155);
        border-color: var(--line, #cbd5e1);
    }

    .guarantor-profile .gp-secondary:hover {
        background: var(--bg, #f1f5f9);
    }

    .guarantor-profile .gp-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 9px;
        border: 1px solid transparent;
        border-radius: 7px;
        font-size: 10px;
        font-weight: 800;
        text-transform: capitalize;
        white-space: nowrap;
    }

    .guarantor-profile .gp-status-pending {
        background: #fff7ed;
        color: #9a3412;
        border-color: #fed7aa;
    }

    .guarantor-profile .gp-status-active {
        background: #dcfce7;
        color: #166534;
        border-color: #bbf7d0;
    }

    .guarantor-profile .gp-status-rejected {
        background: #fef2f2;
        color: #b91c1c;
        border-color: #fecaca;
    }

    .guarantor-profile .gp-status-released {
        background: #f1f5f9;
        color: #475569;
        border-color: #cbd5e1;
    }

    /* GUARANTOR DIRECTORY */

    .guarantor-profile .gp-guarantor-list {
        display: grid;
        gap: 8px;
    }

    .guarantor-profile .gp-guarantor-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px;
        border: 1px solid var(--line, #e2e8f0);
        border-radius: 8px;
        background: var(--card, #fff);
        text-decoration: none;
        transition: background .15s ease, border-color .15s ease;
    }

    .guarantor-profile .gp-guarantor-item:hover {
        background: var(--bg, #f8fafc);
        border-color: #94a3b8;
    }

    .guarantor-profile .gp-guarantor-item.selected {
        background: #eff4ff;
        border-color: #1e3a8a;
        box-shadow: inset 3px 0 0 #1e3a8a;
    }

    .guarantor-profile .gp-guarantor-name {
        font-size: 12px;
        font-weight: 850;
        color: var(--text, #172033);
    }

    .guarantor-profile .gp-guarantor-meta {
        margin-top: 4px;
        font-size: 10px;
        color: var(--muted, #64748b);
    }

    .guarantor-profile .gp-directory-number {
        width: 29px;
        height: 29px;
        display: flex;
        flex: 0 0 auto;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--line, #cbd5e1);
        border-radius: 7px;
        background: var(--bg, #f1f5f9);
        color: var(--text, #334155);
        font-size: 11px;
        font-weight: 850;
    }

    .guarantor-profile .gp-stat-card {
        min-width: 0;
        padding: 17px;
        border: 1px solid var(--line, #e2e8f0);
        border-radius: 8px;
        background: var(--card, #fff);
    }

    .guarantor-profile .gp-stat-value {
        margin-top: 8px;
        font-size: 20px;
        font-weight: 850;
        color: var(--text, #172033);
        overflow-wrap: anywhere;
    }

    .guarantor-profile .gp-detail-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 22px 18px;
        margin-top: 20px;
    }

    .guarantor-profile .gp-alert {
        padding: 12px 14px;
        border: 1px solid;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
    }

    .guarantor-profile .gp-alert-success {
        background: #f0fdf4;
        border-color: #bbf7d0;
        color: #166534;
    }

    .guarantor-profile .gp-alert-error {
        background: #fef2f2;
        border-color: #fecaca;
        color: #b91c1c;
    }

    .guarantor-profile .gp-divider {
        height: 1px;
        margin: 17px 0;
        background: var(--line, #e2e8f0);
    }

    .guarantor-profile .gp-status-form {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }

    .guarantor-profile .gp-status-select {
        min-width: 150px;
        height: 37px;
        padding: 0 10px;
        border: 1px solid var(--line, #cbd5e1);
        border-radius: 8px;
        background: var(--card, #fff);
        color: var(--text, #334155);
        font-size: 11px;
        outline: none;
    }

    .guarantor-profile .gp-status-select:focus {
        border-color: var(--gp-navy);
    }

    /* DARK MODE */

    .dark .guarantor-profile .gp-guarantor-item {
        background: #172033;
        border-color: #40516b;
    }

    .dark .guarantor-profile .gp-guarantor-item:hover {
        background: #202f49;
        border-color: #6b8fc5;
    }

    .dark .guarantor-profile .gp-guarantor-item.selected {
        background: #263a5b;
        border-color: #6b8fc5;
        box-shadow: inset 3px 0 0 #93b4f4;
    }

    .dark .guarantor-profile .gp-guarantor-name,
    .dark .guarantor-profile .gp-value,
    .dark .guarantor-profile .gp-stat-value,
    .dark .guarantor-profile .gp-section-title,
    .dark .guarantor-profile .gp-heading {
        color: #e2e8f0;
    }

    .dark .guarantor-profile .gp-directory-number {
        background: #26354b;
        border-color: #405572;
        color: #dbeafe;
    }

    .dark .guarantor-profile .gp-status-pending {
        background: #422f1d;
        color: #fcd34d;
        border-color: #78552a;
    }

    .dark .guarantor-profile .gp-status-active {
        background: #173c32;
        color: #86efac;
        border-color: #28634c;
    }

    .dark .guarantor-profile .gp-status-rejected {
        background: #3b1c24;
        color: #fca5a5;
        border-color: #7f303b;
    }

    .dark .guarantor-profile .gp-status-released {
        background: #26354b;
        color: #cbd5e1;
        border-color: #475569;
    }

    .dark .guarantor-profile .gp-secondary {
        background: #1e293b;
        border-color: #475569;
        color: #dbe5f4;
    }

    .dark .guarantor-profile .gp-secondary:hover {
        background: #26354b;
    }

    .dark .guarantor-profile .gp-status-select {
        background: #111c2e;
        border-color: #475569;
        color: #e2e8f0;
    }

    .dark .guarantor-profile .gp-alert-success {
        background: #142f25;
        color: #86efac;
        border-color: #28634c;
    }

    .dark .guarantor-profile .gp-alert-error {
        background: #3b1c24;
        color: #fca5a5;
        border-color: #7f303b;
    }

    @media (max-width: 767px) {
        .guarantor-profile .gp-card {
            padding: 15px;
        }

        .guarantor-profile .gp-detail-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px 13px;
        }

        .guarantor-profile .gp-stat-value {
            font-size: 17px;
        }
    }

    @media (max-width: 420px) {
        .guarantor-profile .gp-detail-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="guarantor-profile space-y-5">

    {{-- PAGE HEADER --}}

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <a href="{{ route('guarantors.index', ['filter' => 'with']) }}"
               class="mb-3 inline-flex items-center gap-2 text-xs font-bold app-muted hover:text-blue-700">
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
                Back to customers
            </a>

            <h1 class="gp-heading">Customer guarantors</h1>

            <p class="gp-subheading">
                View and manage all guarantors registered for this customer.
            </p>
        </div>

        <div class="flex flex-wrap gap-2">

            @can('create guarantors')
                <a href="{{ route('guarantors.create', ['customer_id' => $customer?->id]) }}"
                   class="gp-button gp-primary">
                    <i data-lucide="user-plus" class="h-4 w-4"></i>
                    Add another guarantor
                </a>
            @endcan

        </div>

    </div>

    {{-- NOTIFICATIONS --}}

    @if(session('success'))
        <div class="gp-alert gp-alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="gp-alert gp-alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="gp-alert gp-alert-error">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- CUSTOMER INFORMATION --}}

    <div class="gp-card">

        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="gp-section-title">Customer being guaranteed</h2>
                <p class="gp-subheading">
                    Main customer associated with these guarantor records.
                </p>
            </div>

            <span class="gp-status gp-status-active">
                {{ $guarantors->count() }}
                {{ $guarantors->count() === 1 ? 'Guarantor' : 'Guarantors' }} registered
            </span>
        </div>

        <div class="gp-detail-grid">

            <div>
                <p class="gp-label">Customer name</p>
                <p class="gp-value">{{ $customerName ?: '—' }}</p>
            </div>

            <div>
                <p class="gp-label">Customer number</p>
                <p class="gp-value">{{ $customer?->customer_number ?? '—' }}</p>
            </div>

            <div>
                <p class="gp-label">Phone number</p>
                <p class="gp-value">{{ $customer?->phone ?? '—' }}</p>
            </div>

            <div>
                <p class="gp-label">National ID</p>
                <p class="gp-value">{{ $customer?->national_id ?? '—' }}</p>
            </div>

            <div>
                <p class="gp-label">Branch</p>
                <p class="gp-value">{{ $customer?->branch?->name ?? '—' }}</p>
            </div>

            <div>
                <p class="gp-label">Loan officer</p>
                <p class="gp-value">{{ $customer?->loanOfficer?->name ?? '—' }}</p>
            </div>

        </div>

    </div>

    {{-- ALL GUARANTORS FOR THIS CUSTOMER --}}

    <div class="gp-card">

        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="gp-section-title">Registered guarantors</h2>
                <p class="gp-subheading">
                    Select a guarantor to display their complete information below.
                </p>
            </div>

            <span class="text-xs font-bold app-muted">
                {{ $guarantors->count() }} records
            </span>
        </div>

        <div class="gp-divider"></div>

        @if($guarantors->isNotEmpty())

            <div class="gp-guarantor-list">

                @foreach($guarantors as $index => $item)

                    <a href="{{ route('guarantors.show', $item) }}"
                       class="gp-guarantor-item {{ (int) $item->id === (int) $guarantor->id ? 'selected' : '' }}">

                        <div class="flex min-w-0 items-center gap-3">

                            <div class="gp-directory-number">
                                {{ $index + 1 }}
                            </div>

                            <div class="min-w-0">

                                <p class="gp-guarantor-name">
                                    {{ $item->full_name }}
                                </p>

                                <p class="gp-guarantor-meta">
                                    {{ $item->phone ?: 'No phone number' }}
                                    <span class="mx-1">•</span>
                                    ID: {{ $item->national_id ?: 'Not provided' }}
                                </p>

                                <p class="gp-guarantor-meta">
                                    Relationship: {{ $item->relationship ?: 'Not specified' }}
                                </p>

                            </div>

                        </div>

                        <div class="flex flex-shrink-0 flex-col items-end gap-2">

                            <span class="gp-status gp-status-{{ $statusStyles[$item->status] ?? 'released' }}">
                                {{ ucfirst($item->status ?? 'Unknown') }}
                            </span>

                            <span class="text-xs font-bold text-blue-700 dark:text-blue-300">
                                {{ (int) $item->id === (int) $guarantor->id ? 'Selected' : 'View details' }}
                            </span>

                        </div>

                    </a>

                @endforeach

            </div>

        @else

            <div class="py-8 text-center">
                <i data-lucide="users" class="mx-auto h-8 w-8 app-muted"></i>
                <p class="mt-3 text-sm font-bold">No guarantors found</p>
                <p class="mt-1 text-xs app-muted">
                    There are currently no guarantor records for this customer.
                </p>
            </div>

        @endif

    </div>

    {{-- SELECTED GUARANTOR PROFILE --}}

    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="gp-heading">Guarantor details</h2>
            <p class="gp-subheading">
                Full information for {{ $guarantor->full_name }}.
            </p>
        </div>

        @can('edit guarantors')
            <a href="{{ route('guarantors.edit', $guarantor) }}"
               class="gp-button gp-primary">
                <i data-lucide="pencil" class="h-4 w-4"></i>
                Edit details
            </a>
        @endcan
    </div>

    {{-- FINANCIAL SUMMARY --}}

    <div class="grid grid-cols-1 gap-3 md:grid-cols-3">

        <div class="gp-stat-card">
            <p class="gp-label">Guarantee amount</p>
            <p class="gp-stat-value tabular-nums">
                {{ $money($guarantor->guarantee_amount) }}
            </p>
        </div>

        <div class="gp-stat-card">
            <p class="gp-label">Monthly income</p>
            <p class="gp-stat-value tabular-nums">
                {{ $money($guarantor->monthly_income) }}
            </p>
        </div>

        <div class="gp-stat-card">
            <p class="gp-label">Guarantor status</p>

            <div class="mt-3">
                <span class="gp-status gp-status-{{ $statusStyles[$guarantor->status] ?? 'released' }}">
                    {{ ucfirst($guarantor->status ?? 'Unknown') }}
                </span>
            </div>
        </div>

    </div>

    {{-- STATUS UPDATE --}}

    @can('edit guarantors')

        <div class="gp-card">

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                <div>
                    <h2 class="gp-section-title">Update guarantor status</h2>
                    <p class="gp-subheading">
                        Change the current status of this guarantee record.
                    </p>
                </div>

                <form action="{{ route('guarantors.status', $guarantor) }}"
                      method="POST"
                      class="gp-status-form">

                    @csrf
                    @method('PATCH')

                    <select name="status" class="gp-status-select">
                        @foreach(['pending', 'active', 'rejected', 'released'] as $status)
                            <option value="{{ $status }}" @selected($guarantor->status === $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" class="gp-button gp-primary">
                        <i data-lucide="refresh-cw" class="h-4 w-4"></i>
                        Update status
                    </button>

                </form>

            </div>

        </div>

    @endcan

    {{-- PERSONAL INFORMATION --}}

    <div class="gp-card">

        <h2 class="gp-section-title">Personal information</h2>

        <div class="gp-detail-grid">

            <div>
                <p class="gp-label">Full name</p>
                <p class="gp-value">{{ $guarantor->full_name ?: '—' }}</p>
            </div>

            <div>
                <p class="gp-label">National ID</p>
                <p class="gp-value">{{ $guarantor->national_id ?: '—' }}</p>
            </div>

            <div>
                <p class="gp-label">Phone</p>
                <p class="gp-value">{{ $guarantor->phone ?: '—' }}</p>
            </div>

            <div>
                <p class="gp-label">Alternative phone</p>
                <p class="gp-value">{{ $guarantor->alternative_phone ?: '—' }}</p>
            </div>

            <div>
                <p class="gp-label">Email</p>
                <p class="gp-value">{{ $guarantor->email ?: '—' }}</p>
            </div>

            <div>
                <p class="gp-label">Relationship to customer</p>
                <p class="gp-value">{{ $guarantor->relationship ?: '—' }}</p>
            </div>

            <div>
                <p class="gp-label">Occupation</p>
                <p class="gp-value">{{ $guarantor->occupation ?: '—' }}</p>
            </div>

            <div>
                <p class="gp-label">Employer</p>
                <p class="gp-value">{{ $guarantor->employer_name ?: '—' }}</p>
            </div>

            <div>
                <p class="gp-label">County</p>
                <p class="gp-value">{{ $guarantor->county ?: '—' }}</p>
            </div>

            <div>
                <p class="gp-label">Sub-county</p>
                <p class="gp-value">{{ $guarantor->sub_county ?: '—' }}</p>
            </div>

            <div>
                <p class="gp-label">Ward</p>
                <p class="gp-value">{{ $guarantor->ward ?: '—' }}</p>
            </div>

            <div>
                <p class="gp-label">Village / Estate</p>
                <p class="gp-value">{{ $guarantor->village ?: '—' }}</p>
            </div>

            <div>
                <p class="gp-label">Registered customer</p>
                <p class="gp-value">
                    {{ $guarantor->registeredGuarantor
                        ? collect([
                            $guarantor->registeredGuarantor->first_name,
                            $guarantor->registeredGuarantor->middle_name,
                            $guarantor->registeredGuarantor->last_name,
                        ])->filter()->implode(' ')
                        : 'Not linked to a registered customer' }}
                </p>
            </div>

            <div>
                <p class="gp-label">Registered customer number</p>
                <p class="gp-value">
                    {{ $guarantor->registeredGuarantor?->customer_number ?? '—' }}
                </p>
            </div>

            <div class="sm:col-span-2 lg:col-span-3">
                <p class="gp-label">Physical address</p>
                <p class="gp-value">
                    {{ $guarantor->physical_address ?: '—' }}
                </p>
            </div>

        </div>

    </div>

    {{-- ADDITIONAL NOTES --}}

    <div class="gp-card">

        <h2 class="gp-section-title">Additional notes</h2>

        <p class="mt-3 whitespace-pre-line text-sm app-muted">
            {{ $guarantor->notes ?: 'No additional notes recorded.' }}
        </p>

    </div>

    {{-- RECORD INFORMATION --}}

    <div class="gp-card">

        <h2 class="gp-section-title">Record information</h2>

        <div class="gp-detail-grid">

            <div>
                <p class="gp-label">Guarantor record number</p>
                <p class="gp-value">#{{ $guarantor->id }}</p>
            </div>

            <div>
                <p class="gp-label">Registered by</p>
                <p class="gp-value">
                    {{ $guarantor->createdBy?->name ?? 'System' }}
                </p>
            </div>

            <div>
                <p class="gp-label">Registration date</p>
                <p class="gp-value">
                    {{ $guarantor->created_at?->format('d M Y, h:i A') ?? '—' }}
                </p>
            </div>

            <div>
                <p class="gp-label">Last updated</p>
                <p class="gp-value">
                    {{ $guarantor->updated_at?->format('d M Y, h:i A') ?? '—' }}
                </p>
            </div>

        </div>

    </div>

    {{-- DELETE ACTION --}}

    @can('delete guarantors')

        @if($guarantor->status !== 'active')

            <div class="flex justify-end">

                <form action="{{ route('guarantors.destroy', $guarantor) }}"
                      method="POST"
                      onsubmit="return confirm('Are you sure you want to delete this guarantor record?')">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="gp-button"
                            style="background:#fff;color:#b91c1c;border-color:#fecaca;">

                        <i data-lucide="trash-2" class="h-4 w-4"></i>
                        Delete this guarantor

                    </button>

                </form>

            </div>

        @endif

    @endcan

</div>

@endsection
