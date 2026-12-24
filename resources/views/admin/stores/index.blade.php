<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Stores | POS System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
        .sidebar-item { color: #94a3b8; background-color: transparent; transition: all 0.15s ease-in-out; cursor: pointer; }
        .sidebar-item:hover { color: #ffffff; background-color: rgba(255, 255, 255, 0.06); }
        .sidebar-item.active { color: #ffffff; background: linear-gradient(90deg, #2563eb 0%, #1d4ed8 100%); box-shadow: 0 2px 6px rgba(37, 99, 235, 0.3); }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 min-h-full">
    <div class="min-h-screen flex">
        @include('admin.sidebar')

        <main class="flex-1 min-w-0 flex flex-col">
            <header class="h-14 bg-white border-b border-slate-200/80 px-6 flex items-center justify-end gap-3 sticky top-0 z-20">
                <a href="{{ route('admin.pos') }}" class="inline-flex items-center gap-2 px-4 py-1.5 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold shadow-xs transition-colors">
                    POS
                </a>
            </header>

            <div class="p-6 max-w-7xl w-full mx-auto space-y-5">
                @if(session('success'))
                    <div class="p-3.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold">
                            ← BACK
                        </a>
                        <div>
                            <h1 class="text-xl font-extrabold text-slate-900">Stores</h1>
                            <p class="text-xs text-slate-500">Manage store locations and details.</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5">
                        <form method="GET" action="{{ route('admin.stores.index') }}" class="flex items-center">
                            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Store Name / Code / Phone" class="text-xs px-3.5 py-2 rounded-l-lg border border-slate-300 bg-white focus:outline-none focus:border-blue-500 w-56">
                            <button type="submit" class="px-3.5 py-2 rounded-r-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold cursor-pointer">Search</button>
                        </form>
                        <a href="{{ route('admin.stores.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold">
                            + Add Store
                        </a>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-[#2563eb] text-white text-[11px] font-bold uppercase tracking-wider">
                                    <th class="py-3.5 px-4 w-16">SL</th>
                                    <th class="py-3.5 px-4">Store</th>
                                    <th class="py-3.5 px-4">Contact Info</th>
                                    <th class="py-3.5 px-4">Address</th>
                                    <th class="py-3.5 px-4">Status</th>
                                    <th class="py-3.5 px-4 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs">
                                @forelse($stores as $index => $store)
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="py-3.5 px-4 text-slate-500 font-medium">{{ $stores->firstItem() + $index }}</td>
                                        <td class="py-3.5 px-4">
                                            <div class="font-bold text-slate-900">{{ $store->name }}</div>
                                            @if($store->code)
                                                <div class="text-[11px] text-slate-400">{{ $store->code }}</div>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4 text-slate-600">
                                            <div>{{ $store->email ?? '—' }}</div>
                                            <div class="text-[11px] text-slate-400">{{ $store->phone ?? '—' }}</div>
                                        </td>
                                        <td class="py-3.5 px-4 text-slate-600 max-w-xs truncate">{{ $store->address ?? '—' }}</td>
                                        <td class="py-3.5 px-4">
                                            @if($store->is_active)
                                                <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 font-bold text-[11px]">Enabled</span>
                                            @else
                                                <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-500 font-bold text-[11px]">Disabled</span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4 text-right space-x-1.5">
                                            <a href="{{ route('admin.stores.stock', $store->id) }}" class="inline-flex items-center px-2.5 py-1 rounded-md bg-blue-50 text-blue-600 hover:bg-blue-100 text-[11px] font-semibold">View Stock</a>
                                            <a href="{{ route('admin.stores.edit', $store->id) }}" class="inline-flex items-center px-2.5 py-1 rounded-md border border-slate-200 text-slate-700 hover:bg-slate-50 text-[11px] font-semibold">Edit</a>
                                            <form method="POST" action="{{ route('admin.stores.destroy', $store->id) }}" onsubmit="return confirm('Delete {{ addslashes($store->name) }}?');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2.5 py-1 rounded-md bg-rose-50 text-rose-600 hover:bg-rose-100 text-[11px] font-semibold cursor-pointer">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-10 text-center text-slate-400">No stores found. Click "+ Add Store" to create one.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($stores->hasPages())
                        <div class="px-4 py-3 border-t border-slate-100">{{ $stores->links() }}</div>
                    @endif
                </div>
            </div>
        </main>
    </div>
</body>
</html>
