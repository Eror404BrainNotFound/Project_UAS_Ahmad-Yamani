@extends('layouts.admin')

@section('title', 'Ringkasan - Portal Pengelola')

@section('content')
    <x-admin.page-header
        label="Portal Pengelola"
        :judul="'Selamat datang, ' . auth()->user()->name"
        :deskripsi="auth()->user()->isAdmin()
            ? 'Anda masuk sebagai Admin dan dapat mengelola seluruh konten serta pengguna.'
            : 'Anda masuk sebagai Editor dan dapat mengelola berita serta pengumuman.'"
    />

    <div class="mt-gutter-lg grid grid-cols-1 gap-gutter-md sm:grid-cols-2 xl:grid-cols-5">
        <div class="rounded-md border border-outline-variant bg-surface-container-low p-gutter-lg">
            <span class="material-symbols-outlined text-2xl text-primary" aria-hidden="true">work</span>
            <p class="mt-3 font-headline text-headline-md text-on-surface tabular-nums">{{ $totalLowonganAktif }}</p>
            <p class="font-body text-body-sm text-on-surface-variant">Lowongan aktif</p>
        </div>
        <div class="rounded-md border border-outline-variant bg-surface-container-low p-gutter-lg">
            <span class="material-symbols-outlined text-2xl text-primary" aria-hidden="true">newspaper</span>
            <p class="mt-3 font-headline text-headline-md text-on-surface tabular-nums">{{ $totalBerita }}</p>
            <p class="font-body text-body-sm text-on-surface-variant">Berita aktif</p>
        </div>
        <div class="rounded-md border border-outline-variant bg-surface-container-low p-gutter-lg">
            <span class="material-symbols-outlined text-2xl text-primary" aria-hidden="true">campaign</span>
            <p class="mt-3 font-headline text-headline-md text-on-surface tabular-nums">{{ $totalPengumuman }}</p>
            <p class="font-body text-body-sm text-on-surface-variant">Pengumuman aktif</p>
        </div>
        <div class="rounded-md border border-outline-variant bg-surface-container-low p-gutter-lg">
            <span class="material-symbols-outlined text-2xl text-primary" aria-hidden="true">groups</span>
            <p class="mt-3 font-headline text-headline-md text-on-surface tabular-nums">{{ $totalAlumni }}</p>
            <p class="font-body text-body-sm text-on-surface-variant">Alumni terdaftar</p>
        </div>
        @can('viewAny', \App\Models\User::class)
            <div class="rounded-md border border-outline-variant bg-surface-container-low p-gutter-lg">
                <span class="material-symbols-outlined text-2xl text-primary" aria-hidden="true">manage_accounts</span>
                <p class="mt-3 font-headline text-headline-md text-on-surface tabular-nums">{{ $totalPengguna }}</p>
                <p class="font-body text-body-sm text-on-surface-variant">Pengguna pengelola</p>
            </div>
        @endcan
    </div>

    <div class="mt-gutter-xl grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
        <a href="{{ route('admin.berita.index') }}" class="rounded-md border border-outline-variant bg-surface-container-low p-gutter-lg transition-colors hover:border-primary">
            <span class="material-symbols-outlined text-2xl text-primary" aria-hidden="true">edit_note</span>
            <h2 class="mt-3 font-headline text-headline-sm text-on-surface">Kelola Berita &amp; Pengumuman</h2>
            <p class="mt-1 font-body text-body-sm text-on-surface-variant">Tulis, sunting, dan terbitkan kabar terbaru untuk portal publik.</p>
        </a>
        <a href="{{ route('beranda') }}" class="rounded-md border border-outline-variant bg-surface-container-low p-gutter-lg transition-colors hover:border-primary">
            <span class="material-symbols-outlined text-2xl text-primary" aria-hidden="true">public</span>
            <h2 class="mt-3 font-headline text-headline-sm text-on-surface">Lihat Situs Publik</h2>
            <p class="mt-1 font-body text-body-sm text-on-surface-variant">Periksa hasil perubahan konten langsung di halaman publik.</p>
        </a>
    </div>
@endsection
