<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Request Stock | {{ $store->name }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
            <header class="h-14 bg-white border-b border-slate-200/80 px-6 flex items-center justify-between sticky top-0 z-20">
                <div class="text-xs font-bold text-slate-700">{{ $store->name }} — Request Stock</div>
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

                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-xl font-extrabold text-slate-900">Stock Requests</h1>
                        <p class="text-xs text-slate-500 mt-0.5">Request single or multiple bulk stock items from admin.</p>
                    </div>
                    <a href="{{ route('store.stock-requests.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold shadow-xs transition-colors">
                        + New Stock Request
                    </a>
                </div>

                <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="bg-[#2563eb] text-white text-[11px] font-bold uppercase tracking-wider">
                                    <th class="py-3.5 px-5 w-16">SL</th>
                                    <th class="py-3.5 px-5">Request #</th>
                                    <th class="py-3.5 px-5">Date</th>
                                    <th class="py-3.5 px-5 text-center">Items</th>
                                    <th class="py-3.5 px-5 text-center">Status</th>
                                    <th class="py-3.5 px-5 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($requests as $index => $req)
                                    @php
                                        $badge = match($req->status) {
                                            'approved' => 'bg-blue-50 text-blue-700',
                                            'transferred', 'fulfilled' => 'bg-emerald-50 text-emerald-700',
                                            'rejected' => 'bg-rose-50 text-rose-700',
                                            default => 'bg-amber-50 text-amber-700',
                                        };
                                    @endphp
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="py-3.5 px-5 text-slate-500 font-medium">{{ $index + 1 }}</td>
                                        <td class="py-3.5 px-5 font-bold font-mono text-slate-900">{{ $req->request_number }}</td>
                                        <td class="py-3.5 px-5 text-slate-600">{{ $req->created_at?->format('d M Y, h:i A') }}</td>
                                        <td class="py-3.5 px-5 text-center font-semibold text-slate-700">{{ $req->items_count }}</td>
                                        <td class="py-3.5 px-5 text-center">
                                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold uppercase {{ $badge }}">{{ $req->status }}</span>
                                        </td>
                                        <td class="py-3.5 px-5 text-right">
                                            <a href="{{ route('store.stock-requests.show', $req->id) }}" class="inline-flex items-center px-3.5 py-1.5 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-[11px] font-bold">
                                                View
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-10 text-center text-slate-400 text-xs">No stock requests yet. Click "+ New Stock Request" to create one.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
