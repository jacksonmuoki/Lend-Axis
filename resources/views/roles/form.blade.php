@extends('layouts.app')

@section('title', $pageTitle)

@section('content')

@php
    $selected = old('permissions', $selectedPermissions);
    $selected = is_array($selected) ? array_map('intval', $selected) : [];
@endphp

<style>
    .roles-form-page {
        --rf-primary: #1e3a8a;
        --rf-primary-hover: #172f70;
        --rf-text: #243653;
        --rf-muted: #64748b;
        --rf-border: #cbd5e8;
        --rf-surface: #ffffff;
        --rf-soft: #f8fafc;
        --rf-icon-bg: #e4eaf6;
        --rf-selected: #eff4ff;

        width: 100%;
        color: var(--rf-text);
    }

    /* PAGE HEADER */
    .roles-form-page .rf-heading {
        color: var(--rf-text);
        font-size: 19px;
        font-weight: 900;
        line-height: 1.4;
    }

    .roles-form-page .rf-description {
        margin-top: 4px;
        color: var(--rf-muted);
        font-size: 11px;
        line-height: 1.6;
    }

    /* BUTTONS */
    .roles-form-page .rf-button {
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
        white-space: nowrap;
        transition: background .15s ease, border-color .15s ease, color .15s ease, transform .12s ease;
    }

    .roles-form-page .rf-button-primary {
        border-color: var(--rf-primary);
        background: var(--rf-primary);
        color: #ffffff;
    }

    .roles-form-page .rf-button-primary:hover {
        border-color: var(--rf-primary-hover);
        background: var(--rf-primary-hover);
    }

    .roles-form-page .rf-button-outline {
        border-color: var(--rf-border);
        background: var(--rf-surface);
        color: var(--rf-text);
    }

    .roles-form-page .rf-button-outline:hover {
        border-color: var(--rf-primary);
        background: var(--rf-soft);
        color: var(--rf-primary);
    }

    /* PANELS */
    .roles-form-page .rf-panel {
        overflow: hidden;
        border: 1px solid var(--rf-border);
        border-radius: 8px;
        background: var(--rf-surface);
    }

    .roles-form-page .rf-panel-header {
        padding: 17px 20px;
        border-bottom: 1px solid var(--rf-border);
    }

    .roles-form-page .rf-panel-title {
        color: var(--rf-text);
        font-size: 13px;
        font-weight: 900;
    }

    .roles-form-page .rf-panel-description {
        margin-top: 4px;
        color: var(--rf-muted);
        font-size: 11px;
        line-height: 1.6;
    }

    /* ROLE DETAILS */
    .roles-form-page .rf-details-body {
        padding: 20px;
    }

    .roles-form-page .rf-field {
        width: 100%;
        max-width: 600px;
    }

    .roles-form-page .rf-label {
        display: block;
        margin-bottom: 7px;
        color: var(--rf-text);
        font-size: 11px;
        font-weight: 800;
    }

    .roles-form-page .rf-input {
        display: block;
        width: 100%;
        min-height: 40px;
        padding: 9px 12px;
        border: 1px solid var(--rf-border);
        border-radius: 7px;
        outline: none;
        background: var(--rf-surface);
        color: var(--rf-text);
        font-size: 12px;
        transition: border-color .15s ease;
    }

    .roles-form-page .rf-input::placeholder {
        color: #94a3b8;
    }

    .roles-form-page .rf-input:focus {
        border: 1px solid var(--rf-primary);
        outline: none;
        box-shadow: none;
    }

    .roles-form-page .rf-help {
        margin-top: 7px;
        color: var(--rf-muted);
        font-size: 10px;
        line-height: 1.6;
    }

    .roles-form-page .rf-error {
        margin-top: 6px;
        color: #dc2626;
        font-size: 11px;
        font-weight: 600;
    }

    /* VALIDATION ALERT */
    .roles-form-page .rf-validation {
        padding: 13px 15px;
        border: 1px solid #fecaca;
        border-radius: 7px;
        background: #fef2f2;
        color: #991b1b;
        font-size: 11px;
        line-height: 1.6;
    }

    .roles-form-page .rf-validation-title {
        font-weight: 900;
    }

    /* PERMISSION HEADER */
    .roles-form-page .rf-permission-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 17px 20px;
        border-bottom: 1px solid var(--rf-border);
    }

    .roles-form-page .rf-selection-tools {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        flex-shrink: 0;
    }

    .roles-form-page .rf-count-bar {
        padding: 11px 20px;
        border-bottom: 1px solid var(--rf-border);
        background: var(--rf-soft);
        color: var(--rf-muted);
        font-size: 10px;
    }

    .roles-form-page .rf-count-number {
        color: var(--rf-primary);
        font-size: 12px;
        font-weight: 900;
    }

    /* PERMISSION GROUP */
    .roles-form-page .rf-group {
        padding: 19px 20px;
        border-bottom: 1px solid var(--rf-border);
    }

    .roles-form-page .rf-group:last-child {
        border-bottom: none;
    }

    .roles-form-page .rf-group-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 15px;
    }

    .roles-form-page .rf-group-title {
        color: var(--rf-text);
        font-size: 12px;
        font-weight: 900;
    }

    .roles-form-page .rf-group-description {
        margin-top: 4px;
        color: var(--rf-muted);
        font-size: 10px;
    }

    .roles-form-page .rf-group-toggle {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        min-height: 34px;
        color: var(--rf-muted);
        font-size: 10px;
        font-weight: 800;
        cursor: pointer;
        white-space: nowrap;
    }

    /* CHECKBOXES */
    .roles-form-page input[type="checkbox"] {
        width: 15px;
        height: 15px;
        flex-shrink: 0;
        accent-color: var(--rf-primary);
        cursor: pointer;
    }

    /* PERMISSION CARDS */
    .roles-form-page .rf-permission-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
    }

    .roles-form-page .rf-permission-card {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
        min-height: 57px;
        padding: 10px 12px;
        border: 1px solid var(--rf-border);
        border-radius: 7px;
        background: var(--rf-surface);
        cursor: pointer;
        transition: border-color .15s ease, background .15s ease;
    }

    .roles-form-page .rf-permission-card:hover {
        border-color: #94a9d1;
        background: var(--rf-soft);
    }

    .roles-form-page .rf-permission-card:has(input:checked) {
        border-color: var(--rf-primary);
        background: var(--rf-selected);
    }

    .roles-form-page .rf-permission-content {
        display: block;
        min-width: 0;
    }

    .roles-form-page .rf-permission-name {
        display: block;
        color: var(--rf-text);
        font-size: 11px;
        font-weight: 800;
        line-height: 1.5;
    }

    .roles-form-page .rf-permission-key {
        display: block;
        margin-top: 3px;
        color: var(--rf-muted);
        font-size: 9px;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    /* FOOTER */
    .roles-form-page .rf-form-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 16px 20px;
        border-top: 1px solid var(--rf-border);
        background: var(--rf-surface);
    }

    .roles-form-page .rf-footer-note {
        color: var(--rf-muted);
        font-size: 10px;
        line-height: 1.5;
    }

    .roles-form-page .rf-footer-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }

    /* DARK MODE */
    .dark .roles-form-page,
    [data-theme="dark"] .roles-form-page {
        --rf-text: #dbe5f4;
        --rf-muted: #94a3b8;
        --rf-border: #354761;
        --rf-surface: #1e293b;
        --rf-soft: #17243a;
        --rf-icon-bg: #172b50;
        --rf-selected: #1b3155;
    }

    .dark .roles-form-page .rf-input,
    [data-theme="dark"] .roles-form-page .rf-input {
        color: var(--rf-text);
        background: #17243a;
    }

    .dark .roles-form-page .rf-input:focus,
    [data-theme="dark"] .roles-form-page .rf-input:focus {
        border-color: #6685c5;
    }

    .dark .roles-form-page .rf-button-outline,
    [data-theme="dark"] .roles-form-page .rf-button-outline {
        border-color: var(--rf-border);
        background: var(--rf-surface);
        color: var(--rf-text);
    }

    .dark .roles-form-page .rf-button-outline:hover,
    [data-theme="dark"] .roles-form-page .rf-button-outline:hover {
        border-color: #6685c5;
        background: #243550;
        color: #dbeafe;
    }

    .dark .roles-form-page .rf-permission-card:has(input:checked),
    [data-theme="dark"] .roles-form-page .rf-permission-card:has(input:checked) {
        border-color: #6685c5;
        background: #1b3155;
    }

    .dark .roles-form-page .rf-validation,
    [data-theme="dark"] .roles-form-page .rf-validation {
        border-color: #7f1d1d;
        background: #450a0a;
        color: #fca5a5;
    }

    .dark .roles-form-page .rf-count-number,
    [data-theme="dark"] .roles-form-page .rf-count-number {
        color: #93b4f5;
    }

    /* RESPONSIVE */
    @media (max-width: 1023px) {
        .roles-form-page .rf-permission-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 767px) {
        .roles-form-page .rf-permission-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .roles-form-page .rf-form-footer {
            align-items: flex-start;
            flex-direction: column;
        }

        .roles-form-page .rf-footer-actions {
            width: 100%;
        }

        .roles-form-page .rf-footer-actions .rf-button {
            flex: 1;
        }
    }

    /* SMALL PHONE SCREENS */
    @media (max-width: 480px) {
        .roles-form-page .rf-heading {
            font-size: 17px;
        }

        .roles-form-page .rf-panel-header,
        .roles-form-page .rf-details-body,
        .roles-form-page .rf-group {
            padding: 15px;
        }

        .roles-form-page .rf-permission-header {
            padding: 15px;
        }

        .roles-form-page .rf-count-bar {
            padding: 10px 15px;
        }

        .roles-form-page .rf-permission-grid {
            grid-template-columns: 1fr;
        }

        .roles-form-page .rf-group-heading {
            align-items: flex-start;
        }

        .roles-form-page .rf-selection-tools {
            width: 100%;
        }

        .roles-form-page .rf-selection-tools .rf-button {
            flex: 1;
        }

        /* Keep Cancel left and Save right on the same row */
        .roles-form-page .rf-form-footer {
            align-items: stretch;
            flex-direction: column;
            gap: 12px;
            padding: 14px 15px;
        }

        .roles-form-page .rf-footer-actions {
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            gap: 9px;
        }

        .roles-form-page .rf-footer-actions .rf-button {
            flex: 1 1 0;
            width: 0;
            min-width: 0;
            min-height: 40px;
            padding: 9px 8px;
            font-size: 10px;
        }

        /* Cancel button red hover and pressed effect */
        .roles-form-page .rf-cancel-button {
            border-color: #fecaca;
            background: #fff;
            color: #dc2626;
            transition: background .15s ease, border-color .15s ease, color .15s ease, transform .12s ease;
        }

        .roles-form-page .rf-cancel-button:hover {
            border-color: #dc2626;
            background: #fef2f2;
            color: #b91c1c;
        }

        .roles-form-page .rf-cancel-button:active {
            transform: scale(.96);
            border-color: #b91c1c;
            background: #fee2e2;
            color: #991b1b;
        }

        .dark .roles-form-page .rf-cancel-button,
        [data-theme="dark"] .roles-form-page .rf-cancel-button {
            border-color: #7f1d1d;
            background: #1e293b;
            color: #fca5a5;
        }

        .dark .roles-form-page .rf-cancel-button:hover,
        [data-theme="dark"] .roles-form-page .rf-cancel-button:hover {
            border-color: #ef4444;
            background: #450a0a;
            color: #fecaca;
        }

        .dark .roles-form-page .rf-cancel-button:active,
        [data-theme="dark"] .roles-form-page .rf-cancel-button:active {
            background: #7f1d1d;
            color: #fff;
        }
    }

    @media (max-width: 360px) {
        .roles-form-page .rf-footer-actions {
            gap: 7px;
        }

        .roles-form-page .rf-footer-actions .rf-button {
            padding-right: 5px;
            padding-left: 5px;
            font-size: 9px;
        }
    }
