
@extends('layouts.app')

@section('title', 'Roles & Permissions')

@section('content')
<div class="mx-auto max-w-7xl space-y-6">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight">Roles & Permissions</h1>
            <p class="mt-1 text-sm app-muted">Control what each staff role can access and manage.</p>
        </div>

        <a href="{{ route('roles.create') }}"
           class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-navy-700 px-5 py-3 text-sm font-bold text-white hover:bg-navy-800">
            <i data-lucide="plus" class="h-4 w-4"></i>
            Create role
        </a>
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-semibold text-green-800 dark:border-green-900 dark:bg-green-950/40 dark:text-green-300">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-800 dark:border-red-900 dark:bg-red-950/40 dark:text-red-300">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="app-card p-5">
            <p class="text-sm app-muted">Total roles</p>
            <p class="mt-2 text-3xl font-extrabold">{{ $roles->count() }}</p>
        </div>
        <div class="app-card p-5">
            <p class="text-sm app-muted">Assigned users</p>
            <p class="mt-2 text-3xl font-extrabold">{{ $roles->sum('users_count') }}</p>
        </div>
        <div class="app-card p-5">
            <p class="text-sm app-muted">Available permissions</p>
            <p class="mt-2 text-3xl font-extrabold">
                {{ \Spatie\Permission\Models\Permission::where('guard_name', 'web')->count() }}
            </p>
        </div>
    </div>

    <div class="app-card overflow-hidden">
        <div class="border-b p-5" style="border-color:var(--line)">
            <h2 class="font-extrabold">System roles</h2>
            <p class="mt-1 text-sm app-muted">Manage role access and permission assignments.</p>
        </div>

        <div class="divide-y" style="border-color:var(--line)">
            @forelse($roles as $role)
                @php
                    $protected = in_array($role->name, ['super_admin', 'operations_manager']);
                @endphp

                <div class="flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex min-w-0 items-start gap-3">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-navy-50 text-navy-700 dark:bg-slate-800 dark:text-blue-300">
                            <i data-lucide="shield-check" class="h-5 w-5"></i>
                        </div>

                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-extrabold">{{ ucwords(str_replace('_', ' ', $role->name)) }}</h3>
                                @if($protected)
                                    <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-bold text-amber-800 dark:bg-amber-950/50 dark:text-amber-300">Protected</span>
                                @endif
                            </div>
                            <p class="mt-1 text-xs app-muted">{{ $role->name }}</p>
                            <div class="mt-3 flex flex-wrap gap-3 text-xs app-muted">
                                <span><strong class="text-current">{{ $role->users_count }}</strong> users</span>
                                <span><strong class="text-current">{{ $role->permissions_count }}</strong> permissions</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        @if(!$protected)
                            <a href="{{ route('roles.edit', $role) }}"
                               class="inline-flex min-h-10 items-center gap-2 rounded-lg border px-3 py-2 text-sm font-bold hover:bg-slate-50 dark:hover:bg-slate-800"
                               style="border-color:var(--line)">
                                <i data-lucide="pencil" class="h-4 w-4"></i>
                                Edit permissions
                            </a>

                            <form method="POST" action="{{ route('roles.destroy', $role) }}"
                                  onsubmit="return confirm('Delete this role? This action cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="inline-flex min-h-10 items-center gap-2 rounded-lg border border-red-200 px-3 py-2 text-sm font-bold text-red-700 hover:bg-red-50 dark:border-red-900 dark:text-red-300 dark:hover:bg-red-950/40">
                                    <i data-lucide="trash-2" class="h-4 w-4"></i>
                                    Delete
                                </button>
                            </form>
                        @else
                            <span class="text-xs font-semibold app-muted">System role cannot be modified</span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-10 text-center">
                    <i data-lucide="shield" class="mx-auto h-10 w-10 app-muted"></i>
                    <p class="mt-3 font-bold">No roles found</p>
                    <p class="mt-1 text-sm app-muted">Run your role and permission seeder first.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    if (window.lucide) lucide.createIcons();
</script>
@endpush
