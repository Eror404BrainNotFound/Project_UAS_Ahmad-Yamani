@php
    $isBerita = $tipe === \App\Models\Post::TYPE_BERITA;
    $publishedValue = old('published_at', $post->published_at?->format('Y-m-d\TH:i'));
@endphp

<form method="POST" action="{{ $aksi }}" enctype="multipart/form-data" class="mt-gutter-lg flex max-w-3xl flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-container-low p-gutter-lg">
    @csrf
    @if ($metode !== 'POST')
        @method($metode)
    @endif

    <x-admin.input name="judul" label="Judul" :value="$post->judul" required />
    <x-admin.input name="slug" label="Slug" :value="$post->slug" hint="Kosongkan untuk dibuat otomatis dari judul. Slug harus unik." />
    <x-admin.input name="kategori" label="Kategori" :value="$post->kategori" />
    <x-admin.textarea name="ringkasan" label="Ringkasan" :value="$post->ringkasan" rows="3" />
    <x-admin.textarea name="isi" label="Isi" :value="$post->isi" rows="10" hint="Pisahkan paragraf dengan baris kosong." />
    <x-admin.image name="gambar" label="Gambar Utama" :current="$post->gambar" hint="Opsional. Format JPG, PNG, atau WEBP. Maksimal 2 MB." />
    <x-admin.input name="gambar_alt" label="Teks Alternatif Gambar" :value="$post->gambar_alt" />
    <x-admin.input name="penulis" label="Penulis" :value="$post->penulis" />

    @if ($isBerita)
        <x-admin.input name="menit_baca" label="Menit Baca" type="number" :value="$post->menit_baca" min="1" max="600" />
    @else
        <x-admin.checkbox name="penting" label="Tandai sebagai pengumuman penting" :checked="$post->penting" />
    @endif

    <x-admin.input name="published_at" label="Tanggal Terbit" type="datetime-local" :value="$publishedValue" hint="Kosongkan untuk menggunakan waktu saat ini." />
    <x-admin.checkbox name="status_aktif" label="Aktifkan dan tampilkan di portal publik" :checked="$post->status_aktif" />

    <x-admin.form-actions :batal="route($rute . '.index')" label="Simpan" />
</form>
