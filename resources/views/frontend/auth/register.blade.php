@extends('frontend.layouts.app')
@section('content')
@include('components.universal-toast')
<div class="min-vh-100 d-flex align-items-center" style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); position: relative; overflow: hidden; height: 100vh;">
    <!-- Animated Background Elements -->
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0.1;">
        <div style="position: absolute; top: 20%; left: 10%; width: 300px; height: 300px; background: linear-gradient(45deg, #ff6b6b, #feca57); border-radius: 50%; filter: blur(100px); animation: float 6s ease-in-out infinite;"></div>
        <div style="position: absolute; bottom: 20%; right: 10%; width: 250px; height: 250px; background: linear-gradient(45deg, #48cae4, #023e8a); border-radius: 50%; filter: blur(80px); animation: float 8s ease-in-out infinite reverse;"></div>
    </div>
    
    <!-- Sports Background Images -->
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0.15; pointer-events: none;">
        <!-- Cricket Background -->
        <div style="position: absolute; top: 8%; left: 6%; width: 130px; height: 130px; background: url('https://media.giphy.com/media/3o7TKSjRrfIPjeiVyM/giphy.gif') center/cover; border-radius: 50%; animation: float 6s ease-in-out infinite;"></div>
        
        <!-- Football Background -->
        <div style="position: absolute; top: 12%; right: 10%; width: 110px; height: 110px; background: url('https://media.giphy.com/media/l0HlvtIPzPdt2usKs/giphy.gif') center/cover; border-radius: 50%; animation: float 8s ease-in-out infinite reverse;"></div>
        
        <!-- Basketball Background -->
        <div style="position: absolute; bottom: 18%; left: 8%; width: 120px; height: 120px; background: url('https://media.giphy.com/media/3oEjI6SIIHBdRxXI40/giphy.gif') center/cover; border-radius: 50%; animation: float 7s ease-in-out infinite;"></div>
        
        <!-- Tennis Background -->
        <div style="position: absolute; bottom: 22%; right: 15%; width: 100px; height: 100px; background: url('https://media.giphy.com/media/xT9IgG50Fb7Mi0prBC/giphy.gif') center/cover; border-radius: 50%; animation: float 5s ease-in-out infinite reverse;"></div>
        
        <!-- Running Background -->
        <div style="position: absolute; top: 45%; left: 12%; width: 90px; height: 90px; background: url('https://media.giphy.com/media/3o7qDVHln5s9aZqs2k/giphy.gif') center/cover; border-radius: 50%; animation: float 4s ease-in-out infinite;"></div>
        
        <!-- Swimming Background -->
        <div style="position: absolute; top: 55%; right: 18%; width: 105px; height: 105px; background: url('https://media.giphy.com/media/l0HlBO7eyXzSZkJri/giphy.gif') center/cover; border-radius: 50%; animation: float 6.5s ease-in-out infinite reverse;"></div>
        
        <!-- Volleyball Background -->
        <div style="position: absolute; bottom: 35%; left: 22%; width: 95px; height: 95px; background: url('https://media.giphy.com/media/3o7qDMlVquZI1axqQ8/giphy.gif') center/cover; border-radius: 50%; animation: float 5.5s ease-in-out infinite;"></div>
        
        <!-- Hockey Background -->
        <div style="position: absolute; top: 30%; right: 22%; width: 115px; height: 115px; background: url('https://media.giphy.com/media/3o7qE1YN7aBOFPRw8E/giphy.gif') center/cover; border-radius: 50%; animation: float 7.5s ease-in-out infinite reverse;"></div>
        
        <!-- Weightlifting Background -->
        <div style="position: absolute; bottom: 45%; right: 8%; width: 85px; height: 85px; background: url('https://media.giphy.com/media/26BRuo6sLetdllPAQ/giphy.gif') center/cover; border-radius: 50%; animation: float 6s ease-in-out infinite;"></div>
        
        <!-- Cycling Background -->
        <div style="position: absolute; top: 65%; left: 35%; width: 75px; height: 75px; background: url('https://media.giphy.com/media/3o7qDQ4kcSD1PLM3BK/giphy.gif') center/cover; border-radius: 50%; animation: float 4.5s ease-in-out infinite reverse;"></div>
    </div>
    
    <div class="container-fluid d-flex align-items-center justify-content-center h-100">
        <div class="col-12">
            <div class="card border-0" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(20px); box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3); max-width: 500px; margin: 0 auto;">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="brand-logo mx-auto mb-3" style="width: 90px; height: 90px; background: white; border-radius: 16px; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 25px rgba(30, 60, 114, 0.2); padding: 8px;">
                            <img src="{{ asset('images/bssalogo73.png') }}" alt="BSSA Logo" style="width: 100%; height: 100%; object-fit: contain;">
                        </div>
                        <h2 class="fw-bold mb-2" style="color: #2d3748; font-size: 1.5rem;">Create Account</h2>
                        <p class="text-muted mb-0" style="font-size: 0.95rem;">Join Bihar State Sports Repository as an <strong>Athlete, Coach, Scientist</strong></p>
                    </div>

                    @if(session('error'))
                        <div class="alert alert-danger border-0" style="background: rgba(220, 53, 69, 0.1); border-left: 4px solid #dc3545; border-radius: 12px;">
                            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                        </div>
                    @endif

                    <!-- Google OAuth -->
                    <div class="d-grid mb-4">
                        <a href="{{ route('google.redirect') }}" class="btn btn-lg d-flex align-items-center justify-content-center" 
                           style="border: 2px solid #e2e8f0; border-radius: 12px; padding: 14px; background: white; color: #4a5568; font-weight: 600; text-decoration: none; transition: all 0.3s ease; font-size: 1.1rem; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);">
                            <svg width="24" height="24" viewBox="0 0 24 24" class="me-3">
                                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                            </svg>
                            Continue with Google
                        </a>
                    </div>

                    <!-- Security Info -->
                    <div class="text-center mb-4">
                        <div class="alert border-0" style="background: rgba(30, 60, 114, 0.1); border-left: 4px solid #1e3c72; border-radius: 12px; padding: 12px;">
                            <i class="fas fa-shield-alt me-2" style="color: #1e3c72;"></i>
                            <strong style="color: #1e3c72; font-size: 0.9rem;">Secure Google OAuth 2.0 Authentication</strong>
                        </div>
                    </div>

                    <!-- Login Link -->
                    <div class="text-center mb-4">
                        <p class="text-muted mb-0" style="color: #718096 !important; font-size: 0.95rem;">
                            Already have an account? 
                            <a href="{{ route('login') }}" style="color: #667eea; font-weight: 600; text-decoration: none;">Login here</a>
                        </p>
                    </div>

                    <!-- KYC Info -->
                    <div class="alert border-0" style="background: rgba(25, 135, 84, 0.1); border-left: 4px solid #198754; border-radius: 12px;">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-info-circle me-2 mt-1" style="color: #198754; font-size: 0.9rem;"></i>
                            <div>
                                <small style="color: #198754; font-weight: 600;">Registration Process:</small>
                                <small class="d-block" style="color: #4a5568; font-size: 0.85rem; line-height: 1.4;">
                                    After registration, you'll complete KYC verification with Aadhaar details for account activation.
                                </small>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Back to Home Button -->
                    <div class="text-center pt-3" style="border-top: 1px solid #e2e8f0;">
                        <a href="{{ route('welcome') }}" class="btn btn-sm" 
                           style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; border: none; font-size: 0.8rem; text-decoration: none; padding: 6px 12px;box-shadow: 0 4px 15px rgba(22, 33, 62, 0.3); transition: all 0.3s ease;">
                            <i class="fas fa-arrow-left me-1"></i>Back to Home
                        </a>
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

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(30, 60, 114, 0.4) !important;
}

.card {
    transition: all 0.3s ease;
}

a[href*="google"]:hover {
    background: #f8f9fa !important;
    border-color: #1e3c72 !important;
}

@media (max-width: 768px) {
    .min-vh-100 {
        height: auto !important;
        min-height: 100vh !important;
    }
    
    .card-body {
        padding: 2rem !important;
    }
    
    h2 {
        font-size: 1.2rem !important;
    }
}

@media (max-width: 576px) {
    .card-body {
        padding: 1.5rem !important;
    }
    
    h2 {
        font-size: 1.2rem !important;
    }
    
    .btn-lg {
        font-size: 1rem !important;
        padding: 12px !important;
    }
}
</style>
@endsection