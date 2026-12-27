<form method="POST" action="{{ $aksi }}" class="mt-gutter-lg flex max-w-3xl flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-container-low p-gutter-lg">
    @csrf
    @if ($metode !== 'POST')
        @method($metode)
    @endif

    <x-admin.input name="label" label="Label" :value="$link->label" required />
    <x-admin.input name="url" label="URL" :value="$link->url" required placeholder="https://... atau #" />
    <x-admin.input name="kategori" label="Kategori" :value="$link->kategori" hint="Contoh: sistem_informasi." />
    <x-admin.input name="ikon" label="Ikon" :value="$link->ikon" hint="Opsional, nama ikon Material Symbols." />
    <x-admin.input name="urutan" label="Urutan" type="number" :value="$link->urutan ?? 0" min="0" />
    <x-admin.checkbox name="status_aktif" label="Tampilkan di footer" :checked="$link->status_aktif" />

    <x-admin.form-actions :batal="route('admin.tautan.index')" label="Simpan" />
</form>
