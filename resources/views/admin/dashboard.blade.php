@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
@if(\App\Services\AuthService::isStateAdmin())
<style>
    :root {
        --federation-admin-primary: #1e40af;
        --federation-admin-secondary: #3b82f6;
        --federation-admin-accent: #60a5fa;
    }
    .border-left-primary { border-left-color: var(--federation-admin-primary) !important; }
    .text-primary { color: var(--federation-admin-primary) !important; }
    .btn-primary { background-color: var(--federation-admin-primary); border-color: var(--federation-admin-primary); }
    .btn-outline-primary { color: var(--federation-admin-primary); border-color: var(--federation-admin-primary); }
    .btn-outline-primary:hover { background-color: var(--federation-admin-primary); border-color: var(--federation-admin-primary); }
    .card-header .text-primary { color: var(--federation-admin-primary) !important; }
    .border-left-info { border-left-color: var(--federation-admin-secondary) !important; }
    .text-info { color: var(--federation-admin-secondary) !important; }
</style>
@endif

<!-- Enhanced Government Dashboard -->
<div class="container-fluid">
    <!-- Header Section -->
    <div class="gov-header-section mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="d-flex align-items-center">
                    <div class="gov-emblem me-3">
                        <i class="fas fa-shield-alt text-primary" style="font-size: 2.5rem;"></i>
                    </div>
                    <div>
                        <h1 class="gov-title mb-1">Bihar Sports Repository</h1>
                        <h2 class="gov-subtitle mb-0">Administrative Dashboard</h2>
                        <p class="gov-welcome mb-0">Welcome, {{ \App\Services\AuthService::user()->name }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <!-- Events Carousel -->
                <div class="events-carousel-container">
                    <div id="eventsCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
                        <div class="carousel-indicators">
                            <button type="button" data-bs-target="#eventsCarousel" data-bs-slide-to="0" class="active"></button>
                            <button type="button" data-bs-target="#eventsCarousel" data-bs-slide-to="1"></button>
                            <button type="button" data-bs-target="#eventsCarousel" data-bs-slide-to="2"></button>
                        </div>
                        <div class="carousel-inner">
                            <!-- Upcoming Events Slide -->
                            <div class="carousel-item active">
                                <div class="event-slide upcoming">
                                    <div class="event-header">
                                        <i class="fas fa-calendar-plus"></i>
                                        <span>Upcoming Events</span>
                                    </div>
                                    <div class="event-count">{{ $stats['upcoming_events'] ?? 5 }}</div>
                                    <div class="event-desc">Events scheduled</div>
                                    <div class="event-date">Next: {{ now()->addDays(7)->format('M d') }}</div>
                                </div>
                            </div>
                            <!-- Past Events Slide -->
                            <div class="carousel-item">
                                <div class="event-slide past">
                                    <div class="event-header">
                                        <i class="fas fa-history"></i>
                                        <span>Past Events</span>
                                    </div>
                                    <div class="event-count">{{ $stats['past_events'] ?? 12 }}</div>
                                    <div class="event-desc">Events completed</div>
                                    <div class="event-date">Last: {{ now()->subDays(3)->format('M d') }}</div>
                                </div>
                            </div>
                            <!-- Tournaments Slide -->
                            <div class="carousel-item">
                                <div class="event-slide tournaments">
                                    <div class="event-header">
                                        <i class="fas fa-trophy"></i>
                                        <span>Tournaments</span>
                                    </div>
                                    <div class="event-count">{{ $stats['total_tournaments'] ?? 8 }}</div>
                                    <div class="event-desc">Active tournaments</div>
                                    <div class="event-date">Season 2024</div>
                                </div>
                            </div>
                        </div>
                        <button class="carousel-control-prev enhanced-nav" type="button" data-bs-target="#eventsCarousel" data-bs-slide="prev">
                            <div class="nav-arrow-container">
                                <i class="fas fa-chevron-left"></i>
                            </div>
                        </button>
                        <button class="carousel-control-next enhanced-nav" type="button" data-bs-target="#eventsCarousel" data-bs-slide="next">
                            <div class="nav-arrow-container">
                                <i class="fas fa-chevron-right"></i>
                            </div>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show gov-alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Enhanced Stats Cards -->
    <div class="row mb-4">
        <!-- Primary Stats -->
        <div class="col-xl-3 col-lg-4 col-md-6 mb-3">
            <div class="gov-stat-card primary">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">{{ number_format($stats['total_athletes']) }}</div>
                    <div class="stat-label">
                        @if(\App\Services\AuthService::isStateAdmin())
                            State Athletes
                        @else
                            Total Athletes
                        @endif
                    </div>
                    <div class="stat-trend">
                        <i class="fas fa-arrow-up text-success"></i>
                        <span class="text-success">+12% from last month</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-4 col-md-6 mb-3">
            <div class="gov-stat-card danger">
                <div class="stat-icon">
                    <i class="fas fa-user-times"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">{{ number_format($stats['inactive_athletes']) }}</div>
                    <div class="stat-label">Inactive Athletes</div>
                    <div class="stat-trend">
                        <i class="fas fa-arrow-down text-success"></i>
                        <span class="text-success">-3% this month</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-4 col-md-6 mb-3">
            <div class="gov-stat-card success">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">{{ number_format($stats['verified_athletes']) }}</div>
                    <div class="stat-label">KYC Verified</div>
                    <div class="stat-trend">
                        <i class="fas fa-arrow-up text-success"></i>
                        <span class="text-success">+8% this week</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-4 col-md-6 mb-3">
            <div class="gov-stat-card info">
                <div class="stat-icon">
                    <i class="fas fa-user-check"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">{{ number_format($stats['approved_athletes']) }}</div>
                    <div class="stat-label">Approved Athletes</div>
                    <div class="stat-trend">
                        <i class="fas fa-percentage"></i>
                        <span class="text-info">{{ $stats['approval_rate'] }}% approval rate</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Stats Row -->
    <div class="row mb-4">
        <div class="col-xl-3 col-lg-4 col-md-6 mb-3">
            <div class="gov-stat-card warning">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">{{ number_format($stats['pending_approvals']) }}</div>
                    <div class="stat-label">Pending Approvals</div>
                    <div class="stat-trend">
                        <i class="fas fa-exclamation-triangle text-warning"></i>
                        <span class="text-warning">Needs attention</span>
                    </div>
                </div>
            </div>
        </div>

        @if(\App\Services\AuthService::isSuperAdmin())
        <div class="col-xl-3 col-lg-4 col-md-6 mb-3">
            <div class="gov-stat-card secondary">
                <div class="stat-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">{{ number_format($stats['total_events'] ?? 0) }}</div>
                    <div class="stat-label">Total Events</div>
                    <div class="stat-trend">
                        <i class="fas fa-arrow-up text-success"></i>
                        <span class="text-success">+15% this quarter</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-4 col-md-6 mb-3">
            <div class="gov-stat-card purple">
                <div class="stat-icon">
                    <i class="fas fa-medal"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">{{ number_format($stats['total_achievements'] ?? 0) }}</div>
                    <div class="stat-label">Achievements</div>
                    <div class="stat-trend">
                        <i class="fas fa-star text-warning"></i>
                        <span class="text-warning">Excellence</span>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <div class="col-xl-3 col-lg-4 col-md-6 mb-3">
            <div class="gov-stat-card teal">
                <div class="stat-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">{{ number_format($stats['monthly_registrations'] ?? 0) }}</div>
                    <div class="stat-label">This Month</div>
                    <div class="stat-trend">
                        <i class="fas fa-calendar text-info"></i>
                        <span class="text-info">New registrations</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Secondary Stats Row -->
    <div class="row mb-4">
        @if(\App\Services\AuthService::isSuperAdmin())
        <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 mb-3">
            <div class="gov-mini-card tournaments">
                <div class="mini-icon"><i class="fas fa-trophy"></i></div>
                <div class="mini-content">
                    <div class="mini-number">{{ number_format($stats['total_tournaments'] ?? 0) }}</div>
                    <div class="mini-label">Tournaments</div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 mb-3">
            <div class="gov-mini-card proposals">
                <div class="mini-icon"><i class="fas fa-file-alt"></i></div>
                <div class="mini-content">
                    <div class="mini-number">{{ number_format($stats['total_proposals'] ?? 0) }}</div>
                    <div class="mini-label">Proposals</div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 mb-3">
            <div class="gov-mini-card budget">
                <div class="mini-icon"><i class="fas fa-rupee-sign"></i></div>
                <div class="mini-content">
                    <div class="mini-number">₹{{ number_format(($stats['total_budget'] ?? 0)/100000, 1) }}L</div>
                    <div class="mini-label">Total Budget</div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 mb-3">
            <div class="gov-mini-card admins">
                <div class="mini-icon"><i class="fas fa-user-shield"></i></div>
                <div class="mini-content">
                    <div class="mini-number">{{ number_format($stats['total_state_admins'] ?? 0) }}</div>
                    <div class="mini-label">Federation Admins</div>
                </div>
            </div>
        </div>
        @endif
        
        <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 mb-3">
            <div class="gov-mini-card active">
                <div class="mini-icon"><i class="fas fa-user-plus"></i></div>
                <div class="mini-content">
                    <div class="mini-number">{{ number_format($stats['active_athletes']) }}</div>
                    <div class="mini-label">Active</div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 mb-3">
            <div class="gov-mini-card suspended">
                <div class="mini-icon"><i class="fas fa-user-slash"></i></div>
                <div class="mini-content">
                    <div class="mini-number">{{ number_format($stats['suspended_athletes']) }}</div>
                    <div class="mini-label">Suspended</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced Charts Section -->
    <div class="row mb-4">
        <!-- Registration Trends Chart -->
        <div class="col-xl-8 col-lg-7 mb-4">
            <div class="gov-chart-card">
                <div class="chart-header">
                    <div class="chart-title">
                        <i class="fas fa-chart-line me-2"></i>
                        @if(\App\Services\AuthService::isStateAdmin())
                            State Athlete Registrations Trend
                        @else
                            Athlete Registration Analytics
                        @endif
                    </div>
                    <div class="chart-period">
                        <span class="badge bg-primary">Last 30 Days</span>
                    </div>
                </div>
                <div class="chart-body">
                    <canvas id="registrationChart" height="300"></canvas>
                </div>
                <div class="chart-footer">
                    <div class="row text-center">
                        <div class="col-4">
                            <div class="chart-stat">
                                <div class="stat-value">{{ $registrationData->sum('count') }}</div>
                                <div class="stat-desc">Total This Month</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="chart-stat">
                                <div class="stat-value">{{ number_format($registrationData->avg('count'), 1) }}</div>
                                <div class="stat-desc">Daily Average</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="chart-stat">
                                <div class="stat-value">{{ $registrationData->max('count') }}</div>
                                <div class="stat-desc">Peak Day</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- KYC Status Distribution -->
        <div class="col-xl-4 col-lg-5 mb-4">
            <div class="gov-chart-card">
                <div class="chart-header">
                    <div class="chart-title">
                        <i class="fas fa-chart-pie me-2"></i>KYC Status Distribution
                    </div>
                </div>
                <div class="chart-body">
                    <canvas id="kycChart" height="300"></canvas>
                </div>
                <div class="chart-footer">
                    <div class="kyc-legend">
                        @foreach($kycStats as $stat)
                        <div class="legend-item">
                            <div class="legend-color" style="background: {{ ['pending' => '#fbbf24', 'verified' => '#10b981', 'failed' => '#ef4444', 'otp_generated' => '#3b82f6'][$stat->aadhaar_status] ?? '#6b7280' }}"></div>
                            <div class="legend-text">
                                <span class="legend-label">{{ ucfirst(str_replace('_', ' ', $stat->aadhaar_status)) }}</span>
                                <span class="legend-count">{{ $stat->count }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Analytics Row -->
    <div class="row mb-4">
        <!-- Status Distribution Bar Chart -->
        <div class="col-xl-6 col-lg-6 mb-4">
            <div class="gov-chart-card">
                <div class="chart-header">
                    <div class="chart-title">
                        <i class="fas fa-chart-bar me-2"></i>Athlete Status Overview
                    </div>
                </div>
                <div class="chart-body">
                    <canvas id="statusChart" height="250"></canvas>
                </div>
            </div>
        </div>

        <!-- Quick Actions Panel -->
        <div class="col-xl-6 col-lg-6 mb-4">
            <div class="gov-chart-card">
                <div class="chart-header">
                    <div class="chart-title">
                        <i class="fas fa-bolt me-2"></i>Quick Actions
                    </div>
                </div>
                <div class="chart-body">
                    <div class="quick-actions-grid">
                        <a href="{{ route('admin.athlete-management.athletes') }}" class="quick-action-item">
                            <div class="action-icon bg-primary">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="action-content">
                                <div class="action-title">Manage Athletes</div>
                                <div class="action-desc">View & edit athlete profiles</div>
                            </div>
                        </a>
                        
                        <a href="{{ route('admin.applications.pending') }}" class="quick-action-item">
                            <div class="action-icon bg-warning">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="action-content">
                                <div class="action-title">Pending Approvals</div>
                                <div class="action-desc">{{ $stats['pending_approvals'] }} awaiting review</div>
                            </div>
                        </a>
                        
                        @if(\App\Services\AuthService::isSuperAdmin())
                        <a href="{{ route('admin.roles.index') }}" class="quick-action-item">
                            <div class="action-icon bg-success">
                                <i class="fas fa-user-shield"></i>
                            </div>
                            <div class="action-content">
                                <div class="action-title">Role Management</div>
                                <div class="action-desc">Manage admin permissions</div>
                            </div>
                        </a>
                        @endif
                        
                        <a href="{{ route('admin.athlete-management.athletes', ['export' => 'excel']) }}" class="quick-action-item">
                            <div class="action-icon bg-info">
                                <i class="fas fa-download"></i>
                            </div>
                            <div class="action-content">
                                <div class="action-title">Export Data</div>
                                <div class="action-desc">Download athlete reports</div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <!-- Tables Row -->
    <div class="row">
        <div class="col-lg-12 mb-4">
            <div class="card shadow">
                <div class="card-header py-3 d-flex justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary" style="color: var(--text-color) !important;">Recent Athletes</h6>
                    <a href="{{ route('admin.athlete-management.athletes') }}" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th style="color: var(--text-color); border-color: var(--border-color);">Name</th>
                                    <th class="d-none d-md-table-cell" style="color: var(--text-color); border-color: var(--border-color);">Email</th>
                                    <th style="color: var(--text-color); border-color: var(--border-color);">Status</th>
                                    <th class="d-none d-lg-table-cell" style="color: var(--text-color); border-color: var(--border-color);">Approval</th>
                                    <th class="d-none d-sm-table-cell" style="color: var(--text-color); border-color: var(--border-color);">Joined</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recent_athletes as $athlete)
                                    <tr style="border-color: var(--border-color);">
                                        <td style="border-color: var(--border-color);">
                                            <div style="color: var(--text-color);">{{ $athlete->name }}</div>
                                            <div class="d-md-none small" style="color: var(--text-muted);">{{ $athlete->email }}</div>
                                        </td>
                                        <td class="d-none d-md-table-cell" style="border-color: var(--border-color); color: var(--text-color);">{{ $athlete->email }}</td>
                                        <td style="border-color: var(--border-color);">{!! $athlete->status_badge !!}</td>
                                        <td class="d-none d-lg-table-cell" style="border-color: var(--border-color);">
                                            @if($athlete->is_approved)
                                                <div class="d-flex flex-column">
                                                    <span class="badge bg-success mb-1">Approved</span>
                                                    @if($athlete->approver)
                                                        <small style="color: var(--text-muted);">
                                                            Admin
                                                        </small>
                                                        @if($athlete->approved_at)
                                                            <small style="color: var(--text-muted);">{{ $athlete->approved_at->format('M d') }}</small>
                                                        @endif
                                                    @endif
                                                </div>
                                            @else
                                                <span class="badge bg-warning">Pending</span>
                                            @endif
                                        </td>
                                        <td class="d-none d-sm-table-cell" style="border-color: var(--border-color); color: var(--text-color);">{{ $athlete->created_at ? $athlete->created_at->diffForHumans() : 'Unknown' }}</td>
                                    </tr>
                                @empty
                                    <tr style="border-color: var(--border-color);"><td colspan="5" class="text-center" style="color: var(--text-muted); border-color: var(--border-color);">No athletes found</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($recent_athletes->hasPages())
                        <x-pagination-controls :paginator="$recent_athletes" position="bottom" />
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-12 mb-4">
            <div class="card shadow">
                <div class="card-header py-3 d-flex justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary" style="color: var(--text-color) !important;">Pending Approvals</h6>
                    <a href="{{ route('admin.applications.pending') }}" class="btn btn-sm btn-warning">Manage</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th style="color: var(--text-color); border-color: var(--border-color);">Name</th>
                                    <th class="d-none d-md-table-cell" style="color: var(--text-color); border-color: var(--border-color);">Email</th>
                                    <th class="d-none d-sm-table-cell" style="color: var(--text-color); border-color: var(--border-color);">KYC Date</th>
                                    <th style="color: var(--text-color); border-color: var(--border-color);">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pending_athletes as $athlete)
                                    <tr class="dark:border-gray-600">
                                        <td style="border-color: var(--border-color);">
                                            <div style="color: var(--text-color);">{{ $athlete->name }}</div>
                                            <div class="d-md-none small" style="color: var(--text-muted);">{{ $athlete->email }}</div>
                                        </td>
                                        <td class="d-none d-md-table-cell" style="border-color: var(--border-color); color: var(--text-color);">{{ $athlete->email }}</td>
                                        <td class="d-none d-sm-table-cell" style="border-color: var(--border-color); color: var(--text-color);">{{ $athlete->updated_at ? $athlete->updated_at->diffForHumans() : 'Unknown' }}</td>
                                        <td style="border-color: var(--border-color);">
                                            <form method="POST" action="{{ route('admin.applications.approve', $athlete) }}" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr style="border-color: var(--border-color);"><td colspan="4" class="text-center" style="color: var(--text-muted); border-color: var(--border-color);">No pending approvals</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($pending_athletes->hasPages())
                        <x-pagination-controls :paginator="$pending_athletes" position="bottom" />
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
/* Enhanced Government Dashboard Styles */
.gov-header-section {
    @if(\App\Services\AuthService::isStateAdmin())
        background: linear-gradient(135deg, #20c997 0%, #17a2b8 100%);
    @else
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    @endif
    color: white;
    padding: 1.5rem;
    border-radius: 12px;
    margin-bottom: 2rem;
    box-shadow: 0 8px 32px rgba(0,0,0,0.15);
    position: relative;
    overflow: hidden;
}

.gov-header-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    @if(\App\Services\AuthService::isStateAdmin())
        background: linear-gradient(45deg, rgba(32, 201, 151, 0.1) 0%, rgba(23, 162, 184, 0.1) 100%);
    @else
        background: linear-gradient(45deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
    @endif
    backdrop-filter: blur(10px);
}

.gov-header-section > * {
    position: relative;
    z-index: 1;
}

.gov-emblem {
    background: rgba(255, 255, 255, 0.1);
    padding: 1rem;
    border-radius: 50%;
    backdrop-filter: blur(10px);
}

.gov-title {
    font-size: 2.2rem;
    font-weight: 700;
    margin: 0;
    text-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.gov-subtitle {
    font-size: 1.1rem;
    font-weight: 400;
    opacity: 0.9;
    margin: 0;
}

.gov-welcome {
    font-size: 0.95rem;
    opacity: 0.8;
    margin-top: 0.5rem;
}

.gov-timestamp {
    background: rgba(255, 255, 255, 0.1);
    padding: 0.5rem 1rem;
    border-radius: 6px;
    margin-top: 0.5rem;
}

/* Enhanced Stat Cards */
.gov-stat-card {
    background: white;
    border-radius: 16px;
    padding: 1.5rem;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    border: 1px solid #e5e7eb;
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
    height: 140px;
    display: flex;
    align-items: center;
}

.gov-stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 32px rgba(0,0,0,0.12);
}

.gov-stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 100%;
    background: var(--card-color);
}

