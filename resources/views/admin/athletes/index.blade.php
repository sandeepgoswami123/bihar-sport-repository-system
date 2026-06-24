@extends('layouts.admin')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800 dark:text-white">Athlete Management</h1>
        <div class="d-flex flex-wrap gap-2">
            @if(\App\Services\AuthService::hasPermission("athletes.manage"))
            <div class="btn-group">
                <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown" data-bs-auto-close="outside">
                    <i class="fas fa-file-excel me-2"></i>Excel
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="{{ route('admin.athlete-management.athletes.export') }}">
                        <i class="fas fa-download me-2"></i>Export Athletes
                    </a></li>
                    @if(\App\Services\AuthService::isSuperAdmin())
                    <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#importModal">
                        <i class="fas fa-upload me-2"></i>Import Users
                    </a></li>
                    @endif
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="{{ route('admin.athlete-management.athletes.template') }}">
                        <i class="fas fa-file-download me-2"></i>Download Template
                    </a></li>
                </ul>
            </div>
            @endif
            @if(\App\Services\AuthService::isSuperAdmin())
            <a href="{{ route('admin.athlete-management.athletes.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Add Athlete
            </a>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Filters -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="GET" class="row g-2" id="filterForm">
                <div class="col-lg-3 col-md-6 col-12 mb-2">
                    <label class="form-label d-block d-md-none small text-muted dark:text-gray-300">Search</label>
                    <input type="text" class="form-control dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:placeholder-gray-400" name="search" placeholder="Search athletes..." 
                           value="{{ request('search') }}">
                </div>
                <div class="col-lg-2 col-md-3 col-6 mb-2">
                    <label class="form-label d-block d-md-none small text-muted dark:text-gray-300">Status</label>
                    <select name="status" class="form-select mobile-select">
                        <option value="">All Status</option>
                        @foreach($statuses as $status)
                            <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-2 col-md-3 col-6 mb-2">
                    <label class="form-label d-block d-md-none small text-muted dark:text-gray-300">KYC</label>
                    <select name="kyc_status" class="form-select mobile-select">
                        <option value="">All KYC</option>
                        @foreach($kycStatuses as $kyc)
                            <option value="{{ $kyc }}" {{ request('kyc_status') == $kyc ? 'selected' : '' }}>
                                {{ ucfirst($kyc) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 col-md-3 col-6 mb-2">
                    <label class="form-label d-block d-md-none small text-muted dark:text-gray-300">Source</label>
                    <select name="source" class="form-select mobile-select">
                        <option value="">All Sources</option>
                        @foreach($sources as $source)
                            <option value="{{ $source }}" {{ request('source') == $source ? 'selected' : '' }}>
                                {{ ucfirst($source) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-3 col-md-12 col-12 mb-2">
                    <label class="form-label d-block d-md-none small text-muted">&nbsp;</label>
                    <div class="d-flex gap-2 justify-content-end">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-search me-2"></i>Filter
                        </button>
                        <a href="{{ route('admin.athlete-management.athletes') }}" class="btn btn-outline-secondary px-4">
                            <i class="fas fa-times me-2"></i>Clear
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Athletes Table -->
    <div class="card shadow">
        <div class="card-header py-3">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2">
                <h6 class="m-0 font-weight-bold text-primary dark:text-blue-400">Athletes ({{ $athletes->total() }})</h6>
                <div class="d-flex flex-wrap gap-1 w-100 w-md-auto">
                    @if(\App\Services\AuthService::hasPermission("athletes.manage"))
                    <button type="button" class="btn btn-sm btn-success flex-fill flex-md-grow-0" onclick="bulkAction('approve')">
                        <i class="fas fa-check me-1"></i><span class="d-none d-sm-inline">Approve</span>
                    </button>
                    @endif
                    @if(\App\Services\AuthService::hasPermission("athletes.manage"))
                    <button type="button" class="btn btn-sm btn-info flex-fill flex-md-grow-0" onclick="exportSelected()">
                        <i class="fas fa-file-excel me-1"></i><span class="d-none d-sm-inline">Export</span>
                    </button>
                    @endif
                    @if(\App\Services\AuthService::hasPermission("athletes.manage"))
                    <button type="button" class="btn btn-sm btn-warning flex-fill flex-md-grow-0" onclick="bulkAction('suspend')">
                        <i class="fas fa-ban me-1"></i><span class="d-none d-sm-inline">Suspend</span>
                    </button>
                    @endif
                    @if(\App\Services\AuthService::hasPermission("athletes.manage"))
                    <button type="button" class="btn btn-sm btn-danger flex-fill flex-md-grow-0" onclick="bulkAction('reject')">
                        <i class="fas fa-times me-1"></i><span class="d-none d-sm-inline">Reject</span>
                    </button>
                    @endif
                    @if(\App\Services\AuthService::isSuperAdmin())
                    <button type="button" class="btn btn-sm btn-danger flex-fill flex-md-grow-0" onclick="bulkAction('delete')">
                        <i class="fas fa-trash me-1"></i><span class="d-none d-sm-inline">Delete</span>
                    </button>
                    @endif
                </div>
            </div>
        </div>
        <div class="card-body">
            <x-pagination-controls :paginator="$athletes" position="top" />
            <div class="table-responsive">
                <table class="table table-hover table-sm">
                    <thead class="table-light dark:bg-gray-800">
                        <tr>
                            <th style="width: 40px;" class="dark:text-white dark:border-gray-600"><input type="checkbox" id="selectAll" class="dark:bg-gray-700 dark:border-gray-600"></th>
                            <th style="min-width: 200px;" class="dark:text-white dark:border-gray-600">Athlete</th>
                            <th style="min-width: 120px;" class="dark:text-white dark:border-gray-600">Phone</th>
                            <th style="min-width: 100px;" class="dark:text-white dark:border-gray-600">DOB</th>
                            <th style="min-width: 80px;" class="dark:text-white dark:border-gray-600">Gender</th>
                            <th style="min-width: 150px;" class="dark:text-white dark:border-gray-600">Aadhaar Info</th>
                            <th style="min-width: 100px;" class="dark:text-white dark:border-gray-600">Additional State</th>
                            <th style="min-width: 80px;" class="dark:text-white dark:border-gray-600">Documents</th>
                            <th style="min-width: 100px;" class="dark:text-white dark:border-gray-600">Unique ID</th>
                            <th style="min-width: 80px;" class="dark:text-white dark:border-gray-600">Status</th>
                            <th style="min-width: 100px;" class="dark:text-white dark:border-gray-600">Suspension</th>
                            <th style="min-width: 80px;" class="dark:text-white dark:border-gray-600">Source</th>
                            <th style="min-width: 80px;" class="dark:text-white dark:border-gray-600">KYC</th>
                            @if(\App\Services\AuthService::isSuperAdmin())
                            <th style="min-width: 100px;" class="dark:text-white dark:border-gray-600">User Role</th>
                            @endif
                            <th style="min-width: 120px;" class="dark:text-white dark:border-gray-600">Approval Status</th>
                            <th style="min-width: 100px;" class="dark:text-white dark:border-gray-600">Joined</th>
                            <th style="min-width: 120px;" class="dark:text-white dark:border-gray-600">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($athletes as $athlete)
                            <tr class="dark:border-gray-600">
                                <td class="dark:border-gray-600"><input type="checkbox" class="athlete-checkbox dark:bg-gray-700 dark:border-gray-600" value="{{ $athlete->id }}"></td>
                                <td class="dark:border-gray-600">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar me-3">
                                            @if($athlete->photo && file_exists(storage_path('app/public/' . $athlete->photo)))
                                                <img src="{{ asset('storage/' . $athlete->photo) }}" alt="{{ $athlete->name }}" 
                                                     class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                                            @elseif($athlete->aadhaar_photo)
                                                <img src="{{ $athlete->aadhaar_photo }}" alt="{{ $athlete->name }}" 
                                                     class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                                            @else
                                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                                     style="width: 40px; height: 40px;">
                                                    {{ strtoupper(substr($athlete->name, 0, 1)) }}
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="fw-bold dark:text-white">{{ $athlete->name }}</div>
                                            <div class="text-muted small dark:text-gray-400">{{ $athlete->email }}</div>
                                            @if($athlete->bio)
                                                <div class="text-muted small dark:text-gray-400">{{ Str::limit($athlete->bio, 30) }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="dark:border-gray-600 dark:text-white">
                                    {{ $athlete->formatted_phone ?? 'N/A' }}
                                </td>
                                <td class="dark:border-gray-600 dark:text-white">
                                    {{ $athlete->dob ? $athlete->dob->format('M d, Y') : 'N/A' }}
                                </td>
                                <td class="dark:border-gray-600 dark:text-white">
                                    {{ $athlete->gender_display }}
                                </td>
                                <td class="dark:border-gray-600 dark:text-white">
                                    <div class="small">
                                        @if($athlete->aadhaar_data)
                                            @php
                                                $aadhaarData = is_array($athlete->aadhaar_data) ? $athlete->aadhaar_data : [];
                                                $splitAddress = $aadhaarData['split_address'] ?? [];
                                                $addressValue = $aadhaarData['address'] ?? null;
                                                $addressText = is_array($addressValue) ? implode(', ', array_filter($addressValue)) : $addressValue;
                                            @endphp
                                            @if(isset($splitAddress['state']))
                                                <div><strong>State:</strong> {{ $splitAddress['state'] }}</div>
                                            @endif
                                            @if($addressText)
                                                <div><strong>Address:</strong> {{ Str::limit($addressText, 50) }}</div>
                                            @endif
                                            @if(isset($splitAddress['pincode']))
                                                <div><strong>PIN:</strong> {{ $splitAddress['pincode'] }}</div>
                                            @endif
                                            @if(isset($splitAddress['district']))
                                                <div><strong>District:</strong> {{ $splitAddress['district'] }}</div>
                                            @endif
                                            @if(isset($aadhaarData['care_of']))
                                                <div><strong>Father:</strong> {{ $aadhaarData['care_of'] }}</div>
                                            @endif
                                        @else
                                            <span class="text-muted">No Aadhaar info</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="dark:border-gray-600 dark:text-white">
                                    @if($athlete->getSelectedStateName())
                                        <span class="badge bg-secondary">
                                            {{ $athlete->getSelectedStateName() }}
                                        </span>
                                    @else
                                        <span class="text-muted small">Not selected</span>
                                    @endif
                                </td>
                                <td class="dark:border-gray-600 dark:text-white">
                                    @if($athlete->documents)
                                        @php
                                            $docs = $athlete->documents;
                                            $docCount = is_array($docs) ? count($docs) : 0;
                                        @endphp
                                        @if($docCount > 0)
                                            <span class="badge bg-success">
                                                <i class="fas fa-file me-1"></i>{{ $docCount }} file{{ $docCount > 1 ? 's' : '' }}
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">No docs</span>
                                        @endif
                                    @else
                                        <span class="badge bg-secondary">No docs</span>
                                    @endif
                                </td>
                                <td class="dark:border-gray-600 dark:text-white">
                                    {{ $athlete->unique_id ?? 'Not assigned' }}
                                </td>
                                <td class="dark:border-gray-600">{!! $athlete->status_badge !!}</td>
                                <td class="dark:border-gray-600">{!! $athlete->suspension_badge !!}</td>
                                <td class="dark:border-gray-600">{!! $athlete->source_badge !!}</td>
                                <td class="dark:border-gray-600">
                                    <span class="badge bg-{{ $athlete->aadhaar_status === 'verified' ? 'success' : 'warning' }}">
                                        {{ ucfirst($athlete->aadhaar_status) }}
                                    </span>
                                </td>
                                @if(\App\Services\AuthService::isSuperAdmin())
                                <td class="dark:border-gray-600">
                                    <div class="mb-2" id="badge-{{ $athlete->id }}">{!! $athlete->user_role_badge !!}</div>
                                    <select class="form-select form-select-sm user-role-select" 
                                            data-athlete-id="{{ $athlete->id }}" 
                                            data-athlete-name="{{ $athlete->name }}" 
                                            data-current-role="{{ $athlete->user_role ?? 'athlete' }}"
                                            style="min-width: 90px;">
                                        <option value="athlete" {{ ($athlete->user_role ?? 'athlete') === 'athlete' ? 'selected' : '' }}>Athlete</option>
                                        <option value="coach" {{ ($athlete->user_role ?? 'athlete') === 'coach' ? 'selected' : '' }}>Coach</option>
                                        <option value="scientist" {{ ($athlete->user_role ?? 'athlete') === 'scientist' ? 'selected' : '' }}>Scientist</option>
                                        <option value="manager" {{ ($athlete->user_role ?? 'athlete') === 'manager' ? 'selected' : '' }}>Manager</option>
                                    </select>
                                </td>
                                @endif
                                <td>
                                    @if($athlete->is_approved)
                                        <div class="d-flex flex-column">
                                            <span class="badge bg-success mb-1">
                                                <i class="fas fa-check-circle me-1"></i>Approved
                                            </span>
                                            @if($athlete->approved_by)
                                                <small class="text-muted dark:text-gray-300 fw-bold">
                                                    {{ $athlete->getApproverName() }}
                                                </small>
                                                <small class="text-muted dark:text-gray-400">
                                                    {{ $athlete->getApproverType() }}
                                                </small>
                                                @if($athlete->approved_at)
                                                    <small class="text-muted dark:text-gray-400">
                                                        <i class="fas fa-calendar me-1"></i>{{ $athlete->approved_at->format('M d, Y H:i') }}
                                                    </small>
                                                @endif
                                            @else
                                                <small class="text-muted dark:text-gray-400">No approver info</small>
                                            @endif
                                        </div>
                                    @else
                                        <span class="badge bg-warning">
                                            <i class="fas fa-clock me-1"></i>Pending
                                        </span>
                                    @endif
                                </td>
                                <td class="dark:border-gray-600 dark:text-white">{{ $athlete->created_at->format('M d, Y') }}</td>
                                <td class="dark:border-gray-600">
                                    <div class="btn-group btn-group-sm">
                                        @if(\App\Services\AuthService::hasPermission("athletes.manage"))
                                        <div class="toggle-switch" 
                                             data-athlete-id="{{ $athlete->id }}"
                                             data-athlete-name="{{ $athlete->name }}"
                                             data-current-status="{{ $athlete->status }}"
                                             title="{{ $athlete->status === 'active' ? 'Disable' : 'Enable' }} Athlete">
                                            <input type="checkbox" class="toggle-input" 
                                                   id="toggle-{{ $athlete->id }}" 
                                                   {{ $athlete->status === 'active' ? 'checked' : '' }}>
                                            <label class="toggle-label" for="toggle-{{ $athlete->id }}">
                                                <span class="toggle-slider"></span>
                                            </label>
                                        </div>
                                        @endif
                                        <a href="{{ route('admin.athlete-management.athletes.show', $athlete) }}" class="btn btn-outline-info" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if(\App\Services\AuthService::hasPermission("athletes.manage"))
                                        <a href="{{ route('admin.athlete-management.athletes.edit', $athlete) }}" class="btn btn-outline-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @if($athlete->is_suspended)
                                            <button type="button" class="btn btn-outline-success" 
                                                    onclick="showUnsuspendModal({{ $athlete->id }}, '{{ $athlete->name }}')"
                                                    title="Unsuspend">
                                                <i class="fas fa-play"></i>
                                            </button>
                                        @else
                                            <button type="button" class="btn btn-outline-warning" 
                                                    onclick="showSuspendModal({{ $athlete->id }}, '{{ $athlete->name }}')"
                                                    title="Suspend">
                                                <i class="fas fa-pause"></i>
                                            </button>
                                        @endif
                                        @endif
                                        @if((\App\Services\AuthService::hasPermission("athletes.manage")) && !$athlete->is_approved && $athlete->aadhaar_status === 'verified')
                                            <form method="POST" action="{{ route('admin.applications.approve', $athlete) }}" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-outline-success" title="Approve">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                        @endif
                                        @if((\App\Services\AuthService::hasPermission("athletes.manage")) && !($athlete->aadhaar_status === 'failed' && !$athlete->is_approved))
                                            <button type="button" class="btn btn-outline-danger" 
                                                    onclick="showRejectModal({{ $athlete->id }}, '{{ $athlete->name }}')"
                                                    title="Reject">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        @endif
                                        @if(\App\Services\AuthService::isSuperAdmin())
                                        <form method="POST" action="{{ route('admin.athlete-management.athletes.destroy', $athlete) }}" 
                                              class="d-inline" onsubmit="return confirm('Delete this athlete?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr class="dark:border-gray-600">
                                <td colspan="{{ \App\Services\AuthService::isSuperAdmin() ? '16' : '15' }}" class="text-center py-4 dark:border-gray-600">
                                    <i class="fas fa-users fa-3x text-muted dark:text-gray-400 mb-3"></i>
                                    <p class="text-muted dark:text-gray-400">No athletes found</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <x-pagination-controls :paginator="$athletes" position="bottom" />
        </div>
    </div>
</div>

<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Import Athletes from Excel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.athlete-management.athletes.import') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Select Excel File</label>
                        <input type="file" class="form-control" name="file" accept=".xlsx,.xls,.csv" required>
                        <div class="form-text">Supported formats: .xlsx, .xls, .csv (Max: 2MB)</div>
                    </div>
                    <div class="alert alert-info">
                        <h6><i class="fas fa-info-circle me-2"></i>Required Columns:</h6>
                        <ul class="mb-0">
                            <li><strong>Name</strong> - Full name (required)</li>
                            <li><strong>Email</strong> - Email address (required, unique)</li>
                            <li><strong>Password</strong> - Password (optional, auto-generated if not provided)</li>
                            <li><strong>Role</strong> - athlete or super_admin (optional, defaults to 'athlete')</li>
                            <li><strong>Status</strong> - active, inactive, or suspended (optional, defaults to 'active')</li>
                            <li><strong>KYC Status</strong> - pending, verified, failed (optional, defaults to 'pending')</li>
                            <li><strong>Approved</strong> - true or false (optional, defaults to false)</li>
                        </ul>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-upload me-2"></i>Import Users
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Toggle Status Modal -->
<div class="modal fade" id="toggleStatusModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Action</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="toggleStatusForm">
                @csrf
                <div class="modal-body">
                    <div class="alert" id="actionAlert">
                        <i class="fas fa-exclamation-triangle me-2" id="actionIcon"></i>
                        <span id="actionMessage"></span>
                    </div>
                    <div class="mb-3">
                        <label for="reason" class="form-label">Reason <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="reason" name="reason" rows="3" 
                                  placeholder="Please provide a reason for this action..." required></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="confirmToggleBtn">
                        <span class="spinner-border spinner-border-sm d-none me-2"></span>
                        Confirm
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Suspend Modal -->
<div class="modal fade" id="suspendModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Suspend Athlete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="suspendForm">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <span id="suspendMessage"></span>
                    </div>
                    <div class="mb-3">
                        <label for="suspendReason" class="form-label">Reason for Suspension <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="suspendReason" name="reason" rows="3" 
                                  placeholder="Please provide a reason for suspending this athlete..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-pause me-2"></i>Suspend Athlete
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Unsuspend Modal -->
<div class="modal fade" id="unsuspendModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Unsuspend Athlete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="unsuspendForm">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i>
                        <span id="unsuspendMessage"></span>
                    </div>
                    <div class="mb-3">
                        <label for="unsuspendReason" class="form-label">Reason for Unsuspension <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="unsuspendReason" name="reason" rows="3" 
                                  placeholder="Please provide a reason for unsuspending this athlete..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-play me-2"></i>Unsuspend Athlete
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reject Athlete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="rejectForm">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <span id="rejectMessage"></span>
                    </div>
                    <div class="alert alert-warning">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Warning:</strong> This action will permanently remove the athlete from the system.
                    </div>
                    <div class="mb-3">
                        <label for="rejectReason" class="form-label">Reason for Rejection <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="rejectReason" name="reason" rows="3" 
                                  placeholder="Please provide a detailed reason for rejecting this athlete..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-times me-2"></i>Reject Athlete
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.toggle-switch {
    position: relative;
    display: inline-block;
    vertical-align: middle;
    margin-right: 8px;
}

.toggle-input {
    opacity: 0;
    width: 0;
    height: 0;
}

.toggle-label {
    position: relative;
    display: block;
    width: 32px;
    height: 18px;
    background-color: #ccc;
    border-radius: 18px;
    cursor: pointer;
    transition: background-color 0.3s ease;
    margin: 0;
}

.toggle-slider {
    position: absolute;
    top: 2px;
    left: 2px;
    width: 14px;
    height: 14px;
    background-color: white;
    border-radius: 50%;
    transition: transform 0.3s ease;
    box-shadow: 0 1px 3px rgba(0,0,0,0.2);
}

.toggle-input:checked + .toggle-label {
    background-color: #007bff;
}

.toggle-input:checked + .toggle-label .toggle-slider {
    transform: translateX(14px);
}

.toggle-label:hover {
    box-shadow: 0 0 0 2px rgba(0,123,255,0.1);
}

/* Loading states */
.toggle-switch.loading .toggle-label {
    opacity: 0.6;
    pointer-events: none;
}

.toggle-switch.loading .toggle-slider::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 8px;
    height: 8px;
    margin: -4px 0 0 -4px;
    border: 1px solid #fff;
    border-top-color: transparent;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

/* Modal loading overlay */
.modal-content.loading {
    position: relative;
}

.modal-content.loading::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(255, 255, 255, 0.8);
    z-index: 1000;
    border-radius: inherit;
}

/* Button loading states */
.btn.loading {
    position: relative;
    pointer-events: none;
}

.btn.loading .spinner-border {
    width: 1rem;
    height: 1rem;
    border-width: 0.1em;
}

/* Alert animations */
.alert.fade.show {
    animation: slideInDown 0.3s ease-out;
}

@keyframes slideInDown {
    from {
        transform: translateY(-20px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle Bootstrap dropdowns
    const dropdowns = document.querySelectorAll('.dropdown-toggle');
    
    dropdowns.forEach(dropdown => {
        dropdown.addEventListener('shown.bs.dropdown', function() {
            const menu = this.nextElementSibling;
            if (menu && menu.classList.contains('dropdown-menu')) {
                menu.style.zIndex = '1060';
                
                if (window.innerWidth <= 768) {
                    const rect = this.getBoundingClientRect();
                    const menuRect = menu.getBoundingClientRect();
                    const viewportWidth = window.innerWidth;
                    
                    if (rect.left + menuRect.width > viewportWidth - 20) {
                        menu.classList.add('dropdown-menu-end');
                    }
                    
                    menu.style.position = 'absolute';
                }
            }
        });
        
        dropdown.addEventListener('hidden.bs.dropdown', function() {
            const menu = this.nextElementSibling;
            if (menu && menu.classList.contains('dropdown-menu')) {
                menu.style.position = '';
                menu.style.left = '';
                menu.style.right = '';
            }
        });
    });
    
    // Handle mobile select elements
    if (window.innerWidth <= 768) {
        const mobileSelects = document.querySelectorAll('.mobile-select');
        
        mobileSelects.forEach(select => {
            // Ensure proper styling for mobile
            select.style.position = 'relative';
            select.style.zIndex = '1';
            
            // Handle focus events
            select.addEventListener('focus', function() {
                this.style.zIndex = '1000';
                
                // Scroll element into view if needed
                setTimeout(() => {
                    const rect = this.getBoundingClientRect();
                    if (rect.bottom > window.innerHeight - 200) {
                        this.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                }, 100);
            });
            
            select.addEventListener('blur', function() {
                this.style.zIndex = '1';
            });
            
            // Handle change events for better UX
            select.addEventListener('change', function() {
                if (this.value) {
                    this.style.backgroundColor = '#f8f9fa';
                } else {
                    this.style.backgroundColor = 'white';
                }
            });
        });
    }
    
    // Auto-submit form on mobile for better UX
    if (window.innerWidth <= 576) {
        const filterSelects = document.querySelectorAll('#filterForm select');
        filterSelects.forEach(select => {
            select.addEventListener('change', function() {
                // Add a small delay to allow user to see the selection
                setTimeout(() => {
                    document.getElementById('filterForm').submit();
                }, 300);
            });
        });
    }
});

document.getElementById('selectAll').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.athlete-checkbox');
    checkboxes.forEach(checkbox => checkbox.checked = this.checked);
});

// Handle user role changes
document.querySelectorAll('.user-role-select').forEach(select => {
    select.addEventListener('change', function() {
        const athleteId = this.dataset.athleteId;
        const athleteName = this.dataset.athleteName;
        const newRole = this.value;
        const originalValue = this.dataset.currentRole || 'athlete';
        
        if (!confirm(`Change ${athleteName}'s role to ${newRole}?`)) {
            this.value = originalValue;
            return;
        }
        
        // Add loading state
        this.disabled = true;
        const originalBg = this.style.backgroundColor;
        this.style.backgroundColor = '#f8f9fa';
        
        fetch(`/admin/athlete-management/athletes/${athleteId}/update-role`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ user_role: newRole })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update the data attribute
                this.dataset.currentRole = newRole;
                
                // Update the selected attribute
                this.querySelectorAll('option').forEach(opt => opt.removeAttribute('selected'));
                this.querySelector(`option[value="${newRole}"]`).setAttribute('selected', 'selected');
                
                // Update the badge display
                const badgeDiv = document.getElementById(`badge-${athleteId}`);
                if (badgeDiv) {
                    const badges = {
                        'athlete': '<span class="badge bg-primary"><i class="fas fa-running"></i> Athlete</span>',
                        'coach': '<span class="badge bg-success"><i class="fas fa-chalkboard-teacher"></i> Coach</span>',
                        'scientist': '<span class="badge bg-info"><i class="fas fa-flask"></i> Scientist</span>',
                        'manager': '<span class="badge bg-warning"><i class="fas fa-user-tie"></i> Manager</span>'
                    };
                    badgeDiv.innerHTML = badges[newRole] || badges['athlete'];
                }
                
                // Show success feedback
                this.style.backgroundColor = '#d4edda';
                setTimeout(() => {
                    this.style.backgroundColor = originalBg;
                }, 1000);
            } else {
                alert(data.message || 'Error updating role');
                this.value = originalValue;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Network error occurred');
            this.value = originalValue;
        })
        .finally(() => {
            this.disabled = false;
        });
    });
});

function bulkAction(action) {
    const selected = Array.from(document.querySelectorAll('.athlete-checkbox:checked')).map(cb => cb.value);
    
    if (selected.length === 0) {
        alert('Please select athletes first');
        return;
    }
    
    if (!confirm(`${action.charAt(0).toUpperCase() + action.slice(1)} ${selected.length} selected athletes?`)) {
        return;
    }
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route("admin.athlete-management.bulk-action") }}';
    
    const csrfToken = document.createElement('input');
    csrfToken.type = 'hidden';
    csrfToken.name = '_token';
    csrfToken.value = '{{ csrf_token() }}';
    form.appendChild(csrfToken);
    
    const actionInput = document.createElement('input');
    actionInput.type = 'hidden';
    actionInput.name = 'action';
    actionInput.value = action;
    form.appendChild(actionInput);
    
    selected.forEach(id => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'athlete_ids[]';
        input.value = id;
        form.appendChild(input);
    });
    
    document.body.appendChild(form);
    form.submit();
}

