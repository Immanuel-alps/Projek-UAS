<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LowonganKerja extends Model
{
    use HasFactory;

    protected $table = 'lowongan_kerjas'; // Asumsi nama tabel

    protected $fillable = [
        'judul',
        'perusahaan',
        'deskripsi',
        'lokasi',
        'batas_waktu',
        'link_lamaran',
    ];

    protected $dates = [
        'batas_waktu',
    ];
}