@extends('layouts.app')

@section('title', $title)
@section('page-title', $title)
@section('page-description', $description)

@section('content')

@php
    $format = function ($value, $type) {
        return match ($type) {
            'money' => $value === null ? '—' : 'KES ' . number_format((float) $value, 0),
            'number' => ($value === null || $value === '') ? '—' : number_format((float) $value),
            'percent' => ($value === null || $value === '') ? '—' : number_format((float) $value, 1) . '%',
            'date' => $value ? \Carbon\Carbon::parse($value)->format('d M Y') : '—',
            'datetime' => $value ? \Carbon\Carbon::parse($value)->format('d M Y H:i') : '—',
            default => ($value === null || $value === '') ? '—' : $value,
        };
    };

    $isNumeric = fn($type) => in_array($type, ['money', 'number', 'percent'], true);

    $paginated = $rows instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
    $count = $paginated ? $rows->total() : count($rows);
    $hasRows = $paginated ? $rows->count() > 0 : count($rows) > 0;

    $inputClass = 'rounded-md border app-border app-surface app-text px-3 py-1.5 text-sm';
    $labelClass = 'mb-1 block text-xs font-medium app-muted';
@endphp


<div class="space-y-5 sm:space-y-6">

    {{-- FILTERS AND ACTIONS --}}

    <section class="app-card p-4 sm:p-5 print:hidden">

        <form
            method="GET"
            action="{{ route('reports.show', $slug) }}"
            class="flex flex-col gap-3 md:flex-row md:flex-wrap md:items-end"
        >

            @if($dated)

                <div>
                    <label class="{{ $labelClass }}" for="from">From</label>
                    <input type="date" id="from" name="from" value="{{ $filters['from'] }}" class="{{ $inputClass }}">
                </div>

                <div>
                    <label class="{{ $labelClass }}" for="to">To</label>
                    <input type="date" id="to" name="to" value="{{ $filters['to'] }}" class="{{ $inputClass }}">
                </div>

            @endif

            @if($branches->isNotEmpty())

                <div>
                    <label class="{{ $labelClass }}" for="branch_id">Branch</label>
                    <select id="branch_id" name="branch_id" class="{{ $inputClass }}">
                        <option value="">All branches</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" @selected((string) $filters['branch_id'] === (string) $branch->id)>
                                {{ $branch->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

            @endif

            @if(count($statusOptions))

                <div>
                    <label class="{{ $labelClass }}" for="status">{{ $statusLabel }}</label>
                    <select id="status" name="status" class="{{ $inputClass }}">
                        @foreach($statusOptions as $value => $label)
                            <option value="{{ $value }}" @selected((string) $filters['status'] === (string) $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

            @endif

            @if($searchable)

                <div>
                    <label class="{{ $labelClass }}" for="q">Search</label>
                    <input type="text" id="q" name="q" value="{{ $filters['q'] }}"
                           placeholder="Name, phone, loan no..." class="{{ $inputClass }}">
                </div>

            @endif

            <div class="flex flex-wrap gap-2 md:ml-auto">

                <button type="submit" class="app-btn text-xs">Apply</button>

                <a href="{{ route('reports.show', $slug) }}" class="app-btn text-xs">Reset</a>

                <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="app-btn text-xs">Export CSV</a>

                <button type="button" onclick="window.print()" class="app-btn text-xs">Print</button>

            </div>

        </form>

    </section>


    {{-- NOTICE --}}

    @if(!empty($notice))

        <div class="app-card p-4 text-sm app-text">
            {{ $notice }}
            <a href="{{ route('reports.diagnostics') }}" class="font-medium underline">Open diagnostics</a>
        </div>

    @endif


    {{-- SUMMARY --}}

    @if(!empty($summary))

        <section class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">

            @foreach($summary as $item)

                <div class="app-card p-4 sm:p-5">

                    <p class="text-xs font-medium app-muted">{{ $item['label'] }}</p>

                    <p class="mt-2 break-words text-xl font-semibold tracking-tight app-text sm:text-2xl">
                        {{ $format($item['value'], $item['type'] ?? 'text') }}
                    </p>

                </div>

            @endforeach

        </section>

    @endif


    {{-- REPORT TABLE --}}

    @if(!empty($columns))

        <section class="space-y-3">

            <div class="flex flex-wrap items-center justify-between gap-3">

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
                    {{ number_format($count) }} {{ \Illuminate\Support\Str::plural('record', $count) }}
                </span>

            </div>

            @if($hasRows)

                <div class="table-wrap">

                    <table class="app-table app-table-striped">

                        <thead>
                            <tr>
                                <th class="num">#</th>
                                @foreach($columns as $col)
                                    <th class="{{ $isNumeric($col['type']) ? 'num' : '' }} whitespace-nowrap">
                                        {{ $col['label'] }}
                                    </th>
                                @endforeach
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($rows as $row)

                                <tr>
                                    <td class="num app-muted">
                                        {{ $paginated ? $rows->firstItem() + $loop->index : $loop->iteration }}
                                    </td>

                                    @foreach($columns as $col)
                                        <td class="{{ $isNumeric($col['type']) ? 'num' : '' }} whitespace-nowrap">
                                            {{ $format($row[$col['key']] ?? null, $col['type']) }}
                                        </td>
                                    @endforeach
                                </tr>

                            @endforeach

                            @if(!empty($totals))

                                <tr class="font-semibold">
                                    <td class="whitespace-nowrap">Total</td>

                                    @foreach($columns as $col)
                                        @if(array_key_exists($col['key'], $totals))
                                            <td class="num whitespace-nowrap">{{ $format($totals[$col['key']], $col['type']) }}</td>
                                        @else
                                            <td></td>
                                        @endif
                                    @endforeach
                                </tr>

                            @endif

                        </tbody>

                    </table>

                </div>

                @if(!empty($totals) && $paginated)
                    <p class="text-xs app-muted">
                        Totals cover all {{ number_format($count) }} matching records, not just this page.
                    </p>
                @endif

                @if($paginated)
                    <div class="print:hidden">{{ $rows->links() }}</div>
                @endif

            @else

                <div class="app-card flex min-h-40 items-center justify-center p-6 text-center">

                    <div>

                        <p class="text-sm font-semibold app-text">No records match these filters</p>

                        <p class="mt-1 text-xs app-muted">
                            Try a wider date range or clear a filter. If you expect data here,
                            <a href="{{ route('reports.diagnostics') }}" class="underline">check what was detected in your database</a>.
                        </p>

                    </div>

                </div>

            @endif

        </section>

    @endif

</div>

@endsection