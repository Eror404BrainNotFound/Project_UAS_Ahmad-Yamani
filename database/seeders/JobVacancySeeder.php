<?php

namespace Database\Seeders;

use App\Models\JobVacancy;
use App\Models\User;
use Illuminate\Database\Seeder;

class JobVacancySeeder extends Seeder
{
    /**
     * Seed lowongan kerja contoh, termasuk yang kedaluwarsa dan nonaktif.
     */
    public function run(): void
    {
        $admin = User::query()->where('role', User::ROLE_ADMIN)->first()
            ?? User::factory()->admin()->create();

        $jobs = [
            [
                'slug' => 'analis-riset-kebijakan-publik',
                'judul' => 'Analis Riset Kebijakan Publik',
                'perusahaan' => 'Lembaga Kajian Pembangunan Nusantara',
                'lokasi' => 'Jakarta Pusat',
                'jenis' => JobVacancy::JENIS_PENUH_WAKTU,
                'deskripsi' => "Anda akan bergabung dengan tim riset yang mengkaji isu pembangunan daerah, ketimpangan wilayah, dan efektivitas program publik.\n\nPosisi ini mencakup pengumpulan data lapangan, analisis kuantitatif dan kualitatif, serta penyusunan rekomendasi kebijakan yang dapat ditindaklanjuti.\n\nKandidat diharapkan memiliki kemampuan menulis yang kuat, terbiasa bekerja dengan data, dan mampu menjelaskan temuan kepada audiens yang beragam.",
                'batas_lamaran' => '2027-01-15',
                'tautan_lamar' => 'https://contoh.karier.id/lamar/analis-riset-kebijakan-publik',
                'status_aktif' => true,
            ],
            [
                'slug' => 'product-designer-junior-mid',
                'judul' => 'Product Designer (Junior–Mid)',
                'perusahaan' => 'Karya Digital Finansial',
                'lokasi' => 'Bandung (Hibrida)',
                'jenis' => JobVacancy::JENIS_PENUH_WAKTU,
                'deskripsi' => "Tim produk kami sedang mengembangkan pengalaman keuangan yang lebih sederhana bagi pengguna muda. Anda akan terlibat sejak riset pengguna, perancangan alur, hingga uji kegunaan.\n\nKandidat diharapkan memiliki portofolio studi kasus yang menunjukkan proses berpikir desain dan mampu berkolaborasi erat dengan tim produk serta rekayasa.\n\nPengalaman menggunakan sistem desain dan melakukan riset pengguna dasar menjadi nilai tambah.",
                'batas_lamaran' => '2027-01-20',
                'tautan_lamar' => 'https://contoh.karier.id/lamar/product-designer',
                'status_aktif' => true,
            ],
            [
                'slug' => 'insinyur-energi-terbarukan',
                'judul' => 'Insinyur Energi Terbarukan',
                'perusahaan' => 'PT Surya Hijau Mandiri',
                'lokasi' => 'Surabaya',
                'jenis' => JobVacancy::JENIS_PENUH_WAKTU,
                'deskripsi' => "Anda akan mendukung perencanaan teknis dan pengawasan proyek pembangkit energi terbarukan di Jawa Timur.\n\nTanggung jawab mencakup evaluasi kelayakan teknis, koordinasi dengan kontraktor, dan penyusunan laporan kemajuan proyek.\n\nKandidat diharapkan memahami dasar sistem kelistrikan, mampu membaca gambar teknis, dan bersedia melakukan kunjungan lapangan secara berkala.",
                'batas_lamaran' => '2026-12-31',
                'tautan_lamar' => 'https://contoh.karier.id/lamar/insinyur-energi-terbarukan',
                'status_aktif' => true,
            ],
            [
                'slug' => 'program-magang-riset-arsitektur',
                'judul' => 'Program Magang Riset Arsitektur',
                'perusahaan' => 'Studio Ruang Tropis',
                'lokasi' => 'Yogyakarta',
                'jenis' => JobVacancy::JENIS_MAGANG,
                'deskripsi' => "Program magang enam bulan ini mengajak mahasiswa tingkat akhir dan lulusan baru untuk terlibat dalam riset desain pasif dan kenyamanan termal bangunan tropis.\n\nPeserta akan membantu pengumpulan data lapangan, pembuatan model, dan penyusunan kajian yang akan dipublikasikan studio.\n\nKandidat diharapkan terbiasa menggunakan perangkat pemodelan arsitektur dan memiliki rasa ingin tahu yang tinggi terhadap isu keberlanjutan.",
                'batas_lamaran' => '2027-02-10',
                'tautan_lamar' => 'https://contoh.karier.id/lamar/magang-riset-arsitektur',
                'status_aktif' => true,
            ],
            [
                'slug' => 'backend-engineer-go-postgresql',
                'judul' => 'Backend Engineer (Go & PostgreSQL)',
                'perusahaan' => 'PT Logistik Pangan Nusantara',
                'lokasi' => 'Remote',
                'jenis' => JobVacancy::JENIS_PENUH_WAKTU,
                'deskripsi' => "Anda akan merancang dan memelihara layanan backend yang mendukung distribusi pangan lintas wilayah.\n\nPekerjaan mencakup pengembangan API, optimasi basis data PostgreSQL, pemantauan ketersediaan layanan, serta kolaborasi dengan tim produk dan operasi.\n\nKandidat diharapkan terbiasa menulis kode Go yang teruji, memahami dasar sistem terdistribusi, dan mampu bekerja secara mandiri dalam tim yang tersebar.",
                'batas_lamaran' => '2027-01-25',
                'tautan_lamar' => 'https://contoh.karier.id/lamar/backend-engineer',
                'status_aktif' => true,
            ],
            [
                'slug' => 'content-writer-social-media-specialist',
                'judul' => 'Content Writer & Social Media Specialist',
                'perusahaan' => 'Studio Ruang Tropis',
                'lokasi' => 'Yogyakarta (Hibrida)',
                'jenis' => JobVacancy::JENIS_PARUH_WAKTU,
                'deskripsi' => "Studio kami membutuhkan penulis konten untuk mengelola kanal media sosial dan publikasi proyek arsitektur.\n\nAnda akan menyusun kalender konten, menulis narasi proyek, serta berkoordinasi dengan tim desain untuk menghasilkan materi visual yang selaras.\n\nKandidat diharapkan memiliki kemampuan menulis kreatif dalam bahasa Indonesia, memahami tren media sosial, dan mampu bekerja paruh waktu tiga hari dalam sepekan.",
                'batas_lamaran' => '2027-01-18',
                'tautan_lamar' => 'https://contoh.karier.id/lamar/content-writer',
                'status_aktif' => true,
            ],
            [
                'slug' => 'data-analyst-magang',
                'judul' => 'Data Analyst (Magang)',
                'perusahaan' => 'Karya Digital Finansial',
                'lokasi' => 'Bandung',
                'jenis' => JobVacancy::JENIS_MAGANG,
                'deskripsi' => 'Program magang ini sudah ditutup karena batas lamaran telah berakhir.',
                'batas_lamaran' => '2026-12-20',
                'tautan_lamar' => 'https://contoh.karier.id/lamar/data-analyst',
                'status_aktif' => true,
            ],
            [
                'slug' => 'administrator-jaringan',
                'judul' => 'Administrator Jaringan',
                'perusahaan' => 'PT Logistik Pangan Nusantara',
                'lokasi' => 'Surabaya',
                'jenis' => JobVacancy::JENIS_PENUH_WAKTU,
                'deskripsi' => 'Posisi ini sedang tidak dibuka untuk umum.',
                'batas_lamaran' => '2027-03-01',
                'tautan_lamar' => 'https://contoh.karier.id/lamar/administrator-jaringan',
                'status_aktif' => false,
            ],
        ];

        foreach ($jobs as $item) {
            JobVacancy::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'user_id' => $admin->id,
                    'judul' => $item['judul'],
                    'perusahaan' => $item['perusahaan'],
                    'lokasi' => $item['lokasi'],
                    'jenis' => $item['jenis'],
                    'deskripsi' => $item['deskripsi'],
                    'batas_lamaran' => $item['batas_lamaran'],
                    'tautan_lamar' => $item['tautan_lamar'],
                    'logo' => null,
                    'status_aktif' => $item['status_aktif'],
                ]
            );
        }
    }
}
