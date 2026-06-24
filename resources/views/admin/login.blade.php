@extends('layouts.app')
@section('content')
<div class="min-vh-100" style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); position: relative; overflow: hidden; height: 100vh;">
    <!-- Animated Background Elements -->
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0.1;">
        <div style="position: absolute; top: 20%; left: 10%; width: 300px; height: 300px; background: linear-gradient(45deg, #dc3545, #fd7e14); border-radius: 50%; filter: blur(100px); animation: float 6s ease-in-out infinite;"></div>
        <div style="position: absolute; bottom: 20%; right: 10%; width: 250px; height: 250px; background: linear-gradient(45deg, #6f42c1, #e83e8c); border-radius: 50%; filter: blur(80px); animation: float 8s ease-in-out infinite reverse;"></div>
    </div>
    
    <div class="container-fluid p-0 h-100">
        <div class="row g-0 h-100">
            <!-- Left Side - Admin Shield Illustration -->
            <div class="col-lg-7 col-md-7 col-12 d-flex align-items-center justify-content-center" style="background: rgba(0, 0, 0, 0.1);">
                <div class="text-center" style="position: relative;">
                    <div style="width: 400px; height: 400px; margin: 0 auto; position: relative;">
                        <!-- Enhanced Sports Animation with Small Lock -->
                        <svg width="400" height="400" viewBox="0 0 400 400" style="filter: drop-shadow(0 10px 30px rgba(220, 53, 69, 0.3));">
                            <defs>
                                <linearGradient id="adminSportsGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" style="stop-color:#dc3545;stop-opacity:1" />
                                    <stop offset="50%" style="stop-color:#fd7e14;stop-opacity:1" />
                                    <stop offset="100%" style="stop-color:#6f42c1;stop-opacity:1" />
                                </linearGradient>
                            </defs>
                            
                            <!-- Cricket Bat -->
                            <g transform="translate(80,120)">
                                <rect x="0" y="0" width="8" height="80" fill="url(#adminSportsGradient)" rx="4">
                                    <animateTransform attributeName="transform" type="rotate" values="0 4 40;15 4 40;0 4 40;-15 4 40;0 4 40" dur="3s" repeatCount="indefinite"/>
                                </rect>
                                <rect x="-5" y="75" width="18" height="25" fill="url(#adminSportsGradient)" rx="2">
                                    <animateTransform attributeName="transform" type="rotate" values="0 4 87;15 4 87;0 4 87;-15 4 87;0 4 87" dur="3s" repeatCount="indefinite"/>
                                </rect>
                            </g>
                            
                            <!-- Football -->
                            <circle cx="200" cy="100" r="25" fill="url(#adminSportsGradient)" opacity="0.9">
                                <animateTransform attributeName="transform" type="translate" values="0,0;0,-10;0,0;0,10;0,0" dur="2s" repeatCount="indefinite"/>
                            </circle>
                            <ellipse cx="200" cy="100" rx="25" ry="15" fill="none" stroke="white" stroke-width="2" opacity="0.8">
                                <animateTransform attributeName="transform" type="translate" values="0,0;0,-10;0,0;0,10;0,0" dur="2s" repeatCount="indefinite"/>
                            </ellipse>
                            
                            <!-- Hockey Stick -->
                            <g transform="translate(320,140)">
                                <path d="M0,0 Q-15,0 -15,15 L-15,60" fill="none" stroke="url(#adminSportsGradient)" stroke-width="6" stroke-linecap="round">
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
                                <ellipse cx="0" cy="0" rx="20" ry="30" fill="none" stroke="url(#adminSportsGradient)" stroke-width="4">
                                    <animateTransform attributeName="transform" type="rotate" values="0 0 0;10 0 0;0 0 0;-10 0 0;0 0 0" dur="2.2s" repeatCount="indefinite"/>
                                </ellipse>
                                <rect x="-2" y="25" width="4" height="40" fill="url(#adminSportsGradient)" rx="2">
                                    <animateTransform attributeName="transform" type="rotate" values="0 0 45;10 0 45;0 0 45;-10 0 45;0 0 45" dur="2.2s" repeatCount="indefinite"/>
                                </rect>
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
                                <circle cx="0" cy="-30" r="12" fill="url(#adminSportsGradient)" opacity="0.8">
                                    <animateTransform attributeName="transform" type="rotate" values="0 0 -30;3 0 -30;0 0 -30;-3 0 -30;0 0 -30" dur="1.5s" repeatCount="indefinite"/>
                                </circle>
                                <rect x="-5" y="-18" width="10" height="40" fill="url(#adminSportsGradient)" rx="5" opacity="0.8">
                                    <animateTransform attributeName="transform" type="rotate" values="0 0 2;2 0 2;0 0 2;-2 0 2;0 0 2" dur="1.5s" repeatCount="indefinite"/>
                                </rect>
                                <rect x="-20" y="-10" width="6" height="25" fill="url(#adminSportsGradient)" rx="3" transform="rotate(-20)" opacity="0.8">
                                    <animateTransform attributeName="transform" type="rotate" values="-20 -17 2;-10 -17 2;-20 -17 2;-30 -17 2;-20 -17 2" dur="1s" repeatCount="indefinite"/>
                                </rect>
                                <rect x="14" y="-10" width="6" height="25" fill="url(#adminSportsGradient)" rx="3" transform="rotate(20)" opacity="0.8">
                                    <animateTransform attributeName="transform" type="rotate" values="20 17 2;30 17 2;20 17 2;10 17 2;20 17 2" dur="1s" repeatCount="indefinite"/>
                                </rect>
                                <rect x="-8" y="22" width="6" height="30" fill="url(#adminSportsGradient)" rx="3" transform="rotate(15)" opacity="0.8">
                                    <animateTransform attributeName="transform" type="rotate" values="15 -5 37;30 -5 37;15 -5 37;0 -5 37;15 -5 37" dur="0.8s" repeatCount="indefinite"/>
                                </rect>
                                <rect x="2" y="22" width="6" height="30" fill="url(#adminSportsGradient)" rx="3" transform="rotate(-15)" opacity="0.8">
                                    <animateTransform attributeName="transform" type="rotate" values="-15 5 37;0 5 37;-15 5 37;-30 5 37;-15 5 37" dur="0.8s" repeatCount="indefinite"/>
                                </rect>
                            </g>
                            
                            <!-- Small Admin Lock (Corner) -->
                            <g transform="translate(320,50)" opacity="0.7">
                                <rect x="0" y="0" width="20" height="25" fill="url(#adminSportsGradient)" rx="3">
                                    <animate attributeName="fill-opacity" values="1;0.6;1" dur="2s" repeatCount="indefinite"/>
                                </rect>
                                <path d="M3 0 C3 -5, 7 -8, 10 -8 C13 -8, 17 -5, 17 0" fill="none" stroke="url(#adminSportsGradient)" stroke-width="2">
                                    <animate attributeName="stroke-opacity" values="1;0.6;1" dur="2s" repeatCount="indefinite"/>
                                </path>
                                <circle cx="10" cy="10" r="2" fill="white">
                                    <animate attributeName="r" values="2;3;2" dur="1.5s" repeatCount="indefinite"/>
                                </circle>
                                <animateTransform attributeName="transform" type="scale" values="1;1.1;1" dur="3s" repeatCount="indefinite"/>
                            </g>
                            
                            <!-- Floating Sports Icons -->
                            <g opacity="0.6">
                                <text x="50" y="50" font-size="20" fill="#dc3545">⚽</text>
                                <animateTransform attributeName="transform" type="translate" values="0,0;10,-5;0,0;-10,5;0,0" dur="3s" repeatCount="indefinite"/>
                            </g>
                            <g opacity="0.6">
                                <text x="350" y="80" font-size="18" fill="#fd7e14">🏀</text>
                                <animateTransform attributeName="transform" type="translate" values="0,0;-8,-8;0,0;8,8;0,0" dur="2.5s" repeatCount="indefinite"/>
                            </g>
                            <g opacity="0.6">
                                <text x="30" y="350" font-size="16" fill="#6f42c1">🏏</text>
                                <animateTransform attributeName="transform" type="translate" values="0,0;12,3;0,0;-12,-3;0,0" dur="2.8s" repeatCount="indefinite"/>
                            </g>
                            <g opacity="0.6">
                                <text x="350" y="350" font-size="17" fill="#e83e8c">🏐</text>
                                <animateTransform attributeName="transform" type="translate" values="0,0;-5,-10;0,0;5,10;0,0" dur="2.2s" repeatCount="indefinite"/>
                            </g>
                            <g opacity="0.5">
                                <text x="280" y="40" font-size="14" fill="#dc3545">🔒</text>
                                <animateTransform attributeName="transform" type="translate" values="0,0;3,-2;0,0;-3,2;0,0" dur="4s" repeatCount="indefinite"/>
                            </g>
                        </svg>
                    </div>
                </div>
            </div>
            
            <!-- Right Side - Admin Login Form -->
            <div class="col-lg-5 col-md-5 col-12 d-flex align-items-center" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(20px);">
                <div class="w-100 p-4 p-lg-5">
                    <!-- Header -->
                    <div class="text-center mb-4">
                        <div class="d-flex align-items-center justify-content-center mb-3">
                            <div class="brand-logo me-3" style="width: 60px; height: 60px; background: white; border-radius: 12px; display: flex; align-items: center; justify-content: center; padding: 5px; box-shadow: 0 4px 15px rgba(220, 53, 69, 0.2);">
                                <img src="{{ asset('images/bssalogo73.png') }}" alt="BSSA Logo" style="width: 100%; height: 100%; object-fit: contain;" onerror="this.onerror=null; this.parentElement.innerHTML='<i class=\'fas fa-shield-alt\' style=\'color: #dc3545; font-size: 1.2rem;\'></i>';">
                            </div>
                            <div class="text-start">
                                <h2 class="fw-bold mb-0" style="color: #2d3748; font-size: 1.5rem;">Admin Portal</h2>
                                <p class="text-muted mb-0" style="font-size: 0.85rem;">Bihar State Sports Repository</p>
                            </div>
                        </div>
                        <div class="alert border-0 mb-4" style="background: rgba(220, 53, 69, 0.1); border-left: 4px solid #dc3545; padding: 8px 12px;">
                            <i class="fas fa-shield-alt me-2" style="color: #dc3545; font-size: 0.9rem;"></i>
                            <strong style="color: #dc3545; font-size: 0.9rem;">Admin Access Only:</strong> <span style="color: #4a5568; font-size: 0.85rem;">For authorized personnel only</span>
                        </div>
                    </div>

                    @if(session('error'))
                        <div class="alert alert-danger border-0" style="background: rgba(220, 53, 69, 0.1); border-left: 4px solid #dc3545;">
                            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.login') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="color: #4a5568; font-size: 0.9rem;">Email Address <span style="color: #e53e3e;">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   name="email" value="{{ old('email') }}" required placeholder="Enter your admin email"
                                   style="border: 2px solid #e2e8f0; padding: 10px 14px; font-size: 0.95rem; transition: all 0.3s ease; background: rgba(255, 255, 255, 0.8);">
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="color: #4a5568; font-size: 0.9rem;">Password <span style="color: #e53e3e;">*</span></label>
                            <div class="position-relative">
                                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                       name="password" required placeholder="Enter Password" id="adminPassword"
                                       style="border: 2px solid #e2e8f0; padding: 10px 14px; font-size: 0.95rem; transition: all 0.3s ease; background: rgba(255, 255, 255, 0.8); padding-right: 45px;">
                                <button type="button" class="btn position-absolute" 
                                        onclick="toggleAdminPassword()" 
                                        style="right: 6px; top: 50%; transform: translateY(-50%); border: none; background: none; color: #718096; padding: 6px;">
                                    <i class="fas fa-eye" id="adminToggleIcon" style="font-size: 0.9rem;"></i>
                                </button>
                            </div>
                            <small class="text-muted" style="font-size: 0.8rem; color: #718096 !important;">Use your admin account password (minimum 8 characters)</small>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-lg" 
                                    style="background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%); border: none; padding: 12px; font-weight: 600; color: white; font-size: 1rem; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(220, 53, 69, 0.4);">
                                <i class="fas fa-shield-alt me-2"></i>Admin Login
                            </button>
                        </div>
                    </form>

                    <div class="text-center mb-3">
                        <a href="{{ route('admin.password.request') }}" class="text-decoration-none" style="color: #dc3545; font-size: 0.85rem; font-weight: 500;">
                            <i class="fas fa-key me-1"></i>Forgot Password?
                        </a>
                    </div>

                    <div class="text-center mb-3">
                        <p class="text-muted mb-0" style="color: #718096 !important; font-size: 0.9rem;">Are you an Athlete? <a href="{{ route('login') }}" style="color: #3182ce; font-weight: 600; text-decoration: none;">Athlete Login</a></p>
                    </div>
                    
                    <!-- Back to Home -->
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

