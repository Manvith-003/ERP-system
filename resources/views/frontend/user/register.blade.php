@extends("frontend.layouts.app")

@section('title', 'Register - Anvogue')

@section('content')
@php
    $registerEnabled = ($settings['register_page_enabled'] ?? 'true');
    if ($registerEnabled === 'false' || $registerEnabled === false) {
        abort(404, 'Registration is currently disabled.');
    }

    $registerImage = ($settings['register_page_image'] ?? null);
    $imageUrl = $registerImage ? (Str::startsWith($registerImage, ['http://', 'https://']) ? $registerImage : asset($registerImage)) : 'https://via.placeholder.com/800x1200?text=Register+Image';
    
    $imagePosition = ($settings['register_page_image_position'] ?? 'left');
    $containerClass = $imagePosition === 'right' ? 'md:flex-row-reverse' : 'md:flex-row';
@endphp

<div class="min-h-screen flex flex-col {{ $containerClass }} bg-white">
    
    <!-- Left Side Image -->
    <div class="hidden md:flex md:w-1/2 bg-gray-50">
        <img src="{{ $imageUrl }}" class="w-full h-full object-cover" alt="Register Banner">
    </div>
    
    <!-- Right Side Form -->
    <div class="w-full md:w-1/2 flex items-center justify-center p-8 lg:p-12">
        <div class="w-full max-w-md">
            
            <div class="flex items-center justify-between mb-2">
                <h2 class="text-[32px] md:text-[40px] font-extrabold text-black">Create Account</h2>
            </div>
            
            <p class="text-gray-400 text-[14px] mb-8 font-medium">Please fill the details below to create your account</p>
            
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
                        <span class="sr-only">Sign up with Google</span>
                        <i class="fab fa-google text-red-500 text-lg"></i>
                    </a>
                </div>
                @endif

                @if($facebookEnabled)
                <div>
                    <a href="#" class="w-full inline-flex justify-center py-2.5 px-4 border border-gray-300 rounded-md shadow-sm bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                        <span class="sr-only">Sign up with Facebook</span>
                        <i class="fab fa-facebook text-blue-600 text-lg"></i>
                    </a>
                </div>
                @endif

                @if($linkedinEnabled)
                <div>
                    <a href="#" class="w-full inline-flex justify-center py-2.5 px-4 border border-gray-300 rounded-md shadow-sm bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                        <span class="sr-only">Sign up with LinkedIn</span>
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
            
            <form action="{{ route('register.submit') }}" method="POST" class="space-y-4">
                @csrf
                
                <!-- Name Field -->
                <div>
                    <label class="block text-[13px] text-gray-700 font-medium mb-1.5">
                        Full Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}" required 
                           class="w-full px-4 py-3 bg-[#fdfde8] border @error('name') border-red-500 @else border-[#f5f5dc] @enderror rounded-md text-sm text-gray-800 focus:outline-none focus:ring-1 focus:ring-gray-300">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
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
                
                <!-- Confirm Password Field -->
                <div>
                    <label class="block text-[13px] text-gray-700 font-medium mb-1.5">
                        Confirm Password <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="password" name="password_confirmation" required 
                               class="w-full px-4 py-3 bg-[#fdfde8] border border-[#f5f5dc] rounded-md text-sm text-gray-800 focus:outline-none focus:ring-1 focus:ring-gray-300"
                               x-data="{ show: false }"
                               :type="show ? 'text' : 'password'">
                        <button type="button" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none"
                                @click="$el.previousElementSibling.type = $el.previousElementSibling.type === 'password' ? 'text' : 'password'">
                            <i class="fas fa-eye-slash text-sm"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Terms Checkbox -->
                <div class="flex items-start pt-2 pb-2">
                    <div class="flex items-center h-5">
                        <input id="terms" name="terms" type="checkbox" required
                               class="h-4 w-4 text-primary-600 focus:ring-primary-600 border-gray-300 rounded cursor-pointer">
                    </div>
                    <div class="ml-2 text-[13px]">
                        <label for="terms" class="font-medium text-gray-700 cursor-pointer">
                            I agree to the <a href="{{ url('/') }}" class="text-primary-600 hover:underline">Terms of Service</a> and <a href="{{ url('/') }}" class="text-primary-600 hover:underline">Privacy Policy</a>
                        </label>
                    </div>
                </div>
                
                <!-- Submit Button -->
                <div>
                    <button type="submit" class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-md shadow-sm text-[15px] font-semibold text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-600 transition-colors">
                        Create Account
                    </button>
                </div>
            </form>
            
            <div class="mt-8 text-center text-[14px]">
                <span class="text-gray-500">Already have an account?</span>
                <a href="{{ route('user.login') }}" class="font-bold text-primary-600 hover:text-primary-700 ml-1 transition-colors">Sign In</a>
            </div>
            
        </div>
    </div>
</div>
@endsection
