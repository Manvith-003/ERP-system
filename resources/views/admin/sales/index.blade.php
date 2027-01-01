<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sales Records | POS System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
        .sidebar-item { color: #94a3b8; background-color: transparent; transition: all 0.15s ease-in-out; cursor: pointer; }
        .sidebar-item:hover { color: #ffffff; background-color: rgba(255, 255, 255, 0.08); }
        .sidebar-item.active { color: #ffffff; background-color: #2563eb; }
        .sidebar-subitem { color: #94a3b8; background-color: transparent; transition: all 0.15s ease-in-out; }
        .sidebar-subitem:hover { color: #ffffff !important; background-color: rgba(255, 255, 255, 0.07) !important; }
        .sidebar-subitem.active { background-color: #2563eb !important; color: #ffffff !important; font-weight: 600; }
    </style>
</head>
<body class="min-h-screen lg:h-full bg-[#071322] text-slate-900 antialiased flex overflow-x-hidden overflow-y-auto lg:overflow-hidden">
    @include('admin.sidebar')
    <div class="flex-1 flex flex-col min-w-0 min-h-screen lg:h-full lg:overflow-hidden">
        <main class="flex-1 overflow-y-auto bg-slate-100 p-4 sm:p-6 lg:p-7">
            <div class="max-w-[1600px] mx-auto space-y-5">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider transition-all shadow-xs">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                BACK
            </a>
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Sales Records</h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    {{ $isAdmin ? 'All sales transactions across all staff members.' : 'All sales transactions recorded by you.' }}
                </p>
            </div>
        </div>

        @php
            $showRecordsDefault = request('tab') === 'records'
                || session('sales_tab') === 'records'
                || request()->anyFilled(['page', 'search', 'start_date', 'end_date']);
        @endphp
        <form id="salesRecordsFilterForm" method="GET" action="{{ route('admin.sales.index') }}" class="{{ $showRecordsDefault ? 'flex' : 'hidden' }} flex-wrap items-center gap-2">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Invoice #, Customer, or Mobile..."
                class="h-9 px-3 text-xs rounded-lg border border-slate-300 bg-white text-slate-800 focus:outline-none focus:border-blue-500 w-52"
            >
            <input
                type="date"
                name="start_date"
                value="{{ request('start_date') }}"
                title="From Date"
                class="h-9 px-3 text-xs rounded-lg border border-slate-300 bg-white text-slate-800 focus:outline-none focus:border-blue-500"
            >
            <input
                type="date"
                name="end_date"
                value="{{ request('end_date') }}"
                title="To Date"
                class="h-9 px-3 text-xs rounded-lg border border-slate-300 bg-white text-slate-800 focus:outline-none focus:border-blue-500"
            >
            <button type="submit" class="h-9 px-3.5 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-semibold transition-colors cursor-pointer">
                Filter
            </button>
            @if(request()->anyFilled(['search', 'start_date', 'end_date']))
                <a href="{{ route('admin.sales.index') }}" class="h-9 px-3 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-600 text-xs font-semibold flex items-center">
                    Clear
                </a>
            @endif
        </form>
    </div>

    <!-- Tabs: Sales Analytics & Sales Records -->
    <div class="flex items-center gap-6 border-b border-slate-200">
        <button type="button" id="tabSalesAnalyticsBtn" onclick="switchSalesTab('analytics')" class="pb-3 text-xs {{ !$showRecordsDefault ? 'font-bold border-b-2 border-[#2563eb] text-[#2563eb]' : 'font-semibold border-b-2 border-transparent text-slate-500 hover:text-slate-800' }} cursor-pointer">
            Sales Analytics
        </button>
        <button type="button" id="tabSalesRecordsBtn" onclick="switchSalesTab('records')" class="pb-3 text-xs {{ $showRecordsDefault ? 'font-bold border-b-2 border-[#2563eb] text-[#2563eb]' : 'font-semibold border-b-2 border-transparent text-slate-500 hover:text-slate-800' }} cursor-pointer">
            Sales Records
        </button>
    </div>

    <div id="salesRecordsTab" class="{{ $showRecordsDefault ? '' : 'hidden' }}">
    <!-- Sales Table -->
    <div class="bg-white rounded-xl border border-slate-200/90 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#2563eb] text-white text-[11px] font-bold uppercase tracking-wider">
                        <th class="py-3 px-4">SL</th>
                        <th class="py-3 px-4">Invoice #</th>
                        <th class="py-3 px-4">Date & Time</th>
                        <th class="py-3 px-4">Customer</th>
                        <th class="py-3 px-4">Sales Person</th>
                        @if($isAdmin)
                            <th class="py-3 px-4">Store</th>
                        @endif
                        <th class="py-3 px-4">Items</th>
                        <th class="py-3 px-4">Payment</th>
                        <th class="py-3 px-4 text-right">Grand Total</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs text-slate-700">
                    @forelse($sales as $index => $sale)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3 px-4 text-slate-500">{{ $sales->firstItem() + $index }}</td>
                            <td class="py-3 px-4 font-bold text-slate-900">{{ $sale->invoice_number }}</td>
                            <td class="py-3 px-4 text-slate-500 whitespace-nowrap">{{ $sale->sale_date ? $sale->sale_date->format('d M Y, h:i A') : $sale->created_at->format('d M Y, h:i A') }}</td>
                            <td class="py-3 px-4 font-medium text-slate-800">
                                <div>{{ $sale->customer_name ?? 'Walk In Customer' }}</div>
                                @php $isOnlineCust = ($sale->customer_type === 'online') || strtolower($sale->customer_name ?? '') === 'online customer'; @endphp
                                <span class="inline-block mt-0.5 px-1.5 py-0.5 rounded text-[10px] font-semibold {{ $isOnlineCust ? 'bg-blue-50 text-blue-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $isOnlineCust ? 'Online' : 'Walk In' }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-slate-600">
                                @if($sale->salesPerson)
                                    <span class="font-medium text-slate-800">{{ $sale->salesPerson->name }}</span>
                                    <span class="block text-[10px] text-slate-400">{{ $sale->salesPerson->sales_person_code }}</span>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            @if($isAdmin)
                                <td class="py-3 px-4 text-slate-600">
                                    {{ $sale->store ? $sale->store->name : ($sale->creator ? $sale->creator->name : '-') }}
                                </td>
                            @endif
                            <td class="py-3 px-4">{{ $sale->items->sum('quantity') }} ({{ $sale->items->count() }})</td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-slate-100 text-slate-700">
                                    {{ $sale->payment_method ?? 'cash' }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right font-bold text-slate-900">Rs {{ number_format((float)$sale->grand_total, 2) }}</td>
                            <td class="py-3 px-4 text-center">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    {{ $sale->payment_status ?? 'paid' }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" onclick='openSaleDetailModal(@json($sale))' class="px-2.5 py-1 rounded-md border border-blue-200 bg-blue-50 hover:bg-blue-100 text-blue-700 text-[11px] font-semibold transition-colors cursor-pointer">
                                        Details
                                    </button>
                                    @if(auth('admin')->check() || auth('store')->check())
                                        <button type="button" onclick='openEditPaymentModal(@json($sale))' class="px-2.5 py-1 rounded-md border border-amber-200 bg-amber-50 hover:bg-amber-100 text-amber-700 text-[11px] font-semibold transition-colors cursor-pointer">
                                            Edit
                                        </button>
                                    @endif
                                    @if(auth('admin')->check())
                                        <form action="{{ route('admin.sales.destroy', $sale->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete invoice {{ $sale->invoice_number }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 rounded-md border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-[11px] font-semibold transition-colors cursor-pointer">
                                                Delete
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isAdmin ? 11 : 10 }}" class="py-10 text-center text-slate-400 text-xs">
                                No sales records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($sales->hasPages())
            <div class="px-4 py-3 border-t border-slate-100">
                {{ $sales->links() }}
            </div>
        @endif
    </div>
</div>

    </div>

    <!-- Sales Analytics Tab -->
    <div id="salesAnalyticsTab" class="{{ $showRecordsDefault ? 'hidden' : '' }} space-y-5">
        <div class="flex flex-wrap items-center justify-end gap-1.5">
            @foreach([
                'today' => 'Today',
                'yesterday' => 'Yesterday',
                'last_7_days' => 'Last 7 Days',
            ] as $key => $label)
                <a href="{{ route('admin.sales.index', ['range' => $key]) }}"
                    class="px-3 py-1.5 rounded-lg text-xs font-semibold border transition-colors {{ ($range ?? 'today') === $key ? 'bg-[#0ea5e9] text-white border-[#0ea5e9]' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                    {{ $label }}
                </a>
            @endforeach
            @include('admin.partials.year-month-filter', [
                'action' => route('admin.sales.index'),
                'activeRange' => $range ?? 'today',
                'selectedYear' => $selectedYear ?? null,
                'selectedMonth' => $selectedMonth ?? null,
                'availableYears' => $availableYears ?? [now()->year],
            ])
        </div>
        @php
            $topBest = $bestSelling->first();
            $topSlow = $slowMoving->first();
            $topProfit = $mostProfitable->first();
        @endphp
        <!-- Dashboard-Style KPI Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <div class="bg-[#f4fcf6] rounded-2xl p-4 border border-[#dcf3e2] shadow-xs flex flex-col justify-between">
                <div class="flex items-start justify-between gap-2">
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Best-Selling</span>
                    <div class="h-8 w-8 rounded-xl bg-white border border-[#dcf3e2] flex items-center justify-center text-emerald-600 shadow-2xs shrink-0">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="text-base sm:text-lg font-extrabold text-slate-900 truncate">{{ $topBest->product_name ?? '—' }}</div>
                    <div class="mt-1 text-xs font-semibold text-emerald-600">{{ $topBest ? (int)$topBest->total_qty . ' sold' : '0 sold' }}</div>
                </div>
            </div>

            <div class="bg-[#fffdf2] rounded-2xl p-4 border border-[#fdebb8] shadow-xs flex flex-col justify-between">
                <div class="flex items-start justify-between gap-2">
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Slow-Moving</span>
                    <div class="h-8 w-8 rounded-xl bg-white border border-[#fdebb8] flex items-center justify-center text-[#d97706] shadow-2xs shrink-0">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"/></svg>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="text-base sm:text-lg font-extrabold text-slate-900 truncate">{{ $topSlow->product_name ?? '—' }}</div>
                    <div class="mt-1 text-xs font-semibold text-[#d97706]">{{ $topSlow ? (int)$topSlow->total_qty . ' sold' : '0 sold' }}</div>
                </div>
            </div>

            <div class="bg-[#fff5f5] rounded-2xl p-4 border border-[#fed7d7] shadow-xs flex flex-col justify-between">
                <div class="flex items-start justify-between gap-2">
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Non-Selling</span>
                    <div class="h-8 w-8 rounded-xl bg-white border border-[#fed7d7] flex items-center justify-center text-rose-600 shadow-2xs shrink-0">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="text-2xl font-extrabold text-rose-600">{{ $nonSelling->count() }}</div>
                    <div class="mt-1 text-xs font-medium text-slate-500">0 sales in period</div>
                </div>
            </div>

            <div class="bg-[#f7f7ff] rounded-2xl p-4 border border-[#e3e4ff] shadow-xs flex flex-col justify-between">
                <div class="flex items-start justify-between gap-2">
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Most Profitable</span>
                    <div class="h-8 w-8 rounded-xl bg-white border border-[#e3e4ff] flex items-center justify-center text-[#4f46e5] shadow-2xs shrink-0">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="text-base sm:text-lg font-extrabold text-slate-900 truncate">{{ $topProfit->product_name ?? '—' }}</div>
                    <div class="mt-1 text-xs font-semibold text-[#4f46e5]">{{ $topProfit ? 'Rs ' . number_format((float)$topProfit->estimated_profit, 2) : 'Rs 0.00' }}</div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <!-- 1. Best-Selling Perfumes -->
        <div class="bg-white rounded-xl border border-slate-200/90 shadow-2xs overflow-hidden">
            <div class="px-5 py-3.5 bg-emerald-50/60 border-b border-emerald-100 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Best-Selling Perfumes</h3>
                    <p class="text-[11px] text-slate-500">Highest quantity sold in selected period</p>
                </div>
                <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-bold uppercase">Top</span>
            </div>
            <div class="divide-y divide-slate-100 text-xs">
                @forelse($bestSelling ?? [] as $item)
                    <div class="px-5 py-3 flex items-center justify-between hover:bg-slate-50/60">
                        <div>
                            <div class="font-bold text-slate-800">{{ $item->product_name }}</div>
                            <div class="text-[11px] text-slate-400">Revenue: Rs {{ number_format((float)$item->total_revenue, 2) }}</div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 font-bold text-[11px]">{{ (int)$item->total_qty }} sold</span>
                    </div>
                @empty
                    <div class="p-6 text-center text-slate-400">No sales data found.</div>
                @endforelse
            </div>
        </div>

        <!-- 2. Slow-Moving Perfumes -->
        <div class="bg-white rounded-xl border border-slate-200/90 shadow-2xs overflow-hidden">
            <div class="px-5 py-3.5 bg-amber-50/60 border-b border-amber-100 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Slow-Moving Perfumes</h3>
                    <p class="text-[11px] text-slate-500">Lowest quantity sold among active sellers</p>
                </div>
                <span class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-700 text-[10px] font-bold uppercase">Slow</span>
            </div>
            <div class="divide-y divide-slate-100 text-xs">
                @forelse($slowMoving ?? [] as $item)
                    <div class="px-5 py-3 flex items-center justify-between hover:bg-slate-50/60">
                        <div>
                            <div class="font-bold text-slate-800">{{ $item->product_name }}</div>
                            <div class="text-[11px] text-slate-400">Revenue: Rs {{ number_format((float)$item->total_revenue, 2) }}</div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 font-bold text-[11px]">{{ (int)$item->total_qty }} sold</span>
                    </div>
                @empty
                    <div class="p-6 text-center text-slate-400">No sales data found.</div>
                @endforelse
            </div>
        </div>

        <!-- 3. Non-Selling Perfumes -->
        <div class="bg-white rounded-xl border border-slate-200/90 shadow-2xs overflow-hidden">
            <div class="px-5 py-3.5 bg-rose-50/60 border-b border-rose-100 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Non-Selling Perfumes</h3>
                    <p class="text-[11px] text-slate-500">Active products with 0 sales in selected period</p>
                </div>
                <span class="px-2.5 py-1 rounded-full bg-rose-100 text-rose-700 text-[10px] font-bold uppercase">0 Sales</span>
            </div>
            <div class="divide-y divide-slate-100 text-xs">
                @forelse($nonSelling ?? [] as $prod)
                    <div class="px-5 py-3 flex items-center justify-between hover:bg-slate-50/60">
                        <div>
                            <div class="font-bold text-slate-800">{{ $prod->name }}</div>
                            @if($prod->item_code)
                                <div class="text-[11px] text-slate-400 font-mono">SKU: {{ $prod->item_code }}</div>
                            @endif
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-rose-50 text-rose-600 font-bold text-[11px]">Rs {{ number_format((float)$prod->sales_price, 2) }}</span>
                    </div>
                @empty
                    <div class="p-6 text-center text-slate-400">All active products have sales in this period!</div>
                @endforelse
            </div>
        </div>

        <!-- 4. Most Profitable Perfumes -->
        <div class="bg-white rounded-xl border border-slate-200/90 shadow-2xs overflow-hidden">
            <div class="px-5 py-3.5 bg-blue-50/60 border-b border-blue-100 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Most Profitable Perfumes</h3>
                    <p class="text-[11px] text-slate-500">Estimated profit (or revenue if cost not set)</p>
                </div>
                <span class="px-2.5 py-1 rounded-full bg-blue-100 text-blue-700 text-[10px] font-bold uppercase">Profit</span>
            </div>
            <div class="divide-y divide-slate-100 text-xs">
                @forelse($mostProfitable ?? [] as $item)
                    <div class="px-5 py-3 flex items-center justify-between hover:bg-slate-50/60">
                        <div>
                            <div class="font-bold text-slate-800">{{ $item->product_name }}</div>
                            <div class="text-[11px] text-slate-400">{{ (int)$item->total_qty }} sold • {{ $item->is_revenue_fallback ? 'Revenue' : 'Est. Profit' }}</div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 font-bold text-[11px]">Rs {{ number_format((float)$item->estimated_profit, 2) }}</span>
                    </div>
                @empty
                    <div class="p-6 text-center text-slate-400">No profit data found.</div>
                @endforelse
            </div>
        </div>
        </div>
    </div>

    <script>
        function switchSalesTab(tab) {
            const recTab = document.getElementById('salesRecordsTab');
            const anaTab = document.getElementById('salesAnalyticsTab');
            const recBtn = document.getElementById('tabSalesRecordsBtn');
            const anaBtn = document.getElementById('tabSalesAnalyticsBtn');
            const filterForm = document.getElementById('salesRecordsFilterForm');
            const activeCls = 'pb-3 text-xs font-bold border-b-2 border-[#2563eb] text-[#2563eb] cursor-pointer';
            const inactiveCls = 'pb-3 text-xs font-semibold border-b-2 border-transparent text-slate-500 hover:text-slate-800 cursor-pointer';
            if (tab === 'analytics') {
                recTab.classList.add('hidden');
                anaTab.classList.remove('hidden');
                if (filterForm) { filterForm.classList.add('hidden'); filterForm.classList.remove('flex'); }
                recBtn.className = inactiveCls;
                anaBtn.className = activeCls;
            } else {
                anaTab.classList.add('hidden');
                recTab.classList.remove('hidden');
                if (filterForm) { filterForm.classList.remove('hidden'); filterForm.classList.add('flex'); }
                anaBtn.className = inactiveCls;
                recBtn.className = activeCls;
            }
        }
    </script>

<!-- Sale Details Modal -->
<div id="saleDetailModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-4xl overflow-hidden flex flex-col max-h-[90vh]">
        <!-- Modal Header -->
        <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between bg-slate-50 shrink-0">
            <div>
                <div class="flex items-center gap-2">
                    <h3 class="text-sm font-bold text-slate-900" id="modalInvoiceTitle">Invoice Details</h3>
                    <span id="modalPaymentStatusBadge" class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">PAID</span>
                </div>
                <p class="text-[11px] text-slate-500 mt-0.5" id="modalInvoiceMeta"></p>
            </div>
            <button type="button" onclick="closeSaleDetailModal()" class="w-7 h-7 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-200/60 transition-colors cursor-pointer">✕</button>
        </div>

        <!-- Modal Body -->
        <div class="p-5 overflow-y-auto flex-1 grid grid-cols-1 lg:grid-cols-12 gap-5 text-xs">
            <!-- Left: Full Invoice Details -->
            <div class="lg:col-span-7 space-y-4">
                <div class="flex items-center justify-between">
                    <h4 class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Invoice Details</h4>
                </div>

                <!-- Party & Meta Info -->
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 bg-slate-50 p-3.5 rounded-xl border border-slate-200/80">
                    <div>
                        <span class="text-[10px] text-slate-400 uppercase font-bold block">Customer</span>
                        <p class="font-semibold text-slate-800 mt-0.5" id="modalCustomer">-</p>
                        <span id="modalCustomerType" class="inline-block mt-1 px-1.5 py-0.5 rounded text-[10px] font-semibold bg-slate-200/70 text-slate-600">Walk In</span>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-400 uppercase font-bold block">Sales Person</span>
                        <p class="font-semibold text-slate-800 mt-0.5" id="modalSalesPerson">-</p>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-400 uppercase font-bold block">Store</span>
                        <p class="font-semibold text-slate-800 mt-0.5" id="modalCreator">-</p>
                    </div>
                </div>

                <!-- Items Table -->
                <div class="border border-slate-200 rounded-xl overflow-hidden">
                    <div class="overflow-x-auto max-h-56 overflow-y-auto">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-slate-100 text-[10px] uppercase text-slate-600 sticky top-0">
                                <tr>
                                    <th class="py-2 px-3">Product</th>
                                    <th class="py-2 px-3 text-center">Qty</th>
                                    <th class="py-2 px-3 text-right">Price</th>
                                    <th class="py-2 px-3 text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody id="modalItemsBody" class="divide-y divide-slate-100 bg-white"></tbody>
                        </table>
                    </div>
                </div>
                <div id="modalCustomDetailsWrap" class="hidden">
                    <button type="button" onclick="openCustomProductDetailsModal()"
                        class="px-3.5 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 text-[11px] font-bold cursor-pointer">
                        View Product Details
                    </button>
                </div>

                <!-- Totals Breakdown -->
                <div class="bg-slate-50 rounded-xl border border-slate-200/80 p-3.5 space-y-1.5">
                    <div class="flex justify-between text-slate-600">
                        <span>Subtotal</span>
                        <span class="font-semibold text-slate-800" id="modalSubtotal">Rs 0.00</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Tax</span>
                        <span class="font-semibold text-slate-800" id="modalTax">Rs 0.00</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Discount</span>
                        <span class="font-semibold text-slate-800" id="modalDiscount">Rs 0.00</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Shipping</span>
                        <span class="font-semibold text-slate-800" id="modalShipping">Rs 0.00</span>
                    </div>
                    <div class="flex justify-between pt-2 border-t border-slate-200 text-sm font-bold text-slate-900">
                        <span>Grand Total</span>
                        <span id="modalGrandTotal">Rs 0.00</span>
                    </div>
                </div>

                <!-- Notes -->
                <div id="modalNotesWrapper" class="hidden" style="display: none;">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Note</span>
                    <p id="modalNotes" class="text-xs text-slate-700 bg-slate-50 border border-slate-200/80 rounded-xl px-3 py-2 whitespace-pre-line"></p>
                </div>
            </div>

            <!-- Right: Payment Details Summary -->
            <div class="lg:col-span-5">
                <div class="bg-blue-50/40 rounded-xl border border-blue-200/80 p-4 space-y-4 sticky top-0">
                    <div class="flex items-center justify-between pb-2.5 border-b border-blue-100">
                        <h4 class="text-xs font-bold text-slate-900">Payment Details</h4>
                        <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px] font-bold uppercase">Summary</span>
                    </div>

                    <div class="flex items-center justify-between bg-white px-3.5 py-2.5 rounded-lg border border-slate-200">
                        <span class="font-semibold text-slate-600">Grand Total</span>
                        <span class="text-sm font-extrabold text-slate-900" id="modalPaymentGrandTotal">Rs 0.00</span>
                    </div>

                    <div class="bg-white rounded-lg border border-slate-200 p-3 space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="font-semibold text-slate-600">Payment Method</span>
                            <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-800 text-[10px] font-bold uppercase" id="modalPaymentMethod">CASH</span>
                        </div>
                        <div id="modalSplitListWrap" class="hidden pt-2 border-t border-slate-100 space-y-1.5">
                            <div class="text-[10px] font-bold uppercase text-slate-400">Split Breakdown</div>
                            <div id="modalSplitList" class="space-y-1"></div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg border border-slate-200 p-3 space-y-1.5">
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Total Paid</span>
                            <span class="font-bold text-slate-900" id="modalSummaryPaid">Rs 0.00</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-600">
                            <span id="modalSummaryDiffLabel">Balance Due</span>
                            <span class="font-bold text-slate-900" id="modalSummaryDiffValue">Rs 0.00</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="px-5 py-3.5 border-t border-slate-200 bg-slate-50 flex items-center justify-end gap-2 shrink-0">
            <button type="button" onclick="printSaleInvoice()" class="px-4 py-2 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-semibold transition-colors cursor-pointer">
                Print Invoice
            </button>
            <button type="button" onclick="closeSaleDetailModal()" class="px-4 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-colors cursor-pointer">
                Close
            </button>
        </div>
    </div>
</div>

<script>
let currentSaleForPrint = null;

let currentCustomDetailsLines = [];

function openSaleDetailModal(sale) {
    const customWrap = document.getElementById('modalCustomDetailsWrap');
    currentCustomDetailsLines = [];
    if (customWrap) {
        const notes = sale.notes || '';
        const match = notes.match(/\[CUSTOM_DETAILS\]([\s\S]*?)\[\/CUSTOM_DETAILS\]/);
        if (match && match[1].trim()) {
            currentCustomDetailsLines = match[1].split(' | ').map(l => l.trim()).filter(Boolean);
            // Hidden for now: uncomment to re-enable View Product Details button
            // customWrap.classList.remove('hidden');
            customWrap.classList.add('hidden');
        } else {
            customWrap.classList.add('hidden');
        }
    }
    currentSaleForPrint = sale;
    const grandTotal = Number(sale.grand_total || 0);
    const paidAmount = Number(sale.paid_amount ?? sale.grand_total ?? 0);
    const saleDateText = sale.sale_date ? new Date(sale.sale_date).toLocaleString() : '';

    document.getElementById('modalInvoiceTitle').textContent = 'Invoice Details';
    document.getElementById('modalInvoiceMeta').textContent = `Invoice: ${sale.invoice_number || ''}${saleDateText ? ' • ' + saleDateText : ''}`;

    const badge = document.getElementById('modalPaymentStatusBadge');
    const status = String(sale.payment_status || (paidAmount >= grandTotal ? 'paid' : (paidAmount > 0 ? 'partial' : 'unpaid'))).toUpperCase();
    badge.textContent = status;
    if (status === 'PAID') {
        badge.className = 'inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200';
    } else if (status === 'PARTIAL') {
        badge.className = 'inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-amber-50 text-amber-700 border border-amber-200';
    } else {
        badge.className = 'inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-rose-50 text-rose-700 border border-rose-200';
    }

    const customerPhone = sale.customer && sale.customer.phone_number ? ` (${sale.customer.phone_number})` : '';
    document.getElementById('modalCustomer').textContent = (sale.customer_name || 'Walk In Customer') + customerPhone;
    const isOnline = sale.customer_type === 'online' || String(sale.customer_name || '').toLowerCase() === 'online customer';
    const custTypeEl = document.getElementById('modalCustomerType');
    custTypeEl.textContent = isOnline ? 'Online' : 'Walk In';
    custTypeEl.className = isOnline
        ? 'inline-block mt-1 px-1.5 py-0.5 rounded text-[10px] font-semibold bg-blue-50 text-blue-700'
        : 'inline-block mt-1 px-1.5 py-0.5 rounded text-[10px] font-semibold bg-slate-200/70 text-slate-600';

    document.getElementById('modalSalesPerson').textContent = sale.sales_person
        ? `${sale.sales_person.name}${sale.sales_person.sales_person_code ? ' (' + sale.sales_person.sales_person_code + ')' : ''}`
        : '-';
    document.getElementById('modalCreator').textContent = sale.store
        ? sale.store.name
        : (sale.creator ? sale.creator.name : '-');

    document.getElementById('modalPaymentMethod').textContent = (sale.payment_method || 'cash').toUpperCase();
    const splitListWrap = document.getElementById('modalSplitListWrap');
    const splitList = document.getElementById('modalSplitList');
    splitList.innerHTML = '';
    if (sale.payment_method === 'split' && Array.isArray(sale.payment_details) && sale.payment_details.length > 0) {
        sale.payment_details.forEach(d => {
            const row = document.createElement('div');
            row.className = 'flex items-center justify-between text-xs';
            row.innerHTML = `
                <span class="uppercase font-semibold text-slate-600">${escapeHtml(d.method || 'cash')}</span>
                <span class="font-bold text-slate-800">${formatRs(d.amount)}</span>
            `;
            splitList.appendChild(row);
        });
        splitListWrap.classList.remove('hidden');
    } else {
        splitListWrap.classList.add('hidden');
    }

    const tbody = document.getElementById('modalItemsBody');
    tbody.innerHTML = '';
    const items = Array.isArray(sale.items) ? sale.items : [];
    if (items.length === 0) {
        tbody.innerHTML = '<tr><td colspan="4" class="py-4 text-center text-slate-400">No items found.</td></tr>';
    } else {
        items.forEach(item => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td class="py-2 px-3 font-medium text-slate-800">${escapeHtml(item.product_name || 'Item')}</td>
                <td class="py-2 px-3 text-center text-slate-700">${Number(item.quantity || 0)}</td>
                <td class="py-2 px-3 text-right text-slate-600">${formatRs(item.unit_price)}</td>
                <td class="py-2 px-3 text-right font-semibold text-slate-900">${formatRs(item.subtotal)}</td>
            `;
            tbody.appendChild(tr);
        });
    }

    document.getElementById('modalSubtotal').textContent = formatRs(sale.subtotal);
    document.getElementById('modalTax').textContent = formatRs(sale.tax_amount);
    document.getElementById('modalDiscount').textContent = formatRs(sale.discount_amount);
    document.getElementById('modalShipping').textContent = formatRs(sale.shipping_cost);
    document.getElementById('modalGrandTotal').textContent = formatRs(grandTotal);
    document.getElementById('modalPaymentGrandTotal').textContent = formatRs(grandTotal);
    document.getElementById('modalSummaryPaid').textContent = formatRs(paidAmount);

    const diffLabel = document.getElementById('modalSummaryDiffLabel');
    const diffValue = document.getElementById('modalSummaryDiffValue');
    const diff = paidAmount - grandTotal;
    if (diff < -0.009) {
        diffLabel.textContent = 'Balance Due';
        diffValue.textContent = formatRs(Math.abs(diff));
        diffValue.className = 'font-bold text-amber-600';
    } else if (diff > 0.009) {
        diffLabel.textContent = 'Change';
        diffValue.textContent = formatRs(diff);
        diffValue.className = 'font-bold text-emerald-600';
    } else {
        diffLabel.textContent = 'Balance Due';
        diffValue.textContent = formatRs(0);
        diffValue.className = 'font-bold text-emerald-600';
    }

    const notesWrapper = document.getElementById('modalNotesWrapper');
    const notesEl = document.getElementById('modalNotes');
    const cleanNotes = String(sale.notes || '')
        .replace(/\[CUSTOM_DETAILS\][\s\S]*?\[\/CUSTOM_DETAILS\]/g, '')
        .trim();
    if (cleanNotes !== '' && cleanNotes.toLowerCase() !== 'null') {
        notesEl.textContent = cleanNotes;
        notesWrapper.classList.remove('hidden');
        notesWrapper.style.display = 'block';
    } else {
        notesEl.textContent = '';
        notesWrapper.classList.add('hidden');
        notesWrapper.style.display = 'none';
    }

    const modal = document.getElementById('saleDetailModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeSaleDetailModal() {
    const modal = document.getElementById('saleDetailModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function printSaleInvoice() {
    if (!currentSaleForPrint || !currentSaleForPrint.id) return;
    window.open(`{{ url('/pos/receipt') }}/${currentSaleForPrint.id}?autoprint=1`, 'pos_receipt', 'width=420,height=650');
    return;
    const sale = currentSaleForPrint;
    const itemsHtml = (sale.items || []).map(item => `
        <tr>
            <td style="padding:4px 0;">${item.product_name || 'Item'}</td>
            <td style="text-align:center;padding:4px 0;">${item.quantity || 0}</td>
            <td style="text-align:right;padding:4px 0;">Rs ${Number(item.unit_price || 0).toFixed(2)}</td>
            <td style="text-align:right;padding:4px 0;">Rs ${Number(item.subtotal || 0).toFixed(2)}</td>
        </tr>
    `).join('');

    const win = window.open('', '_blank', 'width=420,height=650');
    win.document.title = 'Invoice ' + (sale.invoice_number || '');
    win.document.body.innerHTML = `
        <style>
            body { font-family: Arial, sans-serif; font-size: 12px; color: #111; padding: 16px; }
            h2 { margin: 0 0 4px; font-size: 16px; text-align: center; }
            .meta { font-size: 11px; color: #555; margin-bottom: 12px; border-bottom: 1px dashed #ccc; padding-bottom: 8px; }
            table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
            th { text-align: left; border-bottom: 1px solid #ccc; padding: 4px 0; font-size: 11px; }
            .totals { border-top: 1px dashed #ccc; padding-top: 8px; }
            .totals div { display: flex; justify-content: space-between; margin-bottom: 3px; }
            .grand { font-weight: bold; font-size: 14px; border-top: 1px solid #ccc; padding-top: 4px; margin-top: 4px; }
        </style>
        <h2>INVOICE</h2>
        <div class="meta">
            <div><strong>Invoice #:</strong> ${sale.invoice_number || ''}</div>
            <div><strong>Date:</strong> ${sale.sale_date ? new Date(sale.sale_date).toLocaleString() : ''}</div>
            <div><strong>Customer:</strong> ${sale.customer_name || 'Walk In Customer'}</div>
            <div><strong>Payment:</strong> ${(sale.payment_method || 'cash').toUpperCase()}</div>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th style="text-align:center;">Qty</th>
                    <th style="text-align:right;">Price</th>
                    <th style="text-align:right;">Total</th>
                </tr>
            </thead>
            <tbody>${itemsHtml}</tbody>
        </table>
        <div class="totals">
            <div><span>Subtotal:</span><span>Rs ${Number(sale.subtotal || 0).toFixed(2)}</span></div>
            <div><span>Tax:</span><span>Rs ${Number(sale.tax_amount || 0).toFixed(2)}</span></div>
            <div><span>Discount:</span><span>Rs ${Number(sale.discount_amount || 0).toFixed(2)}</span></div>
            <div><span>Shipping:</span><span>Rs ${Number(sale.shipping_cost || 0).toFixed(2)}</span></div>
            <div class="grand"><span>Grand Total:</span><span>Rs ${Number(sale.grand_total || 0).toFixed(2)}</span></div>
        </div>
    `;
    win.focus();
    setTimeout(() => win.print(), 200);
}
</script>
            </div>
        </main>
    </div>
    <div id="customProductDetailsModal" class="fixed inset-0 z-[60] hidden bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full border border-slate-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900">Product Details</h3>
                    <p class="text-[11px] text-slate-500">Ingredients and quantities used</p>
                </div>
                <button type="button" onclick="closeCustomProductDetailsModal()" class="text-slate-400 hover:text-slate-600 text-base cursor-pointer">✕</button>
            </div>
            <div id="customProductDetailsBody" class="p-5 max-h-[65vh] overflow-y-auto space-y-4"></div>
            <div class="px-5 py-3 bg-slate-50 border-t border-slate-100 flex justify-end">
                <button type="button" onclick="closeCustomProductDetailsModal()" class="px-4 py-2 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold cursor-pointer">Close</button>
            </div>
        </div>
    </div>
    <script>
        function openCustomProductDetailsModal() {
            const body = document.getElementById('customProductDetailsBody');
            body.innerHTML = '';
            currentCustomDetailsLines.forEach(line => {
                const splitIdx = line.indexOf(' => ');
                const title = splitIdx !== -1 ? line.slice(0, splitIdx) : 'Custom Perfume';
                const rest = splitIdx !== -1 ? line.slice(splitIdx + 4) : line;
                const items = rest.split(', ').map(s => s.trim()).filter(Boolean);

                const rows = items.map(it => {
                    const colIdx = it.lastIndexOf(': ');
                    const name = colIdx !== -1 ? it.slice(0, colIdx) : it;
                    const qty = colIdx !== -1 ? it.slice(colIdx + 2) : '—';
                    return `<tr class="border-b border-slate-100 last:border-0">
                        <td class="py-2 px-3 font-medium text-slate-800">${name}</td>
                        <td class="py-2 px-3 text-right font-bold text-emerald-700">${qty}</td>
                    </tr>`;
                }).join('');

                const card = document.createElement('div');
                card.className = 'rounded-xl border border-slate-200 overflow-hidden';
                card.innerHTML = `
                    <div class="px-3.5 py-2 bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-900">${title}</div>
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="text-[10px] uppercase text-slate-400 border-b border-slate-100">
                                <th class="py-1.5 px-3">Ingredient / Item</th>
                                <th class="py-1.5 px-3 text-right">Quantity Used</th>
                            </tr>
                        </thead>
                        <tbody>${rows}</tbody>
                    </table>
                `;
                body.appendChild(card);
            });
            document.getElementById('customProductDetailsModal').classList.remove('hidden');
        }
        function closeCustomProductDetailsModal() {
            document.getElementById('customProductDetailsModal').classList.add('hidden');
        }
    </script>

    <!-- Edit Payment Modal -->
    <div id="editPaymentModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-4xl overflow-hidden flex flex-col max-h-[90vh]">
            <!-- Modal Header -->
            <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between bg-slate-50 shrink-0">
                <div class="flex items-center gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-sm font-bold text-slate-900">Edit Payment Details</h3>
                            <span id="editPaymentStatusBadge" class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">PAID</span>
                        </div>
                        <p class="text-[11px] text-slate-500 mt-0.5" id="editPaymentInvoiceLabel"></p>
                    </div>
                </div>
                <button type="button" onclick="closeEditPaymentModal()" class="w-7 h-7 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-200/60 transition-colors cursor-pointer">✕</button>
            </div>

            <!-- Modal Body -->
            <form id="editPaymentForm" method="POST" class="flex flex-col flex-1 min-h-0">
                @csrf
                @method('PUT')
                <div class="p-5 overflow-y-auto flex-1 grid grid-cols-1 lg:grid-cols-12 gap-5 text-xs">
                    <!-- Left: Full Invoice Details (Read-Only) -->
                    <div class="lg:col-span-7 space-y-4">
                        <div class="flex items-center justify-between">
                            <h4 class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Invoice Details</h4>
                            <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-500 text-[10px] font-semibold">Read Only</span>
                        </div>

                        <!-- Party & Meta Info -->
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 bg-slate-50 p-3.5 rounded-xl border border-slate-200/80">
                            <div>
                                <span class="text-[10px] text-slate-400 uppercase font-bold block">Customer</span>
                                <p class="font-semibold text-slate-800 mt-0.5" id="editModalCustomer">-</p>
                                <span id="editModalCustomerType" class="inline-block mt-1 px-1.5 py-0.5 rounded text-[10px] font-semibold bg-slate-200/70 text-slate-600">Walk In</span>
                            </div>
                            <div>
                                <span class="text-[10px] text-slate-400 uppercase font-bold block">Sales Person</span>
                                <p class="font-semibold text-slate-800 mt-0.5" id="editModalSalesPerson">-</p>
                            </div>
                            <div>
                                <span class="text-[10px] text-slate-400 uppercase font-bold block">Store</span>
                                <p class="font-semibold text-slate-800 mt-0.5" id="editModalCreator">-</p>
                            </div>
                        </div>

                        <!-- Items Table -->
                        <div class="border border-slate-200 rounded-xl overflow-hidden">
                            <div class="overflow-x-auto max-h-56 overflow-y-auto">
                                <table class="w-full text-left border-collapse">
                                    <thead class="bg-slate-100 text-[10px] uppercase text-slate-600 sticky top-0">
                                        <tr>
                                            <th class="py-2 px-3">Product</th>
                                            <th class="py-2 px-3 text-center">Qty</th>
                                            <th class="py-2 px-3 text-right">Price</th>
                                            <th class="py-2 px-3 text-right">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody id="editModalItemsBody" class="divide-y divide-slate-100 bg-white"></tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Totals Breakdown -->
                        <div class="bg-slate-50 rounded-xl border border-slate-200/80 p-3.5 space-y-1.5">
                            <div class="flex justify-between text-slate-600">
                                <span>Subtotal</span>
                                <span class="font-semibold text-slate-800" id="editModalSubtotal">Rs 0.00</span>
                            </div>
                            <div class="flex justify-between text-slate-600">
                                <span>Tax</span>
                                <span class="font-semibold text-slate-800" id="editModalTax">Rs 0.00</span>
                            </div>
                            <div class="flex justify-between text-slate-600">
                                <span>Discount</span>
                                <span class="font-semibold text-slate-800" id="editModalDiscount">Rs 0.00</span>
                            </div>
                            <div class="flex justify-between text-slate-600">
                                <span>Shipping</span>
                                <span class="font-semibold text-slate-800" id="editModalShipping">Rs 0.00</span>
                            </div>
                            <div class="flex justify-between pt-2 border-t border-slate-200 text-sm font-bold text-slate-900">
                                <span>Grand Total</span>
                                <span id="editModalGrandTotal">Rs 0.00</span>
                            </div>
                        </div>

                        <!-- Notes (if any) -->
                        <div id="editModalNotesWrap" class="hidden">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Note</span>
                            <p id="editModalNotes" class="text-xs text-slate-700 bg-slate-50 border border-slate-200/80 rounded-xl px-3 py-2 whitespace-pre-line"></p>
                        </div>
                    </div>

                    <!-- Right: Editable Payment Details -->
                    <div class="lg:col-span-5">
                        <div class="bg-blue-50/40 rounded-xl border border-blue-200/80 p-4 space-y-4 sticky top-0">
                            <div class="flex items-center justify-between pb-2.5 border-b border-blue-100">
                                <h4 class="text-xs font-bold text-slate-900">Payment Details</h4>
                                <span class="px-2 py-0.5 rounded bg-blue-100 text-blue-700 text-[10px] font-bold uppercase">Editable</span>
                            </div>

                            <div class="flex items-center justify-between bg-white px-3.5 py-2.5 rounded-lg border border-slate-200">
                                <span class="font-semibold text-slate-600">Grand Total</span>
                                <span class="text-sm font-extrabold text-slate-900" id="editPaymentGrandTotal">Rs 0.00</span>
                            </div>

                            <div>
                                <label for="editPaymentMethod" class="block font-semibold text-slate-700 mb-1.5">Payment Method</label>
                                <select name="payment_method" id="editPaymentMethod" onchange="toggleEditSplitSection()" class="w-full h-9 px-3 rounded-lg border border-slate-300 bg-white focus:outline-none focus:border-blue-500">
                                    <option value="cash">Cash</option>
                                    <option value="upi">UPI</option>
                                    <option value="card">Card</option>
                                    <option value="bank">Bank</option>
                                    <option value="split">Split</option>
                                </select>
                            </div>

                            <div id="editSinglePaidWrap">
                                <label for="editPaidAmount" class="block font-semibold text-slate-700 mb-1.5">Paid Amount (Rs)</label>
                                <input type="number" name="paid_amount" id="editPaidAmount" min="0" step="0.01" oninput="updateEditPaymentSummary()" class="w-full h-9 px-3 rounded-lg border border-slate-300 bg-white focus:outline-none focus:border-blue-500">
                            </div>

                            <div id="editSplitWrap" class="hidden space-y-2.5">
                                <div class="flex items-center justify-between">
                                    <label class="font-semibold text-slate-700">Split Payments</label>
                                    <button type="button" onclick="addEditSplitRow()" class="px-2.5 py-1 rounded-md bg-blue-100 hover:bg-blue-200/70 text-blue-700 text-[11px] font-semibold transition-colors cursor-pointer">+ Add Split</button>
                                </div>
                                <div id="editSplitRows" class="space-y-2"></div>
                            </div>

                            <!-- Live Payment Summary -->
                            <div class="bg-white rounded-lg border border-slate-200 p-3 space-y-1.5">
                                <div class="flex items-center justify-between text-slate-600">
                                    <span>Total Paid</span>
                                    <span class="font-bold text-slate-900" id="editSummaryPaid">Rs 0.00</span>
                                </div>
                                <div class="flex items-center justify-between text-slate-600">
                                    <span id="editSummaryDiffLabel">Balance Due</span>
                                    <span class="font-bold text-slate-900" id="editSummaryDiffValue">Rs 0.00</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="px-5 py-3.5 border-t border-slate-200 bg-slate-50 flex items-center justify-end gap-2 shrink-0">
                    <button type="button" onclick="closeEditPaymentModal()" class="px-4 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-xs font-semibold hover:bg-slate-50 transition-colors cursor-pointer">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-semibold transition-colors cursor-pointer">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let editSplitIdx = 0;
        let currentEditGrandTotal = 0;

        function formatRs(amount) {
            return 'Rs ' + Number(amount || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        function escapeHtml(str) {
            const div = document.createElement('div');
            div.textContent = str ?? '';
            return div.innerHTML;
        }

        function openEditPaymentModal(sale) {
            const form = document.getElementById('editPaymentForm');
            form.action = `{{ route('admin.sales.update-payment', '__ID__') }}`.replace('__ID__', sale.id);

            currentEditGrandTotal = Number(sale.grand_total || 0);
            const saleDateText = sale.sale_date ? new Date(sale.sale_date).toLocaleString() : '';
            document.getElementById('editPaymentInvoiceLabel').textContent = `Invoice: ${sale.invoice_number || ''}${saleDateText ? ' • ' + saleDateText : ''}`;

            // Left column: Full Invoice Details (read-only)
            const customerPhone = sale.customer && sale.customer.phone_number ? ` (${sale.customer.phone_number})` : '';
            document.getElementById('editModalCustomer').textContent = (sale.customer_name || 'Walk In Customer') + customerPhone;
            const isOnline = sale.customer_type === 'online' || String(sale.customer_name || '').toLowerCase() === 'online customer';
            const custTypeEl = document.getElementById('editModalCustomerType');
            custTypeEl.textContent = isOnline ? 'Online' : 'Walk In';
            custTypeEl.className = isOnline
                ? 'inline-block mt-1 px-1.5 py-0.5 rounded text-[10px] font-semibold bg-blue-50 text-blue-700'
                : 'inline-block mt-1 px-1.5 py-0.5 rounded text-[10px] font-semibold bg-slate-200/70 text-slate-600';

            document.getElementById('editModalSalesPerson').textContent = sale.sales_person
                ? `${sale.sales_person.name}${sale.sales_person.sales_person_code ? ' (' + sale.sales_person.sales_person_code + ')' : ''}`
                : '-';
            document.getElementById('editModalCreator').textContent = sale.store
                ? sale.store.name
                : (sale.creator ? sale.creator.name : '-');

            const itemsBody = document.getElementById('editModalItemsBody');
            itemsBody.innerHTML = '';
            const items = Array.isArray(sale.items) ? sale.items : [];
            if (items.length === 0) {
                itemsBody.innerHTML = '<tr><td colspan="4" class="py-4 text-center text-slate-400">No items found.</td></tr>';
            } else {
                items.forEach(item => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td class="py-2 px-3 font-medium text-slate-800">${escapeHtml(item.product_name || 'Item')}</td>
                        <td class="py-2 px-3 text-center text-slate-700">${Number(item.quantity || 0)}</td>
                        <td class="py-2 px-3 text-right text-slate-600">${formatRs(item.unit_price)}</td>
                        <td class="py-2 px-3 text-right font-semibold text-slate-900">${formatRs(item.subtotal)}</td>
                    `;
                    itemsBody.appendChild(tr);
                });
            }

            document.getElementById('editModalSubtotal').textContent = formatRs(sale.subtotal);
            document.getElementById('editModalTax').textContent = formatRs(sale.tax_amount);
            document.getElementById('editModalDiscount').textContent = formatRs(sale.discount_amount);
            document.getElementById('editModalShipping').textContent = formatRs(sale.shipping_cost);
            document.getElementById('editModalGrandTotal').textContent = formatRs(currentEditGrandTotal);
            document.getElementById('editPaymentGrandTotal').textContent = formatRs(currentEditGrandTotal);

            const cleanNotes = String(sale.notes || '')
                .replace(/\[CUSTOM_DETAILS\][\s\S]*?\[\/CUSTOM_DETAILS\]/g, '')
                .trim();
            const notesWrap = document.getElementById('editModalNotesWrap');
            const notesEl = document.getElementById('editModalNotes');
            if (cleanNotes !== '' && cleanNotes.toLowerCase() !== 'null') {
                notesEl.textContent = cleanNotes;
                notesWrap.classList.remove('hidden');
            } else {
                notesEl.textContent = '';
                notesWrap.classList.add('hidden');
            }

            // Right column: Editable Payment Details
            document.getElementById('editPaymentMethod').value = sale.payment_method || 'cash';
            document.getElementById('editPaidAmount').value = Number(sale.paid_amount ?? sale.grand_total ?? 0).toFixed(2);

            const splitContainer = document.getElementById('editSplitRows');
            splitContainer.innerHTML = '';
            editSplitIdx = 0;

            if (sale.payment_method === 'split' && Array.isArray(sale.payment_details) && sale.payment_details.length > 0) {
                sale.payment_details.forEach(d => addEditSplitRow(d.method || 'cash', d.amount || 0));
            } else {
                addEditSplitRow('cash', Number(sale.grand_total || 0).toFixed(2));
            }

            toggleEditSplitSection();
            document.getElementById('editPaymentModal').classList.remove('hidden');
        }

        function closeEditPaymentModal() {
            document.getElementById('editPaymentModal').classList.add('hidden');
        }

        function toggleEditSplitSection() {
            const method = document.getElementById('editPaymentMethod').value;
            const isSplit = method === 'split';
            document.getElementById('editSinglePaidWrap').classList.toggle('hidden', isSplit);
            document.getElementById('editSplitWrap').classList.toggle('hidden', !isSplit);
            updateEditPaymentSummary();
        }

        function addEditSplitRow(method = 'cash', amount = '') {
            const container = document.getElementById('editSplitRows');
            const idx = editSplitIdx++;
            const row = document.createElement('div');
            row.className = 'flex items-center gap-2';
            row.innerHTML = `
                <select name="payment_details[${idx}][method]" class="flex-1 h-9 px-2.5 rounded-lg border border-slate-300 bg-white text-xs focus:outline-none focus:border-blue-500">
                    <option value="cash" ${method === 'cash' ? 'selected' : ''}>Cash</option>
                    <option value="upi" ${method === 'upi' ? 'selected' : ''}>UPI</option>
                    <option value="card" ${method === 'card' ? 'selected' : ''}>Card</option>
                    <option value="bank" ${method === 'bank' ? 'selected' : ''}>Bank</option>
                </select>
                <input type="number" name="payment_details[${idx}][amount]" min="0" step="0.01" value="${amount}" oninput="updateEditPaymentSummary()" placeholder="Amount" class="edit-split-amount w-28 h-9 px-2.5 rounded-lg border border-slate-300 bg-white text-xs focus:outline-none focus:border-blue-500">
                <button type="button" onclick="this.parentElement.remove(); updateEditPaymentSummary();" class="w-8 h-9 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 font-bold cursor-pointer">×</button>
            `;
            container.appendChild(row);
            updateEditPaymentSummary();
        }

        function updateEditPaymentSummary() {
            const method = document.getElementById('editPaymentMethod').value;
            let totalPaid = 0;
            if (method === 'split') {
                document.querySelectorAll('#editSplitRows .edit-split-amount').forEach(inp => {
                    totalPaid += Math.max(0, Number(inp.value || 0));
                });
            } else {
                totalPaid = Math.max(0, Number(document.getElementById('editPaidAmount').value || 0));
            }

            document.getElementById('editSummaryPaid').textContent = formatRs(totalPaid);

            const diffLabel = document.getElementById('editSummaryDiffLabel');
            const diffValue = document.getElementById('editSummaryDiffValue');
            const badge = document.getElementById('editPaymentStatusBadge');

            const diff = totalPaid - currentEditGrandTotal;
            if (diff < -0.009) {
                diffLabel.textContent = 'Balance Due';
                diffValue.textContent = formatRs(Math.abs(diff));
                diffValue.className = 'font-bold text-amber-600';
            } else if (diff > 0.009) {
                diffLabel.textContent = 'Change';
                diffValue.textContent = formatRs(diff);
                diffValue.className = 'font-bold text-emerald-600';
            } else {
                diffLabel.textContent = 'Balance Due';
                diffValue.textContent = formatRs(0);
                diffValue.className = 'font-bold text-emerald-600';
            }

            if (totalPaid >= currentEditGrandTotal) {
                badge.textContent = 'PAID';
                badge.className = 'inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200';
            } else if (totalPaid > 0) {
                badge.textContent = 'PARTIAL';
                badge.className = 'inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-amber-50 text-amber-700 border border-amber-200';
            } else {
                badge.textContent = 'UNPAID';
                badge.className = 'inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-rose-50 text-rose-700 border border-rose-200';
            }
        }
    </script>
</body>
</html>
