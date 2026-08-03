@extends('layouts.app')

@section('page-title', 'Edit Lanah')
@section('page-pretitle', 'Manajemen Lanah')

@section('content')
<div class="row">
    <div class="col-12">
        <form action="{{ route('lanahs.update', [$lanah->id] + request()->query()) }}" method="POST" class="card">
            @csrf
            @method('PUT')
            <div class="card-header">
                <h4 class="card-title">Edit Data Lanah</h4>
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
                        <label class="form-label required">Kode Lanah</label>
                        <input type="text" name="kode_lanah" class="form-control" value="{{ old('kode_lanah', $lanah->kode_lanah) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Nama Lanah</label>
                        <input type="text" name="nama_lanah" class="form-control" value="{{ old('nama_lanah', $lanah->nama_lanah) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Jenjang</label>
                        <input type="text" name="jenjang" class="form-control" value="{{ old('jenjang', $lanah->jenjang) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="aktif" {{ old('status', $lanah->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="nonaktif" {{ old('status', $lanah->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="4">{{ old('keterangan', $lanah->keterangan) }}</textarea>
                    </div>
                </div>
            </div>
            <div class="card-footer text-end">
                <div class="d-flex">
                    <a href="{{ route('lanahs.index', request()->query()) }}" class="btn btn-link">Batal</a>
                    <button type="submit" class="btn btn-primary ms-auto">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
