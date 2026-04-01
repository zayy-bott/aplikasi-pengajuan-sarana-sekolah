@auth('siswa')
    <li class="nav-item">
        <a href="{{ route('siswa.dashboard') }}" class="nav-link">
            Dashboard
        </a>
    </li>

    <li class="nav-item dropdown">
        <a href="#" class="nav-link dropdown-toggle d-flex align-items-center gap-2" role="button"
            data-bs-toggle="dropdown">
            {{ auth('siswa')->user()->nama }}
        </a>

        <ul class="dropdown-menu dropdown-menu-end shadow">
                <li>
                    <a href="{{ route('siswa.akun.edit') }}" class="dropdown-item">
                        <i class="bi bi-gear me2"></i>
                        Akun Saya
                    </a>
                </li>
            <li>
                <hr class="dropdown-divider">
            </li>
            <li>
                <form action="{{ route('siswa.logout') }}" method="POST">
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