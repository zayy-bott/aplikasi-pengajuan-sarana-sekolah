<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LaporanPengaduan;
use App\Models\Aspirasi;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Display daily report
     */
    public function daily(Request $request)
    {
        $date = $request->get('date', now()->format('Y-m-d'));
        $selectedDate = Carbon::createFromFormat('Y-m-d', $date);

        // Daily report for laporan
        $laporanDaily = LaporanPengaduan::whereDate('created_at', $date)
            ->with(['siswa', 'kategori', 'lokasi', 'aspirasi'])
            ->get();

        // Daily statistics
        $laporanCount = $laporanDaily->count();
        $aspiratsiCount = Aspirasi::whereDate('created_at', $date)->count();

        // Status breakdown for daily - calculate from loaded data
        $statusBreakdown = collect();
        foreach ($laporanDaily as $laporan) {
            $status = $laporan->aspirasi->status ?? 'belum';
            $statusBreakdown->put(
                $status,
                ($statusBreakdown->get($status, 0) + 1)
            );
        }

        // Category breakdown for daily
        $categoryBreakdown = $laporanDaily->groupBy('kategori_id')
            ->map(function ($group) {
                $kategoriId = $group->first()->kategori_id;
                $kategori = $group->first()->kategori;
                return [
                    'name' => $kategori->nama_kategori ?? 'Tidak Ada',
                    'count' => $group->count(),
                ];
            })->values();

        return view('admin.report.daily', compact(
            'date',
            'selectedDate',
            'laporanDaily',
            'laporanCount',
            'aspiratsiCount',
            'statusBreakdown',
            'categoryBreakdown'
        ));
    }

    /**
     * Display monthly report
     */
    public function monthly(Request $request)
    {
        $yearMonth = $request->get('month', now()->format('Y-m'));
        list($year, $month) = explode('-', $yearMonth);

        $startDate = Carbon::createFromDate($year, $month, 1);
        $endDate = $startDate->clone()->endOfMonth();

        // Monthly report for laporan
        $laporanMonthly = LaporanPengaduan::whereBetween('created_at', [$startDate, $endDate])
            ->with(['siswa', 'kategori', 'lokasi', 'aspirasi'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Monthly statistics
        $laporanCount = $laporanMonthly->count();
        $aspiratsiCount = Aspirasi::whereBetween('created_at', [$startDate, $endDate])->count();

        // Daily breakdown
        $dailyBreakdown = $laporanMonthly->groupBy(function ($item) {
            return $item->created_at->format('Y-m-d');
        })->map(function ($group) {
            return (object)[
                'date' => $group->first()->created_at->format('Y-m-d'),
                'total' => $group->count(),
            ];
        })->sortBy('date')->values();

        // Status breakdown for monthly - calculate from loaded data
        $statusBreakdown = collect();
        foreach ($laporanMonthly as $laporan) {
            $status = $laporan->aspirasi->status ?? 'belum';
            $statusBreakdown->put(
                $status,
                ($statusBreakdown->get($status, 0) + 1)
            );
        }
        // Convert to array format
        $statusBreakdown = $statusBreakdown->map(function ($count, $status) {
            return [
                'status' => $status,
                'count' => $count,
            ];
        })->values();

        // Category breakdown for monthly
        $categoryBreakdown = $laporanMonthly->groupBy('kategori_id')
            ->map(function ($group) {
                return [
                    'name' => $group->first()->kategori->nama_kategori ?? 'Tidak Ada',
                    'count' => $group->count(),
                ];
            })->values();

        return view('admin.report.monthly', compact(
            'yearMonth',
            'startDate',
            'endDate',
            'laporanMonthly',
            'laporanCount',
            'aspiratsiCount',
            'dailyBreakdown',
            'statusBreakdown',
            'categoryBreakdown'
        ));
    }

    /**
     * Export daily report to CSV
     */
    public function exportDaily(Request $request)
    {
        $date = $request->get('date', now()->format('Y-m-d'));
        $laporanDaily = LaporanPengaduan::whereDate('created_at', $date)
            ->with(['siswa', 'kategori', 'lokasi'])
            ->get();

        $filename = 'laporan_harian_' . $date . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => "attachment; filename=$filename",
        ];

        $callback = function () use ($laporanDaily) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['No', 'Nama Siswa', 'Kategori', 'Lokasi', 'Keterangan', 'Tanggal', 'Status']);

            $counter = 1;
            foreach ($laporanDaily as $item) {
                fputcsv($file, [
                    $counter++,
                    $item->siswa->nama ?? '-',
                    $item->kategori->nama_kategori ?? '-',
                    $item->lokasi->nama_lokasi ?? '-',
                    $item->ket,
                    $item->created_at->format('Y-m-d H:i'),
                    $item->aspirasi->status ?? '-',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export monthly report to CSV
     */
    public function exportMonthly(Request $request)
    {
        $yearMonth = $request->get('month', now()->format('Y-m'));
        list($year, $month) = explode('-', $yearMonth);

        $startDate = Carbon::createFromDate($year, $month, 1);
        $endDate = $startDate->clone()->endOfMonth();

        $laporanMonthly = LaporanPengaduan::whereBetween('created_at', [$startDate, $endDate])
            ->with(['siswa', 'kategori', 'lokasi'])
            ->orderBy('created_at', 'desc')
            ->get();

        $filename = 'laporan_bulanan_' . $yearMonth . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => "attachment; filename=$filename",
        ];

        $callback = function () use ($laporanMonthly) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['No', 'Nama Siswa', 'Kategori', 'Lokasi', 'Keterangan', 'Tanggal', 'Status']);

            $counter = 1;
            foreach ($laporanMonthly as $item) {
                fputcsv($file, [
                    $counter++,
                    $item->siswa->nama ?? '-',
                    $item->kategori->nama_kategori ?? '-',
                    $item->lokasi->nama_lokasi ?? '-',
                    $item->ket,
                    $item->created_at->format('Y-m-d H:i'),
                    $item->aspirasi->status ?? '-',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
