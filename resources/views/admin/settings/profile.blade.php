<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profile Settings | ERP System</title>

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
                        <h1 class="text-2xl font-bold text-slate-900 leading-tight">Profile Settings</h1>
                        <p class="text-xs text-slate-500 mt-0.5">Manage your personal admin account, credentials, and profile details.</p>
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

                <!-- Profile Settings Form -->
                <form action="{{ route('admin.settings.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6 pt-2">
                    @csrf

                    <!-- Row 1: Name & Email -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <!-- Name -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                <span class="text-rose-500">*</span> Name
                            </label>
                            <input 
                                type="text" 
                                name="name" 
                                value="{{ old('name', $admin->name ?? '') }}"
                                class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]"
                                required
                            >
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                <span class="text-rose-500">*</span> Email
                            </label>
                            <input 
                                type="email" 
                                name="email" 
                                value="{{ old('email', $admin->email ?? '') }}"
                                class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]"
                                required
                            >
                        </div>
                    </div>

                    <!-- Row 2: Password -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-800 mb-1.5">New Password</label>
                        <input 
                            type="password" 
                            name="password" 
                            placeholder="Enter new password to update"
                            class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]"
                        >
                        <p class="text-[11px] text-slate-400 mt-1">Leave blank if you don't want to change your current password.</p>
                    </div>

                    <!-- Row 3: Phone Number -->
                    <div class="max-w-md">
                        <label class="block text-xs font-semibold text-slate-800 mb-1.5">Phone Number</label>
                        <input 
                            type="text" 
                            name="phone_number" 
                            value="{{ old('phone_number', $admin->phone_number ?? '') }}"
                            placeholder="Please Enter Phone Number"
                            class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]"
                        >
                    </div>

                    <!-- Row 4: Profile Image Box -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-800 mb-2">Profile Image</label>
                        <label class="flex flex-col items-center justify-center w-28 h-28 border-2 border-dashed border-slate-300 rounded-lg cursor-pointer hover:border-blue-500 hover:bg-slate-50/50 transition-colors group relative overflow-hidden">
                            @if(!empty($admin->profile_image))
                                <img src="{{ asset('storage/' . $admin->profile_image) }}" alt="Profile Image" class="absolute inset-0 w-full h-full object-cover">
                            @else
                                <div class="flex flex-col items-center justify-center text-slate-400 group-hover:text-blue-600">
                                    <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    <span class="text-xs font-medium">Upload</span>
                                </div>
                            @endif
                            <input type="file" name="profile_image" class="hidden" accept="image/*">
                        </label>
                    </div>

                    <!-- Row 5: Address -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-800 mb-1.5">Address</label>
                        <textarea 
                            name="address" 
                            rows="4" 
                            placeholder="Please Enter Address"
                            class="w-full text-xs p-3.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white shadow-2xs transition-colors resize-y"
                        >{{ old('address', $admin->address ?? '') }}</textarea>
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
                            <span>Update Profile</span>
                        </button>
                    </div>

                </form>

            </div>
        </main>
    </div>

</body>
</html>
