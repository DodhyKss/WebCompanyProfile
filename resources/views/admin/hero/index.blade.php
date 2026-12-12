@extends('layouts.admin')

@section('title', 'Beranda')

@section('content')
@php
    $fields = [
        'title' => ['label' => 'Judul utama', 'required' => true],
        'subtitle' => ['label' => 'Pengantar beranda', 'type' => 'textarea'],
        'button_text' => ['label' => 'Teks tombol utama'],
        'button_url' => ['label' => 'Tujuan tombol', 'help' => 'Gunakan #contact atau tautan https://.'],
        'order' => ['label' => 'Urutan tampilan', 'type' => 'number'],
        'is_active' => ['label' => 'Tampilkan di website', 'type' => 'checkbox', 'default' => true],
    ];
@endphp
@include('admin.partials.records', [
    'records' => $slides, 'fields' => $fields, 'kind' => 'hero', 'label' => 'Beranda',
    'description' => 'Website menampilkan beranda aktif dengan urutan terkecil. Ubah judul, pengantar, serta tombol utama di sini.',
])
@endsection
