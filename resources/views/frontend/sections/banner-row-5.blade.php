<!-- Single Promotional Banner (Row 5) -->
    <section class="w-full px-4 md:px-8 py-4 md:py-6 lg:py-8">
        <div class="max-w-7xl mx-auto w-full">
            @php $b = $twoColumnBanners[7] ?? ['show' => true]; @endphp
            @if(filter_var($b['show'] ?? true, FILTER_VALIDATE_BOOLEAN))
            <a href="{{ url($b['link'] ?? '#') }}" class="block {{ !empty($b['previewUrl']) ? 'bg-cover bg-center' : 'bg-[#121212]' }} rounded-xl sm:rounded-2xl p-5 sm:p-8 md:p-12 relative overflow-hidden flex flex-col justify-center h-48 sm:h-64 md:h-80 lg:h-96 group cursor-pointer border border-[#2a2a2a] w-full" {!! !empty($b['previewUrl']) ? 'style="background-image: url(\''. asset($b['previewUrl']) .'\')"' : '' !!}>
                <div class="absolute start-0 top-0 w-1/2 h-full bg-gradient-to-l from-yellow-600/30 to-transparent z-0 blur-3xl"></div>
                <!-- Placeholder for Image -->
                @if(empty($b['previewUrl']))
                <div class="absolute right-10 bottom-0 opacity-[0.08] text-[280px] leading-none z-0 transform group-hover:scale-110 group-hover:-rotate-3 transition duration-700">🎁</div>
                @endif
                
                <div class="relative z-10 max-w-[80%] sm:max-w-[60%] md:max-w-[45%] lg:max-w-[40%]">
                    @if(!empty($b["title"]))
                    <h3 class="text-xl sm:text-3xl md:text-4xl lg:text-5xl font-black text-white leading-tight mb-2 sm:mb-3 md:mb-4 uppercase tracking-wide">
                        {!! $b["title"] !!}
                    </h3>
                    @endif
                    @if(!empty($b["description"]))
                    <p class="text-xs sm:text-sm md:text-base lg:text-lg text-gray-400 mb-4 sm:mb-6 md:mb-8 leading-relaxed">{{ $b["description"] }}</p>
                    @endif
                    @if(!empty($b["buttonLabel"]))
                    <div class="bg-yellow-500 hover:bg-yellow-400 text-black text-xs sm:text-sm font-black py-2.5 px-5 sm:py-3 sm:px-6 md:py-4 md:px-8 rounded-md transition inline-flex items-center gap-2 uppercase tracking-wide w-max">
                        {{ $b["buttonLabel"] }}
                        <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </div>
                    @endif
                </div>
            </a>
            @endif
        </div>
    </section>
