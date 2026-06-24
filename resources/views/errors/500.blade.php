@extends('layouts.app')
@section('content')
<div class="min-vh-100 d-flex align-items-center bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow border-0">
                    <div class="card-body p-5 text-center">
                        <div class="mb-4">
                            <i class="fas fa-exclamation-triangle fa-4x text-danger mb-3"></i>
                            <h1 class="display-4 text-danger fw-bold">500</h1>
                            <h3 class="text-dark mb-3">Internal Server Error</h3>
                        </div>

                        <div class="alert alert-danger mb-4">
                            <i class="fas fa-bug me-2"></i>
                            <strong>Something went wrong on our end</strong>
                        </div>

                        <div class="mb-4">
                            <p class="text-muted">
                                We're experiencing technical difficulties. Our team has been notified and is working to resolve the issue.
                            </p>
                            <ul class="list-unstyled text-start">
                                <li class="mb-2">
                                    <i class="fas fa-tools text-danger me-2"></i>
                                    Server configuration issue
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-database text-danger me-2"></i>
                                    Database connection problem
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-code text-danger me-2"></i>
                                    Application error occurred
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-server text-danger me-2"></i>
                                    Temporary service unavailability
                                </li>
                            </ul>
                        </div>

                        <div class="d-grid gap-2 d-md-block">
                            <button onclick="location.reload()" class="btn btn-primary">
                                <i class="fas fa-redo me-2"></i>Try Again
                            </button>
                            
                            @auth
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary">
                                        <i class="fas fa-tachometer-alt me-2"></i>Admin Dashboard
                                    </a>
                                @else
                                    <a href="{{ route('dashboard') }}" class="btn btn-outline-primary">
                                        <i class="fas fa-home me-2"></i>My Dashboard
                                    </a>
                                @endif
                            @else
                                <a href="{{ route('welcome') }}" class="btn btn-outline-primary">
                                    <i class="fas fa-home me-2"></i>Home
                                </a>
                            @endauth
                        </div>

                        <div class="mt-4">
                            <small class="text-muted">
                                Error ID: {{ Str::random(8) }} | Time: {{ now()->format('Y-m-d H:i:s') }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection