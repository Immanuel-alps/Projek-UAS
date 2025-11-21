@extends('layouts.app')

@section('title', 'Tambah Penelitian Baru')

@section('content')
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 fw-bold">Tambah Penelitian Baru</h1>
        <a href="{{ route('penelitian.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card shadow border-0">
        <div class="card-body p-4">
            <form action="{{ route('penelitian.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="judul" class="form-label">Judul Penelitian <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('judul') is-invalid @enderror" id="judul" name="judul" value="{{ old('judul') }}" required>
                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="bidang" class="form-label">Bidang Studi/Riset <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('bidang') is-invalid @enderror" id="bidang" name="bidang" value="{{ old('bidang') }}" required>
                    @error('bidang')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="tanggal_publikasi" class="form-label">Tanggal Publikasi <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('tanggal_publikasi') is-invalid @enderror" id="tanggal_publikasi" name="tanggal_publikasi" value="{{ old('tanggal_publikasi') }}" required>
                    @error('tanggal_publikasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="deskripsi_singkat" class="form-label">Deskripsi Singkat (Ringkasan)</label>
                    <textarea class="form-control @error('deskripsi_singkat') is-invalid @enderror" id="deskripsi_singkat" name="deskripsi_singkat" rows="3">{{ old('deskripsi_singkat') }}</textarea>
                    @error('deskripsi_singkat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label for="deskripsi_lengkap" class="form-label">Deskripsi Lengkap <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('deskripsi_lengkap') is-invalid @enderror" id="deskripsi_lengkap" name="deskripsi_lengkap" rows="5" required>{{ old('deskripsi_lengkap') }}</textarea>
                    @error('deskripsi_lengkap')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="file_pdf" class="form-label">Upload File PDF (Maks 10MB)</label>
                    <input type="file" class="form-control @error('file_pdf') is-invalid @enderror" id="file_pdf" name="file_pdf" accept="application/pdf">
                    <div class="form-text">File PDF akan digunakan sebagai sumber utama penelitian.</div>
                    @error('file_pdf')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-custom w-100 py-2">Simpan Penelitian</button>
            </form>
        </div>
    </div>
</div>
@endsection