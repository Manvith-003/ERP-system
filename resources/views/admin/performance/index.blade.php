<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Performance | POS System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        .sidebar-item {
            color: #94a3b8;
            background-color: transparent;
            transition: all 0.15s ease-in-out;
            cursor: pointer;
        }

        .sidebar-item:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.06);
        }

        .sidebar-item.active {
            color: #ffffff;
            background: linear-gradient(90deg, #2563eb 0%, #1d4ed8 100%);
            box-shadow: 0 2px 6px rgba(37, 99, 235, 0.3);
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-900">
    <div class="h-screen overflow-hidden flex">
        @include('admin.sidebar')

        <main class="flex-1 min-w-0 flex flex-col overflow-y-auto">
            <div class="p-6 max-w-7xl w-full mx-auto space-y-5">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <a href="{{ route('admin.dashboard') }}"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold">
                            ← BACK
                        </a>
                        <div>
                            <h1 class="text-xl font-extrabold text-slate-900">Sales &amp; Staff Performance</h1>
                            <p class="text-xs text-slate-500">Analyze performance by store, sales person, and time
                                period.</p>
                        </div>
                    </div>

                    <form method="GET" action="{{ route('admin.performance') }}"
                        class="flex flex-wrap items-center gap-2">
                        <input type="hidden" name="range" value="{{ $range }}">
                        <input type="hidden" id="perfActiveTabInput" name="tab"
                            value="{{ request('tab', $salesPersonId ? 'staff' : 'store') }}">
                        <select id="perfStoreFilter" name="store_id"
                            onchange="document.getElementById('perfStaffFilter').value=''; this.form.submit()"
                            class="h-9 px-3 text-xs rounded-lg border border-slate-300 bg-white text-slate-700 focus:outline-none focus:border-blue-500">
                            <option value="">All Stores</option>
                            @foreach ($stores as $st)
                                <option value="{{ $st->id }}"
                                    {{ (string) $storeId === (string) $st->id ? 'selected' : '' }}>{{ $st->name }}
                                </option>
                            @endforeach
                        </select>
                        <select id="perfStaffFilter" name="sales_person_id"
                            onchange="document.getElementById('perfStoreFilter').value=''; this.form.submit()"
                            class="hidden h-9 px-3 text-xs rounded-lg border border-slate-300 bg-white text-slate-700 focus:outline-none focus:border-blue-500">
                            <option value="">All Sales Persons</option>
                            @foreach ($salesPersonsList as $sp)
                                <option value="{{ $sp->id }}"
                                    {{ (string) $salesPersonId === (string) $sp->id ? 'selected' : '' }}>
                                    {{ $sp->name }}</option>
                            @endforeach
                        </select>
                        @if ($storeId || $salesPersonId)
                            <a href="{{ route('admin.performance', ['range' => $range]) }}"
                                class="h-9 px-3 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-600 text-xs font-semibold flex items-center">Reset</a>
                        @endif
                    </form>
                </div>

                <!-- Quick Date Filters -->
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 pb-3">
                    <div class="flex items-center gap-6">
                        <button type="button" id="tabPerfStoreBtn" onclick="switchPerfTab('store')"
                            class="pb-1 text-xs font-bold border-b-2 border-[#2563eb] text-[#2563eb] cursor-pointer">
                            Store Performance
                        </button>
                        <button type="button" id="tabPerfStaffBtn" onclick="switchPerfTab('staff')"
                            class="pb-1 text-xs font-semibold border-b-2 border-transparent text-slate-500 hover:text-slate-800 cursor-pointer">
                            Sales Person Performance
                        </button>
                    </div>
                    <div class="flex flex-wrap items-center gap-1.5">
                        @foreach ([
                            'today' => 'Today',
                            'yesterday' => 'Yesterday',
                            'last_7_days' => 'Last 7 Days',
                        ] as $key => $label)
                            <a href="{{ route('admin.performance', array_filter(['range' => $key, 'tab' => request('tab', $salesPersonId ? 'staff' : 'store'), 'store_id' => $storeId, 'sales_person_id' => $salesPersonId])) }}"
                                class="perf-range-link px-3 py-1.5 rounded-lg text-xs font-semibold border transition-colors {{ $range === $key ? 'bg-[#0ea5e9] text-white border-[#0ea5e9]' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                                {{ $label }}
                            </a>
                        @endforeach
                        @include('admin.partials.year-month-filter', [
                            'action' => route('admin.performance'),
                            'activeRange' => $range,
                            'selectedYear' => $selectedYear ?? null,
                            'selectedMonth' => $selectedMonth ?? null,
                            'availableYears' => $availableYears ?? [now()->year],
                            'tabInputId' => 'perfYearMonthTabInput',
                            'hiddenInputs' => [
                                'tab' => request('tab', $salesPersonId ? 'staff' : 'store'),
                                'store_id' => $storeId,
                                'sales_person_id' => $salesPersonId,
                            ],
                        ])
                    </div>
                </div>

                <!-- Tab 1: Store Performance -->
                <div id="perfStoreTab" class="space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4">
                        <div class="bg-[#f7f7ff] rounded-2xl p-4 border border-[#e3e4ff] shadow-xs">
                            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Revenue
                            </div>
                            <div class="text-2xl font-extrabold text-slate-900 mt-2">Rs
                                {{ number_format($totalRevenue, 2) }}</div>
                            <div class="text-xs text-emerald-600 font-semibold mt-1">{{ $totalOrders }} orders</div>
                        </div>
                        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
                            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Orders
                            </div>
                            <div class="text-2xl font-extrabold text-slate-900 mt-2">{{ number_format($totalOrders) }}
                            </div>
                            <div class="text-xs text-slate-500 mt-1">Completed bills</div>
                        </div>
                        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
                            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Product
                                Sold</div>
                            <div class="text-2xl font-extrabold text-blue-600 mt-2">
                                {{ number_format($totalProductsSold) }}</div>
                            <div class="text-xs text-slate-500 mt-1">Units sold in period</div>
                        </div>
                        <div class="bg-[#f4fcf6] rounded-2xl p-4 border border-[#dcf3e2] shadow-xs">
                            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Highest Product
                                Sold</div>
                            <div class="text-base font-extrabold text-slate-900 mt-2 truncate"
                                title="{{ $highestSoldProduct->product_name ?? 'N/A' }}">
                                {{ $highestSoldProduct->product_name ?? 'N/A' }}</div>
                            <div class="text-xs text-emerald-700 font-semibold mt-1">
                                {{ $highestSoldProduct ? number_format($highestSoldProduct->total_qty) . ' sold' : 'No sales' }}
                            </div>
                        </div>
                        <div class="bg-[#fffdf2] rounded-2xl p-4 border border-[#fdebb8] shadow-xs">
                            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Lowest Sold
                                Product</div>
                            <div class="text-base font-extrabold text-slate-900 mt-2 truncate"
                                title="{{ $lowestSoldProduct->product_name ?? 'N/A' }}">
                                {{ $lowestSoldProduct->product_name ?? 'N/A' }}</div>
                            <div class="text-xs text-amber-700 font-semibold mt-1">
                                {{ $lowestSoldProduct ? number_format($lowestSoldProduct->total_qty) . ' sold' : 'No sales' }}
                            </div>
                        </div>
                        <div class="bg-[#f7f7ff] rounded-2xl p-4 border border-[#e3e4ff] shadow-xs">
                            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Highest Profit
                                Product</div>
                            <div class="text-base font-extrabold text-slate-900 mt-2 truncate"
                                title="{{ $highestProfitProduct->product_name ?? 'N/A' }}">
                                {{ $highestProfitProduct->product_name ?? 'N/A' }}</div>
                            <div class="text-xs text-indigo-700 font-semibold mt-1">
                                {{ $highestProfitProduct ? 'Rs ' . number_format($highestProfitProduct->estimated_profit, 2) : 'No sales' }}
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs p-5">
                        <h2 class="text-sm font-bold text-slate-900 mb-3.5">Payment Mode Breakdown</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4">
                            @foreach ($paymentBreakdown as $pm)
                                <div class="bg-slate-50/80 rounded-2xl p-4 border border-slate-200/80">
                                    <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                        {{ $pm->payment_method }}</div>
                                    <div class="text-xl font-extrabold text-slate-900 mt-2">Rs
                                        {{ number_format((float) $pm->total_amount, 2) }}</div>
                                    <div class="text-xs text-slate-500 mt-1">{{ $pm->orders_count }}
                                        {{ $pm->orders_count === 1 ? 'order' : 'orders' }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs p-5">
                        <h2 class="text-sm font-bold text-slate-900 mb-3.5">Product Sales</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                            @forelse($productSalesList as $prod)
                                <div class="bg-slate-50/80 rounded-2xl p-4 border border-slate-200/80">
                                    <div class="text-xs font-bold text-slate-800 truncate"
                                        title="{{ $prod->product_name }}">{{ $prod->product_name }}</div>
                                    <div class="text-lg font-extrabold text-slate-900 mt-2">Rs
                                        {{ number_format((float) $prod->total_revenue, 2) }}</div>
                                    <div class="text-xs text-emerald-600 font-semibold mt-1">
                                        {{ number_format((int) $prod->total_qty) }} sold</div>
                                </div>
                            @empty
                                <div class="col-span-full py-6 text-center text-xs text-slate-400">No product sales in
                                    this period.</div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Tab 2: Sales Person Performance -->
                <div id="perfStaffTab" class="hidden space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div class="bg-[#f7f7ff] rounded-2xl p-4 border border-[#e3e4ff] shadow-xs">
                            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Sales
                            </div>
                            <div class="text-2xl font-extrabold text-slate-900 mt-2">Rs
                                {{ number_format($totalStaffSales, 2) }}</div>
                            <div class="text-xs text-slate-500 mt-1">Across {{ $staffStats->count() }} sales persons
                            </div>
                        </div>
                        <div class="bg-[#f4fcf6] rounded-2xl p-4 border border-[#dcf3e2] shadow-xs">
                            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Highest Sold
                                Item</div>
                            <div class="text-base font-extrabold text-slate-900 mt-2 truncate"
                                title="{{ $staffHighestSoldItem->product_name ?? 'N/A' }}">
                                {{ $staffHighestSoldItem->product_name ?? 'N/A' }}</div>
                            <div class="text-xs text-emerald-700 font-semibold mt-1">
                                {{ $staffHighestSoldItem ? number_format($staffHighestSoldItem->total_qty) . ' sold' : 'No sales' }}
                            </div>
                        </div>
                        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
                            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Orders
                            </div>
                            <div class="text-2xl font-extrabold text-slate-900 mt-2">
                                {{ number_format($totalStaffOrders) }}</div>
                            <div class="text-xs text-slate-500 mt-1">Completed bills</div>
                        </div>
                        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
                            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Product
                                Sold</div>
                            <div class="text-2xl font-extrabold text-blue-600 mt-2">
                                {{ number_format($totalStaffProductsSold) }}</div>
                            <div class="text-xs text-slate-500 mt-1">Units sold in period</div>
                        </div>
                        <div class="bg-[#fffdf2] rounded-2xl p-4 border border-[#fdebb8] shadow-xs">
                            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Incentive
                                Earned</div>
                            <div class="text-2xl font-extrabold text-[#d97706] mt-2">Rs
                                {{ number_format($totalIncentives, 2) }}</div>
                            <div class="text-xs text-slate-500 mt-1">Based on target slabs</div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        function switchPerfTab(tab) {
            const storeTab = document.getElementById('perfStoreTab');
            const staffTab = document.getElementById('perfStaffTab');
            const storeBtn = document.getElementById('tabPerfStoreBtn');
            const staffBtn = document.getElementById('tabPerfStaffBtn');
            const storeFilter = document.getElementById('perfStoreFilter');
            const staffFilter = document.getElementById('perfStaffFilter');
            const tabInput = document.getElementById('perfActiveTabInput');
            if (tabInput) tabInput.value = tab;
            const yearMonthTabInput = document.getElementById('perfYearMonthTabInput');
            if (yearMonthTabInput) yearMonthTabInput.value = tab;
            document.querySelectorAll('.perf-range-link').forEach((link) => {
                const url = new URL(link.href, window.location.origin);
                url.searchParams.set('tab', tab);
                link.href = url.toString();
            });
            const activeCls = 'pb-1 text-xs font-bold border-b-2 border-[#2563eb] text-[#2563eb] cursor-pointer';
            const inactiveCls =
                'pb-1 text-xs font-semibold border-b-2 border-transparent text-slate-500 hover:text-slate-800 cursor-pointer';
            if (tab === 'staff') {
                storeTab.classList.add('hidden');
                staffTab.classList.remove('hidden');
                if (storeFilter) storeFilter.classList.add('hidden');
                if (staffFilter) staffFilter.classList.remove('hidden');
                storeBtn.className = inactiveCls;
                staffBtn.className = activeCls;
            } else {
                staffTab.classList.add('hidden');
                storeTab.classList.remove('hidden');
                if (staffFilter) staffFilter.classList.add('hidden');
                if (storeFilter) storeFilter.classList.remove('hidden');
                staffBtn.className = inactiveCls;
                storeBtn.className = activeCls;
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            const initialTab = @json(request('tab', 'store'));
            if (initialTab === 'staff') {
                switchPerfTab('staff');
            }
        });
    </script>
</body>

</html>
