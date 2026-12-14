<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sales Persons | POS System</title>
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
        .sidebar-item.active { background-color: #2563eb !important; color: #ffffff !important; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35); }
        .sidebar-subitem { color: #94a3b8; background-color: transparent; transition: all 0.15s ease-in-out; }
        .sidebar-subitem:hover { color: #ffffff !important; background-color: rgba(255, 255, 255, 0.07) !important; }
        .sidebar-subitem.active { background-color: #2563eb !important; color: #ffffff !important; font-weight: 600; }
    </style>
</head>
<body class="min-h-screen lg:h-full bg-white text-slate-800 antialiased flex overflow-x-hidden overflow-y-auto lg:overflow-hidden">

    @include('admin.sidebar')

    <div class="flex-1 flex flex-col min-w-0 min-h-screen lg:h-full lg:overflow-hidden bg-white">
        <header class="h-16 border-b border-slate-800/80 bg-[#071322] shrink-0 flex items-center justify-end px-6"><a href="{{ route('admin.pos') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider shadow-xs transition-colors"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg><span>POS</span></a></header>

        <main class="flex-1 overflow-y-auto bg-white p-6 lg:px-8">
            <div class="w-full space-y-6">

                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider">← BACK</a>
                        <div>
                            <h1 class="text-2xl font-bold text-slate-900">Sales Persons</h1>
                            <p class="text-xs text-slate-500 mt-0.5">Manage sales persons (no login required).</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <form action="{{ route('admin.sales-persons.index') }}" method="GET" class="flex items-center">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Name / ID / Mobile..." class="text-xs px-3.5 py-2 border border-slate-200 rounded-l-md focus:outline-none focus:border-blue-500 w-52">
                            <button type="submit" class="px-3 py-2 bg-[#2563eb] text-white text-xs rounded-r-md hover:bg-blue-700 cursor-pointer">Search</button>
                        </form>
                        <button type="button" onclick="openSpModal()" class="px-4 py-2 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider cursor-pointer">+ Add Sales Person</button>
                    </div>
                </div>

                @if(session('success'))
                    <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-medium">{{ session('success') }}</div>
                @endif
                @if($errors->any())
                    <div class="p-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-xs">
                        <ul class="list-disc pl-4 space-y-1">
                            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                        </ul>
                    </div>
                @endif

                <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-2xs">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-[#2563eb] text-white text-[11px] font-bold uppercase tracking-wider">
                                    <th class="py-3.5 px-4">SL</th>
                                    <th class="py-3.5 px-4">Sales Person ID</th>
                                    <th class="py-3.5 px-4">Name</th>
                                    <th class="py-3.5 px-4">Mobile</th>
                                    <th class="py-3.5 px-4">Status</th>
                                    <th class="py-3.5 px-4 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs">
                                @forelse($salesPersons as $index => $sp)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="py-4 px-4 text-slate-500">{{ $salesPersons->firstItem() + $index }}</td>
                                    <td class="py-4 px-4 font-mono font-semibold text-slate-700">{{ $sp->sales_person_code }}</td>
                                    <td class="py-4 px-4 font-bold text-slate-800">{{ $sp->name }}</td>
                                    <td class="py-4 px-4 text-slate-600">{{ $sp->mobile }}</td>
                                    <td class="py-4 px-4">
                                        <form action="{{ route('admin.sales-persons.toggle-status', $sp->id) }}" method="POST" class="inline-flex items-center">
                                            @csrf
                                            <button type="submit" title="{{ $sp->status ? 'Click to Disable' : 'Click to Enable' }}" class="inline-flex items-center gap-2 cursor-pointer focus:outline-none">
                                                <span class="relative inline-flex h-5 w-9 shrink-0 items-center rounded-full transition-colors duration-200 {{ $sp->status ? 'bg-emerald-500' : 'bg-slate-300' }}">
                                                    <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow-xs transition-transform duration-200 {{ $sp->status ? 'translate-x-4.5' : 'translate-x-0.5' }}"></span>
                                                </span>
                                                <span class="text-[11px] font-semibold {{ $sp->status ? 'text-emerald-700' : 'text-slate-500' }}">
                                                    {{ $sp->status ? 'Enabled' : 'Disabled' }}
                                                </span>
                                            </button>
                                        </form>
                                    </td>
                                    <td class="py-4 px-4">
                                        <div class="flex items-center justify-center gap-1.5">
                                            <button type="button" onclick='openSpModal(@json($sp))' class="px-2.5 py-1 rounded border border-blue-300 text-blue-600 bg-blue-50/40 hover:bg-blue-50 text-[11px] font-medium cursor-pointer">Edit</button>
                                            <form action="{{ route('admin.sales-persons.destroy', $sp->id) }}" method="POST" onsubmit="return confirm('Delete this sales person?');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2.5 py-1 rounded border border-rose-300 text-rose-600 bg-rose-50/40 hover:bg-rose-50 text-[11px] font-medium cursor-pointer">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="py-12 text-center text-slate-400">No sales persons found. Click "+ Add Sales Person" to create one.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div>{{ $salesPersons->links() }}</div>
            </div>
        </main>
    </div>

    <!-- Create / Edit Sales Person Modal -->
    <div id="spModal" class="fixed inset-0 z-50 hidden bg-slate-900/40 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-xl max-w-md w-full border border-slate-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900" id="spModalTitle">Add Sales Person</h3>
                <button type="button" onclick="closeSpModal()" class="text-slate-400 hover:text-slate-600 text-base cursor-pointer">✕</button>
            </div>
            <form id="spModalForm" action="{{ route('admin.sales-persons.store') }}" method="POST" class="p-5 space-y-4">
                @csrf
                <input type="hidden" name="_method" id="spFormMethod" value="POST">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Sales Person ID</label>
                    <input type="text" name="sales_person_code" id="spCode" placeholder="e.g. SP-1001 (leave blank for auto)" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-600">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5"><span class="text-rose-500">*</span> Name</label>
                    <input type="text" name="name" id="spName" required placeholder="Enter Name" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-600">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5"><span class="text-rose-500">*</span> Mobile</label>
                    <input type="text" name="mobile" id="spMobile" required placeholder="Enter Mobile Number" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-600">
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="status" id="spStatus" value="1" checked class="rounded border-slate-300 text-blue-600">
                    <label for="spStatus" class="text-xs font-medium text-slate-700">Enabled</label>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeSpModal()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded text-xs font-semibold cursor-pointer">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-[#2563eb] hover:bg-[#1d4ed8] text-white rounded text-xs font-bold cursor-pointer">Save</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openSpModal(sp = null) {
            const modal = document.getElementById('spModal');
            const form = document.getElementById('spModalForm');
            const method = document.getElementById('spFormMethod');
            const title = document.getElementById('spModalTitle');

            if (sp) {
                title.textContent = 'Edit Sales Person';
                form.action = '/admin/sales-persons/' + sp.id;
                method.value = 'PUT';
                document.getElementById('spCode').value = sp.sales_person_code || '';
                document.getElementById('spName').value = sp.name || '';
                document.getElementById('spMobile').value = sp.mobile || '';
                document.getElementById('spStatus').checked = !!sp.status;
            } else {
                title.textContent = 'Add Sales Person';
                form.action = "{{ route('admin.sales-persons.store') }}";
                method.value = 'POST';
                document.getElementById('spCode').value = '';
                document.getElementById('spName').value = '';
                document.getElementById('spMobile').value = '';
                document.getElementById('spStatus').checked = true;
            }
            modal.classList.remove('hidden');
        }

        function closeSpModal() {
            document.getElementById('spModal').classList.add('hidden');
        }
    </script>
</body>
</html>
