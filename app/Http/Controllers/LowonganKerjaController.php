<?php

namespace App\Http\Controllers;

use App\Models\LowonganKerja;
use Illuminate\Http\Request;

class LowonganKerjaController extends Controller
{
    /**
     * READ: Menampilkan semua data Lowongan Kerja.
     */
    public function index()
    {
        $lowongans = LowonganKerja::latest()->paginate(10);
        return view('lowongan.index', compact('lowongans'));
    }

    /**
     * CREATE (FORM): Menampilkan form tambah data.
     */
    public function create()
    {
        return view('lowongan.create');
    }

    /**
     * CREATE (STORE): Menyimpan data baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'perusahaan' => 'required|max:255',
            'deskripsi' => 'required',
            'lokasi' => 'required|max:150',
            'batas_waktu' => 'required|date|after_or_equal:today',
            'link_lamaran' => 'nullable|url',
        ]);

        LowonganKerja::create($request->except('_token'));

        return redirect()->route('lowongan.index')
                         ->with('success', 'Lowongan Kerja berhasil ditambahkan.');
    }

    /**
     * EDIT (FORM): Menampilkan form edit.
     */
    public function edit(LowonganKerja $lowongan)
    {
        return view('lowongan.edit', compact('lowongan'));
    }

    /**
     * UPDATE: Memperbarui data.
     */
    public function update(Request $request, LowonganKerja $lowongan)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'perusahaan' => 'required|max:255',
            'deskripsi' => 'required',
            'lokasi' => 'required|max:150',
            'batas_waktu' => 'required|date|after_or_equal:today',
            'link_lamaran' => 'nullable|url',
        ]);

        $lowongan->update($request->except('_token', '_method'));

        return redirect()->route('lowongan.index')
                         ->with('success', 'Lowongan Kerja berhasil diperbarui.');
    }

    /**
     * DELETE: Menghapus data.
     */
    public function destroy(LowonganKerja $lowongan)
    {
        $lowongan->delete();

        return redirect()->route('lowongan.index')
                         ->with('success', 'Lowongan Kerja berhasil dihapus.');
    }
}