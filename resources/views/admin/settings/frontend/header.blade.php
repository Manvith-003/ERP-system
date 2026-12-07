<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Header Settings | Frontend Setup | ERP System</title>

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
            <div class="max-w-[1200px] mx-auto space-y-6">

                <!-- Header Actions Row (Back Button, Title & Subtitle) -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <a href="{{ route('admin.settings.frontend') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider transition-all shadow-xs hover:shadow cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            <span>BACK</span>
                        </a>
                        <div>
                            <h1 class="text-2xl font-bold text-slate-900 leading-tight">Header Settings</h1>
                            <p class="text-xs text-slate-500 mt-0.5">Configure storefront announcement marquee bar, utility strip, and header behavior.</p>
                        </div>
                    </div>
                </div>

                @if(session('success'))
                    <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-800 text-sm font-semibold flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        {{ session('success') }}
                    </div>
                @endif

                <div class="bg-white rounded-xl shadow-xs border border-slate-200 overflow-hidden">
                    <form action="{{ route('admin.settings.frontend.header.update') }}" method="POST" class="p-6 space-y-6">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Enable Top Marquee -->
                            <div class="md:col-span-2 flex items-center justify-between bg-slate-50 p-4 rounded-xl border border-slate-200/80">
                                <div>
                                    <h3 class="text-sm font-bold text-slate-900">Enable Top Announcement Marquee</h3>
                                    <p class="text-xs text-slate-500 mt-0.5">Show a smooth scrolling message banner at the very top of your storefront.</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="enable_marquee" class="sr-only peer" {{ ($settings['enable_marquee'] ?? '1') === '1' ? 'checked' : '' }}>
                                    <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#2563eb]"></div>
                                </label>
                            </div>

                            <!-- Marquee Text -->
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Marquee Text</label>
                                <textarea name="marquee_text" rows="2" class="w-full px-3.5 py-2.5 border border-slate-200 rounded-lg outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-xs resize-y placeholder:text-slate-400" placeholder="Free shipping on eligible orders &bull; Secure checkout &bull; Easy order tracking">{{ $settings['marquee_text'] ?? 'Free shipping on eligible orders &bull; Secure checkout &bull; Easy order tracking' }}</textarea>
                            </div>

                            <!-- Marquee Speed -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Marquee Speed (seconds)</label>
                                <input type="number" name="marquee_speed" value="{{ $settings['marquee_speed'] ?? '28' }}" min="1" class="w-full px-3.5 py-2.5 border border-slate-200 rounded-lg outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-xs">
                            </div>

                            <!-- Marquee Direction -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Marquee Direction</label>
                                <div class="flex rounded-lg border border-slate-200 overflow-hidden text-xs">
                                    <label class="flex-1 cursor-pointer">
                                        <input type="radio" name="marquee_direction" value="left" class="sr-only peer" {{ ($settings['marquee_direction'] ?? 'left') === 'left' ? 'checked' : '' }}>
                                        <div class="flex items-center justify-center gap-2 px-4 py-2.5 peer-checked:bg-[#2563eb] peer-checked:text-white text-slate-600 hover:bg-slate-50 transition-colors font-medium">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                                            Left
                                        </div>
                                    </label>
                                    <label class="flex-1 cursor-pointer border-l border-slate-200">
                                        <input type="radio" name="marquee_direction" value="right" class="sr-only peer" {{ ($settings['marquee_direction'] ?? 'left') === 'right' ? 'checked' : '' }}>
                                        <div class="flex items-center justify-center gap-2 px-4 py-2.5 peer-checked:bg-[#2563eb] peer-checked:text-white text-slate-600 hover:bg-slate-50 transition-colors font-medium">
                                            Right
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <!-- Marquee Background Color -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Marquee Background Color</label>
                                <div class="flex items-center gap-3">
                                    <input type="color" name="marquee_bg_color" value="{{ $settings['marquee_bg_color'] ?? '#111827' }}"
                                        class="w-10 h-10 rounded-lg border border-slate-200 cursor-pointer p-0.5 bg-white shrink-0">
                                    <input type="text" name="marquee_bg_color_hex" value="{{ $settings['marquee_bg_color'] ?? '#111827' }}"
                                        placeholder="#111827"
                                        class="flex-1 px-3.5 py-2.5 border border-slate-200 rounded-lg outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-xs font-mono"
                                        oninput="this.previousElementSibling.value=this.value">
                                </div>
                            </div>

                            <!-- Marquee Text Color -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Marquee Text Color</label>
                                <div class="flex items-center gap-3">
                                    <input type="color" name="marquee_text_color" value="{{ $settings['marquee_text_color'] ?? '#ffffff' }}"
                                        class="w-10 h-10 rounded-lg border border-slate-200 cursor-pointer p-0.5 bg-white shrink-0">
                                    <input type="text" name="marquee_text_color_hex" value="{{ $settings['marquee_text_color'] ?? '#ffffff' }}"
                                        placeholder="#ffffff"
                                        class="flex-1 px-3.5 py-2.5 border border-slate-200 rounded-lg outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-xs font-mono"
                                        oninput="this.previousElementSibling.value=this.value">
                                </div>
                            </div>

                            <!-- Utility Bar Text -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Utility Bar Announcement</label>
                                <div class="flex items-center gap-2">
                                    <input type="text" name="utility_text" value="{{ $settings['utility_text'] ?? 'Free shipping on orders above ₹999' }}" class="flex-1 px-3.5 py-2.5 border border-slate-200 rounded-lg outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-xs">
                                    <input type="color" name="utility_text_color" value="{{ $settings['utility_text_color'] ?? '#ffffff' }}"
                                        title="Text Color"
                                        class="w-10 h-10 rounded-lg border border-slate-200 cursor-pointer p-0.5 bg-white shrink-0">
                                </div>
                            </div>

                            <!-- Header Icon Color -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Header Icon Color</label>
                                <div class="flex items-center gap-2">
                                    <input type="color" name="icon_color" value="{{ $settings['icon_color'] ?? '#ffffff' }}"
                                        class="w-10 h-10 rounded-lg border border-slate-200 cursor-pointer p-0.5 bg-white shrink-0">
                                    <input type="text" name="icon_color_hex" value="{{ $settings['icon_color'] ?? '#ffffff' }}"
                                        placeholder="#ffffff"
                                        class="flex-1 px-3.5 py-2.5 border border-slate-200 rounded-lg outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-xs font-mono"
                                        oninput="this.previousElementSibling.value=this.value">
                                </div>
                            </div>

                            <!-- Sticky Store Header -->
                            <div class="md:col-span-2 flex items-center justify-between bg-slate-50 p-4 rounded-xl border border-slate-200/80">
                                <div>
                                    <h3 class="text-sm font-bold text-slate-900">Sticky Header Bar</h3>
                                    <p class="text-xs text-slate-500 mt-0.5">Keep the storefront navigation bar stuck at the top of the browser while users scroll.</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="sticky_header" class="sr-only peer" {{ ($settings['sticky_header'] ?? '1') === '1' ? 'checked' : '' }}>
                                    <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#2563eb]"></div>
                                </label>
                            </div>
                        </div>
                        
                        <div class="pt-4 border-t border-slate-200 flex justify-end">
                            <button type="submit" class="px-6 py-2.5 bg-[#2563eb] hover:bg-[#1d4ed8] text-white rounded-lg text-xs font-bold uppercase tracking-wider transition-all shadow-xs cursor-pointer">
                                Save Header Settings
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </main>
    </div>
</body>
</html>
