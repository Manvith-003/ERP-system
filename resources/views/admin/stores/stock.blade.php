<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $store->name }} - Store Stock</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .h-4\.5 { height: 1.125rem; }
        .w-4\.5 { width: 1.125rem; }
        .sidebar-item { color: #94a3b8; transition: all 0.15s ease; }
        .sidebar-item:hover { color: #ffffff; background: rgba(255, 255, 255, 0.08); }
        .sidebar-item.active { color: #ffffff; background: linear-gradient(90deg, #2563eb 0%, #1d4ed8 100%); box-shadow: 0 2px 6px rgba(37, 99, 235, 0.3); }
    </style>
</head>
<body class="bg-slate-50 text-slate-900">
    <div class="h-screen overflow-hidden flex">
        @include('admin.sidebar')

        <main class="flex-1 min-w-0 flex flex-col overflow-y-auto">
            <div class="p-6 max-w-7xl w-full mx-auto space-y-6">
                <!-- Header -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <a href="{{ route('admin.stores.index') }}"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold shadow-xs transition-colors">
                            ← BACK
                        </a>
                        <div>
                            <h1 class="text-xl font-extrabold text-slate-900">{{ $store->name }} — Stock</h1>
                            <p class="text-xs text-slate-500">Remaining bulk/material stock available at this store ({{ $store->code }}).</p>
                        </div>
                    </div>

                    <form method="GET" action="{{ route('admin.stores.stock', $store->id) }}" class="flex items-center">
                        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Name / SKU..."
                            class="h-9 w-52 px-3 text-xs rounded-l-lg border border-slate-300 bg-white text-slate-700 focus:outline-none focus:border-blue-500">
                        <button type="submit"
                            class="h-9 px-4 bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-semibold rounded-r-lg transition-colors cursor-pointer">
                            Search
                        </button>
                    </form>
                </div>

                <!-- Card Grid -->
                @if ($stocks->isEmpty())
                    <div class="bg-white rounded-xl border border-slate-200 p-10 text-center">
                        <p class="text-sm font-semibold text-slate-600">No stock items found for this store.</p>
                        @if (!empty($search))
                            <a href="{{ route('admin.stores.stock', $store->id) }}" class="inline-block mt-2 text-xs font-semibold text-blue-600 hover:underline">Clear search</a>
                        @endif
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        @foreach ($stocks as $stock)
                            @php
                                $product = $stock->bulkProduct;
                                $unitShort = $product?->unit?->short_name ?? ($product?->type === 'oil' ? 'ml' : 'pc');
                                $qty = (float) $stock->quantity;
                                $isLow = $qty <= 0;
                            @endphp
                            <div class="bg-white rounded-xl border border-slate-200/90 p-4 shadow-2xs hover:shadow-sm transition-shadow flex flex-col justify-between gap-4">
                                <div>
                                    <div class="flex items-start justify-between gap-2">
                                        <h3 class="text-sm font-bold text-slate-900 leading-snug">
                                            {{ $product->name ?? 'Unknown Product' }}
                                        </h3>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $stock->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                            {{ $stock->is_active ? 'Enabled' : 'Disabled' }}
                                        </span>
                                    </div>
                                    <p class="text-[11px] text-slate-400 mt-0.5 font-mono">
                                        SKU: {{ $product->sku ?? '—' }}
                                    </p>
                                </div>

                                <div>
                                    <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">
                                        REMAINING
                                    </div>
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold {{ $isLow ? 'bg-rose-50 text-rose-700' : 'bg-emerald-50 text-emerald-700' }}">
                                        @if (strtolower($unitShort) === 'ml')
                                            {{ number_format($qty, 0) }} ml ({{ number_format($qty / 1000, 2) }} L)
                                        @else
                                            {{ number_format($qty, 0) }} {{ $unitShort }}
                                        @endif
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </main>
    </div>
</body>
</html>
