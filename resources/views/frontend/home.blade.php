@extends("frontend.layouts.app")

@section("content")
    <!-- Carousel Area -->
    @if(isset($sliders) && $sliders->count() > 0)
    <div class="relative w-full h-[500px] md:h-[650px] bg-[#e3dcd1]" x-data="heroCarousel()">
        
        <div class="swiper mySwiper w-full h-full">
            <div class="swiper-wrapper">
                
                @foreach($sliders as $slider)
                <div class="swiper-slide w-full h-full relative">
                    <!-- Background Image -->
                    <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset($slider->image) }}');"></div>
                    <div class="absolute inset-0 bg-black/40"></div> <!-- Overlay for text readability -->
                    
                    <div class="w-full h-full px-4 md:px-8 flex items-center relative z-10">
                        <div class="max-w-7xl mx-auto w-full">
                            <div class="w-full md:w-1/2 flex flex-col items-start pe-8 z-20">
                                @if(!empty($slider->title))
                                <h2 class="text-[3.5rem] md:text-[5rem] font-black text-white leading-[1.05] tracking-tight drop-shadow-sm mb-5">
                                    {{ __($slider->title) }}
                                </h2>
                                @endif
                                
                                @if(!empty($slider->description))
                                <p class="text-white font-medium text-lg md:text-xl mb-10 drop-shadow-sm max-w-md">
                                    {{ __($slider->description) }}
                                </p>
                                @endif
                                
                                @if(!empty($slider->button_label) && !empty($slider->redirect_link))
                                <a href="{{ url($slider->redirect_link) }}" class="bg-primary-600 hover:bg-primary-500 text-white font-bold py-4 px-8 rounded-lg flex items-center gap-3 transition duration-300">
                                    {{ __($slider->button_label) }}
                                    <span class="bg-white/20 rounded-full w-6 h-6 flex items-center justify-center">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                    </span>
                                </a>
                                @elseif(!empty($slider->redirect_link))
                                <a href="{{ url($slider->redirect_link) }}" class="bg-primary-600 hover:bg-primary-500 text-white font-bold py-4 px-8 rounded-lg flex items-center gap-3 transition duration-300">
                                    {{ __('Explore More') }}
                                    <span class="bg-white/20 rounded-full w-6 h-6 flex items-center justify-center">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                    </span>
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- Navigation buttons -->
            <div class="swiper-button-next !w-12 !h-12 !bg-white !text-gray-800 rounded-full shadow-md !end-8 !top-1/2 hidden md:flex hover:scale-110 transition"></div>
            <div class="swiper-button-prev !w-12 !h-12 !bg-white !text-gray-800 rounded-full shadow-md !start-8 !top-1/2 hidden md:flex hover:scale-110 transition"></div>
            
            <!-- Pagination -->
            <div class="swiper-pagination !bottom-8"></div>
        </div>
    </div>
    @endif


        <div class="dynamic-sections">
        @php
            $sectionsData = json_decode($settings['homepage_builder_sections'] ?? '[]', true);
            
            if (empty($sectionsData) || !is_array($sectionsData)) {
                $sectionsData = [
                    ['id' => 1, 'name' => 'Category Carousel', 'show' => true, 'mainHeading' => 'Category Carousel', 'smallHeading' => 'Shop by Category'],
                    ['id' => 2, 'name' => 'Featured Products', 'show' => true, 'mainHeading' => 'Featured Products', 'smallHeading' => 'Top Picks'],
                    ['id' => 3, 'name' => 'Banner Row 1', 'show' => true],
                    ['id' => 4, 'name' => 'New Arrivals', 'show' => true, 'mainHeading' => 'New Arrivals', 'smallHeading' => 'Just Added'],
                    ['id' => 5, 'name' => 'Store Benefits', 'show' => true, 'mainHeading' => 'Store Benefits', 'smallHeading' => 'Why Shop With Us'],
                    ['id' => 6, 'name' => 'Best Sellers', 'show' => true, 'mainHeading' => 'Best Sellers', 'smallHeading' => 'Customer Favorites'],
                    ['id' => 7, 'name' => 'Banner Row 2', 'show' => true],
                    ['id' => 8, 'name' => 'Trending Products', 'show' => true, 'mainHeading' => 'Trending Products', 'smallHeading' => 'Hot Right Now'],
                    ['id' => 9, 'name' => 'Sale Products', 'show' => true, 'mainHeading' => 'Sale Products', 'smallHeading' => 'Special Offers'],
                    ['id' => 10, 'name' => 'Brands', 'show' => true, 'mainHeading' => 'Brands', 'smallHeading' => 'Shop by Brand'],
                    ['id' => 11, 'name' => 'More Products', 'show' => true, 'mainHeading' => 'More Products', 'smallHeading' => 'Discover More'],
                    ['id' => 12, 'name' => 'Banner Row 3', 'show' => true],
                    ['id' => 14, 'name' => 'Banner Row 4', 'show' => true],
                    ['id' => 15, 'name' => 'Banner Row 5', 'show' => true],
                    ['id' => 13, 'name' => 'Trust Benefits', 'show' => true, 'mainHeading' => 'Trust Benefits', 'smallHeading' => 'Secure Shopping']
                ];
            } else {
                usort($sectionsData, function($a, $b) { return ($a['order'] ?? 0) <=> ($b['order'] ?? 0); });
            }
            
            $builderSettings = json_decode($settings['homepage_builder_settings'] ?? '{}', true);
            
            $idToView = [
                1 => 'category-carousel',
                2 => 'featured-products',
                3 => 'banner-row-1',
                4 => 'new-arrivals',
                5 => 'store-benefits',
                6 => 'best-sellers',
                7 => 'banner-row-2',
                8 => 'trending-products',
                9 => 'sale-products',
                10 => 'brands',
                11 => 'more-products',
                12 => 'banner-row-3',
                14 => 'banner-row-4',
                15 => 'banner-row-5',
                13 => 'trust-benefits'
            ];
        @endphp

        @foreach($sectionsData as $section)
            @if(filter_var($section['show'] ?? true, FILTER_VALIDATE_BOOLEAN))
                @if(isset($idToView[$section['id']]))
                    @include("frontend.sections." . $idToView[$section['id']], [
                        'mainHeading' => $section['mainHeading'] ?? $section['name'],
                        'smallHeading' => $section['smallHeading'] ?? '',
                        'builderSettings' => $builderSettings,
                        'twoColumnBanners' => $twoColumnBanners ?? []
                    ])
                @endif
            @endif
        @endforeach
    </div>
<!-- Mega Footer -->

@endsection
