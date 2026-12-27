@props([
    'berita',
    'varian' => 'daftar',
])

@php
    $url = route('berita.show', $berita['slug']);
    $tanggalPanjang = \App\Support\Tanggal::panjang($berita['tanggal']);
    $tanggalSingkat = \App\Support\Tanggal::singkat($berita['tanggal']);
@endphp

@if ($varian === 'utama')
    <article {{ $attributes->merge(['class' => 'group']) }}>
        <a href="{{ $url }}" class="flex flex-col gap-gutter-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-4 focus-visible:ring-offset-surface rounded-md">
            <div class="aspect-[16/9] overflow-hidden rounded-md border border-outline-variant bg-surface-container">
                <img src="{{ asset($berita['gambar']) }}" alt="{{ $berita['gambar_alt'] }}" class="h-full w-full object-cover transition-transform duration-surface-enter ease-surface-enter group-hover:scale-105" loading="eager">
            </div>
            <div class="flex flex-wrap items-center gap-gutter-sm">
                <span class="font-body text-label-md uppercase text-accent">{{ $berita['kategori'] }}</span>
                <span class="text-on-surface-variant" aria-hidden="true">·</span>
                <time datetime="{{ $berita['tanggal'] }}" class="font-body text-body-sm text-on-surface-variant tabular-nums">{{ $tanggalPanjang }}</time>
                <span class="text-on-surface-variant" aria-hidden="true">·</span>
                <span class="font-body text-body-sm text-on-surface-variant">{{ $berita['menit_baca'] }} menit baca</span>
            </div>
            <h3 class="font-headline text-headline-sm text-on-surface text-balance transition-colors duration-state-change group-hover:text-primary sm:text-headline-md">
                {{ $berita['judul'] }}
            </h3>
            <p class="max-w-prose font-body text-body-md text-on-surface-variant text-pretty">
                {{ $berita['ringkasan'] }}
            </p>
        </a>
    </article>
@elseif ($varian === 'pendamping' || $varian === 'terkait')
    @php
        $aspect = $varian === 'terkait' ? 'aspect-[4/3]' : 'aspect-[4/3]';
    @endphp
    <article {{ $attributes->merge(['class' => 'group']) }}>
        <a href="{{ $url }}" class="flex flex-col gap-gutter-sm rounded-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-4 focus-visible:ring-offset-surface">
            <div class="{{ $aspect }} overflow-hidden rounded border border-outline-variant bg-surface-container">
                <img src="{{ asset($berita['gambar']) }}" alt="{{ $berita['gambar_alt'] }}" class="h-full w-full object-cover transition-transform duration-surface-enter ease-surface-enter group-hover:scale-105" loading="lazy">
            </div>
            <span class="font-body text-label-sm uppercase {{ $varian === 'pendamping' ? 'text-primary' : 'text-accent' }}">{{ $berita['kategori'] }}</span>
            <h3 class="font-headline text-headline-sm text-on-surface text-balance transition-colors duration-state-change group-hover:text-primary">
                {{ $berita['judul'] }}
            </h3>
            @if ($varian === 'terkait')
                <p class="font-body text-body-sm text-on-surface-variant text-pretty">{{ $berita['ringkasan'] }}</p>
            @endif
            <span class="font-body text-body-sm text-on-surface-variant tabular-nums">
                <time datetime="{{ $berita['tanggal'] }}">{{ $tanggalSingkat }}</time> · {{ $berita['menit_baca'] }} menit baca
            </span>
        </a>
    </article>
@else
    <article {{ $attributes->merge(['class' => 'group border-b border-outline-variant last:border-b-0']) }}>
        <a href="{{ $url }}" class="grid grid-cols-1 gap-gutter-md rounded px-gutter-md py-gutter-lg transition-colors duration-state-change ease-state-change hover:bg-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary sm:-mx-gutter-md sm:grid-cols-12 sm:items-center">
            <div class="overflow-hidden rounded border border-outline-variant bg-surface-container sm:col-span-4">
                <div class="aspect-[4/3]">
                    <img src="{{ asset($berita['gambar']) }}" alt="{{ $berita['gambar_alt'] }}" class="h-full w-full object-cover transition-transform duration-surface-enter ease-surface-enter group-hover:scale-105" loading="lazy">
                </div>
            </div>
            <div class="flex flex-col gap-gutter-xs sm:col-span-8">
                <div class="flex flex-wrap items-center gap-gutter-sm">
                    <span class="font-body text-label-sm uppercase text-accent">{{ $berita['kategori'] }}</span>
                    <span class="text-on-surface-variant" aria-hidden="true">·</span>
                    <time datetime="{{ $berita['tanggal'] }}" class="font-body text-body-sm text-on-surface-variant tabular-nums">{{ $tanggalPanjang }}</time>
                    <span class="text-on-surface-variant" aria-hidden="true">·</span>
                    <span class="font-body text-body-sm text-on-surface-variant">{{ $berita['menit_baca'] }} menit baca</span>
                </div>
                <h3 class="font-headline text-headline-sm text-on-surface text-balance transition-colors duration-state-change group-hover:text-primary">
                    {{ $berita['judul'] }}
                </h3>
                <p class="font-body text-body-md text-on-surface-variant text-pretty">
                    {{ $berita['ringkasan'] }}
                </p>
                <span class="mt-gutter-xs inline-flex items-center gap-gutter-xs font-body text-label-md text-primary">
                    Baca selengkapnya
                    <span class="material-symbols-outlined text-base transition-transform duration-state-change group-hover:translate-x-1" aria-hidden="true">arrow_forward</span>
                </span>
            </div>
        </a>
    </article>
@endif
