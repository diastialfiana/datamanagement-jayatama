@extends('layouts.app')

@section('title', 'Login - Upload System')

@section('content')
<div class="container-fluid login-background">
    <div class="container d-flex align-items-center justify-content-center" style="min-height: 95vh;">
        <div class="glass-card mx-auto">
            <div class="row g-0 align-items-stretch">
               <!-- Left Panel - Login Form -->
                <div class="col-md-7">
                    <div class="login-form-panel p-4 p-md-5 h-100 d-flex flex-column">
                        <!-- Header -->
                        <div class="text-center mb-5">
                            <div class="logo-container mb-4">
                                <img src="{{ asset('images/jayatama-logo.png') }}" 
                                    alt="Jayatama Logo" 
                                    class="company-logo me-3"
                                    onerror="this.onerror=null; this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjQwIiBoZWlnaHQ9IjQwIiByeD0iOCIgZmlsbD0iI2U3NGMzYyIvPgo8dGV4dCB4PSIyMCIgeT0iMjAiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxNCIgZmlsbD0id2hpdGUiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj5KPC90ZXh0Pgo8L3N2Zz4K';">
                                <div class="d-inline-block text-start">
                                    <h1 class="h4 fw-bold mb-0 text-dark">
                                        JAYATAMA <span class="text-danger">DATA MASTER</span>
                                    </h1>
                                    <div class="text-center mt-1">
                                        <p class="text-muted small mb-0 letter-spacing-1">Document Management System</p>
                                    </div>
                                </div>
                            </div>
                            <h2 class="h3 fw-bold text-dark mb-3">Selamat Datang Kembali</h2>
                            <p class="text-muted mb-4">Masukkan kredensial Anda untuk mengakses sistem</p>
                        </div>
                        <!-- Login Form -->
                        <div class="flex-grow-1 d-flex flex-column justify-content-center">
                            <form method="POST" action="{{ route('login') }}" class="needs-validation" novalidate>
                                @csrf

                                <!-- Email Field -->
                                <div class="form-group mb-4">
                                    <label for="email" class="form-label small fw-medium text-dark mb-2 d-block">
                                        <i class="fas fa-envelope me-2 text-dark"></i>Alamat Email
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white border border-end-0 border-dark-subtle">
                                            <i class="fas fa-user text-dark"></i>
                                        </span>
                                        <input id="email" type="email" 
                                               class="form-control ps-3 border-start-0 @error('email') is-invalid @enderror" 
                                               name="email" 
                                               value="{{ old('email') }}" 
                                               required 
                                               autocomplete="email" 
                                               autofocus
                                               placeholder="email@jayatama.co.id">
                                        @error('email')
                                            <div class="invalid-feedback d-block">
                                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Password Field -->
                                <div class="form-group mb-4">
                                    <label for="password" class="form-label small fw-medium text-dark mb-2 d-block">
                                        <i class="fas fa-lock me-2 text-dark"></i>Kata Sandi
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white border border-end-0 border-dark-subtle">
                                            <i class="fas fa-key text-dark"></i>
                                        </span>
                                        <input id="password" type="password" 
                                               class="form-control ps-3 border-start-0 @error('password') is-invalid @enderror" 
                                               name="password" 
                                               required 
                                               autocomplete="current-password"
                                               placeholder="••••••••">
                                        <button class="btn btn-outline-dark border border-start-0" type="button" id="togglePassword">
                                        </button>
                                        @error('password')
                                            <div class="invalid-feedback d-block">
                                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Remember & Forgot -->
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                        <label class="form-check-label small text-dark" for="remember">
                                            <i class="fas fa-check-circle me-1"></i>Ingat Saya
                                        </label>
                                    </div>
                                    @if (Route::has('password.request'))
                                        <a class="small text-decoration-none text-danger fw-medium" href="{{ route('password.request') }}">
                                            <i class="fas fa-key me-1"></i>Lupa Password?
                                        </a>
                                    @endif
                                </div>

                                <!-- Submit Button -->
                                <div class="mb-4">
                                    <button type="submit" class="btn btn-login w-100 py-3 fw-medium shadow-sm">
                                        <i class="fas fa-sign-in-alt me-2"></i>Masuk ke Sistem
                                    </button>
                                </div>

                                <!-- Demo Notice -->
                                <div class="alert alert-light border border-dark-subtle small p-3">
                                    <div class="d-flex align-items-center">
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Right Panel - Quick Access -->
                <div class="col-md-5">
                    <div class="quick-access-panel p-4 p-md-5 h-100 d-flex flex-column justify-content-center text-center">
                        <!-- Panel Header -->
                        <div class="mb-5">
                            <div class="feature-icon-container mx-auto mb-4">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <h3 class="h5 fw-bold text-white mb-3">Akses Cepat</h3>
                            <p class="text-white-75 small mb-0">Login cepat dengan akun</p>
                        </div>

                        <!-- Demo Buttons -->
                        <div class="demo-buttons d-grid gap-3 mb-5">
                            <button type="button" class="btn btn-demo-admin py-3" onclick="fillAdminCredentials()">
                                <div class="d-flex align-items-center justify-content-center">
                                    <i class="fas fa-user-shield fs-5 me-3"></i>
                                    <div class="text-start">
                                        <div class="fw-semibold">Administrator</div>
                                        <small class="text-muted">admin@jayatama.co.id</small>
                                    </div>
                                </div>
                            </button>
                            
                            <button type="button" class="btn btn-demo-user py-3" onclick="fillUserCredentials()">
                                <div class="d-flex align-items-center justify-content-center">
                                    <i class="fas fa-users fs-5 me-3"></i>
                                    <div class="text-start">
                                        <div class="fw-semibold">User Staff</div>
                                        <small class="text-white-75">user@jayatama.co.id</small>
                                    </div>
                                </div>
                            </button>
                        </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Base Styles */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }

    .login-background {
        background: linear-gradient(135deg, #f5f7fa 0%, #e4e7eb 100%);
        min-height: 100vh;
        padding: 20px;
    }

    /* FIX: Override Layout Wrapper Styles */
    .main-content {
        margin-left: 0 !important;
        background: transparent !important;
    }

    .content-wrapper {
        padding: 0 !important;
        max-width: none !important;
        margin: 0 !important;
    }

    .sidebar-toggle {
        display: none !important;
    }

    /* Glass Card Container */
    .glass-card {
        background: white;
        border-radius: 24px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        border: 1px solid rgba(0, 0, 0, 0.08);
        overflow: hidden;
        max-width: 1100px;
        width: 100%;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .glass-card:hover {
        box-shadow: 0 25px 70px rgba(0, 0, 0, 0.18);
        transform: translateY(-5px);
    }

    /* Left Panel - Login Form */
    .login-form-panel {
        background: white;
        position: relative;
    }

    /* Logo Styling */
    .logo-container {
        display: inline-flex;
        align-items: center;
        padding: 1rem 1.8rem;
        background: linear-gradient(135deg, rgba(220, 53, 69, 0.03) 0%, rgba(0, 0, 0, 0.01) 100%);
        border-radius: 16px;
        border: 1px solid rgba(220, 53, 69, 0.08);
        max-width: fit-content;
        margin: 0 auto;
        backdrop-filter: blur(10px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }

    .logo-container:hover {
        border-color: rgba(220, 53, 69, 0.2);
        box-shadow: 0 6px 20px rgba(220, 53, 69, 0.1);
    }

    .company-logo {
        width: 45px;
        height: 45px;
        object-fit: contain;
        filter: drop-shadow(0 3px 6px rgba(0, 0, 0, 0.1));
        border-radius: 8px;
        transition: transform 0.3s ease;
    }

    .logo-container:hover .company-logo {
        transform: scale(1.05);
    }

    .logo-container h1 {
        font-size: 1.7rem;
        line-height: 1.3;
        font-weight: 700;
        letter-spacing: -0.3px;
        color: #1a1a1a;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
    }

    .logo-container .text-danger {
        color: #dc3545 !important;
        font-weight: 800;
    }

    .logo-container p {
        font-size: 0.85rem;
        font-weight: 400;
        color: #6c757d;
        letter-spacing: 0.8px;
        text-transform: uppercase;
    }

    /* Typography Improvements */
    .text-muted {
        color: #6c757d !important;
    }

    .text-dark {
        color: #212529 !important;
        font-weight: 600;
    }

    .text-danger {
        color: #dc3545 !important;
    }

    .letter-spacing-1 {
        letter-spacing: 0.5px;
    }

    .opacity-75 {
        opacity: 0.75;
    }

    /* Form Styling */
    .form-group {
        margin-bottom: 1.8rem;
    }

    .form-label {
        font-size: 0.9rem;
        font-weight: 500;
        color: #2d3748;
    }

    .input-group {
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.03);
    }

    .input-group:focus-within {
        border-color: #dc3545;
        box-shadow: 0 0 0 4px rgba(220, 53, 69, 0.15);
        transform: translateY(-2px);
    }

    .input-group-text {
        background-color: white;
        border: 1px solid #e2e8f0;
        padding: 0.85rem 1rem;
        color: #4a5568;
    }

    .form-control {
        border: 1px solid #e2e8f0;
        border-left: none;
        padding: 0.85rem 1rem;
        font-size: 1rem;
        background: white;
        color: #2d3748;
        font-weight: 400;
    }

    .form-control:focus {
        box-shadow: none;
        background: white;
        border-color: #dc3545;
    }

    .form-control::placeholder {
        color: #a0aec0;
        font-weight: 300;
    }

    .border-dark-subtle {
        border-color: #e2e8f0 !important;
    }

    /* Password Toggle */
    #togglePassword {
        background: white;
        border: 1px solid #e2e8f0;
        border-left: none;
        color: #718096;
        transition: all 0.2s ease;
        padding: 0 1rem;
    }

    #togglePassword:hover {
        color: #dc3545;
        background: #f8f9fa;
        border-color: #dc3545;
    }

    /* Checkbox */
    .form-check-input {
        width: 1.2em;
        height: 1.2em;
        margin-top: 0.1em;
        border: 2px solid #cbd5e0;
        cursor: pointer;
    }

    .form-check-input:checked {
        background-color: #dc3545;
        border-color: #dc3545;
    }

    .form-check-input:focus {
        box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.15);
    }

    .form-check-label {
        cursor: pointer;
        color: #4a5568;
        font-weight: 400;
    }

    /* Login Button */
    .btn-login {
        background: linear-gradient(135deg, #dc3545 0%, #c53030 100%);
        border: none;
        border-radius: 14px;
        font-weight: 600;
        font-size: 1.05rem;
        padding: 1rem 2rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 6px 20px rgba(220, 53, 69, 0.25);
        color: white;
        letter-spacing: 0.5px;
        position: relative;
        overflow: hidden;
    }

    .btn-login::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 5px;
        height: 5px;
        background: rgba(255, 255, 255, 0.5);
        opacity: 0;
        border-radius: 100%;
        transform: scale(1, 1) translate(-50%);
        transform-origin: 50% 50%;
    }

    .btn-login:hover {
        background: linear-gradient(135deg, #c53030 0%, #b91c1c 100%);
        transform: translateY(-4px);
        box-shadow: 0 10px 30px rgba(220, 53, 69, 0.35);
        color: white;
    }

    .btn-login:active {
        transform: translateY(-1px);
        box-shadow: 0 4px 15px rgba(220, 53, 69, 0.25);
    }

    .btn-login:focus:not(:focus-visible) {
        outline: none;
    }

    /* Alert */
    .alert-light {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        font-size: 0.9rem;
        color: #2d3748;
        backdrop-filter: blur(10px);
    }

    /* Right Panel - Quick Access */
    .quick-access-panel {
        background: linear-gradient(135deg, #1a202c 0%, #2d3748 100%);
        position: relative;
        overflow: hidden;
    }

    .quick-access-panel::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23dc3545' fill-opacity='0.08' fill-rule='evenodd'/%3E%3C/svg%3E");
        opacity: 0.4;
    }

    .text-white-75 {
        color: rgba(255, 255, 255, 0.85) !important;
    }

    /* Feature Icon */
    .feature-icon-container {
        width: 90px;
        height: 90px;
        border-radius: 24px;
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(15px);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.2rem;
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.12);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        margin: 0 auto 1.5rem;
        transition: all 0.3s ease;
    }

    .feature-icon-container:hover {
        transform: translateY(-5px) scale(1.05);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.3);
        border-color: rgba(255, 255, 255, 0.2);
    }

    /* Demo Buttons */
    .btn-demo-admin, .btn-demo-user {
        border-radius: 14px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        padding: 1.2rem 1.5rem;
        border: 2px solid transparent;
        cursor: pointer;
        text-align: left;
        position: relative;
        overflow: hidden;
    }

    .btn-demo-admin {
        background: linear-gradient(135deg, #ffffff 0%, #f7fafc 100%);
        color: #2d3748;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
        border: 2px solid #e2e8f0;
    }

    .btn-demo-admin:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
        background: linear-gradient(135deg, #ffffff 0%, #ffffff 100%);
        color: #1a202c;
        border-color: #dc3545;
    }

    .btn-demo-admin:active {
        transform: translateY(-1px);
    }

    .btn-demo-admin i {
        color: #dc3545;
    }

    .btn-demo-user {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.08) 0%, rgba(255, 255, 255, 0.04) 100%);
        color: white;
        border: 2px solid rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
    }

    .btn-demo-user:hover {
        transform: translateY(-4px);
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.12) 0%, rgba(255, 255, 255, 0.06) 100%);
        border-color: #dc3545;
        box-shadow: 0 8px 25px rgba(220, 53, 69, 0.2);
        color: white;
    }

    .btn-demo-user:active {
        transform: translateY(-1px);
    }

    .btn-demo-user i {
        color: white;
    }

    .btn-demo-admin small,
    .btn-demo-user small {
        font-size: 0.8rem;
        opacity: 0.7;
        display: block;
        margin-top: 4px;
    }

    /* Features List */
    .features-list {
        text-align: left;
        max-width: 280px;
        margin: 0 auto;
        padding: 0 1rem;
    }

    .features-list div {
        padding: 0.5rem 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        transition: all 0.2s ease;
    }

    .features-list div:last-child {
        border-bottom: none;
    }

    .features-list div:hover {
        padding-left: 0.5rem;
    }

    .features-list i {
        transition: all 0.2s ease;
    }

    .features-list div:hover i {
        color: #dc3545 !important;
        transform: scale(1.2);
    }

    /* Divider */
    .divider-light {
        width: 80px;
        height: 3px;
        background: linear-gradient(90deg, rgba(220, 53, 69, 0.5) 0%, rgba(255, 255, 255, 0.3) 100%);
        border-radius: 3px;
        margin: 2rem auto;
    }

    /* Responsive Design */
    @media (max-width: 992px) {
        .glass-card {
            max-width: 800px;
        }
        
        .login-form-panel,
        .quick-access-panel {
            padding: 2.5rem !important;
        }
        
        .company-logo {
            width: 40px;
            height: 40px;
        }
    }

    @media (max-width: 768px) {
        .glass-card {
            margin: 1rem;
            border-radius: 20px;
        }
        
        .row.g-0 {
            flex-direction: column;
        }
        
        .col-md-7, .col-md-5 {
            width: 100%;
        }
        
        .quick-access-panel {
            padding: 3rem 2rem !important;
        }
        
        .login-form-panel {
            padding: 3rem 2rem !important;
        }
        
        .logo-container {
            padding: 0.8rem 1.2rem;
        }
        
        .logo-container h1 {
            font-size: 1.5rem;
        }
        
        .feature-icon-container {
            width: 80px;
            height: 80px;
            font-size: 2rem;
        }
    }

    @media (max-width: 576px) {
        .login-background {
            padding: 10px;
        }
        
        .glass-card {
            margin: 0.5rem;
            border-radius: 18px;
        }
        
        .login-form-panel,
        .quick-access-panel {
            padding: 2rem 1.5rem !important;
        }
        
        .logo-container {
            padding: 0.6rem 1rem;
        }
        
        .company-logo {
            width: 35px;
            height: 35px;
        }
        
        .logo-container h1 {
            font-size: 1.3rem;
        }
        
        .btn-login,
        .btn-demo-admin,
        .btn-demo-user {
            padding: 0.9rem 1.2rem;
        }
        
        .feature-icon-container {
            width: 70px;
            height: 70px;
            font-size: 1.8rem;
        }
        
        .input-group-text,
        .form-control {
            padding: 0.75rem 0.9rem;
        }
    }

    /* Animations */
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

    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }

    .glass-card {
        animation: fadeInUp 0.8s ease-out;
    }

    .login-form-panel {
        animation: fadeInUp 0.8s ease-out 0.1s both;
    }

    .quick-access-panel {
        animation: fadeInUp 0.8s ease-out 0.2s both;
    }

    .feature-icon-container {
        animation: float 6s ease-in-out infinite;
    }

    /* Utility Classes */
    .shadow-sm {
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06) !important;
    }

    .shadow-lg {
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.12) !important;
    }

    /* Focus Styles */
    *:focus {
        outline: 2px solid rgba(220, 53, 69, 0.3);
        outline-offset: 2px;
    }

    *:focus:not(:focus-visible) {
        outline: none;
    }

    /* Custom Scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
    }

    ::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb {
        background: #dc3545;
        border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: #c53030;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle password visibility
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        
        if (togglePassword && passwordInput) {
            togglePassword.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                this.innerHTML = type === 'password' 
                    ? '<i class="fas fa-eye"></i>' 
                    : '<i class="fas fa-eye-slash"></i>';
                this.setAttribute('aria-label', type === 'password' ? 'Show password' : 'Hide password');
            });
        }
        
        // Form validation
        const forms = document.querySelectorAll('.needs-validation');
        Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                    
                    // Add animation to invalid fields
                    const invalidFields = form.querySelectorAll(':invalid');
                    invalidFields.forEach(field => {
                        field.style.animation = 'shake 0.5s ease-in-out';
                        setTimeout(() => {
                            field.style.animation = '';
                        }, 500);
                    });
                }
                form.classList.add('was-validated');
            }, false);
        });
        
        // Fill demo credentials functions
        window.fillAdminCredentials = function() {
            const emailField = document.getElementById('email');
         
            
            if (emailField) {
                emailField.value = 'admin@jayatama.co.id';
              
                
                // Add visual feedback
                emailField.style.borderColor = '#dc3545';
               
                
                // Highlight the button
                const adminBtn = document.querySelector('.btn-demo-admin');
                adminBtn.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    adminBtn.style.transform = '';
                }, 200);
                
                // Focus on email field
                emailField.focus();
                
                // Show success message
                showNotification('Admin credentials loaded!', 'success');
            }
        };
        
        window.fillUserCredentials = function() {
            const emailField = document.getElementById('email');
          
            
            if (emailField) {
                emailField.value = 'user@jayatama.co.id';
              
                // Add visual feedback
                emailField.style.borderColor = '#dc3545';
              
                // Highlight the button
                const userBtn = document.querySelector('.btn-demo-user');
                userBtn.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    userBtn.style.transform = '';
                }, 200);
                
                // Focus on email field
                emailField.focus();
                
                // Show success message
                showNotification('User credentials loaded!', 'success');
            }
        };
        
        // Add focus effects to form inputs
        const inputs = document.querySelectorAll('.form-control');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.style.borderColor = '#dc3545';
                this.parentElement.style.borderColor = '#dc3545';
                this.parentElement.style.boxShadow = '0 0 0 4px rgba(220, 53, 69, 0.15)';
            });
            
            input.addEventListener('blur', function() {
                this.style.borderColor = '#e2e8f0';
                this.parentElement.style.borderColor = '#e2e8f0';
                this.parentElement.style.boxShadow = '';
            });
        });
        
        // Add shake animation for invalid fields
        const style = document.createElement('style');
        style.textContent = `
            @keyframes shake {
                0%, 100% { transform: translateX(0); }
                10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
                20%, 40%, 60%, 80% { transform: translateX(5px); }
            }
        `;
        document.head.appendChild(style);
        
        // Notification function
        function showNotification(message, type) {
            const notification = document.createElement('div');
            notification.className = `alert alert-${type === 'success' ? 'success' : 'danger'} position-fixed top-0 end-0 m-3`;
            notification.style.zIndex = '9999';
            notification.style.minWidth = '250px';
            notification.style.transform = 'translateX(100%)';
            notification.style.transition = 'transform 0.3s ease';
            notification.innerHTML = `
                <div class="d-flex align-items-center">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
                    <span>${message}</span>
                </div>
            `;
            
            document.body.appendChild(notification);
            
            // Animate in
            setTimeout(() => {
                notification.style.transform = 'translateX(0)';
            }, 10);
            
            // Remove after 3 seconds
            setTimeout(() => {
                notification.style.transform = 'translateX(100%)';
                setTimeout(() => {
                    notification.remove();
                }, 300);
            }, 3000);
        }
        
        // Add ripple effect to buttons
        const buttons = document.querySelectorAll('.btn-login, .btn-demo-admin, .btn-demo-user');
        buttons.forEach(button => {
            button.addEventListener('click', function(e) {
                const ripple = document.createElement('span');
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = e.clientX - rect.left - size / 2;
                const y = e.clientY - rect.top - size / 2;
                
                ripple.style.cssText = `
                    position: absolute;
                    border-radius: 50%;
                    background: rgba(255, 255, 255, 0.3);
                    transform: scale(0);
                    animation: ripple 0.6s linear;
                    width: ${size}px;
                    height: ${size}px;
                    top: ${y}px;
                    left: ${x}px;
                `;
                
                this.appendChild(ripple);
                
                setTimeout(() => {
                    ripple.remove();
                }, 600);
            });
        });
        
        // Add ripple animation
        const rippleStyle = document.createElement('style');
        rippleStyle.textContent = `
            @keyframes ripple {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(rippleStyle);
    });
</script>
@endsection