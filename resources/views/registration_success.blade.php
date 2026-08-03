@extends('layouts.auth')

@section('title', 'Pendaftaran Berhasil')

@section('styles')
<style>
    .auth-container {
        max-width: 650px !important;
    }
    .summary-card {
        background: white;
        border-radius: 20px;
        padding: 2.5rem;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
        border: 1px solid rgba(255, 255, 255, 0.1);
        position: relative;
        overflow: hidden;
    }
    .success-icon-box {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: rgba(11, 107, 31, 0.1);
        border: 2px solid var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        color: var(--primary);
        font-size: 2.5rem;
        animation: scaleIn 0.5s ease-out;
    }
    @keyframes scaleIn {
        0% { transform: scale(0); }
        80% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }
    .summary-title {
        font-family: var(--font-display);
        color: var(--dark);
        font-weight: 800;
        font-size: 1.75rem;
        margin-bottom: 0.5rem;
    }
    .summary-subtitle {
        color: #6B7280;
        font-size: 0.95rem;
        line-height: 1.6;
        margin-bottom: 2rem;
    }
    .detail-table {
        width: 100%;
        margin-bottom: 2rem;
        border-collapse: collapse;
    }
    .detail-table tr {
        border-bottom: 1px solid #F3F4F6;
    }
    .detail-table tr:last-child {
        border-bottom: none;
    }
    .detail-table td {
        padding: 0.85rem 0;
        font-size: 0.95rem;
    }
    .detail-label {
        color: #6B7280;
        font-weight: 500;
        width: 40%;
    }
    .detail-value {
        color: var(--dark);
        font-weight: 600;
        text-align: right;
    }
    .status-badge-container {
        background: rgba(255, 216, 61, 0.12);
        border: 1px solid rgba(255, 216, 61, 0.3);
        border-radius: 12px;
        padding: 1rem;
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .status-badge-icon {
        color: #D97706;
        font-size: 1.25rem;
    }
    .status-badge-text {
        text-align: left;
    }
    .status-title {
        font-weight: 700;
        font-size: 0.95rem;
        color: #B45309;
        margin: 0;
    }
    .status-desc {
        font-size: 0.85rem;
        color: #D97706;
        margin: 0;
    }
    
    @media (max-width: 576px) {
        .summary-card {
            padding: 1.5rem 1rem !important;
            border-radius: 16px !important;
        }
        .summary-title {
            font-size: 1.5rem !important;
        }
        .summary-subtitle {
            font-size: 0.88rem !important;
            margin-bottom: 1.5rem !important;
        }
        .detail-table td {
            font-size: 0.85rem !important;
            padding: 0.6rem 0 !important;
        }
        .status-badge-container {
            padding: 0.75rem !important;
            margin-bottom: 1.5rem !important;
            gap: 8px !important;
        }
        .status-title {
            font-size: 0.88rem !important;
        }
        .status-desc {
            font-size: 0.78rem !important;
        }
    }
</style>
@endsection

@section('content')
<div class="summary-card">
    <div class="text-center">
        <!-- Logo -->
        <div class="auth-logo mb-4" style="width: 70px; height: 70px; margin: 0 auto;">
            <img src="{{ asset('logo-thifan.png') }}" alt="Thifan Po Khan" style="width: 100%; height: auto;">
        </div>

        <div class="success-icon-box">
            <i class="fas fa-check-circle"></i>
        </div>

        @if(session('success_email'))
        <h2 class="summary-title">Pendaftaran Berhasil!</h2>
        <p class="summary-subtitle">Selamat! Akun pelatih Anda telah berhasil didaftarkan dan aktif di sistem.</p>

        <!-- Status Box -->
        <div class="status-badge-container" style="background: rgba(11, 107, 31, 0.12); border: 1px solid rgba(11, 107, 31, 0.3);">
            <div class="status-badge-icon" style="color: var(--primary);">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="status-badge-text">
                <p class="status-title" style="color: var(--primary);">Status: Akun Aktif</p>
                <p class="status-desc" style="color: var(--primary);">Anda sekarang dapat masuk ke sistem menggunakan email dan kata sandi yang Anda daftarkan.</p>
            </div>
        </div>
        @else
        <h2 class="summary-title">Pendaftaran Terkirim!</h2>
        <p class="summary-subtitle">Terima kasih telah melakukan pendaftaran. Data registrasi Anda telah disimpan ke sistem dan sedang menunggu proses verifikasi.</p>

        <!-- Status Box -->
        <div class="status-badge-container">
            <div class="status-badge-icon">
                <i class="fas fa-clock-rotate-left"></i>
            </div>
            <div class="status-badge-text">
                <p class="status-title">Status: Menunggu Verifikasi</p>
                <p class="status-desc">Proses verifikasi oleh Admin biasanya membutuhkan waktu 1x24 jam.</p>
            </div>
        </div>
        @endif

        <!-- Detail Table -->
        <h4 class="text-start fw-bold mb-3" style="color: var(--primary); font-family: var(--font-display); border-bottom: 2px solid rgba(11,107,31,0.1); padding-bottom: 6px;">Ringkasan Data</h4>
        <table class="detail-table">
            <tr>
                <td class="detail-label">Nama Lengkap</td>
                <td class="detail-value">{{ $registration->nama_lengkap }}</td>
            </tr>
            <tr>
                <td class="detail-label">NIATH</td>
                <td class="detail-value">{{ $registration->niat_nik }}</td>
            </tr>
            <tr>
                <td class="detail-label">Tempat, Tgl Lahir</td>
                <td class="detail-value">{{ $registration->tempat_lahir }}, {{ \Carbon\Carbon::parse($registration->tanggal_lahir)->translatedFormat('d F Y') }}</td>
            </tr>
            <tr>
                <td class="detail-label">Domisili</td>
                <td class="detail-value">{{ $registration->domisili }}</td>
            </tr>
            <tr>
                <td class="detail-label">Tingkatan / Sabuk</td>
                <td class="detail-value">{{ $registration->tingkatan }}</td>
            </tr>
            <tr>
                <td class="detail-label">Tahun Mulai Latihan</td>
                <td class="detail-value">{{ $registration->tahun_latihan }}</td>
            </tr>
            <tr>
                <td class="detail-label">Lanah Tempat Melatih</td>
                <td class="detail-value">
                    @if(is_array($registration->lanah_list))
                        @foreach($registration->lanah_list as $lanah)
                            <span class="badge bg-success text-white px-2 py-1 rounded-2" style="font-size: 0.8rem; background: var(--primary) !important;">{{ $lanah }}</span>
                        @endforeach
                    @else
                        -
                    @endif
                </td>
            </tr>
        </table>

        <!-- Actions -->
        <div class="d-flex flex-column gap-3 mt-4">
            @if(session('success_email'))
            <a href="{{ route('login') }}" class="btn-custom btn-secondary-custom w-100 py-3 fw-bold shadow-sm" style="font-size: 1rem; border-radius: 12px; background: var(--primary) !important; color: white !important; border: none;">
                <i class="fas fa-sign-in-alt me-2"></i> Masuk Sekarang
            </a>
            @else
            <a href="{{ route('login') }}" class="btn-custom btn-secondary-custom w-100 py-3 fw-bold shadow-sm" style="font-size: 1rem; border-radius: 12px; background: var(--primary) !important; color: white !important; border: none;">
                <i class="fas fa-sign-in-alt me-2"></i> Masuk ke Akun Admin
            </a>
            @endif
            <a href="{{ url('/') }}" class="text-secondary text-decoration-none small d-inline-flex align-items-center justify-content-center gap-1 mt-2">
                <i class="fas fa-arrow-left"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</div>
@endsection
