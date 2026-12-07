<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Social & Payment Icons | Frontend Setup | ERP System</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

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
        <main class="flex-1 overflow-y-auto bg-slate-50 p-6 sm:p-8">
            <div class="max-w-[1200px] mx-auto space-y-8">

                <!-- Header Actions Row (Back Button & Title) -->
                <div class="flex items-center gap-4">
                    <a href="{{ route('admin.settings.frontend') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider transition-all shadow-xs hover:shadow cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        <span>BACK</span>
                    </a>
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900 leading-tight">Social & Payment Icons</h1>
                        <p class="text-xs text-slate-500 mt-0.5">Manage social media channels and accepted payment gateway logos shown on the footer.</p>
                    </div>
                </div>

                <!-- 1. Social Icons Builder -->
                <div x-data="socialIconsBuilder()" class="bg-white rounded-xl shadow-xs border border-slate-200 overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Social Media Links</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Define FontAwesome icons, channel names, and external URLs.</p>
                        </div>
                        <button type="button" @click="addItem()" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-white border border-slate-200 text-[#2563eb] hover:bg-slate-50 text-xs font-bold uppercase tracking-wider rounded-lg transition-colors shadow-2xs cursor-pointer">
                            <i class="fas fa-plus text-xs"></i> Add Social Link
                        </button>
                    </div>

                    <form @submit.prevent="saveSettings" class="p-6">
                        <div x-show="savedNotice" x-transition class="mb-5 p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-800 text-sm font-semibold flex items-center gap-2">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Social icons saved successfully!</span>
                        </div>

                        <div class="space-y-3 mb-6">
                            <template x-for="(item, index) in items" :key="item.id">
                                <div class="flex items-center gap-4 p-4 bg-slate-50 border border-slate-200 rounded-xl shadow-2xs">
                                    <div class="w-48">
                                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">FontAwesome Class</label>
                                        <div class="relative">
                                            <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-slate-400">
                                                <i :class="item.icon ? item.icon : 'fas fa-image'"></i>
                                            </span>
                                            <input type="text" x-model="item.icon" class="w-full text-xs pl-8 pr-3 py-2 bg-white border border-slate-200 rounded-lg focus:outline-none focus:border-blue-500" placeholder="fab fa-facebook">
                                        </div>
                                    </div>

                                    <div class="w-44">
                                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Platform Name</label>
                                        <input type="text" x-model="item.label" class="w-full text-xs px-3 py-2 bg-white border border-slate-200 rounded-lg focus:outline-none focus:border-blue-500" placeholder="Facebook">
                                    </div>

                                    <div class="flex-1">
                                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Profile URL</label>
                                        <input type="text" x-model="item.url" class="w-full text-xs px-3 py-2 bg-white border border-slate-200 rounded-lg focus:outline-none focus:border-blue-500" placeholder="https://facebook.com/yourpage">
                                    </div>

                                    <div class="pt-5 flex items-center gap-3">
                                        <button type="button" @click="item.show = !item.show"
                                                :class="item.show ? 'bg-[#2563eb]' : 'bg-slate-300'"
                                                class="relative inline-flex h-5 w-9 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200">
                                            <span :class="item.show ? 'translate-x-4' : 'translate-x-0'" class="inline-block h-4 w-4 rounded-full bg-white shadow-xs transition duration-200"></span>
                                        </button>
                                        <button type="button" @click="removeItem(index)" class="text-slate-400 hover:text-red-500 p-1 cursor-pointer">
                                            <i class="fas fa-trash-alt text-sm"></i>
                                        </button>
                                    </div>
                                </div>
                            </template>

                            <div x-show="items.length === 0" class="text-center py-8 bg-slate-50 border border-dashed border-slate-200 rounded-xl text-slate-400 text-xs">
                                No social links added yet. Click "Add Social Link" to add one.
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" :disabled="saving" class="px-5 py-2.5 bg-[#2563eb] hover:bg-[#1d4ed8] text-white rounded-lg text-xs font-bold uppercase tracking-wider transition-all shadow-xs cursor-pointer disabled:opacity-50">
                                <span x-text="saving ? 'Saving...' : 'Save Social Links'"></span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- 2. Payment Icons Builder -->
                <div x-data="paymentIconsBuilder()" class="bg-white rounded-xl shadow-xs border border-slate-200 overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Accepted Payment Badges</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Upload badges (Visa, Mastercard, UPI, RuPay, NetBanking) shown on product and checkout pages.</p>
                        </div>
                        <button type="button" @click="addItem()" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-white border border-slate-200 text-[#2563eb] hover:bg-slate-50 text-xs font-bold uppercase tracking-wider rounded-lg transition-colors shadow-2xs cursor-pointer">
                            <i class="fas fa-plus text-xs"></i> Add Payment Badge
                        </button>
                    </div>

                    <form @submit.prevent="saveSettings" class="p-6">
                        <div x-show="savedNotice" x-transition class="mb-5 p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-800 text-sm font-semibold flex items-center gap-2">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Payment icons saved successfully!</span>
                        </div>

                        <div class="space-y-3 mb-6">
                            <template x-for="(item, index) in items" :key="item.id">
                                <div class="flex items-center gap-4 p-4 bg-slate-50 border border-slate-200 rounded-xl shadow-2xs">
                                    <div class="w-20 h-12 bg-white rounded-lg border border-slate-200 flex items-center justify-center overflow-hidden shrink-0">
                                        <template x-if="item.imagePreview">
                                            <img :src="item.imagePreview" class="w-full h-full object-contain p-1">
                                        </template>
                                        <template x-if="!item.imagePreview">
                                            <i class="fas fa-credit-card text-slate-300"></i>
                                        </template>
                                    </div>

                                    <div class="w-48">
                                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Badge Image</label>
                                        <input type="file" @change="handleImageUpload($event, index)" accept="image/*" class="w-full text-xs text-slate-500 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-[10px] file:font-bold file:bg-blue-50 file:text-[#2563eb] border border-slate-200 rounded-lg cursor-pointer h-8">
                                    </div>

                                    <div class="flex-1">
                                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Payment Method Name</label>
                                        <input type="text" x-model="item.label" class="w-full text-xs px-3 py-2 bg-white border border-slate-200 rounded-lg focus:outline-none focus:border-blue-500" placeholder="e.g. Visa / UPI">
                                    </div>

                                    <div class="pt-5 flex items-center gap-3">
                                        <button type="button" @click="item.show = !item.show"
                                                :class="item.show ? 'bg-[#2563eb]' : 'bg-slate-300'"
                                                class="relative inline-flex h-5 w-9 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200">
                                            <span :class="item.show ? 'translate-x-4' : 'translate-x-0'" class="inline-block h-4 w-4 rounded-full bg-white shadow-xs transition duration-200"></span>
                                        </button>
                                        <button type="button" @click="removeItem(index)" class="text-slate-400 hover:text-red-500 p-1 cursor-pointer">
                                            <i class="fas fa-trash-alt text-sm"></i>
                                        </button>
                                    </div>
                                </div>
                            </template>

                            <div x-show="items.length === 0" class="text-center py-8 bg-slate-50 border border-dashed border-slate-200 rounded-xl text-slate-400 text-xs">
                                No payment badges configured yet. Click "Add Payment Badge" to add one.
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" :disabled="saving" class="px-5 py-2.5 bg-[#2563eb] hover:bg-[#1d4ed8] text-white rounded-lg text-xs font-bold uppercase tracking-wider transition-all shadow-xs cursor-pointer disabled:opacity-50">
                                <span x-text="saving ? 'Saving...' : 'Save Payment Badges'"></span>
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </main>
    </div>

<script>
document.addEventListener('alpine:init', () => {
    const socialIconsData = {!! $settings['social_icons'] ?? '[]' !!};
    const paymentIconsData = {!! $settings['payment_icons'] ?? '[]' !!};

    Alpine.data('socialIconsBuilder', () => ({
        items: socialIconsData.length ? socialIconsData : [
            { id: 1, label: 'Facebook', icon: 'fab fa-facebook', url: 'https://facebook.com', order: 10, show: true },
            { id: 2, label: 'Twitter', icon: 'fab fa-twitter', url: 'https://twitter.com', order: 20, show: true },
            { id: 3, label: 'Instagram', icon: 'fab fa-instagram', url: 'https://instagram.com', order: 30, show: true }
        ],
        saving: false,
        savedNotice: false,
        
        addItem() {
            const nextOrder = this.items.length > 0 ? Math.max(...this.items.map(i => i.order || 0)) + 10 : 10;
            this.items.push({
                id: Date.now(),
                label: '',
                icon: '',
                url: '',
                order: nextOrder,
                show: true
            });
        },
        
        removeItem(index) {
            this.items.splice(index, 1);
        },

        async saveSettings() {
            this.saving = true;
            this.savedNotice = false;
            try {
                const response = await fetch('{{ route("admin.settings.frontend.social-payment-icons.social.update") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ social_icons: this.items })
                });
                const data = await response.json();
                if (data.success) {
                    this.savedNotice = true;
                    setTimeout(() => { this.savedNotice = false; }, 4000);
                }
            } catch (error) {
                alert('Error saving social links');
            } finally {
                this.saving = false;
            }
        }
    }));

    Alpine.data('paymentIconsBuilder', () => ({
        items: paymentIconsData.length ? paymentIconsData : [
            { id: 1, label: 'Visa', imagePreview: null, order: 10, show: true },
            { id: 2, label: 'Mastercard', imagePreview: null, order: 20, show: true },
            { id: 3, label: 'UPI / RuPay', imagePreview: null, order: 30, show: true }
        ],
        saving: false,
        savedNotice: false,

        addItem() {
            const nextOrder = this.items.length > 0 ? Math.max(...this.items.map(i => i.order || 0)) + 10 : 10;
            this.items.push({
                id: Date.now(),
                label: '',
                imagePreview: null,
                order: nextOrder,
                show: true
            });
        },

        removeItem(index) {
            this.items.splice(index, 1);
        },

        handleImageUpload(event, index) {
            const file = event.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = (e) => {
                this.items[index].imagePreview = e.target.result;
            };
            reader.readAsDataURL(file);
        },

        async saveSettings() {
            this.saving = true;
            this.savedNotice = false;
            try {
                const response = await fetch('{{ route("admin.settings.frontend.social-payment-icons.payment.update") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ payment_icons: this.items })
                });
                const data = await response.json();
                if (data.success) {
                    this.savedNotice = true;
                    setTimeout(() => { this.savedNotice = false; }, 4000);
                }
            } catch (error) {
                alert('Error saving payment badges');
            } finally {
                this.saving = false;
            }
        }
    }));
});
</script>
</body>
</html>
