@extends('layouts.guest')

@section('content')

<!-- Custom styles khusus halaman landing page -->
<style>
    /* ============ HERO SECTION ============ */
    .hero-section {
        background: linear-gradient(135deg, #042d10 0%, #063A17 50%, #084c1f 100%) !important;
        color: white;
        padding: 7rem 0 6rem;
        position: relative;
        overflow: hidden;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: -20%;
        right: -10%;
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, rgba(255, 216, 61, 0.15) 0%, transparent 60%);
        border-radius: 50%;
    }

    .hero-section::after {
        content: '';
        position: absolute;
        bottom: -20%;
        left: -10%;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.08) 0%, transparent 60%);
        border-radius: 50%;
    }

    .hero-badge {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.15);
        color: var(--accent);
        font-weight: 600;
        font-size: 0.9rem;
        padding: 0.5rem 1.25rem;
        border-radius: 99px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .hero-title {
        font-size: 3rem;
        line-height: 1.15;
        font-weight: 800;
        letter-spacing: -1.5px;
    }

    .hero-subtitle {
        font-size: 1.05rem;
        opacity: 0.9;
        line-height: 1.7;
    }

    .hero-img-container {
        position: relative;
        z-index: 2;
    }

    .hero-img-wrap {
        border-radius: var(--radius-xl);
        overflow: hidden;
        border: 8px solid rgba(255, 255, 255, 0.1);
        box-shadow: var(--shadow-lg);
    }

    .hero-card-floating {
        position: absolute;
        bottom: 30px;
        left: -30px;
        background: var(--white);
        color: var(--dark);
        padding: 1.25rem;
        border-radius: var(--radius-lg);
        box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        display: flex;
        align-items: center;
        gap: 12px;
        z-index: 3;
        border-left: 5px solid var(--primary);
    }

    /* ============ SECTION SETTINGS ============ */
    .section-padding {
        padding: 7rem 0;
    }

    .badge-section {
        background-color: var(--light-yellow);
        color: #856404;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        padding: 0.5rem 1.25rem;
        border-radius: 99px;
        font-size: 0.8rem;
    }

    .section-title {
        font-size: 2.1rem;
        font-weight: 800;
        color: var(--dark);
        letter-spacing: -1px;
    }

    .section-title span {
        color: var(--primary);
    }

    .section-desc {
        color: var(--gray);
        max-width: 620px;
        margin: 0 auto;
        font-size: 0.95rem;
        line-height: 1.7;
    }

    /* ============ ABOUT STATS ============ */
    .about-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.5rem;
        margin-bottom: 4rem;
    }

    .about-stat-item {
        text-align: center;
        padding: 2rem 1.5rem;
        border-radius: var(--radius-lg);
        background: linear-gradient(135deg, rgba(11, 107, 31, 0.04) 0%, rgba(11, 107, 31, 0.01) 100%);
        border: 1px solid rgba(11, 107, 31, 0.08);
        transition: all 0.3s ease;
    }

    .about-stat-item:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-md);
        border-color: rgba(11, 107, 31, 0.15);
    }

    .about-stat-number {
        font-family: var(--font-display);
        font-size: 2.3rem;
        font-weight: 800;
        color: var(--primary);
        line-height: 1;
        margin-bottom: 0.5rem;
    }

    .about-stat-label {
        font-size: 0.82rem;
        color: var(--gray);
        font-weight: 500;
    }

    /* ============ ZIGZAG OVERLAPS ============ */
    .zigzag-img-wrap {
        position: relative;
        border-radius: var(--radius-xl);
        overflow: hidden;
        box-shadow: var(--shadow-lg);
    }

    .zigzag-img-wrap img {
        transition: transform 0.6s ease;
    }

    .zigzag-img-wrap:hover img {
        transform: scale(1.05);
    }

    .zigzag-card-overlap {
        background: var(--white);
        border-radius: var(--radius-lg);
        padding: 2.5rem;
        box-shadow: var(--shadow-md);
        border: 1px solid rgba(0,0,0,0.02);
        z-index: 2;
        position: relative;
        border-left: 5px solid var(--primary);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .zigzag-card-overlap:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-lg);
    }

    .zigzag-card-overlap .card-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: linear-gradient(135deg, rgba(11, 107, 31, 0.1) 0%, rgba(11, 107, 31, 0.05) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1.25rem;
    }

    .zigzag-card-overlap h3 {
        font-size: 1.35rem;
    }

    .zigzag-list {
        list-style: none;
        padding: 0;
        margin: 1.25rem 0 0;
    }

    .zigzag-list li {
        padding: 0.4rem 0;
        color: var(--gray);
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.88rem;
    }

    .zigzag-list li .check-icon {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: var(--light-yellow);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 0.75rem;
    }

    /* ============ PROGRAM CARDS ============ */
    .program-card {
        background: var(--white);
        border: 1px solid rgba(0, 0, 0, 0.05);
        border-radius: var(--radius-lg);
        padding: 2.5rem 2rem;
        height: 100%;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }

    .program-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; width: 100%; height: 4px;
        background: linear-gradient(90deg, var(--primary), var(--accent));
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.3s ease;
    }

    .program-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(11, 107, 31, 0.12);
        border-color: transparent;
    }

    .program-card:hover::before {
        transform: scaleX(1);
    }

    .program-card .card-number {
        position: absolute;
        top: 1.5rem;
        right: 1.5rem;
        font-family: var(--font-display);
        font-size: 2rem;
        font-weight: 800;
        color: rgba(11, 107, 31, 0.06);
        line-height: 1;
    }

    .program-icon-box {
        width: 60px;
        height: 60px;
        border-radius: 16px;
        background: linear-gradient(135deg, rgba(11, 107, 31, 0.12) 0%, rgba(46, 139, 50, 0.06) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1.5rem;
        transition: all 0.3s ease;
    }

    .program-card:hover .program-icon-box {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
        transform: scale(1.1) rotate(-5deg);
        box-shadow: 0 8px 20px rgba(11, 107, 31, 0.2);
    }

    /* ============ GALLERY ============ */
    .gallery-filter-tabs {
        display: flex;
        justify-content: center;
        gap: 0.5rem;
        margin-bottom: 3rem;
        flex-wrap: wrap;
    }

    .gallery-filter-tab {
        padding: 0.6rem 1.5rem;
        border-radius: 99px;
        border: 2px solid var(--border);
        background: transparent;
        color: var(--gray);
        font-weight: 600;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.25s ease;
        font-family: var(--font-display);
    }

    .gallery-filter-tab:hover,
    .gallery-filter-tab.active {
        border-color: var(--primary);
        color: var(--white);
        background: var(--primary);
        box-shadow: 0 4px 12px rgba(11, 107, 31, 0.2);
    }

    .gallery-card {
        border-radius: var(--radius-lg);
        overflow: hidden;
        position: relative;
        box-shadow: var(--shadow-sm);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        aspect-ratio: 4/3;
    }

    .gallery-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .gallery-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .gallery-card:hover img {
        transform: scale(1.1);
    }

    .gallery-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 2rem 1.5rem 1.5rem;
        background: linear-gradient(0deg, rgba(0,0,0,0.75) 0%, rgba(0,0,0,0.3) 60%, transparent 100%);
        color: var(--white);
        transform: translateY(100%);
        transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .gallery-card:hover .gallery-overlay {
        transform: translateY(0);
    }

    .gallery-overlay .gallery-tag {
        display: inline-block;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(8px);
        padding: 0.25rem 0.75rem;
        border-radius: 99px;
        font-size: 0.75rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        letter-spacing: 0.5px;
    }

    .gallery-overlay h5 {
        font-size: 1.05rem;
        font-weight: 700;
        margin: 0;
        color: var(--white);
    }

    .gallery-grid-5 {
        display: grid;
        grid-template-columns: repeat(1, minmax(0, 1fr));
        gap: 1.5rem;
    }
    @media (min-width: 576px) {
        .gallery-grid-5 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (min-width: 768px) {
        .gallery-grid-5 {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }
    @media (min-width: 1200px) {
        .gallery-grid-5 {
            grid-template-columns: repeat(5, minmax(0, 1fr));
        }
    }

    /* ============ TESTIMONIALS ============ */
    .testimonial-card {
        background: var(--white);
        border-radius: var(--radius-lg);
        padding: 2.5rem;
        box-shadow: var(--shadow-md);
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        border: 1px solid rgba(0,0,0,0.02);
        position: relative;
        transition: all 0.3s ease;
    }

    .testimonial-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-lg);
    }

    .quote-icon {
        position: absolute;
        top: 1.5rem; right: 2rem;
        font-size: 4rem;
        color: var(--primary);
        opacity: 0.08;
        font-family: serif;
        line-height: 1;
    }

    /* ============ CTA SECTION ============ */
    .cta-card {
        background: linear-gradient(135deg, #094715 0%, #0B6B1F 40%, #15803D 100%);
        border-radius: var(--radius-xl);
        padding: 5rem 3rem;
        position: relative;
        overflow: hidden;
    }

    .cta-card::before {
        content: '';
        position: absolute;
        top: -80px;
        right: -80px;
        width: 300px;
        height: 300px;
        border: 60px solid rgba(255, 216, 61, 0.08);
        border-radius: 50%;
        pointer-events: none;
    }

    .cta-card::after {
        content: '';
        position: absolute;
        bottom: -60px;
        left: -40px;
        width: 200px;
        height: 200px;
        border: 40px solid rgba(255, 255, 255, 0.04);
        border-radius: 50%;
        pointer-events: none;
    }

    .cta-geometric {
        position: absolute;
        pointer-events: none;
    }

    .cta-geometric-1 {
        top: 20%;
        left: 8%;
        width: 24px;
        height: 24px;
        background: rgba(255, 216, 61, 0.15);
        border-radius: 6px;
        transform: rotate(45deg);
        animation: float 6s ease-in-out infinite;
    }

    .cta-geometric-2 {
        bottom: 25%;
        right: 12%;
        width: 16px;
        height: 16px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        animation: float 8s ease-in-out infinite reverse;
    }

    .cta-geometric-3 {
        top: 15%;
        right: 25%;
        width: 32px;
        height: 32px;
        border: 3px solid rgba(255, 255, 255, 0.08);
        border-radius: 8px;
        transform: rotate(20deg);
        animation: float 7s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0) rotate(45deg); }
        50% { transform: translateY(-15px) rotate(45deg); }
    }

    .cta-content {
        position: relative;
        z-index: 2;
    }

    .cta-title {
        font-size: 2.3rem;
        font-weight: 800;
        color: var(--white);
        letter-spacing: -1px;
        line-height: 1.2;
        margin-bottom: 1.25rem;
    }

    .cta-subtitle {
        color: rgba(255, 255, 255, 0.75);
        font-size: 0.95rem;
        line-height: 1.7;
        max-width: 600px;
        margin: 0 auto 2rem;
    }

    .cta-trust-badge {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.9rem;
        margin-top: 1.25rem;
    }

    .cta-trust-badge .avatars {
        display: flex;
    }

    .cta-trust-badge .avatar-circle {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: var(--primary-dark);
        border: 2px solid rgba(255, 255, 255, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
        color: var(--white);
        font-weight: 600;
        margin-left: -8px;
    }

    .cta-trust-badge .avatar-circle:first-child {
        margin-left: 0;
    }

    /* ============ MEDIA QUERIES ============ */
    @media (max-width: 991.98px) {
        .hero-section {
            padding: 5rem 0;
            text-align: center;
        }
        .hero-title {
            font-size: 2.1rem;
        }
        .hero-subtitle {
            margin: 0 auto;
        }
        .hero-card-floating {
            display: none;
        }
        .zigzag-card-overlap {
            margin-top: -2rem;
        }
        .about-stats {
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
        }
        .about-stat-number {
            font-size: 1.75rem;
        }
        .cta-card {
            padding: 3.5rem 2rem;
        }
        .cta-title {
            font-size: 1.75rem;
        }
        .section-title {
            font-size: 1.75rem;
        }
    }

    @media (max-width: 575.98px) {
        .about-stats {
            grid-template-columns: 1fr;
            gap: 0.75rem;
        }
        .about-stat-item {
            padding: 1.5rem;
        }
        .gallery-filter-tabs {
            gap: 0.35rem;
        }
        .gallery-filter-tab {
            padding: 0.5rem 1rem;
            font-size: 0.8rem;
        }
    }

    /* ============ BENEFIT CARDS & TIMELINE STYLES ============ */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .fade-up-anim {
        animation: fadeInUp 0.8s ease-out forwards;
    }

    .benefit-card {
        background: var(--white);
        border-radius: 20px;
        padding: 2.25rem 1.75rem;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
        border: 1px solid rgba(0, 0, 0, 0.02);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        height: 100%;
        position: relative;
        z-index: 2;
    }

    .benefit-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(11, 107, 31, 0.12);
        border-color: rgba(11, 107, 31, 0.1);
    }

    .benefit-icon-box {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background-color: rgba(11, 107, 31, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.5rem;
        font-size: 1.75rem;
        transition: transform 0.3s ease;
    }

    .benefit-card:hover .benefit-icon-box {
        transform: scale(1.1);
    }

    .benefit-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 0.75rem;
    }

    .benefit-desc {
        font-size: 0.85rem;
        color: var(--gray);
        line-height: 1.6;
    }

    .timeline-container {
        position: relative;
        padding: 3rem 0;
    }

    @media (min-width: 992px) {
        .timeline-line {
            position: absolute;
            top: 76px;
            left: 10%;
            right: 10%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary) 0%, var(--accent) 50%, var(--primary) 100%);
            z-index: 1;
        }
    }

    .timeline-step {
        position: relative;
        z-index: 2;
        text-align: center;
        transition: all 0.3s ease;
    }

    .timeline-step:hover {
        transform: scale(1.05);
    }

    .timeline-icon-wrap {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        background-color: var(--white);
        border: 3px solid var(--primary);
        box-shadow: 0 4px 15px rgba(11, 107, 31, 0.15);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        position: relative;
        transition: all 0.3s ease;
    }

    .timeline-step:hover .timeline-icon-wrap {
        border-color: var(--accent);
        box-shadow: 0 6px 20px rgba(11, 107, 31, 0.3);
    }

    .timeline-number {
        position: absolute;
        top: -5px;
        right: -5px;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background-color: var(--accent);
        color: var(--dark);
        font-size: 0.75rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid var(--white);
    }

    .timeline-step-title {
        font-size: 1rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 0.5rem;
    }

    .timeline-step-desc {
        font-size: 0.8rem;
        color: var(--gray);
        line-height: 1.6;
        padding: 0 10px;
    }

    @media (max-width: 991.98px) {
        .timeline-container {
            display: flex;
            flex-direction: column;
            gap: 2.5rem;
            padding-left: 2rem;
            position: relative;
        }
        .timeline-line {
            position: absolute;
            top: 0;
            bottom: 0;
            left: 56px;
            width: 4px;
            background: linear-gradient(180deg, var(--primary) 0%, var(--accent) 50%, var(--primary) 100%);
            z-index: 1;
        }
        .timeline-step {
            display: flex;
            text-align: left;
            align-items: flex-start;
            gap: 1.5rem;
        }
        .timeline-icon-wrap {
            margin: 0;
            flex-shrink: 0;
        }
        .timeline-step-desc {
            padding: 0;
        }
    }
