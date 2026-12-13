
@extends('layouts.app')

@section('title', 'Staff Management')
@section('page-title', 'Staff Management')

@section('content')

<style>
    /* =====================================================
       LENDAXIS - STAFF MANAGEMENT
       COMBINED FILTER + EMPLOYEE DIRECTORY
    ===================================================== */

    .staff-page {
        --sp-navy: #1e3a8a;
        --sp-navy-dark: #172f70;
        --sp-border: #d6dfed;
        --sp-muted: #64748b;
        --sp-text: #243653;
        --sp-surface: #ffffff;
        --sp-field: #ffffff;
        --sp-soft: #f3f6fc;
        --sp-header: #e4eaf6;
        --sp-row-even: #eaf0fa;
        --sp-row-hover: #dce7f8;
        --sp-radius: 8px;

        width: 100%;
        max-width: none;
        color: var(--sp-text);
    }

    .staff-page,
    .staff-page * {
        box-sizing: border-box;
    }

    /* HEADER */

    .staff-page .sp-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 17px;
    }

    .staff-page .sp-title {
        color: var(--sp-text);
        font-size: 21px;
        font-weight: 800;
        letter-spacing: -.4px;
    }

    .staff-page .sp-subtitle {
        margin-top: 5px;
        color: var(--sp-muted);
        font-size: 11px;
    }

    /* BUTTONS */

    .staff-page .sp-button {
        display: inline-flex;
        min-height: 38px;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 8px 14px;
        border: 1px solid transparent;
        border-radius: 7px;
        font-family: inherit;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease;
    }

    .staff-page .sp-button-primary {
        color: #fff;
        background: var(--sp-navy);
        border-color: var(--sp-navy);
    }

    .staff-page .sp-button-primary:hover {
        color: #fff;
        background: var(--sp-navy-dark);
        border-color: var(--sp-navy-dark);
    }

    .staff-page .sp-button-secondary {
        color: var(--sp-text);
        background: var(--sp-surface);
        border-color: var(--sp-border);
    }

    .staff-page .sp-button-secondary:hover {
        background: var(--sp-soft);
        border-color: #b8c7df;
    }

    /* STATISTICS */

    .staff-page .sp-stat-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 17px;
    }

    .staff-page .sp-stat-card {
        min-width: 0;
        padding: 15px;
        background: var(--sp-surface);
        border: 1px solid var(--sp-border);
        border-radius: var(--sp-radius);
    }

    .staff-page .sp-stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .staff-page .sp-stat-label {
        color: var(--sp-muted);
        font-size: 11px;
        font-weight: 700;
    }

    .staff-page .sp-stat-icon {
        display: flex;
        width: 31px;
        height: 31px;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        color: var(--sp-navy);
        background: var(--sp-soft);
        border-radius: 7px;
    }

    .staff-page .sp-stat-value {
        margin-top: 12px;
        color: var(--sp-text);
        font-size: 25px;
        font-weight: 800;
    }

    /* MAIN DIRECTORY CARD */

    .staff-page .sp-card {
        min-width: 0;
        background: var(--sp-surface);
        border: 1px solid var(--sp-border);
        border-radius: var(--sp-radius);
        box-shadow: none;
    }

    .staff-page .sp-directory-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 15px 17px;
        border-bottom: 1px solid var(--sp-border);
    }

    .staff-page .sp-section-title {
        color: var(--sp-text);
        font-size: 13px;
        font-weight: 800;
    }

    .staff-page .sp-section-description {
        margin-top: 4px;
        color: var(--sp-muted);
        font-size: 10px;
    }

    /* FILTER BAR - INSIDE DIRECTORY CARD */

    .staff-page .sp-filter-section {
        padding: 13px 17px;
        background: var(--sp-surface);
        border-bottom: 1px solid var(--sp-border);
    }

    .staff-page .sp-filter-form {
        display: grid;
        grid-template-columns: minmax(220px, 1.7fr) minmax(155px, 1fr) minmax(155px, 1fr) auto;
        align-items: center;
        gap: 9px;
    }

    .staff-page .sp-input {
        display: block;
        width: 100%;
        min-width: 0;
        min-height: 39px;
        padding: 9px 11px;
        color: var(--sp-text);
        background: var(--sp-field);
        border: 1px solid var(--sp-border);
        border-radius: 7px;
        outline: none;
        box-shadow: none;
        font-family: inherit;
        font-size: 11px;
        transition: border-color .15s ease;
    }

    .staff-page .sp-input::placeholder {
        color: #94a3b8;
    }

    .staff-page .sp-input:hover {
        border-color: #b8c7df;
    }

    .staff-page .sp-input:focus {
        border: 1px solid var(--sp-navy);
        outline: none;
        box-shadow: none;
    }

    .staff-page .sp-filter-actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    /* CUSTOM FILTER DROPDOWNS */

    .staff-page .sp-dropdown {
        position: relative;
        min-width: 0;
    }

    .staff-page .sp-dropdown-trigger {
        display: flex;
        width: 100%;
        min-height: 39px;
        align-items: center;
        justify-content: space-between;
        gap: 9px;
        padding: 8px 11px;
        color: var(--sp-text);
        background: var(--sp-field);
        border: 1px solid var(--sp-border);
        border-radius: 7px;
        outline: none;
        box-shadow: none;
        font-family: inherit;
        font-size: 11px;
        font-weight: 600;
        text-align: left;
        cursor: pointer;
        transition: border-color .15s ease;
    }

    .staff-page .sp-dropdown-trigger:hover {
        border-color: #b8c7df;
    }

    .staff-page .sp-dropdown.is-open .sp-dropdown-trigger,
    .staff-page .sp-dropdown-trigger:focus-visible {
        border: 1px solid var(--sp-navy);
        outline: none;
        box-shadow: none;
    }

    .staff-page .sp-dropdown-label {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .staff-page .sp-dropdown-chevron {
        width: 14px;
        height: 14px;
        flex-shrink: 0;
        color: var(--sp-muted);
        transition: transform .15s ease;
    }

    .staff-page .sp-dropdown.is-open .sp-dropdown-chevron {
        transform: rotate(180deg);
    }

    .staff-page .sp-dropdown-menu {
        position: absolute;
        z-index: 80;
        top: calc(100% + 6px);
        left: 0;
        display: none;
        width: 100%;
        min-width: 175px;
        max-height: 260px;
        padding: 5px;
        overflow-y: auto;
        background: #ffffff;
        border: 1px solid #cbd5e8;
        border-radius: 7px;
        box-shadow: 0 8px 22px rgba(30, 58, 138, .13);
    }

    .staff-page .sp-dropdown.is-open .sp-dropdown-menu {
        display: block;
    }

    .staff-page .sp-dropdown-option {
        display: flex;
        width: 100%;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 9px 10px;
        color: #243653;
        background: transparent;
        border: 0;
        border-radius: 5px;
        font-family: inherit;
        font-size: 11px;
        font-weight: 600;
        text-align: left;
        cursor: pointer;
        transition: background .12s ease, color .12s ease;
    }

    .staff-page .sp-dropdown-option:hover {
        color: #1e3a8a;
        background: #e8edf9;
    }

    .staff-page .sp-dropdown-option.is-selected {
        color: #1e3a8a;
        background: #e8edf9;
        font-weight: 800;
    }

    .staff-page .sp-option-check {
        width: 13px;
        height: 13px;
        flex-shrink: 0;
    }

    /* TABLE - CUSTOMER DIRECTORY COLOURS */

    .staff-page .sp-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .staff-page .sp-table {
        width: 100%;
        min-width: 1120px;
        border-collapse: separate;
        border-spacing: 0;
        color: #243653;
        font-size: 12px;
        text-align: left;
    }

    .staff-page .sp-table thead th {
        padding: 11px 13px;
        color: #1e3a8a;
        background: #e4eaf6;
        border-bottom: 1px solid #cbd5e8;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .045em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .staff-page .sp-table tbody tr {
        background: #f3f6fc;
        transition: background .12s ease;
    }

    .staff-page .sp-table tbody tr:nth-child(even) {
        background: #eaf0fa;
    }

    .staff-page .sp-table tbody tr:hover {
        background: #dce7f8;
    }

    .staff-page .sp-table tbody td {
        height: 48px;
        padding: 8px 13px;
        color: #243653;
        border-bottom: 1px solid #d6dfed;
        font-size: 11px;
        vertical-align: middle;
    }

    .staff-page .sp-table tbody tr:last-child td {
        border-bottom: none;
    }

    .staff-page .sp-primary-cell {
        color: #1e3a8a;
        font-weight: 800;
    }

    .staff-page .sp-muted-cell {
        color: #64748b !important;
    }

    /* ROLE TAGS */

    .staff-page .sp-role-list {
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
        min-width: 100px;
    }

    .staff-page .sp-role {
        display: inline-flex;
        align-items: center;
        padding: 4px 7px;
        color: #1e3a8a;
        background: #e4eaf6;
        border: 1px solid #cbd5e8;
        border-radius: 5px;
        font-size: 9px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* STATUS */

    .staff-page .sp-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 9px;
        border-radius: 5px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .staff-page .sp-status-active {
        color: #15803d;
        background: #15803d14;
    }

    .staff-page .sp-status-inactive {
        color: #b7791f;
        background: #b7791f18;
    }

    .staff-page .sp-status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    /* THREE-DOT ACTION MENU */

    .staff-page .sp-actions-dropdown {
        position: relative;
        display: flex;
        justify-content: flex-end;
    }

    .staff-page .sp-actions-trigger {
        display: inline-flex;
        width: 33px;
        height: 33px;
        align-items: center;
        justify-content: center;
        color: #64748b;
        background: transparent;
        border: 1px solid transparent;
        border-radius: 6px;
        cursor: pointer;
        transition: color .15s ease, background .15s ease, border-color .15s ease;
    }

    .staff-page .sp-actions-trigger:hover,
    .staff-page .sp-actions-dropdown.is-open .sp-actions-trigger {
        color: #1e3a8a;
        background: #e4eaf6;
        border-color: #cbd5e8;
    }

    .staff-page .sp-actions-trigger svg {
        width: 18px;
        height: 18px;
    }

    .staff-page .sp-actions-menu {
        position: absolute;
        z-index: 90;
        top: calc(100% + 4px);
        right: 0;
        display: none;
        width: 175px;
        padding: 5px;
        background: #ffffff;
        border: 1px solid #cbd5e8;
        border-radius: 7px;
        box-shadow: 0 8px 22px rgba(30, 58, 138, .14);
    }

    .staff-page .sp-actions-dropdown.is-open .sp-actions-menu {
        display: block;
    }

    .staff-page .sp-menu-link,
    .staff-page .sp-menu-button {
        display: flex;
        width: 100%;
        align-items: center;
        gap: 9px;
        padding: 9px 10px;
        color: #243653;
        background: transparent;
        border: 0;
        border-radius: 5px;
        font-family: inherit;
        font-size: 11px;
        font-weight: 600;
        text-align: left;
        text-decoration: none;
        cursor: pointer;
    }

    .staff-page .sp-menu-link:hover,
    .staff-page .sp-menu-button:hover {
        color: #1e3a8a;
        background: #e8edf9;
    }

    .staff-page .sp-menu-link svg,
    .staff-page .sp-menu-button svg {
        width: 14px;
        height: 14px;
        flex-shrink: 0;
    }

    .staff-page .sp-menu-divider {
        height: 1px;
        margin: 4px 5px;
        background: #e2e8f0;
    }

    .staff-page .sp-menu-button.sp-menu-danger {
        color: #b91c1c;
    }

    .staff-page .sp-menu-button.sp-menu-danger:hover {
        color: #991b1b;
        background: #fef2f2;
    }

    /* EMPTY STATE */

    .staff-page .sp-empty {
        padding: 45px 18px;
        text-align: center;
        background: #f3f6fc;
    }

    .staff-page .sp-empty-icon {
        width: 37px;
        height: 37px;
        margin: 0 auto;
        color: #64748b;
    }

    .staff-page .sp-empty-title {
        margin-top: 12px;
        color: #243653;
        font-size: 12px;
        font-weight: 800;
    }

    .staff-page .sp-empty-description {
        margin-top: 5px;
        color: #64748b;
        font-size: 10px;
    }

    /* PAGINATION */

    .staff-page .sp-pagination {
        padding: 14px 17px;
        background: var(--sp-surface);
        border-top: 1px solid var(--sp-border);
    }

    /* DARK MODE */

    .dark .staff-page,
    [data-theme="dark"] .staff-page {
        --sp-navy: #bfdbfe;
        --sp-navy-dark: #dbeafe;
        --sp-border: #354761;
        --sp-muted: #9aabc2;
        --sp-text: #dbe5f4;
        --sp-surface: #1b2940;
        --sp-field: #17263c;
        --sp-soft: #202f49;
        --sp-header: #172b50;
        --sp-row-even: #202f49;
        --sp-row-hover: #2a4063;
    }

    .dark .staff-page .sp-title,
    [data-theme="dark"] .staff-page .sp-title {
        color: #e2eaf6;
    }

    .dark .staff-page .sp-table,
    [data-theme="dark"] .staff-page .sp-table {
        color: #dbe5f4;
    }

    .dark .staff-page .sp-table thead th,
    [data-theme="dark"] .staff-page .sp-table thead th {
        color: #dbeafe;
        background: #172b50;
        border-color: #354761;
    }

    .dark .staff-page .sp-table tbody tr,
    [data-theme="dark"] .staff-page .sp-table tbody tr {
        background: #1b2940;
    }

    .dark .staff-page .sp-table tbody tr:nth-child(even),
    [data-theme="dark"] .staff-page .sp-table tbody tr:nth-child(even) {
        background: #202f49;
    }

    .dark .staff-page .sp-table tbody tr:hover,
    [data-theme="dark"] .staff-page .sp-table tbody tr:hover {
        background: #2a4063;
    }

    .dark .staff-page .sp-table tbody td,
    [data-theme="dark"] .staff-page .sp-table tbody td {
        color: #dbe5f4;
        border-color: #354761;
    }

    .dark .staff-page .sp-primary-cell,
    [data-theme="dark"] .staff-page .sp-primary-cell {
        color: #bfdbfe;
    }

    .dark .staff-page .sp-role,
    [data-theme="dark"] .staff-page .sp-role {
        color: #bfdbfe;
        background: #263b5a;
        border-color: #405779;
    }

    .dark .staff-page .sp-dropdown-menu,
    [data-theme="dark"] .staff-page .sp-dropdown-menu,
    .dark .staff-page .sp-actions-menu,
    [data-theme="dark"] .staff-page .sp-actions-menu {
        background: #18181b;
        border-color: #354761;
        box-shadow: 0 8px 22px rgba(0, 0, 0, .3);
    }

    .dark .staff-page .sp-dropdown-option,
    [data-theme="dark"] .staff-page .sp-dropdown-option,
    .dark .staff-page .sp-menu-link,
    [data-theme="dark"] .staff-page .sp-menu-link,
    .dark .staff-page .sp-menu-button,
    [data-theme="dark"] .staff-page .sp-menu-button {
        color: #dbe5f4;
    }

    .dark .staff-page .sp-dropdown-option:hover,
    [data-theme="dark"] .staff-page .sp-dropdown-option:hover,
    .dark .staff-page .sp-menu-link:hover,
    [data-theme="dark"] .staff-page .sp-menu-link:hover,
    .dark .staff-page .sp-menu-button:hover,
    [data-theme="dark"] .staff-page .sp-menu-button:hover {
        color: #bfdbfe;
        background: #263b69;
    }

    .dark .staff-page .sp-dropdown-option.is-selected,
    [data-theme="dark"] .staff-page .sp-dropdown-option.is-selected {
        color: #bfdbfe;
        background: #263b69;
    }

    .dark .staff-page .sp-menu-divider,
    [data-theme="dark"] .staff-page .sp-menu-divider {
        background: #354761;
    }

    .dark .staff-page .sp-actions-trigger:hover,
    [data-theme="dark"] .staff-page .sp-actions-trigger:hover,
    .dark .staff-page .sp-actions-dropdown.is-open .sp-actions-trigger,
    [data-theme="dark"] .staff-page .sp-actions-dropdown.is-open .sp-actions-trigger {
        color: #bfdbfe;
        background: #263b69;
        border-color: #405779;
    }

    .dark .staff-page .sp-empty,
    [data-theme="dark"] .staff-page .sp-empty {
        background: #1b2940;
    }

    .dark .staff-page .sp-empty-title,
    [data-theme="dark"] .staff-page .sp-empty-title {
        color: #dbe5f4;
    }

    .dark .staff-page .sp-empty-description,
    [data-theme="dark"] .staff-page .sp-empty-description {
        color: #9aabc2;
    }

    .dark .staff-page .sp-button-primary,
    [data-theme="dark"] .staff-page .sp-button-primary {
        color: #10213b;
        background: #bfdbfe;
        border-color: #bfdbfe;
    }

    .dark .staff-page .sp-button-primary:hover,
    [data-theme="dark"] .staff-page .sp-button-primary:hover {
        color: #10213b;
        background: #dbeafe;
        border-color: #dbeafe;
    }

    .dark .staff-page .sp-status-active,
    [data-theme="dark"] .staff-page .sp-status-active {
        color: #86efac;
        background: #15803d25;
    }

    .dark .staff-page .sp-status-inactive,
    [data-theme="dark"] .staff-page .sp-status-inactive {
        color: #fcd34d;
        background: #b7791f25;
    }

    .dark .staff-page .sp-empty,
    [data-theme="dark"] .staff-page .sp-empty {
        background: #1b2940;
    }

    /* RESPONSIVE */

    @media (max-width: 1050px) {
        .staff-page .sp-filter-form {
            grid-template-columns: minmax(180px, 1.5fr) minmax(140px, 1fr) minmax(140px, 1fr);
        }

        .staff-page .sp-filter-actions {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 767px) {
        .staff-page .sp-stat-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .staff-page .sp-filter-form {
            grid-template-columns: 1fr 1fr;
        }

        .staff-page .sp-filter-form > .sp-input {
            grid-column: 1 / -1;
        }

        .staff-page .sp-filter-actions {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 480px) {
        .staff-page .sp-header {
            align-items: stretch;
            flex-direction: column;
        }

        .staff-page .sp-header .sp-button {
            width: 100%;
        }

        .staff-page .sp-filter-form {
            grid-template-columns: 1fr;
        }

        .staff-page .sp-filter-form > .sp-input,
        .staff-page .sp-filter-actions {
            grid-column: auto;
        }

        .staff-page .sp-filter-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .staff-page .sp-filter-actions .sp-button {
            width: 100%;
        }
    }
</style>

<div class="staff-page space-y-4">

    {{-- PAGE HEADER --}}
    <div class="sp-header">
        <div>
            <h2 class="sp-title">Staff & Users</h2>
        </div>

        @can('create staff')
            <a href="{{ route('users.create') }}" class="sp-button sp-button-primary">
                <i data-lucide="user-plus" class="h-4 w-4"></i>
                Add Staff Member
            </a>
        @endcan
    </div>

    {{-- COMBINED FILTER AND EMPLOYEE DIRECTORY --}}
    <div class="sp-card overflow-hidden">

        {{-- DIRECTORY HEADER --}}
        <div class="sp-directory-header">
            <div>
                <h3 class="sp-section-title">Employee Directory</h3>
                <p class="sp-section-description">
                    {{ number_format($staff->total()) }} staff records
                </p>
            </div>

            <i data-lucide="users" class="h-5 w-5" style="color:var(--sp-muted)"></i>
        </div>

        {{-- SEARCH AND FILTERS --}}
        <div class="sp-filter-section">
            <form method="GET"
                  action="{{ route('users.index') }}"
                  class="sp-filter-form">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search name, email, phone or staff number..."
                    class="sp-input"
                >

                {{-- ROLE --}}
                <input type="hidden" name="role" value="{{ request('role') }}">

                <div class="sp-dropdown" data-dropdown>
                    <button type="button"
                            class="sp-dropdown-trigger"
                            data-dropdown-trigger
                            aria-haspopup="true"
                            aria-expanded="false">
                        <span class="sp-dropdown-label">
                            @if(request('role'))
                                {{ ucwords(str_replace('_', ' ', request('role'))) }}
                            @else
                                All roles
                            @endif
                        </span>
                        <i data-lucide="chevron-down" class="sp-dropdown-chevron"></i>
                    </button>

                    <div class="sp-dropdown-menu" role="menu">
                        <button type="button"
                                class="sp-dropdown-option {{ !request('role') ? 'is-selected' : '' }}"
                                data-value=""
                                data-label="All roles">
                            <span>All roles</span>
                            @if(!request('role'))
                                <i data-lucide="check" class="sp-option-check"></i>
                            @endif
                        </button>

                        @foreach($roles as $role)
                            <button type="button"
                                    class="sp-dropdown-option {{ request('role') === $role->name ? 'is-selected' : '' }}"
                                    data-value="{{ $role->name }}"
                                    data-label="{{ ucwords(str_replace('_', ' ', $role->name)) }}">
                                <span>{{ ucwords(str_replace('_', ' ', $role->name)) }}</span>
                                @if(request('role') === $role->name)
                                    <i data-lucide="check" class="sp-option-check"></i>
                                @endif
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- STATUS --}}
                <input type="hidden" name="status" value="{{ request('status') }}">

                <div class="sp-dropdown" data-dropdown>
                    <button type="button"
                            class="sp-dropdown-trigger"
                            data-dropdown-trigger
                            aria-haspopup="true"
                            aria-expanded="false">
                        <span class="sp-dropdown-label">
                            @switch(request('status'))
                                @case('active')
                                    Active
                                    @break
                                @case('inactive')
                                    Inactive
                                    @break
                                @default
                                    All statuses
                            @endswitch
                        </span>
                        <i data-lucide="chevron-down" class="sp-dropdown-chevron"></i>
                    </button>

                    <div class="sp-dropdown-menu" role="menu">
                        @foreach([
                            '' => 'All statuses',
                            'active' => 'Active',
                            'inactive' => 'Inactive',
                        ] as $value => $label)
                            <button type="button"
                                    class="sp-dropdown-option {{ request('status', '') === $value ? 'is-selected' : '' }}"
                                    data-value="{{ $value }}"
                                    data-label="{{ $label }}">
                                <span>{{ $label }}</span>
                                @if(request('status', '') === $value)
                                    <i data-lucide="check" class="sp-option-check"></i>
                                @endif
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- FILTER BUTTONS --}}
                <div class="sp-filter-actions">
                    <button type="submit" class="sp-button sp-button-primary">
                        <i data-lucide="search" class="h-4 w-4"></i>
                        Search
                    </button>

                    <a href="{{ route('users.index') }}"
                       class="sp-button sp-button-secondary">
                        <i data-lucide="rotate-ccw" class="h-4 w-4"></i>
                        Clear
                    </a>
                </div>
            </form>
        </div>

        {{-- EMPLOYEE TABLE --}}
        <div class="sp-table-wrap">
            <table class="sp-table">
                <thead>
                    <tr>
                        <th>Employee Name</th>
                        <th>Email Address</th>
                        <th>Phone Number</th>
                        <th>Staff Number</th>
                        <th>Role</th>
                        <th>Organisation</th>
                        <th>Unit Type</th>
                        <th>Status</th>
                        <th style="text-align:right">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($staff as $person)
                        <tr>
                            <td>
                                <div class="flex items-center gap-2">
                                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-md font-extrabold"
                                         style="color:#1e3a8a;background:#e4eaf6">
                                        {{ strtoupper(substr($person->name, 0, 1)) }}
                                    </div>
                                    <span class="sp-primary-cell">{{ $person->name }}</span>
                                </div>
                            </td>

                            <td>{{ $person->email }}</td>

                            <td>{{ $person->phone ?: '—' }}</td>

                            <td>{{ $person->employee_number ?: '—' }}</td>

                            <td>
                                <div class="sp-role-list">
                                    @forelse($person->roles as $role)
                                        <span class="sp-role">
                                            {{ ucwords(str_replace('_', ' ', $role->name)) }}
                                        </span>
                                    @empty
                                        <span class="sp-muted-cell">No role</span>
                                    @endforelse
                                </div>
                            </td>

                            <td>
                                <span class="font-semibold">
                                    {{ $person->branch?->name ?? $person->area?->name ?? $person->region?->name ?? 'Head Office' }}
                                </span>
                            </td>

                            <td>
                                @if($person->branch)
                                    Branch
                                @elseif($person->area)
                                    Area
                                @elseif($person->region)
                                    Region
                                @else
                                    Head Office
                                @endif
                            </td>

                            <td>
                                @if($person->is_active)
                                    <span class="sp-status sp-status-active">
                                        <span class="sp-status-dot"></span>
                                        Active
                                    </span>
                                @else
                                    <span class="sp-status sp-status-inactive">
                                        <span class="sp-status-dot"></span>
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            {{-- ACTIONS --}}
                            <td>
                                <div class="sp-actions-dropdown" data-dropdown>
                                    <button type="button"
                                            class="sp-actions-trigger"
                                            data-dropdown-trigger
                                            aria-label="Staff actions"
                                            aria-haspopup="true"
                                            aria-expanded="false"
                                            title="Actions">
                                        <i data-lucide="more-vertical"></i>
                                    </button>

                                    <div class="sp-actions-menu" role="menu">
                                        @can('view staff')
                                            <a href="{{ route('users.show', $person) }}"
                                               class="sp-menu-link"
                                               role="menuitem">
                                                <i data-lucide="eye"></i>
                                                View Details
                                            </a>
                                        @endcan

                                        @can('edit staff')
                                            <a href="{{ route('users.edit', $person) }}"
                                               class="sp-menu-link"
                                               role="menuitem">
                                                <i data-lucide="pencil"></i>
                                                Edit Staff
                                            </a>

                                            @if($person->id !== auth()->id())
                                                <div class="sp-menu-divider"></div>

                                                <form method="POST"
                                                      action="{{ route('users.toggle', $person) }}"
                                                      onsubmit="return confirm('Change this staff account status?')">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                            class="sp-menu-button {{ $person->is_active ? 'sp-menu-danger' : '' }}"
                                                            role="menuitem">
                                                        <i data-lucide="{{ $person->is_active ? 'user-x' : 'user-check' }}"></i>
                                                        {{ $person->is_active ? 'Deactivate Account' : 'Activate Account' }}
                                                    </button>
                                                </form>
                                            @endif
                                        @endcan

                                        @cannot('view staff')
                                            @cannot('edit staff')
                                                <span class="sp-menu-link" style="color:#94a3b8">
                                                    No available actions
                                                </span>
                                            @endcannot
                                        @endcannot
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9">
                                <div class="sp-empty">
                                    <i data-lucide="users" class="sp-empty-icon"></i>
                                    <p class="sp-empty-title">No staff members found</p>
                                    <p class="sp-empty-description">
                                        Try changing your search filters or add a staff member.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="sp-pagination">
            {{ $staff->links() }}
        </div>

    </div>
