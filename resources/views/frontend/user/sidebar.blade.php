@php
    $currentRoute = request()->route()->getName();
@endphp

<div class="bg-white rounded-lg shadow-sm border border-gray-100 p-4 sticky top-6">
    <!-- User Profile Summary -->
    <div class="flex items-center gap-3 mb-6 p-2">
        <div class="w-12 h-12 bg-primary-100 text-primary-700 rounded-full flex items-center justify-center font-bold text-lg flex-shrink-0 uppercase">
            {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
        </div>
        <div>
            <h3 class="font-bold text-gray-900 leading-tight">{{ Auth::user()->name ?? 'User' }}</h3>
            <p class="text-xs text-gray-500">{{ Auth::user()->email ?? '' }}</p>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="space-y-1">
        <a href="{{ route('user.dashboard') }}" class="flex items-center justify-between px-4 py-2.5 text-sm font-medium rounded-md transition {{ $currentRoute == 'user.dashboard' ? 'bg-primary-50 text-primary-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <div class="flex items-center gap-3">
                <svg class="w-5 h-5 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                <span>Dashboard</span>
            </div>
        </a>

        <a href="{{ route('user.orders') }}" class="flex items-center justify-between px-4 py-2.5 text-sm font-medium rounded-md transition {{ $currentRoute == 'user.orders' ? 'bg-primary-50 text-primary-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <div class="flex items-center gap-3">
                <svg class="w-5 h-5 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                <span>My Orders</span>
            </div>
            <span class="bg-gray-100 text-gray-600 py-0.5 px-2 rounded-full text-xs">0</span>
        </a>

        <a href="{{ route('user.addresses') }}" class="flex items-center justify-between px-4 py-2.5 text-sm font-medium rounded-md transition {{ $currentRoute == 'user.addresses' ? 'bg-primary-50 text-primary-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <div class="flex items-center gap-3">
                <svg class="w-5 h-5 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                <span>Addresses</span>
            </div>
        </a>

        <a href="{{ route('user.profile') }}" class="flex items-center justify-between px-4 py-2.5 text-sm font-medium rounded-md transition {{ $currentRoute == 'user.profile' ? 'bg-primary-50 text-primary-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <div class="flex items-center gap-3">
                <svg class="w-5 h-5 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                <span>Profile</span>
            </div>
        </a>

        <a href="{{ route('user.wishlist') }}" class="flex items-center justify-between px-4 py-2.5 text-sm font-medium rounded-md transition {{ $currentRoute == 'user.wishlist' ? 'bg-primary-50 text-primary-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <div class="flex items-center gap-3">
                <svg class="w-5 h-5 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                <span>Wishlist</span>
            </div>
        </a>

        <div class="pt-4 mt-4 border-t border-gray-100">
            <form method="POST" action="{{ route('logout.submit') }}">
                @csrf
                <button type="submit" class="w-full flex items-center justify-between px-4 py-2.5 text-sm font-medium rounded-md transition text-red-600 hover:bg-red-50">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        <span>Logout</span>
                    </div>
                </button>
            </form>
        </div>
    </nav>
</div>
