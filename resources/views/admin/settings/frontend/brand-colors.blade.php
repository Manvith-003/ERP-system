<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Brand & Colors | Frontend Setup | POS System</title>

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
                        <h1 class="text-2xl font-bold text-slate-900 leading-tight">Brand & Colors</h1>
                        <p class="text-xs text-slate-500 mt-0.5">Manage storefront brand theme, website identity, color palettes, logo variants, and favicon.</p>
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

                <!-- Brand & Colors Form (Matching company-settings page layout) -->
                <form action="{{ route('admin.settings.frontend.brand-colors.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6 pt-2">
                    @csrf

                    <!-- Row 1: Website Name -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                            <span class="text-rose-500">*</span> Website Name
                        </label>
                        <input 
                            type="text" 
                            name="frontend_website_name" 
                            value="{{ old('frontend_website_name', $settings['frontend_website_name'] ?? 'Ecommerce Store') }}"
                            placeholder="Ecommerce Store"
                            class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]"
                            required
                        >
                    </div>

                    <!-- Row 2: Store Primary, Secondary & Website Background Colors -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <!-- Store Primary Color -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">Store Primary</label>
                            <div class="flex items-center gap-3">
                                <div class="relative flex items-center">
                                    <input 
                                        type="color" 
                                        id="primaryColorInput" 
                                        name="frontend_primary_color" 
                                        value="{{ old('frontend_primary_color', $settings['frontend_primary_color'] ?? '#0e66c4') }}" 
                                        class="w-16 h-[42px] rounded border border-slate-300 cursor-pointer p-0.5 bg-white"
                                        onchange="document.getElementById('primaryPreview').style.backgroundColor = this.value"
                                    >
                                </div>
                                <div id="primaryPreview" class="w-12 h-6 rounded shadow-2xs border border-slate-200" style="background-color: {{ old('frontend_primary_color', $settings['frontend_primary_color'] ?? '#0e66c4') }};"></div>
                            </div>
                        </div>

                        <!-- Store Secondary Color -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">Store Secondary</label>
                            <div class="flex items-center gap-3">
                                <div class="relative flex items-center">
                                    <input 
                                        type="color" 
                                        id="secondaryColorInput" 
                                        name="frontend_secondary_color" 
                                        value="{{ old('frontend_secondary_color', $settings['frontend_secondary_color'] ?? '#1f2937') }}" 
                                        class="w-16 h-[42px] rounded border border-slate-300 cursor-pointer p-0.5 bg-white"
                                        onchange="document.getElementById('secondaryPreview').style.backgroundColor = this.value"
                                    >
                                </div>
                                <div id="secondaryPreview" class="w-12 h-6 rounded shadow-2xs border border-slate-200" style="background-color: {{ old('frontend_secondary_color', $settings['frontend_secondary_color'] ?? '#1f2937') }};"></div>
                            </div>
                        </div>

                        <!-- Website Background Color -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">Website Background</label>
                            <div class="flex items-center gap-3">
                                <div class="relative flex items-center">
                                    <input 
                                        type="color" 
                                        id="bgColorInput" 
                                        name="frontend_bg_color" 
                                        value="{{ old('frontend_bg_color', $settings['frontend_bg_color'] ?? '#ffffff') }}" 
                                        class="w-16 h-[42px] rounded border border-slate-300 cursor-pointer p-0.5 bg-white"
                                        onchange="document.getElementById('bgPreview').style.backgroundColor = this.value"
                                    >
                                </div>
                                <div id="bgPreview" class="w-12 h-6 rounded shadow-2xs border border-slate-200" style="background-color: {{ old('frontend_bg_color', $settings['frontend_bg_color'] ?? '#ffffff') }};"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Row 3: 4 Logos (Dark Logo, Light Logo, Small Dark Logo, Small Light Logo) -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-6 pt-2">
                        <!-- Dark Logo -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-2">Dark Logo</label>
                            <label class="flex flex-col items-center justify-center w-full h-28 border-2 border-dashed border-slate-300 rounded-lg cursor-pointer hover:border-blue-500 hover:bg-slate-50/50 transition-colors group relative overflow-hidden">
                                @if(!empty($settings['frontend_dark_logo']))
                                    <img src="{{ asset('storage/' . $settings['frontend_dark_logo']) }}" alt="Dark Logo" class="absolute inset-0 w-full h-full object-contain p-2">
                                @else
                                    <div class="flex flex-col items-center justify-center text-slate-400 group-hover:text-blue-600">
                                        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                        <span class="text-xs font-medium">Upload</span>
                                    </div>
                                @endif
                                <input type="file" name="frontend_dark_logo" class="hidden" accept="image/*" onchange="previewSlotImage(this)">
                            </label>
                        </div>

                        <!-- Light Logo -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-2">Light Logo</label>
                            <label class="flex flex-col items-center justify-center w-full h-28 border-2 border-dashed border-slate-300 rounded-lg cursor-pointer hover:border-blue-500 hover:bg-slate-50/50 transition-colors group relative overflow-hidden">
                                @if(!empty($settings['frontend_light_logo']))
                                    <img src="{{ asset('storage/' . $settings['frontend_light_logo']) }}" alt="Light Logo" class="absolute inset-0 w-full h-full object-contain p-2 bg-slate-800">
                                @else
                                    <div class="flex flex-col items-center justify-center text-slate-400 group-hover:text-blue-600">
                                        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                        <span class="text-xs font-medium">Upload</span>
                                    </div>
                                @endif
                                <input type="file" name="frontend_light_logo" class="hidden" accept="image/*" onchange="previewSlotImage(this)">
                            </label>
                        </div>

                        <!-- Small Dark Logo -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-2">Small Dark Logo</label>
                            <label class="flex flex-col items-center justify-center w-full h-28 border-2 border-dashed border-slate-300 rounded-lg cursor-pointer hover:border-blue-500 hover:bg-slate-50/50 transition-colors group relative overflow-hidden">
                                @if(!empty($settings['frontend_small_dark_logo']))
                                    <img src="{{ asset('storage/' . $settings['frontend_small_dark_logo']) }}" alt="Small Dark Logo" class="absolute inset-0 w-full h-full object-contain p-2">
                                @else
                                    <div class="flex flex-col items-center justify-center text-slate-400 group-hover:text-blue-600">
                                        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                        <span class="text-xs font-medium">Upload</span>
                                    </div>
                                @endif
                                <input type="file" name="frontend_small_dark_logo" class="hidden" accept="image/*" onchange="previewSlotImage(this)">
                            </label>
                        </div>

                        <!-- Small Light Logo -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-2">Small Light Logo</label>
                            <label class="flex flex-col items-center justify-center w-full h-28 border-2 border-dashed border-slate-300 rounded-lg cursor-pointer hover:border-blue-500 hover:bg-slate-50/50 transition-colors group relative overflow-hidden">
                                @if(!empty($settings['frontend_small_light_logo']))
                                    <img src="{{ asset('storage/' . $settings['frontend_small_light_logo']) }}" alt="Small Light Logo" class="absolute inset-0 w-full h-full object-contain p-2 bg-slate-800">
                                @else
                                    <div class="flex flex-col items-center justify-center text-slate-400 group-hover:text-blue-600">
                                        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                        <span class="text-xs font-medium">Upload</span>
                                    </div>
                                @endif
                                <input type="file" name="frontend_small_light_logo" class="hidden" accept="image/*" onchange="previewSlotImage(this)">
                            </label>
                        </div>
                    </div>

                    <!-- Row 4: Favicon -->
                    <div class="pt-2">
                        <label class="block text-xs font-semibold text-slate-800 mb-2">Favicon</label>
                        <div class="max-w-xs">
                            <label class="flex items-center gap-3 p-3 border-2 border-dashed border-slate-300 rounded-lg cursor-pointer hover:border-blue-500 hover:bg-slate-50/50 transition-colors bg-white group">
                                <div class="w-10 h-10 rounded bg-slate-100 flex items-center justify-center text-slate-400 shrink-0 border border-slate-200">
                                    @if(!empty($settings['frontend_favicon']))
                                        <img src="{{ asset('storage/' . $settings['frontend_favicon']) }}" class="w-6 h-6 object-contain">
                                    @else
                                        <svg class="w-5 h-5 text-slate-400 group-hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                    @endif
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="text-xs font-medium text-slate-700">Upload Favicon</div>
                                    <div class="text-[11px] text-slate-400">.ico, .png, or .svg</div>
                                </div>
                                <input type="file" name="frontend_favicon" class="hidden" accept="image/x-icon,image/png,image/svg+xml">
                            </label>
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

    <!-- Scripts -->
    <script>
        function previewSlotImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const label = input.closest('label');
                    let existingImg = label.querySelector('img');
                    if (existingImg) {
                        existingImg.src = e.target.result;
                    } else {
                        const newImg = document.createElement('img');
                        newImg.src = e.target.result;
                        newImg.className = 'absolute inset-0 w-full h-full object-contain p-2';
                        const placeholder = label.querySelector('div');
                        if (placeholder) placeholder.remove();
                        label.appendChild(newImg);
                    }
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>
