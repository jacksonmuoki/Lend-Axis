
@extends('layouts.app')

@section('title', 'Guarantor Approvals')

@section('content')

<style>
    .ga-page {
        --ga-primary: #1e3a8a;
        --ga-primary-hover: #172f70;
        --ga-radius: 8px;
        color: var(--text, #243653);
        font-size: 12px;
    }

    .ga-page,
    .ga-page * {
        box-sizing: border-box;
    }

    .ga-card {
        background: var(--card, #ffffff);
        border: 1px solid var(--line);
        border-radius: 8px !important;
        box-shadow: none !important;
        overflow: hidden;
    }

    /* PAGE HEADER */

    .ga-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 14px 18px;
        border-bottom: 1px solid var(--line);
    }

    .ga-heading {
        color: var(--text, #172f70);
        font-size: 14px;
        font-weight: 800;
        letter-spacing: -0.02em;
    }

    .ga-subheading {
        margin-top: 3px;
        color: var(--muted);
        font-size: 11px;
    }

    /* TABLE */

    .ga-table-wrap {
        width: 100%;
        overflow-x: auto;
        scrollbar-width: thin;
    }

    .ga-table {
        width: 100%;
        min-width: 1900px;
        table-layout: fixed;
        border-collapse: separate;
        border-spacing: 0;
        text-align: left;
        font-size: 12px;
    }

    .ga-table thead th {
        padding: 10px 14px;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .045em;
        text-transform: uppercase;
        white-space: nowrap;
        background: #e4eaf6;
        color: #1e3a8a;
        border-top: 1px solid #cbd5e8;
        border-bottom: 1px solid #c3cee3;
    }

    .ga-table tbody tr {
        background: #f3f6fc;
        transition: background .15s ease;
    }

    .ga-table tbody tr:nth-child(even) {
        background: #eaf0fa;
    }

    .ga-table tbody tr:hover {
        background: #dce7f8;
    }

    .ga-table tbody td {
        height: 52px;
        padding: 9px 14px;
        vertical-align: middle;
        border-bottom: 1px solid #d6dfed;
        color: #243653;
        font-size: 11px;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .ga-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* UNIFORM TABLE DETAILS */

    .ga-main-value,
    .ga-secondary-value,
    .ga-muted-value,
    .ga-money {
        display: block;
        color: #243653;
        font-size: 11px;
        font-weight: 500;
        line-height: 1.5;
    }

    .ga-main-value {
        color: #1e3a8a;
        font-weight: 700;
    }

    .ga-secondary-value {
        margin-top: 3px;
        color: #526987;
        font-size: 10px;
    }

    .ga-muted-value {
        color: #526987;
    }

    .ga-money {
        color: #172f70;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    /* PENDING BADGE */

    .ga-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        min-height: 22px;
        padding: 4px 8px;
        border: 1px solid transparent;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 800;
        line-height: 1.2;
        white-space: nowrap;
    }

    .ga-badge-amber {
        color: #92400e;
        background: #fffbeb;
        border-color: #fde68a;
    }

    /* DECISION MENU */

    .ga-decision-cell {
        text-align: right;
    }

    .ga-menu {
        display: inline-block;
        text-align: left;
    }

    .ga-menu-trigger {
        display: inline-flex;
        width: 35px;
        height: 35px;
        align-items: center;
        justify-content: center;
        border: 1px solid #d6dfed;
        border-radius: 7px;
        background: #ffffff;
        color: #334b70;
        cursor: pointer;
        list-style: none;
        transition: background .15s ease,
                    border-color .15s ease,
                    color .15s ease;
    }

    .ga-menu-trigger::-webkit-details-marker {
        display: none;
    }

    .ga-menu-trigger:hover,
    .ga-menu[open] .ga-menu-trigger {
        color: #1e3a8a;
        background: #e4eaf6;
        border-color: #c3cee3;
    }

    .ga-menu-trigger svg {
        width: 19px;
        height: 19px;
    }

    /* FLOATING DROPDOWN MENU */

    .ga-menu-content {
        display: none !important;
        position: fixed !important;
        z-index: 2147483000 !important;
        width: 235px;
        max-width: calc(100vw - 24px);
        max-height: calc(100vh - 24px);
        padding: 6px;
        overflow-x: hidden;
        overflow-y: auto;
        overscroll-behavior: contain;
        border: 1px solid #d6dfed;
        border-radius: 8px;
        background: #ffffff;
        color: #243653;
        box-shadow: 0 10px 28px rgba(23, 47, 112, .2);
        isolation: isolate;
    }

    .ga-menu-content.ga-menu-visible {
        display: block !important;
    }

    .ga-menu-action {
        display: flex;
        width: 100%;
        min-height: 38px;
        align-items: center;
        gap: 9px;
        padding: 8px 10px;
        border: none;
        border-radius: 6px;
        background: transparent;
        font-family: inherit;
        font-size: 11px;
        font-weight: 700;
        text-align: left;
        cursor: pointer;
        list-style: none;
        transition: background .15s ease;
    }

    .ga-menu-action::-webkit-details-marker {
        display: none;
    }

    .ga-menu-action svg {
        width: 15px;
        height: 15px;
        flex-shrink: 0;
    }

    .ga-approve-action {
        color: #166534;
    }

    .ga-approve-action:hover {
        background: #f0fdf4;
    }

    .ga-reject-action {
        color: #b91c1c;
    }

    .ga-reject-action:hover {
        background: #fef2f2;
    }

    .ga-menu-divider {
        height: 1px;
        margin: 5px 3px;
        background: #e2e8f0;
    }

    /* REJECTION FORM */

    .ga-rejection-form {
        margin: 5px 2px 3px;
        padding: 10px;
        border: 1px solid #d6dfed;
        border-radius: 8px;
        background: #f8fafc;
    }

    .ga-rejection-form label {
        display: block;
        margin-bottom: 6px;
        color: #243653;
        font-size: 10px;
        font-weight: 800;
    }

    .ga-rejection-form textarea {
        display: block;
        width: 100%;
        min-height: 85px;
        padding: 9px 10px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        outline: none;
        background: #ffffff;
        color: #243653;
        font-family: inherit;
        font-size: 11px;
        resize: vertical;
        box-shadow: none !important;
    }

    .ga-rejection-form textarea:focus {
        border: 1.5px solid var(--ga-primary) !important;
        outline: none !important;
        box-shadow: none !important;
    }

    .ga-confirm-reject {
        display: inline-flex;
        width: 100%;
        min-height: 34px;
        align-items: center;
        justify-content: center;
        gap: 6px;
        margin-top: 8px;
        padding: 7px 10px;
        border: 1px solid #b91c1c;
        border-radius: 7px;
        color: #ffffff;
        background: #b91c1c;
        font-size: 10px;
        font-weight: 800;
        cursor: pointer;
    }

    .ga-confirm-reject:hover {
        background: #991b1b;
        border-color: #991b1b;
    }

    .ga-confirm-reject svg {
        width: 14px;
        height: 14px;
    }

    /* NOTIFICATION MODAL */

    .ga-notification-overlay {
        position: fixed;
        inset: 0;
        z-index: 2147483646;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(15, 23, 42, .55);
        backdrop-filter: blur(3px);
        -webkit-backdrop-filter: blur(3px);
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: opacity .2s ease, visibility .2s ease;
    }

    .ga-notification-overlay.ga-notification-open {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }

    .ga-notification-modal {
        position: relative;
        width: 100%;
        max-width: 420px;
        padding: 27px 25px 23px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #ffffff;
        color: #243653;
        text-align: center;
        box-shadow: 0 24px 70px rgba(15, 23, 42, .22);
        transform: translateY(12px) scale(.98);
        transition: transform .2s ease;
    }

    .ga-notification-open .ga-notification-modal {
        transform: translateY(0) scale(1);
    }

    .ga-notification-close {
        position: absolute;
        top: 11px;
        right: 11px;
        display: inline-flex;
        width: 30px;
        height: 30px;
        align-items: center;
        justify-content: center;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
        background: #ffffff;
        color: #64748b;
        cursor: pointer;
        transition: background .15s ease, color .15s ease;
    }

    .ga-notification-close:hover {
        background: #f1f5f9;
        color: #1e3a8a;
    }

    .ga-notification-close svg {
        width: 16px;
        height: 16px;
    }

    .ga-notification-icon {
        display: flex;
        width: 58px;
        height: 58px;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        border: 1px solid;
        border-radius: 50%;
    }

    .ga-notification-icon svg {
        width: 29px;
        height: 29px;
    }

    .ga-notification-success .ga-notification-icon {
        color: #15803d;
        background: #f0fdf4;
        border-color: #bbf7d0;
    }

    .ga-notification-error .ga-notification-icon {
        color: #b91c1c;
        background: #fef2f2;
        border-color: #fecaca;
    }

    .ga-notification-title {
        margin: 0;
        color: #172f70;
        font-size: 17px;
        font-weight: 800;
        letter-spacing: -.025em;
    }

    .ga-notification-message {
        margin-top: 9px;
        color: #526987;
        font-size: 12px;
        font-weight: 500;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .ga-notification-errors {
        margin-top: 13px;
        padding: 11px 13px;
        border: 1px solid #fecaca;
        border-radius: 8px;
        background: #fef2f2;
        color: #991b1b;
        font-size: 11px;
        line-height: 1.6;
        text-align: left;
    }

    .ga-notification-errors ul {
        margin: 0;
        padding-left: 17px;
        list-style: disc;
    }

    .ga-notification-errors li + li {
        margin-top: 4px;
    }

    .ga-notification-button {
        display: inline-flex;
        width: 100%;
        min-height: 39px;
        align-items: center;
        justify-content: center;
        gap: 7px;
        margin-top: 21px;
        padding: 9px 15px;
        border: 1px solid #1e3a8a;
        border-radius: 8px;
        background: #1e3a8a;
        color: #ffffff;
        font-family: inherit;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease;
    }

    .ga-notification-button:hover {
        background: #172f70;
        border-color: #172f70;
    }

    .ga-notification-button svg {
        width: 15px;
        height: 15px;
    }

    /* EMPTY STATE */

    .ga-empty-state {
        padding: 50px 20px;
        text-align: center;
        background: #f3f6fc;
    }

    .ga-empty-icon {
        display: flex;
        width: 50px;
        height: 50px;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        border: 1px solid #d6dfed;
        border-radius: 8px;
        background: #e4eaf6;
        color: #1e3a8a;
    }

    .ga-empty-title {
        margin-top: 13px;
        color: #1e3a8a;
        font-size: 13px;
        font-weight: 800;
    }

    .ga-empty-description {
        margin-top: 5px;
        color: #526987;
        font-size: 11px;
    }

    /* PAGINATION */

    .ga-pagination {
        padding: 13px 18px;
        border-top: 1px solid var(--line);
    }

    .ga-page nav[role="navigation"] a,
    .ga-page nav[role="navigation"] span {
        border-radius: 8px !important;
    }

    /* FOCUS */

    .ga-page button:focus-visible,
    .ga-page summary:focus-visible,
    .ga-menu-content button:focus-visible,
    .ga-menu-content summary:focus-visible,
    .ga-menu-content textarea:focus-visible,
    .ga-notification-modal button:focus-visible {
        outline: 2px solid var(--ga-primary);
        outline-offset: 2px;
        box-shadow: none !important;
    }

    /* DARK MODE */

    .dark .ga-card {
        background: var(--card, #18181b);
    }

    .dark .ga-heading,
    .dark .ga-main-value,
    .dark .ga-money {
        color: #bfdbfe;
    }

    .dark .ga-table thead th {
        background: #172b50;
        color: #dbeafe;
        border-color: #30496f;
    }

    .dark .ga-table tbody tr {
        background: #1b2940;
    }

    .dark .ga-table tbody tr:nth-child(even) {
        background: #202f49;
    }

    .dark .ga-table tbody tr:hover {
        background: #2a4063;
    }

    .dark .ga-table tbody td {
        color: #dbe5f4;
        border-color: #354761;
    }

    .dark .ga-secondary-value,
    .dark .ga-muted-value {
        color: #a9bad2;
    }

    .dark .ga-badge-amber {
        color: #fde68a;
        background: #422006;
        border-color: #854d0e;
    }

    .dark .ga-menu-trigger {
        color: #dbe5f4;
        background: #1b2940;
        border-color: #475569;
    }

    .dark .ga-menu-trigger:hover,
    .dark .ga-menu[open] .ga-menu-trigger {
        color: #bfdbfe;
        background: #172b50;
        border-color: #30496f;
    }

    .dark .ga-menu-content {
        color: #dbe5f4;
        background: #17243b;
        border-color: #354761;
        box-shadow: 0 10px 28px rgba(0, 0, 0, .4);
    }

    .dark .ga-approve-action {
        color: #bbf7d0;
    }

    .dark .ga-approve-action:hover {
        background: #052e16;
    }

    .dark .ga-reject-action {
        color: #fecaca;
    }

    .dark .ga-reject-action:hover {
        background: #450a0a;
    }

    .dark .ga-menu-divider {
        background: #354761;
    }

    .dark .ga-rejection-form {
        background: #17243b;
        border-color: #354761;
    }

    .dark .ga-rejection-form label {
        color: #dbe5f4;
    }

    .dark .ga-rejection-form textarea {
        background: #1b2940;
        border-color: #475569;
        color: #e2e8f0;
    }

    .dark .ga-empty-state {
        background: #1b2940;
    }

    .dark .ga-empty-icon {
        background: #172b50;
        border-color: #30496f;
        color: #bfdbfe;
    }

    .dark .ga-empty-title {
        color: #bfdbfe;
    }

    .dark .ga-empty-description {
        color: #a9bad2;
    }

    /* DARK MODE NOTIFICATION */

    .dark .ga-notification-modal {
        background: #17243b;
        color: #dbe5f4;
        border-color: #354761;
        box-shadow: 0 24px 70px rgba(0, 0, 0, .5);
    }

    .dark .ga-notification-close {
        background: #1b2940;
        color: #a9bad2;
        border-color: #354761;
    }

    .dark .ga-notification-close:hover {
        background: #263852;
        color: #dbeafe;
    }

    .dark .ga-notification-success .ga-notification-icon {
        color: #bbf7d0;
        background: #052e16;
        border-color: #166534;
    }

    .dark .ga-notification-error .ga-notification-icon {
        color: #fecaca;
        background: #450a0a;
        border-color: #991b1b;
    }

    .dark .ga-notification-title {
        color: #dbeafe;
    }

    .dark .ga-notification-message {
        color: #a9bad2;
    }

    .dark .ga-notification-errors {
        color: #fecaca;
        background: #450a0a;
        border-color: #991b1b;
    }

    /* RESPONSIVE */

    @media (max-width: 640px) {
        .ga-card-header {
            padding: 13px;
        }

        .ga-pagination {
            padding: 12px 13px;
        }

        .ga-notification-overlay {
            padding: 15px;
        }

        .ga-notification-modal {
            padding: 25px 19px 20px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .ga-notification-overlay,
        .ga-notification-modal {
            transition: none;
        }
    }
</style>

<div class="ga-page space-y-5">

    {{-- PENDING APPROVALS --}}
    <div class="ga-card">

        <div class="ga-card-header">
            <div>
                <h2 class="ga-heading">Pending guarantor applications</h2>
            </div>

            <span class="ga-badge ga-badge-amber">
                <i data-lucide="clock-3" class="h-3 w-3"></i>
                Pending review
            </span>
        </div>

        {{-- TABLE --}}
        <div class="ga-table-wrap">

            <table class="ga-table">

                <thead>
                    <tr>
                        <th>Guarantor name</th>
                        <th>National ID</th>
                        <th>Relationship</th>
                        <th>Customer name</th>
                        <th>Customer number</th>
                        <th>Branch</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Proposed amount</th>
                        <th>Monthly income</th>
                        <th>Submitted by</th>
                        <th>Loan officer</th>
                        <th>Submission date</th>
                        <th>Submission time</th>
                        <th class="text-right">Decision</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($guarantors as $guarantor)

                        <tr>

                            <td>
                                <div class="ga-main-value">
                                    {{ $guarantor->full_name }}
                                </div>
                            </td>

                            <td>
                                <span class="ga-muted-value">
                                    {{ $guarantor->national_id ?: 'Not provided' }}
                                </span>
                            </td>

                            <td>
                                <span class="ga-muted-value">
                                    {{ $guarantor->relationship ?: 'Not specified' }}
                                </span>
                            </td>

                            <td>
                                <div class="ga-main-value">
                                    {{ $guarantor->customer?->first_name }}
                                    {{ $guarantor->customer?->middle_name }}
                                    {{ $guarantor->customer?->last_name }}
                                </div>
                            </td>

                            <td>
                                <span class="ga-muted-value">
                                    {{ $guarantor->customer?->customer_number ?? '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="ga-muted-value">
                                    {{ $guarantor->customer?->branch?->name ?? '—' }}
                                </span>
                            </td>

                            <td>
                                <div class="ga-main-value">
                                    {{ $guarantor->phone ?: '—' }}
                                </div>

                                @if($guarantor->alternative_phone)
                                    <div class="ga-secondary-value">
                                        Alt: {{ $guarantor->alternative_phone }}
                                    </div>
                                @endif
                            </td>

                            <td>
                                <span class="ga-muted-value">
                                    {{ $guarantor->email ?: 'No email' }}
                                </span>
                            </td>

                            <td>
                                <div class="ga-money">
                                    KES {{ number_format((float) $guarantor->guarantee_amount, 2) }}
                                </div>
                            </td>

                            <td>
                                <div class="ga-money">
                                    KES {{ number_format((float) $guarantor->monthly_income, 2) }}
                                </div>
                            </td>

                            <td>
                                <div class="ga-main-value">
                                    {{ $guarantor->createdBy?->name ?? 'Unknown' }}
                                </div>
                            </td>

                            <td>
                                <div class="ga-muted-value">
                                    {{ $guarantor->customer?->loanOfficer?->name ?? '—' }}
                                </div>
                            </td>

                            <td>
                                <div class="ga-muted-value">
                                    {{ $guarantor->created_at?->format('d M Y') ?? '—' }}
                                </div>
                            </td>

                            <td>
                                <span class="ga-muted-value">
                                    {{ $guarantor->created_at?->format('h:i A') ?? '—' }}
                                </span>
                            </td>

                            {{-- DECISION --}}
                            <td class="ga-decision-cell">

                                <details class="ga-menu">

                                    <summary
                                        class="ga-menu-trigger"
                                        aria-label="Open decision menu"
                                        title="Decision options">

                                        <i data-lucide="ellipsis-vertical"></i>

                                    </summary>

                                    <div class="ga-menu-content">

                                        {{-- APPROVE --}}
                                        <form
                                            action="{{ route('guarantor-approvals.approve', $guarantor) }}"
                                            method="POST"
                                            onsubmit="return confirm('Approve this guarantor registration?')">

                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="ga-menu-action ga-approve-action">

                                                <i data-lucide="check-circle"></i>
                                                <span>Approve guarantor</span>

                                            </button>
                                        </form>

                                        <div class="ga-menu-divider"></div>

                                        {{-- REJECT --}}
                                        <details class="ga-reject-details">

                                            <summary class="ga-menu-action ga-reject-action">
                                                <i data-lucide="x-circle"></i>
                                                <span>Reject guarantor</span>
                                            </summary>

                                            <form
                                                action="{{ route('guarantor-approvals.reject', $guarantor) }}"
                                                method="POST"
                                                class="ga-rejection-form">

                                                @csrf
                                                @method('PATCH')

                                                <label>Reason for rejection</label>

                                                <textarea
                                                    name="rejection_reason"
                                                    rows="3"
                                                    required
                                                    minlength="5"
                                                    maxlength="2000"
                                                    placeholder="Explain why this guarantor is being rejected..."></textarea>

                                                <button
                                                    type="submit"
                                                    onclick="return confirm('Reject this guarantor registration?')"
                                                    class="ga-confirm-reject">

                                                    <i data-lucide="x-circle"></i>
                                                    Confirm rejection

                                                </button>

                                            </form>

                                        </details>

                                    </div>

                                </details>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="15">
                                <div class="ga-empty-state">

                                    <div class="ga-empty-icon">
                                        <i data-lucide="clipboard-check" class="h-6 w-6"></i>
                                    </div>

                                    <h3 class="ga-empty-title">
                                        No pending approvals
                                    </h3>

                                    <p class="ga-empty-description">
                                        New guarantor registrations awaiting your review will appear here.
                                    </p>

                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if($guarantors->hasPages())
            <div class="ga-pagination">
                {{ $guarantors->links() }}
            </div>
        @endif

    </div>

</div>

{{-- SUCCESS / ERROR NOTIFICATION MODAL --}}

@php
    $gaSuccessMessage = session('success') ?: session('status');

    $gaErrorMessage = session('error') ?: session('danger');

    $gaValidationErrors = $errors->all();

    $gaHasSuccess = filled($gaSuccessMessage);

    $gaHasErrors = filled($gaErrorMessage) || count($gaValidationErrors) > 0;

    $gaNotificationType = $gaHasErrors ? 'error' : 'success';

    $gaNotificationTitle = $gaHasErrors
        ? 'Something went wrong'
        : 'Action completed successfully';

    $gaNotificationMessage = $gaHasErrors
        ? ($gaErrorMessage ?: 'Please review the errors below and try again.')
        : $gaSuccessMessage;

    $gaShowNotification = $gaHasSuccess || $gaHasErrors;
@endphp

<div
    id="gaNotificationOverlay"
    class="ga-notification-overlay {{ $gaShowNotification ? 'ga-notification-open' : '' }}"
    role="presentation"
    aria-hidden="{{ $gaShowNotification ? 'false' : 'true' }}">

    <div
        class="ga-notification-modal ga-notification-{{ $gaNotificationType }}"
        role="alertdialog"
        aria-modal="true"
        aria-labelledby="gaNotificationTitle"
        aria-describedby="gaNotificationMessage">

        <button
            type="button"
            class="ga-notification-close"
            id="gaNotificationClose"
            aria-label="Close notification">

            <i data-lucide="x"></i>

        </button>

        <div class="ga-notification-icon">

            @if($gaNotificationType === 'success')
                <i data-lucide="check-check"></i>
            @else
                <i data-lucide="alert-circle"></i>
            @endif

        </div>

        <h3
            id="gaNotificationTitle"
            class="ga-notification-title">

            {{ $gaNotificationTitle }}

        </h3>

        <div
            id="gaNotificationMessage"
            class="ga-notification-message">

            {{ $gaNotificationMessage }}

        </div>

        @if(count($gaValidationErrors))
            <div class="ga-notification-errors">
                <ul>
                    @foreach($gaValidationErrors as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <button
            type="button"
            class="ga-notification-button"
            id="gaNotificationOkay">

            <i data-lucide="check"></i>
            <span>Okay, got it</span>

        </button>

    </div>

</div>

{{-- DECISION MENU AND NOTIFICATION SCRIPTS --}}

<script>
(function () {
    function initialiseGuarantorMenus() {

        const menus = document.querySelectorAll('.ga-menu');

        if (!menus.length) {
            return;
        }

        let activeMenu = null;

        function getPanel(menu) {
            return menu._gaPanel || menu.querySelector('.ga-menu-content');
        }

        function positionPanel(menu) {
            const panel = getPanel(menu);
            const trigger = menu.querySelector('.ga-menu-trigger');

            if (!panel || !trigger || !menu.open) {
                return;
            }

            const rect = trigger.getBoundingClientRect();
            const gap = 6;
            const margin = 12;

            panel.style.visibility = 'hidden';
            panel.classList.add('ga-menu-visible');

            const panelWidth = panel.offsetWidth || 235;
            const panelHeight = panel.offsetHeight || 180;

            const viewportWidth = document.documentElement.clientWidth;
            const viewportHeight = window.innerHeight;

            let left = rect.right - panelWidth;
            let top = rect.bottom + gap;

            left = Math.max(
                margin,
                Math.min(left, viewportWidth - panelWidth - margin)
            );

            if (top + panelHeight > viewportHeight - margin) {
                top = rect.top - panelHeight - gap;
            }

            top = Math.max(
                margin,
                Math.min(top, viewportHeight - panelHeight - margin)
            );

            panel.style.left = left + 'px';
            panel.style.top = top + 'px';
            panel.style.visibility = 'visible';
        }

        function closeMenu(menu) {
            if (!menu) {
                return;
            }

            const panel = getPanel(menu);

            if (panel) {
                panel.classList.remove('ga-menu-visible');
                panel.style.visibility = '';
                panel.style.left = '';
                panel.style.top = '';

                if (menu._gaPlaceholder && menu._gaPlaceholder.parentNode) {
                    menu._gaPlaceholder.parentNode.insertBefore(
                        panel,
                        menu._gaPlaceholder
                    );
                }
            }

            menu.open = false;

            if (activeMenu === menu) {
                activeMenu = null;
            }
        }

        function openMenu(menu) {
            const trigger = menu.querySelector('.ga-menu-trigger');
            const panel = menu.querySelector('.ga-menu-content');

            if (!trigger || !panel) {
                return;
            }

            if (activeMenu && activeMenu !== menu) {
                closeMenu(activeMenu);
            }

            if (!menu._gaPlaceholder) {
                menu._gaPlaceholder = document.createComment(
                    'guarantor-decision-menu'
                );

                panel.parentNode.insertBefore(
                    menu._gaPlaceholder,
                    panel
                );
            }

            menu._gaPanel = panel;

            document.body.appendChild(panel);

            activeMenu = menu;

            requestAnimationFrame(function () {
                positionPanel(menu);
            });
        }

        menus.forEach(function (menu) {

            if (menu.dataset.gaInitialised === 'true') {
                return;
            }

            menu.dataset.gaInitialised = 'true';

            const trigger = menu.querySelector('.ga-menu-trigger');

            if (!trigger) {
                return;
            }

            menu.addEventListener('toggle', function () {

                if (menu.open) {
                    openMenu(menu);
                } else {
                    closeMenu(menu);
                }

            });

            const panel = menu.querySelector('.ga-menu-content');

            if (panel) {

                panel.addEventListener('click', function (event) {

                    const rejectSummary = event.target.closest(
                        '.ga-reject-details > summary'
                    );

                    if (rejectSummary) {
                        requestAnimationFrame(function () {
                            positionPanel(menu);
                        });

                        setTimeout(function () {
                            positionPanel(menu);
                        }, 50);
                    }

                });

                panel.addEventListener('input', function () {
                    positionPanel(menu);
                });

            }

        });

        document.addEventListener('click', function (event) {

            if (!activeMenu) {
                return;
            }

            const panel = getPanel(activeMenu);

            const clickedTrigger = activeMenu.contains(event.target);
            const clickedPanel = panel && panel.contains(event.target);

            if (!clickedTrigger && !clickedPanel) {
                closeMenu(activeMenu);
            }

        });

        document.addEventListener('keydown', function (event) {

            if (event.key === 'Escape' && activeMenu) {
                closeMenu(activeMenu);
            }

        });

        document.addEventListener('scroll', function () {

            if (activeMenu) {
                closeMenu(activeMenu);
            }

        }, true);

        window.addEventListener('resize', function () {

            if (activeMenu) {
                closeMenu(activeMenu);
            }

        });

    }

    function initialiseGuarantorNotification() {

        const overlay = document.getElementById('gaNotificationOverlay');

        if (!overlay) {
            return;
        }

        const closeButton = document.getElementById('gaNotificationClose');
        const okayButton = document.getElementById('gaNotificationOkay');

        let previousFocus = null;

        function openNotification() {
            previousFocus = document.activeElement;

            overlay.classList.add('ga-notification-open');
            overlay.setAttribute('aria-hidden', 'false');

            document.body.style.overflow = 'hidden';

            if (okayButton) {
                okayButton.focus();
            }
        }

        function closeNotification() {
            overlay.classList.remove('ga-notification-open');
            overlay.setAttribute('aria-hidden', 'true');

            document.body.style.overflow = '';

            if (previousFocus && typeof previousFocus.focus === 'function') {
                previousFocus.focus();
            }
        }

        if (closeButton) {
            closeButton.addEventListener('click', closeNotification);
        }

        if (okayButton) {
            okayButton.addEventListener('click', closeNotification);
        }

        overlay.addEventListener('click', function (event) {
            if (event.target === overlay) {
                closeNotification();
            }
        });

        document.addEventListener('keydown', function (event) {

            if (
                event.key === 'Escape' &&
                overlay.classList.contains('ga-notification-open')
            ) {
                closeNotification();
            }

        });

        @if($gaShowNotification)
            openNotification();
        @endif

    }

    function initialiseAll() {
        initialiseGuarantorMenus();
        initialiseGuarantorNotification();

        if (window.lucide && typeof window.lucide.createIcons === 'function') {
            window.lucide.createIcons();
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initialiseAll);
    } else {
        initialiseAll();
    }
})();
</script>

@endsection
