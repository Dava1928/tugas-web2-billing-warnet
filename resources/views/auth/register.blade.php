<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar Akun Member - NETZONE OS</title>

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
        <!-- Panel Kiri: Member Onboarding Showcase -->
        <section class="nz-auth-showcase" aria-label="Keuntungan Member NETZONE Arena">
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
                            <div class="nz-brand-subtitle">MEMBER ECOSYSTEM PORTAL</div>
                        </div>
                    </div>

                    <span class="nz-auth-status-pill">
                        <span class="nz-led-dot is-violet"></span>
                        <span>MEMBER ECOSYSTEM ONBOARDING</span>
                    </span>
                </div>

                <h1 class="nz-auth-headline">
                    Bergabung ke Ekosistem <span class="nz-auth-headline-accent">Member Resmi</span> NETZONE Arena.
                </h1>
                <p class="nz-auth-lead mb-4">
                    Dapatkan tarif bermain lebih hemat untuk unit Reguler maupun VIP 240Hz, akses riwayat sesi lengkap, serta arsip nota transaksi digital langsung dari akun Anda.
                </p>

                <!-- 3 Kartu Keuntungan Member -->
                <div class="nz-auth-feature-grid">
                    <article class="nz-auth-feature-card">
                        <span class="nz-auth-feature-icon is-violet" aria-hidden="true">
                            <i class="bi bi-tags-fill"></i>
                        </span>
                        <div>
                            <h2 class="h6 fw-bold text-white mb-1">Tarif Khusus Member</h2>
                            <p class="small text-secondary mb-0">
                                Hemat biaya bermain per jam di seluruh kategori PC Reguler maupun VIP 240Hz secara otomatis saat sesi dimulai.
                            </p>
                            <div class="nz-auth-spec-readout">BENEFIT // PRIORITY MEMBER HOURLY RATE</div>
                        </div>
                    </article>

                    <article class="nz-auth-feature-card">
                        <span class="nz-auth-feature-icon" aria-hidden="true">
                            <i class="bi bi-receipt-cutoff"></i>
                        </span>
                        <div>
                            <h2 class="h6 fw-bold text-white mb-1">Riwayat Bermain &amp; Struk Digital</h2>
                            <p class="small text-secondary mb-0">
                                Pantau seluruh histori sesi, durasi bermain, pesanan F&amp;B, dan cetak nota transaksi kapan saja dari Portal Member.
                            </p>
                            <div class="nz-auth-spec-readout">BENEFIT // DIGITAL RECEIPT &amp; SESSION ARCHIVE</div>
                        </div>
                    </article>

                    <article class="nz-auth-feature-card">
                        <span class="nz-auth-feature-icon is-emerald" aria-hidden="true">
                            <i class="bi bi-person-check-fill"></i>
                        </span>
                        <div>
                            <h2 class="h6 fw-bold text-white mb-1">Check-In Lebih Cepat</h2>
                            <p class="small text-secondary mb-0">
                                Akun langsung aktif setelah pendaftaran dan siap dipilih operator di meja kasir tanpa perlu registrasi ulang.
                            </p>
                            <div class="nz-auth-spec-readout">BENEFIT // INSTANT OPERATOR DESK CHECK-IN</div>
                        </div>
                    </article>
                </div>
            </div>

            <!-- Bottom Telemetry Ticker Bar -->
            <div class="nz-auth-ticker" aria-label="Status Layanan Member">
                <span class="nz-auth-ticker-item">
                    <span class="nz-led-dot is-emerald"></span>
                    <span>SYSTEM STATUS: OPERATIONAL</span>
                </span>
                <span class="nz-auth-ticker-item">
                    <i class="bi bi-stars text-info"></i>
                    <span>INSTANT MEMBER ACTIVATION</span>
                </span>
                <span class="nz-auth-ticker-item">
                    <i class="bi bi-shield-check text-success"></i>
                    <span>SECURE ENCRYPTED ACCOUNT</span>
                </span>
            </div>
        </section>

        <!-- Panel Kanan: Member Registration Console -->
        <section class="nz-auth-console" aria-label="Konsol Pendaftaran Member">
            <div class="nz-auth-card">
                <div class="nz-auth-laser-bar"></div>

                <div class="p-4 p-sm-4">
                    <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                        <div>
                            <div class="nz-auth-kicker mb-1">PENDAFTARAN AKUN PELANGGAN</div>
                            <h2 class="h4 fw-bold text-white mb-0">Registrasi Member Baru</h2>
                        </div>
                        <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-sm flex-shrink-0">
                            <i class="bi bi-arrow-left me-1"></i> Login
                        </a>
                    </div>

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

                    <form id="authRegisterForm" action="{{ route('register') }}" method="POST" data-auth-form novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold small text-secondary">
                                Nama Lengkap <span class="text-danger">*</span>
                            </label>
                            <div class="nz-input-group @error('name') is-invalid @enderror">
                                <span class="nz-input-addon">
                                    <i class="bi bi-person"></i>
                                </span>
                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name') }}"
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="Masukkan nama lengkap"
                                    maxlength="100"
                                    autocomplete="name"
                                    required
                                    autofocus
                                >
                            </div>
                            @error('name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold small text-secondary">
                                Alamat Email <span class="text-danger">*</span>
                            </label>
                            <div class="nz-input-group @error('email') is-invalid @enderror">
                                <span class="nz-input-addon">
                                    <i class="bi bi-envelope"></i>
                                </span>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="nama@email.com"
                                    autocomplete="email"
                                    required
                                >
                            </div>
                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label fw-semibold small text-secondary">
                                Nomor Telepon / WhatsApp <span class="text-danger">*</span>
                            </label>
                            <div class="nz-input-group @error('phone') is-invalid @enderror">
                                <span class="nz-input-addon">
                                    <i class="bi bi-whatsapp"></i>
                                </span>
                                <input
                                    type="text"
                                    id="phone"
                                    name="phone"
                                    value="{{ old('phone') }}"
                                    class="form-control @error('phone') is-invalid @enderror"
                                    placeholder="081234567890"
                                    maxlength="20"
                                    autocomplete="tel"
                                    required
                                >
                            </div>
                            @error('phone')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="regPassword" class="form-label fw-semibold small text-secondary">
                                Password <span class="text-danger">*</span>
                            </label>
                            <div class="nz-input-group @error('password') is-invalid @enderror">
                                <span class="nz-input-addon">
                                    <i class="bi bi-lock"></i>
                                </span>
                                <input
                                    type="password"
                                    id="regPassword"
                                    name="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Minimal 8 karakter"
                                    autocomplete="new-password"
                                    required
                                >
                                <button
                                    type="button"
                                    class="nz-password-toggle"
                                    data-action="toggle-password"
                                    data-target="regPassword"
                                    aria-label="Tampilkan atau sembunyikan password"
                                    aria-pressed="false"
                                >
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror

                            <!-- Real-Time Password Strength Meter -->
                            <div class="nz-strength-meter">
                                <div class="nz-progress-track">
                                    <div id="passwordStrengthBar" class="nz-progress-fill nz-w-0"></div>
                                </div>
                                <small id="passwordStrengthLabel" class="text-muted d-block mt-1">
                                    Kekuatan sandi: belum diisi (minimal 8 karakter)
                                </small>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="regPasswordConfirm" class="form-label fw-semibold small text-secondary">
                                Konfirmasi Password <span class="text-danger">*</span>
                            </label>
                            <div class="nz-input-group">
                                <span class="nz-input-addon">
                                    <i class="bi bi-lock-fill"></i>
                                </span>
                                <input
                                    type="password"
                                    id="regPasswordConfirm"
                                    name="password_confirmation"
                                    class="form-control"
                                    placeholder="Ulangi password"
                                    autocomplete="new-password"
                                    required
                                >
                                <button
                                    type="button"
                                    class="nz-password-toggle"
                                    data-action="toggle-password"
                                    data-target="regPasswordConfirm"
                                    aria-label="Tampilkan atau sembunyikan konfirmasi password"
                                    aria-pressed="false"
                                >
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <small id="passwordMatchStatus" class="d-block mt-1"></small>
                        </div>

                        <button
                            type="submit"
                            class="btn nz-btn-cyber w-100 py-2 fw-bold d-flex align-items-center justify-content-center gap-2"
                            data-submit-btn
                            data-loading-text="MENDAFTARKAN AKUN..."
                        >
                            <i class="bi bi-person-plus"></i>
                            <span>Daftar Akun Member</span>
                        </button>
                    </form>

                    <div class="text-center small text-secondary border-top border-secondary border-opacity-25 pt-3 mt-4">
                        Sudah memiliki akun?
                        <a href="{{ route('login') }}" class="text-info text-decoration-none fw-semibold">
                            Masuk di sini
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
