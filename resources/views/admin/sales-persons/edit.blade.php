<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Sales Person | POS System</title>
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
            <div class="p-6 max-w-4xl w-full mx-auto space-y-5">
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.sales-persons.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold">
                        ← BACK
                    </a>
                    <div>
                        <h1 class="text-xl font-extrabold text-slate-900">Edit Sales Person</h1>
                        <p class="text-xs text-slate-500">Update sales person details and target incentives.</p>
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

                <form method="POST" action="{{ route('admin.sales-persons.update', $salesPerson->id) }}" class="bg-white rounded-xl border border-slate-200/80 shadow-xs p-6 space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5"><span class="text-rose-500">*</span> Sales Person ID</label>
                            <input type="text" name="sales_person_code" value="{{ old('sales_person_code', $salesPerson->sales_person_code) }}" required class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-600">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">Assign Store</label>
                            <select name="store_id" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-600 bg-white">
                                <option value="">-- None --</option>
                                @foreach($stores ?? [] as $store)
                                    <option value="{{ $store->id }}" {{ old('store_id', $salesPerson->store_id) == $store->id ? 'selected' : '' }}>
                                        {{ $store->name }}{{ $store->code ? " ({$store->code})" : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5"><span class="text-rose-500">*</span> Name</label>
                            <input type="text" name="name" value="{{ old('name', $salesPerson->name) }}" required class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-600">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5"><span class="text-rose-500">*</span> Mobile</label>
                            <input type="text" name="mobile" value="{{ old('mobile', $salesPerson->mobile) }}" required class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-600">
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="status" id="spStatus" value="1" {{ old('status', $salesPerson->status) ? 'checked' : '' }} class="rounded border-slate-300 text-blue-600">
                        <label for="spStatus" class="text-xs font-semibold text-slate-700">Enabled</label>
                    </div>

                    <div class="pt-4 border-t border-slate-100 space-y-3">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-xs font-bold text-slate-800">Target Sale &amp; Incentives</h3>
                                <p class="text-[11px] text-slate-400">Add one or more target sale ranges and incentive percentages.</p>
                            </div>
                            <button type="button" onclick="addSpIncentiveRow()" class="px-3 py-1.5 rounded-md border border-blue-200 bg-blue-50 text-blue-700 hover:bg-blue-100 text-xs font-bold cursor-pointer">
                                + Add Incentive
                            </button>
                        </div>
                        <div id="spIncentivesContainer" class="space-y-2.5"></div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex justify-end gap-2">
                        <a href="{{ route('admin.sales-persons.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50">Cancel</a>
                        <button type="submit" class="px-5 py-2 rounded-lg bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold cursor-pointer">Update</button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
        let spIncentiveIdx = 0;
        function addSpIncentiveRow(prefill = null) {
            const container = document.getElementById('spIncentivesContainer');
            const idx = spIncentiveIdx++;
            const row = document.createElement('div');
            row.className = 'grid grid-cols-1 sm:grid-cols-12 gap-3 items-end p-3 rounded-lg border border-slate-200 bg-slate-50/50';
            row.innerHTML = `
                <div class="sm:col-span-4">
                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Target Sale From (Rs)</label>
                    <input type="number" step="0.01" min="0" name="incentives[${idx}][target_from]" value="${prefill?.target_from ?? ''}" placeholder="e.g. 10000" class="w-full h-9 px-3 text-xs rounded border border-slate-300 bg-white focus:outline-none focus:border-blue-600">
                </div>
                <div class="sm:col-span-4">
                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Target Sale To (Rs)</label>
                    <input type="number" step="0.01" min="0" name="incentives[${idx}][target_to]" value="${prefill?.target_to ?? ''}" placeholder="e.g. 50000" class="w-full h-9 px-3 text-xs rounded border border-slate-300 bg-white focus:outline-none focus:border-blue-600">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Incentive (%)</label>
                    <input type="number" step="0.01" min="0" max="100" name="incentives[${idx}][incentive_percent]" value="${prefill?.incentive_percent ?? ''}" placeholder="e.g. 5" class="w-full h-9 px-3 text-xs rounded border border-slate-300 bg-white focus:outline-none focus:border-blue-600">
                </div>
                <div class="sm:col-span-2 flex justify-end">
                    <button type="button" onclick="this.closest('.grid').remove()" class="h-9 px-3 rounded border border-rose-200 bg-rose-50 text-rose-600 hover:bg-rose-100 text-xs font-semibold cursor-pointer">Remove</button>
                </div>
            `;
            container.appendChild(row);
        }

        const existingIncentives = @json(old('incentives', $salesPerson->incentives ?? []));
        document.addEventListener('DOMContentLoaded', () => {
            if (Array.isArray(existingIncentives) && existingIncentives.length > 0) {
                existingIncentives.forEach(item => addSpIncentiveRow(item));
            } else {
                addSpIncentiveRow();
            }
        });
    </script>
</body>
</html>
