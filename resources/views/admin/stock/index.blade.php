<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Stock Overview | POS System</title>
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
        .sidebar-item:hover { color: #ffffff !important; background-color: rgba(255, 255, 255, 0.08) !important; }
        .sidebar-item.active { background-color: #2563eb !important; color: #ffffff !important; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35); }
        .sidebar-subitem { color: #94a3b8; background-color: transparent; transition: all 0.15s ease-in-out; }
        .sidebar-subitem:hover { color: #ffffff !important; background-color: rgba(255, 255, 255, 0.07) !important; }
        .sidebar-subitem.active { background-color: #2563eb !important; color: #ffffff !important; font-weight: 600; }
    </style>
</head>
<body class="h-full bg-white text-slate-800 antialiased flex overflow-hidden">

    @include('admin.sidebar')

    <div class="flex-1 flex flex-col min-h-screen overflow-hidden bg-white">
        <header class="h-16 border-b border-slate-800/80 bg-[#071322] shrink-0 flex items-center justify-end px-6"><a href="{{ route('admin.pos') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider shadow-xs transition-colors"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg><span>POS</span></a></header>

        <main class="flex-1 overflow-y-auto bg-white p-6 lg:px-10 lg:py-6">
            <div class="w-full space-y-6">

                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider">← BACK</a>
                        <div>
                            <h1 class="text-2xl font-bold text-slate-900">Stock Overview</h1>
                            <p class="text-xs text-slate-500 mt-0.5">Live inventory across Bulk Products and Finished Products.</p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" id="toggleHistoryBtn" onclick="toggleStockHistory()"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-colors shadow-2xs cursor-pointer">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span id="toggleHistoryBtnText">History ({{ $histories->total() }})</span>
                        </button>
                        <form action="{{ route('admin.stock') }}" method="GET" class="flex items-center">
                            <input type="text" name="search" value="{{ $search }}" placeholder="Search product / SKU..." class="text-xs px-3.5 py-2 border border-slate-200 rounded-l-md focus:outline-none focus:border-blue-500 w-60">
                            <button type="submit" class="px-3.5 py-2 bg-[#2563eb] text-white text-xs rounded-r-md hover:bg-blue-700 cursor-pointer">Search</button>
                        </form>
                    </div>
                </div>

                @if(session('success'))
                    <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-medium">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="p-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium">{{ session('error') }}</div>
                @endif

                <!-- Bulk Stock Section -->
                <div id="bulkStockSection" class="space-y-3">
                    <div class="flex items-center justify-between">
                        <h2 class="text-sm font-bold text-slate-800">Bulk Products Stock</h2>
                        @if(auth('admin')->id() === 1)
                            <a href="{{ route('admin.bulk-products.create') }}" class="text-xs font-semibold text-blue-600 hover:underline">+ Add Bulk Product</a>
                        @endif
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                        @forelse($bulkProducts as $bp)
                        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs hover:shadow-md transition-all flex flex-col justify-between gap-3">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <div class="font-bold text-sm text-slate-900">{{ $bp->name }}</div>
                                    <div class="text-[11px] text-slate-400 font-mono mt-0.5">SKU: {{ $bp->sku }}</div>
                                </div>
                                @if($bp->remaining_ml > 0)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 shrink-0">In Stock</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-600 border border-rose-200 shrink-0">Out of Stock</span>
                                @endif
                            </div>
                            <div class="bg-slate-50 rounded-lg p-2.5 border border-slate-100">
                                <div class="text-[10px] font-semibold uppercase text-slate-400">Available Quantity</div>
                                <div class="text-sm font-extrabold {{ $bp->remaining_ml > 0 ? 'text-emerald-700' : 'text-rose-600' }} mt-0.5">
                                    @php
                                        $unitShort = $bp->unit?->short_name;
                                        $qtyFormatted = rtrim(rtrim(number_format((float)$bp->remaining_ml, 2), '0'), '.');
                                    @endphp
                                    @if($unitShort && strtolower($unitShort) !== 'ml')
                                        {{ $qtyFormatted }} {{ $unitShort }}
                                    @else
                                        {{ $qtyFormatted }} ml <span class="text-xs font-semibold text-slate-500">({{ number_format((float)$bp->remaining_ml / 1000, 2) }} L)</span>
                                    @endif
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                @if(auth('admin')->id() === 1)
                                <button type="button" onclick="openStockModal('bulk', {{ $bp->id }}, '{{ addslashes($bp->name) }}', {{ (float)$bp->remaining_ml }})" class="flex-1 py-2 rounded-lg border border-blue-300 text-blue-600 bg-blue-50/40 hover:bg-blue-50 text-xs font-semibold transition-colors cursor-pointer">
                                    Update Stock
                                </button>
                                @endif
                                <button type="button" onclick="openItemHistoryModal('bulk', {{ $bp->id }})" class="inline-flex items-center justify-center gap-1 px-3 py-2 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-semibold transition-colors cursor-pointer {{ auth('admin')->id() !== 1 ? 'w-full' : '' }}" title="View item stock history">
                                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    History
                                </button>
                            </div>
                        </div>
                        @empty
                        <div class="col-span-full bg-white rounded-xl border border-slate-200 py-8 text-center text-slate-400 text-xs">
                            No bulk products found.
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- Finished Products Stock Section -->
                <div id="productsStockSection" class="space-y-3 hidden">
                    <div class="flex items-center justify-between">
                        <h2 class="text-sm font-bold text-slate-800">Finished Products Stock</h2>
                        @if(auth('admin')->id() === 1)
                            <a href="{{ route('admin.products.create') }}" class="text-xs font-semibold text-blue-600 hover:underline">+ Add Product</a>
                        @endif
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                        @forelse($products as $p)
                        @php
                            $stock = (int) ($p->opening_stock ?? 0);
                            $mlPerUnit = (float) ($p->ml_per_unit ?? 0);
                            if ($p->product_type === 'variant' && !empty($p->variants) && is_array($p->variants)) {
                                $totalMl = 0;
                                foreach ($p->variants as $v) {
                                    $vUnits = (int) ($v['total_units'] ?? $v['opening_stock'] ?? 0);
                                    $vMlPerUnit = (float) ($v['ml_per_unit'] ?? 0);
                                    $totalMl += ($vUnits > 0 && $vMlPerUnit > 0) ? ($vUnits * $vMlPerUnit) : (float) ($v['total_ml'] ?? 0);
                                }
                            } else {
                                $totalMl = $stock * $mlPerUnit;
                            }
                            $alert = $p->quantity_alert;
                            $isLow = $alert !== null && $stock <= $alert;
                        @endphp
                        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs hover:shadow-md transition-all flex flex-col justify-between gap-3">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <div class="font-bold text-sm text-slate-900">{{ $p->name }}</div>
                                    <div class="text-[11px] text-slate-400 font-mono mt-0.5">SKU: {{ $p->item_code }}</div>
                                    <div class="text-[11px] text-slate-500 mt-0.5">{{ $p->category ? $p->category->name : '—' }} / {{ $p->brand ? $p->brand->name : '—' }}</div>
                                </div>
                                @if($stock <= 0)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-600 border border-rose-200 shrink-0">Out of Stock</span>
                                @elseif($isLow)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200 shrink-0">Low Stock</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 shrink-0">In Stock</span>
                                @endif
                            </div>
                            <div class="grid grid-cols-2 gap-2 bg-slate-50 rounded-lg p-2.5 border border-slate-100">
                                <div>
                                    <div class="text-[10px] font-semibold uppercase text-slate-400">Units</div>
                                    <div class="text-sm font-extrabold {{ $stock <= 0 ? 'text-rose-600' : ($isLow ? 'text-amber-700' : 'text-emerald-700') }} mt-0.5">{{ $stock }} Units</div>
                                </div>
                                <div>
                                    <div class="text-[10px] font-semibold uppercase text-slate-400">Volume</div>
                                    <div class="text-xs font-bold text-slate-700 mt-0.5">{{ number_format($totalMl, 0) }} ml ({{ number_format($totalMl / 1000, 2) }} L)</div>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                @if(auth('admin')->id() === 1)
                                <button type="button" onclick="openStockModal('product', {{ $p->id }}, '{{ addslashes($p->name) }}', {{ $stock }})" class="flex-1 py-2 rounded-lg border border-blue-300 text-blue-600 bg-blue-50/40 hover:bg-blue-50 text-xs font-semibold transition-colors cursor-pointer">
                                    Update Stock
                                </button>
                                @endif
                                <button type="button" onclick="openItemHistoryModal('product', {{ $p->id }})" class="px-3 py-2 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-semibold transition-colors cursor-pointer {{ auth('admin')->id() !== 1 ? 'flex-1' : '' }}">
                                    History
                                </button>
                                <a href="{{ route('admin.products.show', $p->id) }}" class="px-3 py-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-semibold transition-colors">
                                    Details
                                </a>
                            </div>
                        </div>
                        @empty
                        <div class="col-span-full bg-white rounded-xl border border-slate-200 py-8 text-center text-slate-400 text-xs">
                            No products found.
                        </div>
                        @endforelse
                    </div>
                    <div>{{ $products->links() }}</div>
                </div>

                <!-- Stock History Section -->
                <!-- Inventory Products Stock Section -->
                <div id="inventoryStockSection" class="space-y-3 hidden">
                    <div class="flex items-center justify-between">
                        <h2 class="text-sm font-bold text-slate-800">Inventory Products Stock (Oil + Essence)</h2>
                        <a href="{{ route('admin.inventory.create') }}" class="text-xs font-semibold text-blue-600 hover:underline">+ Create Inventory Product</a>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                        @forelse($inventoryProducts as $p)
                        @php
                            $stock = (int) ($p->opening_stock ?? 0);
                            $totalMl = (float) ($p->total_liters ?? 0);
                        @endphp
                        <div class="bg-white rounded-xl border border-slate-200/80 p-4 shadow-2xs flex flex-col justify-between gap-3">
                            <div>
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <p class="text-xs font-bold text-slate-900">{{ $p->name }}</p>
                                        <p class="text-[11px] text-slate-400">SKU: {{ $p->item_code ?? '—' }}</p>
                                    </div>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $stock > 5 ? 'bg-emerald-50 text-emerald-700' : ($stock > 0 ? 'bg-amber-50 text-amber-700' : 'bg-rose-50 text-rose-700') }}">
                                        {{ $stock > 5 ? 'In Stock' : ($stock > 0 ? 'Low Stock' : 'Out of Stock') }}
                                    </span>
                                </div>
                                <div class="mt-3 p-2.5 rounded-lg bg-slate-50 border border-slate-100 grid grid-cols-2 gap-2">
                                    <div>
                                        <p class="text-[10px] uppercase font-bold text-slate-400">Units</p>
                                        <p class="text-sm font-extrabold {{ $stock > 5 ? 'text-emerald-600' : ($stock > 0 ? 'text-amber-600' : 'text-rose-600') }}">{{ $stock }} Units</p>
                                    </div>
                                    <div>
                                        <p class="text-[10px] uppercase font-bold text-slate-400">Volume</p>
                                        <p class="text-xs font-bold text-slate-800">{{ number_format($totalMl) }} ml ({{ number_format($totalMl / 1000, 2) }} L)</p>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.inventory.edit', $p->id) }}" class="flex-1 text-center py-2 rounded-lg border border-blue-200 bg-blue-50/60 hover:bg-blue-100 text-blue-700 text-xs font-semibold">
                                    Update Stock
                                </a>
                                <button type="button" onclick="openItemHistoryModal('product', {{ $p->id }})" class="px-3 py-2 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-semibold cursor-pointer">
                                    History
                                </button>
                                <a href="{{ route('admin.inventory.index') }}" class="px-3 py-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-semibold">
                                    Details
                                </a>
                            </div>
                        </div>
                        @empty
                        <div class="col-span-full bg-white rounded-xl border border-slate-200/80 p-8 text-center text-xs text-slate-400">
                            No inventory products found.
                        </div>
                        @endforelse
                    </div>
                </div>

                <div id="historyStockSection" class="space-y-3 hidden">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h2 class="text-sm font-bold text-slate-800">Stock Update History</h2>
                            <p class="text-[11px] text-slate-500">Click any item name to view its dedicated stock ledger (Added, Subtracted, Transfer).</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-1.5">
                            @php
                                $movementTabs = [
                                    'all' => 'All',
                                    'added' => 'Stock Added',
                                    'subtracted' => 'Stock Subtracted',
                                    'transfer' => 'Transfer',
                                ];
                                $activeMovement = $movement ?? 'all';
                            @endphp
                            @foreach($movementTabs as $mKey => $mLabel)
                                <a href="{{ route('admin.stock', array_filter(['search' => $search, 'movement' => $mKey, 'histories_page' => 1])) }}"
                                   class="px-3 py-1.5 rounded-full text-[11px] font-semibold border transition-colors {{ $activeMovement === $mKey ? 'bg-slate-800 text-white border-slate-800' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                                    {{ $mLabel }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-2xs">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-800 text-white text-[11px] font-bold uppercase tracking-wider">
                                    <th class="py-3 px-4">Date &amp; Time</th>
                                    <th class="py-3 px-4">Type</th>
                                    <th class="py-3 px-4">Item</th>
                                    <th class="py-3 px-4">Movement</th>
                                    <th class="py-3 px-4">Quantity</th>
                                    <th class="py-3 px-4">Before → After</th>
                                    <th class="py-3 px-4">Notes</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs">
                                @forelse($histories as $h)
                                @php
                                    $mType = $h->movement_type;
                                @endphp
                                <tr class="hover:bg-slate-50/70">
                                    <td class="py-3.5 px-4 text-slate-500">{{ $h->created_at->format('d M Y, h:i A') }}</td>
                                    <td class="py-3.5 px-4">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $h->type === 'bulk' ? 'bg-indigo-50 text-indigo-700' : 'bg-sky-50 text-sky-700' }}">{{ $h->type }}</span>
                                    </td>
                                    <td class="py-3.5 px-4 font-semibold text-slate-800">
                                        <button type="button" onclick="openItemHistoryModal('{{ $h->type }}', {{ $h->reference_id }})" class="text-left hover:text-blue-600 hover:underline cursor-pointer">
                                            {{ $h->item_name }}
                                        </button>
                                        @if($h->variant_name)
                                            <span class="text-[11px] text-blue-600 font-medium">({{ $h->variant_name }})</span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4">
                                        @if($mType === 'added')
                                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-bold text-[11px]">+ Stock Added</span>
                                        @elseif($mType === 'transfer')
                                            <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 font-bold text-[11px]">⇄ Transfer</span>
                                        @elseif($mType === 'pos_sale')
                                            <span class="px-2.5 py-0.5 rounded-full bg-purple-50 text-purple-700 font-bold text-[11px]">POS Sale</span>
                                        @else
                                            <span class="px-2.5 py-0.5 rounded-full bg-rose-50 text-rose-600 font-bold text-[11px]">- Stock Subtracted</span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 font-bold {{ $h->action === 'add' ? 'text-emerald-700' : 'text-rose-600' }}">
                                        {{ $h->action === 'add' ? '+' : '-' }}{{ number_format((float)$h->quantity, 0) }} {{ $h->unit }}
                                    </td>
                                    <td class="py-3.5 px-4 text-slate-600">
                                        {{ number_format((float)$h->before_stock, 0) }} → <strong class="text-slate-900">{{ number_format((float)$h->after_stock, 0) }}</strong> {{ $h->unit }}
                                    </td>
                                    <td class="py-3.5 px-4 text-slate-500">
                                        @php
                                            $rowStore = null;
                                            if ($mType === 'transfer' && preg_match('/\(([^)]+)\)/', (string) $h->notes, $m)) {
                                                $rowStore = $transferStores[$m[1]] ?? null;
                                            }
                                        @endphp
                                        @if($rowStore)
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-blue-50 text-blue-700 font-semibold text-[11px] mr-1.5">→ {{ $rowStore }}</span>
                                        @endif
                                        <span>{{ $h->notes ?? '—' }}</span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="py-8 text-center text-slate-400">No stock history recorded yet.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div>{{ $histories->links() }}</div>
                </div>

            </div>
        </main>
    </div>
    <!-- Update Stock Modal -->
    <div id="updateStockModal" class="fixed inset-0 z-50 hidden bg-slate-900/40 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-xl max-w-md w-full border border-slate-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900" id="stockModalTitle">Update Stock</h3>
                <button type="button" onclick="closeStockModal()" class="text-slate-400 hover:text-slate-600 text-base cursor-pointer">✕</button>
            </div>
            <form id="stockModalForm" method="POST" class="p-5 space-y-4">
                @csrf
                <div id="stockModalVariantWrap" class="hidden">
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Select Variant (Size)</label>
                    <select name="variant_index" id="stockModalVariantSelect" onchange="onStockVariantChange()" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-600 bg-white"></select>
                </div>
                <div id="stockModalBulkStatus" class="hidden p-2.5 rounded-lg text-[11px] font-semibold"></div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Action</label>
                    <select name="action" id="stockModalAction" onchange="updateStockPreview()" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-600 bg-white">
                        <option value="add">Add (+)</option>
                        <option value="subtract">Subtract (-)</option>
                    </select>
                </div>
                <div>
                    <label id="stockModalLabel" class="block text-xs font-semibold text-slate-700 mb-1.5">Quantity</label>
                    <input type="number" name="quantity" id="stockModalInput" min="0" step="1" value="0" oninput="updateStockPreview()" required class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-600">
                    <span id="stockModalHint" class="text-[11px] text-slate-500 mt-1.5 block"></span>
                    <span id="stockModalPreview" class="text-[11px] font-semibold text-blue-600 mt-1 block"></span>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeStockModal()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded text-xs font-semibold cursor-pointer">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-[#2563eb] hover:bg-[#1d4ed8] text-white rounded text-xs font-bold cursor-pointer">Save Stock</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Per-Product Stock History Modal -->
    <div id="itemHistoryModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4 sm:p-6">
        <div class="bg-white rounded-2xl shadow-2xl max-w-7xl w-full h-[90vh] border border-slate-200 flex flex-col overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-4 bg-slate-50/70">
                <div>
                    <div class="flex items-center gap-2">
                        <span id="itemHistTypeBadge" class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-indigo-50 text-indigo-700">BULK</span>
                        <h3 class="text-base font-bold text-slate-900" id="itemHistTitle">Product Stock History</h3>
                    </div>
                    <p class="text-[11px] text-slate-500 mt-0.5 font-mono" id="itemHistSubtitle"></p>
                </div>
                <div class="flex items-center gap-3">
                    <div class="px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-right">
                        <div class="text-[10px] uppercase font-bold text-slate-400">Current Stock</div>
                        <div class="text-xs font-extrabold text-slate-900" id="itemHistCurrentStock">—</div>
                    </div>
                    <button type="button" onclick="closeItemHistoryModal()" class="text-slate-400 hover:text-slate-700 text-lg px-2 py-1 cursor-pointer">✕</button>
                </div>
            </div>

            <div class="px-6 py-4 border-b border-slate-100 space-y-3">
                <!-- Summary Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="p-3 rounded-xl bg-emerald-50/70 border border-emerald-200/70">
                        <div class="text-[10px] font-bold uppercase text-emerald-700">Stock Added</div>
                        <div class="text-sm font-extrabold text-emerald-800 mt-0.5" id="itemHistSumAdded">+0</div>
                    </div>
                    <div class="p-3 rounded-xl bg-rose-50/70 border border-rose-200/70">
                        <div class="text-[10px] font-bold uppercase text-rose-700">Stock Subtracted</div>
                        <div class="text-sm font-extrabold text-rose-800 mt-0.5" id="itemHistSumSubtracted">-0</div>
                    </div>
                    <div class="p-3 rounded-xl bg-amber-50/70 border border-amber-200/70">
                        <div class="text-[10px] font-bold uppercase text-amber-700">Transfer</div>
                        <div class="text-sm font-extrabold text-amber-800 mt-0.5" id="itemHistSumTransfer">0</div>
                    </div>
                </div>

                <!-- Movement Filter Pills -->
                <div class="flex flex-wrap items-center gap-1.5" id="itemHistFilterTabs">
                    <button type="button" data-filter="all" onclick="setItemHistoryFilter('all')" class="item-hist-tab px-3 py-1 rounded-full text-[11px] font-semibold border bg-slate-800 text-white border-slate-800 cursor-pointer">All</button>
                    <button type="button" data-filter="added" onclick="setItemHistoryFilter('added')" class="item-hist-tab px-3 py-1 rounded-full text-[11px] font-semibold border bg-white text-slate-600 border-slate-200 hover:bg-slate-50 cursor-pointer">Stock Added</button>
                    <button type="button" data-filter="subtracted" onclick="setItemHistoryFilter('subtracted')" class="item-hist-tab px-3 py-1 rounded-full text-[11px] font-semibold border bg-white text-slate-600 border-slate-200 hover:bg-slate-50 cursor-pointer">Stock Subtracted</button>
                    <button type="button" data-filter="transfer" onclick="setItemHistoryFilter('transfer')" class="item-hist-tab px-3 py-1 rounded-full text-[11px] font-semibold border bg-white text-slate-600 border-slate-200 hover:bg-slate-50 cursor-pointer">Transfer</button>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="sticky top-0 bg-slate-800 text-white text-[11px] font-bold uppercase tracking-wider">
                        <tr>
                            <th class="py-2.5 px-4">Date &amp; Time</th>
                            <th class="py-2.5 px-4">Movement</th>
                            <th class="py-2.5 px-4">Quantity</th>
                            <th class="py-2.5 px-4">Before → After</th>
                            <th class="py-2.5 px-4">Notes</th>
                        </tr>
                    </thead>
                    <tbody id="itemHistTableBody" class="divide-y divide-slate-100 text-xs">
                        <tr><td colspan="5" class="py-8 text-center text-slate-400">Loading...</td></tr>
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-3 border-t border-slate-100 bg-slate-50/70 flex items-center justify-between text-xs">
                <span id="itemHistPageInfo" class="text-slate-500"></span>
                <div class="flex items-center gap-2">
                    <button type="button" id="itemHistPrevBtn" onclick="changeItemHistoryPage(-1)" class="px-3 py-1.5 rounded border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold disabled:opacity-40 cursor-pointer">Previous</button>
                    <button type="button" id="itemHistNextBtn" onclick="changeItemHistoryPage(1)" class="px-3 py-1.5 rounded border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold disabled:opacity-40 cursor-pointer">Next</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let activeStockType = 'bulk';
        let activeStockCurrent = 0;
        let activeVariants = [];
        let activeBulkRemaining = -1;
        let activeBulkName = '';
        let activeMlPerUnit = 0;

        function openStockModal(type, id, name, currentVal, bulkRemaining = -1, mlPerUnit = 0, bulkName = '', variants = []) {
            const modal = document.getElementById('updateStockModal');
            const form = document.getElementById('stockModalForm');
            const title = document.getElementById('stockModalTitle');
            const label = document.getElementById('stockModalLabel');
            const input = document.getElementById('stockModalInput');
            const hint = document.getElementById('stockModalHint');
            const varWrap = document.getElementById('stockModalVariantWrap');
            const varSelect = document.getElementById('stockModalVariantSelect');
            const bulkStatus = document.getElementById('stockModalBulkStatus');

            activeStockType = type;
            activeStockCurrent = parseFloat(currentVal) || 0;
            activeVariants = Array.isArray(variants) ? variants : [];
            activeBulkRemaining = parseFloat(bulkRemaining);
            activeBulkName = bulkName || '';
            activeMlPerUnit = parseFloat(mlPerUnit) || 0;

            document.getElementById('stockModalAction').value = 'add';
            input.value = '';
            varWrap.classList.add('hidden');
            varSelect.innerHTML = '';
            varSelect.disabled = true;
            bulkStatus.classList.add('hidden');

            title.textContent = 'Update Stock: ' + name;
            if (type === 'bulk') {
                form.action = '/stock/bulk/' + id;
                label.textContent = 'Quantity to Add / Subtract (ml)';
                input.step = '0.01';
                input.min = '0.01';
                hint.textContent = 'Currently Available: ' + activeStockCurrent.toLocaleString() + ' ml (' + (activeStockCurrent / 1000).toFixed(2) + ' L)';
            } else {
                form.action = '/stock/product/' + id;
                label.textContent = 'Quantity to Add / Subtract (Units)';
                input.step = '1';
                input.min = '1';

                if (activeVariants.length > 0) {
                    varWrap.classList.remove('hidden');
                    varSelect.disabled = false;
                    activeVariants.forEach((v, idx) => {
                        const vUnits = parseInt(v.total_units ?? v.opening_stock ?? 0);
                        const vMl = parseFloat(v.ml_per_unit ?? 0);
                        const opt = document.createElement('option');
                        opt.value = idx;
                        opt.textContent = (v.size_name || 'Size') + ' — ' + vUnits + ' Units (' + vMl + ' ml/unit)';
                        varSelect.appendChild(opt);
                    });
                    onStockVariantChange();
                } else {
                    hint.textContent = 'Current Stock: ' + activeStockCurrent + ' Units';
                    renderBulkStatusBadge(activeMlPerUnit);
                }
            }

            updateStockPreview();
            modal.classList.remove('hidden');
        }

        function onStockVariantChange() {
            const varSelect = document.getElementById('stockModalVariantSelect');
            const idx = parseInt(varSelect.value);
            const v = activeVariants[idx];
            if (!v) return;
            activeStockCurrent = parseInt(v.total_units ?? v.opening_stock ?? 0);
            const vMl = parseFloat(v.ml_per_unit ?? 0);
            document.getElementById('stockModalHint').textContent = 'Current Variant Stock (' + (v.size_name || '') + '): ' + activeStockCurrent + ' Units (' + vMl + ' ml/unit)';
            renderBulkStatusBadge(vMl);
            updateStockPreview();
        }

        function renderBulkStatusBadge(mlPerUnit) {
            const bulkStatus = document.getElementById('stockModalBulkStatus');
            if (activeBulkRemaining < 0) {
                bulkStatus.classList.add('hidden');
                return;
            }
            bulkStatus.classList.remove('hidden');
            if (activeBulkRemaining > 0) {
                const maxAdd = mlPerUnit > 0 ? ' (Max +' + Math.floor(activeBulkRemaining / mlPerUnit) + ' units)' : '';
                bulkStatus.className = 'p-2.5 rounded-lg text-[11px] font-semibold bg-emerald-50 border border-emerald-200 text-emerald-700';
                bulkStatus.textContent = 'Bulk (' + activeBulkName + '): ' + activeBulkRemaining.toLocaleString() + ' ml Available' + maxAdd;
            } else {
                bulkStatus.className = 'p-2.5 rounded-lg text-[11px] font-semibold bg-rose-50 border border-rose-200 text-rose-700';
                bulkStatus.textContent = 'Bulk (' + activeBulkName + '): Out of Stock (0 ml available)';
            }
        }

        function updateStockPreview() {
            const action = document.getElementById('stockModalAction').value;
            const qty = parseFloat(document.getElementById('stockModalInput').value) || 0;
            const preview = document.getElementById('stockModalPreview');
            const next = action === 'add' ? (activeStockCurrent + qty) : (activeStockCurrent - qty);
            const unitLabel = activeStockType === 'bulk' ? ' ml' : ' Units';
            preview.textContent = 'New Stock: ' + next.toLocaleString() + unitLabel;
            preview.className = next < 0
                ? 'text-[11px] font-semibold text-rose-600 mt-1 block'
                : 'text-[11px] font-semibold text-blue-600 mt-1 block';
        }

        function closeStockModal() {
            document.getElementById('updateStockModal').classList.add('hidden');
        }

        function toggleStockHistory() {
            const bulkSec = document.getElementById('bulkStockSection');
            const histSec = document.getElementById('historyStockSection');
            const btnText = document.getElementById('toggleHistoryBtnText');
            const showingHistory = histSec && !histSec.classList.contains('hidden');

            if (showingHistory) {
                if (histSec) histSec.classList.add('hidden');
                if (bulkSec) bulkSec.classList.remove('hidden');
                if (btnText) btnText.textContent = 'History ({{ $histories->total() }})';
            } else {
                if (bulkSec) bulkSec.classList.add('hidden');
                if (histSec) histSec.classList.remove('hidden');
                if (btnText) btnText.textContent = 'Back to Bulk Stock';
            }
        }

        function switchStockTab(tab) {
            const bulkSec = document.getElementById('bulkStockSection');
            const prodSec = document.getElementById('productsStockSection');
            const invSec = document.getElementById('inventoryStockSection');
            const histSec = document.getElementById('historyStockSection');
            const bulkBtn = document.getElementById('tabBulkBtn');
            const prodBtn = document.getElementById('tabProductsBtn');
            const invBtn = document.getElementById('tabInventoryBtn');
            const histBtn = document.getElementById('tabHistoryBtn');

            const activeCls = 'pb-3 text-xs font-bold border-b-2 border-blue-600 text-blue-600 cursor-pointer';
            const inactiveCls = 'pb-3 text-xs font-semibold border-b-2 border-transparent text-slate-500 hover:text-slate-800 cursor-pointer';

            bulkSec.classList.add('hidden');
            prodSec.classList.add('hidden');
            invSec.classList.add('hidden');
            histSec.classList.add('hidden');
            bulkBtn.className = inactiveCls;
            prodBtn.className = inactiveCls;
            invBtn.className = inactiveCls;
            histBtn.className = inactiveCls;

            if (tab === 'bulk') {
                bulkSec.classList.remove('hidden');
                bulkBtn.className = activeCls;
            } else if (tab === 'products') {
                prodSec.classList.remove('hidden');
                prodBtn.className = activeCls;
            } else if (tab === 'inventory') {
                invSec.classList.remove('hidden');
                invBtn.className = activeCls;
            } else {
                histSec.classList.remove('hidden');
                histBtn.className = activeCls;
            }
        }

        let itemHistState = { type: 'bulk', id: null, movement: 'all', page: 1, lastPage: 1 };

        function openItemHistoryModal(type, id) {
            itemHistState = { type: type, id: id, movement: 'all', page: 1, lastPage: 1 };
            updateItemHistFilterTabs('all');
            document.getElementById('itemHistoryModal').classList.remove('hidden');
            loadItemHistory();
        }

        function closeItemHistoryModal() {
            document.getElementById('itemHistoryModal').classList.add('hidden');
        }

        function setItemHistoryFilter(movement) {
            itemHistState.movement = movement;
            itemHistState.page = 1;
            updateItemHistFilterTabs(movement);
            loadItemHistory();
        }

        function changeItemHistoryPage(delta) {
            const next = itemHistState.page + delta;
            if (next < 1 || next > itemHistState.lastPage) return;
            itemHistState.page = next;
            loadItemHistory();
        }

        function updateItemHistFilterTabs(active) {
            document.querySelectorAll('.item-hist-tab').forEach(btn => {
                const isAct = btn.getAttribute('data-filter') === active;
                btn.className = isAct
                    ? 'item-hist-tab px-3 py-1 rounded-full text-[11px] font-semibold border bg-slate-800 text-white border-slate-800 cursor-pointer'
                    : 'item-hist-tab px-3 py-1 rounded-full text-[11px] font-semibold border bg-white text-slate-600 border-slate-200 hover:bg-slate-50 cursor-pointer';
            });
        }

        function movementBadgeHtml(mType) {
            if (mType === 'added') return '<span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-bold text-[11px]">+ Stock Added</span>';
            if (mType === 'transfer') return '<span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 font-bold text-[11px]">⇄ Transfer</span>';
            if (mType === 'pos_sale') return '<span class="px-2.5 py-0.5 rounded-full bg-purple-50 text-purple-700 font-bold text-[11px]">POS Sale</span>';
            return '<span class="px-2.5 py-0.5 rounded-full bg-rose-50 text-rose-600 font-bold text-[11px]">- Stock Subtracted</span>';
        }

        function loadItemHistory() {
            const tbody = document.getElementById('itemHistTableBody');
            tbody.innerHTML = '<tr><td colspan="5" class="py-8 text-center text-slate-400">Loading history...</td></tr>';

            const url = `/stock/history/${itemHistState.type}/${itemHistState.id}?movement=${encodeURIComponent(itemHistState.movement)}&page=${itemHistState.page}`;
            fetch(url, { headers: { 'Accept': 'application/json' } })
                .then(res => {
                    if (!res.ok) throw new Error('Failed to load history');
                    return res.json();
                })
                .then(data => {
                    const item = data.item;
                    const sum = data.summary;
                    const unit = item.unit || '';

                    const badge = document.getElementById('itemHistTypeBadge');
                    badge.textContent = item.type.toUpperCase();
                    badge.className = item.type === 'bulk'
                        ? 'px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-indigo-50 text-indigo-700'
                        : 'px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-sky-50 text-sky-700';

                    document.getElementById('itemHistTitle').textContent = item.name;
                    document.getElementById('itemHistSubtitle').textContent = item.sku ? ('SKU: ' + item.sku) : '';
                    document.getElementById('itemHistCurrentStock').textContent = Number(item.current_stock).toLocaleString() + ' ' + unit;

                    document.getElementById('itemHistSumAdded').textContent = '+' + Number(sum.added).toLocaleString() + ' ' + unit;
                    document.getElementById('itemHistSumSubtracted').textContent = '-' + Number(sum.subtracted).toLocaleString() + ' ' + unit;
                    document.getElementById('itemHistSumTransfer').textContent = (sum.transfer > 0 ? '-' : '') + Number(sum.transfer).toLocaleString() + ' ' + unit;

                    if (!data.histories.length) {
                        tbody.innerHTML = '<tr><td colspan="5" class="py-8 text-center text-slate-400">No movements found for this filter.</td></tr>';
                    } else {
                        tbody.innerHTML = data.histories.map(h => {
                            const sign = h.action === 'add' ? '+' : '-';
                            const qtyCls = h.action === 'add' ? 'text-emerald-700' : 'text-rose-600';
                            const variant = h.variant_name ? ` <span class="text-[11px] text-blue-600 font-medium">(${h.variant_name})</span>` : '';
                            const storeBadge = h.transfer_store
                                ? `<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-blue-50 text-blue-700 font-semibold text-[11px] mr-1.5">→ ${h.transfer_store}</span>`
                                : '';
                            return `
                                <tr class="hover:bg-slate-50/70">
                                    <td class="py-3 px-4 text-slate-500 whitespace-nowrap">${h.date || '—'}</td>
                                    <td class="py-3 px-4 whitespace-nowrap">${movementBadgeHtml(h.movement_type)}${variant}</td>
                                    <td class="py-3 px-4 font-bold whitespace-nowrap ${qtyCls}">${sign}${Number(h.quantity).toLocaleString()} ${h.unit}</td>
                                    <td class="py-3 px-4 text-slate-600 whitespace-nowrap">${Number(h.before_stock).toLocaleString()} → <strong class="text-slate-900">${Number(h.after_stock).toLocaleString()}</strong> ${h.unit}</td>
                                    <td class="py-3 px-4 text-slate-500">${storeBadge}${h.notes || '—'}</td>
                                </tr>
                            `;
                        }).join('');
                    }

                    const pg = data.pagination;
                    itemHistState.lastPage = pg.last_page || 1;
                    document.getElementById('itemHistPageInfo').textContent = `Page ${pg.current_page} of ${pg.last_page} (${pg.total} records)`;
                    document.getElementById('itemHistPrevBtn').disabled = pg.current_page <= 1;
                    document.getElementById('itemHistNextBtn').disabled = pg.current_page >= pg.last_page;
                })
                .catch(() => {
                    tbody.innerHTML = '<tr><td colspan="5" class="py-8 text-center text-rose-500">Unable to load stock history.</td></tr>';
                });
        }

        @if(request()->has('histories_page') || request()->has('movement'))
        document.addEventListener('DOMContentLoaded', function () {
            toggleStockHistory();
        });
        @endif
    </script>
</body>
</html>
