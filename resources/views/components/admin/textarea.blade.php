@props(['name', 'label', 'value' => null, 'rows' => 4, 'required' => false, 'hint' => null])

<label class="flex flex-col gap-1.5">
    <span class="font-body text-label-md text-on-surface">
        {{ $label }}
        @if ($required)<span class="text-error" aria-hidden="true">*</span>@endif
    </span>
    <textarea
        name="{{ $name }}"
        rows="{{ $rows }}"
        @if ($required) required @endif
        {{ $attributes->merge(['class' => 'field leading-relaxed']) }}
    >{{ old($name, $value) }}</textarea>
    @if ($hint)
        <span class="font-body text-body-sm text-on-surface-variant">{{ $hint }}</span>
    @endif
    @error($name)
        <span class="font-body text-body-sm text-error">{{ $message }}</span>
    @enderror
</label>
