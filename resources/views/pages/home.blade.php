@extends('layouts.app')

@section('content')
@php
    $hero = $heroSlides->first();
    $headline = explode('. ', $hero->title ?? 'Ide besar. Solusi digital yang bekerja.', 2);
    $productIcons = ['NUSAMEDIKA' => 'hospital', 'INFORA' => 'grid', 'KASMEDIS' => 'spark'];
    $officerRole = static function ($member) {
        foreach (['CEO' => 'executive', 'CTO' => 'technology', 'COO' => 'operating', 'CFO' => 'financial'] as $code => $word) {
            if (preg_match('/\\b'.$code.'\\b/i', $member->position) || str_contains(strtolower($member->position), $word) || strtoupper($member->name) === $code) {
                return $code;
            }
        }
        return null;
    };
    $chief = $teamMembers->first(fn ($member) => $officerRole($member) === 'CEO');
    $officers = $teamMembers->reject(fn ($member) => $chief && $member->id === $chief->id);
@endphp

<section id="home" class="hero-section">
    <div class="site-container hero-grid">
        <div class="hero-copy">
            <p class="eyebrow"><span class="small-line"></span> {{ $profileText('hero_badge') }}</p>
            <h1><span>{{ $headline[0] }}{{ count($headline) > 1 ? '.' : '' }}</span>@if(isset($headline[1]))<span class="hero-accent">{{ $headline[1] }}</span>@endif</h1>
            <p class="hero-description">{{ $hero->subtitle ?? 'Dari tantangan bisnis menjadi solusi teknologi. Kami membantu Anda merancang, membangun, dan mengembangkan sistem digital yang tepat guna.' }}</p>
            <div class="hero-actions">
                <a class="button button-primary" href="{{ $hero?->button_url ?: '#contact' }}">{{ $hero->button_text ?? 'Diskusikan proyek Anda' }} <x-icon name="diagonal" /></a>
                <a class="text-link" href="#products">{{ $profileText('hero_secondary_button') }} <x-icon name="arrow" /></a>
            </div>
            <div class="hero-note"><span class="note-symbol">↳</span><p><x-profile-text :value="$profileText('hero_note')" /></p></div>
        </div>
        @include('components.solution-visual')
    </div>
    <div class="site-container">
        <div class="product-strip">
            <p><x-profile-text :value="$profileText('product_strip_title')" /></p>
            @foreach($portfolioItems as $product)
                <a href="#product-{{ Str::slug($product->title) }}"><x-icon :name="$productIcons[strtoupper($product->title)] ?? 'layers'" /><span>{{ $product->title }}</span><x-icon name="diagonal" class="strip-arrow" /></a>
            @endforeach
        </div>
    </div>
</section>

<section id="about" class="about-section section-pad">
    <div class="site-container about-grid">
        <div><p class="eyebrow">01 / {{ $profileText('about_badge') }}</p><h2 class="section-title">{{ $profileText('about_heading') }}<br><span class="muted-text">{{ $profileText('about_accent') }}</span></h2><a class="text-link about-link" href="#organization">{{ $profileText('about_team_link') }} <x-icon name="arrow" /></a></div>
        <div class="about-copy">
            <p class="about-intro">{{ $about->title ?? 'Membangun teknologi yang bermakna bagi bisnis Anda.' }}</p>
            <p class="profile-description">{{ $about->description ?? 'LONTARA TECHONOLY SOLUTION adalah perusahaan software house dan konsultan IT yang membantu organisasi menerjemahkan kebutuhan bisnis menjadi solusi digital.' }}</p>
            <div class="about-values"><div><x-icon name="strategy" /><h3>{{ $profileText('about_value_1_title') }}</h3><p>{{ $profileText('about_value_1_description') }}</p></div><div><x-icon name="people" /><h3>{{ $profileText('about_value_2_title') }}</h3><p>{{ $profileText('about_value_2_description') }}</p></div></div>
        </div>
    </div>
</section>

<section id="services" class="services-section section-pad">
    <div class="site-container">
        <div class="section-heading"><div><p class="eyebrow">02 / {{ $profileText('services_badge') }}</p><h2 class="section-title"><x-profile-text :value="$profileText('services_heading')" /></h2></div><p><x-profile-text :value="$profileText('services_description')" /></p></div>
        <div class="service-grid">
            @foreach($services as $service)
                <a class="service-item" href="#contact" data-interest="{{ str_contains(strtolower($service->title), 'konsultasi') ? 'Konsultasi IT' : 'Pengembangan Software' }}">
                    <div class="service-top"><x-icon :name="$service->profileIcon()" /><span>0{{ $loop->iteration }}</span></div>
                    <div class="service-content"><h3>{{ $service->title }}</h3><p>{{ $service->description }}</p></div><x-icon name="diagonal" class="service-arrow" />
                </a>
            @endforeach
        </div>
    </div>
