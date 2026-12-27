<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ProgramStudiController extends Controller
{
    public function index(): View
    {
        return view('program-studi', [
            'programStudi' => [
                [
                    'nama' => 'Teknik Informatika & Sains Data',
                    'jenjang' => 'S1',
                    'deskripsi' => 'Lulusan berfokus pada rekayasa perangkat lunak, arsitektur sistem awan, kecerdasan buatan terapan, dan analitika data bisnis.',
                    'prospek' => [
                        'Software Engineer & Backend Engineer',
                        'Data Engineer, Data Analyst & Spesialis Kecerdasan Artifisial',
                        'Cloud Architect & Site Reliability Engineer',
                        'Product Manager Teknologi',
                    ],
                    'terserap' => '94%',
                    'mitra' => '64 mitra teknologi',
                ],
                [
                    'nama' => 'Arsitektur & Perencanaan Wilayah',
                    'jenjang' => 'S1',
                    'deskripsi' => 'Menyiapkan perancang ruang berkelanjutan, perencana tata kota, dan konsultan infrastruktur ramah iklim.',
                    'prospek' => [
                        'Arsitek & Perancang Kawasan',
                        'Perencana Wilayah Kota dan Kabupaten',
                        'Konsultan Bangunan Ramah Iklim',
                        'BIM Coordinator & Urban Designer',
                    ],
                    'terserap' => '91%',
                    'mitra' => '38 biro arsitektur',
                ],
                [
                    'nama' => 'Ekonomi Pembangunan & Kebijakan Publik',
                    'jenjang' => 'S1',
                    'deskripsi' => 'Berkarier di lembaga riset kebijakan, perbankan nasional, organisasi internasional, dan konsultansi strategi.',
                    'prospek' => [
                        'Analis Kebijakan Publik & Peneliti Sosial Ekonomi',
                        'Analis Riset Perbankan dan Lembaga Keuangan',
                        'Konsultan Strategi Pembangunan Daerah',
                        'Staf Perencanaan di Instansi Pemerintah',
                    ],
                    'terserap' => '89%',
                    'mitra' => '42 institusi riset & keuangan',
                ],
                [
                    'nama' => 'Desain Komunikasi Visual',
                    'jenjang' => 'S1',
                    'deskripsi' => 'Mencetak desainer produk digital, pengarah seni editorial, dan spesialis identitas jenama.',
                    'prospek' => [
                        'Product Designer & UX Researcher',
                        'Art Director & Desainer Editorial',
                        'Spesialis Identitas Jenama',
                        'Motion & Visual Designer',
                    ],
                    'terserap' => '92%',
                    'mitra' => '51 studio kreatif',
                ],
            ],
        ]);
    }
}
