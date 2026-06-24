<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Athlete;
use Illuminate\Support\Facades\Hash;

class CoachSeeder extends Seeder
{
    public function run(): void
    {
        // Get existing academy IDs
        $academyIds = \App\Models\Academy::pluck('id')->toArray();
        
        if (empty($academyIds)) {
            $this->command->warn('No academies found. Skipping coach seeding.');
            return;
        }
        
        $coaches = [
            [
                'name' => 'Ramesh Pandey',
                'email' => 'ramesh.pandey@coach.in',
                'phone' => '+919988776655',
                'user_role' => 'coach',
                'gender' => 'male',
                'bio' => 'Experienced cricket coach with 15 years of coaching experience. Specialized in batting techniques.',
                'academy_id' => $academyIds[0] ?? null,
                'is_approved' => true,
                'status' => 'active',
            ],
            [
                'name' => 'Kavita Sharma',
                'email' => 'kavita.sharma@coach.in',
                'phone' => '+919988776656',
                'user_role' => 'coach',
                'gender' => 'female',
                'bio' => 'Professional football coach with international certifications. Focus on youth development.',
                'academy_id' => $academyIds[1] ?? $academyIds[0] ?? null,
                'is_approved' => true,
                'status' => 'active',
            ],
            [
                'name' => 'Suresh Kumar',
                'email' => 'suresh.kumar@coach.in',
                'phone' => '+919988776657',
                'user_role' => 'coach',
                'gender' => 'male',
                'bio' => 'Hockey coach with national level playing experience. Specialized in defensive strategies.',
                'academy_id' => $academyIds[2] ?? $academyIds[0] ?? null,
                'is_approved' => true,
                'status' => 'active',
            ],
            [
                'name' => 'Anjali Verma',
                'email' => 'anjali.verma@coach.in',
                'phone' => '+919988776658',
                'user_role' => 'coach',
                'gender' => 'female',
                'bio' => 'Badminton coach with state championship medals. Expert in singles and doubles coaching.',
                'academy_id' => $academyIds[3] ?? $academyIds[0] ?? null,
                'is_approved' => true,
                'status' => 'active',
            ],
            [
                'name' => 'Manoj Singh',
                'email' => 'manoj.singh@coach.in',
                'phone' => '+919988776659',
                'user_role' => 'coach',
                'gender' => 'male',
                'bio' => 'Athletics coach specializing in sprinting and long jump. Former national athlete.',
                'academy_id' => $academyIds[4] ?? $academyIds[0] ?? null,
                'is_approved' => true,
                'status' => 'active',
            ],
        ];

        foreach ($coaches as $coach) {
            Athlete::create(array_merge($coach, [
                'password' => Hash::make('coach123'),
                'state_id' => 1,
                'aadhaar_status' => 'verified',
            ]));
        }
    }
}
