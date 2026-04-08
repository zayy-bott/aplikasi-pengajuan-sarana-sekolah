@extends('layouts.admin')
@section('title', 'Daftar Laporan dan Aspirasi')
@section('content')
    <h4 class="mb-4 mt-3">Daftar Laporan dan Aspirasi</h4>
    @if (session('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
    @endif
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.laporan.index') }}" method="GET" class="mb-3">
                <div class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label">Filter Status</label>
                        <select name="status" class="form-select" onchange="this.form.submit()">
                            <option value="">-- Semua Status --</option>
                            <option value="belum" {{ request('status') === 'belum' ? 'selected' : '' }}>Belum Diproses
                            </option>
                            <option value="proses" {{ request('status') === 'proses' ? 'selected' : '' }}>Diproses</option>
                            <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Filter Kategori</label>
                        <select name="kategori" class="form-select" onchange="this.form.submit()">
                            <option value="">-- Semua Kategori --</option>
                            @foreach ($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" {{ request('kategori') == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <a href="{{ route('admin.laporan.index') }}" class="btn  btn-secondary w-100">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
        <div class="card-body table-responsive p-0">
            @include('admin.laporan.list')
        </div>
        <div class="card-footer pb-0">
            {{ $laporan->links() }}
        </div>
    </div>
@endsection