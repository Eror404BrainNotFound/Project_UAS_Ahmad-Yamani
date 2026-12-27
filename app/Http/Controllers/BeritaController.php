<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BeritaController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $kategori = trim((string) $request->query('kategori', ''));

        $koleksi = collect($this->berita())->sortByDesc('tanggal')->values();
        $kategoriTersedia = $koleksi->pluck('kategori')->unique()->values()->all();

        $tersaring = $koleksi
            ->when($kategori !== '', fn (Collection $items) => $items->where('kategori', $kategori))
            ->when($q !== '', function (Collection $items) use ($q) {
                $kata = Str::lower($q);

                return $items->filter(function (array $item) use ($kata) {
                    $teks = Str::lower(implode(' ', [
                        $item['judul'],
                        $item['kategori'],
                        $item['ringkasan'],
                        implode(' ', $item['isi']),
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

        $beritaUtama = $halaman === 1 ? $itemHalaman->first() : null;
        $daftarBerita = $beritaUtama ? $itemHalaman->slice(1)->values() : $itemHalaman;

        return view('berita.index', [
            'beritaUtama' => $beritaUtama,
            'daftarBerita' => $daftarBerita,
            'paginasi' => $paginasi,
            'q' => $q,
            'kategori' => $kategori,
            'kategoriTersedia' => $kategoriTersedia,
        ]);
    }

    public function show(string $slug): View
    {
        $koleksi = collect($this->berita());
        $berita = $koleksi->firstWhere('slug', $slug);

        abort_if($berita === null, 404);

        $lainnya = $koleksi->where('slug', '!=', $slug)->values();
        $terkait = $lainnya
            ->where('kategori', $berita['kategori'])
            ->concat($lainnya->where('kategori', '!=', $berita['kategori']))
            ->take(3)
            ->values()
            ->all();

        return view('berita.show', [
            'berita' => $berita,
            'terkait' => $terkait,
        ]);
    }

    private function berita(): array
    {
        return [
            [
                'slug' => 'pekan-karier-temu-alumni-2026',
                'judul' => 'Pekan Karier & Temu Alumni 2026: Merajut Ekosistem Kerja Berkelanjutan',
                'kategori' => 'Sorotan Utama',
                'tanggal' => '2026-12-24',
                'penulis' => 'Redaksi Nusantara',
                'menit_baca' => 6,
                'gambar' => 'images/news_featured.jpg',
                'gambar_alt' => 'Lokakarya mentoring karier di atrium kampus',
                'ringkasan' => 'Lebih dari delapan puluh praktisi industri dan alumni lintas angkatan hadir langsung di Gedung Utama untuk membedah portofolio mahasiswa tingkat akhir dan membuka jalur rekrutmen awal.',
                'isi' => [
                    'Gedung Utama kampus dipenuhi delapan puluh lebih praktisi industri dan alumni lintas angkatan pada Pekan Karier & Temu Alumni 2026. Selama tiga hari, atrium berubah menjadi ruang belajar bersama: mahasiswa tingkat akhir mempresentasikan portofolio, sementara perwakilan perusahaan memberikan umpan balik langsung.',
                    'Ketua Pusat Karier dan Alumni Nusantara menyampaikan bahwa acara tahun ini dirancang bukan sebagai bursa kerja semata, melainkan sebagai jembatan antara ruang kuliah dan kebutuhan nyata industri. Setiap sesi konsultasi menekankan pentingnya kemampuan menarasikan proses kerja, bukan hanya hasil akhir.',
                    'Selain sesi tinjauan portofolio, terselenggara pula forum mentoring sebaya dan diskusi panel tentang keterampilan yang paling dicari pada 2027. Para alumni yang hadir menekankan bahwa kemampuan beradaptasi, komunikasi lintas fungsi, dan keinginan untuk terus belajar menjadi bekal utama di tahun-tahun pertama bekerja.',
                    'Rangkaian acara ditutup dengan penandatanganan kerja sama magang terstruktur bersama enam mitra industri baru. Melalui kerja sama ini, mahasiswa akan mendapatkan pendampingan mentor sejak awal penempatan hingga penyusunan laporan akhir magang.',
                ],
            ],
            [
                'slug' => 'jejak-lulusan-teknik-di-sektor-energi-bersih',
                'judul' => 'Jejak Lulusan Teknik di Sektor Energi Bersih',
                'kategori' => 'Kisah Alumni',
                'tanggal' => '2026-12-19',
                'penulis' => 'Tim Redaksi',
                'menit_baca' => 4,
                'gambar' => 'images/news_thumb_1.jpg',
                'gambar_alt' => 'Insinyur muda energi terbarukan di lapangan',
                'ringkasan' => 'Tiga alumni teknik berbagi cerita tentang peran awal mereka di proyek pembangkit terbarukan dan cara kampus membentuk kebiasaan berpikir sistematis.',
                'isi' => [
                    'Perjalanan karier di sektor energi bersih sering dimulai dari pekerjaan lapangan yang menuntut ketelitian tinggi. Tiga alumni teknik Nusantara yang kini bekerja di proyek pembangkit surya dan mikrohidro berbagi pengalaman mereka menghadapi tantangan tersebut.',
                    'Mereka sepakat bahwa kebiasaan berpikir sistematis yang dilatih selama masa kuliah menjadi bekal paling berharga. Kemampuan membaca data, memetakan risiko, dan menjelaskan keputusan teknis kepada pemangku kepentingan membuat mereka cepat dipercaya memegang tanggung jawab.',
                    'Bagi mahasiswa yang tertarik meniti jalur serupa, para alumni menyarankan untuk aktif mengikuti proyek berbasis masalah nyata, membangun portofolio dokumentasi teknis, dan tidak ragu memanfaatkan direktori alumni untuk mencari mentor.',
                ],
            ],
            [
                'slug' => 'membangun-portofolio-riset-untuk-industri-kreatif',
                'judul' => 'Membangun Portofolio Riset untuk Industri Kreatif',
                'kategori' => 'Panduan Karier',
                'tanggal' => '2026-12-12',
                'penulis' => 'Tim Redaksi',
                'menit_baca' => 6,
                'gambar' => 'images/news_thumb_2.jpg',
                'gambar_alt' => 'Diskusi alumni di kafe',
                'ringkasan' => 'Portofolio yang kuat bukan sekadar kumpulan karya visual, melainkan catatan proses berpikir yang menunjukkan kemampuan riset dan pengambilan keputusan.',
                'isi' => [
                    'Di industri kreatif yang semakin kompetitif, portofolio yang hanya menampilkan hasil akhir mudah tenggelam di antara ratusan lamaran. Perekrut kini mencari bukti kemampuan berpikir: bagaimana sebuah masalah dipahami, alternatif apa yang dipertimbangkan, dan mengapa keputusan tertentu diambil.',
                    'Mulailah dengan menuliskan konteks singkat untuk setiap proyek—tujuan, pengguna, batasan waktu, dan indikator keberhasilan. Sertakan pula proses eksplorasi awal, termasuk versi yang tidak dipakai, karena di sanalah letak pertimbangan desain terlihat.',
                    'Untuk proyek akademik, ubah laporan menjadi narasi studi kasus yang ringkas. Gunakan bahasa yang membumi, hindari jargon berlebihan, dan tutup dengan refleksi tentang apa yang akan dilakukan berbeda jika proyek diulang.',
                    'Terakhir, minta umpan balik dari satu dosen dan satu praktisi. Dua sudut pandang ini biasanya cukup untuk menajamkan cerita portofolio sebelum dikirim ke perusahaan tujuan.',
                ],
            ],
            [
                'slug' => 'menavigasi-tahun-pertama-di-industri-teknologi',
                'judul' => 'Menavigasi Tahun Pertama di Industri Teknologi',
                'kategori' => 'Kisah Alumni',
                'tanggal' => '2026-12-08',
                'penulis' => 'Tim Redaksi',
                'menit_baca' => 5,
                'gambar' => 'images/news_thumb_1.jpg',
                'gambar_alt' => 'Suasana kerja tim teknologi',
                'ringkasan' => 'Catatan reflektif tiga alumni angkatan 2024 tentang transisi dari ruang kuliah ke tim produk multidisiplin.',
                'isi' => [
                    'Tahun pertama bekerja sering terasa seperti belajar bahasa baru. Tiga alumni angkatan 2024 yang kini bergabung di tim produk digital berbagi cara mereka melewati masa transisi tersebut.',
                    'Mereka menekankan pentingnya bertanya di waktu yang tepat. Bertanya setelah mencoba memahami konteks dan mencatat temuan menunjukkan inisiatif, bukan ketidaktahuan. Kebiasaan menulis catatan singkat setelah setiap tugas juga membantu mempercepat pemahaman alur kerja tim.',
                    'Selain keterampilan teknis, kemampuan menerima umpan balik dengan lapang menjadi pembeda utama. Mereka menyarankan mahasiswa untuk membiasakan diri meminta review atas pekerjaan sejak masa kuliah, sekecil apa pun tugasnya.',
                ],
            ],
            [
                'slug' => 'strategi-menghadapi-wawancara-kerja-lintas-industri',
                'judul' => 'Strategi Menghadapi Wawancara Kerja Lintas Industri',
                'kategori' => 'Panduan Karier',
                'tanggal' => '2026-12-03',
                'penulis' => 'Tim Redaksi',
                'menit_baca' => 5,
                'gambar' => 'images/news_featured.jpg',
                'gambar_alt' => 'Sesi latihan wawancara kerja',
                'ringkasan' => 'Wawancara kerja selalu berpijak pada tiga hal: pemahaman diri, pemahaman peran, dan kemampuan menyampaikan cerita secara runtut.',
                'isi' => [
                    'Setiap perusahaan memiliki budaya dan kebutuhan yang berbeda, tetapi hampir semua wawancara kerja menggali tiga hal yang sama: siapa diri Anda, seberapa paham Anda tentang peran yang dilamar, dan bagaimana Anda menyelesaikan masalah.',
                    'Siapkan tiga hingga lima cerita pengalaman yang dapat diputar ulang untuk pertanyaan berbeda. Gunakan kerangka situasi, tugas, tindakan, dan hasil agar cerita tetap ringkas dan terukur. Latih penyampaiannya secara lisan, bukan hanya di dalam kepala.',
                    'Jangan lupa menyiapkan pertanyaan untuk pewawancara. Menanyakan ekspektasi peran, cara tim mengambil keputusan, atau proses onboarding menunjukkan ketertarikan yang tulus terhadap posisi tersebut.',
                ],
            ],
            [
                'slug' => 'kolaborasi-kampus-dan-industri-untuk-magang-terstruktur',
                'judul' => 'Kolaborasi Kampus dan Industri untuk Magang Terstruktur',
                'kategori' => 'Liputan Kampus',
                'tanggal' => '2026-11-27',
                'penulis' => 'Redaksi Nusantara',
                'menit_baca' => 4,
                'gambar' => 'images/facility_3.jpg',
                'gambar_alt' => 'Penandatanganan kerja sama magang di balai seminar',
                'ringkasan' => 'Enam mitra industri bergabung dalam skema magang terstruktur yang menekankan pendampingan mentor dan capaian pembelajaran yang terukur.',
                'isi' => [
                    'Pusat Karier dan Alumni Nusantara menandatangani kerja sama magang terstruktur bersama enam mitra industri di bidang teknologi, arsitektur, dan keuangan. Skema ini menggantikan program magang yang sebelumnya bersifat ad hoc.',
                    'Setiap peserta akan didampingi mentor lapangan dan dosen pembimbing, dengan capaian pembelajaran yang disepakati sejak hari pertama. Evaluasi dilakukan pada pertengahan dan akhir masa magang.',
                    'Mitra industri menyambut baik skema ini karena membantu mereka mengenali talenta potensial lebih awal. Mahasiswa juga memperoleh pengalaman kerja yang lebih terarah dan relevan dengan minat kariernya.',
                ],
            ],
            [
                'slug' => 'alumni-nusantara-bangun-jejaring-mentor-lintas-angkatan',
                'judul' => 'Alumni Nusantara Bangun Jejaring Mentor Lintas Angkatan',
                'kategori' => 'Kisah Alumni',
                'tanggal' => '2026-11-20',
                'penulis' => 'Tim Redaksi',
                'menit_baca' => 4,
                'gambar' => 'images/news_thumb_2.jpg',
                'gambar_alt' => 'Pertemuan komunitas alumni',
                'ringkasan' => 'Program mentoring sebaya menghubungkan alumni yang baru lulus dengan kakak angkatan yang telah berkarya di berbagai industri.',
                'isi' => [
                    'Sebanyak dua puluh empat alumni dari berbagai angkatan terlibat sebagai mentor dalam program mentoring sebaya yang digelar Pusat Karier dan Alumni Nusantara. Program ini menghubungkan lulusan baru dengan kakak angkatan sesuai bidang minat.',
                    'Selama delapan pekan, peserta dan mentor bertemu secara daring setiap dua pekan untuk membahas target karier, penyusunan portofolio, dan strategi membangun jejaring profesional.',
                    'Direktori alumni menjadi pintu masuk utama program ini. Melalui pencarian berdasarkan program studi dan tahun lulus, peserta dapat menemukan mentor yang relevan dengan jalur karier yang ingin ditempuh.',
                ],
            ],
            [
                'slug' => 'peta-karier-bidang-data-dan-kecerdasan-artifisial',
                'judul' => 'Peta Karier di Bidang Data dan Kecerdasan Artifisial',
                'kategori' => 'Panduan Karier',
                'tanggal' => '2026-11-14',
                'penulis' => 'Tim Redaksi',
                'menit_baca' => 6,
                'gambar' => 'images/hero_arch_2.jpg',
                'gambar_alt' => 'Alumni berdiskusi tentang proyek data',
                'ringkasan' => 'Dari analis data hingga insinyur machine learning, bidang data menawarkan beragam jalur dengan keterampilan dasar yang saling beririsan.',
                'isi' => [
                    'Bidang data sering digambarkan sebagai satu profesi tunggal, padahal di dalamnya terdapat beragam peran dengan fokus yang berbeda. Analis data menekankan pemahaman konteks bisnis dan penyajian wawasan, sementara insinyur data fokus pada keandalan aliran dan penyimpanan data.',
                    'Di sisi lain, peran machine learning dan kecerdasan artifisial membutuhkan pemahaman statistika, pemodelan, serta kemampuan menerjemahkan model menjadi layanan yang dapat digunakan.',
                    'Fondasi yang perlu dibangun sejak kuliah relatif serupa: statistika, pemrograman, basis data, dan kemampuan komunikasi. Mahasiswa disarankan memilih satu jalur utama sambil memahami cara kerja peran lain agar dapat berkolaborasi lintas fungsi.',
                ],
            ],
        ];
    }
}
