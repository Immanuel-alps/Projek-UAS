@extends('layouts.app')

@section('title', 'Tambah Mahasiswa Baru')

@section('content')
<div class="container mt-4 mb-5">
    <div class="card shadow border-0 p-4">
        <div class="card-header bg-custom-green text-white rounded-top mb-4 p-3">
            <h1 class="card-title h4 mb-0"><i class="fas fa-user-plus me-2"></i> Form Tambah Mahasiswa</h1>
        </div>
        
        <div class="card-body pt-0">
            <a href="{{ route('mahasiswas.index') }}" class="btn btn-outline-secondary mb-4">
                <i class="fas fa-arrow-left me-1"></i> Kembali ke Dashboard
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
            
            <form action="{{ route('mahasiswas.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                {{-- Bagian Input Teks --}}
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nim" class="form-label fw-semibold"><i class="fas fa-id-card me-1"></i> NIM:</label>
                        <input type="text" name="nim" id="nim" class="form-control" required 
                               value="{{ old('nim') }}" placeholder="Masukkan Nomor Induk Mahasiswa">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="nama" class="form-label fw-semibold"><i class="fas fa-user me-1"></i> Nama Lengkap:</label>
                        <input type="text" name="nama" id="nama" class="form-control" required 
                               value="{{ old('nama') }}" placeholder="Masukkan Nama Lengkap">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label fw-semibold"><i class="fas fa-envelope me-1"></i> Email:</label>
                        <input type="email" name="email" id="email" class="form-control" required 
                               value="{{ old('email') }}" placeholder="contoh@domain.com">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="jurusan" class="form-label fw-semibold"><i class="fas fa-graduation-cap me-1"></i> Jurusan:</label>
                        <input type="text" name="jurusan" id="jurusan" class="form-control" required 
                               value="{{ old('jurusan') }}" placeholder="Teknik Informatika, Manajemen, dll.">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="alamat" class="form-label fw-semibold"><i class="fas fa-map-marker-alt me-1"></i> Alamat Lengkap:</label>
                    <textarea name="alamat" id="alamat" class="form-control" rows="3">{{ old('alamat') }}</textarea>
                </div>

                <hr class="my-4">

                {{-- Bagian Upload Foto --}}
                <div class="mb-4 p-3 border rounded bg-light">
                    <label for="foto" class="form-label fw-bold h6"><i class="fas fa-image me-1"></i> Foto Diri:</label>
                    <input type="file" name="foto" id="foto" class="form-control" accept="image/*">
                    <div class="form-text">Maksimal ukuran file 2MB (JPEG, PNG).</div>
                </div>

                <button type="submit" class="btn btn-success btn-lg w-100 mt-3 shadow-sm">
                    <i class="fas fa-paper-plane me-1"></i> Simpan Data Mahasiswa
                </button>
            </form>
        </div>
    </div>
</div>

{{-- Tambahkan CSS untuk warna kustom di layout Anda --}}
<style>
    .bg-custom-green {
        background-color: var(--palm-dark-green) !important;
    }
</style>
@endsection