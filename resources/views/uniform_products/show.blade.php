@extends('layouts.app')

@section('page-title', 'Detail Produk Seragam')
@section('page-pretitle', 'Data Master')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">Produk: {{ $uniformProduct->nama_produk }}</h3>
                <a href="{{ route('uniform-products.index', request()->query()) }}" class="btn btn-secondary btn-sm">Kembali</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <tr>
                        <th class="w-33">Nama Produk</th>
                        <td>{{ $uniformProduct->nama_produk }}</td>
                    </tr>
                    <tr>
                        <th>Kategori</th>
                        <td>{{ $uniformProduct->kategori }}</td>
                    </tr>
                    <tr>
                        <th>Harga</th>
                        <td><strong>Rp {{ number_format($uniformProduct->harga, 0, ',', '.') }}</strong></td>
                    </tr>
                    <tr>
                        <th>Total Stok</th>
                        <td><strong>{{ $uniformProduct->stok }} Pcs</strong></td>
                    </tr>
                    <tr>
                        <th>Stok per Ukuran</th>
                        <td>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($uniformProduct->stok_per_ukuran as $size => $qty)
                                    <div class="p-2 border rounded text-center bg-light" style="min-width: 60px;">
                                        <div class="text-muted small fw-bold mb-1">{{ $size }}</div>
                                        <span class="badge bg-{{ $qty > 0 ? 'success' : 'danger' }} text-white fw-bold" style="font-size: 0.85rem;">{{ $qty }} pcs</span>
                                    </div>
                                @endforeach
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @if($uniformProduct->status == 'tersedia')
                                <span class="badge bg-success">Tersedia</span>
                            @elseif($uniformProduct->status == 'pre_order')
                                <span class="badge bg-info">Pre Order</span>
                            @else
                                <span class="badge bg-danger">Habis</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td>{{ $uniformProduct->deskripsi ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
