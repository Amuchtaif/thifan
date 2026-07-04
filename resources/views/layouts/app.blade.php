<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', View::hasSection('page-title') ? View::yieldContent('page-title') : 'Dashboard') - {{ config('app.name', 'Thifan Po Khan') }}</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Tabler Core -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@latest/dist/css/tabler.min.css">
    <!-- ApexCharts -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS based on Style Guide -->
    <style>
        :root {
            --tblr-font-sans-serif: 'Inter', -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif;
            --tblr-font-display: 'Outfit', sans-serif;
            --tblr-primary: #0B6B1F;
            --tblr-secondary: #2E8B32;
            --tblr-accent: #FFD83D;
            --tblr-body-bg: #f8fafc;
            --tblr-body-color: #334155;
            --tblr-card-border-radius: 20px;
            margin-left: 0 !important;
        }

        body { 
            font-family: var(--tblr-font-sans-serif); 
            background-color: var(--tblr-body-bg);
            color: var(--tblr-body-color);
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
        }

        /* Header / Navbar styling */
        .navbar {
            background: white !important;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05) !important;
            border-bottom: 1px solid rgba(226, 232, 240, 0.8) !important;
            padding-top: 0.75rem;
            padding-bottom: 0.75rem;
        }

        .nav-item .nav-link {
            border-radius: 0 !important;
            padding: 0.6rem 0.5rem !important;
            margin: 0 0.5rem !important;
            transition: color 0.25s ease !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 0.5rem !important;
            color: #64748b !important;
            font-weight: 500;
            background: transparent !important;
            position: relative;
        }

        .nav-item:hover .nav-link {
            background: transparent !important;
            color: var(--tblr-primary) !important;
        }

        .nav-item.active .nav-link {
            color: var(--tblr-primary) !important;
            background: transparent !important;
            font-weight: 700;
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

        /* ============ MOBILE RESPONSIVE OVERRIDES ============ */
        @media (max-width: 767.98px) {
            .navbar-brand {
                position: absolute !important;
                left: 50% !important;
                transform: translateX(-50%) !important;
                margin: 0 !important;
            }
            .navbar-nav {
                padding: 0.5rem 0;
            }
            .nav-item .nav-link {
                padding: 0.75rem 1rem !important;
                margin: 0 !important;
                width: 100% !important;
                display: flex !important;
                align-items: center !important;
            }
            .nav-item.active .nav-link::after {
                bottom: 0;
                top: 0;
                left: 0;
                right: auto;
                width: 4px;
                height: 100%;
                border-radius: 0 3px 3px 0;
            }
            /* Clean collapsible navbar styling on mobile */
            .navbar-collapse {
                background: white !important;
                border-radius: var(--tblr-card-border-radius);
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
                border: 1px solid rgba(226, 232, 240, 0.8) !important;
                margin-top: 0.75rem;
                padding: 0.5rem;
            }
            .navbar-collapse .navbar {
                box-shadow: none !important;
                border: none !important;
                padding: 0 !important;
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
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    @yield('styles')
</head>
<body class="layout-fluid">
    <div class="page">
        <!-- Top Header -->
        <header class="navbar navbar-expand-md d-print-none">
            <div class="container-xl">
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu" aria-controls="navbar-menu" aria-expanded="false" aria-label="Toggle navigation" style="color: var(--tblr-primary); padding: 0.25rem;">
                    <i class="fas fa-bars fa-lg"></i>
                </button>
                <h1 class="navbar-brand navbar-brand-autodark d-none-navbar-horizontal pe-0 pe-md-3">
                    <a href="{{ url('/') }}" class="d-flex align-items-center text-decoration-none">
                        <img src="{{ asset('logo-thifan.png') }}" alt="Thifan Po Khan" class="navbar-brand-image me-2" style="height: 36px; width: auto; background: none; padding: 0;">
                        <span style="font-family: var(--tblr-font-display); font-weight: 800; color: var(--tblr-primary);">{{ config('app.name', 'Thifan Po Khan') }}</span>
                    </a>
                </h1>
                
                <div class="navbar-nav flex-row order-md-last">
                    @guest
                        @if (Route::has('login'))
                            <div class="nav-item">
                                <a href="{{ route('login') }}" class="nav-link">Login</a>
                            </div>
                        @endif
                    @else


                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown">
                                <span class="avatar avatar-sm" style="background-image: url(https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0B6B1F&color=fff)"></span>
                                <div class="d-none d-xl-block ps-2">
                                    <div>{{ Auth::user()->name }}</div>
                                    <div class="mt-1 small text-secondary">{{ ucfirst(str_replace('_', ' ', Auth::user()->role)) }}</div>
                                </div>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                                <a href="#" class="dropdown-item">Profile & account</a>
                                <div class="dropdown-divider"></div>
                                <a href="{{ route('logout') }}" class="dropdown-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </div>
                        </div>
                    @endguest
                </div>
            </div>
        </header>

        <!-- Secondary Navbar -->
        @auth
        <header class="navbar-expand-md">
            <div class="collapse navbar-collapse" id="navbar-menu">
                <div class="navbar">
                    <div class="container-xl">
                        <ul class="navbar-nav">
                            @if(Auth::user()->role === 'pelatih')
                                <!-- Pelatih Menus -->
                                <li class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
                                    <a class="nav-link d-inline-flex align-items-center gap-2" href="{{ route('home') }}">
                                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l-2 0l9 -9l9 9l-2 0" /><path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7" /><path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6" /></svg>
                                        </span>
                                        <span class="nav-link-title">Dashboard</span>
                                    </a>
                                </li>
                                <li class="nav-item {{ request()->routeIs('tamids.*') ? 'active' : '' }}">
                                    <a class="nav-link d-inline-flex align-items-center gap-2" href="{{ route('tamids.index') }}">
                                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="9" cy="7" r="4" /><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /><path d="M16 3.13a4 4 0 0 1 0 7.75" /><path d="M21 21v-2a4 4 0 0 0 -3 -3.85" /></svg>
                                        </span>
                                        <span class="nav-link-title">Tamid</span>
                                    </a>
                                </li>
                                <li class="nav-item {{ request()->routeIs('lanahs.*') ? 'active' : '' }}">
                                    <a class="nav-link d-inline-flex align-items-center gap-2" href="{{ route('lanahs.index') }}">
                                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 3l8 4.5l0 9l-8 4.5l-8 -4.5l0 -9l8 -4.5" /></svg>
                                        </span>
                                        <span class="nav-link-title">Lanah</span>
                                    </a>
                                </li>
                                <li class="nav-item {{ request()->routeIs('uniform-orders.*') ? 'active' : '' }}">
                                    <a class="nav-link d-inline-flex align-items-center gap-2" href="{{ route('uniform-orders.index') }}">
                                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="6" cy="19" r="2" /><circle cx="17" cy="19" r="2" /><path d="M17 17h-11v-14h-2" /><path d="M6 5l14 1l-1 7h-13" /></svg>
                                        </span>
                                        <span class="nav-link-title">Pemesanan Seragam</span>
                                    </a>
                                </li>
                                <li class="nav-item {{ request()->routeIs('sks.*') ? 'active' : '' }}">
                                    <a class="nav-link d-inline-flex align-items-center gap-2" href="{{ route('sks.index') }}">
                                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 12l2 2l4 -4" /><path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3" /></svg>
                                        </span>
                                        <span class="nav-link-title">Status SK</span>
                                    </a>
                                </li>
                            @else
                                <!-- Admin/Management Menus -->
                                <li class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
                                    <a class="nav-link d-inline-flex align-items-center gap-2" href="{{ route('home') }}">
                                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l-2 0l9 -9l9 9l-2 0" /><path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7" /><path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6" /></svg>
                                        </span>
                                        <span class="nav-link-title">Home</span>
                                    </a>
                                </li>
                                <li class="nav-item dropdown {{ request()->routeIs('coaches.*') || request()->routeIs('lanahs.*') || request()->routeIs('tamids.*') ? 'active' : '' }}">
                                    <a class="nav-link dropdown-toggle d-inline-flex align-items-center gap-2" href="#navbar-base" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
                                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 3l8 4.5l0 9l-8 4.5l-8 -4.5l0 -9l8 -4.5" /><path d="M12 12l8 -4.5" /><path d="M12 12l0 9" /><path d="M12 12l-8 -4.5" /><path d="M16 5.25l-8 4.5" /></svg>
                                        </span>
                                        <span class="nav-link-title">Data Master</span>
                                    </a>
                                    <div class="dropdown-menu">
                                        <div class="dropdown-menu-columns">
                                            <div class="dropdown-menu-column">
                                                <a class="dropdown-item" href="{{ route('coaches.index') }}">Pelatih</a>
                                                <a class="dropdown-item" href="{{ route('lanahs.index') }}">Lanah</a>
                                                <a class="dropdown-item" href="{{ route('tamids.index') }}">Tamid</a>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <li class="nav-item {{ request()->routeIs('sks.*') ? 'active' : '' }}">
                                    <a class="nav-link" href="{{ route('sks.index') }}">
                                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 12l2 2l4 -4" /><path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3" /></svg>
                                        </span>
                                        <span class="nav-link-title">Surat Keputusan (SK)</span>
                                    </a>
                                </li>
                                <li class="nav-item {{ request()->routeIs('trainer-registrations.*') ? 'active' : '' }}">
                                    <a class="nav-link d-inline-flex align-items-center gap-2" href="{{ route('trainer-registrations.index') }}">
                                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 12l2 2l4 -4" /><path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3" /></svg>
                                        </span>
                                        <span class="nav-link-title">Pendaftaran Pelatih</span>
                                    </a>
                                </li>
                                <li class="nav-item dropdown {{ request()->routeIs('uniform-products.*') || request()->routeIs('uniform-orders.*') ? 'active' : '' }}">
                                    <a class="nav-link dropdown-toggle d-inline-flex align-items-center gap-2" href="#navbar-extra" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
                                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10.325 4.317c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756 .426 1.756 2.924 0 3.35a1.724 1.724 0 0 0 -1.066 2.573c.94 1.543 -.826 3.31 -2.37 2.37a1.724 1.724 0 0 0 -2.572 1.065c-.426 1.756 -2.924 1.756 -3.35 0a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37c1 .608 2.296 .07 2.572 -1.065z" /><path d="M9 12a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" /></svg>
                                        </span>
                                        <span class="nav-link-title">Inventaris & Seragam</span>
                                    </a>
                                    <div class="dropdown-menu">
                                        <div class="dropdown-menu-columns">
                                            <div class="dropdown-menu-column">
                                                <a class="dropdown-item" href="{{ route('uniform-products.index') }}">Katalog Produk</a>
                                                <a class="dropdown-item" href="{{ route('uniform-orders.index') }}">Pesanan Seragam</a>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </header>
        @endauth

        <div class="page-wrapper">
            @hasSection('page-title')
                <!-- Page header -->
                <div class="page-header d-print-none" style="margin-bottom: 0;">
                    <div class="container-xl">
                        <div class="row g-2 align-items-center">
                            <div class="col">
                                @hasSection('page-pretitle')
                                    <div class="page-pretitle text-secondary" style="font-weight: 600; letter-spacing: 0.5px;">@yield('page-pretitle')</div>
                                @endif
                                <h2 class="page-title" style="font-family: var(--tblr-font-display); font-weight: 800; color: #1e293b;">@yield('page-title')</h2>
                            </div>
                            @hasSection('page-actions')
                                <div class="col-auto ms-auto d-print-none">
                                    <div class="btn-list">
                                        @yield('page-actions')
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <!-- Page body with neat padding and margin -->
                <div class="page-body" style="padding-top: 1.5rem; padding-bottom: 1.5rem;">
                    <div class="container-xl">
                        @yield('content')
                    </div>
                </div>
            @else
                @yield('content')
            @endif
            
            <footer class="footer footer-transparent d-print-none">
                <div class="container-xl">
                    <div class="row text-center align-items-center flex-row-reverse">
                        <div class="col-12 col-lg-auto mt-3 mt-lg-0">
                            <ul class="list-inline list-inline-dots mb-0">
                                <li class="list-inline-item">
                                    Copyright &copy; {{ date('Y') }}
                                    <a href="." class="link-secondary">{{ config('app.name', 'Thifan Tsou Kwan') }}</a>.
                                    All rights reserved.
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@latest/dist/js/tabler.min.js"></script>
    @yield('scripts')
</body>
</html>
