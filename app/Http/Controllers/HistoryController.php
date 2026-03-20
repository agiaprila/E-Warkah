<?php

namespace App\Http\Controllers;

use App\Models\Warkah;
use App\Models\BukuTanah;

class HistoryController extends Controller
{
    public function index()
    {
        $warkah = Warkah::latest()->get();
        $buku = BukuTanah::latest()->get();

        $peminjaman = $warkah->map(fn($item) => (object) [
            'jenis' => 'Warkah',
            'borrower_unit' => $item->borrower_unit,
            'borrower_name' => $item->borrower_name,
            'borrow_date' => $item->borrow_date,
            'village' => $item->village,
            'district' => $item->district,
            'right_number' => $item->right_number,
            'return_date' => $item->return_date,
            'status' => $item->status,
        ])->merge(
                $buku->map(fn($item) => (object) [
                    'jenis' => 'Buku Tanah',
                    'borrower_unit' => $item->borrower_unit,
                    'borrower_name' => $item->borrower_name,
                    'borrow_date' => $item->borrow_date,
                    'village' => $item->village,
                    'district' => $item->district,
                    'right_number' => $item->right_number,
                    'return_date' => $item->return_date,
                    'status' => $item->status,
                ])
            )->sortByDesc('return_date')->values();

        $totalDokumen = $warkah->count() + $buku->count();
        $sedangDipinjam = $warkah->where('status', 'dipinjam')->count() + $buku->where('status', 'dipinjam')->count();
        $sudahKembali = $warkah->where('status', 'kembali')->count() + $buku->where('status', 'kembali')->count();
        $totalPeminjaman = $totalDokumen;

        return view('landing.history-peminjaman', compact(
            'peminjaman',
            'totalDokumen',
            'sedangDipinjam',
            'sudahKembali',
            'totalPeminjaman'
        ));
    }
}