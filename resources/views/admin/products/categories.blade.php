<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Categories | Product Manager | POS System</title>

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
<body class="min-h-screen lg:h-full bg-slate-50 text-slate-800 antialiased flex overflow-x-hidden overflow-y-auto lg:overflow-hidden">

    <!-- Reusable Sidebar -->
    @include('admin.sidebar')

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 min-h-screen lg:h-full lg:overflow-hidden">
        
        <!-- Top Navigation Bar -->
        <header class="h-16 border-b border-slate-800/80 bg-[#071322] shrink-0">
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto bg-slate-50 p-6 sm:p-8">
            <div class="max-w-[1400px] mx-auto space-y-6">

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
                    <div class="p-3.5 bg-rose-50 border border-rose-200 text-rose-800 rounded-md text-xs">
                        <div class="font-bold mb-1">Please fix the following errors:</div>
                        <ul class="list-disc list-inside space-y-0.5 text-rose-700">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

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
                            <h1 class="text-2xl font-bold text-slate-900 leading-tight">Categories</h1>
                            <p class="text-xs text-slate-500 mt-0.5">Manage hierarchical product groups and classifications.</p>
                        </div>
                    </div>

                    <!-- Right: Search Bar & Actions -->
                    <div class="flex flex-wrap items-center gap-2.5">
                        <!-- Search Bar -->
                        <form method="GET" action="{{ route('admin.products.categories') }}" class="inline-flex items-stretch rounded-md border border-slate-300 bg-white overflow-hidden shadow-2xs h-9">
                            <input 
                                type="text" 
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Category Name / Slug" 
                                class="px-3 py-1.5 text-xs text-slate-700 placeholder:text-slate-400 focus:outline-none w-48 sm:w-60"
                            >
                            @if(request('search'))
                                <a href="{{ route('admin.products.categories') }}" class="px-2 text-slate-400 hover:text-slate-600 flex items-center justify-center text-xs" title="Clear Search">×</a>
                            @endif
                            <button type="submit" class="px-3 bg-[#3b66c4] hover:bg-[#2f53a3] text-white flex items-center justify-center transition-colors cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </button>
                        </form>

                        <!-- Import Button -->
                        <button type="button" class="inline-flex items-center gap-1.5 px-3.5 py-2 h-9 rounded-md bg-white border border-slate-300 hover:bg-slate-50 text-xs font-semibold text-slate-700 transition-colors shadow-2xs cursor-pointer">
                            <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                            <span>Import</span>
                        </button>

                        <!-- Export Button -->
                        <button type="button" class="inline-flex items-center gap-1.5 px-3.5 py-2 h-9 rounded-md bg-white border border-slate-300 hover:bg-slate-50 text-xs font-semibold text-slate-700 transition-colors shadow-2xs cursor-pointer">
                            <svg class="w-3.5 h-3.5 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            <span>Export</span>
                        </button>

                        <!-- Create Category Button (Opens Modal) -->
                        <button type="button" onclick="openCategoryModal()" class="inline-flex items-center gap-1 px-4 py-2 h-9 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-semibold transition-colors shadow-xs cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span>Create Category</span>
                        </button>
                    </div>
                </div>

                <!-- Categories Data Table -->
                <div class="bg-white rounded-lg shadow-xs border border-slate-200 overflow-hidden">
                    <!-- Mobile Card View -->
                    <div class="md:hidden divide-y divide-slate-100">
                        @forelse($categories as $category)
                            <div class="p-4 flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    @if($category->logo)
                                        <img src="{{ asset('storage/' . $category->logo) }}" alt="{{ $category->name }}" class="w-10 h-10 rounded-lg object-cover border border-slate-200 shrink-0">
                                    @else
                                        <div class="w-10 h-10 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-400 text-[10px] font-bold shrink-0">CAT</div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-slate-900 truncate">{{ $category->name }}</p>
                                        <p class="text-[11px] text-slate-500 font-mono truncate">{{ $category->slug }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <button type="button" onclick='openCategoryModal(@json($category))' class="px-2.5 py-1 rounded border border-blue-300 text-blue-600 bg-blue-50/40 text-[11px] font-medium cursor-pointer">Edit</button>
                                </div>
                            </div>
                        @empty
                            <div class="p-8 text-center text-xs text-slate-400">No categories found.</div>
                        @endforelse
                    </div>

                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <!-- Blue Table Header -->
                            <thead>
                                <tr class="bg-[#3b66c4] text-white uppercase text-[11px] font-semibold tracking-wider select-none">
                                    <th class="py-3 px-4 w-14">SL</th>
                                    <th class="py-3 px-4 min-w-[220px]">Category</th>
                                    <th class="py-3 px-4 min-w-[180px]">Slug</th>
                                    <th class="py-3 px-4 min-w-[180px]">Parent Category</th>
                                    <th class="py-3 px-4 min-w-[120px]">Status</th>
                                    <th class="py-3 px-4 text-center min-w-[220px]">Actions</th>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700">
                                @forelse($categories as $index => $category)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="py-4 px-4 text-slate-400 font-medium">{{ $categories->firstItem() + $index }}</td>
                                    <td class="py-4 px-4">
                                        <div class="flex items-center gap-3">
                                            @if($category->logo)
                                                <img src="{{ $category->logo_url }}" alt="{{ $category->name }}" class="w-9 h-9 rounded-md object-cover border border-slate-200">
                                            @else
                                                <div class="w-9 h-9 rounded-md bg-blue-50 border border-blue-200 flex items-center justify-center font-bold text-blue-600 text-xs">
                                                    {{ strtoupper(substr($category->name, 0, 2)) }}
                                                </div>
                                            @endif
                                            <div>
                                                <div class="font-bold text-slate-900">{{ $category->name }}</div>
                                                <div class="text-[11px] text-slate-400 mt-0.5">{{ $category->description ?? 'No description' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 text-slate-600 font-mono text-[11px]">
                                        {{ $category->slug }}
                                    </td>
                                    <td class="py-4 px-4">
                                        @if($category->parent)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-blue-50 text-blue-700 border border-blue-200">
                                                {{ $category->parent->name }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                                Root Category
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4">
                                        @php $isEnabled = $category->status === 'enabled'; @endphp
                                        <form action="{{ route('admin.products.categories.toggle-status', $category->id) }}" method="POST" class="inline-flex items-center">
                                            @csrf
                                            <button type="submit" title="{{ $isEnabled ? 'Click to Disable' : 'Click to Enable' }}" class="inline-flex items-center gap-2 cursor-pointer focus:outline-none">
                                                <span class="relative inline-flex h-5 w-9 shrink-0 items-center rounded-full transition-colors duration-200 {{ $isEnabled ? 'bg-emerald-500' : 'bg-slate-300' }}">
                                                    <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow-xs transition-transform duration-200 {{ $isEnabled ? 'translate-x-4.5' : 'translate-x-0.5' }}"></span>
                                                </span>
                                                <span class="text-[11px] font-semibold {{ $isEnabled ? 'text-emerald-700' : 'text-slate-500' }}">
                                                    {{ $isEnabled ? 'Enabled' : 'Disabled' }}
                                                </span>
                                            </button>
                                        </form>
                                    </td>
                                    <td class="py-4 px-4">
                                        <div class="flex items-center justify-center gap-1.5">
                                            <button type="button" onclick="showCategoryDetails({{ json_encode($category) }})" class="inline-flex items-center gap-1 px-2.5 py-1 rounded border border-sky-300 text-sky-600 bg-sky-50/40 hover:bg-sky-50 text-[11px] font-medium transition-colors cursor-pointer">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                Details
                                            </button>
                                            <button type="button" onclick="editCategory({{ json_encode($category) }})" class="inline-flex items-center gap-1 px-2.5 py-1 rounded border border-indigo-300 text-indigo-600 bg-indigo-50/40 hover:bg-indigo-50 text-[11px] font-medium transition-colors cursor-pointer">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                Edit
                                            </button>
                                            <form action="{{ route('admin.products.categories.destroy', $category->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete category {{ $category->name }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1 rounded border border-rose-300 text-rose-600 bg-rose-50/40 hover:bg-rose-50 text-[11px] font-medium transition-colors cursor-pointer">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-slate-400 font-medium">
                                        No categories found. <button type="button" onclick="openCategoryModal()" class="text-blue-600 hover:underline">Create a new category</button>.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="px-6 py-3.5 bg-white border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                        <div>
                            Showing <span class="font-semibold text-slate-800">{{ $categories->firstItem() ?? 0 }}</span> to <span class="font-semibold text-slate-800">{{ $categories->lastItem() ?? 0 }}</span> of <span class="font-semibold text-slate-800">{{ $categories->total() }}</span> results
                        </div>
                        <div class="flex items-center gap-1">
                            {{ $categories->links() }}
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <!-- Add / Edit Category Modal Dialog -->
    <div id="categoryModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
        <!-- Backdrop overlay -->
        <div class="fixed inset-0 bg-black/50 backdrop-blur-[2px] transition-opacity" onclick="closeCategoryModal()"></div>

        <!-- Modal Dialog Box -->
        <div class="relative bg-white rounded-lg shadow-2xl w-full max-w-[480px] overflow-hidden border border-slate-200 z-10 animate-in fade-in zoom-in-95 duration-150">
            <!-- Modal Header -->
            <div class="px-6 pt-5 pb-4 border-b border-slate-100 flex items-center justify-between">
                <h3 id="modalTitle" class="text-base font-bold text-slate-900 leading-none">
                    Add New Category
                </h3>
                <button type="button" onclick="closeCategoryModal()" class="text-slate-400 hover:text-slate-600 transition-colors p-1 rounded">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Modal Form -->
            <form id="categoryForm" action="{{ route('admin.products.categories.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div id="methodSpoofContainer"></div>
                <div class="p-6 space-y-5">
                    <!-- Parent Category Dropdown -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                            Parent Category
                        </label>
                        <div class="relative">
                            <select 
                                id="parentCategorySelect"
                                name="parent_id" 
                                class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-700 bg-white appearance-none pr-8 cursor-pointer"
                            >
                                <option value="" selected>Select Category...</option>
                                @foreach($parentCategories as $parent)
                                    <option value="{{ $parent->id }}">{{ $parent->name }}</option>
                                @endforeach
                            </select>
                            <svg class="w-3.5 h-3.5 text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                        <p class="text-[11px] text-blue-500 mt-1">Leave it blank to create parent category</p>
                    </div>

                    <!-- Category Name -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                            <span class="text-rose-500">*</span> Name
                        </label>
                        <input 
                            type="text" 
                            id="categoryNameInput" 
                            name="name" 
                            placeholder="Please Enter Name" 
                            class="w-full text-xs px-3.5 py-2.5 rounded border border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 placeholder:text-slate-400 text-slate-800 bg-white transition-all shadow-2xs"
                            required
                            oninput="autoGenerateCategorySlug(this.value)"
                        >
                    </div>

                    <!-- Category Slug -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                            <span class="text-rose-500">*</span> Slug
                        </label>
                        <input 
                            type="text" 
                            id="categorySlugInput" 
                            name="slug" 
                            placeholder="Please Enter Slug" 
                            class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white transition-all shadow-2xs"
                            required
                        >
                    </div>

                    <!-- Description -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-800 mb-1.5">Description</label>
                        <textarea 
                            id="categoryDescriptionInput" 
                            name="description" 
                            rows="2"
                            placeholder="Short description..." 
                            class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white transition-all shadow-2xs"
                        ></textarea>
                    </div>

                    <!-- Category Status Toggle Switch -->
                    <div class="flex items-center justify-between pt-1">
                        <div>
                            <label class="block text-xs font-semibold text-slate-800">Status</label>
                            <p class="text-[11px] text-slate-400">Enable or disable this category in the catalog</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer select-none">
                            <input type="checkbox" id="categoryStatusSwitch" name="status" value="enabled" checked class="sr-only peer" onchange="updateCategoryStatusLabel(this.checked)">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                            <span id="categoryStatusLabel" class="ml-2.5 text-xs font-medium text-emerald-600">Enabled</span>
                        </label>
                    </div>

                    <!-- Category Logo Upload Box -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-800 mb-2">Category Logo</label>
                        <div class="flex items-center gap-4">
                            <label class="flex flex-col items-center justify-center w-24 h-24 border-2 border-dashed border-slate-300 rounded-lg cursor-pointer hover:border-blue-500 hover:bg-slate-50/50 transition-colors group relative overflow-hidden shrink-0">
                                <div id="uploadPlaceholder" class="flex flex-col items-center justify-center text-slate-400 group-hover:text-blue-500">
                                    <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    <span class="text-xs font-medium">Upload</span>
                                </div>
                                <img id="logoPreviewImg" src="" class="absolute inset-0 w-full h-full object-cover hidden">
                                <input type="file" id="categoryLogoInput" name="logo" class="hidden" accept="image/*" onchange="previewCategoryLogo(this)">
                            </label>
                            <div class="text-[11px] text-slate-400 leading-relaxed">
                                Upload a clean category icon or image.<br>Max 2MB (JPG, PNG, WEBP, SVG).
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="px-6 py-4 bg-slate-50/50 border-t border-slate-100 flex items-center justify-end gap-2.5">
                    <button type="submit" class="inline-flex items-center gap-1.5 px-6 py-2 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-semibold transition-all shadow-xs hover:shadow cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                        </svg>
                        <span id="submitBtnText">Create</span>
                    </button>
                    <button type="button" onclick="closeCategoryModal()" class="px-4 py-2 rounded-md border border-slate-300 hover:bg-slate-50 text-slate-700 bg-white text-xs font-semibold transition-colors shadow-2xs">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Category Details Modal -->
    <div id="categoryDetailsModal" class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl max-w-md w-full overflow-hidden border border-slate-100 animate-in fade-in zoom-in-95 duration-150">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                <h3 class="font-bold text-slate-900 text-sm">Category Details</h3>
                <button type="button" onclick="closeDetailsModal()" class="text-slate-400 hover:text-slate-600 text-lg leading-none cursor-pointer">×</button>
            </div>
            <div class="p-6 space-y-4 text-xs">
                <div class="flex items-center gap-4">
                    <div id="detailsLogoContainer" class="w-14 h-14 rounded-lg bg-blue-50 border border-blue-200 text-blue-600 font-bold text-lg flex items-center justify-center overflow-hidden shrink-0">
                        <span id="detailsLogoText">CA</span>
                        <img id="detailsLogoImg" src="" class="w-full h-full object-cover hidden">
                    </div>
                    <div>
                        <h4 id="detailsName" class="text-base font-bold text-slate-900"></h4>
                        <p id="detailsSlug" class="text-slate-500 font-mono text-[11px]"></p>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 grid grid-cols-2 gap-4">
                    <div>
                        <span class="text-slate-400 block text-[11px]">Parent Category</span>
                        <span id="detailsParent" class="font-semibold text-slate-800">Root Category</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[11px]">Status</span>
                        <span id="detailsStatus" class="font-semibold capitalize text-slate-800">Enabled</span>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100">
                    <span class="text-slate-400 block text-[11px]">Description</span>
                    <p id="detailsDescription" class="text-slate-700 mt-1 leading-relaxed">—</p>
                </div>
            </div>
            <div class="p-4 bg-slate-50 border-t border-slate-100 flex justify-end">
                <button type="button" onclick="closeDetailsModal()" class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 font-semibold rounded-md text-xs cursor-pointer">
                    Close
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Interactivity Script -->
    <script>
        function updateCategoryStatusLabel(isChecked) {
            const label = document.getElementById('categoryStatusLabel');
            if (isChecked) {
                label.textContent = 'Enabled';
                label.className = 'ml-2.5 text-xs font-medium text-emerald-600';
            } else {
                label.textContent = 'Disabled';
                label.className = 'ml-2.5 text-xs font-medium text-slate-400';
            }
        }

        function previewCategoryLogo(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.getElementById('logoPreviewImg');
                    img.src = e.target.result;
                    img.classList.remove('hidden');
                    document.getElementById('uploadPlaceholder').classList.add('hidden');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function openCategoryModal() {
            const modal = document.getElementById('categoryModal');
            const form = document.getElementById('categoryForm');
            const spoofContainer = document.getElementById('methodSpoofContainer');

            form.action = "{{ route('admin.products.categories.store') }}";
            spoofContainer.innerHTML = '';

            document.getElementById('modalTitle').textContent = 'Add New Category';
            document.getElementById('categoryNameInput').value = '';
            document.getElementById('categorySlugInput').value = '';
            document.getElementById('categoryDescriptionInput').value = '';
            document.getElementById('parentCategorySelect').value = '';
            document.getElementById('categoryStatusSwitch').checked = true;
            updateCategoryStatusLabel(true);
            document.getElementById('submitBtnText').textContent = 'Create';

            document.getElementById('logoPreviewImg').src = '';
            document.getElementById('logoPreviewImg').classList.add('hidden');
            document.getElementById('uploadPlaceholder').classList.remove('hidden');
            document.getElementById('categoryLogoInput').value = '';

            modal.classList.remove('hidden');
            setTimeout(() => document.getElementById('categoryNameInput').focus(), 50);
        }

        function editCategory(category) {
            const modal = document.getElementById('categoryModal');
            const form = document.getElementById('categoryForm');
            const spoofContainer = document.getElementById('methodSpoofContainer');

            form.action = "/admin/products/categories/" + category.id;
            spoofContainer.innerHTML = '<input type="hidden" name="_method" value="PUT">';

            document.getElementById('modalTitle').textContent = 'Edit Category';
            document.getElementById('categoryNameInput').value = category.name || '';
            document.getElementById('categorySlugInput').value = category.slug || '';
            document.getElementById('categoryDescriptionInput').value = category.description || '';
            document.getElementById('parentCategorySelect').value = category.parent_id || '';
            
            const isEnabled = category.status === 'enabled';
            document.getElementById('categoryStatusSwitch').checked = isEnabled;
            updateCategoryStatusLabel(isEnabled);
            document.getElementById('submitBtnText').textContent = 'Update';

            const previewImg = document.getElementById('logoPreviewImg');
            const placeholder = document.getElementById('uploadPlaceholder');
            if (category.logo) {
                previewImg.src = '/storage/' + category.logo;
                previewImg.classList.remove('hidden');
                placeholder.classList.add('hidden');
            } else {
                previewImg.src = '';
                previewImg.classList.add('hidden');
                placeholder.classList.remove('hidden');
            }

            modal.classList.remove('hidden');
            setTimeout(() => document.getElementById('categoryNameInput').focus(), 50);
        }

        function closeCategoryModal() {
            document.getElementById('categoryModal').classList.add('hidden');
        }

        function showCategoryDetails(category) {
            document.getElementById('detailsName').innerText = category.name || '—';
            document.getElementById('detailsSlug').innerText = category.slug || '—';
            document.getElementById('detailsDescription').innerText = category.description || '—';
            document.getElementById('detailsStatus').innerText = (category.status || 'enabled').toUpperCase();
            document.getElementById('detailsParent').innerText = category.parent ? category.parent.name : 'Root Category';

            const logoText = document.getElementById('detailsLogoText');
            const logoImg = document.getElementById('detailsLogoImg');

            if (category.logo) {
                logoImg.src = '/storage/' + category.logo;
                logoImg.classList.remove('hidden');
                logoText.classList.add('hidden');
            } else {
                logoText.innerText = (category.name || 'CA').substring(0, 2).toUpperCase();
                logoText.classList.remove('hidden');
                logoImg.classList.add('hidden');
            }

            document.getElementById('categoryDetailsModal').classList.remove('hidden');
        }

        function closeDetailsModal() {
            document.getElementById('categoryDetailsModal').classList.add('hidden');
        }

        function autoGenerateCategorySlug(val) {
            const slugInput = document.getElementById('categorySlugInput');
            slugInput.value = val.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)+/g, '');
        }

        // Close modals on Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeCategoryModal();
                closeDetailsModal();
            }
        });
    </script>
</body>
</html>
