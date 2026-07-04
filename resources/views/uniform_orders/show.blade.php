@extends('layouts.app')

@section('page-title', 'Detail Pemesanan Seragam')
@section('page-pretitle', 'Transaksi')

@section('content')
<div class="row">
    <div class="col-md-5 mb-4">
        <div class="card">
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
                            <td style="padding: 0.65rem 0.85rem !important;">{{ $uniformOrder->created_at->format('d F Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light text-secondary" style="padding: 0.65rem 0.85rem !important;">Catatan</th>
                            <td style="padding: 0.65rem 0.85rem !important;">{{ $uniformOrder->catatan ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="card-footer">
                <a href="{{ route('uniform-orders.index') }}" class="btn btn-secondary">Kembali</a>
                @if(Auth::user()->role !== 'pelatih')
                    <a href="{{ route('uniform-orders.edit', $uniformOrder->id) }}" class="btn btn-warning float-end">Edit Pesanan</a>
                @endif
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
    </div>
</div>
@endsection
