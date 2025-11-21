@extends('layouts.app')

@section('title', 'Manajemen Data Penelitian')

@section('content')
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 fw-bold">Manajemen Data Penelitian</h1>
        <a href="{{ route('penelitian.create') }}" class="btn btn-custom">
            <i class="fas fa-plus-circle me-1"></i> Tambah Penelitian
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
                            <th class="py-3">Judul Penelitian</th>
                            <th class="py-3">Bidang</th>
                            <th class="py-3">Tanggal Publikasi</th>
                            <th class="py-3">File</th>
                            <th class="py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($penelitians as $penelitian)
                            <tr>
                                <td>{{ $loop->iteration + ($penelitians->perPage() * ($penelitians->currentPage() - 1)) }}</td>
                                <td class="fw-bold">{{ $penelitian->judul }}</td>
                                <td>{{ $penelitian->bidang }}</td>
                                <td>{{ $penelitian->tanggal_publikasi ? \Carbon\Carbon::parse($penelitian->tanggal_publikasi)->format('d F Y') : '-' }}</td>
                                <td>
                                    @if($penelitian->file_pdf)
                                        <a href="{{ Storage::url('penelitian_files/' . $penelitian->file_pdf) }}" target="_blank" class="btn btn-sm btn-info text-white" title="Lihat PDF">
                                            <i class="fas fa-file-pdf"></i>
                                        </a>
                                    @else
                                        <span class="text-muted">Tidak ada file</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('penelitian.edit', $penelitian->id) }}" class="btn btn-sm btn-warning me-1" title="Edit"><i class="fas fa-edit"></i></a>
                                    <form action="{{ route('penelitian.destroy', $penelitian->id) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus penelitian: {{ $penelitian->judul }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i class="fas fa-trash-alt"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center p-5">
                                    <i class="fas fa-flask fa-3x mb-3 text-secondary"></i>
                                    <p class="mb-0">Belum ada data penelitian yang terdaftar.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-4 p-3">
                {!! $penelitians->links() !!}
            </div>
        </div>
    </div>
</div>
@endsection