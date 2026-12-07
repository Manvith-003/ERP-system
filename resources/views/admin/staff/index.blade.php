<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Staff Members | ERP System</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
        .sidebar-item {
            color: #94a3b8;
            background-color: transparent;
            transition: all 0.15s ease-in-out;
            cursor: pointer;
        }
        .sidebar-item:hover {
            color: #ffffff !important;
            background-color: rgba(255, 255, 255, 0.08) !important;
        }
        .sidebar-item:hover svg {
            color: #ffffff !important;
        }
        .sidebar-item.active {
            background-color: #2563eb !important;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35);
        }
        .sidebar-item.active svg {
            color: #ffffff !important;
        }

        .sidebar-subitem {
            color: #94a3b8;
            background-color: transparent;
            transition: all 0.15s ease-in-out;
        }
        .sidebar-subitem:hover {
            color: #ffffff !important;
            background-color: rgba(255, 255, 255, 0.07) !important;
        }
        .sidebar-subitem:hover svg {
            color: #ffffff !important;
        }
        .sidebar-subitem.active {
            background-color: #2563eb !important;
            color: #ffffff !important;
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.35);
        }
        .sidebar-subitem.active svg {
            color: #ffffff !important;
        }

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

                <!-- Header Actions Row (Back, Title, Search & Action Buttons) -->
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <!-- Left: Back Button & Title -->
                    <div class="flex items-center gap-4">
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider transition-all shadow-xs hover:shadow cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            <span>BACK</span>
                        </a>
                        <div>
                            <h1 class="text-2xl font-bold text-slate-900 leading-tight">Staff Members</h1>
                            <p class="text-xs text-slate-500 mt-0.5">Manage employees, assigned roles, warehouses, and account access.</p>
                        </div>
                    </div>

                    <!-- Right: Search Bar & Actions -->
                    <div class="flex flex-wrap items-center gap-2.5">
                        <!-- Search Bar -->
                        <form action="{{ route('admin.staff.index') }}" method="GET" class="inline-flex items-stretch rounded-md border border-slate-300 bg-white overflow-hidden shadow-2xs h-9">
                            <input 
                                type="text" 
                                name="search"
                                value="{{ request('search', '') }}"
                                placeholder="Staff Name / Email / Phone" 
                                class="px-3 py-1.5 text-xs text-slate-700 placeholder:text-slate-400 focus:outline-none w-48 sm:w-60"
                            >
                            <button type="submit" class="px-3 bg-[#3b66c4] hover:bg-[#2f53a3] text-white flex items-center justify-center transition-colors cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </button>
                        </form>

                        @if(request('search'))
                            <a href="{{ route('admin.staff.index') }}" class="inline-flex items-center gap-1 px-3 py-2 h-9 rounded-md bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors">
                                Clear
                            </a>
                        @endif

                        <!-- Add Staff Button -->
                        <a href="{{ route('admin.staff.create') }}" class="inline-flex items-center gap-1 px-4 py-2 h-9 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-semibold transition-colors shadow-xs cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span>Add Staff</span>
                        </a>
                    </div>
                </div>

                <!-- Flash Messages Alert -->
                @if(session('success'))
                    <div class="p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-md text-xs flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">×</button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="p-3.5 bg-rose-50 border border-rose-200 text-rose-800 rounded-md text-xs flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            <span>{{ session('error') }}</span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700">×</button>
                    </div>
                @endif

                <!-- Staff Members Data Table -->
                <div class="bg-white rounded-lg shadow-xs border border-slate-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <!-- Blue Table Header -->
                            <thead>
                                <tr class="bg-[#3b66c4] text-white uppercase text-[11px] font-semibold tracking-wider select-none">
                                    <th class="py-3 px-4 w-14">SL</th>
                                    <th class="py-3 px-4 min-w-[220px]">Staff Member</th>
                                    <th class="py-3 px-4 min-w-[180px]">Contact Info</th>
                                    <th class="py-3 px-4 min-w-[140px]">Role</th>
                                    <th class="py-3 px-4 min-w-[200px]">Warehouse</th>
                                    <th class="py-3 px-4 min-w-[110px]">Status</th>
                                    <th class="py-3 px-4 text-center min-w-[160px]">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700">
                                @forelse($staffMembers as $index => $staff)
                                    <tr class="hover:bg-slate-50/80 transition-colors">
                                        <td class="py-4 px-4 text-slate-400 font-medium">
                                            {{ $staffMembers->firstItem() + $index }}
                                        </td>
                                        <td class="py-4 px-4">
                                            <div class="flex items-center gap-3">
                                                @if($staff->profile_image)
                                                    <img src="{{ asset('storage/' . $staff->profile_image) }}" alt="{{ $staff->name }}" class="w-9 h-9 rounded-full object-cover border border-slate-200">
                                                @else
                                                    <div class="w-9 h-9 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center text-xs border border-blue-200">
                                                        {{ $staff->initials }}
                                                    </div>
                                                @endif
                                                <div>
                                                    <div class="font-bold text-slate-900">{{ $staff->name }}</div>
                                                    <div class="text-[11px] text-slate-400 mt-0.5">{{ $staff->staff_code ?? ('EMP-' . (1000 + $staff->id)) }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-4 px-4">
                                            <div class="font-medium text-slate-800">{{ $staff->email }}</div>
                                            <div class="text-[11px] text-slate-400 mt-0.5">{{ $staff->phone_number ?? '-' }}</div>
                                        </td>
                                        <td class="py-4 px-4">
                                            @if($staff->role)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-purple-50 text-purple-700 border border-purple-200">
                                                    {{ $staff->role->display_name }}
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                                    Administrator
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-4 px-4 font-medium text-slate-700">
                                            {{ $staff->warehouse->name ?? 'All Warehouses / Default' }}
                                        </td>
                                        <td class="py-4 px-4">
                                            @if($staff->is_active)
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-sm text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                                    Enabled
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-sm text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                                    <svg class="w-3 h-3 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                                                    Disabled
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-4 px-4">
                                            <div class="flex items-center justify-center gap-1.5">
                                                <a href="{{ route('admin.staff.edit', $staff) }}" class="inline-flex items-center gap-1 px-2.5 py-1 rounded border border-indigo-300 text-indigo-600 bg-indigo-50/40 hover:bg-indigo-50 text-[11px] font-medium transition-colors">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                    Edit
                                                </a>
                                                @if($staff->id !== 1 && auth('admin')->id() !== $staff->id)
                                                    <form action="{{ route('admin.staff.destroy', $staff) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this staff member?');" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1 rounded border border-rose-300 text-rose-600 bg-rose-50/40 hover:bg-rose-50 text-[11px] font-medium transition-colors cursor-pointer">
                                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                            Delete
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="py-12 text-center text-slate-400">
                                            <svg class="w-10 h-10 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                            </svg>
                                            <p class="font-medium text-slate-600 text-xs">No staff members found.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($staffMembers->hasPages() || $staffMembers->total() > 0)
                        <div class="px-6 py-3.5 bg-white border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                            <div>
                                Showing <span class="font-semibold text-slate-800">{{ $staffMembers->firstItem() ?? 0 }}</span> to <span class="font-semibold text-slate-800">{{ $staffMembers->lastItem() ?? 0 }}</span> of <span class="font-semibold text-slate-800">{{ $staffMembers->total() }}</span> results
                            </div>
                            <div>
                                {{ $staffMembers->links() }}
                            </div>
                        </div>
                    @endif
                </div>

            </div>
        </main>
    </div>

</body>
</html>
