<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Staff Member | ERP System</title>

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
        .sidebar-subitem.active { background-color: #2563eb !important; color: #ffffff !important; box-shadow: 0 4px 10px rgba(37, 99, 235, 0.35); }
        .sidebar-subitem.active svg { color: #ffffff !important; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #334155; }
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

                <!-- Header Row: Close (X) + Title -->
                <div class="flex items-center gap-3.5 pb-5 border-b border-slate-200">
                    <a href="{{ route('admin.staff.index') }}" class="text-slate-400 hover:text-slate-700 transition-colors p-1 rounded-md hover:bg-slate-100 cursor-pointer" title="Back to staff members">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-xl font-bold text-slate-900 tracking-tight">Edit Staff Member</h1>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $staff->staff_code }} - {{ $staff->name }}</p>
                    </div>
                </div>

                <!-- Validation Errors Alert -->
                @if($errors->any())
                    <div class="p-3.5 bg-rose-50 border border-rose-200 text-rose-800 rounded-md text-xs space-y-1">
                        @foreach($errors->all() as $error)
                            <div>• {{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <!-- Staff Edit Form -->
                <form action="{{ route('admin.staff.update', $staff) }}" method="POST" enctype="multipart/form-data" class="space-y-6 pt-2">
                    @csrf
                    @method('PUT')
                    

                    <!-- Row 2: Name & Phone Number -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">Staff ID</label>
                            <input 
                                type="text" 
                                name="staff_code" 
                                value="{{ old('staff_code', $staff->staff_code) }}"
                                placeholder="e.g. EMP-1002" 
                                class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]"
                            >
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                <span class="text-rose-500">*</span> Name
                            </label>
                            <input 
                                type="text" 
                                name="name" 
                                value="{{ old('name', $staff->name) }}"
                                placeholder="Please Enter Name" 
                                class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]"
                                required
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                <span class="text-rose-500">*</span> Phone Number
                            </label>
                            <input 
                                type="text" 
                                name="phone" 
                                value="{{ old('phone', $staff->phone_number) }}"
                                placeholder="Please Enter Phone Number" 
                                class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]"
                                required
                                class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]"
                            >
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                <span class="text-rose-500">*</span> Email
                            </label>
                            <input 
                                type="email" 
                                name="email" 
                                value="{{ old('email', $staff->email) }}"
                                placeholder="Please Enter Email" 
                                class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]"
                                required
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                                <span class="text-rose-500">*</span> Status
                            </label>
                            <div class="relative">
                                @php $currentStatus = old('status', $staff->is_active ? 'enabled' : 'disabled'); @endphp
                                <select name="status" class="w-full text-xs px-3.5 py-2.5 rounded border border-slate-300 focus:outline-none focus:border-blue-500 text-slate-800 bg-white shadow-2xs appearance-none transition-colors cursor-pointer h-[42px] pr-8">
                                    <option value="enabled" {{ $currentStatus === 'enabled' ? 'selected' : '' }}>Enabled</option>
                                    <option value="disabled" {{ $currentStatus === 'disabled' ? 'selected' : '' }}>Disabled</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Row 4: Password with Eye Toggle -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-800 mb-1.5">
                            Password <span class="text-slate-400 font-normal">(Leave blank to keep existing password)</span>
                        </label>
                        <div class="relative">
                            <input 
                                type="password" 
                                id="staffPassword"
                                name="password" 
                                placeholder="Enter New Password (Optional)" 
                                class="w-full text-xs px-3.5 py-2.5 pr-10 rounded border border-slate-300 focus:outline-none focus:border-blue-500 placeholder:text-slate-400 text-slate-800 bg-white shadow-2xs transition-colors h-[42px]"
                            >
                            <button 
                                type="button" 
                                onclick="togglePasswordVisibility()" 
                                class="absolute inset-y-0 right-0 px-3.5 flex items-center text-slate-400 hover:text-slate-600 transition-colors cursor-pointer"
                            >
                                <svg id="eyeIcon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Row 6: Target Sale & Multiple Incentives -->
                    <div class="space-y-3 pt-2">
                        <div class="flex items-center justify-between border-b border-slate-200 pb-2">
                            <div>
                                <h3 class="text-sm font-bold text-slate-900">Target Sale &amp; Incentives</h3>
                                <p class="text-[11px] text-slate-500">Add one or more target sale ranges and incentive percentages.</p>
                            </div>
                            <button type="button" onclick="addIncentiveRow()" class="px-3 py-1.5 rounded-md border border-blue-200 bg-blue-50 text-blue-700 hover:bg-blue-100 text-xs font-semibold cursor-pointer">+ Add Incentive</button>
                        </div>
                        <div id="incentivesContainer" class="space-y-2.5"></div>
                    </div>

                    <!-- Footer Action Buttons: Update & Cancel -->
                    <div class="pt-8 border-t border-slate-200 flex items-center justify-end gap-3">
                        <button 
                            type="submit" 
                            class="inline-flex items-center gap-2 px-7 py-2.5 rounded-md bg-[#2563eb] hover:bg-[#1d4ed8] text-white text-sm font-semibold transition-all shadow-sm hover:shadow-md active:scale-[0.99] cursor-pointer"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                            </svg>
                            <span>Update</span>
                        </button>
                        <a 
                            href="{{ route('admin.staff.index') }}" 
                            class="px-6 py-2.5 rounded-md border border-slate-300 hover:bg-slate-50 text-slate-700 bg-white text-sm font-semibold transition-all shadow-2xs hover:border-slate-400 text-center"
                        >
                            Cancel
                        </a>
                    </div>

                </form>

            </div>
        </main>
    </div>

    <!-- Script for interactive elements -->
    <script>
        function togglePasswordVisibility() {
            const input = document.getElementById('staffPassword');
            const icon = document.getElementById('eyeIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>';
            } else {
                input.type = 'password';
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>';
            }
        }

        function previewProfileImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('imagePreview');
                    const placeholder = document.getElementById('imagePlaceholder');
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    if (placeholder) placeholder.classList.add('hidden');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
    <script>
        let incentiveIdx = 0;
        function addIncentiveRow(fromVal = '', toVal = '', pctVal = '') {
            const container = document.getElementById('incentivesContainer');
            const idx = incentiveIdx++;
            const row = document.createElement('div');
            row.className = 'grid grid-cols-1 sm:grid-cols-4 gap-3 items-end p-3 rounded-lg border border-slate-200 bg-slate-50/50';
            row.innerHTML = `
                <div>
                    <label class="block text-[11px] font-semibold text-slate-700 mb-1">Target Sale From (Rs)</label>
                    <input type="number" step="0.01" min="0" name="incentives[${idx}][from_amount]" value="${fromVal}" placeholder="e.g. 10000" class="w-full text-xs px-3 py-2 rounded border border-slate-300 bg-white focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-slate-700 mb-1">Target Sale To (Rs)</label>
                    <input type="number" step="0.01" min="0" name="incentives[${idx}][to_amount]" value="${toVal}" placeholder="e.g. 50000" class="w-full text-xs px-3 py-2 rounded border border-slate-300 bg-white focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-slate-700 mb-1">Incentive (%)</label>
                    <input type="number" step="0.01" min="0" max="100" name="incentives[${idx}][percent]" value="${pctVal}" placeholder="e.g. 5" class="w-full text-xs px-3 py-2 rounded border border-slate-300 bg-white focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <button type="button" onclick="this.closest('.grid').remove()" class="px-3 py-2 rounded border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-medium cursor-pointer">Remove</button>
                </div>
            `;
            container.appendChild(row);
        }
        document.addEventListener('DOMContentLoaded', () => {
            const saved = @json($staff->incentives ?? []);
            if (Array.isArray(saved) && saved.length > 0) {
                saved.forEach(r => addIncentiveRow(r.from_amount ?? '', r.to_amount ?? '', r.percent ?? ''));
            } else {
                addIncentiveRow();
            }
        });
    </script>
</body>
</html>
