<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f7f6f2">
    <title>@yield('title', $settings['meta_title'] ?? config('company.name'))</title>
    <meta name="description" content="@yield('description', $settings['meta_description'] ?? 'LONTARA TECHONOLY SOLUTION — Software House dan Konsultan IT. Kenali produk NusaMedika, INFORA, dan KasMedis.')">
    <link rel="icon" href="{{ $settings['favicon'] ?? asset('lontara-mark.svg') }}">
    @fonts('instrument-sans')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @unless(request()->routeIs('home'))
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @endunless
</head>
@php
    $themeStyle = '';
    foreach (['primary_color' => '--accent', 'secondary_color' => '--theme-secondary', 'navbar_color' => '--navbar-background', 'navbar_text_color' => '--navbar-text', 'card_color' => '--theme-card', 'card_text_color' => '--theme-card-text', 'footer_color' => '--footer-background', 'footer_text_color' => '--footer-text'] as $key => $variable) {
        if (preg_match('/^#[a-fA-F0-9]{6}$/', $settings[$key] ?? '')) $themeStyle .= $variable.':'.$settings[$key].';';
    }
@endphp
<body class="company-site {{ request()->routeIs('home') ? 'company-home' : 'company-inner' }}" style="{{ $themeStyle }}">
    <a class="skip-link" href="#main-content">Langsung ke konten</a>
    @include('components.navbar')
    <main id="main-content">@yield('content')</main>
    @include('components.footer')
</body>
</html>