</div>

{{-- DROPDOWN INTERACTION --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const dropdowns = document.querySelectorAll('.staff-page [data-dropdown]');

    function closeDropdown(dropdown) {
        dropdown.classList.remove('is-open');

        const trigger = dropdown.querySelector('[data-dropdown-trigger]');

        if (trigger) {
            trigger.setAttribute('aria-expanded', 'false');
        }
    }

    function closeAllDropdowns(except = null) {
        dropdowns.forEach(function (dropdown) {
            if (dropdown !== except) {
                closeDropdown(dropdown);
            }
        });
    }

    dropdowns.forEach(function (dropdown) {
        const trigger = dropdown.querySelector('[data-dropdown-trigger]');
        const options = dropdown.querySelectorAll('.sp-dropdown-option');

        if (!trigger) return;

        trigger.addEventListener('click', function (event) {
            event.stopPropagation();

            const willOpen = !dropdown.classList.contains('is-open');

            closeAllDropdowns(dropdown);

            dropdown.classList.toggle('is-open', willOpen);
            trigger.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        });

        options.forEach(function (option) {
            option.addEventListener('click', function (event) {
                event.stopPropagation();

                const hiddenInput = dropdown.previousElementSibling;
                const label = option.dataset.label || option.textContent.trim();
                const value = option.dataset.value ?? '';

                if (hiddenInput && hiddenInput.matches('input[type="hidden"]')) {
                    hiddenInput.value = value;
                }

                const labelElement = trigger.querySelector('.sp-dropdown-label');

                if (labelElement) {
                    labelElement.textContent = label;
                }

                options.forEach(function (item) {
                    item.classList.remove('is-selected');
                    item.querySelector('.sp-option-check')?.remove();
                });

                option.classList.add('is-selected');

                const check = document.createElement('i');
                check.setAttribute('data-lucide', 'check');
                check.className = 'sp-option-check';
                option.appendChild(check);

                closeDropdown(dropdown);

                if (window.lucide) {
                    window.lucide.createIcons();
                }
            });
        });
    });

    document.addEventListener('click', function (event) {
        if (!event.target.closest('.staff-page [data-dropdown]')) {
            closeAllDropdowns();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeAllDropdowns();
        }
    });
});
</script>

@endsection
