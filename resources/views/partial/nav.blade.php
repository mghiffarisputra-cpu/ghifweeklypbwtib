{{-- Navbar utama yang dipakai di semua halaman portofolio --}}
<nav class="navbar navbar-expand-lg border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            Portofolio
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarMenu"
            aria-controls="navbarMenu"
            aria-expanded="false"
            aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto gap-lg-2">
                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('home') ? 'active fw-bold' : '' }}"
                        href="{{ route('home') }}">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('profile') ? 'active fw-bold' : '' }}"
                        href="{{ route('profile') }}">
                        Profile
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('berita') ? 'active fw-bold' : '' }}"
                        href="{{ route('berita') }}">
                        Berita
                    </a>
                </li>

                @auth
                    @if (auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a
                                class="nav-link {{ request()->routeIs('mahasiswa*', 'admin.*') ? 'active fw-bold' : '' }}"
                                href="{{ route('admin.dashboard') }}">
                                Backend
                            </a>
                        </li>
                    @endif

                    <li class="nav-item d-flex align-items-center gap-2">
                        <span class="navbar-text small">{{ auth()->user()->name }}</span>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-secondary">
                                Logout
                            </button>
                        </form>
                    </li>
                @else
                    <li class="nav-item">
                        <a
                            class="nav-link {{ request()->routeIs('login') ? 'active fw-bold' : '' }}"
                            href="{{ route('login') }}">
                            Login
                        </a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
