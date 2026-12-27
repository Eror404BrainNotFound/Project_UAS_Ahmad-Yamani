# PRD Portal Pusat Karier dan Alumni Nusantara

## 1. Latar belakang dan tujuan
Portal resmi pusat karier dan alumni: informasi kampus, lowongan kerja,
dan direktori alumni. Kontennya dikelola admin.

## 2. Pengguna
- Pengunjung: mahasiswa, alumni, calon mahasiswa, mitra perusahaan
- Editor: mengelola berita dan pengumuman
- Admin: mengelola seluruh konten dan pengguna

## 3. Fitur publik
Beranda (hero slider, sambutan pimpinan, berita, pengumuman, testimoni),
visi-misi, program studi, fasilitas, detail dan pencarian berita,
footer berisi tautan sistem informasi.
Lowongan kerja: daftar, pencarian, filter jenis pekerjaan, halaman detail.
Direktori alumni: daftar, pencarian nama, filter tahun lulus dan prodi.

## 4. Fitur admin
Login, dashboard, CRUD: hero slider, sambutan, visi-misi, berita,
pengumuman, program studi, fasilitas, testimoni, tautan, pengguna,
lowongan kerja, alumni.

## 5. Hak akses
Admin: semua modul. Editor: hanya berita dan pengumuman.

## 6. Data
users, posts, pages, study_programs, facilities, hero_slides,
testimonials, site_links, jobs, alumni
- jobs: judul, slug, perusahaan, lokasi, jenis (penuh waktu, paruh waktu,
  magang), deskripsi, batas lamaran, tautan lamar, logo, status aktif
- alumni: nama, slug, program studi, tahun lulus, pekerjaan, instansi, foto
Direktori publik tidak menampilkan nomor HP atau alamat alumni.

## 7. Kebutuhan non-fungsional
Responsif, validasi di server, CSRF, hash password, paginasi, slug unik,
minimal 5 feature test.

## 8. Teknologi
Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal),
PostgreSQL Supabase dan Vercel (online). Pakai Eloquent,
hindari SQL khusus MySQL.

## 9. Di luar lingkup
PMB online, SIAKAD, pembayaran, lamaran kerja di dalam situs.

## 10. Kriteria selesai
- Konten yang disimpan admin tampil di halaman publik
- Lowongan dan alumni bisa ditambah, diubah, dihapus admin
- Pencarian dan filter lowongan serta alumni menampilkan hasil sesuai
- Lowongan yang lewat batas lamaran tidak tampil di publik
- Editor ditolak (403) saat membuka manajemen pengguna
- Tampilan rapi pada lebar 360 px dan 1366 px