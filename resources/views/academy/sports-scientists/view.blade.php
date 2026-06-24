@extends('academy.layouts.app')

@section('title', 'View Sports Scientist')
@section('page-title', 'Sports Scientist Details')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-microscope me-2"></i>Sports Scientist Details</h5>
                <a href="{{ route('academy.sports-scientists') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left me-1"></i> Back to List
                </a>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold text-muted">Unique ID:</label>
                        <p>{{ $scientist->unique_id }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold text-muted">Name:</label>
                        <p>{{ $scientist->name }}</p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold text-muted">Discipline:</label>
                        <p>
                            @foreach($scientist->discipline as $disc)
                                <span class="badge bg-secondary me-1">{{ $academy->sports_list_names[$disc] ?? $disc }}</span>
                            @endforeach
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold text-muted">Category:</label>
                        <p><span class="badge bg-info">{{ $scientist->category ?? 'N/A' }}</span></p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold text-muted">Gender:</label>
                        <p>{{ ucfirst($scientist->gender) }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold text-muted">Mobile:</label>
                        <p>{{ $scientist->mobile }}</p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold text-muted">State:</label>
                        <p>{{ $scientist->state->name ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold text-muted">Date of Joining:</label>
                        <p>{{ $scientist->doj->format('d/m/Y') }}</p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold text-muted">Period Upto:</label>
                        <p>{{ $scientist->period_upto->format('d/m/Y') }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold text-muted">Academy Type:</label>
                        <p>{{ ucfirst(str_replace('-', ' ', $scientist->academy_type)) }}</p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold text-muted">Location Category:</label>
                        <p>{{ ucfirst($scientist->location_category) }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold text-muted">Status:</label>
                        <p>
                            <span class="badge bg-{{ $scientist->status === 'active' ? 'success' : 'warning' }}">
                                {{ ucfirst(str_replace('-', ' ', $scientist->status)) }}
                            </span>
                        </p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold text-muted">Created At:</label>
                        <p>{{ $scientist->created_at->format('d/m/Y H:i A') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
