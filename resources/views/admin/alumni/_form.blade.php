@php
    $opsiProgram = $programList->pluck('nama', 'id')->all();
@endphp

<form method="POST" action="{{ $aksi }}" enctype="multipart/form-data" class="mt-gutter-lg flex max-w-3xl flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-container-low p-gutter-lg">
    @csrf
    @if ($metode !== 'POST')
        @method($metode)
    @endif

    <x-admin.input name="nama" label="Nama Lengkap" :value="$alumni->nama" required />
    <x-admin.input name="slug" label="Slug" :value="$alumni->slug" hint="Kosongkan untuk dibuat otomatis dari nama. Slug harus unik." />
    <x-admin.select name="study_program_id" label="Relasi Program Studi" :selected="$alumni->study_program_id" :options="$opsiProgram" placeholder="— Pilih program studi —" />
    <x-admin.input name="program_studi" label="Nama Program Studi" :value="$alumni->program_studi" hint="Terisi otomatis bila relasi program studi dipilih, atau tulis manual." />
    <x-admin.input name="tahun_lulus" label="Tahun Lulus" type="number" :value="$alumni->tahun_lulus" min="1950" max="2100" required />
    <x-admin.input name="pekerjaan" label="Pekerjaan" :value="$alumni->pekerjaan" />
    <x-admin.input name="instansi" label="Instansi" :value="$alumni->instansi" />
    <x-admin.image name="foto" label="Foto Profil" :current="$alumni->foto" hint="Opsional. Format JPG, PNG, atau WEBP. Maksimal 2 MB." />

    <x-admin.form-actions :batal="route('admin.alumni.index')" label="Simpan" />
</form>
