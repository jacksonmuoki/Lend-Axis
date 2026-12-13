@extends('layouts.app')

@section('title', 'Loan Application Details')

@section('content')
@php
    $canSubmit = in_array($application->status, ['draft', 'returned'], true);

    $statusLabels = [
        'draft' => 'Draft',
        'returned' => 'Returned for Correction',
        'pending_branch_approval' => 'Pending Branch Manager',
        'pending_regional_approval' => 'Pending Regional Manager',
        'pending_super_admin_approval' => 'Pending Super Admin',
        'approved' => 'Fully Approved',
        'rejected' => 'Rejected',
        'disbursed' => 'Disbursed',
    ];

    $status = $statusLabels[$application->status]
        ?? ucfirst(str_replace('_', ' ', $application->status));

    $statusClasses = [
        'draft' => 'las-status-draft',
        'returned' => 'las-status-returned',
        'pending_branch_approval' => 'las-status-pending',
        'pending_regional_approval' => 'las-status-pending',
        'pending_super_admin_approval' => 'las-status-pending',
        'approved' => 'las-status-approved',
        'rejected' => 'las-status-rejected',
        'disbursed' => 'las-status-disbursed',
    ];

    $statusClass = $statusClasses[$application->status] ?? 'las-status-default';

    $money = fn ($value) => 'KES ' . number_format((float) ($value ?? 0), 2);
@endphp

