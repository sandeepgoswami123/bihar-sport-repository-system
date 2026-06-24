@extends('layouts.admin')
@section('content')
<div class="container-fluid" style="max-width: 100%; padding-left: 15px; padding-right: 15px;">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h1 class="h3 mb-0 text-gray-800">Create Athlete</h1>
        <a href="{{ route('admin.athlete-management.athletes') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Athletes
        </a>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Athlete Information</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.athlete-management.athletes.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       name="name" value="{{ old('name') }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email Address <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       name="email" value="{{ old('email') }}" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                       name="password" required placeholder="Create a secure password" minlength="8">
                                <small class="text-muted">Must be at least 8 characters</small>
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" name="password_confirmation" required placeholder="Re-enter the password" minlength="8">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select @error('status') is-invalid @enderror" name="status" required>
                                    <option value="">Select Status</option>
                                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    <option value="suspended" {{ old('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                                </select>
                                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Profile Photo</label>
                                <input type="file" class="form-control @error('photo') is-invalid @enderror" 
                                       name="photo" accept="image/jpeg,image/png,image/jpg">
                                @error('photo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <small class="text-muted">JPEG, PNG, JPG - Max: 2MB</small>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                @php
                                    $states = \App\Models\State::orderBy('name')->get();
                                @endphp
                                <label class="form-label">State <span class="text-danger">*</span></label>
                                <select class="form-select @error('state_id') is-invalid @enderror" name="state_id" required>
                                    <option value="">Select State</option>
                                    @foreach($states as $state)
                                        <option value="{{ $state->id }}" {{ old('state_id') == $state->id ? 'selected' : '' }}>{{ $state->name }}</option>
                                    @endforeach
                                </select>
                                @error('state_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Unique ID</label>
                                <input type="text" class="form-control @error('unique_id') is-invalid @enderror" 
                                       name="unique_id" value="{{ old('unique_id') }}" placeholder="Auto-generated if empty">
                                @error('unique_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <small class="text-muted">Leave empty for auto-generation</small>
                            </div>
                        </div>

                        <hr class="my-4">
                        <h6 class="text-primary mb-3">Profile Information (Optional)</h6>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                @include('components.phone-input', [
                                    'name' => 'phone',
                                    'value' => old('phone'),
                                    'errors' => $errors
                                ])
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Date of Birth</label>
                                <input type="date" class="form-control @error('dob') is-invalid @enderror" 
                                       name="dob" value="{{ old('dob') }}">
                                @error('dob')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Gender</label>
                                <select class="form-select @error('gender') is-invalid @enderror" name="gender">
                                    <option value="">Select Gender</option>
                                    <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                                    <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Father's Name</label>
                                <input type="text" class="form-control @error('father_name') is-invalid @enderror" 
                                       name="father_name" value="{{ old('father_name') }}">
                                @error('father_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Blood Group</label>
                                <select class="form-select @error('blood_group') is-invalid @enderror" name="blood_group">
                                    <option value="">Select Blood Group</option>
                                    <option value="A+" {{ old('blood_group') == 'A+' ? 'selected' : '' }}>A+</option>
                                    <option value="A-" {{ old('blood_group') == 'A-' ? 'selected' : '' }}>A-</option>
                                    <option value="B+" {{ old('blood_group') == 'B+' ? 'selected' : '' }}>B+</option>
                                    <option value="B-" {{ old('blood_group') == 'B-' ? 'selected' : '' }}>B-</option>
                                    <option value="AB+" {{ old('blood_group') == 'AB+' ? 'selected' : '' }}>AB+</option>
                                    <option value="AB-" {{ old('blood_group') == 'AB-' ? 'selected' : '' }}>AB-</option>
                                    <option value="O+" {{ old('blood_group') == 'O+' ? 'selected' : '' }}>O+</option>
                                    <option value="O-" {{ old('blood_group') == 'O-' ? 'selected' : '' }}>O-</option>
                                </select>
                                @error('blood_group')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Aadhaar Number</label>
                                <input type="text" class="form-control @error('aadhaar_number') is-invalid @enderror" 
                                       name="aadhaar_number" value="{{ old('aadhaar_number') }}" maxlength="12" pattern="[0-9]{12}" placeholder="12-digit Aadhaar number">
                                @error('aadhaar_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <small class="text-muted">Optional - 12 digit Aadhaar number</small>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Bio</label>
                                <textarea class="form-control @error('bio') is-invalid @enderror" 
                                          name="bio" rows="3" maxlength="255" placeholder="Enter athlete bio...">{{ old('bio') }}</textarea>
                                @error('bio')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <!-- Physical & Training Details -->
                        <hr class="my-4">
                        <h6 class="text-primary mb-3">Physical & Training Details</h6>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Height (cm)</label>
                                <input type="number" class="form-control @error('height') is-invalid @enderror" 
                                       name="height" value="{{ old('height') }}" step="0.01" min="0" max="300" placeholder="Enter height in cm">
                                @error('height')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Weight (kg)</label>
                                <input type="number" class="form-control @error('weight') is-invalid @enderror" 
                                       name="weight" value="{{ old('weight') }}" step="0.01" min="0" max="500" placeholder="Enter weight in kg">
                                @error('weight')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Academy</label>
                                <select class="form-select @error('academy_id') is-invalid @enderror" name="academy_id" id="academy_id">
                                    <option value="">Select Academy</option>
                                    @php
                                        $academies = \App\Models\Academy::where('status', 'active')->orderBy('name')->get();
                                    @endphp
                                    @foreach($academies as $academy)
                                        <option value="{{ $academy->id }}" {{ old('academy_id') == $academy->id ? 'selected' : '' }}>
                                            {{ $academy->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('academy_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Coach</label>
                                <select class="form-select @error('coach_id') is-invalid @enderror" name="coach_id" id="coach_id">
                                    <option value="">Select Coach</option>
                                    @php
                                        $coaches = \App\Models\Athlete::where('user_role', 'coach')->where('is_approved', true)->orderBy('name')->get();
                                    @endphp
                                    @foreach($coaches as $coach)
                                        <option value="{{ $coach->id }}" {{ old('coach_id') == $coach->id ? 'selected' : '' }}>
                                            {{ $coach->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('coach_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Achievements</label>
                                <div id="achievementsContainer">
                                    <div class="achievement-item mb-2">
                                        <div class="row g-2">
                                            <div class="col-md-3 col-sm-6">
                                                <input type="text" class="form-control" name="achievements[0][title]" placeholder="Achievement Title">
                                            </div>
                                            <div class="col-md-3 col-sm-6">
                                                <input type="text" class="form-control" name="achievements[0][event]" placeholder="Event/Competition">
                                            </div>
                                            <div class="col-md-2 col-sm-6">
                                                <input type="text" class="form-control" name="achievements[0][position]" placeholder="Position">
                                            </div>
                                            <div class="col-md-2 col-sm-6">
                                                <input type="text" class="form-control" name="achievements[0][year]" placeholder="Year">
                                            </div>
                                            <div class="col-md-2 col-12">
                                                <button type="button" class="btn btn-sm btn-danger remove-achievement w-100" style="display:none;">
                                                    <i class="fas fa-trash"></i> Remove
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-primary mt-2" id="addAchievement">
                                    <i class="fas fa-plus me-1"></i>Add Achievement
                                </button>
                            </div>
                        </div>

                        <!-- Education Details -->
                        <hr class="my-4">
                        <h6 class="text-primary mb-3"><i class="fas fa-graduation-cap me-2"></i>Education Details</h6>
                        
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label">Education Qualifications</label>
                                <div id="educationContainer">
                                    <div class="education-item border rounded p-3 mb-2">
                                        <div class="row g-2">
                                            <div class="col-md-4">
                                                <input type="text" class="form-control" name="education[0][degree]" placeholder="e.g., 10th, 12th, B.A., M.Sc.">
                                            </div>
                                            <div class="col-md-4">
                                                <input type="text" class="form-control" name="education[0][institution]" placeholder="e.g., ABC High School, XYZ College">
                                            </div>
                                            <div class="col-md-3">
                                                <input type="text" class="form-control" name="education[0][year]" placeholder="e.g., 2020">
                                            </div>
                                            <div class="col-md-1">
                                                <button type="button" class="btn btn-outline-danger btn-sm remove-education" style="display:none;">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-outline-primary btn-sm" id="addEducation">
                                    <i class="fas fa-plus me-1"></i>Add Education
                                </button>
                            </div>
                        </div>

                        <!-- Languages -->
                        <hr class="my-4">
                        <h6 class="text-primary mb-3"><i class="fas fa-language me-2"></i>Languages</h6>
                        
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label">Known Languages</label>
                                <div id="languagesContainer">
                                    <div class="language-item border rounded p-3 mb-2">
                                        <div class="row g-2">
                                            <div class="col-md-4">
                                                <input type="text" class="form-control" name="languages[0][name]" placeholder="e.g., Hindi, English, Bhojpuri">
                                            </div>
                                            <div class="col-md-3">
                                                <select class="form-select" name="languages[0][proficiency]">
                                                    <option value="">Select Proficiency</option>
                                                    <option value="basic">Basic</option>
                                                    <option value="intermediate">Intermediate</option>
                                                    <option value="advanced">Advanced</option>
                                                    <option value="native">Native</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="checkbox" name="languages[0][can_read]" value="1">
                                                    <label class="form-check-label">Read</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="checkbox" name="languages[0][can_write]" value="1">
                                                    <label class="form-check-label">Write</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="checkbox" name="languages[0][can_speak]" value="1">
                                                    <label class="form-check-label">Speak</label>
                                                </div>
                                            </div>
                                            <div class="col-md-1">
                                                <button type="button" class="btn btn-outline-danger btn-sm remove-language" style="display:none;">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-outline-primary btn-sm" id="addLanguage">
                                    <i class="fas fa-plus me-1"></i>Add Language
                                </button>
                            </div>
                        </div>

                        <!-- Medical Information -->
                        <hr class="my-4">
                        <h6 class="text-primary mb-3"><i class="fas fa-heartbeat me-2"></i>Medical Information</h6>
                        
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label">Medical History</label>
                                <div id="medicalContainer">
                                    <div class="medical-item border rounded p-3 mb-2">
                                        <div class="row g-2">
                                            <div class="col-md-4">
                                                <input type="text" class="form-control" name="medical_history[0][condition]" placeholder="e.g., Asthma, Diabetes, Injury">
                                            </div>
                                            <div class="col-md-3">
                                                <input type="text" class="form-control" name="medical_history[0][year]" placeholder="e.g., 2020">
                                            </div>
                                            <div class="col-md-4">
                                                <input type="text" class="form-control" name="medical_history[0][notes]" placeholder="Treatment details or current status">
                                            </div>
                                            <div class="col-md-1">
                                                <button type="button" class="btn btn-outline-danger btn-sm remove-medical" style="display:none;">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-outline-primary btn-sm" id="addMedical">
                                    <i class="fas fa-plus me-1"></i>Add Medical History
                                </button>
                            </div>
                        </div>

                        <!-- Kit & Equipment Details -->
                        <hr class="my-4">
                        <h6 class="text-primary mb-3"><i class="fas fa-tshirt me-2"></i>Kit & Equipment Details</h6>
                        
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label">Kit & Equipment</label>
                                <div id="kitContainer">
                                    <div class="kit-item border rounded p-3 mb-2">
                                        <div class="row g-2">
                                            <div class="col-md-3">
                                                <input type="text" class="form-control" name="kit_details[0][item]" placeholder="e.g., Jersey, Shoes, Gloves">
                                            </div>
                                            <div class="col-md-2">
                                                <input type="text" class="form-control" name="kit_details[0][size]" placeholder="e.g., M, L, 42">
                                            </div>
                                            <div class="col-md-2">
                                                <input type="text" class="form-control" name="kit_details[0][brand]" placeholder="e.g., Nike, Adidas">
                                            </div>
                                            <div class="col-md-4">
                                                <input type="text" class="form-control" name="kit_details[0][notes]" placeholder="Color, condition, or other details">
                                            </div>
                                            <div class="col-md-1">
                                                <button type="button" class="btn btn-outline-danger btn-sm remove-kit" style="display:none;">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-outline-primary btn-sm" id="addKit">
                                    <i class="fas fa-plus me-1"></i>Add Kit Item
                                </button>
                            </div>
                        </div>

                        <!-- Bank Information -->
                        <hr class="my-4">
                        <h6 class="text-primary mb-3"><i class="fas fa-university me-2"></i>Bank Information</h6>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Account Holder Name</label>
                                <input type="text" class="form-control @error('bank_info.account_holder') is-invalid @enderror" 
                                       name="bank_info[account_holder]" value="{{ old('bank_info.account_holder') }}" 
                                       placeholder="Full name as per bank account">
                                @error('bank_info.account_holder')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Account Number</label>
                                <input type="text" class="form-control @error('bank_info.account_number') is-invalid @enderror" 
                                       name="bank_info[account_number]" value="{{ old('bank_info.account_number') }}" 
                                       placeholder="e.g., 1234567890123456">
                                @error('bank_info.account_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">IFSC Code</label>
                                <input type="text" class="form-control @error('bank_info.ifsc_code') is-invalid @enderror" 
                                       name="bank_info[ifsc_code]" value="{{ old('bank_info.ifsc_code') }}" 
                                       placeholder="e.g., SBIN0001234">
                                @error('bank_info.ifsc_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Bank Name</label>
                                <input type="text" class="form-control @error('bank_info.bank_name') is-invalid @enderror" 
                                       name="bank_info[bank_name]" value="{{ old('bank_info.bank_name') }}" 
                                       placeholder="e.g., State Bank of India">
                                @error('bank_info.bank_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Success Story</label>
                                <textarea class="form-control @error('success_story') is-invalid @enderror" 
                                          name="success_story" rows="4" maxlength="1000" placeholder="Share inspiring journey, challenges overcome, and success story...">{{ old('success_story') }}</textarea>
                                @error('success_story')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <small class="text-muted">Maximum 1000 characters</small>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Documents</label>
                                <input type="file" class="form-control @error('documents') is-invalid @enderror" 
                                       name="documents[]" multiple accept=".pdf,.jpg,.jpeg,.png">
                                @error('documents')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <small class="text-muted">Upload supporting documents (PDF, JPG, PNG) - Max: 2MB per file</small>
                            </div>
                        </div>
                        
                        <hr class="my-4">
                        <h6 class="text-primary mb-3">Admin Settings</h6>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">KYC Status</label>
                                <select class="form-select @error('aadhaar_status') is-invalid @enderror" name="aadhaar_status">
                                    <option value="pending" {{ old('aadhaar_status', 'pending') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="verified" {{ old('aadhaar_status') == 'verified' ? 'selected' : '' }}>Verified</option>
                                    <option value="failed" {{ old('aadhaar_status') == 'failed' ? 'selected' : '' }}>Failed</option>
                                </select>
                                @error('aadhaar_status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Approval Status</label>
                                <select class="form-select @error('is_approved') is-invalid @enderror" name="is_approved">
                                    <option value="0" {{ old('is_approved', '0') == '0' ? 'selected' : '' }}>Not Approved</option>
                                    <option value="1" {{ old('is_approved') == '1' ? 'selected' : '' }}>Approved</option>
                                </select>
                                @error('is_approved')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 flex-wrap">
                            <a href="{{ route('admin.athlete-management.athletes') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Create Athlete
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
let achievementIndex = 1;
let educationIndex = 1;
let languageIndex = 1;
let medicalIndex = 1;
let kitIndex = 1;

// Academy-Coach relationship functionality
<?php $coachesUrl = route('admin.athlete-management.api.coaches-by-academy'); ?>
const coachesUrl = '{{ $coachesUrl }}';

document.getElementById('academy_id').addEventListener('change', function() {
    const academyId = this.value;
    const coachSelect = document.getElementById('coach_id');
    
    // Clear current options
    coachSelect.innerHTML = '<option value="">Select Coach</option>';
    
    if (academyId) {
        // Fetch coaches for selected academy
        fetch(`${coachesUrl}?academy_id=${academyId}`)
            .then(response => response.json())
            .then(coaches => {
                coaches.forEach(coach => {
                    const option = document.createElement('option');
                    option.value = coach.id;
                    option.textContent = coach.name;
                    coachSelect.appendChild(option);
                });
            })
            .catch(error => {
                console.error('Error fetching coaches:', error);
            });
    }
});

// Achievement fields
document.getElementById('addAchievement').addEventListener('click', function() {
    const container = document.getElementById('achievementsContainer');
    const newItem = document.createElement('div');
    newItem.className = 'achievement-item mb-2';
    newItem.innerHTML = `
        <div class="row g-2">
            <div class="col-md-3 col-sm-6">
                <input type="text" class="form-control" name="achievements[${achievementIndex}][title]" placeholder="Achievement Title">
            </div>
            <div class="col-md-3 col-sm-6">
                <input type="text" class="form-control" name="achievements[${achievementIndex}][event]" placeholder="Event/Competition">
            </div>
            <div class="col-md-2 col-sm-6">
                <input type="text" class="form-control" name="achievements[${achievementIndex}][position]" placeholder="Position">
            </div>
            <div class="col-md-2 col-sm-6">
                <input type="text" class="form-control" name="achievements[${achievementIndex}][year]" placeholder="Year">
            </div>
            <div class="col-md-2 col-12">
                <button type="button" class="btn btn-sm btn-danger remove-achievement w-100">
                    <i class="fas fa-trash"></i> Remove
                </button>
            </div>
        </div>
    `;
    container.appendChild(newItem);
    achievementIndex++;
});

// Education fields
document.getElementById('addEducation').addEventListener('click', function() {
    const container = document.getElementById('educationContainer');
    const newItem = document.createElement('div');
    newItem.className = 'education-item border rounded p-3 mb-2';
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

// Medical history fields
document.getElementById('addMedical').addEventListener('click', function() {
    const container = document.getElementById('medicalContainer');
    const newItem = document.createElement('div');
    newItem.className = 'medical-item border rounded p-3 mb-2';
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
    if (e.target.closest('.remove-achievement')) {
        e.target.closest('.achievement-item').remove();
    }
    if (e.target.closest('.remove-education')) {
        e.target.closest('.education-item').remove();
    }
    if (e.target.closest('.remove-language')) {
        e.target.closest('.language-item').remove();
    }
    if (e.target.closest('.remove-medical')) {
        e.target.closest('.medical-item').remove();
    }
    if (e.target.closest('.remove-kit')) {
        e.target.closest('.kit-item').remove();
    }
});
</script>
@endsection
@endsection
