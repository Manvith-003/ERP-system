<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Customers | ERP System</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        /* Sidebar menu hover & active styles */
        .sidebar-item {
            color: #94a3b8;
            background-color: transparent;
            transition: all 0.15s ease-in-out;
            cursor: pointer;
        }
        .sidebar-item:hover {
            color: #ffffff !important;
            background-color: rgba(255, 255, 255, 0.08) !important;
        }
        .sidebar-item:hover svg {
            color: #ffffff !important;
        }
        .sidebar-item.active {
            background-color: #2563eb !important;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35);
        }
        .sidebar-item.active svg {
            color: #ffffff !important;
        }

        /* Submenu items */
        .sidebar-subitem {
            color: #94a3b8;
            background-color: transparent;
            transition: all 0.15s ease-in-out;
        }
        .sidebar-subitem:hover {
            color: #ffffff !important;
            background-color: rgba(255, 255, 255, 0.07) !important;
        }
        .sidebar-subitem:hover svg {
            color: #ffffff !important;
        }
        .sidebar-subitem.active {
            background-color: #2563eb !important;
            color: #ffffff !important;
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.35);
        }
        .sidebar-subitem.active svg {
            color: #ffffff !important;
        }

        /* Custom scrollbar for sidebar */
        .custom-scrollbar::-webkit-scrollbar {
            width: 5px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 9999px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body class="h-full bg-slate-100 text-slate-800 flex overflow-hidden">
    <!-- Admin Sidebar -->
    @include('admin.sidebar')

    <!-- Main Wrapper with Empty Top Bar -->
    <div class="flex-1 flex flex-col min-h-screen overflow-hidden">
        <!-- Top Navigation Bar matching reference photo -->
        <header class="h-16 border-b border-slate-800/80 bg-[#071322] shrink-0">
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto bg-slate-50 p-6 sm:p-8">
            <div class="max-w-[1400px] mx-auto space-y-6">

                <!-- Alerts -->
                @if (session('success'))
                    <div class="p-4 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            <span>{{ session('success') }}</span>
                        </div>
                    </div>
                @endif

                <!-- Header Actions Row (Back, Title, Search & Action Buttons) -->
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <!-- Left: Back Button & Title -->
                    <div class="flex items-center gap-4">
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md bg-[#3b5998] hover:bg-[#2d4373] text-white text-xs font-semibold tracking-wider uppercase transition-colors shadow-xs">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            <span>BACK</span>
                        </a>
                        <div>
                            <h1 class="text-2xl font-bold text-slate-900 leading-tight">Customers</h1>
                            <p class="text-xs text-slate-500 mt-0.5">Manage customers.</p>
                        </div>
                    </div>

                    <!-- Right: Search Bar & Actions -->
                    <div class="flex flex-wrap items-center gap-2.5">
                        <!-- Search Bar -->
                        <form action="{{ route('admin.parties.customers') }}" method="GET" class="inline-flex items-stretch rounded-md border border-slate-300 bg-white overflow-hidden shadow-2xs h-9">
                            <input 
                                type="text" 
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Username / Email / Phone" 
                                class="px-3 py-1.5 text-xs text-slate-700 placeholder:text-slate-400 focus:outline-none w-48 sm:w-60"
                            >
                            @if(request('search'))
                                <a href="{{ route('admin.parties.customers') }}" class="px-2 text-slate-400 hover:text-slate-600 flex items-center justify-center text-xs" title="Clear Search">×</a>
                            @endif
                            <button type="submit" class="px-3 bg-[#3b66c4] hover:bg-[#2f53a3] text-white flex items-center justify-center transition-colors cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </button>
                        </form>

                        <!-- Import Button -->
                        <button type="button" class="inline-flex items-center gap-1.5 px-3.5 py-2 h-9 rounded-md bg-white border border-slate-300 hover:bg-slate-50 text-xs font-semibold text-slate-700 transition-colors shadow-2xs cursor-pointer">
                            <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                            <span>Import</span>
                        </button>

                        <!-- Export Button -->
                        <button type="button" class="inline-flex items-center gap-1.5 px-3.5 py-2 h-9 rounded-md bg-white border border-slate-300 hover:bg-slate-50 text-xs font-semibold text-slate-700 transition-colors shadow-2xs cursor-pointer">
                            <svg class="w-3.5 h-3.5 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            <span>Export</span>
                        </button>

                        <!-- Add New Customer Button -->
                        <a href="{{ route('admin.parties.customers.create') }}" class="inline-flex items-center gap-1 px-4 py-2 h-9 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-semibold transition-colors shadow-xs cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span>Add New Customer</span>
                        </a>
                    </div>
                </div>

                <!-- Customers Data Table -->
                <div class="bg-white rounded-lg shadow-xs border border-slate-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <!-- Blue Table Header -->
                            <thead>
                                <tr class="bg-[#3b66c4] text-white uppercase text-[11px] font-semibold tracking-wider select-none">
                                    <th class="py-3 px-4 w-14">SL</th>
                                    <th class="py-3 px-4 min-w-[200px]">Name</th>
                                    <th class="py-3 px-4 min-w-[200px]">Email</th>
                                    <th class="py-3 px-4 min-w-[140px]">Created At</th>
                                    <th class="py-3 px-4 min-w-[130px]">Balance</th>
                                    <th class="py-3 px-4 min-w-[120px]">Status</th>
                                    <th class="py-3 px-4 text-center min-w-[220px]">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700">
                                @forelse($customers as $index => $customer)
                                    <tr class="hover:bg-slate-50/80 transition-colors">
                                        <td class="py-4 px-4 text-slate-400 font-medium">
                                            {{ ($customers->currentPage() - 1) * $customers->perPage() + $index + 1 }}
                                        </td>
                                        <td class="py-4 px-4">
                                            <div class="flex items-center gap-2.5">
                                                @if($customer->profile_image)
                                                    <img src="{{ $customer->profile_image_url }}" alt="{{ $customer->name }}" class="w-8 h-8 rounded-full object-cover shrink-0 border border-slate-200">
                                                @else
                                                    <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-700 font-bold text-xs flex items-center justify-center shrink-0">
                                                        {{ strtoupper(substr($customer->name, 0, 1)) }}
                                                    </div>
                                                @endif
                                                <div>
                                                    <div class="font-bold text-slate-900">{{ $customer->name }}</div>
                                                    <div class="text-[11px] text-slate-400 mt-0.5">{{ $customer->phone_number }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-4 px-4 text-slate-700 font-medium">
                                            {{ $customer->email ?: '—' }}
                                        </td>
                                        <td class="py-4 px-4 text-slate-600">
                                            {{ $customer->created_at ? $customer->created_at->format('d M Y') : '—' }}
                                        </td>
                                        <td class="py-4 px-4">
                                            <span class="font-bold {{ $customer->opening_balance > 0 ? 'text-emerald-600' : 'text-slate-800' }}">
                                                ₹{{ number_format($customer->opening_balance, 2) }}
                                            </span>
                                        </td>
                                        <td class="py-4 px-4">
                                            @if($customer->status === 'enabled')
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-sm text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                                    Enabled
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-sm text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                                    <svg class="w-3 h-3 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                                                    Disabled
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-4 px-4">
                                            <div class="flex items-center justify-center gap-1.5">
                                                <button 
                                                    type="button" 
                                                    onclick="showCustomerDetails({{ json_encode($customer) }})"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded border border-sky-300 text-sky-600 bg-sky-50/40 hover:bg-sky-50 text-[11px] font-medium transition-colors cursor-pointer"
                                                >
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                    Details
                                                </button>
                                                <a href="{{ route('admin.parties.customers.edit', $customer->id) }}" class="inline-flex items-center gap-1 px-2.5 py-1 rounded border border-indigo-300 text-indigo-600 bg-indigo-50/40 hover:bg-indigo-50 text-[11px] font-medium transition-colors cursor-pointer">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                    Edit
                                                </a>
                                                <form action="{{ route('admin.parties.customers.destroy', $customer->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this customer?');" class="inline">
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
                                        <td colspan="7" class="py-8 text-center text-slate-400">
                                            No customers found. <a href="{{ route('admin.parties.customers.create') }}" class="text-blue-600 underline font-semibold ml-1">Create one now</a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Dynamic Pagination Footer -->
                    <div class="px-6 py-3.5 bg-white border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
                        <div>
                            Showing <span class="font-semibold text-slate-800">{{ $customers->firstItem() ?? 0 }}</span> to <span class="font-semibold text-slate-800">{{ $customers->lastItem() ?? 0 }}</span> of <span class="font-semibold text-slate-800">{{ $customers->total() }}</span> results
                        </div>
                        <div class="flex items-center gap-1">
                            {{ $customers->links() }}
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <!-- Details Modal -->
    <div id="customerDetailsModal" class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl max-w-lg w-full overflow-hidden border border-slate-100 animate-in fade-in zoom-in-95 duration-150">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                <h3 class="font-bold text-slate-900 text-sm">Customer Details</h3>
                <button type="button" onclick="closeDetailsModal()" class="text-slate-400 hover:text-slate-600 text-lg leading-none cursor-pointer">×</button>
            </div>
            <div class="p-6 space-y-4 text-xs">
                <div class="flex items-center gap-4">
                    <div id="modalAvatar" class="w-14 h-14 rounded-full bg-blue-100 text-blue-700 font-bold text-lg flex items-center justify-center overflow-hidden shrink-0 border border-slate-200">
                        <span id="modalAvatarLetter">C</span>
                        <img id="modalAvatarImg" src="" class="w-full h-full object-cover hidden">
                    </div>
                    <div>
                        <h4 id="modalName" class="text-base font-bold text-slate-900"></h4>
                        <p id="modalPhone" class="text-slate-500 font-medium"></p>
                        <p id="modalEmail" class="text-slate-500"></p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 pt-3 border-t border-slate-100">
                    <div>
                        <span class="text-slate-400 block text-[11px]">Status</span>
                        <span id="modalStatus" class="font-semibold capitalize text-slate-800"></span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[11px]">Tax Number</span>
                        <span id="modalTax" class="font-semibold text-slate-800">—</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[11px]">Opening Balance</span>
                        <span id="modalBalance" class="font-semibold text-slate-800">₹0.00</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[11px]">Credit Period</span>
                        <span id="modalCreditPeriod" class="font-semibold text-slate-800">30 Day(s)</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[11px]">Credit Limit</span>
                        <span id="modalCreditLimit" class="font-semibold text-slate-800">₹0.00</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[11px]">Warehouse ID</span>
                        <span id="modalWarehouse" class="font-semibold text-slate-800">1</span>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 space-y-2">
                    <div>
                        <span class="text-slate-400 block text-[11px]">Billing Address</span>
                        <p id="modalBillingAddress" class="text-slate-700 mt-0.5 whitespace-pre-line leading-relaxed">—</p>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[11px]">Shipping Address</span>
                        <p id="modalShippingAddress" class="text-slate-700 mt-0.5 whitespace-pre-line leading-relaxed">—</p>
                    </div>
                </div>
            </div>
            <div class="p-4 bg-slate-50 border-t border-slate-100 flex justify-end">
                <button type="button" onclick="closeDetailsModal()" class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 font-semibold rounded-md text-xs cursor-pointer">
                    Close
                </button>
            </div>
        </div>
    </div>

    <script>
        function showCustomerDetails(customer) {
            document.getElementById('modalName').innerText = customer.name || '—';
            document.getElementById('modalPhone').innerText = customer.phone_number || '—';
            document.getElementById('modalEmail').innerText = customer.email || '—';
            document.getElementById('modalStatus').innerText = customer.status || '—';
            document.getElementById('modalTax').innerText = customer.tax_number || '—';
            document.getElementById('modalBalance').innerText = '₹' + parseFloat(customer.opening_balance || 0).toLocaleString('en-IN', {minimumFractionDigits: 2});
            document.getElementById('modalCreditPeriod').innerText = (customer.credit_period || 0) + ' Day(s)';
            document.getElementById('modalCreditLimit').innerText = '₹' + parseFloat(customer.credit_limit || 0).toLocaleString('en-IN', {minimumFractionDigits: 2});
            document.getElementById('modalWarehouse').innerText = customer.warehouse_id || '1';
            document.getElementById('modalBillingAddress').innerText = customer.billing_address || '—';
            document.getElementById('modalShippingAddress').innerText = customer.shipping_address || '—';

            const avatarLetter = document.getElementById('modalAvatarLetter');
            const avatarImg = document.getElementById('modalAvatarImg');

            if (customer.profile_image) {
                avatarImg.src = '/storage/' + customer.profile_image;
                avatarImg.classList.remove('hidden');
                avatarLetter.classList.add('hidden');
            } else {
                avatarLetter.innerText = (customer.name || 'C').charAt(0).toUpperCase();
                avatarLetter.classList.remove('hidden');
                avatarImg.classList.add('hidden');
            }

            document.getElementById('customerDetailsModal').classList.remove('hidden');
        }

        function closeDetailsModal() {
            document.getElementById('customerDetailsModal').classList.add('hidden');
        }
    </script>
</body>
</html>
