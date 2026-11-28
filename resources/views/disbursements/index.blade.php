
@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Page heading --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm font-semibold text-[#1f5fa8]">Loans / Finance</p>
            <h1 class="mt-1 text-2xl font-extrabold text-[#14233a]">
                Loan Disbursements
            </h1>
            <p class="mt-1 text-sm text-[#66758a]">
                Manage approved loans and monitor completed disbursements.
            </p>
        </div>
    </div>

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            {{ session('error') }}
        </div>
    @endif

    @if(session('info'))
        <div class="rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-800">
            {{ session('info') }}
        </div>
    @endif

    {{-- Summary cards --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

        <div class="rounded-[22px] border border-[#e2e8f0] bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-[#66758a]">Awaiting disbursement</p>
                <span class="rounded-xl bg-blue-50 p-2 text-[#1f5fa8]">
                    <i data-lucide="clock-3" class="h-5 w-5"></i>
                </span>
            </div>

            <p class="mt-3 text-3xl font-extrabold text-[#14233a]">
                {{ number_format($statistics['approved_count'] ?? 0) }}
            </p>

            <p class="mt-1 text-xs text-[#66758a]">
                Finally approved applications
            </p>
        </div>

        <div class="rounded-[22px] border border-[#e2e8f0] bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-[#66758a]">Completed disbursements</p>
                <span class="rounded-xl bg-green-50 p-2 text-[#1f8a5b]">
                    <i data-lucide="check-circle-2" class="h-5 w-5"></i>
                </span>
            </div>

            <p class="mt-3 text-3xl font-extrabold text-[#14233a]">
                {{ number_format($statistics['disbursed_count'] ?? 0) }}
            </p>

            <p class="mt-1 text-xs text-[#66758a]">
                Successfully disbursed loans
            </p>
        </div>

        <div class="rounded-[22px] border border-[#e2e8f0] bg-white p-5 shadow-sm sm:col-span-2 xl:col-span-1">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-[#66758a]">Total disbursed</p>
                <span class="rounded-xl bg-teal-50 p-2 text-[#0f7c8a]">
                    <i data-lucide="wallet" class="h-5 w-5"></i>
                </span>
            </div>

            <p class="mt-3 text-3xl font-extrabold text-[#14233a]">
                KES {{ number_format($statistics['total_disbursed'] ?? 0, 2) }}
            </p>

            <p class="mt-1 text-xs text-[#66758a]">
                Total recorded disbursement value
            </p>
        </div>

    </div>

    {{-- Approved applications --}}
    <div class="overflow-hidden rounded-[22px] border border-[#e2e8f0] bg-white shadow-sm">

        <div class="flex flex-col justify-between gap-3 border-b border-[#e2e8f0] p-5 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-lg font-bold text-[#14233a]">
                    Ready for disbursement
                </h2>
                <p class="mt-1 text-sm text-[#66758a]">
                    Applications that have received final approval.
                </p>
            </div>

            <span class="inline-flex w-fit items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-[#1f5fa8]">
                {{ $approvedApplications->total() }} applications
            </span>
        </div>

        @if($approvedApplications->count())
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#e2e8f0]">
                    <thead class="bg-[#f8fafc]">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wide text-[#66758a]">
                                Application
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wide text-[#66758a]">
                                Customer
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wide text-[#66758a]">
                                Product
                            </th>
                            <th class="px-5 py-3 text-right text-xs font-bold uppercase tracking-wide text-[#66758a]">
                                Approved amount
                            </th>
                            <th class="px-5 py-3 text-center text-xs font-bold uppercase tracking-wide text-[#66758a]">
                                Term
                            </th>
                            <th class="px-5 py-3 text-center text-xs font-bold uppercase tracking-wide text-[#66758a]">
                                Status
                            </th>
                            <th class="px-5 py-3 text-right text-xs font-bold uppercase tracking-wide text-[#66758a]">
                                Action
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#e2e8f0] bg-white">
                        @foreach($approvedApplications as $application)
                            <tr class="transition hover:bg-[#f8fafc]">
                                <td class="whitespace-nowrap px-5 py-4">
                                    <p class="font-bold text-[#14233a]">
                                        {{ $application->application_number }}
                                    </p>
                                    <p class="mt-1 text-xs text-[#66758a]">
                                        {{ $application->created_at?->format('d M Y') }}
                                    </p>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    <p class="font-semibold text-[#14233a]">
                                        {{ $application->customer?->first_name }}
                                        {{ $application->customer?->last_name }}
                                    </p>
                                    <p class="mt-1 text-xs text-[#66758a]">
                                        {{ $application->customer?->customer_number ?? '—' }}
                                    </p>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    <p class="font-medium text-[#14233a]">
                                        {{ $application->product?->name ?? '—' }}
                                    </p>
                                    <p class="mt-1 text-xs text-[#66758a]">
                                        {{ ucfirst($application->repayment_frequency) }}
                                    </p>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-right">
                                    <p class="font-bold text-[#14233a]">
                                        KES {{ number_format((float) $application->approved_amount, 2) }}
                                    </p>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-center">
                                    {{ $application->approved_term }}
                                    {{ ucfirst($application->repayment_frequency) }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-center">
                                    <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-bold text-green-700">
                                        Approved
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-right">
                                    <a href="{{ route('disbursements.show', $application) }}"
                                       class="inline-flex items-center gap-2 rounded-xl bg-[#12305a] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#1f5fa8]">
                                        Review
                                        <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-[#e2e8f0] p-5">
                {{ $approvedApplications->links() }}
            </div>
        @else
            <div class="px-6 py-14 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#eef3f9] text-[#1f5fa8]">
                    <i data-lucide="wallet" class="h-7 w-7"></i>
                </div>

                <h3 class="mt-4 font-bold text-[#14233a]">
                    No loans awaiting disbursement
                </h3>

                <p class="mx-auto mt-2 max-w-md text-sm text-[#66758a]">
                    Applications will appear here after completing the required approval stages.
                </p>
            </div>
        @endif
    </div>

    {{-- Recent disbursements --}}
    <div class="overflow-hidden rounded-[22px] border border-[#e2e8f0] bg-white shadow-sm">

        <div class="border-b border-[#e2e8f0] p-5">
            <h2 class="text-lg font-bold text-[#14233a]">
                Disbursement history
            </h2>
            <p class="mt-1 text-sm text-[#66758a]">
                Recently completed loan disbursements.
            </p>
        </div>

        @if($disbursements->count())
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#e2e8f0]">
                    <thead class="bg-[#f8fafc]">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wide text-[#66758a]">
                                Loan
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wide text-[#66758a]">
                                Customer
                            </th>
                            <th class="px-5 py-3 text-right text-xs font-bold uppercase tracking-wide text-[#66758a]">
                                Amount
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wide text-[#66758a]">
                                Method
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wide text-[#66758a]">
                                Disbursed by
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wide text-[#66758a]">
                                Date
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#e2e8f0]">
                        @foreach($disbursements as $disbursement)
                            <tr class="hover:bg-[#f8fafc]">
                                <td class="whitespace-nowrap px-5 py-4 font-bold text-[#14233a]">
                                    {{ $disbursement->loan?->loan_number ?? '—' }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    <p class="font-semibold text-[#14233a]">
                                        {{ $disbursement->loan?->customer?->first_name }}
                                        {{ $disbursement->loan?->customer?->last_name }}
                                    </p>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-right font-bold text-[#14233a]">
                                    KES {{ number_format((float) $disbursement->amount, 2) }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-[#66758a]">
                                    {{ strtoupper($disbursement->payment_method) }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-[#66758a]">
                                    {{ $disbursement->disbursedBy?->name ?? '—' }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-[#66758a]">
                                    {{ $disbursement->disbursed_at?->format('d M Y, H:i') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-[#e2e8f0] p-5">
                {{ $disbursements->links() }}
            </div>
        @else
            <div class="px-6 py-10 text-center text-sm text-[#66758a]">
                No disbursement records yet.
            </div>
        @endif

    </div>

</div>
@endsection
