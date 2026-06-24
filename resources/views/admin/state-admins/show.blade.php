@extends('layouts.admin')
@section('title', 'View Federation Admin')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">View Federation Admin</h1>
            <p class="mb-0 text-muted">Federation administrator details</p>
        </div>
        <div>
            <a href="{{ route('admin.federation-admins.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to List
            </a>
            <a href="{{ route('admin.federation-admins.edit', $stateAdmin) }}" class="btn btn-primary">
                <i class="fas fa-edit me-2"></i>Edit
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-user-shield me-2"></i>Federation Admin Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Association Name</label>
                                <p class="form-control-plaintext">{{ $stateAdmin->name }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Email Address</label>
                                <p class="form-control-plaintext">{{ $stateAdmin->email }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Phone</label>
                                <p class="form-control-plaintext">{{ $stateAdmin->formatted_phone ?: 'Not provided' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Federation</label>
                                <p class="form-control-plaintext">
                                    <span class="badge bg-info">{{ $stateAdmin->getFederationName() }}</span>
                                </p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Status</label>
                                <p class="form-control-plaintext">{!! $stateAdmin->status_badge !!}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Unique ID</label>
                                <p class="form-control-plaintext">{{ $stateAdmin->unique_id }}</p>
                            </div>
                        </div>
                    </div>

                    @if($stateAdmin->state_logo)
                    <div class="mb-3">
                        <label class="form-label fw-bold">Federation Logo</label>
                        <div>
                            <img src="{{ route('files.serve', str_replace('uploads/', '', $stateAdmin->state_logo)) }}" 
                                 alt="Federation Logo" class="img-thumbnail" 
                                 style="max-width: 200px; max-height: 200px;">
                        </div>
                    </div>
                    @endif

                    @if($stateAdmin->stateAdminDocuments && $stateAdmin->stateAdminDocuments->count() > 0)
                    <div class="mb-3">
                        <label class="form-label fw-bold">Documents ({{ $stateAdmin->stateAdminDocuments->count() }})</label>
                        <div class="row">
                            @foreach($stateAdmin->stateAdminDocuments as $document)
                                <div class="col-md-6 mb-2">
                                    <div class="border rounded p-3">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <strong>{{ $document->document_type_name }}</strong><br>
                                                <small class="text-muted">{{ $document->file_name }}</small>
                                            </div>
                                            <div>
                                                <button type="button" class="btn btn-sm btn-outline-primary me-1" onclick="viewDocument('{{ route('files.serve', str_replace('uploads/', '', $document->file_path)) }}', '{{ $document->file_name }}')">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <a href="{{ route('admin.federation-admins.documents.download', $document->id) }}" class="btn btn-sm btn-outline-success">
                                                    <i class="fas fa-download"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-key me-2"></i>Permissions & Role</h5>
                </div>
                <div class="card-body">
                    @php
                        $allPermissions = $stateAdmin->getAllPermissions();
                        $hasIndividualPermissions = !$stateAdmin->role_id && !empty($stateAdmin->permissions);
                    @endphp
                    
                    @if($stateAdmin->role && !$hasIndividualPermissions)
                        <div class="mb-3">
                            <label class="form-label fw-bold">Current Role</label>
                            <p class="form-control-plaintext">
                                <span class="badge bg-primary">{{ $stateAdmin->role->display_name }}</span>
                            </p>
                        </div>
                    @elseif($hasIndividualPermissions)
                        <div class="mb-3">
                            <label class="form-label fw-bold">Permission Type</label>
                            <p class="form-control-plaintext">
                                <span class="badge bg-warning">Individual Permissions</span>
                            </p>
                        </div>
                    @endif
                    
                    @if($allPermissions->count() > 0)
                        <div class="mb-3">
                            <label class="form-label fw-bold">Active Permissions ({{ $allPermissions->count() }})</label>
                            <div class="mt-2">
                                @foreach($allPermissions->groupBy('module') as $module => $permissions)
                                    <h6 class="text-primary mb-2">{{ ucfirst($module) }}</h6>
                                    @foreach($permissions as $permission)
                                        <span class="badge bg-secondary me-1 mb-1">{{ $permission->display_name }}</span>
                                    @endforeach
                                    @if(!$loop->last)<hr>@endif
                                @endforeach
                            </div>
                        </div>
                    @else
                        <p class="text-muted">No permissions assigned</p>
                    @endif
                </div>
            </div>

            <div class="card shadow mt-3">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Additional Information</h5>
                </div>
                <div class="card-body">
                    <div class="small">
                        <div class="mb-2">
                            <strong>Created:</strong> {{ $stateAdmin->created_at->format('M d, Y H:i') }}
                        </div>
                        <div class="mb-2">
                            <strong>Last Updated:</strong> {{ $stateAdmin->updated_at->format('M d, Y H:i') }}
                        </div>
                        @if($stateAdmin->email_verified_at)
                            <div class="mb-2">
                                <strong>Email Verified:</strong> {{ $stateAdmin->email_verified_at->format('M d, Y H:i') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection