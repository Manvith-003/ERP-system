<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>IT Team Dashboard | POS System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
    </style>
</head>
<body class="bg-[#F8FAFC] text-slate-800 antialiased min-h-screen flex flex-col">

    <!-- Minimal Header (No Sidebar / No Other Navbars) -->
    <header class="bg-white border-b border-slate-200/80 px-6 lg:px-10 py-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-blue-600 text-white flex items-center justify-center font-extrabold text-sm">IT</div>
            <div>
                <h1 class="text-lg font-bold text-slate-900 leading-tight">IT Team Dashboard</h1>
                <p class="text-[11px] text-slate-500">Welcome, {{ $user->name }} ({{ $user->email }})</p>
            </div>
        </div>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="px-4 py-2 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 text-xs font-semibold cursor-pointer">
                Logout
            </button>
        </form>
    </header>

    <!-- Dashboard Content Only -->
    <main class="flex-1 p-6 lg:p-10 max-w-6xl w-full mx-auto space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="bg-white rounded-xl border border-slate-200/80 p-5 shadow-2xs">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Account Status</p>
                <p class="text-xl font-extrabold text-emerald-600 mt-1">Active</p>
                <p class="text-xs text-slate-500 mt-1">IT Team Portal Access</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200/80 p-5 shadow-2xs">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Logged In As</p>
                <p class="text-lg font-bold text-slate-900 mt-1">{{ $user->name }}</p>
                <p class="text-xs text-slate-500 mt-1">{{ $user->email }}</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200/80 p-5 shadow-2xs">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">System Date</p>
                <p class="text-lg font-bold text-slate-900 mt-1">{{ now()->format('d M Y') }}</p>
                <p class="text-xs text-slate-500 mt-1">{{ now()->format('h:i A') }}</p>
            </div>
        </div>
    </main>

</body>
</html>
