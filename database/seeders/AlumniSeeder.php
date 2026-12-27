<?php

namespace Database\Seeders;

use App\Models\Alumni;
use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class AlumniSeeder extends Seeder
{
    /**
     * Seed direktori alumni contoh.
     * Sesuai PRD, tidak menyimpan/menampilkan nomor HP maupun alamat.
     */
    public function run(): void
    {
        $alumni = [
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

        $programIds = StudyProgram::query()->pluck('id', 'nama');

        foreach ($alumni as $item) {
            Alumni::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'study_program_id' => $programIds[$item['program_studi']] ?? null,
                    'nama' => $item['nama'],
                    'program_studi' => $item['program_studi'],
                    'tahun_lulus' => $item['tahun_lulus'],
                    'pekerjaan' => $item['pekerjaan'],
                    'instansi' => $item['instansi'],
                    'foto' => $item['foto'],
                ]
            );
        }
    }
}
