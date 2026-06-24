@extends('frontend.layouts.app')
@section('content')
@include('components.universal-toast')
<div class="min-vh-100" style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); position: relative; overflow: hidden; height: 100vh;">
    <!-- Animated Background Elements -->
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0.1;">
        <div style="position: absolute; top: 20%; left: 10%; width: 300px; height: 300px; background: linear-gradient(45deg, #ff6b6b, #feca57); border-radius: 50%; filter: blur(100px); animation: float 6s ease-in-out infinite;"></div>
        <div style="position: absolute; bottom: 20%; right: 10%; width: 250px; height: 250px; background: linear-gradient(45deg, #48cae4, #023e8a); border-radius: 50%; filter: blur(80px); animation: float 8s ease-in-out infinite reverse;"></div>
    </div>
    
    <div class="container-fluid p-0 h-100">
        <div class="row g-0 h-100">
            <!-- Left Side - Animated Sports Illustration -->
            <div class="col-lg-7 col-md-7 col-12 d-flex align-items-center justify-content-center" style="background: rgba(0, 0, 0, 0.1);">
                <div class="text-center" style="position: relative;">
                    <div style="width: 400px; height: 400px; margin: 0 auto; position: relative;">
                        <!-- Multi-Sport Animation SVG -->
                        <svg width="400" height="400" viewBox="0 0 400 400" style="filter: drop-shadow(0 10px 30px rgba(255, 107, 107, 0.3));">
                            <defs>
                                <linearGradient id="sportsGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" style="stop-color:#ff6b6b;stop-opacity:1" />
                                    <stop offset="50%" style="stop-color:#feca57;stop-opacity:1" />
                                    <stop offset="100%" style="stop-color:#ff9ff3;stop-opacity:1" />
                                </linearGradient>
                            </defs>
                            
                            <!-- Cricket Bat -->
                            <g transform="translate(80,120)">
                                <rect x="0" y="0" width="8" height="80" fill="url(#sportsGradient)" rx="4">
                                    <animateTransform attributeName="transform" type="rotate" values="0 4 40;15 4 40;0 4 40;-15 4 40;0 4 40" dur="3s" repeatCount="indefinite"/>
                                </rect>
                                <rect x="-5" y="75" width="18" height="25" fill="url(#sportsGradient)" rx="2">
                                    <animateTransform attributeName="transform" type="rotate" values="0 4 87;15 4 87;0 4 87;-15 4 87;0 4 87" dur="3s" repeatCount="indefinite"/>
                                </rect>
                            </g>
                            
                            <!-- Football -->
                            <circle cx="200" cy="100" r="25" fill="url(#sportsGradient)" opacity="0.9">
                                <animateTransform attributeName="transform" type="translate" values="0,0;0,-10;0,0;0,10;0,0" dur="2s" repeatCount="indefinite"/>
                            </circle>
                            <ellipse cx="200" cy="100" rx="25" ry="15" fill="none" stroke="white" stroke-width="2" opacity="0.8">
                                <animateTransform attributeName="transform" type="translate" values="0,0;0,-10;0,0;0,10;0,0" dur="2s" repeatCount="indefinite"/>
                            </ellipse>
                            
                            <!-- Hockey Stick -->
                            <g transform="translate(320,140)">
                                <path d="M0,0 Q-15,0 -15,15 L-15,60" fill="none" stroke="url(#sportsGradient)" stroke-width="6" stroke-linecap="round">
                                    <animateTransform attributeName="transform" type="rotate" values="0 -7 30;20 -7 30;0 -7 30;-20 -7 30;0 -7 30" dur="2.5s" repeatCount="indefinite"/>
                                </path>
                            </g>
                            
                            <!-- Basketball -->
                            <circle cx="120" cy="280" r="30" fill="#ff8c42" opacity="0.9">
                                <animateTransform attributeName="transform" type="scale" values="1;1.1;1;0.9;1" dur="1.8s" repeatCount="indefinite"/>
                            </circle>
                            <path d="M90,280 Q120,260 150,280" fill="none" stroke="white" stroke-width="2">
                                <animateTransform attributeName="transform" type="scale" values="1;1.1;1;0.9;1" dur="1.8s" repeatCount="indefinite"/>
                            </path>
                            <path d="M90,280 Q120,300 150,280" fill="none" stroke="white" stroke-width="2">
                                <animateTransform attributeName="transform" type="scale" values="1;1.1;1;0.9;1" dur="1.8s" repeatCount="indefinite"/>
                            </path>
                            
                            <!-- Tennis Racket -->
                            <g transform="translate(280,260)">
                                <ellipse cx="0" cy="0" rx="20" ry="30" fill="none" stroke="url(#sportsGradient)" stroke-width="4">
                                    <animateTransform attributeName="transform" type="rotate" values="0 0 0;10 0 0;0 0 0;-10 0 0;0 0 0" dur="2.2s" repeatCount="indefinite"/>
                                </ellipse>
                                <rect x="-2" y="25" width="4" height="40" fill="url(#sportsGradient)" rx="2">
                                    <animateTransform attributeName="transform" type="rotate" values="0 0 45;10 0 45;0 0 45;-10 0 45;0 0 45" dur="2.2s" repeatCount="indefinite"/>
                                </rect>
                                <!-- Racket strings -->
                                <line x1="-15" y1="-20" x2="15" y2="20" stroke="white" stroke-width="1" opacity="0.6">
                                    <animateTransform attributeName="transform" type="rotate" values="0 0 0;10 0 0;0 0 0;-10 0 0;0 0 0" dur="2.2s" repeatCount="indefinite"/>
                                </line>
                                <line x1="-15" y1="20" x2="15" y2="-20" stroke="white" stroke-width="1" opacity="0.6">
                                    <animateTransform attributeName="transform" type="rotate" values="0 0 0;10 0 0;0 0 0;-10 0 0;0 0 0" dur="2.2s" repeatCount="indefinite"/>
                                </line>
                            </g>
                            
                            <!-- Volleyball -->
                            <circle cx="60" cy="180" r="22" fill="#ffd93d" opacity="0.9">
                                <animateTransform attributeName="transform" type="translate" values="0,0;5,-8;0,0;-5,8;0,0" dur="2.3s" repeatCount="indefinite"/>
                            </circle>
                            <path d="M38,180 Q60,160 82,180 Q60,200 38,180" fill="none" stroke="white" stroke-width="2">
                                <animateTransform attributeName="transform" type="translate" values="0,0;5,-8;0,0;-5,8;0,0" dur="2.3s" repeatCount="indefinite"/>
                            </path>
                            
                            <!-- Running Athlete Silhouette -->
                            <g transform="translate(200,200)">
                                <!-- Head -->
                                <circle cx="0" cy="-30" r="12" fill="url(#sportsGradient)" opacity="0.8">
                                    <animateTransform attributeName="transform" type="rotate" values="0 0 -30;3 0 -30;0 0 -30;-3 0 -30;0 0 -30" dur="1.5s" repeatCount="indefinite"/>
                                </circle>
                                <!-- Body -->
                                <rect x="-5" y="-18" width="10" height="40" fill="url(#sportsGradient)" rx="5" opacity="0.8">
                                    <animateTransform attributeName="transform" type="rotate" values="0 0 2;2 0 2;0 0 2;-2 0 2;0 0 2" dur="1.5s" repeatCount="indefinite"/>
                                </rect>
                                <!-- Arms -->
                                <rect x="-20" y="-10" width="6" height="25" fill="url(#sportsGradient)" rx="3" transform="rotate(-20)" opacity="0.8">
                                    <animateTransform attributeName="transform" type="rotate" values="-20 -17 2;-10 -17 2;-20 -17 2;-30 -17 2;-20 -17 2" dur="1s" repeatCount="indefinite"/>
                                </rect>
                                <rect x="14" y="-10" width="6" height="25" fill="url(#sportsGradient)" rx="3" transform="rotate(20)" opacity="0.8">
                                    <animateTransform attributeName="transform" type="rotate" values="20 17 2;30 17 2;20 17 2;10 17 2;20 17 2" dur="1s" repeatCount="indefinite"/>
                                </rect>
                                <!-- Legs -->
                                <rect x="-8" y="22" width="6" height="30" fill="url(#sportsGradient)" rx="3" transform="rotate(15)" opacity="0.8">
                                    <animateTransform attributeName="transform" type="rotate" values="15 -5 37;30 -5 37;15 -5 37;0 -5 37;15 -5 37" dur="0.8s" repeatCount="indefinite"/>
                                </rect>
                                <rect x="2" y="22" width="6" height="30" fill="url(#sportsGradient)" rx="3" transform="rotate(-15)" opacity="0.8">
                                    <animateTransform attributeName="transform" type="rotate" values="-15 5 37;0 5 37;-15 5 37;-30 5 37;-15 5 37" dur="0.8s" repeatCount="indefinite"/>
                                </rect>
                            </g>
                            
                            <!-- Floating Sports Icons -->
                            <g opacity="0.6">
                                <text x="50" y="50" font-size="20" fill="#ff6b6b">⚽</text>
                                <animateTransform attributeName="transform" type="translate" values="0,0;10,-5;0,0;-10,5;0,0" dur="3s" repeatCount="indefinite"/>
                            </g>
                            <g opacity="0.6">
                                <text x="350" y="80" font-size="18" fill="#feca57">🏀</text>
                                <animateTransform attributeName="transform" type="translate" values="0,0;-8,-8;0,0;8,8;0,0" dur="2.5s" repeatCount="indefinite"/>
                            </g>
                            <g opacity="0.6">
                                <text x="30" y="350" font-size="16" fill="#ff9ff3">🏏</text>
                                <animateTransform attributeName="transform" type="translate" values="0,0;12,3;0,0;-12,-3;0,0" dur="2.8s" repeatCount="indefinite"/>
                            </g>
                            <g opacity="0.6">
                                <text x="350" y="350" font-size="17" fill="#48cae4">🏐</text>
                                <animateTransform attributeName="transform" type="translate" values="0,0;-5,-10;0,0;5,10;0,0" dur="2.2s" repeatCount="indefinite"/>
                            </g>
                        </svg>
                    </div>
                </div>
            </div>
            
            <!-- Right Side - Login Form -->
            <div class="col-lg-5 col-md-5 col-12 d-flex align-items-center" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(20px);">
                <div class="w-100 p-4 p-lg-5">
                    <!-- Header -->
                    <div class="text-center mb-4">
                        <div class="d-flex align-items-center justify-content-center mb-3">
                            <div class="brand-logo me-3" style="width: 60px; height: 60px; background: white; border-radius: 12px; display: flex; align-items: center; justify-content: center; padding: 5px; box-shadow: 0 4px 15px rgba(102, 126, 234, 0.2);">
                                <img src="{{ asset('images/bssalogo73.png') }}" alt="BSSA Logo" style="width: 100%; height: 100%; object-fit: contain;" onerror="this.onerror=null; this.parentElement.innerHTML='<i class=\'fas fa-running\' style=\'color: #667eea; font-size: 1.2rem;\'></i>';">
                            </div>
                            <div class="text-start">
                                <h2 class="fw-bold mb-0" style="color: #2d3748; font-size: 1.5rem;">Welcome Back Athlete</h2>
                                <p class="text-muted mb-0" style="font-size: 0.95rem;">Use your email or registration ID to login</p>
                            </div>
                        </div>
                    </div>

                        @if(session('error'))
                            <div class="alert alert-danger border-0" style="background: rgba(220, 53, 69, 0.1); border-left: 4px solid #dc3545;">
                                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                            </div>
                        @endif

                        @if(session('success') || request('success'))
                            <div class="alert alert-success border-0" style="background: rgba(25, 135, 84, 0.1); border-left: 4px solid #198754;">
                                <i class="fas fa-check-circle me-2"></i>
                                {{ session('success') ?: request('success') }}
                                @if(str_contains(session('success', ''), 'Password reset successfully'))
                                    <div class="mt-2 small">
                                        <i class="fas fa-info-circle me-1"></i>
                                        <strong>You are on the Athlete Login page.</strong> Enter your email and new password below.
                                    </div>
                                @endif
                            </div>
                        @endif

                        <!-- Login Form -->
                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-semibold" style="color: #4a5568; font-size: 0.9rem;">Email or Registration ID <span style="color: #e53e3e;">*</span></label>
                                <input type="text" class="form-control @error('email') is-invalid @enderror" 
                                       name="email" value="{{ old('email') }}" required autofocus
                                       placeholder="Enter Email or Registration ID"
                                       style="border: 2px solid #e2e8f0; padding: 10px 14px; font-size: 0.95rem; transition: all 0.3s ease; background: rgba(255, 255, 255, 0.8);">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold" style="color: #4a5568; font-size: 0.9rem;">Password <span style="color: #e53e3e;">*</span></label>
                                <div class="position-relative">
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                           name="password" required placeholder="Enter Password" id="password"
                                           style="border: 2px solid #e2e8f0; padding: 10px 14px; font-size: 0.95rem; transition: all 0.3s ease; background: rgba(255, 255, 255, 0.8); padding-right: 45px;">
                                    <button type="button" class="btn position-absolute" 
                                            onclick="togglePassword()" 
                                            style="right: 6px; top: 50%; transform: translateY(-50%); border: none; background: none; color: #718096; padding: 6px;">
                                        <i class="fas fa-eye" id="toggleIcon" style="font-size: 0.9rem;"></i>
                                    </button>
                                </div>
                                <small class="text-muted" style="font-size: 0.8rem; color: #718096 !important;">Enter your account password (minimum 8 characters)</small>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" name="remember" id="remember">
                                    <label class="form-check-label" for="remember" style="color: #4a5568; font-size: 0.85rem;">Remember me</label>
                                </div>
                                <a href="{{ route('password.request') }}" class="text-decoration-none" style="color: #3182ce; font-size: 0.85rem; font-weight: 500;">
                                    Forgot Password ?
                                </a>
                            </div>

                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-lg" 
                                        style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; padding: 12px; font-weight: 600; color: white; font-size: 1rem; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);">
                                    <i class="fas fa-sign-in-alt me-2"></i>Sign in
                                </button>
                            </div>
                        </form>

                        <!-- Divider -->
                        <div class="text-center my-3">
                            <div class="d-flex align-items-center">
                                <hr class="flex-grow-1" style="border-color: #e2e8f0;">
                                <span class="px-3 text-muted" style="color: #718096 !important; font-size: 0.85rem;">OR</span>
                                <hr class="flex-grow-1" style="border-color: #e2e8f0;">
                            </div>
                        </div>

                        <!-- Google Login -->
                        <div class="d-grid mb-3">
                            <a href="{{ route('google.redirect') }}" class="btn btn-lg d-flex align-items-center justify-content-center" 
                               style="border: 2px solid #e2e8f0; padding: 10px; background: white; color: #4a5568; font-weight: 500; text-decoration: none; transition: all 0.3s ease; font-size: 0.95rem;">
                                <svg width="18" height="18" viewBox="0 0 24 24" class="me-2">
                                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                                </svg>
                                Continue with Google
                            </a>
                        </div>

                        <!-- Links -->
                        <div class="text-center mb-3">
                            <p class="text-muted mb-0" style="color: #718096 !important; font-size: 0.9rem;">Don't have an account? <a href="{{ route('register') }}" style="color: #3182ce; font-weight: 600; text-decoration: none;">Register as Athlete</a></p>
                        </div>

                        <!-- Admin Login and Back to Home in same row -->
                        <div class="row g-2 mt-2">
                            <div class="col-6">
                                <div class="text-center">
                                    <p class="text-muted mb-1" style="color: #718096 !important; font-size: 0.8rem;">Are you an Admin?</p>
                                    <a href="{{ route('admin.login.form') }}" class="btn btn-sm w-100" 
                                       style="background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);color: white; border: none;font-size: 0.8rem; border: 1px solid #e2e8f0; padding: 8px 12px; font-weight: 500; text-decoration: none; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(220, 53, 69, 0.4);">
                                        <i class="fas fa-user-shield me-1"></i>Admin Login
                                    </a>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="text-center">
                                    <p class="text-muted mb-1" style="color: #718096 !important; font-size: 0.8rem;">&nbsp;</p>
                                    <a href="{{ route('welcome') }}" class="btn btn-sm w-100" 
                                       style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; border: none;font-size: 0.8rem; text-decoration: none; padding: 8px 12px;">
                                        <i class="fas fa-arrow-left me-1"></i>Back to Home
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
}

