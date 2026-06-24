<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Permission;
use App\Models\StateAdmin;
use Illuminate\Http\Request;
use App\Services\AuthService;


class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::with('permissions')->withCount('stateAdmins')->get();
        return view('admin.roles.index', compact('roles'));
    }

    public function create()
    {
        $permissions = Permission::all()->groupBy('module');
        if ($permissions->isEmpty()) {
            $permissions = collect();
        }
        return view('admin.roles.create', compact('permissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:roles|max:255',
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'permissions' => 'array'
        ]);

        $role = Role::create([
            'name' => $request->name,
            'display_name' => $request->display_name,
            'description' => $request->description,
            'guard_name' => 'web'
        ]);

        if ($request->permissions) {
            $role->permissions()->sync($request->permissions);
        }
        
        // Log role creation
        \App\Services\ActivityLogService::logSuperAdmin(
            AuthService::id(),
            AuthService::user()->name,
            'create',
            'role',
            $role->id,
            "Created Role: {$role->display_name} ({$role->name})"
        );
        
        \Illuminate\Support\Facades\Log::info('Role created', ['role' => $role->name, 'admin' => AuthService::user() ? AuthService::user()->email : 'unknown']);

        return redirect()->route('admin.roles.index')->with('success', 'Role created successfully');
    }

    public function edit(Role $role)
    {
        $permissions = Permission::all()->groupBy('module');
        if ($permissions->isEmpty()) {
            $permissions = collect();
        }
        $rolePermissions = $role->permissions->pluck('id')->toArray();
        return view('admin.roles.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $role->id,
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'permissions' => 'array'
        ]);

        $role->update([
            'name' => $request->name,
            'display_name' => $request->display_name,
            'description' => $request->description
        ]);

        $oldValues = $role->getOriginal();
        $role->permissions()->sync($request->permissions ?? []);
        
        // Log role update
        \App\Services\ActivityLogService::logSuperAdmin(
            AuthService::id(),
            AuthService::user()->name,
            'update',
            'role',
            $role->id,
            "Updated Role: {$role->display_name}",
            $oldValues,
            $role->toArray()
        );
        
        \Illuminate\Support\Facades\Log::info('Role updated', ['role' => $role->name, 'admin' => AuthService::user() ? AuthService::user()->email : 'unknown']);

        return redirect()->route('admin.roles.index')->with('success', 'Role updated successfully');
    }

    public function destroy(Role $role)
    {
        if ($role->stateAdmins()->count() > 0) {
            return back()->with('error', 'Cannot delete role with assigned state admins');
        }

        // Log role deletion
        \App\Services\ActivityLogService::logSuperAdmin(
            AuthService::id(),
            AuthService::user()->name,
            'delete',
            'role',
            $role->id,
            "Deleted Role: {$role->display_name} ({$role->name})"
        );
        
        \Illuminate\Support\Facades\Log::info('Role deleted', ['role' => $role->name, 'admin' => AuthService::user() ? AuthService::user()->email : 'unknown']);
        $role->delete();
        return back()->with('success', 'Role deleted successfully');
    }

    public function permissions()
    {
        $permissions = Permission::all()->groupBy('module');
        $roles = Role::with('permissions')->get();
        return view('admin.roles.permissions', compact('permissions', 'roles'));
    }
}