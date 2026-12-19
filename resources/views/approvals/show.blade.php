
@extends('layouts.app')

@section('title', 'Loan Application Review')

@section('content')

@php
    $user = auth()->user();
    $customer = $application->customer;

    $customerName = collect([
        $customer?->first_name,
        $customer?->middle_name,
        $customer?->last_name,
    ])->filter(fn ($name) => filled($name))->implode(' ');

    $applicationStatus = (string) $application->status;

    $pendingStages = [
        'submitted',
        'pending_branch_approval',
        'pending_regional_approval',
        'pending_super_admin_approval',
    ];

    $isPending = in_array($applicationStatus, $pendingStages, true);

    $pendingStage = match ($applicationStatus) {
        'submitted', 'pending_branch_approval' => 'branch',
        'pending_regional_approval' => 'regional',
        'pending_super_admin_approval' => 'super_admin',
        default => null,
    };

    $isSuperAdmin = $user?->hasRole('super_admin') ?? false;

    $isBranchManager = $user
        ? $user->hasAnyRole(['branch_manager', 'Branch Manager'])
        : false;

    $isRegionalManager = $user
        ? $user->hasAnyRole(['regional_manager', 'Regional Manager'])
        : false;

    $branchManagerCanDecide = $isBranchManager && $pendingStage === 'branch';
    $regionalManagerCanDecide = $isRegionalManager && $pendingStage === 'regional';

    $canApprove = $isPending && (
        $isSuperAdmin
        || $branchManagerCanDecide
        || $regionalManagerCanDecide
        || ($user?->can('approve loan applications') ?? false)
    );

    $canReject = $isPending && (
        $isSuperAdmin
        || $branchManagerCanDecide
        || $regionalManagerCanDecide
        || ($user?->can('reject loan applications') ?? false)
    );

    $canReturn = $isPending && (
        $isSuperAdmin
        || $branchManagerCanDecide
        || $regionalManagerCanDecide
        || ($user?->can('return loan applications') ?? false)
    );

    $hasDecisionPermission = $canApprove || $canReject || $canReturn;

    $processingFeeStatus = (string) ($application->processing_fee_status ?? 'unpaid');
    $currencyCode = $currency ?? 'KES';

    $statusClass = match ($applicationStatus) {
        'approved' => 'lr-status-approved',
        'rejected', 'returned' => 'lr-status-rejected',
        'disbursed' => 'lr-status-disbursed',
        default => $isPending ? 'lr-status-pending' : 'lr-status-neutral',
    };

    $approvals = $application->approvals ?? collect();
    $approvalLogs = $application->approvalLogs ?? collect();
    $guarantors = $application->guarantors ?? collect();

    $summaryTerm = $application->approved_term ?? $application->repayment_term;
    $summaryFrequency = ucfirst($application->repayment_frequency ?? '');

    /*
    |--------------------------------------------------------------------------
    | Notification modal data
    |--------------------------------------------------------------------------
    | Prepare all values here. Keep complex PHP expressions outside JavaScript
    | and pass only simple variables to Blade's JSON encoder.
    */

    $reviewModalMessages = [];

    foreach ([
        session('success'),
        session('status'),
        session('error'),
        session('danger'),
        session('info'),
    ] as $flashMessage) {
        if (filled($flashMessage)) {
            $reviewModalMessages[] = $flashMessage;
        }
    }

    foreach ($errors->all() as $validationError) {
        if (filled($validationError)) {
            $reviewModalMessages[] = $validationError;
        }
    }

    $reviewModalMessages = collect($reviewModalMessages)
        ->unique()
        ->values()
        ->all();

    $reviewHasSuccess = filled(session('success')) || filled(session('status'));
    $reviewHasError = filled(session('error')) || filled(session('danger')) || $errors->any();

    if ($reviewHasError) {
        $reviewModalType = 'error';
        $reviewModalTitle = 'Unable to complete operation';
        $reviewModalDescription = 'Please review the error or validation messages below and try again.';
    } elseif ($reviewHasSuccess) {
        $reviewModalType = 'success';
        $reviewModalTitle = 'Operation successful';
        $reviewModalDescription = 'Your loan application action has been processed successfully.';
    } else {
        $reviewModalType = 'info';
        $reviewModalTitle = 'Application notification';
        $reviewModalDescription = 'Please review the notification below.';
    }

    $reviewModalShouldShow = count($reviewModalMessages) > 0;
@endphp

