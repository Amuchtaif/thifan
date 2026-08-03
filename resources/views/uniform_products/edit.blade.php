@extends('layouts.app')

@section('page-title', 'Edit Produk Seragam')
@section('page-pretitle', 'Data Master')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Edit Produk: {{ $uniformProduct->nama_produk }}</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('uniform-products.update', [$uniformProduct->id] + request()->query()) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Nama Produk <span class="text-danger">*</span></label>
                        <input type="text" name="nama_produk" class="form-control @error('nama_produk') is-invalid @enderror" value="{{ old('nama_produk', $uniformProduct->nama_produk) }}" required>
                        @error('nama_produk')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kategori <span class="text-danger">*</span></label>
                            <input type="text" name="kategori" class="form-control @error('kategori') is-invalid @enderror" value="{{ old('kategori', $uniformProduct->kategori) }}" required>
                            @error('kategori')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Harga <span class="text-danger">*</span></label>
                            <input type="number" name="harga" class="form-control @error('harga') is-invalid @enderror" value="{{ old('harga', $uniformProduct->harga) }}" min="0" required>
                            @error('harga')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold mb-1">Stok per Ukuran <span class="text-danger">*</span></label>
                        <p class="text-muted small mb-2">Atur jumlah stok barang untuk masing-masing ukuran:</p>
                        <div class="row g-2 p-3 bg-light rounded border">
                            @foreach($sizes as $size)
                                <div class="col-4 col-sm-2">
                                    <label class="form-label small text-muted text-center d-block mb-1 fw-bold">{{ $size }}</label>
                                    <input type="number" name="stok_per_ukuran[{{ $size }}]" class="form-control form-control-sm text-center @error("stok_per_ukuran.{$size}") is-invalid @enderror" value="{{ old("stok_per_ukuran.{$size}", $uniformProduct->stok_per_ukuran[$size] ?? 0) }}" min="0" required>
                                    @error("stok_per_ukuran.{$size}")
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="tersedia" {{ old('status', $uniformProduct->status) == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                            <option value="pre_order" {{ old('status', $uniformProduct->status) == 'pre_order' ? 'selected' : '' }}>Pre Order</option>
                            <option value="habis" {{ old('status', $uniformProduct->status) == 'habis' ? 'selected' : '' }}>Habis</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="4">{{ old('deskripsi', $uniformProduct->deskripsi) }}</textarea>
                    </div>

                    <div class="text-end mt-4">
                        <a href="{{ route('uniform-products.index', request()->query()) }}" class="btn btn-secondary me-2">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
