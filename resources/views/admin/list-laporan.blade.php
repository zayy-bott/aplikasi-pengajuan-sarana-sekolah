<div class="card shadow-sm">
    <div class="card-header bg-white">
        <strong>Laporan Terbaru</strong>
    </div>
    <div class="card-body">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Siswa</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporanTerbaru ?? [] as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->siswa->nama }}</td>
                    <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                    <td>
                        @php
                        $badge = $item->aspirasi?->status === 'selesai' ? 'success' : 'danger';
                        @endphp
                        <span class="badge bg-{{ $badge }}">
                            {{ ucfirst($item->aspirasi?->status ?? 'baru') }}
                        </span>
                    </td>
                    <td>{{ $item->created_at->format('d-m-Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-3" >Belum ada laporan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>