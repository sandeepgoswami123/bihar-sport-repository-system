@extends('frontend.layouts.app')
@section('content')
<!-- Hero Section -->
<section id="home" class="hero-section" style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); min-height: 100vh; position: relative; overflow: hidden;">
    <div class="hero-bg" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: url('data:image/svg+xml,<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 1000 1000\"><polygon fill=\"%23ffffff\" fill-opacity=\"0.05\" points=\"0,1000 1000,0 1000,1000\"/></svg>') no-repeat center center; background-size: cover;"></div>
    
    <!-- Top Bar -->
    <div class="top-bar d-none d-md-block" style="background: rgba(0,0,0,0.2); padding: 0.5rem 0; font-size: 0.85rem;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="d-flex align-items-center text-white-50">
                        <div class="me-4">
                            <i class="fas fa-envelope me-2"></i>
                            <span>support@biharsports.in</span>
                        </div>
                        <div>
                            <i class="fas fa-phone me-2"></i>
                            <span>+91 98765 43210</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-end">
                    <div class="social-links">
                        <a href="#" class="text-white-50 me-3 hover-gold"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-white-50 me-3 hover-gold"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white-50 me-3 hover-gold"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white-50 hover-gold"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark main-navbar" style="position: absolute; top: 0; width: 100%; z-index: 1000; padding: 1rem 0; background: rgba(30, 60, 114, 0.1); backdrop-filter: blur(10px); transition: all 0.3s ease;">
        <div class="container">
            <!-- Mobile Toggle (Left Side) -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <!-- Brand Logo -->
            <a class="navbar-brand" href="{{ url('/') }}">
                <div class="d-flex align-items-center">
                    <div class="brand-logo me-2" style="width: 40px; height: 40px; background: white; border-radius: 8px; display: flex; align-items: center; justify-content: center; padding: 3px; box-shadow: 0 2px 8px rgba(0,0,0,0.2);">
                        <img src="{{ asset('images/bssalogo73.png') }}" alt="BSSA Logo" style="width: 100%; height: 100%; object-fit: contain;" onerror="this.onerror=null; this.parentElement.innerHTML='<i class=\'fas fa-shield-alt\' style=\'color: #1e3c72; font-size: 1.2rem;\'></i>'; this.parentElement.style.background=\'linear-gradient(45deg, #ffd700, #ffed4e)\';">  
                    </div>

                    <div>
                        <div style="color: white; font-weight: 800; font-size: 1.5rem;">
                            <span>Bihar</span><span style="color: #ffd700;">Sports</span>
                        </div>
                    </div>
                    
                </div>
            </a>
            
            <!-- Navigation Menu -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link fw-semibold px-3 py-2 nav-link-custom" href="#home">
                            <i class="fas fa-home me-1"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold px-3 py-2 nav-link-custom" href="#about">
                            <i class="fas fa-info-circle me-1"></i>About
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold px-3 py-2 nav-link-custom" href="#features">
                            <i class="fas fa-star me-1"></i>Features
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold px-3 py-2 nav-link-custom" href="#contact">
                            <i class="fas fa-envelope me-1"></i>Contact
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold px-3 py-2 nav-link-custom" href="{{ route('kyc.guide') }}">
                            <i class="fas fa-question-circle me-1"></i>KYC Guide
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold px-3 py-2 nav-link-custom" href="{{ route('academy.login') }}">
                            <i class="fas fa-graduation-cap me-1"></i>Admins Login
                        </a>
                    </li>
                </ul>
                
                <!-- User Actions -->
                <div class="navbar-nav ms-auto">
                    @auth
                        <div class="nav-item dropdown user-dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center px-3 py-2" href="#" role="button" data-bs-toggle="dropdown" style="background: rgba(255,255,255,0.1); border-radius: 25px; backdrop-filter: blur(10px);">
                                <div class="user-avatar me-2" style="width: 32px; height: 32px; background: linear-gradient(45deg, #ffd700, #ffed4e); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; color: #1e3c72; font-weight: bold; box-shadow: 0 2px 8px rgba(255,215,0,0.3);">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <span class="fw-semibold">{{ Str::limit(auth()->user()->name, 15) }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0" style="border-radius: 12px; backdrop-filter: blur(10px); background: rgba(255,255,255,0.95);">
                                <li class="dropdown-header">
                                    <div class="text-center">
                                        <div class="user-avatar mx-auto mb-2" style="width: 40px; height: 40px; background: linear-gradient(45deg, #ffd700, #ffed4e); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1rem; color: #1e3c72; font-weight: bold;">
                                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                        </div>
                                        <div class="fw-bold">{{ auth()->user()->name }}</div>
                                        <small class="text-muted">{{ auth()->user()->email }}</small>
                                    </div>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item py-2" href="{{ route('athlete.dashboard') }}"><i class="fas fa-tachometer-alt me-2 text-primary"></i>Dashboard</a></li>
                                <li><a class="dropdown-item py-2" href="{{ route('registration.status') }}"><i class="fas fa-user me-2 text-info"></i>My Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item py-2 text-danger">
                                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <div class="d-flex gap-2">
                            <a href="{{ route('login') }}" class="btn btn-outline-light btn-custom px-4 py-2">
                                <i class="fas fa-sign-in-alt me-2"></i>Login
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-warning btn-custom px-4 py-2" style="background: linear-gradient(45deg, #ffd700, #ffed4e); border: none; color: #1e3c72; font-weight: 600;">
                                <i class="fas fa-user-plus me-2"></i>Register
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Content -->
    <div class="container" style="position: relative; z-index: 100; padding-top: 100px;">
        <div class="row align-items-center min-vh-100">
            <div class="col-lg-6">
                <div class="hero-content text-white">
                    <h1 class="display-4 fw-bold mb-4" style="line-height: 1.2;">
                        Bihar Sports <br>
                        <span style="color: #ffd700;">Repository</span><br>
                        Management
                    </h1>
                    <p class="lead mb-4" style="font-size: 1.2rem; opacity: 0.9;">
                        Official platform for sports athlete registration, KYC verification, and sports management. 
                        Join the premier sports community in Bihar.
                    </p>
                    
                    @if(session('error'))
                        <div class="alert alert-danger mb-4">{{ session('error') }}</div>
                    @endif

                    @auth
                        <!-- Authenticated User Status -->
                        <div class="card bg-white bg-opacity-10 backdrop-blur border-0 mb-4">
                            <div class="card-body text-center">
                                <div class="mb-3">
                                    <div class="user-avatar mx-auto mb-3" style="width: 60px; height: 60px; background: #ffd700; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; color: #1e3c72; font-weight: bold;">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </div>
                                    <h5 class="text-white mb-2">Welcome back, {{ auth()->user()->name }}!</h5>
                                </div>
                                
                                @if(!auth()->user()->is_approved)
                                    @if(auth()->user()->aadhaar_status === 'pending')
                                        <span class="badge bg-warning mb-3 px-3 py-2">KYC Pending</span>
                                        <p class="text-white-50 mb-3">Complete your Aadhaar verification to proceed</p>
                                        <div class="d-grid gap-2">
                                            <a href="{{ route('registration.flow') }}" class="btn btn-warning btn-lg">
                                                <i class="fas fa-id-card me-2"></i>Complete Registration
                                            </a>
                                        </div>
                                    @elseif(auth()->user()->aadhaar_status === 'otp_generated')
                                        <span class="badge bg-info mb-3 px-3 py-2">OTP Verification Required</span>
                                        <p class="text-white-50 mb-3">Please complete your OTP verification</p>
                                        <div class="d-grid gap-2">
                                            <a href="{{ route('registration.flow') }}" class="btn btn-info btn-lg">
                                                <i class="fas fa-key me-2"></i>Continue Registration
                                            </a>
                                        </div>
                                    @elseif(auth()->user()->aadhaar_status === 'verified')
                                        <span class="badge bg-success mb-2 px-3 py-2">KYC Verified</span>
                                        <span class="badge bg-warning mb-3 px-3 py-2">Awaiting Admin Approval</span>
                                        <p class="text-white-50 mb-3">Your KYC is complete. Admin approval in progress.</p>
                                        <div class="d-grid gap-2">
                                            <a href="{{ route('registration.status') }}" class="btn btn-outline-light btn-lg">
                                                <i class="fas fa-chart-line me-2"></i>Check Application Status
                                            </a>
                                        </div>
                                    @elseif(auth()->user()->aadhaar_status === 'failed')
                                        <span class="badge bg-danger mb-3 px-3 py-2">KYC Failed</span>
                                        <p class="text-white-50 mb-3">Verification failed. Please try again with correct details.</p>
                                        <div class="d-grid gap-2">
                                            <a href="{{ route('registration.flow') }}" class="btn btn-danger btn-lg">
                                                <i class="fas fa-redo me-2"></i>Retry Registration
                                            </a>
                                        </div>
                                    @endif
                                @else
                                    <span class="badge bg-success mb-3 px-3 py-2">Account Approved ✓</span>
                                    <p class="text-white-50 mb-3">Your account is fully activated and ready to use</p>
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('athlete.dashboard') }}" class="btn btn-success btn-lg">
                                            <i class="fas fa-tachometer-alt me-2"></i>Access Dashboard
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @else
                        <!-- Guest User Actions -->
                        <div class="hero-actions">
                            <div class="d-grid gap-3 d-md-flex">
                                <a href="{{ route('register') }}" class="btn btn-warning btn-lg px-4 py-3 me-md-3" style="font-weight: 600;">
                                    <i class="fas fa-user-plus me-2"></i>Register as Athlete
                                </a>
                                <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-4 py-3" style="font-weight: 600;">
                                    <i class="fas fa-sign-in-alt me-2"></i>Login
                                </a>
                            </div>
                            <div class="mt-4">
                                <small class="text-white-50 d-block mb-2">
                                    <i class="fas fa-shield-alt me-1"></i>Secure Google OAuth 2.0 Authentication
                                </small>
                                <small class="text-white-50 d-block mb-3">
                                    <i class="fas fa-id-card me-1"></i>Aadhaar KYC Verification Required
                                </small>
                                <a href="{{ route('kyc.guide') }}" class="btn btn-link text-warning p-0">
                                    <i class="fas fa-question-circle me-1"></i>Registration Process Guide
                                </a>
                            </div>
                        </div>
                    @endauth
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="hero-image text-center">
                    <div class="position-relative">
                        <div class="hero-graphic" style="width: 400px; height: 400px; margin: 0 auto; background: linear-gradient(45deg, #ffd700, #ffed4e); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 20px 60px rgba(255, 215, 0, 0.3);">
                            <i class="fas fa-fist-raised" style="font-size: 8rem; color: #1e3c72;"></i>
                        </div>
                        <div class="floating-elements">
                            <div class="floating-card" style="position: absolute; top: 20px; right: 20px; background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); border-radius: 15px; padding: 1rem; border: 1px solid rgba(255, 255, 255, 0.2);">
                                <i class="fas fa-medal text-warning mb-2" style="font-size: 1.5rem;"></i>
                                <div class="text-white small fw-bold">Official Federation</div>
                            </div>
                            <div class="floating-card" style="position: absolute; bottom: 40px; left: 20px; background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); border-radius: 15px; padding: 1rem; border: 1px solid rgba(255, 255, 255, 0.2);">
                                <i class="fas fa-users text-warning mb-2" style="font-size: 1.5rem;"></i>
                                <div class="text-white small fw-bold">Athlete Community</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about" class="py-5" style="background: #ffffff;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="fw-bold mb-4">About Bihar Sports Repository</h2>
                <p class="lead mb-4">The Bihar Sports Repository is the premier platform for sports management in Bihar, dedicated to promoting excellence in all sports disciplines.</p>
                <div class="row g-4">
                    <div class="col-6">
                        <div class="text-center">
                            <h3 class="fw-bold text-primary mb-2">10,000+</h3>
                            <p class="text-muted mb-0">Registered Athletes</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center">
                            <h3 class="fw-bold text-primary mb-2">28</h3>
                            <p class="text-muted mb-0">States Covered</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center">
                            <h3 class="fw-bold text-primary mb-2">500+</h3>
                            <p class="text-muted mb-0">Competitions Held</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center">
                            <h3 class="fw-bold text-primary mb-2">15+</h3>
                            <p class="text-muted mb-0">Years Experience</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="text-center">
                    <div style="width: 100%; height: 400px; margin: 0 auto; background: linear-gradient(45deg, #1e3c72, #2a5298); border-radius: 20px; display: flex; align-items: center; justify-content: center; box-shadow: 0 20px 60px rgba(30, 60, 114, 0.3);">
                        <i class="fas fa-users" style="font-size: 8rem; color: #ffd700;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="py-5" style="background: #f8f9fa;">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-12">
                <h2 class="fw-bold mb-3">Why Choose Bihar Sports Repository?</h2>
                <p class="text-muted">Join Bihar's premier sports platform with comprehensive athlete management</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 text-center">
                    <div class="card-body p-4">
                        <div class="feature-icon mb-3" style="width: 60px; height: 60px; background: linear-gradient(135deg, #1e3c72, #2a5298); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                            <i class="fas fa-id-card text-white" style="font-size: 1.5rem;"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Secure KYC Verification</h5>
                        <p class="text-muted">Aadhaar-based identity verification ensures authentic athlete registration and compliance with state standards.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 text-center">
                    <div class="card-body p-4">
                        <div class="feature-icon mb-3" style="width: 60px; height: 60px; background: linear-gradient(135deg, #ffd700, #ffed4e); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                            <i class="fas fa-trophy text-white" style="font-size: 1.5rem;"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Competition Management</h5>
                        <p class="text-muted">Participate in official tournaments, track your performance, and compete at district and state levels.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 text-center">
                    <div class="card-body p-4">
                        <div class="feature-icon mb-3" style="width: 60px; height: 60px; background: linear-gradient(135deg, #28a745, #20c997); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                            <i class="fas fa-certificate text-white" style="font-size: 1.5rem;"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Official Certification</h5>
                        <p class="text-muted">Get recognized certifications, maintain your athlete profile, and access exclusive sports benefits.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-5" style="background: #1e3c72; color: white;">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-12">
                <h2 class="fw-bold mb-3">Get In Touch</h2>
                <p class="mb-0">Have questions about registration or need support? We're here to help.</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-4 text-center">
                <div class="mb-3">
                    <i class="fas fa-envelope" style="font-size: 2rem; color: #ffd700;"></i>
                </div>
                <h5 class="fw-bold mb-2">Email Us</h5>
                <p class="mb-0">support@biharsports.in</p>
            </div>
            <div class="col-md-4 text-center">
                <div class="mb-3">
                    <i class="fas fa-phone" style="font-size: 2rem; color: #ffd700;"></i>
                </div>
                <h5 class="fw-bold mb-2">Call Us</h5>
                <p class="mb-0">+91 8448776510</p>
            </div>
            <div class="col-md-4 text-center">
                <div class="mb-3">
                    <i class="fas fa-map-marker-alt" style="font-size: 2rem; color: #ffd700;"></i>
                </div>
                <h5 class="fw-bold mb-2">Visit Us</h5>
                <p class="mb-0">New Delhi, India</p>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="py-4" style="background: #0f1419; color: white;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <p class="mb-0">&copy; 2025 Bihar Sports Repository. All rights reserved.</p>
            </div>
            <div class="col-md-6 text-md-end">
                <p class="mb-0">Powered by Sports Management Software</p>
            </div>
        </div>
    </div>
</footer>
@endsection