<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    /**
     * Seed hero slider contoh.
     */
    public function run(): void
    {
        $slides = [
            [
                'judul' => 'Kolaborasi lintas disiplin di Ruang Karier Nusantara',
                'caption' => 'Kolaborasi lintas disiplin di Ruang Karier Nusantara',
                'gambar' => 'images/hero_arch_1.jpg',
                'gambar_alt' => 'Mahasiswa dan alumni muda berdiskusi di ruang kerja Nusantara',
            ],
            [
                'judul' => 'Alumni Nusantara berkarya di studio desain terkemuka',
                'caption' => 'Alumni Nusantara berkarya di studio desain terkemuka',
                'gambar' => 'images/hero_arch_2.jpg',
                'gambar_alt' => 'Lulusan Nusantara di studio arsitektur modern',
            ],
        ];

        foreach ($slides as $index => $item) {
            HeroSlide::query()->updateOrCreate(
                ['gambar' => $item['gambar']],
                [
                    'judul' => $item['judul'],
                    'caption' => $item['caption'],
                    'gambar_alt' => $item['gambar_alt'],
                    'tautan' => null,
                    'teks_tautan' => null,
                    'urutan' => $index + 1,
                    'status_aktif' => true,
                ]
            );
        }
    }
}
