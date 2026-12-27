<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class StudyProgramSeeder extends Seeder
{
    /**
     * Seed program studi contoh.
     */
    public function run(): void
    {
        $programs = [
            [
                'nama' => 'Teknik Informatika & Sains Data',
                'jenjang' => 'S1',
                'deskripsi' => 'Lulusan berfokus pada rekayasa perangkat lunak, arsitektur sistem awan, kecerdasan buatan terapan, dan analitika data bisnis.',
                'prospek_karier' => [
                    'Software Engineer & Backend Engineer',
                    'Data Engineer, Data Analyst & Spesialis Kecerdasan Artifisial',
                    'Cloud Architect & Site Reliability Engineer',
                    'Product Manager Teknologi',
                ],
                'persentase_terserap' => 94,
                'mitra' => '64 mitra teknologi',
            ],
            [
                'nama' => 'Arsitektur & Perencanaan Wilayah',
                'jenjang' => 'S1',
                'deskripsi' => 'Menyiapkan perancang ruang berkelanjutan, perencana tata kota, dan konsultan infrastruktur ramah iklim.',
                'prospek_karier' => [
                    'Arsitek & Perancang Kawasan',
                    'Perencana Wilayah Kota dan Kabupaten',
                    'Konsultan Bangunan Ramah Iklim',
                    'BIM Coordinator & Urban Designer',
                ],
                'persentase_terserap' => 91,
                'mitra' => '38 biro arsitektur',
            ],
            [
                'nama' => 'Ekonomi Pembangunan & Kebijakan Publik',
                'jenjang' => 'S1',
                'deskripsi' => 'Berkarier di lembaga riset kebijakan, perbankan nasional, organisasi internasional, dan konsultansi strategi.',
                'prospek_karier' => [
                    'Analis Kebijakan Publik & Peneliti Sosial Ekonomi',
                    'Analis Riset Perbankan dan Lembaga Keuangan',
                    'Konsultan Strategi Pembangunan Daerah',
                    'Staf Perencanaan di Instansi Pemerintah',
                ],
                'persentase_terserap' => 89,
                'mitra' => '42 institusi riset & keuangan',
            ],
            [
                'nama' => 'Desain Komunikasi Visual',
                'jenjang' => 'S1',
                'deskripsi' => 'Mencetak desainer produk digital, pengarah seni editorial, dan spesialis identitas jenama.',
                'prospek_karier' => [
                    'Product Designer & UX Researcher',
                    'Art Director & Desainer Editorial',
                    'Spesialis Identitas Jenama',
                    'Motion & Visual Designer',
                ],
                'persentase_terserap' => 92,
                'mitra' => '51 studio kreatif',
            ],
        ];

        foreach ($programs as $index => $item) {
            StudyProgram::query()->updateOrCreate(
                ['slug' => Str::slug($item['nama'])],
                [
                    'nama' => $item['nama'],
                    'jenjang' => $item['jenjang'],
                    'deskripsi' => $item['deskripsi'],
                    'prospek_karier' => $item['prospek_karier'],
                    'persentase_terserap' => $item['persentase_terserap'],
                    'mitra' => $item['mitra'],
                    'gambar' => null,
                    'urutan' => $index + 1,
                    'status_aktif' => true,
                ]
            );
        }
    }
}
