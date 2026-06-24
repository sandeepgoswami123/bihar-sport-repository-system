<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Run the comprehensive seeder that handles all data
        $this->call([
            ComprehensiveSeeder::class,
            AthleteSeeder::class,
            StateAdminSeeder::class,
            AcademySeeder::class,
            CoachSeeder::class,
            TournamentSeeder::class,
            TEventSeeder::class,
        ]);
    }
}