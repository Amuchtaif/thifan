@extends('layouts.app')

@section('page-title', 'Pemesanan Seragam')
@section('page-pretitle', 'Transaksi')

@section('content')
<style>
    .table-responsive {
        overflow-x: auto !important;
    }
    .dropdown-menu {
        z-index: 1060 !important;
    }
</style>

<div class="row row-cards">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">Daftar Pesanan Seragam</h3>
                <div class="d-flex align-items-center gap-2">
                    @if(Auth::user()->role !== 'pelatih')
                    <button type="button" id="btn-bulk-delete-order" class="btn btn-danger align-items-center gap-2" style="display: none !important;" data-bs-toggle="modal" data-bs-target="#modal-bulk-delete-order">
                        <i class="fas fa-trash-alt"></i>
                        Hapus Terpilih (<span id="selected-order-count">0</span>)
                    </button>
                    @endif
                    <a href="{{ route('uniform-orders.create', request()->query()) }}" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-plus" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                           <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                           <line x1="12" y1="5" x2="12" y2="19"></line>
                           <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                        Buat Pemesanan Baru
                    </a>
                </div>
            </div>

            <div class="card-body border-bottom py-3">
                <form action="{{ route('uniform-orders.index') }}" method="GET" class="d-flex gap-2">
                    <div class="ms-auto text-muted">
                        <div class="d-inline-block">
                            <div class="input-icon">
                                <span class="input-icon-addon ps-2">
                                    <i class="fas fa-search text-muted small"></i>
                                </span>
                                <input type="text" name="search" class="form-control" placeholder="Cari No. Pesanan..." value="{{ request('search') }}" style="padding-left: 2.2rem;">
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table card-table table-vcenter text-nowrap datatable">
                    <thead>
                        <tr>
                            @if(Auth::user()->role !== 'pelatih')
                            <th style="width: 40px;"><input type="checkbox" id="check-all-orders" class="form-check-input"></th>
                            @endif
                            <th style="width: 45px;">No</th>
                            <th>No. Pesanan & Tanggal</th>
                            @if(Auth::user()->role !== 'pelatih')
                            <th>Pelatih</th>
                            @endif
                            <th>Produk & Qty</th>
                            <th>Total Biaya</th>
                            <th>Ledger Cicilan</th>
                            <th>Bukti Bayar</th>
                            <th>Status Bayar</th>
                            <th>Status Pesanan</th>
                            <th style="text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        @php
                            $totalQty = is_array($order->rekap_ukuran) ? array_sum($order->rekap_ukuran) : 0;
                        @endphp
                        <tr>
                            @if(Auth::user()->role !== 'pelatih')
                            <td><input type="checkbox" name="ids[]" value="{{ $order->id }}" class="form-check-input order-checkbox"></td>
                            @endif
                            <td><span class="text-muted fw-bold">{{ $loop->iteration + ($orders->currentPage() - 1) * $orders->perPage() }}</span></td>
                            
                            <!-- No Pesanan & Tanggal -->
                            <td>
                                <div class="fw-bold text-dark mb-1">{{ $order->nomor_pesanan }}</div>
                                <div class="small text-muted"><i class="fas fa-calendar-alt text-muted me-1"></i>{{ $order->created_at ? $order->created_at->format('d/m/Y H:i') : '-' }}</div>
                            </td>

                            @if(Auth::user()->role !== 'pelatih')
                            <!-- Pelatih -->
                            <td>
                                <div class="small fw-semibold text-dark"><i class="fas fa-user-tie text-muted me-1.5"></i>{{ optional($order->coach)->nama_lengkap ?? '-' }}</div>
                                @if(optional($order->coach)->kode_pelatih)
                                    <div class="small text-muted fs-tiny">{{ optional($order->coach)->kode_pelatih }}</div>
                                @endif
                            </td>
                            @endif

                            <!-- Produk & Qty -->
                            <td>
                                <div class="fw-semibold text-dark mb-1">{{ optional($order->uniformProduct)->nama_produk ?? '-' }}</div>
                                <div>
                                    <span class="badge bg-secondary-lt fw-bold">{{ $totalQty }} pcs</span>
                                </div>
                            </td>

                            <!-- Total Biaya -->
                            <td>
                                <div class="fw-bold text-dark" style="font-size: 0.9rem;">
                                    Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                                </div>
                            </td>

                            <!-- Ledger Cicilan (Dedicated Column) -->
                            <td>
                                @if($order->status_pembayaran == 'cicilan' || $order->total_terbayar > 0)
                                    <div class="small" style="line-height: 1.4;">
                                        <div><span class="text-muted">Terbayar:</span> <strong class="text-success">Rp {{ number_format($order->total_terbayar, 0, ',', '.') }}</strong></div>
                                        <div><span class="text-muted">Sisa:</span> <strong class="text-danger">Rp {{ number_format($order->sisa_pembayaran, 0, ',', '.') }}</strong></div>
                                    </div>
                                @elseif($order->status_pembayaran == 'lunas')
                                    <span class="badge bg-success-lt text-success fw-bold"><i class="fas fa-check-circle me-1"></i>Lunas</span>
                                @else
                                    <span class="text-muted small">Belum ada bayar</span>
                                @endif

                                <div class="mt-1">
                                    <button type="button" class="btn btn-xs btn-outline-success btn-ledger-modal d-inline-flex align-items-center gap-1 py-0.5 px-1.5" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modal-ledger-payment" 
                                        data-order="{{ $order->nomor_pesanan }}"
                                        data-total="{{ number_format($order->total_harga, 0, ',', '.') }}"
                                        data-terbayar="{{ number_format($order->total_terbayar, 0, ',', '.') }}"
                                        data-sisa="{{ number_format($order->sisa_pembayaran, 0, ',', '.') }}"
                                        data-store-action="{{ route('uniform-orders.payments.store', [$order->id] + request()->query()) }}"
                                        data-delete-route-base="{{ route('uniform-orders.payments.destroy', [$order->id, ':paymentId'] + request()->query()) }}"
                                        data-payments='@json($order->payments)'
                                        title="Buka Ledger Pembayaran" 
                                        style="font-size: 0.72rem; border-radius: 6px;">
                                        <i class="fas fa-file-invoice-dollar"></i> Ledger ({{ count($order->payments) }})
                                    </button>
                                </div>
                            </td>

                            <!-- Bukti Bayar -->
                            <td>
                                @if($order->bukti_pembayaran)
                                    <button type="button" class="btn btn-sm btn-icon btn-outline-info btn-preview-lightbox" data-bs-toggle="modal" data-bs-target="#modal-lightbox-bukti" data-src="{{ asset('uploads/bukti_pembayaran/' . $order->bukti_pembayaran) }}" data-order="{{ $order->nomor_pesanan }}" title="Lihat Bukti Bayar" style="width: 32px; height: 32px; border-radius: 8px !important;">
                                        <i class="fas fa-eye" style="font-size: 0.85rem;"></i>
                                    </button>
                                @else
                                    <span class="badge bg-light text-muted border">Belum Ada</span>
                                @endif
                            </td>

                            <!-- Status Bayar -->
                            <td>
                                @if(Auth::user()->role !== 'pelatih')
                                    <div class="dropdown d-inline-block">
                                        <button class="btn btn-sm p-0 border-0 bg-transparent text-decoration-none shadow-none" type="button" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" title="Klik untuk cepat mengubah Status Bayar">
                                            @if($order->status_pembayaran == 'lunas')
                                                <span class="badge bg-success text-white">Lunas <i class="fas fa-chevron-down ms-1" style="font-size: 0.6rem;"></i></span>
                                            @elseif($order->status_pembayaran == 'cicilan')
                                                <span class="badge bg-info text-white">Cicilan <i class="fas fa-chevron-down ms-1" style="font-size: 0.6rem;"></i></span>
                                            @else
                                                <span class="badge bg-warning text-white">Belum Bayar <i class="fas fa-chevron-down ms-1" style="font-size: 0.6rem;"></i></span>
                                            @endif
                                        </button>
                                        <ul class="dropdown-menu shadow-sm" style="min-width: 160px; font-size: 0.85rem;">
                                            <li><h6 class="dropdown-header text-uppercase text-muted fw-bold" style="font-size: 0.7rem; letter-spacing: 0.5px;">Ubah Status Bayar</h6></li>
                                            @php
                                                $bayarOptions = [
                                                    'belum_bayar' => ['label' => 'Belum Bayar', 'color' => 'warning'],
                                                    'cicilan' => ['label' => 'Cicilan', 'color' => 'info'],
                                                    'lunas' => ['label' => 'Lunas', 'color' => 'success'],
                                                ];
                                            @endphp
                                            @foreach($bayarOptions as $bKey => $bVal)
                                            <li>
                                                <form action="{{ route('uniform-orders.update-status', [$order->id] + request()->query()) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status_pembayaran" value="{{ $bKey }}">
                                                    <button type="submit" class="dropdown-item d-flex align-items-center justify-content-between py-1.5 {{ $order->status_pembayaran == $bKey ? 'active fw-bold' : '' }}">
                                                        <span class="d-flex align-items-center">
                                                            <span class="badge bg-{{ $bVal['color'] }} me-2" style="width: 8px; height: 8px; padding: 0; border-radius: 50%;"></span>
                                                            {{ $bVal['label'] }}
                                                        </span>
                                                        @if($order->status_pembayaran == $bKey)<i class="fas fa-check small ms-2"></i>@endif
                                                    </button>
                                                </form>
                                            </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @else
                                    @if($order->status_pembayaran == 'lunas')
                                        <span class="badge bg-success text-white">Lunas</span>
                                    @elseif($order->status_pembayaran == 'cicilan')
                                        <span class="badge bg-info text-white">Cicilan</span>
                                    @else
                                        <span class="badge bg-warning text-white">Belum Bayar</span>
                                    @endif
                                @endif
                            </td>

                            <!-- Status Pesanan -->
                            <td>
                                @if(Auth::user()->role !== 'pelatih')
                                    <div class="dropdown d-inline-block">
                                        <button class="btn btn-sm p-0 border-0 bg-transparent text-decoration-none shadow-none" type="button" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" title="Klik untuk cepat mengubah Status Pesanan">
                                            @if($order->status_pesanan == 'selesai')
                                                <span class="badge bg-success text-white">Selesai <i class="fas fa-chevron-down ms-1" style="font-size: 0.6rem;"></i></span>
                                            @elseif($order->status_pesanan == 'dikirim')
                                                <span class="badge bg-info text-white">Dikirim <i class="fas fa-chevron-down ms-1" style="font-size: 0.6rem;"></i></span>
                                            @elseif($order->status_pesanan == 'diproses')
                                                <span class="badge bg-primary text-white">Diproses <i class="fas fa-chevron-down ms-1" style="font-size: 0.6rem;"></i></span>
                                            @elseif($order->status_pesanan == 'dibatalkan')
                                                <span class="badge bg-danger text-white">Dibatalkan <i class="fas fa-chevron-down ms-1" style="font-size: 0.6rem;"></i></span>
                                            @else
                                                <span class="badge bg-warning text-white">Menunggu Pembayaran <i class="fas fa-chevron-down ms-1" style="font-size: 0.6rem;"></i></span>
                                            @endif
                                        </button>
                                        <ul class="dropdown-menu shadow-sm" style="min-width: 200px; font-size: 0.85rem;">
                                            <li><h6 class="dropdown-header text-uppercase text-muted fw-bold" style="font-size: 0.7rem; letter-spacing: 0.5px;">Ubah Status Pesanan</h6></li>
                                            @php
                                                $pesananOptions = [
                                                    'menunggu_pembayaran' => ['label' => 'Menunggu Pembayaran', 'color' => 'warning'],
                                                    'diproses' => ['label' => 'Diproses', 'color' => 'primary'],
                                                    'dikirim' => ['label' => 'Dikirim', 'color' => 'info'],
                                                    'selesai' => ['label' => 'Selesai', 'color' => 'success'],
                                                    'dibatalkan' => ['label' => 'Dibatalkan', 'color' => 'danger'],
                                                ];
                                            @endphp
                                            @foreach($pesananOptions as $pKey => $pVal)
                                            <li>
                                                <form action="{{ route('uniform-orders.update-status', [$order->id] + request()->query()) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status_pesanan" value="{{ $pKey }}">
                                                    <button type="submit" class="dropdown-item d-flex align-items-center justify-content-between py-1.5 {{ $order->status_pesanan == $pKey ? 'active fw-bold' : '' }}">
                                                        <span class="d-flex align-items-center">
                                                            <span class="badge bg-{{ $pVal['color'] }} me-2" style="width: 8px; height: 8px; padding: 0; border-radius: 50%;"></span>
                                                            {{ $pVal['label'] }}
                                                        </span>
                                                        @if($order->status_pesanan == $pKey)<i class="fas fa-check small ms-2"></i>@endif
                                                    </button>
                                                </form>
                                            </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @else
                                    @if($order->status_pesanan == 'selesai')
                                        <span class="badge bg-success text-white">Selesai</span>
                                    @elseif($order->status_pesanan == 'dikirim')
                                        <span class="badge bg-info text-white">Dikirim</span>
                                    @elseif($order->status_pesanan == 'diproses')
                                        <span class="badge bg-primary text-white">Diproses</span>
                                    @elseif($order->status_pesanan == 'dibatalkan')
                                        <span class="badge bg-danger text-white">Dibatalkan</span>
                                    @else
                                        <span class="badge bg-warning text-white">Menunggu Pembayaran</span>
                                    @endif
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td class="text-end">
                                <div class="btn-list justify-content-end">
                                    <a href="{{ route('uniform-orders.show', [$order->id] + request()->query()) }}" class="btn btn-sm btn-icon btn-info" title="Detail" style="width: 32px; height: 32px; border-radius: 8px !important;">
                                        <i class="fas fa-eye" style="font-size: 0.85rem;"></i>
                                    </a>
                                    @if(Auth::user()->role !== 'pelatih')
                                    <button type="button" class="btn btn-sm btn-icon btn-outline-primary btn-quick-status" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modal-quick-status" 
                                        data-action="{{ route('uniform-orders.update-status', [$order->id] + request()->query()) }}" 
                                        data-order="{{ $order->nomor_pesanan }}"
                                        data-status-bayar="{{ $order->status_pembayaran }}" 
                                        data-status-pesanan="{{ $order->status_pesanan }}" 
                                        title="Ubah Status Quick" 
                                        style="width: 32px; height: 32px; border-radius: 8px !important;">
                                        <i class="fas fa-tasks" style="font-size: 0.85rem;"></i>
                                    </button>
                                    <a href="{{ route('uniform-orders.edit', [$order->id] + request()->query()) }}" class="btn btn-sm btn-icon btn-warning" title="Edit" style="width: 32px; height: 32px; border-radius: 8px !important;">
                                        <i class="fas fa-edit" style="font-size: 0.85rem;"></i>
                                    </a>
                                    <form action="{{ route('uniform-orders.destroy', [$order->id] + request()->query()) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus pesanan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-icon btn-danger" title="Hapus" style="width: 32px; height: 32px; border-radius: 8px !important;">
                                            <i class="fas fa-trash-alt" style="font-size: 0.85rem;"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ Auth::user()->role !== 'pelatih' ? '11' : '9' }}" class="text-center">Tidak ada data pesanan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($orders->hasPages())
            <div class="card-footer">
                {{ $orders->links('vendor.pagination.custom') }}
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Lightbox Preview Bukti Bayar Modal -->
<div class="modal modal-blur fade" id="modal-lightbox-bukti" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-image me-2 text-primary"></i> Preview Bukti Bayar: <span id="lightbox-order-num" class="fw-bold text-dark"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-3">
                <img id="lightbox-image-img" src="" alt="Bukti Pembayaran" class="img-fluid rounded border shadow-sm" style="max-height: 500px; object-fit: contain;">
            </div>
            <div class="modal-footer justify-content-between">
                <a id="lightbox-download-link" href="" target="_blank" class="btn btn-outline-primary">
                    <i class="fas fa-external-link-alt me-1"></i> Buka Ukuran Penuh
                </a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Bulk Delete Confirmation Modal -->
