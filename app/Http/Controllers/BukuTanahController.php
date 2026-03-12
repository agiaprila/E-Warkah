<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BukuTanah;

class BukuTanahController extends Controller
{
    public function index()
    {
        $buku = BukuTanah::latest()->get();
        return view('admin.buku-tanah', compact('buku'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'unit_pinjaman'        => 'required|string',
            'nama_peminjam'        => 'required|string|max:255',
            'tanggal_peminjaman'   => 'required|date',
            'desa'                 => 'required|string|max:255',
            'kecamatan'            => 'required|string|max:255',
            'nomor_hak'            => 'required|string|max:255',
            'tanggal_pengembalian' => 'nullable|date',
            'status'               => 'required|in:dipinjam,kembali',
        ]);

        BukuTanah::create($request->all());

        return redirect()->route('admin.buku.index')
                         ->with('success', 'Data buku tanah berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
        {
            $item = BukuTanah::findOrFail($id);
            $request->validate([
                'unit_pinjaman'        => 'required|string',
                'nama_peminjam'        => 'required|string|max:255',
                'tanggal_peminjaman'   => 'required|date',
                'desa'                 => 'required|string|max:255',
                'kecamatan'            => 'required|string|max:255',
                'nomor_hak'            => 'required|string|max:255',
                'tanggal_pengembalian' => 'nullable|date',
                'status'               => 'required|in:dipinjam,kembali',
            ]);
            $item->update($request->all());
            return redirect()->route('admin.buku.index')->with('success', 'Data berhasil diupdate.');
        }

        public function destroy($id)
        {
            BukuTanah::findOrFail($id)->delete();
            return redirect()->route('admin.buku.index')->with('success', 'Data berhasil dihapus.');
        }

        public function export()
        {
            $buku = BukuTanah::latest()->get();
            $filename = 'data-buku-tanah-' . date('Ymd') . '.csv';

            $headers = [
                'Content-Type'        => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"$filename\"",
            ];

            $callback = function() use ($buku) {
                $file = fopen('php://output', 'w');
                // Header kolom
                fputcsv($file, ['No','Unit Pinjaman','Nama Peminjam','Tgl Peminjaman','Desa','Kecamatan','Nomor Hak','Tgl Pengembalian','Status']);
                foreach ($buku as $i => $item) {
                    fputcsv($file, [
                        $i + 1,
                        $item->unit_pinjaman,
                        $item->nama_peminjam,
                        $item->tanggal_peminjaman,
                        $item->desa,
                        $item->kecamatan,
                        $item->nomor_hak,
                        $item->tanggal_pengembalian ?? '-',
                        $item->status,
                    ]);
                }
                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }
}