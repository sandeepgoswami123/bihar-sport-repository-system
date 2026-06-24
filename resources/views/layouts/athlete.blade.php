<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} - Athlete Portal</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            --sidebar-width: 280px;
            --header-height: 70px;
            --primary-gradient: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
            --sidebar-bg: #2c3e50;
            --sidebar-hover: #34495e;
            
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
            --sidebar-bg: #1a1a1a;
            --sidebar-hover: #333333;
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
        
        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 0.5rem 0;
        }
        
        .sidebar::-webkit-scrollbar,
        .sidebar-nav::-webkit-scrollbar {
            width: 6px;
        }
        
        .sidebar::-webkit-scrollbar-track,
        .sidebar-nav::-webkit-scrollbar-track {
            background: rgba(255,255,255,0.1);
        }
        
        .sidebar::-webkit-scrollbar-thumb,
        .sidebar-nav::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.3);
            border-radius: 3px;
        }
        
        .sidebar::-webkit-scrollbar-thumb:hover,
        .sidebar-nav::-webkit-scrollbar-thumb:hover {
            background: rgba(255,255,255,0.5);
        }
        
        .sidebar-brand {
            padding: 1.5rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            background: rgba(0,0,0,0.1);
        }
        
        .sidebar-brand .brand-icon {
            width: 45px;
            height: 45px;
            background: var(--primary-gradient);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
        }
        
        .sidebar-nav {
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
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
        }
        
        .sidebar .nav-link i {
            width: 20px;
            text-align: center;
            margin-right: 12px;
        }
        
        .sidebar-footer {
            flex-shrink: 0;
            padding: 1rem;
            border-top: 1px solid rgba(255,255,255,0.1);
            background: rgba(0,0,0,0.1);
            margin-top: auto;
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
        
        .breadcrumb-nav {
            background: none;
            padding: 0;
            margin: 0;
        }
        
        .breadcrumb-nav .breadcrumb-item {
            color: var(--text-muted);
        }
        
        .breadcrumb-nav .breadcrumb-item.active {
            color: var(--text-color);
            font-weight: 600;
        }
        
        .breadcrumb-nav .breadcrumb-item a {
            color: var(--text-muted);
            text-decoration: none;
        }
        
        .breadcrumb-nav .breadcrumb-item a:hover {
            color: var(--text-color);
        }
        
        .user-dropdown .dropdown-toggle {
            border: none;
            background: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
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
        
        /* Footer */
        .main-footer {
            position: fixed;
            bottom: 0;
            left: var(--sidebar-width);
            right: 0;
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            padding: 1rem 2rem;
            z-index: 998;
            border-top: 3px solid var(--primary-gradient);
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
        
        /* Stats Cards */
        .stats-card {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            color: var(--text-color);
            border: 1px solid var(--border-color);
        }
        
        .stats-card:hover {
            transform: translateY(-2px);
        }
        
        .stats-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        
        /* Profile Avatar */
        .profile-avatar {
            width: 120px;
            height: 120px;
            background: var(--primary-gradient);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: white;
            font-weight: bold;
            margin: 0 auto 1rem;
            box-shadow: 0 10px 30px rgba(255, 107, 107, 0.3);
        }
        
        /* Dropdown Fixes */
        .dropdown-menu {
            z-index: 1060;
            border: 1px solid var(--border-color);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            border-radius: 8px;
            background: var(--card-bg);
        }
        
        .dropdown-item {
            padding: 0.5rem 1rem;
            transition: background-color 0.2s ease;
            color: var(--text-color);
        }
        
        .dropdown-item:hover {
            background-color: var(--bg-color);
            color: var(--text-color);
        }
        
        /* Dark Mode Toggle */
        #darkModeToggle {
            border: 1px solid var(--border-color);
            color: var(--text-color);
            background: var(--card-bg);
            transition: all 0.3s ease;
        }
        
        #darkModeToggle:hover {
            background: var(--bg-color);
            border-color: var(--text-muted);
        }
        
        /* Form Controls Dark Mode */
        [data-theme="dark"] .form-control,
        [data-theme="dark"] .form-select {
            background-color: var(--card-bg);
            border-color: var(--border-color);
            color: var(--text-color);
        }
        
        [data-theme="dark"] .form-control:focus,
        [data-theme="dark"] .form-select:focus {
            background-color: var(--card-bg);
            border-color: #86b7fe;
            color: var(--text-color);
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }
        
        /* Mobile Responsive */
        @media (max-width: 768px) {
            .sidebar {
                left: calc(-1 * var(--sidebar-width));
                max-height: 100vh;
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
                margin-top: var(--header-height);
                min-height: calc(100vh - var(--header-height));
            }
            
            .mobile-menu-btn {
                display: block !important;
            }
            
            .breadcrumb-nav {
                display: none;
            }
            
            .main-footer {
                left: 0;
                padding: 0.75rem 1rem;
            }
            
            .main-content {
                padding: 1rem 1rem 120px;
            }
        }
        
        /* Text color utilities for dark mode */
        .text-muted {
            color: var(--text-muted) !important;
        }
        
        [data-theme="dark"] .text-gray-800,
        [data-theme="dark"] .text-dark {
            color: var(--text-color) !important;
        }
        
        [data-theme="dark"] .text-gray-300,
        [data-theme="dark"] .text-gray-400,
        [data-theme="dark"] .text-gray-500 {
            color: var(--text-muted) !important;
        }
        
        /* Comprehensive dark mode fixes */
        [data-theme="dark"] .table {
            --bs-table-bg: transparent;
            --bs-table-striped-bg: rgba(255, 255, 255, 0.05);
            --bs-table-striped-color: var(--text-color);
            --bs-table-active-bg: rgba(255, 255, 255, 0.1);
            --bs-table-active-color: var(--text-color);
            --bs-table-hover-bg: rgba(255, 255, 255, 0.075);
            --bs-table-hover-color: var(--text-color);
            color: var(--text-color);
            border-color: var(--border-color);
        }
        
        [data-theme="dark"] .table > :not(caption) > * > * {
            border-bottom-color: var(--border-color);
            color: var(--text-color);
        }
        
        [data-theme="dark"] .table th,
        [data-theme="dark"] .table td {
            color: var(--text-color);
            border-color: var(--border-color);
        }
        
        [data-theme="dark"] h1, [data-theme="dark"] h2, [data-theme="dark"] h3, 
        [data-theme="dark"] h4, [data-theme="dark"] h5, [data-theme="dark"] h6 {
            color: var(--text-color) !important;
        }
        
        [data-theme="dark"] p {
            color: var(--text-color);
        }
        
        [data-theme="dark"] span {
            color: var(--text-color);
        }
        
        [data-theme="dark"] div {
            color: var(--text-color);
        }
        
        [data-theme="dark"] strong {
            color: var(--text-color);
        }
        
        [data-theme="dark"] .fw-bold,
        [data-theme="dark"] .font-weight-bold {
            color: var(--text-color) !important;
        }
        
        [data-theme="dark"] .small,
        [data-theme="dark"] small {
            color: var(--text-muted);
        }
        
        [data-theme="dark"] .badge {
            color: #fff;
        }
        
        [data-theme="dark"] .alert {
            background-color: var(--card-bg);
            border-color: var(--border-color);
            color: var(--text-color);
        }
        
        [data-theme="dark"] .btn-outline-secondary {
            color: var(--text-color) !important;
            border-color: var(--border-color) !important;
        }
        
        [data-theme="dark"] .btn-outline-secondary:hover {
            background-color: var(--border-color) !important;
            color: var(--text-color) !important;
        }
        
        /* Profile and status styling */
        .profile-status {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
            margin-bottom: 1.5rem;
        }
        
        .profile-status h6 {
            color: white !important;
            margin-bottom: 0.5rem;
        }
        
        .profile-status p {
            color: rgba(255, 255, 255, 0.9) !important;
            margin: 0;
        }
        
        .athlete-id-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        
        [data-theme="dark"] .athlete-id-card {
            background: var(--card-bg);
            border-color: var(--border-color);
        }
        
        .status-verified {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%) !important;
            color: white !important;
            border-radius: 12px !important;
            padding: 1rem 1.5rem !important;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3) !important;
        }
        
        .status-verified * {
            color: white !important;
        }
        
        .status-pending {
            background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%) !important;
            color: white !important;
            border-radius: 12px !important;
            padding: 1rem 1.5rem !important;
            box-shadow: 0 4px 15px rgba(255, 193, 7, 0.3) !important;
        }
        
        .status-pending * {
            color: white !important;
        }
        
        .status-rejected {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%) !important;
            color: white !important;
            border-radius: 12px !important;
            padding: 1rem 1.5rem !important;
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3) !important;
        }
        
        .status-rejected * {
            color: white !important;
        }
        
        /* Additional comprehensive dark mode styles */
        [data-theme="dark"] .form-control-plaintext {
            color: var(--text-color) !important;
        }
        
        [data-theme="dark"] .list-group-item {
            background-color: var(--card-bg);
            border-color: var(--border-color);
            color: var(--text-color);
        }
        
        [data-theme="dark"] hr {
            border-color: var(--border-color);
            opacity: 0.5;
        }
        
        [data-theme="dark"] .border {
            border-color: var(--border-color) !important;
        }
        
        [data-theme="dark"] .text-danger {
            color: #dc3545 !important;
        }
        
        [data-theme="dark"] .text-success {
            color: #198754 !important;
        }
        
        [data-theme="dark"] .text-warning {
            color: #ffc107 !important;
        }
        
        [data-theme="dark"] .text-info {
            color: #0dcaf0 !important;
        }
        
        [data-theme="dark"] .text-primary {
            color: #0d6efd !important;
        }
        
        /* Profile page specific dark mode fixes */
        [data-theme="dark"] .bg-light {
            background-color: rgba(255, 255, 255, 0.05) !important;
            border: 1px solid var(--border-color) !important;
        }
        
        [data-theme="dark"] .profile-avatar {
            background: var(--primary-gradient) !important;
            color: white !important;
            box-shadow: 0 10px 30px rgba(255, 107, 107, 0.4) !important;
        }
        
        [data-theme="dark"] .form-label {
            color: var(--text-color) !important;
        }
        
        [data-theme="dark"] .fw-semibold {
            color: var(--text-color) !important;
        }
        
        [data-theme="dark"] .form-control[readonly] {
            background-color: rgba(255, 255, 255, 0.05) !important;
            border-color: var(--border-color) !important;
            color: var(--text-muted) !important;
        }
        
        [data-theme="dark"] .form-select {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23ffffff' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m1 6 7 7 7-7'/%3e%3c/svg%3e") !important;
        }
        
        [data-theme="dark"] .invalid-feedback {
            color: #dc3545 !important;
        }
        
        [data-theme="dark"] .valid-feedback {
            color: #198754 !important;
        }
        
        [data-theme="dark"] .form-control.is-invalid,
        [data-theme="dark"] .form-select.is-invalid {
            border-color: #dc3545 !important;
        }
        
        [data-theme="dark"] .form-control.is-valid,
        [data-theme="dark"] .form-select.is-valid {
            border-color: #198754 !important;
        }
        
        [data-theme="dark"] .alert-info {
            background-color: rgba(13, 202, 240, 0.1) !important;
            border-color: rgba(13, 202, 240, 0.2) !important;
            color: var(--text-color) !important;
        }
        
        [data-theme="dark"] .alert-success {
            background-color: rgba(25, 135, 84, 0.1) !important;
            border-color: rgba(25, 135, 84, 0.2) !important;
            color: var(--text-color) !important;
        }
        
        [data-theme="dark"] .alert-warning {
            background-color: rgba(255, 193, 7, 0.1) !important;
            border-color: rgba(255, 193, 7, 0.2) !important;
            color: var(--text-color) !important;
        }
        
        [data-theme="dark"] .alert-danger {
            background-color: rgba(220, 53, 69, 0.1) !important;
            border-color: rgba(220, 53, 69, 0.2) !important;
            color: var(--text-color) !important;
        }
        
        /* Icon colors in dark mode */
        [data-theme="dark"] .text-success {
            color: #198754 !important;
        }
        
        [data-theme="dark"] .text-primary {
            color: #0d6efd !important;
        }
        
        [data-theme="dark"] .text-info {
            color: #0dcaf0 !important;
        }
        
        [data-theme="dark"] .text-warning {
            color: #ffc107 !important;
        }
        
        [data-theme="dark"] .text-danger {
            color: #dc3545 !important;
        }
        
        /* Ensure all text in cards is visible */
        [data-theme="dark"] .card-body * {
            color: var(--text-color);
        }
        
        [data-theme="dark"] .card-header * {
            color: var(--text-color);
        }
        
        /* Override specific text colors that should remain colored */
        [data-theme="dark"] .text-success,
        [data-theme="dark"] .text-primary,
        [data-theme="dark"] .text-info,
        [data-theme="dark"] .text-warning,
        [data-theme="dark"] .text-danger {
            color: inherit !important;
        }
        
        /* Specific overrides for colored text that should stay colored */
        [data-theme="dark"] .fw-bold.text-primary {
            color: #0d6efd !important;
        }
        
        [data-theme="dark"] .fw-bold.text-success {
            color: #198754 !important;
        }
        
        [data-theme="dark"] .fw-bold.text-info {
            color: #0dcaf0 !important;
        }
        
        [data-theme="dark"] .fw-bold.text-warning {
            color: #ffc107 !important;
        }
        
        [data-theme="dark"] .fw-bold.text-danger {
            color: #dc3545 !important;
        }
        
        /* Placeholder text visibility in dark mode */
        [data-theme="dark"] .form-control::placeholder,
        [data-theme="dark"] .form-select::placeholder,
        [data-theme="dark"] textarea::placeholder {
            color: var(--text-muted) !important;
            opacity: 0.8;
        }
        
        [data-theme="dark"] input::placeholder {
            color: var(--text-muted) !important;
            opacity: 0.8;
        }
        
        /* Dropdown menu dark mode fixes */
        [data-theme="dark"] .dropdown-toggle {
            color: var(--text-color) !important;
            border-color: var(--border-color) !important;
        }
        
        [data-theme="dark"] .dropdown-toggle:focus {
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }
        
        [data-theme="dark"] .dropdown-menu {
            background-color: var(--card-bg) !important;
            border-color: var(--border-color) !important;
        }
        
        [data-theme="dark"] .dropdown-item {
            color: var(--text-color) !important;
        }
        
        [data-theme="dark"] .dropdown-item:hover,
        [data-theme="dark"] .dropdown-item:focus {
            background-color: var(--bg-color) !important;
            color: var(--text-color) !important;
        }
        
        [data-theme="dark"] .dropdown-divider {
            border-color: var(--border-color) !important;
        }
    </style>
    @yield('styles')
