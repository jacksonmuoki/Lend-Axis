
@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-800 dark:text-white">
                My Loan Applications
            </h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                Review, track and submit your booked loan applications.
            </p>
        </div>

        <a href="{{ route('loan-applications.create') }}"
           class="inline-flex items-center justify-center rounded-xl bg-navy-700 px-5 py-3 text-sm font-bold text-white shadow-soft transition hover:bg-navy-800">
            <i data-lucide="plus" class="mr-2 h-4 w-4"></i>
            Book New Loan
        </a>
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-800 dark:border-green-900 dark:bg-green-950/40 dark:text-green-300">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 dark:border-red-900 dark:bg-red-950/40 dark:text-red-300">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="app-card p-5">
            <p class="text-sm text-slate-500">Total Applications</p>
            <p class="mt-2 text-3xl font-extrabold text-slate-800 dark:text-white">
                {{ $applications->total() }}
            </p>
        </div>

        <div class="app-card p-5">
            <p class="text-sm text-slate-500">Draft / Returned</p>
            <p class="mt-2 text-3xl font-extrabold text-amber-600">
                {{ \App\Models\LoanApplication::where('loan_officer_id', auth()->id())->whereIn('status', ['draft', 'returned'])->count() }}
            </p>
        </div>

        <div class="app-card p-5">
            <p class="text-sm text-slate-500">Awaiting Approval</p>
            <p class="mt-2 text-3xl font-extrabold text-blue-600">
                {{ \App\Models\LoanApplication::where('loan_officer_id', auth()->id())->whereIn('status', ['pending_branch_approval', 'pending_regional_approval', 'pending_super_admin_approval'])->count() }}
            </p>
        </div>
    </div>

    <div class="app-card overflow-hidden">
        <div class="border-b border-slate-200 p-5 dark:border-slate-700">
            <h2 class="font-bold text-slate-800 dark:text-white">
                Application Register
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500 dark:bg-slate-800/70">
                    <tr>
                        <th class="px-5 py-4">Application</th>
                        <th class="px-5 py-4">Customer</th>
                        <th class="px-5 py-4">Product</th>
                        <th class="px-5 py-4 text-right">Amount</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4">Date</th>
                        <th class="px-5 py-4 text-right">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($applications as $application)
                        @php
                            $statusStyles = [
                                'draft' => 'bg-slate-100 text-slate-700',
                                'returned' => 'bg-amber-100 text-amber-800',
                                'submitted' => 'bg-blue-100 text-blue-800',
                                'pending_branch_approval' => 'bg-blue-100 text-blue-800',
                                'pending_regional_approval' => 'bg-indigo-100 text-indigo-800',
                                'pending_super_admin_approval' => 'bg-purple-100 text-purple-800',
                                'approved' => 'bg-green-100 text-green-800',
                                'rejected' => 'bg-red-100 text-red-800',
                                'disbursed' => 'bg-teal-100 text-teal-800',
                            ];

                            $statusLabels = [
                                'pending_branch_approval' => 'Branch Approval',
                                'pending_regional_approval' => 'Regional Approval',
                                'pending_super_admin_approval' => 'Final Approval',
                            ];

                            $style = $statusStyles[$application->status] ?? 'bg-slate-100 text-slate-700';
                            $label = $statusLabels[$application->status] ?? ucfirst(str_replace('_', ' ', $application->status));
                        @endphp

                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40">
                            <td class="px-5 py-4">
                                <p class="font-bold text-slate-800 dark:text-white">
                                    {{ $application->application_number }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    #{{ $application->id }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-700 dark:text-slate-200">
                                    {{ $application->customer?->full_name ?? 'Customer unavailable' }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $application->customer?->customer_number }}
                                </p>
                            </td>

                            <td class="px-5 py-4 text-slate-600 dark:text-slate-300">
                                {{ $application->product?->name ?? '—' }}
                            </td>

                            <td class="px-5 py-4 text-right font-bold text-slate-800 dark:text-white">
                                KES {{ number_format((float) $application->requested_amount, 2) }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $style }}">
                                    {{ $label }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-slate-500">
                                {{ $application->created_at?->format('d M Y') }}
                            </td>

                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('loan-applications.show', $application) }}"
                                   class="inline-flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold text-navy-700 hover:bg-navy-50 dark:border-slate-700 dark:text-blue-300 dark:hover:bg-slate-800">
                                    View
                                    <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-16 text-center">
                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-slate-800">
                                    <i data-lucide="file-text" class="h-7 w-7"></i>
                                </div>
                                <h3 class="mt-4 font-bold text-slate-800 dark:text-white">
                                    No loan applications yet
                                </h3>
                                <p class="mt-1 text-sm text-slate-500">
                                    Your booked applications will appear here.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($applications->hasPages())
            <div class="border-t border-slate-200 p-5 dark:border-slate-700">
                {{ $applications->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
