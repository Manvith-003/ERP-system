<style>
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
        box-shadow: 0 4px 10px rgba(37, 99, 235, 0.35);
    }

    .sidebar-subitem.active svg {
        color: #ffffff !important;
    }
</style>

<!-- Mobile Menu Toggle Button -->
<button id="adminMobileMenuBtn" type="button" onclick="toggleAdminSidebar()" class="lg:hidden fixed top-3 left-3 z-30 p-2 rounded-lg bg-[#071322] text-white border border-slate-700/80 shadow-md hover:bg-slate-800 cursor-pointer" aria-label="Open Menu">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
    </svg>
</button>

<!-- Mobile Sidebar Backdrop -->
<div id="adminSidebarBackdrop" onclick="toggleAdminSidebar()" class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-xs hidden lg:hidden"></div>

<!-- Admin Sidebar Component -->
<aside id="adminSidebar" class="fixed inset-y-0 left-0 z-50 -translate-x-full lg:static lg:translate-x-0 w-64 min-h-screen bg-[#071322] border-r border-slate-800/80 flex flex-col shrink-0 select-none transition-transform duration-300">
    <!-- Brand Header -->
    <div class="h-16 px-6 flex items-center justify-between border-b border-slate-800/80">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 group">
            <img src="{{ asset('images/freshque-logo.png') }}" alt="FreshQue Perfumes" class="h-12 w-auto object-contain brightness-0 invert">
        </a>
        <button type="button" onclick="toggleAdminSidebar()" class="lg:hidden text-slate-400 hover:text-white p-1 cursor-pointer" aria-label="Close Menu">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <!-- Nav List -->
    <div class="flex-1 overflow-y-auto px-3 py-4 space-y-1 text-[13px] font-medium custom-scrollbar">
        @if(auth('store')->check())
            <!-- Store Sidebar: Dashboard, POS, Product Manager, Sales, Customers -->
            <a href="{{ route('store.dashboard') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('store.dashboard') ? 'active font-semibold' : '' }}">
                <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.pos') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.pos', 'admin.pos.*') ? 'active font-semibold' : '' }}">
                <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                <span>POS</span>
            </a>
            <a href="{{ route('admin.products.index') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.products*') ? 'active font-semibold' : '' }}">
                <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                <span>Product Manager</span>
            </a>
            <a href="{{ route('admin.sales.index') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.sales.*') ? 'active font-semibold' : '' }}">
                <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Sales</span>
            </a>
            <a href="{{ route('admin.pos-customers.index') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.pos-customers*') ? 'active font-semibold' : '' }}">
                <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span>Customers</span>
            </a>
            <a href="{{ route('store.stock') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('store.stock') ? 'active font-semibold' : '' }}">
                <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                <span>Stock</span>
            </a>
            <a href="{{ route('store.transferred-stock') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('store.transferred-stock*') ? 'active font-semibold' : '' }}">
                <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                <span>Transferred Stock</span>
            </a>
        @elseif(auth('admin')->check() && auth('admin')->id() !== 1)
            <!-- Staff Sidebar: Dashboard, Product, Stock, POS, Sales -->
            <a href="{{ route('admin.dashboard') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'active font-semibold' : '' }}">
                <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.products.index') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.products*') ? 'active font-semibold' : '' }}">
                <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                <span>Products</span>
            </a>
            <a href="{{ route('admin.stock') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.stock*') ? 'active font-semibold' : '' }}">
                <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                <span>Stock</span>
            </a>
            <a href="{{ route('admin.pos') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.pos', 'admin.pos.*') ? 'active font-semibold' : '' }}">
                <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                <span>POS</span>
            </a>
            <a href="{{ route('admin.sales.index') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.sales.*') ? 'active font-semibold' : '' }}">
                <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Sales</span>
            </a>
        @else

        <!-- 1. Dashboard -->
        <a href="{{ route('admin.dashboard') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'active font-semibold' : '' }}">
            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            <span>Dashboard</span>
        </a>

        <!-- POS -->
        <a href="{{ route('admin.pos') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.pos', 'admin.pos.*') ? 'active font-semibold' : '' }}">
            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            <span>POS</span>
        </a>

        <!-- 2. Parties (Dropdown) -->
        @if(false)
        <div class="menu-item" data-menu="parties">
            <button type="button" class="sidebar-item menu-toggle w-full flex items-center justify-between px-3 py-2.5 rounded-xl">
                <div class="flex items-center gap-3">
                    <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span>Parties</span>
                </div>
                <svg class="chevron-icon h-4 w-4 transition-transform duration-200 {{ request()->routeIs('admin.parties.*') ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div class="submenu {{ request()->routeIs('admin.parties.*') ? '' : 'hidden' }} pl-7 pr-2 py-1 space-y-1">
                <a href="{{ route('admin.parties.customers') }}" class="sidebar-subitem flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('admin.parties.customers*') ? 'active' : '' }}">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span>Customers</span>
                </a>
                <a href="{{ route('admin.parties.suppliers') }}" class="sidebar-subitem flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('admin.parties.suppliers*') ? 'active' : '' }}">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    <span>Suppliers</span>
                </a>
            </div>
        </div>

        @endif
        <!-- 3. Product Manager (Dropdown) -->
        <div class="menu-item" data-menu="products">
            <button type="button" class="sidebar-item menu-toggle w-full flex items-center justify-between px-3 py-2.5 rounded-xl">
                <div class="flex items-center gap-3">
                    <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                    <span>Product Manager</span>
                </div>
                <svg class="chevron-icon h-4 w-4 transition-transform duration-200 {{ request()->routeIs('admin.products.*', 'admin.bulk-products.*', 'admin.inventory.*') ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div class="submenu {{ request()->routeIs('admin.products.*', 'admin.bulk-products.*', 'admin.inventory.*') ? '' : 'hidden' }} pl-7 pr-2 py-1 space-y-1">
                <a href="{{ route('admin.products.brands') }}" class="sidebar-subitem flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('admin.products.brands*') ? 'active' : '' }}">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    <span>Brands</span>
                </a>
                <a href="{{ route('admin.products.categories') }}" class="sidebar-subitem flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('admin.products.categories*') ? 'active' : '' }}">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                    <span>Categories</span>
                </a>
                <a href="{{ route('admin.products.index') }}" class="sidebar-subitem flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('admin.products.index*') ? 'active' : '' }}">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    <span>Products</span>
                </a>
                <a href="{{ route('admin.bulk-products.index') }}" class="sidebar-subitem flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('admin.bulk-products*') ? 'active' : '' }}">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    <span>Bulk Products</span>
                </a>
                {{-- Hidden: Print Barcode
                <a href="{{ route('admin.products.print-barcode') }}" class="sidebar-subitem flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('admin.products.print-barcode*') ? 'active' : '' }}">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                    <span>Print Barcode</span>
                </a>
                --}}
            </div>
        </div>

        <!-- 4. Sales -->
        <a href="{{ route('admin.sales.index') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.sales.*') ? 'active font-semibold' : '' }}">
            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            <span>Sales</span>
        </a>

        <!-- 4b. Performance -->
        <a href="{{ route('admin.performance') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.performance') ? 'active font-semibold' : '' }}">
            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
            </svg>
            <span>Performance</span>
        </a>

        <!-- 5. Purchases (Dropdown) -->
        <div class="menu-item" data-menu="purchases">
            <button type="button" class="sidebar-item menu-toggle w-full flex items-center justify-between px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.purchases*') || request()->routeIs('admin.purchase-return*') || request()->routeIs('admin.payment-out*') ? 'text-white' : '' }}">
                <div class="flex items-center gap-3">
                    <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    <span>Purchases</span>
                </div>
                <svg class="chevron-icon h-4 w-4 transition-transform duration-200 {{ request()->routeIs('admin.purchases*') || request()->routeIs('admin.purchase-return*') || request()->routeIs('admin.payment-out*') ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div class="submenu {{ request()->routeIs('admin.purchases*') || request()->routeIs('admin.purchase-return*') || request()->routeIs('admin.payment-out*') ? '' : 'hidden' }} pl-7 pr-2 py-1 space-y-1">
                <a href="{{ route('admin.purchases.index') }}" class="sidebar-subitem flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('admin.purchases*') ? 'active' : '' }}">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    <span>Purchases</span>
                </a>
                <a href="{{ route('admin.purchase-return.index') }}" class="sidebar-subitem flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('admin.purchase-return*') ? 'active' : '' }}">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 15v-1a4 4 0 00-4-4H8m0 0l3 3m-3-3l3-3m9 14V5a2 2 0 00-2-2H6a2 2 0 00-2 2v16l4-2 4 2 4-2 4 2z"/></svg>
                    <span>Purchase Return / Dr. Note</span>
                </a>
                <a href="{{ route('admin.purchases.payment-out') }}" class="sidebar-subitem flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('admin.purchases.payment-out*') ? 'active' : '' }}">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <span>Payment Out</span>
                </a>
            </div>
        </div>

        <!-- 6. Stock Transfer -->
        <a href="{{ route('admin.stock-transfer') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.stock-transfer*') ? 'active font-semibold' : '' }}">
            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
            </svg>
            <span>Stock Transfer</span>
        </a>

        <!-- 6b. Stock Overview -->
        <a href="{{ route('admin.stock') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.stock') ? 'active font-semibold' : '' }}">
            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
            </svg>
            <span>Stock</span>
        </a>

        <!-- 6d. IT Team -->
        <a href="{{ route('admin.it-team.index') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.it-team*') ? 'active font-semibold' : '' }}">
            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            <span>IT Team</span>
        </a>

        <!-- 7. Stock Adjustment -->    
        <a href="{{ route('admin.stock-adjustment') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.stock-adjustment*') ? 'active font-semibold' : '' }}">
            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
            </svg>
            <span>Stock Adjustment</span>
        </a>

        <!-- 8b. Offers -->
        <a href="{{ route('admin.offers.index') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.offers*') ? 'active font-semibold' : '' }}">
            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
            </svg>
            <span>Offers</span>
        </a>

        <!-- 8c. Coupons -->
        <a href="{{ route('admin.coupons.index') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.coupons*') ? 'active font-semibold' : '' }}">
            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
            </svg>
            <span>Coupons</span>
        </a>

        {{-- Hidden: Cash & Bank & Expenses
        <!-- 9. Cash & Bank -->
        <a href="#" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl">
            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
            <span>Cash & Bank</span>
        </a>

        <!-- 10. Expenses (Dropdown) -->
        <div class="menu-item" data-menu="expenses">
            <button type="button" class="sidebar-item menu-toggle w-full flex items-center justify-between px-3 py-2.5 rounded-xl">
                <div class="flex items-center gap-3">
                    <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span>Expenses</span>
                </div>
                <svg class="chevron-icon h-4 w-4 transition-transform duration-200 {{ request()->is('admin/expenses*') ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div class="submenu {{ request()->is('admin/expenses*') ? '' : 'hidden' }} pl-7 pr-2 py-1 space-y-1">
                <a href="{{ route('admin.expenses.index') }}" class="sidebar-subitem flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('admin.expenses.index') || request()->routeIs('admin.expenses.create') ? 'active' : '' }}">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    <span>Expenses</span>
                </a>
                <a href="{{ route('admin.expenses.categories') }}" class="sidebar-subitem flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('admin.expenses.categories') ? 'active' : '' }}">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    <span>Expenses categories</span>
                </a>
            </div>
        </div>
        --}}

        <!-- 11. Stores -->
        <a href="{{ route('admin.stores.index') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.stores*') ? 'active font-semibold' : '' }}">
            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            <span>Stores</span>
        </a>

        <a href="{{ route('admin.sales-persons.index') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.sales-persons*') ? 'active font-semibold' : '' }}">
            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            <span>Sales Persons</span>
        </a>

        <a href="{{ route('admin.pos-customers.index') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.pos-customers*') ? 'active' : '' }}">
            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span>Customers</span>
        </a>

        {{-- Hidden: Reports
        <!-- 12. Reports (Dropdown) -->
        <div class="menu-item" data-menu="reports">
            <button type="button" class="sidebar-item menu-toggle w-full flex items-center justify-between px-3 py-2.5 rounded-xl {{ request()->is('admin/reports*') ? 'text-white' : '' }}">
                <div class="flex items-center gap-3">
                    <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    <span>Reports</span>
                </div>
                <svg class="chevron-icon h-4 w-4 transition-transform duration-200 {{ request()->is('admin/reports*') ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div class="submenu {{ request()->is('admin/reports*') ? '' : 'hidden' }} pl-7 pr-2 py-1 space-y-1">
                <!-- 1. Payments -->
                <a href="#" class="sidebar-subitem flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->is('admin/reports/payments*') ? 'active' : '' }}">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <span>Payments</span>
                </a>
                <!-- 2. Stock Alert -->
                <a href="#" class="sidebar-subitem flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->is('admin/reports/stock-alert*') ? 'active' : '' }}">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span>Stock Alert</span>
                </a>
                <!-- 3. Sales Summary -->
                <a href="#" class="sidebar-subitem flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->is('admin/reports/sales-summary*') ? 'active' : '' }}">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    <span>Sales Summary</span>
                </a>
                <!-- 4. Stock Summary -->
                <a href="#" class="sidebar-subitem flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->is('admin/reports/stock-summary*') ? 'active' : '' }}">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    <span>Stock Summary</span>
                </a>
                <!-- 5. Rate List -->
                <a href="#" class="sidebar-subitem flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->is('admin/reports/rate-list*') ? 'active' : '' }}">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                    <span>Rate List</span>
                </a>
                <!-- 6. Product Sales Summary -->
                <a href="#" class="sidebar-subitem flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->is('admin/reports/product-sales-summary*') ? 'active' : '' }}">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    <span>Product Sales Summary</span>
                </a>
                <!-- 7. Users Reports -->
                <a href="#" class="sidebar-subitem flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->is('admin/reports/users*') ? 'active' : '' }}">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <span>Users Reports</span>
                </a>
                <!-- 8. Expense Reports -->
                <a href="#" class="sidebar-subitem flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->is('admin/reports/expenses*') ? 'active' : '' }}">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l4-2 4 2 4-2 4 2z"/></svg>
                    <span>Expense Reports</span>
                </a>
                <!-- 9. Profit & Loss -->
                <a href="#" class="sidebar-subitem flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->is('admin/reports/profit-loss*') ? 'active' : '' }}">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
                    <span>Profit & Loss</span>
                </a>
            </div>
        </div>
        --}}

        {{-- Hidden for now: Online Orders & HRM
        <!-- 13. Online Orders -->
        <a href="{{ route('admin.online-orders') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.online-orders*') ? 'active font-semibold' : '' }}">
            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            <span>Online Orders</span>
        </a>



        <!-- 15. HRM (Dropdown) -->
        <div class="menu-item" data-menu="hrm">
            <button type="button" class="sidebar-item menu-toggle w-full flex items-center justify-between px-3 py-2.5 rounded-xl">
                <div class="flex items-center gap-3">
                    <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <span>HRM</span>
                </div>
                <svg class="chevron-icon h-4 w-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div class="submenu hidden pl-7 pr-2 py-1 space-y-1">
                <a href="#" class="sidebar-subitem flex items-center gap-2.5 px-3 py-2 rounded-lg">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Attendance</span>
                </a>
                <a href="#" class="sidebar-subitem flex items-center gap-2.5 px-3 py-2 rounded-lg">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Payroll</span>
                </a>
            </div>
        </div>
        --}}

        <!-- 16. Settings -->
        <div class="menu-item" data-menu="settings">
            <button type="button" class="sidebar-item menu-toggle w-full flex items-center justify-between px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.settings*') ? 'text-white' : '' }}">
                <div class="flex items-center gap-3">
                    <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Settings</span>
                </div>
                <svg class="chevron-icon h-4 w-4 transition-transform duration-200 {{ request()->routeIs('admin.settings*') ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div class="submenu {{ request()->routeIs('admin.settings*') ? '' : 'hidden' }} pl-7 pr-2 py-1 space-y-1">
                <a href="{{ route('admin.settings.index') }}" class="sidebar-subitem flex items-center gap-2.5 px-3 py-2 rounded-lg {{ !request()->routeIs('admin.settings.frontend*') && request()->routeIs('admin.settings*') ? 'active' : '' }}">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                    <span>General Settings</span>
                </a>
                {{-- Hidden for now: Frontend Setup
                <a href="{{ Route::has('admin.settings.frontend') ? route('admin.settings.frontend') : url('/admin/settings/frontend') }}" class="sidebar-subitem flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('admin.settings.frontend*') ? 'active' : '' }}">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <span>Frontend Setup</span>
                </a>
                --}}
            </div>
        </div>


        @endif

        <!-- 18. Logout -->
        <form action="{{ route('admin.logout') }}" method="POST" class="pt-2">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-rose-400 hover:text-white hover:bg-rose-500/20 transition-all cursor-pointer">
                <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                <span>Logout</span>
            </button>
        </form>

    </div>
