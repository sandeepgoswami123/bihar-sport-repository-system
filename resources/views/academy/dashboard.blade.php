@extends('academy.layouts.app')

@section('title', 'Academy Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="row">
    <!-- Stats Cards -->
    <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <p class="text-muted mb-1 small">Total Athletes</p>
                        <h2 class="mb-0 fw-bold text-primary">{{ $athletesCount }}</h2>
                    </div>
                    <div class="bg-primary bg-opacity-10 rounded p-3">
                        <i class="fas fa-running fa-2x text-primary"></i>
                    </div>
                </div>
                <a href="{{ route('academy.athletes') }}" class="btn btn-primary btn-sm w-100">
                    <i class="fas fa-eye me-1"></i> View Details
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <p class="text-muted mb-1 small">Total Coaches</p>
                        <h2 class="mb-0 fw-bold text-success">{{ $coachesCount }}</h2>
                    </div>
                    <div class="bg-success bg-opacity-10 rounded p-3">
                        <i class="fas fa-user-tie fa-2x text-success"></i>
                    </div>
                </div>
                <a href="{{ route('academy.coaches') }}" class="btn btn-success btn-sm w-100">
                    <i class="fas fa-eye me-1"></i> View Details
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <p class="text-muted mb-1 small">Sports Scientists</p>
                        <h2 class="mb-0 fw-bold text-info">{{ $scientistsCount }}</h2>
                    </div>
                    <div class="bg-info bg-opacity-10 rounded p-3">
                        <i class="fas fa-microscope fa-2x text-info"></i>
                    </div>
                </div>
                <a href="{{ route('academy.sports-scientists') }}" class="btn btn-info btn-sm w-100">
                    <i class="fas fa-eye me-1"></i> View Details
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Chart -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Distribution</h5>
            </div>
            <div class="card-body">
                <canvas id="distributionChart" height="200"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Sports-wise Athletes</h5>
            </div>
            <div class="card-body">
                <canvas id="sportsChart" height="200"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Overview</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span>Athletes</span>
                        <strong>{{ $athletesCount }}</strong>
                    </div>
                    <div class="progress" style="height: 25px;">
                        <div class="progress-bar bg-primary" style="width: {{ $athletesCount > 0 ? ($athletesCount / max($athletesCount + $coachesCount + $scientistsCount, 1) * 100) : 0 }}%">
                            {{ $athletesCount }}
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span>Coaches</span>
                        <strong>{{ $coachesCount }}</strong>
                    </div>
                    <div class="progress" style="height: 25px;">
                        <div class="progress-bar bg-success" style="width: {{ $coachesCount > 0 ? ($coachesCount / max($athletesCount + $coachesCount + $scientistsCount, 1) * 100) : 0 }}%">
                            {{ $coachesCount }}
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span>Scientists</span>
                        <strong>{{ $scientistsCount }}</strong>
                    </div>
                    <div class="progress" style="height: 25px;">
                        <div class="progress-bar bg-info" style="width: {{ $scientistsCount > 0 ? ($scientistsCount / max($athletesCount + $coachesCount + $scientistsCount, 1) * 100) : 0 }}%">
                            {{ $scientistsCount }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Sports-wise Distribution Chart -->
<div class="row">
    <div class="col-12 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-gradient" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <h5 class="mb-0 text-white"><i class="fas fa-chart-line me-2"></i>Sports-wise Distribution (Athletes, Coaches & Scientists)</h5>
            </div>
            <div class="card-body" style="padding: 30px;">
                <canvas id="sportsWiseChart" height="100"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Separate Sports-wise Charts -->
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <h6 class="mb-0 text-white"><i class="fas fa-running me-2"></i>Athletes by Sports</h6>
            </div>
            <div class="card-body" style="padding: 20px;">
                <canvas id="athletesSportsChart" height="250"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm">
            <div class="card-header" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%);">
                <h6 class="mb-0 text-white"><i class="fas fa-user-tie me-2"></i>Coaches by Sports</h6>
            </div>
            <div class="card-body" style="padding: 20px;">
                <canvas id="coachesSportsChart" height="250"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm">
            <div class="card-header" style="background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);">
                <h6 class="mb-0 text-white"><i class="fas fa-microscope me-2"></i>Scientists by Sports</h6>
            </div>
            <div class="card-body" style="padding: 20px;">
                <canvas id="scientistsSportsChart" height="250"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
<script>
// Distribution Chart
const ctx = document.getElementById('distributionChart');
if (ctx) {
    const athletesCount = {{ $athletesCount ?? 0 }};
    const coachesCount = {{ $coachesCount ?? 0 }};
    const scientistsCount = {{ $scientistsCount ?? 0 }};
    
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Athletes', 'Coaches', 'Scientists'],
            datasets: [{
                data: [athletesCount, coachesCount, scientistsCount],
                backgroundColor: ['#667eea', '#28a745', '#17a2b8'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                datalabels: { display: false },
                legend: {
                    position: 'bottom'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.label + ': ' + context.parsed;
                        }
                    }
                }
            }
        }
    });
}

