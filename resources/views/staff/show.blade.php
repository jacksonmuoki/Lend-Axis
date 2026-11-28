
@extends('layouts.app')

@section('title', 'Staff Profile')
@section('page-title', 'Staff Profile')

@section('content')
<div class="mx-auto max-w-5xl space-y-6">

    <a href="{{ route('users.index') }}" class="inline-flex items-center gap-2 text-sm app-muted hover:underline">
        <i data-lucide="arrow-left" class="h-4 w-4"></i>
        Back to staff directory
    </a>

    <div class="app-card overflow-hidden">
        <div class="p-6 sm:p-8">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
                <div class="flex h-20 w-20 items-center justify-center rounded-2xl bg-navy-50 text-3xl font-extrabold text-navy-700">
                    {{ strtoupper(substr($staff->name, 0, 1)) }}
                </div>

                <div class="flex-1">
                    <h2 class="text-2xl font-extrabold">{{ $staff->name }}</h2>
                    <p class="mt-1 app-muted">{{ $staff->job_title ?: 'Staff Member' }}</p>
                    <div class="mt-3 flex flex-wrap gap-2">
                        @foreach($staff->roles as $role)
                            <span class="rounded-full px-3 py-1 text-xs font-bold"
                                  style="background:var(--bg)">
                                {{ ucwords(str_replace('_', ' ', $role->name)) }}
                            </span>
                        @endforeach

                        <span class="rounded-full px-3 py-1 text-xs font-bold"
                              style="background:{{ $staff->is_active ? '#1f8a5b18' : '#b7791f18' }};color:{{ $staff->is_active ? '#1f8a5b' : '#b7791f' }}">
                            {{ $staff->is_active ? 'Active Account' : 'Inactive Account' }}
                        </span>
                    </div>
                </div>

                @can('edit staff')
                    <a href="{{ route('users.edit', $staff) }}"
                       class="rounded-xl bg-navy-700 px-5 py-3 text-center text-sm font-bold text-white">
                        Edit Profile
                    </a>
                @endcan
            </div>
        </div>
    </div>

    <div class="grid gap-5 md:grid-cols-2">
        <div class="app-card p-6">
            <h3 class="mb-5 font-extrabold">Personal Details</h3>

            <div class="space-y-5">
                <div>
                    <p class="text-xs app-muted">Employee Number</p>
                    <p class="mt-1 font-bold">{{ $staff->employee_number ?: '—' }}</p>
                </div>
                <div>
                    <p class="text-xs app-muted">Email Address</p>
                    <p class="mt-1 font-bold break-all">{{ $staff->email }}</p>
                </div>
                <div>
                    <p class="text-xs app-muted">Phone Number</p>
                    <p class="mt-1 font-bold">{{ $staff->phone ?: '—' }}</p>
                </div>
                <div>
                    <p class="text-xs app-muted">Job Title</p>
                    <p class="mt-1 font-bold">{{ $staff->job_title ?: '—' }}</p>
                </div>
                <div>
                    <p class="text-xs app-muted">Account Created</p>
                    <p class="mt-1 font-bold">{{ $staff->created_at?->format('d M Y, H:i') }}</p>
                </div>
            </div>
        </div>

        <div class="app-card p-6">
            <h3 class="mb-5 font-extrabold">Organisational Assignment</h3>

            <div class="space-y-5">
                <div>
                    <p class="text-xs app-muted">Region</p>
                    <p class="mt-1 font-bold">{{ $staff->region?->name ?? 'Head Office' }}</p>
                </div>
                <div>
                    <p class="text-xs app-muted">Area</p>
                    <p class="mt-1 font-bold">{{ $staff->area?->name ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-xs app-muted">Branch</p>
                    <p class="mt-1 font-bold">{{ $staff->branch?->name ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-xs app-muted">Last Updated</p>
                    <p class="mt-1 font-bold">{{ $staff->updated_at?->format('d M Y, H:i') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
