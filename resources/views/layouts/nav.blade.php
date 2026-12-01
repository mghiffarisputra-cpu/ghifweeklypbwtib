<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Portofolio Laravel')</title>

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

        .navbar {
            background: #ffffff;
        }

        main {
            flex: 1;
        }

        footer {
            background: #ffffff;
            padding: 22px 0;
            margin-top: 40px;
        }
    </style>
</head>

<body>

    {{-- NAVBAR --}}
    @include('partial.nav')

    {{-- KONTEN HALAMAN --}}
    <main>
        @yield('content')
    </main>

    {{-- FOOTER --}}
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
