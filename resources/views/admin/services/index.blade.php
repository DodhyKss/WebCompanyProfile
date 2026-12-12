@extends('layouts.admin')

@section('title', 'Layanan')

@section('content')
@php
    $fields = [
        'title' => ['label' => 'Nama layanan', 'required' => true],
        'description' => ['label' => 'Deskripsi layanan', 'type' => 'textarea', 'required' => true],
        'icon' => ['label' => 'Ikon layanan', 'type' => 'select', 'default' => 'code', 'options' => \App\Models\Service::PROFILE_ICONS],
        'order' => ['label' => 'Urutan tampilan', 'type' => 'number'],
        'is_active' => ['label' => 'Tampilkan di website', 'type' => 'checkbox', 'default' => true],
    ];
@endphp
@include('admin.partials.records', [
    'records' => $services, 'fields' => $fields, 'kind' => 'services', 'label' => 'Layanan',
    'description' => 'Ubah nama, deskripsi, ikon, urutan, dan status layanan yang tampil pada halaman profil.',
])
@endsection
