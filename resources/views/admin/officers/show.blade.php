@extends('layouts.admin')
@section('title', 'Officer Details')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0" style="color: var(--text-color);">Officer Details</h1>
            <p class="mb-0" style="color: var(--text-muted);">View officer information</p>
        </div>
        <div>
            <a href="{{ route('admin.officers.index') }}" class="btn btn-outline-secondary me-2">
                <i class="fas fa-arrow-left me-2"></i>Back to List
            </a>
            <a href="{{ route('admin.officers.edit', $officer->id) }}" class="btn btn-warning">
                <i class="fas fa-edit me-2"></i>Edit
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    @if($officer->photo)
                        <img src="{{ asset('storage/' . $officer->photo) }}" alt="{{ $officer->name }}" 
                             class="rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                    @else
                        <div class="mx-auto mb-3" style="width: 150px; height: 150px; background: #007bff; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 3rem; font-weight: bold;">
                            {{ strtoupper(substr($officer->name, 0, 1)) }}
                        </div>
                    @endif
                    <h4 style="color: var(--text-color);">{{ $officer->name }}</h4>
                    <p class="text-muted">{{ $officer->designation }}</p>
                    <div class="mt-3">
                        {!! $officer->status_badge !!}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header">
                    <h5 class="mb-0" style="color: var(--text-color);">Personal Information</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong style="color: var(--text-color);">Name:</strong>
                        </div>
                        <div class="col-md-8">
                            <span style="color: var(--text-muted);">{{ $officer->name }}</span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong style="color: var(--text-color);">Email:</strong>
                        </div>
                        <div class="col-md-8">
                            <span style="color: var(--text-muted);">{{ $officer->email }}</span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong style="color: var(--text-color);">Phone:</strong>
                        </div>
                        <div class="col-md-8">
                            <span style="color: var(--text-muted);">{{ $officer->phone }}</span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong style="color: var(--text-color);">Designation:</strong>
                        </div>
                        <div class="col-md-8">
                            <span style="color: var(--text-muted);">{{ $officer->designation }}</span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong style="color: var(--text-color);">Sports:</strong>
                        </div>
                        <div class="col-md-8">
                            <span class="badge bg-info">{{ $officer->sports }}</span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong style="color: var(--text-color);">Status:</strong>
                        </div>
                        <div class="col-md-8">
                            {!! $officer->status_badge !!}
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong style="color: var(--text-color);">Created At:</strong>
                        </div>
                        <div class="col-md-8">
                            <span style="color: var(--text-muted);">{{ $officer->created_at->format('d M Y, h:i A') }}</span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong style="color: var(--text-color);">Last Updated:</strong>
                        </div>
                        <div class="col-md-8">
                            <span style="color: var(--text-muted);">{{ $officer->updated_at->format('d M Y, h:i A') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
