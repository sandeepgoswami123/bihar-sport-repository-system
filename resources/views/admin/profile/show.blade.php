@extends('layouts.admin')
@section('title', 'My Profile')
@section('content')
<style>
    .profile-header {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 2rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        box-shadow: 0 8px 32px rgba(102, 126, 234, 0.3);
        pointer-events: auto !important;
        z-index: 1 !important;
    }

    .profile-header h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        letter-spacing: -0.5px;
    }

    .profile-header p {
        font-size: 1.1rem;
        opacity: 0.95;
        margin: 0;
        font-weight: 300;
    }

    .profile-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        margin-bottom: 1.5rem;
        overflow: hidden;
    }

    .profile-card:hover {
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        transform: translateY(-2px);
    }

    .profile-card .card-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 1.5rem;
        font-weight: 600;
        font-size: 1.1rem;
        letter-spacing: 0.3px;
    }

    .profile-card .card-header i {
        margin-right: 0.75rem;
        font-size: 1.25rem;
    }

    .profile-card .card-body {
        padding: 2rem;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .form-label {
        font-weight: 600;
        color: #2d3748;
        font-size: 0.95rem;
        margin-bottom: 0.5rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .form-control-plaintext {
        color: #1a202c;
        font-size: 1.05rem;
        font-weight: 500;
        padding: 0.5rem 0;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 0.75rem;
    }

    .btn-edit-action {
        padding: 0.4rem 0.8rem;
        font-size: 0.85rem;
        border-radius: 6px;
        transition: all 0.2s ease;
    }

    .btn-edit-action:hover {
        transform: scale(1.05);
    }

    .edit-btn {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        color: white !important;
        border: none !important;
        padding: 0.6rem 1.5rem !important;
        border-radius: 8px !important;
        font-weight: 600 !important;
        transition: all 0.3s ease !important;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif !important;
        display: inline-block !important;
        text-decoration: none !important;
        cursor: pointer !important;
        pointer-events: auto !important;
        z-index: 1000 !important;
        position: relative !important;
        white-space: nowrap !important;
        line-height: 1 !important;
    }

    .edit-btn:hover {
        color: white !important;
        transform: translateY(-2px) !important;
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4) !important;
        text-decoration: none !important;
        background: linear-gradient(135deg, #5568d3 0%, #693a91 100%) !important;
    }

    .edit-btn:focus {
        color: white !important;
        text-decoration: none !important;
        outline: none !important;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    }

    .edit-btn:active {
        color: white !important;
        text-decoration: none !important;
        background: linear-gradient(135deg, #5568d3 0%, #693a91 100%) !important;
    }

    .edit-btn:visited {
        color: white !important;
        text-decoration: none !important;
    }

    .profile-section-divider {
        border-top: 2px solid #e2e8f0;
        margin: 1.5rem 0;
    }

    .badge-custom {
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9rem;
        display: inline-block;
    }

    .avatar-large {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 2.5rem;
        font-weight: 700;
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        margin: 0 auto 1rem;
    }

    .permissions-section h6 {
        color: #2d3748;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 0.9rem;
    }

    .alert-success {
        background-color: #f0fff4;
        border: 2px solid #9ae6b4;
        color: #22543d;
        border-radius: 8px;
        font-weight: 500;
    }

    .alert-info {
        background-color: #ebf8ff;
        border: 2px solid #90cdf4;
        color: #2c5282;
        border-radius: 8px;
        font-weight: 500;
    }

    .alert-warning {
        background-color: #fffaf0;
        border: 2px solid #fbd38d;
        color: #7c2d12;
        border-radius: 8px;
        font-weight: 500;
    }
</style>

<div class="container-fluid">
    <div class="profile-header d-flex justify-content-between align-items-center">
        <div>
            <h1 class="mb-0">My Profile</h1>
            <p class="mb-0">Manage your account information and permissions</p>
        </div>
        <div>
            @if(\App\Services\AuthService::isSuperAdmin())
                <a href="{{ route('admin.profile.edit') }}" class="edit-btn" role="button" tabindex="0">
                    <i class="fas fa-edit me-2"></i>Edit Profile
                </a>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-8">
            <div class="profile-card card">
                <div class="card-header">
                    <i class="fas fa-user-circle"></i>Profile Information
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label class="form-label">Full Name</label>
                                <p class="form-control-plaintext"><i class="fas fa-user-check me-2 text-primary"></i>{{ $user->name }}</p>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Email Address</label>
                                @if(\App\Services\AuthService::isStateAdmin())
                                    <div class="d-flex align-items-center gap-2">
                                        <span id="currentAdminEmail"><i class="fas fa-envelope me-2 text-info"></i>{{ $user->email }}</span>
                                        @if(!$user->is_suspended)
                                            <button type="button" class="btn btn-outline-primary btn-sm btn-edit-action" onclick="showAdminEmailChange()" id="adminEmailChangeBtn">
                                                <i class="fas fa-edit"></i> Change
                                            </button>
                                        @else
                                            <span class="badge bg-warning text-dark">Suspended - Cannot Change</span>
                                        @endif
                                    </div>
                                                    <div id="adminEmailChangeForm" style="display: none;" class="mt-3 p-3 bg-light rounded-3">
                                        <div class="mb-2">
                                            <input type="email" class="form-control form-control-sm" id="newAdminEmail" placeholder="Enter new email address" style="border-radius: 8px;">
                                        </div>
                                        <div class="d-flex gap-2 mb-2">
                                            <button type="button" class="btn btn-primary btn-sm btn-edit-action" onclick="sendAdminEmailOtp()" id="sendAdminEmailOtpBtn" style="border-radius: 6px;">
                                                <i class="fas fa-paper-plane"></i> Send OTP
                                            </button>
                                            <button type="button" class="btn btn-secondary btn-sm" onclick="cancelAdminEmailChange()" style="border-radius: 6px;">
                                                <i class="fas fa-times"></i> Cancel
                                            </button>
                                        </div>
                                        <div id="adminEmailOtpForm" style="display: none;">
                                            <div class="mb-2">
                                                <input type="text" class="form-control form-control-sm" id="adminEmailOtp" placeholder="Enter 6-digit OTP" maxlength="6" style="border-radius: 8px;">
                                                <small class="text-muted">OTP sent to <span id="adminEmailSentTo"></span></small>
                                            </div>
                                            <button type="button" class="btn btn-success btn-sm" onclick="verifyAdminEmailOtp()" id="verifyAdminEmailBtn" style="border-radius: 6px;">
                                                <i class="fas fa-check"></i> Verify
                                            </button>
                                        </div>
                                    </div>
                                @else
                                    <p class="form-control-plaintext"><i class="fas fa-envelope me-2 text-info"></i>{{ $user->email }}</p>
                                @endif
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Role</label>
                                <p class="form-control-plaintext">
                                    @if(\App\Services\AuthService::isStateAdmin() && $user->role)
                                        <span class="badge badge-custom" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;"><i class="fas fa-shield-alt me-2"></i>{{ $user->role->display_name }}</span>
                                    @else
                                        <span class="badge badge-custom" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;"><i class="fas fa-crown me-2"></i>Super Administrator</span>
                                    @endif
                                </p>
                            </div>
                            @if(\App\Services\AuthService::isStateAdmin() && $user->state_id)
                                <div class="mb-4">
                                    <label class="form-label">Assigned State</label>
                                    <p class="form-control-plaintext"><i class="fas fa-map-marker-alt me-2 text-danger"></i>{{ $user->getStateName() }}</p>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-6">
                            @if($user->phone)
                                <div class="mb-4">
                                    <label class="form-label">Phone Number</label>
                                    @if(\App\Services\AuthService::isStateAdmin())
                                        <div class="d-flex align-items-center gap-2">
                                            <span id="currentAdminPhone"><i class="fas fa-phone me-2 text-success"></i>{{ $user->formatted_phone }}</span>
                                            @if(!$user->is_suspended)
                                                <button type="button" class="btn btn-outline-primary btn-sm btn-edit-action" onclick="showAdminPhoneChange()" id="adminPhoneChangeBtn">
                                                    <i class="fas fa-edit"></i> Change
                                                </button>
                                            @else
                                                <span class="badge bg-warning text-dark">Suspended - Cannot Change</span>
                                            @endif
                                        </div>
                                        <div id="adminPhoneChangeForm" style="display: none;" class="mt-3 p-3 bg-light rounded-3">
                                            <div class="mb-2">
                                                <input type="tel" class="form-control form-control-sm" id="newAdminPhone" placeholder="Enter new phone number" style="border-radius: 8px;">
                                            </div>
                                            <div class="d-flex gap-2 mb-2">
                                                <button type="button" class="btn btn-primary btn-sm btn-edit-action" onclick="sendAdminPhoneOtp()" id="sendAdminPhoneOtpBtn" style="border-radius: 6px;">
                                                    <i class="fas fa-paper-plane"></i> Send OTP
                                                </button>
                                                <button type="button" class="btn btn-secondary btn-sm" onclick="cancelAdminPhoneChange()" style="border-radius: 6px;">
                                                    <i class="fas fa-times"></i> Cancel
                                                </button>
                                            </div>
                                            <div id="adminPhoneOtpForm" style="display: none;">
                                                <div class="mb-2">
                                                    <input type="text" class="form-control form-control-sm" id="adminPhoneOtp" placeholder="Enter 6-digit OTP" maxlength="6" style="border-radius: 8px;">
                                                    <small class="text-muted">OTP sent to <span id="adminPhoneSentTo"></span></small>
                                                </div>
                                                <button type="button" class="btn btn-success btn-sm" onclick="verifyAdminPhoneOtp()" id="verifyAdminPhoneBtn" style="border-radius: 6px;">
                                                    <i class="fas fa-check"></i> Verify
                                                </button>
                                            </div>
                                        </div>
                                    @else
                                        <p class="form-control-plaintext"><i class="fas fa-phone me-2 text-success"></i>{{ $user->formatted_phone }}</p>
                                    @endif
                                </div>
                            @endif
                            <div class="mb-4">
                                <label class="form-label">Account Status</label>
                                <p class="form-control-plaintext">{!! $user->status_badge !!}</p>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Member Since</label>
                                <p class="form-control-plaintext"><i class="fas fa-calendar-alt me-2 text-primary"></i>{{ $user->created_at->format('M d, Y') }}</p>
                            </div>
                        </div>
                    </div>
                    
                    @if($user->unique_id)
                        <div class="profile-section-divider"></div>
                        <div class="mb-4">
                            <label class="form-label">Unique ID</label>
                            <p class="form-control-plaintext"><i class="fas fa-id-card me-2 text-warning"></i>{{ $user->unique_id }}</p>
                        </div>
                    @endif
                    
                    @if(\App\Services\AuthService::isStateAdmin() && $user->sports_mapping)
                        <div class="profile-section-divider"></div>
                        <div class="mb-0">
                            <label class="form-label">Assigned Sports</label>
                            <p class="form-control-plaintext">
                                @foreach($user->sports_mapping as $sport)
                                    <span class="badge badge-custom" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; margin-right: 0.5rem;"><i class="fas fa-basketball-ball me-1"></i>{{ ucfirst(str_replace('-', ' ', $sport)) }}</span>
                                @endforeach
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="profile-card card">
                <div class="card-header">
                    <i class="fas fa-lock-open"></i>Permissions & Access
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="avatar-large">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <h6 style="color: #2d3748; font-weight: 700; margin-bottom: 0.5rem;">{{ $user->name }}</h6>
                        @if(\App\Services\AuthService::isStateAdmin() && $user->role)
                            <span class="badge badge-custom" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; margin-bottom: 1rem; display: inline-block;">{{ $user->role->display_name }}</span>
                            <p class="text-muted small mt-2" style="color: #718096; font-size: 0.9rem;">{{ $user->role->description }}</p>
                        @else
                            <span class="badge badge-custom" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; margin-bottom: 1rem; display: inline-block;"><i class="fas fa-crown me-1"></i>Super Administrator</span>
                            <p class="text-muted small mt-2" style="color: #718096; font-size: 0.9rem;">Full system access and control</p>
                        @endif
                    </div>
                    
                    <div class="profile-section-divider"></div>
                    
                    @if(\App\Services\AuthService::isSuperAdmin())
                        <div class="alert alert-info small mb-3" style="border-radius: 8px;">
                            <i class="fas fa-crown me-2"></i><strong>Unlimited Access</strong> to all system features.
                        </div>
                        
                        @php
                            $superAdminRole = $user->role ?? \App\Models\Role::with('permissions')->where('name', 'super_admin_full')->first();
                        @endphp
                        
                        @if($superAdminRole && $superAdminRole->permissions->count() > 0)
                            <h6 class="permissions-section mb-3" style="margin-top: 1.5rem;">Assigned Role & Permissions:</h6>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge badge-custom" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">{{ $superAdminRole->display_name }}</span>
                                </div>
                                <small class="text-muted" style="color: #718096;">{{ $superAdminRole->description }}</small>
                            </div>
                            
                            <div class="d-grid gap-3">
                                @foreach($superAdminRole->permissions->groupBy('module') as $module => $permissions)
                                    <div class="mb-3">
                                        <h6 class="text-uppercase text-muted small mb-2 permissions-section">{{ ucfirst($module) }} Module</h6>
                                        @foreach($permissions as $permission)
                                            <div class="d-flex justify-content-between align-items-center mb-2 p-2 bg-light rounded" style="border-left: 4px solid #667eea;">
                                                <span class="small" style="color: #2d3748; font-weight: 500;">
                                                    <i class="fas fa-{{ str_contains($permission->name, 'view') ? 'eye' : (str_contains($permission->name, 'manage') ? 'edit' : (str_contains($permission->name, 'approve') ? 'check' : 'key')) }} me-2 text-primary"></i>
                                                    {{ $permission->display_name }}
                                                </span>
                                                <i class="fas fa-check-circle text-success"></i>
                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    @elseif(\App\Services\AuthService::isStateAdmin() && $user->role && $user->role->permissions->count() > 0)
                        <h6 class="permissions-section mb-3">Your Permissions:</h6>
                        <div class="d-grid gap-3">
                            @foreach($user->role->permissions->groupBy('module') as $module => $permissions)
                                <div class="mb-3">
                                    <h6 class="text-uppercase text-muted small mb-2 permissions-section">{{ ucfirst($module) }} Module</h6>
                                    @foreach($permissions as $permission)
                                        <div class="d-flex justify-content-between align-items-center mb-2 p-2 bg-light rounded" style="border-left: 4px solid #667eea;">
                                            <span class="small" style="color: #2d3748; font-weight: 500;">
                                                <i class="fas fa-{{ $permission->name === str_replace('.', '.', $permission->name) && str_contains($permission->name, 'view') ? 'eye' : (str_contains($permission->name, 'manage') ? 'edit' : (str_contains($permission->name, 'approve') ? 'check' : 'key')) }} me-2 text-primary"></i>
                                                {{ $permission->display_name }}
                                            </span>
                                            <i class="fas fa-check-circle text-success"></i>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="alert alert-warning small" style="border-radius: 8px;">
                            <i class="fas fa-exclamation-triangle me-2"></i>No specific permissions assigned.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Admin Contact Change Functions
function showAdminEmailChange() {
    document.getElementById('adminEmailChangeForm').style.display = 'block';
    document.getElementById('adminEmailChangeBtn').style.display = 'none';
    document.getElementById('newAdminEmail').focus();
}

function cancelAdminEmailChange() {
    document.getElementById('adminEmailChangeForm').style.display = 'none';
    document.getElementById('adminEmailChangeBtn').style.display = 'inline-block';
    document.getElementById('adminEmailOtpForm').style.display = 'none';
    document.getElementById('newAdminEmail').value = '';
    document.getElementById('adminEmailOtp').value = '';
}

function sendAdminEmailOtp() {
    const newEmail = document.getElementById('newAdminEmail').value;
    if (!newEmail) {
        alert('Please enter a new email address');
        return;
    }
    
    document.getElementById('sendAdminEmailOtpBtn').disabled = true;
    document.getElementById('sendAdminEmailOtpBtn').innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
    
    fetch('/contact/change/request', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            field_type: 'email',
            new_value: newEmail
        })
    })
    .then(response => {
        if (!response.ok) {
            if (response.status === 401) {
                alert('Please login again to continue.');
                window.location.reload();
                return;
            }
            if (response.status === 403) {
                alert('You do not have permission to change contact details.');
                return;
            }
        }
        return response.text().then(text => {
            try {
                return JSON.parse(text);
            } catch (e) {
                console.error('Invalid JSON response:', text);
                if (text.includes('<!DOCTYPE') || text.includes('<html>')) {
                    throw new Error('Session expired. Please refresh the page and try again.');
                } else if (text.includes('localhost') || text.includes('Connection refused')) {
                    throw new Error('Server connection failed. Please check your internet connection.');
                } else {
                    throw new Error('Server returned an invalid response. Please try again.');
                }
            }
        });
    })
    .then(data => {
        if (data.success) {
            document.getElementById('adminEmailSentTo').textContent = newEmail;
            document.getElementById('adminEmailOtpForm').style.display = 'block';
            document.getElementById('adminEmailOtp').focus();
        } else {
            alert(data.message || 'Unable to send OTP. Please try again.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert(error.message || 'Unable to send OTP. Please check your internet connection and try again.');
    })
    .finally(() => {
        document.getElementById('sendAdminEmailOtpBtn').disabled = false;
        document.getElementById('sendAdminEmailOtpBtn').innerHTML = '<i class="fas fa-paper-plane"></i> Send OTP';
    });
}

function verifyAdminEmailOtp() {
    const otp = document.getElementById('adminEmailOtp').value;
    if (!otp || otp.length !== 6) {
        alert('Please enter a valid 6-digit OTP');
        return;
    }
    
    document.getElementById('verifyAdminEmailBtn').disabled = true;
    document.getElementById('verifyAdminEmailBtn').innerHTML = '<i class="fas fa-spinner fa-spin"></i> Verifying...';
    
    fetch('/contact/change/verify', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            field_type: 'email',
            otp: otp
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert(data.message || 'Invalid OTP');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error verifying OTP');
    })
    .finally(() => {
        document.getElementById('verifyAdminEmailBtn').disabled = false;
        document.getElementById('verifyAdminEmailBtn').innerHTML = '<i class="fas fa-check"></i> Verify';
    });
}

function showAdminPhoneChange() {
    document.getElementById('adminPhoneChangeForm').style.display = 'block';
    document.getElementById('adminPhoneChangeBtn').style.display = 'none';
    document.getElementById('newAdminPhone').focus();
}

function cancelAdminPhoneChange() {
    document.getElementById('adminPhoneChangeForm').style.display = 'none';
    document.getElementById('adminPhoneChangeBtn').style.display = 'inline-block';
    document.getElementById('adminPhoneOtpForm').style.display = 'none';
    document.getElementById('newAdminPhone').value = '';
    document.getElementById('adminPhoneOtp').value = '';
}

function sendAdminPhoneOtp() {
    const newPhone = document.getElementById('newAdminPhone').value;
    if (!newPhone) {
        alert('Please enter a new phone number');
        return;
    }
    
    document.getElementById('sendAdminPhoneOtpBtn').disabled = true;
    document.getElementById('sendAdminPhoneOtpBtn').innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
    
    fetch('/contact/change/request', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            field_type: 'phone',
            new_value: newPhone
        })
    })
    .then(response => {
        if (!response.ok) {
            if (response.status === 401) {
                alert('Please login again to continue.');
                window.location.reload();
                return;
            }
            if (response.status === 403) {
                alert('You do not have permission to change contact details.');
                return;
            }
        }
        return response.text().then(text => {
            try {
                return JSON.parse(text);
            } catch (e) {
                console.error('Invalid JSON response:', text);
                if (text.includes('<!DOCTYPE') || text.includes('<html>')) {
                    throw new Error('Session expired. Please refresh the page and try again.');
                } else if (text.includes('localhost') || text.includes('Connection refused')) {
                    throw new Error('Server connection failed. Please check your internet connection.');
                } else {
                    throw new Error('Server returned an invalid response. Please try again.');
                }
            }
        });
    })
    .then(data => {
        if (data.success) {
            document.getElementById('adminPhoneSentTo').textContent = newPhone;
            document.getElementById('adminPhoneOtpForm').style.display = 'block';
            document.getElementById('adminPhoneOtp').focus();
        } else {
            alert(data.message || 'Unable to send OTP. Please try again.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert(error.message || 'Unable to send OTP. Please check your internet connection and try again.');
    })
    .finally(() => {
        document.getElementById('sendAdminPhoneOtpBtn').disabled = false;
        document.getElementById('sendAdminPhoneOtpBtn').innerHTML = '<i class="fas fa-paper-plane"></i> Send OTP';
    });
}

function verifyAdminPhoneOtp() {
    const otp = document.getElementById('adminPhoneOtp').value;
    if (!otp || otp.length !== 6) {
        alert('Please enter a valid 6-digit OTP');
        return;
    }
    
    document.getElementById('verifyAdminPhoneBtn').disabled = true;
    document.getElementById('verifyAdminPhoneBtn').innerHTML = '<i class="fas fa-spinner fa-spin"></i> Verifying...';
    
    fetch('/contact/change/verify', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            field_type: 'phone',
            otp: otp
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert(data.message || 'Invalid OTP');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error verifying OTP');
    })
    .finally(() => {
        document.getElementById('verifyAdminPhoneBtn').disabled = false;
        document.getElementById('verifyAdminPhoneBtn').innerHTML = '<i class="fas fa-check"></i> Verify';
    });
}
</script>
@endsection