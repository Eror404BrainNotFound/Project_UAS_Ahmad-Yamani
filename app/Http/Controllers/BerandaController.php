<?php

namespace App\Http\Controllers;

use Illuminate\Support\Carbon;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function index(): View
    {
        $hariIni = Carbon::today();

        $lowonganTerbaru = collect($this->lowongan())
            ->filter(fn (array $item) => $item['status_aktif'] && Carbon::parse($item['batas_lamaran'])->startOfDay()->gte($hariIni))
            ->sortBy('batas_lamaran')
            ->take(4)
            ->values()
            ->all();

        $berita = $this->berita();

        return view('beranda', [
            'heroSlides' => $this->heroSlides(),
            'statistik' => $this->statistik(),
            'sambutan' => $this->sambutan(),
            'lowonganTerbaru' => $lowonganTerbaru,
            'beritaUtama' => $berita[0],
            'beritaPendamping' => array_slice($berita, 1, 2),
            'pengumuman' => array_slice($this->pengumuman(), 0, 3),
            'visiMisi' => $this->visiMisi(),
            'programStudi' => $this->programStudi(),
            'fasilitas' => $this->fasilitas(),
            'testimoni' => $this->testimoni(),
        ]);
    }

    private function heroSlides(): array
    {
        return [
            [
                'gambar' => 'images/hero_arch_1.jpg',
                'alt' => 'Mahasiswa dan alumni muda berdiskusi di ruang kerja Nusantara',
                'caption' => 'Kolaborasi lintas disiplin di Ruang Karier Nusantara',
            ],
            [
                'gambar' => 'images/hero_arch_2.jpg',
                'alt' => 'Lulusan Nusantara di studio arsitektur modern',
                'caption' => 'Alumni Nusantara berkarya di studio desain terkemuka',
            ],
        ];
    }

    private function statistik(): array
    {
        return [
            ['angka' => '148+', 'label' => 'Lowongan aktif bulan ini'],
            ['angka' => '12.400', 'label' => 'Alumni terhubung'],
            ['angka' => '310', 'label' => 'Mitra industri'],
        ];
    }

    private function sambutan(): array
    {
        return [
            'nama' => 'Prof. Dr. Hendrawan Kusuma',
            'jabatan' => 'Direktur Pusat Karier & Alumni Nusantara',
            'foto' => 'images/rector_portrait.jpg',
            'kutipan' => 'Karier bukan sekadar daftar pekerjaan yang kita lamar setelah wisuda, melainkan percakapan panjang antara rasa ingin tahu intelektual dan kontribusi nyata bagi masyarakat.',
            'paragraf' => 'Kami membangun portal ini sebagai ruang temu yang tenang namun hidup—tempat mahasiswa menempa kesiapan diri, dan alumni kembali berbagi pengalaman berharga.',
        ];
    }

    private function lowongan(): array
    {
        return [
            [
                'slug' => 'analis-riset-kebijakan-publik',
                'judul' => 'Analis Riset Kebijakan Publik',
                'perusahaan' => 'Lembaga Kajian Pembangunan Nusantara',
                'lokasi' => 'Jakarta Pusat',
                'jenis' => 'Penuh Waktu',
                'batas_lamaran' => '2027-01-15',
                'status_aktif' => true,
            ],
            [
                'slug' => 'product-designer-junior-mid',
                'judul' => 'Product Designer (Junior–Mid)',
                'perusahaan' => 'Karya Digital Finansial',
                'lokasi' => 'Bandung (Hibrida)',
                'jenis' => 'Penuh Waktu',
                'batas_lamaran' => '2027-01-20',
                'status_aktif' => true,
            ],
            [
                'slug' => 'insinyur-energi-terbarukan',
                'judul' => 'Insinyur Energi Terbarukan',
                'perusahaan' => 'PT Surya Hijau Mandiri',
                'lokasi' => 'Surabaya',
                'jenis' => 'Penuh Waktu',
                'batas_lamaran' => '2026-12-31',
                'status_aktif' => true,
            ],
            [
                'slug' => 'program-magang-riset-arsitektur',
                'judul' => 'Program Magang Riset Arsitektur',
                'perusahaan' => 'Studio Ruang Tropis',
                'lokasi' => 'Yogyakarta',
                'jenis' => 'Magang',
                'batas_lamaran' => '2027-02-10',
                'status_aktif' => true,
            ],
            [
                'slug' => 'backend-engineer-go-postgresql',
                'judul' => 'Backend Engineer (Go & PostgreSQL)',
                'perusahaan' => 'PT Logistik Pangan Nusantara',
                'lokasi' => 'Remote',
                'jenis' => 'Penuh Waktu',
                'batas_lamaran' => '2027-01-25',
                'status_aktif' => true,
            ],
        ];
    }

    private function berita(): array
    {
        return [
            [
                'slug' => 'pekan-karier-temu-alumni-2026',
                'judul' => 'Pekan Karier & Temu Alumni 2026: Merajut Ekosistem Kerja Berkelanjutan',
                'kategori' => 'Sorotan Utama',
                'tanggal' => '2026-12-24',
                'ringkasan' => 'Lebih dari delapan puluh praktisi industri dan alumni lintas angkatan hadir langsung di Gedung Utama untuk membedah portofolio mahasiswa tingkat akhir dan membuka jalur rekrutmen awal.',
                'gambar' => 'images/news_featured.jpg',
                'gambar_alt' => 'Lokakarya mentoring karier di atrium kampus',
                'menit_baca' => 6,
            ],
            [
                'slug' => 'jejak-lulusan-teknik-di-sektor-energi-bersih',
                'judul' => 'Jejak Lulusan Teknik di Sektor Energi Bersih',
                'kategori' => 'Kisah Alumni',
                'tanggal' => '2026-12-19',
                'ringkasan' => 'Tiga alumni teknik berbagi cerita tentang peran awal mereka di proyek pembangkit terbarukan dan cara kampus membentuk kebiasaan berpikir sistematis.',
                'gambar' => 'images/news_thumb_1.jpg',
                'gambar_alt' => 'Insinyur muda energi terbarukan di lapangan',
                'menit_baca' => 4,
            ],
            [
                'slug' => 'membangun-portofolio-riset-untuk-industri-kreatif',
                'judul' => 'Membangun Portofolio Riset untuk Industri Kreatif',
                'kategori' => 'Panduan Karier',
                'tanggal' => '2026-12-12',
                'ringkasan' => 'Portofolio yang kuat bukan sekadar kumpulan karya visual, melainkan catatan proses berpikir yang menunjukkan kemampuan riset dan pengambilan keputusan.',
                'gambar' => 'images/news_thumb_2.jpg',
                'gambar_alt' => 'Diskusi alumni di kafe',
                'menit_baca' => 6,
            ],
        ];
    }

    private function pengumuman(): array
    {
        return [
            [
                'tanggal' => '2027-01-05',
                'kategori' => 'Beasiswa',
                'judul' => 'Pembukaan Beasiswa Persiapan Karier Global',
                'ringkasan' => 'Pendaftaran program bimbingan sertifikasi internasional untuk lulusan 2025–2026.',
            ],
            [
                'tanggal' => '2027-01-14',
                'kategori' => 'Rekrutmen',
                'judul' => 'Rekrutmen Kampus PT Bank Mandiri & Mitra',
                'ringkasan' => 'Sesi pemaparan Officer Development Program di Auditorium Lantai 2.',
            ],
            [
                'tanggal' => '2027-01-28',
                'kategori' => 'Tracer Study',
                'judul' => 'Batas Akhir Pengisian Tracer Study Angkatan 2024',
                'ringkasan' => 'Pembaruan status pekerjaan alumni melalui tautan sistem informasi.',
            ],
        ];
    }

    private function visiMisi(): array
    {
        return [
            [
                'nomor' => '01',
                'judul' => 'Visi Pengembangan Talenta',
                'deskripsi' => 'Menjadi pusat rujukan pengembangan karier dan jejaring alumni yang melahirkan profesional berintegritas, adaptif, serta berdampak bagi pembangunan nasional.',
            ],
            [
                'nomor' => '02',
                'judul' => 'Kemitraan Industri Bermakna',
                'deskripsi' => 'Menyelaraskan kurikulum dan kesiapan kerja mahasiswa melalui program magang terstruktur, kuliah praktisi, dan riset terapan bersama mitra industri.',
            ],
            [
                'nomor' => '03',
                'judul' => 'Jejaring Alumni Lintas Generasi',
                'deskripsi' => 'Merawat ikatan alumni di dalam dan luar negeri melalui direktori terpadu, forum mentoring sebaya, dan pendataan tracer study yang akurat.',
            ],
        ];
    }

    private function programStudi(): array
    {
        return [
            [
                'nama' => 'Teknik Informatika & Sains Data',
                'deskripsi' => 'Lulusan berfokus pada rekayasa perangkat lunak, arsitektur sistem awan, kecerdasan buatan terapan, dan analitika data bisnis.',
                'terserap' => '94% terserap dalam 6 bulan',
                'mitra' => '64 mitra teknologi',
            ],
            [
                'nama' => 'Arsitektur & Perencanaan Wilayah',
                'deskripsi' => 'Menyiapkan perancang ruang berkelanjutan, perencana tata kota, dan konsultan infrastruktur ramah iklim.',
                'terserap' => '91% terserap dalam 6 bulan',
                'mitra' => '38 biro arsitektur',
            ],
            [
                'nama' => 'Ekonomi Pembangunan & Kebijakan Publik',
                'deskripsi' => 'Berkarier di lembaga riset kebijakan, perbankan nasional, organisasi internasional, dan konsultansi strategi.',
                'terserap' => '89% terserap dalam 6 bulan',
                'mitra' => '42 institusi riset & keuangan',
            ],
            [
                'nama' => 'Desain Komunikasi Visual',
                'deskripsi' => 'Mencetak desainer produk digital, pengarah seni editorial, dan spesialis identitas jenama.',
                'terserap' => '92% terserap dalam 6 bulan',
                'mitra' => '51 studio kreatif',
            ],
        ];
    }

    private function fasilitas(): array
    {
        return [
            [
                'nama' => 'Ruang Konseling Privat',
                'deskripsi' => 'Sesi konsultasi 1-on-1 untuk perencanaan karier dan tinjauan CV.',
                'gambar' => 'images/facility_1.jpg',
                'gambar_alt' => 'Ruang konseling karier yang tenang',
            ],
            [
                'nama' => 'Bilik Wawancara Kedap Suara',
                'deskripsi' => 'Dilengkapi pencahayaan studio dan koneksi berkecepatan tinggi.',
                'gambar' => 'images/facility_2.jpg',
                'gambar_alt' => 'Bilik wawancara daring',
            ],
            [
                'nama' => 'Balai Seminar & Rekrutmen',
                'deskripsi' => 'Kapasitas 220 kursi untuk kuliah tamu industri dan lokakarya.',
                'gambar' => 'images/facility_3.jpg',
                'gambar_alt' => 'Auditorium seminar karier',
            ],
        ];
    }

    private function testimoni(): array
    {
        return [
            [
                'kutipan' => 'Simulasi wawancara dan masukan portofolio dari konselor Pusat Karier membuat saya jauh lebih tenang saat menghadapi proses seleksi di Jakarta.',
                'nama' => 'Nadia Permata, S.Ds.',
                'keterangan' => 'Product Designer di Karya Digital · Angkatan 2022',
                'foto' => 'images/alumni_1.jpg',
            ],
            [
                'kutipan' => 'Direktori alumni membantu saya menemukan mentor yang tepat di bidang energi terbarukan sebelum akhirnya bergabung penuh waktu.',
                'nama' => 'Bima Sakti, S.T.',
                'keterangan' => 'Systems Architect di Surya Hijau · Angkatan 2020',
                'foto' => 'images/alumni_2.jpg',
            ],
        ];
    }
}
