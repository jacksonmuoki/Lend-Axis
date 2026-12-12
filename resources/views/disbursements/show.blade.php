
@extends('layouts.app')

@section('content')
@php
    $customer = $application->customer;
    $product = $application->product;
    $frequency = ucfirst($application->repayment_frequency);

    $user = auth()->user();

    $canDisburse = $user
        && $user->is_active
        && $user->hasAnyRole(['super_admin', 'accountant'])
        && $user->can('disburse loans');

    $canUseDaraja = $canDisburse
        && ! empty($customer?->phone)
        && $application->processing_fee_status === 'paid';

    $registeredPhone = $customer?->phone ?? 'Not registered';
@endphp

<div class="mx-auto max-w-6xl space-y-6">

    {{-- Header --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <a href="{{ route('disbursements.index') }}"
               class="inline-flex items-center gap-2 text-sm font-semibold text-[#66758a] hover:text-[#1f5fa8]">
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
                Back to disbursements
            </a>

            <h1 class="mt-3 text-2xl font-extrabold text-[#14233a]">
                Review Loan Disbursement
            </h1>

            <p class="mt-1 text-sm text-[#66758a]">
                Application {{ $application->application_number }}
            </p>
        </div>

        <span class="inline-flex w-fit items-center gap-2 rounded-full bg-green-50 px-4 py-2 text-sm font-bold text-green-700">
            <i data-lucide="check-circle-2" class="h-4 w-4"></i>
            Final approval granted
        </span>
    </div>

    {{-- Messages --}}
    @foreach (['success', 'info', 'warning', 'error'] as $messageType)
        @if(session($messageType))
            @php
                $messageClasses = [
                    'success' => 'border-green-200 bg-green-50 text-green-800',
                    'info' => 'border-blue-200 bg-blue-50 text-blue-800',
                    'warning' => 'border-amber-200 bg-amber-50 text-amber-800',
                    'error' => 'border-red-200 bg-red-50 text-red-800',
                ];
            @endphp

            <div class="rounded-xl border px-4 py-3 text-sm {{ $messageClasses[$messageType] }}">
                {{ session($messageType) }}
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

    {{-- Customer and loan information --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

        <div class="space-y-6 lg:col-span-2">

            {{-- Customer details --}}
            <div class="rounded-[22px] border border-[#e2e8f0] bg-white p-5 shadow-sm">
                <div class="mb-5 flex items-center gap-3">
                    <div class="rounded-xl bg-blue-50 p-2.5 text-[#1f5fa8]">
                        <i data-lucide="user-round" class="h-5 w-5"></i>
                    </div>
                    <div>
                        <h2 class="font-bold text-[#14233a]">Customer information</h2>
                        <p class="text-xs text-[#66758a]">Registered borrower details</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <p class="text-xs text-[#66758a]">Customer name</p>
                        <p class="mt-1 font-bold text-[#14233a]">
                            {{ $customer?->first_name }}
                            {{ $customer?->middle_name }}
                            {{ $customer?->last_name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#66758a]">Customer number</p>
                        <p class="mt-1 font-semibold text-[#14233a]">
                            {{ $customer?->customer_number ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#66758a]">Registered M-Pesa phone</p>
                        <p class="mt-1 font-semibold text-[#14233a]">
                            {{ $registeredPhone }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#66758a]">National ID / Passport</p>
                        <p class="mt-1 font-semibold text-[#14233a]">
                            {{ $customer?->national_id ?? $customer?->passport_number ?? '—' }}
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
                </div>
            </div>

            {{-- Loan information --}}
            <div class="rounded-[22px] border border-[#e2e8f0] bg-white p-5 shadow-sm">
                <div class="mb-5 flex items-center gap-3">
                    <div class="rounded-xl bg-teal-50 p-2.5 text-[#0f7c8a]">
                        <i data-lucide="file-text" class="h-5 w-5"></i>
                    </div>
                    <div>
                        <h2 class="font-bold text-[#14233a]">Approved loan details</h2>
                        <p class="text-xs text-[#66758a]">Terms authorized by the approval process</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <p class="text-xs text-[#66758a]">Loan product</p>
                        <p class="mt-1 font-bold text-[#14233a]">
                            {{ $product?->name ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#66758a]">Application number</p>
                        <p class="mt-1 font-semibold text-[#14233a]">
                            {{ $application->application_number }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#66758a]">Requested amount</p>
                        <p class="mt-1 font-semibold text-[#14233a]">
                            KES {{ number_format((float) $application->requested_amount, 2) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#66758a]">Approved amount</p>
                        <p class="mt-1 text-xl font-extrabold text-[#1f5fa8]">
                            KES {{ number_format((float) $application->approved_amount, 2) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#66758a]">Repayment frequency</p>
                        <p class="mt-1 font-semibold text-[#14233a]">
                            {{ $frequency }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#66758a]">Repayment term</p>
                        <p class="mt-1 font-semibold text-[#14233a]">
                            {{ $application->approved_term }} {{ strtolower($frequency) }} instalments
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
                </div>
            </div>

            {{-- Processing fee --}}
            <div class="rounded-[22px] border border-[#e2e8f0] bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h2 class="font-bold text-[#14233a]">Processing fee verification</h2>
                        <p class="mt-1 text-xs text-[#66758a]">
                            The processing fee must be settled before disbursement.
                        </p>
                    </div>

                    @if($application->processing_fee_status === 'paid')
                        <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-bold text-green-700">
                            Paid
                        </span>
                    @else
                        <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-red-700">
                            Not paid
                        </span>
                    @endif
                </div>

                <div class="mt-4 flex items-center justify-between border-t border-[#e2e8f0] pt-4">
                    <span class="text-sm text-[#66758a]">Processing fee</span>
                    <span class="font-extrabold text-[#14233a]">
                        KES {{ number_format((float) $application->processing_fee_amount, 2) }}
                    </span>
                </div>
            </div>

            {{-- Approval history --}}
            <div class="rounded-[22px] border border-[#e2e8f0] bg-white p-5 shadow-sm">
                <h2 class="font-bold text-[#14233a]">Approval history</h2>

                <div class="mt-4 space-y-4">
                    @forelse($application->approvals->sortBy('created_at') as $approval)
                        <div class="flex gap-3">
                            <div class="mt-1 flex h-9 w-9 shrink-0 items-center justify-center rounded-full
                                {{ $approval->decision === 'approved' ? 'bg-green-50 text-green-700' : 'bg-slate-100 text-slate-600' }}">
                                <i data-lucide="{{ $approval->decision === 'approved' ? 'check' : 'clipboard-list' }}"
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
                                    {{ $approval->decided_at?->format('d M Y, H:i') ?? '—' }}
                                </p>
                                @if($approval->comments)
                                    <p class="mt-2 text-sm text-[#66758a]">
                                        {{ $approval->comments }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-[#66758a]">No approval records found.</p>
                    @endforelse
                </div>
            </div>

        </div>

        {{-- Disbursement methods --}}
        <div class="space-y-6 lg:col-span-1">

            {{-- Daraja M-Pesa disbursement --}}
            <div class="sticky top-6 rounded-[22px] border border-[#d5e5f5] bg-white p-5 shadow-sm">

                <div class="mb-5 flex items-center gap-3">
                    <div class="rounded-xl bg-green-50 p-2.5 text-green-700">
                        <i data-lucide="smartphone" class="h-5 w-5"></i>
                    </div>

                    <div>
                        <h2 class="text-lg font-extrabold text-[#14233a]">
                            M-Pesa disbursement
                        </h2>
                        <p class="text-xs text-[#66758a]">
                            Safaricom Daraja B2C
                        </p>
                    </div>
                </div>

                <div class="mb-5 rounded-2xl bg-[#eef3f9] p-4">
                    <p class="text-xs font-semibold text-[#66758a]">
                        Amount to send
                    </p>
                    <p class="mt-2 text-2xl font-extrabold text-[#12305a]">
                        KES {{ number_format((float) $application->approved_amount, 2) }}
                    </p>
                    <p class="mt-2 text-xs text-[#66758a]">
                        To {{ $registeredPhone }}
                    </p>
                </div>

                @if($canUseDaraja)

                    <form method="POST"
                          action="{{ route('disbursements.daraja', $application) }}"
                          class="space-y-5">
                        @csrf

                        <div>
                            <label for="daraja_first_payment_date"
                                   class="mb-2 block text-sm font-semibold text-[#14233a]">
                                First repayment date <span class="text-red-500">*</span>
                            </label>

                            <input type="date"
                                   id="daraja_first_payment_date"
                                   name="first_payment_date"
                                   min="{{ now()->toDateString() }}"
                                   value="{{ old('first_payment_date', now()->toDateString()) }}"
                                   required
                                   class="w-full rounded-xl border border-[#e2e8f0] px-4 py-3 text-sm text-[#14233a] focus:border-[#1f5fa8] focus:outline-none focus:ring-2 focus:ring-blue-100">
                        </div>

                        <div class="rounded-xl border border-blue-200 bg-blue-50 p-3 text-xs leading-5 text-blue-800">
                            Funds will be sent to the customer's registered phone number. The loan and repayment schedule will only be created after Safaricom confirms a successful payout.
                        </div>

                        <div class="rounded-xl border border-amber-200 bg-amber-50 p-3 text-xs leading-5 text-amber-800">
                            Do not submit another payout if the request times out or its status is uncertain. Check the Daraja transaction first.
                        </div>

                        <button type="submit"
                                onclick="return confirm('Send KES {{ number_format((float) $application->approved_amount, 2) }} to {{ $registeredPhone }} through Safaricom M-Pesa?');"
                                class="flex w-full items-center justify-center gap-2 rounded-xl bg-green-700 px-5 py-3.5 text-sm font-bold text-white transition hover:bg-green-800">
                            <i data-lucide="send" class="h-4 w-4"></i>
                            Send via M-Pesa
                        </button>
                    </form>

                @elseif(! $canDisburse)

                    <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                        You can view this application, but you do not have permission to initiate a disbursement.
                    </div>

                @elseif($application->processing_fee_status !== 'paid')

                    <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                        M-Pesa disbursement is blocked because the processing fee has not been paid.
                    </div>

                @else

                    <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                        The customer does not have a registered phone number. Update the customer record before initiating M-Pesa disbursement.
                    </div>

                @endif
            </div>

            {{-- Existing manual disbursement --}}
            <div class="rounded-[22px] border border-[#e2e8f0] bg-white p-5 shadow-sm">

                <div class="mb-5">
                    <h2 class="text-lg font-extrabold text-[#14233a]">
                        Manual disbursement
                    </h2>
                    <p class="mt-1 text-sm text-[#66758a]">
                        Record a cash, bank or externally completed M-Pesa payment.
                    </p>
                </div>

                <div class="mb-5 rounded-2xl bg-[#eef3f9] p-4">
                    <p class="text-xs font-semibold text-[#66758a]">
                        Approved principal
                    </p>
                    <p class="mt-2 text-2xl font-extrabold text-[#12305a]">
                        KES {{ number_format((float) $application->approved_amount, 2) }}
                    </p>
                    <p class="mt-2 text-xs text-[#66758a]">
                        {{ $application->approved_term }} {{ strtolower($frequency) }} instalments
                    </p>
                </div>

                @if($canDisburse && $application->processing_fee_status === 'paid')

                    <form method="POST"
                          action="{{ route('disbursements.store', $application) }}"
                          class="space-y-5">
                        @csrf

                        <div>
                            <label for="manual_first_payment_date"
                                   class="mb-2 block text-sm font-semibold text-[#14233a]">
                                First repayment date <span class="text-red-500">*</span>
                            </label>

                            <input type="date"
                                   id="manual_first_payment_date"
                                   name="first_payment_date"
                                   min="{{ now()->toDateString() }}"
                                   value="{{ old('first_payment_date') }}"
                                   required
                                   class="w-full rounded-xl border border-[#e2e8f0] px-4 py-3 text-sm text-[#14233a] focus:border-[#1f5fa8] focus:outline-none focus:ring-2 focus:ring-blue-100">
                        </div>

                        <div>
                            <label for="payment_method"
                                   class="mb-2 block text-sm font-semibold text-[#14233a]">
                                Disbursement method <span class="text-red-500">*</span>
                            </label>

                            <select id="payment_method"
                                    name="payment_method"
                                    required
                                    class="w-full rounded-xl border border-[#e2e8f0] px-4 py-3 text-sm text-[#14233a] focus:border-[#1f5fa8] focus:outline-none focus:ring-2 focus:ring-blue-100">
                                <option value="">Select method</option>
                                <option value="mpesa" @selected(old('payment_method') === 'mpesa')>M-Pesa (external/manual)</option>
                                <option value="bank" @selected(old('payment_method') === 'bank')>Bank transfer</option>
                                <option value="cash" @selected(old('payment_method') === 'cash')>Cash</option>
                            </select>
                        </div>

                        <div>
                            <label for="reference"
                                   class="mb-2 block text-sm font-semibold text-[#14233a]">
                                Transaction reference
                            </label>

                            <input type="text"
                                   id="reference"
                                   name="reference"
                                   value="{{ old('reference') }}"
                                   maxlength="150"
                                   placeholder="M-Pesa or bank reference"
                                   class="w-full rounded-xl border border-[#e2e8f0] px-4 py-3 text-sm text-[#14233a] focus:border-[#1f5fa8] focus:outline-none focus:ring-2 focus:ring-blue-100">
                        </div>

                        <div>
                            <label for="notes"
                                   class="mb-2 block text-sm font-semibold text-[#14233a]">
                                Disbursement notes
                            </label>

                            <textarea id="notes"
                                      name="notes"
                                      rows="3"
                                      maxlength="2000"
                                      placeholder="Optional notes..."
                                      class="w-full rounded-xl border border-[#e2e8f0] px-4 py-3 text-sm text-[#14233a] focus:border-[#1f5fa8] focus:outline-none focus:ring-2 focus:ring-blue-100">{{ old('notes') }}</textarea>
                        </div>

                        <div class="rounded-xl border border-amber-200 bg-amber-50 p-3 text-xs leading-5 text-amber-800">
                            Only use this form after funds have actually been released. Do not use it to record a pending Daraja request.
                        </div>

                        <button type="submit"
                                onclick="return confirm('Confirm that the approved loan funds have already been released to the customer?');"
                                class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#12305a] px-5 py-3.5 text-sm font-bold text-white transition hover:bg-[#1f5fa8]">
                            <i data-lucide="banknote" class="h-4 w-4"></i>
                            Confirm manual disbursement
                        </button>
                    </form>

                @elseif(! $canDisburse)

                    <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                        You do not have permission to perform a disbursement.
                    </div>

                @else

                    <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                        Disbursement is blocked because the processing fee has not been paid.
                    </div>

                @endif
            </div>
        </div>

    </div>
</div>
@endsection
