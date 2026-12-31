<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Products | Product Manager | POS System</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        .sidebar-item {
            color: #94a3b8;
            background-color: transparent;
            transition: all 0.15s ease-in-out;
            cursor: pointer;
        }

        .sidebar-item:hover {
            color: #ffffff !important;
            background-color: rgba(255, 255, 255, 0.08) !important;
        }

        .sidebar-item:hover svg {
            color: #ffffff !important;
        }

        .sidebar-item.active {
            background-color: #2563eb !important;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35);
        }

        .sidebar-item.active svg {
            color: #ffffff !important;
        }

        .sidebar-subitem {
            color: #94a3b8;
            background-color: transparent;
            transition: all 0.15s ease-in-out;
        }

        .sidebar-subitem:hover {
            color: #ffffff !important;
            background-color: rgba(255, 255, 255, 0.07) !important;
        }

        .sidebar-subitem:hover svg {
            color: #ffffff !important;
        }

        .sidebar-subitem.active {
            background-color: #2563eb !important;
            color: #ffffff !important;
            font-weight: 600;
        }

        .sidebar-subitem.active svg {
            color: #ffffff !important;
        }

        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #0f172a;
        }

        ::-webkit-scrollbar-thumb {
            background: #1e293b;
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #334155;
        }
    </style>
</head>

