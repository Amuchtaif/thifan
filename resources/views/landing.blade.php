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

    .hero-section .container-custom {
        position: relative;
        z-index: 2;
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
        pointer-events: none;
        z-index: 1;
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
        pointer-events: none;
        z-index: 1;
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

    .text-justify {
        text-align: justify;
        text-justify: inter-word;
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

    .gallery-grid-photo {
        display: grid;
        grid-template-columns: repeat(1, minmax(0, 1fr));
        gap: 1.5rem;
    }
    @media (min-width: 576px) {
        .gallery-grid-photo {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (min-width: 768px) {
        .gallery-grid-photo {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    /* ============ PORTRAIT VIDEO CARD ============ */
    .video-card-portrait {
        border-radius: var(--radius-lg);
        overflow: hidden;
        position: relative;
        box-shadow: var(--shadow-sm);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        aspect-ratio: 9/16; /* Portrait orientation */
        background: #000;
    }

    .video-card-portrait video {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .video-card-portrait:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .video-card-portrait:hover video {
        transform: scale(1.05);
    }

    .video-play-overlay {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 5;
        background: rgba(11, 107, 31, 0.9);
        width: 54px;
        height: 54px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        transition: all 0.3s ease;
    }
    
    .video-card-portrait:hover .video-play-overlay {
        background: var(--accent);
        transform: translate(-50%, -50%) scale(1.1);
    }

    .video-card-portrait:hover .video-play-overlay i {
        color: #000 !important;
    }

    .video-card-portrait .gallery-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 2rem 1.5rem 1.5rem;
        background: linear-gradient(0deg, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0.4) 60%, transparent 100%);
        color: var(--white);
        transform: translateY(100%);
        transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 6;
    }

    .video-card-portrait:hover .gallery-overlay {
        transform: translateY(0);
    }

    .modal-portrait-video-container {
        aspect-ratio: 9/16;
        width: 100%;
        max-height: 75vh;
        background-color: #000;
        border-radius: var(--radius-md);
        overflow: hidden;
        position: relative;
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

    /* ============ TIMELINE STYLES ============ */
    .timeline-container {
        position: relative;
        padding: 3rem 0;
    }
    .timeline-steps-wrap {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 1.5rem;
        position: relative;
        z-index: 2;
    }
    .timeline-line {
        position: absolute;
        top: 36px;
        left: 10%;
        right: 10%;
        height: 4px;
        background: linear-gradient(90deg, var(--primary) 0%, var(--accent) 50%, var(--primary) 100%);
        z-index: 1;
        transition: all 0.3s ease;
    }

    .timeline-step {
        text-align: center;
        transition: all 0.3s ease;
        position: relative;
        z-index: 2;
    }
    .timeline-step:hover {
        transform: translateY(-5px);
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
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 0.5rem;
    }
    .timeline-step-desc {
        font-size: 0.85rem;
        color: var(--gray);
        line-height: 1.6;
        padding: 0 10px;
    }

    /* Mobile Timeline Responsiveness */
    @media (max-width: 991.98px) {
        .timeline-steps-wrap {
            grid-template-columns: 1fr;
            gap: 2.5rem;
            position: relative;
        }
        .timeline-line {
            position: absolute;
            top: 36px;
            bottom: 36px;
            left: 36px;
            right: auto;
            width: 4px;
            height: auto;
            background: linear-gradient(180deg, var(--primary) 0%, var(--accent) 50%, var(--primary) 100%);
            z-index: 1;
        }
        .timeline-step {
            display: flex;
            text-align: left;
            align-items: center;
            gap: 1.5rem;
            position: relative;
            z-index: 2;
        }
        .timeline-icon-wrap {
            margin: 0;
            flex-shrink: 0;
            z-index: 3;
        }
        .timeline-step-desc {
            padding: 0;
            margin-bottom: 0;
        }
    }

    /* ============ STRUCTURE SECTION ============ */
    .org-card {
        background: var(--white);
        border: 1px solid rgba(0, 0, 0, 0.05);
        border-radius: var(--radius-lg);
        padding: 2rem 1.5rem;
        text-align: center;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        height: 100%;
        box-shadow: var(--shadow-sm);
    }
    .org-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-md);
        border-color: rgba(11, 107, 31, 0.15);
    }
    .org-avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        margin: 0 auto 1.25rem;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: white;
        font-weight: 700;
        border: 3px solid rgba(11, 107, 31, 0.1);
    }
    .org-role {
        font-size: 0.8rem;
        text-transform: uppercase;
        color: var(--accent);
        background: #0B6B1F;
        padding: 0.25rem 0.75rem;
        border-radius: 99px;
        display: inline-block;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    /* ============ MODERN WEB CARDS ============ */
    .modern-card {
        background: var(--white);
        border: 1px solid rgba(226, 232, 240, 0.8);
        border-radius: var(--radius-lg);
        padding: 2.25rem 1.75rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        height: 100%;
        box-shadow: var(--shadow-sm);
        position: relative;
    }
    .modern-card:hover {
        transform: translateY(-6px);
        box-shadow: var(--shadow-md);
        border-color: rgba(11, 107, 31, 0.2);
    }
    .modern-card-icon {
        width: 56px;
        height: 56px;
        border-radius: 12px;
        background: linear-gradient(135deg, rgba(11, 107, 31, 0.1) 0%, rgba(11, 107, 31, 0.03) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: var(--primary);
        margin-bottom: 1.5rem;
        transition: all 0.3s ease;
    }
    .modern-card:hover .modern-card-icon {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
        color: white;
        transform: scale(1.05) rotate(-3deg);
    }

    /* ============ PERGURUAN SECTION ============ */
    .perguruan-card {
        background: var(--white);
        border: 1px solid rgba(226, 232, 240, 0.8);
        border-radius: var(--radius-lg);
        padding: 2rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        height: 100%;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
    }
    .perguruan-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
        border-color: rgba(11, 107, 31, 0.2);
    }
    .perguruan-logo-wrap {
        width: 70px;
        height: 70px;
        border-radius: 16px;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: var(--primary);
        margin-bottom: 1.25rem;
        border: 1px solid #e2e8f0;
    }
    .perguruan-meta {
        display: flex;
        justify-content: space-between;
        border-top: 1px solid #f1f5f9;
        padding-top: 1rem;
        margin-top: 1rem;
        font-size: 0.8rem;
        color: var(--gray);
    }
    .perguruan-meta span strong {
        color: var(--dark);
    }

    /* ============ TESTIMONIALS ============ */
    .testi-card {
        background: var(--white);
        border: 1px solid rgba(0, 0, 0, 0.04);
        border-radius: var(--radius-lg);
        padding: 2.5rem;
        position: relative;
        box-shadow: var(--shadow-sm);
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: all 0.3s ease;
    }
    .testi-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-md);
    }
    .testi-quote {
        font-size: 0.95rem;
        line-height: 1.7;
        color: #475569;
        font-style: italic;
        margin-bottom: 1.5rem;
    }
    .testi-profile {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .testi-avatar {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: var(--primary);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1.1rem;
    }

    /* ============ PROMINENT CTA GLOW ============ */
    .btn-glow-primary {
        background: linear-gradient(135deg, #0B6B1F 0%, #2E8B32 100%) !important;
        color: white !important;
        box-shadow: 0 4px 20px rgba(11, 107, 31, 0.4) !important;
        font-weight: 700 !important;
        letter-spacing: 0.5px;
        border: none !important;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
    }
    .btn-glow-primary:hover {
        transform: translateY(-3px) scale(1.03) !important;
        box-shadow: 0 8px 30px rgba(11, 107, 31, 0.6) !important;
    }
    .btn-glow-accent {
        background: linear-gradient(135deg, #FFD83D 0%, #F59E0B 100%) !important;
        color: #042d10 !important;
        box-shadow: 0 4px 20px rgba(245, 158, 11, 0.3) !important;
        font-weight: 700 !important;
        letter-spacing: 0.5px;
        border: none !important;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
    }
    .btn-glow-accent:hover {
        transform: translateY(-3px) scale(1.03) !important;
        box-shadow: 0 8px 30px rgba(245, 158, 11, 0.5) !important;
    }
</style>

<!-- ============ HERO SECTION ============ -->
<section id="home" class="hero-section">
    <div class="container-custom">
        <div class="row align-items-center g-5">
            <!-- Left Text Content -->
            <div class="col-lg-6">
                <h1 class="hero-title text-white mb-3">Bersama Mendidik, Membina Generasi &amp; Berakhlak Mulia</h1>
                <p class="hero-subtitle mb-4">Bergabunglah menjadi bagian dari keluarga besar
Thifan Po Khan sebagai pelatih untuk membimbing,
mendidik, dan menginspirasi para tamid menuju
generasi yang berakhlak mulia dan berilmu.</p>
                <div class="d-flex flex-wrap justify-content-center justify-content-lg-start gap-3">
                    <a href="{{ route('register.create') }}" class="btn-custom btn-glow-accent btn-lg px-4 py-3"><i class="fas fa-user-plus me-2"></i> Daftar Menjadi Pelatih</a>
                    <a href="#about-yayasan" class="btn-custom btn-outline-light-custom btn-lg px-4 py-3"><i class="fas fa-info-circle me-2"></i> Tentang Yayasan</a>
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

<!-- ============ ABOUT YAYASAN & STRUCTURE SECTION ============ -->
<section id="about-yayasan" class="section-padding bg-section-light">
    <div class="container-custom">
        <div class="row align-items-center g-5 mb-5">
            <!-- Left Logo Column -->
            <div class="col-lg-4 text-center">
                <div class="bg-white p-4 shadow-sm border rounded-4 d-inline-block w-100" style="max-width: 320px;">
                    <img src="{{ asset('logo-kumfu.png') }}" alt="Logo KM Kataba" class="img-fluid mb-3" style="max-height: 160px; width: auto;">
                    <h4 class="fw-bold text-dark mb-1">KM KATABA</h4>
                    <p class="text-success small fw-semibold mb-0">Kumfu Muslim Kepalan Tangan Bangsawan</p>
                </div>
            </div>
            <!-- Right Intro Column -->
            <div class="col-lg-8 text-center text-lg-start">
                <span class="badge-section">Profil KM Kataba</span>
                <h2 class="section-title mt-3">Membina Ukhuwah, <span>Menguatkan Jasmani</span></h2>
                <p class="mt-4 text-justify" style="color: var(--gray); font-size: 1.05rem; line-height: 1.8; font-weight: 500;">
                    KM KATABA [ Kumfu Muslim Kepalan Tangan Bangsawan ] adalah salah satu beladiri muslim yang berasal dari Zaman Kerajaan Islam, Turki Utsmani. Perguruan ini berlandaskan aqidah tauhid, terbebas dari syirik, bid'ah, khurofat, serta taat kepada NKRI.
                </p>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <!-- Card 1: Perjalanan Je'nan -->
            <div class="col-md-4">
                <div class="modern-card">
                    <div class="modern-card-icon">
                        <i class="fas fa-scroll"></i>
                    </div>
                    <h4 class="fw-bold text-dark mb-2">Abad Ke-14 [ 1320 M ]</h4>
                    <h6 class="text-success fw-bold">Perjalanan Je’nan</h6>
                    <p class="text-justify mt-2" style="color: var(--gray); font-size: 0.85rem; line-height: 1.6;">
                        Je’nan, bangsawan Suku Tayli & ahund muda, menghimpun beladiri klasik Kagrul (gumulan, sepak tinju, senjata), Kumfu Cina Purba, dan Tinju Hindustan secara terpadu, serta berguru pada pendekar Namsuit & orang Wigu.
                    </p>
                </div>
            </div>

            <!-- Card 2: Terbentuknya Shurul Khan -->
            <div class="col-md-4">
                <div class="modern-card">
                    <div class="modern-card-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h4 class="fw-bold text-dark mb-2">Turkistan Timur</h4>
                    <h6 class="text-success fw-bold">Shurul Khan</h6>
                    <p class="text-justify mt-2" style="color: var(--gray); font-size: 0.85rem; line-height: 1.6;">
                        Bersama para pendekar Muslim (Mogul, Tatar, Saldsyuk, Kitan, Tayli), mereka membentuk aliran <strong>Shurul Khan</strong> (Siasat Raja) dengan membuang seluruh ritual syirik, salam menyembah, lambang non-muslim, dan istilah asing.
                    </p>
                </div>
            </div>

            <!-- Card 3: 9 Aliran Utama -->
            <div class="col-md-4">
                <div class="modern-card">
                    <div class="modern-card-icon">
                        <i class="fas fa-sitemap"></i>
                    </div>
                    <h4 class="fw-bold text-dark mb-2">9 Aliran Utama</h4>
                    <h6 class="text-success fw-bold">Cabang Shurulkhan</h6>
                    <p class="text-justify mt-2 mb-3" style="color: var(--gray); font-size: 0.85rem; line-height: 1.6;">
                        Dalam perkembangannya, Shurulkhan terbagi menjadi 9 cabang keilmuan utama:
                    </p>
                    <div class="d-flex flex-wrap gap-1">
                        <span class="badge bg-light text-success border px-2 py-1" style="font-size: 0.75rem;">Naimanka</span>
                        <span class="badge bg-light text-success border px-2 py-1" style="font-size: 0.75rem;">Kraiddsyu</span>
                        <span class="badge bg-light text-success border px-2 py-1" style="font-size: 0.75rem;">Suyi</span>
                        <span class="badge bg-light text-success border px-2 py-1" style="font-size: 0.75rem;">Syirugrul</span>
                        <span class="badge bg-light text-success border px-2 py-1" style="font-size: 0.75rem;">Namsuit</span>
                        <span class="badge bg-light text-success border px-2 py-1" style="font-size: 0.75rem;">Bahroiy</span>
                        <span class="badge bg-light text-success border px-2 py-1" style="font-size: 0.75rem;">Tae Fatan</span>
                        <span class="badge bg-light text-success border px-2 py-1" style="font-size: 0.75rem;">Orluq</span>
                        <span class="badge bg-light text-success border px-2 py-1" style="font-size: 0.75rem;">Payuq</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-5 mb-5">
            <span class="badge-section">Struktur Organisasi</span>
            <h2 class="section-title mt-3">Dewan Pengurus <span>Pusat Yayasan</span></h2>
            <p class="section-desc mt-2">Kepemimpinan pusat yang berdedikasi mengawal keilmuan dan roda organisasi perguruan.</p>
        </div>

        <div class="row g-4 justify-content-center">
            <!-- Ketua -->
            <div class="col-12 col-sm-6 col-md-4">
                <div class="org-card">
                    <div class="org-avatar"><i class="fas fa-user-tie"></i></div>
                    <span class="org-role">Ketua</span>
                    <h3 class="fw-bold text-dark mt-2 mb-1">Shohib</h3>
                    <p style="color: var(--gray); font-size: 0.85rem;" class="mt-2">Penanggung jawab utama arah kebijakan umum, koordinasi eksternal, dan kelancaran kegiatan seluruh yayasan.</p>
                </div>
            </div>

            <!-- Sekretaris -->
            <div class="col-12 col-sm-6 col-md-4">
                <div class="org-card">
                    <div class="org-avatar"><i class="fas fa-user-edit"></i></div>
                    <span class="org-role">Sekretaris</span>
                    <h3 class="fw-bold text-dark mt-2 mb-1">Sajjad</h3>
                    <p style="color: var(--gray); font-size: 0.85rem;" class="mt-2">Mengelola administrasi persuratan, perizinan cabang, manajemen database pelatih, serta dokumentasi rapat organisasi.</p>
                </div>
            </div>

            <!-- Bendahara -->
            <div class="col-12 col-sm-6 col-md-4">
                <div class="org-card">
                    <div class="org-avatar"><i class="fas fa-wallet"></i></div>
                    <span class="org-role">Bendahara</span>
                    <h3 class="fw-bold text-dark mt-2 mb-1">Andi</h3>
                    <p style="color: var(--gray); font-size: 0.85rem;" class="mt-2">Mengatur tata kelola keuangan yayasan, penyusunan anggaran kegiatan, dan pelaporan keuangan berkala.</p>
                </div>
            </div>

            <!-- Ketua Perguruan -->
            <div class="col-12 col-sm-6 col-md-4">
                <div class="org-card">
                    <div class="org-avatar"><i class="fas fa-user-shield"></i></div>
                    <span class="org-role">Ketua Perguruan</span>
                    <h3 class="fw-bold text-dark mt-2 mb-1">Imam</h3>
                    <p style="color: var(--gray); font-size: 0.85rem;" class="mt-2">Mengawal kemurnian teknik keilmuan bela diri, standardisasi jurus, dan kelayakan penguji kenaikan tingkat.</p>
                </div>
            </div>

            <!-- Humas -->
            <div class="col-12 col-sm-6 col-md-4">
                <div class="org-card">
                    <div class="org-avatar"><i class="fas fa-comments"></i></div>
                    <span class="org-role">Humas</span>
                    <h3 class="fw-bold text-dark mt-2 mb-1">Haykal</h3>
                    <p style="color: var(--gray); font-size: 0.85rem;" class="mt-2">Menghubungkan yayasan dengan instansi luar, publikasi kegiatan media sosial, dan penyebaran syiar bela diri.</p>
                </div>
            </div>

            <!-- Daksos -->
            <div class="col-12 col-sm-6 col-md-4">
                <div class="org-card">
                    <div class="org-avatar"><i class="fas fa-hand-holding-heart"></i></div>
                    <span class="org-role">Daksos</span>
                    <h3 class="fw-bold text-dark mt-2 mb-1">Ali Yahya</h3>
                    <p style="color: var(--gray); font-size: 0.85rem;" class="mt-2">Mengkoordinasikan kegiatan dakwah, pembinaan spiritual anggota, serta program pelayanan sosial kemasyarakatan.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============ KEILMUAN SECTION ============ -->
<section id="keilmuan" class="section-padding bg-section-white">
    <div class="container-custom">
        <div class="text-center mb-5">
            <span class="badge-section">Asas Keilmuan</span>
            <h2 class="section-title mt-3">Kurikulum &amp; Bidang <span>Keilmuan KM Kataba</span></h2>
            <p class="section-desc mt-2">KUMFU MUSLIM [KM] KATABA adalah beladiri yang diramu bebas dari syirik, tahayul, bid'ah, dan khurofat.</p>
        </div>

        <!-- 4 Pilar Utama Cards Grid -->
        <div class="row g-4 mb-5">
            <!-- Pilar 1 -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="modern-card">
                    <div class="modern-card-icon">
                        <i class="fas fa-heartbeat"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">1. Senam (Sen Tay)</h5>
                    <p style="color: var(--gray); font-size: 0.85rem; line-height: 1.6;" class="mb-0 text-justify">
                        Latihan intensif kekuatan fisik untuk pembentukan otot, peningkatan ketahanan fisik dasar, dan kebugaran stamina tubuh.
                    </p>
                </div>
            </div>

            <!-- Pilar 2 -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="modern-card">
                    <div class="modern-card-icon">
                        <i class="fas fa-running"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">2. Kelincahan (Kenla)</h5>
                    <p style="color: var(--gray); font-size: 0.85rem; line-height: 1.6;" class="mb-0 text-justify">
                        Fokus pada latihan ketangkasan gerak langkah, refleks menghindari serangan, serta fleksibilitas/kelenturan otot dan persendian.
                    </p>
                </div>
            </div>

            <!-- Pilar 3 -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="modern-card">
                    <div class="modern-card-icon">
                        <i class="fas fa-fist-raised"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">3. Jurus (Ta We)</h5>
                    <p style="color: var(--gray); font-size: 0.85rem; line-height: 1.6;" class="mb-0 text-justify">
                        Melatih gerakan reflek taktis otomatis, kecepatan tinggi pukulan/tendangan, serta teknik penyaluran kekuatan secara maksimal.
                    </p>
                </div>
            </div>

            <!-- Pilar 4 -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="modern-card">
                    <div class="modern-card-icon">
                        <i class="fas fa-user-friends"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">4. Tarung (Turgul)</h5>
                    <p style="color: var(--gray); font-size: 0.85rem; line-height: 1.6;" class="mb-0 text-justify">
                        Aplikasi pertarungan kontak fisik penuh (full body contact), taktik penggunaan senjata, perkelahian perseorangan dan kelompok.
                    </p>
                </div>
            </div>
        </div>

        <!-- Detail Rujukan & Tingkat Lanjut -->
        <div class="row g-4 mb-5">
            <!-- Kitab Rujukan -->
            <div class="col-md-6">
                <div class="p-4 border rounded-4 bg-light shadow-sm h-100">
                    <h4 class="fw-bold text-dark mb-3"><i class="fas fa-book me-2 text-success"></i> Kitab Besar Rujukan</h4>
                    <p class="text-justify mb-0" style="color: var(--gray); font-size: 0.9rem; line-height: 1.7;">
                        KM KATABA adalah beladiri yang mempunyai kaitan erat dengan sejarah kebangkitan Islam, mempunyai Kitab Besar yang disusun oleh <strong>Ahmed Syiharani</strong> yang diterjemahkan dari bahasa aslinya yaitu bahasa Turki lama atau bahasa Urwun ke bahasa Melayu tahun 1890 oleh <strong>Hang Nandra Abu Bakar</strong> dan <strong>Hang Nadhim</strong>.
                    </p>
                </div>
            </div>
            
            <!-- Tingkat Mahir -->
            <div class="col-md-6">
                <div class="p-4 border rounded-4 bg-light shadow-sm h-100">
                    <h4 class="fw-bold text-dark mb-3"><i class="fas fa-crosshairs me-2 text-success"></i> Ketangkasan Tingkat Mahir</h4>
                    <p class="text-justify mb-0" style="color: var(--gray); font-size: 0.9rem; line-height: 1.7;">
                        KM KATABA dalah olah raga beladiri lengkap, bahkan pada tingkatan mahir, KM KATABA mengajarkan keahlian menombak, taktis bersenjata tajam, memanah, hingga berenang sebagai metode beladiri perorangan dan kelompok.
                    </p>
                </div>
            </div>
        </div>

        <div class="p-4 border rounded-4 btn-glow-primary text-white text-center mt-5">
            <h4 class="fw-bold mb-2 text-white"><i class="fas fa-shield-halved me-2"></i> Komitmen Syar'i &amp; Kebangsaan</h4>
            <p class="mb-0 mx-auto" style="max-width: 900px; font-size: 0.95rem; line-height: 1.7; color: rgba(255, 255, 255, 0.95);">
                KM Kataba adalah salah satu olahraga bela diri muslim yang tidak bertentangan dengan manhaj <strong>Ahlussunnah wal Jama’ah</strong>, dengan prinsip aqidah tauhid, terbebas dari syirik dan bid’ah, serta taat kepada pemerintah <strong>Negara Kesatuan Republik Indonesia [ NKRI ]</strong> dalam hal yang tidak bertentangan dengan Syara.
            </p>
        </div>
    </div>
</section>

<!-- ============ AFFILIATED SCHOOLS SECTION ============ -->
<section id="perguruan-afiliasi" class="section-padding bg-section-light">
    <div class="container-custom">
        <div class="text-center mb-5">
            <span class="badge-section">Struktur Wilayah</span>
            <h2 class="section-title mt-3">Struktur Wilayah <span>Lanah (Perguruan)</span></h2>
            <p class="section-desc mt-2">Tingkatan otoritas kepengurusan dan unit latihan bela diri Thifan Po Khan secara terstruktur.</p>
        </div>

        <div class="row g-4">
            <!-- Perguruan 1 -->
            <div class="col-12 col-sm-6 col-md-3">
                <div class="perguruan-card">
                    <div class="perguruan-logo-wrap">
                        <i class="fas fa-landmark"></i>
                    </div>
                    <h4 class="fw-bold text-dark mb-1">Zho Lanah</h4>
                    <p class="text-muted small">Perguruan Pusat</p>
                    <p class="text-justify small mt-2" style="color: var(--gray); font-size: 0.8rem; line-height: 1.5; height: 72px;">Tingkatan tertinggi yang memegang otoritas penuh terhadap standardisasi teknik jurus, kurikulum, dan pengawasan nasional.</p>
                    <div class="perguruan-meta">
                        <span>Level: <strong>Pusat</strong></span>
                        <span>Otoritas: <strong>Nasional</strong></span>
                    </div>
                </div>
            </div>

            <!-- Perguruan 2 -->
            <div class="col-12 col-sm-6 col-md-3">
                <div class="perguruan-card">
                    <div class="perguruan-logo-wrap">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>
                    <h4 class="fw-bold text-dark mb-1">Zhe Lanah</h4>
                    <p class="text-muted small">Perguruan Wilayah</p>
                    <p class="text-justify small mt-2" style="color: var(--gray); font-size: 0.8rem; line-height: 1.5; height: 72px;">Mengkoordinasikan kegiatan latihan, administrasi, dan koordinasi antar daerah di tingkat provinsi/wilayah.</p>
                    <div class="perguruan-meta">
                        <span>Level: <strong>Wilayah</strong></span>
                        <span>Otoritas: <strong>Provinsi</strong></span>
                    </div>
                </div>
            </div>

            <!-- Perguruan 3 -->
            <div class="col-12 col-sm-6 col-md-3">
                <div class="perguruan-card">
                    <div class="perguruan-logo-wrap">
                        <i class="fas fa-city"></i>
                    </div>
                    <h4 class="fw-bold text-dark mb-1">Tsem Lanah</h4>
                    <p class="text-muted small">Perguruan Daerah</p>
                    <p class="text-justify small mt-2" style="color: var(--gray); font-size: 0.8rem; line-height: 1.5; height: 72px;">Cabang utama pengawas di tingkat kota/kabupaten yang membina pelatih dan menguji kenaikan sabuk tamid.</p>
                    <div class="perguruan-meta">
                        <span>Level: <strong>Daerah</strong></span>
                        <span>Otoritas: <strong>Kota/Kab</strong></span>
                    </div>
                </div>
            </div>

            <!-- Perguruan 4 -->
            <div class="col-12 col-sm-6 col-md-3">
                <div class="perguruan-card">
                    <div class="perguruan-logo-wrap">
                        <i class="fas fa-users"></i>
                    </div>
                    <h4 class="fw-bold text-dark mb-1">Hent Lanah</h4>
                    <p class="text-muted small">Perguruan Cabang</p>
                    <p class="text-justify small mt-2" style="color: var(--gray); font-size: 0.8rem; line-height: 1.5; height: 72px;">Unit atau ranting latihan paling dasar di lapangan yang menjadi tempat belajar langsung para tamid (santri).</p>
                    <div class="perguruan-meta">
                        <span>Level: <strong>Cabang</strong></span>
                        <span>Otoritas: <strong>Unit Latihan</strong></span>
                    </div>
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
            <div class="timeline-steps-wrap">
                <div class="timeline-line"></div>
                <!-- Langkah 1 -->
                <div class="timeline-step">
                    <div class="timeline-icon-wrap d-flex align-items-center justify-content-center">
                        <span class="timeline-number">1</span>
                        <i class="fas fa-user-plus text-success" style="font-size: 1.6rem;"></i>
                    </div>
                    <div>
                        <h4 class="timeline-step-title">Daftar Akun</h4>
                        <p class="timeline-step-desc">Buat akun menggunakan email atau nomor HP aktif untuk memulai proses pendaftaran.</p>
                    </div>
                </div>

                <!-- Langkah 2 -->
                <div class="timeline-step">
                    <div class="timeline-icon-wrap d-flex align-items-center justify-content-center">
                        <span class="timeline-number">2</span>
                        <i class="fas fa-file-alt text-success" style="font-size: 1.6rem;"></i>
                    </div>
                    <div>
                        <h4 class="timeline-step-title">Lengkapi Formulir</h4>
                        <p class="timeline-step-desc">Isi data diri, pengalaman kepelatihan, serta pilih lanah yang akan diampu sesuai kemampuan.</p>
                    </div>
                </div>

                <!-- Langkah 3 -->
                <div class="timeline-step">
                    <div class="timeline-icon-wrap d-flex align-items-center justify-content-center">
                        <span class="timeline-number">3</span>
                        <i class="fas fa-user-check text-success" style="font-size: 1.6rem;"></i>
                    </div>
                    <div>
                        <h4 class="timeline-step-title">Verifikasi Data</h4>
                        <p class="timeline-step-desc">Tim admin akan melakukan pemeriksaan dan validasi terhadap data yang telah dikirimkan.</p>
                    </div>
                </div>

                <!-- Langkah 4 -->
                <div class="timeline-step">
                    <div class="timeline-icon-wrap d-flex align-items-center justify-content-center">
                        <span class="timeline-number">4</span>
                        <i class="fas fa-check-circle text-success" style="font-size: 1.6rem;"></i>
                    </div>
                    <div>
                        <h4 class="timeline-step-title">Persetujuan</h4>
                        <p class="timeline-step-desc">Pimpinan melakukan evaluasi dan memberikan persetujuan atas pengajuan kepelatihan.</p>
                    </div>
                </div>

                <!-- Langkah 5 -->
                <div class="timeline-step">
                    <div class="timeline-icon-wrap d-flex align-items-center justify-content-center">
                        <span class="timeline-number">5</span>
                        <i class="fas fa-certificate text-success" style="font-size: 1.6rem;"></i>
                    </div>
                    <div>
                        <h4 class="timeline-step-title">SK Diterbitkan</h4>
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
            <p class="section-desc mt-2">Momen-momen berharga dan kebersamaan dalam proses pembinaan dan latihan Thifan Po Khan.</p>
        </div>

        @php
        $galleryItems = [
            [
                'title' => 'Pembinaan Karakter & Adab Santri',
                'tag' => 'Pembinaan',
                'image' => 'doc (1).png',
                'is_video' => false,
                'description' => 'Pembekalan adab dan mental spiritual bagi para tamid sebelum memulai latihan fisik.'
            ],
            [
                'title' => 'Latihan Teknik Jurus & Kuda-kuda',
                'tag' => 'Latihan',
                'image' => 'doc (2).png',
                'is_video' => false,
                'description' => 'Latihan rutin jurus-jurus dasar kepalan tangan bangsawan untuk kekuatan fisik.'
            ],
            [
                'title' => 'Simulasi Pertarungan Taktis (Video)',
                'tag' => 'Latihan',
                'image' => 'doc (3).png',
                'is_video' => true,
                'video_url' => 'vid (1).mp4',
                'description' => 'Rekaman video teknik aplikasi beladiri Thifan Po Khan dalam pertarungan bebas.'
            ],
            [
                'title' => 'Ujian Kenaikan Sabuk & Evaluasi',
                'tag' => 'Ujian',
                'image' => 'doc (3).png',
                'is_video' => false,
                'description' => 'Uji kompetensi tamid di hadapan dewan penguji untuk kenaikan tingkat sabuk.'
            ],
            [
                'title' => 'Outdoor Camp & Survival Training',
                'tag' => 'Outdoor',
                'image' => 'doc (4).png',
                'is_video' => false,
                'description' => 'Latihan ketahanan fisik dan kemandirian santri di alam terbuka.'
            ],
            [
                'title' => 'Dokumentasi Jurus Senam Napas (Video)',
                'tag' => 'Latihan',
                'image' => 'doc (2).png',
                'is_video' => true,
                'video_url' => 'vid (2).mp4',
                'description' => 'Simulasi video latihan senam napas untuk kekuatan energi dalam.'
            ],
            [
                'title' => 'Musyawarah Nasional Pengurus Pusat',
                'tag' => 'Event',
                'image' => 'doc (5).png',
                'is_video' => false,
                'description' => 'Pertemuan dewan pengurus nasional membahas kurikulum dan standardisasi lanah.'
            ],
            [
                'title' => 'Silaturahmi Akbar Pelatih se-Indonesia',
                'tag' => 'Event',
                'image' => 'doc (1).png',
                'is_video' => false,
                'description' => 'Momen kebersamaan antar pelatih (Suhu) untuk mempererat ukhuwah.'
            ],
            [
                'title' => 'Ujian Kenaikan Sabuk & Evaluasi (Video)',
                'tag' => 'Ujian',
                'image' => 'doc (3).png',
                'is_video' => true,
                'video_url' => 'vid (3).mp4',
                'description' => 'Rekaman video prosesi ujian kenaikan tingkat sabuk dan evaluasi jurus para tamid.'
            ],
        ];
        @endphp

        @php
        $galleryVideos = array_filter($galleryItems, function($item) {
            return $item['is_video'];
        });
        $galleryPhotos = array_filter($galleryItems, function($item) {
            return !$item['is_video'];
        });
        @endphp

        <!-- Video Dokumentasi (Portrait & Bersebelahan) -->
        <div class="row justify-content-center g-4 mb-5">
            @foreach($galleryVideos as $item)
            <div class="col-sm-6 col-md-4">
                <div class="video-card-portrait" style="position: relative;" 
                     data-video="{{ asset($item['video_url']) }}" 
                     data-title="{{ $item['title'] }}">
                    <video class="w-100 h-100" style="object-fit: cover;" preload="metadata" muted playsinline>
                        <source src="{{ asset($item['video_url']) }}" type="video/mp4">
                    </video>
                    
                    <!-- Video Play Overlay Icon -->
                    <div class="video-play-overlay">
                        <i class="fas fa-play text-white" style="font-size: 1.25rem;"></i>
                    </div>
                    
                    <div class="gallery-overlay">
                        <span class="gallery-tag">{{ $item['tag'] }}</span>
                        <p class="small text-white-50 mt-1 mb-0" style="font-size: 0.75rem; line-height: 1.3;">{{ $item['description'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mb-4 mt-5">
            <h4 class="fw-bold text-success"><i class="fas fa-images me-2"></i> Galeri Foto Kegiatan</h4>
        </div>

        <!-- Galeri Foto (Landscape & Tidy Grid) -->
        <div class="gallery-grid-photo">
            @foreach($galleryPhotos as $item)
            <div class="gallery-card" style="position: relative;">
                <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}">
                
                <div class="gallery-overlay">
                    <span class="gallery-tag">{{ $item['tag'] }}</span>
                    <p class="small text-white-50 mt-1 mb-0" style="font-size: 0.75rem; line-height: 1.3;">{{ $item['description'] }}</p>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Video Modal -->
        <div class="modal fade" id="videoModal" tabindex="-1" aria-labelledby="videoModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" style="max-width: 360px;">
                <div class="modal-content bg-dark border-0">
                    <div class="modal-header border-0 pb-0 justify-content-between">
                        <h5 class="modal-title text-white" id="videoModalLabel">Video Dokumentasi</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-0 pt-2 pb-3 px-3">
                        <div class="modal-portrait-video-container mx-auto">
                            <video id="modalVideo" controls class="w-100 h-100 rounded" style="object-fit: cover;">
                                <source src="" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============ TESTIMONIALS SECTION ============ -->
<section id="testimonials" class="section-padding bg-section-light">
    <div class="container-custom">
        <div class="text-center mb-5">
            <span class="badge-section">Testimoni</span>
            <h2 class="section-title mt-3">Kata Mereka Tentang <span>Thifan Po Khan</span></h2>
            <p class="section-desc mt-2">Dengarkan pengalaman nyata dari para pelatih (Suhu) dan peserta didik (Tamid) setelah bergabung bersama kami.</p>
        </div>

        <div class="row g-4">
            <!-- Testi 1 -->
            <div class="col-md-4">
                <div class="testi-card">
                    <span class="quote-icon">“</span>
                    <p class="testi-quote">
                        "Melatih Thifan Po Khan memberikan kepuasan batin yang luar biasa. Di sini, kami tidak sekadar mengajarkan bela diri fisik, tetapi juga membina karakter, adab, dan kedisiplinan tamid sesuai syariat Islam."
                    </p>
                    <div class="testi-profile">
                        <div class="testi-avatar">SA</div>
                        <div>
                            <h5 class="fw-bold text-dark mb-0">Suhu Ahmad</h5>
                            <small class="text-muted">Pelatih - Lanah Cirebon Raya</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Testi 2 -->
            <div class="col-md-4">
                <div class="testi-card">
                    <span class="quote-icon">“</span>
                    <p class="testi-quote">
                        "Sejak bergabung sebagai Tamid, fisik saya jauh lebih bugar dan daya tahan tubuh meningkat. Ditambah lagi, kajian adab sebelum latihan membuat saya lebih bersemangat dalam beribadah sehari-hari."
                    </p>
                    <div class="testi-profile">
                        <div class="testi-avatar">TR</div>
                        <div>
                            <h5 class="fw-bold text-dark mb-0">Tamid Ridho</h5>
                            <small class="text-muted">Santri Latihan - Lanah Bandung</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Testi 3 -->
            <div class="col-md-4">
                <div class="testi-card">
                    <span class="quote-icon">“</span>
                    <p class="testi-quote">
                        "Sistem administrasi di bawah Yayasan sangat rapi dan profesional. Legalitas penugasan kami sebagai pelatih jelas dengan adanya SK Resmi, membuat kegiatan latihan di daerah berjalan kondusif."
                    </p>
                    <div class="testi-profile">
                        <div class="testi-avatar">SY</div>
                        <div>
                            <h5 class="fw-bold text-dark mb-0">Suhu Ali Yahya</h5>
                            <small class="text-muted">Pelatih - Lanah Jakarta</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============ CTA SECTION ============ -->
<section class="section-padding bg-section-white">
    <div class="container-custom">
        <div class="cta-card text-center">
            <!-- Decorative geometrics -->
            <div class="cta-geometric cta-geometric-1"></div>
            <div class="cta-geometric cta-geometric-2"></div>
            <div class="cta-geometric cta-geometric-3"></div>

            <div class="cta-content">
                <h2 class="cta-title">Siap Menjadi Bagian Dari<br>Pembina Generasi Akhlak &amp; Fisik Unggul?</h2>
                <p class="cta-subtitle">Mari mengabdi bersama Yayasan Olahraga Thifan Po Khan Indonesia. Bersama membina ketahanan fisik, ketangkasan bela diri islami, dan adab mulia bagi para tamid di seluruh penjuru negeri.</p>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="{{ route('register.create') }}" class="btn-custom btn-glow-accent btn-lg px-5 py-3"><i class="fas fa-user-plus me-2"></i> Daftar Menjadi Pelatih Sekarang</a>
                    <a href="#about-yayasan" class="btn-custom btn-outline-light-custom btn-lg px-5 py-3"><i class="fas fa-info-circle me-2"></i> Pelajari Struktur Yayasan</a>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // Gallery filter tabs interaction
    document.addEventListener('DOMContentLoaded', function() {
        // Ensure bootstrap is defined globally for compatibility with Tabler
        if (typeof bootstrap === 'undefined' && window.tabler && window.tabler.bootstrap) {
            window.bootstrap = window.tabler.bootstrap;
        }

        const filterTabs = document.querySelectorAll('.gallery-filter-tab');
        filterTabs.forEach(tab => {
            tab.addEventListener('click', function() {
                filterTabs.forEach(t => t.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // Video Modal Player
        const videoCards = document.querySelectorAll('[data-video]');
        const videoModal = document.getElementById('videoModal');
        const modalVideo = document.getElementById('modalVideo');
        if (videoCards.length && videoModal && modalVideo) {
            const videoSource = modalVideo.querySelector('source');
            const videoTitle = document.getElementById('videoModalLabel');
            
            videoCards.forEach(card => {
                card.addEventListener('click', function() {
                    const videoUrl = this.getAttribute('data-video');
                    const title = this.getAttribute('data-title');
                    
                    videoSource.src = videoUrl;
                    videoTitle.textContent = title;
                    modalVideo.load();
                    
                    const ModalConstructor = (typeof bootstrap !== 'undefined' ? bootstrap.Modal : (window.tabler && window.tabler.bootstrap ? window.tabler.bootstrap.Modal : null));
                    if (ModalConstructor) {
                        const bsModal = new ModalConstructor(videoModal);
                        bsModal.show();
                        modalVideo.play().catch(function(error) {
                            console.log("Autoplay was prevented: ", error);
                        });
                    } else {
                        console.error("Bootstrap Modal constructor not found.");
                    }
                });
            });
            
            videoModal.addEventListener('hidden.bs.modal', function() {
                modalVideo.pause();
                videoSource.src = '';
                modalVideo.load();
            });
        }
    });
</script>

@endsection
