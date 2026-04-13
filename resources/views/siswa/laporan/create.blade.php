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
                        <x-select label="Lokasi Kejadian" name="lokasi_id" :options="$lokasi" label-field="nama" id="lokasi_id" />

                        {{-- barang --}}
                        <div class="mb-3">
                            <label for="barang_id" class="form-label">Barang <span class="text-danger">*</span></label>
                            <select class="form-select @error('barang_id') is-invalid @enderror" id="barang_id" name="barang_id" required>
                                <option value="">-- Pilih Lokasi Terlebih Dahulu --</option>
                            </select>
                            @error('barang_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Peringatan Laporan Duplikat --}}
                        <div class="alert alert-warning alert-dismissible fade show d-none" id="duplicateWarning" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <strong>Peringatan!</strong> <span id="duplicateMessage"></span>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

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
    document.addEventListener('DOMContentLoaded', function() {
        const lokasiSelect = document.getElementById('lokasi_id');
        const barangSelect = document.getElementById('barang_id');
        const duplicateWarning = document.getElementById('duplicateWarning');
        const duplicateMessage = document.getElementById('duplicateMessage');

        // Fungsi untuk check duplikat laporan
        function checkDuplicateReport(barangId) {
            if (!barangId) {
                duplicateWarning.classList.add('d-none');
                return;
            }

            const url = `{{ route('barang.checkDuplicate', ':id') }}`.replace(':id', barangId);
            
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    if (data.hasDuplicate) {
                        duplicateMessage.textContent = `Sarana ini telah dilaporkan oleh ${data.reportedBy} pada ${data.reportedDate}. Anda tetap dapat melanjutkan laporan ini.`;
                        duplicateWarning.classList.remove('d-none');
                    } else {
                        duplicateWarning.classList.add('d-none');
                    }
                })
                .catch(error => {
                    console.error('Error checking duplicate:', error);
                });
        }

        // Fungsi untuk load barang
        function loadBarang() {
            const lokasiId = lokasiSelect.value;
            
            console.log('Lokasi dipilih:', lokasiId);
            
            if (!lokasiId) {
                barangSelect.innerHTML = '<option value="">-- Pilih Lokasi Terlebih Dahulu --</option>';
                duplicateWarning.classList.add('d-none');
                return;
            }

            // Fetch barang berdasarkan lokasi
            const url = `{{ route('barang.getByLokasi', ':id') }}`.replace(':id', lokasiId);
            console.log('Fetching dari:', url);
            
            fetch(url)
                .then(response => {
                    console.log('Response status:', response.status);
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Data diterima:', data);
                    
                    barangSelect.innerHTML = '<option value="">-- Pilih Barang --</option>';
                    
                    if (Array.isArray(data) && data.length > 0) {
                        data.forEach(barang => {
                            const option = document.createElement('option');
                            option.value = barang.id;
                            option.textContent = barang.nama;
                            barangSelect.appendChild(option);
                        });
                        console.log('Barang berhasil dimuat:', data.length);
                    } else {
                        const option = document.createElement('option');
                        option.value = '';
                        option.textContent = '-- Tidak ada barang untuk lokasi ini --';
                        option.disabled = true;
                        barangSelect.appendChild(option);
                    }
                    duplicateWarning.classList.add('d-none');
                })
                .catch(error => {
                    console.error('Error loading barang:', error);
                    barangSelect.innerHTML = '<option value="">-- Error Loading Barang: ' + error.message + ' --</option>';
                });
        }

        // Attach event listeners
        if (lokasiSelect) {
            lokasiSelect.addEventListener('change', loadBarang);
            console.log('Event listener attached ke lokasi_id');
        } else {
            console.error('Element lokasi_id tidak ditemukan!');
        }

        if (barangSelect) {
            barangSelect.addEventListener('change', function(e) {
                checkDuplicateReport(e.target.value);
            });
            console.log('Event listener attached ke barang_id');
        }

        // Handle file upload preview
        const buktiInput = document.getElementById('bukti');
        if (buktiInput) {
            buktiInput.addEventListener('change', function(e) {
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
        }
    });
</script>