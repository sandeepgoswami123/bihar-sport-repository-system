@extends('academy.layouts.app')

@section('title', 'Academy Profile')
@section('page-title', 'Academy Profile')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Academy Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        @if($academy->logo)
                            <div class="mb-3">
                                <img src="{{ asset('storage/' . $academy->logo) }}" 
                                     alt="Academy Logo" class="rounded" 
                                     style="width: 120px; height: 120px; object-fit: cover;">
                            </div>
                        @endif
                        <p><strong>Academy Name:</strong> {{ $academy->name }}</p>
                        <p><strong>Unique ID:</strong> {{ $academy->unique_id }}</p>
                        <p><strong>Email:</strong> {{ $academy->email }}</p>
                        <p><strong>Phone:</strong> {{ $academy->phone }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>State:</strong> {{ $academy->state->name ?? 'N/A' }}</p>
                        <p><strong>District:</strong> {{ $academy->district }}</p>
                        <p><strong>Status:</strong> {!! $academy->status_badge !!}</p>
                        <p><strong>Sports:</strong></p>
                        <div class="d-flex flex-wrap gap-1">
                            @foreach($academy->sports_list_names as $sport)
                                <span class="badge bg-secondary">{{ $sport }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
