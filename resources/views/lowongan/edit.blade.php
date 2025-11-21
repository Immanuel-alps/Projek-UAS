@extends('layouts.app')

@section('title', 'Edit Lowongan Kerja')

@section('content')
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 fw-bold">Edit Lowongan Kerja: {{ $lowongan->judul }}</h1>
        <a href="{{ route('lowongan.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card shadow border-0">
        <div class="card-body p-4">
            <form action="{{ route('lowongan.update', $lowongan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="judul" class="form-label">Judul Lowongan <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('judul') is-invalid @enderror" id="judul" name="judul" value="{{ old('judul', $lowongan->judul) }}" required>
                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="perusahaan" class="form-label">Nama Perusahaan <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('perusahaan') is-invalid @enderror" id="perusahaan" name="perusahaan" value="{{ old('perusahaan', $lowongan->perusahaan) }}" required>
                    @error('perusahaan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="lokasi" class="form-label">Lokasi Kerja <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('lokasi') is-invalid @enderror" id="lokasi" name="lokasi" value="{{ old('lokasi', $lowongan->lokasi) }}" required>
                    @error('lokasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="batas_waktu" class="form-label">Batas Waktu Pendaftaran <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('batas_waktu') is-invalid @enderror" id="batas_waktu" name="batas_waktu" value="{{ old('batas_waktu', $lowongan->batas_waktu ? \Carbon\Carbon::parse($lowongan->batas_waktu)->format('Y-m-d') : '') }}" required>
                    @error('batas_waktu')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="link_lamaran" class="form-label">Link Lamaran (URL)</label>
                    <input type="url" class="form-control @error('link_lamaran') is-invalid @enderror" id="link_lamaran" name="link_lamaran" value="{{ old('link_lamaran', $lowongan->link_lamaran) }}">
                    @error('link_lamaran')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-4">
                    <label for="deskripsi" class="form-label">Deskripsi Pekerjaan <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="5" required>{{ old('deskripsi', $lowongan->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-custom w-100 py-2">Perbarui Lowongan</button>
            </form>
        </div>
    </div>
</div>
@endsection