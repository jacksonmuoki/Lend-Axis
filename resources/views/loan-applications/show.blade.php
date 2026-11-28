
@extends('layouts.app')

@section('content')
@php
    $canSubmit = in_array($application->status, ['draft', 'returned'], true);

    $statusLabels = [
        'draft' => 'Draft',
        'returned' => 'Returned for Correction',
        'pending_branch_approval' => 'Pending Branch Manager',
        'pending_regional_approval' => 'Pending Regional Manager',
        'pending_super_admin_approval' => 'Pending Super Admin',
        'approved' => 'Fully Approved',
        'rejected' => 'Rejected',
        'disbursed' => 'Disbursed',
    ];

    $status = $statusLabels[$application->status] ?? ucfirst(str_replace('_', ' ', $application->status));
@endphp

<div class="space-y-6">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <a href="{{ route('loan-applications.index') }}"
               class="mb-3 inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-navy-700">
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
                Back to applications
            </a>

            <h1 class="text-2xl font-extrabold text-slate-800 dark:text-white">
                {{ $application->application_number }}
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Loan application details and approval progress.
            </p>
        </div>

        <span class="inline-flex w-fit rounded-full bg-blue-100 px-4 py-2 text-sm font-bold text-blue-800">
            {{ $status }}
        </span>
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <div class="app-card p-5">
            <p class="text-sm text-slate-500">Requested Amount</p>
            <p class="mt-2 text-2xl font-extrabold text-slate-800 dark:text-white">
                KES {{ number_format((float) $application->requested_amount, 2) }}
            </p>
        </div>

        <div class="app-card p-5">
            <p class="text-sm text-slate-500">Processing Fee</p>
            <p class="mt-2 text-2xl font-extrabold text-slate-800 dark:text-white">
                KES {{ number_format((float) $application->processing_fee_amount, 2) }}
            </p>
            <p class="mt-1 text-xs font-semibold text-green-600">
                {{ ucfirst($application->processing_fee_status) }}
            </p>
        </div>

        <div class="app-card p-5">
            <p class="text-sm text-slate-500">Repayment Term</p>
            <p class="mt-2 text-2xl font-extrabold text-slate-800 dark:text-white">
                {{ $application->repayment_term }}
            </p>
            <p class="mt-1 text-xs text-slate-500">
                {{ ucfirst($application->repayment_frequency) }}
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

        <div class="app-card p-6">
            <h2 class="mb-5 font-extrabold text-slate-800 dark:text-white">
                Customer Information
            </h2>

            <dl class="space-y-4 text-sm">
                <div>
                    <dt class="text-slate-500">Customer Name</dt>
                    <dd class="mt-1 font-bold text-slate-800 dark:text-white">
                        {{ $application->customer?->full_name ?? '—' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-slate-500">Customer Number</dt>
                    <dd class="mt-1 font-semibold text-slate-800 dark:text-white">
                        {{ $application->customer?->customer_number ?? '—' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-slate-500">National ID</dt>
                    <dd class="mt-1 font-semibold text-slate-800 dark:text-white">
                        {{ $application->customer?->national_id ?? '—' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-slate-500">Phone</dt>
                    <dd class="mt-1 font-semibold text-slate-800 dark:text-white">
                        {{ $application->customer?->phone ?? '—' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-slate-500">Branch</dt>
                    <dd class="mt-1 font-semibold text-slate-800 dark:text-white">
                        {{ $application->branch?->name ?? '—' }}
                    </dd>
                </div>
            </dl>
        </div>

        <div class="app-card p-6">
            <h2 class="mb-5 font-extrabold text-slate-800 dark:text-white">
                Loan Information
            </h2>

            <dl class="space-y-4 text-sm">
                <div>
                    <dt class="text-slate-500">Loan Product</dt>
                    <dd class="mt-1 font-bold text-slate-800 dark:text-white">
                        {{ $application->product?->name ?? '—' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-slate-500">Interest Rate</dt>
                    <dd class="mt-1 font-semibold text-slate-800 dark:text-white">
                        {{ number_format((float) $application->interest_rate, 2) }}%
                    </dd>
                </div>

                <div>
                    <dt class="text-slate-500">Interest Method</dt>
                    <dd class="mt-1 font-semibold text-slate-800 dark:text-white">
                        {{ ucfirst(str_replace('_', ' ', $application->interest_method)) }}
                    </dd>
                </div>

                <div>
                    <dt class="text-slate-500">Loan Officer</dt>
                    <dd class="mt-1 font-semibold text-slate-800 dark:text-white">
                        {{ $application->loanOfficer?->name ?? '—' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-slate-500">Booked On</dt>
                    <dd class="mt-1 font-semibold text-slate-800 dark:text-white">
                        {{ $application->created_at?->format('d M Y, h:i A') }}
                    </dd>
                </div>
            </dl>
        </div>
    </div>

    <div class="app-card p-6">
        <h2 class="mb-5 font-extrabold text-slate-800 dark:text-white">
            Guarantors
        </h2>

        @forelse($application->guarantors as $guarantor)
            <div class="flex flex-col gap-2 border-b border-slate-100 py-3 last:border-0 dark:border-slate-800 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="font-bold text-slate-800 dark:text-white">
                        {{ $guarantor->full_name }}
                    </p>
                    <p class="text-sm text-slate-500">
                        {{ $guarantor->national_id }} · {{ $guarantor->phone }}
                    </p>
                </div>

                <span class="text-sm font-semibold text-green-600">
                    {{ ucfirst($guarantor->status) }}
                </span>
            </div>
        @empty
            <p class="text-sm text-slate-500">No guarantors attached.</p>
        @endforelse
    </div>

    <div class="app-card p-6">
        <h2 class="mb-5 font-extrabold text-slate-800 dark:text-white">
            Approval History
        </h2>

        <div class="space-y-4">
            @forelse($application->approvalLogs as $log)
                <div class="border-l-2 border-navy-600 pl-4">
                    <p class="font-bold text-slate-800 dark:text-white">
                        {{ ucfirst(str_replace('_', ' ', $log->action)) }}
                        — {{ ucfirst($log->stage) }}
                    </p>

                    <p class="mt-1 text-xs text-slate-500">
                        {{ $log->performedBy?->name ?? 'Unknown user' }}
                        · {{ $log->performed_at?->format('d M Y, h:i A') }}
                    </p>

                    @if($log->comments)
                        <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">
                            {{ $log->comments }}
                        </p>
                    @endif
                </div>
            @empty
                <p class="text-sm text-slate-500">
                    No submission or approval actions recorded yet.
                </p>
            @endforelse
        </div>
    </div>

    @if($canSubmit)
        <div class="app-card border border-blue-200 p-6 dark:border-blue-900">
            <h2 class="font-extrabold text-slate-800 dark:text-white">
                Submit Application
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Confirm that the application details are correct before sending it to your Branch Manager.
            </p>

            <form method="POST"
                  action="{{ route('loan-applications.submit', $application) }}"
                  class="mt-5 space-y-4"
                  onsubmit="return confirm('Submit this application to the Branch Manager for approval?')">
                @csrf
                @method('PATCH')

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                        Submission comments (optional)
                    </label>

                    <textarea name="comments"
                              rows="3"
                              maxlength="2000"
                              class="app-input w-full"
                              placeholder="Add any relevant information for the reviewer..."></textarea>
                </div>

                <button type="submit"
                        class="inline-flex items-center justify-center rounded-xl bg-navy-700 px-6 py-3 text-sm font-bold text-white hover:bg-navy-800">
                    <i data-lucide="send" class="mr-2 h-4 w-4"></i>
                    Submit for Approval
                </button>
            </form>
        </div>
    @endif

</div>
@endsection
