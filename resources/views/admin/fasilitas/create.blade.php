@extends('layouts.admin')

@section('title', 'Tambah Fasilitas - Portal Pengelola')

@section('content')
    <x-admin.page-header label="Fasilitas" judul="Tambah Fasilitas" deskripsi="Tambahkan fasilitas baru Pusat Karier." />

    @include('admin.fasilitas._form', [
        'aksi' => route('admin.fasilitas.store'),
        'metode' => 'POST',
    ])
@endsection
