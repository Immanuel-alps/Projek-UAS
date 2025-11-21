@extends('layouts.app')

@section('title', 'Tambah Program Beasiswa')

@section('content')
<div class="container mt-4 mb-5">
    <div class="card shadow border-0 p-4">
        <div class="card-header bg-custom-green text-white rounded-top mb-4 p-3">
            <h1 class="card-title h4 mb-0"><i class="fas fa-plus me-2"></i> Tambah Program Beasiswa BPDPKS</h1>
        </div>
        
        <div class="card-body pt-0">
            <a href="{{ route('beasiswa.index') }}" class="btn btn-outline-secondary mb-4">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        
            @if ($errors->any())
                <div class="alert alert-danger shadow-sm">
                    <h5 class="alert-heading"><i class="fas fa-exclamation-triangle me-2"></i> Validasi Gagal:</h5>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form action="{{ route('beasiswa.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="mb-3">
                    <label for="judul" class="form-label fw-semibold">Judul Program:</label>
                    <input type="text" name="judul" id="judul" class="form-control" required value="{{ old('judul') }}">
                </div>

                <div class="mb-3">
                    <label for="deskripsi_singkat" class="form-label fw-semibold">Deskripsi Singkat (Max 500 Karakter):</label>
                    <textarea name="deskripsi_singkat" id="deskripsi_singkat" class="form-control" rows="2">{{ old('deskripsi_singkat') }}</textarea>
                </div>
                
                <div class="mb-3">
                    <label for="deskripsi_lengkap" class="form-label fw-semibold">Deskripsi Rinci/Persyaratan:</label>
                    <textarea name="deskripsi_lengkap" id="deskripsi_lengkap" class="form-control" rows="5" required>{{ old('deskripsi_lengkap') }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="tanggal_buka" class="form-label fw-semibold">Tanggal Buka:</label>
                        <input type="date" name="tanggal_buka" id="tanggal_buka" class="form-control" required value="{{ old('tanggal_buka') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="tanggal_tutup" class="form-label fw-semibold">Tanggal Tutup:</label>
                        <input type="date" name="tanggal_tutup" id="tanggal_tutup" class="form-control" required value="{{ old('tanggal_tutup') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="status" class="form-label fw-semibold">Status Program:</label>
                        <select name="status" id="status" class="form-select" required>
                            <option value="Aktif" {{ old('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="Tutup" {{ old('status') == 'Tutup' ? 'selected' : '' }}>Tutup</option>
                            <option value="Arsip" {{ old('status') == 'Arsip' ? 'selected' : '' }}>Arsip</option>
                        </select>
                    </div>
                </div>

                <hr class="my-4">

                <div class="mb-4 p-3 border rounded bg-light">
                    <label for="gambar" class="form-label fw-bold h6">Banner/Gambar Utama (Max 5MB):</label>
                    <input type="file" name="gambar" id="gambar" class="form-control" accept="image/*">
                    <div class="form-text">Gambar ini akan digunakan sebagai banner di halaman depan.</div>
                </div>

                <button type="submit" class="btn btn-success btn-lg w-100 mt-3 shadow-sm">
                    <i class="fas fa-save me-1"></i> Simpan Program Beasiswa
                </button>
            </form>
        </div>
    </div>
</div>
@endsection