.form-control:focus {
    border-color: #dc3545 !important;
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25) !important;
    background: rgba(255, 255, 255, 1) !important;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(220, 53, 69, 0.6) !important;
}

.brand-logo {
    transition: all 0.3s ease;
}

.brand-logo:hover {
    transform: scale(1.05);
}

/* Mobile Responsiveness */
@media (max-width: 991px) {
    .col-lg-8 {
        display: none !important;
    }
    
    .col-lg-4 {
        width: 100% !important;
        flex: 0 0 100% !important;
        max-width: 100% !important;
    }
}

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
    .p-lg-5 {
        padding: 2rem !important;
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
    
    .brand-logo {
        width: 45px !important;
        height: 45px !important;
    }
    
    .brand-logo i {
        font-size: 1rem !important;
    }
}

@media (max-width: 576px) {
    .p-4 {
        padding: 1.5rem !important;
    }
    
    h2 {
        font-size: 1.2rem !important;
    }
    
    .btn-sm {
        font-size: 0.75rem !important;
        padding: 4px 8px !important;
    }
    
    .alert {
        padding: 6px 10px !important;
        font-size: 0.8rem !important;
    }
}

/* Prevent horizontal scroll */
body {
    overflow-x: hidden;
}

.min-vh-100 {
    min-height: 100vh;
    height: 100vh;
}
</style>

<script>
function toggleAdminPassword() {
    const passwordField = document.getElementById('adminPassword');
    const toggleIcon = document.getElementById('adminToggleIcon');
    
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
</script>
@endsection