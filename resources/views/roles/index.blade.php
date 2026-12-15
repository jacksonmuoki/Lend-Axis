
@extends('layouts.app')

@section('title', 'Roles & Permissions')

@section('content')

<style>
    .roles-page {
        --rp-primary: #1e3a8a;
        --rp-primary-hover: #172f70;
        --rp-text: #243653;
        --rp-muted: #64748b;
        --rp-border: #cbd5e8;
        --rp-surface: #ffffff;
        --rp-soft: #f8fafc;
        --rp-icon-bg: #e4eaf6;

        width: 100%;
        color: var(--rp-text);
    }

    /* PAGE HEADER */
    .roles-page .rp-heading {
        color: var(--rp-text);
        font-size: 19px;
        font-weight: 900;
        line-height: 1.4;
    }

    .roles-page .rp-description {
        margin-top: 4px;
        color: var(--rp-muted);
        font-size: 11px;
        line-height: 1.6;
    }

    /* BUTTONS */
    .roles-page .rp-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 39px;
        padding: 9px 15px;
        border: 1px solid transparent;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease;
        white-space: nowrap;
    }

    .roles-page .rp-button-primary {
        background: var(--rp-primary);
        color: #ffffff;
    }

    .roles-page .rp-button-primary:hover {
        background: var(--rp-primary-hover);
    }

    .roles-page .rp-button-outline {
        border-color: var(--rp-border);
        background: var(--rp-surface);
        color: var(--rp-text);
    }

    .roles-page .rp-button-outline:hover {
        border-color: var(--rp-primary);
        background: var(--rp-soft);
        color: var(--rp-primary);
    }

    .roles-page .rp-button-danger {
        border-color: #fecaca;
        background: #ffffff;
        color: #b91c1c;
    }

    .roles-page .rp-button-danger:hover {
        border-color: #fca5a5;
        background: #fef2f2;
    }

    /* MAIN PANEL */
    .roles-page .rp-panel {
        overflow: hidden;
        border: 1px solid var(--rp-border);
        border-radius: 8px;
        background: var(--rp-surface);
    }

    .roles-page .rp-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 17px 20px;
        border-bottom: 1px solid var(--rp-border);
    }

    .roles-page .rp-panel-heading {
        min-width: 0;
    }

    .roles-page .rp-panel-title {
        color: var(--rp-text);
        font-size: 13px;
        font-weight: 900;
    }

    .roles-page .rp-panel-description {
        margin-top: 4px;
        color: var(--rp-muted);
        font-size: 11px;
    }

    .roles-page .rp-create-button {
        flex-shrink: 0;
        margin-left: auto;
    }

    /* ROLE ROWS */
    .roles-page .rp-role-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        padding: 18px 20px;
        border-bottom: 1px solid var(--rp-border);
        transition: background .15s ease;
    }

    .roles-page .rp-role-row:last-child {
        border-bottom: none;
    }

    .roles-page .rp-role-row:hover {
        background: var(--rp-soft);
    }

    .roles-page .rp-role-information {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        min-width: 0;
    }

    .roles-page .rp-role-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 39px;
        height: 39px;
        flex-shrink: 0;
        border-radius: 7px;
        background: var(--rp-icon-bg);
        color: var(--rp-primary);
    }

    .roles-page .rp-role-name {
        color: var(--rp-text);
        font-size: 12px;
        font-weight: 900;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .roles-page .rp-role-key {
        margin-top: 3px;
        color: var(--rp-muted);
        font-size: 10px;
    }

    .roles-page .rp-role-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 13px;
        margin-top: 9px;
        color: var(--rp-muted);
        font-size: 10px;
    }

    .roles-page .rp-role-meta strong {
        color: var(--rp-text);
        font-weight: 800;
    }

    /* BADGES */
    .roles-page .rp-badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 8px;
        border-radius: 5px;
        font-size: 9px;
        font-weight: 800;
        line-height: 1.4;
    }

    .roles-page .rp-badge-protected {
        border: 1px solid #fcd34d;
        background: #fffbeb;
        color: #92400e;
    }

    /* ROLE ACTIONS */
    .roles-page .rp-role-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 8px;
        flex-shrink: 0;
    }

    .roles-page .rp-protected-note {
        color: var(--rp-muted);
        font-size: 10px;
        font-weight: 700;
    }

    /* ALERTS */
    .roles-page .rp-alert {
        padding: 12px 15px;
        border: 1px solid;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 700;
        line-height: 1.6;
    }

    .roles-page .rp-alert-success {
        border-color: #bbf7d0;
        background: #f0fdf4;
        color: #166534;
    }

    .roles-page .rp-alert-error {
        border-color: #fecaca;
        background: #fef2f2;
        color: #b91c1c;
    }

    /* EMPTY STATE */
    .roles-page .rp-empty {
        padding: 45px 20px;
        text-align: center;
    }

    .roles-page .rp-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        margin: 0 auto;
        border-radius: 9px;
        background: var(--rp-icon-bg);
        color: var(--rp-primary);
    }

    .roles-page .rp-empty-title {
        margin-top: 13px;
        color: var(--rp-text);
        font-size: 13px;
        font-weight: 900;
    }

    .roles-page .rp-empty-description {
        margin-top: 5px;
        color: var(--rp-muted);
        font-size: 11px;
    }

    /* DARK MODE */
    .dark .roles-page,
    [data-theme="dark"] .roles-page {
        --rp-text: #dbe5f4;
        --rp-muted: #94a3b8;
        --rp-border: #354761;
        --rp-surface: #1e293b;
        --rp-soft: #17243a;
        --rp-icon-bg: #172b50;
    }

    .dark .roles-page .rp-badge-protected,
    [data-theme="dark"] .roles-page .rp-badge-protected {
        border-color: #854d0e;
        background: #422006;
        color: #fcd34d;
    }

    .dark .roles-page .rp-button-outline,
    [data-theme="dark"] .roles-page .rp-button-outline {
        border-color: var(--rp-border);
        background: var(--rp-surface);
        color: var(--rp-text);
    }

    .dark .roles-page .rp-button-outline:hover,
    [data-theme="dark"] .roles-page .rp-button-outline:hover {
        border-color: #6685c5;
        background: #243550;
        color: #dbeafe;
    }

    .dark .roles-page .rp-button-danger,
    [data-theme="dark"] .roles-page .rp-button-danger {
        border-color: #7f1d1d;
        background: #450a0a33;
        color: #fca5a5;
    }

    .dark .roles-page .rp-button-danger:hover,
    [data-theme="dark"] .roles-page .rp-button-danger:hover {
        background: #7f1d1d44;
    }

    .dark .roles-page .rp-alert-success,
    [data-theme="dark"] .roles-page .rp-alert-success {
        border-color: #166534;
        background: #052e16;
        color: #86efac;
    }

    .dark .roles-page .rp-alert-error,
    [data-theme="dark"] .roles-page .rp-alert-error {
        border-color: #7f1d1d;
        background: #450a0a;
        color: #fca5a5;
    }

    /* RESPONSIVE */
    @media (max-width: 767px) {
        .roles-page .rp-panel-header {
            align-items: center;
            justify-content: space-between;
            flex-wrap: nowrap;
            gap: 10px;
            padding: 15px;
        }

        .roles-page .rp-panel-heading {
            flex: 1;
            min-width: 0;
        }

        .roles-page .rp-panel-title {
            white-space: nowrap;
        }

        .roles-page .rp-create-button {
            flex-shrink: 0;
            margin-left: auto;
            width: auto;
        }

        .roles-page .rp-role-row {
            align-items: flex-start;
            flex-direction: column;
        }

        .roles-page .rp-role-actions {
            width: 100%;
            justify-content: flex-start;
            padding-left: 51px;
        }
    }

    @media (max-width: 480px) {
        .roles-page .rp-panel-header {
            padding: 13px 12px;
            gap: 8px;
        }

        .roles-page .rp-panel-title {
            font-size: 12px;
        }

        .roles-page .rp-create-button {
            min-height: 35px;
            padding: 7px 10px;
            font-size: 10px;
        }

        .roles-page .rp-create-button i {
            width: 14px;
            height: 14px;
        }

        .roles-page .rp-role-row {
            padding: 15px;
        }

        .roles-page .rp-role-actions {
            padding-left: 0;
        }

        .roles-page .rp-role-actions .rp-button {
            flex: 1;
        }

        .roles-page .rp-heading {
            font-size: 17px;
        }
    }

    @media (max-width: 340px) {
        .roles-page .rp-panel-header {
            padding-left: 10px;
            padding-right: 10px;
            gap: 5px;
        }

        .roles-page .rp-panel-title {
            font-size: 11px;
        }

        .roles-page .rp-create-button {
            padding: 6px 8px;
            gap: 5px;
            font-size: 9px;
        }
    }
