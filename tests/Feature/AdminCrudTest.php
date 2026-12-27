<?php

namespace Tests\Feature;

use App\Models\Alumni;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\JobVacancy;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow(Carbon::parse('2026-12-27 09:00:00'));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_admin_dapat_membuat_berita_dengan_slug_unik_dan_pencarian_wherelike(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.berita.create'))
            ->assertOk()
            ->assertSeeText('Tambah Berita');

        $this->actingAs($admin)
            ->post(route('admin.berita.store'), [
                'judul' => 'Lokakarya Microcredential Data',
                'slug' => '',
                'kategori' => 'Panduan Karier',
                'ringkasan' => 'Ringkasan lokakarya microcredential.',
                'isi' => "Paragraf pertama.\n\nParagraf kedua.",
                'penulis' => 'Redaksi Nusantara',
                'menit_baca' => 4,
                'published_at' => '2026-12-27 10:00:00',
                'status_aktif' => '1',
            ])
            ->assertRedirect(route('admin.berita.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('posts', [
            'type' => Post::TYPE_BERITA,
            'slug' => 'lokakarya-microcredential-data',
            'judul' => 'Lokakarya Microcredential Data',
            'user_id' => $admin->id,
        ]);

        // Pencarian admin memakai whereLike (tidak peka huruf besar/kecil).
        $this->actingAs($admin)
            ->get(route('admin.berita.index', ['q' => 'microcredential']))
            ->assertOk()
            ->assertSeeText('Lokakarya Microcredential Data');

        $this->actingAs($admin)
            ->get(route('admin.berita.index', ['q' => 'MICROCREDENTIAL']))
            ->assertOk()
            ->assertSeeText('Lokakarya Microcredential Data');

        // Konten baru muncul di halaman publik dan dapat dicari.
        $this->get(route('berita.index', ['q' => 'microcredential']))
            ->assertOk()
            ->assertSeeText('Lokakarya Microcredential Data');

        // Slug duplikat ditolak oleh validasi unik.
        $this->actingAs($admin)
            ->from(route('admin.berita.create'))
            ->post(route('admin.berita.store'), [
                'judul' => 'Judul Lain dengan Slug Sama',
                'slug' => 'lokakarya-microcredential-data',
                'isi' => 'Isi berita lain.',
                'status_aktif' => '1',
            ])
            ->assertRedirect(route('admin.berita.create'))
            ->assertSessionHasErrors('slug');

        $this->assertSame(1, Post::query()->where('slug', 'lokakarya-microcredential-data')->count());

        // Saat memperbarui record yang sama, slug sendiri tidak dianggap duplikat.
        $post = Post::query()->where('slug', 'lokakarya-microcredential-data')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.berita.update', $post), [
                'judul' => 'Lokakarya Microcredential Data Edisi Revisi',
                'slug' => 'lokakarya-microcredential-data',
                'kategori' => 'Panduan Karier',
                'isi' => 'Isi revisi.',
                'status_aktif' => '1',
                'published_at' => '2026-12-27 11:00:00',
            ])
            ->assertRedirect(route('admin.berita.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'judul' => 'Lokakarya Microcredential Data Edisi Revisi',
        ]);
    }

    public function test_editor_dapat_mengelola_berita_tetapi_403_pada_modul_admin_lain(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get(route('admin.berita.index'))->assertOk();
        $this->actingAs($editor)->get(route('admin.berita.create'))->assertOk();
        $this->actingAs($editor)->get(route('admin.pengumuman.index'))->assertOk();
        $this->actingAs($editor)->get(route('admin.pengumuman.create'))->assertOk();

        foreach ([
            'admin.users.index',
            'admin.lowongan.index',
            'admin.alumni.index',
            'admin.hero-slides.index',
            'admin.pages.index',
            'admin.program-studi.index',
            'admin.fasilitas.index',
            'admin.testimoni.index',
            'admin.tautan.index',
        ] as $rute) {
            $this->actingAs($editor)->get(route($rute))->assertForbidden();
        }

        // Editor tetap boleh membuat pengumuman.
        $this->actingAs($editor)
            ->post(route('admin.pengumuman.store'), [
                'judul' => 'Pengumuman Uji Editor',
                'slug' => 'pengumuman-uji-editor',
                'ringkasan' => 'Ringkasan pengumuman.',
                'isi' => 'Isi pengumuman.',
                'penting' => '1',
                'status_aktif' => '1',
            ])
            ->assertRedirect(route('admin.pengumuman.index'));

        $this->assertDatabaseHas('posts', [
            'type' => Post::TYPE_PENGUMUMAN,
            'slug' => 'pengumuman-uji-editor',
            'penting' => true,
            'user_id' => $editor->id,
        ]);
    }

    public function test_admin_mengelola_lowongan_dengan_unggahan_storage_dan_lowongan_kedaluwarsa_tersembunyi(): void
    {
        $disk = config('portal.media.disk');
        Storage::fake($disk);

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.lowongan.store'), [
                'judul' => 'Magang Cloud Terbaru',
                'slug' => '',
                'perusahaan' => 'Awan Nusantara',
                'lokasi' => 'Yogyakarta',
                'jenis' => JobVacancy::JENIS_MAGANG,
                'deskripsi' => "Deskripsi pekerjaan.\n\nKualifikasi tambahan.",
                'batas_lamaran' => '2027-01-10',
                'tautan_lamar' => 'https://contoh.karier.id/lamar/magang-cloud',
                'logo' => $this->fileGambar('logo.jpg'),
                'status_aktif' => '1',
            ])
            ->assertRedirect(route('admin.lowongan.index'))
            ->assertSessionHas('status');

        $job = JobVacancy::query()->where('slug', 'magang-cloud-terbaru')->firstOrFail();

        $this->assertStringStartsWith('portal/lowongan/', $job->logo);
        Storage::disk($disk)->assertExists($job->logo);

        // Lowongan baru tampil di publik dengan URL gambar dari Storage.
        $this->get(route('lowongan.index'))
            ->assertOk()
            ->assertSeeText('Magang Cloud Terbaru');

        $this->get(route('lowongan.show', $job->slug))
            ->assertOk()
            ->assertSeeText('Magang Cloud Terbaru')
            ->assertSeeText('Lamar Sekarang')
            ->assertSee(Storage::disk($disk)->url($job->logo), false);

        // Perbarui tanpa mengganti logo: logo lama tetap tersimpan.
        $this->actingAs($admin)
            ->put(route('admin.lowongan.update', $job), [
                'judul' => 'Magang Cloud Terbaru (Revisi)',
                'slug' => $job->slug,
                'perusahaan' => $job->perusahaan,
                'lokasi' => $job->lokasi,
                'jenis' => JobVacancy::JENIS_MAGANG,
                'deskripsi' => $job->deskripsi,
                'batas_lamaran' => '2027-01-12',
                'tautan_lamar' => $job->tautan_lamar,
                'status_aktif' => '1',
            ])
            ->assertRedirect(route('admin.lowongan.index'));

        $job->refresh();
        $this->assertSame('Magang Cloud Terbaru (Revisi)', $job->judul);
        Storage::disk($disk)->assertExists($job->logo);

        // Lowongan yang lewat batas lamaran dan yang nonaktif tidak tampil di publik.
        $kedaluwarsa = JobVacancy::factory()->for($admin)->create([
            'judul' => 'Lowongan Sudah Lewat Batas',
            'slug' => 'lowongan-sudah-lewat-batas',
            'batas_lamaran' => '2026-12-26',
            'status_aktif' => true,
        ]);

        $nonaktif = JobVacancy::factory()->for($admin)->create([
            'judul' => 'Lowongan Sedang Nonaktif',
            'slug' => 'lowongan-sedang-nonaktif',
            'batas_lamaran' => '2027-01-20',
            'status_aktif' => false,
        ]);

        $this->get(route('lowongan.index'))
            ->assertOk()
            ->assertSeeText('Magang Cloud Terbaru (Revisi)')
            ->assertDontSeeText($kedaluwarsa->judul)
            ->assertDontSeeText($nonaktif->judul);

        $this->get(route('lowongan.show', $kedaluwarsa->slug))->assertNotFound();
        $this->get(route('lowongan.show', $nonaktif->slug))->assertNotFound();

        // Hapus lowongan melalui admin.
        $this->actingAs($admin)
            ->delete(route('admin.lowongan.destroy', $job))
            ->assertRedirect(route('admin.lowongan.index'));

        $this->assertDatabaseMissing('jobs', ['id' => $job->id]);
    }

    public function test_admin_mengelola_alumni_dan_pencarian_publik_alumni(): void
    {
        $admin = User::factory()->admin()->create();
        $program = StudyProgram::factory()->create(['nama' => 'Teknik Robotika Terapan']);

        $this->actingAs($admin)
            ->post(route('admin.alumni.store'), [
                'nama' => 'Zaki Firmansyah, S.T.',
                'slug' => '',
                'study_program_id' => $program->id,
                'program_studi' => '',
                'tahun_lulus' => 2024,
                'pekerjaan' => 'Robotics Engineer',
                'instansi' => 'Nusantara Otomasi',
                'foto' => $this->fileGambar('alumni.jpg'),
            ])
            ->assertRedirect(route('admin.alumni.index'))
            ->assertSessionHas('status');

        $alumni = Alumni::query()->where('nama', 'Zaki Firmansyah, S.T.')->firstOrFail();

        $this->assertSame('Teknik Robotika Terapan', $alumni->program_studi);
        $this->assertSame($program->id, $alumni->study_program_id);
        $this->assertStringStartsWith('portal/alumni/', $alumni->foto);

        $this->actingAs($admin)
            ->get(route('admin.alumni.index', ['q' => 'zaki']))
            ->assertOk()
            ->assertSeeText('Zaki Firmansyah, S.T.');

        $this->get(route('alumni.index', ['q' => 'zaki']))
            ->assertOk()
            ->assertSeeText('Zaki Firmansyah, S.T.')
            ->assertSeeText('Teknik Robotika Terapan')
            ->assertDontSeeText('Nomor HP')
            ->assertDontSeeText('Alamat tinggal');

        $this->get(route('alumni.index', ['tahun' => '2024', 'prodi' => 'Teknik Robotika Terapan']))
            ->assertOk()
            ->assertSeeText('Zaki Firmansyah, S.T.');

        $this->actingAs($admin)
            ->put(route('admin.alumni.update', $alumni), [
                'nama' => 'Zaki Firmansyah, M.T.',
                'slug' => $alumni->slug,
                'study_program_id' => $program->id,
                'program_studi' => '',
                'tahun_lulus' => 2024,
                'pekerjaan' => 'Senior Robotics Engineer',
                'instansi' => 'Nusantara Otomasi',
            ])
            ->assertRedirect(route('admin.alumni.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('alumni', [
            'id' => $alumni->id,
            'nama' => 'Zaki Firmansyah, M.T.',
            'pekerjaan' => 'Senior Robotics Engineer',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.alumni.destroy', $alumni))
            ->assertRedirect(route('admin.alumni.index'));

        $this->assertDatabaseMissing('alumni', ['id' => $alumni->id]);
    }

    public function test_admin_mengelola_pengguna_dan_tidak_dapat_menghapus_akun_sendiri(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Editor Baru',
                'email' => 'Editor.Baru@Example.Test',
                'password' => 'rahasia-editor',
                'role' => User::ROLE_EDITOR,
            ])
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('status');

        $editor = User::query()->where('email', 'editor.baru@example.test')->firstOrFail();

        $this->assertSame(User::ROLE_EDITOR, $editor->role);
        $this->assertTrue(Hash::check('rahasia-editor', $editor->password));

        // Perbarui tanpa mengisi kata sandi: kata sandi lama tetap berlaku.
        $hashLama = $editor->password;

        $this->actingAs($admin)
            ->put(route('admin.users.update', $editor), [
                'name' => 'Editor Diperbarui',
                'email' => $editor->email,
                'password' => '',
                'role' => User::ROLE_ADMIN,
            ])
            ->assertRedirect(route('admin.users.index'));

        $editor->refresh();
        $this->assertSame('Editor Diperbarui', $editor->name);
        $this->assertSame(User::ROLE_ADMIN, $editor->role);
        $this->assertSame($hashLama, $editor->password);

        // Admin tidak dapat menghapus akunnya sendiri.
        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        // Admin dapat menghapus pengguna lain.
        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $editor))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $editor->id]);
    }

    public function test_semua_halaman_admin_dapat_dirender_oleh_admin(): void
    {
        $admin = User::factory()->admin()->create();

        $postBerita = Post::factory()->for($admin)->berita()->create();
        $postPengumuman = Post::factory()->for($admin)->pengumuman()->create();
        $page = Page::factory()->for($admin)->create();
        $program = StudyProgram::factory()->create();
        $alumni = Alumni::factory()->forStudyProgram($program)->create();
        $jobs = [
            'hero-slides' => HeroSlide::factory()->create(),
            'pages' => $page,
            'berita' => $postBerita,
            'pengumuman' => $postPengumuman,
            'program-studi' => $program,
            'fasilitas' => Facility::factory()->create(),
            'testimoni' => Testimonial::factory()->create(),
            'tautan' => SiteLink::factory()->create(),
            'lowongan' => JobVacancy::factory()->for($admin)->create(),
            'alumni' => $alumni,
            'users' => User::factory()->create(),
        ];

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();

        foreach ($jobs as $rute => $model) {
            $parameter = match ($rute) {
                'hero-slides' => 'hero',
                'pages' => 'page',
                'berita', 'pengumuman' => 'post',
                'program-studi' => 'program',
                'fasilitas' => 'facility',
                'testimoni' => 'testimonial',
                'tautan' => 'link',
                'lowongan' => 'job',
                'users' => 'user',
                default => $rute,
            };

            $this->actingAs($admin)->get(route("admin.{$rute}.index"))->assertOk();
            $this->actingAs($admin)->get(route("admin.{$rute}.create"))->assertOk();
            $this->actingAs($admin)
                ->get(route("admin.{$rute}.edit", [$parameter => $model]))
                ->assertOk();
        }
    }

    private function fileGambar(string $nama): UploadedFile
    {
        // JPEG 1x1 minimal agar validasi mime gambar dapat diuji tanpa ekstensi GD.
        $isi = base64_decode(
            '/9j/4AAQSkZJRgABAQAAAQABAAD/2wBDAAgGBgcGBQgHBwcJCQgKDBQNDAsLDBkSEw8UHRofHh0a'
            .'HBwgJC4nICIsIxwcKDcpLDAxNDQ0Hyc5PTgyPC4zNDL/wAALCAABAAEBAREA/8QAFAABAAAAAAAA'
            .'AAAAAAAAAAAACf/EABQQAQAAAAAAAAAAAAAAAAAAAAD/2gAIAQEAAD8AKp//2Q=='
        );

        return UploadedFile::fake()->createWithContent($nama, $isi);
    }
}
