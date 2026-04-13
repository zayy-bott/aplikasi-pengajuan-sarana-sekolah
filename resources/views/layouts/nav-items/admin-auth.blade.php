@auth('admin')
    <li class="nav-item">
        <a href="{{ route('admin.dashboard') }}" class="nav-link">
            Dashboard
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('admin.kategori.index') }}" class="nav-link">
            Kategori
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('admin.siswa.index') }}" class="nav-link">
            Siswa
        </a>
    </li>


    <li class="nav-item">
        <a href="{{ route('admin.lokasi.index') }}" class="nav-link">
            Lokasi
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('admin.barang.index') }}" class="nav-link">
            Barang
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('admin.laporan.index') }}" class="nav-link">
            Laporan & Aspirasi
        </a>
    </li>

    <li class="nav-item dropdown">
        <a href="#" class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown">
            Laporan
        </a>
        <ul class="dropdown-menu">
            <li>
                <a class="dropdown-item" href="{{ route('admin.report.daily') }}">
                    <i class="bi bi-calendar-day me-2"></i>
                    Laporan Harian
                </a>
            </li>
            <li>
                <a class="dropdown-item" href="{{ route('admin.report.monthly') }}">
                    <i class="bi bi-calendar-month me-2"></i>
                    Laporan Bulanan
                </a>
            </li>
        </ul>
    </li>

    <li class="nav-item">
        <a href="{{ route('admin.admin.index') }}" class="nav-link">
            Admin
        </a>
    </li>

    <li class="nav-item dropdown">
        <a href="#" class="nav-link dropdown-toggle d-flex align-items-center gap-2" role="button"
            data-bs-toggle="dropdown">
            {{ auth('admin')->user()->nama }}
        </a>

        <ul class="dropdown-menu dropdown-menu-end shadow">
            <li>
                <a class="dropdown-item" href="{{ route('admin.akun') }}">
                    <i class="bi bi-gear me-2"></i>
                    Akun Saya
                </a>
            </li>
            <li>
                <hr class="dropdown-divider">
            </li>
            <li>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger">
                        <i class="bi bi-box-arrow-right me-2"></i>
                        Logout
                    </button>
                </form>
            </li>
        </ul>
    </li>
@endauth