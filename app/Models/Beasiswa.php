<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Beasiswa extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'beasiswas';

    // Kolom yang dapat diisi secara massal (mass assignable)
    protected $fillable = [
        'judul',
        'deskripsi_singkat', // Untuk ringkasan di index
        'deskripsi_lengkap', // Untuk detail
        'tanggal_buka',
        'tanggal_tutup',
        'status', // 'Aktif', 'Tutup', 'Arsip'
        'gambar', // Untuk banner/gambar utama beasiswa
    ];

    // Kolom yang harus diubah menjadi tipe data Date/DateTime
    protected $dates = [
        'tanggal_buka',
        'tanggal_tutup',
    ];
}