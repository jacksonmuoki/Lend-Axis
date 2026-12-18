
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      x-data="lendAxisLayout()"
      :class="{ 'dark': darkMode }">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        use Illuminate\Support\Facades\Route;
        use Illuminate\Support\Str;
        use App\Models\CompanyProfile;

        $routeName = request()->route()?->getName();
        $routePrefix = $routeName ? explode('.', $routeName)[0] : 'dashboard';

        /*
        |--------------------------------------------------------------------------
        | Company configuration
        |--------------------------------------------------------------------------
        */

        $company = CompanyProfile::first();

        $companyName = $company?->trading_name
            ?: $company?->company_name
            ?: 'lendAxis';

        $companyLogo = $company?->logo
            ? asset('storage/' . $company->logo)
            : null;

        $companyTimezone = $company?->timezone ?: config('app.timezone', 'Africa/Nairobi');
        $companyDateFormat = $company?->date_format ?: 'd/m/Y';

        /*
        |--------------------------------------------------------------------------
        | Page titles
        |--------------------------------------------------------------------------
        */

        $pageTitles = [
            'dashboard' => 'Dashboard',
            'regions' => 'Regions',
            'areas' => 'Areas',
            'branches' => 'Branches',
            'company' => 'Company Profile',
            'users' => 'Staff & Users',
            'roles' => 'Roles & Permissions',
            'customers' => 'Customers',
            'customer-approvals' => 'Customer Approvals',
            'kyc' => 'KYC & Documents',
            'guarantors' => 'Guarantors',
            'guarantor-approvals' => 'Guarantor Approvals',
            'loan-products' => 'Loan Products',
            'loan-applications' => 'Loan Applications',
            'approvals' => 'Loan Approvals',
            'disbursements' => 'Disbursements',
            'loans' => 'Loans',
            'repayments' => 'Repayments',
            'manual-repayments' => 'Manual Repayments',
            'savings' => 'Savings',
            'mpesa' => 'M-Pesa Transactions',
            'mpesa-transactions' => 'M-Pesa Transactions',
            'daraja' => 'M-Pesa Transactions',
            'reports' => 'Reports',
            'settings' => 'System Settings',
            'audit' => 'Audit Trail',
            'profile' => 'My Profile',
        ];

        $pageDescriptions = [
            'dashboard' => 'Overview of your microfinance operations and portfolio.',
            'regions' => 'Manage regional operations and regional managers.',
            'areas' => 'Manage areas and their assigned branches.',
            'branches' => 'Manage branches and branch operations.',
            'company' => 'Manage your institution information.',
            'users' => 'Manage employees, accounts, roles and organisational assignments.',
            'roles' => 'Manage system roles and access permissions.',
            'customers' => 'Manage customer records and information.',
            'customer-approvals' => 'Review customer registrations, verify active guarantors and approve or reject customers.',
            'kyc' => 'Manage customer verification and documents.',
            'guarantors' => 'Manage customer guarantor registrations.',
            'guarantor-approvals' => 'Review, approve or reject guarantor registrations.',
            'loan-products' => 'Configure lending products and terms.',
            'loan-applications' => 'Manage loan applications.',
            'approvals' => 'Review and approve pending loan applications.',
            'disbursements' => 'Manage approved loan disbursements.',
            'loans' => 'Monitor active and completed loans.',
            'repayments' => 'Manage loan repayment transactions.',
            'manual-repayments' => 'Record, post and review manual loan repayments.',
            'savings' => 'Manage customer savings.',
            'mpesa' => 'Monitor M-Pesa transactions.',
            'mpesa-transactions' => 'Monitor M-Pesa collections, disbursements and payment reconciliation.',
            'daraja' => 'Monitor M-Pesa collections, disbursements and reconciliation.',
            'reports' => 'Analyse portfolio and operational performance.',
            'settings' => 'Configure system settings.',
            'audit' => 'Review system activities and changes.',
            'profile' => 'Manage your account information.',
        ];

        $pageTitle = $pageTitles[$routePrefix] ?? 'Dashboard';
        $pageDescription = $pageDescriptions[$routePrefix] ?? 'Manage your microfinance operations.';

        /*
        |--------------------------------------------------------------------------
        | Current user
        |--------------------------------------------------------------------------
        */

        $currentUser = auth()->user();

        $isPrivileged = $currentUser &&
            $currentUser->hasAnyRole(['super_admin', 'operations_manager']);

        $roleName = $currentUser?->getRoleNames()->first();
        $roleLabel = $roleName ? Str::headline($roleName) : 'Staff';

        $userInitial = strtoupper(substr($currentUser->name ?? 'U', 0, 1));

        /*
        |--------------------------------------------------------------------------
        | Workspace
        |--------------------------------------------------------------------------
        */

        $workspace = 'My Workspace';

        if ($isPrivileged) {
            $workspace = 'Head Office';
        } elseif ($currentUser?->branch_id) {
            $workspace = $currentUser->branch?->name ?? 'Branch Workspace';
        } elseif ($currentUser?->area_id) {
            $workspace = $currentUser->area?->name ?? 'Area Workspace';
        } elseif ($currentUser?->region_id) {
            $workspace = $currentUser->region?->name ?? 'Regional Workspace';
        }

        /*
        |--------------------------------------------------------------------------
        | Navigation item builder
        |--------------------------------------------------------------------------
        */

        $item = fn (
            string $label,
            string $route,
            string $active,
            string $icon,
            ?string $permission = null,
            bool $roleAccess = false
        ) => [
            'label' => $label,
            'route' => $route,
            'active' => $active,
            'icon' => $icon,
            'permission' => $permission,
            'role_access' => $roleAccess,
        ];

        /*
        |--------------------------------------------------------------------------
        | Navigation
        |--------------------------------------------------------------------------
        */

        $navigation = [

            [
                'heading' => 'Overview',
                'items' => [
                    $item('Dashboard', 'dashboard', 'dashboard', 'layout-dashboard'),
                ],
            ],

            [
                'heading' => 'Organisation',
                'items' => [
                    $item('Company Profile', 'company.index', 'company.*', 'building-2', 'view company'),
                    $item('Regions', 'regions.index', 'regions.*', 'map', 'view regions'),
                    $item('Areas', 'areas.index', 'areas.*', 'map-pinned', 'view areas'),
                    $item('Branches', 'branches.index', 'branches.*', 'landmark', 'view branches'),
                    $item('Staff & Users', 'users.index', 'users.*', 'users', 'view staff'),
                    $item('Roles & Permissions', 'roles.index', 'roles.*', 'shield-check', null, true),
                ],
            ],

            [
                'heading' => 'Customers & Lending',
                'items' => [
                    $item('Customers', 'customers.index', 'customers.*', 'contact', 'view customers'),
                    $item('Customer Approvals', 'customer-approvals.index', 'customer-approvals.*', 'user-check', 'view customer approvals'),
                    $item('KYC & Documents', 'kyc.index', 'kyc.*', 'file-check', 'view kyc'),
                    $item('Guarantors', 'guarantors.index', 'guarantors.*', 'users-round', 'view guarantors'),
                    $item('Guarantor Approvals', 'guarantor-approvals.index', 'guarantor-approvals.*', 'clipboard-check', 'view guarantor approvals'),
                    $item('Loan Products', 'loan-products.index', 'loan-products.*', 'package', 'view loan products'),
                    $item('Book Loan', 'loan-applications.create', 'loan-applications.create', 'file-plus', 'create loan applications'),
                    $item('Loan Applications', 'loan-applications.index', 'loan-applications.*', 'file-text', 'view loan applications'),
                    $item('Loan Approvals', 'approvals.index', 'approvals.*', 'badge-check', 'view approvals'),
                    $item('Disbursements', 'disbursements.index', 'disbursements.*', 'send', 'view disbursements'),
                    $item('Loans', 'loans.index', 'loans.*', 'wallet', 'view loans'),
                    $item('Repayments', 'repayments.index', 'repayments.*', 'banknote', 'view repayments'),
                    $item('Manual Repayments', 'manual-repayments.index', 'manual-repayments.*', 'hand-coins', 'manage accounting'),
                    $item('Savings', 'savings.index', 'savings.*', 'piggy-bank', 'view savings'),
                ],
            ],

            [
                'heading' => 'Finance',
                'items' => [
                    $item('M-Pesa Transactions', 'daraja.transactions.index', 'daraja.transactions.*', 'smartphone', null, true),
                    $item('M-Pesa Reconciliation', 'daraja.reconciliation', 'daraja.reconciliation', 'clipboard-check', null, true),
                ],
            ],

            [
                'heading' => 'Insights',
                'items' => [
                    $item('Reports Overview', 'reports.index', 'reports.index', 'chart-no-axes-combined', 'view reports'),
                ],
            ],

            [
                'heading' => 'Administration',
                'items' => [
                    $item('System Settings', 'settings.index', 'settings.*', 'settings', 'view settings'),
                    $item('Audit Trail', 'audit.index', 'audit.*', 'history', 'view audit'),
                ],
            ],

        ];

        /*
        |--------------------------------------------------------------------------
        | Permission filtering
        |--------------------------------------------------------------------------
        */

        $navigation = collect($navigation)
            ->map(function ($group) use ($currentUser, $isPrivileged) {

                $group['items'] = collect($group['items'])
                    ->filter(function ($item) use ($currentUser, $isPrivileged) {

                        if (!$currentUser) {
                            return false;
                        }

                        if (!empty($item['role_access'])) {
                            return $isPrivileged;
                        }

                        $permission = $item['permission'] ?? null;

                        if ($permission === null) {
                            return true;
                        }

                        return $isPrivileged || $currentUser->can($permission);
                    })
                    ->values()
                    ->all();

                return $group;
            })
            ->filter(fn ($group) => count($group['items']) > 0)
            ->values()
            ->all();

        /*
        |--------------------------------------------------------------------------
        | Active navigation group
        |--------------------------------------------------------------------------
        */

        $activeGroups = [];

        foreach ($navigation as $group) {
            $groupKey = Str::slug($group['heading']);

            foreach ($group['items'] as $navItem) {
                if (
                    Route::has($navItem['route'])
                    && request()->routeIs($navItem['active'])
                ) {
                    $activeGroups[] = $groupKey;
                    break;
                }
            }
        }
    @endphp

    <title>@yield('title', $pageTitle) | {{ $companyName }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script>
        function lendAxisLayout() {
            return {
                darkMode: false,
                sidebarOpen: false,
                profileOpen: false,
                loadingRoute: null,

                openGroups: @json($activeGroups),

                init() {
                    let savedTheme = 'light';

                    try {
                        savedTheme = localStorage.getItem('lendaxis-theme') || 'light';
                    } catch (error) {}

                    this.darkMode = savedTheme === 'dark';

                    document.documentElement.classList.toggle('dark', this.darkMode);

                    this.$watch('sidebarOpen', value => {
                        document.body.style.overflow = value ? 'hidden' : '';
                    });

                    window.addEventListener('pageshow', () => {
                        this.loadingRoute = null;
                    });
                },

                startNavigation(routeName) {
                    this.loadingRoute = routeName;
                    this.profileOpen = false;
                    this.closeSidebar();
                },

                toggleTheme() {
                    this.darkMode = !this.darkMode;

                    document.documentElement.classList.toggle('dark', this.darkMode);

                    try {
                        localStorage.setItem('lendaxis-theme', this.darkMode ? 'dark' : 'light');
                    } catch (error) {}
                },

                toggleGroup(group) {
                    if (this.openGroups.includes(group)) {
                        this.openGroups = this.openGroups.filter(item => item !== group);
                    } else {
                        this.openGroups.push(group);
                    }
                },

                isGroupOpen(group) {
                    return this.openGroups.includes(group);
                },

                closeSidebar() {
                    this.sidebarOpen = false;
                }
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide && typeof window.lucide.createIcons === 'function') {
                window.lucide.createIcons();
            }
        });
    </script>

    <style>
        [x-cloak] {
            display: none !important;
        }

        :root {
            --sidebar: #16273f;
            --sidebar-line: rgba(255, 255, 255, .08);
            --sidebar-text: #b8c4d4;
            --sidebar-muted: #7f90a6;
            --sidebar-accent: #8fb3e0;
        }

        :root.dark {
            --sidebar: #0b1118;
            --sidebar-line: rgba(255, 255, 255, .07);
        }

        body {
            background: var(--bg);
            color: var(--text);
        }

        .app-text {
            color: var(--text);
        }

        .app-surface {
            background: var(--card);
        }

        .app-border,
        .app-border > * {
            border-color: var(--line);
        }

        .sidebar-link {
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 38px;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            color: var(--sidebar-text);
            transition: background .15s ease, color .15s ease;
        }

        .sidebar-link:hover {
            background: rgba(255, 255, 255, .06);
            color: #ffffff;
        }

        .sidebar-link.active {
            background: rgba(255, 255, 255, .10);
            color: #ffffff;
            font-weight: 600;
            box-shadow: inset 3px 0 0 var(--sidebar-accent);
        }

        .sidebar-link.loading {
            background: rgba(255, 255, 255, .12);
            color: #ffffff;
            font-weight: 600;
            box-shadow: inset 3px 0 0 var(--sidebar-accent);
            pointer-events: none;
        }

        .sidebar-link.loading .sidebar-link-spinner {
            color: var(--sidebar-accent);
        }

        .sidebar-link-spinner {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 17px;
            height: 17px;
            flex-shrink: 0;
        }

        .sidebar-link-spinner svg {
            width: 17px;
            height: 17px;
            animation: lendaxis-sidebar-spin .7s linear infinite;
        }

        @keyframes lendaxis-sidebar-spin {
            to {
                transform: rotate(360deg);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .sidebar-link-spinner svg {
                animation-duration: 1.5s;
            }
        }

        .sidebar-link.coming-soon {
            cursor: not-allowed;
            opacity: .6;
        }

        .sidebar-link.coming-soon:hover {
            background: transparent;
            color: var(--sidebar-text);
        }

        .sidebar-heading {
            padding: 18px 12px 6px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .02em;
            color: var(--sidebar-muted);
        }

        .sidebar-group-button {
            display: flex;
            width: 100%;
            align-items: center;
            justify-content: space-between;
            padding: 13px 12px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--sidebar-muted);
            transition: color .15s ease, background .15s ease;
        }

        .sidebar-group-button:hover {
            color: #ffffff;
            background: rgba(255,255,255,.04);
        }

        .sidebar-group-button.group-active {
            color: var(--sidebar-accent);
        }

        .sidebar-scroll {
            scrollbar-width: thin;
            scrollbar-color: #3a4b62 transparent;
        }

        .sidebar-scroll::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: #3a4b62;
            border-radius: 10px;
        }

        .icon-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 38px;
            width: 38px;
            color: var(--text);
            background: var(--btn);
            border: 1px solid var(--line);
            border-radius: 6px;
        }

        .icon-btn:hover {
            background: var(--track);
        }

        .menu-panel {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 8px;
            box-shadow: 0 10px 24px rgba(16, 24, 40, .12), 0 2px 6px rgba(16, 24, 40, .08);
        }

        :root.dark .menu-panel {
            box-shadow: 0 10px 24px rgba(0, 0, 0, .5);
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 9px 12px;
            font-size: 13px;
            font-weight: 500;
            text-align: left;
            color: var(--text);
            border-radius: 6px;
        }

        .menu-item:hover {
            background: var(--btn);
        }

        .menu-item.danger {
            color: var(--bad);
        }

        .alert {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 12px 16px;
            font-size: 14px;
            border: 1px solid;
            border-radius: 8px;
        }

        .alert-success {
            color: var(--good);
            background: color-mix(in srgb, var(--good) 10%, transparent);
            border-color: color-mix(in srgb, var(--good) 28%, transparent);
        }

        .alert-error {
            color: var(--bad);
            background: color-mix(in srgb, var(--bad) 10%, transparent);
            border-color: color-mix(in srgb, var(--bad) 28%, transparent);
        }

        .app-content {
            min-height: calc(100vh - 64px - 61px);
        }

        .sidebar-link:focus-visible,
        button:focus-visible,
        a:focus-visible {
            outline: 2px solid var(--blue);
            outline-offset: 2px;
        }

        .sidebar-link:focus-visible {
            outline-color: var(--sidebar-accent);
        }
    </style>
