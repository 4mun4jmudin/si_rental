<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Google Font: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('css/fontawesome.min.css') }}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('css/adminlte.min.css') }}">
    
    <!-- ApexCharts -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <style>
        /* CSS Variables for Light/Dark Mode */
        :root {
            --bg-body: #f4f6f9;
            --bg-card: #ffffff;
            --bg-sidebar: #ffffff;
            --text-main: #2b2b2b;
            --text-muted: #8e8e8e;
            --border-color: #eaeaea;
            --hover-bg: #f8f9fa;
            --primary-color: #0061f2;
            --success-color: #00ac69;
            --warning-color: #f4a100;
            --danger-color: #e81500;
            --sidebar-text: #69707a;
            --sidebar-active-bg: #e0e5ec;
            --sidebar-active-text: #0061f2;
            --card-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }

        [data-theme="dark"] {
            --bg-body: #0b1120;
            --bg-card: #111827;
            --bg-sidebar: #111827;
            --text-main: #f3f4f6;
            --text-muted: #9ca3af;
            --border-color: #1f2937;
            --hover-bg: #1f2937;
            --primary-color: #3b82f6;
            --sidebar-text: #9ca3af;
            --sidebar-active-bg: #1f2937;
            --sidebar-active-text: #eab308;
            --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.5), 0 2px 4px -1px rgba(0, 0, 0, 0.3);
        }

        body {
            font-family: 'Inter', sans-serif !important;
            background-color: var(--bg-body) !important;
            color: var(--text-main) !important;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        /* Overrides for AdminLTE to support custom theme */
        .wrapper, .content-wrapper, .main-header {
            background-color: transparent !important;
        }
        
        .main-header {
            background-color: var(--bg-card) !important;
            border-bottom: 1px solid var(--border-color) !important;
            box-shadow: none !important;
            padding: 0 1rem;
        }

        .main-sidebar {
            background-color: var(--bg-sidebar) !important;
            border-right: 1px solid var(--border-color);
            box-shadow: none !important;
        }

        .brand-link {
            border-bottom: 1px solid var(--border-color) !important;
            color: var(--text-main) !important;
            font-weight: 800 !important;
            font-size: 1.25rem;
            padding: 1.2rem 1rem !important;
        }

        .nav-sidebar .nav-item .nav-link {
            color: var(--sidebar-text) !important;
            border-radius: 8px;
            margin-bottom: 4px;
            font-weight: 500;
        }

        .nav-sidebar .nav-item .nav-link:hover,
        .nav-sidebar .nav-item .nav-link.active {
            background-color: var(--sidebar-active-bg) !important;
            color: var(--sidebar-active-text) !important;
        }

        .nav-sidebar .nav-header {
            color: var(--text-muted) !important;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            padding: 1rem 1rem 0.5rem 1rem !important;
        }

        /* Top Navbar Styling */
        .top-search-bar {
            background-color: var(--bg-body);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 0.4rem 1rem;
            display: flex;
            align-items: center;
            width: 300px;
            color: var(--text-main);
        }
        .top-search-bar input {
            border: none;
            background: transparent;
            outline: none;
            width: 100%;
            margin-left: 8px;
            color: var(--text-main);
            font-size: 0.875rem;
        }

        .badge-reminder {
            background-color: rgba(244, 161, 0, 0.1);
            color: var(--warning-color);
            border: 1px solid rgba(244, 161, 0, 0.2);
            padding: 0.4rem 0.8rem;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* Generic Card Styling */
        .custom-card {
            background-color: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        /* Fix texts */
        h1, h2, h3, h4, h5, h6, p, span, a, div {
            color: inherit;
        }

        .text-muted-custom {
            color: var(--text-muted) !important;
        }
        
        .border-bottom-custom {
            border-bottom: 1px solid var(--border-color);
        }

        /* Custom scrollbar for Sidebar */
        .main-sidebar .sidebar::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        .main-sidebar .sidebar::-webkit-scrollbar-track {
            background: transparent;
        }
        .main-sidebar .sidebar::-webkit-scrollbar-thumb {
            background: rgba(0, 0, 0, 0.12);
            border-radius: 10px;
        }
        [data-theme="dark"] .main-sidebar .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.12);
        }
        .main-sidebar .sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(0, 0, 0, 0.24);
        }
        [data-theme="dark"] .main-sidebar .sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.24);
        }

        /* Sidebar Scrolling Separation */
        .sidebar {
            height: calc(100vh - 75px) !important;
            overflow-y: auto !important;
            overflow-x: hidden !important;
        }

        /* Footer styling overrides */
        .main-footer {
            background-color: var(--bg-card) !important;
            border-top: 1px solid var(--border-color) !important;
            color: var(--text-muted) !important;
            padding: 1.25rem 1.5rem !important;
            font-size: 0.85rem;
        }
        .main-footer a {
            color: var(--primary-color) !important;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.2s ease;
        }
        .main-footer a:hover {
            text-decoration: underline;
            color: var(--sidebar-active-text) !important;
        }

        /* ==========================================================================
           GLOBAL PREMIUM THEME OVERRIDES (Pillar 1)
           ========================================================================== */

        /* 1. Card Redesign */
        .card {
            background-color: var(--bg-card) !important;
            border: 1px solid var(--border-color) !important;
            border-radius: 16px !important;
            box-shadow: var(--card-shadow) !important;
            margin-bottom: 1.5rem !important;
            color: var(--text-main) !important;
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card-header {
            background-color: transparent !important;
            border-bottom: 1px solid var(--border-color) !important;
            color: var(--text-main) !important;
            font-weight: 700 !important;
            padding: 1.25rem 1.5rem !important;
        }
        .card-body {
            padding: 1.5rem !important;
        }
        .card-footer {
            background-color: transparent !important;
            border-top: 1px solid var(--border-color) !important;
            color: var(--text-main) !important;
            padding: 1.25rem 1.5rem !important;
        }

        /* 2. Table SaaS Redesign */
        .table {
            color: var(--text-main) !important;
            background-color: transparent !important;
            width: 100% !important;
            margin-bottom: 0 !important;
        }
        .table th, .table td {
            border-top: 1px solid var(--border-color) !important;
            padding: 1.1rem 1.25rem !important;
            vertical-align: middle !important;
            color: var(--text-main) !important;
        }
        .table thead th {
            background-color: var(--hover-bg) !important;
            border-bottom: 2px solid var(--border-color) !important;
            color: var(--text-muted) !important;
            font-size: 0.72rem !important;
            font-weight: 700 !important;
            letter-spacing: 0.75px !important;
            text-transform: uppercase !important;
            padding: 1rem 1.25rem !important;
        }
        .table-hover tbody tr:hover {
            background-color: var(--hover-bg) !important;
        }
        .table-responsive {
            border: 0 !important;
            border-radius: 0 0 16px 16px !important;
            overflow: hidden;
        }

        /* 3. Forms & Inputs Redesign */
        .form-control, .custom-select, select.form-control {
            background-color: var(--bg-body) !important;
            border: 1px solid var(--border-color) !important;
            color: var(--text-main) !important;
            border-radius: 10px !important;
            padding: 0.55rem 1rem !important;
            height: auto !important;
            font-size: 0.9rem !important;
            box-shadow: none !important;
            transition: border-color 0.2s ease, box-shadow 0.2s ease !important;
        }
        .form-control:focus, .custom-select:focus {
            border-color: var(--primary-color) !important;
            box-shadow: 0 0 0 4px rgba(0, 97, 242, 0.15) !important;
            background-color: var(--bg-card) !important;
        }
        .form-control::placeholder {
            color: var(--text-muted) !important;
            opacity: 0.7;
        }
        label {
            color: var(--text-main) !important;
            font-weight: 600 !important;
            font-size: 0.85rem !important;
            margin-bottom: 0.5rem !important;
        }
        .form-group {
            margin-bottom: 1.25rem !important;
        }

        /* 4. Button SaaS Upgrade */
        .btn {
            border-radius: 10px !important;
            font-weight: 600 !important;
            padding: 0.55rem 1.25rem !important;
            font-size: 0.875rem !important;
            transition: all 0.2s ease !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 6px !important;
            border: 1px solid transparent !important;
        }
        .btn-sm {
            padding: 0.35rem 0.85rem !important;
            font-size: 0.785rem !important;
            border-radius: 8px !important;
        }
        .btn i {
            font-size: 0.9em !important;
        }
        .btn-primary {
            background-color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
            color: #ffffff !important;
        }
        .btn-primary:hover, .btn-primary:focus {
            background-color: #004dc6 !important;
            border-color: #004dc6 !important;
            box-shadow: 0 4px 12px rgba(0, 97, 242, 0.25) !important;
        }
        .btn-success {
            background-color: var(--success-color) !important;
            border-color: var(--success-color) !important;
            color: #ffffff !important;
        }
        .btn-success:hover, .btn-success:focus {
            background-color: #008752 !important;
            border-color: #008752 !important;
            box-shadow: 0 4px 12px rgba(0, 172, 105, 0.25) !important;
        }
        .btn-warning {
            background-color: var(--warning-color) !important;
            border-color: var(--warning-color) !important;
            color: #ffffff !important;
        }
        .btn-warning:hover, .btn-warning:focus {
            background-color: #d18a00 !important;
            border-color: #d18a00 !important;
            box-shadow: 0 4px 12px rgba(244, 161, 0, 0.25) !important;
        }
        .btn-danger {
            background-color: var(--danger-color) !important;
            border-color: var(--danger-color) !important;
            color: #ffffff !important;
        }
        .btn-danger:hover, .btn-danger:focus {
            background-color: #be1100 !important;
            border-color: #be1100 !important;
            box-shadow: 0 4px 12px rgba(232, 21, 0, 0.25) !important;
        }
        .btn-info {
            background-color: #0dcaf0 !important;
            border-color: #0dcaf0 !important;
            color: #ffffff !important;
        }
        .btn-info:hover, .btn-info:focus {
            background-color: #0baccc !important;
            border-color: #0baccc !important;
            box-shadow: 0 4px 12px rgba(13, 202, 240, 0.25) !important;
        }
        .btn-light {
            background-color: var(--hover-bg) !important;
            border-color: var(--border-color) !important;
            color: var(--text-main) !important;
        }
        .btn-light:hover {
            background-color: var(--border-color) !important;
        }

        /* 5. Modern Pastel Status Chips */
        .badge {
            padding: 0.45em 0.85em !important;
            font-size: 0.72rem !important;
            font-weight: 600 !important;
            border-radius: 8px !important;
            letter-spacing: 0.2px !important;
        }
        .badge-success {
            background-color: rgba(0, 172, 105, 0.12) !important;
            color: var(--success-color) !important;
        }
        .badge-danger {
            background-color: rgba(232, 21, 0, 0.12) !important;
            color: var(--danger-color) !important;
        }
        .badge-warning {
            background-color: rgba(244, 161, 0, 0.12) !important;
            color: var(--warning-color) !important;
        }
        .badge-info {
            background-color: rgba(13, 202, 240, 0.12) !important;
            color: #0dcaf0 !important;
        }
        .badge-dark {
            background-color: rgba(111, 66, 193, 0.12) !important;
            color: #6f42c1 !important;
        }
        .badge-primary {
            background-color: rgba(0, 97, 242, 0.12) !important;
            color: var(--primary-color) !important;
        }
        .badge-secondary {
            background-color: var(--hover-bg) !important;
            color: var(--text-muted) !important;
            border: 1px solid var(--border-color) !important;
        }

        /* 6. Modal SaaS Upgrade */
        .modal-content {
            background-color: var(--bg-card) !important;
            border: 1px solid var(--border-color) !important;
            border-radius: 20px !important;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.3) !important;
            color: var(--text-main) !important;
            overflow: hidden;
        }
        .modal-header {
            border-bottom: 1px solid var(--border-color) !important;
            padding: 1.25rem 1.5rem !important;
        }
        .modal-footer {
            border-top: 1px solid var(--border-color) !important;
            padding: 1.25rem 1.5rem !important;
        }

        /* Responsive adjustments for Mobile Menu Drawer */
        @media (max-width: 768px) {
            .main-sidebar {
                box-shadow: 0 0 20px rgba(0, 0, 0, 0.2) !important;
            }
            .table th, .table td {
                padding: 0.85rem 1rem !important;
            }
            .card {
                border-radius: 12px !important;
            }
        }

    </style>

    <!-- Dark Mode Init Script -->
    <script>
        // Check local storage for theme
        const currentTheme = localStorage.getItem('theme') ? localStorage.getItem('theme') : null;
        if (currentTheme) {
            document.documentElement.setAttribute('data-theme', currentTheme);
        } else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
            // Default to dark mode if system prefers it
            // document.documentElement.setAttribute('data-theme', 'dark');
        }
    </script>
    @stack('style-alt')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand">
        <!-- Left navbar links -->
        <ul class="navbar-nav align-items-center">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button" style="color: var(--text-main)"><i class="fas fa-bars"></i></a>
            </li>
            <li class="nav-item d-none d-sm-inline-block ml-3">
                <div class="top-search-bar">
                    <i class="fas fa-search text-muted-custom"></i>
                    <input type="text" placeholder="Cari kendaraan, pelanggan, transaksi...">
                </div>
            </li>
        </ul>

        <!-- Right navbar links -->
        <ul class="navbar-nav ml-auto align-items-center">
            <!-- Dark Mode Toggle -->
            <li class="nav-item mr-3">
                <a class="nav-link" href="#" id="darkModeToggle" style="color: var(--text-main); font-size: 1.2rem;">
                    <i class="fas fa-moon" id="darkModeIcon"></i>
                </a>
            </li>

            <!-- Notification Dropdown -->
            <li class="nav-item mr-3">
                <a class="nav-link position-relative" href="#" style="color: var(--text-main); font-size: 1.2rem;">
                    <i class="far fa-bell"></i>
                    <span class="badge badge-danger navbar-badge" style="right: 2px; top: 6px;">8</span>
                </a>
            </li>

            <!-- Tax Reminder -->
            <li class="nav-item mr-4 d-none d-md-block">
                <div class="badge-reminder">
                    <i class="fas fa-shield-alt"></i>
                    <div>
                        <div style="line-height: 1;">Pajak 5 kendaraan</div>
                        <div style="font-size: 0.65rem; color: var(--text-muted); font-weight: 500;">akan habis dalam 7 hari</div>
                    </div>
                </div>
            </li>

            <!-- Profile Dropdown -->
            <li class="nav-item dropdown">
                <a class="nav-link d-flex align-items-center" data-toggle="dropdown" href="#" aria-expanded="false" style="color: var(--text-main);">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=0D8ABC&color=fff" class="img-circle mr-2" alt="User Image" style="width: 32px; height: 32px;">
                    <div class="d-none d-md-block text-left" style="line-height: 1.2;">
                        <span class="d-block font-weight-bold text-sm">{{ auth()->user()->name }}</span>
                        <span class="d-block" style="font-size: 0.7rem; color: var(--text-muted);">Super Admin</span>
                    </div>
                    <i class="fas fa-chevron-down ml-2" style="font-size: 0.7rem;"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-right" style="background-color: var(--bg-card); border-color: var(--border-color);">
                    <a href="{{ route('admin.profile.show') }}" class="dropdown-item" style="color: var(--text-main);">
                        <i class="mr-2 fas fa-user"></i> {{ __('Profil Saya') }}
                    </a>
                    <div class="dropdown-divider" style="border-top-color: var(--border-color);"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <a href="{{ route('logout') }}" class="dropdown-item" style="color: var(--danger-color);"
                           onclick="event.preventDefault(); this.closest('form').submit();">
                            <i class="mr-2 fas fa-sign-out-alt"></i> {{ __('Log Out') }}
                        </a>
                    </form>
                </div>
            </li>
        </ul>
    </nav>
    <!-- /.navbar -->

    <!-- Main Sidebar Container -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <!-- Brand Logo -->
        @php
            $globalSetting = \App\Models\Setting::first();
        @endphp
        <a href="/" class="brand-link">
            @if($globalSetting && $globalSetting->logo)
                <img src="{{ asset('storage/' . $globalSetting->logo) }}" alt="Logo"
                     class="brand-image img-circle elevation-3"
                     style="opacity: .8; background: white; padding: 2px;">
            @else
                <img src="{{ asset('images/AdminLTELogo.png') }}" alt="Logo"
                     class="brand-image img-circle elevation-3"
                     style="opacity: .8">
            @endif
            <span class="brand-text font-weight-light">{{ $globalSetting->nama_rental ?? 'Rental KU' }}</span>
        </a>

        @include('layouts.navigation')
    </aside>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
    @if(count($errors) > 0 )
        <div class="content-header mb-0 pb-0">
            <div class="container-fluid">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <ul class="p-0 m-0" style="list-style: none;">
                        @foreach($errors->all() as $error)
                        <li>{{$error}}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        @endif
        @if(session()->has('message'))
            <div class="content-header mb-0 pb-0">
                <div class="container-fluid">
                    <div class="mb-0 alert alert-{{ session()->get('alert-type') }} alert-dismissible fade show" role="alert">
                        <strong>{{ session()->get('message') }}</strong>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div> 
                </div><!-- /.container-fluid -->
            </div>
        @endif
        @yield('content')
    </div>
    <!-- /.content-wrapper -->

    <!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark">
        <!-- Control sidebar content goes here -->
        <div class="p-3">
            <h5>Title</h5>
            <p>Sidebar content</p>
        </div>
    </aside>
    <!-- /.control-sidebar -->

    <!-- Main Footer -->
    <footer class="main-footer">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
            <div class="mb-2 mb-md-0 text-center text-md-left">
                <strong>Copyright &copy; 2026 <a href="/">{{ $globalSetting->nama_rental ?? 'Rental KU' }}</a>.</strong> All rights reserved.
            </div>
            <div class="d-flex gap-3 align-items-center justify-content-center flex-wrap" style="gap: 15px;">
                <a href="#">Pusat Bantuan</a>
                <span style="color: var(--border-color);">|</span>
                <a href="#">Syarat & Ketentuan</a>
                <span style="color: var(--border-color);">|</span>
                <a href="#">Kebijakan Privasi</a>
                <span style="color: var(--border-color); margin-left: 5px; margin-right: 5px;">&bull;</span>
                <span class="badge badge-light" style="background-color: var(--hover-bg); color: var(--text-muted); border: 1px solid var(--border-color); font-weight: 600;">v1.2.0</span>
            </div>
        </div>
    </footer>
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->

