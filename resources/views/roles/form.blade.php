
@extends('layouts.app')

@section('title', $pageTitle)

@section('content')
@php
    $selected = old('permissions', $selectedPermissions);
    $selected = is_array($selected) ? array_map('intval', $selected) : [];
@endphp

<div class="mx-auto max-w-7xl space-y-6">

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-extrabold">{{ $pageTitle }}</h1>
            <p class="mt-1 text-sm app-muted">Define the role and choose the permissions it should have.</p>
        </div>

        <a href="{{ route('roles.index') }}"
           class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl border px-4 py-2 text-sm font-bold hover:bg-slate-50 dark:hover:bg-slate-800"
           style="border-color:var(--line)">
            <i data-lucide="arrow-left" class="h-4 w-4"></i>
            Back to roles
        </a>
    </div>

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800 dark:border-red-900 dark:bg-red-950/40 dark:text-red-300">
            <p class="font-bold">Please correct the following:</p>
            <ul class="mt-2 list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ $role ? route('roles.update', $role) : route('roles.store') }}"
          class="space-y-6">
        @csrf
        @if($role)
            @method('PUT')
        @endif

        <div class="app-card p-5 sm:p-6">
            <h2 class="font-extrabold">Role details</h2>
            <p class="mt-1 text-sm app-muted">Use a clear name that identifies the staff role.</p>

            <div class="mt-5 max-w-xl">
                <label for="name" class="mb-2 block text-sm font-bold">Role name</label>
                <input id="name"
                       name="name"
                       type="text"
                       required
                       maxlength="100"
                       value="{{ old('name', $role?->name) }}"
                       placeholder="e.g. senior_loan_officer"
                       class="app-input">
                <p class="mt-2 text-xs app-muted">Use letters, numbers, underscores or hyphens. The name is stored in lowercase.</p>
                @error('name')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="app-card overflow-hidden">
            <div class="flex flex-col gap-4 border-b p-5 sm:flex-row sm:items-center sm:justify-between"
                 style="border-color:var(--line)">
                <div>
                    <h2 class="font-extrabold">Permission assignments</h2>
                    <p class="mt-1 text-sm app-muted">Select what users with this role are allowed to do.</p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <button type="button" id="selectAll"
                            class="min-h-10 rounded-lg border px-3 py-2 text-xs font-bold hover:bg-slate-50 dark:hover:bg-slate-800"
                            style="border-color:var(--line)">
                        Select all
                    </button>
                    <button type="button" id="clearAll"
                            class="min-h-10 rounded-lg border px-3 py-2 text-xs font-bold hover:bg-slate-50 dark:hover:bg-slate-800"
                            style="border-color:var(--line)">
                        Clear all
                    </button>
                </div>
            </div>

            <div class="border-b px-5 py-3 text-sm app-muted" style="border-color:var(--line)">
                <span id="selectedCount" class="font-extrabold text-current">{{ count($selected) }}</span>
                permissions selected
            </div>

            <div class="divide-y" style="border-color:var(--line)">
                @foreach($groups as $groupName => $permissions)
                    @php
                        $groupIds = $permissions->pluck('id')->map(fn($id) => (int) $id)->all();
                        $groupSelected = count(array_intersect($groupIds, $selected));
                    @endphp

                    <section class="permission-group p-5" data-group="{{ Str::slug($groupName) }}">
                        <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h3 class="font-extrabold">{{ $groupName }}</h3>
                                <p class="mt-1 text-xs app-muted">
                                    {{ $permissions->count() }} available permissions
                                </p>
                            </div>

                            <label class="inline-flex min-h-9 cursor-pointer items-center gap-2 text-xs font-bold app-muted">
                                <input type="checkbox"
                                       class="group-toggle h-4 w-4 rounded border-slate-300 text-navy-700 focus:ring-navy-500"
                                       {{ $groupSelected === $permissions->count() ? 'checked' : '' }}>
                                Select group
                            </label>
                        </div>

                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach($permissions as $permission)
                                <label class="flex min-h-12 cursor-pointer items-center gap-3 rounded-xl border p-3 hover:bg-slate-50 dark:hover:bg-slate-800"
                                       style="border-color:var(--line)">
                                    <input type="checkbox"
                                           name="permissions[]"
                                           value="{{ $permission->id }}"
                                           class="permission-checkbox h-4 w-4 shrink-0 rounded border-slate-300 text-navy-700 focus:ring-navy-500"
                                           {{ in_array((int) $permission->id, $selected, true) ? 'checked' : '' }}>

                                    <span class="min-w-0">
                                        <span class="block text-sm font-semibold">
                                            {{ ucwords(str_replace(['_', '-'], ' ', $permission->name)) }}
                                        </span>
                                        <span class="mt-0.5 block break-all text-xs app-muted">
                                            {{ $permission->name }}
                                        </span>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </section>
                @endforeach
            </div>

            <div class="flex flex-col gap-3 border-t p-5 sm:flex-row sm:items-center sm:justify-between"
                 style="border-color:var(--line)">
                <p class="text-xs app-muted">
                    Changes take effect for users assigned to this role.
                </p>

                <div class="flex flex-col-reverse gap-2 sm:flex-row">
                    <a href="{{ route('roles.index') }}"
                       class="inline-flex min-h-11 items-center justify-center rounded-xl border px-5 py-3 text-sm font-bold"
                       style="border-color:var(--line)">
                        Cancel
                    </a>

                    <button type="submit"
                            class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-navy-700 px-6 py-3 text-sm font-bold text-white hover:bg-navy-800">
                        <i data-lucide="save" class="h-4 w-4"></i>
                        {{ $role ? 'Save changes' : 'Create role' }}
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const updateCount = () => {
        const boxes = [...document.querySelectorAll('.permission-checkbox')];
        document.getElementById('selectedCount').textContent =
            boxes.filter(box => box.checked).length;

        document.querySelectorAll('.permission-group').forEach(group => {
            const groupBoxes = [...group.querySelectorAll('.permission-checkbox')];
            const toggle = group.querySelector('.group-toggle');
            const checked = groupBoxes.filter(box => box.checked).length;

            toggle.checked = groupBoxes.length > 0 && checked === groupBoxes.length;
            toggle.indeterminate = checked > 0 && checked < groupBoxes.length;
        });
    };

    document.querySelectorAll('.permission-checkbox').forEach(box => {
        box.addEventListener('change', updateCount);
    });

    document.querySelectorAll('.group-toggle').forEach(toggle => {
        toggle.addEventListener('change', function () {
            const group = this.closest('.permission-group');

            group.querySelectorAll('.permission-checkbox').forEach(box => {
                box.checked = this.checked;
            });

            updateCount();
        });
    });

    document.getElementById('selectAll').addEventListener('click', function () {
        document.querySelectorAll('.permission-checkbox').forEach(box => {
            box.checked = true;
        });
        updateCount();
    });

    document.getElementById('clearAll').addEventListener('click', function () {
        document.querySelectorAll('.permission-checkbox').forEach(box => {
            box.checked = false;
        });
        updateCount();
    });

    updateCount();

    if (window.lucide) lucide.createIcons();
});
</script>
@endpush
