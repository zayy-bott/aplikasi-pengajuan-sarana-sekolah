@extends('layouts.admin')
@section('title', 'Kelola Admin')
@section('content')
    <!-- Header Section -->
    <div class="mb-4 mt-3">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-shield-lock-fill" style="font-size: 2rem; color: #ff9500;"></i>
            <div>
                <h3 class="mb-0">Kelola Admin</h3>
                <small class="text-muted">Atur dan kelola admin lain dalam sistem</small>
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
                        Daftar Admin
                    </h6>
                    <small class="text-muted">{{ $admins->total() }} admin</small>
                </div>
                <a href="{{ route('admin.admin.create') }}" class="btn btn-sm" style="background-color: #ff9500; color: white;">
                    <i class="bi bi-plus-lg me-2"></i>Tambah Admin
                </a>
            </div>
        </div>

        <!-- Table Body -->
        <div class="card-body p-0">
            @if($admins->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="50" class="text-center">
                                    <strong>#</strong>
                                </th>
                                <th>
                                    <strong>Nama Admin</strong>
                                </th>
                                <th width="150">
                                    <strong>Username</strong>
                                </th>
                                <th class="text-center">
                                    <strong>Tanggal Dibuat</strong>
                                </th>
                                <th width="120" class="text-center">
                                    <strong>Aksi</strong>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($admins as $item)
                                <tr class="align-middle">
                                    <td class="text-center text-muted">
                                        <small>{{ $loop->iteration + ($admins->firstItem() - 1) }}</small>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="rounded-circle" style="width: 40px; height: 40px; background: linear-gradient(135deg, #ff9500, #ff6b00); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                                                {{ substr($item->nama, 0, 1) }}
                                            </div>
                                            <div>
                                                <strong>{{ $item->nama }}</strong>
                                                <br>
                                                <small class="text-muted">
                                                    <i class="bi bi-calendar-check"></i>
                                                    {{ $item->created_at?->format('d M Y') ?? '-' }}
                                                </small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge text-muted" style="font-size: 0.85rem; padding: 0.4rem 0.6rem;">
                                            @
                                            {{ $item->username }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <small class="text-muted">
                                            {{ $item->created_at?->format('d M Y H:i') ?? '-' }}
                                        </small>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('admin.admin.edit', $item->id) }}" class="btn btn-outline-warning" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            @if ($admins->count() > 1)
                                                <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" 
                                                    data-bs-target="#deleteModal{{ $item->id }}" title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            @else
                                                <button type="button" class="btn btn-outline-danger" disabled title="Tidak dapat menghapus admin terakhir">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            @endif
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
                                                        <p>Apakah Anda yakin ingin menghapus admin <strong>{{ $item->nama }}</strong>?</p>
                                                    </div>
                                                    <div class="modal-footer border-0">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <form action="{{ route('admin.admin.destroy', $item->id) }}" method="POST" style="display: inline;">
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
                    <h5 class="text-muted mb-1">Belum ada data admin</h5>
                    <p class="text-muted small">Saat ini tidak ada admin yang terdaftar di aplikasi</p>
                    <a href="{{ route('admin.admin.create') }}" class="btn btn-sm mt-2" style="background-color: #ff9500; color: white;">
                        <i class="bi bi-plus-lg me-2"></i>Tambah Admin
                    </a>
                </div>
            @endif
        </div>

        <!-- Pagination -->
        @if($admins->hasPages())
            <div class="card-footer bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">
                        Menampilkan {{ $admins->firstItem() ?? 0 }} hingga {{ $admins->lastItem() ?? 0 }} dari {{ $admins->total() }} data
                    </small>
                    <nav>
                        {{ $admins->links() }}
                    </nav>
                </div>
            </div>
        @endif
    </div>
@endsection
