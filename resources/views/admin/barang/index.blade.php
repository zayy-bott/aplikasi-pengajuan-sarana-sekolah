@extends('layouts.admin')
@section('title', 'Barang per Lokasi')
@section('content')
    <h4 class="mb-3 mt-3">Barang per Lokasi</h4>

    <div class="card mb-3">
        <div class="card-body">
            <a href="{{ route('admin.barang.create') }}" class="btn btn-primary mb-3">
                + Tambah Barang
            </a>

            @if (session('success'))
                <div class="alert alert-success mt-3">
                    {{ session('success') }}
                </div>
            @endif
        </div>
    </div>

    @forelse ($lokasi as $item)
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="mb-0">{{ $item->nama }}</h5>
            </div>
            <div class="card-body p-0">
                @if ($item->barangs->count() > 0)
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th width="50">No</th>
                                <th>Nama Barang</th>
                                <th width="150">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($item->barangs as $barang)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $barang->nama }}</td>
                                    <td>
                                        <a href="{{ route('admin.barang.edit', $barang->id) }}" class="btn btn-sm btn-warning">
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.barang.destroy', $barang->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus barang ini?')">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="p-3 text-center text-muted">
                        Tidak ada barang untuk lokasi ini
                    </div>
                @endif
            </div>
        </div>
    @empty
        <div class="alert alert-info">Belum ada lokasi. <a href="{{ route('admin.lokasi.index') }}">Buat lokasi terlebih dahulu</a></div>
    @endforelse
@endsection
