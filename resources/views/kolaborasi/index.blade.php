@extends('layouts.app')

@section('title', 'Manajemen Info Kolaborasi')

@section('content')
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 fw-bold">Manajemen Info Kolaborasi</h1>
        <a href="{{ route('kolaborasi.create') }}" class="btn btn-custom">
            <i class="fas fa-plus-circle me-1"></i> Tambah Kolaborasi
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
                            <th class="py-3">Judul Proyek</th>
                            <th class="py-3">Jenis</th>
                            <th class="py-3">Kontak</th>
                            <th class="py-3">Status</th>
                            <th class="py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kolaborasis as $kolaborasi)
                            <tr>
                                <td>{{ $loop->iteration + ($kolaborasis->perPage() * ($kolaborasis->currentPage() - 1)) }}</td>
                                <td class="fw-bold">{{ $kolaborasi->judul_proyek }}</td>
                                <td>{{ $kolaborasi->jenis_kolaborasi }}</td>
                                <td>{{ $kolaborasi->kontak_person }}</td>
                                <td>
                                    @php
                                        $badgeClass = match(strtolower($kolaborasi->status)) {
                                            'buka' => 'bg-success',
                                            'penuh' => 'bg-danger',
                                            default => 'bg-secondary',
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">{{ $kolaborasi->status }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('kolaborasi.edit', $kolaborasi->id) }}" class="btn btn-sm btn-warning me-1" title="Edit"><i class="fas fa-edit"></i></a>
                                    <form action="{{ route('kolaborasi.destroy', $kolaborasi->id) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus kolaborasi: {{ $kolaborasi->judul_proyek }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i class="fas fa-trash-alt"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center p-5">
                                    <i class="fas fa-handshake fa-3x mb-3 text-secondary"></i>
                                    <p class="mb-0">Belum ada info kolaborasi yang terdaftar.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-4 p-3">
                {!! $kolaborasis->links() !!}
            </div>
        </div>
    </div>
</div>
@endsection