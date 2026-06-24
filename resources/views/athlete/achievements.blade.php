@extends('layouts.athlete-modern')

@section('title', 'My Achievements - Bihar Sports')

@section('content')
<!-- Header -->
<div class="gov-header">
    <div class="gov-header-content">
        <div class="gov-title-section">
            <div class="gov-icon">
                <i class="fas fa-trophy"></i>
            </div>
            <div class="gov-title-text">
                <h1>My Achievements</h1>
                <p>View and manage your sports achievements</p>
            </div>
        </div>
        <a href="{{ route('athlete.profile') }}" class="gov-btn gov-btn-primary">
            <i class="fas fa-plus me-1"></i> Add Achievement
        </a>
    </div>
</div>

<!-- Achievements Grid -->
<div class="gov-achievements-grid">
    @if($athlete->achievements && is_array($athlete->achievements) && count(array_filter($athlete->achievements)) > 0)
        @foreach(array_filter($athlete->achievements) as $index => $achievement)
        <div class="achievement-card">
            <div class="achievement-rank">
                <div class="rank-badge rank-{{ ($index % 3) + 1 }}">
                    @if($index == 0) <i class="fas fa-crown"></i>
                    @elseif($index == 1) <i class="fas fa-medal"></i>
                    @else <i class="fas fa-trophy"></i>
                    @endif
                </div>
                <span class="rank-number">#{{ $index + 1 }}</span>
            </div>
            <div class="achievement-details">
                <h3>{{ $achievement['title'] ?? 'Achievement Title' }}</h3>
                <p><i class="fas fa-calendar-alt me-1"></i>{{ $achievement['event'] ?? 'Competition Event' }}</p>
                <div class="achievement-meta">
                    <span class="meta-item"><i class="fas fa-award me-1"></i><strong>Position:</strong> {{ $achievement['position'] ?? 'N/A' }}</span>
                    <span class="meta-item"><i class="fas fa-calendar me-1"></i><strong>Year:</strong> {{ $achievement['year'] ?? date('Y') }}</span>
                </div>
            </div>
        </div>
        @endforeach
    @else
        <div class="empty-achievements">
            <div class="empty-icon">
                <i class="fas fa-trophy"></i>
            </div>
            <h3>No Achievements Added</h3>
            <p>Start building your achievement portfolio by adding your sports achievements</p>
            <a href="{{ route('athlete.profile') }}" class="gov-btn gov-btn-primary">
                <i class="fas fa-plus me-1"></i> Add Your First Achievement
            </a>
        </div>
    @endif
</div>
@endsection
