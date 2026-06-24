@extends('layouts.admin')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">KYC Management Dashboard</h1>
        @if(\App\Services\AuthService::hasPermission('kyc.view'))
        <div class="d-flex gap-2">
            <a href="{{ route('admin.kyc.pending') }}" class="btn btn-warning">
                <i class="fas fa-clock me-2"></i>Pending KYC
            </a>
            <a href="{{ route('admin.kyc.verified') }}" class="btn btn-success">
                <i class="fas fa-check-circle me-2"></i>Verified KYC
            </a>
        </div>
        @endif
    </div>

    <!-- Registration & KYC Stats -->
    <div class="row mb-4">
        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Athletes</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_athletes'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Google Registrations</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['google_registrations'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fab fa-google fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pending KYC</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['pending_kyc'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-hourglass-half fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Verified KYC</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['verified_kyc'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Failed KYC</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['failed_kyc'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-times-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Approved Athletes</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['approved_athletes'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent KYC Activity -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Recent KYC Activity</h6>
                </div>
                <div class="card-body">
                    <!-- Desktop Table View -->
                    <div class="d-none d-md-block">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Athlete</th>
                                        <th>Aadhaar Number</th>
                                        <th>Status</th>
                                        <th>Last Updated</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentKyc as $athlete)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar me-3">
                                                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                                             style="width: 35px; height: 35px;">
                                                            {{ strtoupper(substr($athlete->name, 0, 1)) }}
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <div class="fw-bold">{{ $athlete->name }}</div>
                                                        <div class="text-muted small">{{ $athlete->email }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                @if($athlete->aadhaar_number)
                                                    <span class="font-monospace">{{ substr($athlete->aadhaar_number, 0, 4) }}****{{ substr($athlete->aadhaar_number, -4) }}</span>
                                                @else
                                                    <span class="text-muted">Not provided</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $athlete->aadhaar_status === 'verified' ? 'success' : ($athlete->aadhaar_status === 'failed' ? 'danger' : 'warning') }}">
                                                    {{ ucfirst(str_replace('_', ' ', $athlete->aadhaar_status)) }}
                                                </span>
                                            </td>
                                            <td>{{ $athlete->updated_at->format('M d, Y H:i') }}</td>
                                            <td>
                                                @if(\App\Services\AuthService::hasPermission('kyc.view'))
                                                <a href="{{ route('admin.kyc.show', $athlete) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4">
                                                <i class="fas fa-id-card fa-3x text-muted mb-3"></i>
                                                <p class="text-muted">No KYC submissions yet</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        @if($recentKyc->hasPages())
                            <x-pagination-controls :paginator="$recentKyc" position="bottom" />
                        @endif
                    </div>
                    
                    <!-- Mobile Card View -->
                    <div class="d-md-none">
                        @forelse($recentKyc as $athlete)
                            <div class="card mb-3 border-start border-primary border-3">
                                <div class="card-body p-3">
                                    <div class="d-flex align-items-start justify-content-between mb-2">
                                        <div class="d-flex align-items-center flex-grow-1">
                                            <div class="avatar me-3">
                                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                                     style="width: 40px; height: 40px;">
                                                    {{ strtoupper(substr($athlete->name, 0, 1)) }}
                                                </div>
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="fw-bold mb-1">{{ $athlete->name }}</div>
                                                <div class="text-muted small mb-1">{{ $athlete->email }}</div>
                                                <div class="small text-muted">
                                                    <i class="fas fa-clock me-1"></i>{{ $athlete->updated_at->format('M d, Y H:i') }}
                                                </div>
                                            </div>
                                        </div>
                                        @if(\App\Services\AuthService::hasPermission('kyc.view'))
                                        <a href="{{ route('admin.kyc.show', $athlete) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @endif
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <div class="small text-muted mb-1">Aadhaar Number</div>
                                            @if($athlete->aadhaar_number)
                                                <div class="font-monospace small">{{ substr($athlete->aadhaar_number, 0, 4) }}****{{ substr($athlete->aadhaar_number, -4) }}</div>
                                            @else
                                                <div class="text-muted small">Not provided</div>
                                            @endif
                                        </div>
                                        <div class="col-6">
                                            <div class="small text-muted mb-1">Status</div>
                                            <span class="badge bg-{{ $athlete->aadhaar_status === 'verified' ? 'success' : ($athlete->aadhaar_status === 'failed' ? 'danger' : 'warning') }}">
                                                {{ ucfirst(str_replace('_', ' ', $athlete->aadhaar_status)) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5">
                                <i class="fas fa-id-card fa-3x text-muted mb-3"></i>
                                <p class="text-muted mb-0">No KYC submissions yet</p>
                            </div>
                        @endforelse
                        @if($recentKyc->hasPages())
                            <x-pagination-controls :paginator="$recentKyc" position="bottom" />
                        @endif
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Registrations -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">Recent Google Registrations</h6>
                </div>
                <div class="card-body">
                    @forelse($recentRegistrations as $athlete)
                        <div class="d-flex align-items-center mb-3">
                            <div class="avatar me-3">
                                <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center" 
                                     style="width: 35px; height: 35px;">
                                    {{ strtoupper(substr($athlete->name, 0, 1)) }}
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-bold">{{ $athlete->name }}</div>
                                <div class="text-muted small">{{ $athlete->email }}</div>
                                <div class="text-muted small">
                                    <i class="fas fa-clock me-1"></i>{{ $athlete->created_at ? $athlete->created_at->diffForHumans() : 'Unknown' }}
                                </div>
                            </div>
                            <div>
                                <span class="badge bg-{{ $athlete->aadhaar_status === 'verified' ? 'success' : ($athlete->aadhaar_status === 'pending' ? 'warning' : 'danger') }}">
                                    {{ ucfirst(str_replace('_', ' ', $athlete->aadhaar_status)) }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4">
                            <i class="fab fa-google fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No recent registrations</p>
                        </div>
                    @endforelse
                    @if($recentRegistrations->hasPages())
                        <x-pagination-controls :paginator="$recentRegistrations" position="bottom" />
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection