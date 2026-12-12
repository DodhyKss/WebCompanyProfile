@php
    $companyName = $settings['company_name'] ?? config('company.name', 'LONTARA TECHONOLY SOLUTION');
    $homeUrl = route('home');
    $sectionUrl = static fn ($url) => str_starts_with($url, '#') && !request()->routeIs('home') ? $homeUrl.$url : $url;
    $navCtaText = !empty($settings['nav_cta_text']) ? $settings['nav_cta_text'] : 'Mulai diskusi';
    $navCtaUrl = $sectionUrl(!empty($settings['nav_cta_url']) ? $settings['nav_cta_url'] : '#contact');
@endphp

<header class="site-header" id="navbar">
    <div class="site-container site-header-inner">
        <a class="brand" href="{{ $homeUrl }}" aria-label="{{ $companyName }} — Beranda">
            @if(!empty($settings['site_logo']))
                <img class="brand-custom-logo" src="{{ $settings['site_logo'] }}" alt="" width="44" height="44">
            @else
                <svg class="brand-symbol" viewBox="0 0 44 44" fill="none" aria-hidden="true">
                    <path d="M8 6h11v23h17v10H8V6Z" fill="currentColor" />
                    <path d="M24 6h12v12H24V6Z" fill="currentColor" />
                </svg>
            @endif
            <span class="brand-wordmark">
                @if($companyName === 'LONTARA TECHONOLY SOLUTION')
                    <strong>LONTARA<span class="brand-period">.</span></strong>
                    <span>TECHONOLY SOLUTION</span>
                @else
                    <strong class="brand-custom-name">{{ $companyName }}</strong>
                @endif
            </span>
        </a>

        <nav class="desktop-nav" aria-label="Navigasi utama">
            @foreach($navbarItems ?? [] as $item)
                @php $children = $item->children->where('is_active', true); @endphp
                @if($children->isNotEmpty())
                    <details class="nav-dropdown">
                        <summary>{{ $item->label }} <span aria-hidden="true">⌄</span></summary>
                        <div class="nav-dropdown-panel">
                            <a href="{{ $sectionUrl($item->url) }}">{{ $item->label }}</a>
                            @foreach($children as $child)
                                <a href="{{ $sectionUrl($child->url) }}">{{ $child->label }}</a>
                            @endforeach
                        </div>
                    </details>
                @else
                    <a href="{{ $sectionUrl($item->url) }}" data-nav-link>{{ $item->label }}</a>
                @endif
            @endforeach
        </nav>

        <a class="button button-dark header-cta" href="{{ $navCtaUrl }}">
            {{ $navCtaText }}
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
        </a>
        <button class="menu-toggle" type="button" data-menu-toggle aria-controls="mobile-menu" aria-expanded="false" aria-label="Buka menu navigasi">
            <span></span><span></span>
        </button>
    </div>

    <nav class="mobile-nav" id="mobile-menu" aria-label="Navigasi seluler" hidden>
        <div class="site-container mobile-nav-inner">
            @foreach($navbarItems ?? [] as $item)
                <a href="{{ $sectionUrl($item->url) }}">{{ $item->label }}<span aria-hidden="true">↗</span></a>
                @foreach($item->children->where('is_active', true) as $child)
                    <a class="mobile-nav-child" href="{{ $sectionUrl($child->url) }}">{{ $child->label }}</a>
                @endforeach
            @endforeach
            <a class="button button-dark" href="{{ $navCtaUrl }}">{{ $navCtaText }} <span aria-hidden="true">↗</span></a>
        </div>
    </nav>
</header>
