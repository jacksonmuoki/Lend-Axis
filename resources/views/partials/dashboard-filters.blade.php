{{-- resources/views/partials/dashboard-filters.blade.php --}}
@php
    // A dropdown appears only after its parent is selected
    $parents = ['region' => null, 'area' => 'region', 'branch' => 'area', 'officer' => 'branch', 'cashier' => 'branch'];
    $levels = ['region' => 1, 'area' => 2, 'branch' => 3, 'officer' => 4, 'cashier' => 4];

    $isShown = function ($name) use (&$isShown, $parents, $filters) {
        $parent = $parents[$name] ?? null;

        // Skip parents this role does not have (e.g. a branch manager has no Branch list)
        while ($parent && ! isset($filters['fields'][$parent])) {
            $parent = $parents[$parent] ?? null;
        }

        return ! $parent || (isset($filters['selected'][$parent]) && $isShown($parent));
    };
@endphp

@if(count($filters['fields']))
    <style>
        /* Columns follow the space available: 1 on phones, 2 on tablets, 4 on desktops (same as the cards) */
        .dash-filters { container-type: inline-size; width: 100%; }
        .dash-filters form { display: grid; gap: .75rem; grid-template-columns: minmax(0, 1fr); }
        .dash-filters label { display: block; min-width: 0; }
        .dash-filters select { display: block; box-sizing: border-box; width: 100%; max-width: 100%; min-height: 2.75rem; font-size: 1rem; text-overflow: ellipsis; }
        .dash-filters .dash-clear { grid-column: 1 / -1; display: flex; align-items: center; justify-content: center; min-height: 2.75rem; }
        @container (min-width: 36rem) {
            .dash-filters form { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .dash-filters .dash-clear { justify-self: end; padding-inline: 1.5rem; }
        }
        @container (min-width: 62rem) { .dash-filters form { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
    </style>

    <div class="dash-filters no-print">
    <form method="GET" action="{{ url()->current() }}" class="app-card p-4">

        @foreach($filters['fields'] as $name => $field)
            @continue(! $isShown($name))

            <label class="text-xs font-medium app-muted">
                {{ $field['label'] }}
                <select name="{{ $name }}" data-level="{{ $levels[$name] ?? 4 }}"
                        onchange="this.form.querySelectorAll('select').forEach(s => { if (+s.dataset.level > +this.dataset.level) s.value = ''; }); this.form.submit();"
                        class="app-surface app-text app-border mt-1 rounded-md border px-3">
                    <option value="">{{ count($field['options']) ? 'All' : 'None available' }}</option>
                    @foreach($field['options'] as $id => $label)
                        <option value="{{ $id }}" @selected(($filters['selected'][$name] ?? null) == $id)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
        @endforeach

        @if(count($filters['selected']))
            <a href="{{ url()->current() }}" class="app-btn dash-clear text-xs">Clear filters</a>
        @endif
    </form>
    </div>
@endif