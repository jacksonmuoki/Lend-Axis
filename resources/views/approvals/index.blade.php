@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-800">
                Loan Approvals
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Review and process loan applications awaiting your decision.
            </p>
        </div>

        <div class="rounded-xl bg-blue-50 px-4 py-3 text-sm font-semibold text-blue-800">
            Approval Stage:
            {{ ucwords(str_replace('_', ' ', $stage)) }}
        </div>
    </div>

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Summary cards --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        @foreach([
            ['label' => 'Awaiting My Approval', 'value' => $counts['pending'] ?? 0, 'color' => 'blue'],
            ['label' => 'Finally Approved', 'value' => $counts['approved'] ?? 0, 'color' => 'green'],
            ['label' => 'Rejected', 'value' => $counts['rejected'] ?? 0, 'color' => 'red'],
            ['label' => 'Returned', 'value' => $counts['returned'] ?? 0, 'color' => 'amber'],
        ] as $card)

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">
                    {{ $card['label'] }}
                </p>

                <p class="mt-3 text-3xl font-extrabold text-slate-800">
                    {{ number_format($card['value']) }}
                </p>
            </div>

        @endforeach

    </div>

    {{-- Applications table --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-col justify-between gap-2 border-b border-slate-100 p-5 sm:flex-row sm:items-center">
            <div>
                <h2 class="font-bold text-slate-800">
                    Pending Applications
                </h2>
                <p class="mt-1 text-xs text-slate-500">
                    Applications assigned to your approval stage.
                </p>
            </div>

            <span class="text-sm text-slate-500">
                {{ $applications->total() }} applications
            </span>
        </div>

        @if($applications->count())

            <div class="overflow-x-auto">
                <table class="w-full min-w-[900px] text-left text-sm">

                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-4">Application</th>
                            <th class="px-5 py-4">Customer</th>
                            <th class="px-5 py-4">Branch</th>
                            <th class="px-5 py-4">Loan Product</th>
                            <th class="px-5 py-4 text-right">Amount</th>
                            <th class="px-5 py-4">Booked By</th>
                            <th class="px-5 py-4">Date</th>
                            <th class="px-5 py-4 text-right">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @foreach($applications as $application)

                            <tr class="transition hover:bg-slate-50">

                                <td class="px-5 py-4">
                                    <span class="font-bold text-slate-800">
                                        {{ $application->application_number }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <p class="font-semibold text-slate-700">
                                        {{ $application->customer->full_name ?? 'N/A' }}
                                    </p>
                                    <p class="mt-1 text-xs text-slate-400">
                                        {{ $application->customer->customer_number ?? '' }}
                                    </p>
                                </td>

                                <td class="px-5 py-4 text-slate-600">
                                    {{ $application->branch->name ?? 'N/A' }}
                                </td>

                                <td class="px-5 py-4 text-slate-600">
                                    {{ $application->product->name ?? 'N/A' }}
                                </td>

                                <td class="px-5 py-4 text-right font-bold text-slate-800">
                                    KES {{ number_format((float) $application->requested_amount, 2) }}
                                </td>

                                <td class="px-5 py-4 text-slate-600">
                                    {{ $application->loanOfficer->name ?? 'N/A' }}
                                </td>

                                <td class="px-5 py-4 text-slate-500">
                                    {{ $application->created_at?->format('d M Y') }}
                                </td>

                                <td class="px-5 py-4 text-right">
                                    <a
                                        href="{{ route('approvals.show', $application) }}"
                                        class="inline-flex items-center rounded-lg bg-[#12305a] px-4 py-2 font-semibold text-white transition hover:bg-[#1f5fa8]"
                                    >
                                        Review
                                    </a>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-100 p-5">
                {{ $applications->links() }}
            </div>

        @else

            <div class="px-6 py-16 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                    <i data-lucide="clipboard-check" class="h-7 w-7"></i>
                </div>

                <h3 class="mt-4 font-bold text-slate-800">
                    No pending applications
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    There are currently no applications awaiting your approval.
                </p>
            </div>

        @endif

    </div>

</div>
@endsection