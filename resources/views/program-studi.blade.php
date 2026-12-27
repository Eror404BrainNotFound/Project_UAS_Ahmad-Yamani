@extends('layouts.app')

@section('title', 'Program Studi — Pusat Karier & Alumni Nusantara')
@section('meta_description', 'Program studi dan prospek karier lulusan Nusantara.')

@section('content')
    <div class="shell py-12 lg:pt-section">
        <header class="flex max-w-3xl flex-col gap-gutter-md border-b border-outline-variant pb-gutter-xl">
            <span class="eyebrow">Peta Keahlian</span>
            <h1 class="font-headline text-display-md-mobile text-on-surface text-balance sm:text-display-md">
                Program Studi &amp; Prospek Karier
            </h1>
            <p class="font-body text-body-lg text-on-surface-variant text-pretty">
                Kenali kompetensi lulusan dan sebaran peluang karier dari setiap program studi di Nusantara.
            </p>
        </header>
    </div>

    <section class="shell pb-section" aria-label="Daftar program studi">
        <div class="divide-y divide-outline-variant border-b border-outline-variant">
            @foreach ($programStudi as $prodi)
                <article class="grid grid-cols-1 gap-gutter-lg py-gutter-xl lg:grid-cols-12">
                    <div class="flex flex-col gap-gutter-sm lg:col-span-4">
                        <div class="flex items-center gap-gutter-sm">
                            <span class="font-headline text-headline-md leading-none text-accent tabular-nums" aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span>
                            <span class="inline-flex items-center rounded-full bg-primary-container px-3 py-1 text-label-sm text-on-primary-container">Jenjang {{ $prodi['jenjang'] }}</span>
                        </div>
                        <h2 class="font-headline text-headline-sm text-on-surface sm:text-headline-md">{{ $prodi['nama'] }}</h2>
                        <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $prodi['deskripsi'] }}</p>
                    </div>

                    <div class="flex flex-col gap-gutter-lg lg:col-span-8">
                        <div>
                            <h3 class="font-body text-label-md uppercase tracking-widest text-on-surface-variant">Prospek Karier</h3>
                            <ul class="mt-gutter-sm grid grid-cols-1 gap-gutter-sm sm:grid-cols-2">
                                @foreach ($prodi['prospek'] as $prospek)
                                    <li class="flex items-start gap-gutter-sm font-body text-body-md text-on-surface">
                                        <span class="material-symbols-outlined mt-0.5 text-base text-primary" aria-hidden="true">arrow_outward</span>
                                        <span>{{ $prospek }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="flex flex-wrap items-center gap-x-gutter-md gap-y-gutter-sm rounded border border-outline-variant bg-surface-container-low px-gutter-md py-gutter-sm">
                            <span class="font-headline text-headline-sm text-primary tabular-nums">{{ $prodi['terserap'] }}</span>
                            <span class="font-body text-body-sm text-on-surface-variant">lulusan terserap dalam 6 bulan</span>
                            <span class="hidden h-4 w-px bg-outline-variant sm:block" aria-hidden="true"></span>
                            <span class="font-body text-label-md text-on-surface tabular-nums">{{ $prodi['mitra'] }}</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endsection
