@extends('layouts.admin')

@section('title', 'Tambah Hero Slider - Portal Pengelola')

@section('content')
    <x-admin.page-header label="Hero Slider" judul="Tambah Slide" deskripsi="Unggah foto slider baru untuk beranda." />

    <form method="POST" action="{{ route('admin.hero-slides.store') }}" enctype="multipart/form-data" class="mt-gutter-lg flex max-w-2xl flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-container-low p-gutter-lg">
        @csrf

        <x-admin.image name="gambar" label="Gambar Slide" required hint="Format JPG, PNG, atau WEBP. Maksimal 2 MB." />
        <x-admin.input name="judul" label="Judul" :value="$hero->judul" />
        <x-admin.input name="caption" label="Caption" :value="$hero->caption" hint="Teks singkat yang tampil di bawah slider." />
        <x-admin.input name="gambar_alt" label="Teks Alternatif Gambar" :value="$hero->gambar_alt" />
        <x-admin.input name="tautan" label="Tautan" type="url" :value="$hero->tautan" placeholder="https://..." />
        <x-admin.input name="teks_tautan" label="Teks Tautan" :value="$hero->teks_tautan" />
        <x-admin.input name="urutan" label="Urutan" type="number" :value="$hero->urutan ?? 0" min="0" />
        <x-admin.checkbox name="status_aktif" label="Tampilkan slide di beranda" :checked="$hero->status_aktif" />

        <x-admin.form-actions :batal="route('admin.hero-slides.index')" label="Simpan Slide" />
    </form>
@endsection
