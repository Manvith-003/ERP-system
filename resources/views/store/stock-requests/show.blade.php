<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $stockRequest->request_number }} | Stock Request</title>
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
                <div class="text-xs font-bold text-slate-700">{{ $store->name }} — Stock Request</div>
                <a href="{{ route('admin.pos') }}" class="inline-flex items-center gap-2 px-4 py-1.5 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold shadow-xs transition-colors">
                    POS
                </a>
            </header>

            <div class="p-6 max-w-5xl w-full mx-auto space-y-5">
                @php
                    $badge = match($stockRequest->status) {
                        'approved' => 'bg-blue-50 text-blue-700',
                        'transferred', 'fulfilled' => 'bg-emerald-50 text-emerald-700',
                        'rejected' => 'bg-rose-50 text-rose-700',
                        default => 'bg-amber-50 text-amber-700',
                    };
                @endphp

                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <a href="{{ route('store.stock-requests') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold">
                            ← BACK
                        </a>
                        <div>
                            <h1 class="text-xl font-extrabold text-slate-900 font-mono">{{ $stockRequest->request_number }}</h1>
                            <p class="text-xs text-slate-500">{{ $stockRequest->created_at?->format('d M Y, h:i A') }}</p>
                        </div>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $badge }}">{{ $stockRequest->status }}</span>
                </div>

                @if($stockRequest->notes || $stockRequest->admin_notes)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @if($stockRequest->notes)
                            <div class="bg-white rounded-xl border border-slate-200/80 p-4">
                                <div class="text-[11px] font-bold uppercase text-slate-400 mb-1">Store Notes</div>
                                <div class="text-xs text-slate-700">{{ $stockRequest->notes }}</div>
                            </div>
                        @endif
                        @if($stockRequest->admin_notes)
                            <div class="bg-white rounded-xl border border-slate-200/80 p-4">
                                <div class="text-[11px] font-bold uppercase text-slate-400 mb-1">Admin Notes</div>
                                <div class="text-xs text-slate-700">{{ $stockRequest->admin_notes }}</div>
                            </div>
                        @endif
                    </div>
                @endif

                <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-[#2563eb] text-white text-[11px] font-bold uppercase tracking-wider">
                                <th class="py-3.5 px-5 w-16">SL</th>
                                <th class="py-3.5 px-5">Bulk Product</th>
                                <th class="py-3.5 px-5 text-right">Requested Qty</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($stockRequest->items as $index => $item)
                                @php $unit = $item->bulkProduct?->unit?->short_name ?? 'unit'; @endphp
                                <tr class="hover:bg-slate-50/70">
                                    <td class="py-3.5 px-5 text-slate-500 font-medium">{{ $index + 1 }}</td>
                                    <td class="py-3.5 px-5">
                                        <div class="font-bold text-slate-900">{{ $item->bulkProduct->name ?? '—' }}</div>
                                        @if($item->bulkProduct?->sku)
                                            <div class="text-[11px] text-slate-400 font-mono">SKU: {{ $item->bulkProduct->sku }}</div>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-5 text-right font-bold text-slate-800">{{ number_format((float) $item->quantity, 0) }} {{ $unit }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
