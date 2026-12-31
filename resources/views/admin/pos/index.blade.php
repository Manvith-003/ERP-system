<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>POS (Point of Sale) | POS System</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        .sidebar-item {
            color: #94a3b8;
            background-color: transparent;
            transition: all 0.15s ease-in-out;
            cursor: pointer;
        }

        .sidebar-item:hover {
            color: #ffffff !important;
            background-color: rgba(255, 255, 255, 0.08) !important;
        }

        .sidebar-item:hover svg {
            color: #ffffff !important;
        }

        .sidebar-item.active {
            background-color: #2563eb !important;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35);
        }

        .sidebar-item.active svg {
            color: #ffffff !important;
        }

        .sidebar-subitem {
            color: #94a3b8;
            background-color: transparent;
            transition: all 0.15s ease-in-out;
        }

        .sidebar-subitem:hover {
            color: #ffffff !important;
            background-color: rgba(255, 255, 255, 0.07) !important;
        }

        .sidebar-subitem:hover svg {
            color: #ffffff !important;
        }

        .sidebar-subitem.active {
            background-color: #2563eb !important;
            color: #ffffff !important;
            font-weight: 600;
        }

        .sidebar-subitem.active svg {
            color: #ffffff !important;
        }

        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #0f172a;
        }

        ::-webkit-scrollbar-thumb {
            background: #1e293b;
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #334155;
        }

        .pos-scroll::-webkit-scrollbar {
            width: 5px;
            height: 5px;
        }

        .pos-scroll::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        .pos-scroll::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        .pos-scroll::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>

