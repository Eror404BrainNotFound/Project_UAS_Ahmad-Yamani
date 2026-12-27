<?php

namespace Database\Factories;

use App\Models\Alumni;
use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Testimonial>
 */
class TestimonialFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'alumni_id' => null,
            'kutipan' => fake()->paragraph(),
            'nama' => fake()->name(),
            'keterangan' => fake()->jobTitle().' di '.fake()->company(),
            'foto' => 'images/alumni_'.fake()->numberBetween(1, 4).'.jpg',
            'urutan' => fake()->numberBetween(1, 10),
            'status_aktif' => true,
        ];
    }

    public function forAlumni(Alumni $alumni): static
    {
        return $this->state(fn (array $attributes) => [
            'alumni_id' => $alumni->id,
            'nama' => $alumni->nama,
            'foto' => $alumni->foto,
        ]);
    }

    public function nonaktif(): static
    {
        return $this->state(fn (array $attributes) => [
            'status_aktif' => false,
        ]);
    }
}
