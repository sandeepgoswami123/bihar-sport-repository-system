<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Bihar Sports Repository - Sports Management System')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        
        .backdrop-blur {
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }
        
        .floating-card {
            animation: float 3s ease-in-out infinite;
        }
        
        .floating-card:nth-child(2) {
            animation-delay: -1s;
        }
        
        .floating-card:nth-child(3) {
            animation-delay: -2s;
        }
        
        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-10px);
            }
        }
        
        .hero-graphic {
            animation: pulse 4s ease-in-out infinite;
        }
        
        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }
        
        .btn {
            transition: all 0.3s ease;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        
        .card {
            transition: all 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
        
        /* Header Styles */
        .top-bar {
            transition: all 0.3s ease;
        }
        
        .hover-gold:hover {
            color: #ffd700 !important;
            transform: scale(1.1);
            transition: all 0.3s ease;
        }
        
        .main-navbar {
            transition: all 0.3s ease;
        }
        
        .main-navbar.scrolled {
            background: rgba(30, 60, 114, 0.95) !important;
            backdrop-filter: blur(15px);
            box-shadow: 0 4px 30px rgba(0,0,0,0.2);
            top: 0 !important;
        }
        
        .nav-link-custom {
            position: relative;
            transition: all 0.3s ease;
            border-radius: 8px;
        }
        
        .nav-link-custom:hover {
            color: #ffd700 !important;
            background: rgba(255, 215, 0, 0.1) !important;
            transform: translateY(-2px);
        }
        
        .nav-link-custom::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: #ffd700;
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }
        
        .nav-link-custom:hover::after {
            width: 80%;
        }
        
        .btn-custom {
            transition: all 0.3s ease;
            border-radius: 25px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }
        
        .brand-logo {
            transition: all 0.3s ease;
        }
        
        .navbar-brand:hover .brand-logo {
            transform: rotate(5deg) scale(1.05);
        }
        
        .navbar-toggler {
            border: 1px solid rgba(255, 215, 0, 0.5);
        }
        
        .navbar-toggler:focus {
            box-shadow: 0 0 0 0.2rem rgba(255, 215, 0, 0.25);
        }
        
        @media (max-width: 768px) {
            .top-bar {
                display: none !important;
            }
            
            .main-navbar {
                top: 0 !important;
                background: rgba(30, 60, 114, 0.95) !important;
            }
            
            .display-4 {
                font-size: 2rem;
            }
            
            .hero-graphic {
                width: 280px !important;
                height: 280px !important;
            }
            
            .hero-graphic i {
                font-size: 5rem !important;
            }
            
            .floating-card {
                display: none;
            }
            
            .hero-content {
                text-align: center;
                margin-bottom: 2rem;
            }
        }
        
        @media (max-width: 576px) {
            .display-4 {
                font-size: 1.8rem;
            }
            
            .lead {
                font-size: 1rem;
            }
            
            .hero-graphic {
                width: 250px !important;
                height: 250px !important;
            }
            
            .hero-graphic i {
                font-size: 4rem !important;
            }
        }
    </style>
</head>
<body>
    @include('components.universal-toast')
    @yield('content')
    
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
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Enhanced navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.main-navbar');
            const topBar = document.querySelector('.top-bar');
            
            if (navbar) {
                if (window.scrollY > 80) {
                    navbar.classList.add('scrolled');
                    if (topBar) topBar.style.display = 'none';
                } else {
                    navbar.classList.remove('scrolled');
                    if (topBar) topBar.style.display = 'block';
                }
            }
        });
        
        // Active nav link highlighting
        document.addEventListener('DOMContentLoaded', function() {
            const navLinks = document.querySelectorAll('.nav-link-custom');
            const sections = document.querySelectorAll('section[id]');
            
            function highlightNavLink() {
                let current = '';
                sections.forEach(section => {
                    const sectionTop = section.offsetTop - 100;
                    if (window.scrollY >= sectionTop) {
                        current = section.getAttribute('id');
                    }
                });
                
                navLinks.forEach(link => {
                    link.classList.remove('active');
                    if (link.getAttribute('href') === '#' + current) {
                        link.classList.add('active');
                    }
                });
            }
            
            window.addEventListener('scroll', highlightNavLink);
        });
        
        // Smooth scrolling for anchor links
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