@extends('layouts.officer')
@section('title', 'Officer Dashboard')
@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center gap-3">
            <img src="{{ asset('images/logo1.jpeg') }}" alt="Logo 1" style="width: 60px; height: 60px; object-fit: contain;">
            <img src="{{ asset('images/bssalogo73.png') }}" alt="Logo 2" style="width: 60px; height: 60px; object-fit: contain;">
            <div>
                <h1 class="h3 mb-0" style="color: var(--text-color);">Officer Dashboard</h1>
                <p class="mb-0" style="color: var(--text-muted);">Welcome, {{ $officer->name }}</p>
            </div>
        </div>
    </div>

    <!-- Success Message -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-2">
            <a href="{{ route('officer.proposals.list') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); cursor: pointer;">
                    <div class="card-body text-white text-center">
                        <i class="fas fa-clock fa-2x mb-2"></i>
                        <h6 class="card-title mb-2">Pending Proposals</h6>
                        <h3 class="mb-0">{{ $stats['pending'] }}</h3>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-2">
            <a href="{{ route('officer.proposals.list') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); cursor: pointer;">
                    <div class="card-body text-white text-center">
                        <i class="fas fa-spinner fa-2x mb-4"></i>
                        <h6 class="card-title mb-2">In Progress</h6>
                        <h3 class="mb-0">{{ $stats['in_progress'] }}</h3>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-2">
            <a href="{{ route('officer.proposals.list') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); cursor: pointer;">
                    <div class="card-body text-white text-center">
                        <i class="fas fa-check-circle fa-2x mb-4"></i>
                        <h6 class="card-title mb-2">Approved</h6>
                        <h3 class="mb-0">{{ $stats['approved'] }}</h3>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-2">
            <a href="{{ route('officer.proposals.list') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); cursor: pointer;">
                    <div class="card-body text-white text-center">
                        <i class="fas fa-times-circle fa-2x mb-4"></i>
                        <h6 class="card-title mb-2">Rejected</h6>
                        <h3 class="mb-0">{{ $stats['rejected'] }}</h3>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-2">
            <a href="{{ route('officer.proposals.list') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0" style="background: linear-gradient(135deg, #30cfd0 0%, #330867 100%); cursor: pointer;">
                    <div class="card-body text-white text-center">
                        <i class="fas fa-list fa-2x mb-4"></i>
                        <h6 class="card-title mb-2">Total Proposals</h6>
                        <h3 class="mb-0">{{ $stats['total'] }}</h3>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-2">
            <a href="{{ route('officer.proposals.list') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); cursor: pointer;">
                    <div class="card-body text-dark text-center">
                        <i class="fas fa-rupee-sign fa-2x mb-4"></i>
                        <h6 class="card-title mb-2">Approved Budget</h6>
                        <h5 class="mb-0">₹{{ number_format($stats['approved_amount'], 2) }}</h5>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="row">
        <!-- Proposal Status Chart -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header">
                    <h5 class="mb-0" style="color: var(--text-color);"><i class="fas fa-chart-pie"></i> Proposal Status Distribution</h5>
                </div>
                <div class="card-body">
                    <canvas id="statusChart" height="300"></canvas>
                </div>
            </div>
        </div>
        
        <!-- Sports Distribution Chart -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header">
                    <h5 class="mb-0" style="color: var(--text-color);"><i class="fas fa-chart-bar"></i> Sports Distribution</h5>
                </div>
                <div class="card-body">
                    <canvas id="sportsChart" height="300"></canvas>
                </div>
            </div>
        </div>
        
        <!-- Monthly Proposals Chart -->
        <div class="col-12 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header">
                    <h5 class="mb-0" style="color: var(--text-color);"><i class="fas fa-chart-line"></i> Monthly Proposals ({{ date('Y') }})</h5>
                </div>
                <div class="card-body">
                    <canvas id="monthlyChart" height="150"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Status Chart
const statusCtx = document.getElementById('statusChart').getContext('2d');
new Chart(statusCtx, {
    type: 'doughnut',
    data: {
        labels: @json($chartData['status']['labels']),
        datasets: [{
            data: @json($chartData['status']['data']),
            backgroundColor: @json($chartData['status']['colors']),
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

// Sports Chart
const sportsCtx = document.getElementById('sportsChart').getContext('2d');
const sportsData = @json($chartData['sports']);
new Chart(sportsCtx, {
    type: 'bar',
    data: {
        labels: Object.keys(sportsData).map(sport => sport.replace('-', ' ').toUpperCase()),
        datasets: [{
            label: 'Proposals',
            data: Object.values(sportsData),
            backgroundColor: 'rgba(54, 162, 235, 0.8)',
            borderColor: 'rgba(54, 162, 235, 1)',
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
        }
    }
});

// Monthly Chart
const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
const monthlyData = @json($chartData['monthly']);
const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
const monthlyValues = months.map((month, index) => monthlyData[index + 1] || 0);

new Chart(monthlyCtx, {
    type: 'line',
    data: {
        labels: months,
        datasets: [{
            label: 'Proposals',
            data: monthlyValues,
            borderColor: 'rgba(75, 192, 192, 1)',
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            borderWidth: 2,
            fill: true,
            tension: 0.4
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
        }
    }
});
</script>
@endsection

<style>
@media (max-width: 768px) {
    .row.mb-4 {
        margin-bottom: 1rem !important;
    }
    
    .col-md-2 {
        margin-bottom: 1rem;
    }
    
    .card-body {
        padding: 1rem;
    }
    
    .card-body h6 {
        font-size: 0.85rem;
    }
    
    .card-body h3,
    .card-body h5 {
        font-size: 1.2rem;
    }
    
    .fa-2x {
        font-size: 1.5rem !important;
    }
}

@media (max-width: 576px) {
    .d-flex.justify-content-between {
        flex-direction: column;
        gap: 1rem;
    }
    
    .d-flex.align-items-center.gap-3 {
        flex-direction: row;
        gap: 0.5rem !important;
    }
    
    .d-flex.align-items-center.gap-3 img {
        width: 40px !important;
        height: 40px !important;
    }
    
    h1.h3 {
        font-size: 1.1rem !important;
    }
    
    .card-body {
        padding: 0.75rem;
    }
    
    .card-body h6 {
        font-size: 0.75rem;
        margin-bottom: 0.5rem !important;
    }
    
    .card-body h3,
    .card-body h5 {
        font-size: 1rem;
    }
    
    .fa-2x {
        font-size: 1.2rem !important;
        margin-bottom: 0.5rem !important;
    }
    
    .mb-4 {
        margin-bottom: 0.5rem !important;
    }
    
    canvas {
        max-height: 250px !important;
    }
}
</style>