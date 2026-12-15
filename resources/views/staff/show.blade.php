
@extends('layouts.app')

@section('title', 'Staff Profile')
@section('page-title', 'Staff Profile')

@section('content')

@php
    $staffInitial = strtoupper(substr($staff->name, 0, 1));
@endphp

<style>
    .staff-profile {
        --sp-primary: #1e3a8a;
        --sp-primary-hover: #172f70;
        --sp-text: #243653;
        --sp-muted: #64748b;
        --sp-border: #cbd5e8;
        --sp-surface: #ffffff;
        --sp-soft: #f8fafc;
        --sp-icon-bg: #e4eaf6;
        --sp-radius: 8px;

        width: 100%;
        color: var(--sp-text);
    }

    /* CARDS */
    .staff-profile .lr-card {
        background: var(--sp-surface);
        border: 1px solid var(--sp-border);
        border-radius: var(--sp-radius);
        box-shadow: none;
    }

    /* PROFESSIONAL STAFF SUMMARY */
    .staff-profile .lr-profile-summary {
        position: relative;
        overflow: hidden;
        padding: 22px;
    }

    .staff-profile .lr-profile-header {
        display: flex;
        align-items: center;
        gap: 17px;
        min-width: 0;
        width: 100%;
    }

    .staff-profile .lr-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 68px;
        height: 68px;
        border: 1px solid #cbd5e8;
        border-radius: 9px;
        background: #eff4ff;
        color: var(--sp-primary);
        font-size: 26px;
        font-weight: 900;
    }

    .staff-profile .lr-profile-info {
        flex: 1 1 auto;
        min-width: 0;
    }

    .staff-profile .lr-profile-name {
        color: var(--sp-text);
        font-size: 21px;
        font-weight: 900;
        line-height: 1.3;
        overflow-wrap: anywhere;
    }

    .staff-profile .lr-profile-subtitle {
        margin-top: 4px;
        color: var(--sp-muted);
        font-size: 12px;
        font-weight: 600;
    }

    .staff-profile .lr-profile-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 7px;
        margin-top: 12px;
    }

    .staff-profile .lr-profile-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex: 0 0 auto;
        margin-left: auto;
    }

    /* SECTION CARDS */
    .staff-profile .lr-section {
        padding: 19px;
    }

    .staff-profile .lr-section-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 0;
        margin-bottom: 17px;
    }

    .staff-profile .lr-section-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 35px;
        height: 35px;
        border-radius: 7px;
        background: var(--sp-icon-bg);
        color: var(--sp-primary);
    }

    .staff-profile .lr-section-title {
        color: var(--sp-text);
        font-size: 14px;
        font-weight: 800;
        line-height: 1.4;
    }

    .staff-profile .lr-section-description {
        margin-top: 3px;
        color: var(--sp-muted);
        font-size: 11px;
        line-height: 1.5;
    }

    /* DETAIL FIELDS */
    .staff-profile .lr-field {
        min-width: 0;
        padding: 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: var(--sp-soft);
    }

    .staff-profile .lr-field-label {
        color: var(--sp-muted);
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .045em;
        line-height: 1.4;
        text-transform: uppercase;
    }

    .staff-profile .lr-field-value {
        margin-top: 5px;
        color: var(--sp-text);
        font-size: 12px;
        font-weight: 700;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .staff-profile .lr-details-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 11px;
    }

    /* BUTTONS */
    .staff-profile .lr-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 36px;
        padding: 8px 13px;
        border: 1px solid transparent;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
        white-space: nowrap;
        transition: background .15s ease, border-color .15s ease;
    }

    .staff-profile .lr-btn-primary {
        background: var(--sp-primary);
        color: #ffffff;
    }

    .staff-profile .lr-btn-primary:hover {
        background: var(--sp-primary-hover);
    }

    .staff-profile .lr-btn-outline {
        border-color: var(--sp-border);
        background: var(--sp-surface);
        color: var(--sp-text);
    }

    .staff-profile .lr-btn-outline:hover {
        background: var(--sp-soft);
    }

    /* STATUS BADGES */
    .staff-profile .lr-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        width: fit-content;
        padding: 5px 9px;
        border: 1px solid transparent;
        border-radius: 5px;
        font-size: 10px;
        font-weight: 800;
        line-height: 1.4;
        white-space: nowrap;
    }

    .staff-profile .lr-status-active {
        border-color: #a7e3c5;
        background: #ecfdf5;
        color: #15803d;
    }

    .staff-profile .lr-status-inactive {
        border-color: #f3d5a5;
        background: #fffbeb;
        color: #a16207;
    }

    /* ROLE BADGES */
    .staff-profile .lr-role {
        display: inline-flex;
        align-items: center;
        padding: 5px 9px;
        border: 1px solid #cbd5e8;
        border-radius: 5px;
        background: #eff4ff;
        color: #1e3a8a;
        font-size: 10px;
        font-weight: 800;
        line-height: 1.4;
        white-space: nowrap;
    }

    .staff-profile .lr-back-link {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: var(--sp-muted);
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
    }

    .staff-profile .lr-back-link:hover {
        color: var(--sp-primary);
    }

    /* DARK MODE */
    .dark .staff-profile,
    [data-theme="dark"] .staff-profile {
        --sp-text: #dbe5f4;
        --sp-muted: #94a3b8;
        --sp-border: #354761;
        --sp-surface: #1e293b;
        --sp-soft: #17243a;
        --sp-icon-bg: #172b50;
    }

    .dark .staff-profile .lr-field,
    [data-theme="dark"] .staff-profile .lr-field {
        border-color: #354761;
        background: #17243a;
    }

    .dark .staff-profile .lr-role,
    [data-theme="dark"] .staff-profile .lr-role {
        border-color: #40577a;
        background: #172b50;
        color: #bfdbfe;
    }

    .dark .staff-profile .lr-avatar,
    [data-theme="dark"] .staff-profile .lr-avatar {
        border-color: #40577a;
        background: #172b50;
        color: #bfdbfe;
    }

    .dark .staff-profile .lr-status-active,
    [data-theme="dark"] .staff-profile .lr-status-active {
        border-color: #166534;
        background: #14532d33;
        color: #86efac;
    }

    .dark .staff-profile .lr-status-inactive,
    [data-theme="dark"] .staff-profile .lr-status-inactive {
        border-color: #92400e;
        background: #78350f33;
        color: #fcd34d;
    }

    .dark .staff-profile .lr-btn-outline,
    [data-theme="dark"] .staff-profile .lr-btn-outline {
        border-color: #354761;
        background: #17243a;
        color: #dbe5f4;
    }

    .dark .staff-profile .lr-btn-outline:hover,
    [data-theme="dark"] .staff-profile .lr-btn-outline:hover {
        background: #243550;
    }

    /* RESPONSIVE */
    @media (max-width: 767px) {
        .staff-profile .lr-profile-summary {
            padding: 17px;
        }

        .staff-profile .lr-section {
            padding: 15px;
        }

        .staff-profile .lr-details-grid {
            gap: 9px;
        }

        .staff-profile .lr-profile-header {
            gap: 12px;
        }

        .staff-profile .lr-avatar {
            width: 57px;
            height: 57px;
            font-size: 22px;
        }

        .staff-profile .lr-profile-name {
            font-size: 18px;
        }
    }

    @media (max-width: 480px) {
        .staff-profile .lr-profile-header {
            flex-direction: row;
            align-items: flex-start;
            flex-wrap: nowrap;
            gap: 10px;
        }

        .staff-profile .lr-profile-info {
            flex: 1 1 auto;
            min-width: 0;
        }

        .staff-profile .lr-profile-actions {
            flex: 0 0 auto;
            width: auto;
            margin-left: auto;
            padding-left: 3px;
        }

        .staff-profile .lr-profile-actions .lr-btn {
            width: auto;
            min-height: 34px;
            padding: 7px 9px;
            gap: 5px;
            font-size: 10px;
        }

        .staff-profile .lr-profile-actions .lr-btn i {
            width: 12px;
            height: 12px;
        }

        .staff-profile .lr-details-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 360px) {
        .staff-profile .lr-profile-summary {
            padding: 13px;
        }

        .staff-profile .lr-profile-header {
            gap: 8px;
        }

        .staff-profile .lr-avatar {
            width: 47px;
            height: 47px;
            font-size: 19px;
        }

        .staff-profile .lr-profile-name {
            font-size: 15px;
        }

        .staff-profile .lr-profile-subtitle {
            font-size: 10px;
        }

        .staff-profile .lr-profile-actions .lr-btn {
            padding: 6px 7px;
            font-size: 9px;
        }

        .staff-profile .lr-profile-meta {
            gap: 5px;
            margin-top: 9px;
        }

        .staff-profile .lr-role,
        .staff-profile .lr-status {
            padding: 4px 6px;
            font-size: 9px;
        }
    }
