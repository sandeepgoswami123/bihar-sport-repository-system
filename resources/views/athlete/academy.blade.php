@extends('layouts.athlete-modern')

@section('title', 'Academies - Bihar Sports')

@section('content')
<div style="max-width: 100%; overflow-x: hidden;">
    <!-- Header -->
    <div class="gov-header">
        <div class="gov-header-content">
            <div class="gov-title-section">
                <div class="gov-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div class="gov-title-text">
                    <h1>Training Academies</h1>
                    <p>View all registered sports academies in Bihar</p>
                </div>
            </div>
            @if($athlete->academy)
                <span class="badge bg-success" style="padding: 8px 16px; font-size: 13px;">
                    <i class="fas fa-check-circle me-1"></i> Enrolled
                </span>
            @endif
        </div>
    </div>

    <!-- My Academy Section -->
    @if($athlete->academy)
    <div class="gov-section">
        <div class="gov-section-header">
            <h2><i class="fas fa-star"></i> My Academy</h2>
        </div>
        
        <div class="gov-card" style="border: 2px solid var(--gov-primary); background: linear-gradient(135deg, rgba(30, 64, 175, 0.05) 0%, rgba(30, 64, 175, 0.02) 100%);">
            <div class="gov-card-body" style="padding: 24px;">
                <div class="row align-items-center g-3">
                    <div class="col-md-8">
                        <h3 style="font-size: 18px; font-weight: 600; color: var(--gov-dark); margin-bottom: 8px;">
                            <i class="fas fa-graduation-cap text-primary me-2"></i>{{ $athlete->academy->name }}
                        </h3>
                        <div class="info-rows" style="margin-top: 16px;">
                            <div class="info-row">
                                <span class="label"><i class="fas fa-map-marker-alt me-1"></i>Location:</span>
                                <span class="value">{{ $athlete->academy->location ?? 'Bihar' }}</span>
                            </div>
                            <div class="info-row">
                                <span class="label"><i class="fas fa-id-card me-1"></i>Academy ID:</span>
                                <span class="value">{{ $athlete->academy->unique_id ?? 'N/A' }}</span>
                            </div>
                            @if($athlete->academy->email)
                            <div class="info-row">
                                <span class="label"><i class="fas fa-envelope me-1"></i>Email:</span>
                                <span class="value">{{ $athlete->academy->email }}</span>
                            </div>
                            @endif
                            @if($athlete->academy->phone)
                            <div class="info-row">
                                <span class="label"><i class="fas fa-phone me-1"></i>Phone:</span>
                                <span class="value">{{ $athlete->academy->phone }}</span>
                            </div>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4 text-center">
                        <div style="width: 80px; height: 80px; background: var(--gov-primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 4px 12px rgba(30, 64, 175, 0.2);">
                            <i class="fas fa-graduation-cap" style="font-size: 32px; color: white;"></i>
                        </div>
                        <span class="badge bg-success mt-3" style="font-size: 12px;">
                            <i class="fas fa-check-circle me-1"></i>Currently Enrolled
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- All Academies Section -->
    <div class="gov-section">
        <div class="gov-section-header">
            <h2><i class="fas fa-building"></i> All Academies</h2>
            <span class="badge bg-primary" style="font-size: 12px;">{{ $academies->count() }} Total</span>
        </div>
        
        <div class="gov-cards-grid">
            @forelse($academies as $academy)
            <div class="gov-card {{ $athlete->academy_id == $academy->id ? 'border-primary' : '' }}" style="{{ $athlete->academy_id == $academy->id ? 'border-width: 2px;' : '' }}">
                <div class="gov-card-header">
                    <i class="fas fa-graduation-cap"></i>
                    <span>{{ $academy->name }}</span>
                    @if($athlete->academy_id == $academy->id)
                        <span class="badge bg-primary ms-auto" style="font-size: 10px;"><i class="fas fa-check"></i></span>
                    @endif
                </div>
                <div class="gov-card-body">
                    <div class="info-rows">
                        <div class="info-row">
                            <span class="label"><i class="fas fa-map-marker-alt me-1"></i>Location:</span>
                            <span class="value">{{ $academy->location ?? 'Bihar' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="label"><i class="fas fa-id-card me-1"></i>ID:</span>
                            <span class="value">{{ $academy->unique_id ?? 'N/A' }}</span>
                        </div>
                        @if($academy->email)
                        <div class="info-row">
                            <span class="label"><i class="fas fa-envelope me-1"></i>Email:</span>
                            <span class="value" style="font-size: 11px; word-break: break-all;">{{ $academy->email }}</span>
                        </div>
                        @endif
                        @if($academy->phone)
                        <div class="info-row">
                            <span class="label"><i class="fas fa-phone me-1"></i>Phone:</span>
                            <span class="value">{{ $academy->phone }}</span>
                        </div>
                        @endif
                        <div class="info-row">
                            <span class="label"><i class="fas fa-circle me-1" style="color: {{ $academy->status == 'active' ? '#059669' : '#dc2626' }};"></i>Status:</span>
                            <span class="value">{{ ucfirst($academy->status) }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="empty-achievements">
                <div class="empty-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <h3>No Academies Found</h3>
                <p>There are currently no registered academies in the system</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
