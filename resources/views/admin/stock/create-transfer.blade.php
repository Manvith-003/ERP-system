<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Stock Transfer | ERP System</title>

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
        <!-- Top Navigation Bar -->
        <header class="h-16 border-b border-slate-800/80 bg-[#071322] shrink-0">
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto bg-slate-50 p-6 sm:p-8">
            <div class="max-w-[1400px] mx-auto space-y-6">

                @if($errors->any())
                    <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 text-xs rounded-lg">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Header Actions Row (Back, Title & Top Save Button) -->
                <div class="flex items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <a href="{{ route('admin.stock-transfer') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider transition-all shadow-xs hover:shadow cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            <span>BACK</span>
                        </a>
                        <div>
                            <h1 class="text-2xl font-bold text-slate-900 leading-tight">Create Stock Transfer</h1>
                            <p class="text-xs text-slate-500 mt-0.5">Transfer inventory stocks between storage warehouses.</p>
                        </div>
                    </div>
                    <button type="submit" form="transferCreateForm" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-md bg-[#0ea5e9] hover:bg-[#0284c7] text-white text-xs font-bold transition-all shadow-xs hover:shadow cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                        <span>Save</span>
                    </button>
                </div>

                <!-- Form Card Container -->
                <form id="transferCreateForm" method="POST" action="{{ route('admin.stock-transfer.store') }}" class="space-y-6">
                    @csrf
                    
                    <!-- Top 3 Fields Row: Invoice Number, Warehouse, Stock Transfer Date -->
                    <div class="bg-white rounded-xl border border-slate-200/90 shadow-2xs p-5">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                            
                            <!-- Invoice Number -->
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Invoice Number</label>
                                <input 
                                    type="text" 
                                    name="invoice_number"
                                    value="{{ old('invoice_number', $nextInvoice) }}"
                                    placeholder="Please Enter Invoice Number" 
                                    class="w-full h-10 px-3.5 text-xs rounded-lg border border-slate-200 bg-white placeholder:text-slate-400 text-slate-800 focus:outline-none focus:border-blue-500 transition-colors"
                                >
                                <p class="text-[11px] text-slate-400 mt-1">Leave it blank or use auto-generated</p>
                            </div>

                            <!-- Warehouse (From) -->
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                                    <span class="text-rose-500 mr-0.5">*</span> From Warehouse
                                </label>
                                <div class="relative">
                                    <select name="warehouse_id" required class="w-full h-10 px-3.5 pr-8 text-xs rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:border-blue-500 cursor-pointer appearance-none">
                                        <option value="">Select Warehouse...</option>
                                        @foreach($warehouses as $wh)
                                            <option value="{{ $wh->id }}" {{ old('warehouse_id') == $wh->id ? 'selected' : '' }}>
                                                {{ $wh->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                    </div>
                                </div>
                            </div>

                            <!-- Stock Transfer Date -->
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                                    <span class="text-rose-500 mr-0.5">*</span> Stock Transfer Date
                                </label>
                                <div class="relative">
                                    <input 
                                        type="text" 
                                        name="transfer_date"
                                        value="{{ old('transfer_date', date('d-m-Y h:i a')) }}" 
                                        class="w-full h-10 px-3.5 pr-9 text-xs rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:border-blue-500 transition-colors font-medium"
                                        required
                                    >
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Product Search & Transfer Items Table -->
                    <div class="bg-white rounded-xl border border-slate-200/90 shadow-2xs p-5 space-y-4">
                        
                        <!-- Product Search Dropdown with Quick Add -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Add Product to Transfer</label>
                            <div class="flex items-center gap-2">
                                <div class="relative flex-1">
                                    <select id="productQuickSelect" class="w-full h-10 px-3.5 pr-8 text-xs rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:border-blue-500 cursor-pointer appearance-none">
                                        <option value="">Select product to add...</option>
                                        @foreach($products as $prod)
                                            <option 
                                                value="{{ $prod->id }}" 
                                                data-name="{{ $prod->name }}" 
                                                data-sku="{{ $prod->item_code }}" 
                                                data-price="{{ $prod->sales_price ?? 0 }}"
                                                data-stock="{{ $prod->opening_stock ?? 0 }}"
                                            >
                                                {{ $prod->name }} (SKU: {{ $prod->item_code }} &bull; Price: Rs {{ number_format($prod->sales_price, 2) }} &bull; Stock: {{ $prod->opening_stock ?? 0 }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                    </div>
                                </div>
                                <button type="button" onclick="addProductItem()" title="Add Product" class="px-4 h-10 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold flex items-center gap-1.5 transition-colors cursor-pointer shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                    <span>Add</span>
                                </button>
                            </div>
                        </div>

                        <!-- Product Table -->
                        <div class="border border-slate-200 rounded-lg overflow-hidden">
                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse text-xs" id="transferItemsTable">
                                    <thead>
                                        <tr class="bg-[#3b66c4] text-white uppercase text-[11px] font-semibold tracking-wider select-none">
                                            <th class="py-3 px-4 w-12 text-center">#</th>
                                            <th class="py-3 px-4 min-w-[200px]">Name</th>
                                            <th class="py-3 px-4 min-w-[120px] text-center">Quantity</th>
                                            <th class="py-3 px-4 min-w-[130px] text-right">Unit Price</th>
                                            <th class="py-3 px-4 min-w-[110px] text-center">Discount</th>
                                            <th class="py-3 px-4 min-w-[110px] text-center">Tax</th>
                                            <th class="py-3 px-4 min-w-[130px] text-right">SubTotal</th>
                                            <th class="py-3 px-4 w-16 text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="transferItemsBody" class="divide-y divide-slate-100 text-slate-700">
                                        <tr id="emptyTransferRow">
                                            <td colspan="8" class="py-14 text-center">
                                                <div class="flex flex-col items-center justify-center text-slate-400">
                                                    <div class="w-14 h-14 rounded-full bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-400 mb-2">
                                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                                        </svg>
                                                    </div>
                                                    <span class="text-xs text-slate-400 font-medium">No items added yet. Select a product above.</span>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tfoot>
                                        <tr class="bg-slate-50 border-t border-slate-200 font-bold text-slate-800 text-xs">
                                            <td colspan="6" class="py-3 px-4 text-right pr-6 uppercase tracking-wider text-slate-600">SubTotal</td>
                                            <td class="py-3 px-4 text-right font-extrabold text-slate-900" id="tableSubtotalDisplay">Rs 0.00</td>
                                            <td></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                    </div>

                    <!-- Bottom Grid: Left (Terms & Notes) vs Right (Order Status, Tax, Discount, Shipping & Total) -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                        
                        <!-- Left Columns: Terms and Notes (col-span-7) -->
                        <div class="lg:col-span-7 space-y-4">
                            <div class="bg-white rounded-xl border border-slate-200/90 shadow-2xs p-5 space-y-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Terms & Conditions</label>
                                    <textarea 
                                        name="terms_and_conditions"
                                        rows="3" 
                                        class="w-full p-3 text-xs rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:border-blue-500 transition-colors"
                                    >1. Goods once transferred will be inspected by receiving warehouse.
2. All disputes subject to jurisdiction only.</textarea>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Notes</label>
                                    <textarea 
                                        name="notes"
                                        rows="3" 
                                        placeholder="Notes regarding transfer..." 
                                        class="w-full p-3 text-xs rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:border-blue-500 transition-colors"
                                    ></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Right Columns: Order Status, Tax, Discount, Shipping and Totals (col-span-5) -->
                        <div class="lg:col-span-5 space-y-4">
                            <div class="bg-white rounded-xl border border-slate-200/90 shadow-2xs p-5 space-y-4">
                                
                                <!-- Order Status -->
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                                        <span class="text-rose-500 mr-0.5">*</span> Order Status
                                    </label>
                                    <div class="relative">
                                        <select name="status" required class="w-full h-10 px-3.5 pr-8 text-xs rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:border-blue-500 cursor-pointer appearance-none">
                                            <option value="pending">Pending</option>
                                            <option value="in_transit">In Transit</option>
                                            <option value="completed" selected>Completed</option>
                                        </select>
                                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                        </div>
                                    </div>
                                </div>

                                <!-- Order Tax -->
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Order Tax (%)</label>
                                    <input 
                                        type="number" 
                                        id="orderTaxRate"
                                        name="order_tax_rate" 
                                        value="0" 
                                        min="0"
                                        step="0.01"
                                        oninput="recalculateTotals()"
                                        class="w-full h-10 px-3.5 text-xs rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:border-blue-500"
                                    >
                                </div>

                                <!-- Discount -->
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Discount</label>
                                    <div class="flex items-center">
                                        <span class="h-10 px-3 bg-slate-50 border border-r-0 border-slate-200 rounded-l-lg text-slate-500 text-xs flex items-center justify-center font-semibold">Rs</span>
                                        <input 
                                            type="number" 
                                            id="orderDiscount"
                                            name="discount" 
                                            value="0" 
                                            min="0"
                                            step="0.01"
                                            oninput="recalculateTotals()"
                                            class="w-full h-10 px-3.5 text-xs rounded-r-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:border-blue-500"
                                        >
                                    </div>
                                </div>

                                <!-- Shipping -->
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Shipping</label>
                                    <div class="flex items-center">
                                        <span class="h-10 px-3 bg-slate-50 border border-r-0 border-slate-200 rounded-l-lg text-slate-500 text-xs flex items-center justify-center font-semibold">Rs</span>
                                        <input 
                                            type="number" 
                                            id="orderShipping"
                                            name="shipping" 
                                            value="0" 
                                            min="0"
                                            step="0.01"
                                            oninput="recalculateTotals()"
                                            class="w-full h-10 px-3.5 text-xs rounded-r-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:border-blue-500"
                                        >
                                    </div>
                                </div>

                                <!-- Calculation Breakdown -->
                                <div class="pt-3 border-t border-slate-100 space-y-2 text-xs">
                                    <div class="flex items-center justify-between text-slate-600">
                                        <span>Order Tax Amount</span>
                                        <span class="font-bold text-slate-800" id="summaryTax">Rs 0.00</span>
                                    </div>
                                    <div class="flex items-center justify-between text-slate-600">
                                        <span>Discount</span>
                                        <span class="font-bold text-slate-800" id="summaryDiscount">Rs 0.00</span>
                                    </div>
                                    <div class="flex items-center justify-between text-slate-600">
                                        <span>Shipping</span>
                                        <span class="font-bold text-slate-800" id="summaryShipping">Rs 0.00</span>
                                    </div>
                                    <div class="flex items-center justify-between pt-2 border-t border-slate-100 text-sm font-extrabold text-slate-900">
                                        <span>Grand Total</span>
                                        <span id="summaryGrandTotal">Rs 0.00</span>
                                    </div>
                                </div>

                                <!-- Bottom Full-Width Save Button -->
                                <div class="pt-2">
                                    <button 
                                        type="submit" 
                                        class="w-full h-10 rounded-lg bg-[#0ea5e9] hover:bg-[#0284c7] text-white text-xs font-bold uppercase tracking-wider transition-all shadow-xs hover:shadow flex items-center justify-center gap-1.5 cursor-pointer"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                                        <span>Save</span>
                                    </button>
                                </div>

                            </div>
                        </div>

                    </div>

                </form>

            </div>
        </main>
    </div>

    <!-- Script to handle dynamic items and calculations -->
    <script>
        let itemIndex = 0;

        function addProductItem() {
            const select = document.getElementById('productQuickSelect');
            const val = select.value;
            if (!val) {
                alert('Please select a product first.');
                return;
            }

            const opt = select.options[select.selectedIndex];
            const name = opt.getAttribute('data-name');
            const sku = opt.getAttribute('data-sku');
            const price = parseFloat(opt.getAttribute('data-price') || 0);

            const emptyRow = document.getElementById('emptyTransferRow');
            if (emptyRow) emptyRow.remove();

            itemIndex++;
            const tbody = document.getElementById('transferItemsBody');
            const tr = document.createElement('tr');
            tr.className = 'hover:bg-slate-50/80 transition-colors item-row';
            tr.id = `item-row-${itemIndex}`;
            tr.innerHTML = `
                <td class="py-3 px-4 text-center text-slate-400 font-medium row-idx">${tbody.querySelectorAll('.item-row').length + 1}</td>
                <td class="py-3 px-4">
                    <input type="hidden" name="items[${itemIndex}][product_id]" value="${val}">
                    <div class="font-bold text-slate-900">${name}</div>
                    <div class="text-[11px] text-slate-400 font-mono">SKU: ${sku}</div>
                </td>
                <td class="py-3 px-4 text-center">
                    <input 
                        type="number" 
                        name="items[${itemIndex}][quantity]" 
                        value="1" 
                        min="1" 
                        class="w-20 px-2 py-1 text-center text-xs rounded border border-slate-300 focus:outline-none focus:border-blue-500 item-qty"
                        oninput="updateRowSubtotal(${itemIndex})"
                    >
                </td>
                <td class="py-3 px-4 text-right">
                    <input 
                        type="number" 
                        name="items[${itemIndex}][unit_price]" 
                        value="${price.toFixed(2)}" 
                        step="0.01" 
                        min="0"
                        class="w-24 px-2 py-1 text-right text-xs rounded border border-slate-300 focus:outline-none focus:border-blue-500 item-price"
                        oninput="updateRowSubtotal(${itemIndex})"
                    >
                </td>
                <td class="py-3 px-4 text-center">
                    <input 
                        type="number" 
                        name="items[${itemIndex}][discount]" 
                        value="0" 
                        step="0.01" 
                        min="0"
                        class="w-20 px-2 py-1 text-center text-xs rounded border border-slate-300 focus:outline-none focus:border-blue-500 item-discount"
                        oninput="updateRowSubtotal(${itemIndex})"
                    >
                </td>
                <td class="py-3 px-4 text-center">
                    <input 
                        type="number" 
                        name="items[${itemIndex}][tax]" 
                        value="0" 
                        step="0.01" 
                        min="0"
                        class="w-20 px-2 py-1 text-center text-xs rounded border border-slate-300 focus:outline-none focus:border-blue-500 item-tax"
                        oninput="updateRowSubtotal(${itemIndex})"
                    >
                </td>
                <td class="py-3 px-4 text-right font-bold text-slate-900 row-subtotal-display">
                    Rs ${price.toFixed(2)}
                </td>
                <td class="py-3 px-4 text-center">
                    <button type="button" onclick="removeTransferRow(${itemIndex})" class="w-7 h-7 rounded bg-rose-50 text-rose-600 hover:bg-rose-100 flex items-center justify-center mx-auto transition-colors cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </td>
            `;

            tbody.appendChild(tr);
            select.value = '';
            recalculateTotals();
        }

        function removeTransferRow(idx) {
            const row = document.getElementById(`item-row-${idx}`);
            if (row) row.remove();

            const tbody = document.getElementById('transferItemsBody');
            const rows = tbody.querySelectorAll('.item-row');
            rows.forEach((r, i) => {
                const cell = r.querySelector('.row-idx');
                if (cell) cell.textContent = i + 1;
            });

            if (rows.length === 0) {
                tbody.innerHTML = `
                    <tr id="emptyTransferRow">
                        <td colspan="8" class="py-14 text-center">
                            <div class="flex flex-col items-center justify-center text-slate-400">
                                <div class="w-14 h-14 rounded-full bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-400 mb-2">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                    </svg>
                                </div>
                                <span class="text-xs text-slate-400 font-medium">No items added yet. Select a product above.</span>
                            </div>
                        </td>
                    </tr>
                `;
            }

            recalculateTotals();
        }

        function updateRowSubtotal(idx) {
            const row = document.getElementById(`item-row-${idx}`);
            if (!row) return;

            const qty = parseFloat(row.querySelector('.item-qty').value) || 0;
            const price = parseFloat(row.querySelector('.item-price').value) || 0;
            const discount = parseFloat(row.querySelector('.item-discount').value) || 0;
            const tax = parseFloat(row.querySelector('.item-tax').value) || 0;

            const subtotal = Math.max(0, (qty * price) - discount + tax);
            row.querySelector('.row-subtotal-display').textContent = 'Rs ' + subtotal.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

            recalculateTotals();
        }

        function recalculateTotals() {
            let subtotalSum = 0;
            const rows = document.querySelectorAll('.item-row');
            rows.forEach(row => {
                const qty = parseFloat(row.querySelector('.item-qty').value) || 0;
                const price = parseFloat(row.querySelector('.item-price').value) || 0;
                const discount = parseFloat(row.querySelector('.item-discount').value) || 0;
                const tax = parseFloat(row.querySelector('.item-tax').value) || 0;
                subtotalSum += Math.max(0, (qty * price) - discount + tax);
            });

            document.getElementById('tableSubtotalDisplay').textContent = 'Rs ' + subtotalSum.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

            const taxRate = parseFloat(document.getElementById('orderTaxRate').value) || 0;
            const taxAmt = (subtotalSum * taxRate) / 100;
            const discount = parseFloat(document.getElementById('orderDiscount').value) || 0;
            const shipping = parseFloat(document.getElementById('orderShipping').value) || 0;

            const grandTotal = Math.max(0, subtotalSum + taxAmt - discount + shipping);

            document.getElementById('summaryTax').textContent = 'Rs ' + taxAmt.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            document.getElementById('summaryDiscount').textContent = 'Rs ' + discount.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            document.getElementById('summaryShipping').textContent = 'Rs ' + shipping.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            document.getElementById('summaryGrandTotal').textContent = 'Rs ' + grandTotal.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }
    </script>
</body>
</html>
