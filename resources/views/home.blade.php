@extends('layouts.app')

@section('content')
@if(isset($stats['role']) && $stats['role'] === 'pelatih')
<!-- Page header -->
<div class="page-header d-print-none">
  <div class="container-xl">
    <div class="row g-2 align-items-center">
      <div class="col">
        <!-- Page pre-title -->
        <div class="page-pretitle">
          Portal Pelatih
        </div>
        <h2 class="page-title">
          Dashboard Pelatih
        </h2>
      </div>
      <!-- Page title actions -->
      <div class="col-auto ms-auto d-print-none">
        <div class="btn-list">
          <a href="{{ route('tamids.create') }}" class="btn btn-primary d-none d-sm-inline-block">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="12" y1="5" x2="12" y2="19" /><line x1="5" y1="12" x2="19" y2="12" /></svg>
            Tambah Tamid Baru
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Page body -->
<div class="page-body">
  <div class="container-xl">
    <div class="row row-deck row-cards g-4">
        
      <!-- Welcome Card -->
      <div class="col-lg-6">
        <div class="card" style="background: linear-gradient(135deg, rgba(11, 107, 31, 0.04) 0%, rgba(255,255,255,1) 70%); border-left: 5px solid var(--tblr-primary) !important;">
          <div class="card-body p-4">
            <div class="row align-items-center">
              <div class="col-sm-12">
                <h3 class="card-title mb-2" style="font-size: 1.4rem; color: var(--tblr-primary);">Selamat datang kembali, {{ Auth::user()->name }}</h3>
                <div class="text-secondary mb-4" style="font-size: 0.92rem;">Kelola data murid (Tamid), tempat melatih (Lanah), pemesanan seragam, dan unduh Surat Keputusan (SK) Anda di portal ini.</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <style>
        .card-hover-success:hover {
          border-color: rgba(11, 107, 31, 0.3) !important;
        }
        .card-hover-success:hover .avatar-interactive {
          transform: scale(1.1) rotate(5deg) !important;
          background-color: var(--tblr-primary) !important;
          color: #fff !important;
        }
      </style>

      <!-- Total Tamid Card -->
      <div class="col-sm-6 col-lg-3">
        <div class="card card-hover-success">
          <div class="card-body p-4 d-flex flex-column justify-content-between">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <div>
                <div class="subheader text-secondary" style="font-weight: 700; letter-spacing: 0.8px; font-size: 0.72rem;">JUMLAH MURID (TAMID)</div>
                <div class="h1 mb-0 mt-1" style="font-size: 2.2rem; font-weight: 800; font-family: var(--tblr-font-display);">
                  {{ $stats['total_tamid'] }} 
                </div>
              </div>
              <div class="avatar avatar-interactive rounded-3 bg-success-lt text-success" style="width: 48px; height: 48px; transition: all 0.3s ease;">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round" style="width: 24px; height: 24px;"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="9" cy="7" r="4" /><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /><path d="M16 3.13a4 4 0 0 1 0 7.75" /><path d="M21 21v-2a4 4 0 0 0 -3 -3.85" /></svg>
              </div>
            </div>
            <div class="text-center mt-2">
              <a href="{{ route('tamids.index') }}" class="btn btn-sm btn-outline-success w-100 d-flex align-items-center justify-content-center gap-1">
                Kelola Tamid <i class="fas fa-arrow-right small"></i>
              </a>
            </div>
          </div>
        </div>
      </div>

      <!-- Total Lanah Card -->
      <div class="col-sm-6 col-lg-3">
        <div class="card card-hover-success">
          <div class="card-body p-4 d-flex flex-column justify-content-between">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <div>
                <div class="subheader text-secondary" style="font-weight: 700; letter-spacing: 0.8px; font-size: 0.72rem;">TEMPAT MELATIH (LANAH)</div>
                <div class="h1 mb-0 mt-1" style="font-size: 2.2rem; font-weight: 800; font-family: var(--tblr-font-display);">
                  {{ $stats['total_lanah'] }}
                </div>
              </div>
              <div class="avatar avatar-interactive rounded-3 bg-success-lt text-success" style="width: 48px; height: 48px; transition: all 0.3s ease;">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round" style="width: 24px; height: 24px;"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 3l8 4.5l0 9l-8 4.5l-8 -4.5l0 -9l8 -4.5" /></svg>
              </div>
            </div>
            <div class="text-center mt-2">
              <a href="{{ route('lanahs.index') }}" class="btn btn-sm btn-outline-success w-100 d-flex align-items-center justify-content-center gap-1">
                Kelola Lanah <i class="fas fa-arrow-right small"></i>
              </a>
            </div>
          </div>
        </div>
      </div>

      <!-- Last Uniform Order Card -->
      <div class="col-md-6">
        <div class="card">
          <div class="card-header"><h3 class="card-title">Pemesanan Seragam Terakhir</h3></div>
          <div class="card-body p-4">
            @if($stats['last_order'])
              <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                  <div class="font-weight-bold text-dark">{{ $stats['last_order']->nomor_pesanan }}</div>
                  <div class="text-secondary small">
                    {{ optional($stats['last_order']->uniformProduct)->nama_produk }}
                    @php
                      $rekapParts = [];
                      $totalQty = 0;
                      if ($stats['last_order'] && is_array($stats['last_order']->rekap_ukuran)) {
                          foreach ($stats['last_order']->rekap_ukuran as $sz => $qty) {
                              if ($qty > 0) {
                                  $rekapParts[] = "{$sz}: {$qty}pcs";
                                  $totalQty += $qty;
                              }
                          }
                      }
                    @endphp
                    ({{ implode(', ', $rekapParts) }}, Total: {{ $totalQty }} pcs)
                  </div>
                </div>
                <div>
                  @if($stats['last_order']->status_pesanan == 'selesai')
                    <span class="badge bg-success text-white">Selesai</span>
                  @elseif($stats['last_order']->status_pesanan == 'dikirim')
                    <span class="badge bg-info text-white">Dikirim</span>
                  @elseif($stats['last_order']->status_pesanan == 'diproses')
                    <span class="badge bg-primary text-white">Diproses</span>
                  @elseif($stats['last_order']->status_pesanan == 'dibatalkan')
                    <span class="badge bg-danger text-white">Dibatalkan</span>
                  @else
                    <span class="badge bg-warning text-white">Menunggu Pembayaran</span>
                  @endif
                </div>
              </div>
              <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                <span class="text-secondary small">Total Pembayaran</span>
                <strong class="text-dark">Rp {{ number_format($stats['last_order']->total_harga, 0, ',', '.') }}</strong>
              </div>
            @else
              <div class="text-center py-4">
                <div class="text-secondary">Belum ada pemesanan seragam.</div>
              </div>
            @endif
            <div class="text-center mt-3">
              <a href="{{ route('uniform-orders.index') }}" class="btn btn-primary w-100">Riwayat & Pemesanan Baru</a>
            </div>
          </div>
        </div>
      </div>

      <!-- Status SK Card -->
      <div class="col-md-6">
        <div class="card">
          <div class="card-header"><h3 class="card-title">Status Surat Keputusan (SK)</h3></div>
          <div class="card-body p-4">
            @if($stats['sk'])
              <div class="table-responsive mb-3">
                <table class="table table-vcenter card-table">
                  <tr>
                    <th style="padding: 0.5rem !important;">Nomor SK</th>
                    <td style="padding: 0.5rem !important;">{{ $stats['sk']->nomor_sk }}</td>
                  </tr>
                  <tr>
                    <th style="padding: 0.5rem !important;">Masa Berlaku</th>
                    <td style="padding: 0.5rem !important;">{{ $stats['sk']->masa_berlaku_mulai->format('d/m/Y') }} s/d {{ $stats['sk']->masa_berlaku_selesai->format('d/m/Y') }}</td>
                  </tr>
                  <tr>
                    <th style="padding: 0.5rem !important;">Status</th>
                    <td style="padding: 0.5rem !important;">
                      @if($stats['sk']->status == 'aktif' || $stats['sk']->status == 'sk_terbit')
                        <span class="badge bg-success text-white">Aktif</span>
                      @elseif($stats['sk']->status == 'ditolak')
                        <span class="badge bg-danger text-white">Ditolak</span>
                      @elseif($stats['sk']->status == 'draft')
                        <span class="badge bg-secondary text-white">Draft</span>
                      @else
                        <span class="badge bg-warning text-white">{{ ucfirst(str_replace('_', ' ', $stats['sk']->status)) }}</span>
                      @endif
                    </td>
                  </tr>
                  @if($stats['sk']->status == 'ditolak' && $stats['sk']->catatan_penolakan)
                  <tr>
                    <th style="padding: 0.5rem !important;" class="text-danger">Alasan Penolakan</th>
                    <td style="padding: 0.5rem !important;" class="text-danger fw-bold">{{ $stats['sk']->catatan_penolakan }}</td>
                  </tr>
                  @endif
                </table>
              </div>
              @if($stats['sk']->status == 'aktif' || $stats['sk']->status == 'sk_terbit')
                <div class="text-center mt-3">
                  <a href="{{ route('sks.pdf', $stats['sk']->id) }}" class="btn btn-success w-100">
                    <i class="fas fa-file-pdf me-2"></i> Unduh SK PDF
                  </a>
                </div>
              @elseif($stats['sk']->status == 'ditolak')
                <div class="text-center mt-3">
                  <button class="btn btn-danger w-100" disabled>Pendaftaran Ditolak</button>
                </div>
              @else
                <div class="text-center mt-3">
                  <button class="btn btn-secondary w-100" disabled>SK Belum Aktif</button>
                </div>
              @endif
            @else
              <div class="text-center py-4">
                <div class="text-secondary">Belum ada SK terbit untuk Anda.</div>
              </div>
            @endif
            <div class="text-center mt-3">
              <a href="{{ route('sks.index') }}" class="btn btn-outline-primary w-100">Detail Status SK</a>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
@else
<!-- Page header -->
<div class="page-header d-print-none">
  <div class="container-xl">
    <div class="row g-2 align-items-center">
      <div class="col">
        <!-- Page pre-title -->
        <div class="page-pretitle">
          Overview
        </div>
        <h2 class="page-title">
          Dashboard
        </h2>
      </div>
      <!-- Page title actions -->
      <div class="col-auto ms-auto d-print-none">
        <div class="btn-list">
          <span class="d-none d-sm-inline">
            <a href="{{ route('tamids.index') }}" class="btn btn-white">
              Daftar Tamid
            </a>
          </span>
          <a href="{{ route('tamids.create') }}" class="btn btn-primary d-none d-sm-inline-block">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="12" y1="5" x2="12" y2="19" /><line x1="5" y1="12" x2="19" y2="12" /></svg>
            Tambah Tamid Baru
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Page body -->
<div class="page-body">
  <div class="container-xl">
    <div class="row row-deck row-cards g-4">
        
      <!-- Welcome Card -->
      <div class="col-lg-6">
        <div class="card" style="background: linear-gradient(135deg, rgba(11, 107, 31, 0.04) 0%, rgba(255,255,255,1) 70%); border-left: 5px solid var(--tblr-primary) !important;">
          <div class="card-body p-4">
            <div class="row align-items-center">
              <div class="col-sm-7">
                <h3 class="card-title mb-2" style="font-size: 1.4rem; color: var(--tblr-primary);">Selamat datang kembali, {{ Auth::user()->name }}</h3>
                <div class="text-secondary mb-4" style="font-size: 0.92rem;">Sistem mencatat ada <strong class="text-dark">{{ $stats['this_month_tamids'] }}</strong> pendaftaran murid baru bulan ini.</div>
                
                <div class="row g-2 mt-2">
                  <div class="col-6">
                    <div class="text-secondary small fw-medium" style="letter-spacing: 0.5px;">TOTAL PELATIH AKTIF</div>
                    <div class="h2 mb-0 fw-extrabold text-dark mt-1" style="font-size: 1.6rem; font-family: var(--tblr-font-display);">{{ $stats['total_pelatih'] }} 
                      <span class="text-green fs-5 fw-normal ms-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-inline" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><polyline points="3 17 9 11 13 15 21 7" /><polyline points="14 7 21 7 21 14" /></svg>
                      </span>
                    </div>
                  </div>
                  <div class="col-6">
                    <div class="text-secondary small fw-medium" style="letter-spacing: 0.5px;">LANAH TERDAFTAR</div>
                    <div class="h2 mb-0 fw-extrabold text-dark mt-1" style="font-size: 1.6rem; font-family: var(--tblr-font-display);">{{ $stats['total_lanah'] }}</div>
                  </div>
                </div>
              </div>
              <div class="col-sm-5 d-none d-sm-block text-center">
                <!-- Illustration Placeholder SVG matching Tabler aesthetic -->
                <svg width="140" height="140" viewBox="0 0 300 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="150" cy="100" r="80" fill="#e8f5ed"/>
                    <path d="M150 50 L165 85 L200 85 L170 105 L185 140 L150 120 L115 140 L130 105 L100 85 L135 85 Z" fill="#0B6B1F" opacity="0.85"/>
                    <circle cx="90" cy="150" r="20" fill="#FFF7D6"/>
                    <circle cx="210" cy="50" r="15" fill="#e3faf1"/>
                </svg>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Total Tamid Card -->
      <div class="col-sm-6 col-lg-3">
        <div class="card">
          <div class="card-body p-4 d-flex flex-column justify-content-between">
            <div>
              <div class="subheader text-secondary" style="font-weight: 700; letter-spacing: 0.8px;">TOTAL MURID (TAMID)</div>
              <div class="h1 mb-2 mt-2 d-flex align-items-baseline" style="font-size: 2.2rem; font-weight: 800; font-family: var(--tblr-font-display);">
                {{ number_format($stats['total_tamid']) }} 
                <span class="badge bg-{{ $stats['tamid_growth'] >= 0 ? 'success' : 'danger' }}-lt ms-2" style="font-size: 0.8rem; font-weight: 700;">
                  {{ $stats['tamid_growth'] >= 0 ? '+' : '' }}{{ $stats['tamid_growth'] }}% 
                </span>
              </div>
              <div class="text-secondary small">Peningkatan dari bulan lalu</div>
            </div>
            <div id="chart-tamid" class="chart-sm mt-3" style="min-height: 45px;"></div>
          </div>
        </div>
      </div>

      <!-- SK Status Card -->
      <div class="col-sm-6 col-lg-3">
        <div class="card">
          <div class="card-body p-4 d-flex flex-column justify-content-between">
            <div>
              <div class="subheader text-secondary" style="font-weight: 700; letter-spacing: 0.8px;">SURAT KEPUTUSAN (SK)</div>
              <div class="h1 mb-2 mt-2" style="font-size: 2.2rem; font-weight: 800; font-family: var(--tblr-font-display);">{{ number_format($stats['sk_aktif']) }} <span class="text-secondary" style="font-size: 1rem; font-weight: 500;">Aktif</span></div>
            </div>
            
            <div class="mt-2">
              <div class="d-flex align-items-center mb-1">
                <span class="badge bg-warning-lt me-2" style="padding: 0.25rem 0.5rem; font-size: 0.75rem;">{{ $stats['sk_menunggu'] }} Pending</span>
                <span class="text-secondary small">Menunggu approval</span>
              </div>
              <div class="progress progress-sm rounded-pill" style="height: 6px;">
                @php 
                  $totalSk = max($stats['sk_aktif'] + $stats['sk_menunggu'], 1);
                  $percentAktif = ($stats['sk_aktif'] / $totalSk) * 100;
                  $percentMenunggu = ($stats['sk_menunggu'] / $totalSk) * 100;
                @endphp
                <div class="progress-bar bg-success" style="width: {{ $percentAktif }}%" role="progressbar"></div>
                <div class="progress-bar bg-warning" style="width: {{ $percentMenunggu }}%" role="progressbar"></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Sales Card -->
      <div class="col-sm-6 col-lg-4">
        <div class="card">
          <div class="card-body p-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <div class="subheader text-secondary" style="font-weight: 700;">PESANAN SERAGAM (SALES)</div>
              <span class="badge bg-blue-lt">30 Hari Terakhir</span>
            </div>
            <div class="h1 mb-3" style="font-size: 2rem; font-weight: 800; font-family: var(--tblr-font-display);">{{ number_format($stats['total_orders']) }} <span class="text-secondary" style="font-size: 0.95rem; font-weight: 500;">Pesanan</span></div>
            <div class="d-flex align-items-center mb-2 small text-secondary">
              <div>Tingkat Konversi</div>
              <div class="ms-auto fw-bold text-dark d-inline-flex align-items-center gap-1">
                12% 
                <svg xmlns="http://www.w3.org/2000/svg" class="icon text-green icon-inline" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><polyline points="3 17 9 11 13 15 21 7" /><polyline points="14 7 21 7 21 14" /></svg>
              </div>
            </div>
            <div class="progress progress-sm rounded-pill" style="height: 6px;">
              <div class="progress-bar bg-primary" style="width: 75%" role="progressbar"></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Revenue Card -->
      <div class="col-sm-6 col-lg-4">
        <div class="card">
          <div class="card-body p-4 d-flex flex-column justify-content-between">
            <div>
              <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="subheader text-secondary" style="font-weight: 700;">PENDAPATAN (REVENUE)</div>
                <span class="badge bg-green-lt">Rp Rupiah</span>
              </div>
              <div class="h1 mb-2" style="font-size: 1.8rem; font-weight: 800; font-family: var(--tblr-font-display); color: var(--tblr-primary);">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</div>
            </div>
            <div id="chart-revenue" class="chart-sm mt-3" style="min-height: 45px;"></div>
          </div>
        </div>
      </div>

      <!-- New Clients (Active Uniforms) Card -->
      <div class="col-sm-6 col-lg-4">
        <div class="card">
          <div class="card-body p-4 d-flex flex-column justify-content-between">
            <div>
              <div class="subheader text-secondary mb-3" style="font-weight: 700;">ITEM SERAGAM TERJUAL</div>
              <div class="h1 mb-2" style="font-size: 2rem; font-weight: 800; font-family: var(--tblr-font-display);">{{ number_format($stats['total_sales']) }} <span class="text-secondary" style="font-size: 0.95rem; font-weight: 500;">Pcs</span></div>
              <div class="text-secondary small">Total item seragam didistribusikan</div>
            </div>
            <div id="chart-active-users" class="chart-sm mt-3" style="min-height: 45px;"></div>
          </div>
        </div>
      </div>

      <!-- Bottom Mini Tiles -->
      <div class="col-12 col-md-4">
        <div class="card card-sm" style="border: 1px solid rgba(226, 232, 240, 0.8) !important;">
          <div class="card-body p-3">
            <div class="row align-items-center">
              <div class="col-auto">
                <span class="avatar rounded-3" style="background-color: rgba(11, 107, 31, 0.1); color: var(--tblr-primary);">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="12" y1="5" x2="12" y2="19" /><line x1="5" y1="12" x2="19" y2="12" /></svg>
                </span>
              </div>
              <div class="col">
                <div class="font-weight-bold text-dark" style="font-size: 1.05rem; font-family: var(--tblr-font-display);">
                  {{ $stats['total_orders'] }} Total Pesanan
                </div>
                <div class="text-secondary small">
                  {{ $stats['waiting_payments'] }} menunggu pembayaran
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-12 col-md-4">
        <div class="card card-sm" style="border: 1px solid rgba(226, 232, 240, 0.8) !important;">
          <div class="card-body p-3">
            <div class="row align-items-center">
              <div class="col-auto">
                <span class="avatar rounded-3" style="background-color: rgba(46, 139, 87, 0.1); color: #2E8B57;">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="9" cy="19" r="2" /><circle cx="17" cy="19" r="2" /><path d="M3 3h2l2 12a3 3 0 0 0 3 2h7a3 3 0 0 0 3 -2l1 -7h-15.2" /></svg>
                </span>
              </div>
              <div class="col">
                <div class="font-weight-bold text-dark" style="font-size: 1.05rem; font-family: var(--tblr-font-display);">
                  {{ $stats['total_sales'] }} Produk
                </div>
                <div class="text-secondary small">
                  dalam pengiriman aktif
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-12 col-md-4">
        <div class="card card-sm" style="border: 1px solid rgba(226, 232, 240, 0.8) !important;">
          <div class="card-body p-3">
            <div class="row align-items-center">
              <div class="col-auto">
                <span class="avatar rounded-3" style="background-color: rgba(255, 216, 61, 0.15); color: #B28E00;">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="7" r="4" /><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /></svg>
                </span>
              </div>
              <div class="col">
                <div class="font-weight-bold text-dark" style="font-size: 1.05rem; font-family: var(--tblr-font-display);">
                  {{ $stats['total_tamid'] }} Tamid
                </div>
                <div class="text-secondary small">
                  Total terdaftar hari ini
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
@endif
@endsection