.gov-stat-card.primary { --card-color: #1e40af; }
.gov-stat-card.warning { --card-color: #f59e0b; }
.gov-stat-card.success { --card-color: #10b981; }
.gov-stat-card.info { --card-color: #3b82f6; }
.gov-stat-card.danger { --card-color: #ef4444; }
.gov-stat-card.secondary { --card-color: #6b7280; }
.gov-stat-card.purple { --card-color: #8b5cf6; }
.gov-stat-card.teal { --card-color: #06b6d4; }

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    background: var(--card-color);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
    margin-right: 1rem;
    opacity: 0.9;
}

.stat-content {
    flex: 1;
}

.stat-number {
    font-size: 2rem;
    font-weight: 700;
    color: #1f2937;
    line-height: 1;
    margin-bottom: 0.25rem;
}

.stat-label {
    font-size: 0.875rem;
    font-weight: 600;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.5rem;
}

.stat-trend {
    font-size: 0.75rem;
    display: flex;
    align-items: center;
    gap: 0.25rem;
}

/* Mini Cards */
.gov-mini-card {
    background: white;
    border-radius: 12px;
    padding: 1rem;
    box-shadow: 0 2px 12px rgba(0,0,0,0.06);
    border: 1px solid #f3f4f6;
    display: flex;
    align-items: center;
    transition: all 0.3s ease;
    height: 80px;
}

.gov-mini-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

.mini-icon {
    width: 40px;
    height: 40px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1rem;
    margin-right: 0.75rem;
}

.gov-mini-card.tournaments .mini-icon { background: #f59e0b; }
.gov-mini-card.proposals .mini-icon { background: #8b5cf6; }
.gov-mini-card.budget .mini-icon { background: #10b981; }
.gov-mini-card.admins .mini-icon { background: #ef4444; }
.gov-mini-card.active .mini-icon { background: #06b6d4; }
.gov-mini-card.suspended .mini-icon { background: #6b7280; }

.mini-number {
    font-size: 1.25rem;
    font-weight: 700;
    color: #1f2937;
    line-height: 1;
}

.mini-label {
    font-size: 0.75rem;
    font-weight: 500;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Chart Cards */
.gov-chart-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    border: 1px solid #e5e7eb;
    overflow: hidden;
}

.chart-header {
    padding: 1.5rem;
    border-bottom: 1px solid #f3f4f6;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #f8fafc;
}

.chart-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: #1f2937;
    display: flex;
    align-items: center;
}

.chart-body {
    padding: 1.5rem;
    position: relative;
}

.chart-footer {
    padding: 1rem 1.5rem;
    background: #f8fafc;
    border-top: 1px solid #f3f4f6;
}

.chart-stat {
    text-align: center;
}

.chart-stat .stat-value {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1f2937;
    line-height: 1;
}

.chart-stat .stat-desc {
    font-size: 0.75rem;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-top: 0.25rem;
}

/* KYC Legend */
.kyc-legend {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.legend-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.legend-color {
    width: 12px;
    height: 12px;
    border-radius: 2px;
}

.legend-text {
    display: flex;
    justify-content: space-between;
    flex: 1;
    font-size: 0.875rem;
}

.legend-label {
    color: #4b5563;
}

.legend-count {
    font-weight: 600;
    color: #1f2937;
}

/* Performance Metrics */
.performance-metrics {
    display: flex;
    justify-content: space-around;
    align-items: center;
    padding: 1rem 0;
}

.metric-item {
    text-align: center;
}

.metric-circle {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: conic-gradient(#1e40af 0deg, #1e40af calc(var(--percent, 0) * 3.6deg), #e5e7eb calc(var(--percent, 0) * 3.6deg));
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    position: relative;
    margin: 0 auto 0.5rem;
}

.metric-circle::before {
    content: '';
    position: absolute;
    width: 60px;
    height: 60px;
    background: white;
    border-radius: 50%;
}

.metric-value {
    font-size: 0.875rem;
    font-weight: 700;
    color: #1e40af;
    position: relative;
    z-index: 1;
    line-height: 1;
}

.metric-label {
    font-size: 0.75rem;
    color: #6b7280;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Events Carousel Styles */
.events-carousel-container {
    height: 120px;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

#eventsCarousel {
    height: 100%;
}

.carousel-inner {
    height: 100%;
}

.carousel-item {
    height: 100%;
}

.event-slide {
    height: 100%;
    padding: 1rem;
    color: white;
    display: flex;
    flex-direction: column;
    justify-content: center;
    position: relative;
    background: linear-gradient(135deg, var(--slide-color-1), var(--slide-color-2));
}

.event-slide.upcoming {
    --slide-color-1: #10b981;
    --slide-color-2: #059669;
}

.event-slide.past {
    --slide-color-1: #6b7280;
    --slide-color-2: #4b5563;
}

.event-slide.tournaments {
    --slide-color-1: #f59e0b;
    --slide-color-2: #d97706;
}

.event-header {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.875rem;
    font-weight: 500;
    margin-bottom: 0.5rem;
    opacity: 0.9;
}

.event-count {
    font-size: 2rem;
    font-weight: 700;
    line-height: 1;
    margin-bottom: 0.25rem;
}

.event-desc {
    font-size: 0.75rem;
    opacity: 0.8;
    margin-bottom: 0.5rem;
}

.event-date {
    font-size: 0.75rem;
    font-weight: 500;
    opacity: 0.9;
}

.carousel-indicators {
    bottom: 8px;
    margin-bottom: 0;
}

.carousel-indicators [data-bs-target] {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    margin: 0 3px;
    background-color: rgba(255,255,255,0.5);
    border: none;
}

.carousel-indicators .active {
    background-color: white;
}

.carousel-control-prev,
.carousel-control-next {
    width: 40px;
    height: 40px;
    top: 50%;
    transform: translateY(-50%);
    opacity: 0;
    transition: all 0.3s ease;
}

.events-carousel-container:hover .carousel-control-prev,
.events-carousel-container:hover .carousel-control-next {
    opacity: 1;
}

.enhanced-nav {
    background: none;
    border: none;
}

.enhanced-nav .nav-arrow-container {
    width: 32px;
    height: 32px;
    background: rgba(255, 255, 255, 0.9);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
}

.enhanced-nav:hover .nav-arrow-container {
    background: white;
    transform: scale(1.1);
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

.enhanced-nav i {
    color: #1e40af;
    font-size: 12px;
    font-weight: 600;
}

.carousel-control-prev {
    left: 8px;
}

.carousel-control-next {
    right: 8px;
}

/* Quick Actions Grid */
.quick-actions-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

.quick-action-item {
    display: flex;
    align-items: center;
    padding: 1rem;
    background: #f8fafc;
    border-radius: 12px;
    text-decoration: none;
    transition: all 0.3s ease;
    border: 1px solid #e5e7eb;
}

.quick-action-item:hover {
    background: #f1f5f9;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    text-decoration: none;
}

.action-icon {
    width: 40px;
    height: 40px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1rem;
    margin-right: 0.75rem;
}

.action-content {
    flex: 1;
}

.action-title {
    font-size: 0.875rem;
    font-weight: 600;
    color: #1f2937;
    margin-bottom: 0.25rem;
}

.action-desc {
    font-size: 0.75rem;
    color: #6b7280;
}

/* Responsive Design */
@media (max-width: 768px) {
    .quick-actions-grid {
        grid-template-columns: 1fr;
    }
    .gov-header-section {
        padding: 1.5rem;
    }
    
    .gov-title {
        font-size: 1.5rem;
    }
    
    .gov-stat-card {
        height: 120px;
        padding: 1rem;
    }
    
    .stat-number {
        font-size: 1.5rem;
    }
    
    .performance-metrics {
        flex-direction: column;
        gap: 1rem;
    }
    
    .metric-circle {
        width: 60px;
        height: 60px;
    }
    
    .metric-circle::before {
        width: 45px;
        height: 45px;
    }
}
</style>
<script>
// Enhanced Chart Configuration
const chartColors = {
    primary: '#1e40af',
    secondary: '#3b82f6',
    success: '#10b981',
    warning: '#f59e0b',
    danger: '#ef4444',
    info: '#06b6d4',
    gray: '#6b7280'
};

// Registration Trend Chart
const registrationCtx = document.getElementById('registrationChart').getContext('2d');
const registrationChart = new Chart(registrationCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode($registrationData->pluck('date')) !!},
        datasets: [{
            label: 'New Registrations',
            data: {!! json_encode($registrationData->pluck('count')) !!},
            borderColor: chartColors.primary,
            backgroundColor: chartColors.primary + '20',
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointBackgroundColor: chartColors.primary,
            pointBorderColor: '#ffffff',
            pointBorderWidth: 2,
            pointRadius: 5,
            pointHoverRadius: 7
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                titleColor: '#ffffff',
                bodyColor: '#ffffff',
                borderColor: chartColors.primary,
                borderWidth: 1,
                cornerRadius: 8,
                displayColors: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: '#f3f4f6',
                    drawBorder: false
                },
                ticks: {
                    color: '#6b7280',
                    font: {
                        size: 12
                    }
                }
            },
            x: {
                grid: {
                    display: false
                },
                ticks: {
                    color: '#6b7280',
                    font: {
                        size: 12
                    }
                }
            }
        },
        interaction: {
            intersect: false,
            mode: 'index'
        }
    }
});

// KYC Status Pie Chart
const kycCtx = document.getElementById('kycChart').getContext('2d');
const kycChart = new Chart(kycCtx, {
    type: 'doughnut',
    data: {
        labels: {!! json_encode($kycStats->pluck('aadhaar_status')->map(function($status) { return ucfirst(str_replace('_', ' ', $status)); })) !!},
        datasets: [{
            data: {!! json_encode($kycStats->pluck('count')) !!},
            backgroundColor: [
                chartColors.warning,
                chartColors.success,
                chartColors.danger,
                chartColors.info
            ],
            borderWidth: 0,
            hoverBorderWidth: 2,
            hoverBorderColor: '#ffffff'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '60%',
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                titleColor: '#ffffff',
                bodyColor: '#ffffff',
                cornerRadius: 8,
                displayColors: true,
                callbacks: {
                    label: function(context) {
                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                        const percentage = ((context.parsed / total) * 100).toFixed(1);
                        return context.label + ': ' + context.parsed + ' (' + percentage + '%)';
                    }
                }
            }
        }
    }
});

// Status Distribution Bar Chart
const statusCtx = document.getElementById('statusChart').getContext('2d');
const statusChart = new Chart(statusCtx, {
    type: 'bar',
    data: {
        labels: ['Active', 'Inactive', 'Suspended', 'Pending', 'Approved'],
        datasets: [{
            label: 'Athletes',
            data: [
                {{ $stats['active_athletes'] }},
                {{ $stats['inactive_athletes'] }},
                {{ $stats['suspended_athletes'] }},
                {{ $stats['pending_approvals'] }},
                {{ $stats['approved_athletes'] }}
            ],
            backgroundColor: [
                chartColors.success,
                chartColors.gray,
                chartColors.danger,
                chartColors.warning,
                chartColors.info
            ],
            borderRadius: 6,
            borderSkipped: false
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                titleColor: '#ffffff',
                bodyColor: '#ffffff',
                cornerRadius: 8,
                displayColors: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: '#f3f4f6',
                    drawBorder: false
                },
                ticks: {
                    color: '#6b7280',
                    font: {
                        size: 12
                    }
                }
            },
            x: {
                grid: {
                    display: false
                },
                ticks: {
                    color: '#6b7280',
                    font: {
                        size: 12
                    }
                }
            }
        }
    }
});

// Performance Metrics Animation
document.addEventListener('DOMContentLoaded', function() {
    const metricCircles = document.querySelectorAll('.metric-circle');
    metricCircles.forEach(circle => {
        const percent = circle.getAttribute('data-percent');
        circle.style.setProperty('--percent', percent);
        
        // Animate the circle
        circle.style.background = `conic-gradient(#e5e7eb 0deg, #e5e7eb 360deg)`;
        setTimeout(() => {
            circle.style.background = `conic-gradient(#1e40af 0deg, #1e40af calc(${percent} * 3.6deg), #e5e7eb calc(${percent} * 3.6deg))`;
            circle.style.transition = 'background 1.5s ease-in-out';
        }, 500);
    });
});

// Refresh Dashboard Function
function refreshDashboard() {
    const btn = document.querySelector('[onclick="refreshDashboard()"]');
    const icon = btn.querySelector('i');
    
    // Add loading state
    icon.classList.add('fa-spin');
    btn.disabled = true;
    
    // Simulate refresh (in real app, this would reload data)
    setTimeout(() => {
        location.reload();
    }, 1000);
}

// Chart Resize Handler
window.addEventListener('resize', function() {
    registrationChart.resize();
    kycChart.resize();
    statusChart.resize();
});
</script>
@endsection