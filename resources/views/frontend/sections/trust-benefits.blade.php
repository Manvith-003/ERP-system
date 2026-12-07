<!-- Shop With Confidence Section -->
    <section class="w-full px-4 md:px-8 py-8 md:py-12 lg:py-16">
        <div class="max-w-7xl mx-auto w-full">
        <div class="text-center mb-10">
            <h4 class="text-primary-600 font-black text-[10px] tracking-widest uppercase mb-2">{{ __($smallHeading ?? 'Shop With Confidence') }}</h4>
            <h2 class="text-3xl font-black text-[#0b1324] tracking-tight">{{ __($mainHeading ?? 'Trust Benefits') }}</h2>
        </div>

        @php
            $highlights = class_exists(\App\Models\Setting::class) ? \App\Models\Setting::where('key', 'service_highlights')->value('value') : null;
            if ($highlights) {
                $highlights = json_decode($highlights, true);
            } else {
                $highlights = [
                    ['title' => 'Flexible Shipping', 'subtitle' => 'Clear delivery charges based on your order', 'icon' => '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>'],
                    ['title' => 'Secure Checkout', 'subtitle' => 'Protected checkout and verified payments', 'icon' => '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>'],
                    ['title' => 'WhatsApp Ordering', 'subtitle' => 'Order or ask before you buy', 'icon' => '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"/></svg>'],
                    ['title' => 'Easy Returns', 'subtitle' => 'Clear return and refund workflow', 'icon' => '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>'],
                ];
            }
            $layout = class_exists(\App\Models\Setting::class) ? (\App\Models\Setting::where('key', 'service_highlights_layout')->value('value') ?? 'left') : 'left';
            
            // Set desktop specific layout classes, leave mobile as default (row)
            $layoutClass = 'md:flex-row md:text-left';
            if ($layout === 'right') $layoutClass = 'md:flex-row-reverse md:text-right';
            if ($layout === 'top') $layoutClass = 'md:flex-col md:items-center md:text-center md:justify-center';
        @endphp

        <div class="bg-white border border-gray-100 rounded-xl shadow-sm flex flex-col md:flex-row divide-y md:divide-y-0 md:divide-x divide-gray-100">
            @foreach($highlights as $highlight)
            <div class="flex-1 p-4 md:p-6 flex items-center gap-4 group flex-row text-left {{ $layoutClass }}">
                <div class="w-11 h-11 md:w-12 md:h-12 bg-primary-50 text-primary-500 rounded-xl flex items-center justify-center shrink-0 group-hover:bg-primary-600 group-hover:text-white transition duration-300">
                    {!! $highlight['icon'] !!}
                </div>
                <div>
                    <h4 class="font-bold text-sm text-[#0b1324] mb-0.5">{{ __($highlight['title']) }}</h4>
                    <p class="text-[10px] text-gray-400">{{ __($highlight['subtitle']) }}</p>
                </div>
            </div>
            @endforeach
        </div>
        </div>
    </section>
