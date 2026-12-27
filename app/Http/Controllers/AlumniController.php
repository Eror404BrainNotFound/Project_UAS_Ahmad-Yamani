<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AlumniController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $tahun = trim((string) $request->query('tahun', ''));
        $prodi = trim((string) $request->query('prodi', ''));

        $koleksi = collect($this->alumni());
        $tahunTersedia = $koleksi->pluck('tahun_lulus')->unique()->sortDesc()->values()->all();
        $prodiTersedia = $koleksi->pluck('program_studi')->unique()->sort()->values()->all();

        $tersaring = $koleksi
            ->when($tahun !== '' && in_array($tahun, array_map('strval', $tahunTersedia), true), fn (Collection $items) => $items->filter(fn (array $item) => (string) $item['tahun_lulus'] === $tahun))
            ->when($prodi !== '' && in_array($prodi, $prodiTersedia, true), fn (Collection $items) => $items->where('program_studi', $prodi))
            ->when($q !== '', function (Collection $items) use ($q) {
                $kata = Str::lower($q);

                return $items->filter(fn (array $item) => Str::contains(Str::lower($item['nama']), $kata));
            })
            ->values();

        $perHalaman = 8;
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

        return view('alumni.index', [
            'alumni' => $paginasi,
            'q' => $q,
            'tahun' => $tahun,
            'prodi' => $prodi,
            'tahunTersedia' => $tahunTersedia,
            'prodiTersedia' => $prodiTersedia,
            'totalAlumni' => $koleksi->count(),
        ]);
    }

    /**
     * Data contoh direktori alumni. Sesuai PRD, tidak memuat nomor HP maupun alamat.
     */
    private function alumni(): array
    {
        return [
            [
                'nama' => 'Nadia Permata, S.Ds.',
                'slug' => 'nadia-permata',
                'program_studi' => 'Desain Komunikasi Visual',
                'tahun_lulus' => 2022,
                'pekerjaan' => 'Product Designer',
                'instansi' => 'Karya Digital Finansial',
                'foto' => 'images/alumni_1.jpg',
            ],
            [
                'nama' => 'Bima Sakti, S.T.',
                'slug' => 'bima-sakti',
                'program_studi' => 'Teknik Informatika & Sains Data',
                'tahun_lulus' => 2020,
                'pekerjaan' => 'Systems Architect',
                'instansi' => 'PT Surya Hijau Mandiri',
                'foto' => 'images/alumni_2.jpg',
            ],
            [
                'nama' => 'Siti Rahmawati, S.E.',
                'slug' => 'siti-rahmawati',
                'program_studi' => 'Ekonomi Pembangunan & Kebijakan Publik',
                'tahun_lulus' => 2023,
                'pekerjaan' => 'Analis Kebijakan',
                'instansi' => 'Lembaga Kajian Pembangunan Nusantara',
                'foto' => 'images/alumni_3.jpg',
            ],
            [
                'nama' => 'Dimas Mahendra, S.Ars.',
                'slug' => 'dimas-mahendra',
                'program_studi' => 'Arsitektur & Perencanaan Wilayah',
                'tahun_lulus' => 2021,
                'pekerjaan' => 'Arsitek Prinsipal',
                'instansi' => 'Studio Ruang Tropis',
                'foto' => 'images/alumni_4.jpg',
            ],
            [
                'nama' => 'Farah Aulia, S.Kom.',
                'slug' => 'farah-aulia',
                'program_studi' => 'Teknik Informatika & Sains Data',
                'tahun_lulus' => 2024,
                'pekerjaan' => 'Data Engineer',
                'instansi' => 'PT Logistik Pangan Nusantara',
                'foto' => 'images/hero_arch_2.jpg',
            ],
            [
                'nama' => 'Bagas Pratama, S.E.',
                'slug' => 'bagas-pratama',
                'program_studi' => 'Ekonomi Pembangunan & Kebijakan Publik',
                'tahun_lulus' => 2022,
                'pekerjaan' => 'Analis Riset',
                'instansi' => 'Lembaga Kajian Pembangunan Nusantara',
                'foto' => 'images/alumni_1.jpg',
            ],
            [
                'nama' => 'Larasati Putri, S.Ds.',
                'slug' => 'larasati-putri',
                'program_studi' => 'Desain Komunikasi Visual',
                'tahun_lulus' => 2023,
                'pekerjaan' => 'Brand Designer',
                'instansi' => 'Studio Ruang Tropis',
                'foto' => 'images/alumni_3.jpg',
            ],
            [
                'nama' => 'Rizky Hidayat, S.Ars.',
                'slug' => 'rizky-hidayat',
                'program_studi' => 'Arsitektur & Perencanaan Wilayah',
                'tahun_lulus' => 2020,
                'pekerjaan' => 'Perencana Wilayah',
                'instansi' => 'PT Surya Hijau Mandiri',
                'foto' => 'images/alumni_4.jpg',
            ],
            [
                'nama' => 'Alya Kusuma, S.Kom.',
                'slug' => 'alya-kusuma',
                'program_studi' => 'Teknik Informatika & Sains Data',
                'tahun_lulus' => 2021,
                'pekerjaan' => 'Backend Engineer',
                'instansi' => 'PT Logistik Pangan Nusantara',
                'foto' => 'images/alumni_2.jpg',
            ],
            [
                'nama' => 'Fajar Nugroho, S.E.',
                'slug' => 'fajar-nugroho',
                'program_studi' => 'Ekonomi Pembangunan & Kebijakan Publik',
                'tahun_lulus' => 2024,
                'pekerjaan' => 'Junior Consultant',
                'instansi' => 'Karya Digital Finansial',
                'foto' => 'images/hero_arch_1.jpg',
            ],
        ];
    }
}
