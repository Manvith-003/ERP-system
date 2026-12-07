<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($warehouse) ? 'Edit Warehouse' : 'Add New Warehouse' }} | ERP System</title>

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

        .warehouse-tab {
            color: #64748b;
            border-bottom: 2px solid transparent;
            font-weight: 500;
        }
        .warehouse-tab:hover {
            color: #0f172a;
        }
        .warehouse-tab.active {
            color: #2563eb;
            border-bottom-color: #2563eb;
            font-weight: 600;
        }
    </style>
</head>
<body class="h-full bg-white text-slate-800 antialiased flex overflow-hidden">

    <!-- Reusable Sidebar -->
    @include('admin.sidebar')

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-h-screen overflow-hidden bg-white">
        
        <!-- Top Navigation Bar -->
        <header class="h-16 border-b border-slate-800/80 bg-[#071322] shrink-0">
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto bg-white p-8 lg:p-10">
            <div class="max-w-[1300px] space-y-6">

                <!-- Header Row: Back Button & Title -->
                <div class="flex items-center gap-4">
                    <a href="{{ route('admin.settings.warehouses.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-bold uppercase tracking-wider transition-all shadow-xs hover:shadow cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        <span>BACK</span>
                    </a>
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900 leading-tight">
                            {{ isset($warehouse) ? 'Edit Warehouse' : 'Add New Warehouse' }}
                        </h1>
                        <p class="text-xs text-slate-500 mt-0.5">Configure storage location, visibility rules, invoice details, and POS default settings.</p>
                    </div>
                </div>

                <!-- Flash Messages & Validation Errors -->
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
                    <div class="p-3.5 bg-rose-50 border border-rose-200 text-rose-800 rounded-md text-xs space-y-1">
                        @foreach($errors->all() as $error)
                            <div>• {{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <!-- Tabs Navigation: Basic Details, Visibility, POS Settings -->
                <div class="flex items-center gap-8 border-b border-slate-200 pt-2 pb-1 text-xs">
                    <!-- Tab 1: Basic Details -->
                    <button 
                        type="button" 
                        onclick="switchWarehouseTab(this, 'basicDetailsTab')"
                        class="warehouse-tab active inline-flex items-center gap-2 py-2.5 transition-colors cursor-pointer select-none"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>Basic Details</span>
                    </button>

                    <!-- Tab 2: Visibility -->
                    <button 
                        type="button" 
                        onclick="switchWarehouseTab(this, 'visibilityTab')"
                        class="warehouse-tab inline-flex items-center gap-2 py-2.5 transition-colors cursor-pointer select-none"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <span>Visibility</span>
                    </button>

                    <!-- Tab 3: POS Settings -->
                    <button 
                        type="button" 
                        onclick="switchWarehouseTab(this, 'posSettingsTab')"
                        class="warehouse-tab inline-flex items-center gap-2 py-2.5 transition-colors cursor-pointer select-none"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>POS Settings</span>
                    </button>
                </div>

                <!-- Warehouse Form -->
                <form action="{{ isset($warehouse) ? route('admin.settings.warehouses.update', $warehouse->id) : route('admin.settings.warehouses.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6 pt-2">
                    @csrf
                    @if(isset($warehouse))
                        @method('PUT')
                    @endif
                    
                    <!-- ========================================== -->
                    <!-- TAB 1: BASIC DETAILS                       -->
                    <!-- ========================================== -->
                    <div id="basicDetailsTab" class="space-y-6">
                        
                        <!-- Name & Slug -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                    <span class="text-rose-500">*</span> Name
                                </label>
                                <input 
                                    type="text" 
                                    name="name" 
                                    id="warehouseName"
                                    value="{{ old('name', $warehouse->name ?? '') }}"
                                    placeholder="Please Enter Name" 
                                    class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]"
                                    required
                                    oninput="autoGenerateSlug(this.value)"
                                >
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                    <span class="text-rose-500">*</span> Slug
                                </label>
                                <input 
                                    type="text" 
                                    name="slug" 
                                    id="warehouseSlug"
                                    value="{{ old('slug', $warehouse->slug ?? '') }}"
                                    placeholder="Please Enter Slug" 
                                    class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]"
                                    required
                                >
                            </div>
                        </div>

                        <!-- Email & Show email on invoice toggle -->
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-center">
                            <div class="md:col-span-8">
                                <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                    <span class="text-rose-500">*</span> Email
                                </label>
                                <input 
                                    type="email" 
                                    name="email" 
                                    value="{{ old('email', $warehouse->email ?? '') }}"
                                    placeholder="Please Enter Email" 
                                    class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]"
                                    required
                                >
                            </div>
                            <div class="md:col-span-4 pt-1 md:pt-4">
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Show email on invoice</label>
                                <label class="relative inline-flex items-center cursor-pointer select-none">
                                    <input type="checkbox" name="show_email_on_invoice" value="1" {{ old('show_email_on_invoice', $warehouse->show_email_on_invoice ?? true) ? 'checked' : '' }} class="sr-only peer">
                                    <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                        </div>

                        <!-- Phone & Show phone on invoice toggle -->
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-center">
                            <div class="md:col-span-8">
                                <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                    <span class="text-rose-500">*</span> Phone
                                </label>
                                <input 
                                    type="text" 
                                    name="phone" 
                                    value="{{ old('phone', $warehouse->phone ?? '') }}"
                                    placeholder="Please Enter Phone" 
                                    class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]"
                                    required
                                >
                            </div>
                            <div class="md:col-span-4 pt-1 md:pt-4">
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Show phone on invoice</label>
                                <label class="relative inline-flex items-center cursor-pointer select-none">
                                    <input type="checkbox" name="show_phone_on_invoice" value="1" {{ old('show_phone_on_invoice', $warehouse->show_phone_on_invoice ?? true) ? 'checked' : '' }} class="sr-only peer">
                                    <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                        </div>

                        <!-- City -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">City</label>
                            <input 
                                type="text" 
                                name="city" 
                                value="{{ old('city', $warehouse->city ?? '') }}"
                                placeholder="Please Enter City" 
                                class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]"
                            >
                        </div>

                        <!-- Logo & Dark Logo -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                            <!-- Logo -->
                            <div>
                                <label class="block text-xs font-semibold text-slate-800 mb-2">Logo</label>
                                <label class="flex flex-col items-center justify-center w-32 h-32 border-2 border-dashed border-slate-300 rounded-lg cursor-pointer hover:border-blue-500 hover:bg-slate-50/50 transition-colors group relative overflow-hidden">
                                    @if(!empty($warehouse->warehouse_logo))
                                        <img src="{{ asset('storage/' . $warehouse->warehouse_logo) }}" alt="Logo" class="absolute inset-0 w-full h-full object-contain p-2">
                                    @else
                                        <div class="flex flex-col items-center justify-center text-slate-400 group-hover:text-blue-600">
                                            <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                            <span class="text-xs font-medium">Upload</span>
                                        </div>
                                    @endif
                                    <input type="file" name="warehouse_logo" class="hidden" accept="image/*">
                                </label>
                            </div>

                            <!-- Dark Logo -->
                            <div>
                                <label class="block text-xs font-semibold text-slate-800 mb-2">Dark Logo</label>
                                <label class="flex flex-col items-center justify-center w-32 h-32 border-2 border-dashed border-slate-300 rounded-lg cursor-pointer hover:border-blue-500 hover:bg-slate-50/50 transition-colors group relative overflow-hidden">
                                    @if(!empty($warehouse->warehouse_dark_logo))
                                        <img src="{{ asset('storage/' . $warehouse->warehouse_dark_logo) }}" alt="Dark Logo" class="absolute inset-0 w-full h-full object-contain p-2 bg-slate-800">
                                    @else
                                        <div class="flex flex-col items-center justify-center text-slate-400 group-hover:text-blue-600">
                                            <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                            <span class="text-xs font-medium">Upload</span>
                                        </div>
                                    @endif
                                    <input type="file" name="warehouse_dark_logo" class="hidden" accept="image/*">
                                </label>
                            </div>
                        </div>

                        <!-- Billing Address -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">Billing Address</label>
                            <textarea 
                                name="billing_address" 
                                rows="3" 
                                placeholder="Please Enter Billing Address" 
                                class="w-full text-xs p-3.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white shadow-2xs transition-colors resize-y"
                            >{{ old('billing_address', $warehouse->billing_address ?? '') }}</textarea>
                        </div>

                        <!-- Notice Text -->
                        <div class="border-l-2 border-amber-500 pl-3 py-1">
                            <p class="text-xs font-semibold text-amber-600">Note: Details added below will be shown on your invoices</p>
                        </div>

                        <!-- Bank Details -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">Bank Details</label>
                            <textarea 
                                name="bank_details" 
                                rows="3" 
                                placeholder="Please Enter Bank Details" 
                                class="w-full text-xs p-3.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white shadow-2xs transition-colors resize-y"
                            >{{ old('bank_details', $warehouse->bank_details ?? '') }}</textarea>
                        </div>

                        <!-- Terms & Conditions -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">Terms & Conditions</label>
                            <textarea 
                                name="terms_and_conditions" 
                                rows="3" 
                                placeholder="1. Goods once sold will not be taken back or exchanged&#10;2. All disputes are subject to local jurisdiction only"
                                class="w-full text-xs p-3.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white shadow-2xs transition-colors resize-y"
                            >{{ old('terms_and_conditions', $warehouse->terms_and_conditions ?? '') }}</textarea>
                        </div>

                        <!-- Signature Box -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-2">Signature</label>
                            <label class="flex flex-col items-center justify-center w-32 h-32 border-2 border-dashed border-slate-300 rounded-lg cursor-pointer hover:border-blue-500 hover:bg-slate-50/50 transition-colors group relative overflow-hidden">
                                @if(!empty($warehouse->signature))
                                    <img src="{{ asset('storage/' . $warehouse->signature) }}" alt="Signature" class="absolute inset-0 w-full h-full object-contain p-2">
                                @else
                                    <div class="flex flex-col items-center justify-center text-slate-400 group-hover:text-blue-600">
                                        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                        <span class="text-xs font-medium">Upload</span>
                                    </div>
                                @endif
                                <input type="file" name="signature" class="hidden" accept="image/*">
                            </label>
                        </div>

                    </div>

                    <!-- ========================================== -->
                    <!-- TAB 2: VISIBILITY                          -->
                    <!-- ========================================== -->
                    <div id="visibilityTab" class="space-y-6 hidden">
                        @php 
                            $custVis = old('customers_visibility', $warehouse->customers_visibility ?? 'all');
                            $suppVis = old('suppliers_visibility', $warehouse->suppliers_visibility ?? 'all');
                            $prodVis = old('products_visibility', $warehouse->products_visibility ?? 'all');
                        @endphp
                        
                        <!-- Customers Visibility -->
                        <div class="space-y-3">
                            <label class="block text-xs font-bold text-slate-800">Customers Visibility</label>
                            <div class="space-y-2 text-xs">
                                <label class="flex items-center gap-2.5 cursor-pointer select-none">
                                    <input type="radio" name="customers_visibility" value="all" {{ $custVis === 'all' ? 'checked' : '' }} class="w-4 h-4 text-blue-600 focus:ring-blue-500 border-slate-300">
                                    <span class="text-slate-700 font-medium">View All Customers</span>
                                </label>
                                <label class="flex items-center gap-2.5 cursor-pointer select-none">
                                    <input type="radio" name="customers_visibility" value="warehouse_only" {{ $custVis === 'warehouse_only' ? 'checked' : '' }} class="w-4 h-4 text-blue-600 focus:ring-blue-500 border-slate-300">
                                    <span class="text-slate-700 font-medium">View Only Warehouse Customers</span>
                                </label>
                            </div>
                        </div>

                        <!-- Suppliers Visibility -->
                        <div class="space-y-3 pt-2">
                            <label class="block text-xs font-bold text-slate-800">Suppliers Visibility</label>
                            <div class="space-y-2 text-xs">
                                <label class="flex items-center gap-2.5 cursor-pointer select-none">
                                    <input type="radio" name="suppliers_visibility" value="all" {{ $suppVis === 'all' ? 'checked' : '' }} class="w-4 h-4 text-blue-600 focus:ring-blue-500 border-slate-300">
                                    <span class="text-slate-700 font-medium">View All Suppliers</span>
                                </label>
                                <label class="flex items-center gap-2.5 cursor-pointer select-none">
                                    <input type="radio" name="suppliers_visibility" value="warehouse_only" {{ $suppVis === 'warehouse_only' ? 'checked' : '' }} class="w-4 h-4 text-blue-600 focus:ring-blue-500 border-slate-300">
                                    <span class="text-slate-700 font-medium">View Only Warehouse Suppliers</span>
                                </label>
                            </div>
                        </div>

                        <!-- Products Visibility -->
                        <div class="space-y-3 pt-2">
                            <label class="block text-xs font-bold text-slate-800">Products Visibility</label>
                            <div class="space-y-2 text-xs">
                                <label class="flex items-center gap-2.5 cursor-pointer select-none">
                                    <input type="radio" name="products_visibility" value="all" {{ $prodVis === 'all' ? 'checked' : '' }} class="w-4 h-4 text-blue-600 focus:ring-blue-500 border-slate-300">
                                    <span class="text-slate-700 font-medium">View All Products</span>
                                </label>
                                <label class="flex items-center gap-2.5 cursor-pointer select-none">
                                    <input type="radio" name="products_visibility" value="warehouse_only" {{ $prodVis === 'warehouse_only' ? 'checked' : '' }} class="w-4 h-4 text-blue-600 focus:ring-blue-500 border-slate-300">
                                    <span class="text-slate-700 font-medium">View Only Warehouse Products</span>
                                </label>
                            </div>
                        </div>

                    </div>

                    <!-- ========================================== -->
                    <!-- TAB 3: POS SETTINGS                        -->
                    <!-- ========================================== -->
                    <div id="posSettingsTab" class="space-y-6 hidden">
                        @php 
                            $posStatus = old('pos_default_status', $warehouse->pos_default_status ?? 'delivered');
                            $showMrp = old('show_mrp_on_invoice', $warehouse->show_mrp_on_invoice ?? true);
                        @endphp
                        
                        <!-- POS Default Status -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">POS Default Status</label>
                            <div class="relative">
                                <select name="pos_default_status" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white appearance-none pr-8 cursor-pointer h-[42px]">
                                    <option value="delivered" {{ $posStatus === 'delivered' ? 'selected' : '' }}>Delivered</option>
                                    <option value="ordered" {{ $posStatus === 'ordered' ? 'selected' : '' }}>Ordered</option>
                                    <option value="pending" {{ $posStatus === 'pending' ? 'selected' : '' }}>Pending</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </div>
                            </div>
                        </div>

                        <!-- Show MRP On Invoice (Hidden input for form submit + button toggle) -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-2">Show MRP On Invoice</label>
                            <input type="hidden" name="show_mrp_on_invoice" id="showMrpInput" value="{{ $showMrp ? '1' : '0' }}">
                            <div class="inline-flex rounded-md border border-slate-300 overflow-hidden shadow-2xs">
                                <button type="button" onclick="setMrpToggle(1)" id="mrpYesBtn" class="px-4 py-1.5 text-xs font-semibold {{ $showMrp ? 'bg-[#0284c7] text-white' : 'bg-white text-slate-700 hover:bg-slate-50' }} cursor-pointer">Yes</button>
                                <button type="button" onclick="setMrpToggle(0)" id="mrpNoBtn" class="px-4 py-1.5 text-xs font-semibold {{ ! $showMrp ? 'bg-[#0284c7] text-white' : 'bg-white text-slate-700 hover:bg-slate-50' }} cursor-pointer">No</button>
                            </div>
                        </div>

                    </div>

                    <!-- Form Footer Buttons: Create/Update & Cancel -->
                    <div class="flex items-center gap-3 pt-6 border-t border-slate-200">
                        <button 
                            type="submit" 
                            class="inline-flex items-center gap-2 px-6 py-2.5 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-xs font-semibold transition-all shadow-sm hover:shadow-md active:scale-[0.99] cursor-pointer"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                            </svg>
                            <span>{{ isset($warehouse) ? 'Update' : 'Create' }}</span>
                        </button>

                        <a 
                            href="{{ route('admin.settings.warehouses.index') }}" 
                            class="px-5 py-2.5 rounded-md border border-slate-300 hover:bg-slate-50 text-slate-700 bg-white text-xs font-semibold transition-all shadow-2xs hover:border-slate-400 text-center"
                        >
                            Cancel
                        </a>
                    </div>

                </form>

            </div>
        </main>
    </div>

    <!-- Tab Switching Script -->
    <script>
        function switchWarehouseTab(btn, tabId) {
            document.querySelectorAll('.warehouse-tab').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            document.getElementById('basicDetailsTab').classList.add('hidden');
            document.getElementById('visibilityTab').classList.add('hidden');
            document.getElementById('posSettingsTab').classList.add('hidden');

            document.getElementById(tabId).classList.remove('hidden');
        }

        function setMrpToggle(val) {
            document.getElementById('showMrpInput').value = val;
            const yesBtn = document.getElementById('mrpYesBtn');
            const noBtn = document.getElementById('mrpNoBtn');

            if (val === 1) {
                yesBtn.className = 'px-4 py-1.5 text-xs font-semibold bg-[#0284c7] text-white cursor-pointer';
                noBtn.className = 'px-4 py-1.5 text-xs font-semibold bg-white text-slate-700 hover:bg-slate-50 cursor-pointer';
            } else {
                noBtn.className = 'px-4 py-1.5 text-xs font-semibold bg-[#0284c7] text-white cursor-pointer';
                yesBtn.className = 'px-4 py-1.5 text-xs font-semibold bg-white text-slate-700 hover:bg-slate-50 cursor-pointer';
            }
        }

        function autoGenerateSlug(text) {
            @if(!isset($warehouse))
                const slugInput = document.getElementById('warehouseSlug');
                if (slugInput && !slugInput.dataset.touched) {
                    slugInput.value = text.toLowerCase()
                        .trim()
                        .replace(/[^\w\s-]/g, '')
                        .replace(/[\s_-]+/g, '-')
                        .replace(/^-+|-+$/g, '');
                }
            @endif
        }

        document.getElementById('warehouseSlug')?.addEventListener('input', function() {
            this.dataset.touched = "true";
        });
    </script>

</body>
</html>
