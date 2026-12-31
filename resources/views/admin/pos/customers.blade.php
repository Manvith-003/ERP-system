<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>POS Customers | POS System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
        .sidebar-item { color: #94a3b8; background-color: transparent; transition: all 0.15s ease-in-out; cursor: pointer; }
        .sidebar-item:hover { color: #ffffff !important; background-color: rgba(255, 255, 255, 0.08) !important; }
        .sidebar-item.active { background-color: #2563eb !important; color: #ffffff !important; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35); }
        .sidebar-item.active svg { color: #ffffff !important; }
        .sidebar-subitem { color: #94a3b8; background-color: transparent; transition: all 0.15s ease-in-out; }
        .sidebar-subitem:hover { color: #ffffff !important; background-color: rgba(255, 255, 255, 0.07) !important; }
        .sidebar-subitem:hover svg { color: #ffffff !important; }
        .sidebar-subitem.active { background-color: #2563eb !important; color: #ffffff !important; font-weight: 600; }
        .sidebar-subitem.active svg { color: #ffffff !important; }
    </style>
</head>
<body class="min-h-screen lg:h-full bg-slate-50 text-slate-800 antialiased flex overflow-x-hidden overflow-y-auto lg:overflow-hidden">
    @include('admin.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-14 border-b border-slate-200 bg-white flex items-center justify-between px-4 lg:px-6">
            <h2 class="text-sm font-bold text-slate-800">Customers</h2>
            <a href="{{ route('admin.pos') }}" class="px-3.5 py-1.5 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider">POS</a>
        </header>

        <main class="flex-1 p-4 sm:p-6 overflow-y-auto">
            <div class="max-w-6xl mx-auto space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase">← Back</a>
                        <div>
                            <h1 class="text-xl font-bold text-slate-900">POS Customers</h1>
                            <p class="text-xs text-slate-500">Customers created from Point of Sale.</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <div class="inline-flex rounded-lg border border-slate-200 bg-white p-0.5 shadow-2xs">
                            <a href="{{ route('admin.pos-customers.index', array_filter(['scope' => 'mine', 'search' => $search])) }}"
                                class="px-3 py-1.5 rounded-md text-xs font-semibold transition-colors {{ ($scope ?? 'mine') === 'mine' ? 'bg-[#2563eb] text-white' : 'text-slate-600 hover:text-slate-900' }}">
                                {{ auth('store')->check() ? 'My Store' : 'My Customers' }}
                            </a>
                            <a href="{{ route('admin.pos-customers.index', array_filter(['scope' => 'all', 'search' => $search])) }}"
                                class="px-3 py-1.5 rounded-md text-xs font-semibold transition-colors {{ ($scope ?? 'mine') === 'all' ? 'bg-[#2563eb] text-white' : 'text-slate-600 hover:text-slate-900' }}">
                                All Customers
                            </a>
                        </div>
                        <form action="{{ route('admin.pos-customers.index') }}" method="GET" class="flex items-center">
                            <input type="hidden" name="scope" value="{{ $scope ?? 'mine' }}">
                            <input type="text" name="search" value="{{ $search }}" placeholder="Search name or mobile..." class="text-xs px-3 py-2 border border-slate-200 rounded-l-md focus:outline-none focus:border-blue-500 w-56 bg-white">
                            <button type="submit" class="px-3.5 py-2 bg-[#2563eb] text-white text-xs font-semibold rounded-r-md hover:bg-blue-700 cursor-pointer">Search</button>
                            @if($search !== '')
                                <a href="{{ route('admin.pos-customers.index', ['scope' => $scope ?? 'mine']) }}" class="ml-1.5 px-2.5 py-2 rounded-md border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 text-xs font-semibold">Clear</a>
                            @endif
                        </form>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-slate-200 shadow-2xs overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="bg-[#2563eb] text-white uppercase text-[11px] font-semibold tracking-wider">
                                    <th class="py-3 px-4 w-16">SL</th>
                                    <th class="py-3 px-4">Name</th>
                                    <th class="py-3 px-4">Mobile</th>
                                    <th class="py-3 px-4">Store / Source</th>
                                    <th class="py-3 px-4 text-center">Purchases</th>
                                    <th class="py-3 px-4 text-right">Total Spent</th>
                                    <th class="py-3 px-4">Created</th>
                                    <th class="py-3 px-4 text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($customers as $index => $customer)
                                    @php
                                        $customerPayload = [
                                            'id' => $customer->id,
                                            'name' => $customer->name,
                                            'mobile' => $customer->mobile,
                                            'source' => $customer->store ? $customer->store->name : 'Admin',
                                            'created_at' => $customer->created_at?->format('d M Y, h:i A'),
                                            'purchases_count' => $customer->purchases_count ?? 0,
                                            'total_spent' => $customer->total_spent ?? 0,
                                            'purchases' => ($customer->purchases_list ?? collect())->map(function ($sale) {
                                                return [
                                                    'id' => $sale->id,
                                                    'invoice_number' => $sale->invoice_number,
                                                    'sale_date' => $sale->sale_date?->toIso8601String() ?? $sale->created_at?->toIso8601String(),
                                                    'payment_method' => $sale->payment_method,
                                                    'payment_details' => $sale->payment_details,
                                                    'payment_status' => $sale->payment_status,
                                                    'subtotal' => (float) $sale->subtotal,
                                                    'tax_amount' => (float) $sale->tax_amount,
                                                    'discount_amount' => (float) $sale->discount_amount,
                                                    'shipping_cost' => (float) $sale->shipping_cost,
                                                    'grand_total' => (float) $sale->grand_total,
                                                    'paid_amount' => (float) ($sale->paid_amount ?? $sale->grand_total),
                                                    'sales_person' => $sale->salesPerson ? ($sale->salesPerson->name . ($sale->salesPerson->sales_person_code ? ' (' . $sale->salesPerson->sales_person_code . ')' : '')) : null,
                                                    'creator' => $sale->creator?->name,
                                                    'items' => $sale->items->map(fn ($it) => [
                                                        'product_name' => $it->product_name,
                                                        'quantity' => (int) $it->quantity,
                                                        'unit_price' => (float) $it->unit_price,
                                                        'subtotal' => (float) $it->subtotal,
                                                    ])->values(),
                                                ];
                                            })->values(),
                                        ];
                                    @endphp
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="py-3 px-4 text-slate-500">{{ $customers->firstItem() + $index }}</td>
                                        <td class="py-3 px-4 font-semibold text-slate-900">{{ $customer->name }}</td>
                                        <td class="py-3 px-4 text-slate-600 font-mono">{{ $customer->mobile ?: '-' }}</td>
                                        <td class="py-3 px-4">
                                            @if($customer->store)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">{{ $customer->store->name }}</span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-700">Admin</span>
                                            @endif
                                        </td>
                                        <td class="py-3 px-4 text-center">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold {{ ($customer->purchases_count ?? 0) > 0 ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-slate-100 text-slate-500' }}">
                                                {{ $customer->purchases_count ?? 0 }} {{ ($customer->purchases_count ?? 0) === 1 ? 'Order' : 'Orders' }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-4 text-right font-bold text-slate-900">Rs {{ number_format((float) ($customer->total_spent ?? 0), 2) }}</td>
                                        <td class="py-3 px-4 text-slate-500">{{ $customer->created_at?->format('d M Y, h:i A') ?? '-' }}</td>
                                        <td class="py-3 px-4 text-center">
                                            <button type="button" onclick='openCustomerDetailModal(@json($customerPayload))' class="px-2.5 py-1 rounded-md border border-blue-200 bg-blue-50 hover:bg-blue-100 text-blue-700 text-[11px] font-semibold transition-colors cursor-pointer">
                                                Details
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="py-10 text-center text-slate-400">No customers found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($customers->hasPages())
                        <div class="px-4 py-3 border-t border-slate-100">
                            {{ $customers->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </main>
    </div>

    <!-- Customer Details & Purchases Modal -->
    <div id="customerDetailModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
        <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-4xl overflow-hidden flex flex-col max-h-[90vh]">
            <!-- Header -->
            <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between bg-slate-50 shrink-0">
                <div>
                    <div class="flex items-center gap-2">
                        <h3 class="text-sm font-bold text-slate-900">Customer Details</h3>
                        <span id="custModalOrdersBadge" class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-blue-50 text-blue-700 border border-blue-200">0 Orders</span>
                    </div>
                    <p class="text-[11px] text-slate-500 mt-0.5" id="custModalSubtitle">-</p>
                </div>
                <button type="button" onclick="closeCustomerDetailModal()" class="w-7 h-7 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-200/60 transition-colors cursor-pointer">✕</button>
            </div>

            <!-- Body -->
            <div class="p-5 overflow-y-auto flex-1 grid grid-cols-1 lg:grid-cols-12 gap-5 text-xs">
                <!-- Left: Customer Profile Summary -->
                <div class="lg:col-span-4 space-y-4">
                    <div class="bg-blue-50/40 rounded-xl border border-blue-200/80 p-4 space-y-3.5 sticky top-0">
                        <div class="flex items-center justify-between pb-2.5 border-b border-blue-100">
                            <h4 class="text-xs font-bold text-slate-900">Customer Info</h4>
                            <span id="custModalSourceBadge" class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px] font-bold uppercase">POS</span>
                        </div>

                        <div class="space-y-2.5 bg-white rounded-lg border border-slate-200 p-3.5">
                            <div>
                                <span class="text-[10px] text-slate-400 uppercase font-bold block">Name</span>
                                <p class="font-bold text-slate-900 mt-0.5" id="custModalName">-</p>
                            </div>
                            <div>
                                <span class="text-[10px] text-slate-400 uppercase font-bold block">Mobile</span>
                                <p class="font-mono font-semibold text-slate-700 mt-0.5" id="custModalMobile">-</p>
                            </div>
                            <div>
                                <span class="text-[10px] text-slate-400 uppercase font-bold block">Created</span>
                                <p class="text-slate-600 mt-0.5" id="custModalCreated">-</p>
                            </div>
                        </div>

                        <div class="bg-white rounded-lg border border-slate-200 p-3.5 space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-slate-600 font-medium">Total Purchases</span>
                                <span class="font-bold text-slate-900" id="custModalCount">0</span>
                            </div>
                            <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                                <span class="text-slate-700 font-semibold">Total Spent</span>
                                <span class="text-sm font-extrabold text-blue-700" id="custModalTotalSpent">Rs 0.00</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Purchase History -->
                <div class="lg:col-span-8 space-y-3">
                    <div class="flex items-center justify-between">
                        <h4 class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Purchase History</h4>
                        <span class="text-[11px] text-slate-400" id="custModalHistoryHint">All invoices for this customer</span>
                    </div>
                    <div id="custModalPurchasesList" class="space-y-3"></div>
                </div>
            </div>

            <!-- Footer -->
            <div class="px-5 py-3.5 border-t border-slate-200 bg-slate-50 flex items-center justify-end shrink-0">
                <button type="button" onclick="closeCustomerDetailModal()" class="px-4 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-colors cursor-pointer">
                    Close
                </button>
            </div>
        </div>
    </div>

    <script>
        function formatRs(amount) {
            return 'Rs ' + Number(amount || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        function escapeHtml(str) {
            const div = document.createElement('div');
            div.textContent = str ?? '';
            return div.innerHTML;
        }

        function openCustomerDetailModal(customer) {
            const purchases = Array.isArray(customer.purchases) ? customer.purchases : [];
            const count = Number(customer.purchases_count ?? purchases.length ?? 0);

            document.getElementById('custModalOrdersBadge').textContent = `${count} ${count === 1 ? 'Purchase' : 'Purchases'}`;
            document.getElementById('custModalSubtitle').textContent = `${customer.name || '-'}${customer.mobile ? ' • ' + customer.mobile : ''}`;
            document.getElementById('custModalSourceBadge').textContent = customer.source || 'Admin';
            document.getElementById('custModalName').textContent = customer.name || '-';
            document.getElementById('custModalMobile').textContent = customer.mobile || '-';
            document.getElementById('custModalCreated').textContent = customer.created_at || '-';
            document.getElementById('custModalCount').textContent = count;
            document.getElementById('custModalTotalSpent').textContent = formatRs(customer.total_spent || 0);

            const listEl = document.getElementById('custModalPurchasesList');
            listEl.innerHTML = '';

            if (purchases.length === 0) {
                listEl.innerHTML = `
                    <div class="bg-slate-50 border border-slate-200/80 rounded-xl p-8 text-center text-slate-400">
                        No purchases recorded for this customer yet.
                    </div>
                `;
            } else {
                purchases.forEach((sale, idx) => {
                    const saleDate = sale.sale_date ? new Date(sale.sale_date).toLocaleString() : '-';
                    const status = String(sale.payment_status || (sale.paid_amount >= sale.grand_total ? 'paid' : (sale.paid_amount > 0 ? 'partial' : 'unpaid'))).toUpperCase();
                    let statusCls = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                    if (status === 'PARTIAL') statusCls = 'bg-amber-50 text-amber-700 border-amber-200';
                    else if (status === 'UNPAID') statusCls = 'bg-rose-50 text-rose-700 border-rose-200';

                    let payLabel = (sale.payment_method || 'cash').toUpperCase();
                    if (sale.payment_method === 'split' && Array.isArray(sale.payment_details) && sale.payment_details.length > 0) {
                        payLabel = 'SPLIT (' + sale.payment_details.map(d => `${(d.method || '').toUpperCase()}: ${formatRs(d.amount)}`).join(', ') + ')';
                    }

                    const itemsHtml = (sale.items || []).map(it => `
                        <tr>
                            <td class="py-1.5 px-3 font-medium text-slate-800">${escapeHtml(it.product_name || 'Item')}</td>
                            <td class="py-1.5 px-3 text-center text-slate-600">${Number(it.quantity || 0)}</td>
                            <td class="py-1.5 px-3 text-right text-slate-600">${formatRs(it.unit_price)}</td>
                            <td class="py-1.5 px-3 text-right font-semibold text-slate-900">${formatRs(it.subtotal)}</td>
                        </tr>
                    `).join('') || '<tr><td colspan="4" class="py-3 text-center text-slate-400">No items</td></tr>';

                    const card = document.createElement('div');
                    card.className = 'bg-white rounded-xl border border-slate-200 overflow-hidden shadow-2xs';
                    card.innerHTML = `
                        <div class="px-4 py-2.5 bg-slate-50 border-b border-slate-200/80 flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <span class="px-1.5 py-0.5 rounded bg-slate-200/70 text-slate-700 text-[10px] font-bold">#${idx + 1}</span>
                                <span class="font-bold text-slate-900">${escapeHtml(sale.invoice_number || '')}</span>
                                <span class="text-[11px] text-slate-500">• ${escapeHtml(saleDate)}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-[10px] font-bold uppercase">${escapeHtml(payLabel)}</span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase border ${statusCls}">${status}</span>
                                <span class="font-extrabold text-slate-900">${formatRs(sale.grand_total)}</span>
                            </div>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead class="bg-slate-50/60 text-[10px] uppercase text-slate-500 border-b border-slate-100">
                                    <tr>
                                        <th class="py-1.5 px-3">Product</th>
                                        <th class="py-1.5 px-3 text-center">Qty</th>
                                        <th class="py-1.5 px-3 text-right">Price</th>
                                        <th class="py-1.5 px-3 text-right">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-xs">${itemsHtml}</tbody>
                            </table>
                        </div>
                        <div class="px-4 py-2 bg-slate-50/60 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-500">
                            <div class="flex flex-wrap items-center gap-3">
                                ${sale.sales_person ? `<span>Sales Person: <strong class="text-slate-700">${escapeHtml(sale.sales_person)}</strong></span>` : ''}
                                ${sale.creator ? `<span>Staff: <strong class="text-slate-700">${escapeHtml(sale.creator)}</strong></span>` : ''}
                                <span>Paid: <strong class="text-slate-800">${formatRs(sale.paid_amount)}</strong></span>
                            </div>
                            <button type="button" onclick="window.open('{{ url('/pos/receipt') }}/${sale.id}?autoprint=1', 'pos_receipt', 'width=420,height=650')" class="px-2.5 py-1 rounded-md bg-blue-50 hover:bg-blue-100 text-blue-700 font-semibold transition-colors cursor-pointer">
                                Print Receipt
                            </button>
                        </div>
                    `;
                    listEl.appendChild(card);
                });
            }

            const modal = document.getElementById('customerDetailModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeCustomerDetailModal() {
            const modal = document.getElementById('customerDetailModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
</body>
</html>
