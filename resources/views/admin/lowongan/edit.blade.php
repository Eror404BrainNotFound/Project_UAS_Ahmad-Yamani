@extends('layouts.admin')

@section('title', 'Ubah Lowongan - Portal Pengelola')

@section('content')
    <x-admin.page-header label="Lowongan Kerja" judul="Ubah Lowongan" :deskripsi="'Perbarui lowongan ' . $job->judul . '.'" />

    @include('admin.lowongan._form', [
        'aksi' => route('admin.lowongan.update', $job),
        'metode' => 'PUT',
    ])
@endsection
