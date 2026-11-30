<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Sistem Billing Warnet</title>

    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Bootstrap Icons 1.11.3 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --sidebar-width: 265px;
            --sidebar-bg: #0f172a;
            --sidebar-border: #1e293b;
            --accent-color: #06b6d4;
            --accent-hover: rgba(6, 182, 212, 0.14);
        }

        body {
            background-color: #f1f5f9;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            min-height: 100vh;
        }

        .app-wrapper {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, #0b1120 0%, var(--sidebar-bg) 100%);
            border-right: 1px solid var(--sidebar-border);
            color: #cbd5e1;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
        }

        .sidebar-brand {
            padding: 1.25rem 1.25rem;
            border-bottom: 1px solid var(--sidebar-border);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            color: #ffffff;
        }

        .sidebar-brand-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: linear-gradient(135deg, #06b6d4, #3b82f6);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            color: #ffffff;
            box-shadow: 0 0 15px rgba(6, 182, 212, 0.35);
        }

        .sidebar-section-title {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #64748b;
            padding: 1rem 1.25rem 0.4rem;
        }

        .sidebar .nav-link {
            color: #94a3b8;
            padding: 0.65rem 1.1rem;
            margin: 0.15rem 0.75rem;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.92rem;
            font-weight: 500;
            transition: all 0.18s ease;
        }

        .sidebar .nav-link:hover {
            color: #ffffff;
            background-color: var(--accent-hover);
        }

        .sidebar .nav-link.active {
            color: #ffffff;
            background: linear-gradient(90deg, rgba(6, 182, 212, 0.25) 0%, rgba(59, 130, 246, 0.15) 100%);
            border-left: 3px solid var(--accent-color);
        }

        .sidebar .nav-link i {
            font-size: 1.05rem;
            width: 20px;
            text-align: center;
        }

        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .top-navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.75rem 1.5rem;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .stat-card {
            border: 0;
            border-radius: 0.85rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 0.75rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }

        @media (max-width: 991.98px) {
            .sidebar-desktop {
                display: none;
            }
        }
    </style>

    @stack('styles')
