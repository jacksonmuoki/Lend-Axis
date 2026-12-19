
@extends('layouts.app')

@section('title', 'Review Loan Disbursement')

@section('content')
@php
    $customer = $application->customer;
    $product = $application->product;
    $frequency = ucfirst($application->repayment_frequency ?? '');
    $user = auth()->user();

    $canDisburse = $user
        && $user->is_active
        && $user->hasAnyRole(['super_admin', 'accountant'])
        && $user->can('disburse loans');

    $registeredPhone = $customer?->phone ?? 'Not registered';

    $customerName = collect([
        $customer?->first_name,
        $customer?->middle_name,
        $customer?->last_name,
    ])->filter(fn ($name) => filled($name))->implode(' ');

    $payoutTransactions = \App\Models\DarajaTransaction::query()
        ->where('loan_application_id', $application->id)
        ->where('transaction_type', 'b2c')
        ->where('direction', 'outgoing')
        ->latest()
        ->get();

    $activePayout = $payoutTransactions->first(
        fn ($tx) => in_array($tx->status, ['pending', 'processing', 'review'], true)
    );

    $failedPayouts = $payoutTransactions->where('status', 'failed');

    $hasSuccessfulPayout = $payoutTransactions->contains(
        fn ($tx) => $tx->status === 'successful'
    );

    $credentialBlockedCodes = ['2001', '8006'];

    $retryablePayouts = $failedPayouts->filter(
        fn ($tx) => !in_array((string) $tx->result_code, $credentialBlockedCodes, true)
    );

    $credentialBlockedPayouts = $failedPayouts->filter(
        fn ($tx) => in_array((string) $tx->result_code, $credentialBlockedCodes, true)
    );

    $canUseDaraja = $canDisburse
        && filled($customer?->phone)
        && $application->processing_fee_status === 'paid';

    $canStartDarajaPayout = $canUseDaraja
        && !$activePayout
        && $failedPayouts->isEmpty()
        && !$hasSuccessfulPayout;

    $canUseManual = $canDisburse
        && $application->processing_fee_status === 'paid'
        && !$activePayout
        && $failedPayouts->isEmpty()
        && !$hasSuccessfulPayout;

    $drFlashMessages = [];
    $drFlashType = 'info';

    $drFlashPriority = [
        'info' => 1,
        'success' => 2,
        'warning' => 3,
        'error' => 4,
    ];

    foreach (['success', 'info', 'warning', 'error'] as $messageType) {
        $message = session($messageType);

        if (filled($message)) {
            $messages = is_array($message) ? $message : [$message];

            foreach ($messages as $singleMessage) {
                if (filled($singleMessage)) {
                    $drFlashMessages[] = [
                        'type' => $messageType,
                        'message' => is_scalar($singleMessage)
                            ? (string) $singleMessage
                            : json_encode($singleMessage),
                    ];
                }
            }

            if (
                ($drFlashPriority[$messageType] ?? 0)
                > ($drFlashPriority[$drFlashType] ?? 0)
            ) {
                $drFlashType = $messageType;
            }
        }
    }

    if ($errors->any()) {
        foreach ($errors->all() as $validationError) {
            $drFlashMessages[] = [
                'type' => 'error',
                'message' => (string) $validationError,
            ];
        }

        $drFlashType = 'error';
    }

    $drFlashTitle = match ($drFlashType) {
        'success' => 'Action completed successfully',
        'warning' => 'Action requires attention',
        'error' => 'Action could not be completed',
        default => 'Notification',
    };

    $drFlashSubtitle = match ($drFlashType) {
        'success' => 'The system has processed your request.',
        'warning' => 'Please review the information below.',
        'error' => 'Please review the message and correct any issues.',
        default => 'Please review the information below.',
    };

    $drFlashOpen = !empty($drFlashMessages);

    $paymentMethods = [
        'mpesa' => 'M-Pesa (external/manual)',
        'bank' => 'Bank transfer',
        'cash' => 'Cash',
    ];

    $selectedPaymentMethod = old('payment_method', '');

    $selectedPaymentMethodLabel = $paymentMethods[$selectedPaymentMethod]
        ?? 'Select disbursement method';
@endphp

