<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Stock Transfer | POS System</title>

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
        .transfer-tab { border-bottom: 2px solid transparent; transition: all 0.15s ease; cursor: pointer; }
        .transfer-tab.active { color: #0ea5e9; border-bottom-color: #0ea5e9; font-weight: 700; }
        .transfer-tab:not(.active) { color: #64748b; font-weight: 500; }
        .transfer-tab:not(.active):hover { color: #0f172a; }
    </style>
</head>
<body class="h-full bg-slate-100 text-slate-800 antialiased flex overflow-hidden">

    <!-- Reusable Sidebar -->
    @include('admin.sidebar')

    <!-- Main Wrapper with Empty Top Bar -->
    <div class="flex-1 flex flex-col min-h-screen overflow-hidden">
        <!-- Top Navigation Bar -->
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

                <!-- Header Actions Row (Back & Title) -->
                <div class="flex items-center gap-4">
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider transition-all shadow-xs hover:shadow cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        <span>BACK</span>
                    </a>
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900 leading-tight">Stock Transfer</h1>
                        <p class="text-xs text-slate-500 mt-0.5">Move inventory, transit logs, and incoming receipts.</p>
                    </div>
                </div>

                <!-- Filters & Action Buttons (Below Title) -->
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <!-- Filters Row: Search & Date Picker -->
                    <form method="GET" action="{{ route('admin.stock-transfer') }}" class="flex flex-wrap items-center gap-2.5">
                        <!-- Search by Invoice Number -->
                        <div class="relative w-full sm:w-56">
                            <input 
                                type="text" 
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Search By Invoice N..." 
                                class="w-full text-xs pl-3.5 pr-8 py-2 h-9 rounded-md border border-slate-300 bg-white placeholder:text-slate-400 text-slate-800 focus:outline-none focus:border-blue-500 shadow-2xs"
                                onkeypress="if(event.key === 'Enter') this.form.submit()"
                            >
                            <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                        </div>

                        @if(request()->anyFilled(['search', 'start_date', 'end_date']))
                        <a href="{{ route('admin.stock-transfer') }}" class="text-xs text-rose-600 hover:text-rose-800 font-semibold px-2 py-1">
                            Reset Filters
                        </a>
                        @endif
                    </form>

                    <!-- Transfer Stock & Requested Stock Buttons -->
                    <div class="flex items-center gap-2 shrink-0">
                        <a 
                            href="{{ route('admin.stock-requests') }}" 
                            class="inline-flex items-center gap-1.5 px-4 py-2 h-9 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition-colors shadow-xs cursor-pointer shrink-0"
                        >
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span>Requested Stock</span>
                        </a>
                        <a 
                            href="{{ route('admin.stock-transfer.create') }}" 
                            id="btnAddNewTransfer"
                            class="inline-flex items-center gap-1.5 px-4 py-2 h-9 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold transition-colors shadow-xs cursor-pointer shrink-0"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                            </svg>
                            <span>Transfer Stock</span>
                        </a>
                    </div>
                </div>

                <!-- Tabs: Transferred -->
                <div class="flex items-center gap-6 border-b border-slate-200">
                    <button 
                        type="button" 
                        onclick="switchTransferTab('transferred', this)" 
                        class="transfer-tab active pb-3 text-sm flex items-center gap-2"
                    >
                        <span>Transferred</span>
                    </button>
                </div>

                <!-- Stock Transfer Table Container -->
                <div class="bg-white rounded-lg shadow-xs border border-slate-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <!-- Blue Table Header matching POS System -->
                            <thead>
                                <tr class="bg-[#3b66c4] text-white uppercase text-[11px] font-semibold tracking-wider select-none">
                                    <th class="py-3 px-4 min-w-[150px]">Invoice Number</th>
                                    <th class="py-3 px-4 min-w-[150px]">Stock Transfer Date</th>
                                    <th class="py-3 px-4 min-w-[160px]">Stock Transfer Status</th>
                                    <th class="py-3 px-4 min-w-[140px] text-center">Items Transferred</th>
                                    <th class="py-3 px-4 w-24 text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700">
                                @forelse($transfers as $transfer)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="py-4 px-4 font-mono font-bold text-blue-600">
                                        {{ $transfer->invoice_number }}
                                    </td>
                                    <td class="py-4 px-4 text-slate-600 whitespace-nowrap">
                                        {{ $transfer->transfer_date ? $transfer->transfer_date->format('d-m-Y h:i a') : '-' }}
                                    </td>
                                    <td class="py-4 px-4">
                                        @php
                                            $hasMissing = $transfer->items->contains(fn ($i) => $i->received_quantity !== null && (float) $i->received_quantity < (float) $i->quantity);
                                        @endphp
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            @if($transfer->status === 'completed')
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Completed</span>
                                            @elseif($transfer->status === 'in_transit')
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">In Transit</span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-slate-100 text-slate-700 border border-slate-200">Pending</span>
                                            @endif
                                            @if($hasMissing)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-rose-50 text-rose-600 border border-rose-200">Missing Stock</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 text-center font-bold text-slate-800">
                                        {{ $transfer->items->count() }}
                                    </td>
                                    <td class="py-4 px-4 text-center">
                                        <a href="{{ route('admin.stock-transfer.show', $transfer->id) }}" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-[11px] font-bold">
                                            View
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="py-20 text-center">
                                        <div class="flex flex-col items-center justify-center text-slate-400">
                                            <div class="w-16 h-16 rounded-full bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-400 mb-2">
                                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                                </svg>
                                            </div>
                                            <span class="text-xs text-slate-400 font-medium">No stock transfers found</span>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($transfers->hasPages())
                    <div class="p-4 border-t border-slate-200 bg-slate-50">
                        {{ $transfers->links() }}
                    </div>
                    @endif
                </div>

            </div>
        </main>
    </div>

    <!-- Tab Switching Script -->
    <script>
        function switchTransferTab(tab, btn) {
            document.querySelectorAll('.transfer-tab').forEach(t => t.classList.remove('active'));
            btn.classList.add('active');

            const addBtn = document.getElementById('btnAddNewTransfer');

            if (tab === 'received') {
                if (addBtn) addBtn.style.display = 'none';
            } else {
                if (addBtn) addBtn.style.display = '';
                if (whFilter) whFilter.style.display = '';
            }
        }
    </script>
    @foreach($transfers as $transfer)
        <div id="adminTransferModal-{{ $transfer->id }}" class="fixed inset-0 z-50 hidden bg-slate-900/40 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-xl shadow-xl max-w-2xl w-full border border-slate-200 overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 font-mono">{{ $transfer->invoice_number }}</h3>
                        <p class="text-[11px] text-slate-500">
                            {{ $transfer->store?->name ? 'To: ' . $transfer->store->name . ' • ' : '' }}
                            {{ $transfer->transfer_date ? $transfer->transfer_date->format('d M Y, h:i A') : '' }}
                        </p>
                    </div>
                    <button type="button" onclick="closeAdminTransferModal({{ $transfer->id }})" class="text-slate-400 hover:text-slate-600 text-base cursor-pointer">✕</button>
                </div>
                <div class="max-h-[65vh] overflow-y-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase text-slate-500">
                                <th class="py-3 px-5">Bulk Product</th>
                                <th class="py-3 px-5 text-right">Transferred</th>
                                <th class="py-3 px-5 text-right">Received</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($transfer->items as $item)
                                <tr>
                                    <td class="py-3 px-5">
                                        <div class="font-bold text-slate-900">{{ $item->bulkProduct->name ?? $item->product->name ?? '—' }}</div>
                                        @if($item->bulkProduct?->sku)
                                            <div class="text-[11px] text-slate-400 font-mono">SKU: {{ $item->bulkProduct->sku }}</div>
                                        @endif
                                    </td>
                                    <td class="py-3 px-5 text-right font-semibold text-slate-700">{{ number_format((float) $item->quantity, 0) }} ml</td>
                                    <td class="py-3 px-5 text-right font-bold {{ $item->received_quantity !== null ? 'text-emerald-700' : 'text-slate-400' }}">
                                        {{ $item->received_quantity !== null ? number_format((float) $item->received_quantity, 0) . ' ml' : 'Pending' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-100 flex justify-end">
                    <button type="button" onclick="closeAdminTransferModal({{ $transfer->id }})" class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100 cursor-pointer">Close</button>
                </div>
            </div>
        </div>
    @endforeach
    <script>
        function openAdminTransferModal(id) {
            document.getElementById('adminTransferModal-' + id).classList.remove('hidden');
        }
        function closeAdminTransferModal(id) {
            document.getElementById('adminTransferModal-' + id).classList.add('hidden');
        }
    </script>
</body>
</html>
