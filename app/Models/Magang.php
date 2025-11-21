<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Magang extends Model
{
    use HasFactory;

    protected $table = 'magangs'; // Asumsi nama tabel adalah 'magangs'

    protected $fillable = [
        'posisi',
        'perusahaan',
        'deskripsi',
        'lokasi',
        'tanggal_buka',
        'tanggal_tutup',
    ];

    protected $dates = [
        'tanggal_buka',
        'tanggal_tutup',
    ];
}