// Sports-wise Chart
const sportsCtx = document.getElementById('sportsChart');
if (sportsCtx) {
    try {
        const sportsData = {!! json_encode($sportsData ?? []) !!};
        
        if (sportsData && sportsData.length > 0) {
            const labels = sportsData.map(item => item.sport);
            const athletesData = sportsData.map(item => item.athletes || 0);
            const coachesData = sportsData.map(item => item.coaches || 0);
            const scientistsData = sportsData.map(item => item.scientists || 0);
            
            new Chart(sportsCtx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Athletes',
                            data: athletesData,
                            backgroundColor: '#667eea',
                            borderWidth: 0
                        },
                        {
                            label: 'Coaches',
                            data: coachesData,
                            backgroundColor: '#28a745',
                            borderWidth: 0
                        },
                        {
                            label: 'Scientists',
                            data: scientistsData,
                            backgroundColor: '#17a2b8',
                            borderWidth: 0
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        datalabels: {
                            display: true,
                            color: '#fff',
                            font: { size: 10, weight: 'bold' },
                            anchor: 'center',
                            align: 'center',
                            formatter: function(value) {
                                return value > 0 ? value : '';
                            }
                        },
                        legend: {
                            display: true,
                            position: 'bottom'
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1,
                                precision: 0
                            }
                        },
                        x: {
                            ticks: {
                                maxRotation: 45,
                                minRotation: 45,
                                autoSkip: false
                            }
                        }
                    }
                }
            });
        } else {
            sportsCtx.parentElement.innerHTML = '<p class="text-center text-muted py-4">No sports data available</p>';
        }
    } catch (error) {
        console.error('Error rendering sports chart:', error);
        sportsCtx.parentElement.innerHTML = '<p class="text-center text-danger py-4">Error loading chart</p>';
    }
}

