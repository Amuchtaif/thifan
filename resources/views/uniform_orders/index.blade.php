@extends('layouts.app')

@section('page-title', 'Pemesanan Seragam')
@section('page-pretitle', 'Transaksi')

@section('content')
<div class="row row-cards">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">Daftar Pesanan Seragam</h3>
                <a href="{{ route('uniform-orders.create') }}" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-plus" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                       <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                       <line x1="12" y1="5" x2="12" y2="19"></line>
                       <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    Buat Pemesanan Baru
                </a>
            </div>

            <div class="card-body border-bottom py-3">
                <form action="{{ route('uniform-orders.index') }}" method="GET" class="d-flex gap-2">
                    <div class="ms-auto text-muted">
                        <div class="d-inline-block">
                            <input type="text" name="search" class="form-control" placeholder="Cari No. Pesanan..." value="{{ request('search') }}">
                        </div>
                    </div>
                </form>
            </div>

            @if(session('success'))
            <div class="alert alert-success m-3">
                {{ session('success') }}
            </div>
            @endif

            <div class="table-responsive">
                <table class="table card-table table-vcenter text-nowrap datatable">
                    <thead>
                        <tr>
                            <th>No. Pesanan</th>
                            <th>Pelatih</th>
                            <th>Produk</th>
                            <th>Total Seragam</th>
                            <th>Total Harga</th>
                            <th>Status Bayar</th>
                            <th>Status Pesanan</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr>
                            <td><span class="text-muted">{{ $order->nomor_pesanan }}</span></td>
                            <td>{{ optional($order->coach)->nama_lengkap ?? '-' }}</td>
                            <td>{{ optional($order->uniformProduct)->nama_produk }}</td>
                            <td>
                                @php
                                    $totalQty = is_array($order->rekap_ukuran) ? array_sum($order->rekap_ukuran) : 0;
                                @endphp
                                <span class="fw-bold">{{ $totalQty }} pcs</span>
                            </td>
                            <td>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                            <td>
                                @if($order->status_pembayaran == 'lunas')
                                    <span class="badge bg-success text-white">Lunas</span>
                                @elseif($order->status_pembayaran == 'cicilan')
                                    <span class="badge bg-info text-white">Cicilan</span>
                                @else
                                    <span class="badge bg-warning text-white">Belum Bayar</span>
                                @endif
                            </td>
                            <td>
                                @if($order->status_pesanan == 'selesai')
                                    <span class="badge bg-success text-white">Selesai</span>
                                @elseif($order->status_pesanan == 'dikirim')
                                    <span class="badge bg-info text-white">Dikirim</span>
                                @elseif($order->status_pesanan == 'diproses')
                                    <span class="badge bg-primary text-white">Diproses</span>
                                @elseif($order->status_pesanan == 'dibatalkan')
                                    <span class="badge bg-danger text-white">Dibatalkan</span>
                                @else
                                    <span class="badge bg-warning text-white">Menunggu Pembayaran</span>
                                @endif
                            </td>
                            <td>{{ $order->created_at ? $order->created_at->format('d/m/Y') : '-' }}</td>
                            <td>
                                <a href="{{ route('uniform-orders.show', $order->id) }}" class="btn btn-sm btn-info">Detail</a>
                                @if(Auth::user()->role !== 'pelatih')
                                <a href="{{ route('uniform-orders.edit', $order->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('uniform-orders.destroy', $order->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus pesanan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center">Tidak ada data pesanan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="card-footer d-flex align-items-center">
                {{ $orders->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection
