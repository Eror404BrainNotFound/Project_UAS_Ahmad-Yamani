@extends('layouts.admin')

@section('title', 'Ubah Program Studi - Portal Pengelola')

@section('content')
    <x-admin.page-header label="Program Studi" judul="Ubah Program Studi" :deskripsi="'Perbarui data ' . $program->nama . '.'" />

    @include('admin.program-studi._form', [
        'aksi' => route('admin.program-studi.update', $program),
        'metode' => 'PUT',
    ])
@endsection
