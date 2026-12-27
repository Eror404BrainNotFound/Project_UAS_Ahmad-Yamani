@php
    $opsiAlumni = $alumniList->pluck('nama', 'id')->all();
@endphp

<form method="POST" action="{{ $aksi }}" enctype="multipart/form-data" class="mt-gutter-lg flex max-w-3xl flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-container-low p-gutter-lg">
    @csrf
    @if ($metode !== 'POST')
        @method($metode)
    @endif

    <x-admin.select name="alumni_id" label="Alumni Terkait" :selected="$testimonial->alumni_id" :options="$opsiAlumni" placeholder="— Tidak terkait alumni —" />
    <x-admin.textarea name="kutipan" label="Kutipan Testimoni" :value="$testimonial->kutipan" rows="4" required />
    <x-admin.input name="nama" label="Nama" :value="$testimonial->nama" required />
    <x-admin.input name="keterangan" label="Keterangan" :value="$testimonial->keterangan" hint="Contoh: Product Designer di Karya Digital - Angkatan 2022." />
    <x-admin.image name="foto" label="Foto" :current="$testimonial->foto" hint="Opsional. Maksimal 2 MB." />
    <x-admin.input name="urutan" label="Urutan" type="number" :value="$testimonial->urutan ?? 0" min="0" />
    <x-admin.checkbox name="status_aktif" label="Tampilkan di beranda" :checked="$testimonial->status_aktif" />

    <x-admin.form-actions :batal="route('admin.testimoni.index')" label="Simpan" />
</form>
