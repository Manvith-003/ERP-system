<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Bulk Product | POS System</title>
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
        .sidebar-item.active { background-color: #2563eb !important; color: #ffffff !important; }
        .sidebar-subitem { color: #94a3b8; background-color: transparent; transition: all 0.15s ease-in-out; }
        .sidebar-subitem:hover { color: #ffffff !important; background-color: rgba(255, 255, 255, 0.07) !important; }
        .sidebar-subitem.active { background-color: #2563eb !important; color: #ffffff !important; font-weight: 600; }
    </style>
</head>
<body class="h-full bg-white text-slate-800 antialiased flex overflow-hidden">

    @include('admin.sidebar')

    <div class="flex-1 flex flex-col min-h-screen overflow-hidden bg-white">
        <header class="h-16 border-b border-slate-800/80 bg-[#071322] shrink-0 flex items-center justify-end px-6"><a href="{{ route('admin.pos') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider shadow-xs transition-colors"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg><span>POS</span></a></header>

        <main class="flex-1 overflow-y-auto bg-white p-8 lg:p-10">
            <div class="max-w-[900px] space-y-6">
                <div class="flex items-center gap-4">
                    <a href="{{ route('admin.bulk-products.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider">← BACK</a>
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900">Edit Bulk Product</h1>
                        <p class="text-xs text-slate-500 mt-0.5">Editing: {{ $bulkProduct->name }}</p>
                    </div>
                </div>

                @if($errors->any())
                    <div class="p-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-xs">
                        <ul class="list-disc pl-4 space-y-1">
                            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.bulk-products.update', $bulkProduct->id) }}" method="POST" class="space-y-5 bg-white border border-slate-200 rounded-xl p-6">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5"><span class="text-rose-500">*</span> Bulk Product Name</label>
                            <input type="text" name="name" value="{{ old('name', $bulkProduct->name) }}" required class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-600">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5"><span class="text-rose-500">*</span> SKU</label>
                            <input type="text" name="sku" value="{{ old('sku', $bulkProduct->sku) }}" required class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-600">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5"><span class="text-rose-500">*</span> Type</label>
                            @php $selectedType = old('type', $bulkProduct->type ?? 'essence'); @endphp
                            <select name="type" required class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-600 bg-white">
                                <option value="essence" {{ in_array($selectedType, ['essence', 'oil']) ? 'selected' : '' }}>Essence (Oil)</option>
                                <option value="solvent" {{ $selectedType === 'solvent' ? 'selected' : '' }}>Solvent</option>
                                <option value="items" {{ $selectedType === 'items' ? 'selected' : '' }}>Items</option>
                                <option value="atomizer" {{ $selectedType === 'atomizer' ? 'selected' : '' }}>Atomizer</option>
                                <option value="carry_bag" {{ $selectedType === 'carry_bag' ? 'selected' : '' }}>Carry Bag</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">Unit</label>
                            <select name="unit_id" id="bulk_unit_id" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-600 bg-white">
                                <option value="">Select Unit</option>
                                @foreach($units as $unit)
                                    <option value="{{ $unit->id }}" data-short="{{ $unit->short_name }}" {{ old('unit_id', $bulkProduct->unit_id) == $unit->id ? 'selected' : '' }}>{{ $unit->name }} ({{ $unit->short_name }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5"><span class="text-rose-500">*</span> Total Quantity</label>
                            <input type="number" step="0.01" min="0" name="total_ml" id="bulk_total_ml" value="{{ old('total_ml', $bulkProduct->remaining_ml) }}" required class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-600">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-800 mb-1.5">Notes</label>
                        <textarea name="notes" rows="3" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-600">{{ old('notes', $bulkProduct->notes) }}</textarea>
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="status" id="status" value="1" {{ old('status', $bulkProduct->status) ? 'checked' : '' }} class="rounded border-slate-300 text-blue-600">
                        <label for="status" class="text-xs font-medium text-slate-700">Active / Enabled</label>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="px-6 py-2.5 bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider rounded-md cursor-pointer">Update Bulk Product</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
    <script>
        function calcBulkUnits() {
            const totalMl = parseFloat(document.getElementById('bulk_total_ml').value) || 0;
            const mlPerUnit = parseFloat(document.getElementById('bulk_ml_per_unit').value) || 0;
            document.getElementById('bulk_total_units').textContent = mlPerUnit > 0 ? Math.floor(totalMl / mlPerUnit) : 0;
        }
    </script>
</body>
</html>
