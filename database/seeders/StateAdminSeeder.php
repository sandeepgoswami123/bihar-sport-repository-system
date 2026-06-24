<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StateAdmin;
use Illuminate\Support\Facades\Hash;

class StateAdminSeeder extends Seeder
{
    public function run(): void
    {
        // Get the first super admin ID
        $superAdminId = \App\Models\SuperAdmin::first()?->id;
        
        if (!$superAdminId) {
            $this->command->warn('No super admin found. Skipping state admin seeding.');
            return;
        }
        
        $stateAdmins = [
            [
                'name' => 'Rajesh Kumar',
                'email' => 'rajesh.kumar@biharsports.in',
                'phone' => '+919876543210',
                'state_id' => 1,
                'status' => 'active',
            ],
            [
                'name' => 'Priya Singh',
                'email' => 'priya.singh@biharsports.in',
                'phone' => '+919876543211',
                'state_id' => 1,
                'status' => 'active',
            ],
            [
                'name' => 'Amit Sharma',
                'email' => 'amit.sharma@biharsports.in',
                'phone' => '+919876543212',
                'state_id' => 1,
                'status' => 'active',
            ],
            [
                'name' => 'Sunita Devi',
                'email' => 'sunita.devi@biharsports.in',
                'phone' => '+919876543213',
                'state_id' => 1,
                'status' => 'active',
            ],
            [
                'name' => 'Vikram Yadav',
                'email' => 'vikram.yadav@biharsports.in',
                'phone' => '+919876543214',
                'state_id' => 1,
                'status' => 'active',
            ],
        ];

        foreach ($stateAdmins as $admin) {
            StateAdmin::create(array_merge($admin, [
                'password' => Hash::make('password123'),
                'super_admin_id' => $superAdminId,
            ]));
        }
    }
}
