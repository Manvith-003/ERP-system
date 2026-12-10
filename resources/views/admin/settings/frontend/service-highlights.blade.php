<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Service Highlights | Frontend Setup | POS System</title>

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
        <main class="flex-1 overflow-y-auto bg-slate-50 p-6 sm:p-8" x-data="serviceHighlightsManager()">
            <div class="max-w-[1200px] mx-auto space-y-6">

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
                            <h1 class="text-2xl font-bold text-slate-900 leading-tight">Service Highlights</h1>
                            <p class="text-xs text-slate-500 mt-0.5">Manage Trust Benefits (shipping, warranty, checkout) and Store Benefits features.</p>
                        </div>
                    </div>
                    <button type="button" @click="saveHighlights" :disabled="loading" class="px-6 py-2.5 bg-[#2563eb] hover:bg-[#1d4ed8] text-white rounded-lg text-xs font-bold uppercase tracking-wider transition-all shadow-xs cursor-pointer flex items-center gap-2 disabled:opacity-50">
                        <svg x-show="loading" class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                        <span x-text="loading ? 'Saving...' : 'Save All Changes'"></span>
                    </button>
                </div>

                <div x-show="savedNotice" x-transition class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-800 text-sm font-semibold flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>All service highlights saved successfully!</span>
                </div>

                <!-- Tabs -->
                <div class="border-b border-slate-200">
                    <nav class="-mb-px flex space-x-6" aria-label="Tabs">
                        <button @click="activeTab = 'trust'" :class="{'border-blue-600 text-blue-600': activeTab === 'trust', 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300': activeTab !== 'trust'}" class="whitespace-nowrap py-3 px-1 border-b-2 font-bold text-xs uppercase tracking-wider cursor-pointer">
                            Trust Benefits
                        </button>
                        <button @click="activeTab = 'store'" :class="{'border-blue-600 text-blue-600': activeTab === 'store', 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300': activeTab !== 'store'}" class="whitespace-nowrap py-3 px-1 border-b-2 font-bold text-xs uppercase tracking-wider cursor-pointer">
                            Store Benefits (Shopping Made Simple)
                        </button>
                    </nav>
                </div>
                
                <!-- Trust Benefits Tab -->
                <div x-show="activeTab === 'trust'" class="bg-white rounded-xl shadow-xs border border-slate-200 overflow-hidden">
                    <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Trust Benefits Cards</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Manage trust badges (e.g. Flexible Shipping, Secure Checkout, WhatsApp Ordering, Easy Returns).</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <select x-model="highlightsLayout" class="px-3 py-2 bg-white border border-slate-200 text-slate-700 text-xs font-semibold rounded-lg shadow-2xs outline-none focus:border-blue-500">
                                <option value="left">Icon Left</option>
                                <option value="right">Icon Right</option>
                                <option value="top">Icon Top</option>
                            </select>
                            <button type="button" @click="addTrustItem" class="px-4 py-2 bg-white border border-slate-200 text-[#2563eb] text-xs font-bold uppercase tracking-wider rounded-lg hover:bg-slate-50 transition-colors flex items-center gap-1.5 shadow-2xs cursor-pointer">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                                Add Badge
                            </button>
                        </div>
                    </div>
                    <div class="p-5">
                        <div class="space-y-4" x-ref="trustList">
                            <template x-for="(item, index) in trustItems" :key="item.id">
                                <div class="bg-white border border-slate-200 rounded-xl p-4 cursor-move group hover:shadow-2xs transition-all relative">
                                    <div class="flex items-start gap-4">
                                        <div class="w-10 h-10 border border-slate-200 rounded-lg bg-slate-50 flex items-center justify-center text-slate-400 cursor-grab group-hover:text-slate-600 flex-shrink-0 mt-1">
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="5 9 2 12 5 15"></polyline><polyline points="9 5 12 2 15 5"></polyline><polyline points="19 9 22 12 19 15"></polyline><polyline points="9 19 12 22 15 19"></polyline><line x1="2" y1="12" x2="22" y2="12"></line><line x1="12" y1="2" x2="12" y2="22"></line></svg>
                                        </div>
                                        
                                        <div class="flex-1 grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Title</label>
                                                <input type="text" x-model="item.title" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs font-semibold focus:outline-none focus:border-blue-500">
                                            </div>
                                            <div>
                                                <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Subtitle</label>
                                                <input type="text" x-model="item.subtitle" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:outline-none focus:border-blue-500">
                                            </div>
                                            <div class="md:col-span-2">
                                                <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">SVG Icon Markup</label>
                                                <textarea x-model="item.icon" rows="2" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs font-mono focus:outline-none focus:border-blue-500"></textarea>
                                            </div>
                                        </div>

                                        <button type="button" @click="removeTrustItem(index)" class="text-slate-400 hover:text-red-500 p-1 cursor-pointer">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Store Benefits Tab -->
                <div x-show="activeTab === 'store'" class="bg-white rounded-xl shadow-xs border border-slate-200 overflow-hidden" style="display: none;">
                    <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Store Benefits (Shopping Made Simple)</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Manage three key store value propositions (e.g. Exclusive Deals, WhatsApp Orders, Tracking).</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <select x-model="storeBenefitsLayout" class="px-3 py-2 bg-white border border-slate-200 text-slate-700 text-xs font-semibold rounded-lg shadow-2xs outline-none focus:border-blue-500">
                                <option value="left">Icon Left</option>
                                <option value="right">Icon Right</option>
                                <option value="top">Icon Top</option>
                            </select>
                            <button type="button" @click="addStoreItem" class="px-4 py-2 bg-white border border-slate-200 text-[#2563eb] text-xs font-bold uppercase tracking-wider rounded-lg hover:bg-slate-50 transition-colors flex items-center gap-1.5 shadow-2xs cursor-pointer">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                                Add Benefit
                            </button>
                        </div>
                    </div>
                    <div class="p-5">
                        <div class="space-y-4" x-ref="storeList">
                            <template x-for="(item, index) in storeItems" :key="item.id">
                                <div class="bg-white border border-slate-200 rounded-xl p-4 cursor-move group hover:shadow-2xs transition-all relative">
                                    <div class="flex items-start gap-4">
                                        <div class="w-10 h-10 border border-slate-200 rounded-lg bg-slate-50 flex items-center justify-center text-slate-400 cursor-grab group-hover:text-slate-600 flex-shrink-0 mt-1">
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="5 9 2 12 5 15"></polyline><polyline points="9 5 12 2 15 5"></polyline><polyline points="19 9 22 12 19 15"></polyline><polyline points="9 19 12 22 15 19"></polyline><line x1="2" y1="12" x2="22" y2="12"></line><line x1="12" y1="2" x2="12" y2="22"></line></svg>
                                        </div>
                                        
                                        <div class="flex-1 grid grid-cols-1 md:grid-cols-3 gap-4">
                                            <div>
                                                <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Title</label>
                                                <input type="text" x-model="item.title" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs font-semibold focus:outline-none focus:border-blue-500">
                                            </div>
                                            <div>
                                                <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Color Theme</label>
                                                <select x-model="item.color" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:outline-none focus:border-blue-500">
                                                    <option value="primary">Primary (Blue)</option>
                                                    <option value="orange">Orange</option>
                                                    <option value="green">Green</option>
                                                    <option value="purple">Purple</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Subtitle</label>
                                                <input type="text" x-model="item.subtitle" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:outline-none focus:border-blue-500">
                                            </div>
                                            <div class="md:col-span-3">
                                                <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">SVG Icon Markup</label>
                                                <textarea x-model="item.icon" rows="2" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs font-mono focus:outline-none focus:border-blue-500"></textarea>
                                            </div>
                                        </div>

                                        <button type="button" @click="removeStoreItem(index)" class="text-slate-400 hover:text-red-500 p-1 cursor-pointer">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('serviceHighlightsManager', () => ({
        activeTab: 'trust',
        loading: false,
        savedNotice: false,
        highlightsLayout: '{{ $highlightsLayout ?? 'left' }}',
        storeBenefitsLayout: '{{ $storeBenefitsLayout ?? 'left' }}',
        trustItems: {!! $highlights !!},
        storeItems: {!! $storeBenefits !!},
        
        init() {
            if(this.trustItems.length === 0) {
                this.trustItems = [
                    { id: 1, title: 'Flexible Shipping', subtitle: 'Clear delivery charges based on your order', icon: '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>' },
                    { id: 2, title: 'Secure Checkout', subtitle: 'Protected checkout and verified payments', icon: '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>' },
                    { id: 3, title: 'WhatsApp Ordering', subtitle: 'Order or ask before you buy', icon: '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"/></svg>' },
                    { id: 4, title: 'Easy Returns', subtitle: 'Clear return and refund workflow', icon: '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>' }
                ];
            }
            if(this.storeItems.length === 0) {
                this.storeItems = [
                    { id: 101, title: 'Exclusive Daily Deals', subtitle: 'Save up to 50% on top brands with our limited-time daily offers.', color: 'orange', icon: '<svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/></svg>' },
                    { id: 102, title: 'Order via WhatsApp', subtitle: 'Skip the cart. Send us a message and we will place the order for you.', color: 'green', icon: '<svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>' },
                    { id: 103, title: 'Secure Tracking', subtitle: 'Real-time updates on your package from our warehouse to your door.', color: 'primary', icon: '<svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>' }
                ];
            }

            if(typeof Sortable !== 'undefined') {
                if(this.$refs.trustList) {
                    new Sortable(this.$refs.trustList, {
                        animation: 150,
                        handle: '.cursor-grab',
                        onEnd: (evt) => {
                            const item = this.trustItems[evt.oldIndex];
                            this.trustItems.splice(evt.oldIndex, 1);
                            this.trustItems.splice(evt.newIndex, 0, item);
                        }
                    });
                }
                if(this.$refs.storeList) {
                    new Sortable(this.$refs.storeList, {
                        animation: 150,
                        handle: '.cursor-grab',
                        onEnd: (evt) => {
                            const item = this.storeItems[evt.oldIndex];
                            this.storeItems.splice(evt.oldIndex, 1);
                            this.storeItems.splice(evt.newIndex, 0, item);
                        }
                    });
                }
            }
        },
        
        addTrustItem() {
            this.trustItems.push({
                id: Date.now(),
                title: '',
                subtitle: '',
                icon: '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>'
            });
        },
        
        removeTrustItem(index) {
            this.trustItems.splice(index, 1);
        },

        addStoreItem() {
            this.storeItems.push({
                id: Date.now(),
                title: '',
                subtitle: '',
                color: 'primary',
                icon: '<svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>'
            });
        },
        
        removeStoreItem(index) {
            this.storeItems.splice(index, 1);
        },
        
        saveHighlights() {
            this.loading = true;
            this.savedNotice = false;
            fetch('{{ route("admin.settings.frontend.service-highlights.update") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ 
                    highlights: this.trustItems, 
                    highlightsLayout: this.highlightsLayout,
                    storeBenefits: this.storeItems,
                    storeBenefitsLayout: this.storeBenefitsLayout
                })
            }).then(() => {
                this.loading = false;
                this.savedNotice = true;
                setTimeout(() => { this.savedNotice = false; }, 4000);
            }).catch(() => {
                this.loading = false;
                alert('Error saving settings');
            });
        }
    }));
});
</script>
</body>
</html>
