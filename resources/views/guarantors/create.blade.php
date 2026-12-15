@extends('layouts.app')

@section('title', 'Register Guarantor')

@section('content')

<style>
    .guarantor-create {
        --gc-navy: #1e3a8a;
        --gc-navy-dark: #172f70;
        --gc-text: #172033;
        --gc-muted: #64748b;
        --gc-border: #dbe2ea;
        --gc-surface: #ffffff;
        --gc-subtle: #f8fafc;
        --gc-radius: 8px;
        color: var(--gc-text);
    }

    .dark .guarantor-create {
        --gc-text: #e2e8f0;
        --gc-muted: #94a3b8;
        --gc-border: #334155;
        --gc-surface: #111c2e;
        --gc-subtle: #172033;
    }

    .guarantor-create .gc-card {
        background: var(--gc-surface);
        border: 1px solid var(--gc-border);
        border-radius: var(--gc-radius);
    }

    .guarantor-create .gc-muted {
        color: var(--gc-muted);
    }

    .guarantor-create .gc-heading {
        color: var(--gc-text);
        font-weight: 800;
        letter-spacing: -0.025em;
    }

    .guarantor-create .gc-back-link {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: var(--gc-muted);
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: color .15s ease;
    }

    .guarantor-create .gc-back-link:hover {
        color: var(--gc-navy);
    }

    .dark .guarantor-create .gc-back-link:hover {
        color: #a9c5ff;
    }

    .guarantor-create .gc-alert {
        border: 1px solid #fecaca;
        background: #fef2f2;
        color: #b91c1c;
        border-radius: var(--gc-radius);
        padding: 13px 15px;
        font-size: 12px;
    }

    .dark .guarantor-create .gc-alert {
        background: rgba(127, 29, 29, .16);
        border-color: #7f1d1d;
        color: #fca5a5;
    }

    .guarantor-create .gc-alert ul {
        margin-top: 7px;
        padding-left: 18px;
        list-style: disc;
    }

    .guarantor-create .gc-alert li {
        margin-top: 3px;
    }

    /* Form controls */
    .guarantor-create input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
    .guarantor-create select,
    .guarantor-create textarea {
        width: 100%;
        min-height: 38px;
        padding: 8px 11px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #fff;
        color: #172033;
        font-size: 12px;
        line-height: 1.4;
        outline: none;
        box-shadow: none;
        transition: border-color .15s ease;
    }

    .guarantor-create textarea {
        min-height: 90px;
        resize: vertical;
    }

    .guarantor-create input::placeholder,
    .guarantor-create textarea::placeholder {
        color: #94a3b8;
        opacity: 1;
    }

    .guarantor-create input:focus,
    .guarantor-create select:focus,
    .guarantor-create textarea:focus {
        border-color: var(--gc-navy) !important;
        outline: none !important;
        box-shadow: none !important;
    }

    .dark .guarantor-create input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
    .dark .guarantor-create select,
    .dark .guarantor-create textarea {
        background: #111c2e;
        border-color: #475569;
        color: #e2e8f0;
    }

    .dark .guarantor-create input::placeholder,
    .dark .guarantor-create textarea::placeholder {
        color: #64748b;
    }

    .dark .guarantor-create input:focus,
    .dark .guarantor-create select:focus,
    .dark .guarantor-create textarea:focus {
        border-color: #8eaff0 !important;
    }

    .guarantor-create label {
        color: var(--gc-text);
        font-size: 12px;
        font-weight: 700;
    }

    .guarantor-create .text-red-500,
    .guarantor-create .text-red-600 {
        color: #dc2626 !important;
    }

    /* Custom dropdown triggers */
    .guarantor-create .lp-custom-select,
    .guarantor-create .sf-dropdown {
        position: relative;
        width: 100%;
    }

    .guarantor-create .lp-select-trigger,
    .guarantor-create .sf-dropdown-trigger {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        width: 100%;
        min-height: 38px;
        padding: 8px 11px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #fff;
        color: #172033;
        font-size: 12px;
        font-weight: 600;
        text-align: left;
        cursor: pointer;
        outline: none;
        box-shadow: none;
        transition: border-color .15s ease;
    }

    .guarantor-create .lp-select-trigger:hover,
    .guarantor-create .sf-dropdown-trigger:hover {
        border-color: #94a3b8;
    }

    .guarantor-create .lp-select-trigger:focus,
    .guarantor-create .lp-select-trigger.is-open,
    .guarantor-create .sf-dropdown-trigger:focus,
    .guarantor-create .sf-dropdown-trigger.is-open {
        border-color: var(--gc-navy) !important;
        outline: none !important;
        box-shadow: none !important;
    }

    .guarantor-create .lp-select-trigger svg,
    .guarantor-create .sf-dropdown-trigger svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
        color: #64748b;
        transition: transform .15s ease;
    }

    .guarantor-create .lp-select-trigger.is-open svg,
    .guarantor-create .sf-dropdown-trigger.is-open svg {
        transform: rotate(180deg);
    }

    .dark .guarantor-create .lp-select-trigger,
    .dark .guarantor-create .sf-dropdown-trigger {
        background: #111c2e;
        border-color: #475569;
        color: #e2e8f0;
    }

    .dark .guarantor-create .lp-select-trigger:focus,
    .dark .guarantor-create .lp-select-trigger.is-open,
    .dark .guarantor-create .sf-dropdown-trigger:focus,
    .dark .guarantor-create .sf-dropdown-trigger.is-open {
        border-color: #8eaff0 !important;
    }

    /* Custom dropdown menus */
    .guarantor-create .lp-select-menu,
    .guarantor-create .sf-dropdown-menu {
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        z-index: 100;
        width: 100%;
        max-height: 240px;
        overflow-y: auto;
        padding: 5px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 10px 24px rgba(15, 23, 42, .12);
    }

    .guarantor-create .lp-select-option,
    .guarantor-create .sf-dropdown-option {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        width: 100%;
        min-height: 36px;
        padding: 8px 10px;
        border: 0;
        border-radius: 5px;
        background: transparent;
        color: #334155;
        font-size: 12px;
        font-weight: 600;
        text-align: left;
        cursor: pointer;
        transition: background .12s ease, color .12s ease;
    }

    .guarantor-create .lp-select-option:hover,
    .guarantor-create .lp-select-option:focus,
    .guarantor-create .sf-dropdown-option:hover,
    .guarantor-create .sf-dropdown-option:focus {
        background: #eff4ff;
        color: var(--gc-navy);
        outline: none;
    }

    .guarantor-create .lp-select-option.selected,
    .guarantor-create .lp-select-option[aria-selected="true"],
    .guarantor-create .sf-dropdown-option.selected,
    .guarantor-create .sf-dropdown-option[aria-selected="true"] {
        background: #e8efff;
        color: var(--gc-navy);
        font-weight: 800;
    }

    .dark .guarantor-create .lp-select-menu,
    .dark .guarantor-create .sf-dropdown-menu {
        background: #172033;
        border-color: #475569;
        box-shadow: 0 10px 24px rgba(0, 0, 0, .3);
    }

    .dark .guarantor-create .lp-select-option,
    .dark .guarantor-create .sf-dropdown-option {
        color: #cbd5e1;
    }

    .dark .guarantor-create .lp-select-option:hover,
    .dark .guarantor-create .lp-select-option:focus,
    .dark .guarantor-create .sf-dropdown-option:hover,
    .dark .guarantor-create .sf-dropdown-option:focus {
        background: #263a5b;
        color: #a9c5ff;
    }

    .dark .guarantor-create .lp-select-option.selected,
    .dark .guarantor-create .lp-select-option[aria-selected="true"],
    .dark .guarantor-create .sf-dropdown-option.selected,
    .dark .guarantor-create .sf-dropdown-option[aria-selected="true"] {
        background: #263a5b;
        color: #a9c5ff;
    }

    .guarantor-create .lp-select-menu::-webkit-scrollbar,
    .guarantor-create .sf-dropdown-menu::-webkit-scrollbar {
        width: 6px;
    }

    .guarantor-create .lp-select-menu::-webkit-scrollbar-thumb,
    .guarantor-create .sf-dropdown-menu::-webkit-scrollbar-thumb {
        border-radius: 10px;
        background: #cbd5e1;
    }

    /* Buttons */
    .guarantor-create .gc-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 38px;
        padding: 9px 15px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none;
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease;
    }

    .guarantor-create .gc-btn-primary {
        background: var(--gc-navy);
        border-color: var(--gc-navy);
        color: #fff;
    }

    .guarantor-create .gc-btn-primary:hover {
        background: var(--gc-navy-dark);
        border-color: var(--gc-navy-dark);
    }

    .guarantor-create .gc-btn-secondary {
        background: var(--gc-surface);
        border-color: var(--gc-border);
        color: var(--gc-text);
    }

    .guarantor-create .gc-btn-secondary:hover {
        background: var(--gc-subtle);
    }

    .dark .guarantor-create .gc-btn-secondary:hover {
        background: #263449;
    }

    @media (max-width: 640px) {
        .guarantor-create .gc-actions {
            flex-direction: column-reverse;
        }

        .guarantor-create .gc-actions .gc-btn {
            width: 100%;
        }
    }
</style>

<div class="guarantor-create mx-auto max-w-5xl space-y-5">
    {{-- Validation errors --}}
    @if($errors->any())
        <div class="gc-alert">
            <p class="font-extrabold">Please correct the following:</p>

            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Registration form --}}
    <form action="{{ route('guarantors.store') }}" method="POST" class="space-y-5">
        @csrf

        <div class="gc-card overflow-visible p-4 sm:p-5">
            @include('guarantors._form')
        </div>
    </form>

</div>

@endsection