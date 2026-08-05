@extends('layouts.app')

@section('page-title', 'Manajemen Tamid')
@section('page-pretitle', 'Data Master')

@section('content')
<div class="row row-cards">
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="border-radius: 16px !important;">
            <div class="card-header border-0 bg-transparent d-flex justify-content-between align-items-center pt-4 px-4 pb-2">
                <h3 class="card-title text-dark" style="font-family: var(--tblr-font-display); font-weight: 800; font-size: 1.25rem;">
                    <i class="fas fa-user-graduate text-success me-2"></i> Manajemen Tamid (Murid)
                </h3>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" id="btn-bulk-delete-tamid" class="btn btn-danger align-items-center gap-2" style="display: none !important;" data-bs-toggle="modal" data-bs-target="#modal-bulk-delete-tamid">
                        <i class="fas fa-trash-alt"></i>
                        Hapus Terpilih (<span id="selected-tamid-count">0</span>)
                    </button>
                    <button type="button" class="btn btn-outline-success d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modal-import-tamid" style="border-radius: 8px;">
                        <i class="fas fa-file-excel"></i>
                        Import Excel
                    </button>
                    <a href="{{ route('tamids.create', request()->query()) }}" class="btn btn-primary d-inline-flex align-items-center gap-2" style="border-radius: 8px;">
                        <i class="fas fa-plus"></i>
                        Tambah Tamid
                    </a>
                </div>
            </div>
            
            <div class="card-body border-0 py-3 px-4">
                @if(session('import_errors'))
                    <div class="alert alert-warning alert-dismissible fade show border-0 shadow-sm mb-3" style="border-radius: 12px; background-color: #fff8e6; border-left: 4px solid #f59e0b !important;" role="alert">
                        <div class="d-flex align-items-start gap-2">
                            <i class="fas fa-exclamation-triangle text-warning mt-1" style="font-size: 1.1rem;"></i>
                            <div>
                                <strong class="text-dark d-block mb-1">Catatan Import Excel:</strong>
                                <ul class="mb-0 ps-3 text-secondary small">
                                    @foreach(session('import_errors') as $importErr)
                                        <li>{{ $importErr }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form action="{{ route('tamids.index') }}" method="GET" class="row g-2 align-items-center">
                    <div class="col-12 col-md-4">
                        <select name="lanah_id" class="form-select" onchange="this.form.submit()" style="border-radius: 8px;">
                            <option value="">-- Semua Lanah --</option>
                            @foreach($lanahs as $lanah)
                                <option value="{{ $lanah->id }}" {{ request('lanah_id') == $lanah->id ? 'selected' : '' }}>{{ $lanah->nama_lanah }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-5 ms-auto">
                        <div class="input-icon">
                            <span class="input-icon-addon ps-3">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" name="search" class="form-control ps-5" placeholder="Cari nama atau NIATH tamid..." value="{{ request('search') }}" style="border-radius: 8px;">
                        </div>
                    </div>
                </form>
            </div>


            <div class="table-responsive">
                <table class="table card-table table-vcenter text-nowrap datatable">
                    <thead>
                        <tr>
                            <th style="width: 40px; border-bottom: 2px solid #f1f5f9;"><input type="checkbox" id="check-all-tamids" class="form-check-input"></th>
                            <th style="width: 50px; border-bottom: 2px solid #f1f5f9;">No</th>
                            <th style="border-bottom: 2px solid #f1f5f9;">Niath</th>
                            <th style="border-bottom: 2px solid #f1f5f9;">Nama Lengkap</th>
                            <th style="border-bottom: 2px solid #f1f5f9;">Gender</th>
                            <th style="border-bottom: 2px solid #f1f5f9;">Lanah</th>
                            <th style="border-bottom: 2px solid #f1f5f9;">Status</th>
                            <th style="border-bottom: 2px solid #f1f5f9; text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tamids as $tamid)
                        <tr>
                            <td><input type="checkbox" name="ids[]" value="{{ $tamid->id }}" class="form-check-input tamid-checkbox"></td>
                            <td><span class="text-muted fw-bold">{{ $loop->iteration + ($tamids->currentPage() - 1) * $tamids->perPage() }}</span></td>
                            <td><span class="badge bg-secondary-lt fw-bold">{{ $tamid->nis_internal }}</span></td>
                            <td class="fw-semibold text-dark">{{ $tamid->nama_lengkap }}</td>
                            <td>
                                @if($tamid->jenis_kelamin == 'L' || strtolower($tamid->jenis_kelamin) == 'laki-laki' || $tamid->jenis_kelamin == 'Laki-laki')
                                    <span class="badge bg-blue-lt"><i class="fas fa-mars me-1"></i> L</span>
                                @else
                                    <span class="badge bg-pink-lt"><i class="fas fa-venus me-1"></i> P</span>
                                @endif
                            </td>
                            <td>{{ optional($tamid->lanah)->nama_lanah }}</td>
                            <td>
                                @if($tamid->status == 'aktif')
                                    <span class="badge bg-success-lt d-inline-flex align-items-center gap-1">
                                        <span class="status-dot status-dot-animated bg-success"></span>
                                        Aktif
                                    </span>
                                @elseif($tamid->status == 'alumni')
                                    <span class="badge bg-info-lt d-inline-flex align-items-center gap-1">
                                        <span class="status-dot bg-info"></span>
                                        Alumni
                                    </span>
                                @else
                                    <span class="badge bg-danger-lt d-inline-flex align-items-center gap-1">
                                        <span class="status-dot bg-danger"></span>
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td style="text-align: right;">
                                <div class="btn-list justify-content-end">
                                    <a href="{{ route('tamids.show', [$tamid->id] + request()->query()) }}" class="btn btn-sm btn-icon btn-info" title="Detail" style="width: 32px; height: 32px; border-radius: 8px !important;">
                                        <i class="fas fa-eye" style="font-size: 0.85rem;"></i>
                                    </a>
                                    <a href="{{ route('tamids.edit', [$tamid->id] + request()->query()) }}" class="btn btn-sm btn-icon btn-warning" title="Edit" style="width: 32px; height: 32px; border-radius: 8px !important;">
                                        <i class="fas fa-edit" style="font-size: 0.85rem;"></i>
                                    </a>
                                    <form action="{{ route('tamids.destroy', [$tamid->id] + request()->query()) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data tamid ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-icon btn-danger" title="Hapus" style="width: 32px; height: 32px; border-radius: 8px !important;">
                                            <i class="fas fa-trash-alt" style="font-size: 0.85rem;"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="fas fa-inbox mb-2 d-block" style="font-size: 2rem;"></i>
                                Tidak ada data tamid.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($tamids->hasPages())
            <div class="card-footer">
                {{ $tamids->links('vendor.pagination.custom') }}
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Bulk Delete Confirmation Modal -->
<div class="modal modal-blur fade" id="modal-bulk-delete-tamid" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-status bg-danger"></div>
            <div class="modal-body text-center py-4">
                <i class="fas fa-exclamation-triangle fa-3x text-danger mb-3"></i>
                <h3 class="mb-1 text-dark" style="font-family: var(--tblr-font-display); font-weight: 800;">Hapus Tamid Terpilih?</h3>
                <div class="text-secondary small" style="line-height: 1.5;">
                    Apakah Anda yakin ingin menghapus <strong id="modal-selected-tamid-count">0</strong> data Tamid yang dipilih? <br>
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
                            <form id="form-bulk-delete-tamid" action="{{ route('tamids.bulk-delete') }}" method="POST">
                                @csrf
                                <div id="bulk-delete-tamid-inputs"></div>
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

<!-- Modal Import Tamid dari Excel -->
<div class="modal modal-blur fade" id="modal-import-tamid" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title text-dark fw-bold" style="font-family: var(--tblr-font-display);">
                    <i class="fas fa-file-excel text-success me-2"></i> Import Data Tamid dari Excel
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('tamids.import', request()->query()) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body py-3">
                    <div class="mb-3 p-3 bg-light rounded-3 border">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-semibold text-dark small"><i class="fas fa-info-circle me-1 text-primary"></i> Penting Sebelum Upload:</span>
                            <a href="{{ route('tamids.template') }}" class="btn btn-sm btn-outline-success d-inline-flex align-items-center gap-1" style="border-radius: 6px;">
                                <i class="fas fa-download"></i> Download Template
                            </a>
                        </div>
                        <ul class="text-muted small mb-0 ps-3" style="line-height: 1.5;">
                            <li>Gunakan format kolom sesuai pada <strong>Template Excel</strong>.</li>
                            <li>Kolom wajib: <code>Niath</code>, <code>Nama Lengkap</code>, <code>Jenis Kelamin</code>, <code>Tanggal Lahir</code>, <code>Nama Orang Tua</code>, <code>No HP</code>, <code>Alamat</code>, <code>Lanah</code>.</li>
                            <li>Lanah dapat diisi dengan <strong>Nama Lanah</strong> (cth: <em>Lanah Jakarta</em>) atau <strong>ID Lanah</strong>.</li>
                            <li>Format Tanggal Lahir: <code>YYYY-MM-DD</code> (contoh: <em>2010-05-15</em>).</li>
                            <li>Format Jenis Kelamin: <code>L</code> (Laki-laki) atau <code>P</code> (Perempuan).</li>
                        </ul>
                    </div>

                    <div class="mb-3">
                        <label class="form-label required font-semibold">Pilih File Excel (.xlsx, .xls, .csv)</label>
                        <input type="file" name="file" class="form-control @error('file') is-invalid @enderror" accept=".xlsx, .xls, .csv" required style="border-radius: 8px;">
                        @error('file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-link link-secondary border-0" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-2">
                        <i class="fas fa-upload"></i> Upload & Import
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const checkAll = document.getElementById('check-all-tamids');
        const rowCheckboxes = document.querySelectorAll('.tamid-checkbox');
        const btnBulkDelete = document.getElementById('btn-bulk-delete-tamid');
        const selectedCountSpan = document.getElementById('selected-tamid-count');
        const modalSelectedCount = document.getElementById('modal-selected-tamid-count');
        const bulkDeleteInputs = document.getElementById('bulk-delete-tamid-inputs');

        function updateBulkDeleteState() {
            const checked = document.querySelectorAll('.tamid-checkbox:checked');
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
                } else if (checkAll && document.querySelectorAll('.tamid-checkbox:checked').length === rowCheckboxes.length) {
                    checkAll.checked = true;
                }
                updateBulkDeleteState();
            });
        });

        const formBulkDelete = document.getElementById('form-bulk-delete-tamid');
        if (formBulkDelete) {
            formBulkDelete.addEventListener('submit', function (e) {
                bulkDeleteInputs.innerHTML = '';
                const checked = document.querySelectorAll('.tamid-checkbox:checked');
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
