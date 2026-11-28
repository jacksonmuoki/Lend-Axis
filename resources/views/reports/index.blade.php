@extends('layouts.app')

@section('title', 'Reports')
@section('page-title', 'Reports')
@section('page-description', 'Portfolio, risk, collections, activity, client and savings reports')

@section('content')

@php
    $saved = $saved ?? collect();
@endphp

<div class="space-y-6">

    {{-- CUSTOM REPORT BUILDER --}}

    <section>

        <a
            href="{{ route('reports.custom') }}"
            class="app-card block p-5 transition hover:opacity-90 sm:p-6"
        >

            <div class="flex items-start justify-between gap-3">

                <div>

                    <p class="text-sm font-semibold app-text">
                        Custom report builder
                    </p>

                    <p class="mt-1 text-xs app-muted">
                        Choose loans, customers, repayments or applications, pick the columns and filters,
                        then view every record in its own row, export to CSV or save the report under a name.
                    </p>

                </div>

                <span class="app-badge shrink-0">Build</span>

            </div>

            <p class="mt-4 text-xs font-medium app-text">
                Open builder →
            </p>

        </a>

    </section>


    {{-- SAVED REPORTS --}}

    @if($saved->isNotEmpty())

        <section class="space-y-3">

            <div class="flex items-center justify-between gap-3">

                <h3 class="text-sm font-semibold app-text">
                    Saved reports
                </h3>

                <span class="app-badge">
                    {{ $saved->count() }}
                </span>

            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">

                @foreach($saved as $item)

                    <a
                        href="{{ route('reports.custom') }}?{{ $item->query }}"
                        class="app-card block p-4 transition hover:opacity-90"
                    >

                        <p class="text-sm font-semibold app-text">
                            {{ $item->name }}
                        </p>

                        <p class="mt-1 text-xs app-muted">
                            {{ ucfirst($item->dataset) }}
                            · saved {{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}
                        </p>

                    </a>

                @endforeach

            </div>

        </section>

    @endif


    {{-- STANDARD REPORTS (GROUPED) --}}

    @foreach($groups as $group => $reports)

        <section class="space-y-3">

            <div class="flex items-center justify-between gap-3">

                <h3 class="text-sm font-semibold app-text">
                    {{ $group }}
                </h3>

                <span class="app-badge">
                    {{ count($reports) }} {{ \Illuminate\Support\Str::plural('report', count($reports)) }}
                </span>

            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">

                @foreach($reports as $report)

                    <a
                        href="{{ route('reports.show', $report['slug']) }}"
                        class="app-card block p-5 transition hover:opacity-90"
                    >

                        <div class="flex items-start justify-between gap-3">

                            <div>

                                <p class="text-sm font-semibold app-text">
                                    {{ $report['title'] }}
                                </p>

                                <p class="mt-1 text-xs app-muted">
                                    {{ $report['description'] }}
                                </p>

                            </div>

                            @if($report['dated'])
                                <span class="app-badge shrink-0">Date range</span>
                            @else
                                <span class="app-badge shrink-0">Live</span>
                            @endif

                        </div>

                        <p class="mt-4 text-xs font-medium app-text">
                            View report →
                        </p>

                    </a>

                @endforeach

            </div>

        </section>

    @endforeach

</div>

@endsection