</head>

<body class="antialiased">

<div class="min-h-screen">

    {{-- MOBILE OVERLAY --}}
    <div
        x-cloak
        x-show="sidebarOpen"
        x-transition.opacity
        @click="closeSidebar()"
        class="fixed inset-0 z-40 bg-slate-950/60 lg:hidden">
    </div>

    {{-- SIDEBAR --}}
    <aside
        class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col transition-transform duration-300 ease-in-out lg:translate-x-0"
        style="background: var(--sidebar)"
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">

        {{-- BRAND --}}
        <div class="flex h-16 shrink-0 items-center justify-between px-5"
             style="border-bottom: 1px solid var(--sidebar-line)">

            <a href="{{ Route::has('dashboard') ? route('dashboard') : '#' }}"
               @click="startNavigation('dashboard')"
               class="flex min-w-0 items-center gap-3">

                @if($companyLogo)
                    <img src="{{ $companyLogo }}"
                         alt="{{ $companyName }} Logo"
                         class="h-9 w-9 shrink-0 rounded-lg bg-white object-contain p-1">
                @else
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-lg font-bold text-white"
                         style="background: #2a5a94">
                        {{ strtoupper(substr($companyName, 0, 1)) }}
                    </div>
                @endif

                <div class="min-w-0 leading-tight">
                    <div class="truncate text-base font-semibold tracking-tight text-white">
                        {{ $companyName }}
                    </div>

                </div>

            </a>

            <button
                @click="closeSidebar()"
                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-md text-white/80 hover:bg-white/10 lg:hidden"
                aria-label="Close navigation">
                <i data-lucide="x" class="h-5 w-5"></i>
            </button>

        </div>

        {{-- WORKSPACE --}}
        <div class="px-4 py-3" style="border-bottom: 1px solid var(--sidebar-line)">
            <div class="flex items-center gap-2 text-xs" style="color: var(--sidebar-muted)">
                <i data-lucide="map-pin" class="h-3.5 w-3.5"></i>
                <span class="truncate">{{ $workspace }}</span>
            </div>
        </div>

        {{-- NAVIGATION --}}
        <nav class="sidebar-scroll mt-1 flex-1 overflow-y-auto px-3 pb-6"
             aria-label="Main navigation">

            @foreach($navigation as $group)

                @php
                    $groupKey = Str::slug($group['heading']);
                    $groupActive = in_array($groupKey, $activeGroups, true);
                @endphp

                <div class="mt-1">

                    <button
                        type="button"
                        @click="toggleGroup('{{ $groupKey }}')"
                        class="sidebar-group-button {{ $groupActive ? 'group-active' : '' }}"
                        :aria-expanded="isGroupOpen('{{ $groupKey }}')">

                        <span>{{ $group['heading'] }}</span>

                        <i
                            data-lucide="chevron-down"
                            class="h-4 w-4 transition-transform duration-200"
                            :class="isGroupOpen('{{ $groupKey }}') ? 'rotate-180' : ''">
                        </i>

                    </button>

                    <div
                        x-cloak
                        x-show="isGroupOpen('{{ $groupKey }}')"
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 -translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="space-y-0.5">

                        @foreach($group['items'] as $item)

                            @php
                                $routeExists = Route::has($item['route']);
                                $isActive = $routeExists && request()->routeIs($item['active']);
                            @endphp

                            @if($routeExists)

                                <a
                                    href="{{ route($item['route']) }}"
                                    @click="startNavigation('{{ $item['route'] }}')"
                                    class="sidebar-link {{ $isActive ? 'active' : '' }}"
                                    :class="{ 'loading': loadingRoute === '{{ $item['route'] }}' }"
                                    :aria-busy="loadingRoute === '{{ $item['route'] }}'"
                                    @if($isActive) aria-current="page" @endif>

                                    <i
                                        data-lucide="{{ $item['icon'] }}"
                                        class="h-[17px] w-[17px] shrink-0"
                                        x-show="loadingRoute !== '{{ $item['route'] }}'">
                                    </i>

                                    <span
                                        x-cloak
                                        x-show="loadingRoute === '{{ $item['route'] }}'"
                                        class="sidebar-link-spinner"
                                        aria-hidden="true">

                                        <svg viewBox="0 0 24 24"
                                             fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="12" cy="12" r="9"
                                                    stroke="currentColor"
                                                    stroke-opacity=".25"
                                                    stroke-width="3">
                                            </circle>

                                            <path d="M21 12a9 9 0 0 0-9-9"
                                                  stroke="currentColor"
                                                  stroke-width="3"
                                                  stroke-linecap="round">
                                            </path>
                                        </svg>

                                    </span>

                                    <span class="min-w-0 flex-1 truncate">
                                        {{ $item['label'] }}
                                    </span>

                                </a>

                            @else

                                <div
                                    class="sidebar-link coming-soon"
                                    title="This module is coming soon"
                                    aria-disabled="true">

                                    <i data-lucide="{{ $item['icon'] }}"
                                       class="h-[17px] w-[17px] shrink-0"></i>

                                    <span class="min-w-0 flex-1 truncate">
                                        {{ $item['label'] }}
                                    </span>

                                    <span class="shrink-0 rounded px-1.5 py-0.5 text-[10px] font-medium"
                                          style="background: rgba(255,255,255,.08); color: var(--sidebar-muted)">
                                        Soon
                                    </span>

                                </div>

                            @endif

                        @endforeach

                    </div>

                </div>

            @endforeach

        </nav>

        {{-- SIDEBAR FOOTER --}}
        <div class="shrink-0 p-3" style="border-top: 1px solid var(--sidebar-line)">

            <div class="flex items-center gap-3 rounded-lg px-2 py-2">

                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-sm font-semibold text-white"
                     style="background: #2a5a94">
                    {{ $userInitial }}
                </div>

                <div class="min-w-0 flex-1">

                    <div class="truncate text-[13px] font-semibold text-white">
                        {{ $currentUser->name ?? 'User' }}
                    </div>

                    <div class="truncate text-[11px]" style="color: var(--sidebar-muted)">
                        {{ $roleLabel }}
                    </div>

                </div>

            </div>

        </div>

    </aside>

    {{-- MAIN AREA --}}
    <div class="min-h-screen lg:pl-64">

        {{-- TOPBAR --}}
        <header
            class="sticky top-0 z-30 flex h-16 items-center justify-between gap-4 border-b px-4 sm:px-6 lg:px-8"
            style="background: var(--head); border-color: var(--line)">

            <div class="flex min-w-0 items-center gap-3">

                <button
                    @click="sidebarOpen = true"
                    class="icon-btn shrink-0 lg:hidden"
                    aria-label="Open navigation">

                    <i data-lucide="menu" class="h-5 w-5"></i>

                </button>

                <div class="min-w-0">

                    <h1 class="truncate text-base font-semibold sm:text-lg"
                        style="color: var(--text)">
                        @yield('page-title', $pageTitle)
                    </h1>

                    <p class="hidden truncate text-xs sm:block"
                       style="color: var(--muted)">
                        @yield('page-description', $pageDescription)
                    </p>

                </div>

            </div>

            <div class="flex shrink-0 items-center gap-2 sm:gap-3">

                {{-- DATE --}}
                <div class="hidden pr-2 text-right md:block">

                    <div class="text-xs font-semibold" style="color: var(--text)">
                        {{ now($companyTimezone)->translatedFormat('l, ' . $companyDateFormat) }}
                    </div>

                    <div class="text-[11px]" style="color: var(--muted)">
                        {{ $companyTimezone }}
                    </div>

                </div>

                {{-- THEME --}}
                <button
                    @click="toggleTheme()"
                    class="icon-btn"
                    :title="darkMode ? 'Switch to light mode' : 'Switch to dark mode'"
                    aria-label="Toggle dark mode">

                    <span x-show="!darkMode" class="flex">
                        <i data-lucide="moon" class="h-[18px] w-[18px]"></i>
                    </span>

                    <span x-show="darkMode" x-cloak class="flex">
                        <i data-lucide="sun" class="h-[18px] w-[18px]"></i>
                    </span>

                </button>

                {{-- PROFILE --}}
                <div class="relative"
                     @click.outside="profileOpen = false"
                     @keydown.escape.window="profileOpen = false">

                    <button
                        @click="profileOpen = !profileOpen"
                        class="flex h-[38px] items-center gap-2 rounded-md border pl-1.5 pr-2"
                        style="background: var(--btn); border-color: var(--line)"
                        aria-label="Open profile menu"
                        aria-haspopup="true"
                        :aria-expanded="profileOpen">

                        <div class="flex h-7 w-7 items-center justify-center rounded text-xs font-semibold text-white"
                             style="background: #2a5a94">
                            {{ $userInitial }}
                        </div>

                        <span class="hidden max-w-[120px] truncate text-xs font-semibold sm:block"
                              style="color: var(--text)">
                            {{ $currentUser->name ?? 'User' }}
                        </span>

                        <i data-lucide="chevron-down"
                           class="hidden h-4 w-4 sm:block"
                           style="color: var(--muted)"></i>

                    </button>

                    <div
                        x-cloak
                        x-show="profileOpen"
                        x-transition.opacity.duration.150ms
                        class="menu-panel absolute right-0 mt-2 w-64 overflow-hidden">

                        <div class="flex items-center gap-3 border-b p-4" style="border-color: var(--line)">

                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-sm font-semibold text-white"
                                 style="background: #2a5a94">
                                {{ $userInitial }}
                            </div>

                            <div class="min-w-0">

                                <div class="truncate text-sm font-semibold" style="color: var(--text)">
                                    {{ $currentUser->name ?? 'User' }}
                                </div>

                                <div class="truncate text-xs" style="color: var(--muted)">
                                    {{ $currentUser->email ?? '' }}
                                </div>

                                <div class="mt-1.5">
                                    <span class="app-badge">{{ $roleLabel }}</span>
                                </div>

                            </div>

                        </div>

                        <div class="p-1.5">

                            @if(Route::has('profile.edit'))

                                <a
                                    href="{{ route('profile.edit') }}"
                                    @click="startNavigation('profile.edit')"
                                    class="menu-item">

                                    <i data-lucide="user-round" class="h-4 w-4" style="color: var(--muted)"></i>
                                    My profile
                                </a>

                            @endif

                            <form method="POST" action="{{ route('logout') }}">

                                @csrf

                                <button type="submit" class="menu-item danger">
                                    <i data-lucide="log-out" class="h-4 w-4"></i>
                                    Sign out
                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        </header>

        {{-- PAGE CONTENT --}}
        <main class="app-content px-4 py-6 sm:px-6 lg:px-8">

            <div class="mx-auto max-w-[1440px]">

                @yield('content')

            </div>

        </main>

        {{-- FOOTER --}}
        <footer
            class="border-t px-4 py-4 text-center text-xs sm:px-6 lg:px-8"
            style="border-color: var(--line); color: var(--muted)">

            &copy; {{ now($companyTimezone)->format('Y') }}
            {{ $companyName }}. Management System.

        </footer>

    </div>

</div>

@stack('scripts')

</body>
</html>
