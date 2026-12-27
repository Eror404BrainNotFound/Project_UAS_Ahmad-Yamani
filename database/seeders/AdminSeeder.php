<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminSeeder extends Seeder
{
    /**
     * Seed akun admin awal dari konfigurasi (environment).
     */
    public function run(): void
    {
        $email = strtolower(trim((string) config('portal.admin.email')));
        $password = config('portal.admin.password');

        if (blank($email) || blank($password)) {
            throw new RuntimeException(
                'ADMIN_EMAIL dan ADMIN_PASSWORD wajib diisi di .env sebelum menjalankan seeder.'
            );
        }

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => config('portal.admin.name') ?: 'Administrator Portal',
                'password' => $password,
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ]
        );
    }
}