@if(Auth::user()->role !== 'pelatih')
<div class="modal modal-blur fade" id="modal-bulk-delete-order" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-status bg-danger"></div>
            <div class="modal-body text-center py-4">
                <i class="fas fa-exclamation-triangle fa-3x text-danger mb-3"></i>
                <h3 class="mb-1 text-dark" style="font-family: var(--tblr-font-display); font-weight: 800;">Hapus Pesanan Terpilih?</h3>
                <div class="text-secondary small" style="line-height: 1.5;">
                    Apakah Anda yakin ingin menghapus <strong id="modal-selected-order-count">0</strong> pesanan seragam yang dipilih? <br>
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
                            <form id="form-bulk-delete-order" action="{{ route('uniform-orders.bulk-delete') }}" method="POST">
                                @csrf
                                <div id="bulk-delete-order-inputs"></div>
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

<!-- Quick Update Status Modal -->
<div class="modal modal-blur fade" id="modal-quick-status" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form id="form-quick-status" action="" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-tasks text-primary me-2"></i> Ubah Status Pesanan: <span id="qs-order-num" class="fw-bold text-dark"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-3">
                    <div class="mb-3">
                        <label class="form-label required">Status Pembayaran</label>
                        <select name="status_pembayaran" id="qs-status-pembayaran" class="form-select">
                            <option value="belum_bayar">Belum Bayar</option>
                            <option value="cicilan">Cicilan</option>
                            <option value="lunas">Lunas</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Status Pesanan</label>
                        <select name="status_pesanan" id="qs-status-pesanan" class="form-select">
                            <option value="menunggu_pembayaran">Menunggu Pembayaran</option>
                            <option value="diproses">Diproses</option>
                            <option value="dikirim">Dikirim</option>
                            <option value="selesai">Selesai</option>
                            <option value="dibatalkan">Dibatalkan</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Simpan Status</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<!-- Modal Ledger Pembayaran Cicilan -->
