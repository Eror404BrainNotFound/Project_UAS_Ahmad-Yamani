@extends('layouts.app')

@section('title', 'Beranda — Pusat Karier & Alumni Nusantara')
@section('meta_description', 'Portal resmi Pusat Karier dan Alumni Nusantara: lowongan kerja terkurasi, berita karier, pengumuman, dan direktori alumni.')

@section('content')
    {{-- 1. Hero terbelah dua --}}
    <section class="shell grid grid-cols-1 items-center gap-gutter-xl py-12 lg:grid-cols-12 lg:py-section">
        <div class="flex flex-col gap-gutter-lg lg:col-span-7 lg:pr-gutter-xl">
            <p class="eyebrow">Edisi Karier &amp; Jejaring 2026</p>
            <h1 class="font-headline text-display-lg-mobile text-on-surface text-balance sm:text-display-lg">
                Menjembatani Gagasan Kampus dengan Dunia Kerja Nyata.
            </h1>
            <p class="max-w-prose font-body text-body-lg text-on-surface-variant text-pretty">
                Temukan peluang karier terkurasi dari mitra industri terpercaya, bimbingan konselor profesional, dan jejaring ribuan alumni Nusantara di seluruh penjuru negeri.
            </p>

            <form action="{{ route('lowongan.index') }}" method="GET" class="mt-gutter-sm flex max-w-2xl flex-col items-stretch gap-gutter-sm rounded-md border border-outline-variant bg-surface-container-low p-gutter-sm sm:flex-row sm:items-center">
                <label class="relative flex flex-1 items-center rounded focus-within:ring-1 focus-within:ring-primary">
                    <span class="sr-only">Cari lowongan</span>
                    <span class="material-symbols-outlined pointer-events-none absolute left-3 text-lg text-on-surface-variant" aria-hidden="true">search</span>
                    <input
                        type="search"
                        name="q"
                        placeholder="Cari posisi, keahlian, atau nama perusahaan..."
                        class="w-full rounded border-0 bg-transparent py-2.5 pl-10 pr-gutter-md font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:outline-none focus:ring-0"
                    >
                </label>
                <button type="submit" class="btn-primary whitespace-nowrap">
                    Cari Lowongan
                </button>
            </form>

            <div class="flex flex-wrap items-center gap-x-gutter-lg gap-y-gutter-md pt-gutter-sm text-on-surface-variant sm:gap-x-gutter-xl">
                @foreach ($statistik as $item)
                    <div class="flex flex-col">
                        <span class="font-headline text-headline-md text-primary tabular-nums">{{ $item['angka'] }}</span>
                        <span class="font-body text-body-sm text-on-surface-variant">{{ $item['label'] }}</span>
                    </div>
                    @if (! $loop->last)
                        <span class="hidden h-10 w-px bg-outline-variant sm:block" aria-hidden="true"></span>
                    @endif
                @endforeach
            </div>
        </div>

        <div class="flex flex-col items-center lg:col-span-5">
            <div class="relative w-full max-w-md" x-data="heroSlider({{ max(count($heroSlides), 1) }})">
                <div class="relative aspect-[3/4] overflow-hidden rounded-t-full border border-outline-variant bg-surface-container">
                    @foreach ($heroSlides as $i => $slide)
                        <div
                            class="absolute inset-0"
                            x-show="current === {{ $i }}"
                            @if ($i > 0) x-cloak @endif
                            x-transition:enter="transition duration-surface-enter ease-surface-enter"
                            x-transition:enter-start="opacity-0"
                            x-transition:enter-end="opacity-100"
                            x-transition:leave="transition duration-surface-exit ease-surface-exit"
                            x-transition:leave-start="opacity-100"
                            x-transition:leave-end="opacity-0"
                        >
                            <img
                                src="{{ $slide['gambar'] }}"
                                alt="{{ $slide['alt'] }}"
                                class="h-full w-full object-cover"
                                @if ($i === 0) loading="eager" @else loading="lazy" @endif
                            >
                        </div>
                    @endforeach
                </div>

                <div class="mt-gutter-md flex justify-center gap-gutter-sm" role="tablist" aria-label="Pilih foto hero">
                    @foreach ($heroSlides as $i => $slide)
                        <button
                            type="button"
                            role="tab"
                            x-bind:aria-selected="(current === {{ $i }}).toString()"
                            aria-label="Tampilkan foto {{ $i + 1 }}: {{ $slide['alt'] }}"
                            x-on:click="goTo({{ $i }})"
                            class="h-2 rounded-full transition-all duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                            x-bind:class="current === {{ $i }} ? 'w-6 bg-accent' : 'w-2 bg-outline-variant hover:bg-outline'"
                        ></button>
                    @endforeach
                </div>

                <div class="mt-gutter-sm flex items-center justify-between gap-gutter-md px-gutter-sm">
                    <div class="min-h-[40px]" aria-live="polite">
                        @foreach ($heroSlides as $i => $slide)
                            <p x-show="current === {{ $i }}" @if ($i > 0) x-cloak @endif class="font-body text-body-sm text-on-surface-variant">
                                {{ $slide['caption'] }}
                            </p>
                        @endforeach
                    </div>
                    <div class="flex shrink-0 items-center gap-gutter-sm">
                        <button type="button" class="btn-icon" x-on:click="prev()" aria-label="Foto sebelumnya">
                            <span class="material-symbols-outlined text-lg" aria-hidden="true">arrow_back</span>
                        </button>
                        <button type="button" class="btn-icon" x-on:click="next()" aria-label="Foto berikutnya">
                            <span class="material-symbols-outlined text-lg" aria-hidden="true">arrow_forward</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Sambutan pimpinan --}}
    @if ($sambutan)
    <section class="border-y border-outline-variant bg-surface-container py-section">
        <div class="mx-auto grid w-full max-w-5xl grid-cols-1 items-center gap-gutter-xl px-5 sm:px-8 lg:px-page-margin md:grid-cols-12">
            <div class="flex flex-col items-center gap-gutter-md md:col-span-4 md:items-start">
                <div class="h-40 w-40 overflow-hidden rounded-full border border-outline-variant bg-surface-container-low sm:h-48 sm:w-48">
                    <img src="{{ $sambutan['foto'] }}" alt="{{ $sambutan['nama'] }}" class="h-full w-full object-cover">
                </div>
                <div class="text-center md:text-left">
                    <p class="font-body text-title-md text-on-surface">{{ $sambutan['nama'] }}</p>
                    <p class="font-body text-body-sm text-on-surface-variant">{{ $sambutan['jabatan'] }}</p>
                </div>
            </div>
            <div class="flex flex-col gap-gutter-md md:col-span-8">
                <span class="font-headline text-display-md leading-none text-accent" aria-hidden="true">“</span>
                <blockquote class="font-headline text-headline-sm text-on-surface text-pretty sm:text-headline-md">
                    {{ $sambutan['kutipan'] }}
                </blockquote>
                <p class="max-w-prose font-body text-body-md text-on-surface-variant">
                    {{ $sambutan['paragraf'] }}
                </p>
            </div>
        </div>
    </section>
    @endif

    {{-- 3. Lowongan terbaru --}}
    <section class="shell py-section">
        <x-judul-bagian
            label="Peluang Terkurasi"
            judul="Lowongan Terbaru"
            tautan-teks="Jelajahi semua lowongan"
            :tautan-url="route('lowongan.index')"
        />

        <div class="divide-y divide-outline-variant">
            @forelse ($lowonganTerbaru as $item)
                <a
                    href="{{ route('lowongan.show', $item['slug']) }}"
                    class="group -mx-gutter-md grid grid-cols-1 items-center gap-gutter-sm rounded px-gutter-md py-gutter-lg transition-colors duration-state-change ease-state-change hover:bg-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary md:grid-cols-12 md:gap-gutter-md"
                >
                    <div class="flex flex-col gap-gutter-xs md:col-span-5">
                        <h3 class="font-body text-title-lg text-on-surface transition-colors group-hover:text-primary">{{ $item['judul'] }}</h3>
                        <p class="font-body text-body-sm text-on-surface-variant">{{ $item['perusahaan'] }}</p>
                    </div>
                    <div class="flex items-center gap-gutter-xs text-on-surface-variant md:col-span-3">
                        <span class="material-symbols-outlined text-base" aria-hidden="true">location_on</span>
                        <span class="font-body text-body-md">{{ $item['lokasi'] }}</span>
                    </div>
                    <div class="flex flex-wrap items-center gap-gutter-xs md:col-span-2">
                        <x-badge-jenis :jenis="$item['jenis']" :segera="\App\Support\Tanggal::segeraDitutup($item['batas_lamaran'])" />
                    </div>
                    <div class="flex items-center justify-between gap-gutter-sm text-on-surface-variant md:col-span-2 md:justify-end">
                        <span class="font-body text-body-sm tabular-nums">Tutup {{ \App\Support\Tanggal::singkat($item['batas_lamaran']) }}</span>
                        <span class="material-symbols-outlined text-lg text-primary" aria-hidden="true">arrow_outward</span>
                    </div>
                </a>
            @empty
                <p class="py-gutter-lg font-body text-body-md text-on-surface-variant">Belum ada lowongan aktif saat ini. Silakan kunjungi kembali beberapa waktu lagi.</p>
            @endforelse
        </div>
    </section>

    {{-- 4. Berita & pengumuman --}}
    <section class="shell pb-section">
        <div class="grid grid-cols-1 items-start gap-gutter-xl lg:grid-cols-12">
            <div class="flex flex-col gap-gutter-xl lg:col-span-8">
                <x-judul-bagian
                    label="Majalah & Liputan"
                    judul="Warta Karier Nusantara"
                    tautan-teks="Baca semua berita"
                    :tautan-url="route('berita.index')"
                />

                @if ($beritaUtama)
                    <x-card-berita :berita="$beritaUtama" varian="utama" />
                @else
                    <p class="font-body text-body-md text-on-surface-variant">Belum ada berita terbaru saat ini.</p>
                @endif

                <div class="grid grid-cols-1 gap-gutter-lg border-t border-outline-variant pt-gutter-lg md:grid-cols-2">
                    @foreach ($beritaPendamping as $item)
                        <x-card-berita :berita="$item" varian="pendamping" />
                    @endforeach
                </div>
            </div>

            <aside class="flex flex-col gap-gutter-lg rounded-md border border-outline-variant bg-surface-container-low p-gutter-lg lg:col-span-4">
                <div class="flex flex-col gap-gutter-xs border-b border-outline-variant pb-gutter-md">
                    <span class="eyebrow">Agenda Resmi</span>
                    <h2 class="font-headline text-headline-md text-on-surface">Pengumuman Terkini</h2>
                </div>

                <ol class="relative ml-2 flex flex-col gap-gutter-xl border-l border-outline-variant pl-gutter-lg">
                    @forelse ($pengumuman as $i => $info)
                        @php
                            $warnaTanggal = match ($i) {
                                0 => 'text-accent',
                                1 => 'text-primary',
                                default => 'text-on-surface-variant',
                            };
                            $warnaTitik = match ($i) {
                                0 => 'bg-accent',
                                1 => 'bg-primary',
                                default => 'bg-outline',
                            };
                        @endphp
                        <li class="relative">
                            <span class="absolute -left-[29px] top-1.5 h-3 w-3 rounded-full border-2 border-surface {{ $warnaTitik }}" aria-hidden="true"></span>
                            <time datetime="{{ $info['tanggal'] }}" class="font-body text-label-md tabular-nums {{ $warnaTanggal }}">{{ \App\Support\Tanggal::panjang($info['tanggal']) }}</time>
                            <h3 class="mt-1 font-body text-title-md text-on-surface">{{ $info['judul'] }}</h3>
                            <p class="mt-1 font-body text-body-sm text-on-surface-variant">{{ $info['ringkasan'] }}</p>
                        </li>
                    @empty
                        <li class="font-body text-body-sm text-on-surface-variant">Belum ada pengumuman terbaru.</li>
                    @endforelse
                </ol>

                <a href="{{ route('pengumuman.index') }}" class="link-more">
                    <span>Lihat semua pengumuman</span>
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">arrow_forward</span>
                </a>
            </aside>
        </div>
    </section>

    {{-- 5. Visi & misi ringkas --}}
    <section class="border-y border-outline-variant bg-surface-container-low py-section">
        <div class="shell flex flex-col gap-gutter-xl">
            <x-judul-bagian
                label="Arah Kelembagaan"
                judul="Visi & Misi Kami"
                tautan-teks="Kenali profil lengkap kami"
                :tautan-url="route('profil')"
            />

            <div class="grid grid-cols-1 items-stretch gap-gutter-lg md:grid-cols-{{ count($visiMisi) > 2 ? 3 : max(count($visiMisi), 1) }}">
                @foreach ($visiMisi as $item)
                    <div class="flex h-full flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface p-gutter-lg">
                        <span class="font-headline text-display-md-mobile leading-none tabular-nums sm:text-display-md {{ $loop->even ? 'text-accent' : 'text-primary' }}">{{ $item['nomor'] }}</span>
                        <div class="flex flex-col gap-gutter-xs">
                            <h3 class="font-body text-title-lg text-on-surface">{{ $item['judul'] }}</h3>
                            <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $item['deskripsi'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. Program studi --}}
    <section class="shell py-section">
        <div class="grid grid-cols-1 items-start gap-gutter-xl lg:grid-cols-12">
            <div class="flex flex-col gap-gutter-sm lg:col-span-4">
                <span class="eyebrow">Peta Keahlian</span>
                <h2 class="font-headline text-headline-lg-mobile text-on-surface sm:text-headline-lg">Program Studi &amp; Prospek Karier</h2>
                <p class="font-body text-body-md text-on-surface-variant text-pretty">
                    Pilih program studi untuk melihat profil kompetensi lulusan dan sebaran mitra industri terkait.
                </p>
                <a href="{{ route('program-studi') }}" class="link-more mt-gutter-xs">
                    <span>Lihat semua program studi</span>
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="divide-y divide-outline-variant border-y border-outline-variant lg:col-span-8">
                @foreach ($programStudi as $prodi)
                    <details class="group py-gutter-md" @if ($loop->first) open @endif>
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-gutter-md py-2 [&::-webkit-details-marker]:hidden">
                            <span class="font-headline text-headline-sm text-on-surface transition-colors group-hover:text-primary">{{ $prodi['nama'] }}</span>
                            <span class="material-symbols-outlined shrink-0 text-on-surface-variant transition-transform duration-state-change group-open:rotate-180" aria-hidden="true">expand_more</span>
                        </summary>
                        <div class="flex flex-col gap-gutter-sm pb-gutter-md pt-gutter-sm">
                            <p class="font-body text-body-md text-on-surface-variant">{{ $prodi['deskripsi'] }}</p>
                            <div class="flex flex-wrap items-center gap-gutter-md text-primary">
                                <span class="font-body text-label-md tabular-nums">{{ $prodi['terserap'] }}</span>
                                <span class="text-on-surface-variant" aria-hidden="true">·</span>
                                <span class="font-body text-label-md tabular-nums">{{ $prodi['mitra'] }}</span>
                            </div>
                        </div>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 7. Fasilitas --}}
    <section class="border-y border-outline-variant bg-surface-container py-section">
        <div class="shell">
            <div class="mb-gutter-xl flex flex-col justify-between gap-gutter-md sm:flex-row sm:items-end">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="eyebrow">Ruang &amp; Layanan</span>
                    <h2 class="font-headline text-headline-lg-mobile text-on-surface sm:text-headline-lg">Fasilitas Pusat Karier</h2>
                </div>
                <a href="{{ route('fasilitas') }}" class="link-more shrink-0">
                    <span>Lihat semua fasilitas</span>
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 gap-gutter-lg md:grid-cols-3">
                @foreach ($fasilitas as $item)
                    <figure class="flex flex-col gap-gutter-sm">
                        <div class="aspect-[4/3] overflow-hidden rounded-md border border-outline-variant bg-surface-container-low">
                            <img src="{{ $item['gambar'] }}" alt="{{ $item['gambar_alt'] }}" class="h-full w-full object-cover" loading="lazy">
                        </div>
                        <figcaption class="flex flex-col gap-gutter-xs pt-gutter-xs">
                            <span class="font-body text-title-md text-on-surface">{{ $item['nama'] }}</span>
                            <span class="font-body text-body-sm text-on-surface-variant">{{ $item['deskripsi'] }}</span>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 8. Testimoni alumni --}}
    <section class="shell py-section">
        <div class="mb-gutter-xl flex flex-col gap-gutter-xs">
            <span class="eyebrow">Suara Alumni</span>
            <h2 class="font-headline text-headline-lg-mobile text-on-surface sm:text-headline-lg">Cerita Perjalanan Mereka</h2>
        </div>

        <div class="grid grid-cols-1 gap-gutter-xl md:grid-cols-2">
            @foreach ($testimoni as $item)
                <article class="flex flex-col justify-between gap-gutter-lg rounded-md border border-outline-variant bg-surface-container-low p-gutter-lg sm:p-gutter-xl">
                    <p class="font-headline text-headline-sm text-on-surface text-pretty">
                        “{{ $item['kutipan'] }}”
                    </p>
                    <div class="flex items-center gap-gutter-md border-t border-outline-variant pt-gutter-md">
                        <img src="{{ $item['foto'] }}" alt="{{ $item['nama'] }}" class="h-14 w-14 rounded-full border border-outline-variant object-cover" loading="lazy">
                        <div>
                            <p class="font-body text-title-md text-on-surface">{{ $item['nama'] }}</p>
                            <p class="font-body text-body-sm text-on-surface-variant">{{ $item['keterangan'] }}</p>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endsection
