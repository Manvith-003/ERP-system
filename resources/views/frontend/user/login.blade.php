@extends("frontend.layouts.app")

@section('title', 'Login')

@section('content')
@php
    $loginEnabled = ($settings['login_page_enabled'] ?? 'true');
    if ($loginEnabled === 'false' || $loginEnabled === false) {
        abort(404, 'Login is currently disabled.');
    }

    $loginImage = ($settings['login_page_image'] ?? null);
    $imageUrl = $loginImage ? (Str::startsWith($loginImage, ['http://', 'https://']) ? $loginImage : asset($loginImage)) : 'https://via.placeholder.com/800x1200?text=Login+Image';
    
    $imagePosition = ($settings['login_page_image_position'] ?? 'left');
    $containerClass = $imagePosition === 'right' ? 'md:flex-row-reverse' : 'md:flex-row';
@endphp

<div class="min-h-screen flex flex-col {{ $containerClass }} bg-white">
    
    <!-- Left Side Image -->
    <div class="hidden md:flex md:w-1/2 bg-gray-50">
        <img src="{{ $imageUrl }}" class="w-full h-full object-cover" alt="Login Banner">
    </div>
    
    <!-- Right Side Form -->
    <div class="w-full md:w-1/2 flex items-center justify-center p-8 lg:p-24">
        <div class="w-full max-w-md">
            
            <div class="flex items-center justify-between mb-2">
                <h2 class="text-[32px] md:text-[40px] font-extrabold text-black">Sign In</h2>
            </div>
            
            <p class="text-gray-400 text-[14px] mb-8 font-medium">Please Login to continue to your account</p>
            
            @php
                $google = json_decode($settings['social_login_google'] ?? '{}', true);
                $facebook = json_decode($settings['social_login_facebook'] ?? '{}', true);
                $linkedin = json_decode($settings['social_login_linkedin'] ?? '{}', true);
                
                $googleEnabled = is_array($google) && isset($google['enabled']) && ($google['enabled'] === true || $google['enabled'] === 'true');
                $facebookEnabled = is_array($facebook) && isset($facebook['enabled']) && ($facebook['enabled'] === true || $facebook['enabled'] === 'true');
                $linkedinEnabled = is_array($linkedin) && isset($linkedin['enabled']) && ($linkedin['enabled'] === true || $linkedin['enabled'] === 'true');
                $anySocial = $googleEnabled || $facebookEnabled || $linkedinEnabled;
            @endphp
            
            @if($anySocial)
            <div class="mb-6 grid grid-cols-1 gap-3 sm:grid-cols-{{ collect([$googleEnabled, $facebookEnabled, $linkedinEnabled])->filter()->count() }}">
                @if($googleEnabled)
                <div>
                    <a href="#" class="w-full inline-flex justify-center py-2.5 px-4 border border-gray-300 rounded-md shadow-sm bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                        <span class="sr-only">Sign in with Google</span>
                        <i class="fab fa-google text-red-500 text-lg"></i>
                    </a>
                </div>
                @endif

                @if($facebookEnabled)
                <div>
                    <a href="#" class="w-full inline-flex justify-center py-2.5 px-4 border border-gray-300 rounded-md shadow-sm bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                        <span class="sr-only">Sign in with Facebook</span>
                        <i class="fab fa-facebook text-blue-600 text-lg"></i>
                    </a>
                </div>
                @endif

                @if($linkedinEnabled)
                <div>
                    <a href="#" class="w-full inline-flex justify-center py-2.5 px-4 border border-gray-300 rounded-md shadow-sm bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                        <span class="sr-only">Sign in with LinkedIn</span>
                        <i class="fab fa-linkedin text-blue-700 text-lg"></i>
                    </a>
                </div>
                @endif
            </div>

            <div class="mb-6 relative">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-200"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="px-2 bg-white text-gray-500">Or continue with</span>
                </div>
            </div>
            @endif
            
            <form action="{{ route('login.submit') }}" method="POST" class="space-y-6">
                @csrf
                
                <!-- Email Field -->
                <div>
                    <label class="block text-[13px] text-gray-700 font-medium mb-1.5">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}" required 
                           class="w-full px-4 py-3 bg-[#fdfde8] border @error('email') border-red-500 @else border-[#f5f5dc] @enderror rounded-md text-sm text-gray-800 focus:outline-none focus:ring-1 focus:ring-gray-300">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Password Field -->
                <div>
                    <label class="block text-[13px] text-gray-700 font-medium mb-1.5">
                        Password <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="password" name="password" required 
                               class="w-full px-4 py-3 bg-[#fdfde8] border @error('password') border-red-500 @else border-[#f5f5dc] @enderror rounded-md text-sm text-gray-800 focus:outline-none focus:ring-1 focus:ring-gray-300"
                               x-data="{ show: false }"
                               :type="show ? 'text' : 'password'">
                        <button type="button" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none"
                                @click="$el.previousElementSibling.type = $el.previousElementSibling.type === 'password' ? 'text' : 'password'">
                            <i class="fas fa-eye-slash text-sm"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Remember Me & Forgot Password -->
                <div class="flex items-center justify-between pt-2">
                    <div class="flex items-center">
                        <input id="remember_me" name="remember" type="checkbox" checked
                               class="h-4 w-4 text-primary-600 focus:ring-primary-600 border-gray-300 rounded cursor-pointer">
                        <label for="remember_me" class="ml-2 block text-[13px] text-gray-700 font-medium cursor-pointer">
                            Remember Me
                        </label>
                    </div>
                    
                    <div class="text-[13px]">
                        <a href="{{ route('user.forgot-password') }}" class="font-semibold text-black hover:underline">
                            Forgot Password?
                        </a>
                    </div>
                </div>
                
                <!-- ReCAPTCHA -->
                @if(($settings['recaptcha_enabled'] ?? '0') == '1')
                    @if(($settings['recaptcha_version'] ?? 'v2') == 'v2')
                        <div class="mb-4">
                            <script src="https://www.google.com/recaptcha/api.js" async defer></script>
                            <div class="g-recaptcha" data-sitekey="{{ $settings['recaptcha_site_key'] ?? '' }}"></div>
                            @error('g-recaptcha-response')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    @else
                        <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response">
                        <script src="https://www.google.com/recaptcha/api.js?render={{ $settings['recaptcha_site_key'] ?? '' }}"></script>
                        <script>
                            grecaptcha.ready(function() {
                                grecaptcha.execute('{{ $settings['recaptcha_site_key'] ?? '' }}', {action: 'login'}).then(function(token) {
                                    document.getElementById('g-recaptcha-response').value = token;
                                });
                            });
                        </script>
                        @error('g-recaptcha-response')
                            <p class="text-red-500 text-xs mt-1 mb-2">{{ $message }}</p>
                        @enderror
                    @endif
                @endif
                
                <!-- Submit Button -->
                <div>
                    <button type="submit" class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-md shadow-sm text-[15px] font-semibold text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-600 transition-colors">
                        Sign In
                    </button>
                </div>
            </form>
            

            
            <div class="mt-8 text-center text-[14px]">
                <span class="text-gray-500">Don't have an account?</span>
                <a href="{{ route('user.register') }}" class="font-bold text-primary-600 hover:text-primary-700 ml-1 transition-colors">Create Account</a>
            </div>
            
        </div>
    </div>
</div>
@endsection
