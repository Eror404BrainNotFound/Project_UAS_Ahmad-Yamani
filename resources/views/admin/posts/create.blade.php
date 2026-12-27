@extends('layouts.admin')

@section('title', 'Tambah ' . $label . ' - Portal Pengelola')

@section('content')
    <x-admin.page-header label="Konten Redaksi" :judul="'Tambah ' . $label" :deskripsi="'Tulis ' . strtolower($label) . ' baru untuk portal publik.'" />

    @include('admin.posts._form', [
        'aksi' => route($rute . '.store'),
        'metode' => 'POST',
    ])
@endsection