@vite('resources/js/app.js')
<!-- AdminLTE App -->
<script src="{{ asset('js/adminlte.min.js') }}" defer></script>

@stack('script-alt')

<!-- Dark Mode Toggle Logic -->
<script>
    const toggleBtn = document.getElementById('darkModeToggle');
    const toggleIcon = document.getElementById('darkModeIcon');
    const currentThemeSetting = localStorage.getItem('theme');

    // Init Icon
    if (currentThemeSetting === 'dark') {
        toggleIcon.classList.remove('fa-moon');
        toggleIcon.classList.add('fa-sun');
    }

    toggleBtn.addEventListener('click', function(e) {
        e.preventDefault();
        let theme = document.documentElement.getAttribute('data-theme');
        if (theme === 'dark') {
            document.documentElement.removeAttribute('data-theme');
            localStorage.setItem('theme', 'light');
            toggleIcon.classList.remove('fa-sun');
            toggleIcon.classList.add('fa-moon');
        } else {
            document.documentElement.setAttribute('data-theme', 'dark');
            localStorage.setItem('theme', 'dark');
            toggleIcon.classList.remove('fa-moon');
            toggleIcon.classList.add('fa-sun');
        }
        
        // Dispatch custom event so charts can re-render if needed
        window.dispatchEvent(new Event('themeChanged'));
    });
</script>
</body>
</html>
