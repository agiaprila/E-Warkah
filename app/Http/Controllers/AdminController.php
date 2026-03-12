<?php

namespace App\Http\Controllers;

use App\Models\Warkah;
use App\Models\BukuTanah;

class AdminController extends Controller
{
    public function dashboard()
    {
        $warkah     = Warkah::latest()->get();
        $buku       = BukuTanah::latest()->get();

        // Gabungkan kedua koleksi
        $peminjaman = $warkah->map(fn($item) => (object)[
            'id'                   => $item->id,
            'jenis'                => 'Warkah',
            'unit_pinjaman'        => $item->unit_pinjaman,
            'nama_peminjam'        => $item->nama_peminjam,
            'tanggal_peminjaman'   => $item->tanggal_peminjaman,
            'desa'                 => $item->desa,
            'kecamatan'            => $item->kecamatan,
            'nomor_hak'            => $item->nomor_hak,
            'tanggal_pengembalian' => $item->tanggal_pengembalian,
            'status'               => $item->status,
        ])->merge(
            $buku->map(fn($item) => (object)[
                'id'                   => $item->id,
                'jenis'                => 'Buku Tanah',
                'unit_pinjaman'        => $item->unit_pinjaman,
                'nama_peminjam'        => $item->nama_peminjam,
                'tanggal_peminjaman'   => $item->tanggal_peminjaman,
                'desa'                 => $item->desa,
                'kecamatan'            => $item->kecamatan,
                'nomor_hak'            => $item->nomor_hak,
                'tanggal_pengembalian' => $item->tanggal_pengembalian,
                'status'               => $item->status,
            ])
        )->sortByDesc('tanggal_peminjaman')->values();

        // Hitung stats
        $totalDokumen    = $warkah->count() + $buku->count();
        $sedangDipinjam  = $warkah->where('status','dipinjam')->count() + $buku->where('status','dipinjam')->count();
        $sudahKembali    = $warkah->where('status','kembali')->count()  + $buku->where('status','kembali')->count();
        $totalPeminjaman = $totalDokumen;

        return view('admin.dashboard', compact(
            'peminjaman',
            'totalDokumen',
            'sedangDipinjam',
            'sudahKembali',
            'totalPeminjaman'
        ));
    }
}