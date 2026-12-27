<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nama = ucwords(fake()->unique()->words(3, true));

        return [
            'nama' => $nama,
            'slug' => Str::slug($nama).'-'.fake()->unique()->numerify('###'),
            'jenjang' => fake()->randomElement(['D3', 'S1', 'S2']),
            'deskripsi' => fake()->paragraph(),
            'prospek_karier' => [
                fake()->jobTitle(),
                fake()->jobTitle(),
                fake()->jobTitle(),
            ],
            'persentase_terserap' => fake()->numberBetween(80, 98),
            'mitra' => fake()->numberBetween(10, 70).' mitra industri',
            'gambar' => null,
            'urutan' => fake()->numberBetween(1, 10),
            'status_aktif' => true,
        ];
    }

    public function nonaktif(): static
    {
        return $this->state(fn (array $attributes) => [
            'status_aktif' => false,
        ]);
    }
}
