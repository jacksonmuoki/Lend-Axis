
@extends('layouts.app')

@section('content')
@php
    $user = auth()->user();

    $isSuperAdmin = $user->hasRole('super_admin');

    $canApprove = $user->can('approve loan applications');
    $canReject = $user->can('reject loan applications');
    $canReturn = $user->can('return loan applications');

    $pendingStage = $application->status === 'pending_branch_approval'
        ? 'branch'
        : ($application->status === 'pending_regional_approval'
            ? 'regional'
            : ($application->status === 'pending_super_admin_approval'
                ? 'super_admin'
                : null));

    $isPending = $application->status === 'submitted'
        || in_array($application->status, [
            'pending_branch_approval',
            'pending_regional_approval',
            'pending_super_admin_approval',
        ], true);

    $canTakeDecision = $isPending && (
        $isSuperAdmin ||
        ($user->hasRole('branch_manager') && $pendingStage === 'branch') ||
        ($user->hasRole('regional_manager') && $pendingStage === 'regional')
    );

    $currency = 'KES';
@endphp

<div class="mx-auto max-w-7xl space-y-6">

    {{-- Header --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <a href="{{ route('approvals.index') }}"
               class="inline-flex items-center gap-2 text-sm font-semibold text-[#66758a] hover:text-[#1f5fa8]">
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
                Back to approvals
            </a>

            <h1 class="mt-3 text-2xl font-extrabold text-[#14233a]">
                Loan Application Review
            </h1>

            <p class="mt-1 text-sm text-[#66758a]">
                {{ $application->application_number }}
            </p>
        </div>

        <span class="inline-flex w-fit items-center rounded-full px-4 py-2 text-xs font-bold
            {{ $application->status === 'approved' ? 'bg-green-50 text-green-700' : '' }}
            {{ in_array($application->status, ['rejected', 'returned']) ? 'bg-red-50 text-red-700' : '' }}
            {{ $isPending ? 'bg-amber-50 text-amber-700' : '' }}
            {{ $application->status === 'disbursed' ? 'bg-blue-50 text-blue-700' : '' }}">
            {{ ucwords(str_replace('_', ' ', $application->status)) }}
        </span>
    </div>

    {{-- Flash messages --}}
    @foreach(['success' => 'green', 'error' => 'red', 'info' => 'blue'] as $key => $color)
        @if(session($key))
            <div class="rounded-xl border border-{{ $color }}-200 bg-{{ $color }}-50 px-4 py-3 text-sm text-{{ $color }}-800">
                {{ session($key) }}
            </div>
        @endif
    @endforeach

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4">
            <p class="font-bold text-red-800">Please correct the following:</p>
            <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-700">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Super Admin override notice --}}
    @if($isSuperAdmin && $isPending)
        <div class="rounded-xl border border-blue-200 bg-blue-50 p-4">
            <div class="flex items-start gap-3">
                <i data-lucide="shield-check" class="mt-0.5 h-5 w-5 text-blue-700"></i>
                <div>
                    <p class="font-bold text-blue-900">Super Admin override authority</p>
                    <p class="mt-1 text-sm leading-6 text-blue-800">
                        You can approve, reject or return this application at its current pending stage.
                        Any override will be recorded in the approval audit history.
                    </p>
                </div>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

        {{-- Main content --}}
        <div class="space-y-6 xl:col-span-2">

            {{-- Customer information --}}
            <section class="rounded-[22px] border border-[#e2e8f0] bg-white p-5 shadow-sm">
                <div class="mb-5 flex items-center gap-3">
                    <div class="rounded-xl bg-blue-50 p-2.5 text-[#1f5fa8]">
                        <i data-lucide="user-round" class="h-5 w-5"></i>
                    </div>
                    <div>
                        <h2 class="font-bold text-[#14233a]">Customer information</h2>
                        <p class="text-xs text-[#66758a]">Borrower registered details</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <p class="text-xs text-[#66758a]">Customer name</p>
                        <p class="mt-1 font-bold text-[#14233a]">
                            {{ $application->customer?->first_name }}
                            {{ $application->customer?->middle_name }}
                            {{ $application->customer?->last_name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#66758a]">Customer number</p>
                        <p class="mt-1 font-semibold text-[#14233a]">
                            {{ $application->customer?->customer_number ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#66758a]">Phone</p>
                        <p class="mt-1 font-semibold text-[#14233a]">
                            {{ $application->customer?->phone ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#66758a]">National ID / Passport</p>
                        <p class="mt-1 font-semibold text-[#14233a]">
                            {{ $application->customer?->national_id ?? $application->customer?->passport_number ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#66758a]">Customer approval</p>
                        <p class="mt-1 font-semibold text-green-700">
                            {{ ucfirst($application->customer?->approval_status ?? 'unknown') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#66758a]">Loan limit</p>
                        <p class="mt-1 font-semibold text-[#14233a]">
                            {{ $currency }} {{ number_format((float) ($application->customer?->loan_limit ?? 0), 2) }}
                        </p>
                    </div>
                </div>
            </section>

            {{-- Loan details --}}
            <section class="rounded-[22px] border border-[#e2e8f0] bg-white p-5 shadow-sm">
                <div class="mb-5 flex items-center gap-3">
                    <div class="rounded-xl bg-teal-50 p-2.5 text-[#0f7c8a]">
                        <i data-lucide="file-text" class="h-5 w-5"></i>
                    </div>
                    <div>
                        <h2 class="font-bold text-[#14233a]">Loan details</h2>
                        <p class="text-xs text-[#66758a]">Requested and approved financing terms</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <p class="text-xs text-[#66758a]">Loan product</p>
                        <p class="mt-1 font-bold text-[#14233a]">
                            {{ $application->product?->name ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#66758a]">Requested amount</p>
                        <p class="mt-1 font-bold text-[#14233a]">
                            KES {{ number_format((float) $application->requested_amount, 2) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#66758a]">Approved amount</p>
                        <p class="mt-1 font-bold text-[#1f5fa8]">
                            KES {{ number_format((float) ($application->approved_amount ?? 0), 2) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#66758a]">Repayment term</p>
                        <p class="mt-1 font-semibold text-[#14233a]">
                            {{ $application->approved_term ?? $application->repayment_term }}
                            {{ ucfirst($application->repayment_frequency) }} instalments
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#66758a]">Interest rate</p>
                        <p class="mt-1 font-semibold text-[#14233a]">
                            {{ number_format((float) $application->interest_rate, 2) }}%
                            {{ ucfirst($application->interest_rate_basis) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#66758a]">Interest method</p>
                        <p class="mt-1 font-semibold text-[#14233a]">
                            {{ ucwords(str_replace('_', ' ', $application->interest_method)) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#66758a]">Processing fee</p>
                        <p class="mt-1 font-semibold text-[#14233a]">
                            KES {{ number_format((float) $application->processing_fee_amount, 2) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#66758a]">Processing fee status</p>
                        <span class="mt-1 inline-flex rounded-full px-3 py-1 text-xs font-bold
                            {{ $application->processing_fee_status === 'paid' ? 'bg-green-50 text-green-700' : 'bg-amber-50 text-amber-700' }}">
                            {{ ucfirst($application->processing_fee_status ?? 'unpaid') }}
                        </span>
                    </div>
                </div>

                @if($application->loan_officer_notes)
                    <div class="mt-5 rounded-xl bg-[#f8fafc] p-4">
                        <p class="text-xs font-bold text-[#66758a]">Loan officer notes</p>
                        <p class="mt-2 whitespace-pre-line text-sm text-[#14233a]">
                            {{ $application->loan_officer_notes }}
                        </p>
                    </div>
                @endif
            </section>

            {{-- Organisation and officer --}}
            <section class="rounded-[22px] border border-[#e2e8f0] bg-white p-5 shadow-sm">
                <h2 class="font-bold text-[#14233a]">Organisation and booking details</h2>

                <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <p class="text-xs text-[#66758a]">Region</p>
                        <p class="mt-1 font-semibold text-[#14233a]">
                            {{ $application->branch?->area?->region?->name ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#66758a]">Area</p>
                        <p class="mt-1 font-semibold text-[#14233a]">
                            {{ $application->branch?->area?->name ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#66758a]">Branch</p>
                        <p class="mt-1 font-semibold text-[#14233a]">
                            {{ $application->branch?->name ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#66758a]">Loan officer</p>
                        <p class="mt-1 font-semibold text-[#14233a]">
                            {{ $application->loanOfficer?->name ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#66758a]">Booked by</p>
                        <p class="mt-1 font-semibold text-[#14233a]">
                            {{ $application->bookedBy?->name ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#66758a]">Application date</p>
                        <p class="mt-1 font-semibold text-[#14233a]">
                            {{ $application->created_at?->format('d M Y, H:i') ?? '—' }}
                        </p>
                    </div>
                </div>
            </section>

            {{-- Guarantors --}}
            <section class="rounded-[22px] border border-[#e2e8f0] bg-white p-5 shadow-sm">
                <h2 class="font-bold text-[#14233a]">Loan guarantors</h2>

                <div class="mt-4 space-y-3">
                    @forelse($application->guarantors as $guarantor)
                        <div class="flex flex-col justify-between gap-2 rounded-xl border border-[#e2e8f0] p-4 sm:flex-row sm:items-center">
                            <div>
                                <p class="font-semibold text-[#14233a]">
                                    {{ $guarantor->full_name }}
                                </p>
                                <p class="mt-1 text-xs text-[#66758a]">
                                    {{ $guarantor->phone ?? 'No phone recorded' }}
                                </p>
                            </div>

                            <div class="text-sm font-semibold text-[#14233a]">
                                Guarantee:
                                KES {{ number_format((float) ($guarantor->pivot?->guarantee_amount ?? 0), 2) }}
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-[#66758a]">No guarantors attached to this application.</p>
                    @endforelse
                </div>
            </section>

            {{-- Approval history --}}
            <section class="rounded-[22px] border border-[#e2e8f0] bg-white p-5 shadow-sm">
                <h2 class="font-bold text-[#14233a]">Approval history</h2>

                <div class="mt-5 space-y-4">
                    @forelse($application->approvals->sortBy('created_at') as $approval)
                        <div class="flex gap-3">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full
                                {{ in_array($approval->decision, ['approved', 'overridden']) ? 'bg-green-50 text-green-700' : ($approval->decision === 'rejected' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700') }}">
                                <i data-lucide="{{ in_array($approval->decision, ['approved', 'overridden']) ? 'check' : ($approval->decision === 'rejected' ? 'x' : 'clock') }}"
                                   class="h-4 w-4"></i>
                            </div>

                            <div class="min-w-0 flex-1">
                                <p class="font-semibold text-[#14233a]">
                                    {{ ucwords(str_replace('_', ' ', $approval->stage)) }}
                                    — {{ ucfirst($approval->decision) }}
                                </p>

                                <p class="mt-1 text-xs text-[#66758a]">
                                    {{ $approval->approver?->name ?? 'System' }}
                                    ·
                                    {{ $approval->decided_at?->format('d M Y, H:i') ?? 'Pending' }}
                                </p>

                                @if($approval->comments)
                                    <p class="mt-2 text-sm text-[#66758a]">
                                        {{ $approval->comments }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-[#66758a]">No approval decisions recorded yet.</p>
                    @endforelse
                </div>

                @if($application->approvalLogs->isNotEmpty())
                    <div class="mt-6 border-t border-[#e2e8f0] pt-5">
                        <h3 class="font-bold text-[#14233a]">Override and audit activity</h3>

                        <div class="mt-4 space-y-3">
                            @foreach($application->approvalLogs->sortBy('performed_at') as $log)
                                <div class="rounded-xl bg-[#f8fafc] p-4">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <p class="text-sm font-bold text-[#14233a]">
                                            {{ ucwords(str_replace('_', ' ', $log->action)) }}
                                        </p>

                                        <p class="text-xs text-[#66758a]">
                                            {{ $log->performed_at?->format('d M Y, H:i') }}
                                        </p>
                                    </div>

                                    <p class="mt-1 text-xs text-[#66758a]">
                                        {{ $log->performedBy?->name ?? 'System' }}
                                        · {{ ucfirst($log->stage) }}
                                    </p>

                                    @if($log->comments)
                                        <p class="mt-2 text-sm text-[#66758a]">
                                            {{ $log->comments }}
                                        </p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </section>

        </div>

        {{-- Decision panel --}}
        <aside class="xl:col-span-1">
            <div class="space-y-5 xl:sticky xl:top-6">

                <section class="rounded-[22px] border border-[#e2e8f0] bg-white p-5 shadow-sm">
                    <h2 class="text-lg font-extrabold text-[#14233a]">
                        Approval decision
                    </h2>

                    <p class="mt-1 text-sm text-[#66758a]">
                        Review the application before taking action.
                    </p>

                    <div class="mt-5 rounded-xl bg-[#f8fafc] p-4">
                        <p class="text-xs text-[#66758a]">Current approval stage</p>
                        <p class="mt-1 font-bold text-[#14233a]">
                            @if($pendingStage)
                                {{ ucwords(str_replace('_', ' ', $pendingStage)) }}
                            @else
                                {{ ucwords(str_replace('_', ' ', $application->status)) }}
                            @endif
                        </p>
                    </div>

                    @if($canTakeDecision && ($canApprove || $canReject || $canReturn))

                        {{-- Approve --}}
                        @if($canApprove)
                            <form method="POST"
                                  action="{{ route('approvals.approve', $application) }}"
                                  class="mt-5 space-y-4"
                                  onsubmit="return confirm('Are you sure you want to approve this application?');">
                                @csrf
                                @method('PATCH')

                                @if($isSuperAdmin)
                                    <div class="rounded-xl border border-blue-200 bg-blue-50 p-3">
                                        <p class="text-xs font-bold text-blue-900">
                                            Final approval / override terms
                                        </p>
                                        <p class="mt-1 text-xs text-blue-800">
                                            Enter the final amount and term to authorize disbursement.
                                        </p>
                                    </div>

                                    <div>
                                        <label for="approved_amount"
                                               class="mb-2 block text-sm font-semibold text-[#14233a]">
                                            Approved amount (KES)
                                        </label>

                                        <input type="number"
                                               name="approved_amount"
                                               id="approved_amount"
                                               min="0.01"
                                               max="{{ $application->requested_amount }}"
                                               step="0.01"
                                               value="{{ old('approved_amount', $application->approved_amount ?? $application->requested_amount) }}"
                                               required
                                               class="w-full rounded-xl border border-[#e2e8f0] px-4 py-3 text-sm focus:border-[#1f5fa8] focus:outline-none focus:ring-2 focus:ring-blue-100">
                                    </div>

                                    <div>
                                        <label for="approved_term"
                                               class="mb-2 block text-sm font-semibold text-[#14233a]">
                                            Approved repayment term
                                        </label>

                                        <input type="number"
                                               name="approved_term"
                                               id="approved_term"
                                               min="1"
                                               max="{{ $application->product?->maximum_term ?? $application->repayment_term }}"
                                               value="{{ old('approved_term', $application->approved_term ?? $application->repayment_term) }}"
                                               required
                                               class="w-full rounded-xl border border-[#e2e8f0] px-4 py-3 text-sm focus:border-[#1f5fa8] focus:outline-none focus:ring-2 focus:ring-blue-100">
                                        <p class="mt-1 text-xs text-[#66758a]">
                                            {{ ucfirst($application->repayment_frequency) }} instalments
                                        </p>
                                    </div>
                                @endif

                                <div>
                                    <label for="approve_comments"
                                           class="mb-2 block text-sm font-semibold text-[#14233a]">
                                        Approval comments
                                    </label>

                                    <textarea name="comments"
                                              id="approve_comments"
                                              rows="3"
                                              maxlength="2000"
                                              placeholder="Enter approval comments..."
                                              class="w-full rounded-xl border border-[#e2e8f0] px-4 py-3 text-sm focus:border-[#1f5fa8] focus:outline-none focus:ring-2 focus:ring-blue-100">{{ old('comments') }}</textarea>
                                </div>

                                <button type="submit"
                                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#1f8a5b] px-4 py-3 text-sm font-bold text-white transition hover:bg-green-700">
                                    <i data-lucide="check-circle-2" class="h-4 w-4"></i>
                                    {{ $isSuperAdmin ? 'Approve / Override' : 'Approve application' }}
                                </button>
                            </form>
                        @endif

                        {{-- Reject --}}
                        @if($canReject)
                            <form method="POST"
                                  action="{{ route('approvals.reject', $application) }}"
                                  class="mt-5 space-y-3"
                                  onsubmit="return confirm('Are you sure you want to reject this application?');">
                                @csrf
                                @method('PATCH')

                                <label for="reject_comments"
                                       class="block text-sm font-semibold text-[#14233a]">
                                    Rejection reason
                                </label>

                                <textarea name="comments"
                                          id="reject_comments"
                                          rows="3"
                                          required
                                          maxlength="2000"
                                          placeholder="Explain why the application is rejected..."
                                          class="w-full rounded-xl border border-[#e2e8f0] px-4 py-3 text-sm focus:border-red-400 focus:outline-none focus:ring-2 focus:ring-red-100">{{ old('comments') }}</textarea>

                                <button type="submit"
                                        class="flex w-full items-center justify-center gap-2 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-bold text-red-700 transition hover:bg-red-100">
                                    <i data-lucide="x-circle" class="h-4 w-4"></i>
                                    Reject application
                                </button>
                            </form>
                        @endif

                        {{-- Return --}}
                        @if($canReturn)
                            <form method="POST"
                                  action="{{ route('approvals.return', $application) }}"
                                  class="mt-5 space-y-3"
                                  onsubmit="return confirm('Return this application for correction?');">
                                @csrf
                                @method('PATCH')

                                <label for="return_comments"
                                       class="block text-sm font-semibold text-[#14233a]">
                                    Return reason
                                </label>

                                <textarea name="comments"
                                          id="return_comments"
                                          rows="3"
                                          required
                                          maxlength="2000"
                                          placeholder="Explain what needs to be corrected..."
                                          class="w-full rounded-xl border border-[#e2e8f0] px-4 py-3 text-sm focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-100">{{ old('comments') }}</textarea>

                                <button type="submit"
                                        class="flex w-full items-center justify-center gap-2 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-bold text-amber-800 transition hover:bg-amber-100">
                                    <i data-lucide="corner-up-left" class="h-4 w-4"></i>
                                    Return for correction
                                </button>
                            </form>
                        @endif

                    @elseif($isPending)
                        <div class="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                            You can view this application, but you do not have permission to make a decision at this stage.
                        </div>

                    @else
                        <div class="mt-5 rounded-xl border border-[#e2e8f0] bg-[#f8fafc] p-4 text-sm text-[#66758a]">
                            This application is no longer awaiting an approval decision.
                        </div>
                    @endif
                </section>

            </div>
        </aside>

    </div>
</div>
@endsection
