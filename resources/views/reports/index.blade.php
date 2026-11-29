
@extends('layouts.app')

@section('title', 'Reports')
@section('page-title', 'Reports & Analytics')
@section('page-description', 'Portfolio, arrears, collections, disbursements, customers and savings reports')

@section('content')

@php
    $saved = $saved ?? collect();
    $groups = $groups ?? collect();
    $totalReports = $groups->sum(fn($reports) => count($reports));
@endphp

<div class="space-y-6">

    {{-- REPORT BROWSER --}}
    <section class="app-card overflow-hidden">
        <div class="border-b border-gray-200 p-5 sm:p-6">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="app-badge">REPORTING CENTRE</span>
                        <span class="text-xs app-muted">Interactive reports</span>
                    </div>

                    <h2 class="mt-3 text-lg font-bold app-text">
                        Report Browser
                    </h2>

                    <p class="mt-1 max-w-2xl text-sm app-muted">
                        Generate detailed reports using report categories, date ranges,
                        regions, areas, branches and status filters. View records in
                        spreadsheet-style tables and export them to CSV.
                    </p>
                </div>

                <a href="{{ route('reports.browser') }}"
                   class="inline-flex shrink-0 items-center justify-center gap-2 rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                    Open Report Browser
                    <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-2 divide-x divide-gray-200 sm:grid-cols-4">
            <div class="p-4">
                <p class="text-xs app-muted">Standard reports</p>
                <p class="mt-1 text-xl font-bold app-text">{{ $totalReports }}</p>
            </div>

            <div class="p-4">
                <p class="text-xs app-muted">Saved reports</p>
                <p class="mt-1 text-xl font-bold app-text">{{ $saved->count() }}</p>
            </div>

            <div class="p-4">
                <p class="text-xs app-muted">Report filters</p>
                <p class="mt-1 text-sm font-semibold app-text">Date & status</p>
            </div>

            <div class="p-4">
                <p class="text-xs app-muted">Organisation filters</p>
                <p class="mt-1 text-sm font-semibold app-text">Region / Area / Branch</p>
            </div>
        </div>
    </section>


    {{-- SAVED REPORTS --}}
    @if($saved->isNotEmpty())
        <section class="space-y-3">
            <div class="flex items-center justify-between gap-3">
                <h3 class="text-sm font-semibold app-text">Saved reports</h3>
                <span class="app-badge">{{ $saved->count() }}</span>
            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">
                @foreach($saved as $item)
                    <a href="{{ route('reports.custom') }}?{{ $item->query }}"
                       class="app-card block p-4 transition hover:opacity-90">
                        <p class="text-sm font-semibold app-text">{{ $item->name }}</p>
                        <p class="mt-1 text-xs app-muted">
                            {{ ucfirst($item->dataset) }}
                            · saved {{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}
                        </p>
                    </a>
                @endforeach
            </div>
        </section>
    @endif


    {{-- STANDARD REPORTS --}}
    @foreach($groups as $group => $reports)
        <section class="space-y-3">
            <div class="flex items-center justify-between gap-3">
                <h3 class="text-sm font-semibold app-text">{{ $group }}</h3>
                <span class="app-badge">
                    {{ count($reports) }}
                    {{ \Illuminate\Support\Str::plural('report', count($reports)) }}
                </span>
            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">
                @foreach($reports as $report)
                    <a href="{{ route('reports.show', $report['slug']) }}"
                       class="app-card block p-5 transition hover:opacity-90">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold app-text">
                                    {{ $report['title'] }}
                                </p>
                                <p class="mt-1 text-xs app-muted">
                                    {{ $report['description'] }}
                                </p>
                            </div>

                            <span class="app-badge shrink-0">
                                {{ $report['dated'] ? 'Date range' : 'Live' }}
                            </span>
                        </div>

                        <p class="mt-4 text-xs font-medium app-text">
                            View report →
                        </p>
                    </a>
                @endforeach
            </div>
        </section>
    @endforeach


    {{-- DIAGNOSTICS --}}
    <div class="flex flex-col justify-between gap-2 border-t border-gray-200 pt-4 sm:flex-row sm:items-center">
        <p class="text-xs app-muted">
            {{ $totalReports }} standard reports available.
        </p>

        <a href="{{ route('reports.diagnostics') }}"
           class="text-xs font-medium app-text underline">
            View database report diagnostics
        </a>
    </div>

</div>

@endsection
