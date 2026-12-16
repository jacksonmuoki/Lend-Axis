@extends('layouts.app')

@section('title', 'M-Pesa Transactions')
@section('page-title', 'M-Pesa Transactions')
@section('page-description', 'Collections, disbursements and payment reconciliation')

@section('content')

@php
    $money = fn ($amount) => 'KES ' . number_format((float) $amount, 2);

    $statusStyles = [
        'successful' => 'success',
        'pending' => 'info',
        'received' => 'info',
        'failed' => 'danger',
    ];

    $postingStyles = [
        'posted' => 'success',
        'unmatched' => 'warning',
        'pending' => 'info',
        'failed' => 'danger',
        'reversed' => 'muted',
    ];

    $summaryCards = [
        ['label' => 'Total Transactions', 'value' => $stats['total'], 'filter' => 'all', 'type' => 'default'],
        ['label' => 'Successful', 'value' => $stats['successful'], 'filter' => 'successful', 'type' => 'success'],
        ['label' => 'Suspense', 'value' => $stats['suspense'], 'filter' => 'suspense', 'type' => 'warning'],
        ['label' => 'Pending', 'value' => $stats['pending'], 'filter' => 'pending', 'type' => 'info'],
        ['label' => 'Posted', 'value' => $stats['posted'], 'filter' => 'posted', 'type' => 'success'],
        ['label' => 'Failed', 'value' => $stats['failed'], 'filter' => 'failed', 'type' => 'danger'],
        ['label' => 'Reversed', 'value' => $stats['reversed'], 'filter' => 'reversed', 'type' => 'muted'],
    ];
@endphp

