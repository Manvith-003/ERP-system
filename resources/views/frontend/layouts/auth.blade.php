<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $settings['website_name'] ?? 'Theme One' }} - @yield('title', 'Page')</title>
    @if(!empty($settings['favicon']))
        <link rel="icon" type="image/x-icon" href="{{ Storage::url($settings['favicon']) }}">
    @endif

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    @php
        $bodyFont = $settings['body_font'] ?? 'Inter';
        $headingFont = $settings['heading_font'] ?? 'Inter';
        $fonts = array_unique([$bodyFont, $headingFont]);
        $fontUrl = 'https://fonts.googleapis.com/css2?family=' . implode('&family=', array_map(function($font) { return str_replace(' ', '+', $font) . ':wght@400;500;600;700;800;900'; }, $fonts)) . '&display=swap';
    @endphp
    <link href="{{ $fontUrl }}" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: 'color-mix(in srgb, {{ $settings["primary_color"] ?? "#2563eb" }} 10%, white)',
                            100: 'color-mix(in srgb, {{ $settings["primary_color"] ?? "#2563eb" }} 20%, white)',
                            500: 'color-mix(in srgb, {{ $settings["primary_color"] ?? "#2563eb" }} 80%, white)',
                            600: '{{ $settings["primary_color"] ?? "#2563eb" }}',
                            700: 'color-mix(in srgb, {{ $settings["primary_color"] ?? "#2563eb" }} 80%, black)',
                        }
                    },
                    fontFamily: {
                        sans: ['"{{ $bodyFont }}"', 'sans-serif'],
                        serif: ['"{{ $headingFont }}"', 'serif'],
                    }
                }
            }
        }
    </script>
    <style>
        :root {
            --base-font-size: {{ $settings['base_font_size'] ?? 16 }}px;
        }
        html { font-size: var(--base-font-size) !important; }
        body { background-color: {{ $settings['bg_color'] ?? '#ffffff' }}; }
    </style>
</head>
<body class="bg-white text-gray-800 antialiased font-sans">
    @yield('content')
</body>
</html>
