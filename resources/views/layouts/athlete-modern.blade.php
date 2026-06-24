<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Bihar Sports - Athlete Portal')</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        
        :root {
            --gov-primary: #1e40af;
            --gov-secondary: #64748b;
            --gov-success: #059669;
            --gov-warning: #d97706;
            --gov-danger: #dc2626;
            --gov-light: #f8fafc;
            --gov-dark: #0f172a;
            --gov-border: #e2e8f0;
            --gov-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            --gov-shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-weight: 400;
            line-height: 1.6;
            background: #f8fafc;
            min-height: 100vh;
            color: var(--gov-dark);
            font-size: 14px;
        }

        .dashboard-layout {
            display: flex;
            min-height: 100vh;
        }

        .main-content {
            flex: 1;
            margin-left: 260px;
            padding: 20px;
            padding-bottom: 100px;
            margin-bottom: 40px;
            min-height: calc(100vh - 60px);
            width: calc(100% - 260px);
        }

        /* Enhanced Footer Styles */
        .main-footer {
            position: fixed;
            bottom: 0;
            left: 260px;
            right: 0;
            padding: 16px 32px;
            background: white;
            border-top: 1px solid #e2e8f0;
            box-shadow: 0 -2px 8px rgba(0,0,0,0.05);
            z-index: 100;
        }
        .gov-header {
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            border: 1px solid #e2e8f0;
        }

        .gov-header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }

        .gov-title-section {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .gov-icon {
            width: 40px;
            height: 40px;
            background: var(--gov-primary);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
        }

        .gov-title-text h1 {
            font-size: 20px;
            font-weight: 600;
            color: var(--gov-dark);
            margin: 0;
        }

        .gov-title-text p {
            font-size: 13px;
            color: var(--gov-secondary);
            margin: 0;
        }

        .user-name {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: var(--gov-dark);
        }

        .user-id {
            font-size: 12px;
            color: var(--gov-secondary);
        }

        /* Government Cards Grid */
        .gov-cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .gov-card {
            background: white;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .gov-card-header {
            padding: 12px 16px;
            background: #1e40af;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .gov-card-header i {
            color: #ffbf00;
            font-size: 14px;
        }

        .gov-card-header span {
            font-size: 13px;
            font-weight: 600;
            color: #ffffff;
        }

        .gov-card-body {
            padding: 16px;
        }

        .progress-indicator {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }

        .progress-circle {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: conic-gradient(var(--gov-primary) 0deg, var(--gov-primary) calc(var(--progress, 75) * 3.6deg), #e2e8f0 calc(var(--progress, 75) * 3.6deg));
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .progress-circle::before {
            content: '';
            width: 36px;
            height: 36px;
            background: white;
            border-radius: 50%;
            position: absolute;
        }

        .progress-circle span {
            font-size: 11px;
            font-weight: 600;
            color: var(--gov-primary);
            position: relative;
            z-index: 1;
        }

        .progress-text strong {
            display: block;
            font-size: 14px;
            color: var(--gov-dark);
        }

        .progress-text small {
            font-size: 11px;
            color: var(--gov-secondary);
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 6px;
        }

        .info-item strong {
            font-size: 13px;
            color: var(--gov-dark);
        }

        .status-badge {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-active {
            background: rgba(5, 150, 105, 0.1);
            color: var(--gov-success);
        }

        .status-available {
            background: rgba(30, 64, 175, 0.1);
            color: var(--gov-primary);
        }

        .empty-state {
            text-align: center;
            padding: 12px 0;
        }

        .empty-state i {
            font-size: 20px;
            color: #cbd5e1;
            margin-bottom: 6px;
        }

        .empty-state span {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: var(--gov-secondary);
            margin-bottom: 2px;
        }

        .empty-state small {
            font-size: 11px;
            color: var(--gov-secondary);
        }

        .verification-list {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .verification-item {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .verification-item i {
            font-size: 12px;
        }

        .verification-item span {
            font-size: 12px;
            color: var(--gov-dark);
        }

        /* Government Buttons */
        .gov-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
        }

        .gov-btn-primary {
            background: var(--gov-primary);
            color: white;
        }

        .gov-btn-outline {
            background: transparent;
            color: var(--gov-primary);
            border-color: var(--gov-primary);
        }

        /* Government Sections */
        .gov-section {
            margin-bottom: 24px;
        }

        .gov-section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            padding: 12px 16px;
            background: white;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .gov-section-header h2 {
            font-size: 16px;
            font-weight: 600;
            color: var(--gov-dark);
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0;
        }

        .gov-section-header h2 i {
            color: var(--gov-primary);
            font-size: 14px;
        }

        /* Achievements Grid */
        .gov-achievements-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 16px;
        }

        .achievement-card {
            background: white;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            padding: 16px;
        }

        .achievement-rank {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .rank-badge {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 14px;
        }

        .rank-1 { background: #fbbf24; }
        .rank-2 { background: #9ca3af; }
        .rank-3 { background: #cd7c2f; }

        .rank-number {
            font-size: 12px;
            font-weight: 600;
            color: var(--gov-secondary);
        }

        .achievement-details h3 {
            font-size: 14px;
            font-weight: 600;
            color: var(--gov-dark);
            margin-bottom: 4px;
        }

        .achievement-details p {
            font-size: 12px;
            color: var(--gov-secondary);
            margin-bottom: 8px;
        }

        .achievement-meta {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .meta-item {
            font-size: 11px;
            color: var(--gov-secondary);
        }

        .empty-achievements {
            grid-column: 1 / -1;
            text-align: center;
            padding: 32px;
            background: white;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .empty-icon {
            width: 48px;
            height: 48px;
            background: #f8fafc;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            font-size: 20px;
            color: var(--gov-secondary);
        }

        .empty-achievements h3 {
            font-size: 16px;
            font-weight: 600;
            color: var(--gov-dark);
            margin-bottom: 6px;
        }

        .empty-achievements p {
            font-size: 13px;
            color: var(--gov-secondary);
            margin-bottom: 16px;
        }

        /* Info Grid */
        .gov-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 16px;
        }

        .info-card {
            background: white;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            padding: 16px;
        }

        .info-card h3 {
            font-size: 14px;
            font-weight: 600;
            color: var(--gov-dark);
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .info-card h3 i {
            color: var(--gov-primary);
            font-size: 12px;
        }

        .info-rows {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 6px 0;
            border-bottom: 1px solid #f8fafc;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-row .label {
            font-size: 12px;
            color: var(--gov-secondary);
            font-weight: 500;
        }

        .info-row .value {
            font-size: 12px;
            color: var(--gov-dark);
            font-weight: 500;
        }

        /* Mobile Responsive */
        @media (max-width: 1200px) {
            .dashboard-layout {
                flex-direction: column;
            }

            .main-content {
                margin-left: 0;
                padding: 16px;
                padding-bottom: 16px;
                width: 100%;
            }

            .main-footer {
                left: 0;
            }

            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                border-radius: 5px;
                margin-bottom: 24px;
            }
        }

        @media (max-width: 768px) {
            body {
                padding-top: 60px;
                padding-bottom: 60px;
            }

            .mobile-header {
                display: flex;
                z-index: 1100;
            }

            .sidebar {
                transform: translateX(-100%);
                width: 280px;
                position: fixed;
                top: 60px;
                height: calc(100vh - 120px);
                margin-bottom: 0;
                left: 0;
                z-index: 1050;
                box-shadow: 4px 0 12px rgba(0,0,0,0.15);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .sidebar-overlay {
                display: none;
                position: fixed;
                top: 60px;
                left: 0;
                width: 100%;
                height: calc(100vh - 60px);
                background: rgba(0,0,0,0.5);
                z-index: 1040;
            }

            .sidebar-overlay.show {
                display: block;
            }

            .main-content {
                margin-left: 0;
                padding: 12px;
                padding-bottom: 12px;
                width: 100%;
            }

            .main-footer {
                left: 0;
                padding: 12px 16px;
            }

            .gov-header {
                padding: 16px;
            }

            .gov-header-content {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .gov-title-text h1 {
                font-size: 18px;
            }

            .gov-cards-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .gov-card-body {
                padding: 12px;
            }

            .gov-section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
                padding: 12px;
            }

            .gov-achievements-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .gov-info-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .achievement-card {
                padding: 12px;
            }

            .info-card {
                padding: 12px;
            }

            .empty-achievements {
                padding: 20px 12px;
            }
        }

        @media (max-width: 480px) {
            .main-content {
                padding: 8px;
            }

            .gov-header {
                padding: 12px;
            }

            .gov-title-text h1 {
                font-size: 16px;
            }

            .gov-cards-grid {
                gap: 8px;
            }

            .gov-card-body {
                padding: 10px;
            }

            .achievement-card {
                padding: 10px;
            }

            .info-card {
                padding: 10px;
            }

            .progress-indicator {
                flex-direction: column;
                text-align: center;
                gap: 8px;
            }
        }

        .dashboard-layout {
            display: flex;
            min-height: 100vh;
            position: relative;
        }

        /* Enhanced Header */
        .mobile-header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: var(--header-height);
            background: linear-gradient(135deg, rgba(255,255,255,0.98) 0%, rgba(255,255,255,0.95) 100%);
            backdrop-filter: blur(25px);
            border-bottom: 1px solid rgba(102, 126, 234, 0.15);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            z-index: 1001;
            box-shadow: 0 4px 20px rgba(102, 126, 234, 0.08);
            transition: var(--transition);
        }

        .mobile-header:hover {
            box-shadow: 0 6px 25px rgba(102, 126, 234, 0.12);
        }

        .mobile-menu-btn {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            border: 1px solid rgba(102, 126, 234, 0.25);
            color: #667eea;
            padding: 10px;
            border-radius: 5px;
            font-size: 16px;
            transition: var(--transition);
            cursor: pointer;
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .mobile-menu-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            transition: left 0.5s;
        }

        .mobile-menu-btn:hover::before {
            left: 100%;
        }

        .mobile-menu-btn:hover {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.15) 0%, rgba(118, 75, 162, 0.15) 100%);
            border-color: rgba(102, 126, 234, 0.35);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);
        }

        .mobile-header h5 {
            font-weight: 500;
            font-size: 14px;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin: 0;
            letter-spacing: -0.3px;
            position: relative;
        }

        .mobile-header h5::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary-gradient);
            transition: width 0.3s ease;
        }

        .mobile-header:hover h5::after {
            width: 100%;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: white;
            border-radius: 0;
            padding: 20px 16px;
            box-shadow: 2px 0 8px rgba(0,0,0,0.05);
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 1001;
            border-right: 1px solid #e2e8f0;
            left: 0;
            top: 0;
        }

        .sidebar::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: #f8fafc;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 2px;
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        .athlete-profile {
            text-align: center;
            padding: 16px;
            background: #f8fafc;
            border-radius: 12px;
            margin-bottom: 20px;
            border: 1px solid #e2e8f0;
        }

        .athlete-avatar {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 12px;
        }

        .athlete-avatar-placeholder {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: var(--gov-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            font-weight: 600;
            border: 2px solid white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin: 0 auto 12px;
        }

        .athlete-profile h5 {
            font-weight: 600;
            font-size: 14px;
            color: var(--gov-dark);
            margin-bottom: 4px;
            line-height: 1.3;
        }

        .athlete-profile p {
            font-size: 11px;
            color: var(--gov-primary);
            margin-bottom: 4px;
            font-weight: 600;
        }

        .athlete-profile small {
            font-size: 10px;
            color: var(--gov-secondary);
            line-height: 1.3;
        }

        .nav-menu {
            background: transparent;
            border-radius: 0;
            padding: 0;
        }

        .nav-item {
            display: flex;
            align-items: center;
            padding: 10px 12px;
            margin: 2px 0;
            border-radius: 8px;
            color: var(--gov-secondary);
            text-decoration: none;
            transition: all 0.2s ease;
            font-weight: 500;
            font-size: 13px;
            position: relative;
        }

        .nav-item:hover {
            background: #f1f5f9;
            color: var(--gov-primary);
            text-decoration: none;
            transform: translateX(2px);
        }

        .nav-item.active {
            background: var(--gov-primary);
            color: white;
            box-shadow: 0 2px 8px rgba(30, 64, 175, 0.2);
        }

        .nav-item i {
            margin-right: 10px;
            width: 16px;
            text-align: center;
            font-size: 14px;
        }

        /* Logout Section */
        .logout-section {
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }

        .logout-btn {
            display: flex;
            align-items: center;
            padding: 10px 12px;
            margin: 0;
            border-radius: 8px;
            color: #dc2626;
            background: rgba(220, 38, 38, 0.05);
            border: 1px solid rgba(220, 38, 38, 0.1);
            text-decoration: none;
            transition: all 0.2s ease;
            font-weight: 500;
            font-size: 13px;
            width: 100%;
            cursor: pointer;
        }

        .logout-btn:hover {
            background: rgba(220, 38, 38, 0.1);
            border-color: rgba(220, 38, 38, 0.2);
            transform: translateX(2px);
        }

        .logout-btn i {
            margin-right: 10px;
            width: 16px;
            text-align: center;
            font-size: 14px;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            
            padding: 32px;
            transition: var(--transition);
            min-height: 100vh;
        }

        .dashboard-header {
            display: flex;
            align-items: center;
            margin-bottom: 32px;
            padding-bottom: 16px;
        }

        .dashboard-title {
            color: white;
            font-size: 22px;
            font-weight: 500;
            margin-left: 16px;
            letter-spacing: -0.3px;
        }

        .dashboard-header i {
            font-size: 22px;
            color: #667eea;
        }

        /* Enhanced Status Cards */
        .status-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
            margin-bottom: 32px;
        }

        .status-card {
            background: white;
            border-radius: 18px;
            padding: 24px 20px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.08);
            position: relative;
            overflow: hidden;
            color: white;
            transition: var(--transition);
            border: 1px solid rgba(255,255,255,0.3);
            height: var(--card-height);
            display: flex;
            flex-direction: column;
            justify-content: center;
            backdrop-filter: blur(20px);
        }

        .status-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            transition: var(--transition);
            opacity: 0;
        }

        .status-card:hover::before {
            opacity: 1;
            transform: scale(1.5);
        }

        .status-card:hover {
            transform: translateY(-6px) scale(1.02);
            box-shadow: 0 16px 48px rgba(0,0,0,0.15);
        }

        .status-card.academy { 
            background: var(--orange-gradient);
            box-shadow: 0 8px 32px rgba(255, 154, 86, 0.25);
        }
        
        .status-card.coach { 
            background: var(--blue-gradient);
            box-shadow: 0 8px 32px rgba(102, 126, 234, 0.25);
        }
        
        .status-card.kyc { 
            background: var(--green-gradient);
            box-shadow: 0 8px 32px rgba(78, 205, 196, 0.25);
        }

        .status-card.academy:hover {
            box-shadow: 0 16px 48px rgba(255, 154, 86, 0.35);
        }
        
        .status-card.coach:hover {
            box-shadow: 0 16px 48px rgba(102, 126, 234, 0.35);
        }
        
        .status-card.kyc:hover {
            box-shadow: 0 16px 48px rgba(78, 205, 196, 0.35);
        }

        .status-card-icon {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 52px;
            height: 52px;
            background: rgba(255,255,255,0.25);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.3);
            transition: var(--transition);
        }

        .status-card:hover .status-card-icon {
            transform: rotate(10deg) scale(1.1);
            background: rgba(255,255,255,0.35);
        }

        .status-card h5 {
            margin: 0;
            font-weight: 800;
            font-size: 19px;
            line-height: 1.3;
            letter-spacing: -0.4px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .status-card p {
            margin: 8px 0 0;
            opacity: 0.9;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            text-shadow: 0 1px 2px rgba(0,0,0,0.1);
        }

        /* Enhanced Achievement Section */
        .achievement-section {
            margin-bottom: 48px;
            position: relative;
        }

        .achievement-section::before {
            content: '';
            position: absolute;
            top: -20px;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            border-radius: 1px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
            position: relative;
            padding: 20px 0;
        }

        .section-title {
            color: white;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: -0.8px;
            text-transform: uppercase;
            position: relative;
            display: flex;
            align-items: center;
        }

        .section-title::before {
            content: '';
            width: 4px;
            height: 32px;
            background: linear-gradient(135deg, #ffd700 0%, #ffb347 100%);
            border-radius: 2px;
            margin-right: 16px;
            box-shadow: 0 2px 8px rgba(255, 215, 0, 0.3);
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 20px;
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, #ffd700, #ffb347);
            border-radius: 2px;
            box-shadow: 0 2px 8px rgba(255, 215, 0, 0.4);
        }

        .btn-primary {
            background: linear-gradient(135deg, rgba(255,255,255,0.2) 0%, rgba(255,255,255,0.1) 100%);
            border: 1px solid rgba(255,255,255,0.4);
            color: white;
            padding: 14px 28px;
            border-radius: 16px;
            font-weight: 700;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(10px);
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.6s;
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, rgba(255,255,255,0.3) 0%, rgba(255,255,255,0.2) 100%);
            border-color: rgba(255,255,255,0.6);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(255,255,255,0.2);
        }

        .achievement-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 28px;
        }

        .achievement-card {
            background: linear-gradient(135deg, rgba(255,255,255,0.98) 0%, rgba(255,255,255,0.95) 100%);
            border-radius: 20px;
            padding: 28px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.08);
            border: 1px solid rgba(255,255,255,0.3);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(20px);
        }

        .achievement-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #ffd700 0%, #ffb347 50%, #ff6b35 100%);
        }

        .achievement-card::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(255,215,0,0.05) 0%, transparent 70%);
            transition: var(--transition);
            opacity: 0;
        }

        .achievement-card:hover::after {
            opacity: 1;
            transform: scale(1.2);
        }

        .achievement-card:hover {
            transform: translateY(-6px) scale(1.02);
            box-shadow: 0 16px 48px rgba(0,0,0,0.12);
            border-color: rgba(255,215,0,0.3);
        }

        .achievement-medal {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #ffd700 0%, #ffb347 50%, #ff6b35 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
            margin-right: 20px;
            box-shadow: 0 4px 16px rgba(255, 215, 0, 0.3);
            position: relative;
            overflow: hidden;
        }

        .achievement-medal::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.3), transparent);
            transform: rotate(45deg);
            animation: shimmer 2s infinite;
        }

        @keyframes shimmer {
            0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
            100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
        }

        .achievement-card h6 {
            font-weight: 700;
            font-size: 18px;
            color: #1a1a1a;
            margin: 0;
            line-height: 1.4;
            letter-spacing: -0.3px;
        }

        .achievement-card small {
            font-size: 11px;
            color: #666;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            opacity: 0.8;
        }

        .achievement-card strong {
            font-weight: 700;
            color: #1a1a1a;
            font-size: 15px;
            letter-spacing: -0.2px;
        }

        .achievement-card hr {
            border: none;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(0,0,0,0.1), transparent);
            margin: 20px 0;
        }

        /* Right Sidebar */
        .right-sidebar {
            width: 320px;
            padding: 32px 32px 32px 0;
        }

        .events-panel {
            background: rgba(255,255,255,0.98);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 28px;
            box-shadow: var(--shadow-lg);
            margin-bottom: 24px;
            border: 1px solid rgba(255,255,255,0.2);
        }

        .events-panel h5 {
            font-weight: 700;
            font-size: 16px;
            color: #1a1a1a;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .event-countdown {
            text-align: center;
            padding: 24px 20px;
            background: var(--primary-gradient);
            border-radius: 16px;
            color: white;
            margin-bottom: 24px;
            box-shadow: var(--shadow-md);
        }

        .event-countdown h6 {
            font-weight: 600;
            font-size: 16px;
            margin-bottom: 4px;
        }

        .event-countdown small {
            font-size: 12px;
            opacity: 0.8;
        }

        .countdown-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-top: 20px;
        }

        .countdown-item {
            text-align: center;
        }

        .countdown-number {
            font-size: 20px;
            font-weight: 700;
            display: block;
            line-height: 1.2;
        }

        .countdown-label {
            font-size: 10px;
            opacity: 0.8;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 2px;
        }

        .quick-links {
            display: grid;
            gap: 12px;
        }

        .quick-link {
            padding: 16px 20px;
            border-radius: 12px;
            text-decoration: none;
            color: white;
            text-align: center;
            font-weight: 600;
            font-size: 14px;
            transition: var(--transition);
            box-shadow: var(--shadow-sm);
        }

        .quick-link:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
            color: white;
            text-decoration: none;
        }

        .quick-link.assessment { background: var(--pink-gradient); }
        .quick-link.feedback { background: var(--purple-gradient); }
        .quick-link.calendar { background: var(--cyan-gradient); }
        .quick-link.training { background: var(--amber-gradient); }

        .quick-link i {
            font-size: 16px;
            margin-bottom: 4px;
        }

        /* Profile Form Styles */
        .profile-form-card {
            background: rgba(255,255,255,0.98);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 32px;
            box-shadow: var(--shadow-lg);
            margin-bottom: 24px;
            border: 1px solid rgba(255,255,255,0.2);
        }

        .form-section {
            margin-bottom: 32px;
        }

        .form-section h5 {
            font-weight: 700;
            font-size: 18px;
            color: #1a1a1a;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }

        .form-section h5 i {
            margin-right: 12px;
            color: #667eea;
        }

        .section-divider {
            border: none;
            height: 2px;
            background: linear-gradient(90deg, var(--primary-gradient));
            margin: 32px 0;
            border-radius: 2px;
            opacity: 0.3;
        }

        .form-label {
            font-weight: 600;
            font-size: 14px;
            color: #333;
            margin-bottom: 8px;
        }

        .form-control, .form-select {
            border: 1px solid rgba(0,0,0,0.1);
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 14px;
            transition: var(--transition);
            background: white;
        }

        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .dynamic-field-container {
            border: 1px solid rgba(0,0,0,0.08);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 16px;
            background: rgba(0,0,0,0.02);
        }

        .add-field-btn {
            background: var(--primary-gradient);
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            transition: var(--transition);
        }

        .add-field-btn:hover {
            transform: translateY(-1px);
            box-shadow: var(--shadow-md);
        }

        .remove-field-btn {
            background: #dc3545;
            border: none;
            color: white;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 12px;
            transition: var(--transition);
        }

        .remove-field-btn:hover {
            background: #c82333;
            transform: translateY(-1px);
        }

        /* Mobile Responsive */
        @media (max-width: 1200px) {
            .dashboard-layout {
                flex-direction: column;
            }

            .main-content {
                margin-left: 0;
                padding: 24px;
            }

            .right-sidebar {
                width: 100%;
                padding: 0 24px 32px;
            }

            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                border-radius: 20px;
                margin-bottom: 24px;
            }
        }

        @media (max-width: 768px) {
            body {
                padding-top: var(--header-height);
            }

            .sidebar {
                transform: translateX(-100%);
                width: 300px;
                position: fixed;
                top: var(--header-height);
                height: calc(100vh - var(--header-height));
                margin-bottom: 0;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
                padding: 20px 16px;
                margin-top: 35px;
            }

            .right-sidebar {
                width: 100%;
                padding: 0 16px 24px;
            }

            .mobile-header {
                display: flex;
            }

            .status-cards {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .achievement-cards {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .dashboard-title {
                font-size: 24px;
            }

            .section-title {
                font-size: 18px;
            }

            .profile-form-card {
                padding: 24px 20px;
            }

            .countdown-grid {
                gap: 8px;
            }

            .countdown-number {
                font-size: 18px;
            }
        }

        /* Sidebar Overlay */
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 999;
            display: none;
            backdrop-filter: blur(4px);
        }

        .sidebar-overlay.show {
            display: block;
        }

        /* Enhanced Animations and Effects */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }

        @keyframes glow {
            0%, 100% {
                box-shadow: 0 0 5px rgba(255, 215, 0, 0.3);
            }
            50% {
                box-shadow: 0 0 20px rgba(255, 215, 0, 0.6);
            }
        }

        /* Card Entrance Animations */
        .achievement-card {
            animation: fadeInUp 0.6s ease-out forwards;
            opacity: 0;
        }

        .status-card {
            animation: slideInLeft 0.6s ease-out forwards;
            opacity: 0;
        }

        .status-card:nth-child(1) { animation-delay: 0.1s; }
        .status-card:nth-child(2) { animation-delay: 0.2s; }
        .status-card:nth-child(3) { animation-delay: 0.3s; }

        /* Interactive Elements */
        .achievement-medal:hover {
            animation: pulse 1s infinite;
        }

        .section-title::before:hover {
            animation: glow 2s infinite;
        }

        /* Enhanced Badge Styles */
        .badge {
            font-weight: 700;
            letter-spacing: 0.3px;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 9px !important;
            text-transform: uppercase;
        }

        .achievement-rating {
            display: flex;
            gap: 2px;
        }

        .achievement-rating .fa-star {
            transition: var(--transition);
        }

        .achievement-rating:hover .fa-star {
            transform: scale(1.2);
        }

        /* Enhanced Button Styles */
        .btn-sm {
            padding: 8px 16px;
            font-size: 12px;
            font-weight: 600;
            border-radius: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Responsive Enhancements */
        @media (max-width: 768px) {
            .achievement-cards {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .section-title {
                font-size: 18px;
            }
            
            .section-title::before {
                width: 3px;
                height: 24px;
                margin-right: 12px;
            }
            
            .achievement-card {
                padding: 20px;
            }
            
            .achievement-medal {
                width: 44px;
                height: 44px;
                font-size: 18px;
            }
        }

        /* Loading states */
        .loading {
            opacity: 0.7;
            pointer-events: none;
        }

        /* Focus states for accessibility */
        .nav-item:focus,
        .quick-link:focus,
        .btn:focus {
            outline: 2px solid #667eea;
            outline-offset: 2px;
        }

        /* Enhanced Footer Styles */
        .main-footer {
            margin-top: 32px;
            margin-left: -20px;
            margin-right: -20px;
            margin-bottom: -20px;
            padding: 24px 32px;
            background: white;
            border-top: 1px solid #e2e8f0;
            box-shadow: 0 -2px 8px rgba(0,0,0,0.05);
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
        }

        .footer-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            width: 36px;
            height: 36px;
            background: var(--gov-primary);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .brand-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .footer-brand h6 {
            font-weight: 600;
            font-size: 14px;
            color: var(--gov-dark);
            margin: 0;
        }

        .footer-brand small {
            font-size: 11px;
            color: var(--gov-secondary);
            display: block;
        }

        .footer-links {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 11px;
            color: var(--gov-secondary);
        }

        .footer-links span:not(:nth-child(even)) {
            font-weight: 500;
        }

        .footer-links span:nth-child(even) {
            color: #cbd5e1;
        }

        @media (max-width: 768px) {
            .main-footer {
                margin-left: -12px;
                margin-right: -12px;
                margin-bottom: -12px;
                padding: 16px;
            }

            .footer-content {
                flex-direction: column;
                text-align: center;
                gap: 12px;
            }

            .footer-links {
                flex-wrap: wrap;
                justify-content: center;
                gap: 6px;
                font-size: 10px;
            }
        }
    </style>
    @yield('styles')
</head>
<body>
    <div class="dashboard-layout">
        <!-- Mobile Header -->
        <div class="mobile-header d-md-none">
            <button class="mobile-menu-btn" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
            <h5 class="text-white mb-0">Bihar Sports</h5>
            <div></div>
        </div>

        <!-- Sidebar Overlay -->
        <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <div class="athlete-profile">
                @if(Auth::user()->hasPhoto())
                    <img src="{{ Auth::user()->photo_url }}" alt="{{ Auth::user()->name }}" class="athlete-avatar">
                @elseif(Auth::user()->aadhaar_photo)
                    <img src="{{ Auth::user()->aadhaar_photo }}" alt="{{ Auth::user()->name }}" class="athlete-avatar">
                @else
                    <div class="athlete-avatar-placeholder">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                @endif
                
                <h5>{{ Str::limit(Auth::user()->full_name ?: Auth::user()->name, 20) }}</h5>
                <p class="text-primary fw-semibold">{{ Auth::user()->unique_id }}</p>
                @if(Auth::user()->sports)
                    @php
                        $sports = is_array(Auth::user()->sports) ? Auth::user()->sports : json_decode(Auth::user()->sports, true);
                    @endphp
                    @if(is_array($sports) && count($sports) > 0)
                        <p class="text-success">{{ implode(', ', array_slice($sports, 0, 1)) }}</p>
                    @endif
                @endif
                <small>{{ Auth::user()->email ?? 'athlete@biharsports.in' }}</small>
            </div>

            <div class="nav-menu">
                <a href="{{ route('athlete.dashboard') }}" class="nav-item {{ request()->routeIs('athlete.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="{{ route('athlete.profile') }}" class="nav-item {{ request()->routeIs('athlete.profile') ? 'active' : '' }}">
                    <i class="fas fa-user"></i> My Profile
                    @if(isset($pendingUpdatesCount) && $pendingUpdatesCount > 0)
                        <span class="badge bg-warning text-dark ms-auto">{{ $pendingUpdatesCount }}</span>
                    @endif
                </a>
                <a href="{{ route('athlete.achievements') }}" class="nav-item {{ request()->routeIs('athlete.achievements') ? 'active' : '' }}">
                    <i class="fas fa-trophy"></i> Achievements
                    @if(Auth::user()->achievements && is_array(Auth::user()->achievements))
                        <span class="badge bg-success ms-auto">{{ count(array_filter(Auth::user()->achievements)) }}</span>
                    @endif
                </a>
                <a href="{{ route('athlete.academy') }}" class="nav-item {{ request()->routeIs('athlete.academy') ? 'active' : '' }}">
                    <i class="fas fa-graduation-cap"></i> Academy
                    @if(Auth::user()->academy)
                        <span class="badge bg-primary ms-auto"><i class="fas fa-check"></i></span>
                    @endif
                </a>
                <a href="{{ route('athlete.coach') }}" class="nav-item {{ request()->routeIs('athlete.coach') ? 'active' : '' }}">
                    <i class="fas fa-user-tie"></i> Coach
                    @if(Auth::user()->coach)
                        <span class="badge bg-primary ms-auto"><i class="fas fa-check"></i></span>
                    @endif
                </a>
                <a href="{{ route('athlete.events') }}" class="nav-item {{ request()->routeIs('athlete.events') ? 'active' : '' }}">
                    <i class="fas fa-calendar-alt"></i> Events
                </a>
                <a href="#" class="nav-item">
                    <i class="fas fa-dumbbell"></i> Training
                </a>
                <a href="#" class="nav-item">
                    <i class="fas fa-headset"></i> Support
                </a>
                
                <div class="logout-section">
                    <form method="POST" action="{{ route('logout') }}" id="logoutForm">
                        @csrf
                        <button type="submit" class="logout-btn">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            @include('components.universal-toast')
            @yield('content')
            
            <!-- Footer -->
            <footer class="main-footer">
                <div class="footer-content">
                    <div class="footer-brand">
                        <div class="d-flex align-items-center">
                            <div class="brand-icon">
                                <img src="{{ asset('images/bssalogo73.png') }}" alt="BSSA Logo" onerror="this.onerror=null; this.parentElement.innerHTML='<i class=\'fas fa-shield-alt\'></i>';">
                            </div>
                            <div class="ms-3">
                                <h6 class="mb-0">Bihar Sports Repository</h6>
                                <small>Athlete Portal</small>
                            </div>
                        </div>
                    </div>
                    <div class="footer-info">
                        <div class="footer-links">
                            <span>© {{ date('Y') }} All rights reserved</span>
                            <span>•</span>
                            <span>Powered by CodeSportStudio</span>
                            <span>•</span>
                            <span>SSL Secured</span>
                            <span>•</span>
                            <span>v1.0</span>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Smooth sidebar toggle with loading states
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const isOpen = sidebar.classList.contains('show');
            
            if (isOpen) {
                sidebar.style.transform = 'translateX(-100%)';
                overlay.classList.remove('show');
                setTimeout(() => sidebar.classList.remove('show'), 300);
            } else {
                sidebar.classList.add('show');
                sidebar.style.transform = 'translateX(0)';
                overlay.classList.add('show');
            }
        }

        function closeSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            sidebar.style.transform = 'translateX(-100%)';
            overlay.classList.remove('show');
            setTimeout(() => sidebar.classList.remove('show'), 300);
        }

        // Auto-close sidebar on window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                closeSidebar();
            }
        });

        // Smooth page transitions
        document.addEventListener('DOMContentLoaded', function() {
            // Add loading class during navigation
            const links = document.querySelectorAll('a[href]:not([href^="#"]):not([href^="javascript:"])');
            links.forEach(link => {
                link.addEventListener('click', function(e) {
                    if (this.hostname === window.location.hostname) {
                        document.body.classList.add('loading');
                    }
                });
            });

            // Remove loading class when page loads
            window.addEventListener('load', function() {
                document.body.classList.remove('loading');
            });

            // Smooth scroll for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });

            // Enhanced form interactions
            const formControls = document.querySelectorAll('.form-control, .form-select');
            formControls.forEach(control => {
                control.addEventListener('focus', function() {
                    this.parentElement.classList.add('focused');
                });
                
                control.addEventListener('blur', function() {
                    this.parentElement.classList.remove('focused');
                });
            });

            // Countdown timer animation (if exists)
            const countdownNumbers = document.querySelectorAll('.countdown-number');
            if (countdownNumbers.length > 0) {
                setInterval(() => {
                    countdownNumbers.forEach(num => {
                        num.style.transform = 'scale(1.05)';
                        setTimeout(() => {
                            num.style.transform = 'scale(1)';
                        }, 200);
                    });
                }, 1000);
            }

            // Card hover effects
            const cards = document.querySelectorAll('.status-card, .achievement-card, .events-panel');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-4px)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });

        // Performance optimization: Debounced resize handler
        let resizeTimeout;
        window.addEventListener('resize', function() {
            clearTimeout(resizeTimeout);
            resizeTimeout = setTimeout(function() {
                // Handle responsive adjustments
                const sidebar = document.getElementById('sidebar');
                if (window.innerWidth > 1200 && sidebar) {
                    sidebar.style.transform = '';
                    sidebar.classList.remove('show');
                }
            }, 250);
        });
    </script>
    
    @yield('scripts')
</body>
</html>