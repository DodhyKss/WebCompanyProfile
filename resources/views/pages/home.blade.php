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

    {{-- Services / Aplikasi Kesehatan Open Source --}}
    @if($services->count() > 0)
        @include('components.services', ['services' => $services])
    @endif

    {{-- NusaMedika CTA --}}
    @include('components.rme-cta')

    {{-- Portfolio / Aplikasi Kami --}}
    @if($portfolioItems->count() > 0)
        @include('components.portfolio', ['items' => $portfolioItems])
    @endif

    {{-- Team Section --}}
    @if($teamMembers->count() > 0)
        @include('components.team', ['members' => $teamMembers])
    @endif

    {{-- Testimonials Section --}}
    @if($testimonials->count() > 0)
        @include('components.testimonials', ['testimonials' => $testimonials])
    @endif

    {{-- Articles Section --}}
    @if($articles->count() > 0)
        @include('components.articles', ['articles' => $articles])
    @endif

    {{-- Contact Section --}}
    @include('components.contact', ['contactInfo' => $contactInfo])

@endsection
