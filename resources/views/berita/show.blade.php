@extends('layouts.app')

@section('title', $berita['judul'] . ' — Pusat Karier & Alumni Nusantara')
@section('meta_description', \Illuminate\Support\Str::limit($berita['ringkasan'], 155))

@section('content')
    <div class="shell pt-10 lg:pt-16">
        <a href="{{ route('berita.index') }}" class="link-more">
            <span class="material-symbols-outlined text-lg" aria-hidden="true">arrow_back</span>
            <span>Kembali ke daftar berita</span>
        </a>

        <header class="mx-auto mt-gutter-lg flex max-w-3xl flex-col gap-gutter-md">
            <span class="eyebrow">{{ $berita['kategori'] }}</span>
            <h1 class="font-headline text-display-md-mobile text-on-surface text-balance sm:text-display-md">
                {{ $berita['judul'] }}
            </h1>
            <div class="flex flex-wrap items-center gap-x-gutter-sm gap-y-gutter-xs font-body text-body-sm text-on-surface-variant">
                <time datetime="{{ $berita['tanggal'] }}" class="tabular-nums">{{ \App\Support\Tanggal::panjang($berita['tanggal']) }}</time>
                <span aria-hidden="true">·</span>
                <span>{{ $berita['penulis'] }}</span>
                <span aria-hidden="true">·</span>
                <span>{{ $berita['menit_baca'] }} menit baca</span>
            </div>
        </header>

        <figure class="mx-auto mt-gutter-xl max-w-5xl overflow-hidden rounded-md border border-outline-variant bg-surface-container">
            <div class="aspect-[16/9]">
                <img src="{{ asset($berita['gambar']) }}" alt="{{ $berita['gambar_alt'] }}" class="h-full w-full object-cover">
            </div>
        </figure>
    </div>

    <article class="mx-auto mt-gutter-xl w-full max-w-3xl px-5 sm:px-8">
        <div class="flex flex-col gap-gutter-lg">
            @foreach ($berita['isi'] as $paragraf)
                <p class="font-body text-body-lg leading-relaxed text-on-surface text-pretty">{{ $paragraf }}</p>
            @endforeach
        </div>

        <div class="mt-gutter-xl flex flex-col gap-gutter-md border-t border-outline-variant pt-gutter-lg sm:flex-row sm:items-center sm:justify-between">
            <p class="font-body text-body-sm text-on-surface-variant">
                Ditulis oleh {{ $berita['penulis'] }} · Kategori {{ $berita['kategori'] }}
            </p>
            <a href="{{ route('berita.index') }}" class="link-more">
                <span>Kembali ke daftar berita</span>
                <span class="material-symbols-outlined text-lg" aria-hidden="true">arrow_forward</span>
            </a>
        </div>
    </article>

    @if (count($terkait) > 0)
        <section class="shell mt-gutter-xl border-t border-outline-variant pb-section pt-gutter-xl" aria-labelledby="judul-terkait">
            <div class="mb-gutter-lg flex flex-col gap-gutter-xs">
                <span class="eyebrow">Lanjut Membaca</span>
                <h2 id="judul-terkait" class="font-headline text-headline-lg-mobile text-on-surface sm:text-headline-lg">Bacaan Terkait</h2>
            </div>

            <div class="grid grid-cols-1 gap-gutter-lg md:grid-cols-3">
                @foreach ($terkait as $item)
                    <x-card-berita :berita="$item" varian="terkait" />
                @endforeach
            </div>
        </section>
    @endif
@endsection
