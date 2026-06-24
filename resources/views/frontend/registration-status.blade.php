@extends('frontend.layouts.app')
@section('content')
<div class="min-vh-100 d-flex align-items-center bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow border-0">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <i class="fas fa-user-check fa-3x text-primary mb-3"></i>
                            <h3>Registration Status</h3>
                            <p class="text-muted">Track your account verification progress</p>
                        </div>

                        <!-- Progress Steps -->
                        <div class="row mb-5">
                            <div class="col-md-4 text-center">
                                <div class="mb-3">
                                    <div class="rounded-circle bg-success text-white d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                        <i class="fas fa-check fa-lg"></i>
                                    </div>
                                </div>
                                <h6>Google Registration</h6>
                                <small class="text-success">Completed</small>
                            </div>
                            <div class="col-md-4 text-center">
                                <div class="mb-3">
                                    <div class="rounded-circle {{ $athlete->aadhaar_status === 'verified' ? 'bg-success text-white' : ($athlete->aadhaar_status === 'pending' ? 'bg-warning text-dark' : 'bg-danger text-white') }} d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                        @if($athlete->aadhaar_status === 'verified')
                                            <i class="fas fa-check fa-lg"></i>
                                        @elseif($athlete->aadhaar_status === 'pending')
                                            <i class="fas fa-clock fa-lg"></i>
                                        @else
                                            <i class="fas fa-times fa-lg"></i>
                                        @endif
                                    </div>
                                </div>
                                <h6>KYC Verification</h6>
                                <small class="text-{{ $athlete->aadhaar_status === 'verified' ? 'success' : ($athlete->aadhaar_status === 'pending' ? 'warning' : 'danger') }}">
                                    {{ ucfirst(str_replace('_', ' ', $athlete->aadhaar_status)) }}
                                </small>
                            </div>
                            <div class="col-md-4 text-center">
                                <div class="mb-3">
                                    <div class="rounded-circle {{ $athlete->is_approved ? 'bg-success text-white' : 'bg-secondary text-white' }} d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                        @if($athlete->is_approved)
                                            <i class="fas fa-check fa-lg"></i>
                                        @else
                                            <i class="fas fa-hourglass-half fa-lg"></i>
                                        @endif
                                    </div>
                                </div>
                                <h6>Admin Approval</h6>
                                <small class="text-{{ $athlete->is_approved ? 'success' : 'secondary' }}">
                                    {{ $athlete->is_approved ? 'Approved' : 'Pending' }}
                                </small>
                            </div>
                        </div>

                        <!-- Current Status -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5><i class="fas fa-info-circle me-2"></i>Current Status</h5>
                            </div>
                            <div class="card-body">
                                @if($athlete->aadhaar_status === 'pending')
                                    <div class="alert alert-warning">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        <strong>KYC Verification Required</strong><br>
                                        Please complete your Aadhaar verification to proceed with your registration.
                                    </div>
                                @elseif($athlete->aadhaar_status === 'otp_generated')
                                    <div class="alert alert-info">
                                        <i class="fas fa-mobile-alt me-2"></i>
                                        <strong>OTP Verification Pending</strong><br>
                                        Please check your mobile and enter the OTP to complete verification.
                                    </div>
                                @elseif($athlete->aadhaar_status === 'verified' && !$athlete->is_approved)
                                    <div class="alert alert-success">
                                        <i class="fas fa-check-circle me-2"></i>
                                        <strong>KYC Completed - Awaiting Approval</strong><br>
                                        Your identity verification is complete. Our admin team will review and approve your account shortly.
                                        
                                        @if($athlete->submitted_for_approval_at)
                                            <div class="mt-3 p-3 bg-light rounded">
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <strong>Approval Deadline:</strong>
                                                    <span id="countdown-timer" class="badge bg-warning text-dark fs-6">Loading...</span>
                                                </div>
                                                <div class="progress" style="height: 8px;">
                                                    <div id="countdown-progress" class="progress-bar bg-warning" style="width: 0%"></div>
                                                </div>
                                                <small class="text-muted mt-1 d-block">Submitted: {{ $athlete->submitted_for_approval_at->setTimezone('Asia/Kolkata')->format('d M Y, h:i A') }} IST</small>
                                                <small class="text-muted mt-1 d-block">Deadline: {{ $athlete->submitted_for_approval_at->setTimezone('Asia/Kolkata')->addMinutes(15)->format('d M Y, h:i A') }} IST</small>
                                                <div class="mt-2">
                                                    <small class="text-info d-block">Current IST: <span id="current-time-status">Loading...</span></small>
                                                </div>
                                                <div id="reminder-message" class="mt-2" style="display: none;">
                                                    <div class="alert alert-info alert-sm mb-0">
                                                        <i class="fas fa-envelope me-1"></i>
                                                        <small>Reminder sent to administrators. You will be notified once approved.</small>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @elseif($athlete->aadhaar_status === 'verified' && $athlete->is_approved)
                                    <div class="alert alert-success">
                                        <i class="fas fa-thumbs-up me-2"></i>
                                        <strong>Account Fully Activated</strong><br>
                                        Congratulations! Your account is verified and approved. You can now access all features.
                                    </div>
                                @elseif($athlete->aadhaar_status === 'failed')
                                    <div class="alert alert-danger">
                                        <i class="fas fa-times-circle me-2"></i>
                                        <strong>Registration Auto-Rejected</strong><br>
                                        Your application has been auto-rejected due to no admin response within the required timeframe. You can start a new registration.
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Account Details -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5><i class="fas fa-user me-2"></i>Account Details</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><strong>Name:</strong> {{ $athlete->full_name ?: $athlete->name }}</p>
                                        <p><strong>Email:</strong> {{ $athlete->email }}</p>
                                        <p><strong>Registration Date:</strong> {{ $athlete->created_at->format('M d, Y') }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>KYC Status:</strong> 
                                            <span class="badge bg-{{ $athlete->aadhaar_status === 'verified' ? 'success' : ($athlete->aadhaar_status === 'pending' ? 'warning' : 'danger') }}">
                                                {{ ucfirst(str_replace('_', ' ', $athlete->aadhaar_status)) }}
                                            </span>
                                        </p>
                                        <p><strong>Account Status:</strong> 
                                            <span class="badge bg-{{ $athlete->is_approved ? 'success' : 'secondary' }}">
                                                {{ $athlete->is_approved ? 'Approved' : 'Pending Approval' }}
                                            </span>
                                        </p>
                                        @if($athlete->aadhaar_number)
                                            <p><strong>Aadhaar:</strong> {{ substr($athlete->aadhaar_number, 0, 4) }}****{{ substr($athlete->aadhaar_number, -4) }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="text-center">
                            <div class="d-grid gap-2 d-md-block">
                                @if($athlete->aadhaar_status !== 'verified')
                                    <a href="{{ route('aadhaar.form') }}" class="btn btn-primary">
                                        <i class="fas fa-id-card me-2"></i>Complete KYC
                                    </a>
                                @endif
                                
                                @if($athlete->is_approved && $athlete->aadhaar_status === 'verified')
                                    <a href="{{ route('dashboard') }}" class="btn btn-success">
                                        <i class="fas fa-tachometer-alt me-2"></i>Go to Dashboard
                                    </a>
                                @endif
                                
                                <a href="{{ route('kyc.guide') }}" class="btn btn-outline-info">
                                    <i class="fas fa-question-circle me-2"></i>KYC Guide
                                </a>
                                
                                <a href="{{ route('welcome') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-home me-2"></i>Home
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

@if($athlete->submitted_for_approval_at && !$athlete->is_approved && !$athlete->is_rejected)
@section('scripts')
<script>
const submittedAt = new Date('{{ $athlete->submitted_for_approval_at->setTimezone("Asia/Kolkata")->toISOString() }}');
const firstDeadline = new Date(submittedAt.getTime() + (10 * 60 * 1000)); // 10 minutes for first reminder
const secondDeadline = new Date(submittedAt.getTime() + (15 * 60 * 1000)); // 15 minutes for auto-rejection
let firstReminderSent = {{ $athlete->first_reminder_sent_at ? 'true' : 'false' }};
let secondReminderSent = {{ $athlete->second_reminder_sent_at ? 'true' : 'false' }};

function updateCountdown() {
    const now = new Date();
    const timeToFirst = firstDeadline - now;
    const timeToSecond = secondDeadline - now;
    const totalTime = 15 * 60 * 1000; // 15 minutes total
    
    // Update current IST time
    const currentTimeElement = document.getElementById('current-time-status');
    if (currentTimeElement) {
        const istTime = new Date().toLocaleString('en-IN', {
            timeZone: 'Asia/Kolkata',
            day: '2-digit',
            month: 'short',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: true
        });
        currentTimeElement.textContent = istTime + ' IST';
    }
    
    // Check for auto-rejection (second deadline)
    if (timeToSecond <= 0 && !secondReminderSent) {
        sendReminder(); // This will auto-reject
        secondReminderSent = true;
        setTimeout(() => location.reload(), 2000);
        return;
    }
    
    // Check for first reminder
    if (timeToFirst <= 0 && !firstReminderSent) {
        sendReminder();
        firstReminderSent = true;
    }
    
    // Display countdown
    let timeLeft;
    if (timeToFirst > 0) {
        timeLeft = timeToFirst;
    } else {
        timeLeft = timeToSecond;
    }
    
    if (timeLeft <= 0) {
        document.getElementById('countdown-timer').textContent = 'Processing...';
        document.getElementById('countdown-timer').className = 'badge bg-danger fs-6';
        document.getElementById('countdown-progress').style.width = '100%';
        document.getElementById('countdown-progress').className = 'progress-bar bg-danger';
        return;
    }
    
    const minutes = Math.floor(timeLeft / (1000 * 60));
    const seconds = Math.floor((timeLeft % (1000 * 60)) / 1000);
    
    const timeString = `${minutes}m ${seconds}s`;
    document.getElementById('countdown-timer').textContent = timeString;
    
    // Update progress bar
    const elapsed = totalTime - timeToSecond;
    const progress = (elapsed / totalTime) * 100;
    document.getElementById('countdown-progress').style.width = Math.max(0, progress) + '%';
    
    // Change color based on phase
    if (timeToFirst <= 0) { // Second phase - approaching auto-rejection
        document.getElementById('countdown-timer').className = 'badge bg-danger fs-6';
        document.getElementById('countdown-progress').className = 'progress-bar bg-danger';
    } else if (timeToFirst <= 2 * 60 * 1000) { // Less than 2 minutes to first reminder
        document.getElementById('countdown-timer').className = 'badge bg-warning text-dark fs-6';
        document.getElementById('countdown-progress').className = 'progress-bar bg-warning';
    }
}

function sendReminder() {
    fetch('/send-approval-reminder', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const reminderMsg = document.getElementById('reminder-message');
            if (reminderMsg) {
                reminderMsg.innerHTML = '<div class="alert alert-info alert-sm mb-0"><i class="fas fa-envelope me-1"></i><small>' + data.message + '</small></div>';
                reminderMsg.style.display = 'block';
            }
        }
    })
    .catch(error => console.error('Error:', error));
}

// Update countdown every second
setInterval(updateCountdown, 1000);
updateCountdown(); // Initial call

// Real-time status checking for status page
let statusPageInterval;

function startStatusPageChecking() {
    statusPageInterval = setInterval(checkStatusPageUpdate, 10000);
}

function checkStatusPageUpdate() {
    fetch('/check-registration-status', {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const athlete = data.athlete;
            
            if (athlete.is_approved || athlete.is_rejected || athlete.aadhaar_status === 'failed' || athlete.second_reminder_sent_at) {
                // Status changed, reload page to show updated content
                location.reload();
            }
        } else if (data.redirect) {
            window.location.href = data.redirect;
        }
    })
    .catch(error => console.error('Status check error:', error));
}

// Start status checking
startStatusPageChecking();

// Stop when leaving page
window.addEventListener('beforeunload', function() {
    if (statusPageInterval) {
        clearInterval(statusPageInterval);
    }
});

</script>
@endsection
@endif