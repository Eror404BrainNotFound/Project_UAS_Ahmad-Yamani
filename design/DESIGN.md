---
name: "Nusantara Karier — Editorial Design System"
description: "Sistem desain majalah karier modern berbahasa Indonesia untuk Pusat Karier dan Alumni Nusantara dengan palet hijau hutan, terakota, dan krem hangat."
source_project: "UAS_Ahmad-Yamani (Stitch ID: 13069091652027165874)"
---

# Sistem Desain — Pusat Karier & Alumni Nusantara

Dokumen ini merupakan referensi tunggal sistem desain yang diambil dari proyek Stitch **UAS_Ahmad-Yamani** (`13069091652027165874`) sebagai acuan implementasi antarmuka (Tailwind CSS, Blade, Alpine.js) sesuai [PRD](file:///d:/Kuliah_Semester3/Design_web/UAS_PROJECT_AHMAD-YAMANI/docs/PRD.md).

## 1. Konsep & Arah Visual

Pusat Karier dan Alumni Nusantara mengusung estetika **majalah karier modern yang hangat dan lapang** (*Editorial Minimalism*). Antarmuka dirancang menyerupai terbitan editorial berkualitas tinggi—mengutamakan tipografi serif berkarakter, ruang kosong lega, ritme tata letak asimetris, dan hierarki informasi yang tenang.

- Menghindari templat kampus konvensional (biru tua dan emas, slider penuh layar yang bising, serta kisi kartu seragam yang padat).
- Setiap halaman—baik publik maupun panel admin—berdiri di atas fondasi kertas krem hangat (`#FAF7F0`), tinta arang (`#1C1917`), hijau hutan (`#14532D`), dan terakota (`#C2410C`).

## 2. Warna

Palet inti terdiri atas empat warna utama, diperluas dengan lapisan kertas tonal (*tonal paper layers*) dan warna semantik yang memenuhi kontras WCAG AA (minimal 4.5:1 untuk teks isi).

| Token Tailwind | Nilai Hex | Peran & Penggunaan |
| :--- | :--- | :--- |
| `primary` | `#14532D` | Hijau hutan utama institusi: tombol utama, tautan aktif, latar footer editorial, penanda struktural |
| `on-primary` | `#FFFFFF` | Teks dan ikon di atas latar `primary` |
| `primary-container` | `#EAF3E8` | Latar lembut lencana status aktif (mis. *Penuh Waktu*), hover tombol outline, baris tabel terpilih |
| `on-primary-container` | `#14532D` | Teks di atas `primary-container` serta warna hover tombol `primary` |
| `accent` | `#C2410C` | Terakota hangat: sorotan editorial, lencana kategori penting/numerik, indikator garis waktu, tombol aksi sekunder |
| `on-accent` | `#FFFFFF` | Teks dan ikon di atas latar `accent` |
| `accent-container` | `#FFEDE8` | Latar lembut lencana peringatan/sorotan (mis. *Segera Ditutup*) |
| `on-accent-container` | `#832600` | Teks di atas `accent-container` serta warna hover tombol `accent` |
| `surface` | `#FAF7F0` | Krem hangat sebagai kanvas utama seluruh halaman |
| `on-surface` | `#1C1917` | Tinta arang gelap untuk judul dan teks utama |
| `surface-container-low` | `#FEFCF9` | Permukaan panel bersih, kartu editorial standar, kolom input, dan wadah tabel |
| `surface-container` | `#F3F0EA` | Blok konten berlatar, header tabel, kartu aksi, dan state hover baris/kartu |
| `surface-container-high` | `#E5E2DB` | Permukaan tombol *disabled* dan area kontainer sekunder lebih pekat |
| `on-surface-variant` | `#5F5E59` | Metadata, tanggal, takarir, placeholder, dan teks pendukung |
| `outline` | `#92918B` | Garis tegas elemen form seperti checkbox |
| `outline-variant` | `#E5E2DB` | Garis rambut pembatas (`1px`), pemisah daftar baris, dan bingkai kartu/tabel |
| `success` / `on-success` | `#14532D` / `#FFFFFF` | Status berhasil / aktif |
| `warning` / `on-warning` | `#AC3400` / `#FFFFFF` | Status peringatan |
| `error` / `on-error` | `#BA1A1A` / `#FFFFFF` | Validasi gagal, pesan kesalahan input (`aria-invalid="true"`), dan aksi destruktif |

## 3. Tipografi

Menggunakan dua keluarga Google Fonts dan satu set ikon:

- **Fraunces** (`font-display`, `font-headline`): serif modern untuk judul utama, kutipan sambutan majalah, angka statistik besar, dan penanda bab. Bobot yang dimuat: `500`, `600`.
- **Plus Jakarta Sans** (`font-title`, `font-body`, `font-label`): sans-serif geometris humanis untuk paragraf isi, navigasi, formulir, tabel data, lencana, dan metadata. Bobot yang dimuat: `400`, `600`.
- **Ikon**: `Material Symbols Outlined` (`wght,FILL@100..700,0..1`).
- Gunakan `tabular-nums` pada angka tabel, statistik, tanggal, dan lencana numerik.

| Token Ukuran | Font | Ukuran | Line Height | Letter Spacing | Weight |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `display-lg` | Fraunces | `56px` | `64px` | `-1px` | `600` |
| `display-lg-mobile` | Fraunces | `32px` | `38px` | `-0.5px` | `600` |
| `display-md` | Fraunces | `44px` | `52px` | `-0.75px` | `600` |
| `display-md-mobile` | Fraunces | `28px` | `34px` | `-0.25px` | `600` |
| `headline-lg` | Fraunces | `36px` | `44px` | `-0.5px` | `500` |
| `headline-lg-mobile` | Fraunces | `26px` | `32px` | `-0.25px` | `500` |
| `headline-md` | Fraunces | `28px` | `36px` | `-0.25px` | `500` |
| `headline-sm` | Fraunces | `22px` | `30px` | `0px` | `500` |
| `title-lg` | Plus Jakarta Sans | `20px` | `28px` | `0px` | `600` |
| `title-md` | Plus Jakarta Sans | `16px` | `24px` | `0px` | `600` |
| `body-lg` | Plus Jakarta Sans | `18px` | `28px` | `0px` | `400` |
| `body-md` | Plus Jakarta Sans | `15px` | `24px` | `0px` | `400` |
| `body-sm` | Plus Jakarta Sans | `13px` | `20px` | `0px` | `400` |
| `label-lg` | Plus Jakarta Sans | `14px` | `20px` | `0.1px` | `600` |
| `label-md` | Plus Jakarta Sans | `12px` | `16px` | `0.4px` | `600` |
| `label-sm` | Plus Jakarta Sans | `12px` | `14px` | `0.5px` | `600` |

## 4. Jarak, Grid & Tata Letak

Skala jarak menggunakan kelipatan `4px` / `8px` dan tersedia langsung sebagai token Tailwind (`spacing`):

| Token Spacing | Nilai | Penggunaan Umum |
| :--- | :--- | :--- |
| `gutter-xs` | `4px` | Jarak label ke input atau judul ke metadata ringkas |
| `gutter-sm` | `8px` | Jarak ikon ke teks dalam tombol, jarak antar elemen inline kecil |
| `gutter-md` | `16px` | Padding internal ringkas, jarak antar lencana, jarak antar komponen form |
| `gutter-lg` | `24px` | Padding kartu editorial, gap grid kartu/kolom, padding horizontal sel tabel |
| `gutter-xl` | `32px` | Padding halaman kanvas komponen, pemisah blok sedang |
| `section` | `80px` | Jarak vertikal antar bagian halaman publik (`80px`–`96px`) |
| `page-margin` | `48px` | Margin horizontal kiri-kanan pada desktop |

**Aturan tata letak:**
- **Desktop publik**: `Fixed-Max-Width Grid` lebar maksimal `1280px` (dirancang rapi juga hingga `1366px`) dengan margin sisi `48px` dan jarak vertikal antar bagian lega.
- **Mobile**: Mendukung tampilan `360px` tanpa *horizontal overflow* (lihat `screens/beranda-mobile/BerandaMobile.html` dan `screenshots/beranda-mobile.webp`).
- **Panel Admin**: Tata letak *sidebar ramping* (`240px`) + area kerja utama lapang dengan kepadatan *comfortable*.
- **Daftar Lowongan & Direktori**: Pemisah baris menggunakan garis rambut `1px` `outline-variant` (`#E5E2DB`), menghindari kotak kartu berjejalan.

## 5. Bentuk, Elevasi & Kedalaman

Sistem menganut **kedalaman tonal dan garis rambut** (*Tonal Layers & Hairline Rules*) tanpa bayangan jatuh berat maupun *glassmorphism*. Hierarki dibangun melalui:
1. Perpindahan nada permukaan (`surface` `#FAF7F0` -> `surface-container-low` `#FEFCF9` / `surface-container` `#F3F0EA`).
2. Garis pembatas tipis `1px` berwarna `outline-variant` (`#E5E2DB`).
3. Ruang kosong yang luas di sekeliling elemen fokus.

| Token Radius | Nilai | Penggunaan |
| :--- | :--- | :--- |
| `sm` | `4px` | Elemen kecil (checkbox, aksen sudut tipis) |
| `DEFAULT` | `8px` | Tombol dan kolom input (`rounded`) |
| `md` | `12px` | Kartu editorial dan wadah tabel (`rounded-md`) |
| `lg` | `16px` | Panel konten besar (`rounded-lg`) |
| `xl` | `24px` | Blok fitur besar (`rounded-xl`) |
| `full` | `9999px` | Lencana, pil filter, tombol ikon bundar (`rounded-full`), serta bingkai potret lengkung (*Arch Frame*, `rounded-t-full`) |

## 6. Gerakan & Mikro-interaksi

Gerakan bersifat halus dan fungsional, tanpa animasi dekoratif berulang:

| Token | Durasi | Delay | Timing Function | Penggunaan |
| :--- | :--- | :--- | :--- | :--- |
| `state-change` | `150ms` | `0ms` | `ease-out` | Hover/focus tombol, tautan baris, akordeon program studi |
| `surface-enter` | `250ms` | `0ms` | `cubic-bezier(0.2, 0, 0, 1)` | Transisi galeri fasilitas, slider hero, panel masuk |
| `surface-exit` | `150ms` | `0ms` | `cubic-bezier(0.3, 0, 1, 1)` | Menutup panel / overlay |

## 7. Komponen Kanonis

Implementasi HTML kanonis tersimpan di folder [design/components/](file:///d:/Kuliah_Semester3/Design_web/UAS_PROJECT_AHMAD-YAMANI/design/components).

### Badge — [badge.html](file:///d:/Kuliah_Semester3/Design_web/UAS_PROJECT_AHMAD-YAMANI/design/components/badge.html)
- `badge-numeric`: pil angka terakota (`min-w-6 h-6 px-2 rounded-full bg-accent text-on-accent tabular-nums`, teks `label-sm`).
- `badge-status`: status aktif/jenis pekerjaan (`px-3 py-1 rounded-full bg-primary-container text-on-primary-container`, contoh: *Penuh Waktu*).
- `badge-accent` (varian `warning`): sorotan batas waktu/penting (`px-3 py-1 rounded-full bg-accent-container text-on-accent-container`, contoh: *Segera Ditutup*).
- `badge-dot`: indikator titik aktivitas baru (`w-2.5 h-2.5 rounded-full bg-accent`, wajib `aria-label`).

### Button — [button.html](file:///d:/Kuliah_Semester3/Design_web/UAS_PROJECT_AHMAD-YAMANI/design/components/button.html)
- `button-primary`: `bg-primary text-on-primary px-gutter-lg py-3 rounded text-label-lg hover:bg-on-primary-container` dengan fokus `focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary`.
- `button-secondary` (Accent/Terakota): `bg-accent text-on-accent hover:bg-on-accent-container` untuk CTA menonjol (*Lamar Sekarang*).
- `button-tertiary` (Outline): `bg-surface-container-low text-primary border border-outline-variant hover:bg-primary-container`.
- `button-primary-disabled`: `bg-surface-container-high text-on-surface-variant cursor-not-allowed opacity-70`.
- `button-icon`: bundar `w-10 h-10 rounded-full bg-surface-container-low border border-outline-variant hover:bg-surface-container`, wajib `aria-label`.
- `button-with-icon`: varian `primary` dengan ikon `Material Symbols Outlined` (`text-lg`) di sebelah kiri teks (mis. *Tambah Lowongan*).

### Card — [card.html](file:///d:/Kuliah_Semester3/Design_web/UAS_PROJECT_AHMAD-YAMANI/design/components/card.html)
- `card-elevated`: kartu editorial standar (`bg-surface-container-low border border-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md`).
- `card-action`: kartu berlatar `bg-surface-container` dengan `footer` terpisah garis `border-t border-outline-variant` untuk tombol aksi.
- `card-interactive`: tautan kartu (`<a>`) dengan hover `hover:bg-surface-container` dan transisi `duration-state-change`.
- `card-interactive-2`: kartu dapat diklik (`role="button" tabindex="0"`) dengan style identik untuk item seperti Program Studi.

### Input Field — [input-field.html](file:///d:/Kuliah_Semester3/Design_web/UAS_PROJECT_AHMAD-YAMANI/design/components/input-field.html)
- `input-field-text`: label `label-md`, input `rounded bg-surface-container-low border border-outline-variant px-gutter-md py-2.5 text-body-md focus:border-primary focus:ring-1 focus:ring-primary`, dan teks petunjuk opsional `body-sm` via `aria-describedby`.
- `input-field-error`: status gagal dengan `border-error focus:border-error focus:ring-error`, `aria-invalid="true"`, dan pesan `role="alert"` berwarna `text-error`.
- `input-field-icon`: input pencarian dengan ikon kiri absolut (`left-3`, `pointer-events-none`) dan padding kiri `pl-10`.

### Table — [table.html](file:///d:/Kuliah_Semester3/Design_web/UAS_PROJECT_AHMAD-YAMANI/design/components/table.html)
- `table-standard`: pembungkus `overflow-x-auto bg-surface-container-low border border-outline-variant rounded-md`, header `bg-surface-container border-b border-outline-variant`, baris `divide-y divide-outline-variant hover:bg-surface-container`. Angka rata kanan dengan `tabular-nums`.
- `table-interactive`: mendukung pengurutan kolom (`aria-sort="none"` / `"ascending"`).
- `table-selectable`: menambahkan kolom checkbox `w-10` dan penyorotan baris terpilih (`aria-selected="true" class="bg-primary-container"`).

## 8. Bahasa & Gaya Konten

- **Nada**: hangat, berwawasan, menginspirasi, dan membumi; hindari jargon kaku birokrasi.
- **Bahasa & Kapitalisasi**: Bahasa Indonesia baku luwes; *sentence case* untuk judul berita, deskripsi, dan tombol; *title case* untuk nama diri, program studi, dan judul bagian singkat.
- **Label Aksi**: kata kerja aktif spesifik (*"Cari Lowongan"*, *"Lamar Sekarang"*, *"Simpan Perubahan"*, *"Tambah Lowongan"*).
- **Format Angka & Tanggal**: tanggal Indonesia (`27 Des 2026`), pemisah ribuan titik (`Rp 8.500.000`).
- **Catatan Privasi (PRD)**: Direktori alumni publik **tidak menampilkan nomor HP atau alamat alumni**.

## 9. Inventaris Layar & Pola Halaman

| Halaman | Viewport | File HTML | Tangkapan Layar | Pola Utama |
| :--- | :--- | :--- | :--- | :--- |
| Beranda (Desktop) | `1280×5908` | [Beranda.html](file:///d:/Kuliah_Semester3/Design_web/UAS_PROJECT_AHMAD-YAMANI/design/screens/beranda/Beranda.html) | [beranda.webp](file:///d:/Kuliah_Semester3/Design_web/UAS_PROJECT_AHMAD-YAMANI/design/screenshots/beranda.webp) | Navbar logo tengah, hero terbelah (cari lowongan + slider lengkung), sambutan kutipan majalah, lowongan baris, berita utama besar, pengumuman garis waktu, visi-misi bernomor, prodi akordeon, galeri fasilitas, testimoni alumni, footer hijau |
| Beranda (Mobile) | `360×7646` | [BerandaMobile.html](file:///d:/Kuliah_Semester3/Design_web/UAS_PROJECT_AHMAD-YAMANI/design/screens/beranda-mobile/BerandaMobile.html) | [beranda-mobile.webp](file:///d:/Kuliah_Semester3/Design_web/UAS_PROJECT_AHMAD-YAMANI/design/screenshots/beranda-mobile.webp) | Versi responsif satu kolom `360px` |
| Daftar Berita | `1280×2083` | [DaftarBerita.html](file:///d:/Kuliah_Semester3/Design_web/UAS_PROJECT_AHMAD-YAMANI/design/screens/daftar-berita/DaftarBerita.html) | [daftar-berita.webp](file:///d:/Kuliah_Semester3/Design_web/UAS_PROJECT_AHMAD-YAMANI/design/screenshots/daftar-berita.webp) | Berita sorotan, pencarian/filter kategori, daftar berita, paginasi |
| Detail Berita | `1280×2217` | [DetailBerita.html](file:///d:/Kuliah_Semester3/Design_web/UAS_PROJECT_AHMAD-YAMANI/design/screens/detail-berita/DetailBerita.html) | [detail-berita.webp](file:///d:/Kuliah_Semester3/Design_web/UAS_PROJECT_AHMAD-YAMANI/design/screenshots/detail-berita.webp) | Artikel editorial lebar nyaman, gambar utama, berita terkait |
| Daftar Lowongan | `1280×1343` | [DaftarLowongan.html](file:///d:/Kuliah_Semester3/Design_web/UAS_PROJECT_AHMAD-YAMANI/design/screens/daftar-lowongan/DaftarLowongan.html) | [daftar-lowongan.webp](file:///d:/Kuliah_Semester3/Design_web/UAS_PROJECT_AHMAD-YAMANI/design/screenshots/daftar-lowongan.webp) | Sidebar filter di samping (`aside`) + daftar baris lowongan |
| Detail Lowongan | `1280×1350` | [DetailLowongan.html](file:///d:/Kuliah_Semester3/Design_web/UAS_PROJECT_AHMAD-YAMANI/design/screens/detail-lowongan/DetailLowongan.html) | [detail-lowongan.webp](file:///d:/Kuliah_Semester3/Design_web/UAS_PROJECT_AHMAD-YAMANI/design/screenshots/detail-lowongan.webp) | Ringkasan posisi, deskripsi, panel info & tombol tautan lamar |
| Direktori Alumni | `1280×1637` | [DirektoriAlumni.html](file:///d:/Kuliah_Semester3/Design_web/UAS_PROJECT_AHMAD-YAMANI/design/screens/direktori-alumni/DirektoriAlumni.html) | [direktori-alumni.webp](file:///d:/Kuliah_Semester3/Design_web/UAS_PROJECT_AHMAD-YAMANI/design/screenshots/direktori-alumni.webp) | Kisi foto alumni, pencarian nama, filter tahun lulus & prodi |
| Login Admin | `1280×1024` | [LoginAdmin.html](file:///d:/Kuliah_Semester3/Design_web/UAS_PROJECT_AHMAD-YAMANI/design/screens/login-admin/LoginAdmin.html) | [login-admin.webp](file:///d:/Kuliah_Semester3/Design_web/UAS_PROJECT_AHMAD-YAMANI/design/screenshots/login-admin.webp) | Layar terbelah dua dengan foto editorial dan formulir login |
| Dashboard Admin | `1280×1024` | [DashboardAdmin.html](file:///d:/Kuliah_Semester3/Design_web/UAS_PROJECT_AHMAD-YAMANI/design/screens/dashboard-admin/DashboardAdmin.html) | [dashboard-admin.webp](file:///d:/Kuliah_Semester3/Design_web/UAS_PROJECT_AHMAD-YAMANI/design/screenshots/dashboard-admin.webp) | Sidebar ramping `240px`, ringkasan metrik, tabel aktivitas terbaru |
| Kelola Data Admin | `1280×1024` | [KelolaDataAdmin.html](file:///d:/Kuliah_Semester3/Design_web/UAS_PROJECT_AHMAD-YAMANI/design/screens/kelola-data-admin/KelolaDataAdmin.html) | [kelola-data-admin.webp](file:///d:/Kuliah_Semester3/Design_web/UAS_PROJECT_AHMAD-YAMANI/design/screenshots/kelola-data-admin.webp) | Tabel interaktif & form CRUD berita, lowongan, dan alumni |

## 10. Konfigurasi Tailwind

Token lengkap siap pakai tersedia di [design/tailwind.config.js](file:///d:/Kuliah_Semester3/Design_web/UAS_PROJECT_AHMAD-YAMANI/design/tailwind.config.js) dan seluruh aset foto referensi di [design/images/](file:///d:/Kuliah_Semester3/Design_web/UAS_PROJECT_AHMAD-YAMANI/design/images).
