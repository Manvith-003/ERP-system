<!-- Two-Column Promotional Banners (Light) -->
    <section class="w-full px-2 sm:px-4 md:px-8 py-4 md:py-8">
        <div class="max-w-7xl mx-auto w-full">
        <div class="grid grid-cols-2 gap-2 sm:gap-4 md:gap-6">
            <!-- Left Banner (Cyan) -->
            @php $b1 = $twoColumnBanners[0] ?? ['show' => true]; @endphp
            @if(filter_var($b1['show'] ?? true, FILTER_VALIDATE_BOOLEAN))
            <a href="{{ url($b1['link'] ?? '#') }}" class="block {{ !empty($b1['previewUrl']) ? 'bg-cover bg-center' : 'bg-[#0b1727]' }} rounded-xl md:rounded-2xl p-3 sm:p-5 md:p-10 relative overflow-hidden flex flex-col justify-center h-36 sm:h-52 md:h-80 group cursor-pointer border border-[#1a2b42]" {!! !empty($b1['previewUrl']) ? 'style="background-image: url(\''. asset($b1['previewUrl']) .'\')"' : '' !!}>
                <div class="absolute start-0 top-0 w-2/3 h-full bg-gradient-to-l from-cyan-900/30 to-transparent z-0 blur-3xl"></div>
                <!-- Placeholder for Image -->
                @if(empty($b1['previewUrl']))
                <div class="absolute -start-5 bottom-0 opacity-[0.08] text-[220px] leading-none z-0 transform group-hover:scale-110 group-hover:-rotate-3 transition duration-700">📱</div>
                @endif
                
                <div class="relative z-10 max-w-[80%] sm:max-w-[70%] md:max-w-[65%]">
                    @if(!empty($b1["title"]))
                    <h3 class="text-[10px] sm:text-base md:text-3xl font-black text-white leading-tight mb-1 sm:mb-2 md:mb-3 uppercase tracking-wide">
                        {!! $b1["title"] !!}
                    </h3>
                    @endif
                    @if(!empty($b1["description"]))
                    <p class="hidden sm:block text-xs md:text-sm text-gray-400 mb-2 sm:mb-4 md:mb-6 leading-relaxed">{{ $b1["description"] }}</p>
                    @endif
                    @if(!empty($b1["buttonLabel"]))
                    <div class="bg-cyan-500 hover:bg-cyan-400 text-slate-900 text-[8px] sm:text-xs font-black py-1.5 px-2.5 sm:py-2 sm:px-4 md:py-3 md:px-6 rounded-md transition inline-flex items-center gap-1 md:gap-2 uppercase tracking-wide w-max">
                        {{ $b1["buttonLabel"] }}
                        <svg class="hidden sm:block w-3 h-3 md:w-4 md:h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </div>
                    @endif
                </div>
            </a>
            @endif

            <!-- Right Banner (Gold) -->
            @php $b2 = $twoColumnBanners[1] ?? ['show' => true]; @endphp
            @if(filter_var($b2['show'] ?? true, FILTER_VALIDATE_BOOLEAN))
            <a href="{{ url($b2['link'] ?? '#') }}" class="block {{ !empty($b2['previewUrl']) ? 'bg-cover bg-center' : 'bg-[#121212]' }} rounded-xl md:rounded-2xl p-3 sm:p-5 md:p-10 relative overflow-hidden flex flex-col justify-center h-36 sm:h-52 md:h-80 group cursor-pointer border border-[#2a2a2a]" {!! !empty($b2['previewUrl']) ? 'style="background-image: url(\''. asset($b2['previewUrl']) .'\')"' : '' !!}>
                <div class="absolute start-0 top-0 w-2/3 h-full bg-gradient-to-l from-yellow-600/20 to-transparent z-0 blur-3xl"></div>
                <!-- Placeholder for Image -->
                @if(empty($b2['previewUrl']))
                <div class="absolute -start-5 bottom-0 opacity-[0.08] text-[220px] leading-none z-0 transform group-hover:scale-110 group-hover:-rotate-3 transition duration-700">👟</div>
                @endif
                
                <div class="relative z-10 max-w-[80%] sm:max-w-[70%] md:max-w-[65%]">
                    @if(!empty($b2["title"]))
                    <h3 class="text-[10px] sm:text-base md:text-3xl font-black text-white leading-tight mb-1 sm:mb-2 md:mb-3 uppercase tracking-wide">
                        {!! $b2["title"] !!}
                    </h3>
                    @endif
                    @if(!empty($b2["description"]))
                    <p class="hidden sm:block text-xs md:text-sm text-gray-400 mb-2 sm:mb-4 md:mb-6 leading-relaxed">{{ $b2["description"] }}</p>
                    @endif
                    @if(!empty($b2["buttonLabel"]))
                    <div class="bg-yellow-500 hover:bg-yellow-400 text-black text-[8px] sm:text-xs font-black py-1.5 px-2.5 sm:py-2 sm:px-4 md:py-3 md:px-6 rounded-md transition inline-flex items-center gap-1 md:gap-2 uppercase tracking-wide w-max">
                        {{ $b2["buttonLabel"] }}
                        <svg class="hidden sm:block w-3 h-3 md:w-4 md:h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </div>
                    @endif
                </div>
            </a>
            @endif
        </div>
        </div>
    </section>
