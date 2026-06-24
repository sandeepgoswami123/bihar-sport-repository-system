<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Denied</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .permission-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }
        .permission-content {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            max-width: 500px;
            width: 90%;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            animation: slideIn 0.3s ease-out;
        }
        @keyframes slideIn {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .permission-icon {
            font-size: 4rem;
            color: #dc3545;
            margin-bottom: 1rem;
        }
        .permission-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 1rem;
        }
        .permission-message {
            color: #666;
            margin-bottom: 2rem;
            line-height: 1.5;
        }
        .permission-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
        }
        .btn-permission {
            padding: 0.75rem 2rem;
            border-radius: 8px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s;
        }
        .btn-primary-permission {
            background: #007bff;
            color: white;
            border: none;
        }
        .btn-primary-permission:hover {
            background: #0056b3;
            transform: translateY(-1px);
        }
        .btn-secondary-permission {
            background: #6c757d;
            color: white;
            border: none;
        }
        .btn-secondary-permission:hover {
            background: #545b62;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>
    <div class="permission-modal">
        <div class="permission-content">
            <div class="permission-icon">
                <i class="fas fa-shield-alt"></i>
            </div>
            <div class="permission-title">Permission Denied</div>
            <div class="permission-message">
                {{ $message ?? 'You do not have access to this action.' }}
            </div>
            <div class="permission-buttons">
                <button onclick="goBack()" class="btn-permission btn-secondary-permission">
                    <i class="fas fa-arrow-left me-2"></i>Go Back
                </button>
                <a href="{{ route('admin.dashboard') }}" class="btn-permission btn-primary-permission">
                    <i class="fas fa-home me-2"></i>Dashboard
                </a>
            </div>
        </div>
    </div>

    <script>
        function goBack() {
            if (window.history.length > 1) {
                window.history.back();
            } else {
                window.location.href = '{{ route("admin.dashboard") }}';
            }
        }

        // Auto-redirect after 10 seconds
        setTimeout(() => {
            goBack();
        }, 10000);

        // Handle AJAX requests
        if (window.parent !== window) {
            window.parent.postMessage({
                type: 'permission_denied',
                message: '{{ $message ?? "You do not have access to this action." }}'
            }, '*');
        }
    </script>
</body>
</html>