@extends('layouts.app')

@section('title', 'Fasilitas — Pusat Karier & Alumni Nusantara')
@section('meta_description', 'Fasilitas dan ruang layanan Pusat Karier dan Alumni Nusantara.')

@section('content')
    <div class="shell py-12 lg:pt-section">
        <header class="flex max-w-3xl flex-col gap-gutter-md border-b border-outline-variant pb-gutter-xl">
            <span class="eyebrow">Ruang &amp; Layanan</span>
            <h1 class="font-headline text-display-md-mobile text-on-surface text-balance sm:text-display-md">
                Fasilitas Pusat Karier
            </h1>
            <p class="font-body text-body-lg text-on-surface-variant text-pretty">
                Ruang yang dirancang tenang dan profesional untuk mendukung konseling, wawancara kerja, dan kegiatan karier bersama mitra industri.
            </p>
        </header>
    </div>

    <section class="shell pb-section" aria-label="Daftar fasilitas">
        <div class="flex flex-col gap-gutter-xl">
            @foreach ($fasilitas as $item)
                <article class="grid grid-cols-1 items-center gap-gutter-lg lg:grid-cols-12 lg:gap-gutter-xl">
                    <figure class="lg:col-span-7 {{ $loop->even ? 'lg:order-2' : '' }}">
                        <div class="aspect-[4/3] overflow-hidden rounded-md border border-outline-variant bg-surface-container">
                            <img src="{{ asset($item['gambar']) }}" alt="{{ $item['gambar_alt'] }}" class="h-full w-full object-cover" loading="lazy">
                        </div>
                    </figure>

                    <div class="flex flex-col gap-gutter-sm lg:col-span-5 {{ $loop->even ? 'lg:order-1' : '' }}">
                        <span class="font-headline text-headline-md leading-none text-accent tabular-nums" aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span>
                        <h2 class="font-headline text-headline-sm text-on-surface sm:text-headline-md">{{ $item['nama'] }}</h2>
                        <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $item['deskripsi'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endsection
