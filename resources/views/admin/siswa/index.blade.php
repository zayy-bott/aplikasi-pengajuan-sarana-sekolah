@extends('layouts.admin')
@section('title', 'Siswa')
@section('content')
    <!-- Header Section -->
    <div class="mb-4 mt-3">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-people-fill" style="font-size: 2rem; color: #ff9500;"></i>
            <div>
                <h3 class="mb-0">Daftar Siswa</h3>
                <small class="text-muted">Kelola dan lihat data siswa yang terdaftar</small>
            </div>
        </div>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong><i class="bi bi-check-circle me-2"></i>Berhasil!</strong> {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($message = Session::get('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong><i class="bi bi-exclamation-circle me-2"></i>Gagal!</strong> {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Table Section -->
    <div class="card border-0 shadow-sm">
        <!-- Table Header -->
        <div class="card-header bg-white border-bottom-2" style="border-bottom: 2px solid #ff9500;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">
                        <i class="bi bi-list-check me-2" style="color: #ff9500;"></i>
                        Data Siswa Terdaftar
                    </h6>
                    <small class="text-muted">{{ $siswa->total() }} siswa</small>
                </div>
                <a href="{{ route('admin.siswa.create') }}" class="btn btn-sm" style="background-color: #ff9500; color: white;">
                    <i class="bi bi-plus-lg me-2"></i>Tambah Siswa
                </a>
            </div>
        </div>

        <!-- Table Body -->
        <div class="card-body p-0">
            @if($siswa->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="50" class="text-center">
                                    <strong>#</strong>
                                </th>
                                <th width="120">
                                    <strong>NIS</strong>
                                </th>
                                <th>
                                    <strong>Nama Siswa</strong>
                                </th>
                                <th width="100" class="text-center">
                                    <strong>Kelas</strong>
                                </th>
                                <th width="120" class="text-center">
                                    <strong>Aksi</strong>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($siswa as $item)
                                <tr class="align-middle">
                                    <td class="text-center text-muted">
                                        <small>{{ $loop->iteration + ($siswa->firstItem() - 1) }}</small>
                                    </td>
                                    <td>
                                        <span class="badge text-muted" style="font-size: 0.9rem; padding: 0.5rem 0.75rem;">
                                            {{ $item->nis }}
                                        </span>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>{{ $item->nama }}</strong>
                                            <br>
                                            <small class="text-muted">
                                                <i class="bi bi-calendar-check"></i>
                                                Terdaftar: {{ $item->created_at?->format('d M Y') ?? '-' }}
                                            </small>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge text-muted" style="font-size: 0.85rem; padding: 0.35rem 0.65rem;">
                                            {{ $item->kelas }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('admin.siswa.edit', $item->id) }}" class="btn btn-outline-warning" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $item->id }}" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>

                                        <!-- Delete Modal -->
                                        <div class="modal fade" id="deleteModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header border-0">
                                                        <h5 class="modal-title">Konfirmasi Penghapusan</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p>Apakah Anda yakin ingin menghapus siswa <strong>{{ $item->nama }}</strong>?</p>
                                                    </div>
                                                    <div class="modal-footer border-0">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <form action="{{ route('admin.siswa.destroy', $item->id) }}" method="POST" style="display: inline;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger">Hapus</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <div style="font-size: 3rem; color: #ccc; margin-bottom: 1rem;">
                        <i class="bi bi-inbox"></i>
                    </div>
                    <h5 class="text-muted mb-1">Belum ada data siswa</h5>
                    <p class="text-muted small">Saat ini tidak ada siswa yang terdaftar di aplikasi</p>
                    <a href="{{ route('admin.siswa.create') }}" class="btn btn-sm mt-2" style="background-color: #ff9500; color: white;">
                        <i class="bi bi-plus-lg me-2"></i>Tambah Siswa
                    </a>
                </div>
            @endif
        </div>

        <!-- Pagination -->
        @if($siswa->hasPages())
            <div class="card-footer bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">
                        Menampilkan {{ $siswa->firstItem() ?? 0 }} hingga {{ $siswa->lastItem() ?? 0 }} dari {{ $siswa->total() }} data
                    </small>
                    <nav>
                        {{ $siswa->links() }}
                    </nav>
                </div>
            </div>
        @endif
    </div>
@endsection
