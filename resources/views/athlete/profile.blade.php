@extends('layouts.athlete-modern')

@section('title', 'My Profile - Bihar Sports')

@section('content')

<!-- Dashboard Header -->
<div style="margin-bottom: 24px;">
    <h2 style="color: var(--gov-dark); font-size: 20px; font-weight: 600; margin: 0; display: flex; align-items: center;">
        <i class="fas fa-user-circle" style="margin-right: 12px; color: var(--gov-primary);"></i>
        My Profile
    </h2>
</div>
@if($athlete->is_suspended)
<div class="row">
    <div class="col-12 mb-4">
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Account Suspended:</strong> Your account has been suspended. You can view your profile but cannot make any changes. Please contact the administrator for assistance.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
</div>
@endif
<div class="row">
    <!-- Profile Header -->
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col-md-3 text-center">
                        @if($athlete->hasPhoto())
                            <img src="{{ $athlete->photo_url }}" alt="{{ $athlete->name }}" class="profile-avatar" style="object-fit: cover;">
                        @elseif($athlete->aadhaar_photo)
                            <img src="{{ $athlete->aadhaar_photo }}" alt="{{ $athlete->name }}" class="profile-avatar" style="object-fit: cover;">
                        @else
                            <div class="profile-avatar">
                                {{ strtoupper(substr($athlete->name, 0, 1)) }}
                            </div>
                        @endif
                        <h4 class="fw-bold mb-1">{{ $athlete->full_name ?: $athlete->name }}</h4>
                        <p class="text-muted mb-0">{{ $athlete->unique_id }}</p>
                    </div>
                    <div class="col-md-9">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="text-center p-3 rounded" style="background-color: var(--bg-color); border: 1px solid var(--border-color);">
                                    <i class="fas fa-shield-check text-success mb-2" style="font-size: 1.5rem;"></i>
                                    <div class="fw-bold" style="color: var(--text-color);">Verified</div>
                                    <small style="color: var(--text-muted);">KYC Status</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center p-3 rounded" style="background-color: var(--bg-color); border: 1px solid var(--border-color);">
                                    <i class="fas fa-check-circle text-success mb-2" style="font-size: 1.5rem;"></i>
                                    <div class="fw-bold" style="color: var(--text-color);">Approved</div>
                                    <small style="color: var(--text-muted);">Account Status</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center p-3 rounded" style="background-color: var(--bg-color); border: 1px solid var(--border-color);">
                                    <i class="fas fa-map-marker-alt text-primary mb-2" style="font-size: 1.5rem;"></i>
                                    <div class="fw-bold" style="color: var(--text-color);">{{ $athlete->getStateName() }}</div>
                                    <small style="color: var(--text-muted);">State (KYC)</small>
                                    @if($athlete->getSelectedStateName())
                                        <div class="fw-bold text-success mt-1">{{ $athlete->getSelectedStateName() }}</div>
                                        <small style="color: var(--text-muted);">Additional</small>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Profile Update Status -->
    @if($pendingUpdates->count() > 0)
    <div class="col-12 mb-4">
        @php
            $update = $pendingUpdates->first();
            $hasApproved = !empty($update->approved_fields);
            $hasRejected = !empty($update->rejected_fields);
            $hasPending = count($update->getPendingFields()) > 0;
        @endphp
        
        @if($hasApproved || $hasRejected || $hasPending)
        <div class="alert {{ $hasRejected ? 'alert-danger' : ($hasApproved ? 'alert-success' : 'alert-warning') }}">
            <div class="d-flex align-items-center">
                <i class="fas {{ $hasRejected ? 'fa-exclamation-triangle' : ($hasApproved ? 'fa-check-circle' : 'fa-clock') }} me-2"></i>
                <div class="flex-grow-1">
                    <h6 class="mb-1">Profile Update Status</h6>
                    <p class="mb-0">
                        @if($hasApproved && $hasRejected && $hasPending)
                            Some changes approved, some rejected, and some pending review.
                        @elseif($hasApproved && $hasRejected)
                            Some changes approved and some rejected.
                        @elseif($hasApproved && $hasPending)
                            Some changes approved and some pending review.
                        @elseif($hasRejected && $hasPending)
                            Some changes rejected and some pending review.
                        @elseif($hasApproved)
                            Your profile changes have been approved!
                        @elseif($hasRejected)
                            Some of your profile changes were rejected.
                        @else
                            Your profile changes are pending admin approval.
                        @endif
                    </p>
                </div>
                <button class="btn btn-sm btn-outline-{{ $hasRejected ? 'danger' : ($hasApproved ? 'success' : 'warning') }}" type="button" data-bs-toggle="collapse" data-bs-target="#updateStatusDetails">
                    View Details
                </button>
            </div>
            
            <div class="collapse mt-3" id="updateStatusDetails">
                <div class="border-top pt-3">
                    <small class="text-muted d-block mb-2">Submitted: {{ $update->created_at->format('M d, Y h:i A') }}</small>
                    
                    @if($hasApproved)
                    <div class="mb-2">
                        <strong class="text-success"><i class="fas fa-check me-1"></i>Approved Fields:</strong>
                        <div class="mt-1">
                            @foreach($update->approved_fields as $field => $value)
                                <span class="badge bg-success me-1">{{ ucfirst(str_replace('_', ' ', $field)) }}</span>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    
                    @if($hasRejected)
                    <div class="mb-2">
                        <strong class="text-danger"><i class="fas fa-times me-1"></i>Rejected Fields:</strong>
                        <div class="mt-1">
                            @foreach($update->rejected_fields as $field => $data)
                                <div class="mb-1">
                                    <span class="badge bg-danger me-1">{{ ucfirst(str_replace('_', ' ', $field)) }}</span>
                                    @if(isset($data['reason']))
                                        <small class="text-danger">- {{ $data['reason'] }}</small>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    
                    @if($hasPending)
                    <div class="mb-2">
                        <strong class="text-warning"><i class="fas fa-clock me-1"></i>Pending Review:</strong>
                        <div class="mt-1">
                            @foreach($update->getPendingFields() as $field)
                                <span class="badge bg-warning me-1">{{ ucfirst(str_replace('_', ' ', $field)) }}</span>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endif
    </div>
    @endif

    <!-- Profile Form -->
    <div class="col-lg-8 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-user-edit me-2"></i>Profile Information
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('athlete.profile.update') }}" enctype="multipart/form-data" {{ $athlete->is_suspended ? 'style=pointer-events:none;opacity:0.6;' : '' }}>
                    @csrf
                    @method('PUT')
                    
                    @php
                        $update = $pendingUpdates->first();
                    @endphp
                    
                    <div class="row g-3">
                        <!-- Read-only fields -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Full Name <i class="fas fa-lock text-warning ms-1" title="Cannot be changed"></i></label>
                            <input type="text" class="form-control" value="{{ $athlete->full_name ?: $athlete->name }}" readonly>
                            <small class="text-info"><i class="fas fa-lock me-1"></i>Name from Aadhaar verification cannot be changed</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email Address</label>
                            <div class="input-group">
                                <input type="email" class="form-control" id="currentEmail" value="{{ $athlete->email }}" readonly>
                                <button type="button" class="btn btn-outline-primary" onclick="showEmailChange()" id="emailChangeBtn" {{ $athlete->is_suspended ? 'disabled' : '' }}>
                                    <i class="fas fa-edit"></i> Change
                                </button>
                            </div>
                            <div id="emailChangeForm" style="display: none;" class="mt-2">
                                <div class="mb-2">
                                    <input type="email" class="form-control" id="newEmail" placeholder="Enter new email address">
                                </div>
                                <div class="d-flex gap-2 mb-2">
                                    <button type="button" class="btn btn-primary btn-sm" onclick="sendEmailOtp()" id="sendEmailOtpBtn">
                                        <i class="fas fa-paper-plane"></i> Send OTP
                                    </button>
                                    <button type="button" class="btn btn-secondary btn-sm" onclick="cancelEmailChange()">
                                        <i class="fas fa-times"></i> Cancel
                                    </button>
                                </div>
                                <div id="emailOtpForm" style="display: none;">
                                    <div class="mb-2">
                                        <input type="text" class="form-control" id="emailOtp" placeholder="Enter 6-digit OTP" maxlength="6">
                                        <small class="text-muted">OTP sent to <span id="emailSentTo"></span></small>
                                    </div>
                                    <button type="button" class="btn btn-success btn-sm" onclick="verifyEmailOtp()" id="verifyEmailBtn">
                                        <i class="fas fa-check"></i> Verify
                                    </button>
                                </div>
                            </div>
                            <small class="text-muted">Change email with OTP verification</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Registration ID <i class="fas fa-lock text-warning ms-1" title="Cannot be changed"></i></label>
                            <input type="text" class="form-control" value="{{ $athlete->unique_id }}" readonly>
                            <small class="text-info"><i class="fas fa-lock me-1"></i>Your unique athlete identifier cannot be changed</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">State (from KYC) <i class="fas fa-lock text-warning ms-1" title="Cannot be changed"></i></label>
                            <input type="text" class="form-control" value="{{ $athlete->getStateName() }}" readonly>
                            <small class="text-info"><i class="fas fa-lock me-1"></i>State from Aadhaar verification cannot be changed</small>
                        </div>
                        
                        @if($athlete->getSelectedStateName())
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Additional State Selected <i class="fas fa-lock text-warning ms-1" title="Cannot be changed"></i></label>
                            <input type="text" class="form-control" value="{{ $athlete->getSelectedStateName() }}" readonly>
                            <small class="text-info"><i class="fas fa-lock me-1"></i>Additional state selection during registration cannot be changed</small>
                        </div>
                        @endif
                        
                        @if($athlete->documents)
                            @php
                                $docs = $athlete->documents;
                            @endphp
                            @if(is_array($docs) && count($docs) > 0)
                        <div class="col-12">
                            <label class="form-label fw-semibold">Additional Documents</label>
                            <div class="border rounded p-3" style="background-color: var(--bg-color);">
                                <div class="fw-bold mb-2">{{ count($docs) }} document(s) uploaded</div>
                                @foreach($docs as $key => $docPath)
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-file-alt text-primary me-2"></i>
                                        <div class="flex-grow-1">
                                            <div class="fw-bold">Document {{ $key + 1 }}</div>
                                            <small style="color: var(--text-muted);">{{ basename($docPath) }}</small>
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
                        </div>
                            @endif
                        @endif

                        @php
                            $aadhaarData = $athlete->aadhaar_data ?? [];
                            $dob = $athlete->dob ?? (isset($aadhaarData['dob']) ? \Carbon\Carbon::parse($aadhaarData['dob']) : null);
                            $gender = $athlete->gender ?? $aadhaarData['gender'] ?? null;
                        @endphp

                        @if($dob)
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Date of Birth <i class="fas fa-lock text-warning ms-1" title="Cannot be changed"></i></label>
                            <input type="text" class="form-control" value="{{ $dob->format('d M Y') }}" readonly>
                            <small class="text-info"><i class="fas fa-lock me-1"></i>Date of birth from Aadhaar verification cannot be changed</small>
                        </div>
                        @endif

                        @if($gender)
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Gender <i class="fas fa-lock text-warning ms-1" title="Cannot be changed"></i></label>
                            <input type="text" class="form-control" value="{{ $athlete->gender_display }}" readonly>
                            <small class="text-info"><i class="fas fa-lock me-1"></i>Gender from Aadhaar verification cannot be changed</small>
                        </div>
                        @endif

                        @if(!empty($aadhaarData['address']))
                        <div class="col-12">
                            <label class="form-label fw-semibold">Address <i class="fas fa-lock text-warning ms-1" title="Cannot be changed"></i></label>
                            <textarea class="form-control" rows="2" readonly>{{ $aadhaarData['address'] }}</textarea>
                            <small class="text-info"><i class="fas fa-lock me-1"></i>Address from Aadhaar verification cannot be changed</small>
                        </div>
                        @endif
                        
                        @if($athlete->sports)
                        <div class="col-12">
                            <label class="form-label fw-semibold">Sports</label>
                            <div class="border rounded p-3" style="background-color: var(--bg-color);">
                                @php
                                    $sports = is_array($athlete->sports) ? $athlete->sports : json_decode($athlete->sports, true);
                                @endphp
                                @if(is_array($sports) && count($sports) > 0)
                                    @foreach($sports as $sport)
                                        <span class="badge bg-primary me-1 mb-1">{{ $sport }}</span>
                                    @endforeach
                                @else
                                    No sports selected
                                @endif
                            </div>
                            <small class="text-muted">Sports selected during registration</small>
                        </div>
                        @endif

                        <!-- Photo Upload -->
                        <div class="col-12">
                            <label class="form-label fw-semibold">Profile Photo</label>
                            <div class="row align-items-center">
                                <div class="col-md-3 text-center">
                                    @if($athlete->hasPhoto())
                                        <img src="{{ $athlete->photo_url }}" alt="Current Photo" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover; border-radius: 50%;">
                                    @elseif($athlete->aadhaar_photo)
                                        <img src="{{ $athlete->aadhaar_photo }}" alt="Aadhaar Photo" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover; border-radius: 50%;">
                                        <small class="text-muted d-block mt-1">From KYC</small>
                                    @else
                                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 100px; height: 100px; margin: 0 auto; background-color: var(--bg-color); border: 1px solid var(--border-color);">
                                            <i class="fas fa-user" style="font-size: 2rem; color: var(--text-muted);"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-9">
                                    <input type="file" class="form-control @error('photo') is-invalid @enderror" 
                                           name="photo" accept="image/jpeg,image/png,image/jpg" id="photoInput">
                                    @error('photo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Upload a profile photo (JPEG, PNG, JPG - Max: 2MB). Optional.</small>
                                    <div id="photoPreview" class="mt-2" style="display: none;">
                                        <img id="previewImage" src="" alt="Preview" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover; border-radius: 50%;">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Phone Number</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="currentPhone" value="{{ $athlete->formatted_phone ?? 'Not provided' }}" readonly>
                                <button type="button" class="btn btn-outline-primary" onclick="showPhoneChange()" id="phoneChangeBtn" {{ $athlete->is_suspended ? 'disabled' : '' }}>
                                    <i class="fas fa-edit"></i> Change
                                </button>
                            </div>
                            <div id="phoneChangeForm" style="display: none;" class="mt-2">
                                <div class="mb-2">
                                    <input type="tel" class="form-control" id="newPhone" placeholder="Enter new phone number">
                                </div>
                                <div class="d-flex gap-2 mb-2">
                                    <button type="button" class="btn btn-primary btn-sm" onclick="sendPhoneOtp()" id="sendPhoneOtpBtn">
                                        <i class="fas fa-paper-plane"></i> Send OTP
                                    </button>
                                    <button type="button" class="btn btn-secondary btn-sm" onclick="cancelPhoneChange()">
                                        <i class="fas fa-times"></i> Cancel
                                    </button>
                                </div>
                                <div id="phoneOtpForm" style="display: none;">
                                    <div class="mb-2">
                                        <input type="text" class="form-control" id="phoneOtp" placeholder="Enter 6-digit OTP" maxlength="6">
                                        <small class="text-muted">OTP sent to <span id="phoneSentTo"></span></small>
                                    </div>
                                    <button type="button" class="btn btn-success btn-sm" onclick="verifyPhoneOtp()" id="verifyPhoneBtn">
                                        <i class="fas fa-check"></i> Verify
                                    </button>
                                </div>
                            </div>
                            <small class="text-muted">Change phone with OTP verification</small>
                        </div>

                        <div class="col-md-6">
                            @php
                                $isBloodGroupApproved = $update && isset($update->approved_fields['blood_group']);
                                $isBloodGroupRejected = $update && isset($update->rejected_fields['blood_group']);
                                $isBloodGroupPending = $update && isset($update->pending_changes['blood_group']) && !$isBloodGroupApproved && !$isBloodGroupRejected;
                                
                                // IMPORTANT: Always show current athlete value in form
                                // Only show pending value in the status display
                                $displayBloodGroup = $athlete->blood_group;
                                $pendingBloodGroup = $isBloodGroupPending ? $update->pending_changes['blood_group']['new'] : null;
                            @endphp
                            <label class="form-label fw-semibold">Blood Group</label>
                            <select class="form-select @error('blood_group') is-invalid @enderror" name="blood_group">
                                <option value="">Select Blood Group</option>
                                <option value="A+" {{ old('blood_group', $displayBloodGroup) == 'A+' ? 'selected' : '' }}>A+</option>
                                <option value="A-" {{ old('blood_group', $displayBloodGroup) == 'A-' ? 'selected' : '' }}>A-</option>
                                <option value="B+" {{ old('blood_group', $displayBloodGroup) == 'B+' ? 'selected' : '' }}>B+</option>
                                <option value="B-" {{ old('blood_group', $displayBloodGroup) == 'B-' ? 'selected' : '' }}>B-</option>
                                <option value="AB+" {{ old('blood_group', $displayBloodGroup) == 'AB+' ? 'selected' : '' }}>AB+</option>
                                <option value="AB-" {{ old('blood_group', $displayBloodGroup) == 'AB-' ? 'selected' : '' }}>AB-</option>
                                <option value="O+" {{ old('blood_group', $displayBloodGroup) == 'O+' ? 'selected' : '' }}>O+</option>
                                <option value="O-" {{ old('blood_group', $displayBloodGroup) == 'O-' ? 'selected' : '' }}>O-</option>
                            </select>
                            @if($isBloodGroupPending)
                                <div class="mt-1 p-2 rounded" style="background-color: #fef3c7; border: 1px solid #fbbf24;">
                                    <small class="d-block" style="color: #92400e;"><strong>Current:</strong> {{ $athlete->blood_group ?: 'Not set' }}</small>
                                    <small class="text-warning d-block"><strong>Pending:</strong> {{ $pendingBloodGroup }}</small>
                                </div>
                            @endif
                            @if($isBloodGroupApproved)
                                <small class="text-success"><i class="fas fa-check me-1"></i>Recently Approved ✓</small>
                            @elseif($isBloodGroupRejected)
                                <small class="text-danger"><i class="fas fa-times me-1"></i>Rejected ✗</small>
                                @if(isset($update->rejected_fields['blood_group']['reason']))
                                    <small class="text-danger d-block">Reason: {{ $update->rejected_fields['blood_group']['reason'] }}</small>
                                @endif
                            @elseif($isBloodGroupPending)
                                <small class="text-warning"><i class="fas fa-clock me-1"></i>Pending approval ⏰</small>
                            @endif
                            @error('blood_group')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Father's Name @if(!empty($aadhaarData['care_of']))<span class="text-muted">(From KYC)</span>@endif</label>
                            @if(!empty($aadhaarData['care_of']))
                                <input type="text" class="form-control" value="{{ $aadhaarData['care_of'] }}" readonly>
                                <small class="text-info"><i class="fas fa-lock me-1"></i>Father's name from Aadhaar verification cannot be changed</small>
                            @else
                                @php
                                    $isFatherNameApproved = $update && isset($update->approved_fields['father_name']);
                                    $isFatherNameRejected = $update && isset($update->rejected_fields['father_name']);
                                    $isFatherNamePending = $update && isset($update->pending_changes['father_name']) && !$isFatherNameApproved && !$isFatherNameRejected;
                                    
                                    // Always show current athlete value in form
                                    $displayFatherName = $athlete->father_name;
                                    $pendingFatherName = $isFatherNamePending ? $update->pending_changes['father_name']['new'] : null;
                                @endphp
                                <input type="text" class="form-control @error('father_name') is-invalid @enderror" 
                                       name="father_name" value="{{ old('father_name', $displayFatherName) }}" 
                                       placeholder="Enter father's name">
                            @endif
                            @if(empty($aadhaarData['care_of']))
                                @if($update && isset($update->pending_changes['father_name']))
                                    <div class="mt-1 p-2 rounded" style="background-color: #fef3c7; border: 1px solid #fbbf24;">
                                        <small class="d-block" style="color: #92400e;"><strong>Current:</strong> {{ $athlete->father_name ?: 'Not set' }}</small>
                                        <small class="text-warning d-block"><strong>Pending:</strong> {{ $update->pending_changes['father_name']['new'] }}</small>
                                    </div>
                                @endif
                                @if($isFatherNameApproved)
                                    <small class="text-success"><i class="fas fa-check me-1"></i>Approved ✓</small>
                                @elseif($isFatherNameRejected)
                                    <small class="text-danger"><i class="fas fa-times me-1"></i>Rejected ✗</small>
                                    @if(isset($update->rejected_fields['father_name']['reason']))
                                        <small class="text-danger d-block">Reason: {{ $update->rejected_fields['father_name']['reason'] }}</small>
                                    @endif
                                @elseif($isFatherNamePending)
                                    <small class="text-warning"><i class="fas fa-clock me-1"></i>Pending approval ⏰</small>
                                @endif
                                @error('father_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>

                        <div class="col-12">
                            @php
                                $isBioApproved = $update && isset($update->approved_fields['bio']);
                                $isBioRejected = $update && isset($update->rejected_fields['bio']);
                                $isBioPending = $update && isset($update->pending_changes['bio']) && !$isBioApproved && !$isBioRejected;
                                
                                // Always show current athlete value in form
                                $displayBio = $athlete->bio;
                                $pendingBio = $isBioPending ? $update->pending_changes['bio']['new'] : null;
                            @endphp
                            <label class="form-label fw-semibold">Bio</label>
                            <textarea class="form-control @error('bio') is-invalid @enderror" 
                                      name="bio" rows="4" 
                                      placeholder="Tell us about yourself, your sports journey, achievements, goals, and what motivates you... (Max 500 characters)">{{ old('bio', $displayBio) }}</textarea>
                            @if($isBioPending)
                                <div class="mt-1 p-2 rounded" style="background-color: #fef3c7; border: 1px solid #fbbf24;">
                                    <small class="d-block" style="color: #92400e;"><strong>Current:</strong> {{ Str::limit($athlete->bio, 100) ?: 'Not set' }}</small>
                                    <small class="text-warning d-block"><strong>Pending:</strong> {{ Str::limit($pendingBio, 100) }}</small>
                                </div>
                            @endif
                            @if($isBioApproved)
                                <small class="text-success d-block"><i class="fas fa-check me-1"></i>Recently Approved ✓</small>
                            @elseif($isBioRejected)
                                <small class="text-danger d-block"><i class="fas fa-times me-1"></i>Rejected ✗</small>
                                @if(isset($update->rejected_fields['bio']['reason']))
                                    <small class="text-danger d-block">Reason: {{ $update->rejected_fields['bio']['reason'] }}</small>
                                @endif
                            @elseif($isBioPending)
                                <small class="text-warning d-block"><i class="fas fa-clock me-1"></i>Pending approval ⏰</small>
                            @endif
                            @error('bio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Maximum 500 characters</small>
                        </div>

                        <!-- Physical Measurements -->
                        <div class="col-12">
                            <h6 class="fw-bold text-primary mt-3 mb-3"><i class="fas fa-ruler me-2"></i>Physical Measurements</h6>
                        </div>
                        
                        <div class="col-md-6">
                            @php
                                $isHeightApproved = $update && isset($update->approved_fields['height']);
                                $isHeightRejected = $update && isset($update->rejected_fields['height']);
                                $isHeightPending = $update && isset($update->pending_changes['height']) && !$isHeightApproved && !$isHeightRejected;
                                
                                // Always show current athlete value in form
                                $displayHeight = $athlete->height;
                                $pendingHeight = $isHeightPending ? $update->pending_changes['height']['new'] : null;
                            @endphp
                            <label class="form-label fw-semibold">Height (cm)</label>
                            <input type="number" class="form-control @error('height') is-invalid @enderror" 
                                   name="height" value="{{ old('height', $displayHeight) }}" 
                                   placeholder="e.g., 170.5" step="0.01" min="0" max="300">
                            @if($isHeightPending)
                                <div class="mt-1 p-2 rounded" style="background-color: #fef3c7; border: 1px solid #fbbf24;">
                                    <small class="d-block" style="color: #92400e;"><strong>Current:</strong> {{ $athlete->height ?: 'Not set' }} cm</small>
                                    <small class="text-warning d-block"><strong>Pending:</strong> {{ $pendingHeight }} cm</small>
                                </div>
                            @endif
                            @if($isHeightApproved)
                                <small class="text-success d-block"><i class="fas fa-check me-1"></i>Recently Approved ✓</small>
                            @elseif($isHeightRejected)
                                <small class="text-danger d-block"><i class="fas fa-times me-1"></i>Rejected ✗</small>
                                @if(isset($update->rejected_fields['height']['reason']))
                                    <small class="text-danger d-block">Reason: {{ $update->rejected_fields['height']['reason'] }}</small>
                                @endif
                            @elseif($isHeightPending)
                                <small class="text-warning d-block"><i class="fas fa-clock me-1"></i>Pending approval ⏰</small>
                            @endif
                            @error('height')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            @php
                                $isWeightApproved = $update && isset($update->approved_fields['weight']);
                                $isWeightRejected = $update && isset($update->rejected_fields['weight']);
                                $isWeightPending = $update && isset($update->pending_changes['weight']) && !$isWeightApproved && !$isWeightRejected;
                                
                                // Always show current athlete value in form
                                $displayWeight = $athlete->weight;
                                $pendingWeight = $isWeightPending ? $update->pending_changes['weight']['new'] : null;
                            @endphp
                            <label class="form-label fw-semibold">Weight (kg)</label>
                            <input type="number" class="form-control @error('weight') is-invalid @enderror" 
                                   name="weight" value="{{ old('weight', $displayWeight) }}" 
                                   placeholder="e.g., 65.5" step="0.01" min="0" max="500">
                            @if($isWeightPending)
                                <div class="mt-1 p-2 rounded" style="background-color: #fef3c7; border: 1px solid #fbbf24;">
                                    <small class="d-block" style="color: #92400e;"><strong>Current:</strong> {{ $athlete->weight ?: 'Not set' }} kg</small>
                                    <small class="text-warning d-block"><strong>Pending:</strong> {{ $pendingWeight }} kg</small>
                                </div>
                            @endif
                            @if($isWeightApproved)
                                <small class="text-success d-block"><i class="fas fa-check me-1"></i>Recently Approved ✓</small>
                            @elseif($isWeightRejected)
                                <small class="text-danger d-block"><i class="fas fa-times me-1"></i>Rejected ✗</small>
                                @if(isset($update->rejected_fields['weight']['reason']))
                                    <small class="text-danger d-block">Reason: {{ $update->rejected_fields['weight']['reason'] }}</small>
                                @endif
                            @elseif($isWeightPending)
                                <small class="text-warning d-block"><i class="fas fa-clock me-1"></i>Pending approval ⏰</small>
                            @endif
                            @error('weight')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Academy & Coach Details -->
                        <div class="col-12">
                            <h6 class="fw-bold text-primary mt-3 mb-3"><i class="fas fa-school me-2"></i>Academy & Coach Details</h6>
                        </div>

                        <div class="col-md-6">
                            @php
                                $isAcademyApproved = $update && isset($update->approved_fields['academy_id']);
                                $isAcademyRejected = $update && isset($update->rejected_fields['academy_id']);
                                $isAcademyPending = $update && isset($update->pending_changes['academy_id']) && !$isAcademyApproved && !$isAcademyRejected;
                                
                                $displayAcademyId = $athlete->academy_id;
                                $pendingAcademyId = $isAcademyPending ? $update->pending_changes['academy_id']['new'] : null;
                            @endphp
                            <label class="form-label fw-semibold">Academy</label>
                            <select class="form-select @error('academy_id') is-invalid @enderror" name="academy_id">
                                <option value="">Select Academy</option>
                                @if(isset($academies))
                                    @foreach($academies as $academy)
                                        <option value="{{ $academy->id }}" {{ old('academy_id', $displayAcademyId) == $academy->id ? 'selected' : '' }}>
                                            {{ $academy->name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                            @if($isAcademyPending)
                                <div class="mt-1 p-2 rounded" style="background-color: #fef3c7; border: 1px solid #fbbf24;">
                                    @php
                                        $currentAcademy = $athlete->academy_id ? \App\Models\Academy::find($athlete->academy_id) : null;
                                        $pendingAcademy = $pendingAcademyId ? \App\Models\Academy::find($pendingAcademyId) : null;
                                    @endphp
                                    <small class="d-block" style="color: #92400e;"><strong>Current:</strong> {{ $currentAcademy ? $currentAcademy->name : 'Not set' }}</small>
                                    <small class="text-warning d-block"><strong>Pending:</strong> {{ $pendingAcademy ? $pendingAcademy->name : 'Not set' }}</small>
                                </div>
                            @endif
                            @if($isAcademyApproved)
                                <small class="text-success d-block"><i class="fas fa-check me-1"></i>Recently Approved ✓</small>
                            @elseif($isAcademyRejected)
                                <small class="text-danger d-block"><i class="fas fa-times me-1"></i>Rejected ✗</small>
                                @if(isset($update->rejected_fields['academy_id']['reason']))
                                    <small class="text-danger d-block">Reason: {{ $update->rejected_fields['academy_id']['reason'] }}</small>
                                @endif
                            @elseif($isAcademyPending)
                                <small class="text-warning d-block"><i class="fas fa-clock me-1"></i>Pending approval ⏰</small>
                            @endif
                            @error('academy_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            @php
                                $isCoachApproved = $update && isset($update->approved_fields['coach_id']);
                                $isCoachRejected = $update && isset($update->rejected_fields['coach_id']);
                                $isCoachPending = $update && isset($update->pending_changes['coach_id']) && !$isCoachApproved && !$isCoachRejected;
                                
                                $displayCoachId = $athlete->coach_id;
                                $pendingCoachId = $isCoachPending ? $update->pending_changes['coach_id']['new'] : null;
                            @endphp
                            <label class="form-label fw-semibold">Coach</label>
                            <select class="form-select @error('coach_id') is-invalid @enderror" name="coach_id">
                                <option value="">Select Coach</option>
                                @if(isset($coaches))
                                    @foreach($coaches as $coach)
                                        <option value="{{ $coach->id }}" {{ old('coach_id', $displayCoachId) == $coach->id ? 'selected' : '' }}>
                                            {{ $coach->name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                            @if($isCoachPending)
                                <div class="mt-1 p-2 rounded" style="background-color: #fef3c7; border: 1px solid #fbbf24;">
                                    @php
                                        $currentCoach = $athlete->coach_id ? \App\Models\Athlete::find($athlete->coach_id) : null;
                                        $pendingCoach = $pendingCoachId ? \App\Models\Athlete::find($pendingCoachId) : null;
                                    @endphp
                                    <small class="d-block" style="color: #92400e;"><strong>Current:</strong> {{ $currentCoach ? $currentCoach->name : 'Not set' }}</small>
                                    <small class="text-warning d-block"><strong>Pending:</strong> {{ $pendingCoach ? $pendingCoach->name : 'Not set' }}</small>
                                </div>
                            @endif
                            @if($isCoachApproved)
                                <small class="text-success d-block"><i class="fas fa-check me-1"></i>Recently Approved ✓</small>
                            @elseif($isCoachRejected)
                                <small class="text-danger d-block"><i class="fas fa-times me-1"></i>Rejected ✗</small>
                                @if(isset($update->rejected_fields['coach_id']['reason']))
                                    <small class="text-danger d-block">Reason: {{ $update->rejected_fields['coach_id']['reason'] }}</small>
                                @endif
                            @elseif($isCoachPending)
                                <small class="text-warning d-block"><i class="fas fa-clock me-1"></i>Pending approval ⏰</small>
                            @endif
                            @error('coach_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Education Details -->
                        <div class="col-12">
                            <h6 class="fw-bold text-primary mt-3 mb-3"><i class="fas fa-graduation-cap me-2"></i>Education Details</h6>
                        </div>

                        <div class="col-12">
                            @php
                                $isEducationApproved = $update && isset($update->approved_fields['education']);
                                $isEducationRejected = $update && isset($update->rejected_fields['education']);
                                $isEducationPending = $update && isset($update->pending_changes['education']) && !$isEducationApproved && !$isEducationRejected;
                                
                                // Always show current athlete value in form
                                $displayEducation = $athlete->education ?? [];
                                $pendingEducation = $isEducationPending ? $update->pending_changes['education']['new'] : null;
                            @endphp
                            <label class="form-label fw-semibold">Education Qualifications</label>
                            <div id="educationContainer">
                                @php
                                    $educations = old('education', $displayEducation);
                                    if (empty($educations)) $educations = [[]];
                                @endphp
                                @foreach($educations as $index => $education)
                                <div class="education-item border rounded p-3 mb-2" data-index="{{ $index }}">
                                    <div class="row g-2">
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" name="education[{{ $index }}][degree]" 
                                                   value="{{ $education['degree'] ?? '' }}" placeholder="e.g., 10th, 12th, B.A., M.Sc.">
                                        </div>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" name="education[{{ $index }}][institution]" 
                                                   value="{{ $education['institution'] ?? '' }}" placeholder="e.g., ABC High School, XYZ College">
                                        </div>
                                        <div class="col-md-3">
                                            <input type="text" class="form-control" name="education[{{ $index }}][year]" 
                                                   value="{{ $education['year'] ?? '' }}" placeholder="e.g., 2020">
                                        </div>
                                        <div class="col-md-1">
                                            <button type="button" class="btn btn-outline-danger btn-sm remove-education" {{ $index == 0 ? 'style=display:none;' : '' }}>
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn-outline-primary btn-sm" id="addEducation">
                                <i class="fas fa-plus me-1"></i>Add Education
                            </button>
                            @if($isEducationPending)
                                <div class="mt-2 p-2 rounded" style="background-color: #fef3c7; border: 1px solid #fbbf24;">
                                    <small class="d-block" style="color: #92400e;"><strong>Current:</strong> 
                                        @if(empty($athlete->education))
                                            Not set
                                        @else
                                            {{ count($athlete->education) }} education record(s)
                                        @endif
                                    </small>
                                    <small class="text-warning d-block"><strong>Pending:</strong> {{ count($pendingEducation) }} education record(s)</small>
                                </div>
                            @endif
                            @if($isEducationApproved)
                                <small class="text-success d-block mt-1"><i class="fas fa-check me-1"></i>Recently Approved ✓</small>
                            @elseif($isEducationRejected)
                                <small class="text-danger d-block mt-1"><i class="fas fa-times me-1"></i>Rejected ✗</small>
                                @if(isset($update->rejected_fields['education']['reason']))
                                    <small class="text-danger d-block">Reason: {{ $update->rejected_fields['education']['reason'] }}</small>
                                @endif
                            @elseif($isEducationPending)
                                <small class="text-warning d-block mt-1"><i class="fas fa-clock me-1"></i>Pending approval ⏰</small>
                            @endif
                        </div>

                        <!-- Languages -->
                        <div class="col-12">
                            <h6 class="fw-bold text-primary mt-3 mb-3"><i class="fas fa-language me-2"></i>Languages</h6>
                        </div>

                        <div class="col-12">
                            @php
                                $isLanguagesApproved = $update && isset($update->approved_fields['languages']);
                                $isLanguagesRejected = $update && isset($update->rejected_fields['languages']);
                                $isLanguagesPending = $update && isset($update->pending_changes['languages']) && !$isLanguagesApproved && !$isLanguagesRejected;
                                
                                // Always show current athlete value in form
                                $displayLanguages = $athlete->languages ?? [];
                                $pendingLanguages = $isLanguagesPending ? $update->pending_changes['languages']['new'] : null;
                            @endphp
                            <label class="form-label fw-semibold">Known Languages</label>
                            <div id="languagesContainer">
                                @php
                                    $languages = old('languages', $displayLanguages);
                                    if (empty($languages)) $languages = [[]];
                                @endphp
                                @foreach($languages as $index => $language)
                                <div class="language-item border rounded p-3 mb-2" data-index="{{ $index }}">
                                    <div class="row g-2">
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" name="languages[{{ $index }}][name]" 
                                                   value="{{ $language['name'] ?? '' }}" placeholder="e.g., Hindi, English, Bhojpuri">
                                        </div>
                                        <div class="col-md-3">
                                            <select class="form-select" name="languages[{{ $index }}][proficiency]">
                                                <option value="">Select Proficiency</option>
                                                <option value="basic" {{ ($language['proficiency'] ?? '') == 'basic' ? 'selected' : '' }}>Basic</option>
                                                <option value="intermediate" {{ ($language['proficiency'] ?? '') == 'intermediate' ? 'selected' : '' }}>Intermediate</option>
                                                <option value="advanced" {{ ($language['proficiency'] ?? '') == 'advanced' ? 'selected' : '' }}>Advanced</option>
                                                <option value="native" {{ ($language['proficiency'] ?? '') == 'native' ? 'selected' : '' }}>Native</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="languages[{{ $index }}][can_read]" 
                                                       value="1" {{ ($language['can_read'] ?? false) ? 'checked' : '' }}>
                                                <label class="form-check-label">Read</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="languages[{{ $index }}][can_write]" 
                                                       value="1" {{ ($language['can_write'] ?? false) ? 'checked' : '' }}>
                                                <label class="form-check-label">Write</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="languages[{{ $index }}][can_speak]" 
                                                       value="1" {{ ($language['can_speak'] ?? false) ? 'checked' : '' }}>
                                                <label class="form-check-label">Speak</label>
                                            </div>
                                        </div>
                                        <div class="col-md-1">
                                            <button type="button" class="btn btn-outline-danger btn-sm remove-language" {{ $index == 0 ? 'style=display:none;' : '' }}>
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn-outline-primary btn-sm" id="addLanguage">
                                <i class="fas fa-plus me-1"></i>Add Language
                            </button>
                            @if($isLanguagesPending)
                                <div class="mt-2 p-2 rounded" style="background-color: #fef3c7; border: 1px solid #fbbf24;">
                                    <small class="d-block" style="color: #92400e;"><strong>Current:</strong> 
                                        @if(empty($athlete->languages))
                                            Not set
                                        @else
                                            {{ count($athlete->languages) }} language(s)
                                        @endif
                                    </small>
                                    <small class="text-warning d-block"><strong>Pending:</strong> {{ count($pendingLanguages) }} language(s)</small>
                                </div>
                            @endif
                            @if($isLanguagesApproved)
                                <small class="text-success d-block mt-1"><i class="fas fa-check me-1"></i>Recently Approved ✓</small>
                            @elseif($isLanguagesRejected)
                                <small class="text-danger d-block mt-1"><i class="fas fa-times me-1"></i>Rejected ✗</small>
                                @if(isset($update->rejected_fields['languages']['reason']))
                                    <small class="text-danger d-block">Reason: {{ $update->rejected_fields['languages']['reason'] }}</small>
                                @endif
                            @elseif($isLanguagesPending)
                                <small class="text-warning d-block mt-1"><i class="fas fa-clock me-1"></i>Pending approval ⏰</small>
                            @endif
                        </div>

                        <!-- Achievements -->
                        <div class="col-12">
                            <h6 class="fw-bold text-primary mt-3 mb-3"><i class="fas fa-trophy me-2"></i>Achievements</h6>
                        </div>

                        <div class="col-12">
                            @php
                                $isAchievementsApproved = $update && isset($update->approved_fields['achievements']);
                                $isAchievementsRejected = $update && isset($update->rejected_fields['achievements']);
                                $isAchievementsPending = $update && isset($update->pending_changes['achievements']) && !$isAchievementsApproved && !$isAchievementsRejected;
                                
                                // Always show current athlete value in form
                                $displayAchievements = $athlete->achievements ?? [];
                                $pendingAchievements = $isAchievementsPending ? $update->pending_changes['achievements']['new'] : null;
                            @endphp
                            <label class="form-label fw-semibold">Sports Achievements</label>
                            <div id="achievementsContainer">
                                @php
                                    $achievements = old('achievements', $displayAchievements);
                                    if (empty($achievements)) $achievements = [[]];
                                @endphp
                                @foreach($achievements as $index => $achievement)
                                <div class="achievement-item border rounded p-3 mb-2" data-index="{{ $index }}">
                                    <div class="row g-2">
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" name="achievements[{{ $index }}][title]" 
                                                   value="{{ $achievement['title'] ?? '' }}" placeholder="e.g., Gold Medal in 100m Sprint">
                                        </div>
                                        <div class="col-md-3">
                                            <select class="form-select" name="achievements[{{ $index }}][event]">
                                                <option value="">Select Event</option>
                                                @if(isset($events))
                                                    @foreach($events as $event)
                                                        <optgroup label="{{ $event->sport }} - {{ $event->tournament_name }}">
                                                            @if(is_array($event->events))
                                                                @foreach($event->events as $eventName)
                                                                    <option value="{{ $eventName }}" {{ ($achievement['event'] ?? '') == $eventName ? 'selected' : '' }}>
                                                                        {{ $eventName }}
                                                                    </option>
                                                                @endforeach
                                                            @endif
                                                        </optgroup>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <input type="text" class="form-control" name="achievements[{{ $index }}][position]" 
                                                   value="{{ $achievement['position'] ?? '' }}" placeholder="e.g., 1st">
                                        </div>
                                        <div class="col-md-2">
                                            <input type="text" class="form-control" name="achievements[{{ $index }}][year]" 
                                                   value="{{ $achievement['year'] ?? '' }}" placeholder="e.g., 2024">
                                        </div>
                                        <div class="col-md-1">
                                            <button type="button" class="btn btn-outline-danger btn-sm remove-achievement" {{ $index == 0 ? 'style=display:none;' : '' }}>
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn-outline-primary btn-sm" id="addAchievement">
                                <i class="fas fa-plus me-1"></i>Add Achievement
                            </button>
                            @if($isAchievementsPending)
                                <div class="mt-2 p-2 rounded" style="background-color: #fef3c7; border: 1px solid #fbbf24;">
                                    <small class="d-block" style="color: #92400e;"><strong>Current:</strong> 
                                        @if(empty($athlete->achievements))
                                            Not set
                                        @else
                                            {{ count($athlete->achievements) }} achievement(s)
                                        @endif
                                    </small>
                                    <small class="text-warning d-block"><strong>Pending:</strong> {{ count($pendingAchievements) }} achievement(s)</small>
                                </div>
                            @endif
                            @if($isAchievementsApproved)
                                <small class="text-success d-block mt-1"><i class="fas fa-check me-1"></i>Recently Approved ✓</small>
                            @elseif($isAchievementsRejected)
                                <small class="text-danger d-block mt-1"><i class="fas fa-times me-1"></i>Rejected ✗</small>
                                @if(isset($update->rejected_fields['achievements']['reason']))
                                    <small class="text-danger d-block">Reason: {{ $update->rejected_fields['achievements']['reason'] }}</small>
                                @endif
                            @elseif($isAchievementsPending)
                                <small class="text-warning d-block mt-1"><i class="fas fa-clock me-1"></i>Pending approval ⏰</small>
                            @endif
                        </div>

                        <!-- Success Story -->
                        <div class="col-12">
                            <h6 class="fw-bold text-primary mt-3 mb-3"><i class="fas fa-star me-2"></i>Success Story</h6>
                        </div>

                        <div class="col-12">
                            @php
                                $isSuccessStoryApproved = $update && isset($update->approved_fields['success_story']);
                                $isSuccessStoryRejected = $update && isset($update->rejected_fields['success_story']);
                                $isSuccessStoryPending = $update && isset($update->pending_changes['success_story']) && !$isSuccessStoryApproved && !$isSuccessStoryRejected;
                                
                                $displaySuccessStory = $athlete->success_story;
                            @endphp
                            <label class="form-label fw-semibold">Your Success Story</label>
                            <textarea class="form-control @error('success_story') is-invalid @enderror" 
                                      name="success_story" rows="4" 
                                      placeholder="Share your inspiring journey, challenges you overcame, memorable victories, and what drives you to excel in sports... (Max 1000 characters)">{{ old('success_story', $displaySuccessStory) }}</textarea>
                            @if($isSuccessStoryPending)
                                <div class="mt-1 p-2 rounded" style="background-color: #fef3c7; border: 1px solid #fbbf24;">
                                    <small class="d-block" style="color: #92400e;"><strong>Current:</strong> {{ Str::limit($athlete->success_story, 100) ?: 'Not set' }}</small>
                                    <small class="text-warning d-block"><strong>Pending:</strong> {{ Str::limit($update->pending_changes['success_story']['new'], 100) }}</small>
                                </div>
                            @endif
                            @if($isSuccessStoryApproved)
                                <small class="text-success d-block"><i class="fas fa-check me-1"></i>Recently Approved ✓</small>
                            @elseif($isSuccessStoryRejected)
                                <small class="text-danger d-block"><i class="fas fa-times me-1"></i>Rejected ✗</small>
                                @if(isset($update->rejected_fields['success_story']['reason']))
                                    <small class="text-danger d-block">Reason: {{ $update->rejected_fields['success_story']['reason'] }}</small>
                                @endif
                            @elseif($isSuccessStoryPending)
                                <small class="text-warning d-block"><i class="fas fa-clock me-1"></i>Pending approval ⏰</small>
                            @endif
                            @error('success_story')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Maximum 1000 characters</small>
                        </div>

                        <!-- Medical History -->
                        <div class="col-12">
                            <h6 class="fw-bold text-primary mt-3 mb-3"><i class="fas fa-heartbeat me-2"></i>Medical Information</h6>
                        </div>

                        <div class="col-12">
                            @php
                                $isMedicalApproved = $update && isset($update->approved_fields['medical_history']);
                                $isMedicalRejected = $update && isset($update->rejected_fields['medical_history']);
                                $isMedicalPending = $update && isset($update->pending_changes['medical_history']) && !$isMedicalApproved && !$isMedicalRejected;
                                
                                // Always show current athlete value in form
                                $displayMedical = $athlete->medical_history ?? [];
                                $pendingMedical = $isMedicalPending ? $update->pending_changes['medical_history']['new'] : null;
                            @endphp
                            <label class="form-label fw-semibold">Medical History</label>
                            <div id="medicalContainer">
                                @php
                                    $medicalHistory = old('medical_history', $displayMedical);
                                    if (empty($medicalHistory)) $medicalHistory = [[]];
                                @endphp
                                @foreach($medicalHistory as $index => $medical)
                                <div class="medical-item border rounded p-3 mb-2" data-index="{{ $index }}">
                                    <div class="row g-2">
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" name="medical_history[{{ $index }}][condition]" 
                                                   value="{{ $medical['condition'] ?? '' }}" placeholder="e.g., Asthma, Diabetes, Injury">
                                        </div>
                                        <div class="col-md-3">
                                            <input type="text" class="form-control" name="medical_history[{{ $index }}][year]" 
                                                   value="{{ $medical['year'] ?? '' }}" placeholder="e.g., 2020">
                                        </div>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" name="medical_history[{{ $index }}][notes]" 
                                                   value="{{ $medical['notes'] ?? '' }}" placeholder="Treatment details or current status">
                                        </div>
                                        <div class="col-md-1">
                                            <button type="button" class="btn btn-outline-danger btn-sm remove-medical" {{ $index == 0 ? 'style=display:none;' : '' }}>
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn-outline-primary btn-sm" id="addMedical">
                                <i class="fas fa-plus me-1"></i>Add Medical History
                            </button>
                            @if($isMedicalPending)
                                <div class="mt-2 p-2 rounded" style="background-color: #fef3c7; border: 1px solid #fbbf24;">
                                    <small class="d-block" style="color: #92400e;"><strong>Current:</strong> 
                                        @if(empty($athlete->medical_history))
                                            Not set
                                        @else
                                            {{ count($athlete->medical_history) }} medical record(s)
                                        @endif
                                    </small>
                                    <small class="text-warning d-block"><strong>Pending:</strong> {{ count($pendingMedical) }} medical record(s)</small>
                                </div>
                            @endif
                            @if($isMedicalApproved)
                                <small class="text-success d-block mt-1"><i class="fas fa-check me-1"></i>Recently Approved ✓</small>
                            @elseif($isMedicalRejected)
                                <small class="text-danger d-block mt-1"><i class="fas fa-times me-1"></i>Rejected ✗</small>
                                @if(isset($update->rejected_fields['medical_history']['reason']))
                                    <small class="text-danger d-block">Reason: {{ $update->rejected_fields['medical_history']['reason'] }}</small>
                                @endif
                            @elseif($isMedicalPending)
                                <small class="text-warning d-block mt-1"><i class="fas fa-clock me-1"></i>Pending approval ⏰</small>
                            @endif
                        </div>

                        <!-- Kit Details -->
                        <div class="col-12">
                            <h6 class="fw-bold text-primary mt-3 mb-3"><i class="fas fa-tshirt me-2"></i>Kit & Equipment Details</h6>
                        </div>

                        <div class="col-12">
                            @php
                                $isKitApproved = $update && isset($update->approved_fields['kit_details']);
                                $isKitRejected = $update && isset($update->rejected_fields['kit_details']);
                                $isKitPending = $update && isset($update->pending_changes['kit_details']) && !$isKitApproved && !$isKitRejected;
                                
                                // Always show current athlete value in form
                                $displayKit = $athlete->kit_details ?? [];
                                $pendingKit = $isKitPending ? $update->pending_changes['kit_details']['new'] : null;
                            @endphp
                            <label class="form-label fw-semibold">Kit & Equipment</label>
                            <div id="kitContainer">
                                @php
                                    $kitDetails = old('kit_details', $displayKit);
                                    if (empty($kitDetails)) $kitDetails = [[]];
                                @endphp
                                @foreach($kitDetails as $index => $kit)
                                <div class="kit-item border rounded p-3 mb-2" data-index="{{ $index }}">
                                    <div class="row g-2">
                                        <div class="col-md-3">
                                            <input type="text" class="form-control" name="kit_details[{{ $index }}][item]" 
                                                   value="{{ $kit['item'] ?? '' }}" placeholder="e.g., Jersey, Shoes, Gloves">
                                        </div>
                                        <div class="col-md-2">
                                            <input type="text" class="form-control" name="kit_details[{{ $index }}][size]" 
                                                   value="{{ $kit['size'] ?? '' }}" placeholder="e.g., M, L, 42">
                                        </div>
                                        <div class="col-md-2">
                                            <input type="text" class="form-control" name="kit_details[{{ $index }}][brand]" 
                                                   value="{{ $kit['brand'] ?? '' }}" placeholder="e.g., Nike, Adidas">
                                        </div>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" name="kit_details[{{ $index }}][notes]" 
                                                   value="{{ $kit['notes'] ?? '' }}" placeholder="Color, condition, or other details">
                                        </div>
                                        <div class="col-md-1">
                                            <button type="button" class="btn btn-outline-danger btn-sm remove-kit" {{ $index == 0 ? 'style=display:none;' : '' }}>
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn-outline-primary btn-sm" id="addKit">
                                <i class="fas fa-plus me-1"></i>Add Kit Item
                            </button>
                            @if($isKitPending)
                                <div class="mt-2 p-2 rounded" style="background-color: #fef3c7; border: 1px solid #fbbf24;">
                                    <small class="d-block" style="color: #92400e;"><strong>Current:</strong> 
                                        @if(empty($athlete->kit_details))
                                            Not set
                                        @else
                                            {{ count($athlete->kit_details) }} kit item(s)
                                        @endif
                                    </small>
                                    <small class="text-warning d-block"><strong>Pending:</strong> {{ count($pendingKit) }} kit item(s)</small>
                                </div>
                            @endif
                            @if($isKitApproved)
                                <small class="text-success d-block mt-1"><i class="fas fa-check me-1"></i>Recently Approved ✓</small>
                            @elseif($isKitRejected)
                                <small class="text-danger d-block mt-1"><i class="fas fa-times me-1"></i>Rejected ✗</small>
                                @if(isset($update->rejected_fields['kit_details']['reason']))
                                    <small class="text-danger d-block">Reason: {{ $update->rejected_fields['kit_details']['reason'] }}</small>
                                @endif
                            @elseif($isKitPending)
                                <small class="text-warning d-block mt-1"><i class="fas fa-clock me-1"></i>Pending approval ⏰</small>
                            @endif
                        </div>

                        <!-- Bank Information -->
                        <div class="col-12">
                            <h6 class="fw-bold text-primary mt-3 mb-3"><i class="fas fa-university me-2"></i>Bank Information</h6>
                        </div>

                        <div class="col-md-6">
                            @php
                                $isBankApproved = $update && isset($update->approved_fields['bank_info']);
                                $isBankRejected = $update && isset($update->rejected_fields['bank_info']);
                                $isBankPending = $update && isset($update->pending_changes['bank_info']) && !$isBankApproved && !$isBankRejected;
                                
                                $displayBankInfo = $athlete->bank_info ?? [];
                            @endphp
                            <label class="form-label fw-semibold">Account Holder Name</label>
                            <input type="text" class="form-control @error('bank_info.account_holder') is-invalid @enderror" 
                                   name="bank_info[account_holder]" value="{{ old('bank_info.account_holder', $displayBankInfo['account_holder'] ?? '') }}" 
                                   placeholder="Full name as per bank account">
                            @error('bank_info.account_holder')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Account Number</label>
                            <input type="text" class="form-control @error('bank_info.account_number') is-invalid @enderror" 
                                   name="bank_info[account_number]" value="{{ old('bank_info.account_number', $displayBankInfo['account_number'] ?? '') }}" 
                                   placeholder="e.g., 1234567890123456">
                            @error('bank_info.account_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">IFSC Code</label>
                            <input type="text" class="form-control @error('bank_info.ifsc_code') is-invalid @enderror" 
                                   name="bank_info[ifsc_code]" value="{{ old('bank_info.ifsc_code', $displayBankInfo['ifsc_code'] ?? '') }}" 
                                   placeholder="e.g., SBIN0001234">
                            @error('bank_info.ifsc_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Bank Name</label>
                            <input type="text" class="form-control @error('bank_info.bank_name') is-invalid @enderror" 
                                   name="bank_info[bank_name]" value="{{ old('bank_info.bank_name', $displayBankInfo['bank_name'] ?? '') }}" 
                                   placeholder="e.g., State Bank of India">
                            @error('bank_info.bank_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        @if($isBankPending || $isBankApproved || $isBankRejected)
                        <div class="col-12">
                            @if($isBankPending)
                                <div class="mt-1 p-2 rounded" style="background-color: #fef3c7; border: 1px solid #fbbf24;">
                                    <small class="d-block" style="color: #92400e;"><strong>Current:</strong> 
                                        @if(empty($athlete->bank_info))
                                            Not set
                                        @else
                                            Bank details provided
                                        @endif
                                    </small>
                                    <small class="text-warning d-block"><strong>Pending:</strong> Updated bank details</small>
                                </div>
                            @endif
                            @if($isBankApproved)
                                <small class="text-success d-block"><i class="fas fa-check me-1"></i>Recently Approved ✓</small>
                            @elseif($isBankRejected)
                                <small class="text-danger d-block"><i class="fas fa-times me-1"></i>Rejected ✗</small>
                                @if(isset($update->rejected_fields['bank_info']['reason']))
                                    <small class="text-danger d-block">Reason: {{ $update->rejected_fields['bank_info']['reason'] }}</small>
                                @endif
                            @elseif($isBankPending)
                                <small class="text-warning d-block"><i class="fas fa-clock me-1"></i>Pending approval ⏰</small>
                            @endif
                        </div>
                        @endif
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary" {{ $athlete->is_suspended ? 'disabled' : '' }}>
                            <i class="fas fa-save me-2"></i>{{ $pendingUpdates->count() > 0 ? 'Update Changes' : 'Update Profile' }}
                        </button>
                        @if($athlete->is_suspended)
                            <small class="text-warning d-block mt-1">
                                <i class="fas fa-exclamation-triangle me-1"></i>Profile updates are disabled while your account is suspended.
                            </small>
                        @endif
                        @if($pendingUpdates->count() > 0)
                            <small class="text-info d-block mt-1">
                                <i class="fas fa-info-circle me-1"></i>You can update your profile anytime. Changes will be merged with pending requests.
                            </small>
                        @endif
                        <a href="{{ route('athlete.dashboard') }}" class="btn btn-outline-secondary ms-2">
                            <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Account Information -->
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>Account Information
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold text-muted">Member Since</label>
                    <div class="fw-bold text-primary">{{ $athlete->created_at->format('d M Y') }}</div>
                </div>

                @if($athlete->approved_at)
                <div class="mb-3">
                    <label class="form-label fw-semibold text-muted">Approved On</label>
                    <div class="fw-bold text-success">{{ $athlete->approved_at->format('d M Y') }}</div>
                </div>
                @endif

                @if($athlete->approver)
                <div class="mb-3">
                    <label class="form-label fw-semibold text-muted">Approved By</label>
                    <div class="fw-bold text-info">{{ $athlete->getApproverDisplayName() }}</div>
                </div>
                @endif

                <div class="mb-3">
                    <label class="form-label fw-semibold text-muted">Account Source</label>
                    <div class="fw-bold text-danger">
                        <i class="fab fa-google me-1"></i>Google OAuth
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold text-muted">Last Updated</label>
                    <div class="fw-bold text-warning">{{ $athlete->updated_at->format('d M Y, h:i A') }}</div>
                </div>

                <div class="alert alert-info">
                    <i class="fas fa-shield-alt me-2"></i>
                    <small>Your personal data is secure and protected according to privacy policies.</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
/* Profile Form Styling */
.card {
    background: white;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    margin-bottom: 20px;
}

.card-header {
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
    padding: 16px 20px;
    border-radius: 12px 12px 0 0;
}

.card-header h5 {
    color: var(--gov-dark);
    font-size: 16px;
    font-weight: 600;
    margin: 0;
}

.card-body {
    padding: 24px;
}

.form-label {
    color: var(--gov-dark);
    font-size: 13px;
    font-weight: 500;
    margin-bottom: 6px;
}

.form-control, .form-select {
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 8px 12px;
    font-size: 13px;
    color: var(--gov-dark);
    transition: all 0.2s ease;
}

.form-control:focus, .form-select:focus {
    border-color: var(--gov-primary);
    box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.1);
}

.form-control:read-only {
    background-color: #f8fafc;
    color: var(--gov-secondary);
}

.btn {
    border-radius: 8px;
    padding: 8px 16px;
    font-size: 13px;
    font-weight: 500;
    transition: all 0.2s ease;
}

.btn-primary {
    background: var(--gov-primary);
    border-color: var(--gov-primary);
    color: white;
}

.btn-primary:hover {
    background: #1e3a8a;
    border-color: #1e3a8a;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(30, 64, 175, 0.2);
}

.btn-outline-primary {
    border-color: var(--gov-primary);
    color: var(--gov-primary);
}

.btn-outline-primary:hover {
    background: var(--gov-primary);
    border-color: var(--gov-primary);
    color: white;
}

.btn-outline-secondary {
    border-color: #cbd5e1;
    color: var(--gov-secondary);
}

.btn-outline-secondary:hover {
    background: #f1f5f9;
    border-color: #94a3b8;
}

.btn-outline-danger {
    border-color: #dc2626;
    color: #dc2626;
}

.btn-outline-danger:hover {
    background: #dc2626;
    border-color: #dc2626;
    color: white;
}

.alert {
    border-radius: 8px;
    padding: 12px 16px;
    font-size: 13px;
    border: 1px solid;
}

.alert-warning {
    background: #fef3c7;
    border-color: #fbbf24;
    color: #92400e;
}

.alert-success {
    background: #d1fae5;
    border-color: #10b981;
    color: #065f46;
}

.alert-danger {
    background: #fee2e2;
    border-color: #ef4444;
    color: #991b1b;
}

.alert-info {
    background: #dbeafe;
    border-color: #3b82f6;
    color: #1e40af;
}

.badge {
    border-radius: 6px;
    padding: 4px 8px;
    font-size: 11px;
    font-weight: 500;
}

.text-info, .text-success, .text-danger, .text-warning, .text-muted {
    font-size: 12px;
}

.border {
    border: 1px solid #e2e8f0 !important;
}

.rounded {
    border-radius: 8px !important;
}

.profile-avatar {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid white;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.img-thumbnail {
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    padding: 4px;
}

/* Dynamic field containers */
.education-item, .language-item, .achievement-item, 
.medical-item, .kit-item {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 12px;
    margin-bottom: 8px;
}

/* Section headers */
h6.fw-bold {
    color: var(--gov-primary);
    font-size: 15px;
    font-weight: 600;
    margin-top: 20px;
    margin-bottom: 16px;
    padding-bottom: 8px;
    border-bottom: 2px solid #e2e8f0;
}
</style>
@endsection

@section('scripts')
<script>
// Photo preview functionality
document.getElementById('photoInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        if (file.size > 2048 * 1024) {
            alert('File size must be less than 2MB');
            e.target.value = '';
            document.getElementById('photoPreview').style.display = 'none';
            return;
        }
        
        const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
        if (!allowedTypes.includes(file.type)) {
            alert('Please select a valid image file (JPEG, PNG, JPG)');
            e.target.value = '';
            document.getElementById('photoPreview').style.display = 'none';
            return;
        }
        
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImage').src = e.target.result;
            document.getElementById('photoPreview').style.display = 'block';
        };
        reader.readAsDataURL(file);
    } else {
        document.getElementById('photoPreview').style.display = 'none';
    }
});

// Dynamic form field management
let educationIndex = {{ count(old('education', $athlete->education ?? [])) }};
let languageIndex = {{ count(old('languages', $athlete->languages ?? [])) }};
let achievementIndex = {{ count(old('achievements', $athlete->achievements ?? [])) }};
let medicalIndex = {{ count(old('medical_history', $athlete->medical_history ?? [])) }};
let kitIndex = {{ count(old('kit_details', $athlete->kit_details ?? [])) }};

// Academy-Coach Dynamic Filtering
document.addEventListener('DOMContentLoaded', function() {
    const academySelect = document.querySelector('select[name="academy_id"]');
    const coachSelect = document.querySelector('select[name="coach_id"]');
    
    if (academySelect && coachSelect) {
        academySelect.addEventListener('change', function() {
            const academyId = this.value;
            
            // Clear current coach options except the first one
            coachSelect.innerHTML = '<option value="">Select Coach</option>';
            
            if (academyId) {
                // Show loading state
                coachSelect.innerHTML = '<option value="">Loading coaches...</option>';
                coachSelect.disabled = true;
                
                // Fetch coaches for selected academy
                fetch(`{{ route('athlete.api.coaches-by-academy') }}?academy_id=${academyId}`)
                    .then(response => response.json())
                    .then(coaches => {
                        coachSelect.innerHTML = '<option value="">Select Coach</option>';
                        
                        coaches.forEach(coach => {
                            const option = document.createElement('option');
                            option.value = coach.id;
                            option.textContent = coach.name;
                            
                            // Maintain selected coach if it matches
                            if (coach.id == {{ old('coach_id', $athlete->coach_id) ?? 'null' }}) {
                                option.selected = true;
                            }
                            
                            coachSelect.appendChild(option);
                        });
                        
                        coachSelect.disabled = false;
                    })
                    .catch(error => {
                        console.error('Error fetching coaches:', error);
                        coachSelect.innerHTML = '<option value="">Error loading coaches</option>';
                        coachSelect.disabled = false;
                    });
            } else {
                coachSelect.disabled = false;
            }
        });
        
        // Trigger change event on page load if academy is already selected
        if (academySelect.value) {
            academySelect.dispatchEvent(new Event('change'));
        }
    }
});

// Education fields
document.getElementById('addEducation').addEventListener('click', function() {
    const container = document.getElementById('educationContainer');
    const newItem = document.createElement('div');
    newItem.className = 'education-item border rounded p-3 mb-2';
    newItem.setAttribute('data-index', educationIndex);
    newItem.innerHTML = `
        <div class="row g-2">
            <div class="col-md-4">
                <input type="text" class="form-control" name="education[${educationIndex}][degree]" placeholder="Degree/Qualification">
            </div>
            <div class="col-md-4">
                <input type="text" class="form-control" name="education[${educationIndex}][institution]" placeholder="Institution/School">
            </div>
            <div class="col-md-3">
                <input type="text" class="form-control" name="education[${educationIndex}][year]" placeholder="Year">
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-outline-danger btn-sm remove-education">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `;
    container.appendChild(newItem);
    educationIndex++;
});

// Language fields
document.getElementById('addLanguage').addEventListener('click', function() {
    const container = document.getElementById('languagesContainer');
    const newItem = document.createElement('div');
    newItem.className = 'language-item border rounded p-3 mb-2';
    newItem.setAttribute('data-index', languageIndex);
    newItem.innerHTML = `
        <div class="row g-2">
            <div class="col-md-4">
                <input type="text" class="form-control" name="languages[${languageIndex}][name]" placeholder="Language Name">
            </div>
            <div class="col-md-3">
                <select class="form-select" name="languages[${languageIndex}][proficiency]">
                    <option value="">Select Proficiency</option>
                    <option value="basic">Basic</option>
                    <option value="intermediate">Intermediate</option>
                    <option value="advanced">Advanced</option>
                    <option value="native">Native</option>
                </select>
            </div>
            <div class="col-md-4">
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="languages[${languageIndex}][can_read]" value="1">
                    <label class="form-check-label">Read</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="languages[${languageIndex}][can_write]" value="1">
                    <label class="form-check-label">Write</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="languages[${languageIndex}][can_speak]" value="1">
                    <label class="form-check-label">Speak</label>
                </div>
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-outline-danger btn-sm remove-language">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `;
    container.appendChild(newItem);
    languageIndex++;
});

// Achievement fields
document.getElementById('addAchievement').addEventListener('click', function() {
    const container = document.getElementById('achievementsContainer');
    const newItem = document.createElement('div');
    newItem.className = 'achievement-item border rounded p-3 mb-2';
    newItem.setAttribute('data-index', achievementIndex);
    newItem.innerHTML = `
        <div class="row g-2">
            <div class="col-md-4">
                <input type="text" class="form-control" name="achievements[${achievementIndex}][title]" placeholder="e.g., Gold Medal in 100m Sprint">
            </div>
            <div class="col-md-3">
                <select class="form-select" name="achievements[${achievementIndex}][event]">
                    <option value="">Select Event</option>
                    @if(isset($events))
                        @foreach($events as $event)
                            <optgroup label="{{ $event->sport }} - {{ $event->tournament_name }}">
                                @if(is_array($event->events))
                                    @foreach($event->events as $eventName)
                                        <option value="{{ $eventName }}">{{ $eventName }}</option>
                                    @endforeach
                                @endif
                            </optgroup>
                        @endforeach
                    @endif
                </select>
            </div>
            <div class="col-md-2">
                <input type="text" class="form-control" name="achievements[${achievementIndex}][position]" placeholder="e.g., 1st">
            </div>
            <div class="col-md-2">
                <input type="text" class="form-control" name="achievements[${achievementIndex}][year]" placeholder="e.g., 2024">
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-outline-danger btn-sm remove-achievement">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `;
    container.appendChild(newItem);
    achievementIndex++;
});

// Medical history fields
document.getElementById('addMedical').addEventListener('click', function() {
    const container = document.getElementById('medicalContainer');
    const newItem = document.createElement('div');
    newItem.className = 'medical-item border rounded p-3 mb-2';
    newItem.setAttribute('data-index', medicalIndex);
    newItem.innerHTML = `
        <div class="row g-2">
            <div class="col-md-4">
                <input type="text" class="form-control" name="medical_history[${medicalIndex}][condition]" placeholder="Medical Condition">
            </div>
            <div class="col-md-3">
                <input type="text" class="form-control" name="medical_history[${medicalIndex}][year]" placeholder="Year">
            </div>
            <div class="col-md-4">
                <input type="text" class="form-control" name="medical_history[${medicalIndex}][notes]" placeholder="Additional Notes">
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-outline-danger btn-sm remove-medical">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `;
    container.appendChild(newItem);
    medicalIndex++;
});

// Kit details fields
document.getElementById('addKit').addEventListener('click', function() {
    const container = document.getElementById('kitContainer');
    const newItem = document.createElement('div');
    newItem.className = 'kit-item border rounded p-3 mb-2';
    newItem.setAttribute('data-index', kitIndex);
    newItem.innerHTML = `
        <div class="row g-2">
            <div class="col-md-3">
                <input type="text" class="form-control" name="kit_details[${kitIndex}][item]" placeholder="Item Name">
            </div>
            <div class="col-md-2">
                <input type="text" class="form-control" name="kit_details[${kitIndex}][size]" placeholder="Size">
            </div>
            <div class="col-md-2">
                <input type="text" class="form-control" name="kit_details[${kitIndex}][brand]" placeholder="Brand">
            </div>
            <div class="col-md-4">
                <input type="text" class="form-control" name="kit_details[${kitIndex}][notes]" placeholder="Additional Notes">
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-outline-danger btn-sm remove-kit">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `;
    container.appendChild(newItem);
    kitIndex++;
});

// Remove field handlers
document.addEventListener('click', function(e) {
    if (e.target.closest('.remove-education')) {
        e.target.closest('.education-item').remove();
    }
    if (e.target.closest('.remove-language')) {
        e.target.closest('.language-item').remove();
    }
    if (e.target.closest('.remove-achievement')) {
        e.target.closest('.achievement-item').remove();
    }
    if (e.target.closest('.remove-medical')) {
        e.target.closest('.medical-item').remove();
    }
    if (e.target.closest('.remove-kit')) {
        e.target.closest('.kit-item').remove();
    }
});

// Inline Contact Change Functions
function showEmailChange() {
    document.getElementById('emailChangeForm').style.display = 'block';
    document.getElementById('emailChangeBtn').style.display = 'none';
    document.getElementById('newEmail').focus();
}

function cancelEmailChange() {
    document.getElementById('emailChangeForm').style.display = 'none';
    document.getElementById('emailChangeBtn').style.display = 'inline-block';
    document.getElementById('emailOtpForm').style.display = 'none';
    document.getElementById('newEmail').value = '';
    document.getElementById('emailOtp').value = '';
}

function sendEmailOtp() {
    const newEmail = document.getElementById('newEmail').value;
    if (!newEmail) {
        alert('Please enter a new email address');
        return;
    }
    
    document.getElementById('sendEmailOtpBtn').disabled = true;
    document.getElementById('sendEmailOtpBtn').innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
    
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
            document.getElementById('emailSentTo').textContent = newEmail;
            document.getElementById('emailOtpForm').style.display = 'block';
            document.getElementById('emailOtp').focus();
        } else {
            alert(data.message || 'Unable to send OTP. Please try again.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert(error.message || 'Unable to send OTP. Please check your internet connection and try again.');
    })
    .finally(() => {
        document.getElementById('sendEmailOtpBtn').disabled = false;
        document.getElementById('sendEmailOtpBtn').innerHTML = '<i class="fas fa-paper-plane"></i> Send OTP';
    });
}

function verifyEmailOtp() {
    const otp = document.getElementById('emailOtp').value;
    if (!otp || otp.length !== 6) {
        alert('Please enter a valid 6-digit OTP');
        return;
    }
    
    document.getElementById('verifyEmailBtn').disabled = true;
    document.getElementById('verifyEmailBtn').innerHTML = '<i class="fas fa-spinner fa-spin"></i> Verifying...';
    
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
        document.getElementById('verifyEmailBtn').disabled = false;
        document.getElementById('verifyEmailBtn').innerHTML = '<i class="fas fa-check"></i> Verify';
    });
}

function showPhoneChange() {
    document.getElementById('phoneChangeForm').style.display = 'block';
    document.getElementById('phoneChangeBtn').style.display = 'none';
    document.getElementById('newPhone').focus();
}

function cancelPhoneChange() {
    document.getElementById('phoneChangeForm').style.display = 'none';
    document.getElementById('phoneChangeBtn').style.display = 'inline-block';
    document.getElementById('phoneOtpForm').style.display = 'none';
    document.getElementById('newPhone').value = '';
    document.getElementById('phoneOtp').value = '';
}

function sendPhoneOtp() {
    const newPhone = document.getElementById('newPhone').value;
    if (!newPhone) {
        alert('Please enter a new phone number');
        return;
    }
    
    document.getElementById('sendPhoneOtpBtn').disabled = true;
    document.getElementById('sendPhoneOtpBtn').innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
    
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
            document.getElementById('phoneSentTo').textContent = newPhone;
            document.getElementById('phoneOtpForm').style.display = 'block';
            document.getElementById('phoneOtp').focus();
        } else {
            alert(data.message || 'Unable to send OTP. Please try again.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert(error.message || 'Unable to send OTP. Please check your internet connection and try again.');
    })
    .finally(() => {
        document.getElementById('sendPhoneOtpBtn').disabled = false;
        document.getElementById('sendPhoneOtpBtn').innerHTML = '<i class="fas fa-paper-plane"></i> Send OTP';
    });
}

function verifyPhoneOtp() {
    const otp = document.getElementById('phoneOtp').value;
    if (!otp || otp.length !== 6) {
        alert('Please enter a valid 6-digit OTP');
        return;
    }
    
    document.getElementById('verifyPhoneBtn').disabled = true;
    document.getElementById('verifyPhoneBtn').innerHTML = '<i class="fas fa-spinner fa-spin"></i> Verifying...';
    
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
        document.getElementById('verifyPhoneBtn').disabled = false;
        document.getElementById('verifyPhoneBtn').innerHTML = '<i class="fas fa-check"></i> Verify';
    });
}
</script>
@endsection