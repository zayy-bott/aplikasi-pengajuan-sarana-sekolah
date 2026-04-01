@extends('layouts.siswa')
@section('title', 'Buat Laporan Pengaduan')
@section('content')
    <div class="card mt-5">
        <div class="card-header">
            <h5 class="card-title">
                Buat Laporan Pengaduan
            </h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <form action="{{ route('siswa.laporan.store') }}" method="POST">
                        @csrf
                        {{-- Kategori --}}
                        <x-select label="Kategori" name="kategori_id" :options="$kategori" label-field="nama_kategori" />

                        {{-- lokasi --}}
                        <x-input label="Lokasi Kejadian" name="lokasi" placeholder="Contoh: Ruang Kelas X RPL A" />

                        {{-- keterangan --}}
                        <x-textarea label="Keterangan" name="ket" placeholder="Masukkan Keterangan..." rows="5" />

                        <div class="d-grid gap-2">
                            <button class="btn btn-primary">
                                <i class="bi bi-send"></i>
                                Kirim Laporan
                            </button>
                            <a href="{{ route('siswa.dashboard') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i>
                                Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection