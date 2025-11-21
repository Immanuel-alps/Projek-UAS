<?php

namespace App\Http\Controllers;

use App\Models\Beasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BeasiswaController extends Controller
{
    /**
     * READ: Menampilkan semua program beasiswa.
     */
    public function index()
    {
        $beasiswas = Beasiswa::latest()->paginate(10);
        return view('beasiswa.index', compact('beasiswas'));
    }

    /**
     * SHOW: Menampilkan detail rinci satu program beasiswa.
     */
    public function show(Beasiswa $beasiswa)
    {
        return view('beasiswa.show', compact('beasiswa'));
    }

    /**
     * CREATE (FORM): Menampilkan form tambah beasiswa.
     */
    public function create()
    {
        return view('beasiswa.create');
    }

    /**
     * CREATE (STORE): Menyimpan data baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'deskripsi_singkat' => 'nullable|max:500',
            'deskripsi_lengkap' => 'required',
            'tanggal_buka' => 'required|date',
            'tanggal_tutup' => 'required|date|after_or_equal:tanggal_buka',
            'status' => 'required|in:Aktif,Tutup,Arsip',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:5120', // Max 5MB
        ]);

        $data = $request->except('_token');

        if ($request->hasFile('gambar')) {
            // Simpan gambar ke disk 'public'
            $path = $request->file('gambar')->store('beasiswa_banners', 'public');
            $data['gambar'] = basename($path);
        }

        Beasiswa::create($data);

        return redirect()->route('beasiswa.index')
                         ->with('success', 'Program Beasiswa berhasil ditambahkan.');
    }

    /**
     * EDIT (FORM): Menampilkan form edit.
     */
    public function edit(Beasiswa $beasiswa)
    {
        return view('beasiswa.edit', compact('beasiswa'));
    }

    /**
     * UPDATE: Memperbarui data.
     */
    public function update(Request $request, Beasiswa $beasiswa)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'deskripsi_singkat' => 'nullable|max:500',
            'deskripsi_lengkap' => 'required',
            'tanggal_buka' => 'required|date',
            'tanggal_tutup' => 'required|date|after_or_equal:tanggal_buka',
            'status' => 'required|in:Aktif,Tutup,Arsip',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        $data = $request->except('_token', '_method');

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($beasiswa->gambar) {
                Storage::disk('public')->delete('beasiswa_banners/' . $beasiswa->gambar);
            }
            // Simpan gambar baru
            $path = $request->file('gambar')->store('beasiswa_banners', 'public');
            $data['gambar'] = basename($path);
        } else {
             $data['gambar'] = $beasiswa->gambar;
        }

        $beasiswa->update($data);

        return redirect()->route('beasiswa.index')
                         ->with('success', 'Program Beasiswa berhasil diperbarui.');
    }

    /**
     * DELETE: Menghapus data.
     */
    public function destroy(Beasiswa $beasiswa)
    {
        if ($beasiswa->gambar) {
            Storage::disk('public')->delete('beasiswa_banners/' . $beasiswa->gambar);
        }
        
        $beasiswa->delete();

        return redirect()->route('beasiswa.index')
                         ->with('success', 'Program Beasiswa berhasil dihapus.');
    }
}