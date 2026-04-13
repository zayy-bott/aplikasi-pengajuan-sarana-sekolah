@extends('layouts.admin')
@section('title', 'Laporan Bulanan')
@section('content')
    <!-- Header Section -->
    <div class="mb-4 mt-3">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-calendar-month" style="font-size: 2rem; color: #ff9500;"></i>
            <div>
                <h3 class="mb-0">Laporan Bulanan</h3>
                <small class="text-muted">Lihat laporan dan aspirasi berdasarkan bulan</small>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.report.monthly') }}">
                        <div class="mb-3">
                            <label for="month" class="form-label">Pilih Bulan</label>
                            <input type="month" id="month" name="month" class="form-control" 
                                value="{{ $yearMonth }}" onchange="this.form.submit()">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Section -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-gradient" style="background: linear-gradient(135deg, #ff9500, #ff6b00);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-2 opacity-75">Total Laporan</p>
                            <h3 class="mb-0">{{ $laporanCount }}</h3>
                        </div>
                        <i class="bi bi-file-earmark-text" style="font-size: 2rem; opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-gradient" style="background: linear-gradient(135deg, #28a745, #20c997);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-2 opacity-75">Total Aspirasi</p>
                            <h3 class="mb-0">{{ $aspiratsiCount }}</h3>
                        </div>
                        <i class="bi bi-chat-dots" style="font-size: 2rem; opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-gradient" style="background: linear-gradient(135deg, #0d6efd, #0dcaf0);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-2 opacity-75">Rata-rata Per Hari</p>
                            <h3 class="mb-0">{{ $laporanCount > 0 ? round($laporanCount / $endDate->day) : 0 }}</h3>
                        </div>
                        <i class="bi bi-graph-up" style="font-size: 2rem; opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-gradient" style="background: linear-gradient(135deg, #6f42c1, #b537f2);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-2 opacity-75">Selesai</p>
                            <h3 class="mb-0">{{ count(array_filter($statusBreakdown->toArray(), fn($item) => $item['status'] === 'selesai')) > 0 ? $statusBreakdown->firstWhere('status', 'selesai')['count'] ?? 0 : 0 }}</h3>
                        </div>
                        <i class="bi bi-check-circle" style="font-size: 2rem; opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Breakdown Section -->
    <div class="row mb-4">
        <!-- Daily Breakdown Chart -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom" style="border-bottom-color: #ff9500 !important;">
                    <h6 class="mb-0">
                        <i class="bi bi-graph-up me-2" style="color: #ff9500;"></i>
                        Laporan Per Hari
                    </h6>
                </div>
                <div class="card-body">
                    @if ($dailyBreakdown->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tanggal</th>
                                        <th class="text-end">Jumlah</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($dailyBreakdown as $daily)
                                        <tr>
                                            <td>
                                                <a href="{{ route('admin.report.daily', ['date' => $daily->date]) }}" class="text-decoration-none">
                                                    {{ \Carbon\Carbon::parse($daily->date)->format('d M Y') }}
                                                </a>
                                            </td>
                                            <td class="text-end">
                                                <span class="badge bg-warning text-dark">{{ $daily->total }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-inbox" style="font-size: 2rem; opacity: 0.5;"></i>
                            <p class="mt-2">Belum ada data</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Category Breakdown -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom" style="border-bottom-color: #ff9500 !important;">
                    <h6 class="mb-0">
                        <i class="bi bi-pie-chart me-2" style="color: #ff9500;"></i>
                        Laporan per Kategori
                    </h6>
                </div>
                <div class="card-body">
                    @if ($categoryBreakdown->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th>Kategori</th>
                                        <th class="text-end">Jumlah</th>
                                        <th class="text-end">%</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($categoryBreakdown as $category)
                                        <tr>
                                            <td>{{ $category['name'] }}</td>
                                            <td class="text-end">
                                                <span class="badge bg-warning text-dark">{{ $category['count'] }}</span>
                                            </td>
                                            <td class="text-end">
                                                <small class="text-muted">{{ $laporanCount > 0 ? round(($category['count'] / $laporanCount) * 100) : 0 }}%</small>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-inbox" style="font-size: 2rem; opacity: 0.5;"></i>
                            <p class="mt-2">Belum ada data</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Status Breakdown -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom" style="border-bottom-color: #ff9500 !important;">
                    <h6 class="mb-0">
                        <i class="bi bi-clock-history me-2" style="color: #ff9500;"></i>
                        Status Laporan
                    </h6>
                </div>
                <div class="card-body">
                    @if ($statusBreakdown->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th>Status</th>
                                        <th class="text-end">Jumlah</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($statusBreakdown as $status)
                                        <tr>
                                            <td>
                                                @if ($status['status'] === 'selesai')
                                                    <span class="badge bg-success">Selesai</span>
                                                @elseif ($status['status'] === 'proses')
                                                    <span class="badge bg-warning text-dark">Diproses</span>
                                                @else
                                                    <span class="badge bg-secondary">Belum Diproses</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <strong>{{ $status['count'] }}</strong>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-inbox" style="font-size: 2rem; opacity: 0.5;"></i>
                            <p class="mt-2">Belum ada data</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Export -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom" style="border-bottom-color: #ff9500 !important;">
                    <h6 class="mb-0">
                        <i class="bi bi-file-earmark-arrow-down me-2" style="color: #ff9500;"></i>
                        Export Data
                    </h6>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-3">Unduh laporan bulanan dalam format CSV</p>
                    <div class="d-grid">
                        <a href="{{ route('admin.report.export-monthly', ['month' => $yearMonth]) }}" class="btn btn-sm" style="background-color: #ff9500; color: white;">
                            <i class="bi bi-download me-2"></i>Download CSV
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detail Data Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom" style="border-bottom-color: #ff9500 !important;">
            <h6 class="mb-0">
                <i class="bi bi-list-check me-2" style="color: #ff9500;"></i>
                Detail Laporan Bulan {{ $startDate->format('F Y') }}
            </h6>
        </div>
        <div class="card-body p-0">
            @if ($laporanMonthly->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="50" class="text-center">#</th>
                                <th>Siswa</th>
                                <th>Kategori</th>
                                <th>Lokasi</th>
                                <th>Tanggal</th>
                                <th width="100" class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($laporanMonthly as $item)
                                <tr class="align-middle">
                                    <td class="text-center text-muted">
                                        <small>{{ $loop->iteration }}</small>
                                    </td>
                                    <td>
                                        <strong>{{ $item->siswa->nama ?? '-' }}</strong>
                                        <br>
                                        <small class="text-muted">
                                            {{ $item->siswa->nis ?? '-' }}
                                        </small>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark">
                                            {{ $item->kategori->nama_kategori ?? '-' }}
                                        </span>
                                    </td>
                                    <td>{{ $item->lokasi->nama_lokasi ?? '-' }}</td>
                                    <td>
                                        <small>{{ $item->created_at->format('d M Y H:i') }}</small>
                                    </td>
                                    <td class="text-center">
                                        @if ($item->aspirasi)
                                            @if ($item->aspirasi->status === 'selesai')
                                                <span class="badge bg-success">Selesai</span>
                                            @elseif ($item->aspirasi->status === 'proses')
                                                <span class="badge bg-warning text-dark">Diproses</span>
                                            @else
                                                <span class="badge bg-secondary">Belum</span>
                                            @endif
                                        @else
                                            <span class="badge bg-light text-dark">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <div style="font-size: 3rem; color: #ccc; margin-bottom: 1rem;">
                        <i class="bi bi-inbox"></i>
                    </div>
                    <h5 class="text-muted mb-1">Belum ada laporan</h5>
                    <p class="text-muted small">Tidak ada laporan atau aspirasi pada bulan ini</p>
                </div>
            @endif
        </div>
    </div>
@endsection