function exportSelected() {
    const selected = Array.from(document.querySelectorAll('.athlete-checkbox:checked')).map(cb => cb.value);
    
    if (selected.length === 0) {
        alert('Please select athletes to export');
        return;
    }
    
    const form = document.createElement('form');
    form.method = 'GET';
    form.action = '{{ route("admin.athlete-management.athletes.export") }}';
    
    selected.forEach(id => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'athlete_ids[]';
        input.value = id;
        form.appendChild(input);
    });
    
    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
}

let currentAthleteId = null;

function showSuspendModal(athleteId, athleteName) {
    currentAthleteId = athleteId;
    document.getElementById('suspendMessage').textContent = `Are you sure you want to suspend ${athleteName}?`;
    document.getElementById('suspendReason').value = '';
    new bootstrap.Modal(document.getElementById('suspendModal')).show();
}

function showUnsuspendModal(athleteId, athleteName) {
    currentAthleteId = athleteId;
    document.getElementById('unsuspendMessage').textContent = `Are you sure you want to unsuspend ${athleteName}?`;
    document.getElementById('unsuspendReason').value = '';
    new bootstrap.Modal(document.getElementById('unsuspendModal')).show();
}

function showRejectModal(athleteId, athleteName) {
    currentAthleteId = athleteId;
    document.getElementById('rejectMessage').textContent = `Are you sure you want to reject ${athleteName}?`;
    document.getElementById('rejectReason').value = '';
    new bootstrap.Modal(document.getElementById('rejectModal')).show();
}

