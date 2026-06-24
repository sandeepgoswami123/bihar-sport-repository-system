@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Roles Management</h1>
        <div>
            <a href="{{ route('admin.permissions.index') }}" class="btn btn-outline-primary">Manage Permissions</a>
            <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">Add Role</a>
        </div>
    </div>

    <div class="row">
        @foreach($roles as $role)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">{{ $role->display_name }}</h5>
                    <span class="badge bg-info">{{ $role->state_admins_count }} users</span>
                </div>
                <div class="card-body">
                    <p class="text-muted">{{ $role->description }}</p>
                    <div class="mb-3">
                        <strong>Permissions:</strong>
                        <div class="mt-2">
                            @foreach($role->permissions->groupBy('module') as $module => $permissions)
                            <div class="mb-2">
                                <small class="text-uppercase text-muted">{{ $module }}</small>
                                <div>
                                    @foreach($permissions as $permission)
                                    <span class="badge bg-secondary me-1">{{ $permission->display_name }}</span>
                                    @endforeach
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                    @if($role->state_admins_count == 0)
                    <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this role?')">Delete</button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection