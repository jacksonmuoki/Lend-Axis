
@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <a href="{{ route('guarantors.index') }}"
               class="mb-3 inline-flex items-center gap-2 text-sm font-semibold app-muted hover:text-navy-700">
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
                Back to customers
            </a>

            <h1 class="text-2xl font-extrabold">{{ $guarantor->full_name }}</h1>
            <p class="mt-1 text-sm app-muted">
                Guarantor record #{{ $guarantor->id }}
            </p>
        </div>

        <div class="flex flex-wrap gap-2">

            @can('edit guarantors')
                <a href="{{ route('guarantors.edit', $guarantor) }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-navy-700 px-5 py-3 text-sm font-bold text-white">
                    <i data-lucide="pencil" class="h-4 w-4"></i>
                    Edit details
                </a>
            @endcan

        </div>
    </div>

    {{-- Status and guarantee --}}
    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

        <div class="app-card p-5">
            <p class="text-sm font-semibold app-muted">Guarantee amount</p>
            <p class="mt-3 text-2xl font-extrabold tabular-nums">
                KES {{ number_format((float)$guarantor->guarantee_amount, 2) }}
            </p>
        </div>

        <div class="app-card p-5">
            <p class="text-sm font-semibold app-muted">Monthly income</p>
            <p class="mt-3 text-2xl font-extrabold tabular-nums">
                KES {{ number_format((float)$guarantor->monthly_income, 2) }}
            </p>
        </div>

        <div class="app-card p-5">
            <p class="text-sm font-semibold app-muted">Guarantor status</p>

            @php
                $statusStyles = [
                    'pending' => 'bg-amber-100 text-amber-800',
                    'active' => 'bg-green-100 text-green-800',
                    'rejected' => 'bg-red-100 text-red-800',
                    'released' => 'bg-slate-100 text-slate-700',
                ];
            @endphp

            <span class="mt-3 inline-flex rounded-full px-4 py-2 text-sm font-bold {{ $statusStyles[$guarantor->status] ?? 'bg-slate-100 text-slate-700' }}">
                {{ ucfirst($guarantor->status) }}
            </span>
        </div>

    </div>

    {{-- Status update --}}
    @can('edit guarantors')
        <div class="app-card p-5">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="font-extrabold">Update guarantor status</h2>
                    <p class="mt-1 text-sm app-muted">
                        Change the current status of this guarantee record.
                    </p>
                </div>

                <form action="{{ route('guarantors.status', $guarantor) }}"
                      method="POST"
                      class="flex flex-wrap gap-2">
                    @csrf
                    @method('PATCH')

                    <select name="status" class="app-input min-w-40">
                        @foreach(['pending', 'active', 'rejected', 'released'] as $status)
                            <option value="{{ $status }}" @selected($guarantor->status === $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit"
                            class="rounded-xl bg-navy-700 px-5 py-3 text-sm font-bold text-white">
                        Update
                    </button>
                </form>
            </div>
        </div>
    @endcan

    {{-- Customer --}}
    <div class="app-card p-5 sm:p-6">
        <h2 class="font-extrabold">Customer being guaranteed</h2>

        <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2">

            <div>
                <p class="text-xs font-semibold app-muted">Customer name</p>
                <p class="mt-1 font-bold">
                    {{ $guarantor->customer?->first_name }}
                    {{ $guarantor->customer?->middle_name }}
                    {{ $guarantor->customer?->last_name }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold app-muted">Customer number</p>
                <p class="mt-1 font-bold">
                    {{ $guarantor->customer?->customer_number ?? '—' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold app-muted">Customer phone</p>
                <p class="mt-1 font-bold">
                    {{ $guarantor->customer?->phone ?? '—' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold app-muted">Branch</p>
                <p class="mt-1 font-bold">
                    {{ $guarantor->customer?->branch?->name ?? '—' }}
                </p>
            </div>

        </div>
    </div>

    {{-- Personal details --}}
    <div class="app-card p-5 sm:p-6">
        <h2 class="font-extrabold">Personal information</h2>

        <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

            @foreach([
                'National ID' => $guarantor->national_id,
                'Phone' => $guarantor->phone,
                'Alternative phone' => $guarantor->alternative_phone,
                'Email' => $guarantor->email,
                'Relationship' => $guarantor->relationship,
                'Occupation' => $guarantor->occupation,
                'Employer' => $guarantor->employer_name,
                'County' => $guarantor->county,
                'Sub-county' => $guarantor->sub_county,
                'Ward' => $guarantor->ward,
                'Village / Estate' => $guarantor->village,
            ] as $label => $value)

                <div>
                    <p class="text-xs font-semibold app-muted">{{ $label }}</p>
                    <p class="mt-1 font-semibold">{{ $value ?: '—' }}</p>
                </div>

            @endforeach

            <div class="sm:col-span-2 lg:col-span-3">
                <p class="text-xs font-semibold app-muted">Physical address</p>
                <p class="mt-1 font-semibold">
                    {{ $guarantor->physical_address ?: '—' }}
                </p>
            </div>

        </div>
    </div>

    {{-- Notes --}}
    <div class="app-card p-5 sm:p-6">
        <h2 class="font-extrabold">Additional notes</h2>
        <p class="mt-3 whitespace-pre-line text-sm app-muted">
            {{ $guarantor->notes ?: 'No additional notes recorded.' }}
        </p>
    </div>

    {{-- Record information --}}
    <div class="app-card p-5">
        <h2 class="font-extrabold">Record information</h2>

        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <p class="text-xs font-semibold app-muted">Registered by</p>
                <p class="mt-1 font-semibold">
                    {{ $guarantor->createdBy?->name ?? 'System' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold app-muted">Registration date</p>
                <p class="mt-1 font-semibold">
                    {{ $guarantor->created_at?->format('d M Y, h:i A') ?? '—' }}
                </p>
            </div>
        </div>
    </div>

    @can('delete guarantors')
        @if($guarantor->status !== 'active')
            <div class="flex justify-end">
                <form action="{{ route('guarantors.destroy', $guarantor) }}"
                      method="POST"
                      onsubmit="return confirm('Are you sure you want to delete this guarantor record?')">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="rounded-xl border border-red-200 px-5 py-3 text-sm font-bold text-red-600 hover:bg-red-50">
                        Delete guarantor
                    </button>
                </form>
            </div>
        @endif
    @endcan

</div>
@endsection
