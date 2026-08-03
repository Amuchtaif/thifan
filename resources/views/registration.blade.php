@extends('layouts.auth')

@section('styles')
<style>
    .auth-container {
        max-width: 840px !important;
    }
    
    .section-title-divider {
        position: relative;
        text-align: center;
        margin: 2rem 0 1.5rem;
    }
    
    .section-title-divider::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 0;
        right: 0;
        height: 1px;
        background: #E5E7EB;
        z-index: 1;
    }
    
    .section-title-divider span {
        position: relative;
        background: rgba(255, 255, 255, 0.98);
        padding: 0 1rem;
        z-index: 2;
        font-weight: 700;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--primary);
    }
    
    .form-group-card {
        background: rgba(249, 250, 251, 0.5);
        border: 1px solid #F3F4F6;
        border-radius: 16px;
        padding: 1.5rem;
    }
    
    @media (max-width: 576px) {
        .form-group-card {
            padding: 1rem 0.75rem !important;
            border-radius: 12px !important;
        }
        .btn-auth-primary {
            width: 100% !important;
            min-width: unset !important;
            padding: 0.85rem 1rem !important;
            font-size: 1rem !important;
        }
        .section-title-divider {
            margin: 1.5rem 0 1rem !important;
        }
        .section-title-divider span {
            font-size: 0.75rem !important;
            padding: 0 0.5rem !important;
    }
</style>
<link href="https://cdn.jsdelivr.net/npm/air-datepicker@3.3.5/air-datepicker.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<style>
    /* Customize Air Datepicker to match Thifan Green Theme */
    .air-datepicker {
        border-radius: 16px !important;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05) !important;
        border: 1px solid rgba(0, 0, 0, 0.05) !important;
        font-family: var(--font-body);
    }
    .air-datepicker-cell.-selected-, 
    .air-datepicker-cell.-selected-.-current- {
        background: var(--primary) !important;
        color: white !important;
    }
    .air-datepicker-cell.-current- {
        color: var(--primary) !important;
        font-weight: bold;
    }
    .air-datepicker-cell.-selected-.-focus- {
        background: var(--primary-light) !important;
    }
    .air-datepicker-cell.-focus- {
        background: rgba(11, 107, 31, 0.1) !important;
    }
    .air-datepicker-nav--title i {
        color: var(--primary) !important;
    }
    .air-datepicker-button {
        color: var(--primary) !important;
    }
    .air-datepicker-button:hover {
        background: rgba(11, 107, 31, 0.05) !important;
    }

    /* Select2 Bootstrap 5 Theme Override for Thifan Green */
    .select2-container--bootstrap-5 .select2-selection {
        border-radius: 12px !important;
        border: 1.5px solid #E5E7EB !important;
        padding: 0.6rem 0.85rem !important;
        font-size: 0.95rem !important;
        min-height: 48px !important;
        display: flex !important;
        align-items: center !important;
    }
    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
        color: var(--dark) !important;
        padding-left: 0 !important;
    }
    .select2-container--bootstrap-5.select2-container--focus .select2-selection,
    .select2-container--bootstrap-5.select2-container--open .select2-selection {
        border-color: var(--primary) !important;
        box-shadow: 0 0 0 4px rgba(11, 107, 31, 0.15) !important;
    }
    .select2-dropdown {
        border-radius: 12px !important;
        border: 1px solid #E5E7EB !important;
        box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1) !important;
        overflow: hidden !important;
    }
    .select2-results__option--highlighted[aria-selected] {
        background-color: var(--primary) !important;
    }
</style>
@endsection

@section('content')
<div class="auth-card">
    <div class="text-center mb-4">
        <div class="auth-logo">
            <img src="{{ asset('logo-thifan.png') }}" alt="Thifan Po Khan">
        </div>
        <h2 class="auth-title">Pendaftaran Pelatih Baru</h2>
        <p class="auth-subtitle">Silakan isi formulir pendaftaran di bawah ini secara lengkap untuk bergabung dalam persaudaraan pelatih resmi.</p>
    </div>

    <form action="{{ route('register.store') }}" method="POST" id="registrationForm">
        @csrf

        @if ($errors->any())
            <div class="alert alert-danger mb-4 rounded-3 border-0 shadow-sm">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9" /><line x1="12" y1="8" x2="12" y2="12" /><line x1="12" y1="16" x2="12.01" y2="16" /></svg>
                    <h4 class="alert-title mb-0">Mohon periksa kembali input Anda:</h4>
                </div>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="section-title-divider">
            <span>Data Diri Pelatih</span>
        </div>

        <div class="form-group-card mb-4">
            <div class="row g-3">
                <!-- Nama Lengkap -->
                <div class="col-md-6">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama_lengkap" class="form-control @error('nama_lengkap') is-invalid @enderror" value="{{ old('nama_lengkap') }}" placeholder="Masukkan nama lengkap" required>
                    @error('nama_lengkap')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Provinsi -->
                <div class="col-md-6">
                    <label class="form-label">Provinsi <span class="text-danger">*</span></label>
                    <select name="provinsi_code" id="provinsi_code" class="form-select @error('provinsi_code') is-invalid @enderror" required>
                        <option value="">-- Pilih Provinsi --</option>
                        @foreach($provinces as $prov)
                            <option value="{{ $prov['code'] }}" {{ old('provinsi_code') == $prov['code'] ? 'selected' : '' }}>{{ $prov['name'] }} ({{ $prov['code'] }})</option>
                        @endforeach
                    </select>
                    @error('provinsi_code')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- NIATH -->
                <div class="col-md-6">
                    <label class="form-label">NIATH <span class="text-danger">*</span></label>
                    <input type="text" name="niat_nik" id="niat_nik" class="form-control @error('niat_nik') is-invalid @enderror" value="{{ old('niat_nik') }}" placeholder="Akan digenerate otomatis..." readonly required>
                    @error('niat_nik')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Tempat Lahir -->
                <div class="col-md-6">
                    <label class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                    <input type="text" name="tempat_lahir" class="form-control @error('tempat_lahir') is-invalid @enderror" value="{{ old('tempat_lahir') }}" placeholder="Tempat lahir" required>
                    @error('tempat_lahir')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Tanggal Lahir -->
                <div class="col-md-6">
                    <label class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                    <input type="text" name="tanggal_lahir" id="tanggal_lahir" class="form-control @error('tanggal_lahir') is-invalid @enderror" value="{{ old('tanggal_lahir') }}" placeholder="Pilih Tanggal Lahir" required autocomplete="off">
                    @error('tanggal_lahir')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Domisili -->
                <div class="col-md-12">
                    <label class="form-label">Domisili (Kabupaten / Kota Saat Ini) <span class="text-danger">*</span></label>
                    <input type="text" name="domisili" class="form-control @error('domisili') is-invalid @enderror" value="{{ old('domisili') }}" placeholder="Contoh: Depok, Sleman, Pekanbaru" required>
                    @error('domisili')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Alamat Lengkap -->
                <div class="col-12">
                    <label class="form-label">Alamat Lengkap Sesuai KTP <span class="text-danger">*</span></label>
                    <textarea name="alamat_lengkap" class="form-control @error('alamat_lengkap') is-invalid @enderror" rows="3" placeholder="Masukkan alamat lengkap rumah Anda" required>{{ old('alamat_lengkap') }}</textarea>
                    @error('alamat_lengkap')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Email Address -->
                <div class="col-md-6">
                    <label class="form-label">Alamat Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="Contoh: pelatih@thifan.com" required>
                    @error('email')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- WhatsApp / No. HP -->
                <div class="col-md-6">
                    <label class="form-label">Nomor WhatsApp <span class="text-danger">*</span></label>
                    <input type="text" name="whatsapp" class="form-control @error('whatsapp') is-invalid @enderror" value="{{ old('whatsapp') }}" placeholder="Contoh: 08123456789" required>
                    @error('whatsapp')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Password -->
                <div class="col-12">
                    <label class="form-label">Kata Sandi untuk Login <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan minimal 8 karakter" required>
                    @error('password')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="section-title-divider">
            <span>Kualifikasi & Tempat Melatih</span>
        </div>

        <div class="form-group-card mb-4">
            <div class="row g-3">
                <!-- Tahun Latihan -->
                <div class="col-md-6">
                    <label class="form-label">Tahun Mulai Latihan <span class="text-danger">*</span></label>
                    <input type="text" name="tahun_latihan" id="tahun_latihan" class="form-control @error('tahun_latihan') is-invalid @enderror" value="{{ old('tahun_latihan') }}" placeholder="Pilih Tahun" required autocomplete="off">
                    @error('tahun_latihan')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Tingkatan -->
                <div class="col-md-6">
                    <label class="form-label">Tingkatan Sabuk/Gelar <span class="text-danger">*</span></label>
                    <select name="tingkatan" class="form-select @error('tingkatan') is-invalid @enderror" required>
                        <option value="">-- Pilih Tingkatan --</option>
                        <option value="Fuen" {{ old('tingkatan') == 'Fuen' ? 'selected' : '' }}>Fuen</option>
                        <option value="Loin houkun" {{ old('tingkatan') == 'Loin houkun' ? 'selected' : '' }}>Loin houkun</option>
                        <option value="Kotlu" {{ old('tingkatan') == 'Kotlu' ? 'selected' : '' }}>Kotlu</option>
                        <option value="Tureiyt" {{ old('tingkatan') == 'Tureiyt' ? 'selected' : '' }}>Tureiyt</option>
                        <option value="Konlut" {{ old('tingkatan') == 'Konlut' ? 'selected' : '' }}>Konlut</option>
                        <option value="Fuenloin" {{ old('tingkatan') == 'Fuenloin' ? 'selected' : '' }}>Fuenloin</option>
                        <option value="Tawgi kotlu" {{ old('tingkatan') == 'Tawgi kotlu' ? 'selected' : '' }}>Tawgi kotlu</option>
                        <option value="Fun tureiyt" {{ old('tingkatan') == 'Fun tureiyt' ? 'selected' : '' }}>Fun tureiyt</option>
                        <option value="Loin houkun" {{ old('tingkatan') == 'Loin houkun' ? 'selected' : '' }}>Loin houkun</option>
                        <option value="Konlut fuen konlut" {{ old('tingkatan') == 'Konlut fuen konlut' ? 'selected' : '' }}>Konlut fuen konlut</option>
                        <option value="Fun fuen fun" {{ old('tingkatan') == 'Fun fuen fun' ? 'selected' : '' }}>Fun fuen fun</option>
                        <option value="Tughi onlu tughi" {{ old('tingkatan') == 'Tughi onlu tughi' ? 'selected' : '' }}>Tughi onlu tughi</option>
                    </select>
                    @error('tingkatan')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Lanah (Multi-Tag Input) -->
                <div class="col-12">
                    <label class="form-label">Lanah Tempat Melatih (Input minimal 1) <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="text" id="lanah-input" class="form-control" placeholder="Tulis nama Lanah lalu tekan Enter atau klik tambah...">
                        <button class="btn btn-primary px-4" type="button" id="btn-add-lanah" style="background: var(--primary); border-color: var(--primary);">Tambah</button>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mt-3" id="lanah-tags-container"></div>
                    <input type="hidden" name="lanah" id="lanah-hidden-input">
                    @error('lanah')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <button type="submit" class="btn-auth-primary btn-lg px-5 py-3" style="width: auto; min-width: 250px;">
                Kirim Pendaftaran Pelatih
            </button>
        </div>
    </form>

    <div class="mt-5 pt-3 border-top text-center">
        <a href="{{ url('/') }}" class="text-secondary text-decoration-none small d-inline-flex align-items-center gap-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-xs" width="24" height="24" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="5" y1="12" x2="19" y2="12" /><line x1="5" y1="12" x2="11" y2="18" /><line x1="5" y1="12" x2="11" y2="6" /></svg>
            Kembali ke Beranda
        </a>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/air-datepicker@3.3.5/air-datepicker.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Initialize Select2 Searchable Dropdown for Provinsi
        if (typeof $ !== 'undefined' && $.fn.select2) {
            $('#provinsi_code').select2({
                theme: 'bootstrap-5',
                placeholder: '-- Pilih Provinsi --',
                allowClear: true,
                width: '100%'
            }).on('change', function() {
                triggerGenerateNiath();
            });
        }

        const localeId = {
            days: ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'],
            daysShort: ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'],
            daysMin: ['Mi', 'Se', 'Se', 'Ra', 'Ka', 'Ju', 'Sa'],
            months: ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'],
            monthsShort: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            today: 'Hari Ini',
            clear: 'Bersihkan',
            dateFormat: 'yyyy-MM-dd',
            timeFormat: 'HH:mm',
            firstDay: 1
        };

        const provinsiSelect = document.getElementById('provinsi_code');
        const tanggalLahirInput = document.getElementById('tanggal_lahir');
        const niatNikInput = document.getElementById('niat_nik');

        function triggerGenerateNiath() {
            const provCode = provinsiSelect.value;
            const tglLahir = tanggalLahirInput.value;

            if (provCode && tglLahir) {
                niatNikInput.placeholder = "Sedang generate...";
                
                fetch('{{ route("register.generate-niath") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        kode_prov: provCode,
                        tanggal_lahir: tglLahir
                    })
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Gagal memproses request');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        niatNikInput.value = data.niat;
                    } else {
                        niatNikInput.value = '';
                        niatNikInput.placeholder = "Gagal generate NIATH";
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    niatNikInput.value = '';
                    niatNikInput.placeholder = "Gagal generate NIATH";
                });
            } else {
                niatNikInput.value = '';
                niatNikInput.placeholder = "Akan digenerate otomatis...";
            }
        }

        provinsiSelect.addEventListener('change', triggerGenerateNiath);

        // Initialize Premium Date Picker for Tanggal Lahir
        new AirDatepicker('#tanggal_lahir', {
            locale: localeId,
            autoClose: true,
            dateFormat: 'yyyy-MM-dd',
            maxDate: new Date(),
            view: 'days',
            minView: 'days',
            onSelect({date, formattedDate, datepicker}) {
                setTimeout(triggerGenerateNiath, 100);
            }
        });

        // Initialize Premium Year Picker for Tahun Latihan
        new AirDatepicker('#tahun_latihan', {
            locale: localeId,
            autoClose: true,
            dateFormat: 'yyyy',
            view: 'years',
            minView: 'years',
            maxDate: new Date()
        });

        // If validation failed, re-trigger generation if inputs are set
        if (provinsiSelect.value && tanggalLahirInput.value) {
            triggerGenerateNiath();
        }
        const lanahInput = document.getElementById('lanah-input');
        const btnAddLanah = document.getElementById('btn-add-lanah');
        const tagsContainer = document.getElementById('lanah-tags-container');
        const hiddenInput = document.getElementById('lanah-hidden-input');

        let lanahs = [];

        function updateTags() {
            tagsContainer.innerHTML = '';
            lanahs.forEach((lanah, index) => {
                const tag = document.createElement('span');
                tag.className = 'badge bg-success text-white p-2 d-flex align-items-center gap-2 rounded-3';
                tag.style.fontSize = '0.9rem';
                tag.style.background = 'var(--primary) !important';
                tag.innerHTML = `${lanah} <span style="cursor:pointer; font-weight:bold;" onclick="removeLanah(${index})">&times;</span>`;
                tagsContainer.appendChild(tag);
            });
            hiddenInput.value = JSON.stringify(lanahs);
        }

        window.removeLanah = function(index) {
            lanahs.splice(index, 1);
            updateTags();
        }

        function addLanah() {
            const val = lanahInput.value.trim();
            if (val && !lanahs.includes(val)) {
                lanahs.push(val);
                updateTags();
                lanahInput.value = '';
            }
        }

        btnAddLanah.addEventListener('click', addLanah);
        lanahInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                addLanah();
            }
        });

        // Form Submit Handler
        const form = document.getElementById('registrationForm');
        form.addEventListener('submit', function(e) {
            // Auto add current input text if they typed something but forgot to click add
            const val = lanahInput.value.trim();
            if (val && !lanahs.includes(val)) {
                lanahs.push(val);
                updateTags();
                lanahInput.value = '';
            }

            if (lanahs.length === 0) {
                e.preventDefault();
                alert('Minimal wajib mengisi 1 Lanah tempat melatih.');
                lanahInput.focus();
                return false;
            }
        });
        
        // Populate existing tags if any (from validation redirect)
        const oldLanahs = {!! json_encode(old('lanah') ? json_decode(old('lanah')) : []) !!};
        if (oldLanahs && oldLanahs.length > 0) {
            lanahs = oldLanahs;
            updateTags();
        }
    });
</script>
@endsection
