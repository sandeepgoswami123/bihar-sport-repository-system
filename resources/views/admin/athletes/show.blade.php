@extends('layouts.admin')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Athlete Details</h1>
        <div class="d-flex gap-2">
            @if(\App\Services\AuthService::hasPermission('users.edit'))
            <a href="{{ route('admin.athlete-management.athletes.edit', $athlete) }}" class="btn btn-primary">
                <i class="fas fa-edit me-2"></i>Edit Athlete
            </a>
            @endif
            <a href="{{ route('admin.athlete-management.athletes') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Athletes
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Athlete Information -->
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Athlete Information</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Full Name @if($athlete->aadhaar_data && isset($athlete->aadhaar_data['name']))<span class="text-info">(From KYC)</span>@endif</label>
                            <div class="fw-bold">{{ $athlete->name }}</div>
                            @if($athlete->aadhaar_data && isset($athlete->aadhaar_data['name']))
                                <small class="text-info"><i class="fas fa-lock me-1"></i>From Aadhaar verification</small>
                            @endif
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Email Address</label>
                            <div class="fw-bold">{{ $athlete->email }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Phone Number</label>
                            <div class="fw-bold">{{ $athlete->formatted_phone ?? 'Not provided' }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Date of Birth @if($athlete->aadhaar_data && isset($athlete->aadhaar_data['dob']))<span class="text-info">(From KYC)</span>@endif</label>
                            <div class="fw-bold">{{ $athlete->dob ? $athlete->dob->format('M d, Y') : 'Not provided' }}</div>
                            @if($athlete->dob && $athlete->aadhaar_data && isset($athlete->aadhaar_data['dob']))
                                <small class="text-info"><i class="fas fa-lock me-1"></i>From Aadhaar verification</small>
                            @endif
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Gender @if($athlete->aadhaar_data && isset($athlete->aadhaar_data['gender']))<span class="text-info">(From KYC)</span>@endif</label>
                            <div class="fw-bold">{{ $athlete->gender_display }}</div>
                            @if($athlete->gender && $athlete->aadhaar_data && isset($athlete->aadhaar_data['gender']))
                                <small class="text-info"><i class="fas fa-lock me-1"></i>From Aadhaar verification</small>
                            @endif
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Blood Group</label>
                            <div class="fw-bold">{{ $athlete->blood_group ?? 'Not provided' }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Father's Name @if($athlete->aadhaar_data && isset($athlete->aadhaar_data['care_of']))<span class="text-info">(From KYC)</span>@endif</label>
                            <div class="fw-bold">{{ $athlete->father_name ?? 'Not provided' }}</div>
                            @if($athlete->father_name && $athlete->aadhaar_data && isset($athlete->aadhaar_data['care_of']))
                                <small class="text-info"><i class="fas fa-lock me-1"></i>From Aadhaar verification</small>
                            @endif
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">State (from KYC)</label>
                            <div class="fw-bold">{{ $athlete->getStateName() }}</div>
                            @if($athlete->aadhaar_data && isset($athlete->aadhaar_data['split_address']['state']))
                                <small class="text-info"><i class="fas fa-id-card me-1"></i>From Aadhaar verification</small>
                            @endif
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Additional State Selected</label>
                            <div class="fw-bold">{{ $athlete->getSelectedStateName() ?? 'Not selected' }}</div>
                            @if($athlete->state_id)
                                <small class="text-success"><i class="fas fa-plus-circle me-1"></i>Additional selection</small>
                            @endif
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Unique ID</label>
                            <div class="fw-bold">{{ $athlete->unique_id ?? 'Not assigned' }}</div>
                        </div>
                        @if($athlete->bio)
                        <div class="col-12 mb-3">
                            <label class="form-label text-muted">Bio</label>
                            <div class="fw-bold">{{ $athlete->bio }}</div>
                        </div>
                        @endif

                        @if($athlete->height || $athlete->weight)
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Height</label>
                            <div class="fw-bold">{{ $athlete->height ? $athlete->height . ' cm' : 'Not provided' }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Weight</label>
                            <div class="fw-bold">{{ $athlete->weight ? $athlete->weight . ' kg' : 'Not provided' }}</div>
                        </div>
                        @endif

                        @if($athlete->academy)
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Academy</label>
                            <div class="fw-bold">{{ $athlete->academy->name }}</div>
                        </div>
                        @endif

                        @if($athlete->coach)
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Coach</label>
                            <div class="fw-bold">{{ $athlete->coach->name }}</div>
                        </div>
                        @endif

                        @if($athlete->success_story)
                        <div class="col-12 mb-3">
                            <label class="form-label text-muted">Success Story</label>
                            <div class="fw-bold">{{ $athlete->success_story }}</div>
                        </div>
                        @endif

                        @php
                            $address = $athlete->address;
                            if (!$address && $athlete->aadhaar_data && isset($athlete->aadhaar_data['address'])) {
                                $address = $athlete->aadhaar_data['address'];
                            }
                            $addressText = is_array($address) ? implode(', ', array_filter($address)) : $address;
                        @endphp
                        @if($addressText)
                        <div class="col-12 mb-3">
                            <label class="form-label text-muted">Address</label>
                            <div class="fw-bold">{{ $addressText }}</div>
                            @if($athlete->aadhaar_data && isset($athlete->aadhaar_data['address']))
                                <small class="text-info"><i class="fas fa-lock me-1"></i>From Aadhaar verification</small>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Additional Information -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Extended Profile Information</h6>
                </div>
                <div class="card-body">
                    @if($athlete->education && count($athlete->education) > 0)
                    <div class="mb-4">
                        <h6 class="text-muted mb-2">Education</h6>
                        @foreach($athlete->education as $edu)
                            @if(is_array($edu) && !empty(array_filter($edu)))
                            <div class="mb-2">
                                <strong>{{ $edu['degree'] ?? 'N/A' }}</strong> - {{ $edu['institution'] ?? 'N/A' }} ({{ $edu['year'] ?? 'N/A' }})
                            </div>
                            @endif
                        @endforeach
                    </div>
                    @endif

                    @if($athlete->languages && count($athlete->languages) > 0)
                    <div class="mb-4">
                        <h6 class="text-muted mb-2">Languages</h6>
                        @foreach($athlete->languages as $lang)
                            @if(is_array($lang) && !empty(array_filter($lang)))
                            <div class="mb-2">
                                <strong>{{ $lang['name'] ?? 'N/A' }}</strong> - {{ ucfirst($lang['proficiency'] ?? 'N/A') }}
                                @if(isset($lang['can_read']) || isset($lang['can_write']) || isset($lang['can_speak']))
                                    @php
                                        $skills = [];
                                        if(!empty($lang['can_read'])) $skills[] = 'Read';
                                        if(!empty($lang['can_write'])) $skills[] = 'Write';
                                        if(!empty($lang['can_speak'])) $skills[] = 'Speak';
                                    @endphp
                                    @if(count($skills) > 0)
                                        ({{ implode(', ', $skills) }})
                                    @endif
                                @endif
                            </div>
                            @endif
                        @endforeach
                    </div>
                    @endif

                    @if($athlete->achievements && count($athlete->achievements) > 0)
                    <div class="mb-4">
                        <h6 class="text-muted mb-2">Achievements</h6>
                        @foreach($athlete->achievements as $ach)
                            @if(is_array($ach) && !empty(array_filter($ach)))
                            <div class="mb-2">
                                <strong>{{ $ach['title'] ?? 'N/A' }}</strong> - {{ $ach['event'] ?? 'N/A' }} ({{ $ach['position'] ?? 'N/A' }}, {{ $ach['year'] ?? 'N/A' }})
                            </div>
                            @endif
                        @endforeach
                    </div>
                    @endif

                    @if($athlete->medical_history && count($athlete->medical_history) > 0)
                    <div class="mb-4">
                        <h6 class="text-muted mb-2">Medical History</h6>
                        @foreach($athlete->medical_history as $med)
                            @if(is_array($med) && !empty(array_filter($med)))
                            <div class="mb-2">
                                <strong>{{ $med['condition'] ?? 'N/A' }}</strong> ({{ $med['year'] ?? 'N/A' }})
                                @if(!empty($med['notes']))
                                    - {{ $med['notes'] }}
                                @endif
                            </div>
                            @endif
                        @endforeach
                    </div>
                    @endif

                    @if($athlete->kit_details && count($athlete->kit_details) > 0)
                    <div class="mb-4">
                        <h6 class="text-muted mb-2">Kit Details</h6>
                        @foreach($athlete->kit_details as $kit)
                            @if(is_array($kit) && !empty(array_filter($kit)))
                            <div class="mb-2">
                                <strong>{{ $kit['item'] ?? 'N/A' }}</strong> - Size: {{ $kit['size'] ?? 'N/A' }}, Brand: {{ $kit['brand'] ?? 'N/A' }}
                                @if(!empty($kit['notes']))
                                    - {{ $kit['notes'] }}
                                @endif
                            </div>
                            @endif
                        @endforeach
                    </div>
                    @endif

                    @if($athlete->bank_info && is_array($athlete->bank_info) && !empty(array_filter($athlete->bank_info)))
                    <div class="mb-4">
                        <h6 class="text-muted mb-2">Bank Information</h6>
                        <div class="mb-2"><strong>Account Holder:</strong> {{ $athlete->bank_info['account_holder'] ?? 'N/A' }}</div>
                        <div class="mb-2"><strong>Account Number:</strong> {{ $athlete->bank_info['account_number'] ?? 'N/A' }}</div>
                        <div class="mb-2"><strong>IFSC Code:</strong> {{ $athlete->bank_info['ifsc_code'] ?? 'N/A' }}</div>
                        <div class="mb-2"><strong>Bank Name:</strong> {{ $athlete->bank_info['bank_name'] ?? 'N/A' }}</div>
                    </div>
                    @endif

                    @if(!$athlete->education && !$athlete->languages && !$athlete->achievements && !$athlete->medical_history && !$athlete->kit_details && !$athlete->bank_info)
                        <div class="text-muted">No extended profile information available</div>
                    @endif
                </div>
            </div>

            <!-- Additional Information -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Additional Information</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted mb-3">Additional State Selection</h6>
                            <div class="fw-bold mb-2">{{ $athlete->getSelectedStateName() ?? 'Not selected' }}</div>
                            @if($athlete->state_id)
                                <small class="text-success"><i class="fas fa-plus-circle me-1"></i>Additional selection during registration</small>
                            @else
                                <small class="text-muted">No additional state selected</small>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted mb-3">Uploaded Documents</h6>
                            @if($athlete->documents)
                                @php
                                    $docs = $athlete->documents;
                                @endphp
                                @if(is_array($docs) && count($docs) > 0)
                                    <div class="fw-bold mb-2">{{ count($docs) }} document(s) uploaded</div>
                                    @foreach($docs as $key => $docPath)
                                        @if(file_exists(storage_path('app/public/' . $docPath)))
                                        <div class="mb-2">
                                            <div class="d-flex align-items-start flex-wrap">
                                                <i class="fas fa-file-alt text-primary me-2 mt-1"></i>
                                                <div class="flex-grow-1 min-width-0">
                                                    <div class="fw-bold">Document {{ $key + 1 }}</div>
                                                    <small class="text-muted text-break">{{ basename($docPath) }}</small>
                                                </div>
                                                <div class="ms-2 flex-shrink-0">
                                                    <div class="btn-group btn-group-sm" role="group">
                                                        <button type="button" class="btn btn-outline-primary" onclick="viewDocument('{{ asset('storage/' . $docPath) }}', '{{ basename($docPath) }}')" title="View">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                        <a href="{{ asset('storage/' . $docPath) }}" download class="btn btn-outline-secondary" title="Download">
                                                            <i class="fas fa-download"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @else
                                        <div class="mb-2">
                                            <div class="d-flex align-items-start flex-wrap">
                                                <i class="fas fa-exclamation-triangle text-warning me-2 mt-1"></i>
                                                <div class="flex-grow-1 min-width-0">
                                                    <div class="fw-bold text-muted">Document {{ $key + 1 }} (Missing)</div>
                                                    <small class="text-muted text-break">{{ basename($docPath) }}</small>
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                    @endforeach
                                    <small class="text-success"><i class="fas fa-upload me-1"></i>Additional documents uploaded during registration</small>
                                @else
                                    <div class="text-muted">No documents uploaded</div>
                                @endif
                            @else
                                <div class="text-muted">No documents uploaded</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- KYC Information -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">KYC Information</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Aadhaar Number</label>
                            <div class="fw-bold">
                                @if($athlete->aadhaar_number)
                                    <span class="font-monospace">{{ substr($athlete->aadhaar_number, 0, 4) }}****{{ substr($athlete->aadhaar_number, -4) }}</span>
                                @else
                                    Not provided
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">KYC Status</label>
                            <div>
                                <span class="badge bg-{{ $athlete->aadhaar_status === 'verified' ? 'success' : ($athlete->aadhaar_status === 'failed' ? 'danger' : 'warning') }}">
                                    {{ ucfirst(str_replace('_', ' ', $athlete->aadhaar_status)) }}
                                </span>
                            </div>
                        </div>

                        @if($athlete->aadhaar_ref)
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Aadhaar Reference</label>
                            <div class="fw-bold font-monospace">{{ $athlete->aadhaar_ref }}</div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Status & Actions -->
        <div class="col-lg-4">
            <!-- Photo Section -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Profile Photo</h6>
                </div>
                <div class="card-body text-center">
                    @if($athlete->photo && file_exists(storage_path('app/public/' . $athlete->photo)))
                        <img src="{{ asset('storage/' . $athlete->photo) }}" alt="{{ $athlete->name }}" class="img-fluid rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                    @elseif($athlete->aadhaar_photo)
                        <img src="{{ $athlete->aadhaar_photo }}" alt="{{ $athlete->name }}" class="img-fluid rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                        <small class="text-info d-block mb-2"><i class="fas fa-id-card me-1"></i>From KYC</small>
                    @else
                        <div class="bg-secondary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 150px; height: 150px; font-size: 3rem; color: white;">
                            {{ strtoupper(substr($athlete->name, 0, 1)) }}
                        </div>
                    @endif
                    <div class="fw-bold">{{ $athlete->name }}</div>
                </div>
            </div>
            
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Status</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label text-muted">Account Status</label>
                        <div>{!! $athlete->status_badge !!}</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted">Registration Source</label>
                        <div>{!! $athlete->source_badge !!}</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted">Approval Status</label>
                        <div>
                            @if($athlete->is_approved)
                                <span class="badge bg-success">
                                    <i class="fas fa-check-circle me-1"></i>Approved
                                </span>
                            @else
                                <span class="badge bg-warning">
                                    <i class="fas fa-clock me-1"></i>Pending Approval
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted">Email Verified</label>
                        <div>
                            @if($athlete->email_verified_at)
                                <span class="badge bg-success">
                                    <i class="fas fa-check-circle me-1"></i>Verified
                                </span>
                            @else
                                <span class="badge bg-warning">
                                    <i class="fas fa-exclamation-triangle me-1"></i>Not Verified
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Account Timeline</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label text-muted">Registered</label>
                        <div class="fw-bold">{{ $athlete->created_at->format('M d, Y H:i') }}</div>
                        <small class="text-muted">{{ $athlete->created_at ? $athlete->created_at->diffForHumans() : 'Unknown' }}</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted">Last Updated</label>
                        <div class="fw-bold">{{ $athlete->updated_at->format('M d, Y H:i') }}</div>
                        <small class="text-muted">{{ $athlete->updated_at ? $athlete->updated_at->diffForHumans() : 'Unknown' }}</small>
                    </div>
                    @if($athlete->imported_at)
                    <div class="mb-3">
                        <label class="form-label text-muted">Imported</label>
                        <div class="fw-bold">{{ $athlete->imported_at->format('M d, Y H:i') }}</div>
                        <small class="text-muted">{{ $athlete->imported_at ? $athlete->imported_at->diffForHumans() : 'Unknown' }}</small>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            @if(\App\Services\AuthService::isSuperAdmin() || \App\Services\AuthService::isStateAdmin())
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
                </div>
                <div class="card-body">
                    @if((\App\Services\AuthService::isSuperAdmin() || \App\Services\AuthService::isStateAdmin()) && !$athlete->is_approved && $athlete->aadhaar_status === 'verified')
                    <form method="POST" action="{{ route('admin.applications.approve', $athlete) }}" class="mb-2">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm w-100" onclick="return confirm('Approve this athlete?')">
                            <i class="fas fa-check me-2"></i>Approve Athlete
                        </button>
                    </form>
                    @endif
                    
                    @if(\App\Services\AuthService::isSuperAdmin() || \App\Services\AuthService::isStateAdmin())
                    @if($athlete->status === 'active')
                    <form method="POST" action="{{ route('admin.athlete-management.bulk-action') }}" class="mb-2">
                        @csrf
                        <input type="hidden" name="action" value="suspend">
                        <input type="hidden" name="athlete_ids[]" value="{{ $athlete->id }}">
                        <button type="submit" class="btn btn-warning btn-sm w-100" onclick="return confirm('Suspend this athlete?')">
                            <i class="fas fa-ban me-2"></i>Suspend Athlete
                        </button>
                    </form>
                    @else
                    <form method="POST" action="{{ route('admin.athlete-management.bulk-action') }}" class="mb-2">
                        @csrf
                        <input type="hidden" name="action" value="activate">
                        <input type="hidden" name="athlete_ids[]" value="{{ $athlete->id }}">
                        <button type="submit" class="btn btn-success btn-sm w-100" onclick="return confirm('Activate this athlete?')">
                            <i class="fas fa-check me-2"></i>Activate Athlete
                        </button>
                    </form>
                    @endif
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<style>
.min-width-0 {
    min-width: 0;
}
.text-break {
    word-break: break-word;
}
@media (max-width: 576px) {
    .btn-group-sm .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
    }
}
</style>

<script>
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