<body class="min-h-screen lg:h-full bg-slate-50 text-slate-800 antialiased flex overflow-x-hidden overflow-y-auto lg:overflow-hidden">

    <!-- Reusable Sidebar -->
    @include('admin.sidebar')

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 min-h-screen lg:h-full lg:overflow-hidden">

        <!-- Top Navigation Bar -->
        <header class="h-16 border-b border-slate-800/80 bg-[#071322] shrink-0">
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto bg-slate-50 py-6 px-2">
            <div class="w-full space-y-6">

                <!-- Flash Message Alerts -->
                @if (session('success'))
                    <div
                        class="p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-md text-xs flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()"
                            class="text-emerald-500 hover:text-emerald-700">×</button>
                    </div>
                @endif

                <!-- Header Actions Row (Back, Title, Search & Action Buttons) -->
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <!-- Left: Back Button & Title -->
                    <div class="flex items-center gap-4">
                        <a href="{{ route('admin.dashboard') }}"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider transition-all shadow-xs hover:shadow cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            <span>BACK</span>
                        </a>
                        <div>
                            <h1 class="text-2xl font-bold text-slate-900 leading-tight">Products</h1>
                            <p class="text-xs text-slate-500 mt-0.5">Manage items, inventory catalog, units, barcodes,
                                and selling pricing.</p>
                        </div>
                    </div>

                    <!-- Right: Search Bar & Actions -->
                    <div class="flex flex-wrap items-center gap-2.5">
                        <!-- Search Bar -->
                        <form action="{{ route('admin.products.index') }}" method="GET"
                            class="inline-flex items-stretch rounded-md border border-slate-300 bg-white overflow-hidden shadow-2xs h-9">
                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Product Name / SKU..."
                                class="px-3 py-1.5 text-xs text-slate-700 placeholder:text-slate-400 focus:outline-none w-48 sm:w-60">
                            @if (request('type'))
                                <input type="hidden" name="type" value="{{ request('type') }}">
                            @endif
                            <button type="submit"
                                class="px-3 bg-[#3b66c4] hover:bg-[#2f53a3] text-white flex items-center justify-center transition-colors cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </button>
                        </form>

                        @if (auth('admin')->id() === 1)
                            <!-- Add Product Button (Navigates to dedicated page) -->
                            <a href="{{ route('admin.products.create') }}"
                                class="inline-flex items-center gap-1 px-4 py-2 h-9 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-semibold transition-colors shadow-xs cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4" />
                                </svg>
                                <span>Add Product</span>
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Product Type Filter Tabs -->
                <div class="flex items-center gap-8 border-b border-slate-200/80 px-2 pb-1 text-xs">
                    <!-- All Products -->
                    <a href="{{ route('admin.products.index', array_merge(request()->except(['page', 'type']))) }}"
                        class="product-type-tab inline-flex items-center gap-2.5 py-2 font-semibold {{ !request('type') ? 'text-sky-500 border-b-2 border-sky-500' : 'text-slate-700 hover:text-slate-900' }} transition-colors cursor-pointer select-none">
                        <span>All Products</span>
                    </a>

                    <!-- Single Type Product -->
                    <a href="{{ route('admin.products.index', array_merge(request()->except(['page']), ['type' => 'single'])) }}"
                        class="product-type-tab inline-flex items-center gap-2.5 py-2 font-semibold {{ request('type') === 'single' ? 'text-sky-500 border-b-2 border-sky-500' : 'text-slate-700 hover:text-slate-900' }} transition-colors cursor-pointer select-none">
                        <svg class="w-4 h-4 {{ request('type') === 'single' ? 'text-sky-500' : 'text-slate-600' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M4 4h4v4H4V4zm12 0h4v4h-4V4zM4 16h4v4H4v-4zm15 1v6m-3-3h6" />
                        </svg>
                        <span>Single Type</span>
                    </a>

                    <!-- Variant Type Product -->
                    <a href="{{ route('admin.products.index', array_merge(request()->except(['page']), ['type' => 'variant'])) }}"
                        class="product-type-tab inline-flex items-center gap-2.5 py-2 font-medium {{ request('type') === 'variant' ? 'text-sky-500 border-b-2 border-sky-500' : 'text-slate-700 hover:text-slate-900' }} transition-colors cursor-pointer select-none">
                        <svg class="w-4 h-4 {{ request('type') === 'variant' ? 'text-sky-500' : 'text-slate-600' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" />
                        </svg>
                        <span>Variant Type</span>
                    </a>

                    <!-- Custom Product -->
                    <a href="{{ route('admin.products.index', array_merge(request()->except(['page']), ['type' => 'custom'])) }}"
                        class="product-type-tab inline-flex items-center gap-2.5 py-2 font-medium {{ request('type') === 'custom' ? 'text-sky-500 border-b-2 border-sky-500' : 'text-slate-700 hover:text-slate-900' }} transition-colors cursor-pointer select-none">
                        <svg class="w-4 h-4 {{ request('type') === 'custom' ? 'text-sky-500' : 'text-slate-600' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                        </svg>
                        <span>Custom</span>
                    </a>
                </div>

                <!-- Products Data Table -->
                <div class="bg-white rounded-lg shadow-xs border border-slate-200 overflow-hidden">
                    <!-- Mobile Card View -->
                    <div class="md:hidden divide-y divide-slate-100">
                        @forelse($products as $index => $product)
                            <div class="p-4 space-y-3">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex items-center gap-3 min-w-0">
                                        @if($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-11 h-11 rounded-lg object-cover border border-slate-200 shrink-0">
                                        @else
                                            <div class="w-11 h-11 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-400 text-[10px] font-bold shrink-0">IMG</div>
                                        @endif
                                        <div class="min-w-0">
                                            <p class="text-xs font-bold text-slate-900 truncate">{{ $product->name }}</p>
                                            <p class="text-[11px] text-slate-500 font-mono truncate">SKU: {{ $product->sku ?? '-' }}</p>
                                        </div>
                                    </div>
                                    <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 text-[10px] font-semibold shrink-0">{{ $product->category->name ?? 'Uncategorized' }}</span>
                                </div>
                                <div class="flex items-center justify-between text-xs pt-1">
                                    <div class="text-slate-600">
                                        Stock: <span class="font-bold text-slate-900">{{ $product->opening_stock ?? 0 }}</span>
                                    </div>
                                    <div class="font-bold text-blue-700">
                                        Rs {{ number_format((float)($product->sales_price ?? 0), 2) }}
                                    </div>
                                </div>
                                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                                    <a href="{{ route('admin.products.show', $product->id) }}" class="px-2.5 py-1 rounded border border-slate-300 text-slate-700 text-[11px] font-medium">View</a>
                                    <a href="{{ route('admin.products.edit', $product->id) }}" class="px-2.5 py-1 rounded border border-blue-300 text-blue-600 bg-blue-50/40 text-[11px] font-medium">Edit</a>
                                </div>
                            </div>
                        @empty
                            <div class="p-8 text-center text-xs text-slate-400">No products found.</div>
                        @endforelse
                    </div>

                    <!-- Desktop Table View -->
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <!-- Blue Table Header -->
                            <thead>
                                <tr
                                    class="bg-[#3b66c4] text-white uppercase text-[11px] font-semibold tracking-wider select-none">
                                    <th class="py-3 px-4 w-14">SL</th>
                                    <th class="py-3 px-4 min-w-[240px]">Product Name & SKU</th>
                                    <th class="py-3 px-4 min-w-[140px]">Category</th>
                                    <th class="py-3 px-4 min-w-[130px]">Brand</th>
                                    <th class="py-3 px-4 min-w-[110px]">MRP</th>
                                    <th class="py-3 px-4 min-w-[130px]">Selling Price</th>
                                    <th class="py-3 px-4 min-w-[110px]">Status</th>
                                    <th class="py-3 px-4 text-center min-w-[200px]">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700">
                                @forelse($products as $index => $product)
                                    <tr class="hover:bg-slate-50/80 transition-colors">
                                        <td class="py-4 px-4 text-slate-400 font-medium">
                                            {{ $products->firstItem() + $index }}</td>
                                        <td class="py-4 px-4">
                                            <div class="flex items-center gap-3">
                                                @if ($product->image_url)
                                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                                                        class="w-10 h-10 rounded-md object-cover border border-slate-200 shrink-0">
                                                @else
                                                    <div
                                                        class="w-10 h-10 rounded-md bg-blue-50 border border-blue-200 flex items-center justify-center font-bold text-blue-600 text-xs shrink-0">
                                                        {{ strtoupper(substr($product->name, 0, 2)) }}
                                                    </div>
                                                @endif
                                                <div>
                                                    <div class="font-bold text-slate-900">{{ $product->name }}</div>
                                                    <div class="text-[11px] text-slate-400 font-mono mt-0.5">SKU:
                                                        {{ $product->item_code }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-4 px-4">
                                            @if ($product->category)
                                                <span
                                                    class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-slate-100 text-slate-700 border border-slate-200">
                                                    {{ $product->category->name }}
                                                </span>
                                            @else
                                                <span class="text-slate-400 italic">None</span>
                                            @endif
                                        </td>
                                        <td class="py-4 px-4 font-medium text-slate-800">
                                            {{ $product->brand ? $product->brand->name : '-' }}
                                        </td>
                                        @php
                                            $variantsArr = is_array($product->variants) ? $product->variants : [];
                                            $firstVariant = ($product->product_type === 'variant' && !empty($variantsArr)) ? $variantsArr[array_key_first($variantsArr)] : null;
                                            $displayMrp = $firstVariant ? ($firstVariant['mrp'] ?? 0) : ($product->mrp ?? 0);
                                            $displaySalesPrice = $firstVariant ? ($firstVariant['sales_price'] ?? 0) : ($product->sales_price ?? 0);
                                        @endphp
                                        <td class="py-4 px-4 text-slate-600 font-medium">
                                            Rs {{ number_format((float) $displayMrp, 2) }}
                                        </td>
                                        <td class="py-4 px-4 font-bold text-slate-900">
                                            Rs {{ number_format((float) $displaySalesPrice, 2) }}
                                        </td>
                                        <td class="py-4 px-4">
                                            @if (auth('admin')->id() === 1)
                                                <form
                                                    action="{{ route('admin.products.toggle-status', $product->id) }}"
                                                    method="POST" class="inline-flex items-center">
                                                    @csrf
                                                    <button type="submit"
                                                        title="{{ $product->status ? 'Click to Disable' : 'Click to Enable' }}"
                                                        class="inline-flex items-center gap-2 cursor-pointer group focus:outline-none">
                                                        <span
                                                            class="relative inline-flex h-5 w-9 shrink-0 items-center rounded-full transition-colors duration-200 {{ $product->status ? 'bg-emerald-500' : 'bg-slate-300' }}">
                                                            <span
                                                                class="inline-block h-4 w-4 transform rounded-full bg-white shadow-xs transition-transform duration-200 {{ $product->status ? 'translate-x-4.5' : 'translate-x-0.5' }}"></span>
                                                        </span>
                                                        <span
                                                            class="text-[11px] font-semibold {{ $product->status ? 'text-emerald-700' : 'text-slate-500' }}">
                                                            {{ $product->status ? 'Enabled' : 'Disabled' }}
                                                        </span>
                                                    </button>
                                                </form>
                                            @else
                                                <span
                                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $product->status ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                                                    {{ $product->status ? 'Enabled' : 'Disabled' }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-4 px-4">
                                            <div class="flex items-center justify-center gap-1.5">
                                                <a href="{{ route('admin.products.show', $product->id) }}"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded border border-sky-300 text-sky-600 bg-sky-50/40 hover:bg-sky-50 text-[11px] font-medium transition-colors cursor-pointer">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                    Details
                                                </a>

                                                @if (auth('admin')->id() === 1)
                                                    <a href="{{ route('admin.products.edit', $product->id) }}"
                                                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded border border-blue-300 text-blue-600 bg-blue-50/40 hover:bg-blue-50 text-[11px] font-medium transition-colors cursor-pointer">
                                                        <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                        </svg>
                                                        Edit
                                                    </a>

                                                    <form action="{{ route('admin.products.destroy', $product->id) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Are you sure you want to delete this product?');"
                                                        class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded border border-rose-300 text-rose-600 bg-rose-50/40 hover:bg-rose-50 text-[11px] font-medium transition-colors cursor-pointer">
                                                            <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                            </svg>
                                                            Delete
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="py-12 text-center text-slate-400">
                                            <div class="w-12 h-12 mx-auto mb-2 text-slate-300">
                                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1.5"
                                                        d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                                </svg>
                                            </div>
                                            <span class="text-xs">No products found</span>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Standard Pagination Footer -->
                    <div
                        class="px-6 py-3.5 bg-white border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                        <div>
                            Showing <span
                                class="font-semibold text-slate-800">{{ $products->firstItem() ?? 0 }}</span> to <span
                                class="font-semibold text-slate-800">{{ $products->lastItem() ?? 0 }}</span> of <span
                                class="font-semibold text-slate-800">{{ $products->total() }}</span> results
                        </div>
                        <div>
                            {{ $products->links() }}
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <!-- Product Details Modal -->
    <div id="productDetailsModal"
        class="fixed inset-0 z-50 hidden bg-slate-900/40 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-lg overflow-hidden border border-slate-200">
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-200 bg-slate-50">
                <h3 class="font-bold text-slate-800 text-sm" id="detailsModalTitle">Product Details</h3>
                <button type="button" onclick="closeProductDetailsModal()"
                    class="text-slate-400 hover:text-slate-600 text-lg">✕</button>
            </div>
            <div class="p-6 space-y-4 text-xs" id="detailsModalBody">
                <div class="text-center py-6 text-slate-400">Loading details...</div>
            </div>
            <div class="px-6 py-3 bg-slate-50 border-t border-slate-200 text-right">
                <button type="button" onclick="closeProductDetailsModal()"
                    class="px-4 py-2 bg-slate-200 hover:bg-slate-300 rounded text-slate-700 font-semibold text-xs">Close</button>
            </div>
        </div>
    </div>

    <script>
        async function showProductDetails(id) {
            const modal = document.getElementById('productDetailsModal');
            const body = document.getElementById('detailsModalBody');
            modal.classList.remove('hidden');
            body.innerHTML = '<div class="text-center py-6 text-slate-400">Loading details...</div>';

            try {
                const res = await fetch(`/admin/products/${id}`);
                const data = await res.json();

                body.innerHTML = `
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <span class="text-slate-400 block font-medium">Product Name</span>
                            <span class="font-bold text-slate-800 text-sm">${data.name}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block font-medium">SKU / Item Code</span>
                            <span class="font-mono text-slate-700 font-semibold">${data.item_code}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block font-medium">Category</span>
                            <span class="text-slate-700">${data.category ? data.category.name : 'None'}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block font-medium">Brand</span>
                            <span class="text-slate-700">${data.brand ? data.brand.name : 'None'}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block font-medium">Unit</span>
                            <span class="text-slate-700">${data.unit ? data.unit.name + ' (' + data.unit.short_name + ')' : 'None'}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block font-medium">Type</span>
                            <span class="capitalize text-slate-700">${data.product_type}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block font-medium">Purchase Price</span>
                            <span class="text-slate-700 font-semibold">Rs ${parseFloat(data.purchase_price).toFixed(2)}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block font-medium">Selling Price</span>
                            <span class="text-emerald-700 font-bold">Rs ${parseFloat(data.sales_price).toFixed(2)}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block font-medium">MRP</span>
                            <span class="text-slate-700">Rs ${parseFloat(data.mrp).toFixed(2)}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block font-medium">Stock / Alert</span>
                            <span class="text-slate-700 font-medium">${data.opening_stock} / Alert at ${data.quantity_alert ?? 'N/A'}</span>
                        </div>
                        <div class="col-span-2">
                            <span class="text-slate-400 block font-medium">Description</span>
                            <p class="text-slate-600 mt-1">${data.description || 'No description provided.'}</p>
                        </div>
                    </div>
                `;
            } catch (err) {
                body.innerHTML = '<div class="text-rose-500 py-4 text-center">Failed to load product details.</div>';
            }
        }

        function closeProductDetailsModal() {
            document.getElementById('productDetailsModal').classList.add('hidden');
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeProductDetailsModal();
        });
    </script>
</body>

</html>
