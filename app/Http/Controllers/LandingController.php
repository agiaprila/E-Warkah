<?php
namespace App\Http\Controllers;
use App\Models\Warkah;
use App\Models\BukuTanah;

class LandingController extends Controller
{
    public function index()
    {
        $warkah = Warkah::with('village.district', 'unit')->latest()->get();
        $buku   = BukuTanah::with('village.district', 'unit')->latest()->get();

        $peminjaman = $warkah->map(fn($item) => (object)[
            'jenis'         => 'Warkah',
            'borrower_unit' => $item->unit->name ?? '-',  // string langsung
            'borrower_name' => $item->borrower_name,
            'right_number'  => $item->right_number,
            'village'       => $item->village->name ?? '-',
            'district'      => $item->village->district->name ?? '-',
            'borrow_date'   => $item->borrow_date,
            'return_date'   => $item->return_date,
            'status'        => $item->status,
        ])->merge(
            $buku->map(fn($item) => (object)[
                'jenis'         => 'Buku Tanah',
                'borrower_unit' => $item->unit->name ?? '-',  // sama
                'borrower_name' => $item->borrower_name,
                'right_number'  => $item->right_number,
                'village'       => $item->village->name ?? '-',
                'district'      => $item->village->district->name ?? '-',
                'borrow_date'   => $item->borrow_date,
                'return_date'   => $item->return_date,
                'status'        => $item->status,
            ])
        )->sortByDesc('borrow_date')->values();

        $totalDokumen   = $warkah->count() + $buku->count();
        $sedangDipinjam = $warkah->where('status','dipinjam')->count() + $buku->where('status','dipinjam')->count();
        $sudahKembali   = $warkah->where('status','kembali')->count()  + $buku->where('status','kembali')->count();

        return view('landing.index', compact(
            'peminjaman', 'totalDokumen', 'sedangDipinjam', 'sudahKembali'
        ));
    }
}