<style>
    .disbursement-review {
        --dr-primary: #1e3a8a;
        --dr-primary-hover: #172f70;
        --dr-text: #243653;
        --dr-muted: #526987;
        --dr-border: #d6dfed;
        --dr-field-border: #cbd6e5;
        --dr-surface: #ffffff;
        --dr-soft: #f3f6fc;
        --dr-soft-hover: #eaf0fa;
        --dr-input: #ffffff;

        --dr-success-bg: #edf8f0;
        --dr-success-text: #166534;
        --dr-success-border: #bbdfc5;

        --dr-warning-bg: #fff8e9;
        --dr-warning-text: #925b0b;
        --dr-warning-border: #f0d69c;

        --dr-danger-bg: #fff0f0;
        --dr-danger-text: #b42318;
        --dr-danger-border: #f2c5c5;

        --dr-info-bg: #edf4ff;
        --dr-info-text: #1e40af;
        --dr-info-border: #c6d8f5;

        width: calc(100% + 16px);
        margin: 0 0 0 -8px;
        color: var(--dr-text);
        font-family: Inter, ui-sans-serif, system-ui, sans-serif;
    }

    .dark .disbursement-review {
        --dr-text: #e2e8f0;
        --dr-muted: #94a3b8;
        --dr-border: #334155;
        --dr-field-border: #354761;
        --dr-surface: #111c31;
        --dr-soft: #17243a;
        --dr-soft-hover: #1c2d49;
        --dr-input: #101b2e;

        --dr-success-bg: #142d25;
        --dr-success-text: #86efac;
        --dr-success-border: #28533d;

        --dr-warning-bg: #302819;
        --dr-warning-text: #fcd34d;
        --dr-warning-border: #65502b;

        --dr-danger-bg: #321e25;
        --dr-danger-text: #fca5a5;
        --dr-danger-border: #71333d;

        --dr-info-bg: #172b4b;
        --dr-info-text: #bfdbfe;
        --dr-info-border: #304e78;
    }

    .disbursement-review .dr-card {
        min-width: 0;
        background: var(--dr-surface);
        border: 1px solid var(--dr-border);
        border-radius: 8px;
    }

    .disbursement-review .dr-section,
    .disbursement-review .dr-summary-card {
        padding: 19px;
    }

    .disbursement-review .dr-section-header {
        display: flex;
        align-items: center;
        gap: 11px;
        padding-bottom: 14px;
        margin-bottom: 17px;
        border-bottom: 1px solid var(--dr-border);
    }

    .disbursement-review .dr-section-icon,
    .disbursement-review .dr-payment-icon {
        display: flex;
        width: 35px;
        height: 35px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--dr-border);
        border-radius: 7px;
        background: var(--dr-soft);
        color: var(--dr-primary);
    }

    .dark .disbursement-review .dr-section-icon,
    .dark .disbursement-review .dr-payment-icon {
        color: #93b4ff;
    }

    .disbursement-review .dr-section-title {
        color: var(--dr-text);
        font-size: 13px;
        font-weight: 800;
        line-height: 1.4;
    }

    .disbursement-review .dr-section-subtitle {
        color: var(--dr-muted);
        font-size: 11px;
        margin-top: 3px;
    }

    .disbursement-review .dr-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .disbursement-review .dr-info-item,
    .disbursement-review .dr-summary-item {
        min-width: 0;
        padding: 12px;
        border: 1px solid var(--dr-field-border);
        border-radius: 7px;
        background: var(--dr-soft);
    }

    .disbursement-review .dr-info-label {
        color: var(--dr-muted);
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .045em;
        text-transform: uppercase;
    }

    .disbursement-review .dr-info-value {
        margin-top: 6px;
        color: var(--dr-text);
        font-size: 12px;
        font-weight: 700;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .disbursement-review .dr-info-value.dr-amount {
        color: var(--dr-primary);
        font-size: 19px;
        font-weight: 800;
    }

    .dark .disbursement-review .dr-info-value.dr-amount {
        color: #93b4ff;
    }

    .disbursement-review .dr-page-title {
        color: var(--dr-text);
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -.025em;
        line-height: 1.3;
    }

    .disbursement-review .dr-muted {
        color: var(--dr-muted);
    }

    .disbursement-review .dr-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        width: fit-content;
        border: 1px solid var(--dr-success-border);
        border-radius: 6px;
        background: var(--dr-success-bg);
        color: var(--dr-success-text);
        padding: 8px 12px;
        font-size: 11px;
        font-weight: 800;
        margin-left: auto;
    }

    .disbursement-review .dr-status-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #16a34a;
    }

    .disbursement-review .dr-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--dr-border);
        border-radius: 5px;
        padding: 5px 10px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .disbursement-review .dr-pill-paid {
        color: var(--dr-success-text);
        background: var(--dr-success-bg);
        border-color: var(--dr-success-border);
    }

    .disbursement-review .dr-pill-unpaid {
        color: var(--dr-danger-text);
        background: var(--dr-danger-bg);
        border-color: var(--dr-danger-border);
    }

    .disbursement-review .dr-summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 11px;
    }

    .disbursement-review .dr-summary-item-highlight {
        background: var(--dr-info-bg);
        border-color: var(--dr-info-border);
    }

    .disbursement-review .dr-summary-item-highlight .dr-info-label {
        color: var(--dr-info-text);
    }

    .disbursement-review .dr-summary-item-highlight .dr-info-value {
        color: var(--dr-primary);
    }

    .dark .disbursement-review .dr-summary-item-highlight .dr-info-value {
        color: #bfdbfe;
    }

    .disbursement-review .dr-summary-footer {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding-top: 14px;
        margin-top: 14px;
        border-top: 1px solid var(--dr-border);
    }

    .disbursement-review .dr-amount-panel {
        padding: 15px;
        border: 1px solid var(--dr-border);
        border-radius: 7px;
        background: var(--dr-soft);
    }

    .disbursement-review .dr-amount-label {
        color: var(--dr-muted);
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .04em;
    }

    .disbursement-review .dr-amount-value {
        margin-top: 7px;
        color: var(--dr-primary);
        font-size: 23px;
        font-weight: 800;
        letter-spacing: -.025em;
        line-height: 1.3;
    }

    .dark .disbursement-review .dr-amount-value {
        color: #93b4ff;
    }

    .disbursement-review .dr-history-list {
        display: flex;
        flex-direction: column;
    }

    .disbursement-review .dr-history-entry {
        display: grid;
        grid-template-columns: 34px minmax(0, 1fr);
        column-gap: 13px;
        padding-bottom: 22px;
    }

    .disbursement-review .dr-history-entry:last-child {
        padding-bottom: 0;
    }

    .disbursement-review .dr-history-marker {
        position: relative;
        display: flex;
        justify-content: center;
    }

    .disbursement-review .dr-history-marker::after {
        content: "";
        position: absolute;
        top: 35px;
        bottom: -22px;
        left: 50%;
        width: 1px;
        background: var(--dr-border);
        transform: translateX(-50%);
    }

    .disbursement-review .dr-history-entry:last-child .dr-history-marker::after {
        display: none;
    }

    .disbursement-review .dr-history-icon {
        position: relative;
        z-index: 1;
        display: flex;
        width: 34px;
        height: 34px;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--dr-border);
        border-radius: 50%;
        background: var(--dr-soft);
        color: var(--dr-muted);
    }

    .disbursement-review .dr-history-icon-approved {
        background: var(--dr-success-bg);
        color: var(--dr-success-text);
        border-color: var(--dr-success-border);
    }

    .disbursement-review .dr-history-icon-rejected {
        background: var(--dr-danger-bg);
        color: var(--dr-danger-text);
        border-color: var(--dr-danger-border);
    }

    .disbursement-review .dr-history-icon-pending {
        background: var(--dr-warning-bg);
        color: var(--dr-warning-text);
        border-color: var(--dr-warning-border);
    }

    .disbursement-review .dr-history-content {
        min-width: 0;
        padding: 13px 14px;
        border: 1px solid var(--dr-border);
        border-radius: 7px;
        background: var(--dr-soft);
    }

    .disbursement-review .dr-history-top {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-start;
        justify-content: space-between;
        gap: 8px 12px;
    }

    .disbursement-review .dr-history-stage {
        color: var(--dr-text);
        font-size: 12px;
        font-weight: 800;
        line-height: 1.5;
    }

    .disbursement-review .dr-history-decision {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 8px;
        border: 1px solid var(--dr-border);
        border-radius: 5px;
        background: var(--dr-surface);
        color: var(--dr-muted);
        font-size: 9px;
        font-weight: 800;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .disbursement-review .dr-history-decision-approved {
        color: var(--dr-success-text);
        background: var(--dr-success-bg);
        border-color: var(--dr-success-border);
    }

    .disbursement-review .dr-history-decision-rejected {
        color: var(--dr-danger-text);
        background: var(--dr-danger-bg);
        border-color: var(--dr-danger-border);
    }

    .disbursement-review .dr-history-decision-pending {
        color: var(--dr-warning-text);
        background: var(--dr-warning-bg);
        border-color: var(--dr-warning-border);
    }

    .disbursement-review .dr-history-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 7px 14px;
        margin-top: 9px;
        color: var(--dr-muted);
        font-size: 10px;
        line-height: 1.5;
    }

    .disbursement-review .dr-history-meta-item {
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .disbursement-review .dr-history-comment {
        margin-top: 11px;
        padding: 9px 11px;
        border-left: 2px solid var(--dr-field-border);
        border-radius: 0 5px 5px 0;
        background: var(--dr-surface);
        color: var(--dr-muted);
        font-size: 11px;
        line-height: 1.65;
        overflow-wrap: anywhere;
    }

    .disbursement-review .dr-history-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 25px 15px;
        border: 1px dashed var(--dr-field-border);
        border-radius: 7px;
        background: var(--dr-soft);
        text-align: center;
    }

    .disbursement-review .dr-field-label {
        display: block;
        margin-bottom: 7px;
        color: var(--dr-text);
        font-size: 11px;
        font-weight: 700;
    }

    .disbursement-review .dr-input,
    .disbursement-review .dr-select,
    .disbursement-review .dr-textarea {
        display: block;
        width: 100%;
        min-height: 40px;
        padding: 9px 11px;
        border: 1px solid var(--dr-field-border);
        border-radius: 6px;
        outline: none;
        background: var(--dr-input);
        color: var(--dr-text);
        font-family: inherit;
        font-size: 12px;
        transition: border-color .15s ease;
    }

    .disbursement-review .dr-textarea {
        min-height: 88px;
        resize: vertical;
    }

    .disbursement-review .dr-input:focus,
    .disbursement-review .dr-select:focus,
    .disbursement-review .dr-textarea:focus {
        border-color: var(--dr-primary);
        box-shadow: none;
        outline: none;
    }

    .disbursement-review .dr-input::placeholder,
    .disbursement-review .dr-textarea::placeholder {
        color: var(--dr-muted);
        opacity: .8;
    }

    /* Custom payment method dropdown */

    .disbursement-review .dr-dropdown {
        position: relative;
        width: 100%;
    }

    .disbursement-review .dr-dropdown-trigger {
        display: flex;
        width: 100%;
        min-height: 42px;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 10px 12px;
        border: 1px solid var(--dr-field-border);
        border-radius: 6px;
        background: var(--dr-input);
        color: var(--dr-text);
        text-align: left;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: border-color .15s ease;
    }

    .disbursement-review .dr-dropdown-trigger:hover,
    .disbursement-review .dr-dropdown-trigger:focus-visible,
    .disbursement-review .dr-dropdown.is-open .dr-dropdown-trigger {
        border-color: var(--dr-primary);
        outline: none;
    }

    .disbursement-review .dr-dropdown-trigger-label {
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .disbursement-review .dr-dropdown-chevron {
        flex-shrink: 0;
        color: var(--dr-muted);
        transition: transform .15s ease;
    }

    .disbursement-review .dr-dropdown.is-open .dr-dropdown-chevron {
        transform: rotate(180deg);
    }

    .disbursement-review .dr-dropdown-menu {
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        right: 0;
        z-index: 100;
        max-height: 240px;
        overflow-y: auto;
        padding: 5px;
        border: 1px solid var(--dr-border);
        border-radius: 7px;
        background: var(--dr-surface);
        box-shadow: 0 8px 20px rgba(15, 23, 42, .12);
    }

    .dark .disbursement-review .dr-dropdown-menu {
        box-shadow: 0 8px 20px rgba(0, 0, 0, .25);
    }

    .disbursement-review .dr-dropdown-option {
        display: flex;
        width: 100%;
        min-height: 38px;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 9px 10px;
        border: 1px solid transparent;
        border-radius: 5px;
        background: transparent;
        color: var(--dr-text);
        text-align: left;
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .disbursement-review .dr-dropdown-option:hover,
    .disbursement-review .dr-dropdown-option:focus-visible {
        background: var(--dr-soft-hover);
        outline: none;
    }

    .disbursement-review .dr-dropdown-option.is-selected {
        background: var(--dr-info-bg);
        color: var(--dr-info-text);
        font-weight: 800;
    }

    .disbursement-review .dr-dropdown-option-check {
        flex-shrink: 0;
        color: var(--dr-primary);
    }

    .dark .disbursement-review .dr-dropdown-option-check {
        color: #93b4ff;
    }

    .disbursement-review .dr-button {
        display: inline-flex;
        width: 100%;
        min-height: 42px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 15px;
        border: 1px solid transparent;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: background .15s ease;
    }

    .disbursement-review .dr-button-primary {
        background: var(--dr-primary);
        color: #ffffff;
    }

    .disbursement-review .dr-button-primary:hover {
        background: var(--dr-primary-hover);
    }

    .disbursement-review .dr-button-success {
        background: #15803d;
        color: #ffffff;
    }

    .disbursement-review .dr-button-success:hover {
        background: #166534;
    }

    .disbursement-review .dr-alert {
        padding: 11px 12px;
        border: 1px solid;
        border-radius: 6px;
        font-size: 11px;
        line-height: 1.65;
    }

    .disbursement-review .dr-alert-info {
        color: var(--dr-info-text);
        background: var(--dr-info-bg);
        border-color: var(--dr-info-border);
    }

    .disbursement-review .dr-alert-warning {
        color: var(--dr-warning-text);
        background: var(--dr-warning-bg);
        border-color: var(--dr-warning-border);
    }

    .disbursement-review .dr-alert-danger {
        color: var(--dr-danger-text);
        background: var(--dr-danger-bg);
        border-color: var(--dr-danger-border);
    }

    .disbursement-review .dr-alert-success {
        color: var(--dr-success-text);
        background: var(--dr-success-bg);
        border-color: var(--dr-success-border);
    }

    .disbursement-review .dr-divider {
        border-top: 1px solid var(--dr-border);
    }

    .disbursement-review .dr-back-link {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: var(--dr-muted);
        font-size: 11px;
        font-weight: 700;
    }

    .disbursement-review .dr-back-link:hover {
        color: var(--dr-primary);
    }

    .disbursement-review .dr-payment-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 17px;
    }

    .disbursement-review .dr-payment-title {
        color: var(--dr-text);
        font-size: 15px;
        font-weight: 800;
    }

    /* Notification modal */

    [x-cloak] {
        display: none !important;
    }

    .dr-popup-root {
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 18px;
        font-family: Inter, ui-sans-serif, system-ui, sans-serif;
    }

    .dr-popup-backdrop {
        position: absolute;
        inset: 0;
        background: rgba(15, 23, 42, .62);
        backdrop-filter: blur(2px);
    }

    .dr-popup-dialog {
        position: relative;
        z-index: 1;
        width: 100%;
        max-width: 480px;
        max-height: min(85vh, 700px);
        overflow-y: auto;
        border: 1px solid #d6dfed;
        border-radius: 10px;
        background: #ffffff;
        color: #243653;
    }

    .dark .dr-popup-dialog {
        background: #111c31;
        color: #e2e8f0;
        border-color: #334155;
    }

    .dr-popup-header {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 20px 20px 16px;
        border-bottom: 1px solid #e2e8f0;
    }

    .dark .dr-popup-header,
    .dark .dr-popup-footer {
        border-color: #334155;
    }

    .dr-popup-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        border: 1px solid;
        border-radius: 8px;
    }

    .dr-popup-success .dr-popup-icon {
        color: #166534;
        background: #edf8f0;
        border-color: #bbdfc5;
    }

    .dr-popup-error .dr-popup-icon {
        color: #b42318;
        background: #fff0f0;
        border-color: #f2c5c5;
    }

    .dr-popup-warning .dr-popup-icon {
        color: #925b0b;
        background: #fff8e9;
        border-color: #f0d69c;
    }

    .dr-popup-info .dr-popup-icon {
        color: #1e40af;
        background: #edf4ff;
        border-color: #c6d8f5;
    }

    .dark .dr-popup-success .dr-popup-icon {
        color: #86efac;
        background: #142d25;
        border-color: #28533d;
    }

    .dark .dr-popup-error .dr-popup-icon {
        color: #fca5a5;
        background: #321e25;
        border-color: #71333d;
    }

    .dark .dr-popup-warning .dr-popup-icon {
        color: #fcd34d;
        background: #302819;
        border-color: #65502b;
    }

    .dark .dr-popup-info .dr-popup-icon {
        color: #bfdbfe;
        background: #172b4b;
        border-color: #304e78;
    }

    .dr-popup-heading {
        min-width: 0;
        flex: 1;
    }

    .dr-popup-title {
        color: #243653;
        font-size: 15px;
        font-weight: 800;
        line-height: 1.45;
    }

    .dark .dr-popup-title {
        color: #e2e8f0;
    }

    .dr-popup-subtitle {
        margin-top: 4px;
        color: #64748b;
        font-size: 11px;
        line-height: 1.6;
    }

    .dark .dr-popup-subtitle {
        color: #94a3b8;
    }

    .dr-popup-close-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        flex-shrink: 0;
        border: 1px solid #d6dfed;
        border-radius: 6px;
        background: #f3f6fc;
        color: #526987;
        cursor: pointer;
    }

    .dr-popup-close-icon:hover {
        background: #eaf0fa;
    }

    .dark .dr-popup-close-icon {
        background: #17243a;
        border-color: #334155;
        color: #94a3b8;
    }

    .dr-popup-body {
        padding: 18px 20px;
    }

    .dr-popup-message-list {
        display: flex;
        flex-direction: column;
        gap: 9px;
    }

    .dr-popup-message {
        padding: 11px 12px;
        border: 1px solid #d6dfed;
        border-radius: 6px;
        background: #f3f6fc;
        color: #243653;
        font-size: 12px;
        line-height: 1.65;
        overflow-wrap: anywhere;
    }

    .dark .dr-popup-message {
        background: #17243a;
        border-color: #334155;
        color: #e2e8f0;
    }

    .dr-popup-error .dr-popup-message {
        background: #fff0f0;
        border-color: #f2c5c5;
        color: #b42318;
    }

    .dr-popup-warning .dr-popup-message {
        background: #fff8e9;
        border-color: #f0d69c;
        color: #925b0b;
    }

    .dr-popup-success .dr-popup-message {
        background: #edf8f0;
        border-color: #bbdfc5;
        color: #166534;
    }

    .dark .dr-popup-error .dr-popup-message {
        background: #321e25;
        border-color: #71333d;
        color: #fca5a5;
    }

    .dark .dr-popup-warning .dr-popup-message {
        background: #302819;
        border-color: #65502b;
        color: #fcd34d;
    }

    .dark .dr-popup-success .dr-popup-message {
        background: #142d25;
        border-color: #28533d;
        color: #86efac;
    }

    .dr-popup-footer {
        display: flex;
        justify-content: flex-end;
        padding: 14px 20px 20px;
        border-top: 1px solid #e2e8f0;
    }

    .dr-popup-button {
        display: inline-flex;
        min-width: 100px;
        min-height: 38px;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 15px;
        border: 1px solid #1e3a8a;
        border-radius: 6px;
        background: #1e3a8a;
        color: #ffffff;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
    }

    .dr-popup-button:hover {
        background: #172f70;
        border-color: #172f70;
    }

    @media (max-width: 1024px) {
        .disbursement-review .dr-summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 640px) {
        .disbursement-review {
            width: calc(100% + 12px);
            margin-left: -6px;
        }

        .disbursement-review .dr-section,
        .disbursement-review .dr-summary-card {
            padding: 14px;
        }

        .disbursement-review .dr-page-title {
            font-size: 19px;
        }

        .disbursement-review .dr-info-grid,
        .disbursement-review .dr-summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 9px;
        }

        .disbursement-review .dr-summary-item {
            padding: 10px;
        }

        .disbursement-review .dr-info-label {
            font-size: 9px;
        }

        .disbursement-review .dr-info-value {
            font-size: 11px;
        }

        .disbursement-review .dr-info-value.dr-amount {
            font-size: 16px;
        }

        .disbursement-review .dr-amount-value {
            font-size: 21px;
        }

        .disbursement-review .dr-status {
            margin-left: 0;
            padding: 7px 9px;
            font-size: 10px;
        }

        .disbursement-review .dr-history-entry {
            grid-template-columns: 29px minmax(0, 1fr);
            column-gap: 9px;
            padding-bottom: 17px;
        }

        .disbursement-review .dr-history-icon {
            width: 29px;
            height: 29px;
        }

        .disbursement-review .dr-history-marker::after {
            top: 30px;
            bottom: -17px;
        }

        .disbursement-review .dr-history-content {
            padding: 11px;
        }

        .disbursement-review .dr-history-top {
            flex-direction: column;
            align-items: flex-start;
        }

        .dr-popup-root {
            padding: 12px;
        }

        .dr-popup-header {
            padding: 16px;
        }

        .dr-popup-body {
            padding: 15px 16px;
        }

        .dr-popup-footer {
            padding: 12px 16px 16px;
        }
    }

    @media (max-width: 360px) {
        .disbursement-review .dr-summary-item {
            padding: 8px;
        }

        .disbursement-review .dr-info-label {
            font-size: 8px;
        }

        .disbursement-review .dr-info-value {
            font-size: 10px;
        }

        .disbursement-review .dr-summary-grid {
            gap: 7px;
        }
    }
