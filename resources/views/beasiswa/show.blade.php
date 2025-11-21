@extends('layouts.app')

@section('title', 'Detail Program Beasiswa')

@section('content')
<div class="container mt-5 mb-5">
    <div class="row">
        
        <div class="col-md-10 offset-md-1">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-custom-green text-white p-4">
                    <h1 class="h3 mb-0">{{ $beasiswa->judul }}</h1>
                    <span class="badge {{ $beasiswa->status == 'Aktif' ? 'bg-warning text-dark' : ($beasiswa->status == 'Tutup' ? 'bg-danger' : 'bg-secondary') }} fw-bold mt-2">
                        <i class="fas fa-tag me-1"></i> Status: {{ $beasiswa->status }}
                    </span>
                </div>
                
                <div class="card-body p-5">
                    <a href="{{ route('beasiswa.index') }}" class="btn btn-outline-secondary mb-4">
                        <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar Program
                    </a>
                    
                    {{-- Banner/Gambar Utama --}}
                    @if ($beasiswa->gambar)
                        <img src="{{ Storage::url('beasiswa_banners/' . $beasiswa->gambar) }}" class="img-fluid rounded mb-4 shadow-sm" 
                             alt="{{ $beasiswa->judul }}" style="max-height: 400px; width: 100%; object-fit: cover;">
                    @else
                         <div class="text-center py-5 bg-light mb-4 rounded"><i class="fas fa-certificate fa-6x text-muted"></i></div>
                    @endif

                    <h4 class="text-success mb-3">Ringkasan Program</h4>
                    <p class="lead">{{ $beasiswa->deskripsi_singkat }}</p>
                    
                    <hr>

                    <h4 class="text-success mt-4 mb-3"><i class="fas fa-calendar-alt me-2"></i> Jadwal Penting</h4>
                    <ul class="list-unstyled">
                        <li>
                            <span class="fw-bold">Tanggal Buka:</span> 
                            {{-- Pengecekan NULL --}}
                            {{ $beasiswa->tanggal_buka ? \Carbon\Carbon::parse($beasiswa->tanggal_buka)->translatedFormat('l, d F Y') : 'Belum ditentukan' }}
                        </li>
                        <li>
                            <span class="fw-bold">Tanggal Tutup:</span> 
                            {{-- Pengecekan NULL --}}
                            {{ $beasiswa->tanggal_tutup ? \Carbon\Carbon::parse($beasiswa->tanggal_tutup)->translatedFormat('l, d F Y') : 'Belum ditentukan' }}
                        </li>
                    </ul>

                    <h4 class="text-success mt-5 mb-3"><i class="fas fa-file-alt me-2"></i> Deskripsi Rinci & Persyaratan</h4>
                    <div class="border p-3 rounded bg-light">
                        {{-- Menggunakan nl2br dan e() untuk menampilkan text area dengan line break --}}
                        {!! nl2br(e($beasiswa->deskripsi_lengkap)) !!}
                    </div>

                    <div class="mt-5 d-flex justify-content-end">
                        <a href="{{ route('beasiswa.edit', $beasiswa->id) }}" class="btn btn-warning me-2">
                            <i class="fas fa-edit"></i> Edit Program
                        </a>
                        <form action="{{ route('beasiswa.destroy', $beasiswa->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus program {{ $beasiswa->judul }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash-alt"></i> Hapus Program
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
    .bg-custom-green {
        background-color: var(--palm-dark-green) !important;
    }
</style>
@endsection