<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') - {{ config('app.name', 'Thifan Po Khan') }}</title>
    <link rel="icon" href="{{ asset('logo-thifan.png') }}" type="image/png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@latest/dist/css/tabler.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #0B6B1F;
            --primary-dark: #074714;
            --primary-light: #2E8B32;
            --accent: #FFD83D;
            --accent-dark: #e5bf26;
            --light-yellow: #FFF7D6;
            --dark: #1F2937;
            --gray: #6B7280;
            --border: #E5E7EB;
            --bg: #F8FAFC;
            --white: #FFFFFF;

            --font-display: 'Poppins', sans-serif;
            --font-body: 'Inter', sans-serif;

            --shadow-sm: 0 1px 3px rgba(0,0,0,.05);
            --shadow-md: 0 10px 25px -5px rgba(11,107,31,0.08), 0 8px 10px -6px rgba(11,107,31,0.08);
            --shadow-lg: 0 20px 40px -15px rgba(31,41,55,0.1);

            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 24px;
        }

        html, body {
            width: 100%;
            max-width: 100%;
            margin: 0 !important;
            padding: 0 !important;
            overflow-x: hidden;
            height: auto !important;
            min-height: 100vh !important;
        }

        body {
            font-family: var(--font-body);
            background-color: var(--bg);
            color: var(--dark);
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: var(--font-display);
            font-weight: 700;
        }

        .container-custom {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* ============ SECTION BACKGROUNDS ============ */
        .bg-section-white {
            background-color: var(--white);
        }

        .bg-section-light {
            background-color: var(--bg);
        }

        .bg-section-yellow {
            background: linear-gradient(135deg, #FFFDF0 0%, #FFF7D6 100%);
        }

        /* ============ NAVBAR ============ */
        #mainNavbar {
            z-index: 1050 !important;
            background-color: transparent !important;
            background: transparent !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
            border: none !important;
            box-shadow: none !important;
            border-bottom: none !important;
            transition: all 0.4s ease !important;
            min-height: 76px;
            padding: 10px 0;
        }

        #mainNavbar.navbar-scrolled {
            background-color: rgba(7, 55, 16, 0.65) !important;
            background: rgba(7, 55, 16, 0.65) !important;
            backdrop-filter: blur(40px) !important;
            -webkit-backdrop-filter: blur(40px) !important;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.15) !important;
            padding: 5px 0;
        }

        .navbar-landing .nav-link {
            color: rgba(255, 255, 255, 0.8) !important;
            font-weight: 500;
            padding: 0.6rem 1.2rem;
            transition: all 0.2s ease;
            font-size: 0.95rem;
        }

        .navbar-landing .nav-link:hover {
            color: var(--accent) !important;
            background: transparent !important;
        }

        .navbar-landing .nav-link.active {
            color: var(--accent) !important;
            font-weight: 600;
            background: transparent !important;
        }

        /* Scrolled Text Colors for Contrast */
        #mainNavbar.navbar-scrolled .navbar-brand span {
            color: var(--white) !important;
        }

        #mainNavbar.navbar-scrolled .nav-link {
            color: rgba(255, 255, 255, 0.8) !important;
        }

        #mainNavbar.navbar-scrolled .nav-link:hover {
            color: var(--accent) !important;
            background: transparent !important;
        }

        #mainNavbar.navbar-scrolled .nav-link.active {
            color: var(--accent) !important;
            background: transparent !important;
            font-weight: 600;
        }

        #mainNavbar.navbar-scrolled .navbar-toggler {
            color: var(--white) !important;
        }

        #mainNavbar.navbar-scrolled .btn-outline-light-custom {
            border-color: rgba(255, 255, 255, 0.4) !important;
            color: var(--white) !important;
        }

        #mainNavbar.navbar-scrolled .btn-outline-light-custom:hover {
            background-color: var(--primary) !important;
            color: var(--white) !important;
        }

        /* ============ BUTTONS ============ */
        .btn-custom {
            border-radius: 99px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            font-family: var(--font-display);
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-primary-custom {
            background-color: var(--primary);
            color: var(--white);
        }

        .btn-primary-custom:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(11, 107, 31, 0.2);
            color: var(--white);
        }

        .btn-secondary-custom {
            background-color: var(--accent);
            color: var(--dark);
        }

        .btn-secondary-custom:hover {
            background-color: var(--accent-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255, 216, 61, 0.25);
            color: var(--dark);
        }

        .btn-outline-custom {
            border: 2px solid var(--primary);
            color: var(--primary);
            background: transparent;
        }

        .btn-outline-custom:hover {
            background-color: var(--primary);
            color: var(--white);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(11, 107, 31, 0.15);
        }

        .btn-outline-light-custom {
            border: 2px solid rgba(255, 255, 255, 0.4);
            color: var(--white);
            background: transparent;
        }

        .btn-outline-light-custom:hover {
            background-color: var(--white);
            color: var(--primary);
            border-color: var(--white);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255, 255, 255, 0.15);
        }

        /* ============ FOOTER ============ */
        .footer-landing {
            background-color: #063A17 !important;
            background-image: none !important;
            color: rgba(255, 255, 255, 0.8) !important;
            padding: 5rem 0 3rem !important;
            font-size: 0.95rem;
            position: relative;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }

        .footer-landing h5 {
            color: #FFD83D !important;
            font-weight: 700;
            margin-bottom: 1.5rem;
            font-size: 1.1rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            position: relative;
            padding-bottom: 0px !important;
        }

        .footer-landing h5::after {
            display: none !important;
        }

        .footer-link-list li {
            margin-bottom: 0.6rem;
        }

        .footer-link-list a {
            color: rgba(255, 255, 255, 0.75) !important;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .footer-link-list a:hover {
            color: #FFD83D !important;
            padding-left: 4px;
        }

        .footer-social-icon {
            background-color: #0B6B1F !important;
            color: white !important;
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.2s ease;
        }

        .footer-social-icon:hover {
            transform: translateY(-2px);
            background-color: #FFD83D !important;
            color: #063A17 !important;
        }

        .footer-bottom {
            margin-top: 3rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Back to top button */
        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: var(--primary);
            color: var(--white);
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 999;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 8px 24px rgba(11, 107, 31, 0.3);
        }

        .back-to-top.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .back-to-top:hover {
            background: var(--primary-dark);
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(11, 107, 31, 0.4);
        }

        .back-to-top svg {
            width: 22px;
            height: 22px;
        }

        /* ============ RESPONSIVE ============ */
        @media (max-width: 991.98px) {
            .navbar-landing {
                padding: 1rem 0;
            }
            #navMenu {
                flex-basis: 100% !important;
                flex-grow: 1 !important;
                width: 100% !important;
            }
            .navbar-landing:not(.navbar-scrolled) .navbar-collapse.show,
            .navbar-landing:not(.navbar-scrolled) .navbar-collapse.collapsing {
                background: rgba(7, 55, 16, 0.97);
                border-radius: 16px;
                padding: 1.5rem;
                margin-top: 1rem;
                box-shadow: var(--shadow-lg);
            }
            #mainNavbar.navbar-scrolled .navbar-collapse.show,
            #mainNavbar.navbar-scrolled .navbar-collapse.collapsing {
                background: white !important;
                border-radius: 16px;
                padding: 1.5rem;
                margin-top: 1rem;
                box-shadow: var(--shadow-lg);
                border: 1px solid var(--border);
            }
            #mainNavbar.navbar-scrolled .navbar-collapse.show .nav-link {
                color: var(--dark) !important;
            }
            #mainNavbar.navbar-scrolled .navbar-collapse.show .nav-link:hover {
                color: var(--primary) !important;
            }
            #mainNavbar.navbar-scrolled .navbar-collapse.show .btn-outline-light-custom {
                border-color: var(--primary) !important;
                color: var(--primary) !important;
            }
            .navbar-landing .nav-link {
                padding: 0.8rem 1rem !important;
                text-align: center;
            }
            .navbar-landing .navbar-nav {
                width: 100%;
                gap: 10px;
            }
            .footer-newsletter-form {
                flex-direction: column;
                border-radius: 12px;
            }
            .footer-newsletter-form button {
                border-radius: 0 0 11px 11px;
            }
        }
    </style>
