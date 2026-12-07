<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($role) ? 'Edit Role' : 'Add New Role' }} | Settings | ERP System</title>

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

                <!-- Header Actions Row (Back, Title) -->
                <div class="flex items-center gap-4">
                    <a href="{{ route('admin.settings.roles.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider transition-all shadow-xs hover:shadow cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        <span>BACK</span>
                    </a>
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900 leading-tight">
                            {{ isset($role) ? 'Edit Role: ' . $role->display_name : 'Add New Role' }}
                        </h1>
                        <p class="text-xs text-slate-500 mt-0.5">Configure role identity, system slug, description, and module permissions matrix.</p>
                    </div>
                </div>

                <!-- Flash Message Alerts & Validation Errors -->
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
                    <div class="p-3.5 bg-rose-50 border border-rose-200 text-rose-800 rounded-md text-xs">
                        <div class="font-bold mb-1">Please fix the following errors:</div>
                        <ul class="list-disc list-inside space-y-0.5 text-rose-700">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Role Form Card -->
                <div class="bg-white rounded-lg shadow-xs border border-slate-200 overflow-hidden">
                    <form action="{{ isset($role) ? route('admin.settings.roles.update', $role->id) : route('admin.settings.roles.store') }}" method="POST">
                        @csrf
                        @if(isset($role))
                            @method('PUT')
                        @endif

                        <div class="p-6 sm:p-8 space-y-6">
                            <!-- Display Name & Role Name Row -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                        <span class="text-rose-500">*</span> Display Name
                                    </label>
                                    <input 
                                        type="text" 
                                        id="roleDisplayNameInput" 
                                        name="display_name" 
                                        value="{{ old('display_name', $role->display_name ?? '') }}"
                                        placeholder="Please Enter Display Name (e.g. Sales Manager)" 
                                        class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 placeholder:text-slate-400 text-slate-800 bg-white transition-all shadow-2xs h-[42px]"
                                        required
                                        oninput="autoGenerateRoleSlug(this.value)"
                                    >
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                        <span class="text-rose-500">*</span> Role Name (Slug)
                                    </label>
                                    <input 
                                        type="text" 
                                        id="roleNameInput" 
                                        name="name" 
                                        value="{{ old('name', $role->name ?? '') }}"
                                        placeholder="Please Enter Role Name (e.g. sales-manager)" 
                                        class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 placeholder:text-slate-400 text-slate-800 bg-white transition-all shadow-2xs font-mono h-[42px]"
                                        required
                                    >
                                </div>
                            </div>

                            <!-- Description -->
                            <div>
                                <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                    Description
                                </label>
                                <textarea 
                                    id="roleDescInput" 
                                    name="description" 
                                    rows="3" 
                                    placeholder="Please Enter Description" 
                                    class="w-full text-xs p-3.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 placeholder:text-slate-400 text-slate-800 bg-white transition-all shadow-2xs resize-y"
                                >{{ old('description', $role->description ?? '') }}</textarea>
                            </div>

                            <!-- Permissions Matrix Section -->
                            <div class="pt-4 border-t border-slate-100">
                                <div class="flex items-center justify-between pb-4">
                                    <div>
                                        <h3 class="text-sm font-bold text-slate-900">Permissions Matrix</h3>
                                        <p class="text-xs text-slate-500 mt-0.5">Select modules and actions allowed for this role.</p>
                                    </div>
                                    <button type="button" onclick="toggleSelectAllPermissions(this)" class="inline-flex items-center gap-1.5 text-xs text-blue-600 hover:text-blue-800 font-semibold cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <span id="selectAllBtnText">Select All Permissions</span>
                                    </button>
                                </div>

                                <!-- Permissions Grid Table -->
                                <div class="rounded-lg border border-slate-200 overflow-hidden divide-y divide-slate-100 text-xs bg-slate-50/30">
                                    <div class="py-2.5 px-4 bg-slate-100 font-semibold text-slate-700 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                        <span class="sm:w-60">Module</span>
                                        <div class="flex-1 grid grid-cols-2 sm:grid-cols-4 gap-4 text-center sm:text-left">
                                            <span>View</span>
                                            <span>Add</span>
                                            <span>Edit</span>
                                            <span>Delete</span>
                                        </div>
                                    </div>

                                    @php
                                        $currentPermissions = old('permissions', $role->permissions ?? []);
                                    @endphp

                                    @foreach($modules as $module)
                                        @php
                                            $modSlug = Str::slug($module['name']);
                                        @endphp
                                        <div class="py-3 px-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-white transition-colors">
                                            <span class="font-medium text-slate-800 sm:w-60 flex items-center gap-2">
                                                <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                                {{ $module['name'] }}
                                            </span>
                                            <div class="flex-1 grid grid-cols-2 sm:grid-cols-4 gap-4 text-slate-600">
                                                @foreach(['View', 'Add', 'Edit', 'Delete'] as $action)
                                                    @if(in_array($action, $module['actions']))
                                                        @php
                                                            $permKey = $modSlug . '.' . strtolower($action);
                                                            $checked = is_array($currentPermissions) && in_array($permKey, $currentPermissions);
                                                        @endphp
                                                        <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                                                            <input 
                                                                type="checkbox" 
                                                                name="permissions[]" 
                                                                value="{{ $permKey }}" 
                                                                {{ $checked ? 'checked' : '' }}
                                                                class="perm-checkbox rounded border-slate-300 text-blue-600 focus:ring-0 cursor-pointer w-4 h-4"
                                                            >
                                                            <span>{{ $action }}</span>
                                                        </label>
                                                    @else
                                                        <div></div>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Card Footer -->
                        <div class="px-6 sm:px-8 py-4 bg-slate-50 border-t border-slate-200 flex items-center justify-end gap-3">
                            <a href="{{ route('admin.settings.roles.index') }}" class="px-5 py-2.5 rounded-md border border-slate-300 hover:bg-white text-slate-700 bg-slate-50 text-xs font-semibold transition-colors shadow-2xs cursor-pointer">
                                Cancel
                            </a>
                            <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider transition-all shadow-xs hover:shadow cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                                </svg>
                                <span>{{ isset($role) ? 'Update Role' : 'Create Role' }}</span>
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </main>
    </div>

    <!-- Scripts -->
    <script>
        function autoGenerateRoleSlug(val) {
            @if(!isset($role))
                const roleNameInput = document.getElementById('roleNameInput');
                roleNameInput.value = val.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)+/g, '');
            @endif
        }

        let allSelected = false;
        function toggleSelectAllPermissions(btn) {
            allSelected = !allSelected;
            const checkboxes = document.querySelectorAll('.perm-checkbox');
            checkboxes.forEach(cb => cb.checked = allSelected);
            document.getElementById('selectAllBtnText').textContent = allSelected ? 'Deselect All Permissions' : 'Select All Permissions';
        }
    </script>
</body>
</html>
