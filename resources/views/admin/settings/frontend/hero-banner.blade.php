<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hero Banner Manager | Frontend Setup | POS System</title>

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
        <main class="flex-1 overflow-y-auto bg-slate-50 p-6 sm:p-8" x-data="heroSliderManager()">
            <div class="max-w-[1200px] mx-auto space-y-6">

                <!-- Header Actions Row (Back Button, Title & Add) -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <a href="{{ route('admin.settings.frontend') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider transition-all shadow-xs hover:shadow cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            <span>BACK</span>
                        </a>
                        <div>
                            <h1 class="text-2xl font-bold text-slate-900 leading-tight">Hero Banner Manager</h1>
                            <p class="text-xs text-slate-500 mt-0.5">Manage homepage hero banners, background slides, headlines, and call-to-action buttons.</p>
                        </div>
                    </div>
                    <button @click="openModal()" class="px-5 py-2.5 bg-[#2563eb] hover:bg-[#1d4ed8] text-white rounded-lg text-xs font-bold uppercase tracking-wider transition-all shadow-xs cursor-pointer flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        <span>Add New Slide</span>
                    </button>
                </div>

                <!-- Sliders Table -->
                <div class="bg-white rounded-xl shadow-xs border border-slate-200 overflow-hidden">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-700 uppercase tracking-wider">
                                <th class="px-6 py-4 w-20">Order</th>
                                <th class="px-6 py-4">Image Preview</th>
                                <th class="px-6 py-4">Title & Description</th>
                                <th class="px-6 py-4">Button & Link</th>
                                <th class="px-6 py-4 text-right pr-6">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs text-slate-600">
                            <template x-for="(slider, index) in sliders" :key="slider.id">
                                <tr class="hover:bg-slate-50/60 transition-colors">
                                    <td class="px-6 py-4 font-bold text-slate-900" x-text="slider.order || index + 1"></td>
                                    <td class="px-6 py-4">
                                        <img :src="slider.image" alt="Slider" class="h-12 w-28 object-cover rounded-lg shadow-2xs border border-slate-200">
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="font-bold text-slate-900" x-text="slider.title || 'Untitled'"></p>
                                        <p class="text-slate-500 text-[11px] truncate max-w-xs mt-0.5" x-text="slider.description || 'No description'"></p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-block px-2 py-0.5 bg-blue-50 text-[#2563eb] rounded font-semibold text-[11px]" x-text="slider.button_label || 'Shop Now'"></span>
                                        <a :href="slider.redirect_link" target="_blank" class="block text-slate-400 hover:text-blue-600 text-[11px] truncate max-w-xs mt-1" x-text="slider.redirect_link || '---'"></a>
                                    </td>
                                    <td class="px-6 py-4 text-right pr-6">
                                        <div class="flex justify-end gap-2">
                                            <button @click="editSlider(slider)" class="px-3 py-1.5 text-[11px] font-bold text-blue-600 border border-blue-200 rounded-md hover:bg-blue-50 transition-colors cursor-pointer">
                                                Edit
                                            </button>
                                            <button @click="deleteSlider(slider.id)" class="px-3 py-1.5 text-[11px] font-bold text-red-600 border border-red-200 rounded-md hover:bg-red-50 transition-colors cursor-pointer">
                                                Delete
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                            <tr x-show="sliders.length === 0">
                                <td colspan="5" class="px-6 py-12 text-center text-slate-500">
                                    <p class="text-sm font-semibold text-slate-700">No sliders configured</p>
                                    <p class="text-xs text-slate-400 mt-1">Click "Add New Slide" to create your first storefront hero banner.</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Slide Add / Edit Modal -->
                <div x-show="showModal" class="fixed inset-0 z-50 overflow-y-auto bg-black/50 flex items-center justify-center p-4" style="display: none;">
                    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl border border-slate-200 relative" @click.away="closeModal()">
                        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-5">
                            <h3 class="text-base font-bold text-slate-900" x-text="isEdit ? 'Edit Hero Slide' : 'Add New Hero Slide'"></h3>
                            <button @click="closeModal()" class="text-slate-400 hover:text-slate-600 text-lg cursor-pointer">&times;</button>
                        </div>

                        <form @submit.prevent="submitForm" class="space-y-4">
                            <!-- Image Upload -->
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">Slide Image (1920x650 recommended)</label>
                                <div class="w-full h-32 bg-slate-100 rounded-lg border border-slate-200 overflow-hidden relative mb-2 flex items-center justify-center">
                                    <template x-if="previewUrl">
                                        <img :src="previewUrl" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!previewUrl">
                                        <span class="text-xs text-slate-400 font-medium">Select an image file below</span>
                                    </template>
                                </div>
                                <input type="file" @change="fileChosen($event)" accept="image/*" class="w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-[11px] file:font-bold file:bg-blue-50 file:text-[#2563eb] border border-slate-200 rounded-lg cursor-pointer h-9">
                            </div>

                            <!-- Title -->
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">Slide Headline</label>
                                <input type="text" x-model="formData.title" placeholder="Summer Collection 2026" class="w-full px-3.5 py-2.5 border border-slate-200 rounded-lg text-xs outline-none focus:border-blue-500">
                            </div>

                            <!-- Description -->
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">Subtitle / Description</label>
                                <textarea x-model="formData.description" rows="2" placeholder="Explore top rated quality products with free express shipping." class="w-full px-3.5 py-2.5 border border-slate-200 rounded-lg text-xs outline-none focus:border-blue-500 resize-none"></textarea>
                            </div>

                            <!-- Button Label & Redirect Link -->
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">Button Label</label>
                                    <input type="text" x-model="formData.button_label" placeholder="Explore Now" class="w-full px-3.5 py-2.5 border border-slate-200 rounded-lg text-xs outline-none focus:border-blue-500">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">Redirect Link</label>
                                    <input type="text" x-model="formData.redirect_link" placeholder="/shop" class="w-full px-3.5 py-2.5 border border-slate-200 rounded-lg text-xs outline-none focus:border-blue-500">
                                </div>
                            </div>

                            <!-- Sort Order -->
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">Sort Order</label>
                                <input type="number" x-model="formData.order" placeholder="0" class="w-full px-3.5 py-2.5 border border-slate-200 rounded-lg text-xs outline-none focus:border-blue-500">
                            </div>

                            <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                                <button type="button" @click="closeModal()" class="px-4 py-2 border border-slate-200 rounded-lg text-xs font-bold text-slate-600 hover:bg-slate-50 cursor-pointer">
                                    Cancel
                                </button>
                                <button type="submit" :disabled="loading" class="px-5 py-2 bg-[#2563eb] hover:bg-[#1d4ed8] text-white rounded-lg text-xs font-bold uppercase tracking-wider shadow-xs cursor-pointer disabled:opacity-50">
                                    <span x-text="loading ? 'Saving...' : (isEdit ? 'Update Slide' : 'Save Slide')"></span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </main>
    </div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('heroSliderManager', () => ({
        sliders: [],
        showModal: false,
        isEdit: false,
        loading: false,
        previewUrl: null,
        selectedFile: null,
        formData: {
            id: null,
            order: '',
            title: '',
            description: '',
            button_label: '',
            redirect_link: ''
        },
        
        init() {
            this.fetchSliders();
        },
        
        fetchSliders() {
            fetch('{{ route('admin.settings.frontend.api.sliders.index') }}')
                .then(res => res.json())
                .then(data => {
                    this.sliders = data;
                })
                .catch(() => {});
        },
        
        openModal() {
            this.isEdit = false;
            this.resetForm();
            this.showModal = true;
        },
        
        editSlider(slider) {
            this.isEdit = true;
            this.formData = {
                id: slider.id,
                order: slider.order || '',
                title: slider.title || '',
                description: slider.description || '',
                button_label: slider.button_label || '',
                redirect_link: slider.redirect_link || ''
            };
            this.previewUrl = slider.image;
            this.selectedFile = null;
            this.showModal = true;
        },
        
        closeModal() {
            this.showModal = false;
        },
        
        resetForm() {
            this.previewUrl = null;
            this.selectedFile = null;
            this.formData = {
                id: null,
                order: '',
                title: '',
                description: '',
                button_label: '',
                redirect_link: ''
            };
        },
        
        fileChosen(event) {
            const file = event.target.files[0];
            if (!file) return;
            
            this.selectedFile = file;
            const reader = new FileReader();
            reader.onload = (e) => {
                this.previewUrl = e.target.result;
            };
            reader.readAsDataURL(file);
        },
        
        submitForm() {
            if (!this.previewUrl && !this.isEdit) {
                alert('Please select an image');
                return;
            }
            
            this.loading = true;
            const url = this.isEdit 
                ? '{{ route('admin.settings.frontend.api.sliders.index') }}/' + this.formData.id 
                : '{{ route('admin.settings.frontend.api.sliders.store') }}';
            
            const data = new FormData();
            if (this.selectedFile) {
                data.append('image', this.selectedFile);
            }
            data.append('order', this.formData.order || 0);
            data.append('title', this.formData.title || '');
            data.append('description', this.formData.description || '');
            data.append('button_label', this.formData.button_label || '');
            data.append('redirect_link', this.formData.redirect_link || '');
            
            if (this.isEdit) {
                data.append('_method', 'PUT');
            }
            
            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: data
            })
            .then(res => res.json())
            .then(res => {
                this.loading = false;
                if (res.success) {
                    this.closeModal();
                    this.fetchSliders();
                } else {
                    alert(res.message || 'Error occurred');
                }
            })
            .catch(() => {
                this.loading = false;
                alert('Failed to save slider');
            });
        },
        
        deleteSlider(id) {
            if (!confirm('Are you sure you want to delete this slide?')) return;
            
            fetch('{{ route('admin.settings.frontend.api.sliders.index') }}/' + id, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(res => {
                if (res.success) {
                    this.fetchSliders();
                } else {
                    alert(res.message || 'Error deleting slider');
                }
            })
            .catch(() => alert('Failed to delete slider'));
        }
    }));
});
</script>
</body>
</html>
