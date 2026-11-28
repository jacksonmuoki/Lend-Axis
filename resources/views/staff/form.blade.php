
@extends('layouts.app')

@section('title', $staff ? 'Edit Staff' : 'Add Staff')
@section('page-title', $staff ? 'Edit Staff Member' : 'Add Staff Member')

@section('content')
@php
    $selectedRole = old('role', $staff?->getRoleNames()->first() ?? '');
    $selectedRegion = old('region_id', $staff?->region_id);
    $selectedArea = old('area_id', $staff?->area_id);
    $selectedBranch = old('branch_id', $staff?->branch_id);
@endphp

<div class="mx-auto max-w-5xl space-y-6">

    <div>
        <a href="{{ route('users.index') }}" class="inline-flex items-center gap-2 text-sm app-muted hover:underline">
            <i data-lucide="arrow-left" class="h-4 w-4"></i>
            Back to staff directory
        </a>
        <h2 class="mt-3 text-xl font-extrabold">{{ $staff ? 'Update staff information' : 'Create a staff account' }}</h2>
        <p class="mt-1 text-sm app-muted">Enter employee details and assign their access level.</p>
    </div>

    @if($errors->any())
        <div class="rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-700">
            <p class="font-bold">Please correct the following errors:</p>
            <ul class="mt-2 list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ $staff ? route('users.update', $staff) : route('users.store') }}"
          class="space-y-6">
        @csrf
        @if($staff)
            @method('PUT')
        @endif

        <div class="app-card p-5 sm:p-7">
            <div class="mb-6 flex items-center gap-3">
                <div class="rounded-xl bg-navy-50 p-3 text-navy-700">
                    <i data-lucide="user-round" class="h-5 w-5"></i>
                </div>
                <div>
                    <h3 class="font-extrabold">Personal Information</h3>
                    <p class="text-xs app-muted">Employee identification and contact details</p>
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-bold">Full name *</label>
                    <input name="name" value="{{ old('name', $staff?->name) }}"
                           required class="app-input" placeholder="Employee full name">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold">Email address *</label>
                    <input type="email" name="email" value="{{ old('email', $staff?->email) }}"
                           required class="app-input" placeholder="employee@company.com">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold">Employee number</label>
                    <input name="employee_number" value="{{ old('employee_number', $staff?->employee_number) }}"
                           class="app-input" placeholder="e.g. LA-001">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold">Phone number</label>
                    <input name="phone" value="{{ old('phone', $staff?->phone) }}"
                           class="app-input" placeholder="+254 7XX XXX XXX">
                </div>

                <div class="sm:col-span-2">
                    <label class="mb-2 block text-sm font-bold">Job title</label>
                    <input name="job_title" value="{{ old('job_title', $staff?->job_title) }}"
                           class="app-input" placeholder="e.g. Credit Officer">
                </div>
            </div>
        </div>

        <div class="app-card p-5 sm:p-7">
            <div class="mb-6 flex items-center gap-3">
                <div class="rounded-xl bg-teal-50 p-3 text-teal-700">
                    <i data-lucide="shield-check" class="h-5 w-5"></i>
                </div>
                <div>
                    <h3 class="font-extrabold">Access & Organisation</h3>
                    <p class="text-xs app-muted">Define the employee's role and working location</p>
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label class="mb-2 block text-sm font-bold">System role *</label>
                    <select name="role" id="staffRole" required class="app-input">
                        <option value="">Select role</option>
                        @foreach($roles as $role)
                            <option value="{{ $role }}" @selected($selectedRole === $role)>
                                {{ ucwords(str_replace('_', ' ', $role)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div id="regionField">
                    <label class="mb-2 block text-sm font-bold">Region</label>
                    <select name="region_id" id="regionSelect" class="app-input">
                        <option value="">Select region</option>
                        @foreach($regions as $region)
                            <option value="{{ $region->id }}"
                                @selected((string)$selectedRegion === (string)$region->id)>
                                {{ $region->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div id="areaField">
                    <label class="mb-2 block text-sm font-bold">Area</label>
                    <select name="area_id" id="areaSelect" class="app-input">
                        <option value="">Select area</option>
                        @foreach($areas as $area)
                            <option value="{{ $area->id }}"
                                data-region="{{ $area->region_id }}"
                                @selected((string)$selectedArea === (string)$area->id)>
                                {{ $area->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div id="branchField" class="sm:col-span-2">
                    <label class="mb-2 block text-sm font-bold">Branch</label>
                    <select name="branch_id" id="branchSelect" class="app-input">
                        <option value="">Select branch</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}"
                                data-area="{{ $branch->area_id }}"
                                @selected((string)$selectedBranch === (string)$branch->id)>
                                {{ $branch->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <p class="mt-4 rounded-xl p-4 text-xs app-muted" style="background:var(--bg)">
                Staff access is restricted according to their assigned role and organisational location.
                Head Office roles do not require a region, area or branch.
            </p>
        </div>

        <div class="app-card p-5 sm:p-7">
            <div class="mb-5 flex items-center gap-3">
                <div class="rounded-xl bg-amber-50 p-3 text-amber-700">
                    <i data-lucide="key-round" class="h-5 w-5"></i>
                </div>
                <div>
                    <h3 class="font-extrabold">Login Credentials</h3>
                    <p class="text-xs app-muted">
                        {{ $staff ? 'Leave password empty to keep the existing password.' : 'Create the employee login password.' }}
                    </p>
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-bold">
                        Password {{ $staff ? '' : '*' }}
                    </label>
                    <input type="password" name="password"
                           {{ $staff ? '' : 'required' }}
                           minlength="8" class="app-input"
                           autocomplete="new-password">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold">
                        Confirm password {{ $staff ? '' : '*' }}
                    </label>
                    <input type="password" name="password_confirmation"
                           {{ $staff ? '' : 'required' }}
                           minlength="8" class="app-input"
                           autocomplete="new-password">
                </div>
            </div>
        </div>

        <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">
            <a href="{{ route('users.index') }}"
               class="rounded-xl border px-6 py-3 text-center text-sm font-bold"
               style="border-color:var(--line)">Cancel</a>

            <button type="submit"
                    class="rounded-xl bg-navy-700 px-7 py-3 text-sm font-bold text-white hover:bg-navy-800">
                {{ $staff ? 'Save Changes' : 'Create Staff Account' }}
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const role = document.getElementById('staffRole');
    const region = document.getElementById('regionSelect');
    const area = document.getElementById('areaSelect');
    const branch = document.getElementById('branchSelect');

    const regionField = document.getElementById('regionField');
    const areaField = document.getElementById('areaField');
    const branchField = document.getElementById('branchField');

    function filterAreas() {
        [...area.options].forEach(option => {
            if (!option.value) return;
            option.hidden = region.value && option.dataset.region !== region.value;
        });

        if (area.selectedOptions[0]?.hidden) area.value = '';
        filterBranches();
    }

    function filterBranches() {
        [...branch.options].forEach(option => {
            if (!option.value) return;
            option.hidden = area.value && option.dataset.area !== area.value;
        });

        if (branch.selectedOptions[0]?.hidden) branch.value = '';
    }

    function updateFields() {
        const selected = role.value;

        const isHeadOffice = ['super_admin', 'operations_manager'].includes(selected);
        const isRegional = selected === 'regional_manager';
        const isArea = selected === 'area_manager';
        const isBranch = [
            'branch_manager', 'loan_officer', 'credit_officer',
            'cashier', 'accountant', 'auditor'
        ].includes(selected);

        regionField.hidden = isHeadOffice;
        areaField.hidden = isHeadOffice || isRegional;
        branchField.hidden = isHeadOffice || isRegional || isArea;

        region.required = isRegional || isArea || isBranch;
        area.required = isArea || isBranch;
        branch.required = isBranch;

        if (isHeadOffice) {
            region.value = '';
            area.value = '';
            branch.value = '';
        } else if (isRegional) {
            area.value = '';
            branch.value = '';
        } else if (isArea) {
            branch.value = '';
        }

        filterAreas();
    }

    role.addEventListener('change', updateFields);
    region.addEventListener('change', filterAreas);
    area.addEventListener('change', filterBranches);

    updateFields();
});
</script>
@endsection
