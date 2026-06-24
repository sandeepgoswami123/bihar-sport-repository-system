<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} - Admin Panel</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Enhanced Government Styling -->
    <link href="{{ asset('css/gov-profile-enhanced.css') }}" rel="stylesheet">
    
    @stack('styles')
    
    <style>
        :root {
            --sidebar-width: 280px;
            --header-height: 70px;
            @if(\App\Services\AuthService::isStateAdmin())
                --primary-gradient: linear-gradient(135deg, #20c997 0%, #17a2b8 100%);
                --sidebar-bg: #155724;
                --sidebar-hover: #1e7e34;
            @else
                --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                --sidebar-bg: #2c3e50;
                --sidebar-hover: #34495e;
            @endif
            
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
            @if(\App\Services\AuthService::isStateAdmin())
                --sidebar-bg: #0d4d2b;
                --sidebar-hover: #155724;
            @else
                --sidebar-bg: #1a1a1a;
                --sidebar-hover: #333333;
            @endif
        }
        
        body { 
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif !important;
            font-size: 0.875rem;
            line-height: 1.6;
            font-weight: 400;
            letter-spacing: -0.01em;
        }
        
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
        
        /* Enhanced Typography for Sidebar */
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 0.6rem 1rem;
            margin: 0.05rem 0.5rem;
            border-radius: 6px;
            transition: all 0.3s ease;
            font-weight: 500;
            position: relative;
            font-size: 0.9rem;
            font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
            letter-spacing: -0.01em;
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
        
        /* Dropdown Styles */
        .nav-dropdown {
            position: relative;
        }
        
        .nav-dropdown .nav-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .nav-dropdown .dropdown-arrow {
            transition: transform 0.3s ease;
            font-size: 0.8rem;
        }
        
        .nav-dropdown.show .dropdown-arrow {
            transform: rotate(180deg);
        }
        
        .nav-submenu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
            background: rgba(0,0,0,0.2);
            margin: 0.05rem 0.5rem;
            border-radius: 4px;
        }
        
        .nav-dropdown.show .nav-submenu {
            max-height: 500px;
        }
        
        .nav-submenu .nav-link {
            padding: 0.6rem 1rem;
            font-size: 0.85rem;
            margin: 0.05rem 0.5rem;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: flex-start;
        }
        
        .nav-submenu .nav-link i {
            width: 18px;
            text-align: left;
            margin-right: 8px;
            flex-shrink: 0;
        }
        
        .nav-submenu .nav-link:first-child {
            border-radius: 4px 4px 0 0;
            margin-top: 0.1rem;
        }
        
        .nav-submenu .nav-link:last-child {
            border-radius: 0 0 4px 4px;
            margin-bottom: 0.1rem;
        }
        
        .nav-submenu .nav-link:only-child {
            border-radius: 4px;
            margin: 0.1rem 0;
        }
        
        .nav-submenu .nav-link:hover {
            background: rgba(255,255,255,0.1);
            transform: translateX(2px);
        }
        
        .nav-submenu .nav-link.active {
            background: var(--primary-gradient);
            color: white;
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
        
        /* Enhanced Table Styling */
        .table {
            font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
            font-size: 0.875rem;
            line-height: 1.5;
            border-collapse: separate;
            border-spacing: 0;
        }
        
        .table thead th {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            color: #374151;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 1rem 0.75rem;
            border: none;
            border-bottom: 2px solid #e5e7eb;
            position: relative;
            vertical-align: middle;
        }
        
        .table thead th:first-child {
            border-top-left-radius: 0.5rem;
        }
        
        .table thead th:last-child {
            border-top-right-radius: 0.5rem;
        }
        
        .table tbody td {
            padding: 0.875rem 0.75rem;
            border-bottom: 1px solid #f3f4f6;
            vertical-align: middle;
            font-size: 0.875rem;
            color: var(--text-color);
        }
        
        .table tbody tr {
            transition: all 0.2s ease;
        }
        
        .table tbody tr:hover {
            background-color: #f9fafb;
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        
        .table tbody tr:last-child td:first-child {
            border-bottom-left-radius: 0.5rem;
        }
        
        .table tbody tr:last-child td:last-child {
            border-bottom-right-radius: 0.5rem;
        }
        
        .table tbody tr:last-child td {
            border-bottom: none;
        }
        
        /* Table responsive wrapper */
        .table-responsive {
            border-radius: 0.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            overflow-x: auto;
            overflow-y: visible;
            -webkit-overflow-scrolling: touch;
        }
        
        .table-responsive::-webkit-scrollbar {
            height: 8px;
        }
        
        .table-responsive::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 4px;
        }
        
        .table-responsive::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        
        .table-responsive::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
        
        /* Dark mode table styling */
        [data-theme="dark"] .table thead th {
            background: linear-gradient(135deg, #374151 0%, #4b5563 100%);
            color: #f9fafb;
            border-bottom-color: #6b7280;
        }
        
        [data-theme="dark"] .table tbody td {
            border-bottom-color: #374151;
            color: var(--text-color);
        }
        
        [data-theme="dark"] .table tbody tr:hover {
            background-color: #374151;
        }
        
        /* Enhanced Typography for Headers and Cards */
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Inter', 'Segoe UI', system-ui, sans-serif !important;
            font-weight: 600;
            letter-spacing: -0.025em;
            line-height: 1.2;
        }
        
        /* Page titles and headers */
        .h3, h3 {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-color);
        }
        
        .text-gray-800 {
            color: var(--text-color) !important;
        }
        
        .text-muted {
            color: var(--text-muted) !important;
        }
        
        .card-header {
            background: var(--card-bg);
            border-bottom: 1px solid var(--border-color);
            font-weight: 600;
            color: var(--text-color);
            font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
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
        
        /* Enhanced Button Styling */
        .btn {
            font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
            font-weight: 500;
            letter-spacing: -0.01em;
            border-radius: 0.5rem;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            font-size: 0.875rem;
        }
        
        .btn:hover {
            transform: translateY(-1px);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            border: none;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #1e40af 0%, #2563eb 100%);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }
        
        .btn-sm {
            font-size: 0.75rem;
            padding: 0.375rem 0.75rem;
        }
        
        .btn-outline-primary {
            border-color: #3b82f6;
            color: #3b82f6;
        }
        
        .btn-outline-primary:hover {
            background: #3b82f6;
            border-color: #3b82f6;
            color: white;
        }
        
        /* Enhanced Form Controls */
        .form-control, .form-select {
            font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
            border-radius: 0.5rem;
            border: 2px solid #e2e8f0;
            transition: all 0.2s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.15);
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
        
        [data-theme="dark"] .table {
            color: var(--text-color);
        }
        
        [data-theme="dark"] .table-striped > tbody > tr:nth-of-type(odd) > td,
        [data-theme="dark"] .table-striped > tbody > tr:nth-of-type(odd) > th {
            background-color: rgba(255, 255, 255, 0.05);
        }
        
        [data-theme="dark"] .btn-outline-secondary {
            color: var(--text-color);
            border-color: var(--border-color);
        }
        
        [data-theme="dark"] .btn-outline-secondary:hover {
            background-color: var(--border-color);
            border-color: var(--border-color);
            color: var(--text-color);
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
        
        /* Form select dropdown arrow fix */
        [data-theme="dark"] .form-select {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23ffffff' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m1 6 7 7 7-7'/%3e%3c/svg%3e") !important;
        }
        
        /* Text visibility fixes */
        [data-theme="dark"] h1, [data-theme="dark"] h2, [data-theme="dark"] h3, 
        [data-theme="dark"] h4, [data-theme="dark"] h5, [data-theme="dark"] h6 {
            color: var(--text-color) !important;
        }
        
        [data-theme="dark"] p, [data-theme="dark"] span, [data-theme="dark"] div {
            color: var(--text-color);
        }
        
        [data-theme="dark"] .text-muted {
            color: var(--text-muted) !important;
        }
        
        [data-theme="dark"] .fw-bold, [data-theme="dark"] .font-weight-bold {
            color: var(--text-color) !important;
        }
        
        [data-theme="dark"] .small, [data-theme="dark"] small {
            color: var(--text-muted);
        }
        
        [data-theme="dark"] .alert {
            background-color: var(--card-bg);
            border-color: var(--border-color);
            color: var(--text-color);
        }
        
        /* Table dark mode comprehensive fixes */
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
            color: var(--text-color) !important;
            border-color: var(--border-color) !important;
        }
        
        [data-theme="dark"] .table tbody tr {
            border-color: var(--border-color);
        }
        
        [data-theme="dark"] .table tbody tr td {
            color: var(--text-color) !important;
            border-color: var(--border-color) !important;
        }
        
        [data-theme="dark"] .table tbody tr td div {
            color: var(--text-color) !important;
        }
        
        [data-theme="dark"] .table tbody tr td .small {
            color: var(--text-muted) !important;
        }
        
        /* Table heading specific fixes */
        [data-theme="dark"] .table thead th {
            color: var(--text-color) !important;
            border-color: var(--border-color) !important;
            background-color: var(--card-bg) !important;
        }
        
        [data-theme="dark"] .table-responsive .table thead th {
            color: var(--text-color) !important;
            border-color: var(--border-color) !important;
        }
        
        [data-theme="dark"] thead {
            color: var(--text-color) !important;
        }
        
        [data-theme="dark"] thead th {
            color: var(--text-color) !important;
            border-color: var(--border-color) !important;
        }
        
        [data-theme="dark"] .table > thead > tr > th {
            color: var(--text-color) !important;
            border-color: var(--border-color) !important;
        }
        
        /* Additional text visibility fixes */
        [data-theme="dark"] .card-body .table th,
        [data-theme="dark"] .card-body .table td {
            color: var(--text-color) !important;
        }
        
        [data-theme="dark"] .table-responsive th,
        [data-theme="dark"] .table-responsive td {
            color: var(--text-color) !important;
        }
        
        /* Enhanced Badge Styling */
        .badge {
            font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
            font-weight: 500;
            font-size: 0.75rem;
            padding: 0.375rem 0.75rem;
            border-radius: 0.375rem;
            letter-spacing: 0.025em;
        }
        
        /* Badge and status elements dark mode fixes */
        [data-theme="dark"] .badge {
            color: #fff !important;
        }
        
        [data-theme="dark"] .badge.bg-success {
            background-color: #198754 !important;
            color: #fff !important;
        }
        
        [data-theme="dark"] .badge.bg-warning {
            background-color: #ffc107 !important;
            color: #000 !important;
        }
        
        [data-theme="dark"] .badge.bg-danger {
            background-color: #dc3545 !important;
            color: #fff !important;
        }
        
        [data-theme="dark"] .badge.bg-info {
            background-color: #0dcaf0 !important;
            color: #000 !important;
        }
        
        [data-theme="dark"] .badge.bg-primary {
            background-color: #0d6efd !important;
            color: #fff !important;
        }
        
        [data-theme="dark"] .badge.bg-secondary {
            background-color: #6c757d !important;
            color: #fff !important;
        }
        
        /* Activity log specific fixes */
        [data-theme="dark"] .activity-item {
            background-color: var(--card-bg) !important;
            border-color: var(--border-color) !important;
        }
        
        [data-theme="dark"] .activity-content {
            color: var(--text-color) !important;
        }
        
        [data-theme="dark"] .activity-meta {
            color: var(--text-muted) !important;
        }
        
        /* Action column text visibility fixes */
        [data-theme="dark"] .table td .text-muted,
        [data-theme="dark"] .table td .small,
        [data-theme="dark"] .table td span {
            color: var(--text-color) !important;
        }
        
        [data-theme="dark"] .table td .text-success {
            color: #198754 !important;
            background-color: rgba(25, 135, 84, 0.1) !important;
            padding: 2px 6px !important;
            border-radius: 4px !important;
        }
        
        [data-theme="dark"] .table td .text-warning {
            color: #ffc107 !important;
            background-color: rgba(255, 193, 7, 0.1) !important;
            padding: 2px 6px !important;
            border-radius: 4px !important;
        }
        
        [data-theme="dark"] .table td .text-danger {
            color: #dc3545 !important;
            background-color: rgba(220, 53, 69, 0.1) !important;
            padding: 2px 6px !important;
            border-radius: 4px !important;
        }
        
        [data-theme="dark"] .table td .text-info {
            color: #0dcaf0 !important;
            background-color: rgba(13, 202, 240, 0.1) !important;
            padding: 2px 6px !important;
            border-radius: 4px !important;
        }
        
        [data-theme="dark"] .table td .text-primary {
            color: #0d6efd !important;
            background-color: rgba(13, 110, 253, 0.1) !important;
            padding: 2px 6px !important;
            border-radius: 4px !important;
        }
        
        /* bg-light class fix for dark mode */
        [data-theme="dark"] .bg-light {
            background-color: rgba(255, 255, 255, 0.1) !important;
            color: var(--text-color) !important;
        }
        
        [data-theme="dark"] .table .bg-light {
            background-color: rgba(255, 255, 255, 0.1) !important;
            color: var(--text-color) !important;
        }
        
        [data-theme="dark"] .badge.bg-light {
            background-color: rgba(255, 255, 255, 0.2) !important;
            color: var(--text-color) !important;
            border: 1px solid var(--border-color) !important;
        }
        
        /* Light mode bg-light visibility fix */
        .bg-light {
            background-color: #f8f9fa !important;
            color: #212529 !important;
        }
        
        .table .bg-light {
            background-color: #f8f9fa !important;
            color: #212529 !important;
        }
        
        .badge.bg-light {
            background-color: #f8f9fa !important;
            color: #212529 !important;
            border: 1px solid #dee2e6 !important;
        }
        
        /* Notification Badge */
        .pulse-badge {
            animation: pulse 2s infinite;
            font-size: 0.7rem;
            padding: 0.25rem 0.5rem;
            border-radius: 10px;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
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
            
            /* Mobile table adjustments */
            .table {
                font-size: 0.75rem;
            }
            
            .table thead th {
                padding: 0.75rem 0.5rem;
                font-size: 0.7rem;
            }
            
            .table tbody td {
                padding: 0.75rem 0.5rem;
                font-size: 0.75rem;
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
                    <h5 class="text-white mb-0 fw-bold">Bihar Sports</h5>
                    <small class="text-white-50">Bihar State Sports Authority</small>
                </div>
            </div>
        </div>
        
        <div class="sidebar-nav">
            <div class="nav-section">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                            <i class="fas fa-tachometer-alt"></i>Dashboard
                        </a>
                    </li>
                </ul>
            </div>
            
            @if(\App\Services\AuthService::isSuperAdmin())
            <div class="nav-section">
                <div class="nav-section-title">Eklavya Portal</div>
                <ul class="nav flex-column">
                    <li class="nav-item nav-dropdown {{ request()->routeIs('admin.eklavya.*') ? 'show' : '' }}">
                        <a class="nav-link" href="#" onclick="toggleDropdown(this)">
                            <span><i class="fas fa-graduation-cap"></i>Academy Management</span>
                            <i class="fas fa-chevron-down dropdown-arrow"></i>
                        </a>
                        <div class="nav-submenu">
                            <a class="nav-link {{ request()->routeIs('admin.eklavya.academy.create') ? 'active' : '' }}" href="{{ route('admin.eklavya.academy.create') }}">
                                <i class="fas fa-cogs"></i>Add/Manage Academy
                            </a>
                            <a class="nav-link {{ request()->routeIs('admin.eklavya.academy.view') ? 'active' : '' }}" href="{{ route('admin.eklavya.academy.view') }}">
                                <i class="fas fa-eye"></i>View Academy
                            </a>
                        </div>
                    </li>
                </ul>
            </div>
            @endif
            
            <div class="nav-section">
                <div class="nav-section-title">{{ \App\Services\AuthService::isSuperAdmin() ? 'Federation Admin Management' : 'Federation Admin' }}</div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}" href="{{ route('admin.profile.show') }}">
                            <i class="fas fa-user-circle"></i>{{ \App\Services\AuthService::isSuperAdmin() ? 'Super Admin Profile' : 'My Profile' }}
                        </a>
                    </li>
                    @if(\App\Services\AuthService::isSuperAdmin())
                        <li class="nav-item nav-dropdown {{ request()->routeIs('admin.federation-admins.*') || request()->routeIs('admin.officers.*') ? 'show' : '' }}">
                            <a class="nav-link" href="#" onclick="toggleDropdown(this)">
                                <span><i class="fas fa-map-marked-alt"></i>Federation Management</span>
                                <i class="fas fa-chevron-down dropdown-arrow"></i>
                            </a>
                            <div class="nav-submenu">
                                <a class="nav-link {{ request()->routeIs('admin.federation-admins.index') ? 'active' : '' }}" href="{{ route('admin.federation-admins.index') }}">
                                    <i class="fas fa-list"></i>All Federation Admins
                                </a>
                                <a class="nav-link {{ request()->routeIs('admin.federation-admins.create') ? 'active' : '' }}" href="{{ route('admin.federation-admins.create') }}">
                                    <i class="fas fa-plus"></i>Add Federation Admin
                                </a>
                                <a class="nav-link {{ request()->routeIs('admin.officers.*') ? 'active' : '' }}" href="{{ route('admin.officers.index') }}">
                                    <i class="fas fa-user-tie"></i>Add Officers
                                </a>
                                <a class="nav-link" href="#">
                                    <i class="fas fa-trophy"></i>View ACTC
                                </a>
                            </div>
                        </li>
                        <li class="nav-item nav-dropdown {{ request()->routeIs('admin.roles.*') ? 'show' : '' }}">
                            <a class="nav-link" href="#" onclick="toggleDropdown(this)">
                                <span><i class="fas fa-key"></i>Admin Roles/Permissions</span>
                                <i class="fas fa-chevron-down dropdown-arrow"></i>
                            </a>
                            <div class="nav-submenu">
                                <a class="nav-link {{ request()->routeIs('admin.roles.index') ? 'active' : '' }}" href="{{ route('admin.roles.index') }}">
                                    <i class="fas fa-shield-alt"></i>Federation Admin Roles
                                </a>
                                <a class="nav-link {{ request()->routeIs('admin.roles.permissions') ? 'active' : '' }}" href="{{ route('admin.roles.permissions') }}">
                                    <i class="fas fa-key"></i>Permissions
                                </a>
                            </div>
                        </li>
                    @endif
                    @if(\App\Services\AuthService::isStateAdmin())
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.create') }}">
                            <i class="fas fa-plus"></i>Add Category
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.tournaments.*') ? 'active' : '' }}" href="{{ route('admin.tournaments.create') }}">
                            <i class="fas fa-plus"></i>Add Tournament
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.proposals.*') ? 'active' : '' }}" href="{{ route('admin.proposals.index') }}">
                            <i class="fas fa-plus"></i>Add Proposal
                        </a>
                    </li>
                    @endif
                </ul>
            </div>
            
            @if(\App\Services\AuthService::isSuperAdmin())
            <div class="nav-section">
                <div class="nav-section-title">Application Management</div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        @php
                            $pendingUpdatesQuery = \App\Models\AthleteProfileUpdate::whereIn('status', ['pending', 'partial']);
                            
                            // Apply state filtering for state admins
                            if (\App\Services\AuthService::isStateAdmin()) {
                                $stateId = \App\Services\AuthService::getStateId();
                                if ($stateId) {
                                    $pendingUpdatesQuery->whereHas('athlete', function($q) use ($stateId) {
                                        $q->where('state_id', $stateId);
                                    });
                                }
                            }
                            
                            $pendingUpdatesCount = $pendingUpdatesQuery->count();
                        @endphp
                        <a class="nav-link {{ request()->routeIs('admin.profile-updates.*') ? 'active' : '' }}" href="{{ route('admin.profile-updates.index') }}">
                            <i class="fas fa-edit"></i>Athlete Profile Updates
                            @if($pendingUpdatesCount > 0)
                                <span class="badge bg-danger ms-2 pulse-badge">{{ $pendingUpdatesCount }}</span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item nav-dropdown {{ request()->routeIs('admin.athlete-management.*') || request()->routeIs('admin.athletes.*') ? 'show' : '' }}">
                        <a class="nav-link" href="#" onclick="toggleDropdown(this)">
                            <span><i class="fas fa-users"></i>Athletes</span>
                            <i class="fas fa-chevron-down dropdown-arrow"></i>
                        </a>
                        <div class="nav-submenu">
                            <a class="nav-link {{ request()->routeIs('admin.athlete-management.athletes') || request()->routeIs('admin.athletes.index') ? 'active' : '' }}" href="{{ route('admin.athlete-management.athletes') }}">
                                <i class="fas fa-list"></i>All Athletes
                            </a>
                            @if(\App\Services\AuthService::isSuperAdmin())
                                <a class="nav-link {{ request()->routeIs('admin.athlete-management.import-export') ? 'active' : '' }}" href="{{ route('admin.athlete-management.import-export') }}">
                                    <i class="fas fa-file-excel"></i>Import/Export
                                </a>
                                <a class="nav-link {{ request()->routeIs('admin.athlete-management.athletes.create') ? 'active' : '' }}" href="{{ route('admin.athlete-management.athletes.create') }}">
                                    <i class="fas fa-plus"></i>Add Athlete
                                </a>
                            @endif
                        </div>
                    </li>
                    <li class="nav-item nav-dropdown {{ request()->routeIs('admin.applications.*') ? 'show' : '' }}">
                        <a class="nav-link" href="#" onclick="toggleDropdown(this)">
                            <span><i class="fas fa-file-alt"></i>Applications</span>
                            <i class="fas fa-chevron-down dropdown-arrow"></i>
                        </a>
                        <div class="nav-submenu">
                            @php
                                $pendingApplicationsQuery = \App\Models\Athlete::whereIn('aadhaar_status', ['verified', 'submitted_for_approval'])
                                    ->where('is_approved', false)
                                    ->where('is_rejected', false);
                                
                                // Apply state filtering for state admins
                                if (\App\Services\AuthService::isStateAdmin()) {
                                    $stateId = \App\Services\AuthService::getStateId();
                                    if ($stateId) {
                                        $pendingApplicationsQuery->where('state_id', $stateId);
                                    }
                                }
                                
                                $pendingApplicationsCount = $pendingApplicationsQuery->count();
                            @endphp
                            <a class="nav-link {{ request()->routeIs('admin.applications.pending') ? 'active' : '' }}" href="{{ route('admin.applications.pending') }}">
                                <i class="fas fa-clock"></i>Pending
                                @if($pendingApplicationsCount > 0)
                                    <span class="badge bg-warning text-dark ms-2 pulse-badge">{{ $pendingApplicationsCount }}</span>
                                @endif
                            </a>
                            <a class="nav-link {{ request()->routeIs('admin.applications.approved') ? 'active' : '' }}" href="{{ route('admin.applications.approved') }}">
                                <i class="fas fa-check-circle"></i>Approved
                            </a>
                            <a class="nav-link {{ request()->routeIs('admin.applications.rejected') ? 'active' : '' }}" href="{{ route('admin.applications.rejected') }}">
                                <i class="fas fa-times-circle"></i>Rejected
                            </a>
                        </div>
                    </li>
                    <li class="nav-item nav-dropdown {{ request()->routeIs('admin.kyc.*') ? 'show' : '' }}">
                        <a class="nav-link" href="#" onclick="toggleDropdown(this)">
                            <span><i class="fas fa-id-card"></i>KYC Management</span>
                            <i class="fas fa-chevron-down dropdown-arrow"></i>
                        </a>
                        <div class="nav-submenu">
                            <a class="nav-link {{ request()->routeIs('admin.kyc.dashboard') ? 'active' : '' }}" href="{{ route('admin.kyc.dashboard') }}">
                                <i class="fas fa-tachometer-alt"></i>KYC Dashboard
                            </a>
                            <a class="nav-link {{ request()->routeIs('admin.kyc.pending') ? 'active' : '' }}" href="{{ route('admin.kyc.pending') }}">
                                <i class="fas fa-hourglass-half"></i>Pending KYC
                            </a>
                            <a class="nav-link {{ request()->routeIs('admin.kyc.verified') ? 'active' : '' }}" href="{{ route('admin.kyc.verified') }}">
                                <i class="fas fa-check-circle"></i>Verified
                            </a>
                            <a class="nav-link {{ request()->routeIs('admin.kyc.failed') ? 'active' : '' }}" href="{{ route('admin.kyc.failed') }}">
                                <i class="fas fa-times-circle"></i>Failed
                            </a>
                        </div>
                    </li>
                </ul>
            </div>
            @endif
            
            @if(\App\Services\AuthService::isSuperAdmin())
            <div class="nav-section">
                <div class="nav-section-title">System Logs</div>
                <ul class="nav flex-column">
                    <li class="nav-item nav-dropdown {{ request()->routeIs('admin.logs*') ? 'show' : '' }}">
                        <a class="nav-link" href="#" onclick="toggleDropdown(this)">
                            <span><i class="fas fa-history"></i>Activity Logs</span>
                            <i class="fas fa-chevron-down dropdown-arrow"></i>
                        </a>
                        <div class="nav-submenu">
                            <a class="nav-link {{ request()->routeIs('admin.logs') && !request()->routeIs('admin.logs.*') ? 'active' : '' }}" href="{{ route('admin.logs') }}">
                                <i class="fas fa-user-shield"></i>Super Admin Logs
                            </a>
                            <a class="nav-link {{ request()->routeIs('admin.logs.federation-admins') ? 'active' : '' }}" href="{{ route('admin.logs.federation-admins') }}">
                                <i class="fas fa-map-marked-alt"></i>Federation Admin Logs
                            </a>
                            <a class="nav-link {{ request()->routeIs('admin.logs.athletes') ? 'active' : '' }}" href="{{ route('admin.logs.athletes') }}">
                                <i class="fas fa-users"></i>Athlete Logs
                            </a>
                            <a class="nav-link {{ request()->routeIs('admin.logs.system-activity') ? 'active' : '' }}" href="{{ route('admin.logs.system-activity') }}">
                                <i class="fas fa-globe"></i>System Activity
                            </a>
                        </div>
                    </li>
                </ul>
            </div>
            @endif
            
          
        </div>
        
        <div class="sidebar-footer">
            <div class="d-flex align-items-center mb-2">
                <div class="user-avatar me-2">
                    {{ strtoupper(substr(\App\Services\AuthService::user()->name, 0, 1)) }}
                </div>
                <div class="flex-grow-1">
                    <div class="text-white fw-bold small">{{ \App\Services\AuthService::user()->name }}</div>
                    <div class="text-white-50" style="font-size: 0.7rem;">{{ \App\Services\AuthService::isSuperAdmin() ? 'Super Admin' : 'Federation Admin' }}</div>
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
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                    @if(request()->routeIs('admin.profile.*'))
                        <li class="breadcrumb-item active">My Profile</li>
                    @elseif(request()->routeIs('admin.federation-admins.*'))
                        <li class="breadcrumb-item active">Federation Admins</li>
                    @elseif(request()->routeIs('admin.officers.*'))
                        <li class="breadcrumb-item active">Officers</li>
                    @elseif(request()->routeIs('admin.categories.*'))
                        <li class="breadcrumb-item active">Categories</li>
                    @elseif(request()->routeIs('admin.athlete-management.*') || request()->routeIs('admin.athletes.*'))
                        <li class="breadcrumb-item active">Athlete Management</li>
                    @elseif(request()->routeIs('admin.roles.*'))
                        <li class="breadcrumb-item active">Admin Roles</li>
                    @elseif(request()->routeIs('admin.applications.*'))
                        <li class="breadcrumb-item active">Applications</li>
                    @elseif(request()->routeIs('admin.profile-updates.*'))
                        <li class="breadcrumb-item active">Athlete Profile Updates</li>
                    @elseif(request()->routeIs('admin.kyc.*'))
                        <li class="breadcrumb-item active">KYC Management</li>
                    @elseif(request()->routeIs('admin.eklavya.*'))
                        <li class="breadcrumb-item active">Eklavya Portal</li>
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
                    <div class="user-avatar">
                        {{ strtoupper(substr(\App\Services\AuthService::user()->name, 0, 1)) }}
                    </div>
                    <div class="d-none d-md-block">
                        <div class="fw-bold">{{ \App\Services\AuthService::user()->name }}</div>
                        <small class="text-muted">{{ \App\Services\AuthService::isSuperAdmin() ? 'Super Admin' : 'Federation Admin' }}</small>
                    </div>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="{{ route('admin.profile.show') }}"><i class="fas fa-user me-2"></i>Profile</a></li>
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
                        <img src="{{ asset('storage/uploads/super-admins/bssalogo73.png') }}" alt="Logo" style="width: 30px; height: 30px; object-fit: contain; margin-right: 8px;">
                        <div class="text-center">
                            <span class="text-white fw-bold">Bihar State Sports Authority</span>
                            <span class="text-white-50 ms-2">© {{ date('Y') }} All rights reserved.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    </main>
    
    <!-- Document Viewer Modal -->
    <div class="modal fade" id="documentViewerModal" tabindex="-1" aria-labelledby="documentViewerModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="documentViewerModalLabel">Document Viewer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0" style="height: 80vh;">
                    <div id="documentViewerContent" class="w-100 h-100 d-flex align-items-center justify-content-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <a id="documentDownloadBtn" href="#" class="btn btn-primary" download>
                        <i class="fas fa-download me-2"></i>Download
                    </a>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- 403 Permission Handler & CSRF Token Refresh -->
    <script>
        // Global AJAX error handler for 403 and 419 responses
        document.addEventListener('DOMContentLoaded', function() {
            // Function to refresh CSRF token
            function refreshCSRFToken() {
                return fetch('/csrf-token', {
                    method: 'GET',
                    credentials: 'same-origin'
                }).then(response => response.json())
                .then(data => {
                    const newToken = data.token;
                    if (newToken) {
                        document.querySelector('meta[name="csrf-token"]').setAttribute('content', newToken);
                        // Update all CSRF token inputs
                        document.querySelectorAll('input[name="_token"]').forEach(input => {
                            input.value = newToken;
                        });
                        return newToken;
                    }
                    throw new Error('Could not get new CSRF token');
                });
            }
            
            // Handle fetch requests
            const originalFetch = window.fetch;
            window.fetch = function(...args) {
                return originalFetch.apply(this, args)
                    .then(response => {
                        if (response.status === 403) {
                            response.json().then(data => {
                                showPermissionModal(data.message || 'You do not have access to this action.');
                            }).catch(() => {
                                showPermissionModal('You do not have access to this action.');
                            });
                        } else if (response.status === 419) {
                            // CSRF token mismatch - refresh and retry
                            return refreshCSRFToken().then(() => {
                                // Update the request with new token if it's a POST request
                                if (args[1] && args[1].body instanceof FormData) {
                                    const newToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                                    args[1].body.set('_token', newToken);
                                }
                                return originalFetch.apply(this, args);
                            });
                        }
                        return response;
                    });
            };
            
            // Handle jQuery AJAX if available
            if (window.jQuery) {
                $(document).ajaxError(function(event, xhr, settings) {
                    if (xhr.status === 403) {
                        let message = 'You do not have access to this action.';
                        try {
                            const response = JSON.parse(xhr.responseText);
                            message = response.message || message;
                        } catch (e) {}
                        showPermissionModal(message);
                    } else if (xhr.status === 419) {
                        // CSRF token mismatch - refresh token and show message
                        refreshCSRFToken().then(() => {
                            alert('Session expired. Please try again.');
                        });
                    }
                });
            }
            
            // Auto-refresh CSRF token on form submissions
            document.addEventListener('submit', function(event) {
                const form = event.target;
                const tokenInput = form.querySelector('input[name="_token"]');
                if (tokenInput) {
                    const currentToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    tokenInput.value = currentToken;
                }
            });
        });
        
        function showPermissionModal(message) {
            // Remove existing modal if any
            const existingModal = document.getElementById('permissionModal');
            if (existingModal) {
                existingModal.remove();
            }
            
            // Create modal HTML
            const modalHTML = `
                <div id="permissionModal" class="permission-modal-overlay">
                    <div class="permission-modal-content">
                        <div class="permission-modal-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div class="permission-modal-title">Permission Denied</div>
                        <div class="permission-modal-message">${message}</div>
                        <div class="permission-modal-buttons">
                            <button onclick="goBackFromModal()" class="btn-permission btn-secondary-permission">
                                <i class="fas fa-arrow-left me-2"></i>Go Back
                            </button>
                            <a href="{{ route('admin.dashboard') }}" class="btn-permission btn-primary-permission">
                                <i class="fas fa-home me-2"></i>Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            `;
            
            // Add modal styles
            const modalStyles = `
                <style id="permissionModalStyles">
                    .permission-modal-overlay {
                        position: fixed;
                        top: 0;
                        left: 0;
                        width: 100%;
                        height: 100%;
                        background: rgba(0, 0, 0, 0.5);
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        z-index: 10000;
                        backdrop-filter: blur(4px);
                    }
                    .permission-modal-content {
                        background: white;
                        border-radius: 12px;
                        padding: 2rem;
                        max-width: 500px;
                        width: 90%;
                        text-align: center;
                        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
                        animation: permissionSlideIn 0.3s ease-out;
                    }
                    [data-theme="dark"] .permission-modal-content {
                        background: #2d2d2d;
                        color: white;
                    }
                    @keyframes permissionSlideIn {
                        from { transform: translateY(-50px); opacity: 0; }
                        to { transform: translateY(0); opacity: 1; }
                    }
                    .permission-modal-icon {
                        font-size: 3rem;
                        color: #dc3545;
                        margin-bottom: 1rem;
                    }
                    .permission-modal-title {
                        font-size: 1.5rem;
                        font-weight: 600;
                        color: #333;
                        margin-bottom: 1rem;
                    }
                    [data-theme="dark"] .permission-modal-title {
                        color: white;
                    }
                    .permission-modal-message {
                        color: #666;
                        margin-bottom: 2rem;
                        line-height: 1.5;
                    }
                    [data-theme="dark"] .permission-modal-message {
                        color: #adb5bd;
                    }
                    .permission-modal-buttons {
                        display: flex;
                        gap: 1rem;
                        justify-content: center;
                        flex-wrap: wrap;
                    }
                    .btn-permission {
                        padding: 0.75rem 2rem;
                        border-radius: 8px;
                        font-weight: 500;
                        text-decoration: none;
                        transition: all 0.2s;
                        border: none;
                        cursor: pointer;
                        display: inline-flex;
                        align-items: center;
                    }
                    .btn-primary-permission {
                        background: #007bff;
                        color: white;
                    }
                    .btn-primary-permission:hover {
                        background: #0056b3;
                        transform: translateY(-1px);
                        color: white;
                        text-decoration: none;
                    }
                    .btn-secondary-permission {
                        background: #6c757d;
                        color: white;
                    }
                    .btn-secondary-permission:hover {
                        background: #545b62;
                        transform: translateY(-1px);
                    }
                </style>
            `;
            
            // Add styles to head
            document.head.insertAdjacentHTML('beforeend', modalStyles);
            
            // Add modal to body
            document.body.insertAdjacentHTML('beforeend', modalHTML);
            
            // Auto-close after 8 seconds
            setTimeout(() => {
                const modal = document.getElementById('permissionModal');
                if (modal) {
                    modal.remove();
                }
            }, 8000);
        }
        
        function goBackFromModal() {
            const modal = document.getElementById('permissionModal');
            if (modal) {
                modal.remove();
            }
            
            if (window.history.length > 1) {
                window.history.back();
            } else {
                window.location.href = '{{ route("admin.dashboard") }}';
            }
        }
        
        // Close modal on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const modal = document.getElementById('permissionModal');
                if (modal) {
                    modal.remove();
                }
            }
        });
    </script>
    
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
        }
        
        function toggleDropdown(element) {
            event.preventDefault();
            const navItem = element.closest('.nav-dropdown');
            
            // Close all other dropdowns
            document.querySelectorAll('.nav-dropdown.show').forEach(item => {
                if (item !== navItem) {
                    item.classList.remove('show');
                }
            });
            
            // Toggle current dropdown
            navItem.classList.toggle('show');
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
        
        // Dark Mode Toggle
        document.addEventListener('DOMContentLoaded', function() {
            const darkModeToggle = document.getElementById('darkModeToggle');
            const darkModeIcon = document.getElementById('darkModeIcon');
            const body = document.body;
            
            const savedTheme = localStorage.getItem('theme') || 'light';
            
            if (savedTheme === 'dark') {
                body.setAttribute('data-theme', 'dark');
                darkModeIcon.className = 'fas fa-sun';
            } else {
                body.setAttribute('data-theme', 'light');
                darkModeIcon.className = 'fas fa-moon';
            }
            
            darkModeToggle.addEventListener('click', function() {
                const currentTheme = body.getAttribute('data-theme');
                const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
                
                body.setAttribute('data-theme', newTheme);
                localStorage.setItem('theme', newTheme);
                
                if (newTheme === 'dark') {
                    darkModeIcon.className = 'fas fa-sun';
                } else {
                    darkModeIcon.className = 'fas fa-moon';
                }
            });
        });
        
        // Document Viewer Function
        window.viewDocument = function(url, filename) {
            const modal = new bootstrap.Modal(document.getElementById('documentViewerModal'));
            const content = document.getElementById('documentViewerContent');
            const downloadBtn = document.getElementById('documentDownloadBtn');
            const modalTitle = document.getElementById('documentViewerModalLabel');
            
            // Set title and download link
            modalTitle.textContent = filename || 'Document Viewer';
            downloadBtn.href = url;
            
            // Show loading spinner
            content.innerHTML = `
                <div class="d-flex align-items-center justify-content-center h-100">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            `;
            
            // Show modal
            modal.show();
            
            // Determine file type and display accordingly
            const fileExtension = url.split('.').pop().toLowerCase();
            
            if (['pdf'].includes(fileExtension)) {
                // PDF files
                content.innerHTML = `<iframe src="${url}" class="w-100 h-100" frameborder="0"></iframe>`;
            } else if (['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'].includes(fileExtension)) {
                // Image files
                content.innerHTML = `
                    <div class="d-flex align-items-center justify-content-center h-100 p-3">
                        <img src="${url}" class="img-fluid" style="max-height: 100%; max-width: 100%; object-fit: contain;" alt="Document">
                    </div>
                `;
            } else if (['doc', 'docx'].includes(fileExtension)) {
                // Word documents - use Google Docs viewer
                content.innerHTML = `<iframe src="https://docs.google.com/gview?url=${encodeURIComponent(url)}&embedded=true" class="w-100 h-100" frameborder="0"></iframe>`;
            } else {
                // Other file types - show download option
                content.innerHTML = `
                    <div class="d-flex flex-column align-items-center justify-content-center h-100 p-4">
                        <i class="fas fa-file fa-5x text-muted mb-3"></i>
                        <h5>Preview not available</h5>
                        <p class="text-muted text-center">This file type cannot be previewed in the browser.</p>
                        <a href="${url}" class="btn btn-primary" download>
                            <i class="fas fa-download me-2"></i>Download File
                        </a>
                    </div>
                `;
            }
        };
    </script>
    
    @yield('scripts')
</body>
</html>