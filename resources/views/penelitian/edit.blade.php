@extends('layouts.app')

@section('title', 'Edit Penelitian')

@section('content')
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 fw-bold">Edit Penelitian: {{ $penelitian->judul }}</h1>
        <a href="{{ route('penelitian.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card shadow border-0">
        <div class="card-body p-4">
            <form action="{{ route('penelitian.update', $penelitian->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="judul" class="form-label">Judul Penelitian <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('judul') is-invalid @enderror" id="judul" name="judul" value="{{ old('judul', $penelitian->judul) }}" required>
                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="bidang" class="form-label">Bidang Studi/Riset <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('bidang') is-invalid @enderror" id="bidang" name="bidang" value="{{ old('bidang', $penelitian->bidang) }}" required>
                    @error('bidang')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="tanggal_publikasi" class="form-label">Tanggal Publikasi <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('tanggal_publikasi') is-invalid @enderror" id="tanggal_publikasi" name="tanggal_publikasi" value="{{ old('tanggal_publikasi', $penelitian->tanggal_publikasi ? \Carbon\Carbon::parse($penelitian->tanggal_publikasi)->format('Y-m-d') : '') }}" required>
                    @error('tanggal_publikasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="deskripsi_singkat" class="form-label">Deskripsi Singkat (Ringkasan)</label>
                    <textarea class="form-control @error('deskripsi_singkat') is-invalid @enderror" id="deskripsi_singkat" name="deskripsi_singkat" rows="3">{{ old('deskripsi_singkat', $penelitian->deskripsi_singkat) }}</textarea>
                    @error('deskripsi_singkat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label for="deskripsi_lengkap" class="form-label">Deskripsi Lengkap <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('deskripsi_lengkap') is-invalid @enderror" id="deskripsi_lengkap" name="deskripsi_lengkap" rows="5" required>{{ old('deskripsi_lengkap', $penelitian->deskripsi_lengkap) }}</textarea>
                    @error('deskripsi_lengkap')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="file_pdf" class="form-label">Ganti File PDF (Kosongkan jika tidak diubah)</label>
                    <input type="file" class="form-control @error('file_pdf') is-invalid @enderror" id="file_pdf" name="file_pdf" accept="application/pdf">
                    @if($penelitian->file_pdf)
                        <div class="mt-2">
                            <span class="text-muted small">File saat ini: <a href="{{ Storage::url('penelitian_files/' . $penelitian->file_pdf) }}" target="_blank">{{ $penelitian->file_pdf }}</a></span>
                        </div>
                    @endif
                    @error('file_pdf')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-custom w-100 py-2">Perbarui Penelitian</button>
            </form>
        </div>
    </div>
</div>
@endsection