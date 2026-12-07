<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Company Settings | ERP System</title>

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
                    <a href="{{ route('admin.settings.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider transition-all shadow-xs hover:shadow cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        <span>BACK</span>
                    </a>
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900 leading-tight">Company Settings</h1>
                        <p class="text-xs text-slate-500 mt-0.5">Configure your business profile, theme branding, localized settings and preferences.</p>
                    </div>
                </div>

                <!-- Flash Messages & Validation Errors -->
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

                <!-- Company Settings Form -->
                <form action="{{ route('admin.settings.company.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6 pt-2">
                    @csrf

                    <!-- Row 1: Company Name & Company Short Name -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                <span class="text-rose-500">*</span> Company Name
                            </label>
                            <input 
                                type="text" 
                                name="company_name" 
                                value="{{ old('company_name', $settings['company_name'] ?? '') }}"
                                class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]"
                                required
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                <span class="text-rose-500">*</span> Company Short Name
                            </label>
                            <input 
                                type="text" 
                                name="company_short_name" 
                                value="{{ old('company_short_name', $settings['company_short_name'] ?? '') }}"
                                class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]"
                                required
                            >
                        </div>
                    </div>

                    <!-- Row 2: Company Email & Company Phone -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                <span class="text-rose-500">*</span> Company Email
                            </label>
                            <input 
                                type="email" 
                                name="company_email" 
                                value="{{ old('company_email', $settings['company_email'] ?? '') }}"
                                class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]"
                                required
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                <span class="text-rose-500">*</span> Company Phone
                            </label>
                            <input 
                                type="text" 
                                name="company_phone" 
                                value="{{ old('company_phone', $settings['company_phone'] ?? '') }}"
                                class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]"
                                required
                            >
                        </div>
                    </div>

                    <!-- Row 3: Company Address -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-800 mb-1.5">Company Address</label>
                        <textarea 
                            name="company_address" 
                            rows="3" 
                            class="w-full text-xs p-3.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white shadow-2xs transition-colors resize-y"
                        >{{ old('company_address', $settings['company_address'] ?? '') }}</textarea>
                    </div>

                    <!-- Row 4: Left Sidebar Theme & Primary Color -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">Left Sidebar Theme</label>
                            <div class="relative">
                                @php $currentTheme = old('left_sidebar_theme', $settings['left_sidebar_theme'] ?? 'dark'); @endphp
                                <select name="left_sidebar_theme" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white appearance-none pr-8 cursor-pointer h-[42px]">
                                    <option value="dark" {{ $currentTheme === 'dark' ? 'selected' : '' }}>Dark</option>
                                    <option value="light" {{ $currentTheme === 'light' ? 'selected' : '' }}>Light</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">Primary Color</label>
                            <div class="flex items-center gap-3">
                                <div class="relative flex items-center">
                                    <input 
                                        type="color" 
                                        id="primaryColorInput" 
                                        name="primary_color" 
                                        value="{{ old('primary_color', $settings['primary_color'] ?? '#0080ff') }}" 
                                        class="w-16 h-[42px] rounded border border-slate-300 cursor-pointer p-0.5 bg-white"
                                        onchange="document.getElementById('colorPreview').style.backgroundColor = this.value"
                                    >
                                </div>
                                <div id="colorPreview" class="w-12 h-6 rounded shadow-2xs border border-slate-200" style="background-color: {{ old('primary_color', $settings['primary_color'] ?? '#0080ff') }};"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Row 5: 4 Logos (Dark Logo, Light Logo, Small Dark Logo, Small Light Logo) -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-6 pt-2">
                        <!-- Dark Logo -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-2">Dark Logo</label>
                            <label class="flex flex-col items-center justify-center w-full h-28 border-2 border-dashed border-slate-300 rounded-lg cursor-pointer hover:border-blue-500 hover:bg-slate-50/50 transition-colors group relative overflow-hidden">
                                @if(!empty($settings['dark_logo']))
                                    <img src="{{ asset('storage/' . $settings['dark_logo']) }}" alt="Dark Logo" class="absolute inset-0 w-full h-full object-contain p-2">
                                @else
                                    <div class="flex flex-col items-center justify-center text-slate-400 group-hover:text-blue-600">
                                        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                        <span class="text-xs font-medium">Upload</span>
                                    </div>
                                @endif
                                <input type="file" name="dark_logo" class="hidden" accept="image/*">
                            </label>
                        </div>

                        <!-- Light Logo -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-2">Light Logo</label>
                            <label class="flex flex-col items-center justify-center w-full h-28 border-2 border-dashed border-slate-300 rounded-lg cursor-pointer hover:border-blue-500 hover:bg-slate-50/50 transition-colors group relative overflow-hidden">
                                @if(!empty($settings['light_logo']))
                                    <img src="{{ asset('storage/' . $settings['light_logo']) }}" alt="Light Logo" class="absolute inset-0 w-full h-full object-contain p-2 bg-slate-800">
                                @else
                                    <div class="flex flex-col items-center justify-center text-slate-400 group-hover:text-blue-600">
                                        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                        <span class="text-xs font-medium">Upload</span>
                                    </div>
                                @endif
                                <input type="file" name="light_logo" class="hidden" accept="image/*">
                            </label>
                        </div>

                        <!-- Small Dark Logo -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-2">Small Dark Logo</label>
                            <label class="flex flex-col items-center justify-center w-full h-28 border-2 border-dashed border-slate-300 rounded-lg cursor-pointer hover:border-blue-500 hover:bg-slate-50/50 transition-colors group relative overflow-hidden">
                                @if(!empty($settings['small_dark_logo']))
                                    <img src="{{ asset('storage/' . $settings['small_dark_logo']) }}" alt="Small Dark Logo" class="absolute inset-0 w-full h-full object-contain p-2">
                                @else
                                    <div class="flex flex-col items-center justify-center text-slate-400 group-hover:text-blue-600">
                                        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                        <span class="text-xs font-medium">Upload</span>
                                    </div>
                                @endif
                                <input type="file" name="small_dark_logo" class="hidden" accept="image/*">
                            </label>
                        </div>

                        <!-- Small Light Logo -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-2">Small Light Logo</label>
                            <label class="flex flex-col items-center justify-center w-full h-28 border-2 border-dashed border-slate-300 rounded-lg cursor-pointer hover:border-blue-500 hover:bg-slate-50/50 transition-colors group relative overflow-hidden">
                                @if(!empty($settings['small_light_logo']))
                                    <img src="{{ asset('storage/' . $settings['small_light_logo']) }}" alt="Small Light Logo" class="absolute inset-0 w-full h-full object-contain p-2 bg-slate-800">
                                @else
                                    <div class="flex flex-col items-center justify-center text-slate-400 group-hover:text-blue-600">
                                        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                        <span class="text-xs font-medium">Upload</span>
                                    </div>
                                @endif
                                <input type="file" name="small_light_logo" class="hidden" accept="image/*">
                            </label>
                        </div>
                    </div>

                    <!-- Row 6: Currency & Warehouse -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-2">
                        <!-- Currency -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                <span class="text-rose-500">*</span> Currency
                            </label>
                            <div class="flex items-center gap-2">
                                <div class="relative flex-1">
                                    @php $currentCurrency = old('currency', $settings['currency'] ?? ''); @endphp
                                    <select name="currency" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white appearance-none pr-8 cursor-pointer h-[42px]" required>
                                        <option value="">Select Currency</option>
                                        @forelse($currencies ?? [] as $cur)
                                            <option value="{{ $cur->code }}" {{ strtoupper($currentCurrency) === strtoupper($cur->code) ? 'selected' : '' }}>
                                                {{ $cur->symbol }} ({{ $cur->code }}) - {{ $cur->name }}
                                            </option>
                                        @empty
                                            <option value="INR" {{ strtoupper($currentCurrency) === 'INR' ? 'selected' : '' }}>₹ (INR)</option>
                                            <option value="USD" {{ strtoupper($currentCurrency) === 'USD' ? 'selected' : '' }}>$ (USD)</option>
                                            <option value="EUR" {{ strtoupper($currentCurrency) === 'EUR' ? 'selected' : '' }}>€ (EUR)</option>
                                        @endforelse
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                    </div>
                                </div>
                                <a href="{{ route('admin.settings.currencies') }}" class="w-[42px] h-[42px] border border-slate-300 rounded hover:border-blue-500 hover:bg-blue-50/30 flex items-center justify-center text-slate-700 hover:text-blue-600 transition-colors shadow-2xs cursor-pointer" title="Manage Currencies">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                </a>
                            </div>
                        </div>

                        <!-- Warehouse -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                <span class="text-rose-500">*</span> Default Warehouse
                            </label>
                            <div class="flex items-center gap-2">
                                <div class="relative flex-1">
                                    @php $currentWarehouse = old('warehouse', $settings['warehouse'] ?? ''); @endphp
                                    <select name="warehouse" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white appearance-none pr-8 cursor-pointer h-[42px]" required>
                                        <option value="">Select Warehouse</option>
                                        @foreach($warehouses ?? [] as $wh)
                                            <option value="{{ $wh->id }}" {{ (string)$currentWarehouse === (string)$wh->id ? 'selected' : '' }}>
                                                {{ $wh->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                    </div>
                                </div>
                                <a href="{{ route('admin.settings.warehouses.create') }}" class="w-[42px] h-[42px] border border-slate-300 rounded hover:border-blue-500 hover:bg-blue-50/30 flex items-center justify-center text-slate-700 hover:text-blue-600 transition-colors shadow-2xs cursor-pointer" title="Add Warehouse">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Row 7: Auto Detect Timezone (Toggle Switch) & Default Timezone -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-end">
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-2">Auto Detect Timezone</label>
                            <label class="relative inline-flex items-center cursor-pointer select-none">
                                <input type="checkbox" name="auto_detect_timezone" value="1" {{ old('auto_detect_timezone', $settings['auto_detect_timezone'] ?? '1') == '1' ? 'checked' : '' }} class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                            </label>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                <span class="text-rose-500">*</span> Default Timezone
                            </label>
                            <div class="relative">
                                @php $currentTimezone = old('default_timezone', $settings['default_timezone'] ?? 'Asia/Kolkata'); @endphp
                                <select name="default_timezone" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white appearance-none pr-8 cursor-pointer h-[42px]" required>
                                    <option value="Asia/Kolkata" {{ $currentTimezone === 'Asia/Kolkata' ? 'selected' : '' }}>Asia/Kolkata (IST)</option>
                                    <option value="UTC" {{ $currentTimezone === 'UTC' ? 'selected' : '' }}>UTC</option>
                                    <option value="America/New_York" {{ $currentTimezone === 'America/New_York' ? 'selected' : '' }}>America/New_York (EST)</option>
                                    <option value="Europe/London" {{ $currentTimezone === 'Europe/London' ? 'selected' : '' }}>Europe/London (GMT)</option>
                                    <option value="Asia/Dubai" {{ $currentTimezone === 'Asia/Dubai' ? 'selected' : '' }}>Asia/Dubai (GST)</option>
                                    <option value="Asia/Singapore" {{ $currentTimezone === 'Asia/Singapore' ? 'selected' : '' }}>Asia/Singapore (SGT)</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Row 8: Date Format & Time Format -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                <span class="text-rose-500">*</span> Date Format
                            </label>
                            <div class="relative">
                                @php $currentDateFormat = old('date_format', $settings['date_format'] ?? 'd-m-Y'); @endphp
                                <select name="date_format" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white appearance-none pr-8 cursor-pointer h-[42px]" required>
                                    <option value="d-m-Y" {{ $currentDateFormat === 'd-m-Y' ? 'selected' : '' }}>d-m-Y (31-10-2026)</option>
                                    <option value="Y-m-d" {{ $currentDateFormat === 'Y-m-d' ? 'selected' : '' }}>Y-m-d (2026-10-31)</option>
                                    <option value="m/d/Y" {{ $currentDateFormat === 'm/d/Y' ? 'selected' : '' }}>m/d/Y (10/31/2026)</option>
                                    <option value="d/m/Y" {{ $currentDateFormat === 'd/m/Y' ? 'selected' : '' }}>d/m/Y (31/10/2026)</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                <span class="text-rose-500">*</span> Time Format
                            </label>
                            <div class="relative">
                                @php $currentTimeFormat = old('time_format', $settings['time_format'] ?? '12'); @endphp
                                <select name="time_format" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white appearance-none pr-8 cursor-pointer h-[42px]" required>
                                    <option value="12" {{ $currentTimeFormat === '12' ? 'selected' : '' }}>12 Hours (hh:mm a)</option>
                                    <option value="24" {{ $currentTimeFormat === '24' ? 'selected' : '' }}>24 Hours (HH:mm)</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </div>
                            </div>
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
