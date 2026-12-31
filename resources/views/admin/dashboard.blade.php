<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard | POS System</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        /* Sidebar menu hover & active styles */
        .sidebar-item {
            color: #94a3b8;
            background-color: transparent;
            transition: all 0.15s ease-in-out;
            cursor: pointer;
        }

        .sidebar-item:hover {
            color: #ffffff !important;
            background-color: rgba(255, 255, 255, 0.08) !important;
        }

        .sidebar-item:hover svg {
            color: #ffffff !important;
        }

        .sidebar-item.active {
            background-color: #2563eb !important;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35);
        }

        .sidebar-item.active svg {
            color: #ffffff !important;
        }

        /* Submenu items */
        .sidebar-subitem {
            color: #94a3b8;
            background-color: transparent;
            transition: all 0.15s ease-in-out;
        }

        .sidebar-subitem:hover {
            color: #ffffff !important;
            background-color: rgba(255, 255, 255, 0.07) !important;
        }

        .sidebar-subitem:hover svg {
            color: #ffffff !important;
        }

        .sidebar-subitem.active {
            background-color: #2563eb !important;
            color: #ffffff !important;
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.35);
        }

        .sidebar-subitem.active svg {
            color: #ffffff !important;
        }

        /* Custom scrollbar for sidebar */
        .custom-scrollbar::-webkit-scrollbar {
            width: 5px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 9999px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        /* Date Preset Buttons Styling */
        .date-preset-btn {
            background-color: #ffffff;
            color: #334155;
            border: 1px solid #cbd5e1;
            transition: all 0.15s ease-in-out;
            cursor: pointer;
        }

        .date-preset-btn:hover {
            background-color: #f8fafc;
            color: #0f172a;
            border-color: #94a3b8;
        }

        .date-preset-btn.active {
            background-color: #0088ff !important;
            color: #ffffff !important;
            border-color: #0088ff !important;
            font-weight: 500;
        }

        .date-preset-btn.active:hover {
            background-color: #0077ee !important;
            color: #ffffff !important;
            border-color: #0077ee !important;
        }
    </style>
</head>

<body class="h-full bg-slate-100 text-slate-800 flex overflow-hidden">
    <!-- Admin Sidebar -->
    @if (!auth('admin')->user()?->is_it_team)
        @include('admin.sidebar')
    @endif

    <!-- Main Wrapper with Empty Top Bar -->
    <div class="flex-1 flex flex-col min-h-screen overflow-hidden">
        <!-- Top Bar (matching sidebar #071322) -->
        <header class="h-16 border-b border-slate-800/80 bg-[#071322] shrink-0 flex items-center justify-end px-6">
            @if (auth('admin')->user()?->is_it_team)
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold uppercase tracking-wider transition-colors cursor-pointer">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('admin.pos') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider shadow-xs transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <span>POS</span>
                </a>
            @endif
        </header>

        <!-- Dashboard Content Canvas -->
        <main class="flex-1 overflow-y-auto bg-slate-50 p-3 sm:p-8">
            <div class="max-w-7xl mx-auto space-y-3 sm:space-y-8">

                <!-- Header Row: Title & Subtitle -->
                <div>
                    <h1 class="text-lg sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        Dashboard
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5 sm:mt-1 font-normal">
                        Here's what's happening with your business today.
                    </p>
                </div>

                <!-- Date Filter Bar (Above Financial Summary Cards) -->
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2 sm:gap-3 sm:-mt-2">
                    <!-- Left: Date Range Box -->
                    <form method="GET" action="{{ route('admin.dashboard') }}"
                        class="inline-flex items-center bg-white border border-slate-300/80 rounded-md px-2 py-1 sm:px-3 sm:py-1.5 shadow-2xs hover:border-slate-400 transition-colors w-fit gap-1.5 sm:gap-2">
                        <input type="date" name="start_date"
                            value="{{ $startDateStr ?? now()->startOfYear()->format('Y-m-d') }}"
                            onchange="this.form.submit()"
                            class="text-[11px] sm:text-xs text-slate-700 bg-transparent focus:outline-none cursor-pointer"
                            title="Start date">
                        <span class="text-slate-400 text-[11px] sm:text-xs">→</span>
                        <input type="date" name="end_date" value="{{ $endDateStr ?? now()->format('Y-m-d') }}"
                            onchange="this.form.submit()"
                            class="text-[11px] sm:text-xs text-slate-700 bg-transparent focus:outline-none cursor-pointer"
                            title="End date">
                    </form>

                    <!-- Right: Quick Filter Presets + Single Year/Month Selector -->
                    <div class="inline-flex items-center gap-1 sm:gap-1.5 flex-wrap" id="datePresetGroup">
                        <a href="{{ route('admin.dashboard', ['range' => 'today']) }}"
                            class="date-preset-btn {{ ($activeRange ?? 'today') === 'today' ? 'active' : '' }} px-2 py-0.5 sm:px-3 sm:py-1 rounded-md text-[11px] sm:text-xs">
                            Today
                        </a>
                        <a href="{{ route('admin.dashboard', ['range' => 'yesterday']) }}"
                            class="date-preset-btn {{ ($activeRange ?? 'today') === 'yesterday' ? 'active' : '' }} px-2 py-0.5 sm:px-3 sm:py-1 rounded-md text-[11px] sm:text-xs">
                            Yesterday
                        </a>
                        <a href="{{ route('admin.dashboard', ['range' => '7days']) }}"
                            class="date-preset-btn {{ ($activeRange ?? 'today') === '7days' ? 'active' : '' }} px-2 py-0.5 sm:px-3 sm:py-1 rounded-md text-[11px] sm:text-xs">
                            Last 7 Days
                        </a>

                        @php
                            $isYearMonthActive = in_array($activeRange ?? 'today', ['year', 'month', 'custom_year', 'custom_month'], true);
                        @endphp
                        <form method="GET" action="{{ route('admin.dashboard') }}"
                            class="inline-flex items-center rounded-md px-2 py-0.5 sm:px-2.5 sm:py-1 transition-colors gap-1.5 border {{ $isYearMonthActive ? 'bg-[#0088ff] border-[#0088ff] text-white' : 'bg-white border-slate-300 text-slate-700 hover:border-slate-400' }}">
                            <select name="year" onchange="this.form.submit()"
                                class="text-[11px] sm:text-xs bg-transparent focus:outline-none cursor-pointer font-medium {{ $isYearMonthActive ? 'text-white' : 'text-slate-700' }}"
                                title="Select Year">
                                @if (!$isYearMonthActive)
                                    <option value="" class="text-slate-800 bg-white" selected>Year</option>
                                @endif
                                @foreach ($availableYears ?? [now()->year] as $yr)
                                    <option value="{{ $yr }}" class="text-slate-800 bg-white" {{ $isYearMonthActive && (int) ($selectedYear ?? 0) === (int) $yr ? 'selected' : '' }}>
                                        {{ $yr }}
                                    </option>
                                @endforeach
                            </select>
                            <span class="text-xs {{ $isYearMonthActive ? 'text-white/60' : 'text-slate-300' }}">|</span>
                            <select name="month" onchange="this.form.submit()"
                                class="text-[11px] sm:text-xs bg-transparent focus:outline-none cursor-pointer font-medium {{ $isYearMonthActive ? 'text-white' : 'text-slate-700' }}"
                                title="Select Month">
                                <option value="" class="text-slate-800 bg-white">All Months</option>
                                @for ($m = 1; $m <= 12; $m++)
                                    <option value="{{ $m }}" class="text-slate-800 bg-white" {{ (int) ($selectedMonth ?? 0) === $m ? 'selected' : '' }}>
                                        {{ \Carbon\Carbon::createFromDate(null, $m, 1)->format('F') }}
                                    </option>
                                @endfor
                            </select>
                        </form>
                    </div>
                </div>

                <!-- Financial Summary Cards (Compact responsive grid: 2 on mobile, 4 on desktop) -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-4">

                    <!-- 1. Total Sales (Indigo / Purple light tint) -->
                    <div
                        class="bg-[#f5f5ff] rounded-xl sm:rounded-2xl p-2.5 sm:p-4 border border-[#d6d6f5] shadow-xs hover:shadow-md transition-all duration-200 flex flex-col justify-between">
                        <div class="flex items-start justify-between gap-1">
                            <span
                                class="text-[9px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-wider">TOTAL
                                SALES</span>
                            <div
                                class="h-7 w-7 sm:h-9 sm:w-9 rounded-lg sm:rounded-xl bg-white border border-[#d6d6f5] flex items-center justify-center text-[#5550dc] shadow-2xs shrink-0">
                                <svg class="h-3.5 w-3.5 sm:h-4 sm:w-4" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                        d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                </svg>
                            </div>
                        </div>
                        <div class="mt-2 sm:mt-4">
                            <div class="text-base sm:text-2xl font-extrabold text-slate-900 tracking-tight truncate">Rs
                                {{ number_format((float) ($totalSalesAmount ?? 0), 2) }}</div>
                            <div
                                class="mt-1 sm:mt-2.5 flex items-center gap-1 text-[10px] sm:text-xs font-semibold text-emerald-600">
                                <span>{{ $totalSalesCount ?? 0 }} orders</span>
                                <span class="text-slate-400 font-normal">completed</span>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Total Products (Emerald / Mint light tint) -->
                    <div
                        class="bg-[#f0fdf7] rounded-xl sm:rounded-2xl p-2.5 sm:p-4 border border-[#c1f0d9] shadow-xs hover:shadow-md transition-all duration-200 flex flex-col justify-between">
                        <div class="flex items-start justify-between gap-1">
                            <span
                                class="text-[9px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-wider leading-tight">TOTAL<br>PRODUCTS</span>
                            <div
                                class="h-7 w-7 sm:h-9 sm:w-9 rounded-lg sm:rounded-xl bg-white border border-[#c1f0d9] flex items-center justify-center text-[#059669] shadow-2xs shrink-0">
                                <svg class="h-3.5 w-3.5 sm:h-4 sm:w-4" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                            </div>
                        </div>
                        <div class="mt-2 sm:mt-4">
                            <div class="text-base sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                                {{ $totalProducts ?? 0 }}</div>
                            <div class="mt-1 sm:mt-2.5 flex items-center gap-1 text-[10px] sm:text-xs text-slate-500">
                                <span class="font-bold text-slate-800">{{ $activeProducts ?? 0 }}</span>
                                <span class="text-slate-400 font-normal">active</span>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Total Staff / Sales Persons (Amber / Warm gold light tint) -->
                    <div
                        class="bg-[#fffdf2] rounded-xl sm:rounded-2xl p-2.5 sm:p-4 border border-[#fdebb8] shadow-xs hover:shadow-md transition-all duration-200 flex flex-col justify-between">
                        <div class="flex items-start justify-between gap-1">
                            <span
                                class="text-[9px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-wider">{{ $isStaff ?? false ? 'SALES PERSONS' : 'TOTAL STORES' }}</span>
                            <div
                                class="h-7 w-7 sm:h-9 sm:w-9 rounded-lg sm:rounded-xl bg-white border border-[#fdebb8] flex items-center justify-center text-[#d97706] shadow-2xs shrink-0">
                                <svg class="h-3.5 w-3.5 sm:h-4 sm:w-4" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                        </div>
                        <div class="mt-2 sm:mt-4">
                            @if ($isStaff ?? false)
                                <div class="text-base sm:text-2xl font-extrabold text-[#d97706] tracking-tight">
                                    {{ $totalSalesPersons ?? 0 }}</div>
                                <div
                                    class="mt-1 sm:mt-2.5 flex items-center gap-1 text-[10px] sm:text-xs font-semibold text-[#b45309]">
                                    <span class="text-slate-400 font-normal">added by you</span>
                                </div>
                            @else
                                <div class="text-base sm:text-2xl font-extrabold text-[#d97706] tracking-tight">
                                    {{ \App\Models\Store::count() }}</div>
                            @endif
                        </div>
                    </div>

                    <!-- 5. Bulk Products / Incentive Earned (Sky / Blue light tint) -->
                    <div
                        class="bg-[#f0f9ff] rounded-xl sm:rounded-2xl p-2.5 sm:p-4 border border-[#bae6fd] shadow-xs hover:shadow-md transition-all duration-200 flex flex-col justify-between">
                        <div class="flex items-start justify-between gap-1">
                            <span
                                class="text-[9px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-wider">{{ $isStaff ?? false ? 'INCENTIVE EARNED' : 'BULK PRODUCTS' }}</span>
                            <div
                                class="h-7 w-7 sm:h-9 sm:w-9 rounded-lg sm:rounded-xl bg-white border border-[#bae6fd] flex items-center justify-center text-[#0284c7] shadow-2xs shrink-0">
                                <svg class="h-3.5 w-3.5 sm:h-4 sm:w-4" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                                </svg>
                            </div>
                        </div>
                        <div class="mt-2 sm:mt-4">
                            @if ($isStaff ?? false)
                                <div
                                    class="text-base sm:text-2xl font-extrabold text-slate-900 tracking-tight truncate">
                                    Rs {{ number_format((float) ($incentiveEarned ?? 0), 2) }}</div>
                                <div
                                    class="mt-1 sm:mt-2.5 flex items-center gap-1 text-[10px] sm:text-xs text-slate-500 font-medium">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                    <span class="text-slate-600 font-medium truncate">{{ $incentivePercent ?? 0 }}%
                                        incentive slab</span>
                                </div>
                            @else
                                <div class="text-base sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                                    {{ $totalBulkProducts ?? 0 }}</div>
                                <div
                                    class="mt-1 sm:mt-2.5 flex items-center gap-1 text-[10px] sm:text-xs text-slate-500 font-medium">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                    <span class="text-slate-600 font-medium truncate">bulk inventory</span>
                                </div>
                            @endif
                        </div>
                    </div>

                </div>

                @if (!auth('store')->check() && !($isStaff ?? false) && !(auth('admin')->user()?->is_it_team ?? false))
                    @php
                        $itUser = auth('admin')->user();
                        $dashboardStoresQuery = \App\Models\Store::orderBy('name');
                        if ($itUser && $itUser->is_it_team && $itUser->store_id) {
                            $dashboardStoresQuery->where('id', $itUser->store_id);
                        }
                        $dashboardStores = $dashboardStoresQuery->get();
                    @endphp
                    @if ($dashboardStores->count() > 0)
                        <div class="space-y-2.5">
                            <h2 class="text-xs sm:text-sm font-bold text-slate-800">Store Sales</h2>
                            <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-4">
                                @foreach ($dashboardStores as $st)
                                    @php
                                        $stSalesQuery = \App\Models\Sale::where('store_id', $st->id);
                                        if (isset($startDate, $endDate)) {
                                            $stSalesQuery->whereBetween('sale_date', [$startDate, $endDate]);
                                        }
                                        $stTotal = (float) $stSalesQuery->sum('grand_total');
                                        $stOrders = (int) $stSalesQuery->count();
                                    @endphp
                                    <div
                                        class="bg-[#f7f7ff] rounded-xl sm:rounded-2xl p-2.5 sm:p-4 border border-[#e3e4ff] shadow-xs hover:shadow-md transition-all duration-200 flex flex-col justify-between">
                                        <div class="flex items-start justify-between gap-1">
                                            <span
                                                class="text-[9px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-wider truncate">{{ $st->name }}</span>
                                            <div
                                                class="h-7 w-7 sm:h-9 sm:w-9 rounded-lg sm:rounded-xl bg-white border border-[#e3e4ff] flex items-center justify-center text-[#4f46e5] shadow-2xs shrink-0">
                                                <svg class="h-3.5 w-3.5 sm:h-4 sm:w-4" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2.2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                                </svg>
                                            </div>
                                        </div>
                                        <div class="mt-2 sm:mt-4">
                                            <div
                                                class="text-base sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                                                Rs {{ number_format($stTotal, 2) }}</div>
                                            <div
                                                class="mt-1 sm:mt-2.5 flex items-center gap-1 text-[10px] sm:text-xs font-semibold">
                                                <span class="text-emerald-600">{{ $stOrders }} orders</span>
                                                <span class="text-slate-400 font-normal">completed</span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endif

                <!-- 2 & 3. Sales Analytics & Payment Collection Layout -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-3 sm:gap-6">

                    <!-- Left: Sales Overview (2 Cols) -->
                    <div
                        class="lg:col-span-2 bg-white rounded-xl sm:rounded-2xl p-3.5 sm:p-6 border border-slate-200/80 shadow-xs flex flex-col justify-between">
                        <div>
                            <!-- Header & Filter Controls -->
                            <div
                                class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 sm:gap-3 pb-3 sm:pb-5 border-b border-slate-100">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h2 class="text-sm sm:text-base font-bold text-slate-900 tracking-tight">Sales
                                            Overview</h2>
                                        <span
                                            class="text-[10px] sm:text-xs px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700 font-semibold">Real-time</span>
                                    </div>
                                    <p class="text-[11px] sm:text-xs text-slate-500 mt-0.5">Sales trends and revenue
                                        stream performance</p>
                                </div>

                                <div class="flex flex-wrap items-center gap-2">
                                    <!-- Sales Type Selector -->
                                    <div class="inline-flex rounded-xl bg-slate-100 p-1 text-xs font-medium text-slate-600"
                                        id="salesTypeSelector">
                                        <button type="button" data-sales-type="total"
                                            class="sales-tab-btn active px-2.5 py-1 rounded-lg bg-white text-indigo-600 font-semibold shadow-2xs cursor-pointer transition-all">Total</button>
                                        <button type="button" data-sales-type="invoice"
                                            class="sales-tab-btn px-2.5 py-1 rounded-lg hover:text-slate-900 cursor-pointer transition-all">Invoices</button>
                                        <button type="button" data-sales-type="pos"
                                            class="sales-tab-btn px-2.5 py-1 rounded-lg hover:text-slate-900 cursor-pointer transition-all">POS</button>
                                    </div>

                                    <!-- Period Selector -->
                                    <select id="salesPeriodSelect"
                                        class="text-xs font-medium text-slate-700 bg-slate-50 border border-slate-200 rounded-xl px-2.5 py-1.5 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 cursor-pointer">
                                        <option value="weekly">This Week</option>
                                        <option value="monthly" selected>This Month</option>
                                        <option value="quarterly">Quarterly</option>
                                        <option value="yearly">This Year</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Summary Metric for selected period -->
                            <div class="flex items-baseline justify-between mt-5 mb-4">
                                <div>
                                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total
                                        Sales for Period</span>
                                    <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-0.5"
                                        id="salesSummaryAmount">Rs
                                        {{ number_format((float) ($totalSalesAmount ?? 0), 2) }}</div>
                                </div>
                                <div class="flex items-center gap-3 text-xs text-slate-500">
                                    <div class="flex items-center gap-1.5">
                                        <span class="h-2.5 w-2.5 rounded-full bg-sky-400"></span>
                                        <span>POS Sales (<strong class="text-slate-800">Rs
                                                {{ number_format((float) ($totalSalesAmount ?? 0), 2) }}</strong>)</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Line Chart Canvas -->
                            <div class="h-64 sm:h-72 w-full relative">
                                <canvas id="salesOverviewChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Payment Collection (1 Col) -->
                    <div
                        class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs flex flex-col justify-between">
                        <div>
                            <!-- Header -->
                            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                                <div>
                                    <h2 class="text-base font-bold text-slate-900 tracking-tight">Payment Collection
                                    </h2>
                                    <p class="text-xs text-slate-500 mt-0.5">Distribution across payment modes</p>
                                </div>
                                <span
                                    class="text-xs font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-100">Total
                                    Rs {{ number_format((float) ($totalSalesAmount ?? 0), 2) }}</span>
                            </div>

                            <!-- Donut Chart Container -->
                            <div class="h-48 sm:h-52 w-full relative my-4 flex items-center justify-center">
                                <canvas id="paymentDonutChart"></canvas>
                                <!-- Center Total Text Overlay -->
                                <div
                                    class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                                    <span
                                        class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Collected</span>
                                    <span class="text-lg font-extrabold text-slate-900 tracking-tight">Rs
                                        {{ number_format((float) ($totalSalesAmount ?? 0), 2) }}</span>
                                </div>
                            </div>

                            <!-- Payment Breakdown Compact Legend -->
                            @php
                                $pbTotal = max(1, array_sum($paymentBreakdown ?? []));
                                $upiAmt = $paymentBreakdown['upi'] ?? 0;
                                $cashAmt = $paymentBreakdown['cash'] ?? 0;
                                $bankAmt = $paymentBreakdown['bank'] ?? 0;
                                $cardAmt = $paymentBreakdown['card'] ?? 0;
                            @endphp
                            <div class="space-y-2.5 pt-2 border-t border-slate-100">
                                <!-- UPI -->
                                <div class="flex items-center justify-between text-xs">
                                    <div class="flex items-center gap-2">
                                        <span class="h-2.5 w-2.5 rounded-full bg-indigo-600"></span>
                                        <span class="font-medium text-slate-700">UPI</span>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="font-bold text-slate-900">Rs
                                            {{ number_format($upiAmt, 2) }}</span>
                                        <span
                                            class="text-slate-400 w-11 text-right font-medium">{{ number_format(($upiAmt / $pbTotal) * 100, 1) }}%</span>
                                    </div>
                                </div>

                                <!-- Cash -->
                                <div class="flex items-center justify-between text-xs">
                                    <div class="flex items-center gap-2">
                                        <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                                        <span class="font-medium text-slate-700">Cash</span>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="font-bold text-slate-900">Rs
                                            {{ number_format($cashAmt, 2) }}</span>
                                        <span
                                            class="text-slate-400 w-11 text-right font-medium">{{ number_format(($cashAmt / $pbTotal) * 100, 1) }}%</span>
                                    </div>
                                </div>

                                <!-- Bank Transfer -->
                                <div class="flex items-center justify-between text-xs">
                                    <div class="flex items-center gap-2">
                                        <span class="h-2.5 w-2.5 rounded-full bg-amber-500"></span>
                                        <span class="font-medium text-slate-700">Bank Transfer</span>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="font-bold text-slate-900">Rs
                                            {{ number_format($bankAmt, 2) }}</span>
                                        <span
                                            class="text-slate-400 w-11 text-right font-medium">{{ number_format(($bankAmt / $pbTotal) * 100, 1) }}%</span>
                                    </div>
                                </div>

                                <!-- Card -->
                                <div class="flex items-center justify-between text-xs">
                                    <div class="flex items-center gap-2">
                                        <span class="h-2.5 w-2.5 rounded-full bg-sky-500"></span>
                                        <span class="font-medium text-slate-700">Card</span>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="font-bold text-slate-900">Rs
                                            {{ number_format($cardAmt, 2) }}</span>
                                        <span
                                            class="text-slate-400 w-11 text-right font-medium">{{ number_format(($cardAmt / $pbTotal) * 100, 1) }}%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- 4. Recent Invoices Full-Width Table Card -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                    <!-- Table Header & Controls -->
                    <div
                        class="p-5 sm:p-6 border-b border-slate-100 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div>
                            <div class="flex items-center gap-2.5">
                                <h2 class="text-base font-bold text-slate-900 tracking-tight">Recent Invoices</h2>
                                <span
                                    class="text-xs px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200/60 font-semibold">{{ $totalSalesCount ?? 0 }}
                                    invoices</span>
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5">Manage and track pending customer payments</p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2.5">
                            <!-- Search Field -->
                            <div class="relative">
                                <svg class="h-4 w-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                                <input type="text" id="invoiceSearchInput"
                                    placeholder="Search customer or invoice..."
                                    class="text-xs pl-9 pr-3 py-1.5 rounded-xl border border-slate-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 w-52 sm:w-60" />
                            </div>

                            <!-- Status Filter -->
                            <select id="invoiceStatusFilter"
                                class="text-xs font-medium text-slate-700 bg-white border border-slate-200 rounded-xl px-2.5 py-1.5 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 cursor-pointer">
                                <option value="all">All Statuses</option>
                                <option value="Unpaid">Unpaid</option>
                                <option value="Partially Paid">Partially Paid</option>
                                <option value="Overdue">Overdue</option>
                            </select>

                            @if (!(auth('admin')->user()?->is_it_team ?? false))
                            <!-- View All Button -->
                            <button type="button"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-indigo-600 bg-indigo-50/70 hover:bg-indigo-100/70 rounded-xl transition-colors cursor-pointer">
                                <span>View All</span>
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                            @endif
                        </div>
                    </div>

                    <!-- Responsive Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr
                                    class="bg-slate-50/75 border-b border-slate-100 text-slate-500 uppercase tracking-wider font-semibold text-[11px]">
                                    <th class="py-3 px-5">Invoice #</th>
                                    <th class="py-3 px-5">Customer</th>
                                    <th class="py-3 px-5">Invoice Date</th>
                                    <th class="py-3 px-5 text-right">Invoice Amount</th>
                                    <th class="py-3 px-5 text-right">Paid Amount</th>
                                    <th class="py-3 px-5 text-center">Status</th>
                                    @if (!(auth('admin')->user()?->is_it_team ?? false))
                                    <th class="py-3 px-5 text-center">Action</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100" id="invoicesTableBody">
                                @forelse($recentSales ?? [] as $sale)
                                    <tr class="invoice-row hover:bg-slate-50/80 transition-colors"
                                        data-status="{{ ucfirst($sale->payment_status ?? 'paid') }}">
                                        <td class="py-3.5 px-5 font-semibold text-slate-900">
                                            <a href="{{ route('admin.sales.index') }}"
                                                class="hover:text-indigo-600">{{ $sale->invoice_number }}</a>
                                        </td>
                                        <td class="py-3.5 px-5">
                                            <div class="font-medium text-slate-900">
                                                {{ $sale->customer_name ?? 'Walk In Customer' }}</div>
                                            @if ($sale->salesPerson)
                                                <div class="text-[11px] text-slate-400">SP:
                                                    {{ $sale->salesPerson->name }}</div>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-5 text-slate-600">
                                            {{ $sale->sale_date ? $sale->sale_date->format('M d, Y') : $sale->created_at->format('M d, Y') }}
                                        </td>
                                        <td class="py-3.5 px-5 text-right font-semibold text-slate-900">Rs
                                            {{ number_format((float) $sale->grand_total, 2) }}</td>
                                        <td class="py-3.5 px-5 text-right font-semibold text-emerald-600">Rs
                                            {{ number_format((float) $sale->paid_amount, 2) }}</td>
                                        <td class="py-3.5 px-5 text-center">
                                            <span
                                                class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/70 uppercase">
                                                {{ $sale->payment_status ?? 'paid' }}
                                            </span>
                                        </td>
                                        @if (!(auth('admin')->user()?->is_it_team ?? false))
                                        <td class="py-3.5 px-5 text-center">
                                            <a href="{{ route('admin.sales.index') }}"
                                                class="text-indigo-600 hover:text-indigo-800 font-semibold text-xs">View</a>
                                        </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="py-8 text-center text-slate-400 text-xs">No invoices
                                            found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if (false)
                    <!-- 5. Inventory (Low Stock Alerts) and Recent Transactions Layout -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                        <!-- Left: Low Stock Alerts -->
                        <div
                            class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs flex flex-col justify-between">
                            <div>
                                <!-- Header -->
                                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <h2 class="text-base font-bold text-slate-900 tracking-tight">Low Stock
                                                Alerts</h2>
                                            <span
                                                class="text-xs px-2 py-0.5 rounded-full bg-orange-50 text-orange-700 border border-orange-200 font-semibold">8
                                                Items</span>
                                        </div>
                                        <p class="text-xs text-slate-500 mt-0.5">Inventory items below replenishment
                                            threshold</p>
                                    </div>
                                    <button type="button"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:text-indigo-600 bg-slate-50 hover:bg-indigo-50/60 rounded-xl transition-colors border border-slate-200 cursor-pointer">
                                        <span>View Inventory</span>
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 5l7 7-7 7" />
                                        </svg>
                                    </button>
                                </div>

                                <!-- Inventory List Table -->
                                <div class="overflow-x-auto mt-3">
                                    <table class="w-full text-left border-collapse text-xs">
                                        <thead>
                                            <tr
                                                class="text-slate-400 uppercase tracking-wider font-medium text-[10px] border-b border-slate-100">
                                                <th class="py-2.5">Product</th>
                                                <th class="py-2.5">SKU</th>
                                                <th class="py-2.5 text-center">Stock</th>
                                                <th class="py-2.5 text-center">Reorder</th>
                                                <th class="py-2.5 text-right">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100">
                                            <!-- Product 1 (Out of stock) -->
                                            <tr class="hover:bg-slate-50/60">
                                                <td class="py-3">
                                                    <div class="font-semibold text-slate-900">Thermal Receipt Paper
                                                        80mm</div>
                                                    <div class="text-[11px] text-slate-400">Rolls Pack of 20</div>
                                                </td>
                                                <td class="py-3 text-slate-500 font-mono text-[11px]">POS-PAP-80</td>
                                                <td class="py-3 text-center font-bold text-rose-600">0</td>
                                                <td class="py-3 text-center text-slate-500">25</td>
                                                <td class="py-3 text-right">
                                                    <span
                                                        class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                                        Out of Stock
                                                    </span>
                                                </td>
                                            </tr>

                                            <!-- Product 2 (Critically low) -->
                                            <tr class="hover:bg-slate-50/60">
                                                <td class="py-3">
                                                    <div class="font-semibold text-slate-900">Wireless Barcode Scanner
                                                    </div>
                                                    <div class="t ext-[11px] text-slate-400">USB 2.4GHz Handheld</div>
                                                </td>
                                                <td class="py-3 text-slate-500 font-mono text-[11px]">SCN-WL-24</td>
                                                <td class="py-3 text-center font-bold text-orange-600">2</td>
                                                <td class="py-3 text-center text-slate-500">10</td>
                                                <td class="py-3 text-right">
                                                    <span
                                                        class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-orange-50 text-orange-700 border border-orange-200">
                                                        Critical (2 left)
                                                    </span>
                                                </td>
                                            </tr>

                                            <!-- Product 3 (Low stock) -->
                                            <tr class="hover:bg-slate-50/60">
                                                <td class="py-3">
                                                    <div class="font-semibold text-slate-900">Cash Drawer Heavy Duty
                                                    </div>
                                                    <div class="text-[11px] text-slate-400">RJ11 4-Bill 8-Coin</div>
                                                </td>
                                                <td class="py-3 text-slate-500 font-mono text-[11px]">CDR-RJ-48</td>
                                                <td class="py-3 text-center font-bold text-amber-600">4</td>
                                                <td class="py-3 text-center text-slate-500">12</td>
                                                <td class="py-3 text-right">
                                                    <span
                                                        class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                                        Low Stock
                                                    </span>
                                                </td>
                                            </tr>

                                            <!-- Product 4 (Low stock) -->
                                            <tr class="hover:bg-slate-50/60">
                                                <td class="py-3">
                                                    <div class="font-semibold text-slate-900">Direct Thermal Labels 4x6
                                                    </div>
                                                    <div class="text-[11px] text-slate-400">500 Labels / Roll</div>
                                                </td>
                                                <td class="py-3 text-slate-500 font-mono text-[11px]">LBL-4X6-500</td>
                                                <td class="py-3 text-center font-bold text-amber-600">7</td>
                                                <td class="py-3 text-center text-slate-500">20</td>
                                                <td class="py-3 text-right">
                                                    <span
                                                        class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                                        Low Stock
                                                    </span>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Right: Recent Transactions -->
                        <div
                            class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs flex flex-col justify-between">
                            <div>
                                <!-- Header -->
                                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                                    <div>
                                        <h2 class="text-base font-bold text-slate-900 tracking-tight">Recent
                                            Transactions</h2>
                                        <p class="text-xs text-slate-500 mt-0.5">Latest sales, collections & business
                                            expenses</p>
                                    </div>
                                    <button type="button"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:text-indigo-600 bg-slate-50 hover:bg-indigo-50/60 rounded-xl transition-colors border border-slate-200 cursor-pointer">
                                        <span>View All</span>
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 5l7 7-7 7" />
                                        </svg>
                                    </button>
                                </div>

                                <!-- Transactions Table -->
                                <div class="overflow-x-auto mt-3">
                                    <table class="w-full text-left border-collapse text-xs">
                                        <thead>
                                            <tr
                                                class="text-slate-400 uppercase tracking-wider font-medium text-[10px] border-b border-slate-100">
                                                <th class="py-2.5">Ref #</th>
                                                <th class="py-2.5">Description</th>
                                                <th class="py-2.5">Type</th>
                                                <th class="py-2.5">Method</th>
                                                <th class="py-2.5 text-right">Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100">
                                            <!-- Tx 1: Invoice Payment (Incoming) -->
                                            <tr class="hover:bg-slate-50/60">
                                                <td class="py-3 font-mono font-medium text-slate-900 text-[11px]">
                                                    TXN-9021</td>
                                                <td class="py-3">
                                                    <div class="font-medium text-slate-800">Payment for INV-2026-092
                                                    </div>
                                                    <div class="text-[11px] text-slate-400">Kavya Infotech</div>
                                                </td>
                                                <td class="py-3">
                                                    <span
                                                        class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-emerald-50 text-emerald-700">Invoice
                                                        Pay</span>
                                                </td>
                                                <td class="py-3 text-slate-600">UPI / QR</td>
                                                <td class="py-3 text-right font-bold text-emerald-600">+₹7,500</td>
                                            </tr>

                                            <!-- Tx 2: POS Sale (Incoming) -->
                                            <tr class="hover:bg-slate-50/60">
                                                <td class="py-3 font-mono font-medium text-slate-900 text-[11px]">
                                                    POS-4890</td>
                                                <td class="py-3">
                                                    <div class="font-medium text-slate-800">Walk-in Customer Order
                                                    </div>
                                                    <div class="text-[11px] text-slate-400">Terminal #1 • Cashier 02
                                                    </div>
                                                </td>
                                                <td class="py-3">
                                                    <span
                                                        class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-indigo-50 text-indigo-700">POS
                                                        Sale</span>
                                                </td>
                                                <td class="py-3 text-slate-600">Cash</td>
                                                <td class="py-3 text-right font-bold text-emerald-600">+₹1,850</td>
                                            </tr>

                                            <!-- Tx 3: Expense (Outgoing) -->
                                            <tr class="hover:bg-slate-50/60">
                                                <td class="py-3 font-mono font-medium text-slate-900 text-[11px]">
                                                    EXP-1104</td>
                                                <td class="py-3">
                                                    <div class="font-medium text-slate-800">High-speed Internet &
                                                        Utility</div>
                                                    <div class="text-[11px] text-slate-400">Airtel Broadband</div>
                                                </td>
                                                <td class="py-3">
                                                    <span
                                                        class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-rose-50 text-rose-700">Expense</span>
                                                </td>
                                                <td class="py-3 text-slate-600">Bank Transfer</td>
                                                <td class="py-3 text-right font-bold text-rose-600">-₹2,499</td>
                                            </tr>

                                            <!-- Tx 4: POS Sale (Incoming) -->
                                            <tr class="hover:bg-slate-50/60">
                                                <td class="py-3 font-mono font-medium text-slate-900 text-[11px]">
                                                    POS-4891</td>
                                                <td class="py-3">
                                                    <div class="font-medium text-slate-800">Retail Accessories Bundle
                                                    </div>
                                                    <div class="text-[11px] text-slate-400">Terminal #2 • Cashier 01
                                                    </div>
                                                </td>
                                                <td class="py-3">
                                                    <span
                                                        class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-indigo-50 text-indigo-700">POS
                                                        Sale</span>
                                                </td>
                                                <td class="py-3 text-slate-600">Credit Card</td>
                                                <td class="py-3 text-right font-bold text-emerald-600">+₹3,420</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- 7. Follow-ups and Notes (Two Compact Cards Side-by-Side) -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                        <!-- Upcoming Follow-ups -->
                        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs">
                            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                                <div class="flex items-center gap-2">
                                    <h2 class="text-base font-bold text-slate-900 tracking-tight">Upcoming Follow-ups
                                    </h2>
                                    <span
                                        class="text-xs px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700 font-semibold">3
                                        Active</span>
                                </div>
                                <a href="#"
                                    class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">View All</a>
                            </div>

                            <div class="divide-y divide-slate-100 mt-2">
                                <!-- Follow-up 1 (Overdue) -->
                                <div class="py-3.5 flex items-center justify-between gap-3">
                                    <div class="flex items-start gap-3">
                                        <div
                                            class="h-8 w-8 rounded-lg bg-rose-50 border border-rose-100 flex items-center justify-center shrink-0 text-rose-600 mt-0.5">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <div class="text-xs font-bold text-slate-900 flex items-center gap-2">
                                                <span>Vikram Malhotra</span>
                                                <span
                                                    class="inline-flex items-center px-1.5 py-0.2 rounded text-[10px] font-semibold bg-rose-100/70 text-rose-700">Overdue
                                                    (Oct 25)</span>
                                            </div>
                                            <p class="text-[11px] text-slate-500 mt-0.5">Quote revision discussion for
                                                ERP annual license</p>
                                        </div>
                                    </div>
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200 shrink-0">
                                        Negotiation
                                    </span>
                                </div>

                                <!-- Follow-up 2 (Today) -->
                                <div class="py-3.5 flex items-center justify-between gap-3">
                                    <div class="flex items-start gap-3">
                                        <div
                                            class="h-8 w-8 rounded-lg bg-indigo-50 border border-indigo-100 flex items-center justify-center shrink-0 text-indigo-600 mt-0.5">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <div class="text-xs font-bold text-slate-900 flex items-center gap-2">
                                                <span>Ritu Sharma</span>
                                                <span class="text-[11px] font-semibold text-emerald-600">Today, 3:30
                                                    PM</span>
                                            </div>
                                            <p class="text-[11px] text-slate-500 mt-0.5">Demo on POS hardware
                                                integration & inventory sync</p>
                                        </div>
                                    </div>
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200 shrink-0">
                                        Product Demo
                                    </span>
                                </div>

                                <!-- Follow-up 3 (Tomorrow) -->
                                <div class="py-3.5 flex items-center justify-between gap-3">
                                    <div class="flex items-start gap-3">
                                        <div
                                            class="h-8 w-8 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center shrink-0 text-slate-600 mt-0.5">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <div class="text-xs font-bold text-slate-900 flex items-center gap-2">
                                                <span>Ananya Deshmukh</span>
                                                <span class="text-[11px] font-normal text-slate-500">Tomorrow, 11:00
                                                    AM</span>
                                            </div>
                                            <p class="text-[11px] text-slate-500 mt-0.5">Follow up on procurement
                                                proposal delivery</p>
                                        </div>
                                    </div>
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-slate-100 text-slate-700 border border-slate-200 shrink-0">
                                        New Lead
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Pending Notes -->
                        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs">
                            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                                <div class="flex items-center gap-2">
                                    <h2 class="text-base font-bold text-slate-900 tracking-tight">Pending Notes</h2>
                                    <span
                                        class="text-xs px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 font-semibold">4
                                        Tasks</span>
                                </div>
                                <a href="#"
                                    class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">View All</a>
                            </div>

                            <div class="divide-y divide-slate-100 mt-2">
                                <!-- Note 1 -->
                                <div class="py-3 flex items-start justify-between gap-3">
                                    <div class="flex items-start gap-2.5">
                                        <input type="checkbox"
                                            class="mt-0.5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer" />
                                        <div>
                                            <p class="text-xs font-bold text-slate-900">Reconcile HDFC bank account
                                                statement for Q3</p>
                                            <div class="flex items-center gap-2 mt-1 text-[11px] text-slate-400">
                                                <span>Due: Oct 29, 2026</span>
                                                <span>•</span>
                                                <span>Accounting</span>
                                            </div>
                                        </div>
                                    </div>
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-rose-50 text-rose-700 border border-rose-200 shrink-0">
                                        High Priority
                                    </span>
                                </div>

                                <!-- Note 2 -->
                                <div class="py-3 flex items-start justify-between gap-3">
                                    <div class="flex items-start gap-2.5">
                                        <input type="checkbox"
                                            class="mt-0.5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer" />
                                        <div>
                                            <p class="text-xs font-bold text-slate-900">Order barcode label rolls from
                                                supplier before Friday</p>
                                            <div class="flex items-center gap-2 mt-1 text-[11px] text-slate-400">
                                                <span>Due: Oct 30, 2026</span>
                                                <span>•</span>
                                                <span>Inventory</span>
                                            </div>
                                        </div>
                                    </div>
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200 shrink-0">
                                        Medium
                                    </span>
                                </div>

                                <!-- Note 3 -->
                                <div class="py-3 flex items-start justify-between gap-3">
                                    <div class="flex items-start gap-2.5">
                                        <input type="checkbox"
                                            class="mt-0.5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer" />
                                        <div>
                                            <p class="text-xs font-bold text-slate-900">Prepare monthly GST filing
                                                preliminary report</p>
                                            <div class="flex items-center gap-2 mt-1 text-[11px] text-slate-400">
                                                <span>Due: Nov 05, 2026</span>
                                                <span>•</span>
                                                <span>Taxation</span>
                                            </div>
                                        </div>
                                    </div>
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-slate-100 text-slate-600 border border-slate-200 shrink-0">
                                        Normal
                                    </span>
                                </div>
                            </div>
                        </div>

                    </div>
                @endif
            </div>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // ----------------------------------------------------
            // Date Filter Toolbar Interactivity
            // ----------------------------------------------------
            const startDateText = document.getElementById('startDateText');
            const endDateText = document.getElementById('endDateText');
            const nativeStartDate = document.getElementById('nativeStartDate');
            const nativeEndDate = document.getElementById('nativeEndDate');
            const presetButtons = document.querySelectorAll('.date-preset-btn');

            const formatDate = (date) => {
                const day = String(date.getDate()).padStart(2, '0');
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const year = date.getFullYear();
                return `${day}-${month}-${year}`;
            };

            const formatISO = (date) => {
                const day = String(date.getDate()).padStart(2, '0');
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const year = date.getFullYear();
                return `${year}-${month}-${day}`;
            };

            presetButtons.forEach(btn => {
                btn.addEventListener('click', () => {
                    presetButtons.forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');

                    const preset = btn.getAttribute('data-preset');
                    const now = new Date(2026, 9, 27); // Current context: Oct 27, 2026
                    let start = new Date(now);
                    let end = new Date(now);

                    if (preset === 'today') {
                        // same day
                    } else if (preset === 'yesterday') {
                        start.setDate(now.getDate() - 1);
                        end.setDate(now.getDate() - 1);
                    } else if (preset === 'last-7-days') {
                        start.setDate(now.getDate() - 6);
                    } else if (preset === 'this-month') {
                        start = new Date(now.getFullYear(), now.getMonth(), 1);
                    } else if (preset === 'this-year') {
                        start = new Date(now.getFullYear(), 0, 1);
                    }

                    if (startDateText && endDateText) {
                        startDateText.textContent = formatDate(start);
                        endDateText.textContent = formatDate(end);
                    }
                    if (nativeStartDate && nativeEndDate) {
                        nativeStartDate.value = formatISO(start);
                        nativeEndDate.value = formatISO(end);
                    }
                });
            });

            nativeStartDate?.addEventListener('change', (e) => {
                if (e.target.value) {
                    const parts = e.target.value.split('-');
                    if (parts.length === 3) startDateText.textContent =
                        `${parts[2]}-${parts[1]}-${parts[0]}`;
                }
            });

            nativeEndDate?.addEventListener('change', (e) => {
                if (e.target.value) {
                    const parts = e.target.value.split('-');
                    if (parts.length === 3) endDateText.textContent = `${parts[2]}-${parts[1]}-${parts[0]}`;
                }
            });

            // ----------------------------------------------------
            // Charts: Sales Overview Line Chart & Payment Donut
            // ----------------------------------------------------
            if (typeof Chart !== 'undefined') {
                // Sales Trends Data Sets
                const salesDataSets = {
                    total: {
                        labels: @json($dailySalesLabels ?? []),
                        datasets: [{
                            label: 'Total Sales (Rs)',
                            data: @json($dailySalesData ?? []),
                            borderColor: '#4f46e5',
                            backgroundColor: 'rgba(79, 70, 229, 0.08)',
                            fill: true,
                            tension: 0.38,
                            pointBackgroundColor: '#4f46e5',
                            pointHoverRadius: 6,
                            borderWidth: 2.5
                        }]
                    },
                    invoice: {
                        labels: ['Oct 01', 'Oct 05', 'Oct 10', 'Oct 15', 'Oct 20', 'Oct 25', 'Oct 27'],
                        datasets: [{
                            label: 'Invoice Sales (₹)',
                            data: [9000, 12000, 14500, 11000, 18000, 13500, 78000 / 5],
                            borderColor: '#2563eb',
                            backgroundColor: 'rgba(37, 99, 235, 0.08)',
                            fill: true,
                            tension: 0.38,
                            pointBackgroundColor: '#2563eb',
                            pointHoverRadius: 6,
                            borderWidth: 2.5
                        }]
                    },
                    pos: {
                        labels: ['Oct 01', 'Oct 05', 'Oct 10', 'Oct 15', 'Oct 20', 'Oct 25', 'Oct 27'],
                        datasets: [{
                            label: 'POS Sales (₹)',
                            data: [5200, 6500, 7600, 8800, 8400, 10500, 47000 / 5],
                            borderColor: '#0ea5e9',
                            backgroundColor: 'rgba(14, 165, 233, 0.08)',
                            fill: true,
                            tension: 0.38,
                            pointBackgroundColor: '#0ea5e9',
                            pointHoverRadius: 6,
                            borderWidth: 2.5
                        }]
                    }
                };

                const salesCtx = document.getElementById('salesOverviewChart');
                let salesChart = null;
                if (salesCtx) {
                    salesChart = new Chart(salesCtx, {
                        type: 'line',
                        data: salesDataSets.total,
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    display: false
                                },
                                tooltip: {
                                    backgroundColor: '#0f172a',
                                    titleFont: {
                                        size: 12,
                                        weight: '600'
                                    },
                                    bodyFont: {
                                        size: 12
                                    },
                                    padding: 10,
                                    cornerRadius: 8,
                                    callbacks: {
                                        label: (context) =>
                                            ` Sales: ₹${context.parsed.y.toLocaleString('en-IN')}`
                                    }
                                }
                            },
                            scales: {
                                x: {
                                    grid: {
                                        display: false
                                    },
                                    ticks: {
                                        color: '#94a3b8',
                                        font: {
                                            size: 11
                                        }
                                    }
                                },
                                y: {
                                    grid: {
                                        color: 'rgba(226, 232, 240, 0.6)',
                                        borderDash: [4, 4]
                                    },
                                    ticks: {
                                        color: '#94a3b8',
                                        font: {
                                            size: 11
                                        },
                                        callback: (value) => '₹' + (value >= 1000 ? (value / 1000) + 'k' :
                                            value)
                                    }
                                }
                            }
                        }
                    });

                    // Sales Tab Switching
                    const salesTabButtons = document.querySelectorAll('.sales-tab-btn');
                    salesTabButtons.forEach(btn => {
                        btn.addEventListener('click', () => {
                            salesTabButtons.forEach(b => {
                                b.classList.remove('active', 'bg-white', 'text-indigo-600',
                                    'font-semibold', 'shadow-2xs');
                                b.classList.add('hover:text-slate-900');
                            });
                            btn.classList.add('active', 'bg-white', 'text-indigo-600',
                                'font-semibold', 'shadow-2xs');
                            btn.classList.remove('hover:text-slate-900');

                            const type = btn.getAttribute('data-sales-type');
                            if (salesChart && salesDataSets[type]) {
                                salesChart.data = salesDataSets[type];
                                salesChart.update();
                            }
                        });
                    });
                }

                // Payment Collection Donut Chart
                const donutCtx = document.getElementById('paymentDonutChart');
                if (donutCtx) {
                    new Chart(donutCtx, {
                        type: 'doughnut',
                        data: {
                            labels: ['UPI', 'Cash', 'Bank Transfer', 'Card'],
                            datasets: [{
                                data: {!! json_encode([$upiAmt, $cashAmt, $bankAmt, $cardAmt]) !!},
                                backgroundColor: [
                                    '#4f46e5', // UPI - Indigo
                                    '#10b981', // Cash - Emerald
                                    '#f59e0b', // Bank Transfer - Amber
                                    '#0ea5e9' // Card - Sky
                                ],
                                borderWidth: 3,
                                borderColor: '#ffffff',
                                hoverOffset: 4
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: '72%',
                            plugins: {
                                legend: {
                                    display: false
                                },
                                tooltip: {
                                    backgroundColor: '#0f172a',
                                    titleFont: {
                                        size: 12,
                                        weight: '600'
                                    },
                                    bodyFont: {
                                        size: 12
                                    },
                                    padding: 10,
                                    cornerRadius: 8,
                                    callbacks: {
                                        label: (context) =>
                                            ` ${context.label}: ₹${context.raw.toLocaleString('en-IN')}`
                                    }
                                }
                            }
                        }
                    });
                }
            }

            // ----------------------------------------------------
            // Invoices Table: Search & Status Filter
            // ----------------------------------------------------
            const invoiceSearchInput = document.getElementById('invoiceSearchInput');
            const invoiceStatusFilter = document.getElementById('invoiceStatusFilter');
            const invoiceRows = document.querySelectorAll('.invoice-row');

            function filterInvoices() {
                const search = (invoiceSearchInput?.value || '').toLowerCase().trim();
                const selectedStatus = invoiceStatusFilter?.value || 'all';

                invoiceRows.forEach(row => {
                    const rowText = row.innerText.toLowerCase();
                    const rowStatus = row.getAttribute('data-status');

                    const matchesSearch = !search || rowText.includes(search);
                    const matchesStatus = selectedStatus === 'all' || rowStatus === selectedStatus;

                    if (matchesSearch && matchesStatus) {
                        row.classList.remove('hidden');
                    } else {
                        row.classList.add('hidden');
                    }
                });
            }

            invoiceSearchInput?.addEventListener('input', filterInvoices);
            invoiceStatusFilter?.addEventListener('change', filterInvoices);
        });
    </script>
</body>

</html>
