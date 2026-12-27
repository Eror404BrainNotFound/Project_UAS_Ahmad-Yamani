<?php

namespace Database\Factories;

use App\Models\JobVacancy;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<JobVacancy>
 */
class JobVacancyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $judul = fake()->unique()->jobTitle();

        return [
            'user_id' => User::factory()->admin(),
            'judul' => $judul,
            'slug' => Str::slug($judul).'-'.fake()->unique()->numerify('####'),
            'perusahaan' => fake()->company(),
            'lokasi' => fake()->randomElement(['Jakarta Pusat', 'Bandung', 'Surabaya', 'Yogyakarta', 'Remote']),
            'jenis' => fake()->randomElement(JobVacancy::JENIS),
            'deskripsi' => implode("\n\n", fake()->paragraphs(3)),
            'batas_lamaran' => fake()->dateTimeBetween('now', '+3 months')->format('Y-m-d'),
            'tautan_lamar' => fake()->url(),
            'logo' => null,
            'status_aktif' => true,
        ];
    }

    public function kadaluarsa(): static
    {
        return $this->state(fn (array $attributes) => [
            'batas_lamaran' => fake()->dateTimeBetween('-3 months', '-1 day')->format('Y-m-d'),
        ]);
    }

    public function nonaktif(): static
    {
        return $this->state(fn (array $attributes) => [
            'status_aktif' => false,
        ]);
    }
}
