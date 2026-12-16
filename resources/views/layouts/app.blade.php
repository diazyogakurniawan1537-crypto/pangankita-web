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
    </style>
</head>
<body>
    <div class="d-flex">
        <aside class="sidebar p-3 d-flex flex-column">
            <div class="mb-4 px-2">
                <h5 class="fw-bold mb-0">PANGANKITA</h5>
                <small class="text-white-50">Pangan Murah Bersubsidi</small>
            </div>
            <nav class="nav flex-column">
                <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">
                    <i class="bi bi-grid me-2"></i> Dashboard
                </a>
                <a class="nav-link {{ request()->is('komoditas*') ? 'active' : '' }}" href="{{ url('/komoditas') }}">
                    <i class="bi bi-box-seam me-2"></i> Master Komoditas
                </a>
                <a class="nav-link {{ request()->is('penerima*') ? 'active' : '' }}" href="{{ url('/penerima') }}">
                    <i class="bi bi-people me-2"></i> Master Penerima
                </a>
                <a class="nav-link {{ request()->is('transaksi/create') ? 'active' : '' }}" href="{{ url('/transaksi/create') }}">
                    <i class="bi bi-cart-check me-2"></i> Transaksi Penebusan
                </a>
                <a class="nav-link {{ request()->is('transaksi') ? 'active' : '' }}" href="{{ url('/transaksi') }}">
                    <i class="bi bi-clock-history me-2"></i> Riwayat Transaksi
                </a>
            </nav>
        </aside>

        <div class="flex-grow-1">
            <header class="topbar px-4 py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-semibold">@yield('title', 'Dashboard')</h6>
                <span class="badge bg-success-subtle text-success-emphasis px-3 py-2">
                    Kelompok PANGANKITA
                </span>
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