</style>

<!-- ============ HERO SECTION ============ -->
<section id="home" class="hero-section">
    <div class="container-custom">
        <div class="row align-items-center g-5">
            <!-- Left Text Content -->
            <div class="col-lg-6">
                <h1 class="hero-title text-white mb-3">Membina Generasi Qur'ani, Berkarakter &amp; Berdaya Saing</h1>
                <p class="hero-subtitle mb-4">Mencetak generasi tangguh yang mencintai Al-Qur'an, memiliki karakter kepemimpinan kokoh, berakhlak mulia, dan siap memberikan manfaat nyata untuk umat.</p>
                <div class="d-flex flex-wrap justify-content-center justify-content-lg-start gap-3">
                    <a href="{{ route('register.create') }}" class="btn-custom btn-secondary-custom btn-lg">Daftar Menjadi Pelatih</a>
                    <a href="#about" class="btn-custom btn-outline-light-custom btn-lg">Tentang Kami</a>
                </div>
            </div>
            <!-- Right Mockup / Visual -->
            <div class="col-lg-6 hero-img-container mt-5 mt-lg-0 text-center">
                <div class="hero-img-wrap d-inline-block bg-white p-5 shadow-lg">
                    <img src="{{ asset('logo-thifan.png') }}" alt="Logo Thifan Po Khan" class="img-fluid" style="max-height: 320px; width: auto;">
                </div>
                <!-- Floating stat badge -->
                <div class="hero-card-floating">
                    <div style="font-size: 2rem; display: flex; align-items: center; justify-content: center; width: 44px; height: 44px; background: rgba(11, 107, 31, 0.08); border-radius: 50%;">
                        <i class="fas fa-user-shield text-success" style="font-size: 1.25rem;"></i>
                    </div>
                    <div>
                        <div class="fw-bold" style="font-size: 1.1rem; line-height: 1.2;">50+ Pelatih</div>
                        <small class="text-muted">Siap membina &amp; melatih</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============ WHY JOIN US SECTION ============ -->
