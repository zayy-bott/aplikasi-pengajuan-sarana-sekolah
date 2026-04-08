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
                    <form action="{{ route('siswa.laporan.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        {{-- Kategori --}}
                        <x-select label="Kategori" name="kategori_id" :options="$kategori" label-field="nama_kategori" />

                        {{-- lokasi --}}
                        <x-input label="Lokasi Kejadian" name="lokasi" placeholder="Contoh: Ruang Kelas X RPL A" />

                        {{-- keterangan --}}
                        <x-textarea label="Keterangan" name="ket" placeholder="Masukkan Keterangan..." rows="5" />

                        {{-- bukti/foto --}}
                        <div class="mb-3">
                            <label for="bukti" class="form-label">Lampirkan Foto/Bukti <span class="text-muted">(Opsional)</span></label>
                            <input type="file" class="form-control @error('bukti') is-invalid @enderror" id="bukti" name="bukti" accept="image/*">
                            <small class="d-block mt-2 text-muted">
                                <i class="bi bi-info-circle"></i> Ukuran maksimal 2MB. Format: JPG, PNG, GIF
                            </small>
                            @error('bukti')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <div id="preview" class="mt-2"></div>
                        </div>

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

<script>
    document.getElementById('bukti').addEventListener('change', function(e) {
        const preview = document.getElementById('preview');
        const file = e.target.files[0];
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                preview.innerHTML = '<img src="' + event.target.result + '" class="img-thumbnail" style="max-width: 200px; max-height: 200px;">';
            };
            reader.readAsDataURL(file);
        } else {
            preview.innerHTML = '';
        }
    });
</script>