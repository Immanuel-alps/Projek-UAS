@extends('layouts.app')

@section('title', 'Edit Data Mahasiswa')

@section('content')
<div class="container mt-4 mb-5">
    <div class="card shadow border-0 p-4">
        <div class="card-header bg-warning text-dark rounded-top mb-4 p-3">
            <h1 class="card-title h4 mb-0"><i class="fas fa-edit me-2"></i> Edit Data Mahasiswa: {{ $mahasiswa->nama }}</h1>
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
            
            <form action="{{ route('mahasiswas.update', $mahasiswa->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT') 
                
                {{-- Bagian Input Teks --}}
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nim" class="form-label fw-semibold"><i class="fas fa-id-card me-1"></i> NIM:</label>
                        <input type="text" name="nim" id="nim" value="{{ old('nim', $mahasiswa->nim) }}" 
                               class="form-control" required placeholder="Masukkan Nomor Induk Mahasiswa">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="nama" class="form-label fw-semibold"><i class="fas fa-user me-1"></i> Nama Lengkap:</label>
                        <input type="text" name="nama" id="nama" value="{{ old('nama', $mahasiswa->nama) }}" 
                               class="form-control" required placeholder="Masukkan Nama Lengkap">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label fw-semibold"><i class="fas fa-envelope me-1"></i> Email:</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $mahasiswa->email) }}" 
                               class="form-control" required placeholder="contoh@domain.com">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="jurusan" class="form-label fw-semibold"><i class="fas fa-graduation-cap me-1"></i> Jurusan:</label>
                        <input type="text" name="jurusan" id="jurusan" value="{{ old('jurusan', $mahasiswa->jurusan) }}" 
                               class="form-control" required placeholder="Teknik Informatika, Manajemen, dll.">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="alamat" class="form-label fw-semibold"><i class="fas fa-map-marker-alt me-1"></i> Alamat Lengkap:</label>
                    <textarea name="alamat" id="alamat" class="form-control" rows="3">{{ old('alamat', $mahasiswa->alamat) }}</textarea>
                </div>

                <hr class="my-4">

                {{-- Bagian Upload/Ubah Foto --}}
                <div class="mb-4 p-3 border rounded bg-light">
                    <label for="foto" class="form-label fw-bold h6"><i class="fas fa-image me-1"></i> Ganti Foto Diri:</label>
                    <input type="file" name="foto" id="foto" class="form-control" accept="image/*">
                    <div class="form-text mb-2">Kosongkan jika tidak ingin mengubah foto. Maksimal ukuran file 2MB.</div>
                    
                    @if($mahasiswa->foto)
                        <div class="mt-3 p-3 border rounded bg-white d-inline-block">
                            <span class="fw-medium d-block mb-2">Foto Saat Ini:</span>
                            <img src="{{ Storage::url('mahasiswa_fotos/' . $mahasiswa->foto) }}" 
                                 alt="Foto {{ $mahasiswa->nama }}" 
                                 style="max-width: 100px; height: auto; display: block; border: 1px solid #ccc; padding: 3px;">
                            <a href="{{ Storage::url('mahasiswa_fotos/' . $mahasiswa->foto) }}" target="_blank" class="small text-decoration-none mt-1 d-block">Lihat Ukuran Penuh</a>
                        </div>
                    @endif
                </div>

                <button type="submit" class="btn btn-success btn-lg w-100 mt-3 shadow-sm">
                    <i class="fas fa-sync-alt me-1"></i> Update Data Mahasiswa
                </button>
            </form>
        </div>
    </div>
</div>
@endsection