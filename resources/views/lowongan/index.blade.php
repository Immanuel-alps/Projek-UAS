@extends('layouts.app')

@section('title', 'Manajemen Lowongan Kerja')

@section('content')
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 fw-bold">Manajemen Lowongan Kerja</h1>
        <a href="{{ route('lowongan.create') }}" class="btn btn-custom">
            <i class="fas fa-plus-circle me-1"></i> Tambah Lowongan
        </a>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle me-1"></i> {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="py-3">No</th>
                            <th class="py-3">Judul</th>
                            <th class="py-3">Perusahaan</th>
                            <th class="py-3">Lokasi</th>
                            <th class="py-3">Batas Waktu</th>
                            <th class="py-3">Status</th>
                            <th class="py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($lowongans as $lowongan)
                            @php
                                $isExpired = $lowongan->batas_waktu < now();
                                $statusText = $isExpired ? 'Ditutup' : 'Terbuka';
                                $badgeClass = $isExpired ? 'bg-danger' : 'bg-success';
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration + ($lowongans->perPage() * ($lowongans->currentPage() - 1)) }}</td>
                                <td class="fw-bold">{{ $lowongan->judul }}</td>
                                <td>{{ $lowongan->perusahaan }}</td>
                                <td>{{ $lowongan->lokasi }}</td>
                                <td>{{ \Carbon\Carbon::parse($lowongan->batas_waktu)->format('d F Y') }}</td>
                                <td>
                                    <span class="badge {{ $badgeClass }}">{{ $statusText }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('lowongan.edit', $lowongan->id) }}" class="btn btn-sm btn-warning me-1" title="Edit"><i class="fas fa-edit"></i></a>
                                    <form action="{{ route('lowongan.destroy', $lowongan->id) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus lowongan dari {{ $lowongan->perusahaan }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i class="fas fa-trash-alt"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center p-5">
                                    <i class="fas fa-building fa-3x mb-3 text-secondary"></i>
                                    <p class="mb-0">Belum ada data lowongan kerja yang terdaftar.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-4 p-3">
                {!! $lowongans->links() !!}
            </div>
        </div>
    </div>
</div>
@endsection