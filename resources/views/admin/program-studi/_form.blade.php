@php
    $prospekValue = old('prospek_karier', $program->prospek_karier ?? []);
    if (is_array($prospekValue)) {
        $prospekValue = implode("\n", $prospekValue);
    }
@endphp

<form method="POST" action="{{ $aksi }}" enctype="multipart/form-data" class="mt-gutter-lg flex max-w-3xl flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-container-low p-gutter-lg">
    @csrf
    @if ($metode !== 'POST')
        @method($metode)
    @endif

    <x-admin.input name="nama" label="Nama Program Studi" :value="$program->nama" required />
    <x-admin.input name="slug" label="Slug" :value="$program->slug" hint="Kosongkan untuk dibuat otomatis dari nama. Slug harus unik." />
    <x-admin.select name="jenjang" label="Jenjang" :selected="$program->jenjang" required :options="['D3' => 'D3', 'S1' => 'S1', 'S2' => 'S2', 'S3' => 'S3']" />
    <x-admin.textarea name="deskripsi" label="Deskripsi" :value="$program->deskripsi" rows="4" />
    <x-admin.textarea name="prospek_karier" label="Prospek Karier" :value="$prospekValue" rows="5" hint="Satu prospek per baris." />
    <x-admin.input name="persentase_terserap" label="Persentase Terserap (%)" type="number" :value="$program->persentase_terserap" min="0" max="100" />
    <x-admin.input name="mitra" label="Mitra Industri" :value="$program->mitra" />
    <x-admin.image name="gambar" label="Gambar" :current="$program->gambar" hint="Opsional. Maksimal 2 MB." />
    <x-admin.input name="urutan" label="Urutan" type="number" :value="$program->urutan ?? 0" min="0" />
    <x-admin.checkbox name="status_aktif" label="Tampilkan di portal publik" :checked="$program->status_aktif" />

    <x-admin.form-actions :batal="route('admin.program-studi.index')" label="Simpan" />
</form>
