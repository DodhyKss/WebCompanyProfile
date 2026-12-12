@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<p class="mb-6 text-sm text-gray-600">Kelola konten yang tampil di halaman profil perusahaan.</p>
<div class="mb-8 grid grid-cols-2 gap-4 lg:grid-cols-4">
    @foreach(['services' => 'Layanan aktif', 'portfolio' => 'Produk aktif', 'team' => 'Anggota aktif', 'unread_messages' => 'Pesan belum dibaca'] as $key => $label)
        <div class="rounded-xl border border-gray-200 bg-white p-5"><p class="text-sm text-gray-500">{{ $label }}</p><p class="mt-2 text-3xl font-semibold">{{ $stats[$key] }}</p></div>
    @endforeach
</div>
<section class="mb-8 rounded-xl border border-gray-200 bg-white p-6">
    <h2 class="mb-5 text-lg font-semibold">Ubah Konten Website</h2>
    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
        @foreach(['profile' => 'Teks Halaman Profil', 'hero' => 'Beranda', 'about' => 'Tentang Kami', 'services' => 'Layanan', 'portfolio' => 'Produk', 'team' => 'Struktur Organisasi', 'contact-info' => 'Informasi Kontak', 'footer' => 'Footer', 'settings' => 'Pengaturan Website'] as $key => $label)
            <a href="{{ route('admin.'.$key.'.index') }}" class="rounded-lg border border-gray-200 px-4 py-3 text-sm font-medium text-blue-700 hover:bg-blue-50">{{ $label }} →</a>
        @endforeach
    </div>
</section>
<section class="rounded-xl border border-gray-200 bg-white p-6">
    <div class="mb-4 flex items-center justify-between"><h2 class="text-lg font-semibold">Pesan Terbaru</h2><a href="{{ route('admin.submissions.index') }}" class="text-sm text-blue-700">Semua pesan →</a></div>
    <div class="divide-y divide-gray-100">
        @forelse($recentSubmissions as $message)
            <a href="{{ route('admin.submissions.show', $message) }}" class="block py-3"><span class="font-medium">{{ $message->name }}</span><span class="ml-3 text-sm text-gray-500">{{ $message->subject ?: 'Konsultasi' }} · {{ $message->created_at->format('d M Y') }}</span></a>
        @empty<p class="text-sm text-gray-500">Belum ada pesan masuk.</p>@endforelse
    </div>
</section>
@endsection
