@extends('layouts.auth')

@section('content')
<div class="auth-card text-center">
    <div class="auth-logo">
        <img src="{{ asset('logo-thifan.png') }}" alt="Thifan Po Khan">
    </div>
    
    <h2 class="auth-title">Konfirmasi Kata Sandi</h2>
    <p class="auth-subtitle">Silakan konfirmasi kata sandi Anda sebelum melanjutkan.</p>

    <form method="POST" action="{{ route('password.confirm') }}" class="text-start">
        @csrf

        <!-- Password -->
        <div class="mb-4">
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

        <!-- Submit Button -->
        <button type="submit" class="btn-auth-primary mb-4">
            Konfirmasi Kata Sandi
        </button>
    </form>
</div>
@endsection
