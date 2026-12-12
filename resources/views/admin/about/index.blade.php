@extends('layouts.admin')

@section('title', 'Tentang Kami')

@section('content')
<p class="mb-6 text-sm text-gray-600">Ubah judul pengantar dan deskripsi perusahaan pada bagian Tentang Kami. Judul bagian dan nilai perusahaan tersedia di menu Teks Halaman Profil.</p>
<section class="rounded-xl border border-gray-200 bg-white p-6">
    <form action="{{ route('admin.about.update') }}" method="POST">
        @csrf
        <x-admin-content-fields kind="about" :record="$about" :fields="[
            'title' => ['label' => 'Judul pengantar perusahaan', 'required' => true],
            'description' => ['label' => 'Deskripsi perusahaan', 'type' => 'textarea', 'required' => true],
        ]" />
        <button type="submit" class="mt-5 rounded-lg bg-blue-600 px-5 py-2 text-sm font-semibold text-white hover:bg-blue-700">Simpan Tentang Kami</button>
    </form>
</section>
@endsection