<section id="about" class="section-padding bg-section-white fade-up-anim">
    <div class="container-custom">
        <div class="text-center mb-5">
            <span class="badge-section">Mengapa Bergabung</span>
            <h2 class="section-title mt-3">Mengapa Bergabung Menjadi <span>Pelatih?</span></h2>
            <p class="section-desc mt-2">Menjadi bagian dari komunitas yang berkomitmen membina generasi berakhlak, berilmu, dan memiliki semangat persaudaraan.</p>
        </div>

        <div class="row g-4">
            <!-- Card 1 -->
            <div class="col-12 col-sm-6 col-md-3">
                <div class="benefit-card text-center p-4">
                    <div class="benefit-icon-box mx-auto d-flex align-items-center justify-content-center">
                        <i class="fas fa-award text-success" style="font-size: 1.8rem;"></i>
                    </div>
                    <h3 class="benefit-title mt-3">Peran Mulia</h3>
                    <p class="benefit-desc mt-2">Menjadi bagian dari amal jariyah dengan membimbing tamid menuju pribadi yang berakhlak, disiplin, dan berilmu.</p>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="col-12 col-sm-6 col-md-3">
                <div class="benefit-card text-center p-4">
                    <div class="benefit-icon-box mx-auto d-flex align-items-center justify-content-center">
                        <i class="fas fa-chart-line text-success" style="font-size: 1.8rem;"></i>
                    </div>
                    <h3 class="benefit-title mt-3">Pengembangan Diri</h3>
                    <p class="benefit-desc mt-2">Mendapatkan pembinaan, pelatihan, serta peningkatan kompetensi secara berkelanjutan.</p>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="col-12 col-sm-6 col-md-3">
                <div class="benefit-card text-center p-4">
                    <div class="benefit-icon-box mx-auto d-flex align-items-center justify-content-center">
                        <i class="fas fa-handshake text-success" style="font-size: 1.8rem;"></i>
                    </div>
                    <h3 class="benefit-title mt-3">Lingkungan Islami</h3>
                    <p class="benefit-desc mt-2">Berkolaborasi bersama para pelatih dalam lingkungan yang penuh ukhuwah dan saling mendukung.</p>
                </div>
            </div>

            <!-- Card 4 -->
            <div class="col-12 col-sm-6 col-md-3">
                <div class="benefit-card text-center p-4">
                    <div class="benefit-icon-box mx-auto d-flex align-items-center justify-content-center">
                        <i class="fas fa-shield-alt text-success" style="font-size: 1.8rem;"></i>
                    </div>
                    <h3 class="benefit-title mt-3">Legalitas &amp; Kejelasan</h3>
                    <p class="benefit-desc mt-2">Setiap pelatih memperoleh Surat Keputusan (SK) resmi, penugasan yang jelas, dan sistem administrasi yang profesional.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============ REGISTRATION WORKFLOW SECTION ============ -->
