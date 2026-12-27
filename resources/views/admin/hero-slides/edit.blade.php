@extends('layouts.admin')

@section('title', 'Ubah Hero Slider - Portal Pengelola')

@section('content')
    <x-admin.page-header label="Hero Slider" judul="Ubah Slide" deskripsi="Perbarui foto atau keterangan slider beranda." />

    <form method="POST" action="{{ route('admin.hero-slides.update', $hero) }}" enctype="multipart/form-data" class="mt-gutter-lg flex max-w-2xl flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-container-low p-gutter-lg">
        @csrf
        @method('PUT')

        <x-admin.image name="gambar" label="Gambar Slide" :current="$hero->gambar" hint="Biarkan kosong bila tidak mengganti gambar. Maksimal 2 MB." />
        <x-admin.input name="judul" label="Judul" :value="$hero->judul" />
        <x-admin.input name="caption" label="Caption" :value="$hero->caption" />
        <x-admin.input name="gambar_alt" label="Teks Alternatif Gambar" :value="$hero->gambar_alt" />
        <x-admin.input name="tautan" label="Tautan" type="url" :value="$hero->tautan" placeholder="https://..." />
        <x-admin.input name="teks_tautan" label="Teks Tautan" :value="$hero->teks_tautan" />
        <x-admin.input name="urutan" label="Urutan" type="number" :value="$hero->urutan ?? 0" min="0" />
        <x-admin.checkbox name="status_aktif" label="Tampilkan slide di beranda" :checked="$hero->status_aktif" />

        <x-admin.form-actions :batal="route('admin.hero-slides.index')" label="Simpan Perubahan" />
    </form>
@endsection
