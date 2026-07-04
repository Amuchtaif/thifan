@extends('layouts.auth')

@section('content')
<div class="auth-card text-center">
    <div class="auth-logo">
        <img src="{{ asset('logo-thifan.png') }}" alt="Thifan Po Khan">
    </div>
    
    <h2 class="auth-title">Selamat Datang</h2>
    <p class="auth-subtitle">Silakan masuk ke akun pengurus/pelatih Anda</p>

    <form method="POST" action="{{ route('login') }}" class="text-start">
        @csrf

        <!-- Email Address -->
        <div class="mb-3">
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

        <!-- Password -->
        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <label for="password" class="form-label mb-0">Kata Sandi</label>
                @if (Route::has('password.request'))
                    <a class="small text-secondary text-decoration-none" href="{{ route('password.request') }}">
                        Lupa sandi?
                    </a>
                @endif
            </div>
            <div class="input-icon">
                <span class="input-icon-addon">
                    <!-- SVG Lock Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><rect x="5" y="11" width="14" height="10" rx="2" /><circle cx="12" cy="16" r="1" /><path d="M8 11v-4a4 4 0 0 1 8 0v4" /></svg>
                </span>
                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="••••••••">
            </div>
            @error('password')
                <div class="text-danger mt-1 small" role="alert">
                    <strong>{{ $message }}</strong>
                </div>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="mb-4">
            <label class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                <span class="form-check-label text-secondary" style="font-size: 0.9rem;">Ingat perangkat ini</span>
            </label>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn-auth-primary mb-4">
            Masuk Sekarang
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
