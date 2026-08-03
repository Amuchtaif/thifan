@extends('layouts.app')

@section('page-title', 'Edit Pelatih')
@section('page-pretitle', 'Manajemen Pelatih')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

<style>
    .select2-container--bootstrap-5 .select2-selection {
        border-radius: 8px !important;
        padding: 0.45rem 0.75rem !important;
        border-color: #cbd5e1 !important;
        min-height: 38px !important;
    }
    .select2-container--bootstrap-5 .select2-dropdown {
        border-radius: 8px !important;
        border-color: #94a3b8 !important;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
        z-index: 99999 !important;
    }
    .select2-container--bootstrap-5 .select2-results__option {
        padding: 8px 12px !important;
        border-bottom: 1px solid #f1f5f9 !important;
        font-size: 0.9rem !important;
    }
    .select2-container--bootstrap-5 .select2-results__option--highlighted[aria-selected] {
        background-color: #f1f5f9 !important;
        color: #0f172a !important;
        font-weight: 700 !important;
    }
    .select2-container--bootstrap-5 .select2-results__option[aria-selected=true] {
        background-color: #f8fafc !important;
        font-weight: 700 !important;
        color: #0B6B1F !important;
    }
    .select2-search--dropdown .select2-search__field {
        padding-left: 2.2rem !important;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='11' cy='11' r='8'%3E%3C/circle%3E%3Cline x1='21' y1='21' x2='16.65' y2='16.65'%3E%3C/line%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: 0.75rem center;
        background-size: 1rem 1rem;
        border-radius: 6px !important;
        border-color: #cbd5e1 !important;
    }
</style>

