@extends('layouts.athlete')

@section('title', 'Dashboard - Bihar Sports')
@section('page-title', 'Dashboard')

@section('styles')
<style>
.dashboard-container {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    padding: 20px 0;
}

.athlete-profile-card {
    background: white;
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}

.athlete-avatar {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #fff;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    position: relative;
}

.athlete-avatar-placeholder {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 3rem;
    font-weight: bold;
    border: 4px solid #fff;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.status-card {
    background: white;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    margin-bottom: 20px;
    position: relative;
    overflow: hidden;
}

.status-card.academy {
    background: linear-gradient(135deg, #ff9a56 0%, #ff6b35 100%);
    color: white;
}

.status-card.coach {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.status-card.kyc {
    background: linear-gradient(135deg, #4ecdc4 0%, #44a08d 100%);
    color: white;
}

.status-card-icon {
    position: absolute;
    top: 20px;
    right: 20px;
    width: 50px;
    height: 50px;
    background: rgba(255,255,255,0.2);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}

.achievement-card {
    background: white;
    border-radius: 15px;
    padding: 20px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    margin-bottom: 15px;
    border-left: 4px solid #ffd700;
}

.achievement-medal {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #ffd700 0%, #ffb347 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
}

.upcoming-events-panel {
    background: white;
    border-radius: 20px;
    padding: 25px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    height: fit-content;
}

.event-countdown {
    text-align: center;
    padding: 20px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 15px;
    color: white;
    margin-bottom: 20px;
}

.countdown-item {
    display: inline-block;
    margin: 0 10px;
    text-align: center;
}

.countdown-number {
    font-size: 2rem;
    font-weight: bold;
    display: block;
}

.countdown-label {
    font-size: 0.8rem;
    opacity: 0.8;
}

.quick-action-btn {
    background: white;
    border: none;
    border-radius: 15px;
    padding: 20px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    text-decoration: none;
    color: #333;
    display: block;
    text-align: center;
    transition: all 0.3s ease;
    margin-bottom: 15px;
}

.quick-action-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    color: #333;
}

.quick-action-btn.assessment {
    background: linear-gradient(135deg, #e91e63 0%, #ad1457 100%);
    color: white;
}

.quick-action-btn.feedback {
    background: linear-gradient(135deg, #9c27b0 0%, #673ab7 100%);
    color: white;
}

.quick-action-btn.calendar {
    background: linear-gradient(135deg, #2196f3 0%, #1976d2 100%);
    color: white;
}

.quick-action-btn.training {
    background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%);
    color: white;
}

.sidebar-nav {
    background: rgba(255,255,255,0.95);
    border-radius: 20px;
    padding: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    margin-bottom: 20px;
}

.nav-item {
    padding: 12px 15px;
    margin-bottom: 8px;
    border-radius: 10px;
    color: #666;
    text-decoration: none;
    display: flex;
    align-items: center;
    transition: all 0.3s ease;
}

.nav-item:hover, .nav-item.active {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    text-decoration: none;
}

.nav-item i {
    margin-right: 10px;
    width: 20px;
}
</style>
@endsection

@section('content')
@if($athlete->is_suspended)
<div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
    <i class="fas fa-exclamation-triangle me-2"></i>
    <strong>Account Suspended:</strong> Your account has been suspended. Please contact the administrator for assistance.
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="dashboard-container">
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-2">
                <!-- Athlete Profile Card -->
                <div class="athlete-profile-card text-center">
                    @if($athlete->hasPhoto())
                        <img src="{{ $athlete->photo_url }}" alt="{{ $athlete->name }}" class="athlete-avatar mb-3">
                    @elseif($athlete->aadhaar_photo)
                        <img src="{{ $athlete->aadhaar_photo }}" alt="{{ $athlete->name }}" class="athlete-avatar mb-3">
                    @else
                        <div class="athlete-avatar-placeholder mb-3">
                            {{ strtoupper(substr($athlete->name, 0, 1)) }}
                        </div>
                    @endif
                    
                    <h4 class="fw-bold mb-1">{{ $athlete->full_name ?: $athlete->name }}</h4>
                    <p class="text-muted mb-2">{{ $athlete->unique_id }}</p>
                    @if($athlete->sports)
                        @php
                            $sports = is_array($athlete->sports) ? $athlete->sports : json_decode($athlete->sports, true);
                        @endphp
                        @if(is_array($sports) && count($sports) > 0)
                            <p class="text-primary fw-semibold">{{ implode(', ', array_slice($sports, 0, 2)) }}</p>
                        @endif
                    @endif
                    <small class="text-muted">Upload photograph (Max size 1MB)</small>
                </div>

                <!-- Navigation -->
                <div class="sidebar-nav">
                    <a href="{{ route('athlete.dashboard') }}" class="nav-item active">
                        <i class="fas fa-th-large"></i> DASHBOARD
                    </a>
                    <a href="#" class="nav-item">
                        <i class="fas fa-trophy"></i> ACHIEVEMENT
                    </a>
                    <a href="{{ route('athlete.profile') }}" class="nav-item">
                        <i class="fas fa-user"></i> PROFILE
                    </a>
                    <a href="#" class="nav-item">
                        <i class="fas fa-headset"></i> SUPPORT
                    </a>
                    <a href="#" class="nav-item">
                        <i class="fas fa-dumbbell"></i> TRAINING INFO
                    </a>
                    <a href="#" class="nav-item">
                        <i class="fas fa-file-alt"></i> FORM 5
                    </a>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-7">
                <!-- Dashboard Header -->
                <div class="d-flex align-items-center mb-4">
                    <i class="fas fa-th-large me-3" style="font-size: 1.5rem; color: white;"></i>
                    <h2 class="text-white fw-bold mb-0">DASHBOARD</h2>
                </div>

                <!-- Status Cards Row -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="status-card academy">
                            <div class="status-card-icon">
                                <i class="fas fa-school"></i>
                            </div>
                            <p class="mb-1 opacity-75">CURRENT ACADEMY</p>
                            <h5 class="fw-bold mb-0">
                                @if($athlete->academy)
                                    {{ $athlete->academy->name }}
                                @else
                                    Not Assigned
                                @endif
                            </h5>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="status-card coach">
                            <div class="status-card-icon">
                                <i class="fas fa-user-tie"></i>
                            </div>
                            <p class="mb-1 opacity-75">CURRENT COACH</p>
                            <h5 class="fw-bold mb-0">
                                @if($athlete->coach)
                                    {{ $athlete->coach->name }}
                                @else
                                    Not Assigned
                                @endif
                            </h5>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="status-card kyc">
                            <div class="status-card-icon">
                                <i class="fas fa-id-card"></i>
                            </div>
                            <p class="mb-1 opacity-75">AADHAAR</p>
                            <h5 class="fw-bold mb-0">Verified ✓</h5>
                        </div>
                    </div>
                </div>

                <!-- Achievement Detail Section -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="text-white fw-bold mb-0">ACHIEVEMENT DETAIL</h4>
                    <button class="btn btn-primary">VIEW DETAILS</button>
                </div>

                <!-- Achievement Cards -->
                <div class="row">
                    @if($athlete->achievements && count($athlete->achievements) > 0)
                        @foreach(array_slice($athlete->achievements, 0, 3) as $achievement)
                        <div class="col-md-4 mb-3">
                            <div class="achievement-card">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="achievement-medal me-3">
                                        <i class="fas fa-medal"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-0">{{ $achievement['title'] ?? 'Achievement' }}</h6>
                                    </div>
                                </div>
                                <div class="row text-center">
                                    <div class="col-6">
                                        <small class="text-muted d-block">CATEGORY</small>
                                        <strong>{{ $achievement['event'] ?? 'Event' }}</strong>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted d-block">REPRESENTED</small>
                                        <strong>{{ $athlete->getStateName() }}</strong>
                                    </div>
                                </div>
                                <hr>
                                <div class="row text-center">
                                    <div class="col-6">
                                        <small class="text-muted d-block">EVENT</small>
                                        <strong>{{ $achievement['position'] ?? 'Position' }}</strong>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted d-block">VENUE</small>
                                        <strong>{{ $achievement['year'] ?? 'Year' }}</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="col-md-4 mb-3">
                            <div class="achievement-card">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="achievement-medal me-3">
                                        <i class="fas fa-medal"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-0">No Achievements Yet</h6>
                                    </div>
                                </div>
                                <div class="text-center">
                                    <p class="text-muted mb-0">Add your achievements in profile</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right Sidebar -->
            <div class="col-lg-3">
                <!-- Upcoming Events -->
                <div class="upcoming-events-panel">
                    <h5 class="fw-bold mb-3">UPCOMING EVENTS</h5>
                    
                    <!-- Event Countdown -->
                    <div class="event-countdown">
                        <div class="mb-3">
                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='60' height='60' viewBox='0 0 24 24' fill='white'%3E%3Cpath d='M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z'/%3E%3C/svg%3E" alt="Event" class="mb-2">
                            <h6 class="fw-bold mb-1">20th Asian Games</h6>
                            <small>Aichi-Nagoya 2026</small>
                        </div>
                        
                        <div class="d-flex justify-content-center">
                            <div class="countdown-item">
                                <span class="countdown-number">248</span>
                                <span class="countdown-label">Days</span>
                            </div>
                            <div class="countdown-item">
                                <span class="countdown-number">12</span>
                                <span class="countdown-label">Hours</span>
                            </div>
                            <div class="countdown-item">
                                <span class="countdown-number">31</span>
                                <span class="countdown-label">Minutes</span>
                            </div>
                            <div class="countdown-item">
                                <span class="countdown-number">53</span>
                                <span class="countdown-label">Seconds</span>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Links -->
                    <h6 class="fw-bold mb-3">QUICK LINKS</h6>
                    
                    <a href="#" class="quick-action-btn assessment">
                        <i class="fas fa-clipboard-check mb-2" style="font-size: 1.5rem;"></i>
                        <div class="fw-bold">ASSESSMENT</div>
                    </a>
                    
                    <a href="#" class="quick-action-btn feedback">
                        <i class="fas fa-clock mb-2" style="font-size: 1.5rem;"></i>
                        <div class="fw-bold">FEEDBACK</div>
                    </a>
                    
                    <a href="#" class="quick-action-btn calendar">
                        <i class="fas fa-calendar mb-2" style="font-size: 1.5rem;"></i>
                        <div class="fw-bold">CALENDAR</div>
                    </a>
                    
                    <a href="#" class="quick-action-btn training">
                        <i class="fas fa-dumbbell mb-2" style="font-size: 1.5rem;"></i>
                        <div class="fw-bold">TRAINING</div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection