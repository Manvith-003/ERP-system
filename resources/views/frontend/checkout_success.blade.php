@extends('frontend.layouts.app')

@section('title', 'Order Successful')

@section('content')
<div class="bg-gray-50 min-h-[70vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl overflow-hidden text-center p-8">
        <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-green-100 mb-6">
            <svg class="h-10 w-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>
        
        <h2 class="text-3xl font-extrabold text-gray-900 mb-2">Order Confirmed!</h2>
        <p class="text-sm text-gray-500 mb-8">
            Thank you for your purchase. Your order number is <span class="font-bold text-gray-900">#{{ $order->order_number }}</span>.
            We've sent a confirmation email with your order details.
        </p>

        <div class="bg-gray-50 rounded-xl p-5 mb-8 text-left border border-gray-100">
            <h3 class="text-sm font-semibold text-gray-700 mb-3">Order Summary</h3>
            <div class="flex justify-between items-center mb-2">
                <span class="text-sm text-gray-500">Date</span>
                <span class="text-sm font-medium text-gray-900">{{ $order->created_at->format('M d, Y') }}</span>
            </div>
            <div class="flex justify-between items-center mb-2">
                <span class="text-sm text-gray-500">Total</span>
                <span class="text-sm font-medium text-gray-900">₹{{ number_format($order->total_amount ?? 0, 2) }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-sm text-gray-500">Payment</span>
                <span class="text-sm font-medium text-gray-900 uppercase">{{ $order->payment_method ?? 'COD' }}</span>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row gap-3">
            <a href="{{ route('shop') }}" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 transition-colors">
                Continue Shopping
            </a>
            @if(Auth::check())
            <a href="{{ route('user.orders') }}" class="w-full flex justify-center py-3 px-4 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 transition-colors">
                View Orders
            </a>
            @endif
        </div>
    </div>
</div>
@endsection
