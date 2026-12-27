@extends('layouts.app')

@section('title', 'Direktori Alumni — Pusat Karier & Alumni Nusantara')
@section('meta_description', 'Direktori alumni Nusantara: cari profil berdasarkan nama, tahun lulus, dan program studi.')

@section('content')
    <div class="shell pt-12 lg:pt-section">
        <header class="flex max-w-3xl flex-col gap-gutter-md">
            <span class="eyebrow">Jejaring Lulusan</span>
            <h1 class="font-headline text-display-md-mobile text-on-surface text-balance sm:text-display-md">
                Direktori Alumni Nusantara
            </h1>
            <p class="font-body text-body-lg text-on-surface-variant text-pretty">
                Telusuri profil alumni berdasarkan nama, tahun kelulusan, dan program studi untuk membangun koneksi serta bimbingan karier.
            </p>
        </header>

        <form method="GET" action="{{ route('alumni.index') }}" class="mt-gutter-xl grid grid-cols-1 gap-gutter-md border-t border-outline-variant pt-gutter-lg md:grid-cols-12 md:items-end">
            <label class="flex flex-col gap-gutter-xs md:col-span-5">
                <span class="font-body text-label-md text-on-surface">Cari nama alumni</span>
                <span class="relative flex items-center">
                    <span class="material-symbols-outlined pointer-events-none absolute left-3 text-lg text-on-surface-variant" aria-hidden="true">search</span>
                    <input
                        type="search"
                        name="q"
                        value="{{ $q }}"
                        placeholder="Tulis nama alumni..."
                        class="field-icon"
                    >
                </span>
            </label>

            <label class="flex flex-col gap-gutter-xs md:col-span-2">
                <span class="font-body text-label-md text-on-surface">Tahun Lulus</span>
                <select name="tahun" class="field">
                    <option value="">Semua Tahun</option>
                    @foreach ($tahunTersedia as $opsi)
                        <option value="{{ $opsi }}" @selected((string) $tahun === (string) $opsi)>Angkatan {{ $opsi }}</option>
                    @endforeach
                </select>
            </label>

            <label class="flex flex-col gap-gutter-xs md:col-span-3">
                <span class="font-body text-label-md text-on-surface">Program Studi</span>
                <select name="prodi" class="field">
                    <option value="">Semua Prodi</option>
                    @foreach ($prodiTersedia as $opsi)
                        <option value="{{ $opsi }}" @selected($prodi === $opsi)>{{ $opsi }}</option>
                    @endforeach
                </select>
            </label>

            <button type="submit" class="btn-primary w-full md:col-span-2">Terapkan Filter</button>
        </form>

        @if ($q !== '' || $tahun !== '' || $prodi !== '')
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm pt-gutter-md">
                <p class="font-body text-body-sm text-on-surface-variant">
                    Filter aktif: {{ $alumni->total() }} profil alumni ditemukan.
                </p>
                <a href="{{ route('alumni.index') }}" class="link-more">
                    <span>Atur ulang filter</span>
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">restart_alt</span>
                </a>
            </div>
        @endif
    </div>

    <section class="shell pb-section pt-gutter-xl" aria-label="Daftar alumni">
        <div class="mb-gutter-lg flex flex-col gap-gutter-sm sm:flex-row sm:items-center sm:justify-between">
            <span class="font-body text-body-sm text-on-surface-variant tabular-nums">
                @if ($alumni->total() > 0)
                    Menampilkan {{ $alumni->firstItem() }}–{{ $alumni->lastItem() }} dari {{ $alumni->total() }} profil alumni
                @else
                    0 profil alumni ditemukan
                @endif
            </span>
            <span class="inline-flex items-center gap-gutter-xs font-body text-body-sm text-on-surface-variant">
                <span class="material-symbols-outlined text-base" aria-hidden="true">lock</span>
                Informasi kontak pribadi tidak ditampilkan di direktori publik.
            </span>
        </div>

        @if ($alumni->isEmpty())
            <div class="flex flex-col items-center gap-gutter-md rounded-md border border-outline-variant bg-surface-container-low px-gutter-lg py-gutter-xl text-center">
                <span class="material-symbols-outlined text-4xl text-on-surface-variant" aria-hidden="true">person_search</span>
                <div class="flex flex-col gap-gutter-xs">
                    <h2 class="font-headline text-headline-sm text-on-surface">Profil alumni tidak ditemukan</h2>
                    <p class="max-w-md font-body text-body-md text-on-surface-variant">
                        Belum ada alumni yang cocok dengan nama, tahun lulus, atau program studi tersebut. Coba sesuaikan filter pencarian.
                    </p>
                </div>
                <a href="{{ route('alumni.index') }}" class="btn-outline">Atur ulang filter</a>
            </div>
        @else
            <div class="grid grid-cols-1 gap-gutter-xl sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($alumni as $profil)
                    <article class="group flex flex-col gap-gutter-md">
                        <div class="aspect-square overflow-hidden rounded-md border border-outline-variant bg-surface-container">
                            <img
                                src="{{ asset($profil['foto']) }}"
                                alt="Foto {{ $profil['nama'] }}"
                                class="h-full w-full object-cover transition-transform duration-surface-enter ease-surface-enter group-hover:scale-105"
                                loading="lazy"
                            >
                        </div>
                        <div class="flex flex-col gap-gutter-xs">
                            <div class="flex items-start justify-between gap-gutter-sm">
                                <h2 class="font-body text-title-md text-on-surface">{{ $profil['nama'] }}</h2>
                                <span class="shrink-0 font-body text-label-sm text-accent tabular-nums">{{ $profil['tahun_lulus'] }}</span>
                            </div>
                            <p class="font-body text-label-md text-primary">{{ $profil['pekerjaan'] }} · {{ $profil['instansi'] }}</p>
                            <p class="font-body text-body-sm text-on-surface-variant">{{ $profil['program_studi'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>

            <x-paginasi :paginator="$alumni" class="mt-gutter-xl" />
        @endif
    </section>
@endsection