</style>

<div class="disbursement-review mx-auto max-w-7xl space-y-5">

    {{-- Loan application summary --}}
    <section class="dr-card dr-summary-card">
        <div class="dr-section-header">
            <div class="dr-section-icon">
                <i data-lucide="clipboard-list" class="h-4 w-4"></i>
            </div>

            <div>
                <h2 class="dr-section-title">Summary</h2>
            </div>

            <span class="dr-status">
                <span class="dr-status-dot"></span>
                <i data-lucide="check-circle-2" class="h-4 w-4"></i>
                Final approval granted
            </span>
        </div>

        <div class="dr-summary-grid">
            <div class="dr-summary-item">
                <p class="dr-info-label">Application number</p>
                <p class="dr-info-value">{{ $application->application_number ?? '—' }}</p>
            </div>

            <div class="dr-summary-item">
                <p class="dr-info-label">Customer name</p>
                <p class="dr-info-value">{{ $customerName ?: '—' }}</p>
            </div>

            <div class="dr-summary-item">
                <p class="dr-info-label">Customer number</p>
                <p class="dr-info-value">{{ $customer?->customer_number ?? '—' }}</p>
            </div>

            <div class="dr-summary-item">
                <p class="dr-info-label">Loan product</p>
                <p class="dr-info-value">{{ $product?->name ?? '—' }}</p>
            </div>

            <div class="dr-summary-item">
                <p class="dr-info-label">Requested amount</p>
                <p class="dr-info-value">
                    KES {{ number_format((float) $application->requested_amount, 2) }}
                </p>
            </div>

            <div class="dr-summary-item dr-summary-item-highlight">
                <p class="dr-info-label">Approved amount</p>
                <p class="dr-info-value dr-amount">
                    KES {{ number_format((float) $application->approved_amount, 2) }}
                </p>
            </div>

            <div class="dr-summary-item">
                <p class="dr-info-label">Repayment term</p>
                <p class="dr-info-value">
                    {{ $application->approved_term }} {{ strtolower($frequency) }} instalments
                </p>
            </div>

            <div class="dr-summary-item">
                <p class="dr-info-label">Repayment frequency</p>
                <p class="dr-info-value">{{ $frequency }}</p>
            </div>
        </div>

        <div class="dr-summary-footer">
            <div class="flex flex-wrap items-center gap-x-5 gap-y-2">
                <p class="dr-muted text-[11px]">
                    <span class="font-bold" style="color:var(--dr-text)">Branch:</span>
                    {{ $application->branch?->name ?? '—' }}
                </p>

                <p class="dr-muted text-[11px]">
                    <span class="font-bold" style="color:var(--dr-text)">Loan officer:</span>
                    {{ $application->loanOfficer?->name ?? '—' }}
                </p>

                <p class="dr-muted text-[11px]">
                    <span class="font-bold" style="color:var(--dr-text)">Application date:</span>
                    {{ $application->created_at?->format('d M Y') ?? '—' }}
                </p>
            </div>

            @if($application->processing_fee_status === 'paid')
                <span class="dr-pill dr-pill-paid">Processing fee paid</span>
            @else
                <span class="dr-pill dr-pill-unpaid">Processing fee unpaid</span>
            @endif
        </div>
    </section>

    <div class="grid grid-cols-1 items-start gap-5 lg:grid-cols-3">

        {{-- Main information --}}
        <div class="min-w-0 space-y-5 lg:col-span-2">

            {{-- Customer details --}}
            <section class="dr-card dr-section">
                <div class="dr-section-header">
                    <div class="dr-section-icon">
                        <i data-lucide="user-round" class="h-4 w-4"></i>
                    </div>

                    <div>
                        <h2 class="dr-section-title">Customer information</h2>
                        <p class="dr-section-subtitle">Registered borrower details</p>
                    </div>
                </div>

                <div class="dr-info-grid">
                    <div class="dr-info-item">
                        <p class="dr-info-label">Customer name</p>
                        <p class="dr-info-value">{{ $customerName ?: '—' }}</p>
                    </div>

                    <div class="dr-info-item">
                        <p class="dr-info-label">Customer number</p>
                        <p class="dr-info-value">{{ $customer?->customer_number ?? '—' }}</p>
                    </div>

                    <div class="dr-info-item">
                        <p class="dr-info-label">Registered M-Pesa phone</p>
                        <p class="dr-info-value">{{ $registeredPhone }}</p>
                    </div>

                    <div class="dr-info-item">
                        <p class="dr-info-label">National ID / Passport</p>
                        <p class="dr-info-value">
                            {{ $customer?->national_id ?? $customer?->passport_number ?? '—' }}
                        </p>
                    </div>

                    <div class="dr-info-item">
                        <p class="dr-info-label">Branch</p>
                        <p class="dr-info-value">{{ $application->branch?->name ?? '—' }}</p>
                    </div>

                    <div class="dr-info-item">
                        <p class="dr-info-label">Loan officer</p>
                        <p class="dr-info-value">{{ $application->loanOfficer?->name ?? '—' }}</p>
                    </div>
                </div>
            </section>

            {{-- Loan information --}}
            <section class="dr-card dr-section">
                <div class="dr-section-header">
                    <div class="dr-section-icon">
                        <i data-lucide="file-text" class="h-4 w-4"></i>
                    </div>

                    <div>
                        <h2 class="dr-section-title">Approved loan details</h2>
                    </div>
                </div>

                <div class="dr-info-grid">
                    <div class="dr-info-item">
                        <p class="dr-info-label">Loan product</p>
                        <p class="dr-info-value">{{ $product?->name ?? '—' }}</p>
                    </div>

                    <div class="dr-info-item">
                        <p class="dr-info-label">Application number</p>
                        <p class="dr-info-value">{{ $application->application_number ?? '—' }}</p>
                    </div>

                    <div class="dr-info-item">
                        <p class="dr-info-label">Requested amount</p>
                        <p class="dr-info-value">
                            KES {{ number_format((float) $application->requested_amount, 2) }}
                        </p>
                    </div>

                    <div class="dr-info-item">
                        <p class="dr-info-label">Approved amount</p>
                        <p class="dr-info-value dr-amount">
                            KES {{ number_format((float) $application->approved_amount, 2) }}
                        </p>
                    </div>

                    <div class="dr-info-item">
                        <p class="dr-info-label">Repayment frequency</p>
                        <p class="dr-info-value">{{ $frequency }}</p>
                    </div>

                    <div class="dr-info-item">
                        <p class="dr-info-label">Repayment term</p>
                        <p class="dr-info-value">
                            {{ $application->approved_term }} {{ strtolower($frequency) }} instalments
                        </p>
                    </div>

                    <div class="dr-info-item">
                        <p class="dr-info-label">Interest rate</p>
                        <p class="dr-info-value">
                            {{ number_format((float) $application->interest_rate, 2) }}%
                            {{ ucfirst($application->interest_rate_basis ?? '') }}
                        </p>
                    </div>

                    <div class="dr-info-item">
                        <p class="dr-info-label">Interest method</p>
                        <p class="dr-info-value">
                            {{ ucwords(str_replace('_', ' ', $application->interest_method ?? '—')) }}
                        </p>
                    </div>
                </div>
            </section>

            {{-- Processing fee --}}
            <section class="dr-card dr-section">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="dr-section-title">Processing fee verification</h2>
                    </div>

                    @if($application->processing_fee_status === 'paid')
                        <span class="dr-pill dr-pill-paid">Paid</span>
                    @else
                        <span class="dr-pill dr-pill-unpaid">Not paid</span>
                    @endif
                </div>

                <div class="dr-divider mt-4 flex items-center justify-between gap-3 pt-4">
                    <span class="dr-muted text-xs font-semibold">Processing fee</span>
                    <span class="text-sm font-extrabold" style="color:var(--dr-text)">
                        KES {{ number_format((float) $application->processing_fee_amount, 2) }}
                    </span>
                </div>
            </section>

            {{-- Daraja payout review --}}
            <section class="dr-card dr-section">
                <div class="dr-section-header">
                    <div class="dr-section-icon">
                        <i data-lucide="wallet" class="h-4 w-4"></i>
                    </div>

                    <div>
                        <h2 class="dr-section-title">M-Pesa payout review</h2>
                    </div>
                </div>

                @if($hasSuccessfulPayout)
                    <div class="dr-alert dr-alert-success mb-4">
                        <strong>Successful payout recorded.</strong>
                        A successful B2C transaction has been recorded for this application.
                        Another payout or retry should not be initiated.
                    </div>

                @elseif($activePayout)
                    @if($activePayout->status === 'review')
                        <div class="dr-alert dr-alert-warning mb-4">
                            <strong>Awaiting transaction review.</strong>
                            Safaricom's final payment outcome has not been confirmed.
                            Do not retry until the transaction has been reconciled.
                        </div>
                    @else
                        <div class="dr-alert dr-alert-info mb-4">
                            <strong>Payout is {{ ucfirst($activePayout->status) }}.</strong>
                            Wait for Safaricom's final callback before taking further action.
                        </div>
                    @endif

                @elseif($retryablePayouts->isNotEmpty())
                    <div class="dr-alert dr-alert-warning mb-4">
                        <strong>Previous payout failed.</strong>
                        Verify that Safaricom did not release the funds before retrying.
                        Use the retry action below rather than creating a new request.
                    </div>

                @elseif($credentialBlockedPayouts->isNotEmpty())
                    <div class="dr-alert dr-alert-danger mb-4">
                        <strong>Credential or account issue detected.</strong>
                        Check the Daraja credentials and account configuration before
                        attempting another payout.
                    </div>

                @elseif($payoutTransactions->isEmpty())
                    <div class="dr-alert dr-alert-info mb-4">
                        No previous Daraja payout requests have been recorded for this application.
                    </div>
                @endif

                @if($payoutTransactions->isNotEmpty())
                    <div class="space-y-3">
                        @foreach($payoutTransactions as $payout)
                            @php
                                $payoutStatus = strtolower($payout->status ?? 'pending');

                                $statusClasses = match ($payoutStatus) {
                                    'successful' => 'dr-pill-paid',
                                    'failed' => 'dr-pill-unpaid',
                                    default => '',
                                };
                            @endphp

                            <div class="rounded-lg border p-3"
                                 style="border-color:var(--dr-border);background:var(--dr-soft)">

                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="text-xs font-extrabold" style="color:var(--dr-text)">
                                            {{ $payout->local_reference ?? 'Reference unavailable' }}
                                        </p>

                                        <p class="dr-muted mt-1 text-[10px]">
                                            {{ $payout->created_at?->format('d M Y, H:i') ?? '—' }}
                                        </p>
                                    </div>

                                    <span class="dr-pill {{ $statusClasses }}"
                                        @if(in_array($payoutStatus, ['processing', 'pending', 'review'], true))
                                            style="background:var(--dr-warning-bg);color:var(--dr-warning-text);border-color:var(--dr-warning-border)"
                                        @endif>
                                        {{ ucfirst($payoutStatus) }}
                                    </span>
                                </div>

                                <div class="mt-3 grid grid-cols-2 gap-3">
                                    <div>
                                        <p class="dr-info-label">Amount</p>
                                        <p class="dr-info-value">
                                            KES {{ number_format((float) $payout->amount, 2) }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="dr-info-label">Phone number</p>
                                        <p class="dr-info-value">{{ $payout->phone_number ?? '—' }}</p>
                                    </div>

                                    <div>
                                        <p class="dr-info-label">Result code</p>
                                        <p class="dr-info-value">
                                            {{ $payout->result_code ?? 'Awaiting callback' }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="dr-info-label">Safaricom receipt</p>
                                        <p class="dr-info-value">
                                            {{ $payout->provider_receipt ?? 'Not available' }}
                                        </p>
                                    </div>
                                </div>

                                @if($payout->result_description)
                                    <div class="mt-3 rounded-md border p-2"
                                         style="border-color:var(--dr-border);background:var(--dr-surface)">
                                        <p class="dr-info-label">Transaction response</p>
                                        <p class="dr-muted mt-1 text-[11px]">
                                            {{ $payout->result_description }}
                                        </p>
                                    </div>
                                @endif

                                @if(
                                    $payoutStatus === 'failed'
                                    && $canDisburse
                                    && !$activePayout
                                    && !$hasSuccessfulPayout
                                    && !in_array((string) $payout->result_code, $credentialBlockedCodes, true)
                                )
                                    <form method="POST"
                                          action="{{ route('disbursements.retry', $payout) }}"
                                          class="mt-4 space-y-3"
                                          onsubmit="return confirm('Retry this failed M-Pesa payout? First confirm that the previous request did not release funds.');">
                                        @csrf

                                        <div>
                                            <label for="retry_date_{{ $payout->id }}" class="dr-field-label">
                                                First repayment date
                                            </label>

                                            <input type="date"
                                                   id="retry_date_{{ $payout->id }}"
                                                   name="first_payment_date"
                                                   min="{{ now()->toDateString() }}"
                                                   value="{{ old('first_payment_date', now()->toDateString()) }}"
                                                   required
                                                   class="dr-input">
                                        </div>

                                        <button type="submit" class="dr-button dr-button-primary">
                                            <i data-lucide="refresh-cw" class="h-4 w-4"></i>
                                            Retry failed payout
                                        </button>
                                    </form>

                                @elseif(
                                    $payoutStatus === 'failed'
                                    && in_array((string) $payout->result_code, $credentialBlockedCodes, true)
                                )
                                    <div class="dr-alert dr-alert-danger mt-3">
                                        Retry is blocked for this result code.
                                        Resolve the credential or account issue and
                                        reconcile the transaction before proceeding.
                                    </div>

                                @elseif(in_array($payoutStatus, ['pending', 'processing', 'review'], true))
                                    <p class="dr-muted mt-3 text-[10px]">
                                        Retry unavailable while this transaction is unresolved.
                                    </p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            {{-- Approval history --}}
            <section class="dr-card dr-section">
                <div class="dr-section-header">
                    <div class="dr-section-icon">
                        <i data-lucide="history" class="h-4 w-4"></i>
                    </div>

                    <div>
                        <h2 class="dr-section-title">Approval history</h2>
                    </div>
                </div>

                <div class="dr-history-list">
                    @forelse($application->approvals->sortBy('created_at') as $approval)
                        @php
                            $decision = strtolower($approval->decision ?? '');

                            $historyIconClass = match ($decision) {
                                'approved' => 'dr-history-icon-approved',
                                'rejected' => 'dr-history-icon-rejected',
                                default => 'dr-history-icon-pending',
                            };

                            $historyDecisionClass = match ($decision) {
                                'approved' => 'dr-history-decision-approved',
                                'rejected' => 'dr-history-decision-rejected',
                                default => 'dr-history-decision-pending',
                            };

                            $historyIcon = match ($decision) {
                                'approved' => 'check',
                                'rejected' => 'x',
                                default => 'clock',
                            };
                        @endphp

                        <div class="dr-history-entry">
                            <div class="dr-history-marker">
                                <div class="dr-history-icon {{ $historyIconClass }}">
                                    <i data-lucide="{{ $historyIcon }}" class="h-4 w-4"></i>
                                </div>
                            </div>

                            <div class="dr-history-content">
                                <div class="dr-history-top">
                                    <div class="min-w-0">
                                        <p class="dr-history-stage">
                                            {{ ucwords(str_replace('_', ' ', $approval->stage)) }}
                                        </p>
                                    </div>

                                    <span class="dr-history-decision {{ $historyDecisionClass }}">
                                        <i data-lucide="{{ $historyIcon }}" class="h-3 w-3"></i>
                                        {{ ucfirst($approval->decision) }}
                                    </span>
                                </div>

                                <div class="dr-history-meta">
                                    <span class="dr-history-meta-item">
                                        <i data-lucide="user-round"></i>
                                        <span>{{ $approval->approver?->name ?? 'System' }}</span>
                                    </span>

                                    <span class="dr-history-meta-item">
                                        <i data-lucide="calendar-clock"></i>
                                        <span>
                                            {{ $approval->decided_at?->format('d M Y, H:i') ?? '—' }}
                                        </span>
                                    </span>
                                </div>

                                @if($approval->comments)
                                    <div class="dr-history-comment">
                                        <p class="mb-1 text-[9px] font-extrabold uppercase tracking-wider"
                                           style="color:var(--dr-text)">
                                            Approval comments
                                        </p>
                                        {{ $approval->comments }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="dr-history-empty">
                            <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-full border"
                                 style="border-color:var(--dr-border);background:var(--dr-surface);color:var(--dr-muted)">
                                <i data-lucide="history" class="h-5 w-5"></i>
                            </div>

                            <p class="text-xs font-bold" style="color:var(--dr-text)">
                                No approval history available
                            </p>

                            <p class="dr-muted mt-1 text-[11px]">
                                Approval decisions will appear here once they are recorded.
                            </p>
                        </div>
                    @endforelse
                </div>
            </section>

        </div>

        {{-- Disbursement methods --}}
        <aside class="min-w-0 space-y-5 lg:col-span-1">

            {{-- Daraja M-Pesa disbursement --}}
            <section class="dr-card dr-section dr-payment-card lg:sticky lg:top-5">

                <div class="dr-payment-header">
                    <div class="dr-payment-icon">
                        <i data-lucide="smartphone" class="h-4 w-4"></i>
                    </div>

                    <div>
                        <h2 class="dr-payment-title">M-Pesa disbursement</h2>
                        <p class="dr-section-subtitle">Safaricom Daraja B2C</p>
                    </div>
                </div>

                <div class="dr-amount-panel mb-5">
                    <p class="dr-amount-label">Amount to send</p>

                    <p class="dr-amount-value">
                        KES {{ number_format((float) $application->approved_amount, 2) }}
                    </p>

                    <p class="dr-muted mt-2 text-[11px]">
                        To {{ $registeredPhone }}
                    </p>
                </div>

                @if($canStartDarajaPayout)

                    <form method="POST"
                          action="{{ route('disbursements.daraja', $application) }}"
                          class="space-y-4">
                        @csrf

                        <div>
                            <label for="daraja_first_payment_date" class="dr-field-label">
                                First repayment date <span class="text-red-500">*</span>
                            </label>

                            <input type="date"
                                   id="daraja_first_payment_date"
                                   name="first_payment_date"
                                   min="{{ now()->toDateString() }}"
                                   value="{{ old('first_payment_date', now()->toDateString()) }}"
                                   required
                                   class="dr-input">
                        </div>

                        <div class="dr-alert dr-alert-info">
                            Funds will be sent to the customer's registered phone number.
                            The loan and repayment schedule will only be created after
                            Safaricom confirms a successful payout.
                        </div>

                        <div class="dr-alert dr-alert-warning">
                            Do not submit another payout if the request times out or
                            its status is uncertain. Check the Daraja transaction first.
                        </div>

                        <button type="submit"
                                onclick="return confirm('Send KES {{ number_format((float) $application->approved_amount, 2) }} to {{ $registeredPhone }} through Safaricom M-Pesa?');"
                                class="dr-button dr-button-success">
                            <i data-lucide="send" class="h-4 w-4"></i>
                            Send via M-Pesa
                        </button>
                    </form>

                @elseif($hasSuccessfulPayout)

                    <div class="dr-alert dr-alert-success">
                        A successful payout already exists for this application.
                        Another M-Pesa disbursement is blocked.
                    </div>

                @elseif($activePayout)

                    <div class="dr-alert dr-alert-warning">
                        An existing Daraja transaction is {{ $activePayout->status }}.
                        Wait for final confirmation or reconciliation before initiating
                        another payout.
                    </div>

                @elseif($failedPayouts->isNotEmpty())

                    <div class="dr-alert dr-alert-warning">
                        A previous payout failed. Use the retry action in the payout
                        review section instead of creating a new payout request.
                    </div>

                @elseif(!$canDisburse)

                    <div class="dr-alert dr-alert-warning">
                        You can view this application, but you do not have permission
                        to initiate a disbursement.
                    </div>

                @elseif($application->processing_fee_status !== 'paid')

                    <div class="dr-alert dr-alert-danger">
                        M-Pesa disbursement is blocked because the processing fee
                        has not been paid.
                    </div>

                @else

                    <div class="dr-alert dr-alert-danger">
                        The customer does not have a registered phone number.
                        Update the customer record before initiating M-Pesa disbursement.
                    </div>

                @endif
            </section>

            {{-- Manual disbursement --}}
            <section class="dr-card dr-section">

                <div class="dr-section-header">
                    <div class="dr-section-icon">
                        <i data-lucide="banknote" class="h-4 w-4"></i>
                    </div>

                    <div>
                        <h2 class="dr-section-title">Manual disbursement</h2>
                    </div>
                </div>

                <div class="dr-amount-panel mb-5">
                    <p class="dr-amount-label">Approved principal</p>

                    <p class="dr-amount-value">
                        KES {{ number_format((float) $application->approved_amount, 2) }}
                    </p>

                    <p class="dr-muted mt-2 text-[11px]">
                        {{ $application->approved_term }} {{ strtolower($frequency) }} instalments
                    </p>
                </div>

                @if($canUseManual)

                    <form method="POST"
                          action="{{ route('disbursements.store', $application) }}"
                          class="space-y-4">
                        @csrf

                        <div>
                            <label for="manual_first_payment_date" class="dr-field-label">
                                First repayment date <span class="text-red-500">*</span>
                            </label>

                            <input type="date"
                                   id="manual_first_payment_date"
                                   name="first_payment_date"
                                   min="{{ now()->toDateString() }}"
                                   value="{{ old('first_payment_date') }}"
                                   required
                                   class="dr-input">
                        </div>

                        {{-- Custom Alpine dropdown --}}
                        <div
                            class="dr-dropdown"
                            x-data="{
                                open: false,
                                selected: @js($selectedPaymentMethod),
                                options: @js($paymentMethods),
                                choose(value) {
                                    this.selected = value;
                                    this.open = false;
                                },
                                get label() {
                                    return this.options[this.selected] || 'Select disbursement method';
                                }
                            }"
                            x-on:click.outside="open = false"
                            x-on:keydown.escape.stop="open = false"
                        >
                            <label class="dr-field-label" id="payment_method_label">
                                Disbursement method <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="hidden"
                                name="payment_method"
                                x-bind:value="selected"
                                required
                            >

                            <button
                                type="button"
                                class="dr-dropdown-trigger"
                                aria-labelledby="payment_method_label"
                                aria-haspopup="listbox"
                                x-bind:aria-expanded="open.toString()"
                                x-on:click="open = !open"
                                x-on:keydown.arrow-down.prevent="open = true"
                            >
                                <span class="dr-dropdown-trigger-label" x-text="label"></span>

                                <i
                                    data-lucide="chevron-down"
                                    class="dr-dropdown-chevron h-4 w-4"
                                ></i>
                            </button>

                            <div
                                class="dr-dropdown-menu"
                                x-cloak
                                x-show="open"
                                x-transition.origin.top
                                role="listbox"
                                aria-labelledby="payment_method_label"
                            >
                                <template x-for="(optionLabel, optionValue) in options" :key="optionValue">
                                    <button
                                        type="button"
                                        role="option"
                                        class="dr-dropdown-option"
                                        x-bind:class="{ 'is-selected': selected === optionValue }"
                                        x-bind:aria-selected="(selected === optionValue).toString()"
                                        x-on:click="choose(optionValue)"
                                        x-on:keydown.arrow-down.prevent="$el.nextElementSibling?.focus()"
                                        x-on:keydown.arrow-up.prevent="$el.previousElementSibling?.focus()"
                                    >
                                        <span x-text="optionLabel"></span>

                                        <i
                                            data-lucide="check"
                                            class="dr-dropdown-option-check h-4 w-4"
                                            x-show="selected === optionValue"
                                        ></i>
                                    </button>
                                </template>
                            </div>
                        </div>

                        <div>
                            <label for="reference" class="dr-field-label">
                                Transaction reference
                            </label>

                            <input type="text"
                                   id="reference"
                                   name="reference"
                                   value="{{ old('reference') }}"
                                   maxlength="150"
                                   placeholder="M-Pesa or bank reference"
                                   class="dr-input">
                        </div>

                        <div>
                            <label for="notes" class="dr-field-label">
                                Disbursement notes
                            </label>

                            <textarea id="notes"
                                      name="notes"
                                      rows="3"
                                      maxlength="2000"
                                      placeholder="Optional notes..."
                                      class="dr-textarea">{{ old('notes') }}</textarea>
                        </div>

                        <div class="dr-alert dr-alert-warning">
                            Only use this form after funds have actually been released.
                            Do not use it to record a pending Daraja request.
                        </div>

                        <button type="submit"
                                onclick="return confirm('Confirm that the approved loan funds have already been released to the customer?');"
                                class="dr-button dr-button-primary">
                            <i data-lucide="banknote" class="h-4 w-4"></i>
                            Confirm manual disbursement
                        </button>
                    </form>

                @elseif($hasSuccessfulPayout)

                    <div class="dr-alert dr-alert-success">
                        A successful payout already exists. Manual disbursement is blocked.
                    </div>

                @elseif($activePayout)

                    <div class="dr-alert dr-alert-warning">
                        Manual disbursement is blocked while a Daraja transaction
                        remains unresolved.
                    </div>

                @elseif($failedPayouts->isNotEmpty())

                    <div class="dr-alert dr-alert-warning">
                        A previous Daraja payout failed. Review and reconcile it
                        before using manual disbursement.
                    </div>

                @elseif(!$canDisburse)

                    <div class="dr-alert dr-alert-warning">
                        You do not have permission to perform a disbursement.
                    </div>

                @else

                    <div class="dr-alert dr-alert-danger">
                        Disbursement is blocked because the processing fee has not been paid.
                    </div>

                @endif
            </section>

        </aside>
    </div>
</div>

{{-- Flash / validation popup --}}
@if($drFlashOpen)
    <div
        class="dr-popup-root"
        x-data="{
            open: true,
            close() {
                this.open = false;
            }
        }"
        x-cloak
        x-show="open"
        x-transition.opacity
        x-on:keydown.escape.window="close()"
    >
        {{-- Backdrop --}}
        <div
            class="dr-popup-backdrop"
            x-show="open"
            x-transition.opacity
            x-on:click="close()"
        ></div>

        {{-- Modal --}}
        <section
            class="dr-popup-dialog dr-popup-{{ $drFlashType }}"
            role="dialog"
            aria-modal="true"
            aria-labelledby="dr-popup-title"
            aria-describedby="dr-popup-subtitle"
            tabindex="-1"
            x-show="open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-3 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-2 scale-95"
        >
            <div class="dr-popup-header">
                <div class="dr-popup-icon">
                    @if($drFlashType === 'success')
                        <i data-lucide="check-circle-2" class="h-5 w-5"></i>
                    @elseif($drFlashType === 'error')
                        <i data-lucide="x-circle" class="h-5 w-5"></i>
                    @elseif($drFlashType === 'warning')
                        <i data-lucide="alert-triangle" class="h-5 w-5"></i>
                    @else
                        <i data-lucide="info" class="h-5 w-5"></i>
                    @endif
                </div>

                <div class="dr-popup-heading">
                    <h2 id="dr-popup-title" class="dr-popup-title">
                        {{ $drFlashTitle }}
                    </h2>

                    <p id="dr-popup-subtitle" class="dr-popup-subtitle">
                        {{ $drFlashSubtitle }}
                    </p>
                </div>

                <button
                    type="button"
                    class="dr-popup-close-icon"
                    aria-label="Close notification"
                    title="Close notification"
                    x-on:click="close()"
                >
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>

            <div class="dr-popup-body">
                <div class="dr-popup-message-list">
                    @foreach($drFlashMessages as $flashMessage)
                        <div class="dr-popup-message">
                            {{ $flashMessage['message'] }}
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="dr-popup-footer">
                <button
                    type="button"
                    class="dr-popup-button"
                    x-on:click="close()"
                >
                    <i data-lucide="check" class="h-4 w-4"></i>
                    Close
                </button>
            </div>
        </section>
    </div>
@endif

@endsection
