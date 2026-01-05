<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Berita</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* === Tema Dark === */
        body {
            background-color: #000;
            color: #fff;
        }

        /* Navbar */
        .navbar {
            background-color: #111 !important;
        }

        .navbar .nav-link {
            color: #fff !important;
            transition: color 0.3s;
        }

        .navbar .nav-link:hover {
            color: #00bfff !important;
        }

        /* Card berita */
        .card {
            background-color: #1a1a1a;
            color: #fff;
            border: none;
            transition: transform 0.2s, box-shadow 0.3s;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 4px 15px rgba(255, 255, 255, 0.1);
        }

        /* Tombol */
        .btn-primary {
            background-color: #00bfff;
            border: none;
        }

        .btn-primary:hover {
            background-color: #0090cc;
        }

        /* Footer */
        footer {
            background-color: #111;
            color: #aaa;
        }

        .carousel-caption {
            color: #fff;
        }
    </style>
</head>
<body>

    <!-- ===== NAVBAR PUBLIK (TANPA LOGIN) ===== -->
    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                Tris Berita
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    @foreach($categories as $c)
                        <li class="nav-item">
                            <a class="nav-link" href="/kategori/{{ strtolower($c->name) }}">
                                {{ $c->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </nav>

    <!-- ===== KONTEN ===== -->
    <div class="container mb-5">
        @yield('content')
    </div>

    <!-- ===== FOOTER ===== -->
    <footer class="text-center py-3">
        <small>&copy; 2025 Portal Berita. All rights reserved.</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
