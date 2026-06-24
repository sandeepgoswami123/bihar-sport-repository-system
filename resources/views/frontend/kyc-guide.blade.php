@extends('frontend.layouts.app')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-id-card me-2"></i>KYC Verification Guide</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-8">
                            <h5 class="text-primary mb-3">How to Complete Your KYC Verification</h5>
                            
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Important:</strong> KYC (Know Your Customer) verification is mandatory for all users to access Bihar State Sports Repository services.
                            </div>
                            
                            <div class="verification-steps">
                                <div class="step-item">
                                    <div class="step-number">1</div>
                                    <div class="step-content">
                                        <h6>Login to Your Account</h6>
                                        <p>Sign in using your Google account credentials.</p>
                                        <a href="{{ route('google.redirect') }}" class="btn btn-outline-primary btn-sm">
                                            <i class="fab fa-google me-2"></i>Login with Google
                                        </a>
                                    </div>
                                </div>
                                
                                <div class="step-item">
                                    <div class="step-number">2</div>
                                    <div class="step-content">
                                        <h6>Access KYC Form</h6>
                                        <p>After login, you'll be redirected to the Aadhaar verification form.</p>
                                        @auth
                                            <a href="{{ route('aadhaar.form') }}" class="btn btn-outline-success btn-sm">
                                                <i class="fas fa-id-card me-2"></i>Start KYC Process
                                            </a>
                                        @endauth
                                    </div>
                                </div>
                                
                                <div class="step-item">
                                    <div class="step-number">3</div>
                                    <div class="step-content">
                                        <h6>Enter Aadhaar Details</h6>
                                        <p>Provide your 12-digit Aadhaar number and personal information.</p>
                                        <ul class="small text-muted">
                                            <li>Ensure Aadhaar number is correct</li>
                                            <li>Mobile number should be linked to Aadhaar</li>
                                            <li>All fields are mandatory</li>
                                        </ul>
                                    </div>
                                </div>
                                
                                <div class="step-item">
                                    <div class="step-number">4</div>
                                    <div class="step-content">
                                        <h6>OTP Verification</h6>
                                        <p>You'll receive an OTP on your Aadhaar-linked mobile number via Cashfree API.</p>
                                        <div class="alert alert-warning alert-sm">
                                            <small><i class="fas fa-exclamation-triangle me-1"></i>OTP is valid for 10 minutes only</small>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="step-item">
                                    <div class="step-number">5</div>
                                    <div class="step-content">
                                        <h6>Admin Approval</h6>
                                        <p>After successful OTP verification, admin will review and approve your KYC.</p>
                                        <span class=\"badge bg-info\">Usually takes 24-48 hours</span>
                                    </div>
                                </div>
                                
                                <div class="step-item">
                                    <div class="step-number">6</div>
                                    <div class="step-content">
                                        <h6>Access Dashboard</h6>
                                        <p>Once approved, you can access all Bihar State Sports Repository features and services.</p>
                                        @auth
                                            @if(auth()->user()->is_approved)
                                                <a href="{{ route('dashboard') }}" class="btn btn-success btn-sm">
                                                    <i class="fas fa-tachometer-alt me-2"></i>Go to Dashboard
                                                </a>
                                            @endif
                                        @endauth
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-4">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="text-primary">Required Documents</h6>
                                    <ul class="list-unstyled">
                                        <li><i class="fas fa-check text-success me-2"></i>Valid Aadhaar Card</li>
                                        <li><i class="fas fa-check text-success me-2"></i>Mobile number linked to Aadhaar</li>
                                        <li><i class="fas fa-check text-success me-2"></i>Google account for login</li>
                                    </ul>
                                    
                                    <hr>
                                    
                                    <h6 class="text-primary">KYC Status</h6>
                                    @auth
                                        <div class="status-info">
                                            <p><strong>Current Status:</strong></p>
                                            <span class="badge bg-{{ auth()->user()->aadhaar_status === 'verified' ? 'success' : (auth()->user()->aadhaar_status === 'failed' ? 'danger' : 'warning') }} fs-6">
                                                {{ ucfirst(str_replace('_', ' ', auth()->user()->aadhaar_status)) }}
                                            </span>
                                            
                                            @if(auth()->user()->is_approved)
                                                <div class="mt-2">
                                                    <span class="badge bg-success fs-6">Approved</span>
                                                </div>
                                            @else
                                                <div class="mt-2">
                                                    <span class="badge bg-warning fs-6">Pending Approval</span>
                                                </div>
                                            @endif
                                        </div>
                                    @else
                                        <p class="text-muted">Please login to check your KYC status</p>
                                    @endauth
                                    
                                    <hr>
                                    
                                    <h6 class="text-primary">Need Help?</h6>
                                    <p class="small text-muted">
                                        If you face any issues during KYC verification, please contact our support team.
                                    </p>
                                    <a href="mailto:support@biharsports.in" class="btn btn-outline-primary btn-sm w-100">
                                        <i class="fas fa-envelope me-2"></i>Contact Support
                                    </a>
                                </div>
                            </div>
                        </div>
                         <!-- Back to Home -->
                    <div class="text-center pt-3" style="border-top: 1px solid #e2e8f0;margin-bottom: 100px;">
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
</div>

<style>
.verification-steps {
    position: relative;
    padding-left: 40px;
}

.verification-steps::before {
    content: '';
    position: absolute;
    left: 20px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e3e6f0;
}

.step-item {
    position: relative;
    margin-bottom: 30px;
    display: flex;
    align-items: flex-start;
}

.step-number {
    position: absolute;
    left: -30px;
    top: 0;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #4e73df;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 16px;
}

.step-content {
    flex: 1;
    padding-left: 20px;
}

.step-content h6 {
    margin-bottom: 10px;
    color: #5a5c69;
}

.step-content p {
    margin-bottom: 10px;
    color: #6e707e;
}

.alert-sm {
    padding: 8px 12px;
    font-size: 12px;
}

.status-info {
    background: white;
    padding: 15px;
    border-radius: 8px;
    border: 1px solid #e3e6f0;
}
</style>
@endsection