</style>

<div class="roles-page mx-auto w-full max-w-7xl space-y-5">

    {{-- FLASH MESSAGES --}}
    @if(session('success'))
        <div class="rp-alert rp-alert-success">
            <div class="flex items-center gap-2">
                <i data-lucide="check-circle" class="h-4 w-4 shrink-0"></i>
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="rp-alert rp-alert-error">
            <div class="flex items-center gap-2">
                <i data-lucide="alert-circle" class="h-4 w-4 shrink-0"></i>
                {{ session('error') }}
            </div>
        </div>
    @endif

    {{-- SYSTEM ROLES --}}
    <div class="rp-panel">

        <div class="rp-panel-header">

            <div class="rp-panel-heading">
                <h2 class="rp-panel-title">System roles</h2>
            </div>

            <a href="{{ route('roles.create') }}"
               class="rp-button rp-button-primary rp-create-button">
                <i data-lucide="plus" class="h-4 w-4"></i>
                Create role
            </a>

        </div>

        <div>
            @forelse($roles as $role)

                @php
                    $protected = in_array($role->name, ['super_admin', 'operations_manager']);
                @endphp

                <div class="rp-role-row">

                    {{-- ROLE INFORMATION --}}
                    <div class="rp-role-information">

                        <div class="rp-role-icon">
                            <i data-lucide="shield-check" class="h-5 w-5"></i>
                        </div>

                        <div class="min-w-0">

                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="rp-role-name">
                                    {{ ucwords(str_replace('_', ' ', $role->name)) }}
                                </h3>

                                @if($protected)
                                    <span class="rp-badge rp-badge-protected">
                                        Protected
                                    </span>
                                @endif
                            </div>

                            <p class="rp-role-key">
                                {{ $role->name }}
                            </p>

                            <div class="rp-role-meta">
                                <span>
                                    <strong>{{ $role->users_count }}</strong>
                                    users
                                </span>

                                <span>
                                    <strong>{{ $role->permissions_count }}</strong>
                                    permissions
                                </span>
                            </div>

                        </div>
                    </div>

                    {{-- ROLE ACTIONS --}}
                    <div class="rp-role-actions">

                        @if(!$protected)

                            <a href="{{ route('roles.edit', $role) }}"
                               class="rp-button rp-button-outline">
                                <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                                Edit permissions
                            </a>

                            <form method="POST"
                                  action="{{ route('roles.destroy', $role) }}"
                                  onsubmit="return confirm('Delete this role? This action cannot be undone.')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="rp-button rp-button-danger">
                                    <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                    Delete
                                </button>
                            </form>

                        @else

                            <span class="rp-protected-note">
                                System role cannot be modified
                            </span>

                        @endif

                    </div>

                </div>

            @empty

                <div class="rp-empty">

                    <div class="rp-empty-icon">
                        <i data-lucide="shield" class="h-6 w-6"></i>
                    </div>

                    <h3 class="rp-empty-title">No roles found</h3>

                    <p class="rp-empty-description">
                        Run your role and permission seeder first.
                    </p>

                </div>

            @endforelse
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
    if (window.lucide) {
        lucide.createIcons();
    }
</script>
@endpush
