<!DOCTYPE html>
@php
    $headerCategories = class_exists(\App\Models\Category::class) ? \App\Models\Category::where('status', 1)->orderBy('id', 'asc')->get() : collect();
    $languages = class_exists(\App\Models\Language::class) ? \App\Models\Language::all() : collect();
    $currentLang = $languages->where('code', \Illuminate\Support\Facades\App::getLocale())->first() ?? $languages->where('is_default', true)->first();
    $isRtl = $currentLang ? $currentLang->is_rtl : false;
@endphp
<html lang="{{ \Illuminate\Support\Facades\App::getLocale() }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $settings['website_name'] ?? 'Theme One - Premium Website Solutions' }}</title>
    @if(!empty($settings['favicon']))
        <link rel="icon" type="image/x-icon" href="{{ Storage::url($settings['favicon']) }}">
    @endif

    <!-- Google Analytics -->
    @if(isset($settings['analytics_enabled']) && $settings['analytics_enabled'] == '1')
        @if(!empty($settings['analytics_script']))
            {!! $settings['analytics_script'] !!}
        @elseif(!empty($settings['analytics_tracking_id']))
            <script async src="https://www.googletagmanager.com/gtag/js?id={{ $settings['analytics_tracking_id'] }}"></script>
            <script>
              window.dataLayer = window.dataLayer || [];
              function gtag(){dataLayer.push(arguments);}
              gtag('js', new Date());
              gtag('config', '{{ $settings['analytics_tracking_id'] }}');
            </script>
        @endif
    @endif
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
    <style>
        @keyframes marquee {
            0% { transform: translateX(0%); }
            100% { transform: translateX(-50%); }
        }
        @keyframes marquee-right {
            0% { transform: translateX(-50%); }
            100% { transform: translateX(0%); }
        }
        
        .swiper-button-next, .swiper-button-prev {
            width: 40px;
            height: 40px;
            background-color: white;
            border-radius: 50%;
            color: #333;
            box-shadow: 0 4px 12px rgb(0 0 0 / 0.15);
            top: 156px; /* card padding(12) + half of image height(288/2) = 156 */
            transform: translateY(-50%);
            margin-top: 0;
        }
        .swiper-button-prev {
            left: -20px;
        }
        .swiper-button-next {
            right: -20px;
        }
        .swiper-button-next::after, .swiper-button-prev::after {
            font-family: swiper-icons !important;
            font-size: 14px !important;
            font-weight: bold !important;
            line-height: 1 !important;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        @media (max-width: 520px) {
            .swiper-button-next, .swiper-button-prev {
                display: none !important;
            }
        }
        
        .swiper-pagination-bullet {
            width: 24px;
            height: 4px;
            border-radius: 2px;
            background-color: #cbd5e1;
            opacity: 1;
            transition: all 0.3s ease;
        }
        .swiper-pagination-bullet-active {
            background-color: #2563eb;
            width: 24px;
        }
    </style>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    @php
        $bodyFont = explode(' / ', $settings['body_font'] ?? 'Inter')[0];
        $headingFont = explode(' / ', $settings['heading_font'] ?? 'Inter')[0];
        $fonts = array_unique([$bodyFont, $headingFont]);
        $fontUrl = 'https://fonts.googleapis.com/css2?family=' . implode('&family=', array_map(function($font) { return str_replace(' ', '+', $font) . ':wght@400;500;600;700;800;900'; }, $fonts)) . '&display=swap';
    @endphp
    <link href="{{ $fontUrl }}" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: 'color-mix(in srgb, {{ $settings["primary_color"] ?? "#2563eb" }} 10%, white)',
                            100: 'color-mix(in srgb, {{ $settings["primary_color"] ?? "#2563eb" }} 20%, white)',
                            500: 'color-mix(in srgb, {{ $settings["primary_color"] ?? "#2563eb" }} 80%, white)',
                            600: '{{ $settings["primary_color"] ?? "#2563eb" }}',
                            700: 'color-mix(in srgb, {{ $settings["primary_color"] ?? "#2563eb" }} 80%, black)',
                        },
                        secondary: {
                            50: 'color-mix(in srgb, {{ $settings["secondary_color"] ?? "#10b981" }} 10%, white)',
                            100: 'color-mix(in srgb, {{ $settings["secondary_color"] ?? "#10b981" }} 20%, white)',
                            500: 'color-mix(in srgb, {{ $settings["secondary_color"] ?? "#10b981" }} 80%, white)',
                            600: '{{ $settings["secondary_color"] ?? "#10b981" }}',
                            700: 'color-mix(in srgb, {{ $settings["secondary_color"] ?? "#10b981" }} 80%, black)',
                        }
                    },
                    fontFamily: {
                        sans: ['"{{ $bodyFont }}"', 'sans-serif'],
                        serif: ['"{{ $headingFont }}"', 'serif'],
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        :root {
            --base-font-size: {{ $settings['base_font_size'] ?? 16 }}px;
        }
        html { font-size: var(--base-font-size) !important; }
        body { background-color: {{ $settings['bg_color'] ?? '#ffffff' }}; }
    </style>
</head>
<body class="bg-white min-h-screen font-sans pb-16 md:pb-0">
    
    <!-- 4-Tier Navbar -->
    <header class="w-full {{ ($settings['sticky_header'] ?? '1') === '1' ? 'sticky top-0' : 'relative' }} z-50 shadow-sm">
        <!-- Tier 1: Marquee Banner -->
        @if(($settings['enable_marquee'] ?? '1') === '1')
        <div class="overflow-hidden whitespace-nowrap" style="background-color: {{ $settings['marquee_bg_color'] ?? '#111827' }}; color: {{ $settings['marquee_text_color'] ?? '#ffffff' }}; font-size: {{ $settings['marquee_font_size'] ?? '11' }}px; font-weight: 600; padding-top: 0.375rem; padding-bottom: 0.375rem;">
            @php
                $marqueeText = $settings['marquee_text'] ?? 'Free shipping on eligible orders &bull; Secure checkout &bull; Easy order tracking';
                $marqueeSpeed = $settings['marquee_speed'] ?? '28';
                $marqueeDirection = ($settings['marquee_direction'] ?? 'left') === 'right' ? 'marquee-right' : 'marquee';
            @endphp
            <div class="inline-block" style="animation: {{ $marqueeDirection }} {{ $marqueeSpeed }}s linear infinite;">
                <span class="mx-4">{!! __($marqueeText) !!}</span>
                
                <!-- Duplicate for seamless loop -->
                <span class="mx-4">&bull;</span>
                <span class="mx-4">{!! __($marqueeText) !!}</span>
            </div>
        </div>
        @endif

        <!-- Tier 2: Secondary Top Bar -->
        <div class="bg-primary-600 text-white text-xs py-2 px-4 md:px-8 relative z-50">
            <div class="max-w-7xl mx-auto w-full flex justify-between items-center">
                <div class="font-medium" style="color: {{ $settings['utility_text_color'] ?? '#ffffff' }};">{!! __($settings['utility_text'] ?? 'Free shipping on showcase orders above <span class="font-bold">₹999</span>') !!}</div>
                <div class="hidden md:flex gap-4 font-medium opacity-90">
                    <a href="#" class="hover:text-white transition">{{ __('Track Order') }}</a>
                    <a href="#" class="hover:text-white transition">{{ __('Shipping Policy') }}</a>
                    <a href="#" class="hover:text-white transition flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        +91 99999 99999
                    </a>
                    <!-- Language Switcher -->
                    @if($languages->count() > 1)
                    <div x-data="{ open: false }" class="relative ms-2 flex items-center border-s border-white/20 ps-4">
                        <button @click="open = !open" @click.away="open = false" class="flex items-center gap-1.5 hover:text-white transition">
                            @if($currentLang && $currentLang->flag)
                                <img src="{{ $currentLang->flag }}" alt="{{ $currentLang->name }}" class="w-4 h-3 rounded-sm object-cover">
                            @endif
                            <span>{{ $currentLang ? __($currentLang->name) : __('Language') }}</span>
                            <i class="fas fa-chevron-down text-[10px]"></i>
                        </button>
                        <div x-show="open" style="display: none;" class="absolute top-full right-0 mt-2 w-32 bg-white rounded shadow-lg overflow-hidden z-50 py-1 text-gray-800 border border-gray-100">
                            @foreach($languages as $lang)
                                <a href="{{ route('lang.switch', $lang->code) }}" class="flex items-center gap-2 px-3 py-1.5 hover:bg-gray-100 transition {{ \Illuminate\Support\Facades\App::getLocale() === $lang->code ? 'bg-gray-50 text-primary-600' : '' }}">
                                    @if($lang->flag)
                                        <img src="{{ $lang->flag }}" alt="{{ $lang->name }}" class="w-4 h-3 rounded-sm object-cover">
                                    @endif
                                    <span>{{ $lang->name }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Tier 3: Main Header -->
        <div class="bg-white border-b border-gray-100" x-data="{ mobileMenuOpen: false }">

            {{-- ─── DESKTOP LAYOUT ──────────────────────────────────── --}}
            <div class="hidden md:block px-8 py-4">
                <div class="max-w-7xl mx-auto w-full flex items-center justify-between gap-8">
                    <!-- Logo -->
                    <a href="{{ url('/') }}" class="flex items-center gap-2 text-2xl font-black text-gray-900 tracking-tight shrink-0">
                        @if(!empty($settings['logo']))
                            <img src="{{ Storage::url($settings['logo']) }}" alt="{{ $settings['website_name'] ?? 'Logo' }}" class="h-10 object-contain">
                        @else
                            <div class="w-10 h-10 bg-primary-500 rounded-lg flex items-center justify-center text-white shrink-0">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M16 6V4a4 4 0 00-8 0v2H3v14a2 2 0 002 2h14a2 2 0 002-2V6h-5zM10 4a2 2 0 014 0v2h-4V4zm8 16H6V8h2v2a1 1 0 002 0V8h4v2a1 1 0 002 0V8h2v12z"/></svg>
                            </div>
                            {{ $settings['website_name'] ?? 'Ecommerce' }}
                        @endif
                    </a>

                    <!-- Search Bar -->
                    <div class="flex-1 max-w-2xl relative" x-data="globalSearch()">
                        <form action="{{ route('shop') }}" method="GET" class="flex shadow-sm border border-gray-200 rounded-md bg-white relative z-50">
                            <select name="category" x-model="category" @change="fetchResults" class="bg-gray-50 border-e border-gray-200 text-sm px-4 py-3 outline-none text-gray-700 font-medium rounded-s-md appearance-none cursor-pointer pe-8 bg-[url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%23131313%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22%2F%3E%3C%2Fsvg%3E')] bg-no-repeat bg-[length:10px_10px] bg-[right_12px_center]">
                                <option value="">{{ __('All Categories') }}</option>
                                @foreach($headerCategories as $cat)
                                    <option value="{{ $cat->slug }}">{{ __($cat->name) }}</option>
                                @endforeach
                            </select>
                            <input type="text" name="q" x-model="searchQuery" @input.debounce.300ms="fetchResults" @focus="showDropdown = true" @click.away="showDropdown = false" placeholder="{{ __('Search products, brand or SKU...') }}" class="flex-1 px-4 py-3 outline-none text-sm w-full" autocomplete="off">
                            <button type="submit" class="bg-secondary-600 text-white px-6 py-3 flex items-center justify-center hover:bg-secondary-700 transition rounded-e-md">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </button>
                        </form>
                        <!-- Dropdown Results -->
                        <div x-cloak x-show="showDropdown && searchQuery.length > 0" x-transition.opacity class="absolute top-full start-0 w-full mt-2 bg-white rounded-xl shadow-[0_10px_40px_-10px_rgba(0,0,0,0.1)] border border-gray-100 p-2 z-40">
                            <div x-show="isLoading" class="p-4 text-center text-sm text-gray-500"><i class="fas fa-spinner fa-spin me-2"></i> Searching...</div>
                            <div x-show="!isLoading && results.length === 0" class="p-4 text-center text-sm text-gray-500">No products found matching your search.</div>
                            <template x-for="product in results" :key="product.id">
                                <a :href="'/product/' + product.slug" class="flex items-center gap-4 p-3 hover:bg-gray-50 rounded-lg transition">
                                    <div class="w-14 h-14 bg-gray-100 rounded-lg flex items-center justify-center shrink-0 overflow-hidden">
                                        <template x-if="product.image"><img :src="product.image" class="w-full h-full object-cover"></template>
                                        <template x-if="!product.image"><span class="text-3xl drop-shadow-md">📦</span></template>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-sm font-bold text-gray-900 truncate" x-text="product.name"></h4>
                                        <p class="text-[11px] text-gray-500 mt-0.5" x-text="product.brand"></p>
                                    </div>
                                    <div class="text-end shrink-0">
                                        <span class="text-sm font-bold text-primary-600" x-text="new Intl.NumberFormat('en-IN', {style: 'currency', currency: 'INR'}).format(product.price)"></span>
                                    </div>
                                </a>
                            </template>
                        </div>
                    </div>

                    <!-- Desktop Action Icons -->
                    <div class="flex items-center gap-6 shrink-0">
                        <div class="relative" x-data="{ openAccount: false }" @click.away="openAccount = false">
                            <a href="javascript:void(0)" @click="openAccount = !openAccount" class="flex flex-col items-center text-gray-600 hover:text-primary-600 transition">
                                <svg class="w-6 h-6 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                <span class="text-[11px] font-medium">{{ __('Account') }}</span>
                            </a>
                            <div x-cloak x-show="openAccount" x-transition.opacity class="absolute top-full end-0 mt-4 bg-white shadow-xl rounded-xl p-6 border border-gray-100 z-50 w-72 cursor-default">
                                @guest
                                    <a href="{{ route('user.login') }}" class="block w-full bg-primary-600 hover:bg-primary-700 text-white text-center py-3 rounded-lg font-bold text-[13px] tracking-wide transition mb-4">{{ __('LOGIN') }}</a>
                                    <div class="text-center text-[13px] text-gray-500">{{ __('Don\'t have an account?') }} <a href="{{ route('user.register') }}" class="text-gray-900 font-semibold hover:text-primary-600 transition">{{ __('Register') }}</a></div>
                                @else
                                    <div class="text-center mb-4">
                                        <p class="text-[13px] text-gray-500">{{ __('Welcome back,') }}</p>
                                        <p class="font-bold text-gray-900">{{ Auth::user()->name }}</p>
                                    </div>
                                    <a href="{{ route('user.dashboard') }}" class="block w-full bg-primary-600 hover:bg-primary-700 text-white text-center py-3 rounded-lg font-bold text-[13px] tracking-wide transition mb-4">{{ __('DASHBOARD') }}</a>
                                    <form method="POST" action="{{ route('logout.submit') }}" class="w-full">
                                        @csrf
                                        <button type="submit" class="block w-full border border-gray-200 hover:bg-gray-50 text-gray-700 text-center py-2.5 rounded-lg font-bold text-[13px] tracking-wide transition">{{ __('LOGOUT') }}</button>
                                    </form>
                                @endguest
                            </div>
                        </div>
                        <a href="{{ Auth::check() ? route('user.wishlist') : route('user.login') }}" x-data class="flex flex-col items-center text-gray-600 hover:text-primary-600 transition relative">
                            <div x-cloak x-show="$store.wishlist.count > 0" x-text="$store.wishlist.count" class="absolute -top-1 -start-2 bg-rose-500 text-white text-[10px] w-4 h-4 rounded-full flex items-center justify-center font-bold"></div>
                            <svg class="w-6 h-6 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                            <span class="text-[11px] font-medium">{{ __('Wishlist') }}</span>
                        </a>
                        <a href="{{ route('cart') }}" x-data class="flex flex-col items-center text-gray-600 hover:text-primary-600 transition relative">
                            <div x-cloak x-show="$store.cart.totalItems > 0" x-text="$store.cart.totalItems" class="absolute -top-1 -start-2 bg-rose-500 text-white text-[10px] w-4 h-4 rounded-full flex items-center justify-center font-bold"></div>
                            <svg class="w-6 h-6 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            <span class="text-[11px] font-medium">{{ __('Cart') }}</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- ─── MOBILE LAYOUT ───────────────────────────────────── --}}
            <div class="md:hidden">
                <!-- Row 1: Logo + Icons -->
                <div class="flex items-center justify-between px-4 py-3">
                    <!-- Logo -->
                    <a href="{{ url('/') }}" class="flex items-center gap-2">
                        @if(!empty($settings['logo']))
                            <img src="{{ Storage::url($settings['logo']) }}" alt="{{ $settings['website_name'] ?? 'Logo' }}" class="h-9 object-contain">
                        @else
                            <div class="w-9 h-9 bg-primary-500 rounded-lg flex items-center justify-center text-white shrink-0">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M16 6V4a4 4 0 00-8 0v2H3v14a2 2 0 002 2h14a2 2 0 002-2V6h-5zM10 4a2 2 0 014 0v2h-4V4zm8 16H6V8h2v2a1 1 0 002 0V8h4v2a1 1 0 002 0V8h2v12z"/></svg>
                            </div>
                            <span class="text-lg font-black text-gray-900 tracking-tight">{{ $settings['website_name'] ?? 'Ecommerce' }}</span>
                        @endif
                    </a>

                    <!-- Mobile Right Icons: Hamburger | Account | Cart -->
                    <div class="flex items-center gap-4">
                        <!-- Hamburger -->
                        <button @click="mobileMenuOpen = true" class="text-gray-700 hover:text-primary-600 focus:outline-none" aria-label="Open menu">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </button>
                        <!-- Account -->
                        <a href="{{ Auth::check() ? route('user.dashboard') : route('user.login') }}" class="text-gray-600 hover:text-primary-600 transition">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </a>
                        <!-- Wishlist -->
                        <a href="{{ Auth::check() ? route('user.wishlist') : route('user.login') }}" x-data class="relative text-gray-600 hover:text-primary-600 transition">
                            <div x-cloak x-show="$store.wishlist.count > 0" x-text="$store.wishlist.count" class="absolute -top-1.5 -end-1.5 bg-rose-500 text-white text-[10px] w-4 h-4 rounded-full flex items-center justify-center font-bold"></div>
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </a>
                        <!-- Cart -->
                        <a href="{{ route('cart') }}" x-data class="relative text-gray-600 hover:text-primary-600 transition">
                            <div x-cloak x-show="$store.cart.totalItems > 0" x-text="$store.cart.totalItems" class="absolute -top-1.5 -end-1.5 bg-rose-500 text-white text-[10px] w-4 h-4 rounded-full flex items-center justify-center font-bold"></div>
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Row 2: Search Bar -->
                <div class="px-4 pb-3" x-data="globalSearch()">
                    <form action="{{ route('shop') }}" method="GET" class="flex border border-gray-200 rounded-lg bg-white shadow-sm overflow-hidden relative z-50">
                        <input type="text" name="q" x-model="searchQuery" @input.debounce.300ms="fetchResults" @focus="showDropdown = true" @click.away="showDropdown = false" placeholder="{{ __('Search products...') }}" class="flex-1 px-4 py-2.5 outline-none text-sm" autocomplete="off">
                        <button type="submit" class="bg-primary-600 text-white px-4 py-2.5 flex items-center justify-center hover:bg-primary-700 transition shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </button>
                    </form>
                    <!-- Mobile Search Dropdown -->
                    <div x-cloak x-show="showDropdown && searchQuery.length > 0" x-transition.opacity class="absolute start-4 end-4 mt-1 bg-white rounded-xl shadow-lg border border-gray-100 p-2 z-40">
                        <div x-show="isLoading" class="p-3 text-center text-sm text-gray-500"><i class="fas fa-spinner fa-spin me-2"></i> Searching...</div>
                        <div x-show="!isLoading && results.length === 0" class="p-3 text-center text-sm text-gray-500">No products found.</div>
                        <template x-for="product in results" :key="product.id">
                            <a :href="'/product/' + product.slug" class="flex items-center gap-3 p-2.5 hover:bg-gray-50 rounded-lg transition">
                                <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center shrink-0 overflow-hidden">
                                    <template x-if="product.image"><img :src="product.image" class="w-full h-full object-cover"></template>
                                    <template x-if="!product.image"><span class="text-xl">📦</span></template>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-bold text-gray-900 truncate" x-text="product.name"></p>
                                    <span class="text-xs font-bold text-primary-600" x-text="new Intl.NumberFormat('en-IN', {style: 'currency', currency: 'INR'}).format(product.price)"></span>
                                </div>
                            </a>
                        </template>
                    </div>
                </div>
            </div>

            {{-- ─── MOBILE SLIDE-IN DRAWER ──────────────────────────── --}}
            <!-- Backdrop -->
            <div x-cloak x-show="mobileMenuOpen" @click="mobileMenuOpen = false"
                 x-transition:enter="transition-opacity ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-black/50 z-[60] md:hidden">
            </div>

            <!-- Drawer Panel -->
            <div x-cloak x-show="mobileMenuOpen"
                 x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="-translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transition ease-in duration-200 transform"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="-translate-x-full"
                 class="fixed top-0 start-0 h-full w-72 bg-white z-[70] overflow-y-auto shadow-2xl md:hidden flex flex-col">

                <!-- Drawer Header -->
                <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                    <span class="text-base font-bold text-gray-900">{{ __('Navigation') }}</span>
                    <button @click="mobileMenuOpen = false" class="text-gray-400 hover:text-gray-700 transition p-1 rounded-md hover:bg-gray-100" aria-label="Close menu">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Nav Links -->
                <nav class="flex-1 px-3 py-3">
                    @php
                        $mobileMenuData = json_decode($settings['header_menu'] ?? '[]', true);
                        if (empty($mobileMenuData)) {
                            $mobileMenuData = [
                                ['url' => url('/'), 'label' => 'Home', 'show' => true],
                                ['url' => route('shop'), 'label' => 'Shop', 'show' => true],
                                ['url' => '#', 'label' => 'Track Order', 'show' => true],
                                ['url' => '#', 'label' => 'Contact', 'show' => true],
                            ];
                        } else {
                            usort($mobileMenuData, function($a, $b) {
                                return ($a['order'] ?? 0) <=> ($b['order'] ?? 0);
                            });
                        }
                    @endphp
                    @foreach($mobileMenuData as $item)
                        @if($item['show'] ?? true)
                            <a href="{{ $item['url'] }}" @click="mobileMenuOpen = false"
                               class="flex items-center justify-between px-3 py-3.5 text-sm font-semibold text-gray-800 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition border-b border-gray-100 last:border-0">
                                {{ __($item['label']) }}
                                <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        @endif
                    @endforeach

                    @if(($settings['app_download_link'] ?? '') !== '')
                    <a href="{{ $settings['app_download_link'] }}" @click="mobileMenuOpen = false"
                       class="flex items-center justify-between px-3 py-3.5 text-sm font-semibold text-gray-800 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition border-b border-gray-100">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            {{ __('Install App') }}
                        </span>
                        <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                    @endif

                    <!-- Browse Categories Section -->
                    @if($headerCategories->count() > 0)
                    <div class="mt-4 mb-2 px-3">
                        <p class="text-[11px] font-bold text-primary-600 uppercase tracking-widest">{{ __('Browse Categories') }}</p>
                    </div>
                    @foreach($headerCategories as $cat)
                        <a href="{{ route('shop', ['category' => $cat->slug]) }}" @click="mobileMenuOpen = false"
                           class="flex items-center justify-between px-3 py-3.5 text-sm font-semibold text-gray-800 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition border-b border-gray-100 last:border-0">
                            {{ __($cat->name) }}
                            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    @endforeach
                    @endif
                </nav>
            </div>
        </div>

        <!-- Tier 4: Bottom Navigation (Desktop Only) -->
        <div class="hidden md:block bg-white px-8 pb-2 border-b border-gray-200 shadow-sm">
            <div class="max-w-7xl mx-auto w-full flex items-center justify-between">
                <div class="flex items-center gap-8">
                    <!-- Categories Dropdown -->
                    <div class="relative" x-data="{ open: false }" @click.away="open = false">
                        <div @click="open = !open" class="bg-primary-600 hover:bg-primary-700 transition text-white px-6 py-3.5 flex items-center gap-3 cursor-pointer font-semibold rounded-md">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                            {{ __('Browse Categories') }}
                            <svg class="w-4 h-4 ms-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                        <!-- Dropdown Menu -->
                        <div x-cloak x-show="open" x-transition.opacity class="absolute top-full start-0 w-64 bg-white shadow-xl rounded-b-lg py-3 border border-gray-100 z-50 mt-1">
                            @foreach($headerCategories as $cat)
                                <a href="{{ route('shop', ['category' => $cat->slug]) }}" class="block px-6 py-3 text-[13px] font-bold text-gray-700 hover:bg-gray-50 hover:text-primary-600 transition">{{ __($cat->name) }}</a>
                            @endforeach
                        </div>
                    </div>
                    <!-- Main Nav Links -->
                    <nav class="flex items-center gap-6 text-sm font-bold text-gray-700">
                        @php
                            $headerMenuData = json_decode($settings['header_menu'] ?? '[]', true);
                            if (empty($headerMenuData)) {
                                $headerMenuData = [
                                    ['url' => url('/'), 'label' => 'Home', 'show' => true],
                                    ['url' => route('shop'), 'label' => 'Shop', 'show' => true],
                                    ['url' => '#', 'label' => 'Track Order', 'show' => true],
                                    ['url' => '#', 'label' => 'Contact', 'show' => true],
                                ];
                            } else {
                                usort($headerMenuData, function($a, $b) {
                                    return ($a['order'] ?? 0) <=> ($b['order'] ?? 0);
                                });
                            }
                        @endphp
                        @foreach($headerMenuData as $item)
                            @if($item['show'] ?? true)
                                <a href="{{ $item['url'] }}" class="hover:text-primary-600 transition">{{ __($item['label']) }}</a>
                            @endif
                        @endforeach
                    </nav>
                </div>
                <!-- Support Block -->
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-primary-50 text-primary-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <div>
                        <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wide">{{ __('Need help?') }}</div>
                        <div class="text-sm font-black text-gray-800">+91 99999 99999</div>
                    </div>
                </div>
            </div>
        </div>
    </header>


    <!-- Main Content -->
    <main class="min-h-screen bg-gray-50/30">
        @yield("content")
    </main>

    <!-- Newsletter Section -->
    @if(($settings['newsletter_enabled'] ?? '1') == '1')
    <div class="bg-secondary-600 py-8">
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="text-white text-center md:text-left">
                    <h3 class="text-2xl font-bold mb-1 tracking-wide">{{ __($settings['newsletter_title'] ?? 'Subscribe our Newsletter') }}</h3>
                    <p class="text-white/90 text-sm">{{ __($settings['newsletter_subtitle'] ?? 'Choose your necessary products from this feature categories') }}</p>
                </div>
                <div class="w-full md:w-auto flex-1 max-w-xl md:ml-auto">
                    <form action="{{ route('subscribe') }}" method="POST" class="flex w-full bg-white rounded-sm overflow-hidden h-[48px]">
                        @csrf
                        <input type="email" name="email" placeholder="{{ __('Enter your email') }}" class="flex-1 px-4 text-sm text-gray-700 outline-none border-none focus:ring-0" required>
                        <button type="submit" class="px-8 bg-primary-600 text-white text-[13px] font-bold uppercase tracking-wider hover:bg-primary-700 transition-colors">{{ __($settings['newsletter_button_label'] ?? 'SUBSCRIBE') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif

    <footer class="bg-[#0b1324] text-white pt-16 pb-8 border-t border-white/5">
        <div class="max-w-7xl mx-auto px-4 md:px-8">
            <div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-5 gap-x-4 gap-y-10 md:gap-10 mb-16">
                <!-- Brand Info -->
                <div class="col-span-2 lg:col-span-2">
                    <h2 class="text-3xl font-black text-white tracking-tighter flex items-center gap-2 mb-6">
                        @if(!empty($settings['logo']))
                            <img src="{{ Storage::url($settings['logo']) }}" alt="{{ $settings['website_name'] ?? 'Logo' }}" class="h-10 object-contain bg-white rounded p-1">
                        @else
                            <span class="bg-primary-600 text-white w-10 h-10 rounded-xl flex items-center justify-center">{{ substr($settings['website_name'] ?? 'E', 0, 1) }}</span>
                            {{ $settings['website_name'] ?? 'Ecommerce' }}
                        @endif
                    </h2>
                    <p class="text-gray-400 text-sm leading-relaxed mb-6 max-w-sm">{{ __($settings['footer_about'] ?? 'Your ultimate destination for premium quality products, unbeatable prices, and exceptional customer service. Shop with confidence today.') }}</p>
                    <div class="flex items-center gap-4">
                        @php
                            $socialIcons = json_decode($settings['social_icons'] ?? '[]', true);
                            if (!empty($socialIcons)) {
                                usort($socialIcons, function($a, $b) { return ($a['order'] ?? 0) <=> ($b['order'] ?? 0); });
                            }
                        @endphp
                        @foreach($socialIcons as $icon)
                            @if($icon['show'] ?? true)
                                <a href="{{ $icon['url'] }}" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center hover:bg-secondary-600 transition duration-300" target="_blank" rel="noopener noreferrer">
                                    <i class="{{ $icon['icon'] }} text-lg"></i>
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-span-1">
                    <h4 class="font-bold text-lg mb-6 tracking-wide">{{ __('Quick Links') }}</h4>
                    <ul class="flex flex-col gap-3 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-primary-400 transition">{{ __('About Us') }}</a></li>
                        <li><a href="#" class="hover:text-primary-400 transition">{{ __('Contact Us') }}</a></li>
                        <li><a href="#" class="hover:text-primary-400 transition">{{ __('Careers') }}</a></li>
                        <li><a href="#" class="hover:text-primary-400 transition">{{ __('Store Locations') }}</a></li>
                        <li><a href="#" class="hover:text-primary-400 transition">{{ __('Affiliate Program') }}</a></li>
                    </ul>
                </div>

                <!-- Customer Service -->
                <div class="col-span-1">
                    <h4 class="font-bold text-lg mb-6 tracking-wide">{{ __($settings['footer_menu_heading'] ?? 'Customer Service') }}</h4>
                    <ul class="flex flex-col gap-3 text-sm text-gray-400">
                        @php
                            $footerMenuData = json_decode($settings['footer_menu'] ?? '[]', true);
                            if (empty($footerMenuData)) {
                                $footerMenuData = [
                                    ['url' => '/page/about-us', 'label' => 'About Us', 'show' => true],
                                    ['url' => '/page/shipping-policy', 'label' => 'Shipping Policy', 'show' => true],
                                    ['url' => '/page/return-refund-policy', 'label' => 'Return & Refund', 'show' => true],
                                    ['url' => '/page/privacy-policy', 'label' => 'Privacy Policy', 'show' => true],
                                    ['url' => '/page/terms-conditions', 'label' => 'Terms & Conditions', 'show' => true],
                                ];
                            } else {
                                usort($footerMenuData, function($a, $b) {
                                    return ($a['order'] ?? 0) <=> ($b['order'] ?? 0);
                                });
                            }
                        @endphp
                        @foreach($footerMenuData as $item)
                            @if($item['show'] ?? true)
                                <li><a href="{{ $item['url'] }}" class="hover:text-primary-400 transition">{{ __($item['label']) }}</a></li>
                            @endif
                        @endforeach
                    </ul>
                </div>

                <!-- Contact -->
                <div class="col-span-2 lg:col-span-1">
                    <h4 class="font-bold text-lg mb-6 tracking-wide">{{ __('Contact Us') }}</h4>
                    <ul class="flex flex-col gap-4 text-sm text-gray-400">
                        <li class="flex gap-3">
                            <svg class="w-5 h-5 text-primary-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>{{ $settings['address'] ?? '123 Commerce Blvd, Tech Park, San Francisco, CA 94107' }}</span>
                        </li>
                        <li class="flex gap-3">
                            <svg class="w-5 h-5 text-primary-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <span>{{ $settings['email'] ?? 'support@ecommerce.com' }}</span>
                        </li>
                        <li class="flex gap-3">
                            <svg class="w-5 h-5 text-primary-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <span>{{ $settings['phone'] ?? '+1 (800) 123-4567' }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Bottom Footer -->
            <div class="border-t border-white/10 pt-8 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-gray-500">
                <p>{!! $settings['copyright_text'] ?? '&copy; ' . date("Y") . ' ' . ($settings["website_name"] ?? "Ecommerce") . '. All rights reserved.' !!}</p>

                <div class="flex items-center gap-2 text-[20px] text-gray-500">
                    @php
                        $paymentIcons = json_decode($settings['payment_icons'] ?? '[]', true);
                        if (!empty($paymentIcons)) {
                            usort($paymentIcons, function($a, $b) { return ($a['order'] ?? 0) <=> ($b['order'] ?? 0); });
                        }
                    @endphp
                    @foreach($paymentIcons as $icon)
                        @if($icon['show'] ?? true)
                            @if(!empty($icon['imagePreview']))
                                <img src="{{ $icon['imagePreview'] }}" alt="{{ $icon['name'] ?? 'Payment' }}" title="{{ $icon['name'] ?? '' }}" class="h-6 object-contain grayscale opacity-50 hover:grayscale-0 hover:opacity-100 transition cursor-pointer">
                            @endif
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp Button -->
    @if(($settings['whatsapp_chat'] ?? '0') === '1')
        <a href="https://wa.me/{{ $settings['whatsapp_number'] ?? '' }}" target="_blank" 
           class="fixed bottom-20 md:bottom-6 z-50 w-14 h-14 bg-green-500 text-white rounded-full flex items-center justify-center shadow-[0_4px_14px_0_rgba(34,197,94,0.39)] hover:shadow-[0_6px_20px_rgba(34,197,94,0.23)] hover:-translate-y-1 transition-all duration-300
                  {{ ($settings['whatsapp_position'] ?? 'left') === 'right' ? 'end-6' : 'start-6' }}
                  {{ ($settings['whatsapp_mobile_display'] ?? '1') === '0' ? 'hidden md:flex' : '' }}">
            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.441-1.273.6-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824zm-3.423-14.416c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm.029 18.88c-1.161 0-2.305-.292-3.318-.844l-3.677.964 1.003-3.535c-.655-1.055-1.002-2.274-1.002-3.528 0-3.921 3.19-7.111 7.113-7.111 3.922 0 7.113 3.19 7.113 7.111 0 3.921-3.19 7.112-7.113 7.112z"/></svg>
        </a>
    @endif

    <!-- Mobile Bottom Navigation -->
    <div class="md:hidden fixed bottom-0 left-0 w-full bg-white shadow-[0_-4px_12px_rgba(0,0,0,0.05)] border-t border-gray-100 z-[60]">
        <div class="flex justify-around items-center h-16">
            <!-- Home -->
            <a href="{{ url('/') }}" class="flex flex-col items-center justify-center w-full h-full text-gray-500 hover:text-primary-600 transition {{ request()->is('/') ? 'text-primary-600' : '' }}">
                <i class="fas fa-home text-[1.1rem] mb-1"></i>
                <span class="text-[10px] font-semibold tracking-wide">{{ __('Home') }}</span>
            </a>
            
            <!-- Shop -->
            <a href="{{ route('shop') }}" class="flex flex-col items-center justify-center w-full h-full text-gray-500 hover:text-primary-600 transition {{ request()->routeIs('shop') ? 'text-primary-600' : '' }}">
                <i class="fas fa-th-large text-[1.1rem] mb-1"></i>
                <span class="text-[10px] font-semibold tracking-wide">{{ __('Shop') }}</span>
            </a>

            <!-- Cart -->
            <a href="{{ route('cart') }}" class="flex flex-col items-center justify-center w-full h-full text-gray-500 hover:text-primary-600 transition relative {{ request()->routeIs('cart.*') || request()->is('cart') ? 'text-primary-600' : '' }}">
                <div class="relative">
                    <i class="fas fa-shopping-bag text-[1.1rem] mb-1"></i>
                    <span x-show="$store.cart.totalItems > 0" x-text="$store.cart.totalItems" x-cloak class="absolute -top-1.5 -right-2 bg-primary-600 text-white text-[9px] font-bold px-1.5 py-0.5 rounded-full min-w-[16px] text-center shadow-sm"></span>
                </div>
                <span class="text-[10px] font-semibold tracking-wide">{{ __('Cart') }}</span>
            </a>

            <!-- Wishlist -->
            <a href="{{ route('user.wishlist') }}" class="flex flex-col items-center justify-center w-full h-full text-gray-500 hover:text-primary-600 transition relative {{ request()->routeIs('user.wishlist') ? 'text-primary-600' : '' }}">
                <div class="relative">
                    <i class="far fa-heart text-[1.1rem] mb-1"></i>
                    <span x-show="$store.wishlist.count > 0" x-text="$store.wishlist.count" x-cloak class="absolute -top-1.5 -right-2 bg-red-500 text-white text-[9px] font-bold px-1.5 py-0.5 rounded-full min-w-[16px] text-center shadow-sm"></span>
                </div>
                <span class="text-[10px] font-semibold tracking-wide">{{ __('Wishlist') }}</span>
            </a>

            <!-- Profile -->
            @auth
            <a href="{{ route('user.dashboard') }}" class="flex flex-col items-center justify-center w-full h-full text-gray-500 hover:text-primary-600 transition {{ request()->routeIs('user.*') && !request()->routeIs('user.wishlist') ? 'text-primary-600' : '' }}">
                <i class="far fa-user text-[1.1rem] mb-1"></i>
                <span class="text-[10px] font-semibold tracking-wide">{{ __('Account') }}</span>
            </a>
            @else
            <a href="{{ route('user.login') }}" class="flex flex-col items-center justify-center w-full h-full text-gray-500 hover:text-primary-600 transition {{ request()->routeIs('user.login') ? 'text-primary-600' : '' }}">
                <i class="far fa-user text-[1.1rem] mb-1"></i>
                <span class="text-[10px] font-semibold tracking-wide">{{ __('Login') }}</span>
            </a>
            @endauth
        </div>
    </div>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('heroCarousel', () => ({
                init() {
                    new Swiper(".mySwiper", {
                        effect: "fade",
                        fadeEffect: { crossFade: true },
                        loop: true,
                        autoplay: {
                            delay: 5000,
                            disableOnInteraction: false,
                        },
                        pagination: {
                            el: ".swiper-pagination",
                            clickable: true,
                        },
                        navigation: {
                            nextEl: ".swiper-button-next",
                            prevEl: ".swiper-button-prev",
                        },
                    });
                }
            }));

            Alpine.data('productsCarousel', (className) => ({
                init() {
                    new Swiper("." + className, {
                        slidesPerView: 2,
                        spaceBetween: 12,
                        breakpoints: {
                            640: {
                                slidesPerView: "auto",
                                spaceBetween: 16,
                            },
                            768: {
                                slidesPerView: "auto",
                                spaceBetween: 24,
                            },
                        },
                        navigation: {
                            nextEl: "." + className + " ~ .swiper-button-next",
                            prevEl: "." + className + " ~ .swiper-button-prev",
                        },
                    });
                }
            }));

            Alpine.data('categoryCarousel', () => ({
                init() {
                    new Swiper(".categorySwiper", {
                        slidesPerView: 3,
                        spaceBetween: 16,
                        breakpoints: {
                            480: { slidesPerView: 4, spaceBetween: 16 },
                            640: { slidesPerView: 5, spaceBetween: 20 },
                            768: { slidesPerView: 6, spaceBetween: 20 },
                            1024: { slidesPerView: 7, spaceBetween: 24 },
                            1280: { slidesPerView: 8, spaceBetween: 24 },
                        },
                        navigation: {
                            nextEl: ".categorySwiper ~ .swiper-button-next",
                            prevEl: ".categorySwiper ~ .swiper-button-prev",
                        },
                    });
                }
            }));
        });
    </script>
    <script>
    document.addEventListener('alpine:init', () => {
        Alpine.store('cart', {
            items: [],
            appliedCoupon: null,
            
            init() {
                this.sync();
            },
            
            async sync() {
                try {
                    const res = await fetch('/api/cart');
                    const data = await res.json();
                    this.items = data.items;
                    if(data.coupon && data.coupon.code) {
                        this.appliedCoupon = data.coupon;
                    } else {
                        this.appliedCoupon = null;
                    }
                } catch(e) {}
            },

            async add(product, qty = 1) {
                try {
                    const res = await fetch('/api/cart/add', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content },
                        body: JSON.stringify({ product_id: product.id, qty: Number(qty) })
                    });
                    const data = await res.json();
                    this.items = data.items;
                } catch(e) {}
            },
            
            async updateQty(index, change) {
                if (!this.items[index]) return;
                let newQty = this.items[index].qty + change;
                if (newQty > 0) {
                    try {
                        const res = await fetch('/api/cart/update', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content },
                            body: JSON.stringify({ product_id: this.items[index].id, qty: newQty })
                        });
                        const data = await res.json();
                        this.items = data.items;
                    } catch(e) {}
                }
            },
            
            async removeItem(index) {
                if (!this.items[index]) return;
                try {
                    const res = await fetch('/api/cart/remove', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content },
                        body: JSON.stringify({ product_id: this.items[index].id })
                    });
                    const data = await res.json();
                    this.items = data.items;
                } catch(e) {}
            },
            
            get totalItems() {
                const items = Array.isArray(this.items) ? this.items : [];
                return items.reduce((sum, item) => sum + Number(item.qty), 0);
            },
            
            get subtotal() {
                const items = Array.isArray(this.items) ? this.items : [];
                return items.reduce((sum, item) => sum + (Number(item.price) * Number(item.qty)), 0);
            },
            
            get discount() {
                if (!this.appliedCoupon) return 0;
                if (this.appliedCoupon.discountType === 'percent') {
                    return this.subtotal * (Number(this.appliedCoupon.discountValue) / 100);
                }
                return Number(this.appliedCoupon.discountValue);
            },
            
            get total() {
                return Math.max(0, this.subtotal - this.discount);
            },

            async applyCoupon(coupon) {
                try {
                    const res = await fetch('/api/cart/coupon', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content },
                        body: JSON.stringify({ code: coupon.code })
                    });
                    const data = await res.json();
                    this.items = data.items;
                    if(data.coupon && data.coupon.code) {
                        this.appliedCoupon = data.coupon;
                    } else {
                        this.appliedCoupon = null;
                    }
                } catch(e) {}
            },

            async removeCoupon() {
                try {
                    const res = await fetch('/api/cart/coupon', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content },
                        body: JSON.stringify({ code: null })
                    });
                    const data = await res.json();
                    this.items = data.items;
                    this.appliedCoupon = null;
                } catch(e) {}
            }
        });

        Alpine.store('wishlist', {
            count: 0,
            items: [],
            
            init() {
                fetch('/wishlist/state', {
                    headers: { 'Accept': 'application/json' }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        this.count = data.wishlist_count;
                        this.items = data.wishlisted_ids;
                    }
                });
            },
            
            toggle(productId) {
                fetch(`/wishlist/toggle/${productId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                        'Accept': 'application/json'
                    }
                })
                .then(res => {
                    if (res.status === 401 || res.status === 419) {
                        window.location.href = '/user/login';
                        return;
                    }
                    return res.json();
                })
                .then(data => {
                    if (data && data.status === 'success') {
                        this.count = data.wishlist_count;
                        this.items = data.wishlisted_ids;
                    }
                });
            },
            
            has(productId) {
                return this.items.includes(Number(productId)) || this.items.includes(String(productId));
            }
        });

        Alpine.data('globalSearch', () => ({
            searchQuery: '',
            category: '',
            showDropdown: false,
            results: [],
            isLoading: false,

            async fetchResults() {
                if (this.searchQuery.length === 0) {
                    this.results = [];
                    return;
                }
                
                this.isLoading = true;
                this.showDropdown = true;
                
                try {
                    const url = new URL(window.location.origin + '/api/search');
                    url.searchParams.append('q', this.searchQuery);
                    if (this.category) {
                        url.searchParams.append('category', this.category);
                    }

                    const res = await fetch(url);
                    this.results = await res.json();
                } catch (e) {
                    console.error('Search failed', e);
                } finally {
                    this.isLoading = false;
                }
            }
        }));
    });
    </script>

</body>
</html>
