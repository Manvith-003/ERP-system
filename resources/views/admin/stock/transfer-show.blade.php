<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $transfer->invoice_number }} | Stock Transfer</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
        .sidebar-item { color: #94a3b8; background-color: transparent; transition: all 0.15s ease-in-out; cursor: pointer; }
        .sidebar-item:hover { color: #ffffff; background-color: rgba(255, 255, 255, 0.06); }
        .sidebar-item.active { color: #ffffff; background: linear-gradient(90deg, #2563eb 0%, #1d4ed8 100%); box-shadow: 0 2px 6px rgba(37, 99, 235, 0.3); }
        .sidebar-subitem { color: #94a3b8; transition: all 0.15s ease-in-out; }
        .sidebar-subitem:hover, .sidebar-subitem.active { color: #ffffff; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 min-h-full">
    <div class="min-h-screen flex">
        @include('admin.sidebar')

        <main class="flex-1 min-w-0 flex flex-col">
            <header class="h-14 bg-white border-b border-slate-200/80 px-6 flex items-center justify-end sticky top-0 z-20">
                <a href="{{ route('admin.pos') }}" class="inline-flex items-center gap-2 px-4 py-1.5 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold shadow-xs transition-colors">
                    POS
                </a>
            </header>

            <div class="p-6 max-w-7xl w-full mx-auto space-y-5">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <a href="{{ route('admin.stock-transfer') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold">
                            ← BACK
                        </a>
                        <div>
                            <h1 class="text-xl font-extrabold text-slate-900 font-mono">{{ $transfer->invoice_number }}</h1>
                            <p class="text-xs text-slate-500">
                                {{ $transfer->store?->name ? 'To: ' . $transfer->store->name . ' • ' : '' }}
                                {{ $transfer->transfer_date ? $transfer->transfer_date->format('d M Y, h:i A') : '—' }}
                            </p>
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
                                    <th class="py-3.5 px-5 text-right">Transferred</th>
                                    <th class="py-3.5 px-5 text-right">Received</th>
                                    <th class="py-3.5 px-5 text-right">Missing</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($transfer->items as $index => $item)
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="py-3.5 px-5 text-slate-500 font-medium">{{ $index + 1 }}</td>
                                        <td class="py-3.5 px-5">
                                            <div class="font-bold text-slate-900">{{ $item->bulkProduct->name ?? $item->product->name ?? '—' }}</div>
                                            @if($item->bulkProduct?->sku)
                                                <div class="text-[11px] text-slate-400 font-mono">SKU: {{ $item->bulkProduct->sku }}</div>
                                            @endif
                                        </td>
                                        @php
                                            $unit = $item->bulkProduct?->unit?->short_name ?? 'ml';
                                            $isMissing = $item->received_quantity !== null && (float) $item->received_quantity < (float) $item->quantity;
                                            $missingQty = $isMissing ? ((float) $item->quantity - (float) $item->received_quantity) : 0;
                                        @endphp
                                        <td class="py-3.5 px-5 text-right font-semibold text-slate-700">{{ number_format((float) $item->quantity, 0) }} {{ $unit }}</td>
                                        <td class="py-3.5 px-5 text-right font-bold {{ $isMissing ? 'text-rose-600' : ($item->received_quantity !== null ? 'text-emerald-700' : 'text-slate-400') }}">
                                            {{ $item->received_quantity !== null ? number_format((float) $item->received_quantity, 0) . ' ' . $unit : 'Pending' }}
                                        </td>
                                        <td class="py-3.5 px-5 text-right font-bold">
                                            @if($isMissing)
                                                <span class="px-2.5 py-1 rounded-full bg-rose-50 text-rose-600 border border-rose-200 text-[11px]">
                                                    -{{ number_format($missingQty, 0) }} {{ $unit }} Missing
                                                </span>
                                            @else
                                                <span class="text-slate-300">—</span>
                                            @endif
                                        </td>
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
