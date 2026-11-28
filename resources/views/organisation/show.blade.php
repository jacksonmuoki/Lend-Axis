@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-5xl space-y-6">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <a href="{{ route($type.'.index') }}"
               class="text-sm font-semibold text-blue-600 hover:underline">
                ← Back to {{ $config['title'] }}
            </a>

            <h1 class="mt-3 text-2xl font-extrabold">{{ $record->name }}</h1>
            <p class="mt-1 text-sm app-muted">{{ $record->code }}</p>
        </div>

        @if(auth()->user()->hasAnyRole(['super_admin', 'operations_manager'])
            && auth()->user()->can('edit '.$config['permission']))
            <a href="{{ route($type.'.edit', $record->id) }}"
               class="rounded-xl bg-navy-700 px-5 py-3 text-center text-sm font-bold text-white">
                Edit {{ $config['singular'] }}
            </a>
        @endif
    </div>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
        <div class="app-card p-5 md:col-span-2">
            <h2 class="font-bold">Organisation information</h2>

            <dl class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <dt class="text-xs app-muted">Name</dt>
                    <dd class="mt-1 font-semibold">{{ $record->name }}</dd>
                </div>

                <div>
                    <dt class="text-xs app-muted">Code</dt>
                    <dd class="mt-1 font-semibold">{{ $record->code }}</dd>
                </div>

                @if($type === 'areas')
                    <div>
                        <dt class="text-xs app-muted">Region</dt>
                        <dd class="mt-1 font-semibold">{{ $record->region?->name ?? '—' }}</dd>
                    </div>
                @elseif($type === 'branches')
                    <div>
                        <dt class="text-xs app-muted">Area</dt>
                        <dd class="mt-1 font-semibold">{{ $record->area?->name ?? '—' }}</dd>
                    </div>

                    <div>
                        <dt class="text-xs app-muted">Region</dt>
                        <dd class="mt-1 font-semibold">
                            {{ $record->area?->region?->name ?? '—' }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-xs app-muted">Phone</dt>
                        <dd class="mt-1 font-semibold">{{ $record->phone ?: '—' }}</dd>
                    </div>

                    <div>
                        <dt class="text-xs app-muted">Email</dt>
                        <dd class="mt-1 font-semibold">{{ $record->email ?: '—' }}</dd>
                    </div>

                    <div>
                        <dt class="text-xs app-muted">City</dt>
                        <dd class="mt-1 font-semibold">{{ $record->city ?: '—' }}</dd>
                    </div>

                    <div>
                        <dt class="text-xs app-muted">Address</dt>
                        <dd class="mt-1 font-semibold">{{ $record->address ?: '—' }}</dd>
                    </div>
                @endif

                <div>
                    <dt class="text-xs app-muted">Created</dt>
                    <dd class="mt-1 font-semibold">{{ $record->created_at?->format('d M Y') }}</dd>
                </div>

                <div>
                    <dt class="text-xs app-muted">Status</dt>
                    <dd class="mt-1">
                        @if($record->is_active)
                            <span class="font-bold text-success">Active</span>
                        @else
                            <span class="font-bold text-danger">Inactive</span>
                        @endif
                    </dd>
                </div>

                <div class="sm:col-span-2">
                    <dt class="text-xs app-muted">Description</dt>
                    <dd class="mt-1">{{ $record->description ?: 'No description provided.' }}</dd>
                </div>
            </dl>
        </div>

        <div class="app-card p-5">
            <h2 class="font-bold">{{ $config['manager_label'] }}</h2>

            @if($manager)
                <div class="mt-5">
                    <div class="flex h-12 w-12 items-center justify-center rounded-full text-lg font-extrabold"
                         style="background:var(--bg)">
                        {{ strtoupper(substr($manager->name, 0, 1)) }}
                    </div>

                    <p class="mt-3 font-bold">{{ $manager->name }}</p>
                    <p class="mt-1 break-all text-xs app-muted">{{ $manager->email }}</p>
                </div>
            @else
                <p class="mt-5 text-sm app-muted">No manager assigned.</p>
            @endif
        </div>
    </div>

    @if($type === 'regions')
        <div class="app-card overflow-hidden">
            <div class="border-b p-5" style="border-color:var(--line)">
                <h2 class="font-bold">Areas in this Region</h2>
            </div>

            @forelse($record->areas as $area)
                <a href="{{ route('areas.show', $area->id) }}"
                   class="flex items-center justify-between border-b p-5 hover:bg-black/[0.02]"
                   style="border-color:var(--line)">
                    <div>
                        <p class="font-semibold">{{ $area->name }}</p>
                        <p class="mt-1 text-xs app-muted">{{ $area->code }}</p>
                    </div>
                    <span class="text-sm font-semibold text-blue-600">View →</span>
                </a>
            @empty
                <p class="p-5 text-sm app-muted">No areas have been added.</p>
            @endforelse
        </div>
    @elseif($type === 'areas')
        <div class="app-card overflow-hidden">
            <div class="border-b p-5" style="border-color:var(--line)">
                <h2 class="font-bold">Branches in this Area</h2>
            </div>

            @forelse($record->branches as $branch)
                <a href="{{ route('branches.show', $branch->id) }}"
                   class="flex items-center justify-between border-b p-5 hover:bg-black/[0.02]"
                   style="border-color:var(--line)">
                    <div>
                        <p class="font-semibold">{{ $branch->name }}</p>
                        <p class="mt-1 text-xs app-muted">{{ $branch->code }}</p>
                    </div>
                    <span class="text-sm font-semibold text-blue-600">View →</span>
                </a>
            @empty
                <p class="p-5 text-sm app-muted">No branches have been added.</p>
            @endforelse
        </div>
    @endif

    @if(auth()->user()->hasAnyRole(['super_admin', 'operations_manager'])
        && auth()->user()->can('edit '.$config['permission']))
        <div class="app-card flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-bold">Change status</h2>
                <p class="mt-1 text-xs app-muted">
                    {{ $record->is_active ? 'Deactivate this unit when it is no longer operating.' : 'Activate this unit to make it available again.' }}
                </p>
            </div>

            <form method="POST" action="{{ route($type.'.toggle', $record->id) }}">
                @csrf
                @method('PATCH')

                <button class="rounded-xl px-5 py-3 text-sm font-bold"
                        style="background:var(--btn)">
                    {{ $record->is_active ? 'Deactivate' : 'Activate' }}
                </button>
            </form>
        </div>
    @endif

    @if(auth()->user()->hasAnyRole(['super_admin', 'operations_manager'])
        && auth()->user()->can('delete '.$config['permission']))
        <div class="app-card flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-bold text-danger">Delete {{ $config['singular'] }}</h2>
                <p class="mt-1 text-xs app-muted">
                    Deletion is blocked if staff or dependent units are linked.
                </p>
            </div>

            <form method="POST"
                  action="{{ route($type.'.destroy', $record->id) }}"
                  onsubmit="return confirm('Are you sure you want to delete this record?')">
                @csrf
                @method('DELETE')

                <button class="rounded-xl bg-red-600 px-5 py-3 text-sm font-bold text-white">
                    Delete
                </button>
            </form>
        </div>
    @endif

</div>
@endsection