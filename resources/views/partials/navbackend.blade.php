<nav class="navbar navbar-dark bg-danger shadow-sm">
    <div class="container-fluid px-3 px-lg-4">
        <a class="navbar-brand fw-semibold" href="{{ url('/home') }}">PBW ALDWEEKLY TIA</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#navbarLeftDrawer"
            aria-controls="navbarLeftDrawer" aria-expanded="false" aria-label="Buka navigasi">
            <span class="navbar-toggler-icon" aria-hidden="true"></span>
        </button>

        <div class="offcanvas offcanvas-start" tabindex="-1" id="navbarLeftDrawer"
            aria-labelledby="navbarLeftDrawerLabel">
            <div class="offcanvas-header bg-danger text-white">
                <h5 class="offcanvas-title" id="navbarLeftDrawerLabel">Menu Navigasi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"
                    aria-label="Tutup navigasi"></button>
            </div>
            <div class="offcanvas-body">
                <ul class="navbar-nav gap-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('home') ? 'active fw-semibold' : '' }}"
                            href="{{ url('/home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('profile') ? 'active fw-semibold' : '' }}"
                            href="{{ url('/profile') }}">Profile</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('mahasiswa.*') ? 'active fw-semibold' : '' }}"
                            href="{{ route('mahasiswa.index') }}">Mahasiswa</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('berita.*') ? 'active fw-semibold' : '' }}"
                            href="{{ route('berita.index') }}">Berita</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('contact') ? 'active fw-semibold' : '' }}"
                            href="{{ url('/contact') }}">Contact</a>
                    </li>
                </ul>
                @auth
                    <hr class="my-3">
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <span class="small text-muted">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
                        </form>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</nav>
