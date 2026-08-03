@extends('layouts.app')

@section('page-title', 'Edit Pemesanan Seragam')
@section('page-pretitle', 'Transaksi')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

<style>
    .select2-container--bootstrap-5 .select2-selection {
        border-radius: 8px !important;
        padding: 0.45rem 0.75rem !important;
        border-color: #cbd5e1 !important;
        min-height: 38px !important;
    }
    .select2-container--bootstrap-5 .select2-dropdown {
        border-radius: 8px !important;
        border-color: #94a3b8 !important;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
        z-index: 99999 !important;
    }
    .select2-container--bootstrap-5 .select2-results__option {
        padding: 8px 12px !important;
        border-bottom: 1px solid #f1f5f9 !important;
        font-size: 0.9rem !important;
    }
    .select2-container--bootstrap-5 .select2-results__option--highlighted[aria-selected] {
        background-color: #f1f5f9 !important;
        color: #0f172a !important;
        font-weight: 700 !important;
    }
    .select2-container--bootstrap-5 .select2-results__option[aria-selected=true] {
        background-color: #f8fafc !important;
        font-weight: 700 !important;
        color: #0B6B1F !important;
    }
    .select2-search--dropdown .select2-search__field {
        padding-left: 2.2rem !important;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='11' cy='11' r='8'%3E%3C/circle%3E%3Cline x1='21' y1='21' x2='16.65' y2='16.65'%3E%3C/line%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: 0.75rem center;
        background-size: 1rem 1rem;
        border-radius: 6px !important;
        border-color: #cbd5e1 !important;
    }
</style>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Edit Pesanan: {{ $uniformOrder->nomor_pesanan }}</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('uniform-orders.update', [$uniformOrder->id] + request()->query()) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <!-- Nomor Pesanan (Read-only) -->
                            <div class="mb-3">
                                <label class="form-label">Nomor Pesanan</label>
                                <input type="text" class="form-control" value="{{ $uniformOrder->nomor_pesanan }}" readonly disabled>
                            </div>

                            <!-- Pilih Produk Seragam -->
                            <div class="mb-3">
                                <label class="form-label">Pilih Produk Seragam <span class="text-danger">*</span></label>
                                <select name="uniform_product_id" id="uniform_product_id" class="form-select select2-select @error('uniform_product_id') is-invalid @enderror" style="width: 100%;" required>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}" {{ old('uniform_product_id', $uniformOrder->uniform_product_id) == $product->id ? 'selected' : '' }}>
                                            {{ $product->nama_produk }} - Rp {{ number_format($product->harga, 0, ',', '.') }} (Stok Total: {{ $product->stok }} | {{ $product->stok_per_ukuran_string }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('uniform_product_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Upload Bukti Pembayaran -->
                            <div class="mb-3">
                                <label class="form-label">Bukti Pembayaran</label>
                                @if($uniformOrder->bukti_pembayaran)
                                    <div class="mb-2">
                                        <a href="{{ asset('uploads/bukti_pembayaran/' . $uniformOrder->bukti_pembayaran) }}" target="_blank" class="badge bg-green-lt p-2 text-decoration-none">
                                            <i class="fas fa-file-image me-1 text-success"></i> Lihat Bukti Terupload Saat Ini
                                        </a>
                                    </div>
                                @endif
                                <input type="file" name="bukti_pembayaran" class="form-control @error('bukti_pembayaran') is-invalid @enderror" accept="image/*,.pdf">
                                <small class="form-hint">Kosongkan jika tidak ingin mengubah bukti pembayaran yang sudah ada.</small>
                                @error('bukti_pembayaran')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Pilih Pelatih -->
                            <div class="mb-3">
                                <label class="form-label">Pilih Pelatih <span class="text-danger">*</span></label>
                                <select name="coach_id" id="coach_id" class="form-select select2-select @error('coach_id') is-invalid @enderror" style="width: 100%;" required>
                                    @foreach($coaches as $coach)
                                        <option value="{{ $coach->id }}" {{ old('coach_id', $uniformOrder->coach_id) == $coach->id ? 'selected' : '' }}>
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
                                        <option value="belum_bayar" {{ old('status_pembayaran', $uniformOrder->status_pembayaran) == 'belum_bayar' ? 'selected' : '' }}>Belum Bayar</option>
                                        <option value="cicilan" {{ old('status_pembayaran', $uniformOrder->status_pembayaran) == 'cicilan' ? 'selected' : '' }}>Cicilan</option>
                                        <option value="lunas" {{ old('status_pembayaran', $uniformOrder->status_pembayaran) == 'lunas' ? 'selected' : '' }}>Lunas</option>
                                    </select>
                                    @error('status_pembayaran')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Status Pesanan -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Status Pesanan <span class="text-danger">*</span></label>
                                    <select name="status_pesanan" class="form-select @error('status_pesanan') is-invalid @enderror" required>
                                        <option value="menunggu_pembayaran" {{ old('status_pesanan', $uniformOrder->status_pesanan) == 'menunggu_pembayaran' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                                        <option value="diproses" {{ old('status_pesanan', $uniformOrder->status_pesanan) == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                        <option value="dikirim" {{ old('status_pesanan', $uniformOrder->status_pesanan) == 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                                        <option value="selesai" {{ old('status_pesanan', $uniformOrder->status_pesanan) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                        <option value="dibatalkan" {{ old('status_pesanan', $uniformOrder->status_pesanan) == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                    </select>
                                    @error('status_pesanan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Catatan -->
                            <div class="mb-3">
                                <label class="form-label">Catatan Tambahan</label>
                                <textarea name="catatan" class="form-control" rows="3">{{ old('catatan', $uniformOrder->catatan) }}</textarea>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <h4 class="mb-3 fw-bold text-secondary">Kebutuhan Ukuran Seragam</h4>
                            <p class="text-muted small">Ubah jumlah kebutuhan seragam untuk masing-masing ukuran di bawah ini:</p>
                            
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
                                                    @php
                                                        $currentQty = isset($uniformOrder->rekap_ukuran[$size]) ? $uniformOrder->rekap_ukuran[$size] : 0;
                                                    @endphp
                                                    <input type="number" name="rekap_ukuran[{{ $size }}]" class="form-control @error("rekap_ukuran.{$size}") is-invalid @enderror" value="{{ old("rekap_ukuran.{$size}", $currentQty) }}" min="0" required>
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
                        <a href="{{ route('uniform-orders.index', request()->query()) }}" class="btn btn-secondary me-2">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        $('#uniform_product_id').select2({
            theme: 'bootstrap-5',
            placeholder: '-- Pilih Produk --',
            width: '100%'
        });

        if ($('#coach_id').length) {
            $('#coach_id').select2({
                theme: 'bootstrap-5',
                placeholder: '-- Pilih Pelatih --',
                width: '100%'
            });
        }
    });
</script>
@endsection

