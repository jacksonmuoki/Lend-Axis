
@extends('layouts.app')

@section('title', 'Loan Approvals')

@section('content')

<style>
    /* =========================================
       LENDAXIS - LOAN APPROVALS
       CUSTOMER DIRECTORY NAVY THEME
    ========================================= */

    .loan-approvals-page {
        --la-navy: #1e3a8a;
        --la-navy-dark: #172f70;
        --la-border: #d6dfed;
        --la-muted: #64748b;
        --la-text: #243653;
        --la-surface: #ffffff;
        --la-soft: #f8fafc;

        width: 100%;
        color: var(--la-text);
    }

    .dark .loan-approvals-page {
        --la-border: #354761;
        --la-muted: #94a3b8;
        --la-text: #dbe5f4;
        --la-surface: #1b2940;
        --la-soft: #172b50;
    }

    .loan-approvals-page .la-card {
        background: var(--la-surface);
        border: 1px solid var(--la-border);
        border-radius: 8px;
    }

    .loan-approvals-page .la-heading {
        color: var(--la-text);
        font-size: 23px;
        line-height: 1.3;
        font-weight: 800;
        letter-spacing: -.025em;
    }

    .loan-approvals-page .la-muted {
        color: var(--la-muted);
    }

    /* APPROVAL STAGE */

    .loan-approvals-page .la-stage {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 13px;
        border: 1px solid #bfdbfe;
        border-radius: 8px;
        background: #eff6ff;
        color: #1e40af;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .dark .loan-approvals-page .la-stage {
        background: #172554;
        border-color: #1e40af;
        color: #bfdbfe;
    }

    /* SUMMARY CARDS */

    .loan-approvals-page .la-summary-card {
        min-height: 108px;
        padding: 16px 17px;
        transition: border-color .15s ease;
    }

    .loan-approvals-page .la-summary-card:hover {
        border-color: #94a3b8;
    }

    .loan-approvals-page .la-summary-label {
        color: var(--la-muted);
        font-size: 11px;
        font-weight: 700;
    }

    .loan-approvals-page .la-summary-value {
        margin-top: 12px;
        color: var(--la-text);
        font-size: 26px;
        line-height: 1;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .loan-approvals-page .la-summary-indicator {
        width: 30px;
        height: 3px;
        margin-top: 12px;
        border-radius: 2px;
        background: var(--la-navy);
    }

    /* TABLE HEADER */

    .loan-approvals-page .la-table-heading {
        padding: 13px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        border-bottom: 1px solid var(--la-border);
    }

    .loan-approvals-page .la-table-title {
        font-size: 14px;
        font-weight: 800;
        line-height: 1.4;
        color: var(--la-text);
    }

    .loan-approvals-page .la-table-subtitle {
        margin-top: 3px;
        font-size: 11px;
        color: var(--la-muted);
    }

    .loan-approvals-page .la-record-count {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 11px;
        border: 1px solid var(--la-border);
        border-radius: 8px;
        color: var(--la-muted);
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* CUSTOMER DIRECTORY TABLE COLOURS */

    .loan-approvals-page .la-table-wrap {
        width: 100%;
        overflow-x: auto;
        scrollbar-width: thin;
        scrollbar-color: #b8c7dc #f1f5fb;
    }

    .loan-approvals-page .la-table {
        width: 100%;
        min-width: 1450px;
        table-layout: auto;
        border-collapse: separate;
        border-spacing: 0;
        text-align: left;
        font-size: 12px;
    }

    .loan-approvals-page .la-table thead th {
        padding: 10px 13px;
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

    .loan-approvals-page .la-table tbody tr {
        background: #f3f6fc;
        transition: background .15s ease;
    }

    .loan-approvals-page .la-table tbody tr:nth-child(even) {
        background: #eaf0fa;
    }

    .loan-approvals-page .la-table tbody tr:hover {
        background: #dce7f8;
    }

    .loan-approvals-page .la-table tbody td {
        padding: 8px 13px;
        height: 52px;
        vertical-align: middle;
        border-bottom: 1px solid #d6dfed;
        color: #243653;
        font-size: 11px;
        font-weight: 500;
    }

    .loan-approvals-page .la-table tbody tr:last-child td {
        border-bottom: none;
    }

    .loan-approvals-page .la-table tbody td:first-child {
        color: #1e3a8a;
        font-weight: 800;
    }

    .loan-approvals-page .la-id {
        color: #1e3a8a;
        font-weight: 800;
        white-space: nowrap;
    }

    .loan-approvals-page .la-application-number {
        color: #1e3a8a;
        font-weight: 800;
        white-space: nowrap;
    }

    .loan-approvals-page .la-customer-name {
        color: #172f70;
        font-weight: 800;
    }

    .loan-approvals-page .la-customer-other-names {
        color: #334b70;
        font-weight: 600;
    }

    .loan-approvals-page .la-amount {
        color: #172f70;
        font-weight: 800;
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }

    /* REVIEW BUTTON */

    .loan-approvals-page .la-primary-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 33px;
        padding: 7px 12px;
        border: 1px solid #1e3a8a;
        border-radius: 8px;
        background: #1e3a8a;
        color: #fff;
        font-size: 10px;
        font-weight: 800;
        text-decoration: none;
        white-space: nowrap;
        transition: background .15s ease, border-color .15s ease;
    }

    .loan-approvals-page .la-primary-btn:hover {
        background: #172f70;
        border-color: #172f70;
    }

    /* ALERTS */

    .loan-approvals-page .la-alert {
        padding: 12px 15px;
        border: 1px solid;
        border-radius: 8px;
        font-size: 12px;
    }

    .loan-approvals-page .la-alert-success {
        color: #166534;
        background: #f0fdf4;
        border-color: #bbf7d0;
    }

    .loan-approvals-page .la-alert-error {
        color: #b91c1c;
        background: #fef2f2;
        border-color: #fecaca;
    }

    .dark .loan-approvals-page .la-alert-success {
        color: #86efac;
        background: #052e16;
        border-color: #166534;
    }

    .dark .loan-approvals-page .la-alert-error {
        color: #fca5a5;
        background: #450a0a;
        border-color: #991b1b;
    }

    /* EMPTY STATE */

    .loan-approvals-page .la-empty-icon {
        display: flex;
        width: 54px;
        height: 54px;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        border: 1px solid var(--la-border);
        border-radius: 8px;
        background: var(--la-soft);
        color: var(--la-muted);
    }

    /* PAGINATION */

    .loan-approvals-page .la-pagination {
        border-top: 1px solid var(--la-border);
        padding: 14px 18px;
    }

    .loan-approvals-page .la-pagination nav {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
    }

    .loan-approvals-page .la-pagination a,
    .loan-approvals-page .la-pagination span {
        border-radius: 8px !important;
    }

    /* DARK MODE TABLE */

    .dark .loan-approvals-page .la-table thead th {
        background: #172b50;
        color: #dbeafe;
        border-color: #30496f;
    }

    .dark .loan-approvals-page .la-table tbody tr {
        background: #1b2940;
    }

    .dark .loan-approvals-page .la-table tbody tr:nth-child(even) {
        background: #202f49;
    }

    .dark .loan-approvals-page .la-table tbody tr:hover {
        background: #2a4063;
    }

    .dark .loan-approvals-page .la-table tbody td {
        color: #dbe5f4;
        border-color: #354761;
    }

    .dark .loan-approvals-page .la-table tbody td:first-child,
    .dark .loan-approvals-page .la-id,
    .dark .loan-approvals-page .la-application-number {
        color: #bfdbfe;
    }

    .dark .loan-approvals-page .la-customer-name {
        color: #bfdbfe;
    }

    .dark .loan-approvals-page .la-customer-other-names,
    .dark .loan-approvals-page .la-amount {
        color: #d0dced;
    }

    /* RESPONSIVE */

    @media (max-width: 640px) {
        .loan-approvals-page .la-heading {
            font-size: 20px;
        }

        .loan-approvals-page .la-summary-card {
            min-height: 98px;
        }

        .loan-approvals-page .la-table-heading {
            align-items: flex-start;
            flex-direction: column;
            padding: 12px 13px;
        }
    }
</style>

<div class="loan-approvals-page space-y-5">

    {{-- PAGE HEADER --}}
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h1 class="la-heading">Loan Approvals</h1>
        </div>

        <div class="la-stage">
            <i data-lucide="workflow" class="h-4 w-4"></i>
            <span>Approval Stage:</span>
            <span>{{ ucwords(str_replace('_', ' ', $stage)) }}</span>
        </div>
    </div>

    {{-- FLASH MESSAGES --}}
    @if(session('success'))
        <div class="la-alert la-alert-success flex items-start gap-2">
            <i data-lucide="check-circle" class="mt-0.5 h-4 w-4 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="la-alert la-alert-error">
            <div class="mb-2 flex items-center gap-2 font-bold">
                <i data-lucide="alert-circle" class="h-4 w-4"></i>
                Please review the following errors:
            </div>

            <ul class="list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- APPLICATIONS TABLE --}}
    <div class="la-card overflow-hidden">

        {{-- TABLE HEADER --}}
        <div class="la-table-heading">
            <div>
                <h2 class="la-table-title">Pending Applications</h2>

                <p class="la-table-subtitle">
                    Applications assigned to your approval stage.
                </p>
            </div>

            <div class="la-record-count">
                <i data-lucide="files" class="h-4 w-4"></i>
                {{ number_format($applications->total()) }} applications
            </div>
        </div>

        @if($applications->count())

            <div class="la-table-wrap">
                <table class="la-table">
                    <thead>
                        <tr>
                            <th>Loan ID</th>
                            <th>Application Number</th>
                            <th>Customer ID</th>
                            <th>First Name</th>
                            <th>Other Names</th>
                            <th>Branch</th>
                            <th>Loan Product</th>
                            <th class="text-right">Amount</th>
                            <th>Booked By</th>
                            <th>Date</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($applications as $application)

                            @php
                                $customer = $application->customer;

                                $otherNames = trim(collect([
                                    $customer?->middle_name,
                                    $customer?->last_name,
                                ])->filter(fn ($name) => filled($name))->implode(' '));
                            @endphp

                            <tr>
                                {{-- LOAN ID --}}
                                <td>
                                    <span class="la-id">
                                        #{{ $application->id }}
                                    </span>
                                </td>

                                {{-- APPLICATION NUMBER --}}
                                <td>
                                    <span class="la-application-number">
                                        {{ $application->application_number ?: '—' }}
                                    </span>
                                </td>

                                {{-- CUSTOMER ID --}}
                                <td>
                                    <span class="la-id">
                                        {{ $customer?->customer_number ?: $application->customer_id ?: '—' }}
                                    </span>
                                </td>

                                {{-- FIRST NAME --}}
                                <td>
                                    <span class="la-customer-name">
                                        {{ $customer?->first_name ?: '—' }}
                                    </span>
                                </td>

                                {{-- OTHER NAMES --}}
                                <td>
                                    <span class="la-customer-other-names">
                                        {{ $otherNames !== '' ? $otherNames : '—' }}
                                    </span>
                                </td>

                                {{-- BRANCH --}}
                                <td>
                                    {{ $application->branch?->name ?? 'N/A' }}
                                </td>

                                {{-- LOAN PRODUCT --}}
                                <td>
                                    {{ $application->product?->name ?? 'N/A' }}
                                </td>

                                {{-- AMOUNT --}}
                                <td class="text-right">
                                    <span class="la-amount">
                                        KES {{ number_format((float) $application->requested_amount, 2) }}
                                    </span>
                                </td>

                                {{-- BOOKED BY --}}
                                <td>
                                    {{ $application->loanOfficer?->name ?? 'N/A' }}
                                </td>

                                {{-- DATE --}}
                                <td>
                                    <span class="la-muted whitespace-nowrap">
                                        {{ $application->created_at?->format('d M Y') ?? '—' }}
                                    </span>
                                </td>

                                {{-- ACTION --}}
                                <td class="text-right">
                                    <a
                                        href="{{ route('approvals.show', $application) }}"
                                        class="la-primary-btn"
                                    >
                                        <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                                        Review
                                    </a>
                                </td>
                            </tr>

                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="la-pagination">
                {{ $applications->links() }}
            </div>

        @else

            {{-- EMPTY STATE --}}
            <div class="px-5 py-14 text-center">
                <div class="la-empty-icon">
                    <i data-lucide="clipboard-check" class="h-6 w-6"></i>
                </div>

                <h3 class="mt-4 text-sm font-extrabold"
                    style="color: var(--la-text);">
                    No pending applications
                </h3>

                <p class="la-muted mt-1 text-xs">
                    There are currently no applications awaiting your approval.
                </p>
            </div>

        @endif

    </div>

</div>

@endsection
