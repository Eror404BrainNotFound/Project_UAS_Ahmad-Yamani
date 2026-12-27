@extends('layouts.admin')

@section('title', 'Ubah ' . $label . ' - Portal Pengelola')

@section('content')
    <x-admin.page-header label="Konten Redaksi" :judul="'Ubah ' . $label" :deskripsi="'Perbarui konten ' . $post->judul . '.'" />

    @include('admin.posts._form', [
        'aksi' => route($rute . '.update', $post),
        'metode' => 'PUT',
    ])
@endsection
