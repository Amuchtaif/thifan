@extends('layouts.app')

@section('page-title', 'Manajemen Lanah')
@section('page-pretitle', 'Data Master')

@section('content')
<div class="row row-cards">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">Manajemen Lanah</h3>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" id="btn-bulk-delete" class="btn btn-danger align-items-center gap-2" style="display: none !important;" data-bs-toggle="modal" data-bs-target="#modal-bulk-delete-lanah">
                        <i class="fas fa-trash-alt me-1"></i> Hapus Terpilih (<span id="selected-count">0</span>)
                    </button>
                    <a href="{{ route('lanahs.create', request()->query()) }}" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-plus" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                           <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                           <line x1="12" y1="5" x2="12" y2="19"></line>
                           <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                        Tambah Lanah
                    </a>
                </div>
            </div>
            
            <div class="card-body border-bottom py-3">
                <div class="d-flex">
                    <div class="ms-auto text-muted">
                        Search:
                        <div class="ms-2 d-inline-block">
                            <form action="{{ route('lanahs.index') }}" method="GET">
                                <input type="text" name="search" class="form-control form-control-sm" aria-label="Search" value="{{ request('search') }}">
                            </form>
                        </div>
                    </div>
                </div>
            </div>


            <div class="table-responsive">
                <table class="table card-table table-vcenter text-nowrap datatable">
                    <thead>
                        <tr>
                            <th style="width: 40px;"><input type="checkbox" id="check-all" class="form-check-input"></th>
                            <th style="width: 50px;">No</th>
                            <th>Kode</th>
                            <th>Nama Lanah</th>
                            <th>Jenjang</th>
                            <th>Keterangan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lanahs as $lanah)
                        <tr>
                            <td><input type="checkbox" name="ids[]" value="{{ $lanah->id }}" class="form-check-input lanah-checkbox"></td>
                            <td><span class="text-muted fw-bold">{{ $loop->iteration + ($lanahs->currentPage() - 1) * $lanahs->perPage() }}</span></td>
                            <td><span class="text-muted">{{ $lanah->kode_lanah }}</span></td>
                            <td>{{ $lanah->nama_lanah }}</td>
                            <td>{{ $lanah->jenjang }}</td>
                            <td class="text-truncate" style="max-width: 200px;">{{ $lanah->keterangan }}</td>
                            <td>
                                @if($lanah->status == 'aktif')
                                    <span class="badge bg-success me-1"></span> Aktif
                                @else
                                    <span class="badge bg-danger me-1"></span> Nonaktif
                                @endif
                            </td>
                            <td>
                                <div class="btn-list">
                                    <a href="{{ route('lanahs.show', [$lanah->id] + request()->query()) }}" class="btn btn-sm btn-icon btn-info" title="Detail" style="width: 32px; height: 32px; border-radius: 8px !important;">
                                        <i class="fas fa-eye" style="font-size: 0.85rem;"></i>
                                    </a>
                                    <a href="{{ route('lanahs.edit', [$lanah->id] + request()->query()) }}" class="btn btn-sm btn-icon btn-warning" title="Edit" style="width: 32px; height: 32px; border-radius: 8px !important;">
                                        <i class="fas fa-edit" style="font-size: 0.85rem;"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-icon btn-danger btn-delete-single-lanah" title="Hapus" style="width: 32px; height: 32px; border-radius: 8px !important;" data-bs-toggle="modal" data-bs-target="#modal-delete-single-lanah" data-nama="{{ $lanah->nama_lanah }}" data-action="{{ route('lanahs.destroy', [$lanah->id] + request()->query()) }}">
                                        <i class="fas fa-trash-alt" style="font-size: 0.85rem;"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">Tidak ada data lanah.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($lanahs->hasPages())
            <div class="card-footer">
                {{ $lanahs->links('vendor.pagination.custom') }}
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Bulk Delete Confirmation Modal -->
<div class="modal modal-blur fade" id="modal-bulk-delete-lanah" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-status bg-danger"></div>
            <div class="modal-body text-center py-4">
                <i class="fas fa-exclamation-triangle fa-3x text-danger mb-3"></i>
                <h3 class="mb-1 text-dark" style="font-family: var(--tblr-font-display); font-weight: 800;">Hapus Lanah Terpilih?</h3>
                <div class="text-secondary small" style="line-height: 1.5;">
                    Apakah Anda yakin ingin menghapus <strong id="modal-selected-count">0</strong> data Lanah yang dipilih? <br>
                    <span class="text-danger fw-bold mt-2 d-block">Tindakan ini tidak dapat dibatalkan!</span>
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
                            <form id="form-bulk-delete-lanah" action="{{ route('lanahs.bulk-delete') }}" method="POST">
                                @csrf
                                <div id="bulk-delete-inputs"></div>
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

