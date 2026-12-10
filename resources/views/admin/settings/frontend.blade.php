<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Frontend Setup | Settings | POS System</title>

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
        .sidebar-item:hover svg { color: #ffffff !important; }
        .sidebar-item.active { background-color: #2563eb !important; color: #ffffff !important; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35); }
        .sidebar-item.active svg { color: #ffffff !important; }
        .sidebar-subitem { color: #94a3b8; background-color: transparent; transition: all 0.15s ease-in-out; }
        .sidebar-subitem:hover { color: #ffffff !important; background-color: rgba(255, 255, 255, 0.07) !important; }
        .sidebar-subitem:hover svg { color: #ffffff !important; }
        .sidebar-subitem.active { background-color: #2563eb !important; color: #ffffff !important; font-weight: 600; }
        .sidebar-subitem.active svg { color: #ffffff !important; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #334155; }
    </style>
</head>
<body class="h-full bg-slate-50 text-slate-800 antialiased flex overflow-hidden">

    <!-- Reusable Sidebar -->
    @include('admin.sidebar')

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 h-full overflow-hidden">
        
        <!-- Top Navigation Bar -->
        <header class="h-16 border-b border-slate-800/80 bg-[#071322] shrink-0">
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto bg-slate-50 p-6 sm:p-8">
            <div class="max-w-[1400px] mx-auto space-y-6">

                <!-- Header Actions Row (Back Button, Title & Subtitle) -->
                <div class="flex items-center gap-4">
                    <a href="{{ route('admin.settings.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider transition-all shadow-xs hover:shadow cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        <span>BACK</span>
                    </a>
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900 leading-tight">Frontend Setup</h1>
                        <p class="text-xs text-slate-500 mt-0.5">Customize your storefront header, sliders, homepage builder, banners, highlights and social icons.</p>
                    </div>
                </div>

                <!-- Search Input Bar -->
                <div class="relative w-full">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input 
                        type="text" 
                        id="frontendSearchInput"
                        oninput="filterFrontendCards(this.value)"
                        placeholder="Search frontend settings..." 
                        class="w-full text-xs pl-10 pr-4 py-3 rounded-lg border border-slate-200 bg-white placeholder:text-slate-400 text-slate-800 focus:outline-none focus:border-blue-500 shadow-2xs transition-colors"
                    >
                </div>

                <!-- Frontend Setup Cards Grid -->
                <div id="frontendGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    
                    <!-- 1. Home Page Banners -->
                    <a href="{{ route('admin.settings.frontend.homepage-banners') }}" class="frontend-card group flex items-start gap-4 p-5 bg-white rounded-xl border border-slate-200/90 shadow-2xs hover:shadow-md hover:border-blue-300 transition-all cursor-pointer">
                        <div class="w-12 h-12 rounded-xl bg-[#2563eb] text-white flex items-center justify-center shrink-0 group-hover:bg-[#1d4ed8] group-hover:scale-105 transition-all shadow-xs">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition-colors">Home Page Banners</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">Manage two-column promotional banner slots.</p>
                        </div>
                    </a>

                    <!-- 2. Service Highlights -->
                    <a href="{{ route('admin.settings.frontend.service-highlights') }}" class="frontend-card group flex items-start gap-4 p-5 bg-white rounded-xl border border-slate-200/90 shadow-2xs hover:shadow-md hover:border-blue-300 transition-all cursor-pointer">
                        <div class="w-12 h-12 rounded-xl bg-[#2563eb] text-white flex items-center justify-center shrink-0 group-hover:bg-[#1d4ed8] group-hover:scale-105 transition-all shadow-xs">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition-colors">Service Highlights</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">Manage service highlight features.</p>
                        </div>
                    </a>

                    <!-- 3. Homepage Builder -->
                    <a href="{{ route('admin.settings.frontend.homepage-builder') }}" class="frontend-card group flex items-start gap-4 p-5 bg-white rounded-xl border border-slate-200/90 shadow-2xs hover:shadow-md hover:border-blue-300 transition-all cursor-pointer">
                        <div class="w-12 h-12 rounded-xl bg-[#2563eb] text-white flex items-center justify-center shrink-0 group-hover:bg-[#1d4ed8] group-hover:scale-105 transition-all shadow-xs">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition-colors">Homepage Builder</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">Drag and drop sections to build your homepage.</p>
                        </div>
                    </a>

                    <!-- 4. Header -->
                    <a href="{{ route('admin.settings.frontend.header') }}" class="frontend-card group flex items-start gap-4 p-5 bg-white rounded-xl border border-slate-200/90 shadow-2xs hover:shadow-md hover:border-blue-300 transition-all cursor-pointer">
                        <div class="w-12 h-12 rounded-xl bg-[#2563eb] text-white flex items-center justify-center shrink-0 group-hover:bg-[#1d4ed8] group-hover:scale-105 transition-all shadow-xs">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition-colors">Header</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">Configure frontend header layouts and settings.</p>
                        </div>
                    </a>

                    <!-- 5. Social & Payment Icons -->
                    <a href="{{ route('admin.settings.frontend.social-payment-icons') }}" class="frontend-card group flex items-start gap-4 p-5 bg-white rounded-xl border border-slate-200/90 shadow-2xs hover:shadow-md hover:border-blue-300 transition-all cursor-pointer">
                        <div class="w-12 h-12 rounded-xl bg-[#2563eb] text-white flex items-center justify-center shrink-0 group-hover:bg-[#1d4ed8] group-hover:scale-105 transition-all shadow-xs">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition-colors">Social & Payment Icons</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">Manage social media and payment icons across the site.</p>
                        </div>
                    </a>

                    <!-- 6. Hero Banner Manager -->
                    <a href="{{ route('admin.settings.frontend.hero-banner') }}" class="frontend-card group flex items-start gap-4 p-5 bg-white rounded-xl border border-slate-200/90 shadow-2xs hover:shadow-md hover:border-blue-300 transition-all cursor-pointer">
                        <div class="w-12 h-12 rounded-xl bg-[#2563eb] text-white flex items-center justify-center shrink-0 group-hover:bg-[#1d4ed8] group-hover:scale-105 transition-all shadow-xs">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition-colors">Hero Banner Manager</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">Manage homepage hero banners and sliders.</p>
                        </div>
                    </a>

                    <!-- 7. Brand & Colors -->
                    <a href="{{ route('admin.settings.frontend.brand-colors') }}" class="frontend-card group flex items-start gap-4 p-5 bg-white rounded-xl border border-slate-200/90 shadow-2xs hover:shadow-md hover:border-blue-300 transition-all cursor-pointer">
                        <div class="w-12 h-12 rounded-xl bg-[#2563eb] text-white flex items-center justify-center shrink-0 group-hover:bg-[#1d4ed8] group-hover:scale-105 transition-all shadow-xs">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition-colors">Brand & Colors</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">Manage frontend logo, favicon, and brand colors.</p>
                        </div>
                    </a>

                    <!-- 8. Store Details -->
                    <a href="{{ route('admin.settings.frontend.store-details') }}" class="frontend-card group flex items-start gap-4 p-5 bg-white rounded-xl border border-slate-200/90 shadow-2xs hover:shadow-md hover:border-blue-300 transition-all cursor-pointer">
                        <div class="w-12 h-12 rounded-xl bg-[#2563eb] text-white flex items-center justify-center shrink-0 group-hover:bg-[#1d4ed8] group-hover:scale-105 transition-all shadow-xs">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition-colors">Store Details</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">Manage general store preferences and behaviors.</p>
                        </div>
                    </a>

                </div>

                <!-- Empty state if search returns nothing -->
                <div id="noFrontendFound" class="hidden text-center py-12 bg-white rounded-xl border border-slate-200">
                    <svg class="w-12 h-12 mx-auto text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="text-sm font-semibold text-slate-700">No settings found</p>
                    <p class="text-xs text-slate-400 mt-1">Try searching with a different term.</p>
                </div>

            </div>
        </main>
    </div>

    <!-- Live Search Filter Script -->
    <script>
        function filterFrontendCards(query) {
            const q = (query || '').toLowerCase().trim();
            const cards = document.querySelectorAll('.frontend-card');
            let visibleCount = 0;

            cards.forEach(card => {
                const text = card.textContent.toLowerCase();
                if (text.includes(q)) {
                    card.classList.remove('hidden');
                    visibleCount++;
                } else {
                    card.classList.add('hidden');
                }
            });

            const emptyState = document.getElementById('noFrontendFound');
            if (visibleCount === 0) {
                emptyState.classList.remove('hidden');
            } else {
                emptyState.classList.add('hidden');
            }
        }
    </script>
</body>
</html>
