
@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-description', 'Institutional performance and portfolio overview')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | Dashboard data
    |--------------------------------------------------------------------------
    */

    $stats = $stats ?? [];
    $trend = collect($trend ?? []);
    $orgUnits = $orgUnits ?? ['type' => 'Organisation', 'items' => []];
    $portfolioMetrics = $portfolioMetrics ?? [];

    /*
    |--------------------------------------------------------------------------
    | Formatting helpers
    |--------------------------------------------------------------------------
    */

    $money = fn($value) => 'KES ' . number_format((float) ($value ?? 0), 0);

    // Full amounts, no K/M/B rounding (e.g. KES 12,345,678)
    $shortMoney = fn($value) => $money($value);

    $number = fn($value) => number_format((float) ($value ?? 0));

    $metric = fn($key, $default = 0) =>
        data_get($portfolioMetrics, $key, $default) ?? 0;

    $collectionProgress = fn($value) =>
        min(100, max(0, (float) ($value ?? 0)));

    /*
    |--------------------------------------------------------------------------
    | Main portfolio figures
    |--------------------------------------------------------------------------
    */

    $outstanding = (float) data_get($stats, 'outstanding', 0);
    $disbursed = (float) data_get($stats, 'disbursed', 0);
    $customers = (int) data_get($stats, 'customers', 0);
    $inactiveCustomers = (int) data_get($stats, 'inactive_customers', 0);
    $activeLoans = (int) data_get($stats, 'active_loans', 0);
    $totalLoans = (int) data_get($stats, 'loans', 0);
    $applications = (int) data_get($stats, 'applications', 0);
    $pendingApplications = (int) data_get($stats, 'pending_applications', 0);

    /*
    |--------------------------------------------------------------------------
    | Collection metrics
    |--------------------------------------------------------------------------
    */

    $crToday = $metric('collection.today_percent');
    $todayCollected = $metric('collection.today_collected');
    $todayDue = $metric('collection.today_due');

    $prepaymentPercent = $metric('collection.prepayment_percent');
    $prepaymentAmount = $metric('collection.prepayment_amount');

    $crMtd = $metric('collection.mtd_percent');
    $mtdCollected = $metric('collection.mtd_collected');
    $mtdDue = $metric('collection.mtd_due');

    /*
    |--------------------------------------------------------------------------
    | Risk metrics
    |--------------------------------------------------------------------------
    */

    // Use the controller's value; if it is missing or 0, fall back to outstanding minus NPL
    $performingBalance = (float) $metric('risk.performing_balance');

    if ($performingBalance <= 0) {
        $performingBalance = max(0, $outstanding - (float) $metric('risk.npl_amount'));
    }

    $arrears = $metric('risk.mtd_arrears');
    $arrearsLoans = $metric('risk.arrears_loans');
    $par30 = $metric('risk.par_30_percent');

    $duesToday = $metric('risk.dues_today');
    $installmentsDue = $metric('risk.installments_due');
    $installmentsPaid = $metric('risk.installments_paid_percent');

    $npl = $metric('risk.npl_amount');
    $nplLoans = $metric('risk.npl_loans');
    $nplPercent = $metric('risk.npl_percent');

    /*
    |--------------------------------------------------------------------------
    | KPI cards (muted fills with a ring drawing)
    |--------------------------------------------------------------------------
    */

    $kpis = [
        [
            'label' => 'Outstanding loan balance',
            'value' => $shortMoney($outstanding),
            'footer' => $number($activeLoans) . ' active loans',
            'bg' => '#1e3a5f',
        ],
        [
            'label' => 'Performing loan balance',
            'value' => $shortMoney($performingBalance),
            'footer' => 'Performing portfolio',
            'bg' => '#2a5a94',
        ],
        [
            'label' => 'Total customers',
            'value' => $number($customers),
            'footer' => 'Registered customers',
            'bg' => '#2f6475',
        ],
        [
            'label' => 'Inactive customers',
            'value' => $number($inactiveCustomers),
            'footer' => $customers > 0
                ? number_format(($inactiveCustomers / $customers) * 100, 1) . '% of total customers'
                : 'No customers yet',
            'bg' => '#3f4f63',
        ],
    ];

    /*
    |--------------------------------------------------------------------------
    | Risk cards (fill colour encodes severity)
    |--------------------------------------------------------------------------
    */

    $riskCards = [
        [
            'label' => 'MTD arrears',
            'value' => $shortMoney($arrears),
            'bg' => '#8a5f1f',
            'left' => $number($arrearsLoans) . ' loans',
            'right' => 'PAR 30: ' . number_format((float) $par30, 1) . '%',
        ],
        [
            'label' => 'Dues today',
            'value' => $shortMoney($duesToday),
            'bg' => '#2a5a94',
            'left' => $number($installmentsDue) . ' installments',
            'right' => number_format((float) $installmentsPaid, 1) . '% paid',
        ],
        [
            'label' => 'Non-performing loans (NPL)',
            'value' => $shortMoney($npl),
            'bg' => '#8a3340',
            'left' => $number($nplLoans) . ' loans',
            'right' => number_format((float) $nplPercent, 1) . '% of portfolio',
        ],
    ];

    /*
    |--------------------------------------------------------------------------
    | PAR ageing buckets (muted severity ramp)
    |--------------------------------------------------------------------------
    */

    $parBuckets = [
        [
            'label' => '1–30 days',
            'percent' => $metric('par.days_1_30.percent'),
            'amount' => $metric('par.days_1_30.amount'),
            'color' => '#c4a35a',
        ],
        [
            'label' => '31–60 days',
            'percent' => $metric('par.days_31_60.percent'),
            'amount' => $metric('par.days_31_60.amount'),
            'color' => '#c0813f',
        ],
        [
            'label' => '61–90 days',
            'percent' => $metric('par.days_61_90.percent'),
            'amount' => $metric('par.days_61_90.amount'),
            'color' => '#a8503f',
        ],
        [
            'label' => '90+ days',
            'percent' => $metric('par.days_90_plus.percent'),
            'amount' => $metric('par.days_90_plus.amount'),
            'color' => '#7a2e3a',
        ],
    ];

    $totalParPercent = $metric('par.total_percent');

    $totalParAmount = collect($parBuckets)->sum('amount');

    $gradientParts = [];
    $gradientPosition = 0;

    if ($totalParAmount > 0) {
        foreach ($parBuckets as $bucket) {
            $share = ((float) $bucket['amount'] / $totalParAmount) * 100;
            $nextPosition = $gradientPosition + $share;

            $gradientParts[] = $bucket['color'] . ' ' .
                $gradientPosition . '% ' . $nextPosition . '%';

            $gradientPosition = $nextPosition;
        }
    }

    $parGradient = $gradientParts
        ? 'conic-gradient(' . implode(', ', $gradientParts) . ')'
        : 'conic-gradient(var(--track) 0% 100%)';

    /*
    |--------------------------------------------------------------------------
    | Monthly trend
    |--------------------------------------------------------------------------
    */

    $maxTrend = max(
        1,
        (float) $trend->max('disbursed'),
        (float) $trend->max('collected')
    );

