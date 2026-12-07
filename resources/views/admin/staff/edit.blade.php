<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Staff Member | ERP System</title>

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
        .sidebar-subitem.active { background-color: #2563eb !important; color: #ffffff !important; box-shadow: 0 4px 10px rgba(37, 99, 235, 0.35); }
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

                <!-- Header Row: Close (X) + Title -->
                <div class="flex items-center gap-3.5 pb-5 border-b border-slate-200">
                    <a href="{{ route('admin.staff.index') }}" class="text-slate-400 hover:text-slate-700 transition-colors p-1 rounded-md hover:bg-slate-100 cursor-pointer" title="Back to staff members">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-xl font-bold text-slate-900 tracking-tight">Edit Staff Member</h1>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $staff->staff_code }} - {{ $staff->name }}</p>
                    </div>
                </div>

                <!-- Validation Errors Alert -->
                @if($errors->any())
                    <div class="p-3.5 bg-rose-50 border border-rose-200 text-rose-800 rounded-md text-xs space-y-1">
                        @foreach($errors->all() as $error)
                            <div>• {{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <!-- Staff Edit Form -->
                <form action="{{ route('admin.staff.update', $staff) }}" method="POST" enctype="multipart/form-data" class="space-y-6 pt-2">
                    @csrf
                    @method('PUT')
                    
                    <!-- Top Split: Profile Image (Left) + Warehouse & Role (Right) -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                        
                        <!-- Left: Profile Image Upload Box -->
                        <div class="lg:col-span-3">
                            <label class="block text-xs font-semibold text-slate-800 mb-2">Profile Image</label>
                            <label class="flex flex-col items-center justify-center w-36 h-36 border-2 border-dashed border-slate-300 rounded-lg cursor-pointer hover:border-blue-500 hover:bg-slate-50/50 transition-colors group relative overflow-hidden bg-white">
                                @if($staff->profile_image)
                                    <img id="imagePreview" src="{{ asset('storage/' . $staff->profile_image) }}" alt="Profile Preview" class="absolute inset-0 w-full h-full object-cover">
                                    <div id="imagePlaceholder" class="hidden flex-col items-center justify-center text-slate-400 group-hover:text-blue-600">
                                        <svg class="w-6 h-6 mb-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                        <span class="text-xs font-medium">Change</span>
                                    </div>
                                @else
                                    <div id="imagePlaceholder" class="flex flex-col items-center justify-center text-slate-400 group-hover:text-blue-600">
                                        <svg class="w-6 h-6 mb-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                        <span class="text-xs font-medium">Upload</span>
                                    </div>
                                    <img id="imagePreview" src="" alt="Profile Preview" class="hidden absolute inset-0 w-full h-full object-cover">
                                @endif
                                <input type="file" name="profile_image" class="hidden" accept="image/*" onchange="previewProfileImage(this)">
                            </label>
                        </div>

                        <!-- Right: Warehouse & Role -->
                        <div class="lg:col-span-9 space-y-5">
                            <!-- Warehouse -->
                            <div>
                                <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                    Warehouse
                                </label>
                                <div class="flex items-center gap-2">
                                    <div class="relative flex-1">
                                        <select name="warehouse_id" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white appearance-none pr-8 cursor-pointer h-[42px]">
                                            <option value="">Select Warehouse...</option>
                                            @foreach($warehouses as $wh)
                                                <option value="{{ $wh->id }}" {{ old('warehouse_id', $staff->warehouse_id) == $wh->id ? 'selected' : '' }}>
                                                    {{ $wh->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-slate-400">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <a href="{{ route('admin.settings.warehouses.create') }}" class="w-[42px] h-[42px] border border-slate-300 rounded hover:border-blue-500 hover:bg-blue-50/30 flex items-center justify-center text-slate-700 hover:text-blue-600 transition-colors shadow-2xs cursor-pointer" title="Add Warehouse">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>

                            <!-- Role -->
                            <div>
                                <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                    Role
                                </label>
                                <div class="flex items-center gap-2">
                                    <div class="relative flex-1">
                                        <select name="role_id" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white appearance-none pr-8 cursor-pointer h-[42px]">
                                            <option value="">Select Role...</option>
                                            @foreach($roles as $r)
                                                <option value="{{ $r->id }}" {{ old('role_id', $staff->role_id) == $r->id ? 'selected' : '' }}>
                                                    {{ $r->display_name }} ({{ $r->name }})
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-slate-400">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <a href="{{ route('admin.settings.roles.create') }}" class="w-[42px] h-[42px] border border-slate-300 rounded hover:border-blue-500 hover:bg-blue-50/30 flex items-center justify-center text-slate-700 hover:text-blue-600 transition-colors shadow-2xs cursor-pointer" title="Add Role">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Row 2: Name & Phone Number -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                <span class="text-rose-500">*</span> Name
                            </label>
                            <input 
                                type="text" 
                                name="name" 
                                value="{{ old('name', $staff->name) }}"
                                placeholder="Please Enter Name" 
                                class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]"
                                required
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                <span class="text-rose-500">*</span> Phone Number
                            </label>
                            <input 
                                type="text" 
                                name="phone" 
                                value="{{ old('phone', $staff->phone_number) }}"
                                placeholder="Please Enter Phone Number" 
                                class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]"
                                required
                            >
                        </div>
                    </div>

                    <!-- Row 3: Email & Status -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                <span class="text-rose-500">*</span> Email
                            </label>
                            <input 
                                type="email" 
                                name="email" 
                                value="{{ old('email', $staff->email) }}"
                                placeholder="Please Enter Email" 
                                class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]"
                                required
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                <span class="text-rose-500">*</span> Status
                            </label>
                            <div class="relative">
                                @php $currentStatus = old('status', $staff->is_active ? 'enabled' : 'disabled'); @endphp
                                <select name="status" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white shadow-2xs appearance-none transition-colors cursor-pointer h-[42px] pr-8">
                                    <option value="enabled" {{ $currentStatus === 'enabled' ? 'selected' : '' }}>Enabled</option>
                                    <option value="disabled" {{ $currentStatus === 'disabled' ? 'selected' : '' }}>Disabled</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Row 4: Password with Eye Toggle -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                            Password <span class="text-slate-400 font-normal">(Leave blank to keep existing password)</span>
                        </label>
                        <div class="relative">
                            <input 
                                type="password" 
                                id="staffPassword"
                                name="password" 
                                placeholder="Enter New Password (Optional)" 
                                class="w-full text-xs px-3.5 py-2.5 pr-10 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]"
                            >
                            <button 
                                type="button" 
                                onclick="togglePasswordVisibility()" 
                                class="absolute inset-y-0 right-0 px-3.5 flex items-center text-slate-400 hover:text-slate-600 transition-colors cursor-pointer"
                            >
                                <svg id="eyeIcon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Row 5: Address -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-800 mb-1.5">Address</label>
                        <textarea 
                            name="address" 
                            rows="3" 
                            placeholder="Please Enter Address" 
                            class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white shadow-2xs transition-colors resize-y"
                        >{{ old('address', $staff->address) }}</textarea>
                    </div>

                    <!-- Footer Action Buttons: Update & Cancel -->
                    <div class="pt-8 border-t border-slate-200 flex items-center justify-end gap-3">
                        <button 
                            type="submit" 
                            class="inline-flex items-center gap-2 px-7 py-2.5 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-sm font-semibold transition-all shadow-sm hover:shadow-md active:scale-[0.99] cursor-pointer"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                            </svg>
                            <span>Update</span>
                        </button>
                        <a 
                            href="{{ route('admin.staff.index') }}" 
                            class="px-6 py-2.5 rounded-md border border-slate-300 hover:bg-slate-50 text-slate-700 bg-white text-sm font-semibold transition-all shadow-2xs hover:border-slate-400 text-center"
                        >
                            Cancel
                        </a>
                    </div>

                </form>

            </div>
        </main>
    </div>

    <!-- Script for interactive elements -->
    <script>
        function togglePasswordVisibility() {
            const input = document.getElementById('staffPassword');
            const icon = document.getElementById('eyeIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>';
            } else {
                input.type = 'password';
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>';
            }
        }

        function previewProfileImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('imagePreview');
                    const placeholder = document.getElementById('imagePlaceholder');
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    if (placeholder) placeholder.classList.add('hidden');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>
