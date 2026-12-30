<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Login Admin - Data Mahasiswa')</title>

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <style>
        body {
            background: #172b4d;
            color: #172b4d;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .card {
            border: 1px solid #e5eaf1;
            border-radius: 14px;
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

    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="text-center text-white mb-4">
                    <h1 class="h4 fw-bold mb-1">Admin Data Mahasiswa</h1>
                    <p class="text-white-50 mb-0">Halaman login khusus admin backend</p>
                </div>

                <div class="card shadow">
                    <div class="card-body p-4 p-md-5">
                        <h2 class="h5 fw-bold mb-1">Login Backend</h2>
                        <p class="text-secondary mb-4">
                            Masuk menggunakan akun dengan role admin.
                        </p>

                        @if (session('status'))
                            <div class="alert alert-success">
                                {{ session('status') }}
                            </div>
                        @endif

                        <form action="{{ route('admin.login.process') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">Email Admin</label>
                                <input
                                    type="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="admin@example.com"
                                    autocomplete="email"
                                    required
                                    autofocus>

                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold">Password</label>
                                <input
                                    type="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    id="password"
                                    name="password"
                                    placeholder="Masukkan password"
                                    autocomplete="current-password"
                                    required>

                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-check mb-4">
                                <input
                                    type="checkbox"
                                    class="form-check-input"
                                    id="remember"
                                    name="remember"
                                    value="1"
                                    @checked(old('remember'))>
                                <label class="form-check-label" for="remember">
                                    Ingat saya
                                </label>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-2">
                                Login Admin
                            </button>
                        </form>

                        <div class="d-flex justify-content-between mt-4 small">
                            <a href="{{ route('login') }}" class="text-decoration-none">
                                Login pengguna
                            </a>
                            <a href="{{ route('home') }}" class="text-decoration-none">
                                &larr; Kembali ke Website
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

</body>
</html>