// Handle suspend form submission
document.getElementById('suspendForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const reason = document.getElementById('suspendReason').value.trim();
    if (!reason) {
        alert('Please provide a reason for suspension.');
        return;
    }
    
    // Add loading state
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Suspending...';
    
    fetch(`/admin/athlete-management/athletes/${currentAthleteId}/suspend`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ reason: reason })
    })
    .then(response => response.json())
    .then(data => {
        bootstrap.Modal.getInstance(document.getElementById('suspendModal')).hide();
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'Error occurred');
        }
    })
    .catch(() => alert('Network error'))
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    });
});

// Handle unsuspend form submission
document.getElementById('unsuspendForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const reason = document.getElementById('unsuspendReason').value.trim();
    if (!reason) {
        alert('Please provide a reason for unsuspension.');
        return;
    }
    
    // Add loading state
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Unsuspending...';
    
    fetch(`/admin/athlete-management/athletes/${currentAthleteId}/unsuspend`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ reason: reason })
    })
    .then(response => response.json())
    .then(data => {
        bootstrap.Modal.getInstance(document.getElementById('unsuspendModal')).hide();
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'Error occurred');
        }
    })
    .catch(() => alert('Network error'))
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    });
});

// Handle reject form submission
document.getElementById('rejectForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const reason = document.getElementById('rejectReason').value.trim();
    if (!reason) {
        alert('Please provide a reason for rejection.');
        return;
    }
    
    // Add loading state
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Rejecting...';
    
    fetch(`/admin/applications/reject/${currentAthleteId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ reason: reason })
    })
    .then(response => response.json())
    .then(data => {
        bootstrap.Modal.getInstance(document.getElementById('rejectModal')).hide();
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'Error occurred');
        }
    })
    .catch(() => alert('Network error'))
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    });
});
</script>
@endsection

@section('scripts')
<script src="{{ asset('js/athlete-action-logger.js') }}"></script>
<script>
const toggleSwitches = document.querySelectorAll('.toggle-switch');
if (toggleSwitches.length > 0) {
    const modal = new bootstrap.Modal(document.getElementById('toggleStatusModal'));
    const form = document.getElementById('toggleStatusForm');
    const reasonField = document.getElementById('reason');
    const actionMessage = document.getElementById('actionMessage');
    const actionAlert = document.getElementById('actionAlert');
    const actionIcon = document.getElementById('actionIcon');
    const confirmBtn = document.getElementById('confirmToggleBtn');
    const spinner = confirmBtn.querySelector('.spinner-border');
    
    let currentAthleteId = null;
    let currentStatus = null;
    let targetSwitch = null;
    
    toggleSwitches.forEach(function(toggleSwitch) {
        const checkbox = toggleSwitch.querySelector('.toggle-input');
        
        checkbox.addEventListener('change', function(e) {
            e.preventDefault();
            this.checked = !this.checked;
            
            // Add loading state to switch
            const label = toggleSwitch.querySelector('.toggle-label');
            label.style.opacity = '0.6';
            label.style.pointerEvents = 'none';
            
            currentAthleteId = toggleSwitch.dataset.athleteId;
            currentStatus = toggleSwitch.dataset.currentStatus;
            const athleteName = toggleSwitch.dataset.athleteName;
            const action = currentStatus === 'active' ? 'disable' : 'enable';
            targetSwitch = toggleSwitch;
            
            athleteLogger.info('Toggle Action Initiated', {
                athleteId: currentAthleteId,
                athleteName: athleteName,
                currentStatus: currentStatus,
                action: action
            });
            
            if (action === 'disable') {
                actionAlert.className = 'alert alert-warning';
                actionIcon.className = 'fas fa-exclamation-triangle me-2';
                confirmBtn.className = 'btn btn-warning';
            } else {
                actionAlert.className = 'alert alert-success';
                actionIcon.className = 'fas fa-check-circle me-2';
                confirmBtn.className = 'btn btn-success';
            }
            
            actionMessage.textContent = 'Are you sure you want to ' + action + ' ' + athleteName + '?';
            reasonField.value = '';
            reasonField.classList.remove('is-invalid');
            
            // Reset loading state when modal is shown
            setTimeout(() => {
                label.style.opacity = '1';
                label.style.pointerEvents = 'auto';
            }, 100);
            
            modal.show();
        });
    });
    
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (!reasonField.value.trim()) {
            reasonField.classList.add('is-invalid');
            reasonField.nextElementSibling.textContent = 'Reason is required';
            return;
        }
        
        // Start loading state
        const originalText = confirmBtn.innerHTML;
        confirmBtn.disabled = true;
        confirmBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing...';
        
        const url = '/admin/athlete-management/athletes/' + currentAthleteId + '/toggle-status';
        const payload = { reason: reasonField.value.trim() };
        
        athleteLogger.info('Toggle Request Started', {
            url: url,
            payload: payload,
            athleteId: currentAthleteId,
            currentStatus: currentStatus
        });
        

        
        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(payload)
        })
        .then(function(response) {
            athleteLogger.info('Response Received', {
                status: response.status,
                statusText: response.statusText,
                ok: response.ok
            });
            
            if (!response.ok) {
                return response.text().then(function(text) {
                    athleteLogger.error('Server Error Response', text);
                    throw new Error(`Server returned ${response.status}: ${text.substring(0, 100)}`);
                });
            }
            return response.json();
        })
        .then(function(data) {
            if (data.success) {
                const checkbox = targetSwitch.querySelector('.toggle-input');
                const statusCell = targetSwitch.closest('tr').querySelector('td:nth-child(10)');
                
                // Batch DOM updates
                checkbox.checked = data.status === 'active';
                targetSwitch.dataset.currentStatus = data.status;
                if (statusCell) statusCell.innerHTML = data.badge;
                
                modal.hide();
            } else {
                throw new Error(data.message || 'Error occurred');
            }
        })
        .catch(function(error) {
            alert('Error: ' + error.message);
            
            // Reset toggle switch to original state
            const checkbox = targetSwitch.querySelector('.toggle-input');
            checkbox.checked = currentStatus === 'active';
        })
        .finally(function() {
            // Reset button state
            confirmBtn.disabled = false;
            confirmBtn.innerHTML = originalText;
        });
    });
}
</script>
@endsection