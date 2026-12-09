<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Stock Overview | ERP System</title>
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
        <header class="h-16 border-b border-slate-800/80 bg-[#071322] shrink-0"></header>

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

                    <form action="{{ route('admin.stock') }}" method="GET" class="flex items-center">
                        <input type="text" name="search" value="{{ $search }}" placeholder="Search product / SKU..." class="text-xs px-3.5 py-2 border border-slate-200 rounded-l-md focus:outline-none focus:border-blue-500 w-60">
                        <button type="submit" class="px-3.5 py-2 bg-[#2563eb] text-white text-xs rounded-r-md hover:bg-blue-700 cursor-pointer">Search</button>
                    </form>
                </div>

                @if(session('success'))
                    <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-medium">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="p-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium">{{ session('error') }}</div>
                @endif

                <!-- Tabs -->
                <div class="flex items-center gap-6 border-b border-slate-200">
                    <button type="button" id="tabBulkBtn" onclick="switchStockTab('bulk')" class="pb-3 text-xs font-bold border-b-2 border-blue-600 text-blue-600 cursor-pointer">
                        Bulk Product ({{ $bulkProducts->count() }})
                    </button>
                    <button type="button" id="tabProductsBtn" onclick="switchStockTab('products')" class="pb-3 text-xs font-semibold border-b-2 border-transparent text-slate-500 hover:text-slate-800 cursor-pointer">
                        Product ({{ $products->total() }})
                    </button>
                    <button type="button" id="tabHistoryBtn" onclick="switchStockTab('history')" class="pb-3 text-xs font-semibold border-b-2 border-transparent text-slate-500 hover:text-slate-800 cursor-pointer">
                        History ({{ $histories->count() }})
                    </button>
                </div>

                <!-- Bulk Stock Section -->
                <div id="bulkStockSection" class="space-y-3">
                    <div class="flex items-center justify-between">
                        <h2 class="text-sm font-bold text-slate-800">Bulk Products Stock</h2>
                        <a href="{{ route('admin.bulk-products.create') }}" class="text-xs font-semibold text-blue-600 hover:underline">+ Add Bulk Product</a>
                    </div>
                    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-2xs">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-800 text-white text-[11px] font-bold uppercase tracking-wider">
                                    <th class="py-3 px-4">Bulk Product & SKU</th>
                                    <th class="py-3 px-4">Available Quantity</th>
                                    <th class="py-3 px-4">Status</th>
                                    <th class="py-3 px-4 text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs">
                                @forelse($bulkProducts as $bp)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="py-3.5 px-4">
                                        <div class="font-bold text-slate-800">{{ $bp->name }}</div>
                                        <div class="text-[11px] text-slate-400 font-mono">SKU: {{ $bp->sku }}</div>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <span class="px-2.5 py-1 rounded-full font-bold {{ $bp->remaining_ml > 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-600' }}">
                                            {{ number_format((float)$bp->remaining_ml, 0) }} ml ({{ number_format((float)$bp->remaining_ml / 1000, 2) }} L)
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        @if($bp->remaining_ml > 0)
                                            <span class="text-emerald-600 font-semibold">In Stock</span>
                                        @else
                                            <span class="text-rose-600 font-semibold">Out of Stock</span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 text-center">
                                        <button type="button" onclick="openStockModal('bulk', {{ $bp->id }}, '{{ addslashes($bp->name) }}', {{ (float)$bp->remaining_ml }})" class="px-2.5 py-1 rounded border border-blue-300 text-blue-600 bg-blue-50/40 hover:bg-blue-50 text-[11px] font-medium cursor-pointer">Update Stock</button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="py-6 text-center text-slate-400">No bulk products found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Finished Products Stock Section -->
                <div id="productsStockSection" class="space-y-3 hidden">
                    <div class="flex items-center justify-between">
                        <h2 class="text-sm font-bold text-slate-800">Finished Products Stock</h2>
                        <a href="{{ route('admin.products.create') }}" class="text-xs font-semibold text-blue-600 hover:underline">+ Add Product</a>
                    </div>
                    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-2xs">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-[#2563eb] text-white text-[11px] font-bold uppercase tracking-wider">
                                    <th class="py-3.5 px-4">Product & SKU</th>
                                    <th class="py-3.5 px-4">Category / Brand</th>
                                    <th class="py-3.5 px-4">Current Stock (Units)</th>
                                    <th class="py-3.5 px-4">Total Volume (ml / L)</th>
                                    <th class="py-3.5 px-4">Status</th>
                                    <th class="py-3.5 px-4 text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs">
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
                                <tr class="hover:bg-slate-50/70">
                                    <td class="py-3.5 px-4">
                                        <div class="font-bold text-slate-800">{{ $p->name }}</div>
                                        <div class="text-[11px] text-slate-400 font-mono">SKU: {{ $p->item_code }}</div>
                                    </td>
                                    <td class="py-3.5 px-4 text-slate-600">
                                        {{ $p->category ? $p->category->name : '—' }} / {{ $p->brand ? $p->brand->name : '—' }}
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <span class="px-2.5 py-1 rounded-full font-bold {{ $stock <= 0 ? 'bg-rose-50 text-rose-600' : ($isLow ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700') }}">
                                            {{ $stock }} Units
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-slate-700 font-medium">
                                        @if($totalMl > 0)
                                            {{ number_format($totalMl, 0) }} ml ({{ number_format($totalMl / 1000, 2) }} L)
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4">
                                        @if($stock <= 0)
                                            <span class="text-rose-600 font-semibold">Out of Stock</span>
                                        @elseif($isLow)
                                            <span class="text-amber-600 font-semibold">Low Stock</span>
                                        @else
                                            <span class="text-emerald-600 font-semibold">In Stock</span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 text-center">
                                        <div class="flex items-center justify-center gap-1.5">
                                            <button type="button" onclick='openStockModal("product", {{ $p->id }}, @json($p->name), {{ $stock }}, {{ $p->bulkProduct ? (float)$p->bulkProduct->remaining_ml : -1 }}, {{ $mlPerUnit }}, @json($p->bulkProduct ? $p->bulkProduct->name : ""), @json($p->product_type === "variant" ? ($p->variants ?? []) : []))' class="px-2.5 py-1 rounded border border-blue-300 text-blue-600 bg-blue-50/40 hover:bg-blue-50 text-[11px] font-medium cursor-pointer">Update Stock</button>
                                            <a href="{{ route('admin.products.show', $p->id) }}" class="px-2.5 py-1 rounded border border-sky-300 text-sky-600 bg-sky-50/40 hover:bg-sky-50 text-[11px] font-medium">Details</a>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-slate-400">No products found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div>{{ $products->links() }}</div>
                </div>

                <!-- Stock History Section -->
                <div id="historyStockSection" class="space-y-3 hidden">
                    <div class="flex items-center justify-between">
                        <h2 class="text-sm font-bold text-slate-800">Stock Update History</h2>
                    </div>
                    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-2xs">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-800 text-white text-[11px] font-bold uppercase tracking-wider">
                                    <th class="py-3 px-4">Date &amp; Time</th>
                                    <th class="py-3 px-4">Type</th>
                                    <th class="py-3 px-4">Item</th>
                                    <th class="py-3 px-4">Action</th>
                                    <th class="py-3 px-4">Quantity</th>
                                    <th class="py-3 px-4">Before → After</th>
                                    <th class="py-3 px-4">Notes</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs">
                                @forelse($histories as $h)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="py-3.5 px-4 text-slate-500">{{ $h->created_at->format('d M Y, h:i A') }}</td>
                                    <td class="py-3.5 px-4">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $h->type === 'bulk' ? 'bg-indigo-50 text-indigo-700' : 'bg-sky-50 text-sky-700' }}">{{ $h->type }}</span>
                                    </td>
                                    <td class="py-3.5 px-4 font-semibold text-slate-800">
                                        {{ $h->item_name }}
                                        @if($h->variant_name)
                                            <span class="text-[11px] text-blue-600 font-medium">({{ $h->variant_name }})</span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4">
                                        @if($h->action === 'add')
                                            <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-bold text-[11px]">+ Added</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full bg-rose-50 text-rose-600 font-bold text-[11px]">- Removed</span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 font-bold {{ $h->action === 'add' ? 'text-emerald-700' : 'text-rose-600' }}">
                                        {{ $h->action === 'add' ? '+' : '-' }}{{ number_format((float)$h->quantity, $h->unit === 'ml' ? 0 : 0) }} {{ $h->unit }}
                                    </td>
                                    <td class="py-3.5 px-4 text-slate-600">
                                        {{ number_format((float)$h->before_stock, 0) }} → <strong class="text-slate-900">{{ number_format((float)$h->after_stock, 0) }}</strong> {{ $h->unit }}
                                    </td>
                                    <td class="py-3.5 px-4 text-slate-500">{{ $h->notes ?? '—' }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="py-8 text-center text-slate-400">No stock history recorded yet.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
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
                form.action = '/admin/stock/bulk/' + id;
                label.textContent = 'Quantity to Add / Subtract (ml)';
                input.step = '0.01';
                input.min = '0.01';
                hint.textContent = 'Currently Available: ' + activeStockCurrent.toLocaleString() + ' ml (' + (activeStockCurrent / 1000).toFixed(2) + ' L)';
            } else {
                form.action = '/admin/stock/product/' + id;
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

        function switchStockTab(tab) {
            const bulkSec = document.getElementById('bulkStockSection');
            const prodSec = document.getElementById('productsStockSection');
            const histSec = document.getElementById('historyStockSection');
            const bulkBtn = document.getElementById('tabBulkBtn');
            const prodBtn = document.getElementById('tabProductsBtn');
            const histBtn = document.getElementById('tabHistoryBtn');

            const activeCls = 'pb-3 text-xs font-bold border-b-2 border-blue-600 text-blue-600 cursor-pointer';
            const inactiveCls = 'pb-3 text-xs font-semibold border-b-2 border-transparent text-slate-500 hover:text-slate-800 cursor-pointer';

            bulkSec.classList.add('hidden');
            prodSec.classList.add('hidden');
            histSec.classList.add('hidden');
            bulkBtn.className = inactiveCls;
            prodBtn.className = inactiveCls;
            histBtn.className = inactiveCls;

            if (tab === 'bulk') {
                bulkSec.classList.remove('hidden');
                bulkBtn.className = activeCls;
            } else if (tab === 'products') {
                prodSec.classList.remove('hidden');
                prodBtn.className = activeCls;
            } else {
                histSec.classList.remove('hidden');
                histBtn.className = activeCls;
            }
        }
    </script>
</body>
</html>
