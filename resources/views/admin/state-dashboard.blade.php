@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<style>
    :root {
        --federation-admin-primary: #28a745;
        --federation-admin-secondary: #20c997;
        --federation-admin-accent: #17a2b8;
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

<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0" style="color: var(--text-color);">Dashboard</h1>
            <p class="mb-0" style="color: var(--text-muted);">Welcome back, {{ \App\Services\AuthService::user()->name }}</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-primary btn-sm" onclick="refreshDashboard()">
                <i class="fas fa-sync-alt"></i> <span class="d-none d-md-inline">Refresh</span>
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Module Stats Cards -->
    <div class="row mb-4">
        <!-- Athletes Card -->
        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-3">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Athletes</div>
                            <div class="h5 mb-0 font-weight-bold" style="color: var(--text-color);">{{ $stats['total_athletes'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Proposals Card -->
        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-3">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Proposals</div>
                            <div class="h5 mb-0 font-weight-bold" style="color: var(--text-color);">{{ $stats['total_proposals'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-file-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tournaments Card -->
        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-3">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Tournaments</div>
                            <div class="h5 mb-0 font-weight-bold" style="color: var(--text-color);">{{ $stats['total_tournaments'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-trophy fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Categories Card -->
        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-3">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Categories</div>
                            <div class="h5 mb-0 font-weight-bold" style="color: var(--text-color);">{{ $stats['total_categories'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-tags fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Proposal Status Cards -->
    <div class="row mb-4">
        <!-- Pending Proposals -->
        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-3">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pending Proposals</div>
                            <div class="h5 mb-0 font-weight-bold" style="color: var(--text-color);">{{ $stats['pending_proposals'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Approved Proposals -->
        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-3">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Approved Proposals</div>
                            <div class="h5 mb-0 font-weight-bold" style="color: var(--text-color);">{{ $stats['approved_proposals'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rejected Proposals -->
        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-3">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Rejected Proposals</div>
                            <div class="h5 mb-0 font-weight-bold" style="color: var(--text-color);">{{ $stats['rejected_proposals'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-times-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Budget -->
        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-3">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Budget</div>
                            <div class="h5 mb-0 font-weight-bold" style="color: var(--text-color);">₹{{ number_format($stats['total_budget'], 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-rupee-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Athlete Status Cards -->
    <div class="row mb-4">
        <!-- Pending Approvals -->
        <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6 mb-3">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pending</div>
                            <div class="h5 mb-0 font-weight-bold" style="color: var(--text-color);">{{ $stats['pending_approvals'] }}</div>
                        </div>
                        <div class="col-auto d-none d-sm-block">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Verified Athletes -->
        <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6 mb-3">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Verified</div>
                            <div class="h5 mb-0 font-weight-bold" style="color: var(--text-color);">{{ $stats['verified_athletes'] }}</div>
                        </div>
                        <div class="col-auto d-none d-sm-block">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Approved Athletes -->
        <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6 mb-3">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Approved</div>
                            <div class="h5 mb-0 font-weight-bold" style="color: var(--text-color);">{{ $stats['approved_athletes'] }}</div>
                        </div>
                        <div class="col-auto d-none d-sm-block">
                            <i class="fas fa-user-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Athletes -->
        <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6 mb-3">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Active</div>
                            <div class="h5 mb-0 font-weight-bold" style="color: var(--text-color);">{{ $stats['active_athletes'] }}</div>
                        </div>
                        <div class="col-auto d-none d-sm-block">
                            <i class="fas fa-user-plus fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Suspended Athletes -->
        <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6 mb-3">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Suspended</div>
                            <div class="h5 mb-0 font-weight-bold" style="color: var(--text-color);">{{ $stats['suspended_athletes'] }}</div>
                        </div>
                        <div class="col-auto d-none d-sm-block">
                            <i class="fas fa-user-slash fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- KYC Pending -->
        <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6 mb-3">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">KYC Pending</div>
                            <div class="h5 mb-0 font-weight-bold" style="color: var(--text-color);">{{ $stats['kyc_pending'] }}</div>
                        </div>
                        <div class="col-auto d-none d-sm-block">
                            <i class="fas fa-id-card fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mb-4">
        <div class="col-xl-8 col-lg-7 col-md-12 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary" style="color: var(--text-color) !important;">
                        State Athlete Registrations (Last 30 Days)
                    </h6>
                </div>
                <div class="card-body">
                    <div style="position: relative; height: 300px;">
                        <canvas id="registrationChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-lg-5 col-md-12 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary" style="color: var(--text-color) !important;">KYC Status Distribution</h6>
                </div>
                <div class="card-body">
                    <div style="position: relative; height: 300px;">
                        <canvas id="kycChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tables Row -->
    <div class="row">
        <div class="col-lg-6 mb-4">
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
                                        <td class="d-none d-sm-table-cell" style="border-color: var(--border-color); color: var(--text-color);">{{ $athlete->created_at ? $athlete->created_at->diffForHumans() : 'Unknown' }}</td>
                                    </tr>
                                @empty
                                    <tr style="border-color: var(--border-color);"><td colspan="4" class="text-center" style="color: var(--text-muted); border-color: var(--border-color);">No athletes found</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4">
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
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Registration Chart
const registrationCtx = document.getElementById('registrationChart').getContext('2d');
const registrationChart = new Chart(registrationCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode($registrationData->pluck('date')) !!},
        datasets: [{
            label: 'New Athletes',
            data: {!! json_encode($registrationData->pluck('count')) !!},
            borderColor: 'rgb(75, 192, 192)',
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            tension: 0.1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true,
                position: 'top'
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    font: {
                        size: window.innerWidth < 768 ? 10 : 12
                    }
                }
            },
            x: {
                ticks: {
                    font: {
                        size: window.innerWidth < 768 ? 10 : 12
                    }
                }
            }
        }
    }
});

// KYC Chart
const kycCtx = document.getElementById('kycChart').getContext('2d');
const kycChart = new Chart(kycCtx, {
    type: 'doughnut',
    data: {
        labels: {!! json_encode($kycStats->pluck('aadhaar_status')) !!},
        datasets: [{
            data: {!! json_encode($kycStats->pluck('count')) !!},
            backgroundColor: [
                '#FF6384',
                '#36A2EB',
                '#FFCE56',
                '#4BC0C0'
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true,
                position: window.innerWidth < 768 ? 'bottom' : 'right',
                labels: {
                    font: {
                        size: window.innerWidth < 768 ? 10 : 12
                    }
                }
            }
        }
    }
});

function refreshDashboard() {
    location.reload();
}
</script>
@endsection