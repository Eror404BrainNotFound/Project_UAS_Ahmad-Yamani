<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_login_dan_tidak_ada_registrasi_publik(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.users.index'))->assertRedirect(route('login'));

        $this->get(route('login'))
            ->assertOk()
            ->assertSeeText('Masuk Portal Pengelola')
            ->assertDontSeeText('Daftar');

        $this->get('/register')->assertNotFound();
    }

    public function test_admin_dapat_login_mengakses_manajemen_pengguna_dan_logout(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@example.test',
            'password' => 'rahasia-admin',
        ]);

        $this->post(route('login.store'), [
            'email' => 'admin@example.test',
            'password' => 'rahasia-admin',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSeeText('Selamat datang');

        $this->get(route('admin.users.index'))
            ->assertOk()
            ->assertSeeText($admin->email);

        $this->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_login_menerima_email_tanpa_membedakan_huruf_besar_kecil(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@example.test',
            'password' => 'rahasia-admin',
        ]);

        $this->post(route('login.store'), [
            'email' => ' Admin@Example.Test ',
            'password' => 'rahasia-admin',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_login_dengan_kredensial_salah_ditolak(): void
    {
        $user = User::factory()->admin()->create([
            'email' => 'admin@example.test',
            'password' => 'rahasia-admin',
        ]);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => 'admin@example.test',
                'password' => 'kata-sandi-salah',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertNotNull($user);
    }

    public function test_percobaan_login_dibatasi_setelah_lima_kali_gagal(): void
    {
        User::factory()->admin()->create([
            'email' => 'admin@example.test',
            'password' => 'rahasia-admin',
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.store'), [
                'email' => 'admin@example.test',
                'password' => 'kata-sandi-salah',
            ])->assertSessionHasErrors('email');
        }

        $response = $this->post(route('login.store'), [
            'email' => 'admin@example.test',
            'password' => 'rahasia-admin',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString(
            'Terlalu banyak percobaan login.',
            session('errors')->first('email')
        );
        $this->assertGuest();
    }

    public function test_editor_mendapat_403_pada_manajemen_pengguna(): void
    {
        $editor = User::factory()->editor()->create();

        $this->assertFalse(Gate::forUser($editor)->allows('viewAny', User::class));

        $this->actingAs($editor)
            ->get(route('admin.dashboard'))
            ->assertOk();

        $this->actingAs($editor)
            ->get(route('admin.users.index'))
            ->assertForbidden();

        $admin = User::factory()->admin()->create();

        $this->assertTrue(Gate::forUser($admin)->allows('viewAny', User::class));

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk();
    }
}