</style>

<div class="roles-form-page mx-auto w-full max-w-7xl space-y-5">
    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="rf-validation">
            <p class="rf-validation-title">Please correct the following:</p>

            <ul class="mt-2 list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ $role ? route('roles.update', $role) : route('roles.store') }}"
          class="space-y-5">

        @csrf

        @if($role)
            @method('PUT')
        @endif

        {{-- ROLE DETAILS --}}
        <div class="rf-panel">

            <div class="rf-panel-header">
                <h2 class="rf-panel-title">Role details</h2>
                <p class="rf-panel-description">
                    Use a clear name that identifies the staff role.
                </p>
            </div>

            <div class="rf-details-body">
                <div class="rf-field">
                    <label for="name" class="rf-label">
                        Role name
                    </label>

                    <input id="name"
                           name="name"
                           type="text"
                           required
                           maxlength="100"
                           value="{{ old('name', $role?->name) }}"
                           placeholder="e.g. senior_loan_officer"
                           class="rf-input">

                    <p class="rf-help">
                        Use letters, numbers, underscores or hyphens.
                        The name is stored in lowercase.
                    </p>

                    @error('name')
                        <p class="rf-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

        </div>

        {{-- PERMISSION ASSIGNMENTS --}}
        <div class="rf-panel">

            {{-- PERMISSION HEADER --}}
            <div class="rf-permission-header">
                <div>
                    <h2 class="rf-panel-title">Permission assignments</h2>
                    <p class="rf-panel-description">
                        Select what users with this role are allowed to do.
                    </p>
                </div>

                <div class="rf-selection-tools">
                    <button type="button"
                            id="selectAll"
                            class="rf-button rf-button-outline">
                        <i data-lucide="check-check" class="h-3.5 w-3.5"></i>
                        Select all
                    </button>

                    <button type="button"
                            id="clearAll"
                            class="rf-button rf-button-outline">
                        <i data-lucide="x" class="h-3.5 w-3.5"></i>
                        Clear all
                    </button>
                </div>
            </div>

            {{-- PERMISSION GROUPS --}}
            <div>
                @foreach($groups as $groupName => $permissions)

                    @php
                        $groupIds = $permissions->pluck('id')->map(fn($id) => (int) $id)->all();
                        $groupSelected = count(array_intersect($groupIds, $selected));
                    @endphp

                    <section class="permission-group rf-group"
                             data-group="{{ Str::slug($groupName) }}">

                        {{-- GROUP HEADING --}}
                        <div class="rf-group-heading">
                            <div>
                                <h3 class="rf-group-title">
                                    {{ $groupName }}
                                </h3>

                                <p class="rf-group-description">
                                    {{ $permissions->count() }} available permissions
                                </p>
                            </div>

                            <label class="rf-group-toggle">
                                <input type="checkbox"
                                       class="group-toggle"
                                       {{ $groupSelected === $permissions->count() ? 'checked' : '' }}>

                                Select group
                            </label>
                        </div>

                        {{-- PERMISSION OPTIONS --}}
                        <div class="rf-permission-grid">
                            @foreach($permissions as $permission)
                                <label class="rf-permission-card">
                                    <input type="checkbox"
                                           name="permissions[]"
                                           value="{{ $permission->id }}"
                                           class="permission-checkbox"
                                           {{ in_array((int) $permission->id, $selected, true) ? 'checked' : '' }}>

                                    <span class="rf-permission-content">
                                        <span class="rf-permission-name">
                                            {{ ucwords(str_replace(['_', '-'], ' ', $permission->name)) }}
                                        </span>

                                        <span class="rf-permission-key">
                                            {{ $permission->name }}
                                        </span>
                                    </span>
                                </label>
                            @endforeach
                        </div>

                    </section>
                @endforeach
            </div>

            {{-- FORM FOOTER --}}
            <div class="rf-form-footer">
                <p class="rf-footer-note">
                    Changes take effect for users assigned to this role.
                </p>

                <div class="rf-footer-actions">
                    <a href="{{ route('roles.index') }}"
                       class="rf-button rf-button-outline rf-cancel-button">
                        Cancel
                    </a>

                    <button type="submit"
                            class="rf-button rf-button-primary">
                        <i data-lucide="save" class="h-4 w-4"></i>
                        {{ $role ? 'Save changes' : 'Create role' }}
                    </button>
                </div>
            </div>

        </div>

    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const updateCount = () => {
        const boxes = [...document.querySelectorAll('.permission-checkbox')];

        // Update the selected count only if a count element exists.
        const countElement = document.getElementById('selectedCount');

        if (countElement) {
            countElement.textContent =
                boxes.filter(box => box.checked).length;
        }

        document.querySelectorAll('.permission-group').forEach(group => {
            const groupBoxes = [...group.querySelectorAll('.permission-checkbox')];
            const toggle = group.querySelector('.group-toggle');

            if (!toggle) return;

            const checked = groupBoxes.filter(box => box.checked).length;

            toggle.checked = groupBoxes.length > 0 && checked === groupBoxes.length;
            toggle.indeterminate = checked > 0 && checked < groupBoxes.length;
        });
    };

    document.querySelectorAll('.permission-checkbox').forEach(box => {
        box.addEventListener('change', updateCount);
    });

    document.querySelectorAll('.group-toggle').forEach(toggle => {
        toggle.addEventListener('change', function () {
            const group = this.closest('.permission-group');

            group.querySelectorAll('.permission-checkbox').forEach(box => {
                box.checked = this.checked;
            });

            updateCount();
        });
    });

    document.getElementById('selectAll')?.addEventListener('click', function () {
        document.querySelectorAll('.permission-checkbox').forEach(box => {
            box.checked = true;
        });

        updateCount();
    });

    document.getElementById('clearAll')?.addEventListener('click', function () {
        document.querySelectorAll('.permission-checkbox').forEach(box => {
            box.checked = false;
        });

        updateCount();
    });

    updateCount();

    if (window.lucide) {
        lucide.createIcons();
    }
});
</script>
@endpush