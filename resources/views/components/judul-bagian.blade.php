@props([
    'label',
    'judul',
    'tautanTeks' => null,
    'tautanUrl' => null,
])

<div {{ $attributes->merge(['class' => 'flex flex-col gap-gutter-md border-b border-outline-variant pb-gutter-lg sm:flex-row sm:items-end sm:justify-between']) }}>
    <div class="flex flex-col gap-gutter-xs">
        <span class="eyebrow">{{ $label }}</span>
        <h2 class="font-headline text-headline-lg-mobile text-on-surface sm:text-headline-lg">{{ $judul }}</h2>
    </div>

    @if ($tautanTeks && $tautanUrl)
        <a href="{{ $tautanUrl }}" class="link-more shrink-0">
            <span>{{ $tautanTeks }}</span>
            <span class="material-symbols-outlined text-lg" aria-hidden="true">arrow_forward</span>
        </a>
    @endif
</div>
