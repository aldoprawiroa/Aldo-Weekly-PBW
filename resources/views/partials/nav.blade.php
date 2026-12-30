    <nav class="navbar navbar-expand-lg bg-dark mb-4" data-bs-theme="dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="/">Web TI</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link {{($title === 'Home') ? 'active' : ''}}" aria-current="page"
                            href="/home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{($title === 'Berita') ? 'active' : ''}}" href="{{ route('berita.index') }}">Berita</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{($title === 'Profile') ? 'active' : ''}}" href="/profile">Profile</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{($title === 'Contact') ? 'active' : ''}}" href="/contact">Contact</a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    @auth
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('mahasiswa.index') }}">Backend</a>
                        </li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link {{ ($title === 'Login') ? 'active' : '' }}" href="{{ route('login') }}">Login</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
