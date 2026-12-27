@props(['name', 'label', 'checked' => false, 'hint' => null])

<label class="flex items-start gap-gutter-sm rounded border border-outline-variant bg-surface px-gutter-md py-3">
    <input type="hidden" name="{{ $name }}" value="0">
    <input
        type="checkbox"
        name="{{ $name }}"
        value="1"
        @checked(old($name, $checked))
        class="mt-0.5 h-4 w-4 rounded border-outline-variant text-primary focus:ring-primary"
    >
    <span class="flex flex-col gap-0.5">
        <span class="font-body text-label-lg text-on-surface">{{ $label }}</span>
        @if ($hint)
            <span class="font-body text-body-sm text-on-surface-variant">{{ $hint }}</span>
        @endif
    </span>
</label>
