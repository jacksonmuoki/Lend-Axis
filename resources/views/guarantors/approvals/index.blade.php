
@extends('layouts.app')

@section('content')

<style>
    .guarantor-container {
        border-radius: 8px !important;
        box-shadow: none !important;
    }

    .guarantor-container.app-card {
        border-radius: 8px !important;
        box-shadow: none !important;
    }

    .guarantor-container button,
    .guarantor-container textarea,
    .guarantor-container summary,
    .guarantor-container input,
    .guarantor-container select,
    .guarantor-container .app-input {
        border-radius: 8px !important;
        box-shadow: none !important;
    }
</style>

<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-extrabold">Guarantor Approvals</h1>
        <p class="mt-1 text-sm app-muted">
            Review guarantor registrations and approve or reject pending submissions.
        </p>
    </div>

    @if(session('success'))
        <div class="guarantor-container rounded-xl border border-green-200 bg-green-50 p-4 text-sm font-semibold text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="guarantor-container rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Statistics --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

        <div class="app-card guarantor-container p-5">
            <p class="text-sm font-semibold app-muted">Pending review</p>
            <p class="mt-3 text-3xl font-extrabold tabular-nums">
                {{ number_format($pendingCount) }}
            </p>
            <span class="guarantor-container mt-2 inline-flex rounded-full bg-amber-50 px-3 py-1 text-xs font-bold text-amber-700">
                Awaiting decision
            </span>
        </div>

        <div class="app-card guarantor-container p-5">
            <p class="text-sm font-semibold app-muted">Approved</p>
            <p class="mt-3 text-3xl font-extrabold tabular-nums">
                {{ number_format($approvedCount) }}
            </p>
            <span class="guarantor-container mt-2 inline-flex rounded-full bg-green-50 px-3 py-1 text-xs font-bold text-green-700">
                Active guarantors
            </span>
        </div>

        <div class="app-card guarantor-container p-5">
            <p class="text-sm font-semibold app-muted">Rejected</p>
            <p class="mt-3 text-3xl font-extrabold tabular-nums">
                {{ number_format($rejectedCount) }}
            </p>
            <span class="guarantor-container mt-2 inline-flex rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-red-700">
                Not approved
            </span>
        </div>

    </div>

    {{-- Approval queue --}}
    <div class="app-card guarantor-container overflow-hidden">

        <div class="border-b p-5" style="border-color:var(--line)">
            <h2 class="font-extrabold">Pending guarantor applications</h2>
            <p class="mt-1 text-sm app-muted">
                Review the customer and guarantor information before making a decision.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1050px] text-left">

                <thead style="background:var(--bg)">
                    <tr class="text-xs font-bold uppercase tracking-wider app-muted">
                        <th class="px-5 py-4">Guarantor</th>
                        <th class="px-5 py-4">Customer</th>
                        <th class="px-5 py-4">Contact</th>
                        <th class="px-5 py-4">Proposed amount</th>
                        <th class="px-5 py-4">Submitted by</th>
                        <th class="px-5 py-4">Date</th>
                        <th class="px-5 py-4 text-right">Decision</th>
                    </tr>
                </thead>

                <tbody class="divide-y" style="border-color:var(--line)">

                    @forelse($guarantors as $guarantor)

                        <tr class="align-top">

                            <td class="px-5 py-4">
                                <p class="font-bold">{{ $guarantor->full_name }}</p>
                                <p class="mt-1 text-xs app-muted">
                                    ID: {{ $guarantor->national_id ?: 'Not provided' }}
                                </p>
                                <p class="mt-1 text-xs app-muted">
                                    {{ $guarantor->relationship ?: 'Relationship not specified' }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-bold">
                                    {{ $guarantor->customer?->first_name }}
                                    {{ $guarantor->customer?->middle_name }}
                                    {{ $guarantor->customer?->last_name }}
                                </p>
                                <p class="mt-1 text-xs app-muted">
                                    {{ $guarantor->customer?->customer_number ?? '—' }}
                                </p>
                                <p class="mt-1 text-xs app-muted">
                                    {{ $guarantor->customer?->branch?->name ?? '—' }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                <p class="text-sm font-semibold">{{ $guarantor->phone }}</p>
                                <p class="mt-1 text-xs app-muted">{{ $guarantor->email ?: 'No email' }}</p>
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-extrabold tabular-nums">
                                    KES {{ number_format((float)$guarantor->guarantee_amount, 2) }}
                                </p>
                                <p class="mt-1 text-xs app-muted">
                                    Income: KES {{ number_format((float)$guarantor->monthly_income, 2) }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                <p class="text-sm font-semibold">
                                    {{ $guarantor->createdBy?->name ?? 'Unknown' }}
                                </p>
                                <p class="mt-1 text-xs app-muted">
                                    {{ $guarantor->customer?->loanOfficer?->name ?? '—' }}
                                </p>
                            </td>

                            <td class="px-5 py-4 text-sm">
                                {{ $guarantor->created_at?->format('d M Y') }}
                                <p class="mt-1 text-xs app-muted">
                                    {{ $guarantor->created_at?->format('h:i A') }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex min-w-[190px] flex-col gap-2">

                                    <form action="{{ route('guarantor-approvals.approve', $guarantor) }}"
                                          method="POST"
                                          onsubmit="return confirm('Approve this guarantor registration?')">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="guarantor-container flex w-full items-center justify-center gap-2 rounded-lg bg-green-700 px-3 py-2.5 text-xs font-bold text-white hover:bg-green-800">
                                            <i data-lucide="check-circle" class="h-4 w-4"></i>
                                            Approve
                                        </button>
                                    </form>

                                    <details class="group">
                                        <summary class="guarantor-container flex cursor-pointer list-none items-center justify-center gap-2 rounded-lg border border-red-200 px-3 py-2.5 text-xs font-bold text-red-700 hover:bg-red-50">
                                            <i data-lucide="x-circle" class="h-4 w-4"></i>
                                            Reject
                                        </summary>

                                        <form action="{{ route('guarantor-approvals.reject', $guarantor) }}"
                                              method="POST"
                                              class="guarantor-container mt-2 space-y-2 rounded-xl border p-3"
                                              style="border-color:var(--line)">
                                            @csrf
                                            @method('PATCH')

                                            <label class="block text-xs font-bold">
                                                Reason for rejection
                                            </label>

                                            <textarea name="rejection_reason"
                                                      rows="3"
                                                      required
                                                      minlength="5"
                                                      maxlength="2000"
                                                      class="app-input guarantor-container text-xs"
                                                      placeholder="Explain why this guarantor is being rejected..."></textarea>

                                            <button type="submit"
                                                    onclick="return confirm('Reject this guarantor registration?')"
                                                    class="guarantor-container w-full rounded-lg bg-red-700 px-3 py-2.5 text-xs font-bold text-white hover:bg-red-800">
                                                Confirm rejection
                                            </button>
                                        </form>
                                    </details>

                                </div>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-16 text-center">
                                <div class="guarantor-container mx-auto flex h-14 w-14 items-center justify-center rounded-2xl"
                                     style="background:var(--bg)">
                                    <i data-lucide="clipboard-check" class="h-7 w-7 app-muted"></i>
                                </div>

                                <h3 class="mt-4 font-extrabold">No pending approvals</h3>
                                <p class="mt-2 text-sm app-muted">
                                    New guarantor registrations awaiting your review will appear here.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        @if($guarantors->hasPages())
            <div class="border-t p-5" style="border-color:var(--line)">
                {{ $guarantors->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
