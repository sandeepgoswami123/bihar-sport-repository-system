<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Services\AuthService;
use App\Models\SuperAdmin;
use App\Models\StateAdmin;

class SuperAdminProfileController extends Controller
{
    public function show()
    {
        $user = AuthService::user();
        
        // Load role and permissions for state admins
        if (AuthService::isStateAdmin() && $user instanceof StateAdmin) {
            $user->load('role.permissions');
        }
        
        // For Super Admin, load role directly from super_admins table
        if (AuthService::isSuperAdmin() && $user instanceof SuperAdmin) {
            $user->load('role.permissions');
        }
        
        return view('admin.profile.show', compact('user'));
    }

    public function edit()
    {
        if (!AuthService::isSuperAdmin()) {
            abort(403, 'Only Super Admin can edit profile');
        }
        
        $user = AuthService::user();
        
        // Load role directly from super_admins table
        if ($user instanceof SuperAdmin) {
            $user->load('role.permissions');
            
            // Safety check: Ensure Super Admin has super_admin_full role
            if (!$user->role || $user->role->name !== 'super_admin_full') {
                $superAdminFullRole = \App\Models\Role::where('name', 'super_admin_full')->first();
                if ($superAdminFullRole) {
                    $user->update(['role_id' => $superAdminFullRole->id]);
                    $user->load('role.permissions'); // Reload the relationship
                }
            }
        }
        
        return view('admin.profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        if (!AuthService::isSuperAdmin()) {
            abort(403, 'Only Super Admin can update profile');
        }
        
        $user = AuthService::user();
        
        // Check if user has super_admin_full role - if so, prevent role changes
        $currentRole = $user->role ?? \App\Models\Role::where('name', 'super_admin_full')->first();
        $isSuperAdminFullRole = $currentRole && $currentRole->name === 'super_admin_full';
        
        $validationRules = [
            'name' => 'required|string|max:255',
            'current_password' => 'nullable|required_with:password',
            'password' => 'nullable|min:8|confirmed'
        ];
        
        // Only allow role_id validation if not super_admin_full role
        if (!$isSuperAdminFullRole) {
            $validationRules['role_id'] = 'nullable|exists:roles,id';
        }
        
        $request->validate($validationRules);

        // Verify current password if changing password
        if ($request->filled('password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect']);
            }
        }

        $data = [
            'name' => $request->name
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if ($user instanceof SuperAdmin) {
            // Only allow role change if not super_admin_full role
            if (!$isSuperAdminFullRole && $request->filled('role_id')) {
                $data['role_id'] = $request->role_id;
            }
            
            $user->update($data);
        }

        $message = 'Profile updated successfully';
        if (!$isSuperAdminFullRole && $request->filled('role_id')) {
            $message .= ' and role assigned';
        }
        $message .= '.';

        return redirect()->route('admin.profile.show')->with('success', $message);
    }
}