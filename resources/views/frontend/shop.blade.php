@extends('frontend.layouts.app')
@section('title', 'Shop')

@section('content')
@php
@endphp


<!-- Page Header -->
<div class="bg-[#F9F8F6] pt-16 pb-12 text-center">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">Shop</h1>
    <div class="text-sm text-gray-500">
        <a href="{{ url('/') }}" class="hover:text-gray-900 transition">Homepage</a> 
        <span class="mx-1">›</span> 
        <span class="text-gray-400">Shop</span>
    </div>
    
    <!-- Horizontal Category Nav -->
    <div class="mt-8 flex justify-center space-x-6 md:space-x-10 text-xs font-bold tracking-widest text-gray-800 uppercase overflow-x-auto px-4 pb-2">
        @foreach($categories->take(5) as $cat)
            <a href="#" class="hover:text-gray-500 whitespace-nowrap">{{ $cat->name }}</a>
        @endforeach
    </div>
</div>

<div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <form id="filter-form" action="{{ route('shop') }}" method="GET" class="flex flex-col lg:flex-row gap-10">
        
        <!-- Sidebar -->
        <div class="w-full lg:w-64 flex-shrink-0 space-y-10">
            
            <!-- Category -->
            <div>
                <h3 class="text-base font-bold text-gray-900 mb-4">Category</h3>
                <ul class="space-y-3">
                    @foreach($categories as $category)
                    <li>
                        <label class="flex justify-between items-center text-sm text-gray-600 hover:text-gray-900 cursor-pointer group">
                            <div class="flex items-center space-x-2">
                                <input type="radio" name="category" value="{{ $category->slug }}" class="sr-only" onchange="this.form.submit()" {{ request('category') == $category->slug ? 'checked' : '' }}>
                                <span class="{{ request('category') == $category->slug ? 'font-bold text-gray-900' : '' }} group-hover:text-gray-900 transition">{{ $category->name }}</span>
                            </div>
                            <span class="text-gray-400">{{ $category->products_count ?? 0 }}</span>
                        </label>
                    </li>
                    @endforeach
                </ul>
                @if(request('category'))
                    <button type="button" onclick="document.querySelector('input[name=\'category\']:checked').checked = false; this.form.submit()" class="mt-4 text-xs text-red-500 hover:underline font-medium">Clear Category Filter</button>
                @endif
            </div>

            <!-- Dynamic Attributes -->
            @foreach($attributes as $attribute)
                <div class="pt-6 border-t border-gray-100">
                    <h3 class="text-base font-bold text-gray-900 mb-4">{{ $attribute->name }}</h3>
                    
                    @if($attribute->type === 'color')
                        <div class="grid grid-cols-2 gap-y-3">
                            @forelse($attribute->values as $value)
                            <label class="flex items-center space-x-2 cursor-pointer group">
                                <input type="checkbox" name="attributes[{{ $attribute->id }}][]" value="{{ $value->id }}" onchange="this.form.submit()" class="sr-only peer" {{ in_array($value->id, request()->input('attributes.'.$attribute->id, [])) ? 'checked' : '' }}>
                                <div class="w-4 h-4 rounded-full border border-gray-200 peer-checked:ring-2 peer-checked:ring-offset-1 peer-checked:ring-gray-900 transition" style="background-color: {{ $value->color ?? $value->value }}"></div>
                                <span class="text-xs text-gray-700 group-hover:text-gray-900 peer-checked:font-bold transition">{{ $value->value }}</span>
                            </label>
                            @empty
                                <span class="text-xs text-gray-400">No options</span>
                            @endforelse
                        </div>
                    @else
                        <div class="flex flex-wrap gap-2">
                            @forelse($attribute->values as $value)
                                <label class="cursor-pointer">
                                    <input type="checkbox" name="attributes[{{ $attribute->id }}][]" value="{{ $value->id }}" onchange="this.form.submit()" class="sr-only peer" {{ in_array($value->id, request()->input('attributes.'.$attribute->id, [])) ? 'checked' : '' }}>
                                    <div class="px-3 py-1.5 border border-gray-200 rounded text-xs font-medium text-gray-700 hover:border-gray-400 peer-checked:border-gray-900 peer-checked:bg-gray-900 peer-checked:text-white transition">{{ $value->value }}</div>
                                </label>
                            @empty
                                <span class="text-xs text-gray-400">No options</span>
                            @endforelse
                        </div>
                    @endif
                </div>
            @endforeach

            <!-- Price Range -->
            <div class="pt-6 border-t border-gray-100">
                <h3 class="text-base font-bold text-gray-900 mb-4">Price Range</h3>
                <!-- Simple mock of a range slider -->
                <div class="h-1 w-full bg-gray-200 rounded relative mb-4 mt-6">
                    <div class="absolute left-0 right-1/4 h-full bg-gray-900 rounded"></div>
                    <div class="absolute -top-1.5 left-0 w-4 h-4 bg-gray-900 rounded-full cursor-pointer shadow"></div>
                    <div class="absolute -top-1.5 right-1/4 w-4 h-4 bg-gray-900 rounded-full cursor-pointer shadow"></div>
                </div>
                <div class="flex justify-between text-xs text-gray-600 font-medium">
                    <span>Min price: $0</span>
                    <span>Max price: $300</span>
                </div>
            </div>

            <!-- Brands -->
            <div class="pt-6 border-t border-gray-100 pb-10">
                <h3 class="text-base font-bold text-gray-900 mb-4">Brands</h3>
                <ul class="space-y-3">
                    @foreach($brands as $brand)
                    <li class="flex justify-between items-center text-sm text-gray-600">
                        <label class="flex items-center space-x-2 cursor-pointer">
                            <input type="checkbox" name="brands[]" value="{{ $brand->id }}" class="rounded border-gray-300 text-gray-900 focus:ring-gray-900" onchange="this.form.submit()" {{ in_array($brand->id, request('brands', [])) ? 'checked' : '' }}>
                            <span>{{ $brand->name }}</span>
                        </label>
                        <span class="text-gray-400">{{ $brand->products_count ?? 0 }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
            
        </div>

        <!-- Main Content -->
        <div class="flex-1" x-data="{ viewMode: 'grid' }">
            
            <!-- Toolbar -->
            <div class="flex flex-wrap justify-between items-center mb-6 gap-4">
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-2 border border-gray-200 rounded p-1">
                        <button @click="viewMode = 'grid'" :class="viewMode === 'grid' ? 'bg-gray-900 text-white' : 'text-gray-400 hover:text-gray-900'" class="w-8 h-8 flex items-center justify-center rounded cursor-pointer transition">
                            <i class="fas fa-th-large"></i>
                        </button>
                        <button @click="viewMode = 'list'" :class="viewMode === 'list' ? 'bg-gray-900 text-white' : 'text-gray-400 hover:text-gray-900'" class="w-8 h-8 flex items-center justify-center rounded cursor-pointer transition">
                            <i class="fas fa-bars"></i>
                        </button>
                    </div>
                    <label class="flex items-center space-x-2 text-sm text-gray-600 cursor-pointer">
                        <input type="checkbox" name="on_sale" value="1" onchange="this.form.submit()" class="rounded border-gray-300 text-gray-900 focus:ring-gray-900" {{ request('on_sale') == '1' ? 'checked' : '' }}>
                        <span>Show only products on sale</span>
                    </label>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="text-xs text-gray-500">Sort By</span>
                    <select name="sort" onchange="this.form.submit()" class="border-none bg-gray-100 rounded text-sm py-2 px-3 text-gray-700 outline-none focus:ring-0 cursor-pointer">
                        <option value="" {{ !request('sort') ? 'selected' : '' }}>Sorting</option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest Arrivals</option>
                    </select>
                </div>
            </div>

            <!-- Products Area -->
            <div>
                <!-- Grid View -->
                <div x-show="viewMode === 'grid'" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-10" x-cloak>
                    @forelse($products as $product)
                    <!-- Product Card Vertical -->
                    <div class="group relative">
                        <!-- Image Area -->
                        <div class="relative w-full aspect-[3/4] bg-gray-100 rounded-lg overflow-hidden mb-4">
                            <a href="{{ route('product.show', $product->slug) }}" class="block w-full h-full">
                                @if($product->featured_image)
                                    <img src="{{ asset($product->featured_image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover object-center group-hover:scale-105 transition duration-500">
                                @elseif(!empty($product->gallery_images) && isset($product->gallery_images[0]))
                                    <img src="{{ Str::startsWith($product->gallery_images[0], ['http', 'data:']) ? $product->gallery_images[0] : asset($product->gallery_images[0]) }}" alt="{{ $product->name }}" class="w-full h-full object-cover object-center group-hover:scale-105 transition duration-500">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-gray-200 text-gray-400">
                                        <i class="fas fa-image text-4xl"></i>
                                    </div>
                                @endif
                            </a>

                            <!-- Badges -->
                            <div class="absolute top-3 left-3 flex flex-col space-y-1">
                                @if(\Carbon\Carbon::parse($product->created_at)->diffInDays(now()) < 30)
                                    <span class="bg-[#D3F592] text-gray-900 text-[10px] font-bold px-2.5 py-1 rounded-sm uppercase tracking-wide">NEW</span>
                                @endif
                                @if($product->sale_price > 0 && $product->sale_price < $product->regular_price)
                                    <span class="bg-red-500 text-white text-[10px] font-bold px-2.5 py-1 rounded-sm uppercase tracking-wide">SALE</span>
                                @endif
                            </div>
                            
                            <!-- Hover Actions -->
                            <div class="absolute bottom-4 inset-x-0 flex justify-center opacity-0 group-hover:opacity-100 transition duration-300">
                                <button class="bg-white text-gray-900 rounded-full w-10 h-10 flex items-center justify-center shadow-lg hover:bg-gray-900 hover:text-white transition">
                                    <i class="fas fa-shopping-bag"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Details Area -->
                        <div>
                            <h3 class="text-sm font-medium text-gray-900 mb-1">
                                <a href="{{ route('product.show', $product->slug) }}">{{ $product->name }}</a>
                            </h3>
                            <div class="flex items-center space-x-2 text-sm">
                                @if($product->sale_price > 0 && $product->sale_price < $product->regular_price)
                                    <span class="font-bold text-gray-900">${{ number_format($product->sale_price, 2) }}</span>
                                    <span class="text-gray-400 line-through">${{ number_format($product->regular_price, 2) }}</span>
                                    @php
                                        $discountPercent = round((($product->regular_price - $product->sale_price) / $product->regular_price) * 100);
                                    @endphp
                                    <span class="bg-[#D3F592] text-gray-900 text-[10px] font-bold px-1.5 py-0.5 rounded-sm">
                                        -{{ $discountPercent }}%
                                    </span>
                                @else
                                    <span class="font-bold text-gray-900">${{ number_format($product->regular_price, 2) }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full text-center py-12 text-gray-500">
                        No products found.
                    </div>
                    @endforelse
                </div>

                <!-- List View (Horizontal) -->
                <div x-show="viewMode === 'list'" class="flex flex-col space-y-8" x-cloak>
                    @forelse($products as $product)
                    <div class="flex flex-col md:flex-row gap-6 group relative bg-white p-4 rounded-xl border border-gray-100/50 hover:shadow-sm transition">
                        <!-- Image Area -->
                        <div class="relative w-full md:w-64 flex-shrink-0 aspect-[4/5] bg-gray-100 rounded-lg overflow-hidden">
                            <a href="{{ route('product.show', $product->slug) }}" class="block w-full h-full">
                                @if($product->featured_image)
                                    <img src="{{ asset($product->featured_image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover object-center group-hover:scale-105 transition duration-500">
                                @elseif(!empty($product->gallery_images) && isset($product->gallery_images[0]))
                                    <img src="{{ Str::startsWith($product->gallery_images[0], ['http', 'data:']) ? $product->gallery_images[0] : asset($product->gallery_images[0]) }}" alt="{{ $product->name }}" class="w-full h-full object-cover object-center group-hover:scale-105 transition duration-500">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-gray-200 text-gray-400">
                                        <i class="fas fa-image text-4xl"></i>
                                    </div>
                                @endif
                            </a>

                            <!-- Badges -->
                            <div class="absolute top-3 start-3 flex flex-col space-y-1">
                                @if(\Carbon\Carbon::parse($product->created_at)->diffInDays(now()) < 30)
                                    <span class="bg-[#D3F592] text-gray-900 text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wide">NEW</span>
                                @endif
                            </div>
                        </div>

                        <!-- Details Area -->
                        <div class="flex-1 flex flex-col justify-center py-2">
                            <h3 class="text-xl font-bold text-gray-900 mb-2">
                                <a href="{{ route('product.show', $product->slug) }}" class="hover:text-gray-600 transition">{{ $product->name }}</a>
                            </h3>
                            
                            <div class="flex items-center space-x-3 text-sm mb-4">
                                @if($product->sale_price > 0 && $product->sale_price < $product->regular_price)
                                    <span class="font-bold text-gray-900 text-base">₹{{ number_format($product->sale_price, 2) }}</span>
                                    <span class="text-gray-400 line-through">₹{{ number_format($product->regular_price, 2) }}</span>
                                    @php
                                        $discountPercent = round((($product->regular_price - $product->sale_price) / $product->regular_price) * 100);
                                    @endphp
                                    <span class="bg-[#D3F592] text-gray-900 text-[10px] font-bold px-2 py-0.5 rounded-full">
                                        -{{ $discountPercent }}%
                                    </span>
                                @else
                                    <span class="font-bold text-gray-900 text-base">₹{{ number_format($product->regular_price, 2) }}</span>
                                @endif
                            </div>

                            <p class="text-gray-500 text-sm leading-relaxed mb-4 line-clamp-3 md:line-clamp-4 pe-4">
                                {!! strip_tags($product->description ?? 'Keep your home organized, yet elegant with storage cabinets. Traditionally designed, they are perfect to be used in any place where you need to store.') !!}
                            </p>
                        </div>

                        <!-- Action Area -->
                        <div class="w-full md:w-48 flex-shrink-0 flex flex-col justify-center items-center border-t md:border-t-0 md:border-s border-gray-100 pt-4 md:pt-0 ps-0 md:ps-6">
                            <button @click.prevent="$store.cart.add({ id: {{ $product->id }}, name: '{{ addslashes(__($product->name)) }}', price: {{ $product->sale_price ?? $product->regular_price }}, image: '{{ $product->featured_image ? asset($product->featured_image) : (isset($product->gallery_images[0]) ? asset($product->gallery_images[0]) : '') }}', sku: '{{ $product->sku ?? '' }}' })" class="w-full border border-gray-900 text-gray-900 hover:bg-gray-900 hover:text-white font-bold text-xs uppercase tracking-wider py-3 rounded-full transition mb-6">
                                {{ __('QUICK SHOP') }}
                            </button>
                            <div class="flex justify-center space-x-6 text-gray-500 w-full text-lg">
                                <button @click.prevent="$store.wishlist.toggle({{ $product->id }})" class="hover:text-gray-900 transition" title="{{ __('Wishlist') }}">
                                    <i class="fa-heart" :class="$store.wishlist.has({{ $product->id }}) ? 'fas text-red-500' : 'far'"></i>
                                </button>
                                <button @click.prevent="alert('Compare')" class="hover:text-gray-900 transition" title="{{ __('Compare') }}">
                                    <i class="fas fa-sync-alt"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full text-center py-12 text-gray-500 bg-white rounded-xl border border-gray-100/50">
                        No products found.
                    </div>
                    @endforelse
                </div>
            </div>
            
            <!-- Pagination -->
            <div class="mt-12 flex justify-center">
                {{ $products->links() }}
            </div>

        </div>
    </form>
</div>
@endsection
