@extends('layouts.admin')
@section('content')
    <div class="row g-3 mb-4 mt-3">
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Total Siswa</div>
                    <h3>{{ $totalSiswa ?? 0}}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Total Laporan</div>
                    <h3>{{ $totalLaporan ?? 0}}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Laporan Belum Diproses</div>
                    <h3>{{ $laporanBelumProses ?? 0}}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Laporan Proses</div>
                    <h3>{{ $laporanProses ?? 0}}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Laporan Selesai</div>
                    <h3>{{ $laporanSelesai ?? 0}}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        {{-- Laporan Belum Diproses --}}
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="card-title mb-0">Laporan Belum Diproses</h5>
                </div>
                <div class="card-body p-0">
                    @if($laporanBelumProsesDetail->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th>Siswa</th>
                                        <th>Kategori</th>
                                        <th>Waktu</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($laporanBelumProsesDetail as $laporan)
                                        <tr>
                                            <td>{{ $laporan->siswa->nama ?? '-' }}</td>
                                            <td><small>{{ $laporan->kategori->nama_kategori ?? '-' }}</small></td>
                                            <td><small>{{ $laporan->created_at->format('d M Y H:i') }}</small></td>
                                            <td>
                                                <a href="{{ route('admin.laporan.show', $laporan->id) }}" class="btn btn-sm btn-primary">
                                                    Detail
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-3 text-center text-muted">
                            Semua laporan sudah diproses
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Siswa Yang Melaporkan Per Bulan --}}
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="card-title mb-0">Siswa Yang Melaporkan Per Bulan</h5>
                </div>
                <div class="card-body">
                    @if($siswaMelaporPerBulan->count() > 0)
                        <table class="table table-sm table-striped">
                            <thead>
                                <tr>
                                    <th>Bulan</th>
                                    <th>Jumlah Siswa</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($siswaMelaporPerBulan as $item)
                                    <tr>
                                        <td>{{ $item->bulan_text }}</td>
                                        <td>
                                            <span class="badge bg-primary">{{ $item->jumlah_siswa }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="text-center text-muted py-3">
                            Belum ada laporan
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @include('admin.list-laporan')
@endsection