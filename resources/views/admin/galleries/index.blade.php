@extends('layouts.app')

@section('page-title', 'Galeri')
@section('page-pretitle', 'Pengaturan Landing Page')

@section('content')
<div class="row row-cards">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">Manajemen Galeri</h3>
                <a href="{{ route('galleries.create') }}" class="btn btn-primary">
                    Tambah Galeri
                </a>
            </div>


            <div class="table-responsive">
                <table class="table card-table table-vcenter text-nowrap datatable">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($galleries as $gallery)
                        <tr>
                            <td>{{ $gallery->judul }}</td>
                            <td>{{ $gallery->tanggal }}</td>
                            <td>
                                <a href="{{ route('galleries.edit', $gallery->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('galleries.destroy', $gallery->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center">Tidak ada data galeri.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($galleries->hasPages())
            <div class="card-footer">
                {{ $galleries->links('vendor.pagination.custom') }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
