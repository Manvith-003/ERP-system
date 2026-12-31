<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $transfer->invoice_number }} | Transferred Stock</title>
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
                <div class="text-xs font-bold text-slate-700">{{ $store->name }} — Transferred Stock</div>
                <a href="{{ route('admin.pos') }}" class="inline-flex items-center gap-2 px-4 py-1.5 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold shadow-xs transition-colors">
                    POS
                </a>
            </header>

            <div class="p-6 max-w-7xl w-full mx-auto space-y-5">
                @if(session('success'))
                    <div class="p-3.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="p-3.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-xs">
                        <ul class="list-disc pl-4 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <a href="{{ route('store.transferred-stock') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold">
                            ← BACK
                        </a>
                        <div>
                            <h1 class="text-xl font-extrabold text-slate-900 font-mono">{{ $transfer->invoice_number }}</h1>
                            <p class="text-xs text-slate-500">{{ $transfer->transfer_date?->format('d M Y, h:i A') ?? '—' }}</p>
                        </div>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $transfer->status === 'completed' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                        {{ $transfer->status }}
                    </span>
                </div>

                <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="bg-[#2563eb] text-white text-[11px] font-bold uppercase tracking-wider">
                                    <th class="py-3.5 px-4 w-14">SL</th>
                                    <th class="py-3.5 px-4">Bulk Product</th>
                                    <th class="py-3.5 px-4 text-right">Transferred Qty</th>
                                    <th class="py-3.5 px-4 text-center">Received Qty <span class="text-rose-200">*</span></th>
                                    <th class="py-3.5 px-4 text-center">Missing Stock</th>
                                    <th class="py-3.5 px-4 text-center">Damaged Stock</th>
                                    <th class="py-3.5 px-4 text-center">Item Image <span class="text-rose-200">*</span></th>
                                    <th class="py-3.5 px-4">Remark</th>
                                    <th class="py-3.5 px-4 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($transfer->items as $index => $item)
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="py-3.5 px-5 text-slate-500 font-medium">{{ $index + 1 }}</td>
                                        <td class="py-3.5 px-5">
                                            <div class="font-bold text-slate-900">{{ $item->bulkProduct->name ?? '—' }}</div>
                                            <div class="text-[11px] text-slate-400 flex flex-wrap items-center gap-2 mt-0.5">
                                                @if($item->bulkProduct?->sku)
                                                    <span class="font-mono">SKU: {{ $item->bulkProduct->sku }}</span>
                                                @endif
                                                @if($item->bulkProduct?->category?->name)
                                                    <span>• {{ $item->bulkProduct->category->name }}</span>
                                                @endif
                                                @if($item->bulkProduct?->brand?->name)
                                                    <span>• {{ $item->bulkProduct->brand->name }}</span>
                                                @endif
                                            </div>
                                        </td>
                                        @php
                                            $unit = $item->bulkProduct?->unit?->short_name ?? 'ml';
                                        @endphp
                                        <td class="py-3.5 px-4 text-right font-semibold text-slate-700 whitespace-nowrap">{{ number_format((float) $item->quantity, 0) }} {{ $unit }}</td>
                                        @if($item->received_quantity === null)
                                            <form id="accept-form-{{ $item->id }}" method="POST" action="{{ route('store.transferred-stock.item.accept', $item->id) }}" enctype="multipart/form-data" onsubmit="return validateAcceptForm(event, {{ $item->id }})" class="hidden">
                                                @csrf
                                            </form>
                                            <td class="py-3.5 px-4 text-center">
                                                <input
                                                    form="accept-form-{{ $item->id }}"
                                                    id="received-qty-{{ $item->id }}"
                                                    type="number"
                                                    name="received_quantity"
                                                    value="{{ old('received_quantity') }}"
                                                    placeholder="0"
                                                    min="0"
                                                    step="0.01"
                                                    required
                                                    oninput="this.classList.remove('border-rose-500')"
                                                    class="w-24 px-3 py-1.5 text-center text-xs rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none"
                                                >
                                            </td>
                                            <td class="py-3.5 px-4 text-center">
                                                <input
                                                    form="accept-form-{{ $item->id }}"
                                                    type="number"
                                                    name="missing_quantity"
                                                    value="{{ old('missing_quantity', 0) }}"
                                                    placeholder="0"
                                                    min="0"
                                                    step="0.01"
                                                    class="w-24 px-3 py-1.5 text-center text-xs rounded-lg border border-amber-300 bg-amber-50/30 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none"
                                                >
                                            </td>
                                            <td class="py-3.5 px-4 text-center">
                                                <input
                                                    form="accept-form-{{ $item->id }}"
                                                    type="number"
                                                    name="damaged_quantity"
                                                    value="{{ old('damaged_quantity', 0) }}"
                                                    placeholder="0"
                                                    min="0"
                                                    step="0.01"
                                                    class="w-24 px-3 py-1.5 text-center text-xs rounded-lg border border-rose-300 bg-rose-50/30 focus:outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none"
                                                >
                                            </td>
                                            <td class="py-3.5 px-4 text-center">
                                                <label id="received-image-label-{{ $item->id }}" class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-300 bg-slate-50 hover:bg-slate-100 text-slate-700 text-xs font-medium cursor-pointer transition-colors max-w-[130px]">
                                                    <svg class="w-3.5 h-3.5 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                    <span class="truncate">Upload</span>
                                                    <input form="accept-form-{{ $item->id }}" id="received-image-{{ $item->id }}" type="file" name="received_image" accept="image/*" class="hidden" onchange="this.previousElementSibling.textContent = this.files[0] ? this.files[0].name : 'Upload'; document.getElementById('received-image-label-{{ $item->id }}').classList.remove('border-rose-500', 'text-rose-600')">
                                                </label>
                                            </td>
                                            <td class="py-3.5 px-4">
                                                <input form="accept-form-{{ $item->id }}" type="hidden" name="remark" id="remark-input-{{ $item->id }}" value="{{ old('remark') }}">
                                                <button
                                                    type="button"
                                                    id="remark-btn-{{ $item->id }}"
                                                    onclick="openRemarkModal({{ $item->id }}, '{{ addslashes($item->bulkProduct->name ?? 'Item') }}')"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-300 bg-slate-50 hover:bg-slate-100 text-slate-700 text-xs font-medium cursor-pointer transition-colors"
                                                >
                                                    <span>Add Remark</span>
                                                </button>
                                            </td>
                                            <td class="py-3.5 px-4 text-right">
                                                <button form="accept-form-{{ $item->id }}" type="submit" class="px-4 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs transition-colors cursor-pointer">
                                                    Accept
                                                </button>
                                            </td>
                                        @else
                                            <td class="py-3.5 px-4 text-center font-bold text-emerald-700 whitespace-nowrap">{{ number_format((float) $item->received_quantity, 0) }} {{ $unit }}</td>
                                            <td class="py-3.5 px-4 text-center font-semibold {{ (float) $item->missing_quantity > 0 ? 'text-amber-600' : 'text-slate-400' }} whitespace-nowrap">{{ number_format((float) $item->missing_quantity, 0) }} {{ $unit }}</td>
                                            <td class="py-3.5 px-4 text-center font-semibold {{ (float) $item->damaged_quantity > 0 ? 'text-rose-600' : 'text-slate-400' }} whitespace-nowrap">{{ number_format((float) $item->damaged_quantity, 0) }} {{ $unit }}</td>
                                            <td class="py-3.5 px-4 text-center">
                                                @if($item->received_image)
                                                    <button type="button" onclick="openImageModal('{{ asset('storage/' . $item->received_image) }}', '{{ addslashes($item->bulkProduct->name ?? 'Item Image') }}')" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 hover:bg-blue-100 text-[11px] font-semibold cursor-pointer">View Image</button>
                                                @else
                                                    <span class="text-slate-400">—</span>
                                                @endif
                                            </td>
                                            <td class="py-3.5 px-4">
                                                @if($item->remark)
                                                    <button type="button" onclick="openViewRemarkModal({{ \Illuminate\Support\Js::from($item->remark) }}, {{ \Illuminate\Support\Js::from($item->bulkProduct->name ?? 'Item') }})" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 hover:bg-slate-200 text-[11px] font-semibold cursor-pointer">View Remark</button>
                                                @else
                                                    <span class="text-slate-400">—</span>
                                                @endif
                                            </td>
                                            <td class="py-3.5 px-4 text-right">
                                                <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-bold">Accepted</span>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <div id="imagePreviewModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/70 backdrop-blur-xs p-4" onclick="if (event.target === this) closeImageModal()">
        <div class="bg-white rounded-2xl shadow-xl max-w-2xl w-full overflow-hidden">
            <div class="flex items-center justify-between px-5 py-3.5 border-b border-slate-200">
                <h3 id="imagePreviewTitle" class="text-sm font-bold text-slate-900">Item Image</h3>
                <button type="button" onclick="closeImageModal()" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-700 hover:bg-slate-100 cursor-pointer">✕</button>
            </div>
            <div class="p-4 bg-slate-50 flex items-center justify-center">
                <img id="imagePreviewImg" src="" alt="Item Image" class="max-h-[75vh] w-auto rounded-lg object-contain">
            </div>
        </div>
    </div>

    <div id="remarkModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/70 backdrop-blur-xs p-4" onclick="if (event.target === this) closeRemarkModal()">
        <div class="bg-white rounded-2xl shadow-xl max-w-md w-full overflow-hidden">
            <div class="flex items-center justify-between px-5 py-3.5 border-b border-slate-200">
                <h3 id="remarkModalTitle" class="text-sm font-bold text-slate-900">Add Remark</h3>
                <button type="button" onclick="closeRemarkModal()" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-700 hover:bg-slate-100 cursor-pointer">✕</button>
            </div>
            <div class="p-5 space-y-4">
                <textarea id="remarkModalTextarea" rows="4" maxlength="1000" placeholder="Enter remark for this item..." class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500"></textarea>
                <div class="flex items-center justify-end gap-2">
                    <button type="button" onclick="closeRemarkModal()" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs font-semibold cursor-pointer">Cancel</button>
                    <button type="button" onclick="saveRemarkModal()" class="px-4 py-2 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold cursor-pointer">Save Remark</button>
                </div>
            </div>
        </div>
    </div>

    <div id="viewRemarkModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/70 backdrop-blur-xs p-4" onclick="if (event.target === this) closeViewRemarkModal()">
        <div class="bg-white rounded-2xl shadow-xl max-w-md w-full overflow-hidden">
            <div class="flex items-center justify-between px-5 py-3.5 border-b border-slate-200">
                <h3 id="viewRemarkTitle" class="text-sm font-bold text-slate-900">Remark</h3>
                <button type="button" onclick="closeViewRemarkModal()" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-700 hover:bg-slate-100 cursor-pointer">✕</button>
            </div>
            <div class="p-5">
                <p id="viewRemarkText" class="text-xs text-slate-700 leading-relaxed whitespace-pre-wrap bg-slate-50 border border-slate-200 rounded-xl p-3.5"></p>
            </div>
        </div>
    </div>

    <script>
        function openViewRemarkModal(remark, title) {
            document.getElementById('viewRemarkTitle').textContent = 'Remark — ' + (title || 'Item');
            document.getElementById('viewRemarkText').textContent = remark || '';
            const modal = document.getElementById('viewRemarkModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
        function closeViewRemarkModal() {
            const modal = document.getElementById('viewRemarkModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
        let activeRemarkItemId = null;
        function openRemarkModal(itemId, itemName) {
            activeRemarkItemId = itemId;
            document.getElementById('remarkModalTitle').textContent = 'Remark — ' + (itemName || 'Item');
            document.getElementById('remarkModalTextarea').value = document.getElementById('remark-input-' + itemId).value || '';
            const modal = document.getElementById('remarkModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.getElementById('remarkModalTextarea').focus();
        }
        function closeRemarkModal() {
            const modal = document.getElementById('remarkModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            activeRemarkItemId = null;
        }
        function saveRemarkModal() {
            if (!activeRemarkItemId) return;
            const val = document.getElementById('remarkModalTextarea').value.trim();
            document.getElementById('remark-input-' + activeRemarkItemId).value = val;
            const btn = document.getElementById('remark-btn-' + activeRemarkItemId);
            btn.querySelector('span').textContent = val ? 'Edit Remark' : 'Add Remark';
            closeRemarkModal();
        }
        function openImageModal(src, title) {
            document.getElementById('imagePreviewImg').src = src;
            document.getElementById('imagePreviewTitle').textContent = title || 'Item Image';
            const modal = document.getElementById('imagePreviewModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
        function closeImageModal() {
            const modal = document.getElementById('imagePreviewModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.getElementById('imagePreviewImg').src = '';
        }
        function validateAcceptForm(event, itemId) {
            const qtyInput = document.getElementById('received-qty-' + itemId);
            const imgInput = document.getElementById('received-image-' + itemId);
            const imgLabel = document.getElementById('received-image-label-' + itemId);

            if (!qtyInput || qtyInput.value === '' || parseFloat(qtyInput.value) < 0) {
                event.preventDefault();
                if (qtyInput) {
                    qtyInput.classList.add('border-rose-500');
                    qtyInput.focus();
                }
                alert('Please enter Received Qty before accepting.');
                return false;
            }

            if (!imgInput || !imgInput.files || imgInput.files.length === 0) {
                event.preventDefault();
                if (imgLabel) {
                    imgLabel.classList.add('border-rose-500', 'text-rose-600');
                }
                alert('Please upload Item Image before accepting.');
                return false;
            }

            return true;
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeImageModal();
                closeRemarkModal();
                closeViewRemarkModal();
            }
        });
    </script>
</body>
</html>
