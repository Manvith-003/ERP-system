<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Product | Product Manager | ERP System</title>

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
                    
                    <!-- 1. Product Type Selector (Dropdown matching screenshot) -->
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
                                <option value="service" {{ old('product_type', $product->product_type) === 'service' ? 'selected' : '' }}>Service Type Product</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Basic Information Details -->
                    <div class="space-y-5">

                        <!-- Name & Slug -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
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
                                <div>
                                    <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                        <span class="text-rose-500">*</span> Slug
                                    </label>
                                    <input 
                                        type="text" 
                                        name="slug" 
                                        placeholder="Please Enter Slug" 
                                        class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]"
                                        required value="{{ old('slug', $product->slug) }}"
                                    >
                                </div>
                            </div>

                            <!-- Category & Brand -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                        <span class="text-rose-500">*</span> Category
                                    </label>
                                    <div class="flex items-center gap-2">
                                        <div class="relative flex-1">
                                            <select name="category_id" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white appearance-none pr-8 cursor-pointer h-[42px]" required>
                                                <option value="" disabled selected>Select Category...</option>
                                                @foreach($categories as $category)
                                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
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
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                        <span class="text-rose-500">*</span> Unit
                                    </label>
                                    <div class="flex items-center gap-2">
                                        <div class="relative flex-1">
                                            <select name="unit_id" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white appearance-none pr-8 cursor-pointer h-[42px]" required>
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
                                <div>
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

                    <!-- 3. Dynamic Section: Single Type Product (Price & Tax) -->
                    <div id="singleProductSection" class="space-y-5 pt-3">
                        <div class="border-b border-slate-200 pb-2">
                            <h3 class="text-sm font-bold text-slate-900">Price & Tax</h3>
                        </div>

                        <!-- Row 1: Tax, Total Liters, ml per Unit, Total Units, Opening Stock Date -->
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-5">
                            <div>
                                <label class="block text-xs font-semibold text-slate-800 mb-1.5">Tax</label>
                                <div class="flex items-center gap-2">
                                    <div class="relative flex-1">
                                        <select name="tax" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white appearance-none pr-8 cursor-pointer h-[42px]">
                                            <option value="" selected>Select Tax...</option>
                                            <option value="none">No Tax (0%)</option>
                                            <option value="gst5">GST 5%</option>
                                            <option value="gst12">GST 12%</option>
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
                            <div>
                                <label class="block text-xs font-semibold text-slate-800 mb-1.5">Total Liters</label>
                                <input 
                                    type="number" 
                                    name="total_liters" 
                                    id="total_liters"
                                    step="0.01"
                                    min="0"
                                    placeholder="e.g. 10" 
                                    class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]" value="{{ old('total_liters', $product->total_liters) }}"
                                >
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-800 mb-1.5">ml per Unit</label>
                                <input 
                                    type="number" 
                                    name="ml_per_unit" 
                                    id="ml_per_unit"
                                    step="0.01"
                                    min="0"
                                    placeholder="e.g. 500" 
                                    class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]" value="{{ old('ml_per_unit', $product->ml_per_unit) }}"
                                >
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-800 mb-1.5">Total Units</label>
                                <input 
                                    type="number" 
                                    name="opening_stock" 
                                    id="opening_stock"
                                    value="0" 
                                    readonly
                                    class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none placeholder:text-slate-400 text-slate-800 bg-slate-50 font-semibold shadow-2xs transition-colors h-[42px] cursor-not-allowed"
                                >
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-800 mb-1.5">Opening Stock Date</label>
                                <div class="relative">
                                    <input 
                                        type="text" 
                                        name="opening_stock_date" 
                                        placeholder="Select date" 
                                        class="w-full text-xs px-3.5 pr-10 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]" value="{{ old('opening_stock_date', $product->opening_stock_date) }}"
                                    >
                                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <script>
                            document.addEventListener('DOMContentLoaded', function () {
                                const totalLitersInput = document.getElementById('total_liters');
                                const mlPerUnitInput = document.getElementById('ml_per_unit');
                                const totalUnitsInput = document.getElementById('opening_stock');

                                function calculateTotalUnits() {
                                    const liters = parseFloat(totalLitersInput.value) || 0;
                                    const mlPerUnit = parseFloat(mlPerUnitInput.value) || 0;
                                    if (liters > 0 && mlPerUnit > 0) {
                                        totalUnitsInput.value = Math.floor((liters * 1000) / mlPerUnit);
                                    } else {
                                        totalUnitsInput.value = 0;
                                    }
                                }

                                totalLitersInput.addEventListener('input', calculateTotalUnits);
                                mlPerUnitInput.addEventListener('input', calculateTotalUnits);
                            });
                        </script>

                        <!-- Row 2: Purchase Price, Sales Price, MRP -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                            <div>
                                <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                    <span class="text-rose-500">*</span> Purchase Price
                                </label>
                                <div class="flex items-stretch rounded border border-slate-300 overflow-hidden shadow-2xs h-[42px] focus-within:border-blue-500 transition-colors">
                                    <span class="inline-flex items-center px-3 bg-slate-50 border-r border-slate-300 text-xs text-slate-600 font-medium select-none">Rs</span>
                                    <input type="number" step="0.01" name="purchase_price" value="0" class="flex-1 text-xs px-3 focus:outline-none text-slate-800 bg-white" required>
                                    <select name="purchase_tax_type" class="border-l border-slate-300 px-2.5 text-xs text-slate-700 bg-slate-50 focus:outline-none cursor-pointer">
                                        <option value="without_tax">Without T...</option>
                                        <option value="with_tax">With Tax</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                    <span class="text-rose-500">*</span> Sales Price
                                </label>
                                <div class="flex items-stretch rounded border border-slate-300 overflow-hidden shadow-2xs h-[42px] focus-within:border-blue-500 transition-colors">
                                    <span class="inline-flex items-center px-3 bg-slate-50 border-r border-slate-300 text-xs text-slate-600 font-medium select-none">Rs</span>
                                    <input type="number" step="0.01" name="sales_price" value="0" class="flex-1 text-xs px-3 focus:outline-none text-slate-800 bg-white" required>
                                    <select name="sales_tax_type" class="border-l border-slate-300 px-2.5 text-xs text-slate-700 bg-slate-50 focus:outline-none cursor-pointer">
                                        <option value="without_tax">Without T...</option>
                                        <option value="with_tax">With Tax</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-800 mb-1.5">MRP</label>
                                <div class="flex items-stretch rounded border border-slate-300 overflow-hidden shadow-2xs h-[42px] focus-within:border-blue-500 transition-colors">
                                    <span class="inline-flex items-center px-3 bg-slate-50 border-r border-slate-300 text-xs text-slate-600 font-medium select-none">Rs</span>
                                    <input type="number" step="0.01" name="mrp" value="0" class="flex-1 text-xs px-3 focus:outline-none text-slate-800 bg-white">
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- 4. Dynamic Section: Variant Type Product (Variants Details) -->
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

                        <!-- Select Variation & Value Row -->
                        <div class="flex flex-wrap items-center gap-3">
                            <div class="relative w-48 sm:w-60">
                                <select id="variationSelect" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-700 bg-white shadow-2xs h-[42px] appearance-none pr-8">
                                    <option value="" disabled selected>Select Variation...</option>
                                    <option value="Size">Size</option>
                                    <option value="Color">Color</option>
                                    <option value="Material">Material</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </div>
                            </div>

                            <div class="relative w-48 sm:w-60">
                                <select id="variantValueSelect" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-700 bg-white shadow-2xs h-[42px] appearance-none pr-8">
                                    <option value="" disabled selected>Select Variant Value...</option>
                                    <option value="Small">Small</option>
                                    <option value="Medium">Medium</option>
                                    <option value="Large">Large</option>
                                    <option value="Black">Black</option>
                                    <option value="White">White</option>
                                    <option value="Red">Red</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </div>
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

                        <!-- Variants Table -->
                        <div class="rounded border border-slate-200 overflow-hidden shadow-2xs">
                            <table class="w-full text-left border-collapse text-xs">
                                <thead>
                                    <tr class="bg-slate-50 text-slate-700 text-[11px] font-semibold select-none border-b border-slate-200">
                                        <th class="py-3 px-3">Image</th>
                                        <th class="py-3 px-3">Variation</th>
                                        <th class="py-3 px-3">Variant Value</th>
                                        <th class="py-3 px-3 min-w-[130px]">Item Code</th>
                                        <th class="py-3 px-3 min-w-[120px]">Purchase Price</th>
                                        <th class="py-3 px-3 min-w-[120px]">Sales Price</th>
                                        <th class="py-3 px-3 min-w-[100px]">MRP</th>
                                        <th class="py-3 px-3 min-w-[100px]">Opening Stock</th>
                                        <th class="py-3 px-3 text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="variantsTableBody" class="divide-y divide-slate-100 text-slate-700 bg-white">
                                    <tr id="noVariantsRow">
                                        <td colspan="9" class="py-12 text-center text-slate-400">
                                            <div class="w-12 h-12 mx-auto mb-2 text-slate-300">
                                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                                </svg>
                                            </div>
                                            <span class="text-xs">No data</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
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

                    <!-- 6. Custom Fields, Tags & Description -->
                    <div class="space-y-4 pt-2">
                        <div class="border-b border-slate-200 pb-2">
                            <h3 class="text-sm font-bold text-slate-900">Custom Fields & Tags</h3>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">Tags</label>
                            <input 
                                type="text" 
                                name="tags" 
                                placeholder="cotton, summer, electronics, sale" 
                                class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]" value="{{ old('tags', $product->tags) }}"
                            >
                            <p class="text-[11px] text-slate-400 mt-1">Comma separated list of keywords for search and filtering.</p>
                        </div>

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
                    <div class="bg-white rounded-xl border border-slate-200 shadow-2xs p-6 space-y-4">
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
                    <div class="bg-white rounded-xl border border-slate-200 shadow-2xs p-6 space-y-6">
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
                                    <div id="featuredPlaceholder" class="flex flex-col items-center justify-center text-slate-400 group-hover:text-blue-600 p-4 text-center">
                                        <div class="w-10 h-10 rounded-full bg-slate-100 group-hover:bg-blue-50 flex items-center justify-center mb-2 transition-colors">
                                            <svg class="w-5 h-5 text-slate-400 group-hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                        <span class="text-xs font-semibold text-slate-700">Click to upload cover</span>
                                        <span class="text-[10px] text-slate-400 mt-0.5">PNG, JPG, WEBP up to 5MB</span>
                                    </div>
                                    <img id="featuredPreviewImg" src="" alt="Featured preview" class="hidden absolute inset-0 w-full h-full object-cover">
                                    <input type="file" id="featuredImageInput" name="product_image" class="hidden" accept="image/*" onchange="previewFeaturedImage(this)">
                                </label>
                            </div>

                            <!-- Right: Gallery Images (Multiple) -->
                            <div class="lg:col-span-8 space-y-2">
                                <div class="flex items-center justify-between">
                                    <label class="block text-xs font-semibold text-slate-800">
                                        Gallery Images <span class="text-slate-400 font-normal">(Multiple Photos)</span>
                                    </label>
                                    <span id="galleryCountText" class="text-[11px] text-slate-400">0 files selected</span>
                                </div>
                                <div class="p-5 border-2 border-dashed border-slate-300 hover:border-blue-500 rounded-xl bg-slate-50/50 hover:bg-slate-50 transition-colors min-h-[192px] flex flex-col justify-between">
                                    <input 
                                        type="file" 
                                        id="galleryImagesInput" 
                                        name="gallery_images[]" 
                                        multiple 
                                        accept="image/*" 
                                        class="hidden" 
                                        onchange="handleGallerySelect(this)"
                                    >
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                        <div>
                                            <p class="text-xs font-semibold text-slate-700">Upload multiple angle shots or detail photos</p>
                                            <p class="text-[11px] text-slate-400 mt-0.5">Images will be shown in the storefront gallery slider.</p>
                                        </div>
                                        <button 
                                            type="button" 
                                            onclick="document.getElementById('galleryImagesInput').click()" 
                                            class="inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-white hover:bg-blue-50 text-blue-600 border border-blue-300 hover:border-blue-400 text-xs font-bold rounded-lg shadow-2xs transition-colors shrink-0 cursor-pointer"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                            <span>Select Photos</span>
                                        </button>
                                    </div>

                                    <!-- Gallery Preview Thumbnails -->
                                    <div id="galleryPreviews" class="mt-4 flex flex-wrap gap-2.5 empty:hidden pt-2 border-t border-slate-200/80"></div>
                                </div>
                            </div>

                        </div>

                        <!-- Additional Media: Product Video & PDF Brochure -->
                        <div class="pt-4 border-t border-slate-200 grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-semibold text-slate-800 mb-1.5">Product Video URL</label>
                                <div class="relative">
                                    <input 
                                        type="text" 
                                        name="video_url" 
                                        placeholder="YouTube, Vimeo, or direct MP4 URL" 
                                        class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]" value="{{ old('video_url', $product->video_url) }}"
                                    >
                                </div>
                                <p class="text-[11px] text-slate-400 mt-1">Embed video player on the product page.</p>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-800 mb-1.5">Product Catalog (PDF)</label>
                                <div class="flex items-center gap-3 p-2 bg-white border border-slate-300 rounded-lg shadow-2xs h-[42px]">
                                    <input 
                                        type="file" 
                                        id="catalogPdfInput" 
                                        name="catalog_pdf" 
                                        accept="application/pdf" 
                                        class="hidden" 
                                        onchange="handleCatalogSelect(this)"
                                    >
                                    <button 
                                        type="button" 
                                        onclick="document.getElementById('catalogPdfInput').click()" 
                                        class="px-3 py-1 bg-slate-100 hover:bg-slate-200 border border-slate-300 text-slate-700 text-xs font-semibold rounded shadow-2xs transition-colors cursor-pointer shrink-0"
                                    >
                                        Browse PDF...
                                    </button>
                                    <span id="catalogFileName" class="text-xs text-slate-500 truncate flex-1">No PDF selected.</span>
                                    <button 
                                        type="button" 
                                        id="clearCatalogBtn" 
                                        onclick="clearCatalogPdf()" 
                                        class="hidden text-rose-500 hover:text-rose-700 p-1 cursor-pointer shrink-0"
                                        title="Clear file"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </div>
                                <p class="text-[11px] text-slate-400 mt-1">Downloadable spec sheet / product booklet for buyers.</p>
                            </div>
                        </div>
                    </div>

                    <!-- 7. Publish & Highlights + Availability Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
                        
                        <!-- Publish & Highlights -->
                        <div class="bg-white border border-slate-200 rounded-xl shadow-2xs p-6 space-y-4">
                            <div class="border-b border-slate-200 pb-3">
                                <h3 class="text-sm font-bold text-slate-900">Publish & Highlights</h3>
                                <p class="text-[11px] text-slate-400 mt-0.5">Control visibility tags on storefront home & category pages.</p>
                            </div>

                            <div class="space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-semibold text-slate-700">Product is active</span>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="status" value="1" checked class="sr-only peer">
                                        <div class="w-9 h-5 bg-slate-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-blue-600"></div>
                                    </label>
                                </div>

                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-semibold text-slate-700">Featured product</span>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="is_featured" value="1" class="sr-only peer">
                                        <div class="w-9 h-5 bg-slate-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-blue-600"></div>
                                    </label>
                                </div>

                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-semibold text-slate-700">Best seller</span>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="is_bestseller" value="1" class="sr-only peer">
                                        <div class="w-9 h-5 bg-slate-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-blue-600"></div>
                                    </label>
                                </div>

                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-semibold text-slate-700">New arrival</span>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="is_new_arrival" value="1" class="sr-only peer">
                                        <div class="w-9 h-5 bg-slate-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-blue-600"></div>
                                    </label>
                                </div>

                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-semibold text-slate-700">Trending</span>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="is_trending" value="1" class="sr-only peer">
                                        <div class="w-9 h-5 bg-slate-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-blue-600"></div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Availability & Return Policy -->
                        <div class="bg-white border border-slate-200 rounded-xl shadow-2xs p-6 space-y-4">
                            <div class="border-b border-slate-200 pb-3">
                                <h3 class="text-sm font-bold text-slate-900">Availability & Policies</h3>
                                <p class="text-[11px] text-slate-400 mt-0.5">Shipping, Cash on Delivery, and Customer Return policies.</p>
                            </div>

                            <div class="space-y-3">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="text-xs font-semibold text-slate-700 block">Cash on Delivery</span>
                                        <span class="text-[11px] text-slate-400">Allow customers to pay at doorstep</span>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="cash_on_delivery" value="1" checked class="sr-only peer">
                                        <div class="w-9 h-5 bg-slate-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-blue-600"></div>
                                    </label>
                                </div>

                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="text-xs font-semibold text-slate-700 block">Return Allowed</span>
                                        <span class="text-[11px] text-slate-400">Permit exchange or return for this item</span>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="return_allowed" value="1" checked class="sr-only peer">
                                        <div class="w-9 h-5 bg-slate-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-blue-600"></div>
                                    </label>
                                </div>

                                <div class="pt-1">
                                    <label class="block text-xs font-semibold text-slate-800 mb-1.5">Return Window (Days)</label>
                                    <input 
                                        type="number" 
                                        name="return_window_days" 
                                        value="7" 
                                        min="0" 
                                        max="365"
                                        class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white shadow-2xs h-[42px]"
                                    >
                                    <p class="text-[11px] text-slate-400 mt-1">Days eligible for return starting from delivery date.</p>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- 10. Footer Action Buttons: Create & Cancel -->
                    <div class="pt-8 border-t border-slate-200 flex items-center justify-end gap-3">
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

            singleSec.classList.add('hidden');
            variantSec.classList.add('hidden');
            serviceSec.classList.add('hidden');

            if (type === 'single') {
                singleSec.classList.remove('hidden');
            } else if (type === 'variant') {
                variantSec.classList.remove('hidden');
            } else if (type === 'service') {
                serviceSec.classList.remove('hidden');
            }
        }

        function addVariantRow() {
            const varSelect = document.getElementById('variationSelect');
            const valSelect = document.getElementById('variantValueSelect');
            const variation = varSelect.value;
            const value = valSelect.value;

            if (!variation || !value) {
                alert('Please select both Variation and Variant Value first.');
                return;
            }

            const tbody = document.getElementById('variantsTableBody');
            const noData = document.getElementById('noVariantsRow');
            if (noData) noData.remove();

            const randomCode = Math.floor(100000000 + Math.random() * 900000000).toString();

            const tr = document.createElement('tr');
            tr.className = 'hover:bg-slate-50/80 transition-colors';
            tr.innerHTML = `
                <td class="py-3 px-3">
                    <div class="w-8 h-8 rounded border border-dashed border-slate-300 flex items-center justify-center text-slate-400 bg-slate-50">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </div>
                </td>
                <td class="py-3 px-3 font-semibold text-slate-800">${variation}</td>
                <td class="py-3 px-3">
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-slate-100 text-slate-700 border border-slate-200">
                        ${value}
                    </span>
                </td>
                <td class="py-3 px-3">
                    <input type="text" value="${randomCode}" class="w-28 text-xs px-2.5 py-1.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 bg-white">
                </td>
                <td class="py-3 px-3">
                    <input type="number" step="0.01" value="0.00" class="w-24 text-xs px-2.5 py-1.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 bg-white">
                </td>
                <td class="py-3 px-3">
                    <input type="number" step="0.01" value="0.00" class="w-24 text-xs px-2.5 py-1.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 bg-white">
                </td>
                <td class="py-3 px-3">
                    <input type="number" step="0.01" value="0.00" class="w-20 text-xs px-2.5 py-1.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 bg-white">
                </td>
                <td class="py-3 px-3">
                    <input type="number" value="0" class="w-16 text-xs px-2.5 py-1.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 bg-white">
                </td>
                <td class="py-3 px-3 text-center">
                    <button type="button" onclick="this.closest('tr').remove()" class="p-1.5 text-rose-500 hover:text-rose-700 transition-colors" title="Delete">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </td>
            `;
            tbody.appendChild(tr);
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
    </script>
</body>
</html>