<body class="min-h-screen lg:h-full bg-slate-100 text-slate-800 antialiased flex overflow-x-hidden overflow-y-auto lg:overflow-hidden">

    <!-- Reusable Sidebar -->
    @include('admin.sidebar')

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 min-h-screen lg:h-full lg:overflow-hidden">

        <!-- Top Navigation Bar -->
        <header
            class="h-12 sm:h-16 border-b border-slate-800/80 bg-[#071322] shrink-0 flex items-center justify-between pl-14 pr-3 lg:px-6">
            <div class="flex items-center gap-2 sm:gap-3">
                <span class="inline-block w-2 h-2 sm:w-2.5 sm:h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                <span class="text-[11px] sm:text-xs font-semibold text-slate-300">POS Terminal Active</span>
            </div>
            <div class="text-[11px] sm:text-xs font-mono text-slate-400" id="liveClock">
                --:--
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto bg-slate-100 p-2.5 sm:p-6 lg:p-7">
            <div class="max-w-[1700px] mx-auto space-y-2.5 sm:space-y-4">

                <!-- Header Actions Row (Back Button, Title & Subtitle) -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 sm:gap-3">
                    <div class="flex items-start sm:items-center gap-2.5 sm:gap-4">
                        <a href="{{ route('admin.dashboard') }}"
                            class="inline-flex items-center gap-1.5 sm:gap-2 px-2.5 py-1.5 sm:px-3.5 sm:py-2 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-[11px] sm:text-xs font-bold uppercase tracking-wider transition-all shadow-xs hover:shadow cursor-pointer shrink-0">
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            <span>BACK</span>
                        </a>
                        <div>
                            <h1 class="text-base sm:text-2xl font-bold text-slate-900 leading-tight">Point of Sale (POS)
                            </h1>
                            <p class="text-[11px] sm:text-xs text-slate-500 mt-0.5">Quick billing, customer order processing, barcode
                                scanning, and instant checkout.</p>
                        </div>
                    </div>

                    <!-- Right Side: Recent Invoices Button & Offer Select -->
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" onclick="openCustomPerfumeModal()"
                            class="inline-flex items-center gap-1.5 px-2.5 py-1.5 sm:px-3.5 sm:py-2 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-[11px] sm:text-xs font-bold transition-colors shadow-xs cursor-pointer">
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span>Custom Perfume</span>
                        </button>
                        <button type="button" onclick="openRecentSalesModal()"
                            class="inline-flex items-center gap-1.5 px-2.5 py-1.5 sm:px-3.5 sm:py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-[11px] sm:text-xs font-semibold transition-colors shadow-2xs cursor-pointer">
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-slate-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            <span>Recent Bills</span>
                        </button>
                        @if (isset($offers) && $offers->count() > 0)
                            <select id="posOfferSelect" onchange="calculateCartTotals()"
                                class="text-[11px] sm:text-xs px-2.5 py-1.5 sm:px-3 sm:py-2 rounded-lg border border-blue-200 bg-blue-50/50 text-blue-800 font-semibold focus:outline-none focus:border-blue-500 cursor-pointer">
                                <option value="">-- No Offer --</option>
                                @foreach ($offers as $offer)
                                    <option value="{{ $offer->id }}" data-buy="{{ $offer->buy_qty }}"
                                        data-get="{{ $offer->get_qty }}" data-product="{{ $offer->product_id ?? '' }}">
                                        {{ $offer->name }} (Buy {{ $offer->buy_qty }} Get {{ $offer->get_qty }})
                                    </option>
                                @endforeach
                            </select>
                        @endif
                    </div>
                </div>

                <!-- POS Dual Panel Grid Layout -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-2.5 sm:gap-5 items-start">

                    <!-- LEFT PANEL: Customer Selector, Search & Cart Table (col-span-12 lg:col-span-7) -->
                    <div class="contents lg:block lg:col-span-7 lg:space-y-4">

                        <!-- Top Box: Customer Dropdown with Add Button & Product Search Input -->
                        <div class="order-1 lg:order-none bg-white rounded-xl border border-slate-200/90 shadow-2xs p-2.5 sm:p-4 space-y-2 sm:space-y-3">
                            <!-- Customer Selection Row -->
                            <div class="grid grid-cols-2 gap-2 sm:gap-3">
                                <div>
                                    <label class="block text-[10px] sm:text-[11px] font-semibold text-slate-600 mb-0.5 sm:mb-1">Customer</label>
                                    <div class="relative">
                                        <select id="posCustomerSelect"
                                            class="w-full h-8 sm:h-10 px-2.5 sm:px-3.5 pr-8 sm:pr-9 text-[11px] sm:text-xs rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:border-blue-500 font-medium appearance-none cursor-pointer">
                                            <option value="">Walk In Customer</option>
                                            <option value="online">Online Customer</option>
                                            @foreach ($customers as $c)
                                                <option value="{{ $c->id }}"
                                                    {{ $loop->first ? 'selected' : '' }}>
                                                    {{ $c->name }} ({{ $c->phone_number ?: 'No Phone' }})
                                                </option>
                                            @endforeach
                                        </select>
                                        <div
                                            class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 9l-7 7-7-7" />
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[10px] sm:text-[11px] font-semibold text-slate-600 mb-0.5 sm:mb-1">Sales
                                        Person</label>
                                    <div class="relative">
                                        <select id="posSalesPersonSelect"
                                            class="w-full h-8 sm:h-10 px-2.5 sm:px-3.5 pr-8 sm:pr-9 text-[11px] sm:text-xs rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:border-blue-500 font-medium appearance-none cursor-pointer">
                                            <option value="">-- Select Sales Person --</option>
                                            @if (isset($salesPersons))
                                                @foreach ($salesPersons as $sp)
                                                    <option value="{{ $sp->id }}">
                                                        {{ $sp->name }}
                                                        ({{ $sp->sales_person_code ?: $sp->mobile }})
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                        <div
                                            class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 9l-7 7-7-7" />
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Customer Name & Mobile Inputs -->
                            <div class="relative">
                                <label class="block text-[10px] sm:text-[11px] font-semibold text-slate-600 mb-0.5 sm:mb-1">Search Existing Customer</label>
                                <div class="relative">
                                    <input type="text" id="posCustomerSearchInput" placeholder="Search by customer name or mobile number..."
                                        oninput="searchPosCustomers(this.value)"
                                        class="w-full h-8 sm:h-10 pl-2.5 sm:pl-3.5 pr-8 sm:pr-9 text-[11px] sm:text-xs rounded-lg border border-slate-200 bg-white placeholder:text-slate-400 text-slate-800 focus:outline-none focus:border-blue-500 transition-colors shadow-2xs"
                                        autocomplete="off">
                                    <div class="absolute inset-y-0 right-0 pr-2.5 sm:pr-3 flex items-center pointer-events-none text-slate-400">
                                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                    </div>
                                </div>
                                <div id="posCustomerSearchResults" class="hidden absolute z-30 left-0 right-0 mt-1 bg-white border border-slate-200 rounded-lg shadow-lg max-h-48 overflow-y-auto divide-y divide-slate-100"></div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 sm:gap-3">
                                <div>
                                    <label class="block text-[10px] sm:text-[11px] font-semibold text-slate-600 mb-0.5 sm:mb-1">Mobile</label>
                                    <input type="text" id="posCustomerMobileInput" placeholder="Enter mobile number"
                                        inputmode="numeric" pattern="[0-9]*" maxlength="15"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                        class="w-full h-8 sm:h-10 px-2.5 sm:px-3.5 text-[11px] sm:text-xs rounded-lg border border-slate-200 bg-white placeholder:text-slate-400 text-slate-800 focus:outline-none focus:border-blue-500 transition-colors shadow-2xs"
                                        autocomplete="off">
                                </div>
                                <div>
                                    <label class="block text-[10px] sm:text-[11px] font-semibold text-slate-600 mb-0.5 sm:mb-1">Customer
                                        Name</label>
                                    <input type="text" id="posCustomerNameInput" placeholder="Enter customer name"
                                        pattern="[A-Za-z\s]*"
                                        oninput="this.value = this.value.replace(/[^A-Za-z\s]/g, '')"
                                        class="w-full h-8 sm:h-10 px-2.5 sm:px-3.5 text-[11px] sm:text-xs rounded-lg border border-slate-200 bg-white placeholder:text-slate-400 text-slate-800 focus:outline-none focus:border-blue-500 transition-colors shadow-2xs"
                                        autocomplete="off">
                                </div>
                            </div>
                            <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                                <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                                    <input type="checkbox" id="posGiftHamperCheckbox" onchange="onGiftHamperToggle(this)" class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                    <span class="text-xs font-semibold text-slate-700">Gift Hamper</span>
                                </label>
                                <div class="flex items-center gap-2">
                                    <select id="posCarryBagSelect" class="h-8 px-2.5 text-[11px] rounded-lg border border-slate-200 bg-white text-slate-700 focus:outline-none focus:border-blue-500">
                                        @forelse($carryBags ?? [] as $bag)
                                            <option value="{{ $bag->id }}" {{ $loop->first ? 'selected' : '' }}>{{ $bag->name }}</option>
                                        @empty
                                            <option value="">Carry Bag (None)</option>
                                        @endforelse
                                    </select>
                                    <input type="number" id="posCarryBagQty" min="0" step="1" value="{{ (!empty($carryBags) && $carryBags->count() > 0) ? 1 : 0 }}" placeholder="Qty"
                                        class="w-16 h-8 px-2 text-center text-[11px] rounded-lg border border-slate-200 bg-white text-slate-700 focus:outline-none focus:border-blue-500 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                                </div>
                            </div>
                        </div>

                        <!-- Cart Items Table Container -->
                        <div
                            class="order-3 lg:order-none bg-white rounded-xl border border-slate-200/90 shadow-2xs overflow-hidden flex flex-col min-h-[200px] sm:min-h-[360px]">
                            <div class="overflow-x-auto pos-scroll flex-1">
                                <table class="w-full text-left border-collapse text-[11px] sm:text-xs">
                                    <thead>
                                        <tr
                                            class="bg-[#3b66c4] text-white uppercase text-[10px] sm:text-[11px] font-semibold tracking-wider select-none">
                                            <th class="py-2 px-2 sm:py-3 sm:px-4 w-8 sm:w-12 text-center">#</th>
                                            <th class="py-2 px-2 sm:py-3 sm:px-4 min-w-[140px] sm:min-w-[200px]">Name</th>
                                            <th class="py-2 px-2 sm:py-3 sm:px-4 min-w-[95px] sm:min-w-[120px] text-center">Quantity</th>
                                            <th class="py-2 px-2 sm:py-3 sm:px-4 min-w-[75px] sm:min-w-[100px] text-right">Price</th>
                                            <th class="py-2 px-2 sm:py-3 sm:px-4 min-w-[85px] sm:min-w-[120px] text-right">SubTotal</th>
                                            <th class="py-2 px-2 sm:py-3 sm:px-4 w-12 sm:w-16 text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="posCartTableBody" class="divide-y divide-slate-100">
                                        <!-- Dynamic cart rows will appear here -->
                                    </tbody>
                                </table>

                                <!-- No Data Placeholder (shown when cart is empty) -->
                                <div id="posEmptyCartNotice"
                                    class="py-8 sm:py-20 flex flex-col items-center justify-center text-center text-slate-400">
                                    <div
                                        class="w-10 h-10 sm:w-16 sm:h-16 rounded-full bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-400 mb-1.5 sm:mb-2">
                                        <svg class="w-5 h-5 sm:w-8 sm:h-8" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                        </svg>
                                    </div>
                                    <span class="text-[11px] sm:text-xs text-slate-400 font-medium">No items in cart. Click a product
                                        on the right to add.</span>
                                </div>
                            </div>

                            <!-- Cart Summary Footer (Left: Selected Offer/Coupon | Right: Total, Discount, Grand Total) -->
                            <div
                                class="px-2.5 py-2 sm:px-4 sm:py-3 border-t border-slate-100 bg-slate-50/70 flex items-center justify-between gap-2 sm:gap-4">
                                <div class="text-[11px] sm:text-xs text-slate-600" id="posCartSummaryOffer">
                                    <span class="text-slate-400">No coupon selected</span>
                                </div>
                                <div class="text-right space-y-0.5 text-[11px] sm:text-xs shrink-0">
                                    <div class="flex items-center justify-end gap-2 sm:gap-4 text-slate-600">
                                        <span class="whitespace-nowrap">Total :</span>
                                        <span class="font-semibold text-slate-800 w-20 sm:w-24" id="posCartSummarySubtotal">Rs
                                            0.00</span>
                                    </div>
                                    <div class="flex items-center justify-end gap-2 sm:gap-4 text-rose-600">
                                        <span class="whitespace-nowrap">Discount :</span>
                                        <span class="font-semibold w-20 sm:w-24" id="posCartSummaryDiscount">- Rs 0.00</span>
                                    </div>
                                    <div
                                        class="flex items-center justify-end gap-2 sm:gap-4 text-slate-900 font-bold pt-0.5 border-t border-slate-200">
                                        <span class="whitespace-nowrap">Grand Total :</span>
                                        <span class="text-blue-700 w-20 sm:w-24" id="posCartSummaryGrandTotal">Rs 0.00</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Coupons Code Input & Quick Tag Selector -->
                        <div class="order-4 lg:order-none flex flex-wrap items-center gap-2" id="posCouponTagsContainer">
                            <div class="flex items-center">
                                <input type="text" id="posCouponCodeInput" placeholder="Enter coupon code..."
                                    oninput="this.value = this.value.toUpperCase()"
                                    onkeydown="if (event.key === 'Enter') { event.preventDefault(); applyPosCouponCode(); }"
                                    class="h-8 px-2.5 text-[11px] rounded-l-lg border border-slate-200 bg-white text-slate-800 font-mono uppercase focus:outline-none focus:border-blue-500 w-36 sm:w-44">
                                <button type="button" onclick="applyPosCouponCode()"
                                    class="h-8 px-3 rounded-r-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-[11px] font-bold cursor-pointer transition-colors">
                                    Apply
                                </button>
                            </div>
                            @if (isset($coupons) && $coupons->count() > 0)
                                @foreach ($coupons as $coupon)
                                    @php
                                        $cType = $coupon->discount_type ?? 'percentage';
                                        $cVal = $cType === 'flat' ? ($coupon->discount_amount ?? 0) : $coupon->discount_percentage;
                                        $cBadge = $cType === 'flat'
                                            ? 'Rs ' . rtrim(rtrim(number_format($cVal, 2), '0'), '.')
                                            : rtrim(rtrim(number_format($cVal, 2), '0'), '.') . '%';
                                    @endphp
                                    <button type="button" onclick="togglePosCoupon({{ $coupon->id }})"
                                        id="posCouponTag-{{ $coupon->id }}" data-id="{{ $coupon->id }}"
                                        data-name="{{ $coupon->code ?: $coupon->name }}"
                                        data-type="{{ $cType }}"
                                        data-discount="{{ $cVal }}"
                                        data-min="{{ $coupon->min_purchase }}"
                                        data-max="{{ $coupon->max_purchase ?? '' }}"
                                        class="pos-coupon-tag px-3 py-1.5 rounded-full border border-slate-200 bg-white text-slate-700 hover:border-blue-400 hover:bg-blue-50 text-[11px] font-semibold transition-all cursor-pointer flex items-center gap-1.5 shadow-2xs">
                                        <span>{{ $coupon->code ?: $coupon->name }}</span>
                                        <span
                                            class="px-1.5 py-0.5 rounded-full bg-blue-100 text-blue-700 text-[10px] font-bold">{{ $cBadge }}</span>
                                    </button>
                                @endforeach
                            @endif
                            <span id="posCouponFeedback"
                                class="text-[11px] font-medium text-rose-600 hidden"></span>
                        </div>

                        <!-- Calculations & Checkout Controls Container -->
                        <div class="order-4 lg:order-none bg-white rounded-xl border border-slate-200/90 shadow-2xs p-2.5 sm:p-4 space-y-2.5 sm:space-y-4">

                            <!-- Tax, Discount, Shipping Inputs Row -->
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 sm:gap-3">
                                <div>
                                    <label class="block text-[10px] sm:text-[11px] font-semibold text-slate-600 mb-0.5 sm:mb-1">Order
                                        Tax</label>
                                    <select id="posOrderTax" onchange="calculateCartTotals()"
                                        class="w-full h-8 sm:h-9 px-2.5 sm:px-3 text-[11px] sm:text-xs rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:border-blue-500 cursor-pointer">
                                        <option value="0">0%</option>
                                        @foreach ($taxes as $tax)
                                            <option value="{{ $tax->rate }}">{{ $tax->name }}
                                                ({{ $tax->rate }}%)</option>
                                        @endforeach
                                    </select>
                                </div>
                                <input type="hidden" id="posDiscountPercent" value="0">
                                <div>
                                    <label class="block text-[10px] sm:text-[11px] font-semibold text-slate-600 mb-0.5 sm:mb-1">Shipping</label>
                                    <div class="flex items-center">
                                        <span
                                            class="h-8 sm:h-9 px-2 sm:px-2.5 bg-slate-50 border border-r-0 border-slate-200 rounded-l-lg text-slate-500 text-[11px] sm:text-xs flex items-center justify-center font-semibold">Rs</span>
                                        <input type="number" id="posShippingCost" value="0" min="0"
                                            step="10" oninput="calculateCartTotals()"
                                            class="w-full h-8 sm:h-9 px-2.5 sm:px-3 text-[11px] sm:text-xs rounded-r-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:border-blue-500">
                                    </div>
                                </div>
                                <div class="col-span-2 sm:col-span-1">
                                    <label class="block text-[10px] sm:text-[11px] font-semibold text-slate-600 mb-0.5 sm:mb-1">Payment
                                        Method</label>
                                    <div class="flex items-center gap-1.5">
                                        <select id="posPaymentMethod"
                                            class="flex-1 h-8 sm:h-9 px-2.5 sm:px-3 text-[11px] sm:text-xs rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:border-blue-500 cursor-pointer">
                                            <option value="cash" selected>Cash</option>
                                            <option value="card">Card</option>
                                            <option value="upi">UPI / QR</option>
                                            <option value="bank">Bank Transfer</option>
                                        </select>
                                        <button type="button" id="posSplitToggleBtn" onclick="togglePosSplit()"
                                            class="h-8 sm:h-9 px-2.5 sm:px-3 rounded-lg border border-blue-200 bg-blue-50 text-blue-700 hover:bg-blue-100 text-[11px] sm:text-xs font-bold cursor-pointer shrink-0">Split</button>
                                    </div>
                                </div>
                            </div>

                            <!-- Inline Split Payment Row (Dynamic 2-4 Methods) -->
                            <div id="posInlineSplitBox"
                                class="hidden space-y-2.5 p-3 rounded-lg bg-blue-50/50 border border-blue-200">
                                <div id="posSplitRowsContainer" class="grid grid-cols-1 md:grid-cols-2 gap-3"></div>
                                <div class="flex items-center justify-between pt-1">
                                    <button type="button" id="posAddSplitRowBtn" onclick="addPosSplitRow()"
                                        class="px-2.5 py-1 rounded border border-blue-300 bg-white text-blue-700 hover:bg-blue-50 text-[11px] font-semibold cursor-pointer">+
                                        Add Method</button>
                                    <span id="posSplitSummaryText"
                                        class="text-[11px] font-semibold text-slate-600"></span>
                                </div>
                            </div>

                            <!-- Bottom Grand Total Bar & Actions -->
                            <div
                                class="pt-2 sm:pt-3 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 sm:gap-3">
                                <div class="flex items-center gap-2 sm:gap-3">
                                    <div class="bg-blue-50 px-2.5 py-1.5 sm:px-4 sm:py-2 rounded-lg border border-blue-200 shrink-0">
                                        <span class="text-[11px] sm:text-xs font-bold text-blue-800 whitespace-nowrap">Grand Total :</span>
                                        <span id="posGrandTotalDisplay"
                                            class="text-sm sm:text-base font-extrabold text-blue-900 ml-1 sm:ml-1.5 whitespace-nowrap">Rs 0.00</span>
                                    </div>
                                    <div class="text-[10px] sm:text-[11px] text-slate-500 font-medium">
                                        Tax : <span id="posTaxAmountDisplay">Rs 0.00</span> | Discount : <span
                                            id="posDiscountAmountDisplay">Rs 0.00</span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <button type="button" id="posPayNowBtn" onclick="openCheckoutModal()"
                                        class="px-4 py-2 sm:px-6 sm:py-2.5 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-[11px] sm:text-xs font-bold uppercase tracking-wider transition-all shadow-xs hover:shadow cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
                                        disabled>
                                        Pay & Print Bill
                                    </button>
                                    <button type="button" onclick="resetPosCart()"
                                        class="px-3 py-2 sm:px-4 sm:py-2.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-[11px] sm:text-xs font-semibold uppercase tracking-wider transition-colors cursor-pointer">
                                        Reset
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- RIGHT PANEL: Category Tabs & Product Cards (col-span-12 lg:col-span-5) -->
                    <div class="order-2 lg:order-none lg:col-span-5 space-y-2.5 sm:space-y-4">

                        <!-- Category Filter Tabs Row -->
                        <div class="flex items-center gap-1.5 sm:gap-2.5 overflow-x-auto pos-scroll pb-1">
                            <!-- All Tab -->
                            <button type="button" onclick="filterByCategory('all', this)"
                                class="pos-category-tab active flex flex-col items-center justify-center w-12 h-12 sm:w-16 sm:h-16 rounded-xl border-2 border-blue-600 bg-blue-50/50 text-blue-600 shadow-2xs transition-all cursor-pointer shrink-0">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5 mb-0.5 sm:mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                                <span class="text-[9px] sm:text-[10px] font-bold">All</span>
                            </button>

                            <!-- Atomizer Tab -->
                            <button type="button" onclick="filterByCategory('atomizer', this)"
                                class="pos-category-tab flex flex-col items-center justify-center w-12 h-12 sm:w-16 sm:h-16 rounded-xl border border-slate-200 bg-white text-slate-700 hover:border-slate-300 hover:bg-slate-50 shadow-2xs transition-all cursor-pointer shrink-0">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5 mb-0.5 sm:mb-1 text-slate-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M9 3h6m-5 0v3h4V3m-5 3l-2 3v10a2 2 0 002 2h6a2 2 0 002-2V9l-2-3" />
                                </svg>
                                <span class="text-[9px] sm:text-[10px] font-bold">Atomizer</span>
                            </button>

                            @foreach ($categories as $cat)
                                <button type="button" onclick="filterByCategory('{{ $cat->id }}', this)"
                                    class="pos-category-tab flex flex-col items-center justify-center w-12 h-12 sm:w-16 sm:h-16 rounded-xl border border-slate-200 bg-white text-slate-700 hover:border-slate-300 hover:bg-slate-50 shadow-2xs transition-all cursor-pointer shrink-0">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5 mb-0.5 sm:mb-1 text-slate-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                    </svg>
                                    <span
                                        class="text-[9px] sm:text-[10px] font-bold truncate max-w-[44px] sm:max-w-[56px]">{{ $cat->name }}</span>
                                </button>
                            @endforeach
                        </div>

                        <!-- Product Barcode / Name Search Input -->
                        <div class="relative w-full">
                            <input type="text" id="posSearchInput" oninput="filterPosCatalog(this.value)"
                                onkeypress="handleBarcodeEnter(event)"
                                placeholder="Search Product Name / SKU Code / Scan Barcode and hit Enter"
                                class="w-full h-8 sm:h-10 text-[11px] sm:text-xs pl-2.5 sm:pl-3.5 pr-8 sm:pr-9 rounded-lg border border-slate-200 bg-white placeholder:text-slate-400 text-slate-800 focus:outline-none focus:border-blue-500 transition-colors shadow-2xs"
                                autocomplete="off">
                            <div
                                class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                        </div>

                        <!-- Product Cards Grid (Populated dynamically from backend product data) -->
                        <div id="posProductCatalog"
                            class="grid grid-cols-2 sm:grid-cols-3 gap-2 sm:gap-3.5 max-h-[620px] overflow-y-auto pos-scroll pr-1">
                            @forelse($products as $p)
                                @php
                                    $hasVariants =
                                        ($p['product_type'] ?? 'single') === 'variant' && !empty($p['variants']);
                                @endphp
                                <div class="pos-product-item group bg-white rounded-xl border border-slate-200/90 shadow-2xs hover:shadow-md hover:border-blue-400 p-2 sm:p-3 transition-all cursor-pointer flex flex-col justify-between"
                                    data-id="{{ $p['id'] }}" data-name="{{ $p['name'] }}"
                                    data-sku="{{ $p['item_code'] }}" data-price="{{ $p['sales_price'] }}"
                                    data-stock="{{ $p['stock'] }}" data-category="{{ $p['category_id'] }}"
                                    @if ($hasVariants) onclick="openPosVariantModal({{ $p['id'] }})"
                                @else
                                    onclick="addProductToCart({{ $p['id'] }}, '{{ addslashes($p['name']) }}', {{ $p['sales_price'] }}, {{ $p['stock'] }}, '{{ $p['item_code'] }}')" @endif>
                                    <div>
                                        <div class="flex items-center justify-between mb-1.5 sm:mb-2">
                                            @if (!$hasVariants)
                                                <span
                                                    class="text-[9px] sm:text-[10px] font-bold {{ $p['stock'] > 5 ? 'text-emerald-700 bg-emerald-50' : 'text-amber-700 bg-amber-50' }} px-1.5 sm:px-2 py-0.5 rounded">
                                                    {{ $p['stock'] }} In Stock
                                                </span>
                                            @endif
                                            @if ($hasVariants)
                                                <span
                                                    class="text-[9px] sm:text-[10px] font-bold text-blue-700 bg-blue-50 px-1.5 sm:px-2 py-0.5 rounded">{{ count($p['variants']) }}
                                                    Sizes</span>
                                            @endif
                                        </div>
                                        <div
                                            class="h-16 sm:h-28 rounded-lg bg-slate-50 flex items-center justify-center p-1.5 sm:p-2 mb-1.5 sm:mb-2.5 overflow-hidden border border-slate-100">
                                            @if ($p['image'])
                                                <img src="{{ $p['image'] }}" alt="{{ $p['name'] }}"
                                                    class="h-full w-full object-contain">
                                            @else
                                                <div
                                                    class="w-12 h-10 sm:w-16 sm:h-14 rounded-md border border-blue-200 bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-[10px] sm:text-xs shadow-2xs">
                                                    {{ strtoupper(substr($p['name'], 0, 2)) }}
                                                </div>
                                            @endif
                                        </div>
                                        <h4 class="text-[11px] sm:text-xs font-bold text-slate-800 group-hover:text-blue-600 transition-colors line-clamp-1"
                                            title="{{ $p['name'] }}">{{ $p['name'] }}</h4>
                                        <p class="text-[9px] sm:text-[10px] text-slate-400 font-mono mt-0.5">SKU:
                                            {{ $p['item_code'] }}</p>
                                        @if ($hasVariants)
                                            <p class="text-[9px] sm:text-[10px] font-semibold text-emerald-700 mt-0.5 sm:mt-1 line-clamp-1">
                                                @foreach ($p['variants'] as $vIdx => $v)
                                                    {{ $vIdx > 0 ? ' · ' : '' }}{{ $v['size_name'] ?? 'Size' }}:
                                                    {{ (int) ($v['total_units'] ?? ($v['opening_stock'] ?? 0)) }}
                                                @endforeach
                                            </p>
                                        @endif
                                    </div>
                                    <div
                                        class="mt-1.5 sm:mt-2.5 pt-1.5 sm:pt-2 border-t border-slate-100 flex items-center justify-between">
                                        @if ($hasVariants)
                                            @php
                                                $vPrices = array_map(
                                                    fn($v) => (float) ($v['sales_price'] ?? $p['sales_price']),
                                                    $p['variants'],
                                                );
                                                $minP = min($vPrices);
                                                $maxP = max($vPrices);
                                            @endphp
                                            <span class="text-[11px] sm:text-xs font-extrabold text-slate-900">
                                                {{ $minP === $maxP ? 'Rs ' . number_format($minP, 2) : 'Rs ' . number_format($minP, 0) . ' - ' . number_format($maxP, 0) }}
                                            </span>
                                        @else
                                            <span class="text-xs font-extrabold text-slate-900">Rs
                                                {{ number_format($p['sales_price'], 2) }}</span>
                                        @endif
                                        <span
                                            class="text-[10px] text-blue-600 font-bold group-hover:underline">{{ $hasVariants ? 'Select Size' : '+ Add' }}</span>
                                    </div>
                                </div>
                            @empty
                                <div class="col-span-full py-16 text-center text-slate-400 text-xs">
                                    No products found in inventory.
                                </div>
                            @endforelse
                        </div>

                    </div>

                </div>

            </div>
        </main>
    </div>

    <!-- Modal 1: Payment Checkout Modal -->
    <div id="checkoutModal"
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs hidden">
        <div
            class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-md mx-4 overflow-hidden animate-in fade-in zoom-in-95 duration-150">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                <h3 class="text-base font-bold text-slate-900">Complete Payment</h3>
                <button type="button" onclick="closeCheckoutModal()"
                    class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 flex items-center justify-center transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="p-6 space-y-4 text-xs">
                <div class="bg-blue-50 border border-blue-100 p-4 rounded-xl flex items-center justify-between">
                    <div>
                        <span class="text-xs text-blue-700 font-semibold uppercase tracking-wider">Total Payable</span>
                        <div id="modalTotalPayable" class="text-2xl font-black text-blue-900 mt-0.5">Rs 0.00</div>
                    </div>
                    <div class="text-right">
                        <span class="text-[11px] text-blue-600 block">Items Count</span>
                        <span id="modalItemsCount" class="text-sm font-bold text-blue-900">0</span>
                    </div>
                </div>

                <div id="modalSplitPaymentBox"
                    class="hidden space-y-2.5 p-3 rounded-lg bg-slate-50 border border-slate-200">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-700">Split Payment Breakdown</span>
                        <span class="text-[11px] text-slate-500">Enter amounts per method</span>
                    </div>
                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Cash (Rs)</label>
                            <input type="number" id="splitCash" step="0.01" min="0" value="0"
                                oninput="syncSplitPaymentTotal()"
                                class="w-full h-9 px-2.5 text-xs rounded border border-slate-300 bg-white focus:outline-none focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">UPI / QR (Rs)</label>
                            <input type="number" id="splitUpi" step="0.01" min="0" value="0"
                                oninput="syncSplitPaymentTotal()"
                                class="w-full h-9 px-2.5 text-xs rounded border border-slate-300 bg-white focus:outline-none focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Card (Rs)</label>
                            <input type="number" id="splitCard" step="0.01" min="0" value="0"
                                oninput="syncSplitPaymentTotal()"
                                class="w-full h-9 px-2.5 text-xs rounded border border-slate-300 bg-white focus:outline-none focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Bank (Rs)</label>
                            <input type="number" id="splitBank" step="0.01" min="0" value="0"
                                oninput="syncSplitPaymentTotal()"
                                class="w-full h-9 px-2.5 text-xs rounded border border-slate-300 bg-white focus:outline-none focus:border-blue-500">
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Cash Tendered (Rs)</label>
                    <input type="number" id="modalCashTendered" oninput="calculateChangeAmount()" step="0.01"
                        class="w-full h-11 px-3.5 text-base font-bold rounded-lg border border-slate-300 focus:outline-none focus:border-blue-500 bg-white text-slate-900 shadow-2xs">
                </div>

                <div class="hidden p-3 bg-slate-50 rounded-lg border border-slate-200 items-center justify-between">
                    <span class="font-semibold text-slate-600">Change Return:</span>
                    <span id="modalChangeAmount" class="font-extrabold text-sm text-emerald-600">Rs 0.00</span>
                </div>

                <div id="modalGiftHamperBadge" class="hidden px-3 py-2 rounded-lg bg-amber-50 border border-amber-200 text-amber-800 text-xs font-bold flex items-center gap-2">
                    <span>Gift Hamper Selected</span>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Sale Note (Optional)</label>
                    <textarea id="modalSaleNotes" rows="2" placeholder="Notes for invoice receipt..."
                        class="w-full p-2.5 text-xs rounded-lg border border-slate-300 focus:outline-none focus:border-blue-500 bg-white"></textarea>
                </div>
            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-2.5">
                <button type="button" onclick="closeCheckoutModal()"
                    class="px-4 py-2.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold transition-colors">
                    Cancel
                </button>
                <button type="button" id="btnSubmitPayment" onclick="submitPosSale()"
                    class="inline-flex items-center gap-1.5 px-6 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold transition-all shadow hover:shadow-md cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Confirm & Generate Bill</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Modal 2: Success Bill Receipt Modal -->
    <div id="receiptModal"
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs hidden">
        <div
            class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-sm mx-4 overflow-hidden animate-in fade-in zoom-in-95 duration-150">
            <div class="bg-blue-600 text-white p-6 text-center">
                <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-2">
                    <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold">Payment Completed!</h3>
                <p id="receiptModalInvoice" class="text-blue-100 font-mono text-xs mt-0.5">POS-XXXXX</p>
            </div>

            <div class="p-6 space-y-2.5 text-xs">
                <div class="flex justify-between text-slate-600">
                    <span>Customer:</span>
                    <span id="receiptModalCustomer" class="font-bold text-slate-800">Walk In</span>
                </div>
                <div class="flex justify-between text-slate-600">
                    <span>Date & Time:</span>
                    <span id="receiptModalDate" class="font-medium text-slate-800">-</span>
                </div>
                <div class="flex justify-between text-slate-600">
                    <span>Payment Method:</span>
                    <span id="receiptModalMethod" class="font-bold text-slate-800 uppercase">CASH</span>
                </div>
                <div
                    class="flex justify-between text-slate-600 pt-2 border-t border-dashed border-slate-200 font-bold text-sm text-slate-900">
                    <span>Grand Total:</span>
                    <span id="receiptModalTotal" class="text-blue-600 font-extrabold">Rs 0.00</span>
                </div>
                <div class="flex justify-between text-slate-600">
                    <span>Cash Tendered:</span>
                    <span id="receiptModalPaid" class="font-medium text-slate-800">Rs 0.00</span>
                </div>
                <div class="hidden justify-between text-emerald-600 font-semibold">
                    <span>Change Returned:</span>
                    <span id="receiptModalChange">Rs 0.00</span>
                </div>
            </div>

            <div class="p-4 bg-slate-50 border-t border-slate-100 grid grid-cols-2 gap-3">
                <button type="button" id="btnReceiptPrint" onclick="printGeneratedReceipt()"
                    class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition-all shadow hover:shadow-md flex items-center justify-center gap-1.5 cursor-pointer text-xs">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    <span>Print Receipt</span>
                </button>
                <button type="button" onclick="shareReceiptWhatsApp()"
                    class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl transition-all shadow hover:shadow-md flex items-center justify-center gap-1.5 cursor-pointer text-xs">
                    <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.172.109-1.891-.125-.438-.141-1-.328-1.719-.641-3.031-1.313-5-4.375-5.156-4.578-.156-.203-1.234-1.641-1.234-3.125s.781-2.219 1.063-2.516c.281-.297.609-.375.813-.375.203 0 .406.016.578.016.188 0 .438-.078.688.516.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.109.203-.156.344-.313.516-.156.172-.328.391-.469.516-.156.156-.328.328-.141.641.188.313.844 1.391 1.813 2.25 1.25 1.109 2.297 1.453 2.609 1.609.313.156.5.125.688-.078.188-.203.797-.922 1.016-1.234.219-.313.438-.266.734-.156.297.109 1.891.891 2.219 1.047.328.156.547.234.625.375.078.141.078.813-.172 1.516z" />
                    </svg>
                    <span>Share WhatsApp</span>
                </button>
                <button type="button" onclick="closeReceiptModal()"
                    class="col-span-2 px-4 py-2.5 border border-slate-300 bg-white rounded-xl text-slate-700 font-semibold hover:bg-slate-100 transition-colors cursor-pointer text-xs">
                    New Bill
                </button>
            </div>
        </div>
    </div>

    <!-- Modal 3: Recent Bills Modal -->
    <div id="recentSalesModal"
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs hidden">
        <div
            class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-2xl mx-4 overflow-hidden animate-in fade-in zoom-in-95 duration-150">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                <h3 class="text-sm font-bold text-slate-900">Recent Invoices & Bills</h3>
                <button type="button" onclick="closeRecentSalesModal()" class="text-slate-400 hover:text-slate-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="p-6 max-h-[450px] overflow-y-auto pos-scroll">
                <table class="w-full text-xs text-left">
                    <thead>
                        <tr class="text-slate-400 uppercase text-[10px] border-b border-slate-200">
                            <th class="py-2">Invoice #</th>
                            <th class="py-2">Customer</th>
                            <th class="py-2">Date</th>
                            <th class="py-2 text-right">Amount</th>
                            <th class="py-2 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($recentSales as $sale)
                            <tr class="hover:bg-slate-50">
                                <td class="py-3 font-mono font-bold text-blue-600">{{ $sale->invoice_number }}</td>
                                <td class="py-3 font-medium text-slate-800">{{ $sale->customer_name }}</td>
                                <td class="py-3 text-slate-500">{{ $sale->sale_date->format('d M, h:i A') }}</td>
                                <td class="py-3 text-right font-bold text-slate-900">Rs
                                    {{ number_format($sale->grand_total, 2) }}</td>
                                <td class="py-3 text-center">
                                    <a href="{{ route('admin.pos.receipt', $sale->id) }}" target="_blank"
                                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded bg-blue-50 text-blue-600 hover:bg-blue-100 font-bold transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                        </svg>
                                        <span>Print</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-slate-400">No invoices generated yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- POS Interactive Script -->
    <script>
        const catalogProducts = {!! json_encode($products) !!};
        let cartItems = [];
        let currentSaleId = null;

        // Clock Update
        function updateLiveClock() {
            const el = document.getElementById('liveClock');
            if (el) {
                el.textContent = new Date().toLocaleTimeString('en-US', {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit'
                });
            }
        }
        setInterval(updateLiveClock, 1000);
        updateLiveClock();

        function isVariant100Ml(v) {
            if (!v) return false;
            return parseFloat(v.ml_per_unit || 0) === 100 || /\b100\s*ml\b/i.test(v.size_name || '');
        }

        function isProductGiftHamperEligible(p, variantIndex = null) {
            if (!p) return false;
            if (p.product_type === 'atomizer') return true;
            if (p.product_type === 'variant') {
                if (!Array.isArray(p.variants)) return false;
                if (variantIndex !== null && variantIndex !== undefined) {
                    return isVariant100Ml(p.variants[variantIndex]);
                }
                return p.variants.some(isVariant100Ml);
            }
            return parseFloat(p.ml_per_unit || 0) === 100 || /\b100\s*ml\b/i.test(p.name || '');
        }

        function onGiftHamperToggle(checkbox) {
            if (checkbox && checkbox.checked) {
                const hasDisallowed = cartItems.some(ci => {
                    if (ci.is_custom) return true;
                    const p = catalogProducts.find(item => item.id == ci.id);
                    return !isProductGiftHamperEligible(p, ci.variantIndex);
                });
                if (hasDisallowed) {
                    alert('Please remove non-100ml items from the cart before enabling Gift Hamper.');
                    checkbox.checked = false;
                    return;
                }
            }
            applyPosCatalogFilters();
            renderPosCart();
        }

        function openPosVariantModal(productId) {
            const p = catalogProducts.find(item => item.id === productId);
            if (!p || !Array.isArray(p.variants) || p.variants.length === 0) return;
            const isGiftHamper = document.getElementById('posGiftHamperCheckbox')?.checked || false;
            const modal = document.getElementById('posVariantModal');
            document.getElementById('posVariantModalTitle').textContent = p.name + ' — Select Size' + (isGiftHamper ? ' (100ml Only)' : '');
            const list = document.getElementById('posVariantModalList');
            list.innerHTML = '';
            p.variants.forEach((v, idx) => {
                if (isGiftHamper && !isVariant100Ml(v)) return;
                const vUnits = parseInt(v.total_units ?? v.opening_stock ?? 0);
                const vPrice = parseFloat(v.sales_price ?? p.sales_price);
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.disabled = vUnits < 1;
                btn.className =
                    'w-full flex items-center justify-between p-3 rounded-lg border text-xs transition-colors ' + (
                        vUnits > 0 ? 'border-slate-200 hover:border-blue-400 hover:bg-blue-50/50 cursor-pointer' :
                        'border-slate-100 bg-slate-50 text-slate-400 cursor-not-allowed');
                btn.innerHTML = `
                    <div class="text-left">
                        <span class="font-bold text-slate-800">${v.size_name || 'Size'}</span>
                        <span class="text-[11px] text-slate-400 block">SKU: ${v.item_code || p.item_code} · ${vUnits} in stock</span>
                    </div>
                    <span class="font-extrabold text-blue-600">Rs ${vPrice.toFixed(2)}</span>
                `;
                btn.onclick = () => {
                    addProductToCart(p.id, p.name + ' (' + (v.size_name || 'Size') + ')', vPrice, vUnits, v
                        .item_code || p.item_code, idx);
                    closePosVariantModal();
                };
                list.appendChild(btn);
            });
            modal.classList.remove('hidden');
        }

        function closePosVariantModal() {
            document.getElementById('posVariantModal').classList.add('hidden');
        }

        function addProductToCart(id, name, price, stock, sku, variantIndex = null) {
            const isGiftHamper = document.getElementById('posGiftHamperCheckbox')?.checked || false;
            if (isGiftHamper) {
                const prod = catalogProducts.find(item => item.id == id);
                if (!isProductGiftHamperEligible(prod, variantIndex)) {
                    alert('Only 100ml products and Atomizers can be added to a Gift Hamper.');
                    return;
                }
            }
            const cartKey = variantIndex !== null ? `${id}-${variantIndex}` : `${id}`;
            const existingItem = cartItems.find(item => item.cartKey === cartKey);
            if (existingItem) {
                if (existingItem.qty < stock) {
                    existingItem.qty += 1;
                } else {
                    alert('Maximum stock quantity reached for ' + name);
                    return;
                }
            } else {
                if (stock < 1) {
                    alert(name + ' is currently out of stock!');
                    return;
                }
                cartItems.push({
                    cartKey: cartKey,
                    id: id,
                    variantIndex: variantIndex,
                    name: name,
                    sku: sku,
                    price: parseFloat(price),
                    qty: 1,
                    stock: stock
                });
            }
            renderPosCart();
        }

        function updateCartQty(cartKey, change) {
            const item = cartItems.find(i => i.cartKey === String(cartKey));
            if (!item) return;

            item.qty += change;
            if (item.qty <= 0) {
                removeCartItem(cartKey);
                return;
            }
            if (item.qty > item.stock) {
                item.qty = item.stock;
                alert('Maximum available inventory stock reached (' + item.stock + ' items)');
            }
            renderPosCart();
        }

        function removeCartItem(cartKey) {
            cartItems = cartItems.filter(i => i.cartKey !== String(cartKey));
            renderPosCart();
        }

        function resetPosCart() {
            cartItems = [];
            document.getElementById('posOrderTax').value = '0';
            document.getElementById('posDiscountPercent').value = '0';
            selectedCouponId = null;
            selectedCouponData = null;
            const codeInput = document.getElementById('posCouponCodeInput');
            if (codeInput) codeInput.value = '';
            updateCouponTagStyles();
            const couponFeedback = document.getElementById('posCouponFeedback');
            if (couponFeedback) couponFeedback.classList.add('hidden');
            document.getElementById('posShippingCost').value = '0';
            renderPosCart();
        }

        function renderPosCart() {
            const tbody = document.getElementById('posCartTableBody');
            const emptyNotice = document.getElementById('posEmptyCartNotice');
            const payBtn = document.getElementById('posPayNowBtn');

            tbody.innerHTML = '';

            if (cartItems.length === 0) {
                emptyNotice.classList.remove('hidden');
                payBtn.disabled = true;
            } else {
                emptyNotice.classList.add('hidden');
                payBtn.disabled = false;

                // Apply atomizer discount only when paired with another non-atomizer product
                const productsArr = @json($products);
                const hasOtherProduct = cartItems.some(ci => {
                    const prod = productsArr.find(p => p.id == ci.product_id || p.id == ci.id);
                    return !prod || prod.product_type !== 'atomizer';
                });
                const isGiftHamper = document.getElementById('posGiftHamperCheckbox')?.checked || false;
                window.atomizerDiscountTotal = 0;
                cartItems.forEach(ci => {
                    const prod = productsArr.find(p => p.id == ci.product_id || p.id == ci.id);
                    if (prod && prod.product_type === 'atomizer') {
                        const base = parseFloat(prod.sales_price) || 0;
                        const disc = parseFloat(prod.discount) || 0;
                        if (isGiftHamper) {
                            ci.price = 0;
                        } else {
                            ci.price = base;
                            if (hasOtherProduct && disc > 0) {
                                window.atomizerDiscountTotal += (base * disc / 100) * (parseFloat(ci.qty) || 1);
                            }
                        }
                    }
                });

                cartItems.forEach((item, index) => {
                    const subtotal = item.price * item.qty;
                    const tr = document.createElement('tr');
                    tr.className = 'hover:bg-slate-50/80 transition-colors border-b border-slate-100 text-xs';
                    tr.innerHTML = `
                        <td class="py-3 px-4 text-center font-medium text-slate-500">${index + 1}</td>
                        <td class="py-3 px-4">
                            <div class="font-semibold text-slate-800">${item.name}</div>
                            <div class="text-[10px] text-slate-400 font-mono">SKU: ${item.sku}</div>
                        </td>
                        <td class="py-3 px-4 text-center">
                            <div class="inline-flex items-center border border-slate-200 rounded-md bg-white overflow-hidden shadow-2xs">
                                <button type="button" onclick="updateCartQty('${item.cartKey}', -1)" class="w-6 h-6 flex items-center justify-center hover:bg-slate-100 text-slate-600 font-bold transition-colors cursor-pointer">-</button>
                                <span class="w-8 text-center text-xs font-bold text-slate-800">${item.qty}</span>
                                <button type="button" onclick="updateCartQty('${item.cartKey}', 1)" class="w-6 h-6 flex items-center justify-center hover:bg-slate-100 text-slate-600 font-bold transition-colors cursor-pointer">+</button>
                            </div>
                        </td>
                        <td class="py-3 px-4 text-right font-semibold text-slate-700">Rs ${parseFloat(item.price).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</td>
                        <td class="py-3 px-4 text-right font-extrabold text-slate-900">Rs ${subtotal.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</td>
                        <td class="py-3 px-4 text-center">
                            <button type="button" onclick="removeCartItem('${item.cartKey}')" title="Remove item" class="p-1 rounded text-rose-500 hover:text-rose-700 hover:bg-rose-50 transition-colors cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </td>
                    `;
                    tbody.appendChild(tr);
                });
            }

            calculateCartTotals();
        }

        let selectedCouponId = null;
        let selectedCouponData = null;

        function clearPosCoupon() {
            selectedCouponId = null;
            selectedCouponData = null;
            document.getElementById('posDiscountPercent').value = '0';
            const codeInput = document.getElementById('posCouponCodeInput');
            if (codeInput) codeInput.value = '';
            showCouponFeedback('');
            updateCouponTagStyles();
            calculateCartTotals();
        }

        async function applyPosCouponCode() {
            const input = document.getElementById('posCouponCodeInput');
            const code = input ? input.value.trim().toUpperCase() : '';
            if (!code) {
                showCouponFeedback('Please enter a coupon code.');
                return;
            }
            const subtotal = cartItems.reduce((acc, item) => acc + (item.price * item.qty), 0);
            try {
                const res = await fetch("{{ route('admin.pos.apply-coupon') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ code, subtotal })
                });
                const data = await res.json();
                if (!res.ok || !data.valid) {
                    showCouponFeedback(data.message || 'Invalid coupon code.');
                    return;
                }
                selectedCouponId = data.coupon.id;
                selectedCouponData = data.coupon;
                document.getElementById('posDiscountPercent').value = data.coupon.type === 'percentage' ? data.coupon.discount : '0';
                showCouponFeedback('');
                updateCouponTagStyles();
                calculateCartTotals();
            } catch (e) {
                showCouponFeedback('Unable to validate coupon code.');
            }
        }

        function updateCouponTagStyles() {
            document.querySelectorAll('.pos-coupon-tag').forEach(btn => {
                const id = parseInt(btn.getAttribute('data-id'));
                if (selectedCouponId && id === selectedCouponId) {
                    btn.style.backgroundColor = '#2563eb';
                    btn.style.borderColor = '#2563eb';
                    btn.style.color = '#ffffff';
                } else {
                    btn.style.backgroundColor = '';
                    btn.style.borderColor = '';
                    btn.style.color = '';
                }
            });
        }

        function showCouponFeedback(msg) {
            const el = document.getElementById('posCouponFeedback');
            if (!el) return;
            if (msg) {
                el.textContent = msg;
                el.classList.remove('hidden');
            } else {
                el.textContent = '';
                el.classList.add('hidden');
            }
        }

        function togglePosCoupon(couponId) {
            const btn = document.getElementById('posCouponTag-' + couponId);
            if (!btn) return;

            if (selectedCouponId === couponId) {
                clearPosCoupon();
                return;
            }

            const subtotal = cartItems.reduce((acc, item) => acc + (item.price * item.qty), 0);
            const minPurchase = parseFloat(btn.getAttribute('data-min')) || 0;
            const maxAttr = btn.getAttribute('data-max');
            const maxPurchase = maxAttr !== '' && maxAttr !== null ? parseFloat(maxAttr) : null;
            const discountType = btn.getAttribute('data-type') || 'percentage';
            const discount = parseFloat(btn.getAttribute('data-discount')) || 0;

            if (subtotal < minPurchase) {
                showCouponFeedback('Minimum purchase of Rs ' + minPurchase.toFixed(2) + ' required for ' + btn.getAttribute(
                    'data-name'));
                return;
            }
            if (maxPurchase !== null && subtotal > maxPurchase) {
                showCouponFeedback('Maximum purchase of Rs ' + maxPurchase.toFixed(2) + ' exceeded for ' + btn.getAttribute(
                    'data-name'));
                return;
            }

            selectedCouponId = couponId;
            selectedCouponData = {
                id: couponId,
                name: btn.getAttribute('data-name'),
                type: discountType,
                discount: discount,
                min: minPurchase,
                max: maxPurchase
            };
            const codeInput = document.getElementById('posCouponCodeInput');
            if (codeInput) codeInput.value = '';
            document.getElementById('posDiscountPercent').value = discountType === 'percentage' ? discount : '0';
            showCouponFeedback('');
            updateCouponTagStyles();
            calculateCartTotals();
        }

        function calculateCartTotals() {
            let subtotal = cartItems.reduce((acc, item) => acc + (item.price * item.qty), 0);
            let couponFlatDiscount = 0;

            if (selectedCouponId && selectedCouponData) {
                const minPurchase = parseFloat(selectedCouponData.min) || 0;
                const maxPurchase = selectedCouponData.max !== '' && selectedCouponData.max !== null && selectedCouponData.max !== undefined
                    ? parseFloat(selectedCouponData.max)
                    : null;
                if (subtotal < minPurchase || (maxPurchase !== null && subtotal > maxPurchase)) {
                    selectedCouponId = null;
                    selectedCouponData = null;
                    document.getElementById('posDiscountPercent').value = '0';
                    updateCouponTagStyles();
                    showCouponFeedback(subtotal < minPurchase ?
                        'Coupon removed: subtotal below minimum Rs ' + minPurchase.toFixed(2) :
                        'Coupon removed: subtotal above maximum Rs ' + maxPurchase.toFixed(2));
                } else {
                    if ((selectedCouponData.type || 'percentage') === 'flat') {
                        couponFlatDiscount = Math.min(subtotal, parseFloat(selectedCouponData.discount) || 0);
                    }
                    showCouponFeedback('');
                }
            } else {
                showCouponFeedback('');
            }

            const taxPercent = parseFloat(document.getElementById('posOrderTax').value) || 0;
            const discountPercent = parseFloat(document.getElementById('posDiscountPercent').value) || 0;
            const shippingCost = parseFloat(document.getElementById('posShippingCost').value) || 0;

            const taxAmount = (subtotal * taxPercent) / 100;
            let discountAmount = (subtotal * discountPercent) / 100 + couponFlatDiscount + (window.atomizerDiscountTotal || 0);

            const offerSelect = document.getElementById('posOfferSelect');
            if (offerSelect && offerSelect.value) {
                const opt = offerSelect.options[offerSelect.selectedIndex];
                const buyQty = parseInt(opt.getAttribute('data-buy') || 0);
                const getQty = parseInt(opt.getAttribute('data-get') || 0);
                const targetProductId = opt.getAttribute('data-product') || '';

                const unitPrices = [];
                cartItems.forEach(item => {
                    if (targetProductId && String(item.id) !== String(targetProductId)) return;
                    for (let k = 0; k < item.qty; k++) {
                        unitPrices.push(parseFloat(item.price) || 0);
                    }
                });
                unitPrices.sort((a, b) => a - b);

                const groupSize = buyQty + getQty;
                const freeCount = groupSize > 0 ? Math.floor(unitPrices.length / groupSize) * getQty : 0;
                for (let i = 0; i < freeCount && i < unitPrices.length; i++) {
                    discountAmount += unitPrices[i];
                }
            }

            const grandTotal = Math.max(0, subtotal + taxAmount + shippingCost - discountAmount);

            document.getElementById('posTaxAmountDisplay').textContent = 'Rs ' + taxAmount.toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
            document.getElementById('posDiscountAmountDisplay').textContent = 'Rs ' + discountAmount.toLocaleString(
            'en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
            document.getElementById('posGrandTotalDisplay').textContent = 'Rs ' + grandTotal.toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });

            // Update Cart Summary Footer
            const summarySubtotal = document.getElementById('posCartSummarySubtotal');
            const summaryDiscount = document.getElementById('posCartSummaryDiscount');
            const summaryGrandTotal = document.getElementById('posCartSummaryGrandTotal');
            const summaryOffer = document.getElementById('posCartSummaryOffer');

            if (summarySubtotal) summarySubtotal.textContent = 'Rs ' + subtotal.toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
            if (summaryDiscount) summaryDiscount.textContent = '- Rs ' + discountAmount.toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
            if (summaryGrandTotal) summaryGrandTotal.textContent = 'Rs ' + grandTotal.toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
            if (summaryOffer) {
                if (selectedCouponId && selectedCouponData) {
                    const cName = selectedCouponData.name || '';
                    const cType = selectedCouponData.type || 'percentage';
                    const cDisc = selectedCouponData.discount || 0;
                    const cLabel = cType === 'flat' ? ('Rs ' + parseFloat(cDisc) + ' OFF') : (parseFloat(cDisc) + '% OFF');
                    summaryOffer.innerHTML =
                        '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-blue-50 border border-blue-200 text-blue-700 font-semibold">Coupon: ' +
                        cName + ' (' + cLabel + ') <button type="button" onclick="clearPosCoupon()" class="ml-1 text-blue-500 hover:text-rose-600 cursor-pointer font-bold">×</button></span>';
                } else {
                    summaryOffer.innerHTML = '<span class="text-slate-400">No coupon selected</span>';
                }
            }

            return {
                subtotal,
                taxAmount,
                discountAmount,
                grandTotal,
                taxPercent,
                discountPercent,
                shippingCost
            };
        }

        function shareReceiptWhatsApp() {
            const invoice = (document.getElementById('receiptModalInvoice')?.textContent || '').trim();
            const customer = (document.getElementById('receiptModalCustomer')?.textContent || 'Walk In Customer').trim();
            const date = (document.getElementById('receiptModalDate')?.textContent || '').trim();
            const method = (document.getElementById('receiptModalMethod')?.textContent || '').trim();
            const total = (document.getElementById('receiptModalTotal')?.textContent || '').trim();
            const mobileInput = document.getElementById('posCustomerMobileInput')?.value || '';
            let phone = mobileInput.replace(/\D/g, '');
            if (phone.length === 10) {
                phone = '91' + phone;
            }

            const cashTendered = (document.getElementById('receiptModalPaid')?.textContent || '').trim();
            const changeReturned = (document.getElementById('receiptModalChange')?.textContent || '').trim();

            const receiptItems = (window.lastReceiptData && Array.isArray(window.lastReceiptData.items) && window
                    .lastReceiptData.items.length > 0) ?
                window.lastReceiptData.items :
                (Array.isArray(window.lastReceiptItems) ? window.lastReceiptItems : []);

            let itemsText = '';
            if (receiptItems.length > 0) {
                itemsText = '\n*Items:*\n' + receiptItems.map((item, i) => {
                    const name = item.name || item.product_name || 'Item';
                    const qty = Number(item.qty || item.quantity || 1);
                    const price = Number(item.price || item.unit_price || 0);
                    return `${i + 1}. ${name} (${qty} x Rs ${price.toFixed(2)}) = Rs ${(qty * price).toFixed(2)}`;
                }).join('\n') + '\n';
            }

            const saleId = (typeof currentSaleId !== 'undefined' && currentSaleId)
                ? currentSaleId
                : (window.lastReceiptData?.id || window.lastReceiptData?.sale_id || null);

            const receiptUrl = saleId
                ? `\nReceipt: {{ url('/pos/receipt') }}/${saleId}`
                : '';

            const message = `*POS Receipt*\n` +
                `Invoice: ${invoice}\n` +
                `Customer: ${customer}\n` +
                `Date: ${date}\n` +
                `Payment: ${method}\n` +
                itemsText +
                `\n*Grand Total: ${total}*` +
                (cashTendered ? `\nCash Tendered: ${cashTendered}` : '') +
                (changeReturned ? `\nChange Returned: ${changeReturned}` : '') +
                receiptUrl +
                `\n\nThank you for shopping with us!`;

            const isMobile = /Android|iPhone|iPad|iPod/i.test(navigator.userAgent);
            const baseUrl = isMobile ? 'https://wa.me/' : 'https://web.whatsapp.com/send';
            const url = phone
                ? `${baseUrl}?phone=${phone}&text=${encodeURIComponent(message)}`
                : `${baseUrl}?text=${encodeURIComponent(message)}`;
            const win = window.open(url, 'whatsapp_window', 'noopener,noreferrer');
            if (!win) {
                const a = document.createElement('a');
                a.href = url;
                a.target = 'whatsapp_window';
                a.rel = 'noopener noreferrer';
                document.body.appendChild(a);
                a.click();
                a.remove();
            }
        }

        let activePosCategory = 'all';

        function applyPosCatalogFilters() {
            const lowerQuery = (document.getElementById('posSearchInput')?.value || '').toLowerCase().trim();
            const isGiftHamper = document.getElementById('posGiftHamperCheckbox')?.checked || false;
            const items = document.querySelectorAll('.pos-product-item');

            items.forEach(item => {
                const name = (item.getAttribute('data-name') || '').toLowerCase();
                const sku = (item.getAttribute('data-sku') || '').toLowerCase();
                const itemCat = item.getAttribute('data-category') || '';
                const itemId = item.getAttribute('data-id');
                const prod = catalogProducts.find(p => String(p.id) === String(itemId));

                const matchesQuery = !lowerQuery || name.includes(lowerQuery) || sku.includes(lowerQuery);
                const matchesCat = activePosCategory === 'all'
                    || (activePosCategory === 'atomizer' ? (prod && prod.product_type === 'atomizer') : itemCat === String(activePosCategory));
                const matchesHamper = !isGiftHamper || isProductGiftHamperEligible(prod);

                item.style.display = (matchesQuery && matchesCat && matchesHamper) ? '' : 'none';
            });
        }

        function filterPosCatalog(query) {
            applyPosCatalogFilters();
        }

        function handleBarcodeEnter(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const val = e.target.value.trim().toLowerCase();
                if (!val) return;

                const match = catalogProducts.find(p => p.item_code.toLowerCase() === val || p.name.toLowerCase() === val);
                if (match) {
                    addProductToCart(match.id, match.name, match.sales_price, match.stock, match.item_code);
                    e.target.value = '';
                    filterPosCatalog('');
                }
            }
        }

        function filterByCategory(catId, btn) {
            document.querySelectorAll('.pos-category-tab').forEach(t => {
                t.classList.remove('active', 'border-blue-600', 'bg-blue-50/50', 'text-blue-600');
                t.classList.add('border-slate-200', 'bg-white', 'text-slate-700');
            });
            btn.classList.add('active', 'border-blue-600', 'bg-blue-50/50', 'text-blue-600');
            btn.classList.remove('border-slate-200', 'bg-white', 'text-slate-700');

            activePosCategory = catId;
            applyPosCatalogFilters();
        }

        // Checkout & Billing Generation
        function openCheckoutModal() {
            const isGiftHamper = document.getElementById('posGiftHamperCheckbox')?.checked || false;
            const totalQty = cartItems.reduce((sum, i) => sum + (parseInt(i.qty, 10) || 0), 0);
            if (isGiftHamper && cartItems.length < 2 && totalQty < 2) {
                alert('Please select more than 1 product for a Gift Hamper.');
                return;
            }
            const hamperBadge = document.getElementById('modalGiftHamperBadge');
            if (hamperBadge) hamperBadge.classList.toggle('hidden', !isGiftHamper);
            if (cartItems.length === 0) return;
            const totals = calculateCartTotals();
            document.getElementById('modalTotalPayable').textContent = 'Rs ' + totals.grandTotal.toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
            document.getElementById('modalItemsCount').textContent = cartItems.reduce((acc, i) => acc + i.qty, 0);

            const cashInput = document.getElementById('modalCashTendered');
            const splitBox = document.getElementById('modalSplitPaymentBox');
            if (splitBox) splitBox.classList.add('hidden');

            if (isPosSplitActive) {
                const splitSum = getSplitPaymentDetails().reduce((acc, p) => acc + p.amount, 0);
                if (Math.abs(totals.grandTotal - splitSum) > 0.01) {
                    alert('Split payment total (Rs ' + splitSum.toFixed(2) + ') must equal Grand Total (Rs ' + totals
                        .grandTotal.toFixed(2) + ').');
                    return;
                }
                cashInput.readOnly = true;
                cashInput.value = splitSum.toFixed(2);
                calculateChangeAmount();
            } else {
                cashInput.readOnly = false;
                cashInput.value = totals.grandTotal.toFixed(2);
                calculateChangeAmount();
            }

            document.getElementById('checkoutModal').classList.remove('hidden');
        }

        function closeCheckoutModal() {
            document.getElementById('checkoutModal').classList.add('hidden');
        }

        let isPosSplitActive = false;

        function togglePosSplit() {
            isPosSplitActive = !isPosSplitActive;
            const box = document.getElementById('posInlineSplitBox');
            const btn = document.getElementById('posSplitToggleBtn');
            const select = document.getElementById('posPaymentMethod');
            const container = document.getElementById('posSplitRowsContainer');
            const totals = calculateCartTotals();

            if (isPosSplitActive) {
                box.classList.remove('hidden');
                btn.className =
                    'w-full h-9 px-3 rounded-lg border border-blue-600 bg-blue-600 text-white text-xs font-bold cursor-pointer';
                btn.textContent = 'Split Active (Click to Cancel)';
                select.classList.add('hidden');
                select.disabled = true;
                container.innerHTML = '';
                addPosSplitRow('cash', '');
                addPosSplitRow('upi', '');
            } else {
                box.classList.add('hidden');
                btn.className =
                    'h-9 px-3 rounded-lg border border-blue-200 bg-blue-50 text-blue-700 hover:bg-blue-100 text-xs font-bold cursor-pointer shrink-0';
                btn.textContent = 'Split';
                select.classList.remove('hidden');
                select.disabled = false;
                const payBtn = document.getElementById('posPayNowBtn');
                if (payBtn) payBtn.disabled = cartItems.length === 0;
            }
        }

        function addPosSplitRow(defaultMethod = 'card', defaultAmount = '') {
            const container = document.getElementById('posSplitRowsContainer');
            const count = container.querySelectorAll('.split-payment-row').length;
            if (count >= 4) return;

            const row = document.createElement('div');
            row.className = 'split-payment-row flex items-center gap-2 min-w-0';
            row.innerHTML = `
                <select class="split-method w-28 shrink-0 h-9 px-2 text-xs rounded-lg border border-slate-300 bg-white text-slate-800 focus:outline-none focus:border-blue-500">
                    <option value="cash" ${defaultMethod === 'cash' ? 'selected' : ''}>Cash</option>
                    <option value="upi" ${defaultMethod === 'upi' ? 'selected' : ''}>UPI / QR</option>
                    <option value="card" ${defaultMethod === 'card' ? 'selected' : ''}>Card</option>
                    <option value="bank" ${defaultMethod === 'bank' ? 'selected' : ''}>Bank</option>
                </select>
                <input type="number" step="0.01" min="0" value="${defaultAmount}" placeholder="Amount (Rs)" oninput="updateSplitSummary()" class="split-amount min-w-0 flex-1 h-9 px-2.5 text-xs font-semibold rounded-lg border border-slate-300 bg-white focus:outline-none focus:border-blue-500">
                ${count >= 2 ? '<button type="button" onclick="this.closest(\'.split-payment-row\').remove(); updateSplitSummary();" class="h-9 px-2 shrink-0 text-rose-500 hover:text-rose-700 text-sm font-bold cursor-pointer">✕</button>' : ''}
            `;
            container.appendChild(row);
            updateSplitSummary();
        }

        function updateSplitSummary() {
            const container = document.getElementById('posSplitRowsContainer');
            const addBtn = document.getElementById('posAddSplitRowBtn');
            const summary = document.getElementById('posSplitSummaryText');
            const count = container.querySelectorAll('.split-payment-row').length;
            if (addBtn) addBtn.classList.toggle('hidden', count >= 4);

            const totals = calculateCartTotals();
            const sum = getSplitPaymentDetails().reduce((acc, p) => acc + p.amount, 0);
            const rem = totals.grandTotal - sum;
            if (summary) {
                summary.textContent = 'Split Total: Rs ' + sum.toFixed(2) + (Math.abs(rem) > 0.01 ? ' | Remaining: Rs ' +
                    rem.toFixed(2) : ' ✓');
                summary.className = Math.abs(rem) > 0.01 ? 'text-[11px] font-semibold text-amber-600' :
                    'text-[11px] font-semibold text-emerald-600';
            }
            const payBtn = document.getElementById('posPayNowBtn');
            if (payBtn && isPosSplitActive) {
                payBtn.disabled = cartItems.length === 0 || (Math.abs(rem) > 0.01);
            }
        }

        function getSplitPaymentDetails() {
            const rows = document.querySelectorAll('#posSplitRowsContainer .split-payment-row');
            const list = [];
            rows.forEach(r => {
                const method = r.querySelector('.split-method').value;
                const amount = parseFloat(r.querySelector('.split-amount').value) || 0;
                if (amount > 0) list.push({
                    method,
                    amount
                });
            });
            return list;
        }

        function calculateChangeAmount() {
            const totals = calculateCartTotals();
            const tendered = parseFloat(document.getElementById('modalCashTendered').value) || 0;
            const change = Math.max(0, tendered - totals.grandTotal);
            document.getElementById('modalChangeAmount').textContent = 'Rs ' + change.toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        async function submitPosSale() {
            const isGiftHamper = document.getElementById('posGiftHamperCheckbox')?.checked || false;
            const totalQty = cartItems.reduce((sum, i) => sum + (parseInt(i.qty, 10) || 0), 0);
            if (isGiftHamper && cartItems.length < 2 && totalQty < 2) {
                alert('Please select more than 1 perfume for a Gift Hamper.');
                return;
            }

            const btn = document.getElementById('btnSubmitPayment');
            btn.disabled = true;
            btn.innerHTML = '<span>Processing...</span>';

            const totals = calculateCartTotals();
            const payload = {
                customer_id: (document.getElementById('posCustomerSelect').value === 'online' ? null : (document.getElementById('posCustomerSelect').value || null)),
                customer_type: (document.getElementById('posCustomerSelect').value === 'online' ? 'online' : 'walk_in'),
                customer_name: document.getElementById('posCustomerNameInput')?.value?.trim() || null,
                customer_mobile: document.getElementById('posCustomerMobileInput')?.value?.trim() || null,
                sales_person_id: document.getElementById('posSalesPersonSelect') ? (document.getElementById(
                    'posSalesPersonSelect').value || null) : null,
                offer_id: document.getElementById('posOfferSelect') ? (document.getElementById('posOfferSelect')
                    .value || null) : null,
                payment_method: isPosSplitActive ? 'split' : (document.getElementById('posPaymentMethod').value ||
                    'cash'),
                payment_details: isPosSplitActive ? getSplitPaymentDetails() : null,
                tax_rate: totals.taxPercent,
                discount_rate: totals.discountPercent,
                coupon_id: selectedCouponId,
                shipping_cost: totals.shippingCost,
                paid_amount: parseFloat(document.getElementById('modalCashTendered').value) || totals.grandTotal,
                notes: document.getElementById('modalSaleNotes').value || null,
                is_gift_hamper: isGiftHamper ? 1 : 0,
                carry_bag_id: document.getElementById('posCarryBagSelect')?.value || null,
                carry_bag_qty: parseFloat(document.getElementById('posCarryBagQty')?.value) || 0,
                items: cartItems.map(i => i.is_custom ? ({
                    is_custom: 1,
                    custom_name: i.name,
                    custom_price: i.price,
                    quantity: i.qty,
                    solvent_id: i.solvent_id || null,
                    solvent_ml: i.solvent_ml || 0,
                    essences: i.essences || [],
                    bulk_items: i.bulk_items || []
                }) : ({
                    product_id: i.id,
                    variant_index: i.variantIndex,
                    quantity: i.qty
                }))
            };

            try {
                const res = await fetch("{{ route('admin.pos.store') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                            'content')
                    },
                    body: JSON.stringify(payload)
                });

                const resData = await res.json();
                if (!resData.success) {
                    alert(resData.message || 'Error processing transaction');
                    btn.disabled = false;
                    btn.innerHTML = '<span>Confirm & Generate Bill</span>';
                    return;
                }

                currentSaleId = resData.data.sale_id;

                // Update catalog stocks in DOM
                cartItems.forEach(cartItem => {
                    const catalogItem = catalogProducts.find(p => p.id === cartItem.id);
                    if (catalogItem) {
                        catalogItem.stock -= cartItem.qty;
                        const productCard = document.querySelector(
                            `.pos-product-item[data-id="${cartItem.id}"]`);
                        if (productCard) {
                            productCard.setAttribute('data-stock', catalogItem.stock);
                            const badge = productCard.querySelector('span');
                            if (badge) badge.textContent = `${catalogItem.stock} In Stock`;
                        }
                    }
                });

                // Display success receipt modal
                closeCheckoutModal();
                showSuccessReceiptModal(resData.data);
                resetPosCart();
            } catch (err) {
                console.error(err);
                alert('Network or server error while completing checkout');
            } finally {
                btn.disabled = false;
                btn.innerHTML = `
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>Confirm & Generate Bill</span>
                `;
            }
        }

        function showSuccessReceiptModal(data) {
            window.lastReceiptData = data;
            window.lastReceiptItems = (typeof cart !== 'undefined' && Array.isArray(cart)) ? cart.map(i => ({
                ...i
            })) : [];
            document.getElementById('receiptModalInvoice').textContent = data.invoice_number;
            const custTypeSel = document.getElementById('posCustomerSelect')?.value;
            document.getElementById('receiptModalCustomer').textContent = (custTypeSel === 'online' && (!data.customer_name || data.customer_name === 'Walk In Customer')) ? 'Online Customer' : data.customer_name;
            document.getElementById('receiptModalDate').textContent = data.date;
            document.getElementById('receiptModalMethod').textContent = data.payment_method;
            document.getElementById('receiptModalTotal').textContent = 'Rs ' + parseFloat(data.grand_total).toLocaleString(
                'en-US', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            document.getElementById('receiptModalPaid').textContent = 'Rs ' + parseFloat(data.paid_amount).toLocaleString(
                'en-US', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            document.getElementById('receiptModalChange').textContent = 'Rs ' + parseFloat(data.change_amount)
                .toLocaleString('en-US', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });

            document.getElementById('receiptModal').classList.remove('hidden');
        }

        function closeReceiptModal() {
            document.getElementById('receiptModal').classList.add('hidden');
        }

        function printGeneratedReceipt() {
            if (!currentSaleId) return;
            const printWindow = window.open(`/pos/receipt/${currentSaleId}?autoprint=1`, '_blank',
                'width=450,height=650');
        }

        function openRecentSalesModal() {
            document.getElementById('recentSalesModal').classList.remove('hidden');
        }

        function closeRecentSalesModal() {
            document.getElementById('recentSalesModal').classList.add('hidden');
        }

        // Close modals on clicking background
        ['checkoutModal', 'recentSalesModal'].forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                el.addEventListener('click', function(e) {
                    if (e.target === this) {
                        this.classList.add('hidden');
                    }
                });
            }
        });
    </script>
    <!-- Variant Size Picker Modal -->
    <div id="posVariantModal"
        class="fixed inset-0 z-50 hidden bg-slate-900/40 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-xl max-w-sm w-full border border-slate-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900" id="posVariantModalTitle">Select Size</h3>
                <button type="button" onclick="closePosVariantModal()"
                    class="text-slate-400 hover:text-slate-600 text-base cursor-pointer">✕</button>
            </div>
            <div id="posVariantModalList" class="p-4 space-y-2"></div>
        </div>
    </div>

    <script>
        let posCustSearchTimer = null;
        function searchPosCustomers(q) {
            const box = document.getElementById('posCustomerSearchResults');
            if (!q || q.trim().length < 1) {
                box.classList.add('hidden');
                box.innerHTML = '';
                return;
            }
            clearTimeout(posCustSearchTimer);
            posCustSearchTimer = setTimeout(() => {
                fetch(`{{ route('admin.pos-customers.search') }}?q=${encodeURIComponent(q.trim())}`)
                    .then(r => r.json())
                    .then(rows => {
                        if (!rows.length) {
                            box.innerHTML = '<div class="px-3 py-2 text-xs text-slate-400">No matching customer found</div>';
                        } else {
                            box.innerHTML = rows.map(c => `
                                <button type="button" onclick="selectPosCustomer('${(c.name || '').replace(/'/g, "\\'")}', '${(c.mobile || '').replace(/'/g, "\\'")}')"
                                    class="w-full text-left px-3 py-2 hover:bg-blue-50 flex items-center justify-between text-xs cursor-pointer">
                                    <span class="font-semibold text-slate-800">${c.name || ''}</span>
                                    <span class="text-slate-500">${c.mobile || '-'}</span>
                                </button>
                            `).join('');
                        }
                        box.classList.remove('hidden');
                    });
            }, 200);
        }

        function selectPosCustomer(name, mobile) {
            document.getElementById('posCustomerNameInput').value = name || '';
            document.getElementById('posCustomerMobileInput').value = mobile || '';
            document.getElementById('posCustomerSearchInput').value = '';
            document.getElementById('posCustomerSearchResults').classList.add('hidden');
        }

        document.addEventListener('click', function (e) {
            const box = document.getElementById('posCustomerSearchResults');
            const inp = document.getElementById('posCustomerSearchInput');
            if (box && inp && !box.contains(e.target) && e.target !== inp) {
                box.classList.add('hidden');
            }
        });
    </script>
    <!-- Custom Perfume Modal -->
    <div id="customPerfumeModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full border border-slate-200 overflow-hidden max-h-[90vh] flex flex-col">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900">Create Custom Perfume</h3>
                    <p class="text-[11px] text-slate-500">For this POS bill only — will not be saved in Products.</p>
                </div>
                <button type="button" onclick="closeCustomPerfumeModal()" class="text-slate-400 hover:text-slate-600 text-base cursor-pointer">✕</button>
            </div>

            <div class="p-5 overflow-y-auto space-y-4 text-xs">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1"><span class="text-rose-500">*</span> Price (Rs)</label>
                        <input type="number" id="cpPrice" min="0" step="0.01" placeholder="e.g. 999" class="w-full h-9 px-3 rounded-lg border border-slate-300 focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Qty</label>
                        <input type="number" id="cpQty" min="1" step="1" value="1" class="w-full h-9 px-3 rounded-lg border border-slate-300 focus:outline-none focus:border-blue-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Total ML</label>
                        <select id="cpTotalMl" onchange="updateCustomMlSummary()" class="w-full h-9 px-3 rounded-lg border border-slate-300 bg-white focus:outline-none focus:border-blue-500">
                            <option value="">Select Total ML...</option>
                            @foreach($customProducts ?? [] as $cp)
                                <option value="{{ $cp->ml_per_unit }}" data-id="{{ $cp->id }}">{{ rtrim(rtrim(number_format((float) $cp->ml_per_unit, 2), '0'), '.') }} ML ({{ $cp->name }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Solvent (from Bulk)</label>
                        <select id="cpSolventId" class="w-full h-9 px-3 rounded-lg border border-slate-300 bg-white focus:outline-none focus:border-blue-500">
                            <option value="">Select Solvent...</option>
                            @foreach($bulkSolvents ?? [] as $sol)
                                <option value="{{ $sol->id }}">{{ $sol->name }} ({{ number_format((float)($bulkRemainingMap[$sol->id] ?? 0), 0) }} {{ $sol->unit?->short_name ?? 'ml' }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Solvent ML</label>
                        <input type="number" id="cpSolventMl" min="0" step="0.01" placeholder="e.g. 50" oninput="updateCustomMlSummary()" class="w-full h-9 px-3 rounded-lg border border-slate-300 bg-white focus:outline-none focus:border-blue-500">
                    </div>
                </div>

                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <label class="font-bold text-slate-800">Essences (Multiple)</label>
                        <div class="flex items-center gap-3">
                            <span id="cpMlSummary" class="text-[11px] font-bold text-blue-700 bg-blue-50 px-2.5 py-0.5 rounded-full">Used: 0 ml</span>
                            <button type="button" onclick="addCustomEssenceRow()" class="px-2.5 py-1 rounded-md bg-blue-50 hover:bg-blue-100 text-blue-700 text-[11px] font-bold cursor-pointer">+ Add Essence</button>
                        </div>
                    </div>
                    <div id="cpEssencesContainer" class="space-y-2"></div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Note (Optional)</label>
                    <textarea id="cpNote" rows="2" placeholder="Add a note for this custom perfume..."
                        class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 bg-white text-slate-700 focus:outline-none focus:border-blue-500"></textarea>
                </div>
            </div>

            <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" onclick="closeCustomPerfumeModal()" class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100 cursor-pointer">Cancel</button>
                <button type="button" onclick="addCustomPerfumeToCart()" class="px-5 py-2 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold cursor-pointer">Add to Cart</button>
            </div>
        </div>
    </div>

    <script>
        const cpEssencesData = @json($bulkEssences ?? []);
        const cpRemainingMap = @json($bulkRemainingMap ?? []);
        const cpCustomProductsData = @json($customProducts ?? []);

        function openCustomPerfumeModal() {
            document.getElementById('cpPrice').value = '';
            document.getElementById('cpQty').value = '1';
            document.getElementById('cpTotalMl').value = '';
            document.getElementById('cpSolventId').value = '';
            document.getElementById('cpSolventMl').value = '';
            document.getElementById('cpEssencesContainer').innerHTML = '';
            document.getElementById('cpNote').value = '';
            addCustomEssenceRow();
            updateCustomMlSummary();
            document.getElementById('customPerfumeModal').classList.remove('hidden');
        }

        function closeCustomPerfumeModal() {
            document.getElementById('customPerfumeModal').classList.add('hidden');
        }

        function addCustomEssenceRow() {
            const container = document.getElementById('cpEssencesContainer');
            const row = document.createElement('div');
            row.className = 'cp-essence-row flex items-center gap-2';
            const opts = cpEssencesData.map(e => {
                const avail = Number(cpRemainingMap[e.id] || 0).toLocaleString();
                const unit = e.unit && e.unit.short_name ? e.unit.short_name : 'ml';
                return `<option value="${e.id}">${e.name} (${avail} ${unit})</option>`;
            }).join('');
            row.innerHTML = `
                <select class="cp-ess-select flex-1 h-9 px-3 rounded-lg border border-slate-300 bg-white focus:outline-none focus:border-blue-500">
                    <option value="">Select Essence...</option>
                    ${opts}
                </select>
                <input type="number" min="0" step="0.01" placeholder="ML" oninput="updateCustomMlSummary()" class="cp-ess-ml w-24 h-9 px-3 rounded-lg border border-slate-300 bg-white focus:outline-none focus:border-blue-500">
                <button type="button" onclick="this.parentElement.remove(); updateCustomMlSummary();" class="w-8 h-9 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 font-bold cursor-pointer">×</button>
            `;
            container.appendChild(row);
        }

        function updateCustomMlSummary() {
            const totalMl = parseFloat(document.getElementById('cpTotalMl').value) || 0;
            const solventMl = parseFloat(document.getElementById('cpSolventMl').value) || 0;
            let essMl = 0;
            document.querySelectorAll('.cp-ess-ml').forEach(inp => essMl += parseFloat(inp.value) || 0);
            const used = solventMl + essMl;
            const badge = document.getElementById('cpMlSummary');
            badge.textContent = totalMl > 0 ? `Used: ${used} / ${totalMl} ml` : `Used: ${used} ml`;
        }

        function addCustomPerfumeToCart() {
            const price = parseFloat(document.getElementById('cpPrice').value);
            const qty = Math.max(1, parseInt(document.getElementById('cpQty').value, 10) || 1);

            if (isNaN(price) || price < 0) {
                alert('Please enter a valid price.');
                return;
            }

            const solventId = document.getElementById('cpSolventId').value || null;
            const solventMl = parseFloat(document.getElementById('cpSolventMl').value) || 0;

            const essences = [];
            document.querySelectorAll('.cp-essence-row').forEach(row => {
                const eId = row.querySelector('.cp-ess-select').value;
                const eMl = parseFloat(row.querySelector('.cp-ess-ml').value) || 0;
                if (eId && eMl > 0) essences.push({ bulk_id: eId, ml: eMl });
            });

            const cpSelect = document.getElementById('cpTotalMl');
            const selectedCpOpt = cpSelect ? cpSelect.options[cpSelect.selectedIndex] : null;
            const customProductId = selectedCpOpt ? selectedCpOpt.dataset.id : null;
            const matchedCustomProduct = customProductId
                ? cpCustomProductsData.find(p => String(p.id) === String(customProductId))
                : null;
            const name = (matchedCustomProduct && matchedCustomProduct.name) ? matchedCustomProduct.name : 'Custom Perfume';
            const bulkItems = (matchedCustomProduct && Array.isArray(matchedCustomProduct.bulk_items))
                ? matchedCustomProduct.bulk_items
                    .map(bi => ({ bulk_id: bi.bulk_product_id, qty: parseFloat(bi.qty) || 0 }))
                    .filter(bi => bi.bulk_id && bi.qty > 0)
                : [];

            cartItems.push({
                cartKey: 'custom_' + Date.now() + '_' + Math.floor(Math.random() * 1000),
                id: null,
                variantIndex: null,
                name: name,
                sku: 'CUSTOM',
                price: price,
                qty: qty,
                maxStock: 999999,
                is_custom: true,
                solvent_id: solventId,
                solvent_ml: solventMl,
                essences: essences,
                bulk_items: bulkItems
            });

            const noteVal = document.getElementById('cpNote').value.trim();
            if (noteVal) {
                const saleNotesEl = document.getElementById('modalSaleNotes');
                if (saleNotesEl) {
                    saleNotesEl.value = saleNotesEl.value.trim()
                        ? saleNotesEl.value.trim() + '\n' + name + ': ' + noteVal
                        : noteVal;
                }
            }

            closeCustomPerfumeModal();
            renderPosCart();
        }
    </script>
</body>

</html>
