@extends('layouts.app')

@section('title', $record->name)

@section('content')

@php
    $user = auth()->user();

    $canEdit = $user->hasAnyRole(['super_admin', 'operations_manager'])
        && $user->can('edit '.$config['permission']);

    $canDelete = $user->hasAnyRole(['super_admin', 'operations_manager'])
        && $user->can('delete '.$config['permission']);

    $initial = strtoupper(substr($record->name ?? 'O', 0, 1));

    $createdDate = $record->created_at?->format('d M Y');

    $isActive = (bool) $record->is_active;

    $relatedRecords = $type === 'regions'
        ? $record->areas
        : ($type === 'areas' ? $record->branches : collect());

    $relatedLabel = $type === 'regions' ? 'Areas' : 'Branches';
@endphp

<style>
    /* =========================================
       LENDAXIS - ORGANISATION PROFILE
       MATCHED TO CUSTOMER PROFILE
    ========================================= */

    .organisation-show {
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

    .organisation-show,
    .organisation-show *,
    .organisation-show *::before,
    .organisation-show *::after {
        box-sizing: border-box;
    }

    /* DARK MODE */

    .dark .organisation-show,
    [data-theme="dark"] .organisation-show {
        --lr-border: #334155;
        --lr-muted: #94a3b8;
        --lr-text: #e2e8f0;
        --lr-surface: #111c31;
        --lr-soft: #17243a;
        --lr-icon-bg: #1e3152;
    }

    /* HEADER */

    .organisation-show .lr-heading {
        color: var(--lr-text);
        font-size: 22px;
        line-height: 1.3;
        font-weight: 800;
        letter-spacing: -.025em;
        overflow-wrap: anywhere;
    }

    .organisation-show .lr-muted {
        color: var(--lr-muted);
    }

    .organisation-show .lr-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: var(--lr-muted);
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: color .15s ease;
    }

    .organisation-show .lr-back:hover {
        color: var(--lr-navy);
    }

    .dark .organisation-show .lr-back:hover,
    [data-theme="dark"] .organisation-show .lr-back:hover {
        color: #93c5fd;
    }

    /* CARDS */

    .organisation-show .lr-card {
        min-width: 0;
        background: var(--lr-surface);
        border: 1px solid var(--lr-border);
        border-radius: 9px;
        box-shadow: none;
    }

    .organisation-show .lr-section {
        padding: 19px;
    }

    /* SECTION HEADINGS */

    .organisation-show .lr-section-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 18px;
        padding-bottom: 13px;
        border-bottom: 1px solid var(--lr-border);
    }

    .organisation-show .lr-section-icon {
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

    .dark .organisation-show .lr-section-icon,
    [data-theme="dark"] .organisation-show .lr-section-icon {
        color: #bfdbfe;
    }

    .organisation-show .lr-section-title {
        color: var(--lr-text);
        font-size: 14px;
        font-weight: 850;
        line-height: 1.4;
    }

    .organisation-show .lr-section-description {
        margin-top: 3px;
        color: var(--lr-muted);
        font-size: 11px;
    }

    /* INFORMATION FIELDS */

    .organisation-show .lr-field {
        min-width: 0;
        padding: 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #f8fafc;
    }

    .dark .organisation-show .lr-field,
    [data-theme="dark"] .organisation-show .lr-field {
        border-color: #334155;
        background: #17243a;
    }

    .organisation-show .lr-field-label {
        color: var(--lr-muted);
        font-size: 10px;
        font-weight: 800;
        line-height: 1.4;
        letter-spacing: .055em;
        text-transform: uppercase;
    }

    .organisation-show .lr-field-value {
        margin-top: 5px;
        color: var(--lr-text);
        font-size: 13px;
        font-weight: 750;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .organisation-show .lr-field-normal {
        margin-top: 5px;
        color: var(--lr-text);
        font-size: 12px;
        font-weight: 500;
        line-height: 1.7;
        overflow-wrap: anywhere;
        white-space: pre-line;
    }

    /* STATUS BADGES */

    .organisation-show .lr-status {
        display: inline-flex;
        width: fit-content;
        flex-shrink: 0;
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

    .organisation-show .lr-status-approved {
        color: #166534;
        background: #f0fdf4;
        border-color: #bbf7d0;
    }

    .organisation-show .lr-status-rejected {
        color: #b91c1c;
        background: #fef2f2;
        border-color: #fecaca;
    }

    .organisation-show .lr-status-neutral {
        color: #475569;
        background: #f1f5f9;
        border-color: #cbd5e1;
    }

    .dark .organisation-show .lr-status-approved,
    [data-theme="dark"] .organisation-show .lr-status-approved {
        background: #052e16;
        color: #86efac;
        border-color: #166534;
    }

    .dark .organisation-show .lr-status-rejected,
    [data-theme="dark"] .organisation-show .lr-status-rejected {
        background: #450a0a;
        color: #fca5a5;
        border-color: #991b1b;
    }

    .dark .organisation-show .lr-status-neutral,
    [data-theme="dark"] .organisation-show .lr-status-neutral {
        background: #334155;
        color: #cbd5e1;
        border-color: #475569;
    }

    /* MANAGER */

    .organisation-show .lr-manager {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .organisation-show .lr-manager-avatar {
        display: flex;
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border: 1px solid #cbd5e8;
        border-radius: 8px;
        background: #e4eaf6;
        color: var(--lr-navy);
        font-size: 16px;
        font-weight: 800;
    }

    .dark .organisation-show .lr-manager-avatar,
    [data-theme="dark"] .organisation-show .lr-manager-avatar {
        background: #1e3152;
        border-color: #405572;
        color: #bfdbfe;
    }

    .organisation-show .lr-manager-name {
        color: var(--lr-text);
        font-size: 13px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .organisation-show .lr-manager-email {
        margin-top: 4px;
        color: var(--lr-muted);
        font-size: 11px;
        overflow-wrap: anywhere;
    }

    .organisation-show .lr-empty {
        padding: 25px 15px;
        border: 1px dashed var(--lr-border);
        border-radius: 7px;
        background: var(--lr-soft);
        text-align: center;
    }

    .organisation-show .lr-empty-icon {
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

    /* RELATED ORGANISATION RECORDS */

    .organisation-show .lr-related-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 12px;
        border: 1px solid var(--lr-border);
        border-radius: 8px;
        background: var(--lr-soft);
        text-decoration: none;
        transition: background .15s ease, border-color .15s ease;
    }

    .organisation-show .lr-related-item:hover {
        background: #eaf0fa;
        border-color: #b8c7df;
    }

    .dark .organisation-show .lr-related-item:hover,
    [data-theme="dark"] .organisation-show .lr-related-item:hover {
        background: #263852;
        border-color: #486080;
    }

    .organisation-show .lr-related-icon {
        display: flex;
        width: 35px;
        height: 35px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--lr-border);
        border-radius: 7px;
        background: var(--lr-surface);
        color: var(--lr-navy);
    }

    .dark .organisation-show .lr-related-icon,
    [data-theme="dark"] .organisation-show .lr-related-icon {
        color: #bfdbfe;
    }

    .organisation-show .lr-related-name {
        color: var(--lr-text);
        font-size: 12px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .organisation-show .lr-related-code {
        margin-top: 4px;
        color: var(--lr-muted);
        font-size: 10px;
    }

    .organisation-show .lr-related-link {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: var(--lr-navy);
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .dark .organisation-show .lr-related-link,
    [data-theme="dark"] .organisation-show .lr-related-link {
        color: #bfdbfe;
    }

    /* ACTION BUTTONS */

    .organisation-show .lr-btn {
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

    .organisation-show .lr-btn:hover {
        background: var(--lr-soft);
        border-color: #94a3b8;
    }

    .organisation-show .lr-btn-primary {
        background: var(--lr-navy);
        border-color: var(--lr-navy);
        color: #ffffff;
    }

    .organisation-show .lr-btn-primary:hover {
        background: var(--lr-navy-dark);
        border-color: var(--lr-navy-dark);
        color: #ffffff;
    }

    .organisation-show .lr-btn-danger {
        background: #dc2626;
        border-color: #dc2626;
        color: #ffffff;
    }

    .organisation-show .lr-btn-danger:hover {
        background: #b91c1c;
        border-color: #b91c1c;
        color: #ffffff;
    }

    .organisation-show .lr-btn-success {
        background: #15803d;
        border-color: #15803d;
        color: #ffffff;
    }

    .organisation-show .lr-btn-success:hover {
        background: #166534;
        border-color: #166534;
        color: #ffffff;
    }

    .dark .organisation-show .lr-btn:not(.lr-btn-primary):not(.lr-btn-danger):not(.lr-btn-success),
    [data-theme="dark"] .organisation-show .lr-btn:not(.lr-btn-primary):not(.lr-btn-danger):not(.lr-btn-success) {
        background: #202f49;
        border-color: #405572;
        color: #dbeafe;
    }

    .dark .organisation-show .lr-btn:not(.lr-btn-primary):not(.lr-btn-danger):not(.lr-btn-success):hover,
    [data-theme="dark"] .organisation-show .lr-btn:not(.lr-btn-primary):not(.lr-btn-danger):not(.lr-btn-success):hover {
        background: #263852;
    }

    /* MANAGEMENT */

    .organisation-show .lr-management {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
    }

    .organisation-show .lr-management-title {
        color: var(--lr-text);
        font-size: 13px;
        font-weight: 850;
    }

    .organisation-show .lr-management-description {
        margin-top: 4px;
        color: var(--lr-muted);
        font-size: 11px;
        line-height: 1.6;
    }

    .organisation-show .lr-management-divider {
        border-top: 1px solid var(--lr-border);
    }

    .organisation-show .lr-danger-title {
        color: #b91c1c;
    }

    .dark .organisation-show .lr-danger-title,
    [data-theme="dark"] .organisation-show .lr-danger-title {
        color: #fca5a5;
    }

    /* RESPONSIVE */

    @media (max-width: 768px) {
        .organisation-show .lr-section {
            padding: 15px;
        }

        .organisation-show .lr-heading {
            font-size: 20px;
        }
    }

    @media (max-width: 640px) {
        .organisation-show .lr-information-heading {
            display: flex;
            align-items: center;
            flex-wrap: nowrap;
            gap: 7px;
        }

        .organisation-show .lr-information-heading > .min-w-0 {
            flex: 1 1 auto;
            min-width: 0;
        }

        .organisation-show .lr-information-actions {
            order: 3;
            flex: 0 0 auto;
            width: auto;
            margin-left: auto !important;
            padding-left: 0;
            text-align: right;
        }

        .organisation-show .lr-information-actions .lr-btn {
            width: auto;
            margin-left: auto;
            justify-content: center;
            white-space: nowrap;
        }

        .organisation-show .lr-management {
            align-items: flex-start;
            gap: 12px;
        }

        .organisation-show .lr-management > form {
            flex-shrink: 0;
        }
    }

    @media (max-width: 380px) {
        .organisation-show .lr-information-actions .lr-btn {
            min-height: 34px;
            padding: 7px 8px;
            gap: 5px;
            font-size: 9px;
        }

        .organisation-show .lr-management {
            gap: 8px;
        }

        .organisation-show .lr-management .lr-btn {
            min-height: 34px;
            padding: 7px 9px;
            font-size: 10px;
        }

        .organisation-show .lr-management-description {
            font-size: 10px;
        }
    }
</style>

<div class="organisation-show mx-auto max-w-7xl space-y-5">

    {{-- ORGANISATION INFORMATION --}}
    <section class="lr-card lr-section">

        <div class="lr-section-heading lr-information-heading">

            <div class="lr-section-icon">
                <i data-lucide="building-2" class="h-4 w-4"></i>
            </div>

            <div class="min-w-0 flex-1">
                <h2 class="lr-section-title">Organisation Info.</h2>
            </div>

            @if($canEdit)
                <div class="lr-information-actions ml-auto flex-shrink-0">
                    <a href="{{ route($type.'.edit', $record->id) }}"
                       class="lr-btn lr-btn-primary">
                        <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                        Edit {{ $config['singular'] }}
                    </a>
                </div>
            @endif

        </div>

        {{-- Two columns on small screens, three on large screens --}}
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-2 lg:grid-cols-3">

            <div class="lr-field">
                <p class="lr-field-label">Name</p>
                <p class="lr-field-value">{{ $record->name }}</p>
            </div>

            <div class="lr-field">
                <p class="lr-field-label">Code</p>
                <p class="lr-field-value">{{ $record->code ?: '—' }}</p>
            </div>

            @if($type === 'areas')

                <div class="lr-field">
                    <p class="lr-field-label">Parent region</p>
                    <p class="lr-field-value">
                        {{ $record->region?->name ?? '—' }}
                    </p>
                </div>

            @elseif($type === 'branches')

                <div class="lr-field">
                    <p class="lr-field-label">Parent area</p>
                    <p class="lr-field-value">
                        {{ $record->area?->name ?? '—' }}
                    </p>
                </div>

                <div class="lr-field">
                    <p class="lr-field-label">Region</p>
                    <p class="lr-field-value">
                        {{ $record->area?->region?->name ?? '—' }}
                    </p>
                </div>

                <div class="lr-field">
                    <p class="lr-field-label">Phone</p>
                    <p class="lr-field-value">
                        {{ $record->phone ?: '—' }}
                    </p>
                </div>

                <div class="lr-field">
                    <p class="lr-field-label">Email</p>
                    <p class="lr-field-value">
                        {{ $record->email ?: '—' }}
                    </p>
                </div>

                <div class="lr-field">
                    <p class="lr-field-label">City / Town</p>
                    <p class="lr-field-value">
                        {{ $record->city ?: '—' }}
                    </p>
                </div>

                <div class="lr-field sm:col-span-2 lg:col-span-3">
                    <p class="lr-field-label">Physical address</p>
                    <p class="lr-field-value">
                        {{ $record->address ?: '—' }}
                    </p>
                </div>

            @endif

            <div class="lr-field">
                <p class="lr-field-label">Created on</p>
                <p class="lr-field-value">
                    {{ $createdDate ?? '—' }}
                </p>
            </div>

            <div class="lr-field">
                <p class="lr-field-label">Status</p>
                <div class="mt-2">
                    @if($isActive)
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

            <div class="lr-field col-span-2 lg:col-span-3">
                <p class="lr-field-label">Description</p>
                <p class="lr-field-normal">
                    {{ $record->description ?: 'No description provided.' }}
                </p>
            </div>

        </div>

    </section>

    {{-- MANAGER INFORMATION --}}
    <section class="lr-card lr-section">

        <div class="lr-section-heading">

            <div class="lr-section-icon">
                <i data-lucide="user-round-check" class="h-4 w-4"></i>
            </div>

            <div>
                <h2 class="lr-section-title">
                    {{ $config['manager_label'] }}
                </h2>
                <p class="lr-muted mt-1 text-[11px]">
                    Assigned manager for this organisational unit
                </p>
            </div>

        </div>

        @if($manager)

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center">

                <div class="lr-manager-avatar">
                    {{ strtoupper(substr($manager->name ?? 'M', 0, 1)) }}
                </div>

                <div class="min-w-0 flex-1">

                    <p class="lr-manager-name">
                        {{ $manager->name }}
                    </p>

                    <p class="lr-manager-email">
                        {{ $manager->email ?: 'No email address recorded' }}
                    </p>

                    <div class="mt-2">
                        <span class="lr-status lr-status-approved">
                            <i data-lucide="check-circle" class="h-3 w-3"></i>
                            Assigned
                        </span>
                    </div>

                </div>

            </div>

        @else

            <div class="lr-empty">

                <div class="lr-empty-icon">
                    <i data-lucide="user-round-x" class="h-5 w-5"></i>
                </div>

                <p class="mt-3 text-xs font-extrabold"
                   style="color:var(--lr-text)">
                    No manager assigned
                </p>

                <p class="lr-muted mt-1 text-[11px]">
                    This organisational unit currently has no assigned manager.
                </p>

            </div>

        @endif

    </section>

    {{-- RELATED ORGANISATIONAL UNITS --}}
    @if(in_array($type, ['regions', 'areas']))

        <section class="lr-card lr-section">

            <div class="lr-section-heading">

                <div class="lr-section-icon">
                    @if($type === 'regions')
                        <i data-lucide="map-pinned" class="h-4 w-4"></i>
                    @else
                        <i data-lucide="building-2" class="h-4 w-4"></i>
                    @endif
                </div>

                <div class="min-w-0">
                    <h2 class="lr-section-title">
                        {{ $type === 'regions' ? 'Areas in this Region' : 'Branches in this Area' }}
                    </h2>

                    <p class="lr-muted mt-1 text-[11px]">
                        {{ $type === 'regions'
                            ? 'Organisational areas belonging to this region.'
                            : 'Branches belonging to this area.' }}
                    </p>
                </div>

                <span class="lr-status lr-status-neutral ml-auto">
                    {{ $relatedRecords->count() }} {{ strtolower($relatedLabel) }}
                </span>

            </div>

            @forelse($relatedRecords as $related)

                <a href="{{ $type === 'regions'
                        ? route('areas.show', $related->id)
                        : route('branches.show', $related->id) }}"
                   class="lr-related-item mb-3 last:mb-0">

                    <div class="flex min-w-0 items-center gap-3">

                        <div class="lr-related-icon">
                            @if($type === 'regions')
                                <i data-lucide="map-pinned" class="h-4 w-4"></i>
                            @else
                                <i data-lucide="building-2" class="h-4 w-4"></i>
                            @endif
                        </div>

                        <div class="min-w-0">
                            <p class="lr-related-name">
                                {{ $related->name }}
                            </p>

                            <p class="lr-related-code">
                                Code: {{ $related->code ?: 'Not assigned' }}
                            </p>
                        </div>

                    </div>

                    <span class="lr-related-link">
                        View details
                        <i data-lucide="chevron-right" class="h-4 w-4"></i>
                    </span>

                </a>

            @empty

                <div class="lr-empty">

                    <div class="lr-empty-icon">
                        <i data-lucide="folder-open" class="h-5 w-5"></i>
                    </div>

                    <p class="mt-3 text-xs font-extrabold"
                       style="color:var(--lr-text)">
                        {{ $type === 'regions' ? 'No areas registered' : 'No branches registered' }}
                    </p>

                    <p class="lr-muted mt-1 text-[11px]">
                        {{ $type === 'regions'
                            ? 'No areas have been added to this region.'
                            : 'No branches have been added to this area.' }}
                    </p>

                </div>

            @endforelse

        </section>

    @endif

    {{-- ORGANISATION MANAGEMENT: STATUS AND DELETE --}}
    @if($canEdit || $canDelete)

        <section class="lr-card lr-section">

            <div class="lr-section-heading">

                <div class="lr-section-icon">
                    <i data-lucide="settings-2" class="h-4 w-4"></i>
                </div>

                <div class="min-w-0 flex-1">
                    <h2 class="lr-section-title">Organisation Management</h2>
                </div>

                {{-- STATUS BADGE ON THE RIGHT --}}
                <span class="lr-status {{ $isActive ? 'lr-status-approved' : 'lr-status-neutral' }}">
                    @if($isActive)
                        <i data-lucide="check-circle" class="h-3.5 w-3.5"></i>
                        Active
                    @else
                        <i data-lucide="minus-circle" class="h-3.5 w-3.5"></i>
                        Inactive
                    @endif
                </span>

            </div>

            <div class="space-y-4">

                {{-- ACTIVATE / DEACTIVATE --}}
                @if($canEdit)

                    <div class="lr-management">

                        <div class="min-w-0">
                            <p class="lr-management-title">
                                {{ $isActive ? 'Deactivate this unit' : 'Activate this unit' }}
                            </p>

                            <p class="lr-management-description">
                                {{ $isActive
                                    ? 'Make this organisational unit inactive.'
                                    : 'Restore this organisational unit to active status.' }}
                            </p>
                        </div>

                        <form method="POST"
                              action="{{ route($type.'.toggle', $record->id) }}">

                            @csrf
                            @method('PATCH')

                            <button type="submit"
                                    class="lr-btn {{ $isActive ? '' : 'lr-btn-success' }}"
                                    @if($isActive)
                                        style="color:#b91c1c;border-color:#fecaca;"
                                    @endif>

                                @if($isActive)
                                    <i data-lucide="pause-circle" class="h-3.5 w-3.5"></i>
                                    Deactivate
                                @else
                                    <i data-lucide="check-circle" class="h-3.5 w-3.5"></i>
                                    Activate
                                @endif

                            </button>

                        </form>

                    </div>

                @endif

                {{-- DIVIDER --}}
                @if($canEdit && $canDelete)
                    <div class="lr-management-divider"></div>
                @endif

                {{-- DELETE --}}
                @if($canDelete)

                    <div class="lr-management">

                        <div class="min-w-0">
                            <p class="lr-management-title lr-danger-title">
                                Delete {{ $config['singular'] }}
                            </p>

                            <p class="lr-management-description">
                                Permanently remove this organisational record.
                                Deletion is blocked if staff or dependent units are linked.
                            </p>
                        </div>

                        <form method="POST"
                              action="{{ route($type.'.destroy', $record->id) }}"
                              onsubmit="return confirm('Are you sure you want to delete this record?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="lr-btn lr-btn-danger">
                                <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                Delete
                            </button>

                        </form>

                    </div>

                @endif

            </div>

        </section>

    @endif

</div>

@endsection