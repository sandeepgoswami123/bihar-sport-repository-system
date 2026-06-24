<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\Role;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        // Get super admin role
        $superAdminRole = Role::where('name', 'super_admin_full')->first();
        
        // Check if super admin already exists
        $existingSuperAdmin = DB::table('super_admins')
            ->where('email', env('SUPER_ADMIN_EMAIL', 'admin@biharsports.in'))
            ->first();
        
        if (!$existingSuperAdmin) {
            DB::table('super_admins')->insert([
                'name' => env('SUPER_ADMIN_NAME', 'Super Administrator'),
                'email' => env('SUPER_ADMIN_EMAIL', 'admin@biharsports.in'),
                'password' => Hash::make(env('SUPER_ADMIN_PASSWORD', 'admin123')),
                'phone' => '+91-9876543210',
                'unique_id' => 'SA000001',
                'status' => 'active',
                'role_id' => $superAdminRole?->id,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now()
            ]);
            
            $this->command->info('✅ Super Admin created successfully!');
            $this->command->info('Email: ' . env('SUPER_ADMIN_EMAIL', 'admin@biharsports.in'));
            $this->command->info('Password: ' . env('SUPER_ADMIN_PASSWORD', 'admin123'));
        } else {
            // Update existing super admin
            DB::table('super_admins')
                ->where('email', env('SUPER_ADMIN_EMAIL', 'admin@biharsports.in'))
                ->update([
                    'role_id' => $superAdminRole?->id,
                    'updated_at' => now()
                ]);
            
            $this->command->info('✅ Super Admin already exists and updated!');
            $this->command->info('Email: ' . env('SUPER_ADMIN_EMAIL', 'admin@biharsports.in'));
        }
    }
}
