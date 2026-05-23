<!DOCTYPE html>
<html lang="id">
  <head>
    @php
        $globalSetting = \App\Models\Setting::first();
        $cleanPhone = preg_replace('/[^0-9]/', '', $globalSetting->phone ?? '081234567890');
        if (str_starts_with($cleanPhone, '0')) {
            $cleanPhone = '62' . substr($cleanPhone, 1);
        }
    @endphp
    <title>{{ $globalSetting->nama_rental ?? 'RENTALY' }} &mdash; Rental Kendaraan Premium</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />

    <!-- FontAwesome & Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap-datepicker.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/css/jquery.fancybox.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/css/owl.carousel.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/css/owl.theme.default.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/css/aos.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}" />

    <!-- RENTALY Premium Custom Styling (Vanilla CSS) -->
    <style>
      :root {
        --bg-dark: #07090e;
        --bg-card: #111520;
        --bg-glass: rgba(7, 9, 14, 0.85);
        --primary-gold: #f6c23e;
        --primary-gold-hover: #e0a800;
        --text-white: #ffffff;
        --text-muted: #8e9bb2;
        --border-glass: rgba(255, 255, 255, 0.08);
      }

      body {
        font-family: 'Inter', sans-serif;
        background-color: #ffffff;
        color: #333333;
        overflow-x: hidden;
      }

      body.theme-dark {
        background-color: var(--bg-dark) !important;
        color: var(--text-white) !important;
      }

      body.theme-dark h1, body.theme-dark h2, body.theme-dark h3, body.theme-dark h4, body.theme-dark h5, body.theme-dark h6 {
        font-family: 'Poppins', sans-serif;
        color: var(--text-white) !important;
      }

      /* Premium Glassmorphism Navbar */
      .site-navbar {
        background: transparent !important;
        border-bottom: 1px solid transparent;
        position: absolute;
        width: 100%;
        top: 0;
        z-index: 1000;
        transition: all 0.4s ease;
        padding: 20px 0;
      }

      .sticky-header-wrapper {
        position: absolute;
        width: 100%;
        top: 0;
        left: 0;
        z-index: 1000;
      }

      .sticky-wrapper.is-sticky .site-navbar {
        background: rgba(7, 9, 14, 0.95) !important;
        backdrop-filter: blur(12px) !important;
        -webkit-backdrop-filter: blur(12px) !important;
        border-bottom: 1px solid var(--border-glass);
        padding: 12px 0;
        box-shadow: 0 10px 30px rgba(0,0,0,0.4);
        position: fixed;
      }

      .site-logo a {
        font-family: 'Poppins', sans-serif;
        font-size: 26px;
        font-weight: 900;
        letter-spacing: 0.5px;
        text-decoration: none !important;
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--text-white) !important;
      }

      .site-logo-accent {
        color: var(--primary-gold);
      }

      .site-navigation .site-menu {
        display: flex;
        flex-direction: row;
        justify-content: center;
        align-items: center;
        list-style: none;
        padding: 0;
        margin: 0;
        gap: 10px;
      }

      .site-navigation .site-menu .nav-link {
        color: rgba(255, 255, 255, 0.8) !important;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 14px;
        letter-spacing: 0.2px;
        padding: 10px 15px !important;
        transition: all 0.3s ease;
        position: relative;
        z-index: 9999;
      }

      .site-navigation .site-menu .nav-link:hover,
      .site-navigation .site-menu li.active a {
        color: var(--primary-gold) !important;
      }

      /* WhatsApp Navbar Button */
      .btn-phone-navbar {
        background: transparent;
        color: var(--text-white) !important;
        border: 2px solid rgba(255,255,255,0.2);
        padding: 8px 20px;
        border-radius: 30px;
        font-weight: 700;
        font-size: 14px;
        letter-spacing: 0.3px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        text-decoration: none !important;
        position: relative;
        z-index: 9999;
        pointer-events: auto;
      }

      .btn-phone-navbar:hover {
        border-color: var(--primary-gold);
        background: var(--primary-gold);
        color: #000000 !important;
        transform: translateY(-2px);
      }

      /* Hamburger Menu Style */
      .hamburger-toggle {
        font-size: 24px;
        color: var(--text-white);
        cursor: pointer;
        transition: color 0.3s ease;
      }

      .hamburger-toggle:hover {
        color: var(--primary-gold);
      }

      /* Floating WhatsApp Button */
      .floating-wa {
        position: fixed;
        bottom: 90px;
        right: 25px;
        z-index: 999;
        background-color: #25d366;
        color: white;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        box-shadow: 0 4px 20px rgba(37, 211, 102, 0.4);
        transition: all 0.3s ease;
        text-decoration: none !important;
      }

      .floating-wa:hover {
        transform: scale(1.1);
        color: white;
        box-shadow: 0 6px 25px rgba(37, 211, 102, 0.6);
      }

      /* Mobile Bottom Navigation */
      .mobile-bottom-nav {
        display: none;
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        background: rgba(17, 21, 32, 0.95);
        backdrop-filter: blur(10px);
        border-top: 1px solid var(--border-glass);
        z-index: 999;
        padding: 10px 0;
        box-shadow: 0 -5px 25px rgba(0,0,0,0.4);
      }

      @media (max-width: 991px) {
        .mobile-bottom-nav {
          display: flex;
          justify-content: space-around;
          align-items: center;
        }
      }

      .mobile-bottom-nav-item {
        color: var(--text-muted);
        text-align: center;
        font-size: 11px;
        font-weight: 600;
        text-decoration: none !important;
        transition: all 0.3s ease;
      }

      .mobile-bottom-nav-item i {
        display: block;
        font-size: 20px;
        margin-bottom: 4px;
      }

      .mobile-bottom-nav-item.active,
      .mobile-bottom-nav-item:hover {
        color: var(--primary-gold);
      }

      /* Footer Premium */
      .site-footer {
        background-color: #05060a;
        color: var(--text-muted);
        padding: 80px 0 30px 0;
        border-top: 1px solid var(--border-glass);
      }

      .footer-heading {
        color: var(--text-white) !important;
        font-family: 'Poppins', sans-serif;
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 25px;
        position: relative;
        padding-bottom: 10px;
      }

      .footer-heading::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 40px;
        height: 2px;
        background-color: var(--primary-gold);
      }

      .footer-logo {
        font-family: 'Poppins', sans-serif;
        font-size: 28px;
        font-weight: 900;
        color: var(--text-white) !important;
        margin-bottom: 20px;
        display: inline-block;
        text-decoration: none !important;
      }

      .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
      }

      .footer-links li {
        margin-bottom: 12px;
      }

      .footer-links li a {
        color: var(--text-muted);
        transition: all 0.3s ease;
        text-decoration: none !important;
      }

      .footer-links li a:hover {
        color: var(--primary-gold);
        padding-left: 5px;
      }

      .footer-contact-info i {
        color: var(--primary-gold);
        width: 20px;
        margin-right: 10px;
      }

      .social-icons a {
        background-color: rgba(255,255,255,0.03);
        color: var(--text-white);
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-right: 10px;
        border: 1px solid var(--border-glass);
        transition: all 0.3s ease;
        text-decoration: none !important;
      }

      .social-icons a:hover {
        background-color: var(--primary-gold);
        color: #000000;
        border-color: var(--primary-gold);
        transform: translateY(-3px);
      }

      /* Premium Card & Styling Utility */
      .btn-gold {
        background-color: var(--primary-gold);
        color: #000000 !important;
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        border: none;
        border-radius: 8px;
        letter-spacing: 0.2px;
        transition: all 0.3s ease;
      }

      .btn-gold:hover {
        background-color: var(--primary-gold-hover);
        color: #000000 !important;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(246, 194, 62, 0.3);
      }
    </style>
  </head>

  <body class="@yield('body_class')">
    
    <!-- Mobile Offcanvas Menu (Drawer) -->
    <div class="site-mobile-menu">
      <div class="site-mobile-menu-header">
        <div class="site-mobile-menu-close">
          <span class="icon-close2 js-menu-toggle"><i class="fas fa-times"></i></span>
        </div>
        <div class="site-mobile-menu-logo">
          <a href="{{ url('/') }}" class="text-white font-weight-bold">
            <span class="site-logo-accent">R</span>ENTAL<span class="site-logo-accent">Y</span>
          </a>
        </div>
      </div>
      <div class="site-mobile-menu-body"></div>
    </div>

    <div class="site-wrap" id="home-section">
      <!-- Navbar Wrapper -->
      <div class="sticky-header-wrapper js-sticky-header">
        <header class="site-navbar" role="banner">
          <div class="container">
            <div class="row align-items-center position-relative">
              
              <!-- Logo RENTALY -->
              <div class="col-6 col-lg-3">
                <div class="site-logo">
                  <a href="{{ url('/') }}">
                    @if($globalSetting && $globalSetting->logo)
                      <img src="{{ asset('storage/' . $globalSetting->logo) }}" style="height: 35px; object-fit: contain;">
                    @else
                      <span class="site-logo-accent">R</span>ENTAL<span class="site-logo-accent">Y</span>
                    @endif
                  </a>
                </div>
              </div>

              <!-- Menu Desktop -->
              <div class="col-lg-6 d-none d-lg-block text-center">
                <nav class="site-navigation text-center" role="navigation">
                  <ul class="site-menu main-menu js-clone-nav mx-auto">
                    <li class="{{ request()->is('/') ? 'active' : '' }}">
                      <a href="{{ url('/') }}" class="nav-link">Beranda</a>
                    </li>
                    <li class="{{ request()->is('daftar-mobil*') ? 'active' : '' }}">
                      <a href="{{ url('daftar-mobil') }}" class="nav-link">Kendaraan</a>
                    </li>
                    <li class="{{ request()->is('promo*') ? 'active' : '' }}">
                      <a href="{{ url('/') }}#promos" class="nav-link">Promo</a>
                    </li>
                    <li>
                      <a href="{{ url('/') }}#faqAccordion" class="nav-link">FAQ</a>
                    </li>
                    <li class="{{ request()->is('tentang-kami') ? 'active' : '' }}">
                      <a href="{{ url('tentang-kami') }}" class="nav-link">Tentang Kami</a>
                    </li>
                    <li class="{{ request()->is('kontak') ? 'active' : '' }}">
                      <a href="{{ url('kontak') }}" class="nav-link">Kontak</a>
                    </li>
                  </ul>
                </nav>
              </div>

              <!-- CTA WhatsApp & Hamburger Mobile -->
              <div class="col-6 col-lg-3 text-right d-flex align-items-center justify-content-end gap-3">
                <a href="https://wa.me/{{ $cleanPhone }}?text=Halo%20Admin,%20saya%20butuh%20rental%20kendaraan%20cepat." target="_blank" class="btn-phone-navbar d-none d-md-inline-flex">
                  <i class="fab fa-whatsapp"></i> {{ $globalSetting->phone ?? '0812-3456-7890' }}
                </a>
                
                <!-- Hamburger Trigger -->
                <span class="d-inline-block d-lg-none js-menu-toggle hamburger-toggle ml-3">
                  <i class="fas fa-bars"></i>
                </span>
              </div>

            </div>
          </div>
        </header>
      </div>

      <!-- Main Layout Content Section -->
      @yield('content')

      <!-- Floating WhatsApp Button -->
      <a href="https://wa.me/{{ $cleanPhone }}?text=Halo%20{{ urlencode($globalSetting->nama_rental ?? 'RENTALY') }},%20saya%20tertarik%20sewa%20kendaraan." target="_blank" class="floating-wa shadow">
        <i class="fab fa-whatsapp"></i>
      </a>

      <!-- Mobile Bottom Navigation Bar -->
      <nav class="mobile-bottom-nav">
        <a href="{{ url('/') }}" class="mobile-bottom-nav-item {{ request()->is('/') ? 'active' : '' }}">
          <i class="fas fa-home"></i>
          Beranda
        </a>
        <a href="{{ url('daftar-mobil') }}" class="mobile-bottom-nav-item {{ request()->is('daftar-mobil*') ? 'active' : '' }}">
          <i class="fas fa-car"></i>
          Kendaraan
        </a>
        <a href="{{ url('/') }}#promos" class="mobile-bottom-nav-item">
          <i class="fas fa-tags"></i>
          Promo
        </a>
        <a href="{{ url('kontak') }}" class="mobile-bottom-nav-item {{ request()->is('kontak') ? 'active' : '' }}">
          <i class="fas fa-phone-alt"></i>
          Kontak
        </a>
      </nav>

      <!-- RENTALY Premium Footer -->
      <footer class="site-footer">
        <div class="container">
          <div class="row">
            
            <!-- Column 1: Brand & Description -->
            <div class="col-lg-4 mb-5 mb-lg-0 pr-lg-5">
              <a href="{{ url('/') }}" class="footer-logo">
                <span class="site-logo-accent">R</span>ENTAL<span class="site-logo-accent">Y</span>
              </a>
              <p class="mb-4">{{ $globalSetting->footer_description ?? 'Penyedia layanan rental kendaraan premium terpercaya dengan kondisi armada terbaik dan pelayanan profesional 24 jam nonstop.' }}</p>
              <div class="social-icons">
                <a href="{{ $globalSetting->facebook ?? '#' }}" target="_blank"><i class="fab fa-facebook-f"></i></a>
                <a href="{{ $globalSetting->instagram ?? '#' }}" target="_blank"><i class="fab fa-instagram"></i></a>
                <a href="https://wa.me/{{ $cleanPhone }}" target="_blank"><i class="fab fa-whatsapp"></i></a>
                <a href="{{ $globalSetting->twitter ?? '#' }}" target="_blank"><i class="fab fa-twitter"></i></a>
              </div>
            </div>
            
            <!-- Column 2: Navigation Links -->
            <div class="col-md-6 col-lg-2 mb-5 mb-lg-0">
              <h2 class="footer-heading">Menu</h2>
              <ul class="footer-links">
                <li><a href="{{ url('/') }}">Beranda</a></li>
                <li><a href="{{ url('daftar-mobil') }}">Daftar Armada</a></li>
                <li><a href="{{ url('/') }}#promos">Promo Terbaik</a></li>
                <li><a href="{{ url('/') }}#faqAccordion">Pertanyaan (FAQ)</a></li>
                <li><a href="{{ url('tentang-kami') }}">Tentang Kami</a></li>
              </ul>
            </div>
            
            <!-- Column 3: Contact Info -->
            <div class="col-md-6 col-lg-3 mb-5 mb-lg-0 footer-contact-info">
              <h2 class="footer-heading">Kontak Kami</h2>
              <p class="text-sm">
                <i class="fas fa-map-marker-alt"></i> {{ $globalSetting->alamat ?? 'Bandung, Jawa Barat' }} <br><br>
                <i class="fas fa-phone-alt"></i> {{ $globalSetting->phone ?? '0812-3456-7890' }} <br><br>
                <i class="fas fa-envelope"></i> {{ $globalSetting->email ?? 'info@rentaly.com' }}
              </p>
            </div>
            
            <!-- Column 4: Operational Hours -->
            <div class="col-md-6 col-lg-3">
              <h2 class="footer-heading">Jam Operasional</h2>
              <p class="text-sm mb-4">
                Senin - Jumat: <strong class="text-white">08.00 - 22.00</strong> <br><br>
                Sabtu - Minggu: <strong class="text-white">07.00 - 23.00</strong> <br><br>
                Pelayanan WhatsApp & Sopir Siaga melayani Anda <strong class="text-white">24 Jam</strong>.
              </p>
            </div>

          </div>

          <div class="row pt-5 mt-5 text-center">
            <div class="col-md-12">
              <div class="border-top pt-4" style="border-top: 1px solid var(--border-glass) !important;">
                <p class="text-xs text-muted">
                  Copyright &copy; <script>document.write(new Date().getFullYear());</script> All rights reserved | {{ $globalSetting->nama_rental ?? 'RENTALY' }} Premium. Made with <i class="fas fa-heart text-danger"></i> for your journey.
                </p>
              </div>
            </div>
          </div>
        </div>
      </footer>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('frontend/js/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('frontend/js/popper.min.js') }}"></script>
    <script src="{{ asset('frontend/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('frontend/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('frontend/js/jquery.sticky.js') }}"></script>
    <script src="{{ asset('frontend/js/jquery.waypoints.min.js') }}"></script>
    <script src="{{ asset('frontend/js/jquery.animateNumber.min.js') }}"></script>
    <script src="{{ asset('frontend/js/jquery.fancybox.min.js') }}"></script>
    <script src="{{ asset('frontend/js/jquery.easing.1.3.js') }}"></script>
    <script src="{{ asset('frontend/js/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ asset('frontend/js/aos.js') }}"></script>
    <script src="{{ asset('frontend/js/main.js') }}"></script>

    <script>
      // Extra validation and AOS double activation guarantee
      $(document).ready(function() {
        AOS.init({
          duration: 1000,
          once: true,
          disable: false
        });
      });
    </script>
    @stack('script-alt')
  </body>
</html>
