@extends('layouts.admin')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">KYC Details: {{ $athlete->name }}</h1>
        <a href="{{ route('admin.kyc.pending') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Pending
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Athlete Information</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Full Name</label>
                            <p class="form-control-plaintext">{{ $athlete->name }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Email Address</label>
                            <p class="form-control-plaintext">{{ $athlete->email }}</p>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">State (from KYC)</label>
                            <p class="form-control-plaintext">{{ $athlete->getStateName() }}</p>
                            @if($athlete->aadhaar_data && isset($athlete->aadhaar_data['split_address']['state']))
                                <small class="text-info"><i class="fas fa-id-card me-1"></i>From Aadhaar verification</small>
                            @endif
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Additional State Selected</label>
                            <p class="form-control-plaintext">{{ $athlete->getSelectedStateName() ?? 'Not selected' }}</p>
                            @if($athlete->state_id)
                                <small class="text-success"><i class="fas fa-plus-circle me-1"></i>Additional selection</small>
                            @endif
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-bold">Additional Documents</label>
                            @if($athlete->documents)
                                @php
                                    $docs = $athlete->documents;
                                @endphp
                                @if(is_array($docs) && count($docs) > 0)
                                    <div class="border rounded p-3 bg-light">
                                        <div class="fw-bold mb-2">{{ count($docs) }} document(s) uploaded</div>
                                        @foreach($docs as $key => $docPath)
                                            <div class="d-flex align-items-center mb-2">
                                                <i class="fas fa-file-alt text-primary me-2"></i>
                                                <div class="flex-grow-1">
                                                    <div class="fw-bold">Document {{ $key + 1 }}</div>
                                                    <small class="text-muted">{{ basename($docPath) }}</small>
                                                </div>
                                                <div class="ms-2">
                                                    <button type="button" class="btn btn-sm btn-outline-primary me-1" onclick="viewDocument('{{ Storage::url($docPath) }}', '{{ basename($docPath) }}')">
                                                        <i class="fas fa-eye"></i> View
                                                    </button>
                                                    <a href="{{ Storage::url($docPath) }}" download class="btn btn-sm btn-outline-secondary">
                                                        <i class="fas fa-download"></i> Download
                                                    </a>
                                                </div>
                                            </div>
                                        @endforeach
                                        <small class="text-success"><i class="fas fa-upload me-1"></i>Additional documents uploaded during registration</small>
                                    </div>
                                @else
                                    <p class="form-control-plaintext text-muted">No additional documents uploaded</p>
                                @endif
                            @else
                                <p class="form-control-plaintext text-muted">No additional documents uploaded</p>
                            @endif
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Phone Number</label>
                            <p class="form-control-plaintext">{{ $athlete->phone ?? 'Not provided' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Date of Birth</label>
                            <p class="form-control-plaintext">{{ $athlete->dob ? $athlete->dob->format('M d, Y') : 'Not provided' }}</p>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Gender</label>
                            <p class="form-control-plaintext">{{ $athlete->gender_display }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Father's Name</label>
                            <p class="form-control-plaintext">{{ $athlete->father_name ?? 'Not provided' }}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card shadow mt-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">KYC Information</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Aadhaar Number</label>
                            <p class="form-control-plaintext font-monospace">
                                @if($athlete->aadhaar_number)
                                    {{ substr($athlete->aadhaar_number, 0, 4) }}****{{ substr($athlete->aadhaar_number, -4) }}
                                @else
                                    <span class="text-muted">Not provided</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">KYC Status</label>
                            <p class="form-control-plaintext">
                                <span class="badge bg-{{ $athlete->aadhaar_status === 'verified' ? 'success' : ($athlete->aadhaar_status === 'failed' ? 'danger' : 'warning') }} fs-6">
                                    {{ ucfirst(str_replace('_', ' ', $athlete->aadhaar_status)) }}
                                </span>
                            </p>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Reference ID</label>
                            <p class="form-control-plaintext font-monospace">{{ $athlete->aadhaar_ref ?? 'Not available' }}</p>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Registration Source</label>
                            <p class="form-control-plaintext">{!! $athlete->source_badge !!}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Account Status</label>
                            <p class="form-control-plaintext">{!! $athlete->status_badge !!}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
                </div>
                <div class="card-body">
                    @if($athlete->aadhaar_status === 'pending' || $athlete->aadhaar_status === 'otp_generated')
                        <form method="POST" action="{{ route('admin.kyc.verify', $athlete) }}" class="mb-2">
                            @csrf
                            <button type="submit" class="btn btn-success w-100" onclick="return confirm('Verify KYC for this athlete?')">
                                <i class="fas fa-check me-2"></i>Verify KYC
                            </button>
                        </form>
                        
                        <form method="POST" action="{{ route('admin.kyc.reject', $athlete) }}" class="mb-2">
                            @csrf
                            <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Reject KYC for this athlete?')">
                                <i class="fas fa-times me-2"></i>Reject KYC
                            </button>
                        </form>
                    @endif
                    
                    @if($athlete->aadhaar_status === 'verified' || $athlete->aadhaar_status === 'failed')
                        <form method="POST" action="{{ route('admin.kyc.reset', $athlete) }}" class="mb-2">
                            @csrf
                            <button type="submit" class="btn btn-warning w-100" onclick="return confirm('Reset KYC for this athlete? They will need to re-submit their documents.')">
                                <i class="fas fa-redo me-2"></i>Reset KYC
                            </button>
                        </form>
                    @endif
                    
                    <a href="{{ route('admin.athlete-management.athletes.edit', $athlete) }}" class="btn btn-outline-primary w-100">
                        <i class="fas fa-edit me-2"></i>Edit Athlete
                    </a>
                </div>
            </div>
            
            <div class="card shadow mt-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">KYC Process Guide</h6>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item {{ $athlete->aadhaar_status === 'pending' ? 'active' : 'completed' }}">
                            <div class="timeline-marker">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <div class="timeline-content">
                                <h6>Athlete Registration</h6>
                                <p class="text-muted small">Athlete creates account via Google OAuth</p>
                            </div>
                        </div>
                        
                        <div class="timeline-item {{ in_array($athlete->aadhaar_status, ['otp_generated', 'verified', 'failed']) ? 'completed' : ($athlete->aadhaar_status === 'pending' ? 'active' : '') }}">
                            <div class="timeline-marker">
                                <i class="fas fa-id-card"></i>
                            </div>
                            <div class="timeline-content">
                                <h6>Aadhaar Submission</h6>
                                <p class="text-muted small">Athlete submits Aadhaar for verification</p>
                            </div>
                        </div>
                        
                        <div class="timeline-item {{ $athlete->aadhaar_status === 'otp_generated' ? 'active' : ($athlete->aadhaar_status === 'verified' ? 'completed' : '') }}">
                            <div class="timeline-marker">
                                <i class="fas fa-mobile-alt"></i>
                            </div>
                            <div class="timeline-content">
                                <h6>OTP Verification</h6>
                                <p class="text-muted small">Cashfree API validates Aadhaar via OTP</p>
                            </div>
                        </div>
                        
                        <div class="timeline-item {{ $athlete->aadhaar_status === 'verified' ? 'completed' : '' }}">
                            <div class="timeline-marker">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="timeline-content">
                                <h6>Admin Approval</h6>
                                <p class="text-muted small">Admin verifies and approves KYC</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e3e6f0;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-marker {
    position: absolute;
    left: -22px;
    top: 0;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: #e3e6f0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    color: #5a5c69;
}

.timeline-item.active .timeline-marker {
    background: #f6c23e;
    color: white;
}

.timeline-item.completed .timeline-marker {
    background: #1cc88a;
    color: white;
}

.timeline-content h6 {
    margin-bottom: 5px;
    font-size: 14px;
}

.timeline-content p {
    margin-bottom: 0;
    font-size: 12px;
}
</style>
@endsection