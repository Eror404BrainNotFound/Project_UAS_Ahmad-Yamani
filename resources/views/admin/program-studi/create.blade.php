@extends('layouts.admin')

@section('title', 'Tambah Program Studi - Portal Pengelola')

@section('content')
    <x-admin.page-header label="Program Studi" judul="Tambah Program Studi" deskripsi="Tambahkan program studi baru beserta prospek kariernya." />

    @include('admin.program-studi._form', [
        'aksi' => route('admin.program-studi.store'),
        'metode' => 'POST',
    ])
@endsection
