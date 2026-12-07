<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Homepage Banners | Frontend Setup | ERP System</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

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
        <main class="flex-1 overflow-y-auto bg-slate-50 p-6 sm:p-8" x-data="homepageBanners()">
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
                            <h1 class="text-2xl font-bold text-slate-900 leading-tight">Home Page Banners</h1>
                            <p class="text-xs text-slate-500 mt-0.5">Manage 8 non-hero banner slots (Row 1 = slots 1-2, Row 2 = slots 3-4, Row 3 = slots 5-6, Row 4 = slot 7, Row 5 = slot 8).</p>
                        </div>
                    </div>
                    <button type="button" @click="submitForm" :disabled="loading" class="px-6 py-2.5 bg-[#2563eb] hover:bg-[#1d4ed8] text-white rounded-lg text-xs font-bold uppercase tracking-wider transition-all shadow-xs cursor-pointer flex items-center gap-2 disabled:opacity-50">
                        <svg x-show="loading" class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                        <span x-text="loading ? 'Saving...' : 'Save All Banners'"></span>
                    </button>
                </div>

                <div x-show="savedNotice" x-transition class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-800 text-sm font-semibold flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>Banner slots saved successfully!</span>
                </div>

                <!-- Banners Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <template x-for="slot in 8" :key="slot">
                        <div class="bg-white rounded-xl border border-slate-200 shadow-2xs overflow-hidden flex flex-col">
                            <div class="flex items-center justify-between px-4 py-3 bg-slate-50 border-b border-slate-100">
                                <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider" x-text="'Slot ' + slot"></h3>
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-semibold text-slate-600">Active</span>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" x-model="banners[slot-1].show" class="sr-only peer">
                                        <div class="w-9 h-5 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[#2563eb]"></div>
                                    </label>
                                </div>
                            </div>
                            
                            <div class="p-4 flex-1 flex flex-col space-y-4">
                                <!-- Image Preview Area -->
                                <div class="w-full h-36 bg-slate-100 rounded-lg border border-slate-200 overflow-hidden relative group flex items-center justify-center">
                                    <template x-if="banners[slot-1].previewUrl">
                                        <img :src="banners[slot-1].previewUrl" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!banners[slot-1].previewUrl">
                                        <div class="text-slate-400 flex flex-col items-center">
                                            <span class="text-[11px] font-bold text-slate-400 bg-white px-2.5 py-1 rounded border border-slate-200">1920x1080</span>
                                        </div>
                                    </template>
                                </div>
                                
                                <!-- File Upload -->
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">Upload Image</label>
                                    <input type="file" @change="fileChosen($event, slot-1)" accept="image/*" class="w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-[11px] file:font-bold file:bg-blue-50 file:text-[#2563eb] hover:file:bg-blue-100 border border-slate-200 rounded-lg cursor-pointer h-9">
                                </div>
                                
                                <!-- Title -->
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">Title</label>
                                    <input type="text" x-model="banners[slot-1].title" placeholder="Banner Title" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                                </div>

                                <!-- Description -->
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">Description</label>
                                    <textarea x-model="banners[slot-1].description" rows="2" placeholder="Banner text or discount offer" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 resize-none"></textarea>
                                </div>

                                <!-- Button Label -->
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">Button Label</label>
                                    <input type="text" x-model="banners[slot-1].buttonLabel" placeholder="SHOP NOW" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                                </div>

                                <!-- Redirect Link -->
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">Redirect Link</label>
                                    <input type="text" x-model="banners[slot-1].link" placeholder="/shop?category=electronics" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

            </div>
        </main>
    </div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('homepageBanners', () => ({
        loading: false,
        savedNotice: false,
        banners: Array.from({ length: 8 }, (_, i) => ({
            show: true,
            previewUrl: null,
            file: null,
            link: '',
            title: '',
            description: '',
            buttonLabel: ''
        })),
        
        init() {
            this.fetchBanners();
        },

        fetchBanners() {
            fetch('{{ route('admin.settings.frontend.api.homepage-banners.index') }}')
                .then(res => res.json())
                .then(data => {
                    if (data.data && data.data.length > 0) {
                        data.data.forEach((banner, i) => {
                            if (i < 8) {
                                this.banners[i].show = banner.show ?? true;
                                this.banners[i].previewUrl = banner.previewUrl ?? null;
                                this.banners[i].link = banner.link ?? '';
                                this.banners[i].title = banner.title ?? '';
                                this.banners[i].description = banner.description ?? '';
                                this.banners[i].buttonLabel = banner.buttonLabel ?? '';
                            }
                        });
                    }
                });
        },
        
        fileChosen(event, index) {
            const file = event.target.files[0];
            if (!file) return;
            
            this.banners[index].file = file;
            const reader = new FileReader();
            reader.onload = (e) => {
                this.banners[index].previewUrl = e.target.result;
            };
            reader.readAsDataURL(file);
        },
        
        submitForm() {
            this.loading = true;
            this.savedNotice = false;
            
            let data = new FormData();
            
            let bannersData = this.banners.map(b => ({
                show: b.show,
                link: b.link,
                title: b.title,
                description: b.description,
                buttonLabel: b.buttonLabel
            }));
            data.append('banners_data', JSON.stringify(bannersData));
            
            this.banners.forEach((b, i) => {
                if (b.file) {
                    data.append(`image_${i}`, b.file);
                }
            });
            
            fetch('{{ route('admin.settings.frontend.api.homepage-banners.update') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: data
            })
            .then(async (res) => {
                if (res.ok) {
                    this.fetchBanners();
                    this.savedNotice = true;
                    setTimeout(() => { this.savedNotice = false; }, 4000);
                } else {
                    const err = await res.json();
                    alert(err.message || 'Error saving banners.');
                }
            })
            .catch(() => alert('Network error occurred.'))
            .finally(() => {
                this.loading = false;
            });
        }
    }));
});
</script>
</body>
</html>
