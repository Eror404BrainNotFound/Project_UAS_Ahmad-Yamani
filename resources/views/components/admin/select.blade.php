@props(['name', 'label', 'options' => [], 'selected' => null, 'required' => false, 'placeholder' => null])

<label class="flex flex-col gap-1.5">
    <span class="font-body text-label-md text-on-surface">
        {{ $label }}
        @if ($required)<span class="text-error" aria-hidden="true">*</span>@endif
    </span>
    <select name="{{ $name }}" @if ($required) required @endif {{ $attributes->merge(['class' => 'field']) }}>
        @if ($placeholder !== null)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach ($options as $nilai => $teks)
            <option value="{{ $nilai }}" @selected((string) old($name, $selected) === (string) $nilai)>{{ $teks }}</option>
        @endforeach
    </select>
    @error($name)
        <span class="font-body text-body-sm text-error">{{ $message }}</span>
    @enderror
</label>
