@extends('layouts.app')

@section('content')

    {{-- Hero Section --}}
    @if($heroSlides->count() > 0)
        @include('components.hero', ['slides' => $heroSlides])
    @endif

    {{-- About Section --}}
    @if($about)
        @include('components.about', ['about' => $about])
    @endif

    {{-- Services Section --}}
    @if($services->count() > 0)
        @include('components.services', ['services' => $services])
    @endif

    {{-- NusaMedika RME CTA --}}
    @include('components.rme-cta')

    {{-- Packages Section --}}
    @if(isset($packages) && $packages->count() > 0)
        @include('components.packages', ['packages' => $packages])
    @endif

    {{-- Portfolio Section --}}
    @if($portfolioItems->count() > 0)
        @include('components.portfolio', ['items' => $portfolioItems])
    @endif

    {{-- Team Section --}}
    @if($teamMembers->count() > 0)
        @include('components.team', ['members' => $teamMembers])
    @endif

    {{-- Gallery Section --}}
    @if($galleries->count() > 0)
        @include('components.gallery', ['galleries' => $galleries])
    @endif

    {{-- Videos Section --}}
    @if(isset($videos) && $videos->count() > 0)
        @include('components.videos', ['videos' => $videos])
    @endif

    {{-- Testimonials Section --}}
    @if($testimonials->count() > 0)
        @include('components.testimonials', ['testimonials' => $testimonials])
    @endif

    {{-- Articles Section --}}
    @if($articles->count() > 0)
        @include('components.articles', ['articles' => $articles])
    @endif

    {{-- Partners Slider --}}
    @if(isset($partners) && $partners->count() > 0)
        @include('components.partners', ['partners' => $partners])
    @endif

    {{-- Contact Section --}}
    @include('components.contact', ['contactInfo' => $contactInfo])

@endsection
