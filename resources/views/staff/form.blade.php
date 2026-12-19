@extends('layouts.app')

@section('title', $staff ? 'Edit Staff' : 'Add Staff')
@section('page-title', $staff ? 'Edit Staff Member' : 'Add Staff Member')

@section('content')

@php
    $selectedRole = old('role', $staff?->getRoleNames()->first() ?? '');
    $selectedRegion = old('region_id', $staff?->region_id);
    $selectedArea = old('area_id', $staff?->area_id);
    $selectedBranch = old('branch_id', $staff?->branch_id);

    $selectedRoleLabel = collect($roles)->first(fn ($role) => $role === $selectedRole) ?? '';
    $selectedRegionLabel = $regions->firstWhere('id', $selectedRegion)?->name ?? '';
    $selectedAreaLabel = $areas->firstWhere('id', $selectedArea)?->name ?? '';
    $selectedBranchLabel = $branches->firstWhere('id', $selectedBranch)?->name ?? '';

    $sfModalSuccess = session('success') ?: session('status');
    $sfModalError = session('error') ?: session('danger');
    $sfModalValidationErrors = $errors->all();

    $sfModalHasFeedback = filled($sfModalSuccess)
        || filled($sfModalError)
        || count($sfModalValidationErrors) > 0;
@endphp

