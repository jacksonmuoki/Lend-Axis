@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight">
                {{ $config['title'] }}
            </h1>
            <p class="mt-1 text-sm app-muted">
                Manage your organisation's {{ strtolower($config['title']) }}.
            </p>
        </div>

        @if(auth()->user()->hasAnyRole(['super_admin', 'operations_manager'])
            && auth()->user()->can('create '.$config['permission']))
            <a href="{{ route($type.'.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl bg-navy-700 px-5 py-3 text-sm font-bold text-white hover:bg-navy-800">
                <span class="text-lg">+</span>
                Add {{ $config['singular'] }}
            </a>
        @endif
    </div>

    {{-- Statistics --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="app-card p-5">
            <p class="text-sm app-muted">Total {{ $config['title'] }}</p>
            <p class="mt-2 text-3xl font-extrabold">{{ number_format($stats['total']) }}</p>
        </div>

        <div class="app-card p-5">
            <p class="text-sm app-muted">Active</p>
            <p class="mt-2 text-3xl font-extrabold text-success">
                {{ number_format($stats['active']) }}
            </p>
        </div>

        <div class="app-card p-5">
            <p class="text-sm app-muted">Inactive</p>
            <p class="mt-2 text-3xl font-extrabold text-danger">
                {{ number_format($stats['inactive']) }}
            </p>
        </div>
    </div>

    {{-- Search and filters --}}
    <div class="app-card p-4">
        <form method="GET" action="{{ route($type.'.index') }}"
              class="grid grid-cols-1 gap-3 sm:grid-cols-3">

            <input
                type="search"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search name or code..."
                class="app-input sm:col-span-2"
            >

            <select name="status" class="app-input">
                <option value="">All statuses</option>
                <option value="active" @selected(request('status') === 'active')>
                    Active
                </option>
                <option value="inactive" @selected(request('status') === 'inactive')>
                    Inactive
                </option>
            </select>

            <div class="flex gap-2 sm:col-span-3">
                <button class="rounded-xl bg-navy-700 px-5 py-2.5 text-sm font-bold text-white">
                    Search
                </button>

                <a href="{{ route($type.'.index') }}"
                   class="rounded-xl px-5 py-2.5 text-sm font-semibold"
                   style="background:var(--btn)">
                    Clear
                </a>
            </div>
        </form>
    </div>

    {{-- Table --}}
    <div class="app-card overflow-hidden">
        <div class="flex items-center justify-between border-b p-5" style="border-color:var(--line)">
            <div>
                <h2 class="font-bold">{{ $config['title'] }} directory</h2>
                <p class="mt-1 text-xs app-muted">
                    {{ $records->total() }} records found
                </p>
            </div>
        </div>

        @if($records->count())
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead style="background:var(--bg);color:var(--muted)">
                        <tr>
                            <th class="px-5 py-4 font-bold">Name / Code</th>

                            @if($type === 'areas')
                                <th class="px-5 py-4 font-bold">Region</th>
                            @elseif($type === 'branches')
                                <th class="px-5 py-4 font-bold">Area / Region</th>
                                <th class="px-5 py-4 font-bold">Contact</th>
                            @else
                                <th class="px-5 py-4 font-bold">Areas</th>
                            @endif

                            <th class="px-5 py-4 font-bold">Staff</th>
                            <th class="px-5 py-4 font-bold">Status</th>
                            <th class="px-5 py-4 text-right font-bold">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($records as $item)
                            <tr class="border-t" style="border-color:var(--line)">
                                <td class="px-5 py-4">
                                    <p class="font-bold">{{ $item->name }}</p>
                                    <p class="mt-1 text-xs app-muted">{{ $item->code }}</p>
                                </td>

                                @if($type === 'areas')
                                    <td class="px-5 py-4">
                                        {{ $item->region?->name ?? '—' }}
                                    </td>
                                @elseif($type === 'branches')
                                    <td class="px-5 py-4">
                                        <p class="font-semibold">{{ $item->area?->name ?? '—' }}</p>
                                        <p class="mt-1 text-xs app-muted">
                                            {{ $item->area?->region?->name ?? '—' }}
                                        </p>
                                    </td>
                                    <td class="px-5 py-4">
                                        <p>{{ $item->phone ?: '—' }}</p>
                                        <p class="mt-1 text-xs app-muted">{{ $item->email }}</p>
                                    </td>
                                @else
                                    <td class="px-5 py-4">
                                        {{ $item->areas_count ?? 0 }} areas
                                    </td>
                                @endif

                                <td class="px-5 py-4">
                                    {{ $item->users_count ?? 0 }}
                                </td>

                                <td class="px-5 py-4">
                                    @if($item->is_active)
                                        <span class="rounded-full px-3 py-1 text-xs font-bold"
                                              style="background:#dcfce7;color:#166534">
                                            Active
                                        </span>
                                    @else
                                        <span class="rounded-full px-3 py-1 text-xs font-bold"
                                              style="background:#fee2e2;color:#991b1b">
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex justify-end gap-3">
                                        <a href="{{ route($type.'.show', $item->id) }}"
                                           class="font-semibold text-blue-600 hover:underline">
                                            View
                                        </a>

                                        @if(auth()->user()->hasAnyRole(['super_admin', 'operations_manager'])
                                            && auth()->user()->can('edit '.$config['permission']))
                                            <a href="{{ route($type.'.edit', $item->id) }}"
                                               class="font-semibold text-teal-600 hover:underline">
                                                Edit
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t p-5" style="border-color:var(--line)">
                {{ $records->links() }}
            </div>
        @else
            <div class="px-5 py-16 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl text-2xl"
                     style="background:var(--bg)">
                    🏢
                </div>

                <h3 class="mt-4 font-bold">No {{ strtolower($config['title']) }} found</h3>

                <p class="mt-1 text-sm app-muted">
                    Try changing your search or create a new record.
                </p>

                @if(auth()->user()->hasAnyRole(['super_admin', 'operations_manager'])
                    && auth()->user()->can('create '.$config['permission']))
                    <a href="{{ route($type.'.create') }}"
                       class="mt-5 inline-flex rounded-xl bg-navy-700 px-5 py-3 text-sm font-bold text-white">
                        Add {{ $config['singular'] }}
                    </a>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection