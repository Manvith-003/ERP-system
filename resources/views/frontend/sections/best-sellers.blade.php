<!-- Section -->
    <section class="w-full px-4 md:px-8 py-6 md:py-8 lg:py-12">
        <div class="max-w-7xl mx-auto w-full">
        <div class="mb-8">
            <h4 class="text-primary-600 font-bold text-xs tracking-wider uppercase mb-1">{{ __($smallHeading ?? 'Handpicked For You') }}</h4>
            <div class="flex justify-between items-center">
                <h2 class="text-3xl font-black text-gray-900 tracking-tight">{{ __($mainHeading ?? 'Products') }}</h2>
                <a href="#" class="text-sm font-semibold text-primary-600 hover:text-primary-800 flex items-center gap-1">{{ __('View All') }} <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></a>
            </div>
        </div>

        <div class="relative" x-data="productsCarousel('bestSellersSwiper')">
            <!-- Swiper Container -->
            <div class="swiper bestSellersSwiper overflow-hidden pb-4">
                <div class="swiper-wrapper">
                    @forelse($bestSellers ?? [] as $product)
                    <!-- Product Card -->
                    <div class="swiper-slide w-64 md:w-72">
                        <div class="bg-white border border-gray-100 rounded-xl p-3 shadow-sm hover:shadow-md hover:border-primary-300 transition-all group h-full flex flex-col">
                            <a href="{{ route('product.show', $product->slug) }}" class="relative block bg-gray-100 rounded-lg h-72 w-full mb-4 flex items-center justify-center overflow-hidden group-hover:opacity-90 transition-opacity">
                                @if($product->sale_price)
                                <div class="absolute top-3 start-3 bg-red-500 text-white text-[10px] font-bold px-2 py-1 rounded-full">SALE</div>
                                @endif
                                
                                @if($product->featured_image)
                                    <img src="{{ asset($product->featured_image) }}" alt="{{ __($product->name) }}" class="w-full h-full object-cover">
                                @elseif(!empty($product->gallery_images) && isset($product->gallery_images[0]))
                                    <img src="{{ Str::startsWith($product->gallery_images[0], ['http', 'data:']) ? $product->gallery_images[0] : asset($product->gallery_images[0]) }}" alt="{{ __($product->name) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="text-5xl text-gray-400">📦</div>
                                                                @endif
<!-- Hover Actions -->
                                <div class="absolute top-3 end-3 flex flex-col gap-2 opacity-0 group-hover:opacity-100 transition-all duration-300 translate-x-4 group-hover:translate-x-0 z-20">
                                    <button @click.prevent="alert('Add to Wishlist')" class="w-8 h-8 bg-white rounded-full flex items-center justify-center text-gray-500 hover:text-red-500 hover:bg-gray-50 shadow-md transition-colors" title="{{ __('Add to Wishlist') }}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                                    </button>
                                    <button @click.prevent="alert('Compare')" class="w-8 h-8 bg-white rounded-full flex items-center justify-center text-gray-500 hover:text-primary-600 hover:bg-gray-50 shadow-md transition-colors" title="{{ __('Compare') }}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                                    </button>
                                </div>
                            </a>
                            <a href="{{ route('product.show', $product->slug) }}">
                                <h3 class="font-bold text-gray-900 text-sm mb-1 leading-tight line-clamp-2 hover:text-primary-600 transition-colors">{{ __($product->name) }}</h3>
                            </a>
                            <div class="flex items-center gap-1 mb-2">
                                <svg class="w-3 h-3 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <span class="text-xs text-gray-500 font-medium">5.0</span>
                            </div>
                            <div class="flex items-end gap-2 mb-4 mt-auto">
                                <span class="font-black text-gray-900 text-lg">₹{{ number_format($product->sale_price ?? $product->regular_price, 2) }}</span>
                                @if($product->sale_price)
                                <span class="text-xs text-gray-400 line-through mb-1">₹{{ number_format($product->regular_price, 2) }}</span>
                                @endif
                            </div>
                            <button @click="$store.cart.add({ id: {{ $product->id }}, name: '{{ addslashes(__($product->name)) }}', price: {{ $product->sale_price ?? $product->regular_price }}, image: '{{ $product->featured_image ? asset($product->featured_image) : (isset($product->gallery_images[0]) ? asset($product->gallery_images[0]) : '') }}', sku: '{{ $product->sku ?? '' }}' })" class="w-full bg-primary-50 group-hover:bg-primary-600 hover:!bg-primary-700 text-primary-600 group-hover:text-white font-bold py-2 rounded-lg text-sm flex items-center justify-center gap-2 transition-colors mt-auto">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                {{ __('Add to Cart') }}
                            </button>
                        </div>
                    </div>
                    @empty
                    <div class="w-full text-center py-8 text-gray-500">No products found.</div>
                    @endforelse
                </div>
            </div>
            <!-- Navigation Buttons -->
            <button class="swiper-button-prev"></button>
            <button class="swiper-button-next"></button>
        </div>
        </div>
    </section>