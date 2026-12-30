<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Transferred Stock | POS System</title>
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

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h1 class="text-xl font-extrabold text-slate-900">Transferred Stock</h1>
                        <p class="text-xs text-slate-500">Click View on any transfer to inspect its items, enter the amount received, and accept.</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('store.stock-requests') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold shadow-xs transition-colors">
                            My Requests
                        </a>
                        <a href="{{ route('store.stock-requests.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold shadow-xs transition-colors">
                            + Request Stock
                        </a>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-[#2563eb] text-white text-[11px] font-bold uppercase tracking-wider">
                                    <th class="py-3.5 px-4 w-16">SL</th>
                                    <th class="py-3.5 px-4">Transfer #</th>
                                    <th class="py-3.5 px-4">Date</th>
                                    <th class="py-3.5 px-4 text-center">Items</th>
                                    <th class="py-3.5 px-4 text-center">Status</th>
                                    <th class="py-3.5 px-4 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs">
                                @forelse($transfers as $index => $transfer)
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="py-3.5 px-4 text-slate-500 font-medium">{{ $transfers->firstItem() + $index }}</td>
                                        <td class="py-3.5 px-4 font-mono font-bold text-slate-900">{{ $transfer->invoice_number }}</td>
                                        <td class="py-3.5 px-4 text-slate-500">{{ $transfer->transfer_date?->format('d M Y, h:i A') ?? '—' }}</td>
                                        <td class="py-3.5 px-4 text-center font-semibold text-slate-700">{{ $transfer->items->count() }}</td>
                                        <td class="py-3.5 px-4 text-center">
                                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold uppercase {{ $transfer->status === 'completed' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                                {{ $transfer->status }}
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-4 text-right">
                                            <a href="{{ route('store.transferred-stock.show', $transfer->id) }}" class="inline-flex items-center px-3.5 py-1.5 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-[11px] font-bold">
                                                View
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-10 text-center text-slate-400">No transferred stock found for this store.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($transfers->hasPages())
                        <div class="px-4 py-3 border-t border-slate-100">{{ $transfers->links() }}</div>
                    @endif
                </div>
            </div>
        </main>
    </div>

    <!-- Per-Transfer Items Modal -->
    @foreach($transfers as $transfer)
        <div id="transferModal-{{ $transfer->id }}" class="transfer-modal fixed inset-0 z-50 hidden bg-slate-900/40 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-xl shadow-xl max-w-3xl w-full border border-slate-200 overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 font-mono">{{ $transfer->invoice_number }}</h3>
                        <p class="text-[11px] text-slate-500">{{ $transfer->transfer_date?->format('d M Y, h:i A') ?? '—' }}</p>
                    </div>
                    <button type="button" onclick="closeTransferModal({{ $transfer->id }})" class="text-slate-400 hover:text-slate-600 text-base cursor-pointer">✕</button>
                </div>

                <div class="max-h-[70vh] overflow-y-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase text-slate-500">
                                <th class="py-3 px-5">Bulk Product</th>
                                <th class="py-3 px-5 text-right">Transferred</th>
                                <th class="py-3 px-5 text-right">Amount Received (ml)</th>
                                <th class="py-3 px-5 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($transfer->items as $item)
                                <tr>
                                    <td class="py-3 px-5">
                                        <div class="font-bold text-slate-900">{{ $item->bulkProduct->name ?? '—' }}</div>
                                        @if($item->bulkProduct?->sku)
                                            <div class="text-[11px] text-slate-400 font-mono">SKU: {{ $item->bulkProduct->sku }}</div>
                                        @endif
                                    </td>
                                    <td class="py-3 px-5 text-right font-semibold text-slate-700">{{ number_format((float) $item->quantity, 0) }} ml</td>
                                    @if($item->received_quantity === null)
                                        <td colspan="2" class="py-3 px-5 text-right">
                                            <form method="POST" action="{{ route('store.transferred-stock.item.accept', $item->id) }}" class="inline-flex items-center justify-end gap-2">
                                                @csrf
                                                <input
                                                    type="number"
                                                    name="received_quantity"
                                                    value="{{ (float) $item->quantity }}"
                                                    min="0"
                                                    step="0.01"
                                                    required
                                                    class="w-28 px-3 py-1.5 text-right text-xs rounded-lg border border-slate-300 focus:outline-none focus:border-blue-500"
                                                >
                                                <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold cursor-pointer">
                                                    Accept
                                                </button>
                                            </form>
                                        </td>
                                    @else
                                        <td class="py-3 px-5 text-right font-bold text-emerald-700">{{ number_format((float) $item->received_quantity, 0) }} ml</td>
                                        <td class="py-3 px-5 text-right">
                                            <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-bold">Accepted</span>
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-100 flex justify-end">
                    <button type="button" onclick="closeTransferModal({{ $transfer->id }})" class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100 cursor-pointer">
                        Close
                    </button>
                </div>
            </div>
        </div>
    @endforeach

    <script>
        function openTransferModal(id) {
            document.getElementById('transferModal-' + id).classList.remove('hidden');
        }
        function closeTransferModal(id) {
            document.getElementById('transferModal-' + id).classList.add('hidden');
        }
    </script>
</body>
</html>