</head>
<body>
    <!-- Sidebar -->
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="d-flex align-items-center">
                <div class="brand-icon" style="background: white; padding: 5px;">
                    <img src="{{ asset('images/bssalogo73.png') }}" alt="BSSA Logo" style="width: 100%; height: 100%; object-fit: contain;" onerror="this.onerror=null; this.parentElement.innerHTML='<i class=\'fas fa-shield-alt text-white\'></i>'; this.parentElement.style.background=\'var(--primary-gradient)\';">
                </div>
                <div>
                    <h5 class="text-white mb-0 fw-bold">Bihar Sports</h5>
                    <small class="text-white-50">Athlete Portal</small>
                </div>
            </div>
        </div>
        
        <div class="sidebar-nav">
            <div class="nav-section">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('athlete.dashboard') ? 'active' : '' }}" href="{{ route('athlete.dashboard') }}">
                            <i class="fas fa-tachometer-alt"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('athlete.profile') ? 'active' : '' }}" href="{{ route('athlete.profile') }}">
                            <i class="fas fa-user-circle"></i>My Profile
                        </a>
                    </li>
                </ul>
            </div>
            
            <div class="nav-section">
                <div class="nav-section-title">Activities</div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="fas fa-trophy"></i>Competitions
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="fas fa-certificate"></i>Certificates
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="fas fa-calendar"></i>Events
                        </a>
                    </li>
                </ul>
            </div>
            
            <div class="nav-section">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="fas fa-cog"></i>Settings
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        
        <div class="sidebar-footer">
            <div class="d-flex align-items-center mb-2">
                @if(Auth::user()->hasPhoto())
                    <img src="{{ Auth::user()->photo_url }}" alt="{{ Auth::user()->name }}" class="user-avatar me-2" style="object-fit: cover;">
                @else
                    <div class="user-avatar me-2">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                @endif
                <div class="flex-grow-1">
                    <div class="text-white fw-bold small">{{ Auth::user()->name }}</div>
                    <div class="text-white-50" style="font-size: 0.7rem;">{{ ucfirst(Auth::user()->role) }}</div>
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
            <nav class="breadcrumb-nav">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('athlete.dashboard') }}">Athlete</a></li>
                    @if(request()->routeIs('athlete.profile'))
                        <li class="breadcrumb-item active">My Profile</li>
                    @else
                        <li class="breadcrumb-item active">Dashboard</li>
                    @endif
                </ol>
            </nav>
        </div>
        
        <div class="header-right">
            <!-- Dark Mode Toggle -->
            <button class="btn btn-outline-secondary btn-sm me-2" id="darkModeToggle" title="Toggle Dark Mode">
                <i class="fas fa-moon" id="darkModeIcon"></i>
            </button>
            
            <div class="dropdown user-dropdown">
                <button class="dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    @if(Auth::user()->hasPhoto())
                        <img src="{{ Auth::user()->photo_url }}" alt="{{ Auth::user()->name }}" class="user-avatar" style="object-fit: cover;">
                    @else
                        <div class="user-avatar">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                    @endif
                    <div class="d-none d-md-block">
                        <div class="fw-bold">{{ Auth::user()->name }}</div>
                        <small class="text-muted">{{ ucfirst(Auth::user()->role) }}</small>
                    </div>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="{{ route('athlete.profile') }}"><i class="fas fa-user me-2"></i>Profile</a></li>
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
        
    <!-- Footer -->
    <footer class="main-footer">
        <div class="container-fluid">
            <div class="row align-items-center justify-content-center">
                <div class="col-auto">
                    <div class="d-flex align-items-center justify-content-center">
                        <div class="brand-icon me-2" style="width: 30px; height: 30px; background: white; border-radius: 6px; display: flex; align-items: center; justify-content: center; padding: 3px;">
                            <img src="{{ asset('images/bssalogo73.png') }}" alt="BSSA Logo" style="width: 100%; height: 100%; object-fit: contain;" onerror="this.onerror=null; this.parentElement.innerHTML='<i class=\'fas fa-shield-alt text-white\'></i>'; this.parentElement.style.background=\'var(--primary-gradient)\';">
                        </div>
                        <div class="text-center">
                            <span class="text-white fw-bold">Bihar Sports</span>
                            <span class="text-white-50 ms-2">© {{ date('Y') }} All rights reserved.</span>
                            <span class="text-white-50 ms-2">•</span>
                            <span class="text-white-50 ms-1">Powered by Laravel</span>
                            <span class="text-white-50 ms-1">•</span>
                            <span class="text-white-50 ms-1">SSL Secured</span>
                            <span class="text-white-50 ms-1">•</span>
                            <span class="text-white-50 ms-1">v1.0</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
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
        
        // Auto-close sidebar on window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                document.getElementById('sidebar').classList.remove('show');
            }
        });
        
        // Dark Mode Toggle Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const darkModeToggle = document.getElementById('darkModeToggle');
            const darkModeIcon = document.getElementById('darkModeIcon');
            const body = document.body;
            
            // Check for saved theme preference or default to light mode
            const savedTheme = localStorage.getItem('theme') || 'light';
            
            // Apply saved theme
            if (savedTheme === 'dark') {
                body.setAttribute('data-theme', 'dark');
                darkModeIcon.className = 'fas fa-sun';
                darkModeToggle.title = 'Switch to Light Mode';
            } else {
                body.setAttribute('data-theme', 'light');
                darkModeIcon.className = 'fas fa-moon';
                darkModeToggle.title = 'Switch to Dark Mode';
            }
            
            // Toggle dark mode
            darkModeToggle.addEventListener('click', function() {
                const currentTheme = body.getAttribute('data-theme');
                const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
                
                body.setAttribute('data-theme', newTheme);
                localStorage.setItem('theme', newTheme);
                
                if (newTheme === 'dark') {
                    darkModeIcon.className = 'fas fa-sun';
                    darkModeToggle.title = 'Switch to Light Mode';
                } else {
                    darkModeIcon.className = 'fas fa-moon';
                    darkModeToggle.title = 'Switch to Dark Mode';
                }
            });
        });
    </script>
    
    @yield('scripts')
</body>
</html>