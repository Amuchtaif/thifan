@extends('layouts.app')

@section('page-title', 'Katalog Seragam')
@section('page-pretitle', 'Data Master')

@section('content')
<div class="row row-cards">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">Katalog Produk Seragam</h3>
                <a href="{{ route('uniform-products.create', request()->query()) }}" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-plus" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                       <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                       <line x1="12" y1="5" x2="12" y2="19"></line>
                       <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    Tambah Produk
                </a>
            </div>

            <div class="card-body border-bottom py-3">
                <form action="{{ route('uniform-products.index') }}" method="GET" class="d-flex gap-2">
                    <div class="ms-auto text-muted">
                        <div class="d-inline-block">
                            <input type="text" name="search" class="form-control" placeholder="Cari produk..." value="{{ request('search') }}">
                        </div>
                    </div>
                </form>
            </div>


            <div class="table-responsive">
                <table class="table card-table table-vcenter text-nowrap datatable">
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                        <tr>
                            <td><span class="text-muted fw-bold">{{ $loop->iteration + ($products->currentPage() - 1) * $products->perPage() }}</span></td>
                            <td>{{ $product->nama_produk }}</td>
                            <td>{{ $product->kategori }}</td>
                            <td>Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $product->stok }} pcs</div>
                                <div class="small text-muted fs-tiny" style="font-size: 0.72rem;">{{ $product->stok_per_ukuran_string }}</div>
                            </td>
                            <td>
                                @if($product->status == 'tersedia')
                                    <span class="badge bg-success">Tersedia</span>
                                @elseif($product->status == 'pre_order')
                                    <span class="badge bg-info">Pre Order</span>
                                @else
                                    <span class="badge bg-danger">Habis</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-list">
                                    <a href="{{ route('uniform-products.show', [$product->id] + request()->query()) }}" class="btn btn-sm btn-icon btn-info" title="Detail" style="width: 32px; height: 32px; border-radius: 8px !important;">
                                        <i class="fas fa-eye" style="font-size: 0.85rem;"></i>
                                    </a>
                                    <a href="{{ route('uniform-products.edit', [$product->id] + request()->query()) }}" class="btn btn-sm btn-icon btn-warning" title="Edit" style="width: 32px; height: 32px; border-radius: 8px !important;">
                                        <i class="fas fa-edit" style="font-size: 0.85rem;"></i>
                                    </a>
                                    <form action="{{ route('uniform-products.destroy', [$product->id] + request()->query()) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus produk ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-icon btn-danger" title="Hapus" style="width: 32px; height: 32px; border-radius: 8px !important;">
                                            <i class="fas fa-trash-alt" style="font-size: 0.85rem;"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada data produk.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($products->hasPages())
            <div class="card-footer">
                {{ $products->links('vendor.pagination.custom') }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
