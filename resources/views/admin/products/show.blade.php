<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $product->name }} | Product Details | ERP System</title>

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

    @include('admin.sidebar')

    <div class="flex-1 flex flex-col min-h-screen overflow-hidden bg-white">
        <header class="h-16 border-b border-slate-800/80 bg-[#071322] shrink-0"></header>

        <main class="flex-1 overflow-y-auto bg-slate-50/50 p-8 lg:p-10">
            <div class="max-w-[1200px] space-y-6">

                <!-- Header Row -->
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider transition-all shadow-xs hover:shadow">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            <span>BACK</span>
                        </a>
                        <div>
                            <h1 class="text-2xl font-bold text-slate-900 leading-tight">{{ $product->name }}</h1>
                            <p class="text-xs text-slate-500 mt-0.5">SKU: <span class="font-mono font-semibold text-slate-700">{{ $product->item_code }}</span></p>
                        </div>
                    </div>

                    @if(auth('admin')->id() === 1)
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold uppercase tracking-wider transition-all shadow-xs">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            Edit Product
                        </a>
                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold uppercase tracking-wider transition-all shadow-xs cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                Delete
                            </button>
                        </form>
                    </div>
                    @endif
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Left Column: Image & Status -->
                    <div class="space-y-6">
                        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-2xs">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Product Image</h3>
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-64 object-contain rounded-lg border border-slate-100 bg-slate-50">
                            @else
                                <div class="w-full h-64 rounded-lg border border-dashed border-slate-200 bg-slate-50 flex items-center justify-center text-slate-400 text-xs">
                                    No image uploaded
                                </div>
                            @endif
                        </div>

                        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-2xs space-y-3">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Status & Visibility</h3>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-500">Status</span>
                                @if($product->status)
                                    <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 font-semibold">Enabled</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 font-semibold">Disabled</span>
                                @endif
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-500">Product Type</span>
                                <span class="font-semibold text-slate-800 capitalize">{{ $product->product_type ?? 'single' }}</span>
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-500">URL Slug</span>
                                <span class="font-mono text-slate-700">{{ $product->slug ?? '—' }}</span>
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-500">Featured</span>
                                <span class="font-semibold {{ $product->is_featured ? 'text-emerald-600' : 'text-slate-400' }}">{{ $product->is_featured ? 'Yes' : 'No' }}</span>
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-500">Best Seller</span>
                                <span class="font-semibold {{ $product->is_bestseller ? 'text-emerald-600' : 'text-slate-400' }}">{{ $product->is_bestseller ? 'Yes' : 'No' }}</span>
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-500">New Arrival</span>
                                <span class="font-semibold {{ $product->is_new_arrival ? 'text-emerald-600' : 'text-slate-400' }}">{{ $product->is_new_arrival ? 'Yes' : 'No' }}</span>
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-500">Trending</span>
                                <span class="font-semibold {{ $product->is_trending ? 'text-emerald-600' : 'text-slate-400' }}">{{ $product->is_trending ? 'Yes' : 'No' }}</span>
                            </div>
                            <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                                <span>Created</span>
                                <span>{{ $product->created_at ? $product->created_at->format('d M Y, h:i A') : '—' }}</span>
                            </div>
                            <div class="flex items-center justify-between text-[11px] text-slate-400">
                                <span>Updated</span>
                                <span>{{ $product->updated_at ? $product->updated_at->format('d M Y, h:i A') : '—' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Full Details -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Basic Info -->
                        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-2xs">
                            <h3 class="text-sm font-bold text-slate-800 mb-4 pb-2 border-b border-slate-100">Basic Information</h3>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-5 text-xs">
                                <div>
                                    <span class="text-slate-400 block mb-1">Category</span>
                                    <span class="font-semibold text-slate-800">{{ $product->category ? $product->category->name : 'None' }}</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block mb-1">Brand</span>
                                    <span class="font-semibold text-slate-800">{{ $product->brand ? $product->brand->name : 'None' }}</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block mb-1">Unit</span>
                                    <span class="font-semibold text-slate-800">{{ $product->unit ? $product->unit->name . ' (' . $product->unit->short_name . ')' : 'None' }}</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block mb-1">Barcode Symbology</span>
                                    <span class="font-semibold text-slate-800">{{ $product->barcode_symbology ?? 'CODE128' }}</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block mb-1">Tax</span>
                                    <span class="font-semibold text-slate-800">{{ $product->tax ?? 'None' }}</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block mb-1">Tags</span>
                                    <span class="font-semibold text-slate-800">{{ $product->tags ?? '—' }}</span>
                                </div>
                            </div>
                        </div>

                        @if($product->product_type === 'variant')
                        <!-- Product Variants -->
                        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-2xs">
                            <h3 class="text-sm font-bold text-slate-800 mb-4 pb-2 border-b border-slate-100">
                                Product Variants {{ !empty($product->variants) ? '(' . count($product->variants) . ')' : '' }}
                            </h3>
                            @if(!empty($product->variants) && is_array($product->variants))
                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse text-xs">
                                    <thead>
                                        <tr class="bg-slate-50 text-slate-600 text-[11px] font-bold uppercase border-b border-slate-200">
                                            <th class="py-2.5 px-3">Size</th>
                                            <th class="py-2.5 px-3">Item Code</th>
                                            <th class="py-2.5 px-3">Total ML</th>
                                            <th class="py-2.5 px-3">ml / Unit</th>
                                            <th class="py-2.5 px-3">Units</th>
                                            <th class="py-2.5 px-3">Sales Price</th>
                                            <th class="py-2.5 px-3">MRP</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        @foreach($product->variants as $v)
                                        <tr class="hover:bg-slate-50/70">
                                            <td class="py-2.5 px-3 font-bold text-blue-700">{{ $v['size_name'] ?? '—' }}</td>
                                            <td class="py-2.5 px-3 font-mono text-slate-600">{{ $v['item_code'] ?? '—' }}</td>
                                            <td class="py-2.5 px-3 font-semibold text-slate-800">{{ number_format((float)($v['total_ml'] ?? 0), 0) }} ml</td>
                                            <td class="py-2.5 px-3 text-slate-600">{{ number_format((float)($v['ml_per_unit'] ?? 0), 0) }} ml</td>
                                            <td class="py-2.5 px-3 font-bold text-emerald-700">{{ $v['total_units'] ?? $v['opening_stock'] ?? 0 }} Units</td>
                                            <td class="py-2.5 px-3 font-semibold text-slate-800">Rs {{ number_format((float)($v['sales_price'] ?? 0), 2) }}</td>
                                            <td class="py-2.5 px-3 text-slate-600">Rs {{ number_format((float)($v['mrp'] ?? 0), 2) }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @else
                            <p class="text-xs text-slate-400">No variant breakdown saved for this product yet. Create a new variant product or edit &amp; save variants to view them here.</p>
                            @endif
                        </div>
                        @endif

                        <!-- Pricing & Stock -->
                        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-2xs">
                            <h3 class="text-sm font-bold text-slate-800 mb-4 pb-2 border-b border-slate-100">Pricing & Inventory</h3>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-5 text-xs">
                                <div>
                                    <span class="text-slate-400 block mb-1">Purchase Price</span>
                                    <span class="text-sm font-bold text-slate-800">Rs {{ number_format((float)($product->purchase_price ?? 0), 2) }}</span>
                                    <span class="text-[11px] text-slate-400 block">{{ ucwords(str_replace('_', ' ', $product->purchase_tax_type ?? 'without_tax')) }}</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block mb-1">Selling Price</span>
                                    <span class="text-sm font-bold text-emerald-700">Rs {{ number_format((float)($product->sales_price ?? 0), 2) }}</span>
                                    <span class="text-[11px] text-slate-400 block">{{ ucwords(str_replace('_', ' ', $product->sales_tax_type ?? 'without_tax')) }}</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block mb-1">MRP</span>
                                    <span class="text-sm font-bold text-slate-800">Rs {{ number_format((float)($product->mrp ?? 0), 2) }}</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block mb-1">Current Stock</span>
                                    <span class="text-sm font-bold text-blue-700">{{ $product->opening_stock ?? 0 }} Units</span>
                                    @if(($product->ml_per_unit ?? 0) > 0)
                                        <span class="text-[11px] text-slate-400 block">{{ number_format((float)$product->ml_per_unit, 2) }} ml / unit</span>
                                    @endif
                                </div>
                                <div>
                                    <span class="text-slate-400 block mb-1">Remaining Liters</span>
                                    @php
                                        $liveMl = ((float)($product->opening_stock ?? 0)) * ((float)($product->ml_per_unit ?? 0));
                                        $liveLiters = $liveMl > 0 ? $liveMl / 1000 : (float)($product->total_liters ?? 0);
                                    @endphp
                                    <span class="text-sm font-bold text-indigo-700">{{ number_format($liveLiters, 2) }} L</span>
                                    @if($liveMl > 0)
                                        <span class="text-[11px] text-slate-400 block">{{ number_format($liveMl, 0) }} ml total</span>
                                    @endif
                                </div>
                                <div>
                                    <span class="text-slate-400 block mb-1">Low Stock Alert</span>
                                    <span class="font-semibold text-slate-800">{{ $product->quantity_alert ?? 'N/A' }}</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block mb-1">Opening Total Liters</span>
                                    <span class="font-semibold text-slate-800">{{ $product->total_liters ? number_format((float)$product->total_liters, 2) . ' L' : '—' }}</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block mb-1">Opening Stock Date</span>
                                    <span class="font-semibold text-slate-800">{{ $product->opening_stock_date ?? '—' }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Delivery & Return Policy -->
                        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-2xs">
                            <h3 class="text-sm font-bold text-slate-800 mb-4 pb-2 border-b border-slate-100">Delivery & Return Policy</h3>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-5 text-xs">
                                <div>
                                    <span class="text-slate-400 block mb-1">Cash on Delivery</span>
                                    <span class="font-semibold {{ $product->cash_on_delivery ? 'text-emerald-600' : 'text-slate-500' }}">{{ $product->cash_on_delivery ? 'Allowed' : 'Not Allowed' }}</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block mb-1">Return Allowed</span>
                                    <span class="font-semibold {{ $product->return_allowed ? 'text-emerald-600' : 'text-slate-500' }}">{{ $product->return_allowed ? 'Yes' : 'No' }}</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block mb-1">Return Window</span>
                                    <span class="font-semibold text-slate-800">{{ $product->return_window_days ? $product->return_window_days . ' Days' : '—' }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-2xs">
                            <h3 class="text-sm font-bold text-slate-800 mb-3 pb-2 border-b border-slate-100">Description</h3>
                            <p class="text-xs text-slate-600 leading-relaxed whitespace-pre-line">{{ $product->description ?: 'No description provided.' }}</p>
                        </div>

                        @if(!empty($product->specifications) && is_array($product->specifications))
                        <!-- Specifications -->
                        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-2xs">
                            <h3 class="text-sm font-bold text-slate-800 mb-3 pb-2 border-b border-slate-100">Specifications</h3>
                            <div class="divide-y divide-slate-100 text-xs">
                                @foreach($product->specifications as $spec)
                                    @if(!empty($spec['key']) || !empty($spec['value']))
                                    <div class="py-2 flex justify-between gap-4">
                                        <span class="text-slate-500 font-medium">{{ $spec['key'] ?? '' }}</span>
                                        <span class="text-slate-800 font-semibold">{{ $spec['value'] ?? '' }}</span>
                                    </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

            </div>
        </main>
    </div>

</body>
</html>