<section id="program" class="section-padding bg-section-light">
    <div class="container-custom">
        <div class="text-center mb-6">
            <span class="badge-section">Alur Pendaftaran</span>
            <h2 class="section-title mt-3">Alur Pendaftaran <span>Pelatih</span></h2>
            <p class="section-desc mt-2">Hanya beberapa langkah sederhana untuk menjadi bagian dari Persaudaraan Thifan Po Khan Indonesia.</p>
        </div>

        <div class="timeline-container mt-5">
            <div class="timeline-line"></div>
            <div class="row g-4 justify-content-center">
                <!-- Langkah 1 -->
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <div class="timeline-step">
                        <div class="timeline-icon-wrap d-flex align-items-center justify-content-center">
                            <span class="timeline-number">1</span>
                            <i class="fas fa-user-plus text-success" style="font-size: 1.6rem;"></i>
                        </div>
                        <h4 class="timeline-step-title mt-3">Daftar Akun</h4>
                        <p class="timeline-step-desc">Buat akun menggunakan email atau nomor HP aktif untuk memulai proses pendaftaran.</p>
                    </div>
                </div>

                <!-- Langkah 2 -->
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <div class="timeline-step">
                        <div class="timeline-icon-wrap d-flex align-items-center justify-content-center">
                            <span class="timeline-number">2</span>
                            <i class="fas fa-file-alt text-success" style="font-size: 1.6rem;"></i>
                        </div>
                        <h4 class="timeline-step-title mt-3">Lengkapi Formulir</h4>
                        <p class="timeline-step-desc">Isi data diri, pengalaman kepelatihan, serta pilih lanah yang akan diampu sesuai kemampuan.</p>
                    </div>
                </div>

                <!-- Langkah 3 -->
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <div class="timeline-step">
                        <div class="timeline-icon-wrap d-flex align-items-center justify-content-center">
                            <span class="timeline-number">3</span>
                            <i class="fas fa-user-check text-success" style="font-size: 1.6rem;"></i>
                        </div>
                        <h4 class="timeline-step-title mt-3">Verifikasi Data</h4>
                        <p class="timeline-step-desc">Tim admin akan melakukan pemeriksaan dan validasi terhadap data yang telah dikirimkan.</p>
                    </div>
                </div>

                <!-- Langkah 4 -->
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <div class="timeline-step">
                        <div class="timeline-icon-wrap d-flex align-items-center justify-content-center">
                            <span class="timeline-number">4</span>
                            <i class="fas fa-check-circle text-success" style="font-size: 1.6rem;"></i>
                        </div>
                        <h4 class="timeline-step-title mt-3">Persetujuan</h4>
                        <p class="timeline-step-desc">Pimpinan melakukan evaluasi dan memberikan persetujuan atas pengajuan kepelatihan.</p>
                    </div>
                </div>

                <!-- Langkah 5 -->
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <div class="timeline-step">
                        <div class="timeline-icon-wrap d-flex align-items-center justify-content-center">
                            <span class="timeline-number">5</span>
                            <i class="fas fa-certificate text-success" style="font-size: 1.6rem;"></i>
                        </div>
                        <h4 class="timeline-step-title mt-3">SK Diterbitkan</h4>
                        <p class="timeline-step-desc">Setelah disetujui, Surat Keputusan diterbitkan dan pelatih resmi mendapatkan penugasan.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============ GALLERY SECTION ============ -->