@endphp

{{-- Container edge refinement only --}}
<style>
    .dashboard-container-edge {
        border-radius: 8px !important;
    }
</style>

<div class="space-y-5 sm:space-y-6">

    {{-- =====================================================
         PAGE INTRODUCTION
    ====================================================== --}}

    <section class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">

        <button
            type="button"
            onclick="window.location.reload()"
            class="app-btn self-start text-xs"
        >
            Refresh dashboard
        </button>

    </section>


    {{-- =====================================================
         PRIMARY KPI CARDS
    ====================================================== --}}

    <section class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">

        @foreach($kpis as $kpi)

            <div
                class="dashboard-container-edge relative overflow-hidden p-5 text-white"
                style="background: {{ $kpi['bg'] }}; box-shadow: var(--shadow)"
            >

                <div class="pointer-events-none absolute -right-8 -top-8 h-32 w-32 rounded-full border border-white/10"></div>
                <div class="pointer-events-none absolute -right-2 -top-2 h-20 w-20 rounded-full border border-white/10"></div>
                <div class="pointer-events-none absolute -bottom-10 -left-6 h-24 w-24 rounded-full border border-white/5"></div>

                <p class="relative text-xs font-medium text-white/75">
                    {{ $kpi['label'] }}
                </p>

                <h3 class="relative mt-2 break-words text-xl font-semibold tracking-tight sm:text-2xl">
                    {{ $kpi['value'] }}
                </h3>

                <p class="relative mt-4 border-t border-white/20 pt-3 text-xs font-medium text-white/75">
                    {{ $kpi['footer'] }}
                </p>

            </div>

        @endforeach

    </section>


    {{-- =====================================================
         COLLECTION RATE
    ====================================================== --}}

    <section class="app-card dashboard-container-edge p-5 sm:p-6">

        <div class="mb-6">

            <h3 class="text-sm font-semibold app-text">
                Collection rate
            </h3>

            <p class="mt-1 text-xs app-muted">
                Actual repayment collection performance
            </p>

        </div>

        <div class="grid gap-8 md:grid-cols-3">

            {{-- CR TODAY --}}

            <div>

                <div class="flex items-baseline justify-between gap-2">

                    <p class="text-xs font-medium app-muted">
                        Collection rate today
                    </p>

                    <span class="text-xl font-semibold app-text">
                        {{ number_format((float) $crToday, 1) }}%
                    </span>

                </div>

                <div
                    class="mt-3 h-2 overflow-hidden rounded-full"
                    style="background: var(--track)"
                >
                    <div
                        class="h-full rounded-full"
                        style="width: {{ $collectionProgress($crToday) }}%; background: var(--blue)"
                    ></div>
                </div>

                <div class="mt-5 grid grid-cols-2 gap-2">

                    <div>
                        <p class="text-sm font-semibold app-text">
                            {{ $shortMoney($todayCollected) }}
                        </p>
                        <p class="mt-0.5 text-xs app-muted">
                            Collected
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-semibold app-text">
                            {{ $shortMoney($todayDue) }}
                        </p>
                        <p class="mt-0.5 text-xs app-muted">
                            Due today
                        </p>
                    </div>

                </div>

            </div>


            {{-- PREPAYMENT --}}

            <div>

                <div class="flex items-baseline justify-between gap-2">

                    <p class="text-xs font-medium app-muted">
                        Prepayment
                    </p>

                    <span class="text-xl font-semibold app-text">
                        {{ number_format((float) $prepaymentPercent, 1) }}%
                    </span>

                </div>

                <div
                    class="mt-3 h-2 overflow-hidden rounded-full"
                    style="background: var(--track)"
                >
                    <div
                        class="h-full rounded-full"
                        style="width: {{ $collectionProgress($prepaymentPercent) }}%; background: var(--muted)"
                    ></div>
                </div>

                <div class="mt-5">

                    <p class="text-sm font-semibold app-text">
                        {{ $shortMoney($prepaymentAmount) }}
                    </p>

                    <p class="mt-0.5 text-xs app-muted">
                        Paid ahead of scheduled dues
                    </p>

                </div>

            </div>


            {{-- CR MTD --}}

            <div>

                <div class="flex items-baseline justify-between gap-2">

                    <p class="text-xs font-medium app-muted">
                        Collection rate month to date
                    </p>

                    <span class="text-xl font-semibold app-text">
                        {{ number_format((float) $crMtd, 1) }}%
                    </span>

                </div>

                <div
                    class="mt-3 h-2 overflow-hidden rounded-full"
                    style="background: var(--track)"
                >
                    <div
                        class="h-full rounded-full"
                        style="width: {{ $collectionProgress($crMtd) }}%; background: var(--navy)"
                    ></div>
                </div>

                <div class="mt-5 grid grid-cols-2 gap-2">

                    <div>
                        <p class="text-sm font-semibold app-text">
                            {{ $shortMoney($mtdCollected) }}
                        </p>
                        <p class="mt-0.5 text-xs app-muted">
                            Collected
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-semibold app-text">
                            {{ $shortMoney($mtdDue) }}
                        </p>
                        <p class="mt-0.5 text-xs app-muted">
                            Due month to date
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </section>


    {{-- =====================================================
         PORTFOLIO RISK CARDS
    ====================================================== --}}

    <section class="grid grid-cols-1 gap-3 md:grid-cols-3">

        @foreach($riskCards as $card)

            <div
                class="dashboard-container-edge relative overflow-hidden p-5 text-white"
                style="background: {{ $card['bg'] }}; box-shadow: var(--shadow)"
            >

                <div class="pointer-events-none absolute -right-8 -top-8 h-28 w-28 rounded-full border border-white/10"></div>
                <div class="pointer-events-none absolute -right-2 -top-2 h-16 w-16 rounded-full border border-white/10"></div>
                <div class="pointer-events-none absolute -bottom-10 -left-6 h-24 w-24 rounded-full border border-white/5"></div>

                <p class="relative text-xs font-medium text-white/75">
                    {{ $card['label'] }}
                </p>

                <h3 class="relative mt-2 break-words text-xl font-semibold tracking-tight sm:text-2xl">
                    {{ $card['value'] }}
                </h3>

                <div class="relative mt-4 flex items-center justify-between gap-3 border-t border-white/20 pt-3 text-xs text-white/75">
                    <span>{{ $card['left'] }}</span>
                    <span>{{ $card['right'] }}</span>
                </div>

            </div>

        @endforeach

    </section>


    {{-- =====================================================
         PORTFOLIO AT RISK
    ====================================================== --}}

    <section class="app-card dashboard-container-edge p-5 sm:p-6">

        <div class="mb-6">

            <h3 class="text-sm font-semibold app-text">
                Portfolio at risk (PAR)
            </h3>

            <p class="mt-1 text-xs app-muted">
                Share of outstanding portfolio, by days past due
            </p>

        </div>

        <div class="grid items-center gap-8 md:grid-cols-2">

            {{-- DOUGHNUT --}}

            <div class="flex justify-center">

                <div
                    class="relative flex h-48 w-48 items-center justify-center rounded-full sm:h-56 sm:w-56"
                    style="background: {{ $parGradient }}"
                >

                    <div class="flex h-[70%] w-[70%] flex-col items-center justify-center rounded-full app-surface px-2 text-center">

                        <span class="text-2xl font-semibold app-text">
                            {{ number_format((float) $totalParPercent, 1) }}%
                        </span>

                        <span class="mt-1 text-xs font-medium app-muted">
                            Total PAR
                        </span>

                        <span class="mt-0.5 text-xs app-muted">
                            {{ $shortMoney($totalParAmount) }}
                        </span>

                    </div>

                </div>

            </div>


            {{-- PAR BREAKDOWN TABLE --}}

            <div class="table-wrap dashboard-container-edge">

                <table class="app-table app-table-compact">

                    <thead>
                        <tr>
                            <th>Days past due</th>
                            <th class="num">Amount</th>
                            <th class="num">% of portfolio</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($parBuckets as $bucket)

                            <tr>
                                <td>
                                    <span class="inline-flex items-center gap-2">
                                        <span
                                            class="h-2.5 w-2.5 shrink-0 rounded-sm"
                                            style="background: {{ $bucket['color'] }}"
                                        ></span>
                                        {{ $bucket['label'] }}
                                    </span>
                                </td>
                                <td class="num whitespace-nowrap">{{ $shortMoney($bucket['amount']) }}</td>
                                <td class="num">{{ number_format((float) $bucket['percent'], 1) }}%</td>
                            </tr>

                        @endforeach

                        <tr class="font-semibold">
                            <td>Total PAR</td>
                            <td class="num whitespace-nowrap">{{ $shortMoney($totalParAmount) }}</td>
                            <td class="num">{{ number_format((float) $totalParPercent, 1) }}%</td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </section>


    {{-- =====================================================
         DISBURSED VS COLLECTED
    ====================================================== --}}

    <section class="app-card dashboard-container-edge p-5 sm:p-6">

        <div class="mb-6">

            <h3 class="text-sm font-semibold app-text">
                Disbursed vs collected
            </h3>

            <p class="mt-1 text-xs app-muted">
                Monthly loan activity
            </p>

        </div>

        @if($trend->isNotEmpty())

            <div class="flex h-48 items-end justify-between gap-2 border-b app-border pb-2 sm:h-60 sm:gap-5">

                @foreach($trend as $month)

                    @php
                        $disbursedValue = (float) ($month['disbursed'] ?? 0);
                        $collectedValue = (float) ($month['collected'] ?? 0);

                        $disbursedHeight = min(100, ($disbursedValue / $maxTrend) * 100);
                        $collectedHeight = min(100, ($collectedValue / $maxTrend) * 100);
                    @endphp

                    <div class="flex h-full min-w-0 flex-1 flex-col items-center justify-end">

                        <div class="flex h-full w-full items-end justify-center gap-1 sm:gap-2">

                            <div
                                class="w-3 rounded-t-sm sm:w-5"
                                style="height: {{ max(2, $disbursedHeight) }}%; background: var(--navy)"
                                title="Disbursed: {{ $money($disbursedValue) }}"
                            ></div>

                            <div
                                class="w-3 rounded-t-sm sm:w-5"
                                style="height: {{ max(2, $collectedHeight) }}%; background: var(--muted)"
                                title="Collected: {{ $money($collectedValue) }}"
                            ></div>

                        </div>

                        <p class="mt-2 truncate text-[10px] font-medium app-muted sm:text-xs">
                            {{ $month['label'] ?? '' }}
                        </p>

                    </div>

                @endforeach

            </div>

            <div class="mt-4 flex flex-wrap gap-5">

                <div class="flex items-center gap-2 text-xs app-muted">
                    <span class="h-2.5 w-2.5 rounded-sm" style="background: var(--navy)"></span>
                    Disbursed
                </div>

                <div class="flex items-center gap-2 text-xs app-muted">
                    <span class="h-2.5 w-2.5 rounded-sm" style="background: var(--muted)"></span>
                    Collected
                </div>

            </div>

        @else

            <div class="flex min-h-40 items-center justify-center text-center">

                <div>

                    <p class="text-sm font-semibold app-text">
                        No monthly activity yet
                    </p>

                    <p class="mt-1 text-xs app-muted">
                        Disbursement and repayment activity will appear here.
                    </p>

                </div>

            </div>

        @endif

    </section>


    {{-- =====================================================
         ACTION CENTRE
    ====================================================== --}}

    <section class="app-card dashboard-container-edge p-5 sm:p-6">

        <div class="mb-4">

            <h3 class="text-sm font-semibold app-text">
                Action centre
            </h3>

            <p class="mt-1 text-xs app-muted">
                Items requiring attention
            </p>

        </div>

        <div class="divide-y app-border">

            {{-- PENDING APPLICATIONS --}}

            <div class="flex items-center justify-between gap-3 py-3">

                <div>

                    <p class="text-sm font-medium app-text">
                        Pending loan applications
                    </p>

                    <p class="mt-0.5 text-xs app-muted">
                        Applications awaiting processing
                    </p>

                </div>

                <span class="app-badge app-badge-warn">
                    {{ $number($pendingApplications) }}
                </span>

            </div>


            {{-- TOTAL APPLICATIONS --}}

            <div class="flex items-center justify-between gap-3 py-3">

                <div>

                    <p class="text-sm font-medium app-text">
                        Total loan applications
                    </p>

                    <p class="mt-0.5 text-xs app-muted">
                        All recorded applications
                    </p>

                </div>

                <span class="app-badge">
                    {{ $number($applications) }}
                </span>

            </div>


            {{-- ACTIVE LOANS --}}

            <div class="flex items-center justify-between gap-3 py-3">

                <div>

                    <p class="text-sm font-medium app-text">
                        Active loans
                    </p>

                    <p class="mt-0.5 text-xs app-muted">
                        Loans currently marked active
                    </p>

                </div>

                <span class="app-badge">
                    {{ $number($activeLoans) }}
                </span>

            </div>

        </div>

    </section>


    {{-- =====================================================
         ORGANISATION OVERVIEW
    ====================================================== --}}

    @if(!empty($orgUnits['items']))

        <section class="space-y-3">

            <div class="flex items-center justify-between gap-3">

                <div>

                    <h3 class="text-sm font-semibold app-text">
                        {{ $orgUnits['type'] ?? 'Organisation overview' }}
                    </h3>

                    <p class="mt-1 text-xs app-muted">
                        Organisational units within your access scope
                    </p>

                </div>

                <span class="app-badge">
                    {{ count($orgUnits['items']) }} units
                </span>

            </div>

            <div class="table-wrap dashboard-container-edge">

                <table class="app-table app-table-striped">

                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Code</th>
                            <th class="num">Branches</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($orgUnits['items'] as $unit)

                            <tr>
                                <td class="font-medium">
                                    {{ data_get($unit, 'name', 'Organisation unit') }}
                                </td>
                                <td class="app-muted">
                                    {{ data_get($unit, 'code', '—') }}
                                </td>
                                <td class="num">
                                    {{ $number(data_get($unit, 'branches_count', data_get($unit, 'count', 0))) }}
                                </td>
                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </section>

    @endif

</div>

@endsection
