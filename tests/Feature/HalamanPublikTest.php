<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class HalamanPublikTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
        Carbon::setTestNow(Carbon::parse('2026-12-27 09:00:00'));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_semua_halaman_publik_utama_dapat_diakses(): void
    {
        $halaman = [
            '/' => 'Menjembatani Gagasan Kampus',
            '/profil' => 'Misi Kami',
            '/program-studi' => 'Program Studi & Prospek Karier',
            '/fasilitas' => 'Fasilitas Pusat Karier',
            '/berita' => 'Warta, Esai & Liputan Alumni',
            '/pengumuman' => 'Pengumuman Resmi',
            '/lowongan' => 'Daftar Lowongan Kerja & Magang',
            '/alumni' => 'Direktori Alumni Nusantara',
        ];

        foreach ($halaman as $url => $teks) {
            $this->get($url)
                ->assertOk()
                ->assertSeeText($teks);
        }
    }

    public function test_halaman_detail_berita_dan_lowongan_dapat_diakses(): void
    {
        $this->get('/berita/pekan-karier-temu-alumni-2026')
            ->assertOk()
            ->assertSeeText('Pekan Karier & Temu Alumni 2026')
            ->assertSeeText('Bacaan Terkait');

        $this->get('/lowongan/product-designer-junior-mid')
            ->assertOk()
            ->assertSeeText('Product Designer (Junior–Mid)')
            ->assertSeeText('Lamar Sekarang')
            ->assertSee('https://contoh.karier.id/lamar/product-designer', false);

        $this->get('/lowongan/insinyur-energi-terbarukan')
            ->assertOk()
            ->assertSeeText('Segera Ditutup');
    }

    public function test_slug_tidak_dikenal_menghasilkan_404(): void
    {
        $this->get('/berita/slug-yang-tidak-ada')->assertNotFound();
        $this->get('/lowongan/slug-yang-tidak-ada')->assertNotFound();
    }

    public function test_layout_memakai_vite_dan_tidak_memakai_cdn_tailwind_atau_alpine(): void
    {
        $response = $this->get('/')
            ->assertOk()
            ->assertDontSee('cdn.tailwindcss.com', false)
            ->assertDontSee('unpkg.com', false)
            ->assertDontSee('cdn.jsdelivr.net', false)
            ->assertDontSee('cdnjs.cloudflare.com', false);

        $html = (string) $response->getContent();

        // Saat server Vite pengembangan aktif, aset dimuat dari hot file;
        // saat build produksi, aset dimuat dari folder build/assets.
        $this->assertTrue(
            str_contains($html, 'build/assets/app-') || str_contains($html, ':5173'),
            'Halaman harus memuat aset melalui Vite.'
        );
    }

    public function test_komponen_navbar_footer_slider_dan_judul_bagian_tampil(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('x-data="heroSlider(2)"', false)
            ->assertSee('x-data="mobileMenu()"', false)
            ->assertSee('aria-controls="menu-mobile"', false)
            ->assertSeeText('Lowongan Terbaru')
            ->assertSeeText('Warta Karier Nusantara')
            ->assertSeeText('Cerita Perjalanan Mereka')
            ->assertSeeText('Jelajahi Portal')
            ->assertSeeText('Sistem Informasi Terhubung')
            ->assertSeeText('SIAKAD Nusantara');
    }

    public function test_profil_menampilkan_visi_dan_misi(): void
    {
        $this->get('/profil')
            ->assertOk()
            ->assertSeeText('Misi Kami')
            ->assertSeeText('Menjadi pusat rujukan pengembangan karier dan jejaring alumni')
            ->assertSeeText('Merawat jejaring alumni lintas generasi');
    }

    public function test_program_studi_dan_fasilitas_menampilkan_data_contoh(): void
    {
        $this->get('/program-studi')
            ->assertOk()
            ->assertSeeText('Teknik Informatika & Sains Data')
            ->assertSeeText('Desain Komunikasi Visual')
            ->assertSeeText('Prospek Karier');

        $this->get('/fasilitas')
            ->assertOk()
            ->assertSeeText('Ruang Konseling Privat')
            ->assertSeeText('Bilik Wawancara Kedap Suara')
            ->assertSeeText('Balai Seminar & Rekrutmen');
    }

    public function test_pengumuman_menampilkan_daftar_pengumuman(): void
    {
        $this->get('/pengumuman')
            ->assertOk()
            ->assertSeeText('Pembukaan Beasiswa Persiapan Karier Global')
            ->assertSeeText('Rekrutmen Kampus PT Bank Mandiri & Mitra')
            ->assertSeeText('Batas Akhir Pengisian Tracer Study Angkatan 2024')
            ->assertSeeText('28 Januari 2027');
    }

    public function test_pencarian_berita_menampilkan_hasil_sesuai(): void
    {
        $this->get('/berita?q=' . urlencode('studi kasus'))
            ->assertOk()
            ->assertSeeText('Membangun Portofolio Riset untuk Industri Kreatif')
            ->assertDontSeeText('Jejak Lulusan Teknik di Sektor Energi Bersih');
    }

    public function test_pencarian_publik_tidak_peka_huruf_besar_kecil(): void
    {
        $this->get('/berita?q=' . urlencode('STUDI KASUS'))
            ->assertOk()
            ->assertSeeText('Membangun Portofolio Riset untuk Industri Kreatif');

        $this->get('/lowongan?q=' . urlencode('DESIGNER'))
            ->assertOk()
            ->assertSeeText('Product Designer (Junior–Mid)');

        $this->get('/alumni?q=' . urlencode('NADIA'))
            ->assertOk()
            ->assertSeeText('Nadia Permata, S.Ds.');
    }

    public function test_filter_kategori_dan_paginasi_berita(): void
    {
        $this->get('/berita?kategori=' . urlencode('Kisah Alumni'))
            ->assertOk()
            ->assertSeeText('Jejak Lulusan Teknik di Sektor Energi Bersih')
            ->assertDontSeeText('Membangun Portofolio Riset untuk Industri Kreatif');

        $this->get('/berita?page=2')
            ->assertOk()
            ->assertSeeText('Peta Karier di Bidang Data dan Kecerdasan Artifisial')
            ->assertDontSeeText('Pekan Karier & Temu Alumni 2026');

        $this->get('/berita?q=tidak-ada-yang-cocok')
            ->assertOk()
            ->assertSeeText('Berita tidak ditemukan');
    }

    public function test_lowongan_kedaluwarsa_dan_nonaktif_tidak_tampil(): void
    {
        $this->get('/lowongan')
            ->assertOk()
            ->assertSeeText('Analis Riset Kebijakan Publik')
            ->assertDontSeeText('Data Analyst (Magang)')
            ->assertDontSeeText('Administrator Jaringan');

        $this->get('/lowongan/data-analyst-magang')->assertNotFound();
        $this->get('/lowongan/administrator-jaringan')->assertNotFound();
    }

    public function test_lowongan_menghormati_batas_lamaran_secara_dinamis(): void
    {
        Carbon::setTestNow(Carbon::parse('2027-01-06 09:00:00'));

        $this->get('/lowongan')
            ->assertOk()
            ->assertDontSeeText('Insinyur Energi Terbarukan')
            ->assertSeeText('Product Designer (Junior–Mid)');

        $this->get('/lowongan/insinyur-energi-terbarukan')->assertNotFound();
    }

    public function test_pencarian_dan_filter_jenis_lowongan(): void
    {
        $this->get('/lowongan?q=designer')
            ->assertOk()
            ->assertSeeText('Product Designer (Junior–Mid)')
            ->assertDontSeeText('Analis Riset Kebijakan Publik');

        $this->get('/lowongan?jenis=' . urlencode('Magang'))
            ->assertOk()
            ->assertSeeText('Program Magang Riset Arsitektur')
            ->assertDontSeeText('Product Designer (Junior–Mid)');

        $this->get('/lowongan?q=arsitektur&jenis=' . urlencode('Magang'))
            ->assertOk()
            ->assertSeeText('Program Magang Riset Arsitektur')
            ->assertDontSeeText('Analis Riset Kebijakan Publik');

        $this->get('/lowongan?page=2')
            ->assertOk()
            ->assertSeeText('Program Magang Riset Arsitektur')
            ->assertDontSeeText('Content Writer & Social Media Specialist');

        $this->get('/lowongan?q=tidak-ada-yang-cocok')
            ->assertOk()
            ->assertSeeText('Lowongan tidak ditemukan');
    }

    public function test_pencarian_dan_filter_direktori_alumni(): void
    {
        $this->get('/alumni?q=nadia')
            ->assertOk()
            ->assertSeeText('Nadia Permata, S.Ds.')
            ->assertDontSeeText('Bima Sakti, S.T.');

        $this->get('/alumni?tahun=2024')
            ->assertOk()
            ->assertSeeText('Farah Aulia, S.Kom.')
            ->assertDontSeeText('Nadia Permata, S.Ds.');

        $this->get('/alumni?prodi=' . urlencode('Arsitektur & Perencanaan Wilayah'))
            ->assertOk()
            ->assertSeeText('Dimas Mahendra, S.Ars.')
            ->assertDontSeeText('Bima Sakti, S.T.');

        $this->get('/alumni?q=bagas&tahun=2022&prodi=' . urlencode('Ekonomi Pembangunan & Kebijakan Publik'))
            ->assertOk()
            ->assertSeeText('Bagas Pratama, S.E.')
            ->assertDontSeeText('Nadia Permata, S.Ds.');

        $this->get('/alumni?page=2')
            ->assertOk()
            ->assertSeeText('Alya Kusuma, S.Kom.')
            ->assertSeeText('Fajar Nugroho, S.E.');

        $this->get('/alumni?q=tidak-ada-yang-cocok')
            ->assertOk()
            ->assertSeeText('Profil alumni tidak ditemukan');
    }

    public function test_direktori_alumni_tidak_menampilkan_kontak_pribadi(): void
    {
        $response = $this->get('/alumni')->assertOk();

        $alumni = $response->viewData('alumni');

        foreach ($alumni as $item) {
            $this->assertArrayNotHasKey('no_hp', $item);
            $this->assertArrayNotHasKey('nomor_hp', $item);
            $this->assertArrayNotHasKey('alamat', $item);
        }

        $response
            ->assertDontSeeText('No. HP')
            ->assertDontSeeText('Nomor HP')
            ->assertDontSeeText('Alamat tinggal');
    }
}
