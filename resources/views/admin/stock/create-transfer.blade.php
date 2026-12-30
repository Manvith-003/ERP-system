<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Stock Transfer | POS System</title>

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
                            <p class="text-xs text-slate-500 mt-0.5">Transfer inventory stocks.</p>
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
                    @if(!empty($stockRequest))
                        <input type="hidden" name="stock_request_id" value="{{ $stockRequest->id }}">
                    @endif
                    
                    <!-- Top Fields Row: Invoice Number, Stock Transfer Date -->
                    <div class="bg-white rounded-xl border border-slate-200/90 shadow-2xs p-5">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
                            
                            <!-- To Store -->
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5"><span class="text-rose-500">*</span> To Store</label>
                                <select name="store_id" required class="w-full h-10 px-3.5 text-xs rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:border-blue-500 transition-colors">
                                    <option value="">Select Store...</option>
                                    @foreach($stores as $store)
                                        <option value="{{ $store->id }}" {{ old('store_id', $stockRequest?->store_id) == $store->id ? 'selected' : '' }}>
                                            {{ $store->name }}{{ $store->code ? " ({$store->code})" : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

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
                        
                        <!-- Bulk Product Search Dropdown -->
                        <div class="relative">
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Add Bulk Product to Transfer</label>
                            <div class="flex items-center gap-2">
                                <div class="relative flex-1">
                                    <input
                                        type="text"
                                        id="bulkSearchInput"
                                        placeholder="Search bulk product by name or SKU..."
                                        autocomplete="off"
                                        onfocus="openBulkDropdown()"
                                        oninput="filterBulkDropdown(this.value)"
                                        class="w-full h-10 px-3.5 pr-9 text-xs rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:border-blue-500 transition-colors"
                                    >
                                    <svg class="w-4 h-4 text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>

                                    <div id="bulkDropdownList" class="hidden absolute left-0 right-0 mt-1.5 bg-white border border-slate-200 rounded-xl shadow-lg max-h-64 overflow-y-auto z-30 divide-y divide-slate-100">
                                        @foreach($bulkProducts as $bp)
                                            <button
                                                type="button"
                                                onclick="selectBulkProduct('{{ $bp->id }}')"
                                                data-search="{{ strtolower($bp->name . ' ' . $bp->sku) }}"
                                                class="bulk-option w-full px-3.5 py-2.5 flex items-center justify-between text-left hover:bg-blue-50/70 transition-colors cursor-pointer"
                                            >
                                                <div>
                                                    <div class="text-xs font-semibold text-slate-800">{{ $bp->name }}</div>
                                                    <div class="text-[11px] text-slate-400 font-mono">SKU: {{ $bp->sku }}</div>
                                                </div>
                                                <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-bold">
                                                    {{ number_format((float) $bp->remaining_ml, 0) }} {{ $bp->unit?->short_name ?? 'ml' }}
                                                </span>
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        <select id="productQuickSelect" class="hidden">
                            <option value="">Select bulk product to add...</option>
                            @foreach($bulkProducts as $bp)
                                <option value="{{ $bp->id }}" data-name="{{ $bp->name }}" data-sku="{{ $bp->sku }}" data-price="0" data-stock="{{ (float) $bp->remaining_ml }}" data-unit="{{ $bp->unit?->short_name ?? 'ml' }}">{{ $bp->name }}</option>
                            @endforeach
                        </select>
                        <script>
                            function openBulkDropdown() {
                                document.getElementById('bulkDropdownList').classList.remove('hidden');
                            }
                            function filterBulkDropdown(q) {
                                openBulkDropdown();
                                const term = q.toLowerCase().trim();
                                document.querySelectorAll('#bulkDropdownList .bulk-option').forEach(el => {
                                    el.classList.toggle('hidden', term && !el.dataset.search.includes(term));
                                });
                            }
                            function selectBulkProduct(id) {
                                const sel = document.getElementById('productQuickSelect');
                                sel.value = id;
                                const opt = sel.options[sel.selectedIndex];
                                document.getElementById('bulkSearchInput').value = '';
                                filterBulkDropdown('');
                                document.getElementById('bulkDropdownList').classList.add('hidden');

                                document.getElementById('qtyModalTitle').textContent = opt.dataset.name;
                                document.getElementById('qtyModalSku').textContent = 'SKU: ' + opt.dataset.sku;
                                const unit = opt.dataset.unit || 'ml';
                                document.getElementById('qtyModalAvailable').textContent = Number(opt.dataset.stock).toLocaleString() + ' ' + unit;
                                document.getElementById('qtyModalLabel').textContent = 'Quantity to Transfer (' + unit + ')';
                                const qtyInput = document.getElementById('qtyModalInput');
                                qtyInput.value = 1;
                                qtyInput.max = opt.dataset.stock;
                                document.getElementById('qtyModalError').classList.add('hidden');
                                document.getElementById('transferQtyModal').classList.remove('hidden');
                                setTimeout(() => qtyInput.focus(), 50);
                            }
                            function closeQtyModal() {
                                document.getElementById('transferQtyModal').classList.add('hidden');
                            }
                            function confirmQtyModal() {
                                const sel = document.getElementById('productQuickSelect');
                                const opt = sel.options[sel.selectedIndex];
                                const max = parseFloat(opt.dataset.stock) || 0;
                                const qty = parseFloat(document.getElementById('qtyModalInput').value) || 0;
                                const err = document.getElementById('qtyModalError');

                                    if (qty <= 0 || qty > max) {
                                    const unit = opt.dataset.unit || 'ml';
                                    err.textContent = qty <= 0 ? 'Enter a quantity greater than 0.' : `Cannot transfer more than ${max} ${unit} available.`;
                                    err.classList.remove('hidden');
                                    return;
                                }

                                closeQtyModal();
                                try {
                                    addProductItem();
                                } catch (e) {}
                                const qtyInputs = document.querySelectorAll('#transferItemsBody .item-qty');
                                if (qtyInputs.length > 0) {
                                    qtyInputs[qtyInputs.length - 1].value = qty;
                                }
                            }
                            document.addEventListener('click', function (e) {
                                const input = document.getElementById('bulkSearchInput');
                                const list = document.getElementById('bulkDropdownList');
                                if (input && list && !input.contains(e.target) && !list.contains(e.target)) {
                                    list.classList.add('hidden');
                                }
                            });
    </script>

                        <!-- Quantity Modal -->
                        <div id="transferQtyModal" class="fixed inset-0 z-50 hidden bg-slate-900/40 backdrop-blur-xs flex items-center justify-center p-4">
                            <div class="bg-white rounded-xl shadow-xl max-w-sm w-full border border-slate-200 overflow-hidden">
                                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                                    <div>
                                        <h3 id="qtyModalTitle" class="text-sm font-bold text-slate-900">Bulk Product</h3>
                                        <p id="qtyModalSku" class="text-[11px] text-slate-400 font-mono"></p>
                                    </div>
                                    <button type="button" onclick="closeQtyModal()" class="text-slate-400 hover:text-slate-600 text-base cursor-pointer">✕</button>
                                </div>
                                <div class="p-5 space-y-4">
                                    <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-100 flex items-center justify-between text-xs">
                                        <span class="font-semibold text-emerald-800">Available Quantity</span>
                                        <span id="qtyModalAvailable" class="font-extrabold text-emerald-700">0 ml</span>
                                    </div>
                                    <div>
                                        <label id="qtyModalLabel" class="block text-xs font-semibold text-slate-700 mb-1.5">Quantity to Transfer</label>
                                        <input type="number" id="qtyModalInput" min="1" step="1" value="1" class="w-full h-10 px-3.5 text-xs rounded-lg border border-slate-300 focus:outline-none focus:border-blue-500">
                                        <p id="qtyModalError" class="hidden text-[11px] text-rose-600 font-semibold mt-1.5"></p>
                                    </div>
                                </div>
                                <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-100 flex justify-end gap-2">
                                    <button type="button" onclick="closeQtyModal()" class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100 cursor-pointer">Cancel</button>
                                    <button type="button" onclick="confirmQtyModal()" class="px-4 py-2 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold cursor-pointer">Add to Transfer</button>
                                </div>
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
                                            <th class="py-3 px-4 w-16 text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="transferItemsBody" class="divide-y divide-slate-100 text-slate-700">
                                        <tr id="emptyTransferRow">
                                            <td colspan="4" class="py-14 text-center">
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
                                </table>
                            </div>
                        </div>

                    </div>

                    <!-- Bottom Grid: Left (Terms & Notes) vs Right (Order Status, Tax, Discount, Shipping & Total) -->
                    <input type="hidden" name="status" value="pending">
                    <div class="flex justify-end">
                        <button
                            type="submit"
                            class="px-6 h-10 rounded-lg bg-[#0ea5e9] hover:bg-[#0284c7] text-white text-xs font-bold uppercase tracking-wider transition-all shadow-xs hover:shadow inline-flex items-center justify-center gap-1.5 cursor-pointer"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                            <span>Transfer</span>
                        </button>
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
                        class="w-24 px-2 py-1 text-center text-xs rounded border border-slate-300 focus:outline-none focus:border-blue-500 item-qty"
                    >
                    <input type="hidden" name="items[${itemIndex}][unit_price]" value="0">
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
        @if(!empty($stockRequest) && $stockRequest->items->isNotEmpty())
        document.addEventListener('DOMContentLoaded', function () {
            const requestedItems = @json($stockRequest->items->map(fn ($i) => ['id' => $i->bulk_product_id, 'qty' => (float) $i->quantity]));
            const select = document.getElementById('productQuickSelect');
            requestedItems.forEach(function (item) {
                select.value = String(item.id);
                if (select.value) {
                    addProductItem();
                    const qtyInputs = document.querySelectorAll('#transferItemsBody .item-qty');
                    const lastQty = qtyInputs[qtyInputs.length - 1];
                    if (lastQty) {
                        lastQty.value = item.qty;
                        lastQty.dispatchEvent(new Event('input'));
                    }
                }
            });
            select.value = '';
        });
        @endif
    </script>
</body>
</html>
