@extends('layouts.admin')

@section('title', 'Produk')

@section('content')
@php
    $fields = [
        'title' => ['label' => 'Nama produk', 'required' => true],
        'category' => ['label' => 'Kategori'],
        'description' => ['label' => 'Deskripsi produk', 'type' => 'textarea'],
        'url' => ['label' => 'Tautan produk', 'help' => 'Kosongkan atau gunakan #contact untuk diskusi produk. Gunakan https:// untuk membuka website produk.'],
        'image' => ['label' => 'Gambar produk', 'type' => 'file', 'help' => 'JPG, PNG, atau WebP, maksimal 5 MB. Tanpa gambar, website memakai ilustrasi bawaan.'],
        'order' => ['label' => 'Urutan tampilan', 'type' => 'number'],
        'is_active' => ['label' => 'Tampilkan di website', 'type' => 'checkbox', 'default' => true],
    ];
@endphp
@include('admin.partials.records', [
    'records' => $items, 'fields' => $fields, 'kind' => 'portfolio', 'label' => 'Produk',
    'description' => 'Nama, kategori, deskripsi, dan gambar digunakan di kartu produk. Nama produk juga muncul di daftar beranda, footer, dan pilihan formulir kontak.',
])
@endsection
