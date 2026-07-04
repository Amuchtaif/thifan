@extends('layouts.app')

@section('page-title', 'Pendaftaran Pelatih')
@section('page-pretitle', 'Verifikasi')

@section('content')
<div class="row row-cards">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">Pendaftaran Pelatih</h3>
            </div>

            @if(session('success'))
            <div class="alert alert-success m-3">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table card-table table-vcenter text-nowrap">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>NIAT / NIK</th>
                            <th>Tingkatan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($registrations as $r)
                        <tr>
                            <td>{{ $r->nama_lengkap }}</td>
                            <td>{{ $r->niat_nik }}</td>
                            <td>{{ $r->tingkatan }}</td>
                            <td>
                                @if($r->status == 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @elseif($r->status == 'approved')
                                    <span class="badge bg-success">Disetujui</span>
                                @else
                                    <span class="badge bg-danger">Ditolak</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('trainer-registrations.show', $r->id) }}" class="btn btn-sm btn-info">Detail</a>
                                @if($r->status == 'pending')
                                <form action="{{ route('trainer-registrations.approve', $r->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success">Setujui</button>
                                </form>
                                <form action="{{ route('trainer-registrations.reject', $r->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Tolak pendaftaran ini?')">Tolak</button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center">Belum ada pendaftaran.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
