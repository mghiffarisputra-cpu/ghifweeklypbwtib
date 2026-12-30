<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin - Data Mahasiswa')</title>

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <style>
        body {
            background: #f5f8fc;
            color: #172b4d;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar-admin {
            background: #172b4d;
        }

        .navbar-admin .navbar-brand,
        .navbar-admin .nav-link {
            color: #ffffff;
        }

        .navbar-admin .nav-link:hover,
        .navbar-admin .nav-link.active {
            color: #9ec5ff;
        }

        .card {
            border: 1px solid #e5eaf1;
            border-radius: 14px;
        }

        main {
            flex: 1;
        }

        footer {
            background: #ffffff;
            padding: 22px 0;
            margin-top: 40px;
        }

        .btn-primary {
            background: #2478f2;
            border-color: #2478f2;
        }

        .btn-primary:hover {
            background: #155fc7;
            border-color: #155fc7;
        }
    </style>
</head>

<body>

    <!-- NAVBAR BACKEND -->
    <nav class="navbar navbar-expand-lg navbar-admin shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('mahasiswa') }}">
                Admin Data Mahasiswa
            </a>

            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarBackend"
                aria-controls="navbarBackend"
                aria-expanded="false"
                aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarBackend">
                <ul class="navbar-nav ms-auto gap-lg-2">
                    <li class="nav-item">
                        <a
                            class="nav-link {{ request()->routeIs('mahasiswa', 'mahasiswa.edit') ? 'active fw-bold' : '' }}"
                            href="{{ route('mahasiswa') }}">
                            Data Mahasiswa
                        </a>
                    </li>

                    <li class="nav-item">
                        <a
                            class="nav-link {{ request()->routeIs('mahasiswa.tambah') ? 'active fw-bold' : '' }}"
                            href="{{ route('mahasiswa.tambah') }}">
                            Tambah Mahasiswa
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">
                            Kembali ke Website
                        </a>
                    </li>

                    @auth
                        <li class="nav-item d-flex align-items-center gap-2 ms-lg-2">
                            <span class="navbar-text small text-white-50">
                                {{ auth()->user()->name }}
                            </span>

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-light">
                                    Logout
                                </button>
                            </form>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- KONTEN UTAMA -->
    <main class="py-4">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}

                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="border-top text-center">
        <div class="container">
            <small class="text-secondary">
                &copy; {{ date('Y') }} M Ghiffari. All rights reserved.
            </small>
        </div>
    </footer>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
