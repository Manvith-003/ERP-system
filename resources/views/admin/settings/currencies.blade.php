<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Currencies | Settings | ERP System</title>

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
        .sidebar-item:hover svg { color: #ffffff !important; }
        .sidebar-item.active { background-color: #2563eb !important; color: #ffffff !important; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35); }
        .sidebar-item.active svg { color: #ffffff !important; }
        .sidebar-subitem { color: #94a3b8; background-color: transparent; transition: all 0.15s ease-in-out; }
        .sidebar-subitem:hover { color: #ffffff !important; background-color: rgba(255, 255, 255, 0.07) !important; }
        .sidebar-subitem:hover svg { color: #ffffff !important; }
        .sidebar-subitem.active { background-color: #2563eb !important; color: #ffffff !important; font-weight: 600; }
        .sidebar-subitem.active svg { color: #ffffff !important; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #334155; }
    </style>
</head>
<body class="h-full bg-slate-50 text-slate-800 antialiased flex overflow-hidden">

    <!-- Reusable Sidebar -->
    @include('admin.sidebar')

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 h-full overflow-hidden">
        
        <!-- Top Navigation Bar -->
        <header class="h-16 border-b border-slate-800/80 bg-[#071322] shrink-0">
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto bg-slate-50 p-6 sm:p-8">
            <div class="max-w-[1400px] mx-auto space-y-6">

                <!-- Flash Message Alerts -->
                @if(session('success'))
                    <div class="p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-md text-xs flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">×</button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="p-3.5 bg-rose-50 border border-rose-200 text-rose-800 rounded-md text-xs">
                        <div class="font-bold mb-1">Please fix the following errors:</div>
                        <ul class="list-disc list-inside space-y-0.5 text-rose-700">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Header Actions Row (Back, Title, Search & Add Currency Button) -->
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <!-- Left: Back Button & Title -->
                    <div class="flex items-center gap-4">
                        <a href="{{ route('admin.settings.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider transition-all shadow-xs hover:shadow cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            <span>BACK</span>
                        </a>
                        <div>
                            <h1 class="text-2xl font-bold text-slate-900 leading-tight">Currencies</h1>
                            <p class="text-xs text-slate-500 mt-0.5">Configure multi-currency exchange rates, symbols, and formatting.</p>
                        </div>
                    </div>

                    <!-- Right: Search Bar & Actions -->
                    <div class="flex flex-wrap items-center gap-2.5">
                        <!-- Search Bar -->
                        <form method="GET" action="{{ route('admin.settings.currencies') }}" class="inline-flex items-stretch rounded-md border border-slate-300 bg-white overflow-hidden shadow-2xs h-9">
                            <input 
                                type="text" 
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Currency Name / Code / Symbol" 
                                class="px-3 py-1.5 text-xs text-slate-700 placeholder:text-slate-400 focus:outline-none w-48 sm:w-60"
                            >
                            @if(request('search'))
                                <a href="{{ route('admin.settings.currencies') }}" class="px-2 text-slate-400 hover:text-slate-600 flex items-center justify-center text-xs" title="Clear Search">×</a>
                            @endif
                            <button type="submit" class="px-3 bg-[#3b66c4] hover:bg-[#2f53a3] text-white flex items-center justify-center transition-colors cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </button>
                        </form>

                        <!-- Add Currency Button (Opens Modal) -->
                        <button type="button" onclick="openCurrencyModal()" class="inline-flex items-center gap-1.5 px-4 py-2 h-9 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-semibold transition-colors shadow-xs cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span>Add New Currency</span>
                        </button>
                    </div>
                </div>

                <!-- Currencies Data Table -->
                <div class="bg-white rounded-lg shadow-xs border border-slate-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <!-- Blue Table Header -->
                            <thead>
                                <tr class="bg-[#3b66c4] text-white uppercase text-[11px] font-semibold tracking-wider select-none">
                                    <th class="py-3 px-4 w-14">SL</th>
                                    <th class="py-3 px-4 min-w-[200px]">Currency Name</th>
                                    <th class="py-3 px-4 min-w-[140px]">Currency Code</th>
                                    <th class="py-3 px-4 min-w-[140px]">Currency Symbol</th>
                                    <th class="py-3 px-4 min-w-[160px]">Currency Position</th>
                                    <th class="py-3 px-4 text-center min-w-[180px]">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="currenciesTableBody" class="divide-y divide-slate-100 text-slate-700">
                                @forelse($currencies as $index => $currency)
                                <tr class="hover:bg-slate-50/80 transition-colors currency-row">
                                    <td class="py-4 px-4 text-slate-400 font-medium">{{ $currencies->firstItem() + $index }}</td>
                                    <td class="py-4 px-4">
                                        <div class="font-bold text-slate-900 currency-name">{{ $currency->name }}</div>
                                    </td>
                                    <td class="py-4 px-4">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-slate-100 text-slate-800 border border-slate-200 currency-code">
                                            {{ $currency->code }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-4">
                                        <span class="inline-flex items-center justify-center min-w-[28px] h-7 px-2 rounded-md bg-blue-50 text-blue-700 font-bold text-xs border border-blue-200/80 currency-symbol">
                                            {{ $currency->symbol }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-4">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded text-[11px] font-medium bg-slate-50 text-slate-600 border border-slate-200 currency-position">
                                            {{ $currency->currency_position === 'behind' ? 'Behind (100' . $currency->symbol . ')' : 'Front (' . $currency->symbol . '100)' }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-4">
                                        <div class="flex items-center justify-center gap-1.5">
                                            <button type="button" onclick="editCurrency({{ json_encode($currency) }})" class="inline-flex items-center gap-1 px-2.5 py-1 rounded border border-indigo-300 text-indigo-600 bg-indigo-50/40 hover:bg-indigo-50 text-[11px] font-medium transition-colors cursor-pointer">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                Edit
                                            </button>
                                            <form action="{{ route('admin.settings.currencies.destroy', $currency->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete currency {{ $currency->name }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1 rounded border border-rose-300 text-rose-600 bg-rose-50/40 hover:bg-rose-50 text-[11px] font-medium transition-colors cursor-pointer">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-slate-400 font-medium">
                                        No currencies found. <button type="button" onclick="openCurrencyModal()" class="text-blue-600 hover:underline">Add a new currency</button>.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="px-6 py-3.5 bg-white border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                        <div id="currencyPaginationText">
                            Showing <span class="font-semibold text-slate-800">{{ $currencies->firstItem() ?? 0 }}</span> to <span class="font-semibold text-slate-800">{{ $currencies->lastItem() ?? 0 }}</span> of <span class="font-semibold text-slate-800">{{ $currencies->total() }}</span> results
                        </div>
                        <div class="flex items-center gap-1">
                            {{ $currencies->links() }}
                        </div>
                    </div>

                </div>

            </div>
        </main>
    </div>

    <!-- Add/Edit Currency Modal -->
    <div id="currencyModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 hidden">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-black/50 backdrop-blur-[2px] transition-opacity" onclick="closeCurrencyModal()"></div>

        <!-- Modal Dialog Box -->
        <div class="relative bg-white rounded-lg shadow-2xl w-full max-w-[540px] overflow-hidden border border-slate-200 z-10 animate-in fade-in zoom-in-95 duration-150">
            <!-- Modal Header -->
            <div class="px-6 pt-5 pb-4 border-b border-slate-100 flex items-center justify-between">
                <h3 id="currencyModalTitle" class="text-base font-bold text-slate-900 leading-none">
                    Add New Currency
                </h3>
                <button type="button" onclick="closeCurrencyModal()" class="text-slate-400 hover:text-slate-600 transition-colors p-1 rounded">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Modal Form -->
            <form id="currencyForm" action="{{ route('admin.settings.currencies.store') }}" method="POST">
                @csrf
                <div id="currencyMethodSpoofContainer"></div>
                <div class="p-6 space-y-4">
                    <!-- Currency Name -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                            <span class="text-rose-500">*</span> Currency Name
                        </label>
                        <input 
                            type="text" 
                            id="currencyNameInput" 
                            name="name" 
                            placeholder="Please Enter Currency Name" 
                            class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 placeholder:text-slate-400 text-slate-800 bg-white transition-all shadow-2xs"
                            required
                        >
                    </div>

                    <!-- Currency Symbol -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                            <span class="text-rose-500">*</span> Currency Symbol
                        </label>
                        <input 
                            type="text" 
                            id="currencySymbolInput" 
                            name="symbol" 
                            placeholder="Please Enter Currency Symbol (e.g. $, ₹, €)" 
                            class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 placeholder:text-slate-400 text-slate-800 bg-white transition-all shadow-2xs"
                            required
                        >
                    </div>

                    <!-- Currency Position -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-800 mb-2">
                            Currency Position
                        </label>
                        <div class="flex items-center gap-6 text-xs text-slate-700">
                            <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                                <input type="radio" name="currency_position" value="front" id="posFront" checked class="w-4 h-4 text-blue-600 focus:ring-0 cursor-pointer">
                                <span>Front (Example : $100)</span>
                            </label>
                            <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                                <input type="radio" name="currency_position" value="behind" id="posBehind" class="w-4 h-4 text-blue-600 focus:ring-0 cursor-pointer">
                                <span>Behind (Example : 100$)</span>
                            </label>
                        </div>
                    </div>

                    <!-- Currency Code -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                            <span class="text-rose-500">*</span> Currency Code
                        </label>
                        <input 
                            type="text" 
                            id="currencyCodeInput" 
                            name="code" 
                            placeholder="Please Enter Currency Code (e.g. USD, INR, EUR)" 
                            class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 placeholder:text-slate-400 text-slate-800 bg-white transition-all shadow-2xs uppercase"
                            required
                        >
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="px-6 py-4 bg-slate-50/50 border-t border-slate-100 flex items-center justify-end gap-2.5">
                    <button type="submit" class="inline-flex items-center gap-1.5 px-6 py-2 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-semibold transition-all shadow-xs hover:shadow cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                        </svg>
                        <span id="currencySubmitBtnText">Create</span>
                    </button>
                    <button type="button" onclick="closeCurrencyModal()" class="px-4 py-2 rounded-md border border-slate-300 hover:bg-slate-50 text-slate-700 bg-white text-xs font-semibold transition-colors shadow-2xs cursor-pointer">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Interactivity Script -->
    <script>
        function openCurrencyModal() {
            const modal = document.getElementById('currencyModal');
            const form = document.getElementById('currencyForm');
            const spoofContainer = document.getElementById('currencyMethodSpoofContainer');

            form.action = "{{ route('admin.settings.currencies.store') }}";
            spoofContainer.innerHTML = '';

            document.getElementById('currencyModalTitle').textContent = 'Add New Currency';
            document.getElementById('currencyNameInput').value = '';
            document.getElementById('currencySymbolInput').value = '';
            document.getElementById('currencyCodeInput').value = '';
            document.getElementById('posFront').checked = true;
            document.getElementById('currencySubmitBtnText').textContent = 'Create';

            modal.classList.remove('hidden');
            setTimeout(() => document.getElementById('currencyNameInput').focus(), 50);
        }

        function editCurrency(currency) {
            const modal = document.getElementById('currencyModal');
            const form = document.getElementById('currencyForm');
            const spoofContainer = document.getElementById('currencyMethodSpoofContainer');

            form.action = "/admin/settings/currencies/" + currency.id;
            spoofContainer.innerHTML = '<input type="hidden" name="_method" value="PUT">';

            document.getElementById('currencyModalTitle').textContent = 'Edit Currency';
            document.getElementById('currencyNameInput').value = currency.name || '';
            document.getElementById('currencySymbolInput').value = currency.symbol || '';
            document.getElementById('currencyCodeInput').value = currency.code || '';
            if (currency.currency_position === 'behind') {
                document.getElementById('posBehind').checked = true;
            } else {
                document.getElementById('posFront').checked = true;
            }
            document.getElementById('currencySubmitBtnText').textContent = 'Update';

            modal.classList.remove('hidden');
            setTimeout(() => document.getElementById('currencyNameInput').focus(), 50);
        }

        function closeCurrencyModal() {
            const modal = document.getElementById('currencyModal');
            modal.classList.add('hidden');
        }

        // Close modal on Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeCurrencyModal();
        });
    </script>
</body>
</html>
