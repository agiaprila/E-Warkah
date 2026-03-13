<?php

namespace App\Http\Controllers;

use App\Models\Warkah;
use App\Models\BukuTanah;

class LandingController extends Controller
{
    public function index()
    {
        $warkah = Warkah::latest()->get();
        $buku   = BukuTanah::latest()->get();

        $peminjaman = $warkah->map(fn($item) => (object)[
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

        $totalDokumen    = $warkah->count() + $buku->count();
        $sedangDipinjam  = $warkah->where('status','dipinjam')->count() + $buku->where('status','dipinjam')->count();
        $sudahKembali    = $warkah->where('status','kembali')->count()  + $buku->where('status','kembali')->count();
        $totalPeminjaman = $totalDokumen;

        return view('landing.index', compact(
            'peminjaman',
            'totalDokumen',
            'sedangDipinjam',
            'sudahKembali',
            'totalPeminjaman'
        ));
    }
}