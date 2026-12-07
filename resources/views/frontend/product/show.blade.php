@extends('frontend.layouts.app')
@section('title', $product->name ?? 'Product')

@section('content')
@php
    // Real product is passed from the controller/route

    $attributes = [];
    if (isset($product) && $product->type === 'variable' && $product->variations) {
        foreach ($product->variations as $variation) {
            if (is_array($variation->attributes)) {
                foreach ($variation->attributes as $key => $value) {
                    if (!isset($attributes[$key])) {
                        $attributes[$key] = [];
                    }
                    if (!in_array($value, $attributes[$key])) {
                        $attributes[$key][] = $value;
                    }
                }
            }
        }
    }
    
    $relatedProducts = collect([
        (object)['name' => 'AirPods Pro', 'slug' => 'airpods-pro', 'price' => 249, 'discount_price' => 199, 'primary_image' => 'https://images.unsplash.com/photo-1588423771073-b8903fbb85b5?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60', 'created_at' => now()->subDays(2)],
        (object)['name' => 'Dell XPS 13', 'slug' => 'dell-xps', 'price' => 1499, 'discount_price' => 1399, 'primary_image' => 'https://images.unsplash.com/photo-1593642632823-8f785ba67e45?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60', 'created_at' => now()->subDays(50)],
        (object)['name' => 'Samsung Galaxy S23', 'slug' => 'galaxy-s23', 'price' => 999, 'discount_price' => 899, 'primary_image' => 'https://images.unsplash.com/photo-1610945415295-d9bbf067e59c?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60', 'created_at' => now()->subDays(10)],
    ]);
@endphp


@php
    $discountPercent = 0;
    if($product->sale_price > 0 && $product->sale_price < $product->regular_price) {
        $discountPercent = round((($product->regular_price - $product->sale_price) / $product->regular_price) * 100);
    }
