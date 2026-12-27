@props(['name', 'label', 'value' => null, 'type' => 'text', 'required' => false, 'hint' => null])

<label class="flex flex-col gap-1.5">
    <span class="font-body text-label-md text-on-surface">
        {{ $label }}
        @if ($required)<span class="text-error" aria-hidden="true">*</span>@endif
    </span>
    <input
        type="{{ $type }}"
        name="{{ $name }}"
        value="{{ old($name, $value) }}"
        @if ($required) required @endif
        {{ $attributes->merge(['class' => 'field']) }}
    >
    @if ($hint)
        <span class="font-body text-body-sm text-on-surface-variant">{{ $hint }}</span>
    @endif
    @error($name)
        <span class="font-body text-body-sm text-error">{{ $message }}</span>
    @enderror
</label>
