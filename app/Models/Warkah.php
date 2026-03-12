<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warkah extends Model
{
    protected $fillable = [
        'unit_pinjaman',
        'nama_peminjam',
        'tanggal_peminjaman',
        'desa',
        'kecamatan',
        'nomor_hak',
        'tanggal_pengembalian',
        'status',
    ];
}