<div class="row">
    <div class="col-12">
        <form action="{{ route('coaches.update', [$coach->id] + request()->query()) }}" method="POST" class="card">
            @csrf
            @method('PUT')
            <div class="card-header">
                <h4 class="card-title">Edit Data Pelatih</h4>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Kode Pelatih (NIATH)</label>
                        <div class="input-group">
                            <input type="text" id="kode_pelatih" name="kode_pelatih" class="form-control" value="{{ old('kode_pelatih', $coach->kode_pelatih) }}" required placeholder="Contoh: 1263226001">
                            <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modal-generate-niath">
                                <i class="fas fa-magic me-2"></i> Generate NIATH
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap', $coach->nama_lengkap) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $coach->email) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Nomor HP (Angka Saja)</label>
                        <input type="text" name="nomor_hp" class="form-control" value="{{ old('nomor_hp', $coach->nomor_hp) }}" required oninput="this.value = this.value.replace(/[^0-9]/g, '')" inputmode="numeric" pattern="[0-9]*" placeholder="Contoh: 08123456789">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir', $coach->tempat_lahir) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $coach->tanggal_lahir) }}" required style="height: 38px;">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Domisili</label>
                        <input type="text" name="domisili" class="form-control" value="{{ old('domisili', $coach->domisili) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Pendidikan Terakhir</label>
                        <input type="text" name="pendidikan_terakhir" class="form-control" value="{{ old('pendidikan_terakhir', $coach->pendidikan_terakhir) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tingkatan</label>
                        <select name="tingkatan" class="form-select @error('tingkatan') is-invalid @enderror" style="height: 38px;">
                            <option value="">-- Pilih Tingkatan --</option>
                            <option value="Fuen" {{ old('tingkatan', $coach->tingkatan) == 'Fuen' ? 'selected' : '' }}>Fuen</option>
                            <option value="Loin houkun" {{ old('tingkatan', $coach->tingkatan) == 'Loin houkun' ? 'selected' : '' }}>Loin houkun</option>
                            <option value="Kotlu" {{ old('tingkatan', $coach->tingkatan) == 'Kotlu' ? 'selected' : '' }}>Kotlu</option>
                            <option value="Tureiyt" {{ old('tingkatan', $coach->tingkatan) == 'Tureiyt' ? 'selected' : '' }}>Tureiyt</option>
                            <option value="Konlut" {{ old('tingkatan', $coach->tingkatan) == 'Konlut' ? 'selected' : '' }}>Konlut</option>
                            <option value="Fuenloin" {{ old('tingkatan', $coach->tingkatan) == 'Fuenloin' ? 'selected' : '' }}>Fuenloin</option>
                            <option value="Tawgi kotlu" {{ old('tingkatan', $coach->tingkatan) == 'Tawgi kotlu' ? 'selected' : '' }}>Tawgi kotlu</option>
                            <option value="Fun tureiyt" {{ old('tingkatan', $coach->tingkatan) == 'Fun tureiyt' ? 'selected' : '' }}>Fun tureiyt</option>
                            <option value="Konlut fuen konlut" {{ old('tingkatan', $coach->tingkatan) == 'Konlut fuen konlut' ? 'selected' : '' }}>Konlut fuen konlut</option>
                            <option value="Fun fuen fun" {{ old('tingkatan', $coach->tingkatan) == 'Fun fuen fun' ? 'selected' : '' }}>Fun fuen fun</option>
                            <option value="Tughi onlu tughi" {{ old('tingkatan', $coach->tingkatan) == 'Tughi onlu tughi' ? 'selected' : '' }}>Tughi onlu tughi</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Status</label>
                        <select name="status" class="form-select" required style="height: 38px;">
                            <option value="aktif" {{ old('status', $coach->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="nonaktif" {{ old('status', $coach->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label required">Alamat Lengkap</label>
                        <textarea name="alamat" class="form-control" rows="3" required>{{ old('alamat', $coach->alamat) }}</textarea>
                    </div>
                </div>
            </div>
            <div class="card-footer text-end">
                <div class="d-flex">
                    <a href="{{ route('coaches.index', request()->query()) }}" class="btn btn-link">Batal</a>
                    <button type="submit" class="btn btn-primary ms-auto">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Generate NIATH -->
<div class="modal modal-blur fade" id="modal-generate-niath" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-magic me-2 text-primary"></i> Generator NIATH Otomatis</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="niath-alert-container"></div>
                <div class="mb-3">
                    <label class="form-label required">Jenis Anggota</label>
                    <select id="niath_jenis_anggota" class="form-select" style="height: 38px;">
                        <option value="01" {{ str_starts_with(str_replace(' ', '', $coach->kode_pelatih), '1') ? 'selected' : '' }}>Pengurus (01)</option>
                        <option value="02" {{ !str_starts_with(str_replace(' ', '', $coach->kode_pelatih), '1') ? 'selected' : '' }}>Pelatih (02)</option>
                    </select>
                    <small class="form-hint text-muted" id="niath-range-hint">Pelatih: Nomor urut otomatis dimulai dari 021 ke atas.</small>
                </div>
                <div class="mb-3">
                    <label class="form-label required">Provinsi</label>
                    <select id="niath_provinsi" class="form-select" style="width: 100%;">
                        <option value="">-- Pilih Provinsi --</option>
                        @foreach(\App\Services\NiathService::getProvinces() as $prov)
                            <option value="{{ $prov['code'] }}">{{ $prov['code'] }} - {{ $prov['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label required">Tahun Lahir (2 Digit)</label>
                        <input type="text" id="niath_tahun_lahir" class="form-control" maxlength="2" placeholder="Contoh: 98">
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label required">Tahun Masuk (2 Digit)</label>
                        <input type="text" id="niath_tahun_masuk" class="form-control" maxlength="2" value="{{ substr(date('Y'), -2) }}" placeholder="Contoh: 26">
                    </div>
                </div>
                <div class="mb-3 p-3 bg-light rounded-3 text-center d-none" id="niath-result-box">
                    <span class="text-secondary small d-block mb-1">NIATH DI-GENERATE:</span>
                    <strong class="fs-2 text-success tracking-wide" id="niath-result-code"></strong>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between align-items-center">
                <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Batal</button>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-primary" id="btn-do-generate-niath">
                        <span class="spinner-border spinner-border-sm me-2 d-none" id="niath-spinner" role="status" aria-hidden="true"></span>
                        <i class="fas fa-cog me-2" id="niath-cog-icon"></i> Generate NIATH
                    </button>
                    <button type="button" class="btn btn-success d-none" id="btn-apply-niath" data-bs-dismiss="modal">
                        <i class="fas fa-check me-2"></i> Terapkan
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Select2 on modal show
        $('#modal-generate-niath').on('shown.bs.modal', function () {
            $('#niath_provinsi').select2({
                theme: 'bootstrap-5',
                dropdownParent: $('#modal-generate-niath'),
                placeholder: '-- Pilih Provinsi --',
                width: '100%'
            });
        });

        const tanggalLahirInput = document.querySelector('input[name="tanggal_lahir"]');
        const niathTahunLahir = document.getElementById('niath_tahun_lahir');
        const niathTahunMasuk = document.getElementById('niath_tahun_masuk');
        const niathJenisAnggota = document.getElementById('niath_jenis_anggota');
        const niathRangeHint = document.getElementById('niath-range-hint');

        // Extract birth year when date of birth changes
        if (tanggalLahirInput) {
            tanggalLahirInput.addEventListener('change', function() {
                if (this.value) {
                    const year = new Date(this.value).getFullYear();
                    niathTahunLahir.value = year.toString().slice(-2);
                }
            });
            if (tanggalLahirInput.value) {
                const year = new Date(tanggalLahirInput.value).getFullYear();
                niathTahunLahir.value = year.toString().slice(-2);
            }
        }

        // Hint change based on jenis anggota
        function updateRangeHint(val) {
            if (val === '01') {
                niathRangeHint.textContent = 'Khusus Pengurus: Nomor urut dibatasi dari 001 s.d. 020.';
                niathRangeHint.className = 'form-hint text-warning';
            } else {
                niathRangeHint.textContent = 'Pelatih: Nomor urut otomatis dimulai dari 021 ke atas.';
                niathRangeHint.className = 'form-hint text-muted';
            }
        }
        
        niathJenisAnggota.addEventListener('change', function() {
            updateRangeHint(this.value);
        });
        updateRangeHint(niathJenisAnggota.value);

        // Generate and Apply button handlers
        const btnDoGenerate = document.getElementById('btn-do-generate-niath');
        const btnApplyNiath = document.getElementById('btn-apply-niath');
        const niathSpinner = document.getElementById('niath-spinner');
        const niathCogIcon = document.getElementById('niath-cog-icon');
        const niathResultBox = document.getElementById('niath-result-box');
        const niathResultCode = document.getElementById('niath-result-code');
        const alertContainer = document.getElementById('niath-alert-container');
        const inputKodePelatih = document.getElementById('kode_pelatih');

        let currentGeneratedNiath = null;

        btnDoGenerate.addEventListener('click', function() {
            const jenis = niathJenisAnggota.value;
            const prov = $('#niath_provinsi').val();
            const lahir = niathTahunLahir.value;
            const masuk = niathTahunMasuk.value;

            alertContainer.innerHTML = '';
            niathResultBox.classList.add('d-none');
            btnApplyNiath.classList.add('d-none');
            currentGeneratedNiath = null;

            if (!prov || !lahir || !masuk) {
                alertContainer.innerHTML = `
                    <div class="alert alert-danger rounded-3 border-0 py-2 px-3 mb-3">
                        <i class="fas fa-exclamation-circle me-2"></i> Mohon lengkapi semua field.
                    </div>
                `;
                return;
            }

            niathSpinner.classList.remove('d-none');
            niathCogIcon.classList.add('d-none');
            btnDoGenerate.disabled = true;

            fetch("{{ route('coaches.generate-niath') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    jenis_anggota: jenis,
                    kode_prov: prov,
                    tanggal_lahir: lahir,
                    tahun_masuk: masuk
                })
            })
            .then(response => response.json().then(data => ({ status: response.status, body: data })))
            .then(res => {
                niathSpinner.classList.add('d-none');
                niathCogIcon.classList.remove('d-none');
                btnDoGenerate.disabled = false;

                if (res.status === 200 && res.body.success) {
                    currentGeneratedNiath = res.body.niath;
                    niathResultCode.textContent = currentGeneratedNiath;
                    niathResultBox.classList.remove('d-none');
                    btnApplyNiath.classList.remove('d-none');
                } else {
                    const errMsg = res.body.message || 'Terjadi kesalahan saat meng-generate NIATH.';
                    alertContainer.innerHTML = `
                        <div class="alert alert-danger rounded-3 border-0 py-2 px-3 mb-3">
                            <i class="fas fa-exclamation-circle me-2"></i> ${errMsg}
                        </div>
                    `;
                }
            })
            .catch(error => {
                niathSpinner.classList.add('d-none');
                niathCogIcon.classList.remove('d-none');
                btnDoGenerate.disabled = false;
                console.error(error);
                alertContainer.innerHTML = `
                    <div class="alert alert-danger rounded-3 border-0 py-2 px-3 mb-3">
                        <i class="fas fa-exclamation-circle me-2"></i> Koneksi bermasalah atau terjadi error sistem.
                    </div>
                `;
            });
        });

        btnApplyNiath.addEventListener('click', function() {
            if (currentGeneratedNiath && inputKodePelatih) {
                inputKodePelatih.value = currentGeneratedNiath;
            }
        });
    });
</script>
@endsection
@endsection
