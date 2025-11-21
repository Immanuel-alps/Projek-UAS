@extends('layouts.app')

@section('title', 'Edit Program Beasiswa')

@section('content')
<div class="container mt-4 mb-5">
    <div class="card shadow border-0 p-4">
        <div class="card-header bg-warning text-dark rounded-top mb-4 p-3">
            <h1 class="card-title h4 mb-0"><i class="fas fa-edit me-2"></i> Edit Program Beasiswa: {{ $beasiswa->judul }}</h1>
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
            
            <form action="{{ route('beasiswa.update', $beasiswa->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label for="judul" class="form-label fw-semibold">Judul Program:</label>
                    <input type="text" name="judul" id="judul" class="form-control" required value="{{ old('judul', $beasiswa->judul) }}">
                </div>

                <div class="mb-3">
                    <label for="deskripsi_singkat" class="form-label fw-semibold">Deskripsi Singkat (Max 500 Karakter):</label>
                    <textarea name="deskripsi_singkat" id="deskripsi_singkat" class="form-control" rows="2">{{ old('deskripsi_singkat', $beasiswa->deskripsi_singkat) }}</textarea>
                </div>
                
                <div class="mb-3">
                    <label for="deskripsi_lengkap" class="form-label fw-semibold">Deskripsi Rinci/Persyaratan:</label>
                    <textarea name="deskripsi_lengkap" id="deskripsi_lengkap" class="form-control" rows="5" required>{{ old('deskripsi_lengkap', $beasiswa->deskripsi_lengkap) }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="tanggal_buka" class="form-label fw-semibold">Tanggal Buka:</label>
                        {{-- Pengecekan NULL dan format tanggal untuk input type date --}}
                        <input type="date" name="tanggal_buka" id="tanggal_buka" class="form-control" required 
                               value="{{ old('tanggal_buka', $beasiswa->tanggal_buka ? $beasiswa->tanggal_buka->format('Y-m-d') : '') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="tanggal_tutup" class="form-label fw-semibold">Tanggal Tutup:</label>
                        {{-- Pengecekan NULL dan format tanggal untuk input type date --}}
                        <input type="date" name="tanggal_tutup" id="tanggal_tutup" class="form-control" required 
                               value="{{ old('tanggal_tutup', $beasiswa->tanggal_tutup ? $beasiswa->tanggal_tutup->format('Y-m-d') : '') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="status" class="form-label fw-semibold">Status Program:</label>
                        <select name="status" id="status" class="form-select" required>
                            <option value="Aktif" {{ old('status', $beasiswa->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="Tutup" {{ old('status', $beasiswa->status) == 'Tutup' ? 'selected' : '' }}>Tutup</option>
                            <option value="Arsip" {{ old('status', $beasiswa->status) == 'Arsip' ? 'selected' : '' }}>Arsip</option>
                        </select>
                    </div>
                </div>

                <hr class="my-4">

                <div class="mb-4 p-3 border rounded bg-light">
                    <label for="gambar" class="form-label fw-bold h6">Ganti Banner/Gambar Utama (Max 5MB):</label>
                    <input type="file" name="gambar" id="gambar" class="form-control" accept="image/*">
                    <div class="form-text mb-2">Kosongkan jika tidak ingin mengubah banner.</div>
                    
                    @if($beasiswa->gambar)
                        <div class="mt-3 p-3 border rounded bg-white d-inline-block">
                            <span class="fw-medium d-block mb-2">Banner Saat Ini:</span>
                            <img src="{{ Storage::url('beasiswa_banners/' . $beasiswa->gambar) }}" 
                                 alt="Banner {{ $beasiswa->judul }}" 
                                 style="max-width: 250px; height: auto; display: block; border: 1px solid #ccc; padding: 3px;">
                            <a href="{{ Storage::url('beasiswa_banners/' . $beasiswa->gambar) }}" target="_blank" class="small text-decoration-none mt-1 d-block">Lihat Ukuran Penuh</a>
                        </div>
                    @endif
                </div>

                <button type="submit" class="btn btn-success btn-lg w-100 mt-3 shadow-sm">
                    <i class="fas fa-sync-alt me-1"></i> Update Program Beasiswa
                </button>
            </form>
        </div>
    </div>
</div>
@endsection