</head>
<body>


    <!-- ============ NAVBAR ============ -->
    <nav class="navbar navbar-landing navbar-expand-lg fixed-top" id="mainNavbar">
        <div class="container-custom d-flex flex-wrap align-items-center justify-content-between w-100">
            <!-- Logo -->
            <a href="{{ url('/') }}" class="navbar-brand d-flex align-items-center gap-3 py-1 me-0 text-decoration-none">
                <img src="{{ asset('logo-thifan.png') }}" alt="Thifan Po Khan" style="height: 44px; width: auto;">
                <span class="fw-extrabold text-white d-none d-sm-inline" style="font-size: 1.25rem; letter-spacing: -0.5px;">Thifan Po Khan</span>
            </a>

            <button class="navbar-toggler border-0 text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false" style="padding: 0.25rem;">
                <i class="fas fa-bars fa-lg text-white"></i>
            </button>

            <div class="collapse navbar-collapse flex-grow-0" id="navMenu">
                <ul class="navbar-nav align-items-lg-center gap-lg-2">
                    <li class="nav-item"><a href="{{ url('/') }}" class="nav-link active">Beranda</a></li>
                    <li class="nav-item"><a href="#about" class="nav-link">Tentang</a></li>
                    <li class="nav-item"><a href="#program" class="nav-link">Program</a></li>
                    <li class="nav-item"><a href="#gallery" class="nav-link">Galeri</a></li>
                    <li class="nav-item ms-lg-3"><a href="{{ route('register.create') }}" class="btn-custom btn-secondary-custom py-2 px-4" style="font-size: 0.9rem;">Daftar Pelatih</a></li>
                    <li class="nav-item"><a href="{{ route('login') }}" class="btn-custom btn-outline-light-custom py-2 px-4" style="font-size: 0.9rem; padding-top: 6px !important; padding-bottom: 6px !important;">Masuk</a></li>
                </ul>
            </div>
        </div>
    </nav>

    @yield('content')

    <!-- ============ FOOTER ============ -->
    <footer class="footer-landing">
        <div class="container-custom" style="padding: 0 15px;">
            <div class="row g-4">
                <!-- Logo & Tagline -->
                <div class="col-lg-3 col-md-6 footer-logo-section">
                    <a href="{{ url('/') }}" class="d-inline-flex align-items-center gap-3 text-decoration-none mb-3">
                        <div class="d-flex flex-column" style="line-height: 1.1; font-family: 'Outfit', sans-serif;">
                            <span style="font-size: 0.72rem; font-weight: 700; color: #FFD83D; letter-spacing: 2px;">PERSAUDARAAN</span>
                            <span style="font-size: 1.15rem; font-weight: 800; color: #FFD83D; letter-spacing: 0.5px;">THIFAN PO KHAN</span>
                            <span style="font-size: 0.72rem; font-weight: 700; color: #FFD83D; letter-spacing: 3.5px;">INDONESIA</span>
                        </div>
                    </a>
                    <p class="footer-tagline text-white opacity-75" style="font-size: 0.9rem; line-height: 1.6;">Komitmen kami dalam membina dan mendidik generasi Qur'an yang berakhlak mulia.</p>
                    <!-- Social Icons -->
                    <div class="d-flex gap-2 mt-3">
                        <a href="#" class="footer-social-icon" aria-label="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="footer-social-icon" aria-label="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="footer-social-icon" aria-label="YouTube">
                            <i class="fab fa-youtube"></i>
                        </a>
                        <a href="#" class="footer-social-icon" aria-label="WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>

                <!-- Navigasi -->
                <div class="col-lg-2 col-md-6">
                    <h5 class="text-uppercase" style="border-left: 2px solid #FFD83D; padding-left: 10px; margin-bottom: 1.25rem;">Navigasi</h5>
                    <ul class="footer-link-list list-unstyled" style="padding-left: 0;">
                        <li><a href="{{ url('/') }}">Beranda</a></li>
                        <li><a href="#about">Tentang Kami</a></li>
                        <li><a href="#program">Program</a></li>
                        <li><a href="#facilities">Fasilitas</a></li>
                        <li><a href="#gallery">Galeri</a></li>
                        <li><a href="#info">Informasi</a></li>
                    </ul>
                </div>

                <!-- Program -->
                <div class="col-lg-2 col-md-6">
                    <h5 class="text-uppercase" style="border-left: 2px solid #FFD83D; padding-left: 10px; margin-bottom: 1.25rem;">Program</h5>
                    <ul class="footer-link-list list-unstyled" style="padding-left: 0;">
                        <li><a href="#kepelatihan">Kepelatihan</a></li>
                        <li><a href="#lanah">Lanah</a></li>
                        <li><a href="#tamid">Tamid</a></li>
                        <li><a href="#tahfidz">Tahfidz</a></li>
                        <li><a href="#kegiatan">Kegiatan</a></li>
                    </ul>
                </div>

                <!-- Kontak Kami -->
                <div class="col-lg-5 col-md-6">
                    <h5 class="text-uppercase" style="border-left: 2px solid #FFD83D; padding-left: 10px; margin-bottom: 1.25rem;">Kontak Kami</h5>
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex align-items-start gap-2">
                            <i class="fas fa-map-marker-alt text-white mt-1" style="font-size: 1.1rem; width: 20px;"></i>
                            <span class="text-white opacity-75">Jl. Abu Bakar No.1<br>Komplek Assunnah, Cirebon, Jawa Barat</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-phone-alt text-white" style="font-size: 1.1rem; width: 20px;"></i>
                            <a href="tel:0851xxxxxxxx" class="text-white opacity-75 text-decoration-none">0851-xxxx-xxxx</a>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-envelope text-white" style="font-size: 1.1rem; width: 20px;"></i>
                            <a href="mailto:kmkataba@gmail.com" class="text-white opacity-75 text-decoration-none">kmkataba@gmail.com</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="footer-bottom mt-5 pt-3 text-center">
                <p class="mb-0 text-white opacity-50" style="font-size: 0.85rem;">&copy; 2026 Thifan Po Khan. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button class="back-to-top" id="backToTop" aria-label="Kembali ke atas">
        <i class="fas fa-chevron-up"></i>
    </button>

    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@latest/dist/js/tabler.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const navbar = document.getElementById('mainNavbar');
            const backToTop = document.getElementById('backToTop');

            // ========= Navbar Scroll Effect =========
            function handleNavbarScroll(e) {
                var scrollPos = window.scrollY || 
                                window.pageYOffset || 
                                document.documentElement.scrollTop || 
                                document.body.scrollTop || 
                                (e && e.target && e.target.scrollTop) || 0;
                

                if (scrollPos > 60) {
                    navbar.classList.add('navbar-scrolled');
                } else {
                    navbar.classList.remove('navbar-scrolled');
                }

                // Back to top button visibility
                if (scrollPos > 400) {
                    backToTop.classList.add('visible');
                } else {
                    backToTop.classList.remove('visible');
                }
            }

            window.addEventListener('scroll', handleNavbarScroll, true);
            document.addEventListener('scroll', handleNavbarScroll, true);
            handleNavbarScroll(); // Check on load

            // Back to top click
            backToTop.addEventListener('click', function() {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });

            // ========= ScrollSpy =========
            const sections = document.querySelectorAll("section[id], div[id]");
            const navLinks = document.querySelectorAll(".navbar-landing .nav-link");

            const observerOptions = {
                root: null,
                rootMargin: "-20% 0px -60% 0px",
                threshold: 0
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const id = entry.target.getAttribute("id");
                        navLinks.forEach(link => {
                            link.classList.remove("active");
                            if (link.getAttribute("href") === `#${id}` || (id === "home" && link.getAttribute("href") === "{{ url('/') }}")) {
                                link.classList.add("active");
                            }
                        });
                    }
                });
            }, observerOptions);

            sections.forEach(section => {
                observer.observe(section);
            });

            // Special case for scrolling to top / Beranda
            function handleScrollSpy(e) {
                var scrollPos = window.scrollY || 
                                window.pageYOffset || 
                                document.documentElement.scrollTop || 
                                document.body.scrollTop || 
                                (e && e.target && e.target.scrollTop) || 0;
                if (scrollPos < 100) {
                    navLinks.forEach(link => {
                        link.classList.remove("active");
                        if (link.textContent.trim() === "Beranda") {
                            link.classList.add("active");
                        }
                    });
                }
            }
            window.addEventListener("scroll", handleScrollSpy, true);
            document.addEventListener("scroll", handleScrollSpy, true);
        });
    </script>
    <!-- Ultimate style overrides for navbar background scroll -->
    <style>
        #mainNavbar.navbar-scrolled {
            background-color: rgba(255, 255, 255, 0.85) !important;
            background: rgba(255, 255, 255, 0.85) !important;
            --tblr-navbar-bg: rgba(255, 255, 255, 0.85) !important;
            backdrop-filter: blur(20px) !important;
            -webkit-backdrop-filter: blur(20px) !important;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.08) !important;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        #mainNavbar.navbar-scrolled .navbar-brand span {
            color: #063A17 !important;
        }

        #mainNavbar.navbar-scrolled .nav-link {
            color: #1F2937 !important;
        }

        #mainNavbar.navbar-scrolled .nav-link.active,
        #mainNavbar.navbar-scrolled .nav-link:hover {
            color: #0B6B1F !important;
        }

        #mainNavbar.navbar-scrolled .navbar-toggler {
            color: #1F2937 !important;
        }

        #mainNavbar.navbar-scrolled .navbar-toggler i {
            color: #1F2937 !important;
        }

        #mainNavbar.navbar-scrolled .btn-outline-light-custom {
            border-color: #0B6B1F !important;
            color: #0B6B1F !important;
        }

        #mainNavbar.navbar-scrolled .btn-outline-light-custom:hover {
            background-color: #0B6B1F !important;
            color: #ffffff !important;
        }
    </style>
</body>
</html>
