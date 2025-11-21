<?php

namespace App\Http\Controllers;

use App\Models\Lomba;
use Illuminate\Http\Request;

class LombaController extends Controller
{
    // READ: Tampilkan semua data
    public function index()
    {
        $lombas = Lomba::latest()->paginate(10);
        return view('lomba.index', compact('lombas'));
    }

    // CREATE (FORM): Tampilkan form tambah
    public function create()
    {
        return view('lomba.create');
    }

    // CREATE (STORE): Simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_lomba' => 'required|max:255',
            'penyelenggara' => 'required|max:255',
            'deskripsi' => 'required',
            'tanggal_buka' => 'required|date',
            'tanggal_tutup' => 'required|date|after_or_equal:tanggal_buka',
            'link_pendaftaran' => 'nullable|url',
            'status' => 'required|in:Aktif,Tutup,Arsip',
        ]);

        Lomba::create($request->except('_token'));

        return redirect()->route('lomba.index')->with('success', 'Data Lomba berhasil ditambahkan.');
    }

    // EDIT (FORM): Tampilkan form edit
    public function edit(Lomba $lomba)
    {
        return view('lomba.edit', compact('lomba'));
    }

    // UPDATE: Perbarui data
    public function update(Request $request, Lomba $lomba)
    {
        $request->validate([
            'nama_lomba' => 'required|max:255',
            'penyelenggara' => 'required|max:255',
            'deskripsi' => 'required',
            'tanggal_buka' => 'required|date',
            'tanggal_tutup' => 'required|date|after_or_equal:tanggal_buka',
            'link_pendaftaran' => 'nullable|url',
            'status' => 'required|in:Aktif,Tutup,Arsip',
        ]);

        $lomba->update($request->except('_token', '_method'));

        return redirect()->route('lomba.index')->with('success', 'Data Lomba berhasil diperbarui.');
    }

    // DELETE: Hapus data
    public function destroy(Lomba $lomba)
    {
        $lomba->delete();
        return redirect()->route('lomba.index')->with('success', 'Data Lomba berhasil dihapus.');
    }
}