<?php

namespace Database\Seeders;

use App\Models\SiteLink;
use Illuminate\Database\Seeder;

class SiteLinkSeeder extends Seeder
{
    /**
     * Seed tautan sistem informasi contoh.
     */
    public function run(): void
    {
        $links = [
            ['label' => 'SIAKAD Nusantara', 'url' => '#', 'kategori' => 'sistem_informasi'],
            ['label' => 'Sistem Tracer Study Alumni', 'url' => '#', 'kategori' => 'sistem_informasi'],
            ['label' => 'Perpustakaan Digital & Repositori', 'url' => '#', 'kategori' => 'sistem_informasi'],
            ['label' => 'Portal Kemitraan Industri', 'url' => '#', 'kategori' => 'sistem_informasi'],
        ];

        foreach ($links as $index => $item) {
            SiteLink::query()->updateOrCreate(
                ['label' => $item['label']],
                [
                    'url' => $item['url'],
                    'kategori' => $item['kategori'],
                    'ikon' => null,
                    'urutan' => $index + 1,
                    'status_aktif' => true,
                ]
            );
        }
    }
}
