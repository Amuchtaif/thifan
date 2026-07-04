@extends('layouts.app')

@section('page-title', 'Manajemen Lanah')
@section('page-pretitle', 'Data Master')

@section('content')
<div class="row row-cards">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">Manajemen Lanah</h3>
                <a href="{{ route('lanahs.create') }}" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-plus" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                       <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                       <line x1="12" y1="5" x2="12" y2="19"></line>
                       <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    Tambah Lanah
                </a>
            </div>
            
            <div class="card-body border-bottom py-3">
                <div class="d-flex">
                    <div class="ms-auto text-muted">
                        Search:
                        <div class="ms-2 d-inline-block">
                            <form action="{{ route('lanahs.index') }}" method="GET">
                                <input type="text" name="search" class="form-control form-control-sm" aria-label="Search" value="{{ request('search') }}">
                            </form>
                        </div>
                    </div>
                </div>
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
                            <th>Kode</th>
                            <th>Nama Lanah</th>
                            <th>Jenjang</th>
                            <th>Keterangan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lanahs as $lanah)
                        <tr>
                            <td><span class="text-muted">{{ $lanah->kode_lanah }}</span></td>
                            <td>{{ $lanah->nama_lanah }}</td>
                            <td>{{ $lanah->jenjang }}</td>
                            <td class="text-truncate" style="max-width: 200px;">{{ $lanah->keterangan }}</td>
                            <td>
                                @if($lanah->status == 'aktif')
                                    <span class="badge bg-success me-1"></span> Aktif
                                @else
                                    <span class="badge bg-danger me-1"></span> Nonaktif
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('lanahs.show', $lanah->id) }}" class="btn btn-sm btn-info">Detail</a>
                                <a href="{{ route('lanahs.edit', $lanah->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('lanahs.destroy', $lanah->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data lanah ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada data lanah.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="card-footer d-flex align-items-center">
                {{ $lanahs->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection
