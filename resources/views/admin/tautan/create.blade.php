@extends('layouts.admin')

@section('title', 'Tambah Tautan - Portal Pengelola')

@section('content')
    <x-admin.page-header label="Tautan" judul="Tambah Tautan" deskripsi="Tambahkan tautan sistem informasi baru untuk footer." />

    @include('admin.tautan._form', [
        'aksi' => route('admin.tautan.store'),
        'metode' => 'POST',
    ])
@endsection
