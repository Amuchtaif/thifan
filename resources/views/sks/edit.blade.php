@extends('layouts.app')

@section('page-title', 'Edit Surat Keputusan (SK)')
@section('page-pretitle', 'Manajemen SK')

@section('content')
<div class="row">
    <div class="col-12">
        <form action="{{ route('sks.update', [$sk->id] + request()->query()) }}" method="POST" class="card">
            @csrf
            @method('PUT')
            <div class="card-header">
                <h4 class="card-title">Edit SK</h4>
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
                        <label class="form-label required">Nomor SK</label>
                        <input type="text" name="nomor_sk" class="form-control" value="{{ old('nomor_sk', $sk->nomor_sk) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Tahun</label>
                        <input type="number" name="tahun" class="form-control" value="{{ old('tahun', $sk->tahun) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Pelatih</label>
                        <select name="coach_id" class="form-select" required>
                            <option value="">-- Pilih Pelatih --</option>
                            @foreach($coaches as $coach)
                                <option value="{{ $coach->id }}" {{ old('coach_id', $sk->coach_id) == $coach->id ? 'selected' : '' }}>{{ $coach->nama_lengkap }} ({{ $coach->kode_pelatih }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="draft" {{ old('status', $sk->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="menunggu_approval" {{ old('status', $sk->status) == 'menunggu_approval' ? 'selected' : '' }}>Menunggu Approval</option>
                            <option value="disetujui" {{ old('status', $sk->status) == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                            <option value="sk_terbit" {{ old('status', $sk->status) == 'sk_terbit' ? 'selected' : '' }}>SK Terbit</option>
                            <option value="aktif" {{ old('status', $sk->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Tanggal Terbit</label>
                        <input type="date" name="tanggal_terbit" class="form-control" value="{{ old('tanggal_terbit', $sk->tanggal_terbit ? $sk->tanggal_terbit->format('Y-m-d') : '') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Masa Berlaku Mulai</label>
                        <input type="date" name="masa_berlaku_mulai" class="form-control" value="{{ old('masa_berlaku_mulai', $sk->masa_berlaku_mulai ? $sk->masa_berlaku_mulai->format('Y-m-d') : '') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Masa Berlaku Selesai</label>
                        <input type="date" name="masa_berlaku_selesai" class="form-control" value="{{ old('masa_berlaku_selesai', $sk->masa_berlaku_selesai ? $sk->masa_berlaku_selesai->format('Y-m-d') : '') }}">
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Daftar Lanah (Pisahkan dengan koma)</label>
                        @php
                            $lanahValue = is_array($sk->daftar_lanah) ? implode(', ', $sk->daftar_lanah) : $sk->daftar_lanah;
                        @endphp
                        <input type="text" name="daftar_lanah" class="form-control" value="{{ old('daftar_lanah', $lanahValue) }}" placeholder="Contoh: Lanah A, Lanah B, Lanah C">
                        <small class="form-hint">Daftar lanah yang menjadi tanggung jawab pelatih dalam SK ini.</small>
                    </div>
                </div>
            </div>
            <div class="card-footer text-end">
                <div class="d-flex">
                    <a href="{{ route('sks.index', request()->query()) }}" class="btn btn-link">Batal</a>
                    <button type="submit" class="btn btn-primary ms-auto">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
