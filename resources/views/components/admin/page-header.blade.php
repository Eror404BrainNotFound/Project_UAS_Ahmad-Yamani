@props(['label', 'judul', 'deskripsi' => null])

<div class="flex flex-col gap-gutter-md border-b border-outline-variant pb-gutter-lg sm:flex-row sm:items-end sm:justify-between">
    <div class="flex min-w-0 flex-col gap-1">
        <span class="eyebrow">{{ $label }}</span>
        <h1 class="font-headline text-headline-lg-mobile text-on-surface sm:text-headline-lg">{{ $judul }}</h1>
        @if ($deskripsi)
            <p class="font-body text-body-md text-on-surface-variant">{{ $deskripsi }}</p>
        @endif
    </div>
    @if (isset($aksi))
        <div class="shrink-0">
            {{ $aksi }}
        </div>
    @endif
</div>
