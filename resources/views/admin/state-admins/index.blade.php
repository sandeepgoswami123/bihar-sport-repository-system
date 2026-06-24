@extends('layouts.admin')
@section('title', 'Federation Admins')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800 dark:text-white">Federation Admins</h1>
            <p class="mb-0 text-muted dark:text-gray-300">Manage federation-wise administrators</p>
        </div>
        <div>
            <a href="{{ route('admin.federation-admins.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Create Federation Admin
            </a>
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
                    <input type="text" class="form-control dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:placeholder-gray-400" name="search" placeholder="Search federation admins..." 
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
                    <label class="form-label d-block d-md-none small text-muted dark:text-gray-300">Role</label>
                    <select name="role" class="form-select mobile-select">
                        <option value="">All Roles</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ request('role') == $role->id ? 'selected' : '' }}>
                                {{ $role->display_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 col-md-3 col-6 mb-2">
                    <label class="form-label d-block d-md-none small text-muted dark:text-gray-300">State</label>
                    <select name="state" class="form-select mobile-select">
                        <option value="">All Federations</option>
                        @foreach($states as $key => $name)
                            <option value="{{ $key }}" {{ request('state') == $key ? 'selected' : '' }}>
                                {{ $name }}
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
                        <a href="{{ route('admin.federation-admins.index') }}" class="btn btn-outline-secondary px-4">
                            <i class="fas fa-times me-2"></i>Clear
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header py-3">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2">
                <h6 class="m-0 font-weight-bold text-primary dark:text-blue-400">Federation Administrators ({{ $stateAdmins->total() }})</h6>
            </div>
        </div>
        <div class="card-body">
            <x-pagination-controls :paginator="$stateAdmins" position="top" />
            
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th class="dark:text-white dark:border-gray-600">Name</th>
                            <th class="dark:text-white dark:border-gray-600">Email</th>
                            <th class="dark:text-white dark:border-gray-600">State</th>
                            <th class="dark:text-white dark:border-gray-600">Documents</th>
                            <th class="dark:text-white dark:border-gray-600">Permissions</th>
                            <th class="dark:text-white dark:border-gray-600">Status</th>
                            <th class="dark:text-white dark:border-gray-600">Suspension</th>
                            <th class="dark:text-white dark:border-gray-600">Created</th>
                            <th class="dark:text-white dark:border-gray-600">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stateAdmins as $admin)
                            <tr class="dark:border-gray-600">
                                <td class="dark:border-gray-600">
                                    <div class="d-flex align-items-center">
                                        <div class="admin-avatar me-2" style="width: 35px; height: 35px; font-size: 0.8rem;">
                                            {{ strtoupper(substr($admin->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-bold dark:text-white">{{ $admin->name }}</div>
                                            @if($admin->unique_id)
                                                <small class="text-muted dark:text-gray-400">{{ $admin->unique_id }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="dark:border-gray-600 dark:text-white">{{ $admin->email }}</td>
                                <td class="dark:border-gray-600">
                                    @if($admin->federation_id)
                                        <span class="badge bg-info">{{ $admin->getFederationName() }}</span>
                                    @else
                                        <span class="text-muted dark:text-gray-400">Not assigned</span>
                                    @endif
                                </td>
                                <td class="dark:border-gray-600">
                                    @if($admin->stateAdminDocuments && $admin->stateAdminDocuments->count() > 0)
                                        <span class="badge bg-success">{{ $admin->stateAdminDocuments->count() }} docs</span>
                                        <div class="small text-muted mt-1">
                                            @foreach($admin->stateAdminDocuments->take(2) as $doc)
                                                <span class="badge badge-sm bg-light text-dark me-1">{{ ucfirst($doc->document_type) }}</span>
                                            @endforeach
                                            @if($admin->stateAdminDocuments->count() > 2)
                                                <span class="badge badge-sm bg-secondary">+{{ $admin->stateAdminDocuments->count() - 2 }}</span>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-muted dark:text-gray-400">No documents</span>
                                    @endif
                                </td>
                                <td class="dark:border-gray-600">
                                    @if($admin->role && $admin->role->permissions->count() > 0)
                                        @foreach($admin->role->permissions->take(2) as $permission)
                                            <span class="badge bg-secondary me-1">{{ ucwords(str_replace(['_', '.'], [' ', ' '], $permission->name)) }}</span>
                                        @endforeach
                                        @if($admin->role->permissions->count() > 2)
                                            <span class="badge bg-warning text-dark dark:bg-yellow-600 dark:text-white">+{{ $admin->role->permissions->count() - 2 }} more</span>
                                        @endif
                                    @elseif($admin->permissions && count($admin->permissions) > 0)
                                        @foreach(array_slice($admin->permissions, 0, 2) as $permission)
                                            <span class="badge bg-secondary me-1">{{ ucwords(str_replace('_', ' ', $permission)) }}</span>
                                        @endforeach
                                        @if(count($admin->permissions) > 2)
                                            <span class="badge bg-warning text-dark dark:bg-yellow-600 dark:text-white">+{{ count($admin->permissions) - 2 }} more</span>
                                        @endif
                                    @else
                                        <span class="text-muted dark:text-gray-400">No permissions</span>
                                    @endif
                                </td>
                                <td class="dark:border-gray-600">{!! $admin->status_badge !!}</td>
                                <td class="dark:border-gray-600">{!! $admin->suspension_badge !!}</td>
                                <td class="dark:border-gray-600 dark:text-white">{{ $admin->created_at->format('M d, Y') }}</td>
                                <td class="dark:border-gray-600">
                                    <div class="btn-group btn-group-sm">
                                        <div class="toggle-switch" 
                                             data-admin-id="{{ $admin->id }}"
                                             data-admin-name="{{ $admin->name }}"
                                             data-current-status="{{ $admin->status }}"
                                             title="{{ $admin->status === 'active' ? 'Disable' : 'Enable' }} Federation Admin">
                                            <input type="checkbox" class="toggle-input" 
                                                   id="toggle-{{ $admin->id }}" 
                                                   {{ $admin->status === 'active' ? 'checked' : '' }}>
                                            <label class="toggle-label" for="toggle-{{ $admin->id }}">
                                                <span class="toggle-slider"></span>
                                            </label>
                                        </div>
                                        <a href="{{ route('admin.federation-admins.show', $admin) }}" class="btn btn-outline-info" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.federation-admins.edit', $admin) }}" 
                                           class="btn btn-outline-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @if($admin->is_suspended)
                                            <button type="button" class="btn btn-outline-success" 
                                                    onclick="showUnsuspendModal({{ $admin->id }}, '{{ $admin->name }}')"
                                                    title="Unsuspend">
                                                <i class="fas fa-play"></i>
                                            </button>
                                        @else
                                            <button type="button" class="btn btn-outline-warning" 
                                                    onclick="showSuspendModal({{ $admin->id }}, '{{ $admin->name }}')"
                                                    title="Suspend">
                                                <i class="fas fa-pause"></i>
                                            </button>
                                        @endif
                                        <form method="POST" action="{{ route('admin.federation-admins.destroy', $admin) }}" 
                                              class="d-inline" onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr class="dark:border-gray-600">
                                <td colspan="9" class="text-center text-muted dark:text-gray-400 py-4 dark:border-gray-600">
                                    <i class="fas fa-user-shield fa-3x mb-3 d-block dark:text-gray-400"></i>
                                    No federation admins found. <a href="{{ route('admin.federation-admins.create') }}" class="dark:text-blue-400">Create one now</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <x-pagination-controls :paginator="$stateAdmins" position="bottom" />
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
                <h5 class="modal-title">Suspend Federation Admin</h5>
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
                                  placeholder="Please provide a reason for suspending this federation admin..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-pause me-2"></i>Suspend Federation Admin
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
                <h5 class="modal-title">Unsuspend Federation Admin</h5>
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
                                  placeholder="Please provide a reason for unsuspending this federation admin..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-play me-2"></i>Unsuspend Federation Admin
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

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
</style>

@section('scripts')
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
    
    let currentAdminId = null;
    let currentStatus = null;
    let targetSwitch = null;
    
    toggleSwitches.forEach(function(toggleSwitch) {
        const checkbox = toggleSwitch.querySelector('.toggle-input');
        
        checkbox.addEventListener('change', function(e) {
            e.preventDefault();
            this.checked = !this.checked;
            
            currentAdminId = toggleSwitch.dataset.adminId;
            currentStatus = toggleSwitch.dataset.currentStatus;
            const adminName = toggleSwitch.dataset.adminName;
            const action = currentStatus === 'active' ? 'disable' : 'enable';
            targetSwitch = toggleSwitch;
            
            if (action === 'disable') {
                actionAlert.className = 'alert alert-warning';
                actionIcon.className = 'fas fa-exclamation-triangle me-2';
                confirmBtn.className = 'btn btn-warning';
            } else {
                actionAlert.className = 'alert alert-success';
                actionIcon.className = 'fas fa-check-circle me-2';
                confirmBtn.className = 'btn btn-success';
            }
            
            actionMessage.textContent = 'Are you sure you want to ' + action + ' ' + adminName + '?';
            reasonField.value = '';
            reasonField.classList.remove('is-invalid');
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
        
        confirmBtn.disabled = true;
        spinner.classList.remove('d-none');
        
        const url = '/admin/federation-admins/' + currentAdminId + '/toggle-status';
        const payload = { reason: reasonField.value.trim() };
        console.log('Making request to:', url);
        console.log('Payload:', payload);
        
        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(payload)
        })
        .then(function(response) {
            console.log('Response status:', response.status);
            if (!response.ok) {
                return response.text().then(function(text) {
                    console.error('Server response:', text);
                    throw new Error('Server returned ' + response.status + ': ' + text.substring(0, 100));
                });
            }
            return response.json();
        })
        .then(function(data) {
            if (data.success) {
                modal.hide();
                const checkbox = targetSwitch.querySelector('.toggle-input');
                checkbox.checked = data.status === 'active';
                targetSwitch.dataset.currentStatus = data.status;
                targetSwitch.title = data.status === 'active' ? 'Disable Federation Admin' : 'Enable Federation Admin';
                
                const statusCell = targetSwitch.closest('tr').querySelector('td:nth-child(6)');
                if (statusCell) {
                    statusCell.innerHTML = data.badge;
                }
                
                const alert = document.createElement('div');
                alert.className = 'alert alert-success alert-dismissible fade show';
                alert.innerHTML = data.message + '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
                document.querySelector('.container-fluid').insertBefore(alert, document.querySelector('.card'));
                setTimeout(function() { alert.remove(); }, 5000);
            }
        })
        .catch(function(error) {
            console.error('Toggle error:', error);
            const alert = document.createElement('div');
            alert.className = 'alert alert-danger alert-dismissible fade show';
            alert.innerHTML = 'Error occurred: ' + error.message + '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
            document.querySelector('.container-fluid').insertBefore(alert, document.querySelector('.card'));
        })
        .finally(function() {
            confirmBtn.disabled = false;
            spinner.classList.add('d-none');
        });
    });
}

let currentStateAdminId = null;

function showSuspendModal(adminId, adminName) {
    currentStateAdminId = adminId;
    document.getElementById('suspendMessage').textContent = `Are you sure you want to suspend ${adminName}?`;
    document.getElementById('suspendReason').value = '';
    new bootstrap.Modal(document.getElementById('suspendModal')).show();
}

function showUnsuspendModal(adminId, adminName) {
    currentStateAdminId = adminId;
    document.getElementById('unsuspendMessage').textContent = `Are you sure you want to unsuspend ${adminName}?`;
    document.getElementById('unsuspendReason').value = '';
    new bootstrap.Modal(document.getElementById('unsuspendModal')).show();
}

// Handle suspend form submission
document.getElementById('suspendForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const reason = document.getElementById('suspendReason').value.trim();
    if (!reason) {
        alert('Please provide a reason for suspension.');
        return;
    }
    
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Suspending...';
    
    fetch(`/admin/federation-admins/${currentStateAdminId}/suspend`, {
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
    
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Unsuspending...';
    
    fetch(`/admin/federation-admins/${currentStateAdminId}/unsuspend`, {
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
</script>
@endsection