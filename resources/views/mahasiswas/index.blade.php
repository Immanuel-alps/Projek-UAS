@extends('layouts.app')

@section('title', 'Data Mahasiswa')

@section('content')

<div class="container mt-5">
    
    {{-- Bagian Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Dashboard Data Mahasiswa</h1>
        <a href="{{ route('mahasiswas.create') }}" class="btn btn-custom">
            <i class="fas fa-plus-circle me-1"></i> Tambah Mahasiswa Baru
        </a>
    </div>

    {{-- 🔍 FITUR SEARCH BARU --}}
    <div class="row mb-4">
        <div class="col-md-8 mx-auto">
            <form action="{{ route('mahasiswas.index') }}" method="GET" class="d-flex shadow-sm rounded-pill overflow-hidden">
                <input type="search" 
                       name="keyword" 
                       class="form-control border-0 px-4 py-2" 
                       placeholder="Cari Mahasiswa berdasarkan Nama atau NIM..." 
                       value="{{ $keyword ?? '' }}">
                
                <button type="submit" class="btn btn-success border-0 px-4">
                    <i class="fas fa-search"></i>
                </button>

                @if (isset($keyword) && $keyword)
                    {{-- Tombol Reset Search --}}
                    <a href="{{ route('mahasiswas.index') }}" class="btn btn-secondary border-0 px-4 d-flex align-items-center">
                        <i class="fas fa-times me-1"></i> Reset
                    </a>
                @endif
            </form>
        </div>
    </div>
    
    {{-- Notifikasi Jika Hasil Pencarian Kosong --}}
    @if (isset($keyword) && $keyword && $mahasiswas->isEmpty())
        <div class="alert alert-warning text-center shadow-sm mt-3">
            <i class="fas fa-info-circle me-1"></i> Tidak ditemukan data mahasiswa dengan kata kunci: 
            <strong>"{{ $keyword }}"</strong>.
        </div>
    @endif
    {{-- AKHIR FITUR SEARCH BARU --}}

    {{-- Pesan Notifikasi Sukses --}}
    @if ($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-1"></i> {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    
    {{-- Konten Utama: Daftar Mahasiswa dalam Bentuk Cards --}}
    <div class="row">
        @forelse ($mahasiswas as $mahasiswa)
            {{-- Memanggil Partial View untuk setiap Card --}}
            {{-- Partial ini menggunakan variabel $mahasiswa dari loop --}}
            @include('mahasiswas._mahasiswa_card', ['mahasiswa' => $mahasiswa])
        @empty
            {{-- Jika tidak ada data --}}
            <div class="col-12">
                <div class="alert alert-info text-center shadow-sm p-4">
                    <i class="fas fa-exclamation-circle fa-2x mb-2"></i>
                    <h4 class="mb-0">Belum ada data mahasiswa yang terdaftar.</h4>
                </div>
            </div>
        @endforelse
    </div>

    {{-- Pagination Links --}}
    <div class="d-flex justify-content-center mt-4">
        {!! $mahasiswas->links() !!}
    </div>
    
</div>
@endsection