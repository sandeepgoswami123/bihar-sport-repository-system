@extends('frontend.layouts.app')
@section('content')
@include('components.universal-toast')
<div class="min-vh-100 d-flex align-items-center" style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); position: relative; overflow: hidden; height: 100vh;">
    <!-- Animated Background Elements -->
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0.1;">
        <div style="position: absolute; top: 20%; left: 10%; width: 300px; height: 300px; background: linear-gradient(45deg, #ff6b6b, #feca57); border-radius: 50%; filter: blur(100px); animation: float 6s ease-in-out infinite;"></div>
        <div style="position: absolute; bottom: 20%; right: 10%; width: 250px; height: 250px; background: linear-gradient(45deg, #48cae4, #023e8a); border-radius: 50%; filter: blur(80px); animation: float 8s ease-in-out infinite reverse;"></div>
    </div>
    
    <!-- Sports Background Images with Security Theme -->
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0.12; pointer-events: none;">
        <!-- Cricket Background -->
        <div style="position: absolute; top: 10%; left: 8%; width: 120px; height: 120px; background: url('https://media.giphy.com/media/3o7TKSjRrfIPjeiVyM/giphy.gif') center/cover; border-radius: 50%; animation: float 6s ease-in-out infinite; border: 2px solid rgba(255, 215, 0, 0.3);"></div>
        
        <!-- Football Background -->
        <div style="position: absolute; top: 15%; right: 12%; width: 100px; height: 100px; background: url('https://media.giphy.com/media/l0HlvtIPzPdt2usKs/giphy.gif') center/cover; border-radius: 50%; animation: float 8s ease-in-out infinite reverse; border: 2px solid rgba(0, 255, 136, 0.3);"></div>
        
        <!-- Basketball Background -->
        <div style="position: absolute; bottom: 20%; left: 10%; width: 110px; height: 110px; background: url('https://media.giphy.com/media/3oEjI6SIIHBdRxXI40/giphy.gif') center/cover; border-radius: 50%; animation: float 7s ease-in-out infinite; border: 2px solid rgba(255, 215, 0, 0.3);"></div>
        
        <!-- Tennis Background -->
        <div style="position: absolute; bottom: 25%; right: 15%; width: 90px; height: 90px; background: url('https://media.giphy.com/media/xT9IgG50Fb7Mi0prBC/giphy.gif') center/cover; border-radius: 50%; animation: float 5s ease-in-out infinite reverse; border: 2px solid rgba(0, 255, 136, 0.3);"></div>
        
        <!-- Running Background -->
        <div style="position: absolute; top: 45%; left: 15%; width: 85px; height: 85px; background: url('https://media.giphy.com/media/3o7qDVHln5s9aZqs2k/giphy.gif') center/cover; border-radius: 50%; animation: float 4s ease-in-out infinite; border: 2px solid rgba(192, 192, 192, 0.4);"></div>
        
        <!-- Swimming Background -->
        <div style="position: absolute; top: 55%; right: 20%; width: 95px; height: 95px; background: url('https://media.giphy.com/media/l0HlBO7eyXzSZkJri/giphy.gif') center/cover; border-radius: 50%; animation: float 6.5s ease-in-out infinite reverse; border: 2px solid rgba(255, 215, 0, 0.3);"></div>
        
        <!-- Volleyball Background -->
        <div style="position: absolute; bottom: 40%; left: 25%; width: 80px; height: 80px; background: url('https://media.giphy.com/media/3o7qDMlVquZI1axqQ8/giphy.gif') center/cover; border-radius: 50%; animation: float 5.5s ease-in-out infinite; border: 2px solid rgba(192, 192, 192, 0.4);"></div>
        
        <!-- Hockey Background -->
        <div style="position: absolute; top: 30%; right: 25%; width: 105px; height: 105px; background: url('https://media.giphy.com/media/3o7qE1YN7aBOFPRw8E/giphy.gif') center/cover; border-radius: 50%; animation: float 7.5s ease-in-out infinite reverse; border: 2px solid rgba(0, 255, 136, 0.3);"></div>
        
        <!-- Weightlifting Background -->
        <div style="position: absolute; bottom: 45%; right: 8%; width: 75px; height: 75px; background: url('https://media.giphy.com/media/26BRuo6sLetdllPAQ/giphy.gif') center/cover; border-radius: 50%; animation: float 6s ease-in-out infinite; border: 2px solid rgba(255, 215, 0, 0.3);"></div>
        
        <!-- Admin Security Badge -->
        <div style="position: absolute; top: 70%; left: 40%; width: 60px; height: 60px; background: linear-gradient(135deg, #1e3c72, #2a5298); border-radius: 50%; animation: float 3s ease-in-out infinite; display: flex; align-items: center; justify-content: center; border: 2px solid rgba(30, 60, 114, 0.5);">
            <i class="fas fa-shield-alt" style="color: white; font-size: 1.2rem;"></i>
        </div>
    </div>
    
    <div class="container-fluid d-flex align-items-center justify-content-center h-100">
        <div class="col-12">
            <div class="card border-0" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(20px); box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3); max-width: 450px; margin: 0 auto;">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="brand-logo mx-auto mb-3" style="width: 90px; height: 90px; background: white; border-radius: 16px; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 25px rgba(30, 60, 114, 0.2); padding: 8px;">
                            <img src="{{ asset('images/bssalogo73.png') }}" alt="BSSA Logo" style="width: 100%; height: 100%; object-fit: contain;">
                        </div>
                        <h2 class="fw-bold mb-2" style="color: #2d3748; font-size: 1.5rem;">Admin Password Reset</h2>
                        <p class="text-muted mb-0" style="font-size: 0.95rem;">Enter your admin email to receive password reset instructions</p>
                    </div>

                    @if(session('status'))
                        <div class="alert alert-success border-0" style="background: rgba(25, 135, 84, 0.1); border-left: 4px solid #198754; border-radius: 12px;">
                            <i class="fas fa-check-circle me-2"></i>{{ session('status') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger border-0" style="background: rgba(220, 53, 69, 0.1); border-left: 4px solid #dc3545; border-radius: 12px;">
                            <i class="fas fa-exclamation-circle me-2"></i>{{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.password.email') }}">
                        @csrf
                        <div class="mb-4">
                            <label for="email" class="form-label fw-semibold" style="color: #4a5568; font-size: 0.9rem;">Admin Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required
                                   style="border: 2px solid #e2e8f0; border-radius: 12px; padding: 14px 16px; font-size: 1rem; background: #f8f9fa; transition: all 0.3s ease;"
                                   placeholder="Enter your admin email address">
                        </div>

                        <div class="d-grid mb-4">
                            <button type="submit" class="btn btn-lg fw-semibold" 
                                    style="background: linear-gradient(135deg, #1e3c72, #2a5298); color: white; border: none; border-radius: 12px; padding: 14px; font-size: 1.1rem; box-shadow: 0 4px 15px rgba(30, 60, 114, 0.3); transition: all 0.3s ease;">
                                <i class="fas fa-shield-alt me-2"></i>Send Admin Reset Link
                            </button>
                        </div>
                    </form>

                    <div class="text-center">
                        <p class="text-muted mb-0" style="color: #718096 !important; font-size: 0.95rem;">
                            Remember your password? 
                            <a href="{{ route('admin.login') }}" style="color: #1e3c72; font-weight: 600; text-decoration: none;">Admin Login</a>
                        </p>
                    </div>

                    <!-- Security Notice -->
                    <div class="alert border-0 mt-3" style="background: rgba(30, 60, 114, 0.1); border-left: 4px solid #1e3c72; border-radius: 12px; padding: 12px;">
                        <i class="fas fa-info-circle me-2" style="color: #1e3c72;"></i>
                        <small style="color: #1e3c72; font-weight: 600;">Admin Security Notice:</small>
                        <small class="d-block" style="color: #4a5568; font-size: 0.85rem; line-height: 1.4;">
                            Password reset links are valid for 10 minutes and can only be used once for security purposes.
                        </small>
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

.form-control:focus {
    border-color: #1e3c72 !important;
    box-shadow: 0 0 0 0.2rem rgba(30, 60, 114, 0.25) !important;
    background: white !important;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(30, 60, 114, 0.4) !important;
}

.card {
    transition: all 0.3s ease;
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