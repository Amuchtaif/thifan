@extends('layouts.app')

@section('page-title', 'Edit Pelatih')
@section('page-pretitle', 'Manajemen Pelatih')

@section('content')
<div class="row">
    <div class="col-12">
        <form action="{{ route('coaches.update', $coach->id) }}" method="POST" class="card">
            @csrf
            @method('PUT')
            <div class="card-header">
                <h4 class="card-title">Edit Data Pelatih</h4>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Kode Pelatih</label>
                        <input type="text" name="kode_pelatih" class="form-control" value="{{ old('kode_pelatih', $coach->kode_pelatih) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap', $coach->nama_lengkap) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">NIK</label>
                        <input type="text" name="nik" class="form-control" value="{{ old('nik', $coach->nik) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $coach->email) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir', $coach->tempat_lahir) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $coach->tanggal_lahir) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Nomor HP</label>
                        <input type="text" name="nomor_hp" class="form-control" value="{{ old('nomor_hp', $coach->nomor_hp) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Domisili</label>
                        <input type="text" name="domisili" class="form-control" value="{{ old('domisili', $coach->domisili) }}" required>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label required">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3" required>{{ old('alamat', $coach->alamat) }}</textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Pendidikan Terakhir</label>
                        <input type="text" name="pendidikan_terakhir" class="form-control" value="{{ old('pendidikan_terakhir', $coach->pendidikan_terakhir) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tingkatan</label>
                        <input type="text" name="tingkatan" class="form-control" value="{{ old('tingkatan', $coach->tingkatan) }}" placeholder="Contoh: Dasar 1/Fuen Namsuit (Putih)">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="aktif" {{ old('status', $coach->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="nonaktif" {{ old('status', $coach->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="card-footer text-end">
                <div class="d-flex">
                    <a href="{{ route('coaches.index') }}" class="btn btn-link">Batal</a>
                    <button type="submit" class="btn btn-primary ms-auto">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