</section>

<section id="products" class="products-section section-pad">
    <div class="site-container">
        <div class="section-heading"><div><p class="eyebrow">03 / {{ $profileText('products_badge') }}</p><h2 class="section-title">{{ $profileText('products_heading') }}</h2></div><p><x-profile-text :value="$profileText('products_description')" /></p></div>
        <div class="products-grid">
            @foreach($portfolioItems as $product)
                <article id="product-{{ Str::slug($product->title) }}" class="product-card product-tone-{{ $loop->index % 3 }}">
                    <div class="product-art" aria-hidden="true">
                        @if($product->image)
                            <img src="{{ $product->image }}" alt="" loading="lazy">
                        @else
                            <span class="product-art-number">L / 0{{ $loop->iteration }}</span><div class="product-orbit orbit-one"></div><div class="product-orbit orbit-two"></div><div class="product-symbol"><x-icon :name="$productIcons[strtoupper($product->title)] ?? 'layers'" /></div><span class="product-art-label">{{ $product->title }}</span><span class="art-corner">+</span>
                        @endif
                    </div>
                    @php $inquiryLink = empty($product->url) || str_starts_with($product->url, '/?product=') || $product->url === '#contact'; @endphp
                    <div class="product-body"><span class="product-category">{{ $product->category }}</span><h3>{{ $product->title }}</h3><p>{{ $product->description }}</p><a class="text-link" href="{{ $inquiryLink ? '#contact' : $product->url }}" @if($inquiryLink) data-interest="{{ $product->title }}" @endif>{{ $inquiryLink ? $profileText('products_discuss_label') : $profileText('products_explore_label') }} {{ $product->title }} <x-icon name="diagonal" /></a></div>
                </article>
            @endforeach
        </div>
        <div class="custom-solution"><span><x-icon name="code" /> {{ $profileText('custom_solution_title') }}</span><a class="text-link" href="#contact" data-interest="Pengembangan Software">{{ $profileText('custom_solution_button') }} <x-icon name="arrow" /></a></div>
    </div>
</section>

<section class="process-section section-pad" aria-labelledby="process-title">
    <div class="site-container">
        <div class="section-heading"><div><p class="eyebrow">{{ $profileText('process_badge') }}</p><h2 id="process-title" class="section-title"><x-profile-text :value="$profileText('process_heading')" /></h2></div><p><x-profile-text :value="$profileText('process_description')" /></p></div>
        <ol class="process-grid">
            @foreach(range(1, 4) as $step)
                <li><span class="process-number">0{{ $loop->iteration }}<x-icon name="arrow" /></span><h3>{{ $profileText('process_'.$step.'_title') }}</h3><p>{{ $profileText('process_'.$step.'_description') }}</p></li>
            @endforeach
        </ol>
    </div>
</section>

<section id="organization" class="organization-section section-pad">
    <div class="site-container">
        <div class="organization-heading"><p class="eyebrow">04 / {{ $profileText('organization_badge') }}</p><h2 class="section-title"><x-profile-text :value="$profileText('organization_heading')" /></h2><p><x-profile-text :value="$profileText('organization_description')" /></p></div>
        <div class="org-chart">
            @if($chief)
                <article class="officer-card chief-card">
                    <span class="officer-code">CEO</span>
                    <h3 class="officer-name">{{ $chief->name }}</h3>
                    <p class="profile-description">{{ $chief->bio }}</p>
                </article>
            @endif
            <div class="officers-grid {{ $chief ? 'has-chief' : '' }}">
                @foreach($officers as $member)
                    @php $role = $officerRole($member) ?? 'TIM'; @endphp
                    <article class="officer-card">
                        <span class="officer-code">{{ $role }}</span>
                        <h3 class="officer-name">{{ $member->name }}</h3>
                        <p class="profile-description">{{ $member->bio }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>

@if($articles->isNotEmpty())
<section id="articles" class="insights-section section-pad">
    <div class="site-container"><div class="section-heading"><div><p class="eyebrow">{{ $profileText('articles_badge') }}</p><h2 class="section-title">{{ $profileText('articles_heading') }}</h2></div></div><div class="insights-grid">
        @foreach($articles->take(3) as $article)
            <a href="{{ route('article.detail', $article->slug) }}" class="insight-link"><span>{{ $article->category ?? 'Teknologi' }}</span><h3>{{ $article->title }}</h3><span class="insight-more">{{ $profileText('articles_button') }} <x-icon name="arrow" /></span></a>
        @endforeach
    </div></div>
</section>
@endif

@include('components.contact')
@endsection
