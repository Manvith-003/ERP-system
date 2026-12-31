<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Product | Product Manager | POS System</title>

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
        .sidebar-item:hover svg { color: #ffffff !important; }
        .sidebar-item.active { background-color: #2563eb !important; color: #ffffff !important; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35); }
        .sidebar-item.active svg { color: #ffffff !important; }
        .sidebar-subitem { color: #94a3b8; background-color: transparent; transition: all 0.15s ease-in-out; }
        .sidebar-subitem:hover { color: #ffffff !important; background-color: rgba(255, 255, 255, 0.07) !important; }
        .sidebar-subitem:hover svg { color: #ffffff !important; }
        .sidebar-subitem.active { background-color: #2563eb !important; color: #ffffff !important; font-weight: 600; }
        .sidebar-subitem.active svg { color: #ffffff !important; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #334155; }
    </style>
</head>
<body class="h-full bg-white text-slate-800 antialiased flex overflow-hidden">

    <!-- Reusable Sidebar -->
    @include('admin.sidebar')

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-h-screen overflow-hidden bg-white">
        
        <!-- Top Navigation Bar -->
        <header class="h-16 border-b border-slate-800/80 bg-[#071322] shrink-0">
        </header>

        <!-- Main Content Area (Matches Add Customer page layout) -->
        <main class="flex-1 overflow-y-auto bg-white p-8 lg:p-10">
            <div class="max-w-[1300px] space-y-6">

                <!-- Header Row: Back Button & Title -->
                <div class="flex items-center gap-4">
                    <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider transition-all shadow-xs hover:shadow cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        <span>BACK</span>
                    </a>
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900 leading-tight">Edit Product</h1>
                        <p class="text-xs text-slate-500 mt-0.5">Editing: {{ $product->name }}</p>
                    </div>
                </div>

                <!-- Product Form -->
                <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6 pt-2">
                    @csrf
                    @method('PUT')
                    
                    <!-- 1. Product Type & Bulk Product Selector -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                <span class="text-rose-500">*</span> Product Type
                            </label>
                            <div class="relative w-full">
                                <select 
                                    id="productTypeSelect" 
                                    name="product_type" 
                                    class="w-full text-xs px-3.5 py-2.5 rounded border border-blue-400 focus:outline-none focus:border-blue-600 text-slate-800 bg-white shadow-2xs appearance-none pr-8 cursor-pointer h-[42px]"
                                    onchange="onProductTypeChange(this.value)"
                                    required
                                >
                                    <option value="single" {{ old('product_type', $product->product_type) === 'single' ? 'selected' : '' }}>Single Type Product</option>
                                    <option value="variant" {{ old('product_type', $product->product_type) === 'variant' ? 'selected' : '' }}>Variant Type Product</option>
                                    <option value="atomizer" {{ old('product_type', $product->product_type) === 'atomizer' ? 'selected' : '' }}>Atomizer</option>
                                    <option value="custom" {{ old('product_type', $product->product_type) === 'custom' ? 'selected' : '' }}>Custom Product</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                <span class="text-rose-500">*</span> Name
                            </label>
                            <input 
                                type="text" 
                                name="name" 
                                placeholder="Please Enter Name" 
                                class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]"
                                required value="{{ old('name', $product->name) }}"
                            >
                        </div>
                    </div>

                    <!-- 2. Basic Information Details -->
                    <div class="space-y-3.5">

                            <!-- Category & Brand -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                        Category
                                    </label>
                                    <div class="flex items-center gap-2">
                                        <div class="relative flex-1">
                                            <select name="category_id" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white appearance-none pr-8 cursor-pointer h-[42px]">
                                                <option value="">Select Category...</option>
                                                @foreach($categories as $category)
                                                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                                @endforeach
                                            </select>
                                            <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-slate-400">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                                </svg>
                                            </div>
                                        </div>
                                        <a href="{{ route('admin.products.categories') }}" class="w-[42px] h-[42px] border border-slate-300 rounded hover:border-blue-500 hover:bg-blue-50/30 flex items-center justify-center text-slate-700 hover:text-blue-600 transition-colors shadow-2xs cursor-pointer" title="Add Category">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-800 mb-1.5">Brand</label>
                                    <div class="flex items-center gap-2">
                                        <div class="relative flex-1">
                                            <select name="brand_id" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white appearance-none pr-8 cursor-pointer h-[42px]">
                                                <option value="" selected>Select Brand...</option>
                                                @foreach($brands as $brand)
                                                    <option value="{{ $brand->id }}" {{ old('brand_id', $product->brand_id) == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                                                @endforeach
                                            </select>
                                            <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-slate-400">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                                </svg>
                                            </div>
                                        </div>
                                        <a href="{{ route('admin.products.brands') }}" class="w-[42px] h-[42px] border border-slate-300 rounded hover:border-blue-500 hover:bg-blue-50/30 flex items-center justify-center text-slate-700 hover:text-blue-600 transition-colors shadow-2xs cursor-pointer" title="Add Brand">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Unit & Quantity Alert -->
                            <div class="hidden grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                        <span class="text-rose-500">*</span> Unit
                                    </label>
                                    <div class="flex items-center gap-2">
                                        <div class="relative flex-1">
                                            <select name="unit_id" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white appearance-none pr-8 cursor-pointer h-[42px]">
                                                <option value="" disabled selected>Select Unit...</option>
                                                @foreach($units as $unit)
                                                    <option value="{{ $unit->id }}" {{ old('unit_id', $product->unit_id) == $unit->id ? 'selected' : '' }}>{{ $unit->name }} ({{ $unit->short_name }})</option>
                                                @endforeach
                                            </select>
                                            <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-slate-400">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                                </svg>
                                            </div>
                                        </div>
                                        <a href="{{ route('admin.settings.units') }}" class="w-[42px] h-[42px] border border-slate-300 rounded hover:border-blue-500 hover:bg-blue-50/30 flex items-center justify-center text-slate-700 hover:text-blue-600 transition-colors shadow-2xs cursor-pointer" title="Add Unit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-800 mb-1.5 flex items-center gap-1">
                                        Quantity Alert
                                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </label>
                                    <input 
                                        type="number" 
                                        name="quantity_alert" 
                                        placeholder="Please Enter Quantity Alert" 
                                        class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]" value="{{ old('quantity_alert', $product->quantity_alert) }}"
                                    >
                                </div>
                            </div>

                            <!-- Barcode Symbology & Item Code -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                        <span class="text-rose-500">*</span> Barcode Symbology
                                    </label>
                                    <div class="relative">
                                        <select name="barcode_symbology" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white appearance-none pr-8 cursor-pointer h-[42px]">
                                            <option value="CODE128" selected>CODE128</option>
                                            <option value="CODE39">CODE39</option>
                                            <option value="EAN8">EAN8</option>
                                            <option value="EAN13">EAN13</option>
                                            <option value="UPC">UPC</option>
                                        </select>
                                        <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-slate-400">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                                <div id="topItemCodeWrapper" class="{{ old('product_type', $product->product_type) === 'variant' ? 'hidden' : '' }}">
                                    <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                        <span class="text-rose-500">*</span> Item Code
                                    </label>
                                    <div class="relative flex items-center">
                                        <input 
                                            type="text" 
                                            name="item_code" 
                                            placeholder="Please Enter Item Code" 
                                            class="w-full text-xs px-3.5 pr-16 py-2.5 rounded border border-blue-400 focus:outline-none focus:border-blue-600 placeholder:text-slate-400 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]"
                                            required value="{{ old('item_code', $product->item_code) }}"
                                        >
                                        <div class="absolute inset-y-0 right-0 flex items-center gap-1.5 pr-3 text-slate-600">
                                            <svg class="w-4 h-4 cursor-pointer hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" title="Generate Barcode">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                                            </svg>
                                            <svg class="w-4 h-4 cursor-pointer hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" title="Scan with camera">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                        </div>

                    </div>

                    <div id="topBulkRecipeWrapper" class="{{ old('product_type', $product->product_type) === 'variant' ? 'hidden' : '' }} grid grid-cols-1 md:grid-cols-5 gap-3 bg-slate-50 p-3.5 rounded-lg border border-slate-200">
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                <span class="text-rose-500">*</span> Total ML (per Product)
                            </label>
                            <input type="number" name="ml_per_unit" id="ml_per_unit" min="0" step="0.01" value="{{ old('ml_per_unit', $product->ml_per_unit) }}" placeholder="e.g. 100" oninput="const h = this.value !== '' ? (parseFloat(this.value) / 2).toFixed(2) : ''; document.getElementById('oil_ml_per_unit').value = h; document.getElementById('essence_ml_per_unit').value = h;" class="w-full text-xs px-3 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white h-[42px]" required>
                        </div>
                        <div class="bulk-recipe-oil-essence-field {{ old('product_type', $product->product_type) === 'custom' ? 'hidden' : '' }}">
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">Solvent (from Bulk)</label>
                            <select name="oil_bulk_id" id="oil_bulk_id" class="w-full text-xs px-3 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white h-[42px]">
                                <option value="">Select Solvent Bulk...</option>
                                @foreach(($bulkProducts ?? collect())->where('type', 'solvent') as $bp)
                                    <option value="{{ $bp->id }}" {{ old('oil_bulk_id', $product->oil_bulk_id) == $bp->id ? 'selected' : '' }}>{{ $bp->name }} ({{ number_format((float) $bp->remaining_ml, 2) }} ml)</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="bulk-recipe-oil-essence-field {{ old('product_type', $product->product_type) === 'custom' ? 'hidden' : '' }}">
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">Solvent ML / Product</label>
                            <input type="number" name="oil_ml_per_unit" id="oil_ml_per_unit" min="0" step="0.01" value="{{ old('oil_ml_per_unit', $product->oil_ml_per_unit) }}" placeholder="e.g. 30" class="w-full text-xs px-3 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white h-[42px]">
                        </div>
                        <div class="bulk-recipe-oil-essence-field {{ old('product_type', $product->product_type) === 'custom' ? 'hidden' : '' }}">
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">Essence (from Bulk)</label>
                            <select name="essence_bulk_id" id="essence_bulk_id" class="w-full text-xs px-3 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white h-[42px]">
                                <option value="">Select Essence Bulk...</option>
                                @foreach(($bulkProducts ?? collect())->where('type', 'essence') as $bp)
                                    <option value="{{ $bp->id }}" {{ old('essence_bulk_id', $product->essence_bulk_id) == $bp->id ? 'selected' : '' }}>{{ $bp->name }} ({{ number_format((float) $bp->remaining_ml, 2) }} ml)</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="bulk-recipe-oil-essence-field {{ old('product_type', $product->product_type) === 'custom' ? 'hidden' : '' }}">
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">Essence ML / Product</label>
                            <input type="number" name="essence_ml_per_unit" id="essence_ml_per_unit" min="0" step="0.01" value="{{ old('essence_ml_per_unit', $product->essence_ml_per_unit) }}" placeholder="e.g. 70" class="w-full text-xs px-3 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white h-[42px]">
                        </div>
                    </div>

                    @php
                        $bulkItemsList = ($bulkProducts ?? collect())->where('type', 'items');
                        $savedBulkItems = collect($product->bulk_items ?? [])->keyBy('bulk_product_id');
                    @endphp
                    @if($bulkItemsList->count() > 0)
                    <div id="topBulkItemsWrapper" class="{{ old('product_type', $product->product_type) === 'variant' ? 'hidden' : '' }} bg-slate-50 p-3 rounded-lg border border-slate-200 space-y-2">
                        <div class="text-xs font-semibold text-slate-800">Select Items</div>
                        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-2">
                            @foreach($bulkItemsList as $bi)
                                @php
                                    $savedItem = $savedBulkItems->get($bi->id);
                                    $isChecked = (bool) old("bulk_items.{$bi->id}.selected", $savedItem ? true : false);
                                    $savedQty = old("bulk_items.{$bi->id}.qty", $savedItem['qty'] ?? '');
                                @endphp
                                <div class="flex items-center justify-between gap-2 bg-white px-2.5 py-1.5 rounded border border-slate-200">
                                    <label class="flex items-center gap-2 text-xs text-slate-700 font-medium cursor-pointer truncate">
                                        <input type="checkbox" name="bulk_items[{{ $bi->id }}][selected]" value="1"
                                            {{ $isChecked ? 'checked' : '' }}
                                            onchange="const q = document.getElementById('bulk_item_qty_{{ $bi->id }}'); q.disabled = !this.checked; if(this.checked && !q.value) q.value = 1;"
                                            class="w-3.5 h-3.5 rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer shrink-0">
                                        <span class="truncate" title="{{ $bi->name }}">{{ $bi->name }}</span>
                                    </label>
                                    <input type="number" name="bulk_items[{{ $bi->id }}][qty]" id="bulk_item_qty_{{ $bi->id }}"
                                        min="0.01" step="0.01" placeholder="Qty" value="{{ $savedQty }}"
                                        {{ $isChecked ? '' : 'disabled' }}
                                        class="w-16 text-xs px-2 py-1 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white disabled:bg-slate-100 disabled:text-slate-400 shrink-0">
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- 3. Dynamic Section: Single Type Product (Price & Tax) -->
                    <div id="atomizerDetailsWrapper" class="{{ old('product_type', $product->product_type) === 'atomizer' ? '' : 'hidden' }} grid grid-cols-1 md:grid-cols-3 gap-4 bg-slate-50/70 border border-slate-200 rounded-lg p-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">Atomizer Type (from Bulk)</label>
                            <select name="bulk_product_id" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-600 bg-white">
                                <option value="">Select Atomizer Bulk...</option>
                                @foreach($bulkProducts->where('type', 'atomizer') as $bp)
                                    <option value="{{ $bp->id }}" {{ old('bulk_product_id', $product->bulk_product_id) == $bp->id ? 'selected' : '' }}>
                                        {{ $bp->name }} (SKU: {{ $bp->sku }} • {{ rtrim(rtrim(number_format((float)$bp->remaining_ml, 2), '0'), '.') }} {{ $bp->unit?->short_name ?? 'ml' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">Discount (%)</label>
                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                name="discount"
                                value="{{ old('discount', $product->discount) }}"
                                placeholder="e.g. 10"
                                class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-600 bg-white"
                            >
                        </div>
                    </div>
                    <div id="singleProductSection" class="space-y-5 pt-3">
                        <div id="priceAndTaxWrapper" class="{{ old('product_type', $product->product_type) === 'custom' ? 'hidden' : '' }} space-y-5">
                        <div class="border-b border-slate-200 pb-2">
                            <h3 class="text-sm font-bold text-slate-900">Price & Tax</h3>
                        </div>

                        <!-- Row 1: Total Milliliters, ml per Unit, Total Units, Opening Stock Date -->
                        <div class="hidden grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <label class="block text-xs font-semibold text-slate-800">Total Milliliters (ml)</label>
                                    <button type="button" id="selectAllBulkMlBtn" onclick="selectAllBulkMl()" class="px-2 py-0.5 rounded bg-blue-50 text-[11px] font-semibold text-blue-600 hover:bg-blue-100 cursor-pointer">Select All</button>
                                </div>
                                <input 
                                    type="number" 
                                    name="total_liters" 
                                    id="total_liters"
                                    step="0.01"
                                    min="0"
                                    placeholder="e.g. 1000" 
                                    class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]" value="{{ old('total_liters', $product->total_liters) }}"
                                >
                                <span id="bulkAvailableInline" class="text-[11px] text-slate-500 font-medium mt-1 block">Available: —</span>
                            </div>
                        <input type="hidden" name="opening_stock" id="opening_stock" value="{{ old('opening_stock', $product->opening_stock ?? 0) }}">
                        <script>
                            document.addEventListener('DOMContentLoaded', function () {
                                const typeSelect = document.querySelector('select[name="product_type"]');
                                const topWrapper = document.getElementById('topBulkRecipeWrapper');
                                const topMlInput = document.getElementById('ml_per_unit');

                                function syncProductTypeUI() {
                                    const isVariant = typeSelect && typeSelect.value === 'variant';
                                    if (topWrapper) topWrapper.classList.toggle('hidden', isVariant);
                                    if (topMlInput) {
                                        if (isVariant) topMlInput.removeAttribute('required');
                                        else topMlInput.setAttribute('required', 'required');
                                    }
                                }

                                if (typeSelect) {
                                    typeSelect.addEventListener('change', syncProductTypeUI);
                                    syncProductTypeUI();
                                }
                            });
                        </script>
                        </div>
                        <script>
                            document.addEventListener('DOMContentLoaded', function () {
                                const totalLitersInput = document.getElementById('total_liters');
                                const mlPerUnitInput = document.getElementById('ml_per_unit');
                                const totalUnitsInput = document.getElementById('opening_stock');

                                const existingProductBulkId = '{{ $product->bulk_product_id ?? '' }}';
                                const existingProductCurrentMl = {{ (float)($product->opening_stock ?? 0) * (float)($product->ml_per_unit ?? 0) }};

                                function getMaxAllowedBulkMl() {
                                    const bulkSelect = document.getElementById('bulk_product_id');
                                    if (!bulkSelect || !bulkSelect.value) return 0;
                                    const bulkRemaining = parseFloat(bulkSelect.options[bulkSelect.selectedIndex].getAttribute('data-remaining') || 0);
                                    const productMl = (bulkSelect.value == existingProductBulkId) ? existingProductCurrentMl : 0;
                                    return bulkRemaining + productMl;
                                }

                                function calculateTotalUnits() {
                                    const maxAllowed = getMaxAllowedBulkMl();
                                    let ml = parseFloat(totalLitersInput.value) || 0;
                                    if (maxAllowed > 0 && ml > maxAllowed) {
                                        ml = maxAllowed;
                                        totalLitersInput.value = maxAllowed;
                                    }
                                    const mlPerUnit = parseFloat(mlPerUnitInput.value) || 0;
                                    if (ml > 0 && mlPerUnit > 0) {
                                        totalUnitsInput.value = Math.floor(ml / mlPerUnit);
                                    } else {
                                        totalUnitsInput.value = 0;
                                    }
                                }

                                totalLitersInput.addEventListener('input', calculateTotalUnits);
                                mlPerUnitInput.addEventListener('input', calculateTotalUnits);
                                totalUnitsInput.addEventListener('input', function () {
                                    const mlPerUnit = parseFloat(mlPerUnitInput.value) || 0;
                                    let units = parseInt(totalUnitsInput.value) || 0;
                                    if (mlPerUnit > 0) {
                                        const maxAllowed = getMaxAllowedBulkMl();
                                        let neededMl = units * mlPerUnit;
                                        if (maxAllowed > 0 && neededMl > maxAllowed) {
                                            units = Math.floor(maxAllowed / mlPerUnit);
                                            totalUnitsInput.value = units;
                                            neededMl = units * mlPerUnit;
                                        }
                                        totalLitersInput.value = neededMl;
                                    }
                                });

                                const bulkSelect = document.getElementById('bulk_product_id');
                                if (bulkSelect && bulkSelect.value) {
                                    if (existingProductCurrentMl > 0) {
                                        totalLitersInput.value = existingProductCurrentMl;
                                    }
                                    onBulkProductSelect(bulkSelect, true);
                                    calculateTotalUnits();
                                }
                            });
                        </script>

                        <!-- Row 2: Sales Price, MRP, Tax -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                            <div>
                                <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                    <span class="text-rose-500">*</span> Sales Price
                                </label>
                                <div class="flex items-stretch rounded border border-slate-300 overflow-hidden shadow-2xs h-[42px] focus-within:border-blue-500 transition-colors">
                                    <span class="inline-flex items-center px-3 bg-slate-50 border-r border-slate-300 text-xs text-slate-600 font-medium select-none">Rs</span>
                                    <input type="number" step="0.01" name="sales_price" value="{{ old('sales_price', $product->sales_price ?? 0) }}" class="flex-1 text-xs px-3 focus:outline-none text-slate-800 bg-white" required>
                                    <select name="sales_tax_type" class="border-l border-slate-300 px-2.5 text-xs text-slate-700 bg-slate-50 focus:outline-none cursor-pointer">
                                        <option value="without_tax" {{ old('sales_tax_type', $product->sales_tax_type) === 'without_tax' ? 'selected' : '' }}>Without T...</option>
                                        <option value="with_tax" {{ old('sales_tax_type', $product->sales_tax_type) === 'with_tax' ? 'selected' : '' }}>With Tax</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-800 mb-1.5">MRP</label>
                                <div class="flex items-stretch rounded border border-slate-300 overflow-hidden shadow-2xs h-[42px] focus-within:border-blue-500 transition-colors">
                                    <span class="inline-flex items-center px-3 bg-slate-50 border-r border-slate-300 text-xs text-slate-600 font-medium select-none">Rs</span>
                                    <input type="number" step="0.01" name="mrp" value="{{ old('mrp', $product->mrp ?? 0) }}" class="flex-1 text-xs px-3 focus:outline-none text-slate-800 bg-white">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-800 mb-1.5">Tax</label>
                                <div class="flex items-center gap-2">
                                    <div class="relative flex-1">
                                        <select name="tax" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white appearance-none pr-8 cursor-pointer h-[42px]">
                                            <option value="">Select Tax...</option>
                                            <option value="none" {{ old('tax', $product->tax) === 'none' ? 'selected' : '' }}>No Tax (0%)</option>
                                            <option value="gst5" {{ old('tax', $product->tax) === 'gst5' ? 'selected' : '' }}>GST 5%</option>
                                            <option value="gst12" {{ old('tax', $product->tax) === 'gst12' ? 'selected' : '' }}>GST 12%</option>
                                            <option value="gst18" {{ old('tax', $product->tax) === 'gst18' ? 'selected' : '' }}>GST 18%</option>
                                        </select>
                                        <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-slate-400">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <button type="button" class="w-[42px] h-[42px] border border-slate-300 rounded hover:border-blue-500 hover:bg-blue-50/30 flex items-center justify-center text-slate-700 hover:text-blue-600 transition-colors shadow-2xs cursor-pointer" title="Add Tax">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- 4. Dynamic Section: Variant Type Product (Variants Details) -->
                    </div>
                    <div id="variantProductSection" class="hidden space-y-5 pt-3">
                        <div class="border-b border-slate-200 pb-2">
                            <h3 class="text-sm font-bold text-slate-900">Variants Details</h3>
                        </div>

                        <!-- Tax Dropdown -->
                        <div class="max-w-xs">
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">Tax</label>
                            <div class="flex items-center gap-2">
                                <div class="relative flex-1">
                                    <select name="variant_tax" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white appearance-none pr-8 cursor-pointer h-[42px]">
                                        <option value="" selected>Select Tax...</option>
                                        <option value="none">No Tax (0%)</option>
                                        <option value="gst5">GST 5%</option>
                                        <option value="gst18">GST 18%</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </div>
                                </div>
                                <button type="button" class="w-[42px] h-[42px] border border-slate-300 rounded hover:border-blue-500 hover:bg-blue-50/30 flex items-center justify-center text-slate-700 hover:text-blue-600 transition-colors shadow-2xs cursor-pointer" title="Add Tax">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Info Banner matching screenshot -->
                        <div class="flex items-center gap-2.5 px-4 py-3 rounded-md bg-sky-50 border border-sky-200 text-sky-800 text-xs">
                            <svg class="w-4 h-4 text-sky-500 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                            </svg>
                            <span>Select Variant and Variant Type From Below Dropdown and Then Click on + Add Variation Button</span>
                        </div>

                        <!-- Select Variation & Value Row (Size only) -->
                        <div class="flex flex-wrap items-center gap-3">
                            <div class="w-36">
                                <input type="text" id="variationSelect" value="Size" readonly class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-200 bg-slate-50 text-slate-700 font-semibold h-[42px]">
                            </div>

                            <div class="w-60 sm:w-72">
                                <input type="text" id="variantValueSelect" placeholder="Enter Size Name (e.g. 50ml, 100ml, Small)" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white shadow-2xs h-[42px]">
                            </div>

                            <button 
                                type="button" 
                                onclick="addVariantRow()"
                                class="inline-flex items-center gap-1.5 px-4 h-[42px] rounded border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-medium transition-colors shadow-2xs cursor-pointer"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                <span>Add Variation</span>
                            </button>
                        </div>

                        <!-- Variants List (2-Row Cards) -->
                        <div id="variantsTableBody" class="space-y-4">
                            <div id="noVariantsRow" class="rounded border border-slate-200 bg-white py-12 text-center text-slate-400">
                                <div class="w-12 h-12 mx-auto mb-2 text-slate-300">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                    </svg>
                                </div>
                                <span class="text-xs">No data</span>
                            </div>
                        </div>

                    </div>

                    <!-- 5. Dynamic Section: Service Type Product (Service Details) -->
                    <div id="serviceProductSection" class="hidden space-y-5 pt-3">
                        <div class="border-b border-slate-200 pb-2">
                            <h3 class="text-sm font-bold text-slate-900">Variants Details</h3>
                        </div>

                        <!-- Tax -->
                        <div class="max-w-xs">
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">Tax</label>
                            <div class="flex items-center gap-2">
                                <div class="relative flex-1">
                                    <select name="service_tax" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white appearance-none pr-8 cursor-pointer h-[42px]">
                                        <option value="" selected>Select Tax...</option>
                                        <option value="none">No Tax (0%)</option>
                                        <option value="gst18">GST 18%</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                    </div>
                                </div>
                                <button type="button" class="w-[42px] h-[42px] border border-slate-300 rounded hover:border-blue-500 hover:bg-blue-50/30 flex items-center justify-center text-slate-700 hover:text-blue-600 transition-colors shadow-2xs cursor-pointer" title="Add Tax">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                </button>
                            </div>
                        </div>

                        <!-- Sales Price -->
                        <div class="max-w-md">
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                <span class="text-rose-500">*</span> Sales Price
                            </label>
                            <div class="flex items-stretch rounded border border-slate-300 overflow-hidden shadow-2xs h-[42px] focus-within:border-blue-500 transition-colors">
                                <span class="inline-flex items-center px-3 bg-slate-50 border-r border-slate-300 text-xs text-slate-600 font-medium select-none">Rs</span>
                                <input type="number" step="0.01" name="service_sales_price" value="0" class="flex-1 text-xs px-3 focus:outline-none text-slate-800 bg-white">
                                <select name="service_tax_type" class="border-l border-slate-300 px-2.5 text-xs text-slate-700 bg-slate-50 focus:outline-none cursor-pointer">
                                    <option value="without_tax">Without T...</option>
                                    <option value="with_tax">With Tax</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <!-- Description -->
                    <div id="productDescriptionWrapper" class="{{ old('product_type', $product->product_type) === 'custom' ? 'hidden' : '' }} space-y-4 pt-2">
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">Description</label>
                            <textarea 
                                name="description" 
                                rows="4" 
                                placeholder="Please Enter Description" 
                                class="w-full text-xs p-3.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white shadow-2xs transition-colors resize-y"
                            >{{ old('description', $product->description) }}</textarea>
                        </div>
                    </div>

                    <!-- 6. Specifications (Key - Value dynamic rows) -->
                    <div class="hidden bg-white rounded-xl border border-slate-200 shadow-2xs p-6 space-y-4">
                        <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                            <div>
                                <h3 class="text-sm font-bold text-slate-900">6. Specifications</h3>
                                <p class="text-[11px] text-slate-400 mt-0.5">Add custom technical parameters, attributes, or material details.</p>
                            </div>
                            <button 
                                type="button" 
                                onclick="addSpecificationRow()" 
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white border border-slate-300 hover:border-blue-500 hover:text-blue-600 text-slate-700 text-xs font-semibold rounded-md shadow-2xs transition-colors cursor-pointer"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                                <span>Add Row</span>
                            </button>
                        </div>

                        <div id="specificationsContainer" class="space-y-2.5">
                            <div class="grid grid-cols-12 gap-3 items-center spec-row">
                                <div class="col-span-4">
                                    <input 
                                        type="text" 
                                        name="specifications[0][key]" 
                                        placeholder="Key (e.g. Color, Battery, Material)" 
                                        class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white shadow-2xs h-[38px]"
                                    >
                                </div>
                                <div class="col-span-7">
                                    <input 
                                        type="text" 
                                        name="specifications[0][value]" 
                                        placeholder="Value (e.g. Midnight Blue, 5000 mAh)" 
                                        class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white shadow-2xs h-[38px]"
                                    >
                                </div>
                                <div class="col-span-1 text-center">
                                    <button 
                                        type="button" 
                                        onclick="removeSpecRow(this)" 
                                        class="p-1.5 text-slate-400 hover:text-rose-500 transition-colors cursor-pointer"
                                        title="Remove row"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 5. Product Images & Media (Featured Image, Gallery, Video, Catalog) -->
                    <div id="productImagesWrapper" class="{{ old('product_type', $product->product_type) === 'custom' ? 'hidden' : '' }} bg-white rounded-xl border border-slate-200 shadow-2xs p-6 space-y-6">
                        <div class="border-b border-slate-200 pb-3">
                            <h3 class="text-sm font-bold text-slate-900">Product Images & Media</h3>
                            <p class="text-[11px] text-slate-400 mt-0.5">Manage the primary featured cover photo, photo gallery, digital brochure catalog, and product video.</p>
                        </div>

                        <!-- Side-by-side Images Grid: Featured Image (Left) + Gallery Images (Right) -->
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                            
                            <!-- Left: Featured Image (Cover Photo) -->
                            <div class="lg:col-span-4 space-y-2">
                                <div class="flex items-center justify-between">
                                    <label class="block text-xs font-semibold text-slate-800">
                                        Featured Image <span class="text-slate-400 font-normal">(Cover Photo)</span>
                                    </label>
                                    <span class="text-[10px] text-blue-600 bg-blue-50 px-2 py-0.5 rounded font-medium">Main</span>
                                </div>
                                <label class="relative flex flex-col items-center justify-center w-full h-48 border-2 border-dashed border-slate-300 hover:border-blue-500 rounded-xl cursor-pointer bg-slate-50/50 hover:bg-slate-50 transition-colors group overflow-hidden">
                                    <div id="featuredPlaceholder" class="{{ $product->image ? 'hidden' : '' }} flex flex-col items-center justify-center text-slate-400 group-hover:text-blue-600 p-4 text-center">
                                        <div class="w-10 h-10 rounded-full bg-slate-100 group-hover:bg-blue-50 flex items-center justify-center mb-2 transition-colors">
                                            <svg class="w-5 h-5 text-slate-400 group-hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                        <span class="text-xs font-semibold text-slate-700">Click to upload cover</span>
                                        <span class="text-[10px] text-slate-400 mt-0.5">PNG, JPG, WEBP up to 5MB</span>
                                    </div>
                                    <img id="featuredPreviewImg" src="{{ $product->image ? asset('storage/' . ltrim($product->image, '/')) : '' }}" alt="Featured preview" class="{{ $product->image ? '' : 'hidden' }} absolute inset-0 w-full h-full object-cover">
                                    <input type="file" id="featuredImageInput" name="product_image" class="hidden" accept="image/*" onchange="previewFeaturedImage(this)">
                                </label>
                            </div>

                    </div>



                    <!-- 10. Footer Action Buttons: Create & Cancel -->
                    <div id="footerActionButtons" class="pt-8 border-t border-slate-200 flex items-center justify-end gap-3">
                        <button 
                            type="submit" 
                            class="inline-flex items-center gap-2 px-6 py-2.5 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-semibold transition-all shadow-sm hover:shadow-md active:scale-[0.99] cursor-pointer"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                            </svg>
                            <span>Update Product</span>
                        </button>

                        <a 
                            href="{{ route('admin.products.index') }}" 
                            class="px-5 py-2.5 rounded-md border border-slate-300 hover:bg-slate-50 text-slate-700 bg-white text-xs font-semibold transition-all shadow-2xs hover:border-slate-400 text-center"
                        >
                            Cancel
                        </a>
                    </div>

                </form>

            </div>
        </main>
    </div>

    <!-- Script to toggle dynamic sections based on selected product type -->
    <script>
        function onProductTypeChange(type) {
            const singleSec = document.getElementById('singleProductSection');
            const variantSec = document.getElementById('variantProductSection');
            const serviceSec = document.getElementById('serviceProductSection');
            const topBulkRecipe = document.getElementById('topBulkRecipeWrapper');
            const topBulkItems = document.getElementById('topBulkItemsWrapper');
            const topItemCode = document.getElementById('topItemCodeWrapper');
            const atomizerDetails = document.getElementById('atomizerDetailsWrapper');
            const descWrapper = document.getElementById('productDescriptionWrapper');
            const imagesWrapper = document.getElementById('productImagesWrapper');
            const priceAndTaxWrapper = document.getElementById('priceAndTaxWrapper');

            singleSec.classList.add('hidden');
            singleSec.querySelectorAll('input, select, textarea').forEach(el => el.disabled = true);
            variantSec.classList.add('hidden');
            variantSec.querySelectorAll('input, select, textarea').forEach(el => el.disabled = true);
            serviceSec.classList.add('hidden');
            serviceSec.querySelectorAll('input, select, textarea').forEach(el => el.disabled = true);
            if (atomizerDetails) atomizerDetails.classList.add('hidden');
            if (descWrapper) descWrapper.classList.remove('hidden');
            if (imagesWrapper) {
                imagesWrapper.classList.remove('hidden');
                imagesWrapper.querySelectorAll(':scope > div:not(#footerActionButtons)').forEach(el => el.classList.remove('hidden'));
            }
            if (priceAndTaxWrapper) {
                priceAndTaxWrapper.classList.remove('hidden');
                priceAndTaxWrapper.querySelectorAll('input, select').forEach(el => el.disabled = false);
            }
            if (topItemCode) {
                topItemCode.classList.remove('hidden');
                topItemCode.querySelectorAll('input').forEach(el => el.disabled = false);
            }

            if (type === 'single') {
                singleSec.classList.remove('hidden');
                singleSec.querySelectorAll('input, select, textarea').forEach(el => el.disabled = false);
                if (topBulkRecipe) {
                    topBulkRecipe.classList.remove('hidden');
                    topBulkRecipe.style.display = '';
                    topBulkRecipe.querySelectorAll('input, select').forEach(el => el.disabled = false);
                    topBulkRecipe.querySelectorAll('.bulk-recipe-oil-essence-field').forEach(el => el.classList.remove('hidden'));
                }
                if (topBulkItems) topBulkItems.classList.remove('hidden');
                if (topItemCode) topItemCode.classList.remove('hidden');
            } else if (type === 'custom') {
                singleSec.classList.remove('hidden');
                singleSec.querySelectorAll('input, select, textarea').forEach(el => el.disabled = false);
                if (priceAndTaxWrapper) {
                    priceAndTaxWrapper.classList.add('hidden');
                    priceAndTaxWrapper.querySelectorAll('input, select').forEach(el => el.disabled = true);
                }
                if (descWrapper) descWrapper.classList.add('hidden');
                if (imagesWrapper) {
                    imagesWrapper.querySelectorAll(':scope > div:not(#footerActionButtons)').forEach(el => el.classList.add('hidden'));
                }
                if (topBulkRecipe) {
                    topBulkRecipe.classList.remove('hidden');
                    topBulkRecipe.style.display = '';
                    topBulkRecipe.querySelectorAll('input, select').forEach(el => el.disabled = false);
                    topBulkRecipe.querySelectorAll('.bulk-recipe-oil-essence-field').forEach(el => {
                        el.classList.add('hidden');
                        el.querySelectorAll('input, select').forEach(inp => inp.disabled = true);
                    });
                }
                if (topBulkItems) topBulkItems.classList.remove('hidden');
                if (topItemCode) topItemCode.classList.remove('hidden');
            } else if (type === 'atomizer') {
                singleSec.classList.remove('hidden');
                singleSec.querySelectorAll('input, select, textarea').forEach(el => el.disabled = false);
                if (atomizerDetails) atomizerDetails.classList.remove('hidden');
                if (topBulkRecipe) {
                    topBulkRecipe.classList.add('hidden');
                    topBulkRecipe.style.display = 'none';
                    topBulkRecipe.querySelectorAll('input, select').forEach(el => el.disabled = true);
                }
                if (topBulkItems) topBulkItems.classList.remove('hidden');
                if (topItemCode) topItemCode.classList.remove('hidden');
            } else if (type === 'variant') {
                variantSec.classList.remove('hidden');
                variantSec.querySelectorAll('input, select, textarea').forEach(el => el.disabled = false);
                if (topBulkRecipe) {
                    topBulkRecipe.classList.add('hidden');
                    topBulkRecipe.querySelectorAll('input, select').forEach(el => el.disabled = true);
                }
                if (topBulkItems) topBulkItems.classList.add('hidden');
                if (topItemCode) {
                    topItemCode.classList.add('hidden');
                    topItemCode.querySelectorAll('input').forEach(el => el.disabled = true);
                }
            } else if (type === 'service') {
                serviceSec.classList.remove('hidden');
                serviceSec.querySelectorAll('input, select, textarea').forEach(el => el.disabled = false);
                if (topBulkRecipe) {
                    topBulkRecipe.classList.add('hidden');
                    topBulkRecipe.querySelectorAll('input, select').forEach(el => el.disabled = true);
                }
                if (topBulkItems) topBulkItems.classList.add('hidden');
            }
        }

        let variantRowIndex = 0;

        function addVariantRow(prefill = null) {
            const valInput = document.getElementById('variantValueSelect');
            const value = prefill ? (prefill.size_name || '') : valInput.value.trim();

            if (!value) {
                alert('Please enter a Size Name first.');
                return;
            }

            const tbody = document.getElementById('variantsTableBody');
            const noData = document.getElementById('noVariantsRow');
            if (noData) noData.remove();

            const idx = variantRowIndex++;
            const randomCode = prefill ? (prefill.item_code || '') : Math.floor(100000000 + Math.random() * 900000000).toString();
            const vTotalMl = prefill ? (prefill.total_ml ?? '') : '';
            const vMlPerUnit = prefill ? (prefill.ml_per_unit ?? '') : '';
            const vTotalUnits = prefill ? (prefill.total_units ?? 0) : 0;
            const vOpeningStock = prefill ? (prefill.opening_stock ?? 0) : 0;
            const vSalesPrice = prefill ? (prefill.sales_price ?? '0.00') : '0.00';
            const vMrp = prefill ? (prefill.mrp ?? '0.00') : '0.00';

            const card = document.createElement('div');
            card.className = 'variant-card rounded-lg border border-slate-200 bg-white p-4 space-y-4 shadow-2xs';
            card.innerHTML = `
                <input type="hidden" name="variants[${idx}][size_name]" value="${value}">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded border border-dashed border-slate-300 flex items-center justify-center text-slate-400 bg-slate-50">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        </div>
                        <span class="text-xs font-semibold text-slate-500">Size:</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200">${value}</span>
                    </div>
                    <button type="button" onclick="this.closest('.variant-card').remove(); updateVariantBulkHints();" class="inline-flex items-center gap-1 px-2.5 py-1 rounded border border-rose-200 text-rose-600 hover:bg-rose-50 text-[11px] font-medium cursor-pointer" title="Delete">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        <span>Remove</span>
                    </button>
                </div>

                <!-- Row 1: Item Code, Total ML, ml per Unit, Total Units, Opening Stock -->
                <!-- Row 1: Item Code, Sales Price, MRP -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-700 mb-1">Item Code</label>
                        <input type="text" name="variants[${idx}][item_code]" value="${randomCode}" class="w-full text-xs px-3 py-2 rounded border border-slate-300 focus:outline-none focus:border-blue-500 bg-white">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-700 mb-1">Sales Price (Rs)</label>
                        <input type="number" name="variants[${idx}][sales_price]" value="${vSalesPrice}" step="0.01" min="0" class="w-full text-xs px-3 py-2 rounded border border-slate-300 focus:outline-none focus:border-blue-500 bg-white">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-700 mb-1">MRP (Rs)</label>
                        <input type="number" name="variants[${idx}][mrp]" value="${vMrp}" step="0.01" min="0" class="w-full text-xs px-3 py-2 rounded border border-slate-300 focus:outline-none focus:border-blue-500 bg-white">
                    </div>
                </div>

                <!-- Row 2: Total ML, Oil Bulk, Essence Bulk -->
                <div class="grid grid-cols-1 md:grid-cols-5 gap-3 bg-slate-50 p-3 rounded-lg border border-slate-200">
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-700 mb-1"><span class="text-rose-500">*</span> Total ML</label>
                        <input type="number" name="variants[${idx}][ml_per_unit]" value="${vMlPerUnit}" min="0" step="0.01" placeholder="e.g. 100" oninput="splitVariantMl(this)" class="w-full text-xs px-3 py-2 rounded border border-slate-300 focus:outline-none focus:border-blue-500 bg-white" required>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-700 mb-1">Solvent (from Bulk)</label>
                        <select name="variants[${idx}][oil_bulk_id]" class="w-full text-xs px-3 py-2 rounded border border-slate-300 focus:outline-none focus:border-blue-500 bg-white">
                            <option value="">Select Solvent Bulk...</option>
                            @foreach(($bulkProducts ?? collect())->where('type', 'solvent') as $bp)
                                <option value="{{ $bp->id }}">{{ $bp->name }} ({{ number_format((float) $bp->remaining_ml, 2) }} ml)</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-700 mb-1">Solvent ML</label>
                        <input type="number" name="variants[${idx}][oil_ml_per_unit]" value="${prefill?.oil_ml_per_unit ?? ''}" min="0" step="0.01" placeholder="e.g. 30" class="w-full text-xs px-3 py-2 rounded border border-slate-300 focus:outline-none focus:border-blue-500 bg-white">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-700 mb-1">Essence (from Bulk)</label>
                        <select name="variants[${idx}][essence_bulk_id]" class="w-full text-xs px-3 py-2 rounded border border-slate-300 focus:outline-none focus:border-blue-500 bg-white">
                            <option value="">Select Essence Bulk...</option>
                            @foreach(($bulkProducts ?? collect())->where('type', 'essence') as $bp)
                                <option value="{{ $bp->id }}">{{ $bp->name }} ({{ number_format((float) $bp->remaining_ml, 2) }} ml)</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-700 mb-1">Essence ML</label>
                        <input type="number" name="variants[${idx}][essence_ml_per_unit]" value="${prefill?.essence_ml_per_unit ?? ''}" min="0" step="0.01" placeholder="e.g. 70" class="w-full text-xs px-3 py-2 rounded border border-slate-300 focus:outline-none focus:border-blue-500 bg-white">
                    </div>
                </div>

                @if(($bulkProducts ?? collect())->where('type', 'items')->count() > 0)
                <div class="bg-slate-50 p-2.5 rounded-lg border border-slate-200 space-y-1.5">
                    <div class="text-[11px] font-semibold text-slate-700">Select Items</div>
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-2">
                        @foreach(($bulkProducts ?? collect())->where('type', 'items') as $bi)
                            <div class="flex items-center justify-between gap-2 bg-white px-2.5 py-1.5 rounded border border-slate-200">
                                <label class="flex items-center gap-1.5 text-[11px] text-slate-700 font-medium cursor-pointer truncate">
                                    <input type="checkbox" name="variants[${idx}][bulk_items][{{ $bi->id }}][selected]" value="1"
                                        onchange="const q = document.getElementById('var_${idx}_bulk_item_qty_{{ $bi->id }}'); q.disabled = !this.checked; if(this.checked && !q.value) q.value = 1;"
                                        class="w-3.5 h-3.5 rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer shrink-0">
                                    <span class="truncate" title="{{ $bi->name }}">{{ $bi->name }}</span>
                                </label>
                                <input type="number" name="variants[${idx}][bulk_items][{{ $bi->id }}][qty]" id="var_${idx}_bulk_item_qty_{{ $bi->id }}"
                                    min="0.01" step="0.01" placeholder="Qty" disabled
                                    class="w-16 text-[11px] px-2 py-1 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white disabled:bg-slate-100 disabled:text-slate-400 shrink-0">
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif
            `;
            tbody.appendChild(card);
            if (prefill) {
                const oilSel = card.querySelector(`select[name="variants[${idx}][oil_bulk_id]"]`);
                if (oilSel && prefill.oil_bulk_id) oilSel.value = prefill.oil_bulk_id;
                const essSel = card.querySelector(`select[name="variants[${idx}][essence_bulk_id]"]`);
                if (essSel && prefill.essence_bulk_id) essSel.value = prefill.essence_bulk_id;

                if (prefill.bulk_items && typeof prefill.bulk_items === 'object') {
                    Object.entries(prefill.bulk_items).forEach(([key, item]) => {
                        const bpId = item?.bulk_product_id ?? key;
                        const isSel = item?.bulk_product_id ? true : !!item?.selected;
                        const qtyVal = item?.qty ?? '';
                        if (isSel && bpId) {
                            const cb = card.querySelector(`input[name="variants[${idx}][bulk_items][${bpId}][selected]"]`);
                            const qtyInp = card.querySelector(`input[name="variants[${idx}][bulk_items][${bpId}][qty]"]`);
                            if (cb) cb.checked = true;
                            if (qtyInp) {
                                qtyInp.disabled = false;
                                qtyInp.value = qtyVal;
                            }
                        }
                    });
                }
            }
            if (!prefill) valInput.value = '';
            updateVariantBulkHints();
        }

        @php
            $existingProductMl = 0;
            if ($product->product_type === 'variant' && !empty($product->variants) && is_array($product->variants)) {
                foreach ($product->variants as $v) {
                    $vUnits = (int) ($v['total_units'] ?? $v['opening_stock'] ?? 0);
                    $vMlPerUnit = (float) ($v['ml_per_unit'] ?? 0);
                    $existingProductMl += ($vUnits > 0 && $vMlPerUnit > 0) ? ($vUnits * $vMlPerUnit) : (float) ($v['total_ml'] ?? 0);
                }
            } else {
                $existingProductMl = (float) ($product->opening_stock ?? 0) * (float) ($product->ml_per_unit ?? 0);
            }
        @endphp

        function updateVariantBulkHints() {
            const bulkSelect = document.getElementById('bulk_product_id');
            const bulkRemaining = bulkSelect && bulkSelect.value ? parseFloat(bulkSelect.options[bulkSelect.selectedIndex].getAttribute('data-remaining') || 0) : 0;
            const existingProductBulkId = '{{ $product->bulk_product_id ?? '' }}';
            const existingProductCurrentMl = {{ $existingProductMl }};
            const totalPool = bulkRemaining + ((bulkSelect && bulkSelect.value == existingProductBulkId) ? existingProductCurrentMl : 0);

            const rows = document.querySelectorAll('#variantsTableBody .variant-card');
            let totalUsed = 0;
            rows.forEach(r => {
                const inp = r.querySelector('.var-total-ml');
                if (inp) totalUsed += parseFloat(inp.value) || 0;
            });
            rows.forEach(r => {
                const span = r.querySelector('.var-bulk-avail');
                const inp = r.querySelector('.var-total-ml');
                if (!span || !inp) return;
                if (totalPool > 0) {
                    const left = Math.max(0, totalPool - totalUsed);
                    span.textContent = 'Available: ' + left.toLocaleString() + ' ml';
                } else {
                    span.textContent = '';
                }
            });
        }

        function calcVariantRowUnits(el) {
            const tr = el.closest('.variant-card');
            const mlInput = tr.querySelector('.var-total-ml');
            const bulkSelect = document.getElementById('bulk_product_id');
            const bulkRemaining = bulkSelect && bulkSelect.value ? parseFloat(bulkSelect.options[bulkSelect.selectedIndex].getAttribute('data-remaining') || 0) : 0;
            const existingProductBulkId = '{{ $product->bulk_product_id ?? '' }}';
            const existingProductCurrentMl = {{ $existingProductMl }};
            const totalPool = bulkRemaining + ((bulkSelect && bulkSelect.value == existingProductBulkId) ? existingProductCurrentMl : 0);

            if (totalPool > 0) {
                let otherUsed = 0;
                document.querySelectorAll('#variantsTableBody .var-total-ml').forEach(inp => {
                    if (inp !== mlInput) otherUsed += parseFloat(inp.value) || 0;
                });
                const maxForRow = Math.max(0, totalPool - otherUsed);
                if ((parseFloat(mlInput.value) || 0) > maxForRow) {
                    mlInput.value = maxForRow;
                }
            }

            const ml = parseFloat(mlInput.value) || 0;
            const mlPerUnit = parseFloat(tr.querySelector('.var-ml-unit').value) || 0;
            const unitsInput = tr.querySelector('.var-total-units');
            unitsInput.value = (ml > 0 && mlPerUnit > 0) ? Math.floor(ml / mlPerUnit) : 0;
            updateVariantBulkHints();
        }

        // Featured image live preview
        function previewFeaturedImage(input) {
            const preview = document.getElementById('featuredPreviewImg');
            const placeholder = document.getElementById('featuredPlaceholder');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Specifications Dynamic Rows
        let specIndex = 1;
        function addSpecificationRow() {
            const container = document.getElementById('specificationsContainer');
            const row = document.createElement('div');
            row.className = 'grid grid-cols-12 gap-3 items-center spec-row';
            row.innerHTML = `
                <div class="col-span-4">
                    <input 
                        type="text" 
                        name="specifications[${specIndex}][key]" 
                        placeholder="Key (e.g. Color, Battery, Material)" 
                        class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white shadow-2xs h-[38px]"
                    >
                </div>
                <div class="col-span-7">
                    <input 
                        type="text" 
                        name="specifications[${specIndex}][value]" 
                        placeholder="Value (e.g. Midnight Blue, 5000 mAh)" 
                        class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white shadow-2xs h-[38px]"
                    >
                </div>
                <div class="col-span-1 text-center">
                    <button 
                        type="button" 
                        onclick="removeSpecRow(this)" 
                        class="p-1.5 text-slate-400 hover:text-rose-500 transition-colors cursor-pointer"
                        title="Remove row"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </div>
            `;
            container.appendChild(row);
            specIndex++;
        }

        function removeSpecRow(btn) {
            const container = document.getElementById('specificationsContainer');
            if (container.children.length > 1) {
                btn.closest('.spec-row').remove();
            } else {
                const row = btn.closest('.spec-row');
                row.querySelectorAll('input').forEach(input => input.value = '');
            }
        }

        // Gallery Images Multi-select preview
        function handleGallerySelect(input) {
            const previewContainer = document.getElementById('galleryPreviews');
            const countText = document.getElementById('galleryCountText');
            previewContainer.innerHTML = '';

            const files = input.files;
            if (!files || files.length === 0) {
                countText.textContent = 'No files selected.';
                return;
            }

            countText.textContent = `${files.length} file(s) selected`;

            Array.from(files).forEach((file, index) => {
                if (!file.type.startsWith('image/')) return;

                const reader = new FileReader();
                reader.onload = (e) => {
                    const thumb = document.createElement('div');
                    thumb.className = 'relative w-16 h-16 rounded-md overflow-hidden border border-slate-300 shadow-2xs bg-white group';
                    thumb.innerHTML = `
                        <img src="${e.target.result}" alt="Preview" class="w-full h-full object-cover">
                    `;
                    previewContainer.appendChild(thumb);
                };
                reader.readAsDataURL(file);
            });
        }

        // Catalog PDF handling
        function handleCatalogSelect(input) {
            const fileNameSpan = document.getElementById('catalogFileName');
            const clearBtn = document.getElementById('clearCatalogBtn');

            if (input.files && input.files[0]) {
                fileNameSpan.textContent = input.files[0].name;
                fileNameSpan.classList.add('text-slate-800', 'font-medium');
                fileNameSpan.classList.remove('text-slate-500');
                clearBtn.classList.remove('hidden');
            } else {
                clearCatalogPdf();
            }
        }

        function clearCatalogPdf() {
            const input = document.getElementById('catalogPdfInput');
            const fileNameSpan = document.getElementById('catalogFileName');
            const clearBtn = document.getElementById('clearCatalogBtn');

            input.value = '';
            fileNameSpan.textContent = 'No PDF selected.';
            fileNameSpan.classList.remove('text-slate-800', 'font-medium');
            fileNameSpan.classList.add('text-slate-500');
            clearBtn.classList.add('hidden');
        }
        function onBulkProductSelect(select, skipOverwrite = false) {
            const opt = select.options[select.selectedIndex];
            const remaining = parseFloat(opt.getAttribute('data-remaining') || 0);
            const existingProductBulkId = '{{ $product->bulk_product_id ?? '' }}';
            const existingProductCurrentMl = {{ (float)($product->opening_stock ?? 0) * (float)($product->ml_per_unit ?? 0) }};
            const productMl = (select.value == existingProductBulkId) ? existingProductCurrentMl : 0;
            const totalPool = remaining + productMl;

            const info = document.getElementById('bulkRemainingInfo');
            const inlineInfo = document.getElementById('bulkAvailableInline');
            const totalLitersInput = document.getElementById('total_liters');
            if (select.value && totalPool > 0) {
                const text = 'Available: ' + remaining.toLocaleString() + ' ml (' + (remaining / 1000).toFixed(2) + ' L)';
                info.textContent = text;
                info.classList.remove('hidden');
                if (inlineInfo) {
                    inlineInfo.textContent = text;
                    inlineInfo.classList.remove('text-slate-500');
                    inlineInfo.classList.add('text-blue-600');
                }
                if (totalLitersInput) {
                    totalLitersInput.max = totalPool;
                    if (!skipOverwrite) {
                        totalLitersInput.value = totalPool;
                        totalLitersInput.dispatchEvent(new Event('input'));
                    }
                }
                const unitSelect = document.querySelector('select[name="unit_id"]');
                if (unitSelect && !unitSelect.value) {
                    const mlOption = Array.from(unitSelect.options).find(o => o.value && o.text.toLowerCase().includes('ml'));
                    if (mlOption) {
                        unitSelect.value = mlOption.value;
                    } else if (unitSelect.options.length > 1) {
                        unitSelect.selectedIndex = 1;
                    }
                }
            } else {
                info.classList.add('hidden');
                if (inlineInfo) {
                    inlineInfo.textContent = 'Available: —';
                    inlineInfo.classList.remove('text-blue-600');
                    inlineInfo.classList.add('text-slate-500');
                }
                if (totalLitersInput) totalLitersInput.removeAttribute('max');
            }
            if (typeof updateVariantBulkHints === 'function') updateVariantBulkHints();
        }

        function splitVariantMl(input) {
            const g = input.closest('.grid');
            if (!g) return;
            const h = input.value !== '' ? (parseFloat(input.value) / 2).toFixed(2) : '';
            const oilInput = g.querySelector('input[name*="oil_ml_per_unit"]');
            const essenceInput = g.querySelector('input[name*="essence_ml_per_unit"]');
            if (oilInput) oilInput.value = h;
            if (essenceInput) essenceInput.value = h;
        }

        function selectAllBulkMl() {
            const select = document.getElementById('bulk_product_id');
            if (!select || !select.value) {
                alert('Please select a Bulk Product first.');
                return;
            }
            const opt = select.options[select.selectedIndex];
            const remaining = parseFloat(opt.getAttribute('data-remaining') || 0);
            const existingProductBulkId = '{{ $product->bulk_product_id ?? '' }}';
            const existingProductCurrentMl = {{ (float)($product->opening_stock ?? 0) * (float)($product->ml_per_unit ?? 0) }};
            const totalPool = remaining + ((select.value == existingProductBulkId) ? existingProductCurrentMl : 0);
            const totalLitersInput = document.getElementById('total_liters');
            if (totalLitersInput && totalPool > 0) {
                totalLitersInput.value = totalPool;
                totalLitersInput.dispatchEvent(new Event('input'));
            }
        }
        document.addEventListener('DOMContentLoaded', function () {
            const typeSelect = document.getElementById('productTypeSelect');
            if (typeSelect) {
                onProductTypeChange(typeSelect.value);
            }
            const savedVariants = @json($product->variants ?? []);
            if (Array.isArray(savedVariants) && savedVariants.length > 0) {
                savedVariants.forEach(v => addVariantRow(v));
            }
        });
    </script>
</body>
</html>
