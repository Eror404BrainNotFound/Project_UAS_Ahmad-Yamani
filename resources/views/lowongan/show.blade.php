@extends('layouts.app')

@section('title', $lowongan['judul'] . ' — Pusat Karier & Alumni Nusantara')
@section('meta_description', \Illuminate\Support\Str::limit($lowongan['judul'] . ' di ' . $lowongan['perusahaan'] . ', ' . $lowongan['lokasi'], 155))

@section('content')
    @php
        $segera = \App\Support\Tanggal::segeraDitutup($lowongan['batas_lamaran']);
        $sisaHari = \App\Support\Tanggal::sisaHari($lowongan['batas_lamaran']);
        $paragrafDeskripsi = array_filter(preg_split('/\R{2,}/', trim($lowongan['deskripsi'])));
    @endphp

    <div class="shell pt-10 lg:pt-16">
        <a href="{{ route('lowongan.index') }}" class="link-more">
            <span class="material-symbols-outlined text-lg" aria-hidden="true">arrow_back</span>
            <span>Kembali ke daftar lowongan</span>
        </a>

        <header class="mt-gutter-lg flex max-w-4xl flex-col gap-gutter-md">
            <div class="flex flex-wrap items-center gap-gutter-sm">
                <x-badge-jenis :jenis="$lowongan['jenis']" :segera="$segera" />
            </div>
            <h1 class="font-headline text-display-md-mobile text-on-surface text-balance sm:text-display-md">
                {{ $lowongan['judul'] }}
            </h1>
            <div class="flex flex-wrap items-center gap-x-gutter-md gap-y-gutter-xs font-body text-body-md text-on-surface-variant">
                <span class="inline-flex items-center gap-gutter-xs">
                    <span class="material-symbols-outlined text-base" aria-hidden="true">business_center</span>
                    {{ $lowongan['perusahaan'] }}
                </span>
                <span class="inline-flex items-center gap-gutter-xs">
                    <span class="material-symbols-outlined text-base" aria-hidden="true">location_on</span>
                    {{ $lowongan['lokasi'] }}
                </span>
            </div>
        </header>
    </div>

    <div class="shell grid grid-cols-1 items-start gap-gutter-xl pb-section pt-gutter-xl lg:grid-cols-12">
        <article class="flex flex-col gap-gutter-lg lg:col-span-8">
            <h2 class="font-headline text-headline-md text-on-surface">Tentang Peran Ini</h2>
            <div class="flex flex-col gap-gutter-lg">
                @foreach ($paragrafDeskripsi as $paragraf)
                    <p class="font-body text-body-lg leading-relaxed text-on-surface-variant text-pretty">{{ $paragraf }}</p>
                @endforeach
            </div>
        </article>

        <aside class="flex flex-col gap-gutter-lg rounded-md border border-outline-variant bg-surface-container-low p-gutter-lg lg:sticky lg:top-28 lg:col-span-4">
            <div class="flex items-center gap-gutter-md">
                @if (! empty($lowongan['logo']))
                    <img src="{{ asset($lowongan['logo']) }}" alt="Logo {{ $lowongan['perusahaan'] }}" class="h-14 w-14 shrink-0 rounded-full border border-outline-variant object-cover">
                @else
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full border border-outline-variant bg-primary font-headline text-headline-sm text-on-primary" aria-hidden="true">
                        {{ mb_substr($lowongan['perusahaan'], 0, 1) }}
                    </span>
                @endif
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-body text-label-md uppercase text-on-surface-variant">Mitra Perusahaan</span>
                    <p class="font-body text-title-md text-on-surface">{{ $lowongan['perusahaan'] }}</p>
                </div>
            </div>

            <dl class="divide-y divide-outline-variant border-y border-outline-variant">
                <div class="flex items-start justify-between gap-gutter-md py-gutter-sm">
                    <dt class="font-body text-label-md uppercase text-on-surface-variant">Lokasi</dt>
                    <dd class="text-right font-body text-body-md text-on-surface">{{ $lowongan['lokasi'] }}</dd>
                </div>
                <div class="flex items-start justify-between gap-gutter-md py-gutter-sm">
                    <dt class="font-body text-label-md uppercase text-on-surface-variant">Jenis</dt>
                    <dd class="text-right font-body text-body-md text-on-surface">{{ $lowongan['jenis'] }}</dd>
                </div>
                <div class="flex items-start justify-between gap-gutter-md py-gutter-sm">
                    <dt class="font-body text-label-md uppercase text-on-surface-variant">Batas Lamaran</dt>
                    <dd class="text-right">
                        <time datetime="{{ $lowongan['batas_lamaran'] }}" class="block font-body text-body-md text-on-surface tabular-nums">
                            {{ \App\Support\Tanggal::panjang($lowongan['batas_lamaran']) }}
                        </time>
                        <span class="font-body text-body-sm tabular-nums {{ $segera ? 'text-accent' : 'text-on-surface-variant' }}">
                            {{ $sisaHari === 0 ? 'Batas hari ini' : 'Tersisa ' . $sisaHari . ' hari' }}
                        </span>
                    </dd>
                </div>
            </dl>

            @if (! empty($lowongan['tautan_lamar']))
                <div class="flex flex-col gap-gutter-sm">
                    <a
                        href="{{ $lowongan['tautan_lamar'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn-accent w-full"
                    >
                        <span>Lamar Sekarang</span>
                        <span class="material-symbols-outlined text-lg" aria-hidden="true">open_in_new</span>
                    </a>
                    <p class="text-center font-body text-body-sm text-on-surface-variant">
                        Lamaran diproses di situs resmi mitra perusahaan.
                    </p>
                </div>
            @endif

            <a href="{{ route('lowongan.index') }}" class="btn-outline w-full">
                <span class="material-symbols-outlined text-lg" aria-hidden="true">arrow_back</span>
                <span>Daftar Lowongan</span>
            </a>
        </aside>
    </div>

    @if (count($lainnya) > 0)
        <section class="border-t border-outline-variant bg-surface-container-low py-section" aria-labelledby="judul-lowongan-lainnya">
            <div class="shell">
                <div class="mb-gutter-lg flex flex-col gap-gutter-xs">
                    <span class="eyebrow">Peluang Lainnya</span>
                    <h2 id="judul-lowongan-lainnya" class="font-headline text-headline-lg-mobile text-on-surface sm:text-headline-lg">Lowongan Aktif Lainnya</h2>
                </div>

                <div class="divide-y divide-outline-variant border-y border-outline-variant">
                    @foreach ($lainnya as $item)
                        <a
                            href="{{ route('lowongan.show', $item['slug']) }}"
                            class="group -mx-gutter-md flex flex-col justify-between gap-gutter-sm rounded px-gutter-md py-gutter-lg transition-colors duration-state-change ease-state-change hover:bg-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary sm:flex-row sm:items-center"
                        >
                            <div class="flex flex-col gap-gutter-xs">
                                <h3 class="font-body text-title-lg text-on-surface transition-colors group-hover:text-primary">{{ $item['judul'] }}</h3>
                                <p class="font-body text-body-sm text-on-surface-variant">{{ $item['perusahaan'] }} · {{ $item['lokasi'] }}</p>
                            </div>
                            <div class="flex shrink-0 items-center gap-gutter-md">
                                <x-badge-jenis :jenis="$item['jenis']" :segera="\App\Support\Tanggal::segeraDitutup($item['batas_lamaran'])" />
                                <span class="material-symbols-outlined text-primary" aria-hidden="true">arrow_forward</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
