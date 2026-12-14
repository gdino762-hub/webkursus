<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <meta name="description" content="NextGen Course - tempat pelatihan skill terbaik untuk masa depan yang profesional.">
    <title>{{ $pageTitle }}</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <style>
        :root {
            --ng-orange: #df8f0d;
            --ng-orange-dark: #a86506;
            --ng-ink: #1f2937;
        }

        html, body {
            width: 100%;
            overflow-x: hidden;
        }

        body {
            color: var(--ng-ink);
            background-color: #f8fafc;
        }

        main {
            padding-top: 88px;
        }

        .nav-nextgen {
            min-height: 72px;
            background: linear-gradient(120deg, #a86506 0%, #df8f0d 55%, #f0a92b 100%);
            box-shadow: 0 8px 30px rgba(88, 51, 0, 0.18);
        }

        .nav-nextgen .navbar-brand {
            color: #fff;
            font-size: 1.2rem;
            font-weight: 700;
            letter-spacing: -0.01em;
        }

        .nav-nextgen .brand-logo {
            width: 42px;
            height: 42px;
            padding: 4px;
            object-fit: contain;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.15);
        }

        .nav-nextgen .brand-accent {
            font-weight: 400;
            color: #fff4dd;
        }

        .nav-nextgen .nav-link {
            color: rgba(255, 255, 255, 0.88);
            font-weight: 500;
            border-radius: 999px;
            padding: 0.55rem 1rem !important;
            transition: color 0.2s ease, background-color 0.2s ease, transform 0.2s ease;
        }

        .nav-nextgen .nav-link:hover,
        .nav-nextgen .nav-link:focus-visible {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.16);
            transform: translateY(-1px);
        }

        .nav-nextgen .nav-link.active {
            color: #8a4f00;
            background-color: #fff;
            font-weight: 700;
            box-shadow: 0 4px 14px rgba(88, 51, 0, 0.18);
        }

        .nav-nextgen .navbar-toggler {
            border: 0;
            box-shadow: none;
        }

        .nav-nextgen .navbar-toggler:focus {
            box-shadow: 0 0 0 0.2rem rgba(255, 255, 255, 0.4);
        }

        .nav-nextgen .navbar-toggler-icon {
            filter: brightness(0) invert(1);
        }

        .nav-nextgen .visitor-count {
            color: #fff;
            font-size: 0.9rem;
            white-space: nowrap;
        }

        .nav-nextgen .visitor-count .badge {
            background-color: #fff;
            color: #8a4f00;
            font-weight: 700;
        }

        .btn-daftar {
            background-color: #fff;
            color: #8a4f00;
            font-weight: 700;
            border-radius: 999px;
            padding: 0.5rem 1.25rem;
            box-shadow: 0 6px 18px rgba(88, 51, 0, 0.2);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn-daftar:hover,
        .btn-daftar:focus-visible {
            color: #8a4f00;
            background-color: #fff8e7;
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(88, 51, 0, 0.28);
        }

        .site-footer {
            background: linear-gradient(180deg, #111827 0%, #1f2937 100%);
        }

        .site-footer small {
            letter-spacing: 0.02em;
        }

        @media (max-width: 991.98px) {
            main {
                padding-top: 76px;
            }

            .nav-nextgen .navbar-collapse {
                padding: 0.5rem 0 1rem;
            }

            .nav-nextgen .nav-link {
                padding: 0.6rem 1rem !important;
            }

            .nav-nextgen .visitor-count {
                padding: 0.6rem 1rem;
            }

            .btn-daftar {
                margin-top: 0.5rem;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top nav-nextgen" aria-label="Navigasi utama">
        <div class="container">
            <a href="{{ route('home') }}" class="navbar-brand d-flex align-items-center gap-2">
                <img src="{{ asset('img/logo.png') }}" alt="Logo NextGen Course" class="brand-logo">
                <span>NextGen <span class="brand-accent">Course</span></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Buka menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="navbar-collapse collapse" id="menu">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item">
                        <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Profile</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('kursus') }}" class="nav-link {{ request()->routeIs('kursus') ? 'active' : '' }}">Pilihan Kursus</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('galeri') }}" class="nav-link {{ request()->routeIs('galeri') ? 'active' : '' }}">Galeri Kami</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('testimoni') }}" class="nav-link {{ request()->routeIs('testimoni*') ? 'active' : '' }}">Testimoni Pelanggan</a>
                    </li>
                    <li class="nav-item">
                        <span class="navbar-text visitor-count">
                            Pengunjung
                            <span class="badge rounded-pill">{{ $visitorCount ?? 0 }}</span>
                        </span>
                    </li>
                </ul>
                <a href="#" class="btn btn-daftar ms-lg-3 mt-3 mt-lg-0" data-bs-toggle="modal" data-bs-target="#modalWA">Daftar Sekarang</a>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer text-white text-center py-4">
        <div class="container">
            <small>&copy; 2026 NextGen Course &mdash; Tempat pelatihan skill terbaik.</small>
        </div>
    </footer>

    <div class="modal fade" id="modalWA" tabindex="-1" aria-labelledby="modalWALabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header border-0">
                    <h1 class="modal-title fs-5 fw-bold" id="modalWALabel">Informasi lebih lanjut</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body pt-0">
                    <p class="text-muted">Ingin bertanya atau ingin mendaftar kursus kita? Segera hubungi Kami.</p>
                    <a href="https://wa.me/6287834989024?text=Halo,%20saya%20ingin%20mendaftar%20kursus" target="_blank" rel="noopener" class="btn btn-success rounded-pill px-4">
                        Chat Via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')
</body>
</html>
