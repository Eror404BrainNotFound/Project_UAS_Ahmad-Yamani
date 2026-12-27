@extends('layouts.admin')

@section('title', 'Tambah Lowongan - Portal Pengelola')

@section('content')
    <x-admin.page-header label="Lowongan Kerja" judul="Tambah Lowongan" deskripsi="Tambahkan lowongan kerja atau magang baru." />

    @include('admin.lowongan._form', [
        'aksi' => route('admin.lowongan.store'),
        'metode' => 'POST',
    ])
@endsection
