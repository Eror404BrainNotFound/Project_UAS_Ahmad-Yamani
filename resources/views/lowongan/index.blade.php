@extends('layouts.app')

@section('title', 'Lowongan Kerja & Magang — Pusat Karier & Alumni Nusantara')
@section('meta_description', 'Daftar lowongan kerja dan magang terkurasi untuk mahasiswa dan alumni Nusantara.')

@section('content')
    <div class="shell pt-12 lg:pt-section">
        <header class="flex max-w-3xl flex-col gap-gutter-md border-b border-outline-variant pb-gutter-xl">
            <span class="eyebrow">Bursa Kerja Nusantara</span>
            <h1 class="font-headline text-display-md-mobile text-on-surface text-balance sm:text-display-md">
                Daftar Lowongan Kerja &amp; Magang
            </h1>
            <p class="font-body text-body-lg text-on-surface-variant text-pretty">
                Peluang terkurasi dari mitra industri terpercaya untuk mahasiswa dan alumni.
            </p>
        </header>
    </div>

    <div class="shell pb-section pt-gutter-xl">
        <form method="GET" action="{{ route('lowongan.index') }}" class="grid grid-cols-1 items-start gap-gutter-xl lg:grid-cols-12">
            <aside class="flex flex-col gap-gutter-lg rounded-md border border-outline-variant bg-surface-container-low p-gutter-lg lg:sticky lg:top-28 lg:col-span-3">
                <div class="flex items-center justify-between gap-gutter-sm border-b border-outline-variant pb-gutter-sm">
                    <h2 class="font-body text-title-md text-on-surface">Saring Lowongan</h2>
                    @if ($q !== '' || $jenis !== '')
                        <a href="{{ route('lowongan.index') }}" class="font-body text-label-md text-accent hover:underline">Atur ulang</a>
                    @endif
                </div>

                <fieldset class="flex flex-col gap-gutter-sm">
                    <legend class="mb-gutter-sm font-body text-label-md uppercase text-on-surface">Tipe Pekerjaan</legend>

                    <label class="flex cursor-pointer items-center gap-gutter-sm">
                        <input type="radio" name="jenis" value="" @checked($jenis === '') class="h-4 w-4 accent-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                        <span class="font-body text-body-md text-on-surface">Semua Jenis ({{ $totalAktif }})</span>
                    </label>

                    @foreach ($jenisTersedia as $opsi)
                        <label class="flex cursor-pointer items-center gap-gutter-sm">
                            <input type="radio" name="jenis" value="{{ $opsi }}" @checked($jenis === $opsi) class="h-4 w-4 accent-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                            <span class="font-body text-body-md text-on-surface">{{ $opsi }} ({{ $jumlahPerJenis[$opsi] ?? 0 }})</span>
                        </label>
                    @endforeach
                </fieldset>

                <button type="submit" class="btn-primary w-full">Terapkan Filter</button>

                <p class="font-body text-body-sm text-on-surface-variant">
                    Lowongan yang telah melewati batas lamaran otomatis tidak ditampilkan.
                </p>
            </aside>

            <div class="flex flex-col gap-gutter-lg lg:col-span-9">
                <div class="flex flex-col gap-gutter-md sm:flex-row sm:items-center sm:justify-between">
                    <label class="relative flex w-full max-w-md items-center">
                        <span class="sr-only">Cari posisi atau perusahaan</span>
                        <span class="material-symbols-outlined pointer-events-none absolute left-3 text-lg text-on-surface-variant" aria-hidden="true">search</span>
                        <input
                            type="search"
                            name="q"
                            value="{{ $q }}"
                            placeholder="Cari posisi atau perusahaan..."
                            class="field-icon"
                        >
                    </label>

                    <span class="shrink-0 font-body text-body-sm text-on-surface-variant tabular-nums">
                        @if ($lowongan->total() > 0)
                            Menampilkan {{ $lowongan->firstItem() }}–{{ $lowongan->lastItem() }} dari {{ $lowongan->total() }} lowongan
                        @else
                            0 lowongan ditemukan
                        @endif
                    </span>
                </div>

                @if ($lowongan->isEmpty())
                    <div class="flex flex-col items-center gap-gutter-md rounded-md border border-outline-variant bg-surface-container-low px-gutter-lg py-gutter-xl text-center">
                        <span class="material-symbols-outlined text-4xl text-on-surface-variant" aria-hidden="true">search_off</span>
                        <div class="flex flex-col gap-gutter-xs">
                            <h2 class="font-headline text-headline-sm text-on-surface">Lowongan tidak ditemukan</h2>
                            <p class="max-w-md font-body text-body-md text-on-surface-variant">
                                Belum ada lowongan aktif yang cocok dengan pencarian atau filter tersebut. Coba kata kunci atau jenis pekerjaan lain.
                            </p>
                        </div>
                        <a href="{{ route('lowongan.index') }}" class="btn-outline">Atur ulang filter</a>
                    </div>
                @else
                    <div class="divide-y divide-outline-variant border-y border-outline-variant">
                        @foreach ($lowongan as $item)
                            @php
                                $sisaHari = \App\Support\Tanggal::sisaHari($item['batas_lamaran']);
                                $segera = \App\Support\Tanggal::segeraDitutup($item['batas_lamaran']);
                            @endphp
                            <a
                                href="{{ route('lowongan.show', $item['slug']) }}"
                                class="group -mx-gutter-md flex flex-col justify-between gap-gutter-md rounded px-gutter-md py-gutter-lg transition-colors duration-state-change ease-state-change hover:bg-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary sm:flex-row sm:items-center"
                            >
                                <div class="flex flex-col gap-gutter-xs">
                                    <div class="flex flex-wrap items-center gap-gutter-sm">
                                        <h3 class="font-body text-title-lg text-on-surface transition-colors group-hover:text-primary">{{ $item['judul'] }}</h3>
                                        <x-badge-jenis :jenis="$item['jenis']" :segera="$segera" />
                                    </div>
                                    <p class="font-body text-body-md text-on-surface-variant">
                                        {{ $item['perusahaan'] }} · {{ $item['lokasi'] }}
                                    </p>
                                </div>

                                <div class="flex shrink-0 items-center gap-gutter-lg">
                                    <div class="text-left sm:text-right">
                                        <p class="font-body text-label-md text-on-surface tabular-nums">
                                            Batas {{ \App\Support\Tanggal::singkat($item['batas_lamaran']) }}
                                        </p>
                                        <p class="font-body text-body-sm tabular-nums {{ $segera ? 'text-accent' : 'text-on-surface-variant' }}">
                                            {{ $sisaHari === 0 ? 'Batas hari ini' : 'Tersisa ' . $sisaHari . ' hari' }}
                                        </p>
                                    </div>
                                    <span class="material-symbols-outlined text-primary" aria-hidden="true">arrow_forward</span>
                                </div>
                            </a>
                        @endforeach
                    </div>

                    <x-paginasi :paginator="$lowongan" />
                @endif
            </div>
        </form>
    </div>
@endsection
