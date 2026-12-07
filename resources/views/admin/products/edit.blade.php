<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Edit Product | Product Manager | ERP System</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
        :root {
            --theme-primary: #2563eb;
            --theme-bg: #f8fafc;
        }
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
<body class="h-full bg-slate-50 text-slate-800 antialiased flex overflow-hidden">

    <!-- Reusable Sidebar -->
    @include('admin.sidebar')

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 h-full overflow-hidden">
        
        <!-- Top Navigation Bar -->
        <header class="h-16 border-b border-slate-800/80 bg-[#071322] shrink-0">
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto bg-slate-50 p-6 sm:p-8">
            <div class="max-w-[1400px] mx-auto space-y-6">
<div class="w-full" x-data="productForm()">
    <!-- Header -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6 sticky top-0 bg-slate-50/90 backdrop-blur-md z-20 py-3 -mt-4 border-b border-slate-200/60">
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
        <div class="flex items-center gap-3">
            <button @click="submitForm" :disabled="isSubmitting" type="button" class="px-5 py-2.5 bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider rounded-md transition-all shadow-xs hover:shadow flex items-center gap-2 cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                </svg>
                <span x-text="isSubmitting ? 'Saving...' : 'Update Product'"></span>
            </button>
        </div>
    </div>

    <!-- Main Grid Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 pb-20">
        
        <!-- Left Column (Main Content) -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- 1. Product Type -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex justify-between items-center mb-5">
                    <h3 class="text-base font-semibold text-gray-800">1. Product Type</h3>
                    <span class="text-xs font-medium text-[var(--theme-primary)] bg-blue-50 px-2.5 py-1 rounded-full">Choose one</span>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Type Cards -->
                    <template x-for="type in productTypes" :key="type.id">
                        <div @click="selectedType = type.id" 
                             :class="selectedType === type.id ? 'border-[var(--theme-primary)] bg-blue-50/30 ring-1 ring-[var(--theme-primary)]' : 'border-gray-200 hover:border-gray-300'"
                             class="border rounded-xl p-4 cursor-pointer transition-all flex items-start gap-3">
                            <div :class="selectedType === type.id ? 'bg-[var(--theme-primary)] text-white' : 'bg-gray-100 text-gray-500'" class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 transition-colors" x-html="type.icon"></div>
                            <div>
                                <h4 class="text-sm font-medium text-gray-800" x-text="type.name"></h4>
                                <p class="text-[11px] text-gray-500 mt-0.5 leading-tight" x-text="type.desc"></p>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- 2. Basic Information -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-base font-semibold text-gray-800 mb-5">2. Basic Information</h3>
                
                <div class="space-y-5">
                    <div>
                        <label class="block text-[13px] font-medium text-gray-700 mb-1.5">Product Name <span class="text-red-500">*</span></label>
                        <input x-model="formData.name" type="text" class="w-full px-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-lg outline-none focus:border-[var(--theme-primary)] focus:bg-white focus:ring-1 focus:ring-[var(--theme-primary)] transition-colors text-sm">
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-[13px] font-medium text-gray-700 mb-1.5">SKU</label>
                            <input x-model="formData.sku" type="text" class="w-full px-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-lg outline-none focus:border-[var(--theme-primary)] focus:bg-white focus:ring-1 focus:ring-[var(--theme-primary)] transition-colors text-sm">
                        </div>
                        <div>
                            <label class="block text-[13px] font-medium text-gray-700 mb-1.5">URL Slug</label>
                            <input x-model="formData.slug" type="text" class="w-full px-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-lg outline-none focus:border-[var(--theme-primary)] focus:bg-white focus:ring-1 focus:ring-[var(--theme-primary)] transition-colors text-sm">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-[13px] font-medium text-gray-700 mb-1.5">Short Description</label>
                        <textarea x-model="formData.short_description" rows="3" class="w-full px-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-lg outline-none focus:border-[var(--theme-primary)] focus:bg-white focus:ring-1 focus:ring-[var(--theme-primary)] transition-colors text-sm resize-y"></textarea>
                    </div>

                    <div>
                        <label class="block text-[13px] font-medium text-gray-700 mb-1.5">Full Description</label>
                        <textarea x-model="formData.description" rows="6" class="w-full px-4 py-3 bg-gray-50/50 border border-gray-200 rounded-lg outline-none focus:border-[var(--theme-primary)] focus:bg-white focus:ring-1 focus:ring-[var(--theme-primary)] transition-colors text-sm resize-y"></textarea>
                    </div>
                </div>
            </div>

            <!-- 3. Price & Inventory -->
            <div x-show="selectedType === 'simple'" x-transition class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-base font-semibold text-gray-800 mb-5">3. Price & Inventory</h3>
                
                <div class="space-y-5">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div>
                            <label class="block text-[13px] font-medium text-gray-700 mb-1.5">Regular Price <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 text-sm">$</span>
                                <input x-model="formData.regular_price" type="number" class="w-full pl-8 pr-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-lg outline-none focus:border-[var(--theme-primary)] focus:bg-white focus:ring-1 focus:ring-[var(--theme-primary)] transition-colors text-sm">
                            </div>
                        </div>
                        <div>
                            <label class="block text-[13px] font-medium text-gray-700 mb-1.5">Sale Price</label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 text-sm">$</span>
                                <input x-model="formData.sale_price" type="number" class="w-full pl-8 pr-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-lg outline-none focus:border-[var(--theme-primary)] focus:bg-white focus:ring-1 focus:ring-[var(--theme-primary)] transition-colors text-sm">
                            </div>
                        </div>
                        <div>
                            <label class="block text-[13px] font-medium text-gray-700 mb-1.5">Cost Price</label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 text-sm">$</span>
                                <input x-model="formData.cost_price" type="number" class="w-full pl-8 pr-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-lg outline-none focus:border-[var(--theme-primary)] focus:bg-white focus:ring-1 focus:ring-[var(--theme-primary)] transition-colors text-sm">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-[13px] font-medium text-gray-700 mb-1.5">Sale Starts</label>
                            <div class="relative">
                                <input x-model="formData.sale_starts_at" type="date" class="w-full px-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-lg outline-none focus:border-[var(--theme-primary)] focus:bg-white focus:ring-1 focus:ring-[var(--theme-primary)] transition-colors text-sm text-gray-500">
                            </div>
                        </div>
                        <div>
                            <label class="block text-[13px] font-medium text-gray-700 mb-1.5">Sale Ends</label>
                            <div class="relative">
                                <input x-model="formData.sale_ends_at" type="date" class="w-full px-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-lg outline-none focus:border-[var(--theme-primary)] focus:bg-white focus:ring-1 focus:ring-[var(--theme-primary)] transition-colors text-sm text-gray-500">
                            </div>
                        </div>
                    </div>
                    
                    <hr class="border-gray-100">

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div>
                            <label class="block text-[13px] font-medium text-gray-700 mb-1.5">Stock Quantity</label>
                            <input x-model="formData.stock_quantity" type="number" class="w-full px-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-lg outline-none focus:border-[var(--theme-primary)] focus:bg-white focus:ring-1 focus:ring-[var(--theme-primary)] transition-colors text-sm">
                        </div>
                        <div>
                            <label class="block text-[13px] font-medium text-gray-700 mb-1.5">Low Stock Alert</label>
                            <input x-model="formData.low_stock_alert" type="number" class="w-full px-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-lg outline-none focus:border-[var(--theme-primary)] focus:bg-white focus:ring-1 focus:ring-[var(--theme-primary)] transition-colors text-sm">
                        </div>
                        <div>
                            <label class="block text-[13px] font-medium text-gray-700 mb-1.5">Barcode</label>
                            <input x-model="formData.barcode" type="text" class="w-full px-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-lg outline-none focus:border-[var(--theme-primary)] focus:bg-white focus:ring-1 focus:ring-[var(--theme-primary)] transition-colors text-sm">
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between p-4 bg-gray-50/50 border border-gray-200 rounded-lg">
                        <div>
                            <h4 class="text-sm font-medium text-gray-800">Track inventory</h4>
                            <p class="text-[11px] text-gray-500 mt-0.5">Reduce stock quantity when a customer places orders.</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input x-model="formData.track_inventory" type="checkbox" class="sr-only peer">
                            <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[var(--theme-primary)]"></div>
                        </label>
                    </div>
                    <hr class="border-gray-100">

                    <div>
                        <div class="flex justify-between items-center mb-3">
                            <div>
                                <h4 class="text-sm font-medium text-gray-800">Tiered Pricing (Bulk Discounts)</h4>
                                <p class="text-[11px] text-gray-500 mt-0.5">Offer cheaper prices when customers buy in larger quantities.</p>
                            </div>
                            <button @click="addTieredPrice" type="button" class="px-3 py-1.5 bg-white border border-gray-200 text-gray-600 hover:text-[var(--theme-primary)] hover:border-[var(--theme-primary)] flex items-center gap-1.5 text-xs font-medium transition-colors shadow-sm rounded-lg">
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                                Add Tier
                            </button>
                        </div>
                        <template x-for="(tier, index) in formData.tiered_pricing" :key="index">
                            <div class="grid grid-cols-12 gap-3 items-center mt-3">
                                <div class="col-span-5">
                                    <label class="block text-[11px] font-medium text-gray-500 mb-1" x-show="index === 0">Minimum Qty</label>
                                    <input x-model="tier.min_qty" type="number" placeholder="e.g. 50" class="w-full px-4 py-2 bg-gray-50/50 border border-gray-200 rounded-lg outline-none focus:border-[var(--theme-primary)] focus:bg-white focus:ring-1 focus:ring-[var(--theme-primary)] transition-colors text-sm">
                                </div>
                                <div class="col-span-6">
                                    <label class="block text-[11px] font-medium text-gray-500 mb-1" x-show="index === 0">Price per unit</label>
                                    <div class="relative">
                                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 text-sm">$</span>
                                        <input x-model="tier.price" type="number" placeholder="0.00" class="w-full pl-8 pr-4 py-2 bg-gray-50/50 border border-gray-200 rounded-lg outline-none focus:border-[var(--theme-primary)] focus:bg-white focus:ring-1 focus:ring-[var(--theme-primary)] transition-colors text-sm">
                                    </div>
                                </div>
                                <div class="col-span-1 text-right" :class="index === 0 ? 'mt-5' : ''">
                                    <button @click="removeTieredPrice(index)" type="button" class="text-gray-400 hover:text-red-500 p-1 transition-colors"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg></button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <!-- 4. Shipping, Tax & Order Rules -->
            <div x-show="['simple', 'variable'].includes(selectedType)" x-transition class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-base font-semibold text-gray-800 mb-5">Shipping, Tax & Order Rules</h3>
                
                <div class="space-y-5">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
                        <div>
                            <label class="block text-[13px] font-medium text-gray-700 mb-1.5">Weight (kg)</label>
                            <input x-model="formData.weight" type="number" class="w-full px-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-lg outline-none focus:border-[var(--theme-primary)] focus:bg-white focus:ring-1 focus:ring-[var(--theme-primary)] transition-colors text-sm">
                        </div>
                        <div>
                            <label class="block text-[13px] font-medium text-gray-700 mb-1.5">HSN Code</label>
                            <input x-model="formData.hsn_code" type="text" class="w-full px-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-lg outline-none focus:border-[var(--theme-primary)] focus:bg-white focus:ring-1 focus:ring-[var(--theme-primary)] transition-colors text-sm">
                        </div>
                        <div>
                            <label class="block text-[13px] font-medium text-gray-700 mb-1.5">Minimum Qty</label>
                            <input x-model="formData.min_qty" type="number" class="w-full px-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-lg outline-none focus:border-[var(--theme-primary)] focus:bg-white focus:ring-1 focus:ring-[var(--theme-primary)] transition-colors text-sm">
                        </div>
                        <div>
                            <label class="block text-[13px] font-medium text-gray-700 mb-1.5">Maximum Qty</label>
                            <input x-model="formData.max_qty" type="number" class="w-full px-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-lg outline-none focus:border-[var(--theme-primary)] focus:bg-white focus:ring-1 focus:ring-[var(--theme-primary)] transition-colors text-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
                        <div>
                            <label class="block text-[13px] font-medium text-gray-700 mb-1.5">Length (cm)</label>
                            <input x-model="formData.length" type="number" class="w-full px-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-lg outline-none focus:border-[var(--theme-primary)] focus:bg-white focus:ring-1 focus:ring-[var(--theme-primary)] transition-colors text-sm">
                        </div>
                        <div>
                            <label class="block text-[13px] font-medium text-gray-700 mb-1.5">Width (cm)</label>
                            <input x-model="formData.width" type="number" class="w-full px-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-lg outline-none focus:border-[var(--theme-primary)] focus:bg-white focus:ring-1 focus:ring-[var(--theme-primary)] transition-colors text-sm">
                        </div>
                        <div>
                            <label class="block text-[13px] font-medium text-gray-700 mb-1.5">Height (cm)</label>
                            <input x-model="formData.height" type="number" class="w-full px-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-lg outline-none focus:border-[var(--theme-primary)] focus:bg-white focus:ring-1 focus:ring-[var(--theme-primary)] transition-colors text-sm">
                        </div>
                        <div>
                            <label class="block text-[13px] font-medium text-gray-700 mb-1.5">Warranty</label>
                            <input x-model="formData.warranty" type="text" class="w-full px-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-lg outline-none focus:border-[var(--theme-primary)] focus:bg-white focus:ring-1 focus:ring-[var(--theme-primary)] transition-colors text-sm">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Variations (For Variable Products) -->
            <div x-show="selectedType === 'variable'" x-transition class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex justify-between items-center mb-6">
                    <span class="text-[13px] text-gray-500">Choose values &rarr; generate combinations &rarr; bulk set price & stock.</span>
                    <span class="text-[13px] font-medium text-blue-500 bg-blue-50 px-2.5 py-1 rounded-md" x-text="variations.length + ' variations'"></span>
                </div>
                
                <div class="space-y-6">
                    <template x-if="attributes.length === 0">
                        <div class="p-8 text-center bg-gray-50 border border-dashed border-gray-200 rounded-xl">
                            <p class="text-sm text-gray-500">Loading attributes...</p>
                        </div>
                    </template>
                    
                    <template x-for="attr in attributes" :key="attr.id">
                        <div class="border border-gray-200 rounded-xl p-5">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center gap-2">
                                    <h4 class="text-[15px] font-bold text-gray-800" x-text="attr.name"></h4>
                                    <span class="text-[11px] font-medium text-blue-500 bg-blue-50 px-2 py-0.5 rounded" x-text="attr.type"></span>
                                </div>
                                <button @click="selectAllAttributeValues(attr.id, attr.values)" type="button" class="text-[13px] border border-transparent hover:border-gray-200 px-3 py-1.5 rounded-lg text-gray-500 hover:text-gray-700 font-medium transition-colors">Select all</button>
                            </div>
                            <div class="flex flex-wrap gap-3">
                                <template x-for="val in attr.values" :key="val.id">
                                    <button @click="toggleAttributeValue(attr.id, val.id)" type="button" 
                                            :class="[
                                                attr.type === 'Color Swatches' || attr.type === 'Image Swatches' ? 'flex items-center gap-2 px-4 py-2 border rounded-full text-sm font-medium transition-colors' : 'min-w-[42px] h-[42px] px-3 flex items-center justify-center border rounded-full text-sm font-medium transition-colors',
                                                isAttributeValueSelected(attr.id, val.id) ? 'border-[var(--theme-primary)] bg-blue-50 text-[var(--theme-primary)]' : 'bg-white border-gray-200 hover:border-gray-300'
                                            ]">
                                        <template x-if="attr.type === 'Color Swatches'">
                                            <span class="w-4 h-4 rounded-full border border-gray-200" :style="`background-color: ${val.color || '#fff'}`"></span>
                                        </template>
                                        <template x-if="attr.type === 'Image Swatches' && val.image_url">
                                            <img :src="val.image_url" class="w-4 h-4 rounded-full object-cover">
                                        </template>
                                        <span x-text="val.value"></span>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </template>

                    <!-- Action Buttons -->
                    <div class="flex items-center gap-3">
                        <button @click="generateCombinations" type="button" class="px-5 py-2.5 bg-[#4379FF] hover:bg-blue-600 text-white text-[13px] font-semibold rounded-lg transition-colors shadow-sm flex items-center gap-2">
                            <i class="fa-solid fa-wand-magic-sparkles"></i> Generate Combinations
                        </button>
                        <button @click="clearCombinations" type="button" class="px-5 py-2.5 bg-white border border-gray-200 text-gray-700 hover:bg-gray-50 text-[13px] font-semibold rounded-lg transition-colors flex items-center gap-2">
                            <i class="fa-regular fa-trash-can"></i> Clear
                        </button>
                    </div>
                    
                    <hr class="border-gray-100 border-t-2">

                    <!-- Bulk Edit Row -->
                    <div class="flex flex-wrap md:flex-nowrap gap-3 items-center">
                        <input x-model="bulkEdit.regular_price" type="number" placeholder="Regular price" class="flex-1 min-w-[120px] px-4 py-2.5 bg-white border border-gray-200 rounded-lg outline-none focus:border-[#4379FF] focus:ring-1 focus:ring-[#4379FF] transition-colors text-sm text-gray-600">
                        <input x-model="bulkEdit.sale_price" type="number" placeholder="Sale price" class="flex-1 min-w-[120px] px-4 py-2.5 bg-white border border-gray-200 rounded-lg outline-none focus:border-[#4379FF] focus:ring-1 focus:ring-[#4379FF] transition-colors text-sm text-gray-600">
                        <input x-model="bulkEdit.stock_quantity" type="number" placeholder="Stock" class="flex-1 min-w-[100px] px-4 py-2.5 bg-white border border-gray-200 rounded-lg outline-none focus:border-[#4379FF] focus:ring-1 focus:ring-[#4379FF] transition-colors text-sm text-gray-600">
                        <input x-model="bulkEdit.sku_prefix" type="text" placeholder="SKU prefix" class="flex-1 min-w-[120px] px-4 py-2.5 bg-white border border-gray-200 rounded-lg outline-none focus:border-[#4379FF] focus:ring-1 focus:ring-[#4379FF] transition-colors text-sm text-gray-600">
                        <button @click="applyBulkEdit" type="button" class="px-5 py-2.5 bg-white border border-gray-200 text-gray-700 hover:bg-gray-50 text-[13px] font-semibold rounded-lg transition-colors flex items-center gap-2 whitespace-nowrap">
                            <i class="fa-solid fa-check-double"></i> Apply All
                        </button>
                    </div>

                    <!-- Matrix Table -->
                    <div class="border border-gray-200 rounded-xl overflow-hidden bg-white">
                        <div class="bg-gray-50/50 px-5 py-4 border-b border-gray-200">
                            <div class="grid grid-cols-6 gap-4 text-[11px] font-bold text-gray-500 uppercase tracking-wider">
                                <div class="col-span-1">Variation</div>
                                <div class="col-span-1 text-center">SKU</div>
                                <div class="col-span-1 text-center">Regular</div>
                                <div class="col-span-1 text-center">Sale</div>
                                <div class="col-span-1 text-center">Stock</div>
                                <div class="col-span-1 text-center">Image</div>
                            </div>
                        </div>
                        
                        <template x-if="variations.length === 0">
                            <div class="p-10 text-center bg-white">
                                <p class="text-[15px] text-gray-500">Select values and generate combinations.</p>
                            </div>
                        </template>

                        <div class="divide-y divide-gray-100">
                            <template x-for="(v, idx) in variations" :key="idx">
                                <div class="bg-white px-5 py-3 flex items-center grid grid-cols-6 gap-4 hover:bg-gray-50 transition-colors">
                                    <div class="col-span-1">
                                        <span class="text-sm font-semibold text-gray-800" x-text="v._comboString"></span>
                                    </div>
                                    <div class="col-span-1">
                                        <input x-model="v.sku" type="text" placeholder="SKU" class="w-full px-3 py-1.5 bg-white border border-gray-200 rounded text-sm focus:border-[var(--theme-primary)] outline-none">
                                    </div>
                                    <div class="col-span-1">
                                        <input x-model="v.regular_price" type="number" placeholder="0.00" class="w-full px-3 py-1.5 bg-white border border-gray-200 rounded text-sm focus:border-[var(--theme-primary)] outline-none text-center">
                                    </div>
                                    <div class="col-span-1">
                                        <input x-model="v.sale_price" type="number" placeholder="0.00" class="w-full px-3 py-1.5 bg-white border border-gray-200 rounded text-sm focus:border-[var(--theme-primary)] outline-none text-center">
                                    </div>
                                    <div class="col-span-1">
                                        <input x-model="v.stock_quantity" type="number" placeholder="0" class="w-full px-3 py-1.5 bg-white border border-gray-200 rounded text-sm focus:border-[var(--theme-primary)] outline-none text-center">
                                    </div>
                                    <div class="col-span-1 flex justify-center">
                                        <button type="button" class="w-8 h-8 rounded border border-gray-200 flex items-center justify-center text-gray-400 hover:text-[var(--theme-primary)] hover:border-[var(--theme-primary)] transition-colors">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 5. Specifications -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex justify-between items-center mb-5">
                    <h3 class="text-base font-semibold text-gray-800">5. Specifications</h3>
                    <button @click="addSpecification" type="button" class="px-3 py-1.5 bg-white border border-gray-200 text-gray-600 hover:text-[var(--theme-primary)] hover:border-[var(--theme-primary)] flex items-center gap-1.5 text-xs font-medium transition-colors shadow-sm rounded-lg">
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                        Add Row
                    </button>
                </div>
                
                <div class="space-y-3">
                    <template x-for="(spec, index) in formData.specifications" :key="index">
                        <div class="grid grid-cols-12 gap-3 items-center">
                            <div class="col-span-4">
                                <input x-model="spec.key" type="text" placeholder="Key (e.g. Color)" class="w-full px-4 py-2 bg-gray-50/50 border border-gray-200 rounded-lg outline-none focus:border-[var(--theme-primary)] focus:bg-white focus:ring-1 focus:ring-[var(--theme-primary)] transition-colors text-sm">
                            </div>
                            <div class="col-span-7">
                                <input x-model="spec.value" type="text" placeholder="Value (e.g. Red, Blue)" class="w-full px-4 py-2 bg-gray-50/50 border border-gray-200 rounded-lg outline-none focus:border-[var(--theme-primary)] focus:bg-white focus:ring-1 focus:ring-[var(--theme-primary)] transition-colors text-sm">
                            </div>
                            <div class="col-span-1 text-right">
                                <button @click="removeSpecification(index)" type="button" class="text-gray-400 hover:text-red-500 p-1 transition-colors"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg></button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- 6. SEO -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-base font-semibold text-gray-800 mb-5">SEO</h3>
                <div class="space-y-5">
                    <div>
                        <label class="block text-[13px] font-medium text-gray-700 mb-1.5">SEO Title</label>
                        <input type="text" class="w-full px-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-lg outline-none focus:border-[var(--theme-primary)] focus:bg-white focus:ring-1 focus:ring-[var(--theme-primary)] transition-colors text-sm">
                    </div>
                    <div>
                        <label class="block text-[13px] font-medium text-gray-700 mb-1.5">Meta Description</label>
                        <textarea rows="3" class="w-full px-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-lg outline-none focus:border-[var(--theme-primary)] focus:bg-white focus:ring-1 focus:ring-[var(--theme-primary)] transition-colors text-sm resize-y"></textarea>
                    </div>
                </div>
            </div>

            
        </div>

        <!-- Right Column (Sidebar) -->
        <div class="space-y-6">
            
            <!-- Publish & Highlights -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-base font-semibold text-gray-800 mb-5">Publish & Highlights</h3>
                
                <div class="space-y-4 mb-6">
                    <div class="flex items-center justify-between">
                        <span class="text-[13px] font-medium text-gray-700">Product is active</span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" x-model="formData.is_active" class="sr-only peer">
                            <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[var(--theme-primary)]"></div>
                        </label>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-[13px] font-medium text-gray-700">Featured product</span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" x-model="formData.is_featured" class="sr-only peer">
                            <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[var(--theme-primary)]"></div>
                        </label>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-[13px] font-medium text-gray-700">Best seller</span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" x-model="formData.is_bestseller" class="sr-only peer">
                            <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[var(--theme-primary)]"></div>
                        </label>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-[13px] font-medium text-gray-700">New arrival</span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" x-model="formData.is_new_arrival" class="sr-only peer">
                            <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[var(--theme-primary)]"></div>
                        </label>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-[13px] font-medium text-gray-700">Trending</span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" x-model="formData.is_trending" class="sr-only peer">
                            <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[var(--theme-primary)]"></div>
                        </label>
                    </div>
                </div>

                <button type="button" class="w-full py-2.5 bg-[var(--theme-primary)] text-white text-sm font-medium rounded-lg hover:opacity-90 transition-opacity shadow-sm flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                    </svg>
                    Save Product
                </button>
            </div>

            <!-- Product Page Elements -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-base font-semibold text-gray-800 mb-5">Product Page Elements</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-[13px] font-medium text-gray-700">Offer Box</span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" x-model="formData.show_offer_box" class="sr-only peer">
                            <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[var(--theme-primary)]"></div>
                        </label>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-[13px] font-medium text-gray-700">Sale Countdown</span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" x-model="formData.show_sale_countdown" class="sr-only peer">
                            <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[var(--theme-primary)]"></div>
                        </label>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-[13px] font-medium text-gray-700">People Watching</span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" x-model="formData.show_people_watching" class="sr-only peer">
                            <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[var(--theme-primary)]"></div>
                        </label>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-[13px] font-medium text-gray-700">Trending / Popular Notice</span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" x-model="formData.show_trending_notice" class="sr-only peer">
                            <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[var(--theme-primary)]"></div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Categories & Tags -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-base font-semibold text-gray-800 mb-5">Categories & Tags</h3>
                
                <div class="space-y-5">
                    <div>
                        <label class="block text-[13px] font-medium text-gray-700 mb-1.5">Category</label>
                        <select x-model="formData.category_id" class="w-full px-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-lg outline-none focus:border-[var(--theme-primary)] focus:bg-white focus:ring-1 focus:ring-[var(--theme-primary)] transition-colors text-sm">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-[13px] font-medium text-gray-700 mb-1.5">Sub Category</label>
                        <select x-model="formData.subcategory_id" class="w-full px-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-lg outline-none focus:border-[var(--theme-primary)] focus:bg-white focus:ring-1 focus:ring-[var(--theme-primary)] transition-colors text-sm">
                            <option value="">Select Sub Category</option>
                            <!-- We can use Alpine to dynamically filter subcategories based on category_id, or just dump all for now based on relation -->
                            <template x-for="cat in {{ json_encode($categories) }}" :key="cat.id">
                                <template x-if="cat.id == formData.category_id">
                                    <template x-for="sub in cat.subcategories" :key="sub.id">
                                        <option :value="sub.id" x-text="sub.name"></option>
                                    </template>
                                </template>
                            </template>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[13px] font-medium text-gray-700 mb-1.5">Tags</label>
                        <input x-model="formData.tags" type="text" placeholder="cotton, summer, gift" class="w-full px-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-lg outline-none focus:border-[var(--theme-primary)] focus:bg-white focus:ring-1 focus:ring-[var(--theme-primary)] transition-colors text-sm">
                        <p class="text-[11px] text-gray-500 mt-1.5">Comma separated.</p>
                    </div>

                    <div>
                        <label class="block text-[13px] font-medium text-gray-700 mb-1.5">Brand</label>
                        <select x-model="formData.brand_id" class="w-full px-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-lg outline-none focus:border-[var(--theme-primary)] focus:bg-white focus:ring-1 focus:ring-[var(--theme-primary)] transition-colors text-sm">
                            <option value="">No brand</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Product Images -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-base font-semibold text-gray-800 mb-5">Product Images</h3>
                
                <div class="space-y-6">
                    <div>
                        <input type="file" id="featured_image_input" accept="image/*" class="hidden" @change="handleFeaturedImage">
                        <div @click="document.getElementById('featured_image_input').click()" class="border-2 border-dashed border-gray-200 hover:border-[var(--theme-primary)] rounded-xl p-6 transition-colors text-center bg-gray-50/30 cursor-pointer relative overflow-hidden">
                            
                            <template x-if="!featuredImagePreview">
                                <div>
                                    <svg class="w-8 h-8 text-gray-400 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                    <span class="block text-sm font-medium text-gray-800 mb-1">Featured Image</span>
                                    <div class="mt-3 flex items-center justify-center gap-2">
                                        <button type="button" class="px-3 py-1 bg-gray-200 hover:bg-gray-300 text-gray-700 text-xs font-medium rounded transition-colors border border-gray-300 shadow-sm pointer-events-none">Browse...</button>
                                        <span class="text-xs text-gray-500">No file selected.</span>
                                    </div>
                                </div>
                            </template>

                            <template x-if="featuredImagePreview">
                                <div>
                                    <img :src="featuredImagePreview" class="mx-auto h-32 object-cover rounded-lg shadow-sm">
                                    <button @click.stop="featuredImagePreview = null; formData.featured_image = ''" type="button" class="absolute top-2 right-2 bg-white/90 rounded-full p-1.5 text-gray-500 hover:text-red-500 hover:bg-white shadow-sm transition-colors">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                    </button>
                                </div>
                            </template>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[13px] font-medium text-gray-700 mb-1.5">Gallery Images</label>
                        <input type="file" id="gallery_images_input" accept="image/*" multiple class="hidden" @change="handleGalleryImages">
                        <div class="w-full px-4 py-3 bg-gray-50/50 border border-gray-200 rounded-lg flex items-center gap-3">
                            <button type="button" @click="document.getElementById('gallery_images_input').click()" class="px-3 py-1 bg-gray-200 hover:bg-gray-300 text-gray-700 text-xs font-medium rounded transition-colors border border-gray-300 shadow-sm">Browse...</button>
                            <span class="text-sm text-gray-500" x-text="galleryImagePreviews.length > 0 ? galleryImagePreviews.length + ' files selected' : 'No files selected.'"></span>
                        </div>
                        <p class="text-[11px] text-gray-500 mt-2">Select multiple images. New thumbnails appear immediately below.</p>
                        
                        <!-- Gallery Previews -->
                        <div class="mt-4 flex flex-wrap gap-3" x-show="galleryImagePreviews.length > 0">
                            <template x-for="(img, index) in galleryImagePreviews" :key="index">
                                <div class="relative w-20 h-20 group">
                                    <img :src="img" class="w-full h-full object-cover rounded-lg border border-gray-200 shadow-sm">
                                    <button @click="removeGalleryImage(index)" type="button" class="absolute -top-2 -right-2 bg-white rounded-full p-1 text-gray-400 hover:text-red-500 hover:bg-gray-50 shadow-sm border border-gray-200 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                    </button>
                                </div>
                            </template>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[13px] font-medium text-gray-700 mb-1.5">Product Video URL</label>
                        <input x-model="formData.video_url" type="text" placeholder="YouTube or MP4 URL" class="w-full px-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-lg outline-none focus:border-[var(--theme-primary)] focus:bg-white focus:ring-1 focus:ring-[var(--theme-primary)] transition-colors text-sm">
                    </div>

                    <div class="pt-4 mt-4 border-t border-gray-100">
                        <label class="block text-[13px] font-medium text-gray-700 mb-1.5">Product Catalog (PDF)</label>
                        <div class="flex items-center gap-4">
                            <input type="file" id="catalog_pdf" accept="application/pdf" @change="handleCatalogUpload" class="hidden">
                            <button type="button" @click="document.getElementById('catalog_pdf').click()" class="px-4 py-2 bg-gray-50 border border-gray-200 text-gray-600 hover:text-[var(--theme-primary)] hover:border-[var(--theme-primary)] text-sm font-medium rounded-lg transition-colors">
                                Browse...
                            </button>
                            <span class="text-sm text-gray-500" x-text="catalogFileName || 'No PDF selected.'"></span>
                            
                            <template x-if="formData.catalog_pdf">
                                <button type="button" @click="formData.catalog_pdf = ''; catalogFileName = ''; document.getElementById('catalog_pdf').value = ''" class="ml-auto text-red-500 hover:text-red-700 p-1">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Availability -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-base font-semibold text-gray-800 mb-5">Availability</h3>
                
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-[13px] font-medium text-gray-700">Cash on Delivery</span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" x-model="formData.cash_on_delivery" class="sr-only peer">
                            <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[var(--theme-primary)]"></div>
                        </label>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-[13px] font-medium text-gray-700">Return allowed</span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" x-model="formData.return_allowed" class="sr-only peer">
                            <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[var(--theme-primary)]"></div>
                        </label>
                    </div>
                    <div>
                        <label class="block text-[13px] font-medium text-gray-700 mb-1.5">Return Window (days)</label>
                        <input type="number" x-model="formData.return_window_days" class="w-full px-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-lg outline-none focus:border-[var(--theme-primary)] focus:bg-white focus:ring-1 focus:ring-[var(--theme-primary)] transition-colors text-sm">
                        <p class="text-[11px] text-gray-500 mt-1.5">Counted from the date the order is marked delivered.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('productForm', () => ({
            selectedType: '{{ $product->type }}',
            isSubmitting: false,
            
            formData: {
                name: @json($product->name),
                slug: @json($product->slug),
                sku: @json($product->sku),
                short_description: @json($product->short_description),
                description: @json($product->description),
                regular_price: @json($product->regular_price),
                sale_price: @json($product->sale_price),
                cost_price: @json($product->cost_price),
                stock_quantity: @json($product->stock_quantity),
                low_stock_alert: @json($product->low_stock_alert),
                barcode: @json($product->barcode),
                weight: @json($product->weight ?? null),
                length: @json($product->length ?? null),
                width: @json($product->width ?? null),
                height: @json($product->height ?? null),
                hsn_code: @json($product->hsn_code ?? null),
                warranty: @json($product->warranty ?? null),
                min_qty: @json($product->min_qty ?? 1),
                max_qty: @json($product->max_qty ?? null),
                seo_title: @json($product->seo_title ?? null),
                seo_description: @json($product->seo_description ?? null),
                specifications: @json($product->specifications ?? []),
                tiered_pricing: @json($product->tiered_pricing ?? []),
                category_id: @json($product->category_id ?? null),
                subcategory_id: @json($product->subcategory_id ?? null),
                brand_id: @json($product->brand_id ?? null),
                tags: @json($product->tags ?? null),
                featured_image: @json($product->featured_image ?? null),
                gallery_images: @json($product->gallery_images ?? []),
                video_url: @json($product->video_url ?? null),
                catalog_pdf: null,
                is_active: @json($product->is_active ?? true),
                is_featured: @json($product->is_featured ?? false),
                is_bestseller: @json($product->is_bestseller ?? false),
                is_new_arrival: @json($product->is_new_arrival ?? false),
                is_trending: @json($product->is_trending ?? false),
                show_offer_box: @json($product->show_offer_box ?? false),
                show_sale_countdown: @json($product->show_sale_countdown ?? false),
                show_people_watching: @json($product->show_people_watching ?? false),
                show_trending_notice: @json($product->show_trending_notice ?? false),
                cash_on_delivery: @json($product->cash_on_delivery ?? true),
                return_allowed: @json($product->return_allowed ?? true),
                return_window_days: @json($product->return_window_days ?? 7),
            },

            featuredImagePreview: @json(($product->featured_image ?? null) ? asset($product->featured_image) : null),
            galleryImagePreviews: @json(!empty($product->gallery_images) ? array_map(function($img) { return asset($img); }, (array)$product->gallery_images) : []),
            catalogFileName: @json(($product->catalog_pdf ?? null) ? basename($product->catalog_pdf) : ''),

        // Attributes & Variations Data
        attributes: [], // from API
        selectedAttributes: {}, // Format: { attr_id: [val_id, val_id] }
        variations: {!! json_encode(collect($product->variations ?? [])->map(function($v) {
            $v = (object)$v;
            return [
                'sku' => $v->sku ?? '',
                'regular_price' => $v->regular_price ?? 0,
                'sale_price' => $v->sale_price ?? null,
                'stock_quantity' => $v->stock_quantity ?? 0,
                'attributes' => (object)($v->attributes ?? []),
                '_comboString' => implode(' / ', array_values((array)($v->attributes ?? []))),
            ];
        })) !!},
        bulkEdit: {
            regular_price: '',
            sale_price: '',
            stock_quantity: '',
            sku_prefix: '',
        },
        
        isSubmitting: false,
        
        init() {
            this.fetchData();
        },
        
        fetchData() {
            fetch('/admin/products/attributes', {
                headers: { 'Accept': 'application/json' }
            })
            .then(res => res.ok ? res.json() : [])
            .then(data => {
                if (!Array.isArray(data)) return;
                this.attributes = data;
                let selections = { ...this.selectedAttributes };
                data.forEach(attr => {
                    if (!selections[attr.id]) {
                        selections[attr.id] = [];
                    }
                });
                
                if (this.variations && this.variations.length > 0) {
                    this.variations.forEach(variation => {
                        if (variation.attributes) {
                            Object.entries(variation.attributes).forEach(([attrName, valName]) => {
                                const attr = data.find(a => a.name === attrName);
                                if (attr) {
                                    const val = attr.values.find(v => v.value === valName);
                                    if (val && !selections[attr.id].includes(val.id)) {
                                        selections[attr.id].push(val.id);
                                    }
                                }
                            });
                        }
                    });
                }
                
                this.selectedAttributes = selections;
            });
        },

        toggleAttributeValue(attrId, valId) {
            let current = this.selectedAttributes[attrId] || [];
            const index = current.indexOf(valId);
            if (index > -1) {
                current.splice(index, 1);
            } else {
                current.push(valId);
            }
            this.selectedAttributes[attrId] = [...current];
        },

        isAttributeValueSelected(attrId, valId) {
            return this.selectedAttributes[attrId] && this.selectedAttributes[attrId].includes(valId);
        },

        selectAllAttributeValues(attrId, values) {
            this.selectedAttributes[attrId] = values.map(v => v.id);
            this.selectedAttributes = { ...this.selectedAttributes };
        },

        generateCombinations() {
            // Get all selected attribute values grouped by attribute
            const attrs = Object.keys(this.selectedAttributes)
                .map(attrId => {
                    const attr = this.attributes.find(a => a.id == attrId);
                    const selectedVals = this.selectedAttributes[attrId];
                    if (!selectedVals || selectedVals.length === 0) return null;
                    return {
                        id: attr.id,
                        name: attr.name,
                        values: selectedVals.map(vid => attr.values.find(v => v.id == vid))
                    };
                }).filter(a => a !== null);

            if (attrs.length === 0) {
                this.variations = [];
                return;
            }

            // Cartesian product logic
            const cartesian = (...args) => args.reduce((a, b) => a.flatMap(d => b.map(e => [d, e].flat())));
            
            const combinations = cartesian(...attrs.map(a => a.values.map(v => ({
                attribute_id: a.id,
                attribute_name: a.name,
                value_id: v.id,
                value_name: v.value
            }))));

            const normalizedCombinations = attrs.length === 1 ? combinations.map(c => [c]) : combinations;

            this.variations = normalizedCombinations.map(combo => {
                const attrObj = {};
                combo.forEach(c => attrObj[c.attribute_name] = c.value_name);
                return {
                    sku: '',
                    regular_price: '',
                    sale_price: '',
                    stock_quantity: 0,
                    attributes: attrObj,
                    _comboString: combo.map(c => c.value_name).join(' / ')
                };
            });
        },

        clearCombinations() {
            this.variations = [];
            this.selectedAttributes = {};
        },

        applyBulkEdit() {
            this.variations.forEach((v, index) => {
                if (this.bulkEdit.regular_price) v.regular_price = this.bulkEdit.regular_price;
                if (this.bulkEdit.sale_price) v.sale_price = this.bulkEdit.sale_price;
                if (this.bulkEdit.stock_quantity) v.stock_quantity = this.bulkEdit.stock_quantity;
                if (this.bulkEdit.sku_prefix) v.sku = this.bulkEdit.sku_prefix + '-' + (index + 1);
            });
        },

        addSpecification() {
            this.formData.specifications.push({ key: '', value: '' });
        },

        removeSpecification(index) {
            this.formData.specifications.splice(index, 1);
        },

        addTieredPrice() {
            this.formData.tiered_pricing.push({ min_qty: '', price: '' });
        },

        removeTieredPrice(index) {
            this.formData.tiered_pricing.splice(index, 1);
        },

        handleFeaturedImage(event) {
            const file = event.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (e) => {
                this.featuredImagePreview = e.target.result;
                this.formData.featured_image = e.target.result; // Base64
            };
            reader.readAsDataURL(file);
        },

        handleGalleryImages(event) {
            const files = event.target.files;
            if (!files.length) return;
            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                const reader = new FileReader();
                reader.onload = (e) => {
                    this.galleryImagePreviews.push(e.target.result);
                    this.formData.gallery_images.push(e.target.result); // Base64
                };
                reader.readAsDataURL(file);
            }
        },

        removeGalleryImage(index) {
            this.galleryImagePreviews.splice(index, 1);
            this.formData.gallery_images.splice(index, 1);
        },

        handleCatalogUpload(event) {
            const file = event.target.files[0];
            if (!file) return;
            if (file.type !== 'application/pdf') {
                alert('Please select a PDF file.');
                return;
            }
            this.catalogFileName = file.name;
            const reader = new FileReader();
            reader.onload = (e) => {
                this.formData.catalog_pdf = e.target.result; // Base64
            };
            reader.readAsDataURL(file);
        },

        submitForm() {
            this.isSubmitting = true;
            
            const payload = {
                type: this.selectedType,
                ...this.formData,
                variations: this.selectedType === 'variable' ? this.variations : []
            };

            fetch('{{ route('admin.products.update', $product->id) }}', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(payload)
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    window.location.href = data.redirect;
                } else if (data.errors) {
                    alert('Validation errors: \n' + Object.values(data.errors).flat().join('\n'));
                    this.isSubmitting = false;
                } else {
                    alert('An error occurred.');
                    this.isSubmitting = false;
                }
            })
            .catch(err => {
                console.error(err);
                alert('An error occurred while saving the product.');
                this.isSubmitting = false;
            });
        },

        productTypes: [
            {
                id: 'simple',
                name: 'Simple',
                desc: 'One price and stock',
                icon: '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>'
            },
            {
                id: 'variable',
                name: 'Variable',
                desc: 'Color, size & variations',
                icon: '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>'
            }
        ]
    }))
})
</script>
            </div>
        </main>
    </div>

</body>
</html>