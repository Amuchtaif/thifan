@extends('layouts.app')

@section('page-title', 'Detail Produk Seragam')
@section('page-pretitle', 'Data Master')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">Produk: {{ $uniformProduct->nama_produk }}</h3>
                <a href="{{ route('uniform-products.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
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
                        <th>Stok</th>
                        <td>{{ $uniformProduct->stok }} Pcs</td>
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
