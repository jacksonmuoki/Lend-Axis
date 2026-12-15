@extends('layouts.app')

@section('title', $record ? 'Edit '.$config['singular'] : 'Create '.$config['singular'])

@section('content')

@php
    $isEditing = (bool) $record;

    $pageTitle = $isEditing
        ? 'Edit '.$config['singular']
        : 'Create '.$config['singular'];

    $selectedRegionId = (string) old('region_id', $record?->region_id ?? '');
    $selectedAreaId = (string) old('area_id', $record?->area_id ?? '');
    $selectedManagerId = (string) old('manager_id', $assignedManager?->id ?? '');

    $selectedRegion = $parents->firstWhere('id', $selectedRegionId);
    $selectedArea = $parents->firstWhere('id', $selectedAreaId);
    $selectedManager = $managers->firstWhere('id', $selectedManagerId);

    $regionLabel = $selectedRegion
        ? $selectedRegion->name.' ('.$selectedRegion->code.')'
        : 'Select region';

    $areaLabel = $selectedArea
        ? $selectedArea->name.' — '.($selectedArea->region?->name ?? 'No region')
        : 'Select area';

    $managerLabel = $selectedManager
        ? $selectedManager->name.' — '.$selectedManager->email
        : 'No manager assigned';
@endphp

<style>
    /* =====================================================
       LENDAXIS - ORGANISATION FORM
       FULL-WIDTH SHARP NAVY INTERFACE
       CUSTOM DROPDOWNS
    ===================================================== */

    .organisation-form-page {
        --of-navy: #1e3a8a;
        --of-navy-dark: #172f70;
        --of-border: #d6dfed;
        --of-muted: #64748b;
        --of-text: #243653;
        --of-surface: #ffffff;
        --of-field: #ffffff;
        --of-soft: #f3f6fc;
        --of-radius: 8px;

        width: 100%;
        max-width: none;
        color: var(--of-text);
    }

    .organisation-form-page,
    .organisation-form-page * {
        box-sizing: border-box;
    }

    [x-cloak] {
        display: none !important;
    }

    /* HEADER */

    .organisation-form-page .of-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 17px;
    }

    .organisation-form-page .of-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: var(--of-navy);
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
        transition: color .15s ease;
    }

    .organisation-form-page .of-back:hover {
        color: var(--of-navy-dark);
    }

    .organisation-form-page .of-title {
        margin-top: 11px;
        color: var(--of-text);
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -.45px;
        line-height: 1.3;
    }

    .organisation-form-page .of-subtitle {
        margin-top: 5px;
        color: var(--of-muted);
        font-size: 11px;
    }

    /* CARDS */

    .organisation-form-page .of-card {
        width: 100%;
        min-width: 0;
        padding: 19px;
        background: var(--of-surface);
        border: 1px solid var(--of-border);
        border-radius: var(--of-radius);
        box-shadow: none;
    }

    .organisation-form-page .of-card-heading {
        color: var(--of-navy);
        font-size: 13px;
        font-weight: 800;
        line-height: 1.4;
    }

    .organisation-form-page .of-card-description {
        margin-top: 4px;
        color: var(--of-muted);
        font-size: 10px;
        line-height: 1.6;
    }

    /* LABELS */

    .organisation-form-page .of-label {
        display: block;
        margin-bottom: 7px;
        color: var(--of-text);
        font-size: 11px;
        font-weight: 800;
    }

    /* TEXT INPUTS */

    .organisation-form-page .of-input {
        display: block;
        width: 100%;
        min-height: 39px;
        padding: 9px 11px;
        color: var(--of-text);
        background: var(--of-field);
        border: 1px solid var(--of-border);
        border-radius: 7px;
        outline: none;
        box-shadow: none;
        font-family: inherit;
        font-size: 12px;
        line-height: 1.4;
        transition: border-color .15s ease;
    }

    .organisation-form-page textarea.of-input {
        min-height: 88px;
        resize: vertical;
    }

    .organisation-form-page .of-input::placeholder {
        color: #94a3b8;
    }

    .organisation-form-page .of-input:hover {
        border-color: #b8c7df;
    }

    .organisation-form-page .of-input:focus {
        border: 1px solid var(--of-navy);
        outline: none;
        box-shadow: none;
    }

    /* CUSTOM DROPDOWN */

    .organisation-form-page .of-dropdown {
        position: relative;
        width: 100%;
    }

    .organisation-form-page .of-dropdown-trigger {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        width: 100%;
        min-height: 39px;
        padding: 9px 11px;
        color: var(--of-text);
        background: var(--of-field);
        border: 1px solid var(--of-border);
        border-radius: 7px;
        outline: none;
        box-shadow: none;
        font-family: inherit;
        font-size: 12px;
        line-height: 1.4;
        text-align: left;
        cursor: pointer;
        transition: border-color .15s ease;
    }

    .organisation-form-page .of-dropdown-trigger:hover {
        border-color: #b8c7df;
    }

    .organisation-form-page .of-dropdown-trigger:focus,
    .organisation-form-page .of-dropdown-trigger.is-open {
        border-color: var(--of-navy);
        outline: none;
        box-shadow: none;
    }

    .organisation-form-page .of-dropdown-value {
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .organisation-form-page .of-dropdown-placeholder {
        color: #94a3b8;
        font-weight: 400;
    }

    .organisation-form-page .of-dropdown-chevron {
        flex-shrink: 0;
        width: 15px;
        height: 15px;
        color: var(--of-muted);
        transition: transform .15s ease;
    }

    .organisation-form-page .of-dropdown-trigger.is-open .of-dropdown-chevron {
        transform: rotate(180deg);
    }

    .organisation-form-page .of-dropdown-menu {
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        z-index: 80;
        width: 100%;
        max-height: 260px;
        padding: 5px;
        overflow-y: auto;
        background: var(--of-surface);
        border: 1px solid var(--of-border);
        border-radius: 8px;
        box-shadow: 0 8px 22px rgba(15, 23, 42, .12);
    }

    .organisation-form-page .of-dropdown-option {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        width: 100%;
        min-height: 36px;
        padding: 8px 10px;
        color: var(--of-text);
        background: transparent;
        border: 0;
        border-radius: 5px;
        font-family: inherit;
        font-size: 11px;
        font-weight: 500;
        line-height: 1.45;
        text-align: left;
        cursor: pointer;
        transition: background .12s ease, color .12s ease;
    }

    .organisation-form-page .of-dropdown-option:hover,
    .organisation-form-page .of-dropdown-option:focus {
        color: var(--of-navy);
        background: #eff4ff;
        outline: none;
    }

    .organisation-form-page .of-dropdown-option.is-selected {
        color: var(--of-navy);
        background: #e8efff;
        font-weight: 800;
    }

    .organisation-form-page .of-dropdown-option-label {
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .organisation-form-page .of-dropdown-check {
        flex-shrink: 0;
        width: 15px;
        height: 15px;
        color: var(--of-navy);
    }

    /* VALIDATION */

    .organisation-form-page .of-error {
        margin-top: 5px;
        color: #dc2626;
        font-size: 11px;
        font-weight: 600;
    }

    .organisation-form-page .of-help {
        margin-top: 8px;
        color: var(--of-muted);
        font-size: 10px;
        line-height: 1.6;
    }

    /* STATUS */

    .organisation-form-page .of-status-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
    }

    .organisation-form-page .of-status-title {
        color: var(--of-text);
        font-size: 12px;
        font-weight: 800;
    }

    .organisation-form-page .of-status-description {
        margin-top: 4px;
        color: var(--of-muted);
        font-size: 10px;
        line-height: 1.6;
    }

    .organisation-form-page .of-checkbox-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
        cursor: pointer;
        color: var(--of-text);
        font-size: 11px;
        font-weight: 800;
    }

    .organisation-form-page .of-checkbox {
        width: 17px;
        height: 17px;
        margin: 0;
        accent-color: var(--of-navy);
        cursor: pointer;
    }

    /* BUTTONS */

    .organisation-form-page .of-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    .organisation-form-page .of-button {
        display: inline-flex;
        min-height: 38px;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 17px;
        border: 1px solid transparent;
        border-radius: 7px;
        font-family: inherit;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease, color .15s ease, transform .12s ease;
    }

    .organisation-form-page .of-button-primary {
        color: #ffffff;
        background: var(--of-navy);
        border-color: var(--of-navy);
    }

    .organisation-form-page .of-button-primary:hover {
        color: #ffffff;
        background: var(--of-navy-dark);
        border-color: var(--of-navy-dark);
    }

    .organisation-form-page .of-button-secondary {
        color: var(--of-text);
        background: var(--of-soft);
        border-color: var(--of-border);
    }

    .organisation-form-page .of-button-secondary:hover {
        background: #e4eaf6;
        border-color: #b8c7df;
    }

    /* DARK MODE */

    .dark .organisation-form-page,
    [data-theme="dark"] .organisation-form-page {
        --of-navy: #bfdbfe;
        --of-navy-dark: #dbeafe;
        --of-border: #354761;
        --of-muted: #9aabc2;
        --of-text: #dbe5f4;
        --of-surface: #1b2940;
        --of-field: #17263c;
        --of-soft: #202f49;
    }

    .dark .organisation-form-page .of-title,
    [data-theme="dark"] .organisation-form-page .of-title {
        color: #e2eaf6;
    }

    .dark .organisation-form-page .of-card-heading,
    [data-theme="dark"] .organisation-form-page .of-card-heading {
        color: #bfdbfe;
    }

    .dark .organisation-form-page .of-back,
    [data-theme="dark"] .organisation-form-page .of-back {
        color: #bfdbfe;
    }

    .dark .organisation-form-page .of-input:hover,
    [data-theme="dark"] .organisation-form-page .of-input:hover,
    .dark .organisation-form-page .of-dropdown-trigger:hover,
    [data-theme="dark"] .organisation-form-page .of-dropdown-trigger:hover {
        border-color: #607895;
    }

    .dark .organisation-form-page .of-input:focus,
    [data-theme="dark"] .organisation-form-page .of-input:focus,
    .dark .organisation-form-page .of-dropdown-trigger:focus,
    [data-theme="dark"] .organisation-form-page .of-dropdown-trigger:focus,
    .dark .organisation-form-page .of-dropdown-trigger.is-open,
    [data-theme="dark"] .organisation-form-page .of-dropdown-trigger.is-open {
        border-color: #bfdbfe;
    }

    .dark .organisation-form-page .of-dropdown-menu,
    [data-theme="dark"] .organisation-form-page .of-dropdown-menu {
        background: #1b2940;
        border-color: #354761;
        box-shadow: 0 8px 22px rgba(0, 0, 0, .28);
    }

    .dark .organisation-form-page .of-dropdown-option:hover,
    [data-theme="dark"] .organisation-form-page .of-dropdown-option:hover,
    .dark .organisation-form-page .of-dropdown-option:focus,
    [data-theme="dark"] .organisation-form-page .of-dropdown-option:focus {
        color: #bfdbfe;
        background: #263a5b;
    }

    .dark .organisation-form-page .of-dropdown-option.is-selected,
    [data-theme="dark"] .organisation-form-page .of-dropdown-option.is-selected {
        color: #bfdbfe;
        background: #263a5b;
    }

    .dark .organisation-form-page .of-dropdown-check,
    [data-theme="dark"] .organisation-form-page .of-dropdown-check {
        color: #bfdbfe;
    }

    .dark .organisation-form-page .of-button-primary,
    [data-theme="dark"] .organisation-form-page .of-button-primary {
        color: #10213b;
        background: #bfdbfe;
        border-color: #bfdbfe;
    }

    .dark .organisation-form-page .of-button-primary:hover,
    [data-theme="dark"] .organisation-form-page .of-button-primary:hover {
        color: #10213b;
        background: #dbeafe;
        border-color: #dbeafe;
    }

    .dark .organisation-form-page .of-button-secondary:hover,
    [data-theme="dark"] .organisation-form-page .of-button-secondary:hover {
        background: #2a4063;
        border-color: #486080;
    }

    /* RESPONSIVE */

    @media (max-width: 767px) {
        .organisation-form-page .of-header {
            flex-direction: column;
            align-items: stretch;
        }

        .organisation-form-page .of-title {
            font-size: 20px;
        }
    }

    @media (max-width: 640px) {
        .organisation-form-page .of-card {
            padding: 15px;
        }

        .organisation-form-page .of-status-card {
            align-items: flex-start;
        }

        /* Keep Cancel left and Create/Save right */
        .organisation-form-page .of-actions {
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            gap: 10px;
        }

        .organisation-form-page .of-actions .of-button {
            flex: 1 1 0;
            width: 0;
            min-width: 0;
            min-height: 40px;
            padding: 9px 8px;
            font-size: 10px;
        }

        /* Red Cancel hover and tap effect */
        .organisation-form-page .of-actions .of-button-secondary {
            color: #dc2626;
            background: #ffffff;
            border-color: #fecaca;
            transition: background .15s ease, border-color .15s ease, color .15s ease, transform .12s ease;
        }

        .organisation-form-page .of-actions .of-button-secondary:hover {
            color: #b91c1c;
            background: #fef2f2;
            border-color: #dc2626;
        }

        .organisation-form-page .of-actions .of-button-secondary:active {
            color: #991b1b;
            background: #fee2e2;
            border-color: #b91c1c;
            transform: scale(.96);
        }

        /* Dark mode Cancel button */
        .dark .organisation-form-page .of-actions .of-button-secondary,
        [data-theme="dark"] .organisation-form-page .of-actions .of-button-secondary {
            color: #fca5a5;
            background: #1b2940;
            border-color: #7f1d1d;
        }

        .dark .organisation-form-page .of-actions .of-button-secondary:hover,
        [data-theme="dark"] .organisation-form-page .of-actions .of-button-secondary:hover {
            color: #fecaca;
            background: #450a0a;
            border-color: #ef4444;
        }

        .dark .organisation-form-page .of-actions .of-button-secondary:active,
        [data-theme="dark"] .organisation-form-page .of-actions .of-button-secondary:active {
            color: #ffffff;
            background: #7f1d1d;
            border-color: #b91c1c;
        }
    }

    @media (max-width: 360px) {
        .organisation-form-page .of-actions {
            gap: 7px;
        }

        .organisation-form-page .of-actions .of-button {
            padding-right: 5px;
            padding-left: 5px;
            font-size: 9px;
        }
    }
