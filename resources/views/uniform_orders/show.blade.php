@extends('layouts.app')

@section('page-title', 'Detail Pemesanan Seragam')
@section('page-pretitle', 'Transaksi')

@section('content')
<div class="row">
    <div class="col-md-5 mb-4">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">Nomor Pesanan: {{ $uniformOrder->nomor_pesanan }}</h3>
            </div>
            <div class="card-body">
                <div class="table-responsive" style="border: 1px solid #e2e8f0; border-radius: 8px;">
                    <table class="table table-bordered mb-0">
                        <tr>
                            <th class="bg-light text-secondary" style="width: 40%; padding: 0.65rem 0.85rem !important;">Nomor Pesanan</th>
                            <td style="padding: 0.65rem 0.85rem !important;">{{ $uniformOrder->nomor_pesanan }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light text-secondary" style="padding: 0.65rem 0.85rem !important;">Nama Pelatih</th>
                            <td style="padding: 0.65rem 0.85rem !important;">{{ optional($uniformOrder->coach)->nama_lengkap ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light text-secondary" style="padding: 0.65rem 0.85rem !important;">Produk Seragam</th>
                            <td style="padding: 0.65rem 0.85rem !important;">{{ optional($uniformOrder->uniformProduct)->nama_produk }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light text-secondary" style="padding: 0.65rem 0.85rem !important;">Total Harga</th>
                            <td style="padding: 0.65rem 0.85rem !important;" class="fw-bold text-dark">Rp {{ number_format($uniformOrder->total_harga, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light text-secondary" style="padding: 0.65rem 0.85rem !important;">Status Pembayaran</th>
                            <td style="padding: 0.65rem 0.85rem !important;">
                                @if($uniformOrder->status_pembayaran == 'lunas')
                                    <span class="badge bg-success text-white">Lunas</span>
                                @elseif($uniformOrder->status_pembayaran == 'cicilan')
                                    <span class="badge bg-info text-white">Cicilan</span>
                                @else
                                    <span class="badge bg-warning text-white">Belum Bayar</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th class="bg-light text-secondary" style="padding: 0.65rem 0.85rem !important;">Status Pesanan</th>
                            <td style="padding: 0.65rem 0.85rem !important;">
                                @if($uniformOrder->status_pesanan == 'selesai')
                                    <span class="badge bg-success text-white">Selesai</span>
                                @elseif($uniformOrder->status_pesanan == 'dikirim')
                                    <span class="badge bg-info text-white">Dikirim</span>
                                @elseif($uniformOrder->status_pesanan == 'diproses')
                                    <span class="badge bg-primary text-white">Diproses</span>
                                @elseif($uniformOrder->status_pesanan == 'dibatalkan')
                                    <span class="badge bg-danger text-white">Dibatalkan</span>
                                @else
                                    <span class="badge bg-warning text-white">Menunggu Pembayaran</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th class="bg-light text-secondary" style="padding: 0.65rem 0.85rem !important;">Tanggal Pesan</th>
                            <td style="padding: 0.65rem 0.85rem !important;">{{ $uniformOrder->created_at ? $uniformOrder->created_at->format('d F Y H:i') : '-' }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light text-secondary" style="padding: 0.65rem 0.85rem !important;">Catatan</th>
                            <td style="padding: 0.65rem 0.85rem !important;">{{ $uniformOrder->catatan ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="card-footer">
                <a href="{{ route('uniform-orders.index', request()->query()) }}" class="btn btn-secondary">Kembali</a>
                @if(Auth::user()->role !== 'pelatih')
                    <a href="{{ route('uniform-orders.edit', [$uniformOrder->id] + request()->query()) }}" class="btn btn-warning float-end">Edit Pesanan</a>
                @endif
            </div>
        </div>

        <!-- Card Bukti Pembayaran -->
        <div class="card">
            <div class="card-header">
                <h4 class="card-title"><i class="fas fa-receipt me-2 text-primary"></i> Bukti Pembayaran</h4>
            </div>
            <div class="card-body">
                @if($uniformOrder->bukti_pembayaran)
                    <div class="text-center mb-3">
                        <img src="{{ asset('uploads/bukti_pembayaran/' . $uniformOrder->bukti_pembayaran) }}" alt="Bukti Pembayaran" class="img-fluid rounded border shadow-sm" style="max-height: 280px; object-fit: contain;">
                        <div class="mt-2">
                            <a href="{{ asset('uploads/bukti_pembayaran/' . $uniformOrder->bukti_pembayaran) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-external-link-alt me-1"></i> Buka Gambar Penuh
                            </a>
                        </div>
                    </div>
                @else
                    <div class="alert alert-warning text-center rounded-3 border-0 py-3 mb-3">
                        <i class="fas fa-exclamation-triangle me-1"></i> Belum ada bukti pembayaran yang di-upload.
                    </div>
                @endif

                <form action="{{ route('uniform-orders.upload-bukti', [$uniformOrder->id] + request()->query()) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <label class="form-label fw-bold">{{ $uniformOrder->bukti_pembayaran ? 'Ganti Bukti Pembayaran' : 'Upload Bukti Pembayaran' }}</label>
                    <div class="input-group">
                        <input type="file" name="bukti_pembayaran" class="form-control @error('bukti_pembayaran') is-invalid @enderror" accept="image/*,.pdf" required>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-upload me-1"></i> Upload
                        </button>
                    </div>
                    @error('bukti_pembayaran')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Rekap Ukuran Seragam</h3>
            </div>
            <div class="card-body">
                <div class="table-responsive" style="border: 1px solid #e2e8f0; border-radius: 8px;">
                    <table class="table table-bordered table-vcenter mb-0">
                        <thead>
                            <tr class="bg-light">
                                <th style="width: 50%; padding: 0.75rem 1rem !important;">Ukuran</th>
                                <th style="padding: 0.75rem 1rem !important;">Jumlah Pesanan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $hasQuantity = false; @endphp
                            @foreach($rekap as $size => $qty)
                                @if($qty > 0)
                                    @php $hasQuantity = true; @endphp
                                    <tr>
                                        <td class="fw-bold" style="padding: 0.75rem 1rem !important;">{{ $size }}</td>
                                        <td style="padding: 0.75rem 1rem !important;"><span class="badge bg-success-lt fw-bold">{{ $qty }} pcs</span></td>
                                    </tr>
                                @endif
                            @endforeach

                            @if(!$hasQuantity)
                                <tr>
                                    <td colspan="2" class="text-center text-muted" style="padding: 1rem !important;">Tidak ada ukuran yang dipesan.</td>
                                </tr>
                            @endif

                            <tr class="bg-light fw-bold" style="border-top: 2px solid #cbd5e1;">
                                <td style="padding: 0.75rem 1rem !important;">Total Keseluruhan</td>
                                <td style="padding: 0.75rem 1rem !important;" class="text-dark">{{ $totalSeragam }} pcs</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Card Ledger Pembayaran Cicilan -->
        <div class="card mt-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title"><i class="fas fa-file-invoice-dollar text-success me-2"></i> Ledger Pembayaran Cicilan</h3>
                <span class="badge bg-{{ $uniformOrder->status_pembayaran == 'lunas' ? 'success' : ($uniformOrder->status_pembayaran == 'cicilan' ? 'info' : 'warning') }} text-white">
                    {{ ucfirst(str_replace('_', ' ', $uniformOrder->status_pembayaran)) }}
                </span>
            </div>
            <div class="card-body">
                <div class="row g-2 mb-3 text-center">
                    <div class="col-4">
                        <div class="p-2 border rounded bg-light">
                            <div class="text-muted small">Total Tagihan</div>
                            <div class="fw-bold text-dark">Rp {{ number_format($uniformOrder->total_harga, 0, ',', '.') }}</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 border rounded bg-success-lt">
                            <div class="text-success small fw-semibold">Total Terbayar</div>
                            <div class="fw-bold text-success">Rp {{ number_format($uniformOrder->total_terbayar, 0, ',', '.') }}</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 border rounded bg-warning-lt">
                            <div class="text-warning small fw-semibold">Sisa Tagihan</div>
                            <div class="fw-bold text-danger">Rp {{ number_format($uniformOrder->sisa_pembayaran, 0, ',', '.') }}</div>
                        </div>
                    </div>
                </div>

                @if(Auth::user()->role !== 'pelatih')
                <div class="card card-sm mb-3 border">
                    <div class="card-header bg-light py-2">
                        <h4 class="card-title m-0 text-primary fs-6"><i class="fas fa-plus-circle me-1"></i> Catat Pembayaran / Cicilan Baru</h4>
                    </div>
                    <div class="card-body p-3">
                        <form action="{{ route('uniform-orders.payments.store', [$uniformOrder->id] + request()->query()) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row g-2">
                                <div class="col-md-4">
                                    <label class="form-label required mb-1 small">Jumlah Bayar (Rp)</label>
                                    <input type="number" name="jumlah_bayar" class="form-control form-control-sm" placeholder="Contoh: 100000" min="1" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label required mb-1 small">Tanggal Bayar</label>
                                    <input type="date" name="tanggal_bayar" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label mb-1 small">Metode</label>
                                    <select name="metode_pembayaran" class="form-select form-select-sm">
                                        <option value="Transfer Bank">Transfer Bank</option>
                                        <option value="Tunai / Cash">Tunai / Cash</option>
                                        <option value="QRIS / E-Wallet">QRIS / E-Wallet</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mt-2">
                                    <label class="form-label mb-1 small">Bukti Bayar (Opsional)</label>
                                    <input type="file" name="bukti_pembayaran" class="form-control form-control-sm" accept="image/*,.pdf">
                                </div>
                                <div class="col-md-6 mt-2">
                                    <label class="form-label mb-1 small">Catatan / Keterangan</label>
                                    <input type="text" name="catatan" class="form-control form-control-sm" placeholder="Contoh: Cicilan 1">
                                </div>
                                <div class="col-12 text-end mt-2">
                                    <button type="submit" class="btn btn-sm btn-success">
                                        <i class="fas fa-save me-1"></i> Simpan Catatan Pembayaran
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                @endif

                <h5 class="fw-bold mb-2 text-secondary fs-6"><i class="fas fa-history me-1"></i> Riwayat Pembayaran Cicilan</h5>
                <div class="table-responsive border rounded">
                    <table class="table table-sm table-vcenter card-table table-hover mb-0">
                        <thead>
                            <tr class="bg-light">
                                <th style="width: 40px;">No</th>
                                <th>Tanggal</th>
                                <th>Metode</th>
                                <th>Jumlah Bayar</th>
                                <th>Catatan</th>
                                <th>Bukti</th>
                                @if(Auth::user()->role !== 'pelatih')
                                <th style="width: 50px; text-align: center;">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($uniformOrder->payments as $payment)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $payment->tanggal_bayar ? $payment->tanggal_bayar->format('d/m/Y') : '-' }}</td>
                                <td><span class="badge bg-blue-lt">{{ $payment->metode_pembayaran ?? 'Transfer' }}</span></td>
                                <td class="fw-bold text-success">Rp {{ number_format($payment->jumlah_bayar, 0, ',', '.') }}</td>
                                <td class="small text-muted">{{ $payment->catatan ?? '-' }}</td>
                                <td>
                                    @if($payment->bukti_pembayaran)
                                        <a href="{{ asset('uploads/bukti_pembayaran/' . $payment->bukti_pembayaran) }}" target="_blank" class="btn btn-sm btn-icon btn-outline-info" title="Lihat Bukti">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    @else
                                        <span class="badge bg-light text-muted border">Tidak ada</span>
                                    @endif
                                </td>
                                @if(Auth::user()->role !== 'pelatih')
                                <td class="text-center">
                                    <form action="{{ route('uniform-orders.payments.destroy', [$uniformOrder->id, $payment->id] + request()->query()) }}" method="POST" onsubmit="return confirm('Hapus catatan pembayaran ini?');" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-icon btn-danger" title="Hapus"><i class="fas fa-trash-alt"></i></button>
                                    </form>
                                </td>
                                @endif
                            </tr>
                            @empty
                            <tr>
                                <td colspan="{{ Auth::user()->role !== 'pelatih' ? '7' : '6' }}" class="text-center text-muted py-3">Belum ada riwayat pembayaran cicilan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
