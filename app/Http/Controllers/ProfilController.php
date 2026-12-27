<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ProfilController extends Controller
{
    public function index(): View
    {
        return view('profil', [
            'visi' => 'Menjadi pusat rujukan pengembangan karier dan jejaring alumni yang melahirkan profesional berintegritas, adaptif, serta berdampak bagi pembangunan nasional.',
            'pengantar' => 'Pusat Karier dan Alumni Nusantara mendampingi mahasiswa dan lulusan sepanjang perjalanan karier mereka—dari ruang kelas hingga dunia kerja nyata. Kami bekerja bersama mitra industri dan jejaring alumni untuk memastikan setiap langkah memiliki arah yang jelas.',
            'misi' => [
                'Menyelenggarakan layanan bimbingan karier yang terarah, inklusif, dan mudah diakses oleh seluruh mahasiswa serta alumni.',
                'Membangun kemitraan strategis dengan industri untuk memperluas peluang magang, penelitian terapan, dan rekrutmen lulusan.',
                'Merawat jejaring alumni lintas generasi melalui direktori terpadu, mentoring sebaya, dan forum kolaborasi profesional.',
                'Menyediakan data tracer study yang akurat sebagai dasar pengembangan kurikulum dan kebijakan karier kampus.',
            ],
            'sasaran' => [
                ['angka' => '12.400+', 'label' => 'Alumni terhubung'],
                ['angka' => '310', 'label' => 'Mitra industri aktif'],
                ['angka' => '94%', 'label' => 'Lulusan terserap dalam 6 bulan'],
            ],
        ]);
    }
}
