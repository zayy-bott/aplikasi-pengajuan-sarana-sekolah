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
                    {{-- lokasi --}}
                    <div class="mb-4">
                        <div class="text-muted small">Lokasi Kejadian</div>
                        <div class="fw-semibold">
                            {{ $laporan->lokasi }}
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
                                <img src="{{ asset('storage/public/laporan-bukti/' . $laporan->bukti) }}" alt="Bukti Laporan" class="img-thumbnail" style="max-width: 300px; max-height: 300px;">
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