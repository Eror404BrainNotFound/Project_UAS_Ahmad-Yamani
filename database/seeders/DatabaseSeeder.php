<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            StudyProgramSeeder::class,
            AlumniSeeder::class,
            PostSeeder::class,
            PageSeeder::class,
            FacilitySeeder::class,
            HeroSlideSeeder::class,
            TestimonialSeeder::class,
            SiteLinkSeeder::class,
            JobVacancySeeder::class,
        ]);
    }
}
