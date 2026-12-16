<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customers | POS System</title>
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
        .sidebar-item:hover svg { color: #ffffff !important; }
        .sidebar-item.active { background-color: #2563eb !important; color: #ffffff !important; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35); }
        .sidebar-item.active svg { color: #ffffff !important; }
        .sidebar-subitem { color: #94a3b8; transition: all 0.15s ease-in-out; }
        .sidebar-subitem:hover { color: #ffffff !important; background-color: rgba(255, 255, 255, 0.05) !important; }
        .sidebar-subitem.active { color: #ffffff !important; background-color: rgba(37, 99, 235, 0.25) !important; font-weight: 600; }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 antialiased selection:bg-blue-500 selection:text-white">
    <div class="flex h-screen overflow-hidden">
        @include('admin.sidebar')

        <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
            <main class="flex-1 p-6 md:p-8 max-w-6xl w-full mx-auto">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Customers</h1>
                        <p class="text-xs text-slate-500 mt-1">All customer names and mobile numbers saved from POS.</p>
                    </div>
                    <form method="GET" action="{{ route('admin.pos-customers.index') }}" class="flex items-center gap-2">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or mobile..."
                            class="text-xs px-3.5 py-2 rounded-lg border border-slate-300 bg-white focus:outline-none focus:border-blue-500 w-56">
                        <button type="submit" class="px-3.5 py-2 rounded-lg bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700 cursor-pointer">
                            Search
                        </button>
                        @if(request('search'))
                            <a href="{{ route('admin.pos-customers.index') }}" class="px-3 py-2 rounded-lg border border-slate-200 bg-white text-xs font-medium text-slate-600 hover:bg-slate-50">
                                Reset
                            </a>
                        @endif
                    </form>
                </div>

                <div class="bg-white rounded-xl border border-slate-200/80 shadow-2xs overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-blue-600 text-white text-[11px] font-bold uppercase tracking-wider">
                                    <th class="py-3.5 px-4 w-16">SL</th>
                                    <th class="py-3.5 px-4">Customer Name</th>
                                    <th class="py-3.5 px-4">Mobile Number</th>
                                    <th class="py-3.5 px-4">Saved Date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs text-slate-700">
                                @forelse($customers as $index => $customer)
                                    <tr class="hover:bg-slate-50/80 transition-colors">
                                        <td class="py-3.5 px-4 font-medium text-slate-500">{{ $customers->firstItem() + $index }}</td>
                                        <td class="py-3.5 px-4 font-semibold text-slate-900">{{ $customer->name }}</td>
                                        <td class="py-3.5 px-4 text-slate-600">{{ $customer->mobile ?? '-' }}</td>
                                        <td class="py-3.5 px-4 text-slate-500">{{ $customer->created_at->format('d M Y, h:i A') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-10 text-center text-slate-400">
                                            No saved POS customers found.
                                        </td>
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
            </main>
        </div>
    </div>
</body>

</html>