.form-control:focus {
    border-color: #667eea !important;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25) !important;
    background: rgba(255, 255, 255, 1) !important;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6) !important;
}

.card {
    transition: all 0.3s ease;
}

.form-check-input:checked {
    background-color: #667eea;
    border-color: #667eea;
}

a[href*="google"]:hover {
    background: #f8f9fa !important;
    border-color: #667eea !important;
}

a[href*="admin"]:hover {
    background: rgba(45, 55, 72, 0.2) !important;
    color: #2d3748 !important;
}

/* Mobile Responsiveness */
/* Mobile Responsiveness */
@media (max-width: 991px) {
    .min-vh-100 {
        height: auto !important;
        min-height: 100vh !important;
    }
    
    .row.g-0.h-100 {
        flex-direction: column !important;
        height: auto !important;
        min-height: 100vh !important;
    }
    
    .col-lg-7 {
        width: 100% !important;
        flex: 0 0 100% !important;
        max-width: 100% !important;
        height: 40vh !important;
        min-height: 300px !important;
        display: flex !important;
        order: 1;
    }
    
    .col-lg-5 {
        width: 100% !important;
        flex: 0 0 100% !important;
        max-width: 100% !important;
        height: auto !important;
        min-height: 60vh !important;
        order: 2;
        overflow-y: auto !important;
    }
}

