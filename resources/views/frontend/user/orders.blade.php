@extends('frontend.layouts.app')
@section('title', 'My Orders')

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
                <div class="mb-6 flex justify-between items-center">
                    <h2 class="text-xl font-bold text-gray-900">My Orders</h2>
                    <p class="text-sm text-gray-500 hidden sm:block">Track orders and print or download invoices.</p>
                </div>

                @if($orders->count() > 0)
                    <div class="bg-white rounded-lg border border-gray-100 shadow-sm overflow-hidden">
                        <div class="overflow-x-auto">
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
                                    @foreach($orders as $order)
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
                        </div>
                    </div>
                    <div class="mt-4">
                        {{ $orders->links() }}
                    </div>
                @else
                    <!-- Orders Empty State -->
                    <div class="bg-white rounded-lg border border-gray-100 shadow-sm p-12 text-center">
                        <p class="text-gray-500">No orders yet.</p>
                    </div>
                @endif
        </div>
    </div>
</div>
@endsection
