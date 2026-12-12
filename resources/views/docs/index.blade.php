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

<section class="pt-32 pb-16 relative overflow-hidden" style="background: linear-gradient(135deg, #f0fdfa 0%, #ccfbf1 50%, #f0fdfa 100%);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto">
            <span class="inline-flex items-center gap-2 bg-white/70 backdrop-blur px-4 py-1.5 rounded-full text-primary font-semibold text-sm mb-5 shadow-sm">
                <i class="fas fa-book-open"></i> Dokumentasi Aplikasi Kesehatan Open Source
            </span>
            <h1 class="text-4xl md:text-6xl font-bold text-gray-900 mb-6">Dokumentasi <span class="text-primary">NusaMedika</span></h1>
            <p class="text-xl text-gray-600 mb-2">
                Sistem Informasi Manajemen Rumah Sakit (SIMRS) open source untuk rumah sakit Indonesia.
            </p>
            <p class="text-lg text-gray-500">
                Dikembangkan oleh <span class="font-semibold text-gray-700">{{ $settings['company_name'] ?? config('company.name') }}</span> — pelajari arsitektur, cara instalasi, dan penggunaan EMR NusaMedika di fasilitas kesehatan Anda.
            </p>

            <div class="flex flex-wrap justify-center gap-4 mt-8">
                <a href="{{ route('docs.show', 'pengenalan') }}" class="inline-flex items-center gap-2 bg-primary text-white px-6 py-3 rounded-full font-semibold shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300">
                    <i class="fas fa-play"></i> Mulai dari Pengenalan
                </a>
                <a href="{{ route('docs.show', 'instalasi') }}" class="inline-flex items-center gap-2 bg-white text-primary border-2 border-primary px-6 py-3 rounded-full font-semibold hover:bg-primary hover:text-white transition-colors duration-300">
                    <i class="fas fa-server"></i> Instalasi
                </a>
                <a href="https://github.com/DodhyKss/NusaMedika" target="_blank" class="inline-flex items-center gap-2 bg-gray-900 text-white px-6 py-3 rounded-full font-semibold hover:bg-gray-700 transition-colors duration-300">
                    <i class="fab fa-github"></i> GitHub
                </a>
            </div>
        </div>
    </div>
</section>

<section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($sections as $section)
                <div class="bg-card text-card-text rounded-2xl p-8 border border-gray-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300" data-aos="fade-up">
                    <div class="w-14 h-14 rounded-2xl bg-primary/10 text-primary flex items-center justify-center mb-5">
                        <i class="{{ $section['icon'] }} text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4">{{ $section['title'] }}</h3>
                    <ul class="space-y-2">
                        @foreach($section['pages'] as $page)
                            <li>
                                <a href="{{ route('docs.show', $page['slug']) }}" class="flex items-center justify-between group text-gray-600 hover:text-primary transition-colors">
                                    <span class="font-medium group-hover:underline">{{ $page['title'] }}</span>
                                    <i class="fas fa-arrow-right text-xs opacity-0 group-hover:opacity-100 transition-all"></i>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-16 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h3 class="text-2xl md:text-3xl font-bold text-gray-900 mb-4">NusaMedika sepenuhnya Open Source</h3>
        <p class="text-lg text-gray-600 mb-6">
            Kode sumber tersedia gratis. Dokumentasi lengkap membantu Anda melakukan implementasi secara mandiri,
            dan komunitas kami siap mendukung Anda.
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('home') }}#contact" class="inline-flex items-center gap-2 bg-primary text-white px-6 py-3 rounded-full font-semibold hover:bg-primary-dark transition-colors">
                <i class="fas fa-headset"></i> Hubungi {{ $settings['company_name'] ?? config('company.name') }}
            </a>
            <a href="{{ route('docs.show', 'kontribusi') }}" class="inline-flex items-center gap-2 border border-gray-300 text-gray-700 px-6 py-3 rounded-full font-semibold hover:border-primary hover:text-primary transition-colors">
                <i class="fas fa-code-branch"></i> Ikut Berkontribusi
            </a>
        </div>
    </div>
</section>

@endsection