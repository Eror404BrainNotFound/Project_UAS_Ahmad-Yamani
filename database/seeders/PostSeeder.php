<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Seed berita dan pengumuman contoh.
     */
    public function run(): void
    {
        $admin = User::query()->where('role', User::ROLE_ADMIN)->first()
            ?? User::factory()->admin()->create();

        $berita = [
            [
                'slug' => 'pekan-karier-temu-alumni-2026',
                'judul' => 'Pekan Karier & Temu Alumni 2026: Merajut Ekosistem Kerja Berkelanjutan',
                'kategori' => 'Sorotan Utama',
                'ringkasan' => 'Lebih dari delapan puluh praktisi industri dan alumni lintas angkatan hadir langsung di Gedung Utama untuk membedah portofolio mahasiswa tingkat akhir dan membuka jalur rekrutmen awal.',
                'isi' => "Gedung Utama kampus dipenuhi delapan puluh lebih praktisi industri dan alumni lintas angkatan pada Pekan Karier & Temu Alumni 2026. Selama tiga hari, atrium berubah menjadi ruang belajar bersama.\n\nKetua Pusat Karier dan Alumni Nusantara menyampaikan bahwa acara tahun ini dirancang sebagai jembatan antara ruang kuliah dan kebutuhan nyata industri.\n\nRangkaian acara ditutup dengan penandatanganan kerja sama magang terstruktur bersama enam mitra industri baru.",
                'gambar' => 'images/news_featured.jpg',
                'gambar_alt' => 'Lokakarya mentoring karier di atrium kampus',
                'penulis' => 'Redaksi Nusantara',
                'menit_baca' => 6,
                'published_at' => '2026-12-24 08:00:00',
            ],
            [
                'slug' => 'jejak-lulusan-teknik-di-sektor-energi-bersih',
                'judul' => 'Jejak Lulusan Teknik di Sektor Energi Bersih',
                'kategori' => 'Kisah Alumni',
                'ringkasan' => 'Tiga alumni teknik berbagi cerita tentang peran awal mereka di proyek pembangkit terbarukan dan cara kampus membentuk kebiasaan berpikir sistematis.',
                'isi' => "Tiga alumni teknik berbagi cerita tentang peran awal mereka di proyek pembangkit terbarukan.\n\nMereka menekankan pentingnya kebiasaan berpikir sistematis yang dibangun selama kuliah.",
                'gambar' => 'images/news_thumb_1.jpg',
                'gambar_alt' => 'Insinyur muda energi terbarukan di lapangan',
                'penulis' => 'Tim Redaksi',
                'menit_baca' => 4,
                'published_at' => '2026-12-19 08:00:00',
            ],
            [
                'slug' => 'membangun-portofolio-riset-untuk-industri-kreatif',
                'judul' => 'Membangun Portofolio Riset untuk Industri Kreatif',
                'kategori' => 'Panduan Karier',
                'ringkasan' => 'Portofolio yang kuat bukan sekadar kumpulan karya visual, melainkan catatan proses berpikir yang menunjukkan kemampuan riset dan pengambilan keputusan.',
                'isi' => "Portofolio yang kuat menampilkan proses berpikir di balik setiap karya.\n\nGunakan studi kasus untuk menjelaskan masalah, pendekatan, dan hasil yang dicapai.",
                'gambar' => 'images/news_thumb_2.jpg',
                'gambar_alt' => 'Diskusi alumni di kafe',
                'penulis' => 'Tim Redaksi',
                'menit_baca' => 6,
                'published_at' => '2026-12-12 08:00:00',
            ],
            [
                'slug' => 'menavigasi-tahun-pertama-di-industri-teknologi',
                'judul' => 'Menavigasi Tahun Pertama di Industri Teknologi',
                'kategori' => 'Kisah Alumni',
                'ringkasan' => 'Alumni berbagi strategi membangun kepercayaan diri, kebiasaan belajar, dan hubungan kerja pada tahun pertama berkarier.',
                'isi' => "Tahun pertama bekerja adalah masa transisi dari dunia kuliah ke ritme kerja profesional.\n\nAlumni menyarankan untuk aktif bertanya, mencatat pembelajaran, dan membangun relasi lintas tim.",
                'gambar' => 'images/news_thumb_1.jpg',
                'gambar_alt' => 'Alumni bekerja di kantor teknologi',
                'penulis' => 'Tim Redaksi',
                'menit_baca' => 5,
                'published_at' => '2026-12-08 08:00:00',
            ],
            [
                'slug' => 'strategi-menghadapi-wawancara-kerja-lintas-industri',
                'judul' => 'Strategi Menghadapi Wawancara Kerja Lintas Industri',
                'kategori' => 'Panduan Karier',
                'ringkasan' => 'Wawancara kerja selalu berpijak pada tiga hal: pemahaman diri, pemahaman peran, dan kemampuan menyampaikan cerita secara runtut.',
                'isi' => "Siapkan tiga hingga lima cerita pengalaman dengan kerangka situasi, tugas, tindakan, dan hasil.\n\nLatih penyampaian secara lisan dan siapkan pertanyaan untuk pewawancara.",
                'gambar' => 'images/news_featured.jpg',
                'gambar_alt' => 'Sesi latihan wawancara kerja',
                'penulis' => 'Tim Redaksi',
                'menit_baca' => 5,
                'published_at' => '2026-12-03 08:00:00',
            ],
            [
                'slug' => 'kolaborasi-kampus-dan-industri-untuk-magang-terstruktur',
                'judul' => 'Kolaborasi Kampus dan Industri untuk Magang Terstruktur',
                'kategori' => 'Liputan Kampus',
                'ringkasan' => 'Enam mitra industri bergabung dalam skema magang terstruktur yang menekankan pendampingan mentor dan capaian pembelajaran yang terukur.',
                'isi' => "Pusat Karier dan Alumni Nusantara menandatangani kerja sama magang terstruktur bersama enam mitra industri.\n\nSetiap peserta didampingi mentor lapangan dan dosen pembimbing dengan capaian pembelajaran yang disepakati.",
                'gambar' => 'images/facility_3.jpg',
                'gambar_alt' => 'Penandatanganan kerja sama magang di balai seminar',
                'penulis' => 'Redaksi Nusantara',
                'menit_baca' => 4,
                'published_at' => '2026-11-27 08:00:00',
            ],
            [
                'slug' => 'alumni-nusantara-bangun-jejaring-mentor-lintas-angkatan',
                'judul' => 'Alumni Nusantara Bangun Jejaring Mentor Lintas Angkatan',
                'kategori' => 'Kisah Alumni',
                'ringkasan' => 'Program mentoring sebaya menghubungkan alumni yang baru lulus dengan kakak angkatan yang telah berkarya di berbagai industri.',
                'isi' => "Sebanyak dua puluh empat alumni terlibat sebagai mentor dalam program mentoring sebaya.\n\nDirektori alumni menjadi pintu masuk utama untuk menemukan mentor sesuai program studi dan tahun lulus.",
                'gambar' => 'images/news_thumb_2.jpg',
                'gambar_alt' => 'Pertemuan komunitas alumni',
                'penulis' => 'Tim Redaksi',
                'menit_baca' => 4,
                'published_at' => '2026-11-20 08:00:00',
            ],
            [
                'slug' => 'peta-karier-bidang-data-dan-kecerdasan-artifisial',
                'judul' => 'Peta Karier di Bidang Data dan Kecerdasan Artifisial',
                'kategori' => 'Panduan Karier',
                'ringkasan' => 'Dari analis data hingga insinyur machine learning, bidang data menawarkan beragam jalur dengan keterampilan dasar yang saling beririsan.',
                'isi' => "Bidang data mencakup beragam peran dengan fokus yang berbeda, mulai analis data hingga insinyur machine learning.\n\nFondasi statistika, pemrograman, basis data, dan komunikasi tetap diperlukan di setiap jalur.",
                'gambar' => 'images/hero_arch_2.jpg',
                'gambar_alt' => 'Alumni berdiskusi tentang proyek data',
                'penulis' => 'Tim Redaksi',
                'menit_baca' => 6,
                'published_at' => '2026-11-14 08:00:00',
            ],
        ];

        foreach ($berita as $item) {
            Post::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'user_id' => $admin->id,
                    'type' => Post::TYPE_BERITA,
                    'judul' => $item['judul'],
                    'kategori' => $item['kategori'],
                    'ringkasan' => $item['ringkasan'],
                    'isi' => $item['isi'],
                    'gambar' => $item['gambar'],
                    'gambar_alt' => $item['gambar_alt'],
                    'penulis' => $item['penulis'],
                    'menit_baca' => $item['menit_baca'],
                    'penting' => false,
                    'status_aktif' => true,
                    'published_at' => $item['published_at'],
                ]
            );
        }

        $pengumuman = [
            [
                'slug' => 'batas-akhir-tracer-study-angkatan-2024',
                'judul' => 'Batas Akhir Pengisian Tracer Study Angkatan 2024',
                'kategori' => 'Tracer Study',
                'ringkasan' => 'Pembaruan status pekerjaan alumni angkatan 2024 melalui tautan sistem informasi tracer study. Pengisian dilakukan paling lambat 28 Januari 2027 pukul 23.59 WIB.',
                'penting' => false,
                'published_at' => '2026-12-27 08:00:00',
            ],
            [
                'slug' => 'rekrutmen-kampus-pt-bank-mandiri-mitra',
                'judul' => 'Rekrutmen Kampus PT Bank Mandiri & Mitra',
                'kategori' => 'Rekrutmen',
                'ringkasan' => 'Sesi pemaparan Officer Development Program di Auditorium Lantai 2 Gedung Utama. Terbuka bagi mahasiswa tingkat akhir dan alumni lulusan 2025-2026.',
                'penting' => true,
                'published_at' => '2026-12-20 08:00:00',
            ],
            [
                'slug' => 'pembukaan-beasiswa-persiapan-karier-global',
                'judul' => 'Pembukaan Beasiswa Persiapan Karier Global',
                'kategori' => 'Beasiswa',
                'ringkasan' => 'Pendaftaran program bimbingan dan sertifikasi internasional untuk lulusan 2025-2026. Kuota terbatas untuk 40 peserta.',
                'penting' => true,
                'published_at' => '2026-12-15 08:00:00',
            ],
            [
                'slug' => 'jadwal-layanan-konseling-karier-libur-akhir-tahun',
                'judul' => 'Jadwal Layanan Konseling Karier Libur Akhir Tahun',
                'kategori' => 'Layanan',
                'ringkasan' => 'Layanan konseling tatap muka beroperasi terbatas pada 24 Desember 2026 hingga 2 Januari 2027. Konsultasi daring tetap tersedia sesuai jadwal konselor.',
                'penting' => false,
                'published_at' => '2026-12-10 08:00:00',
            ],
            [
                'slug' => 'pendaftaran-program-mentoring-alumni-batch-7',
                'judul' => 'Pendaftaran Program Mentoring Alumni Batch 7',
                'kategori' => 'Karier',
                'ringkasan' => 'Program mentoring sebaya delapan pekan bersama alumni lintas angkatan dibuka untuk 40 mahasiswa tingkat akhir dan lulusan baru.',
                'penting' => false,
                'published_at' => '2026-12-05 08:00:00',
            ],
            [
                'slug' => 'lokakarya-penyusunan-portofolio-dan-cv-ats',
                'judul' => 'Lokakarya Penyusunan Portofolio dan CV ATS',
                'kategori' => 'Karier',
                'ringkasan' => 'Lokakarya terbuka di Balai Seminar Lantai 1. Peserta diminta membawa draf CV dan portofolio untuk ditinjau langsung bersama konselor.',
                'penting' => false,
                'published_at' => '2026-11-28 08:00:00',
            ],
        ];

        foreach ($pengumuman as $item) {
            Post::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'user_id' => $admin->id,
                    'type' => Post::TYPE_PENGUMUMAN,
                    'judul' => $item['judul'],
                    'kategori' => $item['kategori'],
                    'ringkasan' => $item['ringkasan'],
                    'isi' => $item['ringkasan'],
                    'gambar' => null,
                    'gambar_alt' => null,
                    'penulis' => 'Pusat Karier & Alumni Nusantara',
                    'menit_baca' => null,
                    'penting' => $item['penting'],
                    'status_aktif' => true,
                    'published_at' => $item['published_at'],
                ]
            );
        }
    }
}
