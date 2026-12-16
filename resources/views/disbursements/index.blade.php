@extends('layouts.app')

@section('title', 'Loan Disbursements')

@section('content')

<style>
    .disbursements-page {
        --dp-primary: #1e3a8a;
        --dp-primary-hover: #172f70;
        --dp-text: #1e293b;
        --dp-muted: #64748b;
        --dp-border: #dbe3ef;
        --dp-field-border: #e2e8f0;
        --dp-surface: #ffffff;
        --dp-soft: #f8fafc;
        --dp-icon-bg: #eff4ff;
        --dp-table-head: #e4eaf6;
        --dp-table-row: #f3f6fc;
        --dp-table-alt: #eaf0fa;
        --dp-table-hover: #dce7f8;

        width: 100%;
        color: var(--dp-text);
    }

    .dark .disbursements-page {
        --dp-text: #e2e8f0;
        --dp-muted: #94a3b8;
        --dp-border: #334155;
        --dp-field-border: #354761;
        --dp-surface: #111c31;
        --dp-soft: #17243a;
        --dp-icon-bg: #1e3152;
        --dp-table-head: #172b50;
        --dp-table-row: #1b2940;
        --dp-table-alt: #202f49;
        --dp-table-hover: #2a4063;
    }

    /* Page heading */

    .disbursements-page .dp-heading {
        color: var(--dp-text);
        font-size: 22px;
        line-height: 1.3;
        font-weight: 800;
        letter-spacing: -.025em;
    }

    .disbursements-page .dp-breadcrumb {
        color: var(--dp-primary);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .055em;
        text-transform: uppercase;
    }

    .dark .disbursements-page .dp-breadcrumb {
        color: #93c5fd;
    }

    .disbursements-page .dp-muted {
        color: var(--dp-muted);
    }

    /* Cards */

    .disbursements-page .dp-card {
        min-width: 0;
        overflow: hidden;
        border: 1px solid var(--dp-border);
        border-radius: 9px;
        background: var(--dp-surface);
        box-shadow: none;
    }

    .disbursements-page .dp-summary-card {
        padding: 17px;
    }

    .disbursements-page .dp-summary-icon {
        display: flex;
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--dp-border);
        border-radius: 7px;
        background: var(--dp-icon-bg);
        color: var(--dp-primary);
    }

    .dark .disbursements-page .dp-summary-icon {
        color: #bfdbfe;
    }

    .disbursements-page .dp-summary-label {
        color: var(--dp-muted);
        font-size: 11px;
        font-weight: 700;
    }

    .disbursements-page .dp-summary-value {
        margin-top: 12px;
        color: var(--dp-text);
        font-size: 26px;
        line-height: 1.25;
        font-weight: 800;
        letter-spacing: -.025em;
        overflow-wrap: anywhere;
    }

    .disbursements-page .dp-summary-description {
        margin-top: 5px;
        color: var(--dp-muted);
        font-size: 10px;
        font-weight: 600;
    }

    /* Section headings */

    .disbursements-page .dp-section-header {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 12px;
        padding: 16px 18px;
        border-bottom: 1px solid var(--dp-border);
    }

    .disbursements-page .dp-section-title {
        color: var(--dp-text);
        font-size: 13px;
        font-weight: 800;
    }

    .disbursements-page .dp-section-description {
        margin-top: 4px;
        color: var(--dp-muted);
        font-size: 11px;
    }

    .disbursements-page .dp-section-count {
        display: inline-flex;
        width: fit-content;
        align-items: center;
        padding: 5px 9px;
        border: 1px solid #cbd5e8;
        border-radius: 6px;
        background: #eff4ff;
        color: var(--dp-primary);
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .dark .disbursements-page .dp-section-count {
        border-color: #354b70;
        background: #1e3152;
        color: #bfdbfe;
    }

    /* Tables */

    .disbursements-page .dp-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .disbursements-page .dp-table thead {
        background: var(--dp-table-head);
    }

    .disbursements-page .dp-table th {
        padding: 11px 15px;
        color: #526987;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .045em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .dark .disbursements-page .dp-table th {
        color: #a9bddb;
    }

    .disbursements-page .dp-table tbody {
        background: var(--dp-surface);
    }

    .disbursements-page .dp-table td {
        padding: 12px 15px;
        border-top: 1px solid var(--dp-border);
        color: var(--dp-text);
        font-size: 11px;
        vertical-align: middle;
    }

    .disbursements-page .dp-table tbody tr {
        transition: background .15s ease;
    }

    .disbursements-page .dp-table tbody tr:hover {
        background: var(--dp-table-hover);
    }

    .disbursements-page .dp-cell-primary {
        color: var(--dp-text);
        font-size: 11px;
        font-weight: 800;
    }

    .disbursements-page .dp-cell-secondary {
        margin-top: 4px;
        color: var(--dp-muted);
        font-size: 10px;
        font-weight: 600;
    }

    .disbursements-page .dp-amount {
        color: var(--dp-text);
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* Status */

    .disbursements-page .dp-status {
        display: inline-flex;
        width: fit-content;
        align-items: center;
        gap: 5px;
        padding: 5px 8px;
        border: 1px solid #bbf7d0;
        border-radius: 6px;
        background: #f0fdf4;
        color: #166534;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .dark .disbursements-page .dp-status {
        border-color: #166534;
        background: #052e16;
        color: #86efac;
    }

    /* Buttons */

    .disbursements-page .dp-review-btn {
        display: inline-flex;
        min-height: 33px;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 7px 11px;
        border: 1px solid var(--dp-primary);
        border-radius: 6px;
        background: var(--dp-primary);
        color: #ffffff;
        font-size: 10px;
        font-weight: 800;
        text-decoration: none;
        white-space: nowrap;
        transition: background .15s ease, border-color .15s ease;
    }

    .disbursements-page .dp-review-btn:hover {
        border-color: var(--dp-primary-hover);
        background: var(--dp-primary-hover);
    }

    /* Alerts */

    .disbursements-page .dp-alert {
        padding: 11px 14px;
        border: 1px solid;
        border-radius: 7px;
        font-size: 11px;
        line-height: 1.6;
    }

    .disbursements-page .dp-alert-success {
        border-color: #bbf7d0;
        background: #f0fdf4;
        color: #166534;
    }

    .disbursements-page .dp-alert-error {
        border-color: #fecaca;
        background: #fef2f2;
        color: #b91c1c;
    }

    .disbursements-page .dp-alert-info {
        border-color: #bfdbfe;
        background: #eff6ff;
        color: #1e40af;
    }

    .dark .disbursements-page .dp-alert-success {
        border-color: #166534;
        background: #052e16;
        color: #86efac;
    }

    .dark .disbursements-page .dp-alert-error {
        border-color: #991b1b;
        background: #450a0a;
        color: #fca5a5;
    }

    .dark .disbursements-page .dp-alert-info {
        border-color: #1e40af;
        background: #172554;
        color: #bfdbfe;
    }

    /* Empty states */

    .disbursements-page .dp-empty {
        padding: 38px 20px;
        text-align: center;
    }

    .disbursements-page .dp-empty-icon {
        display: flex;
        width: 48px;
        height: 48px;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        border: 1px solid var(--dp-border);
        border-radius: 8px;
        background: var(--dp-icon-bg);
        color: var(--dp-primary);
    }

    .dark .disbursements-page .dp-empty-icon {
        color: #bfdbfe;
    }

    .disbursements-page .dp-empty-title {
        margin-top: 13px;
        color: var(--dp-text);
        font-size: 12px;
        font-weight: 800;
    }

    .disbursements-page .dp-empty-description {
        max-width: 390px;
        margin: 6px auto 0;
        color: var(--dp-muted);
        font-size: 11px;
        line-height: 1.6;
    }

    /* Pagination */

    .disbursements-page .dp-pagination {
        padding: 13px 17px;
        border-top: 1px solid var(--dp-border);
    }

    .disbursements-page .dp-pagination nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }

    .disbursements-page .dp-pagination svg {
        width: 16px;
        height: 16px;
    }

    .dark .disbursements-page .dp-pagination {
        color: var(--dp-text);
    }

    @media (min-width: 640px) {
        .disbursements-page .dp-section-header {
            flex-direction: row;
            align-items: center;
        }
    }

    @media (max-width: 640px) {
        .disbursements-page .dp-heading {
            font-size: 20px;
        }

        .disbursements-page .dp-summary-value {
            font-size: 24px;
        }

        .disbursements-page .dp-table th,
        .disbursements-page .dp-table td {
            padding: 10px 12px;
        }
    }
</style>

<div class="disbursements-page mx-auto max-w-7xl space-y-5">

    {{-- FLASH MESSAGES --}}
    @if(session('success'))
        <div class="dp-alert dp-alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="dp-alert dp-alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if(session('info'))
        <div class="dp-alert dp-alert-info">
            {{ session('info') }}
        </div>
    @endif
    {{-- APPROVED APPLICATIONS --}}
    <section class="dp-card">

        <div class="dp-section-header">
            <div>
                <h2 class="dp-section-title">
                    Ready for disbursement
                </h2>

                <p class="dp-section-description">
                    Applications that have received final approval.
                </p>
            </div>

            <span class="dp-section-count">
                {{ $approvedApplications->total() }} applications
            </span>
        </div>

        @if($approvedApplications->count())

            <div class="overflow-x-auto">
                <table class="dp-table min-w-full">
                    <thead>
                        <tr>
                            <th class="text-left">Application</th>
                            <th class="text-left">Customer</th>
                            <th class="text-left">Product</th>
                            <th class="text-right">Approved amount</th>
                            <th class="text-center">Term</th>
                            <th class="text-center">Status</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($approvedApplications as $application)
                            <tr>
                                {{-- Application --}}
                                <td class="whitespace-nowrap">
                                    <p class="dp-cell-primary">
                                        {{ $application->application_number }}
                                    </p>

                                    <p class="dp-cell-secondary">
                                        {{ $application->created_at?->format('d M Y') }}
                                    </p>
                                </td>

                                {{-- Customer --}}
                                <td class="whitespace-nowrap">
                                    <p class="dp-cell-primary">
                                        {{ $application->customer?->first_name }}
                                        {{ $application->customer?->last_name }}
                                    </p>

                                    <p class="dp-cell-secondary">
                                        {{ $application->customer?->customer_number ?? '—' }}
                                    </p>
                                </td>

                                {{-- Product --}}
                                <td class="whitespace-nowrap">
                                    <p class="dp-cell-primary font-semibold">
                                        {{ $application->product?->name ?? '—' }}
                                    </p>

                                    <p class="dp-cell-secondary">
                                        {{ ucfirst($application->repayment_frequency) }}
                                    </p>
                                </td>

                                {{-- Approved amount --}}
                                <td class="whitespace-nowrap text-right">
                                    <p class="dp-amount">
                                        KES {{ number_format((float) $application->approved_amount, 2) }}
                                    </p>
                                </td>

                                {{-- Term --}}
                                <td class="whitespace-nowrap text-center">
                                    <span class="font-semibold">
                                        {{ $application->approved_term }}
                                        {{ ucfirst($application->repayment_frequency) }}
                                    </span>
                                </td>

                                {{-- Status --}}
                                <td class="whitespace-nowrap text-center">
                                    <span class="dp-status">
                                        <i data-lucide="check-circle-2" class="h-3 w-3"></i>
                                        Approved
                                    </span>
                                </td>

                                {{-- Action --}}
                                <td class="whitespace-nowrap text-right">
                                    <a href="{{ route('disbursements.show', $application) }}"
                                       class="dp-review-btn">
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
                <div class="dp-empty-icon">
                    <i data-lucide="wallet" class="h-6 w-6"></i>
                </div>

                <h3 class="dp-empty-title">
                    No loans awaiting disbursement
                </h3>
            </div>

        @endif

    </section>

    {{-- DISBURSEMENT HISTORY --}}
    <section class="dp-card">

        <div class="dp-section-header">
            <div>
                <h2 class="dp-section-title">
                    Disbursement history
                </h2>

                <p class="dp-section-description">
                    Recently completed loan disbursements.
                </p>
            </div>
        </div>

        @if($disbursements->count())

            <div class="overflow-x-auto">
                <table class="dp-table min-w-full">
                    <thead>
                        <tr>
                            <th class="text-left">Loan</th>
                            <th class="text-left">Customer</th>
                            <th class="text-right">Amount</th>
                            <th class="text-left">Method</th>
                            <th class="text-left">Disbursed by</th>
                            <th class="text-left">Date</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($disbursements as $disbursement)
                            <tr>
                                {{-- Loan --}}
                                <td class="whitespace-nowrap">
                                    <p class="dp-cell-primary">
                                        {{ $disbursement->loan?->loan_number ?? '—' }}
                                    </p>
                                </td>

                                {{-- Customer --}}
                                <td class="whitespace-nowrap">
                                    <p class="dp-cell-primary font-semibold">
                                        {{ $disbursement->loan?->customer?->first_name }}
                                        {{ $disbursement->loan?->customer?->last_name }}
                                    </p>
                                </td>

                                {{-- Amount --}}
                                <td class="whitespace-nowrap text-right">
                                    <p class="dp-amount">
                                        KES {{ number_format((float) $disbursement->amount, 2) }}
                                    </p>
                                </td>

                                {{-- Method --}}
                                <td class="whitespace-nowrap">
                                    <span class="font-semibold">
                                        {{ strtoupper($disbursement->payment_method) }}
                                    </span>
                                </td>

                                {{-- Disbursed by --}}
                                <td class="whitespace-nowrap">
                                    <span class="font-semibold">
                                        {{ $disbursement->disbursedBy?->name ?? '—' }}
                                    </span>
                                </td>

                                {{-- Date --}}
                                <td class="whitespace-nowrap">
                                    <span class="dp-muted">
                                        {{ $disbursement->disbursed_at?->format('d M Y, H:i') }}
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
                <div class="dp-empty-icon">
                    <i data-lucide="history" class="h-6 w-6"></i>
                </div>

                <h3 class="dp-empty-title">
                    No disbursement records yet
                </h3>

                <p class="dp-empty-description">
                    Completed loan disbursements will appear here.
                </p>
            </div>

        @endif

    </section>

</div>

@endsection