@extends('layouts.admin')
@section('title', 'Laporan Harian')
@section('content')
    <!-- Header Section -->
    <div class="mb-4 mt-3">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-calendar-day" style="font-size: 2rem; color: #ff9500;"></i>
            <div>
                <h3 class="mb-0">Laporan Harian</h3>
                <small class="text-muted">Lihat laporan dan aspirasi berdasarkan tanggal</small>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.report.daily') }}">
                        <div class="mb-3">
                            <label for="date" class="form-label">Pilih Tanggal</label>
                            <input type="date" id="date" name="date" class="form-control" 
                                value="{{ $date }}" onchange="this.form.submit()">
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
                            <p class="mb-2 opacity-75">Belum Diproses</p>
                            <h3 class="mb-0">{{ $statusBreakdown->get('belum', 0) }}</h3>
                        </div>
                        <i class="bi bi-clock-history" style="font-size: 2rem; opacity: 0.5;"></i>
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
                            <h3 class="mb-0">{{ $statusBreakdown->get('selesai', 0) }}</h3>
                        </div>
                        <i class="bi bi-check-circle" style="font-size: 2rem; opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Category Breakdown -->
    <div class="row mb-4">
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
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($categoryBreakdown as $category)
                                        <tr>
                                            <td>{{ $category['name'] }}</td>
                                            <td class="text-end">
                                                <span class="badge bg-warning text-dark">{{ $category['count'] }}</span>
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
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom" style="border-bottom-color: #ff9500 !important;">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">
                            <i class="bi bi-file-earmark-arrow-down me-2" style="color: #ff9500;"></i>
                            Export Data
                        </h6>
                    </div>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-3">Unduh laporan harian dalam format CSV</p>
                    <a href="{{ route('admin.report.export-daily', ['date' => $date]) }}" class="btn btn-sm" style="background-color: #ff9500; color: white; width: 100%;">
                        <i class="bi bi-download me-2"></i>Download CSV
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom" style="border-bottom-color: #ff9500 !important;">
            <h6 class="mb-0">
                <i class="bi bi-list-check me-2" style="color: #ff9500;"></i>
                Detail Laporan Tanggal {{ $selectedDate->format('d M Y') }}
            </h6>
        </div>
        <div class="card-body p-0">
            @if ($laporanDaily->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="50" class="text-center">#</th>
                                <th>Siswa</th>
                                <th>Kategori</th>
                                <th>Lokasi</th>
                                <th>Keterangan</th>
                                <th width="100" class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($laporanDaily as $item)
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
                                        <small>{{ Str::limit($item->ket, 50) }}</small>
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
                    <p class="text-muted small">Tidak ada laporan atau aspirasi pada tanggal ini</p>
                </div>
            @endif
        </div>
    </div>
@endsection
