<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kolaborasi extends Model
{
    use HasFactory;

    protected $table = 'kolaborasis'; // Asumsi nama tabel

    protected $fillable = [
        'judul_proyek',
        'deskripsi',
        'kontak_person',
        'jenis_kolaborasi', // Riset, Proyek, Sponsor, dll.
        'status', // Buka, Penuh, Arsip
    ];
}