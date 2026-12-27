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
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseStrukturTest extends TestCase
{
    use RefreshDatabase;

    public function test_tabel_antrean_memakai_queue_jobs_dan_tabel_lowongan_memakai_jobs(): void
    {
        $this->assertTrue(Schema::hasTable('queue_jobs'));
        $this->assertTrue(Schema::hasTable('jobs'));
        $this->assertSame('queue_jobs', config('queue.connections.database.table'));
        $this->assertSame('jobs', (new JobVacancy)->getTable());
        $this->assertTrue(Schema::hasColumns('jobs', [
            'judul', 'slug', 'perusahaan', 'lokasi', 'jenis',
            'deskripsi', 'batas_lamaran', 'tautan_lamar', 'logo', 'status_aktif',
        ]));
    }

    public function test_semua_tabel_prd_tersedia_dan_alumni_tanpa_data_kontak_pribadi(): void
    {
        foreach ([
            'users', 'posts', 'pages', 'study_programs', 'facilities',
            'hero_slides', 'testimonials', 'site_links', 'jobs', 'alumni',
        ] as $table) {
            $this->assertTrue(Schema::hasTable($table), "Tabel {$table} tidak ditemukan.");
        }

        $this->assertTrue(Schema::hasColumns('alumni', [
            'nama', 'slug', 'program_studi', 'tahun_lulus', 'pekerjaan', 'instansi', 'foto',
        ]));
        $this->assertFalse(Schema::hasColumn('alumni', 'no_hp'));
        $this->assertFalse(Schema::hasColumn('alumni', 'alamat'));
    }

    public function test_seeder_membuat_admin_dari_config_dan_data_contoh(): void
    {
        $this->seed();

        $admin = User::query()->where('email', config('portal.admin.email'))->first();

        $this->assertNotNull($admin);
        $this->assertSame(User::ROLE_ADMIN, $admin->role);
        $this->assertTrue(Hash::check(config('portal.admin.password'), $admin->password));
        $this->assertGreaterThan(0, Post::count());
        $this->assertGreaterThan(0, Page::count());
        $this->assertGreaterThan(0, StudyProgram::count());
        $this->assertGreaterThan(0, Alumni::count());
        $this->assertGreaterThan(0, Facility::count());
        $this->assertGreaterThan(0, HeroSlide::count());
        $this->assertGreaterThan(0, Testimonial::count());
        $this->assertGreaterThan(0, SiteLink::count());
        $this->assertGreaterThan(0, JobVacancy::count());
        $this->assertTrue(JobVacancy::query()->where('status_aktif', true)->exists());
        $this->assertTrue(JobVacancy::query()->where('status_aktif', false)->exists());
    }

    public function test_relasi_antar_model_berfungsi(): void
    {
        $this->seed();

        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();
        $job = JobVacancy::query()->firstOrFail();
        $alumni = Alumni::query()->whereNotNull('study_program_id')->firstOrFail();

        $this->assertTrue($admin->posts()->exists());
        $this->assertTrue($admin->jobVacancies()->exists());
        $this->assertSame($admin->id, $job->user->id);
        $this->assertNotNull($alumni->studyProgram);
        $this->assertTrue($alumni->studyProgram->alumni()->whereKey($alumni->id)->exists());
        $this->assertTrue($alumni->testimonials()->exists());
        $this->assertNotNull($alumni->testimonials()->first()->alumni);
    }

    public function test_semua_factory_dapat_membuat_data(): void
    {
        $user = User::factory()->admin()->create();
        $post = Post::factory()->for($user)->pengumuman()->create();
        $page = Page::factory()->for($user)->create();
        $studyProgram = StudyProgram::factory()->create();
        $alumni = Alumni::factory()->forStudyProgram($studyProgram)->create();
        $facility = Facility::factory()->create();
        $heroSlide = HeroSlide::factory()->create();
        $testimonial = Testimonial::factory()->forAlumni($alumni)->create();
        $siteLink = SiteLink::factory()->create();
        $job = JobVacancy::factory()->for($user)->kadaluarsa()->create();

        $this->assertTrue($post->user->is($user));
        $this->assertTrue($page->user->is($user));
        $this->assertTrue($alumni->studyProgram->is($studyProgram));
        $this->assertTrue($testimonial->alumni->is($alumni));
        $this->assertTrue($job->user->is($user));
        $this->assertFalse($job->status_aktif && $job->batas_lamaran->isFuture());
        $this->assertNotNull($facility->id);
        $this->assertNotNull($heroSlide->id);
        $this->assertNotNull($siteLink->id);
    }
}