</head>
<body>
    @php
        $currentRole = auth()->user()->role;
        $roleBadgeClass = match($currentRole) {
            'admin' => 'bg-danger',
            'operator' => 'bg-info text-dark',
            default => 'bg-success',
        };
    @endphp

    <div class="app-wrapper">
        <!-- Sidebar Desktop -->
        <aside class="sidebar sidebar-desktop d-print-none">
            <a href="{{ route('dashboard') }}" class="sidebar-brand">
                <span class="sidebar-brand-icon">
                    <i class="bi bi-pc-display-horizontal"></i>
                </span>
                <div>
                    <div class="fw-bold lh-sm fs-6">NETZONE BILLING</div>
                    <small class="text-info">Esports &amp; Warnet System</small>
                </div>
            </a>

            <div class="flex-grow-1 overflow-auto py-2">
                <div class="sidebar-section-title">Menu Utama</div>
                <nav class="nav flex-column">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </a>

                    @if(in_array($currentRole, ['admin', 'operator']))
                        <a href="{{ route('billing.index') }}" class="nav-link {{ request()->routeIs('billing.*') ? 'active' : '' }}">
                            <i class="bi bi-display"></i>
                            <span>Billing &amp; Monitor PC</span>
                        </a>
                    @endif

                    @if($currentRole === 'member')
                        <a href="{{ route('member.sessions.index') }}" class="nav-link {{ request()->routeIs('member.sessions.*') ? 'active' : '' }}">
                            <i class="bi bi-clock-history"></i>
                            <span>Riwayat Bermain</span>
                        </a>
                    @endif
                </nav>

                @if(in_array($currentRole, ['admin', 'operator']))
                    <div class="sidebar-section-title">Operasional &amp; Member</div>
                    <nav class="nav flex-column">
                        <a href="{{ route('members.index') }}" class="nav-link {{ request()->routeIs('members.*') ? 'active' : '' }}">
                            <i class="bi bi-person-badge"></i>
                            <span>Data Member</span>
                        </a>
                    </nav>
                @endif

                @if($currentRole === 'admin')
                    <div class="sidebar-section-title">Manajemen Admin</div>
                    <nav class="nav flex-column">
                        <a href="{{ route('pc-categories.index') }}" class="nav-link {{ request()->routeIs('pc-categories.*') ? 'active' : '' }}">
                            <i class="bi bi-tags"></i>
                            <span>Kategori PC</span>
                        </a>
                        <a href="{{ route('computers.index') }}" class="nav-link {{ request()->routeIs('computers.*') ? 'active' : '' }}">
                            <i class="bi bi-pc"></i>
                            <span>Unit PC</span>
                        </a>
                        <a href="{{ route('billing-packages.index') }}" class="nav-link {{ request()->routeIs('billing-packages.*') ? 'active' : '' }}">
                            <i class="bi bi-box-seam"></i>
                            <span>Paket Billing</span>
                        </a>
                        <a href="{{ route('fnb-items.index') }}" class="nav-link {{ request()->routeIs('fnb-items.*') ? 'active' : '' }}">
                            <i class="bi bi-cup-hot"></i>
                            <span>Menu F&amp;B</span>
                        </a>
                        <a href="{{ route('operators.index') }}" class="nav-link {{ request()->routeIs('operators.*') ? 'active' : '' }}">
                            <i class="bi bi-people"></i>
                            <span>Kelola Operator</span>
                        </a>
                        <a href="{{ route('reports.financial') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                            <i class="bi bi-graph-up-arrow"></i>
                            <span>Laporan Keuangan</span>
                        </a>
                    </nav>
                @endif
            </div>

            <div class="p-3 border-top border-secondary border-opacity-25">
                <div class="d-flex align-items-center gap-2 text-secondary small">
                    <i class="bi bi-shield-check text-info"></i>
                    <span>Akses: <strong class="text-white text-uppercase">{{ $currentRole }}</strong></span>
                </div>
            </div>
        </aside>

        <!-- Sidebar Mobile Offcanvas -->
        <div class="offcanvas offcanvas-start sidebar text-white d-lg-none d-print-none" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
            <div class="offcanvas-header border-bottom border-secondary border-opacity-25">
                <div class="d-flex align-items-center gap-2" id="mobileSidebarLabel">
                    <span class="sidebar-brand-icon">
                        <i class="bi bi-pc-display-horizontal"></i>
                    </span>
                    <div>
                        <div class="fw-bold lh-sm fs-6">NETZONE BILLING</div>
                        <small class="text-info">Esports &amp; Warnet System</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
            </div>
            <div class="offcanvas-body p-0 py-2">
                <div class="sidebar-section-title">Menu Utama</div>
                <nav class="nav flex-column">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </a>

                    @if(in_array($currentRole, ['admin', 'operator']))
                        <a href="{{ route('billing.index') }}" class="nav-link {{ request()->routeIs('billing.*') ? 'active' : '' }}">
                            <i class="bi bi-display"></i>
                            <span>Billing &amp; Monitor PC</span>
                        </a>
                    @endif

                    @if($currentRole === 'member')
                        <a href="{{ route('member.sessions.index') }}" class="nav-link {{ request()->routeIs('member.sessions.*') ? 'active' : '' }}">
                            <i class="bi bi-clock-history"></i>
                            <span>Riwayat Bermain</span>
                        </a>
                    @endif
                </nav>

                @if(in_array($currentRole, ['admin', 'operator']))
                    <div class="sidebar-section-title">Operasional &amp; Member</div>
                    <nav class="nav flex-column">
                        <a href="{{ route('members.index') }}" class="nav-link {{ request()->routeIs('members.*') ? 'active' : '' }}">
                            <i class="bi bi-person-badge"></i>
                            <span>Data Member</span>
                        </a>
                    </nav>
                @endif

                @if($currentRole === 'admin')
                    <div class="sidebar-section-title">Manajemen Admin</div>
                    <nav class="nav flex-column">
                        <a href="{{ route('pc-categories.index') }}" class="nav-link {{ request()->routeIs('pc-categories.*') ? 'active' : '' }}">
                            <i class="bi bi-tags"></i>
                            <span>Kategori PC</span>
                        </a>
                        <a href="{{ route('computers.index') }}" class="nav-link {{ request()->routeIs('computers.*') ? 'active' : '' }}">
                            <i class="bi bi-pc"></i>
                            <span>Unit PC</span>
                        </a>
                        <a href="{{ route('billing-packages.index') }}" class="nav-link {{ request()->routeIs('billing-packages.*') ? 'active' : '' }}">
                            <i class="bi bi-box-seam"></i>
                            <span>Paket Billing</span>
                        </a>
                        <a href="{{ route('fnb-items.index') }}" class="nav-link {{ request()->routeIs('fnb-items.*') ? 'active' : '' }}">
                            <i class="bi bi-cup-hot"></i>
                            <span>Menu F&amp;B</span>
                        </a>
                        <a href="{{ route('operators.index') }}" class="nav-link {{ request()->routeIs('operators.*') ? 'active' : '' }}">
                            <i class="bi bi-people"></i>
                            <span>Kelola Operator</span>
                        </a>
                        <a href="{{ route('reports.financial') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                            <i class="bi bi-graph-up-arrow"></i>
                            <span>Laporan Keuangan</span>
                        </a>
                    </nav>
                @endif
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Navbar -->
            <header class="top-navbar d-flex align-items-center justify-content-between d-print-none">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <div>
                        <h1 class="h5 mb-0 fw-bold text-dark">@yield('page-title', 'Dashboard')</h1>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="text-end d-none d-sm-block">
                            <div class="fw-semibold text-dark small lh-sm">{{ auth()->user()->name }}</div>
                            <span class="badge {{ $roleBadgeClass }} text-uppercase">
                                {{ $currentRole }}
                            </span>
                        </div>
                        <span class="badge {{ $roleBadgeClass }} text-uppercase d-sm-none">
                            {{ $currentRole }}
                        </span>
                    </div>

                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm d-flex align-items-center gap-1">
                            <i class="bi bi-box-arrow-right"></i>
                            <span class="d-none d-sm-inline">Logout</span>
                        </button>
                    </form>
                </div>
            </header>

            <!-- Page Body -->
            <main class="p-3 p-md-4 flex-grow-1">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm" role="alert">
                        <i class="bi bi-check-circle-fill"></i>
                        <div>{{ session('success') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm" role="alert">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <div>{{ session('error') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="bg-white border-top py-2 px-4 text-muted small d-flex justify-content-between align-items-center d-print-none">
                <span>&copy; {{ date('Y') }} Sistem Manajemen &amp; Billing Warnet</span>
                <span>Laravel v{{ app()->version() }}</span>
            </footer>
        </div>
    </div>

    <!-- Bootstrap 5.3.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    @stack('scripts')
</body>
</html>
