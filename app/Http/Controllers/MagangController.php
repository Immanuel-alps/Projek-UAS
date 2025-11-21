<?php

namespace App\Http\Controllers;

use App\Models\Magang;
use Illuminate\Http\Request;

class MagangController extends Controller
{
    // READ: Tampilkan semua data
    public function index()
    {
        $magangs = Magang::latest()->paginate(10);
        return view('magang.index', compact('magangs'));
    }

    // CREATE (FORM): Tampilkan form tambah
    public function create()
    {
        return view('magang.create');
    }

    // CREATE (STORE): Simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'posisi' => 'required|max:255',
            'perusahaan' => 'required|max:255',
            'deskripsi' => 'required',
            'lokasi' => 'required|max:100',
            'tanggal_buka' => 'required|date',
            'tanggal_tutup' => 'required|date|after_or_equal:tanggal_buka',
        ]);

        Magang::create($request->except('_token'));

        return redirect()->route('magang.index')->with('success', 'Program Magang berhasil ditambahkan.');
    }

    // EDIT (FORM): Tampilkan form edit
    public function edit(Magang $magang)
    {
        return view('magang.edit', compact('magang'));
    }

    // UPDATE: Perbarui data
    public function update(Request $request, Magang $magang)
    {
        $request->validate([
            'posisi' => 'required|max:255',
            'perusahaan' => 'required|max:255',
            'deskripsi' => 'required',
            'lokasi' => 'required|max:100',
            'tanggal_buka' => 'required|date',
            'tanggal_tutup' => 'required|date|after_or_equal:tanggal_buka',
        ]);

        $magang->update($request->except('_token', '_method'));

        return redirect()->route('magang.index')->with('success', 'Program Magang berhasil diperbarui.');
    }

    // DELETE: Hapus data
    public function destroy(Magang $magang)
    {
        $magang->delete();
        return redirect()->route('magang.index')->with('success', 'Program Magang berhasil dihapus.');
    }
}