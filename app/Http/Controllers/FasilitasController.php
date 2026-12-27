<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class FasilitasController extends Controller
{
    public function index(): View
    {
        return view('fasilitas', [
            'fasilitas' => [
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
            ],
        ]);
    }
}
