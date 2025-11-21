<div class="col-lg-4 col-md-6 mb-4">
    <div class="card h-100 shadow border-0 hover-lift">
        
        {{-- FOTO MAHASISWA --}}
        @if ($mahasiswa->foto)
            {{-- Menggunakan asset() untuk mengakses file storage melalui symlink public/storage --}}
            <img src="{{ Storage::url('mahasiswa_fotos/' . $mahasiswa->foto) }}" class="card-img-top" 
                 alt="Foto {{ $mahasiswa->nama }}" style="height: 250px; object-fit: cover;">
        @else
            {{-- Placeholder jika foto tidak ada (ikon default) --}}
            <div class="text-center py-5 bg-light d-flex align-items-center justify-content-center" style="height: 250px;">
                <i class="fas fa-user-circle fa-6x text-secondary"></i>
            </div>
        @endif

        <div class="card-body d-flex flex-column">
            <h5 class="card-title text-success fw-bold">{{ $mahasiswa->nama }}</h5>
            
            {{-- DETAIL DATA --}}
            <ul class="list-unstyled small text-muted mb-3 flex-grow-1">
                <li class="d-flex align-items-center mb-1">
                    <i class="fas fa-id-card me-2 text-primary"></i> 
                    <span class="fw-semibold me-1">NIM:</span> {{ $mahasiswa->nim }}
                </li>
                <li class="d-flex align-items-center mb-1">
                    <i class="fas fa-graduation-cap me-2 text-primary"></i> 
                    <span class="fw-semibold me-1">Jurusan:</span> {{ $mahasiswa->jurusan }}
                </li>
                <li class="d-flex align-items-center mb-1">
                    <i class="fas fa-envelope me-2 text-primary"></i> 
                    <span class="fw-semibold me-1">Email:</span> {{ $mahasiswa->email }}
                </li>
                <li class="d-flex align-items-start">
                    <i class="fas fa-map-marker-alt me-2 text-primary mt-1"></i> 
                    <span class="fw-semibold me-1">Alamat:</span> <span class="text-truncate">{{ $mahasiswa->alamat ?? 'N/A' }}</span>
                </li>
            </ul>

            {{-- TOMBOL AKSI --}}
            <div class="mt-auto d-flex justify-content-between">
                <a href="{{ route('mahasiswas.edit', $mahasiswa->id) }}" class="btn btn-warning btn-sm flex-grow-1 me-1">
                    <i class="fas fa-edit"></i> Edit
                </a>
                
                {{-- Form Hapus (Interaktif & Konfirmasi) --}}
                <form action="{{ route('mahasiswas.destroy', $mahasiswa->id) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus data {{ $mahasiswa->nama }}?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm flex-grow-1 ms-1">
                        <i class="fas fa-trash-alt"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>