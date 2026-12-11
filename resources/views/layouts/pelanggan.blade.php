<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'RimbaGear Outdoor - Toko Peralatan Camping & Outdoor')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --rimba-dark: #1B4332;
            --rimba-primary: #2D6A4F;
            --rimba-light: #D8F3DC;
            --rimba-accent: #D97706;
            --rimba-bg: #F6F8F7;
        }
        body {
            background-color: var(--rimba-bg);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar-rimba {
            background-color: var(--rimba-dark);
        }
        .btn-rimba {
            background-color: var(--rimba-primary);
            border-color: var(--rimba-primary);
            color: #fff;
        }
        .btn-rimba:hover {
            background-color: var(--rimba-dark);
            border-color: var(--rimba-dark);
            color: #fff;
        }
        .btn-outline-rimba {
            border-color: var(--rimba-primary);
            color: var(--rimba-primary);
        }
        .btn-outline-rimba:hover {
            background-color: var(--rimba-primary);
            color: #fff;
        }
        .text-rimba {
            color: var(--rimba-primary);
        }
        .bg-rimba-soft {
            background-color: var(--rimba-light);
            color: var(--rimba-dark);
        }
        .hero-rimba {
            background: linear-gradient(135deg, #1B4332 0%, #2D6A4F 65%, #40916C 100%);
            color: #fff;
        }
        .card-produk {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            border: 1px solid #e6ece8;
        }
        .card-produk:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 24px rgba(27, 67, 50, 0.12);
        }
        .produk-img-wrap {
            height: 210px;
            background-color: #eef2ef;
            overflow: hidden;
        }
        .produk-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        main {
            flex: 1;
        }
        footer {
            background-color: var(--rimba-dark);
            color: #d8f3dc;
        }
    </style>
    @stack('styles')
</head>
<body>
    @php
        $keranjangSession = session('keranjang', []);
        $jumlahKeranjang = collect($keranjangSession)->sum('jumlah');
    @endphp

    <nav class="navbar navbar-expand-lg navbar-dark navbar-rimba shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('katalog.index') }}">
                <i class="bi bi-tree-fill text-warning"></i>
                <span>RimbaGear Outdoor</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPelanggan">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarPelanggan">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('katalog.*') ? 'active fw-semibold' : '' }}" href="{{ route('katalog.index') }}">
                            <i class="bi bi-shop me-1"></i>Katalog
                        </a>
                    </li>
                    @auth
                        @if (Auth::user()->isPelanggan())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('keranjang.*') ? 'active fw-semibold' : '' }}" href="{{ route('keranjang.index') }}">
                                    <i class="bi bi-cart3 me-1"></i>Keranjang
                                    @if ($jumlahKeranjang > 0)
                                        <span class="badge rounded-pill bg-warning text-dark ms-1">{{ $jumlahKeranjang }}</span>
                                    @endif
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('pesanan.*') ? 'active fw-semibold' : '' }}" href="{{ route('pesanan.index') }}">
                                    <i class="bi bi-bag-check me-1"></i>Pesanan Saya
                                </a>
                            </li>
                        @elseif (Auth::user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link text-warning fw-semibold" href="{{ route('admin.dashboard') }}">
                                    <i class="bi bi-speedometer2 me-1"></i>Panel Admin
                                </a>
                            </li>
                        @endif
                    @endauth
                </ul>

                <div class="d-flex align-items-center gap-2">
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm px-3">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-warning btn-sm px-3 fw-semibold text-dark">
                            <i class="bi bi-person-plus me-1"></i>Daftar
                        </a>
                    @else
                        <div class="dropdown">
                            <button class="btn btn-outline-light btn-sm dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i>
                                <span>{{ \Illuminate\Support\Str::before(Auth::user()->name, ' ') }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                <li class="dropdown-header small">
                                    <strong>{{ Auth::user()->name }}</strong><br>
                                    <span class="text-muted text-capitalize">{{ Auth::user()->role }}</span>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                @if (Auth::user()->isAdmin())
                                    <li>
                                        <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                            <i class="bi bi-speedometer2 me-2"></i>Dashboard Admin
                                        </a>
                                    </li>
                                @else
                                    <li>
                                        <a class="dropdown-item" href="{{ route('pesanan.index') }}">
                                            <i class="bi bi-bag-check me-2"></i>Riwayat Pesanan
                                        </a>
                                    </li>
                                @endif
                                <li>
                                    <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                        <i class="bi bi-person-gear me-2"></i>Edit Profil
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <main class="py-4">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="py-4 mt-5">
        <div class="container">
            <div class="row align-items-center gy-2">
                <div class="col-md-6">
                    <h6 class="fw-bold text-white mb-1"><i class="bi bi-tree-fill text-warning me-2"></i>RimbaGear Outdoor</h6>
                    <small class="opacity-75">Perlengkapan Camping, Pendakian, dan Petualangan Alam Terpercaya.</small>
                </div>
                <div class="col-md-6 text-md-end">
                    <small class="opacity-75">
                        Proyek UAS Pemrograman Internet &mdash; Muhammad Erzan Divana Herman (2508580 / 3C PSTI UPI Purwakarta)
                    </small>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
