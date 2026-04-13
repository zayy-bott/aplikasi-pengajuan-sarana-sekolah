@extends('layouts.admin')
@section('title', 'Edit Siswa')
@section('content')
    <!-- Header Section -->
    <div class="mb-4 mt-3">
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('admin.siswa.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h3 class="mb-0">Edit Siswa</h3>
                <small class="text-muted">Perbarui data siswa</small>
            </div>
        </div>
    </div>

    <!-- Form Section -->
    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form action="{{ route('admin.siswa.update', $siswa->id) }}" method="POST" novalidate>
                        @csrf
                        @method('PUT')

                        <!-- NIS Input -->
                        <div class="mb-3">
                            <label for="nis" class="form-label">NIS <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nis') is-invalid @enderror" id="nis" name="nis" 
                                value="{{ old('nis', $siswa->nis) }}" placeholder="Nomor Induk Siswa" required>
                            @error('nis')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Nama Input -->
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Siswa <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" 
                                value="{{ old('nama', $siswa->nama) }}" placeholder="Nama lengkap siswa" required>
                            @error('nama')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Kelas Input -->
                        <div class="mb-3">
                            <label for="kelas" class="form-label">Kelas <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('kelas') is-invalid @enderror" id="kelas" name="kelas" 
                                value="{{ old('kelas', $siswa->kelas) }}" placeholder="Contoh: X-A, XI-B, XII-C" required>
                            @error('kelas')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('admin.siswa.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-lg me-2"></i>Batal
                            </a>
                            <button type="submit" class="btn" style="background-color: #ff9500; color: white;">
                                <i class="bi bi-check-lg me-2"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
