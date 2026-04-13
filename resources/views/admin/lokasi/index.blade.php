@extends('layouts.admin')
@section('title', 'Lokasi')
@section('content')
    <h4 class="mb-3 mt-3">Lokasi</h4>

    <div class="card mb-3">
        <div class="card-body">
            <a href="{{ route('admin.lokasi.create') }}" class="btn btn-primary mb-3">
                + Tambah Lokasi
            </a>

            @if (session('success'))
                <div class="alert alert-success mt-3">
                    {{ session('success') }}
                </div>
            @endif
        </div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Nama Lokasi</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($lokasi as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>
                                <a href="{{ route('admin.lokasi.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('admin.lokasi.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus lokasi ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>

                        @empty
                        <tr>
                            <td colspan="3" class="text-center">Data kosong</td>
                        </tr>
                        @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer pb-0">
            {{ $lokasi->links() }}
        </div>
    </div>
@endsection
