<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Store | POS System</title>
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
            <div class="p-6 max-w-3xl w-full mx-auto space-y-5">
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.stores.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold">
                        ← BACK
                    </a>
                    <div>
                        <h1 class="text-xl font-extrabold text-slate-900">Edit Store</h1>
                        <p class="text-xs text-slate-500">Update store details.</p>
                    </div>
                </div>

                @if($errors->any())
                    <div class="p-3.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-xs">
                        <ul class="list-disc pl-4 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.stores.update', $store->id) }}" class="bg-white rounded-xl border border-slate-200/80 shadow-xs p-6 space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5"><span class="text-rose-500">*</span> Store Name</label>
                            <input type="text" name="name" value="{{ old('name', $store->name) }}" required class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">Store Code</label>
                            <input type="text" name="code" value="{{ old('code', $store->code) }}" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">Email</label>
                            <input type="email" name="email" value="{{ old('email', $store->email) }}" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone', $store->phone) }}" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">Password</label>
                            <input type="password" name="password" placeholder="Leave blank to keep current" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-800 mb-1.5">Address</label>
                        <textarea name="address" rows="3" class="w-full text-xs p-3.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500">{{ old('address', $store->address) }}</textarea>
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $store->is_active) ? 'checked' : '' }} class="rounded border-slate-300 text-blue-600">
                        <label for="is_active" class="text-xs font-semibold text-slate-700">Active</label>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                        <a href="{{ route('admin.stores.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50">Cancel</a>
                        <button type="submit" class="px-5 py-2 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold cursor-pointer">Update Store</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
