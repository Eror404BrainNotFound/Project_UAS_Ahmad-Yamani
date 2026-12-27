@extends('layouts.admin')

@section('title', 'Ubah Fasilitas - Portal Pengelola')

@section('content')
    <x-admin.page-header label="Fasilitas" judul="Ubah Fasilitas" :deskripsi="'Perbarui data ' . $facility->nama . '.'" />

    @include('admin.fasilitas._form', [
        'aksi' => route('admin.fasilitas.update', $facility),
        'metode' => 'PUT',
    ])
@endsection
