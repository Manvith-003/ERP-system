@extends('frontend.layouts.app')

@section('content')
<div class="bg-gray-50/50 min-h-screen pb-16" x-data="checkoutPage()">
    <!-- Header Area -->
    <div class="bg-white border-b border-gray-100 py-6 mb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <div>
                <p class="text-primary-600 text-[11px] font-bold uppercase tracking-wider mb-1">Secure Checkout</p>
                <h1 class="text-[26px] font-extrabold text-gray-900 leading-tight">Complete Your Order</h1>
            </div>
            
            <!-- Breadcrumbs -->
            <div class="flex items-center gap-3 text-[12px] font-semibold text-gray-400">
                <a href="{{ route('cart') }}" class="flex items-center gap-1.5 hover:text-primary-600 transition-colors">
                    <svg class="w-3.5 h-3.5 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    Cart
                </a>
                <svg class="w-3 h-3 text-gray-300 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                <div class="flex items-center gap-1.5 text-primary-600 bg-blue-50 px-2 py-1 rounded-md">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                    Checkout
                </div>
                <svg class="w-3 h-3 text-gray-300 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                <div class="flex items-center gap-1.5 text-gray-400 opacity-70">
                    <svg class="w-3.5 h-3.5 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Complete
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <form action="{{ route('checkout.process') }}" method="POST" class="flex flex-col lg:flex-row gap-8">
            @csrf
            
            <!-- Left Column: Forms -->
            <div class="w-full lg:w-2/3 flex flex-col gap-6">
                
                @if(isset($coupons) && $coupons->isNotEmpty())
                <!-- Available Coupons -->
                <div class="border border-gray-200 rounded-xl bg-white p-5 shadow-sm relative overflow-hidden flex justify-between items-center gap-6">
                    <div class="flex-1">
                        <h3 class="text-[14px] font-bold text-gray-900 mb-0.5">Available Coupons</h3>
                        <p class="text-[12px] text-gray-400">Save more before placing your order.</p>
                    </div>
                    
                    <div class="flex gap-4 overflow-x-auto">
                        @foreach($coupons as $coupon)
                        <div class="border border-dashed border-emerald-200 bg-emerald-50/30 rounded-lg p-2.5 flex items-center justify-between min-w-[180px]">
                            <div>
                                <div class="font-bold text-[13px] text-emerald-700">{{ $coupon->code }}</div>
                                <div class="text-[10px] text-emerald-600/70 font-semibold">{{ $coupon->type === 'percentage' ? rtrim(rtrim($coupon->value, '0'), '.') . '% OFF' : '₹' . rtrim(rtrim($coupon->value, '0'), '.') . ' OFF' }}</div>
                            </div>
                            <button type="button" @click="$store.cart.applyCoupon({code: '{{ $coupon->code }}'})" class="bg-primary-600 hover:bg-primary-700 text-white text-[11px] font-bold px-3 py-1.5 rounded transition-colors ms-4">
                                Apply
                            </button>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                @guest
                <!-- Account -->
                <div class="border border-gray-200 rounded-xl bg-white p-5 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-blue-50 text-blue-500 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-[14px] font-bold text-gray-900 mb-0.5">Login or create an account</h3>
                            <p class="text-[12px] text-gray-400">Access saved details and track your orders more easily.</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('user.login') }}" class="px-5 py-2 text-[13px] font-bold text-primary-600 border border-primary-600 hover:bg-blue-50 rounded-md transition-colors">
                            Login
                        </a>
                        <a href="{{ route('user.register') }}" class="px-5 py-2 text-[13px] font-bold text-white bg-primary-600 hover:bg-primary-700 rounded-md transition-colors shadow-sm">
                            Create Account
                        </a>
                    </div>
                </div>
                @endguest

                <!-- Delivery Address -->
                <div class="border border-gray-200 rounded-xl bg-white p-6 shadow-sm">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-8 h-8 bg-blue-50 text-blue-500 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-[16px] font-bold text-gray-900">Delivery Address</h3>
                            <p class="text-[12px] text-gray-400">Enter your delivery area; shipping updates automatically after discounts.</p>
                        </div>
                    </div>
                    
                    @if ($errors->any())
                        <div class="mb-4 bg-red-50 text-red-600 p-4 rounded-lg text-sm">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>- {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @guest
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                        <div>
                            <label class="block text-[11px] font-bold text-gray-700 mb-1.5">First Name <span class="text-red-500">*</span></label>
                            <input type="text" name="guest_first_name" required class="w-full px-3 py-2.5 bg-white border border-gray-200 rounded-md outline-none focus:border-primary-600 focus:ring-1 focus:ring-primary-600 transition-colors text-[13px]">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-700 mb-1.5">Last Name <span class="text-red-500">*</span></label>
                            <input type="text" name="guest_last_name" required class="w-full px-3 py-2.5 bg-white border border-gray-200 rounded-md outline-none focus:border-primary-600 focus:ring-1 focus:ring-primary-600 transition-colors text-[13px]">
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                        <div>
                            <label class="block text-[11px] font-bold text-gray-700 mb-1.5">Email Address <span class="text-red-500">*</span></label>
                            <input type="email" name="guest_email" required class="w-full px-3 py-2.5 bg-white border border-gray-200 rounded-md outline-none focus:border-primary-600 focus:ring-1 focus:ring-primary-600 transition-colors text-[13px]">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-700 mb-1.5">Mobile Number <span class="text-red-500">*</span></label>
                            <input type="text" name="guest_phone" class="w-full px-3 py-2.5 bg-white border border-gray-200 rounded-md outline-none focus:border-primary-600 focus:ring-1 focus:ring-primary-600 transition-colors text-[13px]">
                        </div>
                    </div>
                    @endguest
                    
                    <div class="mb-5">
                        <label class="block text-[11px] font-bold text-gray-700 mb-1.5">House / Flat / Street / Area <span class="text-red-500">*</span></label>
                        <input type="text" name="shipping_address[street]" value="{{ old('shipping_address.street', $defaultAddress->address ?? '') }}" required class="w-full px-3 py-2.5 bg-white border border-gray-200 rounded-md outline-none focus:border-primary-600 focus:ring-1 focus:ring-primary-600 transition-colors text-[13px]">
                    </div>
                    
                    <div class="mb-5">
                        <label class="block text-[11px] font-bold text-gray-700 mb-1.5">Landmark</label>
                        <input type="text" name="shipping_address[landmark]" value="{{ old('shipping_address.landmark', $defaultAddress->landmark ?? '') }}" class="w-full px-3 py-2.5 bg-white border border-gray-200 rounded-md outline-none focus:border-primary-600 focus:ring-1 focus:ring-primary-600 transition-colors text-[13px]">
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                        <div>
                            <label class="block text-[11px] font-bold text-gray-700 mb-1.5">PIN Code <span class="text-red-500">*</span></label>
                            <input type="text" name="shipping_address[pincode]" value="{{ old('shipping_address.pincode', $defaultAddress->pin_code ?? '') }}" required class="w-full px-3 py-2.5 bg-white border border-gray-200 rounded-md outline-none focus:border-primary-600 focus:ring-1 focus:ring-primary-600 transition-colors text-[13px]">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-700 mb-1.5">City <span class="text-red-500">*</span></label>
                            <input type="text" name="shipping_address[city]" value="{{ old('shipping_address.city', $defaultAddress->city ?? '') }}" required class="w-full px-3 py-2.5 bg-white border border-gray-200 rounded-md outline-none focus:border-primary-600 focus:ring-1 focus:ring-primary-600 transition-colors text-[13px]">
                        </div>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="border border-gray-200 rounded-xl bg-white p-6 shadow-sm">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-8 h-8 bg-blue-50 text-blue-500 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-[16px] font-bold text-gray-900">Payment Method</h3>
                            <p class="text-[12px] text-gray-400">COD charge and prepaid discount update automatically.</p>
                        </div>
                    </div>
                    
                    <div class="space-y-3">
                        <label class="flex items-start gap-4 p-4 border border-blue-200 bg-blue-50/50 rounded-lg cursor-pointer transition-colors">
                            <div class="mt-1 relative flex items-center justify-center">
                                <input type="radio" name="payment_method" value="cod" class="peer appearance-none w-4 h-4 border-2 border-gray-300 rounded-full checked:border-primary-600 checked:bg-primary-600 transition-colors" checked>
                                <div class="w-1.5 h-1.5 bg-white rounded-full absolute pointer-events-none"></div>
                            </div>
                            <div>
                                <div class="flex items-center gap-2 mb-1">
                                    <div class="w-6 h-6 bg-orange-100 text-orange-500 rounded flex items-center justify-center text-[10px]">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                    </div>
                                    <span class="text-[14px] font-bold text-gray-900">Cash on Delivery</span>
                                </div>
                                <p class="text-[11px] text-gray-500">Pay on delivery.</p>
                            </div>
                        </label>
                        
                        <label class="flex items-start gap-4 p-4 border border-gray-200 hover:border-gray-300 rounded-lg cursor-pointer transition-colors">
                            <div class="mt-1 relative flex items-center justify-center">
                                <input type="radio" name="payment_method" value="bank" class="peer appearance-none w-4 h-4 border-2 border-gray-300 rounded-full checked:border-primary-600 checked:bg-primary-600 transition-colors">
                                <div class="w-1.5 h-1.5 bg-white rounded-full absolute pointer-events-none opacity-0 peer-checked:opacity-100 transition-opacity"></div>
                            </div>
                            <div>
                                <div class="flex items-center gap-2 mb-1">
                                    <div class="w-6 h-6 bg-blue-100 text-blue-500 rounded flex items-center justify-center text-[10px]">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>
                                    </div>
                                    <span class="text-[14px] font-bold text-gray-900">Bank Transfer</span>
                                </div>
                                <p class="text-[11px] text-gray-500">Manual prepaid payment.</p>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Order Note -->
                <div class="border border-gray-200 rounded-xl bg-white p-6 shadow-sm mb-6">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-8 h-8 bg-blue-50 text-blue-500 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-[16px] font-bold text-gray-900">Order Note</h3>
                            <p class="text-[12px] text-gray-400">Optional packing or delivery instructions.</p>
                        </div>
                    </div>
                    <textarea name="order_notes" rows="3" placeholder="Example: Please call before delivery" class="w-full px-3 py-2.5 bg-white border border-gray-200 rounded-md outline-none focus:border-primary-600 focus:ring-1 focus:ring-primary-600 transition-colors text-[13px] resize-y"></textarea>
                </div>
            </div>

            <!-- Right Column: Order Summary (Sticky) -->
            <div class="w-full lg:w-1/3 relative">
                <div class="border border-gray-200 rounded-2xl bg-white p-6 shadow-[0_4px_20px_-8px_rgba(0,0,0,0.08)] sticky top-6">
                    
                    <!-- Items -->
                    <div class="mb-5 space-y-4 max-h-[300px] overflow-y-auto pe-2">
                        <template x-for="item in $store.cart.items" :key="item.id">
                            <div class="flex gap-4 items-center">
                                <div class="w-12 h-12 bg-gray-100 rounded-lg overflow-hidden border border-gray-200 flex-shrink-0 relative">
                                    <img :src="item.image" :alt="item.name" class="w-full h-full object-cover">
                                    <span class="absolute -top-2 -right-2 rtl:right-auto rtl:-left-2 bg-gray-800 text-white text-[10px] font-bold w-5 h-5 rounded-full flex items-center justify-center shadow-sm" x-text="item.qty"></span>
                                </div>
                                <div class="flex-1">
                                    <div class="text-[12px] font-bold text-gray-900 leading-snug mb-0.5" x-text="item.name"></div>
                                    <div class="text-[10px] text-gray-500" x-text="formatMoney(item.price) + ' each'"></div>
                                </div>
                                <div class="text-[13px] font-bold text-gray-900 text-end" x-text="formatMoney(item.price * item.qty)"></div>
                            </div>
                        </template>
                    </div>

                    <div class="border-t border-gray-100 pt-5 space-y-3 pb-5 border-b mb-5">
                        <div class="flex justify-between text-[13px]">
                            <span class="text-gray-500">Subtotal</span>
                            <span class="font-bold text-gray-900" x-text="formatMoney($store.cart.subtotal)"></span>
                        </div>
                        <div class="flex justify-between text-[13px]" x-show="$store.cart.discount > 0">
                            <span class="text-gray-500">Coupon Discount</span>
                            <span class="font-bold text-emerald-500" x-text="'-' + formatMoney($store.cart.discount)"></span>
                        </div>
                        <div class="flex justify-between text-[13px]">
                            <span class="text-gray-500">Shipping <span class="text-[10px] text-gray-400 italic">after discount</span></span>
                            <span class="font-bold text-emerald-500">FREE</span>
                        </div>
                        <div class="flex justify-between text-[13px]" style="display: none;">
                            <span class="text-gray-500">Tax / GST</span>
                            <span class="font-bold text-gray-900">₹0.00</span>
                        </div>
                    </div>
                    
                    <div class="flex justify-between items-center mb-6">
                        <span class="text-[16px] font-extrabold text-gray-900">Total</span>
                        <span class="text-[22px] font-extrabold text-primary-600" x-text="formatMoney($store.cart.total)"></span>
                    </div>

                    <label class="flex items-start gap-2 mb-6 cursor-pointer">
                        <input type="checkbox" required class="mt-0.5 w-3.5 h-3.5 border-gray-300 rounded text-primary-600 focus:ring-primary-600">
                        <span class="text-[11px] text-gray-500 leading-tight">
                            I agree to the <a href="#" class="text-primary-600 hover:underline">Terms & Conditions</a> and store policies.
                        </span>
                    </label>

                    <button type="submit" class="w-full flex items-center justify-center gap-2 px-8 py-3.5 border border-transparent text-[14px] font-bold rounded-lg text-white bg-primary-600 hover:bg-primary-700 transition-colors shadow-sm mb-4">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        Place Order • <span x-text="formatMoney($store.cart.total)"></span>
                    </button>
                    
                    <div class="flex justify-center items-center gap-4 text-gray-400 text-[10px] font-semibold">
                        <div class="flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            Secure checkout
                        </div>
                        <div class="flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            Protected data
                        </div>
                    </div>
                </div>
            </div>
            
        </form>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('checkoutPage', () => ({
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
