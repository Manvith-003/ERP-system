<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-white">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Admin Portal | ERP System</title>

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
        .bg-grid-pattern {
            background-image: radial-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px);
            background-size: 24px 24px;
        }
    </style>
</head>
<body class="h-full antialiased selection:bg-indigo-500 selection:text-white bg-white text-slate-800">
    <div class="min-h-screen w-full flex flex-col lg:flex-row">
        
        <!-- Left Side: Visual Showcase & Brand (Split Hero Image) -->
        <div class="relative hidden lg:flex lg:w-1/2 xl:w-7/12 flex-col justify-between p-12 overflow-hidden bg-slate-900 border-r border-slate-200">
            <!-- Background Image with Overlay -->
            <img 
                src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=2100&q=80" 
                alt="Modern Architecture & Enterprise Infrastructure" 
                class="absolute inset-0 h-full w-full object-cover object-center filter brightness-[0.45] contrast-[1.1] scale-105 transition-transform duration-1000 ease-out hover:scale-100"
            />
            
            <!-- Gradient Layer & Mesh Pattern -->
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/60 to-indigo-950/40"></div>
            <div class="absolute inset-0 bg-grid-pattern opacity-40"></div>

            <!-- Top Brand Badge -->
            <div class="relative z-10 flex items-center gap-3">
                <div class="h-10 w-10 rounded-xl bg-gradient-to-tr from-indigo-500 to-sky-400 p-[1px] shadow-lg shadow-indigo-500/20">
                    <div class="h-full w-full rounded-xl bg-slate-950/90 flex items-center justify-center">
                        <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                    </div>
                </div>
                <div>
                    <span class="text-xl font-bold tracking-tight text-white">ERP <span class="text-indigo-400">System</span></span>
                </div>
            </div>

            <!-- Middle Highlights -->
            <div class="relative z-10 max-w-lg space-y-6">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/5 border border-white/10 backdrop-blur-md">
                    <span class="flex h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span class="text-xs font-medium text-slate-300">Enterprise Ready & Secured Access</span>
                </div>
                
                <h1 class="text-3xl xl:text-4xl font-extrabold text-white tracking-tight leading-tight">
                    Unified Operations & Intelligent Resource Planning.
                </h1>

                <p class="text-base text-slate-300/90 leading-relaxed font-normal">
                    Real-time monitoring, autonomous workflows, and end-to-end organizational clarity inside an intuitive executive hub.
                </p>
            </div>

            <!-- Bottom Note -->
            <div class="relative z-10 flex items-center justify-between text-xs text-slate-400/80 pt-6">
                <p>&copy; {{ date('Y') }} ERP System. All rights reserved.</p>
            </div>
        </div>

        <!-- Right Side: Clean White Login Form Interface -->
        <div class="w-full lg:w-1/2 xl:w-5/12 flex items-center justify-center p-6 sm:p-12 lg:p-16 relative bg-white">
            <div class="w-full max-w-md space-y-8 relative z-10">
                <!-- Mobile Logo Header -->
                <div class="lg:hidden flex items-center gap-2 mb-6">
                    <div class="h-9 w-9 rounded-lg bg-indigo-600 flex items-center justify-center text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                    </div>
                    <span class="text-xl font-bold text-slate-900">ERP <span class="text-indigo-600">System</span></span>
                </div>

                <!-- Form Header -->
                <div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">
                        Sign in to Admin
                    </h2>
                    <p class="mt-2 text-sm text-slate-500">
                        Enter your administrative credentials to access the console.
                    </p>
                </div>

                <!-- Status / Alert Message Container -->
                <div id="alertBox" class="hidden rounded-xl p-4 text-sm font-medium transition-all duration-300">
                    <div class="flex items-start gap-3">
                        <div id="alertIcon" class="mt-0.5 shrink-0"></div>
                        <div id="alertMessage" class="flex-1"></div>
                    </div>
                </div>

                <!-- Laravel Session Errors -->
                @if ($errors->any())
                    <div class="rounded-xl bg-rose-50 border border-rose-200 p-4 text-sm text-rose-700">
                        <div class="font-semibold text-rose-800">Authentication Failed</div>
                        <ul class="mt-1 list-disc list-inside space-y-1 text-xs text-rose-600">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Login Form -->
                <form id="adminLoginForm" action="{{ route('admin.login.submit') }}" method="POST" class="mt-8 space-y-5">
                    @csrf

                    <!-- Email Input -->
                    <div>
                        <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-2">
                            Admin Email
                        </label>
                        <div class="relative rounded-xl shadow-sm">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                                </svg>
                            </div>
                            <input 
                                id="email" 
                                name="email" 
                                type="email" 
                                autocomplete="email" 
                                required 
                                value="{{ old('email') }}"
                                placeholder="erpadmin@gmail.com"
                                class="block w-full rounded-xl border border-slate-300 bg-white py-3.5 pl-11 pr-4 text-sm text-slate-900 placeholder-slate-400 transition-all focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
                            />
                        </div>
                        <p id="emailError" class="hidden mt-1.5 text-xs text-rose-600 font-medium"></p>
                    </div>

                    <!-- Password Input -->
                    <div>
                        <div class="mb-2">
                            <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">
                                Password
                            </label>
                        </div>
                        <div class="relative rounded-xl shadow-sm">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <input 
                                id="password" 
                                name="password" 
                                type="password" 
                                autocomplete="current-password" 
                                required 
                                placeholder="••••••••"
                                class="block w-full rounded-xl border border-slate-300 bg-white py-3.5 pl-11 pr-11 text-sm text-slate-900 placeholder-slate-400 transition-all focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
                            />
                            <!-- Toggle Password Visibility -->
                            <button 
                                type="button" 
                                id="togglePasswordBtn"
                                class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600 transition-colors focus:outline-none cursor-pointer"
                                aria-label="Toggle password visibility"
                            >
                                <svg id="eyeIcon" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                        <p id="passwordError" class="hidden mt-1.5 text-xs text-rose-600 font-medium"></p>
                    </div>

                    <!-- Remember Me Checkbox -->
                    <div class="flex items-center justify-between pt-1">
                        <label class="flex items-center gap-3 cursor-pointer select-none">
                            <div class="relative flex items-center">
                                <input 
                                    id="remember" 
                                    name="remember" 
                                    type="checkbox" 
                                    class="h-4 w-4 rounded border-slate-300 bg-white text-indigo-600 focus:ring-indigo-500 focus:ring-offset-2 transition-all cursor-pointer"
                                />
                            </div>
                            <span class="text-sm font-medium text-slate-700">Remember me on this workstation</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button 
                        type="submit" 
                        id="loginBtn"
                        class="relative w-full rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3.5 px-4 shadow-lg shadow-indigo-600/25 transition-all duration-200 flex items-center justify-center gap-2 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2 active:scale-[0.99] disabled:opacity-60 disabled:cursor-not-allowed cursor-pointer"
                    >
                        <span id="btnSpinner" class="hidden">
                            <svg class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                        </span>
                        <span id="btnText">Login</span>
                    </button>
                </form>
            </div>
        </div>

    </div>

    <!-- Frontend Form Handling & API Connection Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('adminLoginForm');
            const loginBtn = document.getElementById('loginBtn');
            const btnSpinner = document.getElementById('btnSpinner');
            const btnText = document.getElementById('btnText');
            const alertBox = document.getElementById('alertBox');
            const alertMessage = document.getElementById('alertMessage');
            const alertIcon = document.getElementById('alertIcon');
            const emailError = document.getElementById('emailError');
            const passwordError = document.getElementById('passwordError');
            const togglePasswordBtn = document.getElementById('togglePasswordBtn');
            const passwordInput = document.getElementById('password');

            // Password Show / Hide toggle
            if (togglePasswordBtn && passwordInput) {
                togglePasswordBtn.addEventListener('click', () => {
                    const isPassword = passwordInput.getAttribute('type') === 'password';
                    passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                });
            }

            function showAlert(type, message) {
                alertBox.classList.remove('hidden', 'bg-rose-50', 'border-rose-200', 'text-rose-700', 'bg-emerald-50', 'border-emerald-200', 'text-emerald-700');
                if (type === 'error') {
                    alertBox.classList.add('bg-rose-50', 'border', 'border-rose-200', 'text-rose-700');
                    alertIcon.innerHTML = `<svg class="h-5 w-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>`;
                } else {
                    alertBox.classList.add('bg-emerald-50', 'border', 'border-emerald-200', 'text-emerald-700');
                    alertIcon.innerHTML = `<svg class="h-5 w-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>`;
                }
                alertMessage.textContent = message;
            }

            function clearErrors() {
                emailError.classList.add('hidden');
                emailError.textContent = '';
                passwordError.classList.add('hidden');
                passwordError.textContent = '';
                alertBox.classList.add('hidden');
            }

            // AJAX / API Driven Login Submission
            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                clearErrors();

                const email = document.getElementById('email').value.trim();
                const password = document.getElementById('password').value;
                const remember = document.getElementById('remember').checked;
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

                // UI loading state
                loginBtn.disabled = true;
                btnSpinner.classList.remove('hidden');

                try {
                    const response = await fetch("{{ route('admin.login.submit') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken || '',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({
                            email: email,
                            password: password,
                            remember: remember
                        })
                    });

                    const data = await response.json();

                    if (response.ok && data.success) {
                        window.location.href = data.redirect_url || "{{ route('admin.dashboard') }}";
                    } else {
                        loginBtn.disabled = false;
                        btnSpinner.classList.add('hidden');

                        if (data.errors) {
                            if (data.errors.email) {
                                emailError.textContent = data.errors.email[0];
                                emailError.classList.remove('hidden');
                            }
                            if (data.errors.password) {
                                passwordError.textContent = data.errors.password[0];
                                passwordError.classList.remove('hidden');
                            }
                        }

                        showAlert('error', data.message || 'Login failed. Please check your credentials.');
                    }
                } catch (error) {
                    // Fallback to traditional form submission if API call fails
                    loginBtn.disabled = false;
                    btnSpinner.classList.add('hidden');
                    btnText.textContent = 'Sign In to Dashboard';
                    form.submit();
                }
            });
        });
    </script>
</body>
</html>
