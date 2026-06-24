@extends('layouts.athlete-modern')

@section('title', 'Sports Events - Bihar Sports')

@section('content')
<!-- Header -->
<div class="gov-header">
    <div class="gov-header-content">
        <div class="gov-title-section">
            <div class="gov-icon">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <div class="gov-title-text">
                <h1>Sports Events & Tournaments</h1>
                <p>View all upcoming and past sports events</p>
            </div>
        </div>
        <span class="badge bg-primary" style="padding: 8px 16px; font-size: 13px;">
            <i class="fas fa-trophy me-1"></i> {{ $events->count() }} Events
        </span>
    </div>
</div>

@if($events->count() > 0)
@php
    $now = \Carbon\Carbon::now('Asia/Kolkata');
    $upcomingEvents = $events->filter(function($event) use ($now) {
        return $event->tournament && \Carbon\Carbon::parse($event->tournament->start_date)->gte($now);
    })->take(5);
    
    // If no upcoming events, show recent past events
    $carouselEvents = $upcomingEvents->count() > 0 ? $upcomingEvents : $events->filter(function($event) use ($now) {
        return $event->tournament && \Carbon\Carbon::parse($event->tournament->end_date)->lt($now);
    })->sortByDesc(function($event) {
        return $event->tournament->end_date;
    })->take(5);
    
    $showingUpcoming = $upcomingEvents->count() > 0;
@endphp

<!-- Events Carousel -->
<div class="gov-section">
    <div class="gov-section-header">
        <h2><i class="fas fa-calendar-{{ $showingUpcoming ? 'check' : 'alt' }}"></i> {{ $showingUpcoming ? 'Upcoming Events' : 'Recent Past Events' }}</h2>
        <span class="badge bg-{{ $showingUpcoming ? 'success' : 'secondary' }}" style="font-size: 12px;">{{ $carouselEvents->count() }} {{ $showingUpcoming ? 'Upcoming' : 'Past' }}</span>
    </div>
    
    <div id="eventsCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            @foreach($carouselEvents as $index => $event)
            <button type="button" data-bs-target="#eventsCarousel" data-bs-slide-to="{{ $index }}" 
                    class="{{ $index == 0 ? 'active' : '' }}" aria-current="{{ $index == 0 ? 'true' : 'false' }}" 
                    aria-label="Slide {{ $index + 1 }}"></button>
            @endforeach
        </div>
        <div class="carousel-inner">
            @foreach($carouselEvents as $index => $event)
            @php
                $startDate = \Carbon\Carbon::parse($event->tournament->start_date, 'Asia/Kolkata');
                $endDate = \Carbon\Carbon::parse($event->tournament->end_date, 'Asia/Kolkata');
                $daysUntil = $now->diffInDays($startDate, false);
                $isPastEvent = $endDate->lt($now);
            @endphp
            <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                <div class="event-carousel-card">
                    <div class="row g-0 align-items-center">
                        <div class="col-lg-7">
                            <div class="event-image-wrapper">
                                @php
                                    $sportImages = [
                                        'Cricket' => 'https://images.unsplash.com/photo-1540747913346-19e32dc3e97e?w=600',
                                        'Football' => 'https://images.unsplash.com/photo-1579952363873-27f3bade9f55?w=600',
                                        'Hockey' => 'https://images.unsplash.com/photo-1518604666860-9ed391f76460?w=600',
                                        'Athletics' => 'https://images.unsplash.com/photo-1461896836934-ffe607ba8211?w=600',
                                        'Badminton' => 'https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?w=600',
                                        'Chess' => 'https://images.unsplash.com/photo-1529699211952-734e80c4d42b?w=600',
                                        'default' => 'https://images.unsplash.com/photo-1461896836934-ffe607ba8211?w=600'
                                    ];
                                    $imageUrl = $sportImages[$event->sport] ?? $sportImages['default'];
                                @endphp
                                <img src="{{ $imageUrl }}" alt="{{ $event->sport }}" class="event-image">
                                <div class="event-overlay"></div>
                            </div>
                        </div>
                        <div class="col-lg-5">
                            <div class="event-content">
                                <div class="mb-3">
                                    <span class="event-badge">
                                        @if($isPastEvent)
                                            <i class="fas fa-history me-1"></i>Past Event
                                        @elseif($daysUntil == 0)
                                            <i class="fas fa-clock me-1"></i>Starting Today!
                                        @elseif($daysUntil == 1)
                                            <i class="fas fa-clock me-1"></i>Starting Tomorrow
                                        @else
                                            <i class="fas fa-clock me-1"></i>{{ $daysUntil }} Days to Go
                                        @endif
                                    </span>
                                </div>
                                <h2 class="event-title">
                                    <i class="fas fa-trophy me-2"></i>{{ $event->tournament_name }}
                                </h2>
                                <p class="event-sport">
                                    <i class="fas fa-running me-2"></i>{{ $event->sport }}
                                </p>
                                <div class="event-dates">
                                    <div class="event-date-item">
                                        <i class="fas fa-calendar-alt me-2"></i><strong>Start:</strong> {{ $startDate->format('d M Y, l') }} at {{ $startDate->format('h:i A') }}
                                    </div>
                                    <div class="event-date-item">
                                        <i class="fas fa-calendar-check me-2"></i><strong>End:</strong> {{ $endDate->format('d M Y, l') }} at {{ $endDate->format('h:i A') }}
                                    </div>
                                </div>
                                <div class="event-tags">
                                    @if(is_array($event->events))
                                        @foreach(array_slice($event->events, 0, 3) as $eventName)
                                        <span class="event-tag">{{ $eventName }}</span>
                                        @endforeach
                                        @if(count($event->events) > 3)
                                        <span class="event-tag">+{{ count($event->events) - 3 }} more</span>
                                        @endif
                                    @endif
                                </div>
                                @if(!$isPastEvent && $daysUntil >= 0)
                                <div class="event-countdown">
                                    <div class="countdown-number">{{ $daysUntil }}</div>
                                    <div class="countdown-label">Days Left</div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#eventsCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#eventsCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</div>

