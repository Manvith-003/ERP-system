<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Settings | ERP System</title>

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
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider transition-all shadow-xs hover:shadow cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        <span>BACK</span>
                    </a>
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900 leading-tight">General Settings</h1>
                        <p class="text-xs text-slate-500 mt-0.5">Manage global business configurations, company profile, warehouses, and system parameters.</p>
                    </div>
                </div>

                <!-- Search Input Bar (Matching Reference Screenshot) -->
                <div class="relative w-full">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input 
                        type="text" 
                        id="settingsSearchInput"
                        oninput="filterSettingsCards(this.value)"
                        placeholder="Search..." 
                        class="w-full text-xs pl-10 pr-4 py-3 rounded-lg border border-slate-200 bg-white placeholder:text-slate-400 text-slate-800 focus:outline-none focus:border-blue-500 shadow-2xs transition-colors"
                    >
                </div>

                <!-- Settings Cards Grid -->
                <div id="settingsGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    
                    <!-- 1. Company Settings -->
                    <a href="{{ route('admin.settings.company') }}" class="settings-card group flex items-start gap-4 p-5 bg-white rounded-xl border border-slate-200/90 shadow-2xs hover:shadow-md hover:border-blue-300 transition-all cursor-pointer">
                        <div class="w-12 h-12 rounded-xl bg-[#2563eb] text-white flex items-center justify-center shrink-0 group-hover:bg-[#1d4ed8] group-hover:scale-105 transition-all shadow-xs">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition-colors">Company Settings</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">Configure company profile, business details, registration, logo, and address.</p>
                        </div>
                    </a>

                    <!-- 2. Profile -->
                    <a href="{{ route('admin.settings.profile') }}" class="settings-card group flex items-start gap-4 p-5 bg-white rounded-xl border border-slate-200/90 shadow-2xs hover:shadow-md hover:border-blue-300 transition-all cursor-pointer">
                        <div class="w-12 h-12 rounded-xl bg-[#2563eb] text-white flex items-center justify-center shrink-0 group-hover:bg-[#1d4ed8] group-hover:scale-105 transition-all shadow-xs">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition-colors">Profile</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">Manage your personal admin account, credentials, and profile details.</p>
                        </div>
                    </a>

                    <!-- 3. Warehouses -->
                    <a href="{{ route('admin.settings.warehouses.index') }}" class="settings-card group flex items-start gap-4 p-5 bg-white rounded-xl border border-slate-200/90 shadow-2xs hover:shadow-md hover:border-blue-300 transition-all cursor-pointer">
                        <div class="w-12 h-12 rounded-xl bg-[#2563eb] text-white flex items-center justify-center shrink-0 group-hover:bg-[#1d4ed8] group-hover:scale-105 transition-all shadow-xs">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition-colors">Warehouses</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">Set up, organize and monitor physical storage warehouses and branches.</p>
                        </div>
                    </a>

                    <!-- 4. Role & Permissions -->
                    <a href="{{ route('admin.settings.roles.index') }}" class="settings-card group flex items-start gap-4 p-5 bg-white rounded-xl border border-slate-200/90 shadow-2xs hover:shadow-md hover:border-blue-300 transition-all cursor-pointer">
                        <div class="w-12 h-12 rounded-xl bg-[#2563eb] text-white flex items-center justify-center shrink-0 group-hover:bg-[#1d4ed8] group-hover:scale-105 transition-all shadow-xs">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition-colors">Role & Permissions</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">Define user access levels, authorization rules, and role privilege matrices.</p>
                        </div>
                    </a>

                    <!-- 5. Taxes -->
                    <a href="{{ route('admin.settings.taxes') }}" class="settings-card group flex items-start gap-4 p-5 bg-white rounded-xl border border-slate-200/90 shadow-2xs hover:shadow-md hover:border-blue-300 transition-all cursor-pointer">
                        <div class="w-12 h-12 rounded-xl bg-[#2563eb] text-white flex items-center justify-center shrink-0 group-hover:bg-[#1d4ed8] group-hover:scale-105 transition-all shadow-xs">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition-colors">Taxes</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">Manage GST, VAT rates, tax categories, and invoice tax percentages.</p>
                        </div>
                    </a>

                    <!-- 6. Currencies -->
                    <a href="{{ route('admin.settings.currencies') }}" class="settings-card group flex items-start gap-4 p-5 bg-white rounded-xl border border-slate-200/90 shadow-2xs hover:shadow-md hover:border-blue-300 transition-all cursor-pointer">
                        <div class="w-12 h-12 rounded-xl bg-[#2563eb] text-white flex items-center justify-center shrink-0 group-hover:bg-[#1d4ed8] group-hover:scale-105 transition-all shadow-xs">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition-colors">Currencies</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">Configure multi-currency exchange rates, symbols, and formatting.</p>
                        </div>
                    </a>

                    <!-- 7. Payment Modes -->
                    <a href="#" class="settings-card group flex items-start gap-4 p-5 bg-white rounded-xl border border-slate-200/90 shadow-2xs hover:shadow-md hover:border-blue-300 transition-all cursor-pointer">
                        <div class="w-12 h-12 rounded-xl bg-[#2563eb] text-white flex items-center justify-center shrink-0 group-hover:bg-[#1d4ed8] group-hover:scale-105 transition-all shadow-xs">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2zM9 14h.01M12 14h.01M15 14h.01M9 17h.01M12 17h.01M15 17h.01"/>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition-colors">Payment Modes</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">Set up cash, bank transfers, cards, UPI, and online payment methods.</p>
                        </div>
                    </a>

                    <!-- 8. Units -->
                    <a href="{{ route('admin.settings.units') }}" class="settings-card group flex items-start gap-4 p-5 bg-white rounded-xl border border-slate-200/90 shadow-2xs hover:shadow-md hover:border-blue-300 transition-all cursor-pointer">
                        <div class="w-12 h-12 rounded-xl bg-[#2563eb] text-white flex items-center justify-center shrink-0 group-hover:bg-[#1d4ed8] group-hover:scale-105 transition-all shadow-xs">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition-colors">Units</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">Configure measurement units (Pieces, Box, Kg, Liter, Meters, etc.).</p>
                        </div>
                    </a>


                    <!-- 10. Email Settings -->
                    <a href="#" class="settings-card group flex items-start gap-4 p-5 bg-white rounded-xl border border-slate-200/90 shadow-2xs hover:shadow-md hover:border-blue-300 transition-all cursor-pointer">
                        <div class="w-12 h-12 rounded-xl bg-[#2563eb] text-white flex items-center justify-center shrink-0 group-hover:bg-[#1d4ed8] group-hover:scale-105 transition-all shadow-xs">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition-colors">Email Settings</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">Configure SMTP mail server, notifications, templates, and sender email.</p>
                        </div>
                    </a>

                </div>

                <!-- Empty state if search returns nothing -->
                <div id="noSettingsFound" class="hidden text-center py-12 bg-white rounded-xl border border-slate-200">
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
        function filterSettingsCards(query) {
            const q = (query || '').toLowerCase().trim();
            const cards = document.querySelectorAll('.settings-card');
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

            const emptyState = document.getElementById('noSettingsFound');
            if (visibleCount === 0) {
                emptyState.classList.remove('hidden');
            } else {
                emptyState.classList.add('hidden');
            }
        }
    </script>
</body>
</html>