</style>

<div class="staff-profile mx-auto w-full max-w-7xl space-y-5">

    {{-- STAFF PROFILE SUMMARY --}}
    <div class="lr-card lr-profile-summary">

        <div class="lr-profile-header">

            <div class="lr-avatar">
                {{ $staffInitial }}
            </div>

            <div class="lr-profile-info">
                <h2 class="lr-profile-name">
                    {{ $staff->name }}
                </h2>

                <p class="lr-profile-subtitle">
                    {{ $staff->job_title ?: 'Staff Member' }}
                </p>

                <div class="lr-profile-meta">

                    @foreach($staff->roles as $role)
                        <span class="lr-role">
                            {{ ucwords(str_replace('_', ' ', $role->name)) }}
                        </span>
                    @endforeach

                    @if($staff->is_active)
                        <span class="lr-status lr-status-active">
                            <i data-lucide="check-circle" class="h-3 w-3"></i>
                            Active Account
                        </span>
                    @else
                        <span class="lr-status lr-status-inactive">
                            <i data-lucide="minus-circle" class="h-3 w-3"></i>
                            Inactive Account
                        </span>
                    @endif

                </div>
            </div>

            @can('edit staff')
                <div class="lr-profile-actions">
                    <a href="{{ route('users.edit', $staff) }}"
                       class="lr-btn lr-btn-primary">
                        <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                        Edit Profile
                    </a>
                </div>
            @endcan

        </div>
    </div>

    {{-- STAFF DETAILS --}}
    <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">

        {{-- PERSONAL DETAILS --}}
        <div class="lr-card lr-section">

            <div class="lr-section-heading">
                <div class="lr-section-icon">
                    <i data-lucide="user-round" class="h-4 w-4"></i>
                </div>

                <div class="min-w-0">
                    <h3 class="lr-section-title">Personal Details</h3>
                    <p class="lr-section-description">
                        Staff contact and account information
                    </p>
                </div>
            </div>

            <div class="lr-details-grid">

                <div class="lr-field">
                    <p class="lr-field-label">Employee Number</p>
                    <p class="lr-field-value">
                        {{ $staff->employee_number ?: '—' }}
                    </p>
                </div>

                <div class="lr-field">
                    <p class="lr-field-label">Job Title</p>
                    <p class="lr-field-value">
                        {{ $staff->job_title ?: '—' }}
                    </p>
                </div>

                <div class="lr-field">
                    <p class="lr-field-label">Email Address</p>
                    <p class="lr-field-value">
                        {{ $staff->email ?: '—' }}
                    </p>
                </div>

                <div class="lr-field">
                    <p class="lr-field-label">Phone Number</p>
                    <p class="lr-field-value">
                        {{ $staff->phone ?: '—' }}
                    </p>
                </div>

                <div class="lr-field">
                    <p class="lr-field-label">Account Created</p>
                    <p class="lr-field-value">
                        {{ $staff->created_at?->format('d M Y, H:i') ?? '—' }}
                    </p>
                </div>

            </div>
        </div>

        {{-- ORGANISATIONAL ASSIGNMENT --}}
        <div class="lr-card lr-section">

            <div class="lr-section-heading">
                <div class="lr-section-icon">
                    <i data-lucide="network" class="h-4 w-4"></i>
                </div>

                <div class="min-w-0">
                    <h3 class="lr-section-title">Organisational Assignment</h3>
                    <p class="lr-section-description">
                        Staff regional, area and branch placement
                    </p>
                </div>
            </div>

            <div class="lr-details-grid">

                <div class="lr-field">
                    <p class="lr-field-label">Region</p>
                    <p class="lr-field-value">
                        {{ $staff->region?->name ?? 'Head Office' }}
                    </p>
                </div>

                <div class="lr-field">
                    <p class="lr-field-label">Area</p>
                    <p class="lr-field-value">
                        {{ $staff->area?->name ?? '—' }}
                    </p>
                </div>

                <div class="lr-field">
                    <p class="lr-field-label">Branch</p>
                    <p class="lr-field-value">
                        {{ $staff->branch?->name ?? '—' }}
                    </p>
                </div>

                <div class="lr-field">
                    <p class="lr-field-label">Last Updated</p>
                    <p class="lr-field-value">
                        {{ $staff->updated_at?->format('d M Y, H:i') ?? '—' }}
                    </p>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection
