@extends('layouts.admin')

@section('title', 'Pengaturan Website')

@section('content')
@php
    $groups = [
        'Identitas Perusahaan' => [
            'company_name' => ['Nama perusahaan', 'text'], 'footer_description' => ['Deskripsi perusahaan di footer', 'textarea'],
            'whatsapp_number' => ['Nomor WhatsApp (contoh: 6281234567890)', 'text'],
            'site_logo' => ['Logo navigasi', 'file'], 'logo' => ['Logo footer', 'file'], 'favicon' => ['Ikon tab browser', 'file'],
        ],
        'Warna Website' => [
            'primary_color' => ['Warna tombol utama', 'color'], 'secondary_color' => ['Warna saat tombol disorot', 'color'],
            'navbar_color' => ['Latar navigasi', 'color'], 'navbar_text_color' => ['Teks navigasi', 'color'],
            'card_color' => ['Latar kartu produk', 'color'], 'card_text_color' => ['Teks kartu produk', 'color'],
            'footer_color' => ['Latar footer', 'color'], 'footer_text_color' => ['Teks footer', 'color'],
        ],
        'Judul dan Deskripsi Pencarian' => ['meta_title' => ['Judul website', 'text'], 'meta_description' => ['Deskripsi website', 'textarea']],
        'Tombol Navigasi' => ['nav_cta_text' => ['Teks tombol', 'text'], 'nav_cta_url' => ['Tujuan tombol', 'text']],
    ];
    $defaults = array_merge(...array_values(config('company.settings')));
@endphp
<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @foreach($groups as $group => $fields)
        <section class="mb-6 rounded-xl border border-gray-200 bg-white p-6">
            <h2 class="mb-5 text-lg font-semibold">{{ $group }}</h2>
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                @foreach($fields as $key => [$label, $type])
                    @php $value = old($key, $settingsValues[$key] ?? $defaults[$key] ?? ''); @endphp
                    <div @class(['md:col-span-2' => $type === 'textarea'])>
                        <label for="setting-{{ $key }}" class="mb-1 block text-sm font-medium">{{ $label }}</label>
                        @if($type === 'file')
                            @if($settingsValues[$key] ?? null)
                                <img src="{{ $settingsValues[$key] }}" alt="{{ $label }} saat ini" class="mb-3 h-16 max-w-full object-contain">
                                <label class="mb-3 flex items-center gap-2 text-sm"><input type="checkbox" name="delete_{{ $key }}" value="1">Hapus gambar</label>
                            @endif
                            <input id="setting-{{ $key }}" type="file" name="{{ $key }}" accept="image/jpeg,image/png,image/webp" class="w-full text-sm">
                        @elseif($type === 'textarea')
                            <textarea id="setting-{{ $key }}" name="{{ $key }}" rows="3" maxlength="2000" class="w-full rounded-lg border border-gray-300 px-3 py-2">{{ $value }}</textarea>
                        @else
                            <input id="setting-{{ $key }}" type="{{ $type }}" name="{{ $key }}" value="{{ $value }}" @required($key === 'company_name') class="{{ $type === 'color' ? 'h-10 w-20' : 'w-full' }} rounded-lg border border-gray-300 px-3 py-2">
                        @endif
                        @error($key)<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                @endforeach
            </div>
        </section>
    @endforeach
    <button type="submit" class="mb-6 rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700">Simpan Pengaturan Website</button>
</form>
@endsection