<style>
    /* =========================================================
       LENDAXIS M-PESA TRANSACTIONS
    ========================================================= */

    .mpesa-page {
        --mp-primary: #1e3a8a;
        --mp-primary-hover: #172f70;
        --mp-text: #243653;
        --mp-heading: #172b4d;
        --mp-muted: #718096;
        --mp-border: #d6dfed;
        --mp-surface: #ffffff;
        --mp-background: #f3f6fc;
        --mp-header: #e4eaf6;
        --mp-row-hover: #f3f6fc;
        --mp-input: #ffffff;

        width: 100%;
        color: var(--mp-text);
        font-size: 13px;
    }

    .mpesa-page,
    .mpesa-page * {
        box-sizing: border-box;
    }

    .mpesa-page .mp-card {
        background: var(--mp-surface);
        border: 1px solid var(--mp-border);
        border-radius: 8px;
    }

    /* SUMMARY */

    .mpesa-page .mp-summary-grid {
        display: grid;
        grid-template-columns: repeat(7, minmax(0, 1fr));
        gap: 10px;
    }

    .mpesa-page .mp-summary-card {
        display: block;
        min-width: 0;
        padding: 12px 13px;
        text-decoration: none;
        background: var(--mp-surface);
        border: 1px solid var(--mp-border);
        border-radius: 8px;
        transition: border-color .15s ease, background .15s ease;
    }

    .mpesa-page .mp-summary-card:hover {
        border-color: var(--mp-primary);
        background: var(--mp-background);
    }

    .mpesa-page .mp-summary-label {
        color: var(--mp-muted);
        font-size: 11px;
        font-weight: 600;
        line-height: 1.4;
    }

    .mpesa-page .mp-summary-value {
        margin-top: 7px;
        color: var(--mp-heading);
        font-size: 21px;
        font-weight: 800;
        line-height: 1.2;
        font-variant-numeric: tabular-nums;
    }

    .mpesa-page .mp-summary-indicator {
        width: 25px;
        height: 3px;
        margin-top: 9px;
        border-radius: 2px;
        background: var(--mp-primary);
    }

    .mpesa-page .mp-summary-card[data-type="success"] .mp-summary-indicator {
        background: #15803d;
    }

    .mpesa-page .mp-summary-card[data-type="warning"] .mp-summary-indicator {
        background: #d97706;
    }

    .mpesa-page .mp-summary-card[data-type="info"] .mp-summary-indicator {
        background: #2563eb;
    }

    .mpesa-page .mp-summary-card[data-type="danger"] .mp-summary-indicator {
        background: #dc2626;
    }

    .mpesa-page .mp-summary-card[data-type="muted"] .mp-summary-indicator {
        background: #94a3b8;
    }

    /* COLLECTION TOTAL */

    .mpesa-page .mp-collection-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
        padding: 17px 18px;
    }

    .mpesa-page .mp-section-label {
        color: var(--mp-muted);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .07em;
        text-transform: uppercase;
    }

    .mpesa-page .mp-collection-value {
        margin-top: 5px;
        color: var(--mp-heading);
        font-size: 24px;
        font-weight: 800;
        line-height: 1.3;
        font-variant-numeric: tabular-nums;
    }

    .mpesa-page .mp-collection-note {
        color: var(--mp-muted);
        font-size: 11px;
    }

    /* COMBINED FILTER AND REGISTER CARD */

    .mpesa-page .mp-register {
        overflow: hidden;
    }

    .mpesa-page .mp-filter-section {
        padding: 16px;
        border-bottom: 1px solid var(--mp-border);
    }

    .mpesa-page .mp-filter-heading {
        margin-bottom: 13px;
        color: var(--mp-heading);
        font-size: 13px;
        font-weight: 800;
    }

    .mpesa-page .mp-filter-grid {
        display: grid;
        grid-template-columns: minmax(220px, 2fr) repeat(4, minmax(120px, 1fr));
        gap: 12px;
    }

    .mpesa-page .mp-field label {
        display: block;
        margin-bottom: 6px;
        color: var(--mp-text);
        font-size: 11px;
        font-weight: 700;
    }

    .mpesa-page .mp-control {
        display: block;
        width: 100%;
        height: 39px;
        padding: 0 10px;
        color: var(--mp-text);
        background: var(--mp-input);
        border: 1px solid var(--mp-border);
        border-radius: 6px;
        outline: none;
        font-family: inherit;
        font-size: 12px;
        transition: border-color .15s ease;
    }

    .mpesa-page .mp-control:focus {
        border-color: var(--mp-primary);
        outline: none;
        box-shadow: none;
    }

    .mpesa-page .mp-control::placeholder {
        color: #94a3b8;
    }

    .mpesa-page .mp-filter-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-top: 15px;
        padding-top: 13px;
        border-top: 1px solid var(--mp-border);
    }

    .mpesa-page .mp-filter-buttons {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .mpesa-page .mp-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 36px;
        padding: 0 15px;
        border: 1px solid transparent;
        border-radius: 6px;
        font-family: inherit;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease;
    }

    .mpesa-page .mp-button-primary {
        color: #fff;
        background: var(--mp-primary);
        border-color: var(--mp-primary);
    }

    .mpesa-page .mp-button-primary:hover {
        background: var(--mp-primary-hover);
        border-color: var(--mp-primary-hover);
    }

    .mpesa-page .mp-button-secondary {
        color: var(--mp-text);
        background: var(--mp-surface);
        border-color: var(--mp-border);
    }

    .mpesa-page .mp-button-secondary:hover {
        background: var(--mp-background);
    }

    /* REGISTER HEADER */

    .mpesa-page .mp-register-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        padding: 14px 16px;
        border-bottom: 1px solid var(--mp-border);
    }

    .mpesa-page .mp-register-title {
        color: var(--mp-heading);
        font-size: 13px;
        font-weight: 800;
    }

    .mpesa-page .mp-register-description {
        margin-top: 3px;
        color: var(--mp-muted);
        font-size: 11px;
    }

    .mpesa-page .mp-register-meta {
        color: var(--mp-muted);
        font-size: 11px;
    }

    /* TABLE */

    .mpesa-page .mp-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .mpesa-page .mp-table {
        width: 100%;
        min-width: 1500px;
        border-collapse: collapse;
        font-size: 11px;
        text-align: left;
    }

    .mpesa-page .mp-table thead {
        color: #344968;
        background: var(--mp-header);
    }

    .mpesa-page .mp-table th {
        padding: 11px 10px;
        border-bottom: 1px solid var(--mp-border);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .025em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .mpesa-page .mp-table td {
        padding: 10px;
        color: var(--mp-text);
        border-bottom: 1px solid var(--mp-border);
        vertical-align: middle;
    }

    .mpesa-page .mp-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .mpesa-page .mp-table tbody tr:hover {
        background: var(--mp-row-hover);
    }

    .mpesa-page .mp-table .mp-nowrap {
        white-space: nowrap;
    }

    .mpesa-page .mp-table .mp-amount {
        text-align: right;
        font-weight: 800;
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }

    .mpesa-page .mp-customer-number {
        display: block;
        margin-top: 3px;
        color: var(--mp-muted);
        font-size: 10px;
    }

    .mpesa-page .mp-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 4px 8px;
        border-radius: 5px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .mpesa-page .mp-badge-success {
        color: #166534;
        background: #dcfce7;
    }

    .mpesa-page .mp-badge-info {
        color: #1e40af;
        background: #dbeafe;
    }

    .mpesa-page .mp-badge-warning {
        color: #92400e;
        background: #fef3c7;
    }

    .mpesa-page .mp-badge-danger {
        color: #991b1b;
        background: #fee2e2;
    }

    .mpesa-page .mp-badge-muted {
        color: #475569;
        background: #e2e8f0;
    }

    .mpesa-page .mp-unmatched {
        color: #b45309;
        font-weight: 700;
    }

    .mpesa-page .mp-view-link {
        display: inline-flex;
        align-items: center;
        color: var(--mp-primary);
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
        white-space: nowrap;
    }

    .mpesa-page .mp-view-link:hover {
        color: var(--mp-primary-hover);
        text-decoration: underline;
    }

    .mpesa-page .mp-empty {
        padding: 45px 15px !important;
        color: var(--mp-muted) !important;
        text-align: center;
        font-size: 12px;
    }

    .mpesa-page .mp-pagination {
        padding: 13px 16px;
        border-top: 1px solid var(--mp-border);
    }

    .mpesa-page .mp-pagination nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    /* DARK MODE */

    html.dark .mpesa-page,
    .dark .mpesa-page {
        --mp-primary: #60a5fa;
        --mp-primary-hover: #93c5fd;
        --mp-text: #d4deed;
        --mp-heading: #edf3fc;
        --mp-muted: #94a3b8;
        --mp-border: #334155;
        --mp-surface: #172338;
        --mp-background: #111c30;
        --mp-header: #202f49;
        --mp-row-hover: #1d2c44;
        --mp-input: #111c30;
    }

    html.dark .mpesa-page .mp-table thead,
    .dark .mpesa-page .mp-table thead {
        color: #dbeafe;
    }

    html.dark .mpesa-page .mp-badge-success,
    .dark .mpesa-page .mp-badge-success {
        color: #86efac;
        background: #14532d;
    }

    html.dark .mpesa-page .mp-badge-info,
    .dark .mpesa-page .mp-badge-info {
        color: #93c5fd;
        background: #1e3a5f;
    }

    html.dark .mpesa-page .mp-badge-warning,
    .dark .mpesa-page .mp-badge-warning {
        color: #fcd34d;
        background: #713f12;
    }

    html.dark .mpesa-page .mp-badge-danger,
    .dark .mpesa-page .mp-badge-danger {
        color: #fca5a5;
        background: #7f1d1d;
    }

    html.dark .mpesa-page .mp-badge-muted,
    .dark .mpesa-page .mp-badge-muted {
        color: #cbd5e1;
        background: #334155;
    }

    html.dark .mpesa-page .mp-unmatched,
    .dark .mpesa-page .mp-unmatched {
        color: #fbbf24;
    }

    html.dark .mpesa-page .mp-view-link,
    .dark .mpesa-page .mp-view-link {
        color: #93c5fd;
    }

    html.dark .mpesa-page .mp-view-link:hover,
    .dark .mpesa-page .mp-view-link:hover {
        color: #bfdbfe;
    }

    html.dark .mpesa-page .mp-summary-card:hover,
    .dark .mpesa-page .mp-summary-card:hover {
        background: #202f49;
    }

    /* RESPONSIVE */

    @media (max-width: 1200px) {
        .mpesa-page .mp-summary-grid {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }

        .mpesa-page .mp-filter-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 700px) {
        .mpesa-page .mp-summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
        }

        .mpesa-page .mp-summary-card {
            padding: 11px;
        }

        .mpesa-page .mp-summary-value {
            font-size: 19px;
        }

        .mpesa-page .mp-filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .mpesa-page .mp-search-field {
            grid-column: 1 / -1;
        }

        .mpesa-page .mp-collection-card {
            align-items: flex-start;
            flex-direction: column;
        }

        .mpesa-page .mp-filter-actions {
            align-items: stretch;
            flex-direction: column;
        }

        .mpesa-page .mp-filter-buttons {
            display: flex;
            width: 100%;
        }

        .mpesa-page .mp-filter-buttons .mp-button {
            flex: 1;
        }

        .mpesa-page .mp-register-header {
            align-items: flex-start;
            flex-direction: column;
        }
    }

    @media (max-width: 380px) {
        .mpesa-page .mp-filter-grid {
            grid-template-columns: 1fr;
        }

        .mpesa-page .mp-search-field {
            grid-column: auto;
        }
    }
