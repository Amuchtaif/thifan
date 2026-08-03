<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', View::hasSection('page-title') ? View::yieldContent('page-title') : 'Dashboard') - {{ config('app.name', 'Thifan Po Khan') }}</title>
    <link rel="icon" href="{{ asset('logo-thifan.png') }}" type="image/png">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Tabler Core -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@latest/dist/css/tabler.min.css">
    <!-- ApexCharts -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <!-- Custom CSS based on Style Guide -->
    <style>
        :root {
            --tblr-font-sans-serif: 'Inter', -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif;
            --tblr-font-display: 'Outfit', sans-serif;
            --tblr-primary: #0B6B1F;
            --tblr-secondary: #2E8B32;
            --tblr-accent: #FFD83D;
            --tblr-body-bg: #f1f5f9;
            --tblr-body-color: #334155;
            --tblr-card-border-radius: 20px;
            --tblr-navbar-vertical-width: 250px !important;
        }

        html {
            overflow-y: overlay !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        body { 
            font-family: var(--tblr-font-sans-serif); 
            background: var(--tblr-body-bg) !important;
            color: var(--tblr-body-color);
            margin: 0 !important;
            padding: 0 !important;
        }

        h1, h2, h3, h4, h5, h6, .page-title, .card-title {
            font-family: var(--tblr-font-display);
            font-weight: 700;
        }

        /* Modern card styles */
        .card { 
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -1px rgba(0, 0, 0, 0.02), 0 10px 15px -3px rgba(11, 107, 31, 0.03) !important;
            border: 1px solid rgba(226, 232, 240, 0.8) !important;
            border-radius: var(--tblr-card-border-radius) !important; 
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
            overflow: hidden;
        }
        
        .card:hover { 
            transform: translateY(-4px); 
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(11, 107, 31, 0.05) !important;
            border-color: rgba(11, 107, 31, 0.2) !important;
        }

        /* Buttons styling */
        .btn-primary, .btn-success, .btn-secondary, .btn-warning, .btn-danger, .btn-info {
            border-radius: 8px !important;
            font-weight: 600 !important;
            padding: 0.55rem 1.25rem !important;
            transition: all 0.2s ease !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 0.5rem !important;
        }

        .btn-primary { 
            background: linear-gradient(135deg, var(--tblr-primary) 0%, var(--tblr-secondary) 100%) !important;
            border: none !important;
            box-shadow: 0 4px 10px rgba(11, 107, 31, 0.2) !important;
            color: #fff !important;
        }
        
        .btn-primary:hover { 
            transform: translateY(-1px) !important;
            box-shadow: 0 6px 15px rgba(11, 107, 31, 0.3) !important;
        }

        .btn-primary:active {
            transform: translateY(0) !important;
        }

        .navbar-brand-image {
            height: 2.2rem;
            width: auto;
            border-radius: 8px;
            background: white;
            padding: 2px;
            color: var(--tblr-primary);
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.15);
            border: 2px solid rgba(255, 255, 255, 0.1) !important;
        }

        body .page-wrapper,
        .page .page-wrapper,
        .page-wrapper {
            padding: 0 !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
        }

        /* Premium Sidebar Styling */
        .navbar-vertical {
            box-shadow: 4px 0 24px rgba(0, 0, 0, 0.05) !important;
            padding-left: 0.5rem !important;
            padding-right: 0.5rem !important;
            scrollbar-width: none; /* Hide scrollbar for Firefox */
            -ms-overflow-style: none;  /* Hide scrollbar for IE/Edge */
        }
        .navbar-vertical::-webkit-scrollbar {
            display: none; /* Hide scrollbar for Chrome/Safari/Opera */
        }

        @media (min-width: 992px) {
            .navbar-vertical.navbar-expand-lg,
            aside.navbar-vertical,
            .navbar-vertical {
                width: 250px !important;
                max-width: 250px !important;
                min-width: 250px !important;
            }
            .page .page-wrapper,
            body.layout-fluid .page-wrapper,
            body .page-wrapper,
            .page-wrapper {
                margin-left: 250px !important;
            }
        }

        .navbar-vertical .navbar-nav .nav-link {
            white-space: nowrap !important;
        }

        .brand-separator {
            height: 1px;
            background: linear-gradient(90deg, rgba(255, 255, 255, 0) 0%, rgba(255, 255, 255, 0.12) 50%, rgba(255, 255, 255, 0) 100%);
            margin: 0.5rem 0.5rem;
        }

        .sidebar-heading {
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: rgba(255, 255, 255, 0.35);
            margin: 0.75rem 1.25rem 0.4rem 1.25rem;
            font-family: var(--tblr-font-sans-serif);
        }

        .navbar-vertical .navbar-nav .nav-item {
            margin-bottom: 0.25rem;
            padding: 0 0.5rem;
        }

        .navbar-vertical .navbar-nav .nav-link {
            border-radius: 8px !important;
            padding: 0.65rem 0.85rem !important;
            margin: 0 !important;
            color: rgba(255, 255, 255, 0.7) !important;
            font-weight: 500;
            transition: all 0.2s ease !important;
            border-left: none !important;
        }

        .navbar-vertical .navbar-nav .nav-link:hover {
            color: #ffffff !important;
            background: rgba(255, 255, 255, 0.06) !important;
            border-left: none !important;
            transform: none !important;
        }

        .navbar-vertical .navbar-nav .nav-link:hover .nav-link-icon {
            color: #ffffff !important;
            transform: none !important;
        }

        .navbar-vertical .navbar-nav .nav-item.active .nav-link {
            color: #ffffff !important;
            background: rgba(255, 255, 255, 0.12) !important;
            font-weight: 600;
            border-left: none !important;
            box-shadow: none !important;
        }

        .navbar-vertical .navbar-nav .nav-link-icon {
            color: rgba(255, 255, 255, 0.7) !important;
            margin-right: 0.5rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
            transition: none !important;
        }

        .navbar-vertical .nav-link.dropdown-toggle::after {
            content: "\f078" !important;
            font-family: "Font Awesome 6 Free" !important;
            font-weight: 900 !important;
            border: none !important;
            font-size: 0.65rem !important;
            margin-left: auto !important;
            transform: none !important;
            transition: transform 0.2s ease !important;
            color: rgba(255, 255, 255, 0.4) !important;
            width: auto !important;
            height: auto !important;
        }
        .navbar-vertical .nav-link.dropdown-toggle[aria-expanded="true"]::after {
            transform: rotate(180deg) !important;
        }

        .navbar-vertical .dropdown-menu {
            background: rgba(0, 0, 0, 0.12) !important;
            border-left: 2px solid rgba(255, 255, 255, 0.05) !important;
            margin-left: 1.5rem !important;
            border-radius: 6px !important;
            padding-top: 0.25rem !important;
            padding-bottom: 0.25rem !important;
            box-shadow: none !important;
            border-top: none !important;
            border-right: none !important;
            border-bottom: none !important;
        }

        .navbar-vertical .dropdown-item {
            color: rgba(255, 255, 255, 0.65) !important;
            border-radius: 8px !important;
            padding: 0.5rem 1rem !important;
            font-size: 0.82rem !important;
            transition: all 0.2s ease;
        }

        .navbar-vertical .dropdown-item:hover {
            color: #ffffff !important;
            background: rgba(255, 255, 255, 0.05) !important;
            transform: translateX(4px);
            padding-left: 1.25rem !important;
        }

        /* Top Header Navigation for Desktop */
        .navbar-top-desktop {
            background: rgba(255, 255, 255, 0.8) !important;
            backdrop-filter: blur(20px) !important;
            -webkit-backdrop-filter: blur(20px) !important;
            border-bottom: 1px solid rgba(226, 232, 240, 0.8) !important;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.02) !important;
            padding-top: 1rem;
            padding-bottom: 1rem;
        }

        /* Form Glow Effects */
        .form-control:focus, .form-select:focus {
            border-color: var(--tblr-primary) !important;
            box-shadow: 0 0 0 0.25rem rgba(11, 107, 31, 0.15) !important;
        }

        /* Premium Table Design */
        .table-responsive {
            border-radius: var(--tblr-card-border-radius);
        }
        .table {
            margin-bottom: 0;
        }
        .table th {
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.78rem;
            letter-spacing: 0.5px;
            color: #64748B;
            background-color: #F8FAFC !important;
            padding: 1rem 1.5rem !important;
            border-bottom: 1px solid #E2E8F0 !important;
        }
        .table td {
            padding: 1rem 1.5rem !important;
            border-bottom: 1px solid #F1F5F9 !important;
            vertical-align: middle;
        }
        .table tbody tr:hover {
            background-color: #F8FAFC;
        }

        /* Premium Custom Badges */
        .badge {
            font-weight: 600;
            padding: 0.4em 0.8em;
            border-radius: 6px;
            font-size: 0.78rem;
        }
        .badge.bg-success-lt {
            background-color: rgba(11, 107, 31, 0.1) !important;
            color: var(--tblr-primary) !important;
            border: 1px solid rgba(11, 107, 31, 0.2) !important;
        }
        .badge.bg-warning-lt {
            background-color: rgba(245, 158, 11, 0.1) !important;
            color: #D97706 !important;
            border: 1px solid rgba(245, 158, 11, 0.2) !important;
        }
        .badge.bg-danger-lt {
            background-color: rgba(239, 68, 68, 0.1) !important;
            color: #DC2626 !important;
            border: 1px solid rgba(239, 68, 68, 0.2) !important;
        }

        /* Premium Pagination Styles */
        .pagination .page-link:hover {
            background-color: #F1F5F9 !important;
            border-color: #CBD5E1 !important;
            color: var(--tblr-primary) !important;
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.06);
        }
        .pagination .page-item.active .page-link:hover {
            transform: none;
        }
        .card-footer .pagination {
            margin-bottom: 0;
        }
        .card-footer {
            padding: 0.75rem 1.5rem !important;
        }

        /* Footer Custom Styles */
        .footer .hover-primary {
            transition: color 0.2s ease, transform 0.2s ease;
        }
        .footer .hover-primary:hover {
            color: var(--tblr-primary) !important;
        }
        .footer button.hover-shadow:hover {
            background-color: var(--tblr-primary) !important;
            color: #ffffff !important;
            box-shadow: 0 4px 10px rgba(11, 107, 31, 0.25) !important;
            transform: translateY(-2px);
        }

        /* ============ MOBILE RESPONSIVE OVERRIDES ============ */
        @media (max-width: 991.98px) {
            .navbar-brand {
                margin: 0 !important;
            }
            .navbar-nav {
                padding: 0.5rem 0;
            }
            .navbar-vertical .navbar-nav .nav-link {
                padding: 0.75rem 1rem !important;
                margin: 0 !important;
                width: 100% !important;
                display: flex !important;
                align-items: center !important;
                color: rgba(255, 255, 255, 0.85) !important;
            }
            .navbar-vertical .dropdown-menu {
                background: rgba(0, 0, 0, 0.15) !important;
            }
            .navbar-vertical .dropdown-item {
                color: rgba(255, 255, 255, 0.8) !important;
            }
            /* Clean collapsible navbar styling on mobile */
            .navbar-collapse {
                margin-top: 0.75rem;
                padding: 0.5rem;
            }
            /* Fix profile dropdown positioning on mobile */
            .dropdown-menu-end {
                position: absolute !important;
                right: 0 !important;
                left: auto !important;
                float: right !important;
            }
        }
    </style>
    @yield('styles')
