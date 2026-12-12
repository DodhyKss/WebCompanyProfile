@extends('layouts.app')

@section('content')

<style>
    .doc-content h1 { font-size: 1.9rem; font-weight: 700; margin-bottom: 1.25rem; }
    .doc-content h2 { font-size: 1.4rem; font-weight: 700; margin-top: 2rem; margin-bottom: 0.75rem; }
    .doc-content h3 { font-size: 1.15rem; font-weight: 600; margin-top: 1.5rem; margin-bottom: 0.5rem; }
    .doc-content p { margin-bottom: 1rem; line-height: 1.75; }
    .doc-content ul { list-style: disc; padding-left: 1.5rem; margin-bottom: 1rem; }
    .doc-content ol { list-style: decimal; padding-left: 1.5rem; margin-bottom: 1rem; }
    .doc-content li { margin-bottom: 0.4rem; }
    .doc-content code { background: #f1f5f9; padding: 0.15rem 0.4rem; border-radius: 0.3rem; font-size: 0.85em; color: #0f766e; }
    .doc-content pre { background: #0f172a; color: #e2e8f0; padding: 1rem 1.25rem; border-radius: 0.75rem; overflow-x: auto; margin-bottom: 1rem; font-size: 0.85rem; }
    .doc-content pre code { background: transparent; color: inherit; padding: 0; }
    .doc-content table { width: 100%; border-collapse: collapse; margin-bottom: 1rem; font-size: 0.9rem; }
    .doc-content th, .doc-content td { border: 1px solid #e2e8f0; padding: 0.6rem 0.85rem; text-align: left; }
    .doc-content th { background: #f8fafc; font-weight: 600; }
    .doc-content blockquote { border-left: 4px solid var(--theme-primary); padding-left: 1rem; color: #475569; margin-bottom: 1rem; font-style: italic; }
    .doc-content a { color: var(--theme-primary); text-decoration: underline; }
</style>

<section class="pt-24 pb-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-3 mb-2 text-sm">
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-primary transition-colors">Beranda</a>
            <i class="fas fa-chevron-right text-xs text-gray-400"></i>
            <a href="{{ route('docs.index') }}" class="text-gray-500 hover:text-primary transition-colors">Dokumentasi</a>
            <i class="fas fa-chevron-right text-xs text-gray-400"></i>
            <span class="text-primary font-semibold">{{ $activePage['title'] }}</span>
        </div>
        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mt-3">{{ $activePage['title'] }}</h1>
        <div class="flex items-center gap-2 mt-3 text-sm text-gray-500">
            <span class="inline-flex items-center gap-1.5 bg-primary/10 text-primary px-3 py-1 rounded-full font-semibold">
                <i class="fas fa-book-open text-xs"></i> NusaMedika SIMRS
            </span>
            <span>{{ $activePage['section'] }}</span>
        </div>
    </div>
</section>

<section class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-10">

            {{-- Sidebar --}}
            <aside class="lg:col-span-1">
                <div class="lg:sticky lg:top-28 space-y-6">
                    @foreach($sections as $section)
                        <div>
                            <h4 class="flex items-center gap-2 text-sm font-bold uppercase tracking-wide text-gray-500 mb-3">
                                <i class="{{ $section['icon'] }} text-primary"></i> {{ $section['title'] }}
                            </h4>
                            <ul class="space-y-1 border-l-2 border-gray-100 pl-4">
                                @foreach($section['pages'] as $page)
                                    <li>
                                        <a href="{{ route('docs.show', $page['slug']) }}"
                                            class="block py-1.5 px-3 rounded-lg text-sm transition-all duration-200 font-medium
                                            {{ $activePage['slug'] === $page['slug'] ? 'bg-primary text-white shadow-md' : 'text-gray-600 hover:bg-gray-100 hover:text-primary' }}">
                                            {{ $page['title'] }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach

                    <div class="bg-gradient-to-br from-primary to-secondary text-white rounded-2xl p-6 shadow-lg">
                        <h5 class="font-bold mb-2">Butuh bantuan?</h5>
                        <p class="text-sm text-white/80 mb-4">Tim {{ $settings['company_name'] ?? config('company.name') }} dan komunitas open source siap membantu Anda memahami dan mengimplementasikan NusaMedika.</p>
                        <a href="{{ route('home') }}#contact" class="inline-flex items-center gap-2 bg-white text-primary text-sm font-semibold px-4 py-2 rounded-full hover:bg-gray-100 transition-colors">
                            <i class="fas fa-headset"></i> Konsultasi
                        </a>
                    </div>
                </div>
            </aside>

            {{-- Content --}}
            <div class="lg:col-span-3">
                <article class="doc-content bg-card text-card-text rounded-2xl border border-gray-100 shadow-sm p-8 md:p-12">
                    {!! $content !!}
                </article>

                {{-- Prev / Next --}}
                @php
                    $flat = collect($sections)->flatMap(fn($s) => collect($s['pages'])->map(fn($p) => $p + ['section' => $s['title']]))->values();
                    $idx = $flat->search(fn($p) => $p['slug'] === $activePage['slug']);
                    $prev = $idx > 0 ? $flat[$idx - 1] : null;
                    $next = $idx < $flat->count() - 1 ? $flat[$idx + 1] : null;
                @endphp
                <div class="flex justify-between mt-8 gap-4">
                    @if($prev)
                        <a href="{{ route('docs.show', $prev['slug']) }}" class="flex-1 bg-card text-card-text rounded-2xl border border-gray-100 p-5 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 group">
                            <span class="text-xs text-gray-500 font-medium uppercase tracking-wide">Sebelumnya</span>
                            <p class="font-bold mt-1 group-hover:text-primary transition-colors"><i class="fas fa-arrow-left mr-2 text-xs"></i>{{ $prev['title'] }}</p>
                        </a>
                    @else
                        <div class="flex-1"></div>
                    @endif
                    @if($next)
                        <a href="{{ route('docs.show', $next['slug']) }}" class="flex-1 text-right bg-card text-card-text rounded-2xl border border-gray-100 p-5 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 group">
                            <span class="text-xs text-gray-500 font-medium uppercase tracking-wide">Selanjutnya</span>
                            <p class="font-bold mt-1 group-hover:text-primary transition-colors">{{ $next['title'] }}<i class="fas fa-arrow-right ml-2 text-xs"></i></p>
                        </a>
                    @endif
                </div>
            </div>

        </div>
    </div>
</section>

@endsection