Berdasarkan docs/PRD.md, buat migration, model, relasi, factory, dan seeder,
termasuk tabel jobs (lowongan kerja) dan alumni.
Perhatian: Laravel sudah memakai nama tabel jobs untuk antrean. Ubah tabel
antrean bawaan menjadi queue_jobs (migration bawaan dan nilai default tabel
di config/queue.php). Tabel lowongan tetap bernama jobs, dengan model
JobVacancy yang memakai properti table = jobs.
Ambil akun admin awal dari ADMIN_EMAIL dan ADMIN_PASSWORD di .env
(baca lewat berkas config). Isi data contoh.
Kode harus berjalan di MySQL dan PostgreSQL.

Buat login, logout, dan role admin/editor dengan middleware dan Policy.
Tanpa registrasi publik. Batasi percobaan login. Buat feature test:
editor mendapat 403 pada manajemen pengguna.

Buat CRUD admin untuk semua modul di PRD sesuai desain, termasuk lowongan
kerja dan alumni, dengan Form Request, paginasi, slug unik, dan pencarian
memakai whereLike. Lowongan yang lewat batas lamaran tidak tampil di publik.
Unggah gambar melalui Storage dengan disk dari konfigurasi, bukan path tetap,
dan tampilkan dengan Storage::url. Ganti data contoh di halaman publik
dengan data database. Buat minimal 5 feature test, salah satunya
editor mendapat 403 pada manajemen pengguna.