// Sports-wise Combined Chart
const sportsWiseCtx = document.getElementById('sportsWiseChart');
if (sportsWiseCtx) {
    try {
        const sportsData = {!! json_encode($sportsData ?? []) !!};
        
        if (sportsData && sportsData.length > 0) {
            const labels = sportsData.map(item => item.sport);
            const athletesData = sportsData.map(item => item.athletes || 0);
            const coachesData = sportsData.map(item => item.coaches || 0);
            const scientistsData = sportsData.map(item => item.scientists || 0);
            
            new Chart(sportsWiseCtx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Athletes',
                            data: athletesData,
                            borderColor: '#667eea',
                            backgroundColor: 'rgba(102, 126, 234, 0.1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4,
                            pointRadius: 5,
                            pointHoverRadius: 7,
                            pointBackgroundColor: '#667eea',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2
                        },
                        {
                            label: 'Coaches',
                            data: coachesData,
                            borderColor: '#28a745',
                            backgroundColor: 'rgba(40, 167, 69, 0.1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4,
                            pointRadius: 5,
                            pointHoverRadius: 7,
                            pointBackgroundColor: '#28a745',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2
                        },
                        {
                            label: 'Scientists',
                            data: scientistsData,
                            borderColor: '#17a2b8',
                            backgroundColor: 'rgba(23, 162, 184, 0.1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4,
                            pointRadius: 5,
                            pointHoverRadius: 7,
                            pointBackgroundColor: '#17a2b8',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false
                    },
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            labels: {
                                font: { size: 14, weight: 'bold' },
                                padding: 15,
                                usePointStyle: true,
                                pointStyle: 'circle',
                                filter: function(item, chart) {
                                    return chart.datasets[item.datasetIndex].data.some(v => v > 0);
                                }
                            }
                        },
                        tooltip: {
                            enabled: true,
                            backgroundColor: 'rgba(0,0,0,0.9)',
                            padding: 15,
                            titleFont: { size: 15, weight: 'bold' },
                            bodyFont: { size: 14 },
                            borderColor: '#ddd',
                            borderWidth: 1,
                            filter: function(tooltipItem) {
                                return tooltipItem.parsed.y > 0;
                            },
                            callbacks: {
                                title: function(context) {
                                    return context[0].label;
                                },
                                label: function(context) {
                                    const label = context.dataset.label || '';
                                    const value = context.parsed.y;
                                    return value > 0 ? label + ': ' + value : null;
                                },
                                afterLabel: function(context) {
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = total > 0 ? ((context.parsed.y / total) * 100).toFixed(1) : 0;
                                    return context.parsed.y > 0 ? '(' + percentage + '%)' : null;
                                }
                            }
                        },
                        datalabels: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { 
                                stepSize: 1, 
                                precision: 0, 
                                font: { size: 13 }
                            },
                            grid: {
                                color: 'rgba(0,0,0,0.08)',
                                drawBorder: false
                            }
                        },
                        x: {
                            ticks: { 
                                font: { size: 13 },
                                autoSkip: false
                            },
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        } else {
            sportsWiseCtx.parentElement.innerHTML = '<p class="text-center text-muted py-3">No sports data available</p>';
        }
    } catch (error) {
        console.error('Error rendering sports-wise chart:', error);
        sportsWiseCtx.parentElement.innerHTML = '<p class="text-center text-danger py-3">Error loading chart</p>';
    }
}

// Athletes by Sports Chart
const athletesSportsCtx = document.getElementById('athletesSportsChart');
if (athletesSportsCtx) {
    try {
        const sportsData = {!! json_encode($sportsData ?? []) !!};
        
        if (sportsData && sportsData.length > 0) {
            const labels = sportsData.map(item => item.sport);
            const athletesData = sportsData.map(item => item.athletes || 0);
            
            new Chart(athletesSportsCtx, {
                type: 'polarArea',
                data: {
                    labels: labels,
                    datasets: [{
                        data: athletesData,
                        backgroundColor: [
                            'rgba(102, 126, 234, 0.7)',
                            'rgba(118, 75, 162, 0.7)',
                            'rgba(52, 152, 219, 0.7)',
                            'rgba(155, 89, 182, 0.7)',
                            'rgba(52, 73, 94, 0.7)',
                            'rgba(41, 128, 185, 0.7)'
                        ],
                        borderColor: '#fff',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right',
                            labels: {
                                font: { size: 11 },
                                padding: 10,
                                filter: function(item, chart) {
                                    return chart.datasets[0].data[item.index] > 0;
                                }
                            }
                        },
                        tooltip: {
                            enabled: true,
                            filter: function(tooltipItem) {
                                return tooltipItem.parsed.r > 0;
                            },
                            callbacks: {
                                title: function(context) {
                                    return context[0].label;
                                },
                                label: function(context) {
                                    const value = context.parsed.r;
                                    return value > 0 ? 'Athletes: ' + value : null;
                                },
                                afterLabel: function(context) {
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = total > 0 ? ((context.parsed.r / total) * 100).toFixed(1) : 0;
                                    return context.parsed.r > 0 ? 'Share: ' + percentage + '%' : null;
                                }
                            }
                        },
                        datalabels: { display: false }
                    },
                    scales: {
                        r: {
                            beginAtZero: true,
                            ticks: { stepSize: 1, precision: 0 }
                        }
                    }
                }
            });
        } else {
            athletesSportsCtx.parentElement.innerHTML = '<p class="text-center text-muted py-3">No data</p>';
        }
    } catch (error) {
        console.error('Error rendering athletes sports chart:', error);
    }
}

