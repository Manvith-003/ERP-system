<!-- Shop by Category Section -->
    <section class="w-full px-4 md:px-8 py-8 md:py-12 lg:py-16">
        <div class="max-w-7xl mx-auto w-full">
        <div class="mb-10">
            <h4 class="text-primary-600 font-bold text-xs tracking-wider uppercase mb-1">{{ __($smallHeading ?? 'Explore Collections') }}</h4>
            <div class="flex justify-between items-center">
                <h2 class="text-3xl font-black text-gray-900 tracking-tight">{{ __($mainHeading ?? 'Shop by Category') }}</h2>
                <a href="#" class="text-sm font-semibold text-primary-600 hover:text-primary-800 flex items-center gap-1">{{ __('View All') }} <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></a>
            </div>
        </div>
        
        <div class="relative px-2 md:px-0">
            <div class="swiper category-swiper">
                <div class="swiper-wrapper">
                    @php
                        $carouselCats = class_exists(\App\Models\Category::class) ? \App\Models\Category::where('status', 1)->orderBy('id', 'asc')->get() : collect();
                    @endphp
                    @foreach($carouselCats as $cat)
                    <div class="swiper-slide">
                        <a href="#" class="flex flex-col items-center group">
                            <div class="w-24 h-24 sm:w-32 sm:h-32 {{ ($builderSettings['categoryImageStyle'] ?? 'Circle') === 'Square' ? 'rounded-2xl' : 'rounded-full' }} bg-gray-100 flex items-center justify-center mb-4 overflow-hidden group-hover:shadow-lg transition duration-300">
                                @if($cat->image)
                                    <img src="{{ asset($cat->image) }}" alt="{{ $cat->name }}" class="w-full h-full object-cover hover:scale-110 transition duration-500">
                                @elseif($cat->icon)
                                    <i class="{{ $cat->icon }} text-3xl sm:text-5xl text-gray-400"></i>
                                @else
                                    <span class="text-2xl sm:text-3xl text-gray-400"><i class="fas fa-tags"></i></span>
                                @endif
                            </div>
                            <span class="font-bold text-xs sm:text-sm text-gray-800 text-center">{{ __($cat->name) }}</span>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
            <!-- Slider buttons -->
            <div class="swiper-button-prev category-prev"></div>
            <div class="swiper-button-next category-next"></div>
        </div>

        <style>
            .category-swiper-wrapper {
                position: relative;
            }
            .category-prev, .category-next {
                top: 50px; /* Centered on the 128px image (or 96px on mobile) */
            }
            @media (min-width: 640px) {
                .category-prev, .category-next {
                    top: 64px; 
                }
            }
        </style>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (typeof Swiper !== 'undefined') {
                    new Swiper('.category-swiper', {
                        slidesPerView: 3,
                        spaceBetween: 12,
                        navigation: {
                            nextEl: '.category-next',
                            prevEl: '.category-prev',
                        },
                        breakpoints: {
                            520: {
                                slidesPerView: 4,
                                spaceBetween: 16,
                            },
                            768: {
                                slidesPerView: 5,
                                spaceBetween: 24,
                            },
                            1024: {
                                slidesPerView: 7,
                                spaceBetween: 24,
                            }
                        }
                    });
                }
            });
        </script>
        </div>
    </section>
