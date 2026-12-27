@extends('layouts.admin')

@section('title', 'Ubah Halaman - Portal Pengelola')

@section('content')
    <x-admin.page-header label="Halaman" judul="Ubah Halaman" :deskripsi="'Perbarui konten ' . $page->judul . '.'" />

    <form method="POST" action="{{ route('admin.pages.update', $page) }}" enctype="multipart/form-data" class="mt-gutter-lg flex max-w-3xl flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-container-low p-gutter-lg">
        @csrf
        @method('PUT')

        <x-admin.input name="judul" label="Judul Halaman" :value="$page->judul" required />
        <x-admin.input name="slug" label="Slug" :value="$page->slug" hint="Slug harus unik." />
        <x-admin.textarea name="ringkasan" label="Ringkasan" :value="$page->ringkasan" rows="3" />
        <x-admin.textarea name="konten" label="Konten" :value="$page->konten" rows="10" hint="Pisahkan paragraf dengan baris kosong. Untuk halaman visi-misi, tulis 'Visi: ...' lalu 'Misi:' diikuti daftar bernomor." />
        <x-admin.image name="gambar" label="Gambar" :current="$page->gambar" hint="Biarkan kosong bila tidak mengganti gambar. Maksimal 2 MB." />
        <x-admin.input name="meta_judul" label="Meta Judul" :value="$page->meta_judul" />
        <x-admin.textarea name="meta_deskripsi" label="Meta Deskripsi" :value="$page->meta_deskripsi" rows="2" />
        <x-admin.checkbox name="status_aktif" label="Aktifkan halaman" :checked="$page->status_aktif" />

        <x-admin.form-actions :batal="route('admin.pages.index')" label="Simpan Perubahan" />
    </form>
@endsection
