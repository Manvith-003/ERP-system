@extends('frontend.layouts.app')
@section('title', 'My Wishlist')

@section('content')
<div class="bg-[#F4F8FB] py-8 px-4 md:px-8">
    <div class="max-w-7xl mx-auto">
        <div>
            <h5 class="text-primary-600 font-bold text-xs tracking-wider uppercase mb-2">Saved for later</h5>
            <h1 class="text-3xl font-bold text-gray-900">My Wishlist</h1>
            <p class="text-gray-500 mt-2 text-sm">Keep your favourite products together and return to them anytime.</p>
        </div>
    </div>
</div>

<div class="bg-white py-20 min-h-[50vh] px-4 md:px-8">
    <div class="max-w-7xl mx-auto">
        
        @php
            $wishlists = Auth::user()->wishlists()->with('product')->get();
        @endphp

        @if($wishlists->isEmpty())
        <!-- Wishlist Empty State -->
        <div class="border border-dashed border-gray-200 rounded-xl p-16 text-center bg-gray-50/50">
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-blue-50 text-primary-600 mb-6">
                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
            </div>
            
            <h2 class="text-3xl font-bold text-gray-900 mb-3">Your wishlist is empty</h2>
            <p class="text-gray-500 mb-8">Save products you like and they will appear here.</p>
            
            <a href="{{ url('/shop') }}" class="inline-block bg-secondary-600 hover:bg-secondary-700 text-white font-medium px-8 py-3 rounded-md transition">
                Explore Products
            </a>
        </div>
        @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($wishlists as $wishlist)
                @php $product = $wishlist->product; @endphp
                @if($product)
                <div class="bg-white border border-gray-100 rounded-xl p-3 shadow-sm flex flex-col relative group">
                    <a href="{{ route('product.show', $product->slug) }}" class="relative block bg-gray-100 rounded-lg w-full aspect-[3/4] mb-4 flex items-center justify-center overflow-hidden">
                        @if($product->featured_image)
                            <img src="{{ asset($product->featured_image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        @elseif(!empty($product->gallery_images) && isset($product->gallery_images[0]))
                            <img src="{{ Str::startsWith($product->gallery_images[0], ['http', 'data:']) ? $product->gallery_images[0] : asset($product->gallery_images[0]) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="text-5xl text-gray-400">📦</div>
                        @endif
                    </a>
                    
                    <a href="{{ route('product.show', $product->slug) }}">
                        <h3 class="font-bold text-gray-900 text-sm mb-1 leading-tight line-clamp-2 hover:text-primary-600 transition-colors">{{ $product->name }}</h3>
                    </a>
                    
                    <div class="flex items-center gap-1 mb-2">
                        <svg class="w-3 h-3 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <span class="text-xs text-gray-500 font-medium">4.8</span>
                    </div>
                    
                    <div class="flex items-end gap-2 mb-4">
                        <span class="font-black text-gray-900 text-lg">₹{{ number_format($product->sale_price ?? $product->regular_price, 2) }}</span>
                        @if($product->sale_price)
                        <span class="text-xs text-gray-400 line-through mb-1">₹{{ number_format($product->regular_price, 2) }}</span>
                        @endif
                    </div>
                    
                    <button @click="$store.cart.add({ id: {{ $product->id }}, name: '{{ addslashes($product->name) }}', price: {{ $product->sale_price ?? $product->regular_price }}, image: '{{ $product->featured_image ? asset($product->featured_image) : (isset($product->gallery_images[0]) ? asset($product->gallery_images[0]) : '') }}', sku: '{{ $product->sku ?? '' }}' })" class="w-full bg-primary-50 text-primary-600 hover:bg-primary-600 hover:text-white font-bold py-2 rounded-lg text-sm flex items-center justify-center gap-2 transition-colors mt-auto mb-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        Add to Cart
                    </button>
                    
                    <button @click="fetch(`/wishlist/toggle/{{ $product->id }}`, { method: 'POST', headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content, 'Accept': 'application/json'} }).then(() => { window.location.reload(); })" class="w-full border border-gray-200 text-gray-500 hover:bg-gray-50 hover:text-red-500 font-bold py-2 rounded-lg text-sm flex items-center justify-center gap-2 transition-colors">
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        Remove
                    </button>
                </div>
                @endif
            @endforeach
        </div>
        @endif

    </div>
</div>
@endsection
