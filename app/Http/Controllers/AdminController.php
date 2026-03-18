<?php
namespace App\Http\Controllers;
use App\Models\Warkah;
use App\Models\BukuTanah;
use App\Models\Unit;

class AdminController extends Controller
{
    public function dashboard()
    {
        $warkah = Warkah::with('village.district')->latest()->get();
        $buku   = BukuTanah::with('village.district')->latest()->get();

        // Gabungkan kedua koleksi dengan field yang seragam
        $peminjaman = $warkah->map(fn($item) => (object)[
            'id'           => $item->id,
            'jenis'        => 'Warkah',
            'borrower_unit' => $item->unit->name ?? '-',
            'borrower_name'=> $item->borrower_name,
            'borrow_date'  => $item->borrow_date,
            'village'      => $item->village->name ?? '-',
            'district'     => $item->village->district->name ?? '-',
            'right_number' => $item->right_number,
            'return_date'  => $item->return_date,
            'status'       => $item->status,
        ])->merge(
            $buku->map(fn($item) => (object)[
                'id'           => $item->id,
                'jenis'        => 'Buku Tanah',
                'borrower_unit'=> $item->unit_id->name ?? '-',
                'borrower_name'=> $item->borrower_name,
                'borrow_date'  => $item->borrow_date,
                'village'      => $item->village->name ?? '-',
                'district'     => $item->village->district->name ?? '-',
                'right_number' => $item->right_number,
                'return_date'  => $item->return_date,
                'status'       => $item->status,
            ])
        )->sortByDesc('borrow_date')->values();

        $totalDokumen   = $warkah->count() + $buku->count();
        $sedangDipinjam = $warkah->where('status', 'dipinjam')->count() + $buku->where('status', 'dipinjam')->count();
        $sudahKembali   = $warkah->where('status', 'kembali')->count()  + $buku->where('status', 'kembali')->count();
        $totalPeminjaman= $totalDokumen;

        return view('admin.dashboard', compact(
            'peminjaman',
            'totalDokumen',
            'sedangDipinjam',
            'sudahKembali',
            'totalPeminjaman'
        ));
    }
}