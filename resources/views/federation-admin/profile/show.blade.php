@extends('layouts.federation-admin')
@section('title', 'My Profile')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">My Profile</h1>
            <p class="mb-0 text-muted">Manage your account information</p>
        </div>
        <div>
            <a href="{{ route('federation-admin.profile.edit') }}" class="btn btn-primary">
                <i class="fas fa-edit me-2"></i>Edit Profile
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-user me-2"></i>Profile Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Full Name</label>
                                <p class="form-control-plaintext">{{ $user->name }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Email Address</label>
                                <p class="form-control-plaintext">{{ $user->email }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Role</label>
                                <p class="form-control-plaintext">
                                    @if($user->role)
                                        <span class="badge bg-success">{{ $user->role->display_name }}</span>
                                    @else
                                        <span class="badge bg-info">Federation Administrator</span>
                                    @endif
                                </p>
                            </div>
                            @if($user->state_id)
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Assigned State</label>
                                    <p class="form-control-plaintext">{{ $user->getStateName() }}</p>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-6">
                            @if($user->phone)
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Phone Number</label>
                                    <p class="form-control-plaintext">{{ $user->formatted_phone }}</p>
                                </div>
                            @endif
                            <div class="mb-3">
                                <label class="form-label fw-bold">Account Status</label>
                                <p class="form-control-plaintext">{!! $user->status_badge !!}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Member Since</label>
                                <p class="form-control-plaintext">{{ $user->created_at->format('M d, Y') }}</p>
                            </div>
                        </div>
                    </div>
                    
                    @if($user->unique_id)
                        <hr>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Unique ID</label>
                            <p class="form-control-plaintext">{{ $user->unique_id }}</p>
                        </div>
                    @endif
                    
                    @if($user->sports_mapping)
                        <div class="mb-3">
                            <label class="form-label fw-bold">Assigned Sports</label>
                            <p class="form-control-plaintext">
                                @foreach($user->sports_mapping as $sport)
                                    <span class="badge bg-primary me-1">{{ ucfirst(str_replace('-', ' ', $sport)) }}</span>
                                @endforeach
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-shield-alt me-2"></i>Permissions & Access</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="user-avatar mx-auto mb-3" style="width: 80px; height: 80px; font-size: 2rem;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <h6>{{ $user->name }}</h6>
                        @if($user->role)
                            <span class="badge bg-success">{{ $user->role->display_name }}</span>
                            <p class="text-muted small mt-2">{{ $user->role->description }}</p>
                        @else
                            <span class="badge bg-info">Federation Administrator</span>
                            <p class="text-muted small mt-2">State-level administration access</p>
                        @endif
                    </div>
                    
                    <hr>
                    
                    @if($user->role && $user->role->permissions->count() > 0)
                        <h6 class="mb-3">Your Permissions:</h6>
                        <div class="d-grid gap-2">
                            @foreach($user->role->permissions->groupBy('module') as $module => $permissions)
                                <div class="mb-3">
                                    <h6 class="text-uppercase text-muted small mb-2">{{ ucfirst($module) }} Module</h6>
                                    @foreach($permissions as $permission)
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="small">
                                                <i class="fas fa-{{ str_contains($permission->name, 'view') ? 'eye' : (str_contains($permission->name, 'manage') ? 'edit' : (str_contains($permission->name, 'approve') ? 'check' : 'key')) }} me-2 text-muted"></i>
                                                {{ $permission->display_name }}
                                            </span>
                                            <i class="fas fa-check text-success"></i>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="alert alert-info small">
                            <i class="fas fa-info-circle me-2"></i>Standard federation admin permissions assigned.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection