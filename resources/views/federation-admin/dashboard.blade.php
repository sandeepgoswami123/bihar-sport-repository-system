@extends('layouts.federation-admin')
@section('title', 'Federation Admin Dashboard')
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
            <h1 class="h3 mb-0" style="color: var(--text-color);">Federation Admin Dashboard</h1>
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



    <!-- Proposals Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-2">
            <a href="{{ route('federation-admin.proposals.list') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <div class="card-body text-white text-center">
                        <i class="fas fa-clock fa-2x mb-2"></i>
                        <h6 class="card-title mb-4">Pending With Me</h6>
                        <h3 class="mb-0">{{ $stats['pending'] ?? 0 }}</h3>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-2">
            <a href="{{ route('federation-admin.proposals.list') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <div class="card-body text-white text-center">
                        <i class="fas fa-spinner fa-2x mb-2"></i>
                        <h6 class="card-title mb-4">In Progress</h6>
                        <h3 class="mb-0">{{ $stats['in_progress'] ?? 0 }}</h3>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-2">
            <a href="{{ route('federation-admin.proposals.list') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                    <div class="card-body text-white text-center">
                        <i class="fas fa-check-circle fa-2x mb-2"></i>
                        <h6 class="card-title mb-2">Approved Proposals</h6>
                        <h3 class="mb-0">{{ $stats['approved'] ?? 0 }}</h3>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-2">
            <a href="{{ route('federation-admin.proposals.list') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                    <div class="card-body text-white text-center">
                        <i class="fas fa-times-circle fa-2x mb-2"></i>
                        <h6 class="card-title mb-2">Rejected Proposals</h6>
                        <h3 class="mb-0">{{ $stats['rejected'] ?? 0 }}</h3>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-2">
            <a href="{{ route('federation-admin.proposals.list') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0" style="background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);">
                    <div class="card-body text-white text-center">
                        <i class="fas fa-undo fa-2x mb-2"></i>
                        <h6 class="card-title mb-2">Returned Proposals</h6>
                        <h3 class="mb-0">{{ $stats['return'] ?? 0 }}</h3>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-2">
            <a href="{{ route('federation-admin.proposals.list') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0" style="background: linear-gradient(135deg, #30cfd0 0%, #330867 100%);">
                    <div class="card-body text-white text-center">
                        <i class="fas fa-list fa-2x mb-2"></i>
                        <h6 class="card-title mb-4">Total Proposals</h6>
                        <h3 class="mb-0">{{ $stats['total'] ?? 0 }}</h3>
                    </div>
                </div>
            </a>
        </div>
    </div>
    <div class="row mb-4">
        <div class="col-md-2">
            <a href="{{ route('federation-admin.proposals.list') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);">
                    <div class="card-body text-dark text-center">
                        <i class="fas fa-rupee-sign fa-2x mb-2"></i>
                        <h6 class="card-title mb-4">Proposed Amount</h6>
                        <h5 class="mb-0">₹{{ number_format($stats['proposed_amount'] ?? 0, 2) }}</h5>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-2">
            <a href="{{ route('federation-admin.proposals.list') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%);">
                    <div class="card-body text-white text-center">
                        <i class="fas fa-check-circle fa-2x mb-2"></i>
                        <h6 class="card-title mb-4">Approved Amount</h6>
                        <h5 class="mb-0">₹{{ number_format($stats['approved_amount'] ?? 0, 2) }}</h5>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-2">
            <a href="{{ route('federation-admin.categories.create') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0" style="background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);">
                    <div class="card-body text-white text-center">
                        <i class="fas fa-tags fa-2x mb-2"></i>
                        <h6 class="card-title mb-4">Total Categories</h6>
                        <h3 class="mb-0">{{ $stats['categories'] ?? 0 }}</h3>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-2">
            <a href="{{ route('federation-admin.tournaments.create') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0" style="background: linear-gradient(135deg, #74b9ff 0%, #0984e3 100%);">
                    <div class="card-body text-white text-center">
                        <i class="fas fa-trophy fa-2x mb-2"></i>
                        <h6 class="card-title mb-4">Total Tournaments</h6>
                        <h3 class="mb-0">{{ $stats['tournaments'] ?? 0 }}</h3>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="row mb-4">
        <!-- Proposals Status Chart -->
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Proposals Status Overview</h6>
                </div>
                <div class="card-body">
                    <canvas id="proposalsChart" width="400" height="200"></canvas>
                </div>
            </div>
        </div>

        <!-- Tournaments by Year Chart -->
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Tournaments by Year</h6>
                </div>
                <div class="card-body">
                    <canvas id="tournamentsChart" width="400" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Budget Analysis Chart -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Budget Analysis - Proposed vs Approved</h6>
                </div>
                <div class="card-body">
                    <canvas id="budgetChart" width="400" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
function refreshDashboard() {
    location.reload();
}

// Proposals Status Pie Chart
const proposalsCtx = document.getElementById('proposalsChart').getContext('2d');
const proposalsChart = new Chart(proposalsCtx, {
    type: 'doughnut',
    data: {
        labels: ['Pending', 'In Progress', 'Approved', 'Rejected', 'Returned'],
        datasets: [{
            data: [
                {{ $stats['pending'] ?? 0 }},
                {{ $stats['in_progress'] ?? 0 }},
                {{ $stats['approved'] ?? 0 }},
                {{ $stats['rejected'] ?? 0 }},
                {{ $stats['return'] ?? 0 }}
            ],
            backgroundColor: [
                '#667eea',
                '#f093fb',
                '#4facfe',
                '#fa709a',
                '#ff9a9e'
            ],
            borderWidth: 2,
            borderColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

// Tournaments by Year Bar Chart
const tournamentsCtx = document.getElementById('tournamentsChart').getContext('2d');
const tournamentsChart = new Chart(tournamentsCtx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($chartData['tournament_years'] ?? []) !!},
        datasets: [{
            label: 'Tournaments',
            data: {!! json_encode($chartData['tournament_counts'] ?? []) !!},
            backgroundColor: 'rgba(116, 185, 255, 0.8)',
            borderColor: 'rgba(116, 185, 255, 1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        },
        plugins: {
            legend: {
                display: false
            }
        }
    }
});

// Budget Analysis Bar Chart
const budgetCtx = document.getElementById('budgetChart').getContext('2d');
const budgetChart = new Chart(budgetCtx, {
    type: 'bar',
    data: {
        labels: ['Total Budget'],
        datasets: [{
            label: 'Proposed Amount (₹)',
            data: [{{ $stats['proposed_amount'] ?? 0 }}],
            backgroundColor: 'rgba(168, 237, 234, 0.8)',
            borderColor: 'rgba(168, 237, 234, 1)',
            borderWidth: 1
        }, {
            label: 'Approved Amount (₹)',
            data: [{{ $stats['approved_amount'] ?? 0 }}],
            backgroundColor: 'rgba(40, 167, 69, 0.8)',
            borderColor: 'rgba(40, 167, 69, 1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return '₹' + value.toLocaleString();
                    }
                }
            }
        },
        plugins: {
            legend: {
                position: 'top'
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return context.dataset.label + ': ₹' + context.parsed.y.toLocaleString();
                    }
                }
            }
        }
    }
});
</script>
@endsection