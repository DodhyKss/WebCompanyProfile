@extends('layouts.admin')

@section('title', 'Footer')

@section('content')
<p class="mb-6 text-sm text-gray-600">Kelola kolom, teks, dan tautan footer. Kolom Produk mengikuti daftar produk secara otomatis. Identitas dan logo tersedia di Pengaturan Website; teks ajakan tersedia di Teks Halaman Profil.</p>
<section class="mb-6 rounded-xl border border-gray-200 bg-white p-6">
    <h2 class="mb-5 text-lg font-semibold">Tambah Bagian Footer</h2>
    <form action="{{ route('admin.footer.store') }}" method="POST" data-footer-form>
        @csrf
        @include('admin.footer.fields', ['section' => null])
        <button type="submit" class="mt-5 rounded-lg bg-blue-600 px-5 py-2 text-sm font-semibold text-white">Tambah Bagian Footer</button>
    </form>
</section>
@foreach($sections as $section)
    <section class="mb-5 rounded-xl border border-gray-200 bg-white p-6">
        <div class="flex items-center justify-between gap-4">
            <h2 class="text-lg font-semibold">{{ $section->title }} <span class="text-xs font-normal text-gray-500">{{ $section->is_active ? 'Tampil' : 'Disembunyikan' }}</span></h2>
            <form action="{{ route('admin.footer.destroy', $section) }}" method="POST" onsubmit="return confirm('Hapus bagian footer ini?');">@csrf @method('DELETE')<button type="submit" class="text-sm text-red-600">Hapus</button></form>
        </div>
        <details class="mt-4" @if(old('_editing_record') === 'footer:'.$section->id) open @endif>
            <summary class="cursor-pointer text-sm font-semibold text-blue-700">Ubah Bagian Footer</summary>
            <form action="{{ route('admin.footer.update', $section) }}" method="POST" class="mt-5" data-footer-form>
                @csrf @method('PUT')
                @include('admin.footer.fields')
                <button type="submit" class="mt-5 rounded-lg bg-blue-600 px-5 py-2 text-sm font-semibold text-white">Simpan perubahan</button>
            </form>
        </details>
    </section>
@endforeach
@endsection
