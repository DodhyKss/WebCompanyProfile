<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — {{ config('company.name') }}</title>
    @fonts('instrument-sans')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800">
@php
    $menus = [
        'Konten Profil' => [
            'dashboard' => 'Dashboard', 'profile' => 'Teks Halaman Profil', 'hero' => 'Beranda',
            'about' => 'Tentang Kami', 'services' => 'Layanan', 'portfolio' => 'Produk',
            'team' => 'Struktur Organisasi', 'articles' => 'Artikel',
        ],
        'Website' => [
            'navbar' => 'Navigasi', 'footer' => 'Footer', 'contact-info' => 'Informasi Kontak',
            'social-links' => 'Media Sosial', 'submissions' => 'Pesan Masuk', 'settings' => 'Pengaturan Website',
        ],
    ];
@endphp
<div class="flex h-screen overflow-hidden">
    <button id="admin-sidebar-overlay" hidden aria-label="Tutup menu admin" class="fixed inset-0 z-40 bg-black/50 md:hidden"></button>
    <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col overflow-y-auto bg-gray-900 text-white transition-transform md:static md:translate-x-0 md:shrink-0">
        <div class="flex items-center justify-between border-b border-gray-800 p-6">
            <span class="text-lg font-semibold">Admin Profil</span>
            <button type="button" data-admin-menu-close aria-label="Tutup menu admin" class="rounded px-2 py-1 md:hidden">×</button>
        </div>
        <nav aria-label="Menu admin" class="flex-1 space-y-5 px-4 py-5">
            @foreach($menus as $group => $items)
                <div>
                    <h2 class="mb-2 px-3 text-xs font-semibold uppercase tracking-wider text-gray-400">{{ $group }}</h2>
                    @foreach($items as $key => $label)
                        @php $route = $key === 'dashboard' ? 'admin.dashboard' : 'admin.'.$key.'.index'; @endphp
                        <a href="{{ route($route) }}" @class(['block rounded-lg px-3 py-2.5 text-sm hover:bg-gray-800', 'bg-blue-600 text-white' => request()->routeIs('admin.'.$key, 'admin.'.$key.'.*')]) @if(request()->routeIs('admin.'.$key, 'admin.'.$key.'.*')) aria-current="page" @endif>{{ $label }}</a>
                    @endforeach
                </div>
            @endforeach
        </nav>
        <form action="{{ route('logout') }}" method="POST" class="border-t border-gray-800 p-4">
            @csrf
            <button type="submit" class="w-full rounded-lg px-3 py-2 text-left text-sm text-red-300 hover:bg-gray-800">Keluar</button>
        </form>
    </aside>
    <div class="flex min-w-0 flex-1 flex-col">
        <header class="flex items-center justify-between gap-4 border-b border-gray-200 bg-white px-4 py-4 md:px-6">
            <div class="flex min-w-0 items-center gap-3">
                <button id="admin-menu-toggle" type="button" aria-controls="admin-sidebar" aria-expanded="false" aria-label="Buka menu admin" class="rounded border border-gray-200 px-3 py-2 md:hidden">☰</button>
                <h1 class="text-lg font-semibold md:text-xl">@yield('title', 'Dashboard')</h1>
            </div>
            <div class="flex shrink-0 items-center gap-4">
                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="rounded-lg bg-blue-50 px-3 py-2 text-sm text-blue-700">Lihat Website ↗</a>
                <span class="hidden text-sm sm:block">{{ auth()->user()->name }}</span>
            </div>
        </header>
        <main class="flex-1 overflow-y-auto p-4 md:p-6">
            @if(session('success'))<div role="status" class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800">{{ session('success') }}</div>@endif
            @if($errors->any())
                <div role="alert" class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <p class="mb-2 font-semibold">Perubahan belum tersimpan. Periksa kembali data berikut:</p>
                    <ul class="list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
@yield('scripts')
</body>
</html>
