@extends('layouts.auth')

@section('title', 'Verifikasi Email')

@section('content')
<div class="auth-card text-center">
    <div class="auth-logo">
        <img src="{{ asset('logo-thifan.png') }}" alt="Thifan Po Khan">
    </div>
    
    <h2 class="auth-title">Verifikasi Alamat Email</h2>
    <p class="auth-subtitle">Sebelum melanjutkan, silakan periksa kotak masuk email Anda untuk tautan verifikasi.</p>

    @if (session('resent'))
        <div class="alert alert-success mb-4 rounded-3 border-0 shadow-sm text-start" role="alert">
            Tautan verifikasi baru telah dikirim ke alamat email Anda.
        </div>
    @endif

    <div class="text-secondary small mb-4 text-start">
        Jika Anda tidak menerima email verifikasi dari kami, silakan klik tombol di bawah ini untuk meminta tautan baru.
    </div>

    <form class="d-inline" method="POST" action="{{ route('verification.resend') }}">
        @csrf
        <button type="submit" class="btn-auth-primary mb-4">
            Kirim Ulang Email Verifikasi
        </button>
    </form>
    
    <div class="mt-4 pt-3 border-top text-center">
        <a href="{{ url('/') }}" class="text-secondary text-decoration-none small d-inline-flex align-items-center gap-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-xs" width="24" height="24" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="5" y1="12" x2="19" y2="12" /><line x1="5" y1="12" x2="11" y2="18" /><line x1="5" y1="12" x2="11" y2="6" /></svg>
            Kembali ke Beranda
        </a>
    </div>
</div>
@endsection
