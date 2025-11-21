@extends('layouts.app')

@section('title', 'Manajemen Data Lomba')

@section('content')
<div class="container mt-5 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Manajemen Data Lomba</h1>
        <a href="{{ route('lomba.create') }}" class="btn btn-custom">
            <i class="fas fa-plus-circle me-1"></i> Tambah Lomba Baru
        </a>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle me-1"></i> {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Lomba</th>
                            <th>Penyelenggara</th>
                            <th>Status</th>
                            <th>Periode</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($lombas as $lomba)
                            <tr>
                                <td>{{ $loop->iteration + ($lombas->perPage() * ($lombas->currentPage() - 1)) }}</td>
                                <td>
                                    <h6 class="mb-0 fw-bold">{{ $lomba->nama_lomba }}</h6>
                                </td>
                                <td>{{ $lomba->penyelenggara }}</td>
                                <td>
                                    <span class="badge {{ $lomba->status == 'Aktif' ? 'bg-success' : ($lomba->status == 'Tutup' ? 'bg-danger' : 'bg-secondary') }}">
                                        {{ $lomba->status }}
                                    </span>
                                </td>
                                <td>
                                    {{ $lomba->tanggal_buka ? $lomba->tanggal_buka->format('d M Y') : 'N/A' }} s/d 
                                    {{ $lomba->tanggal_tutup ? $lomba->tanggal_tutup->format('d M Y') : 'N/A' }}
                                </td>
                                <td>
                                    <a href="{{ route('lomba.edit', $lomba->id) }}" class="btn btn-sm btn-warning me-1" title="Edit"><i class="fas fa-edit"></i></a>
                                    <form action="{{ route('lomba.destroy', $lomba->id) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus lomba {{ $lomba->nama_lomba }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i class="fas fa-trash-alt"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center p-4">
                                    <i class="fas fa-info-circle fa-2x mb-2 text-info"></i>
                                    <p class="mb-0">Belum ada data lomba yang terdaftar.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {!! $lombas->links() !!} 
            </div>
        </div>
    </div>
</div>
@endsection