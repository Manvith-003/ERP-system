<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sales Records | POS System</title>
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
        .sidebar-item:hover { color: #ffffff; background-color: rgba(255, 255, 255, 0.08); }
        .sidebar-item.active { color: #ffffff; background-color: #2563eb; }
        .sidebar-subitem { color: #94a3b8; background-color: transparent; transition: all 0.15s ease-in-out; }
        .sidebar-subitem:hover { color: #ffffff !important; background-color: rgba(255, 255, 255, 0.07) !important; }
        .sidebar-subitem.active { background-color: #2563eb !important; color: #ffffff !important; font-weight: 600; }
    </style>
</head>
<body class="min-h-screen lg:h-full bg-[#071322] text-slate-900 antialiased flex overflow-x-hidden overflow-y-auto lg:overflow-hidden">
    @include('admin.sidebar')
    <div class="flex-1 flex flex-col min-w-0 min-h-screen lg:h-full lg:overflow-hidden">
        <main class="flex-1 overflow-y-auto bg-slate-100 p-4 sm:p-6 lg:p-7">
            <div class="max-w-[1600px] mx-auto space-y-5">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider transition-all shadow-xs">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                BACK
            </a>
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Sales Records</h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    {{ $isAdmin ? 'All sales transactions across all staff members.' : 'All sales transactions recorded by you.' }}
                </p>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.sales.index') }}" class="flex items-center gap-2">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Invoice #, Customer, or Mobile..."
                class="h-9 px-3 text-xs rounded-lg border border-slate-300 bg-white text-slate-800 focus:outline-none focus:border-blue-500 w-56"
            >
            <button type="submit" class="h-9 px-3.5 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-semibold transition-colors cursor-pointer">
                Search
            </button>
            @if(request('search'))
                <a href="{{ route('admin.sales.index') }}" class="h-9 px-3 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-600 text-xs font-semibold flex items-center">
                    Clear
                </a>
            @endif
        </form>
    </div>

    <!-- Sales Table -->
    <div class="bg-white rounded-xl border border-slate-200/90 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#2563eb] text-white text-[11px] font-bold uppercase tracking-wider">
                        <th class="py-3 px-4">SL</th>
                        <th class="py-3 px-4">Invoice #</th>
                        <th class="py-3 px-4">Date & Time</th>
                        <th class="py-3 px-4">Customer</th>
                        <th class="py-3 px-4">Sales Person</th>
                        @if($isAdmin)
                            <th class="py-3 px-4">Staff</th>
                        @endif
                        <th class="py-3 px-4">Items</th>
                        <th class="py-3 px-4">Payment</th>
                        <th class="py-3 px-4 text-right">Grand Total</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs text-slate-700">
                    @forelse($sales as $index => $sale)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3 px-4 text-slate-500">{{ $sales->firstItem() + $index }}</td>
                            <td class="py-3 px-4 font-bold text-slate-900">{{ $sale->invoice_number }}</td>
                            <td class="py-3 px-4 text-slate-500 whitespace-nowrap">{{ $sale->sale_date ? $sale->sale_date->format('d M Y, h:i A') : $sale->created_at->format('d M Y, h:i A') }}</td>
                            <td class="py-3 px-4 font-medium text-slate-800">
                                <div>{{ $sale->customer_name ?? 'Walk In Customer' }}</div>
                                @php $isOnlineCust = ($sale->customer_type === 'online') || strtolower($sale->customer_name ?? '') === 'online customer'; @endphp
                                <span class="inline-block mt-0.5 px-1.5 py-0.5 rounded text-[10px] font-semibold {{ $isOnlineCust ? 'bg-blue-50 text-blue-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $isOnlineCust ? 'Online' : 'Walk In' }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-slate-600">
                                @if($sale->salesPerson)
                                    <span class="font-medium text-slate-800">{{ $sale->salesPerson->name }}</span>
                                    <span class="block text-[10px] text-slate-400">{{ $sale->salesPerson->sales_person_code }}</span>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            @if($isAdmin)
                                <td class="py-3 px-4 text-slate-600">
                                    {{ $sale->creator ? $sale->creator->name : '-' }}
                                </td>
                            @endif
                            <td class="py-3 px-4">{{ $sale->items->sum('quantity') }} ({{ $sale->items->count() }})</td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-slate-100 text-slate-700">
                                    {{ $sale->payment_method ?? 'cash' }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right font-bold text-slate-900">Rs {{ number_format((float)$sale->grand_total, 2) }}</td>
                            <td class="py-3 px-4 text-center">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    {{ $sale->payment_status ?? 'paid' }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <button type="button" onclick='openSaleDetailModal(@json($sale))' class="px-2.5 py-1 rounded-md border border-blue-200 bg-blue-50 hover:bg-blue-100 text-blue-700 text-[11px] font-semibold transition-colors cursor-pointer">
                                    Details
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isAdmin ? 11 : 10 }}" class="py-10 text-center text-slate-400 text-xs">
                                No sales records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($sales->hasPages())
            <div class="px-4 py-3 border-t border-slate-100">
                {{ $sales->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Sale Details Modal -->
<div id="saleDetailModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
    <div class="bg-white rounded-xl shadow-xl border border-slate-200 w-full max-w-2xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between bg-slate-50">
            <div>
                <h3 class="text-sm font-bold text-slate-900" id="modalInvoiceTitle">Invoice Details</h3>
                <p class="text-[11px] text-slate-500" id="modalInvoiceMeta"></p>
            </div>
            <button type="button" onclick="closeSaleDetailModal()" class="text-slate-400 hover:text-slate-600 text-lg font-bold cursor-pointer">&times;</button>
        </div>
        <div class="p-5 space-y-4 max-h-[75vh] overflow-y-auto text-xs">
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 bg-slate-50 p-3 rounded-lg border border-slate-100">
                <div>
                    <span class="text-[10px] text-slate-400 uppercase font-bold">Customer</span>
                    <p class="font-semibold text-slate-800" id="modalCustomer">-</p>
                </div>
                <div>
                    <span class="text-[10px] text-slate-400 uppercase font-bold">Sales Person</span>
                    <p class="font-semibold text-slate-800" id="modalSalesPerson">-</p>
                </div>
                <div>
                    <span class="text-[10px] text-slate-400 uppercase font-bold">Payment Method</span>
                    <p class="font-semibold text-slate-800 uppercase" id="modalPaymentMethod">-</p>
                </div>
            </div>

            <div>
                <h4 class="text-[11px] font-bold uppercase text-slate-500 mb-2">Items</h4>
                <table class="w-full text-left border border-slate-200 rounded-lg overflow-hidden">
                    <thead class="bg-slate-100 text-[10px] uppercase text-slate-600">
                        <tr>
                            <th class="py-2 px-3">Product</th>
                            <th class="py-2 px-3 text-center">Qty</th>
                            <th class="py-2 px-3 text-right">Price</th>
                            <th class="py-2 px-3 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody id="modalItemsBody" class="divide-y divide-slate-100"></tbody>
                </table>
            </div>

            <div class="flex flex-col items-end space-y-1 pt-2 border-t border-slate-100 text-xs">
                <div class="flex justify-between w-56"><span class="text-slate-500">Subtotal:</span><span class="font-semibold" id="modalSubtotal">Rs 0.00</span></div>
                <div class="flex justify-between w-56"><span class="text-slate-500">Tax:</span><span class="font-semibold" id="modalTax">Rs 0.00</span></div>
                <div class="flex justify-between w-56"><span class="text-slate-500">Discount:</span><span class="font-semibold" id="modalDiscount">Rs 0.00</span></div>
                <div class="flex justify-between w-56"><span class="text-slate-500">Shipping:</span><span class="font-semibold" id="modalShipping">Rs 0.00</span></div>
                <div class="flex justify-between w-56 pt-1 border-t border-slate-200 text-sm font-bold text-slate-900"><span>Grand Total:</span><span id="modalGrandTotal">Rs 0.00</span></div>
            </div>
        </div>
        <div class="px-5 py-3 border-t border-slate-100 bg-slate-50 flex items-center justify-end gap-2">
            <button type="button" onclick="printSaleInvoice()" class="px-4 py-2 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-semibold transition-colors cursor-pointer">
                Print Invoice
            </button>
            <button type="button" onclick="closeSaleDetailModal()" class="px-4 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-colors cursor-pointer">
                Close
            </button>
        </div>
    </div>
</div>

<script>
let currentSaleForPrint = null;

function openSaleDetailModal(sale) {
    currentSaleForPrint = sale;
    document.getElementById('modalInvoiceTitle').textContent = 'Invoice: ' + (sale.invoice_number || '');
    document.getElementById('modalInvoiceMeta').textContent = sale.sale_date ? new Date(sale.sale_date).toLocaleString() : '';
    document.getElementById('modalCustomer').textContent = sale.customer_name || 'Walk In Customer';
    document.getElementById('modalSalesPerson').textContent = sale.sales_person ? (sale.sales_person.name + ' (' + (sale.sales_person.sales_person_code || '') + ')') : '-';
    let payText = (sale.payment_method || 'cash').toUpperCase();
    if (sale.payment_method === 'split' && Array.isArray(sale.payment_details) && sale.payment_details.length > 0) {
        const parts = sale.payment_details.map(d => `${(d.method || '').toUpperCase()}: Rs ${Number(d.amount || 0).toFixed(2)}`);
        payText = `SPLIT (${parts.join(', ')})`;
    }
    document.getElementById('modalPaymentMethod').textContent = payText;

    const tbody = document.getElementById('modalItemsBody');
    tbody.innerHTML = '';
    (sale.items || []).forEach(item => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td class="py-2 px-3 font-medium text-slate-800">${item.product_name || 'Item'}</td>
            <td class="py-2 px-3 text-center">${item.quantity || 0}</td>
            <td class="py-2 px-3 text-right">Rs ${Number(item.unit_price || 0).toFixed(2)}</td>
            <td class="py-2 px-3 text-right font-semibold">Rs ${Number(item.subtotal || 0).toFixed(2)}</td>
        `;
        tbody.appendChild(tr);
    });

    document.getElementById('modalSubtotal').textContent = 'Rs ' + Number(sale.subtotal || 0).toFixed(2);
    document.getElementById('modalTax').textContent = 'Rs ' + Number(sale.tax_amount || 0).toFixed(2);
    document.getElementById('modalDiscount').textContent = 'Rs ' + Number(sale.discount_amount || 0).toFixed(2);
    document.getElementById('modalShipping').textContent = 'Rs ' + Number(sale.shipping_cost || 0).toFixed(2);
    document.getElementById('modalGrandTotal').textContent = 'Rs ' + Number(sale.grand_total || 0).toFixed(2);

    const modal = document.getElementById('saleDetailModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeSaleDetailModal() {
    const modal = document.getElementById('saleDetailModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function printSaleInvoice() {
    if (!currentSaleForPrint || !currentSaleForPrint.id) return;
    window.open(`{{ url('/pos/receipt') }}/${currentSaleForPrint.id}?autoprint=1`, 'pos_receipt', 'width=420,height=650');
    return;
    const sale = currentSaleForPrint;
    const itemsHtml = (sale.items || []).map(item => `
        <tr>
            <td style="padding:4px 0;">${item.product_name || 'Item'}</td>
            <td style="text-align:center;padding:4px 0;">${item.quantity || 0}</td>
            <td style="text-align:right;padding:4px 0;">Rs ${Number(item.unit_price || 0).toFixed(2)}</td>
            <td style="text-align:right;padding:4px 0;">Rs ${Number(item.subtotal || 0).toFixed(2)}</td>
        </tr>
    `).join('');

    const win = window.open('', '_blank', 'width=420,height=650');
    win.document.title = 'Invoice ' + (sale.invoice_number || '');
    win.document.body.innerHTML = `
        <style>
            body { font-family: Arial, sans-serif; font-size: 12px; color: #111; padding: 16px; }
            h2 { margin: 0 0 4px; font-size: 16px; text-align: center; }
            .meta { font-size: 11px; color: #555; margin-bottom: 12px; border-bottom: 1px dashed #ccc; padding-bottom: 8px; }
            table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
            th { text-align: left; border-bottom: 1px solid #ccc; padding: 4px 0; font-size: 11px; }
            .totals { border-top: 1px dashed #ccc; padding-top: 8px; }
            .totals div { display: flex; justify-content: space-between; margin-bottom: 3px; }
            .grand { font-weight: bold; font-size: 14px; border-top: 1px solid #ccc; padding-top: 4px; margin-top: 4px; }
        </style>
        <h2>INVOICE</h2>
        <div class="meta">
            <div><strong>Invoice #:</strong> ${sale.invoice_number || ''}</div>
            <div><strong>Date:</strong> ${sale.sale_date ? new Date(sale.sale_date).toLocaleString() : ''}</div>
            <div><strong>Customer:</strong> ${sale.customer_name || 'Walk In Customer'}</div>
            <div><strong>Payment:</strong> ${(sale.payment_method || 'cash').toUpperCase()}</div>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th style="text-align:center;">Qty</th>
                    <th style="text-align:right;">Price</th>
                    <th style="text-align:right;">Total</th>
                </tr>
            </thead>
            <tbody>${itemsHtml}</tbody>
        </table>
        <div class="totals">
            <div><span>Subtotal:</span><span>Rs ${Number(sale.subtotal || 0).toFixed(2)}</span></div>
            <div><span>Tax:</span><span>Rs ${Number(sale.tax_amount || 0).toFixed(2)}</span></div>
            <div><span>Discount:</span><span>Rs ${Number(sale.discount_amount || 0).toFixed(2)}</span></div>
            <div><span>Shipping:</span><span>Rs ${Number(sale.shipping_cost || 0).toFixed(2)}</span></div>
            <div class="grand"><span>Grand Total:</span><span>Rs ${Number(sale.grand_total || 0).toFixed(2)}</span></div>
        </div>
    `;
    win.focus();
    setTimeout(() => win.print(), 200);
}
</script>
            </div>
        </main>
    </div>
</body>
</html>
