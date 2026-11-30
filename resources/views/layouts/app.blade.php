<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — RBP Kasir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --kt-teal: #0f766e;
            --kt-teal-dark: #0d5f59;
            --kt-teal-soft: #ecfdf5;
            --kt-bg: #f3f6f5;
            --kt-sidebar: #0f3d3a;
        }
        body { background: var(--kt-bg); min-height: 100vh; }
        .sidebar {
            width: 240px;
            min-height: 100vh;
            background: linear-gradient(180deg, var(--kt-sidebar), #14534e);
            color: #fff;
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 1030;
        }
        .sidebar .brand {
            font-weight: 700;
            font-size: 1.35rem;
            letter-spacing: .02em;
            padding: 1.25rem 1.25rem .75rem;
        }
        .sidebar .brand small {
            display: block;
            font-size: .7rem;
            font-weight: 400;
            opacity: .7;
            letter-spacing: .04em;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,.78);
            border-radius: .5rem;
            margin: .15rem .75rem;
            padding: .55rem .85rem;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255,255,255,.12);
            color: #fff;
        }
        .sidebar .nav-link i { width: 1.25rem; }
        .main-wrap { margin-left: 240px; }
        .topbar {
            background: #fff;
            border-bottom: 1px solid #e5ebe9;
            padding: .85rem 1.5rem;
        }
        .content { padding: 1.5rem; }
        .card-soft {
            border: 0;
            border-radius: .85rem;
            box-shadow: 0 1px 2px rgba(15,61,58,.04), 0 8px 24px rgba(15,61,58,.05);
        }
        .stat-card {
            border: 0;
            border-radius: .85rem;
            background: #fff;
            box-shadow: 0 1px 2px rgba(15,61,58,.04), 0 8px 24px rgba(15,61,58,.05);
        }
        .stat-card .stat-label { color: #64748b; font-size: .85rem; }
        .stat-card .stat-value { font-size: 1.6rem; font-weight: 700; color: var(--kt-teal-dark); }
        .btn-teal {
            --bs-btn-bg: var(--kt-teal);
            --bs-btn-border-color: var(--kt-teal);
            --bs-btn-hover-bg: var(--kt-teal-dark);
            --bs-btn-hover-border-color: var(--kt-teal-dark);
            --bs-btn-color: #fff;
            --bs-btn-hover-color: #fff;
            --bs-btn-active-bg: var(--kt-teal-dark);
            --bs-btn-active-border-color: var(--kt-teal-dark);
            --bs-btn-active-color: #fff;
        }
        .table thead th { background: var(--kt-teal-soft); color: #134e4a; font-weight: 600; }
        .badge-role-admin { background: #0f766e; }
        .badge-role-owner { background: #0369a1; }
        @media print {
            .sidebar, .topbar, .no-print { display: none !important; }
            .main-wrap { margin-left: 0 !important; }
            .content { padding: 0 !important; }
            .card-soft { box-shadow: none !important; }
        }
        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); transition: .2s; }
            .sidebar.show { transform: translateX(0); }
            .main-wrap { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <aside class="sidebar" id="sidebar">
        <div class="brand">
            RBP Kasir
            <small>POS & Inventaris</small>
        </div>
        <nav class="nav flex-column mt-2">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
            <a class="nav-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}" href="{{ route('kategori.index') }}">
                <i class="bi bi-tags me-2"></i> Kategori
            </a>
            <a class="nav-link {{ request()->routeIs('produk.*') ? 'active' : '' }}" href="{{ route('produk.index') }}">
                <i class="bi bi-box-seam me-2"></i> Produk
            </a>
            <a class="nav-link {{ request()->routeIs('stok.*') ? 'active' : '' }}" href="{{ route('stok.index') }}">
                <i class="bi bi-arrow-left-right me-2"></i> Mutasi Stok
            </a>
            <a class="nav-link {{ request()->routeIs('kasir.*') || request()->routeIs('transaksi.*') ? 'active' : '' }}" href="{{ route('kasir.index') }}">
                <i class="bi bi-cart3 me-2"></i> Kasir
            </a>
            <a class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}" href="{{ route('laporan.index') }}">
                <i class="bi bi-graph-up me-2"></i> Laporan
            </a>
            @if(auth()->user()->isAdmin())
                <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                    <i class="bi bi-people me-2"></i> Users
                </a>
            @endif
        </nav>
    </aside>

    <div class="main-wrap">
        <div class="topbar d-flex justify-content-between align-items-center no-print">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-sm btn-outline-secondary d-lg-none" type="button" onclick="document.getElementById('sidebar').classList.toggle('show')">
                    <i class="bi bi-list"></i>
                </button>
                <h1 class="h5 mb-0">@yield('title', 'Dashboard')</h1>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted small">
                    {{ auth()->user()->name }}
                    <span class="badge {{ auth()->user()->isAdmin() ? 'badge-role-admin' : 'badge-role-owner' }} ms-1">
                        {{ strtoupper(auth()->user()->role) }}
                    </span>
                </span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-sm btn-outline-danger" type="submit">Logout</button>
                </form>
            </div>
        </div>

        <main class="content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show no-print" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show no-print" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>
    @stack('scripts')
</body>
</html>