<style>
    .loan-review {
        --lr-primary: #1e3a8a;
        --lr-primary-hover: #172f70;
        --lr-text: #1e293b;
        --lr-muted: #64748b;
        --lr-border: #dbe3ef;
        --lr-field-border: #e2e8f0;
        --lr-surface: #ffffff;
        --lr-soft: #f8fafc;
        --lr-icon-bg: #eff4ff;
        --lr-table-head: #e4eaf6;
        width: 100%;
        color: var(--lr-text);
    }

    .dark .loan-review {
        --lr-text: #e2e8f0;
        --lr-muted: #94a3b8;
        --lr-border: #334155;
        --lr-field-border: #354761;
        --lr-surface: #111c31;
        --lr-soft: #17243a;
        --lr-icon-bg: #1e3152;
        --lr-table-head: #172b50;
    }

    .loan-review .lr-card {
        background: var(--lr-surface);
        border: 1px solid var(--lr-border);
        border-radius: 8px;
        box-shadow: none;
    }

    .loan-review .lr-section { padding: 19px; }

    .loan-review .lr-heading {
        color: var(--lr-text);
        font-size: 22px;
        font-weight: 800;
        line-height: 1.3;
        letter-spacing: -.025em;
    }

    .loan-review .lr-section-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 17px;
        padding-bottom: 13px;
        border-bottom: 1px solid var(--lr-border);
    }

    .loan-review .lr-section-icon,
    .loan-review .lr-summary-avatar,
    .loan-review .lr-timeline-icon {
        display: flex;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--lr-border);
        border-radius: 7px;
        background: var(--lr-icon-bg);
        color: var(--lr-primary);
    }

    .loan-review .lr-section-icon,
    .loan-review .lr-timeline-icon {
        width: 31px;
        height: 31px;
    }

    .loan-review .lr-summary-avatar {
        width: 42px;
        height: 42px;
        font-size: 17px;
    }

    .dark .loan-review .lr-section-icon,
    .dark .loan-review .lr-summary-avatar,
    .dark .loan-review .lr-timeline-icon {
        color: #bfdbfe;
        border-color: #354b70;
    }

    .loan-review .lr-section-title {
        color: var(--lr-text);
        font-size: 13px;
        font-weight: 800;
        line-height: 1.4;
    }

    .loan-review .lr-muted { color: var(--lr-muted); }

    .loan-review .lr-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: var(--lr-muted);
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
    }

    .loan-review .lr-back:hover { color: var(--lr-primary); }
    .dark .loan-review .lr-back:hover { color: #93c5fd; }

    .loan-review .lr-summary-card { width: 100%; overflow: hidden; }

    .loan-review .lr-summary-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 17px;
    }

    .loan-review .lr-summary-identity {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .loan-review .lr-summary-name {
        color: var(--lr-text);
        font-size: 15px;
        font-weight: 850;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    .loan-review .lr-summary-number {
        color: var(--lr-muted);
        font-size: 11px;
        font-weight: 650;
        margin-top: 3px;
        overflow-wrap: anywhere;
    }

    .loan-review .lr-summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 10px;
    }

    .loan-review .lr-summary-item,
    .loan-review .lr-info-item {
        min-width: 0;
        padding: 12px;
        border: 1px solid var(--lr-field-border);
        border-radius: 7px;
        background: var(--lr-soft);
    }

    .loan-review .lr-summary-label,
    .loan-review .lr-field-label {
        color: var(--lr-muted);
        font-size: 10px;
        font-weight: 850;
        letter-spacing: .055em;
        line-height: 1.5;
        text-transform: uppercase;
    }

    .loan-review .lr-summary-value {
        margin-top: 6px;
        color: var(--lr-text);
        font-size: 13px;
        font-weight: 800;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .loan-review .lr-summary-value.lr-summary-amount {
        color: var(--lr-primary);
        font-size: 15px;
    }

    .dark .loan-review .lr-summary-value.lr-summary-amount,
    .dark .loan-review .lr-highlight-value {
        color: #93c5fd;
    }

    .loan-review .lr-summary-bottom {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px 18px;
        margin-top: 14px;
        padding-top: 13px;
        border-top: 1px solid var(--lr-border);
    }

    .loan-review .lr-summary-meta {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: var(--lr-muted);
        font-size: 10px;
        font-weight: 700;
    }

    .loan-review .lr-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .loan-review .lr-info-item { padding: 11px 12px; }

    .loan-review .lr-field-value {
        margin-top: 5px;
        color: var(--lr-text);
        font-size: 12px;
        font-weight: 750;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .loan-review .lr-highlight-value { color: var(--lr-primary); }

    .loan-review .lr-status {
        display: inline-flex;
        width: fit-content;
        align-items: center;
        gap: 5px;
        padding: 5px 8px;
        border: 1px solid transparent;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 800;
        line-height: 1.4;
        white-space: nowrap;
    }

    .loan-review .lr-status-approved {
        color: #166534; background: #f0fdf4; border-color: #bbf7d0;
    }

    .loan-review .lr-status-rejected {
        color: #b91c1c; background: #fef2f2; border-color: #fecaca;
    }

    .loan-review .lr-status-pending {
        color: #92400e; background: #fffbeb; border-color: #fde68a;
    }

    .loan-review .lr-status-disbursed {
        color: #1e40af; background: #eff6ff; border-color: #bfdbfe;
    }

    .loan-review .lr-status-neutral {
        color: #475569; background: #f1f5f9; border-color: #cbd5e1;
    }

    .dark .loan-review .lr-status-approved {
        background: #052e16; color: #86efac; border-color: #166534;
    }

    .dark .loan-review .lr-status-rejected {
        background: #450a0a; color: #fca5a5; border-color: #991b1b;
    }

    .dark .loan-review .lr-status-pending {
        background: #451a03; color: #fcd34d; border-color: #92400e;
    }

    .dark .loan-review .lr-status-disbursed {
        background: #172554; color: #bfdbfe; border-color: #1e40af;
    }

    .dark .loan-review .lr-status-neutral {
        background: #1e293b; color: #cbd5e1; border-color: #475569;
    }

    .loan-review .lr-subpanel {
        padding: 12px;
        border: 1px solid var(--lr-field-border);
        border-radius: 8px;
        background: var(--lr-soft);
    }

    .loan-review .lr-input,
    .loan-review .lr-textarea {
        display: block;
        width: 100%;
        border: 1px solid var(--lr-field-border);
        border-radius: 7px;
        background: var(--lr-surface);
        color: var(--lr-text);
        font-size: 12px;
        outline: none;
        box-shadow: none;
        transition: border-color .15s ease;
    }

    .loan-review .lr-input { min-height: 39px; padding: 8px 11px; }
    .loan-review .lr-textarea { min-height: 85px; padding: 10px 11px; resize: vertical; }

    .loan-review .lr-input:hover,
    .loan-review .lr-textarea:hover { border-color: #94a3b8; }

    .loan-review .lr-input:focus,
    .loan-review .lr-textarea:focus {
        border-color: var(--lr-primary);
        outline: none;
        box-shadow: none;
    }

    .dark .loan-review .lr-input:focus,
    .dark .loan-review .lr-textarea:focus { border-color: #60a5fa; }

    .loan-review .lr-input::placeholder,
    .loan-review .lr-textarea::placeholder { color: #94a3b8; }

    .loan-review .lr-primary-btn {
        display: inline-flex;
        width: 100%;
        min-height: 39px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 9px 13px;
        border: 1px solid var(--lr-primary);
        border-radius: 7px;
        background: var(--lr-primary);
        color: #fff;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease;
    }

    .loan-review .lr-primary-btn:hover {
        background: var(--lr-primary-hover);
        border-color: var(--lr-primary-hover);
    }

    .loan-review .lr-approve-btn {
        background: #15803d; border-color: #15803d; color: #fff;
    }

    .loan-review .lr-approve-btn:hover {
        background: #166534; border-color: #166534;
    }

    .loan-review .lr-reject-btn {
        background: #fef2f2; color: #b91c1c; border-color: #fecaca;
    }

    .loan-review .lr-reject-btn:hover {
        background: #fee2e2; border-color: #fca5a5;
    }

    .dark .loan-review .lr-reject-btn {
        background: #450a0a; color: #fca5a5; border-color: #991b1b;
    }

    .dark .loan-review .lr-reject-btn:hover {
        background: #7f1d1d; border-color: #b91c1c;
    }

    .loan-review .lr-return-btn {
        background: #fffbeb; color: #92400e; border-color: #fde68a;
    }

    .loan-review .lr-return-btn:hover {
        background: #fef3c7; border-color: #fcd34d;
    }

    .dark .loan-review .lr-return-btn {
        background: #451a03; color: #fcd34d; border-color: #92400e;
    }

    .dark .loan-review .lr-return-btn:hover {
        background: #78350f; border-color: #b45309;
    }

    .loan-review .lr-alert {
        padding: 12px 14px;
        border: 1px solid;
        border-radius: 8px;
        font-size: 12px;
        line-height: 1.6;
    }

    .loan-review .lr-alert-success {
        color: #166534; background: #f0fdf4; border-color: #bbf7d0;
    }

    .loan-review .lr-alert-error {
        color: #b91c1c; background: #fef2f2; border-color: #fecaca;
    }

    .loan-review .lr-alert-info {
        color: #1e40af; background: #eff6ff; border-color: #bfdbfe;
    }

    .dark .loan-review .lr-alert-success {
        color: #86efac; background: #052e16; border-color: #166534;
    }

    .dark .loan-review .lr-alert-error {
        color: #fca5a5; background: #450a0a; border-color: #991b1b;
    }

    .dark .loan-review .lr-alert-info {
        color: #bfdbfe; background: #172554; border-color: #1e40af;
    }

    .loan-review .lr-timeline-item {
        display: flex;
        gap: 11px;
        padding-bottom: 16px;
    }

    .loan-review .lr-timeline-item:last-child { padding-bottom: 0; }
    .loan-review .lr-divider { border-color: var(--lr-border); }
    .loan-review .lr-audit-panel { border-top: 1px solid var(--lr-border); }

    .loan-review .lr-decision-panel { width: 100%; }

    .loan-review .lr-form-divider {
        border-top: 1px solid var(--lr-border);
        padding-top: 16px;
    }

    .loan-review .lr-decision-actions {
        display: flex;
        flex-direction: column;
        gap: 15px;
        margin-top: 18px;
    }

    .loan-review .lr-decision-label {
        display: block;
        margin-bottom: 7px;
        color: var(--lr-text);
        font-size: 11px;
        font-weight: 800;
    }

    @media (min-width: 1280px) {
        .loan-review .lr-decision-panel { position: sticky; top: 20px; }
    }

    @media (max-width: 1024px) {
        .loan-review .lr-summary-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 640px) {
        .loan-review .lr-heading { font-size: 20px; }
        .loan-review .lr-section { padding: 15px; }
        .loan-review .lr-section-heading { margin-bottom: 15px; }
        .loan-review .lr-info-grid { grid-template-columns: minmax(0, 1fr); gap: 10px; }
        .loan-review .lr-summary-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px; }
        .loan-review .lr-summary-item { padding: 10px; }
        .loan-review .lr-summary-value { font-size: 12px; }
        .loan-review .lr-summary-value.lr-summary-amount { font-size: 13px; }
        .loan-review .lr-summary-bottom { gap: 9px 13px; }
    }

    /* Notification modal */

    .lr-message-modal {
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 18px;
        background: rgba(15, 23, 42, .58);
        backdrop-filter: blur(2px);
    }

    .lr-message-modal[hidden] { display: none !important; }

    .lr-message-modal-dialog {
        position: relative;
        width: 100%;
        max-width: 460px;
        max-height: min(85vh, 650px);
        overflow-y: auto;
        padding: 24px;
        border: 1px solid #dbe3ef;
        border-radius: 10px;
        background: #fff;
        color: #1e293b;
        box-shadow: none;
        animation: lr-modal-enter .18s ease-out;
    }

    .dark .lr-message-modal-dialog {
        border-color: #334155;
        background: #111c31;
        color: #e2e8f0;
    }

    .lr-message-modal-header {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding-right: 25px;
    }

    .lr-message-modal-icon {
        display: flex;
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border: 1px solid;
        border-radius: 8px;
    }

    .lr-message-modal-icon-success {
        color: #166534; background: #f0fdf4; border-color: #bbf7d0;
    }

    .lr-message-modal-icon-error {
        color: #b91c1c; background: #fef2f2; border-color: #fecaca;
    }

    .lr-message-modal-icon-info {
        color: #1e40af; background: #eff6ff; border-color: #bfdbfe;
    }

    .dark .lr-message-modal-icon-success {
        color: #86efac; background: #052e16; border-color: #166534;
    }

    .dark .lr-message-modal-icon-error {
        color: #fca5a5; background: #450a0a; border-color: #991b1b;
    }

    .dark .lr-message-modal-icon-info {
        color: #bfdbfe; background: #172554; border-color: #1e40af;
    }

    .lr-message-modal-title {
        margin-top: 2px;
        font-size: 16px;
        font-weight: 850;
        line-height: 1.4;
    }

    .lr-message-modal-description {
        margin-top: 5px;
        color: #64748b;
        font-size: 11px;
        line-height: 1.6;
    }

    .dark .lr-message-modal-description { color: #94a3b8; }

    .lr-message-modal-close-icon {
        position: absolute;
        top: 14px;
        right: 14px;
        display: flex;
        width: 30px;
        height: 30px;
        align-items: center;
        justify-content: center;
        border: 1px solid transparent;
        border-radius: 6px;
        background: transparent;
        color: #64748b;
        cursor: pointer;
    }

    .lr-message-modal-close-icon:hover {
        border-color: #dbe3ef;
        background: #f1f5f9;
        color: #1e293b;
    }

    .dark .lr-message-modal-close-icon { color: #94a3b8; }

    .dark .lr-message-modal-close-icon:hover {
        border-color: #334155;
        background: #17243a;
        color: #e2e8f0;
    }

    .lr-message-modal-messages {
        display: flex;
        flex-direction: column;
        gap: 9px;
        margin-top: 20px;
    }

    .lr-message-modal-message {
        padding: 11px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
        background: #f8fafc;
        color: #334155;
        font-size: 12px;
        line-height: 1.65;
        overflow-wrap: anywhere;
        white-space: pre-wrap;
    }

    .dark .lr-message-modal-message {
        border-color: #354761;
        background: #17243a;
        color: #cbd5e1;
    }

    .lr-message-modal-footer {
        display: flex;
        justify-content: flex-end;
        margin-top: 22px;
    }

    .lr-message-modal-button {
        display: inline-flex;
        min-width: 100px;
        min-height: 38px;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 15px;
        border: 1px solid #1e3a8a;
        border-radius: 7px;
        background: #1e3a8a;
        color: #fff;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
    }

    .lr-message-modal-button:hover {
        border-color: #172f70;
        background: #172f70;
    }

    @keyframes lr-modal-enter {
        from { opacity: 0; transform: translateY(8px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 480px) {
        .lr-message-modal { padding: 12px; }
        .lr-message-modal-dialog { padding: 20px; }
        .lr-message-modal-title { font-size: 15px; }
    }
</style>

<div class="loan-review mx-auto max-w-7xl space-y-5">

    {{-- APPLICATION SUMMARY --}}

    <section class="lr-card lr-section lr-summary-card">
        <div class="lr-summary-top">
            <div class="lr-summary-identity">
                <div class="lr-summary-avatar">
                    <i data-lucide="file-check-2" class="h-5 w-5"></i>
                </div>

                <div class="min-w-0">
                    <h2 class="lr-section-title">Loan Application Summary</h2>
                    <p class="lr-summary-name mt-1">{{ $customerName ?: 'Customer name unavailable' }}</p>
                    <p class="lr-summary-number">
                        {{ $application->application_number ?: 'Application #' . $application->id }}
                        <span class="mx-1">·</span>
                        {{ $customer?->customer_number ?? 'No customer number' }}
                    </p>
                </div>
            </div>

            <span class="lr-status {{ $statusClass }}">
                <i data-lucide="circle-dot" class="h-3.5 w-3.5"></i>
                {{ ucwords(str_replace('_', ' ', $applicationStatus)) }}
            </span>
        </div>

        <div class="lr-summary-grid">
            <div class="lr-summary-item">
                <p class="lr-summary-label">Loan product</p>
                <p class="lr-summary-value">{{ $application->product?->name ?? '—' }}</p>
            </div>

            <div class="lr-summary-item">
                <p class="lr-summary-label">Requested amount</p>
                <p class="lr-summary-value lr-summary-amount">
                    {{ $currencyCode }} {{ number_format((float) $application->requested_amount, 2) }}
                </p>
            </div>

            <div class="lr-summary-item">
                <p class="lr-summary-label">Approved amount</p>
                <p class="lr-summary-value lr-summary-amount">
                    {{ $currencyCode }} {{ number_format((float) ($application->approved_amount ?? 0), 2) }}
                </p>
            </div>

            <div class="lr-summary-item">
                <p class="lr-summary-label">Repayment term</p>
                <p class="lr-summary-value">
                    {{ $summaryTerm ?? '—' }} {{ $summaryFrequency }}
                    {{ filled($summaryTerm) ? 'instalments' : '' }}
                </p>
            </div>
        </div>

        <div class="lr-summary-bottom">
            <span class="lr-summary-meta">
                <i data-lucide="map-pin" class="h-3.5 w-3.5"></i>
                {{ $application->branch?->name ?? 'Branch unavailable' }}
            </span>

            <span class="lr-summary-meta">
                <i data-lucide="user-round" class="h-3.5 w-3.5"></i>
                {{ $application->loanOfficer?->name ?? 'Loan officer unavailable' }}
            </span>

            <span class="lr-summary-meta">
                <i data-lucide="calendar-days" class="h-3.5 w-3.5"></i>
                {{ $application->created_at?->format('d M Y') ?? 'Date unavailable' }}
            </span>

            <span class="lr-summary-meta">
                <i data-lucide="wallet" class="h-3.5 w-3.5"></i>
                Processing fee:
                {{ $currencyCode }} {{ number_format((float) ($application->processing_fee_amount ?? 0), 2) }}
            </span>
        </div>
    </section>

    {{-- ROLE NOTICES --}}

    @if($isSuperAdmin && $isPending)
        <div class="lr-alert lr-alert-info">
            <div class="flex items-start gap-3">
                <i data-lucide="shield-check" class="mt-0.5 h-5 w-5 shrink-0"></i>
                <div>
                    <p class="font-extrabold">Super Admin override authority</p>
                    <p class="mt-1 leading-5">
                        You can approve, reject or return this application at its current pending stage.
                        Your decision will be recorded in the approval audit history.
                    </p>
                </div>
            </div>
        </div>
    @endif

    @if($branchManagerCanDecide)
        <div class="lr-alert lr-alert-info">
            <div class="flex items-start gap-3">
                <i data-lucide="building-2" class="mt-0.5 h-5 w-5 shrink-0"></i>
                <div>
                    <p class="font-extrabold">Branch approval access</p>
                    <p class="mt-1 leading-5">
                        This application is awaiting branch approval. You can approve, reject or return it at this stage.
                    </p>
                </div>
            </div>
        </div>
    @endif

    @if($regionalManagerCanDecide)
        <div class="lr-alert lr-alert-info">
            <div class="flex items-start gap-3">
                <i data-lucide="map-pinned" class="mt-0.5 h-5 w-5 shrink-0"></i>
                <div>
                    <p class="font-extrabold">Regional approval access</p>
                    <p class="mt-1 leading-5">
                        This application is awaiting regional approval. You can approve, reject or return it at this stage.
                    </p>
                </div>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 items-start gap-5 xl:grid-cols-3">

        {{-- MAIN DETAILS --}}

        <div class="space-y-5 xl:col-span-2">

            {{-- CUSTOMER --}}

            <section class="lr-card lr-section">
                <div class="lr-section-heading">
                    <div class="lr-section-icon"><i data-lucide="user-round" class="h-4 w-4"></i></div>
                    <div>
                        <h2 class="lr-section-title">Customer information</h2>
                        <p class="lr-muted mt-1 text-[11px]">Borrower registered details</p>
                    </div>
                </div>

                <div class="lr-info-grid">
                    <div class="lr-info-item">
                        <p class="lr-field-label">Customer name</p>
                        <p class="lr-field-value">{{ $customerName ?: '—' }}</p>
                    </div>

                    <div class="lr-info-item">
                        <p class="lr-field-label">Customer number</p>
                        <p class="lr-field-value">{{ $customer?->customer_number ?? '—' }}</p>
                    </div>

                    <div class="lr-info-item">
                        <p class="lr-field-label">Phone</p>
                        <p class="lr-field-value">{{ $customer?->phone ?? '—' }}</p>
                    </div>

                    <div class="lr-info-item">
                        <p class="lr-field-label">National ID / Passport</p>
                        <p class="lr-field-value">{{ $customer?->national_id ?? $customer?->passport_number ?? '—' }}</p>
                    </div>

                    <div class="lr-info-item">
                        <p class="lr-field-label">Customer approval</p>
                        <p class="lr-field-value">{{ ucfirst($customer?->approval_status ?? 'unknown') }}</p>
                    </div>

                    <div class="lr-info-item">
                        <p class="lr-field-label">Loan limit</p>
                        <p class="lr-field-value">
                            {{ $currencyCode }} {{ number_format((float) ($customer?->loan_limit ?? 0), 2) }}
                        </p>
                    </div>
                </div>
            </section>

            {{-- LOAN DETAILS --}}

            <section class="lr-card lr-section">
                <div class="lr-section-heading">
                    <div class="lr-section-icon"><i data-lucide="file-text" class="h-4 w-4"></i></div>
                    <div>
                        <h2 class="lr-section-title">Loan details</h2>
                        <p class="lr-muted mt-1 text-[11px]">Requested and approved financing terms</p>
                    </div>
                </div>

                <div class="lr-info-grid">
                    <div class="lr-info-item">
                        <p class="lr-field-label">Loan product</p>
                        <p class="lr-field-value">{{ $application->product?->name ?? '—' }}</p>
                    </div>

                    <div class="lr-info-item">
                        <p class="lr-field-label">Requested amount</p>
                        <p class="lr-field-value">
                            {{ $currencyCode }} {{ number_format((float) $application->requested_amount, 2) }}
                        </p>
                    </div>

                    <div class="lr-info-item">
                        <p class="lr-field-label">Approved amount</p>
                        <p class="lr-field-value lr-highlight-value">
                            {{ $currencyCode }} {{ number_format((float) ($application->approved_amount ?? 0), 2) }}
                        </p>
                    </div>

                    <div class="lr-info-item">
                        <p class="lr-field-label">Repayment term</p>
                        <p class="lr-field-value">
                            {{ $application->approved_term ?? $application->repayment_term }}
                            {{ ucfirst($application->repayment_frequency ?? '') }} instalments
                        </p>
                    </div>

                    <div class="lr-info-item">
                        <p class="lr-field-label">Interest rate</p>
                        <p class="lr-field-value">
                            {{ number_format((float) $application->interest_rate, 2) }}%
                            {{ ucfirst($application->interest_rate_basis ?? '') }}
                        </p>
                    </div>

                    <div class="lr-info-item">
                        <p class="lr-field-label">Interest method</p>
                        <p class="lr-field-value">
                            {{ ucwords(str_replace('_', ' ', $application->interest_method ?? '—')) }}
                        </p>
                    </div>

                    <div class="lr-info-item">
                        <p class="lr-field-label">Processing fee</p>
                        <p class="lr-field-value">
                            {{ $currencyCode }} {{ number_format((float) $application->processing_fee_amount, 2) }}
                        </p>
                    </div>

                    <div class="lr-info-item">
                        <p class="lr-field-label">Processing fee status</p>
                        <div class="mt-1">
                            <span class="lr-status {{ $processingFeeStatus === 'paid' ? 'lr-status-approved' : 'lr-status-pending' }}">
                                {{ ucfirst($processingFeeStatus) }}
                            </span>
                        </div>
                    </div>
                </div>

                @if($application->loan_officer_notes)
                    <div class="lr-subpanel mt-4">
                        <p class="lr-field-label">Loan officer notes</p>
                        <p class="mt-2 whitespace-pre-line text-xs leading-5" style="color: var(--lr-text);">
                            {{ $application->loan_officer_notes }}
                        </p>
                    </div>
                @endif
            </section>

            {{-- ORGANISATION --}}

            <section class="lr-card lr-section">
                <div class="lr-section-heading">
                    <div class="lr-section-icon"><i data-lucide="building-2" class="h-4 w-4"></i></div>
                    <div>
                        <h2 class="lr-section-title">Organisation and booking details</h2>
                        <p class="lr-muted mt-1 text-[11px]">Branch and application ownership</p>
                    </div>
                </div>

                <div class="lr-info-grid">
                    <div class="lr-info-item">
                        <p class="lr-field-label">Region</p>
                        <p class="lr-field-value">{{ $application->branch?->area?->region?->name ?? '—' }}</p>
                    </div>

                    <div class="lr-info-item">
                        <p class="lr-field-label">Area</p>
                        <p class="lr-field-value">{{ $application->branch?->area?->name ?? '—' }}</p>
                    </div>

                    <div class="lr-info-item">
                        <p class="lr-field-label">Branch</p>
                        <p class="lr-field-value">{{ $application->branch?->name ?? '—' }}</p>
                    </div>

                    <div class="lr-info-item">
                        <p class="lr-field-label">Loan officer</p>
                        <p class="lr-field-value">{{ $application->loanOfficer?->name ?? '—' }}</p>
                    </div>

                    <div class="lr-info-item">
                        <p class="lr-field-label">Booked by</p>
                        <p class="lr-field-value">{{ $application->bookedBy?->name ?? '—' }}</p>
                    </div>

                    <div class="lr-info-item">
                        <p class="lr-field-label">Application date</p>
                        <p class="lr-field-value">{{ $application->created_at?->format('d M Y, H:i') ?? '—' }}</p>
                    </div>
                </div>
            </section>

            {{-- GUARANTORS --}}

            <section class="lr-card lr-section">
                <div class="lr-section-heading">
                    <div class="lr-section-icon"><i data-lucide="users" class="h-4 w-4"></i></div>
                    <div>
                        <h2 class="lr-section-title">Loan guarantors</h2>
                        <p class="lr-muted mt-1 text-[11px]">Guarantor details and guarantee amounts</p>
                    </div>
                </div>

                <div class="space-y-3">
                    @forelse($guarantors as $guarantor)
                        <div class="lr-subpanel flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                            <div>
                                <p class="text-xs font-extrabold" style="color: var(--lr-text);">
                                    {{ $guarantor->full_name ?? 'Unnamed guarantor' }}
                                </p>
                                <p class="lr-muted mt-1 text-[11px]">{{ $guarantor->phone ?? 'No phone recorded' }}</p>
                            </div>

                            <div class="text-xs font-extrabold sm:text-right" style="color: var(--lr-text);">
                                <span class="lr-muted font-semibold">Guarantee:</span>
                                {{ $currencyCode }}
                                {{ number_format((float) ($guarantor->pivot?->guarantee_amount ?? 0), 2) }}
                            </div>
                        </div>
                    @empty
                        <div class="lr-subpanel">
                            <p class="lr-muted text-xs">No guarantors attached to this application.</p>
                        </div>
                    @endforelse
                </div>
            </section>

            {{-- APPROVAL HISTORY --}}

            <section class="lr-card lr-section">
                <div class="lr-section-heading">
                    <div class="lr-section-icon"><i data-lucide="history" class="h-4 w-4"></i></div>
                    <div>
                        <h2 class="lr-section-title">Approval history</h2>
                        <p class="lr-muted mt-1 text-[11px]">Recorded approval decisions</p>
                    </div>
                </div>

                <div class="space-y-4">
                    @forelse($approvals->sortBy('created_at') as $approval)
                        <div class="lr-timeline-item">
                            <div class="lr-timeline-icon">
                                <i data-lucide="{{ in_array($approval->decision, ['approved', 'overridden']) ? 'check' : ($approval->decision === 'rejected' ? 'x' : 'clock') }}"
                                   class="h-4 w-4"></i>
                            </div>

                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-extrabold" style="color: var(--lr-text);">
                                    {{ ucwords(str_replace('_', ' ', $approval->stage)) }}
                                    — {{ ucfirst($approval->decision) }}
                                </p>

                                <p class="lr-muted mt-1 text-[11px]">
                                    {{ $approval->approver?->name ?? 'System' }}
                                    · {{ $approval->decided_at?->format('d M Y, H:i') ?? 'Pending' }}
                                </p>

                                @if($approval->comments)
                                    <p class="lr-muted mt-2 text-xs leading-5">{{ $approval->comments }}</p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="lr-subpanel">
                            <p class="lr-muted text-xs">No approval decisions recorded yet.</p>
                        </div>
                    @endforelse
                </div>

                @if($approvalLogs->isNotEmpty())
                    <div class="lr-audit-panel mt-5 pt-5">
                        <div class="mb-4 flex items-center gap-2">
                            <i data-lucide="shield-check" class="h-4 w-4" style="color: var(--lr-primary);"></i>
                            <h3 class="lr-section-title">Override and audit activity</h3>
                        </div>

                        <div class="space-y-3">
                            @foreach($approvalLogs->sortBy('performed_at') as $log)
                                <div class="lr-subpanel">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <p class="text-xs font-extrabold" style="color: var(--lr-text);">
                                            {{ ucwords(str_replace('_', ' ', $log->action)) }}
                                        </p>
                                        <p class="lr-muted text-[10px]">
                                            {{ $log->performed_at?->format('d M Y, H:i') ?? '—' }}
                                        </p>
                                    </div>

                                    <p class="lr-muted mt-1 text-[11px]">
                                        {{ $log->performedBy?->name ?? 'System' }}
                                        · {{ ucfirst($log->stage) }}
                                    </p>

                                    @if($log->comments)
                                        <p class="lr-muted mt-2 text-xs leading-5">{{ $log->comments }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </section>
        </div>

        {{-- DECISION PANEL --}}

        <aside class="xl:col-span-1">
            <div class="lr-decision-panel space-y-5">
                <section class="lr-card lr-section">
                    <div class="lr-section-heading">
                        <div class="lr-section-icon"><i data-lucide="gavel" class="h-4 w-4"></i></div>
                        <div>
                            <h2 class="lr-section-title">Approval decision</h2>
                            <p class="lr-muted mt-1 text-[11px]">Application decision controls</p>
                        </div>
                    </div>

                    <div class="lr-info-item">
                        <p class="lr-field-label">Current approval stage</p>
                        <p class="lr-field-value">
                            {{ $pendingStage ? ucwords(str_replace('_', ' ', $pendingStage)) : ucwords(str_replace('_', ' ', $applicationStatus)) }}
                        </p>
                    </div>

                    @if($isPending && $hasDecisionPermission)
                        <div class="lr-decision-actions">

                            {{-- APPROVE --}}

                            @if($canApprove)
                                <form method="POST"
                                      action="{{ route('approvals.approve', $application) }}"
                                      class="space-y-3"
                                      onsubmit="return confirm('Are you sure you want to approve this application?');">
                                    @csrf
                                    @method('PATCH')

                                    @if($isSuperAdmin)
                                        <div class="lr-alert lr-alert-info">
                                            <p class="font-extrabold">Super Admin approval / override</p>
                                            <p class="mt-1 text-[11px] leading-5">Enter the final approved amount and repayment term.</p>
                                        </div>

                                        <div>
                                            <label for="approved_amount" class="lr-decision-label">Approved amount (KES)</label>
                                            <input type="number"
                                                   name="approved_amount"
                                                   id="approved_amount"
                                                   min="0.01"
                                                   max="{{ $application->requested_amount }}"
                                                   step="0.01"
                                                   value="{{ old('approved_amount', $application->approved_amount ?? $application->requested_amount) }}"
                                                   required
                                                   class="lr-input">
                                        </div>

                                        <div>
                                            <label for="approved_term" class="lr-decision-label">Approved repayment term</label>
                                            <input type="number"
                                                   name="approved_term"
                                                   id="approved_term"
                                                   min="1"
                                                   max="{{ $application->product?->maximum_term ?? $application->repayment_term }}"
                                                   value="{{ old('approved_term', $application->approved_term ?? $application->repayment_term) }}"
                                                   required
                                                   class="lr-input">
                                            <p class="lr-muted mt-1 text-[10px]">
                                                {{ ucfirst($application->repayment_frequency ?? '') }} instalments
                                            </p>
                                        </div>
                                    @endif

                                    <div>
                                        <label for="approve_comments" class="lr-decision-label">Approval comments</label>
                                        <textarea name="comments"
                                                  id="approve_comments"
                                                  rows="3"
                                                  maxlength="2000"
                                                  placeholder="Enter approval comments..."
                                                  class="lr-textarea">{{ old('comments') }}</textarea>
                                    </div>

                                    <button type="submit" class="lr-primary-btn lr-approve-btn">
                                        <i data-lucide="check-circle-2" class="h-4 w-4"></i>
                                        {{ $isSuperAdmin ? 'Approve / Override' : 'Approve application' }}
                                    </button>
                                </form>
                            @endif

                            {{-- REJECT --}}

                            @if($canReject)
                                <form method="POST"
                                      action="{{ route('approvals.reject', $application) }}"
                                      class="lr-form-divider space-y-3"
                                      onsubmit="return confirm('Are you sure you want to reject this application?');">
                                    @csrf
                                    @method('PATCH')

                                    <label for="reject_comments" class="lr-decision-label">Rejection reason</label>
                                    <textarea name="comments"
                                              id="reject_comments"
                                              rows="3"
                                              required
                                              maxlength="2000"
                                              placeholder="Explain why the application is rejected..."
                                              class="lr-textarea">{{ old('comments') }}</textarea>

                                    <button type="submit" class="lr-primary-btn lr-reject-btn">
                                        <i data-lucide="x-circle" class="h-4 w-4"></i>
                                        Reject application
                                    </button>
                                </form>
                            @endif

                            {{-- RETURN --}}

                            @if($canReturn)
                                <form method="POST"
                                      action="{{ route('approvals.return', $application) }}"
                                      class="lr-form-divider space-y-3"
                                      onsubmit="return confirm('Return this application for correction?');">
                                    @csrf
                                    @method('PATCH')

                                    <label for="return_comments" class="lr-decision-label">Return reason</label>
                                    <textarea name="comments"
                                              id="return_comments"
                                              rows="3"
                                              required
                                              maxlength="2000"
                                              placeholder="Explain what needs to be corrected..."
                                              class="lr-textarea">{{ old('return_comments') }}</textarea>

                                    <button type="submit" class="lr-primary-btn lr-return-btn">
                                        <i data-lucide="corner-up-left" class="h-4 w-4"></i>
                                        Return for correction
                                    </button>
                                </form>
                            @endif
                        </div>

                    @elseif($isPending)
                        <div class="lr-alert lr-alert-info mt-5">
                            You can view this application, but you do not have permission to make a decision at this stage.
                        </div>

                    @else
                        <div class="lr-subpanel mt-5">
                            <p class="lr-muted text-xs leading-5">
                                This application is no longer awaiting an approval decision.
                            </p>
                        </div>
                    @endif
                </section>
            </div>
        </aside>
    </div>
</div>

{{-- NOTIFICATION MODAL --}}

@if($reviewModalShouldShow)
    <div id="loanReviewMessageModal"
         class="lr-message-modal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="lrMessageModalTitle"
         aria-describedby="lrMessageModalDescription"
         tabindex="-1">

        <div class="lr-message-modal-dialog">

            <button type="button"
                    class="lr-message-modal-close-icon"
                    aria-label="Close notification"
                    data-loan-review-modal-close>
                <i data-lucide="x" class="h-4 w-4"></i>
            </button>

            <div class="lr-message-modal-header">
                <div class="lr-message-modal-icon lr-message-modal-icon-{{ $reviewModalType }}">
                    @if($reviewModalType === 'success')
                        <i data-lucide="check-circle-2" class="h-5 w-5"></i>
                    @elseif($reviewModalType === 'error')
                        <i data-lucide="alert-circle" class="h-5 w-5"></i>
                    @else
                        <i data-lucide="info" class="h-5 w-5"></i>
                    @endif
                </div>

                <div class="min-w-0">
                    <h2 id="lrMessageModalTitle" class="lr-message-modal-title">
                        {{ $reviewModalTitle }}
                    </h2>

                    <p id="lrMessageModalDescription" class="lr-message-modal-description">
                        {{ $reviewModalDescription }}
                    </p>
                </div>
            </div>

            <div class="lr-message-modal-messages">
                @foreach($reviewModalMessages as $message)
                    <div class="lr-message-modal-message">{{ $message }}</div>
                @endforeach
            </div>

            <div class="lr-message-modal-footer">
                <button type="button"
                        class="lr-message-modal-button"
                        data-loan-review-modal-close>
                    <i data-lucide="check" class="h-4 w-4"></i>
                    Close
                </button>
            </div>
        </div>
    </div>
@endif

<script>
(function () {
    'use strict';

    function initialiseLoanReviewModal() {
        const modal = document.getElementById('loanReviewMessageModal');

        if (!modal) {
            return;
        }

        let previousFocus = document.activeElement;

        function closeModal() {
            if (!modal || !modal.isConnected) {
                return;
            }

            modal.remove();
            document.body.style.overflow = '';

            if (previousFocus && typeof previousFocus.focus === 'function') {
                previousFocus.focus();
            }
        }

        window.closeLoanReviewModal = closeModal;

        document.body.style.overflow = 'hidden';

        modal.querySelectorAll('[data-loan-review-modal-close]').forEach(function (button) {
            button.addEventListener('click', closeModal);
        });

        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                closeModal();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && modal.isConnected) {
                closeModal();
            }
        });

        const closeButton = modal.querySelector('[data-loan-review-modal-close]');

        if (closeButton) {
            closeButton.focus();
        } else {
            modal.focus();
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initialiseLoanReviewModal);
    } else {
        initialiseLoanReviewModal();
    }

    function refreshLoanReviewIcons() {
        if (typeof lucide !== 'undefined' && typeof lucide.createIcons === 'function') {
            lucide.createIcons();
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', refreshLoanReviewIcons);
    } else {
        refreshLoanReviewIcons();
    }
})();
</script>

@endsection
