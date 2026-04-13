<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Lokasi;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $lokasi = Lokasi::with('barangs')->get();
        return view('admin.barang.index', compact('lokasi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $lokasi = Lokasi::all();
        return view('admin.barang.create', compact('lokasi'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'lokasi_id' => 'required|exists:lokasis,id',
        ]);

        Barang::create($request->all());

        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Barang $barang)
    {
        $lokasi = Lokasi::all();
        return view('admin.barang.edit', compact('barang', 'lokasi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'lokasi_id' => 'required|exists:lokasis,id',
        ]);

        $barang->update($request->all());

        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Barang $barang)
    {
        $barang->delete();

        return back()->with('success', 'Barang berhasil dihapus');
    }

    /**
     * Get barang by lokasi (for AJAX)
     */
    public function getByLokasi($lokasiId)
    {
        $barangs = Barang::where('lokasi_id', $lokasiId)->get(['id', 'nama']);
        return response()->json($barangs);
    }

    /**
     * Check if barang has been reported by another student (for validation)
     */
    public function checkDuplicateReport($barangId)
    {
        $currentSiswaId = auth('siswa')->user()->id ?? null;

        if (!$currentSiswaId) {
            return response()->json(['hasDuplicate' => false, 'reportedBy' => null]);
        }

        // Cek apakah barang ini sudah dilaporkan oleh siswa lain
        $existingReport = \App\Models\LaporanPengaduan::where('barang_id', $barangId)
            ->where('siswa_id', '!=', $currentSiswaId)
            ->with('siswa')
            ->first();

        if ($existingReport) {
            return response()->json([
                'hasDuplicate' => true,
                'reportedBy' => $existingReport->siswa->nama ?? 'Siswa Lain',
                'reportedDate' => $existingReport->created_at->format('d-m-Y H:i')
            ]);
        }

        return response()->json(['hasDuplicate' => false, 'reportedBy' => null]);
    }
}
