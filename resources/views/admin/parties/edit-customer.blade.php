<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Customer | ERP System</title>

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
            font-weight: 600;
        }
        .sidebar-subitem.active svg {
            color: #ffffff !important;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #0f172a;
        }
        ::-webkit-scrollbar-thumb {
            background: #1e293b;
            border-radius: 3px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #334155;
        }
    </style>
</head>
<body class="h-full bg-white text-slate-800 antialiased flex overflow-hidden">

    <!-- Reusable Sidebar -->
    @include('admin.sidebar')

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 h-full overflow-hidden">
        
        <!-- Top Navigation Bar -->
        <header class="h-16 border-b border-slate-800/80 bg-[#071322] shrink-0">
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto bg-white p-8 lg:p-10">
            <div class="max-w-[1300px] space-y-6">

                <!-- Header Row: Back Button & Title -->
                <div class="flex items-center gap-4">
                    <a href="{{ route('admin.parties.customers') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider transition-all shadow-xs hover:shadow cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        <span>BACK</span>
                    </a>
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900 leading-tight">Edit Customer</h1>
                        <p class="text-xs text-slate-500 mt-0.5">Modify and update customer profile and account information.</p>
                    </div>
                </div>

                <!-- Alerts -->
                @if ($errors->any())
                    <div class="p-4 rounded-md bg-rose-50 border border-rose-200 text-rose-700 text-xs">
                        <div class="font-bold mb-1">Please fix the following errors:</div>
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Form Section -->
                <form action="{{ route('admin.parties.customers.update', $customer->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6 pt-2">
                    @csrf
                    @method('PUT')

                    <!-- Top Split: Profile Image Upload & Primary Information -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                        
                        <!-- Left: Profile Image Upload Box -->
                        <div class="lg:col-span-3">
                            <label class="block text-xs font-bold text-slate-800 mb-2">Profile Image</label>
                            <label class="relative flex flex-col items-center justify-center w-36 h-36 border-2 border-dashed border-slate-300 rounded-lg cursor-pointer hover:border-blue-500 hover:bg-slate-50/50 transition-colors group overflow-hidden bg-slate-50">
                                <img id="previewImage" src="{{ $customer->profile_image_url ?? '' }}" alt="Preview" class="absolute inset-0 w-full h-full object-cover {{ $customer->profile_image ? '' : 'hidden' }}">
                                <div id="uploadPlaceholder" class="flex flex-col items-center justify-center text-slate-400 group-hover:text-blue-500 p-2 text-center {{ $customer->profile_image ? 'hidden' : '' }}">
                                    <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    <span class="text-xs font-medium">Change Photo</span>
                                </div>
                                <input type="file" name="profile_image" id="profileImageInput" class="hidden" accept="image/*" onchange="previewFile(this)">
                            </label>
                        </div>

                        <!-- Right: Warehouse, Name, Phone, Email, Status -->
                        <div class="lg:col-span-9 space-y-5">
                            <!-- Warehouse Dropdown with Add (+) Button -->
                            <div>
                                <label class="block text-xs font-bold text-slate-800 mb-1.5">
                                    <span class="text-rose-500">*</span> Warehouse
                                </label>
                                <div class="flex items-center gap-2">
                                    <div class="relative flex-1">
                                        <select name="warehouse_id" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white appearance-none pr-8 cursor-pointer">
                                            <option value="">Select Warehouse (Optional)</option>
                                            @foreach($warehouses ?? [] as $wh)
                                                <option value="{{ $wh->id }}" {{ old('warehouse_id', $customer->warehouse_id) == $wh->id ? 'selected' : '' }}>
                                                    {{ $wh->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <svg class="w-3.5 h-3.5 text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </div>
                                    <a href="{{ route('admin.settings.warehouses.create') }}" class="w-[42px] h-[42px] border border-slate-300 rounded hover:border-slate-400 hover:bg-slate-50 flex items-center justify-center text-slate-700 transition-colors shadow-2xs cursor-pointer" title="Add Warehouse">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>

                            <!-- Name & Phone Number -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-xs font-bold text-slate-800 mb-1.5">
                                        <span class="text-rose-500">*</span> Name
                                    </label>
                                    <input 
                                        type="text" 
                                        name="name" 
                                        value="{{ old('name', $customer->name) }}"
                                        placeholder="Please Enter Name"
                                        class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white"
                                        required
                                    >
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-800 mb-1.5">
                                        <span class="text-rose-500">*</span> Phone Number
                                    </label>
                                    <input 
                                        type="tel" 
                                        name="phone_number" 
                                        value="{{ old('phone_number', $customer->phone_number) }}"
                                        placeholder="Please Enter Phone Number"
                                        class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white"
                                        required
                                    >
                                </div>
                            </div>

                            <!-- Email & Status -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-xs font-bold text-slate-800 mb-1.5">
                                        Email
                                    </label>
                                    <input 
                                        type="email" 
                                        name="email" 
                                        value="{{ old('email', $customer->email) }}"
                                        placeholder="Please Enter Email"
                                        class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white"
                                    >
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-800 mb-1.5">
                                        <span class="text-rose-500">*</span> Status
                                    </label>
                                    <div class="relative">
                                        <select name="status" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white appearance-none pr-8 cursor-pointer" required>
                                            <option value="enabled" {{ old('status', $customer->status) === 'enabled' ? 'selected' : '' }}>Enabled</option>
                                            <option value="disabled" {{ old('status', $customer->status) === 'disabled' ? 'selected' : '' }}>Disabled</option>
                                        </select>
                                        <svg class="w-3.5 h-3.5 text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <!-- Password with Show/Hide Eye Icon -->
                            <div>
                                <label class="block text-xs font-bold text-slate-800 mb-1.5">
                                    Password <span class="text-[11px] font-normal text-slate-400">(Leave blank to keep existing password)</span>
                                </label>
                                <div class="relative">
                                    <input 
                                        type="password" 
                                        id="customerPassword"
                                        name="password" 
                                        placeholder="Leave blank or enter new password"
                                        class="w-full text-xs px-3.5 py-2.5 pr-10 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white"
                                    >
                                    <button 
                                        type="button" 
                                        onclick="const p = document.getElementById('customerPassword'); p.type = p.type === 'password' ? 'text' : 'password';"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <!-- Tax Number -->
                            <div>
                                <label class="block text-xs font-bold text-slate-800 mb-1.5">
                                    Tax Number
                                </label>
                                <input 
                                    type="text" 
                                    name="tax_number" 
                                    value="{{ old('tax_number', $customer->tax_number) }}"
                                    placeholder="Please Enter Tax Number"
                                    class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white"
                                >
                            </div>

                            <!-- Opening Balance with Type (Receive / Pay) -->
                            <div>
                                <label class="block text-xs font-bold text-slate-800 mb-1.5">
                                    Opening Balance
                                </label>
                                <div class="flex rounded border border-slate-300 overflow-hidden focus-within:border-blue-500">
                                    <span class="inline-flex items-center px-3 bg-slate-50 text-slate-500 text-xs font-medium border-r border-slate-200">
                                        ₹
                                    </span>
                                    <input 
                                        type="number" 
                                        step="0.01"
                                        name="opening_balance" 
                                        value="{{ old('opening_balance', $customer->opening_balance) }}"
                                        placeholder="0"
                                        class="flex-1 text-xs px-3.5 py-2.5 text-slate-800 focus:outline-none bg-white"
                                    >
                                    <div class="relative border-l border-slate-200 bg-slate-50">
                                        <select name="opening_balance_type" class="appearance-none bg-transparent text-xs text-slate-700 font-medium px-4 py-2.5 pr-8 focus:outline-none cursor-pointer">
                                            <option value="receive" {{ old('opening_balance_type', $customer->opening_balance_type) === 'receive' ? 'selected' : '' }}>Receive</option>
                                            <option value="pay" {{ old('opening_balance_type', $customer->opening_balance_type) === 'pay' ? 'selected' : '' }}>Pay</option>
                                        </select>
                                        <svg class="w-3.5 h-3.5 text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Credit Period & Credit Limit Row -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
                        <!-- Credit Period with Day(s) addon -->
                        <div>
                            <label class="block text-xs font-bold text-slate-800 mb-1.5">
                                Credit Period
                            </label>
                            <div class="flex rounded border border-slate-300 overflow-hidden focus-within:border-blue-500">
                                <input 
                                    type="number" 
                                    name="credit_period" 
                                    value="{{ old('credit_period', $customer->credit_period) }}"
                                    placeholder="30"
                                    class="flex-1 text-xs px-3.5 py-2.5 text-slate-800 focus:outline-none bg-white"
                                >
                                <span class="inline-flex items-center px-4 bg-slate-50 text-slate-600 text-xs font-medium border-l border-slate-200">
                                    Day(s)
                                </span>
                            </div>
                        </div>

                        <!-- Credit Limit with ₹ prefix -->
                        <div>
                            <label class="block text-xs font-bold text-slate-800 mb-1.5">
                                Credit Limit
                            </label>
                            <div class="flex rounded border border-slate-300 overflow-hidden focus-within:border-blue-500">
                                <span class="inline-flex items-center px-3.5 bg-slate-50 text-slate-500 text-xs font-medium border-r border-slate-200">
                                    ₹
                                </span>
                                <input 
                                    type="number" 
                                    step="0.01"
                                    name="credit_limit" 
                                    value="{{ old('credit_limit', $customer->credit_limit) }}"
                                    placeholder="0"
                                    class="flex-1 text-xs px-3.5 py-2.5 text-slate-800 focus:outline-none bg-white"
                                >
                            </div>
                        </div>
                    </div>

                    <!-- Billing Address -->
                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1.5">
                            Billing Address
                        </label>
                        <textarea 
                            name="billing_address" 
                            rows="2" 
                            placeholder="Please Enter Billing Address"
                            class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white resize-y"
                        >{{ old('billing_address', $customer->billing_address) }}</textarea>
                    </div>

                    <!-- Shipping Address -->
                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1.5">
                            Shipping Address
                        </label>
                        <textarea 
                            name="shipping_address" 
                            rows="2" 
                            placeholder="Please Enter Shipping Address"
                            class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white resize-y"
                        >{{ old('shipping_address', $customer->shipping_address) }}</textarea>
                    </div>

                    <!-- Bottom Action Buttons: Update & Cancel -->
                    <div class="pt-8 border-t border-slate-200 flex items-center justify-end gap-3">
                        <button type="submit" class="inline-flex items-center gap-2 px-7 py-2.5 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-sm font-semibold transition-all shadow-sm hover:shadow-md active:scale-[0.99] cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Update Customer</span>
                        </button>
                        <a href="{{ route('admin.parties.customers') }}" class="px-6 py-2.5 rounded-md border border-slate-300 hover:bg-slate-50 text-slate-700 bg-white text-sm font-semibold transition-all shadow-2xs hover:border-slate-400">
                            Cancel
                        </a>
                    </div>
                </form>

            </div>
        </main>
    </div>

    <script>
        function previewFile(input) {
            const preview = document.getElementById('previewImage');
            const placeholder = document.getElementById('uploadPlaceholder');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>
