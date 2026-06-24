@extends('layouts.app')
@section('content')
<div class="min-vh-100 d-flex align-items-center bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow border-0">
                    <div class="card-body p-5 text-center">
                        <div class="mb-4">
                            <i class="fas fa-search fa-4x text-warning mb-3"></i>
                            <h1 class="display-4 text-warning fw-bold">404</h1>
                            <h3 class="text-dark mb-3">Page Not Found</h3>
                        </div>

                        <div class="alert alert-warning mb-4">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>The requested page could not be found</strong>
                        </div>

                        <div class="mb-4">
                            <p class="text-muted">
                                The page you're looking for doesn't exist. This might be because:
                            </p>
                            <ul class="list-unstyled text-start">
                                <li class="mb-2">
                                    <i class="fas fa-times-circle text-warning me-2"></i>
                                    The URL was typed incorrectly
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-times-circle text-warning me-2"></i>
                                    The page has been moved or deleted
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-times-circle text-warning me-2"></i>
                                    You followed an outdated or broken link
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-times-circle text-warning me-2"></i>
                                    The resource is temporarily unavailable
                                </li>
                            </ul>
                        </div>

                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <h6 class="card-title">
                                    <i class="fas fa-info-circle me-2"></i>Request Information
                                </h6>
                                <p class="card-text mb-1">
                                    <strong>Requested URL:</strong> 
                                    <code class="text-break">{{ request()->fullUrl() }}</code>
                                </p>
                                <p class="card-text mb-0">
                                    <strong>Method:</strong> 
                                    <span class="badge bg-info">{{ request()->method() }}</span>
                                </p>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-block">
                            @auth
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">
                                        <i class="fas fa-tachometer-alt me-2"></i>Admin Dashboard
                                    </a>
                                @else
                                    <a href="{{ route('dashboard') }}" class="btn btn-primary">
                                        <i class="fas fa-home me-2"></i>My Dashboard
                                    </a>
                                @endif
                            @else
                                <a href="{{ route('welcome') }}" class="btn btn-primary">
                                    <i class="fas fa-home me-2"></i>Home
                                </a>
                            @endauth
                            
                            <button onclick="history.back()" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Go Back
                            </button>
                        </div>

                        <div class="mt-4">
                            <small class="text-muted">
                                If you continue to experience issues, please contact support.
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection