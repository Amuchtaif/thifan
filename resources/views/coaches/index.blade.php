@extends('layouts.app')

@section('page-title', 'Manajemen Pelatih')
@section('page-pretitle', 'Data Master')

@section('content')
<div class="row row-cards">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">Manajemen Pelatih</h3>
                <div class="btn-list">
                    <a href="{{ route('coaches.export', request()->query()) }}" class="btn btn-success">
                        <i class="fas fa-file-excel me-1"></i>
                        Export Excel
                    </a>
                    <a href="{{ route('coaches.create', request()->query()) }}" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-plus" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                           <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                           <line x1="12" y1="5" x2="12" y2="19"></line>
                           <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                        Tambah Pelatih
                    </a>
                </div>
            </div>
            
            <div class="card-body border-bottom py-3">
                <form action="{{ route('coaches.index') }}" method="GET">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div class="text-muted d-flex align-items-center">
                            Tampilkan
                            <div class="mx-2 d-inline-block">
                                <select name="per_page" class="form-select form-select-sm" onchange="this.form.submit()">
                                    <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                                    <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                                    <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                                    <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                                </select>
                            </div>
                            data per halaman
                        </div>
                        
                        <div class="text-muted">
                            <div class="d-inline-block">
                                <div class="input-icon">
                                    <span class="input-icon-addon ps-2">
                                        <i class="fas fa-search text-muted small"></i>
                                    </span>
                                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama, NIATH, domisili..." value="{{ request('search') }}" style="padding-left: 2.2rem;">
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>


            <div class="table-responsive">
                <table class="table card-table table-vcenter text-nowrap datatable">
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>NIATH</th>
                            <th>Nama Lengkap</th>
                            <th>Domisili</th>
                            <th>Kontak (Email / No. HP)</th>
                            <th>Status</th>
                            <th style="text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($coaches as $coach)
                        <tr>
                            <td><span class="text-muted fw-bold">{{ $loop->iteration + ($coaches->currentPage() - 1) * $coaches->perPage() }}</span></td>
                            <td><span class="badge bg-secondary-lt fw-bold">{{ $coach->kode_pelatih }}</span></td>
                            <td>{{ $coach->nama_lengkap }}</td>
                            <td>{{ $coach->domisili }}</td>
                            <td>
                                <div class="fw-semibold text-dark mb-1" style="font-size: 0.875rem;">{{ $coach->email ?? '-' }}</div>
                                <div class="small text-muted"><i class="fas fa-phone-alt me-1" style="font-size: 0.75rem;"></i>{{ $coach->nomor_hp }}</div>
                            </td>
                            <td>
                                @if($coach->status == 'aktif')
                                    <span class="badge bg-success me-1"></span> Aktif
                                @else
                                    <span class="badge bg-danger me-1"></span> Nonaktif
                                @endif
                            </td>
                            <td style="text-align: right;">
                                <div class="btn-list justify-content-end">
                                    <a href="{{ route('coaches.show', [$coach->id] + request()->query()) }}" class="btn btn-sm btn-icon btn-info" title="Detail" style="width: 32px; height: 32px; border-radius: 8px !important;">
                                        <i class="fas fa-eye" style="font-size: 0.85rem;"></i>
                                    </a>
                                    <a href="{{ route('coaches.edit', [$coach->id] + request()->query()) }}" class="btn btn-sm btn-warning btn-icon" title="Edit" style="width: 32px; height: 32px; border-radius: 8px !important;">
                                        <i class="fas fa-edit" style="font-size: 0.85rem;"></i>
                                    </a>
                                    <form action="{{ route('coaches.reset-password', [$coach->id] + request()->query()) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin mereset password pelatih {{ $coach->nama_lengkap }} ke default (\'password\')?');">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-icon btn-secondary" title="Reset Password" style="width: 32px; height: 32px; border-radius: 8px !important;">
                                            <i class="fas fa-key" style="font-size: 0.85rem;"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('coaches.toggle-status', [$coach->id] + request()->query()) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin {{ $coach->status == 'aktif' ? 'menonaktifkan' : 'mengaktifkan' }} pelatih {{ $coach->nama_lengkap }}?');">
                                        @csrf
                                        @if($coach->status == 'aktif')
                                            <button type="submit" class="btn btn-sm btn-icon btn-outline-danger" title="Nonaktifkan Pelatih" style="width: 32px; height: 32px; border-radius: 8px !important;">
                                                <i class="fas fa-user-slash" style="font-size: 0.85rem;"></i>
                                            </button>
                                        @else
                                            <button type="submit" class="btn btn-sm btn-icon btn-outline-success" title="Aktifkan Pelatih" style="width: 32px; height: 32px; border-radius: 8px !important;">
                                                <i class="fas fa-user-check" style="font-size: 0.85rem;"></i>
                                            </button>
                                        @endif
                                    </form>
                                    <button type="button" class="btn btn-sm btn-danger btn-icon btn-delete-trigger" data-bs-toggle="modal" data-bs-target="#modal-delete-coach" data-action="{{ route('coaches.destroy', [$coach->id] + request()->query()) }}" title="Hapus" style="width: 32px; height: 32px; border-radius: 8px !important;">
                                        <i class="fas fa-trash-alt" style="font-size: 0.85rem;"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada data pelatih.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($coaches->hasPages())
            <div class="card-footer">
                {{ $coaches->links('vendor.pagination.custom') }}
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal modal-blur fade" id="modal-delete-coach" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-status bg-danger"></div>
            <div class="modal-body text-center py-4">
                <i class="fas fa-exclamation-triangle fa-3x text-danger mb-3"></i>
                <h3 class="mb-1 text-dark" style="font-family: var(--tblr-font-display); font-weight: 800;">Hapus Pelatih?</h3>
                <div class="text-secondary small" style="line-height: 1.5;">
                    Apakah Anda yakin ingin menghapus pelatih ini? <br>
                    <span class="text-danger fw-bold mt-2 d-block">Tindakan ini akan menghapus permanen seluruh data terkait termasuk Akun User, SK, data Lanah yang diinput, dan seluruh data Tamid di dalam Lanah tersebut!</span>
                </div>
            </div>
            <div class="modal-footer p-2">
                <div class="w-100">
                    <div class="row g-2">
                        <div class="col-6">
                            <button type="button" class="btn btn-link link-secondary w-100 py-2 border-0" data-bs-dismiss="modal" style="font-weight: 600;">
                                Batal
                            </button>
                        </div>
                        <div class="col-6">
                            <form id="form-delete-coach" action="" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger w-100 py-2 d-inline-flex align-items-center justify-content-center" style="font-weight: 600; border-radius: 8px;">
                                    Ya, Hapus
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
        const deleteButtons = document.querySelectorAll('.btn-delete-trigger');
        const deleteForm = document.getElementById('form-delete-coach');

        deleteButtons.forEach(button => {
            button.addEventListener('click', function () {
                const actionUrl = this.getAttribute('data-action');
                deleteForm.setAttribute('action', actionUrl);
            });
        });
    });
</script>
@endsection
