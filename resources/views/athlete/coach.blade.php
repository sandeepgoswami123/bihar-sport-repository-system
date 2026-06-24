@extends('layouts.athlete-modern')

@section('title', 'My Coach - Bihar Sports')

@section('content')
<!-- Header -->
<div class="gov-header">
    <div class="gov-header-content">
        <div class="gov-title-section">
            <div class="gov-icon">
                <i class="fas fa-user-tie"></i>
            </div>
            <div class="gov-title-text">
                <h1>My Coach</h1>
                <p>View your assigned coach details</p>
            </div>
        </div>
        @if($athlete->coach)
            <span class="badge bg-success" style="padding: 8px 16px; font-size: 13px;">
                <i class="fas fa-check-circle me-1"></i> Assigned
            </span>
        @endif
    </div>
</div>

@if($athlete->coach)
<!-- Coach Details -->
<div class="gov-section">
    <div class="gov-section-header">
        <h2><i class="fas fa-user-tie"></i> Coach Information</h2>
    </div>
    
    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="gov-card">
                <div class="gov-card-body text-center" style="padding: 32px 24px;">
                    @if($athlete->coach->hasPhoto())
                        <img src="{{ $athlete->coach->photo_url }}" alt="{{ $athlete->coach->name }}" 
                             style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 3px solid var(--gov-primary); box-shadow: 0 4px 12px rgba(0,0,0,0.1); margin-bottom: 16px;">
                    @elseif($athlete->coach->aadhaar_photo)
                        <img src="{{ $athlete->coach->aadhaar_photo }}" alt="{{ $athlete->coach->name }}" 
                             style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 3px solid var(--gov-primary); box-shadow: 0 4px 12px rgba(0,0,0,0.1); margin-bottom: 16px;">
                    @else
                        <div style="width: 120px; height: 120px; border-radius: 50%; background: var(--gov-primary); display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; border: 3px solid white; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                            <span style="font-size: 48px; font-weight: 600; color: white;">{{ strtoupper(substr($athlete->coach->name, 0, 1)) }}</span>
                        </div>
                    @endif
                    
                    <h3 style="font-size: 18px; font-weight: 600; color: var(--gov-dark); margin-bottom: 4px;">
                        {{ $athlete->coach->name }}
                    </h3>
                    <p style="font-size: 13px; color: var(--gov-secondary); margin-bottom: 8px;">
                        <i class="fas fa-id-card me-1"></i>{{ $athlete->coach->unique_id }}
                    </p>
                    <span class="badge bg-primary" style="font-size: 11px;">
                        <i class="fas fa-chalkboard-teacher me-1"></i>Professional Coach
                    </span>
                </div>
            </div>
        </div>
        
        <div class="col-lg-8 mb-4">
            <div class="gov-card">
                <div class="gov-card-header">
                    <i class="fas fa-info-circle"></i>
                    <span>Personal Details</span>
                </div>
                <div class="gov-card-body">
                    <div class="info-rows">
                        <div class="info-row">
                            <span class="label"><i class="fas fa-user me-1"></i>Full Name:</span>
                            <span class="value">{{ $athlete->coach->full_name ?: $athlete->coach->name }}</span>
                        </div>
                        <div class="info-row">
                            <span class="label"><i class="fas fa-envelope me-1"></i>Email:</span>
                            <span class="value">{{ $athlete->coach->email }}</span>
                        </div>
                        @if($athlete->coach->phone)
                        <div class="info-row">
                            <span class="label"><i class="fas fa-phone me-1"></i>Phone:</span>
                            <span class="value">{{ $athlete->coach->formatted_phone }}</span>
                        </div>
                        @endif
                        @if($athlete->coach->gender)
                        <div class="info-row">
                            <span class="label"><i class="fas fa-venus-mars me-1"></i>Gender:</span>
                            <span class="value">{{ $athlete->coach->gender_display }}</span>
                        </div>
                        @endif
                        <div class="info-row">
                            <span class="label"><i class="fas fa-map-marker-alt me-1"></i>State:</span>
                            <span class="value">{{ $athlete->coach->getStateName() }}</span>
                        </div>
                        @if($athlete->coach->blood_group)
                        <div class="info-row">
                            <span class="label"><i class="fas fa-tint me-1"></i>Blood Group:</span>
                            <span class="value">{{ $athlete->coach->blood_group }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            
            @if($athlete->coach->bio)
            <div class="gov-card mt-3">
                <div class="gov-card-header">
                    <i class="fas fa-quote-left"></i>
                    <span>About Coach</span>
                </div>
                <div class="gov-card-body">
                    <p style="font-size: 13px; color: var(--gov-dark); line-height: 1.6; margin: 0;">
                        {{ $athlete->coach->bio }}
                    </p>
                </div>
            </div>
            @endif
            
            @if($athlete->coach->academy)
            <div class="gov-card mt-3">
                <div class="gov-card-header">
                    <i class="fas fa-graduation-cap"></i>
                    <span>Academy Affiliation</span>
                </div>
                <div class="gov-card-body">
                    <div class="info-rows">
                        <div class="info-row">
                            <span class="label"><i class="fas fa-building me-1"></i>Academy:</span>
                            <span class="value">{{ $athlete->coach->academy->name }}</span>
                        </div>
                        <div class="info-row">
                            <span class="label"><i class="fas fa-map-marker-alt me-1"></i>Location:</span>
                            <span class="value">{{ $athlete->coach->academy->location ?? 'Bihar' }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@else
<!-- No Coach Assigned -->
<div class="empty-achievements">
    <div class="empty-icon">
        <i class="fas fa-user-tie"></i>
    </div>
    <h3>No Coach Assigned</h3>
    <p>You don't have a coach assigned yet. Please contact your academy or administrator for coach assignment.</p>
    <a href="{{ route('athlete.profile') }}" class="gov-btn gov-btn-primary">
        <i class="fas fa-user-edit me-1"></i> Update Profile
    </a>
</div>
@endif
@endsection