@section('scripts')
@if(!isset($stats['role']) || $stats['role'] !== 'pelatih')
<script>
  // @formatter:off
  document.addEventListener("DOMContentLoaded", function () {
    // Tamid Chart (Mock data for trend)
    window.ApexCharts && (new ApexCharts(document.getElementById('chart-tamid'), {
      chart: {
        type: "area",
        fontFamily: 'inherit',
        height: 40.0,
        sparkline: {
          enabled: true
        },
        animations: {
          enabled: false
        },
      },
      dataLabels: {
        enabled: false,
      },
      fill: {
        opacity: .16,
        type: 'solid'
      },
      stroke: {
        width: 2,
        lineCap: "round",
        curve: "smooth",
      },
      series: [{
        name: "Tamid",
        data: [37, 35, 44, 28, 36, 24, 65, 31, 37, 39, 62, 51, 35, 41, 35, 27, 93, 53, 61, 27, 54, 43, 19, 46, 39, 62, 51, 35, 41, 67]
      }],
      colors: ['#0B6B1F'],
      legend: {
        show: false,
      },
    })).render();

    // Revenue Chart
    window.ApexCharts && (new ApexCharts(document.getElementById('chart-revenue'), {
      chart: {
        type: "area",
        fontFamily: 'inherit',
        height: 40.0,
        sparkline: {
          enabled: true
        },
        animations: {
          enabled: false
        },
      },
      dataLabels: {
        enabled: false,
      },
      fill: {
        opacity: .16,
        type: 'solid'
      },
      stroke: {
        width: 2,
        lineCap: "round",
        curve: "smooth",
      },
      series: [{
        name: "Pendapatan",
        data: [120, 135, 144, 128, 136, 124, 165, 131, 137, 139, 162, 151, 135, 141, 135, 127, 193, 153, 161, 127, 154, 143, 119, 146, 139, 162, 151, 135, 141, 167]
      }],
      colors: ['#0B6B1F'],
      legend: {
        show: false,
      },
    })).render();

    // Active Uniform Products
    window.ApexCharts && (new ApexCharts(document.getElementById('chart-active-users'), {
      chart: {
        type: "bar",
        fontFamily: 'inherit',
        height: 40.0,
        sparkline: {
          enabled: true
        },
        animations: {
          enabled: false
        },
      },
      plotOptions: {
        bar: {
          columnWidth: '50%',
        }
      },
      dataLabels: {
        enabled: false,
      },
      fill: {
        opacity: 1,
      },
      series: [{
        name: "Terjual",
        data: [2, 3, 5, 2, 4, 1, 6, 3, 4, 3, 6, 5, 4, 4, 3, 2, 8, 5, 6, 3, 5, 4, 2, 4, 3, 6, 5, 4, 4, 6]
      }],
      colors: ['#0B6B1F'],
      legend: {
        show: false,
      },
    })).render();

    // SK Donut Chart
    window.ApexCharts && (new ApexCharts(document.getElementById('chart-sk'), {
      chart: {
        type: "donut",
        fontFamily: 'inherit',
        height: 160.0,
        sparkline: {
          enabled: true
        },
        animations: {
          enabled: false
        },
      },
      fill: {
        opacity: 1,
      },
      series: [{{ $stats['sk_aktif'] ?? 0 }}, {{ $stats['sk_menunggu'] ?? 0 }}],
      labels: ["SK Aktif", "Menunggu"],
      colors: ['#0B6B1F', '#FFD83D'],
      legend: {
        show: false,
      },
      plotOptions: {
        pie: {
          donut: {
             size: '78%' // Like the 78% in the image
          }
        }
      }
    })).render();
  });
  // @formatter:on
</script>
@endif
@endsection
