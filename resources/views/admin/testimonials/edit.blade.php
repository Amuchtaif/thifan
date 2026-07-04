@extends('layouts.app')

@section('page-title', 'Edit Testimonial')
@section('page-pretitle', 'Pengaturan Landing Page')

@section('content')
<div class="row row-cards">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Edit Testimoni</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('testimonials.update', $testimonial->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control" value="{{ $testimonial->nama }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jabatan</label>
                        <input type="text" name="jabatan" class="form-control" value="{{ $testimonial->jabatan }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Foto (Biarkan kosong jika tidak ingin mengubah)</label>
                        <input type="file" name="foto" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Isi Testimoni</label>
                        <textarea name="isi" class="form-control" required>{{ $testimonial->isi }}</textarea>
                    </div>
                    <div class="form-footer">
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
