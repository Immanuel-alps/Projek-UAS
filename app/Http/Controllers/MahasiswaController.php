<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Penting: Import untuk mengelola file

class MahasiswaController extends Controller
{
    /**
     * READ: Menampilkan semua data mahasiswa (Dashboard Mahasiswa) dengan fitur pencarian.
     */
    public function index(Request $request)
    {
        // 1. Ambil keyword pencarian dari request
        $keyword = $request->input('keyword');

        // 2. Mulai query Mahasiswa dari yang terbaru
        $query = Mahasiswa::latest();

        // 3. Jika ada keyword, tambahkan filter pencarian
        if ($keyword) {
            $query->where('nama', 'like', '%' . $keyword . '%')
                  ->orWhere('nim', 'like', '%' . $keyword . '%');
        }

        // 4. Ambil data mahasiswa dengan pagination (sesuai query yang difilter)
        // Method withQueryString() memastikan keyword tetap ada saat pindah halaman
        $mahasiswas = $query->paginate(9)->withQueryString();
        
        // 5. Tampilkan view index dengan data mahasiswa dan keyword (jika ada)
        return view('mahasiswas.index', compact('mahasiswas', 'keyword'));
    }

    // --- Bagian CRUD Lainnya (Tidak Berubah) ---

    /**
     * CREATE (FORM): Menampilkan form tambah data
     */
    public function create()
    {
        return view('mahasiswas.create');
    }

    /**
     * CREATE (STORE): Menyimpan data baru termasuk upload foto
     */
    public function store(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'nim' => 'required|unique:mahasiswas|max:15',
            'nama' => 'required|max:100',
            'email' => 'required|email|unique:mahasiswas',
            'jurusan' => 'required',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Validasi file gambar (Max 2MB)
        ]);

        $data = $request->all();

        // 2. Handle upload foto
        if ($request->hasFile('foto')) {
            // Simpan foto di storage/app/public/mahasiswa_fotos
            $path = $request->file('foto')->store('mahasiswa_fotos','public');
            // Ambil nama file saja untuk disimpan di database
            $data['foto'] = basename($path); 
        }

        // 3. Simpan data ke database
        Mahasiswa::create($data);

        return redirect()->route('mahasiswas.index')
                         ->with('success','Data mahasiswa berhasil ditambahkan.');
    }

    /**
     * EDIT (FORM): Menampilkan form edit data
     */
    public function edit(Mahasiswa $mahasiswa)
    {
        return view('mahasiswas.edit', compact('mahasiswa'));
    }

    /**
     * UPDATE: Memperbarui data yang sudah ada termasuk upload foto
     */
    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        // 1. Validasi input
        $request->validate([
            // Abaikan ID saat validasi unique untuk nim dan email
            'nim' => 'required|max:15|unique:mahasiswas,nim,' . $mahasiswa->id, 
            'nama' => 'required|max:100',
            'email' => 'required|email|unique:mahasiswas,email,' . $mahasiswa->id,
            'jurusan' => 'required',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', 
        ]);

        $data = $request->all();
        
        // 2. Handle upload foto baru
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($mahasiswa->foto) {
                // Perbaikan: Pastikan menggunakan disk 'public' secara eksplisit
                Storage::disk('public')->delete('mahasiswa_fotos/' . $mahasiswa->foto);
            }
            // Simpan foto baru
            $path = $request->file('foto')->store('mahasiswa_fotos', 'public');
            $data['foto'] = basename($path);
        } else {
            // Jika tidak ada upload baru, gunakan foto lama (penting)
            // Ini akan memastikan kolom 'foto' tidak diisi NULL jika user tidak upload file baru
            $data['foto'] = $mahasiswa->foto; 
        }

        // 3. Perbarui data
        $mahasiswa->update($data);

        return redirect()->route('mahasiswas.index')
                         ->with('success','Data mahasiswa berhasil diperbarui.');
    }

    /**
     * DELETE: Menghapus data dan file foto
     */
    public function destroy(Mahasiswa $mahasiswa)
    {
        // 1. Hapus file foto terkait dari storage
        if ($mahasiswa->foto) {
           Storage::disk('public')->delete('mahasiswa_fotos/' . $mahasiswa->foto);
        }

        // 2. Hapus data dari database
        $mahasiswa->delete();

        return redirect()->route('mahasiswas.index')
                         ->with('success','Data mahasiswa berhasil dihapus.');
    }
}