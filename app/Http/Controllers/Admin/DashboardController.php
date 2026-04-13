<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LaporanPengaduan;
use App\Models\Siswa;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSiswa = Siswa::count();
        $totalLaporan = LaporanPengaduan::count();

        // Laporan belum diproses
        $laporanBelumProses = LaporanPengaduan::whereDoesntHave('aspirasi')
            ->orWhereHas('aspirasi', function($q) {
                $q->whereNull('status');
            })->count();

        $laporanProses = LaporanPengaduan::whereHas('aspirasi', function($q) {
            $q->where('status', 'proses');
        })->count();

        $laporanSelesai = LaporanPengaduan::whereHas('aspirasi', function($q) {
            $q->where('status', 'selesai');
        })->count();

        // Laporan belum diproses (untuk detail list)
        $laporanBelumProsesDetail = LaporanPengaduan::with(['siswa', 'kategori', 'lokasi', 'barang', 'aspirasi'])
            ->whereDoesntHave('aspirasi')
            ->orWhereHas('aspirasi', function($q) {
                $q->whereNull('status');
            })
            ->latest()
            ->take(5)
            ->get();

        // Siswa yang melaporkan per bulan (bulan saat ini dan 5 bulan sebelumnya)
        $siswaMelaporPerBulan = LaporanPengaduan::selectRaw('YEAR(created_at) as tahun, MONTH(created_at) as bulan, COUNT(DISTINCT siswa_id) as jumlah_siswa')
            ->where('created_at', '>=', Carbon::now()->subMonths(5))
            ->groupByRaw('YEAR(created_at), MONTH(created_at)')
            ->orderByRaw('YEAR(created_at) DESC, MONTH(created_at) DESC')
            ->get()
            ->map(function($item) {
                $item->bulan_text = Carbon::createFromDate($item->tahun, $item->bulan, 1)->Format('F Y');
                return $item;
            });

        $laporanTerbaru = LaporanPengaduan::with(['siswa', 'kategori', 'aspirasi'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalSiswa',
            'totalLaporan',
            'laporanBelumProses',
            'laporanProses',
            'laporanSelesai',
            'laporanBelumProsesDetail',
            'siswaMelaporPerBulan',
            'laporanTerbaru'
        ));
    }
}

