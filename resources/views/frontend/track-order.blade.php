@extends("frontend.layouts.app")

@section('title', 'Track Order')

@section('content')
<div class="bg-gray-50 min-h-[60vh] py-12 px-4 sm:px-6 lg:px-8 flex items-center justify-center">
    <div class="max-w-3xl w-full bg-white p-8 md:p-12 rounded-2xl shadow-sm border border-gray-100">
        @if(isset($order))
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-blue-100 mb-6">
                    <svg class="h-10 w-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                
                <h2 class="text-3xl font-extrabold text-gray-900 mb-2">Order Found!</h2>
                <p class="text-sm text-gray-500 mb-8">
                    Here are the details for your order <span class="font-bold text-gray-900">#{{ $order->order_number }}</span>.
                </p>

                <div class="bg-gray-50 rounded-xl p-5 mb-8 text-left border border-gray-100">
                    <h3 class="text-sm font-semibold text-gray-700 mb-3">Order Summary</h3>
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-sm text-gray-500">Date</span>
                        <span class="text-sm font-medium text-gray-900">{{ $order->created_at->format('M d, Y') }}</span>
                    </div>
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-sm text-gray-500">Status</span>
                        <span class="text-sm font-medium text-gray-900 capitalize">{{ $order->status }}</span>
                    </div>
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-sm text-gray-500">Total</span>
                        <span class="text-sm font-medium text-gray-900">₹{{ number_format($order->total_amount ?? 0, 2) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500">Payment</span>
                        <span class="text-sm font-medium text-gray-900 capitalize">{{ $order->payment_status ?? 'pending' }}</span>
                    </div>
                    
                    @if($order->tracking_number)
                    <div class="mt-4 pt-4 border-t border-gray-200">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">Tracking Info</span>
                            <div class="text-right">
                                <span class="text-sm font-medium text-gray-900 block">{{ $order->courier_name ?? 'Courier' }} - {{ $order->tracking_number }}</span>
                                @if($order->tracking_url)
                                    <a href="{{ $order->tracking_url }}" target="_blank" class="text-sm font-semibold hover:underline" style="color: var(--theme-primary, {{ $settings['primary_color'] ?? '#0066cc' }})">Track Link <i class="fas fa-external-link-alt text-[10px]"></i></a>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <div class="flex justify-center mt-6">
                    <a href="{{ route('track-order.index') }}" class="font-semibold hover:underline text-sm" style="color: var(--theme-primary, {{ $settings['primary_color'] ?? '#0066cc' }})">Track Another Order</a>
                </div>
            </div>
        @else
            <h2 class="text-3xl font-bold text-[#0f172a] mb-2">Track Your Order</h2>
            <p class="text-gray-400 text-[14px] font-medium mb-8">Enter the order number and mobile number used during checkout.</p>
            
            @if(session('error'))
                <div class="bg-red-50 text-red-600 p-4 rounded-lg text-sm mb-6 font-medium">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('track-order.submit') }}" method="POST">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <!-- Order Number Field -->
                    <div>
                        <label class="block text-[13px] text-gray-700 font-bold mb-2">
                            Order Number
                        </label>
                        <input type="text" name="order_number" value="{{ old('order_number') }}" required 
                               placeholder="Enter Order Number"
                               class="w-full px-4 py-3 bg-white border border-gray-200 rounded-lg text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-gray-300 focus:border-gray-300 transition-colors">
                        @error('order_number')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- Mobile Number Field -->
                    <div>
                        <label class="block text-[13px] text-gray-700 font-bold mb-2">
                            Mobile Number
                        </label>
                        <input type="text" name="mobile_number" value="{{ old('mobile_number') }}" required 
                               placeholder="Your checkout mobile number"
                               class="w-full px-4 py-3 bg-white border border-gray-200 rounded-lg text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-gray-300 focus:border-gray-300 transition-colors">
                        @error('mobile_number')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <div>
                    <button type="submit" 
                            class="inline-flex items-center gap-2 py-3 px-6 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white transition-opacity hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2"
                            style="background-color: var(--theme-primary, {{ $settings['primary_color'] ?? '#0066cc' }})">
                        <i class="fas fa-search"></i> Track Order
                    </button>
                </div>
            </form>
        @endif
    </div>
</div>
@endsection
