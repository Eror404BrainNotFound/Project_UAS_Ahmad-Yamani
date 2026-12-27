@extends('layouts.admin')

@section('title', 'Tambah Alumni - Portal Pengelola')

@section('content')
    <x-admin.page-header label="Alumni" judul="Tambah Alumni" deskripsi="Tambahkan profil alumni baru ke direktori." />

    @include('admin.alumni._form', [
        'aksi' => route('admin.alumni.store'),
        'metode' => 'POST',
    ])
@endsection
