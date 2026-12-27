<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PengumumanController extends Controller
{
    public function index(): View
    {
        $pengumuman = collect($this->pengumuman())
            ->sortByDesc('tanggal')
            ->values()
            ->all();

        return view('pengumuman', [
            'pengumuman' => $pengumuman,
            'kategoriTersedia' => collect($pengumuman)->pluck('kategori')->unique()->values()->all(),
        ]);
    }

    private function pengumuman(): array
    {
        return [
            [
                'tanggal' => '2027-01-28',
                'kategori' => 'Tracer Study',
                'judul' => 'Batas Akhir Pengisian Tracer Study Angkatan 2024',
                'ringkasan' => 'Pembaruan status pekerjaan alumni angkatan 2024 melalui tautan sistem informasi tracer study. Pengisian dilakukan paling lambat 28 Januari 2027 pukul 23.59 WIB.',
                'penting' => false,
            ],
            [
                'tanggal' => '2027-01-14',
                'kategori' => 'Rekrutmen',
                'judul' => 'Rekrutmen Kampus PT Bank Mandiri & Mitra',
                'ringkasan' => 'Sesi pemaparan Officer Development Program di Auditorium Lantai 2 Gedung Utama. Terbuka bagi mahasiswa tingkat akhir dan alumni lulusan 2025–2026.',
                'penting' => true,
            ],
            [
                'tanggal' => '2027-01-05',
                'kategori' => 'Beasiswa',
                'judul' => 'Pembukaan Beasiswa Persiapan Karier Global',
                'ringkasan' => 'Pendaftaran program bimbingan dan sertifikasi internasional untuk lulusan 2025–2026. Kuota terbatas untuk 40 peserta.',
                'penting' => true,
            ],
            [
                'tanggal' => '2026-12-20',
                'kategori' => 'Layanan',
                'judul' => 'Jadwal Layanan Konseling Karier Libur Akhir Tahun',
                'ringkasan' => 'Layanan konseling tatap muka beroperasi terbatas pada 24 Desember 2026 hingga 2 Januari 2027. Konsultasi daring tetap tersedia sesuai jadwal konselor.',
                'penting' => false,
            ],
            [
                'tanggal' => '2026-12-15',
                'kategori' => 'Karier',
                'judul' => 'Pendaftaran Program Mentoring Alumni Batch 7',
                'ringkasan' => 'Program mentoring sebaya delapan pekan bersama alumni lintas angkatan dibuka untuk 40 mahasiswa tingkat akhir dan lulusan baru.',
                'penting' => false,
            ],
            [
                'tanggal' => '2026-12-05',
                'kategori' => 'Karier',
                'judul' => 'Lokakarya Penyusunan Portofolio dan CV ATS',
                'ringkasan' => 'Lokakarya terbuka di Balai Seminar Lantai 1. Peserta diminta membawa draf CV dan portofolio untuk ditinjau langsung bersama konselor.',
                'penting' => false,
            ],
        ];
    }
}
