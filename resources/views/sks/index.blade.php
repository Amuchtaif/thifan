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
                <a href="{{ route('sks.create', request()->query()) }}" class="btn btn-primary">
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


            <div class="table-responsive">
                <table class="table card-table table-vcenter text-nowrap datatable">
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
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
                            <td><span class="text-muted fw-bold">{{ $loop->iteration + ($sks->currentPage() - 1) * $sks->perPage() }}</span></td>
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
                                <div class="btn-list flex-nowrap">
                                    <a href="{{ route('sks.show', [$sk->id] + request()->query()) }}" class="btn btn-sm btn-icon btn-info" title="Detail" style="width: 32px; height: 32px; border-radius: 8px !important;">
                                        <i class="fas fa-eye" style="font-size: 0.85rem;"></i>
                                    </a>
                                    @if(Auth::user()->role !== 'pelatih')
                                    <a href="{{ route('sks.edit', [$sk->id] + request()->query()) }}" class="btn btn-sm btn-icon btn-warning" title="Edit" style="width: 32px; height: 32px; border-radius: 8px !important;">
                                        <i class="fas fa-edit" style="font-size: 0.85rem;"></i>
                                    </a>
                                    @endif
                                    @if(in_array($sk->status, ['aktif', 'disetujui', 'sk_terbit']))
                                    <a href="{{ route('sks.pdf', $sk->id) }}" class="btn btn-sm btn-icon btn-success" target="_blank" title="Cetak PDF" style="width: 32px; height: 32px; border-radius: 8px !important;">
                                        <i class="fas fa-file-pdf" style="font-size: 0.85rem;"></i>
                                    </a>
                                    @endif
                                    @if(Auth::user()->role !== 'pelatih')
                                    <button type="button" class="btn btn-sm btn-icon btn-danger" data-id="{{ $sk->id }}" data-nomor="{{ $sk->nomor_sk }}" data-action="{{ route('sks.destroy', [$sk->id] + request()->query()) }}" data-bs-toggle="modal" data-bs-target="#deleteSkModal" title="Hapus" style="width: 32px; height: 32px; border-radius: 8px !important;">
                                        <i class="fas fa-trash-alt" style="font-size: 0.85rem;"></i>
                                    </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada data SK.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($sks->hasPages())
            <div class="card-footer">
                {{ $sks->links('vendor.pagination.custom') }}
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Delete SK -->
<div class="modal modal-blur fade" id="deleteSkModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-status bg-danger"></div>
            <div class="modal-body text-center py-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M10.24 3.957l-8.422 14.06a1.989 1.989 0 0 0 1.7 2.983h16.845a1.989 1.989 0 0 0 1.7 -2.983l-8.423 -14.06a1.989 1.989 0 0 0 -3.4 0z" />
                    <path d="M12 9v4" />
                    <path d="M12 17h.01" />
                </svg>
                <h3>Apakah Anda yakin?</h3>
                <div class="text-secondary">Apakah Anda benar-benar ingin menghapus SK dengan nomor <strong id="delete-sk-nomor"></strong>? Tindakan ini tidak dapat dibatalkan.</div>
            </div>
            <div class="modal-footer">
                <div class="w-100">
                    <div class="row">
                        <div class="col">
                            <a href="#" class="btn btn-white w-100" data-bs-dismiss="modal">
                                Batal
                            </a>
                        </div>
                        <div class="col">
                            <form id="deleteSkForm" action="" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger w-100">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const deleteSkModal = document.getElementById('deleteSkModal');
        if (deleteSkModal) {
            deleteSkModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const id = button.getAttribute('data-id');
                const nomor = button.getAttribute('data-nomor');
                
                const deleteSkNomor = deleteSkModal.querySelector('#delete-sk-nomor');
                const deleteSkForm = deleteSkModal.querySelector('#deleteSkForm');
                
                const action = button.getAttribute('data-action');
                deleteSkNomor.textContent = nomor;
                deleteSkForm.action = action || (`/sks/${id}`);
            });
        }
    });
</script>
@endsection
