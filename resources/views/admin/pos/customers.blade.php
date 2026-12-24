<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>POS Customers | POS System</title>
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
        .sidebar-item:hover { color: #ffffff !important; background-color: rgba(255, 255, 255, 0.08) !important; }
        .sidebar-item.active { background-color: #2563eb !important; color: #ffffff !important; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35); }
        .sidebar-item.active svg { color: #ffffff !important; }
        .sidebar-subitem { color: #94a3b8; background-color: transparent; transition: all 0.15s ease-in-out; }
        .sidebar-subitem:hover { color: #ffffff !important; background-color: rgba(255, 255, 255, 0.07) !important; }
        .sidebar-subitem:hover svg { color: #ffffff !important; }
        .sidebar-subitem.active { background-color: #2563eb !important; color: #ffffff !important; font-weight: 600; }
        .sidebar-subitem.active svg { color: #ffffff !important; }
    </style>
</head>
<body class="min-h-screen lg:h-full bg-slate-50 text-slate-800 antialiased flex overflow-x-hidden overflow-y-auto lg:overflow-hidden">
    @include('admin.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-14 border-b border-slate-200 bg-white flex items-center justify-between px-4 lg:px-6">
            <h2 class="text-sm font-bold text-slate-800">Customers</h2>
            <a href="{{ route('admin.pos') }}" class="px-3.5 py-1.5 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider">POS</a>
        </header>

        <main class="flex-1 p-4 sm:p-6 overflow-y-auto">
            <div class="max-w-6xl mx-auto space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase">← Back</a>
                        <div>
                            <h1 class="text-xl font-bold text-slate-900">POS Customers</h1>
                            <p class="text-xs text-slate-500">Customers created from Point of Sale.</p>
                        </div>
                    </div>
                    <form action="{{ route('admin.pos-customers.index') }}" method="GET" class="flex items-center">
                        <input type="text" name="search" value="{{ $search }}" placeholder="Search name or mobile..." class="text-xs px-3 py-2 border border-slate-200 rounded-l-md focus:outline-none focus:border-blue-500 w-56 bg-white">
                        <button type="submit" class="px-3.5 py-2 bg-[#2563eb] text-white text-xs font-semibold rounded-r-md hover:bg-blue-700 cursor-pointer">Search</button>
                    </form>
                </div>

                <div class="bg-white rounded-xl border border-slate-200 shadow-2xs overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="bg-[#2563eb] text-white uppercase text-[11px] font-semibold tracking-wider">
                                    <th class="py-3 px-4 w-16">SL</th>
                                    <th class="py-3 px-4">Name</th>
                                    <th class="py-3 px-4">Mobile</th>
                                    <th class="py-3 px-4">Created</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($customers as $index => $customer)
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="py-3 px-4 text-slate-500">{{ $customers->firstItem() + $index }}</td>
                                        <td class="py-3 px-4 font-semibold text-slate-900">{{ $customer->name }}</td>
                                        <td class="py-3 px-4 text-slate-600 font-mono">{{ $customer->mobile ?: '-' }}</td>
                                        <td class="py-3 px-4 text-slate-500">{{ $customer->created_at?->format('d M Y, h:i A') ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-10 text-center text-slate-400">No customers found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($customers->hasPages())
                        <div class="px-4 py-3 border-t border-slate-100">
                            {{ $customers->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </main>
    </div>
</body>
</html>
