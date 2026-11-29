@extends('layouts.app')

@section('title', 'Report diagnostics')
@section('page-title', 'Report diagnostics')
@section('page-description', 'What the reports detected in your database')

@section('content')

<div class="space-y-5 sm:space-y-6">

    <section class="app-card p-5">

        <h3 class="text-sm font-semibold app-text">Loan statuses</h3>

        <div class="mt-3 grid gap-3 text-sm app-text sm:grid-cols-2">

            <p><span class="app-muted">All statuses in loans:</span> {{ $allStatuses ? implode(', ', $allStatuses) : 'none found' }}</p>
            <p><span class="app-muted">Treated as active:</span> {{ $active ? implode(', ', $active) : 'none' }}</p>
            <p><span class="app-muted">Treated as closed:</span> {{ $closed ? implode(', ', $closed) : 'none' }}</p>
            <p><span class="app-muted">Treated as written off:</span> {{ $writtenOff ? implode(', ', $writtenOff) : 'none' }}</p>
            <p><span class="app-muted">Arrears source:</span> {{ $arrearsSource }}</p>

        </div>

        <p class="mt-3 text-xs app-muted">
            If the active list is wrong, add your status word to the matching list under
            <code>status</code> in <code>config/reports.php</code>.
        </p>

    </section>

    @foreach($tables as $t)

        <section class="app-card p-5">

            <div class="flex flex-wrap items-center justify-between gap-3">

                <h3 class="text-sm font-semibold app-text">{{ ucfirst($t['logical']) }}</h3>

                @if($t['table'])
                    <span class="app-badge">
                        Table: {{ $t['table'] }} · {{ number_format($t['rows']) }} rows
                    </span>
                @else
                    <span class="app-badge app-badge-warn">Not found (looked for: {{ $t['candidates'] }})</span>
                @endif

            </div>

            @if($t['table'])

                <div class="table-wrap mt-4">

                    <table class="app-table app-table-compact">

                        <thead>
                            <tr>
                                <th>Field</th>
                                <th>Column used</th>
                                <th>Looked for</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($t['fields'] as $field)

                                <tr>
                                    <td>{{ $field['field'] }}</td>
                                    <td>
                                        @if($field['column'])
                                            ✓ {{ $field['column'] }}
                                        @else
                                            <span class="app-muted">✗ not found</span>
                                        @endif
                                    </td>
                                    <td class="app-muted">{{ $field['looked'] }}</td>
                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @endif

        </section>

    @endforeach

</div>

@endsection