@extends('layouts.app')

@section('page-title', 'Detail Tamid')
@section('page-pretitle', 'Manajemen Tamid')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Detail Tamid: {{ $tamid->nama_lengkap }}</h3>
                <div class="card-actions">
                    <a href="{{ route('tamids.edit', $tamid->id) }}" class="btn btn-warning btn-sm">Edit</a>
                </div>
            </div>
            <div class="card-body">
                <div class="datagrid">
                    <div class="datagrid-item">
                        <div class="datagrid-title">NIS Internal</div>
                        <div class="datagrid-content">{{ $tamid->nis_internal }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Nama Lengkap</div>
                        <div class="datagrid-content">{{ $tamid->nama_lengkap }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Jenis Kelamin</div>
                        <div class="datagrid-content">{{ $tamid->jenis_kelamin == 'L' ? 'Laki-laki (L)' : 'Perempuan (P)' }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Lanah</div>
                        <div class="datagrid-content">{{ optional($tamid->lanah)->nama_lanah }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Tempat, Tanggal Lahir</div>
                        <div class="datagrid-content">{{ $tamid->tempat_lahir }}, {{ \Carbon\Carbon::parse($tamid->tanggal_lahir)->format('d M Y') }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Nama Ayah</div>
                        <div class="datagrid-content">{{ $tamid->nama_ayah }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Nama Ibu</div>
                        <div class="datagrid-content">{{ $tamid->nama_ibu }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Nomor HP Orang Tua</div>
                        <div class="datagrid-content">{{ $tamid->nomor_hp_orang_tua }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Status</div>
                        <div class="datagrid-content">
                            @if($tamid->status == 'aktif')
                                <span class="badge bg-success text-white">Aktif</span>
                            @elseif($tamid->status == 'alumni')
                                <span class="badge bg-info text-white">Alumni</span>
                            @else
                                <span class="badge bg-danger text-white">Nonaktif</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <strong>Alamat:</strong>
                    <p class="text-muted mt-2">{{ $tamid->alamat }}</p>
                </div>
            </div>
            <div class="card-footer">
                <a href="{{ route('tamids.index') }}" class="btn btn-link">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
