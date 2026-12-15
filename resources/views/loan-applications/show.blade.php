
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
        --las-primary: #1e3a8a;
        --las-primary-hover: #172f70;
        --las-text: #243653;
        --las-muted: #526987;
        --las-border: #d6dfed;
        --las-header: #e4eaf6;
        --las-surface: #f3f6fc;
        --las-card: #ffffff;
        --las-input-bg: #ffffff;
        --las-input-text: #243653;
        --las-focus: #1e3a8a;

        color: var(--las-text);
    }

    .loan-application-show .las-card {
        min-width: 0;
        border: 1px solid var(--las-border);
        border-radius: 8px;
        background: var(--las-card);
    }

    .loan-application-show .las-section-heading {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 17px;
        color: var(--las-text);
        font-size: 14px;
        font-weight: 800;
    }

    .loan-application-show .las-heading-icon {
        display: inline-flex;
        width: 32px;
        height: 32px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--las-border);
        border-radius: 7px;
        background: var(--las-header);
        color: var(--las-primary);
    }

    .loan-application-show .las-label {
        color: var(--las-muted);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .045em;
        text-transform: uppercase;
    }

    .loan-application-show .las-value {
        margin-top: 5px;
        overflow-wrap: anywhere;
        color: var(--las-text);
        font-size: 13px;
        font-weight: 750;
    }

    .loan-application-show .las-detail {
        min-width: 0;
        border: 1px solid var(--las-border);
        border-radius: 8px;
        background: var(--las-surface);
        padding: 12px;
    }

    .loan-application-show .las-stat {
        min-width: 0;
        border: 1px solid var(--las-border);
        border-radius: 8px;
        background: var(--las-card);
        padding: 16px;
    }

    .loan-application-show .las-stat-label {
        color: var(--las-muted);
        font-size: 11px;
        font-weight: 750;
    }

    .loan-application-show .las-stat-value {
        margin-top: 8px;
        overflow-wrap: anywhere;
        color: var(--las-primary);
        font-size: clamp(19px, 2vw, 23px);
        font-weight: 850;
        letter-spacing: -.025em;
    }

    .loan-application-show .las-status {
        display: inline-flex;
        max-width: 100%;
        align-items: center;
        gap: 6px;
        border: 1px solid transparent;
        border-radius: 6px;
        padding: 6px 10px;
        font-size: 10px;
        font-weight: 800;
        line-height: 1.4;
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
        min-height: 40px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: 1px solid var(--las-primary);
        border-radius: 7px;
        background: var(--las-primary);
        padding: 0 16px;
        color: #fff;
        font-size: 12px;
        font-weight: 800;
        transition: background .15s ease, border-color .15s ease;
        cursor: pointer;
    }

    .loan-application-show .las-primary:hover {
        border-color: var(--las-primary-hover);
        background: var(--las-primary-hover);
    }

    .loan-application-show .las-primary:focus-visible {
        outline: 2px solid var(--las-focus);
        outline-offset: 2px;
    }

    .loan-application-show .las-input {
        display: block;
        width: 100%;
        min-height: 42px;
        border: 1px solid var(--las-border);
        border-radius: 7px;
        background: var(--las-input-bg);
        padding: 10px 12px;
        color: var(--las-input-text);
        font-family: inherit;
        font-size: 13px;
        outline: none;
        transition: border-color .15s ease;
    }

    .loan-application-show textarea.las-input {
        min-height: 90px;
        resize: vertical;
    }

    .loan-application-show .las-input::placeholder {
        color: #94a3b8;
    }

    .loan-application-show .las-input:focus {
        border: 2px solid var(--las-focus);
        padding: 9px 11px;
        outline: none;
        box-shadow: none;
    }

    .loan-application-show .las-timeline {
        position: relative;
        border-left: 2px solid var(--las-border);
        padding-left: 17px;
    }

    .loan-application-show .las-timeline-dot {
        position: absolute;
        top: 3px;
        left: -6px;
        width: 10px;
        height: 10px;
        border: 2px solid var(--las-card);
        border-radius: 50%;
        background: var(--las-primary);
        box-shadow: 0 0 0 1px var(--las-primary);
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

    .loan-application-show .las-submit-header {
        border-bottom: 1px solid var(--las-border);
        background: var(--las-surface);
    }

    .loan-application-show .las-submit-heading {
        color: var(--las-primary);
    }

    .loan-application-show .las-muted {
        color: var(--las-muted);
    }

    .loan-application-show .las-divider {
        border-color: var(--las-border);
    }

    .dark .loan-application-show {
        --las-primary: #93b4ff;
        --las-primary-hover: #b2c9ff;
        --las-text: #e2eaf6;
        --las-muted: #a8b8d0;
        --las-border: #34445e;
        --las-header: #172b50;
        --las-surface: #1b2940;
        --las-card: #17243a;
        --las-input-bg: #101d32;
        --las-input-text: #e2eaf6;
        --las-focus: #93b4ff;

        color: var(--las-text);
    }

    .dark .loan-application-show .las-section-heading,
    .dark .loan-application-show .las-value {
        color: var(--las-text);
    }

    .dark .loan-application-show .las-stat-value {
        color: var(--las-primary);
    }

    .dark .loan-application-show .las-input {
        border-color: var(--las-border);
        background: var(--las-input-bg);
        color: var(--las-input-text);
    }

    .dark .loan-application-show .las-input:focus {
        border-color: var(--las-focus);
    }

    .dark .loan-application-show .las-input::placeholder {
        color: #8294ad;
    }

    .dark .loan-application-show .las-timeline {
        border-color: #475a76;
    }

    .dark .loan-application-show .las-timeline-dot {
        border-color: var(--las-card);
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

    .dark .loan-application-show .las-submit-heading {
        color: #bfdbfe;
    }

    @media (max-width: 640px) {
        .loan-application-show .las-stat {
            padding: 14px;
        }

        .loan-application-show .las-card {
            padding: 16px;
        }

        .loan-application-show .las-primary {
            width: 100%;
        }
    }
</style>

<div class="loan-application-show mx-auto max-w-7xl space-y-5">

    {{-- PAGE HEADER --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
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

    {{-- CUSTOMER AND LOAN INFORMATION --}}
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">

        {{-- CUSTOMER INFORMATION --}}
        <section class="las-card p-5">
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
        <section class="las-card p-5">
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
    <section class="las-card p-5">
        <h2 class="las-section-heading">
            <span class="las-heading-icon">
                <i data-lucide="users" class="h-4 w-4"></i>
            </span>
            Guarantors
        </h2>

        @forelse($application->guarantors as $guarantor)
            <div class="flex flex-col gap-3 border-b border-slate-200 py-3 last:border-0 dark:border-slate-700 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex min-w-0 items-start gap-3">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-slate-50 text-blue-800 dark:border-slate-700 dark:bg-slate-800 dark:text-blue-300">
                        <i data-lucide="user-round" class="h-4 w-4"></i>
                    </div>

                    <div class="min-w-0">
                        <p class="text-sm font-extrabold text-slate-800 dark:text-slate-100">
                            {{ $guarantor->full_name }}
                        </p>
                        <p class="mt-1 break-words text-xs text-slate-500 dark:text-slate-400">
                            {{ $guarantor->national_id }} · {{ $guarantor->phone }}
                        </p>
                    </div>
                </div>

                @php
    $guarantorIsActive = strtolower((string) $guarantor->status) === 'active';
@endphp

<span class="inline-flex w-fit rounded-md border px-2.5 py-1 text-[10px] font-extrabold uppercase
    {{ $guarantorIsActive
        ? 'border-green-200 bg-green-50 text-green-800 dark:border-green-900 dark:bg-green-950/40 dark:text-green-300'
        : 'border-slate-200 bg-slate-50 text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300' }}">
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
    <section class="las-card p-5">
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
                            <p class="text-sm font-extrabold text-slate-800 dark:text-slate-100">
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
        <section class="las-card overflow-hidden">
            <div class="las-submit-header px-5 py-4">
                <h2 class="las-submit-heading flex items-center gap-2 text-sm font-extrabold">
                    <i data-lucide="send" class="h-4 w-4"></i>
                    Submit Application
                </h2>

                <p class="mt-1 text-xs leading-relaxed text-slate-600 dark:text-slate-400">
                    Confirm that the application details are correct before sending it to your Branch Manager.
                </p>
            </div>

            <div class="p-5">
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

                    <div class="flex flex-col gap-3 border-t las-divider pt-4 sm:flex-row sm:items-center sm:justify-between">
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
