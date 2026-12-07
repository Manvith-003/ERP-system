<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard | ERP System</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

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
    @include('admin.sidebar')

    <!-- Main Wrapper with Empty Top Bar -->
    <div class="flex-1 flex flex-col min-h-screen overflow-hidden">
        <!-- Empty Top Bar (matching sidebar #071322) -->
        <header class="h-16 border-b border-slate-800/80 bg-[#071322] shrink-0">
        </header>

        <!-- Dashboard Content Canvas -->
        <main class="flex-1 overflow-y-auto bg-slate-50 p-6 sm:p-8">
            <div class="max-w-7xl mx-auto space-y-8">

                <!-- Header Row: Title & Subtitle -->
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        Dashboard
                    </h1>
                    <p class="text-sm text-slate-500 mt-1 font-normal">
                        Here's what's happening with your business today.
                    </p>
                </div>

                <!-- Date Filter Bar (Above Financial Summary Cards) -->
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 -mt-2">
                    <!-- Left: Date Range Box with Calendar Icon -->
                    <div class="relative inline-flex items-center bg-white border border-slate-300/80 rounded-md px-3 py-1.5 shadow-2xs hover:border-slate-400 transition-colors w-fit">
                        <span id="dateRangeDisplay" class="text-xs font-normal text-slate-700 tracking-tight select-none">
                            <span id="startDateText">01-01-2026</span>
                            <span class="text-slate-400 mx-2">→</span>
                            <span id="endDateText">27-10-2026</span>
                        </span>
                        <svg class="h-3.5 w-3.5 text-slate-400 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <!-- Hidden native date picker overlay for clicking/changing dates -->
                        <div class="absolute inset-0 opacity-0 cursor-pointer flex">
                            <input type="date" id="nativeStartDate" value="2026-01-01" class="w-1/2 h-full cursor-pointer" title="Start date">
                            <input type="date" id="nativeEndDate" value="2026-10-27" class="w-1/2 h-full cursor-pointer" title="End date">
                        </div>
                    </div>

                    <!-- Right: Quick Filter Preset Buttons -->
                    <div class="inline-flex items-center gap-1.5 flex-wrap" id="datePresetGroup">
                        <button type="button" data-preset="today" class="date-preset-btn px-3 py-1 rounded-md text-xs">
                            Today
                        </button>
                        <button type="button" data-preset="yesterday" class="date-preset-btn px-3 py-1 rounded-md text-xs">
                            Yesterday
                        </button>
                        <button type="button" data-preset="last-7-days" class="date-preset-btn px-3 py-1 rounded-md text-xs">
                            Last 7 Days
                        </button>
                        <button type="button" data-preset="this-month" class="date-preset-btn px-3 py-1 rounded-md text-xs">
                            This Month
                        </button>
                        <button type="button" data-preset="this-year" class="date-preset-btn active px-3 py-1 rounded-md text-xs">
                            This Year
                        </button>
                    </div>
                </div>

                <!-- Financial Summary Cards (Compact responsive grid: 2 on mobile, 3 on tablet, 4 on desktop, 6 on large screens) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-4">

                    <!-- 1. Total Sales (Indigo / Purple light tint) -->
                    <div class="bg-[#f5f5ff] rounded-2xl p-4 border border-[#d6d6f5] shadow-xs hover:shadow-md transition-all duration-200 flex flex-col justify-between">
                        <div class="flex items-start justify-between">
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">TOTAL SALES</span>
                            <div class="h-9 w-9 rounded-xl bg-white border border-[#d6d6f5] flex items-center justify-center text-[#5550dc] shadow-2xs">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                                </svg>
                            </div>
                        </div>
                        <div class="mt-4">
                            <div class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">₹1,25,000</div>
                            <div class="mt-2.5 flex items-center gap-1.5 text-xs font-semibold text-emerald-600">
                                <span class="inline-flex items-center">
                                    <svg class="h-3 w-3 mr-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                                    12.4%
                                </span>
                                <span class="text-slate-400 font-normal">vs last month</span>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Amount Collected (Emerald / Mint light tint) -->
                    <div class="bg-[#f0fdf7] rounded-2xl p-4 border border-[#c1f0d9] shadow-xs hover:shadow-md transition-all duration-200 flex flex-col justify-between">
                        <div class="flex items-start justify-between">
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider leading-tight">AMOUNT<br>COLLECTED</span>
                            <div class="h-9 w-9 rounded-xl bg-white border border-[#c1f0d9] flex items-center justify-center text-[#059669] shadow-2xs">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="mt-4">
                            <div class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">₹98,000</div>
                            <div class="mt-2.5 flex items-center gap-1.5 text-xs text-slate-500">
                                <span class="font-bold text-slate-800">78.4%</span>
                                <span class="text-slate-400 font-normal">recovery</span>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Outstanding Invoices (Amber / Warm gold light tint) -->
                    <div class="bg-[#fffdf2] rounded-2xl p-4 border border-[#fdebb8] shadow-xs hover:shadow-md transition-all duration-200 flex flex-col justify-between">
                        <div class="flex items-start justify-between">
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">OUTSTANDING</span>
                            <div class="h-9 w-9 rounded-xl bg-white border border-[#fdebb8] flex items-center justify-center text-[#d97706] shadow-2xs">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="mt-4">
                            <div class="text-xl sm:text-2xl font-extrabold text-[#d97706] tracking-tight">₹27,000</div>
                            <div class="mt-2.5 flex items-center gap-1.5 text-xs font-semibold text-[#b45309]">
                                <span>14 invoices</span>
                                <span class="text-slate-400 font-normal">pending</span>
                            </div>
                        </div>
                    </div>

                    <!-- 4. Total Expenses (Rose / Red light tint) -->
                    <div class="bg-[#fff5f5] rounded-2xl p-4 border border-[#fecdd3] shadow-xs hover:shadow-md transition-all duration-200 flex flex-col justify-between">
                        <div class="flex items-start justify-between">
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">TOTAL EXPENSES</span>
                            <div class="h-9 w-9 rounded-xl bg-white border border-[#fecdd3] flex items-center justify-center text-[#e11d48] shadow-2xs">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="mt-4">
                            <div class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">₹18,500</div>
                            <div class="mt-2.5 flex items-center gap-1.5 text-xs font-semibold text-[#e11d48]">
                                <span class="inline-flex items-center">
                                    <svg class="h-3 w-3 mr-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                                    -3.1%
                                </span>
                                <span class="text-slate-400 font-normal">controlled</span>
                            </div>
                        </div>
                    </div>

                    <!-- 5. Cash Balance (Sky / Blue light tint) -->
                    <div class="bg-[#f0f9ff] rounded-2xl p-4 border border-[#bae6fd] shadow-xs hover:shadow-md transition-all duration-200 flex flex-col justify-between">
                        <div class="flex items-start justify-between">
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">CASH BALANCE</span>
                            <div class="h-9 w-9 rounded-xl bg-white border border-[#bae6fd] flex items-center justify-center text-[#0284c7] shadow-2xs">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="mt-4">
                            <div class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">₹45,000</div>
                            <div class="mt-2.5 flex items-center gap-1.5 text-xs text-slate-500 font-medium">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                <span class="text-slate-600 font-medium truncate">2 accounts</span>
                            </div>
                        </div>
                    </div>

                    <!-- 6. Low Stock Items (Orange light tint) -->
                    <div class="bg-[#fff8f0] rounded-2xl p-4 border border-[#fed7aa] shadow-xs hover:shadow-md transition-all duration-200 flex flex-col justify-between">
                        <div class="flex items-start justify-between">
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">LOW STOCK</span>
                            <div class="h-9 w-9 rounded-xl bg-white border border-[#fed7aa] flex items-center justify-center text-[#ea580c] shadow-2xs">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="mt-4">
                            <div class="text-xl sm:text-2xl font-extrabold text-[#ea580c] tracking-tight">8 products</div>
                            <div class="mt-2.5 flex items-center gap-1.5 text-xs">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-[#ffedd5] text-[#c2410c] text-[10px] font-bold tracking-tight">
                                    Action needed
                                </span>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- 2 & 3. Sales Analytics & Payment Collection Layout -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                    <!-- Left: Sales Overview (2 Cols) -->
                    <div class="lg:col-span-2 bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs flex flex-col justify-between">
                        <div>
                            <!-- Header & Filter Controls -->
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-5 border-b border-slate-100">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h2 class="text-base font-bold text-slate-900 tracking-tight">Sales Overview</h2>
                                        <span class="text-xs px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700 font-semibold">Real-time</span>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-0.5">Sales trends and revenue stream performance</p>
                                </div>

                                <div class="flex flex-wrap items-center gap-2">
                                    <!-- Sales Type Selector -->
                                    <div class="inline-flex rounded-xl bg-slate-100 p-1 text-xs font-medium text-slate-600" id="salesTypeSelector">
                                        <button type="button" data-sales-type="total" class="sales-tab-btn active px-2.5 py-1 rounded-lg bg-white text-indigo-600 font-semibold shadow-2xs cursor-pointer transition-all">Total</button>
                                        <button type="button" data-sales-type="invoice" class="sales-tab-btn px-2.5 py-1 rounded-lg hover:text-slate-900 cursor-pointer transition-all">Invoices</button>
                                        <button type="button" data-sales-type="pos" class="sales-tab-btn px-2.5 py-1 rounded-lg hover:text-slate-900 cursor-pointer transition-all">POS</button>
                                    </div>

                                    <!-- Period Selector -->
                                    <select id="salesPeriodSelect" class="text-xs font-medium text-slate-700 bg-slate-50 border border-slate-200 rounded-xl px-2.5 py-1.5 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 cursor-pointer">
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
                                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Sales for Period</span>
                                    <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-0.5" id="salesSummaryAmount">₹1,25,000</div>
                                </div>
                                <div class="flex items-center gap-3 text-xs text-slate-500">
                                    <div class="flex items-center gap-1.5">
                                        <span class="h-2.5 w-2.5 rounded-full bg-indigo-600"></span>
                                        <span>Invoice Sales (<strong class="text-slate-800">₹78,000</strong>)</span>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <span class="h-2.5 w-2.5 rounded-full bg-sky-400"></span>
                                        <span>POS Sales (<strong class="text-slate-800">₹47,000</strong>)</span>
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
                    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs flex flex-col justify-between">
                        <div>
                            <!-- Header -->
                            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                                <div>
                                    <h2 class="text-base font-bold text-slate-900 tracking-tight">Payment Collection</h2>
                                    <p class="text-xs text-slate-500 mt-0.5">Distribution across payment modes</p>
                                </div>
                                <span class="text-xs font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-100">Total ₹98,000</span>
                            </div>

                            <!-- Donut Chart Container -->
                            <div class="h-48 sm:h-52 w-full relative my-4 flex items-center justify-center">
                                <canvas id="paymentDonutChart"></canvas>
                                <!-- Center Total Text Overlay -->
                                <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                                    <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Collected</span>
                                    <span class="text-lg font-extrabold text-slate-900 tracking-tight">₹98,000</span>
                                </div>
                            </div>

                            <!-- Payment Breakdown Compact Legend -->
                            <div class="space-y-2.5 pt-2 border-t border-slate-100">
                                <!-- UPI -->
                                <div class="flex items-center justify-between text-xs">
                                    <div class="flex items-center gap-2">
                                        <span class="h-2.5 w-2.5 rounded-full bg-indigo-600"></span>
                                        <span class="font-medium text-slate-700">UPI</span>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="font-bold text-slate-900">₹40,000</span>
                                        <span class="text-slate-400 w-11 text-right font-medium">40.8%</span>
                                    </div>
                                </div>

                                <!-- Cash -->
                                <div class="flex items-center justify-between text-xs">
                                    <div class="flex items-center gap-2">
                                        <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                                        <span class="font-medium text-slate-700">Cash</span>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="font-bold text-slate-900">₹25,000</span>
                                        <span class="text-slate-400 w-11 text-right font-medium">25.5%</span>
                                    </div>
                                </div>

                                <!-- Bank Transfer -->
                                <div class="flex items-center justify-between text-xs">
                                    <div class="flex items-center gap-2">
                                        <span class="h-2.5 w-2.5 rounded-full bg-amber-500"></span>
                                        <span class="font-medium text-slate-700">Bank Transfer</span>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="font-bold text-slate-900">₹18,000</span>
                                        <span class="text-slate-400 w-11 text-right font-medium">18.4%</span>
                                    </div>
                                </div>

                                <!-- Card -->
                                <div class="flex items-center justify-between text-xs">
                                    <div class="flex items-center gap-2">
                                        <span class="h-2.5 w-2.5 rounded-full bg-sky-500"></span>
                                        <span class="font-medium text-slate-700">Card</span>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="font-bold text-slate-900">₹15,000</span>
                                        <span class="text-slate-400 w-11 text-right font-medium">15.3%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- 4. Outstanding Invoices Full-Width Table Card -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                    <!-- Table Header & Controls -->
                    <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div>
                            <div class="flex items-center gap-2.5">
                                <h2 class="text-base font-bold text-slate-900 tracking-tight">Outstanding Invoices</h2>
                                <span class="text-xs px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200/60 font-semibold">Total ₹27,000</span>
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5">Manage and track pending customer payments</p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2.5">
                            <!-- Search Field -->
                            <div class="relative">
                                <svg class="h-4 w-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                <input 
                                    type="text" 
                                    id="invoiceSearchInput" 
                                    placeholder="Search customer or invoice..." 
                                    class="text-xs pl-9 pr-3 py-1.5 rounded-xl border border-slate-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 w-52 sm:w-60"
                                />
                            </div>

                            <!-- Status Filter -->
                            <select id="invoiceStatusFilter" class="text-xs font-medium text-slate-700 bg-white border border-slate-200 rounded-xl px-2.5 py-1.5 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 cursor-pointer">
                                <option value="all">All Statuses</option>
                                <option value="Unpaid">Unpaid</option>
                                <option value="Partially Paid">Partially Paid</option>
                                <option value="Overdue">Overdue</option>
                            </select>

                            <!-- View All Button -->
                            <button type="button" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-indigo-600 bg-indigo-50/70 hover:bg-indigo-100/70 rounded-xl transition-colors cursor-pointer">
                                <span>View All</span>
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Responsive Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="bg-slate-50/75 border-b border-slate-100 text-slate-500 uppercase tracking-wider font-semibold text-[11px]">
                                    <th class="py-3 px-5">Invoice #</th>
                                    <th class="py-3 px-5">Customer</th>
                                    <th class="py-3 px-5">Invoice Date</th>
                                    <th class="py-3 px-5">Due Date</th>
                                    <th class="py-3 px-5 text-right">Invoice Amount</th>
                                    <th class="py-3 px-5 text-right">Paid Amount</th>
                                    <th class="py-3 px-5 text-right">Balance Due</th>
                                    <th class="py-3 px-5 text-center">Status</th>
                                    <th class="py-3 px-5 text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100" id="invoicesTableBody">
                                <!-- Row 1 (Overdue) -->
                                <tr class="invoice-row hover:bg-slate-50/80 transition-colors bg-rose-50/20" data-status="Overdue">
                                    <td class="py-3.5 px-5 font-semibold text-slate-900">
                                        <a href="#" class="hover:text-indigo-600">INV-2026-089</a>
                                    </td>
                                    <td class="py-3.5 px-5">
                                        <div class="font-medium text-slate-900">Apex Enterprises Ltd</div>
                                        <div class="text-[11px] text-slate-400">GST: 27AABCA1234F1Z0</div>
                                    </td>
                                    <td class="py-3.5 px-5 text-slate-600">Oct 05, 2026</td>
                                    <td class="py-3.5 px-5">
                                        <span class="text-rose-700 font-semibold flex items-center gap-1">
                                            Oct 20, 2026
                                            <span class="inline-block h-1.5 w-1.5 rounded-full bg-rose-500"></span>
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-5 text-right text-slate-700 font-medium">₹12,000</td>
                                    <td class="py-3.5 px-5 text-right text-slate-500">₹0</td>
                                    <td class="py-3.5 px-5 text-right font-bold text-rose-700">₹12,000</td>
                                    <td class="py-3.5 px-5 text-center">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                            Overdue (7d)
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-5 text-center">
                                        <button type="button" class="text-indigo-600 hover:text-indigo-800 font-medium text-xs cursor-pointer">Remind</button>
                                    </td>
                                </tr>

                                <!-- Row 2 (Partially Paid) -->
                                <tr class="invoice-row hover:bg-slate-50/80 transition-colors" data-status="Partially Paid">
                                    <td class="py-3.5 px-5 font-semibold text-slate-900">
                                        <a href="#" class="hover:text-indigo-600">INV-2026-092</a>
                                    </td>
                                    <td class="py-3.5 px-5">
                                        <div class="font-medium text-slate-900">Kavya Infotech Pvt Ltd</div>
                                        <div class="text-[11px] text-slate-400">GST: 29BBBCD9876C1Z2</div>
                                    </td>
                                    <td class="py-3.5 px-5 text-slate-600">Oct 12, 2026</td>
                                    <td class="py-3.5 px-5 text-slate-600">Oct 30, 2026</td>
                                    <td class="py-3.5 px-5 text-right text-slate-700 font-medium">₹15,000</td>
                                    <td class="py-3.5 px-5 text-right text-emerald-600 font-medium">₹7,500</td>
                                    <td class="py-3.5 px-5 text-right font-bold text-slate-900">₹7,500</td>
                                    <td class="py-3.5 px-5 text-center">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                            Partially Paid
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-5 text-center">
                                        <button type="button" class="text-indigo-600 hover:text-indigo-800 font-medium text-xs cursor-pointer">Collect</button>
                                    </td>
                                </tr>

                                <!-- Row 3 (Unpaid) -->
                                <tr class="invoice-row hover:bg-slate-50/80 transition-colors" data-status="Unpaid">
                                    <td class="py-3.5 px-5 font-semibold text-slate-900">
                                        <a href="#" class="hover:text-indigo-600">INV-2026-095</a>
                                    </td>
                                    <td class="py-3.5 px-5">
                                        <div class="font-medium text-slate-900">Sunrise Agro Solutions</div>
                                        <div class="text-[11px] text-slate-400">GST: 33CCDDE5544B1Z5</div>
                                    </td>
                                    <td class="py-3.5 px-5 text-slate-600">Oct 18, 2026</td>
                                    <td class="py-3.5 px-5 text-slate-600">Nov 02, 2026</td>
                                    <td class="py-3.5 px-5 text-right text-slate-700 font-medium">₹5,000</td>
                                    <td class="py-3.5 px-5 text-right text-slate-500">₹0</td>
                                    <td class="py-3.5 px-5 text-right font-bold text-slate-900">₹5,000</td>
                                    <td class="py-3.5 px-5 text-center">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                            Unpaid
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-5 text-center">
                                        <button type="button" class="text-indigo-600 hover:text-indigo-800 font-medium text-xs cursor-pointer">Collect</button>
                                    </td>
                                </tr>

                                <!-- Row 4 (Unpaid) -->
                                <tr class="invoice-row hover:bg-slate-50/80 transition-colors" data-status="Unpaid">
                                    <td class="py-3.5 px-5 font-semibold text-slate-900">
                                        <a href="#" class="hover:text-indigo-600">INV-2026-098</a>
                                    </td>
                                    <td class="py-3.5 px-5">
                                        <div class="font-medium text-slate-900">Zenith Retailers & Co</div>
                                        <div class="text-[11px] text-slate-400">GST: 27XYZAB9988D1Z9</div>
                                    </td>
                                    <td class="py-3.5 px-5 text-slate-600">Oct 24, 2026</td>
                                    <td class="py-3.5 px-5 text-slate-600">Nov 08, 2026</td>
                                    <td class="py-3.5 px-5 text-right text-slate-700 font-medium">₹2,500</td>
                                    <td class="py-3.5 px-5 text-right text-slate-500">₹0</td>
                                    <td class="py-3.5 px-5 text-right font-bold text-slate-900">₹2,500</td>
                                    <td class="py-3.5 px-5 text-center">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                            Unpaid
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-5 text-center">
                                        <button type="button" class="text-indigo-600 hover:text-indigo-800 font-medium text-xs cursor-pointer">Collect</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- 5. Inventory (Low Stock Alerts) and Recent Transactions Layout -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                    <!-- Left: Low Stock Alerts -->
                    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs flex flex-col justify-between">
                        <div>
                            <!-- Header -->
                            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h2 class="text-base font-bold text-slate-900 tracking-tight">Low Stock Alerts</h2>
                                        <span class="text-xs px-2 py-0.5 rounded-full bg-orange-50 text-orange-700 border border-orange-200 font-semibold">8 Items</span>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-0.5">Inventory items below replenishment threshold</p>
                                </div>
                                <button type="button" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:text-indigo-600 bg-slate-50 hover:bg-indigo-50/60 rounded-xl transition-colors border border-slate-200 cursor-pointer">
                                    <span>View Inventory</span>
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </button>
                            </div>

                            <!-- Inventory List Table -->
                            <div class="overflow-x-auto mt-3">
                                <table class="w-full text-left border-collapse text-xs">
                                    <thead>
                                        <tr class="text-slate-400 uppercase tracking-wider font-medium text-[10px] border-b border-slate-100">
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
                                                <div class="font-semibold text-slate-900">Thermal Receipt Paper 80mm</div>
                                                <div class="text-[11px] text-slate-400">Rolls Pack of 20</div>
                                            </td>
                                            <td class="py-3 text-slate-500 font-mono text-[11px]">POS-PAP-80</td>
                                            <td class="py-3 text-center font-bold text-rose-600">0</td>
                                            <td class="py-3 text-center text-slate-500">25</td>
                                            <td class="py-3 text-right">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                                    Out of Stock
                                                </span>
                                            </td>
                                        </tr>

                                        <!-- Product 2 (Critically low) -->
                                        <tr class="hover:bg-slate-50/60">
                                            <td class="py-3">
                                                <div class="font-semibold text-slate-900">Wireless Barcode Scanner</div>
                                                <div class="text-[11px] text-slate-400">USB 2.4GHz Handheld</div>
                                            </td>
                                            <td class="py-3 text-slate-500 font-mono text-[11px]">SCN-WL-24</td>
                                            <td class="py-3 text-center font-bold text-orange-600">2</td>
                                            <td class="py-3 text-center text-slate-500">10</td>
                                            <td class="py-3 text-right">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-orange-50 text-orange-700 border border-orange-200">
                                                    Critical (2 left)
                                                </span>
                                            </td>
                                        </tr>

                                        <!-- Product 3 (Low stock) -->
                                        <tr class="hover:bg-slate-50/60">
                                            <td class="py-3">
                                                <div class="font-semibold text-slate-900">Cash Drawer Heavy Duty</div>
                                                <div class="text-[11px] text-slate-400">RJ11 4-Bill 8-Coin</div>
                                            </td>
                                            <td class="py-3 text-slate-500 font-mono text-[11px]">CDR-RJ-48</td>
                                            <td class="py-3 text-center font-bold text-amber-600">4</td>
                                            <td class="py-3 text-center text-slate-500">12</td>
                                            <td class="py-3 text-right">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                                    Low Stock
                                                </span>
                                            </td>
                                        </tr>

                                        <!-- Product 4 (Low stock) -->
                                        <tr class="hover:bg-slate-50/60">
                                            <td class="py-3">
                                                <div class="font-semibold text-slate-900">Direct Thermal Labels 4x6</div>
                                                <div class="text-[11px] text-slate-400">500 Labels / Roll</div>
                                            </td>
                                            <td class="py-3 text-slate-500 font-mono text-[11px]">LBL-4X6-500</td>
                                            <td class="py-3 text-center font-bold text-amber-600">7</td>
                                            <td class="py-3 text-center text-slate-500">20</td>
                                            <td class="py-3 text-right">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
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
                    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs flex flex-col justify-between">
                        <div>
                            <!-- Header -->
                            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                                <div>
                                    <h2 class="text-base font-bold text-slate-900 tracking-tight">Recent Transactions</h2>
                                    <p class="text-xs text-slate-500 mt-0.5">Latest sales, collections & business expenses</p>
                                </div>
                                <button type="button" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:text-indigo-600 bg-slate-50 hover:bg-indigo-50/60 rounded-xl transition-colors border border-slate-200 cursor-pointer">
                                    <span>View All</span>
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </button>
                            </div>

                            <!-- Transactions Table -->
                            <div class="overflow-x-auto mt-3">
                                <table class="w-full text-left border-collapse text-xs">
                                    <thead>
                                        <tr class="text-slate-400 uppercase tracking-wider font-medium text-[10px] border-b border-slate-100">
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
                                            <td class="py-3 font-mono font-medium text-slate-900 text-[11px]">TXN-9021</td>
                                            <td class="py-3">
                                                <div class="font-medium text-slate-800">Payment for INV-2026-092</div>
                                                <div class="text-[11px] text-slate-400">Kavya Infotech</div>
                                            </td>
                                            <td class="py-3">
                                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-emerald-50 text-emerald-700">Invoice Pay</span>
                                            </td>
                                            <td class="py-3 text-slate-600">UPI / QR</td>
                                            <td class="py-3 text-right font-bold text-emerald-600">+₹7,500</td>
                                        </tr>

                                        <!-- Tx 2: POS Sale (Incoming) -->
                                        <tr class="hover:bg-slate-50/60">
                                            <td class="py-3 font-mono font-medium text-slate-900 text-[11px]">POS-4890</td>
                                            <td class="py-3">
                                                <div class="font-medium text-slate-800">Walk-in Customer Order</div>
                                                <div class="text-[11px] text-slate-400">Terminal #1 • Cashier 02</div>
                                            </td>
                                            <td class="py-3">
                                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-indigo-50 text-indigo-700">POS Sale</span>
                                            </td>
                                            <td class="py-3 text-slate-600">Cash</td>
                                            <td class="py-3 text-right font-bold text-emerald-600">+₹1,850</td>
                                        </tr>

                                        <!-- Tx 3: Expense (Outgoing) -->
                                        <tr class="hover:bg-slate-50/60">
                                            <td class="py-3 font-mono font-medium text-slate-900 text-[11px]">EXP-1104</td>
                                            <td class="py-3">
                                                <div class="font-medium text-slate-800">High-speed Internet & Utility</div>
                                                <div class="text-[11px] text-slate-400">Airtel Broadband</div>
                                            </td>
                                            <td class="py-3">
                                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-rose-50 text-rose-700">Expense</span>
                                            </td>
                                            <td class="py-3 text-slate-600">Bank Transfer</td>
                                            <td class="py-3 text-right font-bold text-rose-600">-₹2,499</td>
                                        </tr>

                                        <!-- Tx 4: POS Sale (Incoming) -->
                                        <tr class="hover:bg-slate-50/60">
                                            <td class="py-3 font-mono font-medium text-slate-900 text-[11px]">POS-4891</td>
                                            <td class="py-3">
                                                <div class="font-medium text-slate-800">Retail Accessories Bundle</div>
                                                <div class="text-[11px] text-slate-400">Terminal #2 • Cashier 01</div>
                                            </td>
                                            <td class="py-3">
                                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-indigo-50 text-indigo-700">POS Sale</span>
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
                                <h2 class="text-base font-bold text-slate-900 tracking-tight">Upcoming Follow-ups</h2>
                                <span class="text-xs px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700 font-semibold">3 Active</span>
                            </div>
                            <a href="#" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">View All</a>
                        </div>

                        <div class="divide-y divide-slate-100 mt-2">
                            <!-- Follow-up 1 (Overdue) -->
                            <div class="py-3.5 flex items-center justify-between gap-3">
                                <div class="flex items-start gap-3">
                                    <div class="h-8 w-8 rounded-lg bg-rose-50 border border-rose-100 flex items-center justify-center shrink-0 text-rose-600 mt-0.5">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </div>
                                    <div>
                                        <div class="text-xs font-bold text-slate-900 flex items-center gap-2">
                                            <span>Vikram Malhotra</span>
                                            <span class="inline-flex items-center px-1.5 py-0.2 rounded text-[10px] font-semibold bg-rose-100/70 text-rose-700">Overdue (Oct 25)</span>
                                        </div>
                                        <p class="text-[11px] text-slate-500 mt-0.5">Quote revision discussion for ERP annual license</p>
                                    </div>
                                </div>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200 shrink-0">
                                    Negotiation
                                </span>
                            </div>

                            <!-- Follow-up 2 (Today) -->
                            <div class="py-3.5 flex items-center justify-between gap-3">
                                <div class="flex items-start gap-3">
                                    <div class="h-8 w-8 rounded-lg bg-indigo-50 border border-indigo-100 flex items-center justify-center shrink-0 text-indigo-600 mt-0.5">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </div>
                                    <div>
                                        <div class="text-xs font-bold text-slate-900 flex items-center gap-2">
                                            <span>Ritu Sharma</span>
                                            <span class="text-[11px] font-semibold text-emerald-600">Today, 3:30 PM</span>
                                        </div>
                                        <p class="text-[11px] text-slate-500 mt-0.5">Demo on POS hardware integration & inventory sync</p>
                                    </div>
                                </div>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200 shrink-0">
                                    Product Demo
                                </span>
                            </div>

                            <!-- Follow-up 3 (Tomorrow) -->
                            <div class="py-3.5 flex items-center justify-between gap-3">
                                <div class="flex items-start gap-3">
                                    <div class="h-8 w-8 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center shrink-0 text-slate-600 mt-0.5">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </div>
                                    <div>
                                        <div class="text-xs font-bold text-slate-900 flex items-center gap-2">
                                            <span>Ananya Deshmukh</span>
                                            <span class="text-[11px] font-normal text-slate-500">Tomorrow, 11:00 AM</span>
                                        </div>
                                        <p class="text-[11px] text-slate-500 mt-0.5">Follow up on procurement proposal delivery</p>
                                    </div>
                                </div>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-slate-100 text-slate-700 border border-slate-200 shrink-0">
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
                                <span class="text-xs px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 font-semibold">4 Tasks</span>
                            </div>
                            <a href="#" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">View All</a>
                        </div>

                        <div class="divide-y divide-slate-100 mt-2">
                            <!-- Note 1 -->
                            <div class="py-3 flex items-start justify-between gap-3">
                                <div class="flex items-start gap-2.5">
                                    <input type="checkbox" class="mt-0.5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer"/>
                                    <div>
                                        <p class="text-xs font-bold text-slate-900">Reconcile HDFC bank account statement for Q3</p>
                                        <div class="flex items-center gap-2 mt-1 text-[11px] text-slate-400">
                                            <span>Due: Oct 29, 2026</span>
                                            <span>•</span>
                                            <span>Accounting</span>
                                        </div>
                                    </div>
                                </div>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-rose-50 text-rose-700 border border-rose-200 shrink-0">
                                    High Priority
                                </span>
                            </div>

                            <!-- Note 2 -->
                            <div class="py-3 flex items-start justify-between gap-3">
                                <div class="flex items-start gap-2.5">
                                    <input type="checkbox" class="mt-0.5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer"/>
                                    <div>
                                        <p class="text-xs font-bold text-slate-900">Order barcode label rolls from supplier before Friday</p>
                                        <div class="flex items-center gap-2 mt-1 text-[11px] text-slate-400">
                                            <span>Due: Oct 30, 2026</span>
                                            <span>•</span>
                                            <span>Inventory</span>
                                        </div>
                                    </div>
                                </div>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200 shrink-0">
                                    Medium
                                </span>
                            </div>

                            <!-- Note 3 -->
                            <div class="py-3 flex items-start justify-between gap-3">
                                <div class="flex items-start gap-2.5">
                                    <input type="checkbox" class="mt-0.5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer"/>
                                    <div>
                                        <p class="text-xs font-bold text-slate-900">Prepare monthly GST filing preliminary report</p>
                                        <div class="flex items-center gap-2 mt-1 text-[11px] text-slate-400">
                                            <span>Due: Nov 05, 2026</span>
                                            <span>•</span>
                                            <span>Taxation</span>
                                        </div>
                                    </div>
                                </div>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-slate-100 text-slate-600 border border-slate-200 shrink-0">
                                    Normal
                                </span>
                            </div>
                        </div>
                    </div>

                </div>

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
                    if (parts.length === 3) startDateText.textContent = `${parts[2]}-${parts[1]}-${parts[0]}`;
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
                        labels: ['Oct 01', 'Oct 05', 'Oct 10', 'Oct 15', 'Oct 20', 'Oct 25', 'Oct 27'],
                        datasets: [
                            {
                                label: 'Total Sales (₹)',
                                data: [14200, 18500, 22100, 19800, 26400, 24000, 125000 / 5],
                                borderColor: '#4f46e5',
                                backgroundColor: 'rgba(79, 70, 229, 0.08)',
                                fill: true,
                                tension: 0.38,
                                pointBackgroundColor: '#4f46e5',
                                pointHoverRadius: 6,
                                borderWidth: 2.5
                            }
                        ]
                    },
                    invoice: {
                        labels: ['Oct 01', 'Oct 05', 'Oct 10', 'Oct 15', 'Oct 20', 'Oct 25', 'Oct 27'],
                        datasets: [
                            {
                                label: 'Invoice Sales (₹)',
                                data: [9000, 12000, 14500, 11000, 18000, 13500, 78000 / 5],
                                borderColor: '#2563eb',
                                backgroundColor: 'rgba(37, 99, 235, 0.08)',
                                fill: true,
                                tension: 0.38,
                                pointBackgroundColor: '#2563eb',
                                pointHoverRadius: 6,
                                borderWidth: 2.5
                            }
                        ]
                    },
                    pos: {
                        labels: ['Oct 01', 'Oct 05', 'Oct 10', 'Oct 15', 'Oct 20', 'Oct 25', 'Oct 27'],
                        datasets: [
                            {
                                label: 'POS Sales (₹)',
                                data: [5200, 6500, 7600, 8800, 8400, 10500, 47000 / 5],
                                borderColor: '#0ea5e9',
                                backgroundColor: 'rgba(14, 165, 233, 0.08)',
                                fill: true,
                                tension: 0.38,
                                pointBackgroundColor: '#0ea5e9',
                                pointHoverRadius: 6,
                                borderWidth: 2.5
                            }
                        ]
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
                                    titleFont: { size: 12, weight: '600' },
                                    bodyFont: { size: 12 },
                                    padding: 10,
                                    cornerRadius: 8,
                                    callbacks: {
                                        label: (context) => ` Sales: ₹${context.parsed.y.toLocaleString('en-IN')}`
                                    }
                                }
                            },
                            scales: {
                                x: {
                                    grid: { display: false },
                                    ticks: {
                                        color: '#94a3b8',
                                        font: { size: 11 }
                                    }
                                },
                                y: {
                                    grid: {
                                        color: 'rgba(226, 232, 240, 0.6)',
                                        borderDash: [4, 4]
                                    },
                                    ticks: {
                                        color: '#94a3b8',
                                        font: { size: 11 },
                                        callback: (value) => '₹' + (value >= 1000 ? (value / 1000) + 'k' : value)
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
                                b.classList.remove('active', 'bg-white', 'text-indigo-600', 'font-semibold', 'shadow-2xs');
                                b.classList.add('hover:text-slate-900');
                            });
                            btn.classList.add('active', 'bg-white', 'text-indigo-600', 'font-semibold', 'shadow-2xs');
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
                                data: [40000, 25000, 18000, 15000],
                                backgroundColor: [
                                    '#4f46e5', // UPI - Indigo
                                    '#10b981', // Cash - Emerald
                                    '#f59e0b', // Bank Transfer - Amber
                                    '#0ea5e9'  // Card - Sky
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
                                legend: { display: false },
                                tooltip: {
                                    backgroundColor: '#0f172a',
                                    titleFont: { size: 12, weight: '600' },
                                    bodyFont: { size: 12 },
                                    padding: 10,
                                    cornerRadius: 8,
                                    callbacks: {
                                        label: (context) => ` ${context.label}: ₹${context.raw.toLocaleString('en-IN')}`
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
