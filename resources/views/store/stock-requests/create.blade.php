<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>New Stock Request | {{ $store->name }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
        .sidebar-item { color: #94a3b8; background-color: transparent; transition: all 0.15s ease-in-out; cursor: pointer; }
        .sidebar-item:hover { color: #ffffff; background-color: rgba(255, 255, 255, 0.06); }
        .sidebar-item.active { color: #ffffff; background: linear-gradient(90deg, #2563eb 0%, #1d4ed8 100%); box-shadow: 0 2px 6px rgba(37, 99, 235, 0.3); }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 min-h-full">
    <div class="min-h-screen flex">
        @include('admin.sidebar')

        <main class="flex-1 min-w-0 flex flex-col">
            <header class="h-14 bg-white border-b border-slate-200/80 px-6 flex items-center justify-between sticky top-0 z-20">
                <div class="text-xs font-bold text-slate-700">{{ $store->name }} — New Stock Request</div>
                <a href="{{ route('admin.pos') }}" class="inline-flex items-center gap-2 px-4 py-1.5 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold shadow-xs transition-colors">
                    POS
                </a>
            </header>

            <div class="p-6 max-w-4xl w-full mx-auto space-y-5">
                <div class="flex items-center gap-3">
                    <a href="{{ route('store.stock-requests') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold">
                        ← BACK
                    </a>
                    <div>
                        <h1 class="text-xl font-extrabold text-slate-900">New Stock Request</h1>
                        <p class="text-xs text-slate-500">Add one or multiple items to request from admin.</p>
                    </div>
                </div>

                @if($errors->any())
                    <div class="p-3.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-xs">
                        <ul class="list-disc pl-4 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('store.stock-requests.store') }}" class="bg-white rounded-xl border border-slate-200/80 shadow-xs p-6 space-y-5">
                    @csrf

                    <div class="flex items-center justify-between">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-700">Requested Items</h2>
                        <button type="button" onclick="addRequestRow()" class="px-3.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold cursor-pointer">
                            + Add Item
                        </button>
                    </div>

                    <div class="border border-slate-200 rounded-xl">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-600">
                                    <th class="py-2.5 px-3">Bulk Product</th>
                                    <th class="py-2.5 px-3 w-36">Quantity</th>
                                    <th class="py-2.5 px-3 w-20 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody id="request-items-container" class="divide-y divide-slate-100">
                                <tr class="request-item-row">
                                    <td class="py-2 px-3 relative">
                                        <input type="hidden" name="items[0][bulk_product_id]" class="product-id-input" required>
                                        <div class="relative product-picker">
                                            <input
                                                type="text"
                                                placeholder="Search & select bulk product..."
                                                autocomplete="off"
                                                onfocus="openProductDropdown(this)"
                                                oninput="filterProductDropdown(this)"
                                                class="product-search-input w-full text-xs px-3 py-1.5 pr-8 rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500"
                                            >
                                            <svg class="w-4 h-4 text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                            <div class="product-dropdown hidden absolute left-0 right-0 mt-1 max-h-56 overflow-y-auto bg-white border border-slate-200 rounded-xl shadow-lg z-30 divide-y divide-slate-100">
                                                @foreach($bulkProducts as $bp)
                                                    <button
                                                        type="button"
                                                        data-id="{{ $bp->id }}"
                                                        data-label="{{ $bp->name }} ({{ $bp->sku }})"
                                                        data-search="{{ strtolower($bp->name . ' ' . $bp->sku) }}"
                                                        onclick="selectProductOption(this)"
                                                        class="product-option w-full text-left px-3 py-2 hover:bg-blue-50 flex items-center justify-between gap-2 cursor-pointer transition-colors"
                                                    >
                                                        <div>
                                                            <div class="text-xs font-semibold text-slate-800">{{ $bp->name }}</div>
                                                            <div class="text-[10px] font-mono text-slate-400">{{ $bp->sku }}</div>
                                                        </div>
                                                        <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[10px] font-bold">{{ $bp->unit?->short_name ?? 'unit' }}</span>
                                                    </button>
                                                @endforeach
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-2 px-3">
                                        <input type="number" name="items[0][quantity]" min="0.01" step="0.01" required placeholder="e.g. 10" class="w-full text-xs px-3 py-1.5 rounded-lg border border-slate-300 bg-white focus:outline-none focus:border-blue-500 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                                    </td>
                                    <td class="py-2 px-3 text-right">
                                        <button type="button" onclick="removeRequestRow(this)" class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 text-[11px] font-semibold cursor-pointer">
                                            Remove
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Notes (Optional)</label>
                        <textarea name="notes" rows="2" placeholder="Any notes for admin..." class="w-full text-xs px-3 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-blue-500">{{ old('notes') }}</textarea>
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit" class="px-6 py-2.5 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider cursor-pointer">
                            Submit Stock Request
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
        let rowIndex = 1;
        function addRequestRow() {
            const container = document.getElementById('request-items-container');
            const firstRow = container.querySelector('.request-item-row');
            const newRow = firstRow.cloneNode(true);

            newRow.querySelectorAll('input').forEach((el) => {
                if (el.name) {
                    el.name = el.name.replace(/\[\d+\]/, '[' + rowIndex + ']');
                }
                el.value = '';
            });
            newRow.querySelectorAll('.product-dropdown').forEach((d) => d.classList.add('hidden'));
            newRow.querySelectorAll('.product-option').forEach((o) => o.classList.remove('hidden'));

            container.appendChild(newRow);
            rowIndex++;
        }

        function removeRequestRow(btn) {
            const container = document.getElementById('request-items-container');
            if (container.querySelectorAll('.request-item-row').length <= 1) return;
            btn.closest('.request-item-row').remove();
        }

        function openProductDropdown(input) {
            document.querySelectorAll('.product-dropdown').forEach((d) => d.classList.add('hidden'));
            const dropdown = input.closest('.product-picker').querySelector('.product-dropdown');
            dropdown.classList.remove('hidden');
        }

        function filterProductDropdown(input) {
            const q = input.value.trim().toLowerCase();
            const picker = input.closest('.product-picker');
            const dropdown = picker.querySelector('.product-dropdown');
            dropdown.classList.remove('hidden');
            picker.closest('td').querySelector('.product-id-input').value = '';
            dropdown.querySelectorAll('.product-option').forEach((opt) => {
                opt.classList.toggle('hidden', q && !opt.dataset.search.includes(q));
            });
        }

        function selectProductOption(btn) {
            const picker = btn.closest('.product-picker');
            picker.closest('td').querySelector('.product-id-input').value = btn.dataset.id;
            picker.querySelector('.product-search-input').value = btn.dataset.label;
            picker.querySelector('.product-dropdown').classList.add('hidden');
        }

        document.addEventListener('click', function (e) {
            if (!e.target.closest('.product-picker')) {
                document.querySelectorAll('.product-dropdown').forEach((d) => d.classList.add('hidden'));
            }
        });
    </script>
</body>
</html>
