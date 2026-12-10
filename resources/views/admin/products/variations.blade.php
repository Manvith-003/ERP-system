<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Variations | Product Manager | POS System</title>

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

                <!-- Header Actions Row (Back, Title, Search & Add Variation Button) -->
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <!-- Left: Back Button & Title -->
                    <div class="flex items-center gap-4">
                        <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider transition-all shadow-xs hover:shadow cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            <span>BACK</span>
                        </a>
                        <div>
                            <h1 class="text-2xl font-bold text-slate-900 leading-tight">Variations</h1>
                            <p class="text-xs text-slate-500 mt-0.5">Manage product attributes, sizes, colors, and value options.</p>
                        </div>
                    </div>

                    <!-- Right: Search Bar & Add Button -->
                    <div class="flex flex-wrap items-center gap-2.5">
                        <!-- Search Bar -->
                        <form action="{{ route('admin.products.variations') }}" method="GET" class="inline-flex items-stretch rounded-md border border-slate-300 bg-white overflow-hidden shadow-2xs h-9">
                            <input 
                                type="text" 
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Search variation..." 
                                class="px-3 py-1.5 text-xs text-slate-700 placeholder:text-slate-400 focus:outline-none w-48 sm:w-60"
                            >
                            <button type="submit" class="px-3 bg-[#3b66c4] hover:bg-[#2f53a3] text-white flex items-center justify-center transition-colors cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </button>
                        </form>

                        <!-- Add Variation Button -->
                        <button type="button" onclick="openVariationModal()" class="inline-flex items-center gap-1 px-4 py-2 h-9 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-semibold transition-colors shadow-xs cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span>Add Variation</span>
                        </button>
                    </div>
                </div>

                <!-- Variations Data Table -->
                <div class="bg-white rounded-lg shadow-xs border border-slate-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <!-- Blue Table Header -->
                            <thead>
                                <tr class="bg-[#3b66c4] text-white uppercase text-[11px] font-semibold tracking-wider select-none">
                                    <th class="py-3 px-4 w-14">SL</th>
                                    <th class="py-3 px-4 min-w-[200px]">Variation Name</th>
                                    <th class="py-3 px-4 min-w-[320px]">Values</th>
                                    <th class="py-3 px-4 min-w-[120px]">Status</th>
                                    <th class="py-3 px-4 text-center min-w-[200px]">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700">
                                @forelse($variations as $index => $variation)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="py-4 px-4 text-slate-400 font-medium">{{ $variations->firstItem() + $index }}</td>
                                    <td class="py-4 px-4 font-bold text-slate-900">
                                        {{ $variation->name }}
                                    </td>
                                    <td class="py-4 px-4">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            @if(!empty($variation->values))
                                                @foreach($variation->values as $val)
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-slate-100 text-slate-700 border border-slate-200">{{ $val }}</span>
                                                @endforeach
                                            @else
                                                <span class="text-slate-400 italic">No values defined</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="py-4 px-4">
                                        @if($variation->status)
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-sm text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                                Enabled
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-sm text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                                Disabled
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4">
                                        <div class="flex items-center justify-center gap-1.5">
                                            <button 
                                                type="button" 
                                                onclick='openVariationModal({{ $variation->id }}, @json($variation->name), @json($variation->values ?? []), {{ $variation->status ? "true" : "false" }})' 
                                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded border border-indigo-300 text-indigo-600 bg-indigo-50/40 hover:bg-indigo-50 text-[11px] font-medium transition-colors cursor-pointer"
                                            >
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                Edit
                                            </button>
                                            
                                            <form action="{{ route('admin.products.variations.destroy', $variation->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this variation?');" class="inline">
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
                                    <td colspan="5" class="py-12 text-center text-slate-400">
                                        <div class="w-12 h-12 mx-auto mb-2 text-slate-300">
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                            </svg>
                                        </div>
                                        <span class="text-xs">No variations found</span>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="px-6 py-3.5 bg-white border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                        <div>
                            Showing <span class="font-semibold text-slate-800">{{ $variations->firstItem() ?? 0 }}</span> to <span class="font-semibold text-slate-800">{{ $variations->lastItem() ?? 0 }}</span> of <span class="font-semibold text-slate-800">{{ $variations->total() }}</span> results
                        </div>
                        <div>
                            {{ $variations->links() }}
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <!-- Add / Edit Variation Modal Dialog -->
    <div id="variationModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
        <!-- Backdrop overlay -->
        <div class="fixed inset-0 bg-black/50 backdrop-blur-[2px] transition-opacity" onclick="closeVariationModal()"></div>

        <!-- Modal Dialog Box -->
        <div class="relative bg-white rounded-lg shadow-2xl w-full max-w-[480px] overflow-hidden border border-slate-200 z-10 animate-in fade-in zoom-in-95 duration-150">
            <!-- Modal Header -->
            <div class="px-6 pt-5 pb-4 border-b border-slate-100 flex items-center justify-between">
                <h3 id="modalTitle" class="text-base font-bold text-slate-900 leading-none">
                    Add New Variation
                </h3>
                <button type="button" onclick="closeVariationModal()" class="text-slate-400 hover:text-slate-600 transition-colors p-1 rounded">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Modal Form -->
            <form id="variationForm" action="{{ route('admin.products.variations.store') }}" method="POST">
                @csrf
                <div id="methodSpoof"></div>

                <div class="p-6 space-y-5">
                    <!-- Variation Name -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                            <span class="text-rose-500">*</span> Variation Name
                        </label>
                        <input 
                            type="text" 
                            id="variationNameInput" 
                            name="name" 
                            placeholder="Please Enter Variation Name" 
                            class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white transition-all shadow-2xs"
                            required
                        >
                    </div>

                    <!-- Variation Status Toggle Switch -->
                    <div class="flex items-center justify-between pt-1">
                        <div>
                            <label class="block text-xs font-semibold text-slate-800">Status</label>
                            <p class="text-[11px] text-slate-400">Enable or disable this variation set</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer select-none">
                            <input type="checkbox" id="variationStatusSwitch" name="status" value="1" checked class="sr-only peer" onchange="updateVariationStatusLabel(this.checked)">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                            <span id="variationStatusLabel" class="ml-2.5 text-xs font-medium text-emerald-600">Enabled</span>
                        </label>
                    </div>

                    <!-- Variation Values Section -->
                    <div>
                        <div class="border-b border-slate-300 pb-2 mb-3">
                            <h4 class="text-xs font-bold text-slate-800">Variation Values</h4>
                        </div>

                        <!-- Dynamic Value Rows Container -->
                        <div id="variationValuesList" class="space-y-2.5 mb-3 max-h-48 overflow-y-auto pr-1">
                            <!-- Populated dynamically via JS -->
                        </div>

                        <!-- Add New Value Button -->
                        <button 
                            type="button" 
                            onclick="addVariationValueInput()"
                            class="w-full py-2.5 px-3 border border-dashed border-sky-400 hover:border-sky-500 bg-sky-50/20 hover:bg-sky-50/50 rounded text-sky-500 hover:text-sky-600 text-xs font-medium flex items-center justify-center gap-1.5 transition-colors cursor-pointer"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span>Add New Value</span>
                        </button>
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
                    <button type="button" onclick="closeVariationModal()" class="px-4 py-2 rounded-md border border-slate-300 hover:bg-slate-50 text-slate-700 bg-white text-xs font-semibold transition-colors shadow-2xs">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Interactivity Script -->
    <script>
        function updateVariationStatusLabel(isChecked) {
            const label = document.getElementById('variationStatusLabel');
            if (isChecked) {
                label.textContent = 'Enabled';
                label.className = 'ml-2.5 text-xs font-medium text-emerald-600';
            } else {
                label.textContent = 'Disabled';
                label.className = 'ml-2.5 text-xs font-medium text-slate-400';
            }
        }

        function createValueInputRow(val = '') {
            const div = document.createElement('div');
            div.className = 'flex items-center gap-2 value-row';
            div.innerHTML = `
                <input 
                    type="text" 
                    name="values[]" 
                    value="${val.replace(/"/g, '&quot;')}" 
                    placeholder="Enter value (e.g. Red, XL, 64GB)" 
                    class="flex-1 text-xs px-3.5 py-2 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white"
                    required
                >
                <button type="button" onclick="this.closest('.value-row').remove()" class="p-2 text-slate-400 hover:text-rose-500 transition-colors" title="Remove value">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            `;
            return div;
        }

        function addVariationValueInput(val = '') {
            const list = document.getElementById('variationValuesList');
            const row = createValueInputRow(val);
            list.appendChild(row);
            const input = row.querySelector('input');
            if (!val) input.focus();
        }

        function openVariationModal(id = null, name = '', values = [], isEnabled = true) {
            const modal = document.getElementById('variationModal');
            const form = document.getElementById('variationForm');
            const methodSpoof = document.getElementById('methodSpoof');
            const title = document.getElementById('modalTitle');
            const nameInput = document.getElementById('variationNameInput');
            const statusSwitch = document.getElementById('variationStatusSwitch');
            const valuesList = document.getElementById('variationValuesList');
            const submitBtnText = document.getElementById('submitBtnText');

            valuesList.innerHTML = '';

            if (id) {
                title.textContent = 'Edit Variation';
                form.action = `/admin/products/variations/${id}`;
                methodSpoof.innerHTML = '<input type="hidden" name="_method" value="PUT">';
                nameInput.value = name;
                statusSwitch.checked = isEnabled;
                updateVariationStatusLabel(isEnabled);
                submitBtnText.textContent = 'Update';

                if (values && values.length > 0) {
                    values.forEach(v => addVariationValueInput(v));
                } else {
                    addVariationValueInput();
                }
            } else {
                title.textContent = 'Add New Variation';
                form.action = "{{ route('admin.products.variations.store') }}";
                methodSpoof.innerHTML = '';
                nameInput.value = '';
                statusSwitch.checked = true;
                updateVariationStatusLabel(true);
                submitBtnText.textContent = 'Create';
                addVariationValueInput();
            }

            modal.classList.remove('hidden');
            setTimeout(() => nameInput.focus(), 50);
        }

        function closeVariationModal() {
            const modal = document.getElementById('variationModal');
            modal.classList.add('hidden');
        }

        // Close on Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeVariationModal();
        });
    </script>
</body>
</html>
