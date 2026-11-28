@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">

    <div>
        <a href="{{ route($type.'.index') }}"
           class="text-sm font-semibold text-blue-600 hover:underline">
            ← Back to {{ $config['title'] }}
        </a>

        <h1 class="mt-3 text-2xl font-extrabold">
            {{ $record ? 'Edit '.$config['singular'] : 'Create '.$config['singular'] }}
        </h1>

        <p class="mt-1 text-sm app-muted">
            Enter the organisation details below.
        </p>
    </div>

    <form
        method="POST"
        action="{{ $record ? route($type.'.update', $record->id) : route($type.'.store') }}"
        class="space-y-6"
    >
        @csrf
        @if($record)
            @method('PUT')
        @endif

        <div class="app-card space-y-5 p-6">
            <div>
                <h2 class="font-bold">Basic information</h2>
                <p class="mt-1 text-xs app-muted">Name and identification details.</p>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-semibold">Name *</label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', $record?->name) }}"
                        required
                        class="app-input"
                        placeholder="{{ $config['singular'] }} name"
                    >
                    @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold">Code *</label>
                    <input
                        type="text"
                        name="code"
                        value="{{ old('code', $record?->code) }}"
                        required
                        class="app-input"
                        placeholder="e.g. {{ strtoupper(substr($type, 0, 3)) }}001"
                    >
                    @error('code') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            @if($type === 'areas')
                <div>
                    <label class="mb-2 block text-sm font-semibold">Parent Region *</label>
                    <select name="region_id" required class="app-input">
                        <option value="">Select region</option>
                        @foreach($parents as $parent)
                            <option value="{{ $parent->id }}"
                                @selected(old('region_id', $record?->region_id) == $parent->id)>
                                {{ $parent->name }} ({{ $parent->code }})
                            </option>
                        @endforeach
                    </select>
                    @error('region_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            @endif

            @if($type === 'branches')
                <div>
                    <label class="mb-2 block text-sm font-semibold">Parent Area *</label>
                    <select name="area_id" required class="app-input">
                        <option value="">Select area</option>
                        @foreach($parents as $parent)
                            <option value="{{ $parent->id }}"
                                @selected(old('area_id', $record?->area_id) == $parent->id)>
                                {{ $parent->name }} — {{ $parent->region?->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('area_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-semibold">Phone</label>
                        <input
                            name="phone"
                            value="{{ old('phone', $record?->phone) }}"
                            class="app-input"
                            placeholder="Phone number"
                        >
                        @error('phone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold">Email</label>
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email', $record?->email) }}"
                            class="app-input"
                            placeholder="branch@example.com"
                        >
                        @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold">City / Town</label>
                        <input
                            name="city"
                            value="{{ old('city', $record?->city) }}"
                            class="app-input"
                            placeholder="City or town"
                        >
                        @error('city') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold">Address</label>
                        <input
                            name="address"
                            value="{{ old('address', $record?->address) }}"
                            class="app-input"
                            placeholder="Physical address"
                        >
                        @error('address') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            @endif

            <div>
                <label class="mb-2 block text-sm font-semibold">Description</label>
                <textarea
                    name="description"
                    rows="3"
                    class="app-input"
                    placeholder="Optional description..."
                >{{ old('description', $record?->description) }}</textarea>
                @error('description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="app-card space-y-5 p-6">
            <div>
                <h2 class="font-bold">{{ $config['manager_label'] }} assignment</h2>
                <p class="mt-1 text-xs app-muted">
                    Select an existing user who already has the appropriate manager role.
                </p>
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold">
                    {{ $config['manager_label'] }}
                </label>

                <select name="manager_id" class="app-input">
                    <option value="">No manager assigned</option>

                    @foreach($managers as $manager)
                        <option
                            value="{{ $manager->id }}"
                            @selected(old('manager_id', $assignedManager?->id) == $manager->id)
                        >
                            {{ $manager->name }} — {{ $manager->email }}
                        </option>
                    @endforeach
                </select>

                @error('manager_id')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror

                <p class="mt-2 text-xs app-muted">
                    If the manager is not listed, create their user account and assign the
                    {{ str_replace('_', ' ', $config['manager_role']) }} role first.
                </p>
            </div>
        </div>

        <div class="app-card flex items-center justify-between gap-4 p-6">
            <div>
                <p class="font-bold">Active status</p>
                <p class="mt-1 text-xs app-muted">
                    Inactive units should not be used for new organisational assignments.
                </p>
            </div>

            <label class="inline-flex cursor-pointer items-center gap-2">
                <input
                    type="hidden"
                    name="is_active"
                    value="0"
                >
                <input
                    type="checkbox"
                    name="is_active"
                    value="1"
                    class="h-5 w-5 rounded"
                    @checked(old('is_active', $record?->is_active ?? true))
                >
                <span class="text-sm font-semibold">Active</span>
            </label>
        </div>

        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
            <a href="{{ route($type.'.index') }}"
               class="rounded-xl px-6 py-3 text-center text-sm font-bold"
               style="background:var(--btn)">
                Cancel
            </a>

            <button
                type="submit"
                class="rounded-xl bg-navy-700 px-7 py-3 text-sm font-bold text-white hover:bg-navy-800"
            >
                {{ $record ? 'Save Changes' : 'Create '.$config['singular'] }}
            </button>
        </div>
    </form>
</div>
@endsection