<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class FacilitySeeder extends Seeder
{
    /**
     * Seed fasilitas contoh.
     */
    public function run(): void
    {
        $facilities = [
            [
                'nama' => 'Ruang Konseling Privat',
                'deskripsi' => 'Ruang tenang untuk sesi konsultasi 1-on-1 bersama konselor karier. Tersedia untuk perencanaan karier, tinjauan CV, simulasi wawancara, dan diskusi pilihan studi lanjut.',
                'gambar' => 'images/facility_1.jpg',
                'gambar_alt' => 'Ruang konseling karier yang tenang',
            ],
            [
                'nama' => 'Bilik Wawancara Kedap Suara',
                'deskripsi' => 'Bilik kedap suara yang dilengkapi pencahayaan studio, kamera, dan koneksi internet berkecepatan tinggi untuk wawancara kerja daring maupun asesmen daring.',
                'gambar' => 'images/facility_2.jpg',
                'gambar_alt' => 'Bilik wawancara daring',
            ],
            [
                'nama' => 'Balai Seminar & Rekrutmen',
                'deskripsi' => 'Auditorium berkapasitas 220 kursi untuk kuliah tamu industri, lokakarya pengembangan karier, sesi pemaparan perusahaan, dan rekrutmen kampus.',
                'gambar' => 'images/facility_3.jpg',
                'gambar_alt' => 'Auditorium seminar karier',
            ],
        ];

        foreach ($facilities as $index => $item) {
            Facility::query()->updateOrCreate(
                ['slug' => Str::slug($item['nama'])],
                [
                    'nama' => $item['nama'],
                    'deskripsi' => $item['deskripsi'],
                    'gambar' => $item['gambar'],
                    'gambar_alt' => $item['gambar_alt'],
                    'urutan' => $index + 1,
                    'status_aktif' => true,
                ]
            );
        }
    }
}
