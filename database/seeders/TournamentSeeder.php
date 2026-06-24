<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tournament;
use Carbon\Carbon;

class TournamentSeeder extends Seeder
{
    public function run(): void
    {
        // Get the first state admin ID
        $stateAdminId = \App\Models\StateAdmin::first()?->id;
        
        if (!$stateAdminId) {
            $this->command->warn('No state admin found. Skipping tournament seeding.');
            return;
        }
        
        $tournaments = [
            [
                'unique_id' => 'TRN000001',
                'state_admin_id' => $stateAdminId,
                'tournament_type' => 'national',
                'name' => 'Bihar State Cricket Championship',
                'edition' => '15th Edition',
                'year' => 2025,
                'sports' => 'Cricket',
                'category' => 'Senior',
                'age_category' => 'Open',
                'start_date' => Carbon::now()->addDays(15)->format('Y-m-d'),
                'end_date' => Carbon::now()->addDays(25)->format('Y-m-d'),
                'country' => 'India',
                'state' => 'Bihar',
                'city' => 'Patna',
            ],
            [
                'unique_id' => 'TRN000002',
                'state_admin_id' => $stateAdminId,
                'tournament_type' => 'national',
                'name' => 'Inter-District Football League',
                'edition' => '8th Edition',
                'year' => 2025,
                'sports' => 'Football',
                'category' => 'Junior',
                'age_category' => 'Under-19',
                'start_date' => Carbon::now()->addDays(30)->format('Y-m-d'),
                'end_date' => Carbon::now()->addDays(45)->format('Y-m-d'),
                'country' => 'India',
                'state' => 'Bihar',
                'city' => 'Gaya',
            ],
            [
                'unique_id' => 'TRN000003',
                'state_admin_id' => $stateAdminId,
                'tournament_type' => 'international',
                'name' => 'South Asian Hockey Championship',
                'edition' => '3rd Edition',
                'year' => 2025,
                'sports' => 'Hockey',
                'category' => 'Senior',
                'age_category' => 'Open',
                'start_date' => Carbon::now()->addDays(60)->format('Y-m-d'),
                'end_date' => Carbon::now()->addDays(70)->format('Y-m-d'),
                'country' => 'India',
                'state' => 'Bihar',
                'city' => 'Patna',
            ],
            [
                'unique_id' => 'TRN000004',
                'state_admin_id' => $stateAdminId,
                'tournament_type' => 'national',
                'name' => 'Bihar Athletics Meet',
                'edition' => '20th Edition',
                'year' => 2024,
                'sports' => 'Athletics',
                'category' => 'Senior',
                'age_category' => 'Open',
                'start_date' => Carbon::now()->subDays(30)->format('Y-m-d'),
                'end_date' => Carbon::now()->subDays(25)->format('Y-m-d'),
                'country' => 'India',
                'state' => 'Bihar',
                'city' => 'Muzaffarpur',
            ],
            [
                'unique_id' => 'TRN000005',
                'state_admin_id' => $stateAdminId,
                'tournament_type' => 'national',
                'name' => 'State Badminton Championship',
                'edition' => '12th Edition',
                'year' => 2024,
                'sports' => 'Badminton',
                'category' => 'Junior',
                'age_category' => 'Under-17',
                'start_date' => Carbon::now()->subDays(60)->format('Y-m-d'),
                'end_date' => Carbon::now()->subDays(55)->format('Y-m-d'),
                'country' => 'India',
                'state' => 'Bihar',
                'city' => 'Bhagalpur',
            ],
        ];

        foreach ($tournaments as $tournament) {
            Tournament::create($tournament);
        }
    }
}
