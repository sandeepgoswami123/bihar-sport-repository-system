@extends('academy.layouts.app')

@section('title', 'View Athlete')
@section('page-title', 'Athlete Academy Details')

@section('content')
<style>
.gov-card {
    border: 1px solid #d1d5db;
    border-radius: 0;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}
.gov-header {
    background: linear-gradient(135deg, #2653c3 0%, #1e40af 100%);
    color: white;
    padding: 1rem 1.5rem;
    border-bottom: 3px solid #1e3a8a;
}
.gov-body {
    padding: 2rem;
    background: #ffffff;
}
.gov-label {
    font-size: 13px;
    font-weight: 600;
    color: #374151;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.5rem;
}
.gov-value {
    font-size: 15px;
    color: #1f2937;
    padding: 0.75rem;
    background: #f9fafb;
    border-left: 3px solid #2653c3;
    margin-bottom: 1.5rem;
}
.gov-section {
    border-bottom: 2px solid #e5e7eb;
    padding-bottom: 1.5rem;
    margin-bottom: 1.5rem;
}
.gov-section:last-child {
    border-bottom: none;
}
.badge.bg-primary {
    background-color: #2653c3 !important;
}
</style>

<div class="row">
    <div class="col-12">
        <div class="card gov-card">
            <div class="gov-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-user-circle me-2"></i>Athlete Academy Details</h5>
                <a href="{{ route('academy.athletes') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-left me-1"></i> Back to List
                </a>
            </div>
            <div class="gov-body">
                <!-- Basic Information -->
                <div class="gov-section">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="gov-label">Unique ID</div>
                            <div class="gov-value">{{ $athlete->unique_id }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="gov-label">Name</div>
                            <div class="gov-value">{{ $athlete->name }}</div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="gov-label">Gender</div>
                            <div class="gov-value">{{ ucfirst($athlete->gender) }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="gov-label">Mobile</div>
                            <div class="gov-value">{{ $athlete->mobile }}</div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="gov-label">State</div>
                            <div class="gov-value">{{ $athlete->state->name ?? 'N/A' }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="gov-label">Discipline</div>
                            <div class="gov-value">
                                @foreach($athlete->discipline as $disc)
                                    <span class="badge bg-primary me-1">{{ $academy->sports_list_names[$disc] ?? $disc }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Academy Information -->
                <div class="gov-section">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="gov-label">Date of Joining</div>
                            <div class="gov-value">{{ $athlete->doj->format('d/m/Y') }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="gov-label">Period Upto</div>
                            <div class="gov-value">{{ $athlete->period_upto->format('d/m/Y') }}</div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="gov-label">Academy Type</div>
                            <div class="gov-value">{{ ucfirst(str_replace('-', ' ', $athlete->academy_type)) }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="gov-label">Location Category</div>
                            <div class="gov-value">{{ ucfirst($athlete->location_category) }}</div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="gov-label">Status</div>
                            <div class="gov-value">
                                <span class="badge bg-{{ $athlete->status === 'active' ? 'success' : 'warning' }}">
                                    {{ ucfirst(str_replace('-', ' ', $athlete->status)) }}
                                </span>
                            </div>
                        </div>
                        @if($athlete->source)
                        <div class="col-md-6">
                            <div class="gov-label">Source</div>
                            <div class="gov-value">{{ ucfirst(str_replace('_', ' ', $athlete->source)) }}</div>
                        </div>
                        @endif
                    </div>
                    
                    @if($athlete->mashal_id)
                    <div class="row">
                        <div class="col-md-6">
                            <div class="gov-label">Mashal ID</div>
                            <div class="gov-value">{{ $athlete->mashal_id }}</div>
                        </div>
                    </div>
                    @endif
                </div>
                
                <!-- Transfer Information -->
                @if($athlete->transferred_from_academy_id)
                <div class="gov-section">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="gov-label">Transferred From</div>
                            <div class="gov-value">{{ $athlete->transferredFromAcademy->name ?? 'N/A' }}</div>
                        </div>
                        @if($athlete->transferred_at)
                        <div class="col-md-6">
                            <div class="gov-label">Transferred At</div>
                            <div class="gov-value">{{ $athlete->transferred_at->format('d/m/Y h:i A') }}</div>
                        </div>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
