<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <title>{{ $settings['meta_title'] ?? $settings['company_name'] ?? 'Company Profile' }}</title>
    <meta name="description" content="{{ $settings['meta_description'] ?? '' }}">
    
    @if(isset($settings['favicon']))
        <link rel="icon" href="{{ $settings['favicon'] }}">
    @endif

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    @php
        $fontFamily = $settings['font_family'] ?? 'Instrument Sans';
        $fontUrl = str_replace(' ', '+', $fontFamily);
    @endphp
    <link href="https://fonts.bunny.net/css?family={{ $fontUrl }}:400,500,600,700&display=swap" rel="stylesheet" />
    
    <!-- AOS Animation CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        :root {
            --theme-primary: {{ $settings['primary_color'] ?? '#2563eb' }};
            --theme-secondary: {{ $settings['secondary_color'] ?? '#1e40af' }};
            --color-navbar: {{ $settings['navbar_color'] ?? 'rgba(255, 255, 255, 0.7)' }};
            --color-navbar-text: {{ $settings['navbar_text_color'] ?? '#111827' }};
            --theme-card: {{ $settings['card_color'] ?? '#ffffff' }};
            --theme-card-text: {{ $settings['card_text_color'] ?? '#111827' }};
            --color-footer: {{ $settings['footer_color'] ?? '#111827' }};
            --color-footer-text: {{ $settings['footer_text_color'] ?? '#ffffff' }};
            --font-family-sans: '{{ $fontFamily }}', sans-serif;
        }
        
        body {
            font-family: var(--font-family-sans);
        }
        
        .bg-primary { background-color: var(--color-primary); }
        .text-primary { color: var(--color-primary); }
        .border-primary { border-color: var(--color-primary); }
        .hover\:bg-primary-dark:hover { background-color: var(--color-secondary); }
        
        /* Modern Glassmorphism Utils */
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .dark .glass {
            background: rgba(17, 24, 39, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body class="font-sans antialiased text-gray-900 bg-gray-50 dark:bg-gray-900 dark:text-gray-100 transition-colors duration-300">
    
    @include('components.navbar')

    <main class="min-h-screen">
        @yield('content')
    </main>

    @include('components.footer')

    @if(session('success'))
        <div id="toast" class="fixed bottom-5 right-5 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg transform transition-all duration-300 translate-y-0 opacity-100 z-50">
            {{ session('success') }}
        </div>
        <script>
            setTimeout(() => {
                const toast = document.getElementById('toast');
                if(toast) {
                    toast.classList.add('translate-y-full', 'opacity-0');
                    setTimeout(() => toast.remove(), 300);
                }
            }, 3000);
        </script>
    @endif

    @php
        $whatsappNumber = $settings['whatsapp_number'] ?? null;
        if($whatsappNumber) {
            // Remove any non-numeric characters just in case
            $whatsappClean = preg_replace('/[^0-9]/', '', $whatsappNumber);
        }
    @endphp

    @if(!empty($whatsappClean))
        <a href="https://wa.me/{{ $whatsappClean }}" target="_blank" rel="noopener noreferrer" class="fixed bottom-6 right-6 bg-[#25D366] text-white w-14 h-14 rounded-full flex items-center justify-center shadow-2xl hover:scale-110 hover:shadow-[#25D366]/50 transition-all duration-300 z-50 group">
            <i class="fab fa-whatsapp text-3xl"></i>
            <span class="absolute right-16 bg-white text-gray-800 text-sm font-bold px-3 py-1.5 rounded-lg shadow-lg opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none whitespace-nowrap">
                Chat with us!
            </span>
        </a>
    @endif

    <!-- AOS Animation JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-in-out-cubic',
            once: true,
            offset: 50
        });
    </script>
</body>
</html>