<!-- All Events Grid -->
<div class="gov-section">
    <div class="gov-section-header">
        <h2><i class="fas fa-list"></i> All Events</h2>
    </div>
    
    <div class="gov-cards-grid">
        @foreach($events as $event)
        @php
            $isUpcoming = false;
            $isPast = false;
            $startDate = null;
            $endDate = null;
            
            if($event->tournament) {
                $startDate = \Carbon\Carbon::parse($event->tournament->start_date, 'Asia/Kolkata');
                $endDate = \Carbon\Carbon::parse($event->tournament->end_date, 'Asia/Kolkata');
                $isUpcoming = $startDate->gte($now);
                $isPast = $endDate->lt($now);
            }
        @endphp
        <div class="gov-card event-grid-card">
            <div class="gov-card-header" style="background: #1e40af; color: white; border: none;">
                <i class="fas fa-trophy"></i>
                <span>{{ $event->sport }}</span>
                @if($isUpcoming)
                    <span class="badge bg-white text-success ms-auto" style="font-size: 9px;">UPCOMING</span>
                @elseif($isPast)
                    <span class="badge bg-white text-purple ms-auto" style="font-size: 9px; color: #8b5cf6;">PAST</span>
                @endif
            </div>
            <div class="gov-card-body">
                <h3 style="font-size: 15px; font-weight: 600; color: var(--gov-dark); margin-bottom: 12px;">
                    {{ $event->tournament_name }}
                </h3>
                
                @if($startDate && $endDate)
                <div style="margin-bottom: 12px; padding: 8px; background: #f8fafc; border-radius: 6px;">
                    <div style="font-size: 11px; color: var(--gov-secondary); margin-bottom: 3px;">
                        <i class="fas fa-calendar-alt me-1"></i><strong>Start:</strong> {{ $startDate->format('d M Y') }}
                    </div>
                    <div style="font-size: 11px; color: var(--gov-secondary);">
                        <i class="fas fa-calendar-check me-1"></i><strong>End:</strong> {{ $endDate->format('d M Y') }}
                    </div>
                </div>
                @endif
                
                @if(is_array($event->events) && count($event->events) > 0)
                <div style="margin-top: 12px;">
                    <p style="font-size: 11px; font-weight: 600; color: var(--gov-secondary); margin-bottom: 6px;">
                        <i class="fas fa-list me-1"></i>Events ({{ count($event->events) }}):
                    </p>
                    <div style="display: flex; flex-wrap: wrap; gap: 4px;">
                        @foreach(array_slice($event->events, 0, 3) as $eventName)
                        <span class="badge bg-primary" style="font-size: 9px;">{{ $eventName }}</span>
                        @endforeach
                        @if(count($event->events) > 3)
                        <span class="badge bg-secondary" style="font-size: 9px;">+{{ count($event->events) - 3 }}</span>
                        @endif
                    </div>
                </div>
                @endif
                
                <div style="margin-top: 12px; padding-top: 12px; border-top: 1px solid #e2e8f0;">
                    <small style="font-size: 10px; color: var(--gov-secondary);">
                        <i class="fas fa-clock me-1"></i>Added {{ $event->created_at->timezone('Asia/Kolkata')->format('d M Y, h:i A') }}
                    </small>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@else
