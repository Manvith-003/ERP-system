<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Store Stock | POS System</title>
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
            <header class="h-14 bg-white border-b border-slate-200/80 px-6 flex items-center justify-between sticky top-0 z-20">
                <div class="text-xs font-bold text-slate-700">{{ $store->name }} — Stock</div>
                <a href="{{ route('admin.pos') }}" class="inline-flex items-center gap-2 px-4 py-1.5 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold shadow-xs transition-colors">
                    POS
                </a>
            </header>

            <div class="p-6 max-w-7xl w-full mx-auto space-y-5">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-xl font-extrabold text-slate-900">Store Stock</h1>
                        <p class="text-xs text-slate-500">Accepted bulk stock available in {{ $store->name }}.</p>
                    </div>
                    <a href="{{ route('store.transferred-stock') }}" class="px-4 py-2 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold">
                        View Transferred Stock
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                    @forelse($stocks as $stock)
                        @php
                            $bp = $stock->bulkProduct;
                            $unitShort = $bp?->unit?->short_name;
                            $qtyFormatted = rtrim(rtrim(number_format((float) $stock->quantity, 2), '0'), '.');
                            $isEnabled = (bool) ($stock->is_active ?? true);
                        @endphp
                        <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs p-4 flex flex-col justify-between gap-4 hover:shadow-md transition-shadow">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <h3 class="text-sm font-bold text-slate-900">{{ $bp->name ?? '—' }}</h3>
                                    <p class="text-[11px] text-slate-400 font-mono mt-0.5">SKU: {{ $bp->sku ?? '—' }}</p>
                                </div>
                                <form action="{{ route('store.stock.toggle-status', $stock->id) }}" method="POST" class="inline-flex items-center">
                                    @csrf
                                    <button type="submit" title="{{ $isEnabled ? 'Click to Disable' : 'Click to Enable' }}" class="inline-flex items-center gap-1.5 cursor-pointer focus:outline-none">
                                        <span class="relative inline-flex h-5 w-9 shrink-0 items-center rounded-full transition-colors duration-200 {{ $isEnabled ? 'bg-emerald-500' : 'bg-slate-300' }}">
                                            <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow-xs transition-transform duration-200 {{ $isEnabled ? 'translate-x-4.5' : 'translate-x-0.5' }}"></span>
                                        </span>
                                    </button>
                                </form>
                            </div>

                            <div>
                                <div class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Remaining</div>
                                <span class="inline-block px-2.5 py-1 rounded-full text-xs font-bold {{ $stock->quantity > 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-600' }}">
                                    @if($unitShort && strtolower($unitShort) !== 'ml')
                                        {{ $qtyFormatted }} {{ $unitShort }}
                                    @else
                                        {{ $qtyFormatted }} ml ({{ number_format((float) $stock->quantity / 1000, 2) }} L)
                                    @endif
                                </span>
                            </div>

                            <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                                <span class="text-[11px] font-semibold {{ $isEnabled ? 'text-emerald-700' : 'text-slate-400' }}">
                                    {{ $isEnabled ? 'Enabled' : 'Disabled' }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full bg-white rounded-xl border border-slate-200/80 p-10 text-center text-xs text-slate-400">
                            No accepted stock yet. Accept incoming transfers in Transferred Stock.
                        </div>
                    @endforelse
                </div>
                @if($stocks->hasPages())
                    <div>{{ $stocks->links() }}</div>
                @endif
            </div>
        </main>
    </div>
</body>
</html>
