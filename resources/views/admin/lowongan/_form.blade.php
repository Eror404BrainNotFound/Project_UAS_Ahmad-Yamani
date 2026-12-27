<form method="POST" action="{{ $aksi }}" enctype="multipart/form-data" class="mt-gutter-lg flex max-w-3xl flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-container-low p-gutter-lg">
    @csrf
    @if ($metode !== 'POST')
        @method($metode)
    @endif

    <x-admin.input name="judul" label="Judul Posisi" :value="$job->judul" required />
    <x-admin.input name="slug" label="Slug" :value="$job->slug" hint="Kosongkan untuk dibuat otomatis dari judul. Slug harus unik." />
    <x-admin.input name="perusahaan" label="Perusahaan" :value="$job->perusahaan" required />
    <x-admin.input name="lokasi" label="Lokasi" :value="$job->lokasi" required />
    <x-admin.select name="jenis" label="Jenis Pekerjaan" :selected="$job->jenis" required :options="array_combine(\App\Models\JobVacancy::JENIS, \App\Models\JobVacancy::JENIS)" />
    <x-admin.textarea name="deskripsi" label="Deskripsi" :value="$job->deskripsi" rows="10" required hint="Pisahkan paragraf dengan baris kosong." />
    <x-admin.input name="batas_lamaran" label="Batas Lamaran" type="date" :value="old('batas_lamaran', $job->batas_lamaran?->toDateString())" required />
    <x-admin.input name="tautan_lamar" label="Tautan Lamaran" type="url" :value="$job->tautan_lamar" placeholder="https://..." />
    <x-admin.image name="logo" label="Logo Perusahaan" :current="$job->logo" hint="Opsional. Format JPG, PNG, atau WEBP. Maksimal 2 MB." />
    <x-admin.checkbox name="status_aktif" label="Aktifkan lowongan" :checked="$job->status_aktif" hint="Lowongan tetap disembunyikan dari publik bila batas lamaran sudah lewat." />

    <x-admin.form-actions :batal="route('admin.lowongan.index')" label="Simpan" />
</form>
