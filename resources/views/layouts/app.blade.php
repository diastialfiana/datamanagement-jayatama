<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Jayatama Database System')</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-red: #dc3545;
            --light-red: #ffeaea;
            --white: #ffffff;
            --light-gray: #f8f9fa;
            --medium-gray: #e9ecef;
            --dark-gray: #6c757d;
            --sidebar-width: 280px;
            --transition-speed: 0.3s;
        }
        
        * {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background-color: var(--light-gray);
            color: #333333;
            min-height: 100vh;
            overflow-x: hidden;
            line-height: 1.5;
        }
        
        /* Sidebar Styling */
        .sidebar-wrapper {
            width: var(--sidebar-width);
            background: var(--white);
            color: #333333;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            box-shadow: 3px 0 15px rgba(220, 53, 69, 0.08);
            transition: transform var(--transition-speed);
            display: flex;
            flex-direction: column;
            justify-content: space-between; /* Ensures footer stays at bottom */
            border-right: 1px solid var(--medium-gray);
        }
        
        .sidebar-header {
            padding: 30px 25px;
            border-bottom: 1px solid var(--medium-gray);
            text-align: left;
            background: var(--white);
        }
        
        .sidebar-header .logo {
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 1.4rem;
            font-weight: 700;
            color: #333333;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .sidebar-header .logo:hover {
            transform: translateX(5px);
        }
        
        .sidebar-header .logo-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--primary-red);
            padding: 12px;
            border-radius: 12px;
            color: var(--white);
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.2);
            position: relative;
            overflow: hidden;
        }
        
        .sidebar-header .logo-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            filter: brightness(0) invert(1); /* Make logo white */
        }
        
        .sidebar-header .logo-icon .fa-database {
            font-size: 1.5rem;
        }
        
        .logo-text {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }
        
        .logo-main {
            font-size: 1.3rem;
            font-weight: 700;
            line-height: 1.2;
            color: #333333;
            letter-spacing: -0.2px;
        }
        
        .logo-sub {
            font-size: 0.85rem;
            font-weight: 400;
            color: var(--dark-gray);
            margin-top: 2px;
            letter-spacing: 0.3px;
        }
        
        .sidebar-nav {
            padding: 25px 0;
            flex: 1;
            overflow-y: auto;
            max-height: calc(100vh - 350px); /* Batasi tinggi navigasi */
        }
        
        .nav-item {
            margin: 4px 20px;
        }
        
        .nav-link {
            color: #555555;
            padding: 14px 18px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 14px;
            font-weight: 500;
            transition: all var(--transition-speed);
            text-decoration: none;
            border: 1px solid transparent;
        }
        
        .nav-link:hover {
            color: var(--primary-red);
            background: var(--light-red);
            transform: translateX(8px);
            border-color: rgba(220, 53, 69, 0.2);
        }
        
        .nav-link.active {
            color: var(--primary-red);
            background: var(--light-red);
            font-weight: 600;
            border-color: rgba(220, 53, 69, 0.3);
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.08);
        }
        
        .nav-link i {
            width: 24px;
            text-align: center;
            font-size: 1.1rem;
            opacity: 0.9;
        }
        
        .sidebar-footer {
            padding: 25px;
            border-top: 1px solid var(--medium-gray);
            background: var(--white);
            margin-top: auto; /* Pastikan footer selalu di bawah */
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .user-avatar {
            width: 44px;
            height: 44px;
            background: var(--primary-red);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: var(--white);
            box-shadow: 0 4px 8px rgba(220, 53, 69, 0.2);
        }
        
        .user-details {
            flex: 1;
        }
        
        .user-name {
            font-weight: 600;
            font-size: 0.95rem;
            color: #333333;
            line-height: 1.3;
        }
        
        .user-role {
            font-size: 0.8rem;
            color: var(--dark-gray);
            margin-top: 2px;
        }
        
        .footer-section {
            border-top: 1px solid var(--medium-gray);
            padding-top: 20px;
            margin-top: 20px;
        }
        
        .company-info {
            text-align: center;
        }
        
        .company-name {
            font-size: 0.85rem;
            color: var(--dark-gray);
            font-weight: 500;
            margin-bottom: 5px;
        }
        
        .copyright {
            font-size: 0.75rem;
            color: var(--dark-gray);
            opacity: 0.8;
        }
        
        /* Main Content Styling */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: margin-left var(--transition-speed);
            background-color: var(--white);
        }
        
        .content-wrapper {
            padding: 35px 40px;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        /* Alerts Styling */
        .alert-container {
            position: fixed;
            top: 25px;
            right: 25px;
            z-index: 1050;
            max-width: 420px;
        }
        
        .alert {
            border-radius: 12px;
            border: 1px solid var(--medium-gray);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
            padding: 18px 22px;
            margin-bottom: 15px;
            animation: slideIn 0.3s ease-out;
            background: var(--white);
        }
        
        .alert-success {
            border-left: 5px solid #198754;
        }
        
        .alert-danger {
            border-left: 5px solid var(--primary-red);
        }
        
        .alert-info {
            border-left: 5px solid #0dcaf0;
        }
        
        .alert-warning {
            border-left: 5px solid #ffc107;
        }
        
        .alert i {
            margin-right: 12px;
            font-size: 1.1rem;
        }
        
        .alert-success i {
            color: #198754;
        }
        
        .alert-danger i {
            color: var(--primary-red);
        }
        
        .alert-info i {
            color: #0dcaf0;
        }
        
        .alert-warning i {
            color: #ffc107;
        }
        
        /* Responsive Design */
        @media (max-width: 992px) {
            .sidebar-wrapper {
                transform: translateX(-100%);
            }
            
            .sidebar-wrapper.active {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .sidebar-toggle {
                display: block;
                position: fixed;
                top: 25px;
                left: 25px;
                z-index: 999;
                background: var(--primary-red);
                color: var(--white);
                border: none;
                width: 48px;
                height: 48px;
                border-radius: 12px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1.3rem;
                box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
                transition: all 0.3s ease;
            }
            
            .sidebar-toggle:hover {
                transform: scale(1.05);
            }
        }
        
        @media (min-width: 993px) {
            .sidebar-toggle {
                display: none;
            }
        }
        
        /* Animations */
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        /* Scrollbar Styling */
        .sidebar-nav::-webkit-scrollbar {
            width: 6px;
        }
        
        .sidebar-nav::-webkit-scrollbar-track {
            background: var(--light-gray);
            border-radius: 10px;
        }
        
        .sidebar-nav::-webkit-scrollbar-thumb {
            background: rgba(220, 53, 69, 0.4);
            border-radius: 10px;
        }
        
        .sidebar-nav::-webkit-scrollbar-thumb:hover {
            background: rgba(220, 53, 69, 0.6);
        }
        
        /* Logout Button */
        .logout-btn {
            color: #555555;
            padding: 14px 18px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 14px;
            font-weight: 500;
            transition: all var(--transition-speed);
            text-decoration: none;
            background: none;
            border: 1px solid transparent;
            width: 100%;
            text-align: left;
            cursor: pointer;
        }
        
        .logout-btn:hover {
            color: var(--primary-red);
            background: var(--light-red);
            transform: translateX(8px);
            border-color: rgba(220, 53, 69, 0.2);
        }
        
        .logout-btn i {
            width: 24px;
            text-align: center;
            font-size: 1.1rem;
            opacity: 0.9;
        }
        
        /* Badge Styling */
        .badge-red {
            background: var(--primary-red);
            color: var(--white);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.3px;
        }
        
        .badge-light {
            background: var(--light-gray);
            color: #555555;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.3px;
        }
        
        /* Typography Improvements */
        h1, h2, h3, h4, h5, h6 {
            font-weight: 600;
            line-height: 1.3;
            color: #333333;
            letter-spacing: -0.2px;
        }
        
        .text-muted {
            color: var(--dark-gray) !important;
            letter-spacing: 0.2px;
        }
        
        /* Button Styling */
        .btn-primary {
            background: var(--primary-red);
            border-color: var(--primary-red);
            border-radius: 8px;
            padding: 10px 24px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background: #c82333;
            border-color: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(220, 53, 69, 0.25);
        }
        
        .btn-outline-primary {
            color: var(--primary-red);
            border-color: var(--primary-red);
            border-radius: 8px;
            padding: 10px 24px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-outline-primary:hover {
            background: var(--primary-red);
            border-color: var(--primary-red);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(220, 53, 69, 0.15);
        }
        
        /* Form Controls */
        .form-control {
            border-radius: 8px;
            border: 1px solid var(--medium-gray);
            padding: 10px 16px;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }
        
        .form-control:focus {
            border-color: var(--primary-red);
            box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.1);
        }
        
        /* Card Styling */
        .card {
            border-radius: 12px;
            border: 1px solid var(--medium-gray);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            border-color: rgba(220, 53, 69, 0.2);
        }
        
        .card-header {
            background: var(--white);
            border-bottom: 1px solid var(--medium-gray);
            padding: 18px 24px;
            font-weight: 600;
            color: #333333;
        }
        
        .card-body {
            padding: 24px;
        }
        
        /* Table Styling */
        .table {
            color: #333333;
        }
        
        .table thead th {
            border-bottom: 2px solid var(--medium-gray);
            font-weight: 600;
            color: #333333;
            padding: 14px 16px;
        }
        
        .table tbody td {
            padding: 14px 16px;
            vertical-align: middle;
            border-color: var(--medium-gray);
        }
        
        .table tbody tr:hover {
            background-color: var(--light-red);
        }
        
        /* Mobile Header Styles */
        .mobile-header {
            background: white;
            padding: 15px 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 999;
            height: 70px;
        }
        
        .sidebar-toggle-btn {
            background: var(--primary-red);
            color: var(--white);
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            box-shadow: 0 4px 10px rgba(220, 53, 69, 0.2);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .sidebar-toggle-btn:hover {
            transform: scale(1.05);
        }

        .mobile-logo-container {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .mobile-logo-img {
            width: 32px;
            height: 32px;
            object-fit: contain;
            border-radius: 6px;
        }

        .mobile-logo-text {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        @media (max-width: 992px) {
            .main-content {
                padding-top: 70px;
            }
            .sidebar-toggle {
                display: none;
            }
        }
        
        /* Logo fallback */
        .logo-icon.fallback {
            background: var(--primary-red);
        }
        
        .logo-icon.fallback i {
            font-size: 1.5rem;
            color: white;
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <!-- Mobile Toggle Button (Replaced by Header) -->
    <header class="mobile-header d-flex justify-content-between align-items-center d-lg-none">
        <div class="d-flex align-items-center gap-3">
            <button class="sidebar-toggle-btn" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
            <a href="{{ route('dashboard') }}" class="mobile-logo text-decoration-none text-dark">
                <div class="mobile-logo-container">
                    <img src="{{ asset('images/jayatama-logo.png') }}" 
                         alt="Jayatama Logo" 
                         class="mobile-logo-img"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <div class="logo-icon fallback" style="display: none;">
                        <i class="fas fa-database"></i>
                    </div>
                    <div class="mobile-logo-text">
                        <div class="fw-bold">Jayatama</div>
                        <div class="small text-muted" style="font-size: 0.7rem;">Database System</div>
                    </div>
                </div>
            </a>
        </div>
    </header>
    
    <!-- Sidebar -->
    @auth
    <aside class="sidebar-wrapper" id="sidebar">
        <div class="sidebar-header">
            <a href="{{ route('dashboard') }}" class="logo">
                <div class="logo-icon">
                    <img src="{{ asset('images/jayatama-logo.png') }}" 
                         alt="Jayatama Logo" 
                         onerror="this.style.display='none'; this.parentElement.classList.add('fallback');">
                    <i class="fas fa-database" style="display: none;"></i>
                </div>
                <div class="logo-text">
                    <div class="logo-main">Jayatama</div>
                    <div class="logo-sub">Database System</div>
                </div>
            </a>
        </div>
        
        <div class="sidebar-nav">
            <div class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') || request()->routeIs('home') ? 'active' : '' }}" 
                   href="{{ route('dashboard') }}">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </div>
            
            <div class="nav-item">
                <a class="nav-link {{ request()->routeIs('documents.*') ? 'active' : '' }}" 
                   href="{{ route('documents.index') }}">
                    <i class="fas fa-folder-open"></i>
                    <span>Dokumen</span>
                </a>
            </div>

            @if(auth()->user()->isSuperAdmin())
            <div class="nav-item mt-3 mb-1">
                <small class="text-muted ms-3 text-uppercase fw-bold" style="font-size: 0.7rem;">Admin Tools</small>
            </div>
            <div class="nav-item">
                <a class="nav-link {{ request()->routeIs('users.reset-password') ? 'active' : '' }}" 
                   href="{{ route('users.reset-password') }}">
                    <i class="fas fa-key"></i>
                    <span>Reset Password</span>
                </a>
            </div>
            <div class="nav-item">
                <a class="nav-link {{ request()->routeIs('password.change.form') ? 'active' : '' }}" 
                   href="{{ route('password.change.form') }}">
                    <i class="fas fa-lock"></i>
                    <span>Ganti Password</span>
                </a>
            </div>
            @endif
        </div>
        
        <div class="sidebar-footer">
            <div class="user-info">
                <div class="user-avatar">
                    @if(auth()->user()->isSuperAdmin())
                        <i class="fas fa-user-shield"></i>
                    @else
                        <i class="fas fa-user"></i>
                    @endif
                </div>
                <div class="user-details">
                    <div class="user-name">{{ auth()->user()->name }}</div>
                    <div class="user-role">{{ auth()->user()->isSuperAdmin() ? 'Administrator' : 'User' }}</div>
                </div>
            </div>
            
            <button class="logout-btn" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </button>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
            
            <!-- Added margin for spacing -->
            <div class="footer-section">
                <div class="company-info">
                    <div class="company-name">PT Jasa Swadaya Utama</div>
                    <div class="copyright">© {{ date('Y') }}</div>
                </div>
            </div>
        </div>
    </aside>
    @endauth
    
    <!-- Main Content -->
    <main class="main-content" id="mainContent">
        <div class="content-wrapper">
            <!-- Alert Container -->
            <div class="alert-container">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle"></i>
                            <div class="flex-grow-1 ms-2">{{ session('success') }}</div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-exclamation-circle"></i>
                            <div class="flex-grow-1 ms-2">{{ session('error') }}</div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    </div>
                @endif
                
                @if(session('info'))
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-info-circle"></i>
                            <div class="flex-grow-1 ms-2">{{ session('info') }}</div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    </div>
                @endif
                
                @if(session('warning'))
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-exclamation-triangle"></i>
                            <div class="flex-grow-1 ms-2">{{ session('warning') }}</div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    </div>
                @endif
            </div>
            
            <!-- Page Content -->
            @yield('content')
        </div>
    </main>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Mobile sidebar toggle
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        
        if (sidebarToggle && sidebar) {
            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.toggle('active');
                sidebarToggle.innerHTML = sidebar.classList.contains('active') 
                    ? '<i class="fas fa-times"></i>' 
                    : '<i class="fas fa-bars"></i>';
            });
            
            // Close sidebar when clicking outside on mobile
            document.addEventListener('click', (e) => {
                if (window.innerWidth < 992) {
                    if (!sidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
                        sidebar.classList.remove('active');
                        sidebarToggle.innerHTML = '<i class="fas fa-bars"></i>';
                    }
                }
            });
        }
        
        // Auto-dismiss alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(() => {
                const alerts = document.querySelectorAll('.alert');
                alerts.forEach(alert => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                });
            }, 5000);
        });
        
        // Active link indicator
        document.addEventListener('DOMContentLoaded', function() {
            const currentPath = window.location.pathname;
            const navLinks = document.querySelectorAll('.nav-link');
            
            navLinks.forEach(link => {
                if (link.getAttribute('href') === currentPath) {
                    link.classList.add('active');
                }
            });
        });
        
        // Smooth scroll to top on page change
        document.addEventListener('DOMContentLoaded', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
        
        // Prevent form resubmission on page refresh
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }
        
        // Add active class based on current URL
        document.addEventListener('DOMContentLoaded', function() {
            const currentUrl = window.location.href;
            const navLinks = document.querySelectorAll('.nav-link');
            
            navLinks.forEach(link => {
                const linkUrl = link.href;
                if (currentUrl === linkUrl || currentUrl.startsWith(linkUrl + '/')) {
                    link.classList.add('active');
                }
            });
        });
        
        // Handle logo fallback
        document.addEventListener('DOMContentLoaded', function() {
            // Desktop logo fallback
            const desktopLogo = document.querySelector('.sidebar-header .logo-icon img');
            if (desktopLogo) {
                desktopLogo.addEventListener('error', function() {
                    this.style.display = 'none';
                    this.parentElement.classList.add('fallback');
                    const icon = this.nextElementSibling;
                    if (icon) {
                        icon.style.display = 'block';
                    }
                });
            }
            
            // Mobile logo fallback
            const mobileLogo = document.querySelector('.mobile-logo-img');
            if (mobileLogo) {
                mobileLogo.addEventListener('error', function() {
                    this.style.display = 'none';
                    const fallbackIcon = this.nextElementSibling;
                    if (fallbackIcon) {
                        fallbackIcon.style.display = 'flex';
                    }
                });
            }
        });
        
        // Handle logo loading
        window.addEventListener('load', function() {
            console.log('Logo URL sidebar:', document.querySelector('.sidebar-header .logo-icon img')?.src);
            console.log('Logo URL mobile:', document.querySelector('.mobile-logo-img')?.src);
        });
    </script>
    
    @stack('scripts')
    @include('components.webcam-modal')
    @include('components.file-preview-modal')
</body>
</html>