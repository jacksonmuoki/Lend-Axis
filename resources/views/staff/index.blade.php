
@extends('layouts.app')

@section('title', 'Staff Management')
@section('page-title', 'Staff Management')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-xl font-extrabold">Staff & Users</h2>
            <p class="mt-1 text-sm app-muted">Manage employee accounts, roles and organisational assignments.</p>
        </div>

        @can('create staff')
        <a href="{{ route('users.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-navy-700 px-5 py-3 text-sm font-bold text-white hover:bg-navy-800">
            <i data-lucide="user-plus" class="h-4 w-4"></i>
            Add Staff Member
        </a>
        @endcan
    </div>

    <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
        @foreach([
            ['Total Staff', $stats['total'], 'users', 'navy'],
            ['Active Accounts', $stats['active'], 'user-check', 'success'],
            ['Inactive Accounts', $stats['inactive'], 'user-x', 'warning'],
            ['Management Team', $stats['managers'], 'briefcase-business', 'teal'],
        ] as [$label, $value, $icon, $color])
            <div class="app-card p-5">
                <div class="flex items-center justify-between">
                    <span class="text-sm app-muted">{{ $label }}</span>
                    <i data-lucide="{{ $icon }}" class="h-5 w-5 app-muted"></i>
                </div>
                <p class="mt-4 text-3xl font-extrabold">{{ number_format($value) }}</p>
            </div>
        @endforeach
    </div>

    <div class="app-card p-4 sm:p-5">
        <form method="GET" action="{{ route('users.index') }}"
              class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">

            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Search name, email, phone or staff number..."
                   class="app-input sm:col-span-2">

            <select name="role" class="app-input">
                <option value="">All roles</option>
                @foreach($roles as $role)
                    <option value="{{ $role->name }}" @selected(request('role') === $role->name)>
                        {{ ucwords(str_replace('_', ' ', $role->name)) }}
                    </option>
                @endforeach
            </select>

            <select name="status" class="app-input">
                <option value="">All statuses</option>
                <option value="active" @selected(request('status') === 'active')>Active</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
            </select>

            <div class="flex gap-2 sm:col-span-2 lg:col-span-4">
                <button class="rounded-xl bg-navy-700 px-5 py-2.5 text-sm font-bold text-white">
                    Search
                </button>
                <a href="{{ route('users.index') }}"
                   class="rounded-xl border px-5 py-2.5 text-sm font-bold"
                   style="border-color:var(--line)">Clear</a>
            </div>
        </form>
    </div>

    <div class="app-card overflow-hidden">
        <div class="flex items-center justify-between border-b p-5" style="border-color:var(--line)">
            <div>
                <h3 class="font-extrabold">Employee Directory</h3>
                <p class="mt-1 text-xs app-muted">{{ $staff->total() }} staff records</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left text-sm">
                <thead style="background:var(--bg);color:var(--muted)">
                    <tr>
                        <th class="px-5 py-4 font-bold">Employee</th>
                        <th class="px-5 py-4 font-bold">Staff Number</th>
                        <th class="px-5 py-4 font-bold">Role</th>
                        <th class="px-5 py-4 font-bold">Organisation</th>
                        <th class="px-5 py-4 font-bold">Status</th>
                        <th class="px-5 py-4 text-right font-bold">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($staff as $person)
                        <tr class="border-t" style="border-color:var(--line)">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-navy-50 font-extrabold text-navy-700">
                                        {{ strtoupper(substr($person->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-bold">{{ $person->name }}</p>
                                        <p class="text-xs app-muted">{{ $person->email }}</p>
                                        <p class="text-xs app-muted">{{ $person->phone ?: 'No phone number' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4">{{ $person->employee_number ?: '—' }}</td>
                            <td class="px-5 py-4">
                                <div class="flex flex-wrap gap-1">
                                    @foreach($person->roles as $role)
                                        <span class="rounded-lg px-2 py-1 text-xs font-semibold"
                                              style="background:var(--bg)">
                                            {{ ucwords(str_replace('_', ' ', $role->name)) }}
                                        </span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-semibold">{{ $person->branch?->name ?? $person->area?->name ?? $person->region?->name ?? 'Head Office' }}</p>
                                <p class="text-xs app-muted">
                                    @if($person->branch)
                                        Branch
                                    @elseif($person->area)
                                        Area
                                    @elseif($person->region)
                                        Region
                                    @else
                                        Head Office
                                    @endif
                                </p>
                            </td>
                            <td class="px-5 py-4">
                                @if($person->is_active)
                                    <span class="rounded-full px-3 py-1 text-xs font-bold"
                                          style="background:#1f8a5b18;color:#1f8a5b">Active</span>
                                @else
                                    <span class="rounded-full px-3 py-1 text-xs font-bold"
                                          style="background:#b7791f18;color:#b7791f">Inactive</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    @can('view staff')
                                    <a href="{{ route('users.show', $person) }}"
                                       class="rounded-lg border p-2" style="border-color:var(--line)"
                                       title="View">
                                        <i data-lucide="eye" class="h-4 w-4"></i>
                                    </a>
                                    @endcan

                                    @can('edit staff')
                                    <a href="{{ route('users.edit', $person) }}"
                                       class="rounded-lg border p-2" style="border-color:var(--line)"
                                       title="Edit">
                                        <i data-lucide="pencil" class="h-4 w-4"></i>
                                    </a>

                                    @if($person->id !== auth()->id())
                                    <form method="POST" action="{{ route('users.toggle', $person) }}"
                                          onsubmit="return confirm('Change this staff account status?')">
                                        @csrf
                                        @method('PATCH')
                                        <button class="rounded-lg border p-2" style="border-color:var(--line)"
                                                title="{{ $person->is_active ? 'Deactivate' : 'Activate' }}">
                                            <i data-lucide="{{ $person->is_active ? 'user-x' : 'user-check' }}"
                                               class="h-4 w-4"></i>
                                        </button>
                                    </form>
                                    @endif
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-16 text-center">
                                <i data-lucide="users" class="mx-auto h-10 w-10 app-muted"></i>
                                <p class="mt-3 font-bold">No staff members found</p>
                                <p class="mt-1 text-sm app-muted">Try changing your search filters or add a staff member.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t p-5" style="border-color:var(--line)">
            {{ $staff->links() }}
        </div>
    </div>
</div>
@endsection
