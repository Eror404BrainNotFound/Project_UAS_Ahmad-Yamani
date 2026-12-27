@extends('layouts.admin')

@section('title', 'Ubah Alumni - Portal Pengelola')

@section('content')
    <x-admin.page-header label="Alumni" judul="Ubah Alumni" :deskripsi="'Perbarui profil ' . $alumni->nama . '.'" />

    @include('admin.alumni._form', [
        'aksi' => route('admin.alumni.update', $alumni),
        'metode' => 'PUT',
    ])
@endsection
