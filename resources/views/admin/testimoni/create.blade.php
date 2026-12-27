@extends('layouts.admin')

@section('title', 'Tambah Testimoni - Portal Pengelola')

@section('content')
    <x-admin.page-header label="Testimoni" judul="Tambah Testimoni" deskripsi="Tambahkan kutipan testimoni alumni baru." />

    @include('admin.testimoni._form', [
        'aksi' => route('admin.testimoni.store'),
        'metode' => 'POST',
    ])
@endsection
