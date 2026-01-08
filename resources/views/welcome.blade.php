@extends('layouts.app')

@section('title', 'Jayatama Database System')

@section('content')
<div class="simple-access-portal">
    <!-- ===== HEADER ===== -->
    <div class="portal-header">
        <div class="header-left">
            <!-- Logo Container dengan Flex Alignment -->
            <div class="logo-container">
                <img src="{{ asset('images/jayatama-logo.png') }}" 
                     alt="Jayatama Logo" 
                     class="company-logo"
                     onerror="this.onerror=null; this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDUiIGhlaWdodD0iNDUiIHZpZXdCb3g9IjAgMCA0NSA0NSIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjQ1IiBoZWlnaHQ9IjQ1IiByeD0iOCIgZmlsbD0iI2U3NGMzYyIvPgo8dGV4dCB4PSIyMi41IiB5PSIyMi41IiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTQiIGZpbGw9IndoaXRlIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBkeT0iLjNlbSI+SjwvdGV4dD4KPC9zdmc+Cg==';">
                <div class="logo-text">
                    <h1>JAYATAMA</h1>
                    <p class="subtitle">Document Management System</p>
                </div>
            </div>
        </div>
        
        <div class="header-right">
            <div class="datetime">
                <div id="current-time">00:00:00</div>
                <div id="current-date">Loading...</div>
            </div>
        </div>
    </div>

    <!-- ===== MAIN CONTENT ===== -->
    <div class="portal-main">
        <h2>Select Access Level</h2>
        
        <div class="cards-container">
            <!-- Admin Card -->
            <div class="card admin">
                <div class="card-content">
                    <div class="card-icon">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <h3>Administrator</h3>
                    <p class="card-desc">IT Department & System Managers</p>
                    <a href="{{ route('login') }}" class="btn red-btn">
                        LOGIN AS ADMIN
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- User Card -->
            <div class="card user">
                <div class="card-content">
                    <div class="card-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>Staff / User</h3>
                    <p class="card-desc">All Staff & Department Users</p>
                    <a href="{{ route('login') }}" class="btn black-btn">
                        LOGIN AS USER
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== FOOTER ===== -->
    <div class="portal-footer">
        <div class="company-info">
            <p><strong>PT JASA SWADAYA UTAMA</strong></p>
            <p>Enterprise Document Management System</p>
        </div>
        <div class="copyright">
            <p>&copy; {{ date('Y') }} Jayatama. All rights reserved.</p>
        </div>
    </div>
</div>

<style>
/* ===== BASE STYLES ===== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    background: #ffffff;
    color: #333;
    min-height: 100vh;
}

/* ===== MAIN CONTAINER ===== */
.simple-access-portal {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    background: #fafafa;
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

/* ===== HEADER ===== */
.portal-header {
    background: #ffffff;
    border-bottom: 1px solid #e0e0e0;
    padding: 20px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.03);
}

/* ===== PERBAIKAN ALIGNMENT LOGO & TEKS ===== */
/* Container untuk logo dan teks dengan alignment vertikal sempurna */
.logo-container {
    display: flex;
    align-items: center;
    gap: 15px;
    height: 70px; /* Tinggi sama dengan logo */
}

/* Logo dengan ukuran konsisten */
.company-logo {
    width: 70px;
    height: 70px;
    object-fit: contain;
    border-radius: 4px;
    padding: 2px;
    background: white;
    flex-shrink: 0; /* Mencegah logo menyusut */
    display: block;
}

/* Fallback jika gambar gagal load */
.company-logo[src*="data:image/svg+xml"] {
    background: #e74c3c;
    border: none;
}

/* Container teks dengan vertical centering */
.logo-text {
    display: flex;
    flex-direction: column;
    justify-content: center; /* Vertikal center */
    height: 70px; /* Sama dengan tinggi logo */
    line-height: normal; /* Reset line-height */
}

/* Judul utama tanpa margin yang mengganggu alignment */
.logo-text h1 {
    font-size: 24px;
    font-weight: 700;
    color: #333;
    line-height: 1.1; /* Line-height yang konsisten */
    margin: 0 0 2px 0; /* Reset margin default */
    padding: 0;
    display: flex;
    align-items: center; /* Vertikal center di dalam container */
}

/* Subtitle tanpa margin yang mengganggu */
.subtitle {
    font-size: 12px;
    color: #666;
    font-weight: 500;
    letter-spacing: 0.5px;
    line-height: 1.2; /* Line-height yang konsisten */
    margin: 0;
    padding: 0;
}

/* Header sections */
.header-left {
    display: flex;
    align-items: center;
}

.header-right {
    display: flex;
    align-items: center;
    gap: 30px;
}

.datetime {
    text-align: right;
}

#current-time {
    font-size: 18px;
    font-weight: 600;
    color: #333;
    margin-bottom: 2px;
}

#current-date {
    font-size: 12px;
    color: #666;
}

/* ===== MAIN CONTENT ===== */
.portal-main {
    flex: 1;
    padding: 60px 40px;
    max-width: 1000px;
    margin: 0 auto;
    width: 100%;
}

