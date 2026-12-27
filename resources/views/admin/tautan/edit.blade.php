@extends('layouts.admin')

@section('title', 'Ubah Tautan - Portal Pengelola')

@section('content')
    <x-admin.page-header label="Tautan" judul="Ubah Tautan" :deskripsi="'Perbarui tautan ' . $link->label . '.'" />

    @include('admin.tautan._form', [
        'aksi' => route('admin.tautan.update', $link),
        'metode' => 'PUT',
    ])
@endsection