</aside>

<!-- Sidebar Dropdown Interaction Script -->
<script>
    function toggleAdminSidebar() {
        const sidebar = document.getElementById('adminSidebar');
        const backdrop = document.getElementById('adminSidebarBackdrop');
        if (!sidebar) return;
        const isClosed = sidebar.classList.contains('-translate-x-full');
        if (isClosed) {
            sidebar.classList.remove('-translate-x-full');
            if (backdrop) backdrop.classList.remove('hidden');
        } else {
            sidebar.classList.add('-translate-x-full');
            if (backdrop) backdrop.classList.add('hidden');
        }
    }

    function toggleAdminMenu(btn) {
        const menuItem = btn.closest('.menu-item');
        if (!menuItem) return;
        const submenu = menuItem.querySelector('.submenu');
        const chevron = menuItem.querySelector('.chevron-icon');

        if (!submenu) return;

        const isOpen = !submenu.classList.contains('hidden');

        if (isOpen) {
            submenu.classList.add('hidden');
            if (chevron) chevron.classList.remove('rotate-180');
        } else {
            submenu.classList.remove('hidden');
            if (chevron) chevron.classList.add('rotate-180');
        }
    }

    // Attach delegated click listener to ensure every click on .menu-toggle or its children toggles reliably
    document.addEventListener('click', function(e) {
        const toggleBtn = e.target.closest('#adminSidebar .menu-toggle');
        if (toggleBtn) {
            e.preventDefault();
            e.stopPropagation();
            toggleAdminMenu(toggleBtn);
        }
    });
</script>
