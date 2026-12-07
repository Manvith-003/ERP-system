<!-- Feature Highlights -->
    <section class="w-full px-4 md:px-8 py-8 md:py-12 lg:py-16">
        <div class="max-w-7xl mx-auto w-full">
        <div class="text-center mb-10">
            <h4 class="text-primary-600 font-bold text-xs tracking-wider uppercase mb-1">{{ __($mainHeading ?? 'Why Shop With Us') }}</h4>
            <h2 class="text-3xl font-black text-gray-900 tracking-tight">{{ __('Shopping Made Simple') }}</h2>
        </div>

        @php
            $benefits = class_exists(\App\Models\Setting::class) ? \App\Models\Setting::where('key', 'store_benefits')->value('value') : null;
            if ($benefits) {
                $benefits = json_decode($benefits, true);
            } else {
                $benefits = [
                    ['title' => 'Exclusive Daily Deals', 'subtitle' => 'Save up to 50% on top brands with our limited-time daily offers.', 'color' => 'orange', 'icon' => '<svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/></svg>'],
                    ['title' => 'Order via WhatsApp', 'subtitle' => 'Skip the cart. Send us a message and we\'ll place the order for you.', 'color' => 'green', 'icon' => '<svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>'],
                    ['title' => 'Secure Tracking', 'subtitle' => 'Real-time updates on your package from our warehouse to your door.', 'color' => 'primary', 'icon' => '<svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>']
                ];
            }
            $layout = class_exists(\App\Models\Setting::class) ? (\App\Models\Setting::where('key', 'store_benefits_layout')->value('value') ?? 'left') : 'left';
            $layoutClass = 'flex-row text-left items-start';
            if ($layout === 'right') $layoutClass = 'flex-row-reverse text-right items-start';
            if ($layout === 'top') $layoutClass = 'flex-col items-center text-center justify-center';
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($benefits as $benefit)
            @php
                $color = $benefit['color'] ?? 'primary';
                $colorClass = "bg-{$color}-50 text-{$color}-500";
            @endphp
            <div class="bg-white rounded-2xl border border-gray-100 p-6 flex gap-5 shadow-sm hover:shadow-md transition {{ $layoutClass }}">
                <div class="w-14 h-14 rounded-xl {{ $colorClass }} flex items-center justify-center shrink-0">
                    {!! $benefit['icon'] !!}
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 text-lg mb-1">{{ __($benefit['title']) }}</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">{{ __($benefit['subtitle']) }}</p>
                </div>
            </div>
            @endforeach
        </div>
        </div>
    </section>
