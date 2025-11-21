<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penelitian extends Model
{
    use HasFactory;

    protected $table = 'penelitians'; // Asumsi nama tabel adalah 'penelitians'

    protected $fillable = [
        'judul',
        'deskripsi_singkat',
        'deskripsi_lengkap',
        'bidang', // Contoh: Agronomi, Bioteknologi, dll.
        'tanggal_publikasi',
        'file_pdf', // Untuk menyimpan nama file PDF
    ];

    protected $dates = [
        'tanggal_publikasi',
    ];
}