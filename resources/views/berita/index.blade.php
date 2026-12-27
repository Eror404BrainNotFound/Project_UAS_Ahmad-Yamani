@extends('layouts.app')

@section('title', 'Berita — Pusat Karier & Alumni Nusantara')
@section('meta_description', 'Warta, esai, dan liputan karier serta alumni Nusantara.')

@section('content')
    <div class="shell pt-12 lg:pt-section">
        <header class="flex max-w-3xl flex-col gap-gutter-md border-b border-outline-variant pb-gutter-xl">
            <span class="eyebrow">Majalah &amp; Liputan</span>
            <h1 class="font-headline text-display-md-mobile text-on-surface text-balance sm:text-display-md">
                Warta, Esai &amp; Liputan Alumni
            </h1>
            <p class="font-body text-body-lg text-on-surface-variant text-pretty">
                Catatan perjalanan karier, panduan praktis, dan kabar terbaru dari ekosistem Pusat Karier dan Alumni Nusantara.
            </p>
        </header>
    </div>

    <section class="shell pb-section pt-gutter-xl" aria-label="Daftar berita">
        <form method="GET" action="{{ route('berita.index') }}" class="grid grid-cols-1 items-end gap-gutter-md md:grid-cols-12">
            <label class="flex flex-col gap-gutter-xs md:col-span-7">
                <span class="font-body text-label-md text-on-surface">Cari berita</span>
                <span class="relative flex items-center">
                    <span class="material-symbols-outlined pointer-events-none absolute left-3 text-lg text-on-surface-variant" aria-hidden="true">search</span>
                    <input
                        type="search"
                        name="q"
                        value="{{ $q }}"
                        placeholder="Cari judul, topik, atau kata kunci..."
                        class="field-icon"
                    >
                </span>
            </label>

            <label class="flex flex-col gap-gutter-xs md:col-span-3">
                <span class="font-body text-label-md text-on-surface">Kategori</span>
                <select name="kategori" class="field">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoriTersedia as $opsi)
                        <option value="{{ $opsi }}" @selected($kategori === $opsi)>{{ $opsi }}</option>
                    @endforeach
                </select>
            </label>

            <button type="submit" class="btn-primary w-full md:col-span-2">
                Cari Berita
            </button>
        </form>

        <div class="flex flex-col gap-gutter-sm pt-gutter-md sm:flex-row sm:items-center sm:justify-between">
            <p class="font-body text-body-sm text-on-surface-variant tabular-nums">
                @if ($q !== '' || $kategori !== '')
                    Hasil filter: {{ $paginasi->total() }} berita ditemukan.
                @else
                    Menampilkan {{ $paginasi->firstItem() ?? 0 }}–{{ $paginasi->lastItem() ?? 0 }} dari {{ $paginasi->total() }} berita.
                @endif
            </p>
            @if ($q !== '' || $kategori !== '')
                <a href="{{ route('berita.index') }}" class="link-more">
                    <span>Atur ulang pencarian</span>
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">restart_alt</span>
                </a>
            @endif
        </div>

        @if ($paginasi->isEmpty())
            <div class="mt-gutter-lg flex flex-col items-center gap-gutter-md rounded-md border border-outline-variant bg-surface-container-low px-gutter-lg py-gutter-xl text-center">
                <span class="material-symbols-outlined text-4xl text-on-surface-variant" aria-hidden="true">search_off</span>
                <div class="flex flex-col gap-gutter-xs">
                    <h2 class="font-headline text-headline-sm text-on-surface">Berita tidak ditemukan</h2>
                    <p class="max-w-md font-body text-body-md text-on-surface-variant">
                        Belum ada berita yang cocok dengan kata kunci atau kategori tersebut. Coba gunakan kata kunci lain.
                    </p>
                </div>
                <a href="{{ route('berita.index') }}" class="btn-outline">Lihat semua berita</a>
            </div>
        @else
            @if ($beritaUtama)
                <div class="mt-gutter-lg">
                    <x-card-berita :berita="$beritaUtama" varian="utama" />
                </div>
            @endif

            @if ($daftarBerita->isNotEmpty())
                <div class="mt-gutter-xl border-t border-outline-variant">
                    @foreach ($daftarBerita as $item)
                        <x-card-berita :berita="$item" varian="daftar" />
                    @endforeach
                </div>
            @endif

            <x-paginasi :paginator="$paginasi" class="mt-gutter-xl" />
        @endif
    </section>
@endsection
