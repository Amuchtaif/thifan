@extends('layouts.app')

@section('page-title', 'Detail Lanah')
@section('page-pretitle', 'Manajemen Lanah')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Detail Lanah: {{ $lanah->nama_lanah }}</h3>
                <div class="card-actions">
                    <a href="{{ route('lanahs.edit', [$lanah->id] + request()->query()) }}" class="btn btn-warning btn-sm">Edit</a>
                </div>
            </div>
            <div class="card-body">
                <div class="datagrid">
                    <div class="datagrid-item">
                        <div class="datagrid-title">Kode Lanah</div>
                        <div class="datagrid-content">{{ $lanah->kode_lanah }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Nama Lanah</div>
                        <div class="datagrid-content">{{ $lanah->nama_lanah }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Jenjang</div>
                        <div class="datagrid-content">{{ $lanah->jenjang }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Status</div>
                        <div class="datagrid-content">
                            @if($lanah->status == 'aktif')
                                <span class="badge bg-success text-white">Aktif</span>
                            @else
                                <span class="badge bg-danger text-white">Nonaktif</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <strong>Keterangan:</strong>
                    <p class="text-muted mt-2">{{ $lanah->keterangan ?: '-' }}</p>
                </div>
            </div>
            <div class="card-footer">
                <a href="{{ route('lanahs.index', request()->query()) }}" class="btn btn-link">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
