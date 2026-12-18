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

                <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-[#2563eb] text-white text-[11px] font-bold uppercase tracking-wider">
                                    <th class="py-3.5 px-4 w-16">SL</th>
                                    <th class="py-3.5 px-4">Bulk Product</th>
                                    <th class="py-3.5 px-4">SKU</th>
                                    <th class="py-3.5 px-4 text-right">Available Quantity</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs">
                                @forelse($stocks as $index => $stock)
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="py-3.5 px-4 text-slate-500 font-medium">{{ $stocks->firstItem() + $index }}</td>
                                        <td class="py-3.5 px-4 font-bold text-slate-900">{{ $stock->bulkProduct->name ?? '—' }}</td>
                                        <td class="py-3.5 px-4 font-mono text-slate-500">{{ $stock->bulkProduct->sku ?? '—' }}</td>
                                        <td class="py-3.5 px-4 text-right">
                                            <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 font-bold">
                                                {{ number_format((float) $stock->quantity, 0) }} ml
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-10 text-center text-slate-400">No accepted stock yet. Accept incoming transfers in Transferred Stock.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($stocks->hasPages())
                        <div class="px-4 py-3 border-t border-slate-100">{{ $stocks->links() }}</div>
                    @endif
                </div>
            </div>
        </main>
    </div>
</body>
</html>
