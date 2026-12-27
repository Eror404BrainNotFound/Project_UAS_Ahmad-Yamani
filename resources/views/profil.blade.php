@extends('layouts.app')

@section('title', 'Profil & Visi-Misi — Pusat Karier & Alumni Nusantara')
@section('meta_description', 'Visi, misi, dan profil Pusat Karier dan Alumni Nusantara.')

@section('content')
    <div class="shell py-12 lg:py-section">
        <header class="flex max-w-3xl flex-col gap-gutter-md border-b border-outline-variant pb-gutter-xl">
            <span class="eyebrow">Profil Kelembagaan</span>
            <h1 class="font-headline text-display-md-mobile text-on-surface text-balance sm:text-display-md">
                Mengenal Pusat Karier &amp; Alumni Nusantara
            </h1>
            <p class="font-body text-body-lg text-on-surface-variant text-pretty">
                {{ $pengantar }}
            </p>
        </header>

        <section class="grid grid-cols-1 items-start gap-gutter-xl pt-gutter-xl lg:grid-cols-12" aria-labelledby="judul-visi-misi">
            <div class="lg:col-span-5 lg:sticky lg:top-28">
                <div class="flex flex-col gap-gutter-md rounded-lg bg-primary p-gutter-lg text-on-primary sm:p-gutter-xl">
                    <span class="font-body text-label-md uppercase tracking-widest text-on-primary/70">Visi</span>
                    <span class="font-headline text-display-md leading-none text-on-primary/40" aria-hidden="true">“</span>
                    <blockquote class="font-headline text-headline-sm text-pretty sm:text-headline-md">
                        {{ $visi }}
                    </blockquote>
                    <div class="mt-gutter-sm flex items-center gap-gutter-sm border-t border-on-primary/20 pt-gutter-md">
                        <span class="material-symbols-outlined text-xl" aria-hidden="true">spa</span>
                        <span class="font-body text-label-md uppercase tracking-widest text-on-primary/70">Pusat Karier &amp; Alumni Nusantara</span>
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-gutter-lg lg:col-span-7">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="eyebrow">Langkah Kami</span>
                    <h2 id="judul-visi-misi" class="font-headline text-headline-lg-mobile text-on-surface sm:text-headline-lg">Misi Kami</h2>
                </div>

                <ol class="divide-y divide-outline-variant border-y border-outline-variant">
                    @foreach ($misi as $item)
                        <li class="flex items-start gap-gutter-md py-gutter-lg">
                            <span class="w-10 shrink-0 font-headline text-headline-md leading-none text-accent tabular-nums" aria-hidden="true">
                                {{ sprintf('%02d', $loop->iteration) }}
                            </span>
                            <p class="font-body text-body-lg text-on-surface text-pretty">
                                {{ $item }}
                            </p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        <section class="mt-gutter-xl border-t border-outline-variant pt-gutter-xl" aria-label="Sekilas capaian">
            <div class="grid grid-cols-1 gap-gutter-lg sm:grid-cols-3">
                @foreach ($sasaran as $item)
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-headline text-headline-lg text-primary tabular-nums sm:text-display-md-mobile">{{ $item['angka'] }}</span>
                        <span class="font-body text-body-sm text-on-surface-variant">{{ $item['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
@endsection
