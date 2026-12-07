@extends('frontend.layouts.app')
@section('title', 'User Dashboard')

@section('content')
<div class="bg-[#F4F8FB] py-8 px-4 md:px-8">
    <div class="max-w-7xl mx-auto">
        <div>
            <h5 class="text-primary-600 font-bold text-xs tracking-wider uppercase mb-2">My Account</h5>
            <h1 class="text-3xl font-bold text-gray-900">Hello, {{ explode(' ', Auth::user()->name ?? 'User')[0] }}</h1>
            <p class="text-gray-500 mt-2 text-sm">Manage orders, invoices, addresses and account information.</p>
        </div>
    </div>
</div>

<div class="bg-[#F9FAFB] py-10 min-h-screen px-4 md:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar -->
            <div class="w-full lg:w-72 flex-shrink-0">
                @include('frontend.user.sidebar')
            </div>

            <!-- Main Content -->
            <div class="flex-1">
                <div class="mb-6">
                    <h2 class="text-xl font-bold text-gray-900">Account Dashboard</h2>
                    <p class="text-sm text-gray-500 mt-1">Here is a quick look at your shopping activity.</p>
                </div>

                <!-- Stats Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                    <div class="bg-white rounded-lg p-5 border border-gray-100 shadow-sm flex items-center gap-4">
                        <div class="w-12 h-12 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 mb-1">Total Orders</p>
                            <h4 class="text-lg font-bold text-gray-900 leading-none">{{ $totalOrders }}</h4>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg p-5 border border-gray-100 shadow-sm flex items-center gap-4">
                        <div class="w-12 h-12 rounded-lg bg-green-50 text-green-600 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 mb-1">Total Spent</p>
                            <h4 class="text-lg font-bold text-gray-900 leading-none">₹{{ number_format($totalSpent, 2) }}</h4>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg p-5 border border-gray-100 shadow-sm flex items-center gap-4">
                        <div class="w-12 h-12 rounded-lg bg-yellow-50 text-yellow-600 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 mb-1">Active Orders</p>
                            <h4 class="text-lg font-bold text-gray-900 leading-none">{{ $activeOrders }}</h4>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg p-5 border border-gray-100 shadow-sm flex items-center gap-4">
                        <div class="w-12 h-12 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 mb-1">Delivered</p>
                            <h4 class="text-lg font-bold text-gray-900 leading-none">{{ $deliveredOrders }}</h4>
                        </div>
                    </div>
                </div>

                <!-- Recent Orders -->
                <div class="bg-white rounded-lg border border-gray-100 shadow-sm">
                    <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Recent Orders</h3>
                            <p class="text-sm text-gray-500">Your latest purchases and current status.</p>
                        </div>
                        <a href="{{ route('user.orders') }}" class="text-sm font-medium text-primary-600 hover:text-primary-700">View All</a>
                    </div>
                    
                    <div class="overflow-x-auto">
                        @if($recentOrders->count() > 0)
                            <table class="w-full text-left text-sm text-gray-500">
                                <thead class="text-xs text-gray-700 bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3">Order Number</th>
                                        <th scope="col" class="px-6 py-3">Date</th>
                                        <th scope="col" class="px-6 py-3">Status</th>
                                        <th scope="col" class="px-6 py-3">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentOrders as $order)
                                    <tr class="bg-white border-b hover:bg-gray-50">
                                        <td class="px-6 py-4 font-medium text-gray-900"><a href="{{ route('track-order.index') }}?order_number={{ $order->order_number }}&mobile_number={{ Auth::user()->mobile }}" class="hover:underline text-primary-600">{{ $order->order_number }}</a></td>
                                        <td class="px-6 py-4">{{ $order->created_at->format('M d, Y') }}</td>
                                        <td class="px-6 py-4">
                                            <span class="px-2 py-1 rounded text-[11px] font-bold uppercase tracking-wider
                                                {{ $order->status === 'delivered' ? 'bg-green-100 text-green-700' : 
                                                  ($order->status === 'cancelled' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                                                {{ $order->status }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 font-bold text-gray-900">₹{{ number_format($order->total_amount, 2) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <div class="p-12 text-center">
                                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-blue-50 text-primary-600 mb-4">
                                    <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                </div>
                                <h4 class="text-lg font-bold text-gray-900 mb-2">No orders yet</h4>
                                <p class="text-gray-500 text-sm mb-6">Products you order will appear here.</p>
                                <a href="{{ url('/shop') }}" class="inline-block bg-primary-600 text-white font-medium px-6 py-2.5 rounded-md hover:bg-primary-700 transition">Start Shopping</a>
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