@media (max-width: 768px) {
    .card-body {
        padding: 1.5rem !important;
    }
    
    h2 {
        font-size: 1.2rem !important;
    }
    
    .form-control {
        font-size: 16px !important; /* Prevents zoom on iOS */
    }
    
    .btn-lg {
        padding: 10px !important;
        font-size: 0.95rem !important;
    }
    
    .row.g-2 .col-6 {
        padding-left: 0.25rem;
        padding-right: 0.25rem;
    }
}

@media (max-width: 576px) {
    .container-fluid {
        padding-left: 1rem;
        padding-right: 1rem;
    }
    
    .card {
        margin: 1rem 0;
    }
    
    .card-body {
        padding: 1.25rem !important;
    }
    
    h2 {
        font-size: 1.2rem !important;
    }
    
    .btn-sm {
        font-size: 0.75rem !important;
        padding: 4px 8px !important;
    }
}

/* Prevent horizontal scroll */
body {
    overflow-x: hidden;
}

.min-vh-100 {
    min-height: 100vh;
    height: 100vh;
    overflow-y: auto;
}
</style>
@endsection

@section('scripts')
<script>
function togglePassword() {
    const passwordField = document.getElementById('password');
    const toggleIcon = document.getElementById('toggleIcon');
    
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        toggleIcon.classList.remove('fa-eye');
        toggleIcon.classList.add('fa-eye-slash');
    } else {
        passwordField.type = 'password';
        toggleIcon.classList.remove('fa-eye-slash');
        toggleIcon.classList.add('fa-eye');
    }
}

// Auto-hide success messages after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const successAlert = document.querySelector('.alert-success');
    if (successAlert) {
        setTimeout(function() {
            successAlert.style.transition = 'opacity 0.5s ease';
            successAlert.style.opacity = '0';
            setTimeout(function() {
                successAlert.style.display = 'none';
            }, 500);
        }, 5000);
    }
});
</script>
@endsection