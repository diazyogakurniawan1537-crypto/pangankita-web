<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PANGANKITA')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8fafc;
            font-family: system-ui, -apple-system, sans-serif;
        }
        .sidebar {
            width: 250px;
            flex-shrink: 0;
            min-height: 100vh;
            background-color: #065f46;
            color: #ffffff;
        }
        .sidebar .nav-link {
            color: #d1fae5;
            border-radius: 8px;
            padding: 10px 14px;
            margin-bottom: 4px;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: #059669;
            color: #ffffff;
        }
        .topbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }
        .btn-emerald {
            background-color: #059669;
            color: #ffffff;
            border: none;
        }
        .btn-emerald:hover {
            background-color: #047857;
            color: #ffffff;
        }
        .text-emerald {
            color: #059669;
        }
        .bg-emerald-subtle {
            background-color: #d1fae5;
            color: #065f46;
        }
        .emerald-pagination .pagination {
            margin-bottom: 0;
        }
        .emerald-pagination .page-item.active .page-link {
            background-color: #059669;
            border-color: #059669;
            color: #ffffff;
        }
        .emerald-pagination .page-link {
            color: #065f46;
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <aside class="sidebar p-3 d-flex flex-column">
            <a href="{{ route('dashboard') }}" class="mb-4 px-2 text-decoration-none text-white d-block">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-basket2-fill me-1"></i> PANGANKITA
                </h5>
                <small class="text-white-50">Pangan Murah Bersubsidi</small>
            </a>
            <nav class="nav flex-column flex-grow-1">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="bi bi-grid me-2"></i> Dashboard
                </a>
                <a class="nav-link {{ request()->routeIs('komoditas.*') ? 'active' : '' }}" href="{{ route('komoditas.index') }}">
                    <i class="bi bi-box-seam me-2"></i> Master Komoditas
                </a>
                <a class="nav-link {{ request()->routeIs('penerima.*') ? 'active' : '' }}" href="{{ route('penerima.index') }}">
                    <i class="bi bi-people me-2"></i> Master Penerima
                </a>
                <a class="nav-link {{ request()->routeIs('transaksi.create') ? 'active' : '' }}" href="{{ route('transaksi.create') }}">
                    <i class="bi bi-cart-check me-2"></i> Transaksi Penebusan
                </a>
                <a class="nav-link {{ request()->routeIs('transaksi.index') ? 'active' : '' }}" href="{{ route('transaksi.index') }}">
                    <i class="bi bi-clock-history me-2"></i> Riwayat Transaksi
                </a>
            </nav>

            <div class="pt-3 mt-3 border-top border-success border-opacity-50 px-2">
                @auth
                    <div class="small text-white-50 mb-1">Masuk sebagai</div>
                    <div class="small fw-semibold text-white mb-2 text-truncate" title="{{ auth()->user()->email }}">
                        <i class="bi bi-person-circle me-1"></i> {{ auth()->user()->name }}
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-light w-100">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline-light w-100">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login Admin
                    </a>
                @endauth
            </div>
        </aside>

        <div class="flex-grow-1 min-w-0">
            <header class="topbar px-4 py-3 d-flex justify-content-between align-items-center gap-2">
                <h6 class="mb-0 fw-semibold">@yield('title', 'Dashboard')</h6>
                <div class="d-flex align-items-center gap-2">
                    @auth
                        <span class="badge bg-success-subtle text-success-emphasis px-3 py-2">
                            <i class="bi bi-person-check me-1"></i> {{ auth()->user()->name }}
                        </span>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-box-arrow-right me-1"></i> Keluar
                            </button>
                        </form>
                    @else
                        <span class="badge bg-success-subtle text-success-emphasis px-3 py-2">
                            Kelompok PANGANKITA
                        </span>
                        <a href="{{ route('login') }}" class="btn btn-sm btn-emerald">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Login
                        </a>
                    @endauth
                </div>
            </header>

            <main class="p-4">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
