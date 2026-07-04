@extends('layouts.auth')

@section('content')
<div class="auth-card text-center">
    <div class="auth-logo">
        <img src="{{ asset('logo-thifan.png') }}" alt="Thifan Po Khan">
    </div>
    
    <h2 class="auth-title">Reset Kata Sandi</h2>
    <p class="auth-subtitle">Masukkan alamat email Anda untuk menerima tautan reset kata sandi</p>

    @if (session('status'))
        <div class="alert alert-success mb-4 rounded-3 border-0 shadow-sm text-start" role="alert">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="text-start">
        @csrf

        <!-- Email Address -->
        <div class="mb-4">
            <label for="email" class="form-label">Alamat Email</label>
            <div class="input-icon">
                <span class="input-icon-addon">
                    <!-- SVG Email Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><rect x="3" y="5" width="18" height="14" rx="2" /><polyline points="3 7 12 13 21 7" /></svg>
                </span>
                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@email.com" autofocus>
            </div>
            @error('email')
                <div class="text-danger mt-1 small" role="alert">
                    <strong>{{ $message }}</strong>
                </div>
            @enderror
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn-auth-primary mb-4">
            Kirim Tautan Reset
        </button>
    </form>

    <div class="text-center text-secondary small">
        Ingat kata sandi? <a href="{{ route('login') }}" class="auth-footer-link">Masuk disini</a>
    </div>

    <div class="mt-4 pt-3 border-top text-center">
        <a href="{{ url('/') }}" class="text-secondary text-decoration-none small d-inline-flex align-items-center gap-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-xs" width="24" height="24" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="5" y1="12" x2="19" y2="12" /><line x1="5" y1="12" x2="11" y2="18" /><line x1="5" y1="12" x2="11" y2="6" /></svg>
            Kembali ke Beranda
        </a>
    </div>
</div>
@endsection
