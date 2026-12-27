@props(['name', 'label', 'current' => null, 'required' => false, 'hint' => null])

@php
    $urlGambar = \App\Support\Media::url($current);
@endphp

<div class="flex flex-col gap-1.5">
    <label class="flex flex-col gap-1.5">
        <span class="font-body text-label-md text-on-surface">
            {{ $label }}
            @if ($required)<span class="text-error" aria-hidden="true">*</span>@endif
        </span>
        <input
            type="file"
            name="{{ $name }}"
            accept="image/jpeg,image/png,image/webp"
            @if ($required) required @endif
            {{ $attributes->merge(['class' => 'block w-full cursor-pointer rounded border border-outline-variant bg-surface-container-low px-gutter-md py-2 font-body text-body-sm text-on-surface file:mr-3 file:rounded file:border-0 file:bg-primary-container file:px-3 file:py-1.5 file:font-body file:text-label-md file:text-primary']) }}
        >
        @if ($hint)
            <span class="font-body text-body-sm text-on-surface-variant">{{ $hint }}</span>
        @endif
    </label>
    @if ($urlGambar)
        <div class="mt-1 flex items-center gap-gutter-sm">
            <img src="{{ $urlGambar }}" alt="Pratinjau {{ $label }}" class="h-16 w-16 rounded border border-outline-variant object-cover">
            <span class="font-body text-body-sm text-on-surface-variant">Gambar saat ini. Unggah berkas baru untuk mengganti.</span>
        </div>
    @endif
    @error($name)
        <span class="font-body text-body-sm text-error">{{ $message }}</span>
    @enderror
</div>