<style>
    .loan-application-show {
        --las-navy: #1e3a8a;
        --las-navy-dark: #172f70;
        --las-border: #dbe3ef;
        color: #1e293b;
    }

    .loan-application-show .las-card {
        border: 1px solid var(--las-border);
        border-radius: 9px;
        background: #fff;
    }

    .loan-application-show .las-section-heading {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 18px;
        color: #172554;
        font-size: 14px;
        font-weight: 850;
    }

    .loan-application-show .las-heading-icon {
        display: inline-flex;
        width: 31px;
        height: 31px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border: 1px solid #dbeafe;
        border-radius: 7px;
        background: #eff4ff;
        color: var(--las-navy);
    }

    .loan-application-show .las-label {
        color: #64748b;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .055em;
        text-transform: uppercase;
    }

    .loan-application-show .las-value {
        margin-top: 5px;
        overflow-wrap: anywhere;
        color: #1e293b;
        font-size: 13px;
        font-weight: 750;
    }

    .loan-application-show .las-detail {
        min-width: 0;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #f8fafc;
        padding: 12px;
    }

    .loan-application-show .las-stat {
        min-width: 0;
        border: 1px solid #dbe3ef;
        border-radius: 9px;
        background: #fff;
        padding: 17px;
    }

    .loan-application-show .las-stat-label {
        color: #64748b;
        font-size: 11px;
        font-weight: 750;
    }

    .loan-application-show .las-stat-value {
        margin-top: 7px;
        overflow-wrap: anywhere;
        color: #172554;
        font-size: 22px;
        font-weight: 900;
        letter-spacing: -.03em;
    }

    .loan-application-show .las-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: 1px solid transparent;
        border-radius: 6px;
        padding: 7px 10px;
        font-size: 11px;
        font-weight: 850;
        line-height: 1.3;
    }

    .loan-application-show .las-status-draft {
        border-color: #cbd5e1;
        background: #f1f5f9;
        color: #475569;
    }

    .loan-application-show .las-status-returned {
        border-color: #fed7aa;
        background: #fff7ed;
        color: #9a3412;
    }

    .loan-application-show .las-status-pending {
        border-color: #bfdbfe;
        background: #eff6ff;
        color: #1d4ed8;
    }

    .loan-application-show .las-status-approved {
        border-color: #bbf7d0;
        background: #f0fdf4;
        color: #166534;
    }

    .loan-application-show .las-status-rejected {
        border-color: #fecaca;
        background: #fef2f2;
        color: #b91c1c;
    }

    .loan-application-show .las-status-disbursed {
        border-color: #c4b5fd;
        background: #f5f3ff;
        color: #6d28d9;
    }

    .loan-application-show .las-status-default {
        border-color: #cbd5e1;
        background: #f8fafc;
        color: #475569;
    }

    .loan-application-show .las-primary {
        display: inline-flex;
        min-height: 42px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: 1px solid var(--las-navy);
        border-radius: 7px;
        background: var(--las-navy);
        padding: 0 17px;
        color: #fff;
        font-size: 12px;
        font-weight: 850;
        transition: background .15s ease;
    }

    .loan-application-show .las-primary:hover {
        background: var(--las-navy-dark);
    }

    .loan-application-show .las-input {
        display: block;
        width: 100%;
        min-height: 44px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        background: #fff;
        padding: 10px 12px;
        color: #1e293b;
        font-size: 13px;
        outline: none;
    }

    .loan-application-show .las-input:focus {
        border: 2px solid var(--las-navy);
        padding: 9px 11px;
        outline: none;
        box-shadow: none;
    }

    .loan-application-show .las-timeline {
        position: relative;
        border-left: 2px solid #cbd5e1;
        padding-left: 17px;
    }

    .loan-application-show .las-timeline-dot {
        position: absolute;
        top: 3px;
        left: -6px;
        width: 10px;
        height: 10px;
        border: 2px solid #fff;
        border-radius: 50%;
        background: var(--las-navy);
        box-shadow: 0 0 0 1px var(--las-navy);
    }

    .loan-application-show .las-alert {
        border-radius: 8px;
        padding: 13px 15px;
        font-size: 12px;
    }

    .loan-application-show .las-alert-success {
        border: 1px solid #bbf7d0;
        background: #f0fdf4;
        color: #166534;
    }

    .loan-application-show .las-alert-error {
        border: 1px solid #fecaca;
        background: #fef2f2;
        color: #991b1b;
    }

    .dark .loan-application-show {
        color: #e2e8f0;
    }

    .dark .loan-application-show .las-card,
    .dark .loan-application-show .las-stat {
        border-color: #334155;
        background: #111c31;
    }

    .dark .loan-application-show .las-section-heading,
    .dark .loan-application-show .las-value,
    .dark .loan-application-show .las-stat-value {
        color: #f1f5f9;
    }

    .dark .loan-application-show .las-label,
    .dark .loan-application-show .las-stat-label {
        color: #94a3b8;
    }

    .dark .loan-application-show .las-detail {
        border-color: #334155;
        background: #17243a;
    }

    .dark .loan-application-show .las-heading-icon {
        border-color: #344b78;
        background: #1e3156;
        color: #bfdbfe;
    }

    .dark .loan-application-show .las-input {
        border-color: #475569;
        background: #0f172a;
        color: #f1f5f9;
    }

    .dark .loan-application-show .las-input:focus {
        border-color: #93b4ff;
    }

    .dark .loan-application-show .las-timeline {
        border-color: #475569;
    }

    .dark .loan-application-show .las-timeline-dot {
        border-color: #111c31;
    }

    .dark .loan-application-show .las-status-draft {
        border-color: #475569;
        background: #1e293b;
        color: #cbd5e1;
    }

    .dark .loan-application-show .las-status-returned {
        border-color: #9a3412;
        background: #431407;
        color: #fed7aa;
    }

    .dark .loan-application-show .las-status-pending {
        border-color: #1e40af;
        background: #172554;
        color: #bfdbfe;
    }

    .dark .loan-application-show .las-status-approved {
        border-color: #166534;
        background: #052e1b;
        color: #bbf7d0;
    }

    .dark .loan-application-show .las-status-rejected {
        border-color: #991b1b;
        background: #450a0a;
        color: #fecaca;
    }

    .dark .loan-application-show .las-status-disbursed {
        border-color: #5b21b6;
        background: #2e1065;
        color: #ddd6fe;
    }

    .dark .loan-application-show .las-status-default {
        border-color: #475569;
        background: #1e293b;
        color: #cbd5e1;
    }

    .dark .loan-application-show .las-alert-success {
        border-color: #166534;
        background: #052e1b;
        color: #bbf7d0;
    }

    .dark .loan-application-show .las-alert-error {
        border-color: #991b1b;
        background: #450a0a;
        color: #fecaca;
    }
</style>

