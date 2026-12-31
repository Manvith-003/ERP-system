<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $salesPerson->name }} | Sales Person Details</title>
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
            <div class="p-6 max-w-6xl w-full mx-auto space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <a href="{{ route('admin.sales-persons.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold">
                            ← BACK
                        </a>
                        <div>
                            <h1 class="text-xl font-extrabold text-slate-900">{{ $salesPerson->name }}</h1>
                            <p class="text-xs text-slate-500 font-mono">
                                {{ $salesPerson->sales_person_code }} • {{ $salesPerson->mobile }}
                                @if($salesPerson->store)
                                    • Store: {{ $salesPerson->store->name }}
                                @endif
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $salesPerson->status ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                            {{ $salesPerson->status ? 'Enabled' : 'Disabled' }}
                        </span>
                        <a href="{{ route('admin.sales-persons.edit', $salesPerson->id) }}" class="px-4 py-2 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold">
                            Edit
                        </a>
                    </div>
                </div>

                <!-- Quick Date Filters -->
                <div class="flex flex-wrap items-center justify-end gap-1.5">
                    @foreach([
                        'today' => 'Today',
                        'yesterday' => 'Yesterday',
                        'last_7_days' => 'Last 7 Days',
                    ] as $key => $label)
                        <a href="{{ route('admin.sales-persons.show', ['id' => $salesPerson->id, 'range' => $key]) }}"
                            class="px-3 py-1.5 rounded-lg text-xs font-semibold border transition-colors {{ ($range ?? 'today') === $key ? 'bg-[#0ea5e9] text-white border-[#0ea5e9]' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                    @include('admin.partials.year-month-filter', [
                        'action' => route('admin.sales-persons.show', $salesPerson->id),
                        'activeRange' => $range ?? 'today',
                        'selectedYear' => $selectedYear ?? null,
                        'selectedMonth' => $selectedMonth ?? null,
                        'availableYears' => $availableYears ?? [now()->year],
                    ])
                </div>

                <!-- Summary Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="bg-[#f7f7ff] rounded-2xl p-4 border border-[#e3e4ff] shadow-xs">
                        <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Sales</div>
                        <div class="text-2xl font-extrabold text-slate-900 mt-2">Rs {{ number_format($totalSales, 2) }}</div>
                        <div class="text-xs text-emerald-600 font-semibold mt-1">{{ $totalOrders }} orders</div>
                    </div>
                    <div class="bg-[#f4fcf6] rounded-2xl p-4 border border-[#dcf3e2] shadow-xs">
                        <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Incentive Rate</div>
                        <div class="text-2xl font-extrabold text-emerald-700 mt-2">{{ $incentivePercent }}%</div>
                        <div class="text-xs text-slate-500 mt-1">This month ({{ now()->format('M Y') }})</div>
                    </div>
                    <div class="bg-[#fffdf2] rounded-2xl p-4 border border-[#fdebb8] shadow-xs">
                        <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Earned Incentive</div>
                        <div class="text-2xl font-extrabold text-[#d97706] mt-2">Rs {{ number_format($incentiveAmount, 2) }}</div>
                        <div class="text-xs text-slate-500 mt-1">For {{ now()->format('M Y') }}</div>
                    </div>
                </div>

                <!-- Highest Sold & Highest Profited Product -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs flex items-center justify-between">
                        <div>
                            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Highest Sold Product</div>
                            <div class="text-base font-extrabold text-slate-900 mt-1">{{ $highestSoldProduct->product_name ?? '—' }}</div>
                            <div class="text-xs text-emerald-600 font-semibold mt-0.5">{{ $highestSoldProduct ? (int)$highestSoldProduct->total_qty . ' sold' : '0 sold' }}</div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-bold">Top Qty</span>
                    </div>
                    <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs flex items-center justify-between">
                        <div>
                            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Highest Profited Product</div>
                            <div class="text-base font-extrabold text-slate-900 mt-1">{{ $highestProfitedProduct->product_name ?? '—' }}</div>
                            <div class="text-xs text-[#4f46e5] font-semibold mt-0.5">{{ $highestProfitedProduct ? 'Rs ' . number_format((float)$highestProfitedProduct->estimated_profit, 2) : 'Rs 0.00' }}</div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-700 text-[11px] font-bold">Top Profit</span>
                    </div>
                </div>

                <!-- Target Sale & Incentives -->
                <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-slate-100">
                        <h2 class="text-sm font-bold text-slate-900">Target Sale &amp; Incentives</h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase text-slate-500">
                                    <th class="py-3 px-5">SL</th>
                                    <th class="py-3 px-5">Target Sale From (Rs)</th>
                                    <th class="py-3 px-5">Target Sale To (Rs)</th>
                                    <th class="py-3 px-5 text-right">Incentive (%)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($salesPerson->incentives ?? [] as $idx => $slab)
                                    <tr>
                                        <td class="py-3 px-5 text-slate-500">{{ $idx + 1 }}</td>
                                        <td class="py-3 px-5 font-semibold text-slate-800">Rs {{ number_format((float)($slab['target_from'] ?? 0), 2) }}</td>
                                        <td class="py-3 px-5 font-semibold text-slate-800">Rs {{ number_format((float)($slab['target_to'] ?? 0), 2) }}</td>
                                        <td class="py-3 px-5 text-right font-bold text-emerald-700">{{ $slab['incentive_percent'] ?? 0 }}%</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-6 text-center text-slate-400">No target incentive slabs configured.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Recent Sales -->
                <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-slate-100">
                        <h2 class="text-sm font-bold text-slate-900">Recent Sales</h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="bg-[#2563eb] text-white text-[11px] font-bold uppercase tracking-wider">
                                    <th class="py-3 px-5">Invoice #</th>
                                    <th class="py-3 px-5">Date &amp; Time</th>
                                    <th class="py-3 px-5">Customer</th>
                                    <th class="py-3 px-5 text-right">Grand Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($recentSales as $sale)
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="py-3 px-5 font-mono font-bold text-blue-600">{{ $sale->invoice_number }}</td>
                                        <td class="py-3 px-5 text-slate-500">{{ $sale->sale_date ? $sale->sale_date->format('d M Y, h:i A') : '—' }}</td>
                                        <td class="py-3 px-5 font-semibold text-slate-800">{{ $sale->customer_name ?? 'Walk In Customer' }}</td>
                                        <td class="py-3 px-5 text-right font-bold text-slate-900">Rs {{ number_format((float)$sale->grand_total, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-8 text-center text-slate-400">No sales recorded for this sales person yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
