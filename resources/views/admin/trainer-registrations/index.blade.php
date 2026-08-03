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
                                <div class="btn-list flex-nowrap">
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
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-id="{{ $r->id }}" data-name="{{ $r->nama_lengkap }}" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center">Belum ada pendaftaran.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($registrations->hasPages())
            <div class="card-footer">
                {{ $registrations->links('vendor.pagination.custom') }}
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Delete -->
<div class="modal modal-blur fade" id="deleteModal" tabindex="-1" role="dialog" aria-hidden="true">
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
                <div class="text-secondary">Apakah Anda benar-benar ingin menghapus pendaftaran pelatih <strong id="delete-name"></strong>? Tindakan ini tidak dapat dibatalkan.</div>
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
                            <form id="deleteForm" action="" method="POST">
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
        const deleteModal = document.getElementById('deleteModal');
        if (deleteModal) {
            deleteModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const id = button.getAttribute('data-id');
                const name = button.getAttribute('data-name');
                
                const deleteNameSpan = deleteModal.querySelector('#delete-name');
                const deleteForm = deleteModal.querySelector('#deleteForm');
                
                deleteNameSpan.textContent = name;
                deleteForm.action = `/trainer-registrations/${id}`;
            });
        }
    });
</script>
@endsection
