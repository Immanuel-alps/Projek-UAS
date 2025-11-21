<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lomba extends Model
{
    use HasFactory;

    protected $table = 'lombas'; // Asumsi nama tabel adalah 'lombas'

    protected $fillable = [
        'nama_lomba',
        'penyelenggara',
        'deskripsi',
        'tanggal_buka',
        'tanggal_tutup',
        'link_pendaftaran',
        'status', // Aktif, Tutup, Arsip
    ];

    protected $dates = [
        'tanggal_buka',
        'tanggal_tutup',
    ];
}