<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Product | Inventory | POS System</title>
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
            <header class="bg-white border-b border-slate-200/80 pl-14 pr-4 lg:px-8 py-4 sticky top-0 z-20">
                <div class="flex items-center gap-4">
                    <a href="{{ route('admin.inventory.index') }}" class="px-3.5 py-2 rounded-lg bg-blue-600 text-white text-xs font-bold hover:bg-blue-700">&larr; BACK</a>
                    <div>
                        <h1 class="text-xl font-bold text-slate-900 leading-tight">Create Product from Bulk (Oil + Essence)</h1>
                        <p class="text-xs text-slate-500 mt-0.5">Select Oil &amp; Essence from Bulk Products, enter ml from each, and set ml per Unit to calculate stock.</p>
                    </div>
                </div>
            </header>

            <div class="p-6 lg:p-8 max-w-4xl">
                @if(session('error'))
                    <div class="mb-4 p-3.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium">
                        {{ session('error') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="mb-4 p-3.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
                    <form method="POST" action="{{ route('admin.inventory.store') }}" class="p-6 space-y-5">
                        @csrf

                        <!-- Product Name -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">Product Name <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" id="product_name" value="{{ old('name') }}" required placeholder="e.g. Oud Rose Perfume 50ml" class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:border-blue-500">
                        </div>

                        <!-- Two Dropdowns: Oil & Essence from Bulk + ml inputs -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 p-4 rounded-xl bg-slate-50 border border-slate-200/80">
                            <!-- Oil -->
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-800 mb-1.5">Oil (from Bulk) <span class="text-rose-500">*</span></label>
                                    <select name="oil_bulk_id" id="oil_bulk_id" required onchange="onBulkChange('oil')" class="w-full text-xs px-3 py-2.5 rounded-lg border border-slate-300 bg-white focus:outline-none focus:border-blue-500">
                                        <option value="">-- Select Oil from Bulk --</option>
                                        @foreach($oilBulks as $bp)
                                            <option value="{{ $bp->id }}" data-remaining="{{ (float) $bp->remaining_ml }}" {{ old('oil_bulk_id') == $bp->id ? 'selected' : '' }}>
                                                {{ $bp->name }} ({{ number_format((float) $bp->remaining_ml, 2) }} ml avail)
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <div class="flex items-center justify-between mb-1.5">
                                        <label class="block text-xs font-semibold text-slate-800">Oil Milliliters (ml) <span class="text-rose-500">*</span></label>
                                        <button type="button" onclick="selectAllMl('oil')" class="px-2 py-0.5 rounded bg-blue-50 text-[11px] font-semibold text-blue-600 hover:bg-blue-100 cursor-pointer">Select All</button>
                                    </div>
                                    <input type="number" name="oil_ml" id="oil_ml" value="{{ old('oil_ml') }}" step="0.01" min="0.01" required oninput="syncMl('oil')" placeholder="e.g. 25" class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 bg-white focus:outline-none focus:border-blue-500">
                                    <span id="oil_available_text" class="text-[11px] text-slate-500 font-medium mt-1 block">Available: —</span>
                                </div>
                            </div>

                            <!-- Essence -->
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-800 mb-1.5">Essence (from Bulk) <span class="text-rose-500">*</span></label>
                                    <select name="essence_bulk_id" id="essence_bulk_id" required onchange="onBulkChange('essence')" class="w-full text-xs px-3 py-2.5 rounded-lg border border-slate-300 bg-white focus:outline-none focus:border-blue-500">
                                        <option value="">-- Select Essence from Bulk --</option>
                                        @foreach($essenceBulks as $bp)
                                            <option value="{{ $bp->id }}" data-name="{{ $bp->name }}" data-remaining="{{ (float) $bp->remaining_ml }}" {{ old('essence_bulk_id') == $bp->id ? 'selected' : '' }}>
                                                {{ $bp->name }} ({{ number_format((float) $bp->remaining_ml, 2) }} ml avail)
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <div class="flex items-center justify-between mb-1.5">
                                        <label class="block text-xs font-semibold text-slate-800">Essence Milliliters (ml) <span class="text-rose-500">*</span></label>
                                        <button type="button" onclick="selectAllMl('essence')" class="px-2 py-0.5 rounded bg-blue-50 text-[11px] font-semibold text-blue-600 hover:bg-blue-100 cursor-pointer">Select All</button>
                                    </div>
                                    <input type="number" name="essence_ml" id="essence_ml" value="{{ old('essence_ml') }}" step="0.01" min="0.01" required oninput="syncMl('essence')" placeholder="e.g. 25" class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 bg-white focus:outline-none focus:border-blue-500">
                                    <span id="essence_available_text" class="text-[11px] text-slate-500 font-medium mt-1 block">Available: —</span>
                                </div>
                            </div>
                        </div>

                        <!-- Unit Calculation Row -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-800 mb-1.5">Total Milliliters (ml)</label>
                                <input type="number" id="total_ml" value="0" readonly class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 bg-slate-50 font-semibold text-slate-800 cursor-not-allowed">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-800 mb-1.5">ml per Unit <span class="text-rose-500">*</span></label>
                                <input type="number" name="ml_per_unit" id="ml_per_unit" value="{{ old('ml_per_unit') }}" step="0.01" min="0.01" required oninput="calculateUnits(); updateProductName();" placeholder="e.g. 50" class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 bg-white focus:outline-none focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-800 mb-1.5">Total Units</label>
                                <input type="number" id="total_units" value="0" min="0" step="1" oninput="calculateFromUnits()" class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 bg-emerald-50 font-bold text-emerald-700 focus:outline-none focus:border-blue-500">
                            </div>
                        </div>
                        <p id="formula_preview" class="text-[11px] text-slate-500 -mt-2">Enter Oil ml, Essence ml, or ml per Unit + Total Units to calculate.</p>

                        <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-3">
                            <a href="{{ route('admin.inventory.index') }}" class="px-4 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Cancel</a>
                            <button type="submit" class="px-5 py-2 rounded-lg bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700 cursor-pointer">Create Product &amp; Add Stock</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <script>
        function updateProductName() {
            const essenceSelect = document.getElementById('essence_bulk_id');
            const opt = essenceSelect.options[essenceSelect.selectedIndex];
            const essenceName = opt && opt.dataset.name ? opt.dataset.name : '';
            const mlPerUnit = parseFloat(document.getElementById('ml_per_unit').value) || 0;
            if (essenceName) {
                document.getElementById('product_name').value = mlPerUnit > 0 ? `${essenceName} ${mlPerUnit}ml` : essenceName;
            }
        }

        function onBulkChange(type) {
            const select = document.getElementById(type + '_bulk_id');
            const label = document.getElementById(type + '_available_text');
            const opt = select.options[select.selectedIndex];
            const remaining = opt && opt.dataset.remaining ? parseFloat(opt.dataset.remaining) : null;
            label.textContent = remaining !== null ? `Available: ${remaining.toFixed(2)} ml` : 'Available: —';
            if (type === 'essence') {
                updateProductName();
            }
        }

        function selectAllMl(type) {
            const select = document.getElementById(type + '_bulk_id');
            const input = document.getElementById(type + '_ml');
            const opt = select.options[select.selectedIndex];
            if (opt && opt.dataset.remaining) {
                input.value = parseFloat(opt.dataset.remaining);
                syncMl(type);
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

            if (totalMl > 0 && mlPerUnit > 0 && totalUnits > 0) {
                const usedMl = totalUnits * mlPerUnit;
                if (Math.abs(totalMl - usedMl) > 0.001) {
                    const usedOil = +(usedMl * (oilMl / totalMl)).toFixed(2);
                    const usedEssence = +(usedMl - usedOil).toFixed(2);
                    document.getElementById('oil_ml').value = usedOil;
                    document.getElementById('essence_ml').value = usedEssence;
                    document.getElementById('total_ml').value = usedMl.toFixed(2);
                    document.getElementById('formula_preview').textContent = `${usedOil} ml Oil + ${usedEssence} ml Essence = ${usedMl} ml ÷ ${mlPerUnit} ml/unit = ${totalUnits} unit(s)`;
                    return;
                }
            }

            const preview = document.getElementById('formula_preview');
            if (totalMl > 0 && mlPerUnit > 0) {
                const usedMl = totalUnits * mlPerUnit;
                const remainderMl = totalMl - usedMl;
                preview.textContent = remainderMl > 0
                    ? `${oilMl} ml Oil + ${essenceMl} ml Essence = ${totalMl} ml ÷ ${mlPerUnit} ml/unit = ${totalUnits} unit(s) (Uses ${usedMl} ml; ${remainderMl.toFixed(2)} ml remains in bulk)`
                    : `${oilMl} ml Oil + ${essenceMl} ml Essence = ${totalMl} ml ÷ ${mlPerUnit} ml/unit = ${totalUnits} unit(s)`;
            } else {
                preview.textContent = 'Enter Oil ml, Essence ml, or ml per Unit + Total Units to calculate.';
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            onBulkChange('oil');
            onBulkChange('essence');
            calculateUnits();
        });
    </script>
</body>
</html>
