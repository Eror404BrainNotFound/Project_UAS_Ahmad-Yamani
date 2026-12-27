@extends('layouts.admin')

@section('title', 'Ubah Pengguna - Portal Pengelola')

@section('content')
    <x-admin.page-header label="Manajemen Pengguna" judul="Ubah Pengguna" :deskripsi="'Perbarui data akun ' . $user->name . '.'" />

    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="mt-gutter-lg flex max-w-2xl flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-container-low p-gutter-lg">
        @csrf
        @method('PUT')

        <x-admin.input name="name" label="Nama Lengkap" :value="$user->name" required autocomplete="name" />
        <x-admin.input name="email" label="Email" type="email" :value="$user->email" required autocomplete="email" />
        <x-admin.input name="password" label="Kata Sandi Baru" type="password" autocomplete="new-password" hint="Kosongkan bila tidak ingin mengganti kata sandi. Minimal 8 karakter." />
        <x-admin.select
            name="role"
            label="Role"
            :selected="$user->role"
            required
            :options="[\App\Models\User::ROLE_ADMIN => 'Admin - kelola semua modul', \App\Models\User::ROLE_EDITOR => 'Editor - berita dan pengumuman']"
        />

        <x-admin.form-actions :batal="route('admin.users.index')" label="Simpan Perubahan" />
    </form>
@endsection
