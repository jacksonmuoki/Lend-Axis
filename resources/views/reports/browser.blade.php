
@extends('layouts.app')

@section('content')
@php
    $tree = $tree ?? [];
    $reportsMeta = $reportsMeta ?? [];
    $selectedReport = $selectedReport ?? '';
    $filters = $filters ?? [];
    $periods = $periods ?? ['today', 'yesterday', 'week', 'month', 'last_month', 'quarter', 'year', 'custom'];
    $columns = $columns ?? [];
    $summary = $summary ?? [];
    $notices = $notices ?? [];
    $branches = $branches ?? collect();
    $areas = $areas ?? collect();
    $regions = $regions ?? collect();

    $selectedMajor = $filters['major'] ?? '';
    $selectedPeriod = $filters['period'] ?? 'month';
    $from = $filters['from'] ?? now()->startOfMonth()->toDateString();
    $to = $filters['to'] ?? now()->toDateString();
    $selectedBranch = $filters['branch_id'] ?? '';
    $selectedStatus = $filters['status'] ?? '';
    $search = $filters['q'] ?? '';
@endphp

<div class="container-fluid py-4 report-browser">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Reports Browser</h1>
            <p class="text-muted mb-0">Browse, filter, view and export organisation reports.</p>
        </div>

        @if($selectedReport)
            <a href="{{ route('reports.browser', ['report' => $selectedReport] + request()->except('page')) }}"
               class="btn btn-outline-primary btn-sm">
                Refresh Report
            </a>
        @endif
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('reports.browser') }}" id="reportBrowserForm">
                <div class="row g-3">
                    <div class="col-lg-3 col-md-6">
                        <label for="major" class="form-label fw-semibold">Report Category</label>
                        <select name="major" id="major" class="form-select">
                            <option value="">All Categories</option>
                            @foreach(array_keys($tree) as $category)
                                <option value="{{ $category }}"
                                    @selected($selectedMajor === $category)>
                                    {{ $category }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label for="report" class="form-label fw-semibold">Select Report</label>
                        <select name="report" id="report" class="form-select">
                            <option value="">Choose a report</option>
                            @foreach($reportsMeta as $key => $meta)
                                <option value="{{ $key }}"
                                        data-major="{{ $meta['major'] ?? '' }}"
                                        @selected($selectedReport === $key)>
                                    {{ $meta['title'] ?? $key }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <label for="period" class="form-label fw-semibold">Period</label>
                        <select name="period" id="period" class="form-select">
                            @foreach($periods as $period)
                                <option value="{{ $period }}" @selected($selectedPeriod === $period)>
                                    {{ ucwords(str_replace('_', ' ', $period)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <label for="from" class="form-label fw-semibold">From</label>
                        <input type="date" name="from" id="from" class="form-control"
                               value="{{ $from }}">
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <label for="to" class="form-label fw-semibold">To</label>
                        <input type="date" name="to" id="to" class="form-control"
                               value="{{ $to }}">
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label for="branch_id" class="form-label fw-semibold">Branch</label>
                        <select name="branch_id" id="branch_id" class="form-select">
                            <option value="">All Branches</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}"
                                    @selected((string)$selectedBranch === (string)$branch->id)>
                                    {{ $branch->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    @if(!empty($statusMap))
                        <div class="col-lg-3 col-md-6">
                            <label for="status" class="form-label fw-semibold">Status</label>
                            <select name="status" id="status" class="form-select">
                                <option value="">All Statuses</option>
                                @foreach($statusMap as $status)
                                    <option value="{{ $status }}"
                                        @selected($selectedStatus === $status)>
                                        {{ ucwords(str_replace('_', ' ', $status)) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="col-lg-4 col-md-6">
                        <label for="q" class="form-label fw-semibold">Search</label>
                        <input type="search" name="q" id="q" class="form-control"
                               placeholder="Search report records..." value="{{ $search }}">
                    </div>

                    <div class="col-12 d-flex flex-wrap justify-content-between align-items-center gap-2 pt-2">
                        <a href="{{ route('reports.browser') }}" class="btn btn-outline-secondary">
                            Reset Filters
                        </a>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                Run Report
                            </button>

                            @if($selectedReport)
                                <button type="submit" name="export" value="1"
                                        class="btn btn-outline-success">
                                    Export CSV
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if($selectedReport)
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
            <div>
                <h2 class="h5 fw-bold mb-1">{{ $reportTitle ?? 'Report Results' }}</h2>
                <div class="text-muted small">
                    Period: {{ $from }} to {{ $to }}
                </div>
            </div>
        </div>

        @foreach($notices as $notice)
            <div class="alert alert-info">{{ $notice }}</div>
        @endforeach

        @if(!empty($summary))
            <div class="row g-3 mb-4">
                @foreach($summary as $label => $value)
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="card h-100 border">
                            <div class="card-body">
                                <div class="small text-muted mb-1">
                                    {{ is_string($label) ? ucwords(str_replace('_', ' ', $label)) : 'Summary' }}
                                </div>
                                <div class="h5 fw-bold mb-0">
                                    {{ is_numeric($value) ? number_format((float)$value, 2) : $value }}
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Report Records</span>
                @if($rows && method_exists($rows, 'total'))
                    <span class="text-muted small">
                        {{ number_format($rows->total()) }} records
                    </span>
                @endif
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                @foreach($columns as $column)
                                    <th>{{ $column['label'] ?? $column }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rows ?? [] as $row)
                                <tr>
                                    @foreach($columns as $key => $column)
                                        <td>
                                            {{ data_get($row, is_string($key) ? $key : ($column['key'] ?? $key), '') }}
                                        </td>
                                    @endforeach
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ max(count($columns), 1) }}"
                                        class="text-center text-muted py-5">
                                        No records found. Choose your filters and run the report.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($rows && method_exists($rows, 'links'))
                <div class="card-footer bg-white">
                    {{ $rows->links() }}
                </div>
            @endif
        </div>
    @else
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <h5 class="fw-semibold">Select a report to begin</h5>
                <p class="text-muted mb-0">
                    Choose a category and report, set your filters, then click Run Report.
                </p>
            </div>
        </div>
    @endif
</div>

<style>
    .report-browser .form-label {
        font-size: .82rem;
        color: #334155;
    }

    .report-browser .form-control,
    .report-browser .form-select {
        min-height: 39px;
        border-radius: 8px;
        border-color: #dbe3ef;
        font-size: .88rem;
    }

    .report-browser .form-control:focus,
    .report-browser .form-select:focus {
        border-color: #1e3a8a;
        box-shadow: 0 0 0 2px rgba(30, 58, 138, .08);
    }

    .report-browser .btn {
        border-radius: 8px;
        font-size: .85rem;
    }

    .report-browser .table th {
        font-size: .8rem;
        white-space: nowrap;
    }

    .report-browser .table td {
        font-size: .84rem;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const major = document.getElementById('major');
        const report = document.getElementById('report');

        if (!major || !report) return;

        function filterReports() {
            const selectedMajor = major.value;
            let selectedOptionAvailable = false;

            Array.from(report.options).forEach(function (option) {
                if (!option.value) {
                    option.hidden = false;
                    return;
                }

                const matches = !selectedMajor || option.dataset.major === selectedMajor;
                option.hidden = !matches;

                if (matches && option.selected) {
                    selectedOptionAvailable = true;
                }
            });

            if (!selectedOptionAvailable && report.value) {
                report.value = '';
            }
        }

        major.addEventListener('change', filterReports);
        filterReports();
    });
</script>
@endsection
