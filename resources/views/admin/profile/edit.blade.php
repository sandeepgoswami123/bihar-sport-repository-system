@extends('layouts.admin')
@section('title', 'Edit Profile')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Edit Profile</h1>
            <p class="mb-0 text-muted">Update your account information</p>
        </div>
        <div>
            <a href="{{ route('admin.profile.show') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Profile
            </a>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Update Profile Information</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.profile.update') }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Address <span class="text-muted">(Read-only)</span></label>
                                    <input type="email" class="form-control" 
                                           id="email" value="{{ $user->email }}" readonly>
                                    <small class="text-info"><i class="fas fa-lock me-1"></i>Email address cannot be changed for security reasons</small>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Phone Number <span class="text-muted">(Read-only)</span></label>
                                    <input type="text" class="form-control" 
                                           id="phone" value="{{ $user->formatted_phone ?? 'Not provided' }}" readonly>
                                    <small class="text-info"><i class="fas fa-lock me-1"></i>Phone number cannot be changed for security reasons</small>
                                </div>
                                
                                @if(\App\Services\AuthService::isSuperAdmin())
                                    @php
                                        $roles = \App\Models\Role::orderBy('display_name')->get();
                                        $currentRole = $user->role ?? \App\Models\Role::where('name', 'super_admin_full')->first();
                                        $isSuperAdminFullRole = $currentRole && $currentRole->name === 'super_admin_full';
                                    @endphp
                                    <div class="mb-3">
                                        <label for="role_id" class="form-label">Role <span class="text-muted">(Read-only)</span></label>
                                        @if($isSuperAdminFullRole)
                                            <input type="text" class="form-control" value="{{ $currentRole->display_name }}" readonly>
                                            <input type="hidden" name="role_id" value="{{ $currentRole->id }}">
                                            <small class="text-info"><i class="fas fa-lock me-1"></i>Super Admin role cannot be changed for security reasons</small>
                                        @else
                                            <select class="form-select @error('role_id') is-invalid @enderror" id="role_id" name="role_id">
                                                @foreach($roles as $role)
                                                    <option value="{{ $role->id }}" {{ $currentRole && $currentRole->id == $role->id ? 'selected' : '' }}>
                                                        {{ $role->display_name }}
                                                        @if($role->description)
                                                            - {{ $role->description }}
                                                        @endif
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('role_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="text-muted">Select the role that defines your access permissions</small>
                                        @endif
                                    </div>
                                @endif
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="current_password" class="form-label">Current Password</label>
                                    <input type="password" class="form-control @error('current_password') is-invalid @enderror" 
                                           id="current_password" name="current_password" placeholder="Enter your current password">
                                    <small class="text-muted">Required only if changing password. Enter your existing account password</small>
                                    @error('current_password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="password" class="form-label">New Password</label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                           id="password" name="password" placeholder="Create a new password (optional)" minlength="8">
                                    <small class="text-muted">Leave blank to keep current password. If changing, must be at least 8 characters with letters, numbers, and special characters</small>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="password_confirmation" class="form-label">Confirm New Password</label>
                                    <input type="password" class="form-control" 
                                           id="password_confirmation" name="password_confirmation" placeholder="Re-enter new password" minlength="8">
                                    <small class="text-muted">Required only if changing password. Must match the new password above</small>
                                </div>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.profile.show') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Update Profile
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Profile Information</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="user-avatar mx-auto mb-3" style="width: 60px; height: 60px; font-size: 1.5rem;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <h6>{{ $user->name }}</h6>
                        <span class="badge bg-danger">Super Administrator</span>
                    </div>
                    
                    <hr>
                    
                    <div class="small">
                        <div class="mb-2">
                            <strong>Role:</strong> {{ $user->role ? $user->role->display_name : 'Super Administrator' }}
                        </div>
                        <div class="mb-2">
                            <strong>Status:</strong> {!! $user->status_badge !!}
                        </div>
                        <div class="mb-2">
                            <strong>Member Since:</strong> {{ $user->created_at->format('M d, Y') }}
                        </div>
                        @if($user->unique_id)
                            <div class="mb-2">
                                <strong>Unique ID:</strong> {{ $user->unique_id }}
                            </div>
                        @endif
                    </div>
                    
                    @if(\App\Services\AuthService::isSuperAdmin())
                        <hr>
                        <h6 class="mb-3"><i class="fas fa-shield-alt me-2"></i>Current Permissions</h6>
                        @php
                            $superAdminRole = $user->role ?? \App\Models\Role::with('permissions')->where('name', 'super_admin_full')->first();
                        @endphp
                        
                        @if($superAdminRole && $superAdminRole->permissions && $superAdminRole->permissions->count() > 0)
                            <div class="alert alert-info small mb-3">
                                <i class="fas fa-crown me-2"></i>Full Access Role Active
                            </div>
                            
                            <div class="accordion accordion-flush" id="permissionsAccordion">
                                @foreach($superAdminRole->permissions->groupBy('module') as $module => $permissions)
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="heading{{ ucfirst($module) }}">
                                            <button class="accordion-button collapsed small" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ ucfirst($module) }}">
                                                <i class="fas fa-{{ $module === 'athletes' ? 'users' : ($module === 'kyc' ? 'id-card' : 'cog') }} me-2"></i>
                                                {{ ucfirst($module) }} ({{ $permissions->count() }})
                                            </button>
                                        </h2>
                                        <div id="collapse{{ ucfirst($module) }}" class="accordion-collapse collapse" data-bs-parent="#permissionsAccordion">
                                            <div class="accordion-body small">
                                                @foreach($permissions as $permission)
                                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                                        <span>
                                                            <i class="fas fa-{{ str_contains($permission->name, 'view') ? 'eye' : (str_contains($permission->name, 'manage') ? 'edit' : (str_contains($permission->name, 'approve') ? 'check' : 'key')) }} me-2 text-muted"></i>
                                                            {{ $permission->display_name }}
                                                        </span>
                                                        <i class="fas fa-check text-success"></i>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection