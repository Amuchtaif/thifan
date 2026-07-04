@extends('layouts.app')

@section('page-title', 'Detail Pelatih')
@section('page-pretitle', 'Manajemen Pelatih')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Detail Pelatih: {{ $coach->nama_lengkap }}</h3>
                <div class="card-actions">
                    <a href="{{ route('coaches.edit', $coach->id) }}" class="btn btn-warning btn-sm">Edit</a>
                </div>
            </div>
            <div class="card-body">
                <div class="datagrid">
                    <div class="datagrid-item">
                        <div class="datagrid-title">Kode Pelatih</div>
                        <div class="datagrid-content">{{ $coach->kode_pelatih }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Nama Lengkap</div>
                        <div class="datagrid-content">{{ $coach->nama_lengkap }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">NIK</div>
                        <div class="datagrid-content">{{ $coach->nik }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Email</div>
                        <div class="datagrid-content">{{ $coach->email }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Nomor HP</div>
                        <div class="datagrid-content">{{ $coach->nomor_hp }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Tempat, Tanggal Lahir</div>
                        <div class="datagrid-content">{{ $coach->tempat_lahir }}, {{ \Carbon\Carbon::parse($coach->tanggal_lahir)->format('d M Y') }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Domisili</div>
                        <div class="datagrid-content">{{ $coach->domisili }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Pendidikan Terakhir</div>
                        <div class="datagrid-content">{{ $coach->pendidikan_terakhir }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Tingkatan</div>
                        <div class="datagrid-content">{{ $coach->tingkatan ?? '-' }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Status</div>
                        <div class="datagrid-content">
                            @if($coach->status == 'aktif')
                                <span class="badge bg-success text-white">Aktif</span>
                            @else
                                <span class="badge bg-danger text-white">Nonaktif</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <strong>Alamat:</strong>
                    <p class="text-muted mt-2">{{ $coach->alamat }}</p>
                </div>
            </div>
            <div class="card-footer">
                <a href="{{ route('coaches.index') }}" class="btn btn-link">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
