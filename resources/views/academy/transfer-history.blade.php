@extends('academy.layouts.app')

@section('title', 'Transfer History')
@section('page-title', 'Transfer History')

@push('styles')
<style>
    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        box-shadow: 0 0 10px rgba(0,0,0,0.05);
        border-radius: 8px;
    }
    .table {
        min-width: 1000px;
        margin-bottom: 0;
    }
    .table th {
        white-space: nowrap;
        font-weight: 600;
        background: #f8f9fa;
    }
    .table td {
        white-space: nowrap;
        vertical-align: middle;
    }
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-exchange-alt me-2"></i>Transfer History</h5>
                <small class="text-muted">List of all athletes, coaches, and scientists transferred from this academy</small>
            </div>
        </div>
    </div>
</div>

<!-- Transferred Athletes -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0"><i class="fas fa-running me-2"></i>Transferred Athletes ({{ $transferredAthletes->count() }})</h6>
            </div>
            <div class="card-body">
                @if($transferredAthletes->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Unique ID</th>
                                    <th>Name</th>
                                    <th>Gender</th>
                                    <th>Mobile</th>
                                    <th>Transferred From</th>
                                    <th>Transferred To</th>
                                    <th>Transfer Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($transferredAthletes as $athlete)
                                    <tr>
                                        <td>{{ $athlete->unique_id }}</td>
                                        <td>{{ $athlete->name }}</td>
                                        <td>{{ ucfirst($athlete->gender) }}</td>
                                        <td>{{ $athlete->mobile }}</td>
                                        <td><span class="badge bg-warning">{{ $athlete->transferredFromAcademy->name ?? 'Unknown' }}</span></td>
                                        <td><span class="badge bg-info">{{ $athlete->academy->name ?? 'Unknown' }}</span></td>
                                        <td>{{ $athlete->transferred_at ? $athlete->transferred_at->format('d/m/Y H:i') : 'N/A' }}</td>
                                        <td>
                                            <span class="badge bg-{{ $athlete->status === 'active' ? 'success' : 'warning' }}">
                                                {{ ucfirst($athlete->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-exchange-alt fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No athletes transferred yet.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Transferred Coaches -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h6 class="mb-0"><i class="fas fa-user-tie me-2"></i>Transferred Coaches ({{ $transferredCoaches->count() }})</h6>
            </div>
            <div class="card-body">
                @if($transferredCoaches->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Unique ID</th>
                                    <th>Name</th>
                                    <th>Gender</th>
                                    <th>Mobile</th>
                                    <th>Transferred From</th>
                                    <th>Transferred To</th>
                                    <th>Transfer Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($transferredCoaches as $coach)
                                    <tr>
                                        <td>{{ $coach->unique_id }}</td>
                                        <td>{{ $coach->name }}</td>
                                        <td>{{ ucfirst($coach->gender) }}</td>
                                        <td>{{ $coach->mobile }}</td>
                                        <td><span class="badge bg-warning">{{ $coach->transferredFromAcademy->name ?? 'Unknown' }}</span></td>
                                        <td><span class="badge bg-info">{{ $coach->academy->name ?? 'Unknown' }}</span></td>
                                        <td>{{ $coach->transferred_at ? $coach->transferred_at->format('d/m/Y H:i') : 'N/A' }}</td>
                                        <td>
                                            <span class="badge bg-{{ $coach->status === 'active' ? 'success' : 'warning' }}">
                                                {{ ucfirst($coach->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-exchange-alt fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No coaches transferred yet.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Transferred Scientists -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0"><i class="fas fa-microscope me-2"></i>Transferred Scientists ({{ $transferredScientists->count() }})</h6>
            </div>
            <div class="card-body">
                @if($transferredScientists->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Unique ID</th>
                                    <th>Name</th>
                                    <th>Category</th>
                                    <th>Gender</th>
                                    <th>Mobile</th>
                                    <th>Transferred From</th>
                                    <th>Transferred To</th>
                                    <th>Transfer Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($transferredScientists as $scientist)
                                    <tr>
                                        <td>{{ $scientist->unique_id }}</td>
                                        <td>{{ $scientist->name }}</td>
                                        <td><span class="badge bg-secondary">{{ $scientist->category ?? 'N/A' }}</span></td>
                                        <td>{{ ucfirst($scientist->gender) }}</td>
                                        <td>{{ $scientist->mobile }}</td>
                                        <td><span class="badge bg-warning">{{ $scientist->transferredFromAcademy->name ?? 'Unknown' }}</span></td>
                                        <td><span class="badge bg-info">{{ $scientist->academy->name ?? 'Unknown' }}</span></td>
                                        <td>{{ $scientist->transferred_at ? $scientist->transferred_at->format('d/m/Y H:i') : 'N/A' }}</td>
                                        <td>
                                            <span class="badge bg-{{ $scientist->status === 'active' ? 'success' : 'warning' }}">
                                                {{ ucfirst($scientist->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-exchange-alt fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No scientists transferred yet.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
