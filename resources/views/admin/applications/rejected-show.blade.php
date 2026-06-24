@extends('layouts.admin')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Rejected Athlete Details</h1>
        <a href="{{ route('admin.applications.rejected') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Rejected List
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Athlete Information</h6>
                    <span class="badge bg-danger fs-6">
                        <i class="fas fa-times-circle me-1"></i>REJECTED
                    </span>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Name</label>
                                <p class="form-control-plaintext">{{ $rejectedAthlete->name }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Email</label>
                                <p class="form-control-plaintext">{{ $rejectedAthlete->email }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Phone</label>
                                <p class="form-control-plaintext">{{ $rejectedAthlete->phone ?: 'Not provided' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">State (from KYC)</label>
                                <p class="form-control-plaintext">{{ $rejectedAthlete->getStateName() }}</p>
                                @if($rejectedAthlete->aadhaar_data && isset($rejectedAthlete->aadhaar_data['split_address']['state']))
                                    <small class="text-info"><i class="fas fa-id-card me-1"></i>From Aadhaar verification</small>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Additional State Selected</label>
                                <p class="form-control-plaintext">{{ $rejectedAthlete->getSelectedStateName() ?? 'Not selected' }}</p>
                                @if($rejectedAthlete->state_id)
                                    <small class="text-success"><i class="fas fa-plus-circle me-1"></i>Additional selection</small>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Additional Documents</label>
                                @if($rejectedAthlete->documents)
                                    @php
                                        $docs = $rejectedAthlete->documents;
                                    @endphp
                                    @if(is_array($docs) && count($docs) > 0)
                                        <div class="border rounded p-3 bg-light">
                                            <div class="fw-bold mb-2">{{ count($docs) }} document(s) were uploaded</div>
                                            @foreach($docs as $key => $docPath)
                                                <div class="d-flex align-items-center mb-2">
                                                    <i class="fas fa-file-alt text-primary me-2"></i>
                                                    <div class="flex-grow-1">
                                                        <div class="fw-bold">Document {{ $key + 1 }}</div>
                                                        <small class="text-muted">{{ basename($docPath) }}</small>
                                                    </div>
                                                </div>
                                            @endforeach
                                            <small class="text-success"><i class="fas fa-upload me-1"></i>Additional documents uploaded during registration</small>
                                        </div>
                                    @else
                                        <p class="form-control-plaintext text-muted">No additional documents were uploaded</p>
                                    @endif
                                @else
                                    <p class="form-control-plaintext text-muted">No additional documents were uploaded</p>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Registration Source</label>
                                <p class="form-control-plaintext">
                                    <span class="badge bg-{{ $rejectedAthlete->source === 'google' ? 'info' : 'primary' }}">
                                        {{ ucfirst($rejectedAthlete->source) }}
                                    </span>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Aadhaar Number</label>
                                <p class="form-control-plaintext">{{ $rejectedAthlete->aadhaar_number ?: 'Not provided' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if($rejectedAthlete->aadhaar_data)
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">KYC Information</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        @if(isset($rejectedAthlete->aadhaar_data['name']))
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Aadhaar Name</label>
                                <p class="form-control-plaintext">{{ $rejectedAthlete->aadhaar_data['name'] }}</p>
                            </div>
                        </div>
                        @endif
                        @if(isset($rejectedAthlete->aadhaar_data['dob']))
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Date of Birth</label>
                                <p class="form-control-plaintext">{{ $rejectedAthlete->aadhaar_data['dob'] }}</p>
                            </div>
                        </div>
                        @endif
                        @if(isset($rejectedAthlete->aadhaar_data['gender']))
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Gender</label>
                                @php
                                    $genderValue = $rejectedAthlete->aadhaar_data['gender'];
                                    $genderDisplay = match(strtolower($genderValue)) {
                                        'm', 'male' => 'Male',
                                        'f', 'female' => 'Female',
                                        'o', 'other' => 'Other',
                                        default => ucfirst($genderValue)
                                    };
                                @endphp
                                <p class="form-control-plaintext">{{ $genderDisplay }}</p>
                            </div>
                        </div>
                        @endif
                        @if(isset($rejectedAthlete->aadhaar_data['care_of']))
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Care Of</label>
                                <p class="form-control-plaintext">{{ $rejectedAthlete->aadhaar_data['care_of'] }}</p>
                            </div>
                        </div>
                        @endif
                        @if(isset($rejectedAthlete->aadhaar_data['address']))
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Address</label>
                                <p class="form-control-plaintext">{{ $rejectedAthlete->aadhaar_data['address'] }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Rejection Details</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Rejected Date</label>
                        <p class="form-control-plaintext">{{ $rejectedAthlete->rejected_at->format('M d, Y H:i A') }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Original Registration Date</label>
                        <p class="form-control-plaintext">
                            {{ $rejectedAthlete->original_created_at ? $rejectedAthlete->original_created_at->format('M d, Y H:i A') : 'Not available' }}
                        </p>
                    </div>
                    @if($rejectedAthlete->rejection_reason)
                    <div class="mb-3">
                        <label class="form-label fw-bold">Rejection Reason</label>
                        <p class="form-control-plaintext">{{ $rejectedAthlete->rejection_reason }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Status Information</h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Account Status:</strong> Permanently Rejected
                    </div>
                    <p class="text-muted small">
                        This athlete's registration was rejected and moved to the rejected list. 
                        The email address is now available for new registrations.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection