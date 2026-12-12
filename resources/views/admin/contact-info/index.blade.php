@extends('layouts.admin')

@section('title', 'Informasi Kontak')

@section('content')
@php $info = $contactInfo->pluck('value', 'key'); @endphp
<p class="mb-6 text-sm text-gray-600">Email, telepon, dan alamat tampil pada bagian Kontak. Nomor WhatsApp tersedia di Pengaturan Website.</p>
<section class="rounded-xl border border-gray-200 bg-white p-6">
    <form action="{{ route('admin.contact-info.update') }}" method="POST" class="space-y-5">
        @csrf
        @foreach(['email' => 'Email', 'phone' => 'Telepon', 'address' => 'Alamat'] as $key => $label)
            <div><label for="contact-info-{{ $key }}" class="mb-1 block text-sm font-medium">{{ $label }}</label>
                @if($key === 'address')<textarea id="contact-info-{{ $key }}" name="info[{{ $key }}]" rows="3" class="w-full rounded-lg border border-gray-300 px-3 py-2">{{ old('info.'.$key, $info[$key] ?? '') }}</textarea>
                @else<input id="contact-info-{{ $key }}" type="{{ $key === 'email' ? 'email' : 'tel' }}" name="info[{{ $key }}]" value="{{ old('info.'.$key, $info[$key] ?? '') }}" class="w-full rounded-lg border border-gray-300 px-3 py-2">@endif
            </div>
        @endforeach
        <button type="submit" class="rounded-lg bg-blue-600 px-5 py-2 text-sm font-semibold text-white">Simpan Informasi Kontak</button>
    </form>
</section>
@endsection
