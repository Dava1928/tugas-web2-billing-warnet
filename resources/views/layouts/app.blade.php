<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - NETZONE OS</title>

    <!-- Google Fonts: Space Grotesk, Plus Jakarta Sans, JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Bootstrap Icons 1.11.3 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Centralized NETZONE OS Theme -->
    <link rel="stylesheet" href="{{ asset('css/netzone-theme.css') }}">

    @stack('styles')
</head>
<body>
    @php
        $currentRole = auth()->user()->role;
        $roleBadgeClass = match($currentRole) {
            'admin' => 'nz-role-admin',
            'operator' => 'nz-role-operator',
            default => 'nz-role-member',
        };
    @endphp

    <div class="nz-app-wrapper">
        <!-- Ergonomic Command Sidebar (Desktop) -->
        <aside id="nzSidebar" class="nz-sidebar nz-sidebar-desktop d-print-none" aria-label="Navigasi Utama">
            <div class="nz-sidebar-header">
                <a href="{{ route('dashboard') }}" class="nz-brand-link">
                    <span class="nz-brand-emblem" aria-hidden="true">
                        <svg class="nz-brand-svg" viewBox="0 0 24 24" width="22" height="22" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <polygon points="12,2 21,7 21,17 12,22 3,17 3,7" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                            <polyline points="8.5,15.5 8.5,8.5 15.5,15.5 15.5,8.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <circle cx="12" cy="12" r="1.4" fill="currentColor" />
                        </svg>
                    </span>
                    <div class="nz-brand-text">
                        <div class="nz-brand-title">NETZONE OS</div>
                        <div class="nz-brand-subtitle">ARENA TELEMETRY v2.6</div>
                    </div>
                </a>

                <button
                    type="button"
                    class="nz-sidebar-toggle"
                    data-action="toggle-sidebar"
                    title="Toggle Sidebar (Shortcut: [)"
                    aria-label="Toggle Sidebar"
                    aria-expanded="true"
                >
                    <i class="bi bi-chevron-left"></i>
                </button>
            </div>

            <div class="nz-sidebar-scroll">
                <div class="nz-section-title">Menu Utama</div>
                <nav class="nav flex-column">
                    <a
                        href="{{ route('dashboard') }}"
                        class="nav-link nz-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                        data-nav-tooltip="Dashboard"
                    >
                        <i class="bi bi-speedometer2"></i>
                        <span class="nz-nav-text">Dashboard</span>
                    </a>

                    @if(in_array($currentRole, ['admin', 'operator']))
                        <a
                            href="{{ route('billing.index') }}"
                            class="nav-link nz-nav-link {{ request()->routeIs('billing.*') ? 'active' : '' }}"
                            data-nav-tooltip="Billing & Monitor PC"
                        >
                            <i class="bi bi-display"></i>
                            <span class="nz-nav-text">Billing &amp; Monitor PC</span>
                        </a>
                    @endif

                    @if($currentRole === 'member')
                        <a
                            href="{{ route('member.sessions.index') }}"
                            class="nav-link nz-nav-link {{ request()->routeIs('member.sessions.*') ? 'active' : '' }}"
                            data-nav-tooltip="Riwayat Bermain"
                        >
                            <i class="bi bi-clock-history"></i>
                            <span class="nz-nav-text">Riwayat Bermain</span>
                        </a>
                    @endif
                </nav>

                @if(in_array($currentRole, ['admin', 'operator']))
                    <div class="nz-section-title">Operasional &amp; Member</div>
                    <nav class="nav flex-column">
                        <a
                            href="{{ route('members.index') }}"
                            class="nav-link nz-nav-link {{ request()->routeIs('members.*') ? 'active' : '' }}"
                            data-nav-tooltip="Data Member"
                        >
                            <i class="bi bi-person-badge"></i>
                            <span class="nz-nav-text">Data Member</span>
                        </a>
                    </nav>
                @endif

                @if($currentRole === 'admin')
                    <div class="nz-section-title">Manajemen Admin</div>
                    <nav class="nav flex-column">
                        <a
                            href="{{ route('pc-categories.index') }}"
                            class="nav-link nz-nav-link {{ request()->routeIs('pc-categories.*') ? 'active' : '' }}"
                            data-nav-tooltip="Kategori PC"
                        >
                            <i class="bi bi-tags"></i>
                            <span class="nz-nav-text">Kategori PC</span>
                        </a>
                        <a
                            href="{{ route('computers.index') }}"
                            class="nav-link nz-nav-link {{ request()->routeIs('computers.*') ? 'active' : '' }}"
                            data-nav-tooltip="Unit PC"
                        >
                            <i class="bi bi-pc"></i>
                            <span class="nz-nav-text">Unit PC</span>
                        </a>
                        <a
                            href="{{ route('billing-packages.index') }}"
                            class="nav-link nz-nav-link {{ request()->routeIs('billing-packages.*') ? 'active' : '' }}"
                            data-nav-tooltip="Paket Billing"
                        >
                            <i class="bi bi-box-seam"></i>
                            <span class="nz-nav-text">Paket Billing</span>
                        </a>
                        <a
                            href="{{ route('fnb-items.index') }}"
                            class="nav-link nz-nav-link {{ request()->routeIs('fnb-items.*') ? 'active' : '' }}"
                            data-nav-tooltip="Menu F&B"
                        >
                            <i class="bi bi-cup-hot"></i>
                            <span class="nz-nav-text">Menu F&amp;B</span>
                        </a>
                        <a
                            href="{{ route('operators.index') }}"
                            class="nav-link nz-nav-link {{ request()->routeIs('operators.*') ? 'active' : '' }}"
                            data-nav-tooltip="Kelola Operator"
                        >
                            <i class="bi bi-people"></i>
                            <span class="nz-nav-text">Kelola Operator</span>
                        </a>
                        <a
                            href="{{ route('reports.financial') }}"
                            class="nav-link nz-nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}"
                            data-nav-tooltip="Laporan Keuangan"
                        >
                            <i class="bi bi-graph-up-arrow"></i>
                            <span class="nz-nav-text">Laporan Keuangan</span>
                        </a>
                    </nav>
                @endif
            </div>

            <div class="nz-sidebar-footer">
                <div class="d-flex align-items-center gap-2">
                    <span class="nz-led-dot is-emerald" title="Arena Link Online"></span>
                    <div class="nz-sidebar-footer-text min-w-0">
                        <div class="nz-telemetry-status fw-semibold">ARENA LINK: ONLINE</div>
                        <div class="small text-secondary text-truncate">
                            Role: <strong class="text-white text-uppercase">{{ $currentRole }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Sidebar Mobile Offcanvas -->
        <div class="offcanvas offcanvas-start nz-sidebar text-white d-lg-none d-print-none" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
            <div class="offcanvas-header nz-sidebar-header">
                <div class="nz-brand-link" id="mobileSidebarLabel">
                    <span class="nz-brand-emblem" aria-hidden="true">
                        <svg class="nz-brand-svg" viewBox="0 0 24 24" width="22" height="22" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <polygon points="12,2 21,7 21,17 12,22 3,17 3,7" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                            <polyline points="8.5,15.5 8.5,8.5 15.5,15.5 15.5,8.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <circle cx="12" cy="12" r="1.4" fill="currentColor" />
                        </svg>
                    </span>
                    <div>
                        <div class="nz-brand-title">NETZONE OS</div>
                        <div class="nz-brand-subtitle">ARENA TELEMETRY v2.6</div>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
            </div>
            <div class="offcanvas-body nz-sidebar-scroll">
                <div class="nz-section-title">Menu Utama</div>
                <nav class="nav flex-column">
                    <a
                        href="{{ route('dashboard') }}"
                        class="nav-link nz-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                        data-nav-tooltip="Dashboard"
                    >
                        <i class="bi bi-speedometer2"></i>
                        <span class="nz-nav-text">Dashboard</span>
                    </a>

                    @if(in_array($currentRole, ['admin', 'operator']))
                        <a
                            href="{{ route('billing.index') }}"
                            class="nav-link nz-nav-link {{ request()->routeIs('billing.*') ? 'active' : '' }}"
                            data-nav-tooltip="Billing & Monitor PC"
                        >
                            <i class="bi bi-display"></i>
                            <span class="nz-nav-text">Billing &amp; Monitor PC</span>
                        </a>
                    @endif

                    @if($currentRole === 'member')
                        <a
                            href="{{ route('member.sessions.index') }}"
                            class="nav-link nz-nav-link {{ request()->routeIs('member.sessions.*') ? 'active' : '' }}"
                            data-nav-tooltip="Riwayat Bermain"
                        >
                            <i class="bi bi-clock-history"></i>
                            <span class="nz-nav-text">Riwayat Bermain</span>
                        </a>
                    @endif
                </nav>

                @if(in_array($currentRole, ['admin', 'operator']))
                    <div class="nz-section-title">Operasional &amp; Member</div>
                    <nav class="nav flex-column">
                        <a
                            href="{{ route('members.index') }}"
                            class="nav-link nz-nav-link {{ request()->routeIs('members.*') ? 'active' : '' }}"
                            data-nav-tooltip="Data Member"
                        >
                            <i class="bi bi-person-badge"></i>
                            <span class="nz-nav-text">Data Member</span>
                        </a>
                    </nav>
                @endif

                @if($currentRole === 'admin')
                    <div class="nz-section-title">Manajemen Admin</div>
                    <nav class="nav flex-column">
                        <a
                            href="{{ route('pc-categories.index') }}"
                            class="nav-link nz-nav-link {{ request()->routeIs('pc-categories.*') ? 'active' : '' }}"
                            data-nav-tooltip="Kategori PC"
                        >
                            <i class="bi bi-tags"></i>
                            <span class="nz-nav-text">Kategori PC</span>
                        </a>
                        <a
                            href="{{ route('computers.index') }}"
                            class="nav-link nz-nav-link {{ request()->routeIs('computers.*') ? 'active' : '' }}"
                            data-nav-tooltip="Unit PC"
                        >
                            <i class="bi bi-pc"></i>
                            <span class="nz-nav-text">Unit PC</span>
                        </a>
                        <a
                            href="{{ route('billing-packages.index') }}"
                            class="nav-link nz-nav-link {{ request()->routeIs('billing-packages.*') ? 'active' : '' }}"
                            data-nav-tooltip="Paket Billing"
                        >
                            <i class="bi bi-box-seam"></i>
                            <span class="nz-nav-text">Paket Billing</span>
                        </a>
                        <a
                            href="{{ route('fnb-items.index') }}"
                            class="nav-link nz-nav-link {{ request()->routeIs('fnb-items.*') ? 'active' : '' }}"
                            data-nav-tooltip="Menu F&B"
                        >
                            <i class="bi bi-cup-hot"></i>
                            <span class="nz-nav-text">Menu F&amp;B</span>
                        </a>
                        <a
                            href="{{ route('operators.index') }}"
                            class="nav-link nz-nav-link {{ request()->routeIs('operators.*') ? 'active' : '' }}"
                            data-nav-tooltip="Kelola Operator"
                        >
                            <i class="bi bi-people"></i>
                            <span class="nz-nav-text">Kelola Operator</span>
                        </a>
                        <a
                            href="{{ route('reports.financial') }}"
                            class="nav-link nz-nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}"
                            data-nav-tooltip="Laporan Keuangan"
                        >
                            <i class="bi bi-graph-up-arrow"></i>
                            <span class="nz-nav-text">Laporan Keuangan</span>
                        </a>
                    </nav>
                @endif
            </div>
            <div class="nz-sidebar-footer">
                <div class="d-flex align-items-center gap-2">
                    <span class="nz-led-dot is-emerald"></span>
                    <div>
                        <div class="nz-telemetry-status fw-semibold">ARENA LINK: ONLINE</div>
                        <div class="small text-secondary">
                            Role: <strong class="text-white text-uppercase">{{ $currentRole }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="nz-main-content">
            <!-- Frosted Telemetry Topbar -->
            <header class="nz-topbar d-flex align-items-center justify-content-between gap-3 d-print-none">
                <div class="d-flex align-items-center gap-3 min-w-0">
                    <button
                        class="btn btn-outline-secondary btn-sm d-lg-none"
                        type="button"
                        data-bs-toggle="offcanvas"
                        data-bs-target="#mobileSidebar"
                        aria-controls="mobileSidebar"
                        aria-label="Buka Menu"
                    >
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <div class="min-w-0">
                        <div class="nz-breadcrumb">NETZONE OS / {{ strtoupper($currentRole) }}</div>
                        <h1 class="nz-page-title text-truncate">@yield('page-title', 'Dashboard')</h1>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 gap-md-3 flex-shrink-0">
                    <!-- Digital Monospace Clock -->
                    <div class="nz-telemetry-clock d-none d-md-inline-flex" aria-label="Jam Sistem">
                        <span class="nz-led-dot is-cyan"></span>
                        <span id="shell-live-clock">{{ now()->format('H:i:s') }}</span>
                        <span class="text-secondary small">WIB</span>
                    </div>

                    <!-- User Profile Card -->
                    <div class="nz-user-pill">
                        <div class="text-end d-none d-sm-block">
                            <div class="fw-semibold text-white small lh-sm">{{ auth()->user()->name }}</div>
                        </div>
                        <span class="badge {{ $roleBadgeClass }} text-uppercase">
                            {{ $currentRole }}
                        </span>
                    </div>

                    <!-- Logout -->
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
            <main class="p-3 p-md-4 flex-grow-1 nz-page-reveal">
                @yield('content')
            </main>

            <footer class="nz-footer py-2 px-4 small d-flex justify-content-between align-items-center d-print-none">
                <span>&copy; {{ date('Y') }} NETZONE OS &mdash; Sistem Manajemen &amp; Billing Warnet</span>
                <span class="nz-mono">Laravel v{{ app()->version() }}</span>
            </footer>
        </div>
    </div>

    <!-- HUD Floating Toast Stack -->
    <div id="nz-toast-stack" class="nz-toast-stack d-print-none" aria-live="polite" aria-atomic="true">
        @if(session('success'))
            <div class="nz-toast is-success" role="status" data-auto-dismiss="4500">
                <i class="bi bi-check-circle-fill nz-toast-icon"></i>
                <div class="nz-toast-body">
                    <div class="fw-bold small text-uppercase mb-1">Berhasil</div>
                    <div>{{ session('success') }}</div>
                </div>
                <button type="button" class="btn-close btn-close-white btn-sm" data-dismiss-toast aria-label="Tutup"></button>
                <div class="nz-toast-progress"></div>
            </div>
        @endif

        @if(session('error'))
            <div class="nz-toast is-error" role="alert" data-auto-dismiss="4500">
                <i class="bi bi-exclamation-triangle-fill nz-toast-icon"></i>
                <div class="nz-toast-body">
                    <div class="fw-bold small text-uppercase mb-1">Perhatian</div>
                    <div>{{ session('error') }}</div>
                </div>
                <button type="button" class="btn-close btn-close-white btn-sm" data-dismiss-toast aria-label="Tutup"></button>
                <div class="nz-toast-progress"></div>
            </div>
        @endif
    </div>

    <!-- Bootstrap 5.3.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <!-- NETZONE OS Shell Interaction Engine -->
    <script src="{{ asset('js/netzone-ui.js') }}"></script>

    @stack('scripts')
    @stack('modals')
</body>
</html>