<!-- Single Delete Confirmation Modal -->
<div class="modal modal-blur fade" id="modal-delete-single-lanah" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-status bg-danger"></div>
            <div class="modal-body text-center py-4">
                <i class="fas fa-exclamation-triangle fa-3x text-danger mb-3"></i>
                <h3 class="mb-1 text-dark" style="font-family: var(--tblr-font-display); font-weight: 800;">Hapus Data Lanah?</h3>
                <div class="text-secondary small" style="line-height: 1.5;">
                    Apakah Anda yakin ingin menghapus Lanah <strong id="single-delete-lanah-name">-</strong>? <br>
                    <span class="text-danger fw-bold mt-2 d-block">Tindakan ini tidak dapat dibatalkan!</span>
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
                            <form id="form-delete-single-lanah" action="" method="POST">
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
        const checkAll = document.getElementById('check-all');
        const rowCheckboxes = document.querySelectorAll('.lanah-checkbox');
        const btnBulkDelete = document.getElementById('btn-bulk-delete');
        const selectedCountSpan = document.getElementById('selected-count');
        const modalSelectedCount = document.getElementById('modal-selected-count');
        const bulkDeleteInputs = document.getElementById('bulk-delete-inputs');

        // Single delete modal handling
        const btnDeleteSingleLanahs = document.querySelectorAll('.btn-delete-single-lanah');
        const formSingleDelete = document.getElementById('form-delete-single-lanah');
        const singleDeleteLanahName = document.getElementById('single-delete-lanah-name');

        btnDeleteSingleLanahs.forEach(btn => {
            btn.addEventListener('click', function () {
                const action = this.getAttribute('data-action');
                const nama = this.getAttribute('data-nama');
                if (formSingleDelete) formSingleDelete.action = action;
                if (singleDeleteLanahName) singleDeleteLanahName.textContent = nama;
            });
        });

        function updateBulkDeleteState() {
            const checked = document.querySelectorAll('.lanah-checkbox:checked');
            const count = checked.length;
            if (selectedCountSpan) selectedCountSpan.textContent = count;
            if (modalSelectedCount) modalSelectedCount.textContent = count;
            if (btnBulkDelete) {
                if (count > 0) {
                    btnBulkDelete.style.setProperty('display', 'inline-flex', 'important');
                } else {
                    btnBulkDelete.style.setProperty('display', 'none', 'important');
                }
            }
        }

        updateBulkDeleteState();

        if (checkAll) {
            checkAll.addEventListener('change', function () {
                rowCheckboxes.forEach(cb => {
                    cb.checked = this.checked;
                });
                updateBulkDeleteState();
            });
        }

        rowCheckboxes.forEach(cb => {
            cb.addEventListener('change', function () {
                if (!this.checked && checkAll) {
                    checkAll.checked = false;
                } else if (checkAll && document.querySelectorAll('.lanah-checkbox:checked').length === rowCheckboxes.length) {
                    checkAll.checked = true;
                }
                updateBulkDeleteState();
            });
        });

        const formBulkDelete = document.getElementById('form-bulk-delete-lanah');
        if (formBulkDelete) {
            formBulkDelete.addEventListener('submit', function (e) {
                bulkDeleteInputs.innerHTML = '';
                const checked = document.querySelectorAll('.lanah-checkbox:checked');
                checked.forEach(cb => {
                    const hiddenInput = document.createElement('input');
                    hiddenInput.type = 'hidden';
                    hiddenInput.name = 'ids[]';
                    hiddenInput.value = cb.value;
                    bulkDeleteInputs.appendChild(hiddenInput);
                });
            });
        }
    });
</script>
@endsection