@endphp
<div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Breadcrumb -->
    <div class="text-xs text-gray-500 mb-8 font-medium uppercase tracking-widest hidden md:block">
        <a href="{{ url('/') }}" class="hover:text-gray-900 transition">{{ __('Home') }}</a> 
        <span class="mx-2">›</span> 
        <a href="{{ route('shop') }}" class="hover:text-gray-900 transition">{{ __('Shop') }}</a> 
        <span class="mx-2">›</span> 
        <span class="text-gray-900">{{ $product->category ? $product->category->name : __('Uncategorized') }}</span>
    </div>

    <!-- Main Product Section -->
    <div class="flex flex-col lg:flex-row gap-12 lg:gap-20">
        
        @php
            $placeholder = 'data:image/svg+xml;charset=UTF-8,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22800%22%20height%3D%221066%22%20viewBox%3D%220%200%20800%201066%22%20preserveAspectRatio%3D%22none%22%3E%3Crect%20width%3D%22800%22%20height%3D%221066%22%20fill%3D%22%23f3f4f6%22%2F%3E%3Ctext%20x%3D%2250%25%22%20y%3D%2250%25%22%20dominant-baseline%3D%22middle%22%20text-anchor%3D%22middle%22%20font-family%3D%22sans-serif%22%20font-size%3D%2240px%22%20fill%3D%22%239ca3af%22%3ENo%20Image%3C%2Ftext%3E%3C%2Fsvg%3E';
            
            $allImages = [];
            if ($product->featured_image) {
                $allImages[] = Str::startsWith($product->featured_image, ['http', 'data:']) ? $product->featured_image : asset($product->featured_image);
            }
            
            if ($product->gallery_images) {
                foreach($product->gallery_images as $galleryImg) {
                    $allImages[] = Str::startsWith($galleryImg, ['http', 'data:']) ? $galleryImg : asset($galleryImg);
                }
            }
            
            if (empty($allImages)) {
                $allImages[] = $placeholder;
            }
        @endphp

        <!-- Left: Images Area (Alpine Data) -->
        <div class="w-full lg:w-[55%] flex-shrink-0" x-data="{ 
            activeImage: '{!! $allImages[0] !!}',
            images: [
                @foreach($allImages as $index => $img)
                    '{!! $img !!}'{{ $index < count($allImages) - 1 ? ',' : '' }}
                @endforeach
            ]
        }">
            <!-- Main Image -->
            <div class="bg-gray-100 rounded-lg overflow-hidden w-full aspect-[3/4] mb-4">
                <img :src="activeImage" alt="{{ $product->name }}" class="w-full h-full object-cover object-center transition-opacity duration-300">
            </div>
            
            <!-- Thumbnails -->
            <div class="grid grid-cols-4 gap-4">
                <template x-for="(img, index) in images" :key="index">
                    <button @click="activeImage = img" 
                            :class="activeImage === img ? 'border-gray-900 ring-1 ring-gray-900' : 'border-transparent hover:border-gray-300'"
                            class="bg-gray-100 rounded-md overflow-hidden aspect-[3/4] border-2 transition-all">
                        <img :src="img" class="w-full h-full object-cover object-center">
                    </button>
                </template>
            </div>
        </div>

        <!-- Right: Product Details -->
        <div class="w-full lg:w-[45%] flex flex-col pt-2 lg:pt-0">
            
            <div class="mb-6">
                <!-- Category -->
                <div class="text-[11px] font-bold tracking-widest text-gray-500 uppercase mb-2 flex justify-between items-center" x-data>
                    {{ $product->category ? $product->category->name : 'FASHION' }}
                    <button @click="$store.wishlist.toggle({{ $product->id }})" class="text-gray-400 hover:text-red-500 transition-colors w-8 h-8 rounded-full border border-gray-200 flex items-center justify-center" :class="{ 'text-red-500 border-red-200': $store.wishlist.has({{ $product->id }}) }">
                        <i class="fa-heart" :class="$store.wishlist.has({{ $product->id }}) ? 'fas' : 'far'"></i>
                    </button>
                </div>
                
                <!-- Title -->
                <h1 class="text-3xl md:text-[40px] font-bold text-gray-900 leading-tight mb-4">
                    {{ $product->name }}
                </h1>
                
                <!-- Ratings -->
                <div class="flex items-center space-x-3 mb-6">
                    <div class="flex text-yellow-400 text-sm">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <span class="text-xs text-gray-500">(1,234 {{ __('reviews') }})</span>
                </div>

                <!-- Price -->
                <div class="flex items-end space-x-3 mb-6 border-b border-gray-100 pb-8">
                    @if($discountPercent > 0)
                        <span class="text-2xl font-bold text-gray-900">${{ number_format($product->sale_price, 2) }}</span>
                        <span class="text-base text-gray-400 line-through mb-1">${{ number_format($product->regular_price, 2) }}</span>
                        <span class="bg-[#D3F592] text-gray-900 text-xs font-bold px-2 py-1 rounded-sm mb-1">
                            -{{ $discountPercent }}%
                        </span>
                    @else
                        <span class="text-2xl font-bold text-gray-900">${{ number_format($product->regular_price, 2) }}</span>
                    @endif
                </div>

                <!-- Short Description -->
                @if($product->short_description)
                <div class="text-[15px] text-gray-600 leading-relaxed mb-8">
                    {{ $product->short_description }}
                </div>
                @else
                <div class="text-[15px] text-gray-600 leading-relaxed mb-8">
                    Keep your home organized, yet elegant with storage cabinets by Onita Patio Furniture. Traditionally designed, they are perfect to be used in the any place where you need to store.
                </div>
                @endif

                <!-- Sold Progress -->
                @if($product->track_inventory && $product->stock_quantity !== null)
                @php
                    // Calculate deterministic dummy initial stock to show a sold percentage
                    $initialStock = $product->stock_quantity + max(10, ($product->id * 23) % 150);
                    $soldItems = $initialStock - $product->stock_quantity;
                    $soldPercent = $initialStock > 0 ? round(($soldItems / $initialStock) * 100) : 0;
                @endphp
                <div class="bg-gray-50 p-4 rounded-lg flex items-center mb-8 border border-gray-100">
                    <span class="text-sm font-bold text-gray-900 w-20">{{ __('Sold it:') }}</span>
                    <div class="flex-1 px-4">
                        <div class="h-1.5 w-full bg-gray-200 rounded-full overflow-hidden">
                            <div class="h-full bg-red-500 rounded-full" style="width: {{ $soldPercent }}%"></div>
                        </div>
                        <div class="text-[11px] text-gray-500 font-medium mt-2">
                            <span class="text-gray-900 font-bold">{{ $soldPercent }}% {{ __('Sold') }}</span> - {{ __('Only') }} {{ $product->stock_quantity }} {{ __('item(s) left in stock!') }}
                        </div>
                    </div>
                </div>
                @endif

                <!-- Options -->
                <div x-data="{ selections: {} }">
                    @if(!empty($attributes))
                        @foreach($attributes as $key => $values)
                            <div class="mb-6">
                                <h4 class="text-sm font-bold text-gray-900 mb-3">{{ $key }}:</h4>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($values as $value)
                                        @if(strtolower($key) === 'color' || strtolower($key) === 'colors')
                                            <!-- Color Swatch -->
                                            <button @click="selections['{{ $key }}'] = '{{ $value }}'"
                                                    :class="selections['{{ $key }}'] === '{{ $value }}' ? 'ring-2 ring-gray-900 ring-offset-2' : 'ring-1 ring-gray-200'"
                                                    class="w-8 h-8 rounded-full focus:outline-none transition-all"
                                                    style="background-color: {{ strtolower(str_replace(' ', '', $value)) }}"
                                                    title="{{ $value }}"></button>
                                        @else
                                            <!-- Normal Button -->
                                            <button @click="selections['{{ $key }}'] = '{{ $value }}'"
                                                    :class="selections['{{ $key }}'] === '{{ $value }}' ? 'border-gray-900 text-gray-900 font-bold' : 'border-gray-200 text-gray-600 hover:border-gray-400'"
                                                    class="h-10 px-4 border rounded text-sm transition-colors min-w-[3rem]">
                                                {{ $value }}
                                            </button>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    @endif

                    <!-- Actions -->
                    <div class="mb-8" x-data='{ 
                            qty: 1,
                            showWaEnquiry: false,
                            waForm: { name: "", phone: "", city: "", pincode: "", address: "" },
                            submitWaEnquiry() {
                                if(!this.waForm.name || !this.waForm.phone || !this.waForm.city || !this.waForm.pincode) {
                                    alert("Please fill all required fields.");
                                    return;
                                }
                                let text = `New Enquiry for Product: ${this.product.name} (SKU: ${this.product.sku})\nName: ${this.waForm.name}\nPhone: ${this.waForm.phone}\nCity: ${this.waForm.city}\nPincode: ${this.waForm.pincode}\nAddress: ${this.waForm.address}`;
                                let phone = "{{ $settings['whatsapp_number'] ?? '' }}";
                                if(phone) {
                                    window.open(`https://wa.me/${phone}?text=${encodeURIComponent(text)}`, "_blank");
                                    this.showWaEnquiry = false;
                                } else {
                                    alert("WhatsApp number is not configured.");
                                }
                            },
                            product: {{ json_encode([
                                'id' => $product->id,
                                'name' => $product->name,
                                'sku' => $product->sku ?? 'SKU-'.$product->id,
                                'price' => (float)($product->sale_price ?: $product->regular_price ?: 0),
                                'image' => $product->featured_image ? asset($product->featured_image) : (isset($product->gallery_images[0]) ? asset($product->gallery_images[0]) : '')
                            ]) }}
                        }'>
                        <h4 class="text-sm font-bold text-gray-900 mb-3">{{ __('Quantity:') }}</h4>
                        <div class="flex flex-col sm:flex-row gap-4">
                            <!-- Qty Input -->
                            <div class="flex items-center border border-gray-200 rounded h-[50px] w-32 shrink-0">
                                <button @click="if(qty > 1) qty--" class="w-10 h-full flex items-center justify-center text-gray-500 hover:text-gray-900 transition focus:outline-none"><i class="fas fa-minus text-xs"></i></button>
                                <input type="text" x-model="qty" class="w-full text-center border-none focus:ring-0 text-sm font-bold p-0 text-gray-900" readonly>
                                <button @click="qty++" class="w-10 h-full flex items-center justify-center text-gray-500 hover:text-gray-900 transition focus:outline-none"><i class="fas fa-plus text-xs"></i></button>
                            </div>
                            
                            <!-- Add to Cart -->
                            <button @click="$store.cart.add(product, qty)" class="w-full sm:flex-1 h-[50px] border border-primary-600 text-primary-600 font-bold text-sm uppercase hover:bg-gray-50 transition rounded-md shadow-sm">
                                {{ __('ADD TO CART') }}
                            </button>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="flex gap-4 mt-4">
                            <!-- Buy Now -->
                            <button @click="$store.cart.add(product, qty); window.location.href = '{{ route('checkout') }}'" class="flex-1 h-[50px] bg-primary-600 text-white font-bold text-sm uppercase hover:bg-primary-700 transition rounded-md shadow-sm">
                                {{ __('BUY IT NOW') }}
                            </button>
                            
                            <!-- WhatsApp Enquiry -->
                            @if(isset($settings['whatsapp_enquiry']) && $settings['whatsapp_enquiry'] == '1')
                                <button @click="showWaEnquiry = true" class="flex-1 h-[50px] bg-[#25D366] text-white font-bold text-sm uppercase hover:bg-[#20b858] transition rounded-md shadow-sm flex items-center justify-center gap-2">
                                    <i class="fab fa-whatsapp text-lg"></i> {{ __('WHATSAPP ENQUIRY') }}
                                </button>
                            @endif
                        </div>

                        <!-- WhatsApp Enquiry Modal -->
                        <div x-show="showWaEnquiry" style="display: none;" class="fixed inset-0 z-[100] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                            <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                                <div x-show="showWaEnquiry" x-transition.opacity class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" aria-hidden="true" @click="showWaEnquiry = false"></div>
                                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                                <div x-show="showWaEnquiry" x-transition class="inline-block w-full max-w-md overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl sm:my-8 sm:align-middle">
                                    <div class="px-4 pt-5 pb-4 bg-white sm:p-6 sm:pb-4">
                                        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
                                            <h3 class="text-lg font-medium leading-6 text-gray-900 flex items-center gap-2" id="modal-title">
                                                <i class="fab fa-whatsapp text-[#25D366]"></i> {{ __('WhatsApp Enquiry Details') }}
                                            </h3>
                                            <button @click="showWaEnquiry = false" class="text-gray-400 hover:text-gray-500 focus:outline-none">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                        <div class="mt-4 space-y-4 text-left">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700">{{ __('Name *') }}</label>
                                                <input type="text" x-model="waForm.name" class="w-full mt-1 border border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm px-3 py-2 bg-blue-50/50">
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700">{{ __('Phone Number *') }}</label>
                                                <input type="text" x-model="waForm.phone" class="w-full mt-1 border border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm px-3 py-2 bg-blue-50/50">
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700">{{ __('City *') }}</label>
                                                <input type="text" x-model="waForm.city" class="w-full mt-1 border border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm px-3 py-2 bg-blue-50/50">
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700">{{ __('Pincode *') }}</label>
                                                <input type="text" x-model="waForm.pincode" class="w-full mt-1 border border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm px-3 py-2 bg-blue-50/50">
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700">{{ __('Address (Optional)') }}</label>
                                                <input type="text" x-model="waForm.address" class="w-full mt-1 border border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm px-3 py-2 bg-blue-50/50">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="px-4 py-3 bg-gray-50 sm:px-6 sm:flex sm:flex-row-reverse">
                                        <button @click="submitWaEnquiry" type="button" class="inline-flex justify-center w-full px-4 py-2 text-base font-medium text-white bg-[#25D366] border border-transparent rounded-md shadow-sm hover:bg-[#20b858] focus:outline-none sm:text-sm flex items-center gap-2">
                                            <i class="fab fa-whatsapp"></i> {{ __('Submit Enquiry') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Meta Links -->
                <div class="flex flex-wrap gap-6 mb-6 pb-6 border-b border-gray-100 text-[13px] text-gray-600 font-medium">
                    @if($product->return_allowed)
                        <a href="#" class="hover:text-gray-900 transition flex items-center gap-2"><i class="fas fa-sync-alt"></i> {{ __('Delivery & Return') }}</a>
                    @endif
                    <a href="#" class="hover:text-gray-900 transition flex items-center gap-2"><i class="far fa-question-circle"></i> {{ __('Ask A Question') }}</a>
                    @if(!empty($product->catalog_pdf))
                        <a href="{{ Storage::url($product->catalog_pdf) }}" target="_blank" class="hover:text-gray-900 transition flex items-center gap-2"><i class="far fa-file-pdf"></i> {{ __('Product Catalog') }}</a>
                    @endif
                </div>

                <div class="space-y-3 text-[13px] text-gray-600 pb-6 border-b border-gray-100">
                    <p class="flex items-center gap-2"><i class="far fa-clock text-gray-400 w-4"></i> <strong class="text-gray-900">{{ __('Estimated Delivery:') }}</strong> 14 January - 18 January</p>
                    <p class="flex items-center gap-2"><i class="far fa-eye text-gray-400 w-4"></i> <strong class="text-gray-900">38</strong> {{ __('people viewing this product right now!') }}</p>
                    @if($product->category)
                        <p class="flex items-center gap-2"><i class="far fa-folder text-gray-400 w-4"></i> <strong class="text-gray-900">{{ __('Category:') }}</strong> {{ $product->category->name }}</p>
                    @endif
                    @if($product->tags)
                        <p class="flex items-center gap-2"><i class="fas fa-tags text-gray-400 w-4"></i> <strong class="text-gray-900">{{ __('Tags:') }}</strong> {{ $product->tags }}</p>
                    @endif
                </div>

                <!-- Trust Signals -->
                <div class="pt-6">
                    <div class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-4">{{ __('Guaranteed Safe Checkout') }}</div>
                    <!-- Dynamic Payment Icons -->
                    <div class="flex flex-wrap gap-2 mb-8">
                        @php
                            $paymentIcons = json_decode($settings['payment_icons'] ?? '[]', true);
                        @endphp
                        @foreach($paymentIcons as $icon)
                            @if($icon['show'] ?? true)
                                @if(!empty($icon['imagePreview']))
                                    <div class="border border-gray-200 rounded p-1 h-8 flex items-center justify-center bg-white">
                                        <img src="{{ $icon['imagePreview'] }}" alt="{{ $icon['name'] ?? 'Payment Icon' }}" class="max-h-full max-w-[40px] object-contain">
                                    </div>
                                @endif
                            @endif
                        @endforeach
                    </div>

                    <h4 class="text-lg font-bold text-gray-900 mb-4">{{ __('Get It Today') }}</h4>
                    <div class="space-y-4">
                        @php
                            $serviceHighlights = json_decode($settings['service_highlights'] ?? '[]', true);
                        @endphp
                        @forelse($serviceHighlights as $highlight)
                        <div class="flex items-start gap-4">
                            <div class="text-2xl text-gray-400 pt-1 flex items-center justify-center [&>svg]:w-6 [&>svg]:h-6 [&>i]:text-2xl">
                                {!! $highlight['icon'] ?? '<i class="fas fa-check-circle"></i>' !!}
                            </div>
                            <div>
                                <h5 class="text-sm font-bold text-gray-900">{{ $highlight['title'] ?? '' }}</h5>
                                @if(!empty($highlight['subtitle']))
                                <p class="text-xs text-gray-500 mt-1">{{ $highlight['subtitle'] }}</p>
                                @endif
                            </div>
                        </div>
                        @empty
                        <div class="flex items-start gap-4">
                            <i class="fas fa-truck text-2xl text-gray-400 pt-1"></i>
                            <div>
                                <h5 class="text-sm font-bold text-gray-900">{{ __('Free Shipping') }}</h5>
                                <p class="text-xs text-gray-500 mt-1">{{ __('Free shipping on orders over $75.') }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <i class="fas fa-headset text-2xl text-gray-400 pt-1"></i>
                            <div>
                                <h5 class="text-sm font-bold text-gray-900">{{ __('Support Everyday') }}</h5>
                                <p class="text-xs text-gray-500 mt-1">{{ __('Support from 8:30 AM to 10:00 PM everyday') }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <i class="fas fa-box-open text-2xl text-gray-400 pt-1"></i>
                            <div>
                                <h5 class="text-sm font-bold text-gray-900">{{ __('100 Day Returns') }}</h5>
                                <p class="text-xs text-gray-500 mt-1">{{ __('Not impressed? Get a refund. You have 100 days to break our hearts.') }}</p>
                            </div>
                        </div>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Bottom Tabs Section -->
    <div class="mt-20 border-t border-gray-200 pt-12" x-data="{ tab: 'description' }">
        <div class="flex justify-center border-b border-gray-200">
            <button @click="tab = 'description'" :class="tab === 'description' ? 'border-gray-900 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-900'" class="px-8 py-4 text-xl font-bold border-b-2 transition-colors">{{ __('Description') }}</button>
            <button @click="tab = 'specifications'" :class="tab === 'specifications' ? 'border-gray-900 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-900'" class="px-8 py-4 text-xl font-bold border-b-2 transition-colors">{{ __('Specifications') }}</button>
        </div>
        
        <div class="py-12 max-w-4xl mx-auto">
            
            <!-- Description Tab -->
            <div x-show="tab === 'description'" style="display: none;">
                @if($product->description)
                    <div class="prose max-w-none text-sm text-gray-600">
                        {!! $product->description !!}
                    </div>
                @else
                    <h3 class="text-base font-bold text-gray-900 mb-4">{{ __('Description') }}</h3>
                    <p class="text-[14px] text-gray-600 leading-relaxed mb-4">
                        Keep your home organized, yet elegant with storage cabinets by Onita Patio Furniture. These cabinets not only make a great storage units, but also bring a great decorative accent to your decor. Traditionally designed, they are perfect to be used in the hallway, living room, bedroom, office or any place where you need to store or display things.
                    </p>
                    <p class="text-[14px] text-gray-600 leading-relaxed">
                        Made of high quality materials, they are sturdy and durable for years. Bring one-of-a-kind look to your interior with furniture from Onita Furniture!
                    </p>
                @endif
            </div>

            <!-- Specifications Tab -->
            <div x-show="tab === 'specifications'" style="display: none;">
                <h3 class="text-base font-bold text-gray-900 mb-4">{{ __('About This Product') }}</h3>
                @if($product->specifications && is_array($product->specifications) && count($product->specifications) > 0)
                    <ul class="list-disc pl-5 space-y-2 text-[14px] text-gray-600 leading-relaxed">
                        @foreach($product->specifications as $spec)
                            @if(is_array($spec) && isset($spec['key']) && isset($spec['value']))
                                <li><strong>{{ $spec['key'] }}:</strong> {{ $spec['value'] }}</li>
                            @elseif(is_string($spec))
                                <li>{{ $spec }}</li>
                            @endif
                        @endforeach
                    </ul>
                @else
                    <ul class="list-disc pl-5 space-y-2 text-[14px] text-gray-600 leading-relaxed">
                        <li>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</li>
                        <li>Nulla luctus libero quis mauris vestibulum dapibus.</li>
                        <li>Maecenas ullamcorper erat mi, vel consequat enim suscipit at.</li>
                        <li>Quisque consectetur nibh ac urna molestie scelerisque.</li>
                        <li>Mauris in nisl scelerisque massa consectetur pretium sed et mauris.</li>
                    </ul>
                @endif
            </div>

        </div>
    </div>
</div>
@endsection
