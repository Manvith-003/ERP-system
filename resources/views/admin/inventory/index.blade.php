<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory | POS System</title>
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
    </style>
</head>
<body class="bg-[#F8FAFC] text-slate-800 antialiased">

    <div class="flex min-h-screen">
        @include('admin.sidebar')

        <main class="flex-1 flex flex-col min-w-0">
            <!-- Top Header -->
            <header class="bg-white border-b border-slate-200/80 pl-14 pr-4 lg:px-8 py-4 sticky top-0 z-20">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900 leading-tight">Inventory</h1>
                        <p class="text-xs text-slate-500 mt-0.5">Combine Oil &amp; Essence from Bulk Products into finished product stock.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <form method="GET" action="{{ route('admin.inventory.index') }}" class="flex items-center gap-2 flex-1 sm:flex-initial">
                            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search product or code..." class="text-xs px-3 py-2 rounded-lg border border-slate-300 bg-white focus:outline-none focus:border-blue-500 w-full sm:w-56">
                            <button type="submit" class="px-3.5 py-2 rounded-lg bg-slate-800 text-white text-xs font-semibold hover:bg-slate-900 cursor-pointer">Search</button>
                            @if(!empty($search))
                                <a href="{{ route('admin.inventory.index') }}" class="px-3 py-2 rounded-lg border border-slate-200 text-xs font-medium text-slate-600 hover:bg-slate-50">Reset</a>
                            @endif
                        </form>
                        <a href="{{ route('admin.inventory.create') }}" class="px-4 py-2 rounded-lg bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700 shadow-xs flex items-center gap-1.5">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Create Product
                        </a>
                    </div>
                </div>
            </header>

            <div class="p-6 lg:p-8 space-y-6">
                <!-- Flash Messages -->
                @if(session('success'))
                    <div class="p-3.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium flex items-center justify-between">
                        <span>{{ session('success') }}</span>
                        <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 font-bold ml-4">&times;</button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="p-3.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium flex items-center justify-between">
                        <span>{{ session('error') }}</span>
                        <button onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-900 font-bold ml-4">&times;</button>
                    </div>
                @endif
                @if($errors->any())
                    <div class="p-3.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Tabs -->
                <div class="flex items-center gap-2 border-b border-slate-200">
                    <button type="button" id="tabBtnProducts" onclick="switchInventoryTab('products')" class="px-4 py-2.5 text-xs font-semibold border-b-2 border-blue-600 text-blue-600 cursor-pointer">
                        Combined Products Stock
                    </button>
                    <button type="button" id="tabBtnHistory" onclick="switchInventoryTab('history')" class="px-4 py-2.5 text-xs font-semibold border-b-2 border-transparent text-slate-500 hover:text-slate-800 cursor-pointer">
                        Combination History
                    </button>
                </div>

                <!-- Combined Products Stock Table -->
                <div id="tabPanelProducts" class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                        <div>
                            <h2 class="text-sm font-bold text-slate-800">Combined Products Stock</h2>
                            <p class="text-[11px] text-slate-400">Products created by combining Bulk Oil &amp; Essence</p>
                        </div>
                        <span class="text-[11px] font-semibold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-full">{{ $products->total() }} Products</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">
                                    <th class="py-3 px-4">Product</th>
                                    <th class="py-3 px-4">Item Code</th>
                                    <th class="py-3 px-4 text-right">Total ml</th>
                                    <th class="py-3 px-4 text-right">ml / Unit</th>
                                    <th class="py-3 px-4 text-right">Total Units (Stock)</th>
                                    <th class="py-3 px-4 text-center">Status</th>
                                    <th class="py-3 px-4 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs">
                                @forelse($products as $product)
                                    <tr class="hover:bg-slate-50/60">
                                        <td class="py-3 px-4 font-semibold text-slate-800">{{ $product->name }}</td>
                                        <td class="py-3 px-4 text-slate-500 font-mono text-[11px]">{{ $product->item_code }}</td>
                                        <td class="py-3 px-4 text-right text-slate-700 font-medium">{{ number_format((float) $product->total_liters, 2) }} ml</td>
                                        <td class="py-3 px-4 text-right text-slate-700">{{ number_format((float) $product->ml_per_unit, 2) }} ml</td>
                                        <td class="py-3 px-4 text-right">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $product->opening_stock > 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                                {{ $product->opening_stock }} units
                                            </span>
                                        </td>
                                        <td class="py-3 px-4 text-center">
                                            <form method="POST" action="{{ route('admin.inventory.toggle-status', $product->id) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold cursor-pointer transition-colors {{ $product->status ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'bg-slate-100 text-slate-500 hover:bg-slate-200' }}">
                                                    {{ $product->status ? 'Active' : 'Inactive' }}
                                                </button>
                                            </form>
                                        </td>
                                        <td class="py-3 px-4 text-right whitespace-nowrap">
                                            <div class="inline-flex items-center gap-1.5">
                                                <a href="{{ route('admin.inventory.edit', $product->id) }}"
                                                    class="px-2.5 py-1 rounded-md bg-blue-50 text-blue-600 hover:bg-blue-100 text-[11px] font-semibold">
                                                    Edit
                                                </a>
                                                <form method="POST" action="{{ route('admin.inventory.destroy', $product->id) }}" onsubmit="return confirm('Delete {{ addslashes($product->name) }}?');" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="px-2.5 py-1 rounded-md bg-rose-50 text-rose-600 hover:bg-rose-100 text-[11px] font-semibold cursor-pointer">
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="py-10 text-center text-slate-400 text-xs">
                                            No combined products yet. Click <strong>"+ Create Product"</strong> to combine Oil &amp; Essence from Bulk Products.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($products->hasPages())
                        <div class="px-5 py-3 border-t border-slate-100">
                            {{ $products->links() }}
                        </div>
                    @endif
                </div>

                <!-- Combination History -->
                <div id="tabPanelHistory" class="hidden bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-100">
                        <h2 class="text-sm font-bold text-slate-800">Combination History</h2>
                        <p class="text-[11px] text-slate-400">Recent bulk deductions and product stock creations</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">
                                    <th class="py-2.5 px-4">Date</th>
                                    <th class="py-2.5 px-4">Item</th>
                                    <th class="py-2.5 px-4">Action</th>
                                    <th class="py-2.5 px-4 text-right">Quantity</th>
                                    <th class="py-2.5 px-4">Notes</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs">
                                @forelse($histories as $history)
                                    <tr class="hover:bg-slate-50/60">
                                        <td class="py-2.5 px-4 text-slate-500 whitespace-nowrap">{{ $history->created_at->format('d M Y, h:i A') }}</td>
                                        <td class="py-2.5 px-4 font-semibold text-slate-800">{{ $history->item_name }}</td>
                                        <td class="py-2.5 px-4">
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $history->action === 'add' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                                {{ $history->action }}
                                            </span>
                                        </td>
                                        <td class="py-2.5 px-4 text-right font-semibold text-slate-700">{{ $history->quantity }} {{ $history->unit }}</td>
                                        <td class="py-2.5 px-4 text-slate-500">{{ $history->notes }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-8 text-center text-slate-400 text-xs">No combination history yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        function switchInventoryTab(tab) {
            const productsPanel = document.getElementById('tabPanelProducts');
            const historyPanel = document.getElementById('tabPanelHistory');
            const productsBtn = document.getElementById('tabBtnProducts');
            const historyBtn = document.getElementById('tabBtnHistory');

            if (tab === 'history') {
                productsPanel.classList.add('hidden');
                historyPanel.classList.remove('hidden');
                productsBtn.classList.remove('border-blue-600', 'text-blue-600');
                productsBtn.classList.add('border-transparent', 'text-slate-500');
                historyBtn.classList.add('border-blue-600', 'text-blue-600');
                historyBtn.classList.remove('border-transparent', 'text-slate-500');
            } else {
                historyPanel.classList.add('hidden');
                productsPanel.classList.remove('hidden');
                historyBtn.classList.remove('border-blue-600', 'text-blue-600');
                historyBtn.classList.add('border-transparent', 'text-slate-500');
                productsBtn.classList.add('border-blue-600', 'text-blue-600');
                productsBtn.classList.remove('border-transparent', 'text-slate-500');
            }
        }

        function openEditModal(id, name, totalMl, mlPerUnit, units, salesPrice) {
            const form = document.getElementById('editProductForm');
            form.action = `{{ url('/admin/inventory') }}/${id}`;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_total_liters').value = totalMl;
            document.getElementById('edit_ml_per_unit').value = mlPerUnit;
            document.getElementById('edit_opening_stock').value = units;
            document.getElementById('edit_sales_price').value = salesPrice;

            const modal = document.getElementById('editProductModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeEditModal() {
            const modal = document.getElementById('editProductModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function openCreateModal() {
            const modal = document.getElementById('createProductModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            onBulkChange('oil');
            onBulkChange('essence');
            calculateUnits();
        }

        function closeCreateModal() {
            const modal = document.getElementById('createProductModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function onBulkChange(type) {
            const select = document.getElementById(type + '_bulk_id');
            const label = document.getElementById(type + '_available_text');
            const opt = select.options[select.selectedIndex];
            const remaining = opt && opt.dataset.remaining ? parseFloat(opt.dataset.remaining) : null;
            label.textContent = remaining !== null ? `Available: ${remaining.toFixed(2)} ml` : 'Available: —';
            if (type === 'essence' && opt && opt.dataset.name) {
                document.getElementById('product_name').value = opt.dataset.name;
            }
        }

        function selectAllMl(type) {
            const select = document.getElementById(type + '_bulk_id');
            const input = document.getElementById(type + '_ml');
            const opt = select.options[select.selectedIndex];
            if (opt && opt.dataset.remaining) {
                input.value = parseFloat(opt.dataset.remaining);
                calculateUnits();
            }
        }

        function syncMl(source) {
            const oilInput = document.getElementById('oil_ml');
            const essenceInput = document.getElementById('essence_ml');
            if (source === 'oil') {
                essenceInput.value = oilInput.value;
            } else if (source === 'essence') {
                oilInput.value = essenceInput.value;
            }
            calculateUnits();
        }

        function calculateFromUnits() {
            const mlPerUnit = parseFloat(document.getElementById('ml_per_unit').value) || 0;
            const totalUnits = parseInt(document.getElementById('total_units').value) || 0;
            const totalMl = mlPerUnit * totalUnits;
            const halfMl = totalMl / 2;

            document.getElementById('oil_ml').value = halfMl > 0 ? halfMl : '';
            document.getElementById('essence_ml').value = halfMl > 0 ? halfMl : '';
            document.getElementById('total_ml').value = totalMl > 0 ? totalMl.toFixed(2) : 0;

            const preview = document.getElementById('formula_preview');
            if (totalMl > 0 && mlPerUnit > 0) {
                preview.textContent = `${halfMl} ml Oil + ${halfMl} ml Essence = ${totalMl} ml ÷ ${mlPerUnit} ml/unit = ${totalUnits} unit(s)`;
            } else {
                preview.textContent = 'Enter Oil ml, Essence ml, or ml per Unit + Total Units to calculate.';
            }
        }

        function calculateUnits() {
            const oilMl = parseFloat(document.getElementById('oil_ml').value) || 0;
            const essenceMl = parseFloat(document.getElementById('essence_ml').value) || 0;
            const mlPerUnit = parseFloat(document.getElementById('ml_per_unit').value) || 0;

            const totalMl = oilMl + essenceMl;
            document.getElementById('total_ml').value = totalMl > 0 ? totalMl.toFixed(2) : 0;

            const totalUnits = mlPerUnit > 0 ? Math.floor(totalMl / mlPerUnit) : 0;
            document.getElementById('total_units').value = totalUnits;

            const preview = document.getElementById('formula_preview');
            if (totalMl > 0 && mlPerUnit > 0) {
                preview.textContent = `${oilMl} ml Oil + ${essenceMl} ml Essence = ${totalMl} ml ÷ ${mlPerUnit} ml/unit = ${totalUnits} unit(s)`;
            } else {
                preview.textContent = 'Enter Oil ml, Essence ml, and ml per Unit to calculate total units.';
            }
        }

        @if($errors->any() || session('error'))
            document.addEventListener('DOMContentLoaded', function () {
                openCreateModal();
                onBulkChange('oil');
                onBulkChange('essence');
                calculateUnits();
            });
        @endif
    </script>
</body>
</html>
