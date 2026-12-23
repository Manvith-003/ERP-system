<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Performance | POS System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
        .sidebar-item { color: #94a3b8; background-color: transparent; transition: all 0.15s ease-in-out; cursor: pointer; }
        .sidebar-item:hover { color: #ffffff; background-color: rgba(255, 255, 255, 0.06); }
        .sidebar-item.active { color: #ffffff; background: linear-gradient(90deg, #2563eb 0%, #1d4ed8 100%); box-shadow: 0 2px 6px rgba(37, 99, 235, 0.3); }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 min-h-full">
    <div class="min-h-screen flex">
        @include('admin.sidebar')

        <main class="flex-1 min-w-0 flex flex-col">
            <div class="p-6 max-w-7xl w-full mx-auto space-y-5">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold">
                            ← BACK
                        </a>
                        <div>
                            <h1 class="text-xl font-extrabold text-slate-900">Sales &amp; Staff Performance</h1>
                            <p class="text-xs text-slate-500">Analyze performance by store, sales person, and time period.</p>
                        </div>
                    </div>

                    <form method="GET" action="{{ route('admin.performance') }}" class="flex flex-wrap items-center gap-2">
                        <input type="hidden" name="range" value="{{ $range }}">
                        <select id="perfStoreFilter" name="store_id" onchange="this.form.submit()" class="h-9 px-3 text-xs rounded-lg border border-slate-300 bg-white text-slate-700 focus:outline-none focus:border-blue-500">
                            <option value="">All Stores</option>
                            @foreach($stores as $st)
                                <option value="{{ $st->id }}" {{ (string)$storeId === (string)$st->id ? 'selected' : '' }}>{{ $st->name }}</option>
                            @endforeach
                        </select>
                        <select id="perfStaffFilter" name="sales_person_id" onchange="this.form.submit()" class="hidden h-9 px-3 text-xs rounded-lg border border-slate-300 bg-white text-slate-700 focus:outline-none focus:border-blue-500">
                            <option value="">All Sales Persons</option>
                            @foreach($salesPersonsList as $sp)
                                <option value="{{ $sp->id }}" {{ (string)$salesPersonId === (string)$sp->id ? 'selected' : '' }}>{{ $sp->name }}</option>
                            @endforeach
                        </select>
                        @if($storeId || $salesPersonId)
                            <a href="{{ route('admin.performance', ['range' => $range]) }}" class="h-9 px-3 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-600 text-xs font-semibold flex items-center">Reset</a>
                        @endif
                    </form>
                </div>

                <!-- Quick Date Filters -->
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 pb-3">
                    <div class="flex items-center gap-6">
                        <button type="button" id="tabPerfStoreBtn" onclick="switchPerfTab('store')" class="pb-1 text-xs font-bold border-b-2 border-[#2563eb] text-[#2563eb] cursor-pointer">
                            Store Performance
                        </button>
                        <button type="button" id="tabPerfStaffBtn" onclick="switchPerfTab('staff')" class="pb-1 text-xs font-semibold border-b-2 border-transparent text-slate-500 hover:text-slate-800 cursor-pointer">
                            Sales Person Performance
                        </button>
                    </div>
                    <div class="flex flex-wrap items-center gap-1.5">
                        @foreach([
                            'today' => 'Today',
                            'yesterday' => 'Yesterday',
                            'last_7_days' => 'Last 7 Days',
                            'this_month' => 'This Month',
                            'this_year' => 'This Year',
                        ] as $key => $label)
                            <a href="{{ route('admin.performance', array_filter(['range' => $key, 'store_id' => $storeId, 'sales_person_id' => $salesPersonId])) }}"
                                class="px-3 py-1.5 rounded-lg text-xs font-semibold border transition-colors {{ $range === $key ? 'bg-[#0ea5e9] text-white border-[#0ea5e9]' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Tab 1: Store Performance -->
                <div id="perfStoreTab" class="space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4">
                        <div class="bg-[#f7f7ff] rounded-2xl p-4 border border-[#e3e4ff] shadow-xs">
                            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Revenue</div>
                            <div class="text-2xl font-extrabold text-slate-900 mt-2">Rs {{ number_format($totalRevenue, 2) }}</div>
                            <div class="text-xs text-emerald-600 font-semibold mt-1">{{ $totalOrders }} orders</div>
                        </div>
                        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
                            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Orders</div>
                            <div class="text-2xl font-extrabold text-slate-900 mt-2">{{ number_format($totalOrders) }}</div>
                            <div class="text-xs text-slate-500 mt-1">Completed bills</div>
                        </div>
                        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
                            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Product Sold</div>
                            <div class="text-2xl font-extrabold text-blue-600 mt-2">{{ number_format($totalProductsSold) }}</div>
                            <div class="text-xs text-slate-500 mt-1">Units sold in period</div>
                        </div>
                        <div class="bg-[#f4fcf6] rounded-2xl p-4 border border-[#dcf3e2] shadow-xs">
                            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Highest Product Sold</div>
                            <div class="text-base font-extrabold text-slate-900 mt-2 truncate" title="{{ $highestSoldProduct->product_name ?? 'N/A' }}">{{ $highestSoldProduct->product_name ?? 'N/A' }}</div>
                            <div class="text-xs text-emerald-700 font-semibold mt-1">{{ $highestSoldProduct ? number_format($highestSoldProduct->total_qty) . ' sold' : 'No sales' }}</div>
                        </div>
                        <div class="bg-[#fffdf2] rounded-2xl p-4 border border-[#fdebb8] shadow-xs">
                            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Lowest Sold Product</div>
                            <div class="text-base font-extrabold text-slate-900 mt-2 truncate" title="{{ $lowestSoldProduct->product_name ?? 'N/A' }}">{{ $lowestSoldProduct->product_name ?? 'N/A' }}</div>
                            <div class="text-xs text-amber-700 font-semibold mt-1">{{ $lowestSoldProduct ? number_format($lowestSoldProduct->total_qty) . ' sold' : 'No sales' }}</div>
                        </div>
                        <div class="bg-[#f7f7ff] rounded-2xl p-4 border border-[#e3e4ff] shadow-xs">
                            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Highest Profit Product</div>
                            <div class="text-base font-extrabold text-slate-900 mt-2 truncate" title="{{ $highestProfitProduct->product_name ?? 'N/A' }}">{{ $highestProfitProduct->product_name ?? 'N/A' }}</div>
                            <div class="text-xs text-indigo-700 font-semibold mt-1">{{ $highestProfitProduct ? 'Rs ' . number_format($highestProfitProduct->estimated_profit, 2) : 'No sales' }}</div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs p-5">
                        <h2 class="text-sm font-bold text-slate-900 mb-3.5">Payment Mode Breakdown</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4">
                            @foreach($paymentBreakdown as $pm)
                                <div class="bg-slate-50/80 rounded-2xl p-4 border border-slate-200/80">
                                    <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">{{ $pm->payment_method }}</div>
                                    <div class="text-xl font-extrabold text-slate-900 mt-2">Rs {{ number_format((float)$pm->total_amount, 2) }}</div>
                                    <div class="text-xs text-slate-500 mt-1">{{ $pm->orders_count }} {{ $pm->orders_count === 1 ? 'order' : 'orders' }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Tab 2: Sales Person Performance -->
                <div id="perfStaffTab" class="hidden space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="bg-[#f7f7ff] rounded-2xl p-4 border border-[#e3e4ff] shadow-xs">
                            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Sales</div>
                            <div class="text-2xl font-extrabold text-slate-900 mt-2">Rs {{ number_format($totalStaffSales, 2) }}</div>
                            <div class="text-xs text-slate-500 mt-1">Across {{ $staffStats->count() }} sales persons</div>
                        </div>
                        <div class="bg-[#f4fcf6] rounded-2xl p-4 border border-[#dcf3e2] shadow-xs">
                            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Highest Sold Item</div>
                            <div class="text-base font-extrabold text-slate-900 mt-2 truncate" title="{{ $staffHighestSoldItem->product_name ?? 'N/A' }}">{{ $staffHighestSoldItem->product_name ?? 'N/A' }}</div>
                            <div class="text-xs text-emerald-700 font-semibold mt-1">{{ $staffHighestSoldItem ? number_format($staffHighestSoldItem->total_qty) . ' sold' : 'No sales' }}</div>
                        </div>
                        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
                            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Orders</div>
                            <div class="text-2xl font-extrabold text-slate-900 mt-2">{{ number_format($totalStaffOrders) }}</div>
                            <div class="text-xs text-slate-500 mt-1">Completed bills</div>
                        </div>
                        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
                            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Product Sold</div>
                            <div class="text-2xl font-extrabold text-blue-600 mt-2">{{ number_format($totalStaffProductsSold) }}</div>
                            <div class="text-xs text-slate-500 mt-1">Units sold in period</div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
                        <div class="px-5 py-3.5 border-b border-slate-100">
                            <h2 class="text-sm font-bold text-slate-900">Sales Person Leaderboard</h2>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse text-xs">
                                <thead>
                                    <tr class="bg-[#2563eb] text-white text-[11px] font-bold uppercase tracking-wider">
                                        <th class="py-3 px-5 w-16">Rank</th>
                                        <th class="py-3 px-5">Sales Person</th>
                                        <th class="py-3 px-5">Store</th>
                                        <th class="py-3 px-5 text-center">Orders</th>
                                        <th class="py-3 px-5 text-right">Total Sales</th>
                                        <th class="py-3 px-5 text-center">Incentive %</th>
                                        <th class="py-3 px-5 text-right">Earned Incentive</th>
                                        <th class="py-3 px-5 text-right">Details</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @forelse($staffStats as $idx => $sp)
                                        <tr class="hover:bg-slate-50/70">
                                            <td class="py-3.5 px-5 font-bold text-slate-500">#{{ $idx + 1 }}</td>
                                            <td class="py-3.5 px-5">
                                                <div class="font-bold text-slate-900">{{ $sp->name }}</div>
                                                <div class="text-[11px] text-slate-400 font-mono">{{ $sp->code }}</div>
                                            </td>
                                            <td class="py-3.5 px-5 text-slate-600">{{ $sp->store_name }}</td>
                                            <td class="py-3.5 px-5 text-center font-semibold text-slate-700">{{ $sp->orders }}</td>
                                            <td class="py-3.5 px-5 text-right font-bold text-slate-900">Rs {{ number_format($sp->revenue, 2) }}</td>
                                            <td class="py-3.5 px-5 text-center font-bold text-emerald-700">{{ $sp->incentive_percent }}%</td>
                                            <td class="py-3.5 px-5 text-right font-bold text-[#d97706]">Rs {{ number_format($sp->incentive_amount, 2) }}</td>
                                            <td class="py-3.5 px-5 text-right">
                                                <a href="{{ route('admin.sales-persons.show', $sp->id) }}" class="px-2.5 py-1 rounded border border-slate-300 bg-slate-50 hover:bg-slate-100 text-slate-700 text-[11px] font-semibold">View</a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="8" class="py-8 text-center text-slate-400">No sales persons found.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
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
            const activeCls = 'pb-1 text-xs font-bold border-b-2 border-[#2563eb] text-[#2563eb] cursor-pointer';
            const inactiveCls = 'pb-1 text-xs font-semibold border-b-2 border-transparent text-slate-500 hover:text-slate-800 cursor-pointer';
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
    </script>
</body>
</html>