</head>
<body class="layout-fluid">
    <div class="page">
        <!-- Sidebar Navigation -->
        <aside class="navbar navbar-vertical navbar-expand-lg navbar-dark d-print-none" style="background: linear-gradient(180deg, #0B6B1F 0%, #063D11 100%) !important; border-right: 1px solid rgba(255, 255, 255, 0.08) !important;">
            <div class="container-fluid">
                <!-- Burger Button for Mobile -->
                <button class="navbar-toggler border-0 text-white" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu" aria-controls="sidebar-menu" aria-expanded="false" aria-label="Toggle navigation" style="padding: 0.25rem;">
                    <i class="fas fa-bars fa-lg text-white"></i>
                </button>
                
                <!-- Logo & Brand -->
                <h1 class="navbar-brand pe-0 pe-md-3 mt-lg-2 mb-1">
                    <a href="{{ url('/') }}" class="d-flex align-items-center justify-content-center text-decoration-none">
                        <img src="{{ asset('logo-thifan.png') }}" alt="Thifan Po Khan" class="navbar-brand-image bg-white p-1 rounded-circle" style="height: 44px; width: 44px; min-width: 44px; object-fit: contain;">
                        <span class="ms-2 d-lg-none d-xl-inline text-white" style="font-family: var(--tblr-font-display); font-weight: 800; font-size: 1.15rem; letter-spacing: -0.5px;">Thifan Po Khan</span>
                    </a>
                </h1>
                <div class="brand-separator d-none d-lg-block" style="margin: 0.4rem 0.5rem !important;"></div>
                
                <!-- User Avatar in Mobile view -->
                <div class="navbar-nav flex-row d-lg-none gap-2">
                    @auth
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown">
                            <span class="avatar avatar-sm rounded-circle" style="background-image: url(https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=FFD83D&color=000)"></span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                            <a href="#" class="dropdown-item">Profile & account</a>
                            <div class="dropdown-divider"></div>
                            <a href="{{ route('logout') }}" class="dropdown-item" onclick="event.preventDefault(); document.getElementById('logout-form-mobile').submit();">Logout</a>
                            <form id="logout-form-mobile" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                        </div>
                    </div>
                    @endauth
                </div>

                <!-- Navigation Menus -->
                <div class="collapse navbar-collapse" id="sidebar-menu">
                    <ul class="navbar-nav pt-lg-1 d-flex flex-column gap-1 w-100">
                        @auth
                            @if(Auth::user()->role === 'pelatih')
                                <!-- Pelatih Navigation Menu -->
                                <div class="sidebar-heading">MENU UTAMA</div>
                                <li class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
                                    <a class="nav-link d-inline-flex align-items-center gap-2" href="{{ route('home') }}">
                                        <span class="nav-link-icon"><i class="fas fa-home"></i></span>
                                        <span class="nav-link-title">Dashboard</span>
                                    </a>
                                </li>
                                <li class="nav-item {{ request()->routeIs('tamids.*') ? 'active' : '' }}">
                                    <a class="nav-link d-inline-flex align-items-center gap-2" href="{{ route('tamids.index') }}">
                                        <span class="nav-link-icon"><i class="fas fa-user-graduate"></i></span>
                                        <span class="nav-link-title">Kelola Tamid</span>
                                    </a>
                                </li>
                                <li class="nav-item {{ request()->routeIs('lanahs.*') ? 'active' : '' }}">
                                    <a class="nav-link d-inline-flex align-items-center gap-2" href="{{ route('lanahs.index') }}">
                                        <span class="nav-link-icon"><i class="fas fa-mosque"></i></span>
                                        <span class="nav-link-title">Kelola Lanah</span>
                                    </a>
                                </li>
                                <li class="nav-item {{ request()->routeIs('uniform-orders.*') ? 'active' : '' }}">
                                    <a class="nav-link d-inline-flex align-items-center gap-2" href="{{ route('uniform-orders.index') }}">
                                        <span class="nav-link-icon"><i class="fas fa-tshirt"></i></span>
                                        <span class="nav-link-title">Pemesanan Seragam</span>
                                    </a>
                                </li>
                                <li class="nav-item {{ request()->routeIs('sks.*') ? 'active' : '' }}">
                                    <a class="nav-link d-inline-flex align-items-center gap-2" href="{{ route('sks.index') }}">
                                        <span class="nav-link-icon"><i class="fas fa-file-contract"></i></span>
                                        <span class="nav-link-title">Status SK</span>
                                    </a>
                                </li>
                            @else
                                <!-- Admin/Management Navigation Menu -->
                                <div class="sidebar-heading">MENU UTAMA</div>
                                <li class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
                                    <a class="nav-link d-inline-flex align-items-center gap-2" href="{{ route('home') }}">
                                        <span class="nav-link-icon"><i class="fas fa-home"></i></span>
                                        <span class="nav-link-title">Dashboard</span>
                                    </a>
                                </li>
                                <li class="nav-item {{ request()->routeIs('sks.*') ? 'active' : '' }}">
                                    <a class="nav-link d-inline-flex align-items-center gap-2" href="{{ route('sks.index') }}">
                                        <span class="nav-link-icon"><i class="fas fa-file-contract"></i></span>
                                        <span class="nav-link-title">Surat Keputusan (SK)</span>
                                    </a>
                                </li>
                                <li class="nav-item {{ request()->routeIs('trainer-registrations.*') ? 'active' : '' }}">
                                    <a class="nav-link d-inline-flex align-items-center gap-2" href="{{ route('trainer-registrations.index') }}">
                                        <span class="nav-link-icon"><i class="fas fa-user-plus"></i></span>
                                        <span class="nav-link-title">Pendaftaran Pelatih</span>
                                    </a>
                                </li>

                                <div class="sidebar-heading">MASTER DATA</div>
                                <li class="nav-item {{ request()->routeIs('coaches.*') ? 'active' : '' }}">
                                    <a class="nav-link d-inline-flex align-items-center gap-2" href="{{ route('coaches.index') }}">
                                        <span class="nav-link-icon"><i class="fas fa-user-tie"></i></span>
                                        <span class="nav-link-title">Pelatih</span>
                                    </a>
                                </li>
                                <li class="nav-item {{ request()->routeIs('lanahs.*') ? 'active' : '' }}">
                                    <a class="nav-link d-inline-flex align-items-center gap-2" href="{{ route('lanahs.index') }}">
                                        <span class="nav-link-icon"><i class="fas fa-mosque"></i></span>
                                        <span class="nav-link-title">Lanah</span>
                                    </a>
                                </li>
                                <li class="nav-item {{ request()->routeIs('tamids.*') ? 'active' : '' }}">
                                    <a class="nav-link d-inline-flex align-items-center gap-2" href="{{ route('tamids.index') }}">
                                        <span class="nav-link-icon"><i class="fas fa-user-graduate"></i></span>
                                        <span class="nav-link-title">Tamid</span>
                                    </a>
                                </li>

                                <div class="sidebar-heading">INVENTARIS & SERAGAM</div>
                                <li class="nav-item {{ request()->routeIs('uniform-products.*') ? 'active' : '' }}">
                                    <a class="nav-link d-inline-flex align-items-center gap-2" href="{{ route('uniform-products.index') }}">
                                        <span class="nav-link-icon"><i class="fas fa-store"></i></span>
                                        <span class="nav-link-title">Katalog Produk</span>
                                    </a>
                                </li>
                                <li class="nav-item {{ request()->routeIs('uniform-orders.*') ? 'active' : '' }}">
                                    <a class="nav-link d-inline-flex align-items-center gap-2" href="{{ route('uniform-orders.index') }}">
                                        <span class="nav-link-icon"><i class="fas fa-shopping-bag"></i></span>
                                        <span class="nav-link-title">Pesanan Seragam</span>
                                    </a>
                                </li>
                            @endif
                        @endauth
                    </ul>
                </div>
            </div>
        </aside>

        <!-- Page Wrapper containing content -->
        <div class="page-wrapper">
            <!-- Unified Topbar Header for Desktop -->
        <header class="navbar navbar-expand-md d-none d-lg-flex d-print-none bg-white" style="border-bottom: 1px solid rgba(226, 232, 240, 0.8) !important; border-top: none !important; border-left: none !important; border-right: none !important; border-radius: 0 !important; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02) !important; padding-top: 0.75rem; padding-bottom: 0.75rem; min-height: 60px; width: 100% !important; max-width: 100% !important; margin: 0 !important; padding-left: 0 !important; padding-right: 0 !important;">
            <div class="container-fluid ps-4 pe-4">
                <div class="d-flex align-items-center justify-content-between w-100">
                    <!-- Search Form -->
                    <div class="d-flex align-items-center" style="width: 320px;">
                        <form action="" method="GET" class="w-100 position-relative">
                            <input type="text" class="form-control bg-white border" placeholder="Cari tamid, pelatih, lanah..." style="border-radius: 20px; padding-left: 1.25rem; padding-right: 2.5rem; height: 38px; box-shadow: 0 2px 4px rgba(0,0,0,0.01);">
                            <i class="fas fa-search position-absolute text-muted" style="right: 1.25rem; top: 50%; transform: translateY(-50%);"></i>
                        </form>
                    </div>

                    <!-- Right side buttons -->
                    <div class="d-flex align-items-center gap-3">
                        @php
                            $pendingTrainers = collect();
                            $pendingCount = 0;
                            if (Auth::check() && Auth::user()->role !== 'pelatih') {
                                $pendingTrainers = \App\Models\TrainerRegistration::where('status', 'pending')->latest()->take(5)->get();
                                $pendingCount = \App\Models\TrainerRegistration::where('status', 'pending')->count();
                            }
                        @endphp
                        <!-- Notification Dropdown -->
                        <div class="dropdown">
                            <div class="position-relative cursor-pointer" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <div class="avatar avatar-sm rounded-circle bg-white border" style="width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
                                    <i class="far fa-bell text-dark" style="font-size: 0.95rem;"></i>
                                </div>
                                @if($pendingCount > 0)
                                    <span class="badge bg-danger rounded-circle position-absolute text-white" style="top: -2px; right: -2px; width: 18px; height: 18px; display: flex; align-items: center; justify-content: center; font-size: 0.65rem; border: 2px solid #fff;">{{ $pendingCount }}</span>
                                @endif
                            </div>
                            <div class="dropdown-menu dropdown-menu-end dropdown-menu-card p-0" style="width: 320px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border: 1px solid rgba(0,0,0,0.08);">
                                <div class="card border-0 m-0">
                                    <div class="card-header py-2 px-3 d-flex justify-content-between align-items-center bg-light" style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
                                        <h4 class="card-title mb-0" style="font-size: 0.85rem; font-weight: 700; color: #1e293b;">Notifikasi</h4>
                                        @if($pendingCount > 0)
                                            <span class="badge bg-red-lt" style="font-size: 0.7rem;">{{ $pendingCount }} Baru</span>
                                        @endif
                                    </div>
                                    <div class="list-group list-group-flush list-group-hoverable overflow-auto" style="max-height: 250px;">
                                        @forelse($pendingTrainers as $reg)
                                            <a href="{{ route('trainer-registrations.show', $reg->id) }}" class="list-group-item list-group-item-action py-2 px-3 text-decoration-none border-bottom">
                                                <div class="d-flex align-items-center justify-content-between mb-1">
                                                    <span class="fw-bold text-dark small">{{ $reg->nama_lengkap }}</span>
                                                    <span class="text-secondary" style="font-size: 0.7rem;">{{ $reg->created_at->diffForHumans() }}</span>
                                                </div>
                                                <div class="text-secondary" style="font-size: 0.75rem; white-space: normal; line-height: 1.3;">
                                                    Pendaftaran pelatih baru memerlukan persetujuan.
                                                </div>
                                            </a>
                                        @empty
                                            <div class="list-group-item text-center py-4 text-secondary small">
                                                <i class="far fa-bell-slash fa-lg mb-2 d-block text-muted" style="font-size: 1.5rem;"></i>
                                                Tidak ada notifikasi baru
                                            </div>
                                        @endforelse
                                    </div>
                                    @if(Auth::user()->role !== 'pelatih' && $pendingCount > 0)
                                        <div class="card-footer py-2 text-center bg-light" style="border-bottom-left-radius: 12px; border-bottom-right-radius: 12px;">
                                            <a href="{{ route('trainer-registrations.index') }}" class="small fw-bold text-success text-decoration-none">Lihat Semua Pendaftaran</a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <!-- User Profile Dropdown -->
                        <div class="dropdown">
                            <div class="d-flex align-items-center gap-2 border bg-white p-1 rounded-pill pe-3 cursor-pointer" style="box-shadow: 0 2px 4px rgba(0,0,0,0.02);" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0B6B1F&color=fff" class="rounded-circle" style="width: 30px; height: 30px; object-fit: cover;">
                                <div class="text-start leading-tight">
                                    <div class="fw-bold text-dark" style="font-size: 0.8rem; line-height: 1.2;">{{ Auth::user()->name }}</div>
                                    <div class="text-secondary small" style="font-size: 0.7rem; line-height: 1;">{{ ucfirst(str_replace('_', ' ', Auth::user()->role)) }}</div>
                                </div>
                                <i class="fas fa-chevron-down text-muted small ms-1" style="font-size: 0.7rem;"></i>
                            </div>
                            <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                                <a href="{{ route('profile.settings') }}" class="dropdown-item"><i class="fas fa-user-circle me-2"></i> Profile & account</a>
                                <div class="dropdown-divider"></div>
                                <a href="{{ route('logout') }}" class="dropdown-item text-danger" onclick="event.preventDefault(); document.getElementById('logout-form-unified').submit();">
                                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                                </a>
                                <form id="logout-form-unified" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Desktop Page Title and Calendar Header -->
        <div class="d-none d-lg-block d-print-none px-4 pt-4 pb-2" style="background: transparent;">
            <div class="container-fluid px-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        @if(request()->routeIs('home'))
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="badge bg-success-lt px-2 py-0.5 text-success fw-bold uppercase" style="font-size: 0.65rem; letter-spacing: 0.8px; border-radius: 12px;">System Overview</span>
                            </div>
                            <h1 class="fw-bold mb-1 text-dark" style="font-family: var(--tblr-font-display); font-size: 1.85rem; font-weight: 800; line-height: 1.2;">
                                Selamat datang kembali, <span class="text-success">{{ Auth::user()->name }}</span> <span style="font-size: 1.5rem;">👋</span>
                            </h1>
                            <div class="text-secondary small d-flex align-items-center gap-2" style="font-size: 0.85rem;">
                                <i class="far fa-clock text-muted"></i> Berikut ringkasan aktivitas sistem hari ini.
                            </div>
                        @else
                            <div class="text-secondary small mb-1" style="font-size: 0.85rem; font-weight: 500;">
                                @yield('page-pretitle', 'Overview')
                            </div>
                            <h1 class="fw-bold mb-0 text-dark" style="font-family: var(--tblr-font-display); font-size: 1.6rem; font-weight: 800; line-height: 1.2;">
                                @yield('page-title', 'Dashboard')
                            </h1>
                        @endif
                    </div>

                    <div class="d-flex align-items-center gap-3">
                        @hasSection('page-actions')
                            <div class="btn-list">
                                @yield('page-actions')
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Page Title & Actions -->
        @hasSection('page-title')
        <div class="d-lg-none px-4 pt-3 pb-1">
            <div class="page-pretitle text-secondary small" style="font-size: 0.72rem;">@yield('page-pretitle')</div>
            <div class="d-flex align-items-center justify-content-between">
                <h2 class="h3 fw-bold text-dark mb-0">@yield('page-title')</h2>
                @hasSection('page-actions')
                    <div class="btn-list">
                        @yield('page-actions')
                    </div>
                @endif
            </div>
        </div>
        @endif

        <!-- Main Page Content body -->
        <div class="page-body" style="padding-top: 1rem; padding-bottom: 2rem;">
            <div class="container-fluid px-4">
                @yield('content')
            </div>
        </div>
            
            <footer class="footer footer-transparent d-print-none mt-auto py-3">
                <div class="container-xl">
                    <div class="text-center text-muted">
                        <div class="d-inline-flex align-items-center justify-content-center gap-2 mb-1 flex-wrap">
                            <img src="{{ asset('logo-thifan.png') }}" alt="Thifan Logo" style="height: 20px; width: 20px; object-fit: contain;">
                            <span class="fw-bold text-dark" style="font-size: 0.875rem;">{{ config('app.name', 'Thifan Tsou Kwan') }}</span>
                            <span class="badge bg-secondary-lt text-secondary fw-semibold" style="font-size: 0.7rem; padding: 0.15rem 0.5rem; border-radius: 4px;">v1.0.0</span>
                        </div>
                        <div class="small text-muted" style="font-size: 0.8rem;">
                            Copyright &copy; {{ date('Y') }} <strong class="text-secondary">{{ config('app.name', 'Thifan Tsou Kwan') }}</strong>. All rights reserved.
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <!-- Global Toast Notifications -->
    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1060; margin-top: 15px;">
        @if(session('success'))
            <div class="toast show align-items-center text-white bg-success border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="4000" style="border-radius: 12px;">
                <div class="d-flex">
                    <div class="toast-body d-flex align-items-center gap-3 py-3 px-4">
                        <i class="fas fa-check-circle" style="font-size: 1.25rem;"></i>
                        <div>
                            <strong class="d-block" style="font-size: 0.85rem; font-weight: 700; margin-bottom: 2px;">Berhasil!</strong>
                            <span style="font-size: 0.75rem; opacity: 0.95;">{{ session('success') }}</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white me-3 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="toast show align-items-center text-white bg-danger border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="4000" style="border-radius: 12px;">
                <div class="d-flex">
                    <div class="toast-body d-flex align-items-center gap-3 py-3 px-4">
                        <i class="fas fa-exclamation-circle" style="font-size: 1.25rem;"></i>
                        <div>
                            <strong class="d-block" style="font-size: 0.85rem; font-weight: 700; margin-bottom: 2px;">Gagal!</strong>
                            <span style="font-size: 0.75rem; opacity: 0.95;">{{ session('error') }}</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white me-3 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@latest/dist/js/tabler.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Auto-hide global toasts
            const toasts = document.querySelectorAll('.toast-container .toast');
            toasts.forEach(toast => {
                const delay = parseInt(toast.getAttribute('data-bs-delay')) || 4000;
                
                // Set timeout to start fade-out
                setTimeout(() => {
                    toast.style.transition = 'opacity 0.5s ease-out, transform 0.5s ease-out';
                    toast.style.opacity = '0';
                    toast.style.transform = 'translateY(10px)';
                    
                    // Remove from DOM after transition finishes
                    setTimeout(() => {
                        toast.remove();
                    }, 500);
                }, delay);

                // Handle close button click
                const closeBtn = toast.querySelector('.btn-close');
                if (closeBtn) {
                    closeBtn.addEventListener('click', function () {
                        toast.remove();
                    });
                }
            });
        });
    </script>
    @yield('scripts')
</body>
</html>
