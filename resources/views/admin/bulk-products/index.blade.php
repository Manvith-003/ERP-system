<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bulk Products | Product Manager | POS System</title>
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
<body class="min-h-screen lg:h-full bg-white text-slate-800 antialiased flex overflow-x-hidden overflow-y-auto lg:overflow-hidden">

    @include('admin.sidebar')

    <div class="flex-1 flex flex-col min-w-0 min-h-screen lg:h-full lg:overflow-hidden bg-white">
        <header class="h-16 border-b border-slate-800/80 bg-[#071322] shrink-0 flex items-center justify-end px-6"><a href="{{ route('admin.pos') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider shadow-xs transition-colors"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg><span>POS</span></a></header>

        <main class="flex-1 overflow-y-auto bg-white p-4 lg:p-6">
            <div class="w-full space-y-6">

                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider transition-all shadow-xs">
                            <span>← BACK</span>
                        </a>
                        <div>
                            <h1 class="text-2xl font-bold text-slate-900 leading-tight">Bulk Products</h1>
                            <p class="text-xs text-slate-500 mt-0.5">Manage bulk liquid/material stock (ml / liters) used to produce finished products.</p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <form action="{{ route('admin.bulk-products.index') }}" method="GET" class="flex items-center w-full sm:w-auto">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Name / SKU..." class="text-xs px-3.5 py-2 border border-slate-200 rounded-l-md focus:outline-none focus:border-blue-500 w-full sm:w-56">
                            <button type="submit" class="px-3 py-2 bg-[#2563eb] text-white text-xs rounded-r-md hover:bg-blue-700 cursor-pointer">Search</button>
                        </form>
                        <a href="{{ route('admin.bulk-products.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider transition-all shadow-xs">
                            + Add Bulk Product
                        </a>
                    </div>
                </div>

                @if(session('success'))
                    <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-medium">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-2xs">
                    <!-- Mobile Card View -->
                    <div class="md:hidden divide-y divide-slate-100">
                        @forelse($bulkProducts as $index => $bp)
                            <div class="p-4 space-y-2.5">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <p class="text-xs font-bold text-slate-900">{{ $bp->name }}</p>
                                        <p class="text-[11px] text-slate-500 font-mono">SKU: {{ $bp->sku ?? '-' }}</p>
                                    </div>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $bp->status ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                        {{ $bp->status ? 'Enabled' : 'Disabled' }}
                                    </span>
                                </div>
                                <div class="text-xs text-slate-600">
                                    Remaining: <span class="font-bold text-slate-900">{{ number_format((float)$bp->stock_ml, 0) }} ml</span>
                                    <span class="text-slate-400">({{ number_format((float)$bp->stock_ml / 1000, 2) }} L)</span>
                                </div>
                                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                                    <a href="{{ route('admin.bulk-products.edit', $bp->id) }}" class="px-2.5 py-1 rounded border border-blue-300 text-blue-600 bg-blue-50/40 text-[11px] font-medium">Edit</a>
                                    <form action="{{ route('admin.bulk-products.destroy', $bp->id) }}" method="POST"
                                        @if(!empty($usedInMap[$bp->id]))
                                            onsubmit="openCannotDeleteModal({{ json_encode($bp->name) }}, {{ json_encode($usedInMap[$bp->id]) }}); return false;"
                                        @else
                                            onsubmit="return confirm('Delete this bulk product?');"
                                        @endif
                                        class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded border border-rose-300 text-rose-600 bg-rose-50/40 text-[11px] font-medium cursor-pointer">Delete</button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="p-8 text-center text-xs text-slate-400">No bulk products found.</div>
                        @endforelse
                    </div>

                    <div class="hidden md:block overflow-x-auto">
                @if(session('error'))
                    <div class="mb-4 p-3.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
                        {{ session('error') }}
                    </div>
                    <script>alert(@json(session('error')));</script>
                @endif
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                    @forelse($bulkProducts as $index => $bp)
                        <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs p-4 flex flex-col justify-between gap-4 hover:shadow-md transition-shadow">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <h3 class="text-sm font-bold text-slate-900">{{ $bp->name }}</h3>
                                    <p class="text-[11px] text-slate-400 font-mono mt-0.5">SKU: {{ $bp->sku }}</p>
                                </div>
                                <form action="{{ route('admin.bulk-products.toggle-status', $bp->id) }}" method="POST" class="inline-flex items-center">
                                    @csrf
                                    <button type="submit" title="{{ $bp->status ? 'Click to Disable' : 'Click to Enable' }}" class="inline-flex items-center gap-1.5 cursor-pointer focus:outline-none">
                                        <span class="relative inline-flex h-5 w-9 shrink-0 items-center rounded-full transition-colors duration-200 {{ $bp->status ? 'bg-emerald-500' : 'bg-slate-300' }}">
                                            <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow-xs transition-transform duration-200 {{ $bp->status ? 'translate-x-4.5' : 'translate-x-0.5' }}"></span>
                                        </span>
                                    </button>
                                </form>
                            </div>

                            <div>
                                <div class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Remaining</div>
                                @php
                                    $unitShort = $bp->unit?->short_name;
                                    $qtyFormatted = rtrim(rtrim(number_format((float)$bp->remaining_ml, 2), '0'), '.');
                                @endphp
                                <span class="inline-block px-2.5 py-1 rounded-full text-xs font-bold {{ $bp->remaining_ml > 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-600' }}">
                                    @if($unitShort && strtolower($unitShort) !== 'ml')
                                        {{ $qtyFormatted }} {{ $unitShort }}
                                    @else
                                        {{ $qtyFormatted }} ml ({{ number_format((float)$bp->remaining_ml / 1000, 2) }} L)
                                    @endif
                                </span>
                            </div>

                            <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                                <span class="text-[11px] font-semibold {{ $bp->status ? 'text-emerald-700' : 'text-slate-400' }}">
                                    {{ $bp->status ? 'Enabled' : 'Disabled' }}
                                </span>
                                <div class="flex items-center gap-1.5">
                                    <a href="{{ route('admin.bulk-products.edit', $bp->id) }}" class="px-2.5 py-1 rounded border border-blue-300 text-blue-600 bg-blue-50/40 hover:bg-blue-50 text-[11px] font-medium">Edit</a>
                                    <form action="{{ route('admin.bulk-products.destroy', $bp->id) }}" method="POST"
                                        @if(!empty($usedInMap[$bp->id]))
                                            onsubmit="openCannotDeleteModal({{ json_encode($bp->name) }}, {{ json_encode($usedInMap[$bp->id]) }}); return false;"
                                        @else
                                            onsubmit="return confirm('Delete this bulk product?');"
                                        @endif
                                        class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded border border-rose-300 text-rose-600 bg-rose-50/40 hover:bg-rose-50 text-[11px] font-medium cursor-pointer">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full bg-white rounded-xl border border-slate-200/80 p-12 text-center text-xs text-slate-400">
                            No bulk products found. Click "+ Add Bulk Product" to create one.
                        </div>
                    @endforelse
                </div>

                <div>{{ $bulkProducts->links() }}</div>
            </div>
        </main>
    </div>
    <div id="cannotDeleteModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-sm w-full border border-slate-200 overflow-hidden">
            <div class="p-6 text-center space-y-3">
                <div class="w-12 h-12 rounded-full bg-rose-50 text-rose-600 flex items-center justify-center mx-auto">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                    </svg>
                </div>
                <h3 class="text-base font-extrabold text-slate-900">Cannot Delete Bulk Product</h3>
                <p class="text-xs text-slate-600">
                    <span id="cannotDeleteName" class="font-bold text-slate-900"></span> is currently used in:
                </p>
                <div id="cannotDeleteList" class="flex flex-wrap justify-center gap-1.5 pt-1"></div>
                <p class="text-[11px] text-slate-400">Remove it from these products or disable it instead.</p>
            </div>
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-center">
                <button type="button" onclick="closeCannotDeleteModal()" class="px-6 py-2 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold cursor-pointer">
                    OK
                </button>
            </div>
        </div>
    </div>
    <script>
        function openCannotDeleteModal(name, products) {
            document.getElementById('cannotDeleteName').textContent = '"' + name + '"';
            const list = document.getElementById('cannotDeleteList');
            list.innerHTML = '';
            (products || []).forEach(p => {
                const badge = document.createElement('span');
                badge.className = 'px-2.5 py-1 rounded-full bg-rose-50 text-rose-700 border border-rose-200 text-[11px] font-semibold';
                badge.textContent = p;
                list.appendChild(badge);
            });
            document.getElementById('cannotDeleteModal').classList.remove('hidden');
        }
        function closeCannotDeleteModal() {
            document.getElementById('cannotDeleteModal').classList.add('hidden');
        }
    </script>
</body>
</html>
