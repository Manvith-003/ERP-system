<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Coupons | POS System</title>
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

        <main class="flex-1 overflow-y-auto bg-white p-6 lg:px-8">
            <div class="w-full space-y-6">

                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider">← BACK</a>
                        <div>
                            <h1 class="text-2xl font-bold text-slate-900">Coupons</h1>
                            <p class="text-xs text-slate-500 mt-0.5">Create and manage discount coupons with expiry date, usage limit, and minimum purchase.</p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <form action="{{ route('admin.coupons.index') }}" method="GET" class="flex items-center">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search coupon..." class="text-xs px-3.5 py-2 border border-slate-200 rounded-l-md focus:outline-none focus:border-blue-500 w-48">
                            <button type="submit" class="px-3 py-2 bg-[#2563eb] text-white text-xs rounded-r-md hover:bg-blue-700 cursor-pointer">Search</button>
                        </form>
                        <button type="button" onclick="openCouponModal()" class="px-4 py-2 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider cursor-pointer">+ Create Coupon</button>
                    </div>
                </div>

                @if(session('success'))
                    <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-medium">{{ session('success') }}</div>
                @endif
                @if($errors->any())
                    <div class="p-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-xs">
                        <ul class="list-disc pl-4 space-y-1">
                            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                        </ul>
                    </div>
                @endif

                <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-2xs">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-[#2563eb] text-white text-[11px] font-bold uppercase tracking-wider">
                                    <th class="py-3.5 px-4">SL</th>
                                    <th class="py-3.5 px-4">Coupon Name</th>
                                    <th class="py-3.5 px-4">Coupon Code</th>
                                    <th class="py-3.5 px-4">Discount</th>
                                    <th class="py-3.5 px-4">Expiry Date</th>
                                    <th class="py-3.5 px-4">Total Coupons</th>
                                    <th class="py-3.5 px-4">Used</th>
                                    <th class="py-3.5 px-4">Remaining</th>
                                    <th class="py-3.5 px-4">Min. Purchase</th>
                                    <th class="py-3.5 px-4">Max. Purchase</th>
                                    <th class="py-3.5 px-4">Status</th>
                                    <th class="py-3.5 px-4 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs">
                                @forelse($coupons as $index => $coupon)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="py-4 px-4 text-slate-500">{{ $coupons->firstItem() + $index }}</td>
                                    <td class="py-4 px-4 font-bold text-slate-800">
                                        <div class="flex items-center gap-1.5">
                                            <span>{{ $coupon->name }}</span>
                                            @if($coupon->show_in_pos)
                                                <span class="px-1.5 py-0.5 rounded bg-blue-50 text-blue-700 border border-blue-200 text-[10px] font-bold">POS</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="py-4 px-4">
                                        @if($coupon->code)
                                            <span class="px-2 py-0.5 rounded bg-slate-100 border border-slate-200 font-mono font-semibold text-slate-700 text-[11px]">{{ $coupon->code }}</span>
                                        @else
                                            <span class="text-slate-400">—</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4">
                                        <span class="px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-700 font-bold text-[11px]">
                                            @if(($coupon->discount_type ?? 'percentage') === 'flat')
                                                Rs {{ rtrim(rtrim(number_format($coupon->discount_amount ?? 0, 2), '0'), '.') }}
                                            @else
                                                {{ rtrim(rtrim(number_format($coupon->discount_percentage, 2), '0'), '.') }}%
                                            @endif
                                        </span>
                                    </td>
                                    <td class="py-4 px-4 text-slate-600">{{ $coupon->expiry_date->format('d M Y') }}</td>
                                    <td class="py-4 px-4 text-slate-600 font-medium">{{ $coupon->total_coupons }}</td>
                                    @php
                                        $usedCount = (int) ($coupon->used_coupons ?? 0);
                                        $remainingCount = max(0, (int) $coupon->total_coupons - $usedCount);
                                    @endphp
                                    <td class="py-4 px-4 text-slate-600 font-medium">{{ $usedCount }}</td>
                                    <td class="py-4 px-4">
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $remainingCount > 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                            {{ $remainingCount }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-4 text-slate-600">{{ number_format($coupon->min_purchase, 2) }}</td>
                                    <td class="py-4 px-4 text-slate-600">{{ $coupon->max_purchase !== null ? number_format($coupon->max_purchase, 2) : '∞ (Infinity)' }}</td>
                                    <td class="py-4 px-4">
                                        <form action="{{ route('admin.coupons.toggle-status', $coupon->id) }}" method="POST" class="inline-flex items-center">
                                            @csrf
                                            <button type="submit" title="{{ $coupon->status ? 'Click to Disable' : 'Click to Enable' }}" class="inline-flex items-center gap-2 cursor-pointer focus:outline-none">
                                                <span class="relative inline-flex h-5 w-9 shrink-0 items-center rounded-full transition-colors duration-200 {{ $coupon->status ? 'bg-emerald-500' : 'bg-slate-300' }}">
                                                    <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow-xs transition-transform duration-200 {{ $coupon->status ? 'translate-x-4.5' : 'translate-x-0.5' }}"></span>
                                                </span>
                                                <span class="text-[11px] font-semibold {{ $coupon->status ? 'text-emerald-700' : 'text-slate-500' }}">
                                                    {{ $coupon->status ? 'Enabled' : 'Disabled' }}
                                                </span>
                                            </button>
                                        </form>
                                    </td>
                                    <td class="py-4 px-4">
                                        <div class="flex items-center justify-center gap-1.5">
                                            <button type="button" onclick='openCouponModal(@json($coupon))' class="px-2.5 py-1 rounded border border-blue-300 text-blue-600 bg-blue-50/40 hover:bg-blue-50 text-[11px] font-medium cursor-pointer">Edit</button>
                                            <form action="{{ route('admin.coupons.destroy', $coupon->id) }}" method="POST" onsubmit="return confirm('Delete this coupon?');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2.5 py-1 rounded border border-rose-300 text-rose-600 bg-rose-50/40 hover:bg-rose-50 text-[11px] font-medium cursor-pointer">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="12" class="py-12 text-center text-slate-400">No coupons found. Click "+ Create Coupon" to add one.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div>{{ $coupons->links() }}</div>
            </div>
        </main>
    </div>

    <!-- Create / Edit Coupon Modal -->
    <div id="couponModal" class="fixed inset-0 z-50 hidden bg-slate-900/40 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-xl max-w-md w-full border border-slate-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900" id="couponModalTitle">Create Coupon</h3>
                <button type="button" onclick="closeCouponModal()" class="text-slate-400 hover:text-slate-600 text-base cursor-pointer">✕</button>
            </div>
            <form id="couponModalForm" action="{{ route('admin.coupons.store') }}" method="POST" class="p-5 space-y-4">
                @csrf
                <input type="hidden" name="_method" id="couponFormMethod" value="POST">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5"><span class="text-rose-500">*</span> Coupon Name</label>
                        <input type="text" name="name" id="couponName" required placeholder="e.g. Summer Sale" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-600">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Coupon Code</label>
                        <input type="text" name="code" id="couponCode" placeholder="e.g. SAVE20" oninput="this.value = this.value.toUpperCase()" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-600 font-mono uppercase">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5"><span class="text-rose-500">*</span> Discount Type</label>
                        <select name="discount_type" id="couponDiscountType" onchange="updateDiscountFieldMode()" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-600 bg-white">
                            <option value="percentage">Percentage (%)</option>
                            <option value="flat">Flat Amount (Rs)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5" id="couponDiscountLabel"><span class="text-rose-500">*</span> Discount (%)</label>
                        <input type="number" name="discount_value" id="couponDiscount" min="0.01" max="100" step="0.01" required placeholder="e.g. 15" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-600">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5"><span class="text-rose-500">*</span> Expiry Date</label>
                    <input type="date" name="expiry_date" id="couponExpiryDate" required class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-600">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5"><span class="text-rose-500">*</span> Total Number of Coupons</label>
                    <input type="number" name="total_coupons" id="couponTotalCoupons" min="1" required placeholder="e.g. 100" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-600">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5"><span class="text-rose-500">*</span> Minimum Purchase</label>
                        <input type="number" name="min_purchase" id="couponMinPurchase" min="0" step="0.01" value="0" required placeholder="e.g. 500" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-600">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Maximum Purchase</label>
                        <input type="number" name="max_purchase" id="couponMaxPurchase" min="0" step="0.01" placeholder="∞ Infinity (Default)" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-600">
                    </div>
                </div>
                <div class="flex items-center gap-6">
                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="status" id="couponStatus" value="1" checked class="rounded border-slate-300 text-blue-600">
                        <label for="couponStatus" class="text-xs font-medium text-slate-700">Enabled</label>
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="show_in_pos" id="couponShowInPos" value="1" class="rounded border-slate-300 text-blue-600">
                        <label for="couponShowInPos" class="text-xs font-medium text-slate-700">Show in POS</label>
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeCouponModal()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded text-xs font-semibold cursor-pointer">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-[#2563eb] hover:bg-[#1d4ed8] text-white rounded text-xs font-bold cursor-pointer">Save Coupon</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function updateDiscountFieldMode() {
            const type = document.getElementById('couponDiscountType').value;
            const label = document.getElementById('couponDiscountLabel');
            const input = document.getElementById('couponDiscount');

            if (type === 'flat') {
                label.innerHTML = '<span class="text-rose-500">*</span> Discount Amount (Rs)';
                input.removeAttribute('max');
                input.placeholder = 'e.g. 200';
            } else {
                label.innerHTML = '<span class="text-rose-500">*</span> Discount (%)';
                input.setAttribute('max', '100');
                input.placeholder = 'e.g. 15';
            }
        }

        function openCouponModal(coupon = null) {
            const modal = document.getElementById('couponModal');
            const form = document.getElementById('couponModalForm');
            const method = document.getElementById('couponFormMethod');
            const title = document.getElementById('couponModalTitle');

            if (coupon) {
                const discountType = coupon.discount_type || 'percentage';
                title.textContent = 'Edit Coupon';
                form.action = "{{ route('admin.coupons.update', '__ID__') }}".replace('__ID__', coupon.id);
                method.value = 'PUT';
                document.getElementById('couponName').value = coupon.name || '';
                document.getElementById('couponCode').value = coupon.code || '';
                document.getElementById('couponDiscountType').value = discountType;
                updateDiscountFieldMode();
                document.getElementById('couponDiscount').value = discountType === 'flat'
                    ? (coupon.discount_amount || '')
                    : (coupon.discount_percentage || '');
                document.getElementById('couponExpiryDate').value = coupon.expiry_date ? String(coupon.expiry_date).substring(0, 10) : '';
                document.getElementById('couponTotalCoupons').value = coupon.total_coupons || 1;
                document.getElementById('couponMinPurchase').value = coupon.min_purchase ?? 0;
                document.getElementById('couponMaxPurchase').value = coupon.max_purchase ?? '';
                document.getElementById('couponStatus').checked = !!coupon.status;
                document.getElementById('couponShowInPos').checked = !!coupon.show_in_pos;
            } else {
                title.textContent = 'Create Coupon';
                form.action = "{{ route('admin.coupons.store') }}";
                method.value = 'POST';
                document.getElementById('couponName').value = '';
                document.getElementById('couponCode').value = '';
                document.getElementById('couponDiscountType').value = 'percentage';
                updateDiscountFieldMode();
                document.getElementById('couponDiscount').value = '';
                document.getElementById('couponExpiryDate').value = '';
                document.getElementById('couponTotalCoupons').value = '';
                document.getElementById('couponMinPurchase').value = '0';
                document.getElementById('couponMaxPurchase').value = '';
                document.getElementById('couponStatus').checked = true;
                document.getElementById('couponShowInPos').checked = false;
            }
            modal.classList.remove('hidden');
        }

        function closeCouponModal() {
            document.getElementById('couponModal').classList.add('hidden');
        }
    </script>
</body>
</html>
