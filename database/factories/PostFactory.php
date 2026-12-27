<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $judul = rtrim(fake()->unique()->sentence(5), '.');

        return [
            'user_id' => User::factory(),
            'type' => Post::TYPE_BERITA,
            'judul' => $judul,
            'slug' => Str::slug($judul).'-'.fake()->unique()->numerify('####'),
            'kategori' => fake()->randomElement(['Sorotan Utama', 'Kisah Alumni', 'Panduan Karier', 'Liputan Kampus']),
            'ringkasan' => fake()->paragraph(),
            'isi' => implode("\n\n", fake()->paragraphs(3)),
            'gambar' => 'images/news_thumb_'.fake()->numberBetween(1, 2).'.jpg',
            'gambar_alt' => fake()->sentence(4),
            'penulis' => fake()->randomElement(['Redaksi Nusantara', 'Tim Redaksi']),
            'menit_baca' => fake()->numberBetween(3, 8),
            'penting' => false,
            'status_aktif' => true,
            'published_at' => fake()->dateTimeBetween('-6 months', 'now'),
        ];
    }

    public function berita(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => Post::TYPE_BERITA,
        ]);
    }

    public function pengumuman(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => Post::TYPE_PENGUMUMAN,
            'kategori' => fake()->randomElement(['Beasiswa', 'Rekrutmen', 'Tracer Study', 'Layanan', 'Karier']),
            'gambar' => null,
            'gambar_alt' => null,
            'menit_baca' => null,
        ]);
    }

    public function penting(): static
    {
        return $this->state(fn (array $attributes) => [
            'penting' => true,
        ]);
    }

    public function nonaktif(): static
    {
        return $this->state(fn (array $attributes) => [
            'status_aktif' => false,
        ]);
    }
}