<section id="gallery" class="section-padding bg-section-white">
    <div class="container-custom">
        <div class="text-center mb-5">
            <span class="badge-section">Galeri</span>
            <h2 class="section-title mt-3">Dokumentasi <span>Kegiatan</span></h2>
            <p class="section-desc mt-2">Momen-momen berharga dan kebersamaan dalam proses pembinaan santri.</p>
        </div>

        @php
        $galleryItems = [
            ['Pembinaan Karakter', 'Pembinaan', 'doc (1).png'],
            ['Latihan Fisik & Teknik', 'Latihan', 'doc (2).png'],
            ['Ujian Kenaikan Sabuk', 'Ujian', 'doc (3).png'],
            ['Outdoor Survival Camp', 'Outdoor', 'doc (4).png'],
            ['Musyawarah Nasional', 'Event', 'doc (5).png'],
        ];
        @endphp

        <div class="gallery-grid-5">
            @foreach($galleryItems as $item)
            <div class="gallery-card">
                <img src="{{ asset($item[2]) }}" alt="{{ $item[0] }}">
                <div class="gallery-overlay">
                    <span class="gallery-tag">{{ $item[1] }}</span>
                    <h5>{{ $item[0] }}</h5>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>


<!-- ============ CTA SECTION ============ -->
<section class="section-padding bg-section-light">
    <div class="container-custom">
        <div class="cta-card text-center">
            <!-- Decorative geometrics -->
            <div class="cta-geometric cta-geometric-1"></div>
            <div class="cta-geometric cta-geometric-2"></div>
            <div class="cta-geometric cta-geometric-3"></div>

            <div class="cta-content">
                <h2 class="cta-title">Siap Menjadi Bagian<br>Pembina Generasi Unggul?</h2>
                <p class="cta-subtitle">Mari bergabung bersama Persaudaraan Thifan Po Khan Indonesia untuk mengabdikan diri membina akhlaq, hafalan, dan jiwa kepemimpinan generasi bangsa.</p>
                <a href="{{ route('register.create') }}" class="btn-custom btn-secondary-custom btn-lg px-5">Daftar Menjadi Pelatih Sekarang</a>
                <div class="cta-trust-badge">
                    <div class="avatars">
                        <div class="avatar-circle" style="background: #0B6B1F;">AF</div>
                        <div class="avatar-circle" style="background: #15803D;">SA</div>
                        <div class="avatar-circle" style="background: #2E8B32;">RH</div>
                        <div class="avatar-circle" style="background: #094715;">MK</div>
                    </div>
                    <span>Bergabung dengan <strong style="color: rgba(255,255,255,0.9);">500+</strong> pelatih lainnya</span>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // Gallery filter tabs interaction
    document.addEventListener('DOMContentLoaded', function() {
        const filterTabs = document.querySelectorAll('.gallery-filter-tab');
        filterTabs.forEach(tab => {
            tab.addEventListener('click', function() {
                filterTabs.forEach(t => t.classList.remove('active'));
                this.classList.add('active');
            });
        });
    });
</script>

@endsection