<!-- No Events -->
<div class="empty-achievements">
    <div class="empty-icon">
        <i class="fas fa-calendar-alt"></i>
    </div>
    <h3>No Events Available</h3>
    <p>There are currently no sports events or tournaments in the system</p>
</div>
@endif
@endsection

@section('styles')
<style>
/* Carousel Styling */
.event-carousel-card {
    background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 10px 40px rgba(30, 64, 175, 0.3);
    min-height: 400px;
}

.event-image-wrapper {
    position: relative;
    height: 400px;
    overflow: hidden;
}

.event-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.carousel-item:hover .event-image {
    transform: scale(1.05);
}

.event-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(to right, rgba(30, 64, 175, 0.8), transparent);
}

.event-content {
    padding: 40px;
    color: white;
    position: relative;
}

.event-badge {
    display: inline-block;
    background: rgba(255,255,255,0.2);
    color: white;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    backdrop-filter: blur(10px);
}

.event-title {
    font-size: 28px;
    font-weight: 700;
    color: white;
    margin-bottom: 12px;
    line-height: 1.3;
}

.event-sport {
    font-size: 16px;
    color: rgba(255,255,255,0.9);
    margin-bottom: 20px;
    font-weight: 500;
}

.event-dates {
    margin-bottom: 20px;
}

.event-date-item {
    font-size: 13px;
    color: rgba(255,255,255,0.95);
    margin-bottom: 6px;
    display: flex;
    align-items: center;
}

.event-tags {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}

.event-tag {
    background: rgba(255,255,255,0.2);
    color: white;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 500;
    backdrop-filter: blur(10px);
}

.event-countdown {
    position: relative;
    bottom: 40px;
    right: 40px;
    text-align: center;
}

.countdown-number {
    font-size: 20px;
    font-weight: 700;
    color: white;
    line-height: 1;
}

.countdown-label {
    font-size: 12px;
    color: rgba(255,255,255,0.9);
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-top: 4px;
}

/* Carousel Controls */
.carousel-control-prev,
.carousel-control-next {
    width: 50px;
    height: 50px;
    top: 50%;
    transform: translateY(-50%);
    opacity: 1;
}

.carousel-control-prev {
    left: 0px;
}

.carousel-control-next {
    right: 0px;
}

.carousel-control-prev-icon,
.carousel-control-next-icon {
    width: 40px;
    height: 40px;
    background-color: white;
    border-radius: 50%;
    background-size: 16px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    transition: all 0.3s ease;
}

.carousel-control-prev-icon {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%231e40af'%3e%3cpath d='M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z'/%3e%3c/svg%3e");
}

.carousel-control-next-icon {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%231e40af'%3e%3cpath d='M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");
}

.carousel-control-prev:hover .carousel-control-prev-icon,
.carousel-control-next:hover .carousel-control-next-icon {
    transform: scale(1.1);
    box-shadow: 0 6px 20px rgba(0,0,0,0.25);
}

.carousel-indicators {
    margin-bottom: -35px;
}

.carousel-indicators button {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background-color: rgba(255,255,255,0.5);
    border: none;
    margin: 0 5px;
    transition: all 0.3s ease;
}

.carousel-indicators button.active {
    width: 30px;
    border-radius: 6px;
    background-color: white;
}

/* Event Grid Cards */
.event-grid-card {
    transition: all 0.3s ease;
    border: 1px solid #e5e7eb;
}

.event-grid-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 24px rgba(0,0,0,0.1);
}

.event-grid-card .gov-card-body {
    background: linear-gradient(to bottom, #ffffff 0%, #f9fafb 100%);
}

/* Responsive Design */
@media (max-width: 1200px) {
    .carousel-control-prev {
        left: 10px;
    }
    
    .carousel-control-next {
        right: 10px;
    }
    
    .event-content {
        padding: 30px;
    }
    
    .event-countdown {
        position: static;
        margin-top: 20px;
    }
}

@media (max-width: 992px) {
    .event-image-wrapper {
        height: 300px;
    }
    
    .event-carousel-card {
        min-height: 350px;
    }
    
    .event-title {
        font-size: 24px;
    }
}

@media (max-width: 768px) {
    .event-image-wrapper {
        height: 250px;
    }
    
    .event-carousel-card {
        min-height: auto;
    }
    
    .event-content {
        padding: 20px;
    }
    
    .event-title {
        font-size: 20px;
    }
    
    .carousel-control-prev-icon,
    .carousel-control-next-icon {
        width: 32px;
        height: 32px;
        background-size: 12px;
    }
    
    .countdown-number {
        font-size: 36px;
    }
}
</style>
@endsection
