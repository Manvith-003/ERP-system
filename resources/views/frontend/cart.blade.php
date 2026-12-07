@extends('frontend.layouts.app')

@section('content')
<div class="w-full px-4 md:px-8 py-10" x-data="cartPage()">
    <div class="max-w-7xl mx-auto w-full">
    
    <!-- Cart Header -->
    <div class="flex justify-between items-end mb-8">
        <div>
            <p class="text-primary-600 text-[11px] font-bold uppercase tracking-wider mb-1">Your Shopping Bag</p>
            <h1 class="text-3xl font-extrabold text-gray-900">Shopping Cart</h1>
        </div>
        <div class="text-gray-500 font-medium pb-1 text-sm">
            <span class="font-bold text-gray-900" x-text="$store.cart.totalItems"></span> items
        </div>
    </div>

    <!-- Empty Cart State -->
    <template x-if="$store.cart.items.length === 0">
        <div class="border border-dashed border-gray-300 rounded-2xl bg-gray-50/50 py-24 px-6 flex flex-col items-center justify-center text-center">
            <div class="w-20 h-20 bg-blue-50 rounded-full flex items-center justify-center mb-6">
                <svg class="w-8 h-8 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
            <h2 class="text-[28px] font-bold text-gray-900 mb-3">Your cart is empty</h2>
            <p class="text-gray-500 mb-8">Add products to your cart and they will appear here.</p>
            <a href="{{ route('shop') }}" class="inline-flex items-center justify-center px-8 py-3 border border-transparent text-[15px] font-semibold rounded-lg text-white bg-primary-600 hover:bg-primary-700 transition-colors shadow-sm">
                Start Shopping
            </a>
        </div>
    </template>

    <!-- Populated Cart State -->
    <template x-if="$store.cart.items.length > 0">
        <div class="flex flex-col lg:flex-row gap-8">
            
            <!-- Left Column: Items and Coupons -->
            <div class="w-full lg:w-2/3 flex flex-col gap-6">
                
                <!-- Cart Items Table -->
                <div class="border border-gray-200 rounded-2xl bg-white overflow-hidden shadow-[0_2px_10px_-4px_rgba(0,0,0,0.05)]">
                    <div class="overflow-x-auto">
                        <table class="w-full text-start border-collapse">
                            <thead>
                                <tr class="bg-gray-50/70 border-b border-gray-100 text-[13px] font-bold text-gray-700">
                                    <th class="py-4 px-6 rounded-ts-xl w-[45%] text-start">Product</th>
                                    <th class="py-4 px-4 text-center">Price</th>
                                    <th class="py-4 px-4 text-center">Quantity</th>
                                    <th class="py-4 px-4 text-center">Total</th>
                                    <th class="py-4 px-6 rounded-te-xl"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="(item, index) in $store.cart.items" :key="item.id">
                                    <tr class="border-b border-gray-100 last:border-b-0 hover:bg-gray-50/30 transition-colors">
                                        <td class="py-5 px-6">
                                            <div class="flex items-center gap-4">
                                                <div class="w-16 h-16 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0 border border-gray-200">
                                                    <img :src="item.image" :alt="item.name" class="w-full h-full object-cover">
                                                </div>
                                                <div>
                                                    <a href="#" class="text-[15px] font-bold text-gray-900 hover:text-primary-600 transition-colors" x-text="item.name"></a>
                                                    <div class="text-[12px] text-gray-400 mt-0.5" x-text="'SKU: ' + item.sku"></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-5 px-4 text-center">
                                            <span class="text-[14.5px] font-bold text-gray-900" x-text="formatMoney(item.price)"></span>
                                        </td>
                                        <td class="py-5 px-4">
                                            <div class="flex items-center justify-center">
                                                <div class="flex items-center border border-gray-200 rounded-lg bg-white h-9 shadow-sm">
                                                    <button @click="$store.cart.updateQty(index, -1)" class="w-8 h-full flex items-center justify-center text-gray-500 hover:text-gray-900 hover:bg-gray-50 transition-colors rounded-s-lg">-</button>
                                                    <div class="w-8 text-center text-[14px] font-medium text-gray-900" x-text="item.qty"></div>
                                                    <button @click="$store.cart.updateQty(index, 1)" class="w-8 h-full flex items-center justify-center text-gray-500 hover:text-gray-900 hover:bg-gray-50 transition-colors rounded-e-lg">+</button>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-5 px-4 text-center">
                                            <span class="text-[14.5px] font-bold text-gray-900" x-text="formatMoney(item.price * item.qty)"></span>
                                        </td>
                                        <td class="py-5 px-6 text-end">
                                            <button @click="$store.cart.removeItem(index)" class="w-8 h-8 flex items-center justify-center rounded-md text-red-400 hover:text-red-600 hover:bg-red-50 transition-colors bg-red-50/50 ms-auto">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="p-4 bg-white border-t border-gray-100 flex justify-between items-center">
                        <span class="text-[12px] text-gray-400 ps-2">Change quantity, then update your cart.</span>
                        <button class="text-[13px] font-semibold text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 hover:border-gray-300 px-4 py-2 rounded-lg transition-colors shadow-sm flex items-center gap-2">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            Update Cart
                        </button>
                    </div>
                </div>

                <!-- Available Coupons Box -->
                <div class="border border-gray-200 rounded-2xl bg-white p-6 shadow-[0_2px_10px_-4px_rgba(0,0,0,0.05)] relative overflow-hidden" x-show="availableCoupons.length > 0" x-cloak>
                    <div class="absolute top-6 end-6 text-emerald-400 bg-emerald-50 w-8 h-8 rounded-full flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                        </svg>
                    </div>
                    <h3 class="text-[16px] font-bold text-gray-900 mb-1">Available Coupons</h3>
                    <p class="text-[12px] text-gray-400 mb-5">Tap Apply to use an eligible offer.</p>
                    
                    <div class="flex flex-wrap gap-4">
                        <template x-for="coupon in availableCoupons" :key="coupon.code">
                            <div class="border border-dashed border-emerald-200 bg-emerald-50/30 rounded-xl p-3 flex items-center justify-between min-w-[220px] shadow-sm">
                                <div>
                                    <div class="font-bold text-[14px] text-emerald-700" x-text="coupon.code"></div>
                                    <div class="text-[11px] text-emerald-600/70 font-semibold" x-text="coupon.desc"></div>
                                </div>
                                <button @click="applyCoupon(coupon.code)" class="bg-primary-600 hover:bg-primary-700 text-white text-[12px] font-bold px-4 py-1.5 rounded-lg transition-colors shadow-sm ms-4">
                                    Apply
                                </button>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Right Column: Order Summary -->
            <div class="w-full lg:w-1/3">
                <div class="border border-gray-200 rounded-2xl bg-white p-6 shadow-[0_4px_20px_-8px_rgba(0,0,0,0.08)] sticky top-6">
                    <h2 class="text-2xl font-extrabold text-gray-900 mb-6">Order Summary</h2>
                    
                    <div class="space-y-3 pb-6 border-b border-gray-100">
                        <div class="flex justify-between text-[14px]">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-bold text-gray-900" x-text="formatMoney($store.cart.subtotal)"></span>
                        </div>
                        <div class="flex justify-between text-[14px]">
                            <span class="text-gray-600">Coupon Discount</span>
                            <span class="font-bold" :class="$store.cart.discount > 0 ? 'text-emerald-500' : 'text-gray-900'" x-text="$store.cart.discount > 0 ? '-' + formatMoney($store.cart.discount) : formatMoney(0)"></span>
                        </div>
                        <div class="flex justify-between text-[14px]">
                            <span class="text-gray-600">Shipping</span>
                            <span class="font-bold text-gray-900">Free</span>
                        </div>
                        <div class="flex justify-between text-[14px]">
                            <span class="text-gray-600">Tax / GST</span>
                            <span class="font-bold text-gray-900" x-text="formatMoney(0)"></span>
                        </div>
                    </div>
                    
                    <div class="py-5 flex justify-between items-center border-b border-gray-100 mb-6">
                        <span class="text-[15px] font-bold text-gray-900">Estimated Total</span>
                        <span class="text-2xl font-extrabold text-primary-600" x-text="formatMoney($store.cart.total)"></span>
                    </div>

                    <!-- Applied Coupon Banner -->
                    <template x-if="$store.cart.appliedCoupon">
                        <div class="mb-5 bg-emerald-50 border border-dashed border-emerald-200 rounded-xl p-3 flex justify-between items-center">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                                </svg>
                                <div>
                                    <div class="text-[10px] uppercase font-bold text-emerald-600 tracking-wider">Applied Coupon</div>
                                    <div class="font-bold text-[14px] text-emerald-700 leading-tight" x-text="$store.cart.appliedCoupon.code"></div>
                                </div>
                            </div>
                            <button @click="$store.cart.removeCoupon()" class="text-red-400 hover:text-red-600 text-[11px] font-bold flex items-center gap-1 transition-colors">
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                Remove
                            </button>
                        </div>
                    </template>

                    <!-- Manual Coupon Entry -->
                    <div class="mb-5">
                        <label class="block text-[13px] font-bold text-gray-700 mb-2">Coupon Code</label>
                        <div class="flex gap-2">
                            <input type="text" x-model="manualCouponCode" placeholder="Enter coupon" class="flex-1 w-full px-4 py-2.5 bg-white border border-gray-200 rounded-lg outline-none focus:border-primary-600 focus:ring-1 focus:ring-primary-600 transition-colors text-sm placeholder-gray-400">
                            <button @click="applyCoupon(manualCouponCode)" class="px-5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-[13px] font-bold rounded-lg transition-colors border border-gray-200">
                                Apply
                            </button>
                        </div>
                        <div x-show="couponError" class="mt-2 text-xs text-red-500 font-medium" x-text="couponError" style="display: none;"></div>
                    </div>

                    <a href="{{ route('checkout') }}" class="w-full flex items-center justify-center gap-2 px-8 py-3.5 border border-transparent text-[14px] font-bold rounded-lg text-white bg-primary-600 hover:bg-primary-700 transition-colors shadow-sm mb-4">
                        Proceed to Checkout
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                    
                    <div class="flex justify-center items-center gap-1.5 text-gray-400 text-[12px] font-medium">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        Secure checkout
                    </div>
                </div>
            </div>
            
        </div>
    </template>

    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('cartPage', () => ({
        availableCoupons: [
            @if(isset($coupons))
            @foreach($coupons as $coupon)
            { code: '{{ $coupon->code }}', desc: '{{ $coupon->type === 'percentage' ? rtrim(rtrim($coupon->value, '0'), '.') . '% OFF' : '₹' . rtrim(rtrim($coupon->value, '0'), '.') . ' OFF' }}', discountType: '{{ $coupon->type === 'percentage' ? 'percent' : 'fixed' }}', discountValue: {{ rtrim(rtrim($coupon->value, '0'), '.') }} }{{ $loop->last ? '' : ',' }}
            @endforeach
            @endif
        ],
        manualCouponCode: '',
        couponError: '',

        applyCoupon(code) {
            if (!code) return;
            this.couponError = '';
            const coupon = this.availableCoupons.find(c => c.code === code.toUpperCase());
            if (coupon) {
                Alpine.store('cart').applyCoupon(coupon);
                this.manualCouponCode = '';
            } else {
                this.couponError = 'Invalid coupon code';
            }
        },

        formatMoney(amount) {
            return new Intl.NumberFormat('en-IN', {
                style: 'currency',
                currency: 'INR'
            }).format(amount);
        }
    }));
});
</script>
@endsection
