<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\LaporanPengaduan;
use Illuminate\Http\Request;
use App\Models\Aspirasi;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\Barang;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LaporanPengaduanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategori = Kategori::all();
        $lokasi = Lokasi::all();

        return view('siswa.laporan.create', compact('kategori', 'lokasi'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kategori_id'=> 'required|exists:kategoris,id',
            'lokasi_id'=> 'required|exists:lokasis,id',
            'barang_id'=> 'required|exists:barangs,id',
            'ket'=> 'required|string',
            'bukti' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = [
            'siswa_id'=>Auth::guard('siswa')->user()->id,
            'kategori_id'=> $request->kategori_id,
            'lokasi_id'=> $request->lokasi_id,
            'barang_id'=> $request->barang_id,
            'ket'=>$request->ket,
        ];

        // Handle file upload
        if ($request->hasFile('bukti')) {
            $file = $request->file('bukti');
            $filename = time() . '_' . $file->getClientOriginalName();
            // Simpan ke storage/app/public/laporan-bukti
            Storage::disk('public')->putFileAs('laporan-bukti', $file, $filename);
            $data['bukti'] = 'laporan-bukti/' . $filename;
        }

        LaporanPengaduan::create($data);

        return redirect()
        ->route('siswa.dashboard')
        ->with('success','Laporan berhasil dikirim');
    }

    /**
     * Display the specified resource.
     */
    public function show(LaporanPengaduan $laporan)
    {
        $laporan->load(['siswa', 'aspirasi', 'kategori', 'lokasi', 'barang']);

        return view('siswa.laporan.show',[
            'laporan'=> $laporan
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(LaporanPengaduan $laporanPengaduan)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, LaporanPengaduan $laporanPengaduan)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LaporanPengaduan $laporan)
    {
        $laporan->delete();

        return redirect()
        ->route('siswa.dashboard')
        ->with('success', 'Laporan berhasil dihapus.');
    }

    public function feedback(Request $request, Aspirasi $aspirasi) 
    {
        $request->validate([
            'feedback'=> 'required|integer|min:1|max:5',
        ]);

        $aspirasi->update($request->all());

        return redirect()
        ->route('siswa.dashboard')
        ->with('success','Terimakasih atas feedback Anda.');
    }
}
