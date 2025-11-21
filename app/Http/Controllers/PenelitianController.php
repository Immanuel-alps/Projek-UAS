<?php

namespace App\Http\Controllers;

use App\Models\Penelitian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PenelitianController extends Controller
{
    /**
     * READ: Menampilkan semua data Penelitian.
     */
    public function index()
    {
        $penelitians = Penelitian::latest()->paginate(10);
        return view('penelitian.index', compact('penelitians'));
    }

    /**
     * CREATE (FORM): Menampilkan form tambah data.
     */
    public function create()
    {
        return view('penelitian.create');
    }

    /**
     * CREATE (STORE): Menyimpan data baru, termasuk upload file PDF.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'deskripsi_singkat' => 'nullable|max:500',
            'deskripsi_lengkap' => 'required',
            'bidang' => 'required|max:100',
            'tanggal_publikasi' => 'required|date',
            'file_pdf' => 'nullable|mimes:pdf|max:10240', // Max 10MB
        ]);

        $data = $request->except('_token');

        if ($request->hasFile('file_pdf')) {
            // Simpan PDF ke disk 'public' dalam folder 'penelitian_files'
            $path = $request->file('file_pdf')->store('penelitian_files', 'public');
            $data['file_pdf'] = basename($path);
        }

        Penelitian::create($data);

        return redirect()->route('penelitian.index')
                         ->with('success', 'Data Penelitian berhasil ditambahkan.');
    }

    /**
     * EDIT (FORM): Menampilkan form edit.
     */
    public function edit(Penelitian $penelitian)
    {
        return view('penelitian.edit', compact('penelitian'));
    }

    /**
     * UPDATE: Memperbarui data, termasuk mengganti file PDF.
     */
    public function update(Request $request, Penelitian $penelitian)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'deskripsi_singkat' => 'nullable|max:500',
            'deskripsi_lengkap' => 'required',
            'bidang' => 'required|max:100',
            'tanggal_publikasi' => 'required|date',
            'file_pdf' => 'nullable|mimes:pdf|max:10240',
        ]);

        $data = $request->except('_token', '_method');

        if ($request->hasFile('file_pdf')) {
            // Hapus file lama jika ada
            if ($penelitian->file_pdf) {
                Storage::disk('public')->delete('penelitian_files/' . $penelitian->file_pdf);
            }
            // Simpan file baru
            $path = $request->file('file_pdf')->store('penelitian_files', 'public');
            $data['file_pdf'] = basename($path);
        } else {
            // Pertahankan file lama
            $data['file_pdf'] = $penelitian->file_pdf;
        }

        $penelitian->update($data);

        return redirect()->route('penelitian.index')
                         ->with('success', 'Data Penelitian berhasil diperbarui.');
    }

    /**
     * DELETE: Menghapus data dan file PDF.
     */
    public function destroy(Penelitian $penelitian)
    {
        if ($penelitian->file_pdf) {
            Storage::disk('public')->delete('penelitian_files/' . $penelitian->file_pdf);
        }
        
        $penelitian->delete();

        return redirect()->route('penelitian.index')
                         ->with('success', 'Data Penelitian berhasil dihapus.');
    }
}