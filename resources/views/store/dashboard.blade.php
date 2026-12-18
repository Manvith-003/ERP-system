<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Store Dashboard | POS System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 min-h-full">
    <header class="h-16 bg-white border-b border-slate-200 px-6 flex items-center justify-between">
        <div>
            <h1 class="text-base font-extrabold text-slate-900">{{ $store->name }}</h1>
            <p class="text-[11px] text-slate-500">{{ $store->code ?? 'Store Panel' }}</p>
        </div>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="px-4 py-2 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 text-xs font-bold cursor-pointer">
                Logout
            </button>
        </form>
    </header>

    <main class="max-w-5xl mx-auto p-6 space-y-6">
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs p-6">
            <h2 class="text-lg font-extrabold text-slate-900 mb-1">Welcome, {{ $store->name }}</h2>
            <p class="text-xs text-slate-500 mb-5">You are logged into the Store Dashboard.</p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div class="p-4 rounded-lg bg-slate-50 border border-slate-100">
                    <div class="text-slate-400 font-semibold mb-1">Store Code</div>
                    <div class="font-bold text-slate-800">{{ $store->code ?? '—' }}</div>
                </div>
                <div class="p-4 rounded-lg bg-slate-50 border border-slate-100">
                    <div class="text-slate-400 font-semibold mb-1">Email</div>
                    <div class="font-bold text-slate-800">{{ $store->email ?? '—' }}</div>
                </div>
                <div class="p-4 rounded-lg bg-slate-50 border border-slate-100">
                    <div class="text-slate-400 font-semibold mb-1">Phone</div>
                    <div class="font-bold text-slate-800">{{ $store->phone ?? '—' }}</div>
                </div>
                <div class="p-4 rounded-lg bg-slate-50 border border-slate-100">
                    <div class="text-slate-400 font-semibold mb-1">Address</div>
                    <div class="font-bold text-slate-800">{{ $store->address ?? '—' }}</div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
