@extends('layouts.admin')

@section('title', 'Struktur Organisasi')

@section('content')
@php
    $fields = [
        'name' => ['label' => 'Nama pimpinan', 'required' => true],
        'position' => ['label' => 'Jabatan', 'type' => 'select', 'required' => true, 'default' => 'Chief Executive Officer', 'options' => [
            'Chief Executive Officer' => 'CEO', 'Chief Technology Officer' => 'CTO',
            'Chief Operating Officer' => 'COO', 'Chief Financial Officer' => 'CFO',
        ]],
        'bio' => ['label' => 'Deskripsi tugas', 'type' => 'textarea'],
        'order' => ['label' => 'Urutan tampilan', 'type' => 'number'],
        'is_active' => ['label' => 'Tampilkan di website', 'type' => 'checkbox', 'default' => true],
    ];
@endphp
@include('admin.partials.records', [
    'records' => $members, 'fields' => $fields, 'kind' => 'team', 'label' => 'Anggota Organisasi',
    'description' => 'Ubah nama, jabatan, dan deskripsi tugas yang tampil pada bagan. Website menampilkan jabatan dan nama rata tengah, tanpa foto. CEO berada di atas anggota lainnya.',
])
@endsection
