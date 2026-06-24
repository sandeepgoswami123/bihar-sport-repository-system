@extends('layouts.admin')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Permission Matrix</h1>
        <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Roles
        </a>
    </div>

    @if($permissions->isNotEmpty())
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Permission Matrix</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Permission</th>
                            @foreach($roles as $role)
                                <th class="text-center">
                                    <div class="badge bg-primary">{{ $role->display_name }}</div>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($permissions as $module => $modulePermissions)
                            <tr class="table-secondary">
                                <td colspan="{{ $roles->count() + 1 }}">
                                    <strong><i class="fas fa-folder me-2"></i>{{ $module }} Module</strong>
                                </td>
                            </tr>
                            @foreach($modulePermissions as $permission)
                                <tr>
                                    <td>
                                        <strong>{{ $permission->display_name }}</strong>
                                        <br><small class="text-muted">{{ $permission->name }}</small>
                                        @if($permission->description)
                                            <br><small class="text-info">{{ $permission->description }}</small>
                                        @endif
                                    </td>
                                    @foreach($roles as $role)
                                        <td class="text-center">
                                            @if($role->permissions->contains($permission->id))
                                                <i class="fas fa-check-circle text-success fa-lg"></i>
                                            @else
                                                <i class="fas fa-times-circle text-muted"></i>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    <div class="row">
        <div class="col-lg-6">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Available Permissions</h6>
                </div>
                <div class="card-body">
                    @if($permissions->isNotEmpty())
                        @foreach($permissions as $module => $modulePermissions)
                            <div class="mb-3">
                                <h6 class="text-primary"><i class="fas fa-folder me-2"></i>{{ $module }}</h6>
                                <div class="list-group list-group-flush">
                                    @foreach($modulePermissions as $permission)
                                        <div class="list-group-item border-0 px-0">
                                            <strong>{{ $permission->display_name }}</strong>
                                            <br><small class="text-muted">{{ $permission->name }}</small>
                                            @if($permission->description)
                                                <br><small class="text-info">{{ $permission->description }}</small>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted">No permissions found. Create permissions to manage role access.</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">System Roles</h6>
                </div>
                <div class="card-body">
                    @if($roles->isNotEmpty())
                        @foreach($roles as $role)
                            <div class="card border-primary mb-3">
                                <div class="card-body">
                                    <h6 class="card-title text-primary">{{ $role->display_name }}</h6>
                                    <p class="card-text small text-muted">{{ $role->description ?? 'No description provided' }}</p>
                                    <div class="mb-2">
                                        <span class="badge bg-info">{{ $role->permissions->count() }} permissions</span>
                                        @if($role->athletes_count ?? 0 > 0)
                                            <span class="badge bg-secondary">{{ $role->athletes_count }} assigned</span>
                                        @endif
                                    </div>
                                    @if($role->permissions->count() > 0)
                                        <div class="mt-2">
                                            @foreach($role->permissions->groupBy('module') as $module => $perms)
                                                <small class="badge bg-light text-dark me-1 mb-1">{{ $module }} ({{ $perms->count() }})</small>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted">No roles found. Create roles to organize permissions.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection