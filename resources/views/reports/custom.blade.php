@extends('layouts.app')

@section('title', $reportName !== '' ? $reportName : 'Custom report')
@section('page-title', 'Custom report builder')
@section('page-description', 'Choose the data, columns and filters, then generate, export or save a named report')

@section('content')

@php
    $format = function ($value, $type) {
        return match ($type) {
            'money' => 'KES ' . number_format((float) ($value ?? 0), 0),
            'number' => ($value === null || $value === '') ? '—' : number_format((float) $value),
            'percent' => ($value === null || $value === '') ? '—' : number_format((float) $value, 1) . '%',
            'date' => $value ? \Carbon\Carbon::parse($value)->format('d M Y') : '—',
            'datetime' => $value ? \Carbon\Carbon::parse($value)->format('d M Y H:i') : '—',
            default => ($value === null || $value === '') ? '—' : $value,
        };
    };

    $isNumeric = fn($type) => in_array($type, ['money', 'number', 'percent'], true);

    $inputClass = 'rounded-md border app-border app-surface app-text px-3 py-1.5 text-sm';
    $labelClass = 'mb-1 block text-xs font-medium app-muted';
    $title = $reportName !== '' ? $reportName : $ds['label'] . ' report';
@endphp


<div class="space-y-5 sm:space-y-6">

    @if(session('status'))
        <div class="app-card p-3 text-sm app-text print:hidden">
            {{ session('status') }}
        </div>
    @endif


    {{-- =====================================================
         SAVED REPORTS
    ====================================================== --}}

    @if($saved->isNotEmpty())

        <section class="app-card p-4 sm:p-5 print:hidden">

            <h3 class="text-sm font-semibold app-text">Saved reports</h3>

            <div class="mt-3 flex flex-wrap gap-2">

                @foreach($saved as $item)

                    <div class="inline-flex items-center gap-2 rounded-md border app-border px-3 py-1.5">

                        <a href="{{ route('reports.custom') }}?{{ $item->query }}" class="text-xs font-medium app-text">
                            {{ $item->name }}
                        </a>

                        <form method="POST" action="{{ route('reports.custom.destroy', $item->id) }}"
                              onsubmit="return confirm('Delete this saved report?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs app-muted" title="Delete">✕</button>
                        </form>

                    </div>

                @endforeach

            </div>

        </section>

    @endif


    {{-- =====================================================
         BUILDER
    ====================================================== --}}

    <section class="app-card p-4 sm:p-5 print:hidden">

        <form method="GET" action="{{ route('reports.custom') }}" class="space-y-5">

            {{-- Name + dataset --}}
            <div class="grid gap-3 md:grid-cols-2">

                <div>
                    <label class="{{ $labelClass }}" for="name">Report name</label>
                    <input type="text" id="name" name="name" value="{{ $reportName }}"
                           placeholder="e.g. Arrears over 30 days, Nairobi" class="{{ $inputClass }} w-full">
                </div>

                <div>
                    <label class="{{ $labelClass }}" for="dataset">Data</label>
                    <select id="dataset" name="dataset" class="{{ $inputClass }} w-full"
                            onchange="window.location = '{{ route('reports.custom') }}?dataset=' + encodeURIComponent(this.value) + '&name=' + encodeURIComponent(document.getElementById('name').value)">
                        @foreach($datasetOptions as $key => $label)
                            <option value="{{ $key }}" @selected($datasetKey === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

            </div>


            {{-- Filters --}}
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">

                @if(!empty($ds['date']))
                    <div>
                        <label class="{{ $labelClass }}" for="from">From ({{ $ds['date_label'] ?? 'date' }})</label>
                        <input type="date" id="from" name="from" value="{{ $filters['from'] }}" class="{{ $inputClass }} w-full">
                    </div>

                    <div>
                        <label class="{{ $labelClass }}" for="to">To</label>
                        <input type="date" id="to" name="to" value="{{ $filters['to'] }}" class="{{ $inputClass }} w-full">
                    </div>
                @endif

                @if(!empty($ds['branch']) && $branches->isNotEmpty())
                    <div>
                        <label class="{{ $labelClass }}" for="branch_id">Branch</label>
                        <select id="branch_id" name="branch_id" class="{{ $inputClass }} w-full">
                            <option value="">All branches</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}" @selected((string) $filters['branch_id'] === (string) $branch->id)>
                                    {{ $branch->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                @if(!empty($ds['status']) && count($statusOptions))
                    <div>
                        <label class="{{ $labelClass }}" for="status">Status</label>
                        <select id="status" name="status" class="{{ $inputClass }} w-full">
                            <option value="">All statuses</option>
                            @foreach($statusOptions as $option)
                                <option value="{{ $option }}" @selected((string) $filters['status'] === (string) $option)>
                                    {{ ucfirst($option) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                @if(!empty($ds['min_dpd']))
                    <div>
                        <label class="{{ $labelClass }}" for="min_dpd">Min. days past due</label>
                        <input type="number" min="0" id="min_dpd" name="min_dpd" value="{{ $filters['min_dpd'] }}"
                               placeholder="e.g. 30" class="{{ $inputClass }} w-full">
                    </div>
                @endif

                @if(!empty($ds['search']))
                    <div>
                        <label class="{{ $labelClass }}" for="q">Search</label>
                        <input type="text" id="q" name="q" value="{{ $filters['q'] }}"
                               placeholder="Name, phone, loan no..." class="{{ $inputClass }} w-full">
                    </div>
                @endif

                <div>
                    <label class="{{ $labelClass }}" for="sort">Sort by</label>
                    <select id="sort" name="sort" class="{{ $inputClass }} w-full">
                        <option value="">Default</option>
                        @foreach($ds['columns'] as $key => $col)
                            <option value="{{ $key }}" @selected($sort === $key)>{{ $col['label'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="{{ $labelClass }}" for="dir">Order</label>
                    <select id="dir" name="dir" class="{{ $inputClass }} w-full">
                        <option value="asc" @selected($dir === 'asc')>Ascending</option>
                        <option value="desc" @selected($dir === 'desc')>Descending</option>
                    </select>
                </div>

                <div>
                    <label class="{{ $labelClass }}" for="per_page">Rows per page</label>
                    <select id="per_page" name="per_page" class="{{ $inputClass }} w-full">
                        @foreach([25, 50, 100, 200] as $n)
                            <option value="{{ $n }}" @selected($perPage === $n)>{{ $n }}</option>
                        @endforeach
                    </select>
                </div>

            </div>


            {{-- Columns --}}
            <div>

                <div class="mb-2 flex items-center justify-between gap-3">
                    <p class="text-xs font-medium app-muted">Columns to include</p>

                    <div class="flex gap-3 text-xs">
                        <button type="button" data-cols="all" class="app-text underline">Select all</button>
                        <button type="button" data-cols="none" class="app-text underline">Clear</button>
                    </div>
                </div>

                <div class="grid gap-2 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach($ds['columns'] as $key => $col)
                        <label class="flex items-center gap-2 text-sm app-text">
                            <input type="checkbox" name="columns[]" value="{{ $key }}" @checked(in_array($key, $selected, true))>
                            {{ $col['label'] }}
                        </label>
                    @endforeach
                </div>

            </div>


            {{-- Actions --}}
            <div class="flex flex-wrap gap-2">

                <button type="submit" class="app-btn text-xs">Generate report</button>

                <a href="{{ route('reports.custom', ['dataset' => $datasetKey]) }}" class="app-btn text-xs">Reset</a>

                <a href="{{ route('reports.custom.export', request()->query()) }}" class="app-btn text-xs">Export CSV</a>

                <button type="button" onclick="window.print()" class="app-btn text-xs">Print</button>

            </div>

        </form>


        {{-- Save as a named report --}}
        <div class="mt-5 border-t app-border pt-4">

            @if($savedAvailable)

                <form method="POST" action="{{ route('reports.custom.save') }}" class="flex flex-col gap-2 sm:flex-row sm:items-end">
                    @csrf
                    <input type="hidden" name="query" value="{{ request()->getQueryString() }}">
                    <input type="hidden" name="dataset" value="{{ $datasetKey }}">

                    <div class="sm:w-80">
                        <label class="{{ $labelClass }}" for="save_name">Save this report as</label>
                        <input type="text" id="save_name" name="name" value="{{ $reportName }}" required
                               placeholder="Report name" class="{{ $inputClass }} w-full">
                    </div>

                    <button type="submit" class="app-btn text-xs">Save report</button>
                </form>

                <p class="mt-2 text-xs app-muted">
                    Saved reports are shared with everyone in the company. Generate the report first, then save it.
                </p>

            @else

                <p class="text-xs app-muted">
                    To save named reports, run <code>php artisan migrate</code> to create the saved_reports table.
                </p>

            @endif

        </div>

    </section>


    {{-- =====================================================
         RESULTS: ONE RECORD PER ROW
    ====================================================== --}}

    <section class="space-y-3">

        <div class="flex flex-wrap items-center justify-between gap-3">

            <div>
                <h3 class="text-sm font-semibold app-text">{{ $title }}</h3>
                <p class="mt-1 text-xs app-muted">
                    {{ $ds['label'] }} · generated {{ now()->format('d M Y, H:i') }}
                </p>
            </div>

            <span class="app-badge">
                {{ number_format($rows->total()) }} {{ \Illuminate\Support\Str::plural('record', $rows->total()) }}
            </span>

        </div>

        @if($rows->count() > 0)

            <div class="table-wrap">

                <table class="app-table app-table-striped">

                    <thead>
                        <tr>
                            <th class="num">#</th>
                            @foreach($selected as $key)
                                <th class="{{ $isNumeric($ds['columns'][$key]['type']) ? 'num' : '' }} whitespace-nowrap">
                                    {{ $ds['columns'][$key]['label'] }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($rows as $row)

                            <tr>
                                <td class="num app-muted">{{ $rows->firstItem() + $loop->index }}</td>

                                @foreach($selected as $key)
                                    @php $type = $ds['columns'][$key]['type']; @endphp
                                    <td class="{{ $isNumeric($type) ? 'num' : '' }} whitespace-nowrap">
                                        {{ $format($row->{$key} ?? null, $type) }}
                                    </td>
                                @endforeach
                            </tr>

                        @endforeach

                        @if(!empty($totals))

                            <tr class="font-semibold">
                                <td class="whitespace-nowrap">Total</td>

                                @foreach($selected as $key)
                                    @php $type = $ds['columns'][$key]['type']; @endphp
                                    @if(array_key_exists($key, $totals))
                                        <td class="num whitespace-nowrap">{{ $format($totals[$key], $type) }}</td>
                                    @else
                                        <td></td>
                                    @endif
                                @endforeach
                            </tr>

                        @endif

                    </tbody>

                </table>

            </div>

            @if(!empty($totals))
                <p class="text-xs app-muted">
                    Totals cover all {{ number_format($rows->total()) }} matching records, not just this page.
                </p>
            @endif

            <div class="print:hidden">
                {{ $rows->links() }}
            </div>

        @else

            <div class="app-card flex min-h-40 items-center justify-center p-6 text-center">
                <div>
                    <p class="text-sm font-semibold app-text">No records match these filters</p>
                    <p class="mt-1 text-xs app-muted">Try widening the date range or clearing a filter.</p>
                </div>
            </div>

        @endif

    </section>

</div>


<script>
    document.querySelectorAll('[data-cols]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var on = btn.dataset.cols === 'all';
            document.querySelectorAll('input[name="columns[]"]').forEach(function (cb) { cb.checked = on; });
        });
    });
</script>

@endsection