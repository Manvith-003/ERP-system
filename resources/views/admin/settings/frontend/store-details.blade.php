<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Store Details | Frontend Setup | ERP System</title>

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
<body class="h-full bg-white text-slate-800 antialiased flex overflow-hidden">

    <!-- Reusable Sidebar -->
    @include('admin.sidebar')

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-h-screen overflow-hidden bg-white">
        
        <!-- Top Navigation Bar -->
        <header class="h-16 border-b border-slate-800/80 bg-[#071322] shrink-0">
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto bg-white p-8 lg:p-10">
            <div class="max-w-[1300px] space-y-6">

                <!-- Header Row: Back Button & Title -->
                <div class="flex items-center gap-4">
                    <a href="{{ route('admin.settings.frontend') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider transition-all shadow-xs hover:shadow cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        <span>BACK</span>
                    </a>
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900 leading-tight">Store Details</h1>
                        <p class="text-xs text-slate-500 mt-0.5">Manage public store contact information, footer copy, and legal policy details.</p>
                    </div>
                </div>

                <!-- Flash Message Alerts -->
                @if(session('success'))
                    <div class="p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-md text-xs flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">×</button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="p-3.5 bg-rose-50 border border-rose-200 text-rose-800 rounded-md text-xs space-y-1">
                        @foreach($errors->all() as $error)
                            <div>• {{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <!-- Store Details Form (Matching company-settings page layout) -->
                <form action="{{ route('admin.settings.frontend.store-details.update') }}" method="POST" class="space-y-6 pt-2">
                    @csrf

                    <!-- Row 1: Company Name & Website Name -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                <span class="text-rose-500">*</span> Company Name
                            </label>
                            <input 
                                type="text" 
                                name="store_company_name" 
                                value="{{ old('store_company_name', $settings['store_company_name'] ?? ($companySettings['company_name'] ?? 'Ecommerce Store')) }}"
                                placeholder="Ecommerce Store"
                                class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]"
                                required
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                Website Name
                            </label>
                            <input 
                                type="text" 
                                name="store_website_name" 
                                value="{{ old('store_website_name', $settings['store_website_name'] ?? ($settings['frontend_website_name'] ?? 'Ecommerce Store')) }}"
                                placeholder="Ecommerce Store"
                                class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]"
                            >
                        </div>
                    </div>

                    <!-- Row 2: Phone & Email -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                Phone Number
                            </label>
                            <input 
                                type="text" 
                                name="store_phone" 
                                value="{{ old('store_phone', $settings['store_phone'] ?? ($companySettings['company_phone'] ?? '+1 234 567 8900')) }}"
                                placeholder="+1 234 567 8900"
                                class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]"
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                Contact Email
                            </label>
                            <input 
                                type="email" 
                                name="store_email" 
                                value="{{ old('store_email', $settings['store_email'] ?? ($companySettings['company_email'] ?? 'support@example.com')) }}"
                                placeholder="support@example.com"
                                class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]"
                            >
                        </div>
                    </div>

                    <!-- Row 3: State & Country -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">State / Province</label>
                            <input 
                                type="text" 
                                name="store_state" 
                                value="{{ old('store_state', $settings['store_state'] ?? 'California') }}"
                                placeholder="State or Province"
                                class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]"
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">Country</label>
                            <input 
                                type="text" 
                                name="store_country" 
                                value="{{ old('store_country', $settings['store_country'] ?? 'United States') }}"
                                placeholder="Country"
                                class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]"
                            >
                        </div>
                    </div>

                    <!-- Row 4: Business Address -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-800 mb-1.5">Business Address</label>
                        <textarea 
                            name="store_address" 
                            rows="3"
                            placeholder="Your full business address"
                            class="w-full text-xs p-3.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white shadow-2xs transition-colors resize-y"
                        >{{ old('store_address', $settings['store_address'] ?? ($companySettings['company_address'] ?? 'Your business address')) }}</textarea>
                        <p class="text-[11px] text-slate-400 mt-1">Website URL is detected automatically as {{ url('/') }}.</p>
                    </div>

                    <!-- Row 5: Footer About -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-800 mb-1.5">Footer About Text</label>
                        <textarea 
                            name="store_footer_about" 
                            rows="3"
                            placeholder="Brief introduction displayed in the storefront footer..."
                            class="w-full text-xs p-3.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white shadow-2xs transition-colors resize-y"
                        >{{ old('store_footer_about', $settings['store_footer_about'] ?? '') }}</textarea>
                    </div>

                    <!-- Row 6: Footer Menu Heading & Copyright Text -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">Footer Menu Heading</label>
                            <input 
                                type="text" 
                                name="store_footer_menu_heading" 
                                value="{{ old('store_footer_menu_heading', $settings['store_footer_menu_heading'] ?? 'Quick Links') }}"
                                placeholder="Quick Links"
                                class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]"
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">Copyright Text</label>
                            <input 
                                type="text" 
                                name="store_copyright_text" 
                                value="{{ old('store_copyright_text', $settings['store_copyright_text'] ?? ('© ' . date('Y') . ' Ecommerce. All rights reserved.')) }}"
                                placeholder="© {{ date('Y') }} Ecommerce. All rights reserved."
                                class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]"
                            >
                        </div>
                    </div>

                    <!-- Footer Action: Update Button -->
                    <div class="pt-6 border-t border-slate-200">
                        <button 
                            type="submit" 
                            class="inline-flex items-center gap-2 px-6 py-2.5 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-semibold transition-all shadow-sm hover:shadow-md active:scale-[0.99] cursor-pointer"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                            </svg>
                            <span>Update</span>
                        </button>
                    </div>

                </form>

            </div>
        </main>
    </div>

</body>
</html>
