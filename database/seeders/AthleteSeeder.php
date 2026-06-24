<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AthleteSeeder extends Seeder
{
    public function run(): void
    {
        $athletes = [
            [
                'name' => 'Rajesh Kumar Singh',
                'email' => 'rajesh.kumar@biharsports.in',
                'password' => Hash::make('athlete123'),
                'phone' => '+91-9876543201',
                'unique_id' => 'ATH000001',
                'role' => 'athlete',
                'state_id' => '10', // Bihar
                'dob' => '1995-05-15',
                'father_name' => 'Ram Kumar Singh',
                'gender' => 'male',
                'blood_group' => 'B+',
                'bio' => 'Professional cricket player from Bihar with 5 years of experience.',
                'address' => json_encode([
                    'street' => 'Gandhi Maidan Road',
                    'city' => 'Patna',
                    'state' => 'Bihar',
                    'pincode' => '800001',
                    'country' => 'India'
                ]),

                'aadhaar_status' => 'verified',
                'is_approved' => true,
                'approved_at' => now(),
                'status' => 'active',
                'source' => 'manual',
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Priya Sharma',
                'email' => 'priya.sharma@biharsports.in',
                'password' => Hash::make('athlete123'),
                'phone' => '+91-9876543202',
                'unique_id' => 'ATH000002',
                'role' => 'athlete',
                'state_id' => '10', // Bihar
                'dob' => '1998-08-22',
                'father_name' => 'Suresh Sharma',
                'gender' => 'female',
                'blood_group' => 'A+',
                'bio' => 'National level badminton player representing Bihar state.',
                'address' => json_encode([
                    'street' => 'Boring Road',
                    'city' => 'Patna',
                    'state' => 'Bihar',
                    'pincode' => '800013',
                    'country' => 'India'
                ]),

                'aadhaar_status' => 'verified',
                'is_approved' => true,
                'approved_at' => now(),
                'status' => 'active',
                'source' => 'manual',
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Amit Kumar Yadav',
                'email' => 'amit.yadav@biharsports.in',
                'password' => Hash::make('athlete123'),
                'phone' => '+91-9876543203',
                'unique_id' => 'ATH000003',
                'role' => 'athlete',
                'state_id' => '10', // Bihar
                'dob' => '1996-12-10',
                'father_name' => 'Vinod Kumar Yadav',
                'gender' => 'male',
                'blood_group' => 'O+',
                'bio' => 'State champion in wrestling, representing Bihar in national competitions.',
                'address' => json_encode([
                    'street' => 'Kankarbagh Colony',
                    'city' => 'Patna',
                    'state' => 'Bihar',
                    'pincode' => '800020',
                    'country' => 'India'
                ]),

                'aadhaar_status' => 'verified',
                'is_approved' => true,
                'approved_at' => now(),
                'status' => 'active',
                'source' => 'manual',
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Sunita Devi',
                'email' => 'sunita.devi@biharsports.in',
                'password' => Hash::make('athlete123'),
                'phone' => '+91-9876543204',
                'unique_id' => 'ATH000004',
                'role' => 'athlete',
                'state_id' => '10', // Bihar
                'dob' => '1997-03-18',
                'father_name' => 'Ramesh Prasad',
                'gender' => 'female',
                'blood_group' => 'AB+',
                'bio' => 'Long distance runner specializing in marathon events.',
                'address' => json_encode([
                    'street' => 'Danapur Cantonment',
                    'city' => 'Danapur',
                    'state' => 'Bihar',
                    'pincode' => '801503',
                    'country' => 'India'
                ]),

                'aadhaar_status' => 'verified',
                'is_approved' => true,
                'approved_at' => now(),
                'status' => 'active',
                'source' => 'manual',
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Vikash Kumar',
                'email' => 'vikash.kumar@biharsports.in',
                'password' => Hash::make('athlete123'),
                'phone' => '+91-9876543205',
                'unique_id' => 'ATH000005',
                'role' => 'athlete',
                'state_id' => '10', // Bihar
                'dob' => '1999-07-25',
                'father_name' => 'Manoj Kumar',
                'gender' => 'male',
                'blood_group' => 'B-',
                'bio' => 'Professional footballer playing as midfielder for Bihar state team.',
                'address' => json_encode([
                    'street' => 'Rajendra Nagar',
                    'city' => 'Patna',
                    'state' => 'Bihar',
                    'pincode' => '800016',
                    'country' => 'India'
                ]),

                'aadhaar_status' => 'verified',
                'is_approved' => true,
                'approved_at' => now(),
                'status' => 'active',
                'source' => 'manual',
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now()
            ]
        ];

        foreach ($athletes as $athlete) {
            DB::table('athletes')->insert($athlete);
        }

        $this->command->info('5 sample athletes seeded successfully!');
        $this->command->info('All athletes have password: athlete123');
    }
}