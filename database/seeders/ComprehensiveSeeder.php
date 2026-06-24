<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\StateAdmin;
use App\Models\Athlete;
use App\Models\Role;
use App\Models\Permission;
use App\Models\State;

class ComprehensiveSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Permissions (comprehensive set - matching existing database)
        $permissions = [
            // Athletes Module
            ['name' => 'athletes.view', 'display_name' => 'View Athletes', 'module' => 'athletes', 'description' => 'View athlete profiles and data'],
            ['name' => 'athletes.manage', 'display_name' => 'Manage Athletes', 'module' => 'athletes', 'description' => 'Create, edit, and update athlete profiles'],
            ['name' => 'athletes.approve', 'display_name' => 'Approve Athletes', 'module' => 'athletes', 'description' => 'Approve or reject athlete applications'],
            ['name' => 'athletes.delete', 'display_name' => 'Delete Athletes', 'module' => 'athletes', 'description' => 'Delete athlete records permanently'],
            ['name' => 'athletes.suspend', 'display_name' => 'Suspend/Unsuspend Athletes', 'module' => 'athletes', 'description' => 'Suspend or unsuspend athlete accounts'],
            ['name' => 'athletes.status', 'display_name' => 'Enable/Disable Athletes', 'module' => 'athletes', 'description' => 'Enable or disable athlete accounts'],
            ['name' => 'athletes.reject', 'display_name' => 'Reject Athletes', 'module' => 'athletes', 'description' => 'Reject athlete applications'],
            ['name' => 'athletes.export', 'display_name' => 'Export Athletes', 'module' => 'athletes', 'description' => 'Export athlete data to Excel/CSV'],
            ['name' => 'athletes.import', 'display_name' => 'Import Athletes', 'module' => 'athletes', 'description' => 'Import athlete data from Excel/CSV'],
            
            // KYC Module
            ['name' => 'kyc.view', 'display_name' => 'View KYC', 'module' => 'kyc', 'description' => 'View KYC documents and status'],
            ['name' => 'kyc.manage', 'display_name' => 'Manage KYC', 'module' => 'kyc', 'description' => 'Verify, reject, or reset KYC status'],
            ['name' => 'kyc.verify', 'display_name' => 'Verify KYC', 'module' => 'kyc', 'description' => 'Verify KYC documents and approve'],
            ['name' => 'kyc.reject', 'display_name' => 'Reject KYC', 'module' => 'kyc', 'description' => 'Reject KYC documents with reason'],
            
            // Reports Module
            ['name' => 'reports.view', 'display_name' => 'View Reports', 'module' => 'reports', 'description' => 'View system reports and analytics'],
            ['name' => 'reports.export', 'display_name' => 'Export Reports', 'module' => 'reports', 'description' => 'Export reports to various formats'],
            
            // Competitions Module
            ['name' => 'competitions.view', 'display_name' => 'View Competitions', 'module' => 'competitions', 'description' => 'View competition data and results'],
            ['name' => 'competitions.manage', 'display_name' => 'Manage Competitions', 'module' => 'competitions', 'description' => 'Create, edit, and manage competitions'],
            
            // Federation Admins Module
            ['name' => 'federation_admins.view', 'display_name' => 'View Federation Admins', 'module' => 'federation_admins', 'description' => 'View federation administrator profiles'],
            ['name' => 'federation_admins.manage', 'display_name' => 'Manage Federation Admins', 'module' => 'federation_admins', 'description' => 'Create, edit, and manage federation administrators'],
            ['name' => 'federation_admins.suspend', 'display_name' => 'Suspend/Unsuspend Federation Admins', 'module' => 'federation_admins', 'description' => 'Suspend or unsuspend federation admin accounts'],
            ['name' => 'federation_admins.status', 'display_name' => 'Enable/Disable Federation Admins', 'module' => 'federation_admins', 'description' => 'Enable or disable federation admin accounts'],
            ['name' => 'federation_admins.delete', 'display_name' => 'Delete Federation Admins', 'module' => 'federation_admins', 'description' => 'Delete federation administrator accounts'],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission['name']],
                $permission
            );
        }

        // 2. Create Roles (comprehensive permissions)
        $roles = [
            [
                'name' => 'super_admin_full',
                'display_name' => 'Super Admin (Full Access)',
                'description' => 'Complete system access with all permissions',
                'guard_name' => 'web',
                'permissions' => array_column($permissions, 'name')
            ],
            [
                'name' => 'super_admin_manager',
                'display_name' => 'Super Admin Manager',
                'description' => 'Advanced management access with most permissions',
                'guard_name' => 'web',
                'permissions' => [
                    'athletes.view', 'athletes.manage', 'athletes.approve', 'athletes.suspend', 'athletes.status', 'athletes.reject', 'athletes.export', 'athletes.import',
                    'kyc.view', 'kyc.manage', 'kyc.verify', 'kyc.reject',
                    'reports.view', 'reports.export',
                    'competitions.view', 'competitions.manage',
                    'federation_admins.view', 'federation_admins.manage', 'federation_admins.suspend', 'federation_admins.status'
                ]
            ],
            [
                'name' => 'state_admin_manager',
                'display_name' => 'Federation Admin Manager',
                'description' => 'Full management access for assigned federation',
                'guard_name' => 'web',
                'permissions' => [
                    'athletes.view', 'athletes.manage', 'athletes.approve', 'athletes.suspend', 'athletes.status', 'athletes.reject',
                    'kyc.view', 'kyc.manage', 'kyc.verify', 'kyc.reject',
                    'reports.view', 'competitions.view'
                ]
            ],
            [
                'name' => 'state_admin_viewer',
                'display_name' => 'Federation Admin Viewer',
                'description' => 'Read-only access for assigned federation',
                'guard_name' => 'web',
                'permissions' => [
                    'athletes.view', 'kyc.view', 'reports.view'
                ]
            ],
            [
                'name' => 'state_admin_limited',
                'display_name' => 'Federation Admin Limited',
                'description' => 'Basic view access only',
                'guard_name' => 'web',
                'permissions' => ['athletes.view', 'kyc.view']
            ]
        ];

        foreach ($roles as $roleData) {
            $role = Role::firstOrCreate(
                ['name' => $roleData['name']],
                [
                    'display_name' => $roleData['display_name'],
                    'description' => $roleData['description'],
                    'guard_name' => $roleData['guard_name']
                ]
            );

            // Assign permissions to role
            $permissionIds = Permission::whereIn('name', $roleData['permissions'])->pluck('id');
            $role->permissions()->sync($permissionIds);
        }

        // 3. Create/Update Super Admin in super_admins table with latest role
        $superAdminRole = Role::where('name', 'super_admin_full')->first();
        
        $existingSuperAdmin = DB::table('super_admins')->where('email', 'admin@biharsports.in')->first();
        
        if (!$existingSuperAdmin) {
            $superAdminRecord = DB::table('super_admins')->insertGetId([
                'name' => 'Super Administrator',
                'email' => 'admin@biharsports.in',
                'password' => Hash::make('admin123'),
                'phone' => '+91-9876543210',
                'unique_id' => 'SA000001',
                'status' => 'active',
                'role_id' => $superAdminRole?->id,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now()
            ]);
        } else {
            // Always update existing super admin with latest role
            DB::table('super_admins')
                ->where('email', 'admin@biharsports.in')
                ->update([
                    'role_id' => $superAdminRole?->id,
                    'updated_at' => now()
                ]);
            $superAdminRecord = $existingSuperAdmin->id;
        }
        
        // 4. Federation Admins role management (using permissions column)
        $stateAdminManagerRole = Role::where('name', 'state_admin_manager')->first();
        
        // Update existing state admins permissions if needed
        if ($stateAdminManagerRole) {
            $permissions = $stateAdminManagerRole->permissions()->pluck('name')->toArray();
            DB::table('state_admins')
                ->whereNull('permissions')
                ->update([
                    'permissions' => json_encode($permissions),
                    'updated_at' => now()
                ]);
        }

        // Remove any existing Super Admin from state_admins table
        StateAdmin::where('email', 'admin@biharsports.in')->delete();

        // Note: Sample data removed for production. Only essential system data is seeded.

        $this->command->info('System seeding completed successfully!');
        $this->command->info('Super Admin: admin@biharsports.in / admin123');
    }
}