# Pusat Karier & Alumni Nusantara

Portal web institusi (studi kasus fiktif) dengan modul **lowongan kerja** dan **direktori alumni**. Pengunjung dapat membaca informasi kampus, mencari lowongan, dan menelusuri alumni. Admin dan editor mengelola konten lewat panel khusus.

Proyek UAS mata kuliah Web oleh **Ahmad Yamani** (TI 3D, absen 24). Acuan kebutuhan ada di [`docs/PRD.md`](docs/PRD.md) dan acuan desain di folder [`design/`](design/). Semua nama dan data contoh bersifat fiktif.

**Situs online:** https://project-uas-ahmad-yamani.vercel.app

## Video Penjelasan



https://github.com/user-attachments/assets/b68d37b9-0f4f-4b52-b463-1f7291a62bdf



## Tampilan Desain (Google Stitch)

Gambar berikut adalah rancangan desain, bukan tangkapan layar aplikasi.

| Beranda | Daftar lowongan |
| --- | --- |
| ![Desain beranda](design/screenshots/beranda.webp) | ![Desain daftar lowongan](design/screenshots/daftar-lowongan.webp) |

| Direktori alumni | Dashboard admin |
| --- | --- |
| ![Desain direktori alumni](design/screenshots/direktori-alumni.webp) | ![Desain dashboard admin](design/screenshots/dashboard-admin.webp) |

## Fitur

### Publik

- Beranda: hero slider, sambutan pimpinan, lowongan terbaru, berita, pengumuman, testimoni.
- Profil (visi-misi), program studi, dan fasilitas.
- Lowongan kerja: pencarian, filter jenis pekerjaan, dan halaman detail.
- Direktori alumni: pencarian nama serta filter tahun lulus dan program studi.
- Daftar dan detail berita.

### Admin

- Login dan logout tanpa registrasi publik.
- Kelola hero slider, halaman, berita, pengumuman, program studi, fasilitas, testimoni, tautan, lowongan, alumni, dan pengguna.
- Dua peran: **admin** (semua modul) dan **editor** (hanya berita dan pengumuman).

## Teknologi

- PHP 8.3+ dan Laravel 13 (Eloquent, Blade)
- Tailwind CSS 3, Alpine.js, Vite
- MySQL (lokal), PostgreSQL dan Storage di Supabase (online)
- Vercel (container FrankenPHP)
- PHPUnit

## Cara Menjalankan

```bash
composer install
npm install
copy .env.example .env
php artisan key:generate
```

Isi koneksi database serta `ADMIN_EMAIL` dan `ADMIN_PASSWORD` di `.env`, lalu:

```bash
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Buka `http://localhost:8000`, halaman login ada di `/login`.

## Struktur Penting

```text
app/Http/Controllers/        Controller publik, Admin/, Auth/
app/Models/                  Alumni, JobVacancy, Post, dan lainnya
routes/web.php               Route publik dan admin
tests/Feature/               Pengujian
docs/                        PRD dan prompt
design/                      Desain dari Stitch
```

## Di Luar Lingkup

PMB online, SIAKAD, pembayaran, dan pengiriman lamaran di dalam situs.
