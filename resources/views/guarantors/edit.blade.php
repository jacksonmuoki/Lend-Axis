
@extends('layouts.app')

@section('title', 'Edit Guarantor')

@section('content')

<style>
    /* =========================================================
       LENDAXIS - EDIT GUARANTOR
    ========================================================= */

    .guarantor-edit {
        --lr-navy: #1e3a8a;
        --lr-navy-dark: #172f70;
        --lr-border: #dbe2ea;
        --lr-muted: #64748b;
        --lr-text: #172033;
        --lr-surface: #ffffff;
        --lr-subtle: #f8fafc;
        --lr-hover: #eff4ff;
        --lr-radius: 8px;

        width: 100%;
        min-width: 0;
        color: var(--lr-text);
    }

    .guarantor-edit,
    .guarantor-edit * {
        box-sizing: border-box;
    }

    .guarantor-edit [x-cloak] {
        display: none !important;
    }

    .dark .guarantor-edit {
        --lr-border: #40516b;
        --lr-muted: #94a3b8;
        --lr-text: #e2e8f0;
        --lr-surface: #172033;
        --lr-subtle: #202c40;
        --lr-hover: #263a5b;
    }

    /* Cards and sections */

    .guarantor-edit .lr-card {
        min-width: 0;
        border: 1px solid var(--lr-border);
        border-radius: 9px;
        background: var(--lr-surface);
        box-shadow: none !important;
    }

    .guarantor-edit .lr-section {
        padding: 19px;
        overflow: visible;
    }

    .guarantor-edit .lr-muted {
        color: var(--lr-muted);
    }

    /* Alerts */

    .guarantor-edit .lr-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 13px 15px;
        border: 1px solid #fecaca;
        border-radius: 8px;
        background: #fff1f2;
        color: #be123c;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.7;
    }

    .dark .guarantor-edit .lr-alert {
        border-color: #713448;
        background: #482632;
        color: #fda4af;
    }

    /* Buttons */

    .guarantor-edit .lr-btn {
        display: inline-flex;
        min-height: 38px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 0 13px;
        border: 1px solid var(--lr-border);
        border-radius: 8px;
        background: var(--lr-surface);
        color: var(--lr-text);
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
        box-shadow: none !important;
        transition: background-color .15s ease,
                    border-color .15s ease,
                    color .15s ease;
    }

    .guarantor-edit .lr-btn:hover {
        background: var(--lr-subtle);
        border-color: #aab7c8;
        color: var(--lr-navy);
    }

    .guarantor-edit .lr-btn-primary {
        background: var(--lr-navy);
        border-color: var(--lr-navy);
        color: #fff;
    }

    .guarantor-edit .lr-btn-primary:hover {
        background: var(--lr-navy-dark);
        border-color: var(--lr-navy-dark);
        color: #fff;
    }

    .dark .guarantor-edit .lr-btn {
        background: #1e293b;
        border-color: #475569;
        color: #cbd5e1;
    }

    .dark .guarantor-edit .lr-btn:hover {
        background: #26354b;
        border-color: #64748b;
        color: #fff;
    }

    .dark .guarantor-edit .lr-btn-primary {
        background: #1e3a8a;
        border-color: #3659a5;
        color: #fff;
    }

    .dark .guarantor-edit .lr-btn-primary:hover {
        background: #25499e;
    }

    /* =========================================================
       FORM CONTROLS
    ========================================================= */

    .guarantor-edit input:not([type="checkbox"]):not([type="radio"]),
    .guarantor-edit select,
    .guarantor-edit textarea {
        max-width: 100%;
        border-radius: 8px;
        outline: none;
        box-shadow: none !important;
    }

    .guarantor-edit input:not([type="checkbox"]):not([type="radio"]):focus,
    .guarantor-edit select:focus,
    .guarantor-edit textarea:focus {
        border: 1px solid var(--lr-navy) !important;
        outline: none !important;
        box-shadow: none !important;
        --tw-ring-shadow: 0 0 #0000 !important;
        --tw-ring-offset-shadow: 0 0 #0000 !important;
    }

    .guarantor-edit input[type="checkbox"],
    .guarantor-edit input[type="radio"] {
        accent-color: var(--lr-navy);
    }

    .guarantor-edit input::placeholder,
    .guarantor-edit textarea::placeholder {
        color: #94a3b8;
    }

    .guarantor-edit select {
        min-height: 42px;
        padding: 0 11px;
        border: 1px solid var(--lr-border);
        background-color: var(--lr-surface);
        color: var(--lr-text);
        font-size: 12px;
        cursor: pointer;
    }

    .guarantor-edit select option {
        padding: 9px 11px;
        background: #fff;
        color: #172033;
    }

    .dark .guarantor-edit select {
        background-color: #111c2e;
        border-color: #475569;
        color: #e2e8f0;
    }

    .dark .guarantor-edit select option {
        background: #172033;
        color: #e2e8f0;
    }

    /* =========================================================
       LENDAXIS CUSTOM DROPDOWN TRIGGERS
       Supports lp-custom-select and sf-dropdown.
    ========================================================= */

    .guarantor-edit .lp-custom-select,
    .guarantor-edit .sf-dropdown {
        position: relative;
        width: 100%;
        min-width: 0;
    }

    .guarantor-edit .lp-select-trigger,
    .guarantor-edit .sf-dropdown-trigger {
        display: flex;
        width: 100%;
        min-height: 42px;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 0 11px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #fff;
        color: #334155;
        font-size: 12px;
        font-weight: 600;
        text-align: left;
        cursor: pointer;
        box-shadow: none !important;
        transition: background-color .15s ease,
                    border-color .15s ease,
                    color .15s ease;
    }

    .guarantor-edit .lp-select-trigger:hover,
    .guarantor-edit .sf-dropdown-trigger:hover {
        border-color: #94a3b8;
    }

    .guarantor-edit .lp-select-trigger:focus,
    .guarantor-edit .lp-select-trigger:focus-visible,
    .guarantor-edit .lp-select-trigger.is-open,
    .guarantor-edit .lp-select-trigger[aria-expanded="true"],
    .guarantor-edit .sf-dropdown-trigger:focus,
    .guarantor-edit .sf-dropdown-trigger:focus-visible,
    .guarantor-edit .sf-dropdown-trigger.is-open,
    .guarantor-edit .sf-dropdown-trigger[aria-expanded="true"] {
        border: 1px solid var(--lr-navy) !important;
        outline: none !important;
        box-shadow: none !important;
    }

    .guarantor-edit .lp-select-trigger svg,
    .guarantor-edit .lp-select-trigger i,
    .guarantor-edit .sf-dropdown-trigger svg,
    .guarantor-edit .sf-dropdown-trigger i {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
        color: #64748b;
        transition: transform .15s ease;
    }

    .guarantor-edit .lp-custom-select.is-open .lp-select-trigger svg,
    .guarantor-edit .lp-custom-select.is-open .lp-select-trigger i,
    .guarantor-edit .sf-dropdown.is-open .sf-dropdown-trigger svg,
    .guarantor-edit .sf-dropdown.is-open .sf-dropdown-trigger i {
        transform: rotate(180deg);
    }

    .dark .guarantor-edit .lp-select-trigger,
    .dark .guarantor-edit .sf-dropdown-trigger {
        background: #111c2e;
        border-color: #475569;
        color: #e2e8f0;
    }

    .dark .guarantor-edit .lp-select-trigger svg,
    .dark .guarantor-edit .lp-select-trigger i,
    .dark .guarantor-edit .sf-dropdown-trigger svg,
    .dark .guarantor-edit .sf-dropdown-trigger i {
        color: #94a3b8;
    }

    .dark .guarantor-edit .lp-select-trigger:focus,
    .dark .guarantor-edit .lp-select-trigger.is-open,
    .dark .guarantor-edit .lp-select-trigger[aria-expanded="true"],
    .dark .guarantor-edit .sf-dropdown-trigger:focus,
    .dark .guarantor-edit .sf-dropdown-trigger.is-open,
    .dark .guarantor-edit .sf-dropdown-trigger[aria-expanded="true"] {
        border-color: #8eaff0 !important;
    }

    /* =========================================================
       DROPDOWN MENU PANEL
    ========================================================= */

    .guarantor-edit .lp-select-menu,
    .guarantor-edit .sf-dropdown-menu {
        position: absolute;
        z-index: 100;
        top: calc(100% + 6px);
        left: 0;
        right: 0;
        width: 100%;
        max-height: 240px;
        overflow-y: auto;
        padding: 5px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 10px 24px rgba(15, 23, 42, .13);
    }

    /* Preserve the visibility mechanism used by the partial. */
    .guarantor-edit .lp-select-menu[x-cloak],
    .guarantor-edit .sf-dropdown-menu[x-cloak] {
        display: none !important;
    }

    .guarantor-edit .lp-custom-select.is-open .lp-select-menu,
    .guarantor-edit .sf-dropdown.is-open .sf-dropdown-menu,
    .guarantor-edit .lp-select-menu.show,
    .guarantor-edit .sf-dropdown-menu.show {
        display: block;
    }

    .dark .guarantor-edit .lp-select-menu,
    .dark .guarantor-edit .sf-dropdown-menu {
        border-color: #475569;
        background: #172033;
        box-shadow: 0 12px 28px rgba(0, 0, 0, .38);
    }

    /* =========================================================
       DROPDOWN OPTIONS
    ========================================================= */

    .guarantor-edit .lp-select-option,
    .guarantor-edit .sf-dropdown-option {
        display: flex;
        width: 100%;
        min-height: 36px;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 8px 10px;
        border: 0;
        border-radius: 5px;
        background: transparent;
        color: #334155;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.4;
        text-align: left;
        cursor: pointer;
        box-shadow: none !important;
        transition: background-color .12s ease,
                    color .12s ease;
    }

    .guarantor-edit .lp-select-option:hover,
    .guarantor-edit .lp-select-option:focus-visible,
    .guarantor-edit .sf-dropdown-option:hover,
    .guarantor-edit .sf-dropdown-option:focus-visible {
        background: #eff4ff;
        color: #1e3a8a;
        outline: none;
    }

    .guarantor-edit .lp-select-option.selected,
    .guarantor-edit .lp-select-option.is-selected,
    .guarantor-edit .lp-select-option[aria-selected="true"],
    .guarantor-edit .sf-dropdown-option.selected,
    .guarantor-edit .sf-dropdown-option.is-selected,
    .guarantor-edit .sf-dropdown-option[aria-selected="true"] {
        background: #e8efff;
        color: #1e3a8a;
        font-weight: 800;
    }

    .guarantor-edit .lp-select-option.selected:hover,
    .guarantor-edit .lp-select-option.is-selected:hover,
    .guarantor-edit .sf-dropdown-option.selected:hover,
    .guarantor-edit .sf-dropdown-option.is-selected:hover {
        background: #dce7fb;
    }

    .guarantor-edit .lp-select-option svg,
    .guarantor-edit .sf-dropdown-option svg {
        width: 15px;
        height: 15px;
        flex-shrink: 0;
    }

    .dark .guarantor-edit .lp-select-option,
    .dark .guarantor-edit .sf-dropdown-option {
        color: #cbd5e1;
    }

    .dark .guarantor-edit .lp-select-option:hover,
    .dark .guarantor-edit .lp-select-option:focus-visible,
    .dark .guarantor-edit .sf-dropdown-option:hover,
    .dark .guarantor-edit .sf-dropdown-option:focus-visible {
        background: #263a5b;
        color: #fff;
    }

    .dark .guarantor-edit .lp-select-option.selected,
    .dark .guarantor-edit .lp-select-option.is-selected,
    .dark .guarantor-edit .lp-select-option[aria-selected="true"],
    .dark .guarantor-edit .sf-dropdown-option.selected,
    .dark .guarantor-edit .sf-dropdown-option.is-selected,
    .dark .guarantor-edit .sf-dropdown-option[aria-selected="true"] {
        background: #263a5b;
        color: #a9c5ff;
    }

    /* Dropdown scrollbar */

    .guarantor-edit .lp-select-menu,
    .guarantor-edit .sf-dropdown-menu {
        scrollbar-width: thin;
        scrollbar-color: #b8c7dc #f1f5fb;
    }

    .guarantor-edit .lp-select-menu::-webkit-scrollbar,
    .guarantor-edit .sf-dropdown-menu::-webkit-scrollbar {
        width: 6px;
    }

    .guarantor-edit .lp-select-menu::-webkit-scrollbar-thumb,
    .guarantor-edit .sf-dropdown-menu::-webkit-scrollbar-thumb {
        border-radius: 10px;
        background: #cbd5e1;
    }

    .dark .guarantor-edit .lp-select-menu,
    .dark .guarantor-edit .sf-dropdown-menu {
        scrollbar-color: #475569 #172033;
    }

    .dark .guarantor-edit .lp-select-menu::-webkit-scrollbar-thumb,
    .dark .guarantor-edit .sf-dropdown-menu::-webkit-scrollbar-thumb {
        background: #475569;
    }

    /* Responsive */

    @media (max-width: 768px) {
        .guarantor-edit .lr-section {
            padding: 15px;
        }
    }
