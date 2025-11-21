@extends('layouts.app')

@section('title', 'Edit Info Kolaborasi')

@section('content')
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 fw-bold">Edit Info Kolaborasi: {{ $kolaborasi->judul_proyek }}</h1>
        <a href="{{ route('kolaborasi.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card shadow border-0">
        <div class="card-body p-4">
            <form action="{{ route('kolaborasi.update', $kolaborasi->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="judul_proyek" class="form-label">Judul Proyek/Kolaborasi <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('judul_proyek') is-invalid @enderror" id="judul_proyek" name="judul_proyek" value="{{ old('judul_proyek', $kolaborasi->judul_proyek) }}" required>
                    @error('judul_proyek')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="jenis_kolaborasi" class="form-label">Jenis Kolaborasi <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('jenis_kolaborasi') is-invalid @enderror" id="jenis_kolaborasi" name="jenis_kolaborasi" value="{{ old('jenis_kolaborasi', $kolaborasi->jenis_kolaborasi) }}" placeholder="Contoh: Riset, Proyek, Magang, Sponsor" required>
                    @error('jenis_kolaborasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="kontak_person" class="form-label">Kontak Person (Nama/Email/No. HP) <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('kontak_person') is-invalid @enderror" id="kontak_person" name="kontak_person" value="{{ old('kontak_person', $kolaborasi->kontak_person) }}" required>
                    @error('kontak_person')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status Kolaborasi <span class="text-danger">*</span></label>
                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                        <option value="Buka" {{ old('status', $kolaborasi->status) == 'Buka' ? 'selected' : '' }}>Buka (Menerima Pendaftar)</option>
                        <option value="Penuh" {{ old('status', $kolaborasi->status) == 'Penuh' ? 'selected' : '' }}>Penuh (Tidak Menerima Lagi)</option>
                        <option value="Arsip" {{ old('status', $kolaborasi->status) == 'Arsip' ? 'selected' : '' }}>Arsip (Selesai)</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-4">
                    <label for="deskripsi" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="5" required>{{ old('deskripsi', $kolaborasi->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-custom w-100 py-2">Perbarui Kolaborasi</button>
            </form>
        </div>
    </div>
</div>
@endsection