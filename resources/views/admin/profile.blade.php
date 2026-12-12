@extends('layouts.admin')

@section('title', 'Teks Halaman Profil')

@section('content')
<p class="mb-6 text-sm text-gray-600">Ubah judul, pengantar, dan tombol yang tampil di website. Isi utama beranda, profil perusahaan, layanan, produk, dan anggota organisasi dikelola melalui menu masing-masing.</p>
<nav aria-label="Bagian halaman profil" class="mb-6 flex flex-wrap gap-2">
    @foreach($sections as $key => $section)
        <a href="#editor-{{ $key }}" class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-blue-700">{{ $section['title'] }}</a>
    @endforeach
</nav>
@foreach($sections as $key => $section)
    <section id="editor-{{ $key }}" class="mb-6 rounded-xl border border-gray-200 bg-white p-6">
        <div class="mb-5 flex items-center justify-between gap-4">
            <h2 class="text-lg font-semibold">{{ $section['title'] }}</h2>
            <a href="{{ route('home') }}#{{ $section['anchor'] }}" target="_blank" rel="noopener" class="text-sm text-blue-700">Lihat di website ↗</a>
        </div>
        <form action="{{ route('admin.profile.update') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                @foreach($section['fields'] as $fieldKey => $field)
                    <div @class(['md:col-span-2' => $field['multiline']])>
                        <label for="{{ $fieldKey }}" class="mb-1 block text-sm font-medium">{{ $field['label'] }}</label>
                        @if($field['multiline'])
                            <textarea id="{{ $fieldKey }}" name="content[{{ $fieldKey }}]" rows="3" maxlength="2000" class="w-full rounded-lg border border-gray-300 px-3 py-2">{{ old('content.'.$fieldKey, \App\Support\ProfileContent::text($profileSettings, $fieldKey)) }}</textarea>
                        @else
                            <input id="{{ $fieldKey }}" name="content[{{ $fieldKey }}]" value="{{ old('content.'.$fieldKey, \App\Support\ProfileContent::text($profileSettings, $fieldKey)) }}" maxlength="2000" class="w-full rounded-lg border border-gray-300 px-3 py-2">
                        @endif
                        @error('content.'.$fieldKey)<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                @endforeach
            </div>
            <button type="submit" class="mt-5 rounded-lg bg-blue-600 px-5 py-2 text-sm font-semibold text-white hover:bg-blue-700">Simpan {{ $section['title'] }}</button>
        </form>
    </section>
@endforeach
@endsection