<style>
    .staff-form {
        --sf-primary: #1e3a8a;
        --sf-primary-hover: #172f70;
        --sf-primary-soft: #e8eefb;
        --sf-text: #243653;
        --sf-muted: #64748b;
        --sf-border: #cbd5e8;
        --sf-surface: #ffffff;
        --sf-soft: #f8fafc;
        --sf-icon-bg: #e4eaf6;
        --sf-radius: 8px;

        width: 100%;
        color: var(--sf-text);
    }

    .staff-form .sf-card {
        padding: 22px;
        background: var(--sf-surface);
        border: 1px solid var(--sf-border);
        border-radius: var(--sf-radius);
        box-shadow: none;
    }

    .staff-form .sf-section-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 20px;
    }

    .staff-form .sf-section-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 36px;
        height: 36px;
        padding: 9px;
        border-radius: 7px;
        background: var(--sf-icon-bg);
        color: var(--sf-primary);
    }

    .staff-form .sf-section-title {
        color: var(--sf-text);
        font-size: 14px;
        font-weight: 800;
        line-height: 1.4;
    }

    .staff-form .sf-section-description {
        margin-top: 3px;
        color: var(--sf-muted);
        font-size: 11px;
        line-height: 1.5;
    }

    .staff-form .sf-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        column-gap: 16px;
        row-gap: 18px;
        width: 100%;
    }

    .staff-form .sf-field {
        display: block;
        width: 100%;
        min-width: 0;
    }

    .staff-form .sf-span-2 {
        grid-column: 1 / -1;
    }

    .staff-form .sf-label {
        display: block;
        margin-bottom: 8px;
        padding-left: 1px;
        color: var(--sf-text);
        font-size: 11px;
        font-weight: 800;
    }

    .staff-form .sf-input {
        display: block;
        width: 100%;
        max-width: 100%;
        min-width: 0;
        min-height: 42px;
        box-sizing: border-box;
        padding: 11px 13px;
        border: 1px solid var(--sf-border);
        border-radius: 7px;
        outline: none;
        background: var(--sf-surface);
        color: var(--sf-text);
        font-family: inherit;
        font-size: 12px;
        line-height: 1.5;
        box-shadow: none;
        transition: border-color .15s ease;
    }

    .staff-form .sf-input::placeholder {
        color: #94a3b8;
        opacity: 1;
    }

    .staff-form .sf-input:hover {
        border-color: #94a3b8;
    }

    .staff-form .sf-input:focus,
    .staff-form .sf-input:focus-visible {
        border: 1px solid var(--sf-primary);
        outline: none;
        box-shadow: none;
    }

    .staff-form .sf-dropdown {
        position: relative;
        width: 100%;
        min-width: 0;
    }

    .staff-form .sf-dropdown-trigger {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        width: 100%;
        min-height: 42px;
        box-sizing: border-box;
        padding: 10px 13px;
        border: 1px solid var(--sf-border);
        border-radius: 7px;
        outline: none;
        background: var(--sf-surface);
        color: var(--sf-text);
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;
        text-align: left;
        cursor: pointer;
        transition: border-color .15s ease;
    }

    .staff-form .sf-dropdown-trigger:hover {
        border-color: #94a3b8;
    }

    .staff-form .sf-dropdown-trigger:focus,
    .staff-form .sf-dropdown.is-open .sf-dropdown-trigger {
        border: 1px solid var(--sf-primary);
        outline: none;
        box-shadow: none;
    }

    .staff-form .sf-dropdown-trigger[aria-invalid="true"] {
        border-color: #dc2626;
    }

    .staff-form .sf-dropdown-label {
        min-width: 0;
        overflow: hidden;
        color: var(--sf-text);
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .staff-form .sf-dropdown-label.is-placeholder {
        color: #94a3b8;
        font-weight: 500;
    }

    .staff-form .sf-dropdown-chevron {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 17px;
        height: 17px;
        color: var(--sf-primary);
        transition: transform .15s ease;
    }

    .staff-form .sf-dropdown.is-open .sf-dropdown-chevron {
        transform: rotate(180deg);
    }

    .staff-form .sf-dropdown-menu {
        position: absolute;
        z-index: 100;
        top: calc(100% + 6px);
        left: 0;
        right: 0;
        max-height: 240px;
        overflow-y: auto;
        padding: 5px;
        border: 1px solid var(--sf-border);
        border-radius: 8px;
        background: #ffffff;
        box-shadow: 0 8px 22px rgba(15, 23, 42, .12);
    }

    .staff-form .sf-dropdown-menu[hidden] {
        display: none !important;
    }

    .staff-form .sf-dropdown-option {
        display: flex;
        align-items: center;
        width: 100%;
        min-height: 36px;
        box-sizing: border-box;
        padding: 9px 11px;
        border: 0;
        border-radius: 5px;
        background: transparent;
        color: #243653;
        font-family: inherit;
        font-size: 12px;
        font-weight: 500;
        line-height: 1.5;
        text-align: left;
        cursor: pointer;
        transition: background .12s ease, color .12s ease;
    }

    .staff-form .sf-dropdown-option:hover,
    .staff-form .sf-dropdown-option:focus-visible {
        outline: none;
        background: #e8eefb;
        color: #1e3a8a;
    }

    .staff-form .sf-dropdown-option.is-selected {
        background: #1e3a8a;
        color: #ffffff;
        font-weight: 700;
    }

    .staff-form .sf-dropdown-option.is-selected:hover,
    .staff-form .sf-dropdown-option.is-selected:focus-visible {
        background: #172f70;
        color: #ffffff;
    }

    .staff-form .sf-dropdown-option[hidden] {
        display: none !important;
    }

    .staff-form .sf-dropdown-empty {
        padding: 10px 11px;
        color: #94a3b8;
        font-size: 11px;
    }

    .staff-form .sf-note {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 14px;
        border: 1px solid var(--sf-border);
        border-radius: 7px;
        background: var(--sf-soft);
        color: var(--sf-muted);
        font-size: 11px;
        line-height: 1.7;
    }

    .staff-form .sf-note-icon {
        flex-shrink: 0;
        margin-top: 2px;
        color: var(--sf-primary);
    }

    .staff-form .sf-error-box {
        padding: 15px;
        border: 1px solid #fca5a5;
        border-radius: 7px;
        background: #fef2f2;
        color: #b91c1c;
        font-size: 11px;
    }

    .staff-form .sf-error-box ul {
        margin-top: 8px;
        padding-left: 18px;
        list-style: disc;
        line-height: 1.8;
    }

    .staff-form .sf-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 39px;
        padding: 10px 18px;
        border: 1px solid transparent;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease, color .15s ease, transform .12s ease;
    }

    .staff-form .sf-button-primary {
        background: var(--sf-primary);
        color: #ffffff;
    }

    .staff-form .sf-button-primary:hover {
        background: var(--sf-primary-hover);
    }

    .staff-form .sf-button-outline {
        border-color: var(--sf-border);
        background: var(--sf-surface);
        color: var(--sf-text);
    }

    .staff-form .sf-button-outline:hover {
        background: var(--sf-soft);
    }

    .staff-form .sf-button-cancel:hover {
        border-color: #dc2626;
        background: #fef2f2;
        color: #b91c1c;
    }

    .staff-form .sf-button-cancel:active {
        transform: translateY(1px);
        border-color: #b91c1c;
        background: #fee2e2;
        color: #991b1b;
    }

    .staff-form .sf-button-cancel:focus-visible {
        outline: 2px solid #dc2626;
        outline-offset: 2px;
    }

    .staff-form .sf-page-heading {
        color: var(--sf-text);
        font-size: 19px;
        font-weight: 900;
        line-height: 1.4;
    }

    .staff-form .sf-page-description {
        margin-top: 4px;
        color: var(--sf-muted);
        font-size: 11px;
        line-height: 1.5;
    }

    .dark .staff-form,
    [data-theme="dark"] .staff-form {
        --sf-text: #dbe5f4;
        --sf-muted: #94a3b8;
        --sf-border: #354761;
        --sf-surface: #1e293b;
        --sf-soft: #17243a;
        --sf-icon-bg: #172b50;
    }

    .dark .staff-form .sf-input,
    [data-theme="dark"] .staff-form .sf-input {
        border-color: #40516b;
        background-color: #17243a;
        color: #dbe5f4;
    }

    .dark .staff-form .sf-input::placeholder,
    [data-theme="dark"] .staff-form .sf-input::placeholder {
        color: #8292a9;
    }

    .dark .staff-form .sf-input:focus,
    [data-theme="dark"] .staff-form .sf-input:focus {
        border-color: #3b82f6;
    }

    .dark .staff-form .sf-dropdown-trigger,
    [data-theme="dark"] .staff-form .sf-dropdown-trigger {
        border-color: #40516b;
        background: #17243a;
        color: #dbe5f4;
    }

    .dark .staff-form .sf-dropdown-trigger:focus,
    .dark .staff-form .sf-dropdown.is-open .sf-dropdown-trigger,
    [data-theme="dark"] .staff-form .sf-dropdown-trigger:focus,
    [data-theme="dark"] .staff-form .sf-dropdown.is-open .sf-dropdown-trigger {
        border-color: #3b82f6;
    }

    .dark .staff-form .sf-dropdown-label,
    [data-theme="dark"] .staff-form .sf-dropdown-label {
        color: #dbe5f4;
    }

    .dark .staff-form .sf-dropdown-label.is-placeholder,
    [data-theme="dark"] .staff-form .sf-dropdown-label.is-placeholder {
        color: #8292a9;
    }

    .dark .staff-form .sf-dropdown-chevron,
    [data-theme="dark"] .staff-form .sf-dropdown-chevron {
        color: #93c5fd;
    }

    .dark .staff-form .sf-dropdown-menu,
    [data-theme="dark"] .staff-form .sf-dropdown-menu {
        border-color: #40516b;
        background: #1e293b;
        box-shadow: 0 8px 22px rgba(0, 0, 0, .3);
    }

    .dark .staff-form .sf-dropdown-option,
    [data-theme="dark"] .staff-form .sf-dropdown-option {
        color: #dbe5f4;
    }

    .dark .staff-form .sf-dropdown-option:hover,
    .dark .staff-form .sf-dropdown-option:focus-visible,
    [data-theme="dark"] .staff-form .sf-dropdown-option:hover,
    [data-theme="dark"] .staff-form .sf-dropdown-option:focus-visible {
        background: #263d63;
        color: #ffffff;
    }

    .dark .staff-form .sf-dropdown-option.is-selected,
    [data-theme="dark"] .staff-form .sf-dropdown-option.is-selected {
        background: #1e3a8a;
        color: #ffffff;
    }

    .dark .staff-form .sf-dropdown-option.is-selected:hover,
    [data-theme="dark"] .staff-form .sf-dropdown-option.is-selected:hover {
        background: #274a9b;
    }

    .dark .staff-form .sf-dropdown-empty,
    [data-theme="dark"] .staff-form .sf-dropdown-empty {
        color: #8292a9;
    }

    .dark .staff-form .sf-note,
    [data-theme="dark"] .staff-form .sf-note {
        border-color: #354761;
        background: #17243a;
    }

    .dark .staff-form .sf-button-outline,
    [data-theme="dark"] .staff-form .sf-button-outline {
        border-color: #354761;
        background: #17243a;
        color: #dbe5f4;
    }

    .dark .staff-form .sf-button-outline:hover,
    [data-theme="dark"] .staff-form .sf-button-outline:hover {
        background: #243550;
    }

    .dark .staff-form .sf-button-cancel:hover,
    [data-theme="dark"] .staff-form .sf-button-cancel:hover {
        border-color: #ef4444;
        background: #451a1a;
        color: #fecaca;
    }

    .dark .staff-form .sf-button-cancel:active,
    [data-theme="dark"] .staff-form .sf-button-cancel:active {
        border-color: #f87171;
        background: #7f1d1d;
        color: #ffffff;
    }

    .dark .staff-form .sf-error-box,
    [data-theme="dark"] .staff-form .sf-error-box {
        border-color: #7f1d1d;
        background: #450a0a55;
        color: #fca5a5;
    }

    .staff-form [hidden] {
        display: none !important;
    }

    @media (max-width: 767px) {
        .staff-form .sf-card {
            padding: 17px;
        }

        .staff-form .sf-section-heading {
            margin-bottom: 17px;
        }
    }

    @media (max-width: 640px) {
        .staff-form .sf-grid {
            grid-template-columns: minmax(0, 1fr);
            column-gap: 0;
            row-gap: 16px;
        }

        .staff-form .sf-span-2 {
            grid-column: auto;
        }
    }

    @media (max-width: 480px) {
        .staff-form .sf-actions {
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            width: 100%;
        }

        .staff-form .sf-actions .sf-button {
            flex: 1 1 0;
            width: auto;
            min-width: 0;
            min-height: 39px;
            padding: 9px 8px;
            gap: 5px;
            font-size: 10px;
            white-space: nowrap;
        }

        .staff-form .sf-actions .sf-button i {
            width: 13px;
            height: 13px;
            flex-shrink: 0;
        }
    }

    @media (max-width: 360px) {
        .staff-form .sf-actions {
            gap: 6px;
        }

        .staff-form .sf-actions .sf-button {
            padding-right: 5px;
            padding-left: 5px;
            font-size: 9px;
        }
    }

    /* =========================================================
       STAFF FORM MODALS
    ========================================================= */

    .sf-modal-overlay {
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(15, 23, 42, .62);
        backdrop-filter: blur(7px);
        -webkit-backdrop-filter: blur(7px);
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: opacity .22s ease, visibility .22s ease;
    }

    .sf-modal-overlay.is-visible {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }

    .sf-modal-box {
        position: relative;
        width: 100%;
        max-width: 420px;
        max-height: min(88vh, 700px);
        overflow-y: auto;
        padding: 30px 28px 26px;
        border: 1px solid #dbe4f3;
        border-radius: 15px;
        background: #ffffff;
        color: #243653;
        text-align: center;
        box-shadow: 0 24px 70px rgba(15, 23, 42, .25);
        transform: translateY(18px) scale(.96);
        transition: transform .25s cubic-bezier(.2, .8, .2, 1);
    }

    .sf-modal-overlay.is-visible .sf-modal-box {
        transform: translateY(0) scale(1);
    }

    .sf-modal-title {
        margin: 18px 0 8px;
        color: #1e293b;
        font-size: 19px;
        font-weight: 900;
        line-height: 1.4;
    }

    .sf-modal-message {
        margin: 0 auto;
        max-width: 340px;
        color: #64748b;
        font-size: 12px;
        line-height: 1.8;
        overflow-wrap: anywhere;
    }

    .sf-modal-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        margin-top: 24px;
    }

    .sf-modal-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-width: 112px;
        min-height: 41px;
        padding: 10px 17px;
        border: 1px solid transparent;
        border-radius: 7px;
        font-family: inherit;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
        transition: background .15s ease, transform .12s ease, border-color .15s ease;
    }

    .sf-modal-button:active {
        transform: translateY(1px);
    }

    .sf-modal-button-primary {
        background: #1e3a8a;
        color: #ffffff;
    }

    .sf-modal-button-primary:hover {
        background: #172f70;
    }

    .sf-modal-button-secondary {
        border-color: #cbd5e8;
        background: #ffffff;
        color: #334155;
    }

    .sf-modal-button-secondary:hover {
        border-color: #dc2626;
        background: #fef2f2;
        color: #b91c1c;
    }

    .sf-modal-icon-wrap {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 76px;
        height: 76px;
        margin: 0 auto;
        border-radius: 50%;
    }

    .sf-modal-icon-wrap svg {
        width: 36px;
        height: 36px;
    }

    /* CONFIRM ICON */
    .sf-modal-confirm-icon {
        background: #e8eefb;
        color: #1e3a8a;
        animation: sfConfirmPop .42s ease both;
    }

    .sf-modal-confirm-icon::before {
        content: "";
        position: absolute;
        inset: -7px;
        border: 1px solid rgba(30, 58, 138, .18);
        border-radius: 50%;
    }

    /* SUCCESS ICON */
    .sf-modal-success-icon {
        background: #dcfce7;
        color: #16a34a;
        animation: sfSuccessPop .55s cubic-bezier(.2, .8, .2, 1) both;
        box-shadow: 0 0 0 8px rgba(34, 197, 94, .08);
    }

    .sf-modal-success-icon::before {
        content: "";
        position: absolute;
        inset: -7px;
        border: 2px solid rgba(34, 197, 94, .25);
        border-radius: 50%;
        animation: sfSuccessRing .7s ease-out both;
    }

    .sf-modal-success-icon svg {
        animation: sfCheckDraw .55s .12s ease both;
    }

    /* ERROR ICON */
    .sf-modal-error-icon {
        background: #fee2e2;
        color: #dc2626;
        animation: sfErrorPop .42s ease both;
    }

    /* INFO ICON */
    .sf-modal-info-icon {
        background: #dbeafe;
        color: #2563eb;
        animation: sfConfirmPop .42s ease both;
    }

    .sf-modal-validation-list {
        max-height: 170px;
        overflow-y: auto;
        margin: 17px 0 0;
        padding: 12px 14px 12px 30px;
        border: 1px solid #fecaca;
        border-radius: 8px;
        background: #fff7f7;
        color: #b91c1c;
        font-size: 11px;
        line-height: 1.7;
        text-align: left;
        list-style: disc;
    }

    .sf-modal-validation-list li + li {
        margin-top: 4px;
    }

    /* SUCCESS CONFETTI PARTICLES */
    .sf-modal-particles {
        position: absolute;
        inset: -25px;
        overflow: visible;
        pointer-events: none;
    }

    .sf-modal-particles span {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 6px;
        height: 9px;
        border-radius: 2px;
        background: #22c55e;
        opacity: 0;
        animation: sfParticleBurst .85s ease-out forwards;
    }

    .sf-modal-particles span:nth-child(1) {
        --sf-px: -38px; --sf-py: -37px; --sf-pr: -30deg;
        background: #22c55e; animation-delay: .08s;
    }

    .sf-modal-particles span:nth-child(2) {
        --sf-px: 37px; --sf-py: -35px; --sf-pr: 45deg;
        background: #86efac; animation-delay: .12s;
    }

    .sf-modal-particles span:nth-child(3) {
        --sf-px: -45px; --sf-py: 12px; --sf-pr: 65deg;
        background: #16a34a; animation-delay: .16s;
    }

    .sf-modal-particles span:nth-child(4) {
        --sf-px: 45px; --sf-py: 14px; --sf-pr: -55deg;
        background: #4ade80; animation-delay: .2s;
    }

    .sf-modal-particles span:nth-child(5) {
        --sf-px: -23px; --sf-py: 43px; --sf-pr: 80deg;
        background: #15803d; animation-delay: .24s;
    }

    .sf-modal-particles span:nth-child(6) {
        --sf-px: 24px; --sf-py: 43px; --sf-pr: -80deg;
        background: #86efac; animation-delay: .28s;
    }

    .sf-modal-particles span:nth-child(7) {
        --sf-px: 0px; --sf-py: -49px; --sf-pr: 35deg;
        background: #16a34a; animation-delay: .1s;
    }

    .sf-modal-particles span:nth-child(8) {
        --sf-px: 0px; --sf-py: 48px; --sf-pr: -25deg;
        background: #22c55e; animation-delay: .22s;
    }

    /* DARK MODAL */
    .dark .sf-modal-box,
    [data-theme="dark"] .sf-modal-box {
        border-color: #354761;
        background: #1e293b;
        color: #dbe5f4;
        box-shadow: 0 24px 70px rgba(0, 0, 0, .5);
    }

    .dark .sf-modal-title,
    [data-theme="dark"] .sf-modal-title {
        color: #f1f5f9;
    }

    .dark .sf-modal-message,
    [data-theme="dark"] .sf-modal-message {
        color: #a8b7cc;
    }

    .dark .sf-modal-confirm-icon,
    [data-theme="dark"] .sf-modal-confirm-icon {
        background: #172b50;
        color: #93c5fd;
    }

    .dark .sf-modal-success-icon,
    [data-theme="dark"] .sf-modal-success-icon {
        background: #123522;
        color: #4ade80;
        box-shadow: 0 0 0 8px rgba(34, 197, 94, .06);
    }

    .dark .sf-modal-error-icon,
    [data-theme="dark"] .sf-modal-error-icon {
        background: #451a1a;
        color: #f87171;
    }

    .dark .sf-modal-info-icon,
    [data-theme="dark"] .sf-modal-info-icon {
        background: #172b50;
        color: #93c5fd;
    }

    .dark .sf-modal-button-secondary,
    [data-theme="dark"] .sf-modal-button-secondary {
        border-color: #40516b;
        background: #17243a;
        color: #dbe5f4;
    }

    .dark .sf-modal-button-secondary:hover,
    [data-theme="dark"] .sf-modal-button-secondary:hover {
        border-color: #ef4444;
        background: #451a1a;
        color: #fecaca;
    }

    .dark .sf-modal-validation-list,
    [data-theme="dark"] .sf-modal-validation-list {
        border-color: #7f1d1d;
        background: #450a0a55;
        color: #fca5a5;
    }

    @keyframes sfConfirmPop {
        0% { opacity: 0; transform: scale(.65) rotate(-8deg); }
        70% { opacity: 1; transform: scale(1.08) rotate(2deg); }
        100% { opacity: 1; transform: scale(1) rotate(0); }
    }

    @keyframes sfSuccessPop {
        0% { opacity: 0; transform: scale(.35); }
        65% { opacity: 1; transform: scale(1.15); }
        100% { opacity: 1; transform: scale(1); }
    }

    @keyframes sfSuccessRing {
        0% { opacity: 0; transform: scale(.65); }
        65% { opacity: .8; transform: scale(1.12); }
        100% { opacity: .25; transform: scale(1); }
    }

    @keyframes sfCheckDraw {
        0% { opacity: 0; transform: scale(.5) rotate(-25deg); }
        100% { opacity: 1; transform: scale(1) rotate(0); }
    }

    @keyframes sfErrorPop {
        0% { opacity: 0; transform: scale(.7) translateX(-8px); }
        35% { transform: scale(1.04) translateX(7px); }
        70% { transform: scale(1) translateX(-3px); }
        100% { opacity: 1; transform: scale(1) translateX(0); }
    }

    @keyframes sfParticleBurst {
        0% {
            opacity: 0;
            transform: translate(-50%, -50%) scale(.4) rotate(0);
        }
        18% {
            opacity: 1;
        }
        100% {
            opacity: 0;
            transform: translate(calc(-50% + var(--sf-px)), calc(-50% + var(--sf-py))) scale(1) rotate(var(--sf-pr));
        }
    }

    @media (max-width: 480px) {
        .sf-modal-overlay {
            padding: 14px;
        }

        .sf-modal-box {
            padding: 26px 20px 22px;
            border-radius: 13px;
        }

        .sf-modal-title {
            font-size: 17px;
        }

        .sf-modal-actions {
            gap: 8px;
        }

        .sf-modal-button {
            flex: 1;
            min-width: 0;
            padding: 10px 12px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .sf-modal-overlay,
        .sf-modal-box,
        .sf-modal-icon-wrap,
        .sf-modal-icon-wrap svg,
        .sf-modal-particles span {
            animation: none !important;
            transition: none !important;
        }

        .sf-modal-overlay.is-visible .sf-modal-box {
            transform: none;
        }
    }
</style>

<div class="staff-form mx-auto w-full max-w-7xl space-y-5">

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="sf-error-box">
            <div class="flex items-center gap-2 font-extrabold">
                <i data-lucide="alert-circle" class="h-4 w-4"></i>
                Please correct the following errors:
            </div>

            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="staffForm"
          method="POST"
          action="{{ $staff ? route('users.update', $staff) : route('users.store') }}"
          class="space-y-5">

        @csrf

        @if($staff)
            @method('PUT')
        @endif

        {{-- PERSONAL INFORMATION --}}
        <div class="sf-card">

            <div class="sf-section-heading">
                <div class="sf-section-icon">
                    <i data-lucide="user-round" class="h-4 w-4"></i>
                </div>

                <div>
                    <h3 class="sf-section-title">Personal Information</h3>
                </div>
            </div>

            <div class="sf-grid">

                <div class="sf-field">
                    <label for="staffName" class="sf-label">Full name *</label>

                    <input
                        id="staffName"
                        name="name"
                        value="{{ old('name', $staff?->name) }}"
                        required
                        class="sf-input"
                        placeholder="Employee full name"
                    >
                </div>

                <div class="sf-field">
                    <label for="staffEmail" class="sf-label">Email address *</label>

                    <input
                        type="email"
                        id="staffEmail"
                        name="email"
                        value="{{ old('email', $staff?->email) }}"
                        required
                        class="sf-input"
                        placeholder="employee@company.com"
                    >
                </div>

                <div class="sf-field">
                    <label for="employeeNumber" class="sf-label">Employee number</label>

                    <input
                        id="employeeNumber"
                        name="employee_number"
                        value="{{ old('employee_number', $staff?->employee_number) }}"
                        class="sf-input"
                        placeholder="e.g. LA-001"
                    >
                </div>

                <div class="sf-field">
                    <label for="staffPhone" class="sf-label">Phone number</label>

                    <input
                        id="staffPhone"
                        name="phone"
                        value="{{ old('phone', $staff?->phone) }}"
                        class="sf-input"
                        placeholder="+254 7XX XXX XXX"
                    >
                </div>

                <div class="sf-field sf-span-2">
                    <label for="jobTitle" class="sf-label">Job title</label>

                    <input
                        id="jobTitle"
                        name="job_title"
                        value="{{ old('job_title', $staff?->job_title) }}"
                        class="sf-input"
                        placeholder="e.g. Credit Officer"
                    >
                </div>

            </div>
        </div>

        {{-- ACCESS AND ORGANISATION --}}
        <div class="sf-card">

            <div class="sf-section-heading">
                <div class="sf-section-icon">
                    <i data-lucide="shield-check" class="h-4 w-4"></i>
                </div>

                <div>
                    <h3 class="sf-section-title">Access & Organisation</h3>
                </div>
            </div>

            <div class="sf-grid">

                {{-- SYSTEM ROLE --}}
                <div class="sf-field sf-span-2">
                    <label class="sf-label">System role *</label>

                    <div class="sf-dropdown"
                         data-sf-dropdown
                         data-placeholder="Select role"
                         data-required="true">

                        <input type="hidden"
                               name="role"
                               value="{{ $selectedRole }}"
                               data-sf-value>

                        <button type="button"
                                class="sf-dropdown-trigger"
                                aria-haspopup="listbox"
                                aria-expanded="false">
                            <span class="sf-dropdown-label {{ $selectedRoleLabel ? '' : 'is-placeholder' }}"
                                  data-sf-label>
                                {{ $selectedRoleLabel ?: 'Select role' }}
                            </span>

                            <span class="sf-dropdown-chevron">
                                <i data-lucide="chevron-down" class="h-4 w-4"></i>
                            </span>
                        </button>

                        <div class="sf-dropdown-menu"
                             role="listbox"
                             hidden>

                            <button type="button"
                                    class="sf-dropdown-option"
                                    data-value="">
                                Select role
                            </button>

                            @foreach($roles as $role)
                                <button type="button"
                                        class="sf-dropdown-option {{ $selectedRole === $role ? 'is-selected' : '' }}"
                                        data-value="{{ $role }}"
                                        role="option"
                                        aria-selected="{{ $selectedRole === $role ? 'true' : 'false' }}">
                                    {{ ucwords(str_replace('_', ' ', $role)) }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- REGION --}}
                <div id="regionField" class="sf-field">
                    <label class="sf-label">Region</label>

                    <div class="sf-dropdown"
                         data-sf-dropdown
                         data-placeholder="Select region">

                        <input type="hidden"
                               name="region_id"
                               value="{{ $selectedRegion }}"
                               data-sf-value>

                        <button type="button"
                                class="sf-dropdown-trigger"
                                aria-haspopup="listbox"
                                aria-expanded="false">
                            <span class="sf-dropdown-label {{ $selectedRegionLabel ? '' : 'is-placeholder' }}"
                                  data-sf-label>
                                {{ $selectedRegionLabel ?: 'Select region' }}
                            </span>

                            <span class="sf-dropdown-chevron">
                                <i data-lucide="chevron-down" class="h-4 w-4"></i>
                            </span>
                        </button>

                        <div class="sf-dropdown-menu"
                             role="listbox"
                             hidden>

                            <button type="button"
                                    class="sf-dropdown-option"
                                    data-value="">
                                Select region
                            </button>

                            @foreach($regions as $region)
                                <button type="button"
                                        class="sf-dropdown-option {{ (string)$selectedRegion === (string)$region->id ? 'is-selected' : '' }}"
                                        data-value="{{ $region->id }}"
                                        role="option"
                                        aria-selected="{{ (string)$selectedRegion === (string)$region->id ? 'true' : 'false' }}">
                                    {{ $region->name }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- AREA --}}
                <div id="areaField" class="sf-field">
                    <label class="sf-label">Area</label>

                    <div class="sf-dropdown"
                         data-sf-dropdown
                         data-placeholder="Select area">

                        <input type="hidden"
                               name="area_id"
                               value="{{ $selectedArea }}"
                               data-sf-value>

                        <button type="button"
                                class="sf-dropdown-trigger"
                                aria-haspopup="listbox"
                                aria-expanded="false">
                            <span class="sf-dropdown-label {{ $selectedAreaLabel ? '' : 'is-placeholder' }}"
                                  data-sf-label>
                                {{ $selectedAreaLabel ?: 'Select area' }}
                            </span>

                            <span class="sf-dropdown-chevron">
                                <i data-lucide="chevron-down" class="h-4 w-4"></i>
                            </span>
                        </button>

                        <div class="sf-dropdown-menu"
                             role="listbox"
                             hidden>

                            <button type="button"
                                    class="sf-dropdown-option"
                                    data-value="">
                                Select area
                            </button>

                            @foreach($areas as $area)
                                <button type="button"
                                        class="sf-dropdown-option {{ (string)$selectedArea === (string)$area->id ? 'is-selected' : '' }}"
                                        data-value="{{ $area->id }}"
                                        data-region="{{ $area->region_id }}"
                                        role="option"
                                        aria-selected="{{ (string)$selectedArea === (string)$area->id ? 'true' : 'false' }}">
                                    {{ $area->name }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- BRANCH --}}
                <div id="branchField" class="sf-field sf-span-2">
                    <label class="sf-label">Branch</label>

                    <div class="sf-dropdown"
                         data-sf-dropdown
                         data-placeholder="Select branch">

                        <input type="hidden"
                               name="branch_id"
                               value="{{ $selectedBranch }}"
                               data-sf-value>

                        <button type="button"
                                class="sf-dropdown-trigger"
                                aria-haspopup="listbox"
                                aria-expanded="false">
                            <span class="sf-dropdown-label {{ $selectedBranchLabel ? '' : 'is-placeholder' }}"
                                  data-sf-label>
                                {{ $selectedBranchLabel ?: 'Select branch' }}
                            </span>

                            <span class="sf-dropdown-chevron">
                                <i data-lucide="chevron-down" class="h-4 w-4"></i>
                            </span>
                        </button>

                        <div class="sf-dropdown-menu"
                             role="listbox"
                             hidden>

                            <button type="button"
                                    class="sf-dropdown-option"
                                    data-value="">
                                Select branch
                            </button>

                            @foreach($branches as $branch)
                                <button type="button"
                                        class="sf-dropdown-option {{ (string)$selectedBranch === (string)$branch->id ? 'is-selected' : '' }}"
                                        data-value="{{ $branch->id }}"
                                        data-area="{{ $branch->area_id }}"
                                        role="option"
                                        aria-selected="{{ (string)$selectedBranch === (string)$branch->id ? 'true' : 'false' }}">
                                    {{ $branch->name }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>

            <div class="sf-note mt-5">
                <i data-lucide="info" class="sf-note-icon h-4 w-4"></i>

                <p>
                    Staff access is restricted according to their assigned role and organisational location.
                    Head Office roles do not require a region, area or branch.
                </p>
            </div>

        </div>

        {{-- LOGIN CREDENTIALS --}}
        <div class="sf-card">

            <div class="sf-section-heading">
                <div class="sf-section-icon">
                    <i data-lucide="key-round" class="h-4 w-4"></i>
                </div>

                <div>
                    <h3 class="sf-section-title">Login Credentials</h3>
                    <p class="sf-section-description">
                        {{ $staff
                            ? 'Leave password empty to keep the existing password.'
                            : 'Create the employee login password.' }}
                    </p>
                </div>
            </div>

            <div class="sf-grid">

                <div class="sf-field">
                    <label for="staffPassword" class="sf-label">
                        Password {{ $staff ? '' : '*' }}
                    </label>

                    <input
                        type="password"
                        id="staffPassword"
                        name="password"
                        {{ $staff ? '' : 'required' }}
                        minlength="8"
                        class="sf-input"
                        autocomplete="new-password"
                    >
                </div>

                <div class="sf-field">
                    <label for="staffPasswordConfirmation" class="sf-label">
                        Confirm password {{ $staff ? '' : '*' }}
                    </label>

                    <input
                        type="password"
                        id="staffPasswordConfirmation"
                        name="password_confirmation"
                        {{ $staff ? '' : 'required' }}
                        minlength="8"
                        class="sf-input"
                        autocomplete="new-password"
                    >
                </div>

            </div>
        </div>

        {{-- FORM ACTIONS --}}
        <div class="sf-actions flex justify-end gap-3">

            <a href="{{ route('users.index') }}"
               class="sf-button sf-button-outline sf-button-cancel">
                <i data-lucide="x" class="h-3.5 w-3.5"></i>
                Cancel
            </a>

            <button type="submit" class="sf-button sf-button-primary">
                <i data-lucide="{{ $staff ? 'save' : 'user-plus' }}" class="h-3.5 w-3.5"></i>
                {{ $staff ? 'Save Changes' : 'Create Staff Account' }}
            </button>

        </div>

    </form>
</div>

{{-- =========================================================
     CONFIRMATION MODAL
========================================================= --}}
<div id="sfConfirmModal"
     class="sf-modal-overlay"
     aria-hidden="true">

    <div class="sf-modal-box"
         role="dialog"
         aria-modal="true"
         aria-labelledby="sfConfirmTitle"
         aria-describedby="sfConfirmMessage"
         tabindex="-1">

        <div class="sf-modal-icon-wrap sf-modal-confirm-icon">
            <i data-lucide="{{ $staff ? 'save' : 'user-plus' }}"></i>
        </div>

        <h2 id="sfConfirmTitle" class="sf-modal-title">
            {{ $staff ? 'Save Staff Changes?' : 'Create Staff Account?' }}
        </h2>

        <p id="sfConfirmMessage" class="sf-modal-message">
            {{ $staff
                ? 'Are you sure you want to save the changes to this staff member?'
                : 'Are you sure you want to create this staff account with the details provided?' }}
        </p>

        <div class="sf-modal-actions">
            <button type="button"
                    id="sfConfirmCancel"
                    class="sf-modal-button sf-modal-button-secondary">
                Cancel
            </button>

            <button type="button"
                    id="sfConfirmProceed"
                    class="sf-modal-button sf-modal-button-primary">
                <i data-lucide="{{ $staff ? 'save' : 'user-plus' }}" class="h-3.5 w-3.5"></i>
                {{ $staff ? 'Save Changes' : 'Create Account' }}
            </button>
        </div>
    </div>
</div>

{{-- =========================================================
     FEEDBACK MODAL: SUCCESS / ERROR / VALIDATION
========================================================= --}}
<div id="sfFeedbackModal"
     class="sf-modal-overlay"
     aria-hidden="true">

    <div class="sf-modal-box"
         role="dialog"
         aria-modal="true"
         aria-labelledby="sfFeedbackTitle"
         aria-describedby="sfFeedbackMessage"
         tabindex="-1">

        <div id="sfFeedbackIcon"
             class="sf-modal-icon-wrap sf-modal-info-icon">

            <i data-lucide="info" id="sfFeedbackIconSvg"></i>

            <div id="sfSuccessParticles"
                 class="sf-modal-particles"
                 aria-hidden="true">
                <span></span>
                <span></span>
                <span></span>
                <span></span>
                <span></span>
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>

        <h2 id="sfFeedbackTitle" class="sf-modal-title">
            Notification
        </h2>

        <p id="sfFeedbackMessage" class="sf-modal-message"></p>

        <ul id="sfFeedbackErrors"
            class="sf-modal-validation-list"
            hidden></ul>

        <div class="sf-modal-actions">
            <button type="button"
                    id="sfFeedbackOkay"
                    class="sf-modal-button sf-modal-button-primary">
                Okay
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('staffForm');

    if (!form) return;

    const role = form.querySelector('[name="role"]');
    const region = form.querySelector('[name="region_id"]');
    const area = form.querySelector('[name="area_id"]');
    const branch = form.querySelector('[name="branch_id"]');

    const regionField = document.getElementById('regionField');
    const areaField = document.getElementById('areaField');
    const branchField = document.getElementById('branchField');

    const dropdowns = [...form.querySelectorAll('[data-sf-dropdown]')];

    /* =====================================================
       MODAL ELEMENTS AND STATE
    ===================================================== */

    const confirmModal = document.getElementById('sfConfirmModal');
    const feedbackModal = document.getElementById('sfFeedbackModal');

    const confirmBox = confirmModal.querySelector('.sf-modal-box');
    const feedbackBox = feedbackModal.querySelector('.sf-modal-box');

    const confirmCancel = document.getElementById('sfConfirmCancel');
    const confirmProceed = document.getElementById('sfConfirmProceed');
    const feedbackOkay = document.getElementById('sfFeedbackOkay');

    const feedbackTitle = document.getElementById('sfFeedbackTitle');
    const feedbackMessage = document.getElementById('sfFeedbackMessage');
    const feedbackErrors = document.getElementById('sfFeedbackErrors');
    const feedbackIcon = document.getElementById('sfFeedbackIcon');
    const feedbackIconSvg = document.getElementById('sfFeedbackIconSvg');

    let activeModal = null;
    let previousFocusedElement = null;
    let bodyScrollPosition = 0;
    let submissionConfirmed = false;
    let isSubmitting = false;

    const modalSuccessMessage = @json($sfModalSuccess);
    const modalErrorMessage = @json($sfModalError);
    const modalValidationErrors = @json($sfModalValidationErrors);
    const modalHasFeedback = @json($sfModalHasFeedback);

    function lockBodyScroll() {
        bodyScrollPosition = window.scrollY || window.pageYOffset || 0;

        document.body.dataset.sfModalScrollLocked = 'true';
        document.body.style.position = 'fixed';
        document.body.style.top = `-${bodyScrollPosition}px`;
        document.body.style.left = '0';
        document.body.style.right = '0';
        document.body.style.width = '100%';
        document.body.style.overflow = 'hidden';
    }

    function unlockBodyScroll() {
        if (document.body.dataset.sfModalScrollLocked !== 'true') {
            return;
        }

        document.body.style.position = '';
        document.body.style.top = '';
        document.body.style.left = '';
        document.body.style.right = '';
        document.body.style.width = '';
        document.body.style.overflow = '';

        delete document.body.dataset.sfModalScrollLocked;

        window.scrollTo(0, bodyScrollPosition);
    }

    function openModal(modal, focusTarget = null) {
        if (activeModal && activeModal !== modal) {
            closeModal(activeModal, false);
        }

        previousFocusedElement = document.activeElement;
        activeModal = modal;

        lockBodyScroll();

        modal.classList.add('is-visible');
        modal.setAttribute('aria-hidden', 'false');

        requestAnimationFrame(() => {
            const target = focusTarget || modal.querySelector('button') || modal.querySelector('.sf-modal-box');
            target?.focus();
        });
    }

    function closeModal(modal, restoreFocus = true) {
        if (!modal) return;

        modal.classList.remove('is-visible');
        modal.setAttribute('aria-hidden', 'true');

        if (activeModal === modal) {
            activeModal = null;
        }

        unlockBodyScroll();

        if (restoreFocus && previousFocusedElement && typeof previousFocusedElement.focus === 'function') {
            previousFocusedElement.focus();
        }
    }

    function closeActiveModal() {
        if (activeModal === confirmModal) {
            closeModal(confirmModal);
        } else if (activeModal === feedbackModal) {
            closeModal(feedbackModal);
        }
    }

    function setFeedbackIcon(type) {
        feedbackIcon.classList.remove(
            'sf-modal-confirm-icon',
            'sf-modal-success-icon',
            'sf-modal-error-icon',
            'sf-modal-info-icon'
        );

        if (type === 'success') {
            feedbackIcon.classList.add('sf-modal-success-icon');
            feedbackIconSvg.setAttribute('data-lucide', 'check');
        } else if (type === 'error') {
            feedbackIcon.classList.add('sf-modal-error-icon');
            feedbackIconSvg.setAttribute('data-lucide', 'alert-circle');
        } else {
            feedbackIcon.classList.add('sf-modal-info-icon');
            feedbackIconSvg.setAttribute('data-lucide', 'info');
        }

        if (window.lucide) {
            window.lucide.createIcons();
        }
    }

    function showFeedback({
        type = 'info',
        title = 'Notification',
        message = '',
        errors = []
    } = {}) {
        feedbackTitle.textContent = title;
        feedbackMessage.textContent = message || '';

        feedbackErrors.innerHTML = '';
        feedbackErrors.hidden = !errors.length;

        errors.forEach(error => {
            const li = document.createElement('li');
            li.textContent = error;
            feedbackErrors.appendChild(li);
        });

        setFeedbackIcon(type);

        openModal(feedbackModal, feedbackOkay);
    }

    /* =====================================================
       CUSTOM DROPDOWN FUNCTIONS
    ===================================================== */

    function closeDropdown(dropdown) {
        const menu = dropdown.querySelector('.sf-dropdown-menu');
        const trigger = dropdown.querySelector('.sf-dropdown-trigger');

        menu.hidden = true;
        dropdown.classList.remove('is-open');
        trigger.setAttribute('aria-expanded', 'false');
    }

    function closeAllDropdowns(except = null) {
        dropdowns.forEach(dropdown => {
            if (dropdown !== except) {
                closeDropdown(dropdown);
            }
        });
    }

    function openDropdown(dropdown) {
        closeAllDropdowns(dropdown);

        const menu = dropdown.querySelector('.sf-dropdown-menu');
        const trigger = dropdown.querySelector('.sf-dropdown-trigger');

        menu.hidden = false;
        dropdown.classList.add('is-open');
        trigger.setAttribute('aria-expanded', 'true');
    }

    function setDropdownValue(dropdown, value) {
        const hiddenInput = dropdown.querySelector('[data-sf-value]');
        const label = dropdown.querySelector('[data-sf-label]');
        const options = [...dropdown.querySelectorAll('.sf-dropdown-option')];

        const selectedOption = options.find(option =>
            option.dataset.value === String(value) && !option.hidden
        ) || options.find(option =>
            option.dataset.value === String(value)
        );

        const placeholder = dropdown.dataset.placeholder || 'Select option';

        hiddenInput.value = selectedOption ? selectedOption.dataset.value : '';

        label.textContent = selectedOption
            ? selectedOption.textContent.trim()
            : placeholder;

        label.classList.toggle(
            'is-placeholder',
            !selectedOption || !selectedOption.dataset.value
        );

        options.forEach(option => {
            const selected = option === selectedOption && option.dataset.value !== '';

            option.classList.toggle('is-selected', selected);
            option.setAttribute('aria-selected', selected ? 'true' : 'false');
        });

        dropdown.querySelector('.sf-dropdown-trigger').removeAttribute('aria-invalid');
    }

    function getDropdown(input) {
        return input.closest('[data-sf-dropdown]');
    }

    function getOptionValue(option) {
        return option.dataset.value || '';
    }

    /* =====================================================
       INITIALISE DROPDOWN EVENTS
    ===================================================== */

    dropdowns.forEach(dropdown => {
        const trigger = dropdown.querySelector('.sf-dropdown-trigger');
        const menu = dropdown.querySelector('.sf-dropdown-menu');

        trigger.addEventListener('click', function () {
            if (menu.hidden) {
                openDropdown(dropdown);
            } else {
                closeDropdown(dropdown);
            }
        });

        dropdown.querySelectorAll('.sf-dropdown-option').forEach(option => {
            option.addEventListener('click', function () {
                if (option.hidden) return;

                setDropdownValue(dropdown, getOptionValue(option));
                closeDropdown(dropdown);

                const input = dropdown.querySelector('[data-sf-value]');

                if (input.name === 'role') {
                    updateFields();
                }

                if (input.name === 'region_id') {
                    filterAreas();
                }

                if (input.name === 'area_id') {
                    filterBranches();
                }
            });
        });

        trigger.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeDropdown(dropdown);
                trigger.focus();
            }

            if (event.key === 'ArrowDown') {
                event.preventDefault();
                openDropdown(dropdown);

                const firstOption = [...menu.querySelectorAll('.sf-dropdown-option')]
                    .find(option => !option.hidden);

                firstOption?.focus();
            }
        });

        menu.addEventListener('keydown', function (event) {
            const visibleOptions = [...menu.querySelectorAll('.sf-dropdown-option')]
                .filter(option => !option.hidden);

            const currentIndex = visibleOptions.indexOf(document.activeElement);

            if (event.key === 'Escape') {
                closeDropdown(dropdown);
                trigger.focus();
            }

            if (event.key === 'ArrowDown') {
                event.preventDefault();
                visibleOptions[(currentIndex + 1) % visibleOptions.length]?.focus();
            }

            if (event.key === 'ArrowUp') {
                event.preventDefault();
                visibleOptions[(currentIndex - 1 + visibleOptions.length) % visibleOptions.length]?.focus();
            }

            if (event.key === 'Tab') {
                closeDropdown(dropdown);
            }
        });
    });

    document.addEventListener('click', function (event) {
        if (!event.target.closest('.staff-form [data-sf-dropdown]')) {
            closeAllDropdowns();
        }
    });

    /* =====================================================
       FILTER AREAS BY REGION
    ===================================================== */

    function filterAreas() {
        const selectedRegion = region.value;
        const areaDropdown = getDropdown(area);
        const areaOptions = areaDropdown.querySelectorAll('.sf-dropdown-option');

        areaOptions.forEach(option => {
            if (!option.dataset.value) return;

            option.hidden = Boolean(
                selectedRegion &&
                option.dataset.region !== selectedRegion
            );
        });

        const selectedAreaOption = [...areaOptions].find(option =>
            option.dataset.value === area.value
        );

        if (area.value && (!selectedAreaOption || selectedAreaOption.hidden)) {
            setDropdownValue(areaDropdown, '');
        }

        filterBranches();
    }

    /* =====================================================
       FILTER BRANCHES BY AREA
    ===================================================== */

    function filterBranches() {
        const selectedArea = area.value;
        const branchDropdown = getDropdown(branch);
        const branchOptions = branchDropdown.querySelectorAll('.sf-dropdown-option');

        branchOptions.forEach(option => {
            if (!option.dataset.value) return;

            option.hidden = Boolean(
                selectedArea &&
                option.dataset.area !== selectedArea
            );
        });

        const selectedBranchOption = [...branchOptions].find(option =>
            option.dataset.value === branch.value
        );

        if (branch.value && (!selectedBranchOption || selectedBranchOption.hidden)) {
            setDropdownValue(branchDropdown, '');
        }
    }

    /* =====================================================
       ROLE-BASED LOCATION FIELDS
    ===================================================== */

    function updateFields() {
        const selected = role.value;

        const isHeadOffice = ['super_admin', 'operations_manager'].includes(selected);
        const isRegional = selected === 'regional_manager';
        const isArea = selected === 'area_manager';

        const isBranch = [
            'branch_manager',
            'loan_officer',
            'credit_officer',
            'cashier',
            'accountant',
            'auditor'
        ].includes(selected);

        regionField.hidden = isHeadOffice;
        areaField.hidden = isHeadOffice || isRegional;
        branchField.hidden = isHeadOffice || isRegional || isArea;

        regionField.dataset.required = (isRegional || isArea || isBranch) ? 'true' : 'false';
        areaField.dataset.required = (isArea || isBranch) ? 'true' : 'false';
        branchField.dataset.required = isBranch ? 'true' : 'false';

        if (isHeadOffice) {
            setDropdownValue(getDropdown(region), '');
            setDropdownValue(getDropdown(area), '');
            setDropdownValue(getDropdown(branch), '');
        } else if (isRegional) {
            setDropdownValue(getDropdown(area), '');
            setDropdownValue(getDropdown(branch), '');
        } else if (isArea) {
            setDropdownValue(getDropdown(branch), '');
        }

        filterAreas();
    }

    /* =====================================================
       REQUIRED CUSTOM DROPDOWN VALIDATION
       Runs before the confirmation modal.
    ===================================================== */

    function validateCustomDropdowns() {
        closeAllDropdowns();

        const requiredDropdowns = dropdowns.filter(dropdown => {
            if (dropdown.closest('[hidden]')) return false;

            return dropdown.dataset.required === 'true' ||
                dropdown.querySelector('[data-sf-value]').name === 'role';
        });

        const missingDropdown = requiredDropdowns.find(dropdown => {
            return !dropdown.querySelector('[data-sf-value]').value;
        });

        if (!missingDropdown) {
            return true;
        }

        const trigger = missingDropdown.querySelector('.sf-dropdown-trigger');

        trigger.setAttribute('aria-invalid', 'true');
        openDropdown(missingDropdown);
        trigger.focus();

        return false;
    }

    /* =====================================================
       FORM SUBMISSION CONFIRMATION
    ===================================================== */

    form.addEventListener('submit', function (event) {
        closeAllDropdowns();

        /*
         * The browser performs native required/email/minlength
         * validation before this submit event.
         *
         * Custom dropdown validation must pass before the
         * confirmation modal appears.
         */
        if (!validateCustomDropdowns()) {
            event.preventDefault();
            return;
        }

        /*
         * Confirmation has already been accepted.
         * Allow the actual form submission to proceed.
         */
        if (submissionConfirmed) {
            if (isSubmitting) {
                event.preventDefault();
                return;
            }

            isSubmitting = true;

            confirmProceed.disabled = true;
            confirmProceed.innerHTML = '<i class="animate-spin" data-lucide="loader-circle"></i> Processing...';

            return;
        }

        event.preventDefault();

        openModal(confirmModal, confirmCancel);
    });

    confirmCancel.addEventListener('click', function () {
        closeModal(confirmModal);
    });

    confirmProceed.addEventListener('click', function () {
        if (submissionConfirmed || isSubmitting) {
            return;
        }

        /*
         * Close confirmation, mark submission as approved,
         * and invoke the browser's normal submit flow again.
         */
        closeModal(confirmModal, false);

        submissionConfirmed = true;

        if (typeof form.requestSubmit === 'function') {
            form.requestSubmit();
        } else {
            form.submit();
        }
    });

    /* =====================================================
       FEEDBACK MODAL DISMISSAL
    ===================================================== */

    feedbackOkay.addEventListener('click', function () {
        closeModal(feedbackModal);
    });

    confirmModal.addEventListener('click', function (event) {
        if (event.target === confirmModal) {
            closeModal(confirmModal);
        }
    });

    feedbackModal.addEventListener('click', function (event) {
        if (event.target === feedbackModal) {
            closeModal(feedbackModal);
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && activeModal) {
            closeActiveModal();
        }

        /*
         * Keep keyboard focus within the currently active modal.
         */
        if (event.key === 'Tab' && activeModal) {
            const focusable = [...activeModal.querySelectorAll(
                'button:not([disabled]), [href], input:not([disabled]), [tabindex]:not([tabindex="-1"])'
            )].filter(element => element.offsetParent !== null);

            if (!focusable.length) {
                event.preventDefault();
                activeModal.querySelector('.sf-modal-box')?.focus();
                return;
            }

            const first = focusable[0];
            const last = focusable[focusable.length - 1];

            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        }
    });

    /* =====================================================
       INITIAL STATE
    ===================================================== */

    updateFields();

    /* =====================================================
       AUTOMATIC FEEDBACK MODAL FROM LARAVEL
    ===================================================== */

    if (modalHasFeedback) {
        if (modalSuccessMessage) {
            showFeedback({
                type: 'success',
                title: 'Success',
                message: modalSuccessMessage
            });
        } else if (modalErrorMessage) {
            showFeedback({
                type: 'error',
                title: 'Something Went Wrong',
                message: modalErrorMessage,
                errors: modalValidationErrors
            });
        } else if (modalValidationErrors.length) {
            showFeedback({
                type: 'error',
                title: 'Please Check Your Details',
                message: 'The form could not be processed. Please correct the following issues and try again.',
                errors: modalValidationErrors
            });
        }
    }

    if (window.lucide) {
        window.lucide.createIcons();
    }
});
</script>

@endsection