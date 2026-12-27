@extends('layouts.admin')

@section('title', 'Ubah Testimoni - Portal Pengelola')

@section('content')
    <x-admin.page-header label="Testimoni" judul="Ubah Testimoni" :deskripsi="'Perbarui testimoni ' . $testimonial->nama . '.'" />

    @include('admin.testimoni._form', [
        'aksi' => route('admin.testimoni.update', $testimonial),
        'metode' => 'PUT',
    ])
@endsection
