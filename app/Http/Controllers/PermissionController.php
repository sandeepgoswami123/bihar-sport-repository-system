<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use Illuminate\Http\Request;
use App\Services\AuthService;


class PermissionController extends Controller
{
    public function index()
    {
        $permissions = Permission::orderBy('module')->orderBy('name')->get()->groupBy('module');
        return view('admin.permissions.index', compact('permissions'));
    }

    public function create()
    {
        $modules = ['athletes', 'state_admins', 'kyc', 'reports', 'competitions', 'settings'];
        return view('admin.permissions.create', compact('modules'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:permissions',
            'display_name' => 'required|string',
            'module' => 'required|string',
            'description' => 'nullable|string'
        ]);

        $permission = Permission::create($request->all());
        
        // Log permission creation
        \App\Services\ActivityLogService::logSuperAdmin(
            AuthService::id(),
            AuthService::user()->name,
            'create',
            'permission',
            $permission->id,
            "Created Permission: {$permission->display_name} ({$permission->name})"
        );
        
        \Illuminate\Support\Facades\Log::info('Permission created', ['permission' => $permission->name, 'admin' => AuthService::user() ? AuthService::user()->email : 'unknown']);
        
        return redirect()->route('admin.permissions.index')->with('success', 'Permission created successfully');
    }

    public function edit(Permission $permission)
    {
        $modules = ['athletes', 'state_admins', 'kyc', 'reports', 'competitions', 'settings'];
        return view('admin.permissions.edit', compact('permission', 'modules'));
    }

    public function update(Request $request, Permission $permission)
    {
        $request->validate([
            'name' => 'required|string|unique:permissions,name,' . $permission->id,
            'display_name' => 'required|string',
            'module' => 'required|string',
            'description' => 'nullable|string'
        ]);

        $oldValues = $permission->getOriginal();
        $permission->update($request->all());
        
        // Log permission update
        \App\Services\ActivityLogService::logSuperAdmin(
            AuthService::id(),
            AuthService::user()->name,
            'update',
            'permission',
            $permission->id,
            "Updated Permission: {$permission->display_name}",
            $oldValues,
            $permission->toArray()
        );
        
        \Illuminate\Support\Facades\Log::info('Permission updated', ['permission' => $permission->name, 'admin' => AuthService::user() ? AuthService::user()->email : 'unknown']);
        
        return redirect()->route('admin.permissions.index')->with('success', 'Permission updated successfully');
    }

    public function destroy(Permission $permission)
    {
        // Log permission deletion
        \App\Services\ActivityLogService::logSuperAdmin(
            AuthService::id(),
            AuthService::user()->name,
            'delete',
            'permission',
            $permission->id,
            "Deleted Permission: {$permission->display_name} ({$permission->name})"
        );
        
        $permission->delete();
        \Illuminate\Support\Facades\Log::info('Permission deleted', ['permission' => $permission->name, 'admin' => AuthService::user() ? AuthService::user()->email : 'unknown']);
        
        return redirect()->route('admin.permissions.index')->with('success', 'Permission deleted successfully');
    }
}