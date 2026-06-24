@extends('frontend.layouts.app')
@section('content')
<div class="min-vh-100 d-flex align-items-center bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow border-0">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <i class="fas fa-id-card fa-3x text-primary mb-3"></i>
                            <h3>Aadhaar KYC Verification</h3>
                        </div>

                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <strong>KYC Status:</strong>
                                @if($athlete->aadhaar_status === 'pending')
                                    <span class="badge bg-warning text-dark">
                                        <i class="fas fa-clock me-1"></i>Pending
                                    </span>
                                @elseif($athlete->aadhaar_status === 'otp_generated')
                                    <span class="badge bg-info text-white">
                                        <i class="fas fa-sms me-1"></i>OTP Sent
                                    </span>
                                @elseif($athlete->aadhaar_status === 'verified')
                                    <span class="badge bg-success text-white">
                                        <i class="fas fa-check-circle me-1"></i>Verified
                                    </span>
                                @else
                                    <span class="badge bg-danger text-white">
                                        <i class="fas fa-times-circle me-1"></i>{{ ucfirst($athlete->aadhaar_status) }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        @if($athlete->aadhaar_status === 'pending' || $athlete->aadhaar_status === 'failed')
                            <div class="alert alert-info mb-4">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Aadhaar KYC Required</strong><br>
                                Enter your 12-digit Aadhaar number to receive OTP on your registered mobile number.
                            </div>
                            
                            <form id="aadhaarForm">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label">
                                        <i class="fas fa-id-card me-2"></i>Aadhaar Number
                                    </label>
                                    <input type="text" class="form-control form-control-lg" id="aadhaar_number" 
                                           maxlength="12" pattern="[0-9]{12}" 
                                           placeholder="Enter 12-digit Aadhaar number" required>
                                    <div class="form-text">Your Aadhaar number is encrypted and secure</div>
                                </div>
                                <button type="submit" class="btn btn-primary btn-lg w-100" id="generateBtn">
                                    <i class="fas fa-paper-plane me-2"></i>Generate OTP
                                </button>
                            </form>
                        @endif

                        @if($athlete->aadhaar_status === 'otp_generated')
                            <div class="alert alert-success mb-4">
                                <i class="fas fa-mobile-alt me-2"></i>
                                <strong>OTP Sent Successfully!</strong><br>
                                Please check your registered mobile number for the 6-digit OTP.
                            </div>
                            
                            <form id="otpForm">
                                @csrf
                                <input type="hidden" name="ref_id" value="{{ $athlete->aadhaar_ref }}">
                                <div class="mb-3">
                                    <label class="form-label">
                                        <i class="fas fa-key me-2"></i>Enter OTP
                                    </label>
                                    <input type="text" class="form-control form-control-lg text-center" 
                                           id="otp" maxlength="6" pattern="[0-9]{6}" 
                                           placeholder="000000" required>
                                    <div class="form-text">Enter the 6-digit OTP received on your mobile</div>
                                </div>
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-success btn-lg" id="submitBtn">
                                        <i class="fas fa-check me-2"></i>Verify OTP
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary" id="resendBtn">
                                        <i class="fas fa-redo me-2"></i>Resend OTP
                                    </button>
                                </div>
                            </form>
                        @endif

                        @if($athlete->aadhaar_status === 'verified')
                            <div class="text-center">
                                <div class="alert alert-success">
                                    <i class="fas fa-check-circle fa-2x text-success mb-3"></i>
                                    <h5>Aadhaar Verification Complete!</h5>
                                    <p class="mb-0">Your identity has been successfully verified.</p>
                                </div>
                                
                                @if($athlete->is_approved)
                                    <div class="mt-3">
                                        <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg">
                                            <i class="fas fa-tachometer-alt me-2"></i>Access Dashboard
                                        </a>
                                    </div>
                                @else
                                    <div class="alert alert-warning">
                                        <i class="fas fa-hourglass-half me-2"></i>
                                        <strong>Pending Admin Approval</strong><br>
                                        Your account is under review. You'll receive access once approved by an administrator.
                                    </div>
                                @endif
                            </div>
                        @endif

                        <div id="message" class="d-none"></div>
                        <div class="text-center mt-4">
                            <div class="d-grid gap-2 d-md-block">
                                <a href="{{ route('welcome') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>Back to Home
                                </a>
                                <a href="{{ route('kyc.guide') }}" class="btn btn-outline-info">
                                    <i class="fas fa-question-circle me-2"></i>KYC Guide
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

document.getElementById('aadhaarForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = document.getElementById('generateBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Generating...';
    
    fetch('{{ route("aadhaar.generate") }}', {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken},
        body: JSON.stringify({aadhaar_number: document.getElementById('aadhaar_number').value})
    })
    .then(response => {
        return response.json().then(data => {
            if (data.success) {
                showMessage(data.message, 'success');
                setTimeout(() => location.reload(), 1500);
            } else {
                showMessage(data.message || 'Failed to generate OTP. Please try again.', 'danger');
            }
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Generate OTP';
        });
    })
    .catch(error => {
        console.error('Error:', error);
        showMessage('Network error. Please try again.', 'danger');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Generate OTP';
    });
});

document.getElementById('otpForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Verifying...';
    
    fetch('{{ route("aadhaar.submit") }}', {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken},
        body: JSON.stringify({
            otp: document.getElementById('otp').value,
            ref_id: document.querySelector('input[name="ref_id"]').value
        })
    })
    .then(response => {
        return response.json().then(data => {
            if (data.success) {
                showMessage(data.message, 'success');
                setTimeout(() => location.reload(), 2000);
            } else {
                showMessage(data.message || 'OTP verification failed. Please try again.', 'danger');
            }
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-check me-2"></i>Verify OTP';
        });
    })
    .catch(error => {
        console.error('Error:', error);
        showMessage('Network error. Please try again.', 'danger');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-check me-2"></i>Verify OTP';
    });
});

document.getElementById('resendBtn')?.addEventListener('click', function() {
    const btn = this;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Resending...';
    
    fetch('{{ route("aadhaar.resend") }}', {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken}
    })
    .then(response => {
        return response.json().then(data => {
            showMessage(data.message || 'Failed to resend OTP. Please try again.', data.success ? 'success' : 'danger');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-redo me-2"></i>Resend OTP';
            if (data.success) {
                setTimeout(() => location.reload(), 1500);
            }
        });
    })
    .catch(error => {
        console.error('Error:', error);
        showMessage('Network error. Please try again.', 'danger');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-redo me-2"></i>Resend OTP';
    });
});

function showMessage(message, type) {
    const messageDiv = document.getElementById('message');
    messageDiv.className = `alert alert-${type}`;
    messageDiv.textContent = message;
    messageDiv.classList.remove('d-none');
}
</script>
@endsection