// Coaches by Sports Chart
const coachesSportsCtx = document.getElementById('coachesSportsChart');
if (coachesSportsCtx) {
    try {
        const sportsData = {!! json_encode($sportsData ?? []) !!};
        
        if (sportsData && sportsData.length > 0) {
            const labels = sportsData.map(item => item.sport);
            const coachesData = sportsData.map(item => item.coaches || 0);
            
            new Chart(coachesSportsCtx, {
                type: 'radar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Coaches',
                        data: coachesData,
                        backgroundColor: 'rgba(40, 167, 69, 0.2)',
                        borderColor: '#28a745',
                        borderWidth: 3,
                        pointBackgroundColor: '#28a745',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            enabled: true,
                            filter: function(tooltipItem) {
                                return tooltipItem.parsed.r > 0;
                            },
                            callbacks: {
                                title: function(context) {
                                    return context[0].label;
                                },
                                label: function(context) {
                                    const value = context.parsed.r;
                                    return value > 0 ? 'Coaches: ' + value : null;
                                },
                                afterLabel: function(context) {
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = total > 0 ? ((context.parsed.r / total) * 100).toFixed(1) : 0;
                                    return context.parsed.r > 0 ? 'Share: ' + percentage + '%' : null;
                                }
                            }
                        },
                        datalabels: { display: false }
                    },
                    scales: {
                        r: {
                            beginAtZero: true,
                            ticks: { 
                                stepSize: 1, 
                                precision: 0,
                                font: { size: 11 }
                            },
                            pointLabels: {
                                font: { size: 11 }
                            }
                        }
                    }
                }
            });
        } else {
            coachesSportsCtx.parentElement.innerHTML = '<p class="text-center text-muted py-3">No data</p>';
        }
    } catch (error) {
        console.error('Error rendering coaches sports chart:', error);
    }
}

// Scientists by Sports Chart
const scientistsSportsCtx = document.getElementById('scientistsSportsChart');
if (scientistsSportsCtx) {
    try {
        const sportsData = {!! json_encode($sportsData ?? []) !!};
        
        if (sportsData && sportsData.length > 0) {
            const labels = sportsData.map(item => item.sport);
            const scientistsData = sportsData.map(item => item.scientists || 0);
            
            new Chart(scientistsSportsCtx, {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        data: scientistsData,
                        backgroundColor: [
                            'rgba(23, 162, 184, 0.9)',
                            'rgba(19, 132, 150, 0.9)',
                            'rgba(32, 201, 151, 0.9)',
                            'rgba(13, 202, 240, 0.9)',
                            'rgba(0, 123, 255, 0.9)',
                            'rgba(108, 117, 125, 0.9)'
                        ],
                        borderColor: '#fff',
                        borderWidth: 3,
                        hoverOffset: 10
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                font: { size: 11 },
                                padding: 10,
                                usePointStyle: true,
                                filter: function(item, chart) {
                                    return chart.datasets[0].data[item.index] > 0;
                                }
                            }
                        },
                        tooltip: {
                            enabled: true,
                            filter: function(tooltipItem) {
                                return tooltipItem.parsed > 0;
                            },
                            callbacks: {
                                title: function(context) {
                                    return context[0].label;
                                },
                                label: function(context) {
                                    const value = context.parsed;
                                    return value > 0 ? 'Scientists: ' + value : null;
                                },
                                afterLabel: function(context) {
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = total > 0 ? ((context.parsed / total) * 100).toFixed(1) : 0;
                                    return context.parsed > 0 ? 'Share: ' + percentage + '%' : null;
                                }
                            }
                        },
                        datalabels: {
                            display: true,
                            color: '#fff',
                            font: { size: 13, weight: 'bold' },
                            formatter: function(value) {
                                return value > 0 ? value : '';
                            }
                        }
                    }
                }
            });
        } else {
            scientistsSportsCtx.parentElement.innerHTML = '<p class="text-center text-muted py-3">No data</p>';
        }
    } catch (error) {
        console.error('Error rendering scientists sports chart:', error);
    }
}
</script>
@endpush