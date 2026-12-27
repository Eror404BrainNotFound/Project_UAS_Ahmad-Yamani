@props(['batal', 'label' => 'Simpan'])

<div class="flex flex-wrap items-center justify-end gap-gutter-sm border-t border-outline-variant pt-gutter-md">
    <a href="{{ $batal }}" class="btn-outline !px-5 !py-2.5">Batal</a>
    <button type="submit" class="btn-primary !px-5 !py-2.5">{{ $label }}</button>
</div>
