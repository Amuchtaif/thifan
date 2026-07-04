@extends('layouts.app')

@section('page-title', 'Buat Pemesanan Seragam')
@section('page-pretitle', 'Transaksi')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Form Pemesanan Seragam (Rekap Ukuran)</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('uniform-orders.store') }}" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <!-- Nomor Pesanan -->
                            <div class="mb-3">
                                <label class="form-label">Nomor Pesanan <span class="text-danger">*</span></label>
                                <input type="text" name="nomor_pesanan" class="form-control @error('nomor_pesanan') is-invalid @enderror" value="{{ old('nomor_pesanan', 'ORD-' . date('Ymd') . '-' . strtoupper(Illuminate\Support\Str::random(4))) }}" readonly required>
                                <small class="form-hint">Nomor pesanan digenerate secara otomatis.</small>
                                @error('nomor_pesanan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Pilih Produk Seragam -->
                            <div class="mb-3">
                                <label class="form-label">Pilih Produk Seragam <span class="text-danger">*</span></label>
                                <select name="uniform_product_id" class="form-select @error('uniform_product_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Produk --</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}" {{ old('uniform_product_id') == $product->id ? 'selected' : '' }}>
                                            {{ $product->nama_produk }} - Rp {{ number_format($product->harga, 0, ',', '.') }} (Stok: {{ $product->stok }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('uniform_product_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            @if(Auth::user()->role !== 'pelatih')
                                <!-- Pilih Pelatih (Admin Only) -->
                                <div class="mb-3">
                                    <label class="form-label">Pilih Pelatih <span class="text-danger">*</span></label>
                                    <select name="coach_id" class="form-select @error('coach_id') is-invalid @enderror" required>
                                        <option value="">-- Pilih Pelatih --</option>
                                        @foreach($coaches as $coach)
                                            <option value="{{ $coach->id }}" {{ old('coach_id') == $coach->id ? 'selected' : '' }}>
                                                {{ $coach->nama_lengkap }} ({{ $coach->kode_pelatih }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('coach_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row">
                                    <!-- Status Pembayaran -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Status Pembayaran <span class="text-danger">*</span></label>
                                        <select name="status_pembayaran" class="form-select @error('status_pembayaran') is-invalid @enderror" required>
                                            <option value="belum_bayar" {{ old('status_pembayaran') == 'belum_bayar' ? 'selected' : '' }}>Belum Bayar</option>
                                            <option value="cicilan" {{ old('status_pembayaran') == 'cicilan' ? 'selected' : '' }}>Cicilan</option>
                                            <option value="lunas" {{ old('status_pembayaran') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                                        </select>
                                        @error('status_pembayaran')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Status Pesanan -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Status Pesanan <span class="text-danger">*</span></label>
                                        <select name="status_pesanan" class="form-select @error('status_pesanan') is-invalid @enderror" required>
                                            <option value="menunggu_pembayaran" {{ old('status_pesanan') == 'menunggu_pembayaran' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                                            <option value="diproses" {{ old('status_pesanan') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                            <option value="dikirim" {{ old('status_pesanan') == 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                                            <option value="selesai" {{ old('status_pesanan') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                            <option value="dibatalkan" {{ old('status_pesanan') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                        </select>
                                        @error('status_pesanan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            @endif

                            <!-- Catatan -->
                            <div class="mb-3">
                                <label class="form-label">Catatan Tambahan</label>
                                <textarea name="catatan" class="form-control" rows="3" placeholder="Masukkan catatan tambahan jika ada">{{ old('catatan') }}</textarea>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <h4 class="mb-3 fw-bold text-secondary">Kebutuhan Ukuran Seragam</h4>
                            <p class="text-muted small">Masukkan jumlah kebutuhan seragam untuk masing-masing ukuran di bawah ini:</p>
                            
                            @error('rekap_ukuran')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror

                            <div class="table-responsive" style="border: 1px solid #e2e8f0; border-radius: 8px;">
                                <table class="table table-bordered table-vcenter mb-0">
                                    <thead>
                                        <tr class="bg-light">
                                            <th style="width: 50%;">Ukuran</th>
                                            <th>Jumlah (Pcs)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($sizes as $size)
                                            <tr>
                                                <td class="fw-bold">{{ $size }}</td>
                                                <td>
                                                    <input type="number" name="rekap_ukuran[{{ $size }}]" class="form-control @error("rekap_ukuran.{$size}") is-invalid @enderror" value="{{ old("rekap_ukuran.{$size}", 0) }}" min="0" required>
                                                    @error("rekap_ukuran.{$size}")
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="text-end mt-4 border-top pt-3">
                        <a href="{{ route('uniform-orders.index') }}" class="btn btn-secondary me-2">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Pesanan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
