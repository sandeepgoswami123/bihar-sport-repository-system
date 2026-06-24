@extends('layouts.app')
@section('content')
<div class="min-vh-100 d-flex align-items-center bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow border-0">
                    <div class="card-body p-5 text-center">
                        <div class="mb-4">
                            <i class="fas fa-lock fa-4x text-warning mb-3"></i>
                            <h1 class="display-4 text-warning fw-bold">401</h1>
                            <h3 class="text-dark mb-3">Authentication Required</h3>
                        </div>

                        <div class="alert alert-warning mb-4">
                            <i class="fas fa-key me-2"></i>
                            <strong>You need to sign in to access this resource</strong>
                        </div>

                        <div class="mb-4">
                            <p class="text-muted">
                                This page requires authentication. Please sign in to continue.
                            </p>
                        </div>

                        <div class="d-grid gap-2">
                            <a href="{{ route('google.redirect') }}" class="btn btn-primary btn-lg">
                                <i class="fab fa-google me-2"></i>Sign in with Google
                            </a>
                            <a href="{{ route('admin.login.form') }}" class="btn btn-outline-danger">
                                <i class="fas fa-shield-alt me-2"></i>Admin Login
                            </a>
                            <a href="{{ route('welcome') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-home me-2"></i>Back to Home
                            </a>
                        </div>

                        <div class="mt-4">
                            <small class="text-muted">
                                Secure authentication powered by Google OAuth 2.0
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection