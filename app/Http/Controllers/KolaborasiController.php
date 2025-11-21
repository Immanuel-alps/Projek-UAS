<?php

namespace App\Http\Controllers;

use App\Models\Kolaborasi;
use Illuminate\Http\Request;

class KolaborasiController extends Controller
{
    /**
     * READ: Menampilkan semua data Info Kolaborasi.
     */
    public function index()
    {
        $kolaborasis = Kolaborasi::latest()->paginate(10);
        return view('kolaborasi.index', compact('kolaborasis'));
    }

    /**
     * CREATE (FORM): Menampilkan form tambah data.
     */
    public function create()
    {
        return view('kolaborasi.create');
    }

    /**
     * CREATE (STORE): Menyimpan data baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul_proyek' => 'required|max:255',
            'deskripsi' => 'required',
            'kontak_person' => 'required|max:100',
            'jenis_kolaborasi' => 'required|max:100',
            'status' => 'required|in:Buka,Penuh,Arsip',
        ]);

        Kolaborasi::create($request->except('_token'));

        return redirect()->route('kolaborasi.index')
                         ->with('success', 'Info Kolaborasi berhasil ditambahkan.');
    }

    /**
     * EDIT (FORM): Menampilkan form edit.
     */
    public function edit(Kolaborasi $kolaborasi)
    {
        return view('kolaborasi.edit', compact('kolaborasi'));
    }

    /**
     * UPDATE: Memperbarui data.
     */
    public function update(Request $request, Kolaborasi $kolaborasi)
    {
        $request->validate([
            'judul_proyek' => 'required|max:255',
            'deskripsi' => 'required',
            'kontak_person' => 'required|max:100',
            'jenis_kolaborasi' => 'required|max:100',
            'status' => 'required|in:Buka,Penuh,Arsip',
        ]);

        $kolaborasi->update($request->except('_token', '_method'));

        return redirect()->route('kolaborasi.index')
                         ->with('success', 'Info Kolaborasi berhasil diperbarui.');
    }

    /**
     * DELETE: Menghapus data.
     */
    public function destroy(Kolaborasi $kolaborasi)
    {
        $kolaborasi->delete();

        return redirect()->route('kolaborasi.index')
                         ->with('success', 'Info Kolaborasi berhasil dihapus.');
    }
}