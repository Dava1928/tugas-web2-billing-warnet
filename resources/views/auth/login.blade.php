<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk Sistem - NETZONE OS</title>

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
</head>
<body>
    <main class="nz-auth-shell">
        <!-- Panel Kiri: Arena Telemetry & Facility Showcase -->
        <section class="nz-auth-showcase" aria-label="Arena Telemetry Showcase">
            <div>
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
                    <div class="nz-brand-link">
                        <span class="nz-brand-emblem" aria-hidden="true">
                            <svg class="nz-brand-svg" viewBox="0 0 24 24" width="22" height="22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <polygon points="12,2 21,7 21,17 12,22 3,17 3,7" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                                <polyline points="8.5,15.5 8.5,8.5 15.5,15.5 15.5,8.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                <circle cx="12" cy="12" r="1.4" fill="currentColor" />
                            </svg>
                        </span>
                        <div>
                            <div class="nz-brand-title">NETZONE // OS</div>
                            <div class="nz-brand-subtitle">ESPORTS ARENA TELEMETRY</div>
                        </div>
                    </div>

                    <span class="nz-auth-status-pill">
                        <span class="nz-led-dot is-cyan"></span>
                        <span>ARENA COMMAND &amp; BILLING SYSTEM</span>
                    </span>
                </div>

                <h1 class="nz-auth-headline">
                    Kendali Penuh Arena Gaming dalam Satu <span class="nz-auth-headline-accent">Konsol Telemetri.</span>
                </h1>
                <p class="nz-auth-lead mb-4">
                    Orkestrasi sesi billing PC Reguler &amp; VIP 240Hz, manajemen antrean kantin F&amp;B terpadu, hingga laporan keuangan dan portal member real-time dengan presisi tinggi.
                </p>

                <!-- 3 Kartu Telemetri Fasilitas Arena -->
                <div class="nz-auth-feature-grid">
                    <article class="nz-auth-feature-card">
                        <span class="nz-auth-feature-icon" aria-hidden="true">
                            <i class="bi bi-stopwatch"></i>
                        </span>
                        <div>
                            <h2 class="h6 fw-bold text-white mb-1">Precision Live Billing &amp; Auto-Rate</h2>
                            <p class="small text-secondary mb-0">
                                Argometer real-time berbasis server dengan deteksi otomatis tarif reguler vs tarif khusus member.
                            </p>
                            <div class="nz-auth-spec-readout">TELEMETRY // SERVER-SYNCED TIMER &amp; AUTO RATE</div>
                        </div>
                    </article>

                    <article class="nz-auth-feature-card">
                        <span class="nz-auth-feature-icon is-violet" aria-hidden="true">
                            <i class="bi bi-gpu-card"></i>
                        </span>
                        <div>
                            <h2 class="h6 fw-bold text-white mb-1">240Hz Tournament Hardware Fleet</h2>
                            <p class="small text-secondary mb-0">
                                Manajemen unit Reguler &amp; VIP berspesifikasi tinggi dengan pemantauan status rig tersedia, terpakai, dan maintenance secara instan.
                            </p>
                            <div class="nz-auth-spec-readout">FLEET // REGULER 144HZ &bull; VIP 240HZ ESPORTS</div>
                        </div>
                    </article>

                    <article class="nz-auth-feature-card">
                        <span class="nz-auth-feature-icon is-emerald" aria-hidden="true">
                            <i class="bi bi-cup-hot"></i>
                        </span>
                        <div>
                            <h2 class="h6 fw-bold text-white mb-1">Integrated Arena Canteen (F&amp;B)</h2>
                            <p class="small text-secondary mb-0">
                                Pemesanan makanan &amp; minuman langsung terhubung ke tagihan sesi aktif tanpa mengganggu jalannya permainan.
                            </p>
                            <div class="nz-auth-spec-readout">DISPATCH // ATOMIC STOCK LOCK &amp; QUEUE</div>
                        </div>
                    </article>
                </div>
            </div>

            <!-- Bottom Telemetry Ticker Bar -->
            <div class="nz-auth-ticker" aria-label="Status Sistem Arena">
                <span class="nz-auth-ticker-item">
                    <span class="nz-led-dot is-emerald"></span>
                    <span>SYSTEM STATUS: OPERATIONAL</span>
                </span>
                <span class="nz-auth-ticker-item">
                    <i class="bi bi-display text-info"></i>
                    <span>240HZ ESPORTS RIGS</span>
                </span>
                <span class="nz-auth-ticker-item">
                    <i class="bi bi-lightning-charge text-warning"></i>
                    <span>INSTANT F&amp;B DISPATCH</span>
                </span>
            </div>
        </section>

        <!-- Panel Kanan: Auth Command Console -->
        <section class="nz-auth-console" aria-label="Konsol Otentikasi Login">
            <div class="nz-auth-card">
                <div class="nz-auth-laser-bar"></div>

                <div class="p-4 p-sm-4">
                    <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                        <div>
                            <div class="nz-auth-kicker mb-1">OTENTIKASI AKSES SISTEM</div>
                            <h2 class="h4 fw-bold text-white mb-0">Masuk ke NETZONE OS</h2>
                        </div>
                        <a href="{{ route('register') }}" class="btn btn-outline-secondary btn-sm flex-shrink-0">
                            <i class="bi bi-person-plus me-1"></i> Daftar
                        </a>
                    </div>

                    @if(session('status'))
                        <div class="alert alert-info d-flex align-items-center gap-2 small py-2" role="status">
                            <i class="bi bi-info-circle-fill"></i>
                            <div>{{ session('status') }}</div>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger d-flex align-items-center gap-2 small py-2" role="alert">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            <div>{{ session('error') }}</div>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert alert-success d-flex align-items-center gap-2 small py-2" role="status">
                            <i class="bi bi-check-circle-fill"></i>
                            <div>{{ session('success') }}</div>
                        </div>
                    @endif

                    <!-- 1-Click Demo Role Switcher -->
                    <div class="nz-demo-box mb-4">
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                            <span class="small fw-semibold text-white d-flex align-items-center gap-2">
                                <i class="bi bi-lightning-charge-fill text-info"></i>
                                <span>1-Click Demo Role Switcher</span>
                            </span>
                            <span class="nz-mono small text-secondary">Quick Fill</span>
                        </div>

                        <div id="demoRoleSwitcher" class="nz-role-switcher" role="group" aria-label="Pilih Role Akun Demo">
                            <button
                                type="button"
                                class="nz-role-pill is-admin"
                                data-demo-role="admin"
                                data-demo-email="admin@warnet.test"
                                data-demo-password="password"
                                aria-pressed="false"
                            >
                                <i class="bi bi-shield-lock-fill fs-6"></i>
                                <span>Admin</span>
                            </button>
                            <button
                                type="button"
                                class="nz-role-pill is-operator"
                                data-demo-role="operator"
                                data-demo-email="operator@warnet.test"
                                data-demo-password="password"
                                aria-pressed="false"
                            >
                                <i class="bi bi-headset fs-6"></i>
                                <span>Operator</span>
                            </button>
                            <button
                                type="button"
                                class="nz-role-pill is-member"
                                data-demo-role="member"
                                data-demo-email="member@warnet.test"
                                data-demo-password="password"
                                aria-pressed="false"
                            >
                                <i class="bi bi-controller fs-6"></i>
                                <span>Member</span>
                            </button>
                        </div>

                        <div id="demoCredentialBanner" class="nz-demo-feedback" role="status">
                            <span id="demoCredentialText">Pilih salah satu role di atas untuk mengisi kredensial demo otomatis.</span>
                            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 d-none flex-shrink-0" data-action="clear-demo">
                                Bersihkan
                            </button>
                        </div>
                    </div>

                    <!-- Form Login -->
                    <form id="authLoginForm" action="{{ route('login.process') }}" method="POST" data-auth-form novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold small text-secondary">Alamat Email</label>
                            <div class="nz-input-group @error('email') is-invalid @enderror">
                                <span class="nz-input-addon">
                                    <i class="bi bi-envelope"></i>
                                </span>
                                <input
                                    type="email"
                                    name="email"
                                    id="email"
                                    value="{{ old('email') }}"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="nama@warnet.test"
                                    autocomplete="email"
                                    required
                                    autofocus
                                >
                            </div>
                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold small text-secondary">Password</label>
                            <div class="nz-input-group @error('password') is-invalid @enderror">
                                <span class="nz-input-addon">
                                    <i class="bi bi-lock"></i>
                                </span>
                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Masukkan password"
                                    autocomplete="current-password"
                                    required
                                >
                                <button
                                    type="button"
                                    class="nz-password-toggle"
                                    data-action="toggle-password"
                                    data-target="password"
                                    aria-label="Tampilkan atau sembunyikan password"
                                    aria-pressed="false"
                                >
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label small text-secondary" for="remember">
                                    Ingat sesi login saya
                                </label>
                            </div>
                        </div>

                        <button
                            type="submit"
                            class="btn nz-btn-cyber w-100 py-2 fw-bold d-flex align-items-center justify-content-center gap-2"
                            data-submit-btn
                            data-loading-text="MEMVERIFIKASI AKSES..."
                        >
                            <i class="bi bi-box-arrow-in-right"></i>
                            <span>Masuk ke Konsol</span>
                        </button>
                    </form>

                    <div class="text-center small text-secondary border-top border-secondary border-opacity-25 pt-3 mt-4">
                        Belum punya akun member?
                        <a href="{{ route('register') }}" class="text-info text-decoration-none fw-semibold">
                            Daftar Akun Member Baru
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Bootstrap 5.3.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <!-- Auth Portal Decoupled Script -->
    <script src="{{ asset('js/auth-portal.js') }}"></script>
</body>
</html>
