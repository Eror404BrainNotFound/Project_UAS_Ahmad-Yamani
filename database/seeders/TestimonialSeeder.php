<?php

namespace Database\Seeders;

use App\Models\Alumni;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Seed testimoni alumni contoh.
     */
    public function run(): void
    {
        $testimonials = [
            [
                'alumni_slug' => 'nadia-permata',
                'kutipan' => 'Simulasi wawancara dan masukan portofolio dari konselor Pusat Karier membuat saya jauh lebih tenang saat menghadapi proses seleksi di Jakarta.',
                'nama' => 'Nadia Permata, S.Ds.',
                'keterangan' => 'Product Designer di Karya Digital Finansial - Angkatan 2022',
                'foto' => 'images/alumni_1.jpg',
            ],
            [
                'alumni_slug' => 'bima-sakti',
                'kutipan' => 'Direktori alumni membantu saya menemukan mentor yang tepat di bidang energi terbarukan sebelum akhirnya bergabung penuh waktu.',
                'nama' => 'Bima Sakti, S.T.',
                'keterangan' => 'Systems Architect di Surya Hijau Mandiri - Angkatan 2020',
                'foto' => 'images/alumni_2.jpg',
            ],
        ];

        $alumniIds = Alumni::query()->pluck('id', 'slug');

        foreach ($testimonials as $index => $item) {
            Testimonial::query()->updateOrCreate(
                [
                    'alumni_id' => $alumniIds[$item['alumni_slug']] ?? null,
                    'nama' => $item['nama'],
                ],
                [
                    'kutipan' => $item['kutipan'],
                    'keterangan' => $item['keterangan'],
                    'foto' => $item['foto'],
                    'urutan' => $index + 1,
                    'status_aktif' => true,
                ]
            );
        }
    }
}
