<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>IT Team | POS System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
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

        .sidebar-item.active {
            background-color: #2563eb !important;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35);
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
    </style>
</head>

<body class="bg-[#F8FAFC] text-slate-800 antialiased">

    <div class="flex min-h-screen">
        @include('admin.sidebar')

        <main class="flex-1 flex flex-col min-w-0">
            <header class="bg-white border-b border-slate-200/80 pl-14 pr-4 lg:px-8 py-4 sticky top-0 z-20">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900 leading-tight">IT Team</h1>
                    <p class="text-xs text-slate-500 mt-0.5">Create and manage IT Team accounts with their own dedicated
                        dashboard.</p>
                </div>
            </header>

            <div class="p-6 lg:p-8 space-y-6">
                @if (session('success'))
                    <div
                        class="p-3.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium">
                        {{ session('success') }}</div>
                @endif
                @if ($errors->any())
                    <div class="p-3.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Create IT Team Member -->
                <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100">
                        <h2 class="text-sm font-bold text-slate-900">Create IT Team Member</h2>
                    </div>
                    <form method="POST" action="{{ route('admin.it-team.store') }}"
                        class="p-6 grid grid-cols-1 md:grid-cols-[1fr_1fr_1fr_1fr_auto] gap-4 items-end">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">Name <span
                                    class="text-rose-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                placeholder="e.g. Rahul Sharma"
                                class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">Email <span
                                    class="text-rose-500">*</span></label>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                placeholder="it@example.com"
                                class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">Password <span
                                    class="text-rose-500">*</span></label>
                            <input type="password" name="password" required minlength="6"
                                placeholder="Min 6 characters"
                                class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">Store</label>
                            <select name="store_id"
                                class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 bg-white focus:outline-none focus:border-blue-500">
                                <option value="">All Stores</option>
                                @foreach($stores ?? [] as $store)
                                    <option value="{{ $store->id }}" {{ old('store_id') == $store->id ? 'selected' : '' }}>
                                        {{ $store->name }} ({{ $store->code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button type="submit"
                                class="px-5 py-2.5 rounded-lg bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700 cursor-pointer shrink-0">Create</button>
                        </div>
                    </form>
                </div>

                <!-- IT Team List -->
                <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                        <h2 class="text-sm font-bold text-slate-900">IT Team Members</h2>
                        <span
                            class="text-[11px] font-semibold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-full">{{ $members->total() }}
                            Members</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr
                                    class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">
                                    <th class="py-3 px-4">Name</th>
                                    <th class="py-3 px-4">Email</th>
                                    <th class="py-3 px-4">Store</th>
                                    <th class="py-3 px-4 text-center">Status</th>
                                    <th class="py-3 px-4 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs">
                                @forelse($members as $member)
                                    <tr class="hover:bg-slate-50/60">
                                        <td class="py-3 px-4 font-semibold text-slate-800">{{ $member->name }}</td>
                                        <td class="py-3 px-4 text-slate-600">{{ $member->email }}</td>
                                        <td class="py-3 px-4 text-slate-600">{{ $stores->firstWhere('id', $member->store_id)?->name ?? 'All Stores' }}</td>
                                        <td class="py-3 px-4 text-center">
                                            <form method="POST"
                                                action="{{ route('admin.it-team.toggle-status', $member->id) }}"
                                                class="inline">
                                                @csrf
                                                <button type="submit"
                                                    class="px-2.5 py-1 rounded-full text-[11px] font-bold cursor-pointer {{ $member->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                                    {{ $member->is_active ? 'Active' : 'Inactive' }}
                                                </button>
                                            </form>
                                        </td>
                                        <td class="py-3 px-4 text-right space-x-1.5">
                                            <button type="button"
                                                onclick="openEditItTeamModal({{ $member->id }}, {{ json_encode($member->name) }}, {{ json_encode($member->email) }}, {{ json_encode($member->store_id) }})"
                                                class="px-2.5 py-1 rounded-md border border-slate-200 text-slate-700 hover:bg-slate-50 text-[11px] font-semibold cursor-pointer">Edit</button>
                                            <form method="POST"
                                                action="{{ route('admin.it-team.destroy', $member->id) }}"
                                                onsubmit="return confirm('Delete {{ addslashes($member->name) }}?');"
                                                class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="px-2.5 py-1 rounded-md bg-rose-50 text-rose-600 hover:bg-rose-100 text-[11px] font-semibold cursor-pointer">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-10 text-center text-slate-400 text-xs">No IT Team
                                            members yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if ($members->hasPages())
                        <div class="px-6 py-4 border-t border-slate-100">{{ $members->links() }}</div>
                    @endif
                </div>
            </div>
        </main>
    </div>

    <!-- Edit IT Team Modal -->
    <div id="editItTeamModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900">Edit IT Team Member</h3>
                <button type="button" onclick="closeEditItTeamModal()" class="text-slate-400 hover:text-slate-600 cursor-pointer">✕</button>
            </div>
            <form id="editItTeamForm" method="POST" action="" class="p-5 space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold text-slate-800 mb-1.5">Name <span class="text-rose-500">*</span></label>
                    <input type="text" id="editItName" name="name" required class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-800 mb-1.5">Email <span class="text-rose-500">*</span></label>
                    <input type="email" id="editItEmail" name="email" required class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-800 mb-1.5">Store</label>
                    <select id="editItStoreId" name="store_id" class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 bg-white focus:outline-none focus:border-blue-500">
                        <option value="">All Stores</option>
                        @foreach($stores ?? [] as $store)
                            <option value="{{ $store->id }}">{{ $store->name }} ({{ $store->code }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-800 mb-1.5">New Password <span class="text-slate-400 font-normal">(optional)</span></label>
                    <input type="password" name="password" minlength="6" placeholder="Leave blank to keep current" class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:border-blue-500">
                </div>
                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" onclick="closeEditItTeamModal()" class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50 cursor-pointer">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold cursor-pointer">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditItTeamModal(id, name, email, storeId) {
            document.getElementById('editItTeamForm').action = "{{ url('/it-team') }}/" + id;
            document.getElementById('editItName').value = name || '';
            document.getElementById('editItEmail').value = email || '';
            document.getElementById('editItStoreId').value = storeId || '';
            const modal = document.getElementById('editItTeamModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
        function closeEditItTeamModal() {
            const modal = document.getElementById('editItTeamModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
</body>

</html>
