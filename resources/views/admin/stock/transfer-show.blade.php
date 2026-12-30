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
                                    <th class="py-3.5 px-5 text-right">Transferred Qty</th>
                                    <th class="py-3.5 px-5 text-center">Received Qty</th>
                                    <th class="py-3.5 px-5 text-center">Missing Stock</th>
                                    <th class="py-3.5 px-5 text-center">Damaged Stock</th>
                                    <th class="py-3.5 px-5 text-center">Item Image</th>
                                    <th class="py-3.5 px-5">Remark</th>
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
                                        <td class="py-3.5 px-5 text-center font-bold {{ $isMissing ? 'text-rose-600' : ($item->received_quantity !== null ? 'text-emerald-700' : 'text-slate-400') }}">
                                            {{ $item->received_quantity !== null ? number_format((float) $item->received_quantity, 0) . ' ' . $unit : 'Pending' }}
                                        </td>
                                        <td class="py-3.5 px-5 text-center font-semibold {{ (float) ($item->missing_quantity ?? 0) > 0 ? 'text-amber-600' : 'text-slate-400' }}">
                                            @if($item->received_quantity !== null)
                                                {{ number_format((float) ($item->missing_quantity ?? 0), 0) }} {{ $unit }}
                                            @else
                                                <span class="text-slate-300">—</span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-5 text-center font-semibold {{ (float) ($item->damaged_quantity ?? 0) > 0 ? 'text-rose-600' : 'text-slate-400' }}">
                                            @if($item->received_quantity !== null)
                                                {{ number_format((float) ($item->damaged_quantity ?? 0), 0) }} {{ $unit }}
                                            @else
                                                <span class="text-slate-300">—</span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-5 text-center">
                                            @if($item->received_image)
                                                <button type="button" onclick="openImageModal('{{ asset('storage/' . $item->received_image) }}', '{{ addslashes($item->bulkProduct->name ?? $item->product->name ?? 'Item Image') }}')" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 hover:bg-blue-100 text-[11px] font-semibold cursor-pointer">View Image</button>
                                            @else
                                                <span class="text-slate-300">—</span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-5">
                                            @if($item->remark)
                                                <button type="button" onclick="openViewRemarkModal({{ \Illuminate\Support\Js::from($item->remark) }}, {{ \Illuminate\Support\Js::from($item->bulkProduct->name ?? $item->product->name ?? 'Item') }})" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 hover:bg-slate-200 text-[11px] font-semibold cursor-pointer">View Remark</button>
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

    <div id="imagePreviewModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/70 backdrop-blur-xs p-4" onclick="if (event.target === this) closeImageModal()">
        <div class="bg-white rounded-2xl shadow-xl max-w-2xl w-full overflow-hidden">
            <div class="flex items-center justify-between px-5 py-3.5 border-b border-slate-200">
                <h3 id="imagePreviewTitle" class="text-sm font-bold text-slate-900">Item Image</h3>
                <button type="button" onclick="closeImageModal()" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-700 hover:bg-slate-100 cursor-pointer">✕</button>
            </div>
            <div class="p-4 bg-slate-50 flex items-center justify-center">
                <img id="imagePreviewImg" src="" alt="Item Image" class="max-h-[75vh] w-auto rounded-lg object-contain">
            </div>
        </div>
    </div>

    <div id="viewRemarkModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/70 backdrop-blur-xs p-4" onclick="if (event.target === this) closeViewRemarkModal()">
        <div class="bg-white rounded-2xl shadow-xl max-w-md w-full overflow-hidden">
            <div class="flex items-center justify-between px-5 py-3.5 border-b border-slate-200">
                <h3 id="viewRemarkTitle" class="text-sm font-bold text-slate-900">Remark</h3>
                <button type="button" onclick="closeViewRemarkModal()" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-700 hover:bg-slate-100 cursor-pointer">✕</button>
            </div>
            <div class="p-5">
                <p id="viewRemarkText" class="text-xs text-slate-700 leading-relaxed whitespace-pre-wrap bg-slate-50 border border-slate-200 rounded-xl p-3.5"></p>
            </div>
        </div>
    </div>

    <script>
        function openViewRemarkModal(remark, title) {
            document.getElementById('viewRemarkTitle').textContent = 'Remark — ' + (title || 'Item');
            document.getElementById('viewRemarkText').textContent = remark || '';
            const modal = document.getElementById('viewRemarkModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
        function closeViewRemarkModal() {
            const modal = document.getElementById('viewRemarkModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
        function openImageModal(src, title) {
            document.getElementById('imagePreviewImg').src = src;
            document.getElementById('imagePreviewTitle').textContent = title || 'Item Image';
            const modal = document.getElementById('imagePreviewModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
        function closeImageModal() {
            const modal = document.getElementById('imagePreviewModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.getElementById('imagePreviewImg').src = '';
        }
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeImageModal();
                closeViewRemarkModal();
            }
        });
    </script>
</body>
</html>
