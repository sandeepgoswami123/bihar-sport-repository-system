@extends('layouts.athlete-modern')

@section('title', 'Dashboard - Bihar Sports')

@section('content')
@if($athlete->is_suspended)
<div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
    <i class="fas fa-exclamation-triangle me-2"></i>
    <strong>Account Suspended:</strong> Your account has been suspended. Please contact the administrator for assistance.
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<!-- Professional Dashboard Header -->
<div class="gov-header">
    <div class="gov-header-content">
        <div class="gov-title-section">
            <div class="gov-icon">
                <i class="fas fa-tachometer-alt"></i>
            </div>
            <div class="gov-title-text">
                <h1>Athlete Dashboard</h1>
                <p>Bihar Sports Repository Management System</p>
            </div>
        </div>
        <div class="gov-user-info">
            <div class="user-details">
                <span class="user-name">{{ $athlete->name }}</span>
                <span class="user-id">ID: {{ $athlete->unique_id }}</span>
            </div>
        </div>
    </div>
</div>

<!-- Status Overview Cards -->
<div class="gov-cards-grid">
    <div class="gov-card">
        <div class="gov-card-header">
            <i class="fas fa-user-check"></i>
            <span>Profile Status</span>
        </div>
        <div class="gov-card-body">
            @php
                $fields = ['phone', 'blood_group', 'height', 'weight', 'bio', 'achievements'];
                $completed = array_filter($fields, fn($f) => $athlete->$f);
                $percentage = round((count($completed) / count($fields)) * 100);
            @endphp
            <div class="progress-indicator">
                <div class="progress-circle" data-progress="{{ $percentage }}">
                    <span>{{ $percentage }}%</span>
                </div>
                <div class="progress-text">
                    <strong>{{ count($completed) }}/{{ count($fields) }}</strong>
                    <small>Fields Completed</small>
                </div>
            </div>
            <a href="{{ route('athlete.profile') }}" class="gov-btn gov-btn-primary">Update Profile</a>
        </div>
    </div>

    <div class="gov-card">
        <div class="gov-card-header">
            <i class="fas fa-graduation-cap"></i>
            <span>Training Academy</span>
        </div>
        <div class="gov-card-body">
            @if($athlete->academy)
                <div class="info-item">
                    <strong>{{ $athlete->academy->name }}</strong>
                    <span class="status-badge status-active">Active</span>
                </div>
                <small class="text-muted">{{ $athlete->academy->location ?? 'Bihar' }}</small>
            @else
                <div class="empty-state">
                    <i class="fas fa-plus-circle"></i>
                    <span>No Academy Assigned</span>
                    <small>Contact administrator</small>
                </div>
            @endif
        </div>
    </div>

    <div class="gov-card">
        <div class="gov-card-header">
            <i class="fas fa-user-tie"></i>
            <span>Personal Coach</span>
        </div>
        <div class="gov-card-body">
            @if($athlete->coach)
                <div class="info-item">
                    <strong>{{ $athlete->coach->name }}</strong>
                    <span class="status-badge status-available">Available</span>
                </div>
                <small class="text-muted">Professional Coach</small>
            @else
                <div class="empty-state">
                    <i class="fas fa-user-plus"></i>
                    <span>No Coach Assigned</span>
                    <small>Request assignment</small>
                </div>
            @endif
        </div>
    </div>

    <div class="gov-card">
        <div class="gov-card-header">
            <i class="fas fa-shield-check"></i>
            <span>Verification Status</span>
        </div>
        <div class="gov-card-body">
            <div class="verification-list">
                <div class="verification-item">
                    <i class="fas fa-check-circle text-success"></i>
                    <span>Aadhaar Verified</span>
                </div>
                <div class="verification-item">
                    <i class="fas fa-check-circle text-success"></i>
                    <span>Phone Verified</span>
                </div>
                <div class="verification-item">
                    <i class="fas fa-{{ $athlete->photo ? 'check-circle text-success' : 'clock text-warning' }}"></i>
                    <span>Photo {{ $athlete->photo ? 'Verified' : 'Pending' }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Achievements Section -->
<div class="gov-section">
    <div class="gov-section-header">
        <h2><i class="fas fa-trophy"></i> Achievement Portfolio</h2>
        <a href="{{ route('athlete.profile') }}" class="gov-btn gov-btn-outline">Manage Achievements</a>
    </div>
    
    <div class="gov-achievements-grid">
        @if($athlete->achievements && is_array($athlete->achievements) && count(array_filter($athlete->achievements)) > 0)
            @foreach(array_slice(array_filter($athlete->achievements), 0, 3) as $index => $achievement)
            <div class="achievement-card">
                <div class="achievement-rank">
                    <div class="rank-badge rank-{{ $index + 1 }}">
                        @if($index == 0) <i class="fas fa-crown"></i>
                        @elseif($index == 1) <i class="fas fa-medal"></i>
                        @else <i class="fas fa-trophy"></i>
                        @endif
                    </div>
                    <span class="rank-number">#{{ $index + 1 }}</span>
                </div>
                <div class="achievement-details">
                    <h3>{{ $achievement['title'] ?? 'Achievement Title' }}</h3>
                    <p><i class="fas fa-calendar-alt me-1"></i>{{ $achievement['event'] ?? 'Competition Event' }}</p>
                    <div class="achievement-meta">
                        <span class="meta-item"><i class="fas fa-award me-1"></i><strong>Position:</strong> {{ $achievement['position'] ?? '1st' }}</span>
                        <span class="meta-item"><i class="fas fa-calendar me-1"></i><strong>Year:</strong> {{ $achievement['year'] ?? date('Y') }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        @else
            <div class="empty-achievements">
                <div class="empty-icon">
                    <i class="fas fa-trophy"></i>
                </div>
                <h3>No Achievements Added</h3>
                <p>Start building your achievement portfolio</p>
                <a href="{{ route('athlete.profile') }}" class="gov-btn gov-btn-primary">Add Achievement</a>
            </div>
        @endif
    </div>
</div>

<!-- Physical & Training Profile -->
<div class="gov-section">
    <div class="gov-section-header">
        <h2><i class="fas fa-heartbeat"></i> Physical & Training Profile</h2>
        <a href="{{ route('athlete.profile') }}" class="gov-btn gov-btn-outline">Update Details</a>
    </div>
    
    <div class="gov-info-grid">
        <div class="info-card">
            <h3><i class="fas fa-ruler-combined"></i> Physical Statistics</h3>
            <div class="info-rows">
                <div class="info-row">
                    <span class="label">Height:</span>
                    <span class="value">{{ $athlete->height ? $athlete->height . ' cm' : 'Not Set' }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Weight:</span>
                    <span class="value">{{ $athlete->weight ? $athlete->weight . ' kg' : 'Not Set' }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Blood Group:</span>
                    <span class="value">{{ $athlete->blood_group ?? 'Not Set' }}</span>
                </div>
                <div class="info-row">
                    <span class="label">BMI:</span>
                    <span class="value">
                        @if($athlete->height && $athlete->weight)
                            {{ number_format($athlete->weight / (($athlete->height/100) * ($athlete->height/100)), 1) }}
                        @else
                            Not Calculated
                        @endif
                    </span>
                </div>
            </div>
        </div>

        <div class="info-card">
            <h3><i class="fas fa-dumbbell"></i> Training Information</h3>
            <div class="info-rows">
                <div class="info-row">
                    <span class="label">Academy:</span>
                    <span class="value">{{ $athlete->academy ? $athlete->academy->name : 'Not Assigned' }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Coach:</span>
                    <span class="value">{{ $athlete->coach ? $athlete->coach->name : 'Not Assigned' }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Education:</span>
                    <span class="value">{{ $athlete->education ? 'Updated' : 'Pending' }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Languages:</span>
                    <span class="value">{{ $athlete->languages && is_array($athlete->languages) ? count($athlete->languages) : '0' }} Known</span>
                </div>
            </div>
        </div>

        <div class="info-card">
            <h3><i class="fas fa-stethoscope"></i> Health & Medical</h3>
            <div class="info-rows">
                <div class="info-row">
                    <span class="label">Medical History:</span>
                    <span class="value">{{ $athlete->medical_history ? 'Updated' : 'Pending' }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Fitness Status:</span>
                    <span class="value">Good</span>
                </div>
                <div class="info-row">
                    <span class="label">Kit Status:</span>
                    <span class="value">{{ $athlete->kit_details ? 'Complete' : 'Pending' }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Equipment:</span>
                    <span class="value">{{ $athlete->kit_details ? 'Available' : 'Required' }}</span>
                </div>
            </div>
        </div>
    </div>
<!-- Quick Actions Section -->
<div class="gov-section">
    <div class="gov-section-header">
        <h2><i class="fas fa-bolt"></i> Quick Actions</h2>
    </div>
    
    <div class="gov-cards-grid">
        <div class="gov-card">
            <div class="gov-card-header">
                <i class="fas fa-clipboard-check"></i>
                <span>Assessment</span>
            </div>
            <div class="gov-card-body">
                <div class="empty-state">
                    <i class="fas fa-clipboard-check"></i>
                    <span>Performance Assessment</span>
                    <small>Track your progress</small>
                </div>
                <a href="#" class="gov-btn gov-btn-primary">Start Assessment</a>
            </div>
        </div>

        <div class="gov-card">
            <div class="gov-card-header">
                <i class="fas fa-calendar-alt"></i>
                <span>Training Schedule</span>
            </div>
            <div class="gov-card-body">
                <div class="empty-state">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Training Calendar</span>
                    <small>View upcoming sessions</small>
                </div>
                <a href="#" class="gov-btn gov-btn-primary">View Schedule</a>
            </div>
        </div>

        <div class="gov-card">
            <div class="gov-card-header">
                <i class="fas fa-comments"></i>
                <span>Feedback</span>
            </div>
            <div class="gov-card-body">
                <div class="empty-state">
                    <i class="fas fa-comments"></i>
                    <span>Coach Feedback</span>
                    <small>Latest reviews</small>
                </div>
                <a href="#" class="gov-btn gov-btn-primary">View Feedback</a>
            </div>
        </div>

        <div class="gov-card">
            <div class="gov-card-header">
                <i class="fas fa-headset"></i>
                <span>Support</span>
            </div>
            <div class="gov-card-body">
                <div class="empty-state">
                    <i class="fas fa-headset"></i>
                    <span>Help & Support</span>
                    <small>Get assistance</small>
                </div>
                <a href="#" class="gov-btn gov-btn-primary">Contact Support</a>
            </div>
        </div>
    </div>
</div>
@endsection