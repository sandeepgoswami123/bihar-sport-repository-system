<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Academy Dashboard') - Bihar Sports Repository</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2653c3;
            --secondary-color: #1e40af;
            --sidebar-width: 250px;
        }
        
        body {
            background-color: #f8f9fa;
        }
        
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            z-index: 1000;
            overflow-y: auto;
        }
        
        .sidebar .logo {
            padding: 1.5rem;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 0.75rem 1.5rem;
            border-radius: 0;
            transition: all 0.3s ease;
        }
        
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: white;
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
        }
        
        .sidebar .nav-link i {
            width: 20px;
            margin-right: 10px;
        }
        
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }
        
        .top-navbar {
            background: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 1rem 2rem;
            margin-bottom: 2rem;
        }
        
        .content-wrapper {
            padding: 0 2rem 2rem;
        }
        
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            border: none;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <nav class="sidebar">
        <div class="logo">
            @if(Auth::guard('academy')->user()->logo)
                <img src="{{ asset('storage/' . Auth::guard('academy')->user()->logo) }}" 
                     alt="Academy Logo" class="rounded-circle mb-2" 
                     style="width: 80px; height: 80px; object-fit: cover; border: 3px solid rgba(255,255,255,0.3);">
            @else
                <i class="fas fa-graduation-cap fa-2x mb-2"></i>
            @endif
            <h5 class="mb-0">{{ Auth::guard('academy')->user()->name ?? 'Academy' }}</h5>
            <small class="text-light">{{ Auth::guard('academy')->user()->unique_id ?? '' }}</small>
        </div>
        
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('academy.dashboard') ? 'active' : '' }}" 
                   href="{{ route('academy.dashboard') }}">
                    <i class="fas fa-tachometer-alt"></i>
                    Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('academy.athletes*') ? 'active' : '' }}" 
                   href="{{ route('academy.athletes') }}">
                    <i class="fas fa-running"></i>
                    Athletes
                    <span class="badge bg-light text-dark float-end">{{ \App\Models\AcademyAthlete::where('academy_id', Auth::guard('academy')->id())->count() }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('academy.coaches*') ? 'active' : '' }}" 
                   href="{{ route('academy.coaches') }}">
                    <i class="fas fa-user-tie"></i>
                    Coaches
                    <span class="badge bg-light text-dark float-end">{{ \App\Models\AcademyCoach::where('academy_id', Auth::guard('academy')->id())->count() }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('academy.sports-scientists*') ? 'active' : '' }}" 
                   href="{{ route('academy.sports-scientists') }}">
                    <i class="fas fa-microscope"></i>
                    Sports Scientists
                    <span class="badge bg-light text-dark float-end">{{ \App\Models\AcademyScientist::where('academy_id', Auth::guard('academy')->id())->count() }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('academy.transfer-history') ? 'active' : '' }}" 
                   href="{{ route('academy.transfer-history') }}">
                    <i class="fas fa-exchange-alt"></i>
                    Transfer History
                </a>
            </li>
        </ul>
        
        <div class="mt-auto p-3">
            <form method="POST" action="{{ route('academy.logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm w-100">
                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                </button>
            </form>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <div class="top-navbar d-flex justify-content-between align-items-center">
            <div>
                <button class="btn btn-outline-primary d-md-none" type="button" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <h4 class="mb-0 d-none d-md-block">@yield('page-title', 'Dashboard')</h4>
            </div>
            <div class="d-flex align-items-center">
                <div class="dropdown">
                    <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle me-2"></i>
                        {{ Auth::guard('academy')->user()->name ?? 'Academy' }}
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('academy.profile') }}"><i class="fas fa-user me-2"></i>Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('academy.logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="content-wrapper">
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

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .toast-container .toast {
            animation: slideInRight 0.5s ease-out;
            border: none;
            border-radius: 15px;
        }
        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        .toast-fade-out {
            animation: slideOutRight 0.5s ease-in forwards;
        }
        @keyframes slideOutRight {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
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

        // Sidebar toggle for mobile
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('show');
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(e) {
            const sidebar = document.querySelector('.sidebar');
            const toggle = document.getElementById('sidebarToggle');
            
            if (window.innerWidth <= 768 && 
                !sidebar.contains(e.target) && 
                !toggle?.contains(e.target)) {
                sidebar.classList.remove('show');
            }
        });
    </script>
    @stack('scripts')
</body>
</html>