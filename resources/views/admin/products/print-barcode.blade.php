<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Print Barcode | Product Manager | ERP System</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Libre+Barcode+128&family=Libre+Barcode+39&display=swap" rel="stylesheet">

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

        .barcode-font {
            font-family: 'Libre Barcode 128', monospace;
        }

        /* Printable area styles */
        @media print {
            body * { visibility: hidden; }
            #barcodePrintSheet, #barcodePrintSheet * { visibility: visible; }
            #barcodePrintSheet {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                margin: 0;
                padding: 10mm;
                box-shadow: none;
                border: none;
            }
        }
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

                <!-- Header Actions Row (Back, Title) -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider transition-all shadow-xs hover:shadow cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            <span>BACK</span>
                        </a>
                        <div>
                            <h1 class="text-2xl font-bold text-slate-900 leading-tight">Print Barcode</h1>
                            <p class="text-xs text-slate-500 mt-0.5">Generate and batch print product barcode labels and stickers.</p>
                        </div>
                    </div>
                </div>

                <!-- Main Content Card (Matching Existing ERP Code & Table Standards) -->
                <div class="bg-white rounded-lg shadow-xs border border-slate-200 p-6 sm:p-8 space-y-6">
                    
                    <!-- Search Product Name / Item Code / Scan Barcode -->
                    <div>
                        <div class="relative w-full">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                            <input 
                                type="text" 
                                id="productSearchInput"
                                placeholder="Search Product Name / Item Code / Scan bar code and press Enter" 
                                class="w-full text-xs pl-10 pr-4 py-3 rounded-md border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white transition-all shadow-2xs"
                                onkeypress="handleProductSearch(event)"
                                oninput="handleLiveSearch(this.value)"
                                autocomplete="off"
                            >
                            <!-- Live search dropdown suggestions -->
                            <div id="searchSuggestions" class="absolute left-0 right-0 top-full mt-1 bg-white border border-slate-200 rounded-lg shadow-lg z-30 max-h-60 overflow-y-auto hidden">
                            </div>
                        </div>
                    </div>

                    <!-- Products Table with Blue Header (#3b66c4) -->
                    <div class="rounded-lg border border-slate-200 overflow-hidden shadow-2xs">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="bg-[#3b66c4] text-white uppercase text-[11px] font-semibold tracking-wider select-none">
                                    <th class="py-3 px-4 w-16">#</th>
                                    <th class="py-3 px-4 min-w-[240px]">Name</th>
                                    <th class="py-3 px-4 w-44">Quantity</th>
                                    <th class="py-3 px-4 text-center w-28">Action</th>
                                </tr>
                            </thead>
                            <tbody id="barcodeProductsTableBody" class="divide-y divide-slate-100 text-slate-700 bg-white">
                                @forelse(\App\Models\Product::latest()->take(1)->get() as $p)
                                <tr class="hover:bg-slate-50/80 transition-colors product-row" data-code="{{ $p->item_code }}" data-name="{{ $p->name }}" data-price="Rs {{ number_format($p->sales_price, 2) }}">
                                    <td class="py-4 px-4 text-slate-400 font-medium row-index">1</td>
                                    <td class="py-4 px-4">
                                        <div class="font-bold text-slate-900 product-name-display">{{ $p->name }}</div>
                                        <div class="text-[11px] text-slate-400">SKU: {{ $p->item_code }} &bull; Price: Rs {{ number_format($p->sales_price, 2) }}</div>
                                    </td>
                                    <td class="py-4 px-4">
                                        <input 
                                            type="number" 
                                            min="1" 
                                            max="100" 
                                            value="10" 
                                            class="qty-input w-24 px-3 py-1.5 text-xs text-slate-800 rounded border border-slate-300 focus:outline-none focus:border-blue-500 bg-white shadow-2xs"
                                            onchange="updateBarcodeGrid()"
                                        >
                                    </td>
                                    <td class="py-4 px-4 text-center">
                                        <button 
                                            type="button" 
                                            onclick="removeProductRow(this)" 
                                            class="inline-flex items-center justify-center w-8 h-8 rounded bg-sky-500 hover:bg-sky-600 text-white transition-colors shadow-2xs cursor-pointer" 
                                            title="Delete Row"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr id="emptyTableRow">
                                    <td colspan="4" class="py-8 text-center text-slate-400 text-xs">
                                        Scan barcode or search for products above to generate barcode labels.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Configuration Options (Select Name, Select Price, Paper Size) -->
                    <div class="space-y-4 pt-2">
                        <!-- Checkboxes: Select Name & Select Price -->
                        <div class="flex items-center gap-6">
                            <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                                <input 
                                    type="checkbox" 
                                    id="toggleShowName" 
                                    class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                                    onchange="updateBarcodeGrid()"
                                >
                                <span class="text-xs font-medium text-slate-700">Select Name</span>
                            </label>

                            <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                                <input 
                                    type="checkbox" 
                                    id="toggleShowPrice" 
                                    class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                                    onchange="updateBarcodeGrid()"
                                >
                                <span class="text-xs font-medium text-slate-700">Select Price</span>
                            </label>
                        </div>

                        <!-- Paper Size Selector -->
                        <div class="max-w-md">
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Paper Size</label>
                            <div class="relative">
                                <select 
                                    id="paperSizeSelect" 
                                    class="w-full text-xs px-3.5 py-2.5 rounded border border-blue-400 focus:outline-none focus:border-blue-600 text-slate-800 bg-white appearance-none pr-8 cursor-pointer shadow-2xs"
                                    onchange="updateBarcodeGrid()"
                                >
                                    <option value="40" selected>40 per sheet (a4) (1.799 * 1.003)</option>
                                    <option value="30">30 per sheet (a4) (2.625 * 1)</option>
                                    <option value="24">24 per sheet (a4) (2.48 * 1.334)</option>
                                    <option value="20">20 per sheet (a4) (4 * 1)</option>
                                    <option value="12">12 per sheet (a4) (2.5 * 2.83)</option>
                                    <option value="single">Single Label (Continuous thermal roll 50mm * 25mm)</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-blue-500">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Buttons: Reset & Print Barcode -->
                        <div class="flex items-center gap-2.5 pt-2">
                            <button 
                                type="button" 
                                onclick="resetBarcodeForm()" 
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold transition-all shadow-xs hover:shadow cursor-pointer"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                                </svg>
                                <span>Reset</span>
                            </button>

                            <button 
                                type="button" 
                                onclick="window.print()" 
                                class="inline-flex items-center gap-1.5 px-5 py-2 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-semibold transition-all shadow-xs hover:shadow cursor-pointer"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                                </svg>
                                <span>Print Barcode</span>
                            </button>
                        </div>
                    </div>

                    <!-- Printable Barcode Preview Area (Clean white card with subtle borders) -->
                    <div class="pt-6 border-t border-slate-200">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">Preview Sheet</span>
                            <span id="barcodeCountSummary" class="text-xs text-slate-500 font-medium">10 Labels Generated</span>
                        </div>

                        <div id="barcodePrintSheet" class="bg-white border border-slate-200 rounded-lg p-8 shadow-2xs">
                            <div id="barcodeGridContainer" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                                <!-- Populated dynamically by JavaScript -->
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </main>
    </div>

    <!-- Script to render barcodes and handle dynamic rows -->
    <script>
        function updateBarcodeGrid() {
            const container = document.getElementById('barcodeGridContainer');
            const showName = document.getElementById('toggleShowName') ? document.getElementById('toggleShowName').checked : false;
            const showPrice = document.getElementById('toggleShowPrice') ? document.getElementById('toggleShowPrice').checked : false;
            const rows = document.querySelectorAll('#barcodeProductsTableBody .product-row');
            const summary = document.getElementById('barcodeCountSummary');

            if (!container) return;
            container.innerHTML = '';
            let totalLabels = 0;

            rows.forEach(row => {
                const code = row.getAttribute('data-code') || '';
                const name = row.getAttribute('data-name') || '';
                const price = row.getAttribute('data-price') || '';
                const qtyInput = row.querySelector('.qty-input');
                const qty = parseInt(qtyInput ? qtyInput.value : 10) || 1;

                totalLabels += qty;

                for (let i = 0; i < qty; i++) {
                    const card = document.createElement('div');
                    card.className = 'border border-dashed border-slate-300 p-3 rounded flex flex-col items-center justify-center text-center bg-white min-h-[90px] shadow-2xs hover:border-blue-400 transition-colors';
                    card.innerHTML = `
                        ${showName ? `<div class="text-[11px] font-bold text-slate-900 mb-0.5 truncate max-w-[150px]">${name}</div>` : ''}
                        <div class="barcode-font text-3xl leading-none tracking-widest text-slate-900 select-none my-1" style="font-family: 'Libre Barcode 128', monospace;">${code}</div>
                        <div class="text-[10px] font-mono font-medium text-slate-800 tracking-wider">${code}</div>
                        ${showPrice ? `<div class="text-[10px] font-semibold text-slate-700 mt-0.5">${price}</div>` : ''}
                    `;
                    container.appendChild(card);
                }
            });

            if (summary) {
                summary.textContent = `${totalLabels} Labels Generated`;
            }
        }

        function removeProductRow(btn) {
            const row = btn.closest('.product-row');
            const tbody = document.getElementById('barcodeProductsTableBody');
            if (row) {
                row.remove();
            }
            
            // Re-index remaining rows
            const rows = tbody.querySelectorAll('.product-row');
            rows.forEach((r, idx) => {
                const indexCell = r.querySelector('.row-index');
                if (indexCell) indexCell.textContent = idx + 1;
            });

            if (rows.length === 0) {
                tbody.innerHTML = `
                    <tr id="emptyTableRow">
                        <td colspan="4" class="py-8 text-center text-xs text-slate-400">
                            No products added yet. Use the search input above to add items.
                        </td>
                    </tr>
                `;
            }

            updateBarcodeGrid();
        }

        function resetBarcodeForm() {
            const tbody = document.getElementById('barcodeProductsTableBody');
            tbody.innerHTML = `
                <tr id="emptyTableRow">
                    <td colspan="4" class="py-8 text-center text-xs text-slate-400">
                        No products added yet. Use the search input above to add items.
                    </td>
                </tr>
            `;

            const toggleName = document.getElementById('toggleShowName');
            if (toggleName) toggleName.checked = false;
            const togglePrice = document.getElementById('toggleShowPrice');
            if (togglePrice) togglePrice.checked = false;
            const paperSelect = document.getElementById('paperSizeSelect');
            if (paperSelect) paperSelect.value = '40';
            const searchInput = document.getElementById('productSearchInput');
            if (searchInput) searchInput.value = '';

            updateBarcodeGrid();
        }

        let searchDebounceTimer;
        function handleLiveSearch(query) {
            clearTimeout(searchDebounceTimer);
            const dropdown = document.getElementById('searchSuggestions');
            if (!query || query.trim().length < 1) {
                dropdown.innerHTML = '';
                dropdown.classList.add('hidden');
                return;
            }

            searchDebounceTimer = setTimeout(async () => {
                try {
                    const res = await fetch(`/admin/products/api/products?search=${encodeURIComponent(query.trim())}`);
                    const data = await res.json();
                    const items = data.data || [];

                    if (items.length === 0) {
                        dropdown.innerHTML = '<div class="p-3 text-xs text-slate-400">No matching products found.</div>';
                        dropdown.classList.remove('hidden');
                        return;
                    }

                    dropdown.innerHTML = items.map(p => {
                        const priceFormatted = 'Rs ' + parseFloat(p.sales_price || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                        const safeProductJson = JSON.stringify(p).replace(/"/g, '&quot;');
                        return `
                            <div onclick="selectSearchProduct(${safeProductJson})" class="p-2.5 px-3.5 hover:bg-blue-50 cursor-pointer border-b border-slate-100 last:border-0 flex items-center justify-between text-xs transition-colors">
                                <div>
                                    <div class="font-bold text-slate-800">${p.name}</div>
                                    <div class="text-[11px] text-slate-400">SKU: ${p.item_code}</div>
                                </div>
                                <div class="font-bold text-blue-600">${priceFormatted}</div>
                            </div>
                        `;
                    }).join('');
                    dropdown.classList.remove('hidden');
                } catch (e) {
                    console.error('Error fetching live products', e);
                }
            }, 200);
        }

        function selectSearchProduct(product) {
            const dropdown = document.getElementById('searchSuggestions');
            if (dropdown) {
                dropdown.classList.add('hidden');
                dropdown.innerHTML = '';
            }
            const searchInput = document.getElementById('productSearchInput');
            if (searchInput) searchInput.value = '';

            const formattedPrice = 'Rs ' + parseFloat(product.sales_price || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            addProductToTable(product.name, product.item_code, formattedPrice);
        }

        function addProductToTable(name, code, price) {
            const tbody = document.getElementById('barcodeProductsTableBody');
            const emptyRow = document.getElementById('emptyTableRow');
            if (emptyRow) emptyRow.remove();

            const rows = tbody.querySelectorAll('.product-row');
            const newIndex = rows.length + 1;

            const tr = document.createElement('tr');
            tr.className = 'hover:bg-slate-50/80 transition-colors product-row';
            tr.setAttribute('data-code', code);
            tr.setAttribute('data-name', name);
            tr.setAttribute('data-price', price);

            tr.innerHTML = `
                <td class="py-4 px-4 text-slate-400 font-medium row-index">${newIndex}</td>
                <td class="py-4 px-4">
                    <div class="font-bold text-slate-900 product-name-display">${name}</div>
                    <div class="text-[11px] text-slate-400">SKU: ${code} &bull; Price: ${price}</div>
                </td>
                <td class="py-4 px-4">
                    <input 
                        type="number" 
                        min="1" 
                        max="100" 
                        value="10" 
                        class="qty-input w-24 px-3 py-1.5 text-xs text-slate-800 rounded border border-slate-300 focus:outline-none focus:border-blue-500 bg-white shadow-2xs"
                        onchange="updateBarcodeGrid()"
                        oninput="updateBarcodeGrid()"
                    >
                </td>
                <td class="py-4 px-4 text-center">
                    <button 
                        type="button" 
                        onclick="removeProductRow(this)" 
                        class="inline-flex items-center justify-center w-8 h-8 rounded bg-sky-500 hover:bg-sky-600 text-white transition-colors shadow-2xs cursor-pointer" 
                        title="Delete Row"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </td>
            `;

            tbody.appendChild(tr);
            updateBarcodeGrid();
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
            const dropdown = document.getElementById('searchSuggestions');
            const searchInput = document.getElementById('productSearchInput');
            if (dropdown && !dropdown.contains(e.target) && e.target !== searchInput) {
                dropdown.classList.add('hidden');
            }
        });

        // Search barcode / Add to list on Enter
        async function handleProductSearch(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const input = document.getElementById('productSearchInput');
                const term = input.value.trim();
                if (!term) return;

                let code = term;
                let name = term;
                let price = 'Rs 0.00';

                try {
                    const res = await fetch(`/admin/products/api/products?search=${encodeURIComponent(term)}`);
                    const data = await res.json();
                    if (data.data && data.data.length > 0) {
                        const product = data.data[0];
                        name = product.name;
                        code = product.item_code;
                        price = 'Rs ' + parseFloat(product.sales_price || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                    }
                } catch (err) {
                    console.log('Product API search fallback', err);
                }

                addProductToTable(name, code, price);
                input.value = '';
                const dropdown = document.getElementById('searchSuggestions');
                if (dropdown) dropdown.classList.add('hidden');
            }
        }

        // Expose functions globally for inline onclick handlers
        window.updateBarcodeGrid = updateBarcodeGrid;
        window.removeProductRow = removeProductRow;
        window.resetBarcodeForm = resetBarcodeForm;
        window.handleLiveSearch = handleLiveSearch;
        window.selectSearchProduct = selectSearchProduct;
        window.addProductToTable = addProductToTable;
        window.handleProductSearch = handleProductSearch;

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', () => {
            updateBarcodeGrid();
        });
    </script>
</body>
</html>
