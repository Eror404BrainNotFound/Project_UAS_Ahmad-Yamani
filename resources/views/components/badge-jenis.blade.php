@props([
    'jenis',
    'segera' => false,
])

<span class="inline-flex items-center rounded-full bg-primary-container px-3 py-1 text-label-sm text-on-primary-container">
    {{ $jenis }}
</span>

@if ($segera)
    <span class="inline-flex items-center rounded-full bg-accent-container px-3 py-1 text-label-sm text-on-accent-container">
        Segera Ditutup
    </span>
@endif