</style>

<div class="organisation-form-page w-full max-w-none space-y-4">

    <form
        method="POST"
        action="{{ $record ? route($type.'.update', $record->id) : route($type.'.store') }}"
        class="w-full space-y-4"
    >
        @csrf

        @if($record)
            @method('PUT')
        @endif

        {{-- BASIC INFORMATION --}}
        <div class="of-card space-y-5">

            <div>
                <h2 class="of-card-heading">Basic information</h2>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                <div>
                    <label for="name" class="of-label">
                        Name <span class="text-red-500">*</span>
                    </label>

                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name', $record?->name) }}"
                        required
                        class="of-input"
                        placeholder="{{ $config['singular'] }} name"
                    >

                    @error('name')
                        <p class="of-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="code" class="of-label">
                        Code <span class="text-red-500">*</span>
                    </label>

                    <input
                        id="code"
                        type="text"
                        name="code"
                        value="{{ old('code', $record?->code) }}"
                        required
                        class="of-input"
                        placeholder="e.g. {{ strtoupper(substr($type, 0, 3)) }}001"
                    >

                    @error('code')
                        <p class="of-error">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- PARENT REGION --}}
            @if($type === 'areas')
                <div>
                    <label for="region_id" class="of-label">
                        Parent Region <span class="text-red-500">*</span>
                    </label>

                    <div
                        class="of-dropdown"
                        x-data="{
                            open: false,
                            value: @js($selectedRegionId),
                            label: @js($regionLabel)
                        }"
                        @click.outside="open = false"
                        @keydown.escape.window="open = false"
                    >
                        <input type="hidden" name="region_id" :value="value" required>

                        <button
                            type="button"
                            class="of-dropdown-trigger"
                            :class="{ 'is-open': open }"
                            @click="open = !open"
                            :aria-expanded="open.toString()"
                            aria-haspopup="listbox"
                        >
                            <span
                                class="of-dropdown-value"
                                :class="{ 'of-dropdown-placeholder': !value }"
                                x-text="label"
                            ></span>

                            <svg class="of-dropdown-chevron" viewBox="0 0 20 20" fill="none">
                                <path d="m5 7.5 5 5 5-5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>

                        <div
                            class="of-dropdown-menu"
                            x-cloak
                            x-show="open"
                            x-transition.origin.top
                            role="listbox"
                        >
                            <button
                                type="button"
                                class="of-dropdown-option"
                                data-value=""
                                data-label="Select region"
                                :class="{ 'is-selected': value === '' }"
                                :aria-selected="(value === '').toString()"
                                role="option"
                                @click="value = ''; label = 'Select region'; open = false"
                            >
                                <span class="of-dropdown-option-label">Select region</span>

                                <svg x-show="value === ''" class="of-dropdown-check" viewBox="0 0 20 20" fill="none">
                                    <path d="m4 10 4 4 8-8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>

                            @foreach($parents as $parent)
                                <button
                                    type="button"
                                    class="of-dropdown-option"
                                    data-value="{{ $parent->id }}"
                                    data-label="{{ $parent->name }} ({{ $parent->code }})"
                                    :class="{ 'is-selected': value === $el.dataset.value }"
                                    :aria-selected="(value === $el.dataset.value).toString()"
                                    role="option"
                                    @click="value = $el.dataset.value; label = $el.dataset.label; open = false"
                                >
                                    <span class="of-dropdown-option-label">
                                        {{ $parent->name }} ({{ $parent->code }})
                                    </span>

                                    <svg
                                        x-show="value === $el.dataset.value"
                                        class="of-dropdown-check"
                                        viewBox="0 0 20 20"
                                        fill="none"
                                    >
                                        <path d="m4 10 4 4 8-8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    @error('region_id')
                        <p class="of-error">{{ $message }}</p>
                    @enderror
                </div>
            @endif

            {{-- PARENT AREA AND BRANCH DETAILS --}}
            @if($type === 'branches')

                <div>
                    <label for="area_id" class="of-label">
                        Parent Area <span class="text-red-500">*</span>
                    </label>

                    <div
                        class="of-dropdown"
                        x-data="{
                            open: false,
                            value: @js($selectedAreaId),
                            label: @js($areaLabel)
                        }"
                        @click.outside="open = false"
                        @keydown.escape.window="open = false"
                    >
                        <input type="hidden" name="area_id" :value="value" required>

                        <button
                            type="button"
                            class="of-dropdown-trigger"
                            :class="{ 'is-open': open }"
                            @click="open = !open"
                            :aria-expanded="open.toString()"
                            aria-haspopup="listbox"
                        >
                            <span
                                class="of-dropdown-value"
                                :class="{ 'of-dropdown-placeholder': !value }"
                                x-text="label"
                            ></span>

                            <svg class="of-dropdown-chevron" viewBox="0 0 20 20" fill="none">
                                <path d="m5 7.5 5 5 5-5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>

                        <div
                            class="of-dropdown-menu"
                            x-cloak
                            x-show="open"
                            x-transition.origin.top
                            role="listbox"
                        >
                            <button
                                type="button"
                                class="of-dropdown-option"
                                data-value=""
                                data-label="Select area"
                                :class="{ 'is-selected': value === '' }"
                                :aria-selected="(value === '').toString()"
                                role="option"
                                @click="value = ''; label = 'Select area'; open = false"
                            >
                                <span class="of-dropdown-option-label">Select area</span>

                                <svg x-show="value === ''" class="of-dropdown-check" viewBox="0 0 20 20" fill="none">
                                    <path d="m4 10 4 4 8-8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>

                            @foreach($parents as $parent)
                                <button
                                    type="button"
                                    class="of-dropdown-option"
                                    data-value="{{ $parent->id }}"
                                    data-label="{{ $parent->name }} — {{ $parent->region?->name }}"
                                    :class="{ 'is-selected': value === $el.dataset.value }"
                                    :aria-selected="(value === $el.dataset.value).toString()"
                                    role="option"
                                    @click="value = $el.dataset.value; label = $el.dataset.label; open = false"
                                >
                                    <span class="of-dropdown-option-label">
                                        {{ $parent->name }} — {{ $parent->region?->name }}
                                    </span>

                                    <svg
                                        x-show="value === $el.dataset.value"
                                        class="of-dropdown-check"
                                        viewBox="0 0 20 20"
                                        fill="none"
                                    >
                                        <path d="m4 10 4 4 8-8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    @error('area_id')
                        <p class="of-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                    <div>
                        <label for="phone" class="of-label">Phone</label>

                        <input
                            id="phone"
                            type="text"
                            name="phone"
                            value="{{ old('phone', $record?->phone) }}"
                            class="of-input"
                            placeholder="Phone number"
                        >

                        @error('phone')
                            <p class="of-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="of-label">Email</label>

                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email', $record?->email) }}"
                            class="of-input"
                            placeholder="branch@example.com"
                        >

                        @error('email')
                            <p class="of-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="city" class="of-label">City / Town</label>

                        <input
                            id="city"
                            type="text"
                            name="city"
                            value="{{ old('city', $record?->city) }}"
                            class="of-input"
                            placeholder="City or town"
                        >

                        @error('city')
                            <p class="of-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="address" class="of-label">Address</label>

                        <input
                            id="address"
                            type="text"
                            name="address"
                            value="{{ old('address', $record?->address) }}"
                            class="of-input"
                            placeholder="Physical address"
                        >

                        @error('address')
                            <p class="of-error">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            @endif

            {{-- DESCRIPTION --}}
            <div>
                <label for="description" class="of-label">Description</label>

                <textarea
                    id="description"
                    name="description"
                    rows="3"
                    class="of-input"
                    placeholder="Optional description..."
                >{{ old('description', $record?->description) }}</textarea>

                @error('description')
                    <p class="of-error">{{ $message }}</p>
                @enderror
            </div>

        </div>

        {{-- MANAGER ASSIGNMENT --}}
        <div class="of-card space-y-5">

            <div>
                <h2 class="of-card-heading">
                    {{ $config['manager_label'] }} assignment
                </h2>
            </div>

            <div>
                <label for="manager_id" class="of-label">
                    {{ $config['manager_label'] }}
                </label>

                <div
                    class="of-dropdown"
                    x-data="{
                        open: false,
                        value: @js($selectedManagerId),
                        label: @js($managerLabel)
                    }"
                    @click.outside="open = false"
                    @keydown.escape.window="open = false"
                >
                    <input type="hidden" name="manager_id" :value="value">

                    <button
                        type="button"
                        class="of-dropdown-trigger"
                        :class="{ 'is-open': open }"
                        @click="open = !open"
                        :aria-expanded="open.toString()"
                        aria-haspopup="listbox"
                    >
                        <span
                            class="of-dropdown-value"
                            :class="{ 'of-dropdown-placeholder': !value }"
                            x-text="label"
                        ></span>

                        <svg class="of-dropdown-chevron" viewBox="0 0 20 20" fill="none">
                            <path d="m5 7.5 5 5 5-5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>

                    <div
                        class="of-dropdown-menu"
                        x-cloak
                        x-show="open"
                        x-transition.origin.top
                        role="listbox"
                    >
                        <button
                            type="button"
                            class="of-dropdown-option"
                            data-value=""
                            data-label="No manager assigned"
                            :class="{ 'is-selected': value === '' }"
                            :aria-selected="(value === '').toString()"
                            role="option"
                            @click="value = ''; label = 'No manager assigned'; open = false"
                        >
                            <span class="of-dropdown-option-label">
                                No manager assigned
                            </span>

                            <svg x-show="value === ''" class="of-dropdown-check" viewBox="0 0 20 20" fill="none">
                                <path d="m4 10 4 4 8-8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>

                        @foreach($managers as $manager)
                            <button
                                type="button"
                                class="of-dropdown-option"
                                data-value="{{ $manager->id }}"
                                data-label="{{ $manager->name }} — {{ $manager->email }}"
                                :class="{ 'is-selected': value === $el.dataset.value }"
                                :aria-selected="(value === $el.dataset.value).toString()"
                                role="option"
                                @click="value = $el.dataset.value; label = $el.dataset.label; open = false"
                            >
                                <span class="of-dropdown-option-label">
                                    {{ $manager->name }} — {{ $manager->email }}
                                </span>

                                <svg
                                    x-show="value === $el.dataset.value"
                                    class="of-dropdown-check"
                                    viewBox="0 0 20 20"
                                    fill="none"
                                >
                                    <path d="m4 10 4 4 8-8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                        @endforeach
                    </div>
                </div>

                @error('manager_id')
                    <p class="of-error">{{ $message }}</p>
                @enderror

                <p class="of-help">
                    If the manager is not listed, create their user account and assign the
                    {{ str_replace('_', ' ', $config['manager_role']) }} role first.
                </p>
            </div>

        </div>

        {{-- ACTIVE STATUS --}}
        <div class="of-card of-status-card">

            <div>
                <p class="of-status-title">Active status</p>
            </div>

            <label class="of-checkbox-label">

                <input type="hidden" name="is_active" value="0">

                <input
                    type="checkbox"
                    name="is_active"
                    value="1"
                    class="of-checkbox"
                    @checked(old('is_active', $record?->is_active ?? true))
                >

                <span>Active</span>

            </label>

        </div>

        {{-- FORM ACTIONS --}}
        <div class="of-actions">

            <a
                href="{{ route($type.'.index') }}"
                class="of-button of-button-secondary"
            >
                Cancel
            </a>

            <button
                type="submit"
                class="of-button of-button-primary"
            >
                {{ $record ? 'Save Changes' : 'Create '.$config['singular'] }}
            </button>

        </div>

    </form>

</div>

@endsection