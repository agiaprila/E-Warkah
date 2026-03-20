<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Warkah;
use App\Models\District;
use App\Models\Village;
use App\Models\Unit;

class WarkahController extends Controller
{
    public function index()
    {
        $warkah = Warkah::with('village.district', 'unit')->latest()->paginate(10);
        $districts = District::orderBy('name')->get();
        $villages = Village::orderBy('name')->get();
        $units = Unit::orderBy('name')->get();

        return view('admin.warkah', compact('warkah', 'districts', 'villages', 'units'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'unit_id' => 'required|exists:units,id',
            'borrower_name' => 'required|string|max:255',
            'applicant_name' => 'required|string|max:255',
            'right_holder_name' => 'required|string|max:255',
            'right_number' => 'required|string|max:255',
            'document_type' => 'required|string|max:255',
            'village_id' => 'required|exists:villages,id',
            'borrow_date' => 'required|date',
            'return_date' => 'nullable|date|after_or_equal:borrow_date',
            'status' => 'required|in:dipinjam,kembali',
        ]);

        Warkah::create($request->only([
            'unit_id',
            'borrower_name',
            'applicant_name',
            'right_holder_name',
            'right_number',
            'document_type',
            'village_id',
            'borrow_date',
            'return_date',
            'status',
        ]));

        return redirect()->route('admin.warkah.index')
            ->with('success', 'Data warkah berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $item = Warkah::findOrFail($id);

        $request->validate([
            'unit_id' => 'required|exists:units,id',
            'borrower_name' => 'required|string|max:255',
            'applicant_name' => 'required|string|max:255',
            'right_holder_name' => 'required|string|max:255',
            'right_number' => 'required|string|max:255',
            'document_type' => 'required|string|max:255',
            'village_id' => 'required|exists:villages,id',
            'borrow_date' => 'required|date',
            'return_date' => 'nullable|date|after_or_equal:borrow_date',
            'status' => 'required|in:dipinjam,kembali',
        ]);

        $item->update($request->only([
            'unit_id',
            'borrower_name',
            'applicant_name',
            'right_holder_name',
            'right_number',
            'document_type',
            'village_id',
            'borrow_date',
            'return_date',
            'status',
        ]));

        return redirect()->route('admin.warkah.index')
            ->with('success', 'Data berhasil diupdate.');
    }

    public function destroy($id)
    {
        Warkah::findOrFail($id)->delete();
        return redirect()->route('admin.warkah.index')
            ->with('success', 'Data berhasil dihapus.');
    }

    public function export()
    {
        $warkah = Warkah::with('village.district')->latest()->get();
        $filename = 'data-warkah-' . date('Ymd') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($warkah) {
            $file = fopen('php://output', 'w');
            fputcsv($file, [
                'No',
                'Unit Peminjam',
                'Nama Peminjam',
                'Nama Pemohon',
                'Pemegang Hak',
                'Nomor Hak',
                'Jenis Dokumen',
                'Desa',
                'Kecamatan',
                'Tgl Peminjaman',
                'Tgl Pengembalian',
                'Status',
            ]);

            foreach ($warkah as $i => $item) {
                fputcsv($file, [
                    $i + 1,
                    $item->unit->name ?? '-',
                    $item->borrower_name,
                    $item->applicant_name,
                    $item->right_holder_name,
                    $item->right_number,
                    $item->document_type,
                    $item->village->name ?? '-',
                    $item->village->district->name ?? '-',
                    $item->borrow_date,
                    $item->return_date ?? '-',
                    $item->status,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}