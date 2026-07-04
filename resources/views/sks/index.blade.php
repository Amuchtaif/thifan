@extends('layouts.app')

@section('page-title', 'Manajemen Surat Keputusan (SK)')
@section('page-pretitle', 'Dokumen')

@section('content')
<div class="row row-cards">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">Manajemen Surat Keputusan (SK)</h3>
                @if(Auth::user()->role !== 'pelatih')
                <a href="{{ route('sks.create') }}" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-plus" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                       <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                       <line x1="12" y1="5" x2="12" y2="19"></line>
                       <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    Buat SK Baru
                </a>
                @endif
            </div>
            
            <div class="card-body border-bottom py-3">
                <div class="d-flex">
                    <div class="ms-auto text-muted">
                        Search:
                        <div class="ms-2 d-inline-block">
                            <form action="{{ route('sks.index') }}" method="GET">
                                <input type="text" name="search" class="form-control form-control-sm" aria-label="Search" value="{{ request('search') }}" placeholder="Nomor SK / Pelatih">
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
                            <th>Nomor SK</th>
                            <th>Tahun</th>
                            <th>Pelatih</th>
                            <th>Masa Berlaku</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sks as $sk)
                        <tr>
                            <td><span class="text-muted">{{ $sk->nomor_sk }}</span></td>
                            <td>{{ $sk->tahun }}</td>
                            <td>{{ optional($sk->coach)->nama_lengkap }}</td>
                            <td>
                                @if($sk->masa_berlaku_mulai && $sk->masa_berlaku_selesai)
                                    {{ \Carbon\Carbon::parse($sk->masa_berlaku_mulai)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($sk->masa_berlaku_selesai)->format('d/m/Y') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if($sk->status == 'aktif')
                                    <span class="badge bg-success text-white">Aktif</span>
                                @elseif($sk->status == 'ditolak')
                                    <span class="badge bg-danger text-white">Ditolak</span>
                                    @if($sk->catatan_penolakan)
                                        <div class="small text-danger mt-1">Alasan: {{ $sk->catatan_penolakan }}</div>
                                    @endif
                                @elseif($sk->status == 'draft')
                                    <span class="badge bg-secondary text-white">Draft</span>
                                @else
                                    <span class="badge bg-warning text-white">{{ ucfirst(str_replace('_', ' ', $sk->status)) }}</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('sks.show', $sk->id) }}" class="btn btn-sm btn-info">Detail</a>
                                @if(Auth::user()->role !== 'pelatih')
                                <a href="{{ route('sks.edit', $sk->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                @endif
                                @if(in_array($sk->status, ['aktif', 'disetujui', 'sk_terbit']))
                                <a href="{{ route('sks.pdf', $sk->id) }}" class="btn btn-sm btn-success" target="_blank">PDF</a>
                                @endif
                                @if(Auth::user()->role !== 'pelatih')
                                <form action="{{ route('sks.destroy', $sk->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus SK ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada data SK.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="card-footer d-flex align-items-center">
                {{ $sks->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection
