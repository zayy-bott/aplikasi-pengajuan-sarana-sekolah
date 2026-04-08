<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a href="{{ route('welcome') }}" class="navbar-brand">
            {{ config('app.name') }}
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                @include('layouts.nav-items.siswa-guest')
                @include('layouts.nav-items.siswa-auth')
            </ul>
        </div>
    </div>
</nav>