</style>

<div class="mpesa-page space-y-4">

    {{-- SUMMARY CARDS --}}
    <div class="mp-summary-grid">
        @foreach ($summaryCards as $card)
            <a href="{{ route('mpesa-transactions.index', ['status' => $card['filter']]) }}"
               class="mp-summary-card"
               data-type="{{ $card['type'] }}">
                <div class="mp-summary-label">{{ $card['label'] }}</div>
                <div class="mp-summary-value">{{ number_format($card['value']) }}</div>
                <div class="mp-summary-indicator"></div>
            </a>
        @endforeach
    </div>

    {{-- COLLECTION TOTAL --}}
    <div class="mp-card mp-collection-card">
        <div>
            <div class="mp-section-label">
                Successful M-Pesa Collections
            </div>
            <div class="mp-collection-value">
                {{ $money($stats['collections']) }}
            </div>
        </div>

        <div class="mp-collection-note">
            All recorded successful collection transactions
        </div>
    </div>

    {{-- COMBINED FILTER AND TRANSACTION REGISTER --}}
    <div class="mp-card mp-register">

        {{-- FILTER SECTION --}}
        <div class="mp-filter-section">

            <div class="mp-filter-heading">Filter Transactions</div>

            <form method="GET" action="{{ route('mpesa-transactions.index') }}">

                <div class="mp-filter-grid">

                    <div class="mp-field mp-search-field">
                        <label for="mp-search">Search transactions</label>
                        <input
                            type="text"
                            id="mp-search"
                            name="search"
                            value="{{ $filters['search'] ?? '' }}"
                            placeholder="Receipt, customer, phone, loan..."
                            class="mp-control">
                    </div>

                    <div class="mp-field">
                        <label for="mp-status">Status</label>
                        <select id="mp-status" name="status" class="mp-control">
                            @foreach ([
                                'all' => 'All statuses',
                                'successful' => 'Successful',
                                'suspense' => 'Suspense / Unmatched',
                                'pending' => 'Pending',
                                'posted' => 'Posted',
                                'failed' => 'Failed',
                                'reversed' => 'Reversed',
                            ] as $value => $label)
                                <option value="{{ $value }}" @selected(($filters['status'] ?? 'all') === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mp-field">
                        <label for="mp-direction">Direction</label>
                        <select id="mp-direction" name="direction" class="mp-control">
                            <option value="all" @selected(($filters['direction'] ?? 'all') === 'all')>All directions</option>
                            <option value="collection" @selected(($filters['direction'] ?? '') === 'collection')>Collections</option>
                            <option value="disbursement" @selected(($filters['direction'] ?? '') === 'disbursement')>Disbursements</option>
                        </select>
                    </div>

                    <div class="mp-field">
                        <label for="mp-from">From</label>
                        <input
                            type="date"
                            id="mp-from"
                            name="from"
                            value="{{ $filters['from'] ?? '' }}"
                            class="mp-control">
                    </div>

                    <div class="mp-field">
                        <label for="mp-to">To</label>
                        <input
                            type="date"
                            id="mp-to"
                            name="to"
                            value="{{ $filters['to'] ?? '' }}"
                            class="mp-control">
                    </div>

                </div>

                <div class="mp-filter-actions">
                    <div class="mp-filter-buttons">
                        <button type="submit" class="mp-button mp-button-primary">
                            Apply Filters
                        </button>

                        <a href="{{ route('mpesa-transactions.index') }}"
                           class="mp-button mp-button-secondary">
                            Reset
                        </a>
                    </div>
                </div>

            </form>
        </div>

        {{-- TRANSACTION REGISTER HEADER --}}
        <div class="mp-register-header">
            <div>
                <div class="mp-register-title">Transaction Register</div>
                <div class="mp-register-description">
                    {{ number_format($transactions->total()) }} records found
                </div>
            </div>

            <div class="mp-register-meta">
                Latest transactions first
            </div>
        </div>

        {{-- TRANSACTION TABLE --}}
        <div class="mp-table-wrap">
            <table class="mp-table">

                <thead>
                    <tr>
                        @foreach ([
                            'Date & Time',
                            'Direction',
                            'M-Pesa Receipt',
                            'Customer',
                            'Phone Number',
                            'Account Reference',
                            'Loan Number',
                            'Amount',
                            'Provider Status',
                            'Reconciliation',
                            'Provider',
                            'Action',
                        ] as $heading)
                            <th>{{ $heading }}</th>
                        @endforeach
                    </tr>
                </thead>

                <tbody>
                    @forelse ($transactions as $transaction)
                        <tr>
                            <td class="mp-nowrap">
                                {{ $transaction->created_at?->format('d M Y H:i') }}
                            </td>

                            <td>
                                {{ ucfirst($transaction->direction) }}
                            </td>

                            <td class="mp-nowrap" style="font-weight: 700;">
                                {{ $transaction->mpesa_receipt_number ?: $transaction->provider_reference ?: '—' }}
                            </td>

                            <td>
                                @if ($transaction->customer)
                                    {{ $transaction->customer->full_name ?? trim(($transaction->customer->first_name ?? '') . ' ' . ($transaction->customer->last_name ?? '')) }}

                                    <span class="mp-customer-number">
                                        {{ $transaction->customer->customer_number ?? '' }}
                                    </span>
                                @else
                                    <span class="mp-unmatched">Unmatched</span>
                                @endif
                            </td>

                            <td class="mp-nowrap">
                                {{ $transaction->phone_number ?: '—' }}
                            </td>

                            <td>
                                {{ $transaction->account_reference ?: $transaction->external_reference ?: '—' }}
                            </td>

                            <td>
                                {{ $transaction->loan?->loan_number ?? '—' }}
                            </td>

                            <td class="mp-amount">
                                {{ $money($transaction->amount) }}
                            </td>

                            <td>
                                @php
                                    $status = strtolower((string) $transaction->status);
                                    $statusType = $statusStyles[$status] ?? 'muted';
                                @endphp

                                <span class="mp-badge mp-badge-{{ $statusType }}">
                                    {{ ucfirst($transaction->status) }}
                                </span>
                            </td>

                            <td>
                                @php
                                    $postingStatus = strtolower((string) $transaction->posting_status);
                                    $postingType = $postingStyles[$postingStatus] ?? 'muted';
                                @endphp

                                <span class="mp-badge mp-badge-{{ $postingType }}">
                                    {{ $postingStatus === 'unmatched' ? 'Suspense' : ucfirst($transaction->posting_status) }}
                                </span>
                            </td>

                            <td>
                                {{ strtoupper($transaction->provider) }}
                            </td>

                            <td>
                                <a href="{{ route('mpesa-transactions.show', $transaction) }}"
                                   class="mp-view-link">
                                    View details
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="mp-empty">
                                No M-Pesa transactions found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="mp-pagination">
            {{ $transactions->links() }}
        </div>

    </div>

</div>
@endsection