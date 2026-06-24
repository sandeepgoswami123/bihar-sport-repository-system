<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} - Federation Admin Panel</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            --sidebar-width: 280px;
            --header-height: 70px;
            --primary-gradient: linear-gradient(135deg, #20c997 0%, #17a2b8 100%);
            --sidebar-bg: #155724;
            --sidebar-hover: #1e7e34;
            
            /* Light mode colors */
            --bg-color: #f8f9fa;
            --card-bg: #ffffff;
            --text-color: #212529;
            --text-muted: #6c757d;
            --border-color: #dee2e6;
            --header-bg: #ffffff;
            --header-shadow: rgba(0,0,0,0.1);
        }
        
        /* Dark mode colors */
        [data-theme="dark"] {
            --bg-color: #1a1a1a;
            --card-bg: #2d2d2d;
            --text-color: #ffffff;
            --text-muted: #adb5bd;
            --border-color: #495057;
            --header-bg: #2d2d2d;
            --header-shadow: rgba(0,0,0,0.3);
            --sidebar-bg: #0d4d2b;
            --sidebar-hover: #155724;
        }
        
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            z-index: 1000;
            display: flex;
            flex-direction: column;
        }
        
        .sidebar-brand {
            padding: 1.5rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            background: rgba(0,0,0,0.1);
        }
        
        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            padding: 1rem 0;
        }
        
        .nav-section {
            margin-bottom: 0.5rem;
        }
        
        .nav-section-title {
            color: rgba(255,255,255,0.5);
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 0.5rem 1rem;
            margin-bottom: 0.25rem;
        }
        
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 0.6rem 1rem;
            margin: 0.05rem 0.5rem;
            border-radius: 6px;
            transition: all 0.3s ease;
            font-weight: 500;
            position: relative;
            font-size: 0.9rem;
        }
        
        .sidebar .nav-link:hover {
            color: white;
            background: var(--sidebar-hover);
            transform: translateX(4px);
        }
        
        .sidebar .nav-link.active {
            color: white;
            background: var(--primary-gradient);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }
        
        .sidebar .nav-link i {
            width: 18px;
            text-align: left;
            margin-right: 8px;
            flex-shrink: 0;
        }
        
        /* Header Styles */
        .main-header {
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            height: var(--header-height);
            background: var(--header-bg);
            box-shadow: 0 2px 10px var(--header-shadow);
            z-index: 999;
            display: flex;
            align-items: center;
            padding: 0 2rem;
            transition: all 0.3s ease;
        }
        
        .header-left {
            display: flex;
            align-items: center;
        }
        
        .header-right {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .user-avatar {
            width: 35px;
            height: 35px;
            background: var(--primary-gradient);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }
        
        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            margin-top: var(--header-height);
            min-height: calc(100vh - var(--header-height) - 60px);
            padding: 2rem 2rem 120px;
            background: var(--bg-color);
            color: var(--text-color);
            transition: all 0.3s ease;
        }
        
        /* Cards */
        .card {
            border: 1px solid var(--border-color);
            box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075);
            border-radius: 0.5rem;
            background: var(--card-bg);
            color: var(--text-color);
            transition: all 0.3s ease;
        }
        
        .card-header {
            background: var(--card-bg);
            border-bottom: 1px solid var(--border-color);
            font-weight: 600;
            color: var(--text-color);
        }
        
        /* Mobile Responsive */
        @media (max-width: 768px) {
            .sidebar {
                left: calc(-1 * var(--sidebar-width));
            }
            
            .sidebar.show {
                left: 0;
                box-shadow: 0 0 50px rgba(0,0,0,0.5);
            }
            
            .main-header {
                left: 0;
                padding: 0 1rem;
            }
            
            .main-content {
                margin-left: 0;
                padding: 1rem 1rem 120px;
            }
            
            .mobile-menu-btn {
                display: block !important;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="d-flex align-items-center">
                <img src="{{ asset('images/bssalogo73.png') }}" alt="Logo" style="width: 45px; height: 45px; object-fit: contain; margin-right: 12px;">
                <div>
                    <h5 class="text-white mb-0 fw-bold">Federation Admin</h5>
                    <small class="text-white-50">Bihar State Sports Authority</small>
                </div>
            </div>
        </div>
        
        <div class="sidebar-nav">
            <div class="nav-section">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('federation-admin.dashboard') ? 'active' : '' }}" href="{{ route('federation-admin.dashboard') }}">
                            <i class="fas fa-tachometer-alt"></i>Dashboard
                        </a>
                    </li>
                </ul>
            </div>
            
            <div class="nav-section">
                <div class="nav-section-title">Federation Management</div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('federation-admin.profile*') ? 'active' : '' }}" href="{{ route('federation-admin.profile') }}">
                            <i class="fas fa-user-circle"></i>My Profile
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('federation-admin.categories*') ? 'active' : '' }}" href="{{ route('federation-admin.categories.create') }}">
                            <i class="fas fa-plus"></i>Add Category
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('federation-admin.tournaments*') ? 'active' : '' }}" href="{{ route('federation-admin.tournaments.create') }}">
                            <i class="fas fa-plus"></i>Add Tournament
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('federation-admin.proposals.create') ? 'active' : '' }}" href="{{ route('federation-admin.proposals.create') }}">
                            <i class="fas fa-plus"></i>Add Proposal
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('federation-admin.proposals.list') ? 'active' : '' }}" href="{{ route('federation-admin.proposals.list') }}">
                            <i class="fas fa-eye"></i>View Proposals
                        </a>
                    </li>
                </ul>
            </div>
            

        </div>
        
        <div class="sidebar-footer" style="flex-shrink: 0; padding: 1rem; border-top: 1px solid rgba(255,255,255,0.1); background: rgba(0,0,0,0.1); margin-top: auto;">
            <div class="d-flex align-items-center mb-2">
                <div class="user-avatar me-2">
                    {{ strtoupper(substr(\App\Services\AuthService::user()->name ?? 'F', 0, 1)) }}
                </div>
                <div class="flex-grow-1">
                    <div class="text-white fw-bold small">{{ \App\Services\AuthService::user()->name ?? 'Federation Admin' }}</div>
                    <div class="text-white-50" style="font-size: 0.7rem;">Federation Admin</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm w-100">
                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                </button>
            </form>
        </div>
    </nav>
    
    <!-- Header -->
    <header class="main-header">
        <div class="header-left">
            <button class="btn btn-link d-md-none mobile-menu-btn" onclick="toggleSidebar()" style="display: none;">
                <i class="fas fa-bars"></i>
            </button>
            <h4 class="mb-0" style="color: var(--text-color);">Federation Admin Panel</h4>
        </div>
        
        <div class="header-right">
            <div class="dropdown">
                <button class="btn btn-link dropdown-toggle d-flex align-items-center" type="button" data-bs-toggle="dropdown" style="color: var(--text-color); text-decoration: none;">
                    <div class="user-avatar me-2">
                        {{ strtoupper(substr(\App\Services\AuthService::user()->name ?? 'F', 0, 1)) }}
                    </div>
                    <div class="d-none d-md-block text-start">
                        <div class="fw-bold" style="font-size: 0.9rem; line-height: 1.2;">{{ \App\Services\AuthService::user()->name ?? 'Federation Admin' }}</div>
                        <div class="text-muted" style="font-size: 0.75rem; line-height: 1;">{{ \App\Services\AuthService::user()->name ?? 'Federation Admin' }}</div>
                    </div>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                   
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="{{ route('federation-admin.profile') }}"><i class="fas fa-user me-2"></i>Profile</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </header>
    
    <!-- Main Content -->
    <main class="main-content">
        @include('components.universal-toast')
        @yield('content')
    </main>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
        }
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const isClickInsideSidebar = sidebar.contains(event.target);
            const isMenuButton = event.target.closest('.mobile-menu-btn');
            
            if (!isClickInsideSidebar && !isMenuButton && window.innerWidth <= 768) {
                sidebar.classList.remove('show');
            }
        });
        
        // Session keep-alive mechanism
        function keepSessionAlive() {
            fetch('/federation-admin/keep-alive', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            }).catch(error => {
                console.log('Session keep-alive failed:', error);
            });
        }
        
        // Keep session alive every 10 minutes
        setInterval(keepSessionAlive, 600000);
        
        // Also keep alive on user activity
        let activityTimer;
        function resetActivityTimer() {
            clearTimeout(activityTimer);
            activityTimer = setTimeout(keepSessionAlive, 300000); // 5 minutes after activity
        }
        
        ['mousedown', 'mousemove', 'keypress', 'scroll', 'touchstart', 'click'].forEach(event => {
            document.addEventListener(event, resetActivityTimer, true);
        });
    </script>
    
    @yield('scripts')
</body>
</html>