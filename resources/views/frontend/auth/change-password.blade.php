@extends('frontend.layouts.app')
@section('content')
<div class="min-vh-100 d-flex align-items-center" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card border-0 shadow-lg" style="border-radius: 20px;">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <div class="brand-logo mx-auto mb-3" style="width: 60px; height: 60px; background: linear-gradient(45deg, #ffd700, #ffed4e); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-key" style="color: #1e3c72; font-size: 1.5rem;"></i>
                            </div>
                            <h4 class="fw-bold">Change Password</h4>
                            <p class="text-muted">Please change your password to continue</p>
                        </div>

                        @if(session('info'))
                            <div class="alert alert-info">{{ session('info') }}</div>
                        @endif

                        <form method="POST" action="{{ route('password.change') }}">
                            @csrf
                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Current Password</label>
                                <input type="password" class="form-control form-control-lg @error('current_password') is-invalid @enderror" 
                                       name="current_password" required placeholder="Enter your current password">
                                <small class="text-muted">Enter your existing account password</small>
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">New Password</label>
                                <input type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" 
                                       name="password" required minlength="8" placeholder="Create a new password">
                                <small class="text-muted">Must be at least 8 characters long with letters and numbers</small>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold">Confirm New Password</label>
                                <input type="password" class="form-control form-control-lg" 
                                       name="password_confirmation" required minlength="8" placeholder="Re-enter your new password">
                                <small class="text-muted">Must match the new password above</small>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-check me-2"></i>Change Password
                                </button>
                            </div>
                        </form>

                        <div class="text-center mt-4">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-link text-muted">
                                    <i class="fas fa-sign-out-alt me-1"></i>Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection