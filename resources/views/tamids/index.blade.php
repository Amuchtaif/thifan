@extends('layouts.app')

@section('page-title', 'Manajemen Tamid')
@section('page-pretitle', 'Data Master')

@section('content')
<div class="row row-cards">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">Manajemen Tamid</h3>
                <a href="{{ route('tamids.create') }}" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-plus" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                       <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                       <line x1="12" y1="5" x2="12" y2="19"></line>
                       <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    Tambah Tamid
                </a>
            </div>
            
            <div class="card-body border-bottom py-3">
                <form action="{{ route('tamids.index') }}" method="GET" class="d-flex gap-2">
                    <div class="col-auto">
                        <select name="lanah_id" class="form-select" onchange="this.form.submit()">
                            <option value="">-- Semua Lanah --</option>
                            @foreach($lanahs as $lanah)
                                <option value="{{ $lanah->id }}" {{ request('lanah_id') == $lanah->id ? 'selected' : '' }}>{{ $lanah->nama_lanah }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="ms-auto text-muted">
                        <div class="d-inline-block">
                            <input type="text" name="search" class="form-control" placeholder="Cari Tamid..." value="{{ request('search') }}">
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
                            <th>NIS Internal</th>
                            <th>Nama Lengkap</th>
                            <th>L/P</th>
                            <th>Lanah</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tamids as $tamid)
                        <tr>
                            <td><span class="text-muted">{{ $tamid->nis_internal }}</span></td>
                            <td>{{ $tamid->nama_lengkap }}</td>
                            <td>{{ $tamid->jenis_kelamin }}</td>
                            <td>{{ optional($tamid->lanah)->nama_lanah }}</td>
                            <td>
                                @if($tamid->status == 'aktif')
                                    <span class="badge bg-success me-1"></span> Aktif
                                @elseif($tamid->status == 'alumni')
                                    <span class="badge bg-info me-1"></span> Alumni
                                @else
                                    <span class="badge bg-danger me-1"></span> Nonaktif
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('tamids.show', $tamid->id) }}" class="btn btn-sm btn-info">Detail</a>
                                <a href="{{ route('tamids.edit', $tamid->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('tamids.destroy', $tamid->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data tamid ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada data tamid.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="card-footer d-flex align-items-center">
                {{ $tamids->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection
