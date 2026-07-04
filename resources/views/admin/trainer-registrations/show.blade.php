@extends('layouts.app')

@section('page-title', 'Detail Pendaftaran Pelatih')
@section('page-pretitle', 'Verifikasi')

@section('content')
<div class="row">
    <div class="col-md-5 mb-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Detail Pendaftaran: {{ $trainerRegistration->nama_lengkap }}</h3>
            </div>
            <div class="card-body">
                <div class="table-responsive mb-3" style="border: 1px solid #e2e8f0; border-radius: 8px;">
                    <table class="table table-bordered mb-0">
                        <tr><th class="w-33 bg-light text-secondary" style="padding: 0.65rem 0.85rem !important;">Nama Lengkap</th><td style="padding: 0.65rem 0.85rem !important;">{{ $trainerRegistration->nama_lengkap }}</td></tr>
                        <tr><th class="bg-light text-secondary" style="padding: 0.65rem 0.85rem !important;">NIAT / NIK</th><td style="padding: 0.65rem 0.85rem !important;">{{ $trainerRegistration->niat_nik }}</td></tr>
                        <tr><th class="bg-light text-secondary" style="padding: 0.65rem 0.85rem !important;">Tempat Lahir</th><td style="padding: 0.65rem 0.85rem !important;">{{ $trainerRegistration->tempat_lahir }}</td></tr>
                        <tr><th class="bg-light text-secondary" style="padding: 0.65rem 0.85rem !important;">Tanggal Lahir</th><td style="padding: 0.65rem 0.85rem !important;">{{ $trainerRegistration->tanggal_lahir }}</td></tr>
                        <tr><th class="bg-light text-secondary" style="padding: 0.65rem 0.85rem !important;">Domisili</th><td style="padding: 0.65rem 0.85rem !important;">{{ $trainerRegistration->domisili }}</td></tr>
                        <tr><th class="bg-light text-secondary" style="padding: 0.65rem 0.85rem !important;">Alamat Lengkap</th><td style="padding: 0.65rem 0.85rem !important;">{{ $trainerRegistration->alamat_lengkap }}</td></tr>
                        <tr><th class="bg-light text-secondary" style="padding: 0.65rem 0.85rem !important;">Tahun Latihan</th><td style="padding: 0.65rem 0.85rem !important;">{{ $trainerRegistration->tahun_latihan }}</td></tr>
                        <tr><th class="bg-light text-secondary" style="padding: 0.65rem 0.85rem !important;">Tingkatan</th><td style="padding: 0.65rem 0.85rem !important;">{{ $trainerRegistration->tingkatan }}</td></tr>
                        <tr>
                            <th class="bg-light text-secondary" style="padding: 0.65rem 0.85rem !important;">Lanah Melatih</th>
                            <td style="padding: 0.65rem 0.85rem !important;">
                                @php $lanahs = json_decode($trainerRegistration->lanah, true); @endphp
                                @if(is_array($lanahs))
                                    @foreach($lanahs as $l)
                                        <span class="badge bg-success-lt m-1">{{ $l }}</span>
                                    @endforeach
                                @else
                                    {{ $trainerRegistration->lanah }}
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th class="bg-light text-secondary" style="padding: 0.65rem 0.85rem !important;">Status</th>
                            <td style="padding: 0.65rem 0.85rem !important;">
                                @if($trainerRegistration->status == 'pending')
                                    <span class="badge bg-warning">Pending Review</span>
                                @elseif($trainerRegistration->status == 'approved')
                                    <span class="badge bg-success text-white">Disetujui</span>
                                @else
                                    <span class="badge bg-danger text-white">Ditolak</span>
                                @endif
                            </td>
                        </tr>
                        @if($sk && $sk->status == 'ditolak' && $sk->catatan_penolakan)
                        <tr>
                            <th class="bg-light text-danger" style="padding: 0.65rem 0.85rem !important;">Alasan Penolakan</th>
                            <td class="text-danger fw-bold" style="padding: 0.65rem 0.85rem !important;">{{ $sk->catatan_penolakan }}</td>
                        </tr>
                        @endif
                    </table>
                </div>

                @if($trainerRegistration->status == 'pending')
                <hr>
                <div class="d-flex flex-column gap-2 mt-3">
                    <form action="{{ route('trainer-registrations.approve', $trainerRegistration->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success w-100">Setujui Pendaftaran & Terbitkan SK</button>
                    </form>
                    
                    <form action="{{ route('trainer-registrations.reject', $trainerRegistration->id) }}" method="POST" class="border-top pt-3 mt-2">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label text-danger">Alasan Penolakan (Wajib)</label>
                            <textarea name="catatan_penolakan" class="form-control @error('catatan_penolakan') is-invalid @enderror" placeholder="Masukkan alasan penolakan..." required>{{ old('catatan_penolakan') }}</textarea>
                            @error('catatan_penolakan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-danger w-100">Tolak Pendaftaran</button>
                    </form>
                </div>
                @endif
            </div>
            <div class="card-footer">
                <a href="{{ route('trainer-registrations.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
    <div class="col-md-7">
        @if($sk)
            <h4 class="mb-3 fw-bold text-dark">Pratinjau Draf SK (Preview SK)</h4>
            @include('sks.preview_card')
        @else
            <div class="alert alert-info">Draf SK belum dibuat untuk pendaftaran ini.</div>
        @endif
    </div>
</div>
@endsection
