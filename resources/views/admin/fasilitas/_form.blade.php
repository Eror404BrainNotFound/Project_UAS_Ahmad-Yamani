<form method="POST" action="{{ $aksi }}" enctype="multipart/form-data" class="mt-gutter-lg flex max-w-3xl flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-container-low p-gutter-lg">
    @csrf
    @if ($metode !== 'POST')
        @method($metode)
    @endif

    <x-admin.input name="nama" label="Nama Fasilitas" :value="$facility->nama" required />
    <x-admin.input name="slug" label="Slug" :value="$facility->slug" hint="Kosongkan untuk dibuat otomatis dari nama. Slug harus unik." />
    <x-admin.textarea name="deskripsi" label="Deskripsi" :value="$facility->deskripsi" rows="4" />
    <x-admin.image name="gambar" label="Gambar" :current="$facility->gambar" hint="Opsional. Maksimal 2 MB." />
    <x-admin.input name="gambar_alt" label="Teks Alternatif Gambar" :value="$facility->gambar_alt" />
    <x-admin.input name="urutan" label="Urutan" type="number" :value="$facility->urutan ?? 0" min="0" />
    <x-admin.checkbox name="status_aktif" label="Tampilkan di portal publik" :checked="$facility->status_aktif" />

    <x-admin.form-actions :batal="route('admin.fasilitas.index')" label="Simpan" />
</form>
