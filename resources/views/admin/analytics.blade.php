@extends('layouts.admin')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Analytics & Reports</h1>
        <button class="btn btn-outline-primary" onclick="window.print()">
            <i class="fas fa-print me-2"></i>Print Report
        </button>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Growth Rate</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">+12.5%</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">KYC Completion</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                @php
                                    $totalKyc = $data['kyc_completion']->sum('count');
                                    $verifiedKyc = $data['kyc_completion']->where('aadhaar_status', 'verified')->sum('count');
                                    $percentage = $totalKyc > 0 ? ($verifiedKyc / $totalKyc) * 100 : 0;
                                @endphp
                                {{ number_format($percentage, 1) }}%
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-id-card fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Active Athletes</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $data['athlete_status']->where('status', 'active')->first()->count ?? 0 }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">This Month</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $data['athlete_growth']->where('month', date('n'))->where('year', date('Y'))->first()->count ?? 0 }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="row">
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Athlete Growth Over Time</h6>
                </div>
                <div class="card-body">
                    <canvas id="growthChart" width="100%" height="40"></canvas>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Athlete Status Distribution</h6>
                </div>
                <div class="card-body">
                    <canvas id="statusChart" width="100%" height="80"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">KYC Completion Status</h6>
                </div>
                <div class="card-body">
                    <canvas id="kycChart" width="100%" height="60"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Monthly Statistics</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Month</th>
                                    <th>New Athletes</th>
                                    <th>Growth</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data['athlete_growth']->take(6) as $growth)
                                    <tr>
                                        <td>{{ date('M Y', mktime(0, 0, 0, $growth->month, 1, $growth->year)) }}</td>
                                        <td>{{ $growth->count }}</td>
                                        <td>
                                            <span class="badge bg-success">+{{ $growth->count }}</span>
                                        </td>
                                    </tr>
                                @endforeach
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
// User Growth Chart
const growthCtx = document.getElementById('growthChart').getContext('2d');
new Chart(growthCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode($data['athlete_growth']->map(function($item) { return date('M Y', mktime(0, 0, 0, $item->month, 1, $item->year)); })) !!},
        datasets: [{
            label: 'New Athletes',
            data: {!! json_encode($data['athlete_growth']->pluck('count')) !!},
            borderColor: 'rgb(75, 192, 192)',
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            tension: 0.1,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

// Status Distribution Chart
const statusCtx = document.getElementById('statusChart').getContext('2d');
new Chart(statusCtx, {
    type: 'doughnut',
    data: {
        labels: {!! json_encode($data['athlete_status']->pluck('status')->map(function($status) { return ucfirst($status); })) !!},
        datasets: [{
            data: {!! json_encode($data['athlete_status']->pluck('count')) !!},
            backgroundColor: [
                '#28a745',
                '#6c757d',
                '#dc3545'
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});

// KYC Completion Chart
const kycCtx = document.getElementById('kycChart').getContext('2d');
new Chart(kycCtx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($data['kyc_completion']->pluck('aadhaar_status')->map(function($status) { return ucfirst($status); })) !!},
        datasets: [{
            label: 'Athletes',
            data: {!! json_encode($data['kyc_completion']->pluck('count')) !!},
            backgroundColor: [
                '#ffc107',
                '#17a2b8',
                '#28a745',
                '#dc3545'
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>
@endsection