<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Stock Adjustment | ERP System</title>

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
<body class="h-full bg-slate-100 text-slate-800 antialiased flex overflow-hidden">

    <!-- Reusable Sidebar -->
    @include('admin.sidebar')

    <!-- Main Wrapper with Empty Top Bar -->
    <div class="flex-1 flex flex-col min-h-screen overflow-hidden">
        <!-- Top Navigation Bar matching reference photo -->
        <header class="h-16 border-b border-slate-800/80 bg-[#071322] shrink-0">
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto bg-slate-50 p-6 sm:p-8">
            <div class="max-w-[1400px] mx-auto space-y-6">

                @if(session('success'))
                    <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs rounded-lg flex items-center justify-between">
                        <span>{{ session('success') }}</span>
                        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 font-bold">&times;</button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 text-xs rounded-lg">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Header Actions Row (Back, Title, Search & Action Buttons) -->
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <!-- Left: Back Button & Title -->
                    <div class="flex items-center gap-4">
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider transition-all shadow-xs hover:shadow cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            <span>BACK</span>
                        </a>
                        <div>
                            <h1 class="text-2xl font-bold text-slate-900 leading-tight">Stock Adjustment</h1>
                            <p class="text-xs text-slate-500 mt-0.5">Track, audit, and adjust inventory quantities for discrepancies, damages, or recounts.</p>
                        </div>
                    </div>

                    <!-- Right: Search Bar & Actions -->
                    <div class="flex flex-wrap items-center gap-2.5">
                        <!-- Search Bar -->
                        <form method="GET" action="{{ route('admin.stock-adjustment') }}" class="relative w-full sm:w-64">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                            <input 
                                type="text" 
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Search adjustments..." 
                                class="w-full text-xs pl-9 pr-4 py-2 h-9 rounded-md border border-slate-300 bg-white placeholder:text-slate-400 text-slate-800 focus:outline-none focus:border-blue-500 shadow-2xs"
                                onkeypress="if(event.key === 'Enter') this.form.submit()"
                            >
                        </form>

                        <!-- Add New Adjustment Button (Opens Modal) -->
                        <button 
                            type="button" 
                            onclick="openAdjustmentModal()"
                            class="inline-flex items-center gap-1 px-4 py-2 h-9 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-semibold transition-colors shadow-xs cursor-pointer"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span>Add New Adjustment</span>
                        </button>
                    </div>
                </div>

                <!-- Stock Adjustments Data Table -->
                <div class="bg-white rounded-lg shadow-xs border border-slate-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs" id="adjustmentTable">
                            <!-- Blue Table Header -->
                            <thead>
                                <tr class="bg-[#3b66c4] text-white uppercase text-[11px] font-semibold tracking-wider select-none">
                                    <th class="py-3 px-4 w-14">SL</th>
                                    <th class="py-3 px-4 min-w-[150px]">Date & Time</th>
                                    <th class="py-3 px-4 min-w-[220px]">Product</th>
                                    <th class="py-3 px-4 min-w-[130px] text-center">Previous Stock</th>
                                    <th class="py-3 px-4 min-w-[140px] text-center">Adjustment Type</th>
                                    <th class="py-3 px-4 min-w-[120px] text-center">Quantity</th>
                                    <th class="py-3 px-4 min-w-[200px]">Notes</th>
                                    <th class="py-3 px-4 text-center min-w-[140px]">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700">
                                @forelse($adjustments as $index => $adj)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="py-4 px-4 text-slate-400 font-medium">{{ $adjustments->firstItem() + $index }}</td>
                                    <td class="py-4 px-4 font-medium text-slate-800 whitespace-nowrap">
                                        {{ $adj->created_at->format('d-m-Y h:i a') }}
                                    </td>
                                    <td class="py-4 px-4">
                                        <div class="font-bold text-slate-900">{{ $adj->product->name ?? 'Deleted Product' }}</div>
                                        <div class="text-[11px] text-slate-400 font-mono">SKU: {{ $adj->product->item_code ?? 'N/A' }}</div>
                                    </td>
                                    <td class="py-4 px-4 text-center font-semibold text-slate-700">
                                        {{ $adj->previous_stock }} PCS
                                    </td>
                                    <td class="py-4 px-4 text-center">
                                        @if($adj->type === 'Add')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                                            Add
                                        </span>
                                        @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4"/></svg>
                                            Subtract
                                        </span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4 text-center font-extrabold {{ $adj->type === 'Add' ? 'text-emerald-600' : 'text-rose-600' }}">
                                        {{ $adj->type === 'Add' ? '+' : '-' }}{{ $adj->quantity }}
                                    </td>
                                    <td class="py-4 px-4 text-slate-500 max-w-[240px] truncate" title="{{ $adj->notes ?? 'None' }}">
                                        {{ $adj->notes ?: '-' }}
                                    </td>
                                    <td class="py-4 px-4">
                                        <div class="flex items-center justify-center gap-1.5">
                                            <form action="{{ route('admin.stock-adjustment.destroy', $adj->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this adjustment? This will revert the product inventory count.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1 rounded border border-rose-300 text-rose-600 bg-rose-50/40 hover:bg-rose-50 text-[11px] font-medium transition-colors cursor-pointer">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="py-16 text-center text-slate-400">
                                        <div class="flex flex-col items-center justify-center">
                                            <svg class="w-12 h-12 text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                            </svg>
                                            <p class="text-xs font-semibold text-slate-500">No stock adjustments recorded yet.</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($adjustments->hasPages())
                    <div class="p-4 border-t border-slate-200 bg-slate-50">
                        {{ $adjustments->links() }}
                    </div>
                    @endif
                </div>

            </div>
        </main>
    </div>

    <!-- Add New Stock Adjustment Modal -->
    <div id="adjustmentModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs hidden">
        <div class="bg-white rounded-xl shadow-2xl border border-slate-200 w-full max-w-xl mx-4 overflow-hidden animate-in fade-in zoom-in-95 duration-150">
            
            <!-- Modal Header -->
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                <h3 class="text-base font-bold text-slate-900">Add Stock Adjustment</h3>
                <button type="button" onclick="closeAdjustmentModal()" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 flex items-center justify-center transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Modal Form -->
            <form id="adjustmentForm" method="POST" action="{{ route('admin.stock-adjustment.store') }}">
                @csrf
                <div class="p-6 space-y-4">
                    
                    <!-- Warehouse Selection -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Warehouse</label>
                        <select name="warehouse_id" class="w-full h-10 px-3 text-xs rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:border-blue-500">
                            <option value="">Default Warehouse</option>
                            @foreach($warehouses as $wh)
                                <option value="{{ $wh->id }}">{{ $wh->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Product Selection -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                            <span class="text-rose-500 mr-0.5">*</span> Product
                        </label>
                        <div class="relative">
                            <select 
                                id="modalProductSelect" 
                                name="product_id" 
                                required
                                onchange="handleProductSelect(this)"
                                class="w-full h-10 px-3.5 pr-9 text-xs rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:border-blue-500 transition-colors"
                            >
                                <option value="">Select Product...</option>
                                @foreach($products as $prod)
                                    <option value="{{ $prod->id }}" data-stock="{{ $prod->opening_stock ?? 0 }}">
                                        {{ $prod->name }} (SKU: {{ $prod->item_code }} &bull; Stock: {{ $prod->opening_stock ?? 0 }} PCS)
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- 3 Column Row: Current Stock, Quantity, Adjustment Type -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-center pt-1">
                        <!-- Current Stock -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Current Stock</label>
                            <div id="modalCurrentStock" class="h-10 px-3 flex items-center text-xs font-bold text-slate-600 bg-slate-50 rounded-lg border border-slate-200">
                                -
                            </div>
                        </div>

                        <!-- Quantity -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                                <span class="text-rose-500 mr-0.5">*</span> Quantity
                            </label>
                            <input 
                                type="number" 
                                name="quantity"
                                id="modalQuantity"
                                value="1" 
                                min="1"
                                class="w-full h-10 px-3 text-xs rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:border-blue-500 font-semibold"
                                required
                            >
                        </div>

                        <!-- Adjustment Type -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Adjustment Type</label>
                            <div class="relative">
                                <select 
                                    name="type"
                                    id="modalAdjustmentType"
                                    class="w-full h-10 px-3 pr-8 text-xs rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:border-blue-500 cursor-pointer font-medium"
                                >
                                    <option value="Add">Add</option>
                                    <option value="Subtract">Subtract</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Notes Textarea -->
                    <div class="pt-1">
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Notes</label>
                        <textarea 
                            name="notes"
                            id="modalNotes"
                            rows="3" 
                            placeholder="Write notes regarding discrepancy, audit details, damage, etc." 
                            class="w-full p-3 text-xs rounded-lg border border-slate-300 focus:border-blue-500 bg-white text-slate-800 focus:outline-none transition-colors resize-y"
                        ></textarea>
                    </div>

                </div>

                <!-- Modal Footer Actions (Create & Cancel) -->
                <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-2.5">
                    <button 
                        type="submit" 
                        class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-lg bg-[#0ea5e9] hover:bg-[#0284c7] text-white text-xs font-bold transition-all shadow-xs hover:shadow cursor-pointer"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                        </svg>
                        <span>Create</span>
                    </button>
                    <button 
                        type="button" 
                        onclick="closeAdjustmentModal()"
                        class="px-4 py-2.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-colors cursor-pointer"
                    >
                        Cancel
                    </button>
                </div>
            </form>

        </div>
    </div>

    <!-- Scripts -->
    <script>
        function openAdjustmentModal() {
            document.getElementById('adjustmentModal').classList.remove('hidden');
        }

        function closeAdjustmentModal() {
            document.getElementById('adjustmentModal').classList.add('hidden');
            document.getElementById('adjustmentForm').reset();
            document.getElementById('modalCurrentStock').textContent = '-';
        }

        function handleProductSelect(select) {
            const selectedOpt = select.options[select.selectedIndex];
            const stock = selectedOpt ? selectedOpt.getAttribute('data-stock') : null;
            const stockDiv = document.getElementById('modalCurrentStock');
            if (stock !== null && select.value) {
                stockDiv.textContent = stock + ' PCS';
            } else {
                stockDiv.textContent = '-';
            }
        }

        // Close modal on click outside
        document.getElementById('adjustmentModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeAdjustmentModal();
            }
        });
    </script>
</body>
</html>
