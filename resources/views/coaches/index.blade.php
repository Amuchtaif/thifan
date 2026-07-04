@extends('layouts.app')

@section('page-title', 'Manajemen Pelatih')
@section('page-pretitle', 'Data Master')

@section('content')
<div class="row row-cards">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">Manajemen Pelatih</h3>
                <a href="{{ route('coaches.create') }}" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-plus" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                       <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                       <line x1="12" y1="5" x2="12" y2="19"></line>
                       <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    Tambah Pelatih
                </a>
            </div>
            
            <div class="card-body border-bottom py-3">
                <div class="d-flex">
                    <div class="ms-auto text-muted">
                        Search:
                        <div class="ms-2 d-inline-block">
                            <form action="{{ route('coaches.index') }}" method="GET">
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
                            <th>Nama Lengkap</th>
                            <th>Domisili</th>
                            <th>No. HP</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($coaches as $coach)
                        <tr>
                            <td><span class="text-muted">{{ $coach->kode_pelatih }}</span></td>
                            <td>{{ $coach->nama_lengkap }}</td>
                            <td>{{ $coach->domisili }}</td>
                            <td>{{ $coach->nomor_hp }}</td>
                            <td>
                                @if($coach->status == 'aktif')
                                    <span class="badge bg-success me-1"></span> Aktif
                                @else
                                    <span class="badge bg-danger me-1"></span> Nonaktif
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('coaches.show', $coach->id) }}" class="btn btn-sm btn-info">Detail</a>
                                <a href="{{ route('coaches.edit', $coach->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('coaches.destroy', $coach->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data pelatih ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada data pelatih.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="card-footer d-flex align-items-center">
                {{ $coaches->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection
