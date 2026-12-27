@extends('layouts.admin')

@section('title', 'Tambah Halaman - Portal Pengelola')

@section('content')
    <x-admin.page-header label="Halaman" judul="Tambah Halaman" deskripsi="Buat halaman statis baru untuk portal." />

    <form method="POST" action="{{ route('admin.pages.store') }}" enctype="multipart/form-data" class="mt-gutter-lg flex max-w-3xl flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-container-low p-gutter-lg">
        @csrf

        <x-admin.input name="judul" label="Judul Halaman" :value="$page->judul" required />
        <x-admin.input name="slug" label="Slug" :value="$page->slug" hint="Kosongkan untuk dibuat otomatis dari judul. Gunakan huruf kecil dan tanda hubung." />
        <x-admin.textarea name="ringkasan" label="Ringkasan" :value="$page->ringkasan" rows="3" />
        <x-admin.textarea name="konten" label="Konten" :value="$page->konten" rows="10" hint="Pisahkan paragraf dengan baris kosong. Untuk halaman visi-misi, tulis 'Visi: ...' lalu 'Misi:' diikuti daftar bernomor." />
        <x-admin.image name="gambar" label="Gambar" :current="$page->gambar" hint="Opsional. Maksimal 2 MB." />
        <x-admin.input name="meta_judul" label="Meta Judul" :value="$page->meta_judul" />
        <x-admin.textarea name="meta_deskripsi" label="Meta Deskripsi" :value="$page->meta_deskripsi" rows="2" />
        <x-admin.checkbox name="status_aktif" label="Aktifkan halaman" :checked="$page->status_aktif" />

        <x-admin.form-actions :batal="route('admin.pages.index')" label="Simpan Halaman" />
    </form>
@endsection
