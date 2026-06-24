<!-- Universal Toast Notification -->
<div id="universalToast" class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999; display: none;">
    <div class="toast show" role="alert" id="toastElement">
        <div class="toast-body text-white p-4">
            <div class="d-flex align-items-center">
                <div class="me-3">
                    <i id="toastIcon" class="fa-2x"></i>
                </div>
                <div class="flex-grow-1">
                    <h6 class="mb-1 fw-bold" id="toastTitle"></h6>
                    <p class="mb-0 opacity-90" id="toastMessage"></p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.toast-container .toast {
    animation: slideInRight 0.5s ease-out;
    border: none;
    border-radius: 15px;
}

@keyframes slideInRight {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

.toast-fade-out {
    animation: slideOutRight 0.5s ease-in forwards;
}

@keyframes slideOutRight {
    from {
        transform: translateX(0);
        opacity: 1;
    }
    to {
        transform: translateX(100%);
        opacity: 0;
    }
}

.toast-success {
    background: linear-gradient(135deg, #28a745, #20c997) !important;
    box-shadow: 0 8px 32px rgba(40, 167, 69, 0.3);
}

.toast-error {
    background: linear-gradient(135deg, #dc3545, #c82333) !important;
    box-shadow: 0 8px 32px rgba(220, 53, 69, 0.3);
}

.toast-warning {
    background: linear-gradient(135deg, #ffc107, #fd7e14) !important;
    box-shadow: 0 8px 32px rgba(255, 193, 7, 0.3);
}

.toast-info {
    background: linear-gradient(135deg, #17a2b8, #138496) !important;
    box-shadow: 0 8px 32px rgba(23, 162, 184, 0.3);
}
</style>

<script>
function showToast(type, title, message, duration = 3000) {
    const toastContainer = document.getElementById('universalToast');
    const toastElement = document.getElementById('toastElement');
    const toastIcon = document.getElementById('toastIcon');
    const toastTitle = document.getElementById('toastTitle');
    const toastMessage = document.getElementById('toastMessage');
    
    toastElement.className = 'toast show';
    
    switch(type) {
        case 'success':
            toastElement.classList.add('toast-success');
            toastIcon.className = 'fas fa-check-circle fa-2x';
            break;
        case 'error':
            toastElement.classList.add('toast-error');
            toastIcon.className = 'fas fa-times-circle fa-2x';
            break;
        case 'warning':
            toastElement.classList.add('toast-warning');
            toastIcon.className = 'fas fa-exclamation-triangle fa-2x';
            break;
        case 'info':
            toastElement.classList.add('toast-info');
            toastIcon.className = 'fas fa-info-circle fa-2x';
            break;
    }
    
    toastTitle.textContent = title;
    toastMessage.textContent = message;
    toastContainer.style.display = 'block';
    
    setTimeout(() => {
        toastElement.classList.add('toast-fade-out');
        setTimeout(() => {
            toastContainer.style.display = 'none';
            toastElement.classList.remove('toast-fade-out');
        }, 500);
    }, duration);
}

document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    
    if (urlParams.get('login_success') === 'true') {
        showToast('success', '✅ Login Successful!', 'Welcome to your dashboard');
        window.history.replaceState({}, document.title, window.location.pathname);
    }
    
    if (urlParams.get('logout_success') === 'true') {
        showToast('info', '👋 Logged Out', 'You have been logged out successfully');
        window.history.replaceState({}, document.title, window.location.pathname);
    }
    
    if (urlParams.get('error')) {
        showToast('error', '❌ Error', decodeURIComponent(urlParams.get('error')));
        window.history.replaceState({}, document.title, window.location.pathname);
    }
    
    if (urlParams.get('success')) {
        showToast('success', '✅ Success', decodeURIComponent(urlParams.get('success')));
        window.history.replaceState({}, document.title, window.location.pathname);
    }
    
    if (urlParams.get('warning')) {
        showToast('warning', '⚠️ Warning', decodeURIComponent(urlParams.get('warning')));
        window.history.replaceState({}, document.title, window.location.pathname);
    }
    
    @if(session('success'))
        showToast('success', '✅ Success', '{{ session('success') }}');
    @endif
    
    @if(session('error'))
        showToast('error', '❌ Error', '{{ session('error') }}');
    @endif
    
    @if(session('warning'))
        showToast('warning', '⚠️ Warning', '{{ session('warning') }}');
    @endif
    
    @if(session('info'))
        showToast('info', 'ℹ️ Info', '{{ session('info') }}');
    @endif
});
</script>