</style>

<div class="guarantor-edit mx-auto max-w-5xl space-y-5">

    {{-- VALIDATION ERRORS --}}

    @if($errors->any())
        <div class="lr-alert">
            <i data-lucide="alert-circle" class="mt-0.5 h-4 w-4 shrink-0"></i>

            <div>
                <p class="font-extrabold">Please correct the following:</p>

                <ul class="mt-2 list-inside list-disc space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- EDIT FORM --}}

    <form action="{{ route('guarantors.update', $guarantor) }}"
          method="POST"
          class="space-y-5">

        @csrf
        @method('PUT')

        <section class="lr-card lr-section">

            <div class="mb-5 flex items-center gap-3 border-b pb-4"
                 style="border-color:var(--lr-border);">

                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border"
                     style="border-color:var(--lr-border);background:#eff4ff;color:#1e3a8a;">
                    <i data-lucide="user-round-pen" class="h-4 w-4"></i>
                </div>

                <div class="min-w-0">
                    <h2 class="text-sm font-extrabold" style="color:var(--lr-text);">
                        Guarantor information
                    </h2>

                    <p class="lr-muted mt-1 text-[11px]">
                        Edit the information below and save your changes.
                    </p>
                </div>

            </div>

            @include('guarantors._form')

        </section>

    </form>

</div>

@endsection
