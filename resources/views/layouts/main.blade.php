<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Hexa Nusa Corporation') | Solusi Profesional Masa Depan</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('styles.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @yield('extra_css')
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container">
            <div class="top-bar-content">
                <span><i class="fas fa-envelope"></i> {{ $settings['site_email'] ?? 'info@hexanusa.com' }}</span>
                <span><i class="fas fa-phone"></i> {{ $settings['site_phone'] ?? '+62 21 1234 5678' }}</span>
            </div>
        </div>
    </div>

    <!-- Header & Navigation -->
    <header class="header">
        <div class="container">
            <nav class="navbar">
                <a href="/" class="logo">
                    Hexa<span>Nusa</span>
                </a>
                <ul class="nav-menu">
                    <li><a href="/" class="nav-link {{ request()->is('/') ? 'active' : '' }}">Beranda</a></li>
                    <li class="dropdown">
                        <a href="/about" class="nav-link {{ request()->is('about*') ? 'active' : '' }}">Profil <i class="fas fa-chevron-down"></i></a>
                        <ul class="dropdown-menu">
                            <li><a href="/about#vision">Visi & Misi</a></li>
                            <li><a href="/about#team">Tim Kami</a></li>
                        </ul>
                    </li>
                    <li><a href="/services" class="nav-link {{ request()->is('services*') ? 'active' : '' }}">Layanan</a></li>
                    <li><a href="/products" class="nav-link {{ request()->is('products*') ? 'active' : '' }}">Produk</a></li>
                    <li><a href="/careers" class="nav-link {{ request()->is('careers*') ? 'active' : '' }}">Karir</a></li>
                    <li><a href="/news" class="nav-link {{ request()->is('news*') ? 'active' : '' }}">Berita</a></li>
                    <li><a href="/faq" class="nav-link {{ request()->is('faq*') ? 'active' : '' }}">FAQ</a></li>
                    <li><a href="/contact" class="nav-link {{ request()->is('contact*') ? 'active' : '' }}">Kontak</a></li>
                </ul>
                <div class="hamburger">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </div>
            </nav>
        </div>
    </header>

    @yield('content')

    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-info">
                    <a href="/" class="logo">Hexa<span>Nusa</span></a>
                    <p>{{ $settings['site_description'] ?? 'Solusi teknologi terintegrasi untuk masa depan bisnis yang lebih baik.' }}</p>
                </div>
                <div class="footer-links">
                    <h4>Tautan Cepat</h4>
                    <ul>
                        <li><a href="/">Beranda</a></li>
                        <li><a href="/about">Tentang Kami</a></li>
                        <li><a href="/services">Layanan</a></li>
                        <li><a href="/careers">Karir</a></li>
                    </ul>
                </div>
                <div class="footer-contact">
                    <h4>Kontak</h4>
                    <p><i class="fas fa-map-marker-alt"></i> {{ $settings['site_address'] ?? 'Jakarta Pusat, Indonesia' }}</p>
                    <p><i class="fas fa-envelope"></i> {{ $settings['site_email'] ?? 'info@hexanusa.com' }}</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} Hexa Nusa Corporation. Hak Cipta Dilindungi.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <script src="{{ asset('script.js') }}"></script>
    @yield('extra_js')
</body>
</html>
