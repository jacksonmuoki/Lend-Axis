
@extends('layouts.app')

@section('title', 'Loan Disbursements')

@section('content')

@php
    use Illuminate\Pagination\LengthAwarePaginator;

    $user = auth()->user();

    $canDisburse = $user
        && $user->is_active
        && $user->hasAnyRole(['super_admin', 'accountant'])
        && $user->can('disburse loans');

    $payouts = $payouts ?? new LengthAwarePaginator([], 0, 15);
    $disbursements = $disbursements ?? new LengthAwarePaginator([], 0, 15);

    $processingIds = collect($processingApplicationIds ?? []);
    $reviewIds = collect($reviewApplicationIds ?? []);
    $blockedIds = collect($blockedApplicationIds ?? []);
    $failedIds = collect($failedApplicationIds ?? []);

    $stats = array_merge([
        'pending_count' => $approvedApplications->total(),
        'pending_amount' => null,
        'processing_count' => 0,
        'processing_amount' => null,
        'failed_count' => 0,
        'failed_amount' => null,
        'disbursed_count' => null,
        'disbursed_amount' => null,
    ], $stats ?? []);

    $tab = in_array(request('tab'), ['pending', 'payouts', 'history'], true)
        ? request('tab')
        : 'pending';

    $payoutFilter = in_array(request('status'), [
        'failed', 'processing', 'successful', 'review'
    ], true) ? request('status') : 'all';

    $money = fn ($value) => 'KES ' . number_format((float) $value, 2);

    $tabUrl = fn (string $target) => request()->fullUrlWithQuery([
        'tab' => $target,
        'status' => null,
        'pending_page' => null,
        'payouts_page' => null,
        'history_page' => null,
    ]);

    $statusUrl = fn (string $status) => request()->fullUrlWithQuery([
        'tab' => 'payouts',
        'status' => $status === 'all' ? null : $status,
        'payouts_page' => null,
    ]);

    $reasonHints = [
        '1' => [
            'Insufficient funds',
            'The M-Pesa business account does not have enough balance. Confirm the account balance before retrying.'
        ],
        '2001' => [
            'Invalid initiator credentials',
            'The initiator name or security credential was rejected. Correct the Daraja credentials before making another request.'
        ],
        '8006' => [
            'Security credential locked',
            'The initiator is locked. Contact Safaricom Daraja support to resolve the lock before retrying.'
        ],
        '2006' => [
            'Account not active',
            'The paying account is in an invalid state. Contact Safaricom support.'
        ],
        '2040' => [
            'Customer cannot receive funds',
            'The recipient phone number is not eligible to receive this payment.'
        ],
    ];

    $payoutStatusMeta = [
        'successful' => ['Disbursed', 'dp-pill-success', 'check-circle-2'],
        'failed' => ['Failed', 'dp-pill-danger', 'x-circle'],
        'pending' => ['Pending', 'dp-pill-warning', 'loader'],
        'processing' => ['Processing', 'dp-pill-warning', 'loader'],
        'review' => ['Awaiting review', 'dp-pill-warning', 'alert-circle'],
    ];

    /*
    |--------------------------------------------------------------------------
    | Dismissible Flash / Validation Popup
    |--------------------------------------------------------------------------
    */

    $dpModalMessages = [];
    $dpModalType = 'success';

    if (session('success')) {
        $dpModalType = 'success';
        $dpModalMessages[] = session('success');
    }

    if (session('info')) {
        if (empty($dpModalMessages)) {
            $dpModalType = 'info';
        }

        $dpModalMessages[] = session('info');
    }

    if (session('warning')) {
        $dpModalType = 'warning';
        $dpModalMessages[] = session('warning');
    }

    if (session('error')) {
        $dpModalType = 'error';
        $dpModalMessages[] = session('error');
    }

    if ($errors->any()) {
        $dpModalType = 'error';

        foreach ($errors->all() as $error) {
            $dpModalMessages[] = $error;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Bulk Disbursement Result
    |--------------------------------------------------------------------------
    */

    $bulkResult = session('bulk_result');

    if ($bulkResult) {
        $bulkSubmitted = (int) ($bulkResult['submitted'] ?? 0);
        $bulkFailed = (int) ($bulkResult['failed'] ?? 0);
        $bulkSkipped = (int) ($bulkResult['skipped'] ?? 0);

        $dpModalType = ($bulkFailed > 0 || $bulkSkipped > 0)
            ? 'warning'
            : 'success';

        $dpModalMessages[] =
            "Bulk disbursement submitted: {$bulkSubmitted} sent to M-Pesa, "
            . "{$bulkFailed} could not be submitted, {$bulkSkipped} skipped. "
            . "Check the M-Pesa payouts tab for Safaricom's final results.";

        foreach (($bulkResult['messages'] ?? []) as $message) {
            $dpModalMessages[] = $message;
        }
    }

    $dpModalOpen = count($dpModalMessages) > 0;

    $dpModalMeta = match ($dpModalType) {
        'success' => [
            'title' => 'Operation Successful',
            'subtitle' => 'The system has completed the requested operation.',
            'icon' => 'check',
        ],
        'warning' => [
            'title' => 'Action Requires Attention',
            'subtitle' => 'Review the information below before proceeding.',
            'icon' => 'alert',
        ],
        'info' => [
            'title' => 'Information',
            'subtitle' => 'Please review the information below.',
            'icon' => 'info',
        ],
        default => [
            'title' => 'Unable to Complete Request',
            'subtitle' => 'Review the messages below and correct any issues.',
            'icon' => 'error',
        ],
    };
@endphp

<style>
/* =========================================================
   LENDAXIS - LOAN DISBURSEMENTS
========================================================= */

.disbursements-page {
    --dp-primary:#1e3a8a;
    --dp-primary-hover:#172f70;
    --dp-text:#1e293b;
    --dp-muted:#64748b;
    --dp-border:#dbe3ef;
    --dp-field-border:#cbd6e5;
    --dp-surface:#fff;
    --dp-soft:#f8fafc;
    --dp-icon-bg:#eff4ff;
    --dp-table-head:#e4eaf6;
    --dp-table-hover:#f1f5fb;
    --dp-input:#fff;
    --dp-success-bg:#f0fdf4;
    --dp-success-text:#166534;
    --dp-success-border:#bbf7d0;
    --dp-danger-bg:#fef2f2;
    --dp-danger-text:#b91c1c;
    --dp-danger-border:#fecaca;
    --dp-warning-bg:#fffbeb;
    --dp-warning-text:#92400e;
    --dp-warning-border:#fde68a;
    --dp-info-bg:#eff6ff;
    --dp-info-text:#1e40af;
    --dp-info-border:#bfdbfe;
    width:100%;
    color:var(--dp-text);
    font-family:Inter,ui-sans-serif,system-ui,sans-serif;
}

.dark .disbursements-page {
    --dp-text:#e2e8f0;
    --dp-muted:#94a3b8;
    --dp-border:#334155;
    --dp-field-border:#354761;
    --dp-surface:#111c31;
    --dp-soft:#17243a;
    --dp-icon-bg:#1e3152;
    --dp-table-head:#172b50;
    --dp-table-hover:#1b2940;
    --dp-input:#101b2e;
    --dp-success-bg:#052e16;
    --dp-success-text:#86efac;
    --dp-success-border:#166534;
    --dp-danger-bg:#450a0a;
    --dp-danger-text:#fca5a5;
    --dp-danger-border:#991b1b;
    --dp-warning-bg:#302819;
    --dp-warning-text:#fcd34d;
    --dp-warning-border:#65502b;
    --dp-info-bg:#172554;
    --dp-info-text:#bfdbfe;
    --dp-info-border:#1e40af;
}

.disbursements-page,
.disbursements-page * {
    box-sizing:border-box;
}

.disbursements-page .dp-card {
    min-width:0;
    overflow:hidden;
    border:1px solid var(--dp-border);
    border-radius:9px;
    background:var(--dp-surface);
}

.dp-muted {color:var(--dp-muted)}

.dp-stats {
    display:grid;
    grid-template-columns:repeat(4,minmax(0,1fr));
    gap:14px;
}

.dp-stat {padding:16px}

.dp-stat-top {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:10px;
}

.dp-stat-label {
    color:var(--dp-muted);
    font-size:11px;
    font-weight:700;
}

.dp-stat-icon {
    display:flex;
    width:32px;
    height:32px;
    flex-shrink:0;
    align-items:center;
    justify-content:center;
    border:1px solid var(--dp-border);
    border-radius:7px;
    background:var(--dp-icon-bg);
    color:var(--dp-primary);
}

.dark .dp-stat-icon {color:#bfdbfe}

.dp-stat-icon-danger {
    background:var(--dp-danger-bg);
    border-color:var(--dp-danger-border);
    color:var(--dp-danger-text);
}

.dp-stat-icon-warning {
    background:var(--dp-warning-bg);
    border-color:var(--dp-warning-border);
    color:var(--dp-warning-text);
}

.dp-stat-icon-success {
    background:var(--dp-success-bg);
    border-color:var(--dp-success-border);
    color:var(--dp-success-text);
}

.dp-stat-value {
    margin-top:12px;
    font-size:25px;
    line-height:1.2;
    font-weight:800;
    letter-spacing:-.025em;
    overflow-wrap:anywhere;
}

.dp-stat-note {
    margin-top:5px;
    color:var(--dp-muted);
    font-size:10.5px;
    font-weight:600;
}

.dp-tabs {
    display:flex;
    gap:4px;
    padding:0 14px;
    border-bottom:1px solid var(--dp-border);
    overflow-x:auto;
}

.dp-tab {
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:14px 12px 12px;
    border-bottom:2px solid transparent;
    color:var(--dp-muted);
    font-size:12px;
    font-weight:700;
    text-decoration:none;
    white-space:nowrap;
}

.dp-tab:hover {color:var(--dp-text)}

.dp-tab-active {
    border-bottom-color:var(--dp-primary);
    color:var(--dp-primary);
}

.dark .dp-tab-active {
    border-bottom-color:#93b4ff;
    color:#93b4ff;
}

.dp-tab-count {
    min-width:20px;
    padding:2px 7px;
    border-radius:999px;
    background:var(--dp-icon-bg);
    color:var(--dp-primary);
    font-size:10px;
    font-weight:800;
    text-align:center;
}

.dp-tab-count-danger {
    background:var(--dp-danger-bg);
    color:var(--dp-danger-text);
}

.dp-toolbar,
.dp-bulk {
    display:flex;
    flex-wrap:wrap;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    padding:13px 16px;
    border-bottom:1px solid var(--dp-border);
    background:var(--dp-soft);
}

.dp-toolbar-title {font-size:13px;font-weight:800}
.dp-toolbar-desc {margin-top:3px;color:var(--dp-muted);font-size:11px}
.dp-chips {display:flex;flex-wrap:wrap;gap:6px}

.dp-chip {
    padding:6px 11px;
    border:1px solid var(--dp-border);
    border-radius:6px;
    background:var(--dp-surface);
    color:var(--dp-muted);
    font-size:11px;
    font-weight:700;
    text-decoration:none;
}

.dp-chip-active {
    border-color:var(--dp-primary);
    background:var(--dp-primary);
    color:white;
}

.dp-chip-active:hover {color:white}

.dp-bulk-selection {
    display:flex;
    align-items:center;
    gap:12px;
}

.dp-bulk-count {font-size:12px;font-weight:800}
.dp-bulk-total {margin-top:2px;color:var(--dp-muted);font-size:11px;font-weight:600}

.dp-bulk-controls {
    display:flex;
    flex-wrap:wrap;
    align-items:center;
    gap:10px;
}

.dp-section-header {
    padding:16px 18px;
    border-bottom:1px solid var(--dp-border);
}

.dp-section-title {font-size:13px;font-weight:800}
.dp-section-description {margin-top:4px;color:var(--dp-muted);font-size:11px}

.dp-table {
    width:100%;
    border-collapse:collapse;
    text-align:left;
}

.dp-table thead {background:var(--dp-table-head)}

.dp-table th {
    padding:11px 15px;
    color:#526987;
    font-size:10px;
    font-weight:800;
    letter-spacing:.045em;
    text-transform:uppercase;
    white-space:nowrap;
}

.dark .dp-table th {color:#a9bddb}

.dp-table td {
    padding:12px 15px;
    border-top:1px solid var(--dp-border);
    font-size:11px;
    vertical-align:middle;
}

.dp-table tbody tr:hover {background:var(--dp-table-hover)}

.dp-row-failed {
    background:color-mix(in srgb,var(--dp-danger-bg) 55%,transparent);
}

.dp-cell-primary {font-size:11px;font-weight:800}

.dp-cell-secondary {
    margin-top:4px;
    color:var(--dp-muted);
    font-size:10px;
    font-weight:600;
}

.dp-amount {font-size:11px;font-weight:800;white-space:nowrap}

.dp-check {
    width:16px;
    height:16px;
    accent-color:var(--dp-primary);
    cursor:pointer;
}

.dp-check:disabled {cursor:not-allowed;opacity:.4}

.dp-pill {
    display:inline-flex;
    width:fit-content;
    align-items:center;
    gap:5px;
    padding:5px 8px;
    border:1px solid var(--dp-border);
    border-radius:6px;
    font-size:10px;
    font-weight:800;
    white-space:nowrap;
}

.dp-pill-success {
    border-color:var(--dp-success-border);
    background:var(--dp-success-bg);
    color:var(--dp-success-text);
}

.dp-pill-danger {
    border-color:var(--dp-danger-border);
    background:var(--dp-danger-bg);
    color:var(--dp-danger-text);
}

.dp-pill-warning {
    border-color:var(--dp-warning-border);
    background:var(--dp-warning-bg);
    color:var(--dp-warning-text);
}

.dp-pill-info {
    border-color:var(--dp-info-border);
    background:var(--dp-info-bg);
    color:var(--dp-info-text);
}

.dp-reason {max-width:330px;white-space:normal}
.dp-reason-title {color:var(--dp-danger-text);font-size:11px;font-weight:800}
.dp-reason-text {margin-top:3px;color:var(--dp-muted);font-size:10.5px;line-height:1.55}
.dp-reason-code {margin-top:4px;color:var(--dp-muted);font-size:10px;font-weight:600}

.dp-field-label {
    display:block;
    margin-bottom:5px;
    color:var(--dp-muted);
    font-size:10px;
    font-weight:700;
    letter-spacing:.03em;
    text-transform:uppercase;
}

.dp-input {
    min-height:38px;
    padding:7px 10px;
    border:1px solid var(--dp-field-border);
    border-radius:6px;
    outline:none;
    background:var(--dp-input);
    color:var(--dp-text);
    font-family:inherit;
    font-size:12px;
}

.dp-input:focus {border-color:var(--dp-primary)}

.dp-btn {
    display:inline-flex;
    min-height:33px;
    align-items:center;
    justify-content:center;
    gap:6px;
    padding:7px 12px;
    border:1px solid var(--dp-primary);
    border-radius:6px;
    background:var(--dp-primary);
    color:#fff;
    font-family:inherit;
    font-size:11px;
    font-weight:800;
    text-decoration:none;
    white-space:nowrap;
    cursor:pointer;
}

.dp-btn:hover:not(:disabled) {
    border-color:var(--dp-primary-hover);
    background:var(--dp-primary-hover);
}

.dp-btn:disabled {cursor:not-allowed;opacity:.45}

.dp-btn-success {
    border-color:#15803d;
    background:#15803d;
}

.dp-btn-success:hover:not(:disabled) {
    border-color:#166534;
    background:#166534;
}

.dp-btn-outline {
    border-color:var(--dp-field-border);
    background:var(--dp-surface);
    color:var(--dp-text);
}

.dp-btn-outline:hover:not(:disabled) {
    border-color:var(--dp-primary);
    background:var(--dp-icon-bg);
}

.dp-btn-retry {
    border-color:var(--dp-danger-border);
    background:var(--dp-surface);
    color:var(--dp-danger-text);
}

.dp-btn-retry:hover:not(:disabled) {
    border-color:var(--dp-danger-text);
    background:var(--dp-danger-bg);
}

.dp-actions {
    display:inline-flex;
    align-items:center;
    justify-content:flex-end;
    gap:7px;
}

.dp-alert {
    padding:11px 14px;
    border:1px solid;
    border-radius:7px;
    font-size:11px;
    line-height:1.6;
}

.dp-alert-success {
    border-color:var(--dp-success-border);
    background:var(--dp-success-bg);
    color:var(--dp-success-text);
}

.dp-alert-error {
    border-color:var(--dp-danger-border);
    background:var(--dp-danger-bg);
    color:var(--dp-danger-text);
}

.dp-alert-info {
    border-color:var(--dp-info-border);
    background:var(--dp-info-bg);
    color:var(--dp-info-text);
}

.dp-alert-warning {
    border-color:var(--dp-warning-border);
    background:var(--dp-warning-bg);
    color:var(--dp-warning-text);
}

.dp-batch-list {
    margin-top:8px;
    padding-left:16px;
    list-style:disc;
}

.dp-empty {
    padding:40px 20px;
    text-align:center;
}

.dp-empty-icon {
    display:flex;
    width:48px;
    height:48px;
    align-items:center;
    justify-content:center;
    margin:0 auto;
    border:1px solid var(--dp-border);
    border-radius:8px;
    background:var(--dp-icon-bg);
    color:var(--dp-primary);
}

.dp-empty-title {margin-top:13px;font-size:12px;font-weight:800}

.dp-empty-description {
    max-width:390px;
    margin:6px auto 0;
    color:var(--dp-muted);
    font-size:11px;
    line-height:1.6;
}

.dp-pagination {
    padding:13px 17px;
    border-top:1px solid var(--dp-border);
}

.dp-pagination nav {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:10px;
}

.dp-pagination svg {width:16px;height:16px}

/* =========================================================
   DISMISSIBLE FLASH / VALIDATION POPUP
========================================================= */

.dp-flash-overlay {
    position:fixed;
    inset:0;
    z-index:99999;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:20px;
    background:rgba(15,23,42,.58);
    backdrop-filter:blur(3px);
    -webkit-backdrop-filter:blur(3px);
}

.dp-flash-overlay[x-cloak] {
    display:none !important;
}

.dp-flash-modal {
    width:100%;
    max-width:450px;
    max-height:calc(100vh - 40px);
    overflow-y:auto;
    border:1px solid #d6dfed;
    border-radius:10px;
    background:#fff;
    color:#243653;
    box-shadow:0 18px 55px rgba(15,23,42,.22);
}

.dark .dp-flash-modal {
    border-color:#34445e;
    background:#172338;
    color:#e2eaf7;
}

.dp-flash-header {
    display:flex;
    align-items:flex-start;
    gap:13px;
    padding:20px 20px 15px;
}

.dp-flash-icon {
    display:flex;
    width:42px;
    height:42px;
    flex:0 0 42px;
    align-items:center;
    justify-content:center;
    border-radius:8px;
    font-size:17px;
}

.dp-flash-success .dp-flash-icon {
    background:#e5f5eb;
    color:#187343;
}

.dp-flash-error .dp-flash-icon {
    background:#fee9e9;
    color:#b42318;
}

.dp-flash-warning .dp-flash-icon {
    background:#fff4dc;
    color:#95600c;
}

.dp-flash-info .dp-flash-icon {
    background:#e7efff;
    color:#2454a6;
}

.dark .dp-flash-success .dp-flash-icon {
    background:#173c2d;
    color:#86d9a9;
}

.dark .dp-flash-error .dp-flash-icon {
    background:#4b2227;
    color:#fca5a5;
}

.dark .dp-flash-warning .dp-flash-icon {
    background:#493819;
    color:#f5ca72;
}

.dark .dp-flash-info .dp-flash-icon {
    background:#1c345b;
    color:#9bbcff;
}

.dp-flash-heading-wrap {
    min-width:0;
    flex:1;
}

.dp-flash-title {
    margin:0;
    font-size:15px;
    line-height:1.4;
    font-weight:750;
    color:#1e293b;
}

.dark .dp-flash-title {color:#e2eaf7}

.dp-flash-subtitle {
    margin:5px 0 0;
    color:#64748b;
    font-size:11px;
    line-height:1.6;
}

.dark .dp-flash-subtitle {color:#9aacc6}

.dp-flash-dismiss {
    display:inline-flex;
    width:30px;
    height:30px;
    flex:0 0 30px;
    align-items:center;
    justify-content:center;
    margin:-5px -5px 0 0;
    border:0;
    border-radius:6px;
    background:transparent;
    color:#64748b;
    cursor:pointer;
    transition:background .15s ease,color .15s ease;
}

.dp-flash-dismiss:hover {
    background:#f1f5f9;
    color:#1e293b;
}

.dark .dp-flash-dismiss:hover {
    background:#263650;
    color:#fff;
}

.dp-flash-content {
    padding:0 20px 18px;
}

.dp-flash-list {
    display:flex;
    flex-direction:column;
    gap:8px;
    margin:0;
    padding:0;
    list-style:none;
}

.dp-flash-message {
    padding:10px 12px;
    border:1px solid #e2e8f0;
    border-radius:6px;
    background:#f8fafc;
    color:#334155;
    font-size:12px;
    line-height:1.65;
    overflow-wrap:anywhere;
}

.dp-flash-success .dp-flash-message {
    border-color:#c8e8d4;
    background:#f0faf4;
    color:#17633b;
}

.dp-flash-error .dp-flash-message {
    border-color:#f3cccc;
    background:#fff5f5;
    color:#9f2525;
}

.dp-flash-warning .dp-flash-message {
    border-color:#fde68a;
    background:#fffbeb;
    color:#92400e;
}

.dp-flash-info .dp-flash-message {
    border-color:#bfdbfe;
    background:#eff6ff;
    color:#1e40af;
}

.dark .dp-flash-message {
    border-color:#34445e;
    background:#202e45;
    color:#d5dfef;
}

.dark .dp-flash-success .dp-flash-message {
    border-color:#285640;
    background:#173c2d;
    color:#b3ebc9;
}

.dark .dp-flash-error .dp-flash-message {
    border-color:#63343a;
    background:#4b2227;
    color:#fecaca;
}

.dark .dp-flash-warning .dp-flash-message {
    border-color:#65502b;
    background:#302819;
    color:#fcd34d;
}

.dark .dp-flash-info .dp-flash-message {
    border-color:#1e40af;
    background:#172554;
    color:#bfdbfe;
}

.dp-flash-footer {
    display:flex;
    justify-content:flex-end;
    padding:14px 20px 18px;
    border-top:1px solid #e2e8f0;
}

.dark .dp-flash-footer {border-color:#34445e}

.dp-flash-close {
    display:inline-flex;
    min-height:36px;
    align-items:center;
    justify-content:center;
    gap:7px;
    padding:8px 17px;
    border:1px solid #1e3a8a;
    border-radius:6px;
    background:#1e3a8a;
    color:#fff;
    font-size:11px;
    font-weight:750;
    cursor:pointer;
    transition:background .15s ease,border-color .15s ease;
}

.dp-flash-close:hover {
    border-color:#172f70;
    background:#172f70;
}

.dp-flash-success .dp-flash-close {
    border-color:#187343;
    background:#187343;
}

.dp-flash-success .dp-flash-close:hover {
    border-color:#125b34;
    background:#125b34;
}

.dp-flash-error .dp-flash-close {
    border-color:#b42318;
    background:#b42318;
}

.dp-flash-error .dp-flash-close:hover {
    border-color:#921d14;
    background:#921d14;
}

.dp-flash-warning .dp-flash-close {
    border-color:#95600c;
    background:#95600c;
}

.dp-flash-warning .dp-flash-close:hover {
    border-color:#754a08;
    background:#754a08;
}

@media(max-width:1024px) {
    .dp-stats {grid-template-columns:repeat(2,minmax(0,1fr))}
}

@media(max-width:640px) {
    .dp-stat-value {font-size:21px}
    .dp-table th,.dp-table td {padding:10px 12px}
    .dp-bulk-controls {width:100%}
    .dp-bulk-controls .dp-btn {width:100%}

    .dp-flash-overlay {padding:14px}
    .dp-flash-modal {max-height:calc(100vh - 28px)}
    .dp-flash-header {padding:17px 16px 13px}
    .dp-flash-content {padding:0 16px 15px}
    .dp-flash-footer {padding:12px 16px 15px}
}
</style>

<div class="disbursements-page mx-auto max-w-7xl space-y-5">

    {{-- MAIN PANEL --}}
    <section class="dp-card">

        {{-- TABS --}}
        <nav class="dp-tabs" aria-label="Disbursement views">

            <a href="{{ $tabUrl('pending') }}"
               class="dp-tab {{ $tab === 'pending' ? 'dp-tab-active' : '' }}">
                Pending disbursement
                <span class="dp-tab-count">{{ $stats['pending_count'] }}</span>
            </a>

            <a href="{{ $tabUrl('payouts') }}"
               class="dp-tab {{ $tab === 'payouts' ? 'dp-tab-active' : '' }}">
                M-Pesa payouts
                @if($stats['failed_count'] > 0)
                    <span class="dp-tab-count dp-tab-count-danger">
                        {{ $stats['failed_count'] }} failed
                    </span>
                @endif
            </a>

            <a href="{{ $tabUrl('history') }}"
               class="dp-tab {{ $tab === 'history' ? 'dp-tab-active' : '' }}">
                Disbursement history
            </a>

        </nav>

        {{-- PENDING DISBURSEMENT --}}
        @if($tab === 'pending')

            @if(!$canDisburse)
                <div class="dp-alert dp-alert-warning" style="margin:14px 16px 0">
                    You can view approved loans, but you do not have permission to initiate disbursements.
                </div>
            @endif

            @if($approvedApplications->count())

                @if($canDisburse)
                    <form method="POST"
                          action="{{ route('disbursements.bulk') }}"
                          id="bulk-form"
                          class="dp-bulk">
                        @csrf

                        <div class="dp-bulk-selection">
                            <div>
                                <p class="dp-bulk-count" id="bulk-count">0 loans selected</p>
                                <p class="dp-bulk-total" id="bulk-total">KES 0.00 to send via M-Pesa</p>
                            </div>
                        </div>

                        <div class="dp-bulk-controls">
                            <button type="submit"
                                    id="bulk-submit"
                                    class="dp-btn dp-btn-success"
                                    disabled>
                                <i data-lucide="send" class="h-3.5 w-3.5"></i>
                                Disburse selected
                            </button>
                        </div>
                    </form>
                @endif

                <div class="overflow-x-auto">
                    <table class="dp-table min-w-full">
                        <thead>
                            <tr>
                                @if($canDisburse)
                                    <th style="width:42px">
                                        <input type="checkbox"
                                               id="select-all"
                                               class="dp-check"
                                               aria-label="Select all eligible loans">
                                    </th>
                                @endif
                                <th>Application</th>
                                <th>Customer</th>
                                <th>Product</th>
                                <th class="text-right">Approved amount</th>
                                <th class="text-center">Term</th>
                                <th class="text-center">Readiness</th>
                                <th class="text-right">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($approvedApplications as $application)
                                @php
                                    $customer = $application->customer;
                                    $noPhone = blank($customer?->phone);
                                    $feeUnpaid = $application->processing_fee_status !== 'paid';

                                    $inFlight = $processingIds->contains($application->id);
                                    $inReview = $reviewIds->contains($application->id);
                                    $hadFailure = $failedIds->contains($application->id);

                                    $eligible = $canDisburse
                                        && !$noPhone
                                        && !$feeUnpaid
                                        && !$inFlight
                                        && !$inReview
                                        && !$blockedIds->contains($application->id);

                                    if ($inReview) {
                                        $readiness = ['Awaiting review', 'dp-pill-warning', 'alert-circle'];
                                    } elseif ($inFlight) {
                                        $readiness = ['Payout processing', 'dp-pill-warning', 'loader'];
                                    } elseif ($feeUnpaid) {
                                        $readiness = ['Fee unpaid', 'dp-pill-danger', 'alert-circle'];
                                    } elseif ($noPhone) {
                                        $readiness = ['No phone number', 'dp-pill-danger', 'phone-off'];
                                    } else {
                                        $readiness = ['Ready', 'dp-pill-success', 'check-circle-2'];
                                    }
                                @endphp

                                <tr>
                                    @if($canDisburse)
                                        <td>
                                            <input type="checkbox"
                                                   name="application_ids[]"
                                                   value="{{ $application->id }}"
                                                   form="bulk-form"
                                                   class="dp-check js-row-check"
                                                   data-amount="{{ (float) $application->approved_amount }}"
                                                   aria-label="Select {{ $application->application_number }}"
                                                   {{ $eligible ? '' : 'disabled' }}>
                                        </td>
                                    @endif

                                    <td class="whitespace-nowrap">
                                        <p class="dp-cell-primary">{{ $application->application_number }}</p>
                                        <p class="dp-cell-secondary">{{ $application->created_at?->format('d M Y') }}</p>
                                    </td>

                                    <td class="whitespace-nowrap">
                                        <p class="dp-cell-primary">
                                            {{ trim(($customer?->first_name ?? '') . ' ' . ($customer?->last_name ?? '')) ?: '—' }}
                                        </p>
                                        <p class="dp-cell-secondary">
                                            {{ $customer?->customer_number ?? '—' }}
                                            @if(!$noPhone)
                                                · {{ $customer->phone }}
                                            @endif
                                        </p>
                                    </td>

                                    <td class="whitespace-nowrap">
                                        <p class="dp-cell-primary">{{ $application->product?->name ?? '—' }}</p>
                                        <p class="dp-cell-secondary">{{ ucfirst($application->repayment_frequency) }}</p>
                                    </td>

                                    <td class="whitespace-nowrap text-right">
                                        <p class="dp-amount">{{ $money($application->approved_amount) }}</p>
                                    </td>

                                    <td class="whitespace-nowrap text-center">
                                        <span class="font-semibold">
                                            {{ $application->approved_term }}
                                            {{ ucfirst($application->repayment_frequency) }}
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap text-center">
                                        <span class="dp-pill {{ $readiness[1] }}">
                                            <i data-lucide="{{ $readiness[2] }}" class="h-3 w-3"></i>
                                            {{ $readiness[0] }}
                                        </span>

                                        @if($hadFailure && !$inFlight && !$inReview)
                                            <p class="dp-cell-secondary">
                                                <a href="{{ $statusUrl('failed') }}"
                                                   style="color:var(--dp-danger-text);font-weight:700">
                                                    Previous payout failed
                                                </a>
                                            </p>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap text-right">
                                        <a href="{{ route('disbursements.show', $application) }}"
                                           class="dp-btn">
                                            Review
                                            <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="dp-pagination">
                    {{ $approvedApplications->links() }}
                </div>

            @else

                <div class="dp-empty">
                    <div class="dp-empty-icon"><i data-lucide="wallet" class="h-6 w-6"></i></div>
                    <h3 class="dp-empty-title">No loans awaiting disbursement</h3>
                    <p class="dp-empty-description">
                        Loans that receive final approval will appear here, ready to disburse.
                    </p>
                </div>

            @endif
        @endif

        {{-- M-PESA PAYOUTS --}}
        @if($tab === 'payouts')

            <div class="dp-toolbar">
                <div>
                    <h2 class="dp-toolbar-title">M-Pesa payout status</h2>
                    <p class="dp-toolbar-desc">
                        Every payout sent to Safaricom, with the result and the reason for any failure.
                    </p>
                </div>

                <div class="dp-chips">
                    @foreach([
                        'all' => 'All',
                        'failed' => 'Failed',
                        'processing' => 'Processing',
                        'successful' => 'Disbursed',
                        'review' => 'Review'
                    ] as $key => $label)
                        <a href="{{ $statusUrl($key) }}"
                           class="dp-chip {{ $payoutFilter === $key ? 'dp-chip-active' : '' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            </div>

            @if($payouts->count())

                <div class="overflow-x-auto">
                    <table class="dp-table min-w-full">
                        <thead>
                            <tr>
                                <th>Loan application</th>
                                <th>Customer</th>
                                <th class="text-right">Amount</th>
                                <th class="text-center">Status</th>
                                <th>Result / reason</th>
                                <th>Attempted</th>
                                <th class="text-right">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($payouts as $payout)
                                @php
                                    $application = $payout->loanApplication;
                                    $customer = $application?->customer;
                                    $status = $payout->status ?? 'pending';

                                    $meta = $payoutStatusMeta[$status]
                                        ?? $payoutStatusMeta['pending'];

                                    $code = (string) ($payout->result_code ?? '');
                                    $hint = $reasonHints[$code] ?? null;

                                    $receipt = $payout->provider_receipt ?? null;

                                    $credentialIssue = in_array($code, ['2001', '8006'], true);

                                    $canRetry = $canDisburse
                                        && $status === 'failed'
                                        && !$credentialIssue
                                        && $application
                                        && !$blockedIds->contains($application->id);
                                @endphp

                                <tr class="{{ $status === 'failed' ? 'dp-row-failed' : '' }}">

                                    <td class="whitespace-nowrap">
                                        <p class="dp-cell-primary">
                                            {{ $application?->application_number ?? '—' }}
                                        </p>
                                        <p class="dp-cell-secondary">
                                            {{ $application?->product?->name ?? '—' }}
                                        </p>
                                    </td>

                                    <td class="whitespace-nowrap">
                                        <p class="dp-cell-primary">
                                            {{ trim(($customer?->first_name ?? '') . ' ' . ($customer?->last_name ?? '')) ?: '—' }}
                                        </p>
                                        <p class="dp-cell-secondary">
                                            {{ $payout->phone_number ?? $customer?->phone ?? '—' }}
                                        </p>
                                    </td>

                                    <td class="whitespace-nowrap text-right">
                                        <p class="dp-amount">{{ $money($payout->amount) }}</p>
                                    </td>

                                    <td class="whitespace-nowrap text-center">
                                        <span class="dp-pill {{ $meta[1] }}">
                                            <i data-lucide="{{ $meta[2] }}" class="h-3 w-3"></i>
                                            {{ $meta[0] }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="dp-reason">

                                            @if($status === 'failed')

                                                <p class="dp-reason-title">
                                                    {{ $hint[0] ?? 'Payout failed' }}
                                                </p>

                                                <p class="dp-reason-text">
                                                    {{ $hint[1] ?? ($payout->result_description ?: 'Safaricom did not give a reason for this failure.') }}
                                                </p>

                                                <p class="dp-reason-code">
                                                    @if($code !== '')
                                                        Code {{ $code }} ·
                                                    @endif
                                                    {{ $payout->result_description ?: 'No description returned' }}
                                                </p>

                                                @if($credentialIssue)
                                                    <p class="dp-reason-text" style="color:var(--dp-danger-text);font-weight:700">
                                                        Retry disabled until the credential issue is resolved.
                                                    </p>
                                                @endif

                                            @elseif($status === 'successful')

                                                <p class="dp-cell-primary">Sent successfully</p>

                                                @if($receipt)
                                                    <p class="dp-reason-code">
                                                        M-Pesa receipt {{ $receipt }}
                                                    </p>
                                                @endif

                                            @elseif($status === 'review')

                                                <p class="dp-cell-primary">Awaiting reconciliation</p>
                                                <p class="dp-reason-text">
                                                    {{ $payout->result_description ?: 'This transaction requires verification. Do not send another payout until it has been reconciled.' }}
                                                </p>

                                            @else

                                                <p class="dp-cell-primary">
                                                    {{ $status === 'pending' ? 'Waiting to be submitted' : 'Waiting for Safaricom' }}
                                                </p>
                                                <p class="dp-reason-text">
                                                    Do not send this again. The result will update here when Safaricom responds.
                                                </p>

                                            @endif

                                        </div>
                                    </td>

                                    <td class="whitespace-nowrap">
                                        <p class="dp-cell-primary" style="font-weight:600">
                                            {{ $payout->created_at?->format('d M Y') }}
                                        </p>
                                        <p class="dp-cell-secondary">
                                            {{ $payout->created_at?->format('H:i') }}
                                        </p>
                                    </td>

                                    <td class="whitespace-nowrap text-right">
                                        <div class="dp-actions">

                                            @if($canRetry)
                                                <form method="POST"
                                                      action="{{ route('disbursements.retry', $payout) }}"
                                                      onsubmit="return confirm('Retry sending {{ $money($payout->amount) }} to {{ $payout->phone_number ?? $customer?->phone ?? 'this customer' }} through M-Pesa? Only proceed if the previous payout is confirmed failed.');">
                                                    @csrf

                                                    <button type="submit" class="dp-btn dp-btn-retry">
                                                        <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
                                                        Retry
                                                    </button>
                                                </form>
                                            @endif

                                            @if($application)
                                                <a href="{{ route('disbursements.show', $application) }}"
                                                   class="dp-btn dp-btn-outline">
                                                    View
                                                </a>
                                            @endif

                                        </div>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="dp-pagination">
                    {{ $payouts->links() }}
                </div>

            @else

                <div class="dp-empty">
                    <div class="dp-empty-icon"><i data-lucide="smartphone" class="h-6 w-6"></i></div>

                    <h3 class="dp-empty-title">
                        @if($payoutFilter === 'failed')
                            No failed payouts
                        @elseif($payoutFilter === 'processing')
                            No payouts are processing
                        @elseif($payoutFilter === 'successful')
                            No successful payouts yet
                        @elseif($payoutFilter === 'review')
                            No payouts awaiting review
                        @else
                            No M-Pesa payouts yet
                        @endif
                    </h3>

                    <p class="dp-empty-description">
                        Payouts sent through M-Pesa will appear here with their result.
                    </p>
                </div>

            @endif

        @endif

        {{-- DISBURSEMENT HISTORY --}}
        @if($tab === 'history')

            <div class="dp-toolbar">
                <div>
                    <h2 class="dp-toolbar-title">Disbursement history</h2>
                    <p class="dp-toolbar-desc">
                        Completed loan disbursements, newest first.
                    </p>
                </div>
            </div>

            @if($disbursements->count())

                <div class="overflow-x-auto">
                    <table class="dp-table min-w-full">
                        <thead>
                            <tr>
                                <th>Loan</th>
                                <th>Customer</th>
                                <th class="text-right">Amount</th>
                                <th>Method</th>
                                <th>Reference</th>
                                <th>Disbursed by</th>
                                <th>Date</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($disbursements as $disbursement)
                                <tr>
                                    <td class="whitespace-nowrap">
                                        <p class="dp-cell-primary">
                                            {{ $disbursement->loan?->loan_number ?? '—' }}
                                        </p>
                                    </td>

                                    <td class="whitespace-nowrap">
                                        <p class="dp-cell-primary">
                                            {{ trim(($disbursement->loan?->customer?->first_name ?? '') . ' ' . ($disbursement->loan?->customer?->last_name ?? '')) ?: '—' }}
                                        </p>
                                    </td>

                                    <td class="whitespace-nowrap text-right">
                                        <p class="dp-amount">{{ $money($disbursement->amount) }}</p>
                                    </td>

                                    <td class="whitespace-nowrap">
                                        <span class="dp-pill dp-pill-info">
                                            {{ strtoupper($disbursement->payment_method ?? '—') }}
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap">
                                        <span class="dp-muted">
                                            {{ $disbursement->reference ?? '—' }}
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap">
                                        <span class="font-semibold">
                                            {{ $disbursement->disbursedBy?->name ?? '—' }}
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap">
                                        <span class="dp-muted">
                                            {{ $disbursement->disbursed_at?->format('d M Y, H:i') ?? '—' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="dp-pagination">
                    {{ $disbursements->links() }}
                </div>

            @else

                <div class="dp-empty">
                    <div class="dp-empty-icon"><i data-lucide="history" class="h-6 w-6"></i></div>
                    <h3 class="dp-empty-title">No disbursement records yet</h3>
                    <p class="dp-empty-description">
                        Completed loan disbursements will appear here.
                    </p>
                </div>

            @endif
        @endif

    </section>
</div>

{{-- =========================================================
     DISMISSIBLE FLASH / VALIDATION POPUP
========================================================= --}}

@if($dpModalOpen)

    <div
        x-data="{ open: true }"
        x-cloak
        x-show="open"
        x-transition.opacity.duration.200ms
        @keydown.escape.window="open = false"
        @click.self="open = false"
        class="dp-flash-overlay"
        role="presentation"
    >

        <div
            x-show="open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-2 scale-95"
            class="dp-flash-modal dp-flash-{{ $dpModalType }}"
            role="dialog"
            aria-modal="true"
            aria-labelledby="dp-flash-title"
            @click.stop
        >

            <div class="dp-flash-header">

                <div class="dp-flash-icon">
                    @if($dpModalType === 'success')
                        <i class="fa-solid fa-check"></i>
                    @elseif($dpModalType === 'warning')
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    @elseif($dpModalType === 'info')
                        <i class="fa-solid fa-circle-info"></i>
                    @else
                        <i class="fa-solid fa-exclamation"></i>
                    @endif
                </div>

                <div class="dp-flash-heading-wrap">

                    <h2 id="dp-flash-title" class="dp-flash-title">
                        {{ $dpModalMeta['title'] }}
                    </h2>

                    <p class="dp-flash-subtitle">
                        {{ $dpModalMeta['subtitle'] }}
                    </p>

                </div>

                <button
                    type="button"
                    class="dp-flash-dismiss"
                    @click="open = false"
                    aria-label="Close notification"
                    title="Close"
                >
                    <i class="fa-solid fa-xmark"></i>
                </button>

            </div>

            <div class="dp-flash-content">

                <ul class="dp-flash-list">

                    @foreach($dpModalMessages as $message)

                        <li class="dp-flash-message">
                            {{ $message }}
                        </li>

                    @endforeach

                </ul>

            </div>

            <div class="dp-flash-footer">

                <button
                    type="button"
                    class="dp-flash-close"
                    @click="open = false"
                >
                    <i class="fa-solid fa-check"></i>
                    Close
                </button>

            </div>

        </div>

    </div>

@endif

{{-- BULK SELECTION --}}
<script>
(function () {
    var form = document.getElementById('bulk-form');

    if (!form) return;

    var selectAll = document.getElementById('select-all');
    var rows = Array.prototype.slice.call(
        document.querySelectorAll('.js-row-check')
    );

    var countEl = document.getElementById('bulk-count');
    var totalEl = document.getElementById('bulk-total');
    var submitBtn = document.getElementById('bulk-submit');

    function money(value) {
        return 'KES ' + value.toLocaleString('en-KE', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function update() {
        var selected = rows.filter(function (row) {
            return row.checked && !row.disabled;
        });

        var total = selected.reduce(function (sum, row) {
            return sum + (parseFloat(row.dataset.amount) || 0);
        }, 0);

        countEl.textContent = selected.length +
            (selected.length === 1 ? ' loan selected' : ' loans selected');

        totalEl.textContent = money(total) + ' to send via M-Pesa';

        submitBtn.disabled = selected.length === 0;

        if (selectAll) {
            var eligible = rows.filter(function (row) {
                return !row.disabled;
            });

            selectAll.checked =
                eligible.length > 0 && selected.length === eligible.length;

            selectAll.indeterminate =
                selected.length > 0 && selected.length < eligible.length;

            selectAll.disabled = eligible.length === 0;
        }
    }

    if (selectAll) {
        selectAll.addEventListener('change', function () {
            rows.forEach(function (row) {
                if (!row.disabled) {
                    row.checked = selectAll.checked;
                }
            });

            update();
        });
    }

    rows.forEach(function (row) {
        row.addEventListener('change', update);
    });

    form.addEventListener('submit', function (event) {
        var selected = rows.filter(function (row) {
            return row.checked && !row.disabled;
        });

        var total = selected.reduce(function (sum, row) {
            return sum + (parseFloat(row.dataset.amount) || 0);
        }, 0);

        if (selected.length === 0) {
            event.preventDefault();
            return;
        }

        var confirmed = window.confirm(
            'Send ' + money(total) + ' to ' + selected.length +
            (selected.length === 1 ? ' customer' : ' customers') +
            ' through Safaricom M-Pesa?\n\n' +
            'Do not submit again if a request times out. ' +
            'Check the M-Pesa payouts tab first.'
        );

        if (!confirmed) {
            event.preventDefault();
            return;
        }

        submitBtn.disabled = true;
        submitBtn.textContent = 'Submitting...';
    });

    update();
})();
</script>

@endsection
