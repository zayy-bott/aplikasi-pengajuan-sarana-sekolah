@extends('layouts.admin')
@section('title', 'Edit Admin')
@section('content')
    <!-- Header Section -->
    <div class="mb-4 mt-3">
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('admin.admin.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h3 class="mb-0">Edit Admin</h3>
                <small class="text-muted">Perbarui data admin</small>
            </div>
        </div>
    </div>

    <!-- Form Section -->
    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form action="{{ route('admin.admin.update', $admin->id) }}" method="POST" novalidate>
                        @csrf
                        @method('PUT')

                        <!-- Nama Input -->
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Admin <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" 
                                value="{{ old('nama', $admin->nama) }}" placeholder="Nama lengkap admin" required>
                            @error('nama')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Username Input -->
                        <div class="mb-3">
                            <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" 
                                value="{{ old('username', $admin->username) }}" placeholder="Username (minimal 5 karakter)" required>
                            @error('username')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                            <small class="text-muted d-block mt-1">
                                <i class="bi bi-info-circle"></i> Username harus unik dan minimal 5 karakter
                            </small>
                        </div>

                        <!-- Password Input -->
                        <div class="mb-3">
                            <label for="password" class="form-label">Password <span class="text-muted">(Kosongkan jika tidak ingin mengubah)</span></label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" 
                                placeholder="Password (minimal 8 karakter)">
                            @error('password')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                            <small class="text-muted d-block mt-1">
                                <i class="bi bi-info-circle"></i> Password minimal 8 karakter
                            </small>
                        </div>

                        <!-- Password Confirmation Input -->
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                            <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" 
                                id="password_confirmation" name="password_confirmation" placeholder="Ulangi password">
                            @error('password_confirmation')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('admin.admin.index') }}" class="btn btn-outline-secondary">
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
