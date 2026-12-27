@extends('layouts.app')

@section('title', 'Pengumuman — Pusat Karier & Alumni Nusantara')
@section('meta_description', 'Pengumuman resmi Pusat Karier dan Alumni Nusantara.')

@section('content')
    <div class="shell py-12 lg:py-section">
        <header class="flex max-w-3xl flex-col gap-gutter-md border-b border-outline-variant pb-gutter-xl">
            <span class="eyebrow">Agenda Resmi</span>
            <h1 class="font-headline text-display-md-mobile text-on-surface text-balance sm:text-display-md">
                Pengumuman Resmi
            </h1>
            <p class="font-body text-body-lg text-on-surface-variant text-pretty">
                Informasi terbaru seputar beasiswa, rekrutmen kampus, tracer study, dan layanan Pusat Karier dan Alumni Nusantara.
            </p>
        </header>

        <div class="mt-gutter-xl flex flex-col gap-gutter-lg">
            @forelse ($pengumuman as $item)
                <article class="grid grid-cols-1 gap-gutter-md border-b border-outline-variant pb-gutter-lg md:grid-cols-12 md:gap-gutter-lg">
                    <div class="flex flex-row flex-wrap items-center gap-gutter-sm md:col-span-3 md:flex-col md:items-start md:gap-gutter-sm">
                        <time datetime="{{ $item['tanggal'] }}" class="font-headline text-headline-sm text-accent tabular-nums">
                            {{ \App\Support\Tanggal::panjang($item['tanggal']) }}
                        </time>
                        <div class="flex flex-wrap items-center gap-gutter-sm">
                            <span class="inline-flex items-center rounded-full bg-primary-container px-3 py-1 text-label-sm text-on-primary-container">
                                {{ $item['kategori'] }}
                            </span>
                            @if ($item['penting'])
                                <span class="inline-flex items-center rounded-full bg-accent-container px-3 py-1 text-label-sm text-on-accent-container">
                                    Penting
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="flex flex-col gap-gutter-xs md:col-span-9">
                        <h2 class="font-headline text-headline-sm text-on-surface text-balance sm:text-headline-md">
                            {{ $item['judul'] }}
                        </h2>
                        <p class="max-w-prose font-body text-body-md text-on-surface-variant text-pretty">
                            {{ $item['ringkasan'] }}
                        </p>
                    </div>
                </article>
            @empty
                <div class="flex flex-col items-center gap-gutter-md rounded-md border border-outline-variant bg-surface-container-low px-gutter-lg py-gutter-xl text-center">
                    <span class="material-symbols-outlined text-4xl text-on-surface-variant" aria-hidden="true">campaign</span>
                    <p class="font-body text-body-md text-on-surface-variant">Belum ada pengumuman terbaru saat ini.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection
