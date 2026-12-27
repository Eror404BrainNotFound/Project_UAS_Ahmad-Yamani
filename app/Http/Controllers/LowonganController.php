<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LowonganController extends Controller
{
    private const JENIS_PEKERJAAN = ['Penuh Waktu', 'Paruh Waktu', 'Magang'];

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $jenis = trim((string) $request->query('jenis', ''));

        $semuaAktif = $this->lowonganAktif();

        $jumlahPerJenis = collect(self::JENIS_PEKERJAAN)
            ->mapWithKeys(fn (string $item) => [$item => $semuaAktif->where('jenis', $item)->count()])
            ->all();

        $tersaring = $semuaAktif
            ->when($jenis !== '' && in_array($jenis, self::JENIS_PEKERJAAN, true), fn (Collection $items) => $items->where('jenis', $jenis))
            ->when($q !== '', function (Collection $items) use ($q) {
                $kata = Str::lower($q);

                return $items->filter(function (array $item) use ($kata) {
                    $teks = Str::lower(implode(' ', [
                        $item['judul'],
                        $item['perusahaan'],
                        $item['lokasi'],
                        $item['jenis'],
                    ]));

                    return Str::contains($teks, $kata);
                });
            })
            ->values();

        $perHalaman = 5;
        $halaman = (int) LengthAwarePaginator::resolveCurrentPage('page');
        $itemHalaman = $tersaring->forPage($halaman, $perHalaman)->values();

        $paginasi = new LengthAwarePaginator(
            $itemHalaman,
            $tersaring->count(),
            $perHalaman,
            $halaman,
            [
                'path' => $request->url(),
                'query' => $request->except('page'),
            ]
        );

        return view('lowongan.index', [
            'lowongan' => $paginasi,
            'q' => $q,
            'jenis' => $jenis,
            'jenisTersedia' => self::JENIS_PEKERJAAN,
            'jumlahPerJenis' => $jumlahPerJenis,
            'totalAktif' => $semuaAktif->count(),
        ]);
    }

    public function show(string $slug): View
    {
        $aktif = $this->lowonganAktif();
        $lowongan = $aktif->firstWhere('slug', $slug);

        abort_if($lowongan === null, 404);

        $lainnya = $aktif->where('slug', '!=', $slug)->take(3)->values()->all();

        return view('lowongan.show', [
            'lowongan' => $lowongan,
            'lainnya' => $lainnya,
        ]);
    }

    private function lowonganAktif(): Collection
    {
        $hariIni = Carbon::today();

        return collect($this->lowongan())
            ->filter(function (array $item) use ($hariIni) {
                return $item['status_aktif']
                    && Carbon::parse($item['batas_lamaran'])->startOfDay()->gte($hariIni);
            })
            ->sortBy('batas_lamaran')
            ->values();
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
                'deskripsi' => "Anda akan bergabung dengan tim riset yang mengkaji isu pembangunan daerah, ketimpangan wilayah, dan efektivitas program publik.\n\nPosisi ini mencakup pengumpulan data lapangan, analisis kuantitatif dan kualitatif, serta penyusunan rekomendasi kebijakan yang dapat ditindaklanjuti.\n\nKandidat diharapkan memiliki kemampuan menulis yang kuat, terbiasa bekerja dengan data, dan mampu menjelaskan temuan kepada audiens yang beragam.",
                'batas_lamaran' => '2027-01-15',
                'tautan_lamar' => 'https://contoh.karier.id/lamar/analis-riset-kebijakan-publik',
                'logo' => null,
                'status_aktif' => true,
            ],
            [
                'slug' => 'product-designer-junior-mid',
                'judul' => 'Product Designer (Junior–Mid)',
                'perusahaan' => 'Karya Digital Finansial',
                'lokasi' => 'Bandung (Hibrida)',
                'jenis' => 'Penuh Waktu',
                'deskripsi' => "Tim produk kami sedang mengembangkan pengalaman keuangan yang lebih sederhana bagi pengguna muda. Anda akan terlibat sejak riset pengguna, perancangan alur, hingga uji kegunaan.\n\nKandidat diharapkan memiliki portofolio studi kasus yang menunjukkan proses berpikir desain dan mampu berkolaborasi erat dengan tim produk serta rekayasa.\n\nPengalaman menggunakan sistem desain dan melakukan riset pengguna dasar menjadi nilai tambah.",
                'batas_lamaran' => '2027-01-20',
                'tautan_lamar' => 'https://contoh.karier.id/lamar/product-designer',
                'logo' => null,
                'status_aktif' => true,
            ],
            [
                'slug' => 'insinyur-energi-terbarukan',
                'judul' => 'Insinyur Energi Terbarukan',
                'perusahaan' => 'PT Surya Hijau Mandiri',
                'lokasi' => 'Surabaya',
                'jenis' => 'Penuh Waktu',
                'deskripsi' => "Anda akan mendukung perencanaan teknis dan pengawasan proyek pembangkit energi terbarukan di Jawa Timur.\n\nTanggung jawab mencakup evaluasi kelayakan teknis, koordinasi dengan kontraktor, dan penyusunan laporan kemajuan proyek.\n\nKandidat diharapkan memahami dasar sistem kelistrikan, mampu membaca gambar teknis, dan bersedia melakukan kunjungan lapangan secara berkala.",
                'batas_lamaran' => '2026-12-31',
                'tautan_lamar' => 'https://contoh.karier.id/lamar/insinyur-energi-terbarukan',
                'logo' => null,
                'status_aktif' => true,
            ],
            [
                'slug' => 'program-magang-riset-arsitektur',
                'judul' => 'Program Magang Riset Arsitektur',
                'perusahaan' => 'Studio Ruang Tropis',
                'lokasi' => 'Yogyakarta',
                'jenis' => 'Magang',
                'deskripsi' => "Program magang enam bulan ini mengajak mahasiswa tingkat akhir dan lulusan baru untuk terlibat dalam riset desain pasif dan kenyamanan termal bangunan tropis.\n\nPeserta akan membantu pengumpulan data lapangan, pembuatan model, dan penyusunan kajian yang akan dipublikasikan studio.\n\nKandidat diharapkan terbiasa menggunakan perangkat pemodelan arsitektur dan memiliki rasa ingin tahu yang tinggi terhadap isu keberlanjutan.",
                'batas_lamaran' => '2027-02-10',
                'tautan_lamar' => 'https://contoh.karier.id/lamar/magang-riset-arsitektur',
                'logo' => null,
                'status_aktif' => true,
            ],
            [
                'slug' => 'backend-engineer-go-postgresql',
                'judul' => 'Backend Engineer (Go & PostgreSQL)',
                'perusahaan' => 'PT Logistik Pangan Nusantara',
                'lokasi' => 'Remote',
                'jenis' => 'Penuh Waktu',
                'deskripsi' => "Anda akan merancang dan memelihara layanan backend yang mendukung distribusi pangan lintas wilayah.\n\nPekerjaan mencakup pengembangan API, optimasi basis data PostgreSQL, pemantauan ketersediaan layanan, serta kolaborasi dengan tim produk dan operasi.\n\nKandidat diharapkan terbiasa menulis kode Go yang teruji, memahami dasar sistem terdistribusi, dan mampu bekerja secara mandiri dalam tim yang tersebar.",
                'batas_lamaran' => '2027-01-25',
                'tautan_lamar' => 'https://contoh.karier.id/lamar/backend-engineer',
                'logo' => null,
                'status_aktif' => true,
            ],
            [
                'slug' => 'content-writer-social-media-specialist',
                'judul' => 'Content Writer & Social Media Specialist',
                'perusahaan' => 'Studio Ruang Tropis',
                'lokasi' => 'Yogyakarta (Hibrida)',
                'jenis' => 'Paruh Waktu',
                'deskripsi' => "Studio kami membutuhkan penulis konten untuk mengelola kanal media sosial dan publikasi proyek arsitektur.\n\nAnda akan menyusun kalender konten, menulis narasi proyek, serta berkoordinasi dengan tim desain untuk menghasilkan materi visual yang selaras.\n\nKandidat diharapkan memiliki kemampuan menulis kreatif dalam bahasa Indonesia, memahami tren media sosial, dan mampu bekerja paruh waktu tiga hari dalam sepekan.",
                'batas_lamaran' => '2027-01-18',
                'tautan_lamar' => 'https://contoh.karier.id/lamar/content-writer',
                'logo' => null,
                'status_aktif' => true,
            ],
            [
                'slug' => 'data-analyst-magang',
                'judul' => 'Data Analyst (Magang)',
                'perusahaan' => 'Karya Digital Finansial',
                'lokasi' => 'Bandung',
                'jenis' => 'Magang',
                'deskripsi' => "Program magang ini sudah ditutup karena batas lamaran telah berakhir.",
                'batas_lamaran' => '2026-12-20',
                'tautan_lamar' => 'https://contoh.karier.id/lamar/data-analyst',
                'logo' => null,
                'status_aktif' => true,
            ],
            [
                'slug' => 'administrator-jaringan',
                'judul' => 'Administrator Jaringan',
                'perusahaan' => 'PT Logistik Pangan Nusantara',
                'lokasi' => 'Surabaya',
                'jenis' => 'Penuh Waktu',
                'deskripsi' => "Posisi ini sedang tidak dibuka untuk umum.",
                'batas_lamaran' => '2027-03-01',
                'tautan_lamar' => 'https://contoh.karier.id/lamar/administrator-jaringan',
                'logo' => null,
                'status_aktif' => false,
            ],
        ];
    }
}
