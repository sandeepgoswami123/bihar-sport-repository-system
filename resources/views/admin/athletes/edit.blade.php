@extends('layouts.admin')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Athlete</h1>
        <a href="{{ route('admin.athlete-management.athletes') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Athletes
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="card shadow">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Athlete Information</h6>
                </div>
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    <form method="POST" action="{{ route('admin.athlete-management.athletes.update', $athlete) }}" enctype="multipart/form-data">
                        @csrf @method('PUT')
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name @if($athlete->aadhaar_data)<span class="text-muted">(From KYC)</span>@endif</label>
                                @if($athlete->aadhaar_data && isset($athlete->aadhaar_data['name']))
                                    <input type="text" class="form-control" value="{{ $athlete->aadhaar_data['name'] }}" readonly>
                                    <small class="text-info"><i class="fas fa-lock me-1"></i>Name from Aadhaar verification cannot be changed</small>
                                @else
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           name="name" value="{{ old('name', $athlete->name) }}" required>
                                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                @endif
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       name="email" value="{{ old('email', $athlete->email) }}" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                       name="password" placeholder="Enter new password (optional)" minlength="8">
                                <small class="text-muted">Leave blank to keep current password. If changing, must be at least 8 characters with letters, numbers, and special characters</small>
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" name="password_confirmation" placeholder="Re-enter new password" minlength="8">
                                <small class="text-muted">Required only if changing password. Must match the new password above</small>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-select @error('status') is-invalid @enderror" name="status" required>
                                    <option value="active" {{ old('status', $athlete->status) == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status', $athlete->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    <option value="suspended" {{ old('status', $athlete->status) == 'suspended' ? 'selected' : '' }}>Suspended</option>
                                </select>
                                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Profile Photo</label>
                                <input type="file" class="form-control @error('photo') is-invalid @enderror" 
                                       name="photo" accept="image/jpeg,image/png,image/jpg">
                                @error('photo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                @if($athlete->hasPhoto())
                                    <div class="mt-2">
                                        <img src="{{ $athlete->photo_url }}" alt="Current Photo" class="img-thumbnail" style="width: 80px; height: 80px; object-fit: cover;">
                                        <small class="text-muted d-block">Current photo</small>
                                    </div>
                                @elseif($athlete->aadhaar_photo)
                                    <div class="mt-2">
                                        <img src="{{ $athlete->aadhaar_photo }}" alt="KYC Photo" class="img-thumbnail" style="width: 80px; height: 80px; object-fit: cover;">
                                        <small class="text-info d-block"><i class="fas fa-id-card me-1"></i>From KYC</small>
                                    </div>
                                @endif
                                <small class="text-muted">JPEG, PNG, JPG - Max: 2MB</small>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">State (from KYC) <span class="text-muted">(Read-only)</span></label>
                                <input type="text" class="form-control" value="{{ $athlete->getStateName() }}" readonly>
                                @if($athlete->aadhaar_data && isset($athlete->aadhaar_data['split_address']['state']))
                                    <small class="text-info"><i class="fas fa-id-card me-1"></i>From Aadhaar verification</small>
                                @endif
                            </div>
                            <div class="col-md-6 mb-3">
                                @php
                                    $states = \App\Models\State::orderBy('name')->get();
                                    $currentStateId = $athlete->state_id;
                                @endphp
                                <label class="form-label">Additional State Selection</label>
                                <select class="form-select @error('state_id') is-invalid @enderror" name="state_id">
                                    <option value="">Select Additional State (Optional)</option>
                                    @foreach($states as $state)
                                        <option value="{{ $state->id }}" {{ old('state_id', $currentStateId) == $state->id ? 'selected' : '' }}>{{ $state->name }}</option>
                                    @endforeach
                                </select>
                                @if($athlete->state_id && $athlete->state)
                                    <small class="text-success"><i class="fas fa-plus-circle me-1"></i>Currently selected: {{ $athlete->state->name }}</small>
                                @else
                                    <small class="text-muted">No additional state selected</small>
                                @endif
                                @error('state_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <small class="text-info"><i class="fas fa-info-circle me-1"></i>This is separate from the KYC state and can be changed</small>
                                <div class="mt-2">
                                    <button type="submit" class="btn btn-sm btn-primary" name="update_field" value="state_id">
                                        <i class="fas fa-save me-1"></i>Update State Selection
                                    </button>
                                </div>
                            </div>
                        </div>

                        @php
                            $address = $athlete->address;
                            if (!$address && $athlete->aadhaar_data && isset($athlete->aadhaar_data['address'])) {
                                $address = $athlete->aadhaar_data['address'];
                            }
                            $addressText = is_array($address) ? implode(', ', array_filter($address)) : $address;
                        @endphp
                        @if($addressText)
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label">Complete Address <span class="text-muted">(From Aadhaar)</span></label>
                                <textarea class="form-control" rows="3" readonly>{{ $addressText }}</textarea>
                                @if($athlete->aadhaar_data && isset($athlete->aadhaar_data['address']))
                                    <small class="text-info"><i class="fas fa-lock me-1"></i>Address from Aadhaar verification cannot be changed</small>
                                @endif
                            </div>
                        </div>
                        @endif

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Additional Documents</label>
                                @if($athlete->documents)
                                    @php
                                        $docs = $athlete->documents;
                                    @endphp
                                    @if(is_array($docs) && count($docs) > 0)
                                        <div class="border rounded p-3 bg-light mb-3">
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
                                    @endif
                                @endif
                                
                                <div class="mb-3">
                                    <label class="form-label">Upload New Documents <small class="text-muted">(Optional - will replace existing documents)</small></label>
                                    <input type="file" class="form-control @error('documents') is-invalid @enderror" 
                                           name="documents[]" multiple accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                                    @error('documents')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    <small class="text-muted">PDF, JPG, PNG, DOC, DOCX - Max: 5MB each, up to 5 files</small>
                                </div>
                                
                                @if(!$athlete->documents || (is_array($athlete->documents) && count($athlete->documents) == 0))
                                    <div class="text-muted">No additional documents uploaded</div>
                                @endif
                                
                                <div class="mt-2">
                                    <button type="submit" class="btn btn-sm btn-primary" name="update_field" value="documents">
                                        <i class="fas fa-upload me-1"></i>Update Documents
                                    </button>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">
                        <h6 class="text-primary mb-3">Profile Information</h6>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                @include('components.phone-input', [
                                    'name' => 'phone',
                                    'value' => old('phone', $athlete->formatted_phone),
                                    'errors' => $errors
                                ])
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Date of Birth @if($athlete->aadhaar_data && isset($athlete->aadhaar_data['dob']))<span class="text-muted">(From KYC)</span>@endif</label>
                                @if($athlete->aadhaar_data && isset($athlete->aadhaar_data['dob']))
                                    <input type="text" class="form-control" value="{{ \Carbon\Carbon::parse($athlete->aadhaar_data['dob'])->format('d M Y') }}" readonly>
                                    <small class="text-info"><i class="fas fa-lock me-1"></i>Date of birth from Aadhaar verification cannot be changed</small>
                                @else
                                    <input type="date" class="form-control @error('dob') is-invalid @enderror" 
                                           name="dob" value="{{ old('dob', $athlete->dob ? $athlete->dob->format('Y-m-d') : '') }}">
                                    @error('dob')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                @endif
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Gender @if($athlete->aadhaar_data && isset($athlete->aadhaar_data['gender']))<span class="text-muted">(From KYC)</span>@endif</label>
                                @if($athlete->aadhaar_data && isset($athlete->aadhaar_data['gender']))
                                    <input type="text" class="form-control" value="{{ $athlete->gender_display }}" readonly>
                                    <small class="text-info"><i class="fas fa-lock me-1"></i>Gender from Aadhaar verification cannot be changed</small>
                                @else
                                    @php
                                        $currentGender = $athlete->gender;
                                    @endphp
                                    <select class="form-select @error('gender') is-invalid @enderror" name="gender">
                                        <option value="">Select Gender</option>
                                        <option value="male" {{ old('gender', $currentGender) == 'male' ? 'selected' : '' }}>Male</option>
                                        <option value="female" {{ old('gender', $currentGender) == 'female' ? 'selected' : '' }}>Female</option>
                                        <option value="other" {{ old('gender', $currentGender) == 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                @endif
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Father's Name @if($athlete->aadhaar_data && isset($athlete->aadhaar_data['care_of']))<span class="text-muted">(From KYC)</span>@endif</label>
                                @if($athlete->aadhaar_data && isset($athlete->aadhaar_data['care_of']))
                                    <input type="text" class="form-control" value="{{ $athlete->aadhaar_data['care_of'] }}" readonly>
                                    <small class="text-info"><i class="fas fa-lock me-1"></i>Father's name from Aadhaar verification cannot be changed</small>
                                @else
                                    <input type="text" class="form-control @error('father_name') is-invalid @enderror" 
                                           name="father_name" value="{{ old('father_name', $athlete->father_name) }}">
                                    @error('father_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                @endif
                            </div>
                        </div>

                        <div class="row">
                             <div class="col-md-6 mb-3">
                                <label class="form-label">Blood Group</label>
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
                                @error('blood_group')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                           
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Unique ID</label>
                                <input type="text" class="form-control @error('unique_id') is-invalid @enderror" 
                                       name="unique_id" value="{{ old('unique_id', $athlete->unique_id) }}" placeholder="Auto-generated if empty">
                                @error('unique_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <small class="text-muted">Leave empty for auto-generation</small>
                            </div>
                           
                        </div>

                        <div class="row">
                             <div class="col-md-12 mb-3">
                                <label class="form-label">Bio</label>
                                <textarea class="form-control @error('bio') is-invalid @enderror" 
                                          name="bio" rows="3" maxlength="255" placeholder="Enter athlete bio...">{{ old('bio', $athlete->bio) }}</textarea>
                                @error('bio')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                        </div>

                        <hr class="my-4">
                        <h6 class="text-primary mb-3">Physical & Training Details</h6>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Height (cm)</label>
                                <input type="number" class="form-control @error('height') is-invalid @enderror" 
                                       name="height" value="{{ old('height', $athlete->height) }}" step="0.01" min="0" max="300" placeholder="Enter height in cm">
                                @error('height')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Weight (kg)</label>
                                <input type="number" class="form-control @error('weight') is-invalid @enderror" 
                                       name="weight" value="{{ old('weight', $athlete->weight) }}" step="0.01" min="0" max="500" placeholder="Enter weight in kg">
                                @error('weight')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Academy</label>
                                <select class="form-select @error('academy_id') is-invalid @enderror" name="academy_id" id="academy_id">
                                    <option value="">Select Academy</option>
                                    @foreach(\App\Models\Academy::where('status', 'active')->orderBy('name')->get() as $academy)
                                        <option value="{{ $academy->id }}" {{ old('academy_id', $athlete->academy_id) == $academy->id ? 'selected' : '' }}>{{ $academy->name }}</option>
                                    @endforeach
                                </select>
                                @error('academy_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Coach</label>
                                <select class="form-select @error('coach_id') is-invalid @enderror" name="coach_id" id="coach_id">
                                    <option value="">Select Coach</option>
                                    @foreach(\App\Models\Athlete::where('user_role', 'coach')->where('is_approved', true)->where('status', 'active')->orderBy('name')->get() as $coach)
                                        <option value="{{ $coach->id }}" {{ old('coach_id', $athlete->coach_id) == $coach->id ? 'selected' : '' }}>{{ $coach->name }}</option>
                                    @endforeach
                                </select>
                                @error('coach_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <!-- Education Details -->
                        <hr class="my-4">
                        <h6 class="text-primary mb-3"><i class="fas fa-graduation-cap me-2"></i>Education Details</h6>
                        
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label">Education Qualifications</label>
                                <div id="educationContainer">
                                    @php
                                        $educations = old('education', $athlete->education ?? []);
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
                            </div>
                        </div>

                        <!-- Languages -->
                        <hr class="my-4">
                        <h6 class="text-primary mb-3"><i class="fas fa-language me-2"></i>Languages</h6>
                        
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label">Known Languages</label>
                                <div id="languagesContainer">
                                    @php
                                        $languages = old('languages', $athlete->languages ?? []);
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
                            </div>
                        </div>

                        <!-- Medical Information -->
                        <hr class="my-4">
                        <h6 class="text-primary mb-3"><i class="fas fa-heartbeat me-2"></i>Medical Information</h6>
                        
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label">Medical History</label>
                                <div id="medicalContainer">
                                    @php
                                        $medicalHistory = old('medical_history', $athlete->medical_history ?? []);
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
                            </div>
                        </div>

                        <!-- Kit & Equipment Details -->
                        <hr class="my-4">
                        <h6 class="text-primary mb-3"><i class="fas fa-tshirt me-2"></i>Kit & Equipment Details</h6>
                        
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label">Kit & Equipment</label>
                                <div id="kitContainer">
                                    @php
                                        $kitDetails = old('kit_details', $athlete->kit_details ?? []);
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
                            </div>
                        </div>

                        <!-- Bank Information -->
                        <hr class="my-4">
                        <h6 class="text-primary mb-3"><i class="fas fa-university me-2"></i>Bank Information</h6>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Account Holder Name</label>
                                <input type="text" class="form-control @error('bank_info.account_holder') is-invalid @enderror" 
                                       name="bank_info[account_holder]" value="{{ old('bank_info.account_holder', $athlete->bank_info['account_holder'] ?? '') }}" 
                                       placeholder="Full name as per bank account">
                                @error('bank_info.account_holder')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Account Number</label>
                                <input type="text" class="form-control @error('bank_info.account_number') is-invalid @enderror" 
                                       name="bank_info[account_number]" value="{{ old('bank_info.account_number', $athlete->bank_info['account_number'] ?? '') }}" 
                                       placeholder="e.g., 1234567890123456">
                                @error('bank_info.account_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">IFSC Code</label>
                                <input type="text" class="form-control @error('bank_info.ifsc_code') is-invalid @enderror" 
                                       name="bank_info[ifsc_code]" value="{{ old('bank_info.ifsc_code', $athlete->bank_info['ifsc_code'] ?? '') }}" 
                                       placeholder="e.g., SBIN0001234">
                                @error('bank_info.ifsc_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Bank Name</label>
                                <input type="text" class="form-control @error('bank_info.bank_name') is-invalid @enderror" 
                                       name="bank_info[bank_name]" value="{{ old('bank_info.bank_name', $athlete->bank_info['bank_name'] ?? '') }}" 
                                       placeholder="e.g., State Bank of India">
                                @error('bank_info.bank_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <!-- Achievements -->
                        <hr class="my-4">
                        <h6 class="text-primary mb-3"><i class="fas fa-trophy me-2"></i>Achievements</h6>
                        
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label">Sports Achievements</label>
                                <div id="achievementsContainer">
                                    @php
                                        $achievements = old('achievements', $athlete->achievements ?? []);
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
                                                <input type="text" class="form-control" name="achievements[{{ $index }}][event]" 
                                                       value="{{ $achievement['event'] ?? '' }}" placeholder="Event/Competition">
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
                            </div>
                        </div>

                        <hr class="my-4">
                        <h6 class="text-primary mb-3">Admin Settings</h6>
                        
                        @if($athlete->is_approved && $athlete->approver)
                        <div class="alert alert-info mb-3">
                            <h6><i class="fas fa-info-circle me-2"></i>Current Approval Status</h6>
                            <p class="mb-1"><strong>Approved by:</strong> 
                                @if(false)
                                    Super Admin
                                @elseif(false)
                                    {{ $athlete->approver->getStateName() }} Admin
                                @else
                                    {{ $athlete->approver->name }}
                                @endif
                            </p>
                            @if($athlete->approved_at)
                                <p class="mb-0"><strong>Approved on:</strong> {{ $athlete->approved_at->format('M d, Y H:i') }}</p>
                            @endif
                        </div>
                        @endif
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">KYC Status</label>
                                <select class="form-select" name="aadhaar_status">
                                    <option value="pending" {{ $athlete->aadhaar_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="otp_generated" {{ $athlete->aadhaar_status == 'otp_generated' ? 'selected' : '' }}>OTP Generated</option>
                                    <option value="verified" {{ $athlete->aadhaar_status == 'verified' ? 'selected' : '' }}>Verified</option>
                                    <option value="failed" {{ $athlete->aadhaar_status == 'failed' ? 'selected' : '' }}>Failed</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Approval Status</label>
                                @if(\App\Services\AuthService::isSuperAdmin() || \App\Services\AuthService::isStateAdmin())
                                    <select class="form-select" name="is_approved">
                                        <option value="0" {{ !$athlete->is_approved ? 'selected' : '' }}>Not Approved</option>
                                        <option value="1" {{ $athlete->is_approved ? 'selected' : '' }}>Approved</option>
                                    </select>
                                    <div class="form-text">Changing this will update approval tracking information</div>
                                @else
                                    <input type="text" class="form-control" value="{{ $athlete->is_approved ? 'Approved' : 'Not Approved' }}" readonly>
                                    <div class="form-text">Only admins can change approval status</div>
                                @endif
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.athlete-management.athletes') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Update Athlete
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Academy-Coach relationship functionality
<?php $coachesUrl = route('admin.athlete-management.api.coaches-by-academy'); ?>
const coachesUrl = '{{ $coachesUrl }}';

document.getElementById('academy_id').addEventListener('change', function() {
    const academyId = this.value;
    const coachSelect = document.getElementById('coach_id');
    const currentCoachId = '{{ old('coach_id', $athlete->coach_id) }}';
    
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
                    if (coach.id == currentCoachId) {
                        option.selected = true;
                    }
                    coachSelect.appendChild(option);
                });
            })
            .catch(error => {
                console.error('Error fetching coaches:', error);
            });
    }
});

// Dynamic form field management
let educationIndex = {{ count(old('education', $athlete->education ?? [])) }};
let languageIndex = {{ count(old('languages', $athlete->languages ?? [])) }};
let achievementIndex = {{ count(old('achievements', $athlete->achievements ?? [])) }};
let medicalIndex = {{ count(old('medical_history', $athlete->medical_history ?? [])) }};
let kitIndex = {{ count(old('kit_details', $athlete->kit_details ?? [])) }};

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
                <input type="text" class="form-control" name="achievements[${achievementIndex}][event]" placeholder="Event/Competition">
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

function viewDocument(url, filename) {
    console.log('Viewing document:', url, filename);
    
    if (filename.toLowerCase().endsWith('.pdf')) {
        const loadingToast = document.createElement('div');
        loadingToast.className = 'toast position-fixed top-0 end-0 m-3';
        loadingToast.innerHTML = `
            <div class="toast-body bg-primary text-white">
                <i class="fas fa-spinner fa-spin me-2"></i>Opening PDF...
            </div>
        `;
        document.body.appendChild(loadingToast);
        const toast = new bootstrap.Toast(loadingToast, {delay: 2000});
        toast.show();
        
        window.open(url, '_blank');
        
        setTimeout(() => {
            if (document.body.contains(loadingToast)) {
                document.body.removeChild(loadingToast);
            }
        }, 3000);
    } else {
        const modal = document.createElement('div');
        modal.className = 'modal fade';
        modal.innerHTML = `
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-image me-2"></i>${filename}
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body text-center p-2">
                        <div id="imageLoader" class="d-flex flex-column justify-content-center align-items-center" style="min-height: 300px;">
                            <div class="spinner-border text-primary mb-3" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <div class="text-muted">Loading image...</div>
                            <div class="progress mt-3" style="width: 200px; height: 4px;">
                                <div class="progress-bar progress-bar-striped progress-bar-animated" style="width: 100%"></div>
                            </div>
                        </div>
                        <img id="modalImage" src="" class="img-fluid d-none" alt="${filename}" 
                             style="max-height: 75vh; max-width: 100%; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                        <div id="errorMessage" class="d-none text-danger">
                            <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                            <div>Failed to load image</div>
                            <small class="text-muted">The image file may be corrupted or too large</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <a href="${url}" download class="btn btn-primary">
                            <i class="fas fa-download me-1"></i>Download
                        </a>
                        <button type="button" class="btn btn-outline-secondary" onclick="window.open('${url}', '_blank')">
                            <i class="fas fa-external-link-alt me-1"></i>Open in New Tab
                        </button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        `;
        
        document.body.appendChild(modal);
        const bsModal = new bootstrap.Modal(modal);
        bsModal.show();
        
        const img = modal.querySelector('#modalImage');
        const loader = modal.querySelector('#imageLoader');
        const errorMsg = modal.querySelector('#errorMessage');
        
        const loadTimeout = setTimeout(() => {
            loader.classList.add('d-none');
            errorMsg.classList.remove('d-none');
            errorMsg.innerHTML = `
                <i class="fas fa-clock fa-2x mb-2"></i>
                <div>Loading timeout</div>
                <small class="text-muted">The image is taking too long to load. Try downloading it instead.</small>
            `;
        }, 15000);
        
        img.onload = function() {
            clearTimeout(loadTimeout);
            loader.classList.add('d-none');
            img.classList.remove('d-none');
        };
        
        img.onerror = function() {
            clearTimeout(loadTimeout);
            loader.classList.add('d-none');
            errorMsg.classList.remove('d-none');
        };
        
        img.src = url;
        
        modal.addEventListener('hidden.bs.modal', function() {
            clearTimeout(loadTimeout);
            if (document.body.contains(modal)) {
                document.body.removeChild(modal);
            }
        });
    }
}
</script>
@endsection