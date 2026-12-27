<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\User;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Seed halaman statis contoh.
     */
    public function run(): void
    {
        $admin = User::query()->where('role', User::ROLE_ADMIN)->first()
            ?? User::factory()->admin()->create();

        $pages = [
            [
                'slug' => 'sambutan',
                'judul' => 'Sambutan Pimpinan',
                'ringkasan' => 'Karier bukan sekadar daftar pekerjaan yang kita lamar setelah wisuda, melainkan percakapan panjang antara rasa ingin tahu intelektual dan kontribusi nyata bagi masyarakat.',
                'konten' => "Kami membangun portal ini sebagai ruang temu yang tenang namun hidup—tempat mahasiswa menempa kesiapan diri, dan alumni kembali berbagi pengalaman berharga.\n\nMelalui layanan bimbingan, jejaring alumni, dan kemitraan industri, kami mendampingi setiap langkah menuju karier yang bermakna.",
                'gambar' => 'images/rector_portrait.jpg',
                'meta_judul' => 'Prof. Dr. Hendrawan Kusuma',
                'meta_deskripsi' => 'Direktur Pusat Karier & Alumni Nusantara',
            ],
            [
                'slug' => 'profil',
                'judul' => 'Profil Pusat Karier & Alumni Nusantara',
                'ringkasan' => 'Pusat Karier dan Alumni Nusantara mendampingi mahasiswa dan lulusan sepanjang perjalanan karier mereka.',
                'konten' => "Pusat Karier dan Alumni Nusantara mendampingi mahasiswa dan lulusan sepanjang perjalanan karier mereka, dari ruang kelas hingga dunia kerja nyata.\n\nKami bekerja bersama mitra industri dan jejaring alumni untuk memastikan setiap langkah memiliki arah yang jelas.",
                'meta_judul' => 'Profil - Pusat Karier & Alumni Nusantara',
                'meta_deskripsi' => 'Profil Pusat Karier dan Alumni Nusantara.',
            ],
            [
                'slug' => 'visi-misi',
                'judul' => 'Visi dan Misi',
                'ringkasan' => 'Visi dan misi Pusat Karier & Alumni Nusantara.',
                'konten' => "Visi: Menjadi pusat rujukan pengembangan karier dan jejaring alumni yang melahirkan profesional berintegritas, adaptif, serta berdampak bagi pembangunan nasional.\n\nMisi:\n1. Menyelenggarakan layanan bimbingan karier yang terarah, inklusif, dan mudah diakses.\n2. Membangun kemitraan strategis dengan industri.\n3. Merawat jejaring alumni lintas generasi.\n4. Menyediakan data tracer study yang akurat.",
                'meta_judul' => 'Visi dan Misi - Pusat Karier & Alumni Nusantara',
                'meta_deskripsi' => 'Visi dan misi Pusat Karier dan Alumni Nusantara.',
            ],
        ];

        foreach ($pages as $item) {
            Page::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'user_id' => $admin->id,
                    'judul' => $item['judul'],
                    'ringkasan' => $item['ringkasan'],
                    'konten' => $item['konten'],
                    'gambar' => $item['gambar'] ?? null,
                    'meta_judul' => $item['meta_judul'],
                    'meta_deskripsi' => $item['meta_deskripsi'],
                    'status_aktif' => true,
                ]
            );
        }
    }
}
