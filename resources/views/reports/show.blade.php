@extends('layouts.app')

@section('title', $title)
@section('page-title', $title)
@section('page-description', $description)

@section('content')

@php
    $format = function ($value, $type) {
        return match ($type) {
            'money' => 'KES ' . number_format((float) ($value ?? 0), 0),
            'number' => number_format((float) ($value ?? 0)),
            'percent' => number_format((float) ($value ?? 0), 1) . '%',
            'date' => $value ? \Carbon\Carbon::parse($value)->format('d M Y') : '—',
            default => ($value === null || $value === '') ? '—' : $value,
        };
    };

    $isNumeric = fn($type) => in_array($type, ['money', 'number', 'percent'], true);

    $totals = [];

    foreach ($columns as $col) {
        if (!empty($col['total'])) {
            $totals[$col['key']] = collect($rows)->sum($col['key']);
        }
    }

    $inputClass = 'rounded-md border app-border app-surface app-text px-3 py-1.5 text-sm';
@endphp


<div class="space-y-5 sm:space-y-6">

    {{-- TOOLBAR: FILTERS + ACTIONS --}}

    <section class="app-card p-4 sm:p-5 print:hidden">

        <form
            method="GET"
            action="{{ route('reports.show', $slug) }}"
            class="flex flex-col gap-3 md:flex-row md:flex-wrap md:items-end"
        >

            @if($dated)

                <div>
                    <label class="mb-1 block text-xs font-medium app-muted" for="from">From</label>
                    <input type="date" id="from" name="from" value="{{ $filters['from'] }}" class="{{ $inputClass }}">
                </div>

                <div>
                    <label class="mb-1 block text-xs font-medium app-muted" for="to">To</label>
                    <input type="date" id="to" name="to" value="{{ $filters['to'] }}" class="{{ $inputClass }}">
                </div>

            @endif

            <div>
                <label class="mb-1 block text-xs font-medium app-muted" for="branch_id">Branch</label>
                <select id="branch_id" name="branch_id" class="{{ $inputClass }}">
                    <option value="">All branches</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}" @selected((string) $filters['branch_id'] === (string) $branch->id)>
                            {{ $branch->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-wrap gap-2 md:ml-auto">

                <button type="submit" class="app-btn text-xs">Apply</button>

                <a href="{{ route('reports.show', $slug) }}" class="app-btn text-xs">Reset</a>

                <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="app-btn text-xs">
                    Export CSV
                </a>

                <button type="button" onclick="window.print()" class="app-btn text-xs">Print</button>

            </div>

        </form>

    </section>


    {{-- SUMMARY --}}

    @if(!empty($summary))

        <section class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">

            @foreach($summary as $item)

                <div class="app-card p-4 sm:p-5">

                    <p class="text-xs font-medium app-muted">
                        {{ $item['label'] }}
                    </p>

                    <p class="mt-2 break-words text-xl font-semibold tracking-tight app-text sm:text-2xl">
                        {{ $format($item['value'], $item['type'] ?? 'text') }}
                    </p>

                </div>

            @endforeach

        </section>

    @endif


    {{-- REPORT TABLE --}}

    <section class="space-y-3">

        <div class="flex items-center justify-between gap-3">

            <p class="text-xs app-muted">
                @if($dated)
                    {{ \Carbon\Carbon::parse($filters['from'])->format('d M Y') }}
                    –
                    {{ \Carbon\Carbon::parse($filters['to'])->format('d M Y') }}
                @else
                    As at {{ now()->format('d M Y, H:i') }}
                @endif
            </p>

            <span class="app-badge">
                {{ number_format(count($rows)) }} {{ \Illuminate\Support\Str::plural('row', count($rows)) }}
            </span>

        </div>

        @if(count($rows) > 0)

            <div class="table-wrap">

                <table class="app-table app-table-striped">

                    <thead>
                        <tr>
                            @foreach($columns as $col)
                                <th class="{{ $isNumeric($col['type']) ? 'num' : '' }}">
                                    {{ $col['label'] }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($rows as $row)

                            <tr>
                                @foreach($columns as $col)
                                    <td class="{{ $isNumeric($col['type']) ? 'num whitespace-nowrap' : '' }}">
                                        {{ $format($row[$col['key']] ?? null, $col['type']) }}
                                    </td>
                                @endforeach
                            </tr>

                        @endforeach

                        @if(!empty($totals))

                            <tr class="font-semibold">
                                @foreach($columns as $i => $col)
                                    @if(array_key_exists($col['key'], $totals))
                                        <td class="num whitespace-nowrap">
                                            {{ $format($totals[$col['key']], $col['type']) }}
                                        </td>
                                    @elseif($i === 0)
                                        <td>Total</td>
                                    @else
                                        <td></td>
                                    @endif
                                @endforeach
                            </tr>

                        @endif

                    </tbody>

                </table>

            </div>

            @if($truncated)
                <p class="text-xs app-muted">
                    Showing the first {{ number_format($limit) }} rows. Use Export CSV to download the full report.
                </p>
            @endif

        @else

            <div class="app-card flex min-h-40 items-center justify-center p-6 text-center">

                <div>

                    <p class="text-sm font-semibold app-text">
                        No data for this report
                    </p>

                    <p class="mt-1 text-xs app-muted">
                        Try a different date range or branch.
                    </p>

                </div>

            </div>

        @endif

    </section>

</div>

@endsection