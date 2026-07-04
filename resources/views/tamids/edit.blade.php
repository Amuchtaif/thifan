@extends('layouts.app')

@section('page-title', 'Edit Tamid')
@section('page-pretitle', 'Manajemen Tamid')

@section('content')
<div class="row">
    <div class="col-12">
        <form action="{{ route('tamids.update', $tamid->id) }}" method="POST" class="card">
            @csrf
            @method('PUT')
            <div class="card-header">
                <h4 class="card-title">Edit Data Tamid</h4>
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
                        <label class="form-label required">NIS Internal</label>
                        <input type="text" name="nis_internal" class="form-control" value="{{ old('nis_internal', $tamid->nis_internal) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap', $tamid->nama_lengkap) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select" required>
                            <option value="L" {{ old('jenis_kelamin', $tamid->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki (L)</option>
                            <option value="P" {{ old('jenis_kelamin', $tamid->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan (P)</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Lanah</label>
                        <select name="lanah_id" class="form-select" required>
                            <option value="">-- Pilih Lanah --</option>
                            @foreach($lanahs as $lanah)
                                <option value="{{ $lanah->id }}" {{ old('lanah_id', $tamid->lanah_id) == $lanah->id ? 'selected' : '' }}>{{ $lanah->nama_lanah }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir', $tamid->tempat_lahir) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $tamid->tanggal_lahir) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Nama Ayah</label>
                        <input type="text" name="nama_ayah" class="form-control" value="{{ old('nama_ayah', $tamid->nama_ayah) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Nama Ibu</label>
                        <input type="text" name="nama_ibu" class="form-control" value="{{ old('nama_ibu', $tamid->nama_ibu) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Nomor HP Orang Tua</label>
                        <input type="text" name="nomor_hp_orang_tua" class="form-control" value="{{ old('nomor_hp_orang_tua', $tamid->nomor_hp_orang_tua) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="aktif" {{ old('status', $tamid->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="nonaktif" {{ old('status', $tamid->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                            <option value="alumni" {{ old('status', $tamid->status) == 'alumni' ? 'selected' : '' }}>Alumni</option>
                        </select>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label required">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3" required>{{ old('alamat', $tamid->alamat) }}</textarea>
                    </div>
                </div>
            </div>
            <div class="card-footer text-end">
                <div class="d-flex">
                    <a href="{{ route('tamids.index') }}" class="btn btn-link">Batal</a>
                    <button type="submit" class="btn btn-primary ms-auto">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
