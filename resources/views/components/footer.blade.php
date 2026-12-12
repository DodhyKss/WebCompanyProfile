@php
    $footerCompany = $settings['company_name'] ?? config('company.name', 'LONTARA TECHONOLY SOLUTION');
    $footerHome = route('home');
    $footerLogo = !empty($settings['logo']) ? $settings['logo'] : ($settings['site_logo'] ?? null);
    $footerSectionUrl = static fn ($url) => str_starts_with($url, '#') ? $footerHome.$url : $url;
    $displayFooterSections = ($footerSections ?? collect())->reject(static fn ($section) => $section->title === 'Produk');
@endphp

<footer class="site-footer">
    <div class="site-container">
        <div class="footer-topline">
            <span>{{ $profileText('footer_topline') }}</span>
            <a href="{{ $footerHome }}#contact">{{ $profileText('footer_topline_button') }} <span aria-hidden="true">↗</span></a>
        </div>

        <div class="footer-grid">
            <div class="footer-company">
                <a class="brand footer-brand" href="{{ $footerHome }}" aria-label="{{ $footerCompany }} — Beranda">
                    @if(!empty($footerLogo))
                        <img class="brand-custom-logo" src="{{ $footerLogo }}" alt="" width="44" height="44" loading="lazy">
                    @else
                        <svg class="brand-symbol" viewBox="0 0 44 44" fill="none" aria-hidden="true">
                            <path d="M8 6h11v23h17v10H8V6Z" fill="currentColor" />
                            <path d="M24 6h12v12H24V6Z" fill="currentColor" />
                        </svg>
                    @endif
                    <span class="brand-wordmark">
                        @if($footerCompany === 'LONTARA TECHONOLY SOLUTION')
                            <strong>LONTARA<span class="brand-period">.</span></strong>
                            <span>TECHONOLY SOLUTION</span>
                        @else
                            <strong class="brand-custom-name">{{ $footerCompany }}</strong>
                        @endif
                    </span>
                </a>
                <p>{{ $settings['footer_description'] ?? 'Partner pengembangan software dan konsultasi IT untuk mewujudkan solusi digital yang sesuai dengan kebutuhan Anda.' }}</p>
            </div>

            @foreach($displayFooterSections as $section)
                <div class="footer-links">
                    <h2>{{ $section->title }}</h2>
                    @if($section->type === 'links')
                        @foreach($section->content ?? [] as $link)
                            @if(is_array($link) && isset($link['label'], $link['url']))
                                <a href="{{ $footerSectionUrl($link['url']) }}">{{ $link['label'] }}</a>
                            @endif
                        @endforeach
                    @elseif($section->type === 'text')
                        <p class="profile-description">{{ $section->content['text'] ?? '' }}</p>
                    @elseif($section->type === 'contact')
                        @if(!empty($contactInfo['email']))<a href="mailto:{{ $contactInfo['email'] }}">{{ $contactInfo['email'] }}</a>@endif
                        @if(!empty($contactInfo['phone']))<a href="tel:{{ preg_replace('/[^+0-9]/', '', $contactInfo['phone']) }}">{{ $contactInfo['phone'] }}</a>@endif
                        @if(!empty($contactInfo['address']))<p>{{ $contactInfo['address'] }}</p>@endif
                    @endif
                </div>
            @endforeach

            <nav class="footer-links" aria-label="Produk Lontara">
                <h2>{{ $profileText('footer_products_title') }}</h2>
                @foreach($portfolioItems ?? collect() as $product)
                    <a href="{{ $footerHome }}#product-{{ \Illuminate\Support\Str::slug($product->title) }}">{{ $product->title }} <span aria-hidden="true">↗</span></a>
                @endforeach
            </nav>

            <div class="footer-note">
                <h2>{{ $profileText('footer_note_title') }}</h2>
                <p>{{ $profileText('footer_note_description') }}</p>
                <a class="footer-contact-link" href="{{ $footerHome }}#contact">{{ $profileText('footer_note_button') }} <span aria-hidden="true">↗</span></a>
                @foreach($socialLinks ?? [] as $social)
                    <a class="footer-contact-link" href="{{ $social->url }}" target="_blank" rel="noopener">{{ $social->platform }} ↗</a>
                @endforeach
            </div>
        </div>

        <div class="footer-bottom">
            <p>© {{ date('Y') }} {{ $footerCompany }}.</p>
            <span>{{ $profileText('footer_descriptor') }}</span>
            <a href="{{ route('login') }}">Admin <span aria-hidden="true">↗</span></a>
        </div>
    </div>
</footer>
