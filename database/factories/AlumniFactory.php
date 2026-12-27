<?php

namespace Database\Factories;

use App\Models\Alumni;
use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Alumni>
 */
class AlumniFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nama = fake()->name().', '.fake()->randomElement(['S.Kom.', 'S.T.', 'S.E.', 'S.Ds.', 'S.Ars.']);

        return [
            'study_program_id' => null,
            'nama' => $nama,
            'slug' => Str::slug($nama).'-'.fake()->unique()->numerify('####'),
            'program_studi' => fake()->randomElement([
                'Teknik Informatika & Sains Data',
                'Arsitektur & Perencanaan Wilayah',
                'Ekonomi Pembangunan & Kebijakan Publik',
                'Desain Komunikasi Visual',
            ]),
            'tahun_lulus' => fake()->numberBetween(2018, 2025),
            'pekerjaan' => fake()->jobTitle(),
            'instansi' => fake()->company(),
            'foto' => 'images/alumni_'.fake()->numberBetween(1, 4).'.jpg',
        ];
    }

    public function forStudyProgram(StudyProgram $studyProgram): static
    {
        return $this->state(fn (array $attributes) => [
            'study_program_id' => $studyProgram->id,
            'program_studi' => $studyProgram->nama,
        ]);
    }
}
