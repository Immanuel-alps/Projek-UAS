@extends('layouts.app')

@section('title', 'Manajemen Program Beasiswa')

@section('content')
<div class="container mt-5 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Manajemen Program Beasiswa</h1>
        <a href="{{ route('beasiswa.create') }}" class="btn btn-custom">
            <i class="fas fa-plus-circle me-1"></i> Tambah Program Baru
        </a>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle me-1"></i> {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        @forelse ($beasiswas as $beasiswa)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow border-0 hover-lift">
                    
                    {{-- Banner/Gambar Beasiswa --}}
                    @if ($beasiswa->gambar)
                        <img src="{{ Storage::url('beasiswa_banners/' . $beasiswa->gambar) }}" class="card-img-top" 
                             alt="{{ $beasiswa->judul }}" style="height: 180px; object-fit: cover;">
                    @else
                        <div class="text-center py-5 bg-light d-flex align-items-center justify-content-center" style="height: 180px;">
                            <i class="fas fa-certificate fa-5x text-secondary"></i>
                        </div>
                    @endif
                    
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title text-success fw-bold">{{ $beasiswa->judul }}</h5>
                        
                        {{-- Status --}}
                        <div class="mb-2 small">
                            Status: 
                            <span class="badge {{ $beasiswa->status == 'Aktif' ? 'bg-success' : ($beasiswa->status == 'Tutup' ? 'bg-danger' : 'bg-secondary') }}">
                                {{ $beasiswa->status }}
                            </span>
                        </div>
                        <p class="card-text text-muted small flex-grow-1">{{ $beasiswa->deskripsi_singkat ?? 'Tidak ada deskripsi singkat.' }}</p>

                        {{-- Tombol Aksi --}}
                        <div class="mt-auto d-grid gap-2">
                            <a href="{{ route('beasiswa.show', $beasiswa->id) }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-eye"></i> Lihat Detail
                            </a>
                            <div class="d-flex">
                                <a href="{{ route('beasiswa.edit', $beasiswa->id) }}" class="btn btn-warning btn-sm flex-fill me-1">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('beasiswa.destroy', $beasiswa->id) }}" method="POST" class="flex-fill ms-1"
                                      onsubmit="return confirm('Yakin ingin menghapus program {{ $beasiswa->judul }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm w-100">
                                        <i class="fas fa-trash-alt"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Tanggal Buka/Tutup (dengan Pengecekan NULL) --}}
                    <div class="card-footer small text-muted">
                        Buka: 
                        {{ $beasiswa->tanggal_buka ? \Carbon\Carbon::parse($beasiswa->tanggal_buka)->translatedFormat('d M Y') : 'N/A' }} 
                        - 
                        Tutup: 
                        {{ $beasiswa->tanggal_tutup ? \Carbon\Carbon::parse($beasiswa->tanggal_tutup)->translatedFormat('d M Y') : 'N/A' }}
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center shadow-sm p-4">
                    <i class="fas fa-info-circle fa-2x mb-2"></i>
                    <h4 class="mb-0">Belum ada program beasiswa yang terdaftar.</h4>
                </div>
            </div>
        @endforelse
    </div>

    {{-- Paginasi --}}
    <div class="d-flex justify-content-center mt-4">
        {{-- Pastikan variabel $beasiswas adalah instance paginator --}}
        {!! $beasiswas->links() !!} 
    </div>
    
</div> 
{{-- !!! DIV INI ADALAH PENUTUP DARI container mt-5 mb-5 !!! --}}

{{-- !!! FILE SELESAI DISINI, TIDAK ADA DIV YANG TERBUKA !!! --}}
@endsection