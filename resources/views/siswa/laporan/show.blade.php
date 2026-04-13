@extends('layouts.siswa')
@section('title', 'Laporan Pengaduan')
@section('content')
    <div class="card mt-3">
        <div class="card-header">
            <h5 class="card-title mb-0">
                Laporan Pengaduan
            </h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    {{-- kategori --}}
                    <div class="mb-4">
                        <div class="text-muted small">Kategori</div>
                        <div class="fw-semibold">
                            {{ $laporan->kategori->nama_kategori ?? '-' }}
                        </div>
                    </div>
                    {{-- waktu --}}
                    <div class="mb-4">
                        <div class="text-muted small">Waktu Laporan</div>
                        <div class="fw-semibold">
                            {{ $laporan->created_at->format('d F Y H:i') }}
                        </div>
                    </div>
                    {{-- lokasi --}}
                    <div class="mb-4">
                        <div class="text-muted small">Lokasi Kejadian</div>
                        <div class="fw-semibold">
                            {{ $laporan->lokasi->nama ?? '-' }}
                        </div>
                    </div>
                    {{-- barang --}}
                    <div class="mb-4">
                        <div class="text-muted small">Barang</div>
                        <div class="fw-semibold">
                            {{ $laporan->barang->nama ?? '-' }}
                        </div>
                    </div>
                    {{-- keterangan --}}
                    <div class="mb-4">
                        <div class="text-muted small">Keterangan</div>
                        <div>
                            {{ $laporan->ket }}
                        </div>
                    </div>
                    {{-- bukti foto --}}
                    @if ($laporan->bukti)
                        <div class="mb-4">
                            <div class="text-muted small">Foto/Bukti</div>
                            <div>
                                <img src="{{ asset('storage/' . $laporan->bukti) }}" alt="Bukti Laporan" class="img-thumbnail" style="max-width: 300px; max-height: 300px;">
                            </div>
                        </div>
                    @endif
                    {{-- tentang admin --}}
                    @include('siswa.laporan.tanggapan')
                    {{-- feedback --}}
                    @if ($laporan->aspirasi?->status === 'selesai')
                        @include('siswa.laporan.feedback')
                    @endif
                    <a href="{{ route('siswa.dashboard') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i>
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection