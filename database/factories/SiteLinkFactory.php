<?php

namespace Database\Factories;

use App\Models\SiteLink;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SiteLink>
 */
class SiteLinkFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'label' => ucwords(fake()->unique()->words(3, true)),
            'url' => fake()->url(),
            'kategori' => fake()->randomElement(['sistem_informasi', 'eksternal', 'mitra']),
            'ikon' => null,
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
