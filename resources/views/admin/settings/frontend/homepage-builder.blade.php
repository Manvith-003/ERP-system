<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Homepage Builder | Frontend Setup | ERP System</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>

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
        <main class="flex-1 overflow-y-auto bg-slate-50 p-6 sm:p-8" x-data="homepageBuilder()">
            <div class="max-w-[1400px] mx-auto space-y-6">

                <!-- Header Actions Row (Back Button, Title & Save) -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <a href="{{ route('admin.settings.frontend') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider transition-all shadow-xs hover:shadow cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            <span>BACK</span>
                        </a>
                        <div>
                            <h1 class="text-2xl font-bold text-slate-900 leading-tight">Homepage Builder</h1>
                            <p class="text-xs text-slate-500 mt-0.5">Drag and drop sections to rearrange the storefront homepage, adjust headings, and toggle visibility.</p>
                        </div>
                    </div>
                    <button type="button" @click="saveBuilder" :disabled="loading" class="px-6 py-2.5 bg-[#2563eb] hover:bg-[#1d4ed8] text-white rounded-lg text-xs font-bold uppercase tracking-wider transition-all shadow-xs cursor-pointer flex items-center gap-2 disabled:opacity-50">
                        <svg x-show="loading" class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                        <span x-text="loading ? 'Saving...' : 'Save Homepage'"></span>
                    </button>
                </div>

                <div x-show="savedNotice" x-transition class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-800 text-sm font-semibold flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>Homepage layout saved successfully!</span>
                </div>

                <div class="flex flex-col lg:flex-row gap-6">
                    <!-- Left Column: Sortable Sections -->
                    <div class="flex-1 w-full space-y-3" x-ref="sortableList">
                        <template x-for="(section, index) in sections" :key="section.id">
                            <div class="bg-white border border-slate-200 rounded-xl shadow-2xs p-5 transition-all hover:shadow-md cursor-move group">
                                <div class="flex items-start justify-between gap-4">
                                    <!-- Left Section: Handle, Icon, Texts, Button -->
                                    <div class="flex items-start gap-4 flex-1">
                                        <!-- Drag Handle -->
                                        <div class="text-slate-400 mt-2.5 cursor-grab group-hover:text-slate-600 transition-colors flex-shrink-0">
                                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="5 9 2 12 5 15"></polyline>
                                                <polyline points="9 5 12 2 15 5"></polyline>
                                                <polyline points="19 9 22 12 19 15"></polyline>
                                                <polyline points="9 19 12 22 15 19"></polyline>
                                                <line x1="2" y1="12" x2="22" y2="12"></line>
                                                <line x1="12" y1="2" x2="12" y2="22"></line>
                                            </svg>
                                        </div>
                                        
                                        <!-- Icon -->
                                        <div class="w-10 h-10 rounded-lg bg-blue-50 text-[#2563eb] flex items-center justify-center flex-shrink-0" x-html="section.icon"></div>
                                        
                                        <!-- Content -->
                                        <div class="flex-1 min-w-0">
                                            <h4 class="text-sm font-bold text-slate-900" x-text="section.name"></h4>
                                            <p class="text-xs text-slate-500 mt-0.5" x-text="section.description"></p>
                                            
                                            <!-- Manage Banners Button -->
                                            <div class="mt-3" x-show="section.hasButton">
                                                <a :href="section.buttonLink" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white border border-slate-200 text-slate-700 text-xs font-semibold rounded-lg hover:bg-slate-50 transition-colors shadow-2xs">
                                                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                    <span x-text="section.buttonText"></span>
                                                </a>
                                            </div>
                                            
                                            <!-- Form Inputs -->
                                            <div class="mt-4 flex flex-col gap-3" x-show="section.hasInputs">
                                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                    <template x-if="section.hasHeadings">
                                                        <div>
                                                            <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Small Heading</label>
                                                            <input type="text" x-model="section.smallHeading" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:outline-none focus:border-blue-500">
                                                        </div>
                                                    </template>
                                                    <template x-if="section.hasHeadings">
                                                        <div>
                                                            <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Main Heading</label>
                                                            <input type="text" x-model="section.mainHeading" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs font-semibold focus:outline-none focus:border-blue-500">
                                                        </div>
                                                    </template>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Right Section: Status Toggle -->
                                    <div class="flex items-center gap-3">
                                        <span class="text-xs font-semibold text-slate-600" x-text="section.show ? 'Enabled' : 'Disabled'"></span>
                                        <label class="relative inline-flex items-center cursor-pointer">
                                            <input type="checkbox" x-model="section.show" class="sr-only peer">
                                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#2563eb]"></div>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- Right Column: Settings Sidebar -->
                    <div class="w-full lg:w-80 flex-shrink-0 space-y-4">
                        <div class="bg-white border border-slate-200 rounded-xl shadow-2xs p-5">
                            <h3 class="text-sm font-bold text-slate-900 mb-1">Display Preferences</h3>
                            <p class="text-xs text-slate-500 mb-5">Configure category styles and item limits for each homepage block.</p>
                            
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">Category Thumbnail Style</label>
                                    <select x-model="settings.categoryImageStyle" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:outline-none focus:border-blue-500">
                                        <option value="Circle">Circle (Rounded-full)</option>
                                        <option value="Square">Square (Rounded-2xl)</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">Featured Items Count</label>
                                    <input type="number" x-model="settings.featuredItems" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:outline-none focus:border-blue-500">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">New Arrivals Count</label>
                                    <input type="number" x-model="settings.newArrivalsItems" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:outline-none focus:border-blue-500">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">Best Sellers Count</label>
                                    <input type="number" x-model="settings.bestSellersItems" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:outline-none focus:border-blue-500">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">Trending Items Count</label>
                                    <input type="number" x-model="settings.trendingItems" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:outline-none focus:border-blue-500">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">Sale Items Count</label>
                                    <input type="number" x-model="settings.saleItems" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:outline-none focus:border-blue-500">
                                </div>
                            </div>
                        </div>

                        <button type="button" @click="saveBuilder" class="w-full px-4 py-3 bg-[#2563eb] text-white text-xs font-bold uppercase tracking-wider rounded-xl hover:bg-[#1d4ed8] transition-colors flex items-center justify-center gap-2 shadow-xs cursor-pointer" :disabled="loading">
                            <span x-text="loading ? 'Saving...' : 'Save Homepage Layout'"></span>
                        </button>
                    </div>
                </div>

            </div>
        </main>
    </div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('homepageBuilder', () => ({
        loading: false,
        savedNotice: false,
        settings: {!! !empty($builderSettings) && is_string($builderSettings) ? $builderSettings : '{
            "productCarousels": true,
            "categoryImageStyle": "Circle",
            "featuredItems": 12,
            "newArrivalsItems": 12,
            "bestSellersItems": 12,
            "trendingItems": 12,
            "saleItems": 12,
            "moreProductsItems": 12,
            "categoriesItems": 12,
            "brandsItems": 10
        }' !!},
        sections: (function() {
            let saved = {!! !empty($sections) && $sections !== '[]' ? $sections : 'null' !!};
            let defaults = [
                { id: 1, name: 'Category Carousel', description: 'Featured categories with image thumbnails.', order: 10, show: true, hasInputs: true, hasHeadings: true, hasCategory: false, smallHeading: '', mainHeading: 'Category Carousel', icon: '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>' },
                { id: 2, name: 'Featured Products', description: 'Featured products carousel.', order: 20, show: true, hasInputs: true, hasHeadings: true, hasCategory: true, smallHeading: '', mainHeading: 'Featured Products', icon: '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>' },
                { id: 3, name: 'Banner Row 1', description: 'Two-column banners using Homepage Slots 1 + 2.', order: 30, show: true, hasInputs: false, hasButton: true, buttonText: 'Manage Banner Images', buttonLink: '{{ route('admin.settings.frontend.homepage-banners') }}', icon: '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>' },
                { id: 4, name: 'New Arrivals', description: 'Newest / New Arrival products carousel.', order: 40, show: true, hasInputs: true, hasHeadings: true, hasCategory: true, smallHeading: '', mainHeading: 'New Arrivals', icon: '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>' },
                { id: 5, name: 'Store Benefits / Promo', description: 'Three quick shopping benefits.', order: 50, show: true, hasInputs: true, hasHeadings: true, hasCategory: false, smallHeading: '', mainHeading: 'Store Benefits / Promo', icon: '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>' },
                { id: 6, name: 'Best Sellers', description: 'Best selling products carousel.', order: 60, show: true, hasInputs: true, hasHeadings: true, hasCategory: true, smallHeading: '', mainHeading: 'Best Sellers', icon: '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>' },
                { id: 7, name: 'Banner Row 2', description: 'Two-column banners using Homepage Slots 3 + 4.', order: 70, show: true, hasInputs: false, hasButton: true, buttonText: 'Manage Banner Images', buttonLink: '{{ route('admin.settings.frontend.homepage-banners') }}', icon: '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>' },
                { id: 8, name: 'Trending Products', description: 'Trending products carousel.', order: 80, show: true, hasInputs: true, hasHeadings: true, hasCategory: true, smallHeading: '', mainHeading: 'Trending Products', icon: '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>' },
                { id: 9, name: 'Sale Products', description: 'Products with an active sale price.', order: 90, show: true, hasInputs: true, hasHeadings: true, hasCategory: true, smallHeading: '', mainHeading: 'Sale Products', icon: '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11.5V14m0-2.5v-6a1.5 1.5 0 113 0m-3 6a1.5 1.5 0 00-3 0v2a7.5 7.5 0 0015 0v-5a1.5 1.5 0 00-3 0m-6-3V11m0-5.5v-1a1.5 1.5 0 013 0v1m0 8V11m0-5.5v-1a1.5 1.5 0 013 0v1m0 8V11m0-5.5v-1a1.5 1.5 0 013 0v1m0 8V11m0-5.5v-1a1.5 1.5 0 013 0v1"/></svg>' },
                { id: 10, name: 'Brands', description: 'Brand logo carousel/grid.', order: 100, show: true, hasInputs: true, hasHeadings: true, hasCategory: false, smallHeading: '', mainHeading: 'Brands', icon: '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>' },
                { id: 11, name: 'More Products', description: 'Newest products across the catalog.', order: 110, show: true, hasInputs: true, hasHeadings: true, hasCategory: true, smallHeading: '', mainHeading: 'More Products', icon: '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>' },
                { id: 12, name: 'Banner Row 3', description: 'Two-column banners using Homepage Slots 5 + 6.', order: 120, show: true, hasInputs: false, hasButton: true, buttonText: 'Manage Banner Images', buttonLink: '{{ route('admin.settings.frontend.homepage-banners') }}', icon: '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>' },
                { id: 14, name: 'Banner Row 4', description: 'Single-column banner using Homepage Slot 7.', order: 130, show: true, hasInputs: false, hasButton: true, buttonText: 'Manage Banner Images', buttonLink: '{{ route('admin.settings.frontend.homepage-banners') }}', icon: '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>' },
                { id: 15, name: 'Banner Row 5', description: 'Single-column banner using Homepage Slot 8.', order: 140, show: true, hasInputs: false, hasButton: true, buttonText: 'Manage Banner Images', buttonLink: '{{ route('admin.settings.frontend.homepage-banners') }}', icon: '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>' },
                { id: 13, name: 'Trust Benefits', description: 'Delivery, security, WhatsApp and returns.', order: 150, show: true, hasInputs: true, hasHeadings: true, hasCategory: false, smallHeading: '', mainHeading: 'Trust Benefits', icon: '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>' }
            ];

            if (saved) {
                defaults.forEach(def => {
                    if (!saved.find(s => s.id === def.id)) {
                        saved.push(def);
                    }
                });
                return saved.sort((a, b) => a.order - b.order);
            }
            return defaults;
        })(),
        
        init() {
            if (typeof Sortable !== 'undefined' && this.$refs.sortableList) {
                new Sortable(this.$refs.sortableList, {
                    animation: 150,
                    handle: '.cursor-grab',
                    ghostClass: 'opacity-50',
                    onEnd: (evt) => {
                        const movedItem = this.sections[evt.oldIndex];
                        this.sections.splice(evt.oldIndex, 1);
                        this.sections.splice(evt.newIndex, 0, movedItem);
                        
                        this.sections.forEach((section, index) => {
                            section.order = (index + 1) * 10;
                        });
                    }
                });
            }
        },
        
        saveBuilder() {
            this.loading = true;
            this.savedNotice = false;
            fetch('{{ route("admin.settings.frontend.homepage-builder.update") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    sections: this.sections,
                    settings: this.settings
                })
            }).then((response) => {
                this.loading = false;
                if(response.ok) {
                    this.savedNotice = true;
                    setTimeout(() => { this.savedNotice = false; }, 4000);
                } else {
                    alert('Error saving homepage layout.');
                }
            }).catch(() => {
                this.loading = false;
                alert('Network error occurred.');
            });
        }
    }));
});
</script>
</body>
</html>
