<!-- Brands We Carry Section -->
    <section class="border-y border-gray-100 py-12 bg-white">
        <div class="w-full px-4 md:px-8 overflow-hidden relative">
            <div class="max-w-7xl mx-auto w-full">
            <h4 class="text-center text-gray-400 font-bold text-[10px] tracking-widest uppercase mb-10">{{ $mainHeading ?? 'BRANDS' }}</h4>
            
            <div class="w-full whitespace-nowrap group relative">
                <!-- Fade out edges for smooth enter/exit -->
                <div class="absolute inset-y-0 start-0 w-16 bg-gradient-to-r from-white to-transparent z-10 pointer-events-none"></div>
                <div class="absolute inset-y-0 end-0 w-16 bg-gradient-to-l from-white to-transparent z-10 pointer-events-none"></div>
                
                <div class="inline-block group-hover:[animation-play-state:paused]" style="animation: marquee 30s linear infinite;">
                    @php
                        $brands = class_exists(\App\Models\Brand::class) ? \App\Models\Brand::where('status', true)->get() : collect();
                    @endphp
                    
                    @for($i = 0; $i < 2; $i++)
                        <div class="inline-flex items-center w-max">
                            @foreach($brands as $brand)
                            <div class="inline-block px-10 md:px-14 opacity-60 hover:opacity-100 hover:scale-110 transition-all duration-300 cursor-pointer grayscale hover:grayscale-0">
                                @if($brand->logo)
                                    <img src="{{ Storage::url($brand->logo) }}" alt="{{ $brand->name }}" class="h-10 md:h-12 w-auto object-contain">
                                @else
                                    <span class="text-[26px] md:text-[30px] font-black tracking-tighter text-gray-400 hover:text-gray-800 transition-colors">{{ $brand->name }}</span>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    @endfor
                </div>
            </div>
            </div>
        </div>
    </section>
