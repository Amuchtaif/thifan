@extends('layouts.app')

@section('page-title', 'Pengaturan Akun')
@section('page-pretitle', 'Profil')

@section('content')
<div class="row row-cards">
    <!-- Edit Profile Card -->
    <div class="col-lg-7">
        <form action="{{ route('profile.update') }}" method="POST" class="card shadow-sm" style="border-radius: 16px;">
            @csrf
            @method('PUT')
            <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                <h3 class="card-title text-dark fw-bold" style="font-family: var(--tblr-font-display);"><i class="fas fa-user-edit text-success me-2"></i> Detail Profil</h3>
            </div>
            <div class="card-body p-4">
                @if ($errors->any() && !$errors->has('current_password') && !$errors->has('password'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius: 12px;">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="fas fa-exclamation-triangle"></i>
                            <strong class="alert-title">Periksa input Anda:</strong>
                        </div>
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required placeholder="Masukkan nama Anda" style="border-radius: 8px;">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Alamat Email (Login)</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required placeholder="Masukkan email Anda" style="border-radius: 8px;">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nomor HP / WhatsApp</label>
                        <input type="text" name="nomor_hp" class="form-control" value="{{ old('nomor_hp', optional($coach)->nomor_hp) }}" placeholder="Contoh: 081234567890" style="border-radius: 8px;">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Domisili</label>
                        <input type="text" name="domisili" class="form-control" value="{{ old('domisili', optional($coach)->domisili) }}" placeholder="Contoh: Kota Depok, Jawa Barat" style="border-radius: 8px;">
                    </div>
                </div>

                <!-- Tempat & Tanggal Lahir (TTL) -->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir', optional($coach)->tempat_lahir) }}" placeholder="Contoh: Jakarta" style="border-radius: 8px;">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', optional($coach)->tanggal_lahir ? (\Carbon\Carbon::parse(optional($coach)->tanggal_lahir)->format('Y-m-d')) : '') }}" style="border-radius: 8px;">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Pendidikan Terakhir</label>
                        <select name="pendidikan_terakhir" class="form-select" style="border-radius: 8px;">
                            <option value="">-- Pilih Pendidikan --</option>
                            @foreach($pendidikans as $p)
                                <option value="{{ $p }}" {{ old('pendidikan_terakhir', optional($coach)->pendidikan_terakhir) == $p ? 'selected' : '' }}>{{ $p }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tingkatan</label>
                        <select name="tingkatan" class="form-select" style="border-radius: 8px;">
                            <option value="">-- Pilih Tingkatan --</option>
                            @foreach($tingkatans as $t)
                                <option value="{{ $t }}" {{ old('tingkatan', optional($coach)->tingkatan) == $t ? 'selected' : '' }}>{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent text-end border-0 px-4 pb-4 pt-0">
                <button type="submit" class="btn btn-success px-4" style="border-radius: 8px;">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    <!-- Change Password Card -->
    <div class="col-lg-5">
        <form action="{{ route('profile.password') }}" method="POST" class="card shadow-sm" style="border-radius: 16px;">
            @csrf
            @method('PUT')
            <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                <h3 class="card-title text-dark fw-bold" style="font-family: var(--tblr-font-display);"><i class="fas fa-key text-success me-2"></i> Ubah Kata Sandi</h3>
            </div>
            <div class="card-body p-4">
                @if ($errors->has('current_password') || $errors->has('password'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius: 12px;">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="fas fa-exclamation-triangle"></i>
                            <strong class="alert-title">Periksa input Anda:</strong>
                        </div>
                        <ul class="mb-0 ps-3">
                            @if($errors->has('current_password'))
                                <li>{{ $errors->first('current_password') }}</li>
                            @endif
                            @if($errors->has('password'))
                                <li>{{ $errors->first('password') }}</li>
                            @endif
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="mb-3">
                    <label class="form-label required">Kata Sandi Saat Ini</label>
                    <input type="password" name="current_password" class="form-control" required placeholder="Masukkan kata sandi saat ini" style="border-radius: 8px;">
                </div>
                <div class="mb-3">
                    <label class="form-label required">Kata Sandi Baru</label>
                    <input type="password" name="password" class="form-control" required placeholder="Masukkan minimal 8 karakter" style="border-radius: 8px;">
                </div>
                <div class="mb-3">
                    <label class="form-label required">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" name="password_confirmation" class="form-control" required placeholder="Ulangi kata sandi baru" style="border-radius: 8px;">
                </div>
            </div>
            <div class="card-footer bg-transparent text-end border-0 px-4 pb-4 pt-0">
                <button type="submit" class="btn btn-success px-4" style="border-radius: 8px;">
                    Ubah Kata Sandi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
