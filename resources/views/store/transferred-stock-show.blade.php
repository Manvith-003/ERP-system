<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $transfer->invoice_number }} | Transferred Stock</title>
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
                <div class="text-xs font-bold text-slate-700">{{ $store->name }} — Transferred Stock</div>
                <a href="{{ route('admin.pos') }}" class="inline-flex items-center gap-2 px-4 py-1.5 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold shadow-xs transition-colors">
                    POS
                </a>
            </header>

            <div class="p-6 max-w-7xl w-full mx-auto space-y-5">
                @if(session('success'))
                    <div class="p-3.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <a href="{{ route('store.transferred-stock') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold">
                            ← BACK
                        </a>
                        <div>
                            <h1 class="text-xl font-extrabold text-slate-900 font-mono">{{ $transfer->invoice_number }}</h1>
                            <p class="text-xs text-slate-500">{{ $transfer->transfer_date?->format('d M Y, h:i A') ?? '—' }}</p>
                        </div>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $transfer->status === 'completed' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                        {{ $transfer->status }}
                    </span>
                </div>

                <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="bg-[#2563eb] text-white text-[11px] font-bold uppercase tracking-wider">
                                    <th class="py-3.5 px-5 w-16">SL</th>
                                    <th class="py-3.5 px-5">Bulk Product</th>
                                    <th class="py-3.5 px-5 text-right">Transferred Qty</th>
                                    <th class="py-3.5 px-5 text-right">Amount Received</th>
                                    <th class="py-3.5 px-5 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($transfer->items as $index => $item)
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="py-3.5 px-5 text-slate-500 font-medium">{{ $index + 1 }}</td>
                                        <td class="py-3.5 px-5">
                                            <div class="font-bold text-slate-900">{{ $item->bulkProduct->name ?? '—' }}</div>
                                            <div class="text-[11px] text-slate-400 flex flex-wrap items-center gap-2 mt-0.5">
                                                @if($item->bulkProduct?->sku)
                                                    <span class="font-mono">SKU: {{ $item->bulkProduct->sku }}</span>
                                                @endif
                                                @if($item->bulkProduct?->category?->name)
                                                    <span>• {{ $item->bulkProduct->category->name }}</span>
                                                @endif
                                                @if($item->bulkProduct?->brand?->name)
                                                    <span>• {{ $item->bulkProduct->brand->name }}</span>
                                                @endif
                                            </div>
                                        </td>
                                        @php
                                            $unit = $item->bulkProduct?->unit?->short_name ?? 'ml';
                                        @endphp
                                        <td class="py-3.5 px-5 text-right font-semibold text-slate-700">{{ number_format((float) $item->quantity, 0) }} {{ $unit }}</td>
                                        @if($item->received_quantity === null)
                                            <td colspan="2" class="py-3.5 px-5 text-right">
                                                <form method="POST" action="{{ route('store.transferred-stock.item.accept', $item->id) }}" class="inline-flex items-center justify-end gap-2">
                                                    @csrf
                                                    <input
                                                        type="number"
                                                        name="received_quantity"
                                                        value=""
                                                        placeholder="Enter qty"
                                                        min="0"
                                                        step="0.01"
                                                        required
                                                        class="w-32 px-3 py-1.5 text-center text-xs rounded-lg border border-slate-300 focus:outline-none focus:border-blue-500 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none"
                                                    >
                                                    <button type="submit" class="px-4 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold cursor-pointer">
                                                        Accept
                                                    </button>
                                                </form>
                                            </td>
                                        @else
                                            <td class="py-3.5 px-5 text-right font-bold text-emerald-700">{{ number_format((float) $item->received_quantity, 0) }} {{ $unit }}</td>
                                            <td class="py-3.5 px-5 text-right">
                                                <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-bold">Accepted</span>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
