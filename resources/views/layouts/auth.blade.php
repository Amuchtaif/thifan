<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Autentikasi') - {{ config('app.name', 'Thifan Po Khan') }}</title>
    <link rel="icon" href="{{ asset('logo-thifan.png') }}" type="image/png">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tabler Core CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@latest/dist/css/tabler.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #0B6B1F;
            --primary-dark: #074714;
            --primary-light: #2E8B32;
            --accent: #FFD83D;
            --dark: #1F2937;
            --bg-gradient: linear-gradient(135deg, #073710 0%, #0F5E1C 50%, #15803D 100%);
            --font-display: 'Outfit', sans-serif;
            --font-body: 'Poppins', sans-serif;
        }

        body {
            font-family: var(--font-body);
            background: var(--bg-gradient) no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            margin: 0;
            padding: 4rem 1rem;
            position: relative;
            overflow-x: hidden;
            overflow-y: auto;
        }

        /* Decorative geometric background elements */
        .bg-circle {
            position: absolute;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255,216,61,0.08) 0%, rgba(255,255,255,0) 70%);
            pointer-events: none;
            z-index: 0;
        }
        .bg-circle-1 {
            width: 600px;
            height: 600px;
            top: -200px;
            left: -200px;
        }
        .bg-circle-2 {
            width: 500px;
            height: 500px;
            bottom: -150px;
            right: -100px;
        }

        .auth-container {
            width: 100%;
            max-width: 540px;
            z-index: 1;
        }

        .auth-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
            padding: 3rem 2.5rem;
            transition: all 0.3s ease;
        }

        @media (max-width: 576px) {
            body {
                padding: 1.5rem 0.5rem !important;
            }
            .auth-card {
                padding: 1.75rem 1.25rem !important;
                border-radius: 16px !important;
            }
            .auth-title {
                font-size: 1.5rem !important;
            }
            .auth-subtitle {
                font-size: 0.88rem !important;
                margin-bottom: 1.5rem !important;
            }
        }

        .auth-logo {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 72px;
            height: 72px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
        }

        .auth-logo img {
            height: 50px;
            width: auto;
        }

        .auth-title {
            font-family: var(--font-display);
            color: var(--dark);
            font-weight: 800;
            font-size: 1.75rem;
            letter-spacing: -0.5px;
            margin-bottom: 0.5rem;
        }

        .auth-subtitle {
            color: #6B7280;
            font-size: 0.95rem;
            margin-bottom: 2rem;
        }

        /* Form elements premium override */
        .form-label {
            font-weight: 600;
            color: var(--dark);
            font-size: 0.88rem;
            margin-bottom: 0.5rem;
        }

        .form-control, .form-select {
            border-radius: 12px;
            border: 1.5px solid #E5E7EB;
            padding: 0.75rem 1rem;
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(11, 107, 31, 0.15);
        }

        .btn-auth-primary {
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 0.85rem 1.5rem;
            font-weight: 600;
            font-size: 1rem;
            width: 100%;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(11, 107, 31, 0.25);
        }

        .btn-auth-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(11, 107, 31, 0.35);
            color: white;
        }

        .btn-auth-primary:active {
            transform: translateY(0);
        }

        .auth-footer-link {
            color: var(--primary);
            font-weight: 600;
            text-decoration: none;
            transition: color 0.2s;
        }

        .auth-footer-link:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }
    </style>
    @yield('styles')
</head>
<body>
    <!-- Decorative BG Elements -->
    <div class="bg-circle bg-circle-1"></div>
    <div class="bg-circle bg-circle-2"></div>

    <div class="auth-container">
        @yield('content')
    </div>

    <!-- Tabler Core JS -->
    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@latest/dist/js/tabler.min.js"></script>
    @yield('scripts')
</body>
</html>
