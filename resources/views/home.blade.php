@extends('layouts.app')

@section('content')
@if(isset($stats['role']) && $stats['role'] === 'pelatih')
<!-- Portal Pelatih Header -->
<div class="page-header d-print-none">
  <div class="container-xl">
    <div class="row g-2 align-items-center">
      <div class="col">
        <div class="page-pretitle text-secondary" style="font-weight: 600; letter-spacing: 0.5px;">Portal Pelatih</div>
        <h2 class="page-title" style="font-family: var(--tblr-font-display); font-weight: 800; color: #1e293b;">Dashboard Pelatih</h2>
      </div>
      <div class="col-auto ms-auto d-print-none">
        <div class="btn-list">
          <a href="{{ route('tamids.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2">
            <i class="fas fa-plus"></i>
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
        <div class="card position-relative overflow-hidden" style="background: linear-gradient(135deg, rgba(11, 107, 31, 0.08) 0%, rgba(11, 107, 31, 0.02) 100%) !important; border-left: 5px solid var(--tblr-primary) !important;">
          <!-- Decorative Background Elements -->
          <div style="position: absolute; right: -20px; top: -20px; width: 120px; height: 120px; border-radius: 50%; background: rgba(11, 107, 31, 0.06); filter: blur(20px);"></div>
          <div style="position: absolute; right: 40px; bottom: -40px; width: 100px; height: 100px; border-radius: 50%; background: rgba(255, 216, 61, 0.1); filter: blur(30px);"></div>
          
          <div class="card-body p-4 position-relative">
            <h3 class="card-title mb-2" style="font-size: 1.4rem; color: var(--tblr-primary); font-family: var(--tblr-font-display);">Selamat datang kembali, {{ Auth::user()->name }}</h3>
            <div class="text-secondary mb-4" style="font-size: 0.92rem; line-height: 1.6;">Kelola data murid (Tamid), tempat melatih (Lanah), pemesanan seragam, dan unduh Surat Keputusan (SK) Anda di portal ini.</div>
            
            <div class="d-flex gap-3">
              <a href="{{ route('tamids.create') }}" class="btn btn-sm btn-success"><i class="fas fa-plus me-2"></i> Tambah Tamid</a>
              <a href="{{ route('uniform-orders.create') }}" class="btn btn-sm btn-outline-success"><i class="fas fa-shopping-cart me-2"></i> Pesan Seragam</a>
            </div>
          </div>
        </div>
      </div>

      <!-- Total Tamid Card -->
      <div class="col-sm-6 col-lg-3">
        <div class="card" style="transition: all 0.3s ease;">
          <div class="card-body p-4 d-flex flex-column justify-content-between">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <div>
                <div class="subheader text-secondary" style="font-weight: 700; letter-spacing: 0.8px; font-size: 0.72rem;">JUMLAH MURID (TAMID)</div>
                <div class="h1 mb-0 mt-1" style="font-size: 2.2rem; font-weight: 800; font-family: var(--tblr-font-display); color: #1e293b;">
                  {{ $stats['total_tamid'] }} 
                </div>
              </div>
              <div class="avatar rounded-3 bg-success-lt text-success" style="width: 48px; height: 48px;">
                <i class="fas fa-user-graduate" style="font-size: 1.25rem;"></i>
              </div>
            </div>
            <div class="text-center mt-2">
              <a href="{{ route('tamids.index') }}" class="btn btn-sm btn-outline-success w-100 d-flex align-items-center justify-content-center gap-1" style="border-radius: 8px !important;">
                Kelola Tamid <i class="fas fa-arrow-right small"></i>
              </a>
            </div>
          </div>
        </div>
      </div>

      <!-- Total Lanah Card -->
      <div class="col-sm-6 col-lg-3">
        <div class="card" style="transition: all 0.3s ease;">
          <div class="card-body p-4 d-flex flex-column justify-content-between">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <div>
                <div class="subheader text-secondary" style="font-weight: 700; letter-spacing: 0.8px; font-size: 0.72rem;">TEMPAT MELATIH (LANAH)</div>
                <div class="h1 mb-0 mt-1" style="font-size: 2.2rem; font-weight: 800; font-family: var(--tblr-font-display); color: #1e293b;">
                  {{ $stats['total_lanah'] }}
                </div>
              </div>
              <div class="avatar rounded-3 bg-success-lt text-success" style="width: 48px; height: 48px;">
                <i class="fas fa-mosque" style="font-size: 1.25rem;"></i>
              </div>
            </div>
            <div class="text-center mt-2">
              <a href="{{ route('lanahs.index') }}" class="btn btn-sm btn-outline-success w-100 d-flex align-items-center justify-content-center gap-1" style="border-radius: 8px !important;">
                Kelola Lanah <i class="fas fa-arrow-right small"></i>
              </a>
            </div>
          </div>
        </div>
      </div>

      <!-- Last Uniform Order Card -->
      <div class="col-md-6">
        <div class="card">
          <div class="card-header border-0 bg-transparent pt-4 px-4 pb-0">
            <h3 class="card-title text-dark" style="font-family: var(--tblr-font-display); font-weight: 800;"><i class="fas fa-tshirt text-success me-2"></i> Pemesanan Seragam Terakhir</h3>
          </div>
          <div class="card-body p-4">
            @if($stats['last_order'])
              <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                  <div class="font-weight-bold text-dark" style="font-size: 1.05rem;">{{ $stats['last_order']->nomor_pesanan }}</div>
                  <div class="text-secondary small mt-1">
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
                    <span class="d-block text-muted">({{ implode(', ', $rekapParts) }}, Total: {{ $totalQty }} pcs)</span>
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
              <div class="d-flex align-items-center justify-content-between pt-3 border-top" style="border-top: 1px solid #f1f5f9 !important;">
                <span class="text-secondary small">Total Pembayaran</span>
                <strong class="text-success" style="font-size: 1.15rem; font-family: var(--tblr-font-display);">Rp {{ number_format($stats['last_order']->total_harga, 0, ',', '.') }}</strong>
              </div>
            @else
              <div class="text-center py-4">
                <i class="fas fa-shopping-bag text-muted mb-2" style="font-size: 1.75rem;"></i>
                <div class="text-secondary">Belum ada pemesanan seragam.</div>
              </div>
            @endif
            <div class="text-center mt-4">
              <a href="{{ route('uniform-orders.index') }}" class="btn btn-primary w-100"><i class="fas fa-shopping-cart me-2"></i> Riwayat & Pemesanan Baru</a>
            </div>
          </div>
        </div>
      </div>

      <!-- Status SK Card -->
      <div class="col-md-6">
        <div class="card">
          <div class="card-header border-0 bg-transparent pt-4 px-4 pb-0">
            <h3 class="card-title text-dark" style="font-family: var(--tblr-font-display); font-weight: 800;"><i class="fas fa-file-contract text-success me-2"></i> Status Surat Keputusan (SK)</h3>
          </div>
          <div class="card-body p-4">
            @if($stats['sk'])
              <div class="table-responsive mb-3" style="border: 1px solid #f1f5f9; border-radius: 12px;">
                <table class="table table-vcenter card-table">
                  <tr>
                    <th style="padding: 0.75rem 1rem !important; border-bottom: 1px solid #f1f5f9 !important; background: #fafbfc;">Nomor SK</th>
                    <td style="padding: 0.75rem 1rem !important; border-bottom: 1px solid #f1f5f9 !important; font-weight: 600;">{{ $stats['sk']->nomor_sk }}</td>
                  </tr>
                  <tr>
                    <th style="padding: 0.75rem 1rem !important; border-bottom: 1px solid #f1f5f9 !important; background: #fafbfc;">Masa Berlaku</th>
                    <td style="padding: 0.75rem 1rem !important; border-bottom: 1px solid #f1f5f9 !important;">{{ $stats['sk']->masa_berlaku_mulai->format('d/m/Y') }} s/d {{ $stats['sk']->masa_berlaku_selesai->format('d/m/Y') }}</td>
                  </tr>
                  <tr>
                    <th style="padding: 0.75rem 1rem !important; border-bottom: none !important; background: #fafbfc;">Status</th>
                    <td style="padding: 0.75rem 1rem !important; border-bottom: none !important;">
                      @if($stats['sk']->status == 'aktif' || $stats['sk']->status == 'sk_terbit')
                        <span class="badge bg-success-lt">Aktif</span>
                      @elseif($stats['sk']->status == 'ditolak')
                        <span class="badge bg-danger-lt">Ditolak</span>
                      @elseif($stats['sk']->status == 'draft')
                        <span class="badge bg-secondary">Draft</span>
                      @else
                        <span class="badge bg-warning-lt">{{ ucfirst(str_replace('_', ' ', $stats['sk']->status)) }}</span>
                      @endif
                    </td>
                  </tr>
                  @if($stats['sk']->status == 'ditolak' && $stats['sk']->catatan_penolakan)
                  <tr>
                    <th style="padding: 0.75rem 1rem !important; border-top: 1px solid #f1f5f9 !important; background: #fafbfc;" class="text-danger">Alasan Penolakan</th>
                    <td style="padding: 0.75rem 1rem !important; border-top: 1px solid #f1f5f9 !important;" class="text-danger fw-bold">{{ $stats['sk']->catatan_penolakan }}</td>
                  </tr>
                  @endif
                </table>
              </div>
              @if($stats['sk']->status == 'aktif' || $stats['sk']->status == 'sk_terbit')
                <div class="text-center mt-4">
                  <a href="{{ route('sks.pdf', $stats['sk']->id) }}" class="btn btn-success w-100">
                    <i class="fas fa-file-pdf me-2"></i> Unduh SK PDF
                  </a>
                </div>
              @elseif($stats['sk']->status == 'ditolak')
                <div class="text-center mt-4">
                  <button class="btn btn-danger w-100" disabled>Pendaftaran Ditolak</button>
                </div>
              @else
                <div class="text-center mt-4">
                  <button class="btn btn-secondary w-100" disabled>SK Belum Aktif</button>
                </div>
              @endif
            @else
              <div class="text-center py-4">
                <i class="fas fa-file-invoice text-muted mb-2" style="font-size: 1.75rem;"></i>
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
<!-- Portal Admin Custom Styled Dashboard Cards -->

    <!-- Top Metric Cards (4 Columns) -->
    <div class="row g-3 mb-4">
      <!-- Card 1: TOTAL TAMID -->
      <div class="col-12 col-sm-6 col-md-3">
        <div class="card border-0 shadow-sm" style="border-radius: 16px !important;">
          <div class="card-body p-3.5 d-flex align-items-center gap-3">
            <div class="avatar rounded-circle text-success" style="width: 52px; height: 52px; min-width: 52px; display: flex; align-items: center; justify-content: center; background-color: rgba(11, 107, 31, 0.08) !important;">
              <i class="fas fa-users" style="font-size: 1.35rem;"></i>
            </div>
            <div>
              <div class="text-secondary small fw-bold uppercase" style="letter-spacing: 0.5px; font-size: 0.72rem;">TOTAL TAMID</div>
              <div class="h2 mb-1 mt-1 fw-bold text-dark" style="font-size: 1.75rem; font-family: var(--tblr-font-display);">
                {{ number_format($stats['total_tamid']) }}
              </div>
              <div class="small text-success fw-semibold">
                <i class="fas fa-arrow-up me-1"></i> {{ $stats['tamid_growth'] }}% dari bulan lalu
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 2: TAMID AKTIF -->
      <div class="col-12 col-sm-6 col-md-3">
        <div class="card border-0 shadow-sm" style="border-radius: 16px !important;">
          <div class="card-body p-3.5 d-flex align-items-center gap-3">
            <div class="avatar rounded-circle text-primary" style="width: 52px; height: 52px; min-width: 52px; display: flex; align-items: center; justify-content: center; background-color: rgba(32, 107, 196, 0.08) !important;">
              <i class="fas fa-user-check" style="font-size: 1.35rem;"></i>
            </div>
            @php
              $aktifCount = \App\Models\Tamid::where('status', 'aktif')->count();
              $totalCount = max($stats['total_tamid'], 1);
              $aktifPercent = round(($aktifCount / $totalCount) * 100, 2);
            @endphp
            <div>
              <div class="text-secondary small fw-bold uppercase" style="letter-spacing: 0.5px; font-size: 0.72rem;">TAMID AKTIF</div>
              <div class="h2 mb-1 mt-1 fw-bold text-dark" style="font-size: 1.75rem; font-family: var(--tblr-font-display);">
                {{ number_format($aktifCount) }}
              </div>
              <div class="small text-primary fw-semibold">
                 {{ $aktifPercent }}% dari total
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 3: TOTAL SUHU / PELATIH -->
      <div class="col-12 col-sm-6 col-md-3">
        <div class="card border-0 shadow-sm" style="border-radius: 16px !important;">
          <div class="card-body p-3.5 d-flex align-items-center gap-3">
            <div class="avatar rounded-circle text-success" style="width: 52px; height: 52px; min-width: 52px; display: flex; align-items: center; justify-content: center; background-color: rgba(11, 107, 31, 0.08) !important;">
              <i class="fas fa-user-tie" style="font-size: 1.35rem;"></i>
            </div>
            <div>
              <div class="text-secondary small fw-bold uppercase" style="letter-spacing: 0.5px; font-size: 0.72rem;">TOTAL SUHU / PELATIH</div>
              <div class="h2 mb-1 mt-1 fw-bold text-dark" style="font-size: 1.75rem; font-family: var(--tblr-font-display);">
                {{ number_format($stats['total_suhu_pelatih']) }}
              </div>
              <div class="small text-success fw-semibold">
                 {{ $stats['pelatih_growth'] >= 0 ? '+' : '' }}{{ $stats['pelatih_growth'] }}% dari bulan lalu
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 4: TAMID NONAKTIF -->
      <div class="col-12 col-sm-6 col-md-3">
        <div class="card border-0 shadow-sm" style="border-radius: 16px !important;">
          <div class="card-body p-3.5 d-flex align-items-center gap-3">
            <div class="avatar rounded-circle text-danger" style="width: 52px; height: 52px; min-width: 52px; display: flex; align-items: center; justify-content: center; background-color: rgba(217, 83, 79, 0.08) !important;">
              <i class="fas fa-user-slash" style="font-size: 1.35rem;"></i>
            </div>
            @php
              $nonaktifCount = \App\Models\Tamid::where('status', 'nonaktif')->count();
              $nonaktifPercent = round(($nonaktifCount / $totalCount) * 100, 2);
            @endphp
            <div>
              <div class="text-secondary small fw-bold uppercase" style="letter-spacing: 0.5px; font-size: 0.72rem;">TAMID NONAKTIF</div>
              <div class="h2 mb-1 mt-1 fw-bold text-dark" style="font-size: 1.75rem; font-family: var(--tblr-font-display);">
                {{ number_format($nonaktifCount) }}
              </div>
              <div class="small text-danger fw-semibold">
                 {{ $nonaktifPercent }}% dari total
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Middle Row: Charts & Lists -->
    <div class="row g-4 mb-4">
      <!-- Trend Tamid Aktif -->
      <div class="col-12 col-lg-5">
        <div class="card border-0 shadow-sm" style="border-radius: 16px !important;">
          <div class="card-header border-0 bg-transparent d-flex justify-content-between align-items-center pt-4 px-4 pb-0">
            <h3 class="card-title text-dark fw-bold" style="font-family: var(--tblr-font-display); font-size: 1rem;">TREND TAMID AKTIF</h3>
            <div class="dropdown">
              <button class="btn btn-sm btn-white dropdown-toggle" style="border-radius: 8px;">7 Bulan Terakhir</button>
            </div>
          </div>
          <div class="card-body p-4">
            <div id="chart-trend-tamid" style="min-height: 220px;"></div>
          </div>
        </div>
      </div>

      <!-- Surat Keputusan (SK) Donut Widget -->
      <div class="col-12 col-lg-3">
        <div class="card border-0 shadow-sm" style="border-radius: 16px !important;">
          <div class="card-header border-0 bg-transparent pt-4 px-4 pb-0">
            <h3 class="card-title text-dark fw-bold" style="font-family: var(--tblr-font-display); font-size: 1rem;">SURAT KEPUTUSAN (SK)</h3>
          </div>
          <div class="card-body p-4 d-flex flex-column justify-content-between" style="min-height: 250px;">
            <div class="row align-items-center">
              <div class="col-6">
                <!-- Donut Chart Container -->
                <div id="chart-sk-donut" style="height: 130px; display: flex; align-items: center; justify-content: center; position: relative;"></div>
              </div>
              <div class="col-6 text-start">
                @php
                  $skAktif = \App\Models\Sk::whereIn('status', ['aktif', 'sk_terbit'])->count();
                  $skPending = \App\Models\Sk::where('status', 'menunggu_approval')->count();
                  $skDitolak = \App\Models\Sk::where('status', 'ditolak')->count();
                  $skExpired = \App\Models\Sk::where('status', 'expired')->count();
                @endphp
                <div class="d-flex flex-column gap-2" style="font-size: 0.8rem;">
                  <div class="d-flex align-items-center gap-2">
                    <span style="width: 8px; height: 8px; border-radius: 50%; background: #0B6B1F; display: inline-block;"></span>
                    <span class="text-dark fw-semibold">{{ $skAktif }}</span> <span class="text-secondary">Aktif</span>
                  </div>
                  <div class="d-flex align-items-center gap-2">
                    <span style="width: 8px; height: 8px; border-radius: 50%; background: #FFD83D; display: inline-block;"></span>
                    <span class="text-dark fw-semibold">{{ $skPending }}</span> <span class="text-secondary">Pending</span>
                  </div>
                  <div class="d-flex align-items-center gap-2">
                    <span style="width: 8px; height: 8px; border-radius: 50%; background: #ef4444; display: inline-block;"></span>
                    <span class="text-dark fw-semibold">{{ $skDitolak }}</span> <span class="text-secondary">Ditolak</span>
                  </div>
                  <div class="d-flex align-items-center gap-2">
                    <span style="width: 8px; height: 8px; border-radius: 50%; background: #cbd5e1; display: inline-block;"></span>
                    <span class="text-dark fw-semibold">{{ $skExpired }}</span> <span class="text-secondary">Expired</span>
                  </div>
                </div>
              </div>
            </div>
            
            <div class="mt-3">
              <a href="{{ route('sks.index') }}" class="btn btn-light w-100 d-flex align-items-center justify-content-center gap-2 text-success font-weight-bold" style="background-color: rgba(11, 107, 31, 0.05); border: none; border-radius: 10px; font-size: 0.85rem; height: 38px;">
                <i class="far fa-file-alt"></i> Lihat Semua SK &rarr;
              </a>
            </div>
          </div>
        </div>
      </div>

      <!-- Pesanan Seragam List Widget -->
      <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm" style="border-radius: 16px !important;">
          <div class="card-header border-0 bg-transparent d-flex justify-content-between align-items-center pt-4 px-4 pb-0">
            <h3 class="card-title text-dark fw-bold" style="font-family: var(--tblr-font-display); font-size: 1rem;">PESANAN SERAGAM</h3>
            <div class="dropdown">
              <button class="btn btn-sm btn-white dropdown-toggle" style="border-radius: 8px;">30 Hari Terakhir</button>
            </div>
          </div>
          <div class="card-body p-4 d-flex flex-column justify-content-between" style="min-height: 250px;">
            @php
              $ordersCount = \App\Models\UniformOrder::count();
              $ordersWaiting = \App\Models\UniformOrder::where('status_pesanan', 'menunggu_pembayaran')->count();
              $ordersProcess = \App\Models\UniformOrder::where('status_pesanan', 'diproses')->count();
              $ordersDone = \App\Models\UniformOrder::where('status_pesanan', 'selesai')->count();
              $ordersCancel = \App\Models\UniformOrder::where('status_pesanan', 'dibatalkan')->count();
            @endphp
            <div class="d-flex flex-column gap-2">
              <div class="d-flex align-items-center justify-content-between py-1.5" style="border-bottom: 1px solid #f8fafc;">
                <div class="d-flex align-items-center gap-2">
                  <span class="avatar avatar-xs rounded bg-blue-lt text-primary" style="width: 26px; height: 26px; min-width: 26px;"><i class="fas fa-shopping-cart" style="font-size: 0.75rem;"></i></span>
                  <span class="text-secondary small">Total Pesanan</span>
                </div>
                <span class="badge bg-blue-lt text-primary rounded-pill" style="font-size: 0.7rem; padding: 0.25em 0.6em;">{{ $ordersCount }}</span>
              </div>
              <div class="d-flex align-items-center justify-content-between py-1.5" style="border-bottom: 1px solid #f8fafc;">
                <div class="d-flex align-items-center gap-2">
                  <span class="avatar avatar-xs rounded bg-warning-lt text-warning" style="width: 26px; height: 26px; min-width: 26px;"><i class="fas fa-clock" style="font-size: 0.75rem;"></i></span>
                  <span class="text-secondary small">Menunggu Approval</span>
                </div>
                <span class="badge bg-warning-lt text-warning rounded-pill" style="font-size: 0.7rem; padding: 0.25em 0.6em;">{{ $ordersWaiting }}</span>
              </div>
              <div class="d-flex align-items-center justify-content-between py-1.5" style="border-bottom: 1px solid #f8fafc;">
                <div class="d-flex align-items-center gap-2">
                  <span class="avatar avatar-xs rounded bg-info-lt text-info" style="width: 26px; height: 26px; min-width: 26px;"><i class="fas fa-cog fa-spin" style="font-size: 0.75rem;"></i></span>
                  <span class="text-secondary small">Diproses</span>
                </div>
                <span class="badge bg-info-lt text-info rounded-pill" style="font-size: 0.7rem; padding: 0.25em 0.6em;">{{ $ordersProcess }}</span>
              </div>
              <div class="d-flex align-items-center justify-content-between py-1.5" style="border-bottom: 1px solid #f8fafc;">
                <div class="d-flex align-items-center gap-2">
                  <span class="avatar avatar-xs rounded bg-success-lt text-success" style="width: 26px; height: 26px; min-width: 26px;"><i class="fas fa-check" style="font-size: 0.75rem;"></i></span>
                  <span class="text-secondary small">Selesai</span>
                </div>
                <span class="badge bg-success-lt text-success rounded-pill" style="font-size: 0.7rem; padding: 0.25em 0.6em;">{{ $ordersDone }}</span>
              </div>
              <div class="d-flex align-items-center justify-content-between py-1.5">
                <div class="d-flex align-items-center gap-2">
                  <span class="avatar avatar-xs rounded bg-danger-lt text-danger" style="width: 26px; height: 26px; min-width: 26px;"><i class="fas fa-times" style="font-size: 0.75rem;"></i></span>
                  <span class="text-secondary small">Ditolak</span>
                </div>
                <span class="badge bg-danger-lt text-danger rounded-pill" style="font-size: 0.7rem; padding: 0.25em 0.6em;">{{ $ordersCancel }}</span>
              </div>
            </div>
            
            <div class="mt-3">
              <a href="{{ route('uniform-orders.index') }}" class="btn btn-light w-100 d-flex align-items-center justify-content-center gap-2 text-success font-weight-bold" style="background-color: rgba(11, 107, 31, 0.05); border: none; border-radius: 10px; font-size: 0.85rem; height: 38px;">
                <i class="fas fa-shopping-bag"></i> Lihat Semua Pesanan &rarr;
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Bottom Row Metrics -->
    <div class="row g-3 mb-4">
      <!-- Card 1: TOTAL PESANAN SERAGAM -->
      <div class="col-12 col-sm-6 col-md-3">
        <div class="card border-0 shadow-sm" style="border-radius: 16px !important;">
          <div class="card-body p-3.5 d-flex align-items-center gap-3">
            <div class="avatar rounded-circle text-success" style="width: 52px; height: 52px; min-width: 52px; display: flex; align-items: center; justify-content: center; background-color: rgba(11, 107, 31, 0.08) !important;">
              <i class="fas fa-file-invoice" style="font-size: 1.35rem;"></i>
            </div>
            <div>
              <div class="text-secondary small fw-bold uppercase" style="letter-spacing: 0.5px; font-size: 0.72rem;">TOTAL PESANAN SERAGAM</div>
              <div class="h2 mb-1 mt-1 fw-bold text-dark" style="font-size: 1.75rem; font-family: var(--tblr-font-display);">
                {{ number_format($stats['total_orders']) }}
              </div>
              <div class="small text-{{ $stats['orders_growth'] >= 0 ? 'success' : 'danger' }} fw-semibold">
                <i class="fas {{ $stats['orders_growth'] >= 0 ? 'fa-arrow-up' : 'fa-arrow-down' }} me-1"></i> {{ $stats['orders_growth'] >= 0 ? '+' : '' }}{{ $stats['orders_growth'] }}% dari bulan lalu
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 2: PENDAPATAN (REVENUE) -->
      <div class="col-12 col-sm-6 col-md-3">
        <div class="card border-0 shadow-sm" style="border-radius: 16px !important;">
          <div class="card-body p-3.5 d-flex align-items-center gap-3">
            <div class="avatar rounded-circle text-success" style="width: 52px; height: 52px; min-width: 52px; display: flex; align-items: center; justify-content: center; background-color: rgba(11, 107, 31, 0.08) !important;">
              <span class="fw-bold" style="font-size: 1.1rem; font-family: var(--tblr-font-display);">Rp</span>
            </div>
            <div>
              <div class="text-secondary small fw-bold uppercase" style="letter-spacing: 0.5px; font-size: 0.72rem;">PENDAPATAN (REVENUE)</div>
              <div class="h2 mb-1 mt-1 fw-bold text-success" style="font-size: 1.5rem; font-family: var(--tblr-font-display);">
                Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}
              </div>
              <div class="small text-{{ $stats['revenue_growth'] >= 0 ? 'success' : 'danger' }} fw-semibold">
                <i class="fas {{ $stats['revenue_growth'] >= 0 ? 'fa-arrow-up' : 'fa-arrow-down' }} me-1"></i> {{ $stats['revenue_growth'] >= 0 ? '+' : '' }}{{ $stats['revenue_growth'] }}% dari bulan lalu
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 3: ITEM SERAGAM TERJUAL -->
      <div class="col-12 col-sm-6 col-md-3">
        <div class="card border-0 shadow-sm" style="border-radius: 16px !important;">
          <div class="card-body p-3.5 d-flex align-items-center gap-3">
            <div class="avatar rounded-circle text-success" style="width: 52px; height: 52px; min-width: 52px; display: flex; align-items: center; justify-content: center; background-color: rgba(11, 107, 31, 0.08) !important;">
              <i class="fas fa-box" style="font-size: 1.35rem;"></i>
            </div>
            <div>
              <div class="text-secondary small fw-bold uppercase" style="letter-spacing: 0.5px; font-size: 0.72rem;">ITEM SERAGAM TERJUAL</div>
              <div class="h2 mb-1 mt-1 fw-bold text-dark" style="font-size: 1.75rem; font-family: var(--tblr-font-display);">
                {{ number_format($stats['total_sales']) }} <span style="font-size: 1rem; font-weight: 500;" class="text-secondary">pcs</span>
              </div>
              <div class="small text-{{ $stats['sales_growth'] >= 0 ? 'success' : 'danger' }} fw-semibold">
                <i class="fas {{ $stats['sales_growth'] >= 0 ? 'fa-arrow-up' : 'fa-arrow-down' }} me-1"></i> {{ $stats['sales_growth'] >= 0 ? '+' : '' }}{{ $stats['sales_growth'] }}% dari bulan lalu
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 4: PELATIH TERDAFTAR -->
      <div class="col-12 col-sm-6 col-md-3">
        <div class="card border-0 shadow-sm" style="border-radius: 16px !important;">
          <div class="card-body p-3.5 d-flex align-items-center gap-3">
            <div class="avatar rounded-circle text-success" style="width: 52px; height: 52px; min-width: 52px; display: flex; align-items: center; justify-content: center; background-color: rgba(11, 107, 31, 0.08) !important;">
              <i class="fas fa-user-tie" style="font-size: 1.35rem;"></i>
            </div>
            <div>
              <div class="text-secondary small fw-bold uppercase" style="letter-spacing: 0.5px; font-size: 0.72rem;">PELATIH TERDAFTAR</div>
              <div class="h2 mb-1 mt-1 fw-bold text-dark" style="font-size: 1.75rem; font-family: var(--tblr-font-display);">
                {{ number_format($stats['total_suhu_pelatih']) }} <span style="font-size: 1rem; font-weight: 500;" class="text-secondary">pelatih</span>
              </div>
              <div class="small text-{{ $stats['pelatih_growth'] >= 0 ? 'success' : 'danger' }} fw-semibold">
                <i class="fas {{ $stats['pelatih_growth'] >= 0 ? 'fa-arrow-up' : 'fa-arrow-down' }} me-1"></i> {{ $stats['pelatih_growth'] >= 0 ? '+' : '' }}{{ $stats['pelatih_growth'] }}% dari bulan lalu
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Recent Tables Section (Bottom Row) -->
    <div class="row g-4">
      <!-- Table 1: Tamid Terbaru -->
      <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm" style="border-radius: 16px !important;">
          <div class="card-header border-0 bg-transparent pt-4 px-4 pb-0">
            <h3 class="card-title text-dark fw-bold" style="font-family: var(--tblr-font-display); font-size: 1rem;">TAMID TERBARU</h3>
          </div>
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-vcenter card-table text-nowrap" style="margin-bottom: 0;">
                <thead>
                  <tr style="background: #fff;">
                    <th style="padding: 0.85rem 1.5rem !important; border-bottom: 1.5px solid #f1f5f9 !important; font-size: 0.72rem; color: #64748b;">Nama Tamid</th>
                    <th style="padding: 0.85rem 1.5rem !important; border-bottom: 1.5px solid #f1f5f9 !important; font-size: 0.72rem; color: #64748b;">Lanah / Tgl Daftar</th>
                    <th style="padding: 0.85rem 1.5rem !important; border-bottom: 1.5px solid #f1f5f9 !important; font-size: 0.72rem; color: #64748b;">Orang Tua</th>
                    <th style="padding: 0.85rem 1.5rem !important; border-bottom: 1.5px solid #f1f5f9 !important; font-size: 0.72rem; color: #64748b;">Status</th>
                  </tr>
                </thead>
                <tbody>
                  @php
                    $recentTamids = \App\Models\Tamid::with('lanah')->latest()->take(3)->get();
                  @endphp
                  @forelse($recentTamids as $tamid)
                  <tr>
                    <td style="padding: 0.85rem 1.5rem !important; border-bottom: 1px solid #f8fafc !important;">
                      <div class="d-flex align-items-center gap-2">
                        @if($tamid->jenis_kelamin == 'L' || strtolower($tamid->jenis_kelamin) == 'laki-laki' || $tamid->jenis_kelamin == 'Laki-laki')
                          <span class="avatar avatar-sm rounded-circle bg-orange-lt text-orange" style="width: 32px; height: 32px; font-weight: bold; background-color: rgba(247, 108, 36, 0.08) !important; color: #F76C24 !important;">
                            <i class="fas fa-user-ninja" style="font-size: 0.85rem;"></i>
                          </span>
                        @else
                          <span class="avatar avatar-sm rounded-circle bg-blue-lt text-primary" style="width: 32px; height: 32px; font-weight: bold; background-color: rgba(32, 107, 196, 0.08) !important; color: #206bc4 !important;">
                            <i class="fas fa-user-ninja" style="font-size: 0.85rem;"></i>
                          </span>
                        @endif
                        <div>
                          <div class="fw-semibold text-dark" style="font-size: 0.85rem;">{{ $tamid->nama_lengkap }}</div>
                        </div>
                      </div>
                    </td>
                    <td style="padding: 0.85rem 1.5rem !important; border-bottom: 1px solid #f8fafc !important;">
                      <div>
                        <div class="fw-semibold text-dark" style="font-size: 0.82rem;">{{ optional($tamid->lanah)->nama_lanah }}</div>
                        <div class="text-secondary small mt-0.5" style="font-size: 0.72rem;">{{ $tamid->created_at->format('d M Y') }}</div>
                      </div>
                    </td>
                    <td style="padding: 0.85rem 1.5rem !important; border-bottom: 1px solid #f8fafc !important; font-size: 0.82rem; color: #334155;">{{ $tamid->nama_ayah ?? $tamid->nama_ibu ?? '-' }}</td>
                    <td style="padding: 0.85rem 1.5rem !important; border-bottom: 1px solid #f8fafc !important;">
                      @if($tamid->status == 'aktif')
                        <span class="badge bg-success-lt" style="font-size: 0.72rem;">Aktif</span>
                      @elseif($tamid->status == 'alumni')
                        <span class="badge bg-info-lt" style="font-size: 0.72rem;">Alumni</span>
                      @else
                        <span class="badge bg-danger-lt" style="font-size: 0.72rem;">Nonaktif</span>
                      @endif
                    </td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="4" class="text-center py-4 text-secondary small">Belum ada tamid baru.</td>
                  </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
            <div class="p-3 border-top bg-transparent text-start" style="border-top: 1px solid #f1f5f9 !important; padding-left: 1.5rem !important;">
              <a href="{{ route('tamids.index') }}" class="text-success small fw-bold text-decoration-none">
                Lihat Semua Tamid <i class="fas fa-arrow-right ms-1 small"></i>
              </a>
            </div>
          </div>
        </div>
      </div>

      <!-- Table 2: Pesanan Seragam Terbaru -->
      <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm" style="border-radius: 16px !important;">
          <div class="card-header border-0 bg-transparent pt-4 px-4 pb-0">
            <h3 class="card-title text-dark fw-bold" style="font-family: var(--tblr-font-display); font-size: 1rem;">PESANAN SERAGAM TERBARU</h3>
          </div>
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-vcenter card-table text-nowrap" style="margin-bottom: 0;">
                <thead>
                  <tr style="background: #fff;">
                    <th style="padding: 0.85rem 1.5rem !important; border-bottom: 1.5px solid #f1f5f9 !important; font-size: 0.72rem; color: #64748b;">No. Pesanan / Tanggal</th>
                    <th style="padding: 0.85rem 1.5rem !important; border-bottom: 1.5px solid #f1f5f9 !important; font-size: 0.72rem; color: #64748b;">Pelatih</th>
                    <th style="padding: 0.85rem 1.5rem !important; border-bottom: 1.5px solid #f1f5f9 !important; font-size: 0.72rem; color: #64748b;">Total</th>
                    <th style="padding: 0.85rem 1.5rem !important; border-bottom: 1.5px solid #f1f5f9 !important; font-size: 0.72rem; color: #64748b;">Status</th>
                  </tr>
                </thead>
                <tbody>
                  @php
                    $recentOrders = \App\Models\UniformOrder::with('coach')->latest()->take(3)->get();
                  @endphp
                  @forelse($recentOrders as $order)
                  <tr>
                    <td style="padding: 0.85rem 1.5rem !important; border-bottom: 1px solid #f8fafc !important;">
                      <div>
                        <div class="fw-bold text-dark" style="font-size: 0.82rem;">{{ $order->nomor_pesanan }}</div>
                        <div class="text-secondary small mt-0.5" style="font-size: 0.72rem;">{{ $order->created_at->format('d M Y') }}</div>
                      </div>
                    </td>
                    <td style="padding: 0.85rem 1.5rem !important; border-bottom: 1px solid #f8fafc !important; font-size: 0.82rem; color: #334155;">{{ optional($order->coach)->nama_lengkap ?? '-' }}</td>
                    <td style="padding: 0.85rem 1.5rem !important; border-bottom: 1px solid #f8fafc !important; font-weight: bold; color: #1e293b; font-size: 0.82rem;">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                    <td style="padding: 0.85rem 1.5rem !important; border-bottom: 1px solid #f8fafc !important;">
                      @if($order->status_pesanan == 'selesai')
                        <span class="badge bg-success-lt" style="font-size: 0.72rem;">Selesai</span>
                      @elseif($order->status_pesanan == 'diproses')
                        <span class="badge bg-info-lt" style="font-size: 0.72rem;">Diproses</span>
                      @elseif($order->status_pesanan == 'dikirim')
                        <span class="badge bg-primary-lt" style="font-size: 0.72rem;">Dikirim</span>
                      @elseif($order->status_pesanan == 'dibatalkan')
                        <span class="badge bg-danger-lt" style="font-size: 0.72rem;">Dibatalkan</span>
                      @else
                        <span class="badge bg-warning-lt" style="font-size: 0.72rem;">Menunggu</span>
                      @endif
                    </td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="4" class="text-center py-4 text-secondary small">Belum ada pesanan baru.</td>
                  </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
            <div class="p-3 border-top bg-transparent text-start" style="border-top: 1px solid #f1f5f9 !important; padding-left: 1.5rem !important;">
              <a href="{{ route('uniform-orders.index') }}" class="text-success small fw-bold text-decoration-none">
                Lihat Semua Pesanan <i class="fas fa-arrow-right ms-1 small"></i>
              </a>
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
  document.addEventListener("DOMContentLoaded", function () {
    // Trend Tamid Aktif line/area chart matching image
    window.ApexCharts && (new ApexCharts(document.getElementById('chart-trend-tamid'), {
      chart: {
        type: "area",
        fontFamily: 'inherit',
        height: 220,
        toolbar: {
          show: false
        },
        sparkline: {
          enabled: false
        },
        animations: {
          enabled: true,
          easing: 'easeinout',
          speed: 800
        },
      },
      dataLabels: {
        enabled: false,
      },
      fill: {
        type: 'gradient',
        gradient: {
          shadeIntensity: 1,
          opacityFrom: 0.35,
          opacityTo: 0.02,
          stops: [0, 100]
        }
      },
      stroke: {
        width: 3,
        lineCap: "round",
        curve: "smooth",
      },
      markers: {
        size: 5,
        colors: ["#0B6B1F"],
        strokeColors: "#fff",
        strokeWidth: 2,
        hover: {
          size: 7,
        }
      },
      series: [{
        name: "Tamid Aktif",
        data: @json($stats['trend_data'] ?? [])
      }],
      xaxis: {
        categories: @json($stats['trend_categories'] ?? []),
        labels: {
          style: {
            colors: '#64748b',
            fontSize: '11px'
          }
        },
        axisBorder: {
          show: false
        },
        axisTicks: {
          show: false
        }
      },
      yaxis: {
        min: 0,
        labels: {
          style: {
            colors: '#64748b',
            fontSize: '11px'
          }
        }
      },
      grid: {
        strokeDashArray: 4,
        borderColor: '#f1f5f9',
        padding: {
          top: 10,
          right: 10,
          bottom: 0,
          left: 10
        }
      },
      colors: ['#0B6B1F'],
      legend: {
        show: false,
      },
    })).render();

    // SK Donut Chart matching image
    window.ApexCharts && (new ApexCharts(document.getElementById('chart-sk-donut'), {
      chart: {
        type: "donut",
        fontFamily: 'inherit',
        height: 130,
        sparkline: {
          enabled: true
        },
        animations: {
          enabled: true,
          easing: 'easeinout',
          speed: 800
        },
      },
      fill: {
        opacity: 1,
      },
      series: [{{ $skAktif }}, {{ $skPending }}, {{ $skDitolak }}, {{ $skExpired }}],
      labels: ["SK Aktif", "Pending", "Ditolak", "Expired"],
      colors: ['#0B6B1F', '#FFD83D', '#ef4444', '#cbd5e1'],
      legend: {
        show: false,
      },
      plotOptions: {
        pie: {
          donut: {
            size: '75%',
            labels: {
              show: true,
              total: {
                show: true,
                label: 'Total SK',
                fontSize: '10px',
                color: '#64748b',
                formatter: function (w) {
                  return w.globals.seriesTotals.reduce((a, b) => a + b, 0)
                }
              }
            }
          }
        }
      }
    })).render();
  });
</script>
@endif
@endsection
