<?php

namespace Database\Factories;

use App\Models\HeroSlide;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HeroSlide>
 */
class HeroSlideFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'judul' => fake()->sentence(4),
            'caption' => fake()->sentence(8),
            'gambar' => 'images/hero_arch_'.fake()->numberBetween(1, 2).'.jpg',
            'gambar_alt' => fake()->sentence(6),
            'tautan' => null,
            'teks_tautan' => null,
            'urutan' => fake()->numberBetween(1, 5),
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