<div class="loan-application-show mx-auto max-w-7xl space-y-6">

    {{-- PAGE HEADER --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div class="flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300">
            <i data-lucide="file-text" class="h-4 w-4 text-blue-700 dark:text-blue-300"></i>
            Application Record
        </div>
    </div>

    {{-- FLASH MESSAGES --}}
    @if(session('success'))
        <div class="las-alert las-alert-success">
            <div class="flex items-start gap-2">
                <i data-lucide="check-circle" class="mt-0.5 h-4 w-4 shrink-0"></i>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="las-alert las-alert-error">
            <div class="mb-2 flex items-center gap-2 font-extrabold">
                <i data-lucide="alert-circle" class="h-4 w-4"></i>
                Please correct the following:
            </div>
            <ul class="list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FINANCIAL SUMMARY --}}
    <div class="grid grid-cols-1 gap-3 md:grid-cols-3">
        <div class="las-stat">
            <div class="flex items-center justify-between gap-3">
                <p class="las-stat-label">Requested Amount</p>
                <span class="las-heading-icon">
                    <i data-lucide="wallet" class="h-4 w-4"></i>
                </span>
            </div>
            <p class="las-stat-value">
                {{ $money($application->requested_amount) }}
            </p>
        </div>

        <div class="las-stat">
            <div class="flex items-center justify-between gap-3">
                <p class="las-stat-label">Processing Fee</p>
                <span class="las-heading-icon">
                    <i data-lucide="receipt" class="h-4 w-4"></i>
                </span>
            </div>
            <p class="las-stat-value">
                {{ $money($application->processing_fee_amount) }}
            </p>
            <p class="mt-2 text-xs font-extrabold text-green-700 dark:text-green-300">
                {{ ucfirst($application->processing_fee_status) }}
            </p>
        </div>

        <div class="las-stat">
            <div class="flex items-center justify-between gap-3">
                <p class="las-stat-label">Repayment Term</p>
                <span class="las-heading-icon">
                    <i data-lucide="calendar-days" class="h-4 w-4"></i>
                </span>
            </div>
            <p class="las-stat-value">
                {{ $application->repayment_term }}
            </p>
            <p class="mt-2 text-xs font-bold text-slate-500 dark:text-slate-400">
                {{ ucfirst($application->repayment_frequency) }}
            </p>
        </div>
    </div>

    {{-- CUSTOMER AND LOAN INFORMATION --}}
    <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">

        {{-- CUSTOMER INFORMATION --}}
        <section class="las-card p-5 sm:p-6">
            <h2 class="las-section-heading">
                <span class="las-heading-icon">
                    <i data-lucide="user-round" class="h-4 w-4"></i>
                </span>
                Customer Information
            </h2>

            <dl class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <div class="las-detail sm:col-span-2">
                    <dt class="las-label">Customer Name</dt>
                    <dd class="las-value">
                        {{ $application->customer?->full_name ?? '—' }}
                    </dd>
                </div>

                <div class="las-detail">
                    <dt class="las-label">Customer Number</dt>
                    <dd class="las-value">
                        {{ $application->customer?->customer_number ?? '—' }}
                    </dd>
                </div>

                <div class="las-detail">
                    <dt class="las-label">National ID</dt>
                    <dd class="las-value">
                        {{ $application->customer?->national_id ?? '—' }}
                    </dd>
                </div>

                <div class="las-detail">
                    <dt class="las-label">Phone</dt>
                    <dd class="las-value">
                        {{ $application->customer?->phone ?? '—' }}
                    </dd>
                </div>

                <div class="las-detail">
                    <dt class="las-label">Branch</dt>
                    <dd class="las-value">
                        {{ $application->branch?->name ?? '—' }}
                    </dd>
                </div>
            </dl>
        </section>

        {{-- LOAN INFORMATION --}}
        <section class="las-card p-5 sm:p-6">
            <h2 class="las-section-heading">
                <span class="las-heading-icon">
                    <i data-lucide="landmark" class="h-4 w-4"></i>
                </span>
                Loan Information
            </h2>

            <dl class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <div class="las-detail sm:col-span-2">
                    <dt class="las-label">Loan Product</dt>
                    <dd class="las-value">
                        {{ $application->product?->name ?? '—' }}
                    </dd>
                </div>

                <div class="las-detail">
                    <dt class="las-label">Interest Rate</dt>
                    <dd class="las-value">
                        {{ number_format((float) $application->interest_rate, 2) }}%
                    </dd>
                </div>

                <div class="las-detail">
                    <dt class="las-label">Interest Method</dt>
                    <dd class="las-value">
                        {{ ucfirst(str_replace('_', ' ', $application->interest_method)) }}
                    </dd>
                </div>

                <div class="las-detail">
                    <dt class="las-label">Loan Officer</dt>
                    <dd class="las-value">
                        {{ $application->loanOfficer?->name ?? '—' }}
                    </dd>
                </div>

                <div class="las-detail">
                    <dt class="las-label">Booked On</dt>
                    <dd class="las-value">
                        {{ $application->created_at?->format('d M Y, h:i A') ?? '—' }}
                    </dd>
                </div>
            </dl>
        </section>
    </div>

    {{-- GUARANTORS --}}
    <section class="las-card p-5 sm:p-6">
        <h2 class="las-section-heading">
            <span class="las-heading-icon">
                <i data-lucide="users" class="h-4 w-4"></i>
            </span>
            Guarantors
        </h2>

        @forelse($application->guarantors as $guarantor)
            <div class="flex flex-col gap-3 border-b border-slate-100 py-3 last:border-0 dark:border-slate-700 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex min-w-0 items-start gap-3">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-blue-100 bg-blue-50 text-blue-800 dark:border-blue-900 dark:bg-blue-950/40 dark:text-blue-300">
                        <i data-lucide="user-round" class="h-4 w-4"></i>
                    </div>

                    <div class="min-w-0">
                        <p class="text-sm font-extrabold text-slate-800 dark:text-white">
                            {{ $guarantor->full_name }}
                        </p>
                        <p class="mt-1 break-words text-xs text-slate-500 dark:text-slate-400">
                            {{ $guarantor->national_id }} · {{ $guarantor->phone }}
                        </p>
                    </div>
                </div>

                <span class="inline-flex w-fit rounded-md border border-green-200 bg-green-50 px-2.5 py-1 text-[10px] font-extrabold uppercase text-green-800 dark:border-green-900 dark:bg-green-950/40 dark:text-green-300">
                    {{ ucfirst($guarantor->status) }}
                </span>
            </div>
        @empty
            <div class="rounded-lg border border-dashed border-slate-300 bg-slate-50 px-4 py-6 text-center text-sm text-slate-500 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-400">
                <i data-lucide="users" class="mx-auto mb-2 h-6 w-6 opacity-50"></i>
                No guarantors attached to this application.
            </div>
        @endforelse
    </section>

    {{-- APPROVAL HISTORY --}}
    <section class="las-card p-5 sm:p-6">
        <h2 class="las-section-heading">
            <span class="las-heading-icon">
                <i data-lucide="history" class="h-4 w-4"></i>
            </span>
            Approval History
        </h2>

        <div class="space-y-5">
            @forelse($application->approvalLogs as $log)
                <div class="las-timeline relative pb-1">
                    <span class="las-timeline-dot"></span>

                    <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <p class="text-sm font-extrabold text-slate-800 dark:text-white">
                                {{ ucfirst(str_replace('_', ' ', $log->action)) }}
                                <span class="font-medium text-slate-400">—</span>
                                {{ ucfirst($log->stage) }}
                            </p>

                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                {{ $log->performedBy?->name ?? 'Unknown user' }}
                                · {{ $log->performed_at?->format('d M Y, h:i A') ?? '—' }}
                            </p>
                        </div>
                    </div>

                    @if($log->comments)
                        <div class="mt-3 rounded-lg border border-slate-200 bg-slate-50 p-3 text-sm leading-relaxed text-slate-600 dark:border-slate-700 dark:bg-slate-900/50 dark:text-slate-300">
                            {{ $log->comments }}
                        </div>
                    @endif
                </div>
            @empty
                <div class="rounded-lg border border-dashed border-slate-300 bg-slate-50 px-4 py-6 text-center text-sm text-slate-500 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-400">
                    <i data-lucide="clock" class="mx-auto mb-2 h-6 w-6 opacity-50"></i>
                    No submission or approval actions recorded yet.
                </div>
            @endforelse
        </div>
    </section>

    {{-- SUBMIT APPLICATION --}}
    @if($canSubmit)
        <section class="las-card overflow-hidden border-blue-200 dark:border-blue-900">
            <div class="border-b border-blue-100 bg-blue-50/70 px-5 py-4 dark:border-blue-900 dark:bg-blue-950/30 sm:px-6">
                <h2 class="flex items-center gap-2 text-sm font-extrabold text-blue-950 dark:text-blue-200">
                    <i data-lucide="send" class="h-4 w-4"></i>
                    Submit Application
                </h2>

                <p class="mt-1 text-xs text-blue-800/80 dark:text-blue-300/80">
                    Confirm that the application details are correct before sending it to your Branch Manager.
                </p>
            </div>

            <div class="p-5 sm:p-6">
                <form
                    method="POST"
                    action="{{ route('loan-applications.submit', $application) }}"
                    class="space-y-4"
                    onsubmit="return confirm('Submit this application to the Branch Manager for approval?')"
                >
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="submission_comments" class="mb-2 block text-xs font-extrabold text-slate-700 dark:text-slate-300">
                            Submission comments
                            <span class="font-medium text-slate-400">(optional)</span>
                        </label>

                        <textarea
                            id="submission_comments"
                            name="comments"
                            rows="3"
                            maxlength="2000"
                            class="las-input"
                            placeholder="Add any relevant information for the reviewer..."
                        ></textarea>
                    </div>

                    <div class="flex flex-col gap-3 border-t border-slate-100 pt-4 dark:border-slate-700 sm:flex-row sm:items-center sm:justify-between">
                        <p class="max-w-xl text-xs leading-relaxed text-slate-500 dark:text-slate-400">
                            Submitting this application will send it into the approval workflow.
                        </p>

                        <button type="submit" class="las-primary">
                            <i data-lucide="send" class="h-4 w-4"></i>
                            Submit for Approval
                        </button>
                    </div>
                </form>
            </div>
        </section>
    @endif

</div>
@endsection