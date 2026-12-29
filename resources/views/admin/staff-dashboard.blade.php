<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Staff Dashboard | POS System</title>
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
    </style>
</head>
<body class="h-full bg-slate-50 text-slate-800 antialiased flex overflow-hidden">

    @include('admin.sidebar')

    <div class="flex-1 flex flex-col min-h-screen overflow-hidden">
        <header class="h-16 border-b border-slate-800/80 bg-[#071322] shrink-0 flex items-center justify-end px-6">
            <a href="{{ route('admin.pos') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider shadow-xs transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                <span>POS</span>
            </a>
        </header>

        <main class="flex-1 overflow-y-auto p-6 lg:p-8">
            @php $staff = auth('store')->user() ?? auth('admin')->user(); @endphp
            <div class="max-w-6xl space-y-6">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">Welcome, {{ $staff->name }}</h1>
                    <p class="text-xs text-slate-500 mt-0.5">Staff ID: <span class="font-mono font-semibold text-slate-700">{{ $staff->staff_code ?? '—' }}</span></p>
                </div>

                <!-- Quick Links -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <a href="{{ route('admin.pos') }}" class="bg-white rounded-xl border border-slate-200 p-5 hover:border-blue-400 hover:shadow-sm transition-all">
                        <span class="text-xs font-bold uppercase tracking-wider text-blue-600">POS</span>
                        <p class="text-sm font-bold text-slate-900 mt-1">Point of Sale</p>
                        <p class="text-xs text-slate-500 mt-0.5">Create bills &amp; checkout</p>
                    </a>
                    <a href="{{ route('admin.products.index') }}" class="bg-white rounded-xl border border-slate-200 p-5 hover:border-blue-400 hover:shadow-sm transition-all">
                        <span class="text-xs font-bold uppercase tracking-wider text-emerald-600">Products</span>
                        <p class="text-sm font-bold text-slate-900 mt-1">Product Catalog</p>
                        <p class="text-xs text-slate-500 mt-0.5">View products &amp; prices</p>
                    </a>
                    <a href="{{ route('admin.stock') }}" class="bg-white rounded-xl border border-slate-200 p-5 hover:border-blue-400 hover:shadow-sm transition-all">
                        <span class="text-xs font-bold uppercase tracking-wider text-indigo-600">Stock</span>
                        <p class="text-sm font-bold text-slate-900 mt-1">Stock Overview</p>
                        <p class="text-xs text-slate-500 mt-0.5">Check &amp; update stock</p>
                    </a>
                    <a href="{{ route('admin.sales.index') }}" class="bg-white rounded-xl border border-slate-200 p-5 hover:border-blue-400 hover:shadow-sm transition-all">
                        <span class="text-xs font-bold uppercase tracking-wider text-amber-600">Sales</span>
                        <p class="text-sm font-bold text-slate-900 mt-1">Sales Records</p>
                        <p class="text-xs text-slate-500 mt-0.5">View completed sales</p>
                    </a>
                </div>

                <!-- Target Sale & Incentives -->
                @if(!empty($staff->incentives) && is_array($staff->incentives))
                <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-2xs">
                    <h2 class="text-sm font-bold text-slate-900 mb-3">Your Target Sale &amp; Incentive Slabs</h2>
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 text-slate-600 text-[11px] font-bold uppercase border-b border-slate-200">
                                <th class="py-2.5 px-3">Target Sale From</th>
                                <th class="py-2.5 px-3">Target Sale To</th>
                                <th class="py-2.5 px-3">Incentive (%)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($staff->incentives as $inc)
                            <tr>
                                <td class="py-2.5 px-3 font-semibold text-slate-800">Rs {{ number_format((float)($inc['from_amount'] ?? 0), 2) }}</td>
                                <td class="py-2.5 px-3 font-semibold text-slate-800">Rs {{ number_format((float)($inc['to_amount'] ?? 0), 2) }}</td>
                                <td class="py-2.5 px-3 font-bold text-emerald-700">{{ $inc['percent'] ?? 0 }}%</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>
        </main>
    </div>
</body>
</html>
