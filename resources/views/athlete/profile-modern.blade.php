@extends('layouts.athlete-modern')

@section('title', 'My Profile - Bihar Sports')

@section('content')
@if($athlete->is_suspended)
<div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
    <i class="fas fa-exclamation-triangle me-2"></i>
    <strong>Account Suspended:</strong> Your account has been suspended. You can view your profile but cannot make any changes.
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<!-- Dashboard Header -->
<div class="dashboard-header">
    <i class="fas fa-user" style="font-size: 2rem; color: white;"></i>
    <h1 class="dashboard-title">MY PROFILE</h1>
</div>

<!-- Profile Update Status -->
@if($pendingUpdates->count() > 0)
<div class="profile-form-card">
    @php
        $update = $pendingUpdates->first();
        $hasApproved = !empty($update->approved_fields);
        $hasRejected = !empty($update->rejected_fields);
        $hasPending = count($update->getPendingFields()) > 0;
    @endphp
    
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
</div>
@endif

<!-- Profile Form -->
<div class="profile-form-card">
    <form method="POST" action="{{ route('athlete.profile.update') }}" enctype="multipart/form-data" {{ $athlete->is_suspended ? 'style=pointer-events:none;opacity:0.6;' : '' }}>
        @csrf
        @method('PUT')
        
        @php
            $update = $pendingUpdates->first();
        @endphp
        
        <!-- Basic Information -->
        <div class="form-section">
            <h5 class="fw-bold mb-3"><i class="fas fa-user me-2"></i>Basic Information</h5>
            
            <div class="row g-3">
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
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Registration ID <i class="fas fa-lock text-warning ms-1" title="Cannot be changed"></i></label>
                    <input type="text" class="form-control" value="{{ $athlete->unique_id }}" readonly>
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
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Blood Group</label>
                    <select class="form-select @error('blood_group') is-invalid @enderror" name="blood_group">
                        <option value="">Select Blood Group</option>
                        <option value="A+" {{ old('blood_group', $athlete->blood_group) == 'A+' ? 'selected' : '' }}>A+</option>
                        <option value="A-" {{ old('blood_group', $athlete->blood_group) == 'A-' ? 'selected' : '' }}>A-</option>
                        <option value="B+" {{ old('blood_group', $athlete->blood_group) == 'B+' ? 'selected' : '' }}>B+</option>
                        <option value="B-" {{ old('blood_group', $athlete->blood_group) == 'B-' ? 'selected' : '' }}>B-</option>
                        <option value="AB+" {{ old('blood_group', $athlete->blood_group) == 'AB+' ? 'selected' : '' }}>AB+</option>
                        <option value="AB-" {{ old('blood_group', $athlete->blood_group) == 'AB-' ? 'selected' : '' }}>AB-</option>
                        <option value="O+" {{ old('blood_group', $athlete->blood_group) == 'O+' ? 'selected' : '' }}>O+</option>
                        <option value="O-" {{ old('blood_group', $athlete->blood_group) == 'O-' ? 'selected' : '' }}>O-</option>
                    </select>
                    @error('blood_group')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Bio</label>
                    <textarea class="form-control @error('bio') is-invalid @enderror" name="bio" rows="3" placeholder="Tell us about yourself...">{{ old('bio', $athlete->bio) }}</textarea>
                    @error('bio')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <hr class="section-divider">

        <!-- Physical Measurements -->
        <div class="form-section">
            <h5 class="fw-bold mb-3"><i class="fas fa-ruler me-2"></i>Physical Measurements</h5>
            
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Height (cm)</label>
                    <input type="number" class="form-control @error('height') is-invalid @enderror" name="height" value="{{ old('height', $athlete->height) }}" placeholder="Enter height in cm" step="0.01" min="0" max="300">
                    @error('height')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Weight (kg)</label>
                    <input type="number" class="form-control @error('weight') is-invalid @enderror" name="weight" value="{{ old('weight', $athlete->weight) }}" placeholder="Enter weight in kg" step="0.01" min="0" max="500">
                    @error('weight')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <hr class="section-divider">

        <!-- Academy & Coach -->
        <div class="form-section">
            <h5 class="fw-bold mb-3"><i class="fas fa-school me-2"></i>Academy & Coach Details</h5>
            
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Academy</label>
                    <select class="form-select @error('academy_id') is-invalid @enderror" name="academy_id">
                        <option value="">Select Academy</option>
                        @if(isset($academies))
                            @foreach($academies as $academy)
                                <option value="{{ $academy->id }}" {{ old('academy_id', $athlete->academy_id) == $academy->id ? 'selected' : '' }}>
                                    {{ $academy->name }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                    @error('academy_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Coach</label>
                    <select class="form-select @error('coach_id') is-invalid @enderror" name="coach_id">
                        <option value="">Select Coach</option>
                        @if(isset($coaches))
                            @foreach($coaches as $coach)
                                <option value="{{ $coach->id }}" {{ old('coach_id', $athlete->coach_id) == $coach->id ? 'selected' : '' }}>
                                    {{ $coach->name }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                    @error('coach_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <hr class="section-divider">

        <!-- Achievements -->
        <div class="form-section">
            <h5 class="fw-bold mb-3"><i class="fas fa-trophy me-2"></i>Achievements</h5>
            
            <div id="achievementsContainer">
                @php
                    $achievements = old('achievements', $athlete->achievements ?? []);
                    if (empty($achievements)) $achievements = [[]];
                @endphp
                @foreach($achievements as $index => $achievement)
                <div class="dynamic-field-container achievement-item" data-index="{{ $index }}">
                    <div class="row g-2">
                        <div class="col-md-4">
                            <input type="text" class="form-control" name="achievements[{{ $index }}][title]" value="{{ $achievement['title'] ?? '' }}" placeholder="Achievement Title">
                        </div>
                        <div class="col-md-3">
                            <input type="text" class="form-control" name="achievements[{{ $index }}][event]" value="{{ $achievement['event'] ?? '' }}" placeholder="Event/Competition">
                        </div>
                        <div class="col-md-2">
                            <input type="text" class="form-control" name="achievements[{{ $index }}][position]" value="{{ $achievement['position'] ?? '' }}" placeholder="Position">
                        </div>
                        <div class="col-md-2">
                            <input type="text" class="form-control" name="achievements[{{ $index }}][year]" value="{{ $achievement['year'] ?? '' }}" placeholder="Year">
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="remove-field-btn remove-achievement" {{ $index == 0 ? 'style=display:none;' : '' }}>
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <button type="button" class="add-field-btn" id="addAchievement">
                <i class="fas fa-plus me-1"></i>Add Achievement
            </button>
        </div>

        <hr class="section-divider">

        <!-- Success Story -->
        <div class="form-section">
            <h5 class="fw-bold mb-3"><i class="fas fa-star me-2"></i>Success Story</h5>
            
            <textarea class="form-control @error('success_story') is-invalid @enderror" name="success_story" rows="4" placeholder="Share your inspiring journey, challenges overcome, and success story...">{{ old('success_story', $athlete->success_story) }}</textarea>
            @error('success_story')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <small class="text-muted">Maximum 1000 characters</small>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary btn-lg" {{ $athlete->is_suspended ? 'disabled' : '' }}>
                <i class="fas fa-save me-2"></i>{{ $pendingUpdates->count() > 0 ? 'Update Changes' : 'Update Profile' }}
            </button>
            @if($athlete->is_suspended)
                <small class="text-warning d-block mt-1">
                    <i class="fas fa-exclamation-triangle me-1"></i>Profile updates are disabled while your account is suspended.
                </small>
            @endif
            <a href="{{ route('athlete.dashboard') }}" class="btn btn-outline-secondary btn-lg ms-2">
                <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
            </a>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
// Dynamic form field management
let achievementIndex = {{ count(old('achievements', $athlete->achievements ?? [])) }};

// Achievement fields
document.getElementById('addAchievement').addEventListener('click', function() {
    const container = document.getElementById('achievementsContainer');
    const newItem = document.createElement('div');
    newItem.className = 'dynamic-field-container achievement-item';
    newItem.setAttribute('data-index', achievementIndex);
    newItem.innerHTML = `
        <div class="row g-2">
            <div class="col-md-4">
                <input type="text" class="form-control" name="achievements[${achievementIndex}][title]" placeholder="Achievement Title">
            </div>
            <div class="col-md-3">
                <input type="text" class="form-control" name="achievements[${achievementIndex}][event]" placeholder="Event/Competition">
            </div>
            <div class="col-md-2">
                <input type="text" class="form-control" name="achievements[${achievementIndex}][position]" placeholder="Position">
            </div>
            <div class="col-md-2">
                <input type="text" class="form-control" name="achievements[${achievementIndex}][year]" placeholder="Year">
            </div>
            <div class="col-md-1">
                <button type="button" class="remove-field-btn remove-achievement">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `;
    container.appendChild(newItem);
    achievementIndex++;
});

// Remove field handlers
document.addEventListener('click', function(e) {
    if (e.target.closest('.remove-achievement')) {
        e.target.closest('.achievement-item').remove();
    }
});

// Contact change functions (simplified for demo)
function showEmailChange() {
    document.getElementById('emailChangeForm').style.display = 'block';
    document.getElementById('emailChangeBtn').style.display = 'none';
}

function cancelEmailChange() {
    document.getElementById('emailChangeForm').style.display = 'none';
    document.getElementById('emailChangeBtn').style.display = 'inline-block';
}

function showPhoneChange() {
    document.getElementById('phoneChangeForm').style.display = 'block';
    document.getElementById('phoneChangeBtn').style.display = 'none';
}

function cancelPhoneChange() {
    document.getElementById('phoneChangeForm').style.display = 'none';
    document.getElementById('phoneChangeBtn').style.display = 'inline-block';
}

function sendEmailOtp() {
    // Implementation for email OTP
    alert('Email OTP functionality would be implemented here');
}

function sendPhoneOtp() {
    // Implementation for phone OTP
    alert('Phone OTP functionality would be implemented here');
}

function verifyEmailOtp() {
    // Implementation for email OTP verification
    alert('Email OTP verification would be implemented here');
}

function verifyPhoneOtp() {
    // Implementation for phone OTP verification
    alert('Phone OTP verification would be implemented here');
}
</script>
@endsection