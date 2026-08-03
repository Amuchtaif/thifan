@extends('layouts.app')

@section('page-title', 'Detail Surat Keputusan (SK)')
@section('page-pretitle', 'Manajemen SK')

@section('content')
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Detail SK: {{ $sk->nomor_sk }}</h3>
            </div>
            <div class="card-body">
                <div class="datagrid mb-3">
                    <div class="datagrid-item">
                        <div class="datagrid-title">Nomor SK</div>
                        <div class="datagrid-content">{{ $sk->nomor_sk }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Tahun</div>
                        <div class="datagrid-content">{{ $sk->tahun }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Pelatih</div>
                        <div class="datagrid-content">{{ optional($sk->coach)->nama_lengkap }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Status</div>
                        <div class="datagrid-content">
                            @if($sk->status == 'aktif')
                                <span class="badge bg-success text-white">Aktif</span>
                            @elseif($sk->status == 'ditolak')
                                <span class="badge bg-danger text-white">Ditolak</span>
                            @elseif($sk->status == 'draft')
                                <span class="badge bg-secondary text-white">Draft</span>
                            @else
                                <span class="badge bg-warning text-white">{{ ucfirst(str_replace('_', ' ', $sk->status)) }}</span>
                            @endif
                        </div>
                    </div>
                    @if($sk->status == 'ditolak' && $sk->catatan_penolakan)
                    <div class="datagrid-item" style="grid-column: span 2;">
                        <div class="datagrid-title text-danger">Alasan Penolakan</div>
                        <div class="datagrid-content text-danger fw-bold">{{ $sk->catatan_penolakan }}</div>
                    </div>
                    @endif
                </div>

                @if(Auth::user()->role !== 'pelatih' && in_array($sk->status, ['draft', 'menunggu_review', 'menunggu_approval']))
                <hr>
                <div class="d-flex flex-column gap-2 mt-3">
                    <form action="{{ route('sks.approve', [$sk->id] + request()->query()) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success w-100">Setujui SK</button>
                    </form>
                    
                    <form action="{{ route('sks.reject', [$sk->id] + request()->query()) }}" method="POST" class="border-top pt-3 mt-2">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label text-danger">Alasan Penolakan</label>
                            <textarea name="catatan_penolakan" class="form-control" placeholder="Masukkan alasan penolakan..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger w-100">Tolak SK</button>
                    </form>
                </div>
                @endif
            </div>
            <div class="card-footer d-flex justify-content-between align-items-center">
                <a href="{{ route('sks.index', request()->query()) }}" class="btn btn-link">Kembali</a>
                @if(in_array($sk->status, ['aktif', 'disetujui', 'sk_terbit']))
                    <a href="{{ route('sks.pdf', $sk->id) }}" class="btn btn-success" target="_blank">Unduh PDF</a>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <h4 class="mb-3 fw-bold text-dark">Pratinjau Draf SK (Preview SK)</h4>
        @include('sks.preview_card')
    </div>
</div>
@endsection