<div class="modal modal-blur fade" id="modal-ledger-payment" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-file-invoice-dollar text-success me-2"></i> Ledger Pembayaran Cicilan: <span id="ledger-order-num" class="fw-bold text-dark"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3">
                <!-- Summary Cards -->
                <div class="row g-2 mb-3">
                    <div class="col-4">
                        <div class="p-2 border rounded bg-light text-center">
                            <div class="text-muted small">Total Tagihan</div>
                            <div class="fw-bold text-dark" id="ledger-total-harga">Rp 0</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 border rounded bg-success-lt text-center">
                            <div class="text-success small fw-semibold">Total Terbayar</div>
                            <div class="fw-bold text-success" id="ledger-total-terbayar">Rp 0</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 border rounded bg-warning-lt text-center">
                            <div class="text-warning small fw-semibold">Sisa Tagihan</div>
                            <div class="fw-bold text-danger" id="ledger-sisa-bayar">Rp 0</div>
                        </div>
                    </div>
                </div>

                @if(Auth::user()->role !== 'pelatih')
                <!-- Form Tambah Catatan Pembayaran / Cicilan -->
                <div class="card card-sm mb-3 border">
                    <div class="card-header bg-light py-2">
                        <h4 class="card-title m-0 text-primary fs-6"><i class="fas fa-plus-circle me-1"></i> Catat Pembayaran / Cicilan Baru</h4>
                    </div>
                    <div class="card-body p-3">
                        <form id="form-add-ledger-payment" action="" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row g-2">
                                <div class="col-md-4">
                                    <label class="form-label required mb-1 small">Jumlah Bayar (Rp)</label>
                                    <input type="number" name="jumlah_bayar" class="form-control form-control-sm" placeholder="Contoh: 100000" min="1" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label required mb-1 small">Tanggal Bayar</label>
                                    <input type="date" name="tanggal_bayar" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label mb-1 small">Metode Pembayaran</label>
                                    <select name="metode_pembayaran" class="form-select form-select-sm">
                                        <option value="Transfer Bank">Transfer Bank</option>
                                        <option value="Tunai / Cash">Tunai / Cash</option>
                                        <option value="QRIS / E-Wallet">QRIS / E-Wallet</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mt-2">
                                    <label class="form-label mb-1 small">Bukti Bayar (Opsional)</label>
                                    <input type="file" name="bukti_pembayaran" class="form-control form-control-sm" accept="image/*,.pdf">
                                </div>
                                <div class="col-md-6 mt-2">
                                    <label class="form-label mb-1 small">Catatan / Keterangan</label>
                                    <input type="text" name="catatan" class="form-control form-control-sm" placeholder="Contoh: Cicilan 1 / Pelunasan">
                                </div>
                                <div class="col-12 text-end mt-2">
                                    <button type="submit" class="btn btn-sm btn-success">
                                        <i class="fas fa-save me-1"></i> Simpan Catatan Pembayaran
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                @endif

                <!-- Riwayat Ledger Pembayaran Table -->
                <h5 class="fw-bold mb-2 text-secondary fs-6"><i class="fas fa-history me-1"></i> Riwayat Pembayaran</h5>
                <div class="table-responsive border rounded">
                    <table class="table table-sm table-vcenter card-table table-hover mb-0">
                        <thead>
                            <tr class="bg-light">
                                <th style="width: 40px;">No</th>
                                <th>Tanggal</th>
                                <th>Metode</th>
                                <th>Jumlah Bayar</th>
                                <th>Catatan</th>
                                <th>Bukti</th>
                                @if(Auth::user()->role !== 'pelatih')
                                <th style="width: 50px; text-align: center;">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody id="ledger-history-tbody">
                            <!-- Populated dynamically via JS -->
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Ledger Modal Handler
        const btnLedgers = document.querySelectorAll('.btn-ledger-modal');
        const formAddLedgerPayment = document.getElementById('form-add-ledger-payment');
        const ledgerOrderNum = document.getElementById('ledger-order-num');
        const ledgerTotalHarga = document.getElementById('ledger-total-harga');
        const ledgerTotalTerbayar = document.getElementById('ledger-total-terbayar');
        const ledgerSisaBayar = document.getElementById('ledger-sisa-bayar');
        const ledgerHistoryTbody = document.getElementById('ledger-history-tbody');
        const isNotPelatih = {{ Auth::user()->role !== 'pelatih' ? 'true' : 'false' }};

        btnLedgers.forEach(btn => {
            btn.addEventListener('click', function() {
                const orderNum = this.getAttribute('data-order');
                const total = this.getAttribute('data-total');
                const terbayar = this.getAttribute('data-terbayar');
                const sisa = this.getAttribute('data-sisa');
                const storeAction = this.getAttribute('data-store-action');
                const deleteRouteBase = this.getAttribute('data-delete-route-base');
                const payments = JSON.parse(this.getAttribute('data-payments') || '[]');

                if (ledgerOrderNum) ledgerOrderNum.textContent = orderNum;
                if (ledgerTotalHarga) ledgerTotalHarga.textContent = 'Rp ' + total;
                if (ledgerTotalTerbayar) ledgerTotalTerbayar.textContent = 'Rp ' + terbayar;
                if (ledgerSisaBayar) ledgerSisaBayar.textContent = 'Rp ' + sisa;
                if (formAddLedgerPayment) formAddLedgerPayment.action = storeAction;

                if (ledgerHistoryTbody) {
                    ledgerHistoryTbody.innerHTML = '';
                    if (payments.length === 0) {
                        const colSpan = isNotPelatih ? 7 : 6;
                        ledgerHistoryTbody.innerHTML = `<tr><td colspan="${colSpan}" class="text-center text-muted py-3">Belum ada riwayat pembayaran cicilan untuk pesanan ini.</td></tr>`;
                    } else {
                        payments.forEach((p, idx) => {
                            const tr = document.createElement('tr');
                            const formattedAmount = 'Rp ' + new Intl.NumberFormat('id-ID').format(p.jumlah_bayar);
                            const formattedDate = p.tanggal_bayar ? p.tanggal_bayar.split('T')[0] : '-';
                            
                            let buktiBtn = '<span class="badge bg-light text-muted border">Tidak ada</span>';
                            if (p.bukti_pembayaran) {
                                buktiBtn = `<button type="button" class="btn btn-sm btn-icon btn-outline-info btn-preview-lightbox" data-bs-toggle="modal" data-bs-target="#modal-lightbox-bukti" data-src="/uploads/bukti_pembayaran/${p.bukti_pembayaran}" data-order="${orderNum}" title="Lihat Bukti"><i class="fas fa-eye"></i></button>`;
                            }

                            let actionTd = '';
                            if (isNotPelatih) {
                                const deleteUrl = deleteRouteBase.replace(':paymentId', p.id);
                                const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
                                actionTd = `<td class="text-center">
                                    <form action="${deleteUrl}" method="POST" onsubmit="return confirm('Hapus catatan pembayaran ini?');" class="d-inline">
                                        <input type="hidden" name="_token" value="${csrfToken}">
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="submit" class="btn btn-sm btn-icon btn-danger" title="Hapus"><i class="fas fa-trash-alt"></i></button>
                                    </form>
                                </td>`;
                            }

                            tr.innerHTML = `
                                <td>${idx + 1}</td>
                                <td>${formattedDate}</td>
                                <td><span class="badge bg-blue-lt">${p.metode_pembayaran || 'Transfer'}</span></td>
                                <td class="fw-bold text-success">${formattedAmount}</td>
                                <td class="small text-muted">${p.catatan || '-'}</td>
                                <td>${buktiBtn}</td>
                                ${actionTd}
                            `;
                            ledgerHistoryTbody.appendChild(tr);
                        });
                    }
                }
            });
        });

        // Quick status modal handler
        const btnQuickStatuses = document.querySelectorAll('.btn-quick-status');
        const formQuickStatus = document.getElementById('form-quick-status');
        const qsOrderNum = document.getElementById('qs-order-num');
        const qsStatusPembayaran = document.getElementById('qs-status-pembayaran');
        const qsStatusPesanan = document.getElementById('qs-status-pesanan');

        btnQuickStatuses.forEach(btn => {
            btn.addEventListener('click', function() {
                const action = this.getAttribute('data-action');
                const orderNum = this.getAttribute('data-order');
                const statusBayar = this.getAttribute('data-status-bayar');
                const statusPesanan = this.getAttribute('data-status-pesanan');

                if (formQuickStatus) formQuickStatus.action = action;
                if (qsOrderNum) qsOrderNum.textContent = orderNum;
                if (qsStatusPembayaran) qsStatusPembayaran.value = statusBayar;
                if (qsStatusPesanan) qsStatusPesanan.value = statusPesanan;
            });
        });

        // Lightbox Preview Handler
        const btnPreviewLightboxes = document.querySelectorAll('.btn-preview-lightbox');
        const lightboxImg = document.getElementById('lightbox-image-img');
        const lightboxOrderNum = document.getElementById('lightbox-order-num');
        const lightboxDownloadLink = document.getElementById('lightbox-download-link');

        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.btn-preview-lightbox');
            if (btn) {
                const src = btn.getAttribute('data-src');
                const orderNum = btn.getAttribute('data-order');
                if (lightboxImg) lightboxImg.src = src;
                if (lightboxOrderNum) lightboxOrderNum.textContent = orderNum;
                if (lightboxDownloadLink) lightboxDownloadLink.href = src;
            }
        });

        // Bulk delete handler
        const checkAll = document.getElementById('check-all-orders');
        const rowCheckboxes = document.querySelectorAll('.order-checkbox');
        const btnBulkDelete = document.getElementById('btn-bulk-delete-order');
        const selectedCountSpan = document.getElementById('selected-order-count');
        const modalSelectedCount = document.getElementById('modal-selected-order-count');
        const bulkDeleteInputs = document.getElementById('bulk-delete-order-inputs');

        function updateBulkDeleteState() {
            const checked = document.querySelectorAll('.order-checkbox:checked');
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
                } else if (checkAll && document.querySelectorAll('.order-checkbox:checked').length === rowCheckboxes.length) {
                    checkAll.checked = true;
                }
                updateBulkDeleteState();
            });
        });

        const formBulkDelete = document.getElementById('form-bulk-delete-order');
        if (formBulkDelete) {
            formBulkDelete.addEventListener('submit', function (e) {
                bulkDeleteInputs.innerHTML = '';
                const checked = document.querySelectorAll('.order-checkbox:checked');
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


