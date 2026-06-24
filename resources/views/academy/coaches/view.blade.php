@extends('academy.layouts.app')

@section('title', 'View Coach')
@section('page-title', 'Coach Details')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-user-tie me-2"></i>Coach Details</h5>
                <a href="{{ route('academy.coaches') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left me-1"></i> Back to List
                </a>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold text-muted">Unique ID:</label>
                        <p>{{ $coach->unique_id }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold text-muted">Name:</label>
                        <p>{{ $coach->name }}</p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold text-muted">Discipline:</label>
                        <p>
                            @foreach($coach->discipline as $disc)
                                <span class="badge bg-secondary me-1">{{ $academy->sports_list_names[$disc] ?? $disc }}</span>
                            @endforeach
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold text-muted">Gender:</label>
                        <p>{{ ucfirst($coach->gender) }}</p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold text-muted">Mobile:</label>
                        <p>{{ $coach->mobile }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold text-muted">State:</label>
                        <p>{{ $coach->state->name ?? 'N/A' }}</p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold text-muted">Date of Joining:</label>
                        <p>{{ $coach->doj->format('d/m/Y') }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold text-muted">Period Upto:</label>
                        <p>{{ $coach->period_upto->format('d/m/Y') }}</p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold text-muted">Academy Type:</label>
                        <p>{{ ucfirst(str_replace('-', ' ', $coach->academy_type)) }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold text-muted">Location Category:</label>
                        <p>{{ ucfirst($coach->location_category) }}</p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold text-muted">Status:</label>
                        <p>
                            <span class="badge bg-{{ $coach->status === 'active' ? 'success' : 'warning' }}">
                                {{ ucfirst(str_replace('-', ' ', $coach->status)) }}
                            </span>
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold text-muted">Created At:</label>
                        <p>{{ $coach->created_at->format('d/m/Y H:i A') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