.portal-main h2 {
    text-align: center;
    font-size: 28px;
    font-weight: 600;
    color: #333;
    margin-bottom: 40px;
}

/* ===== CARDS ===== */
.cards-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
    margin-bottom: 40px;
}

.card {
    background: #ffffff;
    border: 2px solid transparent;
    border-radius: 12px;
    transition: all 0.3s ease;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.08);
}

.admin {
    border-color: #e74c3c;
}

.user {
    border-color: #333333;
}

.card-content {
    padding: 40px 30px;
    text-align: center;
}

.card-icon {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 25px;
    font-size: 32px;
    color: white;
}

.admin .card-icon {
    background: #e74c3c;
}

.user .card-icon {
    background: #333333;
}

.card-content h3 {
    font-size: 24px;
    font-weight: 600;
    color: #333;
    margin-bottom: 10px;
}

.card-desc {
    font-size: 14px;
    color: #666;
    margin-bottom: 30px;
    line-height: 1.5;
}

/* ===== BUTTONS ===== */
.btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 15px 25px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 1px;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
    width: 100%;
}

.red-btn {
    background: #e74c3c;
    color: white;
}

.red-btn:hover {
    background: #c0392b;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(231, 76, 60, 0.3);
}

.black-btn {
    background: #333333;
    color: white;
}

.black-btn:hover {
    background: #000000;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
}

.btn i {
    font-size: 14px;
    transition: transform 0.3s ease;
}

.btn:hover i {
    transform: translateX(5px);
}

/* ===== FOOTER ===== */
.portal-footer {
    background: #ffffff;
    border-top: 1px solid #e0e0e0;
    padding: 25px 40px;
    text-align: center;
}

.company-info {
    margin-bottom: 15px;
}

.company-info p {
    color: #666;
    font-size: 14px;
    line-height: 1.6;
}

.company-info strong {
    color: #333;
}

.copyright p {
    color: #999;
    font-size: 12px;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .portal-header {
        flex-direction: column;
        gap: 20px;
        text-align: center;
        padding: 20px;
    }
    
    /* Perbaikan alignment untuk mobile */
    .logo-container {
        flex-direction: column;
        text-align: center;
        gap: 10px;
        height: auto; /* Reset height untuk mobile */
        justify-content: center;
    }
    
    .company-logo {
        width: 50px;
        height: 50px;
        margin: 0 auto; /* Center logo di mobile */
    }
    
    .logo-text {
        height: auto; /* Reset height untuk mobile */
        justify-content: center;
    }
    
    .logo-text h1 {
        font-size: 22px;
        justify-content: center; /* Center text di mobile */
    }
    
    .header-right {
        flex-direction: column;
        gap: 15px;
        width: 100%;
    }
    
    .datetime {
        text-align: center;
        width: 100%;
    }
    
    .portal-main {
        padding: 40px 20px;
    }
    
    .portal-main h2 {
        font-size: 24px;
    }
    
    .cards-container {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .card-content {
        padding: 30px 20px;
    }
    
    .portal-footer {
        padding: 20px;
    }
}

/* Backup alignment untuk browser lama */
@media all and (-ms-high-contrast: none), (-ms-high-contrast: active) {
    .logo-container {
        display: table;
    }
    
    .company-logo,
    .logo-text {
        display: table-cell;
        vertical-align: middle;
    }
}

/* Fallback jika flexbox tidak didukung */
.no-flexbox .logo-container {
    display: table;
    width: 100%;
}

.no-flexbox .company-logo,
.no-flexbox .logo-text {
    display: table-cell;
    vertical-align: middle;
}
</style>

<script>
// Update Time and Date
function updateDateTime() {
    const now = new Date();
    
    // Format time
    const time = now.toLocaleTimeString('id-ID', {
        hour12: false,
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    });
    
    // Format date
    const date = now.toLocaleDateString('id-ID', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
    
    document.getElementById('current-time').textContent = time;
    document.getElementById('current-date').textContent = date;
}

// Update every second
setInterval(updateDateTime, 1000);
updateDateTime();

// Debug gambar
window.addEventListener('load', function() {
    const img = document.querySelector('.company-logo');
    console.log('Gambar URL:', img.src);
    
    img.addEventListener('load', function() {
        console.log('Gambar berhasil dimuat:', this.naturalWidth, 'x', this.naturalHeight);
    });
    
    img.addEventListener('error', function() {
        console.error('Gagal memuat gambar dari:', this.src);
        alert('Logo tidak ditemukan! Pastikan file logo ada di folder public/images/');
    });
    
    // Debug alignment
    const logoContainer = document.querySelector('.logo-container');
    const logoImg = document.querySelector('.company-logo');
    const logoText = document.querySelector('.logo-text');
    
    if (logoContainer && logoImg && logoText) {
        console.log('Logo height:', logoImg.offsetHeight + 'px');
        console.log('Text container height:', logoText.offsetHeight + 'px');
        console.log('Logo top:', logoImg.offsetTop + 'px');
        console.log('Text top:', logoText.offsetTop + 'px');
    }
});
</script>
@endsection