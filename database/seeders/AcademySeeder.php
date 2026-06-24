<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Academy;
use Illuminate\Support\Facades\Hash;

class AcademySeeder extends Seeder
{
    public function run(): void
    {
        $academies = [
            [
                'unique_id' => 'ACD000001',
                'name' => 'Bihar Sports Academy',
                'email' => 'contact@biharsportsacademy.in',
                'phone' => '+919123456780',
                'state_id' => 1,
                'district' => 'Patna',
                'sports_list' => ['cricket', 'football', 'hockey'],
                'status' => 'active',
            ],
            [
                'unique_id' => 'ACD000002',
                'name' => 'Patna Cricket Academy',
                'email' => 'info@patnacricket.in',
                'phone' => '+919123456781',
                'state_id' => 1,
                'district' => 'Patna',
                'sports_list' => ['cricket'],
                'status' => 'active',
            ],
            [
                'unique_id' => 'ACD000003',
                'name' => 'Gaya Football Academy',
                'email' => 'contact@gayafootball.in',
                'phone' => '+919123456782',
                'state_id' => 1,
                'district' => 'Gaya',
                'sports_list' => ['football'],
                'status' => 'active',
            ],
            [
                'unique_id' => 'ACD000004',
                'name' => 'Muzaffarpur Sports Center',
                'email' => 'info@muzaffarpursports.in',
                'phone' => '+919123456783',
                'state_id' => 1,
                'district' => 'Muzaffarpur',
                'sports_list' => ['badminton', 'table_tennis', 'athletics'],
                'status' => 'active',
            ],
            [
                'unique_id' => 'ACD000005',
                'name' => 'Bhagalpur Hockey Academy',
                'email' => 'contact@bhagalpurhockey.in',
                'phone' => '+919123456784',
                'state_id' => 1,
                'district' => 'Bhagalpur',
                'sports_list' => ['hockey'],
                'status' => 'active',
            ],
        ];

        foreach ($academies as $academy) {
            Academy::create(array_merge($academy, [
                'password' => Hash::make('academy123'),
            ]));
        }
    }
}
